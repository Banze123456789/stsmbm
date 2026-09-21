<?php

namespace App\Services;

use App\Models\Unidade;
use Illuminate\Support\Facades\DB;
class GuicheService
{
    public function queryGuiches($id = null, $idunidade = null)
    {
        $query = DB::table('painel_guiches as pg')
            ->join('painel_setoresespecialidades as pse', 'pse.id', '=', 'pg.painel_setoresespecialidades_id')
            ->join('unidades as u', 'u.idunidade', '=', 'pse.idunidade')
            ->where('pg.ativo', true)
           // ->where('pse.idunidade', $idunidade)
            ->select(
                'pse.nome as setor',
                'pg.nome as guiche',
                'u.unidade as unidade',
                'pg.id as guiche_id',
                'pse.id as painel_setoresespecialidades_id'
            )
            ->when($id, function ($query) use ($id) {
                $query->where('pg.id', $id);
            });
            if ($idunidade) {
                $query->where('pse.idunidade', $idunidade);
            }    

        // se informou ID → retorna 1 registro
        if ($id) {
            return $query->first();
        }

        // senão → lista completa
        return $query->get();
    }
}