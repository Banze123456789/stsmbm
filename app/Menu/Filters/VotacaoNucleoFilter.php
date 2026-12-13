<?php

namespace App\Menu\Filters;

use App\Models\Votacao\VotacaoNucleoUsuario;
use Illuminate\Support\Facades\Auth;

class VotacaoNucleoFilter
{
    public function transform($item)
    {
        /*
        |--------------------------------------------------------------------------
        | Itens que não pertencem ao Núcleo de Votação
        |--------------------------------------------------------------------------
        |
        | O filtro é global no AdminLTE.
        | Portanto, qualquer item que não possua a marca
        | "votacao_nucleo" deve passar normalmente.
        |
        */

        if (
            !isset($item['votacao_nucleo'])
            ||
            $item['votacao_nucleo'] !== true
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
        | Verifica permissão do Núcleo de Votação
        |--------------------------------------------------------------------------
        |
        | Somente usuários cadastrados na tabela
        | votacao_nucleo_usuarios com ativo = true
        | podem visualizar o item.
        |
        */

        $temAcesso = VotacaoNucleoUsuario::where(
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