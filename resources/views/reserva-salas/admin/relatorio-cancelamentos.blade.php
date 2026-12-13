@extends('adminlte::page')

@section('title', 'Relatório de Cancelamentos')

@section('content_header')
    <div class="sis20-page-header">
        <div class="sis20-page-heading">
            <span class="sis20-page-icon">
                <i class="fas fa-times-circle"></i>
            </span>
            <div>
        <div>
                <h1>Relatório de Cancelamentos</h1>
                <small>Consulte as solicitações de reservas de salas que foram canceladas.</small>
            </div>
        </div>

        <div class="sis20-page-actions">
            <a href="{{ url('/reserva-salas/admin/central') }}"
               class="btn sis20-btn sis20-btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

<div class="card sis20-card">

    <div class="card-header sis20-card-header">
        <h3 class="card-title">
            <i class="fas fa-filter"></i>
            Filtros
        </h3>
    </div>

    <form method="GET"
          action="{{ route('reserva-salas.admin.relatorio.cancelamentos') }}">

        <div class="card-body sis20-card-body">

            <div class="row">

                <div class="col-12 col-md-3">
                    <div class="form-group sis20-form-group">
                        <label for="data_inicial">Data inicial</label>
                        <input
                            type="date"
                            id="data_inicial"
                            name="data_inicial"
                            class="form-control sis20-form-control"
                            value="{{ $dataInicial }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-group sis20-form-group">
                        <label for="data_final">Data final</label>
                        <input
                            type="date"
                            id="data_final"
                            name="data_final"
                            class="form-control sis20-form-control"
                            value="{{ $dataFinal }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="form-group sis20-form-group">
                        <label for="local">Local</label>

                        <select
                            id="local"
                            name="local"
                            class="form-control sis20-form-control"
                        >
                            <option value="">Todos</option>

                            <option
                                value="sala_cta"
                                {{ request('local') === 'sala_cta' ? 'selected' : '' }}
                            >
                                Sala de Reunião CTA
                            </option>

                            <option
                                value="sala_area_tecnica"
                                {{ request('local') === 'sala_area_tecnica' ? 'selected' : '' }}
                            >
                                Sala Área Técnica
                            </option>

                            <option
                                value="externo"
                                {{ request('local') === 'externo' ? 'selected' : '' }}
                            >
                                Externo
                            </option>

                            @foreach($locais as $local)
                                <option
                                    value="{{ $local }}"
                                    {{ request('local') === $local ? 'selected' : '' }}
                                >
                                    {{ $local }}
                                </option>
                            @endforeach

                            <option
                                value="outros"
                                {{ request('local') === 'outros' ? 'selected' : '' }}
                            >
                                Outros
                            </option>
                        </select>
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer sis20-card-footer">

            <button
                type="submit"
                class="btn sis20-btn sis20-btn-primary"
            >
                <i class="fas fa-search mr-1"></i>
                Consultar
            </button>

            <a
                href="{{ route(
                    'reserva-salas.admin.relatorio.cancelamentos.excel',
                    request()->query()
                ) }}"
                class="btn sis20-btn sis20-btn-success"
            >
                <i class="fas fa-file-excel mr-1"></i>
                Excel
            </a>

        </div>

    </form>

</div>

<div class="card sis20-card">

    <div class="card-header sis20-card-header">
        <h3 class="card-title">
            <i class="fas fa-calendar-times"></i>
            Cancelamentos encontrados:
            <strong>{{ $cancelamentos->count() }}</strong>
        </h3>
    </div>

    <div class="card-body sis20-card-body sis20-table-body">

        <div class="table-responsive">

            <table
                id="tabelaCancelamentos"
                class="table table-bordered table-striped table-hover w-100 sis20-table"
            >

                <thead>
                    <tr>
                        <th>Data Solicitação</th>
                        <th>Data Cancelamento</th>
                        <th>Data Reunião</th>
                        <th>Horário</th>
                        <th>Solicitante</th>
                        <th>Tema</th>
                        <th>Local</th>
                        <th>Participantes</th>
                        <th>Motivo do Cancelamento</th>
                        <th>Cancelado por</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($cancelamentos as $cancelamento)

                        <tr>

                            <td>
                                @if($cancelamento->data_solicitacao)
                                    {{ \Carbon\Carbon::parse(
                                        $cancelamento->data_solicitacao
                                    )->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($cancelamento->data_cancelamento)
                                    {{ \Carbon\Carbon::parse(
                                        $cancelamento->data_cancelamento
                                    )->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($cancelamento->data_reuniao)
                                    {{ \Carbon\Carbon::parse(
                                        $cancelamento->data_reuniao
                                    )->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $cancelamento->hora_inicio
                                    ? substr($cancelamento->hora_inicio, 0, 5)
                                    : '' }}

                                @if($cancelamento->hora_fim)
                                    - {{ substr($cancelamento->hora_fim, 0, 5) }}
                                @endif
                            </td>

                            <td>
                                {{ $usuarios->get(
                                    $cancelamento->idusuario,
                                    '-'
                                ) }}
                            </td>

                            <td>
                                {{ $cancelamento->tema_reuniao ?? '-' }}
                            </td>

                            <td>
                                @switch($cancelamento->local)

                                    @case('sala_cta')
                                        Sala de Reunião CTA
                                        @break

                                    @case('sala_area_tecnica')
                                        Sala Área Técnica
                                        @break

                                    @case('externo')
                                        Externo
                                        @if($cancelamento->local_externo)
                                            - {{ $cancelamento->local_externo }}
                                        @endif
                                        @break

                                    @default
                                        {{ $cancelamento->local ?? '-' }}

                                @endswitch
                            </td>

                            <td class="text-center">
                                {{ $cancelamento->quantidade_pessoas ?? '-' }}
                            </td>

                            <td>
                                {{ $cancelamento->motivo_cancelamento ?? '-' }}
                            </td>

                            <td>
                                {{ $usuarios->get(
                                    $cancelamento->idadministrador,
                                    '-'
                                ) }}
                            </td>

                            <td>
                                <span class="badge sis20-badge sis20-badge-danger">
                                    Cancelada
                                </span>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop


@section('css')
<style>
    /* =========================================================
       SIS20 — PADRÃO VISUAL
       Relatório de Cancelamentos
       ========================================================= */

    .sis20-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .sis20-page-heading {
        display: flex;
        align-items: center;
        gap: 10px;
        min-width: 0;
    }

    .sis20-page-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #fef2f2;
        color: #dc2626;
        font-size: 17px;
        border: 1px solid #fecaca;
    }

    .sis20-page-heading h1 {
        margin: 0;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .sis20-page-heading small {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }

    .sis20-page-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-shrink: 0;
    }

    .sis20-card {
        margin-bottom: 12px;
        border: 1px solid #dbe4ee !important;
        border-radius: 9px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .sis20-card-header {
        min-height: 48px;
        display: flex;
        align-items: center;
        padding: 10px 14px !important;
        background: linear-gradient(180deg, #f8fafc 0%, #eef4f9 100%);
        border-bottom: 1px solid #dbe4ee !important;
    }

    .sis20-card-header .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #173b68;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .sis20-card-header .card-title i {
        color: #0d6efd;
        font-size: 13px;
    }

    .sis20-card-header .card-title strong {
        color: #172554;
        margin-left: 2px;
    }

    .sis20-card-body {
        padding: 14px !important;
        font-size: 12.5px;
    }

    .sis20-form-group {
        margin-bottom: 4px;
    }

    .sis20-form-group label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
    }

    .sis20-form-control {
        height: 38px !important;
        min-height: 38px;
        padding: 7px 10px !important;
        border: 1px solid #cbd7e3 !important;
        border-radius: 6px !important;
        color: #1e293b;
        background: #fff;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: none !important;
    }

    .sis20-form-control:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.12rem rgba(13, 110, 253, 0.10) !important;
    }

    .sis20-card-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 14px !important;
        background: #f8fafc;
        border-top: 1px solid #e0e7ef !important;
    }

    .sis20-btn {
        min-height: 36px;
        padding: 7px 14px !important;
        border: 0;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.4;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.15s ease;
    }

    .sis20-btn i {
        margin-right: 5px;
        font-size: 13px;
    }

    .sis20-btn-primary {
        background: #0d6efd;
        color: #fff !important;
    }

    .sis20-btn-primary:hover {
        background: #0b5ed7;
        color: #fff !important;
    }

    .sis20-btn-success {
        background: #16a34a;
        color: #fff !important;
    }

    .sis20-btn-success:hover {
        background: #15803d;
        color: #fff !important;
    }

    .sis20-btn-secondary {
        background: #64748b;
        color: #fff !important;
    }

    .sis20-btn-secondary:hover {
        background: #475569;
        color: #fff !important;
    }

    .sis20-table-body {
        padding: 10px !important;
    }

    .sis20-table {
        margin-bottom: 0 !important;
        font-size: 12px !important;
        color: #334155;
        border-color: #dbe4ee !important;
    }

    .sis20-table thead th {
        padding: 7px 9px !important;
        vertical-align: middle;
        background: #eef4f9 !important;
        color: #334155;
        border-color: #dbe4ee !important;
        font-size: 11.5px !important;
        font-weight: 700;
        line-height: 1.3;
        white-space: nowrap;
    }

    .sis20-table tbody td {
        padding: 7px 9px !important;
        vertical-align: middle !important;
        border-color: #e0e7ef !important;
        font-size: 12px !important;
        line-height: 1.35;
    }

    .sis20-table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .sis20-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 24px;
        padding: 4px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .sis20-badge-danger {
        background: #fee2e2;
        color: #991b1b;
    }

    /* DataTables */
    #tabelaCancelamentos_wrapper {
        font-size: 12px;
    }

    #tabelaCancelamentos_wrapper .dataTables_length,
    #tabelaCancelamentos_wrapper .dataTables_filter,
    #tabelaCancelamentos_wrapper .dataTables_info,
    #tabelaCancelamentos_wrapper .dataTables_paginate {
        font-size: 11px;
    }

    #tabelaCancelamentos_wrapper .dataTables_length select,
    #tabelaCancelamentos_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #cbd7e3;
        border-radius: 5px;
        font-size: 11px;
    }

    #tabelaCancelamentos_wrapper .dataTables_filter input {
        padding: 5px 8px;
    }

    #tabelaCancelamentos_wrapper .dataTables_paginate .paginate_button {
        padding: 4px 8px !important;
        font-size: 11px;
        border-radius: 5px !important;
    }

    @media (max-width: 767.98px) {
        .sis20-page-header {
            align-items: stretch;
            flex-direction: column;
            gap: 9px;
        }

        .sis20-page-heading {
            align-items: flex-start;
        }

        .sis20-page-actions {
            width: 100%;
        }

        .sis20-page-actions .sis20-btn {
            width: 100%;
            text-align: center;
        }

        .sis20-page-heading h1 {
            font-size: 21px;
        }

        .sis20-card-body {
            padding: 12px !important;
        }

        .sis20-card-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .sis20-card-footer .sis20-btn {
            width: 100%;
        }

        .sis20-table-body {
            padding: 8px !important;
        }
    }
</style>
@stop

@section('js')

<script>
$(function () {

    $('#tabelaCancelamentos').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[1, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
        }
    });

});
</script>

@stop
