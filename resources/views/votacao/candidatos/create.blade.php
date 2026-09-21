@extends('adminlte::page')

@section('title', 'Adicionar Candidatos')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-0">

                <i class="fas fa-user-plus text-primary"></i>

                Adicionar Candidatos ao Evento

            </h1>

            <small class="text-muted">

                Evento: {{ $evento->titulo }}

            </small>

        </div>


        <div class="mt-2 mt-md-0">

            <a
                href="{{ route(
                    'votacao-candidatos.index',
                    ['evento' => $evento->id]
                ) }}"
                class="btn btn-secondary btn-sm"
            >

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>

        </div>

    </div>

@stop


@section('content')


<div class="card card-primary card-outline">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users"></i>

            Usuários disponíveis para candidatura

        </h3>

    </div>


    <div class="card-body">


        {{-- ALERTAS --}}

        @if(session('success'))

            <div class="alert alert-success alert-dismissible fade show">

                <button
                    type="button"
                    class="close"
                    data-dismiss="alert"
                >
                    <span>&times;</span>
                </button>

                <i class="fas fa-check-circle mr-1"></i>

                {{ session('success') }}

            </div>

        @endif


        @if(session('error'))

            <div class="alert alert-danger alert-dismissible fade show">

                <button
                    type="button"
                    class="close"
                    data-dismiss="alert"
                >
                    <span>&times;</span>
                </button>

                <i class="fas fa-exclamation-triangle mr-1"></i>

                {{ session('error') }}

            </div>

        @endif


        <div class="table-responsive">


            <table
                id="table-candidatos"
                class="table table-bordered table-hover table-striped"
                style="width:100%;"
            >


                <thead>

                    <tr>

                        <th>
                            Nome
                        </th>

                        <th>
                            CPF
                        </th>

                        <th>
                            Unidade
                        </th>

                        <th>
                            Cargo
                        </th>

                        <th width="120">
                            Foto
                        </th>

                        <th width="320">
                            Ação
                        </th>

                    </tr>

                </thead>


                <tbody>


                @foreach($usuarios as $usuario)


                    <tr>


                        {{-- NOME --}}

                        <td>

                            <strong>

                                {{ $usuario->nome }}

                            </strong>

                        </td>


                        {{-- CPF --}}

                        <td>

                            {{ $usuario->login }}

                        </td>


                        {{-- UNIDADE --}}

                        <td>

                            @if(!empty($usuario->nome_unidade))

                                {{ $usuario->nome_unidade }}

                            @else

                                <span class="text-muted">

                                    Não informado

                                </span>

                            @endif

                        </td>


                        {{-- CARGO --}}

                        <td>

                            @if(!empty($usuario->cargo))

                                {{ $usuario->cargo }}

                            @else

                                <span class="text-muted">

                                    Não informado

                                </span>

                            @endif

                        </td>


                        {{-- FOTO --}}

                        <td class="text-center">


                            @if(!empty($usuario->foto))


                                <img
                                    src="{{ asset(
                                        'storage/perfil/' . $usuario->foto
                                    ) }}"
                                    width="50"
                                    height="50"
                                    class="img-circle"
                                    style="object-fit:cover;"
                                >


                            @else


                                <img
                                    src="{{ asset('img/user.png') }}"
                                    width="50"
                                    height="50"
                                    class="img-circle"
                                >


                            @endif


                        </td>


                        {{-- AÇÃO --}}

                        <td>


                            <form
                                method="POST"
                                action="{{ route(
                                    'votacao-candidatos.store'
                                ) }}"
                                enctype="multipart/form-data"
                            >

                                @csrf


                                <input
                                    type="hidden"
                                    name="evento_id"
                                    value="{{ $evento->id }}"
                                >


                                <input
                                    type="hidden"
                                    name="usuario_id"
                                    value="{{ $usuario->id }}"
                                >


                                <div class="d-flex align-items-center flex-wrap">


                                    <div class="mr-2 mb-1">

                                        <input
                                            type="file"
                                            name="foto"
                                            accept="image/*"
                                            class="form-control form-control-sm"
                                        >

                                    </div>


                                    <button
                                        type="submit"
                                        class="btn btn-success btn-sm mb-1"
                                        title="Adicionar candidato"
                                    >

                                        <i class="fas fa-plus"></i>

                                        Adicionar

                                    </button>


                                </div>


                            </form>


                        </td>


                    </tr>


                @endforeach


                </tbody>


            </table>


        </div>


    </div>


</div>


@stop


@section('plugins.Datatables', true)


@section('js')

<script>

$(document).ready(function () {

    $('#table-candidatos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 10,

        language: {

            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        },

        order: [
            [0, 'asc']
        ]

    });

});

</script>

@stop