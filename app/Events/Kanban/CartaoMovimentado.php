<?php

namespace App\Events\Kanban;

use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class CartaoMovimentado implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public int $quadroId,
        public int $cartaoId,
        public int $colunaId,
        public int $ordem,
        public int $usuarioId,
        public string $titulo,
        public string $colunaNome
    ) {
    }

    public function broadcastOn(): array
    {
        return [
            new PrivateChannel('kanban.quadro.' . $this->quadroId),
        ];
    }

    public function broadcastAs(): string
    {
        return 'kanban.cartao.movimentado';
    }

    public function broadcastWith(): array
    {
        return [
            'quadro_id' => $this->quadroId,
            'cartao_id' => $this->cartaoId,
            'coluna_id' => $this->colunaId,
            'ordem' => $this->ordem,
            'usuario_id' => $this->usuarioId,
            'titulo' => $this->titulo,
            'coluna_nome' => $this->colunaNome,
        ];
    }
}
