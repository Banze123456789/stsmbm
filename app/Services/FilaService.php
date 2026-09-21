<?php

namespace App\Services;

use App\Models\Unidade;
use Illuminate\Support\Facades\DB;
class FilaService
{
    public function queryFilas($painel_filas_id = null)
    {
        $query = DB::table('painel_filas as pf')
                ->join('painel_setoresespecialidades as pse', 'pse.id', '=', 'pf.painel_setoresespecialidades_id')
                ->join('unidades as u', 'u.idunidade', '=', 'pse.idunidade')
                ->where('pf.ativo', true)
                ->select(
                    'pf.id',
                    'pf.painel_setoresespecialidades_id',
                    'pf.nome',
                    'pf.prioridade',
                    'pse.nome as setor',
                    'u.unidade as unidade'
                );

            // se vier ID → filtra e retorna 1 registro
            if ($painel_filas_id) {
                return $query->where('pf.id', $painel_filas_id)->first();
            }

            // senão → retorna todos
            return $query->get();
            }
}