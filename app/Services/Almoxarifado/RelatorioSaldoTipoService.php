<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use Illuminate\Support\Collection;

class RelatorioSaldoTipoService
{
    public function listar(
        $tipoId = null,
        $critico = false
    ): Collection
    {

        $query = AlmoxarifadoMaterial::with([
            'tipo',
            'lotes'
        ])
        ->ativos()
        ->controlaEstoque();

        /*
        |--------------------------------------------------------------------------
        | Filtra pelo Tipo
        |--------------------------------------------------------------------------
        */

        if ($tipoId) {

            $query->where(
                'tipo_id',
                $tipoId
            );

        }

        $materiais = $query
            ->orderBy('nome')
            ->get();

        $resultado = collect();

        foreach ($materiais as $material) {

            if ($critico && !$material->estoqueAbaixoMinimo()) {
                continue;
            }

            $saldo = $material->saldoAtual();

            $nome = optional($material->tipo)->nome ?? 'SEM TIPO';

            if (!$resultado->has($nome)) {

                $resultado->put($nome, (object)[

                    'nome' => $nome,

                    'quantidade' => 0,

                    'itens' => 0,

                ]);

            }

            $resultado[$nome]->quantidade += $saldo;

            $resultado[$nome]->itens++;

        }

        return $resultado
            ->sortBy('nome')
            ->values();

    }
}