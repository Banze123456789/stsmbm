<?php

namespace App\Http\Controllers\TransportesAdminCentral;

use App\Http\Controllers\Controller;
use App\Models\Transportes\TransportesUsuario;
use Illuminate\Support\Facades\Auth;

class TransportesAdminCentralController extends Controller
{
    /**
     * Central do Administrador de Transportes.
     */
    public function index()
    {
        $autorizado = TransportesUsuario::where(
            'usuarios_id',
            Auth::id()
        )
            ->where(
                'ativo',
                true
            )
            ->exists();

        if (!$autorizado) {
            return view(
                'transportes-admin-central.acesso-negado'
            );
        }

        return view(
            'transportes-admin-central.index'
        );
    }
}