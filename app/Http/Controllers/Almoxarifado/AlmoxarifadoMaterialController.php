<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Models\Almoxarifado\AlmoxarifadoTipo;
use App\Services\Almoxarifado\MaterialService;
use Illuminate\Http\Request;

class AlmoxarifadoMaterialController extends Controller
{
    protected $service;

    public function __construct(MaterialService $service)
    {
        $this->service = $service;
    }

    /**
     * Lista de materiais.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $materiais = $this->service->listar($pesquisa);

        return view('almoxarifado.materiais.index', compact(
            'materiais',
            'pesquisa'
        ));
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        $tipos = AlmoxarifadoTipo::ativos()
            ->orderBy('nome')
            ->get();

        return view('almoxarifado.materiais.create', compact(
            'tipos'
        ));
    }

    /**
     * Salvar.
     */
    public function store(Request $request)
    {
        $request->validate([

            'tipo_id' => 'required|exists:almoxarifado_tipos,id',

            'nome' => 'required|max:200',

            'marca' => 'nullable|max:100',

            'modelo' => 'nullable|max:100',

            'part_number' => 'nullable|max:100',

            'unidade_medida' => 'required|max:10',

            'estoque_minimo' => 'required|integer|min:0',

            'estoque_maximo' => 'nullable|integer|min:0',

            'descricao' => 'nullable|max:1000',

        ]);

        try {

            $this->service->criar($request->all());

            return redirect()
                ->route('almoxarifado.materiais.index')
                ->with('success', 'Material cadastrado com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

    /**
     * Formulário de edição.
     */
    public function edit($id)
    {
        $material = $this->service->buscar($id);

        $tipos = AlmoxarifadoTipo::ativos()
            ->orderBy('nome')
            ->get();

        return view('almoxarifado.materiais.edit', compact(
            'material',
            'tipos'
        ));
    }

    /**
     * Atualizar.
     */
    public function update(Request $request, $id)
    {
        $request->validate([

            'tipo_id' => 'required|exists:almoxarifado_tipos,id',

            'nome' => 'required|max:200',

            'marca' => 'nullable|max:100',

            'modelo' => 'nullable|max:100',

            'part_number' => 'nullable|max:100',

            'unidade_medida' => 'required|max:10',

            'estoque_minimo' => 'required|integer|min:0',

            'estoque_maximo' => 'nullable|integer|min:0',

            'descricao' => 'nullable|max:1000',

        ]);

        try {

            $this->service->atualizar($id, $request->all());

            return redirect()
                ->route('almoxarifado.materiais.index')
                ->with('success', 'Material atualizado com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

    /**
     * Excluir.
     */
    public function destroy($id)
    {
        try {

            $this->service->excluir($id);

            return redirect()
                ->route('almoxarifado.materiais.index')
                ->with('success', 'Material excluído com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());

        }
    }

    /**
     * Exibe os detalhes do material.
     */
    public function show($id)
    {
        $material = $this->service->buscar($id);

        return view('almoxarifado.materiais.show', compact(
            'material'
        ));
    }
}
