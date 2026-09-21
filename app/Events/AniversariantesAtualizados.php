<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class AniversariantesAtualizados implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    /**
     * ID da unidade que sofreu a alteração.
     */
    public int $idunidade;

    /**
     * Cria o evento.
     */
    public function __construct(
        int $idunidade
    ) {
        $this->idunidade = $idunidade;
    }

    /**
     * Canais onde o evento será transmitido.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'aniversariantes.unidade.' . $this->idunidade
            ),

            new PrivateChannel(
                'aniversariantes.consolidado'
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'aniversariantes.atualizados';
    }

    /**
     * Dados enviados ao navegador.
     *
     * Somente o ID da unidade é transmitido.
     * O Dashboard busca os dados atualizados via HTTP.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,
        ];
    }
}