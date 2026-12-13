<?php

namespace App\Http\Controllers\Malote\Malotes;

use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Models\Unidade;
use App\Services\Malote\BloqueioUnidadeNaoConformidadeService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

class CriarMaloteController extends Controller
{
    public function create(Request $request): View|RedirectResponse
    {
        $usuario = $request->user();
        $unidadeOrigemId = (int) $request->session()->get('idunidade', $usuario->idunidade ?? 0);

        if (!$unidadeOrigemId) {
            return redirect()->route('malote.index')
                ->withErrors(['malote' => 'O usuário logado não possui uma unidade válida vinculada ao cadastro.']);
        }

        $unidadeOrigem = Unidade::query()
            ->where('idunidade', $unidadeOrigemId)
            ->first(['idunidade', 'unidade', 'is_cta']);

        if (!$unidadeOrigem) {
            return redirect()->route('malote.index')
                ->withErrors(['malote' => 'A unidade vinculada ao usuário não foi encontrada.']);
        }

        $unidadeEhCta = (bool) $unidadeOrigem->is_cta;
        $unidadeCta = null;

        if (!$unidadeEhCta) {
            $unidadeCta = Unidade::query()
                ->where('is_cta', true)
                ->orderBy('unidade')
                ->first(['idunidade', 'unidade']);

            if (!$unidadeCta) {
                return redirect()->route('malote.index')
                    ->withErrors(['malote' => 'Não existe unidade CTA configurada.']);
            }
        }

        $protocolos = ProtocoloEnvio::query()
            ->with([
                'unidadeDestino:idunidade,unidade',
                'itens.categoria:id,nome',
                'itens.tipoItem:id,categoria_id,descricao,tipo,observacao',
            ])
            ->where('unidade_origem_id', $unidadeOrigemId)
            ->where('status', 'criado')
            ->whereNull('lacre')
            ->orderBy('created_at')
            ->get();

        $protocolosPorDestino = $protocolos->groupBy('unidade_destino_id');

        return view('malote.malotes.Lacrar', compact(
            'unidadeOrigem',
            'unidadeCta',
            'protocolos',
            'protocolosPorDestino'
        ));
    }

    /**
     * Exclusão lógica de protocolo próprio da CTA ainda não disponibilizado.
     * O registro permanece no banco e a movimentação mantém o histórico.
     */
    public function excluir(Request $request, int $id): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeOrigemId = (int) $request->session()->get('idunidade', $usuario->idunidade ?? 0);

        $unidadeOrigem = Unidade::query()
            ->where('idunidade', $unidadeOrigemId)
            ->first(['idunidade', 'is_cta']);

        if (!$unidadeOrigem || !(bool) $unidadeOrigem->is_cta) {
            return back()->withErrors(['malote' => 'A exclusão está disponível somente para protocolos próprios da CTA.']);
        }

        try {
            DB::transaction(function () use ($id, $usuario, $unidadeOrigemId) {
                $protocolo = ProtocoloEnvio::query()
                    ->whereKey($id)
                    ->lockForUpdate()
                    ->first();

                if (!$protocolo ||
                    (int) $protocolo->unidade_origem_id !== $unidadeOrigemId ||
                    $protocolo->status !== 'criado' ||
                    !empty($protocolo->lacre)) {
                    throw new RuntimeException('Este protocolo não pode ser excluído. Ele pode já ter sido disponibilizado ou movimentado.');
                }

                $statusAnterior = $protocolo->status;
                $statusNovo = 'excluido';

                $protocolo->update([
                    'status' => $statusNovo,
                    'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                ]);

                ProtocoloEnvioMovimentacao::create([
                    'protocolo_id' => $protocolo->id,
                    'acao' => 'excluir_protocolo_cta',
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $statusNovo,
                    'unidade_origem_id' => $unidadeOrigemId,
                    'unidade_destino_id' => $unidadeOrigemId,
                    'usuario_id' => $usuario->getAuthIdentifier(),
                    'justificativa' => 'Exclusão lógica solicitada pela CTA na tela Lacrar e Enviar Malote.',
                    'detalhes' => [
                        'numero_protocolo' => $protocolo->numero_protocolo,
                        'unidade_destino_final_id' => $protocolo->unidade_destino_id,
                        'exclusao_logica' => true,
                    ],
                    'data_movimentacao' => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withErrors(['malote' => $e->getMessage()]);
        }

        return redirect()->route('malotes-envio.create')
            ->with('success', 'Protocolo excluído logicamente. O registro e seu histórico foram preservados.');
    }

    public function store(Request $request): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeOrigemId = (int) $request->session()->get('idunidade', $usuario->idunidade ?? 0);

        $unidadeOrigem = Unidade::query()
            ->where('idunidade', $unidadeOrigemId)
            ->first(['idunidade', 'is_cta']);

        if (!$unidadeOrigemId || !$unidadeOrigem) {
            return back()->withInput()
                ->withErrors(['malote' => 'O usuário logado não possui uma unidade válida vinculada ao cadastro.']);
        }

        $mensagemBloqueio = app(BloqueioUnidadeNaoConformidadeService::class)
            ->mensagemBloqueio($unidadeOrigemId);

        if ($mensagemBloqueio !== null) {
            return back()->withInput()->withErrors(['bloqueio_nao_conformidade' => $mensagemBloqueio]);
        }

        $unidadeEhCta = (bool) $unidadeOrigem->is_cta;
        $unidadeCta = null;

        if (!$unidadeEhCta) {
            $unidadeCta = Unidade::query()
                ->where('is_cta', true)
                ->orderBy('unidade')
                ->first(['idunidade', 'unidade']);

            if (!$unidadeCta) {
                return back()->withInput()
                    ->withErrors(['malote' => 'Não existe unidade CTA configurada.']);
            }
        }

        $regras = [
            'protocolos' => ['required', 'array', 'min:1'],
            'protocolos.*' => ['required', 'integer', 'distinct', 'exists:malote_protocolos,id'],
        ];

        if (!$unidadeEhCta) {
            $regras['numero_lacre'] = ['required', 'string', 'max:60', 'regex:/^[0-9]+$/'];
            $regras['observacao'] = ['nullable', 'string', 'max:5000'];
        }

        $dados = $request->validate($regras, [
            'numero_lacre.required' => 'Informe o número do lacre do malote.',
            'numero_lacre.regex' => 'O número do lacre deve conter somente números.',
            'protocolos.required' => 'Selecione ao menos um protocolo para incluir no malote.',
            'protocolos.min' => 'Selecione ao menos um protocolo para incluir no malote.',
            'protocolos.*.distinct' => 'O mesmo protocolo não pode ser selecionado mais de uma vez.',
        ]);

        try {
            $destinoMalote = DB::transaction(function () use (
                $dados,
                $usuario,
                $unidadeOrigemId,
                $unidadeEhCta,
                $unidadeCta
            ) {
                $protocolos = ProtocoloEnvio::query()
                    ->whereIn('id', $dados['protocolos'])
                    ->lockForUpdate()
                    ->get();

                if ($protocolos->count() !== count($dados['protocolos'])) {
                    throw new RuntimeException('Um ou mais protocolos selecionados não foram encontrados.');
                }

                foreach ($protocolos as $protocolo) {
                    if (
                        (int) $protocolo->unidade_origem_id !== $unidadeOrigemId ||
                        $protocolo->status !== 'criado' ||
                        !empty($protocolo->lacre)
                    ) {
                        throw new RuntimeException(
                            'O protocolo ' . $protocolo->numero_protocolo .
                            ' não está disponível para montagem deste malote.'
                        );
                    }
                }

                if ($unidadeEhCta) {
                    $destinosIds = $protocolos->pluck('unidade_destino_id')
                        ->filter()
                        ->unique()
                        ->values();

                    if ($destinosIds->count() === 0 || $destinosIds->count() !== $protocolos->count()) {
                        throw new RuntimeException(
                            'Todos os protocolos selecionados precisam possuir uma unidade de destino válida.'
                        );
                    }

                    $destinosValidos = Unidade::query()
                        ->whereIn('idunidade', $destinosIds)
                        ->pluck('idunidade')
                        ->map(fn ($id) => (int) $id);

                    if ($destinosValidos->count() !== $destinosIds->count()) {
                        throw new RuntimeException('Uma ou mais unidades de destino dos protocolos não foram encontradas.');
                    }

                    // CTA não lacra nesta etapa: os protocolos aguardam o
                    // agrupamento final, quando o lacre consolidado será informado.
                    $agora = now();

                    foreach ($protocolos as $protocolo) {
                        $statusAnterior = $protocolo->status;
                        $statusNovo = 'aguardando_malote';

                        $protocolo->update([
                            'lacre' => null,
                            'unidade_recebimento_atual_id' => $unidadeOrigemId,
                            'status' => $statusNovo,
                            'data_envio' => null,
                            'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                        ]);

                        ProtocoloEnvioMovimentacao::create([
                            'protocolo_id' => $protocolo->id,
                            'acao' => 'cta_disponibilizar_fila_destinos',
                            'status_anterior' => $statusAnterior,
                            'status_novo' => $statusNovo,
                            'unidade_origem_id' => $unidadeOrigemId,
                            'unidade_destino_id' => $unidadeOrigemId,
                            'usuario_id' => $usuario->getAuthIdentifier(),
                            'justificativa' => $unidadeEhCta ? null : ($dados['observacao'] ?? null),
                            'detalhes' => [
                                'unidade_recebimento_atual_id' => $unidadeOrigemId,
                                'unidade_destino_final_id' => $protocolo->unidade_destino_id,
                                'aguardando_fila_destinos' => true,
                                'quantidade_protocolos' => $protocolos->count(),
                            ],
                            'data_movimentacao' => $agora,
                        ]);
                    }

                    return 'Fila de Destinos';
                }

                // Fluxo original das unidades: preservado.
                $agora = now();

                foreach ($protocolos as $protocolo) {
                    $statusAnterior = $protocolo->status;
                    $destinoFinalEhCta = (int) $protocolo->unidade_destino_id === (int) $unidadeCta->idunidade;
                    $statusNovo = $destinoFinalEhCta ? 'enviado' : 'encaminhamento';

                    $protocolo->update([
                        'lacre' => $dados['numero_lacre'],
                        'unidade_recebimento_atual_id' => $unidadeCta->idunidade,
                        'status' => $statusNovo,
                        'data_envio' => $agora,
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);

                    ProtocoloEnvioMovimentacao::create([
                        'protocolo_id' => $protocolo->id,
                        'acao' => 'lacrar_malote_encaminhamento_cta',
                        'status_anterior' => $statusAnterior,
                        'status_novo' => $statusNovo,
                        'unidade_origem_id' => $unidadeOrigemId,
                        'unidade_destino_id' => $unidadeCta->idunidade,
                        'usuario_id' => $usuario->getAuthIdentifier(),
                        'justificativa' => $dados['observacao'] ?? null,
                        'detalhes' => [
                            'numero_lacre' => $dados['numero_lacre'],
                            'unidade_recebimento_atual_id' => $unidadeCta->idunidade,
                            'unidade_destino_final_id' => $protocolo->unidade_destino_id,
                            'destino_final_cta' => $destinoFinalEhCta,
                            'quantidade_protocolos' => $protocolos->count(),
                        ],
                        'data_movimentacao' => $agora,
                    ]);
                }

                return $unidadeCta->unidade;
            });
        } catch (RuntimeException $e) {
            return back()->withInput()
                ->withErrors(['malote' => $e->getMessage()]);
        }

        $mensagem = $unidadeEhCta
            ? 'Protocolos disponibilizados na Fila de Destinos. O lacre será informado no agrupamento final.'
            : 'Malote com lacre ' . $dados['numero_lacre'] . ' lacrado e enviado para a CTA com sucesso.';

        if ($unidadeEhCta) {
            return redirect()->route('malotes-envio.create')->with('success', $mensagem);
        }

        return redirect()->route('malotes-envio.index')->with('success', $mensagem);
    }
}
