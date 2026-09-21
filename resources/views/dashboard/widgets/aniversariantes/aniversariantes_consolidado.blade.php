<div id="aniversariantes-consolidado-widget">
<div class="card card-outline card-primary shadow-sm aniversariantes-card">

    @php

        $mesAtual = [
            1 => 'Janeiro',
            2 => 'Fevereiro',
            3 => 'Março',
            4 => 'Abril',
            5 => 'Maio',
            6 => 'Junho',
            7 => 'Julho',
            8 => 'Agosto',
            9 => 'Setembro',
            10 => 'Outubro',
            11 => 'Novembro',
            12 => 'Dezembro',
        ][now()->month];

    @endphp


    <div class="card-header">

        <div class="d-flex justify-content-between align-items-center">

            <h3 class="card-title mb-0 aniversariantes-consolidado-title">

                <span class="aniversariantes-consolidado-icon">
                    <i class="fas fa-birthday-cake"></i>
                </span>

                <span class="aniversariantes-consolidado-title-text">
                    <span class="aniversariantes-consolidado-main-title">
                        Aniversariantes de {{ $mesAtual }}
                    </span>

                    <span class="aniversariantes-consolidado-subtitle">
                        Visão Geral — {{ isset($nomeUnidade) ? $nomeUnidade : 'Visão Geral' }}
                    </span>

                    <span class="aniversariantes-consolidado-date">
                        <i class="far fa-calendar-alt"></i>
                        Hoje é {{ now()->format('d') }} de {{ $mesAtual }} de {{ now()->format('Y') }}
                    </span>
                </span>

            </h3>


            <div class="card-tools d-flex align-items-center">

                <span class="badge badge-primary mr-2">

                    {{ $dados->count() }}

                </span>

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

    </div>


    <div class="card-body">

        @if($dados->isEmpty())

            <div class="text-center text-muted py-3">

                <i class="fas fa-birthday-cake fa-2x mb-2"></i>

                <p class="mb-0">

                    Nenhum aniversariante neste mês.

                </p>

            </div>

        @else

            <div class="aniversariantes-consolidado-toolbar">

                <div class="aniversariantes-consolidado-search">
                    <i class="fas fa-search"></i>
                    <input
                        type="search"
                        id="aniversariantes-consolidado-busca"
                        class="form-control"
                        placeholder="Buscar por nome..."
                        autocomplete="off"
                    >
                </div>

                <div class="aniversariantes-consolidado-filtros" role="group" aria-label="Filtros de aniversariantes">
                    <button type="button" class="aniversariantes-filtro ativo" data-filtro="todos">
                        Todos <span>{{ $dados->count() }}</span>
                    </button>
                    <button type="button" class="aniversariantes-filtro" data-filtro="hoje">
                        Hoje <span class="filtro-hoje">0</span>
                    </button>
                    <button type="button" class="aniversariantes-filtro" data-filtro="semana">
                        Esta semana <span class="filtro-semana">0</span>
                    </button>
                    <button type="button" class="aniversariantes-filtro" data-filtro="mes">
                        Este mês <span>{{ $dados->count() }}</span>
                    </button>
                </div>

                <button type="button" class="aniversariantes-ver-todos" id="aniversariantes-consolidado-limpar">
                    <i class="fas fa-external-link-alt"></i>
                    Ver todos
                </button>

            </div>

            <div class="aniversariantes-scroll">

                <div class="aniversariantes-list">

                    @foreach($dados as $aniversariante)

                        @php

                            $fotoPadrao = asset(
                                'assets/img/avatar.png'
                            );

                            $foto = $fotoPadrao;


                            if (!empty($aniversariante->foto)) {

                                $fotoBanco = ltrim(
                                    trim($aniversariante->foto),
                                    '/'
                                );


                                if (
                                    str_starts_with(
                                        $fotoBanco,
                                        'http://'
                                    )
                                    ||
                                    str_starts_with(
                                        $fotoBanco,
                                        'https://'
                                    )
                                ) {

                                    $foto = $fotoBanco;

                                } elseif (
                                    str_starts_with(
                                        $fotoBanco,
                                        'storage/'
                                    )
                                ) {

                                    $foto = asset(
                                        $fotoBanco
                                    );

                                } else {

                                    $foto = asset(
                                        'storage/' . $fotoBanco
                                    );

                                }

                            }


                            $dataNascimento = $aniversariante->datanasc

                                ? \Carbon\Carbon::parse(
                                    $aniversariante->datanasc
                                )

                                : null;


                            $ehHoje = $dataNascimento

                                && $dataNascimento->format('m-d')
                                    === now()->format('m-d');

                        @endphp


                        <div
                            class="aniversariante-item"
                            data-nome="{{ $aniversariante->nome }}"
                            data-data="{{ $dataNascimento ? $dataNascimento->format('d/m') : '' }}"
                            data-cargo="{{ $aniversariante->cargo ?? '' }}"
                            data-unidade="{{ $aniversariante->unidade ?? '' }}"
                        >

                            <div class="aniversariante-foto-wrapper">

                                @if($ehHoje)

                                    <span class="aniversariante-hoje">
                                        🎉
                                    </span>

                                @endif


                                <img
                                    src="{{ $foto }}"
                                    alt="{{ $aniversariante->nome }}"
                                    class="aniversariante-foto {{ $ehHoje ? 'aniversariante-foto-hoje' : '' }}"
                                    onerror="this.onerror=null;this.src='{{ $fotoPadrao }}';"
                                >

                            </div>


                            <div class="aniversariante-nome">

                                {{ $aniversariante->nome }}

                            </div>

                            <div class="aniversariante-data-visivel">
                                <i class="far fa-calendar-alt"></i>
                                {{ $dataNascimento ? $dataNascimento->format('d/m') : '--/--' }}
                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        @endif

    </div>

</div>
</div>


<div
    id="aniversariante-hover-card"
    class="aniversariante-hover-card"
>

    <div class="aniversariante-hover-header">

        <div class="aniversariante-hover-icon">

            <i class="fas fa-user"></i>

        </div>


        <div class="aniversariante-hover-nome"></div>

    </div>


    <div class="aniversariante-hover-body">

        <div class="aniversariante-hover-linha aniversariante-hover-data">

            <span class="aniversariante-hover-icone">

                <i class="fas fa-birthday-cake"></i>

            </span>


            <span class="aniversariante-hover-valor"></span>

        </div>


        <div class="aniversariante-hover-linha aniversariante-hover-cargo">

            <span class="aniversariante-hover-icone">

                <i class="fas fa-briefcase"></i>

            </span>


            <span class="aniversariante-hover-valor"></span>

        </div>


        <div class="aniversariante-hover-linha aniversariante-hover-unidade">

            <span class="aniversariante-hover-icone">

                <i class="fas fa-building"></i>

            </span>


            <span class="aniversariante-hover-valor"></span>

        </div>

    </div>

</div>


<style>

.aniversariantes-card {
    position: relative;
}


.aniversariantes-scroll {

    width: 100%;

    overflow-x: auto;

    overflow-y: hidden;

    padding: 8px 4px 8px;

    scrollbar-width: thin;

}


.aniversariantes-list {

    display: flex;

    flex-wrap: nowrap;

    align-items: flex-start;

    gap: 22px;

    width: max-content;

    min-width: 100%;

}


.aniversariante-item {

    position: relative;

    flex: 0 0 78px;

    width: 78px;

    text-align: center;

    cursor: pointer;

}


.aniversariante-foto-wrapper {

    position: relative;

    display: inline-block;

}


.aniversariante-foto {

    width: 58px;

    height: 58px;

    object-fit: cover;

    border-radius: 50%;

    border: 2px solid #dee2e6;

    transition: all .2s ease;

    cursor: pointer;

    display: block;

}


.aniversariante-foto:hover {

    transform: scale(1.10);

    border-color: #007bff;

    box-shadow: 0 4px 12px rgba(0, 0, 0, .22);

}


.aniversariante-foto-hoje {

    border-color: #28a745;

    box-shadow: 0 0 0 2px rgba(40, 167, 69, .15);

}


.aniversariante-hoje {

    position: absolute;

    right: -7px;

    top: -9px;

    z-index: 3;

    font-size: 16px;

    line-height: 16px;

}


.aniversariante-nome {

    margin-top: 6px;

    font-size: 12px;

    font-weight: 600;

    line-height: 15px;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;

}


.aniversariante-hover-card {

    position: fixed;

    display: none;

    width: 280px;

    background: #343a40;

    color: #fff;

    border-radius: 9px;

    box-shadow: 0 8px 25px rgba(0, 0, 0, .28);

    z-index: 999999;

    overflow: hidden;

    pointer-events: none;

}


.aniversariante-hover-card.ativo {

    display: block;

}


.aniversariante-hover-header {

    display: flex;

    align-items: center;

    gap: 10px;

    padding: 12px 14px;

    background: #007bff;

}


.aniversariante-hover-icon {

    width: 34px;

    height: 34px;

    flex: 0 0 34px;

    display: flex;

    align-items: center;

    justify-content: center;

    background: rgba(255,255,255,.18);

    border-radius: 50%;

    font-size: 15px;

}


.aniversariante-hover-nome {

    font-size: 14px;

    font-weight: 700;

    line-height: 18px;

    word-break: break-word;

}


.aniversariante-hover-body {

    padding: 10px 14px 12px;

}


.aniversariante-hover-linha {

    display: flex;

    align-items: flex-start;

    gap: 9px;

    padding: 5px 0;

    font-size: 12px;

    line-height: 17px;

}


.aniversariante-hover-icone {

    width: 18px;

    flex: 0 0 18px;

    text-align: center;

    color: #80bdff;

}


.aniversariante-hover-valor {

    color: #f8f9fa;

    word-break: break-word;

}


.aniversariantes-scroll::-webkit-scrollbar {
    height: 6px;
}


.aniversariantes-scroll::-webkit-scrollbar-thumb {

    background: #c8c8c8;

    border-radius: 10px;

}


.aniversariantes-scroll::-webkit-scrollbar-track {

    background: #f1f1f1;

}


@media (max-width: 576px) {

    .aniversariantes-list {
        gap: 18px;
    }


    .aniversariante-item {

        flex-basis: 70px;

        width: 70px;

    }


    .aniversariante-foto {

        width: 52px;

        height: 52px;

    }


    .aniversariante-hover-card {

        width: 250px;

    }

}

</style>


<script>

(function () {

    const itens = document.querySelectorAll(
        '.aniversariantes-card .aniversariante-item'
    );


    const hoverCard = document.getElementById(
        'aniversariante-hover-card'
    );


    if (!itens.length || !hoverCard) {
        return;
    }


    const nome = hoverCard.querySelector(
        '.aniversariante-hover-nome'
    );


    const dataLinha = hoverCard.querySelector(
        '.aniversariante-hover-data'
    );


    const cargoLinha = hoverCard.querySelector(
        '.aniversariante-hover-cargo'
    );


    const unidadeLinha = hoverCard.querySelector(
        '.aniversariante-hover-unidade'
    );


    let timeout;


    function posicionar(item) {

        const foto = item.querySelector(
            '.aniversariante-foto'
        );


        const rect =
            foto.getBoundingClientRect();


        hoverCard.style.visibility =
            'hidden';


        hoverCard.classList.add(
            'ativo'
        );


        const cardRect =
            hoverCard.getBoundingClientRect();


        const margem = 10;


        let left =

            rect.left +
            (rect.width / 2) -
            (cardRect.width / 2);


        let top =

            rect.bottom + 12;


        if (
            left + cardRect.width >
            window.innerWidth - margem
        ) {

            left =
                window.innerWidth -
                cardRect.width -
                margem;

        }


        if (left < margem) {

            left = margem;

        }


        if (
            top + cardRect.height >
            window.innerHeight - margem
        ) {

            top =
                rect.top -
                cardRect.height -
                12;

        }


        if (top < margem) {

            top = margem;

        }


        hoverCard.style.left =
            Math.round(left) + 'px';


        hoverCard.style.top =
            Math.round(top) + 'px';


        hoverCard.style.visibility =
            'visible';

    }


    function mostrar(item) {

        clearTimeout(timeout);


        nome.textContent =
            item.dataset.nome || '';


        const data =
            item.dataset.data || '';


        const cargo =
            item.dataset.cargo || '';


        const unidade =
            item.dataset.unidade || '';


        if (data) {

            dataLinha.style.display = 'flex';

            dataLinha.querySelector(
                '.aniversariante-hover-valor'
            ).textContent = data;

        } else {

            dataLinha.style.display = 'none';

        }


        if (cargo) {

            cargoLinha.style.display = 'flex';

            cargoLinha.querySelector(
                '.aniversariante-hover-valor'
            ).textContent = cargo;

        } else {

            cargoLinha.style.display = 'none';

        }


        if (unidade) {

            unidadeLinha.style.display = 'flex';

            unidadeLinha.querySelector(
                '.aniversariante-hover-valor'
            ).textContent = unidade;

        } else {

            unidadeLinha.style.display = 'none';

        }


        posicionar(item);

    }


    function esconder() {

        timeout = setTimeout(function () {

            hoverCard.classList.remove(
                'ativo'
            );

        }, 100);

    }


    itens.forEach(function (item) {

        item.addEventListener(
            'mouseenter',
            function () {
                mostrar(item);
            }
        );


        item.addEventListener(
            'mouseleave',
            function () {
                esconder();
            }
        );

    });


    window.addEventListener(
        'scroll',
        function () {

            hoverCard.classList.remove(
                'ativo'
            );

        },
        true
    );


    window.addEventListener(
        'resize',
        function () {

            hoverCard.classList.remove(
                'ativo'
            );

        }
    );

})();

</script>
<script>
(function () {

    const WIDGET_ID =
        'aniversariantes-consolidado-widget';

    const HOVER_CARD_ID =
        'aniversariante-hover-card';

    function inicializarHover() {

        const widget =
            document.getElementById(WIDGET_ID);

        const hoverCard =
            document.getElementById(HOVER_CARD_ID);

        if (!widget || !hoverCard) {
            return;
        }

        const itens =
            widget.querySelectorAll('.aniversariante-item');

        if (!itens.length) {
            hoverCard.classList.remove('ativo');
            return;
        }

        const nome =
            hoverCard.querySelector('.aniversariante-hover-nome');

        const dataLinha =
            hoverCard.querySelector('.aniversariante-hover-data');

        const cargoLinha =
            hoverCard.querySelector('.aniversariante-hover-cargo');

        const unidadeLinha =
            hoverCard.querySelector('.aniversariante-hover-unidade');

        if (
            !nome ||
            !dataLinha ||
            !cargoLinha ||
            !unidadeLinha
        ) {
            return;
        }

        let timeout;

        function posicionar(item) {

            const foto =
                item.querySelector('.aniversariante-foto');

            if (!foto) {
                return;
            }

            const rect =
                foto.getBoundingClientRect();

            hoverCard.style.visibility = 'hidden';
            hoverCard.classList.add('ativo');

            const cardRect =
                hoverCard.getBoundingClientRect();

            const margem = 10;

            let left =
                rect.left +
                (rect.width / 2) -
                (cardRect.width / 2);

            let top =
                rect.bottom + 12;

            if (
                left + cardRect.width >
                window.innerWidth - margem
            ) {
                left =
                    window.innerWidth -
                    cardRect.width -
                    margem;
            }

            if (left < margem) {
                left = margem;
            }

            if (
                top + cardRect.height >
                window.innerHeight - margem
            ) {
                top =
                    rect.top -
                    cardRect.height -
                    12;
            }

            if (top < margem) {
                top = margem;
            }

            hoverCard.style.left =
                Math.round(left) + 'px';

            hoverCard.style.top =
                Math.round(top) + 'px';

            hoverCard.style.visibility =
                'visible';
        }

        function mostrar(item) {

            clearTimeout(timeout);

            nome.textContent =
                item.dataset.nome || '';

            const data =
                item.dataset.data || '';

            const cargo =
                item.dataset.cargo || '';

            const unidade =
                item.dataset.unidade || '';

            dataLinha.style.display =
                data ? 'flex' : 'none';

            if (data) {
                dataLinha
                    .querySelector(
                        '.aniversariante-hover-valor'
                    )
                    .textContent = data;
            }

            cargoLinha.style.display =
                cargo ? 'flex' : 'none';

            if (cargo) {
                cargoLinha
                    .querySelector(
                        '.aniversariante-hover-valor'
                    )
                    .textContent = cargo;
            }

            unidadeLinha.style.display =
                unidade ? 'flex' : 'none';

            if (unidade) {
                unidadeLinha
                    .querySelector(
                        '.aniversariante-hover-valor'
                    )
                    .textContent = unidade;
            }

            posicionar(item);
        }

        function esconder() {

            timeout =
                setTimeout(
                    function () {
                        hoverCard.classList.remove(
                            'ativo'
                        );
                    },
                    100
                );
        }

        itens.forEach(function (item) {

            if (
                item.dataset.hoverInicializado === '1'
            ) {
                return;
            }

            item.dataset.hoverInicializado =
                '1';

            item.addEventListener(
                'mouseenter',
                function () {
                    mostrar(item);
                }
            );

            item.addEventListener(
                'mouseleave',
                function () {
                    esconder();
                }
            );
        });
    }

    inicializarHover();

    /*
    |--------------------------------------------------------------------------
    | Atualização em tempo real - Consolidado
    |--------------------------------------------------------------------------
    |
    | O Echo pode ser carregado depois desta View.
    | Por isso não fazemos return definitivo se ele ainda
    | não existir.
    |
    */

    function atualizarWidgetAniversariantes() {

        const widgetAtual =
            document.getElementById(WIDGET_ID);

        if (!widgetAtual) {
            console.warn(
                'Widget consolidado de aniversariantes não encontrado.'
            );
            return;
        }

        const url =
            new URL(window.location.href);

        url.searchParams.set(
            '_aniversariantes_consolidado',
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
                    ' ao atualizar aniversariantes consolidados.'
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
                    WIDGET_ID
                );

            const widgetAtualizado =
                document.getElementById(
                    WIDGET_ID
                );

            if (
                !novoWidget ||
                !widgetAtualizado
            ) {
                console.warn(
                    'Widget consolidado atualizado não encontrado no HTML recebido.'
                );
                return;
            }

            const hoverCard =
                document.getElementById(
                    HOVER_CARD_ID
                );

            if (hoverCard) {
                hoverCard.classList.remove(
                    'ativo'
                );

                hoverCard.style.visibility =
                    'hidden';
            }

            /*
             * Mantemos o elemento principal.
             * Somente o conteúdo interno é atualizado.
             */
            widgetAtualizado.innerHTML =
                novoWidget.innerHTML;

            inicializarHover();

            console.log(
                'ANIVERSARIANTES CONSOLIDADOS ATUALIZADOS.'
            );
        })
        .catch(function (error) {

            console.error(
                'Erro ao atualizar aniversariantes consolidados:',
                error
            );
        });
    }

    function iniciarCanalAniversariantes() {

        if (
            typeof window.Echo === 'undefined' ||
            !window.Echo
        ) {
            return false;
        }

        if (
            window.__aniversariantesConsolidadoCanal
        ) {
            return true;
        }

        window.Echo
            .private(
                'aniversariantes.consolidado'
            )
            .listen(
                '.aniversariantes.atualizados',
                function (event) {

                    console.log(
                        'EVENTO ANIVERSARIANTES CONSOLIDADO RECEBIDO:',
                        event
                    );

                    atualizarWidgetAniversariantes();
                }
            );

        window.__aniversariantesConsolidadoCanal =
            true;

        console.log(
            'CANAL ANIVERSARIANTES CONSOLIDADO ASSINADO.'
        );

        return true;
    }

    /*
    |--------------------------------------------------------------------------
    | Primeiro tenta imediatamente.
    |--------------------------------------------------------------------------
    */

    if (!iniciarCanalAniversariantes()) {

        const intervaloEcho =
            setInterval(
                function () {

                    if (
                        iniciarCanalAniversariantes()
                    ) {
                        clearInterval(
                            intervaloEcho
                        );
                    }

                },
                100
            );

        /*
        | Não deixa o intervalo rodando indefinidamente.
        */

        setTimeout(
            function () {
                clearInterval(
                    intervaloEcho
                );
            },
            30000
        );
    }

})();
</script>

<!-- /* ===== VISUAL MODERNO COMPACTO — OVERRIDE ===== */ -->

<style>
/* ==========================================================
   ANIVERSARIANTES — VISUAL MODERNO / COMPACTO
   Somente apresentação. Lógica, dados e JS existentes mantidos.
   ========================================================== */

.aniversariantes-card {
    margin-bottom: 16px !important;
    border: 1px solid #dfe5ec !important;
    border-top: 3px solid #007bff !important;
    border-radius: 6px !important;
    background: #fff !important;
    box-shadow: 0 2px 7px rgba(0, 0, 0, .07) !important;
    overflow: hidden;
}

/* Cabeçalho */
.aniversariantes-card > .card-header {
    min-height: 48px;
    padding: 8px 13px !important;
    background: #fff !important;
    border-bottom: 1px solid #e4e8ed !important;
}

.aniversariantes-card > .card-header > .d-flex {
    min-height: 30px;
}

.aniversariantes-card .card-title {
    display: flex;
    align-items: center;
    min-width: 0;
    color: #1f2937 !important;
    font-size: .86rem !important;
    font-weight: 600 !important;
    line-height: 1.2;
}

.aniversariantes-card .card-title > i {
    width: 27px;
    height: 27px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 27px;
    margin-right: 8px !important;
    border-radius: 6px;
    background: #e8f2ff;
    color: #007bff !important;
    font-size: .76rem;
}

.aniversariantes-card .card-title .text-muted {
    color: #a0a8b1 !important;
    margin-left: 7px !important;
    margin-right: 7px !important;
}

.aniversariantes-card .card-title .font-weight-normal {
    color: #334155 !important;
    font-weight: 500 !important;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
}

/* Controles do painel */
.aniversariantes-card .card-tools {
    gap: 2px;
}

.aniversariantes-card .card-tools .badge {
    min-width: 24px;
    height: 21px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    padding: 2px 7px !important;
    margin-right: 2px !important;
    border-radius: 4px;
    background: #007bff !important;
    color: #fff;
    font-size: .62rem;
    font-weight: 700;
}

.aniversariantes-card .card-tools .btn-tool {
    width: 25px;
    height: 25px;
    padding: 0 !important;
    color: #a4adb7 !important;
    border-radius: 4px;
}

.aniversariantes-card .card-tools .btn-tool:hover {
    background: #f1f5f9;
    color: #007bff !important;
}

/* Corpo compacto */
.aniversariantes-card > .card-body {
    padding: 12px 13px 10px !important;
    background: #fff !important;
}

/* Área horizontal */
.aniversariantes-card .aniversariantes-scroll {
    padding: 2px 1px 7px !important;
    overflow-x: auto;
    overflow-y: hidden;
    scrollbar-width: thin;
    scrollbar-color: #b9c2cc #f3f5f7;
}

.aniversariantes-card .aniversariantes-list {
    display: flex;
    align-items: flex-start;
    flex-wrap: nowrap;
    gap: 17px !important;
    width: max-content;
    min-width: 100%;
}

/* Pessoa */
.aniversariantes-card .aniversariante-item {
    position: relative;
    flex: 0 0 76px !important;
    width: 76px !important;
    padding: 3px 1px 5px;
    text-align: center;
    border-radius: 7px;
    cursor: pointer;
    transition: background .15s ease, transform .15s ease;
}

.aniversariantes-card .aniversariante-item:hover {
    background: #f5f9ff;
    transform: translateY(-2px);
}

/* Foto */
.aniversariantes-card .aniversariante-foto-wrapper {
    position: relative;
    width: 58px;
    height: 58px;
    margin: 0 auto;
}

.aniversariantes-card .aniversariante-foto {
    width: 58px !important;
    height: 58px !important;
    object-fit: cover;
    border: 2px solid #dfe5ec !important;
    border-radius: 50% !important;
    background: #f8fafc;
    transition: transform .15s ease, border-color .15s ease, box-shadow .15s ease;
}

.aniversariantes-card .aniversariante-item:hover .aniversariante-foto {
    transform: scale(1.05);
    border-color: #007bff !important;
    box-shadow: 0 4px 10px rgba(0, 123, 255, .18);
}

.aniversariantes-card .aniversariante-foto-hoje {
    border-color: #28a745 !important;
    box-shadow: 0 0 0 3px rgba(40, 167, 69, .10);
}

/* Aniversário hoje */
.aniversariantes-card .aniversariante-hoje {
    position: absolute;
    top: -6px;
    right: -6px;
    z-index: 4;
    width: 21px;
    height: 21px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid #fff;
    border-radius: 50%;
    background: #ffc107;
    font-size: 11px;
    line-height: 1;
    box-shadow: 0 2px 5px rgba(0,0,0,.12);
}

/* Nome */
.aniversariantes-card .aniversariante-nome {
    width: 100%;
    margin-top: 7px !important;
    color: #263238;
    font-size: .64rem !important;
    font-weight: 600 !important;
    line-height: 13px !important;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

/* Scrollbar */
.aniversariantes-card .aniversariantes-scroll::-webkit-scrollbar {
    height: 5px;
}

.aniversariantes-card .aniversariantes-scroll::-webkit-scrollbar-track {
    background: #f3f5f7;
    border-radius: 10px;
}

.aniversariantes-card .aniversariantes-scroll::-webkit-scrollbar-thumb {
    background: #b9c2cc;
    border-radius: 10px;
}

.aniversariantes-card .aniversariantes-scroll::-webkit-scrollbar-thumb:hover {
    background: #8f9aa6;
}

/* Estado vazio */
.aniversariantes-card .text-center.text-muted {
    padding: 18px 10px !important;
    color: #7b8794 !important;
}

.aniversariantes-card .text-center.text-muted i {
    color: #007bff;
    font-size: 1.25rem !important;
}

/* Hover card */
.aniversariante-hover-card {
    width: 270px !important;
    border: 1px solid rgba(255,255,255,.15);
    border-radius: 8px !important;
    box-shadow: 0 10px 28px rgba(15,23,42,.25) !important;
}

.aniversariante-hover-header {
    padding: 10px 12px !important;
    background: #007bff !important;
}

.aniversariante-hover-icon {
    width: 31px !important;
    height: 31px !important;
    flex-basis: 31px !important;
}

.aniversariante-hover-nome {
    font-size: 13px !important;
}

.aniversariante-hover-body {
    padding: 8px 12px 10px !important;
}

.aniversariante-hover-linha {
    padding: 4px 0 !important;
    font-size: 11px !important;
}

/* Responsivo */
@media (max-width: 576px) {
    .aniversariantes-card {
        margin-bottom: 11px !important;
    }

    .aniversariantes-card > .card-header {
        padding: 7px 9px !important;
    }

    .aniversariantes-card .card-title {
        font-size: .77rem !important;
    }

    .aniversariantes-card .card-title > i {
        width: 25px;
        height: 25px;
        flex-basis: 25px;
    }

    .aniversariantes-card .aniversariantes-list {
        gap: 14px !important;
    }

    .aniversariantes-card .aniversariante-item {
        flex-basis: 68px !important;
        width: 68px !important;
    }

    .aniversariantes-card .aniversariante-foto-wrapper,
    .aniversariantes-card .aniversariante-foto {
        width: 52px !important;
        height: 52px !important;
    }

    .aniversariantes-card .aniversariante-nome {
        font-size: .60rem !important;
    }
}
</style>



<!-- VISUAL MODERNO — PAINEL CONSOLIDADO -->
<style>
/* ==========================================================
   CONSOLIDADO — visual inspirado na referência aprovada
   Somente apresentação + filtros locais. Estrutura/JS original preservados.
   ========================================================== */

#aniversariantes-consolidado-widget {
    margin: 0 0 18px !important;
    padding: 0 !important;
}

#aniversariantes-consolidado-widget .aniversariantes-card {
    border: 1px solid #dbe7f5 !important;
    border-top: 0 !important;
    border-radius: 16px !important;
    overflow: hidden !important;
    background: #fff !important;
    box-shadow: 0 7px 24px rgba(20, 78, 130, .10) !important;
}

#aniversariantes-consolidado-widget .aniversariantes-card > .card-header {
    min-height: 102px !important;
    padding: 16px 18px !important;
    color: #fff !important;
    border: 0 !important;
    background: linear-gradient(110deg, #087df0 0%, #1769d8 52%, #286bdc 100%) !important;
}

#aniversariantes-consolidado-widget .aniversariantes-card > .card-header > .d-flex {
    min-height: 68px !important;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-title {
    gap: 13px;
    min-width: 0;
    color: #fff !important;
    font-size: 1rem !important;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-icon {
    width: 62px;
    height: 62px;
    flex: 0 0 62px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 15px;
    background: linear-gradient(145deg, #22b7ff, #0782ee);
    box-shadow: inset 0 0 0 1px rgba(255,255,255,.18), 0 7px 18px rgba(0,0,0,.12);
    font-size: 1.8rem;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-title-text {
    display: flex;
    flex-direction: column;
    min-width: 0;
    gap: 2px;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-main-title {
    font-size: 1.38rem;
    line-height: 1.15;
    font-weight: 800;
    letter-spacing: -.02em;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-subtitle {
    font-size: .88rem;
    font-weight: 600;
    opacity: .95;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-date {
    font-size: .76rem;
    font-weight: 500;
    opacity: .92;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-date i {
    margin-right: 5px;
}

#aniversariantes-consolidado-widget .card-tools {
    gap: 5px !important;
}

#aniversariantes-consolidado-widget .card-tools .badge {
    min-width: 76px;
    height: 58px;
    margin: 0 4px 0 0 !important;
    padding: 5px 12px !important;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px !important;
    background: rgba(255,255,255,.88) !important;
    color: #124d9c !important;
    font-size: 1.25rem !important;
    box-shadow: 0 5px 16px rgba(0,0,0,.08);
}

#aniversariantes-consolidado-widget .card-tools .btn-tool {
    width: 42px;
    height: 42px;
    color: #fff !important;
    border-radius: 10px !important;
    background: rgba(255,255,255,.13) !important;
}

#aniversariantes-consolidado-widget .card-tools .btn-tool:hover {
    background: rgba(255,255,255,.25) !important;
}

#aniversariantes-consolidado-widget .aniversariantes-card > .card-body {
    padding: 0 !important;
    background: #f8fbff !important;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-toolbar {
    min-height: 65px;
    padding: 10px 18px;
    display: flex;
    align-items: center;
    gap: 12px;
    border-bottom: 1px solid #e4edf7;
    background: linear-gradient(#f7fbff, #eef6ff);
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-search {
    position: relative;
    width: 310px;
    flex: 0 0 310px;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-search > i {
    position: absolute;
    left: 14px;
    top: 50%;
    transform: translateY(-50%);
    color: #8da3bd;
    z-index: 2;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-search input {
    height: 40px;
    padding: 0 14px 0 38px;
    border: 1px solid #d9e5f3;
    border-radius: 12px;
    box-shadow: 0 2px 8px rgba(30,90,150,.05);
    font-size: .86rem;
}

#aniversariantes-consolidado-widget .aniversariantes-consolidado-filtros {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    flex: 1;
}

#aniversariantes-consolidado-widget .aniversariantes-filtro {
    border: 1px solid #dbe7f5;
    background: #fff;
    color: #23436b;
    border-radius: 999px;
    padding: 8px 12px;
    font-size: .76rem;
    font-weight: 700;
    white-space: nowrap;
    box-shadow: 0 2px 7px rgba(20,78,130,.06);
    transition: all .15s ease;
}

#aniversariantes-consolidado-widget .aniversariantes-filtro span {
    display: inline-flex;
    min-width: 20px;
    height: 20px;
    align-items: center;
    justify-content: center;
    margin-left: 4px;
    padding: 0 5px;
    border-radius: 999px;
    background: #147df5;
    color: #fff;
    font-size: .66rem;
}

#aniversariantes-consolidado-widget .aniversariantes-filtro:hover,
#aniversariantes-consolidado-widget .aniversariantes-filtro.ativo {
    border-color: #0b84f3;
    background: #0b84f3;
    color: #fff;
    box-shadow: 0 5px 12px rgba(11,132,243,.20);
}

#aniversariantes-consolidado-widget .aniversariantes-filtro.ativo span {
    background: rgba(255,255,255,.85);
    color: #0877df;
}

#aniversariantes-consolidado-widget .aniversariantes-filtro[data-filtro="hoje"] span {
    background: #22c55e;
}

#aniversariantes-consolidado-widget .aniversariantes-filtro[data-filtro="semana"] span {
    background: #f7b500;
}

#aniversariantes-consolidado-widget .aniversariantes-ver-todos {
    border: 0;
    background: transparent;
    color: #0876df;
    font-weight: 800;
    font-size: .78rem;
    white-space: nowrap;
    padding: 7px 2px;
}

#aniversariantes-consolidado-widget .aniversariantes-ver-todos:hover {
    text-decoration: underline;
}

#aniversariantes-consolidado-widget .aniversariantes-scroll {
    padding: 9px 18px 13px !important;
    background: #f8fbff !important;
    scrollbar-color: #b8cde5 #e9f2fc;
}

#aniversariantes-consolidado-widget .aniversariantes-list {
    gap: 11px !important;
    min-width: 100%;
}

#aniversariantes-consolidado-widget .aniversariante-item {
    flex: 0 0 142px !important;
    width: 142px !important;
    min-height: 148px;
    padding: 10px 9px 8px !important;
    border: 1px solid #d9e6f5;
    border-radius: 12px;
    background: rgba(255,255,255,.96);
    box-shadow: 0 3px 10px rgba(22,75,120,.07);
    text-align: left !important;
    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;
}

#aniversariantes-consolidado-widget .aniversariante-item:hover {
    transform: translateY(-3px) !important;
    border-color: #73b6ff;
    box-shadow: 0 8px 18px rgba(15,104,205,.16);
    background: #fff !important;
}

#aniversariantes-consolidado-widget .aniversariante-foto-wrapper {
    width: 62px !important;
    height: 62px !important;
    margin: 0 auto 7px !important;
}

#aniversariantes-consolidado-widget .aniversariante-foto {
    width: 62px !important;
    height: 62px !important;
    border: 2px solid #d8e6f4 !important;
}

#aniversariantes-consolidado-widget .aniversariante-nome {
    margin: 0 !important;
    padding: 0 2px;
    color: #103c73 !important;
    font-size: .75rem !important;
    font-weight: 800 !important;
    line-height: 16px !important;
    text-align: left !important;
}

#aniversariantes-consolidado-widget .aniversariante-data-visivel {
    margin-top: 5px;
    color: #55718f;
    font-size: .67rem;
    font-weight: 700;
    text-align: left;
}

#aniversariantes-consolidado-widget .aniversariante-data-visivel i {
    margin-right: 3px;
    color: #0b84f3;
}

#aniversariantes-consolidado-widget .aniversariante-hoje {
    top: -5px;
    right: -5px;
    width: 23px;
    height: 23px;
    background: #22c55e;
}

#aniversariantes-consolidado-widget .aniversariante-foto-hoje {
    border-color: #22c55e !important;
    box-shadow: 0 0 0 3px rgba(34,197,94,.12) !important;
}

#aniversariantes-consolidado-widget .aniversariantes-scroll::-webkit-scrollbar {
    height: 7px;
}

#aniversariantes-consolidado-widget .aniversariantes-scroll::-webkit-scrollbar-track {
    background: #dfeaf6;
}

#aniversariantes-consolidado-widget .aniversariantes-scroll::-webkit-scrollbar-thumb {
    background: #9fb9d4;
}

@media (max-width: 1000px) {
    #aniversariantes-consolidado-widget .aniversariantes-consolidado-toolbar {
        flex-wrap: wrap;
        padding: 10px 13px;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-search {
        width: 100%;
        flex-basis: 100%;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-filtros {
        justify-content: flex-start;
        overflow-x: auto;
        width: 100%;
        flex: 1 1 100%;
    }

    #aniversariantes-consolidado-widget .aniversariantes-ver-todos {
        display: none;
    }
}

@media (max-width: 650px) {
    #aniversariantes-consolidado-widget .aniversariantes-card > .card-header {
        min-height: 82px !important;
        padding: 11px 12px !important;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-icon {
        width: 48px;
        height: 48px;
        flex-basis: 48px;
        font-size: 1.3rem;
        border-radius: 12px;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-main-title {
        font-size: 1rem;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-subtitle {
        font-size: .72rem;
    }

    #aniversariantes-consolidado-widget .aniversariantes-consolidado-date {
        display: none;
    }

    #aniversariantes-consolidado-widget .card-tools .badge {
        min-width: 45px;
        height: 40px;
        font-size: .9rem !important;
    }

    #aniversariantes-consolidado-widget .card-tools .btn-tool {
        width: 32px;
        height: 32px;
    }

    #aniversariantes-consolidado-widget .aniversariante-item {
        flex-basis: 132px !important;
        width: 132px !important;
    }
}
</style>

<script>
(function () {
    const widget = document.getElementById('aniversariantes-consolidado-widget');
    if (!widget) return;

    function inicializarFiltros() {
        const busca = widget.querySelector('#aniversariantes-consolidado-busca');
        if (!busca || busca.dataset.filtrosEventos === '1') return;
        busca.dataset.filtrosEventos = '1';
    const botoes = widget.querySelectorAll('.aniversariantes-filtro');
    const limpar = widget.querySelector('#aniversariantes-consolidado-limpar');

    function parseData(valor) {
        if (!valor || !/^\d{2}\/\d{2}$/.test(valor)) return null;
        const [dia, mes] = valor.split('/').map(Number);
        const ano = new Date().getFullYear();
        return new Date(ano, mes - 1, dia);
    }

    function inicioSemana(data) {
        const d = new Date(data);
        const dia = d.getDay();
        const diff = dia === 0 ? -6 : 1 - dia;
        d.setDate(d.getDate() + diff);
        d.setHours(0,0,0,0);
        return d;
    }

    function fimSemana(data) {
        const d = inicioSemana(data);
        d.setDate(d.getDate() + 6);
        d.setHours(23,59,59,999);
        return d;
    }

    function atualizarContadores() {
        const itens = widget.querySelectorAll('.aniversariante-item');
        const agora = new Date();
        const hoje = agora.getDate() + '/' + String(agora.getMonth() + 1).padStart(2,'0');
        let qtdHoje = 0;
        let qtdSemana = 0;

        itens.forEach(function (item) {
            const data = item.dataset.data || '';
            const d = parseData(data);
            if (!d) return;

            if (data === hoje) qtdHoje++;

            if (d >= inicioSemana(agora) && d <= fimSemana(agora)) {
                qtdSemana++;
            }
        });

        const hojeEl = widget.querySelector('.filtro-hoje');
        const semanaEl = widget.querySelector('.filtro-semana');
        if (hojeEl) hojeEl.textContent = qtdHoje;
        if (semanaEl) semanaEl.textContent = qtdSemana;
    }

    function aplicar() {
        const termo = (busca ? busca.value : '').trim().toLowerCase();
        const ativo = widget.querySelector('.aniversariantes-filtro.ativo');
        const filtro = ativo ? ativo.dataset.filtro : 'todos';
        const agora = new Date();

        widget.querySelectorAll('.aniversariante-item').forEach(function (item) {
            const nome = (item.dataset.nome || '').toLowerCase();
            const data = item.dataset.data || '';
            const d = parseData(data);

            let passaFiltro = true;

            if (filtro === 'hoje') {
                passaFiltro = !!d &&
                    d.getDate() === agora.getDate() &&
                    d.getMonth() === agora.getMonth();
            } else if (filtro === 'semana') {
                passaFiltro = !!d && d >= inicioSemana(agora) && d <= fimSemana(agora);
            } else if (filtro === 'mes') {
                passaFiltro = !!d && d.getMonth() === agora.getMonth();
            }

            const passaBusca = !termo || nome.includes(termo);
            item.style.display = (passaFiltro && passaBusca) ? '' : 'none';
        });
    }

    botoes.forEach(function (botao) {
        botao.addEventListener('click', function () {
            botoes.forEach(function (b) { b.classList.remove('ativo'); });
            botao.classList.add('ativo');
            aplicar();
        });
    });

    if (busca) busca.addEventListener('input', aplicar);

    if (limpar) {
        limpar.addEventListener('click', function () {
            if (busca) busca.value = '';
            botoes.forEach(function (b) { b.classList.remove('ativo'); });
            const todos = widget.querySelector('[data-filtro="todos"]');
            if (todos) todos.classList.add('ativo');
            aplicar();
        });
    }

        atualizarContadores();
        aplicar();
    }

    inicializarFiltros();

    /*
     * A View original atualiza o conteúdo interno do widget via AJAX.
     * Quando isso acontecer, os elementos de filtro são recriados.
     * O observer apenas libera a inicialização novamente; não altera
     * a lógica original de atualização do widget.
     */
    const observer = new MutationObserver(function () {
        inicializarFiltros();
    });

    observer.observe(widget, {
        childList: true,
        subtree: true
    });
})();
</script>
