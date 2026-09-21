<?php

namespace App\Services;

use App\Events\NotificacaoSistemaCriada;
use App\Models\NotificacaoSistema;

class NotificacaoSistemaService
{
    /**
     * Cria uma notificação para um usuário e dispara o evento
     * para entrega em tempo real através do Reverb.
     */
    public function criar(
        int $usuarioId,
        string $modulo,
        string $tipo,
        string $titulo,
        ?string $mensagem = null,
        ?string $url = null,
        ?int $registroId = null,
        ?int $usuarioOrigemId = null
    ): NotificacaoSistema {
        $notificacao = NotificacaoSistema::create([
            'usuario_id' => $usuarioId,
            'usuario_origem_id' => $usuarioOrigemId,
            'modulo' => $modulo,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensagem' => $mensagem,
            'url' => $url,
            'registro_id' => $registroId,
            'lida' => false,
            'lida_em' => null,
        ]);

        event(new NotificacaoSistemaCriada($notificacao));

        return $notificacao;
    }
}