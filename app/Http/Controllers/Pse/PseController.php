<?php

namespace App\Http\Controllers\Pse;

use App\Http\Controllers\Controller;
use App\Models\Paciente;
use App\Services\Pse\PseService;
use Illuminate\Http\Request;

class PseController extends Controller
{
    protected PseService $service;


    public function __construct(PseService $service)
    {
        $this->service = $service;
    }


    public function index(Request $request)
    {
        $avaliacoes = $this->service->listar(
            $request->all()
        );

        return view(
            'pse.index',
            compact('avaliacoes')
        );
    }


    public function create(Request $request)
    {
        $escolas = $this->service->escolas();

        $dentistas = $this->service->dentistas();

        $avaliacao = null;

        $paciente = null;


        /*
        |--------------------------------------------------------------------------
        | PACIENTE RETORNADO DO CADASTRO
        |--------------------------------------------------------------------------
        |
        | O cadastro de paciente retorna para:
        |
        | /pse/create?paciente_id=XXX
        |
        | Recuperamos o paciente aqui para que a própria View
        | receba o objeto e preencha os campos automaticamente.
        |
        */

        $pacienteId = $request->input(
            'paciente_id'
        );


        if (!empty($pacienteId)) {

            $paciente = Paciente::where(
                'idpaciente',
                $pacienteId
            )->first();

        }


        return view(
            'pse.create',
            compact(
                'avaliacao',
                'paciente',
                'escolas',
                'dentistas'
            )
        );
    }


    public function store(Request $request)
    {
        $this->service->salvar(
            $request->all()
        );


        return redirect()
            ->route('pse.index')
            ->with(
                'success',
                'Avaliação cadastrada com sucesso!'
            );
    }


    public function update(
        Request $request,
        $id
    ) {

        $this->service->atualizar(
            $id,
            $request->all()
        );


        return redirect()
            ->route('pse.index')
            ->with(
                'success',
                'Avaliação atualizada com sucesso!'
            );
    }


    public function show($id)
    {
        $avaliacao = $this->service->buscar(
            $id
        );


        return view(
            'pse.show',
            compact('avaliacao')
        );
    }


    public function edit($id)
    {
        $avaliacao = $this->service->buscar(
            $id
        );


        $escolas = $this->service->escolas();


        $dentistas = $this->service->dentistas(
            $avaliacao->idcolaborador
        );


        /*
        |--------------------------------------------------------------------------
        | PACIENTE DA AVALIAÇÃO
        |--------------------------------------------------------------------------
        */

        $paciente = null;


        if (!empty($avaliacao->idpaciente)) {

            $paciente = Paciente::where(
                'idpaciente',
                $avaliacao->idpaciente
            )->first();

        }


        return view(
            'pse.edit',
            compact(
                'avaliacao',
                'paciente',
                'escolas',
                'dentistas'
            )
        );
    }


    public function destroy($id)
    {
        $this->service->inativar(
            $id
        );


        return redirect()
            ->route('pse.index')
            ->with(
                'success',
                'Avaliação inativada com sucesso!'
            );
    }


    public function pesquisarEscolas(
        Request $request
    ) {

        $escolas =
            $this->service->pesquisarEscolas(
                $request->get('q', '')
            );


        return response()->json(

            $escolas->map(
                function ($escola) {

                    return [
                        'id' =>
                            $escola->id,

                        'text' =>
                            $escola->descricao,

                        'inep' =>
                            $escola->inep,
                    ];

                }
            )

        );
    }
}