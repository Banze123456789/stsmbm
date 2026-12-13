@extends('adminlte::page')

@section('title', 'Ranking de Atendimento')

@section('content_header')
<div class="sis20-page-header">
    <div>
        <h1>
            <i class="fas fa-trophy mr-2"></i>
            Ranking de Atendimentos Finalizados
        </h1>
        <div class="sis20-subtitle">
            Quantidade de atendimentos finalizados e tempo médio por usuário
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
                <div class="sis20-card-title">Filtros do ranking</div>
                <div class="sis20-card-subtitle">
                    Selecione o período para consultar os atendimentos finalizados
                </div>
            </div>
        </div>
    </div>

    <div class="card-body sis20-filter-body">

        <form method="GET">

            <div class="row align-items-end">

                <div class="col-12 col-md-3">
                    <label class="sis20-label">Data Início</label>
                    <input type="date"
                           name="data_inicio"
                           class="form-control sis20-input"
                           value="{{ $data_inicio }}">
                </div>

                <div class="col-12 col-md-3 mt-2 mt-md-0">
                    <label class="sis20-label">Data Fim</label>
                    <input type="date"
                           name="data_fim"
                           class="form-control sis20-input"
                           value="{{ $data_fim }}">
                </div>

                <div class="col-12 col-md-2 mt-2 mt-md-0">
                    <button type="submit" class="btn btn-primary btn-block sis20-btn">
                        <i class="fas fa-search mr-1"></i> Pesquisar
                    </button>
                </div>

                <div class="col-12 col-md-4 mt-2 mt-md-0">
                    <div class="sis20-metric">
                        <div class="sis20-metric-label">
                            <i class="fas fa-users mr-1"></i> Usuários no Ranking
                        </div>
                        <div class="sis20-metric-value">
                            {{ count($relatorio) }}
                        </div>
                    </div>
                </div>

            </div>

        </form>

        <div class="sis20-notice sis20-notice-warning mt-3">
            <i class="fas fa-exclamation-triangle"></i>
            <div>
                <strong>Atenção:</strong>
                período máximo permitido para consulta:
                <strong>3 meses</strong>.
            </div>
        </div>

    </div>

    <div class="sis20-section-divider"></div>

    <div class="card-body sis20-table-body">

        <div class="sis20-table-top">
            <div>
                <div class="sis20-section-title">
                    <i class="fas fa-trophy mr-1"></i> Ranking
                </div>
                <div class="sis20-section-subtitle">
                    Atendimentos finalizados no período selecionado
                </div>
            </div>

            <div class="sis20-legend">
                <span class="legend-item">
                    <span class="position-medal">🥇</span> Top 1
                </span>
                <span class="legend-item">
                    <span class="position-medal">🥈</span> Top 2
                </span>
                <span class="legend-item">
                    <span class="position-medal">🥉</span> Top 3
                </span>
            </div>
        </div>

        <div class="table-responsive">
            <table id="table-ranking"
                   class="table table-bordered table-hover nowrap sis20-table"
                   style="width:100%">

                <thead>
                    <tr>
                        <th>POSIÇÃO</th>
                        <th>USUÁRIO</th>
                        <th>TOTAL FINALIZADOS</th>
                        <th>TEMPO MÉDIO</th>
                    </tr>
                </thead>

                <tbody>

                @php
                    $posicao = 1;
                @endphp

                @foreach($relatorio as $item)

                    <tr>

                        <td class="text-center">
                            @if($posicao == 1)
                                <span class="position-badge position-1">
                                    🥇 <strong>TOP 1</strong>
                                </span>
                            @elseif($posicao == 2)
                                <span class="position-badge position-2">
                                    🥈 <strong>TOP 2</strong>
                                </span>
                            @elseif($posicao == 3)
                                <span class="position-badge position-3">
                                    🥉 <strong>TOP 3</strong>
                                </span>
                            @else
                                <span class="position-number">
                                    #{{ $posicao }}
                                </span>
                            @endif
                        </td>

                        <td>
                            <div class="usuario-cell">

                                @if(!empty($item->foto))

                                    <img src="{{ asset('storage/'.$item->foto) }}"
                                         alt="Foto"
                                         class="usuario-avatar"
                                         width="38"
                                         height="38"
                                         style="object-fit:cover;">

                                @else

                                    <img src="{{ asset('assets/img/avatar.png') }}"
                                         class="usuario-avatar"
                                         width="38"
                                         height="38"
                                         style="object-fit:cover;"
                                         alt="Sem foto">

                                @endif

                                <span class="usuario-nome">
                                    {{ $item->nome }}
                                </span>

                            </div>
                        </td>

                        <td class="text-center">
                            <span class="finalizados-cell">
                                {{ $item->total_finalizados }}
                            </span>
                        </td>

                        <td class="text-center">
                            <span class="tempo-cell">
                                <i class="fas fa-clock mr-1"></i>
                                {{ $item->tempo_medio }}
                            </span>
                        </td>

                    </tr>

                    @php
                        $posicao++;
                    @endphp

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
    background:#fff7df;
    color:#d39e00;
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

.sis20-legend{
    display:flex;
    align-items:center;
    gap:10px;
    font-size:11px;
    color:#6c757d;
}

.legend-item{
    display:inline-flex;
    align-items:center;
    gap:3px;
}

.position-medal{
    font-size:12px;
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

.position-badge{
    display:inline-flex;
    align-items:center;
    gap:4px;
    padding:4px 8px;
    border-radius:5px;
    font-size:11px;
    white-space:nowrap;
}

.position-1{
    background:#fff7df;
    color:#946c00;
}

.position-2{
    background:#f1f3f5;
    color:#5f6368;
}

.position-3{
    background:#fff0e5;
    color:#9a5b2b;
}

.position-number{
    font-size:12px;
    font-weight:600;
    color:#6c757d;
}

.usuario-cell{
    display:flex;
    align-items:center;
    min-width:180px;
}

.usuario-avatar{
    width:38px;
    height:38px;
    border-radius:50%;
    object-fit:cover;
    margin-right:9px;
    box-shadow:0 1px 4px rgba(0,0,0,.15);
}

.usuario-nome{
    font-size:12.5px;
    font-weight:600;
    color:#343a40;
}

.finalizados-cell{
    display:inline-flex;
    align-items:center;
    justify-content:center;
    min-width:34px;
    padding:3px 8px;
    border-radius:5px;
    background:#eef5ff;
    color:#0069d9;
    font-size:12px;
    font-weight:700;
}

.tempo-cell{
    display:inline-flex;
    align-items:center;
    padding:3px 7px;
    border-radius:5px;
    background:#f1f8f3;
    color:#278447;
    font-weight:600;
    font-size:12px;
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

    .sis20-metric-value{
        font-size:22px;
    }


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

    $('#table-ranking').DataTable({

        language: {
            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        responsive: true,
        autoWidth: false,
        scrollX: true,

        pageLength: 25,

        order: [],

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
                    'Ranking_Atendimentos_{{ $data_inicio }}_{{ $data_fim }}',

                exportOptions: {
                    columns: [0, 1, 2, 3]
                }
            }

        ]

    });

});

</script>

@stop
