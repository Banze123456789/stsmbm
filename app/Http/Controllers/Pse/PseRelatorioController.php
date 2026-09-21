<?php

namespace App\Http\Controllers\Pse;


use App\Http\Controllers\Controller;
use App\Models\Unidade;
use App\Models\Pse\PseAvaliacao;
use App\Services\Pse\PseRelatorioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;



class PseRelatorioController extends Controller
{


    protected PseRelatorioService $service;



    public function __construct(
        PseRelatorioService $service
    )
    {

        $this->service = $service;

    }







    private function ehGestao()
    {

        return Auth::user()->can('pse-gestao');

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









    private function periodos($idunidade = null)
    {


        $query = PseAvaliacao::selectRaw(
                '
                EXTRACT(YEAR FROM data_avaliacao) as ano,
                EXTRACT(MONTH FROM data_avaliacao) as mes
                '
            )

            ->whereIn(
                'tipo',
                [
                    'PSE',
                    'Mutirão'
                ]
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









    /**
     * Tela do relatório
     */
    public function consolidado(Request $request)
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
            'pse.relatorios.consolidado',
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









    /**
     * Exportação Excel HTML
     */
    public function exportar(Request $request)
    {


        $ano = $request->get(
            'ano',
            date('Y')
        );



        $mes = $request->get(
            'mes',
            date('m')
        );






        $idunidade = $request->get(
            'idunidade'
        );







        $dados = $this->service->consolidado(
            $ano,
            $mes,
            $idunidade
        );







        $nomeArquivo =
            'Consolidado_PSE_Mutirao_'
            .$mes
            .'_'
            .$ano
            .'.xls';







        $html = view(
            'pse.relatorios.excel',
            compact(
                'dados',
                'ano',
                'mes'
            )
        )->render();







        return response(
            $html
        )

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