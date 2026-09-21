<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Models\Pse\PseMutiraoApoio;
use App\Models\Colaboradores;
use App\Services\Pse\PseMutiraoApoioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PseMutiraoApoioController extends Controller
{


    protected PseMutiraoApoioService $service;



    public function __construct(
        PseMutiraoApoioService $service
    )
    {
        $this->service = $service;
    }







    public function index(Request $request)
    {


        $ano = $request->get(
            'ano',
            date('Y')
        );


        $mes = $request->get(
            'mes',
            date('m')
        );





        $dados = $this->service->dados(
            $ano,
            $mes
        );







        $dentistas = Colaboradores::select(

                'id_colab',

                'nome',

                'nr_conselho'

            )

            ->where(
                'ativo',
                true
            )

            ->where(
                'codigo',
                'like',
                '2232%'
            )

            ->where(
                'id_unidade_exercicio',
                Auth::user()->idunidade
            )

            ->orderBy(
                'nome'
            )

            ->get();








        return view(

            'pse.mutirao_apoio.index',

            compact(

                'dados',

                'ano',

                'mes',

                'dentistas'

            )

        );


    }












    public function salvar(Request $request)
    {


        $request->validate([

            'ano' => 'required',

            'mes' => 'required',

            'idcolaborador' => 'required',

        ]);







        $dentista = Colaboradores::findOrFail(

            $request->idcolaborador

        );








        PseMutiraoApoio::updateOrCreate(


            [

                'ano' => $request->ano,

                'mes' => $request->mes,

                'idunidade' => Auth::user()->idunidade,

                'idcolaborador' => $dentista->id_colab,

            ],


            [

                'dentista' => $dentista->nome,


                'quantidade_horas_mutirao' =>

                    $request->quantidade_horas_mutirao,



                'alunos_escovacao_supervisionada' =>

                    $request->alunos_escovacao_supervisionada,



                'alunos_fluorterapia_gel' =>

                    $request->alunos_fluorterapia_gel,



                'usuario_id' => Auth::id(),

            ]


        );








        return redirect()

            ->route(

                'pse.mutirao_apoio.index',

                [

                    'ano' => $request->ano,

                    'mes' => $request->mes

                ]

            )

            ->with(

                'success',

                'Registro Mutirão Apoio salvo com sucesso!'

            );


    }












    /*
    |--------------------------------------------------------------------------
    | CARREGAR REGISTRO PARA EDITAR NA MESMA TELA
    |--------------------------------------------------------------------------
    */


    public function editar($id)
    {


        $registro = PseMutiraoApoio::findOrFail(

            $id

        );





        return response()->json([


            'id' => $registro->id,


            'idcolaborador' =>

                $registro->idcolaborador,



            'quantidade_horas_mutirao' =>

                $registro->quantidade_horas_mutirao,



            'alunos_escovacao_supervisionada' =>

                $registro->alunos_escovacao_supervisionada,



            'alunos_fluorterapia_gel' =>

                $registro->alunos_fluorterapia_gel,


        ]);


    }












    /*
    |--------------------------------------------------------------------------
    | ATUALIZAR REGISTRO EXISTENTE
    |--------------------------------------------------------------------------
    */


    public function atualizar(Request $request, $id)
    {


        $request->validate([


            'quantidade_horas_mutirao' =>

                'nullable|integer',



            'alunos_escovacao_supervisionada' =>

                'nullable|integer',



            'alunos_fluorterapia_gel' =>

                'nullable|integer',


        ]);







        $registro = PseMutiraoApoio::findOrFail(

            $id

        );








        $registro->update([



            'quantidade_horas_mutirao' =>

                $request->quantidade_horas_mutirao,



            'alunos_escovacao_supervisionada' =>

                $request->alunos_escovacao_supervisionada,



            'alunos_fluorterapia_gel' =>

                $request->alunos_fluorterapia_gel,



            'usuario_id' => Auth::id(),


        ]);








        return redirect()

            ->route(

                'pse.mutirao_apoio.index',

                [

                    'ano' => $registro->ano,

                    'mes' => $registro->mes

                ]

            )

            ->with(

                'success',

                'Registro atualizado com sucesso!'

            );


    }



}