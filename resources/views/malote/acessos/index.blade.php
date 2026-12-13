@extends('adminlte::page')

@section('title', 'Acessos ao Malote')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Acessos ao Malote / Protocolos de Envio</h1>
            <small class="text-muted">Gerencie separadamente o acesso ao Malote/Protocolos, ao Transporte Físico e a visualização dos setores CTA.</small>
        </div>
        <a href="{{ route('malote-acessos.create') }}" class="btn btn-primary mt-2 mt-md-0">
            <i class="fas fa-user-plus"></i> Conceder acesso
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-shield-alt mr-1"></i> Usuários com registro de acesso</h3>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('malote-acessos.index') }}" class="mb-3">
                <div class="row">
                    <div class="col-md-6 mb-2">
                        <label for="busca">Buscar usuário</label>
                        <input type="text" name="busca" id="busca" class="form-control" value="{{ $busca }}" placeholder="Nome ou login">
                    </div>
                    <div class="col-md-3 mb-2">
                        <label for="status">Situação do acesso</label>
                        <select name="status" id="status" class="form-control">
                            <option value="todos" {{ $status === 'todos' ? 'selected' : '' }}>Todos</option>
                            <option value="ativos" {{ $status === 'ativos' ? 'selected' : '' }}>Ativos</option>
                            <option value="inativos" {{ $status === 'inativos' ? 'selected' : '' }}>Retirados</option>
                        </select>
                    </div>
                    <div class="col-md-3 d-flex align-items-end mb-2">
                        <button type="submit" class="btn btn-primary mr-2"><i class="fas fa-search"></i> Filtrar</button>
                        <a href="{{ route('malote-acessos.index') }}" class="btn btn-secondary"><i class="fas fa-eraser"></i> Limpar</a>
                    </div>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-striped table-hover">
                    <thead>
                        <tr>
                            <th>Usuário</th>
                            <th>Login</th>
                            <th>Unidade</th>
                            <th class="text-center">Acesso</th>
                            <th class="text-center">Acesso geral CTA</th>
                            <th class="text-center">Transporte Físico</th>
                            <th>Concedido em</th>
                            <th class="text-center" style="width: 170px;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acessos as $acesso)
                            <tr>
                                <td>{{ $acesso->usuario->nome ?? 'Usuário indisponível' }}</td>
                                <td>{{ $acesso->usuario->login ?? '—' }}</td>
                                <td>{{ $acesso->usuario->unidade->unidade ?? ($acesso->usuario->idunidade ?? '—') }}</td>
                                <td class="text-center">
                                    @if($acesso->ativo)
                                        <span class="badge badge-success">Ativo</span>
                                    @else
                                        <span class="badge badge-secondary">Retirado</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    @if($acesso->ativo)
                                        <form method="POST" action="{{ route('malote-acessos.acesso-geral', $acesso->id) }}" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <div class="custom-control custom-switch d-inline-block text-left">
                                                <input
                                                    type="checkbox"
                                                    class="custom-control-input"
                                                    id="acesso_geral_{{ $acesso->id }}"
                                                    {{ $acesso->acesso_geral ? 'checked' : '' }}
                                                    onchange="this.form.submit()"
                                                >
                                                <label class="custom-control-label" for="acesso_geral_{{ $acesso->id }}">
                                                    {{ $acesso->acesso_geral ? 'Todos os setores' : 'Setores vinculados' }}
                                                </label>
                                            </div>
                                        </form>
                                    @else
                                        <span class="badge badge-light">Indisponível com acesso retirado</span>
                                    @endif
                                </td>
                                <td class="text-center align-middle">
                                    <form method="POST" action="{{ route('malote-acessos.transporte-fisico', $acesso->id) }}" class="d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <div class="custom-control custom-switch d-inline-block text-left">
                                            <input
                                                type="checkbox"
                                                class="custom-control-input"
                                                id="acesso_transporte_fisico_{{ $acesso->id }}"
                                                {{ $acesso->acesso_transporte_fisico ? 'checked' : '' }}
                                                onchange="this.form.submit()"
                                            >
                                            <label class="custom-control-label" for="acesso_transporte_fisico_{{ $acesso->id }}">
                                                {{ $acesso->acesso_transporte_fisico ? 'Liberado' : 'Bloqueado' }}
                                            </label>
                                        </div>
                                    </form>
                                </td>
                                <td>{{ $acesso->created_at ? $acesso->created_at->format('d/m/Y H:i') : '—' }}</td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('malote-acessos.toggle', $acesso->id) }}" class="d-inline" onsubmit="return confirm('{{ $acesso->ativo ? 'Confirma retirar o acesso deste usuário? O usuário e o histórico serão preservados.' : 'Confirma reativar o acesso deste usuário?' }}');">
                                        @csrf
                                        @method('PATCH')
                                        @if($acesso->ativo)
                                            <button type="submit" class="btn btn-sm btn-warning"><i class="fas fa-user-lock"></i> Retirar acesso</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-success"><i class="fas fa-user-check"></i> Reativar</button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">Nenhum registro de acesso encontrado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $acessos->links() }}</div>
        </div>
    </div>
@stop
