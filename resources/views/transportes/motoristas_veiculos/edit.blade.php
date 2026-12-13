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
    /* =========================================================
       SIS20 — VÍNCULO MOTORISTA / VEÍCULO
       Cadastro e edição
       Visual moderno, compacto e responsivo.
       Somente apresentação/CSS.
       ========================================================= */

    .content-header {
        padding: 5px 0 11px;
    }

    .content-header > .d-flex,
    .content-header .d-flex {
        width: 100%;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 24px !important;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 9px;
        background: #e8f2ff;
        color: #0d6efd;
        font-size: 18px !important;
    }

    .content-header small,
    .content-header .text-muted {
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content-header .btn {
        min-height: 36px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content-header .btn i,
    .content form .btn i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .content-header .btn:hover,
    .content form .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .content > form > .card {
        margin: 0;
        border: 1px solid #dbe5ee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .07);
        overflow: hidden;
    }

    .content > form > .card > .card-header {
        min-height: 53px;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: linear-gradient(135deg, #eaf4ff 0%, #f7fbff 55%, #fff 100%);
        border-top: 3px solid #0d6efd;
        border-bottom: 1px solid #dfe8f0;
    }

    .content > form > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #173b68;
        font-size: 15px !important;
        font-weight: 700;
        line-height: 1.25;
    }

    .content > form > .card > .card-header .card-title i {
        color: #0d6efd;
        font-size: 13px !important;
    }

    .content > form > .card > .card-body {
        padding: 15px 17px 4px;
        background: #f8fafc;
        font-size: 12.5px;
    }

    .content form .form-group {
        margin-bottom: 10px;
    }

    .content form label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px !important;
        line-height: 1.3;
        font-weight: 700;
    }

    .content form .form-control,
    .content form input.form-control,
    .content form select.form-control,
    .content form textarea.form-control {
        min-height: 38px;
        padding: 7px 10px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, .025);
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .content form textarea.form-control {
        min-height: 92px;
        resize: vertical;
    }

    .content form .form-control:hover {
        border-color: #aebdcb;
    }

    .content form .form-control:focus {
        border-color: #4d9bea;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .09);
        outline: none;
    }

    .content form .form-text,
    .content form small {
        display: block;
        margin-top: 4px;
        color: #64748b;
        font-size: 11px !important;
        line-height: 1.4;
    }

    .content form .invalid-feedback {
        margin-top: 4px;
        font-size: 11px !important;
        line-height: 1.35;
    }

    .content > form > .card > .card-body > .row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .content > form > .card > .card-body > .row > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
    }

    .content form .card-light {
        margin-top: 11px !important;
        border: 1px solid #dfe7ee;
        border-top: 3px solid #7657d9;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .045);
        overflow: hidden;
    }

    .content form .card-light > .card-header {
        min-height: 48px;
        display: flex;
        align-items: center;
        padding: 9px 13px;
        background: linear-gradient(90deg, #f4f1ff 0%, #fff 100%);
        border-bottom: 1px solid #e7e2f7;
    }

    .content form .card-light > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #3f326f;
        font-size: 15px !important;
        font-weight: 700;
    }

    .content form .card-light > .card-header .card-title i {
        color: #7657d9;
        font-size: 13px !important;
    }

    .content form .card-light > .card-body {
        padding: 12px 13px 2px;
        background: #fff;
    }

    .content form #alerta-motoboy {
        margin: 3px 0 8px;
        padding: 9px 11px;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content form #alerta-motoboy strong {
        font-size: 12px !important;
    }

    .content .alert {
        margin-bottom: 10px;
        padding: 9px 11px;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content .alert h5 {
        margin-bottom: 5px;
        font-size: 13px !important;
    }

    .content .alert ul {
        padding-left: 18px;
    }

    .content > form > .card > .card-footer {
        padding: 11px 17px;
        border-top: 1px solid #dfe7ee;
        background: #fff;
    }

    .content form .card-footer .btn {
        min-height: 36px;
        min-width: 110px;
        padding: 7px 14px;
        margin-left: 5px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content form .card-footer .btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    .content form .card-footer .btn-success {
        background: #16a34a;
        border-color: #16a34a;
    }

    .content form .card-footer .btn-secondary,
    .content-header .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    @media (max-width: 767.98px) {

        .content-header {
            padding-bottom: 10px;
        }

        .content-header > .d-flex,
        .content-header .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .content-header h1 {
            font-size: 24px !important;
        }

        .content-header h1 i {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
            font-size: 17px !important;
        }

        .content-header small,
        .content-header .text-muted {
            margin-left: 45px;
            font-size: 12px !important;
        }

        .content-header .btn {
            width: 100%;
            margin-top: 7px;
        }

        .content > form > .card > .card-body {
            padding: 11px 9px 4px;
        }

        .content > form > .card > .card-body > .row {
            margin-left: -4px;
            margin-right: -4px;
        }

        .content > form > .card > .card-body > .row > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }

        .content form .card-light {
            margin-top: 9px !important;
        }

        .content form .card-footer .btn {
            width: 100%;
            margin: 0 0 6px;
        }
    }
</style>
@stop

