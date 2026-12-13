<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\RemanejamentoParada;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Services\Transportes\AgendamentoEmailService;
use App\Jobs\EnviarConfirmacaoAgendamento;
use App\Services\Transportes\PrazoCancelamentoService;
use App\Services\NotificacaoSistemaService;

class AgendamentoController extends Controller
{
    /**
     * Lista os agendamentos
     */
    public function index(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | Período padrão
        |--------------------------------------------------------------------------
        | Ao abrir a tela, mostra hoje e os próximos 30 dias.
        | O usuário pode informar outro período para consultar histórico
        | ou qualquer outra faixa de datas.
        |--------------------------------------------------------------------------
        */

        $dataInicial = $request->input(
            'data_inicial',
            now()->format('Y-m-d')
        );

        $dataFinal = $request->input(
            'data_final',
            now()->addDays(30)->format('Y-m-d')
        );

        /*
        |--------------------------------------------------------------------------
        | Validação do período
        |--------------------------------------------------------------------------
        */

        try {

            $inicioFiltro = Carbon::createFromFormat(
                'Y-m-d',
                $dataInicial
            )->startOfDay();

            $fimFiltro = Carbon::createFromFormat(
                'Y-m-d',
                $dataFinal
            )->addDay()->startOfDay();

        } catch (\Exception $e) {

            $dataInicial = now()->format('Y-m-d');

            $dataFinal = now()->addDays(30)->format('Y-m-d');

            $inicioFiltro = Carbon::createFromFormat(
                'Y-m-d',
                $dataInicial
            )->startOfDay();

            $fimFiltro = Carbon::createFromFormat(
                'Y-m-d',
                $dataFinal
            )->addDay()->startOfDay();
        }

        /*
        |--------------------------------------------------------------------------
        | Agendamentos
        |--------------------------------------------------------------------------
        | Ativos e cancelados permanecem no histórico.
        | O filtro é realizado pela data de início do agendamento.
        |--------------------------------------------------------------------------
        */

        $agendamentos = Agendamento::query()

            ->leftJoin(
                'transportes_solicitacoes',
                'transportes_solicitacoes.id',
                '=',
                'transportes_agendamentos.solicitacao_id'
            )

            ->leftJoin(
                'transportes_tipos_servicos',
                'transportes_tipos_servicos.id',
                '=',
                'transportes_solicitacoes.tipo_servico_id'
            )

            ->leftJoin(
                'transportes_veiculos',
                'transportes_veiculos.id',
                '=',
                'transportes_agendamentos.veiculo_id'
            )

            ->leftJoin(
                'transportes_motoristas',
                'transportes_motoristas.id',
                '=',
                'transportes_agendamentos.motorista_id'
            )

            ->leftJoin(
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->leftJoin(
                'unidades as unidade_solicitante',
                'unidade_solicitante.idunidade',
                '=',
                'transportes_solicitacoes.idunidade'
            )

            ->leftJoin(
                'unidades as unidade_origem',
                'unidade_origem.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_origem'
            )

            ->leftJoin(
                'unidades as unidade_destino',
                'unidade_destino.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_destino'
            )

            ->select(

                'transportes_agendamentos.*',

                'transportes_veiculos.descricao as veiculo',

                'transportes_veiculos.placa',

                'transportes_motoristas.nome as motorista',

                'usuarios.nome as solicitante',

                'unidade_solicitante.unidade as unidade_solicitante',

                'transportes_solicitacoes.origem',

                'transportes_solicitacoes.destino',
                'transportes_solicitacoes.motivo',
                'transportes_solicitacoes.observacao as observacao_solicitante',
                'transportes_solicitacoes.data_saida',
                'transportes_solicitacoes.data_retorno',

                'transportes_solicitacoes.tipo_servico_id',

                'transportes_tipos_servicos.descricao as tipo_servico',

                'unidade_origem.unidade as unidade_origem',

                'unidade_destino.unidade as unidade_destino'

            )

            ->where(
                'transportes_agendamentos.inicio',
                '>=',
                $inicioFiltro
            )

            ->where(
                'transportes_agendamentos.inicio',
                '<',
                $fimFiltro
            )

            ->orderBy(
                'transportes_agendamentos.inicio'
            )

            ->orderBy(
                'transportes_agendamentos.id'
            )

            ->get();

        /*
        |--------------------------------------------------------------------------
        | Identificação de IDA e RETORNO
        |--------------------------------------------------------------------------
        | O tipo do trecho é obtido pelo vínculo da solicitação com a viagem.
        | Um mesmo agendamento não possui trecho_id gravado, portanto a
        | identificação é feita sem alterar a gravação dos agendamentos.
        |
        | Para viagens com IDA e RETORNO, os agendamentos são associados aos
        | trechos pela ordem dos respectivos horários. Isso também funciona
        | quando a data do RETORNO é diferente da data_viagem da viagem.
        |--------------------------------------------------------------------------
        */

        $idsSolicitacoes = $agendamentos
            ->pluck('solicitacao_id')
            ->filter()
            ->unique()
            ->values();

        $trechosPorSolicitacao = collect();

        if ($idsSolicitacoes->isNotEmpty()) {
            $trechosPorSolicitacao = \Illuminate\Support\Facades\DB::table(
                'transportes_viagem_solicitacoes as vs'
            )
                ->join(
                    'transportes_viagem_trechos as vt',
                    'vt.id',
                    '=',
                    'vs.trecho_id'
                )
                ->whereIn(
                    'vs.solicitacao_id',
                    $idsSolicitacoes
                )
                ->select(
                    'vs.solicitacao_id',
                    'vt.id as trecho_id',
                    'vt.tipo',
                    'vt.hora_saida'
                )
                ->orderBy('vt.id')
                ->get()
                ->groupBy('solicitacao_id');
        }

        $agendamentos->groupBy('solicitacao_id')->each(
            function ($agendamentosSolicitacao) use ($trechosPorSolicitacao) {

                $solicitacaoId = $agendamentosSolicitacao->first()->solicitacao_id;

                $trechos = $trechosPorSolicitacao->get(
                    $solicitacaoId,
                    collect()
                );

                // Padrão: somente IDA. Isso preserva o comportamento para
                // agendamentos que não estejam vinculados a uma viagem.
                $agendamentosSolicitacao->each(function ($agendamento) {
                    $agendamento->eh_retorno = false;
                });

                if ($trechos->isEmpty()) {
                    return;
                }

                // Se houver somente um trecho, o próprio tipo é definitivo.
                if ($trechos->count() === 1) {
                    $tipo = strtoupper((string) $trechos->first()->tipo);

                    $agendamentosSolicitacao->each(function ($agendamento) use ($tipo) {
                        $agendamento->eh_retorno = $tipo === 'RETORNO';
                    });

                    return;
                }

                /*
                 * Para IDA + RETORNO, ordenamos os trechos pelo horário de
                 * saída e os agendamentos pelo início. Assim o primeiro
                 * agendamento corresponde à IDA e o segundo ao RETORNO.
                 *
                 * A data não entra na comparação porque o RETORNO pode estar
                 * em outra data e o que define a sequência do trecho é o
                 * próprio tipo/horário cadastrado na viagem.
                 */
                $trechosOrdenados = $trechos
                    ->sortBy(function ($trecho) {
                        return substr((string) $trecho->hora_saida, 0, 5);
                    })
                    ->values();

                $agendamentosOrdenados = $agendamentosSolicitacao
                    ->sortBy(function ($agendamento) {
                        return [
                            Carbon::parse($agendamento->inicio)->format('Y-m-d H:i:s'),
                            (int) $agendamento->id,
                        ];
                    })
                    ->values();

                foreach ($agendamentosOrdenados as $indice => $agendamento) {
                    if (!isset($trechosOrdenados[$indice])) {
                        break;
                    }

                    $agendamento->eh_retorno =
                        strtoupper((string) $trechosOrdenados[$indice]->tipo) === 'RETORNO';
                }
            }
        );

        /*
        |--------------------------------------------------------------------------
        | Paradas do Motoboy e Remanejamento
        |--------------------------------------------------------------------------
        | As paradas dos tipos 2 (Motoboy) e 3 (Remanejamento) são armazenadas
        | na mesma tabela. O carregamento é feito em lote para não duplicar
        | os agendamentos da listagem.
        |--------------------------------------------------------------------------
        */

        $idsSolicitacoesComParadas = $agendamentos
            ->filter(function ($agendamento) {
                return in_array(
                    (int) $agendamento->tipo_servico_id,
                    [2, 3],
                    true
                );
            })
            ->pluck('solicitacao_id')
            ->filter()
            ->unique()
            ->values();

        $paradasPorSolicitacao = collect();

        if ($idsSolicitacoesComParadas->isNotEmpty()) {
            $paradasPorSolicitacao = RemanejamentoParada::query()
                ->leftJoin(
                    'unidades as unidade_parada',
                    'unidade_parada.idunidade',
                    '=',
                    'transportes_remanejamento_paradas.idunidade'
                )
                ->whereIn(
                    'transportes_remanejamento_paradas.solicitacao_id',
                    $idsSolicitacoesComParadas
                )
                ->orderBy('transportes_remanejamento_paradas.ordem')
                ->select(
                    'transportes_remanejamento_paradas.*',
                    'unidade_parada.unidade as unidade'
                )
                ->get()
                ->groupBy('solicitacao_id');
        }

        $agendamentos->each(function ($agendamento) use ($paradasPorSolicitacao) {
            $agendamento->paradas = $paradasPorSolicitacao->get(
                $agendamento->solicitacao_id,
                collect()
            );
        });

        /*
        |--------------------------------------------------------------------------
        | Origem e destino
        |--------------------------------------------------------------------------
        | Passageiros normalmente utilizam os campos origem/destino.
        | Motoboy e Remanejamento podem utilizar as unidades vinculadas.
        | Quando origem/destino estiverem preenchidos, eles continuam tendo
        | prioridade. Caso contrário, utiliza o nome da unidade.
        |--------------------------------------------------------------------------
        */

        $agendamentos->each(function ($agendamento) {

            $agendamento->origem =
                $agendamento->origem
                ?: $agendamento->unidade_origem
                ?: '-';

            $agendamento->destino =
                $agendamento->destino
                ?: $agendamento->unidade_destino
                ?: '-';

        });

        /*
        |--------------------------------------------------------------------------
        | Exportação para Excel
        |--------------------------------------------------------------------------
        | A exportação utiliza exatamente o mesmo período informado na tela.
        |--------------------------------------------------------------------------
        */

        if ($request->boolean('exportar')) {

            $nomeArquivo =
                'agendamentos_' .
                Carbon::parse($dataInicial)->format('Y-m-d') .
                '_a_' .
                Carbon::parse($dataFinal)->format('Y-m-d') .
                '.xls';

            return response()->streamDownload(

                function () use (
                    $agendamentos,
                    $dataInicial,
                    $dataFinal
                ) {

                    echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';

                    echo '<head><meta charset="UTF-8"></head>';

                    echo '<body>';

                    echo '<table border="1">';

                    echo '<tr>';

                    echo '<th colspan="15">Agendamentos de Transporte</th>';

                    echo '</tr>';

                    echo '<tr>';

                    echo '<th colspan="14">';

                    echo 'Período: ' .
                        Carbon::parse($dataInicial)->format('d/m/Y') .
                        ' a ' .
                        Carbon::parse($dataFinal)->format('d/m/Y');

                    echo '</th>';

                    echo '</tr>';

                    echo '<tr>';

                    echo '<th>Nº</th>';

                    echo '<th>Tipo</th>';

                    echo '<th>Solicitante</th>';

                    echo '<th>Unidade</th>';

                    echo '<th>Motivo</th>';

                    echo '<th>Observação do solicitante</th>';

                    echo '<th>Observação do administrador</th>';

                    echo '<th>Origem</th>';

                    echo '<th>Destino</th>';

                    echo '<th>Veículo</th>';

                    echo '<th>Placa</th>';

                    echo '<th>Motorista</th>';

                    echo '<th>Início</th>';

                    echo '<th>Fim</th>';

                    echo '<th>Status</th>';

                    echo '</tr>';

                    foreach ($agendamentos as $agendamento) {

                        echo '<tr>';

                        echo '<td>' .
                            e($agendamento->id) .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->tipo_servico ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->solicitante ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->unidade_solicitante ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->motivo ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->observacao_solicitante ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->observacao ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e(
                                $agendamento->eh_retorno
                                    ? ($agendamento->destino ?? '-')
                                    : ($agendamento->origem ?? '-')
                            ) .
                            '</td>';

                        echo '<td>' .
                            e(
                                $agendamento->eh_retorno
                                    ? ($agendamento->origem ?? '-')
                                    : ($agendamento->destino ?? '-')
                            ) .
                            (
                                in_array(
                                    (int) $agendamento->tipo_servico_id,
                                    [2, 3],
                                    true
                                ) &&
                                isset($agendamento->paradas) &&
                                $agendamento->paradas->count()
                                    ? '<br><strong>Paradas</strong><ol>' .
                                        $agendamento->paradas
                                            ->sortBy('ordem')
                                            ->map(function ($parada) {
                                                $local =
                                                    $parada->unidade
                                                    ?: $parada->local
                                                    ?: '-';

                                                return '<li>' . e($local) . '</li>';
                                            })
                                            ->implode('') .
                                        '</ol>'
                                    : ''
                            ) .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->veiculo ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->placa ?? '-') .
                            '</td>';

                        echo '<td>' .
                            e($agendamento->motorista ?? '-') .
                            '</td>';

                        echo '<td>' .
                            (
                                $agendamento->inicio
                                    ? Carbon::parse(
                                        $agendamento->inicio
                                    )->format('d/m/Y H:i')
                                    : '-'
                            ) .
                            '</td>';

                        echo '<td>' .
                            (
                                $agendamento->fim
                                    ? Carbon::parse(
                                        $agendamento->fim
                                    )->format('d/m/Y H:i')
                                    : '-'
                            ) .
                            '</td>';

                        echo '<td>' .
                            (
                                $agendamento->ativo
                                    ? 'AGENDADO'
                                    : 'CANCELADO'
                            ) .
                            '</td>';

                        echo '</tr>';
                    }

                    echo '</table>';

                    echo '</body>';

                    echo '</html>';

                },

                $nomeArquivo,

                [
                    'Content-Type' =>
                        'application/vnd.ms-excel; charset=UTF-8',
                ]

            );
        }

        return view(
            'transportes.agendamentos.index',
            compact(
                'agendamentos',
                'dataInicial',
                'dataFinal'
            )
        );
    }

    /**
     * Visualizar agendamento
     */
    public function show($id)
    {
        $agendamento = Agendamento::query()

            ->leftJoin(
                'transportes_solicitacoes',
                'transportes_solicitacoes.id',
                '=',
                'transportes_agendamentos.solicitacao_id'
            )

            ->leftJoin(
                'transportes_veiculos',
                'transportes_veiculos.id',
                '=',
                'transportes_agendamentos.veiculo_id'
            )

            ->leftJoin(
                'transportes_motoristas',
                'transportes_motoristas.id',
                '=',
                'transportes_agendamentos.motorista_id'
            )

            ->leftJoin(
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->select(

                'transportes_agendamentos.*',

                'transportes_veiculos.descricao as veiculo',

                'transportes_veiculos.modelo',

                'transportes_veiculos.placa',

                'transportes_veiculos.capacidade',

                'transportes_motoristas.nome as motorista',

                'transportes_motoristas.telefone as telefone_motorista',

                'usuarios.nome as solicitante',

                'transportes_solicitacoes.origem',

                'transportes_solicitacoes.destino',

                'transportes_solicitacoes.data_saida',

                'transportes_solicitacoes.hora_saida',

                'transportes_solicitacoes.hora_retorno'

            )

            ->where(
                'transportes_agendamentos.id',
                $id
            )

            ->firstOrFail();

        return view(
            'transportes.agendamentos.show',
            compact('agendamento')
        );
    }

    /**
     * Tela de agendamento
     */
    public function create($id)
    {
        $solicitacao = Solicitacao::query()

            ->leftJoin(
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->select(
                'transportes_solicitacoes.*',
                'usuarios.nome as solicitante'
            )

            ->where(
                'transportes_solicitacoes.id',
                $id
            )

            ->firstOrFail();

        if (
            $solicitacao->status != 'PENDENTE'
            &&
            $solicitacao->status != 'AGENDADO'
        ) {

            return redirect()

                ->back()

                ->with(
                    'error',
                    'A solicitação não está disponível para agendamento.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Veículos disponíveis
        |--------------------------------------------------------------------------
        */

        if ($solicitacao->tipo_servico_id == 1) {

            $veiculos = Veiculo::where(
                'ativo',
                true
            )

                ->where(
                    'capacidade',
                    '>=',
                    $solicitacao->quantidade_passageiros
                )

                ->orderBy(
                    'descricao'
                )

                ->get();

        } else {

            $veiculos = Veiculo::where(
                'ativo',
                true
            )

                ->orderBy(
                    'descricao'
                )

                ->get();
        }

        /*
        |--------------------------------------------------------------------------
        | Motoristas disponíveis
        |--------------------------------------------------------------------------
        */

        $motoristas = Motorista::where(
            'ativo',
            true
        )

            ->orderBy(
                'nome'
            )

            ->get();

        return view(
            'transportes.agendamentos.create',
            compact(
                'solicitacao',
                'veiculos',
                'motoristas'
            )
        );
    }

    /**
     * Salvar agendamento
     */
    public function store(Request $request)
    {
        /*
        |--------------------------------------------------------------------------
        | DIAGNÓSTICO - INÍCIO DO STORE
        |--------------------------------------------------------------------------
        */

        Log::info(
            'TRANSPORTES - STORE AGENDAMENTO INICIADO.',
            [
                'usuario_logado' => Auth::id(),
                'dados' => $request->except([
                    // Não gravar informações desnecessárias no log.
                ]),
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Validação
        |--------------------------------------------------------------------------
        */

        $request->validate([

            'solicitacao_id' => [
                'required',
                'exists:transportes_solicitacoes,id'
            ],

            'veiculo_id' => [
                'required',
                'exists:transportes_veiculos,id'
            ],

            'motorista_id' => [
                'required',
                'exists:transportes_motoristas,id'
            ],

            'inicio' => [
                'required',
                'date'
            ],

            'fim' => [
                'required',
                'date',
                'after:inicio'
            ]

        ]);

        Log::info(
            'TRANSPORTES - VALIDAÇÃO DO AGENDAMENTO OK.',
            [
                'solicitacao_id' => $request->solicitacao_id,
                'veiculo_id' => $request->veiculo_id,
                'motorista_id' => $request->motorista_id,
                'inicio' => $request->inicio,
                'fim' => $request->fim,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Solicitação
        |--------------------------------------------------------------------------
        */

        $solicitacao = Solicitacao::findOrFail(
            $request->solicitacao_id
        );

        Log::info(
            'TRANSPORTES - SOLICITAÇÃO LOCALIZADA.',
            [
                'solicitacao_id' => $solicitacao->id,
                'status' => $solicitacao->status,
                'id_usuario_solicitante' =>
                    $solicitacao->id_usuario_solicitante,
            ]
        );

        if (
            $solicitacao->status != 'PENDENTE'
            &&
            $solicitacao->status != 'AGENDADO'
        ) {

            Log::warning(
                'TRANSPORTES - Solicitação não disponível para agendamento.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'status' => $solicitacao->status,
                ]
            );

            return redirect()

                ->back()

                ->with(
                    'error',
                    'Solicitação não está disponível para agendamento.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Conflito veículo
        |--------------------------------------------------------------------------
        */

        $conflitoVeiculo = Agendamento::where(
            'ativo',
            true
        )

            ->where(
                'veiculo_id',
                $request->veiculo_id
            )

            ->where(function ($query) use ($request) {

                $query

                    ->whereBetween(
                        'inicio',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    )

                    ->orWhereBetween(
                        'fim',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    );

            })

            ->exists();

        if ($conflitoVeiculo) {

            Log::warning(
                'TRANSPORTES - Conflito de veículo encontrado.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'veiculo_id' => $request->veiculo_id,
                ]
            );

            return redirect()

                ->back()

                ->with(
                    'error',
                    'Veículo já possui agendamento neste período.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Conflito motorista
        |--------------------------------------------------------------------------
        */

        $conflitoMotorista = Agendamento::where(
            'ativo',
            true
        )

            ->where(
                'motorista_id',
                $request->motorista_id
            )

            ->where(function ($query) use ($request) {

                $query

                    ->whereBetween(
                        'inicio',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    )

                    ->orWhereBetween(
                        'fim',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    );

            })

            ->exists();

        if ($conflitoMotorista) {

            Log::warning(
                'TRANSPORTES - Conflito de motorista encontrado.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'motorista_id' => $request->motorista_id,
                ]
            );

            return redirect()

                ->back()

                ->with(
                    'error',
                    'Motorista já possui agendamento neste período.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Salvar agendamento
        |--------------------------------------------------------------------------
        */

        $agendamento = Agendamento::create([

            'solicitacao_id' =>
                $solicitacao->id,

            'veiculo_id' =>
                $request->veiculo_id,

            'motorista_id' =>
                $request->motorista_id,

            'id_usuario_agendou' =>
                Auth::id(),

            'inicio' =>
                $request->inicio,

            'fim' =>
                $request->fim,

            'observacao' =>
                $request->observacao,

            'ativo' => true

        ]);

        Log::info(
            'TRANSPORTES - AGENDAMENTO CRIADO NO BANCO.',
            [
                'agendamento_id' => $agendamento->id,
                'solicitacao_id' => $agendamento->solicitacao_id,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | Atualiza solicitação
        |--------------------------------------------------------------------------
        */

        $solicitacao->status = 'AGENDADO';

        $solicitacao->save();

        Log::info(
            'TRANSPORTES - SOLICITAÇÃO ATUALIZADA PARA AGENDADO.',
            [
                'agendamento_id' => $agendamento->id,
                'solicitacao_id' => $solicitacao->id,
                'status' => $solicitacao->status,
            ]
        );

        /*
        |--------------------------------------------------------------------------
        | NOTIFICA O SOLICITANTE
        |--------------------------------------------------------------------------
        |
        | O usuário que criou a solicitação recebe uma notificação
        | quando o administrador conclui o agendamento.
        |
        | A criação da notificação é isolada do fluxo principal para
        | não interferir no agendamento caso ocorra algum problema.
        |
        */

        if (!empty($solicitacao->id_usuario_solicitante)) {
            app(NotificacaoSistemaService::class)->criar(
                usuarioId: (int) $solicitacao->id_usuario_solicitante,
                modulo: 'transportes',
                tipo: 'transporte_agendado',
                titulo: 'Transporte agendado',
                mensagem: 'Sua solicitação de transporte #' . $solicitacao->id . ' foi agendada.',
                url: route(
                    'transportes.solicitacoes.show',
                    $solicitacao->id
                ),
                registroId: (int) $solicitacao->id,
                usuarioOrigemId: Auth::id()
            );
        }

        /*
        |--------------------------------------------------------------------------
        | E-mail de confirmação
        |--------------------------------------------------------------------------
        */

        Log::info(
            'TRANSPORTES - CHEGOU EXATAMENTE ANTES DO EMAIL.',
            [
                'agendamento_id' => $agendamento->id,
                'solicitacao_id' => $solicitacao->id,
            ]
        );

        try {

            Log::info(
                'TRANSPORTES - ENFILEIRANDO EMAIL DE CONFIRMAÇÃO.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $solicitacao->id,
                ]
            );

            EnviarConfirmacaoAgendamento::dispatch(
                $agendamento
            );

            Log::info(
                'TRANSPORTES - EMAIL DE CONFIRMAÇÃO ENFILEIRADO.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $solicitacao->id,
                ]
            );

        } catch (\Throwable $e) {

            Log::error(
                'TRANSPORTES - ERRO AO ENFILEIRAR EMAIL DE CONFIRMAÇÃO.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $solicitacao->id,
                    'classe' => get_class($e),
                    'mensagem' => $e->getMessage(),
                    'arquivo' => $e->getFile(),
                    'linha' => $e->getLine(),
                ]
            );
        }


        /*
        |--------------------------------------------------------------------------
        | Retorno
        |--------------------------------------------------------------------------
        */

        Log::info(
            'TRANSPORTES - FINALIZANDO STORE DO AGENDAMENTO.',
            [
                'agendamento_id' => $agendamento->id,
                'solicitacao_id' => $solicitacao->id,
            ]
        );

        return redirect()

            ->route(
                'transportes.solicitacoes.aprovacoes'
            )

            ->with(
                'success',
                'Transporte agendado com sucesso.'
            );
    }

    /**
     * Verificar disponibilidade via AJAX
     */
    public function verificarDisponibilidade(Request $request)
    {
        $conflitoVeiculo = Agendamento::where(
            'ativo',
            true
        )

            ->where(
                'veiculo_id',
                $request->veiculo_id
            )

            ->where(function ($query) use ($request) {

                $query

                    ->whereBetween(
                        'inicio',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    )

                    ->orWhereBetween(
                        'fim',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    );

            })

            ->exists();

        if ($conflitoVeiculo) {

            return response()->json([

                'disponivel' => false,

                'tipo' => 'veiculo',

                'mensagem' =>
                    'Veículo já possui agendamento neste período.'

            ]);
        }

        $conflitoMotorista = Agendamento::where(
            'ativo',
            true
        )

            ->where(
                'motorista_id',
                $request->motorista_id
            )

            ->where(function ($query) use ($request) {

                $query

                    ->whereBetween(
                        'inicio',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    )

                    ->orWhereBetween(
                        'fim',
                        [
                            $request->inicio,
                            $request->fim
                        ]
                    );

            })

            ->exists();

        if ($conflitoMotorista) {

            return response()->json([

                'disponivel' => false,

                'tipo' => 'motorista',

                'mensagem' =>
                    'Motorista já possui agendamento neste período.'

            ]);
        }

        return response()->json([

            'disponivel' => true,

            'mensagem' =>
                'Horário disponível.'

        ]);
    }

    /**
     * Cancelar agendamento
     */
    public function cancelar(Request $request, $id)
    {
        $request->validate([

            'motivo_cancelamento' => [
                'required',
                'string'
            ]

        ]);

        $agendamento = Agendamento::findOrFail($id);

        /*
        |--------------------------------------------------------------------------
        | Cancela agendamento
        |--------------------------------------------------------------------------
        */

        $agendamento->update([

            'ativo' => false,

            'status' => 'CANCELADO',

            'motivo_cancelamento' =>
                $request->motivo_cancelamento,

            'cancelado_por' =>
                Auth::id(),

            'cancelado_em' =>
                now()

        ]);

        /*
        |--------------------------------------------------------------------------
        | Cancela solicitação vinculada
        |--------------------------------------------------------------------------
        */

        $solicitacao = Solicitacao::find(
            $agendamento->solicitacao_id
        );

        if ($solicitacao) {

            $solicitacao->update([

                'status' => 'CANCELADO',

                'justificativa_cancelamento' =>
                    $request->motivo_cancelamento,

                'id_usuario_cancelou' =>
                    Auth::id(),

                'data_cancelamento' =>
                    now()

            ]);
        }

        return redirect()

            ->back()

            ->with(
                'success',
                'Transporte cancelado com sucesso.'
            );
    }

    /**
     * ================================================================
     * CANCELAR AGENDAMENTO PELO SOLICITANTE
     * ================================================================
     *
     * O solicitante somente pode cancelar o próprio agendamento.
     * O agendamento precisa estar ativo e a solicitação precisa
     * estar com status AGENDADO.
     */
    public function cancelarPeloSolicitante(
        Request $request,
        $solicitacaoId
    ) {

        $request->validate([

            'motivo_cancelamento' => [
                'required',
                'string',
                'max:1000'
            ]

        ]);

        /*
        |--------------------------------------------------------------------------
        | Solicitação
        |--------------------------------------------------------------------------
        */

        $solicitacao =
            Solicitacao::findOrFail(
                $solicitacaoId
            );

        /*
        |--------------------------------------------------------------------------
        | Segurança
        |--------------------------------------------------------------------------
        |
        | Somente o usuário que criou a solicitação pode cancelar
        | o próprio agendamento.
        |
        */

        if (
            (int) $solicitacao->id_usuario_solicitante
            !==
            (int) Auth::id()
        ) {

            abort(
                403,
                'Você não possui permissão para cancelar este agendamento.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Status
        |--------------------------------------------------------------------------
        */

        if (
            $solicitacao->status !== 'AGENDADO'
        ) {

            return back()

                ->with(
                    'error',
                    'Esta solicitação não possui um agendamento ativo para cancelar.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Agendamento ativo
        |--------------------------------------------------------------------------
        */

        $agendamento =
            Agendamento::where(
                'solicitacao_id',
                $solicitacao->id
            )

                ->where(
                    'ativo',
                    true
                )

                ->latest('id')

                ->first();

        if (!$agendamento) {

            return back()

                ->with(
                    'error',
                    'Não foi encontrado um agendamento ativo para esta solicitação.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Bloqueio por horário
        |--------------------------------------------------------------------------
        |
        | O cancelamento pelo solicitante somente é permitido antes
        | do início real do agendamento.
        |
        | É utilizado o campo "inicio" do Agendamento, e não apenas
        | a data/hora originalmente informada na solicitação.
        |
        */

        if (
            !$agendamento->inicio
        ) {

            return back()

                ->with(
                    'error',
                    'O agendamento não possui horário de início definido.'
                );
        }

        $inicioAgendamento =
            Carbon::parse(
                $agendamento->inicio
            );

        /*
        |--------------------------------------------------------------------------
        | Prazo configurado para cancelamento
        |--------------------------------------------------------------------------
        |
        | O administrador define quantas horas antes do início do transporte
        | o solicitante ainda poderá cancelar.
        |
        | Exemplo:
        |
        | Transporte: 16:00
        | Configuração: 2 horas
        | Limite: 14:00
        |
        | A validação é feita no Controller para impedir que uma chamada
        | direta à rota consiga contornar a regra da View.
        |
        */

        $prazoCancelamento =
            app(PrazoCancelamentoService::class);

        if (
            (int) $solicitacao->tipo_servico_id === 1
            &&
            !$prazoCancelamento->podeCancelar(
                $inicioAgendamento,
                (int) $solicitacao->tipo_servico_id
            )
        ) {

            $limiteCancelamento =
                $prazoCancelamento->calcularLimite(
                    $inicioAgendamento
                );

            return back()

                ->with(
                    'error',
                    'Este agendamento não pode mais ser cancelado. '
                    . 'O prazo para cancelamento encerrou em '
                    . $limiteCancelamento->format('d/m/Y H:i')
                    . '.'
                );
        }

        /*
        |--------------------------------------------------------------------------
        | Cancelar agendamento
        |--------------------------------------------------------------------------
        */

        $agendamento->update([

            'ativo' =>
                false,

            'status' =>
                'CANCELADO',

            'motivo_cancelamento' =>
                $request->motivo_cancelamento,

            'cancelado_por' =>
                Auth::id(),

            'cancelado_em' =>
                now()

        ]);

        /*
        |--------------------------------------------------------------------------
        | Cancelar solicitação vinculada
        |--------------------------------------------------------------------------
        */

        $solicitacao->update([

            'status' =>
                'CANCELADO',

            'justificativa_cancelamento' =>
                $request->motivo_cancelamento,

            'id_usuario_cancelou' =>
                Auth::id(),

            'data_cancelamento' =>
                now()

        ]);

        return redirect()

            ->route(
                'transportes.solicitacoes.show',
                $solicitacao->id
            )

            ->with(
                'success',
                'Agendamento cancelado com sucesso.'
            );
    }
}