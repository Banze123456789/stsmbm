<?php

namespace App\Jobs;

use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Solicitacao;
use App\Services\Transportes\CancelamentoEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnviarCancelamento implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /*
    |--------------------------------------------------------------------------
    | ID DA SOLICITAÇÃO
    |--------------------------------------------------------------------------
    */

    public int $solicitacaoId;

    public function __construct(Solicitacao $solicitacao)
    {
        $this->solicitacaoId =
            (int) $solicitacao->id;
    }


    /*
    |--------------------------------------------------------------------------
    | EXECUÇÃO DO JOB
    |--------------------------------------------------------------------------
    */

    public function handle(
        CancelamentoEmailService $cancelamentoEmailService
    ): void {

        /*
        |--------------------------------------------------------------------------
        | Busca novamente a solicitação no banco
        |--------------------------------------------------------------------------
        |
        | O Controller grava o cancelamento antes de colocar o Job na fila.
        | Por isso buscamos o registro atualizado aqui.
        |
        */

        $solicitacao =
            Solicitacao::findOrFail(
                $this->solicitacaoId
            );


        /*
        |--------------------------------------------------------------------------
        | Busca o agendamento cancelado
        |--------------------------------------------------------------------------
        |
        | No cancelamento da viagem, o motivo é gravado em:
        |
        | transportes_agendamentos.motivo_cancelamento
        |
        | e não em:
        |
        | transportes_solicitacoes.justificativa_cancelamento
        |
        */

        $agendamento =
            Agendamento::where(
                'solicitacao_id',
                $solicitacao->id
            )
                ->where(
                    'status',
                    'CANCELADO'
                )
                ->orderByDesc('id')
                ->first();


        /*
        |--------------------------------------------------------------------------
        | MOTIVO DO CANCELAMENTO
        |--------------------------------------------------------------------------
        */

        $motivoCancelamento = '';

        if ($agendamento) {

            $motivoCancelamento =
                trim(
                    (string) (
                        $agendamento->motivo_cancelamento
                        ?? ''
                    )
                );
        }


        /*
        |--------------------------------------------------------------------------
        | FALLBACK
        |--------------------------------------------------------------------------
        |
        | Para os cancelamentos administrativos que gravam o motivo
        | diretamente na solicitação, utilizamos justificativa_cancelamento.
        |
        */

        if ($motivoCancelamento === '') {

            $motivoCancelamento =
                trim(
                    (string) (
                        $solicitacao->justificativa_cancelamento
                        ?? ''
                    )
                );
        }


        /*
        |--------------------------------------------------------------------------
        | GARANTE UM VALOR PARA A VIEW
        |--------------------------------------------------------------------------
        */

        if ($motivoCancelamento === '') {

            $motivoCancelamento =
                'Não informado.';
        }


        /*
        |--------------------------------------------------------------------------
        | ENVIA O E-MAIL
        |--------------------------------------------------------------------------
        |
        | IMPORTANTE:
        | O Service correto é enviarCancelamentoViagem().
        |
        | Ele recebe explicitamente o motivo e o agendamento.
        |
        */

        $cancelamentoEmailService->enviarCancelamentoViagem(
            $solicitacao,
            $motivoCancelamento,
            $agendamento
        );
    }
}
