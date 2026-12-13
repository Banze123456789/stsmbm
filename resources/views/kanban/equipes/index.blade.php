@extends('adminlte::page')

@section('title', 'Equipes do Kanban')

@section('content_header')
    <h1><i class="fas fa-users text-primary"></i> Equipes do Kanban</h1>
    <p class="text-muted">Consulte as equipes e os profissionais vinculados.</p>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            {{ session('error') }}
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-list"></i> Equipes cadastradas</h3>
            <div class="card-tools">
                <a href="{{ route('kanban.equipes.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus"></i> Nova equipe
                </a>
            </div>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Equipe</th>
                        <th>Descrição</th>
                        <th class="text-center">Profissionais ativos</th>
                        <th class="text-center">Status</th>
                        <th class="text-right">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($equipes as $equipe)
                        <tr>
                            <td class="align-middle"><strong>{{ $equipe->nome }}</strong></td>
                            <td class="align-middle">{{ $equipe->descricao ?: '—' }}</td>
                            <td class="text-center align-middle">
                                <span class="badge badge-info">{{ $equipe->usuarios_ativos_count }}</span>
                            </td>
                            <td class="text-center align-middle">
                                @if($equipe->ativo)
                                    <span class="badge badge-success">Ativa</span>
                                @else
                                    <span class="badge badge-secondary">Inativa</span>
                                @endif
                            </td>
                            <td class="text-right align-middle">
                                <a href="{{ route('kanban.equipes.show', $equipe) }}" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye"></i> Abrir
                                </a>
                                <a href="{{ route('kanban.equipes.edit', $equipe) }}" class="btn btn-warning btn-sm" title="Editar">
                                    <i class="fas fa-edit"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted p-4">
                                <i class="fas fa-users fa-2x mb-2"></i><br>
                                Nenhuma equipe disponível para seu usuário.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if(method_exists($equipes, 'links'))
            <div class="card-footer">{{ $equipes->links() }}</div>
        @endif
    </div>
@stop
