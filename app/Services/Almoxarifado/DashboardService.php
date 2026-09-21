<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use App\Models\Almoxarifado\AlmoxarifadoExpedicao;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function dados(): array
    {
        $inicioMes = Carbon::now()
            ->startOfMonth();

        return [

            /*
            |--------------------------------------------------------------------------
            | CARDS
            |--------------------------------------------------------------------------
            */

            'totalMateriais' => AlmoxarifadoMaterial::count(),

            'totalEstoque' => AlmoxarifadoLote::sum(
                'saldo'
            ),

            'estoqueBaixo' => AlmoxarifadoMaterial::whereHas(
                'lotes',
                function ($q) {

                    $q->whereColumn(
                        'saldo',
                        '<',
                        'estoque_minimo'
                    );

                }
            )->count(),

            'solicitacoesPendentes' => AlmoxarifadoSolicitacao::whereIn(
                'status',
                [
                    'PENDENTE',
                    'APROVADA'
                ]
            )->count(),

            'expedicoesAndamento' => AlmoxarifadoExpedicao::whereIn(
                'status',
                [
                    'Pendente',
                    'Separando',
                    'Separada'
                ]
            )->count(),

            'movimentacoesMes' => AlmoxarifadoMovimentacao::where(
                'created_at',
                '>=',
                $inicioMes
            )->count(),

            /*
            |--------------------------------------------------------------------------
            | CONSUMO ÚLTIMOS 6 MESES
            |--------------------------------------------------------------------------
            */

            'consumoMensal' => AlmoxarifadoMovimentacao::select(

                    DB::raw(
                        "TO_CHAR(created_at,'MM/YYYY') as mes"
                    ),

                    DB::raw(
                        "SUM(quantidade) as total"
                    )

                )

                ->where(
                    'tipo',
                    'SAIDA'
                )

                ->where(
                    'created_at',
                    '>=',
                    Carbon::now()
                        ->subMonths(6)
                        ->startOfMonth()
                )

                ->groupBy(
                    DB::raw(
                        "TO_CHAR(created_at,'MM/YYYY')"
                    )
                )

                ->orderBy(
                    DB::raw(
                        "MIN(created_at)"
                    )
                )

                ->get(),

            /*
            |--------------------------------------------------------------------------
            | TOP 10 MATERIAIS CONSUMIDOS
            |--------------------------------------------------------------------------
            */

            'topMateriais' => AlmoxarifadoMovimentacao::select(

                    'almoxarifado_lotes.material_id',

                    'almoxarifado_materiais.nome as material_nome',

                    DB::raw(
                        "SUM(almoxarifado_movimentacoes.quantidade) as total"
                    )

                )

                ->join(
                    'almoxarifado_lotes',
                    'almoxarifado_lotes.id',
                    '=',
                    'almoxarifado_movimentacoes.lote_id'
                )

                ->join(
                    'almoxarifado_materiais',
                    'almoxarifado_materiais.id',
                    '=',
                    'almoxarifado_lotes.material_id'
                )

                ->where(
                    'almoxarifado_movimentacoes.tipo',
                    'SAIDA'
                )

                ->groupBy(
                    'almoxarifado_lotes.material_id',
                    'almoxarifado_materiais.nome'
                )

                ->orderByDesc(
                    'total'
                )

                ->limit(10)

                ->get(),

            /*
            |--------------------------------------------------------------------------
            | CONSUMO POR UNIDADE
            |--------------------------------------------------------------------------
            */

            'consumoPorUnidade' => AlmoxarifadoMovimentacao::select(

                    'unidades.unidade',

                    'unidades.centro_custo',

                    DB::raw(
                        "SUM(almoxarifado_movimentacoes.quantidade) as total"
                    )

                )

                ->join(
                    'unidades',
                    'unidades.idunidade',
                    '=',
                    'almoxarifado_movimentacoes.idunidade'
                )

                ->where(
                    'almoxarifado_movimentacoes.tipo',
                    'SAIDA'
                )

                ->where(
                    'almoxarifado_movimentacoes.created_at',
                    '>=',
                    Carbon::now()->startOfMonth()
                )

                ->groupBy(
                    'unidades.unidade',
                    'unidades.centro_custo'
                )

                ->orderByDesc(
                    'total'
                )

                ->limit(10)

                ->get(),

            /*
            |--------------------------------------------------------------------------
            | ÚLTIMAS MOVIMENTAÇÕES
            |--------------------------------------------------------------------------
            */

            'ultimasMovimentacoes' => AlmoxarifadoMovimentacao::with([

                    'lote.material',

                    'usuario'

                ])

                ->orderByDesc(
                    'id'
                )

                ->limit(10)

                ->get(),

            /*
            |--------------------------------------------------------------------------
            | MATERIAIS CRÍTICOS
            |--------------------------------------------------------------------------
            */

            'materiaisCriticos' => AlmoxarifadoMaterial::whereHas(

                'lotes',

                function ($q) {

                    $q->whereColumn(
                        'saldo',
                        '<',
                        'estoque_minimo'
                    );

                }

            )

            ->with('lotes')

            ->limit(10)

            ->get(),

        ];
    }
}