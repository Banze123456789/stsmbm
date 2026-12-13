<style>
/* ============================================================
   TRANSPORTES — VISÃO GERAL
   Layout visual baseado na referência aprovada.
   Dados, IDs, rotas, atualização e eventos permanecem iguais.
   ============================================================ */
#transportes-consolidado-widget {
    margin: 0 !important;
}
#transportes-consolidado-widget.transportes-dashboard {
    border: 0 !important;
    border-radius: 14px !important;
    overflow: hidden !important;
    background: #0b2c63 !important;
    box-shadow: 0 6px 22px rgba(8, 42, 91, .14) !important;
}
/* Cabeçalho */
#transportes-consolidado-widget .transportes-dashboard-header {
    min-height: 78px !important;
    padding: 12px 16px !important;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 14px !important;
    color: #fff !important;
    background: linear-gradient(135deg, #0a2a60 0%, #123e86 55%, #0d5cc7 100%) !important;
    border: 0 !important;
}
#transportes-consolidado-widget .transportes-dashboard-title {
    flex: 1 1 auto;
    min-width: 0;
    display: flex;
    align-items: center;
    gap: 11px;
}
#transportes-consolidado-widget .transportes-dashboard-title-icon {
    width: 46px;
    height: 46px;
    flex: 0 0 46px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: #087ef0;
    color: #fff;
    font-size: 1.22rem;
    box-shadow: 0 5px 14px rgba(0, 126, 240, .28);
}
#transportes-consolidado-widget .transportes-dashboard-title h3 {
    margin: 0;
    color: #fff;
    font-size: 1.08rem;
    line-height: 1.1;
    font-weight: 800;
}
#transportes-consolidado-widget .transportes-dashboard-title small {
    display: block;
    margin-top: 4px;
    color: rgba(255,255,255,.72);
    font-size: .67rem;
    line-height: 1.1;
}
#transportes-consolidado-widget .transportes-dashboard-period {
    flex: 0 0 auto;
    height: 46px;
    min-width: 145px;
    padding: 6px 11px;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid rgba(255,255,255,.10);
    border-radius: 9px;
    background: rgba(255,255,255,.08);
    color: #fff;
}
#transportes-consolidado-widget .transportes-dashboard-period i {
    font-size: .9rem;
    color: #fff;
}
#transportes-consolidado-widget .transportes-dashboard-period strong {
    display: block;
    font-size: .65rem;
    line-height: 1.1;
}
#transportes-consolidado-widget .transportes-dashboard-period span {
    display: block;
    margin-top: 2px;
    color: rgba(255,255,255,.65);
    font-size: .48rem;
    line-height: 1;
}
#transportes-consolidado-widget .transportes-dashboard-tools {
    margin-left: auto !important;
    flex: 0 0 auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 4px !important;
    width: auto !important;
    float: none !important;
    position: relative !important;
    right: 0 !important;
    left: auto !important;
}
#transportes-consolidado-widget .transportes-dashboard-tools .btn-tool {
    width: 30px !important;
    height: 30px !important;
    padding: 0 !important;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff !important;
    border: 1px solid rgba(255,255,255,.13) !important;
    border-radius: 8px !important;
    background: rgba(255,255,255,.06) !important;
}
#transportes-consolidado-widget .transportes-dashboard-tools .btn-tool:hover {
    background: rgba(255,255,255,.14) !important;
}
/* Corpo */
#transportes-consolidado-widget .transportes-dashboard-body {
    padding: 12px !important;
    background: #0b2c63 !important;
}
/* KPIs */
#transportes-consolidado-widget .transportes-kpis {
    display: grid;
    grid-template-columns: repeat(3, minmax(0, 1fr));
    gap: 10px;
    margin-bottom: 10px;
}
#transportes-consolidado-widget .transportes-kpi {
    position: relative;
    min-height: 92px;
    padding: 13px 15px;
    overflow: hidden;
    border: 0;
    border-radius: 9px;
    color: #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,.10);
}
#transportes-consolidado-widget .transportes-kpi-blue {
    background: linear-gradient(135deg,#0789f6,#0877e8);
}
#transportes-consolidado-widget .transportes-kpi-green {
    background: linear-gradient(135deg,#08b86a,#08a65f);
}
#transportes-consolidado-widget .transportes-kpi-red {
    background: linear-gradient(135deg,#f32f49,#ed1835);
}
#transportes-consolidado-widget .transportes-kpi-content {
    position: relative;
    z-index: 2;
}
#transportes-consolidado-widget .transportes-kpi-icon {
    width: 42px;
    height: 42px;
    margin-bottom: 5px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: rgba(255,255,255,.18);
    font-size: 1.08rem;
}
#transportes-consolidado-widget .transportes-kpi-value {
    margin: 0;
    color: #fff;
    font-size: 1.95rem;
    line-height: .95;
    font-weight: 800;
}
#transportes-consolidado-widget .transportes-kpi-label {
    margin: 5px 0 0;
    color: rgba(255,255,255,.92);
    font-size: .67rem;
    font-weight: 600;
}
#transportes-consolidado-widget .transportes-kpi-watermark {
    position: absolute;
    right: 13px;
    bottom: 7px;
    color: rgba(255,255,255,.11);
    font-size: 3.1rem;
    line-height: 1;
}
/* Gráficos */
#transportes-consolidado-widget .transportes-charts {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1.38fr);
    gap: 10px;
}
#transportes-consolidado-widget .transportes-chart-card {
    min-width: 0;
    border: 0 !important;
    border-radius: 9px !important;
    overflow: hidden;
    background: #fff !important;
    box-shadow: 0 3px 12px rgba(0,0,0,.10) !important;
}
#transportes-consolidado-widget .transportes-chart-header {
    min-height: 48px;
    padding: 10px 13px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    border-bottom: 1px solid #edf1f6;
    background: #fff;
}
#transportes-consolidado-widget .transportes-chart-title {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #102d68;
    font-size: .82rem;
    font-weight: 800;
}
#transportes-consolidado-widget .transportes-chart-title i {
    color: #087ef0;
    font-size: .9rem;
}
#transportes-consolidado-widget .transportes-chart-filter {
    padding: 5px 8px;
    display: flex;
    align-items: center;
    gap: 5px;
    border-radius: 7px;
    background: #eef6ff;
    color: #163b76;
    font-size: .55rem;
    font-weight: 700;
}
#transportes-consolidado-widget .transportes-chart-body {
    min-height: 268px;
    padding: 9px 11px 10px;
}
#transportes-consolidado-widget .transportes-pie-layout {
    height: 248px;
    display: grid;
    grid-template-columns: minmax(145px, .92fr) minmax(150px, 1.08fr);
    align-items: center;
    gap: 7px;
}
#transportes-consolidado-widget .transportes-pie-canvas {
    position: relative;
    height: 225px;
    min-width: 0;
}
#transportes-consolidado-widget #transportesConsolidadoPorTipo {
    width: 100% !important;
    height: 100% !important;
}
#transportes-consolidado-widget .transportes-tipo-total {
    position: absolute;
    inset: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    pointer-events: none;
    transform: translateX(-1px);
}
#transportes-consolidado-widget .transportes-tipo-total strong {
    color: #102d68;
    font-size: 1.65rem;
    line-height: 1;
}
#transportes-consolidado-widget .transportes-tipo-total span {
    margin-top: 3px;
    color: #60738e;
    font-size: .61rem;
    font-weight: 600;
}
#transportes-consolidado-widget .transportes-tipo-legenda {
    display: flex;
    flex-direction: column;
    gap: 6px;
}
#transportes-consolidado-widget .transportes-tipo-item {
    min-height: 43px;
    padding: 5px 6px;
    display: grid;
    grid-template-columns: 34px minmax(0,1fr) auto;
    align-items: center;
    gap: 7px;
    border-bottom: 1px solid #edf1f6;
}
#transportes-consolidado-widget .transportes-tipo-item:last-child {
    border-bottom: 0;
}
#transportes-consolidado-widget .transportes-tipo-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    color: #fff;
    font-size: .8rem;
}
#transportes-consolidado-widget .transportes-tipo-blue .transportes-tipo-icon {
    background: #1689f5;
}
#transportes-consolidado-widget .transportes-tipo-pink .transportes-tipo-icon {
    background: #f04a6c;
}
#transportes-consolidado-widget .transportes-tipo-orange .transportes-tipo-icon {
    background: #ff941f;
}
#transportes-consolidado-widget .transportes-tipo-name {
    min-width: 0;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
    color: #102d68;
    font-size: .68rem;
    font-weight: 700;
}
#transportes-consolidado-widget .transportes-tipo-value {
    min-width: 29px;
    text-align: right;
    color: #102d68;
    font-size: .69rem;
    font-weight: 800;
}
#transportes-consolidado-widget .transportes-tipo-percent {
    min-width: 37px;
    margin-left: 2px;
    padding: 4px 5px;
    border-radius: 7px;
    text-align: center;
    font-size: .53rem;
    font-weight: 800;
}
#transportes-consolidado-widget .transportes-tipo-blue .transportes-tipo-percent {
    color: #087ef0;
    background: #e8f4ff;
}
#transportes-consolidado-widget .transportes-tipo-pink .transportes-tipo-percent {
    color: #ef345b;
    background: #ffeaf0;
}
#transportes-consolidado-widget .transportes-tipo-orange .transportes-tipo-percent {
    color: #e77d08;
    background: #fff0dd;
}
#transportes-consolidado-widget .transportes-line-wrap {
    position: relative;
    height: 248px;
    width: 100%;
}
#transportes-consolidado-widget #transportesConsolidadoPorMes {
    width: 100% !important;
    height: 100% !important;
}
/* Responsivo */
@media (max-width: 1050px) {
    #transportes-consolidado-widget .transportes-charts {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 760px) {
    #transportes-consolidado-widget .transportes-dashboard-header {
        align-items: flex-start;
    }
    #transportes-consolidado-widget .transportes-dashboard-period {
        display: none;
    }
    #transportes-consolidado-widget .transportes-kpis {
        grid-template-columns: 1fr;
    }
    #transportes-consolidado-widget .transportes-pie-layout {
        grid-template-columns: 1fr;
        height: auto;
    }
    #transportes-consolidado-widget .transportes-pie-canvas {
        height: 205px;
    }
    #transportes-consolidado-widget .transportes-tipo-legenda {
        padding-bottom: 5px;
    }
}
/* ============================================================
   NAVEGAÇÃO DO GRÁFICO MENSAL
   ============================================================ */
#transportes-consolidado-widget .transportes-chart-title-area {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    min-width: 0;
}
#transportes-consolidado-widget .transportes-chart-title-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
}
#transportes-consolidado-widget .transportes-chart-title-subtitle {
    margin-top: 3px;
    color: #6b7d96;
    font-size: .58rem;
    font-weight: 600;
    line-height: 1.1;
}
#transportes-consolidado-widget .transportes-chart-filter-geral {
    flex: 0 0 auto;
}
#transportes-consolidado-widget .transportes-mes-navegacao {
    display: flex;
    align-items: center;
    gap: 7px;
    margin-left: auto;
    flex: 0 0 auto;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-mes {
    width: 31px;
    height: 31px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 1px solid #d8e1ee;
    border-radius: 8px;
    background: #fff;
    color: #163b76;
    cursor: pointer;
    transition: all .15s ease;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-mes:hover:not(:disabled) {
    background: #eef6ff;
    border-color: #b9d9f5;
    color: #087ef0;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-mes:disabled {
    opacity: .45;
    cursor: not-allowed;
}
#transportes-consolidado-widget .transportes-mes-navegacao .mes-selecionado {
    min-width: 174px;
    height: 31px;
    padding: 0 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border-radius: 8px;
    background: #eef6ff;
    color: #163b76;
    font-size: .62rem;
    font-weight: 800;
    white-space: nowrap;
}
#transportes-consolidado-widget .transportes-mes-navegacao .mes-selecionado i {
    color: #087ef0;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-hoje {
    height: 31px;
    margin-left: 1px;
    padding: 0 12px;
    border: 1px solid transparent;
    border-radius: 8px;
    background: #e4f1ff;
    color: #087ef0;
    font-size: .58rem;
    font-weight: 800;
    cursor: pointer;
    transition: all .15s ease;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-hoje:hover:not(:disabled) {
    background: #d7ebff;
}
#transportes-consolidado-widget .transportes-mes-navegacao .btn-hoje:disabled {
    opacity: .65;
    cursor: default;
}
#transportes-consolidado-widget .transportes-mes-total {
    height: 31px;
    margin-left: 6px;
    padding: 0 11px;
    display: inline-flex;
    align-items: center;
    gap: 7px;
    border-left: 1px solid #dce4ef;
    color: #163b76;
    font-size: .58rem;
    white-space: nowrap;
}
#transportes-consolidado-widget .transportes-mes-total i {
    color: #087ef0;
    font-size: .82rem;
}
#transportes-consolidado-widget .transportes-mes-total strong {
    font-size: .78rem;
    font-weight: 800;
}
@media (max-width: 900px) {
    #transportes-consolidado-widget .transportes-chart-header {
        flex-wrap: wrap;
    }
    #transportes-consolidado-widget .transportes-mes-navegacao {
        width: 100%;
        justify-content: flex-end;
        margin-left: 0;
    }
}
</style>
<div
    id="transportes-consolidado-widget"
    class="card card-outline card-primary shadow-sm transportes-dashboard"
>
    <div class="card-header transportes-dashboard-header">
        <div class="transportes-dashboard-title">
            <div class="transportes-dashboard-title-icon">
                <i class="fas fa-truck-moving"></i>
            </div>
            <div>
                <h3>Transportes — Visão Geral</h3>
                <small>Indicadores e análises das solicitações de transporte</small>
            </div>
        </div>
        <div class="card-tools transportes-dashboard-tools">
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse"
                title="Minimizar"
            >
                <i class="fas fa-minus"></i>
            </button>
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="maximize"
                title="Maximizar"
            >
                <i class="fas fa-expand"></i>
            </button>
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="remove"
                title="Fechar"
            >
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>
    <div class="transportes-dashboard-body">
        <div class="transportes-kpis">
            <div class="transportes-kpi transportes-kpi-blue">
                <div class="transportes-kpi-content">
                    <div class="transportes-kpi-icon">
                        <i class="fas fa-list-alt"></i>
                    </div>
                    <h3
                        id="transportesConsolidadoSolicitacoes"
                        class="transportes-kpi-value"
                    >
                        {{ number_format($dados['solicitacoes'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="transportes-kpi-label">
                        Total de solicitações
                    </p>
                </div>
                <i class="fas fa-chart-bar transportes-kpi-watermark"></i>
            </div>
            <div class="transportes-kpi transportes-kpi-green">
                <div class="transportes-kpi-content">
                    <div class="transportes-kpi-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3
                        id="transportesConsolidadoAgendadas"
                        class="transportes-kpi-value"
                    >
                        {{ number_format($dados['agendadas'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="transportes-kpi-label">
                        Agendadas
                    </p>
                </div>
                <i class="fas fa-calendar-check transportes-kpi-watermark"></i>
            </div>
            <div class="transportes-kpi transportes-kpi-red">
                <div class="transportes-kpi-content">
                    <div class="transportes-kpi-icon">
                        <i class="fas fa-ban"></i>
                    </div>
                    <h3
                        id="transportesConsolidadoCanceladas"
                        class="transportes-kpi-value"
                    >
                        {{ number_format($dados['canceladas'] ?? 0, 0, ',', '.') }}
                    </h3>
                    <p class="transportes-kpi-label">
                        Canceladas
                    </p>
                </div>
                <i class="fas fa-chart-bar transportes-kpi-watermark"></i>
            </div>
        </div>
        <div class="transportes-charts">
            <div class="transportes-chart-card">
                <div class="transportes-chart-header">
                    <div class="transportes-chart-title">
                        <i class="fas fa-chart-pie"></i>
                        <span>Solicitações por tipo</span>
                    </div>
                    <div class="transportes-chart-filter">
                        <i class="fas fa-globe"></i>
                        Geral
                    </div>
                </div>
                <div class="transportes-chart-body">
                    <div class="transportes-pie-layout">
                        <div class="transportes-pie-canvas">
                            <canvas id="transportesConsolidadoPorTipo"></canvas>
                            <div class="transportes-tipo-total">
                                <strong id="transportesConsolidadoTipoTotal">0</strong>
                                <span>Total</span>
                            </div>
                        </div>
                        <div
                            id="transportesConsolidadoLegendaTipo"
                            class="transportes-tipo-legenda"
                        ></div>
                    </div>
                </div>
            </div>
            <div class="transportes-chart-card">
                <div class="transportes-chart-header">
                    <div class="transportes-chart-title-area">
                        <div class="transportes-chart-title">
                            <i class="fas fa-chart-line"></i>
                            <div class="transportes-chart-title-text">
                                <span>Evolução mensal</span>
                                <small class="transportes-chart-title-subtitle">Solicitações por dia</small>
                            </div>
                        </div>
                        <div class="transportes-chart-filter transportes-chart-filter-geral">
                            <i class="fas fa-globe"></i>
                            Geral
                        </div>
                    </div>
                    <div class="transportes-mes-navegacao">
                        <button type="button" class="btn-mes" id="transportesConsolidadoMesAnterior" title="Mês anterior" aria-label="Mês anterior">
                            <i class="fas fa-chevron-left"></i>
                        </button>
                        <span class="mes-selecionado" id="transportesConsolidadoMesSelecionado">
                            <i class="far fa-calendar-alt"></i> Mês atual
                        </span>
                        <button type="button" class="btn-mes" id="transportesConsolidadoMesProximo" title="Próximo mês" aria-label="Próximo mês">
                            <i class="fas fa-chevron-right"></i>
                        </button>
                        <button type="button" class="btn-hoje" id="transportesConsolidadoMesHoje">Hoje</button>
                        <div class="transportes-mes-total" title="Total de solicitações no mês selecionado">
                            <i class="fas fa-chart-bar"></i>
                            <span><strong id="transportesConsolidadoMesTotal">0</strong> solicitações no mês</span>
                        </div>
                    </div>
                </div>
                <div class="transportes-chart-body">
                    <div class="transportes-line-wrap">
                        <canvas id="transportesConsolidadoPorMes"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script type="application/json" id="transportesConsolidadoDados">@json($dados)</script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
<script>
(function () {
    const mapaTipos = {
        1: 'Passageiro',
        2: 'Motoboy',
        3: 'Remanejamento'
    };
    const meses = [
        'Jan','Fev','Mar','Abr','Mai','Jun',
        'Jul','Ago','Set','Out','Nov','Dez'
    ];
    const nomesMesesCompletos = [
        'Janeiro', 'Fevereiro', 'Março',
        'Abril', 'Maio', 'Junho',
        'Julho', 'Agosto', 'Setembro',
        'Outubro', 'Novembro', 'Dezembro'
    ];
    const agoraGrafico = new Date();
    const mesAtualGrafico = agoraGrafico.getMonth() + 1;
    const anoAtualGrafico = agoraGrafico.getFullYear();
    let mesGraficoAtual = mesAtualGrafico;
    let anoGraficoAtual = anoAtualGrafico;
    let chartTipo = null;
    let chartMes = null;
    let dadosDiaAtual = [];
    function numero(valor) {
        return Number(valor ?? 0).toLocaleString('pt-BR');
    }
    function atualizarLegendaTipo(dadosTipo) {
        const legenda =
            document.getElementById(
                'transportesConsolidadoLegendaTipo'
            );
        const totalElemento =
            document.getElementById(
                'transportesConsolidadoTipoTotal'
            );
        if (!legenda) return;
        const total = dadosTipo.reduce(
            function (soma, item) {
                return soma + Number(item.total || 0);
            },
            0
        );
        if (totalElemento) {
            totalElemento.textContent = numero(total);
        }
        const configuracoes = {
            1: {
                nome: 'Passageiro',
                icone: 'fas fa-users',
                classe: 'transportes-tipo-blue'
            },
            2: {
                nome: 'Motoboy',
                icone: 'fas fa-motorcycle',
                classe: 'transportes-tipo-pink'
            },
            3: {
                nome: 'Remanejamento',
                icone: 'fas fa-exchange-alt',
                classe: 'transportes-tipo-orange'
            }
        };
        legenda.innerHTML = dadosTipo.map(function (item) {
            const config =
                configuracoes[item.tipo_servico_id] || {
                    nome: mapaTipos[item.tipo_servico_id] ?? 'Outros',
                    icone: 'fas fa-route',
                    classe: 'transportes-tipo-blue'
                };
            const valor = Number(item.total || 0);
            const percentual =
                total > 0
                    ? Math.round((valor / total) * 100)
                    : 0;
            return `
                <div class="transportes-tipo-item ${config.classe}">
                    <div class="transportes-tipo-icon">
                        <i class="${config.icone}"></i>
                    </div>
                    <div class="transportes-tipo-name" title="${config.nome}">
                        ${config.nome}
                    </div>
                    <div class="transportes-tipo-value">
                        ${numero(valor)}
                    </div>
                    <div class="transportes-tipo-percent">
                        ${percentual}%
                    </div>
                </div>
            `;
        }).join('');
    }
    function atualizarCards(dados) {
        const solicitacoes = document.getElementById('transportesConsolidadoSolicitacoes');
        const agendadas = document.getElementById('transportesConsolidadoAgendadas');
        const canceladas = document.getElementById('transportesConsolidadoCanceladas');
        if (solicitacoes) solicitacoes.textContent = numero(dados.solicitacoes);
        if (agendadas) agendadas.textContent = numero(dados.agendadas);
        if (canceladas) canceladas.textContent = numero(dados.canceladas);
    }
    function atualizarGraficos(dados) {
        const dadosTipo = Array.isArray(dados.por_tipo) ? dados.por_tipo : [];
        atualizarLegendaTipo(dadosTipo);
        if (chartTipo) {
            chartTipo.data.labels = dadosTipo.map(
                item => mapaTipos[item.tipo_servico_id] ?? 'Outros'
            );
            chartTipo.data.datasets[0].data = dadosTipo.map(
                item => Number(item.total)
            );
            chartTipo.update();
        }
        dadosDiaAtual = Array.isArray(dados.por_dia) ? dados.por_dia : [];
        atualizarGraficoMensal();
    }
    function montarDadosMesSelecionado() {
        const quantidadeDias = new Date(
            anoGraficoAtual,
            mesGraficoAtual,
            0
        ).getDate();
        const porDia = {};
        dadosDiaAtual
            .filter(function (item) {
                return Number(item.mes) === mesGraficoAtual;
            })
            .forEach(function (item) {
                porDia[Number(item.dia)] = Number(item.total);
            });
        const labels = [];
        const valores = [];
        for (let dia = 1; dia <= quantidadeDias; dia++) {
            labels.push(String(dia).padStart(2, '0'));
            valores.push(porDia[dia] ?? 0);
        }
        return { labels: labels, valores: valores };
    }
    function atualizarTotalGraficoMensal() {
        const elemento = document.getElementById(
            'transportesConsolidadoMesTotal'
        );
        if (!elemento) return;
        const total = dadosDiaAtual
            .filter(function (item) {
                return Number(item.mes) === mesGraficoAtual;
            })
            .reduce(function (soma, item) {
                return soma + Number(item.total || 0);
            }, 0);
        elemento.textContent = numero(total);
    }
    function atualizarTituloGraficoMensal() {
        const elemento = document.getElementById(
            'transportesConsolidadoMesSelecionado'
        );
        if (!elemento) return;
        elemento.innerHTML =
            '<i class="far fa-calendar-alt"></i> ' +
            nomesMesesCompletos[mesGraficoAtual - 1] +
            ' de ' +
            anoGraficoAtual;
    }
    function atualizarBotoesGraficoMensal() {
        const anterior = document.getElementById(
            'transportesConsolidadoMesAnterior'
        );
        const proximo = document.getElementById(
            'transportesConsolidadoMesProximo'
        );
        const hoje = document.getElementById(
            'transportesConsolidadoMesHoje'
        );
        if (anterior) {
            anterior.disabled = mesGraficoAtual <= 1;
        }
        if (proximo) {
            proximo.disabled =
                anoGraficoAtual > anoAtualGrafico ||
                (
                    anoGraficoAtual === anoAtualGrafico &&
                    mesGraficoAtual >= mesAtualGrafico
                );
        }
        if (hoje) {
            hoje.disabled =
                anoGraficoAtual === anoAtualGrafico &&
                mesGraficoAtual === mesAtualGrafico;
        }
    }
    function atualizarGraficoMensal() {
        if (!chartMes) return;
        const dadosMesSelecionado = montarDadosMesSelecionado();
        chartMes.data.labels = dadosMesSelecionado.labels;
        chartMes.data.datasets[0].data = dadosMesSelecionado.valores;
        chartMes.update();
        atualizarTituloGraficoMensal();
        atualizarBotoesGraficoMensal();
        atualizarTotalGraficoMensal();
    }
    function selecionarMesGrafico(mes, ano) {
        mesGraficoAtual = mes;
        anoGraficoAtual = ano;
        atualizarGraficoMensal();
    }
    function aplicarDados(dados) {
        if (!dados) return;
        atualizarCards(dados);
        atualizarGraficos(dados);
    }
    if (typeof Chart === 'undefined') {
        console.error('Chart.js não foi carregado.');
        return;
    }
    const canvasTipo = document.getElementById('transportesConsolidadoPorTipo');
    const canvasMes = document.getElementById('transportesConsolidadoPorMes');
    if (canvasTipo) {
        const dadosTipo = @json($dados['por_tipo'] ?? []);
        chartTipo = new Chart(canvasTipo, {
            type: 'doughnut',
            data: {
                labels: dadosTipo.map(
                    item => mapaTipos[item.tipo_servico_id] ?? 'Outros'
                ),
                datasets: [{
                    data: dadosTipo.map(
                        item => Number(item.total)
                    ),
                    backgroundColor: [
                        '#1689f5',
                        '#f04a6c',
                        '#ff941f'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '62%',
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return ' ' + context.label + ': ' +
                                    numero(context.raw);
                            }
                        }
                    }
                }
            }
        });
        atualizarLegendaTipo(dadosTipo);
    }
    if (canvasMes) {
        dadosDiaAtual = @json($dados['por_dia'] ?? []);
        const dadosMesInicial = montarDadosMesSelecionado();
        chartMes = new Chart(canvasMes, {
            type: 'line',
            data: {
                labels: dadosMesInicial.labels,
                datasets: [{
                    label: 'Solicitações',
                    data: dadosMesInicial.valores,
                    borderColor: '#1689f5',
                    backgroundColor: 'rgba(22,137,245,.14)',
                    pointBackgroundColor: '#1689f5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 3,
                    pointHoverRadius: 5,
                    borderWidth: 3,
                    tension: 0.35,
                    fill: true
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: {
                    intersect: false,
                    mode: 'index'
                },
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        displayColors: false,
                        callbacks: {
                            title: function (items) {
                                const dia = items[0]?.label ?? '';
                                return 'Dia ' + dia + ' de ' +
                                    nomesMesesCompletos[mesGraficoAtual - 1];
                            },
                            label: function (context) {
                                return ' ' +
                                    numero(context.raw) +
                                    ' solicitações';
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: {
                            color: 'rgba(16,45,104,.07)'
                        },
                        ticks: {
                            autoSkip: true,
                            maxTicksLimit: 16,
                            color: '#61728c',
                            font: {
                                size: 9,
                                weight: '600'
                            }
                        },
                        border: {
                            display: false
                        }
                    },
                    y: {
                        beginAtZero: true,
                        ticks: {
                            precision: 0,
                            color: '#61728c',
                            font: {
                                size: 9
                            }
                        },
                        grid: {
                            color: 'rgba(16,45,104,.09)'
                        },
                        border: {
                            display: false
                        }
                    }
                }
            }
        });
        atualizarTituloGraficoMensal();
        atualizarBotoesGraficoMensal();
        atualizarTotalGraficoMensal();
    }
    const botaoMesAnterior = document.getElementById(
        'transportesConsolidadoMesAnterior'
    );
    const botaoMesProximo = document.getElementById(
        'transportesConsolidadoMesProximo'
    );
    const botaoMesHoje = document.getElementById(
        'transportesConsolidadoMesHoje'
    );
    if (botaoMesAnterior) {
        botaoMesAnterior.addEventListener('click', function () {
            if (mesGraficoAtual <= 1) return;
            selecionarMesGrafico(
                mesGraficoAtual - 1,
                anoGraficoAtual
            );
        });
    }
    if (botaoMesProximo) {
        botaoMesProximo.addEventListener('click', function () {
            if (
                anoGraficoAtual > anoAtualGrafico ||
                (
                    anoGraficoAtual === anoAtualGrafico &&
                    mesGraficoAtual >= mesAtualGrafico
                )
            ) {
                return;
            }
            selecionarMesGrafico(
                mesGraficoAtual + 1,
                anoGraficoAtual
            );
        });
    }
    if (botaoMesHoje) {
        botaoMesHoje.addEventListener('click', function () {
            selecionarMesGrafico(
                mesAtualGrafico,
                anoAtualGrafico
            );
        });
    }
    function atualizarWidgetTransportesConsolidado() {
        const widgetAtual =
            document.getElementById(
                'transportesConsolidadoDados'
            );
        if (!widgetAtual) {
            console.warn(
                'Dados do widget de Transportes Consolidado não encontrados.'
            );
            return;
        }
        const url =
            new URL(window.location.href);
        url.searchParams.set(
            '_transportes_consolidado_refresh',
            Date.now().toString()
        );
        fetch(
            url.toString(),
            {
                method: 'GET',
                headers: {
                    'X-Requested-With':
                        'XMLHttpRequest',
                    'Accept':
                        'text/html'
                },
                credentials:
                    'same-origin',
                cache:
                    'no-store'
            }
        )
        .then(function (response) {
            if (!response.ok) {
                throw new Error(
                    'HTTP ' +
                    response.status +
                    ' ao atualizar Transportes Consolidado.'
                );
            }
            return response.text();
        })
        .then(function (html) {
            const documento =
                new DOMParser()
                    .parseFromString(
                        html,
                        'text/html'
                    );
            const estado =
                documento.getElementById(
                    'transportesConsolidadoDados'
                );
            if (!estado) {
                console.error(
                    'Dados do widget de Transportes Consolidado não encontrados na resposta.'
                );
                return;
            }
            try {
                aplicarDados(
                    JSON.parse(
                        estado.textContent
                    )
                );
            } catch (erro) {
                console.error(
                    'Erro ao atualizar dados do Transportes Consolidado:',
                    erro
                );
            }
        })
        .catch(function (erro) {
            console.error(
                'Erro ao buscar atualização do Transportes Consolidado:',
                erro
            );
        });
    }
    function iniciarCanalTransportesConsolidado() {
        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {
            return false;
        }
        if (
            window.__transportesConsolidadoCanal
        ) {
            return true;
        }
        window.Echo
            .private(
                'transportes.consolidado'
            )
            .listen(
                '.transportes.atualizados',
                function (event) {
                    console.log(
                        'EVENTO TRANSPORTES CONSOLIDADO RECEBIDO:',
                        event
                    );
                    atualizarWidgetTransportesConsolidado();
                }
            );
        window.__transportesConsolidadoCanal =
            true;
        console.log(
            'CANAL TRANSPORTES CONSOLIDADO ASSINADO.'
        );
        return true;
    }
    /*
    |--------------------------------------------------------------------------
    | Echo pode ser carregado depois desta View.
    |--------------------------------------------------------------------------
    */
    if (!iniciarCanalTransportesConsolidado()) {
        const intervaloEcho =
            setInterval(
                function () {
                    if (
                        iniciarCanalTransportesConsolidado()
                    ) {
                        clearInterval(
                            intervaloEcho
                        );
                    }
                },
                100
            );
        setTimeout(
            function () {
                clearInterval(
                    intervaloEcho
                );
            },
            30000
        );
    }
})();
</script>
<style>
/* ============================================================
   TRANSPORTES — INTERAÇÃO HOVER
   Mesmo conceito visual do painel de Aniversariantes.
   Somente apresentação: dados, IDs, rotas, eventos e gráficos
   existentes permanecem inalterados.
   ============================================================ */
#transportes-consolidado-widget .transportes-dashboard-body {
    overflow: visible !important;
}
/* Transição geral dos blocos */
#transportes-consolidado-widget .transportes-kpi,
#transportes-consolidado-widget .transportes-chart-card,
#transportes-consolidado-widget .transportes-tipo-item,
#transportes-consolidado-widget .transportes-dashboard-period {
    transition:
        transform .18s ease,
        box-shadow .18s ease,
        border-color .18s ease,
        filter .18s ease !important;
}
/* ============================================================
   CABEÇALHO
   ============================================================ */
#transportes-consolidado-widget .transportes-dashboard-title-icon {
    transition: transform .18s ease, box-shadow .18s ease;
}
#transportes-consolidado-widget .transportes-dashboard-title:hover
.transportes-dashboard-title-icon {
    transform: scale(1.08) rotate(-2deg);
    box-shadow: 0 8px 18px rgba(0,126,240,.36);
}
#transportes-consolidado-widget .transportes-dashboard-period:hover {
    transform: translateY(-2px);
    background: rgba(255,255,255,.13);
    box-shadow: 0 5px 14px rgba(0,0,0,.12);
}
/* ============================================================
   CARDS KPI
   ============================================================ */
#transportes-consolidado-widget .transportes-kpi {
    cursor: pointer;
    transform-origin: center;
    z-index: 1;
}
#transportes-consolidado-widget .transportes-kpi:hover {
    transform: translateY(-5px) scale(1.025);
    z-index: 20;
    filter: saturate(1.06);
    box-shadow:
        0 12px 25px rgba(0,0,0,.18),
        0 0 0 2px rgba(255,255,255,.12) !important;
}
#transportes-consolidado-widget .transportes-kpi-icon {
    transition: transform .18s ease, ***background*** .18s ease;
}
#transportes-consolidado-widget .transportes-kpi:hover
.transportes-kpi-icon {
    transform: scale(1.10);
    background: rgba(255,255,255,.25);
}
#transportes-consolidado-widget .transportes-kpi-watermark {
    transition: transform .22s ease, opacity .22s ease;
}
#transportes-consolidado-widget .transportes-kpi:hover
.transportes-kpi-watermark {
    transform: scale(1.18) rotate(-4deg);
    opacity: .85;
}
/* ============================================================
   CARDS DOS GRÁFICOS
   ============================================================ */
#transportes-consolidado-widget .transportes-charts {
    position: relative;
}
#transportes-consolidado-widget .transportes-chart-card {
    position: relative;
    z-index: 1;
    cursor: default;
    transform-origin: center;
}
#transportes-consolidado-widget .transportes-chart-card:hover {
    transform: translateY(-4px) scale(1.012);
    z-index: 15;
    border-color: #b9d9f5 !important;
    box-shadow:
        0 12px 28px rgba(20,78,130,.16),
        0 0 0 2px rgba(8,126,240,.06) !important;
}
/* Cabeçalho do gráfico ganha destaque */
#transportes-consolidado-widget .transportes-chart-card:hover
.transportes-chart-header {
    background: #fbfdff;
}
#transportes-consolidado-widget .transportes-chart-title i {
    transition: transform .18s ease, color .18s ease;
}
#transportes-consolidado-widget .transportes-chart-card:hover
.transportes-chart-title i {
    transform: scale(1.12);
    color: #006fd6;
}
#transportes-consolidado-widget .transportes-chart-filter {
    transition: ***background*** .18s ease, transform .18s ease;
}
#transportes-consolidado-widget .transportes-chart-card:hover
.transportes-chart-filter {
    transform: translateY(-1px);
    background: #e4f1ff;
}
/* ============================================================
   ITENS DA LEGENDA — PASSOU O MOUSE, DESTACA
   ============================================================ */
#transportes-consolidado-widget .transportes-tipo-item {
    border-radius: 8px;
    cursor: pointer;
}
#transportes-consolidado-widget .transportes-tipo-item:hover {
    transform: translateX(4px) scale(1.015);
    background: #f7fbff;
    border-bottom-color: #cfe2f5;
    box-shadow: 0 4px 10px rgba(20,78,130,.08);
    z-index: 5;
}
#transportes-consolidado-widget .transportes-tipo-icon {
    transition: transform .18s ease, box-shadow .18s ease;
}
#transportes-consolidado-widget .transportes-tipo-item:hover
.transportes-tipo-icon {
    transform: scale(1.10);
    box-shadow: 0 4px 9px rgba(0,0,0,.12);
}
#transportes-consolidado-widget .transportes-tipo-percent {
    transition: transform .18s ease;
}
#transportes-consolidado-widget .transportes-tipo-item:hover
.transportes-tipo-percent {
    transform: scale(1.08);
}
/* ============================================================
   MOBILE / TABLET
   ============================================================ */
@media (max-width: 760px) {
    #transportes-consolidado-widget .transportes-kpi:hover {
        transform: translateY(-3px) scale(1.015);
    }
    #transportes-consolidado-widget .transportes-chart-card:hover {
        transform: translateY(-2px) scale(1.006);
    }
    #transportes-consolidado-widget .transportes-tipo-item:hover {
        transform: translateX(2px);
    }
}
/* Usuários que preferem reduzir animações */
@media (prefers-reduced-motion: reduce) {
    #transportes-consolidado-widget .transportes-kpi,
    #transportes-consolidado-widget .transportes-chart-card,
    #transportes-consolidado-widget .transportes-tipo-item,
    #transportes-consolidado-widget .transportes-dashboard-period,
    #transportes-consolidado-widget .transportes-dashboard-title-icon,
    #transportes-consolidado-widget .transportes-kpi-icon,
    #transportes-consolidado-widget .transportes-kpi-watermark,
    #transportes-consolidado-widget .transportes-chart-title i,
    #transportes-consolidado-widget .transportes-chart-filter,
    #transportes-consolidado-widget .transportes-tipo-icon,
    #transportes-consolidado-widget .transportes-tipo-percent {
        transition: none !important;
    }
}
</style>
