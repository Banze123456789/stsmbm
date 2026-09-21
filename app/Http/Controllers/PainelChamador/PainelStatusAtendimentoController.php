<?php

namespace App\Http\Controllers\PainelChamador;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\PainelChamador\PainelStatusAtendimento;
use Illuminate\Http\Request;

class PainelStatusAtendimentoController extends Controller
{
    public function index()
    {
        $status = PainelStatusAtendimento::all();
        return view('painel.status.index', compact('status'));
    }

    public function create()
    {
        return view('painel.status.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|max:255',
            'cor'  => 'required|max:7' // Ex: #FFFFFF
        ]);

        PainelStatusAtendimento::create($request->all());
        return redirect()->route('painelstatus.index')->with('success', 'Status criado com sucesso!');
    }

    public function edit($id)
    {
        $status = PainelStatusAtendimento::findOrFail($id);
        return view('painel.status.edit', compact('status'));
    }

    public function update(Request $request, $id)
    {
        $status = PainelStatusAtendimento::findOrFail($id);
        $status->update($request->all());
        return redirect()->route('painelstatus.index')->with('success', 'Status atualizado!');
    }

    public function destroy($id)
    {
        PainelStatusAtendimento::destroy($id);
        return redirect()->route('painelstatus.index')->with('success', 'Status removido!');
    }

    public function filaGeral()
    {
       
       
        $dados = DB::table('painel_fila_status_atendimento as s')
        ->join('painel_fila_atendimentos as a', 'a.id', '=', 's.painel_fila_atendimentos_id')
        ->join('painel_setoresespecialidades as set', 'set.id', '=', 'a.painel_setoresespecialidades_id')
        ->join('painel_status_atendimentos as st', 'st.id', '=', 's.painel_status_atendimento_id')
        ->leftJoin('usuarios as u', 'u.id', '=', 's.usuarios_id') // ajuste o campo

        ->where('s.ativo', true) // ativos
        ->whereDate('a.entrada_em', today()) // 🔥 somente hoje
        ->where('a.idunidade', auth()->user()->idunidade)
        ->select(
            'a.id',
            'a.paciente',
            'set.nome as setor',
            'st.nome as status',
            'a.created_at as entrada',
            'a.entrada_em',
            's.fim_atendimento',
            'u.nome as profissional'
        )
        ->orderBy('set.nome')
        ->orderBy('a.entrada_em')
        ->get();

    return view('painel.fila.filageral', compact('dados'));
}
  

 public function filageralagrupado()
{
   //$idunidade = auth()->user()->idunidade;
    $dados = DB::table('painel_fila_status_atendimento as s')
        ->join('painel_fila_atendimentos as a', 'a.id', '=', 's.painel_fila_atendimentos_id')
        ->join('painel_setoresespecialidades as set', 'set.id', '=', 'a.painel_setoresespecialidades_id')
        ->join('painel_status_atendimentos as st', 'st.id', '=', 's.painel_status_atendimento_id')
        ->leftJoin('usuarios as u', 'u.id', '=', 's.usuarios_id') // ajuste o campo
        
        ->whereDate('a.entrada_em', today())
        ->where('a.idunidade', auth()->user()->idunidade)

        ->select(
            'a.id',
            'a.paciente',
            'set.nome as setor',
            'st.nome as status',
            'a.entrada_em as entrada',
            's.chamado_em',
            's.created_at as movimentacao_em',
            'u.nome as profissional'
        )

        // ordena por paciente e histórico
        ->orderBy('a.paciente')
        ->orderBy('s.created_at')

        ->get()

        // agrupa por paciente
        ->groupBy('paciente');

    return view('painel.fila.filageralchamada', compact('dados'));
}
public function filafinalizados(Request $request)
{
    $idunidade = auth()->user()->idunidade;

    $dataInicio = $request->data_inicio ?? Carbon::today()->format('Y-m-d');
    $dataFim    = $request->data_fim ?? Carbon::today()->format('Y-m-d');

    $inicio = Carbon::parse($dataInicio);
    $fim    = Carbon::parse($dataFim);

    if ($inicio->diffInDays($fim) > 92) {
        return back()->with('error', 'O período máximo permitido é de 3 meses.');
    }

    $dados = DB::table('painel_fila_atendimentos as a')

        ->join('painel_fila_status_atendimento as s', function ($join) {
            $join->on('s.painel_fila_atendimentos_id', '=', 'a.id');
        })

        ->join('painel_status_atendimentos as st', 'st.id', '=', 's.painel_status_atendimento_id')

        ->leftJoin('usuarios as u', 'u.id', '=', 's.usuarios_id')

        ->join('painel_setoresespecialidades as set', 'set.id', '=', 'a.painel_setoresespecialidades_id')

        ->where('a.idunidade', $idunidade)

        // 🔥 STATUS CORRETO POR ID
        ->whereIn('s.painel_status_atendimento_id', [3, 4])

        // filtro de data
        ->whereBetween('a.entrada_em', [
            $inicio->startOfDay(),
            $fim->endOfDay()
        ])

        ->select(
            'a.id',
            'a.paciente',
            'set.nome as setor',
            'a.entrada_em as entrada',
            's.fim_atendimento',
            's.chamado_em',
            'st.nome as status',
            'u.nome as profissional_finalizou'
        )

        ->orderBy('s.fim_atendimento', 'desc') 

        ->get();

    return view('painel.relatorios.relatsfinalizadosporusuario', compact(
        'dados',
        'dataInicio',
        'dataFim'
    ));
}

public function rankingAtendimentos(Request $request)
{
    $dataInicio = $request->data_inicio
        ?? Carbon::today()->subDays(7)->format('Y-m-d');

    $dataFim = $request->data_fim
        ?? Carbon::today()->format('Y-m-d');

    $inicio = Carbon::parse($dataInicio);
    $fim    = Carbon::parse($dataFim);

    $idunidade = auth()->user()->idunidade;

    // Limite 3 meses
    if ($inicio->diffInDays($fim) > 92) {
        return back()->with(
            'error',
            'O período máximo permitido é de 3 meses.'
        );
    }

    $relatorio = DB::table('painel_fila_status_atendimento as pfsa')

        ->join(
            'usuarios as u',
            'u.id',
            '=',
            'pfsa.usuarios_id'
        )

        ->join(
            'painel_fila_atendimentos as pfa',
            'pfa.id',
            '=',
            'pfsa.painel_fila_atendimentos_id'
        )

        ->select(
            'u.id',
            'u.nome',
            'u.foto',

            DB::raw('COUNT(pfsa.id) as total_finalizados'),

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

        ->whereBetween('pfsa.fim_atendimento', [
            $inicio->copy()->startOfDay(),
            $fim->copy()->endOfDay()
        ])

        ->whereNotNull('pfsa.fim_atendimento')

        ->groupBy(
            'u.id',
            'u.nome',
            'u.foto'
        )

        ->orderByDesc('total_finalizados')

        ->get();

    return view(
        'painel.relatorios.relatsfinalizadoporusuario',
        [
            'relatorio'   => $relatorio,
            'data_inicio' => $dataInicio,
            'data_fim'    => $dataFim
        ]
    );
}

}