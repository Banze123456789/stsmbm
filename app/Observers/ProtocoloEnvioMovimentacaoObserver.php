<?php

namespace App\Observers;

use App\Events\MaloteAtualizado;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;

class ProtocoloEnvioMovimentacaoObserver implements ShouldHandleEventsAfterCommit
{
    public function created(ProtocoloEnvioMovimentacao $movimentacao): void
    {
        $protocolo = ProtocoloEnvio::query()->find($movimentacao->protocolo_id);

        if (!$protocolo) {
            return;
        }

        $unidadeIds = [
            $movimentacao->unidade_origem_id ?: $protocolo->unidade_origem_id,
            $movimentacao->unidade_destino_id ?: $protocolo->unidade_destino_id,
        ];

        $setorId = (int) ($protocolo->setor_cta_id ?? 0);

        event(new MaloteAtualizado(
            unidadeIds: $unidadeIds,
            setorIds: $setorId > 0 ? [$setorId] : [],
            notificarCtaGeral: $setorId > 0,
            tipo: 'protocolo',
            registroId: (int) $protocolo->id,
            acao: $movimentacao->acao,
            status: $movimentacao->status_novo
        ));
    }
}
