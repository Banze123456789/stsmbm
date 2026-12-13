<?php

namespace App\Observers;

use App\Events\MaloteAtualizado;
use App\Models\Malote\MaloteEnvioMovimentacao;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Support\Facades\DB;

class MaloteEnvioMovimentacaoObserver implements ShouldHandleEventsAfterCommit
{
    public function created(MaloteEnvioMovimentacao $movimentacao): void
    {
        // Recupera os setores dos protocolos vinculados ao malote.
        // Assim, usuários CTA sem acesso geral só recebem o evento
        // dos setores aos quais estão vinculados.
        $setorIds = DB::table('malote_envio_protocolos as mep')
            ->join('malote_protocolos as mp', 'mp.id', '=', 'mep.protocolo_id')
            ->where('mep.malote_id', $movimentacao->malote_id)
            ->whereNotNull('mp.setor_cta_id')
            ->distinct()
            ->pluck('mp.setor_cta_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $unidadeIds = [
            $movimentacao->unidade_origem_id,
            $movimentacao->unidade_destino_id,
        ];

        event(new MaloteAtualizado(
            unidadeIds: $unidadeIds,
            setorIds: $setorIds,
            notificarCtaGeral: !empty($setorIds),
            tipo: 'malote',
            registroId: (int) $movimentacao->malote_id,
            acao: $movimentacao->acao,
            status: $movimentacao->status_novo
        ));
    }
}
