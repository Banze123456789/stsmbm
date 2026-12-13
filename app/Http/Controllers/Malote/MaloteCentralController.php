<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;

class MaloteCentralController extends Controller
{
    /**
     * Exibe a central de gestão de malotes.
     */
    public function index(): View
    {
        return view('malote.central');
    }
}
