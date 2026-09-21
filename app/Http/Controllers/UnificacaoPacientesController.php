<?php

namespace App\Http\Controllers;

use App\Services\UnificacaoCadastro\UnificacaoPacientesService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Throwable;

class UnificacaoPacientesController extends Controller
{
    /**
     * Tela de gerenciamento das unificações.
     */
    public function index(Request $request)
    {
        $nome = trim((string) $request->input('nome'));
        $cpf = trim((string) $request->input('cpf'));
        $cartaosus = trim((string) $request->input('cartaosus'));

        $unificacoes = collect();

        $pesquisou = $request->has('pesquisar');

        if (
            $pesquisou &&
            ($nome !== '' || $cpf !== '' || $cartaosus !== '')
        ) {

            $idsPacientes = collect();

            /*
             * Pesquisa por Nome.
             */
            if ($nome !== '') {

                $idsNome = DB::table('pacientes')
                    ->whereRaw(
                        "UPPER(TRIM(COALESCE(paciente, ''))) LIKE UPPER(?)",
                        ['%' . trim($nome) . '%']
                    )
                    ->pluck('idpaciente');

                $idsPacientes =
                    $idsPacientes->merge($idsNome);
            }

            /*
             * Pesquisa por CPF.
             */
            if ($cpf !== '') {

                $cpfNormalizado = preg_replace(
                    '/\D+/',
                    '',
                    $cpf
                );

                if ($cpfNormalizado !== '') {

                    $idsCpf = DB::table('pacientes')
                        ->whereRaw(
                            "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                            [$cpfNormalizado]
                        )
                        ->pluck('idpaciente');

                    $idsPacientes =
                        $idsPacientes->merge($idsCpf);
                }
            }

            /*
             * Pesquisa por Cartão SUS.
             */
            if ($cartaosus !== '') {

                $cnsNormalizado =
                    trim($cartaosus);

                /*
                 * CNS gravado diretamente em pacientes.
                 */
                $idsCns = DB::table('pacientes')
                    ->whereRaw(
                        "TRIM(COALESCE(cartaosus, '')) = ?",
                        [$cnsNormalizado]
                    )
                    ->pluck('idpaciente');

                $idsPacientes =
                    $idsPacientes->merge($idsCns);

                /*
                 * CNS preservado durante a unificação.
                 */
                $idsCnsIdentificadores =
                    DB::table(
                        'pacientes_identificadores'
                    )
                    ->where('tipo', 'CNS')
                    ->where('valor', $cnsNormalizado)
                    ->pluck('idpaciente');

                $idsPacientes =
                    $idsPacientes->merge(
                        $idsCnsIdentificadores
                    );
            }

            $idsPacientes = $idsPacientes
                ->filter()
                ->unique()
                ->values();

            /*
             * Localiza as unificações relacionadas ao paciente.
             *
             * Quando a pesquisa for pelo nome, também pesquisamos
             * diretamente no principal, no unificado e no snapshot
             * do cadastro original. Isso garante que o histórico seja
             * encontrado mesmo quando o cadastro unificado estiver
             * desativado.
             */
            if (
                $idsPacientes->isNotEmpty() ||
                $nome !== ''
            ) {

                $unificacoes = DB::table(
                    'pacientes_unificacoes as pu'
                )

                    ->join(
                        'pacientes as principal',
                        'principal.idpaciente',
                        '=',
                        'pu.idpaciente_principal'
                    )

                    ->join(
                        'pacientes as unificado',
                        'unificado.idpaciente',
                        '=',
                        'pu.idpaciente_unificado'
                    )

                    ->where(function ($query) use (
                        $idsPacientes,
                        $nome
                    ) {

                        /*
                         * Mantém as pesquisas existentes por ID
                         * encontradas através de CPF/CNS/nome.
                         */
                        if ($idsPacientes->isNotEmpty()) {

                            $query
                                ->whereIn(
                                    'pu.idpaciente_principal',
                                    $idsPacientes
                                )
                                ->orWhereIn(
                                    'pu.idpaciente_unificado',
                                    $idsPacientes
                                );
                        }

                        /*
                         * Pesquisa direta pelo nome no histórico.
                         *
                         * Usa ILIKE para não diferenciar maiúsculas
                         * e minúsculas.
                         */
                        if ($nome !== '') {

                            $nomePesquisa = '%' . trim($nome) . '%';

                            if ($idsPacientes->isNotEmpty()) {
                                $query->orWhereRaw(
                                    "principal.paciente ILIKE ?",
                                    [$nomePesquisa]
                                );

                                $query->orWhereRaw(
                                    "unificado.paciente ILIKE ?",
                                    [$nomePesquisa]
                                );

                                $query->orWhereRaw(
                                    "CAST(pu.dados_paciente_unificado AS TEXT) ILIKE ?",
                                    [$nomePesquisa]
                                );
                            } else {
                                $query->whereRaw(
                                    "principal.paciente ILIKE ?",
                                    [$nomePesquisa]
                                );

                                $query->orWhereRaw(
                                    "unificado.paciente ILIKE ?",
                                    [$nomePesquisa]
                                );

                                $query->orWhereRaw(
                                    "CAST(pu.dados_paciente_unificado AS TEXT) ILIKE ?",
                                    [$nomePesquisa]
                                );
                            }
                        }
                    })

                    ->select([
                        'pu.id',
                        'pu.idpaciente_principal',
                        'pu.idpaciente_unificado',
                        'pu.motivo',
                        'pu.usuario_id',
                        'pu.created_at',
                        'pu.desfeito_at',
                        'pu.dados_paciente_unificado',

                        /*
                         * Dados atuais do principal.
                         */
                        'principal.paciente as nome_principal',
                        'principal.mae as mae_principal',
                        'principal.datanascimento as datanascimento_principal',
                        'principal.cpf as cpf_principal',
                        'principal.cartaosus as cns_principal',

                        /*
                         * Dados do cadastro unificado.
                         */
                        'unificado.paciente as nome_unificado',
                        'unificado.mae as mae_unificado',
                        'unificado.datanascimento as datanascimento_unificado',
                        'unificado.cpf as cpf_unificado',
                        'unificado.cartaosus as cns_unificado',
                        'unificado.apagado as unificado_apagado',
                    ])

                    ->orderByDesc('pu.created_at')
                    ->get();

                /*
                 * Recupera os CNS preservados para cada paciente.
                 */
                foreach ($unificacoes as $unificacao) {

                    $unificacao->cns_identificadores =
                        DB::table(
                            'pacientes_identificadores'
                        )
                        ->where('tipo', 'CNS')
                        ->where(
                            'idpaciente',
                            $unificacao->idpaciente_principal
                        )
                        ->orderByDesc('principal')
                        ->orderBy('valor')
                        ->pluck('valor')
                        ->values()
                        ->all();

                    /*
                     * Se existir snapshot, utilizamos os dados
                     * originais do paciente unificado para o histórico.
                     */
                    if (
                        !empty(
                            $unificacao
                                ->dados_paciente_unificado
                        )
                    ) {

                        $snapshot =
                            is_array(
                                $unificacao
                                    ->dados_paciente_unificado
                            )
                                ? $unificacao
                                    ->dados_paciente_unificado
                                : json_decode(
                                    $unificacao
                                        ->dados_paciente_unificado,
                                    true
                                );

                        if (is_array($snapshot)) {

                            $unificacao->nome_unificado =
                                $snapshot['paciente']
                                ?? $unificacao->nome_unificado;

                            $unificacao->mae_unificado =
                                $snapshot['mae']
                                ?? $unificacao->mae_unificado;

                            $unificacao->datanascimento_unificado =
                                $snapshot['datanascimento']
                                ?? $unificacao
                                    ->datanascimento_unificado;

                            $unificacao->cpf_unificado =
                                $snapshot['cpf']
                                ?? $unificacao->cpf_unificado;

                            $unificacao->cns_unificado =
                                $snapshot['cartaosus']
                                ?? $unificacao->cns_unificado;
                        }
                    }
                }
            }
        }

        /*
         * Recupera os CNS do principal mesmo quando a pesquisa
         * foi realizada somente por CPF.
         */
        if ($unificacoes->isNotEmpty()) {

            foreach ($unificacoes as $unificacao) {

                if (
                    empty(
                        $unificacao->cns_identificadores
                    )
                ) {

                    $unificacao->cns_identificadores =
                        DB::table(
                            'pacientes_identificadores'
                        )
                        ->where('tipo', 'CNS')
                        ->where(
                            'idpaciente',
                            $unificacao->idpaciente_principal
                        )
                        ->orderByDesc('principal')
                        ->orderBy('valor')
                        ->pluck('valor')
                        ->values()
                        ->all();
                }
            }
        }

        return view(
            'paciente.unificacoes.index',
            compact(
                'nome',
                'cpf',
                'cartaosus',
                'unificacoes',
                'pesquisou'
            )
        );
    }


    /**
     * Tela de unificação manual.
     *
     * Permite selecionar um paciente principal
     * e vários pacientes para unificação.
     */
    public function manual(Request $request)
    {
        $principal = null;

        $principais = collect();

        $unificados = collect();

        $principalBusca = trim(
            (string) $request->input('principal')
        );

        $unificadosBusca = trim(
            (string) $request->input('unificados_busca')
        );

        /*
         * IDs previamente selecionados.
         *
         * Isso permite manter a seleção enquanto
         * o usuário faz novas pesquisas.
         */
        $idsSelecionados = collect(
            $request->input(
                'idpacientes_selecionados',
                []
            )
        )
            ->map(function ($id) {
                return (int) $id;
            })
            ->filter(function ($id) {
                return $id > 0;
            })
            ->unique()
            ->values();

        /*
         * =====================================================
         * PESQUISA DO PRINCIPAL
         * =====================================================
         */
        if ($request->has('pesquisar_principal')) {

            $principais =
                $this->buscarPacientes(
                    $principalBusca
                );

            /*
             * Se houver somente um resultado,
             * seleciona automaticamente.
             */
            if ($principais->count() === 1) {

                $principal =
                    $principais->first();
            }
        }

        /*
         * =====================================================
         * PRINCIPAL JÁ SELECIONADO
         * =====================================================
         */
        if (
            !$principal &&
            $request->filled('principal_id')
        ) {

            $principal =
                DB::table('pacientes')
                    ->where(
                        'idpaciente',
                        (int) $request->input(
                            'principal_id'
                        )
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->first();

            /*
             * Mantém o principal disponível
             * também na coleção de resultados.
             */
            if ($principal) {

                $principais =
                    collect([$principal]);
            }
        }

        /*
         * =====================================================
         * PESQUISA DOS CANDIDATOS
         * =====================================================
         */
        if (
            $principal &&
            $request->has('pesquisar_unificados')
        ) {

            $unificados =
                $this->buscarPacientes(
                    $unificadosBusca
                );

            /*
             * Nunca mostra o próprio principal
             * como candidato.
             */
            $unificados =
                $unificados
                    ->reject(function ($paciente) use (
                        $principal
                    ) {

                        return (int)
                            $paciente->idpaciente
                            ===
                            (int)
                            $principal->idpaciente;
                    })
                    ->values();
        }

        /*
         * =====================================================
         * RECUPERA SELECIONADOS
         * =====================================================
         *
         * Se o usuário já havia selecionado pacientes,
         * carregamos novamente seus dados.
         */
        $selecionados = collect();

        if (
            $principal &&
            $idsSelecionados->isNotEmpty()
        ) {

            $selecionados =
                DB::table('pacientes')
                    ->whereIn(
                        'idpaciente',
                        $idsSelecionados
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->where(
                        'idpaciente',
                        '<>',
                        $principal->idpaciente
                    )
                    ->orderBy('idpaciente')
                    ->get();
        }

        /*
         * Junta os selecionados aos resultados atuais
         * sem duplicar registros.
         */
        if ($selecionados->isNotEmpty()) {

            $unificados =
                $selecionados
                    ->merge($unificados)
                    ->unique('idpaciente')
                    ->values();
        }

        return view(
            'paciente.unificacoes.manual',
            compact(
                'principal',
                'principais',
                'unificados',
                'principalBusca',
                'unificadosBusca',
                'idsSelecionados',
                'selecionados'
            )
        );
    }


    /**
     * Executa a unificação manual de vários pacientes.
     */
    public function executarManual(
        Request $request,
        UnificacaoPacientesService $service
    ) {

        $validated = $request->validate([
            'idpaciente_principal' => [
                'required',
                'integer',
            ],

            'idpacientes_unificados' => [
                'required',
                'array',
                'min:1',
            ],

            'idpacientes_unificados.*' => [
                'required',
                'integer',
                'distinct',
            ],

            'motivo' => [
                'nullable',
                'string',
                'max:1000',
            ],

            'confirmacao' => [
                'required',
                'accepted',
            ],
        ], [

            'idpaciente_principal.required' =>
                'Informe o paciente principal.',

            'idpacientes_unificados.required' =>
                'Selecione pelo menos um paciente para unificar.',

            'idpacientes_unificados.array' =>
                'Os pacientes selecionados são inválidos.',

            'idpacientes_unificados.min' =>
                'Selecione pelo menos um paciente para unificar.',

            'idpacientes_unificados.*.integer' =>
                'Um dos pacientes selecionados é inválido.',

            'idpacientes_unificados.*.distinct' =>
                'O mesmo paciente foi selecionado mais de uma vez.',

            'confirmacao.required' =>
                'É necessário confirmar a unificação.',

            'confirmacao.accepted' =>
                'É necessário confirmar a unificação.',
        ]);

        try {

            /*
             * Garante que o principal não esteja
             * na lista de duplicados.
             */
            $idsDuplicados =
                collect(
                    $validated[
                        'idpacientes_unificados'
                    ]
                )
                ->map(function ($id) {
                    return (int) $id;
                })
                ->filter(function ($id) use (
                    $validated
                ) {

                    return $id !==
                        (int)
                        $validated[
                            'idpaciente_principal'
                        ];
                })
                ->unique()
                ->values()
                ->all();

            if (empty($idsDuplicados)) {

                throw new \RuntimeException(
                    'Selecione pelo menos um paciente diferente do principal.'
                );
            }

            /*
             * Executa todos os pacientes em uma única transação.
             */
            $idsHistorico =
                $service->unificarManualMultiplos(
                    (int)
                    $validated[
                        'idpaciente_principal'
                    ],
                    $idsDuplicados,
                    $validated['motivo'] ?? null
                );

            $quantidade =
                count($idsHistorico);

            return redirect()
                ->route(
                    'pacientes.unificacoes.index'
                )
                ->with(
                    'success',
                    "Unificação manual realizada com sucesso. {$quantidade} paciente(s) unificado(s)."
                );

        } catch (Throwable $e) {

            report($e);

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }


    /**
     * Desfaz manualmente uma unificação.
     *
     * A execução utiliza o mesmo comando Artisan
     * já validado no ambiente de teste.
     */
    public function desfazer($id)
    {
        $unificacao =
            DB::table('pacientes_unificacoes')
                ->where('id', $id)
                ->first();

        if (!$unificacao) {

            return redirect()
                ->route(
                    'pacientes.unificacoes.index'
                )
                ->with(
                    'error',
                    'Unificação não encontrada.'
                );
        }

        if ($unificacao->desfeito_at !== null) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    'Esta unificação já foi desfeita.'
                );
        }

        /*
         * Reaproveita a mesma rotina do comando que
         * já foi testada manualmente pelo terminal.
         */
        $exitCode =
            \Artisan::call(
                'pacientes:desfazer-unificacao',
                [
                    'id' => $id,
                    '--force' => true,
                ]
            );

        if ($exitCode !== 0) {

            $mensagem =
                trim(
                    \Artisan::output()
                );

            return redirect()
                ->back()
                ->with(
                    'error',
                    $mensagem !== ''
                        ? $mensagem
                        : 'Não foi possível desfazer a unificação.'
                );
        }

        return redirect()
            ->back()
            ->with(
                'success',
                "Unificação {$id} desfeita com sucesso."
            );
    }


    /**
     * Localiza pacientes por:
     *
     * - ID;
     * - CPF;
     * - Cartão SUS;
     * - Nome.
     *
     * Somente pacientes ativos são retornados.
     */
    private function buscarPacientes(
        string $valor
    ) {

        $valor = trim($valor);

        if ($valor === '') {
            return collect();
        }

        /*
         * =====================================================
         * ID
         * =====================================================
         */
        if (ctype_digit($valor)) {

            $paciente =
                DB::table('pacientes')
                    ->where(
                        'idpaciente',
                        (int) $valor
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->first();

            if ($paciente) {

                return collect([
                    $paciente,
                ]);
            }
        }

        /*
         * =====================================================
         * CPF
         * =====================================================
         */
        $cpf =
            preg_replace(
                '/\D+/',
                '',
                $valor
            );

        if ($cpf !== '') {

            $pacientesCpf =
                DB::table('pacientes')
                    ->whereRaw(
                        "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                        [$cpf]
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->orderBy('idpaciente')
                    ->get();

            if ($pacientesCpf->isNotEmpty()) {

                return $pacientesCpf;
            }
        }

        /*
         * =====================================================
         * CARTÃO SUS
         * =====================================================
         */
        $cns = trim($valor);

        if ($cns !== '') {

            /*
             * CNS gravado diretamente em pacientes.
             */
            $pacientesCns =
                DB::table('pacientes')
                    ->whereRaw(
                        "TRIM(COALESCE(cartaosus, '')) = ?",
                        [$cns]
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->orderBy('idpaciente')
                    ->get();

            /*
             * CNS preservado na tabela de identificadores.
             */
            $idsCns =
                DB::table(
                    'pacientes_identificadores'
                )
                ->where('tipo', 'CNS')
                ->where('valor', $cns)
                ->pluck('idpaciente');

            if ($idsCns->isNotEmpty()) {

                $pacientesIdentificadores =
                    DB::table('pacientes')
                        ->whereIn(
                            'idpaciente',
                            $idsCns
                        )
                        ->whereRaw(
                            "COALESCE(apagado, B'0') = B'0'"
                        )
                        ->orderBy('idpaciente')
                        ->get();

                $pacientesCns =
                    $pacientesCns
                        ->merge(
                            $pacientesIdentificadores
                        )
                        ->unique('idpaciente')
                        ->values();
            }

            if ($pacientesCns->isNotEmpty()) {

                return $pacientesCns;
            }
        }

        /*
         * =====================================================
         * NOME
         * =====================================================
         */
        return DB::table('pacientes')
            ->whereRaw(
                "COALESCE(apagado, B'0') = B'0'"
            )
            ->whereRaw(
                "UPPER(TRIM(paciente)) LIKE UPPER(?)",
                ['%' . $valor . '%']
            )
            ->orderBy('paciente')
            ->orderBy('idpaciente')
            ->limit(50)
            ->get();
    }


    /**
     * Mantém o método antigo para compatibilidade.
     */
    private function buscarPaciente(
        string $valor
    ) {

        return $this->buscarPacientes($valor)
            ->first();
    }
}