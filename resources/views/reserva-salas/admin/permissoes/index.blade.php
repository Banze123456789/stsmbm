@extends('adminlte::page')

@section('title', 'Acesso - Administrador de Reserva de Salas')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-user-shield text-primary mr-2"></i>
                Acesso - Administrador de Reserva de Salas
            </h1>

            <small class="text-muted">
                Gerencie os usuários autorizados a acessar o Administrador de Reserva de Salas.
            </small>

        </div>

        <div class="mt-2 mt-md-0">

            <a
                href="{{ route('acesso.index') }}"
                class="btn btn-secondary btn-sm"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>

            <a
                href="{{ route('reserva-salas.admin.permissoes.create') }}"
                class="btn btn-primary btn-sm"
            >
                <i class="fas fa-user-plus mr-1"></i>
                Adicionar Usuário
            </a>

        </div>

    </div>

@stop


@section('content')

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-users-cog mr-2"></i>
            Usuários com acesso
        </h3>

    </div>


    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="alert alert-danger">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>

        @endif


        @if($usuarios->count())

            <div class="table-responsive">

                <table
                    class="table table-bordered table-hover table-striped"
                >

                    <thead>

                        <tr>

                            <th style="width: 70px;">
                                #
                            </th>

                            <th>
                                Usuário
                            </th>

                            <th style="width: 130px;">
                                Status
                            </th>

                            <th style="width: 180px;">
                                Cadastro
                            </th>

                            <th style="width: 150px;">
                                Ação
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @foreach($usuarios as $usuario)

                            @php
                                $permissao = $usuario->reservaSalaPermissao;
                            @endphp

                            @if($permissao)

                                <tr>

                                    <td>
                                        {{ $usuario->id }}
                                    </td>

                                    <td>
                                        <i class="fas fa-user mr-2 text-muted"></i>
                                        {{ $usuario->nome }}
                                    </td>

                                    <td>

                                        @if($permissao->ativo)

                                            <span class="badge badge-success">
                                                <i class="fas fa-check mr-1"></i>
                                                Ativo
                                            </span>

                                        @else

                                            <span class="badge badge-secondary">
                                                <i class="fas fa-ban mr-1"></i>
                                                Inativo
                                            </span>

                                        @endif

                                    </td>

                                    <td>

                                        @if($permissao->created_at)

                                            {{ \Carbon\Carbon::parse($permissao->created_at)->format('d/m/Y H:i') }}

                                        @else

                                            -

                                        @endif

                                    </td>

                                    <td>

                                        @if($permissao->ativo)

                                            <form
                                                action="{{ route('reserva-salas.admin.permissoes.desativar', $permissao->id) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-warning"
                                                >

                                                    <i class="fas fa-ban mr-1"></i>
                                                    Desativar

                                                </button>

                                            </form>

                                        @else

                                            <form
                                                action="{{ route('reserva-salas.admin.permissoes.ativar', $permissao->id) }}"
                                                method="POST"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-sm btn-success"
                                                >

                                                    <i class="fas fa-check mr-1"></i>
                                                    Ativar

                                                </button>

                                            </form>

                                        @endif

                                    </td>

                                </tr>

                            @endif

                        @endforeach

                    </tbody>

                </table>

            </div>

        @else

            <div class="text-center py-5">

                <i class="fas fa-users-slash fa-3x text-muted mb-3"></i>

                <h5>
                    Nenhum usuário autorizado
                </h5>

                <p class="text-muted mb-3">
                    Ainda não existem usuários cadastrados para acessar
                    o Administrador de Reserva de Salas.
                </p>

                <a
                    href="{{ route('reserva-salas.admin.permissoes.create') }}"
                    class="btn btn-primary"
                >
                    <i class="fas fa-user-plus mr-1"></i>
                    Adicionar Primeiro Usuário
                </a>

            </div>

        @endif

    </div>

</div>

@stop


@section('css')

<style>

    .table td,
    .table th {
        vertical-align: middle;
    }

    .table thead th {
        white-space: nowrap;
    }

    .badge {
        font-size: 12px;
        padding: 6px 9px;
    }

    @media (max-width: 767.98px) {

        .card-body {
            padding: 10px;
        }

        .table {
            font-size: 13px;
        }

    }

</style>

@stop