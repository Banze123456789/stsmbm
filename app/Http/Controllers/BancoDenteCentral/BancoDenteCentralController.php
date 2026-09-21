<?php

namespace App\Http\Controllers\BancoDenteCentral;

use App\Http\Controllers\Controller;

class BancoDenteCentralController extends Controller
{
    /**
     * Central de acesso do Banco de Dentes.
     */
    public function index()
    {
        return view('banco-dente-central.index');
    }
}