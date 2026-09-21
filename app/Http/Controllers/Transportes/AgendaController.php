<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Motorista;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\Veiculo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Carbon\Carbon;

class AgendaController extends Controller
{
    /**
     * Tela da agenda
     */
    public function index(): View
    {
        $veiculos = Veiculo::where('ativo', true)
            ->orderBy('descricao')
            ->get();

        $motoristas = Motorista::where('ativo', true)
            ->orderBy('nome')
            ->get();

        return view(
            'transportes.agenda.index',
            compact('veiculos', 'motoristas')
        );
    }

    /**
     * Eventos do calendário
     */
    public function eventos(Request $request): JsonResponse
    {
        $agendamentos = Agendamento::query()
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
                'transportes_motoristas as motoboys',
                'motoboys.id',
                '=',
                'transportes_agendamentos.motoboy_id'
            )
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
                'usuarios',
                'usuarios.id',
                '=',
                'transportes_solicitacoes.id_usuario_solicitante'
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
            ->where('transportes_agendamentos.ativo', true);

        if ($request->filled('veiculo_id')) {
            $agendamentos->where(
                'transportes_agendamentos.veiculo_id',
                $request->veiculo_id
            );
        }

        if ($request->filled('motorista_id')) {
            $agendamentos->where(
                'transportes_agendamentos.motorista_id',
                $request->motorista_id
            );
        }

        $agendamentos = $agendamentos
            ->select(
                'transportes_agendamentos.*',
                'transportes_veiculos.descricao as veiculo',
                'transportes_veiculos.modelo',
                'transportes_veiculos.placa',
                'transportes_veiculos.capacidade',
                'transportes_motoristas.nome as motorista',
                'motoboys.nome as motoboy',
                'transportes_solicitacoes.passageiro',

                DB::raw(
                    "COALESCE(
                        NULLIF(transportes_solicitacoes.origem, ''),
                        unidade_origem.unidade
                    ) as origem"
                ),

                DB::raw(
                    "COALESCE(
                        NULLIF(transportes_solicitacoes.destino, ''),
                        unidade_destino.unidade
                    ) as destino"
                ),

                'transportes_solicitacoes.quantidade_passageiros',
                'transportes_solicitacoes.observacao',
                'transportes_tipos_servicos.descricao as tipo_servico',
                'usuarios.nome as solicitante'
            )
            ->orderBy('inicio')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Complementa os dados da solicitação sem alterar a consulta principal
        |--------------------------------------------------------------------------
        |
        | A quantidade de passageiros pode estar registrada no vínculo da
        | solicitação com a viagem. Fazemos essa busca separadamente para não
        | alterar a consulta do calendário e evitar erro no FullCalendar.
        |
        */
        $solicitacaoIds = $agendamentos
            ->pluck('solicitacao_id')
            ->filter()
            ->unique()
            ->values();

        $quantidadesPorSolicitacao = collect();

        if ($solicitacaoIds->isNotEmpty()) {
            $quantidadesPorSolicitacao = DB::table(
                'transportes_viagem_solicitacoes'
            )
                ->whereIn('solicitacao_id', $solicitacaoIds)
                ->whereNotNull('quantidade_passageiros')
                ->select(
                    'solicitacao_id',
                    DB::raw('MAX(quantidade_passageiros) as quantidade_passageiros')
                )
                ->groupBy('solicitacao_id')
                ->pluck('quantidade_passageiros', 'solicitacao_id');
        }

        foreach ($agendamentos as $agendamento) {

            if (
                empty($agendamento->passageiro)
                && !empty($agendamento->solicitante)
            ) {
                $agendamento->passageiro = $agendamento->solicitante;
            }

            if (
                empty($agendamento->quantidade_passageiros)
                && $quantidadesPorSolicitacao->has($agendamento->solicitacao_id)
            ) {
                $agendamento->quantidade_passageiros =
                    $quantidadesPorSolicitacao->get(
                        $agendamento->solicitacao_id
                    );
            }
        }

        $eventos = [];

        /*
        |--------------------------------------------------------------------------
        | Eventos dos agendamentos existentes
        |--------------------------------------------------------------------------
        */
        foreach ($agendamentos as $agendamento) {
            /*
            | Cada motorista recebe uma cor própria.
            | A cor é determinada pelo ID, portanto permanece estável
            | mesmo quando a agenda é recarregada ou filtrada.
            */
            $coresMotoristas = [
                '#007bff',
                '#28a745',
                '#dc3545',
                '#6f42c1',
                '#fd7e14',
                '#17a2b8',
                '#e83e8c',
                '#20c997',
                '#6610f2',
                '#795548',
                '#343a40',
                '#ffc107',
            ];

            $idResponsavel = $agendamento->motorista_id
                ?? $agendamento->motoboy_id;

            $nomeResponsavel = $agendamento->motorista
                ?? $agendamento->motoboy;

            $indiceCor = $idResponsavel
                ? abs(crc32((string) $idResponsavel)) % count($coresMotoristas)
                : 0;

            $cor = $idResponsavel
                ? $coresMotoristas[$indiceCor]
                : '#6c757d';

            $inicioFormatado = $agendamento->inicio
                ? Carbon::parse($agendamento->inicio)->format('H:i')
                : '-';

            $fimFormatado = $agendamento->fim
                ? Carbon::parse($agendamento->fim)->format('H:i')
                : '-';

            $eventos[] = [
                'id' => $agendamento->id,
                'title' => $inicioFormatado . ' - ' . $fimFormatado . ' | ' .
                    ($agendamento->veiculo ?? '-') . ' | ' .
                    ($nomeResponsavel ?? '-'),
                'start' => $agendamento->inicio,
                'end' => $agendamento->fim,
                'backgroundColor' => $cor,
                'borderColor' => $cor,
                'textColor' => '#ffffff',

                'extendedProps' => [
                    'inicio' => $agendamento->inicio,
                    'fim' => $agendamento->fim,
                    'status' => $agendamento->status,

                    'veiculo' => $agendamento->veiculo,
                    'modelo' => $agendamento->modelo,
                    'placa' => $agendamento->placa,
                    'capacidade' => $agendamento->capacidade,

                    'motorista_id' => $idResponsavel,
                    'motorista' => $nomeResponsavel,
                    'motoboy_id' => $agendamento->motoboy_id,
                    'motoboy' => $agendamento->motoboy,

                    'solicitante' => $agendamento->solicitante,
                    'passageiro' => $agendamento->passageiro,

                    'tipo_servico' => $agendamento->tipo_servico,

                    'origem' => $agendamento->origem,
                    'destino' => $agendamento->destino,

                    'quantidade_passageiros' =>
                        $agendamento->quantidade_passageiros,

                    'observacao' => $agendamento->observacao,
                ],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Solicitações aprovadas aguardando viagem
        |--------------------------------------------------------------------------
        */
        $solicitacoesPendentes = Solicitacao::with(['usuarioSolicitante'])
            ->where('status', 'APROVADO')
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('transportes_agendamentos')
                    ->whereColumn(
                        'transportes_agendamentos.solicitacao_id',
                        'transportes_solicitacoes.id'
                    );
            })
            ->get();

        foreach ($solicitacoesPendentes as $solicitacao) {
            $eventos[] = [
                'id' => 'SOL-' . $solicitacao->id,

                'title' =>
                    'Aguardando viagem - ' .
                    $solicitacao->passageiro,

                'start' =>
                    $solicitacao->data_saida .
                    ' ' .
                    $solicitacao->hora_saida,

                'end' =>
                    $solicitacao->data_saida .
                    ' ' .
                    $solicitacao->hora_saida,

                'backgroundColor' => '#ffc107',
                'borderColor' => '#ffc107',
                'textColor' => '#000000',

                'extendedProps' => [
                    'status' => 'AGUARDANDO VIAGEM',

                    'solicitante' =>
                        $solicitacao->usuarioSolicitante->nome ?? '-',

                    'passageiro' =>
                        $solicitacao->passageiro ?? '-',

                    'origem' => $solicitacao->origem
                        ?: optional(
                            DB::table('unidades')
                                ->where('idunidade', $solicitacao->id_unidade_origem)
                                ->first()
                        )->unidade,

                    'destino' => $solicitacao->destino
                        ?: optional(
                            DB::table('unidades')
                                ->where('idunidade', $solicitacao->id_unidade_destino)
                                ->first()
                        )->unidade,

                    'quantidade_passageiros' =>
                        $solicitacao->quantidade_passageiros,

                    'observacao' =>
                        $solicitacao->observacao,
                ],
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Retorna eventos para FullCalendar
        |--------------------------------------------------------------------------
        */
        return response()->json($eventos);
    }

    /**
     * Ocupação da frota em uma determinada data.
     *
     * Este método é utilizado exclusivamente pela visão
     * de ocupação da Agenda.
     *
     * NÃO altera as regras de agendamento.
     * NÃO altera o método eventos().
     */
    public function ocupacao(Request $request): JsonResponse
    {
        /*
        |--------------------------------------------------------------------------
        | Data consultada
        |--------------------------------------------------------------------------
        |
        | Se nenhuma data for enviada, utiliza a data atual.
        |
        */
        $data = $request->input(
            'data',
            now()->format('Y-m-d')
        );

        /*
        |--------------------------------------------------------------------------
        | Agendamentos do dia
        |--------------------------------------------------------------------------
        |
        | Mantemos somente os agendamentos ativos.
        |
        */
        $agendamentos = Agendamento::query()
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
                'transportes_solicitacoes',
                'transportes_solicitacoes.id',
                '=',
                'transportes_agendamentos.solicitacao_id'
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
            ->where(
                'transportes_agendamentos.ativo',
                true
            )
            ->whereDate(
                'transportes_agendamentos.inicio',
                $data
            )
            ->select(
                'transportes_agendamentos.id',
                'transportes_agendamentos.inicio',
                'transportes_agendamentos.fim',
                'transportes_agendamentos.motorista_id',
                'transportes_agendamentos.veiculo_id',

                'transportes_veiculos.descricao as veiculo',
                'transportes_veiculos.modelo',
                'transportes_veiculos.placa',

                'transportes_motoristas.nome as motorista',

                DB::raw(
                    "COALESCE(
                        NULLIF(transportes_solicitacoes.origem, ''),
                        unidade_origem.unidade
                    ) as origem"
                ),

                DB::raw(
                    "COALESCE(
                        NULLIF(transportes_solicitacoes.destino, ''),
                        unidade_destino.unidade
                    ) as destino"
                ),

                'transportes_solicitacoes.passageiro',
                'transportes_solicitacoes.quantidade_passageiros'
            )
            ->orderBy('transportes_agendamentos.inicio')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Motoristas ativos
        |--------------------------------------------------------------------------
        */
        $motoristas = Motorista::query()
            ->where('ativo', true)
            ->orderBy('nome')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | Veículos ativos
        |--------------------------------------------------------------------------
        */
        $veiculos = Veiculo::query()
            ->where('ativo', true)
            ->orderBy('descricao')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | IDs ocupados
        |--------------------------------------------------------------------------
        */
        $motoristasOcupados = $agendamentos
            ->whereNotNull('motorista_id')
            ->pluck('motorista_id')
            ->unique()
            ->values();

        $veiculosOcupados = $agendamentos
            ->whereNotNull('veiculo_id')
            ->pluck('veiculo_id')
            ->unique()
            ->values();

        /*
        |--------------------------------------------------------------------------
        | Monta agenda dos motoristas
        |--------------------------------------------------------------------------
        */
        $agendaMotoristas = [];

        foreach ($motoristas as $motorista) {
            $transportesMotorista = $agendamentos
                ->where('motorista_id', $motorista->id)
                ->values();

            $agendaMotoristas[] = [
                'id' => $motorista->id,
                'nome' => $motorista->nome,

                'ocupado' => $transportesMotorista->isNotEmpty(),

                'transportes' => $transportesMotorista
                    ->map(function ($agendamento) {
                        return [
                            'id' => $agendamento->id,

                            'inicio' => $agendamento->inicio,
                            'fim' => $agendamento->fim,

                            'veiculo' =>
                                $agendamento->veiculo ?? '-',

                            'modelo' =>
                                $agendamento->modelo ?? '-',

                            'placa' =>
                                $agendamento->placa ?? '-',

                            'origem' =>
                                $agendamento->origem ?? '-',

                            'destino' =>
                                $agendamento->destino ?? '-',

                            'passageiro' =>
                                $agendamento->passageiro ?? '-',

                            'quantidade_passageiros' =>
                                $agendamento->quantidade_passageiros ?? '-',
                        ];
                    })
                    ->values(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Monta agenda dos veículos
        |--------------------------------------------------------------------------
        */
        $agendaVeiculos = [];

        foreach ($veiculos as $veiculo) {
            $transportesVeiculo = $agendamentos
                ->where('veiculo_id', $veiculo->id)
                ->values();

            $agendaVeiculos[] = [
                'id' => $veiculo->id,
                'descricao' => $veiculo->descricao,
                'modelo' => $veiculo->modelo,
                'placa' => $veiculo->placa,

                'ocupado' => $transportesVeiculo->isNotEmpty(),

                'transportes' => $transportesVeiculo
                    ->map(function ($agendamento) {
                        return [
                            'id' => $agendamento->id,

                            'inicio' => $agendamento->inicio,
                            'fim' => $agendamento->fim,

                            'motorista' =>
                                $agendamento->motorista ?? '-',

                            'origem' =>
                                $agendamento->origem ?? '-',

                            'destino' =>
                                $agendamento->destino ?? '-',

                            'passageiro' =>
                                $agendamento->passageiro ?? '-',

                            'quantidade_passageiros' =>
                                $agendamento->quantidade_passageiros ?? '-',
                        ];
                    })
                    ->values(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Resumo
        |--------------------------------------------------------------------------
        */
        $totalTransportes = $agendamentos->count();

        $totalMotoristas = $motoristas->count();

        $totalVeiculos = $veiculos->count();

        $totalMotoristasOcupados =
            $motoristasOcupados->count();

        $totalVeiculosOcupados =
            $veiculosOcupados->count();

        $totalMotoristasDisponiveis =
            max(
                0,
                $totalMotoristas -
                $totalMotoristasOcupados
            );

        $totalVeiculosDisponiveis =
            max(
                0,
                $totalVeiculos -
                $totalVeiculosOcupados
            );

        /*
        |--------------------------------------------------------------------------
        | Retorno
        |--------------------------------------------------------------------------
        */
        return response()->json([
            'data' => $data,

            'resumo' => [
                'total_transportes' => $totalTransportes,

                'total_motoristas' => $totalMotoristas,
                'motoristas_ocupados' =>
                    $totalMotoristasOcupados,
                'motoristas_disponiveis' =>
                    $totalMotoristasDisponiveis,

                'total_veiculos' => $totalVeiculos,
                'veiculos_ocupados' =>
                    $totalVeiculosOcupados,
                'veiculos_disponiveis' =>
                    $totalVeiculosDisponiveis,
            ],

            'motoristas' => $agendaMotoristas,

            'veiculos' => $agendaVeiculos,
        ]);
    }
}