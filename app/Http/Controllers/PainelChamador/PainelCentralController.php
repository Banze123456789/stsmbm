<?php

namespace App\Http\Controllers\PainelChamador;

use App\Http\Controllers\Controller;

class PainelCentralController extends Controller
{
    /**
     * Central de acesso do módulo Painel.
     */
    public function index()
    {
        return view('painel-central.index');
    }
}