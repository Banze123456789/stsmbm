@extends('adminlte::page')

@section('title', 'Relatório de Tempo Médio - Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-3">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;color:#172554;">
                <i class="fas fa-chart-line text-primary mr-2"></i>Relatório de Tempo Médio — Protocolo de Mama
            </h1>
            <p class="mb-0" style="font-size:12px;color:#64748b;">
                Indicadores de acompanhamento, resultados de biópsia e encaminhamentos.
            </p>
        </div>
        <a href="{{ url('/protocolos') }}" class="btn btn-outline-secondary btn-sm mt-2 mt-md-0">
            <i class="fas fa-arrow-left mr-1"></i> Voltar ao painel
        </a>
    </div>
@stop

@section('content')
    <div class="card filter-card mb-3">
        <div class="card-body">
            <form method="GET" action="{{ route('protocolos.mama.relatorio.tempo.medio') }}">
                <div class="row align-items-end">
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <label for="data_inicio">Data inicial de inclusão</label>
                        <input type="date" name="data_inicio" id="data_inicio" class="form-control form-control-sm"
                            value="{{ $dataInicioFiltro ?? '' }}">
                    </div>
                    <div class="col-12 col-md-4 mb-2 mb-md-0">
                        <label for="data_fim">Data final de inclusão</label>
                        <input type="date" name="data_fim" id="data_fim" class="form-control form-control-sm"
                            value="{{ $dataFimFiltro ?? '' }}">
                    </div>
                    <div class="col-12 col-md-4 d-flex flex-wrap mt-2 mt-md-0">
                        <button type="submit" class="btn btn-primary btn-sm mr-2 mb-1">
                            <i class="fas fa-filter mr-1"></i> Filtrar relatório
                        </button>
                        <a href="{{ route('protocolos.mama.relatorio.tempo.medio') }}" class="btn btn-outline-secondary btn-sm mb-1">
                            <i class="fas fa-eraser mr-1"></i> Limpar
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="row">
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box metric-box metric-blue">
                <div class="inner">
                    <p>Pacientes no protocolo</p>
                    <h3>{{ number_format($totalPacientes, 0, ',', '.') }}</h3>
                    <span>Incluídos no período selecionado</span>
                </div>
                <div class="icon"><i class="fas fa-users"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box metric-box metric-red">
                <div class="inner">
                    <p>Casos positivos</p>
                    <h3>{{ number_format($casosPositivos, 0, ',', '.') }}</h3>
                    <span>{{ number_format($percentualPositivos, 1, ',', '.') }}% dos resultados registrados</span>
                </div>
                <div class="icon"><i class="fas fa-ribbon"></i></div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box metric-box metric-green">
                <div class="inner">
                    <p>Acompanhamento com mastologista</p>
                    <h3>{{ number_format($acompanhamentosMasto, 0, ',', '.') }}</h3>
                    <span>Casos nessa situação</span>
                </div>
                <div class="icon"><i class="fas fa-user-md"></i></div>
            </div>
        </div>
        {{-- <div class="col-12 col-sm-6 col-xl-3">
            <div class="small-box metric-box metric-purple">
                <div class="inner">
                    <p>Mamografias com BI-RADS</p>
                    <h3>{{ number_format($totalComBirads, 0, ',', '.') }}</h3>
                    <span>Com categoria registrada</span>
                </div>
                <div class="icon"><i class="fas fa-notes-medical"></i></div>
            </div>
        </div> --}}
    </div>

    <div class="section-heading">
        <h5><i class="far fa-clock mr-2"></i>Tempos Médios (em dias)</h5>
        <span>Somente registros com as duas datas preenchidas</span>
    </div>

    <div class="row average-row">
        @foreach ($temposMedios as $etapa)
            <div class="col-12 col-md-6 col-xl-3">
                <div class="average-card average-{{ $etapa['cor'] }}">
                    <div class="average-top">
                        <span class="step-number">{{ $etapa['numero'] }}</span>
                        <i class="{{ $etapa['icone'] }} average-icon"></i>
                    </div>
                    <div class="average-title">{{ $etapa['titulo'] }}</div>
                    <div class="average-value">
                        @if ($etapa['resultado']['media'] !== null)
                            {{ number_format($etapa['resultado']['media'], 1, ',', '.') }} <small>dias</small>
                        @else
                            <span class="no-data">Sem dados</span>
                        @endif
                    </div>
                    <div class="average-foot">Média de {{ number_format($etapa['resultado']['quantidade'], 0, ',', '.') }} pacientes</div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row mt-2">
        <div class="col-12 col-xl-6">
            <div class="card report-card h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-bar text-primary mr-2"></i>Distribuição de Mamografia BI-RADS</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover report-table mb-0">
                            <thead>
                                <tr>
                                    <th>Categoria BI-RADS</th>
                                    <th class="text-right">Quantidade</th>
                                    <th class="text-right">Percentual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($categoriasBirads as $birads)
                                    <tr>
                                        <td><span class="birads-dot birads-{{ $birads['categoria'] }}"></span> BI-RADS {{ $birads['categoria'] }}</td>
                                        <td class="text-right">{{ number_format($birads['quantidade'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($birads['percentual'], 1, ',', '.') }}%</td>
                                    </tr>
                                @endforeach
                                <tr class="table-total">
                                    <th>Total de pacientes com mamografia</th>
                                    <th class="text-right">{{ number_format($totalComBirads, 0, ',', '.') }}</th>
                                    <th class="text-right">{{ $totalComBirads > 0 ? '100,0%' : '0,0%' }}</th>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-xl-6 mt-3 mt-xl-0">
            <div class="card report-card h-100">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-chart-pie text-primary mr-2"></i>Resumo de Casos</h3>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover report-table mb-0">
                            <thead>
                                <tr>
                                    <th>Indicador</th>
                                    <th class="text-right">Quantidade</th>
                                    <th class="text-right">Percentual</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($resumoCasos as $item)
                                    <tr>
                                        <td>{{ $item['indicador'] }}</td>
                                        <td class="text-right">{{ number_format($item['quantidade'], 0, ',', '.') }}</td>
                                        <td class="text-right">{{ number_format($item['percentual'], 1, ',', '.') }}%</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="report-note mt-3">
        <i class="fas fa-info-circle mr-2"></i>
        Os dados consideram a data de inclusão da paciente no protocolo (<strong>data_inicio</strong>) no período selecionado.
        O percentual de casos positivos considera somente os registros com resultado de biópsia informado.
    </div>
@stop

@section('css')
    <style>
        .filter-card, .report-card {
            border: 1px solid #dbe4ee;
            border-radius: 9px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
        }
        .filter-card .card-body { padding: 14px 16px; }
        .filter-card label { display: block; margin-bottom: 5px; color: #475569; font-size: 12px; font-weight: 700; }
        .filter-card .form-control { border-color: #cbd5e1; border-radius: 6px; font-size: 12px; }
        .metric-box { min-height: 126px; margin-bottom: 14px; border-radius: 9px; box-shadow: 0 2px 7px rgba(15, 23, 42, .05); }
        .metric-box .inner { padding: 16px 15px; }
        .metric-box p { margin-bottom: 8px; font-size: 12px; font-weight: 700; }
        .metric-box h3 { margin-bottom: 4px; font-size: 27px; font-weight: 800; }
        .metric-box span { font-size: 11px; opacity: .85; }
        .metric-box .icon { top: 14px; right: 12px; }
        .metric-box .icon i { font-size: 42px; opacity: .18; }
        .metric-blue { background: #eff6ff; border-top: 3px solid #2563eb; color: #1e40af; }
        .metric-red { background: #fff1f2; border-top: 3px solid #e11d48; color: #9f1239; }
        .metric-green { background: #ecfdf5; border-top: 3px solid #059669; color: #065f46; }
        .metric-purple { background: #f5f3ff; border-top: 3px solid #7c3aed; color: #5b21b6; }
        .section-heading { display: flex; align-items: center; justify-content: space-between; gap: 10px; margin: 8px 0 12px; }
        .section-heading h5 { margin: 0; color: #172554; font-size: 15px; font-weight: 700; }
        .section-heading span { color: #64748b; font-size: 11px; }
        .average-row > div { margin-bottom: 12px; }
        .average-card { height: 100%; min-height: 185px; padding: 15px; border: 1px solid #e2e8f0; border-top: 3px solid #2563eb; border-radius: 9px; background: #fff; box-shadow: 0 2px 7px rgba(15, 23, 42, .04); }
        .average-top { display: flex; align-items: center; justify-content: space-between; }
        .step-number { display: inline-flex; align-items: center; justify-content: center; width: 29px; height: 29px; border-radius: 50%; background: #dbeafe; color: #1d4ed8; font-size: 13px; font-weight: 800; }
        .average-icon { font-size: 21px; opacity: .65; }
        .average-title { min-height: 42px; margin-top: 11px; color: #334155; font-size: 12px; font-weight: 700; line-height: 1.45; }
        .average-value { margin-top: 7px; color: #0f172a; font-size: 27px; font-weight: 800; line-height: 1.2; }
        .average-value small { font-size: 13px; font-weight: 600; }
        .average-foot { margin-top: 5px; color: #64748b; font-size: 11px; }
        .average-verde { border-top-color: #059669; }
        .average-verde .step-number { background: #d1fae5; color: #047857; }
        .average-verde .average-icon { color: #059669; }
        .average-laranja { border-top-color: #ea580c; }
        .average-laranja .step-number { background: #ffedd5; color: #c2410c; }
        .average-laranja .average-icon { color: #ea580c; }
        .average-roxo { border-top-color: #7c3aed; }
        .average-roxo .step-number { background: #ede9fe; color: #6d28d9; }
        .average-roxo .average-icon { color: #7c3aed; }
        .no-data { color: #94a3b8; font-size: 17px; font-weight: 600; }
        .report-card { overflow: hidden; }
        .report-card .card-header { padding: 12px 14px; background: #fff; border-bottom: 1px solid #e2e8f0; }
        .report-card .card-title { margin: 0; color: #172554; font-size: 14px; font-weight: 700; }
        .report-table { font-size: 12px; }
        .report-table thead th { padding: 10px 12px; background: #f8fafc; border-top: 0; color: #475569; font-size: 11px; white-space: nowrap; }
        .report-table td, .report-table tbody th { padding: 9px 12px; vertical-align: middle; }
        .report-table td.text-right, .report-table th.text-right { white-space: nowrap; }
        .table-total th { background: #eff6ff; color: #1e3a8a; }
        .birads-dot { display: inline-block; width: 8px; height: 8px; margin-right: 5px; border-radius: 50%; background: #94a3b8; }
        .birads-0 { background: #94a3b8; }
        .birads-1 { background: #16a34a; }
        .birads-2 { background: #65a30d; }
        .birads-3 { background: #eab308; }
        .birads-4 { background: #f97316; }
        .birads-5, .birads-6 { background: #dc2626; }
        .report-note { padding: 12px 14px; border: 1px solid #bfdbfe; border-radius: 7px; background: #eff6ff; color: #1e40af; font-size: 11px; line-height: 1.5; }
        @media (max-width: 767.98px) {
            .section-heading { align-items: flex-start; flex-direction: column; }
            .average-card { min-height: 165px; }
            .report-table { min-width: 420px; }
        }
        @media print {
            .main-header, .main-sidebar, .main-footer, .filter-card, .btn, .content-header { display: none !important; }
            .content-wrapper { margin-left: 0 !important; }
            .card, .average-card, .metric-box { break-inside: avoid; box-shadow: none !important; }
            .report-table { font-size: 10px; }
        }
    </style>
@stop
