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

                    <div class="col-12 col-md-2 d-flex align-items-end mt-3 mt-md-0">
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
        Os indicadores principais excluem pacientes em <strong>Reavaliação</strong>.
        Cada média considera somente os pacientes que possuem as duas datas necessárias
        para aquela etapa.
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
                    <div class="small-box bg-success">
                        <div class="inner">
                            <h3>
                                {{ $totalTratamento['media'] !== null
                                    ? number_format($totalTratamento['media'], 1, ',', '.')
                                    : '-' }}
                            </h3>
                            <p>Média de dias até o encerramento</p>
                            <small>
                                Base: {{ $totalTratamento['base'] }} paciente(s)
                            </small>
                        </div>
                        <div class="icon">
                            <i class="fas fa-hourglass-end"></i>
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
                    'inicio_imuno',
                    'inicio_retirada_guia',
                ] as $chave)
                    @php($indicador = $indicadores[$chave])
                    <div class="col-12 col-sm-6 col-xl-3 mb-3">
                        <div class="info-box h-100 mb-0">
                            <span class="info-box-icon bg-light">
                                <i class="fas fa-clock text-primary"></i>
                            </span>
                            <div class="info-box-content">
                                <span class="info-box-text text-wrap">
                                    {{ $indicador['label'] }}
                                </span>
                                <span class="info-box-number">
                                    {{ $indicador['media'] !== null
                                        ? number_format($indicador['media'], 1, ',', '.') . ' dias'
                                        : '-' }}
                                </span>
                                <span class="progress-description">
                                    Base: {{ $indicador['base'] }} paciente(s)
                                </span>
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
                    'biopsia_resultado',
                    'resultado_retorno',
                    'retorno_solicitado',
                    'solicitado_agendado_oncologia',
                    'resultado_imuno',
                ] as $chave)
                    @php($indicador = $indicadores[$chave])
                    <div class="col-12 col-md-6 col-xl-4 mb-3">
                        <div class="card h-100 border">
                            <div class="card-body">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-exchange-alt text-info mr-3 mt-1"></i>
                                    <div>
                                        <div class="font-weight-bold">
                                            {{ $indicador['label'] }}
                                        </div>
                                        <div class="h4 mb-1 mt-2">
                                            {{ $indicador['media'] !== null
                                                ? number_format($indicador['media'], 1, ',', '.') . ' dias'
                                                : '-' }}
                                        </div>
                                        <div class="small text-muted">
                                            Base: {{ $indicador['base'] }} paciente(s)
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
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
    <div class="card card-outline card-warning mt-4">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-clock mr-2"></i>
                Pacientes em Reavaliação
            </h3>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-12 col-md-6 col-xl-4">
                    <div class="small-box bg-warning">
                        <div class="inner">
                            <h3>{{ $reavaliacao['total'] }}</h3>
                            <p>Pacientes em reavaliação</p>
                        </div>
                        <div class="icon">
                            <i class="fas fa-user-clock"></i>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-xl-4">
                    <div class="small-box bg-light">
                        <div class="inner">
                            <h3>
                                {{ $reavaliacao['media'] !== null
                                    ? number_format($reavaliacao['media'], 1, ',', '.')
                                    : '-' }}
                            </h3>
                            <p>Dias até a entrada em reavaliação</p>
                            <small>Base: {{ $reavaliacao['base'] }} paciente(s)</small>
                        </div>
                        <div class="icon">
                            <i class="fas fa-clock"></i>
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
        .small-box {
            border-radius: 7px;
        }

        .info-box {
            min-height: 100px;
            border-radius: 7px;
        }

        .info-box-text {
            line-height: 1.25;
        }

        .chart-container {
            position: relative;
            width: 100%;
            min-height: 360px;
        }

        @media (max-width: 767.98px) {
            .content-header h1 {
                font-size: 1.5rem;
            }

            .chart-container {
                min-height: 300px;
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
                'inicio_agendado_oncologia',
                'inicio_imuno',
                'inicio_retirada_guia'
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
