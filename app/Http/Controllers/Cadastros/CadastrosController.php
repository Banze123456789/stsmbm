<?php

namespace App\Http\Controllers\Cadastros;

use App\Http\Controllers\Controller;

class CadastrosController extends Controller
{
    /**
     * Central de Cadastros Base
     */
    public function index()
    {
        return view('cadastros.index');
    }
}