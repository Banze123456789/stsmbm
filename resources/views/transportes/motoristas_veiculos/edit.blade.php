@extends('adminlte::page')

@section('title', 'Editar Vínculo Motorista / Veículo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-edit"></i>
            Editar Vínculo Motorista / Veículo
        </h1>

        <a href="{{ route('transportes.motoristas_veiculos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    @if ($errors->any())
        <div class="alert alert-danger">
            <h5>
                <i class="icon fas fa-ban"></i>
                Verifique os campos abaixo:
            </h5>

            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-link mr-1"></i>
                Alterar dados do vínculo #{{ $vinculo->id }}
            </h3>

            <div class="card-tools">
                @if ($vinculo->ativo)
                    <span class="badge badge-success">
                        <i class="fas fa-check-circle"></i>
                        Ativo
                    </span>
                @else
                    <span class="badge badge-secondary">
                        <i class="fas fa-times-circle"></i>
                        Inativo
                    </span>
                @endif
            </div>
        </div>

        <form
            action="{{ route('transportes.motoristas_veiculos.update', $vinculo) }}"
            method="POST"
        >
            @csrf
            @method('PUT')

            <div class="card-body">

                <div class="row">

                    {{-- Motorista --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="motorista_id">
                                Motorista <span class="text-danger">*</span>
                            </label>

                            <select
                                name="motorista_id"
                                id="motorista_id"
                                class="form-control @error('motorista_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Selecione o motorista</option>

                                @foreach ($motoristas as $motorista)
                                    <option
                                        value="{{ $motorista->id }}"
                                        {{ old('motorista_id', $vinculo->motorista_id) == $motorista->id ? 'selected' : '' }}
                                    >
                                        {{ $motorista->nome }}
                                        @if (!empty($motorista->cnh))
                                            - CNH: {{ $motorista->cnh }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('motorista_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- Veículo --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="veiculo_id">
                                Veículo <span class="text-danger">*</span>
                            </label>

                            <select
                                name="veiculo_id"
                                id="veiculo_id"
                                class="form-control @error('veiculo_id') is-invalid @enderror"
                                required
                            >
                                <option value="">Selecione o veículo</option>

                                @foreach ($veiculos as $veiculo)
                                    <option
                                        value="{{ $veiculo->id }}"
                                        {{ old('veiculo_id', $vinculo->veiculo_id) == $veiculo->id ? 'selected' : '' }}
                                    >
                                        {{ $veiculo->descricao }}
                                        @if (!empty($veiculo->placa))
                                            - Placa: {{ $veiculo->placa }}
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('veiculo_id')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="row">

                    {{-- Data início --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="data_inicio">
                                Data de início <span class="text-danger">*</span>
                            </label>

                            <input
                                type="date"
                                name="data_inicio"
                                id="data_inicio"
                                class="form-control @error('data_inicio') is-invalid @enderror"
                                value="{{ old('data_inicio', $vinculo->data_inicio ? $vinculo->data_inicio->format('Y-m-d') : '') }}"
                                required
                            >

                            @error('data_inicio')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                    {{-- Data fim --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="data_fim">
                                Data de término
                            </label>

                            <input
                                type="date"
                                name="data_fim"
                                id="data_fim"
                                class="form-control @error('data_fim') is-invalid @enderror"
                                value="{{ old('data_fim', $vinculo->data_fim ? $vinculo->data_fim->format('Y-m-d') : '') }}"
                            >

                            <small class="form-text text-muted">
                                Deixe em branco caso o vínculo continue sem data de término definida.
                            </small>

                            @error('data_fim')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                </div>

                <div class="row">

                    {{-- Status --}}
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="ativo">
                                Status
                            </label>

                            <select
                                name="ativo"
                                id="ativo"
                                class="form-control @error('ativo') is-invalid @enderror"
                            >
                                <option
                                    value="1"
                                    {{ old('ativo', $vinculo->ativo ? '1' : '0') == '1' ? 'selected' : '' }}
                                >
                                    Ativo
                                </option>

                                <option
                                    value="0"
                                    {{ old('ativo', $vinculo->ativo ? '1' : '0') == '0' ? 'selected' : '' }}
                                >
                                    Inativo
                                </option>
                            </select>

                            @error('ativo')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>

                </div>

                {{-- Observação --}}
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label for="observacao">
                                Observação
                            </label>

                            <textarea
                                name="observacao"
                                id="observacao"
                                rows="4"
                                class="form-control @error('observacao') is-invalid @enderror"
                                placeholder="Digite uma observação, se necessário..."
                            >{{ old('observacao', $vinculo->observacao) }}</textarea>

                            @error('observacao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="alert alert-info mb-0">
                    <i class="fas fa-info-circle mr-1"></i>

                    <strong>Atenção:</strong>
                    alterações neste vínculo não modificam os registros históricos
                    das viagens já realizadas.
                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.motoristas_veiculos.index') }}"
                    class="btn btn-secondary"
                >
                    <i class="fas fa-times"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary float-right">
                    <i class="fas fa-save"></i>
                    Atualizar Vínculo
                </button>

            </div>

        </form>

    </div>

@stop

@section('css')
    <style>
        .form-group label {
            font-weight: 600;
        }

        .card-footer .btn {
            min-width: 110px;
        }

        @media (max-width: 767.98px) {
            .content-header .d-flex {
                flex-direction: column;
                align-items: flex-start !important;
            }

            .content-header .btn {
                margin-top: 10px;
            }

            .card-footer .btn {
                width: 100%;
                margin-bottom: 8px;
            }

            .card-footer .float-right {
                float: none !important;
            }
        }
    </style>
@stop