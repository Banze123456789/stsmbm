<?php

namespace App\Http\Controllers\Equipamento;

use App\Events\EquipamentosAtualizados;
use App\Http\Controllers\Controller;
use App\Models\Equipamento\Equipamento;
use App\Models\Equipamento\EquipamentoCategoria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;


class EquipamentoController extends Controller
{


    /**
     * Lista os equipamentos
     */
    public function index()
    {

        $equipamentos = Equipamento::with('categoria')
            ->orderBy('descricao')
            ->get();



        return view(
            'equipamento.equipamentos.index',
            compact('equipamentos')
        );

    }





    /**
     * Tela de cadastro
     */
    public function create()
    {

        $categorias = EquipamentoCategoria::where('ativo', true)
            ->orderBy('descricao')
            ->get();



        return view(
            'equipamento.equipamentos.create',
            compact('categorias')
        );

    }







    /**
     * Salvar equipamento
     */
    public function store(Request $request)
    {
       // dd($request);

        $request->validate([


            'equipamento_categoria_id' => [

                'required',

                'exists:equipamento_categorias,id'

            ],



            'descricao' => [

                'required',

                'max:255'

            ],



            'patrimonio' => [

                'nullable',

                'max:100'

            ],



            'numero_serie' => [

                'nullable',

                'max:100'

            ],



            'marca' => [

                'nullable',

                'max:100'

            ],



            'modelo' => [

                'nullable',

                'max:100'

            ],



            'foto' => [

                'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:2048'

            ],


        ]);





        $dados = [


            'equipamento_categoria_id' => 
                $request->equipamento_categoria_id,


            'descricao' => 
                mb_strtoupper($request->descricao),



            'patrimonio' => 
                $request->patrimonio,



            'numero_serie' => 
                $request->numero_serie,



            'marca' => 
                mb_strtoupper($request->marca),



            'modelo' => 
                mb_strtoupper($request->modelo),



            'observacao' => 
                $request->observacao,



            'ativo' => true,



            'created_by' => Auth::id(),


        ];








        if ($request->hasFile('foto')) {


            $arquivo = $request->file('foto');



            $nomeArquivo = Str::uuid()
                .'.'
                .$arquivo->getClientOriginalExtension();




            $arquivo->storeAs(

                'equipamento',

                $nomeArquivo,

                'public'

            );




            $dados['foto'] = 
                'equipamento/'.$nomeArquivo;


        }







        Equipamento::create($dados);





        event(new EquipamentosAtualizados());

        return redirect()

            ->route('equipamentos.index')

            ->with(

                'success',

                'Equipamento cadastrado com sucesso.'

            );


    }









    /**
     * Tela de edição
     */
    public function edit($id)
    {


        $equipamento = Equipamento::findOrFail($id);




        $categorias = EquipamentoCategoria::where('ativo', true)

            ->orderBy('descricao')

            ->get();





        return view(

            'equipamento.equipamentos.edit',

            compact(

                'equipamento',

                'categorias'

            )

        );


    }









    /**
     * Atualizar equipamento
     */
    public function update(Request $request, $id)
    {


        $equipamento = Equipamento::findOrFail($id);




        $request->validate([


            'equipamento_categoria_id' => [

                'required',

                'exists:equipamento_categorias,id'

            ],



            'descricao' => [

                'required',

                'max:255'

            ],



            'patrimonio' => [

                'nullable',

                'max:100'

            ],



            'numero_serie' => [

                'nullable',

                'max:100'

            ],



            'marca' => [

                'nullable',

                'max:100'

            ],



            'modelo' => [

                'nullable',

                'max:100'

            ],



            'foto' => [

                'nullable',

                'image',

                'mimes:jpg,jpeg,png,webp',

                'max:2048'

            ],


        ]);







        $dados = [



            'equipamento_categoria_id' => 
                $request->equipamento_categoria_id,



            'descricao' => 
                mb_strtoupper($request->descricao),



            'patrimonio' => 
                $request->patrimonio,



            'numero_serie' => 
                $request->numero_serie,



            'marca' => 
                mb_strtoupper($request->marca),



            'modelo' => 
                mb_strtoupper($request->modelo),



            'observacao' => 
                $request->observacao,



            'ativo' => 
                $request->ativo,



            'updated_by' => 
                Auth::id(),


        ];










        if ($request->hasFile('foto')) {


            if (

                $equipamento->foto &&

                Storage::disk('public')
                    ->exists($equipamento->foto)

            ) {


                Storage::disk('public')
                    ->delete($equipamento->foto);


            }





            $arquivo = $request->file('foto');



            $nomeArquivo = Str::uuid()
                .'.'
                .$arquivo->getClientOriginalExtension();





            $arquivo->storeAs(

                'equipamento',

                $nomeArquivo,

                'public'

            );




            $dados['foto'] = 
                'equipamento/'.$nomeArquivo;


        }







        $equipamento->update($dados);






        event(new EquipamentosAtualizados());

        return redirect()

            ->route('equipamentos.index')

            ->with(

                'success',

                'Equipamento atualizado com sucesso.'

            );


    }









    /**
     * Inativar equipamento
     */
    public function destroy($id)
    {


        $equipamento = Equipamento::findOrFail($id);




        $equipamento->update([


            'ativo' => false,


            'updated_by' => Auth::id(),


        ]);

        event(new EquipamentosAtualizados());

        return redirect()

            ->route('equipamentos.index')

            ->with(

                'success',

                'Equipamento desativado com sucesso.'

            );


    }



}