<?php
namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\UsuarioAcesso;
use App\Models\User;
use Illuminate\Http\Request;

class PermissaoKanbanController extends KanbanController
{
    private const PERMISSOES = [
        'acesso_global',
        'criar_cartao',
        'editar_cartao',
        'movimentar_cartao',
        'excluir_cartao',
        'gerenciar_equipes',
        'gerenciar_quadros',
        'gerenciar_usuarios',
        'gerenciar_colunas',
        'visualizar_relatorios',
    ];

    public function index(Request $request)
    {
        $busca = trim((string) $request->input('busca', ''));

        $usuarios = User::query()
            ->leftJoin('kanban_usuarios_acessos as ka', 'ka.usuario_id', '=', 'usuarios.id')
            ->select([
                'usuarios.id',
                'usuarios.nome',
                'usuarios.login',
                'ka.ativo as kanban_ativo',
                'ka.acesso_global',
                'ka.visualizar',
                'ka.gerenciar_usuarios',
            ])
            ->when($busca !== '', function ($query) use ($busca) {
                $query->where(function ($filtro) use ($busca) {
                    $filtro->where('usuarios.nome', 'ilike', '%' . $busca . '%')
                        ->orWhere('usuarios.login', 'ilike', '%' . $busca . '%');
                });
            })
            ->orderBy('usuarios.nome')
            ->paginate(30)
            ->withQueryString();

        return view('kanban.permissoes.index', compact('usuarios', 'busca'));
    }

    public function edit(User $usuario)
    {
        $acesso = UsuarioAcesso::firstOrNew([
            'usuario_id' => $usuario->id,
        ]);

        return view('kanban.permissoes.edit', compact('usuario', 'acesso'));
    }

    public function update(Request $request, User $usuario)
    {
        $regras = [];

        foreach (self::PERMISSOES as $permissao) {
            $regras[$permissao] = ['sometimes', 'boolean'];
        }

        $regras['ativo'] = ['required', 'boolean'];

        $dados = $request->validate($regras);

        $valores = [];

        foreach (self::PERMISSOES as $permissao) {
            $valores[$permissao] = (bool) ($dados[$permissao] ?? false);
        }

        /*
         * A visualização global não será mais configurada
         * por um checkbox independente.
         *
         * O campo visualizar será mantido no banco por
         * compatibilidade com o PermissaoKanbanService.
         */
        $valores['visualizar'] = $valores['acesso_global'];

        $existente = UsuarioAcesso::where('usuario_id', $usuario->id)->first();

        UsuarioAcesso::updateOrCreate(
            ['usuario_id' => $usuario->id],
            $valores + [
                'ativo' => (bool) $dados['ativo'],
                'concedido_por' => $existente?->concedido_por ?? $this->usuario()->id,
                'alterado_por' => $this->usuario()->id,
            ]
        );

        return redirect()
            ->route('kanban.permissoes.index')
            ->with('success', 'Permissões atualizadas para ' . $usuario->nome . '.');
    }
}
