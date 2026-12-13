@extends('adminlte::page')

@section('title', 'Solicitações de Transporte')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-car text-primary"></i>

            Solicitações de Transporte

        </h1>

        <small class="text-muted">

            Aprovação e acompanhamento das solicitações de transporte.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ url('/transportes-admin-central') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


{{-- ========================================================= --}}
{{-- ALERTAS DE CNH --}}
{{-- ========================================================= --}}
@if(isset($alertasCnh) && $alertasCnh->isNotEmpty())

    <div class="card card-warning card-outline mb-3">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-id-card"></i>

                Atenção às CNHs

                <span class="badge badge-warning ml-2">
                    {{ $alertasCnh->count() }}
                </span>

            </h3>

            <div class="card-tools">

                <button
                    type="button"
                    class="btn btn-tool"
                    data-card-widget="collapse"
                    title="Minimizar / Maximizar">

                    <i class="fas fa-minus"></i>

                </button>

            </div>

        </div>

        <div class="card-body">

            <div class="table-responsive">

                <table class="table table-bordered table-striped table-hover mb-0">

                    <thead>
                        <tr>
                            <th>Nome</th>
                            <th>Tipo</th>
                            <th>CNH</th>
                            <th>Validade</th>
                            <th class="text-center">Situação</th>
                        </tr>
                    </thead>

                    <tbody>

                        @foreach($alertasCnh as $motorista)

                            @php
                                $validadeCnh = \Carbon\Carbon::parse($motorista->validade_cnh)->startOfDay();
                                $hoje = now()->startOfDay();
                                $vencida = $validadeCnh->lt($hoje);
                            @endphp

                            <tr>

                                <td>
                                    <strong>{{ $motorista->nome }}</strong>
                                </td>

                                <td>
                                    @if($motorista->tipo === 'MOTOBOY')
                                        <span class="badge badge-info">
                                            <i class="fas fa-motorcycle"></i>
                                            Motoboy
                                        </span>
                                    @else
                                        <span class="badge badge-primary">
                                            <i class="fas fa-car"></i>
                                            Motorista
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $motorista->cnh ?? '-' }}
                                </td>

                                <td>
                                    {{ $validadeCnh->format('d/m/Y') }}
                                </td>

                                <td class="text-center">

                                    @if($vencida)

                                        <span class="badge badge-danger">
                                            <i class="fas fa-exclamation-circle"></i>
                                            VENCIDA
                                        </span>

                                    @else

                                        <span class="badge badge-warning">
                                            <i class="fas fa-exclamation-triangle"></i>
                                            VENCENDO
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

            <small class="text-muted d-block mt-2">
                São exibidas CNHs vencidas ou com vencimento nos próximos 30 dias.
            </small>

        </div>

    </div>

@endif


@if (session('success'))

    <div class="alert alert-success">

        <i class="fas fa-check-circle"></i>

        {{ session('success') }}

    </div>

@endif


@if (session('error'))

    <div class="alert alert-danger">

        <i class="fas fa-times-circle"></i>

        {{ session('error') }}

    </div>

@endif



{{-- ========================================================= --}}
{{-- SOLICITAÇÕES --}}
{{-- ========================================================= --}}

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Solicitações

        </h3>

        <div class="card-tools">

            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse"
                title="Minimizar / Maximizar">

                <i class="fas fa-minus"></i>

            </button>

        </div>

    </div>


    <div class="card-body">

        <div class="mt-2 mb-3" id="statusTempoRealTransportes">
            <div class="alert alert-success py-2 px-3 mb-0 d-flex align-items-center">
                <i class="fas fa-bolt mr-2"></i>
                <span>
                    <strong>Atualização em tempo real:</strong>
                    novas solicitações são carregadas automaticamente.
                    Não é necessário atualizar a página.
                </span>
                <span class="ml-auto badge badge-success d-none" id="badgeNovaSolicitacao">
                    <i class="fas fa-bell mr-1"></i> Nova solicitação
                </span>
            </div>
        </div>

        <div id="toastNovaSolicitacao" class="toast-nova-solicitacao" role="alert" aria-live="polite" aria-atomic="true">
            <div class="toast-nova-icone">
                <i class="fas fa-check"></i>
            </div>
            <div class="toast-nova-conteudo">
                <strong>Nova solicitação recebida!</strong>
                <span id="toastNovaTexto">Uma nova solicitação foi criada.</span>
            </div>
            <button type="button" class="toast-nova-fechar" id="fecharToastNovaSolicitacao" aria-label="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="table-responsive">

            <table
                id="tabelaSolicitacoes"
                class="table table-bordered table-striped table-hover w-100">

                <thead>

                    <tr>

                        <th>ID</th>
                        <th>Unidade</th>

                        <th>Solicitante</th>

                        <th>Tipo</th>

                        <th>Motivo / Observações</th>

                        <th>Data Saída</th>

                        <th>Origem</th>

                        <th>Destino</th>

                        <th class="text-center">Anexos</th>

                        <th>Status</th>

                        <th width="120">
                            Ações
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @foreach ($solicitacoes as $solicitacao)

                        @php
                            /*
                             * NOVA SOLICITAÇÃO:
                             * criada hoje e ainda PENDENTE (sem ação concluída).
                             * No dia seguinte, o destaque desaparece automaticamente.
                             */
                            $solicitacaoNova =
                                $solicitacao->created_at
                                && \Carbon\Carbon::parse($solicitacao->created_at)->isToday()
                                && $solicitacao->status === 'PENDENTE';
                        @endphp

                        <tr class="{{ $solicitacaoNova ? 'nova-solicitacao' : '' }}">

                            {{-- ID --}}

                            <td>

                                {{ $solicitacao->id }}

                            </td>

                            {{-- UNIDADE --}}

                            <td>

                                {{ $solicitacao->unidade ?? '-' }}

                                @if($solicitacaoNova)
                                    <br>
                                    <span class="badge badge-novo-solicitacao">
                                        NOVO
                                    </span>
                                @endif

                            </td>


                            {{-- SOLICITANTE --}}

                            <td>

                                <strong>
                                    {{ $solicitacao->nome_solicitante ?? '-' }}
                                </strong>

                                <br>

                                <small class="text-muted">
                                    <i class="far fa-calendar-alt"></i>
                                    Solicitado em:
                                    @if($solicitacao->created_at)
                                        {{ \Carbon\Carbon::parse($solicitacao->created_at)->format('d/m/Y H:i') }}
                                    @else
                                        -
                                    @endif
                                </small>

                            </td>


                            {{-- TIPO --}}

                            <td>

                                {{ $solicitacao->tipo_servico ?? '-' }}

                            </td>


                            {{-- MOTIVO / OBSERVAÇÕES --}}

                            <td
                                style="max-width: 320px;">

                                @if ($solicitacao->motivo || $solicitacao->observacao || $solicitacao->necessita_retorno)

                                    @if ($solicitacao->motivo)

                                        <div
                                            title="{{ $solicitacao->motivo }}">

                                            <strong>
                                                Motivo:
                                            </strong>

                                            <span>
                                                {{ $solicitacao->motivo }}
                                            </span>

                                        </div>

                                    @endif

                                    @if ($solicitacao->observacao)

                                        <div
                                            class="mt-1"
                                            title="{{ $solicitacao->observacao }}">

                                            <strong>
                                                Observação:
                                            </strong>

                                            <span>
                                                {{ $solicitacao->observacao }}
                                            </span>

                                        </div>

                                    @endif

                                    @if ($solicitacao->necessita_retorno)

                                        <div class="mt-1">

                                            <span class="badge badge-warning">

                                                <i class="fas fa-undo"></i>

                                                Solicita retorno

                                            </span>

                                        </div>

                                    @endif

                                    @if (
                                        (int) $solicitacao->tipo_servico_id === 3
                                        && !empty($solicitacao->passageiro)
                                    )

                                        <div class="mt-1">

                                            <strong>
                                                <i class="fas fa-user-friends"></i>
                                                Passageiro(s):
                                            </strong>

                                            <span>
                                                {!! nl2br(e($solicitacao->passageiro)) !!}
                                            </span>

                                        </div>

                                    @endif

                                @else

                                    -

                                @endif

                            </td>


                            {{-- DATA E HORÁRIO DE SAÍDA --}}

                            <td
                                @if ($solicitacao->data_saida)
                                    data-order="{{ \Carbon\Carbon::parse($solicitacao->data_saida)->format('Y-m-d') }}{{ $solicitacao->hora_saida ? ' ' . substr($solicitacao->hora_saida, 0, 8) : ' 00:00:00' }}"
                                @endif
                            >

                                @if ($solicitacao->data_saida)

                                    <div>

                                        {{ \Carbon\Carbon::parse($solicitacao->data_saida)->format('d/m/Y') }}

                                    </div>


                                    @if ($solicitacao->hora_saida)

                                        <small class="text-muted">

                                            <i class="far fa-clock"></i>

                                            {{ substr($solicitacao->hora_saida, 0, 5) }}

                                        </small>

                                    @endif

                                @else

                                    -

                                @endif

                            </td>


                            {{-- ORIGEM --}}

                            <td>

                                @if (in_array(
                                    (int) $solicitacao->tipo_servico_id,
                                    [2, 3],
                                    true
                                ))

                                    <strong>

                                        {{ $solicitacao->origem_exibicao }}

                                    </strong>

                                @else

                                    {{ $solicitacao->origem ?? '-' }}

                                @endif

                            </td>


                            {{-- DESTINO / PARADAS --}}

                            <td>

                                @if (in_array(
                                    (int) $solicitacao->tipo_servico_id,
                                    [2, 3],
                                    true
                                ))

                                    <strong>

                                        {{ $solicitacao->destino_exibicao }}

                                    </strong>

                                    @if (in_array(
                                            (int) $solicitacao->tipo_servico_id,
                                            [2, 3],
                                            true
                                        ))

                                        @php
                                            $paradasSolicitacao = $solicitacao->relationLoaded('paradas')
                                                ? $solicitacao->paradas
                                                : $solicitacao->paradas()->orderBy('ordem')->get();
                                        @endphp

                                        @if ($paradasSolicitacao->count())

                                            <div class="mt-2 p-2 border rounded bg-light">

                                                <div class="mb-2">

                                                    <strong class="text-warning">
                                                        <i class="fas fa-map-marker-alt"></i>
                                                        Paradas
                                                    </strong>

                                                    <span class="badge badge-warning ml-1">
                                                        {{ $paradasSolicitacao->count() }}
                                                        {{ $paradasSolicitacao->count() === 1 ? 'PARADA' : 'PARADAS' }}
                                                    </span>

                                                </div>

                                                <ol class="mb-0 pl-3">

                                                    @foreach ($paradasSolicitacao as $parada)

                                                        <li class="mb-1">

                                                            @if (!empty($parada->idunidade))

                                                                @php
                                                                    $nomeUnidadeParada = optional(
                                                                        \App\Models\Unidade::find($parada->idunidade)
                                                                    )->unidade;
                                                                @endphp

                                                                <strong>
                                                                    {{ $nomeUnidadeParada ?? 'Unidade #' . $parada->idunidade }}
                                                                </strong>

                                                            @elseif (!empty($parada->local))

                                                                <strong>
                                                                    {{ $parada->local }}
                                                                </strong>

                                                            @else

                                                                <strong>
                                                                    Local não informado
                                                                </strong>

                                                            @endif

                                                        </li>

                                                    @endforeach

                                                </ol>

                                            </div>

                                        @endif

                                    @endif

                                @else

                                    {{ $solicitacao->destino ?? '-' }}

                                @endif

                            </td>


                            {{-- ANEXOS --}}

                            <td class="text-center">

                                @if(isset($solicitacao->anexos) && $solicitacao->anexos->count())

                                    <div class="dropdown">

                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary dropdown-toggle"
                                            data-toggle="dropdown"
                                            aria-haspopup="true"
                                            aria-expanded="false">

                                            <i class="fas fa-paperclip"></i>
                                            {{ $solicitacao->anexos->count() }}

                                        </button>

                                        <div class="dropdown-menu dropdown-menu-right p-2"
                                             style="min-width: 320px; max-width: 420px;">

                                            <h6 class="dropdown-header px-2">
                                                <i class="fas fa-paperclip"></i>
                                                Anexos da solicitação
                                            </h6>

                                            @foreach($solicitacao->anexos as $anexo)

                                                <div class="border rounded p-2 mb-2">

                                                    <div class="text-truncate"
                                                         title="{{ $anexo->nome_original }}">

                                                        <i class="fas fa-file mr-1 text-secondary"></i>
                                                        <strong>{{ $anexo->nome_original }}</strong>

                                                    </div>

                                                    <div class="mt-2">

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.visualizar', $anexo->id) }}"
                                                            target="_blank"
                                                            class="btn btn-info btn-sm">

                                                            <i class="fas fa-eye"></i>
                                                            Visualizar

                                                        </a>

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.baixar', $anexo->id) }}"
                                                            class="btn btn-secondary btn-sm">

                                                            <i class="fas fa-download"></i>
                                                            Baixar

                                                        </a>

                                                    </div>

                                                </div>

                                            @endforeach

                                        </div>

                                    </div>

                                @else

                                    <span class="text-muted" title="Nenhum anexo">

                                        <i class="fas fa-paperclip"></i> -

                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}

                            <td class="text-center">

                                @switch($solicitacao->status)

                                    @case('PENDENTE')

                                        <span class="badge badge-warning">

                                            PENDENTE

                                        </span>

                                    @break


                                    @case('APROVADO')

                                        <span class="badge badge-info">

                                            APROVADO

                                        </span>

                                    @break


                                    @case('AGENDADO')

                                        <span class="badge badge-success">

                                            AGENDADO

                                        </span>

                                    @break


                                    @case('CANCELADO')

                                        <span class="badge badge-danger">

                                            CANCELADO

                                        </span>

                                    @break


                                    @case('REPROVADO')

                                        <span class="badge badge-danger">

                                            REPROVADO

                                        </span>

                                    @break


                                    @default

                                        <span class="badge badge-secondary">

                                            {{ $solicitacao->status }}

                                        </span>

                                @endswitch

                            </td>


                            {{-- AÇÕES --}}

                            <td class="text-center">

                                {{-- VER MOTIVO DA VIAGEM --}}
                                <button
                                    type="button"
                                    class="btn btn-info btn-sm btn-ver-motivo"
                                    data-motivo="{{ e($solicitacao->motivo ?? '') }}"
                                    data-descricao="{{ e($solicitacao->descricao_documento ?? '') }}"
                                    data-observacao="{{ e($solicitacao->observacao ?? '') }}"
                                    data-tipo="{{ e($solicitacao->tipo_servico ?? '-') }}"
                                    data-id="{{ $solicitacao->id }}"
                                    title="Ver motivo da viagem">

                                    <i class="fas fa-comment-alt"></i>

                                </button>

                                @if ($solicitacao->status == 'PENDENTE')

                                    <form
                                        method="POST"
                                        action="{{ route('transportes.solicitacoes.aprovar', $solicitacao->id) }}"
                                        class="d-inline">

                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn btn-success btn-sm"
                                            title="Aprovar">

                                            <i class="fas fa-check"></i>

                                        </button>

                                    </form>


                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm btn-cancelar-solicitacao ml-1"
                                        data-id="{{ $solicitacao->id }}"
                                        title="Cancelar solicitação">

                                        <i class="fas fa-ban"></i>

                                    </button>


                                @elseif ($solicitacao->status == 'APROVADO')

                                    <a
                                        href="{{ route('transportes.viagens.create', $solicitacao->id) }}"
                                        class="btn btn-primary btn-sm"
                                        title="Criar Viagem">

                                        <i class="fas fa-route"></i>

                                    </a>


                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm btn-cancelar-solicitacao ml-1"
                                        data-id="{{ $solicitacao->id }}"
                                        title="Cancelar solicitação">

                                        <i class="fas fa-ban"></i>

                                    </button>


                                @elseif ($solicitacao->status == 'AGENDADO')

                                    <a
                                        href="{{ route('transportes.agendamentos.show', $solicitacao->id) }}"
                                        class="btn btn-info btn-sm"
                                        title="Visualizar agendamento">

                                        <i class="fas fa-eye"></i>

                                    </a>


                                @elseif ($solicitacao->status == 'CANCELADO')

                                    <span class="text-danger">

                                        Cancelado

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- MODAL DE MOTIVO DA VIAGEM --}}
{{-- ========================================================= --}}

<div
    class="modal fade"
    id="modalMotivoViagem"
    tabindex="-1"
    role="dialog"
    aria-labelledby="modalMotivoViagemLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header bg-info">

                <h5
                    class="modal-title text-white"
                    id="modalMotivoViagemLabel">

                    <i class="fas fa-comment-alt"></i>
                    Motivo da viagem

                </h5>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal"
                    aria-label="Fechar">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>

            <div class="modal-body">

                <div class="mb-2">

                    <strong>
                        Solicitação:
                    </strong>

                    <span id="motivoViagemId">
                        -
                    </span>

                </div>

                <div class="mb-2">

                    <strong>
                        Tipo:
                    </strong>

                    <span id="motivoViagemTipo">
                        -
                    </span>

                </div>

                <div id="motivoViagemCampos">

                    <div class="border rounded p-3 bg-light mb-2" id="blocoMotivoViagem">

                        <strong class="d-block mb-2">
                            <i class="fas fa-question-circle"></i>
                            Motivo:
                        </strong>

                        <div
                            id="motivoViagemTexto"
                            style="white-space: pre-wrap; word-break: break-word;">

                            Não informado.

                        </div>

                    </div>

                    <div class="border rounded p-3 bg-light mb-2" id="blocoDescricaoViagem">

                        <strong class="d-block mb-2">
                            <i class="fas fa-file-alt"></i>
                            Descrição dos Documentos:
                        </strong>

                        <div
                            id="descricaoViagemTexto"
                            style="white-space: pre-wrap; word-break: break-word;">
                        </div>

                    </div>

                    <div class="border rounded p-3 bg-light mb-2" id="blocoObservacaoViagem">

                        <strong class="d-block mb-2">
                            <i class="fas fa-comment"></i>
                            Observação:
                        </strong>

                        <div
                            id="observacaoViagemTexto"
                            style="white-space: pre-wrap; word-break: break-word;">
                        </div>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-dismiss="modal">

                    <i class="fas fa-times"></i>
                    Fechar

                </button>

            </div>

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- MODAL DE CANCELAMENTO --}}
{{-- ========================================================= --}}

<div
    class="modal fade"
    id="modalCancelarSolicitacao"
    tabindex="-1"
    role="dialog"
    aria-labelledby="modalCancelarSolicitacaoLabel"
    aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">

            <div class="modal-header bg-danger">

                <h5
                    class="modal-title text-white"
                    id="modalCancelarSolicitacaoLabel">

                    <i class="fas fa-ban"></i>
                    Cancelar solicitação

                </h5>

                <button
                    type="button"
                    class="close text-white"
                    data-dismiss="modal"
                    aria-label="Fechar">

                    <span aria-hidden="true">&times;</span>

                </button>

            </div>


            <form
                id="formCancelarSolicitacao"
                method="POST"
                action="{{ route('transportes.solicitacoes.cancelar', '__ID__') }}">

                @csrf

                <div class="modal-body">

                    <div class="alert alert-warning">

                        <i class="fas fa-exclamation-triangle"></i>

                        Esta ação cancelará a solicitação e ela permanecerá
                        registrada no histórico.

                    </div>


                    <div class="form-group mb-0">

                        <label for="motivo_cancelamento">

                            <i class="fas fa-comment-alt"></i>
                            Justificativa do cancelamento
                            <span class="text-danger">*</span>

                        </label>

                        <textarea
                            name="motivo_cancelamento"
                            id="motivo_cancelamento"
                            class="form-control"
                            rows="5"
                            maxlength="1000"
                            required
                            placeholder="Informe o motivo do cancelamento..."></textarea>

                        <small class="form-text text-muted">
                            A justificativa é obrigatória e ficará registrada no histórico.
                        </small>

                    </div>

                </div>


                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                        <i class="fas fa-times"></i>
                        Voltar

                    </button>

                    <button
                        type="submit"
                        class="btn btn-danger">

                        <i class="fas fa-ban"></i>
                        Confirmar cancelamento

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>


{{-- ========================================================= --}}
{{-- ========================================================= --}}
{{-- CANCELAMENTOS RECENTES --}}
{{-- ========================================================= --}}

<div class="card card-danger card-outline mt-3 collapsed-card">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-ban"></i>

            Cancelamentos recentes

            @if($cancelamentos->count())

                <span class="badge badge-danger ml-2">

                    {{ $cancelamentos->count() }}

                </span>

            @endif

        </h3>

        <div class="card-tools">

            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse"
                title="Minimizar / Maximizar">

                <i class="fas fa-plus"></i>

            </button>

        </div>

    </div>


    <div class="card-body">

        @if($cancelamentos->isEmpty())

            <div class="alert alert-light border mb-0">

                <i class="fas fa-info-circle text-muted"></i>

                Nenhuma solicitação cancelada recentemente.

            </div>

        @else

            <div class="table-responsive">

                <table
                    id="tabelaCancelamentos"
                    class="table table-bordered table-striped table-hover w-100">

                    <thead>

                        <tr>

                            <th>Nº</th>

                            <th>Data da viagem</th>

                            <th>Retorno</th>

                            <th>Unidade</th>

                            <th>Solicitante</th>

                            <th>Tipo</th>

                            <th>Motivo do cancelamento</th>

                            <th>Cancelado em</th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($cancelamentos as $cancelamento)

                            <tr>

                                <td>

                                    <strong>
                                        #{{ $cancelamento->id }}
                                    </strong>

                                </td>


                                <td>

                                    @if($cancelamento->data_saida)

                                        {{ \Carbon\Carbon::parse(
                                            $cancelamento->data_saida
                                        )->format('d/m/Y') }}

                                    @else

                                        -

                                    @endif


                                    @if($cancelamento->hora_saida)

                                        <br>

                                        <small class="text-muted">

                                            <i class="far fa-clock"></i>

                                            {{ substr(
                                                $cancelamento->hora_saida,
                                                0,
                                                5
                                            ) }}

                                        </small>

                                    @endif

                                </td>


                                <td>

                                    @if($cancelamento->necessita_retorno)

                                        @if($cancelamento->data_retorno)

                                            {{ \Carbon\Carbon::parse(
                                                $cancelamento->data_retorno
                                            )->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif


                                        @if($cancelamento->hora_retorno)

                                            <br>

                                            <small class="text-muted">

                                                <i class="far fa-clock"></i>

                                                {{ substr(
                                                    $cancelamento->hora_retorno,
                                                    0,
                                                    5
                                                ) }}

                                            </small>

                                        @endif

                                    @else

                                        -

                                    @endif

                                </td>


                                <td>

                                    {{ $cancelamento->unidade ?? '-' }}

                                </td>


                                <td>

                                    {{ $cancelamento->nome_solicitante ?? '-' }}

                                </td>


                                <td>

                                    {{ $cancelamento->tipo_servico ?? '-' }}

                                </td>


                                <td style="min-width: 260px; max-width: 400px;">

                                    @if($cancelamento->justificativa_cancelamento)

                                        <span
                                            title="{{ $cancelamento->justificativa_cancelamento }}">

                                            {{ $cancelamento->justificativa_cancelamento }}

                                        </span>

                                    @else

                                        <span class="text-muted">

                                            Não informado

                                        </span>

                                    @endif

                                </td>


                                <td>

                                    @if($cancelamento->data_cancelamento)

                                        {{ \Carbon\Carbon::parse(
                                            $cancelamento->data_cancelamento
                                        )->format('d/m/Y H:i') }}

                                    @elseif($cancelamento->updated_at)

                                        {{ \Carbon\Carbon::parse(
                                            $cancelamento->updated_at
                                        )->format('d/m/Y H:i') }}

                                    @else

                                        -

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>


            <small class="text-muted">

                Exibindo os últimos 10 cancelamentos.

            </small>

        @endif

    </div>

</div>


{{-- CONSULTAR TRANSPORTES --}}
{{-- ========================================================= --}}

<div class="card card-success card-outline mt-3">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-calendar-day"></i>

            Consultar Transportes

        </h3>

    </div>


    <div class="card-body">


        <div class="row align-items-end">


            {{-- DATA --}}

            <div class="col-md-4">

                <div class="form-group mb-md-0">

                    <label for="dataConsulta">

                        <i class="fas fa-calendar-alt"></i>

                        Data

                    </label>


                    <input
                        type="date"
                        id="dataConsulta"
                        class="form-control"
                        value="{{ now()->format('Y-m-d') }}">

                </div>

            </div>


            {{-- BOTÃO --}}

            <div class="col-md-3 mt-3 mt-md-0">

                <button
                    type="button"
                    id="btnConsultarTransportes"
                    class="btn btn-primary">

                    <i class="fas fa-search"></i>

                    Consultar

                </button>


            </div>

        </div>


        {{-- RESULTADO --}}

        <div
            id="resultadoTransportes"
            class="mt-3">

        </div>

    </div>

</div>

@stop



@section('css')

<style>

    .btn-sm {

        padding: .25rem .5rem;

        font-size: .875rem;

    }


    .badge {

        font-size: 90%;

    }


    #tabelaSolicitacoes th,
    #tabelaSolicitacoes td {

        vertical-align: middle;

    }


    #resultadoTransportes {

        width: 100%;

    }


    /* =========================================================
       ATUALIZAÇÃO EM TEMPO REAL - APROVAÇÕES
       Destaque durante o dia da criação enquanto PENDENTE.
       ========================================================= */

    #statusTempoRealTransportes .alert {
        display: flex;
        align-items: center;
        gap: .35rem;
        border-left: 3px solid #28a745;
    }

    #badgeNovaSolicitacao {
        white-space: nowrap;
        font-size: 11px;
    }

    #tabelaSolicitacoes tbody tr.nova-solicitacao > td {
        background-color: #edf9f0 !important;
        border-top-color: #8bd19b !important;
        border-bottom-color: #8bd19b !important;
    }

    #tabelaSolicitacoes tbody tr.nova-solicitacao > td:first-child {
        border-left: 2px solid #28a745 !important;
    }

    #tabelaSolicitacoes tbody tr.nova-solicitacao > td:last-child {
        border-right: 2px solid #28a745 !important;
    }

    #tabelaSolicitacoes tbody tr.nova-solicitacao:hover > td {
        background-color: #e2f5e7 !important;
    }

    #tabelaSolicitacoes .badge-novo-solicitacao {
        display: inline-block;
        margin-top: 3px;
        padding: 3px 7px;
        background: #28a745;
        color: #fff;
        border-radius: 4px;
        font-size: 10px;
        font-weight: 700;
        line-height: 1.1;
    }

    /* =========================================================
       TOAST - NOVA SOLICITAÇÃO
       ========================================================= */

    .toast-nova-solicitacao {
        position: fixed;
        top: 46px;
        right: 18px;
        z-index: 1100;
        width: min(380px, calc(100vw - 36px));
        min-height: 68px;
        display: none;
        align-items: center;
        padding: 12px 14px 12px 12px;
        background: #fff;
        border: 1px solid #d9e2ec;
        border-left: 5px solid #28a745;
        border-radius: 7px;
        box-shadow: 0 8px 24px rgba(0, 0, 0, .16);
    }

    .toast-nova-icone {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-right: 10px;
        border-radius: 50%;
        background: #28a745;
        color: #fff;
        font-size: 15px;
    }

    .toast-nova-conteudo {
        min-width: 0;
        display: flex;
        flex-direction: column;
        line-height: 1.25;
    }

    .toast-nova-conteudo strong {
        color: #1f2937;
        font-size: 12px;
        font-weight: 700;
    }

    .toast-nova-conteudo span {
        margin-top: 3px;
        color: #64748b;
        font-size: 11px;
    }

    .toast-nova-fechar {
        margin-left: auto;
        padding: 3px 0 3px 10px;
        border: 0;
        background: transparent;
        color: #64748b;
        cursor: pointer;
        font-size: 11px;
    }

    .toast-nova-fechar:hover {
        color: #1f2937;
    }

    @media (max-width: 768px) {
        #statusTempoRealTransportes .alert {
            flex-wrap: wrap;
        }

        #badgeNovaSolicitacao {
            margin-left: 0 !important;
        }

        .toast-nova-solicitacao {
            top: 12px;
            right: 12px;
            width: calc(100vw - 24px);
        }
    }


    #tabelaCancelamentos th,
    #tabelaCancelamentos td {

        vertical-align: middle;

    }


    #tabelaTransportes th,
    #tabelaTransportes td {

        vertical-align: middle;

    }


    /* =========================================================
       VISUAL MODERNO E COMPACTO
       Somente apresentação - não altera regras/rotas/JS
       ========================================================= */

    .content-header {
        padding-top: .35rem !important;
        padding-bottom: .45rem !important;
    }

    .content-header h1 {
        font-size: 1.65rem !important;
        font-weight: 600;
        letter-spacing: -.02em;
    }

    .content-header h1 i {
        margin-right: .35rem;
    }

    .content-header small {
        font-size: .78rem;
    }

    .content-header .btn {
        border-radius: .35rem;
        padding: .42rem .72rem;
        font-size: .82rem;
    }

    .card.card-outline {
        border-radius: .45rem;
        box-shadow: 0 2px 8px rgba(0, 0, 0, .06);
        overflow: hidden;
    }

    .card.card-primary.card-outline {
        border-top-width: 2px;
    }

    .card-header {
        min-height: 42px;
        padding: .62rem .85rem;
        background: #fff;
    }

    .card-header .card-title {
        font-size: .95rem;
        font-weight: 600;
    }

    .card-body {
        padding: .75rem;
    }

    #tabelaSolicitacoes {
        margin-bottom: 0 !important;
        font-size: .80rem;
        border-color: #dfe5ec;
    }

    #tabelaSolicitacoes thead th {
        background: #f4f7fb;
        color: #26364a;
        font-size: .76rem;
        font-weight: 700;
        padding: .55rem .48rem;
        border-bottom: 1px solid #d8e0e8;
        white-space: nowrap;
    }

    #tabelaSolicitacoes tbody td {
        padding: .48rem .48rem;
        line-height: 1.28;
        color: #334155;
        border-color: #e1e7ee;
    }

    #tabelaSolicitacoes tbody tr {
        transition: background-color .15s ease;
    }

    #tabelaSolicitacoes tbody tr:hover {
        background-color: #f7fbff !important;
    }

    #tabelaSolicitacoes tbody td strong {
        color: #172033;
    }

    #tabelaSolicitacoes tbody td small {
        font-size: .69rem;
    }

    /* Colunas mais compactas */
    #tabelaSolicitacoes th:nth-child(1),
    #tabelaSolicitacoes td:nth-child(1) {
        width: 52px;
        text-align: center;
    }

    #tabelaSolicitacoes th:nth-child(4),
    #tabelaSolicitacoes td:nth-child(4) {
        min-width: 115px;
    }

    #tabelaSolicitacoes th:nth-child(9),
    #tabelaSolicitacoes td:nth-child(9) {
        width: 70px;
        text-align: center;
    }

    #tabelaSolicitacoes th:nth-child(10),
    #tabelaSolicitacoes td:nth-child(10) {
        width: 92px;
        text-align: center;
    }

    #tabelaSolicitacoes th:nth-child(11),
    #tabelaSolicitacoes td:nth-child(11) {
        width: 105px;
        text-align: center;
        white-space: nowrap;
    }

    #tabelaSolicitacoes .badge {
        padding: .30rem .48rem;
        border-radius: .32rem;
        font-size: .68rem;
        font-weight: 700;
        letter-spacing: .01em;
    }

    #tabelaSolicitacoes .btn-sm {
        width: 31px;
        height: 31px;
        padding: 0;
        margin: 0 1px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: .30rem;
        font-size: .72rem;
    }

    #tabelaSolicitacoes .dropdown-toggle.btn-sm {
        width: auto;
        min-width: 38px;
        padding: 0 .45rem;
    }

    #tabelaSolicitacoes .dropdown-menu {
        font-size: .78rem;
        border: 0;
        box-shadow: 0 5px 18px rgba(0, 0, 0, .14);
        border-radius: .4rem;
    }

    /* DataTables - controles compactos e alinhados */
    .dataTables_wrapper {
        font-size: .78rem;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: .55rem;
    }

    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        margin-bottom: 0;
        color: #475569;
        font-size: .78rem;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #ccd6e2;
        border-radius: .3rem;
        font-size: .76rem;
        box-shadow: none;
    }

    .dataTables_wrapper .dataTables_filter input {
        min-width: 175px;
        margin-left: .35rem;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: .65rem;
        color: #64748b;
        font-size: .73rem;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: .45rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 32px;
        height: 32px;
        padding: .42rem .62rem !important;
        margin-left: 2px !important;
        border-radius: .30rem !important;
        border: 1px solid #d7dee8 !important;
        background: #fff !important;
        color: #526173 !important;
        line-height: 1;
        font-size: .74rem;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        background: #f0f6ff !important;
        border-color: #9fc5ff !important;
        color: #1677ff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        background: #f8fafc !important;
        color: #a0a9b5 !important;
        border-color: #e1e6ed !important;
    }

    /* Anexos */
    #tabelaSolicitacoes .dropdown-toggle {
        line-height: 1;
    }

    /* Alertas mais compactos */
    .alert {
        border-radius: .4rem;
        font-size: .80rem;
        padding: .65rem .8rem;
    }

    /* Consultar transportes */
    .card-success.card-outline .form-control {
        height: 34px;
        font-size: .80rem;
    }

    .card-success.card-outline .btn {
        height: 34px;
        padding: .35rem .7rem;
        font-size: .78rem;
    }

    @media (max-width: 768px) {

        .content-header h1 {
            font-size: 1.35rem !important;
        }

        .card-body {
            padding: .55rem;
        }

        #tabelaSolicitacoes {
            font-size: 0.76rem;
        }

        #tabelaSolicitacoes thead th,
        #tabelaSolicitacoes tbody td {
            padding: .42rem .38rem;
        }

        #tabelaTransportes {
            font-size: 0.76rem;
        }

        .dataTables_wrapper .dataTables_filter input {
            min-width: 130px;
        }

    }



    /* =========================================================
       PADRÃO NOVO SIS20 — TIPOGRAFIA
       Somente apresentação visual.
       ========================================================= */

    .content-header h1 {
        font-size: 24px !important;
    }

    .content-header h1 i {
        font-size: 18px !important;
    }

    .content-header small {
        font-size: 12px !important;
    }

    .content-header .btn {
        font-size: 12px !important;
    }

    .alert {
        font-size: 12px !important;
    }

    .card-header .card-title {
        font-size: 15px !important;
    }

    #tabelaSolicitacoes {
        font-size: 12.5px !important;
    }

    #tabelaSolicitacoes thead th {
        font-size: 11.5px !important;
    }

    #tabelaSolicitacoes tbody td {
        font-size: 12.5px !important;
    }

    #tabelaSolicitacoes tbody td strong {
        font-size: 12.5px !important;
    }

    #tabelaSolicitacoes tbody td small,
    #tabelaSolicitacoes .small {
        font-size: 11px !important;
    }

    #tabelaSolicitacoes .badge {
        font-size: 11px !important;
    }

    #tabelaSolicitacoes .btn-sm {
        font-size: 12px !important;
    }

    #tabelaSolicitacoes .dropdown-menu {
        font-size: 12px !important;
    }

    .dataTables_wrapper {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate .paginate_button {
        font-size: 11px !important;
    }

    .card-success.card-outline .form-control {
        font-size: 12px !important;
    }

    .card-success.card-outline .btn {
        font-size: 12px !important;
    }

    .modal .modal-title {
        font-size: 15px !important;
    }

    .modal .modal-body,
    .modal .modal-footer,
    .modal label,
    .modal .form-control,
    .modal small {
        font-size: 12px !important;
    }

    @media (max-width: 768px) {
        .content-header h1 {
            font-size: 20px !important;
        }

        .content-header small {
            font-size: 12px !important;
        }

        #tabelaSolicitacoes {
            font-size: 12.5px !important;
        }

        #tabelaSolicitacoes thead th {
            font-size: 11.5px !important;
        }

        #tabelaSolicitacoes tbody td {
            font-size: 12.5px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            font-size: 11px !important;
        }
    }
</style>

@stop



@section('js')

<script>

$(function() {


    /*
    |--------------------------------------------------------------------------
    | DATATABLE - SOLICITAÇÕES
    |--------------------------------------------------------------------------
    */

    $('#tabelaSolicitacoes').DataTable({

        responsive: true,

        autoWidth: false,

        order: [

            [0, 'desc']

        ],

        pageLength: 25,

        lengthMenu: [

            [10, 25, 50, 100, -1],

            [10, 25, 50, 100, 'Todos']

        ],

        columnDefs: [

            {

                targets: [8, 10],

                searchable: false,

                orderable: false

            },

            {

                targets: [0],

                type: 'num'

            },

            {

                targets: [5],

                type: 'date'

            }

        ],

        search: {

            smart: true,

            caseInsensitive: true

        },

        language: {

            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json",

            search: "Filtrar:",

            searchPlaceholder: "Digite para pesquisar..."

        }

    });



    /*
    |--------------------------------------------------------------------------
    | DATATABLE - CANCELAMENTOS
    |--------------------------------------------------------------------------
    */

    if ($('#tabelaCancelamentos').length) {

        $('#tabelaCancelamentos').DataTable({

            responsive: true,

            autoWidth: false,

            order: [

                [7, 'desc']

            ],

            pageLength: 10,

            lengthMenu: [

                [10, 25, 50, 100, -1],

                [10, 25, 50, 100, 'Todos']

            ],

            columnDefs: [

                {

                    targets: [0],

                    type: 'num'

                },

                {

                    targets: [1, 2, 7],

                    type: 'date'

                }

            ],

            search: {

                smart: true,

                caseInsensitive: true

            },

            language: {

                url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json",

                search: "Filtrar:",

                searchPlaceholder: "Digite para pesquisar..."

            }

        });

    }



    /*
    |--------------------------------------------------------------------------
    | CONSULTAR TRANSPORTES POR DATA
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | MODAL - MOTIVO DA VIAGEM
    |--------------------------------------------------------------------------
    */

    function bindSolicitacaoActions() {

        $('.btn-ver-motivo').off('click.tempoReal').on('click.tempoReal', function() {

            let botao = $(this);

        $('#motivoViagemId').text('#' + botao.data('id'));
        $('#motivoViagemTipo').text(botao.attr('data-tipo') || '-');

        let motivo = botao.attr('data-motivo') || '';
        let descricao = botao.attr('data-descricao') || '';
        let observacao = botao.attr('data-observacao') || '';

        $('#motivoViagemTexto').text(
            motivo.trim() !== ''
                ? motivo
                : 'Não informado.'
        );

        $('#descricaoViagemTexto').text(
            descricao.trim() !== ''
                ? descricao
                : 'Não informado.'
        );

        $('#observacaoViagemTexto').text(
            observacao.trim() !== ''
                ? observacao
                : 'Não informado.'
        );

        $('#modalMotivoViagem').modal('show');
    });


    /*
    |--------------------------------------------------------------------------
    | MODAL - CANCELAR SOLICITAÇÃO
    |--------------------------------------------------------------------------
    */

        $('.btn-cancelar-solicitacao').off('click.tempoReal').on('click.tempoReal', function() {

            let id = $(this).data('id');

        let action = @json(route('transportes.solicitacoes.cancelar', '__ID__'));

        action = action.replace('__ID__', id);

        $('#formCancelarSolicitacao').attr('action', action);

        $('#motivo_cancelamento').val('');

        $('#modalCancelarSolicitacao').modal('show');

        });

    }

    bindSolicitacaoActions();


    $('#modalCancelarSolicitacao').on('shown.bs.modal', function() {

        $('#motivo_cancelamento').trigger('focus');

    });


    /*
    |--------------------------------------------------------------------------
    | CONSULTAR TRANSPORTES POR DATA
    |--------------------------------------------------------------------------
    */

    $('#btnConsultarTransportes').on('click', function() {


        let botao = $(this);

        let data = $('#dataConsulta').val();


        if (!data) {

            $('#resultadoTransportes').html(`

                <div class="alert alert-warning">

                    <i class="fas fa-exclamation-triangle"></i>

                    Selecione uma data para consultar os transportes.

                </div>

            `);

            return;

        }


        botao.prop('disabled', true);


        botao.html(

            '<i class="fas fa-spinner fa-spin"></i> Consultando...'

        );


        $('#resultadoTransportes').html('');


        $.ajax({

            url: "{{ route('transportes.solicitacoes.transportes.dia') }}",

            type: "GET",

            data: {

                data: data

            },

            dataType: "json",


            success: function(response) {


                /*
                |--------------------------------------------------------------------------
                | NENHUM TRANSPORTE
                |--------------------------------------------------------------------------
                */

                if (!response || response.length === 0) {

                    $('#resultadoTransportes').html(`

                        <div class="alert alert-info">

                            <i class="fas fa-info-circle"></i>

                            Não existem transportes para a data selecionada.

                        </div>

                    `);

                    return;

                }


                /*
                |--------------------------------------------------------------------------
                | MONTA TABELA
                |--------------------------------------------------------------------------
                */

                let html = `

                    <div class="table-responsive">

                        <table
                            id="tabelaTransportes"
                            class="table table-bordered table-striped table-hover w-100">

                            <thead>

                                <tr>

                                    <th>Início</th>

                                    <th>Fim</th>

                                    <th>Solicitante</th>

                                    <th>Tipo</th>

                                    <th>Veículo</th>

                                    <th>Motorista</th>

                                    <th>Origem</th>

                                    <th>Destino</th>

                                    <th>Situação</th>

                                </tr>

                            </thead>

                            <tbody>
                `;


                /*
                |--------------------------------------------------------------------------
                | LINHAS
                |--------------------------------------------------------------------------
                */

                $.each(response, function(index, transporte) {


                    let situacao =

                        transporte.situacao || '-';


                    let classeSituacao =

                        'badge-secondary';


                    if (situacao === 'AGENDADO') {

                        classeSituacao =

                            'badge-success';

                    } else if (situacao === 'APROVADO') {

                        classeSituacao =

                            'badge-info';

                    } else if (

                        situacao ===

                        'Aguardando confirmação do solicitante'

                    ) {

                        classeSituacao =

                            'badge-warning';

                    }


                    html += `

                        <tr>

                            <td>

                                ${transporte.inicio || '-'}

                            </td>

                            <td>

                                ${transporte.fim || '-'}

                            </td>

                            <td>

                                ${transporte.solicitante || '-'}

                            </td>

                            <td>

                                ${transporte.tipo_servico || '-'}

                            </td>

                            <td>

                                ${transporte.veiculo || '-'}

                            </td>

                            <td>

                                ${transporte.motorista || '-'}

                            </td>

                            <td>

                                ${transporte.origem || '-'}

                            </td>

                            <td>

                                ${transporte.destino || '-'}

                            </td>

                            <td class="text-center">

                                <span class="badge ${classeSituacao}">

                                    ${situacao}

                                </span>

                            </td>

                        </tr>

                    `;

                });


                html += `

                            </tbody>

                        </table>

                    </div>

                `;


                $('#resultadoTransportes').html(html);


                /*
                |--------------------------------------------------------------------------
                | DATATABLE - TRANSPORTES
                |--------------------------------------------------------------------------
                */

                $('#tabelaTransportes').DataTable({

                    responsive: true,

                    autoWidth: false,

                    order: [

                        [0, 'asc']

                    ],

                    pageLength: 25,

                    lengthMenu: [

                        [10, 25, 50, 100, -1],

                        [10, 25, 50, 100, 'Todos']

                    ],

                    columnDefs: [

                        {

                            targets: [0, 1],

                            type: 'date'

                        }

                    ],

                    search: {

                        smart: true,

                        caseInsensitive: true

                    },

                    language: {

                        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json",

                        search: "Filtrar:",

                        searchPlaceholder: "Digite para pesquisar..."

                    }

                });

            },


            error: function(xhr) {


                console.error(

                    'Erro ao consultar transportes:',

                    xhr.responseText

                );


                let mensagem =

                    'Erro ao consultar transportes.';


                if (

                    xhr.responseJSON &&

                    xhr.responseJSON.message

                ) {

                    mensagem =

                        xhr.responseJSON.message;

                }


                $('#resultadoTransportes').html(`

                    <div class="alert alert-danger">

                        <i class="fas fa-times-circle"></i>

                        ${mensagem}

                    </div>

                `);

            },


            complete: function() {

                botao.prop('disabled', false);

 
                botao.html(

                    '<i class="fas fa-search"></i> Consultar'

                );

            }

        });

    });


    /*
    |--------------------------------------------------------------------------
    | ATUALIZAÇÃO EM TEMPO REAL - APROVAÇÕES
    |--------------------------------------------------------------------------
    | Não recarrega a página.
    | O Reverb apenas sinaliza uma nova solicitação; a tabela é atualizada
    | buscando novamente o conteúdo do próprio endpoint da tela.
    | O sino/notificações do sistema não é alterado.
    */

    let atualizacaoAprovacoesEmAndamento = false;

    function mostrarNovaSolicitacao(solicitacaoId = null) {

        const badge = $('#badgeNovaSolicitacao');

        badge
            .removeClass('d-none')
            .hide()
            .fadeIn(180)
            .delay(3000)
            .fadeOut(350, function() {
                $(this).addClass('d-none').show();
            });

        const toast = $('#toastNovaSolicitacao');

        if (!toast.length) {
            return;
        }

        let texto = 'Uma nova solicitação foi criada.';

        if (solicitacaoId !== null) {
            texto = 'Solicitação #' + solicitacaoId + ' adicionada à lista.';
        }

        $('#toastNovaTexto').text(texto);

        toast
            .stop(true, true)
            .css('display', 'flex')
            .hide()
            .fadeIn(180)
            .delay(5000)
            .fadeOut(350);
    }


    function atualizarTabelaSolicitacoesTempoReal(solicitacaoId = null) {

        if (atualizacaoAprovacoesEmAndamento) {
            return;
        }

        const tabelaAtual = $('#tabelaSolicitacoes');

        if (!tabelaAtual.length) {
            return;
        }

        atualizacaoAprovacoesEmAndamento = true;

        $.ajax({

            url: window.location.href,

            type: 'GET',

            cache: false,

            success: function(response) {

                const novoTbody = $(response)
                    .find('#tabelaSolicitacoes tbody')
                    .html();

                if (novoTbody === undefined) {
                    return;
                }

                const dataTable = $.fn.DataTable.isDataTable('#tabelaSolicitacoes')
                    ? $('#tabelaSolicitacoes').DataTable()
                    : null;

                if (dataTable) {
                    dataTable.destroy();
                }

                $('#tabelaSolicitacoes tbody').html(novoTbody);

                $('#tabelaSolicitacoes').DataTable({

                    responsive: true,

                    autoWidth: false,

                    order: [
                        [0, 'desc']
                    ],

                    pageLength: 25,

                    lengthMenu: [
                        [10, 25, 50, 100, -1],
                        [10, 25, 50, 100, 'Todos']
                    ],

                    columnDefs: [
                        {
                            targets: [8, 10],
                            searchable: false,
                            orderable: false
                        },
                        {
                            targets: [0],
                            type: 'num'
                        },
                        {
                            targets: [5],
                            type: 'date'
                        }
                    ],

                    search: {
                        smart: true,
                        caseInsensitive: true
                    },

                    language: {
                        url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json",
                        search: "Filtrar:",
                        searchPlaceholder: "Digite para pesquisar..."
                    }
                });

                bindSolicitacaoActions();

                if (solicitacaoId !== null) {

                    const linhaNova = $('#tabelaSolicitacoes tbody tr').filter(function() {
                        return String($(this).find('td').first().text().trim()) === String(solicitacaoId);
                    }).first();

                    if (linhaNova.length) {
                        linhaNova.addClass('nova-solicitacao');
                    }
                }

                mostrarNovaSolicitacao(solicitacaoId);
            },

            error: function(xhr) {
                console.error(
                    'Erro ao atualizar solicitações em tempo real:',
                    xhr.responseText
                );

                // Em caso de erro, a tela continua funcionando normalmente.
                // Não exibimos erro bloqueante nem recarregamos a página.
            },

            complete: function() {

                atualizacaoAprovacoesEmAndamento = false;
            }
        });
    }


    if (window.Echo) {

        window.Echo
            .private('transportes.aprovacoes')
            .listen('.transportes.solicitacao.criada', function(evento) {

                atualizarTabelaSolicitacoesTempoReal(
                    evento && evento.solicitacaoId
                        ? evento.solicitacaoId
                        : null
                );
            });

    } else {

        console.warn(
            'Echo não está disponível para atualização em tempo real das aprovações.'
        );
    }


    $('#fecharToastNovaSolicitacao').on('click', function() {

        $('#toastNovaSolicitacao')
            .stop(true, true)
            .fadeOut(180);

    });


});

</script>

@stop