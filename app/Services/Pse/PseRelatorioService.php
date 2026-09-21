<?php


namespace App\Services\Pse;


use App\Models\Pse\PseAvaliacao;
use App\Models\Pse\PseConsolidadoEscola;
use Carbon\Carbon;


class PseRelatorioService
{


    public function consolidado($ano, $mes)
    {


        $ano = (int) $ano;

        $mes = (int) $mes;



        $escolas = PseAvaliacao::with([

                'escola',

                'unidade',

                'carie',

                'periodontal'

            ])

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
                'idunidade',
                'idescola'
            )

            ->groupBy(
                'idunidade',
                'idescola'
            )

            ->get();






        return $escolas->map(function ($item) use ($ano, $mes) {


            $avaliacoes = PseAvaliacao::with([

                    'carie',

                    'periodontal'

                ])

                ->where(
                    'idunidade',
                    $item->idunidade
                )

                ->where(
                    'idescola',
                    $item->idescola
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





            $consolidado = PseConsolidadoEscola::where([

                    'idunidade' => $item->idunidade,

                    'idescola' => $item->idescola,

                    'ano' => $ano,

                    'mes' => $mes

                ])

                ->first();


 
            return [ 

                   /*
                |--------------------------------------------------------------------------
                | IDENTIFICAÇÃO
                |--------------------------------------------------------------------------
                */ 

 
                'mes' => $mes,


                'mes_extenso' => Carbon::create(
                        $ano,
                        $mes,
                        1
                    )
                    ->locale('pt_BR')
                    ->monthName,



                'unidade' =>

                    $item->unidade->unidade ?? '',



                'cnes' =>

                    $item->unidade->cnes ?? '',



                'escola' =>

                    $item->escola->descricao ?? '',



                'tipo_escola' =>

                    $item->escola->tipo ?? '',



                'inep' =>

                    $item->escola->inep ?? '',



                'alunos_total' =>

                    $item->escola->alunos_total ?? 0,







                /*
                |--------------------------------------------------------------------------
                | eSB
                |--------------------------------------------------------------------------
                */


                'cd_sem_auxiliar' =>

                    $consolidado->cd_sem_auxiliar ?? 0,



                'cd_asb' =>

                    $consolidado->cd_asb ?? 0,



                'cd_asb_tsb' =>

                    $consolidado->cd_asb_tsb ?? 0,







                /*
                |--------------------------------------------------------------------------
                | TRIAGEM
                |--------------------------------------------------------------------------
                */


                'tcle' =>

                    (clone $avaliacoes)

                    ->where(
                        'tcle',
                        true
                    )

                    ->count(),



                'triagem' =>

                    (clone $avaliacoes)

                    ->where(
                        'realizou_triagem',
                        true
                    )

                    ->count(),







                /*
                |--------------------------------------------------------------------------
                | AÇÕES EDUCATIVAS
                |--------------------------------------------------------------------------
                */


                'grupo_pais' =>

                    $consolidado->grupo_pais ?? 0,



                'grupo_professores' =>

                    $consolidado->grupo_professores_funcionarios ?? 0,



                'grupo_alunos' =>

                    $consolidado->grupo_alunos ?? 0,







                /*
                |--------------------------------------------------------------------------
                | PROCEDIMENTOS
                |--------------------------------------------------------------------------
                */


                'escovacao_supervisionada' =>

                    $consolidado->escovacao_supervisionada ?? 0,



                'verniz_fluor' =>

                    (clone $avaliacoes)

                    ->where(
                        'verniz_fluor',
                        true
                    )

                    ->count(),



                'fluor_gel' =>

                    $consolidado->aplicacao_fluor_gel ?? 0,







                /*
                |--------------------------------------------------------------------------
                | ART / MIO
                |--------------------------------------------------------------------------
                */


                'art_alunos' =>

                    (clone $avaliacoes)

                    ->where(
                        'qtd_art',
                        '>',
                        0
                    )

                    ->count(),



                'art_dentes' =>

                    (clone $avaliacoes)

                    ->sum('qtd_art'),



                'cariostatico_dentes' =>

                    (clone $avaliacoes)

                    ->sum('qtd_cariostatico'),



                'selante_dentes' =>

                    (clone $avaliacoes)

                    ->sum('qtd_selante'),







                /*
                |--------------------------------------------------------------------------
                | ENCAMINHAMENTO UBS
                |--------------------------------------------------------------------------
                */


                'encaminhados_ubs' =>

                    (clone $avaliacoes)

                    ->where(
                        'encaminhado_ubs',
                        true
                    )

                    ->count(),
                                            /*
                |--------------------------------------------------------------------------
                | CÁRIE
                |--------------------------------------------------------------------------
                */


                'carie_a' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where('a', '>', 0);

                    })

                    ->count(),



                'carie_b' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('bd', '>', 0)
                                ->orWhere('bp', '>', 0);

                        });

                    })

                    ->count(),



                'carie_c' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('cd', '>', 0)
                                ->orWhere('cp', '>', 0);

                        });

                    })

                    ->count(),



                'carie_d' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('dd', '>', 0)
                                ->orWhere('dp', '>', 0);

                        });

                    })

                    ->count(),



                'carie_e' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('ed', '>', 0)
                                ->orWhere('ep', '>', 0);

                        });

                    })

                    ->count(),



                'carie_f' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('fd', '>', 0)
                                ->orWhere('fp', '>', 0);

                        });

                    })

                    ->count(),



                'carie_g' =>

                    (clone $avaliacoes)

                    ->whereHas('carie', function ($q) {

                        $q->where(function ($sub) {

                            $sub->where('gd', '>', 0)
                                ->orWhere('gp', '>', 0);

                        });

                    })

                    ->count(),



                'carie_total' =>

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where('a','>',0);
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('bd','>',0)
                                  ->orWhere('bp','>',0);
                            });
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('cd','>',0)
                                  ->orWhere('cp','>',0);
                            });
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('dd','>',0)
                                  ->orWhere('dp','>',0);
                            });
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('ed','>',0)
                                  ->orWhere('ep','>',0);
                            });
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('fd','>',0)
                                  ->orWhere('fp','>',0);
                            });
                        })->count()
                    )

                    +

                    (
                        (clone $avaliacoes)->whereHas('carie', function($q){
                            $q->where(function($x){
                                $x->where('gd','>',0)
                                  ->orWhere('gp','>',0);
                            });
                        })->count()
                    ),






                /*
                |--------------------------------------------------------------------------
                | SANGRAMENTO
                |--------------------------------------------------------------------------
                */


                'sangramento_sim' =>

                    (clone $avaliacoes)

                    ->where('sangramento', true)

                    ->count(),



                'sangramento_nao' =>

                    (clone $avaliacoes)

                    ->where('sangramento', false)

                    ->count(),



                'sangramento_total' =>

                    (
                        (clone $avaliacoes)
                        ->where('sangramento', true)
                        ->count()
                    )

                    +

                    (
                        (clone $avaliacoes)
                        ->where('sangramento', false)
                        ->count()
                    ),






                /*
                |--------------------------------------------------------------------------
                | DESDENTADO TOTAL
                |--------------------------------------------------------------------------
                */


                'desdentado_nao' =>

                    (clone $avaliacoes)

                    ->where(
                        'todos_permanentes_perdidos',
                        false
                    )

                    ->count(),



                'desdentado_sim' =>

                    (clone $avaliacoes)

                    ->where(
                        'todos_permanentes_perdidos',
                        true
                    )

                    ->count(),



                'desdentado_total' =>

                    (
                        (clone $avaliacoes)
                        ->where('todos_permanentes_perdidos', false)
                        ->count()
                    )

                    +

                    (
                        (clone $avaliacoes)
                        ->where('todos_permanentes_perdidos', true)
                        ->count()
                    ),






                /*
                |--------------------------------------------------------------------------
                | PERIODONTAL
                |--------------------------------------------------------------------------
                */


                'perio_0' =>

                    (clone $avaliacoes)
                    ->whereHas('periodontal', function($q){
                        $q->where(function($x){
                            $x->where('dp16','0')
                              ->orWhere('dp11','0')
                              ->orWhere('dp24','0')
                              ->orWhere('dp44','0')
                              ->orWhere('dp31','0')
                              ->orWhere('dp36','0');
                        });
                    })
                    ->count(),



                'perio_x' =>

                    (clone $avaliacoes)
                    ->whereHas('periodontal', function($q){
                        $q->where(function($x){
                            $x->where('dp16','X')
                              ->orWhere('dp11','X')
                              ->orWhere('dp24','X')
                              ->orWhere('dp44','X')
                              ->orWhere('dp31','X')
                              ->orWhere('dp36','X');
                        });
                    })
                    ->count(),



                'perio_1' =>

                    (clone $avaliacoes)
                    ->whereHas('periodontal', function($q){
                        $q->where(function($x){
                            $x->where('dp16','1')
                              ->orWhere('dp11','1')
                              ->orWhere('dp24','1')
                              ->orWhere('dp44','1')
                              ->orWhere('dp31','1')
                              ->orWhere('dp36','1');
                        });
                    })
                    ->count(),



                'perio_2' =>

                    (clone $avaliacoes)
                    ->whereHas('periodontal', function($q){
                        $q->where(function($x){
                            $x->where('dp16','2')
                              ->orWhere('dp11','2')
                              ->orWhere('dp24','2')
                              ->orWhere('dp44','2')
                              ->orWhere('dp31','2')
                              ->orWhere('dp36','2');
                        });
                    })
                    ->count(),



                'perio_b' =>

                    (clone $avaliacoes)
                    ->whereHas('periodontal', function($q){
                        $q->where(function($x){
                            $x->where('dp16','B')
                              ->orWhere('dp11','B')
                              ->orWhere('dp24','B')
                              ->orWhere('dp44','B')
                              ->orWhere('dp31','B')
                              ->orWhere('dp36','B');
                        });
                    })
                    ->count(),
                     'perio_6' =>

                    (clone $avaliacoes)

                    ->whereHas('periodontal', function($q){

                        $q->where(function($x){

                            $x->where('dp16','6')
                              ->orWhere('dp11','6')
                              ->orWhere('dp24','6')
                              ->orWhere('dp44','6')
                              ->orWhere('dp31','6')
                              ->orWhere('dp36','6');

                        });

                    })

                    ->count(),




                'perio_8' =>

                    (clone $avaliacoes)

                    ->whereHas('periodontal', function($q){

                        $q->where(function($x){

                            $x->where('dp16','8')
                              ->orWhere('dp11','8')
                              ->orWhere('dp24','8')
                              ->orWhere('dp44','8')
                              ->orWhere('dp31','8')
                              ->orWhere('dp36','8');

                        });

                    })

                    ->count(),




                'p_perio' =>

                    (clone $avaliacoes)

                    ->whereHas('periodontal', function($q){

                        $q->where(
                            'p_perio',
                            '>',
                            0
                        );

                    })

                    ->count(),






                /*
                |--------------------------------------------------------------------------
                | CONDIÇÃO OCLUSAL
                |--------------------------------------------------------------------------
                */


                'oclusal_inf_n' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'N'
                    )

                    ->where(
                        'idade_avaliacao',
                        '<',
                        12
                    )

                    ->count(),



                'oclusal_inf_l' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'L'
                    )

                    ->where(
                        'idade_avaliacao',
                        '<',
                        12
                    )

                    ->count(),



                'oclusal_inf_m' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'M'
                    )

                    ->where(
                        'idade_avaliacao',
                        '<',
                        12
                    )

                    ->count(),



                'oclusal_inf_s' => 0,



                'oclusal_inf_total' =>

                    (
                        (clone $avaliacoes)
                        ->where('idade_avaliacao','<',12)
                        ->whereIn(
                            'condicao_oclusal',
                            [
                                'N',
                                'L',
                                'M',
                                'S'
                            ]
                        )
                        ->count()
                    ),






                'oclusal_sup_n' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'N'
                    )

                    ->where(
                        'idade_avaliacao',
                        '>=',
                        12
                    )

                    ->count(),



                'oclusal_sup_l' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'L'
                    )

                    ->where(
                        'idade_avaliacao',
                        '>=',
                        12
                    )

                    ->count(),



                'oclusal_sup_m' =>

                    (clone $avaliacoes)

                    ->where(
                        'condicao_oclusal',
                        'M'
                    )

                    ->where(
                        'idade_avaliacao',
                        '>=',
                        12
                    )

                    ->count(),



                'oclusal_sup_s' => 0,



                'oclusal_sup_total' =>

                    (
                        (clone $avaliacoes)
                        ->where('idade_avaliacao','>=',12)
                        ->whereIn(
                            'condicao_oclusal',
                            [
                                'N',
                                'L',
                                'M',
                                'S'
                            ]
                        )
                        ->count()
                    ),






                /*
                |--------------------------------------------------------------------------
                | TECIDO MOLE
                |--------------------------------------------------------------------------
                */


                'tecido_mole_0' =>

                    (clone $avaliacoes)

                    ->where(
                        'tecido_mole',
                        0
                    )

                    ->count(),



                'tecido_mole_1' =>

                    (clone $avaliacoes)

                    ->where(
                        'tecido_mole',
                        1
                    )

                    ->count(),



                'tecido_mole_2' =>

                    (clone $avaliacoes)

                    ->where(
                        'tecido_mole',
                        2
                    )

                    ->count(),



                'tecido_mole_total' =>

                    (
                        (clone $avaliacoes)
                        ->whereIn(
                            'tecido_mole',
                            [
                                0,
                                1,
                                2
                            ]
                        )
                        ->count()
                    ),



            ];


        });



    }


}               