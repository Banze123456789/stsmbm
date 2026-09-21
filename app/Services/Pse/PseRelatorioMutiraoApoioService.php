<?php

namespace App\Services\Pse;

use App\Models\Pse\PseMutiraoApoio;
use App\Models\Pse\PseAvaliacao;


class PseRelatorioMutiraoApoioService
{


    public function consolidado(
        $ano,
        $mes,
        $idunidade = null
    )
    {



        $registros = PseMutiraoApoio::select(

                'pse_mutirao_apoio.*',

                'unidades.unidade'

            )


            ->join(
                'unidades',
                'unidades.idunidade',
                '=',
                'pse_mutirao_apoio.idunidade'
            )


            ->where(
                'pse_mutirao_apoio.ano',
                $ano
            )


            ->where(
                'pse_mutirao_apoio.mes',
                $mes
            );






        /*
        |--------------------------------------------------------------------------
        | FILTRO POR UNIDADE
        |--------------------------------------------------------------------------
        |
        | pse-unidade:
        |   recebe somente a unidade logada
        |
        | pse-gestao:
        |   recebe null e traz todas
        |
        |--------------------------------------------------------------------------
        */



        if ($idunidade) {


            $registros->where(

                'pse_mutirao_apoio.idunidade',

                $idunidade

            );


        }







        $registros = $registros

            ->orderBy(
                'unidades.unidade'
            )


            ->orderBy(
                'pse_mutirao_apoio.dentista'
            )


            ->get();









        $relatorio = [];








        foreach ($registros as $registro) {





            $avaliacoes = PseAvaliacao::where(

                    'idunidade',

                    $registro->idunidade

                )


                ->where(

                    'idcolaborador',

                    $registro->idcolaborador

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









            $relatorio[] = [



                'unidade' =>

                    $registro->unidade,





                'mes' =>

                    $mes . '/' . $ano,





                'dentista' =>

                    $registro->dentista,





                'horas_mutirao' =>

                    $registro->quantidade_horas_mutirao,





                'escovacao_supervisionada' =>

                    $registro->alunos_escovacao_supervisionada,





                'fluorterapia_gel' =>

                    $registro->alunos_fluorterapia_gel,





                'triagens' =>

                    (clone $avaliacoes)

                        ->where(
                            'realizou_triagem',
                            true
                        )

                        ->count(),





                'verniz' =>

                    (clone $avaliacoes)

                        ->where(
                            'verniz_fluor',
                            true
                        )

                        ->count(),





                'alunos_art' =>

                    (clone $avaliacoes)

                        ->where(
                            'qtd_art',
                            '>',
                            0
                        )

                        ->count(),





                'dentes_art' =>

                    (clone $avaliacoes)

                        ->sum(
                            'qtd_art'
                        ),





                'selante' =>

                    (clone $avaliacoes)

                        ->where(
                            'qtd_selante',
                            '>',
                            0
                        )

                        ->count(),





                'cariostatico' =>

                    (clone $avaliacoes)

                        ->where(
                            'qtd_cariostatico',
                            '>',
                            0
                        )

                        ->count(),



            ];



        }







        return collect($relatorio);



    }


}