<?php

namespace App\Http\Controllers\Transportes;

use App\Http\Controllers\Controller;
use App\Http\Requests\Transportes\MotoristaRequest;
use App\Services\Transportes\MotoristaService;

class MotoristaController extends Controller
{
    protected MotoristaService $service;


    public function __construct(MotoristaService $service)
    {
        $this->service = $service;
    }


    /**
     * Lista os motoristas e motoboys.
     */
    public function index()
    {
        $motoristas = $this->service->listar();

        return view(
            'transportes.motoristas.index',
            compact('motoristas')
        );
    }


    /**
     * Formulário de cadastro.
     */
    public function create()
    {
        return view(
            'transportes.motoristas.create'
        );
    }


    /**
     * Salvar.
     */
    public function store(MotoristaRequest $request)
    {
        try {

            $this->service->store(
                $request->validated()
            );

            return redirect()
                ->route('transportes.motoristas.index')
                ->with(
                    'success',
                    'Motorista ou motoboy cadastrado com sucesso.'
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
    public function show(string $motorista)
    {
        $motorista = $this->service->buscar(
            (int) $motorista
        );

        return view(
            'transportes.motoristas.show',
            compact('motorista')
        );
    }


    /**
     * Formulário de edição.
     */
    public function edit(string $motorista)
    {
        $motorista = $this->service->buscar(
            (int) $motorista
        );

        return view(
            'transportes.motoristas.edit',
            compact('motorista')
        );
    }


    /**
     * Atualizar.
     */
    public function update(
        MotoristaRequest $request,
        ?string $motorista = null
    ) {
        try {

            /*
            |--------------------------------------------------------------------------
            | Recupera o ID da rota
            |--------------------------------------------------------------------------
            */

            $motorista = $motorista
                ?? $request->route('motorista');


            if (!$motorista) {

                throw new \Exception(
                    'Não foi possível identificar o motorista que será atualizado.'
                );
            }


            /*
            |--------------------------------------------------------------------------
            | Atualização
            |--------------------------------------------------------------------------
            */

            $this->service->update(
                (int) $motorista,
                $request->validated()
            );


            return redirect()
                ->route('transportes.motoristas.index')
                ->with(
                    'success',
                    'Motorista ou motoboy atualizado com sucesso.'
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
     * Excluir.
     */
    public function destroy(string $motorista)
    {
        try {

            $this->service->destroy(
                (int) $motorista
            );

            return redirect()
                ->route('transportes.motoristas.index')
                ->with(
                    'success',
                    'Motorista ou motoboy excluído com sucesso.'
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