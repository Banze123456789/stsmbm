@extends('adminlte::page')

@section('title', 'Categorias de Equipamentos')

@section('content_header')

<div class="sis20-index-header">
    <div class="sis20-title-zone">
        <div class="sis20-title-icon">
            <i class="fas fa-tags"></i>
        </div>
        <div>
            <div class="sis20-kicker">CONTROLE DE EQUIPAMENTOS</div>
            <h1>Categorias de Equipamentos</h1>
            <p>Organização das categorias utilizadas no patrimônio de equipamentos.</p>
        </div>
    </div>

    <a href="{{ route('categorias.create') }}" class="btn btn-primary sis20-head-button">
        <i class="fas fa-plus"></i>
        <span>Nova Categoria</span>
    </a>
</div>

@stop


@section('content')

@php
    $categoriasCollection = collect($categorias ?? []);
    $totalCategorias = $categoriasCollection->count();
    $ativas = $categoriasCollection->filter(function ($categoria) {
        return (bool) $categoria->ativo;
    })->count();
    $inativas = $totalCategorias - $ativas;
@endphp

<div class="container-fluid px-0">

    <div class="row sis20-kpis">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-blue">
                <div class="sis20-kpi-icon"><i class="fas fa-tags"></i></div>
                <div class="sis20-kpi-content">
                    <span>Total de Categorias</span>
                    <strong>{{ $totalCategorias }}</strong>
                    <small>cadastros disponíveis</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-green">
                <div class="sis20-kpi-icon"><i class="fas fa-check-circle"></i></div>
                <div class="sis20-kpi-content">
                    <span>Categorias Ativas</span>
                    <strong>{{ $ativas }}</strong>
                    <small>em utilização</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-red">
                <div class="sis20-kpi-icon"><i class="fas fa-times-circle"></i></div>
                <div class="sis20-kpi-content">
                    <span>Categorias Inativas</span>
                    <strong>{{ $inativas }}</strong>
                    <small>fora de utilização</small>
                </div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-xl-3">
            <div class="sis20-kpi kpi-purple">
                <div class="sis20-kpi-icon"><i class="fas fa-chart-pie"></i></div>
                <div class="sis20-kpi-content">
                    <span>Taxa de Ativação</span>
                    <strong>{{ $totalCategorias > 0 ? number_format(($ativas / $totalCategorias) * 100, 0, ',', '.') : 0 }}%</strong>
                    <small>categorias ativas</small>
                </div>
            </div>
        </div>
    </div>

    <div class="sis20-main-card">

        <div class="sis20-card-head">
            <div class="sis20-card-title">
                <div class="sis20-card-title-icon"><i class="fas fa-list"></i></div>
                <div>
                    <span>CADASTRO</span>
                    <h2>Relação de Categorias</h2>
                </div>
            </div>

            <div class="sis20-card-meta">
                <i class="fas fa-database"></i>
                {{ $totalCategorias }} registro(s)
            </div>
        </div>

        <div class="sis20-card-body">

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                {{ session('success') }}

                <button type="button"
                        class="close"
                        data-dismiss="alert">

                    <span>&times;</span>

                </button>

            </div>

        @endif


        <div class="sis20-table-toolbar">
            <div>
                <strong>Cadastro de categorias</strong>
                <span>Consulte, pesquise e edite as categorias cadastradas.</span>
            </div>
        </div>

        <div class="table-responsive">
        <table id="tabelaCategorias"
               class="table sis20-table nowrap"
               style="width:100%">

            <thead>
                <tr>
                    <th><i class="fas fa-tag"></i> Descrição</th>
                    <th width="140">Status</th>
                    <th width="100" class="text-center">Ações</th>
                </tr>

            </thead>

            <tbody>

                @foreach($categorias as $categoria)

                    <tr>

                        <td>
                            <div class="sis20-category-name">
                                <span class="sis20-category-icon"><i class="fas fa-tag"></i></span>
                                <span>{{ $categoria->descricao }}</span>
                            </div>
                        </td>

                        <td>
                            @if($categoria->ativo)
                                <span class="sis20-status status-active">
                                    <span class="status-dot"></span>
                                    Ativo
                                </span>
                            @else
                                <span class="sis20-status status-inactive">
                                    <span class="status-dot"></span>
                                    Inativo
                                </span>
                            @endif
                        </td>

                        <td class="text-center">
                            <a href="{{ route('categorias.edit',$categoria->id) }}"
                               class="btn btn-sm sis20-action-btn"
                               title="Editar">
                                <i class="fas fa-edit"></i>
                            </a>
                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

    </div>

</div>

@stop


@section('js')

<script>

$(function(){

    $('#tabelaCategorias').DataTable({
        responsive: true,
        autoWidth: false,
        paging: true,
        searching: true,
        info: true,
        ordering: true,
        pageLength: 10,
        lengthMenu: [[10, 25, 50, 100], [10, 25, 50, 100]],
        pagingType: 'full_numbers',
        order: [[0, 'asc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json'
        }
    });

});

</script>

@stop

@section('css')
<style>
.sis20-index-header{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    margin-bottom:18px;
}
.sis20-title-zone{
    display:flex;
    align-items:center;
    gap:13px;
}
.sis20-title-icon{
    width:48px;
    height:48px;
    border-radius:14px;
    background:#f0f5ff;
    color:#007bff;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:20px;
}
.sis20-kicker{
    font-size:10px;
    font-weight:700;
    letter-spacing:.9px;
    color:#87929d;
}
.sis20-index-header h1{
    margin:2px 0 0;
    font-size:24px;
    font-weight:700;
    color:#273442;
}
.sis20-index-header p{
    margin:3px 0 0;
    font-size:12px;
    color:#7c8793;
}
.sis20-head-button{
    height:38px;
    border-radius:10px;
    padding:0 15px;
    display:inline-flex;
    align-items:center;
    gap:7px;
    font-size:12px;
    font-weight:600;
    box-shadow:0 5px 14px rgba(0,123,255,.18);
}
.sis20-kpis{
    margin-left:-7px;
    margin-right:-7px;
    margin-bottom:15px;
}
.sis20-kpis>[class*="col-"]{
    padding-left:7px;
    padding-right:7px;
    margin-bottom:14px;
}
.sis20-kpi{
    min-height:104px;
    height:100%;
    padding:16px;
    border:1px solid #e6ebf0;
    border-radius:15px;
    background:#fff;
    box-shadow:0 4px 16px rgba(33,37,41,.045);
    display:flex;
    align-items:center;
    gap:13px;
    position:relative;
    overflow:hidden;
}
.sis20-kpi:after{
    content:"";
    position:absolute;
    width:66px;
    height:66px;
    border-radius:50%;
    right:-21px;
    top:-21px;
    background:rgba(0,0,0,.018);
}
.sis20-kpi-icon{
    width:43px;
    height:43px;
    min-width:43px;
    border-radius:12px;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:17px;
}
.kpi-blue .sis20-kpi-icon{background:#edf5ff;color:#007bff}
.kpi-green .sis20-kpi-icon{background:#ecf9f0;color:#28a745}
.kpi-red .sis20-kpi-icon{background:#fff0f1;color:#dc3545}
.kpi-purple .sis20-kpi-icon{background:#f2edff;color:#6f42c1}
.sis20-kpi-content span{
    display:block;
    font-size:10.5px;
    font-weight:600;
    color:#7b8794;
}
.sis20-kpi-content strong{
    display:block;
    margin-top:2px;
    font-size:24px;
    line-height:1.15;
    color:#273442;
}
.sis20-kpi-content small{
    display:block;
    margin-top:3px;
    font-size:10px;
    color:#9aa3ad;
}
.sis20-main-card{
    background:#fff;
    border:1px solid #e6eaee;
    border-radius:16px;
    box-shadow:0 5px 20px rgba(33,37,41,.055);
    overflow:hidden;
}
.sis20-card-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:14px;
    padding:16px 20px;
    border-bottom:1px solid #edf0f3;
}
.sis20-card-title{
    display:flex;
    align-items:center;
    gap:11px;
}
.sis20-card-title-icon{
    width:36px;
    height:36px;
    border-radius:10px;
    background:#f2f5f8;
    color:#536273;
    display:flex;
    align-items:center;
    justify-content:center;
    font-size:14px;
}
.sis20-card-title span{
    display:block;
    font-size:9.5px;
    font-weight:700;
    letter-spacing:.8px;
    color:#99a3ad;
}
.sis20-card-title h2{
    margin:2px 0 0;
    font-size:15px;
    font-weight:700;
    color:#2d3946;
}
.sis20-card-meta{
    font-size:10.5px;
    color:#7a8591;
    background:#f7f8fa;
    border:1px solid #e9edf1;
    padding:6px 10px;
    border-radius:20px;
    white-space:nowrap;
}
.sis20-card-meta i{margin-right:4px;color:#7f8a95}
.sis20-card-body{padding:18px 20px 20px}
.sis20-table-toolbar{
    display:flex;
    align-items:center;
    justify-content:space-between;
    padding:10px 12px;
    margin-bottom:12px;
    border:1px solid #edf0f2;
    border-radius:10px;
    background:#fafbfc;
}
.sis20-table-toolbar strong{
    font-size:11.5px;
    color:#465260;
}
.sis20-table-toolbar span{
    display:block;
    margin-top:2px;
    font-size:10px;
    color:#8d98a3;
}
.sis20-table{
    margin-bottom:0;
    border-collapse:separate;
    border-spacing:0;
}
.sis20-table thead th{
    padding:11px 10px;
    background:#f7f9fb;
    border-top:0;
    border-bottom:1px solid #e8edf1;
    color:#6d7884;
    font-size:10.5px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:.35px;
    white-space:nowrap;
}
.sis20-table thead th i{
    margin-right:4px;
    font-size:10px;
    color:#8995a0;
}
.sis20-table tbody td{
    padding:11px 10px;
    border-top:1px solid #f0f2f4;
    color:#394551;
    font-size:12px;
    vertical-align:middle;
}
.sis20-table tbody tr{transition:background .15s ease}
.sis20-table tbody tr:hover{background:#fbfdff}
.sis20-category-name{
    display:flex;
    align-items:center;
    gap:9px;
    font-weight:600;
    color:#34404d;
}
.sis20-category-icon{
    width:29px;
    height:29px;
    border-radius:8px;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    background:#eef5ff;
    color:#007bff;
    font-size:11px;
}
.sis20-status{
    display:inline-flex;
    align-items:center;
    gap:6px;
    padding:5px 9px;
    border-radius:20px;
    font-size:10.5px;
    font-weight:600;
}
.status-active{
    background:#ecf8ef;
    color:#238a3d;
}
.status-inactive{
    background:#fff0f1;
    color:#c82333;
}
.status-dot{
    width:7px;
    height:7px;
    border-radius:50%;
    display:inline-block;
}
.status-active .status-dot{background:#28a745}
.status-inactive .status-dot{background:#dc3545}
.sis20-action-btn{
    width:31px;
    height:31px;
    padding:0;
    border:0;
    border-radius:8px;
    background:#fff4d9;
    color:#9a6a00;
    display:inline-flex;
    align-items:center;
    justify-content:center;
    font-size:11px;
}
.sis20-action-btn:hover{
    background:#f4e3b8;
    color:#795500;
}
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter{
    margin-bottom:10px;
}
.dataTables_wrapper .dataTables_length label,
.dataTables_wrapper .dataTables_filter label,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate{
    font-size:11px;
    color:#707b86;
}
.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input{
    font-size:11px;
    border:1px solid #dfe5eb;
    border-radius:8px;
    padding:4px 7px;
    box-shadow:none;
}
.dataTables_wrapper .dataTables_paginate .paginate_button{
    font-size:11px !important;
    border-radius:7px !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button.current{
    background:#007bff !important;
    border-color:#007bff !important;
    color:#fff !important;
}
.dataTables_wrapper .dataTables_paginate .paginate_button:hover{
    background:#eef5ff !important;
    border-color:#dbe9ff !important;
    color:#007bff !important;
}
@media(max-width:767px){
    .sis20-index-header{
        flex-direction:column;
        align-items:stretch;
    }
    .sis20-head-button{
        width:100%;
        justify-content:center;
    }
    .sis20-title-icon{
        width:42px;
        height:42px;
        font-size:18px;
    }
    .sis20-index-header h1{font-size:21px}
    .sis20-card-head{
        align-items:flex-start;
        flex-direction:column;
        padding:15px;
    }
    .sis20-card-body{padding:14px}
    .sis20-kpi{min-height:92px}
    .sis20-kpi-content strong{font-size:22px}
}
</style>
@stop
