<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EnviarEmailRecebimentoCta implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;
    public int $timeout = 90;

    public function __construct(public int $notificacaoId)
    {
    }

    public function handle(): void
    {
        $registro = DB::table('malote_cta_notificacoes as n')
            ->join('malote_protocolos as p', 'p.id', '=', 'n.protocolo_id')
            ->join('unidades as u', 'u.idunidade', '=', 'p.unidade_origem_id')
            ->leftJoin('malote_cta_setores_recebimento as s', 's.id', '=', 'p.setor_cta_id')
            ->leftJoin('usuarios as usr', 'usr.id', '=', 'p.profissional_cta_id')
            ->where('n.id', $this->notificacaoId)
            ->select(
                'n.*',
                'p.numero_protocolo',
                's.nome as setor_nome',
                'usr.nome as profissional_nome',
                'u.unidade as unidade_origem'
            )
            ->first();

        if (!$registro) {
            return;
        }

        $responsavel = trim((string) ($registro->profissional_nome ?? ''));
        $setor = trim((string) ($registro->setor_nome ?? ''));

        if ($responsavel === '') {
            $responsavel = 'Responsável';
        }

        if ($setor === '') {
            $setor = 'setor';
        }

        $corpo = "Prezado(a) {$responsavel} - {$setor},\n\n"
            . "Informamos que o protocolo abaixo foi recebido com sucesso e está disponível para retirada.\n\n"
            . "Protocolo nº {$registro->numero_protocolo} | Unidade de Origem: {$registro->unidade_origem} | A/C: Jessica Proença\n\n"
            . "A retirada deve ser feita em até 48 horas com Jéssica Proença Severo, no Setor Administrativo – CTA.\n\n"
            . "Após a retirada, é necessário realizar a validação dos ITENS RECEBIDOS (http://sis20.cejam.org.br/) no SIS-Protocolos.\n"
            . "Caso as descrições informadas pela unidade de origem não estejam corretas, o item deverá ser recusado.\n\n"
            . "Em caso de dúvidas, entre em contato com o setor de Tecnologia da Informação com os dados do protocolo.\n\n"
            . "Acesse o SIS20 (https://sis20.cejam.org.br/index.php) para visualizar o protocolo.\n\n"
            . "Este e-mail é gerado automaticamente pelo sistema, não é necessário respondê-lo.";

        Mail::raw($corpo, function ($message) use ($registro) {
            $message->to($registro->email_destino)
                ->subject('SIS20 - Protocolo recebido e disponível para retirada - ' . $registro->numero_protocolo);

            if (!empty($registro->email_copia)) {
                $message->cc($registro->email_copia);
            }
        });

        DB::table('malote_cta_notificacoes')->where('id', $this->notificacaoId)->update([
            'status' => 'enviado',
            'erro' => null,
            'enviado_em' => now(),
            'updated_at' => now(),
        ]);
    }

    public function failed(Throwable $exception): void
    {
        DB::table('malote_cta_notificacoes')->where('id', $this->notificacaoId)->update([
            'status' => 'falhou',
            'erro' => mb_substr($exception->getMessage(), 0, 60000),
            'updated_at' => now(),
        ]);
    }
}
