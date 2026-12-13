@extends('adminlte::page')

@section('title', 'Regulação - Protocolo de Próstata')


@section('content_header')

    <div class="regulacao-page-header">

        <div class="regulacao-page-title-area">

            <h1>

                <span class="regulacao-page-icon">

                    <i class="fas fa-hospital-user"></i>

                </span>

                Regulação - Protocolo de Próstata

            </h1>

            <p>

                Controle dos pacientes encaminhados para a Regulação.

            </p>

        </div>


        <div class="regulacao-page-actions">

            <a
                href="{{ url('/protocolos') }}"
                class="btn btn-secondary regulacao-btn-voltar"
            >

                <i class="fas fa-arrow-left mr-1"></i>

                Voltar

            </a>

        </div>

    </div>

@stop


@section('content')


    {{-- =========================================================
         MENSAGENS
    ========================================================== --}}

    @if(session('success'))

        <div class="alert regulacao-alert regulacao-alert-success">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="alert regulacao-alert regulacao-alert-danger">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif


    {{-- =========================================================
         INDICADORES
    ========================================================== --}}

    <div class="row regulacao-kpi-row">


        {{-- PACIENTES EM REGULAÇÃO --}}

        <div class="col-12 col-sm-6 col-lg-4">

            <div class="regulacao-kpi-card">

                <div class="regulacao-kpi-icon regulacao-kpi-primary">

                    <i class="fas fa-users"></i>

                </div>


                <div class="regulacao-kpi-content">

                    <span class="regulacao-kpi-label">

                        Pacientes em Regulação

                    </span>

                    <strong class="regulacao-kpi-number">

                        {{ $totalPacientes }}

                    </strong>

                </div>


                <div class="regulacao-kpi-decoration">

                    <i class="fas fa-users"></i>

                </div>

            </div>

        </div>


        {{-- AGUARDANDO BIÓPSIA --}}

        <div class="col-12 col-sm-6 col-lg-4">

            <div class="regulacao-kpi-card">

                <div class="regulacao-kpi-icon regulacao-kpi-warning">

                    <i class="fas fa-calendar-times"></i>

                </div>


                <div class="regulacao-kpi-content">

                    <span class="regulacao-kpi-label">

                        Aguardando Biópsia

                    </span>

                    <strong class="regulacao-kpi-number">

                        {{ $aguardandoBiopsia }}

                    </strong>

                </div>


                <div class="regulacao-kpi-decoration">

                    <i class="fas fa-calendar-times"></i>

                </div>

            </div>

        </div>


        {{-- BIÓPSIAS AGENDADAS --}}

        <div class="col-12 col-sm-6 col-lg-4">

            <div class="regulacao-kpi-card">

                <div class="regulacao-kpi-icon regulacao-kpi-success">

                    <i class="fas fa-calendar-check"></i>

                </div>


                <div class="regulacao-kpi-content">

                    <span class="regulacao-kpi-label">

                        Biópsias Agendadas

                    </span>

                    <strong class="regulacao-kpi-number">

                        {{ $biopsiasAgendadas }}

                    </strong>

                </div>


                <div class="regulacao-kpi-decoration">

                    <i class="fas fa-calendar-check"></i>

                </div>

            </div>

        </div>


    </div>


    {{-- =========================================================
         CARD PRINCIPAL
    ========================================================== --}}

    <div class="card regulacao-main-card">


        {{-- CABEÇALHO --}}

        <div class="card-header regulacao-main-header">

            <div class="regulacao-main-header-content">

                <span class="regulacao-main-header-icon">

                    <i class="fas fa-list"></i>

                </span>


                <div>

                    <h3 class="card-title">

                        Pacientes para Regulação

                    </h3>

                    <span class="regulacao-main-header-description">

                        Pacientes atualmente aguardando atendimento da Regulação.

                    </span>

                </div>

            </div>

        </div>


        {{-- CORPO --}}

        <div class="card-body regulacao-main-body">


            {{-- =================================================
                 REGRAS DA FILA
            ================================================== --}}

            <div class="regulacao-regras">


                <div class="regulacao-regras-icon">

                    <i class="fas fa-info-circle"></i>

                </div>


                <div class="regulacao-regras-content">

                    <h6>

                        Regras da Fila de Regulação

                    </h6>


                    <ul>

                        <li>

                            <strong>
                                O paciente só sai da fila quando houver retirada da guia da biópsia.
                            </strong>

                        </li>


                        <li>

                            No acompanahmento a última tentativa terminar com
                            <strong>“Não compareceu”</strong> ou
                            <strong>“Sem condições clínicas”</strong>,
                            o paciente
                            <strong>volta para a fila de Regulação</strong>,
                           

                        </li>




                        <li>

                            Se o paciente for
                            <strong>devolvido pela Reavaliação</strong>,
                            ele
                            <strong>volta para a Fila de Regulação</strong>.

                        </li>


                        <li>

                            Após <strong>30 dias da data de início</strong>,
                            o paciente entra em
                            <strong>prioridade</strong>
                            e a linha fica vermelha.

                        </li>


                        <li>

                            Quando faltarem de
                            <strong>0 a 15 dias para a biópsia</strong>
                            e a guia ainda não tiver sido retirada,
                            a linha fica amarela.

                        </li>

                    </ul>

                </div>

            </div>


            {{-- =================================================
                 TABELA
            ================================================== --}}

            <div class="table-responsive regulacao-table-wrapper">

                <table
                    id="tabelaRegulacao"
                    class="table table-hover mb-0 regulacao-table"
                >

                    <thead>

                        <tr>

                            <th>
                                Paciente
                            </th>

                            <th>
                                CNS / CPF
                            </th>

                            <th>
                                Data de início
                            </th>

                            <th class="text-center">
                                Dias desde a inserção
                            </th>

                            <th>
                                Anticoagulante
                            </th>

                            <th>
                                Biópsia
                            </th>

                            <th>
                                Status
                            </th>

                            <th class="text-center">
                                Ação
                            </th>

                            <th>
                                Prioridade
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($acompanhamentos as $acompanhamento)

                            @php

                                $biopsiaAtual = $acompanhamento->biopsias
                                    ->sortByDesc('id')
                                    ->first();

                                $dataBiopsia = $biopsiaAtual?->data_agendamento
                                    ? \Carbon\Carbon::parse($biopsiaAtual->data_agendamento)
                                    : null;

                                $dataRetiradaGuia = $biopsiaAtual?->data_retirada_guia
                                    ? \Carbon\Carbon::parse($biopsiaAtual->data_retirada_guia)
                                    : null;

                                $biopsiaVencida = $dataBiopsia
                                    && $dataBiopsia->isPast()
                                    && !$dataBiopsia->isToday();

                                // Após completar 30 dias da data de início,
                                // o paciente fica em prioridade e a linha vermelha.
                                $dataInicio = $acompanhamento->data_inicio
                                    ? \Carbon\Carbon::parse($acompanhamento->data_inicio)
                                    : null;

                                $atrasado30Dias = $dataInicio
                                    ? $dataInicio->copy()->addDays(30)->isPast()
                                    : false;

                                $diasDesdeInsercao = $dataInicio
                                    ? $dataInicio->copy()->startOfDay()->diffInDays(now()->startOfDay())
                                    : null;

                                // Somente visual:
                                // faltando de 15 até 0 dias para a biópsia,
                                // sem retirada da guia, a linha fica amarela.
                                $diasParaBiopsia = $dataBiopsia
                                    ? now()->startOfDay()->diffInDays(
                                        $dataBiopsia->copy()->startOfDay(),
                                        false
                                    )
                                    : null;

                                $biopsiaProximaSemGuia = $dataBiopsia
                                    && !$dataRetiradaGuia
                                    && $diasParaBiopsia !== null
                                    && $diasParaBiopsia >= 0
                                    && $diasParaBiopsia <= 15;

                            @endphp


                            <tr
                                class="{{ $atrasado30Dias ? 'table-danger' : ($biopsiaProximaSemGuia ? 'table-warning' : '') }}"
                            >


                                {{-- =================================================
                                     PACIENTE
                                ================================================== --}}

                                <td>

                                    <div class="regulacao-paciente">

                                        <span class="regulacao-paciente-icon">

                                            <i class="fas fa-user"></i>

                                        </span>


                                        <strong>

                                            {{ $acompanhamento->paciente->paciente ?? '-' }}

                                        </strong>

                                    </div>

                                </td>


                                {{-- =================================================
                                     CNS / CPF
                                ================================================== --}}

                                <td>

                                    <div class="regulacao-documentos">

                                        <span>

                                            <strong>CNS:</strong>

                                            {{ $acompanhamento->paciente->cartaosus ?? '-' }}

                                        </span>


                                        <span>

                                            <strong>CPF:</strong>

                                            {{ $acompanhamento->paciente->cpf ?? '-' }}

                                        </span>

                                    </div>

                                </td>


                                {{-- =================================================
                                     DATA DE INÍCIO
                                ================================================== --}}

                                <td>

                                    <span class="regulacao-data">

                                        <i class="far fa-calendar-alt mr-1"></i>

                                        {{
                                            $acompanhamento->data_inicio
                                                ? \Carbon\Carbon::parse(
                                                    $acompanhamento->data_inicio
                                                )->format('d/m/Y')
                                                : '-'
                                        }}

                                    </span>

                                </td>


                                {{-- =================================================
                                     DIAS DESDE INSERÇÃO
                                ================================================== --}}

                                <td class="text-center">

                                    @if(!is_null($diasDesdeInsercao))

                                        <span
                                            class="badge {{ $atrasado30Dias ? 'badge-danger' : 'badge-info' }} regulacao-badge"
                                        >

                                            {{ $diasDesdeInsercao }}

                                            {{ $diasDesdeInsercao == 1 ? 'dia' : 'dias' }}

                                        </span>

                                    @else

                                        <span class="text-muted">

                                            -

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                     ANTICOAGULANTE
                                ================================================== --}}

                                <td>

                                    @if($acompanhamento->usa_anticoagulante)

                                        <span class="badge badge-danger regulacao-badge">

                                            <i class="fas fa-exclamation-triangle mr-1"></i>

                                            Sim

                                        </span>


                                        @if(!empty($acompanhamento->anticoagulante))

                                            <div class="regulacao-anticoagulante-nome">

                                                {{ $acompanhamento->anticoagulante }}

                                            </div>

                                        @endif


                                        @if(!empty($acompanhamento->observacao_anticoagulante))

                                            <div class="regulacao-observacao">

                                                {{ $acompanhamento->observacao_anticoagulante }}

                                            </div>

                                        @endif

                                    @else

                                        <span class="badge badge-success regulacao-badge">

                                            <i class="fas fa-check mr-1"></i>

                                            Não

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                     BIÓPSIA
                                ================================================== --}}

                                <td>

                                    @if($dataBiopsia)

                                        @if($biopsiaVencida)

                                            <span class="badge badge-danger regulacao-badge">

                                                <i class="fas fa-exclamation-triangle mr-1"></i>

                                                {{ $dataBiopsia->format('d/m/Y') }}

                                            </span>

                                        @else

                                            <span class="badge badge-success regulacao-badge">

                                                <i class="fas fa-calendar-check mr-1"></i>

                                                {{ $dataBiopsia->format('d/m/Y') }}

                                            </span>

                                        @endif


                                        <div class="regulacao-guia-status">

                                            @if($dataRetiradaGuia)

                                                <small class="text-success">

                                                    <i class="fas fa-check-circle mr-1"></i>

                                                    Guia retirada em
                                                    {{ $dataRetiradaGuia->format('d/m/Y') }}

                                                </small>

                                            @else

                                                <span class="badge badge-dark regulacao-badge">

                                                    <i class="fas fa-file-medical mr-1"></i>

                                                    Aguardando retirada da guia

                                                </span>

                                            @endif

                                        </div>

                                    @else

                                        <span class="badge badge-warning regulacao-badge">

                                            <i class="fas fa-clock mr-1"></i>

                                            Aguardando agendamento

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                     STATUS
                                ================================================== --}}

                                <td>

                                    @if($acompanhamento->origem_regulacao === 'acompanhamento')

                                        <span class="badge badge-warning regulacao-badge">

                                            <i class="fas fa-undo mr-1"></i>

                                            Devolvido pelo Acompanhamento

                                        </span>

                                    @elseif($acompanhamento->origem_regulacao === 'reavaliacao')

                                        <span class="badge badge-warning regulacao-badge">

                                            <i class="fas fa-undo mr-1"></i>

                                            Devolvido pela Reavaliação

                                        </span>

                                    @else

                                        <span class="badge badge-info regulacao-badge">

                                            Em Regulação

                                        </span>

                                    @endif

                                </td>


                                {{-- =================================================
                                     AÇÃO
                                ================================================== --}}

                                <td class="text-center">

                                    <a
                                        href="{{ route(
                                            'protocolos.prostata.regulacao.editar',
                                            $acompanhamento
                                        ) }}"
                                        class="btn btn-primary btn-sm regulacao-btn-acao"
                                        title="Abrir atendimento da Regulação"
                                    >

                                        <i class="fas fa-edit mr-1"></i>

                                        Regular

                                    </a>

                                </td>


                                {{-- =================================================
                                     PRIORIDADE
                                ================================================== --}}

                                <td>

                                    {{ $atrasado30Dias ? 1 : 0 }}

                                </td>


                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="9"
                                    class="text-center text-muted py-4"
                                >

                                    <div class="regulacao-empty">

                                        <span class="regulacao-empty-icon">

                                            <i class="fas fa-info-circle"></i>

                                        </span>

                                        <span>

                                            Nenhum paciente aguardando atendimento da Regulação.

                                        </span>

                                    </div>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop


@section('css')

<style>

    /*
    |--------------------------------------------------------------------------
    | PADRÃO VISUAL SIS20
    | REGULAÇÃO - PROTOCOLO DE PRÓSTATA
    |--------------------------------------------------------------------------
    */


    /*
    |--------------------------------------------------------------------------
    | Cabeçalho da página
    |--------------------------------------------------------------------------
    */

    .regulacao-page-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        margin-bottom: 14px;

    }


    .regulacao-page-title-area {

        min-width: 0;

    }


    .regulacao-page-header h1 {

        margin: 0;

        display: flex;

        align-items: center;

        color: #172554;

        font-size: 24px;

        font-weight: 700;

        line-height: 1.2;

    }


    .regulacao-page-header h1 i {

        color: #0d6efd;

    }


    .regulacao-page-icon {

        width: 38px;

        height: 38px;

        margin-right: 10px;

        flex: 0 0 38px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 8px;

        background: #e4efff;

        color: #0d6efd;

        font-size: 15px;

    }


    .regulacao-page-header p {

        margin: 4px 0 0;

        color: #64748b;

        font-size: 12px;

        line-height: 1.4;

    }


    .regulacao-page-actions {

        margin-left: 15px;

    }


    /*
    |--------------------------------------------------------------------------
    | Botão voltar
    |--------------------------------------------------------------------------
    */

    .regulacao-btn-voltar {

        min-height: 36px;

        min-width: 100px;

        padding: 7px 14px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        transition:
            transform .18s ease,
            box-shadow .18s ease,
            background .18s ease;

    }


    .regulacao-btn-voltar:hover {

        transform: translateY(-1px);

        box-shadow:
            0 4px 9px rgba(71, 85, 105, .18);

    }


    /*
    |--------------------------------------------------------------------------
    | Alertas
    |--------------------------------------------------------------------------
    */

    .regulacao-alert {

        margin-bottom: 12px;

        padding: 9px 12px;

        border-radius: 7px;

        font-size: 12px;

        line-height: 1.4;

    }


    .regulacao-alert-success {

        border: 1px solid #bbf7d0;

        background: #f0fdf4;

        color: #166534;

    }


    .regulacao-alert-danger {

        border: 1px solid #fecaca;

        background: #fef2f2;

        color: #991b1b;

    }


    /*
    |--------------------------------------------------------------------------
    | KPIs
    |--------------------------------------------------------------------------
    */

    .regulacao-kpi-row {

        margin-left: -5px;

        margin-right: -5px;

        margin-bottom: 4px;

    }


    .regulacao-kpi-row > [class*="col-"] {

        padding-left: 5px;

        padding-right: 5px;

        margin-bottom: 10px;

    }


    .regulacao-kpi-card {

        position: relative;

        min-height: 88px;

        overflow: hidden;

        display: flex;

        align-items: center;

        padding: 13px 14px;

        border: 1px solid #dbe4ee;

        border-radius: 9px;

        background: #ffffff;

        box-shadow:
            0 2px 7px rgba(15, 23, 42, .05);

        transition:
            transform .22s ease,
            box-shadow .22s ease,
            border-color .22s ease;

    }


    .regulacao-kpi-card::before {

        content: '';

        position: absolute;

        top: 0;

        left: 0;

        right: 0;

        height: 3px;

        background: #dbe4ee;

        transition: background .22s ease;

    }


    .regulacao-kpi-card:hover {

        transform: translateY(-3px);

        border-color: #bfd2e6;

        box-shadow:
            0 8px 18px rgba(15, 23, 42, .09);

    }


    .regulacao-kpi-card:hover::before {

        background: #0d6efd;

    }


    .regulacao-kpi-icon {

        width: 42px;

        height: 42px;

        min-width: 42px;

        margin-right: 11px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 9px;

        font-size: 16px;

        transition:
            transform .22s ease,
            box-shadow .22s ease;

    }


    .regulacao-kpi-card:hover
        .regulacao-kpi-icon {

        transform: scale(1.08) rotate(-3deg);

        box-shadow:
            0 4px 10px rgba(15, 23, 42, .10);

    }


    .regulacao-kpi-primary {

        background: #dbeafe;

        color: #0d6efd;

    }


    .regulacao-kpi-warning {

        background: #fef3c7;

        color: #d97706;

    }


    .regulacao-kpi-success {

        background: #dcfce7;

        color: #16a34a;

    }


    .regulacao-kpi-content {

        position: relative;

        z-index: 2;

        min-width: 0;

    }


    .regulacao-kpi-label {

        display: block;

        margin-bottom: 2px;

        color: #64748b;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

    }


    .regulacao-kpi-number {

        display: block;

        color: #172554;

        font-size: 24px;

        font-weight: 700;

        line-height: 1.15;

    }


    .regulacao-kpi-decoration {

        position: absolute;

        right: 10px;

        bottom: -7px;

        color: #0d6efd;

        opacity: .06;

        font-size: 58px;

        transition:
            transform .25s ease,
            opacity .25s ease;

    }


    .regulacao-kpi-card:hover
        .regulacao-kpi-decoration {

        transform: scale(1.08) rotate(-5deg);

        opacity: .10;

    }


    /*
    |--------------------------------------------------------------------------
    | Card principal
    |--------------------------------------------------------------------------
    */

    .regulacao-main-card {

        margin-bottom: 0;

        border:
            1px solid #dbe4ee !important;

        border-radius:
            9px !important;

        overflow:
            hidden;

        background:
            #ffffff;

        box-shadow:
            0 2px 8px rgba(15, 23, 42, .06);

    }


    /*
    |--------------------------------------------------------------------------
    | Cabeçalho do card principal
    |--------------------------------------------------------------------------
    */

    .regulacao-main-header {

        min-height: 55px;

        padding: 9px 14px !important;

        display: flex;

        align-items: center;

        background:
            linear-gradient(
                135deg,
                #f8fbff 0%,
                #eef5fc 100%
            );

        border-bottom:
            1px solid #dbe4ee !important;

    }


    .regulacao-main-header-content {

        display: flex;

        align-items: center;

        gap: 10px;

    }


    .regulacao-main-header-icon {

        width: 35px;

        height: 35px;

        min-width: 35px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 8px;

        background: #e4efff;

        color: #0d6efd;

        font-size: 14px;

    }


    .regulacao-main-header
        .card-title {

        float: none !important;

        margin: 0 !important;

        color: #172554;

        font-size: 15px;

        font-weight: 700;

        line-height: 1.25;

    }


    .regulacao-main-header-description {

        display: block;

        margin-top: 2px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.3;

    }


    /*
    |--------------------------------------------------------------------------
    | Corpo
    |--------------------------------------------------------------------------
    */

    .regulacao-main-body {

        padding: 12px 14px 14px !important;

    }


    /*
    |--------------------------------------------------------------------------
    | Regras da fila
    |--------------------------------------------------------------------------
    */

    .regulacao-regras {

        display: flex;

        align-items: flex-start;

        margin-bottom: 12px;

        padding: 11px 12px;

        border: 1px solid #dbe7f2;

        border-left: 3px solid #0d6efd;

        border-radius: 7px;

        background: #f8fbff;

    }


    .regulacao-regras-icon {

        width: 30px;

        min-width: 30px;

        height: 30px;

        margin-right: 9px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 7px;

        background: #e4efff;

        color: #0d6efd;

        font-size: 13px;

    }


    .regulacao-regras-content {

        min-width: 0;

    }


    .regulacao-regras-content h6 {

        margin: 0 0 6px;

        color: #172554;

        font-size: 13px;

        font-weight: 700;

        line-height: 1.3;

    }


    .regulacao-regras-content ul {

        margin: 0;

        padding-left: 17px;

        color: #475569;

        font-size: 11.5px;

        line-height: 1.45;

    }


    .regulacao-regras-content li {

        margin-bottom: 3px;

    }


    .regulacao-regras-content li:last-child {

        margin-bottom: 0;

    }


    /*
    |--------------------------------------------------------------------------
    | Tabela
    |--------------------------------------------------------------------------
    */

    .regulacao-table-wrapper {

        width: 100%;

        border:
            1px solid #dbe4ee;

        border-radius:
            8px;

        overflow-x: auto;

    }


    .regulacao-table {

        width: 100%;

        margin-bottom: 0;

        border-collapse: separate;

        border-spacing: 0;

        font-size: 12px;

    }


    .regulacao-table thead th {

        padding: 8px 9px;

        background: #eef4f9;

        color: #334155;

        border: 0;

        border-bottom: 1px solid #dbe4ee;

        font-size: 11.5px;

        font-weight: 700;

        line-height: 1.3;

        vertical-align: middle;

        white-space: nowrap;

    }


    .regulacao-table tbody td {

        padding: 8px 9px;

        color: #334155;

        border-top: 1px solid #edf2f7;

        vertical-align: middle;

        line-height: 1.4;

        transition:
            background .16s ease,
            color .16s ease;

    }


    .regulacao-table tbody tr {

        transition:
            box-shadow .16s ease;

    }


    .regulacao-table tbody tr:hover {

        box-shadow:
            inset 3px 0 0 #0d6efd;

    }


    .regulacao-table tbody tr:hover td {

        background:
            rgba(13, 110, 253, .035);

    }


    /*
    |--------------------------------------------------------------------------
    | Paciente
    |--------------------------------------------------------------------------
    */

    .regulacao-paciente {

        display: flex;

        align-items: center;

        gap: 7px;

        min-width: 180px;

    }


    .regulacao-paciente-icon {

        width: 28px;

        height: 28px;

        min-width: 28px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 7px;

        background: #e4efff;

        color: #0d6efd;

        font-size: 11px;

        transition:
            transform .18s ease;

    }


    .regulacao-table tbody tr:hover
        .regulacao-paciente-icon {

        transform: scale(1.08);

    }


    /*
    |--------------------------------------------------------------------------
    | CNS / CPF
    |--------------------------------------------------------------------------
    */

    .regulacao-documentos {

        display: flex;

        flex-direction: column;

        gap: 2px;

        white-space: nowrap;

    }


    .regulacao-documentos strong {

        color: #64748b;

        font-weight: 700;

    }


    /*
    |--------------------------------------------------------------------------
    | Data
    |--------------------------------------------------------------------------
    */

    .regulacao-data {

        white-space: nowrap;

        color: #475569;

    }


    .regulacao-data i {

        color: #64748b;

    }


    /*
    |--------------------------------------------------------------------------
    | Badges
    |--------------------------------------------------------------------------
    */

    .regulacao-badge {

        padding:
            4px 7px;

        border-radius:
            5px;

        font-size:
            11px;

        font-weight:
            700;

        line-height:
            1.3;

        white-space:
            nowrap;

    }


    /*
    |--------------------------------------------------------------------------
    | Anticoagulante
    |--------------------------------------------------------------------------
    */

    .regulacao-anticoagulante-nome {

        margin-top: 4px;

        color: #991b1b;

        font-size: 11px;

        font-weight: 700;

    }


    .regulacao-observacao {

        max-width: 180px;

        margin-top: 2px;

        color: #64748b;

        font-size: 10.5px;

        line-height: 1.3;

    }


    /*
    |--------------------------------------------------------------------------
    | Guia
    |--------------------------------------------------------------------------
    */

    .regulacao-guia-status {

        margin-top: 4px;

    }


    /*
    |--------------------------------------------------------------------------
    | Botão Regular
    |--------------------------------------------------------------------------
    */

    .regulacao-btn-acao {

        min-width: 82px;

        min-height: 34px;

        padding: 6px 10px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        transition:
            transform .18s ease,
            box-shadow .18s ease;

    }


    .regulacao-btn-acao:hover {

        transform: translateY(-1px);

        box-shadow:
            0 4px 9px
            rgba(13, 110, 253, .18);

    }


    /*
    |--------------------------------------------------------------------------
    | Estado vazio
    |--------------------------------------------------------------------------
    */

    .regulacao-empty {

        min-height: 90px;

        display: flex;

        flex-direction: column;

        align-items: center;

        justify-content: center;

        gap: 6px;

        color: #64748b;

        font-size: 12px;

    }


    .regulacao-empty-icon {

        width: 34px;

        height: 34px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 8px;

        background: #f1f5f9;

        color: #64748b;

        font-size: 14px;

    }


    /*
    |--------------------------------------------------------------------------
    | DataTables
    |--------------------------------------------------------------------------
    */

    #tabelaRegulacao_wrapper {

        font-size: 12px;

    }


    #tabelaRegulacao_wrapper
        .dataTables_info {

        color: #64748b;

        font-size: 11px;

    }


    #tabelaRegulacao_wrapper
        .dataTables_paginate {

        font-size: 11px;

    }


    #tabelaRegulacao_wrapper
        .dataTables_length label,
    #tabelaRegulacao_wrapper
        .dataTables_filter label {

        color: #475569;

        font-size: 11px;

        font-weight: 600;

    }


    #tabelaRegulacao_wrapper
        .dataTables_length select,
    #tabelaRegulacao_wrapper
        .dataTables_filter input {

        min-height: 32px;

        border:
            1px solid #cbd7e3;

        border-radius: 6px;

        font-size: 11px;

    }


    /*
    |--------------------------------------------------------------------------
    | Responsividade
    |--------------------------------------------------------------------------
    */

    @media (max-width: 767.98px) {

        .regulacao-page-header {

            flex-direction: column;

            align-items: stretch;

        }


        .regulacao-page-header h1 {

            font-size: 21px;

        }


        .regulacao-page-header p {

            font-size: 11.5px;

        }


        .regulacao-page-actions {

            margin-top: 10px;

            margin-left: 0;

        }


        .regulacao-btn-voltar {

            width: 100%;

        }


        .regulacao-main-header {

            padding:
                9px 11px !important;

        }


        .regulacao-main-body {

            padding:
                10px !important;

        }


        .regulacao-regras {

            padding:
                10px;

        }


        .regulacao-kpi-number {

            font-size:
                23px;

        }


        .regulacao-table {

            font-size:
                12px;

        }

    }


    @media (max-width: 480px) {

        .regulacao-page-icon {

            width: 34px;

            height: 34px;

            min-width: 34px;

            font-size: 13px;

        }


        .regulacao-page-header h1 {

            font-size: 20px;

        }


        .regulacao-main-header-description {

            display: none;

        }


        .regulacao-regras-content ul {

            font-size:
                11px;

        }


        .regulacao-kpi-card {

            min-height:
                82px;

            padding:
                11px;

        }


        .regulacao-kpi-icon {

            width:
                38px;

            height:
                38px;

            min-width:
                38px;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Redução de movimento
    |--------------------------------------------------------------------------
    */

    @media (prefers-reduced-motion: reduce) {

        .regulacao-kpi-card,
        .regulacao-kpi-card *,
        .regulacao-main-card *,
        .regulacao-btn-acao,
        .regulacao-btn-voltar {

            transition:
                none !important;

            transform:
                none !important;

        }

    }

</style>

@stop


@section('js')

    <script>

        $(function () {

            $('#tabelaRegulacao').DataTable({

                responsive: true,

                autoWidth: false,

                pageLength: 25,

                // Pacientes com mais de 30 dias ficam sempre no topo.
                order: [[8, 'desc'], [2, 'asc']],

                columnDefs: [

                    {

                        targets: 8,

                        visible: false,

                        searchable: false

                    }

                ],

                language: {

                    url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

                }

            });

        });

    </script>

@stop