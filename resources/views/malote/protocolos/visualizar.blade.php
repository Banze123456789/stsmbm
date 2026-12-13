@extends('adminlte::page')



@section('title', 'Conferência de Protocolo')



@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

          <div>

                    <h1 style="font-size:24px;margin:0;">Conferência de Protocolo</h1>

                    <p class="text-muted mb-0">Confira o conteúdo antes de confirmar o recebimento.</p>

          </div>

          <a href="{{ route('malote-protocolos.index') }}" class="btn btn-secondary btn-sm mt-2">

                    <i class="fas fa-arrow-left mr-1"></i> Voltar

          </a>





@stop



@section('content')
@php
    $podeReceber = (
        $protocolo->status === 'enviado'
        && (int) $protocolo->unidade_destino_id === (int) $unidadeAtivaId
    ) || (
        $protocolo->status === 'encaminhamento'
        && (int) $protocolo->unidade_destino_id === (int) $unidadeAtivaId
        && (int) $protocolo->unidade_recebimento_atual_id === (int) $unidadeAtivaId
    );
@endphp
<div class="container-fluid">

          @if(session('success'))


                    <script>

                              window.maloteProtocoloFlashSuccess = @json(session('success'));

                    </script>

          @endif

          @if($errors->any())

                    <script>

                              window.maloteProtocoloFlashError = @json($errors->first());

                    </script>

          @endif



          <div class="card card-outline card-primary">

                    <div class="card-header">

                              <h3 class="card-title"><i class="fas fa-file-alt mr-1"></i> {{ $protocolo->numero_protocolo }}</h3>

                              <span class="badge badge-{{ in_array($protocolo->status, ['enviado', 'encaminhamento'], true) && $podeReceber ? 'warning' : ($protocolo->status === 'recebido' ? 'success' : 'secondary') }} float-right">

                                        {{ ($podeReceber ? 'Aguardando recebimento' : ucfirst(str_replace('_', ' ', $protocolo->status))) }}

                              </span>


                    </div>

                    <div class="card-body">

                              <div class="row">

                                        <div class="col-md-4 mb-3"><strong>Origem</strong><br>{{ $protocolo->unidadeOrigem->unidade ?? '—' }}</div>

                                        <div class="col-md-4 mb-3"><strong>Destino</strong><br>{{ $protocolo->unidadeDestino->unidade ?? '—' }}</div>

                                        @if($protocolo->aos_cuidados_de)

                                                  <div class="col-md-4 mb-3"><strong>Aos cuidados de</strong><br>{{ $protocolo->aos_cuidados_de }}</div>

                                        @endif

                                        @if($protocolo->setor_cta_id)

                                                  <div class="col-md-4 mb-3"><strong>Setor CTA</strong><br>{{ $protocolo->setorCta->nome ?? '—' }}</div>

                                        @endif

                                        @if($protocolo->profissional_cta_id)

                                                  <div class="col-md-4 mb-3"><strong>Profissional responsável pelo recebimento</strong><br>{{ $protocolo->profissionalCta->nome ?? 'Não definido' }}</div>

                                        @endif

                                        <div class="col-12"><strong>Observação do envio</strong><br>{{ $protocolo->observacao ?: 'Nenhuma observação informada.' }}</div>

                              </div>

                    </div>

          </div>



          <div class="card">

                    <div class="card-header"><h3 class="card-title"><i class="fas fa-clipboard-check mr-1"></i> Itens para conferência</h3></div>

                    @php
                        // Identifica o ciclo específico da CTA para a unidade de destino.
                        $envioCtaDestino = $protocolo->movimentacoes
                            ->contains(fn ($mov) => $mov->acao === 'cta_envio_fila_destinos');

                        // Exclusões lógicas permanecem no banco/histórico, mas nunca voltam à conferência física.
                        $idsItensExcluidosLogicamente = $protocolo->naoConformidades
                            ->filter(fn ($nc) => !empty($nc->item_snapshot) && !empty($nc->item_id))
                            ->pluck('item_id')
                            ->map(fn ($id) => (int) $id)
                            ->all();

                        // No ciclo CTA -> destino, somente a conferência do destino vale como recebimento.
                        // Nos protocolos comuns, mantém-se a regra que já estava funcionando.
                        $itensPendentes = $protocolo->itens->filter(function ($item) use (
                            $idsItensExcluidosLogicamente,
                            $envioCtaDestino
                        ) {
                            $jaRecebido = $envioCtaDestino
                                ? $item->conforme === true
                                : ($item->conforme === true || $item->conforme_cta === true);

                            $foiExcluidoLogicamente = in_array((int) $item->id, $idsItensExcluidosLogicamente, true);

                            $aguardandoDecisaoDaNaoConformidade = $item->naoConformidades
                                ->contains(fn ($nc) => in_array(
                                    $nc->status,
                                    ['aguardando_validacao_destino', 'aguardando_recebimento_destino'],
                                    true
                                ));

                            return !$jaRecebido
                                && !$foiExcluidoLogicamente
                                && !$aguardandoDecisaoDaNaoConformidade;
                        })->values();
                    @endphp

                    @if($podeReceber)

                              <form method="POST" action="{{ route('malote-protocolos.receber', $protocolo->id) }}" id="formConferencia" class="js-swal-confirm">

                                        @csrf

                                        <div class="card-body">

                                                  <div class="border-left border-info pl-3 py-2 mb-3">

                                                            Marque cada item conforme a conferência física. Se algum item estiver ausente, selecione <strong>Não recebido</strong> e descreva a divergência. O sistema abrirá uma não conformidade para a unidade de origem.

                                                  </div>

                                                  @forelse($itensPendentes as $item)

                                                            <div class="border rounded p-3 mb-3">

                                                                      <div class="font-weight-bold mb-2">

                                                                                Item {{ $loop->iteration }} — {{ data_get($item, 'tipoItem.descricao') ?: 'Item não informado' }}

                                                                      </div>

                                                                      <div class="row mb-2">

                                                                                <div class="col-md-4">

                                                                                          <strong>Categoria:</strong>

                                                                                          {{ data_get($item, 'categoria.nome') ?: 'Não informada' }}

                                                                                </div>

                                                                                <div class="col-md-4">

                                                                                          <strong>Tipo / Item:</strong>

                                                                                          {{ data_get($item, 'tipoItem.descricao') ?: 'Não informado' }}

                                                                                </div>

                                                                                <div class="col-md-4">

                                                                                          <strong>Descrição / identificação:</strong>

                                                                                          {{ $item->descricao ?: 'Não informada' }}

                                                                                </div>

                                                                      </div>

                                                                      <div class="row">

                                                                                <div class="col-md-4 form-group">

                                                                                          <label for="situacao_{{ $item->id }}">Conferência</label>

                                                                                          <select id="situacao_{{ $item->id }}" name="itens[{{ $item->id }}][situacao]" class="form-control form-control-sm situacao-item" required>

                                                                                                    <option value="">Selecione...</option>

                                                                                                    <option value="recebido" @selected(old('itens.'.$item->id.'.situacao') === 'recebido')>Recebido</option>

                                                                                                    <option value="ausente" @selected(old('itens.'.$item->id.'.situacao') === 'ausente')>Não recebido / ausente</option>

                                                                                          </select>

                                                                                </div>

                                                                                <div class="col-md-8 form-group">

                                                                                          <label for="observacao_{{ $item->id }}">Observação / divergência</label>

                                                                                          <input type="text" id="observacao_{{ $item->id }}" name="itens[{{ $item->id }}][observacao]" class="form-control form-control-sm observacao-item" maxlength="2000" value="{{ old('itens.'.$item->id.'.observacao') }}" placeholder="Obrigatória quando o item estiver ausente">

                                                                                </div>

                                                                      </div>

                                                                      @if($item->conforme !== null)

                                                                                <small class="text-muted">Conferido anteriormente em {{ optional($item->data_conferencia)->format('d/m/Y H:i') }}.</small>

                                                                      @endif

                                                            </div>

                                                  @empty

                                                            @if($protocolo->itens->isEmpty())

                                                                      <div class="alert alert-info mb-0">Este protocolo está sem itens. Se a origem excluiu os itens e devolveu o protocolo para validação, você pode finalizar o recebimento sem itens.</div>

                                                                      <input type="hidden" name="confirmar_sem_itens" value="1">

                                                            @else

                                                                      <div class="alert alert-success mb-0">Todos os itens restantes já foram conferidos como recebidos. Nenhum deles precisa ser conferido novamente.</div>

                                                            @endif

                                                  @endforelse

                                        </div>

                                        @if($podeReceber && $itensPendentes->isNotEmpty())

                                                  <div class="card-footer d-flex justify-content-end">

                                                            <button type="submit" class="btn btn-success"

                                                                                data-swal-title="Deseja confirmar o recebimento?"

                                                                                data-swal-text="Confirma que todos os itens foram conferidos e deseja registrar o recebimento deste protocolo?"

                                                                                data-swal-icon="question">

                                                                      <i class="fas fa-check mr-1"></i> {{ $protocolo->itens->isEmpty() ? 'Finalizar protocolo sem itens' : ($itensPendentes->isEmpty() ? 'Confirmar continuidade do recebimento' : 'Confirmar conferência dos itens pendentes') }}

                                                            </button>

                                                  </div>

                                        @endif

                              </form>

                    @else

                              <div class="card-body">

                                        <div class="table-responsive">

                                                  <table class="table table-sm table-bordered">

                                                            <thead><tr><th>Item</th><th>Resultado da conferência</th><th>Conferido por</th><th>Data / horário</th><th>Observação</th></tr></thead>

                                                            <tbody>

                                                            @forelse($protocolo->itens as $item)

                                                                      @php

                                                                                $usuarioConferenciaId = $item->usuario_conferencia_cta_id ?: $item->usuario_conferencia_id;

                                                                                $usuarioConferencia = $usuarioConferenciaId ? ($usuariosConferencia[$usuarioConferenciaId] ?? null) : null;

                                                                                $dataConferencia = $item->data_conferencia_cta ?: $item->data_conferencia;

                                                                      @endphp

                                                                      <tr>

                                                                                <td>

                                                                                          <strong>Categoria:</strong> {{ data_get($item, 'categoria.nome') ?: 'Não informada' }}<br>

                                                                                          <strong>Tipo / Item:</strong> {{ data_get($item, 'tipoItem.descricao') ?: 'Não informado' }}<br>

                                                                                          <strong>Descrição:</strong> {{ $item->descricao ?: 'Não informada' }}

                                                                                </td>

                                                                                <td>

                                                                                          @if($item->conforme === true || $item->conforme_cta === true)<span class="badge badge-success">Recebido / conforme</span>

                                                                                          @elseif($item->conforme === false || $item->conforme_cta === false)<span class="badge badge-danger">Ausente / divergência</span>

                                                                                          @else<span class="badge badge-secondary">Não conferido</span>@endif

                                                                                </td>

                                                                                <td>{{ $usuarioConferencia->nome ?? '—' }}</td>

                                                                                <td>{{ $dataConferencia ? date('d/m/Y H:i:s', strtotime($dataConferencia)) : '—' }}</td>

                                                                                <td>{{ $item->observacao_conferencia_cta ?: ($item->observacao_conferencia ?: '—') }}</td>

                                                                      </tr>

                                                            @empty

                                                                      <tr><td colspan="3" class="text-center">Nenhum item cadastrado.</td></tr>

                                                            @endforelse

                                                            </tbody>

                                                  </table>

                                        </div>

                                        @if($protocolo->itens->contains(fn($item) => $item->conforme === false))

                                                  <div class="alert alert-warning mb-0">Este recebimento possui ressalvas. Consulte a seção Não conformidades e validação para acompanhar os itens ausentes.</div>

                                        @endif

                              </div>

                    @endif

          </div>



          <div class="card card-outline card-warning">

                    <div class="card-header">

                              <h3 class="card-title"><i class="fas fa-exclamation-triangle mr-1"></i> Não conformidades e validação</h3>

                    </div>

                    <div class="card-body">

                              @forelse($protocolo->naoConformidades->sortByDesc('id') as $nc)

                                        @php

                                                  $snapshotItem = $nc->item_snapshot ?? null;

                                                  if (is_string($snapshotItem)) {

                                                            $snapshotDecodificado = json_decode($snapshotItem, true);

                                                            $snapshotItem = is_array($snapshotDecodificado) ? $snapshotDecodificado : [];

                                                  }

                                                  if (!is_array($snapshotItem)) {

                                                            $snapshotItem = is_object($snapshotItem) ? (array) $snapshotItem : [];

                                                  }

                                                  $categoriaHistorica = data_get($snapshotItem, 'categoria')

                                                            ?: data_get($snapshotItem, 'categoria_nome')

                                                            ?: data_get($nc, 'item.categoria.nome');

                                                  $itemHistorico = data_get($snapshotItem, 'item_catalogo')

                                                            ?: data_get($snapshotItem, 'tipo_item')

                                                            ?: data_get($snapshotItem, 'tipo_item_descricao')

                                                            ?: data_get($nc, 'item.tipoItem.descricao');

                                                  $descricaoHistorica = data_get($snapshotItem, 'descricao')

                                                            ?: data_get($snapshotItem, 'item_descricao')

                                                            ?: data_get($nc, 'item.descricao');

                                                  $nomeItemHistorico = $itemHistorico ?: $descricaoHistorica ?: 'Item sem identificação disponível';

                                        @endphp

                                        <div class="border rounded p-3 mb-3">

                                                  <div class="d-flex justify-content-between flex-wrap">

                                                            <strong>Ocorrência #{{ $nc->id }} — {{ $nomeItemHistorico }}</strong>

                                                            <span class="badge badge-{{ $nc->status === 'resolvido' ? 'success' : ($nc->status === 'aguardando_validacao_destino' ? 'info' : 'warning') }}">

                                                                      {{ $nc->status === 'aguardando_validacao_destino' ? 'Aguardando validação do destino' : ucfirst(str_replace('_', ' ', $nc->status)) }}

                                                            </span>

                                                  </div>

                                                  <p class="mb-1 mt-2"><strong>Motivo original:</strong> {{ $nc->motivo }}</p>

                                                  @if(!empty($snapshotItem) || $nc->item)

                                                            <div class="alert alert-secondary py-2 mb-2">

                                                                      <strong>{{ !empty($snapshotItem) ? 'Identificação histórica do item' : 'Item vinculado à ocorrência' }}</strong>

                                                                      <div><strong>Categoria:</strong> {{ $categoriaHistorica ?: 'Não informada' }}</div>

                                                                      <div><strong>Item cadastrado:</strong> {{ $itemHistorico ?: 'Não informado' }}</div>

                                                                      <div><strong>Descrição / identificação:</strong> {{ $descricaoHistorica ?: '—' }}</div>

                                                                      @if(data_get($snapshotItem, 'observacao_catalogo') || data_get($nc, 'item.observacao_catalogo'))

                                                                                <div><strong>Orientação do catálogo:</strong> {{ data_get($snapshotItem, 'observacao_catalogo') ?: data_get($nc, 'item.observacao_catalogo') }}</div>

                                                                      @endif

                                                                      @if(!empty($snapshotItem))

                                                                                <div><strong>Excluído por:</strong> {{ data_get($snapshotItem, 'excluido_por') ?: 'Usuário não identificado' }}</div>

                                                                                <div><strong>Data da exclusão:</strong> {{ data_get($snapshotItem, 'excluido_em') ? date('d/m/Y H:i:s', strtotime(data_get($snapshotItem, 'excluido_em'))) : '—' }}</div>

                                                                                <div><strong>Justificativa da exclusão:</strong> {{ data_get($snapshotItem, 'justificativa_exclusao') ?: '—' }}</div>

                                                                      @endif

                                                            </div>

                                                  @else

                                                            <div class="alert alert-warning py-2 mb-2">

                                                                      <strong>Identificação do item não disponível neste registro histórico.</strong>

                                                                      A ocorrência foi preservada, mas não há vínculo ativo nem cópia dos dados do item nesta ocorrência.

                                                            </div>

                                                  @endif

                                                  <div class="small text-muted mb-2">

                                                            <div><strong>Registrada por:</strong> {{ $nc->usuarioRegistro->nome ?? 'Usuário não identificado' }}</div>

                                                            <div><strong>Unidade responsável:</strong> {{ $nc->unidadeResponsavel->unidade ?? '—' }}</div>

                                                            <div><strong>Unidade de validação:</strong> {{ $nc->unidadeValidacao->unidade ?? '—' }}</div>

                                                            @if($protocolo->lacre)

                                                                      <div><strong>Lacre do protocolo:</strong> {{ $protocolo->lacre }}</div>

                                                            @endif

                                                            @if($nc->usuarioResolucao)

                                                                      <div><strong>Tratada/resolvida por:</strong> {{ $nc->usuarioResolucao->nome }} @if($nc->data_resolucao) em {{ $nc->data_resolucao->format('d/m/Y H:i') }} @endif</div>

                                                            @endif

                                                  </div>

                                                  @if($nc->resposta)
                                                            @php
                                                                // Separa os registros concatenados apenas para exibição.
                                                                // O texto original salvo no banco não é alterado.
                                                                $historicoRespostas = preg_split(
                                                                    '/(?=(?:Resposta da origem|Devolução do destino|CTA devolveu a exclusão à origem)\\s*\\()/u',
                                                                    trim((string) $nc->resposta),
                                                                    -1,
                                                                    PREG_SPLIT_NO_EMPTY
                                                                ) ?: [trim((string) $nc->resposta)];
                                                            @endphp

                                                            <div class="mb-3">
                                                                <strong>Respostas da origem / histórico:</strong>
                                                                <div class="mt-2">
                                                                    @foreach($historicoRespostas as $historicoResposta)
                                                                        <div class="border-left border-info bg-light rounded-right px-3 py-2 mb-2"
                                                                             style="white-space:normal; overflow-wrap:anywhere; word-break:normal;">
                                                                            {{ trim($historicoResposta) }}
                                                                        </div>
                                                                    @endforeach
                                                                </div>
                                                            </div>
                                                  @endif



                                                  @php($ctaJaDevolveuExclusao = !empty($protocolo->lacre) && str_contains((string) $nc->resposta, 'CTA devolveu a exclusão à origem ('))

                                                  @if(
                                                            $nc->status === 'aberto'
                                                            && !empty($snapshotItem)
                                                            && (int) $protocolo->unidade_destino_id === (int) $unidadeAtivaId
                                                            // Para exclusão lógica devolvida à CTA, unidade_recebimento_atual_id
                                                            // pode estar nula ou desatualizada. Os papéis da ocorrência e o destino
                                                            // do protocolo identificam a CTA responsável pela decisão.
                                                            && (int) $nc->unidade_validacao_id === (int) $unidadeAtivaId
                                                            && (int) $nc->unidade_responsavel_id === (int) $unidadeAtivaId
                                                  )
                                                            <div class="alert alert-info py-2 mb-3">
                                                                      <strong>Exclusão lógica aguardando decisão da CTA.</strong>
                                                                      @if($ctaJaDevolveuExclusao)
                                                                                A CTA já devolveu esta exclusão à origem. Como a origem realizou a exclusão lógica, nesta etapa é permitido somente aceitar a exclusão.
                                                                      @else
                                                                                A origem respondeu à não conformidade e excluiu o item logicamente. Confira os dados históricos acima e decida se aceita a exclusão ou devolve à origem.
                                                                      @endif
                                                            </div>

                                                            <form method="POST" action="{{ route('malote-protocolos.nao-conformidades.validar-exclusao-cta', [$protocolo->id, $nc->id]) }}">
                                                                      @csrf
                                                                      <button class="btn btn-success btn-sm" type="submit" name="decisao_cta" value="aceitar"
                                                                                  data-swal-title="Aceitar exclusão lógica?"
                                                                                  data-swal-text="A CTA aceitará a exclusão lógica. O item continuará preservado no histórico e não retornará à conferência física."
                                                                                  data-swal-icon="question">
                                                                                <i class="fas fa-check mr-1"></i> Aceitar exclusão
                                                                      </button>
                                                            </form>

                                                  @elseif($nc->status === 'aberto' && (int) $nc->unidade_responsavel_id === (int) $unidadeAtivaId)

                                                            <form method="POST" action="{{ route('malote-protocolos.nao-conformidades.responder', [$protocolo->id, $nc->id]) }}">

                                                                      @csrf

                                                                      <div class="form-group">

                                                                                <label>Ação da unidade responsável</label>

                                                                                <select name="acao_origem" class="form-control form-control-sm" required>

                                                                                          <option value="justificar">Registrar justificativa</option>

                                                                                          @if($nc->item)

                                                                                                    <option value="excluir_item">Excluir item e devolver para validação</option>

                                                                                          @endif

                                                                                </select>

                                                                      </div>

                                                                      <div class="form-group">

                                                                                <label>Justificativa / motivo da exclusão</label>

                                                                                <textarea name="resposta" class="form-control form-control-sm" rows="2" maxlength="2000" required>{{ old('resposta') }}</textarea>

                                                                      </div>

                                                                      <button class="btn btn-primary btn-sm" type="submit"

                                                                                          data-swal-title="Deseja registrar a solução?"

                                                                                          data-swal-text="Ao confirmar, a pendência será registrada como solucionada e o protocolo ficará disponível para novo malote ao destino."

                                                                                          data-swal-icon="question">

                                                                                <i class="fas fa-reply mr-1"></i> Registrar solução e liberar novo envio

                                                                      </button>

                                                            </form>

                                                  @elseif(in_array($nc->status, ['aguardando_validacao_destino', 'aguardando_recebimento_destino'], true)

                                                            && (int) $protocolo->unidade_destino_id === (int) $unidadeAtivaId)

                                                            <form method="POST" action="{{ route('malote-protocolos.nao-conformidades.validar-destino', [$protocolo->id, $nc->id]) }}">

                                                                      @csrf

                                                                      @if($nc->item_snapshot)

                                                                                <div class="alert alert-info py-2 mb-2">

                                                                                          O item foi excluído logicamente pela origem. Não é necessário recebê-lo novamente.

                                                                                          Confirme a exclusão para encerrar esta ocorrência e finalizar o protocolo.

                                                                                </div>

                                                                                <button class="btn btn-success btn-sm" type="submit" name="decisao_destino" value="aceitar"

                                                                                                    data-swal-title="Validar exclusão?"

                                                                                                    data-swal-text="A exclusão lógica será validada e o protocolo será finalizado. O histórico será preservado."

                                                                                                    data-swal-icon="question">

                                                                                          <i class="fas fa-check mr-1"></i> Validar exclusão e finalizar protocolo

                                                                                </button>

                                                                      @else

                                                                                <div class="form-group">

                                                                                          <label>Observação do destino (obrigatória se devolver)</label>

                                                                                          <textarea name="observacao_destino" class="form-control form-control-sm" rows="2" maxlength="2000">{{ old('observacao_destino') }}</textarea>

                                                                                </div>

                                                                                <button class="btn btn-success btn-sm" type="submit" name="decisao_destino" value="aceitar"

                                                                                                    data-swal-title="Aceitar resposta?"

                                                                                                    data-swal-text="Aceitar a resposta e encerrar a ocorrência?"

                                                                                                    data-swal-icon="question">

                                                                                          <i class="fas fa-check mr-1"></i> Aceitar e encerrar

                                                                                </button>

                                                                                <button class="btn btn-danger btn-sm" type="submit" name="decisao_destino" value="devolver"

                                                                                                    data-swal-title="Devolver à origem?"

                                                                                                    data-swal-text="Devolver a pendência para a origem? Informe o motivo acima."

                                                                                                    data-swal-icon="warning">

                                                                                          <i class="fas fa-undo mr-1"></i> Devolver à origem

                                                                                </button>

                                                                      @endif

                                                            </form>

                                                  @endif

                                        </div>

                              @empty

                                        <p class="text-muted mb-0">Não há não conformidades registradas para este protocolo.</p>

                              @endforelse

                    </div>

          </div>





          <div class="card card-outline card-info">

                    <div class="card-header">

                              <h3 class="card-title"><i class="fas fa-history mr-1"></i> Histórico completo de movimentações</h3>

                    </div>

                    <div class="card-body">

                                        <div class="table-responsive">

                                                  <table class="table table-sm table-bordered table-striped">

                                                            <thead>

                                                                      <tr>

                                                                                <th>Data / horário</th>

                                                                                <th>Ação</th>

                                                                                <th>Profissional</th>

                                                                                <th>Unidade de origem</th>

                                                                                <th>Unidade de destino</th>

                                                                                <th>Malote / lacre</th>

                                                                                <th>Detalhes / justificativa</th>

                                                                      </tr>

                                                            </thead>

                                                            <tbody>

                                                                    <?php if ($protocolo->movimentacoes->isEmpty()): ?>
                                                                        <tr>
                                                                            <td colspan="7" class="text-muted text-center">Ainda não há movimentações registradas para este protocolo.</td>
                                                                        </tr>
                                                                    <?php else: ?>
                                                                        <?php
                                                                            $acoesAuditoria = [
                                                                                'criacao' => 'Criação do protocolo',
                                                                                'criacao_para_malote' => 'Criação do protocolo para malote',
                                                                                'envio' => 'Envio do protocolo',
                                                                                'recebimento_malote_cta' => 'Recebimento do malote pela CTA',
                                                                                'conferencia_cta' => 'Conferência pela CTA',
                                                                                'conferencia_cta_com_nao_conformidade' => 'Conferência da CTA com não conformidade',
                                                                                'conferencia_cta_concluida' => 'Conferência da CTA concluída',
                                                                                'encaminhamento_cta' => 'Reenvio pela CTA',
                                                                                'recebimento' => 'Recebimento / conferência no destino',
                                                                                'recebimento_com_ressalva' => 'Recebimento com não conformidade',
                                                                                'origem_justificou_nao_conformidade' => 'Justificativa registrada',
                                                                                'origem_excluiu_item' => 'Item excluído para correção',
                                                                                'cta_resolveu_nao_conformidade' => 'CTA resolveu a não conformidade',
                                                                                'cta_excluiu_item_nao_conforme' => 'CTA excluiu item não conforme',
                                                                                'destino_aceitou_resposta' => 'Destino aceitou a resposta',
                                                                                'destino_devolveu_pendencia' => 'Destino devolveu a pendência',
                                                                                'finalizacao_sem_itens' => 'Finalização sem itens',
                                                                            ];
                                                                        ?>
                                                                        <?php foreach ($protocolo->movimentacoes as $movimentoHistorico): ?>
                                                                            <?php
                                                                                $detalhesAuditoria = $movimentoHistorico->detalhes ?? [];
                                                                                $numeroMaloteAuditoria = data_get($detalhesAuditoria, 'numero_malote');
                                                                                $lacreAuditoria = data_get($detalhesAuditoria, 'numero_lacre') ?: ($protocolo->lacre ?? null);
                                                                                $itemHistorico = data_get($detalhesAuditoria, 'item_excluido');
                                                                            ?>
                                                                            <tr>
                                                                                <td>{{ optional($movimentoHistorico->data_movimentacao)->format('d/m/Y H:i:s') ?? '—' }}</td>
                                                                                <td>{{ $acoesAuditoria[$movimentoHistorico->acao] ?? ucfirst(str_replace('_', ' ', $movimentoHistorico->acao)) }}</td>
                                                                                <td>{{ $movimentoHistorico->usuario->nome ?? 'Usuário não identificado' }}</td>
                                                                                <td>{{ $movimentoHistorico->unidadeOrigem->unidade ?? '—' }}</td>
                                                                                <td>{{ $movimentoHistorico->unidadeDestino->unidade ?? '—' }}</td>
                                                                                <td>
                                                                                    <?php if ($numeroMaloteAuditoria || $lacreAuditoria): ?>
                                                                                        <div><strong>Malote:</strong> {{ $numeroMaloteAuditoria ?: '—' }}</div>
                                                                                        <div><strong>Lacre:</strong> {{ $lacreAuditoria ?: '—' }}</div>
                                                                                    <?php else: ?>
                                                                                        —
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                                <td>
                                                                                    {{ $movimentoHistorico->justificativa ?: '—' }}
                                                                                    <?php if (data_get($detalhesAuditoria, 'nao_conformidade_id')): ?>
                                                                                        <div class="text-muted">Ocorrência #{{ data_get($detalhesAuditoria, 'nao_conformidade_id') }}</div>
                                                                                    <?php endif; ?>
                                                                                    <?php if ($itemHistorico): ?>
                                                                                        <div class="mt-2"><strong>Item excluído:</strong></div>
                                                                                        <div><strong>Categoria:</strong> {{ data_get($itemHistorico, 'categoria') ?: 'Não informada' }}</div>
                                                                                        <div><strong>Item:</strong> {{ data_get($itemHistorico, 'item_catalogo') ?: 'Não informado' }}</div>
                                                                                        <div><strong>Descrição:</strong> {{ data_get($itemHistorico, 'descricao') ?: '—' }}</div>
                                                                                        <div><strong>Justificativa:</strong> {{ data_get($itemHistorico, 'justificativa_exclusao') ?: '—' }}</div>
                                                                                    <?php endif; ?>
                                                                                </td>
                                                                            </tr>
                                                                        <?php endforeach; ?>
                                                                    <?php endif; ?>

                                                            </tbody>

                                                  </table>

                                        </div>


                    </div>

          </div>



</div>

@stop



@push('js')

<script>

(function () {

          function carregarSweetAlert() {

                    if (window.Swal) {

                              return Promise.resolve();

                    }



                    if (window.maloteProtocoloSweetAlertPromise) {

                              return window.maloteProtocoloSweetAlertPromise;

                    }



                    window.maloteProtocoloSweetAlertPromise = new Promise(function (resolve, reject) {

                              var script = document.querySelector('script[data-sweetalert2-loader]');



                              if (script && !window.Swal) {

                                        script.addEventListener('load', function () {

                                                  window.Swal ? resolve() : reject(new Error('SweetAlert2 não foi inicializado.'));

                                        }, { once: true });



                                        script.addEventListener('error', function () {

                                                  reject(new Error('Não foi possível carregar o SweetAlert2.'));

                                        }, { once: true });



                                        return;

                              }



                              script = document.createElement('script');

                              script.src = 'https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js';

                              script.dataset.sweetalert2Loader = '1';

                              script.onload = function () {

                                        window.Swal ? resolve() : reject(new Error('SweetAlert2 não foi inicializado.'));

                              };

                              script.onerror = function () {

                                        reject(new Error('Não foi possível carregar o SweetAlert2. Verifique a conexão.'));

                              };

                              document.head.appendChild(script);

                    });



                    return window.maloteProtocoloSweetAlertPromise;

          }



          function abrirSweetAlert(opcoes) {

                    var elementoAtivo = document.activeElement;



                    if (elementoAtivo && elementoAtivo !== document.body && typeof elementoAtivo.blur === 'function') {

                              elementoAtivo.blur();

                    }



                    return window.Swal.fire(Object.assign({

                              returnFocus: false,

                              heightAuto: false

                    }, opcoes || {}));

          }



          function exibirMensagensFlash() {

                    if (!window.maloteProtocoloFlashSuccess && !window.maloteProtocoloFlashError) {

                              return;

                    }



                    carregarSweetAlert().then(function () {

                              if (window.maloteProtocoloFlashSuccess) {

                                        return abrirSweetAlert({

                                                  icon: 'success',

                                                  title: 'Sucesso!',

                                                  text: window.maloteProtocoloFlashSuccess,

                                                  confirmButtonText: 'OK'

                                        }).then(function () {

                                                  window.maloteProtocoloFlashSuccess = null;

                                        });

                              }



                              if (window.maloteProtocoloFlashError) {

                                        return abrirSweetAlert({

                                                  icon: 'error',

                                                  title: 'Não foi possível concluir',

                                                  text: window.maloteProtocoloFlashError,

                                                  confirmButtonText: 'OK'

                                        }).then(function () {

                                                  window.maloteProtocoloFlashError = null;

                                        });

                              }

                    }).catch(function (erro) {

                              console.error('Erro ao carregar SweetAlert2:', erro);

                              window.alert(erro.message || 'Não foi possível exibir a mensagem.');

                    });

          }



          document.addEventListener('DOMContentLoaded', exibirMensagensFlash);



          /*

              * Valida somente depois da confirmação do usuário.

              * Se houver campo obrigatório vazio, o SweetAlert já estará fechado,

              * o navegador exibirá a validação nativa e a próxima tentativa continuará

              * habilitada para abrir uma nova confirmação.

              */

          function validarFormulario(form) {

                    if (typeof form.checkValidity === 'function' && !form.checkValidity()) {

                              form.reportValidity();

                              return false;

                    }



                    return true;

          }



          function enviarFormularioConfirmado(form, botao) {

                    // IMPORTANTE: não marcar como confirmado antes da validação.

                    if (!validarFormulario(form)) {

                              form.dataset.swalConfirmed = '0';

                              return;

                    }



                    form.dataset.swalConfirmed = '1';



                    if (typeof form.requestSubmit === 'function') {

                              if (botao && botao.form === form) {

                                        form.requestSubmit(botao);

                              } else {

                                        form.requestSubmit();

                              }

                              return;

                    }



                    if (botao && botao.name) {

                              var hidden = document.createElement('input');

                              hidden.type = 'hidden';

                              hidden.name = botao.name;

                              hidden.value = botao.value;

                              form.appendChild(hidden);

                    }



                    HTMLFormElement.prototype.submit.call(form);

          }



          function confirmarFormulario(form, botao, configuracao) {

                    if (!form || form.dataset.swalConfirmed === '1') {

                              return;

                    }



                    carregarSweetAlert().then(function () {

                              return abrirSweetAlert({

                                        title: configuracao.title,

                                        text: configuracao.text,

                                        icon: configuracao.icon,

                                        showCancelButton: true,

                                        confirmButtonText: 'Sim',

                                        cancelButtonText: 'Não',

                                        reverseButtons: true,

                                        focusCancel: true

                              });

                    }).then(function (resultado) {

                              if (!resultado || !resultado.isConfirmed) {

                                        return;

                              }



                              enviarFormularioConfirmado(form, botao);

                    }).catch(function (erro) {

                              form.dataset.swalConfirmed = '0';

                              console.error('Erro na confirmação do protocolo:', erro);

                              window.alert(erro.message || 'Não foi possível abrir a confirmação.');

                    });

          }



          /*

              * Clique do botão: intercepta antes do envio para mostrar a confirmação.

              * O indicador swalConfirmed só é ativado depois da validação dos campos.

              */

          document.addEventListener('click', function (event) {

                    var alvo = event.target.nodeType === 3 ? event.target.parentElement : event.target;

                    var botao = alvo.closest('button[data-swal-title]');



                    if (!botao) {

                              return;

                    }



                    var form = botao.form;



                    if (!form || form.dataset.swalConfirmed === '1') {

                              return;

                    }



                    event.preventDefault();

                    event.stopImmediatePropagation();



                    confirmarFormulario(form, botao, {

                              title: botao.dataset.swalTitle || 'Deseja confirmar?',

                              text: botao.dataset.swalText || 'Deseja continuar?',

                              icon: botao.dataset.swalIcon || 'question'

                    });

          }, true);



          // Também cobre envio por teclado (Enter), sem duplicar a confirmação do clique.

          document.addEventListener('submit', function (event) {

                    var form = event.target;



                    if (!form.matches('.js-swal-confirm') || form.dataset.swalConfirmed === '1') {

                              return;

                    }



                    event.preventDefault();

                    event.stopImmediatePropagation();



                    var botao = event.submitter;

                    confirmarFormulario(form, botao, {

                              title: botao && botao.dataset.swalTitle

                                        ? botao.dataset.swalTitle

                                        : 'Deseja confirmar o recebimento?',

                              text: botao && botao.dataset.swalText

                                        ? botao.dataset.swalText

                                        : 'Confirma que todos os itens foram conferidos e deseja registrar o recebimento deste protocolo?',

                              icon: botao && botao.dataset.swalIcon

                                        ? botao.dataset.swalIcon

                                        : 'question'

                    });

          }, true);

})();

</script>

@endpush
  