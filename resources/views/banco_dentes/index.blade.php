@extends('adminlte::page')

@section('title', 'Banco de Dentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-tooth mr-2"></i>
                Banco de Dentes
            </h1>

            <p class="text-muted mb-0">
                Registros de dentes extraídos
            </p>
        </div>

        <div class="mt-2 mt-md-0">
            <a href="{{ route('banco-dentes.create') }}"
               class="btn btn-primary">
                <i class="fas fa-plus mr-1"></i>
                Novo Registro
            </a>
        </div>
    </div>
@stop

@section('content')

    {{-- Mensagem de sucesso --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    {{-- Mensagens de validação --}}
    @if($errors->any())
        <div class="alert alert-danger">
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
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-search mr-1"></i>
                Pesquisar registros
            </h3>

            <div class="card-tools">
                <button type="button"
                        class="btn btn-tool"
                        data-card-widget="collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>
        </div>

        <div class="card-body">

            <form method="GET"
                  action="{{ route('banco-dentes.index') }}">

                <div class="row">

                    {{-- Paciente --}}
                    <div class="col-12 col-md-5">
                        <div class="form-group">
                            <label for="paciente">
                                Paciente
                            </label>

                            <input type="text"
                                   name="paciente"
                                   id="paciente"
                                   class="form-control"
                                   value="{{ request('paciente') }}"
                                   placeholder="Nome ou CPF">
                        </div>
                    </div>

                    {{-- Data inicial --}}
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="data_inicial">
                                Data inicial
                            </label>

                            <input type="date"
                                   name="data_inicial"
                                   id="data_inicial"
                                   class="form-control"
                                   value="{{ request('data_inicial') }}">
                        </div>
                    </div>

                    {{-- Data final --}}
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="data_final">
                                Data final
                            </label>

                            <input type="date"
                                   name="data_final"
                                   id="data_final"
                                   class="form-control"
                                   value="{{ request('data_final') }}">
                        </div>
                    </div>

                    {{-- TCLE --}}
                    <div class="col-12 col-md-3">
                        <div class="form-group">
                            <label for="tcle_pep">
                                TCLE registrado no PEP?
                            </label>

                            <select name="tcle_pep"
                                    id="tcle_pep"
                                    class="form-control">

                                <option value="">
                                    Todos
                                </option>

                                <option value="1"
                                    {{ request('tcle_pep') === '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                                <option value="0"
                                    {{ request('tcle_pep') === '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                            </select>
                        </div>
                    </div>

                </div>

                <div class="d-flex flex-wrap">

                    <button type="submit"
                            class="btn btn-primary mr-2 mb-2">
                        <i class="fas fa-search mr-1"></i>
                        Pesquisar
                    </button>

                    <a href="{{ route('banco-dentes.index') }}"
                       class="btn btn-secondary mb-2">
                        <i class="fas fa-eraser mr-1"></i>
                        Limpar
                    </a>

                </div>

            </form>

        </div>
    </div>


    {{-- Lista --}}
    <div class="card card-outline card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-1"></i>
                Registros do Banco de Dentes
            </h3>

            <div class="card-tools">
                <span class="badge badge-primary">
                    {{ $registros->total() }} registro(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">

            @if($registros->count())

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>
                            <tr>
                                <th width="70">
                                    Nº
                                </th>

                                <th>
                                    Data da extração
                                </th>

                                <th>
                                    Paciente
                                </th>

                                <th>
                                    Nascimento
                                </th>

                                <th>
                                    CPF
                                </th>

                                <th>
                                    Dentes extraídos
                                </th>

                                <th>
                                    TCLE
                                </th>

                                <th>
                                    Observação
                                </th>

                                <th width="130"
                                    class="text-center">
                                    Ações
                                </th>
                            </tr>
                        </thead>

                        <tbody>

                            @foreach($registros as $registro)

                                <tr>

                                    <td>
                                        <strong>
                                            {{ $registro->id }}
                                        </strong>
                                    </td>

                                    <td>
                                        {{ optional($registro->data_extracao)->format('d/m/Y') }}
                                    </td>

                                    <td>
                                        @if($registro->paciente)
                                            <strong>
                                                {{ $registro->paciente->paciente }}
                                            </strong>
                                        @else
                                            <span class="text-danger">
                                                Paciente não encontrado
                                            </span>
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
                                        {{ $registro->dentes_extraidos }}
                                    </td>

                                    <td>
                                        @if($registro->tcle_pep)
                                            <span class="badge badge-success">
                                                Sim
                                            </span>
                                        @else
                                            <span class="badge badge-secondary">
                                                Não
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        @if($registro->observacoes)
                                            {{ \Illuminate\Support\Str::limit($registro->observacoes, 50) }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td class="text-center">

                                        <a href="{{ route('banco-dentes.edit', $registro->id) }}"
                                           class="btn btn-sm btn-warning"
                                           title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>

                                        <form method="POST"
                                              action="{{ route('banco-dentes.destroy', $registro->id) }}"
                                              class="d-inline"
                                              onsubmit="return confirm('Deseja realmente excluir este registro?');">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="btn btn-sm btn-danger"
                                                    title="Excluir">
                                                <i class="fas fa-trash"></i>
                                            </button>

                                        </form>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5 px-3">

                    <i class="fas fa-tooth fa-3x text-muted mb-3"></i>

                    <h5>
                        Nenhum registro encontrado
                    </h5>

                    <p class="text-muted mb-3">
                        Ainda não existem registros do Banco de Dentes
                        para os filtros informados.
                    </p>

                    <a href="{{ route('banco-dentes.create') }}"
                       class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i>
                        Cadastrar primeiro registro
                    </a>

                </div>

            @endif

        </div>

        @if($registros->hasPages())
            <div class="card-footer">
                {{ $registros->links() }}
            </div>
        @endif

    </div>

@stop

@section('css')

<style>
    .table th {
        white-space: nowrap;
    }

    .table td {
        vertical-align: middle;
    }

    @media (max-width: 767.98px) {

        .content-header h1 {
            font-size: 1.35rem;
        }

        .table {
            font-size: 0.875rem;
        }

        .card-body {
            padding: 0.75rem;
        }

    }
</style>

@stop