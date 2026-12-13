@extends('adminlte::page')

@section('title', 'Gerenciar Cargos')

@section('content_header')
    <div class="page-header-compact">
        <div>
            <h1>
                <i class="fas fa-user-tag text-primary mr-2"></i>
                Lista de Cargos (Roles)
            </h1>
            <div class="page-subtitle">Gerencie os cargos cadastrados e suas permissões.</div>
        </div>

        <a href="{{ route('roles.create') }}" class="btn btn-primary btn-role">
            <i class="fas fa-plus mr-1"></i> Novo Cargo
        </a>
    </div>
@stop

@section('content')
    <div class="card role-card shadow-sm">
        <div class="card-header role-card-header">
            <div class="role-header-icon">
                <i class="fas fa-list"></i>
            </div>
            <div class="role-header-content">
                <h3 class="card-title mb-0">Cargos cadastrados</h3>
                <div class="role-header-description">Consulte e edite os cargos disponíveis no sistema.</div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="table-roles" class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nome</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($roles as $role)
                            <tr>
                                <td>
                                    <span class="role-id">{{ $role->id }}</span>
                                </td>
                                <td class="font-weight-600">
                                    <div class="role-name-cell">
                                        <span class="role-name-icon"><i class="fas fa-user-tag"></i></span>
                                        <span>{{ $role->name }}</span>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('roles.edit', $role->id)}}" class="btn btn-warning btn-sm btn-role">
                                        <i class="fas fa-edit mr-1"></i> Editar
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
    .page-header-compact {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-bottom: 14px;
    }

    .page-header-compact h1 {
        margin: 0;
        font-size: 24px;
        font-weight: 500;
        line-height: 1.2;
        color: #212529;
    }

    .page-header-compact h1 i {
        font-size: 20px;
    }

    .page-subtitle {
        margin-top: 4px;
        font-size: 12px;
        color: #6c757d;
    }

    .role-card {
        border: 1px solid #e3e7eb;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .role-card-header {
        position: relative;
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fbff 0%, #ffffff 75%);
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e6e9ed;
    }

    .role-header-icon {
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

    .role-header-content {
        min-width: 0;
    }

    .role-card-header .card-title {
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .role-header-description {
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    #table-roles {
        font-size: 12.5px;
        border: 0;
    }

    #table-roles thead {
        background: #f7f9fb;
    }

    #table-roles thead th {
        padding: 9px 11px;
        font-size: 11.5px;
        font-weight: 600;
        color: #5c6670;
        vertical-align: middle;
        white-space: nowrap;
        border-top: 0;
        border-bottom: 1px solid #e2e6ea;
    }

    #table-roles tbody td {
        padding: 8px 11px;
        font-size: 12.5px;
        vertical-align: middle;
        border-color: #edf0f2;
    }

    #table-roles tbody tr {
        transition: background .15s ease;
    }

    #table-roles tbody tr:hover {
        background: #f8fbff;
    }

    .role-id {
        display: inline-flex;
        min-width: 30px;
        height: 24px;
        align-items: center;
        justify-content: center;
        padding: 0 7px;
        border-radius: 5px;
        background: #f0f3f6;
        color: #6c757d;
        font-size: 11px;
        font-weight: 600;
    }

    .role-name-cell {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #343a40;
    }

    .role-name-icon {
        width: 27px;
        height: 27px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 6px;
        background: #eaf3ff;
        color: #007bff;
        font-size: 11px;
        flex: 0 0 27px;
    }

    .font-weight-600 {
        font-weight: 600;
    }

    .btn-role {
        font-size: 12px;
        padding: 6px 11px;
        min-height: 34px;
        border-radius: 6px;
        font-weight: 500;
    }

    .btn-role i {
        font-size: 11px;
    }

    .dataTables_wrapper {
        font-size: 12px;
    }

    .dataTables_info,
    .dataTables_paginate {
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        font-size: 12px;
        padding: 10px 12px 6px;
    }

    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        padding: 8px 12px 10px;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        font-size: 12px;
        height: 32px;
        border-radius: 5px;
    }

    @media (max-width: 576px) {
        .page-header-compact {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header-compact h1 {
            font-size: 22px;
        }

        .page-header-compact .btn-role {
            width: 100%;
        }
    }
</style>
@stop

@section('js')
<script>
    $(document).ready(function() {
        $('#table-roles').DataTable({
            "language": {
                "url": "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
            },
            "responsive": true,
            "autoWidth": false
        });
    });
</script>
@stop
