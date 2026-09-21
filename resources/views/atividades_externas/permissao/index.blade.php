@extends('adminlte::page')

@section('title', 'Permissões - Atividades Externas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-user-lock mr-2"></i>
            Permissões - Atividades Externas
        </h1>

        <a href="{{ url('/acesso') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-info card-outline">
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
                <table class="table table-bordered table-hover table-sm">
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
                <div class="mt-3">
                    {{ $permissoes->withQueryString()->links() }}
                </div>
            @endif

        </div>
    </div>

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
