@extends('adminlte::page')

@section('title', 'Fila Finalizados e Evasão')

@section('content_header')
<div class="sis20-page-header">
    <div>
        <h1>
            <i class="fas fa-chart-line mr-2"></i>
            Relatório de Finalizados e Evasão por Usuário
        </h1>
        <div class="sis20-subtitle">
            Consulta de pacientes finalizados e registros de evasão
        </div>
    </div>

    <a href="{{ url('/painel-central') }}" class="btn btn-default btn-sm sis20-btn-voltar">
        <i class="fas fa-arrow-left mr-1"></i> Voltar
    </a>
</div>
@stop

@section('content')

<div class="card sis20-card">

    {{-- FILTRO --}}
    <div class="card-header sis20-card-header">
        <div class="d-flex align-items-center">
            <div class="sis20-header-icon">
                <i class="fas fa-filter"></i>
            </div>
            <div>
                <div class="sis20-card-title">Filtros do relatório</div>
                <div class="sis20-card-subtitle">
                    Selecione o período para consultar os registros
                </div>
            </div>
        </div>
    </div>

    <div class="card-body sis20-filter-body">

        <form method="GET" action="{{ route('filafinalizados') }}">

            <div class="row align-items-end">

                <div class="col-12 col-md-3">
                    <label class="sis20-label">Data Início</label>
                    <input type="date"
                           name="data_inicio"
                           value="{{ $dataInicio ?? '' }}"
                           class="form-control sis20-input">
                </div>

                <div class="col-12 col-md-3 mt-2 mt-md-0">
                    <label class="sis20-label">Data Fim</label>
                    <input type="date"
                           name="data_fim"
                           value="{{ $dataFim ?? '' }}"
                           class="form-control sis20-input">
                </div>

                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <button type="submit" class="btn btn-primary btn-block sis20-btn">
                        <i class="fas fa-search mr-1"></i> Pesquisar
                    </button>
                </div>

                <div class="col-12 col-md-4 mt-2 mt-md-0">
                    <div class="sis20-metric">
                        <div class="sis20-metric-label">
                            <i class="fas fa-list-ol mr-1"></i> Total de Registros
                        </div>
                        <div class="sis20-metric-value">
                            {{ count($dados) }}
                        </div>
                    </div>
                </div>

            </div>

        </form>

        @if(!empty($dataInicio) && !empty($dataFim))
            <div class="sis20-notice sis20-notice-secondary mt-3">
                <i class="fas fa-calendar-alt"></i>
                <div>
                    <strong>Período pesquisado:</strong>
                    {{ \Carbon\Carbon::parse($dataInicio)->format('d/m/Y') }}
                    até
                    {{ \Carbon\Carbon::parse($dataFim)->format('d/m/Y') }}
                </div>
            </div>
        @endif

    </div>

    <div class="sis20-section-divider"></div>

    {{-- TABELA --}}
    <div class="card-body sis20-table-body">

        <div class="sis20-table-top">
            <div>
                <div class="sis20-section-title">
                    <i class="fas fa-users mr-1"></i> Registros
                </div>
                <div class="sis20-section-subtitle">
                    Pacientes finalizados e registros de evasão
                </div>
            </div>

            <div class="sis20-legend">
                <span>
                    <i class="fas fa-circle text-success"></i> Finalizado
                </span>
                <span>
                    <i class="fas fa-circle text-danger"></i> Evasão
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table id="table-finalizados"
                   class="table table-bordered table-hover nowrap sis20-table"
                   style="width:100%">

                <thead>
                    <tr>
                        <th>PACIENTE</th>
                        <th>SETOR</th>
                        <th>ENTRADA</th>
                        <th>FINALIZAÇÃO</th>
                        <th>STATUS</th>
                        <th>PROFISSIONAL</th>
                    </tr>
                </thead>

                <tbody>

                @foreach($dados as $item)

                    <tr>

                        <td>
                            <span class="paciente-nome">
                                {{ $item->paciente }}
                            </span>
                        </td>

                        <td>
                            <span class="setor-cell">
                                {{ $item->setor }}
                            </span>
                        </td>

                        <td>
                            <span class="data-cell">
                                {{ \Carbon\Carbon::parse($item->entrada)->format('d/m/Y H:i') }}
                            </span>
                        </td>

                        <td>
                            <span class="data-cell">
                                {{ \Carbon\Carbon::parse($item->fim_atendimento ?? $item->chamado_em)->format('d/m/Y H:i') }}
                            </span>
                        </td>

                        <td>
                            @if(strtoupper($item->status ?? '') == 'FINALIZADO')
                                <span class="badge badge-success sis20-status">
                                    <i class="fas fa-check mr-1"></i> Finalizado
                                </span>
                            @else
                                <span class="badge badge-danger sis20-status">
                                    <i class="fas fa-user-times mr-1"></i> Evasão
                                </span>
                            @endif
                        </td>

                        <td>
                            <span class="profissional-cell">
                                {{ $item->profissional_finalizou ?? '-' }}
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
      href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">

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
    min-height:46px;
    border:1px solid #dce6f1;
    border-left:3px solid #007bff;
    background:#f6faff;
    border-radius:7px;
    padding:6px 10px;
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:10px;
}

.sis20-metric-label{
    font-size:12px;
    color:#5f6b76;
    white-space:nowrap;
}

.sis20-metric-value{
    font-size:24px;
    font-weight:700;
    color:#007bff;
    white-space:nowrap;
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
    font-size:12px;
    color:#6c757d;
    margin-top:2px;
}

.sis20-legend{
    display:flex;
    align-items:center;
    gap:12px;
    font-size:11px;
    color:#6c757d;
}

.sis20-legend span{
    white-space:nowrap;
}

.sis20-legend i{
    font-size:8px;
    margin-right:3px;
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

.paciente-nome{
    font-size:12.5px;
    font-weight:600;
    color:#343a40;
}

.setor-cell,
.profissional-cell{
    font-size:12px;
    color:#59636e;
}

.data-cell{
    color:#59636e;
    font-size:12px;
}

.sis20-status{
    padding:4px 7px;
    border-radius:5px;
    font-size:11px;
    font-weight:600;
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
        font-size:11px;
    }

    .sis20-btn-voltar{
        flex-shrink:0;
        font-size:12px;
    }

    .sis20-filter-body,
    .sis20-table-body{
        padding:10px;
    }

    .sis20-metric{
        align-items:flex-start;
        flex-direction:column;
        gap:2px;
    }

    .sis20-table-top{
        align-items:flex-start;
        flex-direction:column;
    }

    .sis20-legend{
        flex-wrap:wrap;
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

    $('#table-finalizados').DataTable({

        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        responsive: true,
        autoWidth: false,
        scrollX: true,
        pageLength: 25,

        order: [
            [3, "desc"]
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
                    'Fila_Finalizados_Evasao_{{ $dataInicio ?? date("Y-m-d") }}_{{ $dataFim ?? date("Y-m-d") }}',

                exportOptions: {
                    columns: [0, 1, 2, 3, 4, 5]
                }
            }

        ]

    });

});

</script>

@stop
