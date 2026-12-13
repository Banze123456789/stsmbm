<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;

class MaloteAtualizado implements ShouldBroadcastNow
{
    public function __construct(
        public array $unidadeIds = [],
        public array $setorIds = [],
        public bool $notificarCtaGeral = false,
        public string $tipo = 'protocolo',
        public int $registroId = 0,
        public ?string $acao = null,
        public ?string $status = null
    ) {
        $this->unidadeIds = array_values(array_unique(array_filter(
            array_map('intval', $this->unidadeIds)
        )));
        $this->setorIds = array_values(array_unique(array_filter(
            array_map('intval', $this->setorIds)
        )));
    }

    public function broadcastOn(): array
    {
        // Canal geral: notifica as telas do módulo independentemente
        // do vínculo do usuário à unidade ou aos setores da CTA.
        $channels = [new PrivateChannel('malotes.atualizacoes')];

        foreach ($this->unidadeIds as $unidadeId) {
            $channels[] = new PrivateChannel('malotes.unidade.' . $unidadeId);
        }

        if ($this->notificarCtaGeral) {
            $channels[] = new PrivateChannel('malotes.cta.geral');
        }

        foreach ($this->setorIds as $setorId) {
            $channels[] = new PrivateChannel('malotes.cta.setor.' . $setorId);
        }

        return $channels;
    }

    public function broadcastAs(): string
    {
        return 'malote.atualizado';
    }

    public function broadcastWith(): array
    {
        return [
            'tipo' => $this->tipo,
            'registro_id' => $this->registroId,
            'acao' => $this->acao,
            'status' => $this->status,
            'atualizado_em' => now()->toIso8601String(),
        ];
    }
}
