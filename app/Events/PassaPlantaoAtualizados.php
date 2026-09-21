<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PassaPlantaoAtualizados implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    /**
     * Unidade que sofreu a alteração.
     */
    public int $idunidade;

    /**
     * Cria o evento.
     */
    public function __construct(int $idunidade)
    {
        $this->idunidade = $idunidade;
    }

    /**
     * Canal onde o evento será transmitido.
     *
     * O widget do Dashboard possui somente visão consolidada.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'passaplantao.consolidado'
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'passaplantao.atualizados';
    }

    /**
     * Dados enviados ao navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,
        ];
    }
}