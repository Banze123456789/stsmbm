<?php

namespace App\Http\Controllers\Equipamento;

use App\Http\Controllers\Controller;
use App\Models\Equipamento\EquipamentoEmpresa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class EquipamentoEmpresaController extends Controller
{


    /**
     * Lista as empresas.
     */
    public function index()
    {

        $empresas = EquipamentoEmpresa::orderBy('razao_social')
            ->get();



        return view(
            'equipamento.empresas.index',
            compact('empresas')
        );

    }







    /**
     * Formulário de cadastro.
     */
    public function create()
    {

        return view(
            'equipamento.empresas.create'
        );

    }







    /**
     * Salva uma empresa.
     */
    public function store(Request $request)
    {


        $request->validate([


            'razao_social' => [
                'required',
                'max:255'
            ],


            'nome_fantasia' => [
                'nullable',
                'max:255'
            ],


            'cnpj' => [
                'nullable',
                'max:18'
            ],


            'contato' => [
                'nullable',
                'max:255'
            ],


            'telefone' => [
                'nullable',
                'max:30'
            ],


            'email' => [
                'nullable',
                'email',
                'max:255'
            ],


            'observacao' => [
                'nullable'
            ],


        ]);






        EquipamentoEmpresa::create([


            'razao_social' => 
                mb_strtoupper($request->razao_social),



            'nome_fantasia' => 
                mb_strtoupper($request->nome_fantasia),



            'cnpj' => 
                $request->cnpj,



            'contato' => 
                mb_strtoupper($request->contato),



            'telefone' => 
                $request->telefone,



            'email' => 
                strtolower($request->email),



            'observacao' => 
                $request->observacao,



            'ativo' => true,



            'created_by' => 
                Auth::id(),



        ]);






        return redirect()

            ->route('empresas.index')

            ->with(
                'success',
                'Empresa cadastrada com sucesso.'
            );

    }









    /**
     * Formulário de edição.
     */
    public function edit($id)
    {


        $empresa = EquipamentoEmpresa::findOrFail($id);





        return view(

            'equipamento.empresas.edit',

            compact('empresa')

        );

    }









    /**
     * Atualiza uma empresa.
     */
    public function update(Request $request, $id)
    {


        $empresa = EquipamentoEmpresa::findOrFail($id);





        $request->validate([


            'razao_social' => [
                'required',
                'max:255'
            ],


            'nome_fantasia' => [
                'nullable',
                'max:255'
            ],


            'cnpj' => [
                'nullable',
                'max:18'
            ],


            'contato' => [
                'nullable',
                'max:255'
            ],


            'telefone' => [
                'nullable',
                'max:30'
            ],


            'email' => [
                'nullable',
                'email',
                'max:255'
            ],


            'observacao' => [
                'nullable'
            ],


            'ativo' => [
                'required',
                'boolean'
            ],


        ]);







        $empresa->update([


            'razao_social' => 
                mb_strtoupper($request->razao_social),



            'nome_fantasia' => 
                mb_strtoupper($request->nome_fantasia),



            'cnpj' => 
                $request->cnpj,



            'contato' => 
                mb_strtoupper($request->contato),



            'telefone' => 
                $request->telefone,



            'email' => 
                strtolower($request->email),



            'observacao' => 
                $request->observacao,



            'ativo' => 
                $request->ativo,



            'updated_by' => 
                Auth::id(),



        ]);








        return redirect()

            ->route('empresas.index')

            ->with(
                'success',
                'Empresa atualizada com sucesso.'
            );

    }









    /**
     * Inativa uma empresa.
     */
    public function destroy($id)
    {


        $empresa = EquipamentoEmpresa::findOrFail($id);




        $empresa->update([


            'ativo' => false,


            'updated_by' => Auth::id(),


        ]);







        return redirect()

            ->route('empresas.index')

            ->with(
                'success',
                'Empresa desativada com sucesso.'
            );

    }


}