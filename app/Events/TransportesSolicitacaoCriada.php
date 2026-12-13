<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransportesSolicitacaoCriada implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public int $solicitacaoId;

    public function __construct(int $solicitacaoId)
    {
        $this->solicitacaoId = $solicitacaoId;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('transportes.aprovacoes'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'transportes.solicitacao.criada';
    }
}
