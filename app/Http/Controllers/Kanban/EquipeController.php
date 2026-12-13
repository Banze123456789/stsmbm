<?php
namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\Equipe;
use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\QuadroUsuario;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class EquipeController extends KanbanController
{
    public function index()
    {
        $equipes = $this->possuiVisualizacaoGlobal()
            ? Equipe::withCount('usuariosAtivos')
                ->orderBy('nome')
                ->paginate(20)
            : Equipe::whereHas('usuarios', function ($query) {
                $query->where('usuarios.id', $this->usuario()->id)
                    ->wherePivot('ativo', true);
            })
                ->withCount('usuariosAtivos')
                ->orderBy('nome')
                ->paginate(20);

        return view('kanban.equipes.index', compact('equipes'));
    }

    public function create()
    {
        $this->autorizar('gerenciar_equipes');

        return view('kanban.equipes.create');
    }

    public function store(Request $request)
    {
        $this->autorizar('gerenciar_equipes');

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string'],
            'ativo' => ['nullable', 'boolean'],
        ]);

        $equipe = Equipe::create([
            'nome' => trim($dados['nome']),
            'descricao' => $dados['descricao'] ?? null,
            'ativo' => $dados['ativo'] ?? true,
            'criado_por' => $this->usuario()->id,
        ]);

        return redirect()->route('kanban.equipes.show', $equipe)
            ->with('success', 'Equipe criada com sucesso.');
    }

    public function show(Request $request, Equipe $equipe)
    {
        $this->autorizarVisualizacaoEquipe((int) $equipe->id);

        $termo = trim((string) $request->query('busca', ''));
        $cpfBusca = preg_replace('/\D+/', '', $termo);

        $aplicarBusca = function ($query) use ($termo, $cpfBusca) {
            if ($termo === '') {
                return;
            }

            $query->where(function ($filtro) use ($termo, $cpfBusca) {
                $filtro->where('usuarios.nome', 'ilike', '%' . $termo . '%');

                if ($cpfBusca !== '') {
                    $filtro->orWhereRaw(
                        "regexp_replace(COALESCE(usuarios.login, ''), '[^0-9]', '', 'g') LIKE ?",
                        ['%' . $cpfBusca . '%']
                    );
                } else {
                    $filtro->orWhere('usuarios.login', 'ilike', '%' . $termo . '%');
                }
            });
        };

        $usuariosAtivosQuery = $equipe->usuarios()
            ->wherePivot('ativo', true);

        $aplicarBusca($usuariosAtivosQuery);

        $usuariosAtivos = $usuariosAtivosQuery
            ->orderBy('usuarios.nome')
            ->paginate(15, ['usuarios.*'], 'ativos')
            ->appends($request->query());

        $historicoQuery = $equipe->usuarios()
            ->wherePivot('ativo', false);

        $aplicarBusca($historicoQuery);

        $historico = $historicoQuery
            ->orderBy('usuarios.nome')
            ->paginate(15, ['usuarios.*'], 'inativos')
            ->appends($request->query());

        $equipe->load('quadros');

        return view('kanban.equipes.show', compact(
            'equipe',
            'usuariosAtivos',
            'historico',
            'termo'
        ));
    }

    public function edit(Equipe $equipe)
    {
        $this->autorizar('gerenciar_equipes');

        return view('kanban.equipes.edit', compact('equipe'));
    }

    public function update(Request $request, Equipe $equipe)
    {
        $this->autorizar('gerenciar_equipes');

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:150'],
            'descricao' => ['nullable', 'string'],
            'ativo' => ['required', 'boolean'],
        ]);

        $equipe->update([
            'nome' => trim($dados['nome']),
            'descricao' => $dados['descricao'] ?? null,
            'ativo' => $dados['ativo'],
            'alterado_por' => $this->usuario()->id,
        ]);

        return redirect()->route('kanban.equipes.show', $equipe)
            ->with('success', 'Equipe atualizada com sucesso.');
    }

    public function destroy(Equipe $equipe)
    {
        $this->autorizar('gerenciar_equipes');

        abort_if(
            $equipe->quadros()->exists(),
            422,
            'Não é possível excluir uma equipe que possui quadros vinculados.'
        );

        $equipe->delete();

        return redirect()->route('kanban.equipes.index')
            ->with('success', 'Equipe excluída com sucesso.');
    }

    public function adicionarUsuario(Request $request, Equipe $equipe)
    {
        $this->autorizar('gerenciar_usuarios');

        $dados = $request->validate([
            'cpf' => ['required', 'string', 'max:20'],
            'perfil' => ['required', Rule::in(['membro', 'gestor'])],
        ]);

        $cpf = preg_replace('/\D+/', '', $dados['cpf']);

        if (strlen($cpf) !== 11) {
            return back()
                ->withErrors(['cpf' => 'Informe um CPF válido com 11 números.'])
                ->withInput();
        }

        $usuario = DB::table('usuarios')
            ->whereRaw("regexp_replace(login, '[^0-9]', '', 'g') = ?", [$cpf])
            ->first(['id']);

        if (!$usuario) {
            return back()
                ->withErrors(['cpf' => 'Nenhum profissional foi encontrado com esse CPF no SIS20.'])
                ->withInput();
        }

        EquipeUsuario::updateOrCreate(
            [
                'equipe_id' => $equipe->id,
                'usuario_id' => $usuario->id,
            ],
            [
                'perfil' => $dados['perfil'],
                'ativo' => true,
                'adicionado_por' => $this->usuario()->id,
            ]
        );

        return back()->with('success', 'Profissional vinculado/atualizado na equipe com sucesso.');
    }

    public function alterarStatusUsuario(Request $request, Equipe $equipe, int $usuario)
    {
        $this->autorizar('gerenciar_usuarios');

        $dados = $request->validate([
            'ativo' => ['required', 'boolean'],
        ]);

        $vinculo = EquipeUsuario::where('equipe_id', $equipe->id)
            ->where('usuario_id', $usuario)
            ->firstOrFail();

        DB::transaction(function () use ($vinculo, $dados, $equipe, $usuario) {
            $vinculo->update([
                'ativo' => $dados['ativo'],
            ]);

            // Na reativação, recupera as permissões que foram
            // suspensas anteriormente pela rotina antiga.
            if ($dados['ativo']) {
                $this->reativarAcessosQuadrosDaEquipe($equipe, $usuario);
            }

            // Importante:
            // Ao suspender o vínculo, NÃO desativamos mais
            // as autorizações individuais dos quadros.
            // O vínculo inativo já impede o acesso à equipe.
        });

        return back()->with(
            'success',
            $dados['ativo']
                ? 'Vínculo reativado e autorizações anteriores dos quadros restauradas.'
                : 'Vínculo suspenso. As autorizações individuais foram preservadas.'
        );
    }

    public function removerUsuario(Equipe $equipe, int $usuario)
    {
        $this->autorizar('gerenciar_usuarios');

        $vinculo = EquipeUsuario::where('equipe_id', $equipe->id)
            ->where('usuario_id', $usuario)
            ->firstOrFail();

        $vinculo->update([
            'ativo' => false,
        ]);

        return back()->with(
            'success',
            'Vínculo suspenso. As autorizações individuais dos quadros foram preservadas.'
        );
    }

    /**
     * Restaura as autorizações individuais que foram desativadas
     * pela rotina antiga ao suspender o vínculo com a equipe.
     */
    private function reativarAcessosQuadrosDaEquipe(Equipe $equipe, int $usuarioId): void
    {
        QuadroUsuario::query()
            ->where('usuario_id', $usuarioId)
            ->where('ativo', false)
            ->where(function ($query) {
                $query->where('visualizar', true)
                    ->orWhere('gerenciar', true);
            })
            ->whereHas('quadro', function ($query) use ($equipe) {
                $query->where('equipe_id', $equipe->id);
            })
            ->update([
                'ativo' => true,
                'alterado_por' => $this->usuario()->id,
            ]);
    }
}
