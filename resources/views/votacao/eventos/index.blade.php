@extends('adminlte::page')

@section('title', 'Votações')

@section('content_header')

<h1>
    <i class="fas fa-vote-yea"></i>
    Eventos
</h1>

@stop


@section('content')


<div class="card">

    <div class="card-body">


        @if (session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif



        @if (session('error'))

            <div class="alert alert-danger">

                {{ session('error') }}

            </div>

        @endif




        {{-- BOTÃO CRIAR --}}

        <div class="mb-3">

            <a href="{{ route('votacao-eventos.create') }}"
               class="btn btn-success"
               data-toggle="tooltip"
               title="Criar novo evento de votação">

                <i class="fas fa-plus"></i>

                Novo Evento

            </a>

        </div>





        @if ($eventos->count() == 0)


            <div class="alert alert-warning">

                Nenhuma votação encontrada.

            </div>


        @else



            <table class="table table-bordered table-hover">


                <thead>

                    <tr>

                        <th>Foto</th>

                        <th>Nome</th>

                        <th>Descrição</th>

                        <th>Início</th>

                        <th>Fim</th>

                        <th>Resultado</th>

                        <th>Status</th>

                        <th width="250">Ações</th>

                    </tr>

                </thead>



                <tbody>



                @foreach ($eventos as $evento)


                    <tr>


                        {{-- FOTO --}}

                        <td>


                            @if (!empty($evento->foto))

                                <img src="{{ asset('storage/' . $evento->foto) }}"
                                     width="50"
                                     height="50"
                                     style="object-fit:cover;border-radius:10px;">

                            @else

                                <img src="{{ asset('assets/img/photo1.png') }}"
                                     width="50"
                                     height="50"
                                     style="object-fit:cover;border-radius:10px;">

                            @endif


                        </td>





                        <td>

                            {{ $evento->titulo }}

                        </td>





                        <td>

                            {{ Str::limit($evento->descricao, 40) }}

                        </td>





                        <td>

                            {{ $evento->inicio ? \Carbon\Carbon::parse($evento->inicio)->format('d/m/Y H:i') : '-' }}

                        </td>





                        <td>

                            {{ $evento->fim ? \Carbon\Carbon::parse($evento->fim)->format('d/m/Y H:i') : '-' }}

                        </td>





                        {{-- DATA RESULTADO --}}

                        <td>


                            @if($evento->resultado_em)

                                {{ \Carbon\Carbon::parse($evento->resultado_em)->format('d/m/Y H:i') }}

                            @else

                                <span class="text-muted">
                                    Não definido
                                </span>

                            @endif


                        </td>





                        {{-- STATUS --}}

                        <td>


                            @if ($evento->fim < now())

                                <span class="badge badge-secondary">

                                    Encerrado

                                </span>


                            @elseif($evento->ativo)


                                <span class="badge badge-success">

                                    Ativo

                                </span>


                            @else


                                <span class="badge badge-danger">

                                    Inativo

                                </span>


                            @endif


                        </td>







                        {{-- AÇÕES --}}

                        <td>


                            <div class="d-flex flex-wrap gap-1">





                                {{-- CANDIDATOS --}}


                                @if ($evento->ativo && $evento->fim >= now())


                                    <a href="{{ route('votacao-candidatos.index', ['evento' => $evento->id]) }}"
                                       class="btn btn-warning btn-sm"
                                       data-toggle="tooltip"
                                       title="Gerenciar candidatos">


                                        <i class="fas fa-users"></i>


                                    </a>


                                @else


                                    <button class="btn btn-secondary btn-sm"
                                            disabled
                                            title="Candidatos bloqueados após encerramento">


                                        <i class="fas fa-lock"></i>


                                    </button>


                                @endif







                                {{-- EDITAR --}}


                                <a href="{{ route('votacao-eventos.edit', $evento->id) }}"
                                   class="btn btn-info btn-sm"
                                   data-toggle="tooltip"
                                   title="Editar evento">


                                    <i class="fas fa-edit"></i>


                                </a>









                                {{-- RESULTADO --}}

                                @if(
                                    $evento->resultado_em &&
                                    now()->gte($evento->resultado_em)
                                )


                                    <a href="{{ route('resultado.apuracao', $evento->id) }}"
                                       class="btn btn-dark btn-sm"
                                       data-toggle="tooltip"
                                       title="Visualizar resultado da votação">


                                        <i class="fas fa-chart-bar"></i>


                                    </a>


                                @else


                                    <button class="btn btn-secondary btn-sm"
                                            disabled
                                            data-toggle="tooltip"
                                            title="Resultado disponível em {{ $evento->resultado_em ? \Carbon\Carbon::parse($evento->resultado_em)->format('d/m/Y H:i') : 'data não definida' }}">


                                        <i class="fas fa-lock"></i>


                                    </button>


                                @endif








                                {{-- EXCLUIR --}}


                                <form action="{{ route('votacao-eventos.destroy', $evento->id) }}"
                                      method="POST"
                                      class="form-excluir-evento"
                                      style="display:inline-block">


                                    @csrf

                                    @method('DELETE')



                                    <button type="submit"
                                            class="btn btn-danger btn-sm"
                                            data-toggle="tooltip"
                                            title="Excluir evento">


                                        <i class="fas fa-trash"></i>


                                    </button>


                                </form>





                            </div>


                        </td>



                    </tr>


                @endforeach



                </tbody>


            </table>



            {{ $eventos->links() }}



        @endif



    </div>


</div>



@stop





@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

$(function(){


    $('[data-toggle="tooltip"]').tooltip();



    document
    .querySelectorAll('.form-excluir-evento')
    .forEach(function(form){


        form.addEventListener('submit', function(e){


            e.preventDefault();



            Swal.fire({

                title:'Excluir evento?',

                text:'O evento será removido permanentemente caso não possua votos registrados.',

                icon:'warning',

                showCancelButton:true,

                confirmButtonColor:'#dc3545',

                cancelButtonColor:'#6c757d',

                confirmButtonText:'Sim, excluir',

                cancelButtonText:'Cancelar',

                reverseButtons:true


            }).then(function(result){


                if(result.isConfirmed){

                    form.submit();

                }


            });



        });


    });


});


</script>


@stop