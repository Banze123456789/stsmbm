@extends('adminlte::page')

@section('title', 'Acesso - Administrador de Reserva de Salas')

@section('content_header')

    <div class="page-header-compact">

        <div class="page-header-content">

            <div class="page-title-line">
                <span class="page-title-icon">
                    <i class="fas fa-user-shield"></i>
                </span>

                <div>
                    <h1>Acesso - Administrador de Reserva de Salas</h1>

                    <div class="page-subtitle">
                        Gerencie os usuários autorizados a acessar o Administrador de Reserva de Salas.
                    </div>
                </div>
            </div>

        </div>

        <div class="page-header-actions">

            <a
                href="{{ route('acesso.index') }}"
                class="btn btn-secondary btn-page-action"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>

            <a
                href="{{ route('reserva-salas.admin.permissoes.create') }}"
                class="btn btn-primary btn-page-action"
            >
                <i class="fas fa-user-plus mr-1"></i>
                Adicionar Usuário
            </a>

        </div>

    </div>

@stop


@section('content')

<div class="card acesso-card shadow-sm">

    <div class="card-header acesso-card-header">

        <div class="card-header-main">

            <span class="card-header-icon">
                <i class="fas fa-users-cog"></i>
            </span>

            <div>
                <h3 class="card-title">
                    Usuários com acesso
                </h3>

                <div class="card-header-description">
                    Usuários autorizados a administrar as reservas de salas.
                </div>
            </div>

        </div>

        @if($usuarios->count())
            <span class="header-count">
                <i class="fas fa-users mr-1"></i>
                {{ $usuarios->count() }}
            </span>
        @endif

    </div>


    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success acesso-alert">
                <i class="fas fa-check-circle mr-2"></i>
                {{ session('success') }}
            </div>

        @endif


        @if(session('error'))

            <div class="alert alert-danger acesso-alert">
                <i class="fas fa-exclamation-circle mr-2"></i>
                {{ session('error') }}
            </div>

        @endif


        @if($usuarios->count())

            <div class="table-responsive">

                <table class="table table-hover mb-0 acesso-table">

                    <thead>

                        <tr>

                            <th class="col-id">
                                #
                            </th>

                            <th>
                                Usuário
                            </th>

                            <th class="col-status">
                                Status
                            </th>

                            <th class="col-cadastro">
                                Cadastro
                            </th>

                            <th class="col-acao text-center">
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
                                        <span class="usuario-id">
                                            {{ $usuario->id }}
                                        </span>
                                    </td>

                                    <td>

                                        <div class="usuario-info">

                                            <span class="usuario-icon">
                                                <i class="fas fa-user"></i>
                                            </span>

                                            <span class="usuario-nome">
                                                {{ $usuario->nome }}
                                            </span>

                                        </div>

                                    </td>

                                    <td>

                                        @if($permissao->ativo)

                                            <span class="status-badge status-ativo">
                                                <i class="fas fa-check mr-1"></i>
                                                Ativo
                                            </span>

                                        @else

                                            <span class="status-badge status-inativo">
                                                <i class="fas fa-ban mr-1"></i>
                                                Inativo
                                            </span>

                                        @endif

                                    </td>

                                    <td class="data-cadastro">

                                        @if($permissao->created_at)

                                            <i class="far fa-calendar-alt mr-1 text-muted"></i>
                                            {{ \Carbon\Carbon::parse($permissao->created_at)->format('d/m/Y H:i') }}

                                        @else

                                            <span class="text-muted">-</span>

                                        @endif

                                    </td>

                                    <td class="text-center">

                                        @if($permissao->ativo)

                                            <form
                                                action="{{ route('reserva-salas.admin.permissoes.desativar', $permissao->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-warning btn-sm btn-status-action"
                                                >
                                                    <i class="fas fa-ban mr-1"></i>
                                                    Desativar
                                                </button>

                                            </form>

                                        @else

                                            <form
                                                action="{{ route('reserva-salas.admin.permissoes.ativar', $permissao->id) }}"
                                                method="POST"
                                                class="d-inline"
                                            >

                                                @csrf

                                                <button
                                                    type="submit"
                                                    class="btn btn-success btn-sm btn-status-action"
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

            <div class="empty-state">

                <div class="empty-state-icon">
                    <i class="fas fa-users-slash"></i>
                </div>

                <h5>
                    Nenhum usuário autorizado
                </h5>

                <p>
                    Ainda não existem usuários cadastrados para acessar
                    o Administrador de Reserva de Salas.
                </p>

                <a
                    href="{{ route('reserva-salas.admin.permissoes.create') }}"
                    class="btn btn-primary btn-page-action"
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

    /* =========================================================
       PADRÃO VISUAL SIS20
       ========================================================= */

    .page-header-compact {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
    }

    .page-header-content {
        min-width: 0;
    }

    .page-title-line {
        display: flex;
        align-items: center;
        gap: 11px;
    }

    .page-title-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #eaf3ff;
        color: #007bff;
        font-size: 16px;
    }

    .page-header-compact h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: #212529;
    }

    .page-subtitle {
        margin-top: 4px;
        font-size: 12px;
        color: #6c757d;
        line-height: 1.4;
    }

    .page-header-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 7px;
        flex-shrink: 0;
    }

    .btn-page-action {
        min-height: 34px;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
        white-space: nowrap;
    }

    .btn-page-action i {
        font-size: 11px;
    }

    /* =========================================================
       CARD
       ========================================================= */

    .acesso-card {
        border: 1px solid #e3e7eb;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .acesso-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fbff 0%, #ffffff 75%);
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e6e9ed;
    }

    .card-header-main {
        display: flex;
        align-items: center;
        gap: 11px;
        min-width: 0;
    }

    .card-header-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #eaf3ff;
        color: #007bff;
        font-size: 14px;
    }

    .acesso-card-header .card-title {
        margin: 0;
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .card-header-description {
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    .header-count {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 34px;
        height: 25px;
        padding: 0 8px;
        border-radius: 5px;
        background: #eaf3ff;
        color: #0069d9;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .acesso-card .card-body {
        padding: 15px;
    }

    /* =========================================================
       ALERTAS
       ========================================================= */

    .acesso-alert {
        margin-bottom: 12px;
        padding: 8px 11px;
        border-radius: 6px;
        font-size: 12px;
    }

    /* =========================================================
       TABELA
       ========================================================= */

    .acesso-table {
        width: 100%;
        margin: 0;
        border: 0;
        font-size: 12.5px;
    }

    .acesso-table thead {
        background: #f7f9fb;
    }

    .acesso-table thead th {
        padding: 9px 11px;
        border-top: 0;
        border-bottom: 1px solid #e2e6ea;
        color: #5c6670;
        font-size: 11.5px;
        font-weight: 600;
        vertical-align: middle;
        white-space: nowrap;
    }

    .acesso-table tbody td {
        padding: 8px 11px;
        border-color: #edf0f2;
        font-size: 12.5px;
        vertical-align: middle;
    }

    .acesso-table tbody tr {
        transition: background .15s ease;
    }

    .acesso-table tbody tr:hover {
        background: #f8fbff;
    }

    .col-id {
        width: 70px;
    }

    .col-status {
        width: 130px;
    }

    .col-cadastro {
        width: 180px;
    }

    .col-acao {
        width: 150px;
    }

    .usuario-id {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 24px;
        padding: 0 7px;
        border-radius: 5px;
        background: #f0f3f6;
        color: #6c757d;
        font-size: 11px;
        font-weight: 600;
    }

    .usuario-info {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
    }

    .usuario-icon {
        width: 28px;
        height: 28px;
        flex: 0 0 28px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #f1f4f7;
        color: #6c757d;
        font-size: 11px;
    }

    .usuario-nome {
        color: #343a40;
        font-weight: 500;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        min-height: 24px;
        padding: 4px 8px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-ativo {
        background: #e8f7ee;
        color: #218838;
    }

    .status-inativo {
        background: #eef0f2;
        color: #6c757d;
    }

    .data-cadastro {
        color: #495057;
        white-space: nowrap;
    }

    .data-cadastro i {
        font-size: 11px;
    }

    .btn-status-action {
        min-width: 92px;
        min-height: 32px;
        padding: 5px 9px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }

    .btn-status-action i {
        font-size: 11px;
    }

    /* =========================================================
       ESTADO VAZIO
       ========================================================= */

    .empty-state {
        padding: 38px 20px;
        text-align: center;
    }

    .empty-state-icon {
        width: 58px;
        height: 58px;
        margin: 0 auto 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 50%;
        background: #f1f3f5;
        color: #9aa3ad;
        font-size: 23px;
    }

    .empty-state h5 {
        margin-bottom: 5px;
        font-size: 15px;
        font-weight: 600;
        color: #495057;
    }

    .empty-state p {
        max-width: 520px;
        margin: 0 auto 14px;
        font-size: 12px;
        line-height: 1.5;
        color: #6c757d;
    }

    /* =========================================================
       RESPONSIVO
       ========================================================= */

    @media (max-width: 767.98px) {

        .page-header-compact {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header-actions {
            width: 100%;
            justify-content: flex-start;
        }

        .page-header-actions .btn-page-action {
            flex: 1;
        }

        .acesso-card .card-body {
            padding: 10px;
        }

        .acesso-card-header {
            padding: 11px 12px;
        }

        .acesso-table {
            min-width: 760px;
        }

    }

    @media (max-width: 576px) {

        .page-title-line {
            align-items: flex-start;
        }

        .page-title-icon {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
            font-size: 14px;
        }

        .page-header-compact h1 {
            font-size: 22px;
        }

        .page-header-actions {
            flex-direction: column;
        }

        .page-header-actions .btn-page-action {
            width: 100%;
        }

        .card-header-description {
            display: none;
        }

        .header-count {
            display: none;
        }

        .acesso-table {
            min-width: 760px;
        }

    }

</style>

@stop
