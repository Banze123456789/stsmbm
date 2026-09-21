<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Models\Transportes\Configuracao;
use Illuminate\Http\Request;

class ConfiguracaoController extends Controller
{
    public function index()
    {
        $configuracoes = Configuracao::orderBy('id')
            ->get();

        return view(
            'transportes.configuracoes.index',
            compact('configuracoes')
        );
    }


    public function update(Request $request)
    {
        $request->validate([

            'configuracoes' => 'required|array',

            'configuracoes.*.id' => 'required|exists:transportes_configuracoes,id',

            'configuracoes.*.valor' => 'required|string',

        ]);


        foreach ($request->configuracoes as $item) {

            Configuracao::where('id', $item['id'])
                ->update([
                    'valor' => $item['valor']
                ]);

        }


        return redirect()

            ->route('transportes.configuracoes.index')

            ->with(
                'success',
                'Configurações atualizadas com sucesso.'
            );
    }
}