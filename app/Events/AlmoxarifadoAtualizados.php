<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AlmoxarifadoAtualizados implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    /**
     * Cria o evento de atualização do Almoxarifado.
     */
    public function __construct()
    {
        //
    }

    /**
     * Canal onde o dashboard do Almoxarifado recebe as atualizações.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('almoxarifado.consolidado'),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'almoxarifado.atualizados';
    }
}