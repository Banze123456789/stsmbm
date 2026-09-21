<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AlmoxarifadoWidgetService
{
    /**
     * Retorna os dados do widget do TI Almoxarifado.
     *
     * O Almoxarifado possui somente visão consolidada.
     *
     * O acesso é controlado pela dashboard:
     *
     * almoxarifado_consolidado
     */
    public function dados(): array
    {
        $usuario = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | Verifica acesso ao Dashboard
        |--------------------------------------------------------------------------
        |
        | O usuário somente verá o Almoxarifado se possuir a visão
        | "almoxarifado_consolidado" vinculada em dashboard_usuario.
        |
        */

        if (
            !$usuario->dashboards()
                ->where(
                    'chave',
                    'almoxarifado_consolidado'
                )
                ->where(
                    'ativo',
                    true
                )
                ->exists()
        ) {

            return [
                'mostrar' => false,
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Indicadores
        |--------------------------------------------------------------------------
        |
        | Mantemos exatamente as consultas que já existiam.
        |
        */

        return [

            'mostrar' => true,


            /*
            |--------------------------------------------------------------------------
            | Materiais abaixo do estoque mínimo
            |--------------------------------------------------------------------------
            */

            'materiais_minimo' =>
                $this->materiaisAbaixoMinimo(),


            /*
            |--------------------------------------------------------------------------
            | Solicitações pendentes
            |--------------------------------------------------------------------------
            */

            'solicitacoes_pendentes' =>
                $this->solicitacoesPendentes(),


            /*
            |--------------------------------------------------------------------------
            | Expedições em andamento
            |--------------------------------------------------------------------------
            */

            'expedicoes_andamento' =>
                $this->expedicoesAndamento(),


            /*
            |--------------------------------------------------------------------------
            | Movimentações realizadas no mês
            |--------------------------------------------------------------------------
            */

            'movimentacoes_mes' =>
                $this->movimentacoesMes(),

        ];
    }


    /**
     * Materiais abaixo do estoque mínimo.
     */
    private function materiaisAbaixoMinimo(): int
    {
        return DB::table(
            'almoxarifado_materiais as m'
        )

            ->where(
                'm.ativo',
                true
            )

            ->whereRaw(
                '
                COALESCE(
                    (
                        SELECT SUM(l.saldo)

                        FROM almoxarifado_lotes l

                        WHERE l.material_id = m.id
                    ),
                    0
                )
                <=
                m.estoque_minimo
                '
            )

            ->count();
    }


    /**
     * Solicitações pendentes.
     */
    private function solicitacoesPendentes(): int
    {
        return DB::table(
            'almoxarifado_solicitacoes'
        )

            ->where(
                'status',
                'PENDENTE'
            )

            ->count();
    }


    /**
     * Expedições em andamento.
     */
    private function expedicoesAndamento(): int
    {
        return DB::table(
            'almoxarifado_solicitacoes'
        )

            ->whereIn(
                'status',
                [
                    'APROVADA',
                    'EM_SEPARACAO',
                ]
            )

            ->count();
    }


    /**
     * Movimentações realizadas no mês.
     */
    private function movimentacoesMes(): int
    {
        return DB::table(
            'almoxarifado_movimentacoes'
        )

            ->whereMonth(
                'created_at',
                now()->month
            )

            ->whereYear(
                'created_at',
                now()->year
            )

            ->count();
    }
}