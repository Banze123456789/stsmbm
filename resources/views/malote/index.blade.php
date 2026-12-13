@extends('adminlte::page')



@php

    // Compatibilidade com os dois controllers que utilizam esta view compartilhada.

    $exibirCamposCta = $exibirCamposCta ?? false;

    $rotaIndexMalote = request()->routeIs('malotes-envio.*') ? 'malotes-envio.index' : 'malote.index';

@endphp



@section('title', request()->routeIs('malote.index') ? 'Gestão de Malotes' : 'Gestão de Protocolos')



@section('css')

<style>

    .malote-gestao {

        --sis-blue: #0875bd;

        --sis-blue-dark: #075b96;

        --sis-ink: #172b4d;

        --sis-muted: #64748b;

        --sis-line: #dce5ef;

        color: #263445;

        font-size: 13px;

    }

    .malote-gestao .page-title {

        margin: 0;

        color: var(--sis-ink);

        font-size: 25px;

        font-weight: 700;

        letter-spacing: -.45px;

    }

    .malote-gestao .page-subtitle {

        margin: 5px 0 0;

        color: var(--sis-muted);

        font-size: 12.5px;

    }

    .header-actions { gap: 8px; }

    .content-header .btn-new-protocol, .btn-new-protocol {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        gap: 9px;

        min-height: 44px;

        padding: 11px 20px;

        border: 1px solid #075fc2;

        border-radius: 9px;

        color: #fff;

        background: linear-gradient(135deg, #1597ed 0%, #0875d1 52%, #0754ad 100%);

        box-shadow: 0 6px 16px rgba(8, 117, 189, .28), inset 0 1px 0 rgba(255,255,255,.22);

        font-size: 13px;

        font-weight: 700;

        letter-spacing: .1px;

        text-decoration: none;

        transition: transform .18s ease, box-shadow .18s ease, filter .18s ease;

    }

    .content-header .btn-new-protocol i, .btn-new-protocol i {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: 22px;

        height: 22px;

        border-radius: 6px;

        background: rgba(255,255,255,.19);

        font-size: 12px;

    }



    .content-header a.btn.btn-new-protocol,

    .content-header .header-actions a.btn-new-protocol {

        display: inline-flex !important;

        align-items: center !important;

        justify-content: center !important;

        min-height: 46px !important;

        padding: 11px 20px !important;

        color: #fff !important;

        background: linear-gradient(135deg, #1597ed 0%, #0875d1 52%, #0754ad 100%) !important;

        border: 1px solid #075fc2 !important;

        border-radius: 9px !important;

        box-shadow: 0 6px 16px rgba(8,117,189,.28), inset 0 1px 0 rgba(255,255,255,.22) !important;

        font-size: 13px !important;

        font-weight: 700 !important;

        text-decoration: none !important;

        gap: 9px;

    }

    .content-header a.btn.btn-new-protocol:hover,

    .content-header .header-actions a.btn-new-protocol:hover {

        color: #fff !important;

        filter: brightness(1.07);

        transform: translateY(-2px);

        box-shadow: 0 9px 20px rgba(8,117,189,.34) !important;

    }



    .malote-gestao .btn-new-protocol:hover,

    .malote-gestao .btn-new-protocol:focus {

        color: #fff;

        filter: brightness(1.06);

        transform: translateY(-2px);

        box-shadow: 0 9px 22px rgba(8, 117, 189, .36), inset 0 1px 0 rgba(255,255,255,.25);

        text-decoration: none;

        outline: none;

    }

    .malote-gestao .btn-new-protocol:focus-visible {

        outline: 3px solid rgba(8,117,189,.24);

        outline-offset: 3px;

    }

    @media (max-width: 575.98px) {

        .content-header .btn-new-protocol, .btn-new-protocol { min-height: 42px; padding: 10px 15px; }

    }

    .malote-gestao .realtime-status {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0 0 12px;
        padding: 8px 12px;
        border: 1px solid #bbf7d0;
        border-left: 4px solid #16a34a;
        border-radius: 7px;
        background: #f0fdf4;
        color: #166534;
        font-size: 11.5px;
        line-height: 1.35;
    }
    .malote-gestao .realtime-status-dot {
        width: 8px;
        height: 8px;
        min-width: 8px;
        border-radius: 50%;
        background: #16a34a;
        box-shadow: 0 0 0 3px rgba(22, 163, 74, .12);
    }
    .malote-gestao .realtime-status strong {
        font-weight: 700;
    }

    .malote-gestao .summary-col {

        flex: 0 0 20%;

        max-width: 20%;

        padding-left: 6px;

        padding-right: 6px;

    }

    .malote-gestao .summary-card {

        position: relative;

        height: 100%;

        overflow: hidden;

        border: 1px solid var(--sis-line);

        border-radius: 11px;

        background: linear-gradient(145deg, #fff 0%, #f8fbff 100%);

        box-shadow: 0 3px 12px rgba(15, 42, 74, .045);

        transition: transform .18s ease, box-shadow .18s ease;

    }

    .malote-gestao .summary-card:after {

        content: "";

        position: absolute;

        top: 0;

        left: 0;

        width: 100%;

        height: 3px;

        background: var(--card-accent, #0875bd);

        opacity: .9;

    }

    .malote-gestao .summary-card:hover {

        transform: translateY(-2px);

        box-shadow: 0 8px 20px rgba(15, 42, 74, .08);

    }

    .malote-gestao .summary-content {

        display: flex;

        align-items: center;

        gap: 12px;

        padding: 15px 13px;

        min-height: 91px;

    }

    .malote-gestao .summary-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 43px;

        height: 43px;

        min-width: 43px;

        border-radius: 12px;

        font-size: 17px;

        background: var(--icon-bg, #dbeafe);

        color: var(--card-accent, #1769aa);

    }

    .malote-gestao .summary-label {

        color: #526176;

        font-size: 11.5px;

        font-weight: 700;

        line-height: 1.3;

    }

    .malote-gestao .summary-number {

        margin-top: 2px;

        font-size: 27px;

        line-height: 1.1;

        font-weight: 800;

        letter-spacing: -.7px;

    }

    .malote-gestao .summary-help {

        margin-top: 3px;

        color: #8290a3;

        font-size: 10.5px;

    }

    .malote-gestao .tabs-status {

        display: flex;

        flex-wrap: wrap;

        gap: 7px;

        margin: 13px 0 15px;

    }

    .malote-gestao .tabs-status a {

        display: inline-flex;

        align-items: center;

        gap: 6px;

        padding: 8px 11px;

        border: 1px solid #dbe4ee;

        border-radius: 7px;

        color: #475569;

        background: #fff;

        text-decoration: none;

        font-size: 11.5px;

        font-weight: 600;

        transition: all .16s ease;

    }

    .malote-gestao .tabs-status a:hover {

        border-color: #9bc8e8;

        color: var(--sis-blue-dark);

        background: #f5faff;

    }

    .malote-gestao .tabs-status a.active {

        border-color: var(--sis-blue);

        color: #fff;

        background: linear-gradient(135deg, #087fc9, #0864ae);

        box-shadow: 0 4px 10px rgba(8,117,189,.16);

    }

    .malote-gestao .card {

        overflow: hidden;

        border: 1px solid #dfe7f0;

        border-radius: 10px;

        box-shadow: 0 3px 12px rgba(15, 42, 74, .045);

    }

    .malote-gestao .card + .card { margin-top: 13px; }

    .malote-gestao .card-header {

        padding: 12px 15px;

        border-bottom: 1px solid #e8eef5;

        background: linear-gradient(180deg, #fff, #fbfdff);

    }

    .malote-gestao .card-title {

        margin: 0;

        color: #243b59;

        font-size: 13px;

        font-weight: 700;

    }

    .malote-gestao .card-body { padding: 15px; }

    .malote-gestao .form-control {

        height: calc(1.9rem + 2px);

        border-color: #d5dfeb;

        border-radius: 6px;

        color: #334155;

        font-size: 12px;

        box-shadow: none;

    }

    .malote-gestao .form-control:focus {

        border-color: #69afe0;

        box-shadow: 0 0 0 3px rgba(8,117,189,.10);

    }

    .malote-gestao label {

        margin-bottom: 6px;

        color: #42536a;

        font-size: 11.5px;

        font-weight: 700;

    }

    .malote-gestao .btn-sm {

        border-radius: 6px;

        font-size: 11.5px;

        font-weight: 600;

    }

    .malote-gestao .table { margin-bottom: 0; font-size: 11.5px; }

    .malote-gestao .table thead th {

        padding: 10px 9px;

        border-top: 0;

        border-bottom: 1px solid #dce5ef;

        color: #53647b;

        background: #f4f8fc;

        font-size: 10.5px;

        font-weight: 700;

        letter-spacing: .2px;

        text-transform: uppercase;

        white-space: nowrap;

    }

    .malote-gestao .table td {

        padding: 9px;

        border-top: 1px solid #edf1f6;

        color: #40516a;

        vertical-align: middle;

    }

    .malote-gestao .table tbody tr:hover { background: #f7fbff; }

    .malote-gestao .badge {

        padding: 5px 8px;

        border-radius: 5px;

        font-size: 10px;

        font-weight: 700;

    }

    .malote-gestao .pagination { margin-bottom: 0; }

    .malote-gestao .text-muted { color: #8492a6 !important; }

    @media (max-width: 1199.98px) {

        .malote-gestao .summary-col { flex: 0 0 33.333%; max-width: 33.333%; }

    }

    @media (max-width: 767.98px) {

        .malote-gestao .page-title { font-size: 21px; }

        .malote-gestao .summary-col { flex: 0 0 50%; max-width: 50%; }

        .malote-gestao .summary-content { padding: 12px 10px; gap: 9px; }

        .malote-gestao .summary-icon { width: 38px; height: 38px; min-width: 38px; }

        .malote-gestao .summary-number { font-size: 23px; }

        .malote-gestao .tabs-status { gap: 6px; }

    }

    @media (max-width: 420px) {

        .malote-gestao .summary-col { flex: 0 0 100%; max-width: 100%; }

        .malote-gestao .header-actions { width: 100%; margin-top: 12px; }

    }


    /* Cartões exclusivos da fila Aguardando Recebimento da CTA */
    .malote-gestao .cta-protocolo-card {
        margin-bottom: 8px;
        border: 1px solid #dce5ef;
        border-radius: 7px;
        background: #fff;
        overflow: hidden;
    }
    .malote-gestao .cta-protocolo-card:last-child {
        margin-bottom: 0;
    }
    .malote-gestao .cta-protocolo-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: 5px;
        padding: 7px 11px;
        border-bottom: 1px solid #e8eef5;
        background: #f7faff;
    }
    .malote-gestao .cta-protocolo-card-header a {
        color: #0875bd;
        font-weight: 700;
        font-size: 12px;
        line-height: 1.2;
    }
    .malote-gestao .cta-protocolo-card-header .badge {
        padding: 4px 7px;
        font-size: 9px;
    }
    .malote-gestao .cta-protocolo-card-body {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 5px 14px;
        padding: 8px 11px;
        color: #334155;
        line-height: 1.3;
        font-size: 11px;
    }
    .malote-gestao .cta-setor-destaque {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 4px 8px;
        border: 1px solid #bfdbfe;
        border-left: 3px solid #0875bd;
        border-radius: 5px;
        background: #eff6ff;
        color: #174a78;
        font-size: 11.5px;
        line-height: 1.25;
    }
    .malote-gestao .cta-setor-destaque strong {
        color: #075b96;
        font-weight: 800;
    }
    .malote-gestao .cta-retirada-info {
        grid-column: 1 / -1;
        padding: 6px 9px;
        border-left: 3px solid #16a34a;
        border-radius: 4px;
        background: #f0fdf4;
        line-height: 1.3;
    }
    .malote-gestao .cta-retirada-responsavel-info {
        grid-column: 1 / -1;
        padding: 6px 9px;
        border-left: 3px solid #0875bd;
        border-radius: 4px;
        background: #eff6ff;
        line-height: 1.3;
    }
    .malote-gestao .cta-protocolo-card-actions {
        display: flex;
        justify-content: flex-end;
        padding: 0 11px 8px;
    }
    .malote-gestao .cta-protocolo-card-actions .btn {
        padding: 4px 8px;
        font-size: 10px;
        line-height: 1.2;
    }
    @media (max-width: 767.98px) {
        .malote-gestao .cta-protocolo-card-body {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }
    @media (max-width: 480px) {
        .malote-gestao .cta-protocolo-card-body {
            grid-template-columns: 1fr;
        }
        .malote-gestao .cta-retirada-info {
            grid-column: auto;
        }
    }

</style>

@stop



@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="page-title">{{ request()->routeIs('malote.index') ? 'Gestão de Malotes' : 'Gestão de Protocolos' }}</h1>

        <p class="page-subtitle">Acompanhe o envio e a movimentação entre as unidades e a CTA.</p>

    </div>

    {{-- <div class="d-flex flex-wrap mt-2 header-actions">

        <a href="{{ route('malote-protocolos.create') }}" class="btn btn-new-protocol btn-sm">

            <i class="fas fa-plus"></i> Novo protocolo

        </a>

    </div> --}}

</div>

@stop



@section('content')

<div class="malote-gestao">

    <div class="realtime-status" role="status" aria-live="polite">
        <span class="realtime-status-dot" aria-hidden="true"></span>
        <span>
            <strong>Atualização automática:</strong>
            esta tela será atualizada quando houver novas movimentações, sem precisar pressionar F5.
        </span>
    </div>

    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show" role="alert">

            <i class="fas fa-check-circle mr-1"></i>{{ session('success') }}

            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>

        </div>

    @endif

    @if($errors->any())

        <div class="alert alert-danger">{{ $errors->first() }}</div>

    @endif



    <div class="row" id="malote-resumo">

        <div class="summary-col mb-2">

            <div class="summary-card" style="--card-accent:#1769aa;--icon-bg:#dbeafe;">

                <div class="summary-content">

                    <div class="summary-icon" style="background:#dbeafe;color:#1769aa;"><i class="fas fa-paper-plane"></i></div>

                    <div><div class="summary-label">Pendentes de envio</div><div class="summary-number" style="color:#1769aa;">{{ $resumo['criado'] }}</div><div class="summary-help">Protocolos criados</div></div>

                </div>

            </div>

        </div>

        <div class="summary-col mb-2">

            <div class="summary-card" style="--card-accent:#b45309;--icon-bg:#ffedd5;">

                <div class="summary-content">

                    <div class="summary-icon" style="background:#ffedd5;color:#b45309;"><i class="fas fa-truck"></i></div>

                    <div><div class="summary-label">Aguardando recebimento</div><div class="summary-number" style="color:#b45309;">{{ $resumo['enviado'] }}</div><div class="summary-help">Protocolos enviados</div></div>

                </div>

            </div>

        </div>

        <div class="summary-col mb-2">

            <div class="summary-card" style="--card-accent:#6d28d9;--icon-bg:#ede9fe;">

                <div class="summary-content">

                    <div class="summary-icon" style="background:#ede9fe;color:#6d28d9;"><i class="fas fa-share-square"></i></div>

                    <div><div class="summary-label">Encaminhamentos</div><div class="summary-number" style="color:#6d28d9;">{{ $resumo['encaminhamentos'] }}</div><div class="summary-help">Aguardando organização por destino</div></div>

                </div>

            </div>

        </div>

        <div class="summary-col mb-2">

            <div class="summary-card" style="--card-accent:#047857;--icon-bg:#d1fae5;">

                <div class="summary-content">

                    <div class="summary-icon" style="background:#d1fae5;color:#047857;"><i class="fas fa-clipboard-check"></i></div>

                    <div><div class="summary-label">Concluídos</div><div class="summary-number" style="color:#047857;">{{ $resumo['concluido'] }}</div><div class="summary-help">Fluxo finalizado</div></div>

                </div>

            </div>

        </div>

        <div class="summary-col mb-2">

            <div class="summary-card" style="--card-accent:#b91c1c;--icon-bg:#fee2e2;">

                <div class="summary-content">

                    <div class="summary-icon" style="background:#fee2e2;color:#b91c1c;"><i class="fas fa-exclamation-triangle"></i></div>

                    <div><div class="summary-label">Não conformidades</div><div class="summary-number" style="color:#b91c1c;">{{ $resumo['nao_conforme'] }}</div><div class="summary-help">Ocorrências em acompanhamento</div></div>

                </div>

            </div>

        </div>

    </div>



    <div class="tabs-status" id="malote-abas-status">

        @if($exibirAbaEncaminhamentos ?? $exibirCamposCta)

            <a href="{{ route($rotaIndexMalote, ['status' => 'enviado']) }}" class="{{ $status === 'enviado' ? 'active' : '' }}">

                <i class="fas fa-inbox mr-1"></i> Aguardando recebimento ({{ $resumo['enviado'] }})

            </a>

            <a href="{{ route($rotaIndexMalote, ['status' => 'encaminhamentos']) }}" class="{{ $status === 'encaminhamentos' ? 'active' : '' }}">

                <i class="fas fa-share-square mr-1"></i> Encaminhamentos ({{ $resumo['encaminhamentos'] }})

            </a>

            <a href="{{ route($rotaIndexMalote, ['status' => 'criado']) }}" class="{{ $status === 'criado' ? 'active' : '' }}">

                <i class="fas fa-paper-plane mr-1"></i> Pendentes de envio ({{ $resumo['criado'] }})

            </a>

            @if(isset($resumo['enviados']))
                <a href="{{ route($rotaIndexMalote, ['status' => 'enviados']) }}" class="{{ $status === 'enviados' ? 'active' : '' }}">
                    <i class="fas fa-check-circle mr-1"></i> Enviados ({{ $resumo['enviados'] }})
                </a>
            @endif

            <a href="{{ route($rotaIndexMalote, ['status' => 'concluido']) }}" class="{{ $status === 'concluido' ? 'active' : '' }}">

                <i class="fas fa-clipboard-check mr-1"></i> Concluídos ({{ $resumo['concluido'] }})

            </a>

        @else

            @if($exibirAbaEncaminhamentos ?? false)
                <a href="{{ route($rotaIndexMalote, ['status' => 'criado']) }}" class="{{ $status === 'criado' ? 'active' : '' }}">Pendentes de envio ({{ $resumo['criado'] }})</a>
            @endif

            <a href="{{ route($rotaIndexMalote, ['status' => 'enviado']) }}" class="{{ $status === 'enviado' ? 'active' : '' }}">Aguardando recebimento ({{ $resumo['enviado'] }})</a>

            @if(isset($resumo['enviados']))
                <a href="{{ route($rotaIndexMalote, ['status' => 'enviados']) }}" class="{{ $status === 'enviados' ? 'active' : '' }}"><i class="fas fa-check-circle mr-1"></i> Enviados ({{ $resumo['enviados'] }})</a>
            @endif

            @if($exibirAbaEncaminhamentos ?? false)

                <a href="{{ route($rotaIndexMalote, ['status' => 'encaminhamentos']) }}" class="{{ $status === 'encaminhamentos' ? 'active' : '' }}"><i class="fas fa-share-square mr-1"></i> Encaminhamentos ({{ $resumo['encaminhamentos'] }})</a>

            @endif

            <a href="{{ route($rotaIndexMalote, ['status' => 'concluido']) }}" class="{{ $status === 'concluido' ? 'active' : '' }}">Concluídos ({{ $resumo['concluido'] }})</a>

        @endif

        <a href="{{ route($rotaIndexMalote, ['status' => 'nao_conforme']) }}" class="{{ $status === 'nao_conforme' ? 'active' : '' }}"><i class="fas fa-exclamation-triangle mr-1"></i> Não conformidades ({{ $resumo['nao_conforme'] }})</a>

    </div>



    <div class="card">

        <div class="card-body">

            <form method="GET" action="{{ route($rotaIndexMalote) }}" class="row align-items-end">
                <input type="hidden" name="status" value="{{ $status }}">

                <div class="{{ $status === 'enviados' ? 'col-12' : 'col-md-9' }} form-group mb-2">

                    <label for="busca">Pesquisar protocolo</label>

                    <input type="text" id="busca" name="busca" class="form-control form-control-sm" value="{{ $busca }}" placeholder="Número do protocolo ou observação">

                </div>


                @if($status === 'enviados')
                    <div class="col-md-4 form-group mb-2">
                        <label for="data_inicio">Data inicial</label>
                        <input type="date" id="data_inicio" name="data_inicio" class="form-control form-control-sm" value="{{ $dataInicio }}">
                    </div>

                    <div class="col-md-4 form-group mb-2">
                        <label for="data_fim">Data final</label>
                        <input type="date" id="data_fim" name="data_fim" class="form-control form-control-sm" value="{{ $dataFim }}">
                    </div>

                    <div class="col-md-4 mt-2 mt-md-0 mb-2">
                        <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-search mr-1"></i> Pesquisar</button>
                        <a href="{{ route($rotaIndexMalote) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eraser mr-1"></i> Limpar</a>
                    </div>
                @else
                    <div class="col-md-3 mt-2 mt-md-0">
                        <button class="btn btn-primary btn-sm" type="submit"><i class="fas fa-search mr-1"></i> Pesquisar</button>
                        <a href="{{ route($rotaIndexMalote) }}" class="btn btn-secondary btn-sm"><i class="fas fa-eraser mr-1"></i> Limpar</a>
                    </div>
                @endif



                @if($status === 'enviados')
                    <div class="col-12 mt-2">
                        <small class="text-muted"><i class="fas fa-info-circle mr-1"></i> Por padrão, são exibidos os protocolos enviados nos últimos 30 dias. Altere as datas para consultar outro período.</small>
                    </div>
                @endif

                @if($status === 'concluido')

                    <div class="col-12 mt-3">

                        <div class="alert alert-info py-2 mb-3">

                            <i class="fas fa-info-circle mr-1"></i>

                            <strong>Atenção:</strong> Por padrão, são exibidos somente os protocolos concluídos nos últimos 30 dias.

                            Para consultar períodos anteriores, informe as datas abaixo ou selecione histórico completo.

                        </div>

                    </div>

                    <div class="col-md-3 form-group">

                        <label for="data_inicio">Data inicial</label>

                        <input type="date" id="data_inicio" name="data_inicio" class="form-control form-control-sm" value="{{ $dataInicio }}">

                    </div>

                    <div class="col-md-3 form-group">

                        <label for="data_fim">Data final</label>

                        <input type="date" id="data_fim" name="data_fim" class="form-control form-control-sm" value="{{ $dataFim }}">

                    </div>

                    <div class="col-md-3 form-group">

                        <label for="unidade_origem_id">Unidade de origem</label>

                        <select id="unidade_origem_id" name="unidade_origem_id" class="form-control form-control-sm">

                            <option value="">Todas as origens</option>

                            @foreach($unidadesFiltro as $unidade)

                                <option value="{{ $unidade->idunidade }}" @selected((string) $filtroOrigem === (string) $unidade->idunidade)>{{ $unidade->unidade }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-md-3 form-group">

                        <label for="unidade_destino_id">Unidade de destino</label>

                        <select id="unidade_destino_id" name="unidade_destino_id" class="form-control form-control-sm">

                            <option value="">Todos os destinos</option>

                            @foreach($unidadesFiltro as $unidade)

                                <option value="{{ $unidade->idunidade }}" @selected((string) $filtroDestino === (string) $unidade->idunidade)>{{ $unidade->unidade }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="col-12 form-group mb-0">

                        <div class="custom-control custom-checkbox">

                            <input type="checkbox" class="custom-control-input" id="historico_completo" name="historico_completo" value="1" @checked($historicoCompleto)>

                            <label class="custom-control-label" for="historico_completo">Consultar histórico completo, sem limitar aos últimos 30 dias</label>

                        </div>

                    </div>

                @endif

            </form>

        </div>

    </div>



    @if(false)

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title"><i class="fas fa-box text-primary mr-1"></i> Protocolos dos malotes enviados para a CTA</h3>

                <span class="text-muted small">{{ $malotesEncaminhamento->sum(fn ($malote) => $malote->protocolos->count()) }} protocolo(s)</span>

            </div>

            <div class="card-body table-responsive p-0">

                <table class="table table-hover table-striped table-sm mb-0">

                    <thead>

                        <tr>

                            <th>Protocolo</th>

                            <th>Lacre</th>

                            <th>Unidade de origem</th>

                            <th>Destino final</th>

                            <th>Data do envio</th>

                            <th>Situação</th>

                            <th class="text-center">Ações</th>

                        </tr>

                    </thead>

                    <tbody>

                        @php $totalProtocolosEncaminhamento = 0; @endphp

                        @forelse($malotesEncaminhamento as $malote)

                            @foreach($malote->protocolos as $protocolo)

                                @php $totalProtocolosEncaminhamento++; @endphp

                                <tr>

                                    <td><strong>{{ $protocolo->numero_protocolo }}</strong></td>

                                    <td>{{ $malote->numero_lacre ?: '—' }}</td>

                                    <td>{{ $malote->unidadeOrigem->unidade ?? '—' }}</td>

                                    <td>{{ $protocolo->unidadeDestino->unidade ?? '—' }}</td>

                                    <td>{{ $malote->data_envio ? $malote->data_envio->format('d/m/Y H:i') : '—' }}</td>

                                    <td><span class="badge badge-info">Enviado para CTA</span></td>

                                    <td class="text-center text-nowrap">

                                        <a href="{{ route('malotes-envio.encaminhamentos.protocolo.visualizar', $protocolo->id) }}" class="btn btn-info btn-xs">

                                            <i class="fas fa-eye mr-1"></i> Visualizar Protocolo

                                        </a>

                                    </td>

                                </tr>

                            @endforeach

                        @empty

                            <tr>

                                <td colspan="7" class="text-center text-muted p-4">Nenhum protocolo encontrado nos malotes enviados para a CTA.</td>

                            </tr>

                        @endforelse

                        @if($malotesEncaminhamento->isNotEmpty() && $totalProtocolosEncaminhamento === 0)

                            <tr>

                                <td colspan="7" class="text-center text-muted p-4">Nenhum protocolo encontrado nos malotes enviados para a CTA.</td>

                            </tr>

                        @endif

                    </tbody>

                </table>

            </div>

            @if($malotesEncaminhamento->hasPages())

                <div class="card-footer">{{ $malotesEncaminhamento->links() }}</div>

            @endif

        </div>

    @else

    <div class="card" id="malote-listagem">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h3 class="card-title"><i class="fas fa-file-alt text-primary mr-1"></i> Protocolos cadastrados</h3>

            <span class="text-muted small">Exibindo {{ $protocolos->count() }} de {{ $protocolos->total() }}</span>

        </div>

        @if(($exibirAbaEncaminhamentos ?? false) && $status === 'enviado')
            <div class="card-body p-3">
                @forelse($protocolos as $protocolo)
                    @php
                        $transporteFisico = $transportesFisicos->get($protocolo->id);
                        $retiradaCta = $retiradasCta->get($protocolo->id);
                    @endphp

                    <div class="cta-protocolo-card">
                        <div class="cta-protocolo-card-header">
                            <a href="{{ route('malote-protocolos.visualizar', $protocolo->id) }}">
                                {{ $protocolo->numero_protocolo }}
                            </a>
                            @if($protocolo->lacre !== null && $protocolo->lacre !== '')
                                <span class="badge badge-light border" style="color:#8a5700; border-color:#f2d28b !important;">
                                    <i class="fas fa-lock mr-1"></i>Lacre: {{ $protocolo->lacre }}
                                </span>
                            @endif
                            <div class="d-flex align-items-center flex-wrap" style="gap:5px;">
                                <span class="badge badge-info">Aguardando recebimento</span>
                                @if($protocolo->naoConformidades->contains(fn ($nc) => $nc->status === 'aguardando_recebimento_destino'))
                                    <span class="badge badge-warning">
                                        <i class="fas fa-undo-alt mr-1"></i>Retornado da não conformidade
                                    </span>
                                @endif
                            </div>
                        </div>

                        <div class="cta-protocolo-card-body">
                            <div>
                                <span class="cta-setor-destaque">
                                    <i class="fas fa-sitemap" aria-hidden="true"></i>
                                    <strong>Setor:</strong>
                                    {{ $protocolo->setorCta->nome ?? '—' }}
                                </span>
                            </div>
                            <div>
                                <strong>Destino:</strong>
                                {{ $protocolo->unidadeDestino->unidade ?? '—' }}
                            </div>
                            <div>
                                <strong>Colaborador:</strong>
                                {{ $protocolo->profissionalCta->nome ?? 'Não definido' }}
                            </div>
                            <div>
                                <strong>Origem:</strong>
                                {{ $protocolo->unidadeOrigem->unidade ?? '—' }}
                            </div>
                            <div>
                                <strong>Criado em:</strong>
                                {{ $protocolo->created_at ? $protocolo->created_at->format('d/m/Y H:i') : '—' }}
                            </div>

                            <div class="cta-retirada-responsavel-info">
                                <strong>Retirada pelo responsável:</strong>
                                @if($retiradaCta)
                                    <span class="badge badge-success ml-1">Retirada confirmada</span>
                                    <br>
                                    <strong>Responsável:</strong>
                                    {{ $retiradaCta->nome_retirada ?? 'Não identificado' }}
                                    <span class="text-muted">
                                        | CPF: {{ $retiradaCta->cpf_retirada ?? '—' }}
                                        | Data da retirada:
                                        {{ !empty($retiradaCta->data_retirada) ? date('d/m/Y H:i', strtotime($retiradaCta->data_retirada)) : '—' }}
                                    </span>
                                @else
                                    <span class="text-muted">Aguardando retirada pelo responsável da CTA</span>
                                @endif
                            </div>

                            <div class="cta-retirada-info">
                                @if($transporteFisico)
                                    @if($transporteFisico->status === 'entregue')
                                        <span class="badge badge-success mr-1">Entregue fisicamente</span>
                                    @else
                                        <span class="badge badge-warning mr-1">Em transporte</span>
                                    @endif
                                    <strong>Motorista:</strong>
                                    {{ $transporteFisico->motorista_nome ?? 'Não identificado' }}
                                    <span class="text-muted">
                                        | Retirado em:
                                        {{ $transporteFisico->retirado_em ? date('d/m/Y H:i', strtotime($transporteFisico->retirado_em)) : '—' }}
                                    </span>
                                    @if($transporteFisico->status === 'entregue')
                                        <br>
                                        <strong>Recebido por:</strong>
                                        {{ $transporteFisico->nome_recebedor ?? 'Não identificado' }}
                                        <span class="text-muted">
                                            | Recebido em:
                                            {{ $transporteFisico->recebido_em ? date('d/m/Y H:i', strtotime($transporteFisico->recebido_em)) : '—' }}
                                        </span>
                                    @endif
                                @else
                                    <strong>Transporte físico:</strong>
                                    <span class="text-muted">Aguardando retirada pelo motorista</span>
                                @endif
                            </div>
                        </div>

                        <div class="cta-protocolo-card-actions">
                            <a href="{{ route('malote-protocolos.visualizar', $protocolo->id) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-eye mr-1"></i> Visualizar protocolo
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted p-4">
                        Nenhum protocolo encontrado para os filtros selecionados.
                    </div>
                @endforelse
            </div>
        @else
        <div class="card-body table-responsive p-0">

            <table class="table table-hover table-striped table-sm mb-0">

                <thead>

                    <tr>

                        <th>Lacre</th>

                        <th>Protocolo</th>

                        <th>Origem</th>

                        <th>Destino</th>

                        @if($exibirCamposCta)

                            <th>Setor CTA</th>

                            <th>Profissional responsável</th>

                        @endif

                        <th>Situação</th>

                        <th>Criado em</th>

                        @if($status === 'enviado')
                            <th>Retirada CTA</th>
                            <th>Transporte físico</th>
                        @endif

                        <th class="text-center">Ações</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($protocolos as $protocolo)

                        <tr>

                            <td>

                                @if(!empty($protocolo->lacre))

                                    <span class="badge badge-light border">{{ $protocolo->lacre }}</span>

                                @else

                                    <span class="text-muted">—</span>

                                @endif

                            </td>

                            <td>

                                @if($status === 'nao_conforme')

                                    <a href="{{ route('malote-protocolos.nao-conformidades.cta.visualizar', $protocolo->id) }}">

                                        <strong>{{ $protocolo->numero_protocolo }}</strong>

                                    </a>

                                @elseif($status === 'encaminhamentos' && !empty($protocolo->lacre))

                                    <a href="{{ route('malote-protocolos.encaminhamentos.visualizar', $protocolo->id) }}">

                                        <strong>{{ $protocolo->numero_protocolo }}</strong>

                                    </a>

                                @else

                                    <a href="{{ route('malote-protocolos.visualizar', $protocolo->id) }}">

                                        <strong>{{ $protocolo->numero_protocolo }}</strong>

                                    </a>

                                @endif

                            </td>

                            <td>{{ $protocolo->unidadeOrigem->unidade ?? '—' }}</td>

                            <td>{{ $protocolo->unidadeDestino->unidade ?? '—' }}</td>

                            @if($exibirCamposCta)

                                <td>{{ $protocolo->setorCta->nome ?? '—' }}</td>

                                <td>{{ $protocolo->profissionalCta->nome ?? 'Não definido' }}</td>

                            @endif

                            <td>

                                @php

                                    $coresStatus = ['criado' => 'secondary', 'enviado' => 'info', 'recebido' => 'primary', 'nao_conforme' => 'danger', 'concluido' => 'success'];

                                    $rotulosStatus = ['criado' => 'Pendente de envio', 'enviado' => 'Aguardando recebimento', 'recebido' => 'Recebido', 'nao_conforme' => 'Não conformidade aberta', 'concluido' => 'Concluído'];

                                    $temNcAberta = $protocolo->naoConformidades->contains(fn ($nc) => $nc->status === 'aberto');

                                    $aguardaValidacaoDestino = $protocolo->naoConformidades->contains(fn ($nc) => in_array($nc->status, ['aguardando_validacao_destino', 'aguardando_recebimento_destino'], true));

                                    // A resposta da origem atualiza a ocorrência para

                                    // aguardando_recebimento_destino e o protocolo para enviado.

                                    // Esse é o status realmente gravado pelo controller.

                                    $retornouDaNaoConformidade =

                                        $status === 'encaminhamentos'

                                        && !empty($protocolo->lacre)

                                        && $protocolo->naoConformidades->contains(fn ($nc) =>

                                            $nc->status === 'aguardando_recebimento_destino'

                                        );



                                    if ($status === 'nao_conforme' && ($temNcAberta || $aguardaValidacaoDestino)) {

                                        $rotuloAtual = 'Não conformidade aberta';

                                        $corAtual = 'warning';

                                    } elseif ($retornouDaNaoConformidade) {

                                        $rotuloAtual = 'Retornado da não conformidade';

                                        $corAtual = 'warning';

                                    } elseif ($status === 'encaminhamentos' && !empty($protocolo->lacre)) {

                                        // Na aba Encaminhamentos, protocolos recém-enviados

                                        // aguardam organização pela CTA para o destino.

                                        $rotuloAtual = 'Aguardando organização por destino';

                                        $corAtual = 'primary';

                                    } elseif ($protocolo->status === 'nao_conforme' && $aguardaValidacaoDestino && $status === 'enviado') {

                                        $rotuloAtual = 'Aguardando recebimento';

                                        $corAtual = 'info';

                                    } else {

                                        $rotuloAtual = $rotulosStatus[$protocolo->status] ?? ucfirst(str_replace('_', ' ', $protocolo->status));

                                        $corAtual = $coresStatus[$protocolo->status] ?? 'secondary';

                                    }

                                @endphp

                                <span class="badge badge-{{ $corAtual }}">{{ $rotuloAtual }}</span>

                            </td>

                            <td>{{ $protocolo->created_at ? $protocolo->created_at->format('d/m/Y H:i') : '—' }}</td>

                            @if($status === 'enviado')
                                @php
                                    $retiradaCta = $retiradasCta->get($protocolo->id);
                                    $transporteFisico = $transportesFisicos->get($protocolo->id);
                                @endphp
                                <td>
                                    @if($retiradaCta)
                                        <span class="badge badge-success">Retirada confirmada</span>
                                        <br>
                                        <strong>{{ $retiradaCta->nome_retirada ?? 'Não identificado' }}</strong>
                                        <br>
                                        <small class="text-muted">
                                            CPF: {{ $retiradaCta->cpf_retirada ?? '—' }}
                                            <br>
                                            Retirado em:
                                            {{ !empty($retiradaCta->data_retirada) ? date('d/m/Y H:i', strtotime($retiradaCta->data_retirada)) : '—' }}
                                        </small>
                                    @else
                                        <span class="text-muted">Aguardando retirada pela CTA</span>
                                    @endif
                                </td>
                                <td>
                                    @if($transporteFisico)
                                        @if($transporteFisico->status === 'entregue')
                                            <span class="badge badge-success">Entregue fisicamente</span>
                                        @else
                                            <span class="badge badge-warning">Em transporte</span>
                                        @endif
                                        <br>
                                        <strong>Motorista:</strong>
                                        {{ $transporteFisico->motorista_nome ?? 'Não identificado' }}
                                        <br>
                                        <small class="text-muted">
                                            Retirado em:
                                            {{ $transporteFisico->retirado_em ? date('d/m/Y H:i', strtotime($transporteFisico->retirado_em)) : '—' }}
                                        </small>
                                        @if($transporteFisico->status === 'entregue')
                                            <br>
                                            <strong>Recebido por:</strong>
                                            {{ $transporteFisico->nome_recebedor ?? 'Não identificado' }}
                                            <br>
                                            <small class="text-muted">
                                                Recebido em:
                                                {{ $transporteFisico->recebido_em ? date('d/m/Y H:i', strtotime($transporteFisico->recebido_em)) : '—' }}
                                            </small>
                                        @endif
                                    @else
                                        <span class="text-muted">Aguardando retirada física</span>
                                    @endif
                                </td>
                            @endif

                            <td class="text-center text-nowrap">

                                @if($status === 'nao_conforme')

                                    <a href="{{ route('malote-protocolos.nao-conformidades.cta.visualizar', $protocolo->id) }}" class="btn btn-info btn-xs">

                                        <i class="fas fa-eye mr-1"></i> Analisar não conformidade

                                    </a>

                                @elseif($status === 'encaminhamentos' && !empty($protocolo->lacre))

                                    <a href="{{ route('malote-protocolos.encaminhamentos.visualizar', $protocolo->id) }}" class="btn btn-info btn-xs">

                                        <i class="fas fa-eye mr-1"></i> Visualizar protocolo

                                    </a>

                                @else

                                    <a href="{{ route('malote-protocolos.visualizar', $protocolo->id) }}" class="btn btn-info btn-xs">

                                        <i class="fas fa-eye mr-1"></i> Visualizar protocolo

                                    </a>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="{{ ($exibirCamposCta ? 9 : 7) + ($status === 'enviado' ? 1 : 0) }}" class="text-center text-muted p-4">
                                Nenhum protocolo encontrado para os filtros selecionados.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>
        @endif

        @if($protocolos->hasPages())

            <div class="card-footer">{{ $protocolos->links() }}</div>

        @endif

    </div>

    @endif

    <div class="text-muted small mb-3"><i class="fas fa-info-circle mr-1"></i>A aba Não conformidades exibe protocolos com ocorrências abertas relacionadas à unidade ativa.</div>

</div>

@stop

@section('js')

@php
    /*
     * Configuração dos canais privados de Malote.
     * Repete a regra de acesso já aplicada pelo ProtocoloEnvioController:
     * CTA geral recebe tudo; CTA por setor recebe somente seus setores;
     * demais unidades recebem somente os protocolos da própria unidade.
     */
    $maloteRealtimeUnidadeId = (int) session(
        'idunidade',
        auth()->user()->idunidade
    );

    $maloteRealtimeEhCta = (bool) \Illuminate\Support\Facades\DB::table('unidades')
        ->where('idunidade', $maloteRealtimeUnidadeId)
        ->value('is_cta');

    $maloteRealtimeAcessoGeral = $maloteRealtimeEhCta
        && \Illuminate\Support\Facades\DB::table('malote_usuarios_acessos')
            ->where('usuario_id', auth()->id())
            ->where('ativo', true)
            ->where('acesso_geral', true)
            ->exists();

    $maloteRealtimeSetores = [];

    if ($maloteRealtimeEhCta && !$maloteRealtimeAcessoGeral) {
        $maloteRealtimeSetores = \Illuminate\Support\Facades\DB::table('malote_cta_setores_usuarios')
            ->where('usuario_id', auth()->id())
            ->pluck('setor_id')
            ->map(fn ($id) => (int) $id)
            ->values()
            ->all();
    }
@endphp

<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.iniciarEscutaMalote !== 'function') {
        console.error(
            '🔴 iniciarEscutaMalote não encontrada. Verifique se o bootstrap.js foi compilado e carregado.'
        );
        return;
    }

    window.iniciarEscutaMalote({
        unidadeId: @json($maloteRealtimeEhCta ? null : $maloteRealtimeUnidadeId),
        ctaGeral: @json($maloteRealtimeAcessoGeral),
        setores: @json($maloteRealtimeSetores)
    });

    // Atualiza somente os blocos de dados; mantém formulário, URL e estado da página.
    let atualizacaoMaloteTimer = null;
    let atualizacaoMaloteEmAndamento = false;
    let atualizacaoMalotePendente = false;

    async function atualizarPartesMalote() {
        if (atualizacaoMaloteEmAndamento) {
            atualizacaoMalotePendente = true;
            return;
        }

        atualizacaoMaloteEmAndamento = true;

        try {
            const resposta = await fetch(window.location.href, {
                method: 'GET',
                credentials: 'same-origin',
                cache: 'no-store',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            });

            if (!resposta.ok) {
                throw new Error('Falha HTTP ' + resposta.status);
            }

            const html = await resposta.text();
            const documento = new DOMParser().parseFromString(html, 'text/html');
            const seletores = ['#malote-resumo', '#malote-abas-status', '#malote-listagem'];
            const blocos = seletores.map((seletor) => ({
                seletor,
                atual: document.querySelector(seletor),
                novo: documento.querySelector(seletor)
            }));

            if (!blocos.every((bloco) => bloco.atual && bloco.novo)) {
                throw new Error('Não foi possível localizar todos os blocos para atualização parcial.');
            }

            blocos.forEach((bloco) => bloco.atual.replaceWith(bloco.novo));
            console.log('🟢 Gestão de Malotes atualizada parcialmente.');
        } catch (erro) {
            console.error('🔴 Erro ao atualizar a Gestão de Malotes:', erro);
        } finally {
            atualizacaoMaloteEmAndamento = false;

            if (atualizacaoMalotePendente) {
                atualizacaoMalotePendente = false;
                atualizarPartesMalote();
            }
        }
    }

    window.addEventListener('malote:atualizado', function () {
        clearTimeout(atualizacaoMaloteTimer);
        atualizacaoMaloteTimer = setTimeout(atualizarPartesMalote, 350);
    });
});
</script>

@stop
