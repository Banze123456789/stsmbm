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

class FinalizacaoSedeController extends Controller
{
    private function unidadeCta(Request $request): int
    {
        $usuario = $request->user();
        $id = (int) $request->session()->get('idunidade', $usuario->idunidade);
        abort_unless((bool) Unidade::where('idunidade', $id)->value('is_cta'), 403);

        return $id;
    }

    public function index(Request $request): View
    {
        $this->unidadeCta($request);

        $dados = $request->validate([
            'data_inicial' => ['nullable', 'date'],
            'data_final' => ['nullable', 'date', 'after_or_equal:data_inicial'],
            'unidade_origem_id' => ['nullable', 'integer', 'exists:unidades,idunidade'],
            'lacre' => ['nullable', 'string', 'max:60', 'regex:/^[0-9]+$/'],
        ]);

        $movimentacoes = ProtocoloEnvioMovimentacao::query()
            ->with(['protocolo.itens.categoria', 'protocolo.itens.tipoItem', 'unidadeOrigem:idunidade,unidade'])
            ->where('acao', 'cta_finalizacao_sede')
            ->when($dados['data_inicial'] ?? null, fn ($q, $v) => $q->whereDate('data_movimentacao', '>=', $v))
            ->when($dados['data_final'] ?? null, fn ($q, $v) => $q->whereDate('data_movimentacao', '<=', $v))
            ->when($dados['unidade_origem_id'] ?? null, fn ($q, $v) => $q->where('unidade_origem_id', $v))
            ->when($dados['lacre'] ?? null, fn ($q, $v) => $q->where('detalhes->lacre_novo', trim($v)))
            ->orderByDesc('data_movimentacao')
            ->paginate(30)
            ->withQueryString();

        $unidades = Unidade::whereIn('idunidade', function ($q) {
            $q->select('unidade_origem_id')
                ->from('malote_protocolo_movimentacoes')
                ->where('acao', 'cta_finalizacao_sede')
                ->whereNotNull('unidade_origem_id')
                ->distinct();
        })->orderBy('unidade')->get(['idunidade', 'unidade']);

        return view('malote.fila-destinos.sede.index', compact('movimentacoes', 'unidades', 'dados'));
    }

    /**
     * Abre a relação de impressão da remessa física selecionada.
     * O agrupamento usa o mesmo instante gravado pela transação em todos
     * os movimentos da remessa, além do lacre e da ação específica da SEDE.
     */
    public function imprimir(Request $request, int $id): View
    {
        $this->unidadeCta($request);

        $movimentoSelecionado = ProtocoloEnvioMovimentacao::query()
            ->where('acao', 'cta_finalizacao_sede')
            ->findOrFail($id);

        $detalhesSelecionado = $movimentoSelecionado->detalhes ?? [];
        $lacre = (string) data_get($detalhesSelecionado, 'lacre_novo', '');

        abort_unless($lacre !== '' && $movimentoSelecionado->data_movimentacao, 404);

        $movimentacoes = ProtocoloEnvioMovimentacao::query()
            ->with([
                'protocolo.itens.categoria',
                'protocolo.itens.tipoItem',
                'unidadeOrigem:idunidade,unidade',
            ])
            ->where('acao', 'cta_finalizacao_sede')
            ->where('data_movimentacao', $movimentoSelecionado->data_movimentacao)
            ->where('detalhes->lacre_novo', $lacre)
            ->orderBy('id')
            ->get();

        abort_if($movimentacoes->isEmpty(), 404);

        $primeira = $movimentacoes->first();
        $sede = Unidade::where('idunidade', $primeira->unidade_destino_id)->first();
        $nomeDestino = $sede?->unidade ?: 'CENTRO DE ESTUDOS E PESQUISAS "DR JOÃO AMORIM"';

        return view('malote.fila-destinos.sede.imprimir', [
            'movimentacoes' => $movimentacoes,
            'lacre' => $lacre,
            'numeroRemessa' => $lacre,
            'dataEmissao' => $primeira->data_movimentacao,
            'nomeDestino' => $nomeDestino,
            'nomeOrigem' => 'COORDENAÇÃO TÉCNICO ADMINISTRATIVA - R006 - SP - SÃO PAULO',
        ]);
    }

    public function finalizar(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $this->unidadeCta($request);

        $dados = $request->validate([
            'unidade_destino_id' => ['required', 'integer', 'exists:unidades,idunidade'],
            'lacre' => ['required', 'string', 'max:60', 'regex:/^[0-9]+$/'],
            'protocolos' => ['required', 'array', 'min:1'],
            'protocolos.*' => ['required', 'integer', 'distinct'],
        ], [
            'lacre.required' => 'Informe o novo lacre da remessa para a SEDE.',
            'lacre.regex' => 'O lacre deve conter somente números.',
            'protocolos.required' => 'Selecione ao menos um protocolo.',
            'protocolos.min' => 'Selecione ao menos um protocolo.',
        ]);

        $sede = Unidade::where('idunidade', $dados['unidade_destino_id'])
            ->whereRaw('UPPER(TRIM(unidade)) = ?', ['SEDE'])
            ->first();

        if (!$sede) {
            return back()->withInput()->withErrors([
                'unidade_destino_id' => 'A finalização especial só pode ser utilizada para a unidade SEDE.',
            ]);
        }

        try {
            DB::transaction(function () use ($dados, $usuario, $sede) {
                $ids = array_map('intval', $dados['protocolos']);
                $lacre = trim($dados['lacre']);
                $protocolos = ProtocoloEnvio::whereIn('id', $ids)
                    ->where('unidade_destino_id', $sede->idunidade)
                    ->where('status', 'aguardando_malote')
                    ->lockForUpdate()
                    ->get();

                if ($protocolos->count() !== count($ids)) {
                    throw new RuntimeException('Um ou mais protocolos não estão mais disponíveis na fila da SEDE. Atualize a tela e tente novamente.');
                }

                $data = now();
                foreach ($protocolos as $protocolo) {
                    $statusAnterior = $protocolo->status;
                    $lacreAnterior = $protocolo->lacre;

                    // Não registra recebimento eletrônico nem preenche data_envio.
                    $protocolo->update([
                        'lacre' => $lacre,
                        'status' => 'finalizado_sede',
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);

                    ProtocoloEnvioMovimentacao::create([
                        'protocolo_id' => $protocolo->id,
                        'acao' => 'cta_finalizacao_sede',
                        'status_anterior' => $statusAnterior,
                        'status_novo' => 'finalizado_sede',
                        'unidade_origem_id' => $protocolo->unidade_origem_id,
                        'unidade_destino_id' => $sede->idunidade,
                        'usuario_id' => $usuario->getAuthIdentifier(),
                        'justificativa' => 'CTA finalizou a remessa física do protocolo para a SEDE. Não há recebimento eletrônico.',
                        'detalhes' => [
                            'lacre_anterior' => $lacreAnterior,
                            'lacre_novo' => $lacre,
                            'data_finalizacao' => $data->toDateTimeString(),
                            'destino_especial' => 'SEDE',
                            'total_protocolos_remessa' => count($ids),
                        ],
                        'data_movimentacao' => $data,
                    ]);
                }
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['finalizacao_sede' => $e->getMessage()]);
        }

        return redirect()->route('malote.fila-destinos.index')
            ->with('success', 'Remessa para a SEDE finalizada e registrada com sucesso.');
    }
}
