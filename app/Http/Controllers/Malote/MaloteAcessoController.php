<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Models\Malote\MaloteUsuarioAcesso;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaloteAcessoController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));
        $status = (string) $request->query('status', 'todos');

        if (!in_array($status, ['todos', 'ativos', 'inativos'], true)) {
            $status = 'todos';
        }

        $acessos = MaloteUsuarioAcesso::query()
            ->with(['usuario.unidade'])
            ->when($status === 'ativos', function ($query) {
                $query->where('ativo', true);
            })
            ->when($status === 'inativos', function ($query) {
                $query->where('ativo', false);
            })
            ->when($busca !== '', function ($query) use ($busca) {
                $query->whereHas('usuario', function ($usuario) use ($busca) {
                    $usuario->where(function ($filtro) use ($busca) {
                        $filtro->where('nome', 'ilike', '%' . $busca . '%')
                            ->orWhere('login', 'ilike', '%' . $busca . '%');
                    });
                });
            })
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        return view('malote.acessos.index', compact('acessos', 'busca', 'status'));
    }

    public function create(): View
    {
        $usuariosComAcesso = MaloteUsuarioAcesso::query()
            ->select('usuario_id');

        $usuarios = User::query()
            ->whereNotIn('id', $usuariosComAcesso)
            ->orderBy('nome')
            ->get(['id', 'nome', 'login', 'idunidade']);

        return view('malote.acessos.create', compact('usuarios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'usuario_id' => [
                'required',
                'integer',
                Rule::exists('usuarios', 'id'),
                Rule::unique('malote_usuarios_acessos', 'usuario_id'),
            ],
            'ativo' => ['nullable', 'boolean'],
            'acesso_geral' => ['nullable', 'boolean'],
            'acesso_transporte_fisico' => ['nullable', 'boolean'],
        ], [
            'usuario_id.required' => 'Selecione um usuário.',
            'usuario_id.exists' => 'O usuário selecionado não existe.',
            'usuario_id.unique' => 'Este usuário já possui um registro de acesso. Reative o acesso pela listagem.',
        ]);

        if (!$request->boolean('ativo') && !$request->boolean('acesso_transporte_fisico')) {
            return back()
                ->withInput()
                ->withErrors(['usuario_id' => 'Selecione ao menos um tipo de acesso: Malote/Protocolos ou Transporte Físico.']);
        }

        $usuarioLogadoId = (int) $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($dados, $usuarioLogadoId) {
            MaloteUsuarioAcesso::create([
                'usuario_id' => (int) $dados['usuario_id'],
                'ativo' => (bool) ($dados['ativo'] ?? false),
                'acesso_geral' => (bool) ($dados['acesso_geral'] ?? false),
                'acesso_transporte_fisico' => (bool) ($dados['acesso_transporte_fisico'] ?? false),
                'concedido_por' => $usuarioLogadoId,
                'alterado_por' => $usuarioLogadoId,
            ]);
        });

        return redirect()
            ->route('malote-acessos.index')
            ->with('success', 'Permissões do usuário cadastradas com sucesso.');
    }

    public function toggle(Request $request, int $id): RedirectResponse
    {
        $acesso = MaloteUsuarioAcesso::query()->findOrFail($id);
        $novoStatus = !$acesso->ativo;

        $acesso->update([
            'ativo' => $novoStatus,
            'alterado_por' => (int) $request->user()->getAuthIdentifier(),
        ]);

        return redirect()
            ->route('malote-acessos.index')
            ->with(
                'success',
                $novoStatus
                    ? 'Acesso do usuário reativado com sucesso.'
                    : 'Acesso do usuário retirado com sucesso.'
            );
    }

    public function toggleAcessoGeral(Request $request, int $id): RedirectResponse
    {
        $acesso = MaloteUsuarioAcesso::query()->findOrFail($id);

        abort_unless($acesso->ativo, 403, 'Não é possível alterar a visualização CTA de um acesso inativo.');

        $novoAcessoGeral = !$acesso->acesso_geral;

        $acesso->update([
            'acesso_geral' => $novoAcessoGeral,
            'alterado_por' => (int) $request->user()->getAuthIdentifier(),
        ]);

        return redirect()
            ->route('malote-acessos.index')
            ->with(
                'success',
                $novoAcessoGeral
                    ? 'Acesso geral CTA liberado. O usuário poderá visualizar todos os setores.'
                    : 'Acesso geral CTA retirado. O usuário ficará limitado aos setores vinculados.'
            );
    }
    public function toggleAcessoTransporteFisico(Request $request, int $id): RedirectResponse
    {
        $acesso = MaloteUsuarioAcesso::query()->findOrFail($id);

        $novoAcesso = !$acesso->acesso_transporte_fisico;

        $acesso->update([
            'acesso_transporte_fisico' => $novoAcesso,
            'alterado_por' => (int) $request->user()->getAuthIdentifier(),
        ]);

        return redirect()
            ->route('malote-acessos.index')
            ->with(
                'success',
                $novoAcesso
                    ? 'Acesso ao Transporte Físico liberado com sucesso.'
                    : 'Acesso ao Transporte Físico retirado com sucesso.'
            );
    }
}
