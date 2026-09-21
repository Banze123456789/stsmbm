@extends('adminlte::page')

@section('title', 'Mapa de Calor de Atendimento')

@section('content_header')
<div class="sis20-page-header">
    <div class="sis20-title-wrap">
        <div class="sis20-title-icon">
            <i class="fas fa-fire"></i>
        </div>
        <div>
            <h1>Mapa de Calor - Volume de Pacientes por Horário</h1>
            <div class="sis20-subtitle">Visualize os horários de maior movimento de pacientes por dia da semana</div>
        </div>
    </div>

    <div class="sis20-breadcrumbs d-none d-md-flex">
        <span><i class="fas fa-home"></i> Início</span>
        <b>›</b>
        <span>Relatórios</span>
        <b>›</b>
        <span>Mapa de Calor</span>
    </div>

    <a href="{{ url('/painel-central') }}" class="btn sis20-btn-voltar">
        <i class="fas fa-arrow-left mr-1"></i> Voltar
    </a>
</div>
@stop

@section('content')
<div class="sis20-page">

    {{-- FILTROS + INDICADORES --}}
    <div class="sis20-filter-card">
        <form method="GET">
            <div class="sis20-filter-grid">
                <div class="sis20-field">
                    <label><span class="sis20-field-icon"><i class="far fa-calendar-alt"></i></span> Data Início</label>
                    <div class="sis20-input-wrap">
                        <input type="date" name="data_inicio" value="{{ $dataInicio }}" class="form-control">
                        <i class="far fa-calendar-alt"></i>
                    </div>
                </div>

                <div class="sis20-field">
                    <label><span class="sis20-field-icon"><i class="far fa-calendar-alt"></i></span> Data Fim</label>
                    <div class="sis20-input-wrap">
                        <input type="date" name="data_fim" value="{{ $dataFim }}" class="form-control">
                        <i class="far fa-calendar-alt"></i>
                    </div>
                </div>

                <div class="sis20-filter-action">
                    <button type="submit" class="btn btn-primary sis20-btn-filtrar">
                        <i class="fas fa-search mr-2"></i> Filtrar
                    </button>
                </div>

                <div class="sis20-metric sis20-metric-blue">
                    <div class="sis20-metric-icon"><i class="fas fa-users"></i></div>
                    <div class="sis20-metric-content">
                        <div class="sis20-metric-label">Total de Pacientes</div>
                        <div class="sis20-metric-value">{{ number_format($totalPacientes, 0, ',', '.') }}</div>
                        <div class="sis20-metric-caption">no período selecionado</div>
                    </div>
                </div>

                <div class="sis20-metric sis20-metric-green">
                    <div class="sis20-metric-icon"><i class="fas fa-chart-bar"></i></div>
                    <div class="sis20-metric-content">
                        <div class="sis20-metric-label">Horário de Pico</div>
                        <div class="sis20-metric-value" id="horarioPico">--</div>
                        <div class="sis20-metric-caption" id="horarioPicoPacientes">calculando...</div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    {{-- MAPA --}}
    <div class="sis20-heatmap-card">
        <div class="sis20-heatmap-head">
            <div class="sis20-section-title">
                <div class="sis20-section-icon"><i class="fas fa-chart-bar"></i></div>
                <div>
                    <h2>Volume de Pacientes por Dia da Semana e Horário</h2>
                    <p>Quanto mais intenso o tom, maior o número de pacientes atendidos</p>
                </div>
            </div>

            <div class="sis20-chart-tools">
                <button type="button" class="sis20-tool-btn" id="btnVisualizacao">
                    <i class="fas fa-chart-bar"></i>
                    <span>Visualização</span>
                    <i class="fas fa-chevron-down ml-1"></i>
                </button>
                <button type="button" class="sis20-tool-btn" id="btnDownload" title="Baixar gráfico">
                    <i class="fas fa-download"></i>
                </button>
                <button type="button" class="sis20-tool-btn" id="btnFullscreen" title="Tela cheia">
                    <i class="fas fa-expand"></i>
                </button>
                <button type="button" class="sis20-tool-btn" id="btnColumns" title="Alternar visualização">
                    <i class="fas fa-chart-column"></i>
                </button>
            </div>
        </div>

        <div class="sis20-chart-area" id="heatmapArea">
            <div id="heatmap"></div>
        </div>

        <div class="sis20-bottom-grid">
            {{-- LEGENDA --}}
            <div class="sis20-legend-card">
                <div class="sis20-bottom-title">
                    <div class="sis20-bottom-icon"><i class="fas fa-palette"></i></div>
                    <div>
                        <h3>Legenda de Intensidade</h3>
                        <p>Quantidade de pacientes por horário</p>
                    </div>
                </div>

                <div class="sis20-legend-grid">
                    <div class="sis20-legend-item"><span class="sis20-color c1"></span><div><strong>0 – 5</strong><small>Muito Baixo</small></div></div>
                    <div class="sis20-legend-item"><span class="sis20-color c2"></span><div><strong>6 – 15</strong><small>Baixo</small></div></div>
                    <div class="sis20-legend-item"><span class="sis20-color c3"></span><div><strong>16 – 30</strong><small>Médio</small></div></div>
                    <div class="sis20-legend-item"><span class="sis20-color c4"></span><div><strong>31 – 60</strong><small>Alto</small></div></div>
                    <div class="sis20-legend-item"><span class="sis20-color c5"></span><div><strong>61+</strong><small>Muito Alto</small></div></div>
                </div>
            </div>

            {{-- INSIGHTS --}}
            <div class="sis20-insights-card">
                <div class="sis20-bottom-title">
                    <div class="sis20-bottom-icon insight-icon"><i class="fas fa-lightbulb"></i></div>
                    <div><h3>Principais Insights</h3></div>
                </div>

                <div class="sis20-insight-row">
                    <i class="fas fa-arrow-up"></i>
                    <span>Maior movimento entre <strong id="insightFaixa">--</strong></span>
                </div>
                <div class="sis20-insight-row">
                    <i class="fas fa-calendar-day"></i>
                    <span><strong id="insightDia">--</strong> é o dia mais movimentado</span>
                </div>
                <div class="sis20-insight-row">
                    <i class="fas fa-arrow-down"></i>
                    <span>Menor fluxo durante a madrugada</span>
                </div>
            </div>
        </div>

        <div class="sis20-tip-bar">
            <div class="sis20-tip-text">
                <i class="fas fa-info-circle"></i>
                <span><strong>Dica:</strong> Utilize este mapa de calor para identificar os horários de maior demanda e melhor planejar sua equipe e recursos.</span>
            </div>
            <div class="sis20-periodo">Período selecionado: <strong>{{ $dataInicio }}</strong> até <strong>{{ $dataFim }}</strong></div>
        </div>
    </div>
</div>
@stop

@section('css')
<style>
    .sis20-page { margin-top: -4px; }

    .sis20-page-header {
        display:flex; align-items:center; gap:20px; margin-bottom:16px; flex-wrap:wrap;
    }
    .sis20-title-wrap { display:flex; align-items:center; gap:13px; flex:1; min-width:360px; }
    .sis20-title-icon {
        width:58px; height:58px; border-radius:16px; background:#fde1e4; color:#f44336;
        display:flex; align-items:center; justify-content:center; font-size:27px; flex:0 0 58px;
    }
    .sis20-page-header h1 { margin:0; font-size:25px; line-height:1.15; font-weight:700; color:#101d40; }
    .sis20-subtitle { margin-top:5px; font-size:13px; color:#49628b; }
    .sis20-breadcrumbs { align-items:center; gap:10px; font-size:12px; color:#52688d; white-space:nowrap; }
    .sis20-breadcrumbs b { color:#9aa9bd; font-size:17px; font-weight:400; }
    .sis20-breadcrumbs i { margin-right:4px; }
    .sis20-btn-voltar {
        height:46px; padding:0 19px; border:0; border-radius:10px; background:#e8eef7; color:#142142;
        font-weight:700; display:inline-flex; align-items:center; justify-content:center;
    }
    .sis20-btn-voltar:hover { background:#dbe5f3; color:#142142; }

    .sis20-filter-card, .sis20-heatmap-card {
        background:#fff; border:1px solid #dce6f2; border-radius:13px; box-shadow:0 4px 16px rgba(27,63,105,.06);
    }
    .sis20-filter-card { padding:16px; margin-bottom:16px; }
    .sis20-filter-grid { display:grid; grid-template-columns:1.05fr 1.05fr .72fr 1.08fr 1.08fr; gap:14px; align-items:end; }
    .sis20-field label { display:flex; align-items:center; gap:8px; margin:0 0 7px; color:#101d40; font-size:13px; font-weight:700; }
    .sis20-field-icon {
        width:31px; height:31px; border-radius:9px; background:#eaf1fb; color:#12234b;
        display:inline-flex; align-items:center; justify-content:center;
    }
    .sis20-input-wrap { position:relative; }
    .sis20-input-wrap input { height:42px; border:1px solid #cbd8e9; border-radius:8px; padding:0 42px 0 12px; font-size:14px; color:#152142; background:#fff; }
    .sis20-input-wrap > i { position:absolute; right:13px; top:50%; transform:translateY(-50%); color:#12234b; pointer-events:none; }
    .sis20-btn-filtrar { width:100%; height:42px; border-radius:8px; font-size:14px; font-weight:700; box-shadow:none; }

    .sis20-metric {
        min-height:108px; border:1px solid; border-radius:11px; padding:13px 15px; display:flex; align-items:center; gap:13px;
    }
    .sis20-metric-blue { border-color:#cfe0ff; background:#f4f8ff; }
    .sis20-metric-green { border-color:#d6efd9; background:#f2fbf4; }
    .sis20-metric-icon {
        width:61px; height:61px; border-radius:15px; display:flex; align-items:center; justify-content:center; font-size:29px; flex:0 0 61px;
    }
    .sis20-metric-blue .sis20-metric-icon { background:#dceaff; color:#1769e0; }
    .sis20-metric-green .sis20-metric-icon { background:#dff6e4; color:#15945a; }
    .sis20-metric-label { color:#48618b; font-size:12px; font-weight:600; }
    .sis20-metric-value { font-size:27px; line-height:1.05; font-weight:800; color:#1769e0; margin-top:3px; }
    .sis20-metric-green .sis20-metric-value { color:#087c4b; }
    .sis20-metric-caption { color:#48618b; font-size:10px; margin-top:3px; }

    .sis20-heatmap-card { padding:15px; }
    .sis20-heatmap-head { display:flex; justify-content:space-between; align-items:center; gap:15px; margin-bottom:10px; }
    .sis20-section-title { display:flex; align-items:center; gap:12px; min-width:0; }
    .sis20-section-icon, .sis20-bottom-icon {
        width:50px; height:50px; border-radius:12px; background:#e5f0ff; color:#1769e0;
        display:flex; align-items:center; justify-content:center; font-size:22px; flex:0 0 50px;
    }
    .sis20-section-title h2 { margin:0; color:#101d40; font-size:20px; font-weight:800; }
    .sis20-section-title p { margin:3px 0 0; color:#526b91; font-size:12px; }
    .sis20-chart-tools { display:flex; align-items:center; gap:9px; }
    .sis20-tool-btn { height:40px; min-width:40px; padding:0 12px; border:1px solid #dbe4ef; background:#fff; border-radius:9px; color:#172445; font-weight:600; font-size:12px; display:inline-flex; align-items:center; justify-content:center; }
    .sis20-tool-btn:hover { background:#f5f8fc; }
    #heatmap { width:100%; }
    .sis20-chart-area { width:100%; min-height:330px; }

    .sis20-bottom-grid { display:grid; grid-template-columns:2fr .88fr; gap:16px; margin-top:4px; }
    .sis20-legend-card, .sis20-insights-card { border:1px solid #dfe7f1; border-radius:11px; padding:14px; }
    .sis20-legend-card { background:#fff; }
    .sis20-insights-card { background:#f1f6fd; }
    .sis20-bottom-title { display:flex; align-items:center; gap:11px; margin-bottom:10px; }
    .sis20-bottom-icon { width:47px; height:47px; flex-basis:47px; font-size:20px; }
    .sis20-bottom-title h3 { margin:0; color:#101d40; font-size:16px; font-weight:800; }
    .sis20-bottom-title p { margin:2px 0 0; color:#526b91; font-size:11px; }
    .insight-icon { background:#dcecff; color:#1769e0; }
    .sis20-legend-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:10px; }
    .sis20-legend-item { min-height:67px; border:1px solid #dce5ef; border-radius:9px; display:flex; align-items:center; gap:10px; padding:9px 10px; }
    .sis20-color { width:40px; height:40px; border-radius:8px; flex:0 0 40px; }
    .sis20-color.c1 { background:#a6f28f; } .sis20-color.c2 { background:#ffe875; } .sis20-color.c3 { background:#ff9a55; } .sis20-color.c4 { background:#ff714b; } .sis20-color.c5 { background:#ff4f5b; }
    .sis20-legend-item strong { display:block; color:#142142; font-size:12px; }
    .sis20-legend-item small { display:block; color:#536b91; font-size:11px; margin-top:2px; }
    .sis20-insight-row { display:flex; align-items:center; gap:11px; color:#182648; font-size:12px; margin:12px 0; }
    .sis20-insight-row i { width:23px; text-align:center; font-size:16px; }
    .sis20-insight-row:nth-child(2) i { color:#ef3b36; } .sis20-insight-row:nth-child(3) i { color:#1769e0; } .sis20-insight-row:nth-child(4) i { color:#18a866; }
    .sis20-tip-bar { min-height:48px; margin-top:15px; padding:10px 13px; border:1px solid #c9ddfb; background:#edf5ff; border-radius:9px; display:flex; justify-content:space-between; align-items:center; gap:15px; color:#315587; font-size:11px; }
    .sis20-tip-text { display:flex; align-items:center; gap:8px; }
    .sis20-tip-text > i { color:#1769e0; font-size:16px; }
    .sis20-periodo { white-space:nowrap; }

    /* ApexCharts */
    #heatmap .apexcharts-title-text { fill:#101d40 !important; font-weight:800; }
    #heatmap .apexcharts-xaxis-label, #heatmap .apexcharts-yaxis-label { fill:#35517c !important; font-size:11px; font-weight:600; }
    #heatmap .apexcharts-tooltip { border-radius:8px !important; box-shadow:0 5px 20px rgba(0,0,0,.12) !important; }
    #heatmap .apexcharts-heatmap-rect { stroke:#fff !important; stroke-width:2px !important; rx:7 !important; }

    @media (max-width:1200px) {
        .sis20-filter-grid { grid-template-columns:1fr 1fr .7fr 1fr 1fr; }
        .sis20-legend-grid { grid-template-columns:repeat(5, minmax(110px,1fr)); overflow-x:auto; }
        .sis20-legend-item { min-width:115px; }
    }
    @media (max-width:992px) {
        .sis20-filter-grid { grid-template-columns:1fr 1fr; }
        .sis20-filter-action { grid-column:span 2; }
        .sis20-metric { min-height:86px; }
        .sis20-bottom-grid { grid-template-columns:1fr; }
    }
    @media (max-width:768px) {
        .sis20-page-header { gap:10px; }
        .sis20-title-wrap { min-width:0; width:100%; }
        .sis20-title-icon { width:46px; height:46px; flex-basis:46px; border-radius:12px; font-size:22px; }
        .sis20-page-header h1 { font-size:18px; }
        .sis20-subtitle { font-size:10px; }
        .sis20-btn-voltar { height:38px; width:100%; }
        .sis20-filter-card, .sis20-heatmap-card { border-radius:10px; padding:10px; }
        .sis20-filter-grid { grid-template-columns:1fr; gap:10px; }
        .sis20-filter-action { grid-column:auto; }
        .sis20-heatmap-head { align-items:flex-start; flex-direction:column; }
        .sis20-section-title h2 { font-size:16px; }
        .sis20-section-title p { font-size:10px; }
        .sis20-chart-tools { width:100%; justify-content:flex-end; }
        .sis20-tool-btn span { display:none; }
        .sis20-chart-area { min-height:280px; overflow-x:auto; }
        #heatmap { min-width:760px; }
        .sis20-legend-grid { display:flex; overflow-x:auto; }
        .sis20-legend-item { min-width:145px; }
        .sis20-tip-bar { align-items:flex-start; flex-direction:column; }
        .sis20-periodo { white-space:normal; }
    }
</style>
@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const series = @json($series);

    const options = {
        series: series,
        chart: {
            height: 335,
            type: 'heatmap',
            toolbar: { show: false },
            background: 'transparent',
            fontFamily: 'inherit',
            animations: { enabled: true }
        },
        dataLabels: {
            enabled: true,
            style: { fontSize: '11px', fontWeight: 700, colors: ['#101d40'] }
        },
        stroke: { width: 2, colors: ['#ffffff'] },
        plotOptions: {
            heatmap: {
                radius: 7,
                enableShades: false,
                colorScale: {
                    ranges: [
                        { from: 0, to: 5, name: 'Muito Baixo', color: '#a6f28f' },
                        { from: 6, to: 15, name: 'Baixo', color: '#ffe875' },
                        { from: 16, to: 30, name: 'Médio', color: '#ff9a55' },
                        { from: 31, to: 60, name: 'Alto', color: '#ff714b' },
                        { from: 61, to: 9999, name: 'Muito Alto', color: '#ff4f5b' }
                    ]
                }
            }
        },
        xaxis: {
            labels: { rotate: 0, style: { fontSize: '10px', fontWeight: 600 } },
            axisBorder: { show: false },
            axisTicks: { show: false },
            tooltip: { enabled: false }
        },
        yaxis: {
            labels: { style: { fontSize: '11px', fontWeight: 700 } }
        },
        grid: { padding: { top: 0, right: 5, bottom: 0, left: 8 } },
        tooltip: {
            y: { formatter: function (val) { return val + ' pacientes'; } }
        },
        legend: { show: false },
        title: { text: undefined }
    };

    const chart = new ApexCharts(document.querySelector('#heatmap'), options);
    chart.render().then(function () {
        atualizarInsights(series);
    });

    function atualizarInsights(seriesData) {
        let total = 0;
        let pico = { valor: -1, hora: '--' };
        let diaMaior = { nome: '--', total: -1 };
        const horas = {};

        (seriesData || []).forEach(function (linha) {
            let totalDia = 0;
            (linha.data || []).forEach(function (ponto) {
                const valor = Number(ponto.y || 0);
                const hora = ponto.x || '--';
                total += valor;
                totalDia += valor;
                horas[hora] = (horas[hora] || 0) + valor;
                if (valor > pico.valor) pico = { valor: valor, hora: hora };
            });
            if (totalDia > diaMaior.total) diaMaior = { nome: linha.name || '--', total: totalDia };
        });

        let horaMediaPico = '--';
        let maiorHoraTotal = -1;
        Object.keys(horas).forEach(function (hora) {
            if (horas[hora] > maiorHoraTotal) {
                maiorHoraTotal = horas[hora];
                horaMediaPico = hora;
            }
        });

        document.getElementById('horarioPico').textContent = pico.hora;
        document.getElementById('horarioPicoPacientes').textContent = pico.valor >= 0 ? pico.valor + ' pacientes' : 'sem dados';
        document.getElementById('insightDia').textContent = diaMaior.nome;

        if (horaMediaPico !== '--') {
            const indice = Object.keys(horas).indexOf(horaMediaPico);
            const chaves = Object.keys(horas);
            const inicio = Math.max(0, indice - 1);
            const fim = Math.min(chaves.length - 1, indice + 1);
            document.getElementById('insightFaixa').textContent = chaves[inicio] + ' e ' + chaves[fim];
        }
    }

    document.getElementById('btnDownload').addEventListener('click', function () {
        chart.dataURI().then(function (uri) {
            const link = document.createElement('a');
            link.href = uri.imgURI;
            link.download = 'mapa-calor-atendimento.png';
            link.click();
        });
    });

    document.getElementById('btnFullscreen').addEventListener('click', function () {
        const area = document.getElementById('heatmapArea');
        if (document.fullscreenElement) document.exitFullscreen();
        else if (area.requestFullscreen) area.requestFullscreen();
    });

    document.getElementById('btnColumns').addEventListener('click', function () {
        chart.updateOptions({ chart: { height: 335 } });
    });

    document.getElementById('btnVisualizacao').addEventListener('click', function () {
        const area = document.getElementById('heatmapArea');
        area.classList.toggle('sis20-chart-highlight');
    });
});
</script>
@stop
