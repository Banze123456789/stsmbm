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
           // ->where('os', 'cejam')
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


        $request->merge([
            'cep' => preg_replace('/\D/', '', (string) $request->cep),
            'telefone' => preg_replace('/\D/', '', (string) $request->telefone),
        ]);

        $request->validate([

            'cnes' => [
                'required',
                'digits:7'
            ],


            'centro_custo' => [
                'nullable',
                'digits_between:6,10'
            ],


            'unidade' => [
                'required'
            ],


            'endereco' => [
                'required'
            ],


            'cep' => [
                'required',
                'digits:8'
            ],


            'telefone' => [
                'required',
                'digits:8'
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


            'os' => [
                'required'
            ],


            'cod_servico' => [
                'nullable'
            ],


            'is_cta' => [
                'nullable',
                'boolean'
            ],


        ]);







        Unidade::create([


            'cnes' => $request->cnes,


            'centro_custo' => $request->centro_custo,


            'unidade' => $request->unidade,


            'endereco' => $request->endereco,


            'cep' => $request->cep,


            'telefone' => $request->telefone,


            'email' => $request->email,


            'responsavel' => $request->responsavel,


            'id_sts' => $request->id_sts,


            'supervisao' => DB::table('sts')
                ->where('id_sts', $request->id_sts)
                ->where('ativo', true)
                ->value('descricao'),


            'coordenadoria' => $request->coordenadoria,


            'idservico' => $request->idservico,


            'os' => $request->os,


            'cod_servico' => $request->cod_servico,


            'is_cta' => $request->boolean('is_cta'),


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


        $unidades = Unidade::query()
            ->from('unidades')
            ->join('sts', 'sts.id_sts', '=', 'unidades.id_sts')
            ->join('servicos', 'servicos.idservico', '=', 'unidades.idservico')
            ->select('unidades.*')
            ->where('unidades.idunidade', $idunidade)
            ->firstOrFail();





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

        $request->merge([
            'cep' => preg_replace('/\D/', '', (string) $request->cep),
            'telefone' => preg_replace('/\D/', '', (string) $request->telefone),
        ]);

        $request->validate([


            'cnes' => [
                'required',
                'digits:7'
            ],


            'centro_custo' => [
                'nullable',
                'digits_between:6,10'
            ],


            'unidade' => [
                'required'
            ],


            'endereco' => [
                'required'
            ],


            'cep' => [
                'required',
                'digits:8'
            ],


            'telefone' => [
                'required',
                'digits:8'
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


            'os' => [
                'required'
            ],


            'cod_servico' => [
                'nullable'
            ],


            'is_cta' => [
                'nullable',
                'boolean'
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
            'supervisao' => DB::table('sts')
                ->where('id_sts', $request->id_sts)
                ->where('ativo', true)
                ->value('descricao'),
            'coordenadoria' => $request->coordenadoria,
            'idservico' => $request->idservico,
            'os' => $request->os,
            'cod_servico' => $request->cod_servico,
            'is_cta' => $request->boolean('is_cta'),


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