@extends('adminlte::page')

@section('title', 'Localizar Protocolo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Localizar Protocolo</h1>
            <small class="text-muted">Consulta da trajetória e do histórico completo do protocolo.</small>
        </div>
        <a href="{{ route('malote-protocolos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>
    </div>
@stop

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('malote-protocolos.localizar') }}">
                <div class="form-row align-items-end">
                    <div class="col-md-8">
                        <label for="numero">Número do protocolo</label>
                        <input type="text" name="numero" id="numero" class="form-control"
                               value="{{ $numero }}" maxlength="30"
                               placeholder="Informe o número do protocolo" autocomplete="off" required>
                    </div>
                    <div class="col-md-4 mt-2 mt-md-0">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search"></i> Pesquisar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @if($pesquisou && !$protocolo && $resultados->isEmpty())
        <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i>
            Nenhum protocolo encontrado para o número informado.
        </div>
    @endif

    @if($resultados->count() > 1 && !$protocolo)
        <div class="card">
            <div class="card-header"><h3 class="card-title">Protocolos encontrados</h3></div>
            <div class="card-body table-responsive p-0">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Protocolo</th>
                            <th>Origem</th>
                            <th>Destino</th>
                            <th>Status</th>
                            <th>Envio</th>
                            <th class="text-right">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($resultados as $itemResultado)
                            <tr>
                                <td>{{ $itemResultado->numero_protocolo }}</td>
                                <td>{{ data_get($itemResultado, 'unidadeOrigem.nome') ?? data_get($itemResultado, 'unidadeOrigem.nome_unidade') ?? '—' }}</td>
                                <td>{{ data_get($itemResultado, 'unidadeDestino.nome') ?? data_get($itemResultado, 'unidadeDestino.nome_unidade') ?? '—' }}</td>
                                <td>{{ $itemResultado->status ?? '—' }}</td>
                                <td>{{ $itemResultado->data_envio ? $itemResultado->data_envio->format('d/m/Y H:i') : '—' }}</td>
                                <td class="text-right">
                                    <a class="btn btn-sm btn-primary" href="{{ route('malote-protocolos.localizar', ['id' => $itemResultado->id]) }}">
                                        <i class="fas fa-eye"></i> Visualizar
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    @if($protocolo)
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">Identificação do protocolo {{ $protocolo->numero_protocolo }}</h3>
                <div class="card-tools">
                    <span class="badge badge-info">{{ $protocolo->status ?? 'Status não informado' }}</span>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 mb-3"><strong>Número</strong><br>{{ $protocolo->numero_protocolo }}</div>
                    <div class="col-md-3 mb-3"><strong>Lacre</strong><br>{{ $protocolo->lacre ?: '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Origem</strong><br>{{ data_get($protocolo, 'unidadeOrigem.nome') ?? data_get($protocolo, 'unidadeOrigem.nome_unidade') ?? '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Destino</strong><br>{{ data_get($protocolo, 'unidadeDestino.nome') ?? data_get($protocolo, 'unidadeDestino.nome_unidade') ?? '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Recebimento atual</strong><br>{{ data_get($protocolo, 'unidadeRecebimentoAtual.nome') ?? data_get($protocolo, 'unidadeRecebimentoAtual.nome_unidade') ?? '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Setor CTA</strong><br>{{ data_get($protocolo, 'setorCta.nome') ?? '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Enviado em</strong><br>{{ $protocolo->data_envio ? $protocolo->data_envio->format('d/m/Y H:i') : '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Recebido em</strong><br>{{ $protocolo->data_recebimento ? $protocolo->data_recebimento->format('d/m/Y H:i') : '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Concluído em</strong><br>{{ $protocolo->data_conclusao ? $protocolo->data_conclusao->format('d/m/Y H:i') : '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Aos cuidados de</strong><br>{{ $protocolo->aos_cuidados_de ?: '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Criado por</strong><br>{{ data_get($protocolo, 'criador.name') ?? data_get($protocolo, 'criador.nome') ?? '—' }}</div>
                    <div class="col-md-3 mb-3"><strong>Última atualização por</strong><br>{{ data_get($protocolo, 'atualizador.name') ?? data_get($protocolo, 'atualizador.nome') ?? '—' }}</div>
                </div>
                @if($protocolo->observacao)
                    <hr>
                    <strong>Observação</strong>
                    <p class="mb-0">{{ $protocolo->observacao }}</p>
                @endif
            </div>
        </div>

        <div class="card card-outline card-info">
            <div class="card-header"><h3 class="card-title">Histórico de movimentações</h3></div>
            <div class="card-body">
                @forelse($protocolo->movimentacoes->sortBy('data_movimentacao') as $movimentacao)
                    <div class="post">
                        <div class="row">
                            <div class="col-md-3"><strong>{{ $movimentacao->data_movimentacao ? $movimentacao->data_movimentacao->format('d/m/Y H:i') : 'Data não informada' }}</strong></div>
                            <div class="col-md-3"><strong>{{ $movimentacao->acao ?: 'Movimentação' }}</strong></div>
                            <div class="col-md-3">{{ $movimentacao->status_anterior ?: '—' }} &rarr; {{ $movimentacao->status_novo ?: '—' }}</div>
                            <div class="col-md-3">{{ data_get($movimentacao, 'usuario.name') ?? data_get($movimentacao, 'usuario.nome') ?? 'Usuário não identificado' }}</div>
                        </div>
                        <div class="text-muted mt-1">
                            Origem: {{ data_get($movimentacao, 'unidadeOrigem.nome') ?? data_get($movimentacao, 'unidadeOrigem.nome_unidade') ?? '—' }}
                            | Destino: {{ data_get($movimentacao, 'unidadeDestino.nome') ?? data_get($movimentacao, 'unidadeDestino.nome_unidade') ?? '—' }}
                        </div>
                        @if($movimentacao->justificativa)
                            <div class="mt-1"><strong>Justificativa:</strong> {{ $movimentacao->justificativa }}</div>
                        @endif
                        @if($movimentacao->detalhes)
                            <details class="mt-1">
                                <summary>Detalhes registrados</summary>
                                <pre class="mt-2 mb-0 text-wrap">{{ json_encode($movimentacao->detalhes, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </details>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Não há movimentações registradas para este protocolo.</p>
                @endforelse
            </div>
        </div>

        <div class="card card-outline card-secondary">
            <div class="card-header"><h3 class="card-title">Itens do protocolo</h3></div>
            <div class="card-body table-responsive">
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>Descrição</th><th>Categoria</th><th>Tipo</th><th>Conferência</th><th>Conferido por</th><th>Exclusão</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($protocolo->itens as $item)
                            <tr class="{{ $item->excluido_em ? 'table-warning' : '' }}">
                                <td>{{ $item->descricao }}</td>
                                <td>{{ data_get($item, 'categoria.nome') ?? '—' }}</td>
                                <td>{{ data_get($item, 'tipoItem.descricao') ?? '—' }}</td>
                                <td>
                                    @if($item->conforme === null) Pendente
                                    @elseif($item->conforme) Conforme
                                    @else Não conforme
                                    @endif
                                    @if($item->observacao_conferencia)<br><small>{{ $item->observacao_conferencia }}</small>@endif
                                    @if($item->conforme_cta !== null)
                                        <br><small>CTA: {{ $item->conforme_cta ? 'Conforme' : 'Não conforme' }}</small>
                                        @if($item->observacao_conferencia_cta)<br><small>{{ $item->observacao_conferencia_cta }}</small>@endif
                                    @endif
                                </td>
                                <td>
                                    {{ data_get($item, 'usuarioConferencia.name') ?? data_get($item, 'usuarioConferencia.nome') ?? '—' }}
                                    @if($item->data_conferencia)<br><small>{{ $item->data_conferencia->format('d/m/Y H:i') }}</small>@endif
                                    @if($item->usuario_conferencia_cta_id)<br><small>CTA: {{ data_get($item, 'usuarioConferenciaCta.name') ?? data_get($item, 'usuarioConferenciaCta.nome') ?? '—' }}</small>@endif
                                </td>
                                <td>
                                    @if($item->excluido_em)
                                        <span class="badge badge-warning">Excluído</span><br>
                                        <small>{{ \Illuminate\Support\Carbon::parse($item->excluido_em)->format('d/m/Y H:i') }}</small><br>
                                        <small>Por: {{ data_get($usuariosExclusao->get($item->excluido_por_id), 'name') ?? data_get($usuariosExclusao->get($item->excluido_por_id), 'nome') ?? '—' }}</small>
                                        @if($item->justificativa_exclusao)<br><small>Justificativa: {{ $item->justificativa_exclusao }}</small>@endif
                                    @else
                                        —
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-muted">Nenhum item registrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card card-outline card-danger">
            <div class="card-header"><h3 class="card-title">Não conformidades</h3></div>
            <div class="card-body">
                @forelse($protocolo->naoConformidades->sortBy('created_at') as $naoConformidade)
                    <div class="border rounded p-3 mb-3">
                        <div class="d-flex justify-content-between flex-wrap">
                            <strong>{{ $naoConformidade->status ?: 'Não conformidade' }}</strong>
                            <small class="text-muted">Registro: {{ $naoConformidade->created_at ? $naoConformidade->created_at->format('d/m/Y H:i') : '—' }}</small>
                        </div>
                        <p class="mb-2"><strong>Motivo:</strong> {{ $naoConformidade->motivo ?: '—' }}</p>
                        <p class="mb-2"><strong>Unidade responsável:</strong> {{ data_get($naoConformidade, 'unidadeResponsavel.nome') ?? data_get($naoConformidade, 'unidadeResponsavel.nome_unidade') ?? '—' }}</p>
                        @if($naoConformidade->unidade_validacao_id)
                            <p class="mb-2"><strong>Unidade de validação:</strong> {{ data_get($naoConformidade, 'unidadeValidacao.nome') ?? data_get($naoConformidade, 'unidadeValidacao.nome_unidade') ?? '—' }}</p>
                        @endif
                        <p class="mb-2"><strong>Registrado por:</strong> {{ data_get($naoConformidade, 'usuarioRegistro.name') ?? data_get($naoConformidade, 'usuarioRegistro.nome') ?? '—' }}</p>
                        @if($naoConformidade->resposta)
                            <p class="mb-2"><strong>Resposta:</strong> {{ $naoConformidade->resposta }}</p>
                        @endif
                        @if($naoConformidade->usuario_resolucao_id)
                            <p class="mb-2"><strong>Resolvido por:</strong> {{ data_get($naoConformidade, 'usuarioResolucao.name') ?? data_get($naoConformidade, 'usuarioResolucao.nome') ?? '—' }}</p>
                        @endif
                        @if($naoConformidade->data_resolucao)
                            <p class="mb-2"><strong>Data da resolução:</strong> {{ $naoConformidade->data_resolucao->format('d/m/Y H:i') }}</p>
                        @endif
                        @if($naoConformidade->item_snapshot)
                            <details>
                                <summary>Dados do item no momento do registro</summary>
                                <pre class="mt-2 mb-0 text-wrap">{{ json_encode($naoConformidade->item_snapshot, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                            </details>
                        @endif
                    </div>
                @empty
                    <p class="text-muted mb-0">Não há não conformidades registradas para este protocolo.</p>
                @endforelse
            </div>
        </div>
    @endif
@stop

@section('css')
    <style>
        .post { border-bottom: 1px solid #dee2e6; padding-bottom: 14px; margin-bottom: 14px; }
        .post:last-child { border-bottom: 0; margin-bottom: 0; padding-bottom: 0; }
        pre.text-wrap { white-space: pre-wrap; overflow-wrap: anywhere; background: #f8f9fa; padding: 10px; border-radius: 4px; }
    </style>
@stop
