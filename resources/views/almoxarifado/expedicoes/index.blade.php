@extends('adminlte::page')

@section('title', 'Expedições')


@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-dolly-flatbed text-primary"></i>

            Expedições

        </h1>


        <small class="text-muted">

            Controle de separação e entrega de materiais

        </small>

    </div>

</div>

@stop






@section('content')





{{-- EXPEDIÇÕES EM ANDAMENTO --}}


<div class="card card-outline card-success shadow-sm">



    <div class="card-header">


        <h5 class="mb-0">


            <i class="fas fa-boxes"></i>


            Expedições em andamento



        </h5>


    </div>






    <div class="card-body">



        <div class="table-responsive">



            <table id="table-expedicoes"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-success">



                    <tr>


                        <th>

                            Número

                        </th>


                        <th>

                            Unidade

                        </th>


                        <th>

                            Solicitante

                        </th>


                        <th width="120" class="text-center">

                            Status

                        </th>


                        <th width="120">

                            Ação

                        </th>



                    </tr>



                </thead>



                <tbody>
                                @forelse($expedicoes as $expedicao)


                    <tr>


                        <td>

                            {{ $expedicao->solicitacao->numero ?? $expedicao->id }}

                        </td>



                        <td>

                            {{ $expedicao->solicitacao->unidade->unidade ?? '-' }}

                        </td>



                        <td>

                            {{ $expedicao->solicitacao->solicitante->nome ?? '-' }}

                        </td>



                        <td class="text-center">


                            @php

                                $badge = 'secondary';

                                switch($expedicao->status){

                                    case 'Pendente':
                                        $badge = 'warning';
                                    break;


                                    case 'Separando':
                                        $badge = 'info';
                                    break;


                                    case 'Separada':
                                        $badge = 'success';
                                    break;

                                }

                            @endphp



                            <span class="badge badge-{{ $badge }}">

                                {{ $expedicao->status }}

                            </span>


                        </td>




                        <td>


                            <a
                                href="{{ route(
                                    'almoxarifado.expedicoes.show',
                                    $expedicao->id
                                ) }}"
                                class="btn btn-success btn-sm">


                                <i class="fas fa-eye"></i>

                                Abrir


                            </a>


                        </td>


                    </tr>



                @empty


                    <tr>

                        <td colspan="5"
                            class="text-center py-4">


                            <i class="fas fa-box-open fa-2x text-secondary mb-2"></i>


                            <br>


                            Nenhuma expedição em andamento.


                        </td>

                    </tr>


                @endforelse



                </tbody>


            </table>


        </div>


    </div>




</div>









{{-- SOLICITAÇÕES APROVADAS SEM EXPEDIÇÃO --}}



<div class="card card-outline card-primary shadow-sm mt-3">



    <div class="card-header">


        <h5 class="mb-0">


            <i class="fas fa-clock"></i>


            Solicitações aprovadas aguardando expedição


        </h5>


    </div>






    <div class="card-body">



        <div class="table-responsive">



            <table id="table-solicitacoes"

                   class="table table-striped table-bordered table-hover"

                   style="width:100%">



                <thead class="bg-primary">



                    <tr>


                        <th>

                            Número

                        </th>


                        <th>

                            Unidade

                        </th>


                        <th>

                            Solicitante

                        </th>


                        <th width="120">

                            Ação

                        </th>


                    </tr>


                </thead>



                <tbody>
                  @forelse($solicitacoes as $solicitacao)


                    <tr>



                        <td>

                            {{ $solicitacao->numero }}

                        </td>





                        <td>

                            {{ $solicitacao->unidade->unidade ?? '-' }}

                        </td>





                        <td>

                            {{ $solicitacao->solicitante->name ?? '-' }}

                        </td>





                        <td>



                            <form method="POST"

                                  action="{{ route(
                                    'almoxarifado.expedicoes.store'
                                  ) }}">



                                @csrf





                                <input type="hidden"

                                       name="solicitacao_id"

                                       value="{{ $solicitacao->id }}">





                                <button

                                    type="submit"

                                    class="btn btn-primary btn-sm">



                                    <i class="fas fa-dolly"></i>



                                    Gerar



                                </button>



                            </form>



                        </td>



                    </tr>



                @empty



                    <tr>


                        <td colspan="4"

                            class="text-center py-4">



                            Nenhuma solicitação aguardando expedição.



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





    $('#table-expedicoes').DataTable({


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







    $('#table-solicitacoes').DataTable({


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
