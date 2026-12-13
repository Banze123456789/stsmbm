@extends('adminlte::page')

@section('title', 'Permissões - Atividades Externas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center page-header-sis20">
        <h1 class="mb-0">
            <i class="fas fa-user-lock mr-2"></i>
            Permissões - Atividades Externas
        </h1>

        <a href="{{ url('/acesso') }}" class="btn btn-secondary sis20-btn">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success sis20-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger sis20-alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger sis20-alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-info card-outline sis20-card">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-users-cog mr-1"></i>
                Usuários autorizados
            </h3>

            <div class="card-tools">
                <a href="{{ route('atividades_externas.permissao.create') }}"
                   class="btn btn-info btn-sm">
                    <i class="fas fa-plus mr-1"></i>
                    Conceder acesso
                </a>
            </div>
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('atividades_externas.permissao.index') }}"
                  class="mb-3">

                <div class="row">
                    <div class="col-md-10">
                        <label for="busca">Pesquisar usuário</label>

                        <input type="text"
                               name="busca"
                               id="busca"
                               class="form-control"
                               value="{{ $busca }}"
                               placeholder="Nome, login ou e-mail">
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fas fa-search mr-1"></i>
                            Pesquisar
                        </button>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm sis20-table">
                    <thead class="thead-light">
                        <tr>
                            <th>Usuário</th>
                            <th>Login</th>
                            <th>E-mail</th>
                            <th class="text-center">Status</th>
                            <th class="text-center" style="width: 230px;">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($permissoes as $permissao)
                            <tr>
                                <td>{{ $permissao->nome ?? 'Usuário não informado' }}</td>
                                <td>{{ $permissao->login ?? '-' }}</td>
                                <td>{{ $permissao->email ?? '-' }}</td>

                                <td class="text-center">
                                    @if($permissao->ativo)
                                        <span class="badge badge-success">Ativo</span>
                                    @else
                                        <span class="badge badge-secondary">Inativo</span>
                                    @endif
                                </td>

                                <td class="text-center">
                                    @if($permissao->ativo)
                                        <form method="POST"
                                              action="{{ route('atividades_externas.permissao.desativar', $permissao->id) }}"
                                              class="d-inline form-status">
                                            @csrf

                                            <button type="button"
                                                    class="btn btn-warning btn-sm btn-status">
                                                <i class="fas fa-ban mr-1"></i>
                                                Desativar
                                            </button>
                                        </form>
                                    @else
                                        <form method="POST"
                                              action="{{ route('atividades_externas.permissao.ativar', $permissao->id) }}"
                                              class="d-inline form-status">
                                            @csrf

                                            <button type="button"
                                                    class="btn btn-success btn-sm btn-status">
                                                <i class="fas fa-check mr-1"></i>
                                                Ativar
                                            </button>
                                        </form>
                                    @endif

                                    <form method="POST"
                                          action="{{ route('atividades_externas.permissao.destroy', $permissao->id) }}"
                                          class="d-inline form-excluir">
                                        @csrf
                                        @method('DELETE')

                                        <button type="button"
                                                class="btn btn-danger btn-sm btn-excluir">
                                            <i class="fas fa-trash mr-1"></i>
                                            Excluir
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">
                                    <i class="fas fa-info-circle fa-2x text-muted mb-2"></i>
                                    <p class="mb-0 text-muted">
                                        Nenhum usuário com permissão cadastrada.
                                    </p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($permissoes instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator)
                <div class="mt-3 sis20-pagination">
                    {{ $permissoes->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>

@stop


@section('css')
<style>
    .page-header-sis20 h1 {
        font-size: 24px;
        line-height: 1.2;
        margin: 0;
        font-weight: 600;
    }
    .page-header-sis20 h1 i {
        font-size: 21px;
    }
    .page-header-sis20 .btn {
        font-size: 12px;
        padding: .38rem .65rem;
    }
    .sis20-card {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        border-width: 1px;
    }
    .sis20-card .card-header {
        padding: .65rem .9rem;
        min-height: 44px;
    }
    .sis20-card .card-title {
        font-size: 15px;
        font-weight: 600;
        margin: 0;
    }
    .sis20-card .card-body {
        padding: .9rem;
    }
    .sis20-card .card-footer {
        padding: .65rem .9rem;
    }
    .sis20-card label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .sis20-card .form-control,
    .sis20-card .btn {
        font-size: 12px;
    }
    .sis20-card .form-control {
        min-height: 36px;
        padding: .35rem .6rem;
    }
    .sis20-card .form-text,
    .sis20-card .text-muted {
        font-size: 11px;
    }
    .sis20-alert {
        font-size: 12px;
        padding: .55rem .75rem;
    }
    .sis20-table {
        font-size: 12.5px;
        margin-bottom: 0;
    }
    .sis20-table thead th {
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        padding: .55rem .65rem;
    }
    .sis20-table tbody td {
        padding: .5rem .65rem;
        vertical-align: middle;
    }
    .sis20-table .badge {
        font-size: 11px;
        padding: .32rem .5rem;
    }
    .sis20-table .btn {
        font-size: 12px;
        padding: .3rem .5rem;
    }
    .sis20-empty {
        padding: 2rem 1rem !important;
    }
    .sis20-empty h5 {
        font-size: 14px;
    }
    .sis20-empty p {
        font-size: 12px;
    }
    .sis20-pagination {
        font-size: 11px;
    }
    #usuarios_resultados {
        font-size: 12px;
    }
    #usuarios_resultados .list-group-item {
        padding: .5rem .65rem;
        line-height: 1.35;
    }
    #usuario_selecionado {
        font-size: 12px;
    }
    @media (max-width: 767.98px) {
        .page-header-sis20 {
            align-items: flex-start !important;
        }
        .page-header-sis20 .mt-2 {
            margin-top: .6rem !important;
            width: 100%;
        }
        .page-header-sis20 .mt-2 .btn {
            width: 100%;
        }
        .sis20-card .card-body {
            padding: .7rem;
        }
        .sis20-card .card-footer {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .sis20-card .card-footer .btn {
            width: 100%;
        }
        .sis20-table {
            font-size: 12px;
        }
    }
</style>
@stop

@section('js')
<script>
$(document).ready(function () {

    $('.btn-status').on('click', function () {
        const form = $(this).closest('form');

        Swal.fire({
            title: 'Confirmar alteração?',
            text: 'O status da permissão será alterado.',
            icon: 'question',
            showCancelButton: true,
            confirmButtonText: 'Sim, continuar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

    $('.btn-excluir').on('click', function () {
        const form = $(this).closest('form');

        Swal.fire({
            title: 'Excluir permissão?',
            text: 'O usuário perderá o acesso ao Administrador de Atividades Externas.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (result) {
            if (result.isConfirmed) {
                form.submit();
            }
        });
    });

});
</script>
@stop
