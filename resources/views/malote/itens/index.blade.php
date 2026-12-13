
@extends('adminlte::page')

@section('title', 'Cadastro de Categorias e Itens')

@section('css')
<style>
    .malote-itens-page {
        font-size: 12.5px;
        color: #343a40;
    }

    .malote-itens-page .card {
        margin-bottom: 12px;
        box-shadow: 0 1px 3px rgba(0,0,0,.06);
    }

    .malote-itens-page .card-header {
        padding: 10px 12px;
    }

    .malote-itens-page .card-body {
        padding: 12px;
    }

    .malote-itens-page .table { 
        font-size: 12.5px;
        margin-bottom: 0;
    }

    .malote-itens-page .table th {
        font-size: 12px;
        font-weight: 600;
        vertical-align: middle;
        white-space: nowrap;
    }

    .malote-itens-page .table td {
        vertical-align: middle;
    }

    .malote-itens-page .table thead th {
        background: #f4f6f9;
        border-bottom-width: 1px;
    }

    /* Paginação Bootstrap 4 */
    .malote-itens-page .pagination-area {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 10px;
        padding: 12px;
        border-top: 1px solid #dee2e6;
    }

    .malote-itens-page .pagination {
        display: flex;
        flex-wrap: wrap;
        margin: 0;
    }

    .malote-itens-page .pagination .page-item {
        margin: 0;
    }

    .malote-itens-page .pagination .page-link {
        display: block;
        width: auto;
        height: auto;
        min-width: 32px;
        min-height: 32px;
        padding: 6px 10px;
        font-size: 12px;
        line-height: 1.4;
        color: #007bff;
        border: 1px solid #dee2e6;
        background: #fff;
        text-align: center;
    }

    .malote-itens-page .pagination .page-item.active .page-link {
        color: #fff;
        background-color: #007bff;
        border-color: #007bff;
    }

    .malote-itens-page .pagination .page-item.disabled .page-link {
        color: #6c757d;
        background-color: #fff;
    }

    .malote-itens-page .pagination-info {
        color: #64748b;
        font-size: 11px;
    }

    @media (max-width: 767.98px) {
        .malote-itens-page .pagination-area {
            flex-direction: column;
            align-items: center;
        }

        .malote-itens-page .table th {
            white-space: normal;
        }
    }
</style>
@stop

@section('content_header')
    <h1 class="text-dark">
        <i class="fas fa-tags text-primary mr-2"></i>Cadastro de Categorias e Itens
    </h1>
@stop

@section('content')
<div class="malote-itens-page">

    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <strong>Itens cadastrados</strong>
                <div class="text-muted small">
                    Gerencie descrições, categorias, tipos e observações.
                </div>
            </div>

            <div class="mt-2 mt-md-0">
                <a href="{{ route('malotes-envio.cta.itens.categorias') }}"
                   class="btn btn-outline-secondary btn-sm">
                    <i class="fas fa-folder mr-1"></i> Categorias
                </a>

                <a href="{{ route('malotes-envio.cta.itens.create') }}"
                   class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Novo item
                </a>
            </div>
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $erro)
                            <li>{{ $erro }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Categoria</th>
                            <th>Descrição</th>
                            <th>Tipo</th>
                            <th>Observação</th>
                            <th class="text-center">Situação</th>
                            <th class="text-center" style="width:130px">Ações</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($itens as $item)
                            <tr>
                                <td>{{ $item->categoria->nome ?? '—' }}</td>
                                <td>{{ $item->descricao }}</td>
                                <td>{{ $item->tipo }}</td>
                                <td>{{ $item->observacao ?: '—' }}</td>

                                <td class="text-center">
                                    <span class="badge badge-{{ $item->ativo ? 'success' : 'secondary' }}">
                                        {{ $item->ativo ? 'Ativo' : 'Inativo' }}
                                    </span>
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('malotes-envio.cta.itens.edit', $item->id) }}"
                                       class="btn btn-warning btn-xs"
                                       title="Editar">
                                        <i class="fas fa-edit"></i>
                                    </a>

                                    <form method="POST"
                                          action="{{ route('malotes-envio.cta.itens.toggle', $item->id) }}"
                                          class="d-inline">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="btn btn-{{ $item->ativo ? 'secondary' : 'success' }} btn-xs"
                                                title="{{ $item->ativo ? 'Inativar' : 'Ativar' }}">
                                            <i class="fas fa-{{ $item->ativo ? 'ban' : 'check' }}"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
                                    Nenhum item cadastrado.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($itens->hasPages())
            <div class="pagination-area">
                <div class="pagination-info">
                    Exibindo {{ $itens->firstItem() ?? 0 }}
                    até {{ $itens->lastItem() ?? 0 }}
                    de {{ $itens->total() }} registros
                </div>

                <div>
                    {{ $itens->withQueryString()->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
</div>
@stop
