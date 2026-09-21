<?php
namespace App\Http\Controllers\PainelChamador;

use App\Http\Controllers\Controller;
use App\Models\PainelChamador\PainelFila;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PainelChamador\PainelSetorEspecialidade;
use App\Services\SetorService;
use App\Services\FilaService;

use Illuminate\Support\Facades\Auth;

class PainelFilaController extends Controller
{

    protected $setorService;
    protected $filaService;

     public function __construct(SetorService $setorService, FilaService $filaService)
    {
        $this->setorService = $setorService;
        $this->filaService = $filaService;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $filas = $this->filaService->queryFilas();
        return view('painel.fila.index', compact('filas'));

    }

    public function create()
    {

         $painel_setoresespecialidades  = $this->setorService->querySetores();    
        
          return view('painel.fila.create', compact('painel_setoresespecialidades'));
    }

    public function store(Request $request)
    {

        // dd($request);
         PainelFila::create([
            'painel_setoresespecialidades_id' => $request->painel_setoresespecialidades_id,
            'nome' => strtoupper($request->nome),
            'prioridade'=>($request->prioridade),
        ]);

        $filas = $this->filaService->queryFilas();
          return redirect()
        ->route('painelfilas.index' , compact('filas'));
  
    }
    public function show(PainelFila $painelFila)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {  
        $filas = $this->filaService->queryFilas($id);
        $painel_setoresespecialidades  = $this->setorService->querySetores();    
        return view('painel.fila.edit',compact('filas', 'painel_setoresespecialidades'));    

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $fila = PainelFila::findOrFail($id);
        $fila->painel_setoresespecialidades_id = $request->painel_setoresespecialidades_id;
        $fila->nome = strtoupper($request->nome);
        $fila->prioridade = $request->prioridade;
        $fila->save();

        $filas = $this->filaService->queryFilas();
        return redirect()->route('painelfilas.index' , compact('filas'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       // dd($id);
        $painelfila = PainelFila::findOrFail($id);

        $painelfila->ativo = false;
        $painelfila->save();

        $filas = $this->filaService->queryFilas();
        return redirect()->route('painelfilas.index' , compact('filas'));

         // return view('painel.setores.index', ['setores' => $setores ->all()]);    
    }

    public function painelfilasconfiguracao()
    {
        $idunidade = auth()->user()->idunidade;
       
       // dd($idunidade);
        $filas = DB::table('painel_filas as pf')
            ->join(
                'painel_setoresespecialidades as pse', 'pse.id', '=', 'pf.painel_setoresespecialidades_id'
            )
            ->where('pse.idunidade', $idunidade)
             ->where('pf.ativo', 'true')
            ->select(
                'pf.id',
                'pf.nome',
                'pf.prioridade',
                'pf.cor'
            )
            ->orderBy('pf.nome')
            ->get();
          //  dd($filas);

        return view('painel.fila.configuracao', compact('filas'));
    }

   public function salvarConfiguracao(Request $request)
{
     $idunidade = auth()->user()->idunidade;

    foreach ($request->filas as $fila) {

        PainelFila::where('id', $fila['id'])
            ->whereIn('painel_setoresespecialidades_id', function ($q) use ($idunidade) {
                $q->select('id')
                  ->from('painel_setoresespecialidades')
                  ->where('idunidade', $idunidade);
            })
            ->update([
                'prioridade' => $fila['prioridade'],
                'cor' => !empty($fila['cor']) ? $fila['cor'] : null
            ]);
    }

    return redirect()
        ->back()
        ->with('success', 'Configurações atualizadas com sucesso!');
}
    public function visualizar()
    {
        $idunidade = Auth::user()->idunidade;

        // salva setor vindo do select
        if (request()->has('setor_id')) {
            session(['setor_id' => request('setor_id')]);
        }

        $setorId = session('setor_id');

        $setores = DB::table('painel_setoresespecialidades')
            ->where('ativo', true)
            ->where('idunidade', $idunidade)
            ->get();

        $filas = [];

        if ($setorId) {
            $filas = DB::table('painel_fila_atendimentos as pfa')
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
                ->whereIn('pfa.painel_status_atendimento_id', [1, 2])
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
        }

        return view('painel.fila.visualizar', compact('filas', 'setores', 'setorId'));
    }
}
