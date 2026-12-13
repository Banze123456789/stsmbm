<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Cartao;
use App\Models\Kanban\Coluna;
use App\Models\Kanban\Quadro;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CartaoService
{
    public function __construct(
        private HistoricoService $historicoService,
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria um cartão em uma coluna do quadro informado.
     */
    public function criar(array $dados, User $usuario): Cartao
    {
        return DB::transaction(function () use ($dados, $usuario) {
            $quadro = Quadro::findOrFail($dados['quadro_id']);

            $coluna = Coluna::where('id', $dados['coluna_id'])
                ->where('quadro_id', $quadro->id)
                ->where('ativo', true)
                ->firstOrFail();

            $this->validarAcesso($usuario, $quadro, 'criar_cartao');

            $ordem = Cartao::where('coluna_id', $coluna->id)
                ->max('ordem') ?? 0;

            $cartao = Cartao::create([
                'quadro_id' => $quadro->id,
                'coluna_id' => $coluna->id,
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'prioridade' => $dados['prioridade'] ?? null,
                'status' => $dados['status'] ?? null,
                'ordem' => $ordem + 1,
                'data_inicio' => $dados['data_inicio'] ?? null,
                'data_vencimento' => $dados['data_vencimento'] ?? null,
                'criado_por' => $usuario->id,
                'alterado_por' => $usuario->id,
            ]);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'criacao',
                'Cartão criado.'
            );

            return $cartao->load(['coluna', 'responsaveis']);
        });
    }

    /**
     * Atualiza os dados de um cartão.
     */
    public function atualizar(
        Cartao $cartao,
        array $dados,
        User $usuario
    ): Cartao {
        return DB::transaction(function () use ($cartao, $dados, $usuario) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quadro = $cartao->quadro;

            $this->validarAcesso($usuario, $quadro, 'editar_cartao');

            $camposPermitidos = [
                'titulo',
                'descricao',
                'prioridade',
                'status',
                'data_inicio',
                'data_vencimento',
            ];

            $dadosAtualizacao = array_intersect_key(
                $dados,
                array_flip($camposPermitidos)
            );

            if (empty($dadosAtualizacao)) {
                return $cartao->load(['coluna', 'responsaveis']);
            }

            $dadosAnteriores = $cartao->only(
                array_keys($dadosAtualizacao)
            );

            $dadosAtualizacao['alterado_por'] = $usuario->id;

            $cartao->update($dadosAtualizacao);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'atualizacao',
                'Dados do cartão atualizados.',
                $dadosAnteriores,
                $cartao->only(array_keys($dadosAtualizacao))
            );

            return $cartao->fresh(['coluna', 'responsaveis']);
        });
    }

    /**
     * Move um cartão para outra posição ou coluna.
     */
    public function movimentar(
        Cartao $cartao,
        int $colunaDestinoId,
        int $ordemDestino,
        User $usuario
    ): Cartao {
        return DB::transaction(function () use (
            $cartao,
            $colunaDestinoId,
            $ordemDestino,
            $usuario
        ) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $quadro = $cartao->quadro;

            $this->validarAcesso(
                $usuario,
                $quadro,
                'movimentar_cartao'
            );

            $colunaOrigemId = (int) $cartao->coluna_id;

            $colunaDestino = Coluna::whereKey($colunaDestinoId)
                ->where('quadro_id', $cartao->quadro_id)
                ->where('ativo', true)
                ->first();

            if (!$colunaDestino) {
                throw ValidationException::withMessages([
                    'coluna_id' => 'A coluna de destino não pertence a este quadro ou está inativa.',
                ]);
            }

            $colunaOrigem = Coluna::findOrFail($colunaOrigemId);

            $dadosAnteriores = [
                'coluna_id' => $colunaOrigemId,
                'coluna' => $colunaOrigem->nome,
                'ordem' => $cartao->ordem,
            ];

            $mesmaColuna = $colunaOrigemId === $colunaDestinoId;

            if ($mesmaColuna) {
                $cartoes = Cartao::where('coluna_id', $colunaOrigemId)
                    ->orderBy('ordem')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->reject(fn ($item) => $item->id === $cartao->id)
                    ->values();

                $ordemDestino = max(
                    0,
                    min($ordemDestino, $cartoes->count())
                );

                $cartoes->splice($ordemDestino, 0, [$cartao]);

                foreach ($cartoes as $indice => $item) {
                    Cartao::whereKey($item->id)->update([
                        'ordem' => $indice + 1,
                    ]);
                }
            } else {
                $cartoesOrigem = Cartao::where('coluna_id', $colunaOrigemId)
                    ->orderBy('ordem')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get()
                    ->reject(fn ($item) => $item->id === $cartao->id)
                    ->values();

                foreach ($cartoesOrigem as $indice => $item) {
                    Cartao::whereKey($item->id)->update([
                        'ordem' => $indice + 1,
                    ]);
                }

                $cartoesDestino = Cartao::where('coluna_id', $colunaDestinoId)
                    ->orderBy('ordem')
                    ->orderBy('id')
                    ->lockForUpdate()
                    ->get();

                $ordemDestino = max(
                    0,
                    min($ordemDestino, $cartoesDestino->count())
                );

                $cartoesDestino->splice($ordemDestino, 0, [$cartao]);

                foreach ($cartoesDestino as $indice => $item) {
                    Cartao::whereKey($item->id)->update([
                        'ordem' => $indice + 1,
                    ]);
                }
            }

            $cartao->coluna_id = $colunaDestinoId;
            $cartao->ordem = $ordemDestino + 1;
            $cartao->alterado_por = $usuario->id;

            if ($colunaDestino->concluida) {
                $cartao->concluido_em = $cartao->concluido_em ?? now();
            } else {
                $cartao->concluido_em = null;
            }

            $cartao->save();

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'movimentacao',
                $mesmaColuna
                    ? 'Posição do cartão alterada.'
                    : 'Cartão movimentado para outra coluna.',
                $dadosAnteriores,
                [
                    'coluna_id' => $colunaDestinoId,
                    'coluna' => $colunaDestino->nome,
                    'ordem' => $cartao->ordem,
                ]
            );

            return $cartao->fresh(['coluna', 'responsaveis']);
        });
    }

    /**
     * Valida visualização do quadro e permissão operacional.
     */
    private function validarAcesso(
        User $usuario,
        Quadro $quadro,
        string $permissao
    ): void {
        if (!$this->permissaoService->podeVisualizarQuadro($usuario, $quadro)) {
            abort(403, 'Você não possui acesso a este quadro.');
        }

        // O gestor individual pode executar operações no quadro que
        // recebeu para administrar, sem ganhar permissões globais.
        if ($this->permissaoService->podeGerenciarQuadro($usuario, $quadro)) {
            return;
        }

        // Para os demais usuários, exige a permissão operacional global.
        if (!$this->permissaoService->podeExecutar($usuario, $permissao)) {
            abort(403, 'Você não possui permissão para esta operação.');
        }
    }
}
