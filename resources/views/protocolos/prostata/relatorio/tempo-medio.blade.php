@extends('adminlte::page')



@section('title', 'Tempo Médio - Protocolo de Próstata')



@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-1">

                <i class="fas fa-chart-line mr-2 text-primary"></i>

                Tempo Médio do Protocolo de Próstata

            </h1>

            <p class="text-muted mb-0">

                Indicadores gerais do fluxo do protocolo

            </p>

        </div>



        <div class="mt-3 mt-md-0">

            <a href="{{ route('protocolos.prostata.index') }}" class="btn btn-secondary">

                <i class="fas fa-arrow-left mr-1"></i>

                Acompanhamento

            </a>

        </div>

    </div>

@stop



@section('content')



    @if(session('error'))

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif



    <div class="card card-outline card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-filter mr-2"></i>

                Período de inclusão no protocolo

            </h3>

        </div>



        <form method="GET" action="{{ route('protocolos.prostata.relatorio.tempo.medio') }}">

            <div class="card-body">

                <div class="row">

                    <div class="col-12 col-md-5">

                        <div class="form-group mb-md-0">

                            <label for="data_inicial">Data Inicial</label>

                            <input

                                type="date"

                                id="data_inicial"

                                name="data_inicial"

                                class="form-control"

                                value="{{ $dataInicial }}"

                            >

                            <small class="form-text text-muted">

                                Filtro aplicado à <strong>Data de início</strong> do protocolo.

                            </small>

                        </div>

                    </div>



                    <div class="col-12 col-md-5">

                        <div class="form-group mb-md-0">

                            <label for="data_final">Data Final</label>

                            <input

                                type="date"

                                id="data_final"

                                name="data_final"

                                class="form-control"

                                value="{{ $dataFinal }}"

                            >

                        </div>

                    </div>



                    <div class="col-12 col-md-2 d-flex align-items-start mt-3 mt-md-0 filtro-tempo-medio-acoes">

                        <button type="submit" class="btn btn-primary btn-block">

                            <i class="fas fa-search mr-1"></i>

                            Filtrar

                        </button>

                    </div>

                </div>

            </div>

        </form>

    </div>



        <div class="alert alert-info">
        <i class="fas fa-info-circle mr-1"></i>
        Pacientes que passaram pela <strong>Reavaliação</strong>, mesmo que apenas uma única vez,
        não são contabilizados nas médias de tempo, ainda que tenham retornado posteriormente
        ao Acompanhamento ou à Regulação. Cada média considera somente os pacientes elegíveis
        que possuem as duas datas necessárias para aquela etapa.
    </div>



    {{-- ENCERRAMENTO --}}

    <div class="card card-outline card-success">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-flag-checkered mr-2"></i>

                Tempo total do tratamento

            </h3>

        </div>



        <div class="card-body">

            <div class="row justify-content-center">

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="sis20-kpi kpi-success">

                        <div class="kpi-icon"><i class="fas fa-hourglass-end"></i></div>

                        <div class="kpi-content">

                            <div class="kpi-value">

                                {{ $totalTratamento['media'] !== null

                                    ? number_format($totalTratamento['media'], 1, ',', '.')

                                    : '-' }}

                            </div>

                            <div class="kpi-label">Média de dias até o encerramento</div>

                            <span class="kpi-base">Base: {{ $totalTratamento['base'] }} paciente(s)</span>

                        </div>

                    </div>

                </div>

            </div>



            <p class="text-muted text-center mb-0">

                Cálculo: <strong>Data de início → Data de encerramento</strong>.

                A Data de encerramento é registrada no momento em que o fluxo é efetivamente encerrado.

            </p>

        </div>

    </div>



    {{-- INDICADORES DESDE O INÍCIO --}}

    <div class="card card-outline card-primary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-stopwatch mr-2"></i>

                Tempo médio desde a Data de início

            </h3>

        </div>



        <div class="card-body">

            <div class="row">

                @foreach([

                    'inicio_biopsia_agendada',

                    'inicio_biopsia_realizada',

                    'inicio_resultado',

                    'inicio_retorno',

                    'inicio_solicitado',

                    'inicio_agendado_oncologia',

                ] as $chave)

                    @php($indicador = $indicadores[$chave])

                    <div class="col-12 col-sm-6 col-xl-3 mb-3">

                        <div class="sis20-info-box d-flex">

                            <div class="info-icon"><i class="fas fa-clock"></i></div>

                            <div class="info-content">

                                <span class="info-label">{{ $indicador['label'] }}</span>

                                <span class="info-value">

                                    {{ $indicador['media'] !== null

                                        ? number_format($indicador['media'], 1, ',', '.') . ' dias'

                                        : '-' }}

                                </span>

                                <span class="info-base">Base: {{ $indicador['base'] }} paciente(s)</span>

                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </div>

    </div>



    {{-- ETAPAS --}}

    <div class="card card-outline card-info">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-route mr-2"></i>

                Tempo médio entre etapas

            </h3>

        </div>



        <div class="card-body">

            <div class="row">

                @foreach([

                    'inicio_biopsia_agendada',

                    'biopsia_resultado',

                    'resultado_retorno',

                    'solicitado_agendado_oncologia',

                ] as $chave)

                    @php($indicador = $indicadores[$chave])

                    <div class="col-12 col-md-6 col-xl-4 mb-3">

                        <div class="sis20-stage">

                            <div class="card-body">

                                <div class="d-flex align-items-start">

                                    <div class="stage-icon"><i class="fas fa-exchange-alt"></i></div>

                                    <div>

                                        <div class="stage-label">{{ $indicador['label'] }}</div>

                                        <div class="stage-value">

                                            {{ $indicador['media'] !== null

                                                ? number_format($indicador['media'], 1, ',', '.') . ' dias'

                                                : '-' }}

                                        </div>

                                        <div class="stage-base">Base: {{ $indicador['base'] }} paciente(s)</div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                @endforeach



                <div class="col-12 col-md-6 col-xl-4 mb-3">

                    <div class="sis20-stage">

                        <div class="card-body">

                            <div class="d-flex align-items-start">

                                <div class="stage-icon"><i class="fas fa-hourglass-end"></i></div>

                                <div>

                                    <div class="stage-label">Data de inserção → Alta</div>

                                    <div class="stage-value">

                                        {{ $totalTratamento['media'] !== null

                                            ? number_format($totalTratamento['media'], 1, ',', '.') . ' dias'

                                            : '-' }}

                                    </div>

                                    <div class="stage-base">Base: {{ $totalTratamento['base'] }} paciente(s)</div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- GRÁFICO --}}

    <div class="card card-outline card-secondary">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-chart-bar mr-2"></i>

                Comparativo das médias por etapa

            </h3>

        </div>



        <div class="card-body">

            <div class="chart-container">

                <canvas id="graficoTempoMedio"></canvas>

            </div>

        </div>

    </div>



    {{-- REAVALIAÇÃO --}}

    <div class="card card-outline card-warning mt-4 sis20-reavaliacao">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-user-clock mr-2"></i>

                Pacientes em Reavaliação

            </h3>

        </div>



        <div class="card-body">

            <div class="row">

                <div class="col-12 col-md-6 col-xl-4">

                    <div class="sis20-kpi kpi-warning">

                        <div class="kpi-icon"><i class="fas fa-user-clock"></i></div>

                        <div class="kpi-content">

                            <div class="kpi-value">{{ $reavaliacao['total'] }}</div>

                            <div class="kpi-label">Pacientes em reavaliação</div>

                        </div>

                    </div>

                </div>



                <div class="col-12 col-md-6 col-xl-4">

                    <div class="sis20-kpi kpi-neutral">

                        <div class="kpi-icon"><i class="fas fa-clock"></i></div>

                        <div class="kpi-content">

                            <div class="kpi-value">

                                {{ $reavaliacao['media'] !== null

                                    ? number_format($reavaliacao['media'], 1, ',', '.')

                                    : '-' }}

                            </div>

                            <div class="kpi-label">Dias até a entrada em reavaliação</div>

                            <span class="kpi-base">Base: {{ $reavaliacao['base'] }} paciente(s)</span>

                        </div>

                    </div>

                </div>

            </div>



            <div class="alert alert-warning mb-0">

                <i class="fas fa-info-circle mr-1"></i>

                {{ $reavaliacao['observacao'] }}

                Esses pacientes não entram nas médias principais e não possuem

                <strong>Data de encerramento do tratamento</strong> registrada por estarem em reavaliação.

            </div>

        </div>

    </div>



@stop



@section('css')

<style>

    /* =========================================================

       PADRÃO VISUAL SIS20 — TEMPO MÉDIO / PROTOCOLO DE PRÓSTATA

       Alterações somente visuais.

       ========================================================= */



    .content-wrapper {

        background: #f8fafc !important;

    }



    .content-header {

        padding-top: 10px !important;

        padding-bottom: 10px !important;

    }



    .content-header h1 {

        margin: 0 !important;

        color: #172554;

        font-size: 24px !important;

        font-weight: 700;

        line-height: 1.2;

    }



    .content-header h1 .text-primary {

        color: #0d6efd !important;

    }



    .content-header p.text-muted {

        color: #64748b !important;

        font-size: 12px;

        line-height: 1.4;

    }



    .content-header .btn {

        min-height: 36px;

        padding: 7px 14px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        transition: all .18s ease;

    }



    .content-header .btn:hover {

        transform: translateY(-1px);

        box-shadow: 0 4px 10px rgba(15, 23, 42, .10);

    }



    /* Cards */

    .content .card {

        border: 1px solid #dbe4ee !important;

        border-radius: 9px !important;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .045) !important;

        overflow: hidden;

        margin-bottom: 12px;

    }



    .content .card.card-outline {

        border-top-width: 3px !important;

    }



    .content .card-header {

        min-height: 48px;

        padding: 10px 14px !important;

        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);

        border-bottom: 1px solid #e0e7ef !important;

        display: flex;

        align-items: center;

    }



    .content .card-header .card-title {

        margin: 0;

        color: #173b68;

        font-size: 15px;

        font-weight: 700;

        line-height: 1.25;

    }



    .content .card-header .card-title i {

        color: #0d6efd;

        font-size: 13px;

    }



    .content .card-body {

        padding: 14px !important;

    }



    /* Formulário de filtro */

    .content label {

        margin-bottom: 5px;

        color: #334155;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

    }



    .content .form-control {

        height: 38px;

        border: 1px solid #cbd7e3;

        border-radius: 6px;

        color: #334155;

        font-size: 12px;

        line-height: 1.4;

        box-shadow: none;

        transition: border-color .15s ease, box-shadow .15s ease;

    }



    .content .form-control:focus {

        border-color: #86b7fe;

        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);

    }



    .content .form-text,

    .content small.text-muted {

        color: #64748b !important;

        font-size: 11px;

        line-height: 1.4;

    }



    .content .btn {

        min-height: 36px;

        padding: 7px 14px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

        transition: all .18s ease;

    }



    .content .btn:hover {

        transform: translateY(-1px);

        box-shadow: 0 4px 10px rgba(15, 23, 42, .08);

    }



    /* Alertas */

    .content .alert {

        border-radius: 7px;

        border-width: 1px;

        padding: 9px 12px;

        margin-bottom: 12px;

        font-size: 12px;

        line-height: 1.45;

    }



    .content .alert strong {

        font-weight: 700;

    }



    /* KPIs */

    .sis20-kpi {

        position: relative;

        min-height: 100px;

        height: 100%;

        overflow: hidden;

        background: #fff;

        border: 1px solid #dbe4ee;

        border-radius: 9px;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .045);

        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;

    }



    .sis20-kpi:hover {

        transform: translateY(-3px);

        border-color: #b9cce0;

        box-shadow: 0 8px 18px rgba(15, 23, 42, .10);

    }



    .sis20-kpi .kpi-icon {

        position: absolute;

        top: 12px;

        right: 12px;

        width: 38px;

        height: 38px;

        border-radius: 8px;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 16px;

    }



    .sis20-kpi .kpi-content {

        padding: 13px 58px 12px 14px;

    }



    .sis20-kpi .kpi-value {

        margin: 0 0 4px;

        color: #172554;

        font-size: 24px;

        font-weight: 700;

        line-height: 1.1;

    }



    .sis20-kpi .kpi-label {

        margin: 0;

        color: #334155;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.35;

    }



    .sis20-kpi .kpi-base {

        display: block;

        margin-top: 5px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.3;

    }



    .kpi-success {

        background: linear-gradient(135deg, #ffffff 0%, #f3fcf6 100%);

        border-color: #cfe9d8;

    }



    .kpi-success .kpi-icon {

        background: #dcfce7;

        color: #15803d;

    }



    .kpi-warning {

        background: linear-gradient(135deg, #ffffff 0%, #fffaf0 100%);

        border-color: #f1dfb5;

    }



    .kpi-warning .kpi-icon {

        background: #fef3c7;

        color: #b45309;

    }



    .kpi-neutral {

        background: linear-gradient(135deg, #ffffff 0%, #f7f9fc 100%);

        border-color: #d7e0ea;

    }



    .kpi-neutral .kpi-icon {

        background: #e2e8f0;

        color: #475569;

    }



    /* Info boxes */

    .sis20-info-box {

        min-height: 92px;

        height: 100%;

        margin-bottom: 0;

        background: #fff;

        border: 1px solid #dbe4ee;

        border-radius: 8px;

        box-shadow: 0 1px 5px rgba(15, 23, 42, .035);

        overflow: hidden;

        transition: transform .18s ease, box-shadow .18s ease;

    }



    .sis20-info-box:hover {

        transform: translateY(-2px);

        box-shadow: 0 7px 16px rgba(15, 23, 42, .08);

    }



    .sis20-info-box:nth-child(4n+1) .info-icon {

        background: #eff6ff;

        color: #0d6efd;

    }



    .sis20-info-box:nth-child(4n+2) .info-icon {

        background: #f0fdf4;

        color: #16a34a;

    }



    .sis20-info-box:nth-child(4n+3) .info-icon {

        background: #fff7ed;

        color: #ea580c;

    }



    .sis20-info-box:nth-child(4n+4) .info-icon {

        background: #f5f3ff;

        color: #7c3aed;

    }



    .sis20-info-box .info-icon {

        width: 48px;

        min-width: 48px;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 16px;

    }



    .sis20-info-box .info-content {

        padding: 11px 12px;

        min-width: 0;

    }



    .sis20-info-box .info-label {

        display: block;

        color: #64748b;

        font-size: 11px;

        font-weight: 700;

        line-height: 1.3;

    }



    .sis20-info-box .info-value {

        display: block;

        margin-top: 4px;

        color: #172554;

        font-size: 19px;

        font-weight: 700;

        line-height: 1.15;

    }



    .sis20-info-box .info-base {

        display: block;

        margin-top: 4px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.3;

    }



    /* Blocos de etapas */

    .sis20-stage {

        height: 100%;

        background: #fff;

        border: 1px solid #dbe4ee;

        border-radius: 8px;

        box-shadow: 0 1px 5px rgba(15, 23, 42, .035);

        transition: transform .18s ease, box-shadow .18s ease, border-color .18s ease;

    }



    .sis20-stage:hover {

        transform: translateY(-2px);

        border-color: #b9cce0;

        box-shadow: 0 7px 16px rgba(15, 23, 42, .08);

    }



    .sis20-stage .card-body {

        padding: 12px !important;

    }



    .sis20-stage:nth-child(4n+1) .stage-icon {

        background: #eff6ff;

        color: #0d6efd;

    }



    .sis20-stage:nth-child(4n+2) .stage-icon {

        background: #f0fdf4;

        color: #16a34a;

    }



    .sis20-stage:nth-child(4n+3) .stage-icon {

        background: #fff7ed;

        color: #ea580c;

    }



    .sis20-stage:nth-child(4n+4) .stage-icon {

        background: #f5f3ff;

        color: #7c3aed;

    }



    .sis20-stage .stage-icon {

        width: 34px;

        height: 34px;

        min-width: 34px;

        border-radius: 7px;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 13px;

        margin-right: 10px;

    }



    .sis20-stage .stage-label {

        color: #334155;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.35;

    }



    .sis20-stage .stage-value {

        margin-top: 5px;

        color: #172554;

        font-size: 20px;

        font-weight: 700;

        line-height: 1.15;

    }



    .sis20-stage .stage-base {

        margin-top: 4px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.3;

    }



    /* Gráfico */

    .chart-container {

        position: relative;

        width: 100%;

        height: 330px;

        min-height: 0;

    }



    /* Área de reavaliação */

    .sis20-reavaliacao {

        border-color: #f2d28b !important;

    }



    .sis20-reavaliacao .card-header {

        background: linear-gradient(180deg, #fffdf5 0%, #fffbeb 100%);

    }



    /* Mantém compatibilidade com componentes existentes */

    .small-box {

        border-radius: 8px;

    }



    .info-box {

        border-radius: 8px;

    }



    @media (max-width: 991.98px) {

        .sis20-kpi .kpi-value {

            font-size: 22px;

        }



        .sis20-info-box .info-value {

            font-size: 18px;

        }

    }



    @media (max-width: 767.98px) {

        .content-header h1 {

            font-size: 21px !important;

        }



        .content-header .btn {

            width: 100%;

        }



        .content .card-body {

            padding: 11px !important;

        }



        .sis20-kpi {

            min-height: 92px;

        }



        .sis20-kpi .kpi-value {

            font-size: 22px;

        }



        .sis20-stage .stage-value {

            font-size: 19px;

        }



        .chart-container {

            height: 300px;

        }

    }



        /* =========================================================

           AJUSTES FINAIS — FILTRO E CORES SUAVES DOS CARDS

           Somente ajustes visuais.

           ========================================================= */



        /* Alinha o botão Filtrar com os campos de data */

        .filtro-tempo-medio-acoes {

            padding-top: 24px;

        }



        .filtro-tempo-medio-acoes .btn {

            height: 38px;

            min-height: 38px;

        }



        /* Cabeçalhos dos cards com cores suaves */

        .content .card.card-outline.card-primary .card-header {

            background: linear-gradient(180deg, #f5f9ff 0%, #eef5ff 100%);

            border-bottom-color: #d9e7f7 !important;

        }



        .content .card.card-outline.card-success .card-header {

            background: linear-gradient(180deg, #f5fcf7 0%, #edf9f1 100%);

            border-bottom-color: #d7eadc !important;

        }



        .content .card.card-outline.card-info .card-header {

            background: linear-gradient(180deg, #f3fbfd 0%, #eaf8fb 100%);

            border-bottom-color: #d5ebf0 !important;

        }



        .content .card.card-outline.card-secondary .card-header {

            background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);

            border-bottom-color: #dce3ea !important;

        }



        .content .card.card-outline.card-warning .card-header {

            background: linear-gradient(180deg, #fffdf7 0%, #fff8e8 100%);

            border-bottom-color: #f0dfb4 !important;

        }



        /* Mais cor, mas ainda em tons pastel, nos KPIs */

        .content .kpi-success {

            background: linear-gradient(135deg, #ffffff 0%, #eefaf2 100%);

            border-color: #c5e5cf;

        }



        .content .kpi-success::before {

            content: "";

            position: absolute;

            left: 0;

            top: 0;

            bottom: 0;

            width: 4px;

            background: #22c55e;

        }



        .content .kpi-warning {

            background: linear-gradient(135deg, #ffffff 0%, #fff8e7 100%);

            border-color: #efdca8;

        }



        .content .kpi-warning::before {

            content: "";

            position: absolute;

            left: 0;

            top: 0;

            bottom: 0;

            width: 4px;

            background: #f59e0b;

        }



        .content .kpi-neutral {

            background: linear-gradient(135deg, #ffffff 0%, #f2f6fb 100%);

            border-color: #cfdce9;

        }



        .content .kpi-neutral::before {

            content: "";

            position: absolute;

            left: 0;

            top: 0;

            bottom: 0;

            width: 4px;

            background: #64748b;

        }



        /* Cards dos indicadores desde o início — cores alternadas suaves */

        .content .row > div:nth-child(4n+1) .sis20-info-box {

            background: linear-gradient(135deg, #ffffff 0%, #f2f7ff 100%);

            border-color: #cfe0f5;

        }



        .content .row > div:nth-child(4n+1) .sis20-info-box .info-icon {

            background: #e6f0ff;

            color: #2563eb;

        }



        .content .row > div:nth-child(4n+2) .sis20-info-box {

            background: linear-gradient(135deg, #ffffff 0%, #f1fbf5 100%);

            border-color: #cfe8d7;

        }



        .content .row > div:nth-child(4n+2) .sis20-info-box .info-icon {

            background: #e2f7e9;

            color: #16a34a;

        }



        .content .row > div:nth-child(4n+3) .sis20-info-box {

            background: linear-gradient(135deg, #ffffff 0%, #fff7ef 100%);

            border-color: #f1dcc7;

        }



        .content .row > div:nth-child(4n+3) .sis20-info-box .info-icon {

            background: #ffead8;

            color: #ea580c;

        }



        .content .row > div:nth-child(4n+4) .sis20-info-box {

            background: linear-gradient(135deg, #ffffff 0%, #f7f3ff 100%);

            border-color: #ded3f4;

        }



        .content .row > div:nth-child(4n+4) .sis20-info-box .info-icon {

            background: #eee8ff;

            color: #7c3aed;

        }



        /* Cards das etapas — variação discreta de cor */

        .content .row > div:nth-child(4n+1) .sis20-stage {

            background: linear-gradient(135deg, #ffffff 0%, #f5f9ff 100%);

            border-color: #d2e2f4;

        }



        .content .row > div:nth-child(4n+2) .sis20-stage {

            background: linear-gradient(135deg, #ffffff 0%, #f5fbf7 100%);

            border-color: #d4e9da;

        }



        .content .row > div:nth-child(4n+3) .sis20-stage {

            background: linear-gradient(135deg, #ffffff 0%, #fff9f2 100%);

            border-color: #f0dfcf;

        }



        .content .row > div:nth-child(4n+4) .sis20-stage {

            background: linear-gradient(135deg, #ffffff 0%, #f8f5ff 100%);

            border-color: #e1d7f3;

        }



        /* Reavaliação um pouco mais destacada, sem ficar forte */

        .content .sis20-reavaliacao .kpi-warning {

            background: linear-gradient(135deg, #ffffff 0%, #fff7df 100%);

        }



        .content .sis20-reavaliacao .kpi-neutral {

            background: linear-gradient(135deg, #ffffff 0%, #f3f6fa 100%);

        }



        @media (max-width: 767.98px) {

            .filtro-tempo-medio-acoes {

                padding-top: 0;

            }



            .filtro-tempo-medio-acoes .btn {

                width: 100%;

            }

        }



</style>

@stop



@section('js')

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>



    <script>

        $(function () {

            const indicadores = @json($indicadores);



            const chavesGrafico = [

                'inicio_biopsia_agendada',

                'inicio_biopsia_realizada',

                'inicio_resultado',

                'inicio_retorno',

                'inicio_solicitado',

                'inicio_agendado_oncologia'

            ];



            const labels = chavesGrafico.map(function (chave) {

                return indicadores[chave].label

                    .replace('Início → ', '');

            });



            const valores = chavesGrafico.map(function (chave) {

                return indicadores[chave].media;

            });



            if (typeof Chart !== 'undefined') {

                new Chart(document.getElementById('graficoTempoMedio'), {

                    type: 'bar',

                    data: {

                        labels: labels,

                        datasets: [{

                            label: 'Média de dias',

                            data: valores

                        }]

                    },

                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        scales: {

                            y: {

                                beginAtZero: true,

                                title: {

                                    display: true,

                                    text: 'Dias'

                                }

                            }

                        },

                        plugins: {

                            legend: {

                                display: true

                            },

                            tooltip: {

                                callbacks: {

                                    label: function (context) {

                                        const valor = context.raw;

                                        return valor === null

                                            ? 'Sem dados suficientes'

                                            : ' ' + valor + ' dias';

                                    }

                                }

                            }

                        }

                    }

                });

            }

        });

    </script>

@stop
