<?php

namespace App\Services\Almoxarifado;

use App\Events\AlmoxarifadoAtualizados;
use App\Models\Almoxarifado\AlmoxarifadoExpedicao;
use App\Models\Almoxarifado\AlmoxarifadoExpedicaoItem;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Services\Almoxarifado\EstoqueService;

class ExpedicaoService
{
    private EstoqueService $estoqueService;

    public function __construct(EstoqueService $estoqueService)
    {
        $this->estoqueService = $estoqueService;
    }

    public function buscar(int $id): AlmoxarifadoExpedicao
    {
        return AlmoxarifadoExpedicao::with([
            'solicitacao.unidade',
            'solicitacao.solicitante',
            'itens.material',
            'itens.solicitacaoItem'
        ])->findOrFail($id);
    }

    public function criar(AlmoxarifadoSolicitacao $solicitacao): AlmoxarifadoExpedicao
    {
        $expedicao = DB::transaction(function () use ($solicitacao) {
            $expedicao = AlmoxarifadoExpedicao::create([
                'solicitacao_id' => $solicitacao->id,
                'usuario_id' => Auth::id(),
                'status' => 'Pendente',
            ]);

            foreach ($solicitacao->itens as $item) {
                if ($item->quantidade_aprovada <= 0) {
                    continue;
                }

                AlmoxarifadoExpedicaoItem::create([
                    'expedicao_id' => $expedicao->id,
                    'solicitacao_item_id' => $item->id,
                    'material_id' => $item->material_id,
                    'quantidade_separada' => $item->quantidade_aprovada,
                    'quantidade_entregue' => 0,
                ]);
            }

            return $expedicao;
        });

        event(new AlmoxarifadoAtualizados());

        return $expedicao;
    }

    public function iniciarSeparacao(AlmoxarifadoExpedicao $expedicao): void
    {
        $expedicao->update([
            'status' => 'Separando',
            'data_separacao' => now(),
        ]);

        event(new AlmoxarifadoAtualizados());
    }

    public function finalizarSeparacao(AlmoxarifadoExpedicao $expedicao): void
    {
        $expedicao->update([
            'status' => 'Separada',
        ]);

        event(new AlmoxarifadoAtualizados());
    }

    public function concluirEntrega(AlmoxarifadoExpedicao $expedicao): void
    {
        $expedicao->load([
            'itens.solicitacaoItem',
            'solicitacao.itens'
        ]);

        DB::transaction(function () use ($expedicao) {
            foreach ($expedicao->itens as $item) {
                $this->estoqueService->baixarMaterial(
                    $item->material_id,
                    $item->quantidade_separada,
                    Auth::id(),
                    'Expedição Nº '.$expedicao->id,
                    $expedicao->id,
                    $expedicao->solicitacao->idunidade
                );

                $item->update([
                    'quantidade_entregue' => $item->quantidade_separada
                ]);

                $item->solicitacaoItem->increment(
                    'quantidade_expedida',
                    $item->quantidade_separada
                );
            }

            $expedicao->update([
                'status' => 'Entregue',
                'data_entrega' => now(),
            ]);

            $solicitacao = $expedicao->solicitacao;

            $pendente = $solicitacao
                ->itens()
                ->whereColumn(
                    'quantidade_expedida',
                    '<',
                    'quantidade_aprovada'
                )
                ->exists();

            $solicitacao->update([
                'status' => $pendente ? 'PARCIAL' : 'EXPEDIDA'
            ]);
        });

        event(new AlmoxarifadoAtualizados());
    }
}