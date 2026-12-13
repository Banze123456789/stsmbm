<?php

namespace App\Events\Kanban;

use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class KanbanAtualizado implements ShouldBroadcastNow
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function __construct(
        public int $quadroId,
        public int $cartaoId,
        public int $usuarioId,
        public string $acao,
        public array $dados = []
    ) {
    }

    public function broadcastOn(): array
    {
        return [new PrivateChannel('kanban.quadro.' . $this->quadroId)];
    }

    public function broadcastAs(): string
    {
        return 'kanban.atualizado';
    }

    public function broadcastWith(): array
    {
        return [
            'quadro_id' => $this->quadroId,
            'cartao_id' => $this->cartaoId,
            'usuario_id' => $this->usuarioId,
            'acao' => $this->acao,
            'dados' => $this->dados,
        ];
    }
}
