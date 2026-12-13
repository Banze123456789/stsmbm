@extends('adminlte::page')
@section('title', 'Retirar Protocolo')
@section('content_header')<h1 class="h4 font-weight-bold">Confirmar retirada do protocolo</h1>@stop
@section('content')
    @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
    <div class="card card-primary card-outline">
        <div class="card-body">
            <h4 class="font-weight-bold">{{ $protocolo->numero_protocolo }}</h4>
            <p><strong>Destino:</strong> {{ $protocolo->unidadeDestino->nome ?? 'Unidade não informada' }}</p>
            <p><strong>Itens do protocolo:</strong></p>
            @if($protocolo->itens->isEmpty())
                <p class="text-muted">Nenhum item cadastrado.</p>
            @else
                <ul class="list-group mb-3">
                    @foreach($protocolo->itens as $item)
                        <li class="list-group-item">{{ $item->descricao }}</li>
                    @endforeach
                </ul>
            @endif
            <form method="POST" action="{{ route('malote.transporte-fisico.motorista.retirar') }}">
                @csrf
                <input type="hidden" name="protocolo_id" value="{{ $protocolo->id }}">
                <button class="btn btn-success btn-lg btn-block"><i class="fas fa-truck mr-1"></i> Confirmar retirada</button>
            </form>
            <a href="{{ route('malote.transporte-fisico.motorista') }}" class="btn btn-outline-secondary btn-lg btn-block mt-2">Voltar</a>
        </div>
    </div>
    @if($transporte && $transporte->status === 'em_transporte')
        <form method="POST" action="{{ route('malote.transporte-fisico.motorista.devolver', $transporte->id) }}" onsubmit="return confirm('Confirma a devolução deste protocolo ao palete?')">
            @csrf
            <button class="btn btn-warning btn-lg btn-block"><i class="fas fa-undo mr-1"></i> Devolver ao palete</button>
        </form>
    @endif
@stop
