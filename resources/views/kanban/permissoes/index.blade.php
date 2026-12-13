
@extends('adminlte::page')

@section('title', 'Gerenciar acessos | Kanban')

@section('content_header')
    <div class="kanban-page-header">
        <div class="d-flex align-items-center">
            <div class="kanban-header-icon">
                <i class="fas fa-user-shield"></i>
            </div>

            <div>
                <h1>Gerenciar acessos do Kanban</h1>
                <p>Administração de usuários e permissões de acesso ao módulo Kanban.</p>
            </div>
        </div>

        <div class="kanban-header-tag">
            <i class="fas fa-columns mr-1"></i>
            SIS20 / Kanban
        </div>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show kanban-alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- PESQUISA --}}
    <div class="kanban-search-card">
        <div class="kanban-search-heading">
            <div class="kanban-section-icon">
                <i class="fas fa-search"></i>
            </div>

            <div>
                <h5>Pesquisar usuários</h5>
                <small>Localize um profissional pelo nome ou login.</small>
            </div>
        </div>

        <form method="GET" action="{{ route('kanban.permissoes.index') }}">
            <div class="row align-items-end">
                <div class="col-lg-7 col-md-8">
                    <label for="busca">Nome ou login</label>

                    <div class="kanban-input-group">
                        <i class="fas fa-user"></i>

                        <input
                            type="text"
                            name="busca"
                            id="busca"
                            class="form-control"
                            value="{{ $busca }}"
                            placeholder="Digite o nome ou login do profissional"
                        >
                    </div>
                </div>

                <div class="col-lg-5 col-md-4 mt-3 mt-md-0">
                    <div class="kanban-search-actions">
                        <button type="submit" class="btn kanban-btn-primary">
                            <i class="fas fa-search mr-1"></i>
                            Pesquisar
                        </button>

                        <a href="{{ route('kanban.permissoes.index') }}"
                           class="btn kanban-btn-light">
                            <i class="fas fa-eraser mr-1"></i>
                            Limpar
                        </a>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- LISTAGEM --}}
    <div class="kanban-list-card">

        <div class="kanban-list-header">
            <div>
                <h5>
                    <i class="fas fa-users mr-2"></i>
                    Usuários cadastrados
                </h5>

                <small>Gerencie individualmente as permissões dos profissionais.</small>
            </div>

            <div class="kanban-total-users">
                <i class="fas fa-user-check mr-1"></i>
                {{ number_format($usuarios->total(), 0, ',', '.') }}
                {{ $usuarios->total() === 1 ? 'usuário' : 'usuários' }}
            </div>
        </div>

        <div class="table-responsive">
            <table class="table kanban-users-table">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 75px;">ID</th>
                        <th>Profissional</th>
                        <th style="width: 230px;">Login</th>
                        <th style="width: 200px;">Acesso Kanban</th>
                        <th class="text-right" style="width: 150px;">Ação</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($usuarios as $usuario)
                        <tr>
                            <td class="text-center text-muted">
                                {{ $usuario->id }}
                            </td>

                            <td>
                                <div class="kanban-user-name">
                                    <div class="kanban-user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>

                                    <span>{{ $usuario->nome }}</span>
                                </div>
                            </td>

                            <td>
                                <span class="kanban-user-login">
                                    {{ $usuario->login }}
                                </span>
                            </td>

                            <td>
                                @if($usuario->kanban_ativo === null)
                                    <span class="kanban-status status-none">
                                        <i class="fas fa-minus-circle"></i>
                                        Não concedido
                                    </span>

                                @elseif($usuario->kanban_ativo)
                                    <span class="kanban-status status-active">
                                        <i class="fas fa-check-circle"></i>
                                        Ativo
                                    </span>

                                    @if($usuario->acesso_global)
                                        <span class="kanban-status status-global">
                                            <i class="fas fa-globe"></i>
                                            Global
                                        </span>
                                    @endif

                                @else
                                    <span class="kanban-status status-suspended">
                                        <i class="fas fa-pause-circle"></i>
                                        Suspenso
                                    </span>
                                @endif
                            </td>

                            <td class="text-right">
                                <a href="{{ route('kanban.permissoes.edit', $usuario->id) }}"
                                   class="btn kanban-btn-configure">
                                    <i class="fas fa-user-cog mr-1"></i>
                                    Configurar
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">
                                <div class="kanban-empty-state">
                                    <i class="fas fa-user-slash"></i>
                                    <strong>Nenhum usuário encontrado</strong>
                                    <span>Verifique o nome ou login informado na pesquisa.</span>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- RODAPÉ E PAGINAÇÃO --}}
        @if($usuarios->hasPages())
            <div class="kanban-pagination-footer">

                <div class="kanban-pagination-info">
                    Exibindo
                    <strong>{{ $usuarios->firstItem() }}</strong>
                    até
                    <strong>{{ $usuarios->lastItem() }}</strong>
                    de
                    <strong>{{ $usuarios->total() }}</strong>
                    usuários
                </div>

                <div class="kanban-pagination">
                    {{ $usuarios->links('pagination::bootstrap-4') }}
                </div>

            </div>
        @endif

    </div>

@stop

@section('css')
<style>
    .kanban-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 20px;
    }

    .kanban-page-header h1 {
        color: #243447;
        font-size: 23px;
        font-weight: 700;
        margin: 0 0 5px;
    }

    .kanban-page-header p {
        color: #64748b;
        font-size: 12px;
        margin: 0;
    }

    .kanban-header-icon {
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f1ff;
        color: #2878d0;
        border-radius: 10px;
        font-size: 20px;
        margin-right: 13px;
    }

    .kanban-header-tag {
        background: #edf4fc;
        color: #356b9e;
        border: 1px solid #dce9f7;
        border-radius: 20px;
        padding: 7px 13px;
        font-size: 11px;
        font-weight: 600;
    }

    .kanban-alert {
        border-radius: 8px;
        font-size: 13px;
    }

    .kanban-search-card,
    .kanban-list-card {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(30, 50, 70, .045);
        margin-bottom: 18px;
    }

    .kanban-search-card {
        padding: 18px 20px 20px;
        border-top: 3px solid #2878d0;
    }

    .kanban-search-heading {
        display: flex;
        align-items: center;
        margin-bottom: 18px;
    }

    .kanban-section-icon {
        width: 35px;
        height: 35px;
        border-radius: 8px;
        background: #edf4fc;
        color: #2878d0;
        display: flex;
        justify-content: center;
        align-items: center;
        margin-right: 11px;
    }

    .kanban-search-heading h5,
    .kanban-list-header h5 {
        font-size: 14px;
        font-weight: 700;
        color: #334155;
        margin: 0 0 3px;
    }

    .kanban-search-heading small,
    .kanban-list-header small {
        color: #8793a2;
        font-size: 11px;
    }

    .kanban-search-card label {
        color: #475569;
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .kanban-input-group {
        position: relative;
    }

    .kanban-input-group > i {
        position: absolute;
        left: 12px;
        top: 12px;
        color: #94a3b8;
        font-size: 13px;
        z-index: 2;
    }

    .kanban-input-group .form-control {
        height: 39px;
        border: 1px solid #dce3eb;
        border-radius: 7px;
        padding-left: 35px;
        font-size: 12px;
        box-shadow: none;
    }

    .kanban-input-group .form-control:focus {
        border-color: #80b5ed;
        box-shadow: 0 0 0 3px rgba(40, 120, 208, .09);
    }

    .kanban-search-actions {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .kanban-btn-primary {
        background: #2878d0;
        border: 1px solid #2878d0;
        color: #fff;
        border-radius: 7px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 600;
    }

    .kanban-btn-primary:hover {
        background: #1e65b5;
        color: #fff;
    }

    .kanban-btn-light {
        background: #f8fafc;
        border: 1px solid #dce3eb;
        color: #526174;
        border-radius: 7px;
        padding: 9px 14px;
        font-size: 12px;
        font-weight: 600;
    }

    .kanban-btn-light:hover {
        background: #edf2f7;
        color: #334155;
    }

    .kanban-list-card {
        overflow: hidden;
    }

    .kanban-list-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 16px 20px;
        border-bottom: 1px solid #edf0f4;
    }

    .kanban-list-header h5 {
        font-size: 14px;
    }

    .kanban-list-header h5 i {
        color: #2878d0;
    }

    .kanban-total-users {
        background: #edf4fc;
        color: #356b9e;
        border-radius: 20px;
        padding: 7px 12px;
        font-size: 11px;
        font-weight: 700;
    }

    .kanban-users-table {
        margin: 0;
        font-size: 12px;
        color: #475569;
    }

    .kanban-users-table thead th {
        background: #f7f9fc;
        color: #64748b;
        border-top: 0;
        border-bottom: 1px solid #e8edf3;
        padding: 12px 14px;
        font-size: 10px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .35px;
        white-space: nowrap;
    }

    .kanban-users-table tbody td {
        padding: 11px 14px;
        vertical-align: middle;
        border-top: 1px solid #edf0f4;
    }

    .kanban-users-table tbody tr:hover {
        background: #f8fbff;
    }

    .kanban-user-name {
        display: flex;
        align-items: center;
        gap: 10px;
        color: #334155;
        font-weight: 600;
    }

    .kanban-user-avatar {
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        background: #edf4fc;
        color: #4785c3;
        border-radius: 50%;
        font-size: 11px;
    }

    .kanban-user-login {
        color: #64748b;
        font-size: 11px;
    }

    .kanban-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 10px;
        font-weight: 600;
        margin: 2px 3px 2px 0;
        white-space: nowrap;
    }

    .status-none {
        background: #f1f3f5;
        color: #687586;
    }

    .status-active {
        background: #e8f7ee;
        color: #21834b;
    }

    .status-global {
        background: #e8f1ff;
        color: #2878d0;
    }

    .status-suspended {
        background: #fff3df;
        color: #a66a13;
    }

    .kanban-btn-configure {
        background: #edf4fc;
        border: 1px solid #d9e8f8;
        color: #2878d0;
        border-radius: 6px;
        padding: 6px 11px;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .kanban-btn-configure:hover {
        background: #2878d0;
        border-color: #2878d0;
        color: #fff;
    }

    .kanban-empty-state {
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: 35px 15px;
        color: #94a3b8;
        gap: 7px;
    }

    .kanban-empty-state i {
        font-size: 27px;
        margin-bottom: 5px;
    }

    .kanban-empty-state strong {
        color: #64748b;
        font-size: 13px;
    }

    .kanban-empty-state span {
        font-size: 11px;
    }

    .kanban-pagination-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        padding: 14px 18px;
        border-top: 1px solid #edf0f4;
    }

    .kanban-pagination-info {
        color: #8793a2;
        font-size: 11px;
    }

    .kanban-pagination-info strong {
        color: #475569;
    }

    .kanban-pagination {
        display: flex;
        justify-content: flex-end;
    }

    .kanban-pagination nav {
        margin: 0;
    }

    .kanban-pagination .pagination {
        margin: 0;
        flex-wrap: wrap;
        gap: 3px;
    }

    .kanban-pagination .page-link {
        border: 1px solid #e1e7ef;
        border-radius: 5px !important;
        color: #526174;
        font-size: 11px;
        padding: 6px 10px;
        box-shadow: none;
    }

    .kanban-pagination .page-item.active .page-link {
        background: #2878d0;
        border-color: #2878d0;
        color: #fff;
    }

    .kanban-pagination .page-item.disabled .page-link {
        color: #b5bec9;
        background: #f8fafc;
    }

    @media (max-width: 767px) {
        .kanban-page-header {
            align-items: flex-start;
        }

        .kanban-page-header h1 {
            font-size: 19px;
        }

        .kanban-header-tag {
            margin-left: 57px;
        }

        .kanban-search-card {
            padding: 15px;
        }

        .kanban-search-actions {
            flex-wrap: wrap;
        }

        .kanban-list-header {
            padding: 14px;
        }

        .kanban-pagination-footer {
            justify-content: center;
        }

        .kanban-pagination-info {
            width: 100%;
            text-align: center;
        }

        .kanban-pagination {
            justify-content: center;
            max-width: 100%;
        }
    }
</style>
@stop
