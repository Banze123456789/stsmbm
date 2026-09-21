<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;

class PseCentralController extends Controller
{
    /**
     * Central de acesso do PSE.
     */
    public function index()
    {
        return view('pse-central.index');
    }
}