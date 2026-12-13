@extends('adminlte::page')

@section('title', 'Detalhes do Vínculo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center sis20-page-header">

    <div>
        <h1 class="mb-0">
            <span class="sis20-page-icon">
                <i class="fas fa-link"></i>
            </span>
            Detalhes do Vínculo
        </h1>
    </div>

    <div class="mt-3 mt-md-0">
        <a
            href="{{ route('transportes.motoristas_veiculos.index') }}"
            class="btn btn-secondary sis20-btn"
        >
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>
    </div>

</div>

@stop


@section('content')

<div class="vinculo-show-sis20">

    {{-- IDENTIFICAÇÃO --}}
    <div class="vinculo-hero">

        <div class="vinculo-hero-icon">
            <i class="fas fa-link"></i>
        </div>

        <div class="vinculo-hero-info">

            <span class="vinculo-hero-label">VÍNCULO MOTORISTA / VEÍCULO</span>

            <h2>Vínculo #{{ $vinculo->id }}</h2>

            <div class="vinculo-hero-meta">

                <span>
                    <i class="fas fa-user"></i>
                    {{ $vinculo->motorista->nome ?? '-' }}
                </span>

                <span>
                    <i class="fas fa-car"></i>
                    {{ $vinculo->veiculo->descricao ?? '-' }}
                </span>

            </div>

        </div>

        <div class="vinculo-status-box">

            <span class="status-label">STATUS</span>

            @if ($vinculo->ativo)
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


    {{-- DADOS DO VÍNCULO --}}
    <div class="vinculo-info-grid">

        <div class="info-card info-card-id">

            <div class="info-icon">
                <i class="fas fa-hashtag"></i>
            </div>

            <div class="info-content">
                <span class="info-label">ID</span>
                <strong>{{ $vinculo->id }}</strong>
            </div>

        </div>


        <div class="info-card info-card-blue">

            <div class="info-icon">
                <i class="fas fa-user"></i>
            </div>

            <div class="info-content">

                <span class="info-label">Motorista</span>

                <strong>
                    {{ $vinculo->motorista->nome ?? '-' }}
                </strong>

                @if (!empty($vinculo->motorista?->cnh))
                    <small>
                        CNH: {{ $vinculo->motorista->cnh }}
                    </small>
                @endif

            </div>

        </div>


        <div class="info-card info-card-info">

            <div class="info-icon">
                <i class="fas fa-car"></i>
            </div>

            <div class="info-content">

                <span class="info-label">Veículo</span>

                <strong>
                    {{ $vinculo->veiculo->descricao ?? '-' }}
                </strong>

                @if (!empty($vinculo->veiculo?->placa))
                    <small>
                        Placa: {{ $vinculo->veiculo->placa }}
                    </small>
                @endif

            </div>

        </div>


        <div class="info-card info-card-purple">

            <div class="info-icon">
                <i class="fas fa-id-card"></i>
            </div>

            <div class="info-content">

                <span class="info-label">Placa</span>

                @if (!empty($vinculo->veiculo?->placa))
                    <strong class="placa-value">
                        {{ $vinculo->veiculo->placa }}
                    </strong>
                @else
                    <strong class="placa-value">-</strong>
                @endif

            </div>

        </div>

    </div>


    {{-- VIGÊNCIA --}}
    <div class="section-card section-card-vigencia">

        <div class="section-card-header">

            <div class="section-title-wrap">

                <span class="section-icon">
                    <i class="fas fa-calendar-alt"></i>
                </span>

                <div>
                    <h3>Vigência do vínculo</h3>
                    <small>Período em que o motorista permanece associado ao veículo.</small>
                </div>

            </div>

        </div>


        <div class="section-card-body">

            <div class="detail-grid">

                <div class="detail-item">

                    <span class="detail-label">
                        <i class="fas fa-calendar-check"></i>
                        Data de início
                    </span>

                    <strong class="detail-value">
                        {{ $vinculo->data_inicio
                            ? $vinculo->data_inicio->format('d/m/Y')
                            : '-' }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        <i class="fas fa-calendar-times"></i>
                        Data de término
                    </span>

                    <strong class="detail-value">
                        {{ $vinculo->data_fim
                            ? $vinculo->data_fim->format('d/m/Y')
                            : 'Sem data de término' }}
                    </strong>

                </div>

            </div>

        </div>

    </div>


    {{-- OBSERVAÇÃO --}}
    <div class="section-card section-card-observacao">

        <div class="section-card-header section-header-warning">

            <div class="section-title-wrap">

                <span class="section-icon section-icon-warning">
                    <i class="fas fa-comment-alt"></i>
                </span>

                <div>
                    <h3>Observação</h3>
                    <small>Informação adicional registrada no vínculo.</small>
                </div>

            </div>

        </div>


        <div class="section-card-body">

            <div class="observacao-box">
                {{ $vinculo->observacao ?: 'Nenhuma observação cadastrada.' }}
            </div>

        </div>

    </div>


    {{-- INFORMAÇÕES DE CADASTRO --}}
    <div class="section-card section-card-cadastro">

        <div class="section-card-header section-header-neutral">

            <div class="section-title-wrap">

                <span class="section-icon section-icon-neutral">
                    <i class="fas fa-clock"></i>
                </span>

                <div>
                    <h3>Informações de cadastro</h3>
                    <small>Registro de criação e última atualização.</small>
                </div>

            </div>

        </div>


        <div class="section-card-body">

            <div class="detail-grid">

                <div class="detail-item">

                    <span class="detail-label">
                        <i class="fas fa-plus-circle"></i>
                        Cadastrado em
                    </span>

                    <strong class="detail-value">
                        {{ $vinculo->created_at
                            ? $vinculo->created_at->format('d/m/Y H:i')
                            : '-' }}
                    </strong>

                </div>


                <div class="detail-item">

                    <span class="detail-label">
                        <i class="fas fa-edit"></i>
                        Última atualização
                    </span>

                    <strong class="detail-value">
                        {{ $vinculo->updated_at
                            ? $vinculo->updated_at->format('d/m/Y H:i')
                            : '-' }}
                    </strong>

                </div>

            </div>

        </div>

    </div>


    {{-- AÇÕES --}}
    <div class="vinculo-actions">

        <a
            href="{{ route('transportes.motoristas_veiculos.index') }}"
            class="btn btn-secondary sis20-btn"
        >
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>

        <a
            href="{{ route('transportes.motoristas_veiculos.edit', $vinculo) }}"
            class="btn btn-primary sis20-btn"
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
       SIS20 — DETALHES DO VÍNCULO MOTORISTA / VEÍCULO
       Padrão visual oficial: moderno, compacto e responsivo.
       ========================================================= */

    .sis20-page-header {
        padding: 4px 0 11px;
    }

    .sis20-page-header h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 24px !important;
        font-weight: 700;
        line-height: 1.2;
    }

    .sis20-page-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #e8f2ff;
        color: #0d6efd;
    }

    .sis20-page-icon i {
        font-size: 18px;
    }

    .sis20-btn {
        min-height: 36px;
        min-width: 108px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .sis20-btn i {
        margin-right: 4px;
        font-size: 13px;
    }

    .sis20-btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .sis20-btn.btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .sis20-btn.btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    .vinculo-show-sis20 {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    /* HERO */
    .vinculo-hero {
        display: flex;
        align-items: center;
        gap: 13px;
        padding: 14px 16px;
        border: 1px solid #dbe5ee;
        border-top: 3px solid #0d6efd;
        border-radius: 10px;
        background: linear-gradient(110deg, #eaf4ff 0%, #f7fbff 52%, #fff 100%);
        box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
    }

    .vinculo-hero-icon {
        width: 48px;
        height: 48px;
        flex: 0 0 48px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 11px;
        background: #0d6efd;
        color: #fff;
        font-size: 20px;
        box-shadow: 0 3px 8px rgba(13, 110, 253, .2);
    }

    .vinculo-hero-info {
        min-width: 0;
        flex: 1;
    }

    .vinculo-hero-label {
        display: block;
        margin-bottom: 3px;
        color: #64748b;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .55px;
    }

    .vinculo-hero h2 {
        margin: 0;
        color: #172554;
        font-size: 18px;
        font-weight: 700;
        line-height: 1.25;
    }

    .vinculo-hero-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 5px 15px;
        margin-top: 6px;
        color: #475569;
        font-size: 12px;
        line-height: 1.4;
    }

    .vinculo-hero-meta i {
        margin-right: 3px;
        color: #0d6efd;
        font-size: 12px;
    }

    .vinculo-status-box {
        min-width: 92px;
        padding-left: 13px;
        border-left: 1px solid #d5e1ec;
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
        background: #64748b;
    }

    /* GRID PRINCIPAL */
    .vinculo-info-grid {
        display: grid;
        grid-template-columns: .7fr 1.55fr 1.4fr 1fr;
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

    .info-card-id {
        border-top-color: #64748b;
    }

    .info-card-blue {
        border-top-color: #0d6efd;
    }

    .info-card-info {
        border-top-color: #17a2b8;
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

    .info-card-id .info-icon {
        background: #f1f5f9;
        color: #64748b;
    }

    .info-card-info .info-icon {
        background: #e8f8fb;
        color: #0891b2;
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
        line-height: 1.25;
        font-weight: 800;
    }

    .info-card strong {
        display: block;
        color: #1e293b;
        font-size: 12.5px;
        line-height: 1.35;
        font-weight: 700;
        word-break: break-word;
    }

    .info-card small {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.35;
    }

    .placa-value {
        color: #3f326f !important;
        letter-spacing: .35px;
    }

    /* SEÇÕES */
    .section-card {
        border: 1px solid #dfe7ee;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .section-card-vigencia {
        border-top: 3px solid #0d6efd;
    }

    .section-card-observacao {
        border-top: 3px solid #f0ad00;
    }

    .section-card-cadastro {
        border-top: 3px solid #64748b;
    }

    .section-card-header {
        min-height: 54px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: linear-gradient(90deg, #edf5ff 0%, #fff 100%);
        border-bottom: 1px solid #e3eaf1;
    }

    .section-header-warning {
        background: linear-gradient(90deg, #fff8e5 0%, #fff 100%);
        border-bottom-color: #f0e7ce;
    }

    .section-header-neutral {
        background: linear-gradient(90deg, #f3f5f7 0%, #fff 100%);
        border-bottom-color: #e0e5e9;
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
        background: #0d6efd;
        color: #fff;
        font-size: 13px;
    }

    .section-icon-warning {
        background: #f0ad00;
    }

    .section-icon-neutral {
        background: #64748b;
    }

    .section-title-wrap h3 {
        margin: 0;
        color: #173b68;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .section-header-warning .section-title-wrap h3 {
        color: #765300;
    }

    .section-header-neutral .section-title-wrap h3 {
        color: #334155;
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

    .detail-grid {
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

    .detail-label {
        margin-bottom: 4px;
    }

    .detail-label i {
        margin-right: 3px;
        color: #64748b;
        font-size: 11px;
    }

    .detail-value {
        color: #1e293b;
        font-size: 12.5px;
        line-height: 1.35;
        font-weight: 700;
    }

    /* OBSERVAÇÃO */
    .observacao-box {
        min-height: 78px;
        padding: 11px 12px;
        border: 1px solid #ece3c8;
        border-left: 3px solid #f0ad00;
        border-radius: 7px;
        background: #fffdf7;
        color: #475569;
        font-size: 12.5px;
        line-height: 1.5;
        white-space: pre-wrap;
        overflow-wrap: anywhere;
    }

    /* AÇÕES */
    .vinculo-actions {
        display: flex;
        justify-content: flex-end;
        gap: 6px;
        padding-top: 1px;
    }

    @media (max-width: 991.98px) {

        .vinculo-info-grid {
            grid-template-columns: 1fr 1fr;
        }
    }

    @media (max-width: 767.98px) {

        .sis20-page-header {
            padding-bottom: 10px;
        }

        .sis20-page-header {
            align-items: flex-start !important;
        }

        .sis20-page-header h1 {
            font-size: 24px !important;
        }

        .sis20-page-icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
        }

        .sis20-page-icon i {
            font-size: 17px;
        }

        .sis20-page-header .sis20-btn {
            width: 100%;
            margin-top: 7px;
        }

        .vinculo-hero {
            align-items: flex-start;
            flex-wrap: wrap;
            padding: 11px;
        }

        .vinculo-hero-icon {
            width: 43px;
            height: 43px;
            flex-basis: 43px;
            font-size: 18px;
        }

        .vinculo-hero h2 {
            font-size: 16px;
        }

        .vinculo-hero-meta {
            font-size: 11.5px;
        }

        .vinculo-status-box {
            width: 100%;
            padding: 8px 0 0;
            border-left: 0;
            border-top: 1px solid #d5e1ec;
            text-align: left;
        }

        .vinculo-info-grid,
        .detail-grid {
            grid-template-columns: 1fr;
        }

        .vinculo-actions {
            flex-direction: column;
        }

        .vinculo-actions .sis20-btn {
            width: 100%;
        }
    }
</style>

@stop
