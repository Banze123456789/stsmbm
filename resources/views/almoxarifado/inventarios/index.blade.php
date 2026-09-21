@extends('adminlte::page')

@section('title', 'Inventários')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-clipboard-check text-primary"></i>

            Inventários

        </h1>


        <small class="text-muted">

            Controle de inventário físico do estoque

        </small>

    </div>


    <div>

        <a href="{{ route('almoxarifado.inventarios.create') }}"
           class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Novo Inventário

        </a>

    </div>


</div>

@stop





@section('content')



<div class="card card-outline card-primary shadow-sm">



    <div class="card-body">



        <div class="table-responsive">



            <table id="table-inventarios"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-primary">



                    <tr>



                        <th width="80">

                            Nº

                        </th>



                        <th>

                            Descrição

                        </th>



                        <th>

                            Responsável

                        </th>



                        <th>

                            Data Abertura

                        </th>



                        <th class="text-center">

                            Status

                        </th>



                        <th width="120">

                            Ação

                        </th>



                    </tr>



                </thead>



                <tbody>
                                @forelse($inventarios as $inventario)


                    <tr>



                        <td>


                            {{ $inventario->id }}


                        </td>





                        <td>


                            {{ $inventario->descricao ?? '-' }}


                        </td>





                        <td>


                            {{ $inventario->usuario->name ?? '-' }}


                        </td>





                        <td>


                            {{ optional($inventario->data_abertura)->format('d/m/Y H:i') }}


                        </td>





                        <td class="text-center">





                            @switch($inventario->status)





                                @case('Aberto')



                                    <span class="badge badge-warning">


                                        Aberto


                                    </span>



                                @break






                                @case('Em contagem')



                                    <span class="badge badge-info">


                                        Em contagem


                                    </span>



                                @break






                                @case('Finalizado')



                                    <span class="badge badge-success">


                                        Finalizado


                                    </span>



                                @break






                                @case('Cancelado')



                                    <span class="badge badge-danger">


                                        Cancelado


                                    </span>



                                @break






                                @default



                                    <span class="badge badge-secondary">


                                        {{ $inventario->status }}


                                    </span>



                            @endswitch





                        </td>









                        <td class="text-center">





                            <a href="{{ route(
                                'almoxarifado.inventarios.show',
                                $inventario->id
                            ) }}"

                            class="btn btn-info btn-sm"

                            title="Visualizar">





                                <i class="fas fa-eye"></i>





                            </a>





                        </td>





                    </tr>





                @empty





                    <tr>





                        <td colspan="6"

                            class="text-center py-5">





                            <i class="fas fa-clipboard fa-3x text-secondary mb-3"></i>





                            <h5>



                                Nenhum inventário encontrado.



                            </h5>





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



    $('#table-inventarios').DataTable({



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