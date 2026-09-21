<?php

namespace App\Jobs;

use App\Models\Transportes\Agendamento;
use App\Services\Transportes\AgendamentoEmailService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class EnviarConfirmacaoAgendamento implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public Agendamento $agendamento;

    public function __construct(Agendamento $agendamento)
    {
        $this->agendamento = $agendamento;
    }

    public function handle(AgendamentoEmailService $agendamentoEmailService): void
    {
        $agendamentoEmailService->enviarConfirmacao(
            $this->agendamento
        );
    }
}
