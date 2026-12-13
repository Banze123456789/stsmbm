@extends('adminlte::page')

@section('title', 'Banco de Dentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1" style="font-size: 24px; font-weight: 700; color: #1e293b;">
                <i class="fas fa-tooth mr-2"></i>
                Banco de Dentes
            </h1>
            <p class="mb-0" style="font-size: 12px; color: #64748b;">
                Registros de dentes extraídos
            </p>
        </div>

        <div class="mt-2 mt-md-0 d-flex flex-wrap" style="gap: 8px;">
            <a href="{{ route('banco-dentes.exportar.excel', request()->query()) }}"
               class="btn btn-success"
               title="Exportar registros para Excel"
               style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center;">
                <i class="fas fa-file-excel mr-1"></i>
                Exportar Excel
            </a>

            <a href="{{ route('banco-dentes.create') }}"
               class="btn btn-primary"
               style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center; background-color: #0d6efd; border-color: #0d6efd;">
                <i class="fas fa-plus mr-1"></i>
                Novo Registro
            </a>
        </div>
    </div>
@stop

@section('content')
    {{-- Mensagem de sucesso --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" style="font-size: 12.5px; border-radius: 8px;">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Mensagens de validação --}}
    @if($errors->any())
        <div class="alert alert-danger" style="font-size: 12.5px; border-radius: 8px;">
            <i class="fas fa-exclamation-triangle mr-1"></i>
            <strong>Verifique os dados informados.</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Filtros --}}
    <div class="card banco-dentes-filtros" style="border: 1px solid #dbe4ee; border-radius: 9px; box-shadow: 0 1px 3px rgba(0,0,0,.05); margin-bottom: 20px;">
        <div class="card-header bg-white" style="border-bottom: 1px solid #dbe4ee; padding: 12px 16px;">
            <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 0;">
                <i class="fas fa-search mr-1 text-primary"></i>
                Pesquisar registros
            </h3>
            <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>

        <div class="card-body" style="background-color: #f8fafc; padding: 16px;">
            <form method="GET" action="{{ route('banco-dentes.index') }}">
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px; margin-bottom: 18px; width: 100%;">
                    
                    <div>
                        <label for="paciente" style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Paciente
                        </label>
                        <input type="text" name="paciente" id="paciente" class="form-control"
                               value="{{ request('paciente') }}"
                               placeholder="Nome ou CPF"
                               style="height: 38px; font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">
                    </div>

                    <div>
                        <label for="codigo_rastreabilidade" style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Código de rastreabilidade
                        </label>
                        <input type="text" name="codigo_rastreabilidade" id="codigo_rastreabilidade" class="form-control"
                               value="{{ request('codigo_rastreabilidade') }}"
                               placeholder="Código"
                               style="height: 38px; font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">
                    </div>

                    <div>
                        <label for="data_inicial" style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Data inicial
                        </label>
                        <input type="date" name="data_inicial" id="data_inicial" class="form-control"
                               value="{{ request('data_inicial') }}"
                               style="height: 38px; font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">
                    </div>

                    <div>
                        <label for="data_final" style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            Data final
                        </label>
                        <input type="date" name="data_final" id="data_final" class="form-control"
                               value="{{ request('data_final') }}"
                               style="height: 38px; font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">
                    </div>

                    <div>
                        <label for="tcle_pep" style="display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 6px;">
                            TCLE registrado no PEP?
                        </label>
                        <select name="tcle_pep" id="tcle_pep" class="form-control"
                                style="height: 38px; font-size: 12px; border-radius: 6px; border-color: #dbe4ee;">
                            <option value="">Todos</option>
                            <option value="1" {{ request('tcle_pep') === '1' ? 'selected' : '' }}>Sim</option>
                            <option value="0" {{ request('tcle_pep') === '0' ? 'selected' : '' }}>Não</option>
                        </select>
                    </div>
                </div>

                <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
                    <button type="submit" class="btn btn-primary"
                            style="font-size: 12px; min-width: 120px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center; background-color: #0d6efd; border-color: #0d6efd;">
                        <i class="fas fa-search mr-1"></i>
                        Pesquisar
                    </button>
                    <a href="{{ route('banco-dentes.index') }}" class="btn btn-secondary"
                       style="font-size: 12px; min-width: 100px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center; justify-content: center;">
                        <i class="fas fa-eraser mr-1"></i>
                        Limpar
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- Lista --}}
    <div class="card" style="border: 1px solid #dbe4ee; border-radius: 9px; box-shadow: 0 1px 3px rgba(0,0,0,.05);">
        <div class="card-header bg-white d-flex align-items-center justify-content-between" style="border-bottom: 1px solid #dbe4ee; padding: 12px 16px;">
            <h3 class="card-title" style="font-size: 15px; font-weight: 700; color: #1e293b; margin-bottom: 0;">
                <i class="fas fa-list mr-1 text-primary"></i>
                Registros do Banco de Dentes
            </h3>
            <div class="card-tools m-0">
                <span class="badge badge-primary" style="font-size: 11px; padding: 4px 8px; background-color: #0d6efd;">
                    {{ $registros->total() }} registro(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            @if($registros->count())
                <div class="table-responsive">
                    <table class="table table-hover table-striped mb-0 custom-table">
                        <thead>
                            <tr>
                                <th style="width: 70px;">Nº</th>
                                <th>Código</th>
                                <th>Data</th>
                                <th>Paciente</th>
                                <th>Nascimento</th>
                                <th>CPF</th>
                                <th>Dentes</th>
                                <th>TCLE</th>
                                <th>Observação</th>
                                <th style="width: 100px; text-align: center;">Ações</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($registros as $registro)
                                <tr>
                                    <td>
                                        <strong>{{ $registro->id }}</strong>
                                    </td>
                                    <td>
                                        @if($registro->codigo_rastreabilidade)
                                            <span class="badge badge-info" style="font-size: 11px;">
                                                {{ $registro->codigo_rastreabilidade }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ optional($registro->data_extracao)->format('d/m/Y') ?? '-' }}
                                    </td>
                                    <td>
                                        @if($registro->paciente)
                                            <strong>{{ $registro->paciente->paciente }}</strong>
                                        @else
                                            <span class="text-danger">Paciente não encontrado</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registro->paciente && $registro->paciente->datanascimento)
                                            {{ \Carbon\Carbon::parse($registro->paciente->datanascimento)->format('d/m/Y') }}
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        {{ $registro->paciente->cpf ?? '-' }}
                                    </td>
                                    <td>
                                        <small>{{ \Illuminate\Support\Str::limit($registro->dentes_extraidos, 30) }}</small>
                                    </td>
                                    <td>
                                        @if($registro->tcle_pep)
                                            <span class="badge" style="font-size: 11px; background-color: #16a34a; color: #fff;">Sim</span>
                                        @else
                                            <span class="badge" style="font-size: 11px; background-color: #64748b; color: #fff;">Não</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($registro->observacoes)
                                            <small>{{ \Illuminate\Support\Str::limit($registro->observacoes, 30) }}</small>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td style="text-align: center;">
                                        <div style="display: flex; gap: 4px; justify-content: center;">
                                            <a href="{{ route('banco-dentes.edit', $registro->id) }}"
                                               class="btn btn-sm btn-warning"
                                               title="Editar"
                                               style="font-size: 11px; width: 32px; height: 32px; padding: 0; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-edit"></i>
                                            </a>

                                            <form method="POST"
                                                  action="{{ route('banco-dentes.destroy', $registro->id) }}"
                                                  class="d-inline js-confirmar-exclusao">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="btn btn-sm btn-danger"
                                                        title="Excluir"
                                                        style="font-size: 11px; width: 32px; height: 32px; padding: 0; border-radius: 4px; display: inline-flex; align-items: center; justify-content: center;">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5 px-3">
                    <i class="fas fa-tooth fa-3x text-muted mb-3"></i>
                    <h5 style="font-size: 15px; font-weight: 700; color: #1e293b;">
                        Nenhum registro encontrado
                    </h5>
                    <p class="text-muted mb-3" style="font-size: 12.5px;">
                        Ainda não existem registros do Banco de Dentes para os filtros informados.
                    </p>
                    <a href="{{ route('banco-dentes.create') }}"
                       class="btn btn-primary"
                       style="font-size: 12px; height: 36px; border-radius: 6px; display: inline-flex; align-items: center; background-color: #0d6efd; border-color: #0d6efd;">
                        <i class="fas fa-plus mr-1"></i>
                        Cadastrar primeiro registro
                    </a>
                </div>
            @endif
        </div>

        @if($registros->hasPages())
            <div class="card-footer bg-white" style="border-top: 1px solid #dbe4ee; padding: 12px 16px;">
                {{ $registros->links() }}
            </div>
        @endif
    </div>

@stop

@section('css')
<style>
    .custom-table th {
        font-size: 11.5px;
        font-weight: 700;
        color: #334155;
        background-color: #f8fafc;
        border-bottom: 1px solid #dbe4ee !important;
        white-space: nowrap;
        vertical-align: middle;
        padding: 10px;
    }

    .custom-table td {
        font-size: 12px;
        color: #334155;
        vertical-align: middle;
        border-top: 1px solid #f1f5f9;
        padding: 12px 10px;
    }

    .table-responsive {
        overflow-x: auto;
    }

    @media (max-width: 1200px) {
        .custom-table th,
        .custom-table td {
            font-size: 11px;
            padding: 8px 6px;
        }
    }

    @media (max-width: 768px) {
        .card-body {
            padding: 0.75rem;
        }

        .custom-table th,
        .custom-table td {
            font-size: 10px;
            padding: 6px 4px;
        }

        .btn-sm {
            font-size: 10px !important;
        }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).on('submit', 'form.js-confirmar-exclusao', function (event) {
        event.preventDefault();

        const formulario = this;

        if (typeof Swal === 'undefined') {
            console.error('SweetAlert2 não está carregado. Verifique a inclusão da biblioteca.');
            return false;
        }

        Swal.fire({
            title: 'Excluir registro?',
            text: 'Deseja realmente excluir este registro?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc3545',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sim, excluir',
            cancelButtonText: 'Cancelar',
            reverseButtons: true,
            focusCancel: true
        }).then(function (resultado) {
            if (resultado.isConfirmed) {
                formulario.submit();
            }
        });

        return false;
    });
</script>
@stop
