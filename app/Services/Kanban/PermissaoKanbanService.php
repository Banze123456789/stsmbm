<?php

namespace App\Services\Kanban;

use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\Quadro;
use App\Models\Kanban\QuadroUsuario;
use App\Models\Kanban\UsuarioAcesso;
use App\Models\User;

class PermissaoKanbanService
{
    /**
     * Retorna o acesso geral ativo do usuário.
     *
     * Sem esse registro ativo, o usuário não pode acessar
     * o Kanban, mesmo que possua concessões individuais.
     */
    public function acessoAtivo(User $usuario): ?UsuarioAcesso
    {
        return UsuarioAcesso::where('usuario_id', $usuario->id)
            ->where('ativo', true)
            ->first();
    }

    /**
     * Verifica se o usuário possui visualização global.
     */
    public function possuiVisualizacaoGlobal(User $usuario): bool
    {
        $acesso = $this->acessoAtivo($usuario);

        return $acesso !== null
            && $acesso->possuiVisualizacaoGlobal();
    }

    /**
     * Verifica se o usuário possui vínculo ativo com uma equipe.
     */
    public function possuiVinculoAtivoNaEquipe(User $usuario, int $equipeId): bool
    {
        return EquipeUsuario::where('usuario_id', $usuario->id)
            ->where('equipe_id', $equipeId)
            ->where('ativo', true)
            ->exists();
    }

    /**
     * Verifica se o usuário pertence a uma equipe.
     */
    public function pertenceEquipe(User $usuario, int $equipeId): bool
    {
        if ($this->acessoAtivo($usuario) === null) {
            return false;
        }

        return $this->possuiVinculoAtivoNaEquipe($usuario, $equipeId);
    }

    /**
     * Verifica se existe um bloqueio geral explícito para o usuário.
     *
     * A ausência de registro geral não bloqueia uma concessão individual.
     * Já um registro existente com ativo=false bloqueia o Kanban por completo.
     */
    public function acessoGeralBloqueado(User $usuario): bool
    {
        $acessoGeral = UsuarioAcesso::where('usuario_id', $usuario->id)->first();

        return $acessoGeral !== null && !(bool) $acessoGeral->ativo;
    }

    /**
     * Verifica se o usuário pode visualizar um quadro.
     *
     * O bloqueio geral explícito prevalece sobre qualquer concessão.
     * A visualização global mantém acesso a todos os quadros.
     * Para concessões individuais em quadros vinculados a uma equipe,
     * exige também vínculo ativo do usuário com a equipe do quadro.
     */
    public function podeVisualizarQuadro(User $usuario, Quadro $quadro): bool
    {
        if ($this->acessoGeralBloqueado($usuario)) {
            return false;
        }

        $acesso = $this->acessoAtivo($usuario);

        // A visualização global continua permitindo consultar todos os quadros.
        if ($acesso !== null && $acesso->possuiVisualizacaoGlobal()) {
            return true;
        }

        // Quadro vinculado a uma equipe exige vínculo ativo nessa equipe.
        // Isso impede que uma autorização individual antiga mantenha o acesso
        // depois que o vínculo do profissional com a equipe for desativado.
        if (
            $quadro->equipe_id !== null
            && !$this->possuiVinculoAtivoNaEquipe($usuario, (int) $quadro->equipe_id)
        ) {
            return false;
        }

        return QuadroUsuario::where('quadro_id', $quadro->id)
            ->where('usuario_id', $usuario->id)
            ->where('ativo', true)
            ->where(function ($query) {
                $query->where('visualizar', true)
                    ->orWhere('gerenciar', true);
            })
            ->exists();
    }

    /**
     * Verifica se o usuário pode gerenciar um quadro específico.
     *
     * O gerenciamento individual mantém a exigência de vínculo ativo
     * com a equipe do quadro, quando o quadro possuir equipe.
     */
    public function podeGerenciarQuadro(User $usuario, Quadro $quadro): bool
    {
        if ($this->acessoGeralBloqueado($usuario)) {
            return false;
        }

        if (
            $quadro->equipe_id !== null
            && !$this->possuiVinculoAtivoNaEquipe($usuario, (int) $quadro->equipe_id)
        ) {
            return false;
        }

        return QuadroUsuario::where('quadro_id', $quadro->id)
            ->where('usuario_id', $usuario->id)
            ->where('ativo', true)
            ->where('gerenciar', true)
            ->exists();
    }

    /**
     * Verifica permissões operacionais globais.
     *
     * Essas permissões somente são válidas quando:
     * - O acesso geral está ativo.
     * - O acesso_global está habilitado.
     * - A permissão solicitada está habilitada.
     */
    public function podeExecutar(User $usuario, string $permissao): bool
    {
        $permissoesPermitidas = [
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

        if (!in_array($permissao, $permissoesPermitidas, true)) {
            return false;
        }

        $acesso = $this->acessoAtivo($usuario);

        if ($acesso === null) {
            return false;
        }

        if (!(bool) $acesso->acesso_global) {
            return false;
        }

        return (bool) $acesso->getAttribute($permissao);
    }
}
