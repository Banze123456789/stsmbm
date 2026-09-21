<?php

namespace App\Http\Controllers;

use App\Models\ProteseTipo;
use Illuminate\Http\Request;

class ProteseTipoController extends Controller
{
    // Listagem
    public function index()
    {
        $tipos = ProteseTipo::all();
        return view('protesestipos.index', compact('tipos'));
    }

    // Abre o formulário de criação (O método que causou o erro)
    public function create()
    {
        return view('protesestipos.form');
    }

    // Salva no banco
    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'required|max:255',
            'codigo'    => 'required'
        ]);

        ProteseTipo::create([
            'descricao' => $request->descricao,
            'codigo'    => $request->codigo,
            'ativo'     => $request->has('ativo') ? 1 : 0
        ]);

        return redirect()->route('protesestipos.index')->with('success', 'Criado com sucesso!');
    }

    // Abre o formulário de edição
    public function edit($id)
    {
        $tipo = ProteseTipo::findOrFail($id);
        return view('protesestipos.form', compact('tipo'));
    }

    // Atualiza no banco
    public function update(Request $request, $id)
    {
        $tipo = ProteseTipo::findOrFail($id);
        
        $tipo->update([
            'descricao' => $request->descricao,
            'codigo'    => $request->codigo,
            'ativo'     => $request->has('ativo') ? 1 : 0
        ]);

        return redirect()->route('protesestipos.index')->with('success', 'Atualizado com sucesso!');
    }

    // Remove do banco
    public function destroy($id)
    {
        ProteseTipo::destroy($id);
        return redirect()->route('protesestipos.index')->with('success', 'Excluído com sucesso!');
    }
}