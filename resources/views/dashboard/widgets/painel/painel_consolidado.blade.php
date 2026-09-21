{{-- 
|--------------------------------------------------------------------------
| WIDGET PAINEL DE ATENDIMENTO - VISÃO CONSOLIDADO
|--------------------------------------------------------------------------
| Mostra os indicadores das unidades que utilizam o Painel.
|--------------------------------------------------------------------------
--}}

<div class="card card-outline card-primary">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="fas fa-tv"></i>

            Painel de Atendimento RAE - Visão Geral

        </h5>


        <div class="card-tools">

            {{-- Recolher --}}
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="collapse"
                title="Recolher"
            >

                <i class="fas fa-minus"></i>

            </button>


            {{-- Maximizar --}}
            <button
                type="button"
                class="btn btn-tool"
                data-card-widget="maximize"
                title="Maximizar"
            >

                <i class="fas fa-expand"></i>

            </button>


            {{-- Fechar --}}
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


    <div class="card-body painel-rae-body">

        <div class="painel-rae-kpis">
            <div class="painel-rae-kpi painel-rae-kpi-info">
                <div class="painel-rae-kpi-icon"><i class="fas fa-list-alt"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-consolidado-aguardando">{{ $dados['aguardando'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Aguardando</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-warning">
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
                <small>Visão geral em tempo real</small>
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
                        @forelse($dados['porUnidade'] ?? [] as $unidade)
                            <tr>
                                <td>
                                    <div class="painel-rae-unidade">
                                        <span class="painel-rae-unidade-icon"><i class="fas fa-hospital"></i></span>
                                        <strong>{{ $unidade['unidade'] }}</strong>
                                    </div>
                                </td>
                                <td class="text-center">
                                    <span class="painel-rae-badge painel-rae-badge-info"><i class="fas fa-clock"></i>{{ $unidade['aguardando'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="painel-rae-badge painel-rae-badge-warning"><i class="fas fa-bullhorn"></i>{{ $unidade['chamando'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="painel-rae-badge painel-rae-badge-success"><i class="fas fa-check"></i>{{ $unidade['finalizados'] }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="painel-rae-badge painel-rae-badge-danger"><i class="fas fa-user-times"></i>{{ $unidade['evasao'] }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="text-center text-muted py-3">Nenhuma unidade com painel configurado.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<style>
.card.card-outline.card-primary:has(.painel-rae-body) {
    border:0 !important;
    border-radius:12px !important;
    overflow:hidden !important;
    background:#f4f7fb !important;
    box-shadow:0 4px 18px rgba(16,45,78,.08) !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header {
    min-height:68px !important;
    padding:11px 16px !important;
    border:0 !important;
    color:#fff !important;
    background:linear-gradient(135deg,#102b5b 0%,#0d4b92 100%) !important;
    display:flex !important;
    align-items:center !important;
    justify-content:space-between !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header h5 {
    color:#fff !important;
    font-size:1rem !important;
    font-weight:700 !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header h5 i {
    color:#5ec8ff !important;
    margin-right:8px !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header .card-tools {
    margin-left:auto !important;
    position:relative !important;
    top:auto !important;
    right:auto !important;
    float:none !important;
    flex:0 0 auto !important;
    display:flex !important;
    align-items:center !important;
    justify-content:flex-end !important;
    gap:2px !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-tools .btn-tool {
    color:rgba(255,255,255,.82) !important;
    width:30px !important;
    height:30px !important;
    border-radius:7px !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-tools .btn-tool:hover {
    color:#fff !important;
    background:rgba(255,255,255,.12) !important;
}
.painel-rae-body { padding:14px !important; background:#f4f7fb !important; }
.painel-rae-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px; margin-bottom:12px; }
.painel-rae-kpi {
    min-height:92px; border-radius:9px; padding:13px 14px;
    display:flex; align-items:center; justify-content:space-between;
    color:#fff; position:relative; overflow:hidden;
    box-shadow:0 3px 9px rgba(15,45,80,.08);
}
.painel-rae-kpi::after {
    content:""; position:absolute; width:100px; height:100px; right:-32px; bottom:-42px;
    border-radius:50%; background:rgba(255,255,255,.07);
}
.painel-rae-kpi-info { background:linear-gradient(135deg,#079fe9,#1685df); }
.painel-rae-kpi-warning { background:linear-gradient(135deg,#ffbd17,#f0a900); }
.painel-rae-kpi-success { background:linear-gradient(135deg,#18b85b,#12a34a); }
.painel-rae-kpi-danger { background:linear-gradient(135deg,#ef334c,#dc263e); }
.painel-rae-kpi-content { display:flex; flex-direction:column; position:relative; z-index:2; }
.painel-rae-kpi-value { font-size:2rem; line-height:1; font-weight:800; letter-spacing:-.04em; }
.painel-rae-kpi-label { margin-top:8px; font-size:.75rem; font-weight:700; }
.painel-rae-kpi-icon {
    order:2; width:48px; height:48px; border-radius:12px;
    display:flex; align-items:center; justify-content:center;
    font-size:1.65rem; color:rgba(0,0,0,.16); position:relative; z-index:2;
}
.painel-rae-table-card {
    background:#fff; border:1px solid #e1e8f0; border-radius:9px;
    overflow:hidden; box-shadow:0 2px 8px rgba(15,45,80,.045);
}
.painel-rae-table-title {
    min-height:47px; padding:10px 13px; display:flex; align-items:center;
    justify-content:space-between; border-bottom:1px solid #e7edf3;
}
.painel-rae-table-title > div { display:flex; align-items:center; gap:8px; color:#16365e; font-size:.9rem; font-weight:700; }
.painel-rae-table-title i { color:#147fe8; }
.painel-rae-table-title small { color:#8291a3; font-size:.68rem; }
.painel-rae-table { font-size:.77rem; }
.painel-rae-table thead th {
    padding:9px 10px !important; border:0 !important; background:#eef3f8;
    color:#45617e; font-size:.69rem; font-weight:800; text-transform:uppercase;
}
.painel-rae-table tbody td { padding:8px 10px !important; vertical-align:middle !important; border-top:1px solid #edf1f5 !important; color:#273d55; }
.painel-rae-table tbody tr { transition:background .15s ease; }
.painel-rae-table tbody tr:hover { background:#f7fbff; }
.painel-rae-unidade { display:flex; align-items:center; gap:8px; min-width:220px; }
.painel-rae-unidade-icon { width:27px; height:27px; flex:0 0 27px; display:flex; align-items:center; justify-content:center; border-radius:7px; background:#e8f3ff; color:#087ef0; font-size:.7rem; }
.painel-rae-unidade strong { font-size:.74rem; }
.painel-rae-badge {
    display:inline-flex; align-items:center; justify-content:center; gap:4px; min-width:48px; height:27px;
    padding:0 8px; border-radius:7px; font-size:.7rem; font-weight:800;
}
.painel-rae-badge-info { color:#078bb2; background:#e3f8fd; }
.painel-rae-badge-warning { color:#a86a00; background:#fff3d3; }
.painel-rae-badge-success { color:#148744; background:#e4f8eb; }
.painel-rae-badge-danger { color:#c5263b; background:#ffe6ea; }
@media (max-width:900px) { .painel-rae-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media (max-width:575px) { .painel-rae-kpis { grid-template-columns:1fr; } .painel-rae-body { padding:10px !important; } .painel-rae-table-title small { display:none; } }
</style>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Echo === 'undefined') {
        console.warn('Laravel Echo não está disponível para o widget Painel.');
        return;
    }

    window.Echo
        .private('painel.consolidado')
        .listen('.painel.atualizado', function (event) {
            const dados = event.consolidado || {};

            const aguardando = document.getElementById('painel-consolidado-aguardando');
            const chamando = document.getElementById('painel-consolidado-chamando');
            const finalizados = document.getElementById('painel-consolidado-finalizados');
            const evasao = document.getElementById('painel-consolidado-evasao');
            const tbody = document.getElementById('painel-consolidado-tbody');

            if (aguardando) aguardando.textContent = dados.aguardando ?? 0;
            if (chamando) chamando.textContent = dados.chamando ?? 0;
            if (finalizados) finalizados.textContent = dados.finalizados ?? 0;
            if (evasao) evasao.textContent = dados.evasao ?? 0;

            if (!tbody) return;

            const unidades = Array.isArray(dados.porUnidade) ? dados.porUnidade : [];

            if (!unidades.length) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="5" class="text-center text-muted">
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
                            <i class="fas fa-hospital text-primary mr-1"></i>
                            <strong>${escapeHtml(unidade.unidade ?? '-')}</strong>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-info p-2">
                                <i class="fas fa-clock"></i>
                                ${unidade.aguardando ?? 0}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-warning p-2">
                                <i class="fas fa-bullhorn"></i>
                                ${unidade.chamando ?? 0}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-success p-2">
                                <i class="fas fa-check"></i>
                                ${unidade.finalizados ?? 0}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge badge-danger p-2">
                                <i class="fas fa-user-times"></i>
                                ${unidade.evasao ?? 0}
                            </span>
                        </td>
                    </tr>
                `;
            }).join('');
        });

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