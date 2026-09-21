<?php

namespace App\Http\Controllers\TransportesAdminCentral;

use App\Http\Controllers\Controller;
use App\Models\Transportes\TransportesUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TransportesUsuarioController extends Controller
{
    /**
     * Lista os usuários autorizados no Administrador de Transportes.
     */
    public function index()
    {
        $usuarios = DB::table('transportes_usuarios as tu')
            ->join(
                'usuarios as u',
                'u.id',
                '=',
                'tu.usuarios_id'
            )
            ->leftJoin(
                'unidades as un',
                'un.idunidade',
                '=',
                'u.idunidade'
            )
            ->select(
                'tu.id',
                'tu.usuarios_id',
                'tu.ativo',
                'tu.created_at',
                'tu.updated_at',
                'u.nome',
                'u.login as cpf',
                'u.idunidade',
                'un.unidade'
            )
            ->orderBy('u.nome')
            ->get();

        return view(
            'transportes-admin-central.permissao.index',
            compact('usuarios')
        );
    }

    /**
     * Exibe o formulário para adicionar um usuário.
     */
    public function create()
    {
        $usuarios = DB::table('usuarios as u')
            ->leftJoin(
                'unidades as un',
                'un.idunidade',
                '=',
                'u.idunidade'
            )
            ->where(
                'u.ativo',
                true
            )
            ->select(
                'u.id',
                'u.nome',
                'u.login as cpf',
                'u.idunidade',
                'un.unidade'
            )
            ->orderBy('u.nome')
            ->get();

        return view(
            'transportes-admin-central.permissao.create',
            compact('usuarios')
        );
    }

    /**
     * Salva um novo usuário autorizado.
     */
    public function store(Request $request)
    {
        $request->validate([
            'usuarios_id' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
        ], [
            'usuarios_id.required' => 'Selecione um usuário.',
            'usuarios_id.exists' => 'O usuário selecionado não existe.',
        ]);

        $existe = TransportesUsuario::where(
            'usuarios_id',
            $request->usuarios_id
        )->exists();

        if ($existe) {

            return redirect()
                ->route('transportes.permissao.index')
                ->with(
                    'error',
                    'Este usuário já possui cadastro no Administrador de Transportes.'
                );
        }

        TransportesUsuario::create([
            'usuarios_id' => $request->usuarios_id,
            'ativo' => true,
            'created_by' => Auth::id(),
            'updated_by' => Auth::id(),
        ]);

        return redirect()
            ->route('transportes.permissao.index')
            ->with(
                'success',
                'Usuário autorizado com sucesso.'
            );
    }

    /**
     * Ativa ou desativa o acesso do usuário.
     */
    public function status($id)
    {
        $usuario = TransportesUsuario::findOrFail($id);

        $usuario->ativo = !$usuario->ativo;
        $usuario->updated_by = Auth::id();

        $usuario->save();

        return redirect()
            ->route('transportes.permissao.index')
            ->with(
                'success',
                $usuario->ativo
                    ? 'Acesso ativado com sucesso.'
                    : 'Acesso desativado com sucesso.'
            );
    }
}