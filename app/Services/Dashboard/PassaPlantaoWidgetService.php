<?php

namespace App\Services\Dashboard;

use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PassaPlantaoWidgetService
{
    /**
     * Retorna os dados do widget Passa Plantão.
     *
     * O Passa Plantão possui somente visão consolidada.
     *
     * O acesso é controlado pela dashboard:
     *
     * passaplantao_consolidado
     */
    public function dados(): array
    {
        $usuario = Auth::user();


        /*
        |--------------------------------------------------------------------------
        | Verifica acesso ao Dashboard
        |--------------------------------------------------------------------------
        |
        | O usuário somente verá Passa Plantão se possuir a visão:
        |
        | passaplantao_consolidado
        |
        | vinculada em dashboard_usuario.
        |
        */

        if (
            !$usuario->dashboards()
                ->where(
                    'chave',
                    'passaplantao_consolidado'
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
        | Dados
        |--------------------------------------------------------------------------
        */

        return [

            'mostrar' => true,

            'registros' => $this->ultimosPlantao(),

        ];
    }


    /**
     * Últimos registros do Passa Plantão.
     *
     * Segunda:
     * sábado + domingo + segunda.
     *
     * Demais dias:
     * ontem + hoje.
     */
    private function ultimosPlantao()
    {
        $hoje = Carbon::today();


        /*
        |--------------------------------------------------------------------------
        | Segunda-feira
        |--------------------------------------------------------------------------
        |
        | Busca:
        | sábado + domingo + segunda.
        |
        */

        if ($hoje->isMonday()) {

            $inicio = Carbon::today()
                ->subDays(2);

        } else {

            /*
            |--------------------------------------------------------------------------
            | Terça-feira em diante
            |--------------------------------------------------------------------------
            |
            | Busca:
            | ontem + hoje.
            |
            */

            $inicio = Carbon::today()
                ->subDay();
        }


        return DB::table(
            'passaplantao as p'
        )

            ->join(
                'usuarios as u',
                'u.id',
                '=',
                'p.usuarios_id'
            )

            ->join(
                'unidades as un',
                'un.idunidade',
                '=',
                'p.idunidade'
            )

            ->leftJoin(
                'passaplantao_prioridade as pp',
                'pp.id',
                '=',
                'p.passaplantao_prioridade_id'
            )

            ->where(
                'p.ativo',
                true
            )

            ->whereBetween(
                'p.created_at',
                [
                    $inicio,
                    Carbon::now(),
                ]
            )

            ->select(

                'p.id',

                'un.unidade',

                'u.nome',

                'pp.prioridade',

                'p.created_at'

            )

            ->orderBy(
                'p.created_at',
                'desc'
            )

            ->limit(10)

            ->get();
    }
}