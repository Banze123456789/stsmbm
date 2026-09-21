<?php

namespace App\Http\Controllers\PassaPlantao;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\PasssaPlantao\PassaPlantaoUsuario;



class PassaplantaoUsuarioController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $usuarios = DB::table('passaplantao_usuarios as pp')

            ->join('usuarios as u', 'u.id', '=', 'pp.usuarios_id')

            ->leftJoin('usuarios as uc', 'uc.id', '=', 'pp.created_by')

            ->select(
                'pp.id',
                'pp.ativo',
                'pp.created_at',
                'pp.updated_at',

                'u.nome as usuario',

                'uc.nome as cadastrado_por'
            )

            ->orderBy('u.nome')

            ->get();


        return view(
            'passaplantao.permissao.index',
            compact('usuarios')
        );
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $usuarios = DB::table('usuarios as u')

            ->where('u.ativo', true)

            ->whereNotExists(function ($query) {

                $query->select(DB::raw(1))

                    ->from('passaplantao_usuarios as pu')

                    ->whereColumn(
                        'pu.usuarios_id',
                        'u.id'
                    );

            })

            ->select(
                'u.id',
                'u.nome'
            )

            ->orderBy('u.nome')

            ->get();


        return view(
            'passaplantao.permissao.create',
            compact('usuarios')
        );
    }
    /**
     * Store a newly created resource in storage.
     */

    public function store(Request $request)
    {
        $request->validate([
            'usuarios_id' => 'required|exists:usuarios,id',
            'ativo' => 'required|boolean'
        ]);


        DB::table('passaplantao_usuarios')->insert([

            'usuarios_id' => $request->usuarios_id,

            'ativo' => $request->ativo,

            'created_by' => auth()->id(),

            'updated_by' => auth()->id(),

            'created_at' => now(),

            'updated_at' => now()

        ]);


        return redirect()
            ->route('passaplantao-usuarios.index')
            ->with('success','Usuário autorizado com sucesso.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
   public function edit($id)
    {
        $registro = PassaPlantaoUsuario::findOrFail($id);

        $usuarios = DB::table('usuarios as u')
            ->join('colaboradores as c', 'c.id_colab', '=', 'u.id_colab')
            ->where('c.codigo', 212405)
            ->orderBy('u.nome')
            ->select('u.id', 'u.nome')
            ->get();

        return view(
            'passaplantao.permissao.edit',
            compact('registro', 'usuarios')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'usuarios_id' => 'required|exists:usuarios,id',
            'ativo' => 'required|boolean',
        ]);

        $registro = PassaPlantaoUsuario::findOrFail($id);

        $registro->update([
            'usuarios_id' => $request->usuarios_id,
            'ativo' => $request->ativo,
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('passaplantao-usuarios.index')
            ->with('success', 'Registro atualizado com sucesso.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
   public function toggle($id)
    {
        $registro = PassaPlantaoUsuario::findOrFail($id);

        $registro->update([
            'ativo'      => !$registro->ativo,
            'updated_by' => auth()->id(),
        ]);

        return back()->with(
            'success',
            $registro->ativo
                ? 'Usuário ativado com sucesso.'
                : 'Usuário desativado com sucesso.'
        );
    }
    public function status($id)
    {
        $usuario = DB::table('passaplantao_usuarios')
            ->where('id', $id)
            ->first();


        if (!$usuario) {

            return response()->json([
                'erro' => 'Usuário não encontrado'
            ],404);

        }


        DB::table('passaplantao_usuarios')
            ->where('id',$id)
            ->update([

                'ativo' => !$usuario->ativo,

                'updated_by' => auth()->id(),

                'updated_at' => now()

            ]);


        return response()->json([
            'success'=>true
        ]);
    }
}
