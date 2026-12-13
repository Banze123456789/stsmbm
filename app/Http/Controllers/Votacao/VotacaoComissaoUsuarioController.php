<?php

namespace App\Http\Controllers\Votacao;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Votacao\VotacaoComissaoUsuario;

class VotacaoComissaoUsuarioController extends Controller
{
    /**
     * Lista os usuários da Comissão de Votação.
     */
    public function index()
    {
        $usuarios = DB::table('votacao_comissao_usuarios as vc')
            ->join('usuarios as u', 'u.id', '=', 'vc.usuarios_id')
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
                'vc.created_by'
            )
            ->leftJoin(
                'colaboradores as c',
                'c.id_colab',
                '=',
                'u.id_colab'
            )
            ->select(
                'vc.id',
                'c.cpf as cpf',
                'vc.ativo',
                'vc.created_at',
                'vc.updated_at',
                'u.nome as usuario',
                'un.unidade as unidade',
                'uc.nome as cadastrado_por'
            )
            ->orderBy('u.nome')
            ->get();

        return view(
            'votacao.comissao.index',
            compact('usuarios')
        );
    }

    /**
     * Formulário para adicionar usuário à Comissão.
     */
    public function create()
    {
        $usuarios = User::with([
                'unidade',
                'colaborador',
            ])
            ->where('ativo', true)
            ->whereNotExists(function ($query) {

                $query->select(DB::raw(1))
                    ->from('votacao_comissao_usuarios as vc')
                    ->whereColumn(
                        'vc.usuarios_id',
                        'usuarios.id'
                    );

            })
            ->orderBy('nome')
            ->get();

        return view(
            'votacao.comissao.create',
            compact('usuarios')
        );
    }

    /**
     * Salva um novo membro da Comissão.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuarios_id' => 'required|exists:usuarios,id',
            'ativo' => 'required|boolean',
        ]);

        DB::table('votacao_comissao_usuarios')->insert([
            'usuarios_id' => $request->usuarios_id,
            'ativo' => $request->ativo,
            'created_by' => auth()->id(),
            'updated_by' => auth()->id(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()
            ->route('votacao-comissao-usuarios.index')
            ->with(
                'success',
                'Usuário adicionado à Comissão de Votação com sucesso.'
            );
    }

    /**
     * Ativa ou desativa um membro da Comissão.
     */
    public function status($id)
    {
        $usuario = DB::table('votacao_comissao_usuarios')
            ->where('id', $id)
            ->first();

        if (!$usuario) {

            return response()->json([
                'erro' => 'Usuário não encontrado.',
            ], 404);

        }

        DB::table('votacao_comissao_usuarios')
            ->where('id', $id)
            ->update([
                'ativo' => !$usuario->ativo,
                'updated_by' => auth()->id(),
                'updated_at' => now(),
            ]);

        return response()->json([
            'success' => true,
        ]);
    }

    /**
     * Ativa ou desativa um membro da Comissão.
     */
    public function toggle($id)
    {
        $registro = VotacaoComissaoUsuario::findOrFail($id);

        $registro->update([
            'ativo' => !$registro->ativo,
            'updated_by' => auth()->id(),
        ]);

        return back()->with(
            'success',
            $registro->ativo
                ? 'Usuário ativado com sucesso.'
                : 'Usuário desativado com sucesso.'
        );
    }
}