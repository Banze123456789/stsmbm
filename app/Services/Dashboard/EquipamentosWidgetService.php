<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class EquipamentosWidgetService
{
    /**
     * Retorna os dados do widget de Equipamentos.
     *
     * O módulo possui somente visão consolidada.
     *
     * O acesso é controlado pela dashboard:
     *
     * equipamentos_consolidado
     */
    public function dados(): array
    {
        $usuario = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | Verifica acesso ao Dashboard
        |--------------------------------------------------------------------------
        |
        | O usuário somente verá Equipamentos se possuir a visão:
        |
        | equipamentos_consolidado
        |
        | vinculada em dashboard_usuario.
        |
        */

        if (
            !$usuario->dashboards()
                ->where(
                    'chave',
                    'equipamentos_consolidado'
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
            | Total de equipamentos
            |--------------------------------------------------------------------------
            */

            'total' =>
                $this->totalEquipamentos(),


            /*
            |--------------------------------------------------------------------------
            | Equipamentos ativos
            |--------------------------------------------------------------------------
            */

            'ativos' =>
                $this->equipamentosAtivos(),


            /*
            |--------------------------------------------------------------------------
            | Equipamentos em manutenção
            |--------------------------------------------------------------------------
            */

            'manutencao' =>
                $this->equipamentosManutencao(),


            /*
            |--------------------------------------------------------------------------
            | Equipamentos sem histórico
            |--------------------------------------------------------------------------
            */

            'sem_historico' =>
                $this->equipamentosSemHistorico(),

        ];
    }


    /**
     * Total de equipamentos.
     */
    private function totalEquipamentos(): int
    {
        return DB::table(
            'equipamentos'
        )

            ->count();
    }


    /**
     * Equipamentos ativos.
     */
    private function equipamentosAtivos(): int
    {
        return DB::table(
            'equipamentos'
        )

            ->where(
                'ativo',
                true
            )

            ->count();
    }


    /**
     * Equipamentos em manutenção.
     *
     * Considera exatamente a mesma regra utilizada
     * na tela de atendimentos:
     *
     * - pega a última movimentação de cada atendimento;
     * - status 8 = encerrado;
     * - status 9 = finalizado;
     * - somente os demais status permanecem em manutenção.
     */
    private function equipamentosManutencao(): int
    {
        return DB::table(
            'equipamento_atendimentos as ea'
        )

            ->where(
                'ea.ativo',
                true
            )

            ->whereExists(function ($query) {

                $query->select(
                    DB::raw(1)
                )

                    ->from(
                        'equipamento_movimentacoes as em'
                    )

                    ->whereColumn(
                        'em.equipamento_atendimento_id',
                        'ea.id'
                    )

                    /*
                    |--------------------------------------------------------------------------
                    | A movimentação precisa ser a última
                    |--------------------------------------------------------------------------
                    */
                    ->whereNotExists(function ($subquery) {

                        $subquery->select(
                            DB::raw(1)
                        )

                            ->from(
                                'equipamento_movimentacoes as em2'
                            )

                            ->whereColumn(
                                'em2.equipamento_atendimento_id',
                                'em.equipamento_atendimento_id'
                            )

                            ->whereColumn(
                                'em2.data_movimentacao',
                                '>',
                                'em.data_movimentacao'
                            );
                    })

                    /*
                    |--------------------------------------------------------------------------
                    | Mesma regra da tela de atendimentos
                    |--------------------------------------------------------------------------
                    */
                    ->whereNotIn(
                        'em.equipamento_status_id',
                        [8, 9]
                    );
            })

            ->count();
    }


    /**
     * Equipamentos sem histórico de atendimento.
     */
    private function equipamentosSemHistorico(): int
    {
        return DB::table(
            'equipamentos as e'
        )

            ->leftJoin(
                'equipamento_atendimentos as ea',
                'ea.equipamento_id',
                '=',
                'e.id'
            )

            ->whereNull(
                'ea.id'
            )

            ->count();
    }
}