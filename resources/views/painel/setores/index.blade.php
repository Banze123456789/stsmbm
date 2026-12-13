@extends('adminlte::page')

@section('title', 'Listar Setores')



@section('content_header')


<div class="sis20-page-header d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1><i class="fas fa-layer-group mr-2"></i>Setores</h1>
        <div class="sis20-subtitle">Gerencie os setores vinculados às unidades do SIS20.</div>
    </div>
    <a href="{{ route('painelsetor.create') }}" class="btn btn-primary sis20-btn-new">
        <i class="fas fa-plus mr-1"></i>Novo Setor
    </a>
</div>


@stop






@section('content')



@php
    // $setores pode ser Collection ou array, então normalizamos antes dos indicadores.
    $setoresCollection = collect($setores);
    $totalSetores = $setoresCollection->count();
    $unidadesComSetor = $setoresCollection->pluck('unidade')->filter()->unique()->count();
@endphp

<div class="row sis20-kpis">
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sis20-kpi-card">
            <div class="sis20-kpi-icon bg-primary"><i class="fas fa-layer-group"></i></div>
            <div class="sis20-kpi-content">
                <span>Total de Setores</span>
                <strong>{{ $totalSetores }}</strong>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sis20-kpi-card">
            <div class="sis20-kpi-icon bg-success"><i class="fas fa-building"></i></div>
            <div class="sis20-kpi-content">
                <span>Unidades com Setores</span>
                <strong>{{ $unidadesComSetor }}</strong>
            </div>
        </div>
    </div>
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="sis20-kpi-card">
            <div class="sis20-kpi-icon bg-info"><i class="fas fa-sitemap"></i></div>
            <div class="sis20-kpi-content">
                <span>Média de Setores por Unidade</span>
                <strong>{{ $unidadesComSetor > 0 ? number_format($totalSetores / $unidadesComSetor, 1, ',', '.') : '0,0' }}</strong>
            </div>
        </div>
    </div>
</div>

<div class="card card-primary sis20-table-card">



    <div class="card-header">


        <h3 class="card-title"><i class="fas fa-list mr-1"></i>Setores cadastrados</h3>


    </div>





    <div class="card-body">





        <div class="table-responsive">



            <table id="table-roles"
                   class="table table-bordered table-hover table-striped nowrap"
                   style="width:100%">



                <thead>


                    <tr>


                        <th>
                            Unidade
                        </th>


                        <th>
                            Setor
                        </th>


                        <th width="100">
                            Editar
                        </th>


                        <th width="100">
                            Apagar
                        </th>



                    </tr>


                </thead>





                <tbody>



                @forelse($setores as $setor)



                    <tr>



                        <td>

                            {{ $setor->unidade }}

                        </td>




                        <td>

                            {{ $setor->setor }}

                        </td>






                        <td class="text-center">


                            <a href="{{ route('painelsetor.edit',
                                $setor->painel_setoresespecialidades_id) }}"
                               class="btn btn-warning btn-sm">


                                <i class="fas fa-edit"></i>

                                <span class="d-none d-md-inline">

                                    Editar

                                </span>


                            </a>


                        </td>







                        <td class="text-center">


                            <form action="{{ route('painelsetor.destroy',
                                $setor->painel_setoresespecialidades_id) }}"
                                  method="POST"
                                  class="form-delete">


                                @csrf

                                @method('DELETE')



                                <button type="submit"
                                        class="btn btn-danger btn-sm">


                                    <i class="fas fa-trash"></i>


                                    <span class="d-none d-md-inline">

                                        Apagar

                                    </span>


                                </button>



                            </form>


                        </td>




                    </tr>





                @empty



                    <tr>


                        <td colspan="4"
                            class="text-center text-danger">


                            Não possui registro cadastrado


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

.sis20-page-header{margin-bottom:14px;}
.sis20-page-header h1{font-size:24px;font-weight:700;margin:0;color:#343a40;line-height:1.2;}
.sis20-subtitle{font-size:12px;color:#6c757d;margin-top:3px;}
.sis20-btn-new{font-size:12px;font-weight:600;border-radius:6px;padding:8px 13px;}
.sis20-kpis{margin-left:-6px;margin-right:-6px;margin-bottom:10px;}
.sis20-kpis>[class*="col-"]{padding-left:6px;padding-right:6px;margin-bottom:10px;}
.sis20-kpi-card{height:72px;background:#fff;border:1px solid #edf0f2;border-radius:9px;box-shadow:0 2px 10px rgba(0,0,0,.055);display:flex;align-items:center;padding:10px 12px;transition:transform .15s ease,box-shadow .15s ease;}
.sis20-kpi-card:hover{transform:translateY(-1px);box-shadow:0 5px 16px rgba(0,0,0,.08);}
.sis20-kpi-icon{width:42px;height:42px;border-radius:8px;display:flex;align-items:center;justify-content:center;color:#fff;font-size:17px;margin-right:11px;flex:0 0 42px;}
.sis20-kpi-content span{display:block;font-size:11px;color:#6c757d;line-height:1.2;margin-bottom:2px;}
.sis20-kpi-content strong{display:block;font-size:22px;line-height:1.1;color:#343a40;font-weight:700;}
.sis20-table-card{border:0;border-radius:10px;box-shadow:0 3px 14px rgba(0,0,0,.07);overflow:hidden;}
.sis20-table-card .card-header{background:#fff;border-bottom:1px solid #edf0f2;padding:13px 16px;}
.sis20-table-card .card-title{font-size:15px;font-weight:600;color:#343a40;margin:0;}
.sis20-table-card .card-body{padding:14px 16px 16px;}
.sis20-table-card .table{margin-bottom:0;}
.sis20-table-card .table thead th{font-size:11.5px;text-transform:uppercase;letter-spacing:.2px;white-space:nowrap;background:#f7f8fa;border-top:0;border-bottom:1px solid #dee2e6;padding:9px 8px;color:#5a6268;}
.sis20-table-card .table tbody td{font-size:12.5px;vertical-align:middle;padding:8px;color:#343a40;}
.sis20-table-card .table tbody tr{transition:background .12s ease;}
.sis20-table-card .table tbody tr:hover{background:#f8fbff;}
.sis20-table-card .btn-sm{font-size:11.5px;padding:5px 9px;border-radius:5px;}
.sis20-table-card .dataTables_wrapper{font-size:12px;}
.sis20-table-card .dataTables_wrapper .dataTables_info,
.sis20-table-card .dataTables_wrapper .dataTables_length,
.sis20-table-card .dataTables_wrapper .dataTables_filter,
.sis20-table-card .dataTables_wrapper .dataTables_paginate{font-size:11px;}
.sis20-table-card .dataTables_wrapper .dataTables_filter input,
.sis20-table-card .dataTables_wrapper .dataTables_length select{font-size:11.5px;border-radius:5px;}
@media(max-width:576px){
 .sis20-page-header{align-items:stretch!important;}
 .sis20-page-header h1{font-size:21px;}
 .sis20-btn-new{width:100%;margin-top:10px;text-align:center;}
 .sis20-kpi-card{height:68px;}
 .sis20-table-card .card-body{padding:10px;}
}

</style>
@stop

@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(document).ready(function(){





    $('.form-delete').on('submit',function(e){


        e.preventDefault();


        let form = this;



        Swal.fire({


            title:'Tem certeza?',


            text:'Essa ação não poderá ser desfeita!',


            icon:'warning',


            showCancelButton:true,


            confirmButtonColor:'#d33',


            cancelButtonColor:'#3085d6',


            confirmButtonText:'Sim, apagar!',


            cancelButtonText:'Cancelar'



        }).then((result)=>{



            if(result.isConfirmed){


                form.submit();


            }



        });



    });







    $('#table-roles').DataTable({



        responsive:true,


        autoWidth:false,


        pageLength:25,



        language:{


            url:

            "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"



        }



    });





});



</script>


@stop