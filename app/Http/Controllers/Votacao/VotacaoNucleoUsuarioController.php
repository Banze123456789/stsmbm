<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Votacao\VotacaoNucleoUsuario;

class VotacaoNucleoUsuarioController extends Controller
{
    /**
     * Lista os usuários autorizados no Núcleo de Votação.
     */
    public function index()
    {
        $usuarios = DB::table('votacao_nucleo_usuarios as vn')
            ->join(
                'usuarios as u',
                'u.id',
                '=',
                'vn.usuarios_id'
            )
            ->leftJoin(
                'colaboradores as c',
                'c.id_colab',
                '=',
                'u.id_colab'
            )
            ->leftJoin(
                'unidades as un',
                'un.idunidade',
                '=',
                'u.idunidade'
            )
            ->leftJoin(
                'usuarios as uc',
                'uc.id',
                '=',
                'vn.created_by'
            )
            ->select(
                'vn.id',
                'vn.ativo',
                'vn.created_at',
                'vn.updated_at',
                'u.nome as usuario',
                'c.cpf as cpf',
                'un.unidade as unidade',
                'uc.nome as cadastrado_por'
            )
            ->orderBy('u.nome')
            ->get();

        return view(
            'votacao.nucleo.index',
            compact('usuarios')
        );
    }

    /**
     * Formulário para adicionar usuário ao Núcleo.
     */
    public function create()
    {
        $usuarios = User::where(
                'ativo',
                true
            )
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('votacao_nucleo_usuarios as vn')
                    ->whereColumn(
                        'vn.usuarios_id',
                        'usuarios.id'
                    );
            })
            ->orderBy('nome')
            ->get();

        return view(
            'votacao.nucleo.create',
            compact('usuarios')
        );
    }

    /**
     * Salva uma nova permissão.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuarios_id' => 'required|exists:usuarios,id',
            'ativo' => 'required|boolean',
        ]);

        $existe = VotacaoNucleoUsuario::where(
            'usuarios_id',
            $request->usuarios_id
        )->exists();

        if ($existe) {
            return redirect()
                ->back()
                ->withInput()
                ->with(
                    'error',
                    'Usuário já possui permissão no Núcleo de Votação.'
                );
        }

        VotacaoNucleoUsuario::create([
            'usuarios_id' => $request->usuarios_id,
            'ativo' => $request->ativo,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('votacao-nucleo-usuarios.index')
            ->with(
                'success',
                'Usuário adicionado ao Núcleo de Votação com sucesso.'
            );
    }

    /**
     * Ativa ou desativa uma permissão.
     */
    public function status($id)
    {
        $registro = DB::table('votacao_nucleo_usuarios')
            ->where('id', $id)
            ->first();

        if (!$registro) {
            return response()->json([
                'success' => false,
                'erro' => 'Permissão não encontrada.',
            ], 404);
        }

        $novoStatus = !$registro->ativo;

        DB::table('votacao_nucleo_usuarios')
            ->where('id', $id)
            ->update([
                'ativo' => $novoStatus,
                'updated_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
            'ativo' => $novoStatus,
        ]);
    }
}
