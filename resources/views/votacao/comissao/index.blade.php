@extends('adminlte::page')

@section('title', 'Comissão de Votação')

@section('content_header')

    <div>
        <h1 class="m-0">
            <i class="fas fa-users-cog mr-2"></i>
            Comissão de Votação
        </h1>

        <small class="text-muted">
            Gerenciamento dos usuários autorizados
        </small>
    </div>

@stop


@section('content')

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>

        <i class="fas fa-check-circle mr-1"></i>

        {{ session('success') }}

    </div>

@endif


@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>

        <i class="fas fa-exclamation-circle mr-1"></i>

        <strong>
            Não foi possível concluir a operação.
        </strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif


{{-- =====================================================
     RESUMO
     ===================================================== --}}

<div class="row">

    <div class="col-lg-4 col-md-6 col-sm-12">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>
                    {{ $usuarios->count() }}
                </h3>

                <p>
                    Usuários cadastrados
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-users"></i>

            </div>

        </div>

    </div>


    <div class="col-lg-4 col-md-6 col-sm-12">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>
                    {{ $usuarios->where('ativo', true)->count() }}
                </h3>

                <p>
                    Usuários ativos
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-user-check"></i>

            </div>

        </div>

    </div>


    <div class="col-lg-4 col-md-6 col-sm-12">

        <div class="small-box bg-secondary">

            <div class="inner">

                <h3>
                    {{ $usuarios->where('ativo', false)->count() }}
                </h3>

                <p>
                    Usuários inativos
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-user-slash"></i>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     LISTAGEM
     ===================================================== --}}

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user-shield mr-2"></i>

            Usuários da Comissão

        </h3>


        <div class="card-tools">

            <a
                href="{{ route('votacao-comissao-usuarios.create') }}"
                class="btn btn-primary btn-sm"
            >

                <i class="fas fa-user-plus mr-1"></i>

                Adicionar Usuário

            </a>

        </div>

    </div>


    <div class="card-body">

        <div class="table-responsive">

            <table
                id="table-votacao-comissao"
                class="table table-bordered table-hover table-striped"
                style="width:100%;"
            >

                <thead>

                    <tr>

                        <th width="60">
                            ID
                        </th>

                        <th>
                            Usuário
                        </th>

                        <th>
                            Unidade
                        </th>

                        <th width="130" class="text-center">
                            Status
                        </th>

                        <th>
                            Cadastrado por
                        </th>

                        <th width="150">
                            Data
                        </th>

                        <th width="130" class="text-center">
                            Ação
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($usuarios as $usuario)

                        <tr>

                            <td>
                                {{ $usuario->id }}
                            </td>


                            <td>

                                <i class="fas fa-user-circle text-muted mr-1"></i>

                                {{ $usuario->usuario }}

                            </td>


                            <td>

                                <i class="fas fa-building text-muted mr-1"></i>

                                {{ $usuario->unidade ?? 'Unidade não definida' }}

                            </td>


                            <td class="text-center">

                                @if($usuario->ativo)

                                    <span class="badge badge-success px-2 py-1">

                                        <i class="fas fa-check mr-1"></i>

                                        Ativo

                                    </span>

                                @else

                                    <span class="badge badge-secondary px-2 py-1">

                                        <i class="fas fa-ban mr-1"></i>

                                        Inativo

                                    </span>

                                @endif

                            </td>


                            <td>

                                @if($usuario->cadastrado_por)

                                    <i class="fas fa-user-edit text-muted mr-1"></i>

                                    {{ $usuario->cadastrado_por }}

                                @else

                                    <span class="text-muted">
                                        —
                                    </span>

                                @endif

                            </td>


                            <td>

                                <i class="far fa-calendar-alt text-muted mr-1"></i>

                                {{ \Carbon\Carbon::parse($usuario->created_at)->format('d/m/Y H:i') }}

                            </td>


                            <td class="text-center">

                                <button
                                    type="button"
                                    class="btn btn-sm {{ $usuario->ativo ? 'btn-outline-danger' : 'btn-outline-success' }}"
                                    title="{{ $usuario->ativo ? 'Desativar usuário' : 'Ativar usuário' }}"
                                    onclick="alterarStatus({{ $usuario->id }})"
                                >

                                    @if($usuario->ativo)

                                        <i class="fas fa-user-slash"></i>

                                    @else

                                        <i class="fas fa-user-check"></i>

                                    @endif

                                </button>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="text-center text-muted py-4"
                            >

                                <i class="fas fa-users fa-2x mb-2 d-block"></i>

                                Nenhum usuário foi cadastrado na
                                Comissão de Votação.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>


    <div class="card-footer text-muted">

        <i class="fas fa-info-circle mr-1"></i>

        Somente usuários com status
        <strong>Ativo</strong>
        possuem acesso ao relatório de participação
        da Comissão de Votação.

    </div>

</div>

@stop


@section('js')

<script>

$(document).ready(function () {

    $('#table-votacao-comissao').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [[1, 'asc']],

        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
        }

    });

});


function alterarStatus(id)
{
    Swal.fire({

        title: 'Alterar status do usuário?',

        text: 'O acesso à Comissão de Votação será alterado.',

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: 'Sim, alterar',

        cancelButtonText: 'Cancelar',

        reverseButtons: true

    }).then((result) => {

        if (!result.isConfirmed) {

            return;

        }


        $.ajax({

            url: '{{ url('/votacao-comissao-usuarios/status') }}/' + id,

            type: 'POST',

            data: {

                _token: '{{ csrf_token() }}'

            },

            success: function (response) {

                if (response.success) {

                    location.reload();

                }

            },

            error: function () {

                Swal.fire({

                    title: 'Erro',

                    text: 'Não foi possível alterar o status do usuário.',

                    icon: 'error',

                    confirmButtonText: 'Fechar'

                });

            }

        });

    });
}

</script>

@stop