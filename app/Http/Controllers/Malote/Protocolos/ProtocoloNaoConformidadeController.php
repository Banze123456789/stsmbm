<?php

namespace App\Http\Controllers\Malote\Protocolos;

use App\Events\MaloteAtualizado;
use App\Http\Controllers\Controller;
use App\Models\Malote\ProtocoloEnvio;
use App\Models\Malote\ProtocoloEnvioMovimentacao;
use App\Models\Malote\ProtocoloEnvioItem;
use App\Models\Malote\ProtocoloEnvioNaoConformidade;
use App\Models\Unidade;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use RuntimeException;

/**
 * Responsável exclusivamente pelo tratamento e validação das não conformidades
 * dos protocolos de envio.
 *
 * As regras dos métodos foram extraídas do ProtocoloEnvioController sem alterar
 * o comportamento existente nesta primeira etapa de separação.
 */
class ProtocoloNaoConformidadeController extends Controller
{

    /**
     * Retorna a unidade selecionada na sessão para aplicar as permissões
     * normais de origem e destino no módulo Protocolos.
     */
    private function unidadeAtiva(Request $request): Unidade
    {
        $usuario = $request->user();
        $unidadeId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        return Unidade::query()
            ->where('idunidade', $unidadeId)
            ->firstOrFail();
    }

    /**
     * Identifica a CTA responsável pela validação da exclusão lógica.
     *
     * Existem dois cenários:
     * 1. Protocolo enviado diretamente à CTA: a CTA é a própria unidade de destino.
     * 2. Protocolo encaminhado pela CTA a outra unidade: a CTA é identificada
     *    pela movimentação de lacração do encaminhamento.
     *
     * A consulta ao histórico tem prioridade para preservar a CTA que realizou
     * o encaminhamento. O destino é utilizado como fallback somente quando ele
     * próprio está cadastrado como CTA.
     */
    private function unidadeCtaResponsavelPeloProtocolo(int $protocoloId): int
    {
        $unidadeCtaId = ProtocoloEnvioMovimentacao::query()
            ->where('protocolo_id', $protocoloId)
            ->where('acao', 'lacrar_malote_encaminhamento_cta')
            ->whereNotNull('unidade_destino_id')
            ->orderByDesc('id')
            ->value('unidade_destino_id');

        if (!$unidadeCtaId) {
            $unidadeCtaId = ProtocoloEnvio::query()
                ->whereKey($protocoloId)
                ->value('unidade_destino_id');
        }

        if (!$unidadeCtaId || !Unidade::query()
            ->where('idunidade', $unidadeCtaId)
            ->where('is_cta', true)
            ->exists()) {
            throw new RuntimeException('Não foi possível identificar a CTA responsável por validar a exclusão lógica.');
        }

        return (int) $unidadeCtaId;
    }

    /**
     * Identifica a CTA como responsável pelo segundo ciclo somente depois
     * que ela efetivamente liberou o protocolo para a fila de destinos.
     */
    private function unidadeCtaDoProtocolo(int $protocoloId): ?int
    {
        $foiEnviadoPelaCta = ProtocoloEnvioMovimentacao::query()
            ->where('protocolo_id', $protocoloId)
            ->where('acao', 'cta_envio_fila_destinos')
            ->exists();

        if (!$foiEnviadoPelaCta) {
            return null;
        }

        return $this->unidadeCtaResponsavelPeloProtocolo($protocoloId);
    }

    /**
     * Lista as não conformidades relacionadas à unidade ativa, seja como
     * responsável pela resposta da origem ou como unidade de validação destino.
     */
    public function naoConformidades(Request $request): View
    {
        $unidade = $this->unidadeAtiva($request);

        $ocorrencias = ProtocoloEnvioNaoConformidade::query()
            ->with([
                'protocolo.unidadeOrigem',
                'protocolo.unidadeDestino',
                'protocolo.movimentacoes.usuario',
                'protocolo.movimentacoes.unidadeOrigem',
                'protocolo.movimentacoes.unidadeDestino',
                'item',
                'usuarioRegistro',
                'usuarioResolucao',
                'unidadeResponsavel',
                'unidadeValidacao',
            ])
            ->where(function ($query) use ($unidade) {
                $query->where(function ($origem) use ($unidade) {
                    $origem->where('status', 'aberto')
                        ->where('unidade_responsavel_id', $unidade->idunidade);
                })->orWhere(function ($destino) use ($unidade) {
                    $destino->where('status', 'aguardando_validacao_destino')
                        ->where('unidade_validacao_id', $unidade->idunidade);
                });
            })
            ->orderByDesc('id')
            ->get();

        // Mantém $cta apenas por compatibilidade com a view já existente.
        // O conteúdo representa a unidade ativa, sem tratamento especial.
        $cta = $unidade;

        return view('malote.protocolos.nao-conformidades.index', compact('unidade', 'cta', 'ocorrencias'));
    }

    /**
     * Mantém o nome do método para compatibilidade com a rota já cadastrada,
     * mas a visualização é autorizada pela participação da unidade ativa
     * na ocorrência (origem responsável ou destino validador).
     */
    public function visualizarNaoConformidadeCta(Request $request, int $id): View|RedirectResponse
    {
        $unidade = $this->unidadeAtiva($request);

        // A ocorrência pertence exclusivamente ao protocolo individual.
        $protocolo = ProtocoloEnvio::query()
            ->with([
                'unidadeOrigem',
                'unidadeDestino',
                'itens' => function ($query) {
                    $query->with(['categoria', 'tipoItem'])->orderBy('id');
                },
                'naoConformidades' => function ($query) use ($unidade) {
                    $query->where(function ($filtro) use ($unidade) {
                        $filtro->where('unidade_responsavel_id', $unidade->idunidade)
                            ->orWhere('unidade_validacao_id', $unidade->idunidade)
                            ->orWhereHas('protocolo', function ($protocolo) use ($unidade) {
                                $protocolo->where('unidade_origem_id', $unidade->idunidade)
                                    ->orWhere('unidade_destino_id', $unidade->idunidade);
                            });
                    })->with([
                        'item',
                        'usuarioRegistro',
                        'usuarioResolucao',
                        'unidadeResponsavel',
                        'unidadeValidacao',
                    ])->orderBy('created_at')->orderBy('id');
                },
                'movimentacoes' => function ($query) {
                    $query->with([
                        'usuario',
                        'unidadeOrigem',
                        'unidadeDestino',
                    ])->orderBy('data_movimentacao')->orderBy('id');
                },
            ])
            ->whereKey($id)
            ->whereHas('naoConformidades', function ($query) use ($unidade) {
                $query->where(function ($filtro) use ($unidade) {
                    $filtro->where('unidade_responsavel_id', $unidade->idunidade)
                        ->orWhere('unidade_validacao_id', $unidade->idunidade)
                        ->orWhereHas('protocolo', function ($protocolo) use ($unidade) {
                            $protocolo->where('unidade_origem_id', $unidade->idunidade)
                                ->orWhere('unidade_destino_id', $unidade->idunidade);
                        });
                })->whereIn('status', ['aberto', 'aguardando_validacao_destino', 'aguardando_recebimento_destino', 'resolvido']);
            })
            ->firstOrFail();

        // A view utiliza o ID da unidade ativa para exibir as ações permitidas.
        // Ele vem da mesma unidade validada acima, respeitando a unidade da sessão.
        $unidadeAtivaId = (int) $unidade->idunidade;

        // Compatibilidade com a view existente, que também recebe a variável $cta.
        $cta = $unidade;

        return view('malote.protocolos.visualizar', compact(
            'unidade',
            'cta',
            'protocolo',
            'unidadeAtivaId'
        ));
    }

    /**
     * Endpoint legado mantido para não quebrar a rota antiga.
     * No módulo Protocolos não existe etapa intermediária de tratamento:
     * a origem responde e a unidade de destino valida diretamente.
     */
    public function validarRespostaCta(Request $request, int $naoConformidadeId): RedirectResponse
    {
        $ocorrencia = ProtocoloEnvioNaoConformidade::query()->findOrFail($naoConformidadeId);

        return redirect()
            ->route('malote-protocolos.visualizar', $ocorrencia->protocolo_id)
            ->withErrors([
                'nao_conformidade' => 'Esta etapa intermediária não faz parte do fluxo de Protocolos. A resposta é registrada pela origem e a validação é realizada diretamente pela unidade de destino.',
            ]);
    }

    public function responderNaoConformidade(Request $request, int $id, int $naoConformidadeId): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);

        $dados = $request->validate([
            'acao_origem' => ['required', 'in:justificar,excluir_item'],
            'resposta' => ['required', 'string', 'min:3', 'max:2000'],
        ], [
            'acao_origem.required' => 'Selecione se deseja registrar uma justificativa ou excluir o item.',
            'resposta.required' => 'Informe a justificativa ou o motivo da exclusão.',
            'resposta.min' => 'A justificativa deve possuir pelo menos 3 caracteres.',
        ]);

        try {
            DB::transaction(function () use ($id, $naoConformidadeId, $unidadeAtivaId, $usuario, $dados) {
                $protocolo = ProtocoloEnvio::query()
                    ->whereKey($id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // No segundo ciclo, a CTA é responsável pela resposta.
                // Nos protocolos comuns, a responsabilidade continua sendo da origem.
                $unidadeCtaId = $this->unidadeCtaDoProtocolo($protocolo->id);
                $cicloCtaDestino = $unidadeCtaId !== null;
                $unidadeResponsavelEsperada = $cicloCtaDestino
                    ? $unidadeCtaId
                    : (int) $protocolo->unidade_origem_id;

                if ($unidadeResponsavelEsperada !== $unidadeAtivaId) {
                    throw new RuntimeException($cicloCtaDestino
                        ? 'Somente a CTA pode tratar esta não conformidade após o encaminhamento ao destino.'
                        : 'Somente a unidade de origem do protocolo pode registrar a justificativa ou excluir o item.');
                }

                $nc = ProtocoloEnvioNaoConformidade::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereKey($naoConformidadeId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($nc->status !== 'aberto') {
                    throw new RuntimeException('Esta ocorrência não está aguardando resposta da unidade de origem.');
                }

                // A resposta retorna sempre ao destino final. No ciclo CTA -> destino,
                // a CTA continua sendo a responsável pela ocorrência até a aceitação final.
                $unidadeDestinoId = (int) $protocolo->unidade_destino_id;
                if ($unidadeDestinoId <= 0) {
                    throw new RuntimeException('O protocolo não possui uma unidade de destino válida.');
                }

                $statusAnterior = $protocolo->status;
                $respostaInformada = trim($dados['resposta']);
                $historicoAnterior = trim((string) $nc->resposta);
                $marcador = 'Resposta da origem (' . now()->format('d/m/Y H:i:s') . '): ' . $respostaInformada;
                $resposta = $historicoAnterior !== ''
                    ? $historicoAnterior . "\n\n" . $marcador
                    : $marcador;

                $snapshotAnterior = $nc->item_snapshot ?? [];
                $snapshotAnterior = is_array($snapshotAnterior) ? $snapshotAnterior : [];
                $itemSnapshot = null;

                if ($dados['acao_origem'] === 'excluir_item') {
                    if (!$nc->item_id) {
                        throw new RuntimeException('O item já está excluído ou não possui vínculo ativo. A ocorrência será mantida para análise da unidade de destino.');
                    }

                    $item = ProtocoloEnvioItem::query()
                        ->where('protocolo_id', $protocolo->id)
                        ->whereKey($nc->item_id)
                        ->lockForUpdate()
                        ->first();

                    if (!$item) {
                        throw new RuntimeException('O item vinculado à não conformidade não foi encontrado. A exclusão não foi realizada para preservar o histórico.');
                    }

                    $item->loadMissing(['categoria', 'tipoItem']);
                    $dataExclusao = now();

                    $itemSnapshot = array_merge($snapshotAnterior, [
                        'item_id' => $item->id,
                        'categoria_id' => $item->categoria_id,
                        'categoria' => $item->categoria->nome ?? null,
                        'tipo_item_id' => $item->tipo_item_id,
                        'item_catalogo' => $item->tipoItem->descricao ?? null,
                        'descricao' => $item->descricao,
                        'observacao_catalogo' => $item->observacao_catalogo,
                        'excluido_por' => $usuario->nome ?? null,
                        'excluido_por_id' => $usuario->getAuthIdentifier(),
                        'excluido_em' => $dataExclusao->toDateTimeString(),
                        'justificativa_exclusao' => $respostaInformada,
                    ]);

                    // Exclusão exclusivamente lógica: mantém o registro do item,
                    // o vínculo item_id da ocorrência e todo o histórico.
                    $item->forceFill([
                        'excluido_em' => $dataExclusao,
                    ])->save();

                    $nc->item_snapshot = $itemSnapshot;
                    $nc->save();

                    $resposta .= "\nItem excluído logicamente: " . ($itemSnapshot['descricao'] ?? 'Descrição não informada');
                } else {
                    $itemSnapshot = $snapshotAnterior ?: null;
                }

                $ctaEhOrigem = false;
                $ctaEstaRespondendoEncaminhamento = false;

                if ($dados['acao_origem'] === 'excluir_item') {
                    // A própria CTA pode responder em dois cenários:
                    // - quando é a origem do protocolo;
                    // - quando recebeu de volta uma não conformidade do destino
                    //   após já ter encaminhado o protocolo.
                    // Nos dois casos, a exclusão segue para validação do destino.
                    $ctaEhOrigem = (int) $protocolo->unidade_origem_id === $unidadeAtivaId
                        && Unidade::query()
                            ->where('idunidade', $unidadeAtivaId)
                            ->where('is_cta', true)
                            ->exists();

                    $ctaEstaRespondendoEncaminhamento = $cicloCtaDestino;
                    $ctaEncaminhaParaDestino = $ctaEhOrigem || $ctaEstaRespondendoEncaminhamento;

                    if ($ctaEncaminhaParaDestino) {
                        $nc->update([
                            'resposta' => $resposta,
                            'status' => 'aguardando_recebimento_destino',
                            'unidade_responsavel_id' => $unidadeAtivaId,
                            'unidade_validacao_id' => $unidadeDestinoId,
                            'usuario_resolucao_id' => null,
                            'data_resolucao' => null,
                        ]);

                        // Após a CTA excluir logicamente o item, o protocolo
                        // volta para Aguardando recebimento da unidade de destino,
                        // que deverá aceitar ou devolver a exclusão.
                        $statusAposResposta = 'enviado';
                    } else {
                        // Quando a própria unidade de origem responde antes da
                        // análise da CTA, a ocorrência continua pendente na CTA.
                        $unidadeCtaValidacaoId = $this->unidadeCtaResponsavelPeloProtocolo($protocolo->id);

                        $nc->update([
                            'resposta' => $resposta,
                            'status' => 'aberto',
                            'unidade_responsavel_id' => $unidadeCtaValidacaoId,
                            'unidade_validacao_id' => $unidadeDestinoId,
                            'usuario_resolucao_id' => null,
                            'data_resolucao' => null,
                        ]);

                        $statusAposResposta = 'nao_conforme';
                    }
                } else {
                    // Justificativas comuns preservam o fluxo já existente:
                    // resposta da origem e nova conferência pelo destino.
                    $nc->update([
                        'resposta' => $resposta,
                        'status' => 'aguardando_recebimento_destino',
                        'unidade_responsavel_id' => $cicloCtaDestino
                            ? $unidadeCtaId
                            : (int) $protocolo->unidade_origem_id,
                        'unidade_validacao_id' => (int) $protocolo->unidade_destino_id,
                        'usuario_resolucao_id' => null,
                        'data_resolucao' => null,
                    ]);

                    $statusAposResposta = 'enviado';
                }

                $dadosAtualizacaoProtocolo = [
                    'status' => $statusAposResposta,
                    'data_conclusao' => null,
                    'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                ];

                // Quando a própria CTA é a origem e exclui logicamente um item,
                // direciona a próxima validação para a unidade de destino.
                if (
                    $dados['acao_origem'] === 'excluir_item'
                    && ($ctaEhOrigem || $ctaEstaRespondendoEncaminhamento)
                ) {
                    $dadosAtualizacaoProtocolo['unidade_recebimento_atual_id'] = $unidadeDestinoId;
                }

                $protocolo->update($dadosAtualizacaoProtocolo);

                $acaoHistorico = $dados['acao_origem'] === 'excluir_item'
                    ? (($ctaEhOrigem || $ctaEstaRespondendoEncaminhamento)
                        ? 'cta_solicitou_exclusao_item_validacao_destino'
                        : 'origem_solicitou_exclusao_item_validacao_cta')
                    : ($cicloCtaDestino
                        ? 'cta_justificou_nao_conformidade'
                        : 'origem_justificou_nao_conformidade');

                ProtocoloEnvioMovimentacao::create([
                    'protocolo_id' => $protocolo->id,
                    'acao' => $acaoHistorico,
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $statusAposResposta,
                    'unidade_origem_id' => $protocolo->unidade_origem_id,
                    'unidade_destino_id' => $protocolo->unidade_destino_id,
                    'usuario_id' => $usuario->getAuthIdentifier(),
                    'justificativa' => 'Resposta da origem registrada. Protocolo devolvido à unidade de destino para nova conferência. ' . $respostaInformada,
                    'detalhes' => array_filter([
                        'nao_conformidade_id' => $nc->id,
                        'acao_origem' => $dados['acao_origem'],
                        'item_excluido' => $itemSnapshot,
                    ], fn ($valor) => $valor !== null),
                    'data_movimentacao' => now(),
                ]);
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['nao_conformidade' => $e->getMessage()]);
        }

        /*
         * A resposta já foi confirmada no banco. Notifica agora a próxima
         * unidade responsável, sem permitir que uma falha no Reverb desfaça
         * a movimentação registrada.
         */
        try {
            $protocoloAtualizado = ProtocoloEnvio::query()
                ->whereKey($id)
                ->firstOrFail();

            $ocorrenciaAtualizada = ProtocoloEnvioNaoConformidade::query()
                ->where('protocolo_id', $id)
                ->whereKey($naoConformidadeId)
                ->firstOrFail();

            $ctaResponsavelId = $this->unidadeCtaDoProtocolo($id);
            $unidadeResponsavelId = (int) ($ocorrenciaAtualizada->unidade_responsavel_id ?? 0);
            $unidadeValidacaoId = (int) ($ocorrenciaAtualizada->unidade_validacao_id ?? 0);

            $unidadeResponsavelEhCta = $unidadeResponsavelId > 0
                && Unidade::query()
                    ->where('idunidade', $unidadeResponsavelId)
                    ->where('is_cta', true)
                    ->exists();

            $unidadeValidacaoEhCta = $unidadeValidacaoId > 0
                && Unidade::query()
                    ->where('idunidade', $unidadeValidacaoId)
                    ->where('is_cta', true)
                    ->exists();

            $aguardandoDestino = $ocorrenciaAtualizada->status === 'aguardando_recebimento_destino';

            // Quando a ocorrência continua aberta, a CTA é a próxima responsável.
            // Quando aguarda recebimento, a próxima etapa é a unidade de validação.
            $proximaUnidadeId = $aguardandoDestino
                ? $unidadeValidacaoId
                : $unidadeResponsavelId;

            $notificarCtaGeral = $unidadeResponsavelEhCta
                || $unidadeValidacaoEhCta
                || $ctaResponsavelId !== null;

            $unidadeIds = $proximaUnidadeId > 0
                && !($aguardandoDestino ? $unidadeValidacaoEhCta : $unidadeResponsavelEhCta)
                    ? [$proximaUnidadeId]
                    : [];

            $setorCtaId = (int) ($protocoloAtualizado->setor_cta_id ?? 0);

            event(new MaloteAtualizado(
                unidadeIds: $unidadeIds,
                setorIds: $notificarCtaGeral && $setorCtaId > 0 ? [$setorCtaId] : [],
                notificarCtaGeral: $notificarCtaGeral,
                tipo: 'protocolo',
                registroId: $id,
                acao: $dados['acao_origem'] === 'excluir_item'
                    ? 'origem_solicitou_exclusao_item'
                    : 'origem_respondeu_nao_conformidade',
                status: (string) $protocoloAtualizado->status
            ));
        } catch (\Throwable $e) {
            // A falha de transmissão não pode desfazer a resposta já gravada.
            report($e);
        }

        return redirect()->route('malote-protocolos.nao-conformidades.cta.visualizar', ['id' => $id])
            ->with('success', $dados['acao_origem'] === 'excluir_item'
                ? 'Exclusão lógica registrada. O protocolo foi encaminhado para a próxima etapa de validação.'
                : 'Resposta registrada. O protocolo voltou para Aguardando recebimento da unidade de destino.');
    }

    /**
     * A CTA decide sobre a exclusão lógica solicitada pela origem.
     * A decisão é registrada sem remover fisicamente o item ou seu histórico.
     */
    /**
     * Recebe a decisão da CTA sobre a exclusão lógica solicitada pela origem.
     * A operação é coordenada aqui; cada responsabilidade fica em método próprio.
     */
    public function validarExclusaoCta(Request $request, int $id, int $naoConformidadeId): RedirectResponse
    {
        $usuario = $request->user();
        $unidade = $this->unidadeAtiva($request);
        $dados = $this->validarDadosDecisaoExclusaoCta($request);

        if (!$unidade->is_cta) {
            return back()->withErrors([
                'nao_conformidade' => 'Somente a CTA pode validar a exclusão lógica.',
            ]);
        }

        try {
            DB::transaction(function () use ($id, $naoConformidadeId, $unidade, $usuario, $dados) {
                [$protocolo, $nc] = $this->bloquearProtocoloEOcorrencia($id, $naoConformidadeId);
                $this->validarPendenciaExclusaoDaCta($protocolo, $nc, $unidade);

                if (
                    !empty($protocolo->lacre)
                    && $dados['decisao_cta'] === 'devolver'
                    && $this->ctaJaDevolveuExclusaoParaOrigem($nc)
                ) {
                    throw new RuntimeException(
                        'A CTA já devolveu esta exclusão à origem. Nesta etapa, somente é permitido aceitar a exclusão.'
                    );
                }

                $aceitou = $dados['decisao_cta'] === 'aceitar';
                $observacao = trim((string) ($dados['observacao_cta'] ?? ''));

                $this->registrarDecisaoNaOcorrencia($protocolo, $nc, $unidade, $usuario, $aceitou, $observacao);

                if ($aceitou) {
                    $this->encerrarOutrasOcorrenciasDoItem($protocolo, $nc, $usuario);
                }

                $statusAnterior = $protocolo->status;
                $statusNovo = $this->atualizarProtocoloAposDecisaoCta($protocolo, $usuario, $unidade, $aceitou);

                $this->registrarMovimentacaoDecisaoExclusaoCta(
                    $protocolo,
                    $nc,
                    $usuario,
                    $dados['decisao_cta'],
                    $observacao,
                    $statusAnterior,
                    $statusNovo
                );
            });
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['nao_conformidade' => $e->getMessage()]);
        }

        $protocoloAtualizado = ProtocoloEnvio::query()
            ->whereKey($id)
            ->firstOrFail();

        if ((int) $protocoloAtualizado->unidade_destino_id === (int) $unidade->idunidade) {
            return redirect()->route('malote-protocolos.visualizar', ['id' => $id])
                ->with('success', $dados['decisao_cta'] === 'aceitar'
                    ? 'Exclusão lógica aceita pela CTA. Protocolo concluído.'
                    : 'Exclusão lógica devolvida à origem para correção.');
        }

        return redirect()->route('malote-protocolos.visualizar', ['id' => $id])
            ->with('success', $dados['decisao_cta'] === 'aceitar'
                ? 'Exclusão lógica aceita, mas o protocolo permanece em análise por outras pendências.'
                : 'Exclusão lógica devolvida à origem para correção.');
    }

    /** Valida os campos enviados pela tela de decisão da CTA. */
    private function validarDadosDecisaoExclusaoCta(Request $request): array
    {
        return $request->validate([
            'decisao_cta' => ['required', 'in:aceitar,devolver'],
            'observacao_cta' => ['required_if:decisao_cta,devolver', 'nullable', 'string', 'min:3', 'max:2000'],
        ], [
            'decisao_cta.required' => 'Selecione a decisão da CTA.',
            'observacao_cta.required_if' => 'Informe o motivo da devolução à origem.',
            'observacao_cta.min' => 'O motivo da devolução deve possuir pelo menos 3 caracteres.',
        ]);
    }

    /** Bloqueia os registros durante a decisão para evitar validações simultâneas. */
    private function bloquearProtocoloEOcorrencia(int $protocoloId, int $naoConformidadeId): array
    {
        $protocolo = ProtocoloEnvio::query()
            ->whereKey($protocoloId)
            ->lockForUpdate()
            ->firstOrFail();

        $nc = ProtocoloEnvioNaoConformidade::query()
            ->where('protocolo_id', $protocolo->id)
            ->whereKey($naoConformidadeId)
            ->lockForUpdate()
            ->firstOrFail();

        return [$protocolo, $nc];
    }

    /** Confirma que a ocorrência continua pendente e pertence à CTA do lacre. */
    private function validarPendenciaExclusaoDaCta($protocolo, $nc, Unidade $unidade): void
    {
        $statusPendente = in_array($nc->status, [
            'aberto',
            'aguardando_recebimento_destino',
        ], true);

        $unidadeCtaResponsavelId = $this->unidadeCtaResponsavelPeloProtocolo((int) $protocolo->id);

        if (!$statusPendente
            || $unidadeCtaResponsavelId !== (int) $unidade->idunidade
            || empty($nc->item_snapshot)) {
            throw new RuntimeException('Esta exclusão não está pendente de validação desta CTA. Confira o histórico do encaminhamento e a unidade CTA ativa.');
        }
    }

    /**
     * Identifica se a CTA já devolveu esta exclusão lógica à origem.
     * O marcador é gravado no histórico da própria ocorrência e permanece
     * após a origem registrar a exclusão, impedindo um novo ciclo de devolução.
     */
    private function ctaJaDevolveuExclusaoParaOrigem($nc): bool
    {
        return str_contains(
            (string) $nc->resposta,
            'CTA devolveu a exclusão à origem ('
        );
    }

    /** Registra o aceite ou a devolução na própria ocorrência, preservando o snapshot. */
    private function registrarDecisaoNaOcorrencia($protocolo, $nc, Unidade $unidade, $usuario, bool $aceitou, string $observacao): void
    {
        $marcador = $aceitou
            ? 'CTA aceitou a exclusão lógica (' . now()->format('d/m/Y H:i:s') . ').'
            : 'CTA devolveu a exclusão à origem (' . now()->format('d/m/Y H:i:s') . '): ' . $observacao;

        $respostaAnterior = trim((string) $nc->resposta);

        $nc->update([
            'resposta' => $respostaAnterior !== '' ? $respostaAnterior . "\n" . $marcador : $marcador,
            'status' => $aceitou ? 'resolvido' : 'aberto',
            'unidade_responsavel_id' => $aceitou
                ? $unidade->idunidade
                : (int) $protocolo->unidade_origem_id,
            'unidade_validacao_id' => (int) $protocolo->unidade_destino_id,
            'usuario_resolucao_id' => $aceitou ? $usuario->getAuthIdentifier() : null,
            'data_resolucao' => $aceitou ? now() : null,
        ]);
    }

    /** Encerra ocorrências antigas do mesmo item somente após o aceite da CTA. */
    private function encerrarOutrasOcorrenciasDoItem($protocolo, $nc, $usuario): void
    {
        if (!$nc->item_id) {
            return;
        }

        ProtocoloEnvioNaoConformidade::query()
            ->where('protocolo_id', $protocolo->id)
            ->where('item_id', $nc->item_id)
            ->where('id', '<>', $nc->id)
            ->whereIn('status', [
                'aberto',
                'aguardando_recebimento_destino',
                'aguardando_validacao_cta',
                'aguardando_validacao_destino',
            ])
            ->update([
                'status' => 'resolvido',
                'resposta' => DB::raw("COALESCE(resposta, '') || E'\\nOcorrência encerrada após a CTA aceitar a exclusão lógica do item.'"),
                'usuario_resolucao_id' => $usuario->getAuthIdentifier(),
                'data_resolucao' => now(),
            ]);
    }

    /**
     * Define o próximo status conforme o destino final e as pendências restantes.
     *
     * Se a CTA é o destino final, o protocolo é concluído após o aceite,
     * desde que não existam outras não conformidades abertas.
     * Se a CTA é intermediária, o protocolo retorna à fila de destinos
     * para receber novo lacre e ser encaminhado pela CTA.
     */
    private function atualizarProtocoloAposDecisaoCta(
        $protocolo,
        $usuario,
        Unidade $unidadeCta,
        bool $aceitou
    ): string {
        if (!$aceitou) {
            $statusNovo = 'nao_conforme';
            $dataConclusao = null;
        } else {
            $temOutrasPendencias = $this->protocoloPossuiPendenciasAbertas($protocolo->id);

            if ($temOutrasPendencias) {
                $statusNovo = 'nao_conforme';
                $dataConclusao = null;
            } elseif ((int) $protocolo->unidade_destino_id === (int) $unidadeCta->idunidade) {
                // A CTA é o destino final: a conferência dos itens já ocorreu
                // e o aceite da exclusão resolve a última pendência.
                $statusNovo = 'concluido';
                $dataConclusao = now();
            } else {
                // A CTA é intermediária: aguarda a montagem do novo malote
                // na fila de destinos. O lacre atual permanece no histórico.
                $statusNovo = 'aguardando_malote';
                $dataConclusao = null;
            }
        }

        $protocolo->update([
            'status' => $statusNovo,
            'data_conclusao' => $dataConclusao,
            'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
        ]);

        return $statusNovo;
    }

    /** Verifica se ainda existe alguma ocorrência não resolvida no protocolo. */
    private function protocoloPossuiPendenciasAbertas(int $protocoloId): bool
    {
        return ProtocoloEnvioNaoConformidade::query()
            ->where('protocolo_id', $protocoloId)
            ->whereIn('status', [
                'aberto',
                'devolvido_origem',
                'aguardando_validacao_cta',
                'aguardando_recebimento_destino',
                'aguardando_validacao_destino',
            ])
            ->exists();
    }

    /** Registra a trilha de auditoria da decisão da CTA. */
    private function registrarMovimentacaoDecisaoExclusaoCta(
        $protocolo,
        $nc,
        $usuario,
        string $decisao,
        string $observacao,
        string $statusAnterior,
        string $statusNovo
    ): void {
        $aceitou = $decisao === 'aceitar';

        ProtocoloEnvioMovimentacao::create([
            'protocolo_id' => $protocolo->id,
            'acao' => $aceitou ? 'cta_aceitou_exclusao_item' : 'cta_devolveu_exclusao_item_origem',
            'status_anterior' => $statusAnterior,
            'status_novo' => $statusNovo,
            'unidade_origem_id' => $protocolo->unidade_origem_id,
            'unidade_destino_id' => $protocolo->unidade_destino_id,
            'usuario_id' => $usuario->getAuthIdentifier(),
            'justificativa' => $aceitou
                ? 'CTA validou e aceitou a exclusão lógica solicitada pela origem.'
                : $observacao,
            'detalhes' => [
                'nao_conformidade_id' => $nc->id,
                'item_id' => $nc->item_id,
                'decisao_cta' => $decisao,
            ],
            'data_movimentacao' => now(),
        ]);
    }

    public function validarRespostaDestino(Request $request, int $id, int $naoConformidadeId): RedirectResponse
    {
        $usuario = $request->user();
        $unidadeAtivaId = (int) $request->session()->get('idunidade', $usuario->idunidade);
        $dados = $request->validate([
            'decisao_destino' => ['required', 'in:aceitar,devolver'],
            'observacao_destino' => ['nullable', 'string', 'max:2000'],
        ]);

        try {
            DB::transaction(function () use ($id, $naoConformidadeId, $unidadeAtivaId, $usuario, $dados) {
                $protocolo = ProtocoloEnvio::query()->whereKey($id)->lockForUpdate()->firstOrFail();
                if ((int) $protocolo->unidade_destino_id !== $unidadeAtivaId) {
                    throw new \RuntimeException('Somente a unidade de destino pode validar a resposta.');
                }

                $nc = ProtocoloEnvioNaoConformidade::query()
                    ->where('protocolo_id', $protocolo->id)
                    ->whereKey($naoConformidadeId)
                    ->lockForUpdate()
                    ->firstOrFail();

                $statusPodeValidar = in_array($nc->status, [
                    'aguardando_validacao_destino',
                    'aguardando_recebimento_destino',
                ], true);

                if (!$statusPodeValidar
                    || (int) $protocolo->unidade_destino_id !== $unidadeAtivaId
                    || ($nc->unidade_validacao_id !== null
                        && (int) $nc->unidade_validacao_id !== $unidadeAtivaId)) {
                    throw new \RuntimeException('Esta ocorrência ainda não está aguardando validação desta unidade de destino.');
                }

                if ($dados['decisao_destino'] === 'devolver' && trim((string) ($dados['observacao_destino'] ?? '')) === '') {
                    throw new \RuntimeException('Informe o motivo para devolver a pendência à origem.');
                }

                $statusAnterior = $protocolo->status;
                $aceitou = $dados['decisao_destino'] === 'aceitar';
                $observacaoDestino = trim((string) ($dados['observacao_destino'] ?? ''));
                $nc->update([
                    'status' => $aceitou ? 'resolvido' : 'aberto',
                    'resposta' => trim((string) $nc->resposta . ($observacaoDestino !== '' ? "\nDevolução do destino (" . now()->format('d/m/Y H:i:s') . '): ' . $observacaoDestino : '')),
                    'usuario_resolucao_id' => $aceitou ? $usuario->getAuthIdentifier() : null,
                    'data_resolucao' => $aceitou ? now() : null,
                    // Se o protocolo já passou pela CTA e foi enviado ao destino,
                    // uma nova divergência retorna à CTA, nunca à unidade de origem.
                    'unidade_responsavel_id' => $aceitou
                        ? $nc->unidade_responsavel_id
                        : ($this->unidadeCtaDoProtocolo($protocolo->id)
                            ?? (int) $protocolo->unidade_origem_id),
                    'unidade_validacao_id' => $aceitou
                        ? $nc->unidade_validacao_id
                        : (int) $protocolo->unidade_destino_id,
                ]);

                if ($aceitou) {
                    $outrasPendencias = ProtocoloEnvioNaoConformidade::query()
                        ->where('protocolo_id', $protocolo->id)
                        ->whereIn('status', ['aberto', 'aguardando_validacao_destino', 'aguardando_recebimento_destino'])
                        ->exists();

                    $statusFinal = $outrasPendencias ? 'recebido' : 'concluido';
                    $protocolo->update([
                        'status' => $statusFinal,
                        'data_conclusao' => $statusFinal === 'concluido' ? now() : null,
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);
                } else {
                    $statusFinal = 'nao_conforme';
                    $protocolo->update([
                        'status' => $statusFinal,
                        'data_conclusao' => null,
                        'usuario_atualizacao_id' => $usuario->getAuthIdentifier(),
                    ]);
                }

                ProtocoloEnvioMovimentacao::create([
                    'protocolo_id' => $protocolo->id,
                    'acao' => $aceitou ? 'destino_aceitou_resposta' : 'destino_devolveu_pendencia',
                    'status_anterior' => $statusAnterior,
                    'status_novo' => $statusFinal,
                    'unidade_origem_id' => $protocolo->unidade_origem_id,
                    'unidade_destino_id' => $protocolo->unidade_destino_id,
                    'usuario_id' => $usuario->getAuthIdentifier(),
                    'justificativa' => $aceitou ? 'Destino aceitou a resposta da origem.' : $observacaoDestino,
                    'detalhes' => ['nao_conformidade_id' => $nc->id],
                    'data_movimentacao' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return back()->withInput()->withErrors(['nao_conformidade' => $e->getMessage()]);
        }

        /*
         * Notifica em tempo real a unidade responsável pela ocorrência.
         * Quando o protocolo já passou pela CTA, a devolução do destino
         * atualiza o canal geral e o setor CTA vinculado ao protocolo.
         * Nos fluxos comuns, a notificação continua indo para a unidade de origem.
         */
        try {
            $protocoloAtualizado = ProtocoloEnvio::query()
                ->whereKey($id)
                ->firstOrFail();

            $ctaResponsavelId = $this->unidadeCtaDoProtocolo($id);

            if ($ctaResponsavelId !== null) {
                $setorCtaId = (int) ($protocoloAtualizado->setor_cta_id ?? 0);

                event(new MaloteAtualizado(
                    unidadeIds: [],
                    setorIds: $setorCtaId > 0 ? [$setorCtaId] : [],
                    notificarCtaGeral: true,
                    tipo: 'protocolo',
                    registroId: $id,
                    acao: $dados['decisao_destino'] === 'devolver'
                        ? 'destino_devolveu_pendencia'
                        : 'destino_aceitou_resposta',
                    status: (string) $protocoloAtualizado->status
                ));
            } else {
                event(new MaloteAtualizado(
                    unidadeIds: [(int) $protocoloAtualizado->unidade_origem_id],
                    setorIds: [],
                    notificarCtaGeral: false,
                    tipo: 'protocolo',
                    registroId: $id,
                    acao: $dados['decisao_destino'] === 'devolver'
                        ? 'destino_devolveu_pendencia'
                        : 'destino_aceitou_resposta',
                    status: (string) $protocoloAtualizado->status
                ));
            }
        } catch (\Throwable $e) {
            // A falha de transmissão não pode desfazer a movimentação já gravada.
            report($e);
        }

        return redirect()->route('malote-protocolos.visualizar', $id)
            ->with('success', $dados['decisao_destino'] === 'aceitar' 
                ? ($this->protocoloConcluido($id)
                    ? 'Resposta aceita. Todas as não conformidades foram resolvidas e o protocolo foi concluído.'
                    : 'Resposta aceita. A ocorrência foi encerrada, mas ainda há outras pendências no protocolo.')
                : 'Pendência devolvida à unidade responsável pelo encaminhamento para novo tratamento.');
    }

    private function protocoloConcluido(int $id): bool
    {
        return ProtocoloEnvio::query()
            ->whereKey($id)
            ->where('status', 'concluido')
            ->exists();
    }
}
