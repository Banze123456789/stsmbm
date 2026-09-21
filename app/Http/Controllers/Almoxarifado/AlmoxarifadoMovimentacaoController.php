<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use Illuminate\Http\Request;

class AlmoxarifadoMovimentacaoController extends Controller
{
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $movimentacoes = AlmoxarifadoMovimentacao::with([

            'lote.material',

            'usuario',

            'unidade',

        ])
            ->when($pesquisa, function ($query) use ($pesquisa) {

                $query->whereHas(
                    'lote.material',
                    function ($q) use ($pesquisa) {

                        $q->where(
                            'nome',
                            'ILIKE',
                            "%{$pesquisa}%"
                        )
                            ->orWhere(
                                'codigo',
                                'ILIKE',
                                "%{$pesquisa}%"
                            );

                    }
                );

            })
            ->orderByDesc('id')
            ->get();

        return view(
            'almoxarifado.movimentacoes.index',
            compact(
                'movimentacoes',
                'pesquisa'
            )
        );
    }
}
