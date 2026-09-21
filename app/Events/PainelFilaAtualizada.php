<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PainelFilaAtualizada implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    /**
     * Unidade que sofreu a alteração.
     */
    public int $idunidade;

    /**
     * Setor que sofreu a alteração.
     */
    public ?int $setorId;

    /**
     * Cria o evento.
     */
    public function __construct(
        int $idunidade,
        ?int $setorId
    ) {
        $this->idunidade = $idunidade;
        $this->setorId = $setorId;
    }

    /**
     * Canal privado da unidade.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'painel.fila.unidade.' . $this->idunidade
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'painel.fila.atualizada';
    }

    /**
     * Dados enviados ao navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,
            'setor_id' => $this->setorId,
        ];
    }
}