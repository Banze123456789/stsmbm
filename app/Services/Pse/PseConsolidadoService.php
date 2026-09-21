<?php

namespace App\Services\Pse;

use App\Models\Escola;
use App\Models\Pse\PseAvaliacao;
use App\Models\Pse\PseConsolidadoEscola;


class PseConsolidadoService
{


    public function consolidado(
        $ano,
        $mes,
        $idunidade = null
    )
    {


        $query = PseAvaliacao::with('escola')

            ->whereIn(
                'tipo',
                [
                    'PSE',
                    'Mutirão'
                ]
            )

            ->whereYear(
                'data_avaliacao',
                $ano
            )

            ->whereMonth(
                'data_avaliacao',
                $mes
            )

            ->select(
                'idescola'
            )

            ->groupBy(
                'idescola'
            );


        if ($idunidade) {

            $query->where(
                'idunidade',
                $idunidade
            );

        }


        $escolas = $query->get();




        return $escolas->map(function ($item) use (
            $ano,
            $mes,
            $idunidade
        ) {


            $escola = $item->escola;


            $avaliacoes = PseAvaliacao::where(
                    'idescola',
                    $escola->id
                )

                ->whereIn(
                    'tipo',
                    [
                        'PSE',
                        'Mutirão'
                    ]
                )

                ->whereYear(
                    'data_avaliacao',
                    $ano
                )

                ->whereMonth(
                    'data_avaliacao',
                    $mes
                );


            if ($idunidade) {

                $avaliacoes->where(
                    'idunidade',
                    $idunidade
                );

            }




            $consolidado = PseConsolidadoEscola::where([
                    'idescola' => $escola->id,
                    'ano' => $ano,
                    'mes' => $mes,
                    'idunidade' => $idunidade,
                ])
                ->first();



            return [

                'idescola' => $escola->id,

                'escola' => $escola->descricao,

                'alunos_total' => $escola->alunos_total ?? 0,

                'tcle' => (clone $avaliacoes)
                    ->where(
                        'tcle',
                        true
                    )
                    ->count(),

                'triagem' => (clone $avaliacoes)
                    ->where(
                        'realizou_triagem',
                        true
                    )
                    ->count(),

                'avaliacoes' => $avaliacoes->count(),

                'consolidado' => $consolidado

            ];


        });


    }






    public function totalAlunosUBS($idunidade = null)
    {


        $query = PseAvaliacao::whereIn(
                'tipo',
                [
                    'PSE',
                    'Mutirão'
                ]
            )
            ->distinct()
            ->pluck('idescola');



        if ($idunidade) {

            $query = PseAvaliacao::where(
                    'idunidade',
                    $idunidade
                )
                ->whereIn(
                    'tipo',
                    [
                        'PSE',
                        'Mutirão'
                    ]
                )
                ->distinct()
                ->pluck('idescola');

        }



        return Escola::whereIn(
                'id',
                $query
            )
            ->sum(
                'alunos_total'
            );


    }






    public function detalheEscola(
        $idescola,
        $ano,
        $mes,
        $idunidade = null
    )
    {


        $query = PseAvaliacao::with([
                'paciente',
                'carie',
                'periodontal',
                'colaborador'
            ])

            ->where(
                'idescola',
                $idescola
            )

            ->whereIn(
                'tipo',
                [
                    'PSE',
                    'Mutirão'
                ]
            )

            ->whereYear(
                'data_avaliacao',
                $ano
            )

            ->whereMonth(
                'data_avaliacao',
                $mes
            );


        if ($idunidade) {

            $query->where(
                'idunidade',
                $idunidade
            );

        }



        $avaliacoes = $query->get();



        $escola = Escola::findOrFail(
            $idescola
        );



        $consolidado = PseConsolidadoEscola::where([
                'idescola' => $idescola,
                'ano' => $ano,
                'mes' => $mes,
                'idunidade' => $idunidade,
            ])
            ->first();




        return [

            'escola' => $escola,

            'alunos_total' => $escola->alunos_total ?? 0,

            'total_avaliacoes' => $avaliacoes->count(),

            'tcle' => $avaliacoes
                ->where(
                    'tcle',
                    true
                )
                ->count(),

            'triagem' => $avaliacoes
                ->where(
                    'realizou_triagem',
                    true
                )
                ->count(),

            'risco' => [

                'A' => $avaliacoes
                    ->filter(function($avaliacao){

                        return optional($avaliacao->carie)->risco == 'A';

                    })
                    ->count(),

                'BD' => $avaliacoes
                    ->filter(function($avaliacao){

                        return optional($avaliacao->carie)->risco == 'BD';

                    })
                    ->count(),

                'BP' => $avaliacoes
                    ->filter(function($avaliacao){

                        return optional($avaliacao->carie)->risco == 'BP';

                    })
                    ->count(),

            ],

            'avaliacoes' => $avaliacoes,

            'consolidado' => $consolidado

        ];


    }


}