<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class AtividadeExternaCentralController extends Controller
{
    /**
     * Exibe a Central de Atividades Externas.
     */
    public function index()
    {
        if (!Auth::check()) {
            abort(403);
        }

        return view('atividades_externas.central');
    }
}