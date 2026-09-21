<?php

namespace App\Http\Controllers;

use App\Models\TipoArcada;
use Illuminate\Http\Request;

class TipoArcadaController extends Controller
{
    public function index() {
        $arcadas = TipoArcada::all();
        return view('arcadastipos.index', compact('arcadas'));
    }

    public function create() {

    return view('arcadastipos.create');
    
    }

    public function edit($id)
    {
        $arcada = TipoArcada::findOrFail($id);
        // O nome 'arcada' aqui deve ser o mesmo usado no route() da view
        return view('arcadastipos.edit', compact('arcada'));
    }

    public function store(Request $request) {
        $dados = $request->validate([
            'descricao'  => 'required|max:255',
            'quantidade' => 'required|integer',
            'ativo'      => 'boolean'
        ]);

        // Trata o checkbox do 'ativo' caso venha nulo
        $dados['ativo'] = $request->has('ativo');

        TipoArcada::create($dados);
        return redirect()->route('arcadastipos.index')->with('success', 'Criado com sucesso!');
    }

    public function update(Request $request, $id) {
        $arcada = TipoArcada::findOrFail($id);
        
        $dados = $request->validate([
            'descricao'  => 'required|max:255',
            'quantidade' => 'required|integer',
        ]);

        $dados['ativo'] = $request->has('ativo');
        
        $arcada->update($dados);
        return view('arcadastipos.edit', compact('arcada'));
    }

    public function destroy($id) {
        TipoArcada::findOrFail($id)->delete();
        return redirect()->route('arcadastipos.index');
    }
}