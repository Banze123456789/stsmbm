<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Solicitacao;
use App\Models\Transportes\TipoServico;
use App\Models\Unidade;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;

class CancelamentoEmailService
{
    /**
     * Envia o e-mail de cancelamento da solicitação.
     *
     * O cancelamento da solicitação não depende do sucesso
     * do envio do e-mail.
     */
    public function enviar(
        Solicitacao $solicitacao,
        ?string $motivoCancelamento = null,
        ?Agendamento $agendamento = null
    ): bool
    {
        try {

            /*
            |--------------------------------------------------------------------------
            | SOLICITANTE
            |--------------------------------------------------------------------------
            */

            $usuario = User::find(
                $solicitacao->id_usuario_solicitante
            );

            if (!$usuario) {

                Log::warning(
                    'TRANSPORTES - E-mail de cancelamento não enviado: solicitante não encontrado.',
                    [
                        'solicitacao_id' => $solicitacao->id,
                        'id_usuario_solicitante' => $solicitacao->id_usuario_solicitante,
                    ]
                );

                return false;
            }


            /*
            |--------------------------------------------------------------------------
            | E-MAIL
            |--------------------------------------------------------------------------
            */

            $email = trim(
                (string) (
                    $usuario->email ?? ''
                )
            );

            $emailCopia = trim(
                (string) (
                    User::whereKey($usuario->id)->value('email_copia') ?? ''
                )
            );

            if ($email === '') {

                Log::warning(
                    'TRANSPORTES - E-mail de cancelamento não enviado: solicitante sem e-mail.',
                    [
                        'solicitacao_id' => $solicitacao->id,
                        'usuario_id' => $usuario->id,
                        'usuario_nome' => $usuario->nome,
                    ]
                );

                return false;
            }


            /*
            |--------------------------------------------------------------------------
            | TIPO DO SERVIÇO
            |--------------------------------------------------------------------------
            */

            $tipoServico =
                TipoServico::find(
                    $solicitacao->tipo_servico_id
                );

            $tipoServicoDescricao =
                $tipoServico->descricao
                ?? match (
                    (int) $solicitacao->tipo_servico_id
                ) {
                    1 => 'Transporte de Passageiros',
                    2 => 'Motoboy',
                    3 => 'Remanejamento de Vacinas',
                    default => 'Transporte',
                };


            /*
            |--------------------------------------------------------------------------
            | ORIGEM
            |--------------------------------------------------------------------------
            |
            | Passageiros:
            |   utiliza o campo origem.
            |
            | Motoboy / Remanejamento:
            |   quando existir unidade de origem, utiliza o nome da unidade.
            |
            | Caso seja "Outros", utiliza o campo origem.
            |
            */

            $origemEmail =
                $solicitacao->origem ?? null;

            if (
                in_array(
                    (int) $solicitacao->tipo_servico_id,
                    [2, 3],
                    true
                )
            ) {

                if (!empty($solicitacao->id_unidade_origem)) {

                    $unidadeOrigem =
                        Unidade::find(
                            $solicitacao->id_unidade_origem
                        );

                    if ($unidadeOrigem) {

                        $origemEmail =
                            $unidadeOrigem->unidade;
                    }
                }
            }

            $origemEmail =
                $origemEmail ?: '-';


            /*
            |--------------------------------------------------------------------------
            | DESTINO
            |--------------------------------------------------------------------------
            */

            $destinoEmail =
                $solicitacao->destino ?? null;

            if (
                in_array(
                    (int) $solicitacao->tipo_servico_id,
                    [2, 3],
                    true
                )
            ) {

                if (!empty($solicitacao->id_unidade_destino)) {

                    $unidadeDestino =
                        Unidade::find(
                            $solicitacao->id_unidade_destino
                        );

                    if ($unidadeDestino) {

                        $destinoEmail =
                            $unidadeDestino->unidade;
                    }
                }
            }

            $destinoEmail =
                $destinoEmail ?: '-';


            /*
            |--------------------------------------------------------------------------
            | DATA E HORA DA SAÍDA
            |--------------------------------------------------------------------------
            */

            $dataSaida = null;

            if ($solicitacao->data_saida) {

                $dataSaida =
                    Carbon::parse(
                        $solicitacao->data_saida
                    )->format('d/m/Y');
            }


            $horaSaida = null;

            if ($solicitacao->hora_saida) {

                $horaSaida =
                    substr(
                        (string) $solicitacao->hora_saida,
                        0,
                        5
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | RETORNO
            |--------------------------------------------------------------------------
            */

            $dataRetorno = null;

            if (
                $solicitacao->necessita_retorno
                && $solicitacao->data_retorno
            ) {

                $dataRetorno =
                    Carbon::parse(
                        $solicitacao->data_retorno
                    )->format('d/m/Y');
            }


            $horaRetorno = null;

            if (
                $solicitacao->necessita_retorno
                && $solicitacao->hora_retorno
            ) {

                $horaRetorno =
                    substr(
                        (string) $solicitacao->hora_retorno,
                        0,
                        5
                    );
            }


            /*
            |--------------------------------------------------------------------------
            | MOTIVO DO CANCELAMENTO
            |--------------------------------------------------------------------------
            */

            $motivoCancelamento =
                trim(
                    (string) (
                        $motivoCancelamento
                        ?? $solicitacao->justificativa_cancelamento
                        ?? ''
                    )
                );

            if ($motivoCancelamento === '') {

                $motivoCancelamento =
                    'Não informado.';
            }


            /*
            |--------------------------------------------------------------------------
            | ENVIO
            |--------------------------------------------------------------------------
            */

            Log::info(
                'TRANSPORTES - TENTANDO ENVIAR E-MAIL DE CANCELAMENTO.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'usuario_id' => $usuario->id,
                    'destinatario' => $email,
                    'tipo_servico' => $tipoServicoDescricao,
                    'origem' => $origemEmail,
                    'destino' => $destinoEmail,
                ]
            );


            Mail::send(
                'transportes.emails.cancelamento',
                [
                    'solicitacao' => $solicitacao,

                    'usuario' => $usuario,

                    /*
                    |--------------------------------------------------------------------------
                    | Mantemos exatamente os nomes utilizados
                    | pela View de cancelamento.
                    |--------------------------------------------------------------------------
                    */

                    'origemEmail' => $origemEmail,

                    'destinoEmail' => $destinoEmail,

                    'motivoCancelamento' => $motivoCancelamento,

                    /*
                    | Não existe agendamento nesse fluxo de
                    | cancelamento administrativo de solicitação.
                    */
                    'agendamento' => $agendamento,

                    /*
                    | Informações adicionais disponíveis caso a
                    | View precise utilizar futuramente.
                    */
                    'tipoServico' => $tipoServicoDescricao,

                    'dataSaida' => $dataSaida,

                    'horaSaida' => $horaSaida,

                    'dataRetorno' => $dataRetorno,

                    'horaRetorno' => $horaRetorno,
                ],
                function ($message) use (
                    $email,
                    $emailCopia,
                    $usuario,
                    $solicitacao
                ) {

                    $message
                        ->to(
                            $email,
                            $usuario->nome ?? 'Solicitante'
                        );

                    if ($emailCopia !== '') {
                        $message->cc($emailCopia);
                    }

                    $message->subject(
                        'Solicitação de Transporte Cancelada - #'
                        . $solicitacao->id
                    );
                }
            );


            /*
            |--------------------------------------------------------------------------
            | REGISTRA ENVIO
            |--------------------------------------------------------------------------
            */

            if (
                Schema::hasColumn(
                    'transportes_solicitacoes',
                    'email_cancelamento_enviado'
                )
            ) {

                $solicitacao
                    ->email_cancelamento_enviado = true;

                $solicitacao->save();
            }


            Log::info(
                'TRANSPORTES - E-MAIL DE CANCELAMENTO ENVIADO COM SUCESSO.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'usuario_id' => $usuario->id,
                    'email' => $email,
                ]
            );


            return true;

        } catch (\Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | NÃO DESFAZER O CANCELAMENTO
            |--------------------------------------------------------------------------
            |
            | A solicitação já foi cancelada.
            | Um problema no SMTP/e-mail não deve desfazer
            | o cancelamento.
            |
            */

            Log::error(
                'TRANSPORTES - ERRO AO ENVIAR E-MAIL DE CANCELAMENTO.',
                [
                    'solicitacao_id' => $solicitacao->id,
                    'usuario_id' => $usuario->id ?? null,
                    'email' => $email ?? null,
                    'classe' => get_class($e),
                    'mensagem' => $e->getMessage(),
                    'arquivo' => $e->getFile(),
                    'linha' => $e->getLine(),
                ]
            );

            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ENVIA CANCELAMENTO DA VIAGEM
    |--------------------------------------------------------------------------
    |
    | Mantém o envio pelo mesmo Service e permite que o Job informe
    | explicitamente o motivo gravado no Agendamento.
    |
    */

    public function enviarCancelamentoViagem(
        Solicitacao $solicitacao,
        string $motivoCancelamento,
        ?Agendamento $agendamento = null
    ): bool {

        return $this->enviar(
            $solicitacao,
            $motivoCancelamento,
            $agendamento
        );
    }

}