@if(
    isset($dados['mostrar']) &&
    $dados['mostrar']
)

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

                {{-- ABAIXO DO MÍNIMO --}}
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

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

                {{-- SOLICITAÇÕES PENDENTES --}}
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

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

                {{-- EXPEDIÇÕES --}}
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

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

                {{-- MOVIMENTAÇÕES DO MÊS --}}
                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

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

                fetch('{{ route('almoxarifado.dashboard') }}', {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    },
                    credentials: 'same-origin'
                })
                .then(function (response) {

                    if (!response.ok) {
                        throw new Error(
                            'HTTP ' + response.status
                        );
                    }

                    return response.json();

                })
                .then(function (dados) {

                    if (!dados || !dados.dados) {
                        throw new Error(
                            'Resposta do Dashboard do Almoxarifado inválida.'
                        );
                    }

                    const valores = dados.dados;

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

                    Object.keys(mapa).forEach(function (chave) {

                        const elemento = document.querySelector(
                            '[data-almoxarifado="' + chave + '"]'
                        );

                        if (elemento) {
                            elemento.textContent = mapa[chave];
                        }

                    });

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
                    .private('almoxarifado.consolidado')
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