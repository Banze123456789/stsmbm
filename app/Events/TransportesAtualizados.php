<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class TransportesAtualizados implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public int $idunidade;

    public function __construct(int $idunidade)
    {
        $this->idunidade = $idunidade;
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'transportes.unidade.' . $this->idunidade
            ),

            new PrivateChannel(
                'transportes.consolidado'
            ),
        ];
    }

    public function broadcastAs(): string
    {
        return 'transportes.atualizados';
    }
}