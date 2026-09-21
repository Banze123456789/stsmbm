<?php

namespace App\Services\Pse;

use App\Models\Pse\PseMutiraoApoio;
use App\Models\Pse\PseAvaliacao;
use Illuminate\Support\Facades\Auth;


class PseMutiraoApoioService
{


    public function dados($ano, $mes)
    {


        $idunidade = Auth::user()->idunidade;



        /*
        |--------------------------------------------------------------------------
        | Registros lançados no Mutirão Apoio
        |--------------------------------------------------------------------------
        */


        $registros = PseMutiraoApoio::where([

            'ano' => $ano,

            'mes' => $mes,

            'idunidade' => $idunidade

        ])

        ->orderBy(
            'dentista'
        )

        ->get();







        /*
        |--------------------------------------------------------------------------
        | Avaliações gerais do período
        |--------------------------------------------------------------------------
        */


        $avaliacoes = PseAvaliacao::where(

                'idunidade',

                $idunidade

            )

            ->where(
                'tipo',
                'Mutirão Apoio'
            )

            ->whereYear(
                'data_avaliacao',
                $ano
            )

            ->whereMonth(
                'data_avaliacao',
                $mes
            );







        /*
        |--------------------------------------------------------------------------
        | Avaliações por dentista
        |--------------------------------------------------------------------------
        */


        $dentistas = [];




        foreach ($registros as $item) {


            $avaliacoesDentista = PseAvaliacao::where(

                    'idunidade',

                    $idunidade

                )

                ->where(
                    'idcolaborador',
                    $item->idcolaborador
                )

                ->where(
                    'tipo',
                    'Mutirão Apoio'
                )

                ->whereYear(
                    'data_avaliacao',
                    $ano
                )

                ->whereMonth(
                    'data_avaliacao',
                    $mes
                );






            $dentistas[] = [


                'idcolaborador' => $item->idcolaborador,


                'nome' => $item->dentista,



                'triagens' => (clone $avaliacoesDentista)

                    ->where(
                        'realizou_triagem',
                        true
                    )

                    ->count(),




                'verniz' => (clone $avaliacoesDentista)

                    ->where(
                        'verniz_fluor',
                        true
                    )

                    ->count(),




                'art' => (clone $avaliacoesDentista)

                    ->sum(
                        'qtd_art'
                    ),




                'selante' => (clone $avaliacoesDentista)

                    ->where(
                        'qtd_selante',
                        '>',
                        0
                    )

                    ->count(),




                'cariostatico' => (clone $avaliacoesDentista)

                    ->where(
                        'qtd_cariostatico',
                        '>',
                        0
                    )

                    ->count(),


            ];

        }








        return [



            /*
            |--------------------------------------------------------------------------
            | Lançamentos realizados
            |--------------------------------------------------------------------------
            */

            'registros' => $registros,





            /*
            |--------------------------------------------------------------------------
            | Indicadores gerais (mantido)
            |--------------------------------------------------------------------------
            */


            'triagens' => (clone $avaliacoes)

                ->where(
                    'realizou_triagem',
                    true
                )

                ->count(),




            'verniz' => (clone $avaliacoes)

                ->where(
                    'verniz_fluor',
                    true
                )

                ->count(),




            'art' => (clone $avaliacoes)

                ->sum(
                    'qtd_art'
                ),




            'selante' => (clone $avaliacoes)

                ->where(
                    'qtd_selante',
                    '>',
                    0
                )

                ->count(),




            'cariostatico' => (clone $avaliacoes)

                ->where(
                    'qtd_cariostatico',
                    '>',
                    0
                )

                ->count(),





            /*
            |--------------------------------------------------------------------------
            | Indicadores separados por dentista
            |--------------------------------------------------------------------------
            */

            'dentistas' => $dentistas,


        ];

    }


}