<?php

namespace App\Menu\Filters;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class ReservaSalasAdminFilter implements FilterInterface
{
    /**
     * Mostra o Administrador de Reserva de Salas somente para
     * usuários cadastrados e ativos em reserva_sala_permissoes.
     */
    public function transform($item)
    {
        if (
            isset($item['reserva_salas_admin'])
            && $item['reserva_salas_admin'] === true
        ) {
            if (!Auth::check()) {
                return null;
            }

            $temPermissao = DB::table('reserva_sala_permissoes')
                ->where('idusuario', Auth::id())
                ->where('ativo', true)
                ->exists();

            if (!$temPermissao) {
                return null;
            }

            unset($item['reserva_salas_admin']);
        }

        return $item;
    }
}