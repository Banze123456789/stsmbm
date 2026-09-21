<?php

namespace App\Http\Controllers\Equipamento;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Equipamento\EquipamentoCategoria;


class EquipamentoCategoriaController extends Controller
{

    /**
     * Lista as categorias
     */
    public function index()
    {

        $categorias = EquipamentoCategoria::orderBy('descricao')
            ->get();


        return view(
            'equipamento.categorias.index',
            compact('categorias')
        );

    }




    /**
     * Formulário de cadastro
     */
    public function create()
    {

        return view(
            'equipamento.categorias.create'
        );

    }





    /**
     * Salvar categoria
     */
    public function store(Request $request)
    {

        $request->validate([

            'descricao' => [
                'required',
                'max:100',
                'unique:equipamento_categorias,descricao'
            ],

        ]);



        EquipamentoCategoria::create([

            'descricao'  => mb_strtoupper($request->descricao),

            'ativo'      => true,

            'created_by' => auth()->id(),

        ]);




        return redirect()

            ->route('categorias.index')

            ->with(
                'success',
                'Categoria cadastrada com sucesso.'
            );

    }







    /**
     * Formulário de edição
     */
    public function edit($id)
    {

        $categoria = EquipamentoCategoria::findOrFail($id);



        return view(
            'equipamento.categorias.edit',
            compact('categoria')
        );

    }








    /**
     * Atualizar categoria
     */
    public function update(Request $request, $id)
    {

        $categoria = EquipamentoCategoria::findOrFail($id);



        $request->validate([


            'descricao' => [
                'required',
                'max:100',
                'unique:equipamento_categorias,descricao,' . $categoria->id
            ],


            'ativo' => [
                'required',
                'boolean'
            ],


        ]);




        $categoria->update([


            'descricao' => mb_strtoupper($request->descricao),


            'ativo' => $request->ativo,


            'updated_by' => auth()->id(),


        ]);






        return redirect()

            ->route('categorias.index')

            ->with(
                'success',
                'Categoria atualizada com sucesso.'
            );

    }









    /**
     * Inativar categoria
     */
    public function destroy($id)
    {

        $categoria = EquipamentoCategoria::findOrFail($id);




        $categoria->update([


            'ativo' => false,


            'updated_by' => auth()->id(),


        ]);





        return redirect()

            ->route('categorias.index')

            ->with(
                'success',
                'Categoria desativada com sucesso.'
            );

    }


}