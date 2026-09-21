<?php

namespace App\Http\Controllers\Equipamento;

use App\Http\Controllers\Controller;
use App\Services\Dashboard\EquipamentosWidgetService;
use Illuminate\Http\JsonResponse;

class EquipamentoDashboardController extends Controller
{
    /**
     * Retorna os indicadores do widget consolidado de Equipamentos.
     */
    public function index(
        EquipamentosWidgetService $service
    ): JsonResponse {

        $dados = $service->dados();

        return response()->json([

            'total' =>
                $dados['total'] ?? 0,

            'ativos' =>
                $dados['ativos'] ?? 0,

            'manutencao' =>
                $dados['manutencao'] ?? 0,

            'sem_historico' =>
                $dados['sem_historico'] ?? 0,

            'sem_movimentacao' =>
                $dados['sem_movimentacao']
                ?? $dados['sem_historico']
                ?? 0,

        ]);
    }
}