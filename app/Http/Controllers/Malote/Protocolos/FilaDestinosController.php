<?php

namespace App\Http\Controllers\Malote\Protocolos;

use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class FilaDestinosController extends Controller
{
    /**
     * Exibe a fila de destinos.
     *
     * A tela abre sem protocolos. A consulta só é executada para a unidade
     * selecionada, mantendo a fila mais leve e objetiva para a CTA.
     */
    public function index(Request $request): View
    {
        $usuario = $request->user();

        $unidadeAtivaId = (int) $request->session()->get(
            'idunidade',
            $usuario->idunidade
        );

        $unidadeEhCta = Unidade::query()
            ->where('idunidade', $unidadeAtivaId)
            ->value('is_cta');

        abort_unless((bool) $unidadeEhCta, 403);

        // Lista somente destinos que possuem protocolos aguardando organização.
        $destinosComPendencias = ProtocoloEnvio::query()
            ->select('unidade_destino_id')
            ->where('status', 'aguardando_malote')
            ->whereNotNull('unidade_destino_id')
            ->distinct();

        $unidadesDestino = Unidade::query()
            ->whereIn('idunidade', $destinosComPendencias)
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade']);

        // Nenhum destino selecionado significa tela vazia, sem buscar protocolos.
        $destinoSelecionadoId = $request->filled('unidade_destino_id')
            ? (int) $request->input('unidade_destino_id')
            : null;

        $protocolosPorDestino = collect();

        // Só consulta os protocolos se o destino estiver entre as unidades
        // que possuem pendências. A validação evita consultas por IDs arbitrários.
        if (
            $destinoSelecionadoId &&
            $unidadesDestino->contains('idunidade', $destinoSelecionadoId)
        ) {
            $protocolos = ProtocoloEnvio::query()
                ->with([
                    'unidadeOrigem:idunidade,unidade',
                    'unidadeDestino:idunidade,unidade',
                    // Itens excluídos permanecem no histórico, mas não aparecem
                    // como conteúdo disponível para organização.
                    'itens' => function ($query) {
                        $query->whereNull('excluido_em');
                    },
                    'itens.categoria',
                    'itens.tipoItem',
                ])
                ->where('status', 'aguardando_malote')
                ->where('unidade_destino_id', $destinoSelecionadoId)
                ->orderBy('numero_protocolo')
                ->get();

            if ($protocolos->isNotEmpty()) {
                $protocolosPorDestino = $protocolos->groupBy('unidade_destino_id');
            } else {
                // Se a pendência foi processada entre a montagem da lista e a
                // consulta, não mantém o destino selecionado como se houvesse fila.
                $destinoSelecionadoId = null;
            }
        } elseif ($destinoSelecionadoId) {
            // ID inválido ou unidade sem pendências.
            $destinoSelecionadoId = null;
        }

        return view('malote.fila-destinos.index', compact(
            'unidadesDestino',
            'destinoSelecionadoId',
            'protocolosPorDestino'
        ));
    }

    /**
     * Monta um novo envio para uma unidade de destino.
     *
     * Não altera o fluxo de conferência ou recebimento.
     */
    public function enviar(Request $request): RedirectResponse
    {
        $usuario = $request->user();

        $unidadeAtivaId = (int) $request->session()->get(
            'idunidade',
            $usuario->idunidade
        );

        $unidadeEhCta = Unidade::query()
            ->where('idunidade', $unidadeAtivaId)
            ->value('is_cta');

        if (!(bool) $unidadeEhCta) {
            abort(403);
        }

        $dados = $request->validate([
            'unidade_destino_id' => [
                'required',
                'integer',
                'exists:unidades,idunidade',
            ],
            'lacre' => [
                'required',
                'string',
                'max:60',
                'regex:/^[0-9]+$/',
            ],
            'protocolos' => [
                'required',
                'array',
                'min:1',
            ],
            'protocolos.*' => [
                'required',
                'integer',
                'distinct',
            ],
        ], [
            'lacre.required' => 'Informe o novo número do lacre.',
            'lacre.regex' => 'O lacre deve conter somente números.',
            'protocolos.required' => 'Selecione ao menos um protocolo.',
            'protocolos.min' => 'Selecione ao menos um protocolo.',
        ]);

        try {
            DB::transaction(function () use ($dados, $usuario) {
                $unidadeDestinoId = (int) $dados['unidade_destino_id'];
                $ids = array_map('intval', $dados['protocolos']);
                $novoLacre = trim($dados['lacre']);

                $protocolos = ProtocoloEnvio::query()
                    ->whereIn('id', $ids)
                    ->where('unidade_destino_id', $unidadeDestinoId)
                    ->where('status', 'aguardando_malote')
                    ->lockForUpdate()
                    ->get();

                if ($protocolos->count() !== count($ids)) {
                    throw new RuntimeException(
                        'Um ou mais protocolos não estão mais disponíveis na fila desta unidade.'
                    );
                }

                foreach ($protocolos as $protocolo) {
                    $lacreAnterior = $protocolo->lacre;
                    $statusAnterior = $protocolo->status;

                    $protocolo->update([
                        'lacre' => $novoLacre,
                        'unidade_recebimento_atual_id' => $unidadeDestinoId,
                        'status' => 'enviado',
                        'data_envio' => now(),
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);

                    ProtocoloEnvioMovimentacao::create([
                        'protocolo_id' => $protocolo->id,
                        'acao' => 'cta_envio_fila_destinos',
                        'status_anterior' => $statusAnterior,
                        'status_novo' => 'enviado',
                        'unidade_origem_id' => $protocolo->unidade_origem_id,
                        'unidade_destino_id' => $unidadeDestinoId,
                        'usuario_id' => $usuario->getAuthIdentifier(),
                        'justificativa' => 'Protocolo organizado pela CTA e encaminhado à unidade de destino com novo lacre.',
                        'detalhes' => [
                            'lacre_anterior' => $lacreAnterior,
                            'lacre_novo' => $novoLacre,
                            'unidade_destino_id' => $unidadeDestinoId,
                            'total_protocolos' => count($ids),
                        ],
                        'data_movimentacao' => now(),
                    ]);
                }
            });
        } catch (RuntimeException $e) {
            return back()
                ->withInput()
                ->withErrors(['fila_destinos' => $e->getMessage()]);
        }

        return redirect()
            ->route('malote.fila-destinos.index', [
                'unidade_destino_id' => $dados['unidade_destino_id'],
            ])
            ->with(
                'success',
                'Protocolos encaminhados à unidade com o novo lacre.'
            );
    }
}
