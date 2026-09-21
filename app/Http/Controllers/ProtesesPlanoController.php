<?php

namespace App\Http\Controllers;

use App\Models\ProtesesPlano;
use App\Models\Unidade;
use App\Models\ProteseTipo;
use App\Models\Pacientes;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProtesesPlanoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $idunidade = Auth::user()->idunidade;

     
     
                    $ultimoAcompanhamento = DB::table(DB::raw("
                    (
                        SELECT DISTINCT ON (pa.id_protese_plano)
                            pa.id_protese_plano,
                            colaboradores.nome as profissional,
                            proteses_servicos.fase
                        FROM proteses_acompanhamento pa
                        JOIN colaboradores ON colaboradores.id_colab = pa.id_colab
                        JOIN proteses_servicos ON proteses_servicos.id_protese_servico = pa.id_protese_servico
                        WHERE pa.ativo = 't'
                        ORDER BY pa.id_protese_plano, pa.id_protese_acompanhamento DESC
                    ) as acomp
                "));


               $historicoProtese = DB::table(DB::raw("
                    (
                        SELECT DISTINCT ON (pa.id_protese_plano)
                            pa.id_protese_plano,
                            pa.data_entrega,
                            pa.data_retirada
                        FROM proteses_acompanhamento pa
                        WHERE pa.ativo = 't'
                        ORDER BY pa.id_protese_plano, pa.id_protese_acompanhamento DESC
                    ) as hist
                "));
        $planos = DB::table(DB::raw("
            (
                SELECT DISTINCT ON (pp.id_paciente)
                    pp.*
                FROM proteses_plano pp
                WHERE pp.ativo = 't'
                AND pp.plano_concluido = 1
                ORDER BY pp.id_paciente, pp.id_protese_plano DESC
            ) as proteses_plano
        "));

          $proteses = $planos
            ->join('pacientes', 'pacientes.idpaciente', '=', 'proteses_plano.id_paciente')
            ->join('unidades', 'unidades.idunidade', '=', 'proteses_plano.id_unidade')
            ->join('proteses_tipos', 'proteses_tipos.id_protese_tipo', '=', 'proteses_plano.id_protese_tipo')

            ->leftJoinSub($ultimoAcompanhamento, 'acomp', function ($join) {
                $join->on('acomp.id_protese_plano', '=', 'proteses_plano.id_protese_plano');
            })

            ->leftJoinSub($historicoProtese, 'hist', function ($join) {
                $join->on('hist.id_protese_plano', '=', 'proteses_plano.id_protese_plano');
            })

            ->where('proteses_plano.id_unidade', $idunidade)

        ->select(
            'pp.id_protese_plano',
            'p.idpaciente',
            'p.cpf',
            'p.paciente',
            'p.cartaosus',
            'p.mae',
            'pt.descricao as protese',
            'pp.datacadastro',

            DB::raw('ult.nome as profissional'),
            DB::raw('ult.fase'),
            DB::raw('ult.data_entrega'),
            DB::raw('ult.data_retirada'),
            DB::raw('ult.id_colab')
        )

        ->get();

       // dd($proteses);
   
       return view('odontologia.acompanhamento', compact('proteses'));

 }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        dd('fdasfdasfasdf');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(ProtesesPlano $protesesPlano)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ProtesesPlano $protesesPlano)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ProtesesPlano $protesesPlano)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ProtesesPlano $protesesPlano)
    {
        //
    }
}
