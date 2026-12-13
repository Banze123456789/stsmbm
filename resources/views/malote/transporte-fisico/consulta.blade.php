@extends('adminlte::page')
@section('title', 'Consulta do Transporte Físico')
@section('content_header')<h1 class="h4 font-weight-bold">Consulta do Transporte Físico</h1>@stop
@section('content')
    <div class="card">
        <div class="table-responsive">
            <table class="table table-striped table-hover mb-0">
                <thead><tr><th>Data e hora</th><th>Protocolo</th><th>Ação</th><th>Responsável</th><th>Recebedor</th><th>Situação</th></tr></thead>
                <tbody>
                @forelse($movimentacoes as $mov)
                    <tr>
                        <td>{{ optional($mov->data_movimentacao)->format('d/m/Y H:i') }}</td>
                        <td>{{ $mov->numero_protocolo }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($mov->acao)) }}</td>
                        <td>{{ $mov->usuario_nome }}</td>
                        <td>{{ $mov->nome_recebedor ?? '—' }}</td>
                        <td>{{ str_replace('_', ' ', ucfirst($mov->status_novo)) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted p-4">Nenhuma movimentação registrada.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $movimentacoes->links() }}</div>
    </div>
@stop
