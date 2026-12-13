@extends('adminlte::page')

@section('title', 'Acompanhamento - Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;">
                <i class="fas fa-notes-medical mr-2"></i>
                Acompanhamento — Protocolo de Mama
            </h1>

            <div style="font-size:12px;color:#64748b;line-height:1.4;">
                Acompanhamento das etapas de investigação e encaminhamento da paciente.
            </div>
        </div>

        <div class="mt-2 mt-md-0">
            <a
                href="http://localhost:8000/protocolos/mama/acompanhamento"
                class="btn btn-secondary mama-btn"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>

    </div>
@stop

@section('content')

@php
    $paciente = $acompanhamento->paciente;

    $nomePaciente = $paciente->paciente ?? '-';
    $cnsPaciente = $paciente->cartaosus ?? '-';
    $cpfPaciente = $paciente->cpf ?? '-';
    $nascimentoPaciente = $paciente->datanascimento ?? null;

    $nomeUnidadeReferencia = '-';

    if (!empty($paciente->idunidade)) {
        $nomeUnidadeReferencia = \Illuminate\Support\Facades\DB::table('pacientes')
            ->join(
                'unidades',
                'pacientes.idunidade',
                '=',
                'unidades.idunidade'
            )
            ->where('pacientes.idpaciente', $paciente->idpaciente)
            ->value('unidades.unidade') ?? '-';
    }

    $medicoSolicitante = $acompanhamento->medicoSolicitante;

    $nomeMedicoSolicitante = $medicoSolicitante->nome ?? '-';

    $usuarioInsercao = null;

    if (!empty($acompanhamento->usuarios_id)) {
        $usuarioInsercao = \Illuminate\Support\Facades\DB::table('usuarios')
            ->where('id', $acompanhamento->usuarios_id)
            ->value('nome');
    }

    $nomeUsuarioInsercao = $usuarioInsercao ?: '-';

    $nomeUnidadeInsercao = '-';

    if (!empty($acompanhamento->unidades_id)) {
        $nomeUnidadeInsercao = \Illuminate\Support\Facades\DB::table('unidades')
            ->where('idunidade', $acompanhamento->unidades_id)
            ->value('unidade') ?? '-';
    }

    $dataInsercao = $acompanhamento->data_inicio
        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('Y-m-d')
        : null;

    $dataInsercaoFormatada = $acompanhamento->data_inicio
        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y')
        : '-';

    $dataSolicitacao = $acompanhamento->data_solicitacao_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_solicitacao_biopsia)->format('Y-m-d')
        : null;

    $dataRealizacao = $acompanhamento->data_realizacao_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_realizacao_biopsia)->format('Y-m-d')
        : null;

    $dataResultado = $acompanhamento->data_resultado_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_resultado_biopsia)->format('Y-m-d')
        : null;

    $dataMasto = $acompanhamento->data_consulta_masto
        ? \Carbon\Carbon::parse($acompanhamento->data_consulta_masto)->format('Y-m-d')
        : null;

    $dataOnco = $acompanhamento->data_consulta_oncologista
        ? \Carbon\Carbon::parse($acompanhamento->data_consulta_oncologista)->format('Y-m-d')
        : null;
@endphp

<style>
    .mama-page {
        font-size: 12.5px;
    }

    .mama-card {
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
        margin-bottom: 16px;
        overflow: hidden;
    }

    .mama-card-header {
        background: #fff;
        border-bottom: 1px solid #e2e8f0;
        padding: 13px 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }

    .mama-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .mama-card-icon {
        width: 34px;
        height: 34px;
        border-radius: 9px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eef2ff;
        color: #4f46e5;
        font-size: 14px;
        flex-shrink: 0;
    }

    .mama-card-title h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
        color: #0f172a;
    }

    .mama-card-title span {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.4;
    }

    .mama-card-body {
        padding: 16px;
    }

    .mama-paciente-box {
        background: linear-gradient(135deg, #f8fafc, #eef2ff);
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 15px;
    }

    .mama-paciente-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: #fff;
        color: #4f46e5;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 19px;
        box-shadow: 0 2px 8px rgba(15,23,42,.08);
    }

    .mama-paciente-nome {
        font-size: 16px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.25;
    }

    .mama-paciente-detalhe {
        font-size: 11px;
        color: #64748b;
        margin-top: 3px;
    }

    .mama-info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-top: 12px;
    }

    .mama-info-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 10px;
        min-width: 0;
    }

    .mama-info-label {
        display: block;
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
        letter-spacing: .02em;
        margin-bottom: 3px;
    }

    .mama-info-value {
        display: block;
        font-size: 12px;
        font-weight: 700;
        color: #0f172a;
        overflow-wrap: anywhere;
    }

    .mama-rastreabilidade {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 13px;
    }

    .mama-rastreabilidade-title {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 10px;
    }

    .mama-rastreabilidade-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
    }

    .mama-rastreabilidade-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 9px 10px;
    }

    .mama-rastreabilidade-item label {
        display: block;
        margin: 0 0 3px;
        font-size: 10px;
        font-weight: 700;
        color: #64748b;
    }

    .mama-rastreabilidade-item strong {
        display: block;
        font-size: 12px;
        color: #0f172a;
    }

    .mama-section {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 14px;
        margin-bottom: 14px;
        background: #fff;
    }

    .mama-section:last-child {
        margin-bottom: 0;
    }

    .mama-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        padding-bottom: 10px;
        margin-bottom: 13px;
        border-bottom: 1px solid #e2e8f0;
    }

    .mama-section-title .icon {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #f1f5f9;
        color: #475569;
        font-size: 12px;
    }

    .mama-section-title strong {
        font-size: 13px;
        color: #0f172a;
    }

    .mama-section-title small {
        display: block;
        font-size: 10px;
        color: #64748b;
        margin-top: 1px;
    }

    .mama-form-group {
        margin-bottom: 12px;
    }

    .mama-form-group label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
        margin-bottom: 5px;
        line-height: 1.3;
    }

    .mama-form-group label i {
        color: #64748b;
    }

    .mama-input,
    .mama-select,
    .mama-textarea {
        font-size: 12px !important;
        line-height: 1.4;
        border-radius: 7px;
        border-color: #cbd5e1;
    }

    .mama-input:focus,
    .mama-select:focus,
    .mama-textarea:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 .15rem rgba(99,102,241,.12);
    }

    .mama-input[readonly] {
        background: #f8fafc;
        color: #475569;
    }

    .mama-help {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: #64748b;
        line-height: 1.4;
    }

    .mama-auto {
        background: #f8fafc !important;
        font-weight: 700;
        color: #475569 !important;
    }

    .mama-flow {
        display: flex;
        align-items: center;
        gap: 6px;
        overflow-x: auto;
        padding: 4px 0 12px;
    }

    .mama-flow-item {
        flex: 1;
        min-width: 125px;
        text-align: center;
        padding: 8px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        font-size: 10px;
        font-weight: 700;
        color: #475569;
    }

    .mama-flow-item i {
        display: block;
        margin-bottom: 4px;
        font-size: 13px;
    }

    .mama-flow-arrow {
        color: #94a3b8;
        flex-shrink: 0;
    }

    .mama-footer {
        display: flex;
        justify-content: flex-end;
        gap: 8px;
        flex-wrap: wrap;
        padding-top: 5px;
    }

    .mama-btn {
        font-size: 12px;
        font-weight: 700;
        border-radius: 7px;
    }

    .mama-danger-box {
        border: 1px solid #fecaca;
        background: #fff7f7;
        border-radius: 10px;
        padding: 14px;
    }

    .mama-danger-title {
        display: flex;
        align-items: center;
        gap: 8px;
        color: #991b1b;
        font-size: 13px;
        font-weight: 700;
        margin-bottom: 5px;
    }

    .mama-danger-help {
        color: #7f1d1d;
        font-size: 11px;
        line-height: 1.4;
        margin-bottom: 12px;
    }

    .mama-status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        border-radius: 20px;
        padding: 5px 9px;
        font-size: 11px;
        font-weight: 700;
        background: #eef2ff;
        color: #4338ca;
    }

    @media (max-width: 991.98px) {
        .mama-info-grid,
        .mama-rastreabilidade-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .mama-card-body {
            padding: 12px;
        }

        .mama-info-grid,
        .mama-rastreabilidade-grid {
            grid-template-columns: 1fr;
        }

        .mama-paciente-box {
            padding: 12px;
        }

        .mama-footer .btn {
            width: 100%;
        }
    }
</style>

<div class="mama-page">

    {{-- =========================================================
         ALERTAS
    ========================================================== --}}

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" style="font-size:12px;">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" style="font-size:12px;">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" style="font-size:12px;">
            <i class="fas fa-exclamation-triangle mr-1"></i>

            <strong>Verifique os dados informados.</strong>

            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>

            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    {{-- =========================================================
         IDENTIFICAÇÃO DA PACIENTE
    ========================================================== --}}

    <div class="mama-card">

        <div class="mama-card-header">
            <div class="mama-card-title">
                <span class="mama-card-icon">
                    <i class="fas fa-user"></i>
                </span>

                <div>
                    <h3>Identificação da paciente</h3>
                    <span>Dados cadastrais da paciente inserida no protocolo.</span>
                </div>
            </div>

            <span class="mama-status">
                <i class="fas fa-circle"></i>
                Em acompanhamento
            </span>
        </div>

        <div class="mama-card-body">

            <div class="mama-paciente-box">

                <div class="d-flex align-items-center">

                    <div class="mama-paciente-icon mr-3">
                        <i class="fas fa-user"></i>
                    </div>

                    <div class="flex-grow-1">
                        <div class="mama-paciente-nome">
                            {{ $nomePaciente }}
                        </div>

                        <div class="mama-paciente-detalhe">
                            ID da paciente:
                            <strong>{{ $acompanhamento->idpaciente }}</strong>
                        </div>
                    </div>

                </div>

                <div class="mama-info-grid">

                    <div class="mama-info-item">
                        <span class="mama-info-label">
                            Cartão SUS
                        </span>

                        <span class="mama-info-value">
                            {{ $cnsPaciente ?: '-' }}
                        </span>
                    </div>

                    <div class="mama-info-item">
                        <span class="mama-info-label">
                            CPF
                        </span>

                        <span class="mama-info-value">
                            {{ $cpfPaciente ?: '-' }}
                        </span>
                    </div>

                    <div class="mama-info-item">
                        <span class="mama-info-label">
                            Nascimento
                        </span>

                        <span class="mama-info-value">
                            @if($nascimentoPaciente)
                                {{ \Carbon\Carbon::parse($nascimentoPaciente)->format('d/m/Y') }}
                            @else
                                -
                            @endif
                        </span>
                    </div>

                    <div class="mama-info-item">
                        <span class="mama-info-label">
                            Situação
                        </span>

                        <span class="mama-info-value">
                            {{ ucfirst(str_replace('_', ' ', $acompanhamento->situacao ?? 'aguardando_resolucao')) }}
                        </span>
                    </div>

                    <div class="mama-info-item">
                        <span class="mama-info-label">
                            Unidade de referência
                        </span>

                        <span class="mama-info-value">
                            {{ $nomeUnidadeReferencia }}
                        </span>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
         RASTREABILIDADE DA INSERÇÃO
    ========================================================== --}}

    <div class="mama-card">

        <div class="mama-card-header">

            <div class="mama-card-title">

                <span class="mama-card-icon">
                    <i class="fas fa-history"></i>
                </span>

                <div>
                    <h3>Dados da inserção no protocolo</h3>

                    <span>
                        Informações de origem e rastreabilidade do registro.
                    </span>
                </div>

            </div>

        </div>

        <div class="mama-card-body">

            <div class="mama-rastreabilidade">

                <div class="mama-rastreabilidade-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Registro de entrada da paciente
                </div>

                <div class="mama-rastreabilidade-grid">

                    <div class="mama-rastreabilidade-item">
                        <label>
                            <i class="fas fa-user-md mr-1"></i>
                            Médico solicitante
                        </label>

                        <strong>
                            {{ $nomeMedicoSolicitante }}
                        </strong>
                    </div>

                    <div class="mama-rastreabilidade-item">
                        <label>
                            <i class="fas fa-user-check mr-1"></i>
                            Inserido por
                        </label>

                        <strong>
                            {{ $nomeUsuarioInsercao }}
                        </strong>
                    </div>

                    <div class="mama-rastreabilidade-item">
                        <label>
                            <i class="fas fa-hospital mr-1"></i>
                            Unidade
                        </label>

                        <strong>
                            {{ $nomeUnidadeInsercao }}
                        </strong>
                    </div>

                    <div class="mama-rastreabilidade-item">
                        <label>
                            <i class="far fa-calendar-alt mr-1"></i>
                            Data de inserção
                        </label>

                        <strong>
                            {{ $dataInsercaoFormatada }}
                        </strong>
                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- =========================================================
         FLUXO DAS ETAPAS
    ========================================================== --}}

    <div class="mama-card">

        <div class="mama-card-header">

            <div class="mama-card-title">

                <span class="mama-card-icon">
                    <i class="fas fa-route"></i>
                </span>

                <div>
                    <h3>Fluxo do acompanhamento</h3>

                    <span>
                        As datas devem seguir a ordem cronológica do protocolo.
                    </span>
                </div>

            </div>

        </div>

        <div class="mama-card-body">

            <div class="mama-flow">

                <div class="mama-flow-item">
                    <i class="fas fa-file-medical"></i>
                    Inserção
                </div>

                <div class="mama-flow-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="mama-flow-item">
                    <i class="fas fa-file-signature"></i>
                    Solicitação
                </div>

                <div class="mama-flow-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="mama-flow-item">
                    <i class="fas fa-vial"></i>
                    Realização
                </div>

                <div class="mama-flow-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="mama-flow-item">
                    <i class="fas fa-file-medical-alt"></i>
                    Resultado
                </div>

                <div class="mama-flow-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="mama-flow-item">
                    <i class="fas fa-user-md"></i>
                    Mastologia
                </div>

                <div class="mama-flow-arrow">
                    <i class="fas fa-chevron-right"></i>
                </div>

                <div class="mama-flow-item">
                    <i class="fas fa-hospital-user"></i>
                    Oncologia
                </div>

            </div>

            <div class="alert alert-info mb-0" style="font-size:11px;">
                <i class="fas fa-info-circle mr-1"></i>

                <strong>Regra de datas:</strong>
                datas futuras são permitidas. Nenhuma etapa poderá possuir data anterior
                à data de inserção no protocolo e, quando a etapa anterior estiver
                preenchida, a próxima também não poderá ser anterior a ela.
                A sequência é: inserção → solicitação → realização → resultado →
                Mastologia → Oncologia.
            </div>

        </div>

    </div>

    {{-- =========================================================
         FORMULÁRIO DE ACOMPANHAMENTO
    ========================================================== --}}

    <form
        method="POST"
        action="{{ route('protocolos.mama.acompanhamento.salvar', $acompanhamento) }}"
        id="formAcompanhamentoMama"
    >

        @csrf
        @method('PUT')

        {{-- =====================================================
             BIÓPSIA
        ====================================================== --}}

        <div class="mama-card">

            <div class="mama-card-header">

                <div class="mama-card-title">

                    <span class="mama-card-icon">
                        <i class="fas fa-microscope"></i>
                    </span>

                    <div>
                        <h3>Investigação / Biópsia</h3>

                        <span>
                            Registro das etapas de solicitação, realização e resultado.
                        </span>
                    </div>

                </div>

            </div>

            <div class="mama-card-body">

                <div class="mama-section">

                    <div class="mama-section-title">

                        <span class="icon">
                            <i class="fas fa-vials"></i>
                        </span>

                        <div>
                            <strong>Exame</strong>
                            <small>Selecione o tipo de procedimento realizado.</small>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="exames">
                                    <i class="fas fa-vial mr-1"></i>
                                    Exames
                                </label>

                                <select
                                    name="exames"
                                    id="exames"
                                    class="form-control mama-select"
                                >
                                    <option value="">
                                        Selecione...
                                    </option>

                                    <option
                                        value="CORE"
                                        {{ old('exames', $acompanhamento->exames) === 'CORE' ? 'selected' : '' }}
                                    >
                                        CORE
                                    </option>

                                    <option
                                        value="PAAF"
                                        {{ old('exames', $acompanhamento->exames) === 'PAAF' ? 'selected' : '' }}
                                    >
                                        PAAF
                                    </option>
                                </select>

                            </div>

                        </div>

                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="mamografia_birads">
                                    <i class="fas fa-images mr-1"></i>
                                    Mamografia BI-RADS
                                </label>

                                <select
                                    name="mamografia_birads"
                                    id="mamografia_birads"
                                    class="form-control mama-select"
                                >
                                    <option value="">
                                        Selecione...
                                    </option>

                                    @for($i = 0; $i <= 6; $i++)
                                        <option
                                            value="{{ $i }}"
                                            {{ old('mamografia_birads', $acompanhamento->mamografia_birads) == (string) $i ? 'selected' : '' }}
                                        >
                                            {{ $i }}
                                        </option>
                                    @endfor

                                </select>

                            </div>

                        </div>

                    </div>

                </div>

                <div class="mama-section">

                    <div class="mama-section-title">

                        <span class="icon">
                            <i class="fas fa-calendar-plus"></i>
                        </span>

                        <div>
                            <strong>Datas da biópsia</strong>

                            <small>
                                A sequência começa pela data de inserção:
                                {{ $dataInsercaoFormatada }}
                            </small>
                            <small id="ajudaDatasBiopsia" style="color:#b45309;">
                                Preencha Exames e Mamografia BI-RADS para liberar as datas da biópsia.
                            </small>
                        </div>

                    </div>

                    <div class="row">

                        {{-- SOLICITAÇÃO --}}
                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="data_solicitacao_biopsia">
                                    <i class="far fa-calendar-alt mr-1"></i>
                                    Data solicitação da biópsia
                                </label>

                                <input
                                    type="date"
                                    name="data_solicitacao_biopsia"
                                    id="data_solicitacao_biopsia"
                                    class="form-control mama-input"
                                    value="{{ old('data_solicitacao_biopsia', $dataSolicitacao) }}"
                                    min="{{ $dataInsercao }}"
                                    disabled
                                >

                                <small class="mama-help">
                                    Pode ser futura, mas não pode ser anterior à data de inserção.
                                </small>

                            </div>

                        </div>

                        {{-- REALIZAÇÃO --}}
                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="data_realizacao_biopsia">
                                    <i class="far fa-calendar-check mr-1"></i>
                                    Data realização da biópsia
                                </label>

                                <input
                                    type="date"
                                    name="data_realizacao_biopsia"
                                    id="data_realizacao_biopsia"
                                    class="form-control mama-input"
                                    value="{{ old('data_realizacao_biopsia', $dataRealizacao) }}"
                                    min="{{ $dataSolicitacao ?: $dataInsercao }}"
                                    disabled
                                >

                                <small class="mama-help">
                                    Pode ser futura, mas não pode ser anterior à solicitação.
                                </small>

                            </div>

                        </div>

                        {{-- TEMPO --}}
                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="tempo_realizacao_biopsia">
                                    <i class="fas fa-clock mr-1"></i>
                                    Tempo para realização
                                </label>

                                <input
                                    type="text"
                                    id="tempo_realizacao_biopsia"
                                    class="form-control mama-input mama-auto"
                                    value="{{ $acompanhamento->tempo_realizacao_biopsia !== null ? $acompanhamento->tempo_realizacao_biopsia . ' dia(s)' : '' }}"
                                    readonly
                                >

                                <small class="mama-help">
                                    Calculado automaticamente.
                                </small>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- RESULTADO --}}
                <div class="mama-section">

                    <div class="mama-section-title">

                        <span class="icon">
                            <i class="fas fa-file-medical-alt"></i>
                        </span>

                        <div>
                            <strong>Resultado da biópsia</strong>

                            <small>
                                Preencha as datas de solicitação e realização da biópsia para liberar esta etapa.
                            </small>

                            <small
                                id="ajudaResultadoBiopsia"
                                class="text-warning d-block mt-1"
                                style="font-size:10px;"
                            >
                                <i class="fas fa-lock mr-1"></i>
                                A etapa está bloqueada até que as duas datas da biópsia sejam preenchidas.
                            </small>
                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="data_resultado_biopsia">
                                    <i class="far fa-calendar-check mr-1"></i>
                                    Data do resultado da biópsia
                                </label>

                                <input
                                    type="date"
                                    name="data_resultado_biopsia"
                                    id="data_resultado_biopsia"
                                    class="form-control mama-input"
                                    value="{{ old('data_resultado_biopsia', $dataResultado) }}"
                                    min="{{ $dataRealizacao ?: $dataInsercao }}"
                                >

                                <small class="mama-help">
                                    Pode ser futura, mas não pode ser anterior à realização da biópsia.
                                </small>

                            </div>

                        </div>

                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="tempo_recebimento_resultado">
                                    <i class="fas fa-clock mr-1"></i>
                                    Tempo recebimento do resultado
                                </label>

                                <input
                                    type="text"
                                    id="tempo_recebimento_resultado"
                                    class="form-control mama-input mama-auto"
                                    value="{{ $acompanhamento->tempo_recebimento_resultado !== null ? $acompanhamento->tempo_recebimento_resultado . ' dia(s)' : '' }}"
                                    readonly
                                >

                                <small class="mama-help">
                                    Calculado automaticamente.
                                </small>

                            </div>

                        </div>

                        <div class="col-12 col-md-4">

                            <div class="form-group mama-form-group">

                                <label for="status">
                                    <i class="fas fa-diagnoses mr-1"></i>
                                    Status
                                </label>

                                <select
                                    name="status"
                                    id="status"
                                    class="form-control mama-select"
                                >
                                    <option value="">
                                        Selecione...
                                    </option>

                                    <option
                                        value="POSITIVO"
                                        {{ old('status', $acompanhamento->status) === 'POSITIVO' ? 'selected' : '' }}
                                    >
                                        POSITIVO
                                    </option>

                                    <option
                                        value="NEGATIVO"
                                        {{ old('status', $acompanhamento->status) === 'NEGATIVO' ? 'selected' : '' }}
                                    >
                                        NEGATIVO
                                    </option>

                                    <option
                                        value="INCONCLUSIVO"
                                        {{ old('status', $acompanhamento->status) === 'INCONCLUSIVO' ? 'selected' : '' }}
                                    >
                                        INCONCLUSIVO
                                    </option>

                                </select>

                            </div>

                        </div>

                        <div class="col-12">

                            <div class="form-group mama-form-group">

                                <label for="descrever_resultado">
                                    <i class="fas fa-align-left mr-1"></i>
                                    Descrever resultado
                                </label>

                                <textarea
                                    name="descrever_resultado"
                                    id="descrever_resultado"
                                    rows="3"
                                    class="form-control mama-textarea"
                                    placeholder="Descreva o resultado da biópsia..."
                                >{{ old('descrever_resultado', '') }}</textarea>

                            </div>

                        </div>



                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
             HISTÓRICO DOS RESULTADOS DA BIÓPSIA
        ====================================================== --}}

        @php
            $historicoResultadosBiopsia = $acompanhamento->resultadosBiopsia
                ->sortByDesc(function ($resultado) {
                    return [
                        optional($resultado->data_resultado)->format('Y-m-d') ?? '',
                        $resultado->id,
                    ];
                });

            $usuariosResultadosBiopsia = $historicoResultadosBiopsia
                ->pluck('usuarios_id')
                ->filter()
                ->unique()
                ->values();

            $nomesUsuariosResultadosBiopsia = $usuariosResultadosBiopsia->isEmpty()
                ? collect()
                : \Illuminate\Support\Facades\DB::table('usuarios')
                    ->whereIn('id', $usuariosResultadosBiopsia)
                    ->pluck('nome', 'id');
        @endphp

        <div class="mama-card">

            <div class="mama-card-header">

                <div class="mama-card-title">

                    <span class="mama-card-icon">
                        <i class="fas fa-history"></i>
                    </span>

                    <div>
                        <h3>Histórico dos resultados da biópsia</h3>

                        <span>
                            Resultados registrados anteriormente para esta paciente.
                        </span>
                    </div>

                </div>

            </div>

            <div class="mama-card-body">

                @if($historicoResultadosBiopsia->isEmpty())

                    <div class="alert alert-light mb-0" style="font-size:11px;">
                        <i class="fas fa-info-circle mr-1"></i>
                        Nenhum resultado histórico registrado até o momento.
                    </div>

                @else

                    <div class="table-responsive">
                        <table class="table table-sm table-bordered mb-0" style="font-size:12px;">
                            <thead>
                                <tr>
                                    <th>Data</th>
                                    <th>Status</th>
                                    <th>Descrição</th>
                                    <th>Tempo</th>
                                    <th>Registrado por</th>
                                </tr>
                            </thead>

                            <tbody>
                                @foreach($historicoResultadosBiopsia as $resultado)
                                    <tr>
                                        <td style="white-space:nowrap;">
                                            {{ $resultado->data_resultado
                                                ? \Carbon\Carbon::parse($resultado->data_resultado)->format('d/m/Y')
                                                : '-' }}
                                        </td>

                                        <td style="white-space:nowrap;">
                                            @if($resultado->status === 'POSITIVO')
                                                <span class="badge badge-danger">POSITIVO</span>
                                            @elseif($resultado->status === 'NEGATIVO')
                                                <span class="badge badge-success">NEGATIVO</span>
                                            @elseif($resultado->status === 'INCONCLUSIVO')
                                                <span class="badge badge-warning">INCONCLUSIVO</span>
                                            @else
                                                <span class="badge badge-secondary">
                                                    {{ $resultado->status ?: '-' }}
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $resultado->descrever_resultado ?: '-' }}
                                        </td>

                                        <td style="white-space:nowrap;">
                                            {{ $resultado->tempo_recebimento_resultado !== null
                                                ? $resultado->tempo_recebimento_resultado . ' dia(s)'
                                                : '-' }}
                                        </td>

                                        <td>
                                            {{ $resultado->usuarios_id
                                                ? ($nomesUsuariosResultadosBiopsia[$resultado->usuarios_id] ?? 'Usuário #' . $resultado->usuarios_id)
                                                : '-' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                @endif

            </div>

        </div>

        {{-- =====================================================
             MASTOLOGIA
        ====================================================== --}}

        <div class="mama-card">

            <div class="mama-card-header">

                <div class="mama-card-title">

                    <span class="mama-card-icon">
                        <i class="fas fa-user-md"></i>
                    </span>

                    <div>
                        <h3>Consulta com Mastologia</h3>

                        <span>
                            A consulta deve ocorrer após o resultado da biópsia.
                        </span>
                        <small
                            id="ajudaMastologiaPositivo"
                            class="text-warning d-block mt-1"
                            style="font-size:10px;"
                        >
                            <i class="fas fa-lock mr-1"></i>
                            Esta etapa será liberada somente quando o resultado da biópsia for POSITIVO ou NEGATIVO.
                        </small>
                    </div>

                </div>

            </div>

            <div class="mama-card-body">

                <div class="row">

                    <div class="col-12 col-md-4">

                        <div class="form-group mama-form-group">

                            <label for="data_consulta_masto">
                                <i class="far fa-calendar-alt mr-1"></i>
                                Data da consulta Mastologia
                            </label>

                            <input
                                type="date"
                                name="data_consulta_masto"
                                id="data_consulta_masto"
                                class="form-control mama-input"
                                value="{{ old('data_consulta_masto', $dataMasto) }}"
                                min="{{ $dataResultado ?: $dataInsercao }}"
                                
                            >

                            <small class="mama-help">
                                Pode ser futura, mas não pode ser anterior ao resultado da biópsia.
                            </small>

                        </div>

                    </div>

                    <div class="col-12 col-md-4">

                        <div class="form-group mama-form-group">

                            <label for="tempo_resultado_masto">
                                <i class="fas fa-clock mr-1"></i>
                                Tempo resultado / Mastologia
                            </label>

                            <input
                                type="text"
                                id="tempo_resultado_masto"
                                class="form-control mama-input mama-auto"
                                value="{{ $acompanhamento->tempo_resultado_masto !== null ? $acompanhamento->tempo_resultado_masto . ' dia(s)' : '' }}"
                                readonly
                            >

                            <small class="mama-help">
                                Calculado automaticamente.
                            </small>

                        </div>

                    </div>

                    <div class="col-12 col-md-4">

                        <div class="form-group mama-form-group">

                            <label for="situacao">
                                <i class="fas fa-flag mr-1"></i>
                                Situação
                            </label>

                            <select
                                name="situacao"
                                id="situacao"
                                class="form-control mama-select"
                            >
                                <option value="">
                                    Selecione...
                                </option>

                                <option
                                    value="resolvido"
                                    {{ old('situacao', $acompanhamento->situacao) === 'resolvido' ? 'selected' : '' }}
                                >
                                    Resolvido
                                </option>

                                <option
                                    value="exame_alterado_cancer"
                                    {{ old('situacao', $acompanhamento->situacao) === 'exame_alterado_cancer' ? 'selected' : '' }}
                                >
                                    Exame alterado / Câncer
                                </option>

                                <option
                                    value="acompanhamento_mastologista"
                                    {{ old('situacao', $acompanhamento->situacao) === 'acompanhamento_mastologista' ? 'selected' : '' }}
                                >
                                    Acompanhamento com Mastologista
                                </option>

                            </select>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
             ONCOLOGIA
        ====================================================== --}}

        <div class="mama-card">

            <div class="mama-card-header">

                <div class="mama-card-title">

                    <span class="mama-card-icon">
                        <i class="fas fa-hospital-user"></i>
                    </span>

                    <div>
                        <h3>Oncologia / Serviço Terciário</h3>

                        <span>
                            Informações do encaminhamento e agendamento para Oncologia.
                        </span>
                    </div>

                </div>

            </div>

            <div class="mama-card-body">

                <div class="row">

                    <input
                        type="hidden"
                        name="encaminhado_onco"
                        id="encaminhado_onco"
                        value="sim"
                    >

                    <div class="col-12 col-md-4">

                        <div class="form-group mama-form-group">

                            <label for="data_consulta_oncologista">
                                <i class="far fa-calendar-alt mr-1"></i>
                                Data da consulta com Oncologista
                            </label>

                            <input
                                type="date"
                                name="data_consulta_oncologista"
                                id="data_consulta_oncologista"
                                class="form-control mama-input"
                                value="{{ old('data_consulta_oncologista', $dataOnco) }}"
                                min="{{ $dataMasto ?: $dataInsercao }}"
                                
                            >

                            <small class="mama-help">
                                Pode ser futura, mas não pode ser anterior à consulta de Mastologia.
                            </small>

                        </div>

                    </div>

                    <div class="col-12 col-md-4">

                        <div class="form-group mama-form-group">

                            <label for="tempo_consulta_oncologista">
                                <i class="fas fa-clock mr-1"></i>
                                Tempo até Oncologia
                            </label>

                            <input
                                type="text"
                                id="tempo_consulta_oncologista"
                                class="form-control mama-input mama-auto"
                                value="{{ $acompanhamento->tempo_consulta_oncologista !== null ? $acompanhamento->tempo_consulta_oncologista . ' dia(s)' : '' }}"
                                readonly
                            >

                            <small class="mama-help">
                                Calculado automaticamente.
                            </small>

                        </div>

                    </div>

                    <div class="col-12">

                        <div class="form-group mama-form-group">

                            <label for="local_agendamento_onco">
                                <i class="fas fa-map-marker-alt mr-1"></i>
                                Local de agendamento para serviço terciário / Oncologia
                            </label>

                            <textarea
                                name="local_agendamento_onco"
                                id="local_agendamento_onco"
                                rows="2"
                                class="form-control mama-textarea"
                                placeholder="Informe o local do serviço terciário / Oncologia..."
                            >{{ old('local_agendamento_onco', $acompanhamento->local_agendamento_onco) }}</textarea>

                            <small class="mama-help">
                                A unidade deve informar o local antes da alta por Oncologia.
                            </small>

                        </div>

                    </div>

                </div>

            </div>

        </div>

        {{-- =====================================================
             BOTÕES
        ====================================================== --}}

        <div class="mama-card">

            <div class="mama-card-body">

                <div class="mama-footer">

                    @if(
                        $acompanhamento->status === 'POSITIVO'
                        && $acompanhamento->encaminhado_onco === 'sim'
                        && !empty($acompanhamento->data_consulta_oncologista)
                        && !empty(trim((string) $acompanhamento->local_agendamento_onco))
                    )

                        <button
                            type="button"
                            class="btn btn-success mama-btn"
                            id="btnAltaOncologia"
                        >
                            <i class="fas fa-check-circle mr-1"></i>
                            Dar alta por Oncologia
                        </button>

                    @endif

                    <button
                        type="submit"
                        class="btn btn-primary mama-btn"
                        id="btnSalvarAcompanhamento"
                    >
                        <i class="fas fa-save mr-1"></i>
                        Salvar acompanhamento
                    </button>

                </div>

            </div>

        </div>

    </form>

    {{-- =========================================================
         INATIVAÇÃO
    ========================================================== --}}

    <div class="mama-card">

        <div class="mama-card-header">

            <div class="mama-card-title">

                <span
                    class="mama-card-icon"
                    style="background:#fef2f2;color:#dc2626;"
                >
                    <i class="fas fa-user-slash"></i>
                </span>

                <div>
                    <h3>Inativação do protocolo</h3>

                    <span>
                        Utilize somente quando a paciente não deverá mais permanecer no acompanhamento.
                    </span>
                </div>

            </div>

        </div>

        <div class="mama-card-body">

            <div class="mama-danger-box">

                <div class="mama-danger-title">
                    <i class="fas fa-exclamation-triangle"></i>
                    Inativar paciente
                </div>

                <div class="mama-danger-help">
                    A inativação encerra o acompanhamento ativo desta paciente.
                    Selecione obrigatoriamente o motivo antes de confirmar.
                </div>

                <form
                    method="POST"
                    action="{{ route('protocolos.mama.acompanhamento.inativar', $acompanhamento) }}"
                    id="formInativarMama"
                >

                    @csrf
                    @method('PUT')

                    <div class="row align-items-end">

                        <div class="col-12 col-md-7">

                            <div class="form-group mb-md-0">

                                <label
                                    for="motivo_inativacao"
                                    style="font-size:12px;font-weight:700;"
                                >
                                    Motivo da inativação
                                </label>

                                <select
                                    name="motivo_inativacao"
                                    id="motivo_inativacao"
                                    class="form-control mama-select"
                                >
                                    <option value="">
                                        Selecione o motivo...
                                    </option>

                                    <option value="obito">
                                        Óbito
                                    </option>

                                    <option value="desistencia">
                                        Desistência
                                    </option>

                                    <option value="cadastro_equivocado">
                                        Cadastro equivocado
                                    </option>

                                    <option value="mudanca_municipio">
                                        Mudança de município
                                    </option>

                                    <option value="outros">
                                        Outros
                                    </option>

                                </select>

                            </div>

                        </div>

                        <div class="col-12 mt-3">

                            <div class="form-group mb-0">

                                <label
                                    for="observacao_inativacao"
                                    style="font-size:12px;font-weight:700;"
                                >
                                    Observação
                                </label>

                                <textarea
                                    name="observacao_inativacao"
                                    id="observacao_inativacao"
                                    rows="3"
                                    class="form-control mama-textarea"
                                    maxlength="5000"
                                    placeholder="Informe uma observação sobre a inativação..."
                                >{{ old('observacao_inativacao') }}</textarea>

                                <small
                                    id="ajudaObservacaoInativacao"
                                    class="mama-help"
                                >
                                    Para o motivo <strong>Outros</strong>, a observação é obrigatória e deve possuir no mínimo 10 caracteres.
                                </small>

                                <small
                                    id="contadorObservacaoInativacao"
                                    class="mama-help"
                                >
                                    0 / 5000
                                </small>

                            </div>

                        </div>

                        <div class="col-12 mt-3">

                            <button
                                type="button"
                                class="btn btn-danger mama-btn btn-block"
                                id="btnInativarPaciente"
                            >
                                <i class="fas fa-user-slash mr-1"></i>
                                Inativar paciente
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {

    // =========================================================
    // REFERÊNCIAS
    // =========================================================

    const formAcompanhamento = $('#formAcompanhamentoMama');

    @if(session('success'))
        Swal.fire({
            icon: 'success',
            title: 'Salvo com sucesso!',
            text: @json(session('success')),
            confirmButtonText: 'OK'
        });
    @endif

    const formInativar = $('#formInativarMama');

    const dataInsercao = @json($dataInsercao);

    const nomePaciente = @json($nomePaciente);

    // =========================================================
    // FUNÇÕES
    // =========================================================

    function valorData(id) {

        const valor = $('#' + id).val();

        return valor ? valor : null;
    }

    function calcularDias(dataInicial, dataFinal) {

        if (!dataInicial || !dataFinal) {
            return '';
        }

        const inicio = new Date(dataInicial + 'T00:00:00');
        const fim = new Date(dataFinal + 'T00:00:00');

        if (
            Number.isNaN(inicio.getTime())
            || Number.isNaN(fim.getTime())
        ) {
            return '';
        }

        const diferenca = Math.floor(
            (fim - inicio) / (1000 * 60 * 60 * 24)
        );

        if (diferenca < 0) {
            return '';
        }

        return diferenca + ' dia(s)';
    }

    function atualizarTempos() {

        const solicitacao = valorData('data_solicitacao_biopsia');

        const realizacao = valorData('data_realizacao_biopsia');

        const resultado = valorData('data_resultado_biopsia');

        const masto = valorData('data_consulta_masto');

        const onco = valorData('data_consulta_oncologista');

        $('#tempo_realizacao_biopsia').val(
            calcularDias(solicitacao, realizacao)
        );

        $('#tempo_recebimento_resultado').val(
            calcularDias(realizacao, resultado)
        );

        $('#tempo_resultado_masto').val(
            calcularDias(resultado, masto)
        );

        $('#tempo_consulta_oncologista').val(
            calcularDias(masto, onco)
        );
    }

    function atualizarAcessoDatasBiopsia() {

        const exames = $('#exames').val();

        const birads = $('#mamografia_birads').val();

        const liberar = Boolean(exames && birads !== '');

        $('#data_solicitacao_biopsia').prop('disabled', !liberar);
        $('#data_realizacao_biopsia').prop('disabled', !liberar);

        $('#ajudaDatasBiopsia').toggle(!liberar);
    }

    function atualizarAcessoResultadoBiopsia() {

        const solicitacao = $('#data_solicitacao_biopsia').val();

        const realizacao = $('#data_realizacao_biopsia').val();

        const liberar = Boolean(solicitacao && realizacao);

        $('#data_resultado_biopsia').prop('disabled', !liberar);
        $('#status').prop('disabled', !liberar);
        $('#descrever_resultado').prop('disabled', !liberar);

        $('#ajudaResultadoBiopsia').toggle(!liberar);
    }

    function atualizarAcessoResultadoPositivo() {

        const statusResultado = $('#status').val();

        const liberar = (
            statusResultado === 'POSITIVO'
            || statusResultado === 'NEGATIVO'
        );

        $('#data_consulta_masto').prop('disabled', !liberar);
        $('#situacao').prop('disabled', !liberar);

        $('#ajudaMastologiaPositivo').toggle(!liberar);

        atualizarAcessoOncologia();
    }

    function atualizarAcessoOncologia() {

        const situacao = $('#situacao').val();

        const liberar =
            $('#status').val() === 'POSITIVO'
            && (
                situacao === 'exame_alterado_cancer'
                || situacao === 'acompanhamento_mastologista'
            );

        $('#data_consulta_oncologista').prop('disabled', !liberar);
        $('#local_agendamento_onco').prop('disabled', !liberar);
    }

    function atualizarMinimos() {

        const solicitacao = valorData('data_solicitacao_biopsia');

        const realizacao = valorData('data_realizacao_biopsia');

        const resultado = valorData('data_resultado_biopsia');

        const masto = valorData('data_consulta_masto');

        $('#data_solicitacao_biopsia').attr(
            'min',
            dataInsercao || ''
        );

        $('#data_realizacao_biopsia').attr(
            'min',
            solicitacao || dataInsercao || ''
        );

        $('#data_resultado_biopsia').attr(
            'min',
            realizacao || dataInsercao || ''
        );

        $('#data_consulta_masto').attr(
            'min',
            resultado || dataInsercao || ''
        );

        $('#data_consulta_oncologista').attr(
            'min',
            masto || dataInsercao || ''
        );
    }

    function validarSequenciaDatas() {

        const solicitacao = valorData('data_solicitacao_biopsia');

        const realizacao = valorData('data_realizacao_biopsia');

        const resultado = valorData('data_resultado_biopsia');

        const masto = valorData('data_consulta_masto');

        const onco = valorData('data_consulta_oncologista');

        if (
            solicitacao
            && dataInsercao
            && solicitacao < dataInsercao
        ) {
            return 'A data da solicitação da biópsia não pode ser anterior à data de inserção no protocolo.';
        }

        if (
            realizacao
            && solicitacao
            && realizacao < solicitacao
        ) {
            return 'A data de realização da biópsia não pode ser anterior à data de solicitação.';
        }

        if (
            resultado
            && realizacao
            && resultado < realizacao
        ) {
            return 'A data do resultado da biópsia não pode ser anterior à data de realização.';
        }

        if (
            masto
            && resultado
            && masto < resultado
        ) {
            return 'A data da consulta com Mastologia não pode ser anterior à data do resultado da biópsia.';
        }

        if (
            onco
            && masto
            && onco < masto
        ) {
            return 'A data da consulta com Oncologia não pode ser anterior à consulta com Mastologia.';
        }

        return null;
    }

    // =========================================================
    // ALTERAÇÃO DAS DATAS
    // =========================================================

    $('#data_solicitacao_biopsia').on('change', function () {

        const solicitacao = $(this).val();

        const realizacao = $('#data_realizacao_biopsia').val();

        if (
            solicitacao
            && realizacao
            && realizacao < solicitacao
        ) {
            $('#data_realizacao_biopsia').val('');
            $('#data_resultado_biopsia').val('');
            $('#data_consulta_masto').val('');
            $('#data_consulta_oncologista').val('');

            Swal.fire({
                icon: 'warning',
                title: 'Sequência de datas',
                text: 'A alteração da solicitação tornou as etapas seguintes incompatíveis. As datas posteriores foram limpas para respeitar o fluxo.',
                confirmButtonText: 'Entendi'
            });
        }

        atualizarAcessoResultadoBiopsia();
        atualizarMinimos();
        atualizarTempos();
    });

    $('#data_realizacao_biopsia').on('change', function () {

        const realizacao = $(this).val();

        const resultado = $('#data_resultado_biopsia').val();

        if (
            realizacao
            && resultado
            && resultado < realizacao
        ) {
            $('#data_resultado_biopsia').val('');
            $('#data_consulta_masto').val('');
            $('#data_consulta_oncologista').val('');

            Swal.fire({
                icon: 'warning',
                title: 'Sequência de datas',
                text: 'A alteração da realização tornou as etapas seguintes incompatíveis. As datas posteriores foram limpas para respeitar o fluxo.',
                confirmButtonText: 'Entendi'
            });
        }

        atualizarAcessoResultadoBiopsia();
        atualizarMinimos();
        atualizarTempos();
    });

    $('#data_resultado_biopsia').on('change', function () {

        const resultado = $(this).val();

        const masto = $('#data_consulta_masto').val();

        if (
            resultado
            && masto
            && masto < resultado
        ) {
            $('#data_consulta_masto').val('');
            $('#data_consulta_oncologista').val('');

            Swal.fire({
                icon: 'warning',
                title: 'Sequência de datas',
                text: 'A alteração do resultado tornou as etapas seguintes incompatíveis. As datas posteriores foram limpas para respeitar o fluxo.',
                confirmButtonText: 'Entendi'
            });
        }

        atualizarMinimos();
        atualizarTempos();
    });

    $('#data_consulta_masto').on('change', function () {

        const masto = $(this).val();

        const onco = $('#data_consulta_oncologista').val();

        if (
            masto
            && onco
            && onco < masto
        ) {
            $('#data_consulta_oncologista').val('');

            Swal.fire({
                icon: 'warning',
                title: 'Sequência de datas',
                text: 'A consulta de Oncologia não pode ocorrer antes da Mastologia. A data de Oncologia foi limpa.',
                confirmButtonText: 'Entendi'
            });
        }

        atualizarMinimos();
        atualizarTempos();
    });

    $('#data_consulta_oncologista').on('change', function () {

        atualizarMinimos();
        atualizarTempos();
    });

    // =========================================================
    // LIBERAÇÃO DAS DATAS DA BIÓPSIA
    // =========================================================

    $('#exames, #mamografia_birads').on('change', function () {
        atualizarAcessoDatasBiopsia();
    });

    $('#status').on('change', function () {
        atualizarAcessoResultadoPositivo();
    });

    $('#situacao').on('change', function () {
        atualizarAcessoOncologia();
    });

    // =========================================================
    // INICIALIZAÇÃO
    // =========================================================

    atualizarAcessoDatasBiopsia();
    atualizarAcessoResultadoBiopsia();
    atualizarAcessoResultadoPositivo();
    atualizarMinimos();
    atualizarTempos();

    // =========================================================
    // SALVAR
    // =========================================================

    formAcompanhamento.on('submit', function (event) {

        event.preventDefault();

        const exames = $('#exames').val();
        const birads = $('#mamografia_birads').val();
        const solicitacao = $('#data_solicitacao_biopsia').val();
        const realizacao = $('#data_realizacao_biopsia').val();

        if ((solicitacao || realizacao) && (!exames || birads === '')) {

            Swal.fire({
                icon: 'warning',
                title: 'Preenchimento obrigatório',
                text: 'Para informar as datas da biópsia, preencha primeiro Exames e Mamografia BI-RADS.',
                confirmButtonText: 'Entendi'
            });

            return false;
        }

        const erroDatas = validarSequenciaDatas();

        if (erroDatas) {

            Swal.fire({
                icon: 'warning',
                title: 'Data inválida',
                text: erroDatas,
                confirmButtonText: 'Corrigir'
            });

            return false;
        }

        let mensagemSalvar =
            '<p style="margin-bottom:6px;">Confirme a atualização do acompanhamento da paciente:</p>' +
            '<strong>' +
                $('<div>').text(nomePaciente).html() +
            '</strong>';

        if ($('#situacao').val() === 'resolvido') {
            mensagemSalvar +=
                '<div style="margin-top:12px;padding:9px 10px;background:#ecfdf5;border:1px solid #a7f3d0;border-radius:7px;color:#065f46;">' +
                    '<i class="fas fa-check-circle mr-1"></i>' +
                    '<strong>Atenção:</strong> a situação foi marcada como RESOLVIDO. Ao salvar, a paciente receberá alta e sairá do acompanhamento.' +
                '</div>';
        }

        if ($('#situacao').val() === 'acompanhamento_mastologista') {
            mensagemSalvar +=
                '<div style="margin-top:12px;padding:9px 10px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:7px;color:#1e40af;">' +
                    '<i class="fas fa-user-md mr-1"></i>' +
                    '<strong>Atenção:</strong> a situação foi definida como ACOMPANHAMENTO COM MASTOLOGISTA. Ao salvar, a paciente receberá alta e sairá do acompanhamento. Ela não será encaminhada para a fila do Assistente Social.' +
                '</div>';
        }

        const dataOncologia = $('#data_consulta_oncologista').val();
        const localOncologia = $.trim($('#local_agendamento_onco').val());

        if (dataOncologia && localOncologia !== '') {
            mensagemSalvar +=
                '<div style="margin-top:12px;padding:9px 10px;background:#eff6ff;border:1px solid #bfdbfe;border-radius:7px;color:#1e40af;">' +
                    '<i class="fas fa-hospital-user mr-1"></i>' +
                    '<strong>Atenção:</strong> a data da consulta e o local de Oncologia estão preenchidos. Ao salvar, a paciente receberá alta por Oncologia e sairá do acompanhamento.' +
                '</div>';
        }

        Swal.fire({
            icon: 'question',
            title: 'Salvar acompanhamento?',
            html:
                '<div style="font-size:12px;text-align:left;">' +
                    mensagemSalvar +
                '</div>',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-save mr-1"></i> Salvar',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (result) {

            if (result.isConfirmed) {

                formAcompanhamento.off('submit');

                formAcompanhamento[0].submit();
            }

        });

        return false;
    });

    // =========================================================
    // ALTA POR ONCOLOGIA
    // =========================================================

    $('#btnAltaOncologia').on('click', function () {

        Swal.fire({
            icon: 'question',
            title: 'Confirmar alta?',
            html:
                '<div style="font-size:12px;text-align:left;">' +
                    '<p style="margin-bottom:6px;">A paciente:</p>' +
                    '<strong>' +
                        $('<div>').text(nomePaciente).html() +
                    '</strong>' +
                    '<p style="margin-top:10px;margin-bottom:0;">' +
                        'receberá alta do acompanhamento por encaminhamento para Oncologia.' +
                    '</p>' +
                '</div>',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-check-circle mr-1"></i> Confirmar alta',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (result) {

            if (!result.isConfirmed) {
                return;
            }

            const form = $('<form>', {
                method: 'POST',
                action: @json(route(
                    'protocolos.mama.acompanhamento.alta',
                    $acompanhamento
                ))
            });

            form.append(
                $('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: @json(csrf_token())
                })
            );

            form.append(
                $('<input>', {
                    type: 'hidden',
                    name: '_method',
                    value: 'PUT'
                })
            );

            $('body').append(form);

            form[0].submit();
        });
    });

    // =========================================================
    // INATIVAR PACIENTE
    // =========================================================

    function atualizarObservacaoInativacao() {

        const motivo = $('#motivo_inativacao').val();
        const observacao = $('#observacao_inativacao').val() || '';

        $('#contadorObservacaoInativacao').text(
            observacao.length + ' / 5000'
        );

        if (motivo === 'outros') {
            $('#ajudaObservacaoInativacao').html(
                'Para o motivo <strong>Outros</strong>, a observação é obrigatória e deve possuir no mínimo 10 caracteres.'
            );
        } else {
            $('#ajudaObservacaoInativacao').text(
                'A observação é opcional para os demais motivos.'
            );
        }
    }

    $('#motivo_inativacao, #observacao_inativacao').on(
        'change keyup input',
        atualizarObservacaoInativacao
    );

    atualizarObservacaoInativacao();

    $('#btnInativarPaciente').on('click', function () {

        const motivo = $('#motivo_inativacao').val();

        const textoMotivo = {
            'obito': 'Óbito',
            'desistencia': 'Desistência',
            'cadastro_equivocado': 'Cadastro equivocado',
            'mudanca_municipio': 'Mudança de município',
            'outros': 'Outros'
        };

        const observacao = $.trim($('#observacao_inativacao').val());

        if (!motivo) {

            Swal.fire({
                icon: 'warning',
                title: 'Selecione o motivo',
                text: 'Informe o motivo da inativação antes de continuar.',
                confirmButtonText: 'Entendi'
            });

            $('#motivo_inativacao').focus();

            return;
        }

        if (motivo === 'outros' && observacao.length < 10) {

            Swal.fire({
                icon: 'warning',
                title: 'Observação obrigatória',
                text: 'Para o motivo Outros, informe uma observação com no mínimo 10 caracteres.',
                confirmButtonText: 'Entendi'
            });

            $('#observacao_inativacao').focus();

            return;
        }

        Swal.fire({
            icon: 'warning',
            title: 'Inativar paciente?',
            html:
                '<div style="font-size:12px;text-align:left;">' +

                    '<div style="margin-bottom:8px;">' +
                        '<strong>Paciente:</strong><br>' +
                        $('<div>').text(nomePaciente).html() +
                    '</div>' +

                    '<div style="margin-bottom:8px;">' +
                        '<strong>Motivo:</strong><br>' +
                        $('<div>').text(textoMotivo[motivo]).html() +
                    '</div>' +

                    '<div style="color:#991b1b;">' +
                        '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                        'A paciente deixará de aparecer entre os acompanhamentos ativos.' +
                    '</div>' +

                '</div>',
            showCancelButton: true,
            confirmButtonText: '<i class="fas fa-user-slash mr-1"></i> Confirmar inativação',
            cancelButtonText: 'Cancelar',
            reverseButtons: true
        }).then(function (result) {

            if (result.isConfirmed) {

                formInativar.off('submit');

                formInativar[0].submit();
            } 

        });
    });

});
</script>

@stop