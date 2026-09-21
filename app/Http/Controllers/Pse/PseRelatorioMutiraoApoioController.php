<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Models\Unidade;
use App\Models\Pse\PseMutiraoApoio;
use App\Services\Pse\PseRelatorioMutiraoApoioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class PseRelatorioMutiraoApoioController extends Controller
{


    protected PseRelatorioMutiraoApoioService $service;



    public function __construct(
        PseRelatorioMutiraoApoioService $service
    )
    {
        $this->service = $service;
    }








    private function unidadeFiltro(Request $request)
    {


        if (Auth::user()->can('pse-unidades')) {


            return Auth::user()->idunidade;


        }




        if (Auth::user()->can('pse-gestao')) {


            return $request->get('idunidade');


        }




        abort(403);


    }








    private function ehGestao()
    {


        return Auth::user()->can('pse-gestao');


    }









    private function periodos($idunidade = null)
    {


        $query = PseMutiraoApoio::select(

                'ano',
                'mes'

            )

            ->distinct();






        if ($idunidade) {


            $query->where(

                'idunidade',

                $idunidade

            );


        }





        return $query

            ->orderByDesc('ano')

            ->orderByDesc('mes')

            ->get();


    }









    public function index(Request $request)
    {


        $gestao = $this->ehGestao();



        $idunidade = $this->unidadeFiltro($request);







        $unidades = collect();




        if ($gestao) {



            $unidades = Unidade::where(

                    'os',

                    'cejam'

                )

                ->orderBy(

                    'unidade'

                )

                ->get();


        }







        $periodos = $this->periodos(

            $idunidade

        );







        $ano = $request->get(

            'ano',

            optional($periodos->first())->ano

        );






        $mes = $request->get(

            'mes',

            optional($periodos->first())->mes

        );







        $dados = $this->service->consolidado(

            $ano,

            $mes,

            $idunidade

        );








        return view(

            'pse.relatorios.mutirao_apoio',

            compact(

                'dados',

                'ano',

                'mes',

                'gestao',

                'unidades',

                'periodos'

            )

        );


    }









    /*
    |--------------------------------------------------------------------------
    | EXPORTAR EXCEL
    |--------------------------------------------------------------------------
    */



    public function exportar(Request $request)
    {


        $ano = $request->get('ano');



        $mes = $request->get('mes');



        $idunidade = $this->unidadeFiltro($request);







        $dados = $this->service->consolidado(

            $ano,

            $mes,

            $idunidade

        );







        $nomeArquivo =

            'Relatorio_Mutirao_Apoio_'.$mes.'_'.$ano.'.xls';







        $html = '<table border="1">';



        $html .= '<tr>';




        $cabecalhos = [


            'UNIDADE',

            'MÊS',

            'DENTISTA',

            'HORAS EM MUTIRÃO',

            'ESCOVAÇÃO SUPERVISIONADA',

            'FLUORTERAPIA GEL',

            'TRIAGENS DIA B',

            'VERNIZ FLUORETADO',

            'ALUNOS ART',

            'DENTES ART',

            'SELANTE',

            'CARIOSTÁTICO',


        ];






        foreach ($cabecalhos as $titulo) {


            $html .= '<th>'.$titulo.'</th>';


        }





        $html .= '</tr>';







        foreach ($dados as $item) {


            $html .= '<tr>';



            foreach ([

                'unidade',
                'mes',
                'dentista',
                'horas_mutirao',
                'escovacao_supervisionada',
                'fluorterapia_gel',
                'triagens',
                'verniz',
                'alunos_art',
                'dentes_art',
                'selante',
                'cariostatico'

            ] as $campo) {


                $html .= '<td>'.$item[$campo].'</td>';


            }





            $html .= '</tr>';


        }







        $html .= '</table>';







        return response($html)

            ->header(

                'Content-Type',

                'application/vnd.ms-excel'

            )

            ->header(

                'Content-Disposition',

                'attachment; filename="'.$nomeArquivo.'"'

            );


    }



}