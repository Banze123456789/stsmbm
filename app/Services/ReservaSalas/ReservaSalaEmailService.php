<?php

namespace App\Services\ReservaSalas;

use App\Models\User;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ReservaSalaEmailService
{
    /**
     * Envia e-mail de confirmação de agendamento.
     */
    public function enviarAgendamento($solicitacao): bool
    {
        return $this->enviar(
            $solicitacao,
            'reserva-salas.emails.agendamento',
            'Reserva de sala agendada',
            [
                'tipo' => 'agendamento',
            ]
        );
    }

    /**
     * Envia e-mail informando o cancelamento pelo administrador.
     */
    public function enviarCancelamento($solicitacao): bool
    {
        return $this->enviar(
            $solicitacao,
            'reserva-salas.emails.cancelamento',
            'Reserva de sala cancelada',
            [
                'tipo' => 'cancelamento',
            ]
        );
    }

    /**
     * Realiza o envio sem permitir que uma falha de e-mail
     * desfaça o agendamento ou cancelamento.
     */
    private function enviar(
        $solicitacao,
        string $view,
        string $assunto,
        array $dados = []
    ): bool {
        try {
            $usuario = User::find($solicitacao->idusuario);

            if (!$usuario) {
                Log::error(
                    'RESERVA SALAS - Usuário solicitante não encontrado.',
                    [
                        'reserva_id' => $solicitacao->id ?? null,
                        'idusuario' => $solicitacao->idusuario ?? null,
                    ]
                );

                return false;
            }

            if (empty($usuario->email)) {
                Log::error(
                    'RESERVA SALAS - Usuário solicitante sem e-mail.',
                    [
                        'reserva_id' => $solicitacao->id ?? null,
                        'idusuario' => $usuario->id,
                    ]
                );

                return false;
            }

            $nome = $usuario->nome ?? 'Solicitante';
            $email = trim($usuario->email);

            /*
             * Mesmo padrão utilizado no módulo de Transportes:
             * o campo email_copia do usuário é enviado como CC,
             * quando estiver preenchido.
             */
            $emailCopia = trim(
                (string) (
                    User::whereKey($usuario->id)
                        ->value('email_copia') ?? ''
                )
            );

            $administrador = !empty($solicitacao->idadministrador)
                ? User::find($solicitacao->idadministrador)
                : null;

            $dados['solicitacao'] = $solicitacao;
            $dados['usuario'] = $usuario;
            $dados['administrador'] = $administrador;

            Mail::send(
                $view,
                $dados,
                function ($message) use (
                    $email,
                    $emailCopia,
                    $nome,
                    $assunto,
                    $solicitacao
                ) {
                    $message->to($email, $nome);

                    if ($emailCopia !== '') {
                        $message->cc($emailCopia);
                    }

                    $message->subject(
                        $assunto .
                        ' - Solicitação #' .
                        ($solicitacao->id ?? '')
                    );
                }
            );

            Log::info(
                'RESERVA SALAS - E-MAIL ENVIADO COM SUCESSO.',
                [
                    'reserva_id' => $solicitacao->id ?? null,
                    'idusuario' => $usuario->id,
                    'tipo' => $dados['tipo'] ?? null,
                    'email' => $email,
                    'email_copia' => $emailCopia !== ''
                        ? $emailCopia
                        : null,
                ]
            );

            return true;

        } catch (\Throwable $e) {

            Log::error(
                'RESERVA SALAS - ERRO AO ENVIAR E-MAIL.',
                [
                    'reserva_id' => $solicitacao->id ?? null,
                    'idusuario' => $solicitacao->idusuario ?? null,
                    'tipo' => $dados['tipo'] ?? null,
                    'mensagem' => $e->getMessage(),
                    'arquivo' => $e->getFile(),
                    'linha' => $e->getLine(),
                ]
            );

            return false;
        }
    }
}
