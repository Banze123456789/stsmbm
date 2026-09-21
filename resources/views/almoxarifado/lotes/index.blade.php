@extends('adminlte::page')

@section('title', 'Lotes')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-boxes text-primary"></i>

            Lotes

        </h1>

        <small class="text-muted">

            Controle de Entrada de Materiais

        </small>

    </div>


    <div class="mt-3 mt-md-0">


        <a href="{{ route('almoxarifado.lotes.create') }}"
           class="btn btn-success">


            <i class="fas fa-plus"></i>


            Nova Entrada


        </a>


    </div>


</div>

@stop





@section('content')


<div class="card card-outline card-primary shadow-sm">



    <div class="card-header">


        <form method="GET"
              action="{{ route('almoxarifado.lotes.index') }}">


            <div class="row">


                <div class="col-md-8 mb-2">


                    <input

                        type="text"

                        name="pesquisa"

                        class="form-control"

                        placeholder="Pesquisar material..."

                        value="{{ request('pesquisa') }}">


                </div>



                <div class="col-md-2 mb-2">


                    <button

                        type="submit"

                        class="btn btn-primary btn-block">



                        <i class="fas fa-search"></i>



                        Pesquisar



                    </button>


                </div>




                <div class="col-md-2 mb-2">


                    <a href="{{ route('almoxarifado.lotes.index') }}"

                       class="btn btn-secondary btn-block">


                        Limpar


                    </a>


                </div>



            </div>


        </form>


    </div>



    <div class="card-body">



        <div class="table-responsive">



            <table id="table-lotes"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-primary">



                    <tr>


                        <th>

                            Material

                        </th>


                        <th>

                            Fornecedor

                        </th>


                        <th>

                            NF

                        </th>


                        <th class="text-center">

                            Entrada

                        </th>


                        <th class="text-center">

                            Quantidade

                        </th>


                        <th class="text-center">

                            Saldo

                        </th>


                        <th class="text-right">

                            Valor Unitário

                        </th>


                        <th width="130" class="text-center">

                            Ações

                        </th>


                    </tr>


                </thead>
                                <tbody>


                @forelse($lotes as $lote)


                    <tr>


                     <td>

                        @if($lote->material)

                            <strong>{{ $lote->material->nome }}</strong>

                            @if(!empty($lote->material->marca))
                                <br>
                                <small class="text-muted">
                                    <strong>Marca:</strong> {{ $lote->material->marca }}
                                </small>
                            @endif

                            @if(!empty($lote->material->modelo))
                                <br>
                                <small class="text-muted">
                                    <strong>Modelo:</strong> {{ $lote->material->modelo }}
                                </small>
                            @endif

                        @else

                            -

                        @endif

                    </td>


                        <td>

                            {{ optional($lote->fornecedor)->razao_social ?? '-' }}

                        </td>


                        <td>

                            {{ $lote->nota_fiscal ?? '-' }}

                        </td>


                        <td class="text-center">

                            {{ \Carbon\Carbon::parse($lote->data_entrada)->format('d/m/Y') }}

                        </td>


                        <td class="text-center">

                            {{ number_format($lote->quantidade,0,',','.') }}

                        </td>


                        <td class="text-center">


                            @if($lote->saldo > 0)


                                <span class="badge badge-success">


                                    {{ number_format($lote->saldo,0,',','.') }}


                                </span>


                            @else


                                <span class="badge badge-danger">


                                    Esgotado


                                </span>


                            @endif


                        </td>


                        <td class="text-right">


                            @if($lote->valor_unitario)


                                R$

                                {{ number_format(
                                    $lote->valor_unitario,
                                    2,
                                    ',',
                                    '.'
                                ) }}


                            @else

                                -

                            @endif


                        </td>



                        <td class="text-center">



                            <a href="{{ route('almoxarifado.lotes.edit',$lote->id) }}"

                               class="btn btn-warning btn-sm"

                               title="Editar">



                                <i class="fas fa-edit"></i>



                            </a>






                            <form

                                id="form-excluir-{{ $lote->id }}"

                                action="{{ route('almoxarifado.lotes.destroy',$lote->id) }}"

                                method="POST"

                                class="d-inline">



                                @csrf


                                @method('DELETE')






                                <button

                                    type="button"

                                    class="btn btn-danger btn-sm btn-excluir"

                                    data-form="form-excluir-{{ $lote->id }}"

                                    title="Excluir">



                                    <i class="fas fa-trash"></i>



                                </button>





                            </form>



                        </td>



                    </tr>



                @empty



                    <tr>



                        <td colspan="8">



                            <div class="text-center py-5">



                                <i class="fas fa-box-open fa-3x text-secondary mb-3"></i>



                                <h5>


                                    Nenhum lote cadastrado.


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



    $('#table-lotes').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[


            [10,25,50,100,-1],


            [10,25,50,100,"Todos"]


        ],




        order:[

            [0,'asc']

        ],





        language:{



            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"



        }



    });






    $('.btn-excluir').click(function(e){



        e.preventDefault();




        let form = document.getElementById(

            $(this).data('form')

        );





        Swal.fire({



            title:'Confirma a exclusão?',




            text:'Este lote será removido.',




            icon:'warning',




            showCancelButton:true,




            confirmButtonColor:'#dc3545',




            cancelButtonColor:'#6c757d',




            confirmButtonText:'Excluir',




            cancelButtonText:'Cancelar'



        }).then((result)=>{





            if(result.isConfirmed){



                form.submit();



            }





        });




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
