<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Services\Almoxarifado\DashboardService;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    private DashboardService $service;

    public function __construct(
        DashboardService $service
    ) {
        $this->service = $service;
    }

    /**
     * Dashboard principal do Almoxarifado.
     */
    public function index(Request $request)
    {
        $dados = $this->service->dados();

        if ($request->ajax()) {
            return response()->json([
                'dados' => $dados,
            ]);
        }

        return view(
            'almoxarifado.dashboard',
            compact(
                'dados'
            )
        );
    }
}