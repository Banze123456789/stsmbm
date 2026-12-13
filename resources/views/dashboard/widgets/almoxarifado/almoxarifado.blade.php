@if(
    isset($dados['mostrar']) &&
    $dados['mostrar']
)

    <style>

        /* ============================================================
           WIDGET TI ALMOXARIFADO
           ============================================================ */

        .dashboard-ti-card {

            width: 100% !important;
            max-width: 100% !important;

            border: 1px solid #dbe4ee !important;
            border-radius: 10px !important;

            overflow: hidden;

            background: #ffffff;

            position: relative;

            box-shadow:
                0 2px 8px rgba(15, 23, 42, 0.06);

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                border-color 0.25s ease;
        }


        /* ============================================================
           FAIXA SUPERIOR
           ============================================================ */

        .dashboard-ti-card::before {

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


        /* ============================================================
           HOVER DO CARD
           ============================================================ */

        .dashboard-ti-card:hover {

            transform:
                translateY(-3px);

            border-color:
                #b9cde2 !important;

            box-shadow:
                0 10px 24px rgba(15, 23, 42, 0.12),
                0 3px 8px rgba(13, 110, 253, 0.07);
        }


        /* ============================================================
           CABEÇALHO
           ============================================================ */

        .dashboard-ti-card > .card-header {

            min-height: 50px;

            padding: 10px 12px !important;

            display: flex !important;

            align-items: center !important;

            justify-content: space-between !important;

            background: linear-gradient(
                135deg,
                #f8fbff 0%,
                #eef5fc 100%
            );

            border-bottom:
                1px solid #e5edf5;
        }


        /* ============================================================
           TÍTULO
           ============================================================ */

        .dashboard-ti-card
            > .card-header
            h6 {

            margin: 0;

            margin-right: auto;

            color: #172554;

            font-size: 15px;

            font-weight: 700;

            line-height: 1.25;

            display: flex;

            align-items: center;

            gap: 8px;
        }


        .dashboard-ti-card
            > .card-header
            h6 i {

            width: 30px;

            height: 30px;

            display: inline-flex;

            align-items: center;

            justify-content: center;

            border-radius: 7px;

            background:
                #e4efff;

            color:
                #0d6efd;

            font-size:
                13px;

            transition:
                transform 0.25s ease,
                background 0.25s ease,
                box-shadow 0.25s ease;
        }


        .dashboard-ti-card:hover
            > .card-header
            h6 i {

            transform:
                scale(1.08)
                rotate(-4deg);

            background:
                #d8e9ff;

            box-shadow:
                0 4px 9px rgba(13, 110, 253, 0.14);
        }


        /* ============================================================
           BOTÕES DO CABEÇALHO
           ============================================================ */

        .dashboard-ti-card
            > .card-header
            .card-tools {

            margin-left: auto;

            display: flex;

            align-items: center;

            justify-content: flex-end;

            gap: 2px;

            flex-shrink: 0;
        }


        .dashboard-ti-card
            > .card-header
            .btn-tool {

            width: 28px;

            height: 28px;

            padding: 0;

            margin: 0;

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


        .dashboard-ti-card
            > .card-header
            .btn-tool:hover {

            background:
                #e2e8f0;

            color:
                #1e293b;

            transform:
                translateY(-2px)
                scale(1.05);
        }


        /* ============================================================
           CORPO
           ============================================================ */

        .dashboard-ti-card
            > .card-body {

            padding:
                12px !important;
        }


        /* ============================================================
           INDICADORES
           ============================================================ */

        .dashboard-ti-card
            .small-box {

            position: relative;

            overflow: hidden;

            border-radius: 8px;

            margin-bottom: 0;

            cursor: default;

            transition:
                transform 0.25s ease,
                box-shadow 0.25s ease,
                filter 0.25s ease;
        }


        /* ============================================================
           BRILHO DO INDICADOR
           ============================================================ */

        .dashboard-ti-card
            .small-box::after {

            content: '';

            position: absolute;

            width: 100px;

            height: 100px;

            top: -45px;

            right: -40px;

            border-radius: 50%;

            background:
                rgba(255, 255, 255, 0.12);

            pointer-events: none;

            transition:
                transform 0.35s ease,
                background 0.35s ease;
        }


        /* ============================================================
           HOVER DOS INDICADORES
           ============================================================ */

        .dashboard-ti-card
            .small-box:hover {

            transform:
                translateY(-5px)
                scale(1.015);

            box-shadow:
                0 10px 20px rgba(15, 23, 42, 0.16);

            filter:
                saturate(1.08);
        }


        .dashboard-ti-card
            .small-box:hover::after {

            transform:
                scale(1.8);

            background:
                rgba(255, 255, 255, 0.17);
        }


        /* ============================================================
           ÁREA INTERNA
           ============================================================ */

        .dashboard-ti-card
            .small-box
            .inner {

            position: relative;

            z-index: 2;
        }


        .dashboard-ti-card
            .small-box
            .inner h4 {

            font-size:
                24px;

            font-weight:
                800;

            line-height:
                1;

            transition:
                transform 0.25s ease,
                letter-spacing 0.25s ease;
        }


        .dashboard-ti-card
            .small-box:hover
            .inner h4 {

            transform:
                translateX(2px)
                scale(1.06);

            letter-spacing:
                0.2px;
        }


        .dashboard-ti-card
            .small-box
            .inner p {

            font-size:
                12px;

            font-weight:
                700;

            line-height:
                1.3;
        }


        /* ============================================================
           ÍCONE
           ============================================================ */

        .dashboard-ti-card
            .small-box
            .icon {

            z-index: 1;

            transition:
                transform 0.3s ease,
                opacity 0.3s ease;
        }


        .dashboard-ti-card
            .small-box:hover
            .icon {

            transform:
                scale(1.14)
                rotate(-6deg);

            opacity:
                0.95;
        }


        /* ============================================================
           ANIMAÇÃO QUANDO O VALOR FOR ATUALIZADO
           ============================================================ */

        .dashboard-ti-card
            [data-almoxarifado].valor-atualizado {

            animation:
                almoxarifadoValorAtualizado
                0.5s ease;
        }


        @keyframes almoxarifadoValorAtualizado {

            0% {
                transform: scale(1);
            }

            45% {
                transform: scale(1.18);
            }

            100% {
                transform: scale(1);
            }
        }


        /* ============================================================
           RESPONSIVIDADE
           ============================================================ */

        @media (max-width: 576px) {

            .dashboard-ti-card
                > .card-header {

                padding:
                    9px 10px !important;
            }


            .dashboard-ti-card
                > .card-header
                h6 {

                font-size:
                    14px;
            }


            .dashboard-ti-card
                > .card-body {

                padding:
                    10px !important;
            }


            .dashboard-ti-card
                .small-box {

                margin-bottom:
                    8px;
            }


            .dashboard-ti-card
                .small-box
                .inner h4 {

                font-size:
                    22px;
            }
        }


        /* ============================================================
           REDUÇÃO DE MOVIMENTO
           ============================================================ */

        @media (prefers-reduced-motion: reduce) {

            .dashboard-ti-card,
            .dashboard-ti-card *,
            .dashboard-ti-card::before {

                transition:
                    none !important;

                animation:
                    none !important;
            }
        }

    </style>


    <div
        class="card card-outline card-primary shadow-sm dashboard-ti-card"
        style="width: 100% !important; max-width: 100% !important;"
    >

        <div class="card-header py-2">

            <h6 class="mb-0">

                <i class="fas fa-boxes"></i>

                TI Almoxarifado

            </h6>


            <div class="card-tools">

                <button
                    type="button"
                    class="btn btn-tool"
                    data-card-widget="collapse"
                    title="Recolher"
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


        <div class="card-body p-2">

            <div class="row">

                {{-- ====================================================
                     ABAIXO DO MÍNIMO
                ===================================================== --}}

                <div
                    class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2"
                >

                    <div class="small-box bg-danger mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                data-almoxarifado="materiais_minimo"
                            >

                                {{ $dados['materiais_minimo'] ?? 0 }}

                            </h4>


                            <p class="mb-0">

                                Abaixo do mínimo

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-exclamation-triangle"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================
                     SOLICITAÇÕES PENDENTES
                ===================================================== --}}

                <div
                    class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2"
                >

                    <div class="small-box bg-warning mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                data-almoxarifado="solicitacoes_pendentes"
                            >

                                {{ $dados['solicitacoes_pendentes'] ?? 0 }}

                            </h4>


                            <p class="mb-0">

                                Solicitações pendentes

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-clipboard-list"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================
                     EXPEDIÇÕES
                ===================================================== --}}

                <div
                    class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2"
                >

                    <div class="small-box bg-info mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                data-almoxarifado="expedicoes_andamento"
                            >

                                {{ $dados['expedicoes_andamento'] ?? 0 }}

                            </h4>


                            <p class="mb-0">

                                Expedições

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-truck"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================
                     MOVIMENTAÇÕES DO MÊS
                ===================================================== --}}

                <div
                    class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2"
                >

                    <div class="small-box bg-success mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                data-almoxarifado="movimentacoes_mes"
                            >

                                {{ $dados['movimentacoes_mes'] ?? 0 }}

                            </h4>


                            <p class="mb-0">

                                Movimentações mês

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-exchange-alt"></i>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <script>
        (function () {

            function atualizarAlmoxarifado() {

                fetch(
                    '{{ route('almoxarifado.dashboard') }}',
                    {
                        method: 'GET',

                        headers: {
                            'X-Requested-With':
                                'XMLHttpRequest',

                            'Accept':
                                'application/json'
                        },

                        credentials:
                            'same-origin'
                    }
                )
                .then(function (response) {

                    if (!response.ok) {

                        throw new Error(
                            'HTTP ' +
                            response.status
                        );

                    }

                    return response.json();

                })
                .then(function (dados) {

                    if (
                        !dados ||
                        !dados.dados
                    ) {

                        throw new Error(
                            'Resposta do Dashboard do Almoxarifado inválida.'
                        );

                    }


                    const valores =
                        dados.dados;


                    const mapa = {

                        materiais_minimo:
                            valores.materiais_minimo ??
                            valores.estoqueBaixo ??
                            0,

                        solicitacoes_pendentes:
                            valores.solicitacoes_pendentes ??
                            valores.solicitacoesPendentes ??
                            0,

                        expedicoes_andamento:
                            valores.expedicoes_andamento ??
                            valores.expedicoesAndamento ??
                            0,

                        movimentacoes_mes:
                            valores.movimentacoes_mes ??
                            valores.movimentacoesMes ??
                            0

                    };


                    Object.keys(mapa)
                        .forEach(
                            function (chave) {

                                const elemento =
                                    document.querySelector(
                                        '[data-almoxarifado="' +
                                        chave +
                                        '"]'
                                    );


                                if (elemento) {

                                    const valorAnterior =
                                        elemento.textContent.trim();


                                    const novoValor =
                                        String(
                                            mapa[chave]
                                        );


                                    elemento.textContent =
                                        novoValor;


                                    /*
                                    |--------------------------------------------------------------------------
                                    | Animação somente quando o valor realmente mudar
                                    |--------------------------------------------------------------------------
                                    */

                                    if (
                                        valorAnterior !==
                                        novoValor
                                    ) {

                                        elemento.classList.remove(
                                            'valor-atualizado'
                                        );


                                        void elemento.offsetWidth;


                                        elemento.classList.add(
                                            'valor-atualizado'
                                        );


                                        setTimeout(
                                            function () {

                                                elemento.classList.remove(
                                                    'valor-atualizado'
                                                );

                                            },
                                            500
                                        );

                                    }

                                }

                            }
                        );


                    console.log(
                        'INDICADORES ALMOXARIFADO ATUALIZADOS.'
                    );

                })
                .catch(function (error) {

                    console.error(
                        'ERRO AO ATUALIZAR ALMOXARIFADO:',
                        error
                    );

                });

            }


            function assinarCanalAlmoxarifado() {

                if (!window.Echo) {

                    setTimeout(
                        assinarCanalAlmoxarifado,
                        300
                    );

                    return;
                }


                window.Echo
                    .private(
                        'almoxarifado.consolidado'
                    )
                    .listen(
                        '.almoxarifado.atualizados',
                        function () {

                            console.log(
                                'ATUALIZAÇÃO ALMOXARIFADO RECEBIDA.'
                            );


                            atualizarAlmoxarifado();

                        }
                    );


                console.log(
                    'CANAL ALMOXARIFADO CONSOLIDADO ASSINADO.'
                );

            }


            assinarCanalAlmoxarifado();

        })();
    </script>

@endif