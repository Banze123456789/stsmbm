<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\PseWidgetService;
use Illuminate\Http\Request;

class PseDashboardController extends Controller
{
    /**
     * Dashboard PSE - Visão da Unidade.
     */
    public function unidade(
        PseWidgetService $pseService,
        Request $request
    ) {
        $dados = $pseService->dados();

        if ($request->expectsJson()) {
            return response()->json(
                $dados['unidade']
            );
        }

        return view(
            'dashboard.widgets.pse.unidade',
            [
                'dados' => $dados['unidade'],
            ]
        );
    }


    /**
     * Dashboard PSE - Visão Consolidada.
     */
    public function consolidado(
        PseWidgetService $pseService,
        Request $request
    ) {
        $dados = $pseService->dados();

        if ($request->expectsJson()) {
            return response()->json(
                $dados['consolidado']
            );
        }

        return view(
            'dashboard.widgets.pse.consolidado',
            [
                'dados' => $dados['consolidado'],
            ]
        );
    }
}