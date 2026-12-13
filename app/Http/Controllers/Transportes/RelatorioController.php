<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\RemanejamentoParada;
use App\Models\Unidade;
use App\Models\Transportes\Veiculo;
use App\Models\Transportes\Viagem;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RelatorioController extends Controller
{
    /**
     * ================================================================
     * RELATÓRIO DE UTILIZAÇÃO DOS TRANSPORTES
     * ================================================================
     */
    public function index(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | PERÍODO PADRÃO
        |--------------------------------------------------------------------------
        */

        $dataInicial = $request->input(
            'data_inicial',
            now()->startOfMonth()->format('Y-m-d')
        );

        $dataFinal = $request->input(
            'data_final',
            now()->format('Y-m-d')
        );

        /*
        |--------------------------------------------------------------------------
        | LIMITE DO PERÍODO: MÁXIMO DE 3 MESES
        |--------------------------------------------------------------------------
        | Validação exclusiva do Relatório de Utilização dos Transportes.
        | Aceita períodos passados ou futuros, sem alterar as datas informadas.
        */
        $erroPeriodo = null;
        $periodoValido = true;

        if (empty($dataInicial) || empty($dataFinal)) {
            $periodoValido = false;
            $erroPeriodo = 'Informe a data inicial e a data final. O período máximo permitido para consulta é de 3 meses.';
        } elseif (
            !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dataInicial)
            || !preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $dataFinal)
        ) {
            $periodoValido = false;
            $erroPeriodo = 'Informe datas válidas. O período máximo permitido para consulta é de 3 meses.';
        } else {
            try {
                $inicioPeriodo = Carbon::createFromFormat('!Y-m-d', $dataInicial);
                $fimPeriodo = Carbon::createFromFormat('!Y-m-d', $dataFinal);

                if (
                    !$inicioPeriodo
                    || !$fimPeriodo
                    || $inicioPeriodo->format('Y-m-d') !== $dataInicial
                    || $fimPeriodo->format('Y-m-d') !== $dataFinal
                ) {
                    $periodoValido = false;
                    $erroPeriodo = 'Informe datas válidas. O período máximo permitido para consulta é de 3 meses.';
                } elseif ($inicioPeriodo->gt($fimPeriodo)) {
                    $periodoValido = false;
                    $erroPeriodo = 'A data inicial não pode ser maior que a data final.';
                } elseif ($fimPeriodo->gt($inicioPeriodo->copy()->addMonthsNoOverflow(3))) {
                    $periodoValido = false;
                    $erroPeriodo = 'O período informado ultrapassa o limite permitido. A consulta permite no máximo 3 meses.';
                }
            } catch (\Throwable $e) {
                $periodoValido = false;
                $erroPeriodo = 'Informe datas válidas. O período máximo permitido para consulta é de 3 meses.';
            }
        }


        /*
        |--------------------------------------------------------------------------
        | FILTROS
        |--------------------------------------------------------------------------
        */

        $motoristaId = $request->input('motorista_id');

        $veiculoId = $request->input('veiculo_id');


        /*
        |--------------------------------------------------------------------------
        | LISTAS DOS FILTROS
        |--------------------------------------------------------------------------
        */

        $motoristas = Motorista::query()
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();


        $veiculos = Veiculo::query()
            ->where('ativo', true)
            ->orderBy('descricao')
            ->get();


        /*
        |--------------------------------------------------------------------------
        | QUERY PRINCIPAL
        |--------------------------------------------------------------------------
        */

        $agendamentos = Agendamento::query()

            ->leftJoin(
                'transportes_motoristas',
                'transportes_motoristas.id',
                '=',
                'transportes_agendamentos.motorista_id'
            )

            ->leftJoin(
                'transportes_veiculos',
                'transportes_veiculos.id',
                '=',
                'transportes_agendamentos.veiculo_id'
            )

            ->where(
                'transportes_agendamentos.ativo',
                true
            );

        if ($periodoValido) {
            $agendamentos
                ->whereDate(
                    'transportes_agendamentos.inicio',
                    '>=',
                    $dataInicial
                )
                ->whereDate(
                    'transportes_agendamentos.inicio',
                    '<=',
                    $dataFinal
                );
        } else {
            // Mantém os cálculos e a estrutura da tela, mas não retorna dados
            // quando o período informado é inválido ou ultrapassa 3 meses.
            $agendamentos->whereRaw('1 = 0');
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO MOTORISTA
        |--------------------------------------------------------------------------
        */

        if (!empty($motoristaId)) {

            $agendamentos->where(
                'transportes_agendamentos.motorista_id',
                $motoristaId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO VEÍCULO
        |--------------------------------------------------------------------------
        */

        if (!empty($veiculoId)) {

            $agendamentos->where(
                'transportes_agendamentos.veiculo_id',
                $veiculoId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | DADOS DOS AGENDAMENTOS
        |--------------------------------------------------------------------------
        */

        $agendamentos = $agendamentos

            ->select(
                'transportes_agendamentos.id',
                'transportes_agendamentos.inicio',
                'transportes_agendamentos.fim',
                'transportes_agendamentos.status',
                'transportes_agendamentos.solicitacao_id',

                'transportes_agendamentos.motorista_id',
                'transportes_motoristas.nome as motorista',

                'transportes_agendamentos.veiculo_id',
                'transportes_veiculos.descricao as veiculo',
                'transportes_veiculos.modelo',
                'transportes_veiculos.placa'
            )

            ->orderBy(
                'transportes_agendamentos.inicio'
            )

            ->get();


        /*
        |--------------------------------------------------------------------------
        | CALCULAR HORAS
        |--------------------------------------------------------------------------
        */

        foreach ($agendamentos as $agendamento) {

            $inicio = Carbon::parse(
                $agendamento->inicio
            );

            $fim = Carbon::parse(
                $agendamento->fim
            );


            $minutos = $inicio->diffInMinutes($fim);


            $agendamento->duracao_minutos =
                $minutos;


            $horas = intdiv(
                $minutos,
                60
            );


            $minutosRestantes =
                $minutos % 60;


            $agendamento->duracao_formatada =
                sprintf(
                    '%02dh %02dmin',
                    $horas,
                    $minutosRestantes
                );
        }


        /*
        |--------------------------------------------------------------------------
        | RESUMO GERAL
        |--------------------------------------------------------------------------
        */

        $totalViagens =
            $agendamentos->count();


        $totalMinutos =
            $agendamentos->sum(
                'duracao_minutos'
            );


        $totalHoras =
            intdiv(
                $totalMinutos,
                60
            );


        $totalMinutosRestantes =
            $totalMinutos % 60;


        $horasUtilizadas =
            sprintf(
                '%02dh %02dmin',
                $totalHoras,
                $totalMinutosRestantes
            );


        $motoristasUtilizados =
            $agendamentos
                ->whereNotNull('motorista_id')
                ->pluck('motorista_id')
                ->unique()
                ->count();


        $veiculosUtilizados =
            $agendamentos
                ->whereNotNull('veiculo_id')
                ->pluck('veiculo_id')
                ->unique()
                ->count();


        /*
        |--------------------------------------------------------------------------
        | RESUMO POR MOTORISTA
        |--------------------------------------------------------------------------
        */

        $resumoMotoristas = $agendamentos

            ->groupBy('motorista_id')

            ->map(function ($itens) {

                $minutos =
                    $itens->sum(
                        'duracao_minutos'
                    );


                $horas =
                    intdiv(
                        $minutos,
                        60
                    );


                $minutosRestantes =
                    $minutos % 60;


                return (object) [

                    'motorista_id' =>
                        $itens->first()->motorista_id,

                    'motorista' =>
                        $itens->first()->motorista ?? '-',

                    'viagens' =>
                        $itens->count(),

                    'minutos' =>
                        $minutos,

                    'horas' =>
                        sprintf(
                            '%02dh %02dmin',
                            $horas,
                            $minutosRestantes
                        ),

                ];
            })

            ->sortByDesc('viagens')

            ->values();


        /*
        |--------------------------------------------------------------------------
        | RESUMO POR VEÍCULO
        |--------------------------------------------------------------------------
        */

        $resumoVeiculos = $agendamentos

            ->groupBy('veiculo_id')

            ->map(function ($itens) {

                $minutos =
                    $itens->sum(
                        'duracao_minutos'
                    );


                $horas =
                    intdiv(
                        $minutos,
                        60
                    );


                $minutosRestantes =
                    $minutos % 60;


                return (object) [

                    'veiculo_id' =>
                        $itens->first()->veiculo_id,

                    'veiculo' =>
                        $itens->first()->veiculo ?? '-',

                    'modelo' =>
                        $itens->first()->modelo ?? '-',

                    'placa' =>
                        $itens->first()->placa ?? '-',

                    'viagens' =>
                        $itens->count(),

                    'minutos' =>
                        $minutos,

                    'horas' =>
                        sprintf(
                            '%02dh %02dmin',
                            $horas,
                            $minutosRestantes
                        ),

                ];
            })

            ->sortByDesc('viagens')

            ->values();


        /*
        |--------------------------------------------------------------------------
        | RETORNO
        |--------------------------------------------------------------------------
        */

        return view(
            'transportes.relatorios.index',
            compact(
                'dataInicial',
                'dataFinal',
                'erroPeriodo',
                'periodoValido',
                'motoristaId',
                'veiculoId',
                'motoristas',
                'veiculos',
                'agendamentos',
                'totalViagens',
                'horasUtilizadas',
                'motoristasUtilizados',
                'veiculosUtilizados',
                'resumoMotoristas',
                'resumoVeiculos'
            )
        );
    }


    /**
     * ================================================================
     * HISTÓRICO COMPLETO DAS SOLICITAÇÕES
     * ================================================================
     *
     * Consulta somente os dados já existentes no banco.
     *
     * Não altera nenhuma solicitação.
     * Não altera status.
     * Não grava histórico novo.
     */
    public function historico(Request $request): View
    {
        /*
        |--------------------------------------------------------------------------
        | FILTROS
        |--------------------------------------------------------------------------
        */

        $numero = $request->input('numero');

        $dataInicial = $request->input(
            'data_inicial',
            now()->startOfMonth()->format('Y-m-d')
        );

        $dataFinal = $request->input(
            'data_final',
            now()->format('Y-m-d')
        );

        $status = $request->input('status');

        $tipoServicoId =
            $request->input('tipo_servico_id');

        $solicitanteId =
            $request->input('solicitante_id');


        /*
        |--------------------------------------------------------------------------
        | STATUS DISPONÍVEIS
        |--------------------------------------------------------------------------
        */

        $statusDisponiveis = Solicitacao::query()

            ->select('status')

            ->whereNotNull('status')

            ->distinct()

            ->orderBy('status')

            ->pluck('status');


        /*
        |--------------------------------------------------------------------------
        | TIPOS DE SERVIÇO
        |--------------------------------------------------------------------------
        */

        $tiposServicos = DB::table(
            'transportes_tipos_servicos'
        )

            ->orderBy('descricao')

            ->get();


        /*
        |--------------------------------------------------------------------------
        | SOLICITANTES
        |--------------------------------------------------------------------------
        */

        $solicitantes = DB::table(
            'transportes_solicitacoes'
        )

            ->join(
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->select(
                'usuarios.id',
                'usuarios.nome'
            )

            ->whereNotNull(
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->distinct()

            ->orderBy(
                'usuarios.nome'
            )

            ->get();


        /*
        |--------------------------------------------------------------------------
        | QUERY DAS SOLICITAÇÕES
        |--------------------------------------------------------------------------
        |
        | IMPORTANTE:
        |
        | Não filtramos excluido = false.
        |
        | O objetivo desta tela é justamente permitir consultar
        | o histórico completo, inclusive solicitações excluídas.
        |
        */

        $query = Solicitacao::query()

            ->leftJoin(
                'usuarios as usuario_solicitante',
                'usuario_solicitante.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
            )

            ->leftJoin(
                'usuarios as usuario_aprovou',
                'usuario_aprovou.id',
                '=',
                'transportes_solicitacoes.id_usuario_aprovou'
            )

            ->leftJoin(
                'usuarios as usuario_reprovou',
                'usuario_reprovou.id',
                '=',
                'transportes_solicitacoes.id_usuario_reprovou'
            )

            ->leftJoin(
                'usuarios as usuario_cancelou',
                'usuario_cancelou.id',
                '=',
                'transportes_solicitacoes.id_usuario_cancelou'
            )

            ->leftJoin(
                'transportes_tipos_servicos',
                'transportes_tipos_servicos.id',
                '=',
                'transportes_solicitacoes.tipo_servico_id'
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
                'transportes_solicitacoes.*',

                'usuario_solicitante.nome as nome_solicitante',

                'usuario_aprovou.nome as nome_usuario_aprovou',

                'usuario_reprovou.nome as nome_usuario_reprovou',

                'usuario_cancelou.nome as nome_usuario_cancelou',

                'transportes_tipos_servicos.descricao as tipo_servico',

                'unidade_origem.unidade as unidade_origem',

                'unidade_destino.unidade as unidade_destino'
            );


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR NÚMERO
        |--------------------------------------------------------------------------
        */

        if (!empty($numero)) {

            $query->where(
                'transportes_solicitacoes.id',
                $numero
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR DATA
        |--------------------------------------------------------------------------
        */

        if (!empty($dataInicial)) {

            $query->whereDate(
                'transportes_solicitacoes.data_saida',
                '>=',
                $dataInicial
            );
        }


        if (!empty($dataFinal)) {

            $query->whereDate(
                'transportes_solicitacoes.data_saida',
                '<=',
                $dataFinal
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR STATUS
        |--------------------------------------------------------------------------
        */

        if (!empty($status)) {

            $query->where(
                'transportes_solicitacoes.status',
                $status
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR TIPO DE SERVIÇO
        |--------------------------------------------------------------------------
        */

        if (!empty($tipoServicoId)) {

            $query->where(
                'transportes_solicitacoes.tipo_servico_id',
                $tipoServicoId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | FILTRO POR SOLICITANTE
        |--------------------------------------------------------------------------
        */

        if (!empty($solicitanteId)) {

            $query->where(
                'transportes_solicitacoes.id_usuario_solicitante',
                $solicitanteId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | LISTA PRINCIPAL
        |--------------------------------------------------------------------------
        */

        $solicitacoes = $query

            ->orderByDesc(
                'transportes_solicitacoes.data_saida'
            )

            ->orderByDesc(
                'transportes_solicitacoes.id'
            )

            ->paginate(20)

            ->withQueryString();


        /*
        |--------------------------------------------------------------------------
        | PARADAS
        |--------------------------------------------------------------------------
        */

        $paradasPorSolicitacao = RemanejamentoParada::query()
            ->leftJoin(
                'unidades as unidade_parada',
                'unidade_parada.idunidade',
                '=',
                'transportes_remanejamento_paradas.idunidade'
            )
            ->whereIn(
                'transportes_remanejamento_paradas.solicitacao_id',
                $solicitacoes->getCollection()->pluck('id')
            )
            ->orderBy('transportes_remanejamento_paradas.solicitacao_id')
            ->orderBy('transportes_remanejamento_paradas.ordem')
            ->select(
                'transportes_remanejamento_paradas.*',
                'unidade_parada.unidade as unidade'
            )
            ->get()
            ->groupBy('solicitacao_id');


        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO SELECIONADA
        |--------------------------------------------------------------------------
        |
        | Quando o usuário clicar em "Visualizar histórico", a tela
        | poderá enviar ?solicitacao_id=123.
        |
        */

        $solicitacaoId =
            $request->input('solicitacao_id');


        $solicitacaoSelecionada = null;

        $agendamentosHistorico = collect();

        $viagensHistorico = collect();

        $paradasHistorico = collect();


        if (!empty($solicitacaoId)) {

            /*
            |--------------------------------------------------------------------------
            | SOLICITAÇÃO
            |--------------------------------------------------------------------------
            */

            $solicitacaoSelecionada = Solicitacao::query()

                ->leftJoin(
                    'usuarios as usuario_solicitante',
                    'usuario_solicitante.id',
                    '=',
                    'transportes_solicitacoes.id_usuario_solicitante'
                )

                ->leftJoin(
                    'usuarios as usuario_aprovou',
                    'usuario_aprovou.id',
                    '=',
                    'transportes_solicitacoes.id_usuario_aprovou'
                )

                ->leftJoin(
                    'usuarios as usuario_reprovou',
                    'usuario_reprovou.id',
                    '=',
                    'transportes_solicitacoes.id_usuario_reprovou'
                )

                ->leftJoin(
                    'usuarios as usuario_cancelou',
                    'usuario_cancelou.id',
                    '=',
                    'transportes_solicitacoes.id_usuario_cancelou'
                )

                ->leftJoin(
                    'transportes_tipos_servicos',
                    'transportes_tipos_servicos.id',
                    '=',
                    'transportes_solicitacoes.tipo_servico_id'
                )

                ->select(
                    'transportes_solicitacoes.*',

                    'usuario_solicitante.nome as nome_solicitante',

                    'usuario_aprovou.nome as nome_usuario_aprovou',

                    'usuario_reprovou.nome as nome_usuario_reprovou',

                    'usuario_cancelou.nome as nome_usuario_cancelou',

                    'transportes_tipos_servicos.descricao as tipo_servico'
                )

                ->where(
                    'transportes_solicitacoes.id',
                    $solicitacaoId
                )

                ->first();


            /*
            |--------------------------------------------------------------------------
            | AGENDAMENTOS
            |--------------------------------------------------------------------------
            */

            if ($solicitacaoSelecionada) {

                $paradasHistorico = RemanejamentoParada::query()
                    ->leftJoin(
                        'unidades as unidade_parada',
                        'unidade_parada.idunidade',
                        '=',
                        'transportes_remanejamento_paradas.idunidade'
                    )
                    ->where(
                        'transportes_remanejamento_paradas.solicitacao_id',
                        $solicitacaoSelecionada->id
                    )
                    ->orderBy('transportes_remanejamento_paradas.ordem')
                    ->select(
                        'transportes_remanejamento_paradas.*',
                        'unidade_parada.unidade as unidade'
                    )
                    ->get();



                $agendamentosHistorico =
                    Agendamento::query()

                        ->with([
                            'veiculo',
                            'motorista',
                            'motoboy',
                            'usuarioAgendou'
                        ])

                        ->where(
                            'solicitacao_id',
                            $solicitacaoSelecionada->id
                        )

                        ->orderBy('inicio')

                        ->get();


                /*
                |--------------------------------------------------------------------------
                | VIAGENS
                |--------------------------------------------------------------------------
                |
                | Uma solicitação pode participar de mais de um trecho.
                |
                */

                $viagensHistorico =
                    Viagem::query()

                        ->with([
                            'trechos' => function ($query) {

                                $query
                                    ->orderBy('hora_saida')

                                    ->with([
                                        'veiculo',
                                        'motorista',
                                        'motoboy'
                                    ]);
                            }
                        ])

                        ->whereHas(
                            'solicitacoes',
                            function ($query) use ($solicitacaoId) {

                                $query->where(
                                    'transportes_solicitacoes.id',
                                    $solicitacaoId
                                );
                            }
                        )

                        ->orderBy(
                            'data_viagem'
                        )

                        ->orderBy(
                            'id'
                        )

                        ->get();


                /*
                |--------------------------------------------------------------------------
                | IDENTIFICAR O TRECHO DA SOLICITAÇÃO
                |--------------------------------------------------------------------------
                |
                | A relação pertence a viagem_solicitacoes e possui trecho_id.
                |
                */

                foreach ($viagensHistorico as $viagem) {

                    $vinculos =
                        DB::table(
                            'transportes_viagem_solicitacoes'
                        )

                        ->where(
                            'viagem_id',
                            $viagem->id
                        )

                        ->where(
                            'solicitacao_id',
                            $solicitacaoId
                        )

                        ->get();


                    $viagem->vinculos_solicitacao =
                        $vinculos;
                }
            }
        }


        /*
        |--------------------------------------------------------------------------
        | RETORNO
        |--------------------------------------------------------------------------
        */

        return view(
            'transportes.relatorios.historico',
            compact(
                'numero',
                'dataInicial',
                'dataFinal',
                'status',
                'tipoServicoId',
                'solicitanteId',

                'statusDisponiveis',
                'tiposServicos',
                'solicitantes',

                'solicitacoes',

                'solicitacaoId',
                'solicitacaoSelecionada',

                'agendamentosHistorico',

                'paradasPorSolicitacao',

                'paradasHistorico',

                'viagensHistorico'
            )
        );
    }

    /**
     * ================================================================
     * RELATÓRIO DE MOTOBOY E REMANEJAMENTO
     * ================================================================
     *
     * Consolidado por unidade de destino.
     *
     * Regras:
     * - Tipo 2 = Motoboy
     * - Tipo 3 = Remanejamento
     * - Tipo 1 = Passageiros NÃO entra
     * - somente id_unidade_destino preenchido
     * - destino digitado em texto/Outros NÃO entra
     * - competência pela data_saida
     * - resultado não diferencia Motoboy e Remanejamento
     */
    public function motoboyRemanejamento(Request $request): View
    {
        $mes = (int) $request->input(
            'mes',
            now()->month
        );

        $ano = (int) $request->input(
            'ano',
            now()->year
        );

        $tipo = $request->input(
            'tipo_servico',
            ''
        );

        $unidadeDestinoId = $request->input(
            'unidade_destino_id',
            ''
        );


        if ($mes < 1 || $mes > 12) {
            $mes = now()->month;
        }


        if ($ano < 2000 || $ano > now()->year + 10) {
            $ano = now()->year;
        }


        $unidades = Unidade::query()
            ->orderBy('unidade')
            ->get();


        $anos = range(
            now()->year - 2,
            now()->year + 2
        );


        $mesesDisponiveis = range(1, 12);


        /*
        |--------------------------------------------------------------------------
        | PERÍODO
        |--------------------------------------------------------------------------
        */

        $inicioMes = Carbon::create(
            $ano,
            $mes,
            1
        )->startOfMonth();


        $fimMes = Carbon::create(
            $ano,
            $mes,
            1
        )->endOfMonth();


        /*
        |--------------------------------------------------------------------------
        | CONSULTA
        |--------------------------------------------------------------------------
        */

        $query = Solicitacao::query()

            ->from(
                'transportes_solicitacoes'
            )

            ->leftJoin(
                'unidades as unidade_destino',
                'unidade_destino.idunidade',
                '=',
                'transportes_solicitacoes.id_unidade_destino'
            )

            ->whereIn(
                'transportes_solicitacoes.tipo_servico_id',
                [
                    2,
                    3
                ]
            )

            ->whereNotNull(
                'transportes_solicitacoes.id_unidade_destino'
            )

            ->whereDate(
                'transportes_solicitacoes.data_saida',
                '>=',
                $inicioMes->format('Y-m-d')
            )

            ->whereDate(
                'transportes_solicitacoes.data_saida',
                '<=',
                $fimMes->format('Y-m-d')
            );


        /*
        |--------------------------------------------------------------------------
        | TIPO DE SERVIÇO
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                (string) $tipo,
                [
                    '2',
                    '3'
                ],
                true
            )
        ) {
            $query->where(
                'transportes_solicitacoes.tipo_servico_id',
                (int) $tipo
            );
        }


        /*
        |--------------------------------------------------------------------------
        | UNIDADE DE DESTINO
        |--------------------------------------------------------------------------
        */

        if (
            $unidadeDestinoId !== ''
            && $unidadeDestinoId !== null
        ) {
            $query->where(
                'transportes_solicitacoes.id_unidade_destino',
                (int) $unidadeDestinoId
            );
        }


        /*
        |--------------------------------------------------------------------------
        | CONSOLIDADO
        |--------------------------------------------------------------------------
        */

        /*
        |--------------------------------------------------------------------------
        | CONSOLIDADO
        |--------------------------------------------------------------------------
        |
        | Cada solicitação representa uma viagem.
        | Cada parada cadastrada na solicitação representa mais uma viagem.
        |
        | Exemplo:
        | UBS Figueira -> UBS Horizonte Azul = 1
        | UBS Coimbra  -> UBS Horizonte Azul = 1 (parada)
        | Total para UBS Horizonte Azul = 2
        |
        | As paradas são contabilizadas sem duplicar a solicitação
        | na consulta principal.
        |--------------------------------------------------------------------------
        */

        $paradasPorSolicitacao = DB::table(
            'transportes_remanejamento_paradas'
        )
            ->select(
                'solicitacao_id'
            )
            ->selectRaw(
                'COUNT(*) as total_paradas'
            )
            ->groupBy(
                'solicitacao_id'
            );


        $resultados = $query

            ->leftJoinSub(
                $paradasPorSolicitacao,
                'paradas',
                function ($join) {
                    $join->on(
                        'paradas.solicitacao_id',
                        '=',
                        'transportes_solicitacoes.id'
                    );
                }
            )

            ->select(
                'transportes_solicitacoes.id_unidade_destino',
                'unidade_destino.unidade'
            )

            ->selectRaw(
                'SUM(1 + COALESCE(paradas.total_paradas, 0)) as total'
            )

            ->groupBy(
                'transportes_solicitacoes.id_unidade_destino',
                'unidade_destino.unidade'
            )

            ->orderBy(
                'unidade_destino.unidade'
            )

            ->get();


        $totalGeral = (int) $resultados->sum(
            'total'
        );


        /*
        |--------------------------------------------------------------------------
        | DESCRIÇÃO DOS FILTROS
        |--------------------------------------------------------------------------
        */

        $tipoDescricao = 'Todos';

        if ((string) $tipo === '2') {
            $tipoDescricao = 'Motoboy';
        }

        if ((string) $tipo === '3') {
            $tipoDescricao = 'Remanejamento';
        }


        $unidadeDescricao =
            'Todas as unidades';


        if (
            $unidadeDestinoId !== ''
            && $unidadeDestinoId !== null
        ) {
            $unidadeSelecionada =
                $unidades->firstWhere(
                    'idunidade',
                    (int) $unidadeDestinoId
                );

            if ($unidadeSelecionada) {
                $unidadeDescricao =
                    $unidadeSelecionada->unidade;
            }
        }


        return view(
            'transportes.relatorios.motoboy_remanejamento',
            compact(
                'mes',
                'ano',
                'tipo',
                'unidadeDestinoId',
                'unidades',
                'anos',
                'mesesDisponiveis',
                'resultados',
                'totalGeral',
                'tipoDescricao',
                'unidadeDescricao'
            )
        );
    }


}