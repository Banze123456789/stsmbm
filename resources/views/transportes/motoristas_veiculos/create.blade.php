@extends('adminlte::page')

@section('title', 'Novo Vínculo Motorista / Veículo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-link"></i>
            Novo Vínculo Motorista / Veículo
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
                Dados do vínculo
            </h3>
        </div>

        <form action="{{ route('transportes.motoristas_veiculos.store') }}" method="POST">
            @csrf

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
                                        {{ old('motorista_id') == $motorista->id ? 'selected' : '' }}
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
                                        {{ old('veiculo_id') == $veiculo->id ? 'selected' : '' }}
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
                                value="{{ old('data_inicio', date('Y-m-d')) }}"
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
                                value="{{ old('data_fim') }}"
                            >

                            <small class="form-text text-muted">
                                Deixe em branco caso o vínculo não tenha uma data de término definida.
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
                                <option value="1" {{ old('ativo', '1') == '1' ? 'selected' : '' }}>
                                    Ativo
                                </option>

                                <option value="0" {{ old('ativo') === '0' ? 'selected' : '' }}>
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
                            >{{ old('observacao') }}</textarea>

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
                    este vínculo representa a associação entre o motorista e o veículo
                    durante o período informado. O histórico dos vínculos será preservado.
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
                    Salvar Vínculo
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