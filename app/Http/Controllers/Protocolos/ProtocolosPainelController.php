<?php

namespace App\Http\Controllers\Protocolos;

use App\Http\Controllers\Controller;

class ProtocolosPainelController extends Controller
{
    public function index()
    {
        return view('protocolos.protocolos_painel.index');
    }
}