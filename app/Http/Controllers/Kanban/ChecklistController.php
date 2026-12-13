<?php

namespace App\Http\Controllers\Kanban;

use App\Events\Kanban\CartaoAtualizado;
use App\Models\Kanban\Cartao;
use App\Models\Kanban\Checklist;
use App\Models\Kanban\ChecklistItem;
use App\Services\Kanban\HistoricoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ChecklistController extends KanbanController
{
    public function store(Request $request, Cartao $cartao, HistoricoService $historico)
    {
        $cartao->load('quadro');
        $this->autorizarEdicaoQuadro($cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
        ]);

        $ordem = (int) (Checklist::where('cartao_id', $cartao->id)->max('ordem') ?? 0) + 1;

        $checklist = $cartao->checklists()->create([
            'titulo' => $dados['titulo'],
            'ordem' => $ordem,
            'criado_por' => $this->usuario()->id,
        ]);

        $historico->registrar(
            $cartao,
            $this->usuario(),
            'checklist_criado',
            'Checklist criado: ' . $checklist->titulo,
            null,
            ['checklist_id' => $checklist->id, 'titulo' => $checklist->titulo]
        );

        $this->publicarProgressoChecklist($cartao);

        return back()->with('success', 'Checklist criado.');
    }

    public function update(Request $request, Checklist $checklist, HistoricoService $historico)
    {
        $checklist->load('cartao.quadro');
        $this->autorizarEdicaoQuadro($checklist->cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:150'],
        ]);

        $anterior = ['titulo' => $checklist->titulo];
        $checklist->update($dados);

        $historico->registrar(
            $checklist->cartao,
            $this->usuario(),
            'checklist_atualizado',
            'Título do checklist alterado.',
            ['checklist_id' => $checklist->id] + $anterior,
            ['checklist_id' => $checklist->id, 'titulo' => $checklist->titulo]
        );

        return back()->with('success', 'Checklist atualizado.');
    }

    public function destroy(Checklist $checklist, HistoricoService $historico)
    {
        $checklist->load('cartao.quadro');
        $this->autorizarEdicaoQuadro($checklist->cartao->quadro, 'editar_cartao');

        $cartao = $checklist->cartao;
        $dadosAnteriores = [
            'checklist_id' => $checklist->id,
            'titulo' => $checklist->titulo,
            'itens' => $checklist->itens()->count(),
        ];

        $historico->registrar(
            $cartao,
            $this->usuario(),
            'checklist_removido',
            'Checklist removido: ' . $checklist->titulo,
            $dadosAnteriores,
            null
        );

        $checklist->delete();
        $this->publicarProgressoChecklist($cartao);

        return back()->with('success', 'Checklist removido.');
    }

    public function adicionarItem(Request $request, Checklist $checklist, HistoricoService $historico)
    {
        $checklist->load('cartao.quadro');
        $this->autorizarEdicaoQuadro($checklist->cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'descricao' => ['required', 'string', 'max:500'],
        ]);

        $ordem = (int) ($checklist->itens()->max('ordem') ?? 0) + 1;

        $item = $checklist->itens()->create([
            'descricao' => $dados['descricao'],
            'ordem' => $ordem,
            'concluido' => false,
            'criado_por' => $this->usuario()->id,
        ]);

        $historico->registrar(
            $checklist->cartao,
            $this->usuario(),
            'checklist_item_adicionado',
            'Item adicionado ao checklist "' . $checklist->titulo . '": ' . $item->descricao,
            null,
            ['checklist_id' => $checklist->id, 'item_id' => $item->id, 'descricao' => $item->descricao]
        );

        $this->publicarProgressoChecklist($checklist->cartao);

        return back()->with('success', 'Item adicionado.');
    }

    public function atualizarItem(Request $request, ChecklistItem $item, HistoricoService $historico)
    {
        $item->load('checklist.cartao.quadro');
        $this->autorizarEdicaoQuadro($item->checklist->cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'descricao' => ['sometimes', 'required', 'string', 'max:500'],
            'concluido' => ['sometimes', 'boolean'],
        ]);

        $anteriores = [
            'checklist_id' => $item->checklist_id,
            'item_id' => $item->id,
            'descricao' => $item->descricao,
            'concluido' => (bool) $item->concluido,
        ];

        if (array_key_exists('concluido', $dados)) {
            $dados['concluido_por'] = $dados['concluido'] ? $this->usuario()->id : null;
            $dados['concluido_em'] = $dados['concluido'] ? now() : null;
        }

        $item->update($dados);

        $novos = [
            'checklist_id' => $item->checklist_id,
            'item_id' => $item->id,
            'descricao' => $item->descricao,
            'concluido' => (bool) $item->concluido,
        ];

        if (array_key_exists('concluido', $dados)) {
            $acao = $dados['concluido'] ? 'checklist_item_concluido' : 'checklist_item_reaberto';
            $descricao = $dados['concluido']
                ? 'Item concluído: ' . $item->descricao
                : 'Item reaberto: ' . $item->descricao;
        } else {
            $acao = 'checklist_item_atualizado';
            $descricao = 'Descrição do item atualizada: ' . $item->descricao;
        }

        $historico->registrar(
            $item->checklist->cartao,
            $this->usuario(),
            $acao,
            $descricao,
            $anteriores,
            $novos
        );

        if (array_key_exists('concluido', $dados)) {
            $this->publicarProgressoChecklist($item->checklist->cartao);
        }

        return back()->with('success', 'Item atualizado.');
    }

    public function removerItem(ChecklistItem $item, HistoricoService $historico)
    {
        $item->load('checklist.cartao.quadro');
        $this->autorizarEdicaoQuadro($item->checklist->cartao->quadro, 'editar_cartao');

        $cartao = $item->checklist->cartao;
        $historico->registrar(
            $cartao,
            $this->usuario(),
            'checklist_item_removido',
            'Item removido do checklist "' . $item->checklist->titulo . '": ' . $item->descricao,
            [
                'checklist_id' => $item->checklist_id,
                'item_id' => $item->id,
                'descricao' => $item->descricao,
                'concluido' => (bool) $item->concluido,
            ],
            null
        );

        $item->delete();
        $this->publicarProgressoChecklist($cartao);

        return back()->with('success', 'Item removido.');
    }

    public function reordenarItens(Request $request, Checklist $checklist)
    {
        $checklist->load('cartao.quadro');
        $this->autorizarEdicaoQuadro($checklist->cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'itens' => ['required', 'array'],
            'itens.*' => ['required', 'integer', 'distinct'],
        ]);

        DB::transaction(function () use ($checklist, $dados) {
            $ids = $checklist->itens()->whereIn('id', $dados['itens'])->pluck('id')->map(fn ($id) => (int) $id)->all();
            $recebidos = array_map('intval', $dados['itens']);
            sort($ids);
            $comparacao = $recebidos;
            sort($comparacao);
            abort_unless($ids === $comparacao, 422, 'A lista contém itens inválidos.');

            foreach ($recebidos as $indice => $id) {
                ChecklistItem::whereKey($id)->update(['ordem' => $indice + 1]);
            }
        });

        return response()->json(['ok' => true]);
    }

    /**
     * Publica o resumo dos checklists no canal privado do quadro.
     * O contador considera todos os itens de todos os checklists do cartão.
     */
    private function publicarProgressoChecklist(Cartao $cartao): void
    {
        $cartao->loadMissing('quadro');

        $checklists = $cartao->checklists()
            ->withCount([
                'itens',
                'itens as itens_concluidos' => function ($query) {
                    $query->where('concluido', true);
                },
            ])
            ->get();

        $total = (int) $checklists->sum('itens_count');
        $concluidos = (int) $checklists->sum('itens_concluidos');

        event(new CartaoAtualizado(
            (int) $cartao->quadro_id,
            (int) $cartao->id,
            (int) $this->usuario()->id,
            'checklist_atualizado',
            [
                'checklists_total' => $total,
                'checklists_concluidos' => $concluidos,
            ]
        ));
    }
}
