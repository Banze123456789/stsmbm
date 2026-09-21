<?php

namespace App\Http\Controllers\PainelChamador;
use App\Http\Controllers\Controller;
use App\Models\PainelChamador\PainelGuiche;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Unidade;
use App\Models\PainelChamador\PainelSetorEspecialidade;
use App\Services\SetorService;
use App\Services\GuicheService;

class PainelGuicheController extends Controller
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

      // $dados= PainelGuiche::all();

        $dados = $this->guicheService->queryGuiches();
       

         return view('painel.guiche.index', compact('dados'));

         // return view('painel.guieches.index', ['ghiches' => $guiches ->all()]);    
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
         $setores = $this->setorService->querySetores();

        // dd($setores);

         return view('painel.guiche.create', ['painel_setoresespecialidades' => $setores ->all()]);    
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

    //dd($request);
        PainelGuiche::create([
            'painel_setoresespecialidades_id' => $request->painel_setoresespecialidades_id,
            'nome' => strtoupper($request->nome),
        ]);

      

        $dados = $this->guicheService->queryGuiches();

        return redirect()
            ->route('painelguiche.index', compact('dados'));
        
    }

    /**
     * Display the specified resource.
     */
    public function show(PainelQuiche $painelQuiche)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
     
        $setores = $this->setorService->querySetores();
        $guiches  = $this->guicheService->queryGuiches($id);
       // dd($setores);
        return view('painel.guiche.edit',compact('setores', 'guiches'));    
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $guiche = PainelGuiche::findOrFail($id);
        $guiche->painel_setoresespecialidades_id = $request->painel_setoresespecialidades_id;
        $guiche->nome = strtoupper($request->nome);
        $guiche->save();

        $guiches = $this->setorService->querySetores();
        return redirect()
            ->route('painelguiche.index', compact('guiches'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
       // dd($id);
        $guiche = PainelGuiche::findOrFail($id);

        $guiche->ativo = false;
        $guiche->save();

         $dados = $this->guicheService->queryGuiches();

       // dd($setores);
        return view('painel.guiche.index', compact('dados'));    
    }
}
