<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Cartao;
use App\Models\Kanban\Checklist;
use App\Models\Kanban\ChecklistItem;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChecklistService
{
    public function __construct(
        private HistoricoService $historicoService,
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria uma lista de checklist em um cartão.
     */
    public function criar(
        Cartao $cartao,
        string $titulo,
        User $usuario
    ): Checklist {
        return DB::transaction(function () use ($cartao, $titulo, $usuario) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarAcesso($cartao, $usuario);

            $titulo = trim($titulo);

            if ($titulo === '') {
                throw ValidationException::withMessages([
                    'titulo' => 'Informe o título do checklist.',
                ]);
            }

            $ordem = Checklist::where('cartao_id', $cartao->id)
                ->max('ordem') ?? 0;

            $checklist = Checklist::create([
                'cartao_id' => $cartao->id,
                'titulo' => $titulo,
                'ordem' => $ordem + 1,
                'criado_por' => $usuario->id,
            ]);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'checklist_criado',
                'Checklist criado: ' . $titulo
            );

            return $checklist->load('itens');
        });
    }

    /**
     * Adiciona um item ao checklist.
     */
    public function adicionarItem(
        Checklist $checklist,
        string $descricao,
        User $usuario
    ): ChecklistItem {
        return DB::transaction(function () use ($checklist, $descricao, $usuario) {
            $checklist = Checklist::whereKey($checklist->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $checklist->cartao;

            $this->validarAcesso($cartao, $usuario);

            $descricao = trim($descricao);

            if ($descricao === '') {
                throw ValidationException::withMessages([
                    'descricao' => 'Informe a descrição do item.',
                ]);
            }

            $ordem = ChecklistItem::where('checklist_id', $checklist->id)
                ->max('ordem') ?? 0;

            $item = ChecklistItem::create([
                'checklist_id' => $checklist->id,
                'descricao' => $descricao,
                'ordem' => $ordem + 1,
                'concluido' => false,
                'criado_por' => $usuario->id,
            ]);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'checklist_item_criado',
                'Item adicionado ao checklist: ' . $descricao
            );

            return $item;
        });
    }

    /**
     * Atualiza a descrição ou a conclusão de um item.
     */
    public function atualizarItem(
        ChecklistItem $item,
        array $dados,
        User $usuario
    ): ChecklistItem {
        return DB::transaction(function () use ($item, $dados, $usuario) {
            $item = ChecklistItem::whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $checklist = $item->checklist;
            $cartao = $checklist->cartao;

            $this->validarAcesso($cartao, $usuario);

            $camposPermitidos = ['descricao', 'concluido'];

            $dadosAtualizacao = array_intersect_key(
                $dados,
                array_flip($camposPermitidos)
            );

            if (empty($dadosAtualizacao)) {
                return $item;
            }

            $dadosAnteriores = $item->only(array_keys($dadosAtualizacao));

            if (array_key_exists('descricao', $dadosAtualizacao)) {
                $descricao = trim((string) $dadosAtualizacao['descricao']);

                if ($descricao === '') {
                    throw ValidationException::withMessages([
                        'descricao' => 'A descrição do item não pode ficar vazia.',
                    ]);
                }

                $dadosAtualizacao['descricao'] = $descricao;
            }

            if (array_key_exists('concluido', $dadosAtualizacao)) {
                $concluido = filter_var(
                    $dadosAtualizacao['concluido'],
                    FILTER_VALIDATE_BOOLEAN,
                    FILTER_NULL_ON_FAILURE
                );

                if ($concluido === null) {
                    throw ValidationException::withMessages([
                        'concluido' => 'Informe uma situação válida para o item.',
                    ]);
                }

                $dadosAtualizacao['concluido'] = $concluido;
                $dadosAtualizacao['concluido_por'] = $concluido
                    ? $usuario->id
                    : null;
                $dadosAtualizacao['concluido_em'] = $concluido
                    ? now()
                    : null;
            }

            $item->update($dadosAtualizacao);

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'checklist_item_atualizado',
                'Item do checklist atualizado.',
                $dadosAnteriores,
                $item->only(array_keys($dadosAtualizacao))
            );

            return $item->fresh();
        });
    }

    /**
     * Exclui um item do checklist.
     */
    public function excluirItem(
        ChecklistItem $item,
        User $usuario
    ): void {
        DB::transaction(function () use ($item, $usuario) {
            $item = ChecklistItem::whereKey($item->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $item->checklist->cartao;

            $this->validarAcesso($cartao, $usuario);

            $descricao = $item->descricao;

            $item->delete();

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'checklist_item_excluido',
                'Item removido do checklist: ' . $descricao
            );
        });
    }

    /**
     * Exclui um checklist e seus itens.
     */
    public function excluir(
        Checklist $checklist,
        User $usuario
    ): void {
        DB::transaction(function () use ($checklist, $usuario) {
            $checklist = Checklist::whereKey($checklist->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $checklist->cartao;

            $this->validarAcesso($cartao, $usuario);

            $titulo = $checklist->titulo;

            $checklist->delete();

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'checklist_excluido',
                'Checklist removido: ' . $titulo
            );
        });
    }

    /**
     * Valida o acesso ao cartão e a permissão de edição.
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
            abort(403, 'Você não possui permissão para alterar o checklist.');
        }
    }
}
