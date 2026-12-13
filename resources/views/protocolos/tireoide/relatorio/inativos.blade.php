@extends('adminlte::page')

@section('title', 'Pacientes Inativos - Protocolo de Tireoide')

@section('content_header')
    <div class="sis20-page-header">
        <div class="sis20-page-title">
            <div class="sis20-title-icon">
                <i class="fas fa-user-slash"></i>
            </div>
            <div>
                <h1>Pacientes Inativos</h1>
                <p>Protocolo de Tireoide • pacientes encerrados no acompanhamento</p>
            </div>
        </div>

        <div class="sis20-page-actions">
            <a href="{{ route('protocolos.tireoide.relatorio.inativos.excel') }}"
               class="btn btn-success">
                <i class="fas fa-file-excel mr-1"></i>
                Exportar para Excel
            </a>

            <a href="{{ route('protocolos_painel.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="row sis20-kpi-row">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi sis20-kpi-neutral">
                <div class="sis20-kpi-content">
                    <span class="sis20-kpi-label">TOTAL DE INATIVOS</span>
                    <strong class="sis20-kpi-value">{{ $totais['total'] }}</strong>
                    <span class="sis20-kpi-caption">Pacientes encerrados</span>
                </div>
                <div class="sis20-kpi-icon">
                    <i class="fas fa-users-slash"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi sis20-kpi-danger">
                <div class="sis20-kpi-content">
                    <span class="sis20-kpi-label">ÓBITO</span>
                    <strong class="sis20-kpi-value">{{ $totais['obito'] }}</strong>
                    <span class="sis20-kpi-caption">Pacientes</span>
                </div>
                <div class="sis20-kpi-icon">
                    <i class="fas fa-cross"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi sis20-kpi-warning">
                <div class="sis20-kpi-content">
                    <span class="sis20-kpi-label">DESISTÊNCIA</span>
                    <strong class="sis20-kpi-value">{{ $totais['desistencia'] }}</strong>
                    <span class="sis20-kpi-caption">Pacientes</span>
                </div>
                <div class="sis20-kpi-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi sis20-kpi-dark">
                <div class="sis20-kpi-content">
                    <span class="sis20-kpi-label">INATIVO</span>
                    <strong class="sis20-kpi-value">{{ $totais['inativo'] }}</strong>
                    <span class="sis20-kpi-caption">Pacientes</span>
                </div>
                <div class="sis20-kpi-icon">
                    <i class="fas fa-user-slash"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="card sis20-main-card">
        <div class="card-header sis20-main-card-header">
            <div>
                <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Relação de pacientes inativos
                </h3>
                <div class="sis20-card-subtitle">
                    Óbito, desistência e pacientes marcados como inativos
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="sis20-info-alert">
                <i class="fas fa-info-circle text-info mr-1"></i>
                Este relatório considera somente os status do paciente
                <strong>Óbito</strong>, <strong>Desistência</strong> e <strong>INATIVO</strong>.
                Pacientes encerrados pelo fluxo de alta do protocolo não são duplicados aqui.
            </div>

            <div class="table-responsive">
                <table id="tabelaInativos" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Data de início</th>
                            <th>Status</th>
                            <th>Data da inativação</th>
                            <th>Justificativa</th>
                            <th>Resultado da biópsia</th>
                            <th>Oncologia</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acompanhamentos as $acompanhamento)
                            @php
                                $paciente = $acompanhamento->paciente;
                                $nomePaciente = $paciente?->paciente
                                    ?? $paciente?->nome
                                    ?? 'Paciente não informado';

                                $cns = $paciente?->cartaosus
                                    ?? $paciente?->cartao_sus
                                    ?? $paciente?->cns
                                    ?? '-';

                                $statusLabel = match ($acompanhamento->status_paciente) {
                                    'obito' => 'Óbito',
                                    'desistencia' => 'Desistência',
                                    'inativo' => 'INATIVO',
                                    default => '-',
                                };

                                $statusClass = match ($acompanhamento->status_paciente) {
                                    'obito' => 'danger',
                                    'desistencia' => 'warning',
                                    'inativo' => 'secondary',
                                    default => 'light',
                                };
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $nomePaciente }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        ID: {{ $acompanhamento->idpaciente }}
                                    </small>
                                </td>

                                <td>{{ $cns }}</td>

                                <td>
                                    {{ $acompanhamento->data_inicio
                                        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td data-search="{{ $statusLabel }}">
                                    <span class="badge badge-{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    {{ $acompanhamento->updated_at
                                        ? \Carbon\Carbon::parse($acompanhamento->updated_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="justificativa-cell">
                                    {{ $acompanhamento->justificativa ?: '-' }}
                                </td>

                                <td>
                                    @if($acompanhamento->resultado_biopsia === 'positivo')
                                        <span class="badge badge-danger">POSITIVO</span>
                                    @elseif($acompanhamento->resultado_biopsia === 'negativo')
                                        <span class="badge badge-success">NEGATIVO</span>
                                    @elseif($acompanhamento->resultado_biopsia === 'inconclusivo')
                                        <span class="badge badge-warning">INCONCLUSIVO</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($acompanhamento->oncologia === 'sim')
                                        <span class="badge badge-primary">SIM</span>
                                    @elseif($acompanhamento->oncologia === 'nao')
                                        <span class="badge badge-secondary">NÃO</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('protocolos.tireoide.relatorio.inativos.visualizar', $acompanhamento) }}"
                                       class="btn btn-info btn-sm"
                                       title="Visualizar dados completos">
                                        <i class="fas fa-eye mr-1"></i>
                                        Visualizar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Nenhum paciente inativo encontrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@stop

@section('css')
<style>
    /* =========================================================
       PADRÃO VISUAL SIS20 — PACIENTES INATIVOS
       Camada visual isolada para não alterar regras funcionais.
       ========================================================= */

    .content-wrapper {
        background: #f8fafc !important;
    }

    .content-header {
        padding: 10px 15px 8px !important;
    }

    /* Cabeçalho */
    .sis20-page-header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
    }

    .sis20-page-title {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .sis20-title-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #f1f5f9;
        border: 1px solid #dbe4ee;
        color: #64748b;
        font-size: 19px;
    }

    .sis20-page-title h1 {
        margin: 0 !important;
        color: #172554 !important;
        font-size: 24px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
    }

    .sis20-page-title p {
        margin: 3px 0 0 !important;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
    }

    .sis20-page-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
    }

    .sis20-page-actions .btn {
        min-height: 36px !important;
        padding: 7px 14px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: none !important;
    }

    /* KPIs */
    .sis20-kpi-row {
        margin-top: 2px;
    }

    .sis20-kpi {
        position: relative;
        min-height: 112px;
        margin-bottom: 12px;
        padding: 16px 68px 14px 16px;
        overflow: hidden;
        border: 1px solid #dbe4ee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .055);
        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;
    }

    .sis20-kpi:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, .10);
    }

    .sis20-kpi::before {
        content: "";
        position: absolute;
        left: 0;
        top: 0;
        bottom: 0;
        width: 4px;
        background: #94a3b8;
    }

    .sis20-kpi-danger::before { background: #dc2626; }
    .sis20-kpi-warning::before { background: #d97706; }
    .sis20-kpi-dark::before { background: #334155; }

    .sis20-kpi-content {
        display: flex;
        flex-direction: column;
    }

    .sis20-kpi-label {
        color: #64748b;
        font-size: 10.5px;
        font-weight: 700;
        letter-spacing: .25px;
        line-height: 1.3;
    }

    .sis20-kpi-value {
        margin-top: 4px;
        color: #172554;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.1;
    }

    .sis20-kpi-caption {
        margin-top: 4px;
        color: #94a3b8;
        font-size: 10.5px;
        line-height: 1.3;
    }

    .sis20-kpi-icon {
        position: absolute;
        right: 16px;
        top: 50%;
        width: 42px;
        height: 42px;
        transform: translateY(-50%);
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #f1f5f9;
        color: #64748b;
        font-size: 18px;
    }

    .sis20-kpi-danger .sis20-kpi-icon {
        background: #fef2f2;
        color: #dc2626;
    }

    .sis20-kpi-warning .sis20-kpi-icon {
        background: #fffbeb;
        color: #d97706;
    }

    .sis20-kpi-dark .sis20-kpi-icon {
        background: #f1f5f9;
        color: #334155;
    }

    /* Card */
    .sis20-main-card {
        border: 1px solid #dbe4ee !important;
        border-radius: 10px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .055) !important;
        overflow: hidden;
        margin-bottom: 12px;
    }

    .sis20-main-card-header {
        min-height: 56px;
        padding: 10px 15px !important;
        display: flex;
        align-items: center;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
        border-bottom: 1px solid #e0e7ef !important;
    }

    .sis20-main-card-header .card-title {
        margin: 0 !important;
        color: #173b68 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        line-height: 1.25;
    }

    .sis20-main-card-header .card-title i {
        color: #64748b;
        font-size: 13px;
    }

    .sis20-card-subtitle {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.35;
    }

    .sis20-main-card .card-body {
        padding: 14px 15px !important;
    }

    /* Aviso */
    .sis20-info-alert {
        display: flex;
        align-items: flex-start;
        gap: 6px;
        margin-bottom: 13px;
        padding: 10px 12px;
        border: 1px solid #dbe4ee;
        border-left: 3px solid #0d6efd;
        border-radius: 7px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.5;
    }

    .sis20-info-alert .fa-info-circle {
        color: #0d6efd !important;
        margin-top: 2px;
    }

    /* Tabela */
    #tabelaInativos {
        margin-bottom: 0 !important;
        color: #334155 !important;
        font-size: 12.5px !important;
    }

    #tabelaInativos thead th {
        padding: 8px 9px !important;
        background: #eef4f9 !important;
        color: #334155 !important;
        border-color: #dbe4ee !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    #tabelaInativos tbody td {
        padding: 8px 9px !important;
        border-color: #e0e7ef !important;
        vertical-align: middle !important;
        line-height: 1.4;
    }

    #tabelaInativos tbody tr {
        transition: background-color .15s ease;
    }

    #tabelaInativos tbody tr:hover {
        background: #f8fafc !important;
    }

    #tabelaInativos tbody td strong {
        color: #1e293b;
        font-size: 12.5px;
        font-weight: 700;
    }

    #tabelaInativos tbody td small {
        color: #64748b !important;
        font-size: 11px;
    }

    .justificativa-cell {
        max-width: 360px;
        white-space: normal !important;
        color: #475569;
    }

    #tabelaInativos .badge {
        padding: 4px 8px !important;
        border-radius: 5px !important;
        font-size: 11px !important;
        font-weight: 700 !important;
        line-height: 1.25;
        white-space: nowrap;
    }

    #tabelaInativos .btn-info {
        min-height: 34px !important;
        padding: 6px 11px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
    }

    /* DataTables */
    .dataTables_wrapper {
        color: #334155 !important;
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px !important;
        color: #64748b !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 34px !important;
        border: 1px solid #cbd7e3 !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_filter input {
        padding: 5px 9px !important;
        margin-left: 6px !important;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px !important;
        color: #64748b !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 30px !important;
        height: 30px !important;
        padding: 5px 9px !important;
        margin-left: 3px !important;
        border-radius: 5px !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #fff !important;
    }

    @media (max-width: 991.98px) {
        .sis20-page-header {
            align-items: flex-start;
        }

        .sis20-page-actions {
            flex-direction: column;
            align-items: stretch;
        }

        .sis20-page-actions .btn {
            width: 100%;
        }
    }

    @media (max-width: 767.98px) {
        .content-header {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .sis20-page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .sis20-page-title {
            align-items: flex-start;
        }

        .sis20-title-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            font-size: 17px;
        }

        .sis20-page-title h1 {
            font-size: 21px !important;
        }

        .sis20-page-actions {
            width: 100%;
        }

        .sis20-page-actions .btn {
            width: 100%;
        }

        .sis20-kpi {
            min-height: 100px;
        }

        .sis20-main-card-header {
            min-height: 50px;
            padding: 10px 12px !important;
        }

        .sis20-main-card .card-body {
            padding: 12px !important;
        }

        #tabelaInativos {
            font-size: 12px !important;
        }

        #tabelaInativos thead th {
            font-size: 11px !important;
        }
    }
</style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaInativos').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [[4, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });
            }
        });
    </script>
@stop
