<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use App\Models\Unidade;
use Illuminate\Http\Request;

class RelatorioConsumoController extends Controller
{
    public function index(Request $request)
    {

        $mes = $request->mes ?? date('m');

        $ano = $request->ano ?? date('Y');

        $idunidade = $request->idunidade;

        $dataInicio = $request->data_inicio;

        $dataFim = $request->data_fim;

        /*
        |--------------------------------------------------------------------------
        | Anos disponíveis conforme movimentações existentes
        |--------------------------------------------------------------------------
        */

        $anos = AlmoxarifadoMovimentacao::selectRaw(
            'EXTRACT(YEAR FROM created_at) as ano'
        )

            ->where(
                'tipo',
                'SAIDA'
            )

            ->groupByRaw(
                'EXTRACT(YEAR FROM created_at)'
            )

            ->orderByDesc('ano')

            ->pluck('ano');

        $unidades = Unidade::orderBy('unidade')
            ->get();

        $movimentacoes = AlmoxarifadoMovimentacao::with([

            'lote.material.tipo',

            'unidade',

        ])

            ->where(
                'tipo',
                'SAIDA'
            );

        /*
        |--------------------------------------------------------------------------
        | Prioridade: Data Inicial e Data Final
        |--------------------------------------------------------------------------
        */

        if ($dataInicio && $dataFim) {

            $movimentacoes->whereBetween(

                'created_at',

                [

                    $dataInicio.' 00:00:00',

                    $dataFim.' 23:59:59',

                ]

            );

        } else {

            $movimentacoes

                ->whereMonth(

                    'created_at',

                    $mes

                )

                ->whereYear(

                    'created_at',

                    $ano

                );

        }

        if ($idunidade) {

            $movimentacoes->where(

                'idunidade',

                $idunidade

            );

        }

        $movimentacoes = $movimentacoes

            ->orderBy(
                'created_at'
            )

            ->get();

        $totalQuantidade = $movimentacoes->sum(

            'quantidade'

        );

        $totalItens = $movimentacoes->count();

        return view(

            'almoxarifado.relatorios.consumo',

            compact(

                'movimentacoes',

                'mes',

                'ano',

                'anos',

                'unidades',

                'idunidade',

                'totalQuantidade',

                'totalItens'

            )

        );

    }

    public function imprimir(Request $request)
    {

        $mes = $request->mes ?? date('m');

        $ano = $request->ano ?? date('Y');

        $idunidade = $request->idunidade;

        $dataInicio = $request->data_inicio;

        $dataFim = $request->data_fim;

        $movimentacoes = AlmoxarifadoMovimentacao::with([

            'lote.material.tipo',

            'unidade',

        ])

            ->where(

                'tipo',

                'SAIDA'

            );

        if ($dataInicio && $dataFim) {

            $movimentacoes->whereBetween(

                'created_at',

                [

                    $dataInicio.' 00:00:00',

                    $dataFim.' 23:59:59',

                ]

            );

        } else {

            $movimentacoes

                ->whereMonth(

                    'created_at',

                    $mes

                )

                ->whereYear(

                    'created_at',

                    $ano

                );

        }

        if ($idunidade) {

            $movimentacoes->where(

                'idunidade',

                $idunidade

            );

        }

        $movimentacoes = $movimentacoes

            ->orderBy(

                'created_at'

            )

            ->get();

        return view(

            'almoxarifado.relatorios.consumo_impressao',

            compact(

                'movimentacoes',

                'mes',

                'ano',

                'dataInicio',

                'dataFim'

            )

        );

    }
}
