<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Models\Operadora;
use App\Models\Siaracacor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PsePacienteController extends Controller
{
    /**
     * Exibe o cadastro de um novo paciente dentro do PSE.
     */
    public function create(Request $request)
    {
        $operadoras = Operadora::orderBy(
            'operadora'
        )->get();

        $siaracacors = Siaracacor::orderBy(
            'siaracacordc'
        )->get();

        /*
        |--------------------------------------------------------------------------
        | ID DA AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        */

        $avaliacaoId = $request->get(
            'avaliacao_id'
        );

        /*
        |--------------------------------------------------------------------------
        | GUARDA O CONTEXTO DA AVALIAÇÃO
        |--------------------------------------------------------------------------
        */

        if (!empty($avaliacaoId)) {

            session([
                'pse.paciente.avaliacao_id' => $avaliacaoId
            ]);

        }

        return view(
            'pse.paciente.create',
            compact(
                'operadoras',
                'siaracacors',
                'avaliacaoId'
            )
        );
    }


    /**
     * Pesquisa pacientes para utilização no módulo PSE.
     *
     * Pesquisa por:
     * - Nome;
     * - CPF;
     * - Cartão SUS.
     *
     * Para Cartão SUS também considera os CNS preservados
     * em pacientes_identificadores durante a unificação.
     *
     * Somente pacientes ativos são retornados.
     */
    public function pesquisar(Request $request)
    {
        $busca = trim(
            (string) $request->get('q')
        );

        if ($busca === '') {

            return response()->json([]);

        }


        /*
        |--------------------------------------------------------------------------
        | CPF
        |--------------------------------------------------------------------------
        */

        $cpf = preg_replace(
            '/\D+/',
            '',
            $busca
        );

        if ($cpf !== '') {

            $pacientesCpf = DB::table('pacientes')
                ->select(
                    'idpaciente',
                    'paciente',
                    'cartaosus',
                    'cpf',
                    'datanascimento',
                    'sexo'
                )
                ->whereRaw(
                    "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                    [$cpf]
                )
                ->whereRaw(
                    "COALESCE(apagado, B'0') = B'0'"
                )
                ->orderBy('paciente')
                ->limit(20)
                ->get();

            if ($pacientesCpf->isNotEmpty()) {

                return response()->json(
                    $pacientesCpf->map(
                        function ($paciente) {

                            return [
                                'id' =>
                                    $paciente->idpaciente,

                                'text' =>
                                    $paciente->paciente,

                                'paciente' =>
                                    $paciente->paciente,

                                'sus' =>
                                    $paciente->cartaosus,

                                'cpf' =>
                                    $paciente->cpf,

                                'sexo' =>
                                    $paciente->sexo,

                                'datanascimento' =>
                                    $paciente->datanascimento,
                            ];
                        }
                    )->values()
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CARTÃO SUS
        |--------------------------------------------------------------------------
        */

        $cns = trim($busca);

        if ($cns !== '') {

            /*
            |--------------------------------------------------------------------------
            | CNS gravado diretamente em pacientes
            |--------------------------------------------------------------------------
            */

            $pacientesCns = DB::table('pacientes')
                ->select(
                    'idpaciente',
                    'paciente',
                    'cartaosus',
                    'cpf',
                    'datanascimento',
                    'sexo'
                )
                ->whereRaw(
                    "TRIM(COALESCE(cartaosus, '')) = ?",
                    [$cns]
                )
                ->whereRaw(
                    "COALESCE(apagado, B'0') = B'0'"
                )
                ->orderBy('paciente')
                ->limit(20)
                ->get();


            /*
            |--------------------------------------------------------------------------
            | CNS preservado durante a unificação
            |--------------------------------------------------------------------------
            */

            $idsCns = DB::table(
                'pacientes_identificadores'
            )
                ->where(
                    'tipo',
                    'CNS'
                )
                ->where(
                    'valor',
                    $cns
                )
                ->pluck(
                    'idpaciente'
                );


            if ($idsCns->isNotEmpty()) {

                $pacientesIdentificadores =
                    DB::table('pacientes')
                        ->select(
                            'idpaciente',
                            'paciente',
                            'cartaosus',
                            'cpf',
                            'datanascimento',
                            'sexo'
                        )
                        ->whereIn(
                            'idpaciente',
                            $idsCns
                        )
                        ->whereRaw(
                            "COALESCE(apagado, B'0') = B'0'"
                        )
                        ->orderBy('paciente')
                        ->limit(20)
                        ->get();

                $pacientesCns =
                    $pacientesCns
                        ->merge(
                            $pacientesIdentificadores
                        )
                        ->unique(
                            'idpaciente'
                        )
                        ->values();

            }


            if ($pacientesCns->isNotEmpty()) {

                return response()->json(
                    $pacientesCns->map(
                        function ($paciente) {

                            return [
                                'id' =>
                                    $paciente->idpaciente,

                                'text' =>
                                    $paciente->paciente,

                                'paciente' =>
                                    $paciente->paciente,

                                'sus' =>
                                    $paciente->cartaosus,

                                'cpf' =>
                                    $paciente->cpf,

                                'sexo' =>
                                    $paciente->sexo,

                                'datanascimento' =>
                                    $paciente->datanascimento,
                            ];
                        }
                    )->values()
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | NOME
        |--------------------------------------------------------------------------
        */

        $pacientes = DB::table('pacientes')
            ->select(
                'idpaciente',
                'paciente',
                'cartaosus',
                'cpf',
                'datanascimento',
                'sexo'
            )
            ->whereRaw(
                "COALESCE(apagado, B'0') = B'0'"
            )
            ->whereRaw(
                "UPPER(TRIM(paciente)) LIKE UPPER(?)",
                ['%' . $busca . '%']
            )
            ->orderBy('paciente')
            ->orderBy('idpaciente')
            ->limit(20)
            ->get();


        return response()->json(
            $pacientes->map(
                function ($paciente) {

                    return [
                        'id' =>
                            $paciente->idpaciente,

                        'text' =>
                            $paciente->paciente,

                        'paciente' =>
                            $paciente->paciente,

                        'sus' =>
                            $paciente->cartaosus,

                        'cpf' =>
                            $paciente->cpf,

                        'sexo' =>
                            $paciente->sexo,

                        'datanascimento' =>
                            $paciente->datanascimento,
                    ];
                }
            )->values()
        );
    }


    /**
     * Grava um novo paciente através do módulo PSE.
     */
    public function store(Request $request)
    {
        $request->validate(
            [
                'cpf' => [
                    'required',
                ],

                'paciente' => [
                    'required',
                ],

                'sexo' => [
                    'required',
                    'not_in:0',
                ],

                'datanascimento' => [
                    'nullable',
                    'date',
                ],
            ],
            [
                'cpf.required' =>
                    'Informe o CPF.',

                'paciente.required' =>
                    'Informe o nome do paciente.',

                'sexo.required' =>
                    'Informe o sexo.',

                'sexo.not_in' =>
                    'Informe o sexo.',

                'datanascimento.date' =>
                    'Informe uma data de nascimento válida.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | DADOS DO PACIENTE
        |--------------------------------------------------------------------------
        */

        $dados = $request->except(
            [
                '_token',
                '_method',
                'avaliacao_id',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | NORMALIZA CPF E CNS PARA PESQUISA
        |--------------------------------------------------------------------------
        */

        $cpf = preg_replace(
            '/\D+/',
            '',
            (string) $request->input('cpf')
        );

        $cns = preg_replace(
            '/\D+/',
            '',
            (string) $request->input('cartaosus')
        );


        /*
        |--------------------------------------------------------------------------
        | LOCALIZAÇÃO DO CADASTRO ÚNICO
        |--------------------------------------------------------------------------
        */

        $pacienteCpf = null;

        if ($cpf !== '') {

            $pacienteCpf = DB::table('pacientes')
                ->whereRaw(
                    "regexp_replace(COALESCE(cpf, ''), '\\D', '', 'g') = ?",
                    [$cpf]
                )
                ->orderByRaw(
                    "CASE
                        WHEN COALESCE(apagado, B'0') = B'0'
                        THEN 0
                        ELSE 1
                     END"
                )
                ->orderBy('idpaciente')
                ->first();

        }


        /*
        |--------------------------------------------------------------------------
        | SE O CPF ESTIVER EM CADASTRO UNIFICADO,
        | LOCALIZA O CADASTRO PRINCIPAL
        |--------------------------------------------------------------------------
        */

        if (
            $pacienteCpf &&
            $pacienteCpf->apagado
        ) {

            $unificacaoCpf =
                DB::table('pacientes_unificacoes')
                    ->where(
                        'idpaciente_unificado',
                        $pacienteCpf->idpaciente
                    )
                    ->orderByDesc('id')
                    ->first();


            if ($unificacaoCpf) {

                $pacienteCpf =
                    DB::table('pacientes')
                        ->where(
                            'idpaciente',
                            $unificacaoCpf->idpaciente_principal
                        )
                        ->whereRaw(
                            "COALESCE(apagado, B'0') = B'0'"
                        )
                        ->first();

            }

        }


        /*
        |--------------------------------------------------------------------------
        | LOCALIZA PELO CNS
        |--------------------------------------------------------------------------
        */

        $pacienteCns = null;

        if ($cns !== '') {

            /*
            |--------------------------------------------------------------------------
            | CNS ATUAL
            |--------------------------------------------------------------------------
            */

            $pacienteCns =
                DB::table('pacientes')
                    ->whereRaw(
                        "regexp_replace(COALESCE(cartaosus, ''), '\\D', '', 'g') = ?",
                        [$cns]
                    )
                    ->whereRaw(
                        "COALESCE(apagado, B'0') = B'0'"
                    )
                    ->orderBy('idpaciente')
                    ->first();


            /*
            |--------------------------------------------------------------------------
            | CNS ANTIGO PRESERVADO NA UNIFICAÇÃO
            |--------------------------------------------------------------------------
            */

            if (!$pacienteCns) {

                $idPacienteIdentificador =
                    DB::table(
                        'pacientes_identificadores'
                    )
                        ->where(
                            'tipo',
                            'CNS'
                        )
                        ->whereRaw(
                            "regexp_replace(valor, '\\D', '', 'g') = ?",
                            [$cns]
                        )
                        ->value(
                            'idpaciente'
                        );


                if ($idPacienteIdentificador) {

                    $pacienteCns =
                        DB::table('pacientes')
                            ->where(
                                'idpaciente',
                                $idPacienteIdentificador
                            )
                            ->whereRaw(
                                "COALESCE(apagado, B'0') = B'0'"
                            )
                            ->first();

                }

            }

        }


        /*
        |--------------------------------------------------------------------------
        | CPF E CNS ENCONTRADOS EM PESSOAS DIFERENTES
        |--------------------------------------------------------------------------
        */

        if (
            $pacienteCpf &&
            $pacienteCns &&
            $pacienteCpf->idpaciente !=
                $pacienteCns->idpaciente
        ) {

            return back()
                ->withInput()
                ->withErrors([
                    'cpf' =>
                        'O CPF e o Cartão SUS informados pertencem a cadastros diferentes. Verifique os dados antes de continuar.',
                ]);

        }


        /*
        |--------------------------------------------------------------------------
        | UTILIZA CADASTRO EXISTENTE
        |--------------------------------------------------------------------------
        */

        $pacienteExistente =
            $pacienteCpf
            ?: $pacienteCns;


        /*
        |--------------------------------------------------------------------------
        | SE NÃO EXISTIR, CRIA O PACIENTE
        |--------------------------------------------------------------------------
        */

        if (!$pacienteExistente) {

            /*
            |--------------------------------------------------------------------------
            | CONFIGURAÇÃO DO SISTEMA
            |--------------------------------------------------------------------------
            */

            $dados['idsisconfig'] =
                Auth::user()->idsisconfig;


            /*
            |--------------------------------------------------------------------------
            | UNIDADE
            |--------------------------------------------------------------------------
            */

            if (
                empty(
                    $dados['idunidade']
                )
            ) {

                $dados['idunidade'] =
                    Auth::user()->idunidade;

            }


            /*
            |--------------------------------------------------------------------------
            | CADASTRA O PACIENTE
            |--------------------------------------------------------------------------
            */

            $paciente = Paciente::create(
                $dados
            );

        } else {

            /*
            |--------------------------------------------------------------------------
            | UTILIZA O CADASTRO ÚNICO EXISTENTE
            |--------------------------------------------------------------------------
            */

            $paciente =
                Paciente::findOrFail(
                    $pacienteExistente->idpaciente
                );

        }


        /*
        |--------------------------------------------------------------------------
        | RETORNO PARA EDIÇÃO DE AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        */

        $avaliacaoId =
            $request->input(
                'avaliacao_id'
            )
            ?: session(
                'pse.paciente.avaliacao_id'
            );


        if (!empty($avaliacaoId)) {

            DB::table('pse_avaliacoes')
                ->where('id', $avaliacaoId)
                ->update([
                    'idpaciente' =>
                        $paciente->idpaciente,

                    'updated_at' =>
                        now(),
                ]);

            session()->forget(
                'pse.paciente.avaliacao_id'
            );

            return redirect()->route(
                'pse.edit',
                [
                    'id' => $avaliacaoId,
                ]
            )->with(
                'success',
                'Paciente cadastrado com sucesso.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | RETORNO PARA NOVA AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        */

        return redirect()->route(
            'pse.create',
            [
                'paciente_id' =>
                    $paciente->idpaciente,
            ]
        )->with(
            'success',
            $pacienteExistente
                ? 'Cadastro existente localizado e utilizado com sucesso.'
                : 'Paciente cadastrado com sucesso.'
        );
    }


    /**
     * Exibe o cadastro do paciente para edição dentro do PSE.
     */
    public function edit(
        Request $request,
        $id
    ) {

        $paciente = Paciente::leftJoin(
                'unidades',
                'pacientes.idunidade',
                '=',
                'unidades.idunidade'
            )
            ->where(
                'pacientes.idpaciente',
                $id
            )
            ->select(
                'pacientes.*',
                'unidades.unidade as unidade'
            )
            ->firstOrFail();


        $operadoras = Operadora::orderBy(
            'operadora'
        )->get();


        $siaracacors = Siaracacor::orderBy(
            'siaracacordc'
        )->get();


        /*
        |--------------------------------------------------------------------------
        | ID DA AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        */

        $avaliacaoId =
            $request->get(
                'avaliacao_id'
            );


        /*
        |--------------------------------------------------------------------------
        | GUARDA O CONTEXTO DA AVALIAÇÃO
        |--------------------------------------------------------------------------
        |
        | Enquanto o usuário estiver editando o paciente através do PSE,
        | mantemos o ID da avaliação na sessão.
        |
        */

        if (!empty($avaliacaoId)) {

            session([
                'pse.paciente.avaliacao_id' =>
                    $avaliacaoId
            ]);

        } else {

            $avaliacaoId =
                session(
                    'pse.paciente.avaliacao_id'
                );

        }


        return view(
            'pse.paciente.edit',
            compact(
                'paciente',
                'operadoras',
                'siaracacors',
                'avaliacaoId'
            )
        );
    }


    /**
     * Atualiza o paciente através do PSE.
     */
    public function update(
        Request $request,
        $id
    ) {

        $paciente = Paciente::findOrFail(
            $id
        );


        /*
        |--------------------------------------------------------------------------
        | VALIDAÇÃO
        |--------------------------------------------------------------------------
        */

        $request->validate(
            [
                'cpf' => [
                    'required',
                    Rule::unique(
                        'pacientes',
                        'cpf'
                    )->ignore(
                        $paciente->idpaciente,
                        'idpaciente'
                    ),
                ],
            ],
            [
                'cpf.required' =>
                    'Informe o CPF.',

                'cpf.unique' =>
                    'Já existe um paciente cadastrado com este CPF.',
            ]
        );


        /*
        |--------------------------------------------------------------------------
        | ATUALIZAÇÃO
        |--------------------------------------------------------------------------
        */

        $dados = $request->except(
            [
                '_token',
                '_method',
                'unidade',
                'avaliacao_id',
            ]
        );


        $paciente->update(
            $dados
        );


        /*
        |--------------------------------------------------------------------------
        | RECUPERA A AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        |
        | Primeiro tenta o formulário.
        | Se não vier, utiliza o contexto salvo quando a tela
        | de edição do paciente foi aberta pelo PSE.
        |
        */

        $avaliacaoId =
            $request->input(
                'avaliacao_id'
            )
            ?: session(
                'pse.paciente.avaliacao_id'
            );


        /*
        |--------------------------------------------------------------------------
        | RETORNO PARA A AVALIAÇÃO PSE
        |--------------------------------------------------------------------------
        */

        if (!empty($avaliacaoId)) {

            session()->forget(
                'pse.paciente.avaliacao_id'
            );

            return redirect()->route(
                'pse.edit',
                [
                    'id' => $avaliacaoId,
                ]
            )->with(
                'success',
                'Paciente atualizado com sucesso.'
            );
        }


        /*
        |--------------------------------------------------------------------------
        | SEGURANÇA
        |--------------------------------------------------------------------------
        |
        | Se a tela foi acessada diretamente, sem contexto de avaliação,
        | não enviamos para /buscapaciente.
        |
        | O retorno continua dentro do módulo PSE.
        |
        */

        return redirect()
            ->route(
                'pse.create',
                [
                    'paciente_id' =>
                        $paciente->idpaciente,
                ]
            )
            ->with(
                'success',
                'Paciente atualizado com sucesso.'
            );
    }
}