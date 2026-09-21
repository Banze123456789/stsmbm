<?php

namespace App\Jobs;

use App\Models\ReservaSalas\ReservaSala;
use App\Services\ReservaSalas\ReservaSalaEmailService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class EnviarReservaSalaEmailJob implements ShouldQueue
{
    use Queueable;

    public function __construct(
        public int $reservaSalaId,
        public string $tipo
    ) {
    }

    public function handle(ReservaSalaEmailService $emailService): void
    {
        $solicitacao = ReservaSala::find($this->reservaSalaId);

        if (!$solicitacao) {
            Log::error(
                'RESERVA SALAS - Job de e-mail: reserva não encontrada.',
                [
                    'reserva_id' => $this->reservaSalaId,
                    'tipo' => $this->tipo,
                ]
            );

            return;
        }

        if ($this->tipo === 'agendamento') {
            $emailService->enviarAgendamento($solicitacao);
            return;
        }

        if ($this->tipo === 'cancelamento') {
            $emailService->enviarCancelamento($solicitacao);
            return;
        }

        Log::error(
            'RESERVA SALAS - Job de e-mail: tipo inválido.',
            [
                'reserva_id' => $this->reservaSalaId,
                'tipo' => $this->tipo,
            ]
        );
    }
}
