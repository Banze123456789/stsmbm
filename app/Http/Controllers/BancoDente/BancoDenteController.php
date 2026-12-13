<?php

namespace App\Http\Controllers\BancoDente;

use App\Http\Controllers\Controller;

use App\Models\BancoDente\BancoDente;

use App\Models\BancoDente\BancoDentePermissao;

use App\Models\Paciente;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\DB;

use Illuminate\Support\Facades\Log;

use Throwable;

class BancoDenteController extends Controller

{

    /**

     * Lista os registros do Banco de Dentes

     * somente da unidade do usuário logado.

     */

    public function index(Request $request)

    {

        $idunidade = Auth::user()->idunidade;

        $query = BancoDente::with('paciente')

            ->where('idunidade', $idunidade);

        /*

         * Filtro por paciente.

         */

        if ($request->filled('paciente')) {

            $paciente = trim($request->paciente);

            $query->whereHas('paciente', function ($q) use ($paciente) {

                $q->where('paciente', 'ilike', '%' . $paciente . '%')

                    ->orWhere('cpf', 'ilike', '%' . $paciente . '%');

            });

        }

        /*

         * Filtro por código de rastreabilidade.

         */

        if ($request->filled('codigo_rastreabilidade')) {

            $codigo = trim($request->codigo_rastreabilidade);

            $query->where(

                'codigo_rastreabilidade',

                'ilike',

                '%' . $codigo . '%'

            );

        }

        /*

         * Filtro por data inicial.

         */

        if ($request->filled('data_inicial')) {

            $query->whereDate(

                'data_extracao',

                '>=',

                $request->data_inicial

            );

        }

        /*

         * Filtro por data final.

         */

        if ($request->filled('data_final')) {

            $query->whereDate(

                'data_extracao',

                '<=',

                $request->data_final

            );

        }

        /*

         * Filtro pelo TCLE.

         */

        if ($request->filled('tcle_pep')) {

            $query->where(

                'tcle_pep',

                $request->tcle_pep

            );

        }

        $registros = $query

            ->orderByDesc('data_extracao')

            ->orderByDesc('id')

            ->paginate(15)

            ->withQueryString();

        return view(

            'banco_dentes.index',

            compact('registros')

        );

    }

    /**

     * Abre a tela de cadastro.

     */

    public function create(Request $request)

    {

        $paciente = null;

        if ($request->filled('idpaciente')) {

            $paciente = Paciente::find($request->idpaciente);

        }

        return view(

            'banco_dentes.create',

            compact('paciente')

        );

    }

    /**

     * Salva um novo registro.

     *

     * Gera automaticamente o código de rastreabilidade:

     *

     * cod_servico + DDMMAAAA + sequência diária

     *

     * Exemplo:

     * 2803102026001

     */

    public function store(Request $request)

    {

        $request->validate([

            'idpaciente' => [

                'required',

                'integer',

            ],

            'data_extracao' => [

                'required',

                'date',

                'before_or_equal:today',

            ],

            'dentes_extraidos' => [

                'required',

                'string',

            ],

            'tcle_pep' => [

                'accepted',

            ],

            'observacoes' => [

                'nullable',

                'string',

            ],

        ], [

            'idpaciente.required' =>

                'Selecione o paciente.',

            'data_extracao.required' =>

                'Informe a data da extração.',

            'data_extracao.date' =>

                'Informe uma data válida.',

            'data_extracao.before_or_equal' =>

                'A data da extração não pode ser futura.',

            'dentes_extraidos.required' =>

                'Informe os dentes extraídos.',

            'tcle_pep.accepted' => 'Marque TCLE registrado para salvar o registro.',

        ]);

        /*

         * Garante que o paciente informado realmente existe.

         */

        $paciente = Paciente::findOrFail(

            $request->idpaciente

        );

        /*

         * A unidade vem sempre do usuário logado.

         * Nunca recebemos idunidade pelo formulário.

         */

        $idunidade = Auth::user()->idunidade;

        /*

         * A data utilizada na rastreabilidade é a

         * própria data da extração informada no cadastro.

         */

        $dataExtracao = $request->date('data_extracao');

        /*

         * Busca a unidade antes de iniciar a transação.

         */

        $unidade = DB::table('unidades')

            ->where('idunidade', $idunidade)

            ->first();

        /*

         * Se a unidade não existir, retorna para o formulário

         * com mensagem amigável.

         */

        if (!$unidade) {

            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'A unidade vinculada ao seu usuário não foi encontrada. Procure o administrador do sistema para verificar o cadastro da unidade.'

                );

        }

        /*

         * O código de serviço é obrigatório para gerar

         * o código de rastreabilidade.

         */

        if (

            $unidade->cod_servico === null ||

            trim((string) $unidade->cod_servico) === ''

        ) {

            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'A unidade vinculada ao seu usuário não possui código de serviço cadastrado. Procure o administrador do sistema para regularizar o cadastro da unidade.'

                );

        }

        /*

         * Toda a geração da sequência e gravação do registro

         * acontece dentro de uma transação.

         */

        try {

        DB::transaction(function () use (

            $idunidade,

            $dataExtracao,

            $paciente,

            $request,

            $unidade

        ) {

            /*

             * Garante que exista uma linha para a combinação

             * unidade + data.

             *

             * O ON CONFLICT evita erro caso dois usuários

             * tentem criar a primeira sequência simultaneamente.

             */

            DB::statement(

                '

                INSERT INTO banco_dentes_sequencias

                    (idunidade, data, ultimo_numero, created_at, updated_at)

                VALUES

                    (?, ?, 0, NOW(), NOW())

                ON CONFLICT (idunidade, data)

                DO NOTHING

                ',

                [

                    $idunidade,

                    $dataExtracao->format('Y-m-d'),

                ]

            );

            /*

             * Bloqueia a linha da sequência para que dois

             * usuários não recebam o mesmo número.

             */

            $sequencia = DB::table('banco_dentes_sequencias')

                ->where('idunidade', $idunidade)

                ->whereDate(

                    'data',

                    $dataExtracao->format('Y-m-d')

                )

                ->lockForUpdate()

                ->first();

            if (!$sequencia) {

                throw new RuntimeException(

                    'Não foi possível controlar a sequência de rastreabilidade.'

                );

            }

            /*

             * Próximo número da unidade naquele dia.

             */

            $numero = ((int) $sequencia->ultimo_numero) + 1;

            /*

             * Atualiza o último número utilizado.

             */

            DB::table('banco_dentes_sequencias')

                ->where('id', $sequencia->id)

                ->update([

                    'ultimo_numero' => $numero,

                    'updated_at' => now(),

                ]);

            /*

             * Data no formato DDMMAAAA.

             *

             * Exemplo:

             * 03/10/2026 -> 03102026

             */

            $dataCodigo = $dataExtracao->format('dmy');

            /*

             * Sequência sempre com 3 posições.

             *

             * 1   -> 001

             * 12  -> 012

             * 123 -> 123

             */

            $numeroFormatado = str_pad(

                (string) $numero,

                3,

                '0',

                STR_PAD_LEFT

            );

            /*

             * Código final:

             *

             * cod_servico + DDMMAAAA + sequência

             *

             * Exemplo:

             * 28 + 03102026 + 001

             * = 2803102026001

             */

            $codigoRastreabilidade =

                $unidade->cod_servico .

                $dataCodigo .

                $numeroFormatado;

            /*

             * Grava o registro do Banco de Dentes.

             */

            BancoDente::create([

                'codigo_rastreabilidade' =>

                    $codigoRastreabilidade,

                'idunidade' =>

                    $idunidade,

                'idpaciente' =>

                    $paciente->idpaciente,

                'data_extracao' =>

                    $dataExtracao,

                'dentes_extraidos' =>

                    trim($request->dentes_extraidos),

                'tcle_pep' =>

                    $request->boolean('tcle_pep'),

                'observacoes' =>

                    $request->filled('observacoes')

                        ? trim($request->observacoes)

                        : null,

            ]);

        });

        } catch (Throwable $e) {

            Log::error(

                'Erro ao gravar registro no Banco de Dentes.',

                [

                    'usuario_id' => Auth::id(),

                    'idunidade' => Auth::user()->idunidade ?? null,

                    'idpaciente' => $request->idpaciente ?? null,

                    'data_extracao' => $request->data_extracao ?? null,

                    'dentes_extraidos' => $request->dentes_extraidos ?? null,

                    'exception' => $e,

                ]

            );

            return redirect()

                ->back()

                ->withInput()

                ->with(

                    'error',

                    'O registro não pôde ser salvo. Detalhe técnico: ' . $e->getMessage()

                );

        }

        return redirect()

            ->route('banco-dentes.index')

            ->with(

                'success',

                'Registro do Banco de Dentes cadastrado com sucesso.'

            );

    }

    /**

     * Abre a tela de edição.

     */

    public function edit(BancoDente $bancoDente)

    {

        /*

         * O usuário somente pode editar

         * registros da própria unidade.

         */

        if (

            $bancoDente->idunidade

            != Auth::user()->idunidade

        ) {

            abort(403);

        }

        $bancoDente->load('paciente');

        return view(

            'banco_dentes.edit',

            compact('bancoDente')

        );

    }

    /**

     * Atualiza um registro existente.

     */

    public function update(

        Request $request,

        BancoDente $bancoDente

    ) {

        /*

         * Impede alteração de registros

         * pertencentes a outra unidade.

         */

        if (

            $bancoDente->idunidade

            != Auth::user()->idunidade

        ) {

            abort(403);

        }

        $request->validate([

            'idpaciente' => [

                'required',

                'integer',

            ],

            'data_extracao' => [

                'required',

                'date',

                'before_or_equal:today',

            ],

            'dentes_extraidos' => [

                'required',

                'string',

            ],

            'tcle_pep' => [

                'accepted',

            ],

            'observacoes' => [

                'nullable',

                'string',

            ],

        ], [

            'idpaciente.required' =>

                'Selecione o paciente.',

            'data_extracao.required' =>

                'Informe a data da extração.',

            'data_extracao.date' =>

                'Informe uma data válida.',

            'data_extracao.before_or_equal' =>

                'A data da extração não pode ser futura.',

            'dentes_extraidos.required' =>

                'Informe os dentes extraídos.',

            'tcle_pep.accepted' => 'Marque TCLE registrado para salvar o registro.',

        ]);

        /*

         * Garante que o paciente informado existe.

         */

        $paciente = Paciente::findOrFail(

            $request->idpaciente

        );

        /*

         * Não alteramos idunidade.

         *

         * O código de rastreabilidade também não é alterado.

         * Ele é o código original gerado no momento do cadastro.

         */

        $bancoDente->update([

            'idpaciente' =>

                $paciente->idpaciente,

            'data_extracao' =>

                $request->data_extracao,

            'dentes_extraidos' =>

                trim($request->dentes_extraidos),

            'tcle_pep' =>

                $request->boolean('tcle_pep'),

            'observacoes' =>

                $request->filled('observacoes')

                    ? trim($request->observacoes)

                    : null,

        ]);

        return redirect()

            ->route('banco-dentes.index')

            ->with(

                'success',

                'Registro do Banco de Dentes atualizado com sucesso.'

            );

    }

    /**

     * Exclui um registro.

     */

    public function destroy(BancoDente $bancoDente)

    {

        /*

         * Impede exclusão de registros

         * pertencentes a outra unidade.

         */

        if (

            $bancoDente->idunidade

            != Auth::user()->idunidade

        ) {

            abort(403);

        }

        $bancoDente->delete();

        return redirect()

            ->route('banco-dentes.index')

            ->with(

                'success',

                'Registro do Banco de Dentes excluído com sucesso.'

            );

    }

    /**

     * Busca pacientes para o cadastro do Banco de Dentes.

     *

     * Permite pesquisar por:

     * - Nome

     * - CPF

     * - CNS

     */

    public function buscarPaciente(Request $request)

    {

        $termo = trim(

            $request->get('term', '')

        );

        if ($termo === '') {

            return response()->json([]);

        }

        $pacientes = Paciente::query()

            ->select([

                'idpaciente',

                'paciente',

                'datanascimento',

                'cpf',

                'cartaosus',

            ])

            ->where(function ($query) use ($termo) {

                $query->where(

                    'paciente',

                    'ilike',

                    '%' . $termo . '%'

                )

                ->orWhere(

                    'cpf',

                    'ilike',

                    '%' . $termo . '%'

                )

                ->orWhere(

                    'cartaosus',

                    'ilike',

                    '%' . $termo . '%'

                );

            })

            ->where(function ($query) {

                $query->whereNull('apagado')

                    ->orWhere('apagado', false)

                    ->orWhere('apagado', 0);

            })

            ->orderBy('paciente')

            ->limit(20)

            ->get();

        return response()->json(

            $pacientes->map(function ($paciente) {

                return [

                    'id' =>

                        $paciente->idpaciente,

                    'label' =>

                        $paciente->paciente,

                    'value' =>

                        $paciente->paciente,

                    'idpaciente' =>

                        $paciente->idpaciente,

                    'paciente' =>

                        $paciente->paciente,

                    'datanascimento' =>

                        $paciente->datanascimento,

                    'cpf' =>

                        $paciente->cpf,

                    'cartaosus' =>

                        $paciente->cartaosus,

                ];

            })

        );

    }

    /**

     * Retorna os dados de um paciente selecionado.

     */

    public function paciente($idpaciente)

    {

        $paciente = Paciente::query()

            ->select([

                'idpaciente',

                'paciente',

                'datanascimento',

                'cpf',

                'cartaosus',

            ])

            ->findOrFail($idpaciente);

        return response()->json([

            'idpaciente' =>

                $paciente->idpaciente,

            'paciente' =>

                $paciente->paciente,

            'datanascimento' =>

                $paciente->datanascimento,

            'cpf' =>

                $paciente->cpf,

            'cartaosus' =>

                $paciente->cartaosus,

        ]);

    }

    /**

     * Exporta a lista do Banco de Dentes para Excel.

     *

     * Utiliza os mesmos filtros da tela de listagem

     * e somente os registros da unidade do usuário logado.

     */

    public function exportarExcelLista(Request $request)

    {

        $idunidade = Auth::user()->idunidade;

        $query = BancoDente::with('paciente')

            ->where('idunidade', $idunidade);

        if ($request->filled('paciente')) {

            $paciente = trim($request->paciente);

            $query->whereHas('paciente', function ($q) use ($paciente) {

                $q->where('paciente', 'ilike', '%' . $paciente . '%')

                    ->orWhere('cpf', 'ilike', '%' . $paciente . '%');

            });

        }

        /*

         * Filtro por código de rastreabilidade.

         */

        if ($request->filled('codigo_rastreabilidade')) {

            $codigo = trim($request->codigo_rastreabilidade);

            $query->where(

                'codigo_rastreabilidade',

                'ilike',

                '%' . $codigo . '%'

            );

        }

        if ($request->filled('data_inicial')) {

            $query->whereDate(

                'data_extracao',

                '>=',

                $request->data_inicial

            );

        }

        if ($request->filled('data_final')) {

            $query->whereDate(

                'data_extracao',

                '<=',

                $request->data_final

            );

        }

        if ($request->filled('tcle_pep')) {

            $query->where(

                'tcle_pep',

                $request->tcle_pep

            );

        }

        $registros = $query

            ->orderByDesc('data_extracao')

            ->orderByDesc('id')

            ->get();

        $nomeArquivo = 'banco_dentes_lista_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($registros) {

            echo "\xEF\xBB\xBF";

            echo '<html><head><meta charset="UTF-8"></head><body>';

            echo '<table border="1">';

            echo '<tr>';

            echo '<th>Nº</th>';

            echo '<th>Código de Rastreabilidade</th>';

            echo '<th>Data da Extração</th>';

            echo '<th>Paciente</th>';

            echo '<th>Nascimento</th>';

            echo '<th>CPF</th>';

            echo '<th>Dentes Extraídos</th>';

            echo '<th>TCLE / PEP</th>';

            echo '<th>Observação</th>';

            echo '</tr>';

            foreach ($registros as $registro) {

                $paciente = $registro->paciente;

                echo '<tr>';

                echo '<td>' . e($registro->id) . '</td>';

                echo '<td>' . e($registro->codigo_rastreabilidade ?: '-') . '</td>';

                echo '<td>' . e(optional($registro->data_extracao)->format('d/m/Y') ?? '-') . '</td>';

                echo '<td>' . e($paciente->paciente ?? '-') . '</td>';

                echo '<td>' . e(

                    $paciente && $paciente->datanascimento

                        ? \Carbon\Carbon::parse($paciente->datanascimento)->format('d/m/Y')

                        : '-'

                ) . '</td>';

                echo '<td>' . e($paciente->cpf ?? '-') . '</td>';

                echo '<td>' . e($registro->dentes_extraidos ?: '-') . '</td>';

                echo '<td>' . ($registro->tcle_pep ? 'SIM' : 'NÃO') . '</td>';

                echo '<td>' . e($registro->observacoes ?: '-') . '</td>';

                echo '</tr>';

            }

            echo '</table></body></html>';

        }, $nomeArquivo, [

            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',

        ]);

    }

    /**

     * Exporta o relatório geral para Excel sem dependências externas.

     *

     * O arquivo é gerado em HTML compatível com Excel e utiliza

     * exatamente os mesmos filtros do relatório exibido na tela.

     */

    public function exportarRelatorioExcel(Request $request)

    {

        $this->verificarAcessoRelatorio();

        $query = BancoDente::with('paciente')

            ->whereNotNull('codigo_rastreabilidade');

        if ($request->filled('idunidade')) {

            $query->where('idunidade', $request->idunidade);

        }

        if ($request->filled('data_inicial')) {

            $query->whereDate(

                'data_extracao',

                '>=',

                $request->data_inicial

            );

        }

        if ($request->filled('data_final')) {

            $query->whereDate(

                'data_extracao',

                '<=',

                $request->data_final

            );

        }

        if ($request->filled('codigo_rastreabilidade')) {

            $codigo = trim($request->codigo_rastreabilidade);

            $query->where(

                'codigo_rastreabilidade',

                'ilike',

                '%' . $codigo . '%'

            );

        }

        $registros = $query

            ->orderByDesc('data_extracao')

            ->orderByDesc('id')

            ->get();

        $unidades = DB::table('unidades')

            ->select('idunidade', 'cod_servico', 'unidade', 'os')

            ->whereRaw("UPPER(COALESCE(os, '')) = 'CEJAM'")

            ->whereIn('idunidade', $registros->pluck('idunidade')->unique())

            ->get()

            ->keyBy('idunidade');

        $nomeArquivo = 'relatorio_banco_dentes_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($registros, $unidades) {

            echo "\xEF\xBB\xBF";

            echo '<html><head><meta charset="UTF-8"></head><body>';

            echo '<table border="1">';

            echo '<tr>';

            echo '<th>Código de Rastreabilidade</th>';

            echo '<th>Unidade</th>';

            echo '<th>Paciente</th>';

            echo '<th>Data da Extração</th>';

            echo '<th>Dentes Permanentes</th>';

            echo '<th>Dentes Decíduos</th>';

            echo '<th>Supranumerários Q1 - Superior Direito</th>';

            echo '<th>Supranumerários Q2 - Superior Esquerdo</th>';

            echo '<th>Supranumerários Q3 - Inferior Esquerdo</th>';

            echo '<th>Supranumerários Q4 - Inferior Direito</th>';

            echo '<th>Total de Supranumerários</th>';

            echo '<th>TCLE / PEP</th>';

            echo '<th>Observações</th>';

            echo '</tr>';

            foreach ($registros as $registro) {

                $unidade = $unidades->get($registro->idunidade);

                $paciente = optional($registro->paciente)->paciente;

                $textoOdontograma = (string) ($registro->dentes_extraidos ?? '');

                $dentesPermanentes = [];

                $dentesDeciduos = [];

                $supranumerarios = [1 => 0, 2 => 0, 3 => 0, 4 => 0];

                if (preg_match('/Permanentes:\*\*\*\***\\\\\\\\\\\***\*&#x73;\*\*\*([^|]\*)/iu', $textoOdontograma, $matchPermanentes)) {

                    $dentesPermanentes = array_values(array_filter(array_map('trim', explode(',', trim($matchPermanentes[1]))), function ($valor) {

                        return $valor !== '' && $valor !== '-';

                    }));

                }

                if (preg_match('/Dec[ií]duos:\*\*\*\***\\\\\\\\\\\***\*&#x73;\*\*\*([^|]\*)/iu', $textoOdontograma, $matchDeciduos)) {

                    $dentesDeciduos = array_values(array_filter(array_map('trim', explode(',', trim($matchDeciduos[1]))), function ($valor) {

                        return $valor !== '' && $valor !== '-';

                    }));

                }

                if (preg_match('/Supranumer[aá]rios:\*\*\*\***\\\\\\\\\\\***\*&#x73;\*\*\*([^|]\*)/iu', $textoOdontograma, $matchSupranumerarios)) {

                    preg_match_all('/Q([1-4])\*\*\*\***\\\\\\\\\\\***\*&#x73;\*\*\*=\*\*\*\***\\\\\\\\\\\***\*&#x73;\*\*\*(\*\*\*\***\\\\\\\\\\\***\*&#x64;\*\*+)/iu', $matchSupranumerarios[1], $matchesSupranumerarios, PREG_SET_ORDER);

                    foreach ($matchesSupranumerarios as $itemSupranumerario) {

                        $supranumerarios[(int) $itemSupranumerario[1]] = (int) $itemSupranumerario[2];

                    }

                }

                $totalSupranumerarios = array_sum($supranumerarios);

                echo '<tr>';

                echo '<td>' . e($registro->codigo_rastreabilidade) . '</td>';

                echo '<td>' . e($unidade?->unidade ?? $registro->idunidade) . '</td>';

                echo '<td>' . e($paciente ?: '-') . '</td>';

                echo '<td>' . e(optional($registro->data_extracao)->format('d/m/Y') ?? '-') . '</td>';

                echo '<td>' . e($dentesPermanentes ? implode(', ', $dentesPermanentes) : '-') . '</td>';

                echo '<td>' . e($dentesDeciduos ? implode(', ', $dentesDeciduos) : '-') . '</td>';

                echo '<td>' . e($supranumerarios[1]) . '</td>';

                echo '<td>' . e($supranumerarios[2]) . '</td>';

                echo '<td>' . e($supranumerarios[3]) . '</td>';

                echo '<td>' . e($supranumerarios[4]) . '</td>';

                echo '<td>' . e($totalSupranumerarios) . '</td>';

                echo '<td>' . ($registro->tcle_pep ? 'SIM' : 'NÃO') . '</td>';

                echo '<td>' . e($registro->observacoes ?: '-') . '</td>';

                echo '</tr>';

            }

            echo '</table></body></html>';

        }, $nomeArquivo, [

            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',

        ]);

    }

    /**

     * Relatório geral do Banco de Dentes.

     *

     * Consulta registros de todas as unidades.

     */

    /**

     * Exporta uma linha por dente, repetindo os dados do registro e do paciente.

     * Mantém os mesmos filtros do relatório geral.

     */

    public function exportarRelatorioExcelPorDente(Request $request)

    {

        $this->verificarAcessoRelatorio();

        $query = BancoDente::with('paciente')

            ->whereNotNull('codigo_rastreabilidade');

        if ($request->filled('idunidade')) {

            $query->where('idunidade', $request->idunidade);

        }

        if ($request->filled('data_inicial')) {

            $query->whereDate('data_extracao', '>=', $request->data_inicial);

        }

        if ($request->filled('data_final')) {

            $query->whereDate('data_extracao', '<=', $request->data_final);

        }

        if ($request->filled('codigo_rastreabilidade')) {

            $query->where('codigo_rastreabilidade', 'ilike', '%' . trim($request->codigo_rastreabilidade) . '%');

        }

        $registros = $query

            ->orderByDesc('data_extracao')

            ->orderByDesc('id')

            ->get();

        $unidades = DB::table('unidades')

            ->select('idunidade', 'unidade')

            ->whereIn('idunidade', $registros->pluck('idunidade')->unique())

            ->get()

            ->keyBy('idunidade');

        $nomeArquivo = 'relatorio_banco_dentes_por_dente_' . now()->format('Ymd_His') . '.xls';

        return response()->streamDownload(function () use ($registros, $unidades) {

            echo "\xEF\xBB\xBF";

            echo '<html><head><meta charset="UTF-8"></head><body><table border="1">';

            echo '<tr>';

            foreach ([

                'Código de Rastreabilidade',

                'Unidade',

                'Paciente',

                'Data da Extração',

                'Tipo de Dente',

                'Dente / Quadrante',

                'TCLE / PEP',

                'Observações',

            ] as $cabecalho) {

                echo '<th>' . e($cabecalho) . '</th>';

            }

            echo '</tr>';

            foreach ($registros as $registro) {

                $texto = (string) ($registro->dentes_extraidos ?? '');

                $permanentes = [];

                $deciduos = [];

                $supranumerarios = [1 => 0, 2 => 0, 3 => 0, 4 => 0];

                if (preg_match('/Permanentes:\*\*\*\***\s**\*\*\*\*\*([^|]\*)/iu', $texto, $m)) {

                    $permanentes = array_values(array_filter(array_map('trim', explode(',', trim($m[1]))), function ($v) {

                        return $v !== '' && $v !== '-';

                    }));

                }

                if (preg_match('/Dec[ií]duos:\*\*\*\***\s**\*\*\*\*\*([^|]\*)/iu', $texto, $m)) {

                    $deciduos = array_values(array_filter(array_map('trim', explode(',', trim($m[1]))), function ($v) {

                        return $v !== '' && $v !== '-';

                    }));

                }

                if (preg_match('/Supranumer[aá]rios:\*\*\*\***\s**\*\*\*\*\*([^|]\*)/iu', $texto, $m)) {

                    preg_match_all('/Q([1-4])\*\*\*\***\s**\*\*\*\*\*=\*\*\*\***\s**\*\*\*\*\*(\*\*\*\***\d**\*\*\*\*+)/iu', $m[1], $matches, PREG_SET_ORDER);

                    foreach ($matches as $item) {

                        $supranumerarios[(int) $item[1]] = (int) $item[2];

                    }

                }

                $dentes = [];

                foreach ($permanentes as $dente) {

                    $dentes[] = ['Permanente', $dente];

                }

                foreach ($deciduos as $dente) {

                    $dentes[] = ['Decíduo', $dente];

                }

                $nomesQuadrantes = [

                    1 => 'Q1 - Superior direito',

                    2 => 'Q2 - Superior esquerdo',

                    3 => 'Q3 - Inferior esquerdo',

                    4 => 'Q4 - Inferior direito',

                ];

                foreach ($supranumerarios as $quadrante => $quantidade) {

                    for ($i = 1; $i <= $quantidade; $i++) {

                        $dentes[] = ['Supranumerário', $nomesQuadrantes[$quadrante] . ' - unidade ' . $i];

                    }

                }

                $unidade = $unidades->get($registro->idunidade);

                $paciente = optional($registro->paciente)->paciente;

                foreach ($dentes as [$tipoDente, $identificacaoDente]) {

                    echo '<tr>';

                    echo '<td>' . e($registro->codigo_rastreabilidade) . '</td>';

                    echo '<td>' . e($unidade?->unidade ?? $registro->idunidade) . '</td>';

                    echo '<td>' . e($paciente ?: '-') . '</td>';

                    echo '<td>' . e(optional($registro->data_extracao)->format('d/m/Y') ?? '-') . '</td>';

                    echo '<td>' . e($tipoDente) . '</td>';

                    echo '<td>' . e($identificacaoDente) . '</td>';

                    echo '<td>' . ($registro->tcle_pep ? 'SIM' : 'NÃO') . '</td>';

                    echo '<td>' . e($registro->observacoes ?: '-') . '</td>';

                    echo '</tr>';

                }

            }

            echo '</table></body></html>';

        }, $nomeArquivo, [

            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',

        ]);

    }

    public function relatorio(Request $request)

    {

        $this->verificarAcessoRelatorio();

        $unidades = DB::table('unidades')

            ->select('idunidade', 'cod_servico', 'unidade', 'os')

            ->whereRaw("UPPER(COALESCE(os, '')) = 'CEJAM'")

            ->orderBy('unidade')

            ->get();

        $query = BancoDente::with('paciente')

            ->whereNotNull('codigo_rastreabilidade');

        if ($request->filled('idunidade')) {

            $query->where('idunidade', $request->idunidade);

        }

        if ($request->filled('data_inicial')) {

            $query->whereDate(

                'data_extracao',

                '>=',

                $request->data_inicial

            );

        }

        if ($request->filled('data_final')) {

            $query->whereDate(

                'data_extracao',

                '<=',

                $request->data_final

            );

        }

        if ($request->filled('codigo_rastreabilidade')) {

            $codigo = trim($request->codigo_rastreabilidade);

            $query->where(

                'codigo_rastreabilidade',

                'ilike',

                '%' . $codigo . '%'

            );

        }

        $totalRegistros = (clone $query)->count();

        $totalUnidades = (clone $query)

            ->distinct('idunidade')

            ->count('idunidade');

        $totalComTCLE = (clone $query)

            ->where('tcle_pep', true)

            ->count();

        /*

         * Como dentes_extraidos é textual e ainda não definimos

         * o padrão de separação dos dentes, contabilizamos por

         * enquanto os registros que possuem essa informação.

         */

        $totalDentes = (clone $query)

            ->whereNotNull('dentes_extraidos')

            ->where('dentes_extraidos', '<>', '')

            ->count();

        $registros = $query

            ->orderByDesc('data_extracao')

            ->orderByDesc('id')

            ->paginate(20)

            ->withQueryString();

        return view(

            'banco_dentes.relatorios.index',

            compact(

                'registros',

                'unidades',

                'totalRegistros',

                'totalUnidades',

                'totalComTCLE',

                'totalDentes'

            )

        );

    }

    /**

     * Garante que somente usuários autorizados

     * possam acessar o Relatório Geral do Banco de Dentes.

     */

    private function verificarAcessoRelatorio(): void

    {

        $autorizado = BancoDentePermissao::query()

            ->where('idusuario', Auth::id())

            ->where('ativo', true)

            ->exists();

        abort_unless($autorizado, 403);

    }

}