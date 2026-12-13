@extends('adminlte::page')

@section('title', 'Criar Viagem')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">
            <i class="fas fa-route"></i>
            Criar Viagem
        </h1>

        <small class="text-muted">
            Agrupamento de solicitações para transporte
        </small>

    </div>

</div>

@stop


@section('content')


@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">
            &times;
        </button>

        <i class="fas fa-check-circle"></i>
        {{ session('success') }}
    </div>
@endif

@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">
            &times;
        </button>

        <i class="fas fa-exclamation-triangle"></i>
        <strong>Não foi possível criar a viagem.</strong>

        <br>

        {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show">
        <button type="button" class="close" data-dismiss="alert">
            &times;
        </button>

        <i class="fas fa-exclamation-triangle"></i>
        <strong>Verifique os dados informados.</strong>

        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
<form
    method="POST"
    action="{{ route('transportes.viagens.store') }}"
>

    @csrf

    {{-- ===================================================== --}}
    {{-- SOLICITAÇÃO PRINCIPAL --}}
    {{-- ===================================================== --}}

    <div class="card card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-file-alt"></i>

                Solicitação principal

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-2 col-sm-6">

                    <label>Nº Solicitação</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $solicitacao->id }}"
                        readonly
                    >

                </div>


                <div class="col-md-3 col-sm-6">

                    <label>Solicitante</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $solicitacao->usuarioSolicitante->nome ?? 'Não informado' }}"
                        readonly
                    >

                </div>


                <div class="col-md-3 col-sm-6 mt-3 mt-md-0">

                    <label>{{ ($modoRetorno ?? false) ? 'Data retorno' : 'Data saída' }}</label>

                    <input
                        type="date"
                        name="data_viagem"
                        class="form-control"
                        value="{{ old('data_viagem', ($modoRetorno ?? false) ? ($solicitacao->data_retorno ? \Carbon\Carbon::parse($solicitacao->data_retorno)->format('Y-m-d') : '') : \Carbon\Carbon::parse($solicitacao->data_saida)->format('Y-m-d')) }}"
                        @if($modoRetorno ?? false) readonly @endif
                    >

                    @if(!($modoRetorno ?? false))
                        <small class="form-text text-muted">
                            A data original da solicitação não será alterada. Esta data será utilizada somente para a viagem.
                        </small>
                    @endif

                </div>


                <div class="col-md-2 col-sm-6 mt-3 mt-md-0">

                    <label>Horário inicial</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $solicitacao->hora_saida ? \Carbon\Carbon::parse($solicitacao->hora_saida)->format('H:i') : '-' }}"
                        readonly
                    >

                </div>


                <div class="col-md-2 col-sm-6 mt-3 mt-md-0">

                    @if($isMotoboy)

                        <label>Tipo</label>

                        <input
                            type="text"
                            class="form-control"
                            value="MOTOBOY"
                            readonly
                        >

                    @else

                        <label>Passageiros</label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $solicitacao->quantidade_passageiros }}"
                            readonly
                        >

                    @endif

                </div>

            </div>


            {{-- DADOS INFORMADOS PELO SOLICITANTE --}}
            <div class="row mt-3">

                <div class="col-md-4">
                    <label>
                        <i class="fas fa-comment-alt"></i>
                        Motivo da solicitação
                    </label>

                    <textarea
                        class="form-control"
                        rows="3"
                        readonly
                    >{{ $solicitacao->motivo ?? '-' }}</textarea>
                </div>

                <div class="col-md-4">
                    <label>
                        <i class="fas fa-sticky-note"></i>
                        Observação do solicitante
                    </label>

                    <textarea
                        class="form-control"
                        rows="3"
                        readonly
                    >{{ $solicitacao->observacao ?? '-' }}</textarea>
                </div>

                <div class="col-md-4">
                    <label>
                        <i class="fas fa-file-alt"></i>
                        Documento / informações adicionais
                    </label>

                    <textarea
                        class="form-control"
                        rows="3"
                        readonly
                    >{{ $solicitacao->descricao_documento ?? '-' }}</textarea>
                </div>

            </div>

            @if(!$isMotoboy)
                <div class="row mt-3">
                    <div class="col-md-12">
                        <label>
                            <i class="fas fa-users"></i>
                            Nomes dos passageiros
                        </label>

                        <textarea
                            class="form-control"
                            rows="3"
                            readonly
                        >{{ $solicitacao->passageiro ?? '-' }}</textarea>
                    </div>
                </div>
            @endif



            <div class="row mt-3">

                <div class="col-md-6">

                    <label>Origem</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $solicitacao->origem }}"
                        readonly
                    >

                </div>


                <div class="col-md-6 mt-3 mt-md-0">

                    <label>Destino</label>

                    <input
                        type="text"
                        class="form-control"
                        value="{{ $solicitacao->destino }}"
                        readonly
                    >

                </div>

            </div>

            {{-- ===================================================== --}}
            {{-- ANEXOS DA SOLICITAÇÃO --}}
            {{-- ===================================================== --}}

            <div class="row mt-3">

                <div class="col-md-12">

                    <div class="card card-secondary card-outline mb-0">

                        <div class="card-header py-2">

                            <h3 class="card-title">
                                <i class="fas fa-paperclip"></i>
                                Anexos da solicitação
                            </h3>

                        </div>

                        <div class="card-body py-2">

                            @if(isset($solicitacao->anexos) && $solicitacao->anexos->count())

                                <div class="table-responsive">

                                    <table class="table table-sm table-bordered table-hover mb-0">

                                        <thead class="thead-light">

                                            <tr>
                                                <th>Arquivo</th>
                                                <th class="text-center" style="width: 120px;">
                                                    Tamanho
                                                </th>
                                                <th class="text-center" style="width: 190px;">
                                                    Ações
                                                </th>
                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($solicitacao->anexos as $anexo)

                                                <tr>

                                                    <td class="align-middle">

                                                        <i class="fas fa-file mr-1 text-secondary"></i>

                                                        {{ $anexo->nome_original }}

                                                    </td>

                                                    <td class="text-center align-middle">

                                                        @php
                                                            $tamanho = (int) ($anexo->tamanho ?? 0);

                                                            if ($tamanho >= 1024 * 1024) {
                                                                $tamanhoFormatado = number_format(
                                                                    $tamanho / (1024 * 1024),
                                                                    2,
                                                                    ',',
                                                                    '.'
                                                                ) . ' MB';
                                                            } elseif ($tamanho >= 1024) {
                                                                $tamanhoFormatado = number_format(
                                                                    $tamanho / 1024,
                                                                    2,
                                                                    ',',
                                                                    '.'
                                                                ) . ' KB';
                                                            } else {
                                                                $tamanhoFormatado = $tamanho . ' B';
                                                            }
                                                        @endphp

                                                        {{ $tamanhoFormatado }}

                                                    </td>

                                                    <td class="text-center align-middle">

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.visualizar', $anexo->id) }}"
                                                            target="_blank"
                                                            class="btn btn-info btn-sm"
                                                            title="Visualizar arquivo"
                                                        >
                                                            <i class="fas fa-eye"></i>
                                                            Visualizar
                                                        </a>

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.baixar', $anexo->id) }}"
                                                            class="btn btn-secondary btn-sm"
                                                            title="Baixar arquivo"
                                                        >
                                                            <i class="fas fa-download"></i>
                                                            Baixar
                                                        </a>

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @else

                                <div class="text-muted py-2">

                                    <i class="fas fa-info-circle"></i>
                                    Nenhum arquivo anexado a esta solicitação.

                                </div>

                            @endif

                        </div>

                    </div>

                </div>

            </div>


            {{-- PARADAS DO REMANEJAMENTO --}}
            @if(in_array(
                    (int) $solicitacao->tipo_servico_id,
                    [2, 3],
                    true
                ) && isset($solicitacao->paradas) && $solicitacao->paradas->count())

                <div class="row mt-3">

                    <div class="col-md-12">

                        <div class="card card-warning card-outline mb-0">

                            <div class="card-header py-2">

                                <h3 class="card-title">

                                    <i class="fas fa-map-marker-alt"></i>

                                    Paradas

                                </h3>

                            </div>

                            <div class="card-body py-2">

                                <ol class="mb-0">

                                    @foreach($solicitacao->paradas as $parada)

                                        <li class="mb-1">

                                            @if($parada->idunidade && $parada->unidade)

                                                {{ $parada->unidade->unidade }}

                                            @elseif($parada->local)

                                                {{ $parada->local }}

                                            @else

                                                -

                                            @endif

                                        </li>

                                    @endforeach

                                </ol>

                            </div>

                        </div>

                    </div>

                </div>

            @endif


            <input
                type="hidden"
                name="solicitacao_id"
                value="{{ $solicitacao->id }}"
            >

        </div>

    </div>


    @if($modoRetorno ?? false)
        <div class="alert alert-warning">
            <i class="fas fa-info-circle"></i>
            <strong>Retorno pendente.</strong>
            A ida desta solicitação já está agendada. Esta tela está preparando
            somente o trecho de retorno.
        </div>
    @endif


    {{-- ===================================================== --}}
    {{-- TIPO DE TRANSPORTE --}}
    {{-- ===================================================== --}}

    <div class="alert {{ $isMotoboy ? 'alert-warning' : 'alert-info' }}">

        @if($isMotoboy)

            <i class="fas fa-motorcycle"></i>

            <strong>Transporte por Motoboy</strong>

            <br>

            <small>
                Selecione outras solicitações de Motoboy que possam
                utilizar o mesmo motoboy.
            </small>

        @else

            <i class="fas fa-car"></i>

            <strong>Transporte de Passageiros</strong>

            <br>

            <small>
                Selecione outras solicitações compatíveis para
                utilizar o mesmo veículo e motorista.
            </small>

        @endif

    </div>


    @if(!($modoRetorno ?? false))

    {{-- ===================================================== --}}
    {{-- SOLICITAÇÕES IDA --}}
    {{-- ===================================================== --}}

    <div class="card card-success">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-arrow-right"></i>

                Solicitações para IDA

            </h3>

        </div>


        <div class="card-body">

            <div class="alert alert-info">

                @if($isMotoboy)

                    <i class="fas fa-motorcycle"></i>

                    Selecione as solicitações de
                    <strong>Motoboy</strong> que utilizarão
                    o mesmo motoboy.

                @else

                    <i class="fas fa-users"></i>

                    Selecione os passageiros que utilizarão
                    o mesmo transporte.

                @endif

            </div>


            {{-- ================================================= --}}
            {{-- SOLICITAÇÃO PRINCIPAL --}}
            {{-- ================================================= --}}

            <div class="form-check mb-3">

                <input
                    class="form-check-input"
                    type="checkbox"
                    name="solicitacoes_ida[]"
                    value="{{ $solicitacao->id }}"
                    checked
                    id="ida_{{ $solicitacao->id }}"
                >

                <label
                    class="form-check-label"
                    for="ida_{{ $solicitacao->id }}"
                >

                    <strong>
                        Solicitação {{ $solicitacao->id }}
                    </strong>

                    <br>

                    <span class="text-primary">

                        <i class="fas fa-user"></i>

                        Solicitante:

                        {{ $solicitacao->usuarioSolicitante->nome ?? 'Não informado' }}

                    </span>

                    @if(!$isMotoboy)

                        <br>

                        <small class="text-muted">

                            Passageiros:
                            {{ $solicitacao->quantidade_passageiros }}

                            |

                            Horário:
                            {{ substr($solicitacao->hora_saida, 0, 5) }}

                        </small>

                    @else

                        <br>

                        <small class="text-muted">

                            Motoboy

                            |

                            Horário:
                            {{ substr($solicitacao->hora_saida, 0, 5) }}

                        </small>

                    @endif

                    <br>

                    <small class="text-muted">

                        {{ $solicitacao->origem }}

                        <i class="fas fa-arrow-right mx-1"></i>

                        {{ $solicitacao->destino }}

                    </small>

                </label>

            </div>


            {{-- ================================================= --}}
            {{-- OUTRAS SOLICITAÇÕES --}}
            {{-- ================================================= --}}

            @if($solicitacoesIda->count())

                <hr>

                <h5>

                    <i class="fas fa-layer-group"></i>

                    Outras solicitações disponíveis

                </h5>


                @foreach($solicitacoesIda as $item)

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="solicitacoes_ida[]"
                            value="{{ $item->id }}"
                            id="ida_{{ $item->id }}"
                        >

                        <label
                            class="form-check-label"
                            for="ida_{{ $item->id }}"
                        >

                            <strong>
                                Solicitação {{ $item->id }}
                            </strong>

                            <br>

                            <span class="text-primary">

                                <i class="fas fa-user"></i>

                                Solicitante:

                                {{ $item->usuarioSolicitante->nome ?? 'Não informado' }}

                            </span>


                            @if(!$isMotoboy)

                                <br>

                                <small class="text-muted">

                                    Passageiros:
                                    {{ $item->quantidade_passageiros }}

                                    |

                                    Horário:
                                    {{ substr($item->hora_saida, 0, 5) }}

                                </small>

                            @else

                                <br>

                                <small class="text-muted">

                                    Motoboy

                                    |

                                    Horário:
                                    {{ substr($item->hora_saida, 0, 5) }}

                                </small>

                            @endif


                            <br>

                            <small class="text-muted">

                                {{ $item->origem }}

                                <i class="fas fa-arrow-right mx-1"></i>

                                {{ $item->destino }}

                            </small>

                            <div class="mt-2 p-2 border rounded bg-light">
                                <div class="row">

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-comment-alt"></i>
                                            Motivo:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->motivo ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-sticky-note"></i>
                                            Observação:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->observacao ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-file-alt"></i>
                                            Documento:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->descricao_documento ?? '-' }}
                                        </div>
                                    </div>

                                    @if(!$isMotoboy)
                                        <div class="col-md-12 mt-2">
                                            <strong>
                                                <i class="fas fa-users"></i>
                                                Nomes dos passageiros:
                                            </strong>
                                            <div class="text-muted">
                                                {!! nl2br(e($item->passageiro ?? '-')) !!}
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>

                        </label>

                    </div>

                @endforeach

            @else

                <div class="alert alert-secondary">

                    <i class="fas fa-info-circle"></i>

                    Nenhuma solicitação compatível encontrada para ida.

                </div>

            @endif

        </div>

    </div>


    @endif


    {{-- ===================================================== --}}
    {{-- RETORNO --}}
    {{-- ===================================================== --}}

    @if($solicitacao->necessita_retorno)

        <div class="card card-warning">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-arrow-left"></i>

                    Solicitações para RETORNO

                </h3>

            </div>


            <div class="card-body">

                <div class="alert alert-info">

                    Serão exibidas somente solicitações compatíveis
                    que possuem retorno.

                </div>


                {{-- PRINCIPAL --}}

                <div class="form-check mb-3">

                    <input
                        class="form-check-input"
                        type="checkbox"
                        name="solicitacoes_retorno[]"
                        value="{{ $solicitacao->id }}"
                        checked
                        id="retorno_{{ $solicitacao->id }}"
                    >

                    <label
                        class="form-check-label"
                        for="retorno_{{ $solicitacao->id }}"
                    >

                        <strong>
                            Solicitação {{ $solicitacao->id }}
                        </strong>

                        <br>

                        <span class="text-primary">

                            <i class="fas fa-user"></i>

                            Solicitante:

                            {{ $solicitacao->usuarioSolicitante->nome ?? 'Não informado' }}

                        </span>

                        <br>

                        <small class="text-muted">

                            Retorno:

                            {{ \Carbon\Carbon::parse($solicitacao->hora_retorno)->format('H:i') }}

                        </small>

                        <div class="mt-2 p-2 border rounded bg-light">
                            <div class="row">

                                <div class="col-md-4">
                                    <strong>
                                        <i class="fas fa-comment-alt"></i>
                                        Motivo:
                                    </strong>
                                    <div class="text-muted">
                                        {{ $solicitacao->motivo ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <strong>
                                        <i class="fas fa-sticky-note"></i>
                                        Observação:
                                    </strong>
                                    <div class="text-muted">
                                        {{ $solicitacao->observacao ?? '-' }}
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <strong>
                                        <i class="fas fa-file-alt"></i>
                                        Documento:
                                    </strong>
                                    <div class="text-muted">
                                        {{ $solicitacao->descricao_documento ?? '-' }}
                                    </div>
                                </div>

                                @if(!$isMotoboy)
                                    <div class="col-md-12 mt-2">
                                        <strong>
                                            <i class="fas fa-users"></i>
                                            Nomes dos passageiros:
                                        </strong>
                                        <div class="text-muted">
                                            {!! nl2br(e($solicitacao->passageiro ?? '-')) !!}
                                        </div>
                                    </div>
                                @endif

                            </div>
                        </div>

                    </label>

                </div>


                {{-- OUTRAS SOLICITAÇÕES DE RETORNO --}}

                @foreach($solicitacoesRetorno as $item)

                    <div class="form-check mb-3">

                        <input
                            class="form-check-input"
                            type="checkbox"
                            name="solicitacoes_retorno[]"
                            value="{{ $item->id }}"
                            id="retorno_{{ $item->id }}"
                        >

                        <label
                            class="form-check-label"
                            for="retorno_{{ $item->id }}"
                        >

                            <strong>
                                Solicitação {{ $item->id }}
                            </strong>

                            <br>

                            <span class="text-primary">

                                <i class="fas fa-user"></i>

                                Solicitante:

                                {{ $item->usuarioSolicitante->nome ?? 'Não informado' }}

                            </span>

                            <br>

                            <small class="text-muted">

                                @if(!$isMotoboy)

                                    Passageiros:
                                    {{ $item->quantidade_passageiros }}

                                    |

                                @endif

                                Retorno:

                                {{ \Carbon\Carbon::parse($item->hora_retorno)->format('H:i') }}

                            </small>

                            <br>

                            <small class="text-muted">

                                {{ $item->origem }}

                                <i class="fas fa-arrow-right mx-1"></i>

                                {{ $item->destino }}

                            </small>

                            <div class="mt-2 p-2 border rounded bg-light">
                                <div class="row">

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-comment-alt"></i>
                                            Motivo:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->motivo ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-sticky-note"></i>
                                            Observação:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->observacao ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="col-md-4">
                                        <strong>
                                            <i class="fas fa-file-alt"></i>
                                            Documento:
                                        </strong>
                                        <div class="text-muted">
                                            {{ $item->descricao_documento ?? '-' }}
                                        </div>
                                    </div>

                                    @if(!$isMotoboy)
                                        <div class="col-md-12 mt-2">
                                            <strong>
                                                <i class="fas fa-users"></i>
                                                Nomes dos passageiros:
                                            </strong>
                                            <div class="text-muted">
                                                {!! nl2br(e($item->passageiro ?? '-')) !!}
                                            </div>
                                        </div>
                                    @endif

                                </div>
                            </div>

                        </label>

                    </div>

                @endforeach

            </div>

        </div>

    @endif


    @if(!($modoRetorno ?? false))

    {{-- ===================================================== --}}
    {{-- TRANSPORTE IDA --}}
    {{-- ===================================================== --}}

    <div class="card {{ $isMotoboy ? 'card-warning' : 'card-primary' }}">

        <div class="card-header">

            <h3 class="card-title">

                @if($isMotoboy)

                    <i class="fas fa-motorcycle"></i>

                    Transporte da IDA - Motoboy

                @else

                    <i class="fas fa-car"></i>

                    Transporte da IDA

                @endif

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-4">

                    <label>Origem</label>

                    <input
                        type="text"
                        name="ida_origem"
                        class="form-control"
                        value="{{ $solicitacao->origem }}"
                        readonly
                    >

                </div>


                <div class="col-md-4 mt-3 mt-md-0">

                    <label>Destino</label>

                    <input
                        type="text"
                        name="ida_destino"
                        class="form-control"
                        value="{{ $solicitacao->destino }}"
                        readonly
                    >

                </div>


                <div class="col-md-2 mt-3 mt-md-0">

                    <label>Horário saída</label>

                    <input
                        type="time"
                        name="ida_hora_saida"
                        class="form-control"
                        value="{{ old('ida_hora_saida', \Carbon\Carbon::parse($solicitacao->hora_saida)->format('H:i')) }}"
                        required
                    >

                </div>

                <div class="col-md-2 mt-3 mt-md-0">

                    <label>Horário final</label>

                    <input
                        type="time"
                        name="ida_hora_fim"
                        class="form-control"
                        value="{{ old('ida_hora_fim', \Carbon\Carbon::parse($solicitacao->hora_saida)->addHour()->format('H:i')) }}"
                        required
                    >

                </div>

            </div>


            <div class="row mt-3">

                @if($isMotoboy)

                    <div class="col-md-6">

                        <label>

                            <i class="fas fa-motorcycle"></i>

                            Motoboy IDA

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            name="ida_motoboy_id"
                            class="form-control"
                            required
                        >

                            <option value="">
                                Selecione o motoboy
                            </option>

                            @foreach($motoboys as $motoboy)

                                <option value="{{ $motoboy->id }}">

                                    {{ $motoboy->nome }}

                                    @if($motoboy->telefone)
                                        - {{ $motoboy->telefone }}
                                    @endif

                                </option>

                            @endforeach

                        </select>

                    </div>

                @else

                    @php
                        $modoRecursoIda = old('modo_recurso_ida', 'vinculo');
                    @endphp

                    <div class="col-md-12">

                        <label>
                            <i class="fas fa-car-side"></i>
                            Tipo de recurso IDA
                        </label>

                        <div class="mb-3 recurso-opcoes">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    id="modo_recurso_ida_vinculo"
                                    name="modo_recurso_ida"
                                    value="vinculo"
                                    class="custom-control-input"
                                    {{ $modoRecursoIda === 'vinculo' ? 'checked' : '' }}
                                >
                                <label
                                    class="custom-control-label"
                                    for="modo_recurso_ida_vinculo"
                                >
                                    Vínculo padrão
                                </label>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    id="modo_recurso_ida_excepcional"
                                    name="modo_recurso_ida"
                                    value="excepcional"
                                    class="custom-control-input"
                                    {{ $modoRecursoIda === 'excepcional' ? 'checked' : '' }}
                                >
                                <label
                                    class="custom-control-label"
                                    for="modo_recurso_ida_excepcional"
                                >
                                    Substituição / uso excepcional
                                </label>
                            </div>
                        </div>

                        <div id="recurso_ida_vinculo"
                             style="{{ $modoRecursoIda === 'vinculo' ? '' : 'display:none;' }}">

                            <label>
                                Motorista / Veículo IDA
                                <span class="text-danger">*</span>
                            </label>

                            <select
                                name="ida_motorista_veiculo_id"
                                id="ida_motorista_veiculo_id"
                                class="form-control"
                            >
                                <option value="">Selecione o vínculo</option>

                                @foreach($vinculosMotoristaVeiculo as $vinculo)
                                    <option
                                        value="{{ $vinculo->id }}"
                                        data-inicio="{{ $vinculo->data_inicio?->format('Y-m-d') }}"
                                        data-fim="{{ $vinculo->data_fim?->format('Y-m-d') }}"
                                        data-veiculo="{{ $vinculo->veiculo_id }}"
                                        data-motorista="{{ $vinculo->motorista_id }}"
                                        {{ old('ida_motorista_veiculo_id') == $vinculo->id ? 'selected' : '' }}
                                    >
                                        {{ $vinculo->motorista->nome }}
                                        — {{ $vinculo->veiculo->descricao }}
                                        @if($vinculo->veiculo->placa)
                                            - {{ $vinculo->veiculo->placa }}
                                        @endif
                                        — {{ $vinculo->veiculo->capacidade }} lugares
                                    </option>
                                @endforeach

                            </select>

                            <small class="form-text text-muted">
                                Selecione o vínculo já configurado entre o motorista e o veículo.
                            </small>

                        </div>

                        <div id="recurso_ida_excepcional"
                             style="{{ $modoRecursoIda === 'excepcional' ? '' : 'display:none;' }}">

                            <div class="row">

                                <div class="col-md-6">
                                    <label>
                                        Motorista IDA
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="excecao_ida_motorista_id"
                                        id="excecao_ida_motorista_id"
                                        class="form-control"
                                    >
                                        <option value="">Selecione o motorista</option>

                                        @foreach($motoristas as $motorista)
                                            <option
                                                value="{{ $motorista->id }}"
                                                {{ old('excecao_ida_motorista_id') == $motorista->id ? 'selected' : '' }}
                                            >
                                                {{ $motorista->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mt-3 mt-md-0">
                                    <label>
                                        Veículo IDA
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="excecao_ida_veiculo_id"
                                        id="excecao_ida_veiculo_id"
                                        class="form-control"
                                    >
                                        <option value="">Selecione o veículo</option>

                                        @foreach($veiculos as $veiculo)
                                            <option
                                                value="{{ $veiculo->id }}"
                                                {{ old('excecao_ida_veiculo_id') == $veiculo->id ? 'selected' : '' }}
                                            >
                                                {{ $veiculo->descricao }}
                                                @if($veiculo->placa)
                                                    - {{ $veiculo->placa }}
                                                @endif
                                                — {{ $veiculo->capacidade }} lugares
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="fas fa-exclamation-triangle"></i>
                                O vínculo padrão não será alterado. O motorista e o veículo
                                selecionados serão utilizados somente nesta viagem.
                            </div>

                        </div>

                        <input type="hidden"
                               name="ida_veiculo_id"
                               id="ida_veiculo_id"
                               value="{{ old('ida_veiculo_id') }}">

                        <input type="hidden"
                               name="ida_motorista_id"
                               id="ida_motorista_id"
                               value="{{ old('ida_motorista_id') }}">

                    </div>

                    @endif

            </div>

        </div>

    </div>


    @endif


    {{-- ===================================================== --}}
    {{-- TRANSPORTE RETORNO --}}
    {{-- ===================================================== --}}

    @if($solicitacao->necessita_retorno)

        <div class="card card-warning">

            <div class="card-header">

                <h3 class="card-title">

                    @if($isMotoboy)

                        <i class="fas fa-motorcycle"></i>

                        Transporte do RETORNO - Motoboy

                    @else

                        <i class="fas fa-car-side"></i>

                        Transporte do RETORNO

                    @endif

                </h3>

            </div>


            <div class="card-body">

                <div class="row">

                    <div class="col-md-4">

                        <label>Origem retorno</label>

                        <input
                            type="text"
                            name="retorno_origem"
                            class="form-control"
                            {{ ($modoRetorno ?? false) ? 'required' : '' }}
                            value="{{ $solicitacao->destino }}"
                        >

                    </div>


                    <div class="col-md-4 mt-3 mt-md-0">

                        <label>Destino retorno</label>

                        <input
                            type="text"
                            name="retorno_destino"
                            class="form-control"
                            {{ ($modoRetorno ?? false) ? 'required' : '' }}
                            value="{{ $solicitacao->origem }}"
                        >

                    </div>


                    <div class="col-md-2 mt-3 mt-md-0">

                        <label>Horário retorno</label>

                        <input
                            type="time"
                            name="retorno_hora_saida"
                            class="form-control"
                            value="{{ old('retorno_hora_saida', $solicitacao->hora_retorno ? \Carbon\Carbon::parse($solicitacao->hora_retorno)->format('H:i') : '') }}"
                            {{ ($modoRetorno ?? false) ? 'required' : '' }}
                        >

                    </div>

                    <div class="col-md-2 mt-3 mt-md-0">

                        <label>Horário final</label>

                        <input
                            type="time"
                            name="retorno_hora_fim"
                            class="form-control"
                            value="{{ old('retorno_hora_fim', $solicitacao->hora_retorno ? \Carbon\Carbon::parse($solicitacao->hora_retorno)->addHour()->format('H:i') : '') }}"
                            {{ ($modoRetorno ?? false) ? 'required' : '' }}
                        >

                    </div>

                </div>


                <div class="row mt-3">

                    @if($isMotoboy)

                        <div class="col-md-6">

                            <label>

                                <i class="fas fa-motorcycle"></i>

                                Motoboy RETORNO

                            </label>

                            <select
                                name="retorno_motoboy_id"
                                class="form-control"
                                {{ ($modoRetorno ?? false) ? 'required' : '' }}
                            >

                                <option value="">
                                    Selecione o motoboy
                                </option>

                                @foreach($motoboys as $motoboy)

                                    <option value="{{ $motoboy->id }}">

                                        {{ $motoboy->nome }}

                                        @if($motoboy->telefone)
                                            - {{ $motoboy->telefone }}
                                        @endif

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    @else

                    @php
                        $modoRecursoRetorno = old('modo_recurso_retorno', 'vinculo');
                    @endphp

                    <div class="col-md-12">

                        <label>
                            <i class="fas fa-car-side"></i>
                            Tipo de recurso RETORNO
                        </label>

                        <div class="mb-3 recurso-opcoes">
                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    id="modo_recurso_retorno_vinculo"
                                    name="modo_recurso_retorno"
                                    value="vinculo"
                                    class="custom-control-input"
                                    {{ $modoRecursoRetorno === 'vinculo' ? 'checked' : '' }}
                                >
                                <label
                                    class="custom-control-label"
                                    for="modo_recurso_retorno_vinculo"
                                >
                                    Vínculo padrão
                                </label>
                            </div>

                            <div class="custom-control custom-radio custom-control-inline">
                                <input
                                    type="radio"
                                    id="modo_recurso_retorno_excepcional"
                                    name="modo_recurso_retorno"
                                    value="excepcional"
                                    class="custom-control-input"
                                    {{ $modoRecursoRetorno === 'excepcional' ? 'checked' : '' }}
                                >
                                <label
                                    class="custom-control-label"
                                    for="modo_recurso_retorno_excepcional"
                                >
                                    Substituição / uso excepcional
                                </label>
                            </div>
                        </div>

                        <div id="recurso_retorno_vinculo"
                             style="{{ $modoRecursoRetorno === 'vinculo' ? '' : 'display:none;' }}">

                            <label>
                                Motorista / Veículo RETORNO
                                @if($modoRetorno ?? false)
                                    <span class="text-danger">*</span>
                                @endif
                            </label>

                            <select
                                name="retorno_motorista_veiculo_id"
                                id="retorno_motorista_veiculo_id"
                                class="form-control"
                            >
                                <option value="">Selecione o vínculo</option>

                                @foreach($vinculosMotoristaVeiculo as $vinculo)
                                    <option
                                        value="{{ $vinculo->id }}"
                                        data-inicio="{{ $vinculo->data_inicio?->format('Y-m-d') }}"
                                        data-fim="{{ $vinculo->data_fim?->format('Y-m-d') }}"
                                        data-veiculo="{{ $vinculo->veiculo_id }}"
                                        data-motorista="{{ $vinculo->motorista_id }}"
                                        {{ old('retorno_motorista_veiculo_id') == $vinculo->id ? 'selected' : '' }}
                                    >
                                        {{ $vinculo->motorista->nome }}
                                        — {{ $vinculo->veiculo->descricao }}
                                        @if($vinculo->veiculo->placa)
                                            - {{ $vinculo->veiculo->placa }}
                                        @endif
                                        — {{ $vinculo->veiculo->capacidade }} lugares
                                    </option>
                                @endforeach

                            </select>

                            <small class="form-text text-muted">
                                Selecione o vínculo já configurado entre o motorista e o veículo.
                            </small>

                        </div>

                        <div id="recurso_retorno_excepcional"
                             style="{{ $modoRecursoRetorno === 'excepcional' ? '' : 'display:none;' }}">

                            <div class="row">

                                <div class="col-md-6">
                                    <label>
                                        Motorista RETORNO
                                        @if($modoRetorno ?? false)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    <select
                                        name="excecao_retorno_motorista_id"
                                        id="excecao_retorno_motorista_id"
                                        class="form-control"
                                    >
                                        <option value="">Selecione o motorista</option>

                                        @foreach($motoristas as $motorista)
                                            <option
                                                value="{{ $motorista->id }}"
                                                {{ old('excecao_retorno_motorista_id') == $motorista->id ? 'selected' : '' }}
                                            >
                                                {{ $motorista->nome }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-6 mt-3 mt-md-0">
                                    <label>
                                        Veículo RETORNO
                                        @if($modoRetorno ?? false)
                                            <span class="text-danger">*</span>
                                        @endif
                                    </label>

                                    <select
                                        name="excecao_retorno_veiculo_id"
                                        id="excecao_retorno_veiculo_id"
                                        class="form-control"
                                    >
                                        <option value="">Selecione o veículo</option>

                                        @foreach($veiculos as $veiculo)
                                            <option
                                                value="{{ $veiculo->id }}"
                                                {{ old('excecao_retorno_veiculo_id') == $veiculo->id ? 'selected' : '' }}
                                            >
                                                {{ $veiculo->descricao }}
                                                @if($veiculo->placa)
                                                    - {{ $veiculo->placa }}
                                                @endif
                                                — {{ $veiculo->capacidade }} lugares
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>

                            <div class="alert alert-warning mt-3 mb-0">
                                <i class="fas fa-exclamation-triangle"></i>
                                O vínculo padrão não será alterado. O motorista e o veículo
                                selecionados serão utilizados somente nesta viagem.
                            </div>

                        </div>

                        <input type="hidden"
                               name="retorno_veiculo_id"
                               id="retorno_veiculo_id"
                               value="{{ old('retorno_veiculo_id') }}">

                        <input type="hidden"
                               name="retorno_motorista_id"
                               id="retorno_motorista_id"
                               value="{{ old('retorno_motorista_id') }}">

                    </div>



                    @endif

                </div>

            </div>

        </div>

    @endif


    {{-- ===================================================== --}}
    {{-- OBSERVAÇÃO --}}
    {{-- ===================================================== --}}

    <div class="card card-secondary">

        <div class="card-body">

            <label>

                <i class="fas fa-comment-alt"></i>

                Observação

            </label>

            <textarea
                name="observacao"
                class="form-control"
                rows="3"
            >{{ old('observacao') }}</textarea>

        </div>

    </div>


    {{-- ===================================================== --}}
    {{-- AÇÕES --}}
    {{-- ===================================================== --}}

    <div class="d-flex justify-content-between flex-wrap mb-3">

        <a
            href="{{ url('/transportes/solicitacoes/aprovacoes') }}"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>


        <button
            type="submit"
            class="btn btn-success mt-2 mt-md-0"
        >

            <i class="fas fa-save"></i>

            {{ ($modoRetorno ?? false) ? 'Criar Viagem de Retorno' : 'Criar Viagem' }}

        </button>

    </div>

</form>

@stop


@section('css')
<style>
/* =========================================================
   CRIAR VIAGEM - REDESIGN VISUAL
   Somente CSS. Nenhum Blade/JS/campo/rota foi alterado.
   ========================================================= */

.content-wrapper {
    background: #f3f6fa;
}

.content-header {
    background: #ffffff;
    border-bottom: 1px solid #dbe4ee;
    padding: 18px 22px 16px;
    margin-bottom: 18px;
}

.content-header h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #102a56;
    font-size: 1.55rem;
    font-weight: 700;
    margin: 0;
}

.content-header h1 i {
    width: 42px;
    height: 42px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    color: #fff;
    background: #087df0;
}

.content-header small {
    display: block;
    margin-left: 52px;
    margin-top: 2px;
    color: #64748b !important;
    font-size: .88rem;
}

.content {
    padding-left: 18px;
    padding-right: 18px;
}

/* ALERTAS */
.alert {
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
}

.alert-info {
    background: #eaf7fb;
    border-color: #b8e3ee;
    color: #24556a;
}

.alert-warning {
    background: #fff8e8;
    border-color: #f0d28a;
    color: #725414;
}

/* CARDS */
.card {
    border: 1px solid #d8e1eb !important;
    border-radius: 10px !important;
    background: #fff;
    box-shadow: 0 4px 14px rgba(20, 45, 75, .07) !important;
    overflow: hidden;
    margin-bottom: 18px;
}

.card-header {
    min-height: 54px;
    padding: 10px 17px !important;
    display: flex;
    align-items: center;
    border-bottom: 1px solid #d7e1ec !important;
}

.card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    font-size: 1rem;
    font-weight: 700;
}

.card-primary > .card-header {
    background: #087df0;
    color: #fff;
}

.card-success > .card-header {
    background: #16a085;
    color: #fff;
}

.card-warning > .card-header {
    background: #0f9fb2;
    color: #fff;
}

.card-secondary > .card-header {
    background: #64748b;
    color: #fff;
}

.card-header .card-title i {
    width: 31px;
    height: 31px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.16);
}

.card-body {
    padding: 19px !important;
}

/* CAMPOS */
label {
    color: #172b4d;
    font-size: .82rem;
    font-weight: 700;
    margin-bottom: 6px;
}

.form-control,
.custom-select {
    min-height: 41px;
    border: 1px solid #c7d4e2;
    border-radius: 6px;
    color: #36506f;
    background: #fff;
}

.form-control[readonly],
textarea.form-control[readonly] {
    background: #f3f7fb;
    color: #45617f;
}

.form-control:focus,
.custom-select:focus {
    border-color: #1687ef;
    box-shadow: 0 0 0 2px rgba(8,125,240,.10);
}

textarea.form-control {
    min-height: 88px;
}

/* ANEXOS */
.card-outline {
    border: 1px solid #d6e0eb !important;
    box-shadow: none !important;
}

.card-outline .card-header {
    background: #f1f6fb;
    color: #1f466d;
    min-height: 44px;
}

.table-responsive {
    border-radius: 6px;
}

.table {
    border-color: #dbe4ed;
}

.table thead th {
    background: #edf3f8;
    color: #253e5c;
    font-size: .77rem;
    font-weight: 700;
    border-color: #d5e0ea;
    white-space: nowrap;
}

.table td {
    color: #405a76;
    font-size: .81rem;
    border-color: #e0e7ef;
}

/* SOLICITAÇÕES */
.form-check {
    padding: 14px 15px 14px 42px;
    margin-bottom: 10px;
    border: 1px solid #d8e2ec;
    border-radius: 8px;
    background: #fff;
    transition: .15s ease;
}

.form-check:hover {
    background: #f5faff;
    border-color: #8bc2f2;
}

.form-check:has(.form-check-input:checked) {
    background: #eaf5ff;
    border-color: #2389df;
    box-shadow: inset 4px 0 0 #087df0;
}

.form-check-input {
    margin-left: -27px;
    margin-top: 4px;
    transform: scale(1.08);
}

.form-check-label {
    width: 100%;
    cursor: pointer;
    color: #405a76;
}

.form-check-label strong {
    color: #173b66;
}

.form-check .bg-light {
    background: #f5f8fb !important;
    border-color: #dce5ee !important;
}

/* RECURSOS */
.recurso-opcoes {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
    padding: 10px;
    border: 1px solid #d5e0eb;
    border-radius: 8px;
    background: #f3f7fb;
}

.recurso-opcoes .custom-control {
    margin: 0;
    padding: 9px 15px 9px 31px;
    border: 1px solid #d2dce7;
    border-radius: 6px;
    background: #fff;
}

.recurso-opcoes .custom-control-label {
    color: #274565;
    font-weight: 600;
    cursor: pointer;
}

#recurso_ida_vinculo,
#recurso_ida_excepcional,
#recurso_retorno_vinculo,
#recurso_retorno_excepcional {
    padding: 16px;
    border: 1px solid #d5e0eb;
    border-radius: 8px;
    background: #f9fbfd;
}

#recurso_ida_vinculo select,
#recurso_ida_excepcional select,
#recurso_retorno_vinculo select,
#recurso_retorno_excepcional select {
    min-height: 43px;
}

/* CORES DE SEPARAÇÃO */
.card.card-primary { border-top: 3px solid #087df0 !important; }
.card.card-success { border-top: 3px solid #16a085 !important; }
.card.card-warning { border-top: 3px solid #0f9fb2 !important; }

/* BOTÕES */
.btn {
    border-radius: 6px;
    font-weight: 600;
    min-height: 39px;
}

.btn:hover {
    box-shadow: 0 3px 9px rgba(15,23,42,.14);
}

/* BARRA FINAL */
form > .d-flex.justify-content-between.flex-wrap.mb-3 {
    position: sticky;
    bottom: 8px;
    z-index: 20;
    padding: 12px 14px !important;
    background: rgba(255,255,255,.98);
    border: 1px solid #d5dfe9;
    border-radius: 9px;
    box-shadow: 0 5px 18px rgba(15,23,42,.13);
}

/* MOBILE */
@media (max-width: 768px) {
    .content {
        padding-left: 10px;
        padding-right: 10px;
    }

    .content-header {
        padding: 14px 12px;
    }

    .content-header h1 {
        font-size: 1.3rem;
    }

    .content-header small {
        margin-left: 0;
    }

    .card-body {
        padding: 14px !important;
    }

    .recurso-opcoes {
        display: block;
    }

    .recurso-opcoes .custom-control {
        display: block;
        margin-bottom: 7px;
    }

    form > .d-flex.justify-content-between.flex-wrap.mb-3 {
        position: static;
        display: block !important;
    }

    form > .d-flex.justify-content-between.flex-wrap.mb-3 .btn {
        width: 100%;
        margin-top: 7px !important;
    }
}


/* =========================================================
   PADRÃO NOVO SIS20 — CRIAR VIAGEM
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

/* Cabeçalho */
.content-header h1 {
    font-size: 24px !important;
}

.content-header h1 i {
    font-size: 18px !important;
}

.content-header small {
    font-size: 12px !important;
}

/* Cards */
.card-header .card-title {
    font-size: 15px !important;
}

.card-header .card-title i {
    font-size: 13px !important;
}

/* Labels e controles */
label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12px !important;
}

.form-check-label,
.custom-control-label {
    font-size: 12px !important;
}

/* Textos secundários */
small,
.form-text,
.text-muted {
    font-size: 11px !important;
}

/* Alertas */
.alert {
    font-size: 12px !important;
}

.alert small {
    font-size: 11px !important;
}

/* Tabelas */
.table {
    font-size: 12.5px !important;
}

.table thead th {
    font-size: 11.5px !important;
}

.table tbody td {
    font-size: 12.5px !important;
}

.table .badge {
    font-size: 11px !important;
}

/* Botões */
.btn {
    font-size: 12px !important;
}

.btn i {
    font-size: 12px;
}

/* Opções de recurso */
.recurso-opcoes .custom-control-label {
    font-size: 12px !important;
}

/* Barra de ações */
form > .d-flex.justify-content-between.flex-wrap.mb-3 .btn {
    font-size: 12px !important;
}

/* Responsivo */
@media (max-width: 768px) {
    .content-header h1 {
        font-size: 20px !important;
    }

    .content-header small {
        font-size: 12px !important;
    }

    .card-header .card-title {
        font-size: 15px !important;
    }

    .table {
        font-size: 12.5px !important;
    }

    .table thead th {
        font-size: 11.5px !important;
    }

    .table tbody td {
        font-size: 12.5px !important;
    }

    .btn {
        font-size: 12px !important;
    }
}
</style>
@stop


@section('js')

<script>

$(function () {

    function sincronizarVinculo(selectId, veiculoId, motoristaId) {
        const option = $('#' + selectId).find('option:selected');
        $('#' + veiculoId).val(option.data('veiculo') || '');
        $('#' + motoristaId).val(option.data('motorista') || '');
    }

    function filtrarVinculosPorData(selectId) {
        const dataViagem = $('input[name="data_viagem"]').val();
        const select = $('#' + selectId);
        if (!select.length) return;
        select.find('option').each(function () {
            const option = $(this);
            if (!option.val()) return;
            const inicio = option.data('inicio');
            const fim = option.data('fim');
            const valido = !!dataViagem && inicio <= dataViagem && (!fim || fim >= dataViagem);
            option.prop('hidden', !valido);
            if (!valido && option.is(':selected')) select.val('');
        });
    }

    function alternarRecurso(prefixo, modo) {
        const vinculo = $('#recurso_' + prefixo + '_vinculo');
        const excepcional = $('#recurso_' + prefixo + '_excepcional');

        const selectVinculo = $('#' + prefixo + '_motorista_veiculo_id');
        const motoristaExcecao = $('#excecao_' + prefixo + '_motorista_id');
        const veiculoExcecao = $('#excecao_' + prefixo + '_veiculo_id');

        if (modo === 'excepcional') {
            vinculo.hide();
            excepcional.show();

            selectVinculo.prop('required', false);
            motoristaExcecao.prop('required', prefixo === 'ida' || {{ ($modoRetorno ?? false) ? 'true' : 'false' }});
            veiculoExcecao.prop('required', prefixo === 'ida' || {{ ($modoRetorno ?? false) ? 'true' : 'false' }});

            if (prefixo === 'ida') {
                $('#ida_veiculo_id').val(veiculoExcecao.val() || '');
                $('#ida_motorista_id').val(motoristaExcecao.val() || '');
            } else {
                $('#retorno_veiculo_id').val(veiculoExcecao.val() || '');
                $('#retorno_motorista_id').val(motoristaExcecao.val() || '');
            }

        } else {
            excepcional.hide();
            vinculo.show();

            motoristaExcecao.prop('required', false);
            veiculoExcecao.prop('required', false);

            const obrigatorioVinculo =
                prefixo === 'ida'
                || {{ ($modoRetorno ?? false) ? 'true' : 'false' }};

            selectVinculo.prop('required', obrigatorioVinculo);

            sincronizarVinculo(
                prefixo + '_motorista_veiculo_id',
                prefixo + '_veiculo_id',
                prefixo + '_motorista_id'
            );
        }
    }

    $('#ida_motorista_veiculo_id').on('change', function () {
        if ($('input[name="modo_recurso_ida"]:checked').val() === 'vinculo') {
            sincronizarVinculo('ida_motorista_veiculo_id', 'ida_veiculo_id', 'ida_motorista_id');
        }
    });

    $('#retorno_motorista_veiculo_id').on('change', function () {
        if ($('input[name="modo_recurso_retorno"]:checked').val() === 'vinculo') {
            sincronizarVinculo('retorno_motorista_veiculo_id', 'retorno_veiculo_id', 'retorno_motorista_id');
        }
    });

    $('select[name="excecao_ida_motorista_id"], select[name="excecao_ida_veiculo_id"]').on('change', function () {
        if ($('input[name="modo_recurso_ida"]:checked').val() === 'excepcional') {
            $('#ida_veiculo_id').val($('#excecao_ida_veiculo_id').val() || '');
            $('#ida_motorista_id').val($('#excecao_ida_motorista_id').val() || '');
        }
    });

    $('select[name="excecao_retorno_motorista_id"], select[name="excecao_retorno_veiculo_id"]').on('change', function () {
        if ($('input[name="modo_recurso_retorno"]:checked').val() === 'excepcional') {
            $('#retorno_veiculo_id').val($('#excecao_retorno_veiculo_id').val() || '');
            $('#retorno_motorista_id').val($('#excecao_retorno_motorista_id').val() || '');
        }
    });

    $('input[name="modo_recurso_ida"]').on('change', function () {
        alternarRecurso('ida', $(this).val());
    });

    $('input[name="modo_recurso_retorno"]').on('change', function () {
        alternarRecurso('retorno', $(this).val());
    });

    $('input[name="data_viagem"]').on('change', function () {
        filtrarVinculosPorData('ida_motorista_veiculo_id');
        filtrarVinculosPorData('retorno_motorista_veiculo_id');
    });

    filtrarVinculosPorData('ida_motorista_veiculo_id');
    filtrarVinculosPorData('retorno_motorista_veiculo_id');

    alternarRecurso(
        'ida',
        $('input[name="modo_recurso_ida"]:checked').val() || 'vinculo'
    );

    alternarRecurso(
        'retorno',
        $('input[name="modo_recurso_retorno"]:checked').val() || 'vinculo'
    );

$(function () {

    $('form').on('submit', function (event) {

        let modoRetorno = {{ ($modoRetorno ?? false) ? 'true' : 'false' }};

        let ida = $(
            'input[name="solicitacoes_ida[]"]:checked'
        ).length;

        let retorno = $(
            'input[name="solicitacoes_retorno[]"]:checked'
        ).length;

        if (!modoRetorno && ida === 0) {

            event.preventDefault();

            alert(
                'Selecione pelo menos uma solicitação para a ida.'
            );

            return false;
        }

        if (modoRetorno && retorno === 0) {

            event.preventDefault();

            alert(
                'Selecione pelo menos uma solicitação para o retorno.'
            );

            return false;
        }

    });

});

});

</script>

@stop