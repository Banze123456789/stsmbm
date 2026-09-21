<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class EnviarComprovanteVotacao implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    /**
     * E-mail do eleitor.
     */
    public string $email;

    /**
     * Caminho físico do comprovante PDF.
     */
    public string $filePath;

    /**
     * Título do evento.
     */
    public string $eventoTitulo;

    /**
     * Protocolo do voto.
     */
    public string $protocolo;

    /**
     * Cria o Job.
     */
    public function __construct(
        string $email,
        string $filePath,
        string $eventoTitulo,
        string $protocolo
    ) {
        $this->email = $email;
        $this->filePath = $filePath;
        $this->eventoTitulo = $eventoTitulo;
        $this->protocolo = $protocolo;
    }

    /**
     * Executa o envio do e-mail.
     */
    public function handle(): void
    {
        if (! file_exists($this->filePath)) {
            return;
        }
 
        Mail::raw(
            "Seu voto foi registrado com sucesso!\n\n"
            . "Evento: {$this->eventoTitulo}\n"
            . "Protocolo: {$this->protocolo}",
            function ($message) {
                $message
                    ->to($this->email)
                    ->subject('Comprovante de votação')
                    ->attach($this->filePath);
            }
        );
    }
}