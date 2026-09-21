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

                <i class="fas fa-desktop"></i>

                TI Equipamentos

            </h6>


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


        <div class="card-body p-2">

            <div class="row">


                {{-- ====================================================== --}}
                {{-- TOTAL --}}
                {{-- ====================================================== --}}

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

                    <div class="small-box bg-primary mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                id="equipamentos-total"
                            >

                                {{ $dados['total'] ?? 0 }}

                            </h4>

                            <p class="mb-0">

                                Total

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-laptop"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================== --}}
                {{-- ATIVOS --}}
                {{-- ====================================================== --}}

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

                    <div class="small-box bg-success mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                id="equipamentos-ativos"
                            >

                                {{ $dados['ativos'] ?? 0 }}

                            </h4>

                            <p class="mb-0">

                                Ativos

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-check-circle"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================== --}}
                {{-- MANUTENÇÃO --}}
                {{-- ====================================================== --}}

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

                    <div class="small-box bg-warning mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                id="equipamentos-manutencao"
                            >

                                {{ $dados['manutencao'] ?? 0 }}

                            </h4>

                            <p class="mb-0">

                                Manutenção

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-tools"></i>

                        </div>

                    </div>

                </div>


                {{-- ====================================================== --}}
                {{-- SEM MOVIMENTAÇÃO --}}
                {{-- ====================================================== --}}

                <div class="col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-2">

                    <div class="small-box bg-danger mb-0">

                        <div class="inner py-2">

                            <h4
                                class="mb-1"
                                id="equipamentos-sem-movimentacao"
                            >

                                {{ $dados['sem_movimentacao'] ?? 0 }}

                            </h4>

                            <p class="mb-0">

                                Sem Movimentação

                            </p>

                        </div>


                        <div class="icon">

                            <i class="fas fa-history"></i>

                        </div>

                    </div>

                </div>


            </div>

        </div>

    </div>


    @once

        <script>

            (function () {

                function atualizarEquipamentos() {

                    fetch(
                        @json(route('equipamentos.dashboard')),
                        {
                            method: 'GET',

                            headers: {
                                'Accept':
                                    'application/json',

                                'X-Requested-With':
                                    'XMLHttpRequest'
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
                                response.status
                            );

                        }

                        return response.json();

                    })
                    .then(function (dados) {

                        var total =
                            document.getElementById(
                                'equipamentos-total'
                            );

                        var ativos =
                            document.getElementById(
                                'equipamentos-ativos'
                            );

                        var manutencao =
                            document.getElementById(
                                'equipamentos-manutencao'
                            );

                        var semMovimentacao =
                            document.getElementById(
                                'equipamentos-sem-movimentacao'
                            );


                        if (total) {

                            total.textContent =
                                dados.total ?? 0;

                        }


                        if (ativos) {

                            ativos.textContent =
                                dados.ativos ?? 0;

                        }


                        if (manutencao) {

                            manutencao.textContent =
                                dados.manutencao ?? 0;

                        }


                        if (semMovimentacao) {

                            semMovimentacao.textContent =
                                dados.sem_movimentacao ??
                                dados.sem_historico ??
                                0;

                        }


                        console.log(
                            'EQUIPAMENTOS ATUALIZADOS.'
                        );

                    })
                    .catch(function (error) {

                        console.error(
                            'ERRO AO ATUALIZAR EQUIPAMENTOS:',
                            error
                        );

                    });

                }


                function assinarCanalEquipamentos() {

                    if (
                        typeof window.Echo ===
                        'undefined'
                    ) {

                        setTimeout(
                            assinarCanalEquipamentos,
                            300
                        );

                        return;

                    }


                    window.Echo
                        .private(
                            'equipamentos.consolidado'
                        )
                        .listen(
                            '.equipamentos.atualizados',
                            function () {

                                console.log(
                                    'ATUALIZAÇÃO EQUIPAMENTOS RECEBIDA.'
                                );

                                atualizarEquipamentos();

                            }
                        );


                    console.log(
                        'CANAL EQUIPAMENTOS CONSOLIDADO ASSINADO.'
                    );

                }


                assinarCanalEquipamentos();

            })();

        </script>

    @endonce

@endif