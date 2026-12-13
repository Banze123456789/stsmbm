<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransportesWidgetService
{
    /**
     * Retorna os dados do Dashboard de Transportes.
     *
     * - Unidade: somente solicitações da unidade do usuário logado.
     * - Consolidado: todas as solicitações, sem detalhamento por unidade.
     */
    public function dados()
    {
        $idunidade = Auth::user()->idunidade ?? null;

        return [
            'tem_unidade' => !empty($idunidade),

            'unidade' => $idunidade
                ? $this->dadosUnidade($idunidade)
                : null,

            'consolidado' => $this->dadosConsolidado(),
        ];
    }

    private function dadosUnidade($idunidade)
    {
        $base = DB::table('transportes_solicitacoes')
            ->where('idunidade', $idunidade)
            ->where(function ($query) {
                $query
                    ->whereNull('excluido')
                    ->orWhere('excluido', false);
            });

        $solicitacoes = (clone $base)->count();

        $agendadas = (clone $base)
            ->where('status', 'AGENDADO')
            ->count();

        $canceladas = (clone $base)
            ->where('status', 'CANCELADO')
            ->count();

        $porTipo = (clone $base)
            ->select(
                'tipo_servico_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tipo_servico_id')
            ->orderBy('tipo_servico_id')
            ->get()
            ->map(function ($item) {
                return [
                    'tipo_servico_id' => (int) $item->tipo_servico_id,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        $porMes = (clone $base)
            ->whereNotNull('data_saida')
            ->select(
                DB::raw("EXTRACT(MONTH FROM data_saida) as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('data_saida', now()->year)
            ->groupBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->orderBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->get()
            ->map(function ($item) {
                return [
                    'mes' => (int) $item->mes,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        $porDia = (clone $base)
            ->whereNotNull('data_saida')
            ->select(
                DB::raw("EXTRACT(MONTH FROM data_saida) as mes"),
                DB::raw("EXTRACT(DAY FROM data_saida) as dia"),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('data_saida', now()->year)
            ->groupBy(
                DB::raw("EXTRACT(MONTH FROM data_saida)"),
                DB::raw("EXTRACT(DAY FROM data_saida)")
            )
            ->orderBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->orderBy(DB::raw("EXTRACT(DAY FROM data_saida)"))
            ->get()
            ->map(function ($item) {
                return [
                    'mes' => (int) $item->mes,
                    'dia' => (int) $item->dia,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        return [
            'idunidade' => $idunidade,
            'solicitacoes' => $solicitacoes,
            'agendadas' => $agendadas,
            'canceladas' => $canceladas,
            'por_tipo' => $porTipo,
            'por_mes' => $porMes,
            'por_dia' => $porDia,
        ];
    }

    private function dadosConsolidado()
    {
        $base = DB::table('transportes_solicitacoes')
            ->where(function ($query) {
                $query
                    ->whereNull('excluido')
                    ->orWhere('excluido', false);
            });

        $solicitacoes = (clone $base)->count();

        $agendadas = (clone $base)
            ->where('status', 'AGENDADO')
            ->count();

        $canceladas = (clone $base)
            ->where('status', 'CANCELADO')
            ->count();

        $porTipo = (clone $base)
            ->select(
                'tipo_servico_id',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('tipo_servico_id')
            ->orderBy('tipo_servico_id')
            ->get()
            ->map(function ($item) {
                return [
                    'tipo_servico_id' => (int) $item->tipo_servico_id,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        $porMes = (clone $base)
            ->whereNotNull('data_saida')
            ->select(
                DB::raw("EXTRACT(MONTH FROM data_saida) as mes"),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('data_saida', now()->year)
            ->groupBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->orderBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->get()
            ->map(function ($item) {
                return [
                    'mes' => (int) $item->mes,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        $porDia = (clone $base)
            ->whereNotNull('data_saida')
            ->select(
                DB::raw("EXTRACT(MONTH FROM data_saida) as mes"),
                DB::raw("EXTRACT(DAY FROM data_saida) as dia"),
                DB::raw('COUNT(*) as total')
            )
            ->whereYear('data_saida', now()->year)
            ->groupBy(
                DB::raw("EXTRACT(MONTH FROM data_saida)"),
                DB::raw("EXTRACT(DAY FROM data_saida)")
            )
            ->orderBy(DB::raw("EXTRACT(MONTH FROM data_saida)"))
            ->orderBy(DB::raw("EXTRACT(DAY FROM data_saida)"))
            ->get()
            ->map(function ($item) {
                return [
                    'mes' => (int) $item->mes,
                    'dia' => (int) $item->dia,
                    'total' => (int) $item->total,
                ];
            })
            ->values();

        return [
            'solicitacoes' => $solicitacoes,
            'agendadas' => $agendadas,
            'canceladas' => $canceladas,
            'por_tipo' => $porTipo,
            'por_mes' => $porMes,
            'por_dia' => $porDia,
        ];
    }
}
