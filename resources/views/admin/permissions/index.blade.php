@extends('adminlte::page')

@section('title', 'Permissões')

@section('content_header')
    <div class="page-header-compact">
        <div>
            <h1><i class="fas fa-key mr-2 text-primary"></i>Lista de Permissões</h1>
            <div class="page-subtitle">Consulte e gerencie as permissões disponíveis no sistema.</div>
        </div>
        <a href="{{ route('admin.permissions.create') }}" class="btn btn-primary btn-permission">
            <i class="fas fa-plus mr-1"></i> Nova Permissão
        </a>
    </div>
@stop

@section('content')
<div class="card permission-card shadow-sm">
    <div class="card-header permission-card-header">
        <div class="permission-header-icon">
            <i class="fas fa-list"></i>
        </div>
        <div>
            <h3 class="card-title mb-0">Permissões cadastradas</h3>
            <div class="permission-header-description">Visualize e exclua permissões existentes.</div>
        </div>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
        <table class="table table-hover mb-0 permission-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($permissions as $permission)
                <tr>
                    <td>
                        <span class="permission-id">{{ $permission->id }}</span>
                    </td>
                    <td>
                        <div class="permission-name">
                            <span class="permission-name-icon"><i class="fas fa-key"></i></span>
                            <span>{{ $permission->name }}</span>
                        </div>
                    </td>
                    <td class="text-center">
                        <form action="{{ route('admin.permissions.destroy', $permission->id) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm btn-permission"
                                    onclick="return confirm('Tem certeza?')">
                                <i class="fas fa-trash mr-1"></i> Excluir
                            </button>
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

    .permission-card {
        border: 1px solid #e3e7eb;
        border-radius: 9px;
        overflow: hidden;
        background: #fff;
    }

    .permission-card-header {
        display: flex;
        align-items: center;
        gap: 11px;
        padding: 12px 16px;
        background: linear-gradient(135deg, #f8fbff 0%, #fff 75%);
        border-top: 3px solid #007bff;
        border-bottom: 1px solid #e6e9ed;
    }

    .permission-header-icon {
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

    .permission-card-header .card-title {
        font-size: 15px;
        font-weight: 600;
        color: #343a40;
    }

    .permission-header-description {
        margin-top: 2px;
        font-size: 11px;
        color: #6c757d;
    }

    .permission-table {
        font-size: 12.5px;
        border: 0;
    }

    .permission-table thead {
        background: #f7f9fb;
    }

    .permission-table thead th {
        padding: 9px 11px;
        font-size: 11.5px;
        font-weight: 600;
        color: #5c6670;
        vertical-align: middle;
        white-space: nowrap;
        border-top: 0;
        border-bottom: 1px solid #e2e6ea;
    }

    .permission-table tbody td {
        padding: 8px 11px;
        font-size: 12.5px;
        vertical-align: middle;
        border-color: #edf0f2;
    }

    .permission-table tbody tr {
        transition: background .15s ease;
    }

    .permission-table tbody tr:hover {
        background: #f8fbff;
    }

    .permission-id {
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

    .permission-name {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #343a40;
        font-weight: 500;
    }

    .permission-name-icon {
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

    .btn-permission {
        min-height: 34px;
        padding: 6px 11px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 500;
    }

    .btn-permission i {
        font-size: 11px;
    }

    @media (max-width: 576px) {
        .page-header-compact {
            align-items: flex-start;
            flex-direction: column;
        }

        .page-header-compact h1 {
            font-size: 22px;
        }

        .page-header-compact .btn-permission {
            width: 100%;
        }
    }

    /* =========================================================
       DATATABLES - PADRÃO SIS20
       ========================================================= */

    .permission-card .dataTables_wrapper {
        font-size: 12px;
    }

    .permission-card .dataTables_wrapper .dataTables_length,
    .permission-card .dataTables_wrapper .dataTables_filter {
        padding: 10px 12px 6px;
        font-size: 12px;
    }

    .permission-card .dataTables_wrapper .dataTables_length select,
    .permission-card .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        padding: 4px 8px;
        font-size: 12px;
        border: 1px solid #ced4da;
        border-radius: 5px;
    }

    .permission-card .dataTables_wrapper .dataTables_info,
    .permission-card .dataTables_wrapper .dataTables_paginate {
        padding: 8px 12px 10px;
        font-size: 11px;
    }

    .permission-card .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 30px;
        height: 30px;
        padding: 5px 8px !important;
        margin-left: 2px;
        border-radius: 5px !important;
        font-size: 11px;
    }

    .permission-card .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        font-weight: 600;
    }

    .permission-card .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: transparent;
    }

</style>
@stop


@section('js')

<script>
    $(document).ready(function () {

        $('.permission-table').DataTable({
            responsive: true,
            autoWidth: false,
            pageLength: 10,
            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],
            order: [[0, 'asc']],
            language: {
                decimal: '',
                emptyTable: 'Nenhuma permissão cadastrada',
                info: 'Mostrando _START_ a _END_ de _TOTAL_ permissões',
                infoEmpty: 'Mostrando 0 a 0 de 0 permissões',
                infoFiltered: '(filtrado de _MAX_ permissões)',
                lengthMenu: 'Mostrar _MENU_',
                loadingRecords: 'Carregando...',
                processing: 'Processando...',
                search: 'Buscar:',
                zeroRecords: 'Nenhuma permissão encontrada',
                paginate: {
                    first: 'Primeiro',
                    last: 'Último',
                    next: 'Próximo',
                    previous: 'Anterior'
                }
            }
        });

    });
</script>

@stop
