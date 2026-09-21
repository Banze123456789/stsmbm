<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EquipamentosAtualizados implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    /**
     * Cria o evento.
     */
    public function __construct()
    {
        //
    }

    /**
     * Canal do Dashboard consolidado.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'equipamentos.consolidado'
            ),
        ];
    }

    /**
     * Nome recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'equipamentos.atualizados';
    }
}