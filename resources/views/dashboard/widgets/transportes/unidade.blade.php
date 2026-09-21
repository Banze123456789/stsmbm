<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-route mr-2 text-primary"></i>
            Transportes — Visão da Unidade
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

            <div class="col-lg-4 col-md-4 col-12">

                <div class="small-box bg-info">

                    <div class="inner">

                        <h3 id="transportesUnidadeSolicitacoes">
                            {{ number_format($dados['solicitacoes'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>Solicitações</p>

                    </div>

                    <div class="icon">
                        <i class="fas fa-list-alt"></i>
                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-4 col-12">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3 id="transportesUnidadeAgendadas">
                            {{ number_format($dados['agendadas'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>Agendadas</p>

                    </div>

                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-4 col-12">

                <div class="small-box bg-danger">

                    <div class="inner">

                        <h3 id="transportesUnidadeCanceladas">
                            {{ number_format($dados['canceladas'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>Canceladas</p>

                    </div>

                    <div class="icon">
                        <i class="fas fa-ban"></i>
                    </div>

                </div>

            </div>

        </div>


        {{-- ============================================================
             GRÁFICOS
        ============================================================= --}}

        <div class="row">

            <div class="col-lg-6">

                <div class="card card-outline card-info shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="fas fa-chart-pie mr-2"></i>
                            Solicitações por tipo
                        </h3>

                    </div>

                    <div class="card-body">

                        <div
                            style="
                                position: relative;
                                height: 300px;
                                width: 100%;
                            "
                        >

                            <canvas id="transportesUnidadePorTipo"></canvas>

                        </div>

                    </div>

                </div>

            </div>


            <div class="col-lg-6">

                <div class="card card-outline card-primary shadow-sm h-100">

                    <div class="card-header">

                        <h3 class="card-title">
                            <i class="fas fa-chart-line mr-2"></i>
                            Evolução mensal
                        </h3>

                    </div>

                    <div class="card-body">

                        <div
                            style="
                                position: relative;
                                height: 300px;
                                width: 100%;
                            "
                        >

                            <canvas id="transportesUnidadePorMes"></canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

<script type="application/json" id="transportesUnidadeDados">@json($dados)</script>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>

<script>
(function () {

    const idUnidade = Number(@json($dados['idunidade'] ?? null));

    const mapaTipos = {
        1: 'Passageiro',
        2: 'Motoboy',
        3: 'Remanejamento'
    };

    const meses = [
        'Jan','Fev','Mar','Abr','Mai','Jun',
        'Jul','Ago','Set','Out','Nov','Dez'
    ];

    let chartTipo = null;
    let chartMes = null;

    function numero(valor) {
        return Number(valor ?? 0).toLocaleString('pt-BR');
    }

    function atualizarCards(dados) {
        const solicitacoes = document.getElementById('transportesUnidadeSolicitacoes');
        const agendadas = document.getElementById('transportesUnidadeAgendadas');
        const canceladas = document.getElementById('transportesUnidadeCanceladas');

        if (solicitacoes) solicitacoes.textContent = numero(dados.solicitacoes);
        if (agendadas) agendadas.textContent = numero(dados.agendadas);
        if (canceladas) canceladas.textContent = numero(dados.canceladas);
    }

    function atualizarGraficos(dados) {
        const dadosTipo = Array.isArray(dados.por_tipo) ? dados.por_tipo : [];
        const dadosMes = Array.isArray(dados.por_mes) ? dados.por_mes : [];

        if (chartTipo) {
            chartTipo.data.labels = dadosTipo.map(
                item => mapaTipos[item.tipo_servico_id] ?? 'Outros'
            );
            chartTipo.data.datasets[0].data = dadosTipo.map(
                item => Number(item.total)
            );
            chartTipo.update();
        }

        if (chartMes) {
            chartMes.data.labels = dadosMes.map(
                item => meses[Number(item.mes) - 1]
            );
            chartMes.data.datasets[0].data = dadosMes.map(
                item => Number(item.total)
            );
            chartMes.update();
        }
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

    const canvasTipo = document.getElementById('transportesUnidadePorTipo');
    const canvasMes = document.getElementById('transportesUnidadePorMes');

    if (canvasTipo) {
        const dadosTipo = @json($dados['por_tipo'] ?? []);

        chartTipo = new Chart(canvasTipo, {
            type: 'doughnut',
            data: {
                labels: dadosTipo.map(
                    item => mapaTipos[item.tipo_servico_id] ?? 'Outros'
                ),
                datasets: [{
                    data: dadosTipo.map(item => Number(item.total))
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { position: 'bottom' } }
            }
        });
    }

    if (canvasMes) {
        const dadosMes = @json($dados['por_mes'] ?? []);

        chartMes = new Chart(canvasMes, {
            type: 'line',
            data: {
                labels: dadosMes.map(
                    item => meses[Number(item.mes) - 1]
                ),
                datasets: [{
                    label: 'Solicitações',
                    data: dadosMes.map(item => Number(item.total)),
                    tension: 0.35,
                    fill: false
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { beginAtZero: true, ticks: { precision: 0 } }
                }
            }
        });
    }

    function atualizarWidgetTransportes() {

        const widgetAtual =
            document.getElementById('transportesUnidadeDados');

        if (!widgetAtual) {
            console.warn(
                'Dados do widget de Transportes Unidade não encontrados.'
            );
            return;
        }

        const url =
            new URL(window.location.href);

        url.searchParams.set(
            '_transportes_refresh',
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
                    ' ao atualizar Transportes Unidade.'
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
                    'transportesUnidadeDados'
                );

            if (!estado) {
                console.error(
                    'Dados do widget de Transportes Unidade não encontrados na resposta.'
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
                    'Erro ao atualizar dados do Transportes Unidade:',
                    erro
                );
            }
        })
        .catch(function (erro) {

            console.error(
                'Erro ao buscar atualização do Transportes Unidade:',
                erro
            );
        });
    }

    function iniciarCanalTransportes() {

        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {
            return false;
        }

        if (
            window.__transportesUnidadeCanal ===
            'transportes.unidade.' + idUnidade
        ) {
            return true;
        }

        const canalFinal =
            'transportes.unidade.' + idUnidade;

        window.Echo
            .private(canalFinal)
            .listen(
                '.transportes.atualizados',
                function (event) {

                    console.log(
                        'EVENTO TRANSPORTES UNIDADE RECEBIDO:',
                        event
                    );

                    if (
                        event &&
                        event.idunidade &&
                        Number(event.idunidade) !==
                        Number(idUnidade)
                    ) {
                        return;
                    }

                    atualizarWidgetTransportes();
                }
            );

        window.__transportesUnidadeCanal =
            canalFinal;

        console.log(
            'CANAL TRANSPORTES UNIDADE ASSINADO:',
            canalFinal
        );

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Echo pode ser carregado depois desta View.
    |--------------------------------------------------------------------------
    */

    if (idUnidade) {

        if (!iniciarCanalTransportes()) {

            const intervaloEcho =
                setInterval(
                    function () {

                        if (
                            iniciarCanalTransportes()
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
    } else {
        console.warn(
            'Unidade do usuário não definida para o widget de Transportes.'
        );
    }

})();
</script>