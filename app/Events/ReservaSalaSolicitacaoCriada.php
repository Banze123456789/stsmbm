<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReservaSalaSolicitacaoCriada implements ShouldBroadcastNow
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
            new PrivateChannel('reserva-salas.admin'),
        ];
    }

    public function broadcastAs(): string
    {
        return 'reserva-salas.solicitacao.criada';
    }
}
