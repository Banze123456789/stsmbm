{{-- 
|--------------------------------------------------------------------------
| WIDGET PAINEL DE ATENDIMENTO - VISÃO UNIDADE
|--------------------------------------------------------------------------
| Mostra somente os indicadores da unidade do usuário logado.
|--------------------------------------------------------------------------
--}}

<div class="card card-outline card-primary">

    <div class="card-header">

        <h5 class="mb-0">

            <i class="fas fa-tv"></i>

            Painel de Atendimento RAE - Visão Unidade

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
        <div class="painel-rae-unidade-identificacao">
            <div class="painel-rae-unidade-title">
                <span class="painel-rae-unidade-title-icon"><i class="fas fa-hospital"></i></span>
                <div>
                    <strong id="painel-unidade-nome">{{ $dados['unidade'] ?? 'Unidade não definida' }}</strong>
                    <small>Indicadores de atendimento da unidade</small>
                </div>
            </div>
        </div>

        <div class="painel-rae-kpis">
            <div class="painel-rae-kpi painel-rae-kpi-info">
                <div class="painel-rae-kpi-icon"><i class="fas fa-clock"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-unidade-aguardando">{{ $dados['aguardando'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Aguardando</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-warning">
                <div class="painel-rae-kpi-icon"><i class="fas fa-bullhorn"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-unidade-chamando">{{ $dados['chamando'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Chamando</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-success">
                <div class="painel-rae-kpi-icon"><i class="fas fa-check-circle"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-unidade-finalizados">{{ $dados['finalizados'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Atendidos</span>
                </div>
            </div>
            <div class="painel-rae-kpi painel-rae-kpi-danger">
                <div class="painel-rae-kpi-icon"><i class="fas fa-user-times"></i></div>
                <div class="painel-rae-kpi-content">
                    <span class="painel-rae-kpi-value" id="painel-unidade-evasao">{{ $dados['evasao'] ?? 0 }}</span>
                    <span class="painel-rae-kpi-label">Evasões</span>
                </div>
            </div>
        </div>
    </div>

<style>
.card.card-outline.card-primary:has(.painel-rae-body) {
    border:0 !important; border-radius:12px !important; overflow:hidden !important;
    background:#f4f7fb !important; box-shadow:0 4px 18px rgba(16,45,78,.08) !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header {
    min-height:68px !important; padding:11px 16px !important; border:0 !important;
    color:#fff !important; background:linear-gradient(135deg,#102b5b 0%,#0d4b92 100%) !important;
    display:flex !important; align-items:center !important; justify-content:space-between !important;
}
.card.card-outline.card-primary:has(.painel-rae-body) .card-header h5 { color:#fff !important; font-size:1rem !important; font-weight:700 !important; }
.card.card-outline.card-primary:has(.painel-rae-body) .card-header h5 i { color:#5ec8ff !important; margin-right:8px !important; }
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
.card.card-outline.card-primary:has(.painel-rae-body) .card-tools .btn-tool { color:rgba(255,255,255,.82) !important; width:30px !important; height:30px !important; border-radius:7px !important; }
.card.card-outline.card-primary:has(.painel-rae-body) .card-tools .btn-tool:hover { color:#fff !important; background:rgba(255,255,255,.12) !important; }
.painel-rae-body { padding:14px !important; background:#f4f7fb !important; }
.painel-rae-unidade-identificacao { margin-bottom:10px; }
.painel-rae-unidade-title { display:flex; align-items:center; gap:9px; }
.painel-rae-unidade-title-icon { width:32px; height:32px; display:flex; align-items:center; justify-content:center; border-radius:8px; background:#e7f3ff; color:#087ef0; font-size:.82rem; }
.painel-rae-unidade-title div { display:flex; flex-direction:column; }
.painel-rae-unidade-title strong { color:#153b70; font-size:.86rem; line-height:1.1; }
.painel-rae-unidade-title small { color:#7b8da1; font-size:.65rem; margin-top:2px; }
.painel-rae-kpis { display:grid; grid-template-columns:repeat(4,minmax(0,1fr)); gap:10px; }
.painel-rae-kpi { min-height:92px; border-radius:9px; padding:13px 14px; display:flex; align-items:center; justify-content:space-between; color:#fff; position:relative; overflow:hidden; box-shadow:0 3px 9px rgba(15,45,80,.08); }
.painel-rae-kpi::after { content:""; position:absolute; width:100px; height:100px; right:-32px; bottom:-42px; border-radius:50%; background:rgba(255,255,255,.07); }
.painel-rae-kpi-info { background:linear-gradient(135deg,#079fe9,#1685df); }
.painel-rae-kpi-warning { background:linear-gradient(135deg,#ffbd17,#f0a900); }
.painel-rae-kpi-success { background:linear-gradient(135deg,#18b85b,#12a34a); }
.painel-rae-kpi-danger { background:linear-gradient(135deg,#ef334c,#dc263e); }
.painel-rae-kpi-content { display:flex; flex-direction:column; position:relative; z-index:2; }
.painel-rae-kpi-value { font-size:2rem; line-height:1; font-weight:800; letter-spacing:-.04em; }
.painel-rae-kpi-label { margin-top:8px; font-size:.75rem; font-weight:700; }
.painel-rae-kpi-icon { order:2; width:48px; height:48px; border-radius:12px; display:flex; align-items:center; justify-content:center; font-size:1.65rem; color:rgba(0,0,0,.16); position:relative; z-index:2; }
@media (max-width:900px) { .painel-rae-kpis { grid-template-columns:repeat(2,minmax(0,1fr)); } }
@media (max-width:575px) { .painel-rae-kpis { grid-template-columns:1fr; } .painel-rae-body { padding:10px !important; } }
</style>

@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (typeof window.Echo === 'undefined') {
        console.warn('Laravel Echo não está disponível para o widget Painel.');
        return;
    }

    const idUnidade = @json($dados['idunidade'] ?? null);

    if (!idUnidade) {
        return;
    }

    window.Echo
        .private('painel.unidade.' + idUnidade)
        .listen('.painel.atualizado', function (event) {
            const dados = event.unidade || {};

            const aguardando = document.getElementById('painel-unidade-aguardando');
            const chamando = document.getElementById('painel-unidade-chamando');
            const finalizados = document.getElementById('painel-unidade-finalizados');
            const evasao = document.getElementById('painel-unidade-evasao');
            const nome = document.getElementById('painel-unidade-nome');

            if (aguardando) aguardando.textContent = dados.aguardando ?? 0;
            if (chamando) chamando.textContent = dados.chamando ?? 0;
            if (finalizados) finalizados.textContent = dados.finalizados ?? 0;
            if (evasao) evasao.textContent = dados.evasao ?? 0;
            if (nome && dados.unidade) nome.textContent = dados.unidade;
        });
});
</script>
@endonce