<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-school mr-2 text-primary"></i>

            PSE — Visão Consolidada

        </h3>

        <div class="card-tools">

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


    <div class="card-body">

        {{-- ============================================================
             INDICADORES
        ============================================================= --}}

        <div class="row">

            <div class="col-lg-3 col-md-6">

                <div class="small-box bg-info">

                    <div class="inner">

                        <h3>
                            <span id="pseConsolidadoEscolas">{{ number_format($dados['escolas'], 0, ',', '.') }}</span>
                        </h3>

                        <p>Escolas</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-school"></i>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3>
                            <span id="pseConsolidadoAlunos">{{ number_format($dados['alunos'], 0, ',', '.') }}</span>
                        </h3>

                        <p>Alunos</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-user-graduate"></i>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="small-box bg-primary">

                    <div class="inner">

                        <h3>
                            <span id="pseConsolidadoAvaliacoes">{{ number_format($dados['avaliacoes'], 0, ',', '.') }}</span>
                        </h3>

                        <p>Avaliações</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-clipboard-check"></i>

                    </div>

                </div>

            </div>


            <div class="col-lg-3 col-md-6">

                <div class="small-box bg-warning">

                    <div class="inner">

                        <h3>
                            <span id="pseConsolidadoUnidades">{{ number_format($dados['unidades'], 0, ',', '.') }}</span>
                        </h3>

                        <p>Unidades</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-hospital"></i>

                    </div>

                </div>

            </div>

        </div>


        {{-- ============================================================
             GRÁFICOS
        ============================================================= --}}

        <div class="row">

            {{-- GRÁFICO 1 --}}

            <div class="col-lg-6">

                <div class="card card-outline card-info shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-chart-bar mr-2"></i>

                            Avaliações por unidade

                        </h3>

                    </div>

                    <div class="card-body">

                        <div
                            style="
                                position: relative;
                                height: 320px;
                                width: 100%;
                            "
                        >

                            <canvas id="pseConsolidadoAvaliacoesUnidade"></canvas>

                        </div>

                    </div>

                </div>

            </div>


            {{-- GRÁFICO 2 --}}

            <div class="col-lg-6">

                <div class="card card-outline card-success shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-chart-line mr-2"></i>

                            Evolução das avaliações

                        </h3>

                    </div>

                    <div class="card-body">

                        <div
                            style="
                                position: relative;
                                height: 320px;
                                width: 100%;
                            "
                        >

                            <canvas id="pseConsolidadoAvaliacoesMes"></canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
(function () {

    if (typeof Chart === 'undefined') {
        console.error('Chart.js não foi carregado.');
        return;
    }

    let chartUnidade = null;
    let chartMes = null;

    const meses = [
        'Jan',
        'Fev',
        'Mar',
        'Abr',
        'Mai',
        'Jun',
        'Jul',
        'Ago',
        'Set',
        'Out',
        'Nov',
        'Dez'
    ];

    function atualizarIndicadores(dados) {

        const escolas =
            document.getElementById(
                'pseConsolidadoEscolas'
            );

        const alunos =
            document.getElementById(
                'pseConsolidadoAlunos'
            );

        const avaliacoes =
            document.getElementById(
                'pseConsolidadoAvaliacoes'
            );

        const unidades =
            document.getElementById(
                'pseConsolidadoUnidades'
            );

        if (escolas) {
            escolas.textContent =
                Number(dados.escolas ?? 0)
                    .toLocaleString('pt-BR');
        }

        if (alunos) {
            alunos.textContent =
                Number(dados.alunos ?? 0)
                    .toLocaleString('pt-BR');
        }

        if (avaliacoes) {
            avaliacoes.textContent =
                Number(dados.avaliacoes ?? 0)
                    .toLocaleString('pt-BR');
        }

        if (unidades) {
            unidades.textContent =
                Number(dados.unidades ?? 0)
                    .toLocaleString('pt-BR');
        }
    }

    function atualizarGraficoUnidades(dados) {

        if (!chartUnidade) {
            return;
        }

        const registros =
            dados.avaliacoes_por_unidade ?? [];

        chartUnidade.data.labels =
            registros.map(
                item =>
                    'Unidade ' + item.idunidade
            );

        chartUnidade.data.datasets[0].data =
            registros.map(
                item => Number(item.total)
            );

        chartUnidade.update();
    }

    function atualizarGraficoMes(dados) {

        if (!chartMes) {
            return;
        }

        const registros =
            dados.avaliacoes_por_mes ?? [];

        chartMes.data.labels =
            registros.map(
                item =>
                    meses[
                        Number(item.mes) - 1
                    ]
            );

        chartMes.data.datasets[0].data =
            registros.map(
                item => Number(item.total)
            );

        chartMes.update();
    }

    function inicializarGraficos() {

        const canvasUnidade =
            document.getElementById(
                'pseConsolidadoAvaliacoesUnidade'
            );

        if (canvasUnidade) {

            const dadosUnidade =
                @json($dados['avaliacoes_por_unidade'] ?? []);

            chartUnidade = new Chart(
                canvasUnidade,
                {
                    type: 'bar',

                    data: {
                        labels: dadosUnidade.map(
                            item =>
                                'Unidade ' + item.idunidade
                        ),

                        datasets: [
                            {
                                label: 'Avaliações',

                                data: dadosUnidade.map(
                                    item =>
                                        Number(item.total)
                                )
                            }
                        ]
                    },

                    options: {
                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: false
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                }
            );
        }

        const canvasMes =
            document.getElementById(
                'pseConsolidadoAvaliacoesMes'
            );

        if (canvasMes) {

            const dadosMes =
                @json($dados['avaliacoes_por_mes'] ?? []);

            chartMes = new Chart(
                canvasMes,
                {
                    type: 'line',

                    data: {
                        labels: dadosMes.map(
                            item =>
                                meses[
                                    Number(item.mes) - 1
                                ]
                        ),

                        datasets: [
                            {
                                label: 'Avaliações',

                                data: dadosMes.map(
                                    item =>
                                        Number(item.total)
                                ),

                                tension: 0.35,

                                fill: false
                            }
                        ]
                    },

                    options: {
                        responsive: true,

                        maintainAspectRatio: false,

                        plugins: {
                            legend: {
                                display: true
                            }
                        },

                        scales: {
                            y: {
                                beginAtZero: true,

                                ticks: {
                                    precision: 0
                                }
                            }
                        }
                    }
                }
            );
        }
    }

    async function atualizarPseConsolidado() {

        try {

            const resposta =
                await fetch(
                    @json(route('pse.dashboard.consolidado')),
                    {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    }
                );

            if (!resposta.ok) {
                throw new Error(
                    'HTTP ' + resposta.status
                );
            }

            const dados =
                await resposta.json();

            atualizarIndicadores(dados);
            atualizarGraficoUnidades(dados);
            atualizarGraficoMes(dados);

            console.log(
                'PSE CONSOLIDADO atualizado via WebSocket.'
            );

        } catch (erro) {

            console.error(
                'Erro ao atualizar PSE Consolidado:',
                erro
            );
        }
    }

    inicializarGraficos();

    function assinarCanalPseConsolidado() {

        if (!window.Echo) {
            setTimeout(assinarCanalPseConsolidado, 300);
            return;
        }

        window.Echo
            .private('pse.consolidado')
            .listen(
                '.pse.atualizados',
                function () {
                    atualizarPseConsolidado();
                }
            );

        console.log(
            'CANAL PSE CONSOLIDADO ASSINADO.'
        );
    }

    assinarCanalPseConsolidado();

})();
</script>