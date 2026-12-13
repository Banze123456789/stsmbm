
@extends('adminlte::page')

@section('title', 'Recebimento Físico')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="h4 font-weight-bold mb-1">
                <i class="fas fa-truck-loading text-primary mr-2"></i>
                Recebimento Físico
            </h1>
            <p class="text-muted mb-0">
                Protocolos retirados para entrega física e aguardando recebimento pela unidade.
            </p>
        </div>

        <a href="{{ route('malote.central.index') }}" class="btn btn-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FILTROS --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-1"></i>
                Filtrar protocolos
            </h3>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('malote.transporte-fisico.recebimento') }}">
                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Unidade de destino</label>

                            <select name="unidade_id" class="form-control">
                                <option value="">Todas as unidades</option>

                                @foreach($unidades as $unidade)
                                    <option value="{{ $unidade->idunidade }}"
                                        {{ request('unidade_id') == $unidade->idunidade ? 'selected' : '' }}>
                                        {{ $unidade->unidade }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Número do protocolo</label>

                            <input
                                type="text"
                                name="numero_protocolo"
                                class="form-control"
                                inputmode="numeric"
                                placeholder="Somente números"
                                value="{{ request('numero_protocolo') }}"
                            >
                        </div>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <div class="form-group w-100">
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search mr-1"></i>
                                Filtrar
                            </button>
                        </div>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- LISTAGEM --}}
    <div class="card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clipboard-list mr-1"></i>
                Protocolos aguardando recebimento
            </h3>

            <div class="card-tools">
                <span class="badge badge-warning">
                    {{ $protocolos->total() }} protocolo(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            @forelse($protocolos as $protocolo)

                <div class="border-bottom p-3">

                    <div class="row">

                        <div class="col-lg-8">

                            <div class="d-flex justify-content-between flex-wrap">
                                <div>
                                    <h5 class="font-weight-bold mb-1">
                                        {{ $protocolo->numero_protocolo }}
                                    </h5>

                                    <span class="badge badge-warning">
                                        Em transporte
                                    </span>
                                </div>

                                <small class="text-muted">
                                    Enviado em:
                                    {{ $protocolo->data_envio
                                        ? \Carbon\Carbon::parse($protocolo->data_envio)->format('d/m/Y H:i')
                                        : '-' }}
                                </small>
                            </div>

                            <div class="row mt-3">

                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">Origem</small>

                                    <strong>
                                        {{ $protocolo->unidadeOrigem->unidade ?? '-' }}
                                    </strong>
                                </div>

                                <div class="col-md-6 mb-2">
                                    <small class="text-muted d-block">Destino</small>

                                    <strong class="text-primary">
                                        {{ $protocolo->unidadeDestino->unidade ?? '-' }}
                                    </strong>
                                </div>

                            </div>

                            <div class="mt-2">
                                <strong class="d-block mb-2">
                                    <i class="fas fa-file-alt mr-1 text-muted"></i>
                                    Itens do protocolo
                                </strong>

                                @if($protocolo->itens->isNotEmpty())
                                    <ul class="mb-0 pl-4">
                                        @foreach($protocolo->itens as $item)
                                            <li>
                                                {{ $item->descricao }}
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <small class="text-muted">
                                        Nenhum item cadastrado.
                                    </small>
                                @endif
                            </div>

                        </div>

                        <div class="col-lg-4 mt-3 mt-lg-0">

                            <div class="card bg-light mb-0">
                                <div class="card-body">

                                    <h6 class="font-weight-bold">
                                        <i class="fas fa-user-check text-primary mr-1"></i>
                                        Confirmar recebimento
                                    </h6>

                                    <form
                                        method="POST"
                                        action="{{ route('malote.transporte-fisico.recebimento.buscar') }}"
                                    >
                                        @csrf

                                        <input
                                            type="hidden"
                                            name="numero_protocolo"
                                            value="{{ $protocolo->numero_protocolo }}"
                                        >

                                        <div class="form-group mb-2">
                                            <label>CPF do profissional recebedor</label>

                                            <input
                                                type="text"
                                                name="cpf"
                                                class="form-control"
                                                inputmode="numeric"
                                                maxlength="14"
                                                placeholder="000.000.000-00"
                                                required
                                            >
                                        </div>

                                        <button type="submit" class="btn btn-success btn-block">
                                            <i class="fas fa-search mr-1"></i>
                                            Validar CPF e continuar
                                        </button>

                                    </form>

                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="text-center p-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>

                    <h5>Nenhum protocolo encontrado</h5>

                    <p class="text-muted mb-0">
                        Não existem protocolos em transporte físico aguardando recebimento
                        com os filtros informados.
                    </p>
                </div>

            @endforelse

        </div>

        @if($protocolos->hasPages())
            <div class="card-footer clearfix">
                {{ $protocolos->links() }}
            </div>
        @endif

    </div>

@stop
