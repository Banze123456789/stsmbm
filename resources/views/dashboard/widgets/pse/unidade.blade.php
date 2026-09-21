<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <h3 class="card-title"> 

            <i class="fas fa-school mr-2 text-primary"></i>

            PSE — Programa Saúde na Escola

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
                            <span id="pseUnidadeEscolas">{{ number_format($dados['escolas'], 0, ',', '.') }}</span>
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
                            <span id="pseUnidadeAlunos">{{ number_format($dados['alunos'], 0, ',', '.') }}</span>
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
                            <span id="pseUnidadeAvaliacoes">{{ number_format($dados['avaliacoes'], 0, ',', '.') }}</span>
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
                            <span id="pseUnidadeAvaliacoesMesTotal">{{ number_format($dados['avaliacoes_mes'], 0, ',', '.') }}</span>
                        </h3>

                        <p>Este mês</p>

                    </div>

                    <div class="icon">

                        <i class="fas fa-calendar-alt"></i>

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

                <div class="card card-outline card-primary shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-chart-line mr-2"></i>

                            Avaliações por mês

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

                            <canvas id="pseUnidadeAvaliacoesMes"></canvas>

                        </div>

                    </div>

                </div>

            </div>


            {{-- GRÁFICO 2 --}}

            <div class="col-lg-6">

                <div class="card card-outline card-success shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-tooth mr-2"></i>

                            Indicadores odontológicos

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

                            <canvas id="pseUnidadeOdontologico"></canvas>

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

    const idUnidadePse = @json(auth()->user()->idunidade ?? null);

    let chartMes = null;
    let chartOdonto = null;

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
            document.getElementById('pseUnidadeEscolas');

        const alunos =
            document.getElementById('pseUnidadeAlunos');

        const avaliacoes =
            document.getElementById('pseUnidadeAvaliacoes');

        const avaliacoesMes =
            document.getElementById('pseUnidadeAvaliacoesMesTotal');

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

        if (avaliacoesMes) {
            avaliacoesMes.textContent =
                Number(dados.avaliacoes_mes ?? 0)
                    .toLocaleString('pt-BR');
        }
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

    function atualizarGraficoOdonto(dados) {

        if (!chartOdonto) {
            return;
        }

        const odontologico =
            dados.odontologico ?? {};

        chartOdonto.data.datasets[0].data = [
            Number(odontologico.verniz_fluor || 0),
            Number(odontologico.recebeu_art || 0),
            Number(odontologico.selante || 0),
            Number(odontologico.cariostatico || 0),
            Number(odontologico.encaminhado_ubs || 0)
        ];

        chartOdonto.update();
    }

    function inicializarGraficos() {

        const canvasMes =
            document.getElementById(
                'pseUnidadeAvaliacoesMes'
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

        const canvasOdonto =
            document.getElementById(
                'pseUnidadeOdontologico'
            );

        if (canvasOdonto) {

            const odontologico =
                @json($dados['odontologico'] ?? []);

            chartOdonto = new Chart(
                canvasOdonto,
                {
                    type: 'bar',

                    data: {
                        labels: [
                            'Verniz com flúor',
                            'ART',
                            'Selante',
                            'Cariostático',
                            'Encaminhamento UBS'
                        ],

                        datasets: [
                            {
                                label: 'Quantidade',

                                data: [
                                    Number(
                                        odontologico.verniz_fluor || 0
                                    ),
                                    Number(
                                        odontologico.recebeu_art || 0
                                    ),
                                    Number(
                                        odontologico.selante || 0
                                    ),
                                    Number(
                                        odontologico.cariostatico || 0
                                    ),
                                    Number(
                                        odontologico.encaminhado_ubs || 0
                                    )
                                ]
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
    }

    async function atualizarPseUnidade() {

        try {

            const resposta =
                await fetch(
                    @json(route('pse.dashboard.unidade')),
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
            atualizarGraficoMes(dados);
            atualizarGraficoOdonto(dados);

            console.log(
                'PSE UNIDADE atualizado via WebSocket.'
            );

        } catch (erro) {

            console.error(
                'Erro ao atualizar PSE Unidade:',
                erro
            );
        }
    }

    inicializarGraficos();

    function assinarCanalPseUnidade() {

        if (!idUnidadePse) {
            console.warn(
                'ID da unidade não está disponível para o widget PSE.'
            );
            return;
        }

        if (!window.Echo) {
            setTimeout(assinarCanalPseUnidade, 300);
            return;
        }

        const canal = 'pse.unidade.' + idUnidadePse;

        window.Echo
            .private(canal)
            .listen(
                '.pse.atualizados',
                function () {
                    atualizarPseUnidade();
                }
            );

        console.log(
            'CANAL PSE UNIDADE ASSINADO:',
            canal
        );
    }

    assinarCanalPseUnidade();

})();
</script>