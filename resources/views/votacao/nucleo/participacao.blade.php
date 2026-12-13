@extends('adminlte::page')

@section('title', 'Relatório de Participação - Núcleo')

@section('content_header')
    <div class="sis20-modern page-title-wrap">
        <span class="page-title-icon"><i class="fas fa-chart-bar"></i></span>
        <div>
            <h1 class="m-0">Relatório de Participação da Votação - Núcleo</h1>
            <small class="text-muted page-subtitle">Consulta e detalhamento da participação na votação</small>
        </div>
    </div>
@stop

@section('content')

<div class="sis20-modern">


    <form method="GET" action="{{ route('votacao.nucleo.relatorio') }}" id="formRelatorio">

        <div class="card report-filter">
            <div class="card-body">
                <div class="filter-heading">
                    <div class="filter-icon"><i class="fas fa-sliders-h"></i></div>
                    <div>
                        <strong>Filtros do relatório</strong>
                        <small>Selecione a unidade e o evento para consultar a participação.</small>
                    </div>
                </div>

                <div class="row">

                    <div class="col-md-5">
                        <label for="idunidade">
                            Unidade
                        </label>

                        <select
                            name="idunidade"
                            id="idunidade"
                            class="form-control"
                        >
                            <option value="">
                                Selecione a unidade
                            </option>

                            @foreach ($unidades as $unidade)
                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ request('idunidade') == $unidade->idunidade ? 'selected' : '' }}
                                >
                                    {{ $unidade->unidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-5">
                        <label for="evento_id">
                            Evento
                        </label>

                        <select
                            name="evento_id"
                            id="evento_id"
                            class="form-control"
                            {{ !$unidadeSelecionada ? 'disabled' : '' }}
                        >
                            <option value="">
                                Selecione o evento
                            </option>

                            @foreach ($eventos as $evento)
                                <option
                                    value="{{ $evento->id }}"
                                    {{ request('evento_id') == $evento->id ? 'selected' : '' }}
                                >
                                    {{ $evento->titulo }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                            id="btnPesquisar"
                        >
                            <i class="fas fa-search"></i>
                            Pesquisar
                        </button>
                    </div>

                </div>

            </div>
        </div>

    </form>

    @if ($eventoSelecionado)

        <div class="row">

            <div class="col-md-3">
                <div class="small-box bg-info metric-box">

                    <div class="inner">
                        <h3>
                            {{ $totalEleitores }}
                        </h3>

                        <p>
                            Eleitores
                        </p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-users"></i>
                    </div>

                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-success metric-box">

                    <div class="inner">
                        <h3>
                            {{ $totalVotos }}
                        </h3>

                        <p>
                            Votaram
                        </p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-check-circle"></i>
                    </div>

                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-danger metric-box">

                    <div class="inner">
                        <h3>
                            {{ $totalNaoVotaram }}
                        </h3>

                        <p>
                            Não votaram
                        </p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-user-times"></i>
                    </div>

                </div>
            </div>

            <div class="col-md-3">
                <div class="small-box bg-warning metric-box">

                    <div class="inner">
                        <h3>
                            {{ $percentual }}%
                        </h3>

                        <p>
                            Participação
                        </p>
                    </div>

                    <div class="icon">
                        <i class="fas fa-chart-line"></i>
                    </div>

                </div>
            </div>

        </div>

        <div class="alert alert-primary selected-event">
            <i class="fas fa-vote-yea"></i>

            Unidade selecionada:

            <strong>
                {{ $unidadeSelecionada->unidade }}
            </strong>

            &nbsp;&nbsp;|&nbsp;&nbsp;

            Evento selecionado:

            <strong>
                {{ $eventoSelecionado->titulo }}
            </strong>
        </div>

        <div class="card">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hospital"></i>
                    Resumo por Unidade
                </h3>
            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-compact">

                        <thead>
                            <tr>
                                <th>
                                    Unidade
                                </th>

                                <th class="text-center">
                                    Total
                                </th>

                                <th class="text-center">
                                    Votaram
                                </th>

                                <th class="text-center">
                                    Não votaram
                                </th>

                                <th class="text-center">
                                    Participação
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($resumoUnidades as $unidade)

                                <tr>

                                    <td>
                                        {{ $unidade['unidade'] }}
                                    </td>

                                    <td class="text-center">
                                        {{ $unidade['total'] }}
                                    </td>

                                    <td class="text-center text-success">
                                        <strong>
                                            {{ $unidade['votaram'] }}
                                        </strong>
                                    </td>

                                    <td class="text-center text-danger">
                                        <strong>
                                            {{ $unidade['nao_votaram'] }}
                                        </strong>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-primary">
                                            {{ $unidade['percentual'] }}%
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Nenhuma informação encontrada.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-user-md"></i>
                    Resumo por CBO
                </h3>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-compact">

                        <thead>
                            <tr>

                                <th>
                                    CBO
                                </th>

                                <th class="text-center">
                                    Total
                                </th>

                                <th class="text-center">
                                    Votaram
                                </th>

                                <th class="text-center">
                                    Não votaram
                                </th>

                                <th class="text-center">
                                    Participação
                                </th>

                            </tr>
                        </thead>

                        <tbody>

                            @forelse ($resumoCbos as $cbo)

                                <tr>

                                    <td>
                                        {{ $cbo['cbo'] }}
                                    </td>

                                    <td class="text-center">
                                        {{ $cbo['total'] }}
                                    </td>

                                    <td class="text-center text-success">
                                        <strong>
                                            {{ $cbo['votaram'] }}
                                        </strong>
                                    </td>

                                    <td class="text-center text-danger">
                                        <strong>
                                            {{ $cbo['nao_votaram'] }}
                                        </strong>
                                    </td>

                                    <td class="text-center">
                                        <span class="badge badge-primary">
                                            {{ $cbo['percentual'] }}%
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="5" class="text-center">
                                        Nenhum CBO encontrado.
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-users"></i>
                    Detalhamento dos Eleitores
                </h3>

            </div>

            <div class="card-body">

                <div class="table-responsive">

                    <table
                        id="tabelaEleitores"
                        class="table table-bordered table-hover table-striped table-compact"
                    >

                        <thead>

                            <tr>

                                <th>
                                    Nome
                                </th>

                                <th>
                                    CPF
                                </th>

                                <th>
                                    Unidade
                                </th>

                                <th>
                                    Conselho de Classe
                                </th>

                                <th>
                                    CBO
                                </th>

                                <th>
                                    Status
                                </th>

                                <th class="text-center">
                                    Dispositivo
                                </th>

                                <th class="text-center">
                                    Sistema
                                </th>

                                <th class="text-center">
                                    Navegador
                                </th>

                                <th class="text-center">
                                    IP
                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach ($participantes as $usuario)

                                <tr>

                                    <td>
                                        {{ $usuario->nome }}
                                    </td>

                                    <td>
                                        {{ $usuario->cpf }}
                                    </td>

                                    <td>
                                        {{ $usuario->unidade }}
                                    </td>

                                    <td>
                                        {{ $usuario->conselho_classe ?? 'Não informado' }}
                                    </td>

                                    <td>
                                        {{ $usuario->cbo ?? 'Sem CBO' }}
                                    </td>

                                    <td>

                                        @if ($usuario->status == 'Votou')

                                            <span class="badge badge-success">
                                                <i class="fas fa-check"></i>
                                                Votou
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                <i class="fas fa-times"></i>
                                                Não votou
                                            </span>

                                        @endif

                                    </td>

                                    <td class="text-center">
                                        @if ($usuario->status == 'Votou')
                                            <span class="device-info device-mobile">
                                                @if ($usuario->dispositivo === 'Celular')
                                                    <i class="fas fa-mobile-alt"></i>
                                                @elseif ($usuario->dispositivo === 'Tablet')
                                                    <i class="fas fa-tablet-alt"></i>
                                                @else
                                                    <i class="fas fa-desktop"></i>
                                                @endif
                                                {{ $usuario->dispositivo ?? '-' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if ($usuario->status == 'Votou')
                                            <span class="device-info">
                                                @if ($usuario->sistema_operacional === 'Android')
                                                    <i class="fab fa-android"></i>
                                                @elseif ($usuario->sistema_operacional === 'iOS')
                                                    <i class="fab fa-apple"></i>
                                                @elseif ($usuario->sistema_operacional === 'Windows')
                                                    <i class="fab fa-windows"></i>
                                                @elseif ($usuario->sistema_operacional === 'Linux')
                                                    <i class="fab fa-linux"></i>
                                                @elseif ($usuario->sistema_operacional === 'macOS')
                                                    <i class="fab fa-apple"></i>
                                                @else
                                                    <i class="fas fa-cog"></i>
                                                @endif
                                                {{ $usuario->sistema_operacional ?? '-' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        @if ($usuario->status == 'Votou')
                                            <span class="device-info">
                                                @if ($usuario->navegador === 'Chrome')
                                                    <i class="fab fa-chrome"></i>
                                                @elseif ($usuario->navegador === 'Edge')
                                                    <i class="fab fa-edge"></i>
                                                @elseif ($usuario->navegador === 'Firefox')
                                                    <i class="fab fa-firefox"></i>
                                                @elseif ($usuario->navegador === 'Safari')
                                                    <i class="fab fa-safari"></i>
                                                @elseif ($usuario->navegador === 'Opera')
                                                    <i class="fab fa-opera"></i>
                                                @else
                                                    <i class="fas fa-globe"></i>
                                                @endif
                                                {{ $usuario->navegador ?? '-' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>

                                    <td class="text-center text-muted">
                                        {{ $usuario->status == 'Votou' ? ($usuario->ip ?? '-') : '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    @endif

</div>
@stop

@section('css')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

    <style>
        .sis20-modern {
            font-size: 12px;
            color: #334155;
        }

        .sis20-modern .page-title-wrap {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 12px;
        }

        .sis20-modern .page-title-icon {
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(0,123,255,.09);
            color: #007bff;
            font-size: 17px;
            flex: 0 0 auto;
        }

        .sis20-modern .page-title-wrap h1 {
            font-size: 24px !important;
            line-height: 1.2;
            font-weight: 700;
            margin: 0 !important;
            color: #172033;
        }

        .sis20-modern .page-subtitle {
            display: block;
            font-size: 12px;
            line-height: 1.35;
            color: #64748b;
            margin-top: 2px;
        }

        .sis20-modern .card {
            border: 1px solid #e5e9ef;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(15,23,42,.045);
            overflow: hidden;
        }

        .sis20-modern .card + .card {
            margin-top: 12px;
        }

        .sis20-modern .card-header {
            background: #fff;
            border-bottom: 1px solid #edf0f3;
            padding: 10px 13px;
        }

        .sis20-modern .card-title {
            font-size: 15px !important;
            font-weight: 700;
            margin: 0;
            color: #263247;
        }

        .sis20-modern .card-title i {
            font-size: 13px;
            margin-right: 4px;
        }

        .sis20-modern .card-body {
            padding: 13px;
        }

        .sis20-modern .report-filter {
            margin-bottom: 12px;
        }

        .sis20-modern .filter-heading {
            display: flex;
            align-items: center;
            gap: 9px;
            margin-bottom: 11px;
        }

        .sis20-modern .filter-icon {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #eef5ff;
            color: #007bff;
            flex: 0 0 auto;
        }

        .sis20-modern .filter-heading strong {
            display: block;
            font-size: 13px;
            line-height: 1.25;
            color: #263247;
        }

        .sis20-modern .filter-heading small {
            display: block;
            font-size: 11px;
            color: #64748b;
            margin-top: 1px;
        }

        .sis20-modern label {
            font-size: 12px;
            font-weight: 700;
            margin-bottom: 4px;
            color: #475569;
        }

        .sis20-modern .form-control,
        .sis20-modern select {
            font-size: 12px;
            min-height: 35px;
            height: 35px;
            border-radius: 6px;
            border-color: #d9e0e8;
        }

        .sis20-modern .btn {
            font-size: 12px;
            font-weight: 700;
            line-height: 1.25;
            border-radius: 6px;
            padding: 7px 11px;
        }

        .sis20-modern .btn i {
            font-size: 12px;
        }

        .sis20-modern .metric-box {
            min-height: 82px;
            border-radius: 9px;
            box-shadow: 0 2px 9px rgba(15,23,42,.05);
            margin-bottom: 12px;
            overflow: hidden;
        }

        .sis20-modern .metric-box .inner {
            padding: 12px 13px;
        }

        .sis20-modern .metric-box h3 {
            font-size: 24px;
            line-height: 1;
            font-weight: 700;
            margin: 0 0 5px;
        }

        .sis20-modern .metric-box p {
            font-size: 11px;
            margin: 0;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .2px;
        }

        .sis20-modern .metric-box .icon {
            top: 12px;
            right: 12px;
        }

        .sis20-modern .metric-box .icon i {
            font-size: 31px;
        }

        .sis20-modern .selected-event {
            font-size: 12px;
            padding: 8px 10px;
            border-radius: 7px;
            margin-bottom: 12px;
            border-left-width: 4px;
        }

        .sis20-modern .selected-event i {
            margin-right: 4px;
        }

        .sis20-modern .table-responsive {
            border-radius: 6px;
        }

        .sis20-modern .table-compact {
            font-size: 12px;
            margin-bottom: 0;
        }

        .sis20-modern .table-compact thead th {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .12px;
            color: #526071;
            background: #f7f9fc;
            border-bottom: 1px solid #dfe5ec;
            padding: 8px 9px;
            white-space: nowrap;
        }

        .sis20-modern .table-compact tbody td {
            padding: 7px 9px;
            vertical-align: middle;
            border-top-color: #eef1f5;
        }

        .sis20-modern .table-hover tbody tr:hover {
            background: #f8fbff;
        }

        .sis20-modern .badge {
            font-size: 11px;
            font-weight: 700;
            border-radius: 12px;
            padding: 4px 8px;
        }

        .sis20-modern .device-info {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 4px;
            white-space: nowrap;
            font-size: 11px;
            font-weight: 600;
            color: #475569;
        }

        .sis20-modern .device-info i {
            font-size: 12px;
        }

        .sis20-modern #tabelaEleitores th:nth-child(n+6),
        .sis20-modern #tabelaEleitores td:nth-child(n+6) {
            white-space: nowrap;
        }

        .sis20-modern .dataTables_wrapper {
            font-size: 11px;
            padding-top: 4px;
        }

        .sis20-modern .dataTables_wrapper .dataTables_info,
        .sis20-modern .dataTables_wrapper .dataTables_paginate,
        .sis20-modern .dataTables_wrapper .dataTables_length,
        .sis20-modern .dataTables_wrapper .dataTables_filter {
            font-size: 11px;
        }

        .sis20-modern .dataTables_wrapper .dataTables_filter input,
        .sis20-modern .dataTables_wrapper .dataTables_length select {
            height: 30px;
            font-size: 11px;
            border-radius: 5px;
            border-color: #d9e0e8;
        }

        .sis20-modern .dataTables_wrapper .dataTables_filter input {
            margin-left: 5px;
        }

        .sis20-modern .dt-buttons {
            padding: 5px 0 6px;
        }

        .sis20-modern .dt-buttons .btn {
            font-size: 11px;
            padding: 5px 8px;
            border-radius: 5px;
            margin-right: 3px;
        }

        .sis20-modern .dt-buttons .btn i {
            font-size: 11px;
            margin-right: 3px;
        }

        .sis20-modern .dataTables_wrapper .pagination {
            margin-top: 4px !important;
        }

        .sis20-modern .dataTables_wrapper .page-link {
            font-size: 11px;
            padding: 4px 8px;
        }

        @media (max-width: 767.98px) {
            .sis20-modern .page-title-wrap {
                align-items: flex-start;
            }

            .sis20-modern .page-title-wrap h1 {
                font-size: 21px !important;
            }

            .sis20-modern .card-body {
                padding: 11px;
            }

            .sis20-modern .metric-box {
                min-height: 76px;
            }

            .sis20-modern .table-compact thead th,
            .sis20-modern .table-compact tbody td {
                padding: 6px 7px;
            }

            .sis20-modern .dt-buttons {
                padding-top: 4px;
            }
        }
    </style>

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>

    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>

    <script>
        $(document).ready(function() {

            $('#idunidade').on('change', function() {

                const idunidade = $(this).val();
                const $evento = $('#evento_id');

                $evento.empty();

                $evento.append(
                    '<option value="">Carregando eventos...</option>'
                );

                $evento.prop('disabled', true);

                if (!idunidade) {

                    $evento.empty();

                    $evento.append(
                        '<option value="">Selecione o evento</option>'
                    );

                    return;
                }

                const url = "{{ route('votacao.nucleo.eventos', ['idunidade' => '__ID__']) }}"
                    .replace('__ID__', idunidade);

                $.ajax({
                    url: url,
                    type: 'GET',
                    dataType: 'json',

                    success: function(eventos) {

                        $evento.empty();

                        $evento.append(
                            '<option value="">Selecione o evento</option>'
                        );

                        if (eventos.length === 0) {

                            $evento.append(
                                '<option value="">Nenhum evento encontrado</option>'
                            );

                            $evento.prop('disabled', true);

                            return;
                        }

                        $.each(eventos, function(index, evento) {

                            $evento.append(
                                $('<option>', {
                                    value: evento.id,
                                    text: evento.titulo
                                })
                            );

                        });

                        $evento.prop('disabled', false);

                    },

                    error: function() {

                        $evento.empty();

                        $evento.append(
                            '<option value="">Erro ao carregar eventos</option>'
                        );

                        $evento.prop('disabled', true);

                        Swal.fire({
                            icon: 'error',
                            title: 'Erro',
                            text: 'Não foi possível carregar os eventos da unidade.'
                        });

                    }

                });

            });

            $('#tabelaEleitores').DataTable({

                language: {
                    url: "//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json"
                },

                pageLength: 25,

                lengthMenu: [
                    [25, 50, 100, -1],
                    [25, 50, 100, "Todos"]
                ],

                order: [
                    [0, 'asc']
                ],

                dom:
                    "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +
                    "<'row'<'col-sm-12'tr>>" +
                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",

                buttons: [

                    {
                        extend: 'excelHtml5',
                        text: '<i class="fas fa-file-excel"></i> Excel',
                        className: 'btn btn-success btn-sm'
                    },

                    {
                        extend: 'pdfHtml5',
                        text: '<i class="fas fa-file-pdf"></i> PDF',
                        className: 'btn btn-danger btn-sm',
                        orientation: 'landscape',
                        pageSize: 'A4'
                    },

                    {
                        extend: 'print',
                        text: '<i class="fas fa-print"></i> Imprimir',
                        className: 'btn btn-secondary btn-sm'
                    }

                ]

            });

        });
    </script>

@stop