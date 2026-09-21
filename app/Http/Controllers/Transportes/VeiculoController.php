<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transportes\VeiculoRequest;
use App\Services\Transportes\VeiculoService;

class VeiculoController extends Controller
{
    protected VeiculoService $service;

    public function __construct(VeiculoService $service)
    {
        $this->service = $service;
    }

    /**
     * Lista os veículos.
     */
    public function index()
    {
        $veiculos = $this->service->listar();

        return view(
            'transportes.veiculos.index',
            compact('veiculos')
        );
    }

    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        return view('transportes.veiculos.create');
    }

    /**
     * Salvar.
     */
    public function store(VeiculoRequest $request)
    {
        try {

            $this->service->store(
                $request->validated()
            );

            return redirect()
                ->route('transportes.veiculos.index')
                ->with(
                    'success',
                    'Veículo cadastrado com sucesso.'
                );

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Visualizar.
     */
    public function show(string $id)
    {
        $veiculo = $this->service->buscar($id);

        return view(
            'transportes.veiculos.show',
            compact('veiculo')
        );
    }

    /**
     * Formulário de edição.
     */
    public function edit(string $id)
    {
        $veiculo = $this->service->buscar($id);

        return view(
            'transportes.veiculos.edit',
            compact('veiculo')
        );
    }

    /**
     * Atualizar.
     */
    public function update(
        VeiculoRequest $request,
        string $id
    ) {
        try {

            $this->service->update(
                $id,
                $request->validated()
            );

            return redirect()
                ->route('transportes.veiculos.index')
                ->with(
                    'success',
                    'Veículo atualizado com sucesso.'
                );

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Ativar / Desativar veículo.
     *
     * O registro nunca é excluído.
     * Apenas o campo ativo é alterado.
     */
    public function toggleStatus(string $id)
    {

  //  dd('CHEGOU', $id);
        try {

            $veiculo = $this->service->alternarStatus($id);

            $mensagem = $veiculo->ativo
                ? 'Veículo ativado com sucesso.'
                : 'Veículo desativado com sucesso.';

            return redirect()
                ->route('transportes.veiculos.index')
                ->with(
                    'success',
                    $mensagem
                );

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }

    /**
     * Exclusão.
     *
     * Mantido no Controller por compatibilidade com
     * as rotas existentes, porém o Service impede
     * exclusão quando houver histórico.
     */
    public function destroy(string $id)
    {
        try {

            $this->service->destroy($id);

            return redirect()
                ->route('transportes.veiculos.index')
                ->with(
                    'success',
                    'Veículo excluído com sucesso.'
                );

        } catch (\Exception $e) {

            return redirect()
                ->back()
                ->with(
                    'error',
                    $e->getMessage()
                );
        }
    }
}