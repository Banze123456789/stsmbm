@extends('adminlte::page')

@section('title', 'Minhas Solicitações')

@section('content_header')

<div class="solicitacoes-page-header d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-shuttle-van text-primary"></i>

            Minhas Solicitações

        </h1>

        <small class="text-muted">

            Acompanhamento das solicitações de transporte realizadas por você.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.solicitacoes.create') }}"
            class="btn btn-success">

            <i class="fas fa-plus"></i>

            Nova Solicitação

        </a>

    </div>

</div>

@stop


@section('content')

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Minhas Solicitações

        </h3>

    </div>


    <div class="card-body table-responsive">

        <table
            id="tabelaSolicitacoes"
            class="table table-striped table-hover table-bordered">

            <thead>

                <tr>

                    <th width="70">Nº</th>

                    <th>Tipo</th>

                    <th>Unidade</th>

                    <th>Origem</th>

                    <th>Destino</th>

                    <th>Passageiro / Documento</th>

                    <th>Saída</th>

                    <th>Retorno</th>

                    <th>Anexos</th>

                    <th>Status</th>

                    <th width="220">Ações</th>

                </tr>

            </thead>


            <tbody>

            @foreach($solicitacoes as $solicitacao)

                <tr>

                    <td>
                        {{ $solicitacao->id }}
                    </td>



                    <td>

                        <strong>
                            {{ $solicitacao->tipo_servico }}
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


                    <td>
                        {{ $solicitacao->unidade }}
                    </td>


                    <td>

{{ $solicitacao->origem_exibicao }}

                        @if(
                            in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)
                            && isset($solicitacao->paradas)
                            && $solicitacao->paradas->isNotEmpty()
                        )
                            <div class="mt-2">
                                <div class="small font-weight-bold text-muted mb-1">
                                    <i class="fas fa-map-marker-alt text-warning"></i>
                                    Paradas:
                                </div>

                                <ol class="pl-3 mb-0 small">
                                    @foreach($solicitacao->paradas as $parada)
                                        <li class="mb-1">
                                            {{ $parada->unidade ?: ($parada->local ?: '-') }}
                                        </li>
                                    @endforeach
                                </ol>
                            </div>
                        @endif

                    </td>


                    <td>

{{ $solicitacao->destino_exibicao }}

                    </td>


                    <td>

                        @if($solicitacao->tipo_servico_id == 1)

                            {{ $solicitacao->passageiro }}

                        @elseif($solicitacao->tipo_servico_id == 2)

                            {{ $solicitacao->descricao_documento }}

                        @else

                            Remanejamento de Vacinas

                        @endif

                    </td>


                    <td>

                        @if($solicitacao->data_saida)

                            {{ \Carbon\Carbon::parse(
                                $solicitacao->data_saida
                            )->format('d/m/Y') }}

                        @endif

                        @if($solicitacao->hora_saida)

                            às {{ substr(
                                $solicitacao->hora_saida,
                                0,
                                5
                            ) }}

                        @endif

                    </td>


                    <td>

                        @if($solicitacao->necessita_retorno)

                            @if($solicitacao->data_retorno)

                                {{ \Carbon\Carbon::parse(
                                    $solicitacao->data_retorno
                                )->format('d/m/Y') }}

                            @endif

                            @if($solicitacao->hora_retorno)

                                às {{ substr(
                                    $solicitacao->hora_retorno,
                                    0,
                                    5
                                ) }}

                            @endif

                        @else

                            -

                        @endif

                    </td>


                    <td class="text-center">

                        @if((int) ($solicitacao->anexos_count ?? 0) > 0)
                            <button
                                type="button"
                                class="btn btn-sm btn-outline-primary btn-anexos"
                                data-toggle="modal"
                                data-target="#modalAnexos{{ $solicitacao->id }}"
                                title="Visualizar anexos">
                                <i class="fas fa-paperclip"></i>
                                {{ $solicitacao->anexos_count }}
                            </button>
                        @else
                            <span class="text-muted">—</span>
                        @endif

                    </td>


                    <td>

                        @switch($solicitacao->status)

                            @case('PENDENTE')

                                <span class="badge badge-warning">
                                    PENDENTE
                                </span>

                            @break


                            @case('APROVADO')

                                <span class="badge badge-primary">
                                    APROVADO
                                </span>

                            @break


                            @case('AGENDADO')

                                <span class="badge badge-success">
                                    AGENDADO
                                </span>

                            @break


                            @case('REPROVADO')

                                <span class="badge badge-danger">
                                    REPROVADO
                                </span>

                            @break


                            @case('CANCELADO')

                                <span class="badge badge-secondary">
                                    CANCELADO
                                </span>

                            @break


                            @default

                                <span class="badge badge-info">
                                    {{ $solicitacao->status }}
                                </span>

                        @endswitch

                    </td>


                    <td class="text-center">

                        <a
                            href="{{ route(
                                'transportes.solicitacoes.show',
                                $solicitacao->id
                            ) }}"
                            class="btn btn-sm btn-info"
                            title="Visualizar">

                            <i class="fas fa-eye"></i>

                        </a>


                        {{-- =================================================
                             CANCELAR PENDENTE / APROVADO
                        ================================================== --}}

                        @if(
                            in_array(
                                (int) $solicitacao->tipo_servico_id,
                                [
                                    1,
                                    2,
                                    3
                                ]
                            )
                            &&
                            in_array(
                                $solicitacao->status,
                                [
                                    'PENDENTE',
                                    'APROVADO'
                                ]
                            )
                        )

                            <form
                                id="formCancelar{{ $solicitacao->id }}"
                                action="{{ route(
                                    'transportes.solicitacoes.destroy',
                                    $solicitacao->id
                                ) }}"
                                method="POST"
                                class="d-inline">

                                @csrf

                                @method('DELETE')


                                <input
                                    type="hidden"
                                    name="motivo_cancelamento"
                                    id="motivoCancelamento{{ $solicitacao->id }}">


                                <button
                                    type="button"
                                    class="btn btn-sm btn-danger"
                                    title="Cancelar solicitação"
                                    onclick="confirmarCancelamento(
                                        {{ $solicitacao->id }}
                                    )">

                                    <i class="fas fa-ban"></i>

                                </button>

                            </form>

                        @endif


                        @if($solicitacao->status == 'PENDENTE')

                            <a
                                href="{{ route(
                                    'transportes.solicitacoes.edit',
                                    $solicitacao->id
                                ) }}"
                                class="btn btn-sm btn-primary"
                                title="Editar">

                                <i class="fas fa-edit"></i>

                            </a>

                        @endif

                    </td>

                </tr>

                @if((int) ($solicitacao->anexos_count ?? 0) > 0)
                    <div
                        class="modal fade"
                        id="modalAnexos{{ $solicitacao->id }}"
                        tabindex="-1"
                        role="dialog"
                        aria-labelledby="modalAnexosLabel{{ $solicitacao->id }}"
                        aria-hidden="true">

                        <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                            <div class="modal-content">

                                <div class="modal-header bg-primary">
                                    <h5
                                        class="modal-title text-white"
                                        id="modalAnexosLabel{{ $solicitacao->id }}">
                                        <i class="fas fa-paperclip mr-2"></i>
                                        Anexos da solicitação #{{ $solicitacao->id }}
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
                                    <div class="list-group">
                                        @foreach($solicitacao->anexos as $anexo)
                                            <div class="list-group-item">
                                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                                    <div class="mb-2 mb-md-0">
                                                        <div class="font-weight-bold">
                                                            <i class="fas fa-file mr-2 text-primary"></i>
                                                            {{ $anexo->nome_original }}
                                                        </div>

                                                        <small class="text-muted">
                                                            {{ number_format(($anexo->tamanho ?? 0) / 1048576, 2, ',', '.') }} MB
                                                            @if($anexo->mime_type)
                                                                &bull; {{ $anexo->mime_type }}
                                                            @endif
                                                            &bull;
                                                            {{ optional($anexo->created_at)->format('d/m/Y H:i') }}
                                                        </small>
                                                    </div>

                                                    <div class="text-md-right">
                                                        <span class="badge badge-light">
                                                            Arquivo anexado
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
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
                @endif

            @endforeach

            </tbody>

        </table>

    </div>

</div>


<div class="solicitacoes-info alert alert-info">

    <i class="fas fa-info-circle"></i>

    As solicitações canceladas continuam disponíveis no seu histórico.

</div>

@stop


@section('css')

<style>

    /* =========================================================
       MINHAS SOLICITAÇÕES — VISUAL MODERNO E COMPACTO
       Somente apresentação visual.
       ========================================================= */

    .solicitacoes-page-header {
        margin-bottom: 17px;
    }

    .solicitacoes-page-header h1 {
        display: flex;
        align-items: center;
        gap: 10px;
        margin: 0;
        color: #172033;
        font-size: 27px;
        font-weight: 600;
        line-height: 1.15;
    }

    .solicitacoes-page-header h1 i {
        color: #007bff;
        font-size: 29px;
    }

    .solicitacoes-page-header small {
        display: block;
        margin-top: 4px;
        color: #718096;
        font-size: 11px;
    }

    /* Botão Nova Solicitação */
    .solicitacoes-page-header .btn-success {
        border: 0;
        border-radius: 6px;
        padding: 8px 13px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 2px 6px rgba(40, 167, 69, .16);
    }

    /* Card principal */
    .card.card-primary.card-outline {
        margin-bottom: 0;
        border: 1px solid #dfe6ee;
        border-top: 3px solid #007bff;
        border-radius: 8px;
        box-shadow: 0 3px 14px rgba(15, 23, 42, .065);
        overflow: visible;
    }

    .card.card-primary.card-outline .card-header {
        min-height: 47px;
        padding: 12px 16px;
        background: #fff;
        border-bottom: 1px solid #e8edf3;
    }

    .card.card-primary.card-outline .card-title {
        margin: 0;
        color: #172033;
        font-size: 15px;
        font-weight: 700;
    }

    .card.card-primary.card-outline .card-title i {
        margin-right: 6px;
        color: #007bff;
    }

    .card.card-primary.card-outline .card-body {
        padding: 13px 16px 15px;
    }

    /* Tabela */
    #tabelaSolicitacoes {
        margin-top: 0 !important;
        margin-bottom: 0 !important;
        border-collapse: separate;
        border-spacing: 0;
        font-size: 11px;
    }

    #tabelaSolicitacoes thead th {
        padding: 9px 9px;
        color: #243044;
        background: #f3f7fb;
        border-top: 1px solid #e1e8f0;
        border-bottom: 1px solid #dce5ee;
        font-size: 11px;
        font-weight: 700;
        vertical-align: middle;
        white-space: nowrap;
    }

    #tabelaSolicitacoes thead th:first-child {
        border-left: 1px solid #e1e8f0;
        border-radius: 6px 0 0 0;
    }

    #tabelaSolicitacoes thead th:last-child {
        border-right: 1px solid #e1e8f0;
        border-radius: 0 6px 0 0;
    }

    #tabelaSolicitacoes tbody td {
        padding: 9px 9px;
        color: #344054;
        border-color: #e7edf3;
        vertical-align: middle;
        line-height: 1.35;
    }

    #tabelaSolicitacoes tbody tr {
        transition: background-color .12s ease;
    }

    #tabelaSolicitacoes tbody tr:hover {
        background: #f7fbff;
    }

    #tabelaSolicitacoes tbody td strong {
        color: #172033;
        font-size: 11.5px;
    }

    #tabelaSolicitacoes tbody td small {
        font-size: 9.5px;
        line-height: 1.3;
    }

    /* Badge de status */
    #tabelaSolicitacoes .badge {
        padding: 5px 7px;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 700;
        letter-spacing: .1px;
    }

    /* Botões de ação */
    #tabelaSolicitacoes .btn {
        min-width: 31px;
        height: 30px;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 11px;
        box-shadow: none;
    }

    #tabelaSolicitacoes .btn + .btn,
    #tabelaSolicitacoes form + .btn,
    #tabelaSolicitacoes .btn + form {
        margin-left: 3px;
    }

    /* Anexos */
    #tabelaSolicitacoes .btn-anexos {
        min-width: 35px;
        height: 27px;
        padding: 4px 7px;
    }

    /* Paradas */
    #tabelaSolicitacoes ol {
        margin-top: 4px !important;
    }

    #tabelaSolicitacoes ol li {
        color: #64748b;
        font-size: 9.5px;
    }

    #tabelaSolicitacoes .font-weight-bold.text-muted {
        font-size: 9.5px;
    }

    /* DataTables */
    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_length label,
    .dataTables_wrapper .dataTables_filter label {
        margin-bottom: 0;
        color: #475569;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #d4dde7;
        border-radius: 5px;
        font-size: 11px;
        box-shadow: none;
    }

    .dataTables_wrapper .dataTables_length select {
        min-width: 55px;
        padding: 4px 7px;
    }

    .dataTables_wrapper .dataTables_filter input {
        width: 175px;
        margin-left: 5px;
        padding: 5px 9px;
    }

    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
        border-color: #80bdff;
        outline: 0;
        box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10);
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 13px;
        color: #64748b;
        font-size: 10.5px;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 9px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 32px;
        height: 31px;
        padding: 6px 9px !important;
        border: 1px solid #d8e0e9 !important;
        border-radius: 5px !important;
        margin-left: 3px !important;
        background: #fff !important;
        color: #526174 !important;
        font-size: 10.5px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border-color: #007bff !important;
        background: #007bff !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #007bff !important;
        background: #f0f7ff !important;
        color: #007bff !important;
    }

    /* Aviso inferior */
    .solicitacoes-info {
        margin-top: 14px !important;
        margin-bottom: 0;
        padding: 10px 13px;
        border: 1px solid #bde3eb;
        border-radius: 7px;
        background: #eaf9fc;
        color: #176b7b;
        font-size: 11px;
    }

    .solicitacoes-info i {
        margin-right: 5px;
    }

    /* Modal de anexos */
    .modal .modal-content {
        border: 0;
        border-radius: 8px;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .18);
    }

    .modal .modal-header {
        padding: 11px 15px;
        border-radius: 8px 8px 0 0;
    }

    .modal .modal-title {
        font-size: 14px;
    }

    .modal .modal-body {
        padding: 14px;
    }

    .modal .list-group-item {
        padding: 9px 11px;
        font-size: 11px;
    }

    .modal .modal-footer {
        padding: 9px 14px;
    }

    .modal .modal-footer .btn {
        padding: 6px 10px;
        border-radius: 5px;
        font-size: 11px;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {

        .solicitacoes-page-header h1 {
            font-size: 23px;
        }

        .solicitacoes-page-header h1 i {
            font-size: 25px;
        }

        .card.card-primary.card-outline .card-body {
            padding: 10px;
        }

        .dataTables_wrapper .dataTables_filter {
            text-align: left;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: 100%;
            max-width: 240px;
        }

        #tabelaSolicitacoes {
            font-size: 10px;
        }

    }


    /* =========================================================
       PAGINAÇÃO DATATABLES — ALINHAMENTO FINAL
       ========================================================= */

    .dataTables_wrapper .dataTables_paginate {
        display: flex !important;
        align-items: center !important;
        justify-content: flex-end !important;
        gap: 5px !important;
        float: none !important;
        clear: none !important;
        white-space: nowrap !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        box-sizing: border-box !important;
        display: inline-flex !important;
        align-items: center !important;
        justify-content: center !important;
        min-width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 10px !important;
        border: 1px solid #d8e0e9 !important;
        border-radius: 6px !important;
        background: #fff !important;
        background-image: none !important;
        color: #526174 !important;
        font-size: 10.5px !important;
        font-weight: 500 !important;
        line-height: 1 !important;
        text-align: center !important;
        vertical-align: middle !important;
        box-shadow: none !important;
        transform: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        min-width: 34px !important;
        height: 34px !important;
        margin: 0 !important;
        padding: 0 10px !important;
        border: 1px solid #007bff !important;
        border-radius: 6px !important;
        background: #007bff !important;
        background-image: none !important;
        color: #fff !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border: 1px solid #b9cde2 !important;
        background: #f4f8fc !important;
        background-image: none !important;
        color: #007bff !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
    .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
        border: 1px solid #e1e6ec !important;
        background: #fafbfc !important;
        background-image: none !important;
        color: #a0a9b5 !important;
        cursor: default !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
    .dataTables_wrapper .dataTables_paginate .paginate_button.next {
        min-width: 78px !important;
        padding-left: 12px !important;
        padding-right: 12px !important;
    }

    /* Remove qualquer pseudo-elemento/efeito visual herdado */
    .dataTables_wrapper .dataTables_paginate .paginate_button:before,
    .dataTables_wrapper .dataTables_paginate .paginate_button:after {
        display: none !important;
    }

    /* Mantém o bloco de informações e a paginação na mesma linha */
    .dataTables_wrapper .dataTables_info {
        float: left !important;
        padding-top: 9px !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        float: right !important;
        padding-top: 5px !important;
    }

    @media (max-width: 767.98px) {

        .dataTables_wrapper .dataTables_paginate {
            float: none !important;
            justify-content: center !important;
            margin-top: 8px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button {
            height: 32px !important;
            min-width: 32px !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.previous,
        .dataTables_wrapper .dataTables_paginate .paginate_button.next {
            min-width: 72px !important;
        }

    }



/* =========================================================
       PADRÃO NOVO SIS20 — TIPOGRAFIA
       Somente apresentação. Nenhuma regra de negócio/JS foi alterada.
       ========================================================= */
    .solicitacoes-page-header h1 {
        font-size: 24px !important;
    }

    .solicitacoes-page-header small {
        font-size: 12px !important;
    }

    .solicitacoes-page-header .btn,
    #tabelaSolicitacoes .btn {
        font-size: 12px !important;
    }

    #tabelaSolicitacoes {
        font-size: 12.5px !important;
    }

    #tabelaSolicitacoes thead th {
        font-size: 11.5px !important;
    }

    #tabelaSolicitacoes tbody td strong {
        font-size: 12.5px !important;
    }

    #tabelaSolicitacoes tbody td small,
    #tabelaSolicitacoes .small,
    #tabelaSolicitacoes .font-weight-bold.text-muted {
        font-size: 11px !important;
    }

    #tabelaSolicitacoes .badge {
        font-size: 11px !important;
    }

    .dataTables_wrapper {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_filter label,
    .dataTables_wrapper .dataTables_length label {
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        font-size: 11px !important;
    }

    .modal .modal-title {
        font-size: 15px !important;
    }

    .modal .modal-body,
    .modal .list-group-item {
        font-size: 12px !important;
    }

    @media (max-width: 768px) {
        .solicitacoes-page-header h1 {
            font-size: 20px !important;
        }

        #tabelaSolicitacoes {
            font-size: 12.5px !important;
        }
    }

</style>

    @stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function () {

    $('#tabelaSolicitacoes').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [
            [0, 'desc']
        ],

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        },

        columnDefs: [

            {
                targets: 10,
                orderable: false,
                searchable: false
            }

        ]

    });


    @if(session('success'))

        Swal.fire({

            icon: 'success',

            title: 'Sucesso',

            text: @json(session('success')),

            confirmButtonText: 'OK'

        });

    @endif


    @if(session('error'))

        Swal.fire({

            icon: 'error',

            title: 'Atenção',

            text: @json(session('error')),

            confirmButtonText: 'OK'

        });

    @endif

});


function confirmarCancelamento(id)
{

    Swal.fire({

        title: 'Cancelar solicitação?',

        html:
            '<div class="text-left">' +

                '<p class="mb-2">' +
                    '<strong>Informe o motivo do cancelamento:</strong>' +
                '</p>' +

                '<textarea ' +
                    'id="swalMotivoCancelamento" ' +
                    'class="form-control" ' +
                    'rows="5" ' +
                    'maxlength="1000" ' +
                    'placeholder="Digite o motivo do cancelamento..." ' +
                '></textarea>' +

            '</div>',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonColor: '#d33',

        cancelButtonColor: '#6c757d',

        confirmButtonText: 'Sim, cancelar',

        cancelButtonText: 'Voltar',

        focusConfirm: false,

        preConfirm: function () {

            const campo =
                document.getElementById(
                    'swalMotivoCancelamento'
                );

            const motivo =
                campo
                    ? campo.value.trim()
                    : '';


            if (!motivo) {

                Swal.showValidationMessage(
                    'Informe o motivo do cancelamento.'
                );

                return false;

            }


            return motivo;

        }

    }).then(function (result) {

        if (!result.isConfirmed) {

            return;

        }


        document
            .getElementById(
                'motivoCancelamento' + id
            )
            .value = result.value;


        document
            .getElementById(
                'formCancelar' + id
            )
            .submit();

    });

}

</script>

@stop