@extends('adminlte::page')

@section('title', 'Fila Geral')

@section('content_header')

<div class="fila-header d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <div class="fila-title">
            <i class="fas fa-users"></i>
            Fila Geral
        </div>
        <div class="fila-subtitle">
            Acompanhamento dos atendimentos do dia
        </div>
    </div>

    <a href="{{ url('/painel-central') }}" class="btn btn-secondary btn-sm fila-btn-voltar">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>
</div>

@stop


@section('content')

<div class="container-fluid fila-page">

    @php
        $filaGeral = collect($dados ?? []);
        $totalFila = $filaGeral->count();
        $totalAguardando = $filaGeral->where('status', 'AGUARDANDO')->count();
        $totalChamados = $filaGeral->where('status', 'CHAMADO')->count();
        $totalFinalizados = $filaGeral->where('status', 'FINALIZADO')->count();
    @endphp

    <div class="row fila-kpis">

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fila-kpi kpi-total">
                <div class="fila-kpi-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="fila-kpi-info">
                    <span>Total na fila</span>
                    <strong>{{ $totalFila }}</strong>
                    <small>atendimentos do dia</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fila-kpi kpi-waiting">
                <div class="fila-kpi-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="fila-kpi-info">
                    <span>Aguardando</span>
                    <strong>{{ $totalAguardando }}</strong>
                    <small>aguardando atendimento</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fila-kpi kpi-called">
                <div class="fila-kpi-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="fila-kpi-info">
                    <span>Chamados</span>
                    <strong>{{ $totalChamados }}</strong>
                    <small>em atendimento</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="fila-kpi kpi-finished">
                <div class="fila-kpi-icon">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div class="fila-kpi-info">
                    <span>Finalizados</span>
                    <strong>{{ $totalFinalizados }}</strong>
                    <small>atendimentos concluídos</small>
                </div>
            </div>
        </div>

    </div>

    <div class="card fila-card">

        <div class="card-header fila-card-header">

            <div class="fila-card-title">
                <span class="fila-icon">
                    <i class="fas fa-list"></i>
                </span>

                <div>
                    <div class="title">
                        Fila do Dia
                    </div>

                    <div class="subtitle">
                        Pacientes e situação dos atendimentos
                    </div>
                </div>
            </div>

            <div class="fila-card-meta">
                <i class="fas fa-layer-group"></i>
                {{ $totalFila }} registro{{ $totalFila == 1 ? '' : 's' }}
            </div>

        </div>


        <div class="card-body fila-card-body">

            <div class="table-responsive fila-table-wrapper">

                <table id="table-fila"
                       class="table table-hover fila-table nowrap"
                       style="width:100%">

                    <thead>

                        <tr>

                            <th>
                                <i class="fas fa-user"></i>
                                Paciente
                            </th>

                            <th>
                                <i class="fas fa-building"></i>
                                Setor
                            </th>

                            <th>
                                <i class="fas fa-circle"></i>
                                Status
                            </th>

                            <th>
                                <i class="fas fa-user-md"></i>
                                Profissional
                            </th>

                            <th>
                                <i class="far fa-clock"></i>
                                Entrada
                            </th>

                            <th>
                                <i class="fas fa-check"></i>
                                Finalizado
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                    @foreach($dados as $item)

                        <tr>

                            <td>
                                <div class="paciente-cell">
                                    <span class="paciente-icon">
                                        <i class="fas fa-user"></i>
                                    </span>

                                    <span class="paciente-nome">
                                        {{ $item->paciente }}
                                    </span>
                                </div>
                            </td>


                            <td>
                                <span class="setor-cell">
                                    {{ $item->setor }}
                                </span>
                            </td>


                            <td>

                                @if($item->status == 'AGUARDANDO')

                                    <span class="status-badge status-aguardando">
                                        <span class="status-dot"></span>
                                        Aguardando
                                    </span>


                                @elseif($item->status == 'CHAMADO')

                                    <span class="status-badge status-chamado">
                                        <span class="status-dot"></span>
                                        Chamado
                                    </span>


                                @elseif($item->status == 'FINALIZADO')

                                    <span class="status-badge status-finalizado">
                                        <span class="status-dot"></span>
                                        Finalizado
                                    </span>


                                @else

                                    <span class="status-badge status-outro">
                                        <span class="status-dot"></span>
                                        {{ $item->status }}
                                    </span>


                                @endif

                            </td>


                            <td>
                                <span class="profissional-cell">
                                    <i class="fas fa-user-md"></i>
                                    {{ $item->profissional ?? '-' }}
                                </span>
                            </td>


                            <td>
                                <span class="data-cell">
                                    <i class="far fa-clock"></i>
                                    {{ \Carbon\Carbon::parse($item->entrada)->format('d/m/Y H:i') }}
                                </span>
                            </td>


                            <td>

                                @if($item->fim_atendimento)

                                    <span class="data-cell finalizado-data">
                                        <i class="fas fa-check-circle"></i>
                                        {{ \Carbon\Carbon::parse($item->fim_atendimento)->format('d/m/Y H:i') }}
                                    </span>

                                @else

                                    <span class="sem-data">
                                        —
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

</div>


@endsection



@section('css')

<style>

/* ================================
   CABEÇALHO
================================ */

.fila-header {
    margin-bottom: 14px;
}

.fila-title {
    font-size: 24px;
    font-weight: 700;
    color: #343a40;
    line-height: 1.2;
}

.fila-title i {
    margin-right: 8px;
    color: #007bff;
}

.fila-subtitle {
    margin-top: 4px;
    color: #6c757d;
    font-size: 13px;
}

.fila-btn-voltar {
    border-radius: 7px;
    padding: 7px 12px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.fila-btn-voltar i {
    margin-right: 5px;
}


/* ================================
   CARD PRINCIPAL
================================ */

.fila-card {
    border: 0;
    border-radius: 10px;
    box-shadow: 0 3px 14px rgba(0, 0, 0, 0.07);
    overflow: hidden;
    margin-bottom: 20px;
}

.fila-card-header {
    min-height: 66px;
    padding: 12px 18px;
    background: #ffffff;
    border-bottom: 1px solid #e9ecef;
    display: flex;
    align-items: center;
}

.fila-card-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.fila-icon {
    width: 38px;
    height: 38px;
    border-radius: 9px;
    background: #eaf3ff;
    color: #007bff;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.fila-card-title .title {
    color: #343a40;
    font-size: 16px;
    font-weight: 700;
    line-height: 1.2;
}

.fila-card-title .subtitle {
    color: #8a939c;
    font-size: 12px;
    margin-top: 3px;
}

.fila-card-body {
    padding: 14px 16px 16px;
}


/* ================================
   TABELA
================================ */

.fila-table-wrapper {
    border: 1px solid #e9ecef;
    border-radius: 8px;
    overflow-x: auto;
}

.fila-table {
    margin: 0 !important;
    font-size: 13px;
    color: #495057;
}

.fila-table thead th {
    background: #f8f9fa;
    color: #495057;
    border-top: 0 !important;
    border-bottom: 1px solid #dee2e6 !important;
    padding: 10px 12px !important;
    font-size: 11px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: .25px;
    white-space: nowrap;
}

.fila-table thead th i {
    color: #7b8794;
    margin-right: 5px;
    font-size: 10px;
}

.fila-table tbody td {
    padding: 9px 12px !important;
    vertical-align: middle !important;
    border-top: 1px solid #f0f1f3 !important;
    white-space: nowrap;
}

.fila-table tbody tr {
    transition: background-color .15s ease;
}

.fila-table tbody tr:hover {
    background-color: #f8fbff;
}


/* ================================
   PACIENTE
================================ */

.paciente-cell {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 190px;
}

.paciente-icon {
    width: 29px;
    height: 29px;
    border-radius: 50%;
    background: #f0f4f8;
    color: #6c757d;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
    font-size: 11px;
}

.paciente-nome {
    font-weight: 600;
    color: #343a40;
}

.setor-cell {
    color: #495057;
    font-weight: 500;
}


/* ================================
   PROFISSIONAL / DATAS
================================ */

.profissional-cell,
.data-cell {
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.profissional-cell i,
.data-cell i {
    color: #8a939c;
    font-size: 11px;
}

.finalizado-data i {
    color: #28a745;
}

.sem-data {
    color: #adb5bd;
    font-weight: 600;
}


/* ================================
   STATUS
================================ */

.status-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 4px 9px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    display: inline-block;
}

.status-aguardando {
    background: #fff4d6;
    color: #9a6700;
}

.status-aguardando .status-dot {
    background: #f0ad00;
}

.status-chamado {
    background: #e8f1ff;
    color: #1769aa;
}

.status-chamado .status-dot {
    background: #007bff;
}

.status-finalizado {
    background: #e7f7ed;
    color: #218838;
}

.status-finalizado .status-dot {
    background: #28a745;
}

.status-outro {
    background: #eef0f2;
    color: #5f6871;
}

.status-outro .status-dot {
    background: #6c757d;
}


/* ================================
   DATATABLES
================================ */

.dataTables_wrapper {
    padding-top: 0;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 10px;
}

.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label {
    font-size: 12px;
    color: #6c757d;
    font-weight: 500;
}

.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select {
    border: 1px solid #dfe3e8;
    border-radius: 6px;
    min-height: 32px;
    box-shadow: none;
    font-size: 12px;
}

.dataTables_wrapper .dataTables_filter input {
    margin-left: 6px;
    padding: 4px 9px;
}

.dataTables_wrapper .dataTables_length select {
    margin: 0 4px;
    padding: 3px 25px 3px 7px;
}

.dataTables_wrapper .dataTables_filter input:focus,
.dataTables_wrapper .dataTables_length select:focus {
    border-color: #80bdff;
    outline: 0;
    box-shadow: 0 0 0 .1rem rgba(0, 123, 255, .12);
}

.dataTables_wrapper .dataTables_info {
    font-size: 11px;
    color: #7b8794;
    padding-top: 12px;
}

.dataTables_wrapper .dataTables_paginate {
    padding-top: 8px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    font-size: 11px !important;
    padding: 4px 8px !important;
    border-radius: 5px !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    border-color: #007bff !important;
    color: #fff !important;
}


/* ================================
   DASHBOARD / KPIs
================================ */

.fila-kpis {
    margin-left: -7px;
    margin-right: -7px;
    margin-bottom: 14px;
}

.fila-kpis > [class*="col-"] {
    padding-left: 7px;
    padding-right: 7px;
    margin-bottom: 12px;
}

.fila-kpi {
    min-height: 102px;
    height: 100%;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 15px;
    border-radius: 13px;
    border: 1px solid #e5ebf2;
    background: #fff;
    box-shadow: 0 4px 16px rgba(25, 62, 104, .055);
    position: relative;
    overflow: hidden;
    transition: transform .16s ease, box-shadow .16s ease;
}

.fila-kpi::after {
    content: "";
    position: absolute;
    width: 70px;
    height: 70px;
    right: -25px;
    top: -25px;
    border-radius: 50%;
    background: rgba(13, 110, 253, .035);
}

.fila-kpi:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 20px rgba(25, 62, 104, .08);
}

.fila-kpi-icon {
    width: 43px;
    height: 43px;
    min-width: 43px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 17px;
}

.kpi-total .fila-kpi-icon {
    background: #eaf3ff;
    color: #0d6efd;
}

.kpi-waiting .fila-kpi-icon {
    background: #fff5da;
    color: #dc9b00;
}

.kpi-called .fila-kpi-icon {
    background: #e8f1ff;
    color: #1769aa;
}

.kpi-finished .fila-kpi-icon {
    background: #e7f7ed;
    color: #218838;
}

.fila-kpi-info span {
    display: block;
    color: #7a8898;
    font-size: 10.5px;
    font-weight: 700;
}

.fila-kpi-info strong {
    display: block;
    margin-top: 2px;
    color: #283849;
    font-size: 24px;
    line-height: 1.1;
}

.fila-kpi-info small {
    display: block;
    margin-top: 3px;
    color: #99a3ad;
    font-size: 9.5px;
}

.fila-card-meta {
    margin-left: auto;
    padding: 6px 9px;
    border-radius: 999px;
    background: #f6f9fc;
    border: 1px solid #e7edf3;
    color: #738194;
    font-size: 10.5px;
    font-weight: 700;
    white-space: nowrap;
}

.fila-card-meta i {
    margin-right: 4px;
    color: #7c8fa5;
}

.fila-card-header {
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
}

.fila-table-wrapper {
    border-radius: 10px;
    box-shadow: inset 0 0 0 1px rgba(231, 238, 246, .35);
}

.fila-table tbody tr {
    transition: background-color .15s ease, transform .15s ease;
}

.fila-table tbody tr:hover {
    background: #fbfdff;
}

.fila-table tbody td:first-child {
    border-left: 3px solid transparent;
}

.fila-table tbody tr:hover td:first-child {
    border-left-color: #0d6efd;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    border-color: #007bff !important;
    color: #fff !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    background: #edf5ff !important;
    border-color: #d9e9ff !important;
    color: #007bff !important;
}

.dataTables_wrapper .dataTables_info {
    font-size: 11px;
    color: #7b8794;
}

/* ================================
   RESPONSIVO
================================ */

@media (max-width: 768px) {

    .fila-kpi {
        min-height: 92px;
        padding: 13px;
    }

    .fila-kpi-icon {
        width: 39px;
        height: 39px;
        min-width: 39px;
        font-size: 15px;
    }

    .fila-kpi-info strong {
        font-size: 21px;
    }

    .fila-card-meta {
        margin-left: 0;
        margin-top: 7px;
    }

    .fila-card-header {
        align-items: flex-start;
        flex-wrap: wrap;
    }

    .fila-title {
        font-size: 21px;
    }

    .fila-subtitle {
        font-size: 12px;
    }

    .fila-btn-voltar {
        margin-top: 8px;
    }

    .fila-card-header {
        padding: 11px 13px;
    }

    .fila-card-body {
        padding: 10px;
    }

    .fila-card-title .subtitle {
        display: none;
    }

    .fila-table {
        font-size: 12px;
    }

    .fila-table thead th {
        padding: 9px 10px !important;
        font-size: 10px;
    }

    .fila-table tbody td {
        padding: 8px 10px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        width: 100%;
        text-align: left;
        margin-bottom: 8px;
    }

    .dataTables_wrapper .dataTables_filter input {
        width: calc(100% - 62px);
        max-width: 280px;
    }

    .paciente-cell {
        min-width: 180px;
    }

}


/* ================================
   CELULAS COMPACTAS
================================ */

@media (min-width: 769px) {

    #table-fila th:nth-child(1) {
        min-width: 220px;
    }

    #table-fila th:nth-child(2) {
        min-width: 130px;
    }

    #table-fila th:nth-child(3) {
        min-width: 115px;
    }

    #table-fila th:nth-child(4) {
        min-width: 170px;
    }

    #table-fila th:nth-child(5),
    #table-fila th:nth-child(6) {
        min-width: 145px;
    }

}

</style>

@stop



@section('js')

<script>

$(document).ready(function () {

    $('#table-fila').DataTable({

        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        responsive: true,

        autoWidth: false,

        scrollX: true,

        paging: true,

        pagingType: "full_numbers",

        pageLength: 25,

        order: [[3, "desc"]],

        lengthMenu: [
            [10, 25, 50, 100, -1],
            [10, 25, 50, 100, "Todos"]
        ]

    });

});

</script>

@stop
