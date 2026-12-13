@extends('adminlte::page')

@section('title', 'Relatório de Alta - Protocolo de Próstata')

@section('content_header')
    <div class="page-header-sis20">
        <div class="page-title-sis20">
            <div class="title-icon-sis20">
                <i class="fas fa-file-medical-alt"></i>
            </div>
            <div>
                <h1>Relatório de Alta</h1>
                <p>Protocolo de Próstata</p>
            </div>
        </div>

        <div class="page-actions-sis20">
            <a href="{{ route('protocolos.prostata.relatorio.alta.excel') }}" class="btn btn-success">
                <i class="fas fa-file-excel mr-1"></i>
                Exportar para Excel
            </a>

            <a href="{{ route('protocolos_painel.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-success card-outline relatorio-alta-card">
        <div class="card-header">
            <div>
                <h3 class="card-title">
                    <i class="fas fa-user-check mr-2"></i>
                    Pacientes que receberam alta
                </h3><br>
                <div class="card-subtitle-sis20">
                    Relação dos pacientes finalizados pelo fluxo do protocolo
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="alert alert-light alert-info-sis20">
                <i class="fas fa-info-circle mr-2"></i>
                <div>
                    Este relatório considera a alta pelo fluxo do protocolo:
                    <strong>Oncologia = NÃO</strong> ou
                    <strong>Oncologia = SIM</strong> com
                    <strong>agendamento da Oncologia preenchido</strong>.
                    O campo <strong>Status do Paciente</strong> não é utilizado para identificar a alta.
                </div>
            </div>

            <div class="table-responsive">
                <table id="tabelaAltas" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Data de início</th>
                            <th>Resultado da biópsia</th>
                            <th>Oncologia</th>
                            <th>Agendamento Oncologia</th>
                            <th>Tipo de Alta</th>
                            <th>Data da alta</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acompanhamentos as $acompanhamento)
                            @php
                                $paciente = $acompanhamento->paciente;
                                $nomePaciente = $paciente->paciente
                                    ?? $paciente->nome
                                    ?? 'Paciente não informado';
                                $cns = $paciente->cartaosus ?? '-';
                                $tipoAlta = $acompanhamento->tipo_alta
                                    ?? ($acompanhamento->oncologia === 'sim'
                                        ? 'Alta por Oncologia'
                                        : 'Alta');
                            @endphp

                            <tr>
                                <td>
                                    <div class="paciente-nome-sis20">{{ $nomePaciente }}</div>
                                    <div class="paciente-id-sis20">
                                        ID: {{ $acompanhamento->idpaciente }}
                                    </div>
                                </td>

                                <td>{{ $cns }}</td>

                                <td>
                                    {{ $acompanhamento->data_inicio
                                        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y H:i')
                                        : '-' }}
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

                                <td>
                                    @if($acompanhamento->agendado_oncologia)
                                        <span class="badge badge-success">
                                            {{ \Carbon\Carbon::parse($acompanhamento->agendado_oncologia)->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($acompanhamento->oncologia === 'sim')
                                        <span class="badge badge-info">
                                            <i class="fas fa-hospital mr-1"></i>
                                            Alta por Oncologia
                                        </span>
                                    @else
                                        <span class="badge badge-success">
                                            <i class="fas fa-check mr-1"></i>
                                            Alta
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $acompanhamento->updated_at
                                        ? \Carbon\Carbon::parse($acompanhamento->updated_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('protocolos.prostata.relatorio.alta.visualizar', $acompanhamento) }}"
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
                                    Nenhum paciente com alta encontrado.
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
    .content-wrapper {
        background: #f8fafc !important;
    }

    .content-header {
        padding-bottom: 8px !important;
    }

    .page-header-sis20 {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        width: 100%;
    }

    .page-title-sis20 {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .title-icon-sis20 {
        width: 44px;
        height: 44px;
        flex: 0 0 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #ecfdf5;
        border: 1px solid #bbf7d0;
        color: #16a34a;
        font-size: 19px;
    }

    .page-title-sis20 h1 {
        margin: 0 0 2px;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .page-title-sis20 p {
        margin: 0;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }

    .page-actions-sis20 {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
    }

    .page-actions-sis20 .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .page-actions-sis20 .btn i {
        font-size: 13px;
    }

    .relatorio-alta-card {
        border: 1px solid #dbe4ee;
        border-radius: 9px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .05);
        margin-bottom: 12px;
    }

    .relatorio-alta-card .card-header {
        min-height: 52px;
        padding: 10px 15px;
        display: flex;
        align-items: center;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid #e0e7ef;
    }

    .relatorio-alta-card .card-title {
        margin: 0;
        color: #173b68;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .relatorio-alta-card .card-title i {
        color: #16a34a;
        font-size: 13px;
        width: 18px;
        text-align: center;
    }

    .card-subtitle-sis20 {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
    }

    .relatorio-alta-card .card-body {
        padding: 14px 15px;
    }

    .alert-info-sis20 {
        display: flex;
        align-items: flex-start;
        gap: 4px;
        margin-bottom: 12px;
        padding: 10px 12px;
        border: 1px solid #dbe4ee;
        border-left: 3px solid #0d6efd;
        border-radius: 7px;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.5;
    }

    .alert-info-sis20 > i {
        color: #0d6efd !important;
        margin-top: 2px;
    }

    #tabelaAltas {
        margin-bottom: 0;
        color: #334155;
        font-size: 12.5px;
    }

    #tabelaAltas thead th {
        padding: 8px 9px;
        background: #eef4f9;
        color: #334155;
        border-color: #dbe4ee;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.3;
        vertical-align: middle;
        white-space: nowrap;
    }

    #tabelaAltas tbody td {
        padding: 8px 9px;
        border-color: #e0e7ef;
        vertical-align: middle;
        line-height: 1.4;
    }

    #tabelaAltas tbody tr {
        transition: background-color .15s ease;
    }

    #tabelaAltas tbody tr:hover {
        background: #f8fafc;
    }

    .paciente-nome-sis20 {
        color: #1e293b;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.35;
    }

    .paciente-id-sis20 {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.3;
    }

    #tabelaAltas .badge {
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
    }

    #tabelaAltas .btn {
        min-height: 34px;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        white-space: nowrap;
    }

    #tabelaAltas .btn i {
        font-size: 13px;
    }

    .dataTables_wrapper {
        color: #334155;
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 34px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        font-size: 12px;
        box-shadow: none;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 6px;
        padding: 5px 9px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px;
        color: #64748b;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 30px;
        height: 30px;
        padding: 5px 9px !important;
        margin-left: 3px;
        border-radius: 5px !important;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #fff !important;
    }

    @media (max-width: 991.98px) {
        .page-header-sis20 {
            align-items: flex-start;
        }

        .page-actions-sis20 {
            flex-direction: column;
            align-items: stretch;
        }

        .page-actions-sis20 .btn {
            width: 100%;
        }
    }

    @media (max-width: 767.98px) {
        .page-header-sis20 {
            flex-direction: column;
            align-items: stretch;
        }

        .page-title-sis20 {
            align-items: flex-start;
        }

        .title-icon-sis20 {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
            font-size: 17px;
        }

        .page-title-sis20 h1 {
            font-size: 21px;
        }

        .page-actions-sis20 {
            width: 100%;
        }

        .page-actions-sis20 .btn {
            width: 100%;
        }

        .relatorio-alta-card .card-header {
            min-height: 48px;
            padding: 10px 12px;
        }

        .relatorio-alta-card .card-title {
            font-size: 14px;
        }

        .relatorio-alta-card .card-body {
            padding: 12px;
        }

        .alert-info-sis20 {
            font-size: 11.5px;
        }

        #tabelaAltas {
            font-size: 12px;
        }

        #tabelaAltas thead th {
            font-size: 11px;
        }

        #tabelaAltas tbody td {
            padding: 7px 8px;
        }
    }
</style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaAltas').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [[7, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });
            }
        });
    </script>
@stop
