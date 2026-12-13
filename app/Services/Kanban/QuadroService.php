<?php

namespace App\Services\Kanban;

use App\Models\Kanban\Equipe;
use App\Models\Kanban\EquipeUsuario;
use App\Models\Kanban\Quadro;
use App\Models\Kanban\QuadroUsuario;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\ValidationException;

class QuadroService
{
    public function __construct(
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria um quadro para uma equipe ou institucional.
     *
     * Administradores globais podem criar quadros para qualquer equipe
     * ou quadros institucionais. Gestores de equipe podem criar quadros
     * somente para equipes nas quais possuem vínculo ativo como gestor.
     *
     * O criador recebe acesso individual de visualização e gerenciamento
     * ao quadro criado.
     */
    public function criar(array $dados, User $usuario): Quadro
    {
        $equipeId = $dados['equipe_id'] ?? null;

        $this->validarPermissaoCriacao($usuario, $equipeId);

        return DB::transaction(function () use ($dados, $usuario, $equipeId) {
            $nome = trim((string) ($dados['nome'] ?? ''));

            if ($nome === '') {
                throw ValidationException::withMessages([
                    'nome' => 'Informe o nome do quadro.',
                ]);
            }

            if ($equipeId !== null) {
                $equipe = Equipe::whereKey($equipeId)
                    ->where('ativo', true)
                    ->first();

                if (!$equipe) {
                    throw ValidationException::withMessages([
                        'equipe_id' => 'A equipe informada não existe ou está inativa.',
                    ]);
                }

                // Revalida o vínculo dentro do fluxo de criação:
                // gestor só pode criar na própria equipe.
                $this->validarPermissaoCriacao($usuario, $equipeId);
            }

            $consultaOrdem = Quadro::query();

            if ($equipeId === null) {
                $consultaOrdem->whereNull('equipe_id');
            } else {
                $consultaOrdem->where('equipe_id', $equipeId);
            }

            $ordem = $consultaOrdem->max('ordem') ?? 0;

            $quadro = Quadro::create([
                'equipe_id' => $equipeId,
                'nome' => $nome,
                'descricao' => $dados['descricao'] ?? null,
                'cor' => $dados['cor'] ?? null,
                'ordem' => $dados['ordem'] ?? ($ordem + 1),
                'ativo' => $dados['ativo'] ?? true,
                'criado_por' => $usuario->id,
                'alterado_por' => $usuario->id,
            ]);

            // Concede acesso individual ao criador.
            // Não habilita visualização global do Kanban.
            QuadroUsuario::updateOrCreate(
                [
                    'quadro_id' => $quadro->id,
                    'usuario_id' => $usuario->id,
                ],
                [
                    'visualizar' => true,
                    'gerenciar' => true,
                    'ativo' => true,
                    'concedido_por' => $usuario->id,
                    'alterado_por' => $usuario->id,
                ]
            );

            return $quadro;
        });
    }

    /**
     * Atualiza os dados de um quadro.
     *
     * Exige gerenciamento individual do quadro
     * ou permissão administrativa global.
     */
    public function atualizar(
        Quadro $quadro,
        array $dados,
        User $usuario
    ): Quadro {
        $this->validarPermissaoNoQuadro($usuario, $quadro);

        return DB::transaction(function () use ($quadro, $dados, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->lockForUpdate()
                ->firstOrFail();

            $camposPermitidos = [
                'nome',
                'descricao',
                'cor',
                'ordem',
                'ativo',
            ];

            $atualizacao = array_intersect_key(
                $dados,
                array_flip($camposPermitidos)
            );

            if (array_key_exists('nome', $atualizacao)) {
                $atualizacao['nome'] = trim(
                    (string) $atualizacao['nome']
                );

                if ($atualizacao['nome'] === '') {
                    throw ValidationException::withMessages([
                        'nome' => 'O nome do quadro não pode ficar vazio.',
                    ]);
                }
            }

            if (empty($atualizacao)) {
                return $quadro->load(['equipe', 'colunas']);
            }

            $atualizacao['alterado_por'] = $usuario->id;

            $quadro->update($atualizacao);

            return $quadro->fresh(['equipe', 'colunas']);
        });
    }

    /**
     * Ativa ou desativa um quadro.
     *
     * Exige gerenciamento individual do quadro
     * ou permissão administrativa global.
     *
     * Os cartões e o histórico são preservados.
     */
    public function alterarStatus(
        Quadro $quadro,
        bool $ativo,
        User $usuario
    ): Quadro {
        $this->validarPermissaoNoQuadro($usuario, $quadro);

        return DB::transaction(function () use ($quadro, $ativo, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quadro->update([
                'ativo' => $ativo,
                'alterado_por' => $usuario->id,
            ]);

            return $quadro->fresh(['equipe', 'colunas']);
        });
    }

    /**
     * Exclui um quadro conforme as regras específicas de exclusão.
     *
     * - Administrador global: pode excluir qualquer quadro.
     * - Gestor de equipe: somente quadro criado por ele na própria equipe,
     *   enquanto mantiver vínculo ativo como gestor.
     * - Quadro com colunas: desativa e preserva todo o conteúdo.
     * - Quadro sem colunas: tenta excluir permanentemente.
     *
     * Retorna "desativado" ou "excluido".
     */
    public function excluir(Quadro $quadro, User $usuario): string
    {
        $this->validarPermissaoExclusao($usuario, $quadro);

        return DB::transaction(function () use ($quadro, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->lockForUpdate()
                ->firstOrFail();

            // A verificação considera todas as colunas, inclusive inativas.
            if ($quadro->colunas()->exists()) {
                $quadro->update([
                    'ativo' => false,
                    'alterado_por' => $usuario->id,
                ]);

                return 'desativado';
            }

            try {
                $quadro->delete();
            } catch (QueryException $exception) {
                // Não força a exclusão de registros dependentes.
                throw ValidationException::withMessages([
                    'quadro' => 'Este quadro possui registros vinculados e não pode ser excluído permanentemente. Nenhum dado foi removido.',
                ]);
            }

            return 'excluido';
        });
    }

    /**
     * Reativa um quadro desativado, preservando seus registros existentes.
     * Somente o administrador global ou o gestor autorizado da equipe pode reativar.
     */
    public function reativar(Quadro $quadro, User $usuario): Quadro
    {
        $this->validarPermissaoExclusao($usuario, $quadro);

        return DB::transaction(function () use ($quadro, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($quadro->ativo) {
                throw ValidationException::withMessages([
                    'quadro' => 'Este quadro já está ativo.',
                ]);
            }

            $quadro->update([
                'ativo' => true,
                'alterado_por' => $usuario->id,
            ]);

            return $quadro->fresh(['equipe', 'colunas']);
        });
    }

    /**
     * Exclusão é mais restrita que o gerenciamento individual do quadro.
     * Acesso individual com gerenciar=true não concede direito de excluir.
     */
    private function validarPermissaoExclusao(
        User $usuario,
        Quadro $quadro
    ): void {
        if ($this->permissaoService->podeExecutar(
            $usuario,
            'gerenciar_quadros'
        )) {
            return;
        }

        if (
            $quadro->equipe_id === null
            || (int) $quadro->criado_por !== (int) $usuario->id
        ) {
            abort(
                403,
                'Você só pode excluir quadros criados por você na sua própria equipe.'
            );
        }

        $ehGestorAtivo = EquipeUsuario::query()
            ->where('usuario_id', $usuario->id)
            ->where('equipe_id', $quadro->equipe_id)
            ->where('perfil', 'gestor')
            ->where('ativo', true)
            ->exists();

        if (!$ehGestorAtivo) {
            abort(
                403,
                'Você não possui vínculo ativo como gestor da equipe deste quadro.'
            );
        }
    }

    /**
     * Administrador global pode criar quadros institucionais ou de qualquer
     * equipe. Gestor comum precisa ter vínculo ativo com perfil "gestor"
     * na equipe escolhida.
     */
    private function validarPermissaoCriacao(
        User $usuario,
        $equipeId
    ): void {
        if ($this->permissaoService->podeExecutar(
            $usuario,
            'gerenciar_quadros'
        )) {
            return;
        }

        if ($equipeId === null) {
            abort(
                403,
                'Gestores de equipe só podem criar quadros vinculados à própria equipe.'
            );
        }

        $ehGestorDaEquipe = EquipeUsuario::query()
            ->where('usuario_id', $usuario->id)
            ->where('equipe_id', $equipeId)
            ->where('perfil', 'gestor')
            ->where('ativo', true)
            ->exists();

        if (!$ehGestorDaEquipe) {
            abort(
                403,
                'Você não possui permissão para criar quadros nesta equipe.'
            );
        }
    }

    /**
     * Verifica se o usuário pode administrar o quadro específico.
     *
     * Aceita gerenciamento individual ou permissão administrativa global.
     */
    private function validarPermissaoNoQuadro(
        User $usuario,
        Quadro $quadro
    ): void {
        $gerenciamentoIndividual =
            $this->permissaoService->podeGerenciarQuadro(
                $usuario,
                $quadro
            );

        $gerenciamentoGlobal =
            $this->permissaoService->podeExecutar(
                $usuario,
                'gerenciar_quadros'
            );

        if (!$gerenciamentoIndividual && !$gerenciamentoGlobal) {
            abort(
                403,
                'Você não possui permissão para gerenciar este quadro.'
            );
        }
    }
}
