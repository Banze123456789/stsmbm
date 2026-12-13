@extends('adminlte::page')
@section('title', 'Confirmar Entrega Física')
@section('content_header')<h1 class="h4 font-weight-bold">Confirmar entrega física</h1>@stop
@section('content')
    <div class="card card-primary card-outline">
        <div class="card-body">
            <h4 class="font-weight-bold">{{ $protocolo->numero_protocolo }}</h4>
            <p><strong>Unidade de destino:</strong> {{ $protocolo->unidadeDestino->nome ?? 'Unidade não informada' }}</p>
            <p><strong>Motorista:</strong> {{ $transporte->motorista_nome }}</p>
            <p><strong>Profissional recebedor:</strong> {{ $colaborador->nome }}</p>
            <p><strong>CPF:</strong> {{ $cpf }}</p>
            <hr>
            <h5 class="font-weight-bold">Itens do protocolo</h5>
            @if($protocolo->itens->isEmpty())
                <p class="text-muted">Nenhum item cadastrado.</p>
            @else
                <ul class="list-group mb-3">
                    @foreach($protocolo->itens as $item)
                        <li class="list-group-item">{{ $item->descricao }}</li>
                    @endforeach
                </ul>
            @endif
            <div class="alert alert-info">Confira os dados acima. A confirmação registra somente a entrega física e não altera o recebimento eletrônico do protocolo.</div>
            <form method="POST" action="{{ route('malote.transporte-fisico.recebimento.confirmar') }}" onsubmit="return confirm('Confirma o recebimento físico deste protocolo?')">
                @csrf
                <input type="hidden" name="protocolo_id" value="{{ $protocolo->id }}">
                <input type="hidden" name="colaborador_id" value="{{ $colaborador->id_colab }}">
                <input type="hidden" name="cpf" value="{{ $cpf }}">
                <button class="btn btn-success btn-lg btn-block"><i class="fas fa-check mr-1"></i> Confirmar recebimento físico</button>
            </form>
            <a href="{{ route('malote.transporte-fisico.recebimento') }}" class="btn btn-outline-secondary btn-block mt-2">Voltar</a>
        </div>
    </div>
@stop
