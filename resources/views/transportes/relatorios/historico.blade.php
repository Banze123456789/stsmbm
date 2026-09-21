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

                    {{ $solicitacoes->links() }}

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

    /*
    |--------------------------------------------------------------------------
    | DETALHES
    |--------------------------------------------------------------------------
    */

    .detail-item {

        padding: 10px 0;

        border-bottom: 1px solid #eeeeee;

        line-height: 1.6;

    }


    /*
    |--------------------------------------------------------------------------
    | VIAGEM
    |--------------------------------------------------------------------------
    */

    .viagem-box {

        border: 1px solid #e0e0e0;

        border-radius: 6px;

        overflow: hidden;

    }


    .viagem-header {

        display: flex;

        justify-content: space-between;

        align-items: center;

        padding: 12px 15px;

        background: #f8f9fa;

        border-bottom: 1px solid #e0e0e0;

    }


    .viagem-observacao {

        padding: 10px 15px;

        background: #fffdf5;

        border-bottom: 1px solid #eeeeee;

    }


    /*
    |--------------------------------------------------------------------------
    | TRECHO
    |--------------------------------------------------------------------------
    */

    .trecho-box {

        padding: 15px;

        border: 1px solid #e5e5e5;

        border-radius: 6px;

        background: #ffffff;

    }


    .trecho-box:hover {

        box-shadow: 0 2px 8px rgba(0, 0, 0, .06);

    }


    /*
    |--------------------------------------------------------------------------
    | TIMELINE
    |--------------------------------------------------------------------------
    */

    .timeline {

        margin: 0;

    }


    .timeline-item {

        box-shadow: 0 1px 3px rgba(0, 0, 0, .08);

    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 767.98px) {

        .viagem-header {

            flex-direction: column;

            align-items: flex-start;

            gap: 8px;

        }


        .trecho-box {

            padding: 12px;

        }


        .trecho-box .row > div {

            margin-bottom: 10px;

        }


        .info-box {

            min-height: 70px;

        }


        .table {

            font-size: 13px;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | IMPRESSÃO
    |--------------------------------------------------------------------------
    */

    @media print {

        .main-sidebar,
        .main-header,
        .content-header,
        .card-footer,
        .card-tools,
        .btn {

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

            const dataInicial =
                $('#data_inicial').val();

            const dataFinal =
                $('#data_final').val();


            if (
                dataInicial &&
                dataFinal &&
                dataInicial > dataFinal
            ) {

                e.preventDefault();


                if (typeof Swal !== 'undefined') {

                    Swal.fire({

                        icon: 'warning',

                        title: 'Período inválido',

                        text:
                            'A data inicial não pode ser maior que a data final.',

                        confirmButtonText:
                            'Fechar'

                    });

                } else {

                    alert(
                        'A data inicial não pode ser maior que a data final.'
                    );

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