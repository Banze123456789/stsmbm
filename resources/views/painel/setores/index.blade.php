@extends('adminlte::page')

@section('title', 'Listar Setores')



@section('content_header')


<div class="d-flex justify-content-between align-items-center flex-wrap">


    <h1 class="mb-2 mb-md-0">

        <i class="fas fa-layer-group"></i>

        Listar Setores

    </h1>




    <a href="{{ route('painelsetor.create') }}"
       class="btn btn-primary">


        <i class="fas fa-plus"></i>

        Novo Setor


    </a>



</div>


@stop






@section('content')



<div class="card card-primary">



    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Setores cadastrados

        </h3>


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


.table td,
.table th{

    vertical-align:middle;

}



@media(max-width:768px){



    h1{

        font-size:22px;

    }




    .btn-primary{

        width:100%;

        margin-top:10px;

    }



    .card-header{

        text-align:center;

    }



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