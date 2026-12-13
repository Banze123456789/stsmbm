@extends('adminlte::page')

@section('title', 'Transporte Físico - Motorista')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <h1 class="h4 font-weight-bold mb-2 mb-md-0">Área do Motorista</h1>

        <a href="{{ route('malote.central.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card card-primary card-outline">
        <div class="card-body">
            <h5 class="font-weight-bold">Localizar protocolo</h5>
            <p class="text-muted">Se o protocolo não estiver na lista, digite somente os números, sem PE e sem hífens.</p>

            <form method="POST" action="{{ route('malote.transporte-fisico.motorista.buscar') }}">
                @csrf
                <div class="form-group">
                    <label for="numero_protocolo">Número do protocolo</label>
                    <input
                        id="numero_protocolo"
                        name="numero_protocolo"
                        class="form-control form-control-lg"
                        inputmode="numeric"
                        autocomplete="off"
                        value="{{ old('numero_protocolo') }}"
                        placeholder="Somente números"
                    >
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <i class="fas fa-search mr-1"></i> Localizar protocolo
                </button>
            </form>
        </div>
    </div>

    {{-- FILTRO DAS DUAS LISTAS, SEM ALTERAR A BUSCA DE PROTOCOLO --}}
    <div class="card card-outline card-info">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('malote.transporte-fisico.motorista') }}">
                <div class="form-row align-items-end">
                    <div class="form-group col-md-9 mb-md-0">
                        <label for="unidade_destino_id">Filtrar por unidade de destino</label>
                        <select id="unidade_destino_id" name="unidade_destino_id" class="form-control">
                            <option value="">Todas as unidades</option>
                            @foreach($unidadesDestino as $unidade)
                                <option value="{{ $unidade->idunidade }}" {{ (string) $unidadeDestinoId === (string) $unidade->idunidade ? 'selected' : '' }}>
                                    {{ $unidade->unidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group col-md-3 mb-0">
                        <button type="submit" class="btn btn-info btn-block">
                            <i class="fas fa-filter mr-1"></i> Filtrar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- PROTOCOLOS DISPONÍVEIS PARA RETIRADA --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-boxes mr-1"></i>
                Protocolos disponíveis para retirar
            </h3>
            <div class="card-tools">
                <span class="badge badge-secondary">{{ $protocolosRetirar->total() }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Protocolo</th>
                        <th>Unidade de origem</th>
                        <th>Unidade de destino</th>
                        <th class="text-center" style="width: 150px;">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($protocolosRetirar as $protocolo)
                        <tr>
                            <td class="font-weight-bold align-middle">
                                {{ $protocolo->numero_protocolo }}
                            </td>
                            <td class="align-middle">
                                {{ $protocolo->unidadeOrigem->unidade ?? 'Origem não localizada' }}
                            </td>
                            <td class="align-middle">
                                {{ $protocolo->unidadeDestino->unidade ?? 'Destino não localizado' }}
                            </td>
                            <td class="text-center align-middle">
                                <form
                                    method="POST"
                                    action="{{ route('malote.transporte-fisico.motorista.retirar') }}"
                                    onsubmit="return confirm('Confirma a retirada deste protocolo para entrega?');"
                                >
                                    @csrf
                                    <input type="hidden" name="protocolo_id" value="{{ $protocolo->id }}">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-hand-holding mr-1"></i> Retirar
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-muted p-4">
                                Não há protocolos aguardando retirada.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($protocolosRetirar->hasPages())
            <div class="card-footer">
                {{ $protocolosRetirar->links() }}
            </div>
        @endif
    </div>

    {{-- PROTOCOLOS JÁ RETIRADOS --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title font-weight-bold">
                <i class="fas fa-truck-loading mr-1"></i>
                Protocolos já retirados
            </h3>
            <div class="card-tools">
                <span class="badge badge-warning">{{ $protocolosRetirados->total() }}</span>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Protocolo</th>
                        <th>Unidade de origem</th>
                        <th>Unidade de destino</th>
                        <th>Motorista responsável</th>
                        <th class="text-center" style="width: 150px;">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($protocolosRetirados as $protocolo)
                        <tr>
                            <td class="font-weight-bold align-middle">
                                {{ $protocolo->numero_protocolo }}
                            </td>
                            <td class="align-middle">
                                {{ $protocolo->unidadeOrigem->unidade ?? 'Origem não localizada' }}
                            </td>
                            <td class="align-middle">
                                {{ $protocolo->unidadeDestino->unidade ?? 'Destino não localizado' }}
                            </td>
                            <td class="align-middle">
                                <strong>
                                    {{ $protocolo->transporte_motorista ?: 'Motorista não identificado' }}
                                </strong>
                                @if((string) $protocolo->transporte_motorista_id === (string) auth()->id())
                                    <span class="badge badge-info ml-1">Você</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                @if((string) $protocolo->transporte_motorista_id === (string) auth()->id())
                                    <form
                                        method="POST"
                                        action="{{ route('malote.transporte-fisico.motorista.devolver', $protocolo->transporte_fisico_id) }}"
                                        onsubmit="return confirm('Deseja devolver este protocolo ao palete?');"
                                    >
                                        @csrf
                                        <button type="submit" class="btn btn-outline-warning btn-sm">
                                            <i class="fas fa-undo mr-1"></i> Devolver
                                        </button>
                                    </form>
                                @else
                                    <span class="text-muted">Em posse do motorista</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">
                                Nenhum protocolo foi retirado no momento.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($protocolosRetirados->hasPages())
            <div class="card-footer">
                {{ $protocolosRetirados->links() }}
            </div>
        @endif
    </div>
@stop
