<?php

namespace App\Http\Controllers;

use App\Models\Unidade;
use App\Models\Servico;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UnidadeController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
    }




    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->get();


        return view('unidade.index', [

            'unidades' => $unidades

        ]);

    }






    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {


        $result_supervisao = DB::table('sts')
            ->where('ativo', true)
            ->get();



        $result_coordenadoria = DB::table('unidades')
            ->select('coordenadoria')
            ->where('coordenadoria', '!=', '')
            ->groupBy('coordenadoria')
            ->orderBy('coordenadoria')
            ->get();




        $servicos = Servico::all();



        return view('unidade.create',
            compact(
                'result_supervisao',
                'result_coordenadoria',
                'servicos'
            )
        );


    }







    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {


        $request->validate([

            'cnes' => [
                'required',
                'digits:7'
            ],


            'centro_custo' => [
                'required',
                'digits_between:6,10'
            ],


            'unidade' => [
                'required'
            ],


            'endereco' => [
                'required'
            ],


            'cep' => [
                'required'
            ],


            'telefone' => [
                'required'
            ],


            'email' => [
                'required',
                'email'
            ],


            'responsavel' => [
                'required'
            ],


            'id_sts' => [
                'required'
            ],


            'coordenadoria' => [
                'required'
            ],


            'idservico' => [
                'required'
            ],


        ]);







        Unidade::create([


            'cnes' => $request->cnes,


            'centro_custo' => $request->centro_custo,


            'unidade' => $request->unidade,


         

            'email' => $request->email,


            'responsavel' => $request->responsavel,


            'id_sts' => $request->id_sts,


            'coordenadoria' => $request->coordenadoria,


            'idservico' => $request->idservico,


            'os' => 'cejam',


        ]);








        return redirect()

            ->route('unidades.index')

            ->with(
                'success',
                'Unidade cadastrada com sucesso!'
            );


    }









    /**
     * Display the specified resource.
     */
    public function show(Unidade $unidade)
    {

        return redirect()
            ->route('unidades.edit',$unidade->idunidade);

    }









    /**
     * Show the form for editing the specified resource.
     */
    public function edit($idunidade)
    {


        $unidades = Unidade::where(
            'idunidade',
            $idunidade
        )->firstOrFail();





        $result_supervisao = DB::table('sts')

            ->where('ativo', true)

            ->get();






        $result_coordenadoria = DB::table('unidades')

            ->select('coordenadoria')

            ->where('coordenadoria','!=','')

            ->groupBy('coordenadoria')

            ->orderBy('coordenadoria')

            ->get();






        $servicos = Servico::all();






        return view('unidade.edit',

            compact(

                'unidades',

                'result_supervisao',

                'result_coordenadoria',

                'servicos'

            )

        );


    }









    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Unidade $unidade)
    {

   // dd($request);

        $request->validate([


            'cnes' => [
                'required',
                'digits:7'
            ],


            'centro_custo' => [
                'required',
                'digits_between:6,10'
            ],


            'unidade' => [
                'required'
            ],


         

            'email' => [
                'required',
                'email'
            ],


            'responsavel' => [
                'required'
            ],


            'id_sts' => [
                'required'
            ],


            'coordenadoria' => [
                'required'
            ],


            'idservico' => [
                'required'
            ],


        ]);







        $unidade->update([

            'cnes' => $request->cnes,
            'centro_custo' => $request->centro_custo,
            'unidade' => $request->unidade,
            'endereco' => $request->endereco,
            'cep' => $request->cep,
            'telefone' => $request->telefone,
            'email' => $request->email,
            'responsavel' => $request->responsavel,
            'id_sts' => $request->id_sts,
            'coordenadoria' => $request->coordenadoria,
            'idservico' => $request->idservico,


        ]);








        return redirect()

            ->route('unidades.index')

            ->with(

                'success',
                'Unidade atualizada com sucesso!'

            );


    }









    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Unidade $unidade)
    {

        $unidade->update([

            'apagado' => 1

        ]);



        return redirect()

            ->route('unidades.index')

            ->with(

                'success',
                'Unidade removida com sucesso!'

            );

    }


}