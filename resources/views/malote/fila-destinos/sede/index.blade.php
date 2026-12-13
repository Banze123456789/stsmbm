@extends('adminlte::page')

@section('title', 'Relação de Malotes Enviados para SEDE')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1 class="mb-1"><i class="fas fa-file-alt text-primary mr-2"></i>Relação de Malotes Enviados para SEDE</h1>
        <p class="text-muted mb-0">Histórico das remessas físicas finalizadas pela CTA.</p>
    </div>
    <a href="{{ route('malote.fila-destinos.index') }}" class="btn btn-secondary btn-sm"><i class="fas fa-arrow-left mr-1"></i> Voltar à fila</a>
</div>
@stop

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-filter mr-1"></i>Filtros</h3></div>
    <div class="card-body">
        <form method="GET" action="{{ route('malote.fila-destinos.sede.index') }}">
            <div class="form-row">
                <div class="form-group col-md-3"><label>Data inicial</label><input type="date" name="data_inicial" class="form-control" value="{{ $dados['data_inicial'] ?? '' }}"></div>
                <div class="form-group col-md-3"><label>Data final</label><input type="date" name="data_final" class="form-control" value="{{ $dados['data_final'] ?? '' }}"></div>
                <div class="form-group col-md-3">
                    <label>Unidade de origem</label>
                    <select name="unidade_origem_id" class="form-control">
                        <option value="">Todas</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->idunidade }}" @selected((string)($dados['unidade_origem_id'] ?? '') === (string)$unidade->idunidade)>{{ $unidade->unidade }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-3"><label>Lacre</label><input type="text" name="lacre" class="form-control" inputmode="numeric" pattern="[0-9]+" value="{{ $dados['lacre'] ?? '' }}" placeholder="Número do lacre"></div>
            </div>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-search mr-1"></i>Consultar</button>
            <a href="{{ route('malote.fila-destinos.sede.index') }}" class="btn btn-secondary btn-sm">Limpar</a>
        </form>
    </div>
</div>

<div class="card card-outline card-secondary">
    <div class="card-header">
        <h3 class="card-title">Remessas finalizadas</h3>
        <div class="card-tools"><span class="badge badge-primary">{{ $movimentacoes->total() }} protocolo(s)</span></div>
    </div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light">
                <tr><th>Unidade de origem</th><th>Data de criação</th><th>Data de envio</th><th>Protocolo</th><th>Item</th><th>Aos cuidados de</th><th>Lacre</th></tr>
            </thead>
            <tbody>
            @forelse($movimentacoes as $movimentacao)
                @php
                    $protocolo = $movimentacao->protocolo;
                    $detalhes = $movimentacao->detalhes ?? [];
                    $itens = $protocolo?->itens ?? collect();
                    $lacre = (string) ($detalhes['lacre_novo'] ?? $protocolo?->lacre ?? '');
                @endphp
                <tr>
                    <td>{{ $movimentacao->unidadeOrigem->unidade ?? 'Não identificada' }}</td>
                    <td>{{ $protocolo?->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $movimentacao->data_movimentacao?->format('d/m/Y H:i') ?? '-' }}</td>
                    <td>{{ $protocolo?->numero_protocolo ?? '-' }}</td>
                    <td>
                        @forelse($itens as $item)
                            <div><strong>{{ data_get($item, 'tipoItem.descricao') ?: data_get($item, 'categoria.nome') ?: 'Item' }}</strong>
                            @if($item->descricao)<div class="small text-muted">{{ $item->descricao }}</div>@endif</div>
                        @empty - @endforelse
                    </td>
                    <td>{{ $protocolo?->aos_cuidados_de ?: '-' }}</td>
                    <td>
                        @if($lacre !== '')
                            <a href="{{ route('malote.fila-destinos.sede.imprimir', $movimentacao->id) }}"
                               class="font-weight-bold" target="_blank" rel="noopener"
                               title="Abrir relação para impressão do lacre {{ $lacre }}">
                                <i class="fas fa-print mr-1"></i>{{ $lacre }}
                            </a>
                        @else
                            <strong>-</strong>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Nenhuma remessa para a SEDE foi encontrada com os filtros informados.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    @if($movimentacoes->hasPages())
        <div class="card-footer clearfix">{{ $movimentacoes->links() }}</div>
    @endif
</div>
@stop
