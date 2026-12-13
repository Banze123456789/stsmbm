<?php

namespace App\Menu\Filters;

use App\Models\Protocolos\ProtocolosUsuario;
use Illuminate\Support\Facades\Auth;

class ProtocolosFilter
{
    public function transform($item)
    {
        /*
        |--------------------------------------------------------------------------
        | Itens que não pertencem aos Protocolos
        |--------------------------------------------------------------------------
        */

        if (
            !isset($item['protocolos_acesso'])
            ||
            $item['protocolos_acesso'] !== true
        ) {
            return $item;
        }


        /*
        |--------------------------------------------------------------------------
        | Usuário não autenticado
        |--------------------------------------------------------------------------
        */

        if (!Auth::check()) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | Verifica permissão
        |--------------------------------------------------------------------------
        */

        $temAcesso = ProtocolosUsuario::where(
            'usuarios_id',
            Auth::id()
        )
            ->where('ativo', true)
            ->exists();


        /*
        |--------------------------------------------------------------------------
        | Sem permissão
        |--------------------------------------------------------------------------
        */

        if (!$temAcesso) {
            return false;
        }


        /*
        |--------------------------------------------------------------------------
        | Com permissão
        |--------------------------------------------------------------------------
        */

        return $item;
    }
}