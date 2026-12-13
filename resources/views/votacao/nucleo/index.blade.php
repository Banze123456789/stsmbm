@extends('adminlte::page')

@section('title', 'Núcleo de Votação')

@section('content_header')

    <div class="sis20-modern page-title-wrap">
        <span class="page-title-icon"><i class="fas fa-users-cog"></i></span>
        <div>
        <h1 class="m-0">
            Núcleo de Votação
        </h1>

        <small class="text-muted page-subtitle">
            Gerenciamento dos usuários autorizados
        </small>
        </div>
    </div>

@stop


@section('content')

<div class="sis20-modern">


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

            Usuários do Núcleo

        </h3>


        <div class="card-tools">

            <a
                href="{{ route('votacao-nucleo-usuarios.create') }}"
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
                id="table-votacao-nucleo"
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
                            CPF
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

                                <i class="fas fa-id-card text-muted mr-1" title="CPF"></i>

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
                                    class="btn btn-sm {{ $usuario->ativo ? 'btn-outline-danger' : 'btn-outline-success' }} btn-alterar-status"
                                    title="{{ $usuario->ativo ? 'Desativar usuário' : 'Ativar usuário' }}"
                                    data-id="{{ $usuario->id }}"
                                    data-ativo="{{ $usuario->ativo ? '1' : '0' }}"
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
                                colspan="8"
                                class="text-center text-muted py-4"
                            >

                                <i class="fas fa-users fa-2x mb-2 d-block"></i>

                                Nenhum usuário foi cadastrado no
                                Núcleo de Votação.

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
        do Núcleo de Votação.

    </div>

</div>

</div>
@stop


@section('css')

<style>
    .sis20-modern {
        font-size: 12px;
    }

    .sis20-modern .page-title-wrap {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 14px;
    }

    .sis20-modern .page-title-icon {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: rgba(0,123,255,.09);
        color: #007bff;
        font-size: 17px;
        flex: 0 0 auto;
    }

    .sis20-modern .page-title-wrap h1 {
        font-size: 24px !important;
        line-height: 1.15;
        font-weight: 600;
        margin: 0 !important;
    }

    .sis20-modern .page-subtitle {
        display: block;
        font-size: 12px;
        line-height: 1.35;
        color: #6c757d;
        margin-top: 3px;
    }

    .sis20-modern .card {
        border: 1px solid #e5e9ef;
        border-radius: 9px;
        box-shadow: 0 2px 10px rgba(0,0,0,.045);
        overflow: hidden;
    }

    .sis20-modern .card + .card {
        margin-top: 14px;
    }

    .sis20-modern .card-header {
        background: #fff;
        border-bottom: 1px solid #edf0f3;
        padding: 11px 14px;
    }

    .sis20-modern .card-title {
        font-size: 15px !important;
        font-weight: 600;
        margin: 0;
    }

    .sis20-modern .card-title i {
        font-size: 13px;
    }

    .sis20-modern .card-body {
        padding: 14px;
    }

    .sis20-modern .card-footer {
        background: #fafbfc;
        border-top: 1px solid #edf0f3;
        padding: 10px 14px;
    }

    .sis20-modern label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .sis20-modern .form-control,
    .sis20-modern select {
        font-size: 12px;
        min-height: 36px;
        border-radius: 6px;
    }

    .sis20-modern .form-text,
    .sis20-modern small {
        font-size: 11px;
        line-height: 1.4;
    }

    .sis20-modern .btn {
        font-size: 12px;
        line-height: 1.25;
        border-radius: 6px;
        padding: 7px 11px;
    }

    .sis20-modern .btn-sm {
        font-size: 12px;
        padding: 5px 9px;
    }

    .sis20-modern .btn i {
        font-size: 12px;
    }

    .sis20-modern .alert {
        font-size: 12px;
        border-radius: 7px;
        padding: 8px 10px;
        margin-bottom: 12px;
    }

    .sis20-modern .callout {
        margin: 9px 0;
        padding: 9px 11px;
        border-radius: 6px;
    }

    .sis20-modern .callout h5 {
        font-size: 12px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .sis20-modern .callout p {
        font-size: 11px;
        line-height: 1.4;
    }

    .sis20-modern .table {
        font-size: 12.5px;
    }

    .sis20-modern .table thead th {
        font-size: 11.5px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .15px;
        color: #5f6873;
        background: #f8f9fa;
        border-bottom: 1px solid #e2e6ea;
        padding: 9px 10px;
        white-space: nowrap;
    }

    .sis20-modern .table tbody td {
        padding: 8px 10px;
        vertical-align: middle;
        border-top-color: #f0f2f4;
    }

    .sis20-modern .table-hover tbody tr:hover {
        background: #fafcff;
    }

    .sis20-modern .badge {
        font-size: 11px;
        font-weight: 600;
        border-radius: 12px;
        padding: 4px 8px;
    }

    @media (max-width: 767.98px) {
        .sis20-modern .card-body {
            padding: 12px;
        }

        .sis20-modern .page-title-wrap {
            align-items: flex-start;
        }

        .sis20-modern .page-title-wrap h1 {
            font-size: 24px !important;
        }

        .sis20-modern .table thead th,
        .sis20-modern .table tbody td {
            padding: 7px 8px;
        }
    }
</style>

<style>
    .sis20-modern .small-box {
        min-height: 88px;
        border-radius: 9px;
        box-shadow: 0 2px 9px rgba(0,0,0,.04);
        margin-bottom: 14px;
        overflow: hidden;
    }

    .sis20-modern .small-box .inner {
        padding: 13px 14px;
    }

    .sis20-modern .small-box h3 {
        font-size: 24px;
        line-height: 1;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .sis20-modern .small-box p {
        font-size: 11px;
        margin: 0;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .2px;
    }

    .sis20-modern .small-box .icon {
        top: 13px;
        right: 13px;
    }

    .sis20-modern .small-box .icon i {
        font-size: 34px;
    }

    .sis20-modern .dataTables_wrapper {
        font-size: 12px;
    }

    .sis20-modern .dataTables_wrapper .dataTables_info,
    .sis20-modern .dataTables_wrapper .dataTables_paginate,
    .sis20-modern .dataTables_wrapper .dataTables_length,
    .sis20-modern .dataTables_wrapper .dataTables_filter {
        font-size: 11px;
    }

    .sis20-modern .dataTables_wrapper .dataTables_filter input,
    .sis20-modern .dataTables_wrapper .dataTables_length select {
        height: 32px;
        font-size: 12px;
        border-radius: 5px;
    }
</style>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>

$(document).ready(function () {

    $('#table-votacao-nucleo').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [[1, 'asc']],

        language: {
            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'
        }

    });

    // Evento de clique utilizando Delegação (compatível com paginação do DataTables)
    $(document).on('click', '.btn-alterar-status', function () {
        const id = $(this).data('id');
        const ativo = $(this).data('ativo') == 1; // Converte para boolean real (true/false)
        
        alterarStatus(id, ativo);
    });

});


function alterarStatus(id, ativo)
{
    const mensagem = ativo
        ? 'O usuário perderá o acesso ao relatório de participação na votação.'
        : 'O usuário voltará a ter acesso ao relatório de participação na votação.';


    Swal.fire({

        title: ativo
            ? 'Desativar usuário?'
            : 'Ativar usuário?',

        text: mensagem,

        icon: 'warning',

        showCancelButton: true,

        confirmButtonText: ativo
            ? 'Sim, desativar'
            : 'Sim, ativar',

        cancelButtonText: 'Cancelar',

        reverseButtons: true

    }).then(function (result) {

        if (!result.isConfirmed) {
            return;
        }

        $.ajax({

            url: '/votacao-nucleo-usuarios/status/' + id,

            type: 'POST',

            dataType: 'json',

            data: {
                _token: '{{ csrf_token() }}'
            },

            beforeSend: function () {

                Swal.fire({

                    title: 'Processando...',

                    text: ativo
                        ? 'Desativando usuário.'
                        : 'Ativando usuário.',

                    allowOutsideClick: false,

                    allowEscapeKey: false,

                    showConfirmButton: false,

                    didOpen: function () {
                        Swal.showLoading();
                    }

                });

            },

            success: function (response) {

                if (response && response.success) {

                    Swal.fire({

                        title: 'Sucesso!',

                        text: response.ativo
                            ? 'Usuário ativado com sucesso.'
                            : 'Usuário desativado com sucesso.',

                        icon: 'success',

                        confirmButtonText: 'Fechar'

                    }).then(function () {
                        window.location.reload();
                    });

                    return;

                }


                Swal.fire({

                    title: 'Atenção',

                    text: 'A operação não foi concluída.',

                    icon: 'warning',

                    confirmButtonText: 'Fechar'

                });

            },

            error: function (xhr) {

                let mensagem = 'Não foi possível alterar o status do usuário.';

                if (xhr.responseJSON && xhr.responseJSON.erro) {
                    mensagem = xhr.responseJSON.erro;
                }
                else if (xhr.responseJSON && xhr.responseJSON.message) {
                    mensagem = xhr.responseJSON.message;
                }
                else if (xhr.status === 419) {
                    mensagem = 'A sessão expirou. Atualize a página e tente novamente.';
                }
                else if (xhr.status === 403) {
                    mensagem = 'Você não possui permissão para realizar esta operação.';
                }
                else if (xhr.status === 404) {
                    mensagem = 'A rota para alterar o status do usuário não foi encontrada.';
                }

                Swal.fire({

                    title: 'Erro',

                    html: mensagem + '<br><br><small class="text-muted">Código HTTP: ' + xhr.status + '</small>',

                    icon: 'error',

                    confirmButtonText: 'Fechar'

                });

            }

        });

    });

}

</script>

@stop