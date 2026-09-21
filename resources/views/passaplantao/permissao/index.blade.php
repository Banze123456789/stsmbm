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