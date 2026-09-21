<?php

namespace App\Http\Controllers\TI;

use App\Http\Controllers\Controller;

class TIController extends Controller
{
    /**
     * Central de Tecnologia da Informação.
     */
    public function index()
    {
        return view('ti.index');
    }
}