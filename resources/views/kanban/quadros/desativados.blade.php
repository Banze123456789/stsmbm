@extends('adminlte::page')

@section('title', 'Quadros desativados | Kanban SIS20')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px;">
        <div>
            <h1 class="mb-1" style="font-size: 23px; font-weight: 700; color: #243447;">Quadros desativados</h1>
            <p class="mb-0" style="font-size: 12px; color: #64748b;">Consulte e recupere quadros preservados.</p>
        </div>

        <a href="{{ route('kanban.quadros.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Voltar aos quadros ativos
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ $errors->first() }}
        </div>
    @endif

    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title" style="font-size: 14px; font-weight: 600;">
                <i class="fas fa-archive mr-1"></i> Histórico de quadros desativados
            </h3>
            <div class="card-tools">
                <span class="badge badge-secondary">{{ $quadros->total() }} quadro(s)</span>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0">
                    <thead>
                        <tr>
                            <th>Quadro</th>
                            <th>Equipe</th>
                            <th class="text-center">Colunas</th>
                            <th class="text-center">Cartões</th>
                            <th class="text-center" style="width: 150px;">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($quadros as $quadro)
                            <tr>
                                <td>
                                    <strong>{{ $quadro->nome }}</strong>
                                    @if($quadro->descricao)
                                        <div class="text-muted small">{{ $quadro->descricao }}</div>
                                    @endif
                                </td>
                                <td>{{ $quadro->equipe->nome ?? 'Institucional' }}</td>
                                <td class="text-center">{{ $quadro->colunas_count }}</td>
                                <td class="text-center">{{ $quadro->cartoes_count }}</td>
                                <td class="text-center">
                                    <form action="{{ route('kanban.quadros.reativar', $quadro) }}" method="POST" class="js-kanban-restore-form d-inline">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="btn btn-sm btn-outline-success">
                                            <i class="fas fa-undo mr-1"></i> Reativar
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted py-5">
                                    <i class="fas fa-archive fa-2x mb-2 d-block"></i>
                                    Não há quadros desativados disponíveis para seu acesso.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($quadros->hasPages())
            <div class="card-footer clearfix">
                {{ $quadros->links('pagination::bootstrap-4') }}
            </div>
        @endif
    </div>

    <div class="alert alert-info" style="font-size: 12px;">
        <i class="fas fa-info-circle mr-1"></i>
        A reativação recupera o quadro existente. Colunas, cartões, comentários, anexos e histórico não são recriados nem apagados.
    </div>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            document.querySelectorAll('.js-kanban-restore-form').forEach(function (form) {
                form.addEventListener('submit', function (event) {
                    event.preventDefault();

                    if (typeof Swal === 'undefined') {
                        if (window.confirm('Deseja reativar este quadro?')) {
                            form.submit();
                        }
                        return;
                    }

                    Swal.fire({
                        title: 'Reativar quadro?',
                        text: 'O quadro voltará à listagem de ativos com seus dados e histórico preservados.',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, reativar',
                        cancelButtonText: 'Cancelar',
                        reverseButtons: true,
                        focusCancel: true,
                        confirmButtonColor: '#21834b',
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
