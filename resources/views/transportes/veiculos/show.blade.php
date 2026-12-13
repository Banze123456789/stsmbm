@extends('adminlte::page')

@section('title', 'Visualizar Veículo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-eye text-info"></i>

            Veículo

        </h1>

        <small class="text-muted">

            Visualização do cadastro.

        </small>

    </div>

</div>

@stop



@section('css')
<style>
    /* =========================================================
       SIS20 — PADRÃO VISUAL
       Visualização de Veículo
       Somente apresentação; dados, condições e rotas preservados.
       ========================================================= */

    .content-header {
        padding: 7px 0 12px;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.15;
    }

    .content-header h1 i {
        width: 40px;
        height: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 10px;
        background: #dff7fb;
        color: #0891b2 !important;
        font-size: 13px;
    }

    .content-header small {
        display: block;
        margin: 5px 0 0 49px;
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.35;
    }

    .veiculo-show {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .veiculo-hero {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 16px;
        border: 1px solid #dbe5ee;
        border-top: 3px solid #17a2b8;
        border-radius: 10px;
        background: linear-gradient(110deg, #eaf9fc 0%, #f8fcff 52%, #fff 100%);
        box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
    }

    .veiculo-hero-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #17a2b8;
        color: #fff;
        font-size: 13px;
        box-shadow: 0 3px 8px rgba(23, 162, 184, .22);
    }

    .veiculo-hero-info {
        min-width: 0;
        flex: 1;
    }

    .veiculo-label {
        display: block;
        margin-bottom: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .7px;
    }

    .veiculo-hero h2 {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .veiculo-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 5px 14px;
        margin-top: 5px;
        color: #475569;
        font-size: 12px;
        line-height: 1.35;
    }

    .veiculo-hero-meta i {
        margin-right: 3px;
        color: #0891b2;
        font-size: 12px;
    }

    .veiculo-status {
        min-width: 88px;
        padding-left: 12px;
        border-left: 1px solid #d5e4ea;
        text-align: center;
    }

    .veiculo-status small {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .6px;
    }

    .status-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 9px;
        border-radius: 5px;
        color: #fff;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
    }

    .status-badge i {
        font-size: 12px;
    }

    .status-ativo { background: #16a34a; }
    .status-inativo { background: #dc3545; }

    .veiculo-info-grid {
        display: grid;
        grid-template-columns: 1.35fr 1.15fr .9fr .85fr;
        gap: 9px;
    }

    .veiculo-info-card {
        min-height: 74px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px;
        border: 1px solid #e0e7ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .045);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .veiculo-info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(15, 23, 42, .08);
    }

    .info-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        font-size: 13px;
    }

    .info-blue {
        background: #e8f2ff;
        color: #0d6efd;
    }

    .info-purple {
        background: #f0ecff;
        color: #7657d9;
    }

    .info-orange {
        background: #fff4d6;
        color: #d97706;
    }

    .info-label {
        display: block;
        margin-bottom: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: .35px;
    }

    .veiculo-info-card strong {
        display: block;
        color: #1e293b;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.3;
        word-break: break-word;
    }

    .veiculo-info-card strong small {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
    }

    .destaque-placa {
        border-top: 3px solid #0d6efd;
    }

    .destaque-placa .placa {
        color: #0056b3;
        font-size: 13px;
        letter-spacing: .8px;
    }

    .destaque-capacidade {
        border-top: 3px solid #f0ad00;
    }

    .veiculo-observacao {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 11px 13px;
        border: 1px solid #e4e9ef;
        border-left: 3px solid #f0ad00;
        border-radius: 8px;
        background: #fffdf7;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
    }

    .observacao-icon {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #fff1c7;
        color: #b77900;
        font-size: 13px;
    }

    .veiculo-observacao p {
        margin: 0;
        color: #475569;
        font-size: 12px;
        line-height: 1.45;
    }

    .veiculo-actions {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
        padding: 9px 0 0;
    }

    .veiculo-actions .btn {
        min-height: 35px;
        padding: 7px 13px;
        margin: 0;
        border: 0;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .veiculo-actions .btn i {
        font-size: 13px;
        margin-right: 4px;
    }

    .veiculo-actions .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .13);
    }

    .veiculo-actions .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    .veiculo-actions .btn-secondary {
        background: #64748b;
    }

    @media (max-width: 991.98px) {
        .veiculo-info-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 24px;
        }

        .content-header h1 i {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
            font-size: 13px;
        }

        .content-header small {
            margin-left: 45px;
            font-size: 12px;
        }

        .veiculo-hero {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 11px;
        }

        .veiculo-hero-icon {
            width: 42px;
            height: 42px;
            flex-basis: 42px;
            font-size: 13px;
        }

        .veiculo-status {
            width: 100%;
            padding: 8px 0 0;
            border-left: 0;
            border-top: 1px solid #d5e4ea;
            text-align: left;
        }

        .veiculo-info-grid {
            grid-template-columns: 1fr;
        }

        .veiculo-actions {
            flex-direction: column;
        }

        .veiculo-actions .btn {
            width: 100%;
        }
    }
</style>
@stop

@section('content')

<div class="veiculo-show">

    {{-- IDENTIFICAÇÃO --}}
    <div class="veiculo-hero">
        <div class="veiculo-hero-icon">
            <i class="fas fa-car-side"></i>
        </div>

        <div class="veiculo-hero-info">
            <span class="veiculo-label">VEÍCULO CADASTRADO</span>
            <h2>{{ $veiculo->descricao }}</h2>
            <div class="veiculo-hero-meta">
                <span>
                    <i class="fas fa-car"></i>
                    {{ $veiculo->modelo }}
                </span>
                <span>
                    <i class="fas fa-id-card"></i>
                    {{ $veiculo->placa }}
                </span>
                <span>
                    <i class="fas fa-users"></i>
                    {{ $veiculo->capacidade }} lugares
                </span>
            </div>
        </div>

        <div class="veiculo-status">
            <small>STATUS</small>
            @if($veiculo->ativo)
                <span class="status-badge status-ativo">
                    <i class="fas fa-check-circle"></i> Ativo
                </span>
            @else
                <span class="status-badge status-inativo">
                    <i class="fas fa-times-circle"></i> Inativo
                </span>
            @endif
        </div>
    </div>

    {{-- DADOS PRINCIPAIS --}}
    <div class="veiculo-info-grid">

        <div class="veiculo-info-card">
            <div class="info-icon info-blue">
                <i class="fas fa-car"></i>
            </div>
            <div>
                <span class="info-label">Descrição</span>
                <strong>{{ $veiculo->descricao }}</strong>
            </div>
        </div>

        <div class="veiculo-info-card">
            <div class="info-icon info-purple">
                <i class="fas fa-cogs"></i>
            </div>
            <div>
                <span class="info-label">Modelo</span>
                <strong>{{ $veiculo->modelo }}</strong>
            </div>
        </div>

        <div class="veiculo-info-card destaque-placa">
            <div class="info-icon info-blue">
                <i class="fas fa-id-card"></i>
            </div>
            <div>
                <span class="info-label">Placa</span>
                <strong class="placa">{{ $veiculo->placa }}</strong>
            </div>
        </div>

        <div class="veiculo-info-card destaque-capacidade">
            <div class="info-icon info-orange">
                <i class="fas fa-users"></i>
            </div>
            <div>
                <span class="info-label">Capacidade</span>
                <strong>{{ $veiculo->capacidade }} <small>lugares</small></strong>
            </div>
        </div>

    </div>

    {{-- OBSERVAÇÃO --}}
    @if($veiculo->observacao)
        <div class="veiculo-observacao">
            <div class="observacao-icon">
                <i class="fas fa-comment-alt"></i>
            </div>
            <div>
                <span class="info-label">Observação</span>
                <p>{{ $veiculo->observacao }}</p>
            </div>
        </div>
    @endif

    {{-- AÇÕES --}}
    <div class="veiculo-actions">
        <a href="{{ route('transportes.veiculos.edit',$veiculo->id) }}"
           class="btn btn-warning">
            <i class="fas fa-edit"></i>
            Editar
        </a>

        <a href="{{ route('transportes.veiculos.index') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

</div>
@stop
