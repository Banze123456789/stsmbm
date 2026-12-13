@extends('adminlte::page')

@section('title', 'Relatório de Evasão')

@section('content_header')
<div class="sis20-page-header">
    <div>
        <h1>
            <i class="fas fa-user-clock mr-2"></i>
            Relatório de Evasão
        </h1>
        <div class="sis20-subtitle">
            Consulta dos pacientes que evadiram e tempo de espera
        </div>
    </div>

    <a href="{{ url('/painel-central') }}" class="btn btn-default btn-sm sis20-btn-voltar">
        <i class="fas fa-arrow-left mr-1"></i> Voltar
    </a>
</div>
@stop

@section('content')

<div class="card sis20-card">

    @if(session('error'))
        <div class="alert alert-danger sis20-alert m-3">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    <div class="card-header sis20-card-header">
        <div class="d-flex align-items-center">
            <div class="sis20-header-icon">
                <i class="fas fa-filter"></i>
            </div>
            <div>
                <div class="sis20-card-title">Filtros do relatório</div>
                <div class="sis20-card-subtitle">
                    Selecione o período para consultar as evasões
                </div>
            </div>
        </div>
    </div>

    <div class="card-body sis20-filter-body">

        <form method="GET" action="{{ route('relatsevasaofila') }}">

            <div class="row align-items-end">

                <div class="col-12 col-md-3">
                    <label class="sis20-label">Data Início</label>
                    <input type="date"
                           name="data_inicio"
                           value="{{ $data_inicio ?? '' }}"
                           class="form-control sis20-input">
                </div>

                <div class="col-12 col-md-3 mt-2 mt-md-0">
                    <label class="sis20-label">Data Fim</label>
                    <input type="date"
                           name="data_fim"
                           value="{{ $data_fim ?? '' }}"
                           class="form-control sis20-input">
                </div>

                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <button type="submit" class="btn btn-primary btn-block sis20-btn">
                        <i class="fas fa-search mr-1"></i> Pesquisar
                    </button>
                </div>

                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <div class="sis20-metric sis20-metric-danger">
                        <div class="sis20-metric-label">
                            <i class="fas fa-user-times mr-1"></i> Total Evasões
                        </div>
                        <div class="sis20-metric-value">
                            {{ $totalEvasoes }}
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <div class="sis20-metric">
                        <div class="sis20-metric-label">
                            <i class="fas fa-stopwatch mr-1"></i> Tempo Médio
                        </div>
                        <div class="sis20-metric-value">
                            {{ $tempoMedio->tempo_medio ?? '00:00:00' }}
                        </div>
                    </div>
                </div>

            </div>

        </form>

        <div class="row mt-3">

            <div class="col-12 col-md-6">
                <div class="sis20-notice sis20-notice-warning">
                    <i class="fas fa-exclamation-triangle"></i>
                    <div>
                        <strong>Atenção:</strong>
                        período máximo permitido para consulta:
                        <strong>3 meses</strong>.
                    </div>
                </div>
            </div>

            @if(!empty($data_inicio) && !empty($data_fim))
                <div class="col-12 col-md-6 mt-2 mt-md-0">
                    <div class="sis20-notice sis20-notice-secondary">
                        <i class="fas fa-calendar-alt"></i>
                        <div>
                            <strong>Período pesquisado:</strong>
                            {{ \Carbon\Carbon::parse($data_inicio)->format('d/m/Y') }}
                            até
                            {{ \Carbon\Carbon::parse($data_fim)->format('d/m/Y') }}
                        </div>
                    </div>
                </div>
            @endif

        </div>

    </div>

    <div class="sis20-section-divider"></div>

    <div class="card-body sis20-table-body">

        <div class="sis20-table-top">
            <div>
                <div class="sis20-section-title">
                    <i class="fas fa-user-clock mr-1"></i> Registros de Evasão
                </div>
                <div class="sis20-section-subtitle">
                    Pacientes, horários e tempo de espera até a evasão
                </div>
            </div>

            <div class="sis20-total sis20-total-danger">
                <span>Total</span>
                <strong>{{ count($relatorio) }}</strong>
            </div>
        </div>

        <div class="table-responsive">
            <table id="table-evasao"
                   class="table table-bordered table-hover nowrap sis20-table"
                   style="width:100%">

                <thead>
                    <tr>
                        <th>PACIENTE</th>
                        <th>ENTRADA</th>
                        <th>EVASÃO EM</th>
                        <th>TEMPO ESPERA</th>
                        <th>MINUTOS</th>
                    </tr>
                </thead>

                <tbody>

                @php
                    $hoje = \Carbon\Carbon::today()->format('Y-m-d');
                @endphp

                @foreach($relatorio as $item)

                    @php
                        $dataEntrada = \Carbon\Carbon::parse($item->entrada_em)->format('Y-m-d');
                    @endphp

                    <tr @if($dataEntrada == $hoje)
                            class="evasao-hoje"
                        @endif>

                        <td>
                            <span class="paciente-nome">
                                {{ $item->paciente }}
                            </span>

                            @if($dataEntrada == $hoje)
                                <span class="badge badge-success sis20-badge-hoje">
                                    HOJE
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="data-cell">
                                {{ \Carbon\Carbon::parse($item->entrada_em)->format('d/m/Y H:i:s') }}
                            </span>
                        </td>

                        <td>
                            <span class="data-cell">
                                {{ \Carbon\Carbon::parse($item->chamado_em)->format('d/m/Y H:i:s') }}
                            </span>
                        </td>

                        <td>
                            <span class="tempo-cell">
                                <i class="fas fa-hourglass-half mr-1"></i>
                                {{ $item->tempo_espera }}
                            </span>
                        </td>

                        <td>
                            <span class="minutos-cell">
                                {{ $item->tempo_espera_minutos }} min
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

<link rel="stylesheet"
      href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

<style>

.sis20-page-header{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:12px;
    margin-bottom:14px;
}

.sis20-page-header h1{
    margin:0;
    font-size:24px;
    font-weight:600;
    color:#343a40;
}

.sis20-subtitle{
    margin-top:3px;
    font-size:12px;
    color:#6c757d;
}

.sis20-btn-voltar{
    height:34px;
    padding:6px 12px;
    font-size:12px;
    border-radius:6px;
}

.sis20-card{
    border:1px solid #e1e5e9;
    border-radius:9px;
    box-shadow:0 2px 8px rgba(0,0,0,.05);
    overflow:hidden;
    margin-bottom:15px;
}

.sis20-card-header{
    min-height:50px;
    padding:9px 14px;
    background:#fff;
    border-bottom:1px solid #e5e8eb;
}

.sis20-header-icon{
    width:34px;
    height:34px;
    border-radius:7px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:#eaf3ff;
    color:#007bff;
    margin-right:9px;
    font-size:14px;
}

.sis20-card-title{
    font-size:15px;
    font-weight:600;
    color:#343a40;
}

.sis20-card-subtitle{
    font-size:12px;
    color:#6c757d;
    margin-top:1px;
}

.sis20-filter-body{
    padding:13px 14px;
}

.sis20-label{
    display:block;
    margin-bottom:4px;
    font-size:12px;
    font-weight:600;
    color:#495057;
}

.sis20-input{
    height:35px;
    padding:5px 9px;
    font-size:12px;
    border-radius:6px;
}

.sis20-btn{
    height:35px;
    padding:5px 10px;
    font-size:12px;
    border-radius:6px;
}

.sis20-metric{
    min-height:58px;
    border:1px solid #dce6f1;
    border-left:3px solid #007bff;
    background:#f6faff;
    border-radius:8px;
    padding:8px 10px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
    box-shadow:0 1px 4px rgba(0,0,0,.04);
}

.sis20-metric-danger{
    border-color:#f3d1d5;
    border-left-color:#dc3545;
    background:#fff7f7;
}

.sis20-metric-label{
    font-size:12px;
    color:#5f6b76;
    white-space:nowrap;
}

.sis20-metric-value{
    font-size:24px;
    line-height:1;
    font-weight:700;
    color:#007bff;
    white-space:nowrap;
}

.sis20-metric-danger .sis20-metric-value{
    color:#dc3545;
}

.sis20-notice{
    min-height:35px;
    display:flex;
    align-items:center;
    gap:8px;
    padding:7px 10px;
    border-radius:6px;
    font-size:11px;
}

.sis20-notice-warning{
    color:#856404;
    background:#fff8e1;
    border:1px solid #ffe8a1;
}

.sis20-notice-secondary{
    color:#495057;
    background:#f5f6f7;
    border:1px solid #dee2e6;
}

.sis20-notice i{
    font-size:12px;
}

.sis20-section-divider{
    border-top:1px solid #e9ecef;
}

.sis20-table-body{
    padding:13px 14px 14px;
}

.sis20-table-top{
    display:flex;
    justify-content:space-between;
    align-items:center;
    gap:10px;
    margin-bottom:10px;
}

.sis20-section-title{
    font-size:15px;
    font-weight:600;
    color:#343a40;
}

.sis20-section-subtitle{
    font-size:11px;
    color:#6c757d;
    margin-top:2px;
}

.sis20-total{
    display:flex;
    align-items:center;
    gap:7px;
    padding:4px 9px;
    border-radius:6px;
    background:#f1f3f5;
    color:#6c757d;
    font-size:10px;
}

.sis20-total strong{
    color:#343a40;
    font-size:12px;
}

.sis20-total-danger{
    background:#fff1f2;
    color:#dc3545;
}

.sis20-total-danger strong{
    color:#dc3545;
}

.sis20-table{
    margin-bottom:0 !important;
    font-size:12.5px;
}

.sis20-table thead th{
    padding:8px 9px;
    background:#343a40;
    color:#fff;
    border-color:#454d55;
    font-size:11.5px;
    font-weight:600;
    letter-spacing:.2px;
}

.sis20-table tbody td{
    padding:7px 9px;
    vertical-align:middle;
    border-color:#e5e8eb;
}

.sis20-table tbody tr:hover{
    background:#f8fbff;
}

.evasao-hoje{
    background:#e8f5e9 !important;
}

.paciente-nome{
    font-size:12.5px;
    font-weight:600;
    color:#343a40;
}

.data-cell{
    color:#59636e;
    font-size:12px;
}

.tempo-cell{
    display:inline-flex;
    align-items:center;
    padding:3px 7px;
    border-radius:5px;
    background:#fff4e5;
    color:#b45f06;
    font-weight:600;
    font-size:12px;
}

.minutos-cell{
    font-weight:600;
    color:#495057;
    font-size:12px;
}

.sis20-badge-hoje{
    margin-left:5px;
    padding:3px 5px;
    font-size:8px;
    vertical-align:middle;
    border-radius:4px;
}

.dataTables_wrapper{
    font-size:12px;
}

.dataTables_wrapper .dataTables_filter{
    margin-bottom:8px;
}

.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_length label{
    font-size:11px;
    color:#6c757d;
}

.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select{
    height:30px;
    font-size:12px;
    border:1px solid #ced4da;
    border-radius:5px;
    padding:3px 7px;
}

.dt-buttons{
    margin-bottom:8px;
}

.dt-button{
    font-size:12px !important;
    padding:5px 9px !important;
    border-radius:5px !important;
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate{
    font-size:11px;
    margin-top:8px;
}

@media(max-width:768px){

    .sis20-page-header{
        align-items:flex-start;
    }

    .sis20-page-header h1{
        font-size:20px;
    }

    .sis20-subtitle{
        font-size:12px;
    }

    .sis20-btn-voltar{
        flex-shrink:0;
    }

    .sis20-filter-body,
    .sis20-table-body{
        padding:10px;
    }

    .sis20-metric{
        align-items:flex-start;
        flex-direction:column;
        gap:3px;
    }

    .sis20-metric-value{
        font-size:22px;
    }

    .sis20-notice{
        align-items:flex-start;
    }

    .sis20-table-top{
        align-items:flex-start;
    }

    .sis20-total{
        flex-shrink:0;
    }

    .dt-buttons{
        width:100%;
    }

    .dt-button{
        width:100%;
        margin-bottom:5px !important;
    }

}

</style>

@stop

@section('js')

<script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>

<script>

$(document).ready(function () {

    $('#table-evasao').DataTable({

        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        responsive: true,
        autoWidth: false,
        scrollX: true,

        order: [
            [1, "desc"]
        ],

        dom:
            '<"row mb-2"<"col-md-6"B><"col-md-6"f>>rtip',

        buttons: [

            {
                extend: 'excelHtml5',

                text:
                    '<i class="fas fa-file-excel"></i> Exportar Excel',

                className:
                    'btn btn-success btn-sm',

                title:
                    'Relatorio_Evasao_{{ $data_inicio ?? date("Y-m-d") }}_{{ $data_fim ?? date("Y-m-d") }}',

                exportOptions: {
                    columns: [0, 1, 2, 3, 4]
                }
            }

        ]

    });

});

</script>

@stop
