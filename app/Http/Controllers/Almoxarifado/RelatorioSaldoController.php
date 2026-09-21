<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoTipo;
use App\Services\Almoxarifado\RelatorioSaldoService;
use Illuminate\Http\Request;

class RelatorioSaldoController extends Controller
{
    public function index(
        Request $request,
        RelatorioSaldoService $service
    ) {

        $materiais = $service->saldoAtual(

            $request->tipo_id,

            $request->boolean('critico'),

            $request->pesquisa

        );

        $listaTipos = AlmoxarifadoTipo::orderBy(
            'nome'
        )->get();

        return view(
            'almoxarifado.relatorios.saldo',
            compact(
                'materiais',
                'listaTipos'
            )
        );

    }
}