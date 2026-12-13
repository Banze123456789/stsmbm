<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Cartao;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResponsavelCartaoService
{
    public function __construct(
        private HistoricoService $historicoService,
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Sincroniza os responsáveis de um cartão.
     *
     * Recebe os IDs dos usuários que deverão ficar responsáveis.
     * Uma lista vazia remove todos os responsáveis.
     */
    public function sincronizar(
        Cartao $cartao,
        array $usuariosIds,
        User $usuario
    ): Cartao {
        return DB::transaction(function () use (
            $cartao,
            $usuariosIds,
            $usuario
        ) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quadro = $cartao->quadro;

            if (!$this->permissaoService->podeVisualizarQuadro($usuario, $quadro)) {
                abort(403, 'Você não possui acesso a este quadro.');
            }

            // O usuário precisa ser gestor deste quadro específico
            // ou possuir a permissão operacional global.
            $podeEditar = $this->permissaoService->podeGerenciarQuadro(
                $usuario,
                $quadro
            ) || $this->permissaoService->podeExecutar(
                $usuario,
                'editar_cartao'
            );

            if (!$podeEditar) {
                abort(403, 'Você não possui permissão para alterar os responsáveis.');
            }

            $usuariosIds = array_values(array_unique(
                array_map('intval', $usuariosIds)
            ));

            if (in_array(0, $usuariosIds, true)) {
                throw ValidationException::withMessages([
                    'responsaveis' => 'Foi informado um usuário inválido.',
                ]);
            }

            if (!empty($usuariosIds)) {
                $usuariosExistentes = User::whereIn('id', $usuariosIds)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                if (count($usuariosExistentes) !== count($usuariosIds)) {
                    throw ValidationException::withMessages([
                        'responsaveis' => 'Um ou mais usuários informados não existem.',
                    ]);
                }
            }

            $responsaveisAnteriores = $cartao->responsaveis()
                ->pluck('usuarios.id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $dadosSincronizacao = [];

            foreach ($usuariosIds as $usuarioId) {
                $dadosSincronizacao[$usuarioId] = [
                    'atribuido_por' => $usuario->id,
                ];
            }

            $cartao->responsaveis()->sync($dadosSincronizacao);

            sort($responsaveisAnteriores);

            $responsaveisNovos = $usuariosIds;
            sort($responsaveisNovos);

            if ($responsaveisAnteriores !== $responsaveisNovos) {
                $this->historicoService->registrar(
                    $cartao,
                    $usuario,
                    'responsaveis',
                    'Responsáveis do cartão atualizados.',
                    [
                        'responsaveis' => $responsaveisAnteriores,
                    ],
                    [
                        'responsaveis' => $responsaveisNovos,
                    ]
                );
            }

            return $cartao->fresh(['coluna', 'responsaveis']);
        });
    }
}
