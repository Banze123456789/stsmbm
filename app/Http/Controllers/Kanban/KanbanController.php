<?php
namespace App\Http\Controllers\Kanban;

use App\Http\Controllers\Controller;
use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\Quadro;
use App\Models\User;
use App\Services\Kanban\PermissaoKanbanService;

abstract class KanbanController extends Controller
{
    protected function usuario(): User
    {
        return auth()->user();
    }

    /**
     * Verifica uma permissão operacional geral do módulo.
     */
    protected function autorizar(string $permissao): void
    {
        abort_unless(
            app(PermissaoKanbanService::class)->podeExecutar(
                $this->usuario(),
                $permissao
            ),
            403,
            'Você não possui permissão para executar esta ação no Kanban.'
        );
    }

    /**
     * Verifica se o usuário possui visualização global.
     */
    protected function possuiVisualizacaoGlobal(): bool
    {
        return app(PermissaoKanbanService::class)
            ->possuiVisualizacaoGlobal($this->usuario());
    }

    /**
     * Verifica se possui visualização institucional.
     */
    protected function possuiVisualizacaoInstitucional(): bool
    {
        $acesso = app(PermissaoKanbanService::class)
            ->acessoAtivo($this->usuario());

        return $acesso !== null && (bool) $acesso->visualizar;
    }

    /**
     * Retorna os IDs das equipes com vínculo ativo.
     */
    protected function equipesIdsDoUsuario(): array
    {
        return EquipeUsuario::query()
            ->where('usuario_id', $this->usuario()->id)
            ->where('ativo', true)
            ->pluck('equipe_id')
            ->map(fn ($id) => (int) $id)
            ->all();
    }

    protected function usuarioPertenceEquipe(int $equipeId): bool
    {
        return app(PermissaoKanbanService::class)
            ->pertenceEquipe($this->usuario(), $equipeId);
    }

    /**
     * Centraliza a autorização de visualização do quadro.
     */
    protected function autorizarVisualizacaoQuadro(Quadro $quadro): void
    {
        abort_unless(
            app(PermissaoKanbanService::class)->podeVisualizarQuadro(
                $this->usuario(),
                $quadro
            ),
            403,
            'Você não possui acesso a este quadro.'
        );
    }

    /**
     * Para administrar a configuração do quadro:
     * - aceita autorização individual de gerenciamento daquele quadro;
     * - ou permissão administrativa geral do módulo.
     *
     * Para outras operações, mantém a exigência da permissão operacional.
     */
  
protected function autorizarEdicaoQuadro(
    Quadro $quadro,
    string $permissao
): void {
    $this->autorizarVisualizacaoQuadro($quadro);

    $service = app(PermissaoKanbanService::class);

    // Gerenciar um quadro individualmente permite executar
    // operações administrativas e operacionais somente nele.
    if ($service->podeGerenciarQuadro($this->usuario(), $quadro)) {
        return;
    }

    // Sem gerenciamento individual, exige a permissão
    // operacional correspondente no acesso geral ao Kanban.
    $this->autorizar($permissao);
}


    /**
     * Verifica o acesso à equipe.
     */
    protected function autorizarVisualizacaoEquipe(int $equipeId): void
    {
        abort_unless(
            $this->possuiVisualizacaoGlobal()
                || $this->usuarioPertenceEquipe($equipeId),
            403,
            'Você não possui acesso a esta equipe.'
        );
    }
}
