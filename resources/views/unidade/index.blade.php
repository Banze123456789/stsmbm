@extends('adminlte::page')

@section('title', 'Listar Unidades')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">
        <i class="fas fa-hospital"></i>
        Listar Unidades
    </h1>


    <a href="{{ route('unidades.create') }}"
       class="btn btn-success">

        <i class="fas fa-plus"></i>

        Nova Unidade

    </a>


</div>

@stop






@section('content')


<div class="card card-primary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Relação de Unidades

        </h3>


    </div>





    <div class="card-body">


        <div class="table-responsive">


            <table id="table-roles"
                   class="table table-striped table-bordered table-hover"
                   style="width:100%">



                <thead class="thead-light">


                    <tr>


                        <th>
                            CNES
                        </th>


                        <th>
                            Unidade
                        </th>


                        <th>
                            Centro de Custo
                        </th>


                        <th>
                            Responsável
                        </th>


                        <th>
                            E-mail
                        </th>


                        <th width="80">
                            Editar
                        </th>


                    </tr>


                </thead>






                <tbody>



                    @foreach($unidades as $unidade)


                    <tr>


                        <td>

                            {{ $unidade->cnes }}

                        </td>




                        <td>

                            {{ $unidade->unidade }}

                        </td>





                        <td>

                            {{ $unidade->centro_custo ?? '-' }}

                        </td>





                        <td>

                            {{ $unidade->responsavel }}

                        </td>





                        <td>

                            {{ $unidade->email }}

                        </td>





                        <td class="text-center">


                            <a href="{{ route('unidades.edit',$unidade->idunidade) }}"
                               class="btn btn-warning btn-sm"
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



@media(max-width:768px){


    h1{

        font-size:22px;

    }



    .btn-success{

        width:100%;

        margin-top:10px;

    }



    .card-body{

        padding:10px;

    }



    table{

        font-size:14px;

    }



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