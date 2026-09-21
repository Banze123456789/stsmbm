@extends('adminlte::page')

@section('title', 'Movimentações')


@section('content_header')


<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">


    <div>


        <h1 class="mb-0">


            <i class="fas fa-exchange-alt text-primary"></i>


            Movimentações


        </h1>



        <small class="text-muted">


            Histórico de movimentações do estoque


        </small>



    </div>



</div>


@stop







@section('content')



<div class="card card-outline card-primary shadow-sm">



    <div class="card-header">



        <form method="GET"
              action="{{ route('almoxarifado.movimentacoes.index') }}">



            <div class="row">



                <div class="col-md-10 mb-2">



                    <input

                        type="text"

                        class="form-control"

                        name="pesquisa"

                        placeholder="Pesquisar material..."

                        value="{{ request('pesquisa') }}">



                </div>





                <div class="col-md-2 mb-2">



                    <button

                        class="btn btn-primary btn-block">



                        <i class="fas fa-search"></i>



                        Pesquisar



                    </button>



                </div>



            </div>



        </form>



    </div>





    <div class="card-body">



        <div class="table-responsive">



            <table id="table-movimentacoes"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-primary">



                    <tr>



                        <th width="170">

                            Data/Hora

                        </th>



                        <th>

                            Material

                        </th>



                        <th>

                            Unidade Destino

                        </th>



                        <th>

                            Centro de Custo

                        </th>



                        <th width="120">

                            Tipo

                        </th>



                        <th class="text-center">

                            Quantidade

                        </th>



                        <th class="text-center">

                            Saldo Antes

                        </th>



                        <th class="text-center">

                            Saldo Depois

                        </th>



                        <th>

                            Usuário

                        </th>



                        <th>

                            Origem

                        </th>



                    </tr>



                </thead>
                                <tbody>


                @forelse($movimentacoes as $mov)


                    <tr>



                        <td>


                            {{ optional($mov->created_at)->format('d/m/Y H:i') }}


                        </td>





                        <td>


                            {{ optional($mov->lote->material)->nome ?? '-' }}


                        </td>





                        <td>


                            {{ optional($mov->unidade)->unidade ?? '-' }}


                        </td>





                        <td>


                            {{ optional($mov->unidade)->centro_custo ?? '-' }}


                        </td>





                        <td>



                            @switch($mov->tipo_movimentacao)



                                @case('ENTRADA')


                                    <span class="badge badge-success">


                                        Entrada


                                    </span>


                                @break





                                @case('SAIDA')


                                    <span class="badge badge-danger">


                                        Saída


                                    </span>


                                @break





                                @case('AJUSTE')


                                    <span class="badge badge-warning">


                                        Ajuste


                                    </span>


                                @break





                                @default


                                    <span class="badge badge-secondary">


                                        {{ $mov->tipo_movimentacao }}


                                    </span>



                            @endswitch



                        </td>







                        <td class="text-center">


                            {{ number_format(
                                $mov->quantidade,
                                0,
                                ',',
                                '.'
                            ) }}



                        </td>





                        <td class="text-center">


                            {{ number_format(
                                $mov->saldo_anterior,
                                0,
                                ',',
                                '.'
                            ) }}



                        </td>





                        <td class="text-center">


                            {{ number_format(
                                $mov->saldo_posterior,
                                0,
                                ',',
                                '.'
                            ) }}



                        </td>





                        <td>


                            {{ optional($mov->usuario)->name ?? '-' }}


                        </td>





                        <td>


                            {{ $mov->origem }}


                        </td>



                    </tr>



                @empty



                    <tr>



                        <td colspan="10">



                            <div class="text-center py-5">



                                <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>



                                <h5>



                                    Nenhuma movimentação encontrada.



                                </h5>



                            </div>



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


.table td,
.table th{

    vertical-align: middle;

}



.dataTables_wrapper{

    width:100%;

}



.dataTables_filter{

    margin-bottom:10px;

}



.dataTables_length{

    margin-bottom:10px;

}



.dataTables_paginate{

    margin-top:10px;

}



table.dataTable tbody tr:hover{

    background-color:#f5f5f5;

}



.btn-sm{

    margin:2px;

}



</style>


@stop







@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>




<script>


$(document).ready(function(){



    $('#table-movimentacoes').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[


            [10,25,50,100,-1],


            [10,25,50,100,"Todos"]


        ],





        order:[


            [0,'desc']


        ],





        language:{



            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"



        }



    });



});








@if(session('success'))



Swal.fire({



    toast:true,



    position:'top-end',



    icon:'success',



    title:"{{ session('success') }}",



    showConfirmButton:false,



    timer:3000,



    timerProgressBar:true



});



@endif







@if(session('error'))



Swal.fire({



    icon:'error',



    title:'Erro',



    text:"{{ session('error') }}"



});



@endif





</script>


@stop
