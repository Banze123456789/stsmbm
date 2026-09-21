<?php

namespace App\Events;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PainelAtualizado implements ShouldBroadcastNow
{ 
    use Dispatchable;
    use SerializesModels;

    /**
     * ID da unidade que sofreu a alteração.
     */
    public int $idunidade;

    /**
     * Dados do Painel da unidade.
     */
    public array $unidade;

    /**
     * Dados consolidados do Painel.
     */
    public array $consolidado;

    /**
     * Cria o evento.
     */
    public function __construct(
        int $idunidade,
        array $unidade,
        array $consolidado
    ) {
        $this->idunidade = $idunidade;
        $this->unidade = $unidade;
        $this->consolidado = $consolidado;
    }

    /**
     * Canais onde o evento será transmitido.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'painel.unidade.' . $this->idunidade
            ),

            new PrivateChannel(
                'painel.consolidado'
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'painel.atualizado';
    }

    /**
     * Dados enviados ao navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,

            'unidade' => $this->unidade,

            'consolidado' => $this->consolidado,
        ];
    }
}