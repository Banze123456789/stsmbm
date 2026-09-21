<?php

namespace App\Services;

use App\Models\Unidade;
use Illuminate\Support\Facades\DB;
class UnidadeService
{

    public function queryUnidade($idunidade = null, $nome = null)
    {
        $query = Unidade::query()
            ->where('apagado', 0)
            ->where('os', 'cejam')
            ->when($idunidade, function ($query) use ($idunidade) {
                $query->where('idunidade', $idunidade);
            })
            ->when($nome, function ($query) use ($nome) {
                $query->where('nome', 'ilike', "%{$nome}%");
            });

        // se algum filtro foi informado → retorna 1 registro
        if ($idunidade || $nome) {
            return $query->first();
        }

        // sem filtro → lista completa
        return $query->get();
    }
}