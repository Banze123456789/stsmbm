<style>
    /* ============================================================
       WIDGET TRANSPORTES - VISÃO DA UNIDADE
       ============================================================ */

    #widget-transportes-unidade {
        border: 1px solid #dbe4ee;
        border-radius: 10px;
        overflow: hidden;
        background: #fff;
        position: relative;

        box-shadow:
            0 2px 8px rgba(15, 23, 42, 0.06);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
    }

    #widget-transportes-unidade::before {
        content: '';

        position: absolute;

        top: 0;
        left: 0;
        right: 0;

        height: 3px;

        background: linear-gradient(
            90deg,
            #0d6efd,
            #3b82f6,
            #60a5fa
        );

        z-index: 3;
    }

    /*
    |--------------------------------------------------------------------------
    | Efeito no card principal
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade:hover {
        transform: translateY(-3px);

        border-color: #b9cde2;

        box-shadow:
            0 10px 24px rgba(15, 23, 42, 0.12),
            0 3px 8px rgba(13, 110, 253, 0.08);
    }

    /*
    |--------------------------------------------------------------------------
    | Cabeçalho
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade > .card-header {
        min-height: 50px;

        padding: 10px 12px;

        display: flex;
        align-items: center;
        justify-content: space-between;

        background: linear-gradient(
            135deg,
            #f8fbff 0%,
            #eef5fc 100%
        );

        border-bottom: 1px solid #e5edf5;
    }

    /*
    |--------------------------------------------------------------------------
    | Título
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        > .card-header
        .card-title {

        margin: 0;
        margin-right: auto;

        color: #172554;

        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;

        display: flex;
        align-items: center;
    }

    #widget-transportes-unidade
        > .card-header
        .card-title i {

        transition:
            transform 0.25s ease;
    }

    #widget-transportes-unidade:hover
        > .card-header
        .card-title i {

        transform:
            scale(1.1)
            rotate(-4deg);
    }

    /*
    |--------------------------------------------------------------------------
    | Botões do cabeçalho - sempre à direita
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        > .card-header
        .card-tools {

        margin-left: auto;

        display: flex;
        align-items: center;
        justify-content: flex-end;

        gap: 2px;

        flex-shrink: 0;
    }

    #widget-transportes-unidade
        > .card-header
        .btn-tool {

        width: 28px;
        height: 28px;

        padding: 0;

        border-radius: 6px;

        color: #64748b;

        display: inline-flex;
        align-items: center;
        justify-content: center;

        transition:
            background 0.2s ease,
            color 0.2s ease,
            transform 0.2s ease;
    }

    #widget-transportes-unidade
        > .card-header
        .btn-tool:hover {

        background: #e2e8f0;

        color: #1e293b;

        transform:
            translateY(-2px)
            scale(1.05);
    }

    /*
    |--------------------------------------------------------------------------
    | Indicadores
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-indicador {

        position: relative;

        overflow: hidden;

        border-radius: 8px;

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            filter 0.25s ease;
    }

    #widget-transportes-unidade
        .transportes-indicador::after {

        content: '';

        position: absolute;

        width: 90px;
        height: 90px;

        right: -35px;
        top: -35px;

        border-radius: 50%;

        background:
            rgba(255, 255, 255, 0.10);

        pointer-events: none;

        transition:
            transform 0.3s ease;
    }

    #widget-transportes-unidade
        .transportes-indicador:hover {

        transform:
            translateY(-5px);

        box-shadow:
            0 9px 18px rgba(15, 23, 42, 0.15);

        filter:
            saturate(1.06);
    }

    #widget-transportes-unidade
        .transportes-indicador:hover::after {

        transform:
            scale(1.8);
    }

    /*
    |--------------------------------------------------------------------------
    | Ícone dos indicadores
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-indicador
        .icon {

        transition:
            transform 0.3s ease,
            opacity 0.3s ease;
    }

    #widget-transportes-unidade
        .transportes-indicador:hover
        .icon {

        transform:
            scale(1.12)
            rotate(-5deg);

        opacity: 0.95;
    }

    /*
    |--------------------------------------------------------------------------
    | Número dos indicadores
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-indicador
        h3 {

        font-size: 24px;

        font-weight: 800;
    }

    /*
    |--------------------------------------------------------------------------
    | Texto dos indicadores
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-indicador
        p {

        font-size: 12px;

        font-weight: 700;
    }

    /*
    |--------------------------------------------------------------------------
    | CARDS DOS GRÁFICOS
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-grafico {

        border-radius: 9px;

        overflow: hidden;

        border: 1px solid #dbe4ee;

        background: #ffffff;

        transition:
            transform 0.28s ease,
            box-shadow 0.28s ease,
            border-color 0.28s ease;
    }

    #widget-transportes-unidade
        .transportes-grafico:hover {

        transform:
            translateY(-4px);

        border-color:
            #b9cde2;

        box-shadow:
            0 10px 22px rgba(15, 23, 42, 0.11),
            0 2px 8px rgba(13, 110, 253, 0.06);
    }

    /*
    |--------------------------------------------------------------------------
    | Cabeçalho dos gráficos
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-grafico
        > .card-header {

        min-height: 46px;

        padding: 9px 12px;

        background:
            linear-gradient(
                135deg,
                #f8fafc,
                #f1f5f9
            );

        border-bottom:
            1px solid #e5edf5;

        transition:
            background 0.25s ease;
    }

    #widget-transportes-unidade
        .transportes-grafico:hover
        > .card-header {

        background:
            linear-gradient(
                135deg,
                #f5f9ff,
                #edf5ff
            );
    }

    #widget-transportes-unidade
        .transportes-grafico
        > .card-header
        .card-title {

        font-size: 14px;

        font-weight: 700;

        color: #173b68;
    }

    /*
    |--------------------------------------------------------------------------
    | Ícone do título do gráfico
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-grafico
        > .card-header
        i {

        transition:
            transform 0.25s ease;
    }

    #widget-transportes-unidade
        .transportes-grafico:hover
        > .card-header
        i {

        transform:
            scale(1.15)
            rotate(-5deg);
    }

    /*
    |--------------------------------------------------------------------------
    | ÁREA DO GRÁFICO
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-chart-area {

        position: relative;

        height: 300px;

        width: 100%;

        padding: 4px;

        border-radius: 8px;

        transition:
            background 0.25s ease,
            box-shadow 0.25s ease;
    }

    #widget-transportes-unidade
        .transportes-grafico:hover
        .transportes-chart-area {

        background:
            radial-gradient(
                circle at center,
                rgba(13, 110, 253, 0.025),
                transparent 70%
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Canvas
    |--------------------------------------------------------------------------
    */

    #widget-transportes-unidade
        .transportes-grafico
        canvas {

        transition:
            filter 0.25s ease;
    }

    #widget-transportes-unidade
        .transportes-grafico:hover
        canvas {

        filter:
            drop-shadow(
                0 3px 6px rgba(15, 23, 42, 0.07)
            );
    }

    /*
    |--------------------------------------------------------------------------
    | LEGENDA PERSONALIZADA
    |--------------------------------------------------------------------------
    */

    .transportes-legenda-tipos {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-wrap: wrap;

        gap: 8px;

        margin-top: 10px;

        padding:
            2px 4px 4px;
    }

    .transportes-legenda-item {

        display: inline-flex;

        align-items: center;

        gap: 7px;

        min-height: 32px;

        padding:
            6px 11px;

        border:
            1px solid #e2e8f0;

        border-radius: 7px;

        background:
            #f8fafc;

        color:
            #475569;

        font-size:
            11px;

        font-weight:
            700;

        cursor:
            default;

        transition:
            transform 0.2s ease,
            background 0.2s ease,
            border-color 0.2s ease,
            box-shadow 0.2s ease;
    }

    .transportes-legenda-item:hover {

        transform:
            translateY(-2px);

        background:
            #ffffff;

        border-color:
            #cbd7e3;

        box-shadow:
            0 4px 10px rgba(15, 23, 42, 0.08);
    }

    .transportes-legenda-icone {

        width: 24px;

        height: 24px;

        border-radius: 6px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        color: #ffffff;

        font-size: 11px;

        flex-shrink: 0;

        transition:
            transform 0.2s ease;
    }

    .transportes-legenda-item:hover
        .transportes-legenda-icone {

        transform:
            scale(1.1);
    }

    .transportes-legenda-texto {

        line-height: 1;

        white-space: nowrap;
    }

    /*
    |--------------------------------------------------------------------------
    | CORES DOS TIPOS
    |--------------------------------------------------------------------------
    */

    .transportes-legenda-passageiro {
        background: #3498db;
    }

    .transportes-legenda-motoboy {
        background: #ff5f7d;
    }

    .transportes-legenda-remanejamento {
        background: #ff9f43;
    }

    /*
    |--------------------------------------------------------------------------
    | RESPONSIVIDADE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 576px) {

        #widget-transportes-unidade
            > .card-header {

            padding:
                9px 10px;
        }

        #widget-transportes-unidade
            > .card-header
            .card-title {

            font-size:
                14px;
        }

        #widget-transportes-unidade
            .transportes-indicador {

            margin-bottom:
                10px;
        }

        .transportes-legenda-tipos {

            gap:
                6px;

            margin-top:
                8px;
        }

        .transportes-legenda-item {

            padding:
                5px 8px;

            font-size:
                10.5px;
        }

        .transportes-legenda-icone {

            width:
                22px;

            height:
                22px;

            font-size:
                10px;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Menos movimento
    |--------------------------------------------------------------------------
    */

    @media (prefers-reduced-motion: reduce) {

        #widget-transportes-unidade,
        #widget-transportes-unidade *,
        #widget-transportes-unidade::before {

            transition:
                none !important;

            animation:
                none !important;
        }
    }
</style>


<div
    class="card card-outline card-primary shadow-sm"
    id="widget-transportes-unidade"
>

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

                <div
                    class="small-box bg-info transportes-indicador"
                >

                    <div class="inner">

                        <h3
                            id="transportesUnidadeSolicitacoes"
                        >
                            {{ number_format($dados['solicitacoes'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>
                            Solicitações
                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-list-alt"></i>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-4 col-12">

                <div
                    class="small-box bg-success transportes-indicador"
                >

                    <div class="inner">

                        <h3
                            id="transportesUnidadeAgendadas"
                        >
                            {{ number_format($dados['agendadas'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>
                            Agendadas
                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-calendar-check"></i>

                    </div>

                </div>

            </div>


            <div class="col-lg-4 col-md-4 col-12">

                <div
                    class="small-box bg-danger transportes-indicador"
                >

                    <div class="inner">

                        <h3
                            id="transportesUnidadeCanceladas"
                        >
                            {{ number_format($dados['canceladas'] ?? 0, 0, ',', '.') }}
                        </h3>

                        <p>
                            Canceladas
                        </p>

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

            {{-- ========================================================
                 SOLICITAÇÕES POR TIPO
            ========================================================= --}}

            <div class="col-lg-6">

                <div
                    class="card card-outline card-info shadow-sm h-100 transportes-grafico"
                >

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-chart-pie mr-2"></i>

                            Solicitações por tipo

                        </h3>

                    </div>


                    <div class="card-body">

                        <div
                            class="transportes-chart-area"
                        >

                            <canvas
                                id="transportesUnidadePorTipo"
                            ></canvas>

                        </div>


                        <div
                            id="transportesUnidadeLegendaTipos"
                            class="transportes-legenda-tipos"
                        ></div>

                    </div>

                </div>

            </div>


            {{-- ========================================================
                 EVOLUÇÃO MENSAL
            ========================================================= --}}

            <div class="col-lg-6">

                <div
                    class="card card-outline card-primary shadow-sm h-100 transportes-grafico"
                >

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-chart-line mr-2"></i>

                            Evolução mensal

                        </h3>

                    </div>


                    <div class="card-body">

                        <div
                            class="transportes-chart-area"
                        >

                            <canvas
                                id="transportesUnidadePorMes"
                            ></canvas>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<script
    type="application/json"
    id="transportesUnidadeDados"
>
    @json($dados)
</script>


<script
    src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"
></script>


<script>
(function () {

    const idUnidade =
        Number(
            @json($dados['idunidade'] ?? null)
        );


    /*
    |--------------------------------------------------------------------------
    | Tipos
    |--------------------------------------------------------------------------
    */

    const mapaTipos = {

        1: 'Passageiro',

        2: 'Motoboy',

        3: 'Remanejamento'

    };


    /*
    |--------------------------------------------------------------------------
    | Ícones
    |--------------------------------------------------------------------------
    */

    const mapaIconesTipos = {

        1: 'fa-user',

        2: 'fa-motorcycle',

        3: 'fa-arrows-rotate'

    };


    /*
    |--------------------------------------------------------------------------
    | Classes de cor
    |--------------------------------------------------------------------------
    */

    const mapaClassesTipos = {

        1: 'transportes-legenda-passageiro',

        2: 'transportes-legenda-motoboy',

        3: 'transportes-legenda-remanejamento'

    };


    /*
    |--------------------------------------------------------------------------
    | Cores
    |--------------------------------------------------------------------------
    */

    const mapaCoresTipos = {

        1: '#3498db',

        2: '#ff5f7d',

        3: '#ff9f43'

    };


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


    let chartTipo = null;

    let chartMes = null;


    /*
    |--------------------------------------------------------------------------
    | Número
    |--------------------------------------------------------------------------
    */

    function numero(valor) {

        return Number(
            valor ?? 0
        ).toLocaleString('pt-BR');

    }


    /*
    |--------------------------------------------------------------------------
    | Atualiza indicadores
    |--------------------------------------------------------------------------
    */

    function atualizarCards(dados) {

        const solicitacoes =
            document.getElementById(
                'transportesUnidadeSolicitacoes'
            );


        const agendadas =
            document.getElementById(
                'transportesUnidadeAgendadas'
            );


        const canceladas =
            document.getElementById(
                'transportesUnidadeCanceladas'
            );


        if (solicitacoes) {

            solicitacoes.textContent =
                numero(
                    dados.solicitacoes
                );

        }


        if (agendadas) {

            agendadas.textContent =
                numero(
                    dados.agendadas
                );

        }


        if (canceladas) {

            canceladas.textContent =
                numero(
                    dados.canceladas
                );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Legenda personalizada
    |--------------------------------------------------------------------------
    */

    function atualizarLegendaTipos(dadosTipo) {

        const legenda =
            document.getElementById(
                'transportesUnidadeLegendaTipos'
            );


        if (!legenda) {

            return;

        }


        legenda.innerHTML = '';


        dadosTipo.forEach(
            function (item) {

                const tipo =
                    Number(
                        item.tipo_servico_id
                    );


                const nome =
                    mapaTipos[tipo] ??
                    'Outros';


                const icone =
                    mapaIconesTipos[tipo] ??
                    'fa-circle';


                const classeCor =
                    mapaClassesTipos[tipo] ??
                    '';


                const elemento =
                    document.createElement(
                        'div'
                    );


                elemento.className =
                    'transportes-legenda-item';


                elemento.innerHTML =

                    '<span class="transportes-legenda-icone ' +
                    classeCor +
                    '">' +

                        '<i class="fas ' +
                        icone +
                        '"></i>' +

                    '</span>' +

                    '<span class="transportes-legenda-texto">' +
                    nome +
                    '</span>';


                legenda.appendChild(
                    elemento
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Atualiza gráficos
    |--------------------------------------------------------------------------
    */

    function atualizarGraficos(dados) {

        const dadosTipo =
            Array.isArray(
                dados.por_tipo
            )
                ? dados.por_tipo
                : [];


        const dadosMes =
            Array.isArray(
                dados.por_mes
            )
                ? dados.por_mes
                : [];


        /*
        |--------------------------------------------------------------------------
        | Doughnut
        |--------------------------------------------------------------------------
        */

        if (chartTipo) {

            chartTipo.data.labels =
                dadosTipo.map(
                    function (item) {

                        return (
                            mapaTipos[
                                item.tipo_servico_id
                            ] ??
                            'Outros'
                        );

                    }
                );


            chartTipo.data.datasets[0].data =
                dadosTipo.map(
                    function (item) {

                        return Number(
                            item.total
                        );

                    }
                );


            chartTipo.data.datasets[0].backgroundColor =
                dadosTipo.map(
                    function (item) {

                        return (
                            mapaCoresTipos[
                                Number(
                                    item.tipo_servico_id
                                )
                            ] ??
                            '#94a3b8'
                        );

                    }
                );


            chartTipo.update();

        }


        /*
        |--------------------------------------------------------------------------
        | Linha
        |--------------------------------------------------------------------------
        */

        if (chartMes) {

            chartMes.data.labels =
                dadosMes.map(
                    function (item) {

                        return (
                            meses[
                                Number(item.mes) - 1
                            ]
                        );

                    }
                );


            chartMes.data.datasets[0].data =
                dadosMes.map(
                    function (item) {

                        return Number(
                            item.total
                        );

                    }
                );


            chartMes.update();

        }


        atualizarLegendaTipos(
            dadosTipo
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Aplica dados
    |--------------------------------------------------------------------------
    */

    function aplicarDados(dados) {

        if (!dados) {

            return;

        }


        atualizarCards(
            dados
        );


        atualizarGraficos(
            dados
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Chart.js
    |--------------------------------------------------------------------------
    */

    if (
        typeof Chart === 'undefined'
    ) {

        console.error(
            'Chart.js não foi carregado.'
        );

        return;

    }


    const canvasTipo =
        document.getElementById(
            'transportesUnidadePorTipo'
        );


    const canvasMes =
        document.getElementById(
            'transportesUnidadePorMes'
        );


    /*
    |--------------------------------------------------------------------------
    | GRÁFICO DOUGHNUT
    |--------------------------------------------------------------------------
    */

    if (canvasTipo) {

        const dadosTipo =
            @json(
                $dados['por_tipo'] ?? []
            );


        chartTipo =
            new Chart(
                canvasTipo,
                {

                    type: 'doughnut',

                    data: {

                        labels:
                            dadosTipo.map(
                                function (item) {

                                    return (
                                        mapaTipos[
                                            item.tipo_servico_id
                                        ] ??
                                        'Outros'
                                    );

                                }
                            ),

                        datasets: [

                            {

                                data:
                                    dadosTipo.map(
                                        function (item) {

                                            return Number(
                                                item.total
                                            );

                                        }
                                    ),

                                backgroundColor:
                                    dadosTipo.map(
                                        function (item) {

                                            return (
                                                mapaCoresTipos[
                                                    Number(
                                                        item.tipo_servico_id
                                                    )
                                                ] ??
                                                '#94a3b8'
                                            );

                                        }
                                    ),

                                borderColor:
                                    '#ffffff',

                                borderWidth:
                                    2,

                                /*
                                |--------------------------------------------------------------------------
                                | Efeito normal
                                |--------------------------------------------------------------------------
                                */

                                hoverOffset:
                                    16,

                                hoverBorderWidth:
                                    4,

                                hoverBorderColor:
                                    '#ffffff',

                                /*
                                |--------------------------------------------------------------------------
                                | Cursor / destaque
                                |--------------------------------------------------------------------------
                                */

                                hoverBackgroundColor:
                                    dadosTipo.map(
                                        function (item) {

                                            return (
                                                mapaCoresTipos[
                                                    Number(
                                                        item.tipo_servico_id
                                                    )
                                                ] ??
                                                '#94a3b8'
                                            );

                                        }
                                    )

                            }

                        ]

                    },


                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        cutout: '58%',

                        /*
                        |--------------------------------------------------------------------------
                        | Interação
                        |--------------------------------------------------------------------------
                        */

                        interaction: {

                            mode: 'nearest',

                            intersect: true

                        },

                        animation: {

                            animateRotate: true,

                            animateScale: true,

                            duration: 700

                        },

                        plugins: {

                            legend: {

                                display: false

                            },

                            tooltip: {

                                enabled: true,

                                displayColors: true,

                                padding: 12,

                                cornerRadius: 8,

                                titleFont: {

                                    size: 12,

                                    weight: '700'

                                },

                                bodyFont: {

                                    size: 12

                                },

                                callbacks: {

                                    label:
                                        function (context) {

                                            const valor =
                                                Number(
                                                    context.raw ?? 0
                                                ).toLocaleString(
                                                    'pt-BR'
                                                );


                                            return (
                                                ' ' +
                                                context.label +
                                                ': ' +
                                                valor
                                            );

                                        }

                                }

                            }

                        }

                    }

                }
            );


        atualizarLegendaTipos(
            dadosTipo
        );

    }


    /*
    |--------------------------------------------------------------------------
    | GRÁFICO DE LINHA
    |--------------------------------------------------------------------------
    */

    if (canvasMes) {

        const dadosMes =
            @json(
                $dados['por_mes'] ?? []
            );


        chartMes =
            new Chart(
                canvasMes,
                {

                    type: 'line',

                    data: {

                        labels:
                            dadosMes.map(
                                function (item) {

                                    return (
                                        meses[
                                            Number(item.mes) - 1
                                        ]
                                    );

                                }
                            ),

                        datasets: [

                            {

                                label:
                                    'Solicitações',

                                data:
                                    dadosMes.map(
                                        function (item) {

                                            return Number(
                                                item.total
                                            );

                                        }
                                    ),

                                tension:
                                    0.35,

                                fill:
                                    false,

                                /*
                                |--------------------------------------------------------------------------
                                | Pontos normais
                                |--------------------------------------------------------------------------
                                */

                                pointRadius:
                                    4,

                                pointHoverRadius:
                                    8,

                                pointHitRadius:
                                    14,

                                pointHoverBorderWidth:
                                    3,

                                pointBorderWidth:
                                    2,

                                borderWidth:
                                    3,

                                /*
                                |--------------------------------------------------------------------------
                                | Animação
                                |--------------------------------------------------------------------------
                                */

                                animation: {

                                    duration:
                                        500

                                }

                            }

                        ]

                    },


                    options: {

                        responsive: true,

                        maintainAspectRatio: false,

                        /*
                        |--------------------------------------------------------------------------
                        | Interação
                        |--------------------------------------------------------------------------
                        */

                        interaction: {

                            mode: 'index',

                            intersect: false

                        },

                        hover: {

                            mode: 'nearest',

                            intersect: false

                        },

                        plugins: {

                            legend: {

                                display: true,

                                position: 'bottom',

                                labels: {

                                    font: {

                                        size: 11,

                                        weight: '600'

                                    },

                                    padding: 15,

                                    usePointStyle: true,

                                    pointStyle:
                                        'circle'

                                }

                            },

                            tooltip: {

                                enabled: true,

                                mode: 'index',

                                intersect: false,

                                padding: 12,

                                cornerRadius: 8,

                                titleFont: {

                                    size: 12,

                                    weight: '700'

                                },

                                bodyFont: {

                                    size: 12

                                },

                                callbacks: {

                                    label:
                                        function (context) {

                                            const valor =
                                                Number(
                                                    context.raw ?? 0
                                                ).toLocaleString(
                                                    'pt-BR'
                                                );


                                            return (
                                                ' Solicitações: ' +
                                                valor
                                            );

                                        }

                                }

                            }

                        },

                        scales: {

                            x: {

                                grid: {

                                    display:
                                        false

                                },

                                ticks: {

                                    font: {

                                        size: 11

                                    }

                                }

                            },

                            y: {

                                beginAtZero:
                                    true,

                                ticks: {

                                    precision:
                                        0,

                                    font: {

                                        size: 11

                                    }

                                }

                            }

                        }

                    }

                }
            );

    }


    /*
    |--------------------------------------------------------------------------
    | Atualiza widget
    |--------------------------------------------------------------------------
    */

    function atualizarWidgetTransportes() {

        const widgetAtual =
            document.getElementById(
                'transportesUnidadeDados'
            );


        if (!widgetAtual) {

            console.warn(
                'Dados do widget de Transportes Unidade não encontrados.'
            );

            return;

        }


        const url =
            new URL(
                window.location.href
            );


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

        .then(
            function (response) {

                if (!response.ok) {

                    throw new Error(
                        'HTTP ' +
                        response.status +
                        ' ao atualizar Transportes Unidade.'
                    );

                }


                return response.text();

            }
        )

        .then(
            function (html) {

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

            }
        )

        .catch(
            function (erro) {

                console.error(
                    'Erro ao buscar atualização do Transportes Unidade:',
                    erro
                );

            }
        );

    }


    /*
    |--------------------------------------------------------------------------
    | Canal Echo
    |--------------------------------------------------------------------------
    */

    function iniciarCanalTransportes() {

        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {

            return false;

        }


        if (
            window.__transportesUnidadeCanal ===
            'transportes.unidade.' +
            idUnidade
        ) {

            return true;

        }


        const canalFinal =
            'transportes.unidade.' +
            idUnidade;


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

        if (
            !iniciarCanalTransportes()
        ) {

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