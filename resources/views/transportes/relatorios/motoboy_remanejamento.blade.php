@extends('adminlte::page')

@section('title', 'Relatório de Motoboy e Remanejamento')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-motorcycle text-primary"></i>

            Relatório de Motoboy e Remanejamento

        </h1>

        <small class="text-muted">

            Consolidado por unidade de destino

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <button
            type="button"
            class="btn btn-outline-success mr-2"
            onclick="exportarExcel()"
        >

            <i class="fas fa-file-excel"></i>

            Excel

        </button>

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

<div class="alert alert-info">

    <i class="fas fa-info-circle mr-1"></i>

    <strong>Informação:</strong>

    este relatório contempla exclusivamente as solicitações de
    <strong>Motoboy</strong> e
    <strong>Remanejamento</strong>.

    As solicitações de
    <strong>Transporte de Passageiros</strong>
    não fazem parte deste relatório.

</div>


<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtros do Relatório

        </h3>

    </div>


    <form
        method="GET"
        action="{{ route('transportes.relatorios.motoboy.remanejamento') }}"
    >

        <div class="card-body">

            <div class="row">

                {{-- TIPO DE SERVIÇO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="tipo_servico">

                            <i class="fas fa-list"></i>

                            Tipo de serviço

                        </label>

                        <select
                            name="tipo_servico"
                            id="tipo_servico"
                            class="form-control"
                        >

                            <option value="">

                                Todos

                            </option>

                            <option
                                value="2"
                                {{ (string) $tipo === '2' ? 'selected' : '' }}
                            >

                                Motoboy

                            </option>

                            <option
                                value="3"
                                {{ (string) $tipo === '3' ? 'selected' : '' }}
                            >

                                Remanejamento

                            </option>

                        </select>

                    </div>

                </div>


                {{-- MÊS --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="mes">

                            <i class="far fa-calendar-alt"></i>

                            Mês

                        </label>

                        <select
                            name="mes"
                            id="mes"
                            class="form-control"
                        >

                            @forelse($mesesDisponiveis as $mesOpcao)

                                <option
                                    value="{{ $mesOpcao }}"
                                    {{ (int) $mes === (int) $mesOpcao ? 'selected' : '' }}
                                >

                                    @switch((int) $mesOpcao)
                                        @case(1) Janeiro @break
                                        @case(2) Fevereiro @break
                                        @case(3) Março @break
                                        @case(4) Abril @break
                                        @case(5) Maio @break
                                        @case(6) Junho @break
                                        @case(7) Julho @break
                                        @case(8) Agosto @break
                                        @case(9) Setembro @break
                                        @case(10) Outubro @break
                                        @case(11) Novembro @break
                                        @case(12) Dezembro @break
                                    @endswitch

                                </option>

                            @empty

                                <option value="">
                                    Nenhum mês com agendamento
                                </option>

                            @endforelse

                        </select>

                    </div>

                </div>


                {{-- ANO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="ano">

                            <i class="far fa-calendar"></i>

                            Ano

                        </label>

                        <select
                            name="ano"
                            id="ano"
                            class="form-control"
                        >

                            @forelse($anos as $anoOpcao)

                                <option
                                    value="{{ $anoOpcao }}"
                                    {{ (int) $ano === (int) $anoOpcao ? 'selected' : '' }}
                                >

                                    {{ $anoOpcao }}

                                </option>

                            @empty

                                <option value="">
                                    Nenhum ano com agendamento
                                </option>

                            @endforelse

                        </select>

                    </div>

                </div>


                {{-- UNIDADE DE DESTINO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="unidade_destino_id">

                            <i class="fas fa-hospital"></i>

                            Unidade de destino

                        </label>

                        <select
                            name="unidade_destino_id"
                            id="unidade_destino_id"
                            class="form-control"
                        >

                            <option value="">

                                Todas as unidades

                            </option>

                            @foreach($unidades as $unidade)

                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ (string) $unidadeDestinoId === (string) $unidade->idunidade ? 'selected' : '' }}
                                >

                                    {{ $unidade->unidade }}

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

                    Pesquisar

                </button>


                <a
                    href="{{ route('transportes.relatorios.motoboy.remanejamento') }}"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-eraser"></i>

                    Limpar filtros

                </a>

            </div>

        </div>

    </form>

</div>


<div class="alert alert-light border">

    <div class="d-flex align-items-center">

        <i class="fas fa-calendar-check text-primary mr-2"></i>

        <div>

            <strong>Período:</strong>

            {{ $mes }}/{{ $ano }}

            &nbsp; | &nbsp;

            <strong>Tipo:</strong>

            {{ $tipoDescricao }}

            &nbsp; | &nbsp;

            <strong>Destino:</strong>

            {{ $unidadeDescricao }}

        </div>

    </div>

</div>


<div class="row">

    <div class="col-12 col-md-4">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>

                    {{ $totalGeral }}

                </h3>

                <p>

                    Total de solicitações

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-route"></i>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>

                    {{ $resultados->count() }}

                </h3>

                <p>

                    Unidades de destino

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-hospital"></i>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>

                    {{ sprintf('%02d/%04d', $mes, $ano) }}

                </h3>

                <p>

                    Competência

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-calendar-alt"></i>

            </div>

        </div>

    </div>

</div>


<div class="card card-success card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-hospital"></i>

            Consolidado por Unidade de Destino

        </h3>


        <div class="card-tools">

            <span class="badge badge-success">

                {{ $resultados->count() }} unidades

            </span>

        </div>

    </div>


    <div class="card-body p-0">

        @if($resultados->count() > 0)

            <div class="table-responsive">

                <table
                    class="table table-hover table-striped mb-0"
                    id="tabelaRelatorio"
                >

                    <thead>

                        <tr>

                            <th style="width: 70px;">

                                #

                            </th>

                            <th>

                                Nome da unidade destino

                            </th>

                            <th class="text-center">

                                Total naquele mês

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($resultados as $index => $item)

                            <tr>

                                <td>

                                    {{ $index + 1 }}

                                </td>

                                <td>

                                    <i class="fas fa-hospital text-primary mr-1"></i>

                                    <strong>

                                        {{ $item->unidade }}

                                    </strong>

                                </td>

                                <td class="text-center">

                                    <span class="badge badge-info badge-lg">

                                        {{ $item->total }}

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    <tfoot>

                        <tr>

                            <th colspan="2" class="text-right">

                                TOTAL GERAL

                            </th>

                            <th class="text-center">

                                <span class="badge badge-success badge-lg">

                                    {{ $totalGeral }}

                                </span>

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        @else

            <div class="text-center text-muted p-5">

                <i class="fas fa-search fa-2x mb-3"></i>

                <h5>

                    Nenhum registro encontrado

                </h5>

                <p class="mb-0">

                    Não existem solicitações de Motoboy ou Remanejamento
                    com unidade de destino para os filtros informados.

                </p>

            </div>

        @endif

    </div>

</div>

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
        --sis20-green-dark: #15803d;
        --sis20-cyan: #06b6d4;
    }

    /* =========================================================
       CABEÇALHO
       ========================================================= */
    .content-header {
        padding: 12px 0 10px;
        position: relative;
    }

    .content-header h1 {
        color: var(--sis20-dark);
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        margin: 0;
        letter-spacing: -.3px;
    }

    .content-header h1 i {
        font-size: 21px;
        margin-right: 5px;
        color: var(--sis20-blue);
    }

    .content-header .text-muted {
        display: block;
        color: var(--sis20-muted) !important;
        font-size: 12px;
        line-height: 1.4;
        margin-top: 3px;
    }

    .content-header > div > .mt-3 {
        margin-top: 0 !important;
    }

    .content-header .btn {
        margin-top: 1px;
    }

    /* =========================================================
       CONTEÚDO
       ========================================================= */
    .content {
        color: var(--sis20-text);
        font-size: 12.5px;
    }

    .content > .alert {
        margin-bottom: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.45;
        border-left-width: 3px;
    }

    /* =========================================================
       CARDS GERAIS
       ========================================================= */
    .card {
        position: relative;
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

    .card.card-success.card-outline {
        border-top: 3px solid var(--sis20-green);
    }

    .card-header {
        min-height: 48px;
        padding: 10px 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background:
            linear-gradient(135deg, rgba(248, 250, 252, .98), #fff 65%);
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

    .card-header .card-tools {
        margin-left: 10px;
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
       FILTROS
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
        background-color: #fff;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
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

    .btn-outline-success,
    .btn-outline-secondary {
        background: #fff;
    }

    /* =========================================================
       RESUMO
       ========================================================= */
    .alert-light {
        color: var(--sis20-text);
        background: #fff;
        border: 1px solid var(--sis20-border) !important;
        border-left: 3px solid var(--sis20-blue) !important;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .03);
    }

    .alert-light strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    /* =========================================================
       KPI — CARDS FUTURISTAS
       ========================================================= */
    .row > .col-12.col-md-4 .small-box {
        position: relative;
        min-height: 112px;
        margin-bottom: 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 12px;
        overflow: hidden;
        box-shadow:
            0 7px 20px rgba(15, 23, 42, .12),
            inset 0 1px 0 rgba(255, 255, 255, .20);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .row > .col-12.col-md-4 .small-box::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: -55px;
        top: -70px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        pointer-events: none;
    }

    .row > .col-12.col-md-4 .small-box::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgba(255, 255, 255, .28);
        pointer-events: none;
    }

    .row > .col-12.col-md-4 .small-box:hover {
        transform: translateY(-3px);
        box-shadow:
            0 11px 26px rgba(15, 23, 42, .17),
            inset 0 1px 0 rgba(255, 255, 255, .24);
    }

    .row > .col-12.col-md-4:nth-child(1) .small-box {
        background: linear-gradient(135deg, #0ea5b7 0%, #0891b2 55%, #087f9d 100%) !important;
    }

    .row > .col-12.col-md-4:nth-child(2) .small-box {
        background: linear-gradient(135deg, #22a447 0%, #16a34a 55%, #15803d 100%) !important;
    }

    .row > .col-12.col-md-4:nth-child(3) .small-box {
        background: linear-gradient(135deg, #147df5 0%, #0d6efd 55%, #0758c9 100%) !important;
    }

    .row > .col-12.col-md-4 .small-box .inner {
        position: relative;
        z-index: 2;
        padding: 16px 17px;
    }

    .row > .col-12.col-md-4 .small-box h3 {
        position: relative;
        z-index: 2;
        font-size: 28px;
        font-weight: 800;
        line-height: 1.1;
        margin: 0 0 6px;
        letter-spacing: -.5px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .10);
    }

    .row > .col-12.col-md-4 .small-box p {
        position: relative;
        z-index: 2;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: .25px;
        opacity: .96;
    }

    .row > .col-12.col-md-4 .small-box .icon {
        top: 13px;
        right: 16px;
        z-index: 1;
        opacity: .20;
        transition: transform .2s ease, opacity .2s ease;
    }

    .row > .col-12.col-md-4 .small-box .icon i {
        font-size: 56px;
    }

    .row > .col-12.col-md-4 .small-box:hover .icon {
        opacity: .27;
        transform: scale(1.08) rotate(-3deg);
    }

    /* =========================================================
       BADGES
       ========================================================= */
    .badge {
        font-size: 11px;
        font-weight: 700;
        line-height: 1.25;
        padding: 4px 7px;
        border-radius: 5px;
    }

    .badge-lg {
        font-size: 11px;
        padding: 5px 8px;
    }

    /* =========================================================
       TABELA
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

    .table tbody tr {
        transition: background-color .12s ease, box-shadow .12s ease;
    }

    .table-hover tbody tr:hover {
        background: #f4f8fc;
        box-shadow: inset 3px 0 0 rgba(13, 110, 253, .55);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(248, 250, 252, .72);
    }

    .table tbody td strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    .table tbody td .fa-hospital {
        color: var(--sis20-blue);
        font-size: 11px;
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
       IMPRESSÃO
       ========================================================= */
    @media print {
        .main-sidebar,
        .main-header,
        .content-header,
        .card-footer,
        .btn,
        .card-tools {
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

        .small-box {
            border: 1px solid #ddd;
            box-shadow: none !important;
        }
    }

    /* =========================================================
       TABLET
       ========================================================= */
    @media (max-width: 991.98px) {
        .content-header h1 {
            font-size: 22px;
        }

        .card-body {
            padding: 11px;
        }

        .row > .col-12.col-md-4 .small-box .inner {
            padding: 14px;
        }

        .row > .col-12.col-md-4 .small-box h3 {
            font-size: 25px;
        }
    }

    /* =========================================================
       CELULAR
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

        .card-footer .btn:last-child {
            margin-bottom: 0 !important;
        }

        .form-group {
            margin-bottom: 8px;
        }

        .row > .col-12.col-md-4 .small-box {
            min-height: 94px;
            border-radius: 10px;
        }

        .row > .col-12.col-md-4 .small-box .inner {
            padding: 13px;
        }

        .row > .col-12.col-md-4 .small-box h3 {
            font-size: 23px;
        }

        .row > .col-12.col-md-4 .small-box p {
            font-size: 10.5px;
        }

        .row > .col-12.col-md-4 .small-box .icon i {
            font-size: 48px;
        }

        .table {
            min-width: 560px;
            font-size: 12px;
        }

        .table thead th {
            font-size: 11px;
        }

        .table tbody td {
            padding: 7px 8px;
        }
    }
</style>
@stop

@section('js')
<script>
    function exportarExcel() {

        const tabela = document.getElementById('tabelaRelatorio');

        if (!tabela) {
            return;
        }

        const clone = tabela.cloneNode(true);

        const linhas = clone.querySelectorAll('tr');

        linhas.forEach(function (linha) {

            const celulas = linha.querySelectorAll('th, td');

            celulas.forEach(function (celula) {

                celula.innerHTML = celula.innerText;

            });

        });

        const html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">

            <head>
                <meta charset="UTF-8">
            </head>

            <body>

                <h3>Relatório de Motoboy e Remanejamento</h3>

                <p>
                    Período: {{ $mes }}/{{ $ano }}
                    |
                    Tipo: {{ $tipoDescricao }}
                    |
                    Destino: {{ $unidadeDescricao }}
                </p>

                ${clone.outerHTML}

            </body>

            </html>
        `;

        const blob = new Blob(
            ['\ufeff' + html],
            {
                type: 'application/vnd.ms-excel;charset=utf-8;'
            }
        );

        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');

        link.href = url;

        link.download =
            'relatorio_motoboy_remanejamento_' +
            '{{ sprintf("%02d", $mes) }}_' +
            '{{ $ano }}.xls';

        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);

        URL.revokeObjectURL(url);
    }
</script>
@stop