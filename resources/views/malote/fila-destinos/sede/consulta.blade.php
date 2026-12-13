@extends('adminlte::page')

@section('title', 'Malotes enviados à SEDE')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1 class="mb-1"><i class="fas fa-boxes text-primary mr-2"></i>Malotes enviados à SEDE</h1>
        <p class="text-muted mb-0">Consulta dos lacres das remessas físicas finalizadas pela CTA e dos protocolos vinculados.</p>
    </div>
    <a href="{{ route('malote.central.index') }}" class="btn btn-secondary btn-sm">
        <i class="fas fa-arrow-left mr-1"></i> Voltar
    </a>
</div>
@stop 

@section('content')
<div class="card card-outline card-primary">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-search mr-1"></i>Filtros da consulta</h3>
    </div>
    <div class="card-body">
        <form method="GET" action="{{ route('malote.fila-destinos.sede.index') }}">
            <div class="form-row align-items-end">
                <div class="form-group col-md-3">
                    <label for="data_inicial">Data inicial</label>
                    <input type="date" id="data_inicial" name="data_inicial" class="form-control"
                        value="{{ $dados['data_inicial'] ?? '' }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="data_final">Data final</label>
                    <input type="date" id="data_final" name="data_final" class="form-control"
                        value="{{ $dados['data_final'] ?? '' }}">
                </div>
                <div class="form-group col-md-3">
                    <label for="unidade_origem_id">Unidade de origem</label>
                    <select id="unidade_origem_id" name="unidade_origem_id" class="form-control">
                        <option value="">Todas</option>
                        @foreach($unidades as $unidade)
                            <option value="{{ $unidade->idunidade }}" @selected(($dados['unidade_origem_id'] ?? '') == $unidade->idunidade)>
                                {{ $unidade->unidade }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-2">
                    <label for="lacre">Número do lacre</label>
                    <input type="text" id="lacre" name="lacre" class="form-control"
                        inputmode="numeric" pattern="[0-9]*" value="{{ $dados['lacre'] ?? '' }}" placeholder="Somente números">
                </div>
                <div class="form-group col-md-1">
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-search"></i>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="card card-outline card-info">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-archive mr-1"></i>Remessas localizadas</h3>
        <div class="card-tools">
            <span class="badge badge-info">{{ $remessas->count() }} lacre(s)</span>
        </div>
    </div>
    <div class="card-body">
        @forelse($remessas as $remessa)
            <div class="card card-outline card-secondary mb-3">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <strong><i class="fas fa-lock text-success mr-1"></i> Lacre: {{ $remessa['lacre'] }}</strong>
                        <span class="badge badge-primary">{{ $remessa['total'] }} protocolo(s)</span>
                    </div>
                    <small class="text-muted">
                        Data da finalização:
                        {{ $remessa['data'] ? \Carbon\Carbon::parse($remessa['data'])->format('d/m/Y H:i') : 'Não informada' }}
                    </small>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Protocolo</th>
                                    <th>Unidade de origem</th>
                                    <th>Data da remessa</th>
                                    <th>Conteúdo</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($remessa['protocolos'] as $movimentacao)
                                    @php $protocolo = $movimentacao->protocolo; @endphp
                                    <tr>
                                        <td class="font-weight-bold">{{ $protocolo->numero_protocolo ?? 'Protocolo não localizado' }}</td>
                                        <td>{{ $movimentacao->unidadeOrigem->unidade ?? 'Não identificada' }}</td>
                                        <td>{{ $movimentacao->data_movimentacao ? \Carbon\Carbon::parse($movimentacao->data_movimentacao)->format('d/m/Y H:i') : '-' }}</td>
                                        <td>
                                            @if($protocolo && $protocolo->itens->isNotEmpty())
                                                @foreach($protocolo->itens as $item)
                                                    <div>
                                                        <strong>{{ $item->categoria->nome ?? 'Categoria não informada' }}</strong>
                                                        — {{ $item->tipoItem->nome ?? $item->descricao ?? 'Item não informado' }}
                                                        @if(!empty($item->descricao))
                                                            <small class="text-muted d-block">{{ $item->descricao }}</small>
                                                        @endif
                                                    </div>
                                                @endforeach
                                            @else
                                                <span class="text-muted">Sem itens cadastrados</span>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        @empty
            <div class="alert alert-info mb-0">
                <i class="fas fa-info-circle mr-1"></i>
                Nenhum malote físico enviado à SEDE foi encontrado com os filtros informados.
            </div>
        @endforelse
    </div>
</div>
@stop

@section('js')
<script>
document.addEventListener('input', function (event) {
    if (event.target && event.target.id === 'lacre') {
        event.target.value = event.target.value.replace(/[^0-9]/g, '');
    }
});
</script>
@stop
