<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Cartao;
use App\Models\Kanban\Comentario;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ComentarioService
{
    public function __construct(
        private HistoricoService $historicoService,
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria um comentário no cartão.
     */
    public function criar(
        Cartao $cartao,
        string $comentario,
        User $usuario
    ): Comentario {
        return DB::transaction(function () use (
            $cartao,
            $comentario,
            $usuario
        ) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarAcesso($cartao, $usuario);

            $comentario = trim($comentario);

            if ($comentario === '') {
                throw ValidationException::withMessages([
                    'comentario' => 'Digite o conteúdo do comentário.',
                ]);
            }

            $registro = Comentario::create([
                'cartao_id' => $cartao->id,
                'usuario_id' => $usuario->id,
                'comentario' => $comentario,
            ]);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'comentario_criado',
                'Comentário adicionado ao cartão.'
            );

            return $registro->load('usuario');
        });
    }

    /**
     * Atualiza um comentário existente.
     */
    public function atualizar(
        Comentario $comentario,
        string $novoComentario,
        User $usuario
    ): Comentario {
        return DB::transaction(function () use (
            $comentario,
            $novoComentario,
            $usuario
        ) {
            $comentario = Comentario::whereKey($comentario->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $comentario->cartao;

            $this->validarAcesso($cartao, $usuario);

            $novoComentario = trim($novoComentario);

            if ($novoComentario === '') {
                throw ValidationException::withMessages([
                    'comentario' => 'O comentário não pode ficar vazio.',
                ]);
            }

            $anterior = $comentario->comentario;

            if ($anterior === $novoComentario) {
                return $comentario->load('usuario');
            }

            $comentario->update([
                'comentario' => $novoComentario,
                'editado_em' => now(),
            ]);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'comentario_editado',
                'Comentário editado.',
                [
                    'comentario' => $anterior,
                ],
                [
                    'comentario' => $novoComentario,
                ]
            );

            return $comentario->fresh('usuario');
        });
    }

    /**
     * Exclui um comentário.
     *
     * A exclusão é lógica, preservando o registro no banco.
     */
    public function excluir(
        Comentario $comentario,
        User $usuario
    ): void {
        DB::transaction(function () use ($comentario, $usuario) {
            $comentario = Comentario::whereKey($comentario->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $comentario->cartao;

            $this->validarAcesso($cartao, $usuario);

            $comentario->delete();

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'comentario_excluido',
                'Comentário removido do cartão.'
            );
        });
    }

    /**
     * Valida o acesso ao quadro e a permissão de edição.
     */
    private function validarAcesso(
        Cartao $cartao,
        User $usuario
    ): void {
        if (!$this->permissaoService->podeVisualizarQuadro(
            $usuario,
            $cartao->quadro
        )) {
            abort(403, 'Você não possui acesso a este quadro.');
        }

        if (!$this->permissaoService->podeExecutar(
            $usuario,
            'editar_cartao'
        )) {
            abort(403, 'Você não possui permissão para comentar neste cartão.');
        }
    }
}
