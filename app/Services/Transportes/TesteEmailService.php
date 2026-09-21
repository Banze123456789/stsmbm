<?php

namespace App\Services\Transportes;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class TesteEmailService
{
    public function enviar(): bool
    {
        try {

            Mail::raw(
                'Este é um teste de envio de e-mail do sistema de Transportes.',
                function ($message) {

                    $message
                        ->to('wclarodossantos@gmail.com')
                        ->subject('Teste de e-mail - Transportes');

                }
            );

            Log::info('TESTE EMAIL - Enviado com sucesso.');

            return true;

        } catch (\Throwable $e) {

            Log::error(
                'TESTE EMAIL - Erro no envio.',
                [
                    'erro' => $e->getMessage(),
                    'classe' => get_class($e),
                    'arquivo' => $e->getFile(),
                    'linha' => $e->getLine(),
                ]
            );

            return false;
        }
    }
}