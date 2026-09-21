<?php

namespace App\Services;

use App\Models\Unidade;
use Illuminate\Support\Facades\DB;
class SetorService
{
    public function querySetores($idPse = null, $idunidade=null)
    {
            $query = Unidade::query()
                ->join('painel_setoresespecialidades as pse', 'pse.idunidade', '=', 'unidades.idunidade')
                ->where('pse.ativo', true)
                ->select(
                    'unidades.idunidade',
                    'unidades.unidade',
                    'pse.id as painel_setoresespecialidades_id',
                    'pse.nome as setor',
                    'pse.ativo'
                );
            if ($idunidade) {
                $query->where('pse.idunidade', $idunidade);
            }    

            if ($idPse) {
                return $query->where('pse.id', $idPse)->first();
            }
          

            return $query->get();
    }


    
}