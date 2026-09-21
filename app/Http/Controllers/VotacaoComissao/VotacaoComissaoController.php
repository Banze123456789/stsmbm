<?php

namespace App\Http\Controllers\VotacaoComissao;

use App\Http\Controllers\Controller;

class VotacaoComissaoController extends Controller
{
    /**
     * Central da Comissão de Votação.
     */
    public function index()
    {
        return view('votacao-comissao.index');
    }
}