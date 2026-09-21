<?php

namespace App\Http\Controllers\TransportesCentral;

use App\Http\Controllers\Controller;

class TransportesCentralController extends Controller
{
    /**
     * Central de Transportes.
     */
    public function index()
    {
        return view('transportes-central.index');
    }
}