<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Solicitacao;
use App\Models\User;
use App\Models\Unidade;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class AgendamentoEmailService
{
    public function enviarConfirmacao(Agendamento $agendamento): bool
    {
        Log::info(
            'TRANSPORTES - INICIANDO ENVIO DE EMAIL.',
            [
                'agendamento_id' => $agendamento->id,
                'solicitacao_id' => $agendamento->solicitacao_id,
            ]
        );

        $solicitacao = $agendamento->solicitacao;

        if (!$solicitacao) {
            Log::error(
                'TRANSPORTES - Solicitação não encontrada.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $agendamento->solicitacao_id,
                ]
            );

            return false;
        }

        $usuario = User::find(
            $solicitacao->id_usuario_solicitante
        );

        if (!$usuario) {
            Log::error(
                'TRANSPORTES - Usuário solicitante não encontrado na tabela usuarios.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $solicitacao->id,
                    'id_usuario_solicitante' =>
                        $solicitacao->id_usuario_solicitante,
                ]
            );

            return false;
        }

        if (empty($usuario->email)) {
            Log::error(
                'TRANSPORTES - Usuário não possui e-mail cadastrado.',
                [
                    'agendamento_id' => $agendamento->id,
                    'solicitacao_id' => $solicitacao->id,
                    'usuario_id' => $usuario->id,
                    'usuario_nome' => $usuario->nome,
                ]
            );

            return false;
        }

        $email = trim($usuario->email);
        $emailCopia = trim((string) (User::whereKey($usuario->id)->value('email_copia') ?? ''));
        $nome = $usuario->nome ?? 'Solicitante';

        $assunto =
            'Transporte agendado - Solicitação #'
            . $solicitacao->id;

        $agendamento->load([
            'veiculo',
            'motorista',
            'motoboy',
        ]);

        /*
        |--------------------------------------------------------------------------
        | OBSERVAÇÃO PARA O E-MAIL
        |--------------------------------------------------------------------------
        |
        | Prioridade:
        |
        | 1. Observação do agendamento;
        | 2. Observação da solicitação.
        |
        */

        if (empty($agendamento->observacao)) {
            $agendamento->observacao =
                $solicitacao->observacao;
        }

        /*
        |--------------------------------------------------------------------------
        | ORIGEM E DESTINO
        |--------------------------------------------------------------------------
        |
        | A solicitação pode possuir os IDs das unidades com nomes diferentes
        | conforme a versão do cadastro/modelo:
        |
        | - id_unidade_origem / id_unidade_destino
        | - unidade_origem_id / unidade_destino_id
        |
        | Quando houver uma unidade, usamos o nome dela.
        | Quando for "Outros", usamos origem/destino em texto.
        |
        */

        [$origemEmail, $destinoEmail] =
            $this->resolverOrigemDestino(
                $solicitacao
            );

        try {
            Log::info(
                'TRANSPORTES - TENTANDO ENVIAR EMAIL.',
                [
                    'agendamento_id' =>
                        $agendamento->id,

                    'solicitacao_id' =>
                        $solicitacao->id,

                    'destinatario' =>
                        $email,

                    'origem_email' =>
                        $origemEmail,

                    'destino_email' =>
                        $destinoEmail,

                    'observacao_email' =>
                        $agendamento->observacao,
                ]
            );

            Mail::send(
                'transportes.emails.agendamento',
                [
                    'agendamento' =>
                        $agendamento,

                    'solicitacao' =>
                        $solicitacao,

                    'usuario' =>
                        $usuario,

                    'origemEmail' =>
                        $origemEmail,

                    'destinoEmail' =>
                        $destinoEmail,
                ],
                function ($message) use (
                    $email,
                    $emailCopia,
                    $nome,
                    $assunto
                ) {
                    $message
                        ->to(
                            $email,
                            $nome
                        );

                    if ($emailCopia !== '') {
                        $message->cc($emailCopia);
                    }

                    $message->subject(
                        $assunto
                    );
                }
            );

            $solicitacao->email_confirmacao_enviado =
                true;

            $solicitacao->save();

            Log::info(
                'TRANSPORTES - EMAIL ENVIADO COM SUCESSO.',
                [
                    'agendamento_id' =>
                        $agendamento->id,

                    'solicitacao_id' =>
                        $solicitacao->id,

                    'usuario_id' =>
                        $usuario->id,

                    'destinatario' =>
                        $email,
                ]
            );

            return true;

        } catch (\Throwable $e) {

            Log::error(
                'TRANSPORTES - ERRO AO ENVIAR EMAIL.',
                [
                    'agendamento_id' =>
                        $agendamento->id,

                    'solicitacao_id' =>
                        $solicitacao->id,

                    'usuario_id' =>
                        $usuario->id ?? null,

                    'destinatario' =>
                        $email ?? null,

                    'classe' =>
                        get_class($e),

                    'mensagem' =>
                        $e->getMessage(),

                    'arquivo' =>
                        $e->getFile(),

                    'linha' =>
                        $e->getLine(),
                ]
            );

            return false;
        }
    }

    public function enviarCancelamentoViagem(
        Solicitacao $solicitacao,
        string $motivoCancelamento,
        ?Agendamento $agendamento = null
    ): bool {
        Log::info(
            'TRANSPORTES - INICIANDO ENVIO DE EMAIL DE CANCELAMENTO.',
            [
                'solicitacao_id' =>
                    $solicitacao->id,

                'agendamento_id' =>
                    $agendamento->id ?? null,
            ]
        );

        if ($solicitacao->email_cancelamento_enviado) {
            Log::info(
                'TRANSPORTES - EMAIL DE CANCELAMENTO JÁ ENVIADO.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,
                ]
            );

            return true;
        }

        $usuario = User::find(
            $solicitacao->id_usuario_solicitante
        );

        if (!$usuario) {
            Log::error(
                'TRANSPORTES - Usuário solicitante não encontrado para email de cancelamento.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'id_usuario_solicitante' =>
                        $solicitacao->id_usuario_solicitante,
                ]
            );

            return false;
        }

        if (empty($usuario->email)) {
            Log::error(
                'TRANSPORTES - Usuário não possui e-mail para cancelamento.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'usuario_id' =>
                        $usuario->id,

                    'usuario_nome' =>
                        $usuario->nome,
                ]
            );

            return false;
        }

        $email = trim($usuario->email);
        $emailCopia = trim((string) (
            User::whereKey($usuario->id)->value('email_copia') ?? ''
        ));
        $nome = $usuario->nome ?? 'Solicitante';

        $assunto =
            'Transporte cancelado - Solicitação #'
            . $solicitacao->id;

        if (!$agendamento) {
            $agendamento =
                Agendamento::where(
                    'solicitacao_id',
                    $solicitacao->id
                )
                ->orderByDesc('id')
                ->first();
        }

        if ($agendamento) {
            $agendamento->load([
                'veiculo',
                'motorista',
                'motoboy',
            ]);
        }

        [$origemEmail, $destinoEmail] =
            $this->resolverOrigemDestino(
                $solicitacao
            );

        try {
            Log::info(
                'TRANSPORTES - TENTANDO ENVIAR EMAIL DE CANCELAMENTO.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'agendamento_id' =>
                        $agendamento->id ?? null,

                    'destinatario' =>
                        $email,

                    'origem_email' =>
                        $origemEmail,

                    'destino_email' =>
                        $destinoEmail,
                ]
            );

            Mail::send(
                'transportes.emails.cancelamento',
                [
                    'agendamento' =>
                        $agendamento,

                    'solicitacao' =>
                        $solicitacao,

                    'usuario' =>
                        $usuario,

                    'origemEmail' =>
                        $origemEmail,

                    'destinoEmail' =>
                        $destinoEmail,

                    'motivoCancelamento' =>
                        $motivoCancelamento,
                ],
                function ($message) use (
                    $email,
                    $nome,
                    $assunto
                ) {
                    $message
                        ->to(
                            $email,
                            $nome
                        )
                        ->subject(
                            $assunto
                        );
                }
            );

            $solicitacao->email_cancelamento_enviado =
                true;

            $solicitacao->save();

            Log::info(
                'TRANSPORTES - EMAIL DE CANCELAMENTO ENVIADO COM SUCESSO.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'usuario_id' =>
                        $usuario->id,

                    'destinatario' =>
                        $email,
                ]
            );

            return true;

        } catch (\Throwable $e) {

            Log::error(
                'TRANSPORTES - ERRO AO ENVIAR EMAIL DE CANCELAMENTO.',
                [
                    'solicitacao_id' =>
                        $solicitacao->id,

                    'agendamento_id' =>
                        $agendamento->id ?? null,

                    'usuario_id' =>
                        $usuario->id ?? null,

                    'destinatario' =>
                        $email ?? null,

                    'classe' =>
                        get_class($e),

                    'mensagem' =>
                        $e->getMessage(),

                    'arquivo' =>
                        $e->getFile(),

                    'linha' =>
                        $e->getLine(),
                ]
            );

            return false;
        }
    }

    private function resolverOrigemDestino(
        Solicitacao $solicitacao
    ): array {
        /*
        |--------------------------------------------------------------------------
        | Texto informado diretamente
        |--------------------------------------------------------------------------
        */

        $origemEmail =
            trim(
                (string) (
                    $solicitacao->origem
                    ?? ''
                )
            );

        $destinoEmail =
            trim(
                (string) (
                    $solicitacao->destino
                    ?? ''
                )
            );

        /*
        |--------------------------------------------------------------------------
        | IDs das unidades
        |--------------------------------------------------------------------------
        |
        | O projeto possui versões utilizando:
        |
        | id_unidade_origem / id_unidade_destino
        |
        | e:
        |
        | unidade_origem_id / unidade_destino_id
        |
        | Aceitamos os dois para não quebrar os fluxos existentes.
        |
        */

        $idUnidadeOrigem =
            $solicitacao->id_unidade_origem
            ?? $solicitacao->unidade_origem_id
            ?? null;

        $idUnidadeDestino =
            $solicitacao->id_unidade_destino
            ?? $solicitacao->unidade_destino_id
            ?? null;

        /*
        |--------------------------------------------------------------------------
        | UNIDADE DE ORIGEM
        |--------------------------------------------------------------------------
        */

        if (!empty($idUnidadeOrigem)) {

            $unidadeOrigem =
                Unidade::find(
                    $idUnidadeOrigem
                );

            if ($unidadeOrigem) {

                $origemEmail =
                    $unidadeOrigem->unidade;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | UNIDADE DE DESTINO
        |--------------------------------------------------------------------------
        */

        if (!empty($idUnidadeDestino)) {

            $unidadeDestino =
                Unidade::find(
                    $idUnidadeDestino
                );

            if ($unidadeDestino) {

                $destinoEmail =
                    $unidadeDestino->unidade;
            }
        }

        return [
            $origemEmail ?: '-',
            $destinoEmail ?: '-',
        ];
    }
}