<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Models\Malote\CtaSetorRecebimento;
use App\Models\Malote\MaloteUsuarioAcesso;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CtaSetorRecebimentoController extends Controller
{
    public function index(Request $request): View
    {
        $busca = trim((string) $request->input('busca', ''));
        $status = (string) $request->input('status', 'ativos');

        $consulta = CtaSetorRecebimento::query()
            ->with(['usuarios' => function ($query) {
                $query->orderBy('nome');
            }])
            ->withCount('usuarios');

        if ($busca !== '') {
            $consulta->where(function ($query) use ($busca) {
                $query->where('nome', 'ilike', '%' . $busca . '%')
                    ->orWhere('email', 'ilike', '%' . $busca . '%');
            });
        }

        if ($status === 'ativos') {
            $consulta->where('ativo', true);
        } elseif ($status === 'inativos') {
            $consulta->where('ativo', false);
        } else {
            $status = 'todos';
        }

        $setores = $consulta
            ->orderBy('nome')
            ->paginate(15)
            ->withQueryString();

        $acessosGerais = MaloteUsuarioAcesso::query()
            ->with('usuario')
            ->where('ativo', true)
            ->where('acesso_geral', true)
            ->orderBy('id')
            ->get();

        return view('malote.setores.index', compact(
            'setores',
            'busca',
            'status',
            'acessosGerais'
        ));
    }

    public function buscarUsuariosAcessoGeral(Request $request): JsonResponse
    {
        $termo = trim((string) $request->query('q', ''));

        if (mb_strlen($termo) < 2) {
            return response()->json([]);
        }

        $cpfBusca = preg_replace('/[^0-9]/', '', $termo);

        $usuarios = User::query()
            ->leftJoin('colaboradores as col', 'col.id_colab', '=', 'usuarios.id_colab')
            ->whereNotIn('usuarios.id', function ($query) {
                $query->select('usuario_id')
                    ->from('malote_usuarios_acessos')
                    ->where('ativo', true)
                    ->where('acesso_geral', true);
            })
            ->where(function ($query) use ($termo, $cpfBusca) {
                $query->where('usuarios.nome', 'ilike', '%' . $termo . '%')
                    ->orWhere('col.cpf', 'ilike', '%' . $termo . '%');

                if ($cpfBusca !== '') {
                    $query->orWhereRaw(
                        "regexp_replace(coalesce(col.cpf, ''), '[^0-9]', '', 'g') LIKE ?",
                        ['%' . $cpfBusca . '%']
                    );
                }
            })
            ->orderBy('usuarios.nome')
            ->limit(20)
            ->get([
                'usuarios.id',
                'usuarios.nome',
                'col.cpf',
            ]);

        return response()->json($usuarios->map(function ($usuario) {
            return [
                'id' => $usuario->id,
                'nome' => $usuario->nome,
                'cpf' => $usuario->cpf,
            ];
        })->values());
    }

    public function create(): View
    {
        $setor = new CtaSetorRecebimento();
        $usuarios = $this->usuariosDisponiveis();

        return view('malote.setores.form', compact('setor', 'usuarios'));
    }

    public function store(Request $request): RedirectResponse
    {
        $dados = $this->validar($request);

        DB::transaction(function () use ($dados, $request) {
            $setor = CtaSetorRecebimento::create([
                'nome' => $dados['nome'],
                'descricao' => $dados['descricao'] ?? null,
                'email' => $dados['email'] ?? null,
                'ativo' => $request->boolean('ativo'),
                'created_by' => $request->user()->id,
                'updated_by' => $request->user()->id,
            ]);

            $setor->usuarios()->sync($dados['usuarios'] ?? []);
        });

        return redirect()
            ->route('malote-setores.index')
            ->with('success', 'Setor e usuários vinculados cadastrados com sucesso.');
    }

    public function edit(int $id): View
    {
        $setor = CtaSetorRecebimento::query()
            ->with('usuarios')
            ->findOrFail($id);

        $usuarios = $this->usuariosDisponiveis();
        $usuariosSelecionados = $setor->usuarios
            ->pluck('id')
            ->map(fn ($usuarioId) => (int) $usuarioId)
            ->all();

        return view('malote.setores.form', compact(
            'setor',
            'usuarios',
            'usuariosSelecionados'
        ));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $setor = CtaSetorRecebimento::findOrFail($id);
        $dados = $this->validar($request);

        DB::transaction(function () use ($setor, $dados, $request) {
            $setor->update([
                'nome' => $dados['nome'],
                'descricao' => $dados['descricao'] ?? null,
                'email' => $dados['email'] ?? null,
                'ativo' => $request->boolean('ativo'),
                'updated_by' => $request->user()->id,
            ]);

            $setor->usuarios()->sync($dados['usuarios'] ?? []);
        });

        return redirect()
            ->route('malote-setores.index')
            ->with('success', 'Cadastro do setor atualizado com sucesso.');
    }

    public function toggle(int $id): RedirectResponse
    {
        $setor = CtaSetorRecebimento::findOrFail($id);

        $setor->update([
            'ativo' => ! $setor->ativo,
            'updated_by' => auth()->id(),
        ]);

        return redirect()
            ->route('malote-setores.index')
            ->with('success', 'Situação do setor atualizada com sucesso.');
    }

    public function concederAcessoGeral(Request $request): RedirectResponse
    {
        $dados = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
        ], [
            'usuario_id.required' => 'Selecione um usuário para conceder acesso geral.',
            'usuario_id.exists' => 'O usuário selecionado não foi encontrado.',
        ]);

        $acesso = MaloteUsuarioAcesso::firstOrNew([
            'usuario_id' => $dados['usuario_id'],
        ]);

        if (!$acesso->exists) {
            $acesso->concedido_por = $request->user()->id;
        }

        $acesso->ativo = true;
        $acesso->acesso_geral = true;
        $acesso->alterado_por = $request->user()->id;
        $acesso->save();

        return redirect()
            ->route('malote-setores.index')
            ->with('success', 'Acesso geral CTA concedido com sucesso.');
    }

    public function revogarAcessoGeral(int $id): RedirectResponse
    {
        $acesso = MaloteUsuarioAcesso::query()
            ->where('acesso_geral', true)
            ->findOrFail($id);

        $acesso->update([
            'acesso_geral' => false,
            'alterado_por' => auth()->id(),
        ]);

        return redirect()
            ->route('malote-setores.index')
            ->with('success', 'Acesso geral CTA removido. Os vínculos do usuário com os setores foram preservados.');
    }

    private function usuariosDisponiveis()
    {
        return User::query()
            ->orderBy('nome')
            ->get([
                'id',
                'nome',
                'login',
                'email',
                'email_copia',
            ]);
    }

    private function validar(Request $request): array
    {
        return $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'descricao' => ['nullable', 'string'],
            'email' => ['nullable', 'email', 'max:254'],
            'ativo' => ['nullable', 'boolean'],
            'usuarios' => ['nullable', 'array'],
            'usuarios.*' => ['integer', 'distinct', 'exists:usuarios,id'],
        ], [
            'nome.required' => 'Informe o nome do setor.',
            'nome.max' => 'O nome do setor deve ter no máximo 120 caracteres.',
            'email.email' => 'Informe um e-mail institucional válido.',
            'usuarios.*.exists' => 'Um dos funcionários selecionados não foi encontrado.',
        ]);
    }
}
