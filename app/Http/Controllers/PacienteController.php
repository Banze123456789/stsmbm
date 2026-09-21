<?php

namespace App\Http\Controllers;

use App\Models\Paciente;
use App\Models\Operadora;
use App\Models\Siaracacor;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PacienteController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function buscapaciente(){
        //dd('fdsafas');

             return view('paciente.index');  
   
   
    }

    
    public function retornobuscapaciente(Request $request){
       
             $busca = $request->valor;

      //  $query = Paciente::query();

           // dd($busca->valor);
            if (is_numeric($busca) && strlen($busca) > 11 ) {

               // $pacientes = Paciente::where('cartaosus', 'ilike', '%' . $busca . '%')->get();
              //  dd(1);
               $pacientes = Paciente::join('unidades', 'pacientes.idunidade', '=', 'unidades.idunidade')
                 ->where('pacientes.cartaosus', 'ILIKE', "%{$busca}%")
                ->select('pacientes.*', 'unidades.unidade') // ajuste os campos conforme necessário
                ->get();

            } else if(!is_numeric ($busca)){
               // $pacientes = Paciente::where('paciente', 'ilike', '%' . $busca . '%')->get();
              //  dd(2);
               $pacientes = Paciente::join('unidades', 'pacientes.idunidade', '=', 'unidades.idunidade')
                ->where('pacientes.paciente', 'ilike', '%' . $busca . '%')
                ->select('pacientes.*', 'unidades.unidade') // ajuste os campos conforme necessário
                ->get();
            }
             if (strlen($busca) <= 11 && is_numeric($busca)) {
               // $pacientes = Paciente::where('cpf', 'ilike', '%' . $busca . '%')->get();

               $pacientes = Paciente::join('unidades', 'pacientes.idunidade', '=', 'unidades.idunidade')
                ->where('pacientes.cpf', 'ilike', '%' . $busca . '%')
                ->select('pacientes.*', 'unidades.unidade') // ajuste os campos conforme necessário
                ->get();
                //  dd(3);
            } 
          
        

             return view('paciente.index', compact('pacientes'));

        
        
    }



    public function index($request)
    {

        // dd($request);
      
        // $pacientes = Paciente::where('apagado', 0)
        //                  ->orderBy('paciente', 'desc')
        //                  ->paginate(100);

       // return view('paciente.index', compact('pacientes'));  
          
    }

    /**
     * Show the form for creating a new resource.
     */
public function create(Request $request)
{
    $operadoras = Operadora::orderBy('operadora')->get();

    $siaracacors = Siaracacor::orderBy('siaracacordc')->get();

    $return = $request->get('return');

    return view(
        'paciente.create',
        compact(
            'operadoras',
            'siaracacors',
            'return'
        )
    );
}
    /**
     * Store a newly created resource in storage.
     */
public function store(Request $request)
{
    $request->validate([
        'cpf' => [
            'nullable',
            Rule::unique('pacientes', 'cpf')
        ],
    ], [
        'cpf.unique' => 'Já existe um paciente cadastrado com este CPF.'
    ]);


    $dados = $request->except([
        '_token',
        'return'
    ]);


    $dados['idsisconfig'] = Auth::user()->idsisconfig;


    if(empty($dados['idunidade'])) {

        $dados['idunidade'] = Auth::user()->idunidade;

    }


    $paciente = Paciente::create($dados);



    if($request->filled('return')) {

        return redirect(
            $request->return . '?idpaciente=' . $paciente->idpaciente
        )->with(
            'success',
            'Paciente cadastrado com sucesso!'
        );

    }


    return redirect()
        ->route('buscapaciente')
        ->with(
            'success',
            'Paciente cadastrado com sucesso!'
        );
}

    /**
     * Display the specified resource.
     */
    public function show(Paciente $paciente)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
 public function edit(Request $request, Paciente $paciente)
{
    $paciente = Paciente::leftJoin(
            'unidades',
            'pacientes.idunidade',
            '=',
            'unidades.idunidade'
        )
        ->leftJoin(
            'siaracacor',
            'pacientes.siaracacorid',
            '=',
            'siaracacor.siaracacorid'
        )
        ->leftJoin(
            'operadoras',
            'pacientes.idoperadora',
            '=',
            'operadoras.idoperadora'
        )
        ->where(
            'pacientes.idpaciente',
            $paciente->idpaciente
        )
        ->select(
            'pacientes.*',
            'unidades.unidade as unidade'
        )
        ->first();

    $operadoras = Operadora::orderBy('operadora')->get();

    $siaracacors = Siaracacor::orderBy('siaracacordc')->get();

    $return = $request->get('return');

    return view(
        'paciente.edit',
        compact(
            'paciente',
            'operadoras',
            'siaracacors',
            'return'
        )
    );
}
    /**
     * Update the specified resource in storage.
     */
public function update(Request $request, Paciente $paciente)
{
    $request->validate([
        'cpf' => [
            'nullable',
            Rule::unique('pacientes', 'cpf')->ignore(
                $paciente->idpaciente,
                'idpaciente'
            )
        ],
    ], [
        'cpf.unique' => 'Já existe um paciente cadastrado com este CPF.'
    ]);

    $paciente->update(
        $request->except([
            '_token',
            '_method',
            'unidade'
        ])
    );

    $paciente->refresh();

    if ($request->filled('return')) {

        return redirect()->route(
            $request->return,
            [
                'idpaciente' => $paciente->idpaciente
            ]
        )->with(
            'success',
            'Paciente atualizado com sucesso!'
        );

    }

    return redirect()
        ->route('buscapaciente')
        ->with(
            'success',
            'Paciente atualizado com sucesso!'
        );
}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Paciente $paciente)
    {
        //
    }

    public function buscarunidade(Request $request){

        $term = $request->get('term');

        $unidades = DB::table('unidades')
        ->where('unidade', 'ILIKE', '%' . $term . '%') // PostgreSQL
        ->limit(10)
        ->get();

        $dados = [];

        foreach ($unidades as $u) {
            $dados[] = [
                'label' => $u->unidade, // o que aparece na lista
                'value' => $u->unidade, // o que preenche o input
                'id' => $u->idunidade       // opcional
            ];
        }

        return response()->json($dados);

        }
    public function pesquisar(Request $request)
    {
        $busca = trim($request->get('q'));

        $pacientes = Paciente::query()
            ->select(
                'idpaciente',
                'paciente',
                'cartaosus',
                'cpf',
                'datanascimento',
                'sexo'
            )
            ->when($busca, function ($query) use ($busca) {

                if (is_numeric($busca) && strlen($busca) > 11) {

                    $query->where('cartaosus', 'ILIKE', "%{$busca}%");

                } elseif (is_numeric($busca)) {

                    $query->where('cpf', 'ILIKE', "%{$busca}%");

                } else {

                    $query->where('paciente', 'ILIKE', "%{$busca}%");

                }

            })
            ->orderBy('paciente')
            ->limit(20)
            ->get();

       return response()->json(
    $pacientes->map(function ($paciente) {

        return [

            'id' => $paciente->idpaciente,

            'text' => $paciente->paciente,

            'paciente' => $paciente->paciente,

            'sus' => $paciente->cartaosus,

            'cpf' => $paciente->cpf,

            'sexo' => $paciente->sexo,

            'datanascimento' => $paciente->datanascimento,

        ];

    })
);
    }

    public function buscarJson($id)
{
    $paciente = Paciente::findOrFail($id);

    return response()->json([

        'id' => $paciente->idpaciente,

        'paciente' => $paciente->paciente,

        'sus' => $paciente->cartaosus,

        'cpf' => $paciente->cpf,

        'sexo' => $paciente->sexo,

        'datanascimento' => $paciente->datanascimento,

    ]);
}


}
