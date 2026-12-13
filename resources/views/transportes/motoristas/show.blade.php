@extends('adminlte::page')

@section('title', 'Visualizar Motorista')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center page-header-sis20">

    <div>
        <h1 class="mb-0">
            <span class="page-title-icon">
                <i class="fas fa-id-card"></i>
            </span>
            Visualizar Cadastro
        </h1>

        <small class="text-muted">
            Detalhes do motorista ou motoboy cadastrado.
        </small>
    </div>

    <div class="mt-3 mt-md-0">
        <a
            href="{{ route('transportes.motoristas.index') }}"
            class="btn btn-secondary btn-sis20"
        >
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

</div>

@stop


@section('content')

<div class="motorista-show-sis20">

    {{-- IDENTIFICAÇÃO --}}
    <div class="motorista-hero">

        <div class="motorista-hero-icon">
            @if(($motorista->tipo ?? 'MOTORISTA') === 'MOTOBOY')
                <i class="fas fa-motorcycle"></i>
            @else
                <i class="fas fa-car"></i>
            @endif
        </div>

        <div class="motorista-hero-info">

            <span class="motorista-hero-label">CADASTRO DE TRANSPORTE</span>

            <h2>{{ $motorista->nome }}</h2>

            <div class="motorista-hero-meta">

                <span>
                    <i class="fas fa-id-card"></i>
                    {{ $motorista->cnh ?? '-' }}
                </span>

                <span>
                    <i class="fas fa-phone"></i>
                    {{ $motorista->telefone ?? '-' }}
                </span>

            </div>

        </div>

        <div class="motorista-status-box">

            <span class="status-label">STATUS</span>

            @if($motorista->ativo)
                <span class="status-badge status-ativo">
                    <i class="fas fa-check-circle"></i>
                    Ativo
                </span>
            @else
                <span class="status-badge status-inativo">
                    <i class="fas fa-times-circle"></i>
                    Inativo
                </span>
            @endif

        </div>

    </div>


    {{-- DADOS PRINCIPAIS --}}
    <div class="motorista-info-grid">

        <div class="info-card info-card-blue">
            <div class="info-icon">
                <i class="fas fa-user"></i>
            </div>

            <div class="info-content">
                <span class="info-label">Nome</span>
                <strong>{{ $motorista->nome }}</strong>
            </div>
        </div>


        <div class="info-card info-card-info">
            <div class="info-icon">
                @if(($motorista->tipo ?? 'MOTORISTA') === 'MOTOBOY')
                    <i class="fas fa-motorcycle"></i>
                @else
                    <i class="fas fa-car"></i>
                @endif
            </div>

            <div class="info-content">
                <span class="info-label">Tipo de cadastro</span>

                @if(($motorista->tipo ?? 'MOTORISTA') === 'MOTOBOY')
                    <strong>
                        <span class="type-badge type-motoboy">
                            <i class="fas fa-motorcycle"></i>
                            Motoboy
                        </span>
                    </strong>
                @else
                    <strong>
                        <span class="type-badge type-motorista">
                            <i class="fas fa-car"></i>
                            Motorista
                        </span>
                    </strong>
                @endif
            </div>
        </div>


        <div class="info-card info-card-green">
            <div class="info-icon">
                <i class="fas fa-phone"></i>
            </div>

            <div class="info-content">
                <span class="info-label">Telefone</span>
                <strong>{{ $motorista->telefone ?? '-' }}</strong>
            </div>
        </div>


        <div class="info-card info-card-purple">
            <div class="info-icon">
                <i class="fas fa-calendar-check"></i>
            </div>

            <div class="info-content">
                <span class="info-label">Cadastrado em</span>
                <strong>
                    {{ $motorista->created_at
                        ? $motorista->created_at->format('d/m/Y H:i')
                        : '-'
                    }}
                </strong>
            </div>
        </div>

    </div>


    {{-- HABILITAÇÃO --}}
    <div class="section-card section-card-cnh">

        <div class="section-card-header">

            <div class="section-title-wrap">
                <span class="section-icon">
                    <i class="fas fa-id-card"></i>
                </span>

                <div>
                    <h3>Habilitação</h3>
                    <small>Dados da carteira de habilitação cadastrada.</small>
                </div>
            </div>

        </div>


        <div class="section-card-body">

            <div class="cnh-grid">

                <div class="detail-item">
                    <span class="detail-label">CNH</span>
                    <strong class="detail-value detail-highlight">
                        {{ $motorista->cnh ?? '-' }}
                    </strong>
                </div>


                <div class="detail-item">
                    <span class="detail-label">Validade da CNH</span>

                    <strong class="detail-value">
                        @if($motorista->validade_cnh)
                            {{ \Carbon\Carbon::parse($motorista->validade_cnh)->format('d/m/Y') }}
                        @else
                            -
                        @endif
                    </strong>
                </div>

            </div>

        </div>

    </div>


    {{-- RESUMO DO STATUS --}}
    <div class="status-summary">

        <div class="status-summary-icon">
            @if($motorista->ativo)
                <i class="fas fa-check"></i>
            @else
                <i class="fas fa-ban"></i>
            @endif
        </div>

        <div class="status-summary-content">

            <span class="detail-label">Status do cadastro</span>

            <strong>
                @if($motorista->ativo)
                    Cadastro ativo
                @else
                    Cadastro inativo
                @endif
            </strong>

        </div>

    </div>


    {{-- AÇÕES --}}
    <div class="motorista-actions">

        <a
            href="{{ route('transportes.motoristas.index') }}"
            class="btn btn-secondary btn-sis20"
        >
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>

        <a
            href="{{ route('transportes.motoristas.edit', $motorista->id) }}"
            class="btn btn-warning btn-sis20"
        >
            <i class="fas fa-edit"></i>
            Editar
        </a>

    </div>

</div>

@stop


@section('css')

<style>
    /* =========================================================
       SIS20 — VISUALIZAÇÃO DE MOTORISTA
       Padrão moderno, compacto e consistente com Transporte.
       Somente apresentação; rotas e dados originais preservados.
       ========================================================= */

    .page-header-sis20 {
        padding: 4px 0 11px;
    }

    .page-header-sis20 h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .page-title-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #dff7fb;
        color: #0891b2;
    }

    .page-title-icon i {
        font-size: 18px;
    }

    .page-header-sis20 small {
        display: block;
        margin: 4px 0 0 49px;
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.4;
    }

    .btn-sis20 {
        min-height: 36px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.3;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .btn-sis20 i {
        margin-right: 4px;
        font-size: 13px;
    }

    .btn-sis20:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .motorista-show-sis20 {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* HERO */
    .motorista-hero {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 16px;
        border: 1px solid #dbe5ee;
        border-top: 3px solid #0891b2;
        border-radius: 10px;
        background: linear-gradient(110deg, #eaf9fc 0%, #f8fcff 52%, #fff 100%);
        box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
    }

    .motorista-hero-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #0891b2;
        color: #fff;
        font-size: 21px;
        box-shadow: 0 3px 8px rgba(8, 145, 178, .22);
    }

    .motorista-hero-info {
        min-width: 0;
        flex: 1;
    }

    .motorista-hero-label {
        display: block;
        margin-bottom: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .55px;
    }

    .motorista-hero h2 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.25;
    }

    .motorista-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 5px 15px;
        margin-top: 6px;
        color: #475569;
        font-size: 12px;
        line-height: 1.4;
    }

    .motorista-hero-meta i {
        margin-right: 3px;
        color: #0891b2;
        font-size: 12px;
    }

    .motorista-status-box {
        min-width: 92px;
        padding-left: 13px;
        border-left: 1px solid #d5e4ea;
        text-align: center;
    }

    .status-label {
        display: block;
        margin-bottom: 4px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .5px;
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

    .status-ativo {
        background: #16a34a;
    }

    .status-inativo {
        background: #dc3545;
    }

    /* INFO GRID */
    .motorista-info-grid {
        display: grid;
        grid-template-columns: 1.45fr 1.15fr 1fr 1.05fr;
        gap: 9px;
    }

    .info-card {
        min-height: 82px;
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 11px;
        border: 1px solid #e0e7ef;
        border-top: 3px solid transparent;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .045);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .info-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 12px rgba(15, 23, 42, .08);
    }

    .info-card-blue {
        border-top-color: #0d6efd;
    }

    .info-card-info {
        border-top-color: #17a2b8;
    }

    .info-card-green {
        border-top-color: #16a34a;
    }

    .info-card-purple {
        border-top-color: #7657d9;
    }

    .info-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #eef4ff;
        color: #0d6efd;
        font-size: 13px;
    }

    .info-card-info .info-icon {
        background: #e8f8fb;
        color: #0891b2;
    }

    .info-card-green .info-icon {
        background: #eaf8ef;
        color: #16a34a;
    }

    .info-card-purple .info-icon {
        background: #f0ecff;
        color: #7657d9;
    }

    .info-content {
        min-width: 0;
    }

    .info-label,
    .detail-label {
        display: block;
        margin-bottom: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        line-height: 1.25;
    }

    .info-card strong,
    .status-summary-content strong {
        display: block;
        color: #1e293b;
        font-size: 12.5px;
        line-height: 1.35;
        font-weight: 700;
        word-break: break-word;
    }

    /* TIPO */
    .type-badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 7px;
        border-radius: 5px;
        font-size: 11px;
        line-height: 1.2;
        font-weight: 700;
    }

    .type-motoboy {
        background: #dff7fb;
        color: #087f98;
    }

    .type-motorista {
        background: #e8f2ff;
        color: #0056b3;
    }

    /* HABILITAÇÃO */
    .section-card {
        border: 1px solid #dfe7ee;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .section-card-cnh {
        border-top: 3px solid #7657d9;
    }

    .section-card-header {
        min-height: 54px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: linear-gradient(90deg, #f4f1ff 0%, #fff 100%);
        border-bottom: 1px solid #e7e2f7;
    }

    .section-title-wrap {
        display: flex;
        align-items: center;
        gap: 9px;
    }

    .section-icon {
        width: 31px;
        height: 31px;
        flex: 0 0 31px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #7657d9;
        color: #fff;
        font-size: 13px;
    }

    .section-title-wrap h3 {
        margin: 0;
        color: #3f326f;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .section-title-wrap small {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.3;
    }

    .section-card-body {
        padding: 12px 14px;
    }

    .cnh-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .detail-item {
        min-height: 68px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 10px 11px;
        border: 1px solid #e0e7ef;
        border-radius: 7px;
        background: #f8fafc;
    }

    .detail-value {
        color: #1e293b;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.35;
    }

    .detail-highlight {
        color: #3f326f;
        letter-spacing: .25px;
    }

    /* RESUMO STATUS */
    .status-summary {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 10px 12px;
        border: 1px solid #dfe7ee;
        border-left: 3px solid #16a34a;
        border-radius: 8px;
        background: #f8fcf9;
    }

    .status-summary-icon {
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: #eaf8ef;
        color: #16a34a;
        font-size: 13px;
    }

    .status-summary-content strong {
        font-size: 12.5px;
    }

    /* AÇÕES */
    .motorista-actions {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
        padding-top: 1px;
    }

    .motorista-actions .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .motorista-actions .btn-warning {
        background: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    /* RESPONSIVO */
    @media (max-width: 991.98px) {
        .motorista-info-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 767.98px) {
        .page-header-sis20 h1 {
            font-size: 24px !important;
        }

        .page-title-icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .page-header-sis20 small {
            margin-left: 45px;
            font-size: 12px !important;
        }

        .page-header-sis20 .btn-sis20 {
            width: 100%;
        }

        .motorista-hero {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 11px;
        }

        .motorista-hero-icon {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
            font-size: 18px;
        }

        .motorista-hero h2 {
            font-size: 16px;
        }

        .motorista-hero-meta {
            font-size: 11.5px;
        }

        .motorista-status-box {
            width: 100%;
            padding: 8px 0 0;
            border-left: 0;
            border-top: 1px solid #d5e4ea;
            text-align: left;
        }

        .motorista-info-grid,
        .cnh-grid {
            grid-template-columns: 1fr;
        }

        .motorista-actions {
            flex-direction: column;
        }

        .motorista-actions .btn-sis20 {
            width: 100%;
        }
    }
</style>

@stop
