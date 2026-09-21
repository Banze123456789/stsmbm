<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoTipo;
use App\Services\Almoxarifado\RelatorioSaldoTipoService;
use Illuminate\Http\Request;

class RelatorioSaldoTipoController extends Controller
{
    /**
     * Relatório consolidado de saldo por tipo de material.
     */
    public function index(
        Request $request,
        RelatorioSaldoTipoService $service
    ) {

        $tipos = $service->listar(

            $request->tipo_id,

            $request->boolean('critico')

        );

        $listaTipos = AlmoxarifadoTipo::orderBy(
            'nome'
        )->get();

        return view(
            'almoxarifado.relatorios.saldo_tipo',
            compact(
                'tipos',
                'listaTipos'
            )
        );

    }
}