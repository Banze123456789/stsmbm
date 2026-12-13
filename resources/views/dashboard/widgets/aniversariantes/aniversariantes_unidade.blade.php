<div id="aniversariantes-unidade-widget">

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

        $nomeUnidade = Auth::user()->unidade->unidade

            ?? 'Unidade não definida';

        $aniversariantesHoje = $dados->filter(function ($item) {
            if (empty($item->datanasc)) {
                return false;
            }

            return \Carbon\Carbon::parse($item->datanasc)->format('m-d') === now()->format('m-d');
        })->count();

        $inicioSemana = now()->copy()->startOfWeek();
        $fimSemana = now()->copy()->endOfWeek();

        $aniversariantesSemana = $dados->filter(function ($item) use ($inicioSemana, $fimSemana) {
            if (empty($item->datanasc)) {
                return false;
            }

            $data = \Carbon\Carbon::parse($item->datanasc)
                ->setYear(now()->year);

            return $data->betweenIncluded($inicioSemana, $fimSemana);
        })->count();

    @endphp





    <div class="card-header">

        <div class="d-flex justify-content-between align-items-center">

            <h3 class="card-title mb-0 aniversariantes-unidade-title">

                <span class="aniversariantes-unidade-icon">

                    <i class="fas fa-birthday-cake"></i>

                </span>

                <span class="aniversariantes-unidade-title-text">

                    <span class="aniversariantes-unidade-label">Aniversariantes de {{ $mesAtual }}</span>

                    <span class="aniversariantes-unidade-name">{{ $nomeUnidade }}</span>

                    <span class="aniversariantes-unidade-date">

                        <i class="far fa-calendar-alt"></i>

                        Hoje é {{ now()->format('d') }} de {{ $mesAtual }} de {{ now()->format('Y') }}

                    </span>

                </span>

            </h3>





            <div class="unidade-painel-celebracao" aria-hidden="true">

                <div class="unidade-painel-bolo">

                    <i class="fas fa-birthday-cake"></i>

                </div>

                <div class="unidade-painel-parabens">

                    <strong>Parabéns</strong>

                    <span>a todos!</span>

                </div>

            </div>

            <div class="card-tools d-flex align-items-center unidade-painel-tools">

                <div class="unidade-painel-contador">

                    <i class="fas fa-users"></i>

                    <strong>{{ $dados->count() }}</strong>

                    <span>aniversariantes</span>

                </div>

                <div class="unidade-painel-mes">

                    <i class="far fa-calendar-alt"></i>

                    <div>

                        <strong>{{ $mesAtual }}</strong>

                        <span>Mês atual</span>

                    </div>

                </div>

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

        <div class="aniversariantes-pesquisa">

            <div class="aniversariantes-pesquisa-box">

                <i class="fas fa-search"></i>

                <input

                    type="search"

                    id="aniversariantesBuscaNome"

                    class="form-control"

                    placeholder="Buscar por nome..."

                    autocomplete="off"

                >

            </div>

        </div>

        <div class="aniversariantes-filtros" role="group" aria-label="Filtrar aniversariantes">

            <button type="button" class="aniversariante-filtro ativo" data-filtro="todos">

                Todos <span>{{ $dados->count() }}</span>

            </button>

            <button type="button" class="aniversariante-filtro" data-filtro="hoje">

                Hoje <span>{{ $aniversariantesHoje }}</span>

            </button>

            <button type="button" class="aniversariante-filtro" data-filtro="semana">

                Esta semana <span>{{ $aniversariantesSemana }}</span>

            </button>

        </div>

        @if($dados->isEmpty())

            <div class="text-center text-muted py-3">

                <i class="fas fa-birthday-cake fa-2x mb-2"></i>

                <p class="mb-0">

                    Nenhum aniversariante neste mês.

                </p>

            </div>

        @else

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

                            $ehEstaSemana = false;

                            if ($dataNascimento) {

                                $dataAniversarioAno = $dataNascimento->copy()->setYear(now()->year);

                                $ehEstaSemana = $dataAniversarioAno->betweenIncluded(

                                    now()->copy()->startOfWeek(),

                                    now()->copy()->endOfWeek()

                                );

                            }

@endphp





                        <div

                            class="aniversariante-item"

                            data-nome="{{ $aniversariante->nome }}"

                            data-data="{{ $dataNascimento ? $dataNascimento->format('d/m') : '' }}"

                            data-cargo="{{ $aniversariante->cargo ?? '' }}"

                            data-unidade="{{ $aniversariante->unidade ?? '' }}"

                            data-hoje="{{ $ehHoje ? '1' : '0' }}"

                            data-semana="{{ $ehEstaSemana ? '1' : '0' }}"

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





                            <div class="aniversariante-info">

                                <div class="aniversariante-nome">

                                    {{ $aniversariante->nome }}

                                </div>

                                <div class="aniversariante-data-visivel">

                                    <i class="far fa-calendar-alt"></i>

                                    {{ $dataNascimento ? $dataNascimento->format('d/m') : '--/--' }}

                                </div>

                            </div>

                            <div class="aniversariante-hover-detalhes">

                                @if(!empty($aniversariante->cargo))

                                    <div>

                                        <i class="fas fa-briefcase"></i>

                                        <span>{{ $aniversariante->cargo }}</span>

                                    </div>

                                @endif

                                @if(!empty($aniversariante->unidade))

                                    <div>

                                        <i class="fas fa-building"></i>

                                        <span>{{ $aniversariante->unidade }}</span>

                                    </div>

                                @endif

                            </div>

                            <div class="aniversariante-card-icon">

                                <i class="fas fa-birthday-cake"></i>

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

    const WIDGET_ID = 'aniversariantes-unidade-widget';

    const HOVER_CARD_ID = 'aniversariante-hover-card';

    function inicializarBusca() {

        const widget = document.getElementById(WIDGET_ID);

        const input = document.getElementById('aniversariantesBuscaNome');

        if (!widget || !input || input.dataset.inicializado === '1') {

            return;

        }

        input.dataset.inicializado = '1';

        let filtroAtual = 'todos';

        const botoesFiltro = widget.querySelectorAll('.aniversariante-filtro');

        function aplicarFiltro(inputAtual) {

            const termo = inputAtual.value.trim().toLocaleLowerCase('pt-BR');

            const itens = widget.querySelectorAll('.aniversariante-item');

            itens.forEach(function (item) {

                const nome = (item.dataset.nome || '').trim().toLocaleLowerCase('pt-BR');

                const correspondeNome = !termo || nome.includes(termo);

                let correspondePeriodo = true;

                if (filtroAtual === 'hoje') {

                    correspondePeriodo = item.dataset.hoje === '1';

                } else if (filtroAtual === 'semana') {

                    correspondePeriodo = item.dataset.semana === '1';

                }

                item.classList.toggle(

                    'aniversariante-oculto',

                    !(correspondeNome && correspondePeriodo)

                );

            });

        }

        input.addEventListener('input', function () {

            aplicarFiltro(this);

        });

        botoesFiltro.forEach(function (botao) {

            botao.addEventListener('click', function () {

                filtroAtual = this.dataset.filtro || 'todos';

                botoesFiltro.forEach(function (item) {

                    item.classList.toggle('ativo', item === botao);

                });

                aplicarFiltro(input);

            });

        });

        aplicarFiltro(input);

        widget.__aniversariantesAplicarFiltro = aplicarFiltro;

    }

    function inicializarHover() {

        inicializarBusca();

        const widget = document.getElementById(WIDGET_ID);

        const hoverCard = document.getElementById(HOVER_CARD_ID);

        if (!widget || !hoverCard) {

            return;

        }

        const itens = widget.querySelectorAll('.aniversariante-item');

        if (!itens.length) {

            hoverCard.classList.remove('ativo');

            return;

        }

        const nome = hoverCard.querySelector('.aniversariante-hover-nome');

        const dataLinha = hoverCard.querySelector('.aniversariante-hover-data');

        const cargoLinha = hoverCard.querySelector('.aniversariante-hover-cargo');

        const unidadeLinha = hoverCard.querySelector('.aniversariante-hover-unidade');

        if (!nome || !dataLinha || !cargoLinha || !unidadeLinha) {

            return;

        }

        let timeout;

        function posicionar(item) {

            const foto = item.querySelector('.aniversariante-foto');

            if (!foto) return;

            const rect = foto.getBoundingClientRect();

            hoverCard.style.visibility = 'hidden';

            hoverCard.classList.add('ativo');

            const cardRect = hoverCard.getBoundingClientRect();

            const margem = 10;

            let left = rect.left + (rect.width / 2) - (cardRect.width / 2);

            let top = rect.bottom + 12;

            if (left + cardRect.width > window.innerWidth - margem) {

                left = window.innerWidth - cardRect.width - margem;

            }

            if (left < margem) left = margem;

            if (top + cardRect.height > window.innerHeight - margem) {

                top = rect.top - cardRect.height - 12;

            }

            if (top < margem) top = margem;

            hoverCard.style.left = Math.round(left) + 'px';

            hoverCard.style.top = Math.round(top) + 'px';

            hoverCard.style.visibility = 'visible';

        }

        function mostrar(item) {

            clearTimeout(timeout);

            nome.textContent = item.dataset.nome || '';

            const data = item.dataset.data || '';

            const cargo = item.dataset.cargo || '';

            const unidade = item.dataset.unidade || '';

            dataLinha.style.display = data ? 'flex' : 'none';

            if (data) dataLinha.querySelector('.aniversariante-hover-valor').textContent = data;

            cargoLinha.style.display = cargo ? 'flex' : 'none';

            if (cargo) cargoLinha.querySelector('.aniversariante-hover-valor').textContent = cargo;

            unidadeLinha.style.display = unidade ? 'flex' : 'none';

            if (unidade) unidadeLinha.querySelector('.aniversariante-hover-valor').textContent = unidade;

            posicionar(item);

        }

        function esconder() {

            timeout = setTimeout(function () {

                hoverCard.classList.remove('ativo');

            }, 100);

        }

        itens.forEach(function (item) {

            if (item.dataset.hoverInicializado === '1') return;

            item.dataset.hoverInicializado = '1';

            item.addEventListener('mouseenter', function () { mostrar(item); });

            item.addEventListener('mouseleave', esconder);

        });

    }

    inicializarHover();

    const idUnidade = @json(Auth::user()->idunidade ?? null);

    if (!idUnidade) {

        console.warn(

            'Unidade do usuário não definida para o widget de Aniversariantes.'

        );

        return;

    }

    /*

    |--------------------------------------------------------------------------

    | Echo pode ser carregado depois desta View.

    |--------------------------------------------------------------------------

    |

    | A View do Dashboard é processada antes do bundle JS em alguns cenários.

    | Portanto, não podemos encerrar o script simplesmente porque

    | window.Echo ainda não existe.

    |

    | Aguardamos o Echo ficar disponível e então fazemos a assinatura.

    |

    */

    function iniciarCanalAniversariantes() {

        if (

            typeof window.Echo === 'undefined' ||

            !window.Echo

        ) {

            return false;

        }

        if (

            window.__aniversariantesUnidadeCanal ===

            'aniversariantes.unidade.' + idUnidade

        ) {

            return true;

        }

        const canalFinal =

            'aniversariantes.unidade.' + idUnidade;

        window.Echo

            .private(canalFinal)

            .listen(

                '.aniversariantes.atualizados',

                function (event) {

                    console.log(

                        'EVENTO ANIVERSARIANTES RECEBIDO:',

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

                    atualizarWidgetAniversariantes();

                }

            );

        window.__aniversariantesUnidadeCanal =

            canalFinal;

        console.log(

            'CANAL ANIVERSARIANTES ASSINADO:',

            canalFinal

        );

        return true;

    }

    function atualizarWidgetAniversariantes() {

        const widgetAtual =

            document.getElementById(WIDGET_ID);

        if (!widgetAtual) {

            console.warn(

                'Widget de aniversariantes não encontrado.'

            );

            return;

        }

        const url =

            new URL(window.location.href);

        url.searchParams.set(

            '_aniversariantes',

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

                    ' ao atualizar aniversariantes.'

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

                    'Widget atualizado não encontrado no HTML recebido.'

                );

                return;

            }

            const buscaAtual =

                widgetAtualizado.querySelector(

                    '#aniversariantesBuscaNome'

                );

            const termoBusca =

                buscaAtual ? buscaAtual.value : '';

            const filtroAtual =

                widgetAtualizado.querySelector(

                    '.aniversariante-filtro.ativo'

                );

            const filtroSelecionado =

                filtroAtual ? filtroAtual.dataset.filtro : 'todos';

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

             * Mantém o elemento principal do widget.

             * Assim o Dashboard continua com o mesmo

             * elemento e apenas o conteúdo é atualizado.

             */

            widgetAtualizado.innerHTML =

                novoWidget.innerHTML;

            const novaBusca =

                widgetAtualizado.querySelector(

                    '#aniversariantesBuscaNome'

                );

            if (novaBusca) {

                novaBusca.value = termoBusca;

            }

            inicializarHover();

            const novoFiltro =

                widgetAtualizado.querySelector(

                    '.aniversariante-filtro[data-filtro="' + filtroSelecionado + '"]'

                );

            if (novoFiltro) {

                novoFiltro.click();

            } else if (novaBusca && widgetAtualizado.__aniversariantesAplicarFiltro) {

                widgetAtualizado.__aniversariantesAplicarFiltro(novaBusca);

            }

            console.log(

                'ANIVERSARIANTES ATUALIZADOS:',

                idUnidade

            );

        })

        .catch(function (error) {

            console.error(

                'Erro ao atualizar aniversariantes:',

                error

            );

        });

    }

    /*

    |--------------------------------------------------------------------------

    | Tenta assinar imediatamente.

    |--------------------------------------------------------------------------

    */

    if (!iniciarCanalAniversariantes()) {

        /*

        | Echo ainda não carregou.

        | Tenta novamente até o bundle estar disponível.

        */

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

        | Segurança: não deixa o intervalo

        | permanecer indefinidamente.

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









<!-- VISUAL MODERNO — PAINEL DA UNIDADE -->

<style>

/* ==========================================================

   UNIDADE — visual inspirado no primeiro painel da referência

   Somente apresentação. Lógica/atualização original preservadas.

   ========================================================== */

#aniversariantes-unidade-widget {

    margin: 0 0 18px !important;

    padding: 0 !important;

}

#aniversariantes-unidade-widget .aniversariantes-card {

    border: 1px solid #dce9f5 !important;

    border-top: 3px solid #18a6c7 !important;

    border-radius: 16px !important;

    overflow: hidden !important;

    background: linear-gradient(135deg, #eef9ff 0%, #fff 50%, #f7fbff 100%) !important;

    box-shadow: 0 7px 24px rgba(20, 78, 130, .09) !important;

}

#aniversariantes-unidade-widget .aniversariantes-card > .card-header {

    min-height: 106px !important;

    padding: 14px 18px !important;

    background: transparent !important;

    border-bottom: 1px solid #e0edf7 !important;

}

#aniversariantes-unidade-widget .aniversariantes-card > .card-header > .d-flex {

    min-height: 74px !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-title {

    gap: 14px;

    min-width: 0;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-icon {

    width: 64px;

    height: 64px;

    flex: 0 0 64px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 16px;

    color: #fff;

    background: linear-gradient(145deg, #25b9d8, #159bc1);

    box-shadow: 0 8px 18px rgba(17,157,194,.20);

    font-size: 1.75rem;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-title-text {

    display: flex;

    flex-direction: column;

    gap: 2px;

    min-width: 0;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-label {

    color: #153b70;

    font-size: 1.38rem;

    line-height: 1.15;

    font-weight: 800;

    letter-spacing: -.02em;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-name {

    color: #5878a1;

    font-size: .90rem;

    font-weight: 700;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-date {

    color: #6784a4;

    font-size: .76rem;

    font-weight: 600;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-date i {

    color: #087ef0;

    margin-right: 4px;

}

#aniversariantes-unidade-widget .card-tools {

    gap: 5px !important;

}

#aniversariantes-unidade-widget .card-tools .badge {

    min-width: 92px;

    height: 60px;

    margin: 0 6px 0 0 !important;

    padding: 5px 13px !important;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    border-radius: 13px !important;

    background: #e8f2ff !important;

    color: #1b57a2 !important;

    font-size: 1.2rem !important;

    box-shadow: inset 0 0 0 1px #d7e8fb;

}

#aniversariantes-unidade-widget .card-tools .btn-tool {

    width: 40px;

    height: 40px;

    color: #8aa0b7 !important;

    border-radius: 10px !important;

    background: rgba(255,255,255,.60) !important;

}

#aniversariantes-unidade-widget .card-tools .btn-tool:hover {

    color: #087ef0 !important;

    background: #fff !important;

}

#aniversariantes-unidade-widget .aniversariantes-card > .card-body {

    padding: 15px 18px 17px !important;

    background: transparent !important;

}

#aniversariantes-unidade-widget .aniversariantes-scroll {

    padding: 0 2px 6px !important;

    overflow-x: auto;

}

#aniversariantes-unidade-widget .aniversariantes-list {

    gap: 12px !important;

    min-width: 100%;

}

#aniversariantes-unidade-widget .aniversariante-item {

    flex: 1 1 0 !important;

    width: auto !important;

    min-width: 250px;

    max-width: 390px;

    min-height: 106px;

    padding: 14px 15px !important;

    display: flex;

    align-items: center;

    gap: 14px;

    text-align: left !important;

    border: 1px solid #bfe0f4;

    border-left: 4px solid #16a9d0;

    border-radius: 13px;

    background: rgba(255,255,255,.86);

    box-shadow: 0 4px 12px rgba(25,90,135,.07);

    transition: transform .15s ease, box-shadow .15s ease, border-color .15s ease;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 2) {

    border-left-color: #7c4dff;

    border-color: #d9cffb;

    background: linear-gradient(110deg, #fff, #fbf8ff);

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 3) {

    border-left-color: #19b65c;

    border-color: #c5efd6;

    background: linear-gradient(110deg, #fff, #f7fff9);

}

#aniversariantes-unidade-widget .aniversariante-item:hover {

    transform: translateY(-2px) !important;

    box-shadow: 0 8px 18px rgba(25,90,135,.13);

}

#aniversariantes-unidade-widget .aniversariante-foto-wrapper {

    width: 76px !important;

    height: 76px !important;

    flex: 0 0 76px;

    margin: 0 !important;

}

#aniversariantes-unidade-widget .aniversariante-foto {

    width: 76px !important;

    height: 76px !important;

    border: 3px solid #d9e8f4 !important;

    box-shadow: 0 3px 9px rgba(15,65,105,.10);

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 2) .aniversariante-foto {

    border-color: #ddd3fa !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 3) .aniversariante-foto {

    border-color: #c8ecd6 !important;

}

#aniversariantes-unidade-widget .aniversariante-nome {

    margin: 0 !important;

    color: #103c73 !important;

    font-size: .96rem !important;

    font-weight: 800 !important;

    line-height: 18px !important;

    text-align: left !important;

}

#aniversariantes-unidade-widget .aniversariante-data-visivel {

    margin-top: 7px;

    color: #5b7592;

    font-size: .78rem;

    font-weight: 700;

    text-align: left;

}

#aniversariantes-unidade-widget .aniversariante-data-visivel i {

    color: #0b84f3;

    margin-right: 4px;

}

#aniversariantes-unidade-widget .aniversariante-hoje {

    top: -4px;

    right: -4px;

    width: 24px;

    height: 24px;

    display: flex;

    align-items: center;

    justify-content: center;

    border: 2px solid #fff;

    border-radius: 50%;

    background: #22c55e;

    font-size: 11px;

}

#aniversariantes-unidade-widget .aniversariante-foto-hoje {

    border-color: #22c55e !important;

    box-shadow: 0 0 0 4px rgba(34,197,94,.12) !important;

}

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar {

    height: 6px;

}

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar-track {

    background: #e6f1fa;

    border-radius: 10px;

}

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar-thumb {

    background: #a9c6dd;

    border-radius: 10px;

}

@media (max-width: 900px) {

    #aniversariantes-unidade-widget .aniversariantes-unidade-label {

        font-size: 1.1rem;

    }

    #aniversariantes-unidade-widget .aniversariante-item {

        min-width: 270px;

        flex-basis: 270px !important;

    }

}

@media (max-width: 650px) {

    #aniversariantes-unidade-widget .aniversariantes-card > .card-header {

        min-height: 82px !important;

        padding: 10px 12px !important;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-icon {

        width: 48px;

        height: 48px;

        flex-basis: 48px;

        border-radius: 12px;

        font-size: 1.3rem;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-label {

        font-size: .98rem;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-name {

        font-size: .72rem;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-date {

        display: none;

    }

    #aniversariantes-unidade-widget .card-tools .badge {

        min-width: 45px;

        height: 40px;

        font-size: .9rem !important;

    }

    #aniversariantes-unidade-widget .card-tools .btn-tool {

        width: 32px;

        height: 32px;

    }

    #aniversariantes-unidade-widget .aniversariante-item {

        min-width: 255px;

        flex-basis: 255px !important;

        min-height: 92px;

        padding: 10px !important;

    }

    #aniversariantes-unidade-widget .aniversariante-foto-wrapper,

    #aniversariantes-unidade-widget .aniversariante-foto {

        width: 62px !important;

        height: 62px !important;

    }

}

</style>





<!-- ===== AJUSTE FINAL — PAINEL DA UNIDADE IGUAL À REFERÊNCIA ===== -->

<style>

/* PAINEL DA UNIDADE — VISUAL FINAL COMPACTO */

#aniversariantes-unidade-widget {

    margin: 0 0 12px !important;

    padding: 0 !important;

}

#aniversariantes-unidade-widget .aniversariantes-card {

    border: 1px solid #dce9f5 !important;

    border-top: 3px solid #18a6c7 !important;

    border-radius: 15px !important;

    overflow: hidden !important;

    background: linear-gradient(135deg,#eef9ff 0%,#fff 52%,#f7fbff 100%) !important;

    box-shadow: 0 5px 18px rgba(20,78,130,.08) !important;

}

#aniversariantes-unidade-widget .aniversariantes-card > .card-header {

    min-height: 82px !important;

    height: 82px !important;

    padding: 9px 14px !important;

    background: transparent !important;

    border-bottom: 1px solid #deebf6 !important;

}

#aniversariantes-unidade-widget .aniversariantes-card > .card-header > .d-flex {

    min-height: 62px !important;

    height: 62px !important;

    gap: 10px !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-title {

    gap: 9px !important;

    min-width: 250px !important;

    flex: 1 1 auto !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-icon {

    width: 52px !important;

    height: 52px !important;

    flex: 0 0 52px !important;

    border-radius: 12px !important;

    background: linear-gradient(145deg,#20b8da,#129ac1) !important;

    box-shadow: 0 5px 12px rgba(17,157,194,.16) !important;

    font-size: 1.35rem !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-title-text {

    gap: 1px !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-label {

    color: #153b70 !important;

    font-size: 1rem !important;

    line-height: 1.1 !important;

    font-weight: 800 !important;

    letter-spacing: -.015em !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-name {

    color: #5878a1 !important;

    font-size: .67rem !important;

    line-height: 1.15 !important;

    font-weight: 700 !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-date {

    color: #6784a4 !important;

    font-size: .60rem !important;

    line-height: 1.1 !important;

    font-weight: 600 !important;

}

#aniversariantes-unidade-widget .aniversariantes-unidade-date i {

    color: #087ef0 !important;

    margin-right: 3px !important;

}

/* Centro da referência */

#aniversariantes-unidade-widget .unidade-painel-celebracao {

    display: flex;

    align-items: center;

    justify-content: center;

    gap: 7px;

    flex: 0 0 130px;

    height: 58px;

}

#aniversariantes-unidade-widget .unidade-painel-bolo {

    width: 46px;

    height: 46px;

    display: flex;

    align-items: center;

    justify-content: center;

    border-radius: 12px;

    background: rgba(25,145,235,.07);

    color: #087ef0;

    font-size: 1.7rem;

}

#aniversariantes-unidade-widget .unidade-painel-parabens {

    display: flex;

    flex-direction: column;

    line-height: 1;

}

#aniversariantes-unidade-widget .unidade-painel-parabens strong {

    color: #087ef0;

    font-size: .90rem;

    font-style: italic;

}

#aniversariantes-unidade-widget .unidade-painel-parabens span {

    color: #5c7da5;

    font-size: .58rem;

    font-weight: 700;

    margin-top: 3px;

}

/* Contador, mês e controles */

#aniversariantes-unidade-widget .unidade-painel-tools {

    gap: 4px !important;

    flex: 0 0 auto;

}

#aniversariantes-unidade-widget .unidade-painel-contador {

    width: 66px;

    height: 46px;

    display: flex;

    flex-direction: column;

    align-items: center;

    justify-content: center;

    border-radius: 10px;

    background: #e8f2ff;

    color: #1b57a2;

    box-shadow: inset 0 0 0 1px #d7e8fb;

    line-height: 1;

}

#aniversariantes-unidade-widget .unidade-painel-contador i {

    font-size: .65rem;

    margin-bottom: 2px;

}

#aniversariantes-unidade-widget .unidade-painel-contador strong {

    font-size: .88rem;

}

#aniversariantes-unidade-widget .unidade-painel-contador span {

    margin-top: 2px;

    font-size: .48rem;

    font-weight: 700;

}

#aniversariantes-unidade-widget .unidade-painel-mes {

    width: 78px;

    height: 46px;

    display: flex;

    align-items: center;

    gap: 6px;

    padding: 5px 7px;

    border-radius: 10px;

    background: rgba(255,255,255,.72);

    color: #153b70;

    box-shadow: inset 0 0 0 1px #dce8f3;

}

#aniversariantes-unidade-widget .unidade-painel-mes > i {

    color: #087ef0;

    font-size: .85rem;

}

#aniversariantes-unidade-widget .unidade-painel-mes div {

    display: flex;

    flex-direction: column;

    line-height: 1;

}

#aniversariantes-unidade-widget .unidade-painel-mes strong {

    font-size: .62rem;

}

#aniversariantes-unidade-widget .unidade-painel-mes span {

    margin-top: 3px;

    color: #6b829c;

    font-size: .46rem;

    font-weight: 600;

}

#aniversariantes-unidade-widget .card-tools .btn-tool {

    width: 30px !important;

    height: 30px !important;

    padding: 0 !important;

    color: #8aa0b7 !important;

    border-radius: 8px !important;

    background: rgba(255,255,255,.76) !important;

    box-shadow: inset 0 0 0 1px #e1e9f1;

}

#aniversariantes-unidade-widget .card-tools .btn-tool:hover {

    color: #087ef0 !important;

    background: #fff !important;

}

/* Corpo e cards */

#aniversariantes-unidade-widget .aniversariantes-card > .card-body {

    padding: 9px 12px 10px !important;

    background: transparent !important;

}

#aniversariantes-unidade-widget .aniversariantes-scroll {

    padding: 0 1px 3px !important;

    overflow-x: auto !important;

    overflow-y: hidden !important;

}

#aniversariantes-unidade-widget .aniversariantes-list {

    display: flex !important;

    flex-wrap: nowrap !important;

    align-items: stretch !important;

    gap: 9px !important;

    width: 100% !important;

    min-width: 100% !important;

}

#aniversariantes-unidade-widget .aniversariante-item {

    position: relative !important;

    flex: 0 1 32% !important;

    width: 32% !important;

    min-width: 0 !important;

    max-width: 32% !important;

    height: 76px !important;

    min-height: 76px !important;

    padding: 7px 9px !important;

    display: flex !important;

    align-items: center !important;

    gap: 9px !important;

    text-align: left !important;

    box-sizing: border-box !important;

    border: 1px solid #bfe0f4 !important;

    border-left: 3px solid #16a9d0 !important;

    border-radius: 10px !important;

    background: rgba(255,255,255,.91) !important;

    box-shadow: 0 2px 7px rgba(25,90,135,.055) !important;

    transition: transform .15s ease,box-shadow .15s ease !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 2) {

    border-left-color: #7c4dff !important;

    border-color: #d9cffb !important;

    background: linear-gradient(110deg,#fff,#fbf8ff) !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 3) {

    border-left-color: #19b65c !important;

    border-color: #c5efd6 !important;

    background: linear-gradient(110deg,#fff,#f7fff9) !important;

}

#aniversariantes-unidade-widget .aniversariante-item:hover {

    transform: translateY(-1px) !important;

    box-shadow: 0 5px 12px rgba(25,90,135,.11) !important;

}

#aniversariantes-unidade-widget .aniversariante-foto-wrapper,

#aniversariantes-unidade-widget .aniversariante-foto {

    width: 54px !important;

    height: 54px !important;

    flex: 0 0 54px !important;

}

#aniversariantes-unidade-widget .aniversariante-foto {

    border: 2px solid #d9e8f4 !important;

    box-shadow: 0 2px 6px rgba(15,65,105,.08) !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 2) .aniversariante-foto {

    border-color: #ddd3fa !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 3) .aniversariante-foto {

    border-color: #c8ecd6 !important;

}

#aniversariantes-unidade-widget .aniversariante-info {

    min-width: 0 !important;

    flex: 1 1 auto !important;

    overflow: hidden !important;

}

#aniversariantes-unidade-widget .aniversariante-nome {

    margin: 0 !important;

    max-width: 100%;

    overflow: hidden;

    text-overflow: ellipsis;

    white-space: nowrap;

    color: #103c73 !important;

    font-size: .74rem !important;

    font-weight: 800 !important;

    line-height: 15px !important;

    text-align: left !important;

}

#aniversariantes-unidade-widget .aniversariante-data-visivel {

    margin-top: 3px !important;

    color: #5b7592 !important;

    font-size: .61rem !important;

    line-height: 12px !important;

    font-weight: 700 !important;

    text-align: left !important;

}

#aniversariantes-unidade-widget .aniversariante-data-visivel i {

    color: #0b84f3 !important;

    margin-right: 3px !important;

}

#aniversariantes-unidade-widget .aniversariante-card-icon {

    width: 38px !important;

    height: 38px !important;

    flex: 0 0 38px !important;

    display: flex !important;

    align-items: center !important;

    justify-content: center !important;

    margin-left: auto !important;

    border-radius: 10px !important;

    background: rgba(30,136,229,.08) !important;

    color: #087ef0 !important;

    font-size: 1.05rem !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 2) .aniversariante-card-icon {

    background: rgba(124,77,255,.08) !important;

    color: #7c4dff !important;

}

#aniversariantes-unidade-widget .aniversariante-item:nth-child(3n + 3) .aniversariante-card-icon {

    background: rgba(25,182,92,.09) !important;

    color: #19b65c !important;

}

/* Barra de rolagem */

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar {

    height: 5px;

}

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar-track {

    background: #e6f1fa;

    border-radius: 10px;

}

#aniversariantes-unidade-widget .aniversariantes-scroll::-webkit-scrollbar-thumb {

    background: #a9c6dd;

    border-radius: 10px;

}

/* Responsivo */

@media (max-width:1100px) {

    #aniversariantes-unidade-widget .unidade-painel-celebracao {

        display: none !important;

    }

}

@media (max-width:850px) {

    #aniversariantes-unidade-widget .aniversariantes-card > .card-header {

        min-height: 76px !important;

        height: auto !important;

    }

    #aniversariantes-unidade-widget .aniversariantes-card > .card-header > .d-flex {

        height: auto !important;

        min-height: 58px !important;

    }

    #aniversariantes-unidade-widget .unidade-painel-mes {

        display: none !important;

    }

    #aniversariantes-unidade-widget .aniversariante-item {

        flex: 0 0 275px !important;

        min-width: 275px !important;

        max-width: 275px !important;

    }

}

@media (max-width:600px) {

    #aniversariantes-unidade-widget .aniversariantes-unidade-icon {

        width:45px !important;

        height:45px !important;

        flex-basis:45px !important;

        border-radius:10px !important;

        font-size:1.15rem !important;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-label {

        font-size:.84rem !important;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-name {

        font-size:.58rem !important;

    }

    #aniversariantes-unidade-widget .aniversariantes-unidade-date {

        display:none !important;

    }

    #aniversariantes-unidade-widget .unidade-painel-contador {

        width:42px;

        min-width:42px;

    }

    #aniversariantes-unidade-widget .unidade-painel-contador span {

        display:none;

    }

    #aniversariantes-unidade-widget .aniversariante-item {

        flex:0 0 255px !important;

        min-width:255px !important;

        max-width:255px !important;

        height:72px !important;

        min-height:72px !important;

    }

}

</style>

<style>

/* ==========================================================

   PESQUISA + HOVER EXPANDIDO — PAINEL DA UNIDADE

   ========================================================== */

#aniversariantes-unidade-widget .aniversariantes-pesquisa {

    display: flex;

    align-items: center;

    margin: 0 0 9px !important;

}

#aniversariantes-unidade-widget .aniversariantes-pesquisa-box {

    position: relative;

    width: 310px;

    max-width: 100%;

}

#aniversariantes-unidade-widget .aniversariantes-pesquisa-box > i {

    position: absolute;

    left: 12px;

    top: 50%;

    transform: translateY(-50%);

    z-index: 2;

    color: #7f9bb8;

    font-size: .78rem;

}

#aniversariantes-unidade-widget #aniversariantesBuscaNome {

    height: 34px !important;

    margin: 0 !important;

    padding: 5px 10px 5px 32px !important;

    border: 1px solid #d5e4f1 !important;

    border-radius: 10px !important;

    background: rgba(255,255,255,.92) !important;

    color: #173e70 !important;

    font-size: .72rem !important;

    box-shadow: 0 2px 7px rgba(20,78,130,.045) !important;

    transition: border-color .15s ease, box-shadow .15s ease !important;

}

#aniversariantes-unidade-widget #aniversariantesBuscaNome::placeholder {

    color: #91a5b9 !important;

}

#aniversariantes-unidade-widget #aniversariantesBuscaNome:focus {

    border-color: #42aee0 !important;

    box-shadow: 0 0 0 3px rgba(24,166,199,.10) !important;

    outline: none !important;

}

#aniversariantes-unidade-widget .aniversariante-item {

    position: relative !important;

    overflow: visible !important;

    transition: transform .18s ease, box-shadow .18s ease, height .18s ease, min-height .18s ease !important;

    z-index: 1;

}

#aniversariantes-unidade-widget .aniversariante-item.aniversariante-oculto {

    display: none !important;

}

#aniversariantes-unidade-widget .aniversariante-item:hover {

    z-index: 20 !important;

    transform: translateY(-2px) scale(1.025) !important;

    min-height: 96px !important;

    height: 96px !important;

    box-shadow: 0 12px 24px rgba(25,90,135,.15) !important;

}

#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto-wrapper,

#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto {

    width: 68px !important;

    height: 68px !important;

    flex-basis: 68px !important;

}

#aniversariantes-unidade-widget .aniversariante-hover-detalhes {

    display: none;

    min-width: 0;

    max-width: 0;

    opacity: 0;

    overflow: hidden;

    flex: 0 1 auto;

    transition: opacity .15s ease, max-width .18s ease !important;

}

#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-hover-detalhes {

    display: flex;

    flex-direction: column;

    gap: 2px;

    max-width: 170px;

    opacity: 1;

}

#aniversariantes-unidade-widget .aniversariante-hover-detalhes > div {

    display: flex;

    align-items: center;

    gap: 4px;

    max-width: 170px;

    color: #607b97;

    font-size: .55rem;

    line-height: 10px;

    font-weight: 700;

    white-space: nowrap;

    overflow: hidden;

    text-overflow: ellipsis;

}

#aniversariantes-unidade-widget .aniversariante-hover-detalhes i {

    flex: 0 0 auto;

    color: #1688d3;

    font-size: .55rem;

}

#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-card-icon {

    width: 34px !important;

    height: 34px !important;

    flex-basis: 34px !important;

    font-size: .9rem !important;

}

@media (max-width: 850px) {

    #aniversariantes-unidade-widget .aniversariantes-pesquisa-box {

        width: 280px;

    }

    #aniversariantes-unidade-widget .aniversariante-item:hover {

        transform: translateY(-2px) scale(1.015) !important;

    }

}

@media (max-width: 600px) {

    #aniversariantes-unidade-widget .aniversariantes-pesquisa-box {

        width: 100%;

    }

    #aniversariantes-unidade-widget .aniversariante-item:hover {

        transform: none !important;

        min-height: 90px !important;

        height: 90px !important;

    }

    #aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-hover-detalhes {

        display: none;

    }

}

</style>


<style>
/* ===== AJUSTE FINAL — BUSCA, FILTROS E CARDS COMPACTOS ===== */

#aniversariantes-unidade-widget .aniversariantes-pesquisa {
    display: flex !important;
    align-items: center !important;
    justify-content: space-between !important;
    gap: 12px !important;
    flex-wrap: wrap !important;
    margin: 0 0 9px !important;
}

#aniversariantes-unidade-widget .aniversariantes-pesquisa-box {
    width: 310px !important;
    flex: 0 0 310px !important;
    max-width: 100% !important;
}

#aniversariantes-unidade-widget .aniversariantes-filtros {
    display: flex !important;
    align-items: center !important;
    justify-content: center !important;
    gap: 6px !important;
    margin-left: auto !important;
}

#aniversariantes-unidade-widget .aniversariante-filtro {
    height: 32px !important;
    padding: 0 11px !important;
    border: 1px solid #dce7f3 !important;
    border-radius: 17px !important;
    background: #fff !important;
    color: #28496d !important;
    font-size: .68rem !important;
    font-weight: 700 !important;
    line-height: 32px !important;
    cursor: pointer !important;
    white-space: nowrap !important;
    box-shadow: 0 2px 6px rgba(20,78,130,.06) !important;
    transition: all .15s ease !important;
}

#aniversariantes-unidade-widget .aniversariante-filtro:hover {
    border-color: #8ec8f6 !important;
    color: #087ef0 !important;
    transform: translateY(-1px);
}

#aniversariantes-unidade-widget .aniversariante-filtro.ativo {
    border-color: #087ef0 !important;
    background: #087ef0 !important;
    color: #fff !important;
    box-shadow: 0 3px 9px rgba(8,126,240,.22) !important;
}

#aniversariantes-unidade-widget .aniversariante-filtro span {
    display: inline-flex !important;
    align-items: center !important;
    justify-content: center !important;
    min-width: 20px !important;
    height: 19px !important;
    margin-left: 4px !important;
    padding: 0 5px !important;
    border-radius: 10px !important;
    background: #eaf3ff !important;
    color: #087ef0 !important;
    font-size: .60rem !important;
    font-weight: 800 !important;
}

#aniversariantes-unidade-widget .aniversariante-filtro.ativo span {
    background: rgba(255,255,255,.22) !important;
    color: #fff !important;
}

/* Mais compactos, mas com espaço real para mostrar o nome */
#aniversariantes-unidade-widget .aniversariantes-list {
    gap: 8px !important;
    width: max-content !important;
    min-width: 100% !important;
}

#aniversariantes-unidade-widget .aniversariante-item {
    flex: 0 0 178px !important;
    width: 178px !important;
    min-width: 178px !important;
    max-width: 178px !important;
    height: 70px !important;
    min-height: 70px !important;
    padding: 6px 8px !important;
    gap: 7px !important;
}

#aniversariantes-unidade-widget .aniversariante-foto-wrapper,
#aniversariantes-unidade-widget .aniversariante-foto {
    width: 48px !important;
    height: 48px !important;
    flex: 0 0 48px !important;
}

#aniversariantes-unidade-widget .aniversariante-info {
    min-width: 0 !important;
    flex: 1 1 auto !important;
}

#aniversariantes-unidade-widget .aniversariante-nome {
    display: block !important;
    max-width: 100% !important;
    margin: 0 !important;
    font-size: .68rem !important;
    line-height: 14px !important;
    font-weight: 800 !important;
    white-space: nowrap !important;
    overflow: hidden !important;
    text-overflow: ellipsis !important;
}

#aniversariantes-unidade-widget .aniversariante-data-visivel {
    margin-top: 2px !important;
    font-size: .57rem !important;
    line-height: 11px !important;
}

#aniversariantes-unidade-widget .aniversariante-card-icon {
    width: 28px !important;
    height: 28px !important;
    flex: 0 0 28px !important;
    border-radius: 8px !important;
    font-size: .78rem !important;
}

#aniversariantes-unidade-widget .aniversariante-item:hover {
    transform: translateY(-2px) scale(1.025) !important;
    min-height: 82px !important;
    height: 82px !important;
}

#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto-wrapper,
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto {
    width: 58px !important;
    height: 58px !important;
    flex-basis: 58px !important;
}

@media (max-width: 1100px) {
    #aniversariantes-unidade-widget .aniversariantes-filtros {
        margin-left: 0 !important;
    }

    #aniversariantes-unidade-widget .aniversariantes-pesquisa {
        justify-content: flex-start !important;
    }
}

@media (max-width: 850px) {
    #aniversariantes-unidade-widget .aniversariante-item {
        flex: 0 0 165px !important;
        width: 165px !important;
        min-width: 165px !important;
        max-width: 165px !important;
    }
}

@media (max-width: 600px) {
    #aniversariantes-unidade-widget .aniversariantes-pesquisa {
        align-items: stretch !important;
    }

    #aniversariantes-unidade-widget .aniversariantes-pesquisa-box {
        width: 100% !important;
        flex-basis: 100% !important;
    }

    #aniversariantes-unidade-widget .aniversariantes-filtros {
        width: 100% !important;
        justify-content: flex-start !important;
        overflow-x: auto !important;
        padding-bottom: 2px;
    }

    #aniversariantes-unidade-widget .aniversariante-item {
        flex: 0 0 155px !important;
        width: 155px !important;
        min-width: 155px !important;
        max-width: 155px !important;
        height: 68px !important;
        min-height: 68px !important;
    }

    #aniversariantes-unidade-widget .aniversariante-item:hover {
        transform: none !important;
        height: 78px !important;
        min-height: 78px !important;
    }
}
</style>


<style>
/* ==========================================================
   HOVER FINAL — CARD DO ANIVERSARIANTE CRESCE MAIS
   Somente visual. Lógica, filtros, Echo e atualização preservados.
   ========================================================== */

#aniversariantes-unidade-widget .aniversariantes-list {
    position: relative;
}

/* Estado normal */
#aniversariantes-unidade-widget .aniversariante-item {
    position: relative !important;
    z-index: 1;
    transition:
        flex-basis .18s ease,
        width .18s ease,
        min-width .18s ease,
        max-width .18s ease,
        height .18s ease,
        min-height .18s ease,
        padding .18s ease,
        transform .18s ease,
        box-shadow .18s ease,
        border-color .18s ease !important;
}

/* Ao passar o mouse:
   - fica significativamente maior
   - mostra mais informações
   - ganha destaque sobre os demais
*/
#aniversariantes-unidade-widget .aniversariante-item:hover {
    flex: 0 0 310px !important;
    width: 310px !important;
    min-width: 310px !important;
    max-width: 310px !important;
    height: 96px !important;
    min-height: 96px !important;

    padding: 10px 12px !important;
    gap: 11px !important;

    transform: translateY(-5px) !important;
    z-index: 100 !important;

    border-color: #8fc8f5 !important;
    background: #ffffff !important;
    box-shadow:
        0 12px 28px rgba(20, 78, 130, .20),
        0 0 0 2px rgba(8, 126, 240, .07) !important;
}

/* Foto cresce junto */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto-wrapper,
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto {
    width: 68px !important;
    height: 68px !important;
    flex: 0 0 68px !important;
}

/* Nome maior no hover */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-nome {
    font-size: .78rem !important;
    line-height: 16px !important;
    color: #103c73 !important;
}

/* Data maior */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-data-visivel {
    margin-top: 4px !important;
    font-size: .64rem !important;
    line-height: 12px !important;
}

/* Detalhes aparecem no card expandido */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-hover-detalhes {
    display: flex !important;
    flex-direction: column !important;
    gap: 3px !important;
    max-width: 150px !important;
    opacity: 1 !important;
    min-width: 0 !important;
    overflow: hidden !important;
}

/* Informações do hover */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-hover-detalhes > div {
    max-width: 150px !important;
    font-size: .59rem !important;
    line-height: 11px !important;
}

/* Ícone do card */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-card-icon {
    width: 34px !important;
    height: 34px !important;
    flex: 0 0 34px !important;
    font-size: .88rem !important;
}

/* Garante que o card ativo fique acima dos vizinhos */
#aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto-wrapper {
    z-index: 2;
}

/* Tablet: expansão um pouco menor */
@media (max-width: 1100px) {
    #aniversariantes-unidade-widget .aniversariante-item:hover {
        flex-basis: 285px !important;
        width: 285px !important;
        min-width: 285px !important;
        max-width: 285px !important;
        height: 92px !important;
        min-height: 92px !important;
    }
}

/* Celular: não expandir fisicamente para evitar problemas de toque/scroll.
   Mantém apenas o destaque visual. */
@media (max-width: 600px) {
    #aniversariantes-unidade-widget .aniversariante-item:hover {
        flex: 0 0 155px !important;
        width: 155px !important;
        min-width: 155px !important;
        max-width: 155px !important;
        height: 78px !important;
        min-height: 78px !important;
        padding: 7px 9px !important;
        transform: translateY(-2px) !important;
        box-shadow: 0 8px 18px rgba(20, 78, 130, .14) !important;
    }

    #aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto-wrapper,
    #aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-foto {
        width: 55px !important;
        height: 55px !important;
        flex-basis: 55px !important;
    }

    #aniversariantes-unidade-widget .aniversariante-item:hover .aniversariante-hover-detalhes {
        display: none !important;
    }
}
</style>
