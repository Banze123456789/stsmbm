<?php

namespace App\Http\Controllers\VotacaoCentral;

use App\Http\Controllers\Controller;

class VotacaoCentralController extends Controller
{
    /**
     * Central de Votação.
     */
    public function index()
    {
        return view('votacao-central.index');
    }
}