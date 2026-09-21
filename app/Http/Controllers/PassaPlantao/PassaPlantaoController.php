<?php

namespace App\Http\Controllers\PassaPlantao;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PassaPlantao\PassaPlantao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\PassaPlantao\PassaplantaoPrioridade;
use App\Models\Unidade;
use App\Models\PassaPlantao\PassaplantaoLeitura;
use Illuminate\Support\Str;
use App\Events\PassaPlantaoAtualizados;

class PassaPlantaoController extends Controller
{

    public function index()
    {
        $lidos = PassaplantaoLeitura::where('usuario_id', auth()->id())
            ->pluck('passaplantao_id')
            ->toArray();


        $registros = DB::table('passaplantao as p')

            ->join('unidades as u', 'u.idunidade', '=', 'p.idunidade')

            ->join('usuarios as us', 'us.id', '=', 'p.usuarios_id')

            ->join('passaplantao_prioridade as pr', 'pr.id', '=', 'p.passaplantao_prioridade_id')

            ->where('p.ativo', true)

            ->where('u.os', '=', 'cejam')

            ->where('u.apagado', '=', 0)

            ->whereNotIn('p.id', $lidos)

            ->select(
                'p.*',
                'u.unidade',
                'us.nome as usuario',
                'pr.prioridade as prioridade'
            )

            ->get();


        return view(
            'passaplantao.index',
            compact('registros', 'lidos')
        );
    }


    public function create()
    {

            $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade', 'asc')
            ->get();


        $prioridades = PassaplantaoPrioridade::where('ativo', true)

            ->orderBy('id')

            ->get();


        return view(
            'passaplantao.create',
            compact(
                'unidades',
                'prioridades'
            )
        );
    }



    public function store(Request $request)
    {

        $request->validate([

            'idunidade' => 'required',

            'passaplantao_prioridade_id' => 'required|exists:passaplantao_prioridade,id',

            'descricao' => 'required',

            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120'

        ]);



        $foto = null;



        if ($request->hasFile('foto')) {


            $arquivo = $request->file('foto');


            $nomeArquivo = Str::uuid()
                .'.'
                .$arquivo->getClientOriginalExtension();



            $foto = $arquivo->storeAs(

                'passaplantao',

                $nomeArquivo,

                'public'

            );

        }



        $registro = PassaPlantao::create([

            'usuarios_id' => auth()->id(),

            'idunidade' => $request->idunidade,

            'passaplantao_prioridade_id' => $request->passaplantao_prioridade_id,

            'descricao' => $request->descricao,

            'foto' => $foto,

            'ativo' => true

        ]);


        event(
            new PassaPlantaoAtualizados(
                (int) $registro->idunidade
            )
        );



        return redirect()

            ->route('passaplantao.index')

            ->with(
                'success',
                'Registro salvo com sucesso.'
            );
    }



    public function show($id)
    {

        $registro = DB::table('passaplantao as p')

            ->join('unidades as u', 'u.idunidade', '=', 'p.idunidade')

            ->join('usuarios as us', 'us.id', '=', 'p.usuarios_id')

            ->join('passaplantao_prioridade as pr', 'pr.id', '=', 'p.passaplantao_prioridade_id')

            ->where('p.id', $id)

            ->select(

                'p.*',

                'u.unidade',

                'us.nome as usuario',

                'pr.prioridade as prioridade'

            )

            ->first();


        return view(
            'passaplantao.show',
            compact('registro')
        );
    }



    public function destroy($id)
    {

        $registro = PassaPlantao::findOrFail($id);



        if ($registro->usuarios_id != auth()->id()) {

            abort(
                403,
                'Você não tem permissão para excluir este registro.'
            );

        }



        if (\Carbon\Carbon::parse($registro->created_at)->diffInDays(now()) > 30) {

            abort(
                403,
                'Este registro só pode ser excluído em até 30 dias.'
            );

        }



        $registro->update([

            'ativo' => false

        ]);


        event(
            new PassaPlantaoAtualizados(
                (int) $registro->idunidade
            )
        );


        return redirect()

            ->route('passaplantao.index')

            ->with(
                'success',
                'Registro excluído com sucesso.'
            );
    }




    public function marcarComoLido($id)
    {

        PassaplantaoLeitura::updateOrCreate(

            [

                'passaplantao_id' => $id,

                'usuario_id' => auth()->id()

            ],

            [

                'lido_em' => now()

            ]

        );



        return response()->json([

            'success' => true

        ]);
    }




    public function pesquisa(Request $request)
    {


        /*
        |--------------------------------------------------------------------------
        | Analistas que já tiveram permissão no Passa Plantão
        | Inclui ativos e inativos para manter histórico
        |--------------------------------------------------------------------------
        */

        $usuarios = DB::table('usuarios as u')

            ->join(
                'passaplantao_usuarios as pp',
                'pp.usuarios_id',
                '=',
                'u.id'
            )

            ->select(

                'u.id',

                'u.nome'

            )

            ->distinct()

            ->orderBy('u.nome')

            ->get();




          $unidades = Unidade::where('apagado', 0)
            ->where('os', 'cejam')
            ->orderBy('unidade', 'asc')
            ->get();



        $registros = collect();



        $filtrou = $request->filled('unidade')
            || $request->filled('descricao')
            || $request->filled('usuario')
            || $request->filled('data_inicio')
            || $request->filled('data_fim');




        if ($filtrou) {


            $query = DB::table('passaplantao as p')

                ->join(
                    'unidades as u',
                    'u.idunidade',
                    '=',
                    'p.idunidade'
                )

                ->join(
                    'usuarios as us',
                    'us.id',
                    '=',
                    'p.usuarios_id'
                )

                ->where(
                    'p.ativo',
                    true
                );



            if ($request->filled('data_inicio')) {

                $query->whereDate(
                    'p.created_at',
                    '>=',
                    $request->data_inicio
                );

            }



            if ($request->filled('data_fim')) {

                $query->whereDate(
                    'p.created_at',
                    '<=',
                    $request->data_fim
                );

            }



            if ($request->filled('usuario')) {

                $query->where(
                    'p.usuarios_id',
                    $request->usuario
                );

            }



            if ($request->filled('descricao')) {

                $query->where(
                    'p.descricao',
                    'ilike',
                    '%'.$request->descricao.'%'
                );

            }



            if ($request->filled('unidade')) {

                $query->where(
                    'u.unidade',
                    'ilike',
                    '%'.$request->unidade.'%'
                );

            }




            $registros = $query

                ->select(

                    'p.*',

                    'u.unidade',

                    'us.nome as usuario'

                )

                ->orderByDesc('p.id')

                ->get();

        }



        return view(

            'passaplantao.pesquisa',

            compact(

                'registros',

                'unidades',

                'usuarios'

            )

        );

    }

}