<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoFornecedor;
use App\Services\Almoxarifado\FornecedorService;
use Illuminate\Http\Request;

class AlmoxarifadoFornecedorController extends Controller
{
    protected $service;

    public function __construct(FornecedorService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $fornecedores = AlmoxarifadoFornecedor::pesquisar($pesquisa)
            ->orderBy('razao_social')
            ->get();

        return view(
            'almoxarifado.fornecedores.index',
            compact('fornecedores', 'pesquisa')
        );
    }

    public function create()
    {
        return view('almoxarifado.fornecedores.create');
    }

    public function store(Request $request)
    {
        $request->validate([

            'razao_social' => 'required|max:255',

            'nome_fantasia' => 'nullable|max:255',

            'cnpj' => 'nullable|max:18',

            'contato' => 'nullable|max:150',

            'telefone' => 'nullable|max:30',

            'email' => 'nullable|email|max:255',

            'observacao' => 'nullable|max:1000',

        ]);

        $dados = $request->all();

        $dados['ativo'] = $request->has('ativo');

        $this->service->salvar($dados);

        return redirect()
            ->route('almoxarifado.fornecedores.index')
            ->with('success', 'Fornecedor cadastrado com sucesso.');
    }

    public function edit($id)
    {
        $fornecedor = AlmoxarifadoFornecedor::findOrFail($id);

        return view(
            'almoxarifado.fornecedores.edit',
            compact('fornecedor')
        );
    }

    public function update(Request $request, $id)
    {
        $request->validate([

            'razao_social' => 'required|max:255',

            'nome_fantasia' => 'nullable|max:255',

            'cnpj' => 'nullable|max:18',

            'contato' => 'nullable|max:150',

            'telefone' => 'nullable|max:30',

            'email' => 'nullable|email|max:255',

            'observacao' => 'nullable|max:1000',

        ]);

        $fornecedor = AlmoxarifadoFornecedor::findOrFail($id);

        $dados = $request->all();

        $dados['ativo'] = $request->has('ativo');

        $this->service->atualizar($fornecedor, $dados);

        return redirect()
            ->route('almoxarifado.fornecedores.index')
            ->with('success', 'Fornecedor atualizado com sucesso.');
    }

    public function destroy($id)
    {
        $fornecedor = AlmoxarifadoFornecedor::findOrFail($id);

        $this->service->excluir($fornecedor);

        return redirect()
            ->route('almoxarifado.fornecedores.index')
            ->with('success', 'Fornecedor removido com sucesso.');
    }
}
