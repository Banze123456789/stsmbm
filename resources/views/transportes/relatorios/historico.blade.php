@extends('adminlte::page')

@section('title', 'Histórico das Solicitações')


@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-0">

                <i class="fas fa-history text-primary"></i>

                Histórico das Solicitações

            </h1>

            <small class="text-muted">

                Consulte toda a evolução das solicitações de transporte.

            </small>

        </div>

        <div class="mt-3 mt-md-0">

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="window.print()"
            >
                <i class="fas fa-print"></i>
                Imprimir
            </button>

        </div>

    </div>

@stop



@section('content')


    {{-- ========================================================= --}}
    {{-- FILTROS                                                   --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-filter"></i>

                Filtros

            </h3>

        </div>


        <form
            method="GET"
            action="{{ route('transportes.relatorios.historico') }}"
        >

            <div class="card-body">

                <div class="row">

                    {{-- NÚMERO --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="numero">

                                <i class="fas fa-hashtag"></i>

                                Nº Solicitação

                            </label>

                            <input
                                type="number"
                                name="numero"
                                id="numero"
                                class="form-control"
                                value="{{ $numero }}"
                                placeholder="Ex.: 1025"
                                min="1"
                            >

                        </div>

                    </div>


                    {{-- DATA INICIAL --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="data_inicial">

                                <i class="far fa-calendar-alt"></i>

                                Data inicial

                            </label>

                            <input
                                type="date"
                                name="data_inicial"
                                id="data_inicial"
                                class="form-control"
                                value="{{ $dataInicial }}"
                            >

                        </div>

                    </div>


                    {{-- DATA FINAL --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="data_final">

                                <i class="far fa-calendar-alt"></i>

                                Data final

                            </label>

                            <input
                                type="date"
                                name="data_final"
                                id="data_final"
                                class="form-control"
                                value="{{ $dataFinal }}"
                            >

                        </div>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="status">

                                <i class="fas fa-info-circle"></i>

                                Status

                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-control"
                            >

                                <option value="">

                                    Todos

                                </option>

                                @foreach($statusDisponiveis as $statusItem)

                                    <option
                                        value="{{ $statusItem }}"
                                        {{ $status === $statusItem ? 'selected' : '' }}
                                    >

                                        {{ $statusItem }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>


                    {{-- TIPO DE SERVIÇO --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="tipo_servico_id">

                                <i class="fas fa-tags"></i>

                                Tipo de serviço

                            </label>

                            <select
                                name="tipo_servico_id"
                                id="tipo_servico_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos

                                </option>

                                @foreach($tiposServicos as $tipo)

                                    <option
                                        value="{{ $tipo->id }}"
                                        {{ (string) $tipoServicoId === (string) $tipo->id ? 'selected' : '' }}
                                    >

                                        {{ $tipo->descricao }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>


                    {{-- SOLICITANTE --}}
                    <div class="col-12 col-md-2">

                        <div class="form-group">

                            <label for="solicitante_id">

                                <i class="fas fa-user"></i>

                                Solicitante

                            </label>

                            <select
                                name="solicitante_id"
                                id="solicitante_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos

                                </option>

                                @foreach($solicitantes as $solicitante)

                                    <option
                                        value="{{ $solicitante->id }}"
                                        {{ (string) $solicitanteId === (string) $solicitante->id ? 'selected' : '' }}
                                    >

                                        {{ $solicitante->nome }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                <div class="alert alert-periodo-info mb-0 mt-2" role="note">
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Atenção:</strong> período máximo permitido para consulta:
                    <strong>3 meses.</strong>
                </div>

                @if(!empty($erroPeriodo))
                    <div class="alert alert-periodo-erro mb-0 mt-2" role="alert">
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        {{ $erroPeriodo }}
                    </div>
                @endif

            </div>


            <div class="card-footer">

                <div class="d-flex flex-column flex-md-row">

                    <button
                        type="submit"
                        class="btn btn-primary mb-2 mb-md-0 mr-md-2"
                    >

                        <i class="fas fa-search"></i>

                        Consultar

                    </button>


                    <a
                        href="{{ route('transportes.relatorios.historico') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-eraser"></i>

                        Limpar filtros

                    </a>

                </div>

            </div>

        </form>

    </div>



    {{-- ========================================================= --}}
    {{-- LISTAGEM DAS SOLICITAÇÕES                                 --}}
    {{-- ========================================================= --}}

    <div class="card card-info card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-list"></i>

                Solicitações encontradas

            </h3>

            <div class="card-tools">

                <span class="badge badge-info">

                    {{ $solicitacoes->total() }}

                    registros

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @if($solicitacoes->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>

                            <tr>

                                <th>
                                    Nº
                                </th>

                                <th>
                                    Data
                                </th>

                                <th>
                                    Solicitante
                                </th>

                                <th>
                                    Tipo
                                </th>

                                <th>
                                    Origem
                                </th>

                                <th>
                                    Destino
                                </th>

                                <th>
                                    Paradas
                                </th>

                                <th class="text-center">
                                    Status
                                </th>

                                <th class="text-center">
                                    Ação
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($solicitacoes as $solicitacao)

                                <tr>

                                    <td>

                                        <strong>

                                            #{{ $solicitacao->id }}

                                        </strong>

                                    </td>


                                    <td>

                                        {{ $solicitacao->data_saida
                                            ? \Carbon\Carbon::parse($solicitacao->data_saida)->format('d/m/Y')
                                            : '-'
                                        }}

                                        @if($solicitacao->hora_saida)

                                            <br>

                                            <small class="text-muted">

                                                <i class="far fa-clock"></i>

                                                {{ $solicitacao->hora_saida }}

                                            </small>

                                        @endif

                                    </td>


                                    <td>

                                        <i class="fas fa-user text-primary mr-1"></i>

                                        {{ $solicitacao->nome_solicitante ?? '-' }}

                                    </td>


                                    <td>

                                        {{ $solicitacao->tipo_servico ?? '-' }}

                                    </td>


                                    <td>

                                        <small>

                                            {{ $solicitacao->unidade_origem ?? $solicitacao->origem ?? '-' }}

                                        </small>

                                    </td>


                                    <td>

                                        <small>

                                            {{ $solicitacao->unidade_destino ?? $solicitacao->destino ?? '-' }}

                                        </small>

                                    </td>

                                    @php
                                        $paradas = ($paradasPorSolicitacao ?? collect())
                                            ->get(
                                                $solicitacao->id,
                                                collect()
                                            );
                                    @endphp

                                    <td>
                                        @if($paradas->isNotEmpty())
                                            <small>
                                                <strong>
                                                    <i class="fas fa-map-marker-alt text-primary"></i>
                                                    Paradas
                                                </strong>
                                                <br>
                                                @foreach($paradas as $parada)
                                                    {{ $parada->ordem }}.
                                                    {{ $parada->unidade ?? $parada->local ?? '-' }}
                                                    @if(!$loop->last)<br>@endif
                                                @endforeach
                                            </small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>


                                    <td class="text-center">

                                        @php

                                            $statusAtual =
                                                strtoupper($solicitacao->status ?? '');

                                        @endphp


                                        @if($statusAtual === 'FINALIZADA')

                                            <span class="badge badge-success">

                                                <i class="fas fa-check-circle"></i>

                                                FINALIZADA

                                            </span>

                                        @elseif($statusAtual === 'CANCELADA' || $statusAtual === 'CANCELADO')

                                            <span class="badge badge-danger">

                                                <i class="fas fa-ban"></i>

                                                {{ $statusAtual }}

                                            </span>

                                        @elseif($statusAtual === 'REPROVADA' || $statusAtual === 'REPROVADO')

                                            <span class="badge badge-danger">

                                                <i class="fas fa-times-circle"></i>

                                                {{ $statusAtual }}

                                            </span>

                                        @elseif($statusAtual === 'APROVADA' || $statusAtual === 'APROVADO')

                                            <span class="badge badge-primary">

                                                <i class="fas fa-check"></i>

                                                {{ $statusAtual }}

                                            </span>

                                        @elseif($statusAtual === 'CONFIRMADA' || $statusAtual === 'CONFIRMADO')

                                            <span class="badge badge-info">

                                                <i class="fas fa-calendar-check"></i>

                                                {{ $statusAtual }}

                                            </span>

                                        @else

                                            <span class="badge badge-warning">

                                                <i class="fas fa-clock"></i>

                                                {{ $statusAtual ?: 'SOLICITADA' }}

                                            </span>

                                        @endif


                                        @if($solicitacao->excluido)

                                            <br>

                                            <span class="badge badge-dark mt-1">

                                                <i class="fas fa-trash-alt"></i>

                                                EXCLUÍDA

                                            </span>

                                        @endif

                                    </td>


                                    <td class="text-center">

                                        <a
                                            href="{{ route(
                                                'transportes.relatorios.historico',
                                                array_merge(
                                                    request()->query(),
                                                    [
                                                        'solicitacao_id' => $solicitacao->id
                                                    ]
                                                )
                                            ) }}"
                                            class="btn btn-sm btn-primary"
                                            title="Visualizar histórico"
                                        >

                                            <i class="fas fa-history"></i>

                                            <span class="d-none d-md-inline">

                                                Histórico

                                            </span>

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- PAGINAÇÃO --}}

                <div class="p-3">

                    {{ $solicitacoes->links('pagination::bootstrap-4') }}

                </div>

            @else

                <div class="text-center text-muted p-5">

                    <i class="fas fa-search fa-2x mb-3"></i>

                    <h5>

                        Nenhuma solicitação encontrada

                    </h5>

                    <p class="mb-0">

                        Não existem solicitações para os filtros informados.

                    </p>

                </div>

            @endif

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- HISTÓRICO DA SOLICITAÇÃO SELECIONADA                      --}}
    {{-- ========================================================= --}}

    @if($solicitacaoSelecionada)

        <div
            id="detalhesHistorico"
            class="mt-4"
        >


            {{-- ================================================= --}}
            {{-- CABEÇALHO                                        --}}
            {{-- ================================================= --}}

            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-file-alt"></i>

                        Solicitação #{{ $solicitacaoSelecionada->id }}

                    </h3>


                    <div class="card-tools">

                        <a
                            href="{{ route(
                                'transportes.relatorios.historico',
                                request()->except('solicitacao_id')
                            ) }}"
                            class="btn btn-sm btn-secondary"
                        >

                            <i class="fas fa-times"></i>

                            Fechar histórico

                        </a>

                    </div>

                </div>


                <div class="card-body">

                    <div class="row">

                        {{-- SOLICITANTE --}}
                        <div class="col-12 col-md-4">

                            <div class="info-box bg-light">

                                <span class="info-box-icon">

                                    <i class="fas fa-user text-primary"></i>

                                </span>

                                <div class="info-box-content">

                                    <span class="info-box-text">
                                        Solicitante
                                    </span>

                                    <span class="info-box-number">

                                        {{ $solicitacaoSelecionada->nome_solicitante ?? '-' }}

                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- TIPO --}}
                        <div class="col-12 col-md-4">

                            <div class="info-box bg-light">

                                <span class="info-box-icon">

                                    <i class="fas fa-tags text-info"></i>

                                </span>

                                <div class="info-box-content">

                                    <span class="info-box-text">
                                        Tipo de serviço
                                    </span>

                                    <span class="info-box-number">

                                        {{ $solicitacaoSelecionada->tipo_servico ?? '-' }}

                                    </span>

                                </div>

                            </div>

                        </div>


                        {{-- STATUS --}}
                        <div class="col-12 col-md-4">

                            <div class="info-box bg-light">

                                <span class="info-box-icon">

                                    <i class="fas fa-info-circle text-success"></i>

                                </span>

                                <div class="info-box-content">

                                    <span class="info-box-text">
                                        Status atual
                                    </span>

                                    <span class="info-box-number">

                                        {{ $solicitacaoSelecionada->status ?? '-' }}

                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>


                    {{-- DADOS DA SOLICITAÇÃO --}}

                    <div class="row">

                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Passageiro:
                                </strong>

                                {{ $solicitacaoSelecionada->passageiro ?? '-' }}

                            </div>

                        </div>


                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Quantidade de passageiros:
                                </strong>

                                {{ $solicitacaoSelecionada->quantidade_passageiros ?? '-' }}

                            </div>

                        </div>


                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Origem:
                                </strong>

                                {{ $solicitacaoSelecionada->unidade_origem ?? $solicitacaoSelecionada->origem ?? '-' }}

                            </div>

                        </div>


                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Destino:
                                </strong>

                                {{ $solicitacaoSelecionada->unidade_destino ?? $solicitacaoSelecionada->destino ?? '-' }}

                            </div>

                        </div>


                        @if(($paradasHistorico ?? collect())->isNotEmpty())

                            <div class="col-12">

                                <div class="detail-item">

                                    <strong>
                                        <i class="fas fa-map-marker-alt text-primary"></i>
                                        Paradas:
                                    </strong>

                                    <div class="mt-2">
                                        @foreach(($paradasHistorico ?? collect()) as $parada)
                                            <div>
                                                <span class="badge badge-light mr-1">{{ $parada->ordem }}</span>
                                                {{ $parada->unidade ?? $parada->local ?? '-' }}
                                            </div>
                                        @endforeach
                                    </div>

                                </div>

                            </div>

                        @endif


                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Saída:
                                </strong>

                                {{ $solicitacaoSelecionada->data_saida
                                    ? \Carbon\Carbon::parse($solicitacaoSelecionada->data_saida)->format('d/m/Y')
                                    : '-'
                                }}

                                às

                                {{ $solicitacaoSelecionada->hora_saida ?? '-' }}

                            </div>

                        </div>


                        <div class="col-12 col-md-6">

                            <div class="detail-item">

                                <strong>
                                    Retorno:
                                </strong>

                                @if($solicitacaoSelecionada->necessita_retorno)

                                    {{ $solicitacaoSelecionada->data_retorno
                                        ? \Carbon\Carbon::parse($solicitacaoSelecionada->data_retorno)->format('d/m/Y')
                                        : '-'
                                    }}

                                    às

                                    {{ $solicitacaoSelecionada->hora_retorno ?? '-' }}

                                @else

                                    Não necessita retorno

                                @endif

                            </div>

                        </div>


                        @if($solicitacaoSelecionada->motivo)

                            <div class="col-12">

                                <div class="detail-item">

                                    <strong>
                                        Motivo:
                                    </strong>

                                    {{ $solicitacaoSelecionada->motivo }}

                                </div>

                            </div>

                        @endif


                        @if($solicitacaoSelecionada->observacao)

                            <div class="col-12">

                                <div class="detail-item">

                                    <strong>
                                        Observação:
                                    </strong>

                                    {{ $solicitacaoSelecionada->observacao }}

                                </div>

                            </div>

                        @endif

                    </div>

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- LINHA DO TEMPO                                    --}}
            {{-- ================================================= --}}

            <div class="card card-info card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-stream"></i>

                        Linha do Tempo

                    </h3>

                </div>


                <div class="card-body">

                    <div class="timeline">


                        {{-- CRIAÇÃO --}}

                        @if($solicitacaoSelecionada->created_at)

                            <div>

                                <i class="fas fa-plus bg-primary"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->created_at)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação criada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        Solicitação registrada no sistema.

                                        @if($solicitacaoSelecionada->nome_solicitante)

                                            <br>

                                            <strong>

                                                Solicitante:

                                            </strong>

                                            {{ $solicitacaoSelecionada->nome_solicitante }}

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- APROVAÇÃO --}}

                        @if($solicitacaoSelecionada->data_aprovacao)

                            <div>

                                <i class="fas fa-check bg-success"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_aprovacao)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação aprovada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        @if($solicitacaoSelecionada->nome_usuario_aprovou)

                                            <strong>
                                                Aprovada por:
                                            </strong>

                                            {{ $solicitacaoSelecionada->nome_usuario_aprovou }}

                                        @else

                                            Solicitação aprovada.

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- REPROVAÇÃO --}}

                        @if($solicitacaoSelecionada->data_reprovacao)

                            <div>

                                <i class="fas fa-times bg-danger"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_reprovacao)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação reprovada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        @if($solicitacaoSelecionada->nome_usuario_reprovou)

                                            <strong>
                                                Reprovada por:
                                            </strong>

                                            {{ $solicitacaoSelecionada->nome_usuario_reprovou }}

                                            <br>

                                        @endif


                                        @if($solicitacaoSelecionada->justificativa_reprovacao)

                                            <strong>
                                                Justificativa:
                                            </strong>

                                            <div class="mt-1">

                                                {{ $solicitacaoSelecionada->justificativa_reprovacao }}

                                            </div>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- CONFIRMAÇÃO --}}

                        @if($solicitacaoSelecionada->data_confirmacao)

                            <div>

                                <i class="fas fa-calendar-check bg-info"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_confirmacao)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação confirmada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        O transporte foi confirmado.

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- CANCELAMENTO --}}

                        @if($solicitacaoSelecionada->data_cancelamento)

                            <div>

                                <i class="fas fa-ban bg-danger"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_cancelamento)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação cancelada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        @if($solicitacaoSelecionada->nome_usuario_cancelou)

                                            <strong>
                                                Cancelada por:
                                            </strong>

                                            {{ $solicitacaoSelecionada->nome_usuario_cancelou }}

                                            <br>

                                        @endif


                                        @if($solicitacaoSelecionada->justificativa_cancelamento)

                                            <strong>
                                                Motivo:
                                            </strong>

                                            <div class="mt-1">

                                                {{ $solicitacaoSelecionada->justificativa_cancelamento }}

                                            </div>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- FINALIZAÇÃO --}}

                        @if($solicitacaoSelecionada->data_finalizacao)

                            <div>

                                <i class="fas fa-flag-checkered bg-success"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        <i class="far fa-clock"></i>

                                        {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_finalizacao)->format('d/m/Y H:i') }}

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicização finalizada

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        Atendimento/viagem finalizado.

                                    </div>

                                </div>

                            </div>

                        @endif



                        {{-- EXCLUSÃO --}}

                        @if($solicitacaoSelecionada->excluido)

                            <div>

                                <i class="fas fa-trash bg-dark"></i>

                                <div class="timeline-item">

                                    <span class="time">

                                        @if($solicitacaoSelecionada->data_exclusao)

                                            <i class="far fa-clock"></i>

                                            {{ \Carbon\Carbon::parse($solicitacaoSelecionada->data_exclusao)->format('d/m/Y H:i') }}

                                        @endif

                                    </span>

                                    <h3 class="timeline-header">

                                        <strong>

                                            Solicitação excluída

                                        </strong>

                                    </h3>

                                    <div class="timeline-body">

                                        A solicitação foi marcada como excluída.

                                    </div>

                                </div>

                            </div>

                        @endif



                        <div>

                            <i class="fas fa-clock bg-gray"></i>

                        </div>

                    </div>

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- AGENDAMENTOS                                      --}}
            {{-- ================================================= --}}

            <div class="card card-success card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-calendar-check"></i>

                        Agendamentos

                    </h3>

                    <div class="card-tools">

                        <span class="badge badge-success">

                            {{ $agendamentosHistorico->count() }}

                        </span>

                    </div>

                </div>


                <div class="card-body p-0">

                    @if($agendamentosHistorico->count() > 0)

                        <div class="table-responsive">

                            <table class="table table-hover table-striped mb-0">

                                <thead>

                                    <tr>

                                        <th>
                                            Início
                                        </th>

                                        <th>
                                            Fim
                                        </th>

                                        <th>
                                            Motorista
                                        </th>

                                        <th>
                                            Veículo
                                        </th>

                                        <th>
                                            Placa
                                        </th>

                                        <th>
                                            Status
                                        </th>

                                        <th>
                                            Agendado por
                                        </th>

                                    </tr>

                                </thead>


                                <tbody>

                                    @foreach($agendamentosHistorico as $agendamento)

                                        <tr>

                                            <td>

                                                {{ $agendamento->inicio
                                                    ? \Carbon\Carbon::parse($agendamento->inicio)->format('d/m/Y H:i')
                                                    : '-'
                                                }}

                                            </td>


                                            <td>

                                                {{ $agendamento->fim
                                                    ? \Carbon\Carbon::parse($agendamento->fim)->format('d/m/Y H:i')
                                                    : '-'
                                                }}

                                            </td>


                                            <td>

                                                <i class="fas fa-user-tie text-success mr-1"></i>

                                                {{ $agendamento->motorista->nome ?? '-' }}

                                            </td>


                                            <td>

                                                <i class="fas fa-car text-primary mr-1"></i>

                                                {{ $agendamento->veiculo->descricao ?? '-' }}

                                            </td>


                                            <td>

                                                {{ $agendamento->veiculo->placa ?? '-' }}

                                            </td>


                                            <td>

                                                @if(!$agendamento->ativo)

                                                    <span class="badge badge-danger">

                                                        CANCELADO

                                                    </span>

                                                @elseif(strtoupper($agendamento->status ?? '') === 'CONCLUIDO')

                                                    <span class="badge badge-success">

                                                        CONCLUÍDO

                                                    </span>

                                                @else

                                                    <span class="badge badge-info">

                                                        {{ $agendamento->status ?? 'AGENDADO' }}

                                                    </span>

                                                @endif

                                            </td>


                                            <td>

                                                {{ $agendamento->usuarioAgendou->nome ?? '-' }}

                                            </td>

                                        </tr>

                                    @endforeach

                                </tbody>

                            </table>

                        </div>

                    @else

                        <div class="text-center text-muted p-4">

                            <i class="fas fa-calendar-times fa-2x mb-2"></i>

                            <p class="mb-0">

                                Nenhum agendamento encontrado para esta solicitação.

                            </p>

                        </div>

                    @endif

                </div>

            </div>



            {{-- ================================================= --}}
            {{-- VIAGENS                                           --}}
            {{-- ================================================= --}}

            <div class="card card-warning card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-route"></i>

                        Viagens

                    </h3>

                    <div class="card-tools">

                        <span class="badge badge-warning">

                            {{ $viagensHistorico->count() }}

                        </span>

                    </div>

                </div>


                <div class="card-body">

                    @if($viagensHistorico->count() > 0)

                        @foreach($viagensHistorico as $viagem)

                            <div class="viagem-box mb-4">

                                <div class="viagem-header">

                                    <div>

                                        <strong>

                                            <i class="fas fa-route"></i>

                                            Viagem #{{ $viagem->id }}

                                        </strong>

                                        <br>

                                        <small>

                                            {{ $viagem->data_viagem
                                                ? \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y')
                                                : '-'
                                            }}

                                        </small>

                                    </div>


                                    <div>

                                        @php

                                            $statusViagem =
                                                strtoupper($viagem->status ?? '');

                                        @endphp


                                        @if($statusViagem === 'CONCLUIDA' || $statusViagem === 'CONCLUÍDA')

                                            <span class="badge badge-success">

                                                <i class="fas fa-check-circle"></i>

                                                CONCLUÍDA

                                            </span>

                                        @elseif($statusViagem === 'CANCELADA' || $statusViagem === 'CANCELADO')

                                            <span class="badge badge-danger">

                                                <i class="fas fa-ban"></i>

                                                {{ $statusViagem }}

                                            </span>

                                        @else

                                            <span class="badge badge-warning">

                                                {{ $viagem->status ?? 'AGENDADA' }}

                                            </span>

                                        @endif

                                    </div>

                                </div>


                                @if($viagem->observacao)

                                    <div class="viagem-observacao">

                                        <strong>

                                            Observação:

                                        </strong>

                                        {{ $viagem->observacao }}

                                    </div>

                                @endif


                                {{-- TRECHOS --}}

                                @if($viagem->trechos->count() > 0)

                                    <div class="mt-3">

                                        <h5 class="mb-3">

                                            <i class="fas fa-map-signs text-warning"></i>

                                            Trechos

                                        </h5>


                                        @foreach($viagem->trechos as $trecho)

                                            @php

                                                $vinculo =
                                                    $viagem->vinculos_solicitacao
                                                        ->firstWhere(
                                                            'trecho_id',
                                                            $trecho->id
                                                        );

                                            @endphp


                                            <div class="trecho-box mb-3">

                                                <div class="row">

                                                    {{-- TIPO --}}
                                                    <div class="col-12 col-md-2">

                                                        <div class="trecho-tipo">

                                                            @if(strtoupper($trecho->tipo) === 'RETORNO')

                                                                <span class="badge badge-info">

                                                                    <i class="fas fa-undo"></i>

                                                                    RETORNO

                                                                </span>

                                                            @else

                                                                <span class="badge badge-primary">

                                                                    <i class="fas fa-arrow-right"></i>

                                                                    IDA

                                                                </span>

                                                            @endif

                                                        </div>

                                                    </div>


                                                    {{-- ROTA --}}
                                                    <div class="col-12 col-md-4">

                                                        <strong>

                                                            {{ $trecho->origem }}

                                                        </strong>

                                                        <i class="fas fa-arrow-right mx-1 text-muted"></i>

                                                        <strong>

                                                            {{ $trecho->destino }}

                                                        </strong>

                                                    </div>


                                                    {{-- HORÁRIO --}}
                                                    <div class="col-12 col-md-2">

                                                        <i class="far fa-clock text-muted"></i>

                                                        {{ $trecho->hora_saida ?? '-' }}

                                                        @if($trecho->hora_chegada)

                                                            <br>

                                                            <small class="text-muted">

                                                                Chegada:

                                                                {{ $trecho->hora_chegada }}

                                                            </small>

                                                        @endif

                                                    </div>


                                                    {{-- MOTORISTA --}}
                                                    <div class="col-12 col-md-2">

                                                        <i class="fas fa-user-tie text-success"></i>

                                                        <strong>

                                                            {{ $trecho->motorista->nome ?? '-' }}

                                                        </strong>

                                                    </div>


                                                    {{-- VEÍCULO --}}
                                                    <div class="col-12 col-md-2">

                                                        <i class="fas fa-car text-primary"></i>

                                                        <strong>

                                                            {{ $trecho->veiculo->descricao ?? '-' }}

                                                        </strong>


                                                        @if($trecho->veiculo && $trecho->veiculo->placa)

                                                            <br>

                                                            <small class="text-muted">

                                                                {{ $trecho->veiculo->placa }}

                                                            </small>

                                                        @endif

                                                    </div>

                                                </div>


                                                {{-- MOTOBOY --}}

                                                @if($trecho->motoboy)

                                                    <div class="mt-2">

                                                        <i class="fas fa-motorcycle text-secondary"></i>

                                                        <strong>

                                                            Motoboy:

                                                        </strong>

                                                        {{ $trecho->motoboy->nome }}

                                                    </div>

                                                @endif


                                                {{-- OBSERVAÇÃO DO TRECHO --}}

                                                @if($trecho->observacao)

                                                    <div class="alert alert-light border mt-2 mb-0">

                                                        <strong>

                                                            Observação:

                                                        </strong>

                                                        {{ $trecho->observacao }}

                                                    </div>

                                                @endif


                                                {{-- QUANTIDADE DA SOLICITAÇÃO NO TRECHO --}}

                                                @if($vinculo)

                                                    <div class="mt-2 text-muted">

                                                        <i class="fas fa-users"></i>

                                                        Passageiros desta solicitação no trecho:

                                                        <strong>

                                                            {{ $vinculo->quantidade_passageiros }}

                                                        </strong>

                                                    </div>

                                                @endif

                                            </div>

                                        @endforeach

                                    </div>

                                @else

                                    <div class="text-muted mt-3">

                                        <i class="fas fa-info-circle"></i>

                                        Nenhum trecho registrado para esta viagem.

                                    </div>

                                @endif

                            </div>

                        @endforeach

                    @else

                        <div class="text-center text-muted p-4">

                            <i class="fas fa-route fa-2x mb-2"></i>

                            <p class="mb-0">

                                Nenhuma viagem vinculada a esta solicitação.

                            </p>

                        </div>

                    @endif

                </div>

            </div>


        </div>

    @endif


@stop



@section('css')
<style>
    :root {
        --sis20-blue: #0d6efd;
        --sis20-blue-dark: #173b68;
        --sis20-dark: #172554;
        --sis20-text: #334155;
        --sis20-muted: #64748b;
        --sis20-border: #dbe4ee;
        --sis20-border-dark: #cbd7e3;
        --sis20-soft: #f8fafc;
        --sis20-head: #eef4f9;
        --sis20-green: #16a34a;
        --sis20-cyan: #0891b2;
        --sis20-warning: #d97706;
    }

    /* =========================================================
       CABEÇALHO
       ========================================================= */
    .content-header {
        padding: 12px 0 10px;
    }

    .content-header h1 {
        color: var(--sis20-dark);
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -.25px;
        margin: 0;
    }

    .content-header h1 i {
        color: var(--sis20-blue);
        font-size: 21px;
        margin-right: 5px;
    }

    .content-header .text-muted {
        display: block;
        color: var(--sis20-muted) !important;
        font-size: 12px;
        line-height: 1.4;
        margin-top: 3px;
    }

    .content-header .btn {
        margin-top: 1px;
    }

    /* =========================================================
       CONTEÚDO / CARDS
       ========================================================= */
    .content {
        color: var(--sis20-text);
        font-size: 12.5px;
    }

    .card {
        border: 1px solid var(--sis20-border);
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .055);
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }

    .card.card-primary.card-outline {
        border-top: 3px solid var(--sis20-blue);
    }

    .card.card-info.card-outline {
        border-top: 3px solid var(--sis20-cyan);
    }

    .card.card-success.card-outline {
        border-top: 3px solid var(--sis20-green);
    }

    .card.card-warning.card-outline {
        border-top: 3px solid var(--sis20-warning);
    }

    .card-header {
        min-height: 48px;
        padding: 10px 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #fff 0%, var(--sis20-soft) 100%);
        border-bottom: 1px solid var(--sis20-border);
    }

    .card-header .card-title {
        color: var(--sis20-dark);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
        margin: 0;
    }

    .card-header .card-title i {
        color: var(--sis20-blue);
        font-size: 13px;
        margin-right: 4px;
    }

    .card-body {
        padding: 12px 13px;
    }

    .card-body.p-0 {
        padding: 0;
    }

    .card-footer {
        padding: 10px 13px;
        background: var(--sis20-soft);
        border-top: 1px solid var(--sis20-border);
    }

    /* =========================================================
       FORMULÁRIOS
       ========================================================= */
    .form-group {
        margin-bottom: 8px;
    }

    label {
        display: block;
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 5px;
    }

    label i {
        color: var(--sis20-blue);
        font-size: 11px;
        margin-right: 3px;
    }

    .form-control,
    .custom-select,
    select.form-control {
        min-height: 38px;
        height: 38px;
        padding: 7px 10px;
        border: 1px solid var(--sis20-border-dark);
        border-radius: 6px;
        color: #1e293b;
        background: #fff;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: none;
    }

    .form-control:focus,
    .custom-select:focus,
    select.form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
    }

    /* =========================================================
       BOTÕES
       ========================================================= */
    .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        box-shadow: none;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .btn i {
        font-size: 13px;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    /* =========================================================
       BADGES / RESUMOS
       ========================================================= */
    .badge {
        font-size: 11px;
        font-weight: 700;
        line-height: 1.25;
        padding: 4px 7px;
        border-radius: 5px;
    }

    .alert-light {
        color: var(--sis20-text);
        background: #fff;
        border: 1px solid var(--sis20-border) !important;
        border-left: 3px solid var(--sis20-blue) !important;
        border-radius: 8px;
    }

    .alert-light strong {
        color: var(--sis20-blue-dark);
    }

    /* =========================================================
       TABELAS
       ========================================================= */
    .table-responsive {
        border-radius: 0 0 8px 8px;
    }

    .table {
        width: 100%;
        margin-bottom: 0;
        color: var(--sis20-text);
        font-size: 12.5px;
    }

    .table thead th {
        background: linear-gradient(180deg, #f3f7fb 0%, #eaf1f7 100%);
        color: #1e293b;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.3;
        padding: 8px 10px;
        vertical-align: middle;
        white-space: nowrap;
        border-top: 0;
        border-bottom: 1px solid var(--sis20-border);
    }

    .table tbody td {
        padding: 8px 10px;
        vertical-align: middle;
        border-color: #e5ebf2;
    }

    .table-hover tbody tr:hover {
        background: #f4f8fc;
        box-shadow: inset 3px 0 0 rgba(13, 110, 253, .50);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(248, 250, 252, .72);
    }

    .table tbody td strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    .table tfoot th {
        background: #f1f5f9;
        color: var(--sis20-dark);
        font-size: 11.5px;
        font-weight: 700;
        padding: 8px 10px;
        border-top: 2px solid var(--sis20-border);
    }

    /* =========================================================
       DETALHES
       ========================================================= */
    .detail-item {
        padding: 9px 0;
        border-bottom: 1px solid var(--sis20-border);
        line-height: 1.55;
        font-size: 12.5px;
    }

    .detail-item strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    .info-box {
        min-height: 72px;
        margin-bottom: 8px;
        border: 1px solid var(--sis20-border);
        border-radius: 8px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
        overflow: hidden;
    }

    .info-box-icon {
        width: 62px;
        font-size: 20px;
        background: rgba(13, 110, 253, .055);
    }

    .info-box-content {
        padding: 9px 10px;
    }

    .info-box-text {
        font-size: 11px;
        font-weight: 700;
        color: var(--sis20-muted);
        text-transform: uppercase;
        letter-spacing: .2px;
    }

    .info-box-number {
        font-size: 13px;
        font-weight: 700;
        color: var(--sis20-dark);
        line-height: 1.3;
    }

    /* =========================================================
       VIAGENS / TRECHOS
       ========================================================= */
    .viagem-box {
        border: 1px solid var(--sis20-border);
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .035);
    }

    .viagem-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 13px;
        background: linear-gradient(135deg, #f8fafc 0%, #fff 100%);
        border-bottom: 1px solid var(--sis20-border);
    }

    .viagem-observacao {
        padding: 9px 13px;
        background: #fffaf0;
        border-bottom: 1px solid var(--sis20-border);
        font-size: 12px;
    }

    .trecho-box {
        padding: 12px;
        border: 1px solid var(--sis20-border);
        border-radius: 8px;
        background: #fff;
        transition: box-shadow .15s ease, transform .15s ease;
    }

    .trecho-box:hover {
        box-shadow: 0 4px 12px rgba(15, 23, 42, .07);
        transform: translateY(-1px);
    }

    /* =========================================================
       TIMELINE
       ========================================================= */
    .timeline {
        margin: 0;
    }

    .timeline-item {
        box-shadow: 0 2px 7px rgba(15, 23, 42, .055);
        border: 1px solid var(--sis20-border);
        border-radius: 7px;
    }

    .timeline-header {
        font-size: 13px;
    }

    .timeline-body {
        font-size: 12px;
        line-height: 1.5;
    }

    /* =========================================================
       PAGINAÇÃO SIS20 — BARRA ÚNICA
       ========================================================= */
    .card-body > .p-3 {
        padding: 10px 13px !important;
        border-top: 1px solid var(--sis20-border);
        background: #fbfdff;
    }

    /* Estrutura real do paginator Tailwind do Laravel:
       nav
        ├── div.mobile
        └── div.desktop
            ├── div.texto
            └── div.paginacao
    */
    .card-body > .p-3 nav[role="navigation"] {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        min-height: 34px !important;
        height: auto !important;
        margin: 0 !important;
        padding: 0 !important;
        gap: 16px !important;
        color: var(--sis20-muted);
        font-size: 11px !important;
        line-height: 1.3 !important;
        overflow: visible !important;
    }

    /* Esconde somente o bloco mobile Previous/Next.
       O bloco desktop continua sendo usado. */
    .card-body > .p-3 nav[role="navigation"] > div:first-child {
        display: none !important;
    }

    /* Bloco desktop ocupa a barra inteira. */
    .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) {
        display: flex !important;
        align-items: center !important;
        justify-content: space-between !important;
        width: 100% !important;
        min-width: 0 !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 !important;
        gap: 16px !important;
        overflow: visible !important;
    }

    /* Texto de quantidade. */
    .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) > div:first-child {
        flex: 1 1 auto !important;
        width: auto !important;
        min-width: 0 !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-start !important;
    }

    .card-body > .p-3 nav[role="navigation"] p {
        margin: 0 !important;
        padding: 0 !important;
        color: var(--sis20-muted) !important;
        font-size: 11px !important;
        font-weight: 400 !important;
        line-height: 1.3 !important;
        white-space: nowrap !important;
    }

    .card-body > .p-3 nav[role="navigation"] p span {
        font-weight: 700 !important;
        color: var(--sis20-blue-dark) !important;
    }

    /* Bloco dos botões. */
    .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) > div:last-child {
        flex: 0 0 auto !important;
        width: auto !important;
        min-width: 0 !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        overflow: visible !important;
    }

    /* Container que o Laravel usa em volta dos links. */
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 {
        position: static !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: nowrap !important;
        width: auto !important;
        height: 32px !important;
        min-height: 32px !important;
        margin: 0 !important;
        padding: 0 !important;
        gap: 4px !important;
        border: 0 !important;
        border-radius: 0 !important;
        background: transparent !important;
        box-shadow: none !important;
        overflow: visible !important;
    }

    /* Botões individuais. */
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 a,
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span {
        position: relative !important;
        z-index: 1 !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        flex: 0 0 auto !important;
        min-width: 32px !important;
        width: auto !important;
        height: 32px !important;
        padding: 0 8px !important;
        margin: 0 !important;
        border: 1px solid var(--sis20-border) !important;
        border-radius: 6px !important;
        background: #fff !important;
        color: var(--sis20-blue-dark) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        text-decoration: none !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .035) !important;
        transition: all .15s ease;
    }

    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 a:hover {
        z-index: 3 !important;
        color: #fff !important;
        background: var(--sis20-blue) !important;
        border-color: var(--sis20-blue) !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(13, 110, 253, .16) !important;
    }

    /* Página atual: maior e imediatamente identificável. */
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span[aria-current="page"] {
        z-index: 5 !important;
        min-width: 36px !important;
        height: 36px !important;
        margin-top: -2px !important;
        margin-bottom: -2px !important;
        color: #fff !important;
        background: linear-gradient(135deg, #0d6efd 0%, #0758c9 100%) !important;
        border: 2px solid #fff !important;
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        box-shadow:
            0 0 0 2px rgba(13, 110, 253, .18),
            0 5px 12px rgba(13, 110, 253, .25) !important;
        transform: translateY(-1px);
    }

    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span[aria-current="page"]::after {
        content: "";
        position: absolute;
        left: 50%;
        bottom: -5px;
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: #0d6efd;
        transform: translateX(-50%);
        box-shadow: 0 0 0 2px #fff;
    }

    /* Desabilitado. */
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span[aria-disabled="true"] {
        color: #a0aec0 !important;
        background: #f5f7fa !important;
        border-color: #e6ebf1 !important;
        box-shadow: none !important;
        cursor: default !important;
        transform: none !important;
    }

    /* Reticências. */
    .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span:not([aria-current]):not([aria-disabled]) {
        min-width: 24px !important;
        padding-left: 4px !important;
        padding-right: 4px !important;
        border-color: transparent !important;
        background: transparent !important;
        box-shadow: none !important;
        color: var(--sis20-muted) !important;
    }

    /* Setas SVG. */
    .card-body > .p-3 nav[role="navigation"] svg {
        display: block !important;
        width: 13px !important;
        height: 13px !important;
        max-width: 13px !important;
        max-height: 13px !important;
        flex: 0 0 13px !important;
    }

    .card-body > .p-3 nav[role="navigation"] * {
        box-sizing: border-box;
    }

    /* =========================================================
       MOBILE
       ========================================================= */
    @media (max-width: 767.98px) {
        .content-header {
            padding-top: 7px;
        }

        .content-header h1 {
            font-size: 20px;
        }

        .content-header .text-muted {
            font-size: 11px;
        }

        .content-header .mt-3 {
            margin-top: 9px !important;
        }

        .content-header .btn {
            width: 100%;
            margin: 0 0 6px !important;
        }

        .card-header {
            min-height: 44px;
            padding: 8px 10px;
        }

        .card-header .card-title {
            font-size: 14px;
        }

        .card-body {
            padding: 10px;
        }

        .card-footer {
            padding: 9px 10px;
        }

        .card-footer .btn {
            width: 100%;
            margin: 0 0 6px !important;
        }

        .viagem-header {
            flex-direction: column;
            align-items: flex-start;
            gap: 8px;
        }

        .trecho-box {
            padding: 10px;
        }

        .trecho-box .row > div {
            margin-bottom: 9px;
        }

        .table {
            min-width: 820px;
            font-size: 12px;
        }

        .table thead th {
            font-size: 11px;
        }

        .table tbody td {
            padding: 7px 8px;
        }

        .card-body > .p-3 {
            padding: 9px 8px !important;
        }

        .card-body > .p-3 nav {
            gap: 6px;
        }

        .card-body > .p-3 nav p,
        .card-body > .p-3 nav .small {
            font-size: 10.5px !important;
            text-align: center;
        }

        .card-body > .p-3 .pagination {
            gap: 3px !important;
            max-width: 100%;
        }

        .card-body > .p-3 .pagination .page-link {
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
        }

        .card-body > .p-3 .pagination .page-link svg,
        .card-body > .p-3 nav svg {
            width: 12px !important;
            height: 12px !important;
            max-width: 12px !important;
            max-height: 12px !important;
        }

        .card-body > .p-3 nav {
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px;
        }

        .card-body > .p-3 nav > div:first-child {
            flex: 0 0 auto;
            width: 100%;
            text-align: center;
        }

        .card-body > .p-3 nav > div:last-child {
            width: 100%;
            justify-content: center !important;
            margin-left: 0 !important;
        }

        .card-body > .p-3 nav p,
        .card-body > .p-3 nav .small {
            font-size: 10.5px !important;
            text-align: center;
        }

        .card-body > .p-3 .pagination {
            gap: 3px !important;
            max-width: 100%;
        }

        .card-body > .p-3 .pagination .page-link {
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
        }

        .card-body > .p-3 .pagination .page-link svg,
        .card-body > .p-3 nav svg {
            width: 12px !important;
            height: 12px !important;
            max-width: 12px !important;
            max-height: 12px !important;
        }

        .card-body > .p-3 nav[role="navigation"] {
            min-height: auto;
        }

        .card-body > .p-3 nav[role="navigation"] > div:last-child {
            flex-direction: column !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 7px;
        }

        .card-body > .p-3 nav[role="navigation"] > div:last-child > div:first-child {
            width: 100% !important;
            text-align: center;
        }

        .card-body > .p-3 nav[role="navigation"] > div:last-child > div:last-child {
            width: 100% !important;
            justify-content: center !important;
        }

        .card-body > .p-3 nav[role="navigation"] p {
            font-size: 10.5px !important;
            text-align: center;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 {
            gap: 3px !important;
            max-width: 100%;
            flex-wrap: wrap;
            justify-content: center;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 a,
        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span {
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span[aria-current="page"] {
            min-width: 34px !important;
            height: 34px !important;
            font-size: 11px !important;
        }

        .card-body > .p-3 nav[role="navigation"] svg {
            width: 12px !important;
            height: 12px !important;
            max-width: 12px !important;
            max-height: 12px !important;
        }

        /* Paginação no celular: texto acima, controles abaixo, centralizados. */
        .card-body > .p-3 nav[role="navigation"] {
            min-height: auto !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
        }

        .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) {
            height: auto !important;
            flex-direction: column !important;
            align-items: center !important;
            justify-content: center !important;
            gap: 6px !important;
        }

        .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) > div:first-child {
            width: 100% !important;
            justify-content: center !important;
            text-align: center !important;
        }

        .card-body > .p-3 nav[role="navigation"] > div:nth-child(2) > div:last-child {
            width: 100% !important;
            height: auto !important;
            justify-content: center !important;
        }

        .card-body > .p-3 nav[role="navigation"] p {
            font-size: 10.5px !important;
            text-align: center !important;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 {
            height: auto !important;
            min-height: 30px !important;
            max-width: 100% !important;
            flex-wrap: wrap !important;
            justify-content: center !important;
            gap: 3px !important;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 a,
        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span {
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
        }

        .card-body > .p-3 nav[role="navigation"] span.relative.z-0 span[aria-current="page"] {
            min-width: 34px !important;
            height: 34px !important;
            font-size: 11px !important;
        }

        .card-body > .p-3 nav[role="navigation"] svg {
            width: 12px !important;
            height: 12px !important;
            max-width: 12px !important;
            max-height: 12px !important;
        }
    }

    /* =========================================================
       IMPRESSÃO
       ========================================================= */
    @media print {
        .main-sidebar,
        .main-header,
        .content-header,
        .card-footer,
        .card-tools,
        .btn,
        .card-body > .p-3 {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
        }

        .content {
            padding: 0 !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            page-break-inside: avoid;
        }
    }

    /* =========================================================
       PAGINAÇÃO SIS20 — BOOTSTRAP COMPACTA
       ========================================================= */
    .card-body > .p-3:has(.pagination) {
        padding: 10px 13px !important;
        border-top: 1px solid var(--sis20-border);
        background: #fbfdff;
    }

    .card-body > .p-3:has(.pagination) nav {
        width: 100%;
        margin: 0 !important;
        padding: 0 !important;
    }

    .card-body > .p-3:has(.pagination) .pagination {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        flex-wrap: wrap !important;
        gap: 4px !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-item {
        margin: 0 !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-link {
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 32px !important;
        height: 32px !important;
        padding: 0 8px !important;
        margin: 0 !important;
        border: 1px solid var(--sis20-border) !important;
        border-radius: 6px !important;
        background: #fff !important;
        color: var(--sis20-blue-dark) !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1 !important;
        box-shadow: 0 1px 3px rgba(15, 23, 42, .035) !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-link:hover {
        color: #fff !important;
        background: var(--sis20-blue) !important;
        border-color: var(--sis20-blue) !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-item.active .page-link {
        min-width: 36px !important;
        height: 36px !important;
        margin-top: -2px !important;
        margin-bottom: -2px !important;
        color: #fff !important;
        background: linear-gradient(135deg, #0d6efd, #0758c9) !important;
        border: 2px solid #fff !important;
        border-radius: 8px !important;
        font-size: 12px !important;
        font-weight: 800 !important;
        box-shadow: 0 0 0 2px rgba(13,110,253,.18), 0 5px 12px rgba(13,110,253,.24) !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-item.disabled .page-link {
        color: #a0aec0 !important;
        background: #f5f7fa !important;
        border-color: #e6ebf1 !important;
        box-shadow: none !important;
    }

    .card-body > .p-3:has(.pagination) .pagination .page-link svg {
        width: 13px !important;
        height: 13px !important;
        max-width: 13px !important;
        max-height: 13px !important;
    }

    .card-body > .p-3:has(.pagination) nav > div:first-child {
        display: none !important;
    }

    .card-body > .p-3:has(.pagination) .small,
    .card-body > .p-3:has(.pagination) p {
        color: var(--sis20-muted) !important;
        font-size: 11px !important;
        margin: 0 !important;
    }

    @media (min-width: 768px) {
        .card-body > .p-3:has(.pagination) nav {
            display: flex !important;
            align-items: center !important;
            justify-content: space-between !important;
        }

        .card-body > .p-3:has(.pagination) nav > div:last-child {
            display: flex !important;
            align-items: center !important;
            justify-content: flex-end !important;
            gap: 12px !important;
            width: 100% !important;
        }

        .card-body > .p-3:has(.pagination) nav > div:last-child > div:first-child {
            flex: 1 1 auto !important;
        }
    }

    @media (max-width: 767.98px) {
        .card-body > .p-3:has(.pagination) .pagination {
            justify-content: center !important;
        }

        .card-body > .p-3:has(.pagination) .pagination .page-link {
            min-width: 30px !important;
            height: 30px !important;
            padding: 0 6px !important;
            font-size: 10.5px !important;
        }

        .card-body > .p-3:has(.pagination) .pagination .page-item.active .page-link {
            min-width: 34px !important;
            height: 34px !important;
            font-size: 11px !important;
        }
    }
    /*
    |--------------------------------------------------------------------------
    | AVISOS DO LIMITE DE PERÍODO (PADRÃO VISUAL DO RANKING)
    |--------------------------------------------------------------------------
    */
    .alert-periodo-info,
    .alert-periodo-erro {
        padding: 8px 10px !important;
        border: 1px solid #ffe3a3 !important;
        border-radius: 6px !important;
        background: #fff8e6 !important;
        color: #8a5a00 !important;
        font-size: 11px !important;
        line-height: 1.45 !important;
    }

    .alert-periodo-info i,
    .alert-periodo-erro i {
        color: #b77900 !important;
    }

</style>
@stop

@section('js')

<script>

    $(document).ready(function () {

        /*
        |--------------------------------------------------------------------------
        | VALIDAÇÃO DO PERÍODO
        |--------------------------------------------------------------------------
        */

        $('form').on('submit', function (e) {

            const dataInicial = $('#data_inicial').val();
            const dataFinal = $('#data_final').val();

            let mensagem = '';

            if (!dataInicial || !dataFinal) {
                mensagem = 'Informe a data inicial e a data final para consultar. O período máximo permitido é de 3 meses.';
            } else {
                const inicio = new Date(dataInicial + 'T00:00:00');
                const fim = new Date(dataFinal + 'T00:00:00');

                if (Number.isNaN(inicio.getTime()) || Number.isNaN(fim.getTime())) {
                    mensagem = 'Informe datas válidas.';
                } else if (inicio > fim) {
                    mensagem = 'A data inicial não pode ser maior que a data final.';
                } else {
                    const limite = new Date(inicio);
                    limite.setMonth(limite.getMonth() + 3);

                    // Corrige o avanço automático de datas como 31/01 para maio.
                    if (limite.getDate() !== inicio.getDate()) {
                        limite.setDate(0);
                    }

                    if (fim > limite) {
                        mensagem = 'O período informado ultrapassa o limite permitido. A consulta permite no máximo 3 meses.';
                    }
                }
            }

            if (mensagem) {
                e.preventDefault();

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Período inválido',
                        text: mensagem,
                        confirmButtonText: 'Fechar'
                    });
                } else {
                    alert(mensagem);
                }
            }

        });


        /*
        |--------------------------------------------------------------------------
        | AO ABRIR UM HISTÓRICO, ROLAR ATÉ OS DETALHES
        |--------------------------------------------------------------------------
        */

        @if($solicitacaoSelecionada)

            const detalhes =
                document.getElementById('detalhesHistorico');


            if (detalhes) {

                setTimeout(function () {

                    detalhes.scrollIntoView({

                        behavior: 'smooth',

                        block: 'start'

                    });

                }, 300);

            }

        @endif

    });

</script>

@stop