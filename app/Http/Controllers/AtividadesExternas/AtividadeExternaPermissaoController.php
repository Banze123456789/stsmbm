<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExternaPermissao;
use App\Models\User;
use Illuminate\Http\Request;

class AtividadeExternaPermissaoController extends Controller
{
    /**
     * Lista os usuários que possuem permissão
     * para acessar o Administrador de Atividades Externas.
     */
    public function index(Request $request)
    {
        $busca = trim($request->input('busca', ''));

        $permissoes = AtividadeExternaPermissao::query()
            ->join(
                'usuarios',
                'usuarios.id',
                '=',
                'atividades_externas_permissoes.idusuario'
            )
            ->select(
                'atividades_externas_permissoes.*',
                'usuarios.nome',
                'usuarios.login',
                'usuarios.email',
                'usuarios.idunidade'
            )
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($q) use ($busca) {
                    $q->where('usuarios.nome', 'ILIKE', '%' . $busca . '%')
                        ->orWhere('usuarios.login', 'ILIKE', '%' . $busca . '%')
                        ->orWhere('usuarios.email', 'ILIKE', '%' . $busca . '%');
                });
            })
            ->orderBy('usuarios.nome')
            ->paginate(20)
            ->withQueryString();

        return view(
            'atividades_externas.permissao.index',
            compact('permissoes', 'busca')
        );
    }

    /**
     * Tela para conceder acesso a um usuário.
     */
    public function create()
    {
        $usuarios = User::query()
            ->orderBy('nome')
            ->get([
                'id',
                'nome',
                'login',
                'email',
                'idunidade',
            ]);

        return view(
            'atividades_externas.permissao.create',
            compact('usuarios')
        );
    }

    /**
     * Concede acesso ao Administrador de Atividades Externas.
     */
    public function store(Request $request)
    {
        $request->validate([
            'idusuario' => [
                'required',
                'integer',
                'exists:usuarios,id',
            ],
        ], [
            'idusuario.required' => 'Selecione um usuário.',
            'idusuario.integer' => 'Usuário inválido.',
            'idusuario.exists' => 'O usuário selecionado não existe.',
        ]);

        $permissao = AtividadeExternaPermissao::where(
            'idusuario',
            $request->idusuario
        )->first();

        if ($permissao) {
            $permissao->ativo = true;
            $permissao->save();

            return redirect()
                ->route('atividades_externas.permissao.index')
                ->with('success', 'Acesso do usuário reativado com sucesso.');
        }

        AtividadeExternaPermissao::create([
            'idusuario' => $request->idusuario,
            'ativo' => true,
        ]);

        return redirect()
            ->route('atividades_externas.permissao.index')
            ->with('success', 'Acesso concedido com sucesso.');
    }

    /**
     * Ativa uma permissão.
     */
    public function ativar($permissao)
    {
        $permissao = AtividadeExternaPermissao::findOrFail($permissao);

        $permissao->ativo = true;
        $permissao->save();

        return redirect()
            ->route('atividades_externas.permissao.index')
            ->with('success', 'Permissão ativada com sucesso.');
    }

    /**
     * Desativa uma permissão.
     */
    public function desativar($permissao)
    {
        $permissao = AtividadeExternaPermissao::findOrFail($permissao);

        $permissao->ativo = false;
        $permissao->save();

        return redirect()
            ->route('atividades_externas.permissao.index')
            ->with('success', 'Permissão desativada com sucesso.');
    }

    /**
     * Exclui o registro da permissão.
     */
    public function destroy($permissao)
    {
        $permissao = AtividadeExternaPermissao::findOrFail($permissao);

        $permissao->delete();

        return redirect()
            ->route('atividades_externas.permissao.index')
            ->with('success', 'Permissão removida com sucesso.');
    }
}
