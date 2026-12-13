@extends('votacao.voto.layout')

@section('title', 'Votações Disponíveis')

@section('content')

<div class="votacao-page">

    {{-- =====================================================
         HERO
         ===================================================== --}}
    <section class="votacao-hero">

        <div class="votacao-hero-overlay"></div>

        <div class="votacao-hero-content">

            <span class="votacao-hero-kicker">
                <i class="fas fa-vote-yea"></i>
                PARTICIPAÇÃO
            </span>

            <h1>
                Participe das<br>
                Votações da sua Unidade
            </h1>

            <p>
                Sua opinião fortalece nossa instituição.
            </p>

        </div>

    </section>


    {{-- =====================================================
         BLOCO PRINCIPAL
         ===================================================== --}}
    <section class="votacao-section">

        <div class="votacao-section-header">

            <div class="votacao-section-title">

                <div class="votacao-section-icon">
                    <i class="fas fa-vote-yea"></i>
                </div>

                <div>

                    <h2>
                        Votações Disponíveis
                    </h2>

                    <p>
                        Selecione abaixo a votação da qual deseja participar.
                    </p>

                </div>

            </div>


            <a href="{{ route('home') }}"
               class="btn votacao-btn-voltar">

                <i class="fas fa-home"></i>
                Voltar para o sistema

            </a>

        </div>


        @if ($eventos->count() == 0)

            <div class="votacao-empty">

                <div class="votacao-empty-icon">
                    <i class="fas fa-inbox"></i>
                </div>

                <strong>
                    Nenhuma votação disponível no momento.
                </strong>

                <span>
                    Não há eventos de votação liberados para participação.
                </span>

            </div>

        @else

            {{-- =================================================
                 DESKTOP / TABLET — CARROSSEL
                 ================================================= --}}
            <div class="votacao-carousel-wrap">

                <button type="button"
                        class="votacao-carousel-control votacao-prev"
                        aria-label="Votações anteriores">

                    <i class="fas fa-chevron-left"></i>

                </button>


                <div class="votacao-carousel-viewport">

                    <div class="votacao-carousel-track"
                         id="votacaoCarouselTrack">

                        @foreach ($eventos as $evento)

                            <article class="votacao-evento-card">

                                {{-- FOTO --}}
                                <div class="votacao-evento-image">

                                    @if (!empty($evento->foto))

                                        <img src="{{ asset(
                                            'storage/' . $evento->foto
                                        ) }}"
                                             alt="{{ $evento->titulo }}">

                                    @else

                                        <img src="{{ asset(
                                            'assets/img/photo1.png'
                                        ) }}"
                                             alt="{{ $evento->titulo }}">

                                    @endif

                                    <div class="votacao-evento-image-badge">
                                        <i class="fas fa-vote-yea"></i>
                                        Votação
                                    </div>

                                </div>


                                {{-- CONTEÚDO --}}
                                <div class="votacao-evento-body">

                                    <h3>
                                        {{ $evento->titulo }}
                                    </h3>


                                    @if ($evento->descricao)

                                        <p class="votacao-evento-descricao">
                                            {{ $evento->descricao }}
                                        </p>

                                    @endif


                                    <div class="votacao-evento-datas">

                                        <div class="votacao-data-item">

                                            <div class="votacao-data-icon votacao-data-inicio">
                                                <i class="fas fa-calendar-check"></i>
                                            </div>

                                            <div>

                                                <span>
                                                    Início
                                                </span>

                                                <strong>
                                                    {{ $evento->inicio
                                                        ? \Carbon\Carbon::parse($evento->inicio)->format('d/m/Y H:i')
                                                        : '-' }}
                                                </strong>

                                            </div>

                                        </div>


                                        <div class="votacao-data-item">

                                            <div class="votacao-data-icon votacao-data-fim">
                                                <i class="fas fa-calendar-times"></i>
                                            </div>

                                            <div>

                                                <span>
                                                    Encerramento
                                                </span>

                                                <strong>
                                                    {{ $evento->fim
                                                        ? \Carbon\Carbon::parse($evento->fim)->format('d/m/Y H:i')
                                                        : '-' }}
                                                </strong>

                                            </div>

                                        </div>

                                    </div>


                                    <a href="{{ route(
                                        'votacao.show',
                                        $evento->id
                                    ) }}"
                                       class="btn votacao-btn-votar">

                                        <i class="fas fa-vote-yea"></i>
                                        Votar

                                    </a>

                                </div>

                            </article>

                        @endforeach

                    </div>

                </div>


                <button type="button"
                        class="votacao-carousel-control votacao-next"
                        aria-label="Próximas votações">

                    <i class="fas fa-chevron-right"></i>

                </button>

            </div>


            <div class="votacao-dots"
                 id="votacaoCarouselDots"></div>

        @endif

    </section>

</div>

@stop


@section('css')

<style>

/* ==========================================================
   SIS20 — VOTAÇÕES DISPONÍVEIS
   Opção 4 — Hero + Cards + Carrossel
   ========================================================== */

.votacao-page {
    padding: 10px 0 24px;
    color: #1e293b;
}


/* ==========================================================
   HERO
   ========================================================== */

.votacao-hero {
    position: relative;
    min-height: 260px;
    margin: 0 0 14px;
    overflow: hidden;
    border-radius: 12px;
    background:
        url('{{ asset('assets/img/banner_votacao_urna_sis20.png') }}') center/cover no-repeat;
    box-shadow: 0 5px 22px rgba(15,23,42,.08);
}

.votacao-hero-overlay {
    position: absolute;
    inset: 0;
    background:
        linear-gradient(90deg,
            rgba(3,20,38,.12) 0%,
            rgba(3,20,38,0) 65%,
            rgba(3,20,38,.08) 100%);
}

.votacao-hero-content {
    position: relative;
    z-index: 2;
    max-width: 650px;
    padding: 48px 52px;
    color: #fff;
}

.votacao-hero-kicker {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    margin-bottom: 10px;
    padding: 5px 9px;
    border: 1px solid rgba(255,255,255,.22);
    border-radius: 999px;
    background: rgba(255,255,255,.10);
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .05em;
}

.votacao-hero h1 {
    margin: 0;
    font-size: 35px;
    line-height: 1.12;
    font-weight: 800;
    letter-spacing: -.5px;
}

.votacao-hero p {
    margin: 12px 0 0;
    color: rgba(255,255,255,.88);
    font-size: 16px;
    line-height: 1.4;
}


/* ==========================================================
   SEÇÃO
   ========================================================== */

.votacao-section {
    padding: 20px 22px 16px;
    border: 1px solid #dbe4ee;
    border-radius: 12px;
    background: rgba(255,255,255,.96);
    box-shadow: 0 5px 22px rgba(15,23,42,.055);
}

.votacao-section-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 17px;
}

.votacao-section-title {
    display: flex;
    align-items: center;
    gap: 11px;
}

.votacao-section-icon {
    width: 48px;
    height: 48px;
    flex: 0 0 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 19px;
}

.votacao-section-title h2 {
    margin: 0;
    color: #172554;
    font-size: 25px;
    line-height: 1.2;
    font-weight: 800;
}

.votacao-section-title p {
    margin: 3px 0 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.4;
}

.votacao-btn-voltar {
    min-height: 36px;
    padding: 8px 14px;
    border: 0;
    border-radius: 6px;
    background: #64748b;
    color: #fff !important;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.votacao-btn-voltar:hover {
    background: #475569;
}


/* ==========================================================
   CARROSSEL
   ========================================================== */

.votacao-carousel-wrap {
    position: relative;
    display: flex;
    align-items: center;
    gap: 8px;
}

.votacao-carousel-viewport {
    width: 100%;
    overflow: hidden;
}

.votacao-carousel-track {
    display: flex;
    gap: 10px;
    transition: transform .35s ease;
    will-change: transform;
}

.votacao-evento-card {
    flex: 0 0 calc(25% - 7.5px);
    min-width: 0;
    overflow: hidden;
    border: 1px solid #dce6ef;
    border-radius: 9px;
    background: #fff;
    box-shadow: 0 2px 9px rgba(15,23,42,.045);
}

.votacao-evento-image {
    position: relative;
    height: 142px;
    overflow: hidden;
    background: #eef2f7;
}

.votacao-evento-image img {
    width: 100%;
    height: 100%;
    display: block;
    object-fit: cover;
}

.votacao-evento-image-badge {
    position: absolute;
    left: 9px;
    bottom: 8px;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 7px;
    border-radius: 5px;
    background: rgba(13,110,253,.94);
    color: #fff;
    font-size: 9.5px;
    font-weight: 700;
}

.votacao-evento-body {
    padding: 11px 11px 12px;
}

.votacao-evento-body h3 {
    min-height: 31px;
    margin: 0;
    color: #172554;
    font-size: 15px;
    line-height: 1.2;
    font-weight: 800;
}

.votacao-evento-descricao {
    height: 48px;
    overflow: hidden;
    margin: 7px 0 9px;
    color: #64748b;
    font-size: 11.5px;
    line-height: 1.35;
}

.votacao-evento-datas {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 7px;
    margin-bottom: 10px;
}

.votacao-data-item {
    display: flex;
    align-items: center;
    gap: 5px;
    min-width: 0;
}

.votacao-data-icon {
    width: 27px;
    height: 27px;
    flex: 0 0 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-size: 12px;
}

.votacao-data-inicio {
    background: #eafaf1;
    color: #16a34a;
}

.votacao-data-fim {
    background: #fff0f1;
    color: #dc2626;
}

.votacao-data-item span {
    display: block;
    color: #64748b;
    font-size: 9.5px;
    line-height: 1.2;
}

.votacao-data-item strong {
    display: block;
    margin-top: 2px;
    color: #334155;
    font-size: 9.5px;
    line-height: 1.2;
    white-space: nowrap;
}

.votacao-btn-votar {
    width: 100%;
    min-height: 35px;
    padding: 7px 10px;
    border: 0;
    border-radius: 6px;
    background: #16a34a;
    color: #fff !important;
    font-size: 12px;
    font-weight: 700;
}

.votacao-btn-votar:hover {
    background: #15803d;
}

.votacao-btn-votar i {
    margin-right: 5px;
    font-size: 11px;
}


/* SETAS */

.votacao-carousel-control {
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    border: 0;
    border-radius: 50%;
    background: #315b87;
    color: #fff;
    font-size: 12px;
    box-shadow: 0 3px 9px rgba(15,23,42,.10);
    cursor: pointer;
    transition: .15s ease;
    z-index: 2;
}

.votacao-carousel-control:hover:not(:disabled) {
    background: #0d6efd;
    transform: scale(1.04);
}

.votacao-carousel-control:disabled {
    opacity: .35;
    cursor: default;
}


/* DOTS */

.votacao-dots {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    min-height: 24px;
    margin-top: 11px;
}

.votacao-dot {
    width: 8px;
    height: 8px;
    padding: 0;
    border: 0;
    border-radius: 50%;
    background: #b7c8dc;
    cursor: pointer;
    transition: .15s ease;
}

.votacao-dot.active {
    width: 10px;
    height: 10px;
    background: #0d6efd;
}


/* ==========================================================
   VAZIO
   ========================================================== */

.votacao-empty {
    min-height: 170px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 4px;
    border: 1px dashed #dbe4ee;
    border-radius: 9px;
    background: #f8fafc;
    color: #64748b;
    text-align: center;
}

.votacao-empty-icon {
    width: 44px;
    height: 44px;
    margin-bottom: 4px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eaf2ff;
    color: #64748b;
    font-size: 17px;
}

.votacao-empty strong {
    color: #334155;
    font-size: 13px;
}

.votacao-empty span {
    font-size: 11px;
}


/* ==========================================================
   TABLET
   ========================================================== */

@media (max-width: 1199.98px) {

    .votacao-evento-card {
        flex-basis: calc(33.3333% - 6.7px);
    }

}

@media (max-width: 991.98px) {

    .votacao-hero {
        min-height: 230px;
    }

    .votacao-hero-content {
        padding: 40px 38px;
    }

    .votacao-hero h1 {
        font-size: 30px;
    }

    .votacao-evento-card {
        flex-basis: calc(50% - 5px);
    }

}


/* ==========================================================
   MOBILE
   ========================================================== */

@media (max-width: 767.98px) {

    .votacao-page {
        padding: 6px 0 15px;
    }

    .votacao-hero {
        min-height: 220px;
        margin-bottom: 10px;
        border-radius: 9px;
        background-position: center;
    }

    .votacao-hero-content {
        max-width: 100%;
        padding: 34px 24px;
    }

    .votacao-hero-kicker {
        margin-bottom: 8px;
        font-size: 9px;
    }

    .votacao-hero h1 {
        font-size: 26px;
        line-height: 1.12;
    }

    .votacao-hero p {
        margin-top: 9px;
        font-size: 13px;
    }

    .votacao-section {
        padding: 13px 10px 11px;
        border-radius: 9px;
    }

    .votacao-section-header {
        align-items: stretch;
        flex-direction: column;
        gap: 9px;
        margin-bottom: 11px;
    }

    .votacao-section-title {
        gap: 8px;
    }

    .votacao-section-icon {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
        font-size: 15px;
    }

    .votacao-section-title h2 {
        font-size: 20px;
    }

    .votacao-section-title p {
        font-size: 11px;
    }

    .votacao-btn-voltar {
        width: 100%;
        text-align: center;
    }

    .votacao-carousel-wrap {
        display: block;
    }

    .votacao-carousel-control {
        display: none;
    }

    .votacao-carousel-viewport {
        overflow: visible;
    }

    .votacao-carousel-track {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        transform: none !important;
    }

    .votacao-evento-card {
        width: 100%;
        flex: none;
        display: grid;
        grid-template-columns: 118px 1fr;
        border-radius: 8px;
    }

    .votacao-evento-image {
        height: 100%;
        min-height: 175px;
    }

    .votacao-evento-image-badge {
        display: none;
    }

    .votacao-evento-body {
        padding: 9px;
    }

    .votacao-evento-body h3 {
        min-height: auto;
        font-size: 13px;
    }

    .votacao-evento-descricao {
        height: auto;
        max-height: 44px;
        margin: 5px 0 7px;
        font-size: 10.5px;
    }

    .votacao-evento-datas {
        grid-template-columns: 1fr;
        gap: 5px;
        margin-bottom: 7px;
    }

    .votacao-data-icon {
        width: 23px;
        height: 23px;
        flex-basis: 23px;
        font-size: 10px;
    }

    .votacao-data-item span,
    .votacao-data-item strong {
        font-size: 9px;
    }

    .votacao-btn-votar {
        min-height: 33px;
        font-size: 11px;
    }

    .votacao-dots {
        display: none;
    }

}


/* ==========================================================
   MOBILE PEQUENO
   ========================================================== */

@media (max-width: 430px) {

    .votacao-evento-card {
        grid-template-columns: 96px 1fr;
    }

    .votacao-evento-image {
        min-height: 165px;
    }

    .votacao-hero h1 {
        font-size: 23px;
    }

}

</style>

@stop


@section('js')

<script>

$(function () {

    const track = document.getElementById('votacaoCarouselTrack');
    const prev = document.querySelector('.votacao-prev');
    const next = document.querySelector('.votacao-next');
    const dotsContainer = document.getElementById('votacaoCarouselDots');

    if (!track || !prev || !next || !dotsContainer) {
        return;
    }

    const cards = Array.from(
        track.querySelectorAll('.votacao-evento-card')
    );

    let perPage = 4;
    let currentPage = 0;

    function getPerPage() {

        const width = window.innerWidth;

        if (width <= 767) {
            return cards.length || 1;
        }

        if (width <= 991) {
            return 2;
        }

        if (width <= 1199) {
            return 3;
        }

        return 4;
    }


    function getPageCount() {

        const amount = getPerPage();

        if (amount >= cards.length) {
            return 1;
        }

        return Math.ceil(cards.length / amount);
    }


    function renderDots() {

        const pageCount = getPageCount();

        dotsContainer.innerHTML = '';

        if (pageCount <= 1) {
            return;
        }

        for (let i = 0; i < pageCount; i++) {

            const dot = document.createElement('button');

            dot.type = 'button';
            dot.className = 'votacao-dot' +
                (i === currentPage ? ' active' : '');

            dot.setAttribute(
                'aria-label',
                'Ir para página ' + (i + 1)
            );

            dot.addEventListener('click', function () {

                currentPage = i;
                update();

            });

            dotsContainer.appendChild(dot);

        }

    }


    function update() {

        perPage = getPerPage();

        const pageCount = getPageCount();

        if (currentPage >= pageCount) {
            currentPage = pageCount - 1;
        }

        if (window.innerWidth <= 767) {

            track.style.transform = 'none';

            prev.disabled = true;
            next.disabled = true;

            renderDots();

            return;
        }

        const viewport = track.parentElement;

        if (!viewport || !cards.length) {
            return;
        }

        const firstCard = cards[0];

        const cardWidth = firstCard.getBoundingClientRect().width;

        const gap = parseFloat(
            window.getComputedStyle(track).gap
        ) || 0;

        const offset = currentPage *
            perPage *
            (cardWidth + gap);

        track.style.transform =
            'translateX(-' + offset + 'px)';

        prev.disabled = currentPage === 0;
        next.disabled = currentPage >= pageCount - 1;

        renderDots();

    }


    prev.addEventListener('click', function () {

        if (currentPage > 0) {

            currentPage--;
            update();

        }

    });


    next.addEventListener('click', function () {

        const pageCount = getPageCount();

        if (currentPage < pageCount - 1) {

            currentPage++;
            update();

        }

    });


    let resizeTimer;

    $(window).on('resize', function () {

        clearTimeout(resizeTimer);

        resizeTimer = setTimeout(function () {

            currentPage = 0;
            update();

        }, 120);

    });


    update();

});

</script>

@stop
