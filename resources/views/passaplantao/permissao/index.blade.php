@extends('adminlte::page')

@section('title','Usuários Autorizados')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">


    <h1 class="mb-2 mb-md-0">

        <i class="fas fa-user-shield"></i>

        Usuários autorizados - Passa Plantão

    </h1>


    <a href="{{ route('passaplantao-usuarios.create') }}"
       class="btn btn-success">

        <i class="fas fa-user-plus"></i>

        Novo Usuário

    </a>


</div>

@stop





@section('content')


<div class="card card-primary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users"></i>

            Usuários autorizados

        </h3>

    </div>




    <div class="card-body">


        <div class="table-responsive">


            <table id="table-usuarios"
                   class="table table-bordered table-hover table-striped nowrap"
                   style="width:100%">



                <thead>


                    <tr>


                        <th>
                            Usuário
                        </th>


                        <th>
                            Status
                        </th>


                        <th>
                            Data Cadastro
                        </th>


                        <th>
                            Cadastrado por
                        </th>


                        <th width="180">
                            Ação
                        </th>


                    </tr>


                </thead>




                <tbody>


                @foreach($usuarios as $usuario)


                    <tr>


                        <td>

                            {{ $usuario->usuario }}

                        </td>




                        <td>


                            @if($usuario->ativo)


                                <span class="badge badge-success">

                                    <i class="fas fa-check"></i>

                                    Ativo

                                </span>


                            @else


                                <span class="badge badge-danger">

                                    <i class="fas fa-times"></i>

                                    Inativo

                                </span>


                            @endif


                        </td>






                        <td>


                            {{ 
                                \Carbon\Carbon::parse($usuario->created_at)
                                ->format('d/m/Y H:i')
                            }}


                        </td>





                        <td>

                            {{ $usuario->cadastrado_por ?? '-' }}

                        </td>





                        <td class="text-center">


                            @if($usuario->ativo)


                                <button
                                    class="btn btn-danger btn-sm"
                                    onclick="alterarStatus(
                                        {{ $usuario->id }},
                                        'desativar'
                                    )">


                                    <i class="fas fa-user-slash"></i>

                                    <span class="d-none d-md-inline">

                                        Desativar

                                    </span>


                                </button>



                            @else



                                <button
                                    class="btn btn-success btn-sm"
                                    onclick="alterarStatus(
                                        {{ $usuario->id }},
                                        'ativar'
                                    )">


                                    <i class="fas fa-user-check"></i>


                                    <span class="d-none d-md-inline">

                                        Ativar

                                    </span>


                                </button>



                            @endif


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
/* SIS20 — padrão visual moderno, compacto */
.content-header h1,
section.content-header h1 {
    font-size: 24px !important;
    font-weight: 600;
    line-height: 1.25;
    margin-bottom: 0;
}
.content-header { padding-bottom: 10px; }
.content-header + .content { padding-top: 4px; }

.card {
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,.08);
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.card-header {
    padding: 10px 14px;
    min-height: 42px;
    display: flex;
    align-items: center;
}
.card-title {
    font-size: 15px !important;
    font-weight: 600;
    margin: 0;
}
.card-body { padding: 14px; }
.card-footer { padding: 10px 14px; }

label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 5px;
}
.form-control,
.custom-select {
    font-size: 12px;
    min-height: 34px;
    padding: 6px 9px;
}
.form-group { margin-bottom: 12px; }

.btn {
    font-size: 12px;
    font-weight: 500;
    border-radius: 5px;
    padding: 6px 11px;
}
.btn i { font-size: 12px; }

.alert {
    font-size: 12px;
    padding: 9px 12px;
    margin-bottom: 12px;
}
.alert ul { font-size: 12px; }

.select2-container { width: 100% !important; font-size: 12px; }
.select2-container--default .select2-selection--single {
    height: 34px;
    border-radius: 5px;
    border-color: #ced4da;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px;
    font-size: 12px;
    padding-left: 9px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px;
}
.select2-results__option,
.select2-search__field { font-size: 12px; }

.table {
    font-size: 12.5px;
    margin-bottom: 0;
}
.table th {
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    vertical-align: middle;
}
.table td { vertical-align: middle; }
.badge {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 7px;
}
.dataTables_wrapper { font-size: 12px; }
.dataTables_info,
.dataTables_paginate,
.dataTables_length,
.dataTables_filter { font-size: 11px; }

@media (max-width: 767.98px) {
    .content-header h1,
    section.content-header h1 { font-size: 22px !important; }
    .card-body { padding: 11px; }
    .card-header { padding: 9px 11px; }
    .card-footer { padding: 9px 11px; }
    .card-footer .btn { margin-bottom: 5px; }
    .table { font-size: 12px; }
}

/* Refinamentos da listagem */
.table-responsive { border-radius: 6px; }
.table thead th {
    background: #f5f6f8;
    border-bottom: 1px solid #dee2e6;
}
.table-hover tbody tr:hover { background-color: rgba(0,123,255,.035); }
#table-usuarios .btn {
    padding: 5px 9px;
    white-space: nowrap;
}
@media (max-width: 767.98px) {
    .content-header .btn-success { width: auto; margin-top: 0; }
    #table-usuarios .btn { padding: 5px 8px; }
}
</style>



<style>


.table td,
.table th {

    vertical-align: middle;

}



@media(max-width:768px){


    h1{

        font-size:22px;

    }



    .card-header{

        text-align:center;

    }



    .btn-success{

        width:100%;

        margin-top:10px;

    }



}



</style>


@stop







@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>


$(document).ready(function(){



    $('#table-usuarios').DataTable({



        responsive:true,


        autoWidth:false,


        pageLength:25,



        language:{


            url:
            'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'


        }



    });



});






function alterarStatus(id, acao){



    let ativar = acao === 'ativar';



    Swal.fire({


        title:'Confirmação',



        text:

        ativar

        ?

        'Deseja reativar o acesso deste usuário ao Passa Plantão?'

        :

        'Deseja realmente desativar o acesso deste usuário ao Passa Plantão?',



        icon:'warning',



        showCancelButton:true,



        confirmButtonText:

        ativar

        ?

        'Sim, ativar'

        :

        'Sim, desativar',



        cancelButtonText:'Cancelar',



        confirmButtonColor:

        ativar

        ?

        '#28a745'

        :

        '#dc3545'



    }).then((result)=>{



        if(!result.isConfirmed){

            return;

        }




        $.ajax({



            url:

            "{{ url('/passaplantao-usuarios/status') }}/" + id,



            type:'POST',



            headers:{



                'X-CSRF-TOKEN':

                "{{ csrf_token() }}"



            },



            beforeSend:function(){



                Swal.fire({


                    title:'Processando',


                    text:'Aguarde...',


                    allowOutsideClick:false,


                    didOpen:()=>{


                        Swal.showLoading();


                    }


                });



            },




            success:function(){



                Swal.fire({



                    title:'Sucesso',



                    text:

                    ativar

                    ?

                    'Usuário ativado com sucesso.'

                    :

                    'Usuário desativado com sucesso.',



                    icon:'success'



                }).then(()=>{


                    location.reload();


                });



            },




            error:function(xhr){



                console.log(xhr.responseText);



                Swal.fire({


                    title:'Erro',


                    text:'Não foi possível alterar a permissão.',


                    icon:'error'


                });



            }



        });



    });



}



</script>


@stop