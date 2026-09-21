@extends('adminlte::page')

@section('title', 'Listar Guichês')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">
        <i class="fas fa-desktop"></i>
        Listar Guichês
    </h1>


    <a href="{{ route('painelguiche.create') }}"
       class="btn btn-primary btn-mobile">

        <i class="fas fa-plus"></i>

        Novo Guichê

    </a>


</div>

@stop



@section('content')


<div class="card card-primary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Relação de Guichês

        </h3>


    </div>



    <div class="card-body">


        <div class="table-responsive">


            <table id="table-roles"
                   class="table table-striped table-hover table-bordered nowrap"
                   style="width:100%">



                <thead>


                    <tr>

                        <th>
                            Unidade
                        </th>


                        <th>
                            Setor
                        </th>


                        <th>
                            Guichê
                        </th>


                        <th width="90" class="text-center">
                            Editar
                        </th>


                        <th width="90" class="text-center">
                            Apagar
                        </th>


                    </tr>


                </thead>



                <tbody>


                @forelse($dados as $dado)


                    <tr>


                        <td>
                            {{ $dado->unidade }}
                        </td>


                        <td>
                            {{ $dado->setor }}
                        </td>


                        <td>
                            {{ $dado->guiche }}
                        </td>


                        <td class="text-center">


                            <a href="{{ route('painelguiche.edit',$dado->guiche_id) }}"
                               class="btn btn-warning btn-sm"
                               title="Editar">


                                <i class="fas fa-edit"></i>


                            </a>


                        </td>


                        <td class="text-center">


                            <form action="{{ route('painelguiche.destroy',$dado->guiche_id) }}"
                                  method="POST"
                                  class="form-delete d-inline">


                                @csrf

                                @method('DELETE')



                                <button type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Excluir">


                                    <i class="fas fa-trash"></i>


                                </button>



                            </form>


                        </td>


                    </tr>


                @empty


                    <tr>


                        <td colspan="5"
                            class="text-center text-danger">


                            Nenhum registro encontrado.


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



.dataTables_wrapper .dataTables_filter{

    margin-bottom:12px;

}



.dataTables_wrapper .dataTables_length{

    margin-bottom:12px;

}



@media(max-width:768px){


    h1{

        font-size:22px;

    }



    .btn-mobile{


        width:100%;

        margin-top:10px;


    }



    .card-header{

        text-align:center;

    }



    .btn-sm{

        padding:5px 8px;

    }



    table.dataTable td{


        font-size:13px;

    }



}



</style>


@stop





@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>


$(function(){



    $('.form-delete').submit(function(e){


        e.preventDefault();



        let form = this;



        Swal.fire({


            title:'Tem certeza?',


            text:'Essa ação não poderá ser desfeita.',


            icon:'warning',


            showCancelButton:true,


            confirmButtonText:'Sim, apagar',


            cancelButtonText:'Cancelar',


            confirmButtonColor:'#d33'


        }).then((result)=>{


            if(result.isConfirmed){


                form.submit();


            }


        });


    });






    $('#table-roles').DataTable({



        responsive:{


            details:{


                display: $.fn.dataTable.Responsive.display.modal({


                    header:function(row){


                        return 'Detalhes do Guichê';


                    }


                }),


                renderer: $.fn.dataTable.Responsive.renderer.tableAll()


            }


        },



        autoWidth:false,


        pageLength:25,



        order:[

            [0,'asc']

        ],



        language:{


            url:'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'


        }



    });



});


</script>


@stop