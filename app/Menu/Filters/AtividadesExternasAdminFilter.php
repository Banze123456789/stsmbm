<?php

namespace App\Menu\Filters;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class AtividadesExternasAdminFilter implements FilterInterface
{
    public function transform($item)
    {
        if (
            isset($item['atividades_externas_admin'])
            && $item['atividades_externas_admin'] === true
        ) {
            if (!Auth::check()) {
                return null;
            }

            $temPermissao = DB::table('atividades_externas_permissoes')
                ->where('idusuario', Auth::id())
                ->where('ativo', true)
                ->exists();

            if (!$temPermissao) {
                return null;
            }

            unset($item['atividades_externas_admin']);
        }

        return $item;
    }
}
