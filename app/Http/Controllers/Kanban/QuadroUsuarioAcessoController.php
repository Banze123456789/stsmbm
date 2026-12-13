<?php

namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\Quadro;
use App\Models\Kanban\QuadroUsuario;
use App\Models\User;
use App\Services\Kanban\PermissaoKanbanService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuadroUsuarioAcessoController extends KanbanController
{
    /**
     * Autoriza a administração dos acessos individuais do quadro.
     *
     * Administradores globais com permissão operacional de gerenciamento
     * podem administrar qualquer quadro. Na ausência dessa permissão,
     * somente o gestor ativo da equipe proprietária pode administrar
     * os acessos dos quadros daquela equipe.
     *
     * Uma concessão individual de gerenciar=true não permite repassar
     * permissões a terceiros.
     */
    private function autorizarGerenciamentoAcessos(Quadro $quadro): void
    {
        $usuario = $this->usuario();

        $permissaoService = app(PermissaoKanbanService::class);

        // Administração global: exige acesso global ativo e permissão específica.
        if (
            $permissaoService->podeExecutar($usuario, 'gerenciar_usuarios')
            || $permissaoService->podeExecutar($usuario, 'gerenciar_quadros')
        ) {
            return;
        }

        // Quadros institucionais não possuem equipe proprietária.
        abort_unless(
            $quadro->equipe_id,
            403,
            'Este quadro não possui equipe proprietária responsável pelos acessos.'
        );

        // Gestão local: somente gestor ativo da equipe proprietária.
        $ehGestorResponsavel = EquipeUsuario::query()
            ->where('equipe_id', $quadro->equipe_id)
            ->where('usuario_id', $usuario->id)
            ->where('perfil', 'gestor')
            ->where('ativo', true)
            ->exists();

        abort_unless(
            $ehGestorResponsavel,
            403,
            'Somente o gestor responsável pela equipe proprietária ou um administrador global autorizado pode administrar os acessos deste quadro.'
        );
    }

    public function index(Quadro $quadro)
    {
        $this->autorizarGerenciamentoAcessos($quadro);

        $quadro->load('equipe');

        $acessos = QuadroUsuario::with([
            'usuario.unidade',
            'concedidoPor',
            'alteradoPor',
        ])
            ->where('quadro_id', $quadro->id)
            ->orderByDesc('ativo')
            ->orderBy('id')
            ->paginate(30);

        return view(
            'kanban.quadros.acessos',
            compact('quadro', 'acessos')
        );
    }

    public function store(Request $request, Quadro $quadro)
    {
        $this->autorizarGerenciamentoAcessos($quadro);

        $dados = $request->validate([
            'cpf' => ['required', 'string', 'max:30'],
            'visualizar' => ['nullable', 'boolean'],
            'gerenciar' => ['nullable', 'boolean'],
        ]);

        $cpf = preg_replace('/\D+/', '', $dados['cpf']);

        if (strlen($cpf) !== 11) {
            return back()
                ->withErrors([
                    'cpf' => 'Informe um CPF com 11 números.',
                ])
                ->withInput();
        }

        $usuario = User::query()
            ->whereRaw(
                "regexp_replace(login, '[^0-9]', '', 'g') = ?",
                [$cpf]
            )
            ->first();

        if (!$usuario) {
            return back()
                ->withErrors([
                    'cpf' => 'Não foi encontrado profissional com esse CPF.',
                ])
                ->withInput();
        }

        $visualizar = $request->boolean('visualizar');
        $gerenciar = $request->boolean('gerenciar');

        if (!$visualizar && !$gerenciar) {
            return back()
                ->withErrors([
                    'visualizar' => 'Selecione ao menos uma permissão.',
                ])
                ->withInput();
        }

        DB::transaction(function () use (
            $quadro,
            $usuario,
            $visualizar,
            $gerenciar
        ) {
            $acesso = QuadroUsuario::firstOrNew([
                'quadro_id' => $quadro->id,
                'usuario_id' => $usuario->id,
            ]);

            $novoAcesso = !$acesso->exists;

            $acesso->visualizar = $visualizar;
            $acesso->gerenciar = $gerenciar;
            $acesso->ativo = true;

            // Mantém o responsável pela concessão original.
            if ($novoAcesso || !$acesso->concedido_por) {
                $acesso->concedido_por = auth()->id();
            }

            $acesso->alterado_por = auth()->id();
            $acesso->save();
        });

        return redirect()
            ->route('kanban.quadros.acessos.index', $quadro)
            ->with('success', 'Acesso concedido ou atualizado com sucesso.');
    }

  public function update(Request $request, Quadro $quadro, QuadroUsuario $acesso)
{
    $this->autorizarGerenciamentoAcessos($quadro);

    abort_unless((int) $acesso->quadro_id === (int) $quadro->id, 404);

    // Reativação: preserva as permissões existentes.
    if ($request->input('acao') === 'reativar') {
        abort_unless(
            !$acesso->ativo,
            422,
            'Este acesso já está ativo.'
        );

        abort_unless(
            $acesso->visualizar || $acesso->gerenciar,
            422,
            'Este acesso não possui permissões cadastradas. Conceda o acesso novamente.'
        );

        $acesso->update([
            'ativo' => true,
            'alterado_por' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'Acesso reativado com sucesso.'
        );
    }

    $dados = $request->validate([
        'visualizar' => ['required', 'boolean'],
        'gerenciar' => ['required', 'boolean'],
        'ativo' => ['required', 'boolean'],
    ]);

    if (
        !$dados['visualizar']
        && !$dados['gerenciar']
        && $dados['ativo']
    ) {
        return back()->withErrors([
            'visualizar' => 'Um acesso ativo precisa ter ao menos uma permissão.',
        ]);
    }

    $acesso->update([
        ...$dados,
        'alterado_por' => auth()->id(),
    ]);

    return back()->with('success', 'Permissões atualizadas com sucesso.');
}

    public function destroy(Quadro $quadro, QuadroUsuario $acesso)
    {
        $this->autorizarGerenciamentoAcessos($quadro);

        abort_unless(
            (int) $acesso->quadro_id === (int) $quadro->id,
            404
        );

        // Suspende sem excluir o registro, preservando a auditoria.
        $acesso->update([
            'ativo' => false,
            'alterado_por' => auth()->id(),
        ]);

        return back()->with(
            'success',
            'Acesso suspenso. O registro foi preservado.'
        );
    }
}
