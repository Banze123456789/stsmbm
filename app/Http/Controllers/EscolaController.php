<?php

namespace App\Http\Controllers;

use App\Models\Escola;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EscolaController extends Controller
{
    /**
     * Lista todas as escolas
     */
    public function index()
    {
        $escolas = Escola::orderBy('descricao')->get();

        return view('escolas.index', compact('escolas'));
    }

    /**
     * Formulário de criação
     */
    public function create()
    {
        return view('escolas.create');
    }

    /**
     * Salvar nova escola
     */
    public function store(Request $request)
    {
        $request->validate([
            'descricao' => 'required|string|max:255',
            'ativo'     => 'required|boolean',
            'inep'      => 'nullable|string|max:20|unique:escolas,inep',
            'tipo'      => 'nullable|string|max:50',
        ], [
            'descricao.required' => 'Informe o nome da escola.',
            'inep.unique'        => 'Já existe uma escola cadastrada com este código INEP.',
        ]);

        Escola::create($request->all());

        return redirect()
            ->route('escolas.index')
            ->with('success', 'Escola cadastrada com sucesso!');
    }

    /**
     * Formulário de edição
     */
    public function edit($id)
    {
        $escola = Escola::findOrFail($id);

        return view('escolas.edit', compact('escola'));
    }

    /**
     * Atualizar escola
     */
    public function update(Request $request, $id)
    {
        $escola = Escola::findOrFail($id);

        $request->validate([
            'descricao' => 'required|string|max:255',
            'ativo'     => 'required|boolean',
            'inep'      => [
                'nullable',
                'string',
                'max:20',
                Rule::unique('escolas', 'inep')->ignore($escola->id),
            ],
            'tipo'      => 'nullable|string|max:50',
        ], [
            'descricao.required' => 'Informe o nome da escola.',
            'inep.unique'        => 'Já existe uma escola cadastrada com este código INEP.',
        ]);

        $escola->update($request->all());

        return redirect()
            ->route('escolas.index')
            ->with('success', 'Escola atualizada com sucesso!');
    }

    /**
     * Inativar escola
     */
    public function destroy($id)
    {
        $escola = Escola::findOrFail($id);

        $escola->update([
            'ativo' => false
        ]);

        return redirect()
            ->route('escolas.index')
            ->with('success', 'Escola inativada com sucesso!');
    }
    public function consolidadoPse()
{
    return $this->hasMany(
        \App\Models\Pse\PseConsolidadoEscola::class,
        'idescola'
    );
}
}