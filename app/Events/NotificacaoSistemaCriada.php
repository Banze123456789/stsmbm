<?php

namespace App\Events;

use App\Models\NotificacaoSistema;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificacaoSistemaCriada implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public NotificacaoSistema $notificacao
    ) {
    }

    /**
     * Canal privado do usuário que receberá a notificação.
     */
    public function broadcastOn(): array
    {
        return [
            new PrivateChannel(
                'notificacoes.usuario.' . $this->notificacao->usuario_id
            ),
        ];
    }

    /**
     * Nome do evento recebido pelo Echo.
     */
    public function broadcastAs(): string
    {
        return 'notificacao.criada';
    }

    /**
     * Dados enviados para o navegador.
     */
    public function broadcastWith(): array
    {
        return [
            'id' => $this->notificacao->id,
            'usuario_origem_id' => $this->notificacao->usuario_origem_id,
            'modulo' => $this->notificacao->modulo,
            'tipo' => $this->notificacao->tipo,
            'titulo' => $this->notificacao->titulo,
            'mensagem' => $this->notificacao->mensagem,
            'url' => $this->notificacao->url,
            'registro_id' => $this->notificacao->registro_id,
            'lida' => $this->notificacao->lida,
            'lida_em' => $this->notificacao->lida_em?->toISOString(),
            'created_at' => $this->notificacao->created_at?->toISOString(),
        ];
    }
}