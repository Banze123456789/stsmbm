<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoMaterial;


class RelatorioSaldoService
{


    public function saldoAtual(
        $tipo = null,
        $critico = false,
        $pesquisa = null
    )
    {


        $query = AlmoxarifadoMaterial::with([
            'tipo',
            'lotes'
        ])

        ->ativos()

        ->controlaEstoque();



        if($tipo){

            $query->where(
                'tipo_id',
                $tipo
            );

        }



        if($pesquisa){

            $query->pesquisar(
                $pesquisa
            );

        }



        $materiais = $query

            ->orderBy(
                'nome'
            )

            ->get();




        if($critico){


            $materiais = $materiais->filter(function($material){

                return $material->estoqueAbaixoMinimo();

            });


        }



        return $materiais;


    }


}