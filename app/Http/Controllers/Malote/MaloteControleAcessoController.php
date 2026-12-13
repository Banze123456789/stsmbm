<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Models\Malote\MaloteControleAcesso;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaloteControleAcessoController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->query('busca', ''));

        $acessos = MaloteControleAcesso::query()
            ->with(['usuario.unidade', 'concedidoPor', 'alteradoPor'])
            ->when($busca !== '', function ($query) use ($busca) {
                $query->whereHas('usuario', function ($usuario) use ($busca) {
                    $usuario->where(function ($filtro) use ($busca) {
                        $filtro->where('nome', 'ilike', '%' . $busca . '%')
                            ->orWhere('login', 'ilike', '%' . $busca . '%');
                    });
                });
            })
            ->orderBy('id')
            ->paginate(25)
            ->withQueryString();

        $usuariosDisponiveis = User::query()
            ->whereNotIn('id', MaloteControleAcesso::query()->select('usuario_id'))
            ->orderBy('nome')
            ->get(['id', 'nome', 'login']);

        return view('malote.controle-acesso.index', compact('acessos', 'busca', 'usuariosDisponiveis'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'usuario_id' => ['required', 'integer', Rule::exists('usuarios', 'id'), Rule::unique('malote_controle_acessos', 'usuario_id')],
            'acesso_administrativo' => ['nullable', 'boolean'],
            'acesso_transporte_fisico' => ['nullable', 'boolean'],
        ], [
            'usuario_id.required' => 'Selecione um usuário.',
            'usuario_id.exists' => 'O usuário selecionado não existe.',
            'usuario_id.unique' => 'Este usuário já está cadastrado neste controle.',
        ]);

        if (!$request->boolean('acesso_administrativo') && !$request->boolean('acesso_transporte_fisico')) {
            return back()->withInput()->withErrors(['usuario_id' => 'Marque pelo menos uma das duas permissões.']);
        }

        $actorId = (int) $request->user()->getAuthIdentifier();

        DB::transaction(function () use ($dados, $request, $actorId) {
            MaloteControleAcesso::create([
                'usuario_id' => (int) $dados['usuario_id'],
                'acesso_administrativo' => $request->boolean('acesso_administrativo'),
                'acesso_transporte_fisico' => $request->boolean('acesso_transporte_fisico'),
                'concedido_por' => $actorId,
                'alterado_por' => $actorId,
            ]);
        });

        return redirect()->route('malote-controle-acesso.index')->with('success', 'Acessos administrativos cadastrados.');
    }

    public function toggleAdministrativo(Request $request, int $id): RedirectResponse
    {
        return $this->alternar($request, $id, 'acesso_administrativo', 'Acesso administrativo do Malote');
    }

    public function toggleTransporteFisico(Request $request, int $id): RedirectResponse
    {
        return $this->alternar($request, $id, 'acesso_transporte_fisico', 'Acesso ao Transporte Físico');
    }

    private function alternar(Request $request, int $id, string $campo, string $descricao): RedirectResponse
    {
        $acesso = MaloteControleAcesso::query()->findOrFail($id);
        $novoValor = !$acesso->{$campo};
        $acesso->update([
            $campo => $novoValor,
            'alterado_por' => (int) $request->user()->getAuthIdentifier(),
        ]);

        return redirect()->route('malote-controle-acesso.index')->with(
            'success', $descricao . ($novoValor ? ' liberado.' : ' retirado.')
        );
    }
}
