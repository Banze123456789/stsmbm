<?php

namespace App\Menu\Filters;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class TransportesAdminFilter implements FilterInterface
{
    /**
     * Mostra o Administrador de Transportes somente para
     * usuários cadastrados e ativos em transportes_usuarios.
     */
    public function transform($item)
    {
        if (
            isset($item['transportes_admin'])
            && $item['transportes_admin'] === true
        ) {
            if (!Auth::check()) {
                return null;
            }

            $temPermissao = DB::table('transportes_usuarios')
                ->where('usuarios_id', Auth::id())
                ->where('ativo', true)
                ->exists();

            if (!$temPermissao) {
                return null;
            }

            unset($item['transportes_admin']);
        }

        return $item;
    }
}
