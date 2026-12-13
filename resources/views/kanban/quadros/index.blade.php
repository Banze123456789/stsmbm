
@extends('adminlte::page')

@section('title', 'Quadros Kanban | SIS20')

@section('content_header')
    <div class="kanban-page-header">
        <div class="d-flex align-items-center">
            <div class="kanban-header-icon">
                <i class="fas fa-columns"></i>
            </div>

            <div>
                <h1>Quadros Kanban</h1>
                <p>Organize, acompanhe e gerencie as atividades das equipes.</p>
            </div>
        </div>

        <div class="d-flex flex-wrap" style="gap: 8px;">
            @if($podeVerDesativados)
                <a href="{{ route('kanban.quadros.desativados') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-archive mr-1"></i>
                    Quadros desativados
                </a>
            @endif

            <a href="{{ route('kanban.quadros.create') }}" class="btn kanban-btn-primary">
                <i class="fas fa-plus mr-1"></i>
                Novo quadro
            </a>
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

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show kanban-alert">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- RESUMO --}}
    <div class="kanban-summary">
        <div class="kanban-summary-icon">
            <i class="fas fa-layer-group"></i>
        </div>

        <div>
            <span class="kanban-summary-label">Quadros disponíveis</span>
            <strong>{{ $quadros->total() }}</strong>
        </div>

        <div class="kanban-summary-description">
            <i class="fas fa-info-circle mr-1"></i>
            Quadros exibidos conforme suas permissões de acesso.
        </div>
    </div>

    {{-- LISTAGEM DOS QUADROS --}}
    <div class="kanban-section-heading">
        <div>
            <h5>Meus quadros</h5>
            <small>Selecione um quadro para acessar suas atividades.</small>
        </div>
    </div>

    <div class="row kanban-cards">
        @forelse($quadros as $quadro)
            <div class="col-xl-4 col-lg-6 col-md-6 mb-3">
                <div class="kanban-board-card"
                     style="--board-color: {{ $quadro->cor ?: '#2878d0' }};">

                    <div class="kanban-board-top">
                        <div class="kanban-board-icon">
                            <i class="fas fa-columns"></i>
                        </div>

                        <span class="kanban-board-status">
                            <i class="fas fa-circle"></i>
                            Disponível
                        </span>
                    </div>

                    <div class="kanban-board-content">
                        <h4>{{ $quadro->nome }}</h4>

                        <p>
                            @if($quadro->descricao)
                                {{ \Illuminate\Support\Str::limit($quadro->descricao, 115) }}
                            @else
                                <span class="text-muted">
                                    Nenhuma descrição cadastrada.
                                </span>
                            @endif
                        </p>
                    </div>

                    <div class="kanban-board-info">
                        <div class="kanban-info-item">
                            <span class="kanban-info-icon">
                                <i class="fas fa-users"></i>
                            </span>

                            <div>
                                <small>Equipe</small>

                                <strong>
                                    {{ $quadro->equipe->nome ?? 'Institucional' }}
                                </strong>
                            </div>
                        </div>

                        <div class="kanban-info-item">
                            <span class="kanban-info-icon">
                                <i class="fas fa-stream"></i>
                            </span>

                            <div>
                                <small>Colunas</small>
                                <strong>{{ $quadro->colunas->count() }}</strong>
                            </div>
                        </div>
                    </div>

                    <div class="kanban-board-footer">
                        <a href="{{ route('kanban.quadros.show', $quadro) }}"
                           class="btn kanban-btn-open">
                            <i class="fas fa-folder-open mr-1"></i>
                            Abrir quadro
                            <i class="fas fa-arrow-right ml-auto"></i>
                        </a>

                        @if($quadro->pode_excluir)
                            <form action="{{ route('kanban.quadros.destroy', $quadro) }}"
                                  method="POST"
                                  class="mt-2 js-kanban-delete-form"
                                  data-has-columns="{{ $quadro->colunas->isNotEmpty() ? '1' : '0' }}">
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="btn btn-outline-danger btn-sm btn-block">
                                    <i class="fas fa-trash-alt mr-1"></i>
                                    Excluir quadro
                                </button>
                            </form>
                        @endif
                    </div>

                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="kanban-empty-state">
                    <div class="kanban-empty-icon">
                        <i class="fas fa-columns"></i>
                    </div>

                    <h5>Nenhum quadro disponível</h5>

                    <p>
                        Não há quadros ativos vinculados ao seu acesso no momento.
                    </p>
                </div>
            </div>
        @endforelse
    </div>

    {{-- PAGINAÇÃO --}}
    @if($quadros->hasPages())
        <div class="kanban-pagination-footer">
            <div class="kanban-pagination-info">
                Exibindo
                <strong>{{ $quadros->firstItem() }}</strong>
                até
                <strong>{{ $quadros->lastItem() }}</strong>
                de
                <strong>{{ $quadros->total() }}</strong>
                quadros
            </div>

            <div class="kanban-pagination">
                {{ $quadros->links('pagination::bootstrap-4') }}
            </div>
        </div>
    @endif

@stop

@section('css')
<style>
    .kanban-page-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        margin-bottom: 22px;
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
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #e8f1ff;
        color: #2878d0;
        border-radius: 10px;
        font-size: 20px;
        margin-right: 13px;
    }

    .kanban-btn-primary {
        background: #2878d0;
        border: 1px solid #2878d0;
        color: #fff;
        border-radius: 7px;
        padding: 9px 15px;
        font-size: 12px;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(40, 120, 208, .15);
    }

    .kanban-btn-primary:hover {
        background: #1e65b5;
        border-color: #1e65b5;
        color: #fff;
    }

    .kanban-alert {
        border-radius: 8px;
        font-size: 13px;
    }

    .kanban-summary {
        display: flex;
        align-items: center;
        gap: 13px;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        padding: 15px 18px;
        margin-bottom: 23px;
        box-shadow: 0 2px 8px rgba(30, 50, 70, .035);
    }

    .kanban-summary-icon {
        width: 42px;
        height: 42px;
        border-radius: 9px;
        background: #edf4fc;
        color: #2878d0;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    }

    .kanban-summary-label {
        display: block;
        font-size: 11px;
        color: #8793a2;
    }

    .kanban-summary strong {
        display: block;
        color: #334155;
        font-size: 19px;
        line-height: 1.2;
    }

    .kanban-summary-description {
        margin-left: auto;
        color: #8793a2;
        font-size: 11px;
    }

    .kanban-section-heading {
        margin-bottom: 13px;
    }

    .kanban-section-heading h5 {
        color: #334155;
        font-size: 15px;
        font-weight: 700;
        margin: 0 0 4px;
    }

    .kanban-section-heading small {
        color: #8793a2;
        font-size: 11px;
    }

    .kanban-board-card {
        position: relative;
        height: 100%;
        min-height: 255px;
        display: flex;
        flex-direction: column;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-top: 3px solid var(--board-color);
        border-radius: 9px;
        box-shadow: 0 2px 8px rgba(30, 50, 70, .04);
        transition: transform .18s ease, box-shadow .18s ease;
        overflow: hidden;
    }

    .kanban-board-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 7px 18px rgba(30, 50, 70, .09);
    }

    .kanban-board-top {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 15px 16px 5px;
    }

    .kanban-board-icon {
        width: 39px;
        height: 39px;
        border-radius: 9px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: color-mix(in srgb, var(--board-color) 11%, white);
        color: var(--board-color);
        font-size: 17px;
    }

    .kanban-board-status {
        color: #21834b;
        background: #e8f7ee;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 9px;
        font-weight: 700;
    }

    .kanban-board-status i {
        font-size: 6px;
        margin-right: 3px;
    }

    .kanban-board-content {
        padding: 12px 16px 14px;
        flex: 1;
    }

    .kanban-board-content h4 {
        color: #334155;
        font-size: 16px;
        font-weight: 700;
        margin: 0 0 7px;
    }

    .kanban-board-content p {
        color: #7b8796;
        font-size: 11px;
        line-height: 1.6;
        min-height: 35px;
        margin: 0;
    }

    .kanban-board-info {
        display: flex;
        gap: 15px;
        padding: 12px 16px;
        background: #f8fafc;
        border-top: 1px solid #edf0f4;
        border-bottom: 1px solid #edf0f4;
    }

    .kanban-info-item {
        display: flex;
        align-items: center;
        gap: 8px;
        min-width: 0;
        flex: 1;
    }

    .kanban-info-icon {
        width: 29px;
        height: 29px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #fff;
        border: 1px solid #e7edf3;
        color: #6483a4;
        font-size: 11px;
    }

    .kanban-info-item small {
        display: block;
        color: #94a0ae;
        font-size: 9px;
    }

    .kanban-info-item strong {
        display: block;
        color: #475569;
        font-size: 10px;
        overflow-wrap: anywhere;
    }

    .kanban-board-footer {
        padding: 12px 16px;
    }

    .kanban-btn-open {
        display: flex;
        align-items: center;
        width: 100%;
        background: #edf4fc;
        border: 1px solid #dce9f7;
        border-radius: 6px;
        color: #2878d0;
        padding: 8px 11px;
        font-size: 11px;
        font-weight: 700;
    }

    .kanban-btn-open:hover {
        background: #2878d0;
        border-color: #2878d0;
        color: #fff;
    }

    .kanban-empty-state {
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 9px;
        text-align: center;
        padding: 45px 15px;
    }

    .kanban-empty-icon {
        width: 58px;
        height: 58px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 13px;
        background: #edf4fc;
        color: #7b9fc5;
        font-size: 23px;
    }

    .kanban-empty-state h5 {
        color: #475569;
        font-size: 14px;
        font-weight: 700;
    }

    .kanban-empty-state p {
        color: #94a0ae;
        font-size: 11px;
        margin: 0;
    }

    .kanban-pagination-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 12px;
        background: #fff;
        border: 1px solid #e5eaf0;
        border-radius: 8px;
        padding: 12px 16px;
        margin-top: 5px;
    }

    .kanban-pagination-info {
        color: #8793a2;
        font-size: 11px;
    }

    .kanban-pagination-info strong {
        color: #475569;
    }

    .kanban-pagination .pagination {
        margin: 0;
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

    @media (max-width: 767px) {
        .kanban-page-header h1 {
            font-size: 19px;
        }

        .kanban-page-header .kanban-btn-primary {
            margin-left: 58px;
        }

        .kanban-summary-description {
            display: none;
        }

        .kanban-pagination-footer {
            justify-content: center;
        }

        .kanban-pagination-info {
            width: 100%;
            text-align: center;
        }
    }
</style>
@stop


@section('js')
    {{-- SweetAlert2 para confirmação de exclusão ou desativação dos quadros --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-kanban-delete-form').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    if (typeof Swal === 'undefined') {
                        alert('Não foi possível carregar a confirmação. Atualize a página e tente novamente.');
                        return;
                    }

                    var possuiColunas = form.dataset.hasColumns === '1';

                    Swal.fire({
                        title: possuiColunas ? 'Desativar quadro?' : 'Excluir quadro permanentemente?',
                        text: possuiColunas
                            ? 'Este quadro possui colunas. Ele será desativado e seus cartões, comentários, anexos e histórico serão preservados.'
                            : 'Este quadro não possui colunas e será excluído permanentemente. Esta ação não poderá ser desfeita.',
                        icon: possuiColunas ? 'warning' : 'error',
                        showCancelButton: true,
                        confirmButtonText: possuiColunas ? 'Sim, desativar' : 'Sim, excluir',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#b02a37',
                        cancelButtonColor: '#6c757d'
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
@stop
