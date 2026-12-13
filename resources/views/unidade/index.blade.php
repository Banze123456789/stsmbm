@extends('adminlte::page')

@section('title', 'Listar Unidades')


@section('content_header')

<div class="sis20-page-head">
    <div class="sis20-title-area">
        <div class="sis20-title-icon">
            <i class="fas fa-hospital-alt"></i>
        </div>
        <div>
            <h1>Listar Unidades</h1>
            <div class="sis20-subtitle">Cadastro e consulta das unidades do SIS20</div>
        </div>
    </div>

    <a href="{{ route('unidades.create') }}" class="btn btn-success sis20-btn-new">
        <i class="fas fa-plus mr-1"></i> Nova Unidade
    </a>
</div>

@stop






@section('content')


@php
    /*
     * Indicadores do cadastro de unidades.
     * Mantidos somente com dados já disponíveis na coleção $unidades.
     */
    $totalUnidades = $unidades->count();

    $unidadesCejam = $unidades->filter(function ($unidade) {
        return strtolower(trim((string) ($unidade->os ?? ''))) === 'cejam';
    });

    $totalSts = $unidades->filter(function ($unidade) {
        return trim((string) ($unidade->id_sts ?? '')) !== '';
    })->pluck('id_sts')->unique()->count();

    $totalCoordenadorias = $unidades->filter(function ($unidade) {
        return trim((string) ($unidade->coordenadoria ?? '')) !== '';
    })->map(function ($unidade) {
        return strtolower(trim((string) $unidade->coordenadoria));
    })->unique()->count();

    $possuiStatusAtivo = $unidades->contains(function ($unidade) {
        return isset($unidade->ativo);
    });

    $unidadesAtivas = $possuiStatusAtivo
        ? $unidades->where('ativo', true)->count()
        : $totalUnidades;
@endphp


<div class="row sis20-kpi-row">
    <div class="col-xl-3 col-md-6 mb-3">
        <div class="sis20-kpi sis20-kpi-blue">
            <div class="sis20-kpi-icon"><i class="fas fa-hospital-alt"></i></div>
            <div class="sis20-kpi-content">
                <span>UNIDADES ATIVAS</span>
                <strong>{{ number_format($unidadesAtivas, 0, ',', '.') }}</strong>
                <small>{{ $possuiStatusAtivo ? 'Cadastro ativo' : 'Unidades cadastradas' }}</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="sis20-kpi sis20-kpi-green">
            <div class="sis20-kpi-icon"><i class="fas fa-building"></i></div>
            <div class="sis20-kpi-content">
                <span>UNIDADES CEJAM</span>
                <strong>{{ number_format($unidadesCejam->count(), 0, ',', '.') }}</strong>
                <small>Vínculo institucional CEJAM</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="sis20-kpi sis20-kpi-orange">
            <div class="sis20-kpi-icon"><i class="fas fa-map-marker-alt"></i></div>
            <div class="sis20-kpi-content">
                <span>STS</span>
                <strong>{{ number_format($totalSts, 0, ',', '.') }}</strong>
                <small>Supervisões territoriais</small>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-3">
        <div class="sis20-kpi sis20-kpi-purple">
            <div class="sis20-kpi-icon"><i class="fas fa-sitemap"></i></div>
            <div class="sis20-kpi-content">
                <span>COORDENADORIAS</span>
                <strong>{{ number_format($totalCoordenadorias, 0, ',', '.') }}</strong>
                <small>Estruturas cadastradas</small>
            </div>
        </div>
    </div>
</div>


<div class="card sis20-unit-card">
    <div class="card-header sis20-card-header">
        <div class="sis20-card-title">
            <span class="sis20-card-icon"><i class="fas fa-list"></i></span>
            <div>
                <div class="sis20-card-title-main">Relação de Unidades</div>
                <div class="sis20-card-title-sub">Consulte os dados cadastrais e acesse a edição</div>
            </div>
        </div>
        <div class="sis20-total">
            <span class="sis20-total-label">TOTAL</span>
            <strong>{{ $unidades->count() }}</strong>
        </div>
    </div>





    <div class="card-body">


        <div class="table-responsive">


            <table id="table-roles"
                   class="table table-hover align-middle sis20-unidades-table"
                   style="width:100%">



                <thead class="thead-light">


                    <tr>


                        <th><i class="fas fa-id-card mr-1"></i> CNES</th>


                        <th><i class="fas fa-hospital mr-1"></i> Unidade</th>


                        <th><i class="fas fa-coins mr-1"></i> Centro de Custo</th>


                        <th><i class="fas fa-user-tie mr-1"></i> Responsável</th>


                        <th><i class="fas fa-envelope mr-1"></i> E-mail</th>


                        <th width="80" class="text-center">
                            Ação
                        </th>


                    </tr>


                </thead>






                <tbody>



                    @foreach($unidades as $unidade)


                    <tr>


                        <td><span class="sis20-cnes">{{ $unidade->cnes }}</span></td>




                        <td><span class="sis20-unit-name">{{ $unidade->unidade }}</span></td>





                        <td>

                            {{ $unidade->centro_custo ?? '-' }}

                        </td>





                        <td><span class="sis20-secondary">{{ $unidade->responsavel }}</span></td>





                        <td><span class="sis20-email"><i class="fas fa-envelope mr-1"></i>{{ $unidade->email }}</span></td>





                        <td class="text-center">


                            <a href="{{ route('unidades.edit',$unidade->idunidade) }}"
                               class="btn btn-warning btn-sm sis20-btn-edit"
                               title="Editar Unidade">


                                <i class="fas fa-edit"></i>


                            </a>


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
/* Indicadores */
.sis20-kpi-row{margin-left:-6px;margin-right:-6px;margin-bottom:2px;}
.sis20-kpi-row>[class*="col-"]{padding-left:6px;padding-right:6px;}
.sis20-kpi{
    min-height:82px;
    border:1px solid #e4e9ef;
    border-radius:11px;
    background:#fff;
    display:flex;
    align-items:center;
    gap:11px;
    padding:12px 13px;
    box-shadow:0 4px 15px rgba(31,45,61,.055);
    position:relative;
    overflow:hidden;
    transition:transform .16s ease,box-shadow .16s ease;
}
.sis20-kpi:hover{transform:translateY(-2px);box-shadow:0 7px 20px rgba(31,45,61,.09);}
.sis20-kpi:after{
    content:"";
    position:absolute;
    right:-20px;
    top:-26px;
    width:75px;
    height:75px;
    border-radius:50%;
    background:currentColor;
    opacity:.045;
}
.sis20-kpi-icon{
    width:43px;height:43px;border-radius:10px;
    display:flex;align-items:center;justify-content:center;
    font-size:17px;flex:0 0 auto;
}
.sis20-kpi-content{min-width:0;display:flex;flex-direction:column;}
.sis20-kpi-content span{font-size:10px;font-weight:700;letter-spacing:.45px;color:#7c8792;line-height:1.2;}
.sis20-kpi-content strong{font-size:24px;line-height:1.05;margin:3px 0 2px;color:#263238;font-weight:700;}
.sis20-kpi-content small{font-size:10.5px;color:#98a2ac;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.sis20-kpi-blue{color:#007bff;}
.sis20-kpi-blue .sis20-kpi-icon{background:#eef5ff;color:#007bff;}
.sis20-kpi-green{color:#28a745;}
.sis20-kpi-green .sis20-kpi-icon{background:#edf9f0;color:#28a745;}
.sis20-kpi-orange{color:#e67e22;}
.sis20-kpi-orange .sis20-kpi-icon{background:#fff5ea;color:#e67e22;}
.sis20-kpi-purple{color:#6f42c1;}
.sis20-kpi-purple .sis20-kpi-icon{background:#f4efff;color:#6f42c1;}

/* SIS20 - visual moderno compacto */
.sis20-page-head{
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:16px;
    margin-bottom:16px;
    padding:2px 0;
}
.sis20-title-area{display:flex;align-items:center;gap:11px;min-width:0;}
.sis20-title-icon{
    width:42px;height:42px;display:flex;align-items:center;justify-content:center;
    border-radius:10px;background:linear-gradient(135deg,#007bff,#0062cc);color:#fff;
    box-shadow:0 5px 14px rgba(0,123,255,.20);font-size:18px;flex:0 0 auto;
}
.sis20-page-head h1{font-size:24px;font-weight:700;line-height:1.1;margin:0;color:#263238;}
.sis20-subtitle{font-size:12px;color:#7b8794;margin-top:4px;}
.sis20-btn-new{font-size:12px;font-weight:600;border-radius:7px;padding:8px 13px;box-shadow:0 3px 8px rgba(40,167,69,.16);white-space:nowrap;}
.sis20-unit-card{border:1px solid #e4e9ef;border-radius:11px;overflow:hidden;box-shadow:0 5px 18px rgba(31,45,61,.07);margin-bottom:0;}
.sis20-card-header{min-height:66px;padding:11px 14px;background:#fff;border-bottom:1px solid #e8edf2;display:flex;align-items:center;justify-content:space-between;gap:12px;}
.sis20-card-title{display:flex;align-items:center;gap:10px;min-width:0;}
.sis20-card-icon{width:34px;height:34px;border-radius:8px;background:#eef5ff;color:#007bff;display:flex;align-items:center;justify-content:center;font-size:14px;flex:0 0 auto;}
.sis20-card-title-main{font-size:15px;font-weight:700;color:#37474f;line-height:1.2;}
.sis20-card-title-sub{font-size:11px;color:#8995a1;margin-top:3px;}
.sis20-total{display:flex;align-items:center;gap:9px;padding:5px 9px;border:1px solid #e4eaf0;border-radius:8px;background:#f8fafc;flex:0 0 auto;}
.sis20-total-label{font-size:10px;font-weight:700;color:#8a96a3;letter-spacing:.5px;}
.sis20-total strong{font-size:16px;color:#007bff;line-height:1;}
.sis20-unit-card .card-body{padding:13px 14px 12px;}
.sis20-unidades-table{margin-bottom:0!important;font-size:12.5px;border-collapse:separate;border-spacing:0;}
.sis20-unidades-table thead th{font-size:11.5px;text-transform:none;font-weight:700;color:#66727e;background:#f6f8fa;border-top:0;border-bottom:1px solid #dfe5eb;padding:9px 9px;white-space:nowrap;}
.sis20-unidades-table thead th i{font-size:10px;color:#8b98a5;}
.sis20-unidades-table tbody td{padding:8px 9px;vertical-align:middle;border-color:#edf0f3;}
.sis20-unidades-table tbody tr{transition:background .15s ease,transform .15s ease;}
.sis20-unidades-table tbody tr:hover{background:#f7fbff;}
.sis20-cnes{display:inline-block;font-size:11.5px;font-weight:700;letter-spacing:.2px;color:#52606d;background:#f1f4f7;border:1px solid #e1e6eb;border-radius:5px;padding:3px 6px;}
.sis20-unit-name{font-weight:600;color:#263238;}
.sis20-secondary{color:#596773;}
.sis20-email{font-size:12px;color:#596773;white-space:nowrap;}
.sis20-email i{font-size:10px;color:#8a96a3;}
.sis20-btn-edit{width:31px;height:29px;padding:0!important;display:inline-flex;align-items:center;justify-content:center;border-radius:6px;font-size:12px;box-shadow:none;}
.dataTables_wrapper{width:100%;font-size:12px;}
.dataTables_wrapper .dataTables_filter{margin-bottom:8px;}
.dataTables_wrapper .dataTables_filter label,.dataTables_wrapper .dataTables_length label{font-size:11px;color:#687580;font-weight:600;}
.dataTables_wrapper .dataTables_filter input,.dataTables_wrapper .dataTables_length select{font-size:12px;border:1px solid #dce2e8;border-radius:6px;padding:4px 7px;height:30px;}
.dataTables_wrapper .dataTables_info,.dataTables_wrapper .dataTables_paginate{font-size:11px;margin-top:8px;}
.dataTables_wrapper .dataTables_paginate .paginate_button{font-size:11px!important;padding:4px 8px!important;}
@media(max-width:768px){
    .sis20-kpi{min-height:76px;padding:10px 11px;}
    .sis20-kpi-icon{width:39px;height:39px;font-size:15px;}
    .sis20-kpi-content strong{font-size:21px;}
    .sis20-kpi-content small{font-size:10px;}
    .sis20-page-head{align-items:stretch;flex-direction:column;gap:10px;}
    .sis20-btn-new{width:100%;text-align:center;}
    .sis20-page-head h1{font-size:22px;}
    .sis20-card-header{align-items:flex-start;}
    .sis20-total{margin-left:auto;}
    .sis20-card-title-sub{display:none;}
    .sis20-unit-card .card-body{padding:9px;}
}
@media(max-width:480px){
    .sis20-title-icon{width:38px;height:38px;font-size:16px;}
    .sis20-total-label{display:none;}
    .sis20-card-title-main{font-size:14px;}
}
</style>



@stop







@section('js')


<script>


$(document).ready(function(){



    $('#table-roles').DataTable({


        autoWidth:false,


        scrollX:true,


        pageLength:25,


        order:[

            [1,'asc']

        ],



        language:{


            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"


        }



    });



});



</script>



@stop