<?php

namespace App\Http\Controllers\PainelChamador;

use App\Http\Controllers\Controller;
use App\Models\PainelChamador\PainelFilaStatusAtendimento;
use App\Models\PainelChamador\PainelFilaAtendimento;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;


class PainelFilaStatusAtendimentoController extends Controller
{
    /**
     * Relatório de tempo medio de atendimento de cada paciente até chegar na recepção.
     */

    public function tempomediofila(Request $request) { 
        $dataInicio = $request->data_inicio ?? Carbon::today()->subDays(7)->format('Y-m-d'); 
        $dataFim = $request->data_fim ?? Carbon::today()->format('Y-m-d'); 
        $inicio = Carbon::parse($dataInicio); 
        $fim = Carbon::parse($dataFim); 
        $idunidade = auth()->user()->idunidade; 
        // validação: máximo 3 meses 
        if ($inicio->diffInDays($fim) > 92) { 
            return back()->with('error', 'O período máximo permitido é de 3 meses.'); 
            
        } 
        $relatorio = DB::table('painel_fila_atendimentos as pfa') 
        ->join( 'painel_fila_status_atendimento as pfsa', 'pfsa.painel_fila_atendimentos_id', '=', 'pfa.id' ) 
        ->select( 'pfa.id', 'pfa.paciente', 'pfa.entrada_em',
         DB::raw('MAX(pfsa.fim_atendimento) as fim_atendimento'), 
         DB::raw(" ROUND( EXTRACT(EPOCH FROM ( MAX(pfsa.fim_atendimento) - pfa.entrada_em )) / 60 ) as tempo_total_minutos "),
         DB::raw(" TO_CHAR( ( MAX(pfsa.fim_atendimento) - pfa.entrada_em ), 'HH24:MI:SS' ) as tempo_formatado ") ) 
         ->where('pfa.idunidade', $idunidade) 
         ->whereBetween('pfa.entrada_em', [ $inicio->startOfDay(), $fim->endOfDay() ]) 
         ->whereNotNull('pfsa.fim_atendimento') ->groupBy( 'pfa.id', 'pfa.paciente', 'pfa.entrada_em' ) 
         ->orderBy('pfa.entrada_em') ->get(); $tempoMedio = DB::table('painel_fila_atendimentos as pfa') 
         ->join( 'painel_fila_status_atendimento as pfsa', 'pfsa.painel_fila_atendimentos_id', '=', 'pfa.id' ) 
         ->where('pfa.idunidade', $idunidade) ->whereBetween('pfa.entrada_em', [ $inicio->startOfDay(), $fim->endOfDay() ])
         ->whereNotNull('pfsa.fim_atendimento') 
         ->selectRaw(" TO_CHAR( AVG( pfsa.fim_atendimento - pfa.entrada_em ), 'HH24:MI:SS' ) as tempo_medio ") 
         ->first(); 
         return view( 'painel.relatorios.relatsfilatempo', compact( 'relatorio', 'tempoMedio', 'dataInicio', 'dataFim' ) ); }
        


    public function evasaofila(Request $request)
    {
        $dataInicio = $request->data_inicio ?? Carbon::today()->format('Y-m-d');
        $dataFim    = $request->data_fim ?? Carbon::today()->format('Y-m-d');

        $inicio = Carbon::parse($dataInicio);
        $fim    = Carbon::parse($dataFim);

        $idunidade = auth()->user()->idunidade;

        // Limite de 3 meses
        if ($inicio->diffInDays($fim) > 92) {
            return back()->with(
                'error',
                'O período máximo permitido é de 3 meses.'
            );
        }

        $relatorio = DB::table('painel_fila_atendimentos as pfa')
            ->join(
                'painel_fila_status_atendimento as pfsa',
                'pfsa.painel_fila_atendimentos_id',
                '=',
                'pfa.id'
            )
            ->select(
                'pfa.id',
                'pfa.paciente',
                'pfa.entrada_em',
                'pfsa.chamado_em',

                DB::raw("
                    ROUND(
                        EXTRACT(EPOCH FROM (
                            pfsa.chamado_em - pfa.entrada_em
                        )) / 60
                    ) as tempo_espera_minutos
                "),

                DB::raw("
                    TO_CHAR(
                        (
                            pfsa.chamado_em - pfa.entrada_em
                        ),
                        'HH24:MI:SS'
                    ) as tempo_espera
                ")
            )
            ->where('pfa.idunidade', $idunidade)
            ->whereBetween('pfa.entrada_em', [
                $inicio->startOfDay(),
                $fim->endOfDay()
            ])
            ->where('pfsa.painel_status_atendimento_id', 4)
            ->whereNotNull('pfsa.chamado_em')
            ->orderBy('pfa.entrada_em')
            ->get();

        $tempoMedio = DB::table('painel_fila_atendimentos as pfa')
            ->join(
                'painel_fila_status_atendimento as pfsa',
                'pfsa.painel_fila_atendimentos_id',
                '=',
                'pfa.id'
            )
            ->where('pfa.idunidade', $idunidade)
            ->whereBetween('pfa.entrada_em', [
                $inicio->startOfDay(),
                $fim->endOfDay()
            ])
            ->where('pfsa.painel_status_atendimento_id', 4)
            ->whereNotNull('pfsa.chamado_em')
            ->selectRaw("
                TO_CHAR(
                    AVG(
                        pfsa.chamado_em - pfa.entrada_em
                    ),
                    'HH24:MI:SS'
                ) as tempo_medio
            ")
            ->first();

        $totalEvasoes = $relatorio->count();

        return view(
            'painel.relatorios.relatorioevasao',
            [
                'relatorio'    => $relatorio,
                'tempoMedio'   => $tempoMedio,
                'totalEvasoes' => $totalEvasoes,
                'data_inicio'  => $dataInicio,
                'data_fim'     => $dataFim,
            ]
        );
    }

    public function tempomediofilaportipo(Request $request)
    {
        $dataInicio = $request->data_inicio
            ?? Carbon::today()->subDays(7)->format('Y-m-d');

        $dataFim = $request->data_fim
            ?? Carbon::today()->format('Y-m-d');

        $inicio = Carbon::parse($dataInicio);
        $fim = Carbon::parse($dataFim);

        $idunidade = auth()->user()->idunidade;

        // validação: máximo 3 meses
        if ($inicio->diffInDays($fim) > 92) {
            return back()->with(
                'error',
                'O período máximo permitido é de 3 meses.'
            );
        }

        // RELATÓRIO POR TIPO DE FILA
        $relatorio = DB::table('painel_fila_atendimentos as pfa')
            ->join(
                'painel_fila_status_atendimento as pfsa',
                'pfsa.painel_fila_atendimentos_id',
                '=',
                'pfa.id'
            )
            ->join(
                'painel_filas as pf',
                'pf.id',
                '=',
                'pfa.painel_fila_id'
            )
            ->select(
                'pf.nome as fila_nome',

                DB::raw('COUNT(DISTINCT pfa.id) as total_atendimentos'),

                DB::raw("
                    TO_CHAR(
                        AVG(
                            pfsa.fim_atendimento - pfa.entrada_em
                        ),
                        'HH24:MI:SS'
                    ) as tempo_medio
                ")
            )
            ->where('pfa.idunidade', $idunidade)
            ->whereBetween('pfa.entrada_em', [
                $inicio->startOfDay(),
                $fim->endOfDay()
            ])
            ->whereNotNull('pfsa.fim_atendimento')
            ->groupBy('pf.nome')
            ->orderByDesc(DB::raw('total_atendimentos'))
            ->get();

        // TEMPO MÉDIO GERAL
        $tempoMedio = DB::table('painel_fila_atendimentos as pfa')
            ->join(
                'painel_fila_status_atendimento as pfsa',
                'pfsa.painel_fila_atendimentos_id',
                '=',
                'pfa.id'
            )
            ->where('pfa.idunidade', $idunidade)
            ->whereBetween('pfa.entrada_em', [
                $inicio->startOfDay(),
                $fim->endOfDay()
            ])
            ->whereNotNull('pfsa.fim_atendimento')
            ->selectRaw("
                TO_CHAR(
                    AVG(
                        pfsa.fim_atendimento - pfa.entrada_em
                    ),
                    'HH24:MI:SS'
                ) as tempo_medio
            ")
            ->first();

        return view(
            'painel.relatorios.relatsfilatempotipo',
            compact(
                'relatorio',
                'tempoMedio',
                'dataInicio',
                'dataFim'
            )
        );
    }
  
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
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
    public function show(PainelFilaStatusAtendimento $painelFilaStatusAtendimento)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(PainelFilaStatusAtendimento $painelFilaStatusAtendimento)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, PainelFilaStatusAtendimento $painelFilaStatusAtendimento)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(PainelFilaStatusAtendimento $painelFilaStatusAtendimento)
    {
        //
    }
   
}
