<?php

namespace App\Http\Controllers\PainelChamador;

use App\Events\PainelAtualizado;
use App\Events\PainelChamadorAtualizado;
use App\Events\PainelFilaAtualizada;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\SetorService;
use App\Services\GuicheService;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class PainelFilaAtendimentoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $setorService;
    protected $guicheService;

    public function __construct(SetorService $setorService, GuicheService $guicheService)
    {
        $this->setorService = $setorService;
        $this->guicheService = $guicheService;
    }



    public function index()
    {

       $idunidade = Auth::user()->idunidade;

        $setores = DB::table('painel_setoresespecialidades')
        ->select('id', 'nome')
        ->where('idunidade', $idunidade)
        ->where('ativo', true)
        ->get();

        //dd($setores);

        return view('painel.totem.index', compact('setores'));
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


    public function filasPorSetor($id)
    {
        
        $filas = DB::table('painel_filas')
            ->where('painel_setoresespecialidades_id', $id)
            ->where('ativo', true)
            ->get();
       // dd($filas);
        return response()->json($filas);
    }
    public function gravaratendimento(Request $request)
    {
        try {

            $idunidade = Auth::user()->idunidade;

            $usuario_id = Auth::user()->id;
            //dd($usuario_id);

            $idAtendimento = DB::table('painel_fila_atendimentos')->insertGetId([
                'paciente' => $request->paciente,
                'idunidade' => $idunidade,
                'painel_setoresespecialidades_id' => $request->painel_setoresespecialidades_id,
                'painel_fila_id' => $request->painel_fila_id,
                'painel_status_atendimento_id' => 1,
                'entrada_em' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            DB::table('painel_fila_status_atendimento')->insert([
                'painel_fila_atendimentos_id' => $idAtendimento,
                'painel_status_atendimento_id' => 1,
                'chamado_em' => null,
                'usuarios_id' => $usuario_id,
                'fim_atendimento' => null,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $widgetService = app(\App\Services\Dashboard\PainelWidgetService::class);

            event(new PainelAtualizado(
                $idunidade,
                $widgetService->dadosUnidade(),
                $widgetService->dadosConsolidado()
            ));

            event(new PainelFilaAtualizada(
                (int) $idunidade,
                (int) $request->painel_setoresespecialidades_id
            ));

            return response()->json([
                'success' => true,
                'id' => $idAtendimento
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ], 500);
        }
    }   


    public function escolherPosto()
    {
        $idunidade = Auth::user()->idunidade;

        $setores = $this->setorService->querySetores(0, $idunidade)->where('ativo', true);

        $guiches = DB::table('painel_guiches as g')
            ->join('painel_setoresespecialidades as s', 's.id', '=', 'g.painel_setoresespecialidades_id')
            ->leftJoin('usuarios as u', 'u.id', '=', 'g.usuario_id')
            ->where('s.idunidade', $idunidade) // 🔥 CORRETO AGORA
            ->where('g.ativo', true)
            ->select(
                'g.id',
                'g.nome',
                'g.ocupado',
                'u.nome as usuario',
                'g.painel_setoresespecialidades_id'
            )
            ->orderBy('g.nome')
            ->get();
           
        //dd($guiches);
        return view('painel.atendente.escolherposto', compact('setores', 'guiches'));
    }
    public function getGuiches($setorId)
    {
        return DB::table('painel_guiches as g')
            ->leftJoin('usuarios as u', 'u.id', '=', 'g.usuario_id')
            ->where('g.painel_setoresespecialidades_id', $setorId)
            ->where('g.ativo', true)
           ->select(
                'g.id',
                'g.nome',
                'g.usuario_id',
                'u.nome as usuario',
                DB::raw("
                    CASE 
                        WHEN g.usuario_id IS NOT NULL
                        AND g.last_seen_at >= NOW() - INTERVAL '30 seconds'
                        THEN 1
                        ELSE 0
                    END as ocupado
                ")
            )
            ->orderBy('g.nome')
            ->get();
    }
    public function fecharguiche()
    {
        DB::table('painel_guiches')
            ->where('usuario_id', auth()->id())
            ->update([
                'ocupado' => 0,
                'usuario_id' => null,
                'last_seen_at' => null
            ]);

        return response()->json(['ok' => true]);
    }
 public function ping()
{
    DB::table('painel_guiches')
        ->where('usuario_id', auth()->id())
        ->update([
            'last_seen_at' => now(),
            'updated_at' => now()
        ]);
}
 public function salvarPosto(Request $request)
{
    try {

        DB::beginTransaction();

            $updated = DB::table('painel_guiches')
            ->where('id', $request->guiche_id)
            ->where(function ($q) {
                $q->where('ocupado', 0)
                ->orWhereNull('ocupado');
            })
            ->where(function ($q) {
                $q->whereNull('usuario_id')
                ->orWhere('last_seen_at', '<', now()->subSeconds(30));
            })
            ->update([
                'ocupado' => 1,
                'usuario_id' => auth()->id(),
                'last_seen_at' => now(),
                'updated_at' => now()
            ]);

        if (!$updated) {
            DB::rollBack();
            return back()->with('erro', 'Guichê já foi ocupado por outro usuário!');
        }

        DB::commit();

        session([
            'setor_id' => $request->setor_id,
            'guiche_id' => $request->guiche_id
        ]);

        return redirect()->route('painel.atendimento');

    } catch (\Exception $e) {
        DB::rollBack();

        return back()->with('erro', 'Erro ao selecionar guichê');
    }
}
    public function liberarGuiche()
    {
        $guicheId = session('guiche_id');

        if ($guicheId) {
            DB::table('painel_guiches')
                ->where('id', $guicheId)
                ->update([
                    'ocupado' => 0,
                    'usuario_id' => null,
                    'updated_at' => now()
                ]);
        }

        session()->forget(['setor_id', 'guiche_id']);

        return redirect()->route('posto.escolher');
    }


    public function guichesPorSetor($setorId)
    {
        return DB::table('painel_guiches as g')
            ->leftJoin('users as u', 'u.id', '=', 'g.usuario_id')
            ->where('g.painel_setoresespecialidades_id', $setorId)
            ->where('g.ativo', true)
            ->orderBy('g.nome', 'asc')
            ->select(
                'g.id',
                'g.nome',
                'g.ocupado',
                'u.name as usuario'
            )
            ->get();
    }
    public function sairGuiche()
    {
        DB::table('painel_guiches')
            ->where('id', session('guiche_id'))
            ->update([
                'ocupado' => 0,
                'usuario_id' => null
            ]);

        session()->forget(['setor_id', 'guiche_id']);

        return redirect()->route('postoescolher');
    }

   public function painelAtendimento()
{
    $setorId = session('setor_id');
    $guicheId = session('guiche_id');
    $idunidade = Auth::user()->idunidade;

    if (!$setorId || !$guicheId) {
        return redirect()->route('posto.escolher');
    }

    $setor = DB::table('painel_setoresespecialidades')
        ->where('id', $setorId)
        ->where('idunidade', $idunidade)
        ->first();

    $guiche = DB::table('painel_guiches')
        ->where('id', $guicheId)
        ->first();

    // FILAS PARA O FILTRO
     $filasFiltro = DB::table('painel_filas as pf')
        ->join(
            'painel_setoresespecialidades as pse',
            'pse.id',
            '=',
            'pf.painel_setoresespecialidades_id'
        )
        ->where('pse.idunidade', $idunidade)
        ->where('pf.painel_setoresespecialidades_id', $setorId)
        ->where('pf.ativo', true)
        ->select(
            'pf.id',
            'pf.nome'
        )
        ->orderBy('pf.nome')
        ->get();

    $filas = DB::table('painel_fila_atendimentos as pfa')
        ->join('painel_filas as pf', 'pf.id', '=', 'pfa.painel_fila_id')

        ->leftJoin('painel_fila_status_atendimento as pfsa', function ($join) {
            $join->on('pfsa.painel_fila_atendimentos_id', '=', 'pfa.id')
                ->whereRaw('pfsa.id = (
                    SELECT MAX(id)
                    FROM painel_fila_status_atendimento
                    WHERE painel_fila_atendimentos_id = pfa.id
                )');
        })

        ->where('pfa.idunidade', $idunidade)
        ->where('pfa.painel_setoresespecialidades_id', $setorId)

        ->select(
            'pfa.id',
            'pfa.paciente',
            'pfa.entrada_em',
            'pf.nome as fila',
            'pf.cor',
            'pf.prioridade',
            'pfsa.chamado_em'
        )

        ->orderByDesc('pf.prioridade')
        ->orderBy('pfa.entrada_em', 'asc')
        ->limit(50)
        ->get();

    return view(
        'painel.atendente.painelatendimento',
        compact(
            'filas',
            'setor',
            'guiche',
            'filasFiltro'
        )
    );
}

    public function chamar($id)
    {
        $guicheId = session('guiche_id');
        $usuario_id = Auth::user()->id;
        DB::beginTransaction();

        try {
             DB::table('painel_fila_status_atendimento')
            ->where('painel_fila_atendimentos_id', $id)
            ->update([
                'ativo' => 0, // precisa existir esse campo
                'updated_at' => now()
            ]);


            DB::table('painel_fila_atendimentos')
                ->where('id', $id)
                ->update([
                    'painel_status_atendimento_id' => 2,
                ]);

            DB::table('painel_fila_status_atendimento')
                ->insert([
                    'painel_fila_atendimentos_id' => $id,
                    'painel_status_atendimento_id' => 2,
                    'painel_guiche_id' => $guicheId,
                    'usuarios_id' => $usuario_id,
                    'chamado_em' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            $atendimento = DB::table('painel_fila_atendimentos')
                ->where('id', $id)
                ->first();

            DB::commit();

            $idunidade = DB::table('painel_fila_atendimentos')
                ->where('id', $id)
                ->value('idunidade');

            $widgetService = app(\App\Services\Dashboard\PainelWidgetService::class);

            event(new PainelAtualizado(
                (int) $idunidade,
                $widgetService->dadosUnidade(),
                $widgetService->dadosConsolidado()
            ));

            $this->dispararAtualizacaoPainelChamador($id);
            $this->dispararAtualizacaoPainelFila($id);

            return response()->json([
                'success' => true,
                'paciente' => $atendimento->paciente,
                'id' => $id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }
    }
   
  
public function painelTv($idunidade, $setorId = null)
{
    $ultimos = $this->buscarUltimosChamadosPainel((int) $idunidade, $setorId ? (int) $setorId : null);

    return response()->json($ultimos);
}

    /**
     * Busca os mesmos chamados exibidos pelo Painel Chamador.
     *
     * Mantém uma única regra de consulta para o endpoint HTTP
     * e para o evento enviado pelo Reverb.
     */
    private function buscarUltimosChamadosPainel(int $idunidade, ?int $setorId = null)
    {
        $query = DB::table('painel_fila_status_atendimento as pfsa')
            ->join('painel_fila_atendimentos as pfa', 'pfsa.painel_fila_atendimentos_id', '=', 'pfa.id')
            ->leftJoin('painel_guiches as g', 'g.id', '=', 'pfsa.painel_guiche_id')
            ->where('pfa.idunidade', $idunidade);

        if ($setorId) {
            $query->where('pfa.painel_setoresespecialidades_id', $setorId);
        }

        return $query
            ->where('pfsa.painel_status_atendimento_id', 2)
            ->orderByDesc('pfsa.chamado_em')
            ->select(
                'pfa.id',
                'pfa.paciente',
                'pfsa.chamado_em',
                'g.nome as guiche'
            )
            ->limit(5)
            ->get();
    }

    /**
     * Publica a atualização específica do Painel Chamador.
     *
     * Executado somente depois que a alteração principal já foi
     * confirmada no banco.
     */
    private function dispararAtualizacaoPainelChamador(int $idAtendimento): void
    {
        $atendimento = DB::table('painel_fila_atendimentos')
            ->where('id', $idAtendimento)
            ->select(
                'idunidade',
                'painel_setoresespecialidades_id'
            )
            ->first();

        if (!$atendimento) {
            return;
        }

        $chamados = $this->buscarUltimosChamadosPainel(
            (int) $atendimento->idunidade,
            (int) $atendimento->painel_setoresespecialidades_id
        );

        event(new PainelChamadorAtualizado(
            (int) $atendimento->idunidade,
            (int) $atendimento->painel_setoresespecialidades_id,
            $chamados->map(function ($chamado) {
                return [
                    'id' => $chamado->id,
                    'paciente' => $chamado->paciente,
                    'chamado_em' => $chamado->chamado_em,
                    'guiche' => $chamado->guiche,
                ];
            })->values()->all()
        ));
    }

    /**
     * Publica a atualização específica da fila do Painel de Atendimento.
     *
     * Executado somente depois que a alteração principal já foi
     * confirmada no banco.
     */
    private function dispararAtualizacaoPainelFila(int $idAtendimento): void
    {
        $atendimento = DB::table('painel_fila_atendimentos')
            ->where('id', $idAtendimento)
            ->select(
                'idunidade',
                'painel_setoresespecialidades_id'
            )
            ->first();

        if (!$atendimento) {
            return;
        }

        event(new PainelFilaAtualizada(
            (int) $atendimento->idunidade,
            (int) $atendimento->painel_setoresespecialidades_id
        ));
    }

    public function listaFila(Request $request)
{
    $setorId = session('setor_id');
    $idunidade = Auth::user()->idunidade;

    $query = DB::table('painel_fila_atendimentos as pfa')
        ->join('painel_filas as pf', 'pf.id', '=', 'pfa.painel_fila_id')

        ->leftJoin('painel_fila_status_atendimento as pfsa', function ($join) {
            $join->on('pfsa.painel_fila_atendimentos_id', '=', 'pfa.id')
                ->where('pfsa.ativo', true)
                ->whereRaw('pfsa.id = (
                    SELECT MAX(id)
                    FROM painel_fila_status_atendimento
                    WHERE painel_fila_atendimentos_id = pfa.id
                )');
        })

        ->where('pfa.idunidade', $idunidade)
        ->where('pfa.painel_setoresespecialidades_id', $setorId)
        ->whereIn('pfa.painel_status_atendimento_id', [1, 2]);

    // FILTRO DE FILAS SELECIONADAS
    if ($request->filled('filas')) {

        $filasSelecionadas = explode(',', $request->filas);

        $query->whereIn(
            'pfa.painel_fila_id',
            $filasSelecionadas
        );
    }

    $filas = $query
        ->select(
            'pfa.id',
            'pfa.paciente',
            'pfa.entrada_em',
            'pf.nome as fila',
            'pf.prioridade',
            'pf.cor',
            'pfsa.chamado_em'
        )
        ->orderByDesc('pf.prioridade')
        ->orderBy('pfa.entrada_em', 'asc')
        ->get();

       return response()->json($filas);
}
    public function finalizar($id)
{
    $guicheId = session('guiche_id');
    $usuario_id = Auth::user()->id;

    DB::beginTransaction();

    try {

        // 🔒 1. Inativa todos os status anteriores desse atendimento
        DB::table('painel_fila_status_atendimento')
            ->where('painel_fila_atendimentos_id', $id)
            ->update([
                'ativo' => 0, // precisa existir esse campo
                'updated_at' => now()
            ]);

        // 📝 2. Insere o novo status (FINALIZADO)
        DB::table('painel_fila_status_atendimento')
            ->insert([
                'painel_fila_atendimentos_id' => $id,
                'painel_status_atendimento_id' => 3,
                'painel_guiche_id' => $guicheId,
                'usuarios_id' => $usuario_id,
                'fim_atendimento' => now(),
                'ativo' => 1, // 🔥 único ativo
                'created_at' => now(),
                'updated_at' => now(),
            ]);

        // ✅ 3. Atualiza tabela principal
        DB::table('painel_fila_atendimentos')
            ->where('id', $id)
            ->update([
                'painel_status_atendimento_id' => 3,
                'updated_at' => now()
            ]);

        DB::commit();

        $idunidade = DB::table('painel_fila_atendimentos')
            ->where('id', $id)
            ->value('idunidade');

        $widgetService = app(\App\Services\Dashboard\PainelWidgetService::class);

        event(new PainelAtualizado(
            (int) $idunidade,
            $widgetService->dadosUnidade(),
            $widgetService->dadosConsolidado()
        ));

        $this->dispararAtualizacaoPainelChamador($id);
        $this->dispararAtualizacaoPainelFila($id);

        return response()->json([
            'success' => true
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'success' => false,
            'error' => $e->getMessage()
        ]);
    }
}

    public function evasao($id)
    {
        $guicheId = session('guiche_id');
        $setorId = session('setor_id');
        $usuario_id = Auth::user()->id;
        DB::beginTransaction();

        try {
           //inativa o ultimo status
            DB::table('painel_fila_status_atendimento')
            ->where('painel_fila_atendimentos_id', $id)
            ->update([
                'ativo' => 0, // precisa existir esse campo
                'updated_at' => now()
            ]);

            // 1. Atualiza histórico/status
            DB::table('painel_fila_status_atendimento')
                ->insert([
                    'painel_fila_atendimentos_id' => $id,
                    'painel_status_atendimento_id' => 4,
                    'painel_guiche_id' => $guicheId,
                    'usuarios_id' => $usuario_id,
                    'chamado_em' => now(),
                    'created_at' => now(),
                    'updated_at' => now(),
            ]);

            // 2. Atualiza atendimento principal
            DB::table('painel_fila_atendimentos')
                ->where('id', $id)
                ->update([
                    'painel_status_atendimento_id' => 4,
                    'updated_at' => now()
                ]);

            DB::commit();

            $idunidade = DB::table('painel_fila_atendimentos')
                ->where('id', $id)
                ->value('idunidade');

            $widgetService = app(\App\Services\Dashboard\PainelWidgetService::class);

            event(new PainelAtualizado(
                (int) $idunidade,
                $widgetService->dadosUnidade(),
                $widgetService->dadosConsolidado()
            ));

            $this->dispararAtualizacaoPainelChamador($id);
            $this->dispararAtualizacaoPainelFila($id);

            return response()->json([
                'success' => true
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'error' => $e->getMessage()
            ]);
        }


    }

    public function tvRedirect()
    {
        $idunidade = auth()->user()->idunidade;

        return redirect("/tv/$idunidade");
    }


    public function mapacalor(Request $request)
        {
        $usuario = Auth::user();

        $idunidade = $usuario->idunidade;

        $dataInicio = $request->data_inicio
            ?? now()->startOfMonth()->format('Y-m-d');

        $dataFim = $request->data_fim
            ?? now()->format('Y-m-d');

        $dados = DB::table('painel_fila_atendimentos')
            ->selectRaw("
                EXTRACT(HOUR FROM entrada_em) as hora,
                TO_CHAR(entrada_em, 'Day') as dia_semana,
                COUNT(*) as total
            ")
            ->where('idunidade', $idunidade)
            ->whereBetween(
                DB::raw('DATE(entrada_em)'),
                [$dataInicio, $dataFim]
            )
            ->groupByRaw("
                EXTRACT(HOUR FROM entrada_em),
                TO_CHAR(entrada_em, 'Day')
            ")
            ->orderByRaw('hora')
            ->get();

        $dias = [
            'Monday' => 'Segunda',
            'Tuesday' => 'Terça',
            'Wednesday' => 'Quarta',
            'Thursday' => 'Quinta',
            'Friday' => 'Sexta',
            'Saturday' => 'Sábado',
            'Sunday' => 'Domingo',
        ];

        $series = [];

        foreach ($dias as $diaBanco => $diaNome) {

            $horas = [];

            for ($h = 0; $h < 24; $h++) {

                $registro = $dados->first(function ($item) use ($diaBanco, $h) {

                    return trim($item->dia_semana) === $diaBanco
                        && (int) $item->hora === $h;
                });

                $horas[] = [
                    'x' => sprintf('%02d:00', $h),
                    'y' => $registro->total ?? 0
                ];
            }

            $series[] = [
                'name' => $diaNome,
                'data' => $horas
            ];
        }
        $totalPacientes = DB::table('painel_fila_atendimentos')
        ->where('idunidade', $idunidade)
        ->whereBetween(
            DB::raw('DATE(entrada_em)'),
            [$dataInicio, $dataFim]
        )
        ->count();



            return view('painel.relatorios.relatsmapacalor', compact(
                'series',
                'dataInicio',
                'dataFim',
                'totalPacientes' 
            ));
        }
    
    



}