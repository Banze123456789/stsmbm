@extends('adminlte::page')

@section('title', 'Tipos de Materiais')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-tags text-primary"></i>

            Tipos de Materiais

        </h1>


        <small class="text-muted">

            Almoxarifado de Informática

        </small>

    </div>



    <div class="mt-3 mt-md-0">


        <a href="{{ route('almoxarifado.tipos.create') }}"
           class="btn btn-success">


            <i class="fas fa-plus"></i>


            Novo Tipo


        </a>


    </div>



</div>

@stop







@section('content')



<div class="card card-outline card-primary shadow-sm">



    <div class="card-header">


        <form method="GET"
              action="{{ route('almoxarifado.tipos.index') }}">



            <div class="row">



                <div class="col-12 col-md-8 mb-2">


                    <input

                        type="text"

                        class="form-control"

                        name="pesquisa"

                        placeholder="Pesquisar..."

                        value="{{ request('pesquisa') }}">


                </div>





                <div class="col-6 col-md-2 mb-2">


                    <button

                        type="submit"

                        class="btn btn-primary btn-block">



                        <i class="fas fa-search"></i>



                        Pesquisar



                    </button>


                </div>





                <div class="col-6 col-md-2 mb-2">


                    <a href="{{ route('almoxarifado.tipos.index') }}"

                       class="btn btn-secondary btn-block">



                        Limpar



                    </a>


                </div>




            </div>



        </form>


    </div>







    <div class="card-body">



        <div class="table-responsive">



            <table id="table-tipos"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-primary">



                    <tr>



                        <th width="70">

                            ID

                        </th>



                        <th>

                            Nome

                        </th>



                        <th>

                            Descrição

                        </th>



                        <th width="120">

                            Situação

                        </th>



                        <th width="130" class="text-center">

                            Ações

                        </th>



                    </tr>



                </thead>
                                <tbody>


                @forelse($tipos as $tipo)



                    <tr>



                        <td>

                            {{ $tipo->id }}

                        </td>





                        <td>

                            {{ $tipo->nome }}

                        </td>





                        <td>

                            {{ $tipo->descricao }}

                        </td>





                        <td>



                            @if($tipo->ativo)



                                <span class="badge badge-success">

                                    Ativo

                                </span>



                            @else



                                <span class="badge badge-danger">

                                    Inativo

                                </span>



                            @endif



                        </td>





                        <td class="text-center">





                            <a href="{{ route('almoxarifado.tipos.edit',$tipo->id) }}"

                               class="btn btn-warning btn-sm"

                               title="Editar">



                                <i class="fas fa-edit"></i>



                            </a>








                            <form

                                id="form-excluir-{{ $tipo->id }}"

                                action="{{ route('almoxarifado.tipos.destroy',$tipo->id) }}"

                                method="POST"

                                class="d-inline">



                                @csrf


                                @method('DELETE')







                                <button

                                    type="button"

                                    class="btn btn-danger btn-sm btn-excluir"

                                    data-form="form-excluir-{{ $tipo->id }}"

                                    title="Excluir">



                                    <i class="fas fa-trash"></i>



                                </button>





                            </form>





                        </td>





                    </tr>





                @empty





                    <tr>



                        <td colspan="5">



                            <div class="text-center py-5">



                                <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>



                                <h5>


                                    Nenhum tipo cadastrado.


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



    $('#table-tipos').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[


            [10,25,50,100,-1],


            [10,25,50,100,"Todos"]


        ],




        order:[

            [1,'asc']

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




            text:'Esta ação não poderá ser desfeita.',




            icon:'warning',




            showCancelButton:true,




            confirmButtonColor:'#dc3545',




            cancelButtonColor:'#6c757d',




            confirmButtonText:'Sim, excluir',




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
