@extends('adminlte::page')

@section('title', 'Controle de Acesso - Deslocamentos')

@section('css')
<style>
    .acesso-deslocamento-header {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:12px; margin-bottom:14px;
    }
    .acesso-deslocamento-header h1 {
        margin:0; color:#26364a; font-size:1.35rem; font-weight:700;
        letter-spacing:-.35px;
    }
    .acesso-deslocamento-header small { display:block; margin-top:4px; color:#8793a2; font-size:11px; }
    .acesso-deslocamento-header .btn {
        border-radius:6px; padding:7px 11px; font-size:10px; font-weight:600;
    }
    .acesso-deslocamento-card {
        border:1px solid #e5eaf1 !important; border-top:3px solid #1680df !important;
        border-radius:8px !important; box-shadow:0 3px 12px rgba(28,45,70,.055) !important;
    }
    .acesso-deslocamento-card > .card-header {
        min-height:43px; padding:9px 14px; background:#fbfcfe;
        border-bottom:1px solid #edf1f5;
    }
    .acesso-deslocamento-card .card-title {
        color:#34445a; font-size:12px; font-weight:700;
    }
    .acesso-deslocamento-card .card-title i { color:#1680df; }
    .acesso-deslocamento-card .card-tools .badge {
        padding:5px 8px; border-radius:20px; font-size:9px; font-weight:700;
    }
    .acesso-deslocamento-card > .card-body { padding:13px 14px; }
    .acesso-deslocamento-alert {
        padding:8px 11px; margin-bottom:10px; border-radius:6px; font-size:11px;
    }
    .acesso-deslocamento-search { margin-bottom:12px; }
    .acesso-deslocamento-search .form-control {
        height:36px; border-color:#dfe5ed; border-radius:6px 0 0 6px;
        background:#fbfcfe; font-size:11px; box-shadow:none;
    }
    .acesso-deslocamento-search .form-control:focus {
        border-color:#80b9f1; background:#fff;
        box-shadow:0 0 0 3px rgba(0,123,255,.08);
    }
    .acesso-deslocamento-search .btn {
        height:36px; padding:6px 12px; font-size:10px; font-weight:700;
    }
    .acesso-deslocamento-search .btn-info { background:#1680df; border-color:#1680df; }
    .acesso-deslocamento-search .btn-default { border-color:#dfe5ed; color:#596a7e; }
    .acesso-deslocamento-table { margin-bottom:10px; }
    .acesso-deslocamento-table thead th {
        padding:9px 10px; border-top:0; border-bottom:1px solid #e5ebf2;
        background:#f6f8fb; color:#738196; font-size:9px;
        font-weight:800; letter-spacing:.4px; text-transform:uppercase; white-space:nowrap;
    }
    .acesso-deslocamento-table tbody td {
        padding:8px 10px; border-top:1px solid #eef1f5;
        color:#4c5b6e; font-size:10.5px; vertical-align:middle;
    }
    .acesso-deslocamento-table tbody tr { transition:background .12s ease; }
    .acesso-deslocamento-table tbody tr:hover { background:#f6faff; }
    .acesso-deslocamento-table .usuario-nome { color:#304158; font-weight:700; }
    .acesso-deslocamento-table .badge {
        padding:4px 7px; border-radius:20px; font-size:9px; font-weight:700;
    }
    .acesso-deslocamento-table .btn {
        min-width:105px; padding:5px 8px; border-radius:5px;
        font-size:9px; font-weight:700; white-space:nowrap;
    }
    .acesso-deslocamento-footer {
        display:flex; align-items:center; justify-content:space-between;
        flex-wrap:wrap; gap:8px; padding-top:9px; border-top:1px solid #edf1f5;
    }
    .acesso-deslocamento-footer > small { color:#8793a2; font-size:10px; }

    /* Paginação Bootstrap 4: evita os SVGs gigantes do paginator Tailwind */
    .acesso-deslocamento-footer nav { margin-left:auto; }
    .acesso-deslocamento-footer .pagination {
        display:flex; flex-wrap:wrap; align-items:center; gap:3px;
        margin:0; padding:0;
    }
    .acesso-deslocamento-footer .page-item { margin:0; }
    .acesso-deslocamento-footer .page-link {
        display:flex; align-items:center; justify-content:center;
        min-width:29px; height:29px; padding:4px 8px;
        border:1px solid #e1e7ef; border-radius:5px !important;
        background:#fff; color:#53657a; font-size:10px; line-height:1.2;
        box-shadow:none;
    }
    .acesso-deslocamento-footer .page-link:hover {
        z-index:1; border-color:#9fc8ef; background:#f2f7fd; color:#086dcc;
    }
    .acesso-deslocamento-footer .page-item.active .page-link {
        border-color:#1680df; background:#1680df; color:#fff;
    }
    .acesso-deslocamento-footer .page-item.disabled .page-link {
        background:#f7f9fb; color:#b3bdc8; cursor:not-allowed;
    }
    .acesso-deslocamento-footer .page-link svg {
        width:12px !important; height:12px !important; max-width:12px; max-height:12px;
    }
    @media(max-width:767px) {
        .acesso-deslocamento-table { min-width:760px; }
        .acesso-deslocamento-footer { align-items:flex-start; flex-direction:column; }
        .acesso-deslocamento-footer nav { margin-left:0; max-width:100%; }
        .acesso-deslocamento-footer .pagination { gap:2px; }
        .acesso-deslocamento-header h1 { font-size:1.15rem; }
    }
</style>
@stop

@section('content_header')
<div class="acesso-deslocamento-header">
    <div>
        <h1 class="m-0 text-dark">Controle de Acesso do Deslocamentos</h1>
        <small class="text-muted">Libere ou revogue o acesso dos usuários ao módulo.</small>
    </div>
    <a href="{{ route('acesso.index') }}" class="btn btn-outline-secondary btn-sm mt-2 mt-md-0">
        <i class="fas fa-arrow-left mr-1"></i> Voltar à Gestão de Acesso
    </a>
</div>
@stop

@section('content')
<div class="card card-outline card-info acesso-deslocamento-card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-route mr-2"></i>Usuários do SIS20</h3>
        <div class="card-tools"><span class="badge badge-info">{{ $totalUsuarios }} usuários</span></div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show acesso-deslocamento-alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span>&times;</span></button>
            </div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger acesso-deslocamento-alert">{{ $errors->first() }}</div>
        @endif

        <form method="GET" action="{{ route('deslocamentos.acessos.index') }}" class="acesso-deslocamento-search">
            <div class="input-group">
                <input type="text" name="busca" value="{{ $busca }}" class="form-control"
                       placeholder="Pesquisar por usuário, login ou colaborador...">
                <div class="input-group-append">
                    <button class="btn btn-info" type="submit"><i class="fas fa-search mr-1"></i> Buscar</button>
                    <a href="{{ route('deslocamentos.acessos.index') }}" class="btn btn-default">Limpar</a>
                </div>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover acesso-deslocamento-table">
                <thead>
                    <tr>
                        <th style="width:80px">ID</th>
                        <th>Usuário</th>
                        <th>Login</th>
                        <th>Colaborador</th>
                        <th class="text-center" style="width:145px">Acesso</th>
                        <th class="text-right" style="width:160px">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($usuarios as $usuario)
                        @php($liberado = (bool) $usuario->acesso_ativo)
                        <tr>
                            <td>{{ $usuario->id }}</td>
                            <td class="usuario-nome">{{ $usuario->nome ?: 'Nome não informado' }}</td>
                            <td>{{ $usuario->login ?: '—' }}</td>
                            <td>{{ $usuario->colaborador_nome ?: 'Não vinculado' }}</td>
                            <td class="text-center">
                                @if($liberado)
                                    <span class="badge badge-success"><i class="fas fa-check-circle mr-1"></i> Liberado</span>
                                @else
                                    <span class="badge badge-secondary"><i class="fas fa-lock mr-1"></i> Sem acesso</span>
                                @endif
                            </td>
                            <td class="text-right">
                                <form method="POST" action="{{ route('deslocamentos.acessos.atualizar', $usuario->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="ativo" value="{{ $liberado ? 0 : 1 }}">
                                    <input type="hidden" name="busca" value="{{ $busca }}">
                                    @if($liberado)
                                        <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('Revogar o acesso deste usuário ao módulo de Deslocamentos?')">
                                            <i class="fas fa-ban mr-1"></i> Revogar
                                        </button>
                                    @else
                                        <button type="submit" class="btn btn-sm btn-success">
                                            <i class="fas fa-unlock mr-1"></i> Liberar acesso
                                        </button>
                                    @endif
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-muted py-4">Nenhum usuário encontrado.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="acesso-deslocamento-footer">
            <small class="text-muted">Exibindo {{ $usuarios->firstItem() ?? 0 }} a {{ $usuarios->lastItem() ?? 0 }} de {{ $usuarios->total() }} usuário(s).</small>
            {{ $usuarios->onEachSide(1)->links('pagination::bootstrap-4') }}
        </div>
    </div>
</div>
@stop
