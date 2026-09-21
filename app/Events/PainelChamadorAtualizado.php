<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class PainelChamadorAtualizado implements ShouldBroadcastNow
{
    use Dispatchable;
    use SerializesModels;

    /**
     * Unidade do Painel Chamador.
     */
    public int $idunidade;

    /**
     * Setor do Painel Chamador.
     *
     * Pode ser null quando o painel for consolidado
     * da unidade.
     */
    public ?int $setorId;

    /**
     * Últimos chamados que serão exibidos na TV.
     */
    public array $chamados;

    /**
     * Cria o evento.
     */
    public function __construct(
        int $idunidade,
        ?int $setorId,
        array $chamados
    ) {
        $this->idunidade = $idunidade;
        $this->setorId = $setorId;
        $this->chamados = $chamados;
    }

    /**
     * Canal público da unidade.
     */
    public function broadcastOn(): array
    {
        return [
            new Channel(
                'painel.chamador.unidade.' . $this->idunidade
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Laravel Echo.
     */
    public function broadcastAs(): string
    {
        return 'painel.chamador.atualizado';
    }

    /**
     * Dados enviados ao navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'idunidade' => $this->idunidade,
            'setor_id' => $this->setorId,
            'chamados' => $this->chamados,
        ];
    }
}