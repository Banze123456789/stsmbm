<?php

namespace App\Http\Controllers\Acesso;

use App\Http\Controllers\Controller;

class AcessoController extends Controller
{
    /**
     * Central de Gestão de Acesso.
     */
    public function index()
    {
        return view('acesso.index');
    }
}