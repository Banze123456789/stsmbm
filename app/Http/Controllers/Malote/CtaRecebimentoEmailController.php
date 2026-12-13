<?php

namespace App\Http\Controllers\Malote;

use App\Http\Controllers\Controller;
use App\Jobs\EnviarEmailRecebimentoCta;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Unidade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CtaRecebimentoEmailController extends Controller
{
    /**
     * Lista protocolos enviados diretamente ao CTA que aguardam a notificação
     * de recebimento pelo setor responsável.
     */
    public function index(Request $request): View
    {
        $cta = $this->unidadeCta($request);

        $protocolos = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem:idunidade,unidade',
                'unidadeDestino:idunidade,unidade',
                'setorCta:id,nome,email',
                'profissionalCta:id,nome,email,email_copia',
            ])
            ->where('unidade_destino_id', $cta->idunidade)
            ->where('status', 'enviado')
            ->whereNotNull('setor_cta_id')
            ->orderBy('data_envio')
            ->orderBy('id')
            ->get();

        $historicos = DB::table('malote_cta_notificacoes')
            ->whereIn('protocolo_id', $protocolos->pluck('id'))
            ->orderByDesc('id')
            ->get()
            ->groupBy('protocolo_id');

        return view('malote.cta.recebimentos-email', compact('cta', 'protocolos', 'historicos'));
    }

    /** Registra a tentativa e coloca o e-mail na fila usando o Job já existente. */
    public function receber(Request $request, int $id): RedirectResponse
    {
        $cta = $this->unidadeCta($request);

        $protocolo = ProtocoloEnvio::query()
            ->with(['setorCta', 'profissionalCta'])
            ->whereKey($id)
            ->where('unidade_destino_id', $cta->idunidade)
            ->where('status', 'enviado')
            ->whereNotNull('setor_cta_id')
            ->firstOrFail();

        $emailSetor = trim((string) ($protocolo->setorCta->email ?? ''));
        if ($emailSetor !== '' && !filter_var($emailSetor, FILTER_VALIDATE_EMAIL)) {
            $emailSetor = '';
        }

        $emailProfissional = trim((string) ($protocolo->profissionalCta->email ?? ''));
        if ($emailProfissional !== '' && !filter_var($emailProfissional, FILTER_VALIDATE_EMAIL)) {
            $emailProfissional = '';
        }

        if ($emailSetor === '' && $emailProfissional === '') {
            return back()->withErrors([
                'email_recebimento' => 'O setor e o profissional não possuem e-mail válido cadastrado.',
            ]);
        }

        // O setor recebe como destinatário principal; o profissional recebe em cópia.
        // Se não houver e-mail do setor, o profissional passa a ser o destinatário.
        $emailDestino = $emailSetor !== '' ? $emailSetor : $emailProfissional;
        $emailCopia = ($emailSetor !== '' && $emailProfissional !== ''
            && strcasecmp($emailSetor, $emailProfissional) !== 0)
            ? $emailProfissional
            : null;

        $notificacaoId = DB::transaction(function () use ($id, $cta, $request, $emailDestino, $emailCopia) {
            // O bloqueio do protocolo serializa as tentativas para o mesmo registro.
            $protocoloBloqueado = ProtocoloEnvio::query()
                ->whereKey($id)
                ->where('unidade_destino_id', $cta->idunidade)
                ->where('status', 'enviado')
                ->lockForUpdate()
                ->firstOrFail();

            $ultimaPendente = DB::table('malote_cta_notificacoes')
                ->where('protocolo_id', $protocoloBloqueado->id)
                ->where('status', 'na_fila')
                ->exists();

            if ($ultimaPendente) {
                return null;
            }

            $numeroTentativa = (int) DB::table('malote_cta_notificacoes')
                ->where('protocolo_id', $protocoloBloqueado->id)
                ->count() + 1;

            return DB::table('malote_cta_notificacoes')->insertGetId([
                'protocolo_id' => $protocoloBloqueado->id,
                'numero_tentativa' => $numeroTentativa,
                'email_destino' => $emailDestino,
                'email_copia' => $emailCopia,
                'status' => 'na_fila',
                'usuario_id' => $request->user()->getAuthIdentifier(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        if ($notificacaoId === null) {
            return back()->with('info', 'Já existe uma notificação deste protocolo aguardando processamento na fila.');
        }

        EnviarEmailRecebimentoCta::dispatch((int) $notificacaoId);

        return back()->with('success', 'Notificação do protocolo ' . $protocolo->numero_protocolo . ' colocada na fila de envio para o setor e o responsável.');
    }

    private function unidadeCta(Request $request): Unidade
    {
        $unidadeId = (int) $request->session()->get('idunidade', $request->user()->idunidade);

        $unidade = Unidade::query()
            ->where('idunidade', $unidadeId)
            ->firstOrFail();

        abort_unless((bool) $unidade->is_cta, 403, 'Esta funcionalidade é exclusiva da unidade CTA.');

        return $unidade;
    }
}
