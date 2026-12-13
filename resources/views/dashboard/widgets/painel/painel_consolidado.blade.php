{{-- 
|--------------------------------------------------------------------------
| WIDGET PAINEL DE ATENDIMENTO - VISÃO CONSOLIDADO (COM MAIS EFEITOS)
|--------------------------------------------------------------------------
--}}

<div class="card card-outline card-primary painel-rae-wrapper">
    <div class="painel-rae-mouse-glow" aria-hidden="true"></div>

    <div class="card-header">
        <h5 class="mb-0">
            <i class="fas fa-tv"></i>
            Painel de Atendimento RAE - Visão Geral
        </h5>

        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-card-widget="collapse" title="Recolher">
                <i class="fas fa-minus"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="maximize" title="Maximizar">
                <i class="fas fa-expand"></i>
            </button>
            <button type="button" class="btn btn-tool" data-card-widget="remove" title="Fechar">
                <i class="fas fa-times"></i>
            </button>
        </div>
    </div>

    <div class="card-body painel-rae-body">

        <div class="painel-rae-kpis">
            <div class="painel-rae-kpi painel-rae-kpi-info">
                <div class="painel-rae-kpi-icon"><i class="fas fa-list-alt"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-consolidado-aguardando">{{ $dados['aguardando'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Aguardando</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-warning painel-pulse-glow">
                <div class="painel-rae-kpi-icon"><i class="fas fa-bullhorn"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-consolidado-chamando">{{ $dados['chamando'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Chamando</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-success">
                <div class="painel-rae-kpi-icon"><i class="fas fa-check-circle"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-consolidado-finalizados">{{ $dados['finalizados'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Atendidos</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-danger">
                <div class="painel-rae-kpi-icon"><i class="fas fa-user-times"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-consolidado-evasao">{{ $dados['evasao'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Evasões</span>
                </div>
            </div>
        </div>

        <div class="painel-rae-table-card">
            <div class="painel-rae-table-title">
                <div><i class="fas fa-chart-bar"></i><span>Atendimento por unidade</span></div>
                <small><span class="painel-live-dot"></span> Tempo real ativo</small>
            </div>
            <div class="table-responsive">
                <table class="table painel-rae-table mb-0">
                    <thead>
                        <tr>
                            <th>Unidade</th>
                            <th class="text-center">Aguardando</th>
                            <th class="text-center">Chamando</th>
                            <th class="text-center">Atendidos</th>
                            <th class="text-center">Evasões</th>
                        </tr>
                    </thead>
                    <tbody id="painel-consolidado-tbody">
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="fas fa-spinner fa-spin mr-2"></i> Carregando dados...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<style>
/* ==========================================================
   PAINEL RAE — PADRÃO VISUAL SIS20 + EFEITOS
   Somente visual/CSS. Estrutura, IDs, JS e dados preservados.
   ========================================================== */

.painel-rae-wrapper {
    border: 1px solid #dbe4ee !important;
    border-top: 3px solid #0d6efd !important;
    border-radius: 10px !important;
    overflow: hidden !important;
    background: #f8fafc !important;
    box-shadow: 0 5px 18px rgba(15, 23, 42, .07) !important;
    transition: box-shadow .25s ease, transform .25s ease;
}

.painel-rae-wrapper:hover {
    box-shadow: 0 9px 25px rgba(15, 23, 42, .10) !important;
}

/* Cabeçalho */
.painel-rae-wrapper .card-header {
    position: relative;
    min-height: 58px !important;
    padding: 10px 14px !important;
    border: 0 !important;
    color: #fff !important;
    background: linear-gradient(120deg, #172554 0%, #173b68 45%, #0d6efd 100%) !important;
    background-size: 200% 200%;
    animation: painelHeaderGradient 8s ease infinite;
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    overflow: hidden;
}

.painel-rae-wrapper .card-header::before {
    content: "";
    position: absolute;
    width: 180px;
    height: 180px;
    right: 60px;
    top: -120px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .07);
    pointer-events: none;
}

.painel-rae-wrapper .card-header::after {
    content: "";
    position: absolute;
    left: -35%;
    top: 0;
    width: 30%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, .10),
        transparent
    );
    transform: skewX(-20deg);
    animation: painelHeaderShine 7s ease-in-out infinite;
    pointer-events: none;
}

@keyframes painelHeaderGradient {
    0%, 100% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
}

@keyframes painelHeaderShine {
    0%, 55% { left: -35%; }
    75%, 100% { left: 120%; }
}

.painel-rae-wrapper .card-header h5 {
    position: relative;
    z-index: 2;
    color: #fff !important;
    font-size: 15px !important;
    font-weight: 700 !important;
    line-height: 1.25;
    margin: 0 !important;
}

.painel-rae-wrapper .card-header h5 i {
    color: #7dd3fc !important;
    margin-right: 7px !important;
    animation: painelTvIcon 2.8s ease-in-out infinite;
}

@keyframes painelTvIcon {
    0%, 100% { transform: scale(1); opacity: .9; }
    50% { transform: scale(1.08); opacity: 1; }
}

.painel-rae-wrapper .card-header .card-tools {
    position: relative;
    z-index: 3;
    margin-left: auto !important;
    display: flex !important;
    align-items: center !important;
    justify-content: flex-end !important;
    gap: 3px !important;
    flex-shrink: 0 !important;
}

.painel-rae-wrapper .card-tools .btn-tool {
    margin: 0 !important;
    padding: 0 !important;
    width: 30px !important;
    height: 30px !important;
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    border-radius: 6px !important;
    color: rgba(255, 255, 255, .78) !important;
    transition: background .18s ease, color .18s ease, transform .18s ease;
}

.painel-rae-wrapper .card-tools .btn-tool:hover {
    color: #fff !important;
    background: rgba(255, 255, 255, .14) !important;
    transform: translateY(-1px);
}

/* Corpo */
.painel-rae-body {
    padding: 12px !important;
    background:
        radial-gradient(circle at 100% 0%, rgba(13, 110, 253, .035), transparent 28%),
        #f8fafc !important;
}

/* ==========================================================
   KPIs
   ========================================================== */

.painel-rae-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 9px;
    margin-bottom: 11px;
}

.painel-rae-kpi {
    min-height: 84px;
    border-radius: 9px;
    padding: 11px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    color: #fff;
    position: relative;
    overflow: hidden;
    box-shadow: 0 3px 10px rgba(15, 23, 42, .08);
    transition:
        transform .22s ease,
        box-shadow .22s ease,
        filter .22s ease;
}

/* brilho interno permanente bem discreto */
.painel-rae-kpi::before {
    content: "";
    position: absolute;
    width: 115px;
    height: 115px;
    right: -42px;
    top: -48px;
    border-radius: 50%;
    background: rgba(255, 255, 255, .08);
    transition: transform .35s ease;
}

/* faixa de brilho que percorre o card */
.painel-rae-kpi::after {
    content: "";
    position: absolute;
    top: 0;
    left: -55%;
    width: 35%;
    height: 100%;
    background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, .18),
        transparent
    );
    transform: skewX(-18deg);
    transition: none;
}

.painel-rae-kpi:hover {
    transform: translateY(-3px);
    box-shadow: 0 9px 20px rgba(15, 23, 42, .14);
    filter: saturate(1.06);
}

.painel-rae-kpi:hover::before {
    transform: scale(1.25);
}

.painel-rae-kpi:hover::after {
    animation: painelKpiShine .65s ease forwards;
}

@keyframes painelKpiShine {
    from { left: -55%; }
    to { left: 125%; }
}

.painel-rae-kpi-info {
    background: linear-gradient(135deg, #0284c7, #2563eb);
}

.painel-rae-kpi-warning {
    background: linear-gradient(135deg, #f59e0b, #d97706);
}

.painel-rae-kpi-success {
    background: linear-gradient(135deg, #16a34a, #059669);
}

.painel-rae-kpi-danger {
    background: linear-gradient(135deg, #ef4444, #dc2626);
}

.painel-rae-kpi-content {
    position: relative;
    z-index: 2;
    display: flex;
    flex-direction: column;
}

.painel-rae-kpi-value {
    font-size: 24px;
    line-height: 1.05;
    font-weight: 700;
    letter-spacing: -.03em;
    transform-origin: left center;
    transition: transform .2s ease, color .2s ease;
}

.painel-rae-kpi-label {
    margin-top: 5px;
    font-size: 11px;
    line-height: 1.25;
    font-weight: 700;
    letter-spacing: .02em;
    opacity: .94;
}

.painel-rae-kpi-icon {
    order: 2;
    width: 40px;
    height: 40px;
    border-radius: 9px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    color: rgba(255, 255, 255, .32);
    position: relative;
    z-index: 2;
    background: rgba(255, 255, 255, .10);
    border: 1px solid rgba(255, 255, 255, .10);
    backdrop-filter: blur(4px);
    transition: transform .25s ease, background .25s ease;
}

.painel-rae-kpi:hover .painel-rae-kpi-icon {
    transform: scale(1.08) rotate(3deg);
    background: rgba(255, 255, 255, .16);
}

/* Chamando: destaque contínuo, porém discreto */
@keyframes pulseGlow {
    0%, 100% {
        box-shadow: 0 3px 10px rgba(15, 23, 42, .08),
                    0 0 0 0 rgba(245, 158, 11, .35);
    }
    50% {
        box-shadow: 0 5px 16px rgba(15, 23, 42, .12),
                    0 0 0 6px rgba(245, 158, 11, 0);
    }
}

.painel-pulse-glow {
    animation: pulseGlow 2.8s ease-in-out infinite;
}

/* ==========================================================
   TABELA
   ========================================================== */

.painel-rae-table-card {
    background: #fff;
    border: 1px solid #dbe4ee;
    border-radius: 9px;
    overflow: hidden;
    box-shadow: 0 2px 8px rgba(15, 23, 42, .045);
    transition: box-shadow .2s ease;
}

.painel-rae-table-card:hover {
    box-shadow: 0 5px 14px rgba(15, 23, 42, .07);
}

.painel-rae-table-title {
    min-height: 44px;
    padding: 9px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #e5ebf2;
    background: linear-gradient(180deg, #fff 0%, #f8fafc 100%);
}

.painel-rae-table-title > div {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #172554;
    font-size: 12px;
    font-weight: 700;
}

.painel-rae-table-title i {
    color: #0d6efd;
    font-size: 13px;
}

.painel-rae-table-title small {
    color: #64748b;
    font-size: 11px;
    display: flex;
    align-items: center;
    gap: 5px;
    font-weight: 700;
}

/* Indicador de tempo real */
.painel-live-dot {
    width: 8px;
    height: 8px;
    background-color: #16a34a;
    border-radius: 50%;
    display: inline-block;
    box-shadow: 0 0 0 0 rgba(22, 163, 74, .45);
    animation: livePulse 1.8s infinite;
}

@keyframes livePulse {
    0% {
        transform: scale(.9);
        box-shadow: 0 0 0 0 rgba(22, 163, 74, .55);
    }
    70% {
        transform: scale(1);
        box-shadow: 0 0 0 6px rgba(22, 163, 74, 0);
    }
    100% {
        transform: scale(.9);
        box-shadow: 0 0 0 0 rgba(22, 163, 74, 0);
    }
}

.painel-rae-table {
    font-size: 12px;
}

.painel-rae-table thead th {
    padding: 8px 10px !important;
    border: 0 !important;
    background: #eef4f9;
    color: #334155;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.3;
    letter-spacing: .01em;
}

.painel-rae-table tbody td {
    padding: 8px 10px !important;
    vertical-align: middle !important;
    border-top: 1px solid #edf2f7 !important;
    color: #334155;
}

.painel-rae-table tbody tr {
    transition:
        background .18s ease,
        transform .18s ease,
        box-shadow .18s ease;
    animation: fadeInRow .32s ease both;
}

.painel-rae-table tbody tr:nth-child(1) { animation-delay: .03s; }
.painel-rae-table tbody tr:nth-child(2) { animation-delay: .06s; }
.painel-rae-table tbody tr:nth-child(3) { animation-delay: .09s; }
.painel-rae-table tbody tr:nth-child(4) { animation-delay: .12s; }
.painel-rae-table tbody tr:nth-child(5) { animation-delay: .15s; }
.painel-rae-table tbody tr:nth-child(n+6) { animation-delay: .18s; }

@keyframes fadeInRow {
    from {
        opacity: 0;
        transform: translateY(4px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.painel-rae-table tbody tr:hover {
    background: #f8fbff !important;
    box-shadow: inset 3px 0 0 #0d6efd;
    transform: translateX(1px);
}

/* Unidade */
.painel-rae-unidade {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 220px;
}

.painel-rae-unidade-icon {
    width: 28px;
    height: 28px;
    flex: 0 0 28px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #eaf2ff;
    color: #0d6efd;
    font-size: 12px;
    transition: transform .2s ease, background .2s ease;
}

.painel-rae-table tbody tr:hover .painel-rae-unidade-icon {
    transform: scale(1.08);
    background: #dbeafe;
}

.painel-rae-unidade strong {
    font-size: 12px;
    font-weight: 700;
    color: #172554;
}

/* Badges */
.painel-rae-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
    min-width: 46px;
    height: 26px;
    padding: 0 7px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: 700;
    transition: transform .18s ease, box-shadow .18s ease;
}

.painel-rae-badge i {
    font-size: 10px;
}

.painel-rae-table tbody tr:hover .painel-rae-badge {
    transform: translateY(-1px);
    box-shadow: 0 2px 6px rgba(15, 23, 42, .08);
}

.painel-rae-badge-info {
    color: #0369a1;
    background: #e0f2fe;
}

.painel-rae-badge-warning {
    color: #b45309;
    background: #fef3c7;
}

.painel-rae-badge-success {
    color: #047857;
    background: #dcfce7;
}

.painel-rae-badge-danger {
    color: #b91c1c;
    background: #fee2e2;
}

/* ==========================================================
   DESTAQUE INTERATIVO — MOUSE
   ========================================================== */

/* Luz suave que acompanha o cursor */
.painel-rae-wrapper {
    isolation: isolate;
}

.painel-rae-mouse-glow {
    --mouse-x: 50%;
    --mouse-y: 50%;
    position: absolute;
    z-index: 20;
    left: 0;
    top: 0;
    width: 180px;
    height: 180px;
    border-radius: 50%;
    pointer-events: none;
    opacity: 0;
    transform: translate(
        calc(var(--mouse-x) - 90px),
        calc(var(--mouse-y) - 90px)
    );
    background: radial-gradient(
        circle,
        rgba(13, 110, 253, .13) 0%,
        rgba(13, 110, 253, .055) 28%,
        rgba(13, 110, 253, 0) 72%
    );
    transition: opacity .18s ease;
    mix-blend-mode: multiply;
}

.painel-rae-mouse-glow.is-active {
    opacity: 1;
}

/* Destaque maior no elemento que estiver sob o mouse */
.painel-rae-kpi,
.painel-rae-table-card,
.painel-rae-table tbody tr,
.painel-rae-table-title {
    position: relative;
}

/* KPI sob o mouse */
.painel-rae-kpi:hover {
    transform: translateY(-5px) scale(1.025);
    box-shadow:
        0 12px 25px rgba(15, 23, 42, .16),
        0 0 0 2px rgba(255, 255, 255, .32);
    z-index: 5;
}

.painel-rae-kpi:hover .painel-rae-kpi-value {
    transform: scale(1.07);
    color: #fff;
}

.painel-rae-kpi:hover .painel-rae-kpi-label {
    opacity: 1;
}

.painel-rae-kpi:hover .painel-rae-kpi-icon {
    transform: scale(1.16) rotate(4deg);
    background: rgba(255, 255, 255, .20);
    color: rgba(255, 255, 255, .55);
}

/* Tabela: linha sob o mouse ganha destaque evidente */
.painel-rae-table tbody tr {
    position: relative;
}

.painel-rae-table tbody tr:hover {
    background: linear-gradient(
        90deg,
        #eef6ff 0%,
        #f8fbff 55%,
        #fff 100%
    ) !important;
    box-shadow:
        inset 4px 0 0 #0d6efd,
        0 2px 9px rgba(13, 110, 253, .08);
    transform: translateX(2px) scale(1.003);
    z-index: 2;
}

.painel-rae-table tbody tr:hover td {
    color: #1e3a5f;
}

.painel-rae-table tbody tr:hover td:first-child strong {
    color: #0d47a1;
}

.painel-rae-table tbody tr:hover .painel-rae-unidade-icon {
    transform: scale(1.14);
    background: #dbeafe;
    box-shadow: 0 3px 8px rgba(13, 110, 253, .15);
}

.painel-rae-table tbody tr:hover .painel-rae-badge {
    transform: scale(1.08);
    box-shadow: 0 3px 8px rgba(15, 23, 42, .10);
}

/* Título da tabela também reage */
.painel-rae-table-title:hover {
    background: linear-gradient(90deg, #f8fbff, #fff);
}

/* Cabeçalho recebe um brilho mais forte no hover */
.painel-rae-wrapper .card-header:hover::after {
    animation: painelHeaderMouseShine .75s ease forwards;
}

@keyframes painelHeaderMouseShine {
    from { left: -35%; }
    to { left: 120%; }
}

/* Mantém o efeito sem causar zoom exagerado em telas touch */
@media (hover: none) {
    .painel-rae-mouse-glow {
        display: none;
    }

    .painel-rae-kpi:hover,
    .painel-rae-table tbody tr:hover {
        transform: none;
    }
}

/* ==========================================================
   RESPONSIVO
   ========================================================== */

@media (max-width: 900px) {
    .painel-rae-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 575px) {
    .painel-rae-wrapper .card-header {
        min-height: 54px !important;
        padding: 9px 11px !important;
    }

    .painel-rae-wrapper .card-header h5 {
        font-size: 14px !important;
    }

    .painel-rae-kpis {
        grid-template-columns: 1fr;
        gap: 8px;
    }

    .painel-rae-body {
        padding: 10px !important;
    }

    .painel-rae-kpi {
        min-height: 76px;
    }

    .painel-rae-table-title {
        align-items: flex-start;
        flex-direction: column;
        gap: 5px;
    }

    .painel-rae-unidade {
        min-width: 190px;
    }
}

/* Respeita usuários que preferem menos animação */
@media (prefers-reduced-motion: reduce) {
    .painel-rae-wrapper,
    .painel-rae-wrapper *,
    .painel-rae-wrapper *::before,
    .painel-rae-wrapper *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: .01ms !important;
    }
}
</style>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    const painel = document.querySelector('.painel-rae-wrapper');
    const glow = painel ? painel.querySelector('.painel-rae-mouse-glow') : null;

    if (painel && glow) {
        painel.addEventListener('mousemove', function (event) {
            const rect = painel.getBoundingClientRect();

            glow.style.setProperty('--mouse-x', `${event.clientX - rect.left}px`);
            glow.style.setProperty('--mouse-y', `${event.clientY - rect.top}px`);
            glow.classList.add('is-active');
        });

        painel.addEventListener('mouseleave', function () {
            glow.classList.remove('is-active');
        });
    }
});
</script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const dadosIniciais = @json($dados['porUnidade'] ?? []);
    renderizarTabela(dadosIniciais);

    if (typeof window.Echo === 'undefined') {
        console.warn('Laravel Echo não está disponível para o widget Painel.');
        return;
    }

    window.Echo
        .private('painel.consolidado')
        .listen('.painel.atualizado', function (event) {
            const dados = event.consolidado || {};

            atualizarValorAnimado('painel-consolidado-aguardando', dados.aguardando ?? 0);
            atualizarValorAnimado('painel-consolidado-chamando', dados.chamando ?? 0);
            atualizarValorAnimado('painel-consolidado-finalizados', dados.finalizados ?? 0);
            atualizarValorAnimado('painel-consolidado-evasao', dados.evasao ?? 0);

            const unidades = Array.isArray(dados.porUnidade) ? dados.porUnidade : [];
            renderizarTabela(unidades);
        });

    function atualizarValorAnimado(elementId, novoValor) {
        const el = document.getElementById(elementId);
        if (!el) return;
        
        if (el.textContent != novoValor) {
            el.textContent = novoValor;
            el.style.transform = 'scale(1.25)';
            el.style.color = '#fef08a'; // Pisca levemente em amarelo suave
            setTimeout(() => {
                el.style.transform = 'scale(1)';
                el.style.color = '#fff';
            }, 300);
        }
    }

    function renderizarTabela(unidades) {
        const tbody = document.getElementById('painel-consolidado-tbody');
        if (!tbody) return;

        if (!unidades.length) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="5" class="text-center text-muted py-4">
                        Nenhuma unidade com painel configurado.
                    </td>
                </tr>
            `;
            return;
        }

        tbody.innerHTML = unidades.map(function (unidade) {
            return `
                <tr>
                    <td>
                        <div class="painel-rae-unidade">
                            <span class="painel-rae-unidade-icon"><i class="fas fa-hospital"></i></span>
                            <strong>${escapeHtml(unidade.unidade ?? '-')}</strong>
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="painel-rae-badge painel-rae-badge-info">
                            <i class="fas fa-clock"></i>
                            ${unidade.aguardando ?? 0}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="painel-rae-badge painel-rae-badge-warning">
                            <i class="fas fa-bullhorn"></i>
                            ${unidade.chamando ?? 0}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="painel-rae-badge painel-rae-badge-success">
                            <i class="fas fa-check"></i>
                            ${unidade.finalizados ?? 0}
                        </span>
                    </td>
                    <td class="text-center">
                        <span class="painel-rae-badge painel-rae-badge-danger">
                            <i class="fas fa-user-times"></i>
                            ${unidade.evasao ?? 0}
                        </span>
                    </td>
                </tr>
            `;
        }).join('');
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }
});
</script>
@endonce