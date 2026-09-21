@extends('adminlte::page')

@section('title', 'Detalhes do Vínculo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-link"></i>
            Detalhes do Vínculo
        </h1>

        <a href="{{ route('transportes.motoristas_veiculos.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    <div class="card card-primary card-outline">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-info-circle mr-1"></i>
                Informações do vínculo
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

        <div class="card-body">

            <div class="row">

                {{-- ID --}}
                <div class="col-md-2">
                    <div class="info-box bg-light">
                        <div class="info-box-content">
                            <span class="info-box-text">ID</span>
                            <span class="info-box-number">
                                {{ $vinculo->id }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Motorista --}}
                <div class="col-md-5">
                    <div class="info-box bg-light">
                        <span class="info-box-icon">
                            <i class="fas fa-user"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Motorista</span>
                            <span class="info-box-number">
                                {{ $vinculo->motorista->nome ?? '-' }}
                            </span>

                            @if (!empty($vinculo->motorista?->cnh))
                                <span class="text-muted">
                                    CNH: {{ $vinculo->motorista->cnh }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Veículo --}}
                <div class="col-md-5">
                    <div class="info-box bg-light">
                        <span class="info-box-icon">
                            <i class="fas fa-car"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Veículo</span>
                            <span class="info-box-number">
                                {{ $vinculo->veiculo->descricao ?? '-' }}
                            </span>

                            @if (!empty($vinculo->veiculo?->placa))
                                <span class="text-muted">
                                    Placa: {{ $vinculo->veiculo->placa }}
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

            </div>

            <div class="row">

                {{-- Data início --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar-alt mr-1"></i>
                            Data de início
                        </label>

                        <div class="form-control bg-light">
                            {{ $vinculo->data_inicio
                                ? $vinculo->data_inicio->format('d/m/Y')
                                : '-' }}
                        </div>
                    </div>
                </div>

                {{-- Data fim --}}
                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-calendar-times mr-1"></i>
                            Data de término
                        </label>

                        <div class="form-control bg-light">
                            {{ $vinculo->data_fim
                                ? $vinculo->data_fim->format('d/m/Y')
                                : 'Sem data de término' }}
                        </div>
                    </div>
                </div>

            </div>

            {{-- Observação --}}
            <div class="row">
                <div class="col-md-12">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-comment-alt mr-1"></i>
                            Observação
                        </label>

                        <div class="form-control bg-light observacao-box">
                            {{ $vinculo->observacao ?: 'Nenhuma observação cadastrada.' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Informações de cadastro --}}
            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-plus-circle mr-1"></i>
                            Cadastrado em
                        </label>

                        <div class="form-control bg-light">
                            {{ $vinculo->created_at
                                ? $vinculo->created_at->format('d/m/Y H:i')
                                : '-' }}
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="form-group">
                        <label>
                            <i class="fas fa-edit mr-1"></i>
                            Última atualização
                        </label>

                        <div class="form-control bg-light">
                            {{ $vinculo->updated_at
                                ? $vinculo->updated_at->format('d/m/Y H:i')
                                : '-' }}
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer">

            <a
                href="{{ route('transportes.motoristas_veiculos.index') }}"
                class="btn btn-secondary"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>

            <a
                href="{{ route('transportes.motoristas_veiculos.edit', $vinculo) }}"
                class="btn btn-primary float-right"
            >
                <i class="fas fa-edit"></i>
                Editar
            </a>

        </div>

    </div>

@stop

@section('css')
    <style>
        .info-box {
            min-height: 90px;
        }

        .info-box-number {
            font-size: 17px;
        }

        .form-group label {
            font-weight: 600;
        }

        .observacao-box {
            min-height: 100px;
            height: auto;
            white-space: pre-wrap;
            overflow-wrap: break-word;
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