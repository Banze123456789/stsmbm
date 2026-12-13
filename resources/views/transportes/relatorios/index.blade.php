@extends('adminlte::page')

@section('title', 'Relatório de Utilização dos Transportes')


@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-0">

                <i class="fas fa-chart-bar text-primary"></i>

                Relatório de Utilização dos Transportes

            </h1>

            <small class="text-muted">

                Consulte a utilização de veículos e motoristas por período.

            </small>

        </div>


        <div class="mt-3 mt-md-0">

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="window.print()"
                {{ !$periodoValido ? 'disabled' : '' }}
                title="{{ !$periodoValido ? 'Corrija o período antes de imprimir.' : 'Imprimir relatório' }}"
            >

                <i class="fas fa-print"></i>

                Imprimir

            </button>

        </div>

    </div>

@stop



@section('content')


    {{-- ========================================================= --}}
    {{-- FILTROS                                                   --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-filter"></i>

                Filtros do Relatório

            </h3>

        </div>


        <form
            id="formRelatorioUtilizacaoTransportes"
            method="GET"
            action="{{ route('transportes.relatorios.index') }}"
        >

            <div class="card-body">

                <div class="row">


                    {{-- DATA INICIAL --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="data_inicial">

                                <i class="far fa-calendar-alt"></i>

                                Data inicial

                            </label>

                            <input
                                type="date"
                                name="data_inicial"
                                id="data_inicial"
                                class="form-control"
                                value="{{ $dataInicial }}"
                            >

                        </div>

                    </div>


                    {{-- DATA FINAL --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="data_final">

                                <i class="far fa-calendar-alt"></i>

                                Data final

                            </label>

                            <input
                                type="date"
                                name="data_final"
                                id="data_final"
                                class="form-control"
                                value="{{ $dataFinal }}"
                            >

                        </div>

                    </div>


                    {{-- MOTORISTA --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="motorista_id">

                                <i class="fas fa-id-card"></i>

                                Motorista

                            </label>

                            <select
                                name="motorista_id"
                                id="motorista_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos os motoristas

                                </option>


                                @foreach($motoristas as $motorista)

                                    <option
                                        value="{{ $motorista->id }}"
                                        {{ (string) $motoristaId === (string) $motorista->id ? 'selected' : '' }}
                                    >

                                        {{ $motorista->nome }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>


                    {{-- VEÍCULO --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="veiculo_id">

                                <i class="fas fa-car"></i>

                                Veículo

                            </label>

                            <select
                                name="veiculo_id"
                                id="veiculo_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos os veículos

                                </option>


                                @foreach($veiculos as $veiculo)

                                    <option
                                        value="{{ $veiculo->id }}"
                                        {{ (string) $veiculoId === (string) $veiculo->id ? 'selected' : '' }}
                                    >

                                        {{ $veiculo->descricao }}

                                        @if(!empty($veiculo->placa))

                                            - {{ $veiculo->placa }}

                                        @endif

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

                <div
                    class="mt-1 mb-0"
                    style="background:#fff8e1;border:1px solid #ffe08a;color:#856404;border-radius:6px;padding:8px 12px;font-size:11px;line-height:1.4;"
                >
                    <i class="fas fa-exclamation-triangle mr-1"></i>
                    <strong>Atenção:</strong> período máximo permitido para consulta: <strong>3 meses.</strong>
                </div>

                @if(!$periodoValido && !empty($erroPeriodo))
                    <div
                        id="erroPeriodoRelatorio"
                        class="mt-2 mb-0"
                        role="alert"
                        style="background:#fff8e1;border:1px solid #ffe08a;color:#856404;border-radius:6px;padding:8px 12px;font-size:11px;line-height:1.4;"
                    >
                        <i class="fas fa-exclamation-triangle mr-1"></i>
                        {{ $erroPeriodo }}
                    </div>
                @endif

            </div>


            <div class="card-footer">

                <div class="d-flex flex-column flex-md-row">

                    <button
                        type="submit"
                        class="btn btn-primary mb-2 mb-md-0 mr-md-2"
                    >

                        <i class="fas fa-search"></i>

                        Consultar

                    </button>


                    <a
                        href="{{ route('transportes.relatorios.index') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-eraser"></i>

                        Limpar filtros

                    </a>

                </div>

            </div>

        </form>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO                                                    --}}
    {{-- ========================================================= --}}

    <div class="row">


        {{-- TOTAL DE VIAGENS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-info">

                <div class="inner">

                    <h3>
                        {{ $totalViagens }}
                    </h3>

                    <p>
                        Viagens realizadas
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-route"></i>

                </div>

            </div>

        </div>


        {{-- MOTORISTAS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-success">

                <div class="inner">

                    <h3>
                        {{ $motoristasUtilizados }}
                    </h3>

                    <p>
                        Motoristas utilizados
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-user-tie"></i>

                </div>

            </div>

        </div>


        {{-- VEÍCULOS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-primary">

                <div class="inner">

                    <h3>
                        {{ $veiculosUtilizados }}
                    </h3>

                    <p>
                        Veículos utilizados
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-car"></i>

                </div>

            </div>

        </div>


        {{-- HORAS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-warning">

                <div class="inner">

                    <h3>
                        {{ $horasUtilizadas }}
                    </h3>

                    <p>
                        Horas utilizadas
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-clock"></i>

                </div>

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- PERÍODO CONSULTADO                                        --}}
    {{-- ========================================================= --}}

    <div class="alert alert-light border">

        <div class="d-flex align-items-center">

            <i class="fas fa-calendar-check text-primary mr-2"></i>

            <div>

                <strong>Período consultado:</strong>

                @if($periodoValido)
                    {{ \Carbon\Carbon::parse($dataInicial)->format('d/m/Y') }}
                    até
                    {{ \Carbon\Carbon::parse($dataFinal)->format('d/m/Y') }}
                @else
                    {{ $dataInicial ?: '-' }} até {{ $dataFinal ?: '-' }}
                @endif

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO POR MOTORISTA                                      --}}
    {{-- ========================================================= --}}

    <div class="card card-success card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-user-tie"></i>

                Utilização por Motorista

            </h3>

        </div>


        <div class="card-body p-0">

            @if($resumoMotoristas->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>

                            <tr>

                                <th style="width: 60px;">
                                    #
                                </th>

                                <th>
                                    Motorista
                                </th>

                                <th class="text-center">
                                    Viagens
                                </th>

                                <th class="text-center">
                                    Horas utilizadas
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($resumoMotoristas as $index => $item)

                                <tr>

                                    <td>

                                        {{ $index + 1 }}

                                    </td>


                                    <td>

                                        <i class="fas fa-user-tie text-success mr-1"></i>

                                        <strong>

                                            {{ $item->motorista }}

                                        </strong>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-info">

                                            {{ $item->viagens }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-success">

                                            {{ $item->horas }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-4">

                    <i class="fas fa-info-circle"></i>

                    Nenhum motorista encontrado no período informado.

                </div>

            @endif

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO POR VEÍCULO                                        --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-car"></i>

                Utilização por Veículo

            </h3>

        </div>


        <div class="card-body p-0">

            @if($resumoVeiculos->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>

                            <tr>

                                <th style="width: 60px;">
                                    #
                                </th>

                                <th>
                                    Veículo
                                </th>

                                <th>
                                    Placa
                                </th>

                                <th class="text-center">
                                    Viagens
                                </th>

                                <th class="text-center">
                                    Horas utilizadas
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($resumoVeiculos as $index => $item)

                                <tr>

                                    <td>

                                        {{ $index + 1 }}

                                    </td>


                                    <td>

                                        <i class="fas fa-car text-primary mr-1"></i>

                                        <strong>

                                            {{ $item->veiculo }}

                                        </strong>


                                        @if($item->modelo && $item->modelo !== '-')

                                            <br>

                                            <small class="text-muted">

                                                {{ $item->modelo }}

                                            </small>

                                        @endif

                                    </td>


                                    <td>

                                        <span class="badge badge-secondary">

                                            {{ $item->placa }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-info">

                                            {{ $item->viagens }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-primary">

                                            {{ $item->horas }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-4">

                    <i class="fas fa-info-circle"></i>

                    Nenhum veículo encontrado no período informado.

                </div>

            @endif

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- DETALHAMENTO DOS TRANSPORTES                             --}}
    {{-- ========================================================= --}}

    <div class="card card-info card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-list-alt"></i>

                Detalhamento dos Transportes

            </h3>


            <div class="card-tools">

                <span class="badge badge-info">

                    {{ $agendamentos->count() }}

                    registros

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @if($agendamentos->count() > 0)

                <div class="table-responsive">

                    <table
                        class="table table-hover table-striped mb-0"
                        id="tabelaTransportes"
                    >

                        <thead>

                            <tr>

                                <th>
                                    Data
                                </th>

                                <th>
                                    Horário
                                </th>

                                <th>
                                    Motorista
                                </th>

                                <th>
                                    Veículo
                                </th>

                                <th>
                                    Placa
                                </th>

                                <th class="text-center">
                                    Duração
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($agendamentos as $agendamento)

                                <tr>

                                    <td>

                                        {{ \Carbon\Carbon::parse($agendamento->inicio)->format('d/m/Y') }}

                                    </td>


                                    <td>

                                        <i class="far fa-clock text-muted"></i>

                                        {{ \Carbon\Carbon::parse($agendamento->inicio)->format('H:i') }}

                                        -

                                        {{ \Carbon\Carbon::parse($agendamento->fim)->format('H:i') }}

                                    </td>


                                    <td>

                                        @if($agendamento->motorista)

                                            <i class="fas fa-user-tie text-success mr-1"></i>

                                            {{ $agendamento->motorista }}

                                        @else

                                            <span class="text-muted">
                                                Não informado
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        @if($agendamento->veiculo)

                                            <i class="fas fa-car text-primary mr-1"></i>

                                            {{ $agendamento->veiculo }}

                                        @else

                                            <span class="text-muted">
                                                Não informado
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        {{ $agendamento->placa ?? '-' }}

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-light">

                                            {{ $agendamento->duracao_formatada }}

                                        </span>

                                    </td>


                                    <td>

                                        @if($agendamento->status === 'CANCELADO')

                                            <span class="badge badge-danger">

                                                <i class="fas fa-ban"></i>

                                                Cancelado

                                            </span>

                                        @elseif($agendamento->status === 'CONCLUIDO')

                                            <span class="badge badge-success">

                                                <i class="fas fa-check-circle"></i>

                                                Concluído

                                            </span>

                                        @else

                                            <span class="badge badge-info">

                                                {{ $agendamento->status ?? 'AGENDADO' }}

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-5">

                    <i class="fas fa-search fa-2x mb-3"></i>

                    <h5>
                        Nenhum transporte encontrado
                    </h5>

                    <p class="mb-0">

                        Não existem transportes para os filtros informados.

                    </p>

                </div>

            @endif

        </div>

    </div>


@stop



@section('css')
<style>
    :root {
        --sis20-blue: #0d6efd;
        --sis20-blue-dark: #173b68;
        --sis20-dark: #172554;
        --sis20-text: #334155;
        --sis20-muted: #64748b;
        --sis20-border: #dbe4ee;
        --sis20-border-dark: #cbd7e3;
        --sis20-soft: #f8fafc;
        --sis20-head: #eef4f9;
        --sis20-green: #16a34a;
        --sis20-green-dark: #15803d;
        --sis20-cyan: #0891b2;
        --sis20-orange: #d97706;
    }

    /* =========================================================
       CABEÇALHO DA PÁGINA
       ========================================================= */
    .content-header {
        padding: 12px 0 10px;
    }

    .content-header h1 {
        color: var(--sis20-dark);
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
        letter-spacing: -.25px;
        margin: 0;
    }

    .content-header h1 i {
        color: var(--sis20-blue);
        font-size: 21px;
        margin-right: 5px;
    }

    .content-header .text-muted {
        display: block;
        color: var(--sis20-muted) !important;
        font-size: 12px;
        line-height: 1.4;
        margin-top: 3px;
    }

    .content-header > div > .mt-3 {
        margin-top: 0 !important;
    }

    .content-header .btn {
        margin-top: 1px;
    }

    /* =========================================================
       CONTEÚDO
       ========================================================= */
    .content {
        color: var(--sis20-text);
        font-size: 12.5px;
    }

    .content > .alert {
        margin-bottom: 10px;
        padding: 9px 12px;
        border-radius: 8px;
        font-size: 12px;
        line-height: 1.45;
    }

    /* =========================================================
       CARDS
       ========================================================= */
    .card {
        border: 1px solid var(--sis20-border);
        border-radius: 10px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .055);
        overflow: hidden;
        margin-bottom: 10px;
        background: #fff;
    }

    .card.card-primary.card-outline {
        border-top: 3px solid var(--sis20-blue);
    }

    .card.card-success.card-outline {
        border-top: 3px solid var(--sis20-green);
    }

    .card.card-info.card-outline {
        border-top: 3px solid var(--sis20-cyan);
    }

    .card-header {
        min-height: 48px;
        padding: 10px 13px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: linear-gradient(135deg, #ffffff 0%, var(--sis20-soft) 100%);
        border-bottom: 1px solid var(--sis20-border);
    }

    .card-header .card-title {
        color: var(--sis20-dark);
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
        margin: 0;
    }

    .card-header .card-title i {
        color: var(--sis20-blue);
        font-size: 13px;
        margin-right: 4px;
    }

    .card-header .card-tools {
        margin-left: 10px;
    }

    .card-body {
        padding: 12px 13px;
    }

    .card-body.p-0 {
        padding: 0;
    }

    .card-footer {
        padding: 10px 13px;
        background: var(--sis20-soft);
        border-top: 1px solid var(--sis20-border);
    }

    /* =========================================================
       FORMULÁRIO / FILTROS
       ========================================================= */
    .form-group {
        margin-bottom: 8px;
    }

    label {
        display: block;
        color: #1e293b;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
        margin-bottom: 5px;
    }

    label i {
        color: var(--sis20-blue);
        font-size: 11px;
        margin-right: 3px;
    }

    .form-control,
    .custom-select,
    select.form-control {
        min-height: 38px;
        height: 38px;
        padding: 7px 10px;
        border: 1px solid var(--sis20-border-dark);
        border-radius: 6px;
        color: #1e293b;
        background: #fff;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-control:focus,
    .custom-select:focus,
    select.form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
    }

    /* =========================================================
       BOTÕES
       ========================================================= */
    .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        box-shadow: none;
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .btn i {
        font-size: 13px;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-outline-secondary {
        background: #fff;
    }

    /* =========================================================
       RESUMO DO PERÍODO
       ========================================================= */
    .alert-light {
        color: var(--sis20-text);
        background: #fff;
        border: 1px solid var(--sis20-border) !important;
        border-left: 3px solid var(--sis20-blue) !important;
        border-radius: 8px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .03);
    }

    .alert-light strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    /* =========================================================
       KPI — CARDS MODERNOS / FUTURISTAS
       ========================================================= */
    .row > .col-6.col-md-3 .small-box {
        position: relative;
        min-height: 108px;
        margin-bottom: 10px;
        border: 1px solid rgba(255, 255, 255, .18);
        border-radius: 12px;
        overflow: hidden;
        box-shadow:
            0 7px 20px rgba(15, 23, 42, .11),
            inset 0 1px 0 rgba(255, 255, 255, .20);
        transition: transform .18s ease, box-shadow .18s ease;
    }

    .row > .col-6.col-md-3 .small-box::before {
        content: "";
        position: absolute;
        width: 150px;
        height: 150px;
        right: -55px;
        top: -72px;
        border-radius: 50%;
        background: rgba(255, 255, 255, .12);
        pointer-events: none;
    }

    .row > .col-6.col-md-3 .small-box::after {
        content: "";
        position: absolute;
        left: 0;
        right: 0;
        bottom: 0;
        height: 3px;
        background: rgba(255, 255, 255, .30);
        pointer-events: none;
    }

    .row > .col-6.col-md-3 .small-box:hover {
        transform: translateY(-3px);
        box-shadow:
            0 11px 27px rgba(15, 23, 42, .16),
            inset 0 1px 0 rgba(255, 255, 255, .24);
    }

    .row > .col-6.col-md-3:nth-child(1) .small-box {
        background: linear-gradient(135deg, #0ea5b7 0%, #0891b2 55%, #087f9d 100%) !important;
    }

    .row > .col-6.col-md-3:nth-child(2) .small-box {
        background: linear-gradient(135deg, #22a447 0%, #16a34a 55%, #15803d 100%) !important;
    }

    .row > .col-6.col-md-3:nth-child(3) .small-box {
        background: linear-gradient(135deg, #147df5 0%, #0d6efd 55%, #0758c9 100%) !important;
    }

    .row > .col-6.col-md-3:nth-child(4) .small-box {
        background: linear-gradient(135deg, #e69b16 0%, #d97706 55%, #b45309 100%) !important;
    }

    .row > .col-6.col-md-3 .small-box .inner {
        position: relative;
        z-index: 2;
        padding: 15px 16px;
    }

    .row > .col-6.col-md-3 .small-box h3 {
        position: relative;
        z-index: 2;
        font-size: 27px;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -.45px;
        margin: 0 0 6px;
        text-shadow: 0 1px 2px rgba(0, 0, 0, .10);
    }

    .row > .col-6.col-md-3 .small-box p {
        position: relative;
        z-index: 2;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.35;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: .2px;
        opacity: .97;
    }

    .row > .col-6.col-md-3 .small-box .icon {
        top: 12px;
        right: 14px;
        z-index: 1;
        opacity: .20;
        transition: transform .2s ease, opacity .2s ease;
    }

    .row > .col-6.col-md-3 .small-box .icon i {
        font-size: 50px;
    }

    .row > .col-6.col-md-3 .small-box:hover .icon {
        opacity: .27;
        transform: scale(1.08) rotate(-3deg);
    }

    /* =========================================================
       BADGES
       ========================================================= */
    .badge {
        font-size: 11px;
        font-weight: 700;
        line-height: 1.25;
        padding: 4px 7px;
        border-radius: 5px;
    }

    /* =========================================================
       TABELAS
       ========================================================= */
    .table-responsive {
        border-radius: 0 0 8px 8px;
    }

    .table {
        width: 100%;
        margin-bottom: 0;
        color: var(--sis20-text);
        font-size: 12.5px;
    }

    .table thead th {
        background: linear-gradient(180deg, #f3f7fb 0%, #eaf1f7 100%);
        color: #1e293b;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.3;
        padding: 8px 10px;
        vertical-align: middle;
        white-space: nowrap;
        border-top: 0;
        border-bottom: 1px solid var(--sis20-border);
    }

    .table tbody td {
        padding: 8px 10px;
        vertical-align: middle;
        border-color: #e5ebf2;
    }

    .table tbody tr {
        transition: background-color .12s ease, box-shadow .12s ease;
    }

    .table-hover tbody tr:hover {
        background: #f4f8fc;
        box-shadow: inset 3px 0 0 rgba(13, 110, 253, .50);
    }

    .table-striped tbody tr:nth-of-type(odd) {
        background-color: rgba(248, 250, 252, .72);
    }

    .table tbody td strong {
        color: var(--sis20-blue-dark);
        font-weight: 700;
    }

    .table tbody td .fa-user-tie {
        color: var(--sis20-green) !important;
    }

    .table tbody td .fa-car {
        color: var(--sis20-blue) !important;
    }

    .table tfoot th {
        background: #f1f5f9;
        color: var(--sis20-dark);
        font-size: 11.5px;
        font-weight: 700;
        padding: 8px 10px;
        border-top: 2px solid var(--sis20-border);
    }

    /* =========================================================
       ESTADOS / TEXTO SECUNDÁRIO
       ========================================================= */
    .text-muted {
        color: var(--sis20-muted) !important;
    }

    /* =========================================================
       IMPRESSÃO
       ========================================================= */
    @media print {
        .main-sidebar,
        .main-header,
        .content-header,
        .card-footer,
        .btn,
        .card-tools {
            display: none !important;
        }

        .content-wrapper {
            margin-left: 0 !important;
        }

        .content {
            padding: 0 !important;
        }

        .card {
            box-shadow: none !important;
            border: 1px solid #ddd !important;
            page-break-inside: avoid;
        }

        .small-box {
            border: 1px solid #ddd;
            box-shadow: none !important;
        }
    }

    /* =========================================================
       TABLET
       ========================================================= */
    @media (max-width: 991.98px) {
        .content-header h1 {
            font-size: 22px;
        }

        .card-body {
            padding: 11px;
        }

        .row > .col-6.col-md-3 .small-box .inner {
            padding: 14px;
        }

        .row > .col-6.col-md-3 .small-box h3 {
            font-size: 25px;
        }
    }

    /* =========================================================
       CELULAR
       ========================================================= */
    @media (max-width: 767.98px) {
        .content-header {
            padding-top: 7px;
        }

        .content-header h1 {
            font-size: 20px;
        }

        .content-header .text-muted {
            font-size: 11px;
        }

        .content-header .mt-3 {
            margin-top: 9px !important;
        }

        .content-header .btn {
            width: 100%;
            margin: 0 0 6px !important;
        }

        .card-header {
            min-height: 44px;
            padding: 8px 10px;
        }

        .card-header .card-title {
            font-size: 14px;
        }

        .card-body {
            padding: 10px;
        }

        .card-footer {
            padding: 9px 10px;
        }

        .card-footer .btn {
            width: 100%;
            margin: 0 0 6px !important;
        }

        .card-footer .btn:last-child {
            margin-bottom: 0 !important;
        }

        .form-group {
            margin-bottom: 8px;
        }

        .row > .col-6.col-md-3 .small-box {
            min-height: 94px;
            border-radius: 10px;
        }

        .row > .col-6.col-md-3 .small-box .inner {
            padding: 13px;
        }

        .row > .col-6.col-md-3 .small-box h3 {
            font-size: 22px;
        }

        .row > .col-6.col-md-3 .small-box p {
            font-size: 10px;
        }

        .row > .col-6.col-md-3 .small-box .icon i {
            font-size: 44px;
        }

        .table {
            min-width: 720px;
            font-size: 12px;
        }

        .table thead th {
            font-size: 11px;
        }

        .table tbody td {
            padding: 7px 8px;
        }
    }
</style>
@stop

@section('js')

    <script>
        $(document).ready(function () {
            const form = $('#formRelatorioUtilizacaoTransportes');
            const campoInicial = $('#data_inicial');
            const campoFinal = $('#data_final');

            function adicionarMesesSemEstourar(data, quantidade) {
                const resultado = new Date(data.getTime());
                const diaOriginal = resultado.getDate();
                resultado.setDate(1);
                resultado.setMonth(resultado.getMonth() + quantidade);
                const ultimoDia = new Date(
                    resultado.getFullYear(),
                    resultado.getMonth() + 1,
                    0
                ).getDate();
                resultado.setDate(Math.min(diaOriginal, ultimoDia));
                return resultado;
            }

            function mostrarErroPeriodo(mensagem) {
                let alerta = $('#erroPeriodoRelatorio');

                if (!alerta.length) {
                    alerta = $('<div>', {
                        id: 'erroPeriodoRelatorio',
                        role: 'alert',
                        class: 'mt-2 mb-0'
                    }).css({
                        background: '#fff8e1',
                        border: '1px solid #ffe08a',
                        color: '#856404',
                        borderRadius: '6px',
                        padding: '8px 12px',
                        fontSize: '11px',
                        lineHeight: '1.4'
                    }).appendTo(form.find('.card-body'));
                }

                alerta.html('<i class="fas fa-exclamation-triangle mr-1"></i> ' + mensagem);
            }

            form.on('submit', function (event) {
                const valorInicial = campoInicial.val();
                const valorFinal = campoFinal.val();

                $('#erroPeriodoRelatorio').remove();

                if (!valorInicial || !valorFinal) {
                    event.preventDefault();
                    mostrarErroPeriodo('Informe a data inicial e a data final. O período máximo permitido para consulta é de 3 meses.');
                    return;
                }

                // Datas ISO permitem comparação lexical sem conversão ambígua.
                if (valorInicial > valorFinal) {
                    event.preventDefault();
                    mostrarErroPeriodo('A data inicial não pode ser maior que a data final.');
                    return;
                }

                const partes = valorInicial.split('-').map(Number);
                const inicio = new Date(partes[0], partes[1] - 1, partes[2]);
                const limite = adicionarMesesSemEstourar(inicio, 3);
                const limiteFormatado = [
                    limite.getFullYear(),
                    String(limite.getMonth() + 1).padStart(2, '0'),
                    String(limite.getDate()).padStart(2, '0')
                ].join('-');

                if (valorFinal > limiteFormatado) {
                    event.preventDefault();
                    mostrarErroPeriodo('O período informado ultrapassa o limite permitido. A consulta permite no máximo 3 meses.');
                }
            });
        });
    </script>

@stop
