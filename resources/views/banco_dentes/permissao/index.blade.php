@extends('adminlte::page')

@section('title', 'Permissão - Relatório do Banco de Dentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0 font-weight-bold" style="font-size: 24px;">
                <i class="fas fa-tooth text-success mr-2"></i>
                Permissão - Relatório do Banco de Dentes
            </h1>
            <div class="text-muted" style="font-size: 12px;">
                Gerencie os usuários autorizados a acessar o relatório.
            </div>
        </div>

        <a href="{{ route('banco-dentes.permissao.create') }}" class="btn btn-success btn-sm">
            <i class="fas fa-user-plus mr-1"></i>
            Conceder acesso
        </a>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card card-outline card-success">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="card-title" style="font-size: 15px;">
                    <i class="fas fa-users-cog mr-1"></i>
                    Usuários autorizados
                </h3>

                <span class="badge badge-success">
                    {{ $permissoes->total() }} registro(s)
                </span>
            </div>
        </div>

        <div class="card-body">
            <form method="GET" action="{{ route('banco-dentes.permissao.index') }}" class="mb-3">
                <div class="row align-items-end">
                    <div class="col-md-8">
                        <label for="busca" style="font-size: 12px;">Pesquisar usuário</label>
                        <input
                            type="text"
                            id="busca"
                            name="busca"
                            value="{{ $busca }}"
                            class="form-control form-control-sm"
                            placeholder="Nome, login ou e-mail"
                        >
                    </div>

                    <div class="col-md-4 mt-2 mt-md-0">
                        <button type="submit" class="btn btn-primary btn-sm">
                            <i class="fas fa-search mr-1"></i>
                            Pesquisar
                        </button>

                        <a href="{{ route('banco-dentes.permissao.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-eraser mr-1"></i>
                            Limpar
                        </a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-sm table-hover table-bordered mb-0">
                    <thead class="thead-light">
                        <tr>
                            <th style="font-size: 12px;">Usuário</th>
                            <th style="font-size: 12px;">Login</th>
                            <th style="font-size: 12px;">E-mail</th>
                            <th style="font-size: 12px;">Unidade</th>
                            <th style="font-size: 12px; width: 110px;">Status</th>
                            <th style="font-size: 12px; width: 170px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($permissoes as $permissao)
                            <tr>
                                <td style="font-size: 12px;">{{ $permissao->nome }}</td>
                                <td style="font-size: 12px;">{{ $permissao->login }}</td>
                                <td style="font-size: 12px;">{{ $permissao->email ?: '-' }}</td>
                                <td style="font-size: 12px;">{{ $permissao->idunidade ?: '-' }}</td>
                                <td>
                                    @if($permissao->ativo)
                                        <span class="badge badge-success">Ativo</span>
                                    @else
                                        <span class="badge badge-secondary">Inativo</span>
                                    @endif
                                </td>
                                <td>
                                    @if($permissao->ativo)
                                        <form action="{{ route('banco-dentes.permissao.desativar', $permissao->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-warning btn-xs" title="Desativar">
                                                <i class="fas fa-user-slash"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('banco-dentes.permissao.ativar', $permissao->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-success btn-xs" title="Ativar">
                                                <i class="fas fa-user-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    <form
                                        action="{{ route('banco-dentes.permissao.destroy', $permissao->id) }}"
                                        method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Deseja remover definitivamente esta permissão?');"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-xs" title="Remover">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted" style="font-size: 12px; padding: 25px;">
                                    Nenhum usuário possui permissão cadastrada.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($permissoes->hasPages())
            <div class="card-footer">
                {{ $permissoes->links() }}
            </div>
        @endif
    </div>

@stop
