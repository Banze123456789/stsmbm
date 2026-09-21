<?php

namespace App\Http\Controllers\Almoxarifado;

use App\Http\Controllers\Controller;
use App\Services\Almoxarifado\TipoService;
use Illuminate\Http\Request;

class AlmoxarifadoTipoController extends Controller
{
    protected $service;

    public function __construct(TipoService $service)
    {
        $this->service = $service;
    }

    /**
     * Lista os registros.
     */
    public function index(Request $request)
    {
        $pesquisa = $request->pesquisa;

        $tipos = $this->service->listar($pesquisa);

        return view('almoxarifado.tipos.index', compact(
            'tipos',
            'pesquisa'
        ));
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        return view('almoxarifado.tipos.create');
    }

    /**
     * Salvar registro.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:150|unique:almoxarifado_tipos,nome',
            'descricao' => 'nullable|max:500',
        ]);

        try {

            $this->service->criar($request->all());

            return redirect()
                ->route('almoxarifado.tipos.index')
                ->with('success', 'Tipo cadastrado com sucesso.');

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
        $tipo = $this->service->buscar($id);

        return view('almoxarifado.tipos.edit', compact('tipo'));
    }

    /**
     * Atualizar registro.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nome' => 'required|max:150|unique:almoxarifado_tipos,nome,'.$id,
            'descricao' => 'nullable|max:500',
        ]);

        try {

            $this->service->atualizar($id, $request->all());

            return redirect()
                ->route('almoxarifado.tipos.index')
                ->with('success', 'Tipo atualizado com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with('error', $e->getMessage());

        }
    }

    /**
     * Excluir registro.
     */
    public function destroy($id)
    {
        try {

            $this->service->excluir($id);

            return redirect()
                ->route('almoxarifado.tipos.index')
                ->with('success', 'Tipo excluído com sucesso.');

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with('error', $e->getMessage());

        }
    }
}
