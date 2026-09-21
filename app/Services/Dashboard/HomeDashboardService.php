<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use App\Services\Almoxarifado\DashboardWidgetService;

class HomeDashboardService
{

    public function widgets(): array
    {

        $widgets = [];


        /*
        |--------------------------------------------------------------------------
        | Almoxarifado
        |--------------------------------------------------------------------------
        */

        if(Auth::user()->can('almoxarifado')){


            $widgets[] = [

                'view' => 'dashboard.widgets.almoxarifado',

                'dados' => app(
                    DashboardWidgetService::class
                )->resumo()

            ];

        }



        /*
        |--------------------------------------------------------------------------
        | Painel
        |--------------------------------------------------------------------------
        */

        if(Auth::user()->can('painel-totem')){


            $widgets[] = [

                'view' => 'dashboard.widgets.painel',

            ];

        }



        return $widgets;


    }


}