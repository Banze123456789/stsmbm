@if(
    isset($dados['mostrar']) &&
    $dados['mostrar']
)

<style>

    /* ============================================================
       WIDGET TI PASSA PLANTÃO
       ============================================================ */

    #passaplantao-widget {

        width: 100%;

        position: relative;

        margin-bottom: 0;
    }


    #passaplantao-widget > .card {

        width: 100%;

        border: 1px solid #dbe4ee;

        border-radius: 10px;

        overflow: hidden;

        background: #ffffff;

        box-shadow:
            0 2px 8px rgba(15, 23, 42, 0.06);

        transition:
            transform 0.25s ease,
            box-shadow 0.25s ease,
            border-color 0.25s ease;
    }


    /* ============================================================
       EFEITO NO CARD
       ============================================================ */

    #passaplantao-widget > .card:hover {

        transform:
            translateY(-3px);

        border-color:
            #b9cde2;

        box-shadow:
            0 10px 24px rgba(15, 23, 42, 0.12),
            0 3px 8px rgba(13, 110, 253, 0.07);
    }


    /* ============================================================
       FAIXA SUPERIOR
       ============================================================ */

    #passaplantao-widget > .card::before {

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

        z-index: 5;
    }


    /* ============================================================
       CABEÇALHO
       ============================================================ */

    #passaplantao-widget
        .card-header {

        min-height: 50px;

        padding:
            10px 12px !important;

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

    #passaplantao-widget
        .card-header
        h6 {

        margin: 0;

        margin-right: auto;

        color:
            #172554;

        font-size:
            15px;

        font-weight:
            700;

        line-height:
            1.25;

        display:
            flex;

        align-items:
            center;

        gap:
            8px;
    }


    #passaplantao-widget
        .card-header
        h6 i {

        width:
            30px;

        height:
            30px;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        border-radius:
            7px;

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


    #passaplantao-widget:hover
        .card-header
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

    #passaplantao-widget
        .card-header
        .card-tools {

        margin-left:
            auto;

        display:
            flex;

        align-items:
            center;

        justify-content:
            flex-end;

        gap:
            2px;

        flex-shrink:
            0;
    }


    #passaplantao-widget
        .card-header
        .btn-tool {

        width:
            28px;

        height:
            28px;

        padding:
            0;

        margin:
            0;

        border-radius:
            6px;

        color:
            #64748b;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        transition:
            background 0.2s ease,
            color 0.2s ease,
            transform 0.2s ease;
    }


    #passaplantao-widget
        .card-header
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

    #passaplantao-widget
        .card-body {

        padding:
            10px !important;
    }


    /* ============================================================
       TABELA
       ============================================================ */

    #passaplantao-widget
        .table-responsive {

        border-radius:
            8px;

        overflow:
            hidden;
    }


    #passaplantao-widget
        table {

        margin-bottom:
            0;

        border-collapse:
            separate;

        border-spacing:
            0;

        font-size:
            12px;
    }


    /* ============================================================
       CABEÇALHO DA TABELA
       ============================================================ */

    #passaplantao-widget
        thead {

        background:
            #eef4f9;
    }


    #passaplantao-widget
        thead th {

        padding:
            8px 9px;

        color:
            #334155;

        font-size:
            11.5px;

        font-weight:
            700;

        text-transform:
            none;

        border-top:
            0;

        border-bottom:
            1px solid #dbe4ee;

        white-space:
            nowrap;
    }


    /* ============================================================
       LINHAS
       ============================================================ */

    #passaplantao-widget
        tbody tr {

        background:
            #ffffff;

        transition:
            background 0.2s ease,
            transform 0.2s ease,
            box-shadow 0.2s ease;
    }


    #passaplantao-widget
        tbody tr:hover {

        background:
            #f5f9ff;

        box-shadow:
            inset 3px 0 0 #0d6efd;
    }


    #passaplantao-widget
        tbody td {

        padding:
            8px 9px;

        vertical-align:
            middle;

        color:
            #334155;

        border-top:
            1px solid #edf2f7;

        transition:
            color 0.2s ease;
    }


    #passaplantao-widget
        tbody tr:hover td {

        color:
            #1e293b;
    }


    /* ============================================================
       ÍCONES DAS COLUNAS
       ============================================================ */

    #passaplantao-widget
        tbody td > i {

        width:
            18px;

        text-align:
            center;

        margin-right:
            5px;

        transition:
            transform 0.2s ease;
    }


    #passaplantao-widget
        tbody tr:hover
        td > i {

        transform:
            scale(1.12);
    }


    /* ============================================================
       BADGES DE PRIORIDADE
       ============================================================ */

    #passaplantao-widget
        .badge {

        min-width:
            76px;

        padding:
            5px 8px;

        border-radius:
            6px;

        font-size:
            11px;

        font-weight:
            700;

        display:
            inline-flex;

        align-items:
            center;

        justify-content:
            center;

        gap:
            4px;

        transition:
            transform 0.2s ease,
            box-shadow 0.2s ease,
            filter 0.2s ease;
    }


    #passaplantao-widget
        tbody tr:hover
        .badge {

        transform:
            translateY(-1px);

        box-shadow:
            0 3px 7px rgba(15, 23, 42, 0.10);

        filter:
            saturate(1.08);
    }


    /* ============================================================
       PRIORIDADE CRÍTICA
       ============================================================ */

    #passaplantao-widget
        .badge-danger {

        background:
            #dc3545;
    }


    /* ============================================================
       PRIORIDADE ALTA
       ============================================================ */

    #passaplantao-widget
        .badge-warning {

        background:
            #ffc107;

        color:
            #212529;
    }


    /* ============================================================
       PRIORIDADE MÉDIA
       ============================================================ */

    #passaplantao-widget
        .badge-info {

        background:
            #17a2b8;
    }


    /* ============================================================
       PRIORIDADE BAIXA
       ============================================================ */

    #passaplantao-widget
        .badge-success {

        background:
            #28a745;
    }


    /* ============================================================
       ESTADO VAZIO
       ============================================================ */

    #passaplantao-widget
        tbody
        .text-muted {

        font-size:
            12px;
    }


    #passaplantao-widget
        tbody
        .text-muted
        i {

        margin-right:
            5px;

        color:
            #94a3b8;
    }


    /* ============================================================
       RESPONSIVIDADE
       ============================================================ */

    @media (max-width: 576px) {

        #passaplantao-widget
            .card-header {

            padding:
                9px 10px !important;
        }


        #passaplantao-widget
            .card-header
            h6 {

            font-size:
                14px;
        }


        #passaplantao-widget
            .card-body {

            padding:
                8px !important;
        }


        #passaplantao-widget
            thead th {

            font-size:
                11px;

            padding:
                7px 8px;
        }


        #passaplantao-widget
            tbody td {

            font-size:
                11.5px;

            padding:
                7px 8px;
        }


        #passaplantao-widget
            .badge {

            min-width:
                70px;

            font-size:
                10px;
        }

    }


    /* ============================================================
       REDUÇÃO DE MOVIMENTO
       ============================================================ */

    @media (prefers-reduced-motion: reduce) {

        #passaplantao-widget,
        #passaplantao-widget *,
        #passaplantao-widget::before {

            transition:
                none !important;

            animation:
                none !important;
        }

    }

</style>


<div
    class="col-12"
    id="passaplantao-widget"
>


    <div
        class="card card-outline card-primary shadow-sm"
    >


        <div class="card-header py-2">


            <h6 class="mb-0">

                <i class="fas fa-clipboard-check"></i>

                TI Passa Plantão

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


            <div class="table-responsive">


                <table
                    class="table table-sm table-hover mb-0"
                >


                    <thead class="bg-light">


                        <tr>


                            <th>
                                Unidade
                            </th>


                            <th>
                                Usuário
                            </th>


                            <th class="text-center">
                                Prioridade
                            </th>


                            <th class="text-center">
                                Data/Hora
                            </th>


                        </tr>


                    </thead>


                    <tbody>


                    @forelse(
                        $dados['registros'] ?? []
                        as $registro
                    )


                        <tr>


                            <td>

                                <i
                                    class="fas fa-hospital text-primary"
                                ></i>

                                {{ $registro->unidade ?? '-' }}

                            </td>


                            <td>

                                <i
                                    class="fas fa-user text-secondary"
                                ></i>

                                {{ $registro->nome ?? '-' }}

                            </td>


                            <td class="text-center">


                                @if(
                                    ($registro->prioridade ?? '') == 'Crítica'
                                )


                                    <span
                                        class="badge badge-danger"
                                    >

                                        <i
                                            class="fas fa-exclamation-triangle"
                                        ></i>

                                        Crítica

                                    </span>


                                @elseif(
                                    ($registro->prioridade ?? '') == 'Alta'
                                )


                                    <span
                                        class="badge badge-warning"
                                    >

                                        <i
                                            class="fas fa-arrow-up"
                                        ></i>

                                        Alta

                                    </span>


                                @elseif(
                                    ($registro->prioridade ?? '') == 'Média'
                                )


                                    <span
                                        class="badge badge-info"
                                    >

                                        <i
                                            class="fas fa-minus"
                                        ></i>

                                        Média

                                    </span>


                                @else


                                    <span
                                        class="badge badge-success"
                                    >

                                        <i
                                            class="fas fa-arrow-down"
                                        ></i>

                                        {{ $registro->prioridade ?? 'Baixa' }}

                                    </span>


                                @endif


                            </td>


                            <td class="text-center">


                                <i
                                    class="far fa-clock"
                                ></i>


                                {{
                                    \Carbon\Carbon::parse(
                                        $registro->created_at
                                    )->format('d/m/Y H:i')
                                }}


                            </td>


                        </tr>


                    @empty


                        <tr>


                            <td
                                colspan="4"
                                class="text-center text-muted py-3"
                            >

                                <i
                                    class="fas fa-info-circle"
                                ></i>

                                Nenhum passa plantão registrado.

                            </td>


                        </tr>


                    @endforelse


                    </tbody>


                </table>


            </div>


        </div>


    </div>


</div>


<script>
(function () {

    const idWidget =
        'passaplantao-widget';


    function atualizarWidgetPassaPlantao() {

        const widgetAtual =
            document.getElementById(
                idWidget
            );


        if (!widgetAtual) {

            console.warn(
                'Widget de Passa Plantão não encontrado.'
            );

            return;
        }


        const url =
            new URL(
                window.location.href
            );


        url.searchParams.set(
            '_passaplantao',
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
                    ' ao atualizar Passa Plantão.'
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


            const novoWidget =
                documento.getElementById(
                    idWidget
                );


            const widgetAtualizado =
                document.getElementById(
                    idWidget
                );


            if (
                !novoWidget ||
                !widgetAtualizado
            ) {

                console.warn(
                    'Widget atualizado de Passa Plantão não encontrado.'
                );

                return;

            }


            widgetAtualizado.innerHTML =
                novoWidget.innerHTML;

        })
        .catch(function (error) {

            console.error(
                'Erro ao atualizar o widget de Passa Plantão:',
                error
            );

        });

    }


    function iniciarCanalPassaPlantao() {

        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {

            return false;

        }


        if (
            window.__passaPlantaoCanal ===
            'passaplantao.consolidado'
        ) {

            return true;

        }


        window.Echo
            .private(
                'passaplantao.consolidado'
            )
            .listen(
                '.passaplantao.atualizados',
                function (event) {

                    console.log(
                        'EVENTO PASSA PLANTÃO RECEBIDO:',
                        event
                    );


                    atualizarWidgetPassaPlantao();

                }
            );


        window.__passaPlantaoCanal =
            'passaplantao.consolidado';


        console.log(
            'CANAL PASSA PLANTÃO ASSINADO: passaplantao.consolidado'
        );


        return true;

    }


    if (
        window.__passaPlantaoListenerInicializado
    ) {

        return;

    }


    window.__passaPlantaoListenerInicializado =
        true;


    if (
        iniciarCanalPassaPlantao()
    ) {

        return;

    }


    let tentativas = 0;


    const intervalo =
        setInterval(
            function () {

                tentativas++;


                if (
                    iniciarCanalPassaPlantao()
                ) {

                    clearInterval(
                        intervalo
                    );

                    return;

                }


                if (
                    tentativas >= 300
                ) {

                    clearInterval(
                        intervalo
                    );


                    console.warn(
                        'Laravel Echo não ficou disponível para o widget de Passa Plantão.'
                    );

                }

            },
            100
        );

})();
</script>


@endif