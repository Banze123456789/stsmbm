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

<style>
.votacao-page {
    font-size: 12px;
}

.votacao-page .votacao-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 14px;
}

.votacao-page .votacao-header h1 {
    font-size: 24px;
    line-height: 1.15;
    font-weight: 600;
    margin: 0;
}

.votacao-page .votacao-subtitle {
    font-size: 12px;
    color: #6c757d;
    margin: 3px 0 0;
}

.votacao-page .votacao-header .btn {
    font-size: 12px;
    border-radius: 6px;
    padding: 7px 11px;
}

.votacao-page .kpi-card {
    position: relative;
    min-height: 88px;
    border: 1px solid #e3e7ec;
    border-radius: 9px;
    background: #fff;
    box-shadow: 0 2px 9px rgba(0,0,0,.04);
    padding: 12px 14px;
    overflow: hidden;
}

.votacao-page .kpi-card:after {
    content: "";
    position: absolute;
    right: -20px;
    top: -20px;
    width: 68px;
    height: 68px;
    border-radius: 50%;
    background: rgba(0,123,255,.045);
}

.votacao-page .kpi-label {
    font-size: 11px;
    font-weight: 700;
    color: #6c757d;
    text-transform: uppercase;
    letter-spacing: .2px;
}

.votacao-page .kpi-value {
    font-size: 24px;
    line-height: 1.05;
    font-weight: 700;
    margin-top: 5px;
}

.votacao-page .kpi-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 29px;
    height: 29px;
    border-radius: 7px;
    font-size: 13px;
    margin-bottom: 5px;
}

.votacao-page .votacao-list-card {
    border: 1px solid #e3e7ec;
    border-radius: 9px;
    box-shadow: 0 2px 10px rgba(0,0,0,.045);
    overflow: hidden;
}

.votacao-page .votacao-list-card > .card-header {
    background: #fff;
    border-bottom: 1px solid #edf0f3;
    padding: 11px 14px;
}

.votacao-page .votacao-list-card > .card-header .card-title {
    font-size: 15px;
    font-weight: 600;
    margin: 0;
}

.votacao-page table.dataTable {
    margin: 0 !important;
    font-size: 12.5px;
}

.votacao-page table.dataTable thead th {
    font-size: 11.5px;
    font-weight: 700;
    color: #5f6873;
    background: #f8f9fa;
    border-bottom: 1px solid #e1e5e9;
    padding: 9px 11px;
    white-space: nowrap;
}

.votacao-page table.dataTable tbody td {
    font-size: 12.5px;
    padding: 8px 11px;
    vertical-align: middle;
    border-top: 1px solid #f0f2f4;
}

.votacao-page table.dataTable tbody tr:hover { 
    background: #fafcff;
}

.votacao-page .badge {
    font-size: 11px;
    border-radius: 12px;
    padding: 4px 8px;
    font-weight: 600;
}

.votacao-page .table-action {
    font-size: 12px;
    padding: 5px 9px;
    border-radius: 5px;
}

.votacao-page .dataTables_wrapper {
    font-size: 12px;
}

.votacao-page .dataTables_wrapper .dataTables_info,
.votacao-page .dataTables_wrapper .dataTables_paginate,
.votacao-page .dataTables_wrapper .dataTables_length,
.votacao-page .dataTables_wrapper .dataTables_filter {
    font-size: 11px;
}

.votacao-page .dataTables_wrapper .dataTables_filter input,
.votacao-page .dataTables_wrapper .dataTables_length select {
    height: 32px;
    font-size: 12px;
    border-radius: 5px;
}

.votacao-page .dataTables_wrapper .dataTables_filter,
.votacao-page .dataTables_wrapper .dataTables_length {
    padding: 9px 12px 5px;
}

.votacao-page .dataTables_wrapper .dataTables_info,
.votacao-page .dataTables_wrapper .dataTables_paginate {
    padding: 9px 12px 10px;
}

@media(max-width:767.98px) {
    .votacao-page .votacao-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .votacao-page .votacao-header .btn {
        width: 100%;
    }

    .votacao-page table.dataTable thead th,
    .votacao-page table.dataTable tbody td {
        padding: 7px 8px;
    }
}
</style>

@section('content')

<div class="votacao-page">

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
                            <th>CPF</th>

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
                                    <i class="fas fa-id-card text-secondary mr-1" title="CPF"></i>
                                    {{ preg_replace('/[^0-9]/', '', $usuario->cpf ?? '') }}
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

</div>

@stop

@section('js')

{{-- SweetAlert2: necessário para o alterarStatus() --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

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