<?php

namespace App\Http\Controllers\PainelChamador;

use App\Http\Controllers\Controller;
use App\Models\PainelChamador\PainelSetorEspecialidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\Unidade;
use App\Services\SetorService;
use App\Services\UnidadeService;

class PainelSetorEspecialidadeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    protected $setorService;
    protected $unidadeService;

    public function __construct(SetorService $setorService, UnidadeService $unidadeService)
    {
        $this->setorService = $setorService;
         $this->unidadeService = $unidadeService;
    }



    public function index()
    {
     
        $setores = $this->setorService->querySetores();
        
      //  dd($setores);
        return view('painel.setores.index', ['setores' => $setores ->all()]);    
    }

    public function create()
    {
            $unidades=  $this->unidadeService->queryUnidade();

            return view('painel.setores.create', ['unidades' => $unidades ->all()]);    

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

     //  dd($request);
        PainelSetorEspecialidade::create([
        'idunidade' => $request->idunidade,
        'nome' => strtoupper($request->nome),
        ]);

        $setores = $this->setorService->querySetores();

      

        return redirect()
            ->route('painelsetor.index');
            }







    /**
     * Display the specified resource.
     */
    public function show(PainelSetorEspecialidade $painelSetorEspecialidade){
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
      
        $setor = $this->setorService->querySetores($id);
        $unidades=  $this->unidadeService->queryUnidade();
      
        //dd($setor);
        return view('painel.setores.edit', compact('unidades', 'setor'));    
    }

    /**
     * Update the specified resource in storage.
     */
   public function update(Request $request, $id)
    {
        $setor = PainelSetorEspecialidade::findOrFail($id);

        $setor->idunidade = $request->idunidade;
        $setor->nome = strtoupper($request->nome);
        $setor->save();

        $setores = $this->setorService->querySetores();
        return redirect()
            ->route('painelsetor.index', compact('setores'));
           
        }

    /**
     * Remove the specified resource from storage.
     */
 //  public function destroy(PainelSetorEspecialidade $painelSetorEspecialidade)
    public function destroy( $id)
    {

       // dd($id);
        $setor = PainelSetorEspecialidade::findOrFail($id);

        $setor->ativo = false;
        $setor->save();

         $setores = $this->setorService->querySetores();

       // dd($setores);
        return view('painel.setores.index', ['setores' => $setores ->all()]);    
    }

  
}
