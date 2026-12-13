@extends('adminlte::page')

@section('title', 'Comprovante de Votação')

@section('content')

<div class="comprovante-page">

    <div class="comprovante-card">

        {{-- =====================================================
             HEADER
             ===================================================== --}}
        <div class="comprovante-hero">

            <div class="comprovante-hero-content">

                <div class="comprovante-check">
                    <i class="fas fa-check"></i>
                </div>

                <div>

                    <h1>
                        Comprovante de Votação
                    </h1>

                    <h2>
                        Seu voto foi registrado com sucesso!
                    </h2>

                    <p>
                        Este comprovante confirma que sua participação foi realizada.
                    </p>

                </div>

            </div>

            <div class="comprovante-hero-symbol">
                <i class="fas fa-vote-yea"></i>
            </div>

        </div>


        <div class="comprovante-body">

            {{-- =================================================
                 EVENTO + CÓDIGO
                 ================================================= --}}
            <div class="comprovante-evento">

                <div class="comprovante-evento-info">

                    <div class="comprovante-evento-icon">
                        <i class="fas fa-users"></i>
                    </div>

                    <div>

                        <h2>
                            {{ optional($voto->evento)->titulo ?? '-' }}
                        </h2>

                        <p>
                            Comprovante referente à sua participação na votação.
                        </p>

                    </div>

                </div>


                <div class="comprovante-codigo">

                    <div class="comprovante-codigo-icon">
                        <i class="fas fa-shield-alt"></i>
                    </div>

                    <div>

                        <span>
                            Código do comprovante
                        </span>

                        <strong>
                            {{ $voto->comprovante->codigo ?? 'N/A' }}
                        </strong>

                        <small>
                            Guarde este código para sua referência.
                        </small>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 DADOS DO VOTO
                 ================================================= --}}
            <div class="comprovante-dados">

                <div class="comprovante-dados-header">

                    <i class="fas fa-file-alt"></i>

                    <h3>
                        Dados do seu voto
                    </h3>

                </div>


                <div class="comprovante-dados-grid">

                    {{-- CPF --}}
                    <div class="comprovante-dado">

                        <div class="comprovante-dado-icon">
                            <i class="fas fa-user"></i>
                        </div>

                        <div>

                            <span>
                                CPF
                            </span>

                            <strong>
                                {{ $voto->comprovante->cpf ?? '' }}
                            </strong>

                        </div>

                    </div>


                    {{-- UNIDADE --}}
                    @php

                        $quantidadeUnidadesPermitidas = $voto->evento
                            ? $voto->evento->unidadesPermitidas()->count()
                            : 0;

                        // Sem restrição de unidade ou com várias unidades permitidas,
                        // o comprovante deve identificar a unidade do eleitor.
                        $votacaoMultiunidade = $quantidadeUnidadesPermitidas !== 1;

                        if ($votacaoMultiunidade) {
                            $unidade = $voto->usuario->unidade->unidade ?? null;
                        } else {
                            $unidade = $voto->candidato->unidade
                                ?? $voto->usuario->unidade->unidade
                                ?? null;
                        }

                    @endphp

                    <div class="comprovante-dado">

                        <div class="comprovante-dado-icon">
                            <i class="fas fa-building"></i>
                        </div>

                        <div>

                            <span>
                                Unidade
                            </span>

                            <strong>
                                {{ $unidade ?? '-' }}
                            </strong>

                        </div>

                    </div>


                    {{-- DATA --}}
                    <div class="comprovante-dado">

                        <div class="comprovante-dado-icon">
                            <i class="far fa-calendar-alt"></i>
                        </div>

                        <div>

                            <span>
                                Data e hora do registro
                            </span>

                            <strong>
                                {{ optional($voto->comprovante->data_emissao)->format('d/m/Y H:i') }}
                            </strong>

                        </div>

                    </div>


                    {{-- SIGILO --}}
                    <div class="comprovante-dado">

                        <div class="comprovante-dado-icon">
                            <i class="fas fa-lock"></i>
                        </div>

                        <div>

                            <span>
                                Voto
                            </span>

                            <strong>
                                Registro confirmado com sucesso
                            </strong>

                            <small>
                                O voto permanece sigiloso.
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =================================================
                 SEGURANÇA
                 ================================================= --}}
            <div class="comprovante-seguranca">

                <div class="comprovante-seguranca-icon">
                    <i class="fas fa-info"></i>
                </div>

                <div>

                    <strong>
                        Este comprovante confirma que seu voto foi registrado com sucesso e não pode ser alterado.
                    </strong>

                    <p>
                        O voto é sigiloso e a sua escolha não é exibida neste comprovante, garantindo a transparência e segurança do processo.
                    </p>

                </div>

            </div>

        </div>


        {{-- =====================================================
             FOOTER
             ===================================================== --}}
        <div class="comprovante-footer">

            <button type="button"
                    onclick="window.print()"
                    class="btn comprovante-btn comprovante-btn-print">

                <i class="fas fa-print"></i>
                Imprimir

            </button>


            <a href="{{ route(
                'votacao.comprovante.pdf',
                $voto->id
            ) }}"
               class="btn comprovante-btn comprovante-btn-pdf">

                <i class="fas fa-file-pdf"></i>
                Baixar PDF

            </a>


            <a href="{{ url('/votacao/meus-comprovantes') }}"
               class="btn comprovante-btn comprovante-btn-voltar">

                <i class="fas fa-arrow-left"></i>
                Voltar

            </a>

        </div>

    </div>

</div>

@stop


@section('css')

<style>

/* ==========================================================
   SIS20 — COMPROVANTE DE VOTAÇÃO
   Visual baseado no modelo aprovado.
   ========================================================== */

.content-header {
    padding: 10px 20px 5px !important;
}

.content {
    padding: 0 20px 24px !important;
}

.comprovante-page {
    max-width: 1240px;
    margin: 0 auto;
    padding-bottom: 20px;
}

.comprovante-card {
    overflow: hidden;
    border: 1px solid #dbe4ee;
    border-radius: 11px;
    background: #fff;
    box-shadow: 0 6px 24px rgba(15,23,42,.07);
}


/* ==========================================================
   HERO VERDE
   ========================================================== */

.comprovante-hero {
    position: relative;
    min-height: 205px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    overflow: hidden;
    padding: 30px 44px;
    background:
        linear-gradient(
            90deg,
            #047857 0%,
            #059669 62%,
            #10a36f 100%
        );
}

.comprovante-hero::after {
    content: "";
    position: absolute;
    width: 370px;
    height: 370px;
    right: 35px;
    top: -105px;
    border: 45px solid rgba(255,255,255,.055);
    border-radius: 50%;
}

.comprovante-hero-content {
    position: relative;
    z-index: 2;
    display: flex;
    align-items: center;
    gap: 20px;
    color: #fff;
}

.comprovante-check {
    width: 78px;
    height: 78px;
    flex: 0 0 78px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 5px solid rgba(255,255,255,.92);
    border-radius: 50%;
    font-size: 38px;
}

.comprovante-hero h1 {
    margin: 0;
    font-size: 34px;
    line-height: 1.15;
    font-weight: 800;
}

.comprovante-hero h2 {
    margin: 6px 0 0;
    font-size: 18px;
    line-height: 1.25;
    font-weight: 700;
}

.comprovante-hero p {
    margin: 6px 0 0;
    color: rgba(255,255,255,.9);
    font-size: 13px;
}

.comprovante-hero-symbol {
    position: relative;
    z-index: 2;
    width: 150px;
    height: 150px;
    margin-right: 45px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid rgba(255,255,255,.16);
    border-radius: 50%;
    color: rgba(255,255,255,.20);
    font-size: 78px;
}


/* ==========================================================
   CORPO
   ========================================================== */

.comprovante-body {
    padding: 25px 38px 28px;
}


/* EVENTO */

.comprovante-evento {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 19px;
}

.comprovante-evento-info {
    display: flex;
    align-items: center;
    gap: 13px;
    min-width: 0;
}

.comprovante-evento-icon {
    width: 54px;
    height: 54px;
    flex: 0 0 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 12px;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 22px;
}

.comprovante-evento-info h2 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
}

.comprovante-evento-info p {
    margin: 4px 0 0;
    color: #64748b;
    font-size: 12px;
}


/* CÓDIGO */

.comprovante-codigo {
    min-width: 340px;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px 15px;
    border: 1px solid #b9efd9;
    border-radius: 9px;
    background: #f0fdf8;
}

.comprovante-codigo-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #d9f8ea;
    color: #059669;
    font-size: 18px;
}

.comprovante-codigo span,
.comprovante-codigo small {
    display: block;
    color: #047857;
    font-size: 10px;
}

.comprovante-codigo strong {
    display: block;
    margin: 2px 0;
    color: #172554;
    font-size: 19px;
    line-height: 1.1;
    font-weight: 800;
    letter-spacing: .3px;
}

.comprovante-codigo small {
    color: #64748b;
}


/* ==========================================================
   DADOS
   ========================================================== */

.comprovante-dados {
    overflow: hidden;
    margin-bottom: 17px;
    border: 1px solid #cfe1f5;
    border-radius: 9px;
}

.comprovante-dados-header {
    min-height: 48px;
    display: flex;
    align-items: center;
    gap: 9px;
    padding: 9px 14px;
    border-bottom: 1px solid #dceaf8;
    background: linear-gradient(90deg,#f0f7ff,#fff);
}

.comprovante-dados-header i {
    color: #0d6efd;
    font-size: 17px;
}

.comprovante-dados-header h3 {
    margin: 0;
    color: #172554;
    font-size: 17px;
    font-weight: 800;
}

.comprovante-dados-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
}

.comprovante-dado {
    min-height: 88px;
    display: flex;
    align-items: center;
    gap: 11px;
    padding: 12px 15px;
}

.comprovante-dado:nth-child(odd) {
    border-right: 1px solid #e2eaf3;
}

.comprovante-dado:nth-child(-n+2) {
    border-bottom: 1px solid #e2eaf3;
}

.comprovante-dado-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #eaf4ff;
    color: #0d6efd;
    font-size: 16px;
}

.comprovante-dado span {
    display: block;
    margin-bottom: 3px;
    color: #64748b;
    font-size: 11px;
}

.comprovante-dado strong {
    display: block;
    color: #172554;
    font-size: 14px;
    line-height: 1.25;
    font-weight: 800;
}

.comprovante-dado small {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: 10.5px;
}


/* ==========================================================
   SEGURANÇA
   ========================================================== */

.comprovante-seguranca {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 15px;
    border: 1px solid #9ed8ff;
    border-radius: 8px;
    background: #eaf7ff;
}

.comprovante-seguranca-icon {
    width: 43px;
    height: 43px;
    flex: 0 0 43px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #0d6efd;
    color: #fff;
    font-size: 17px;
}

.comprovante-seguranca strong {
    display: block;
    color: #173b68;
    font-size: 12px;
    line-height: 1.35;
}

.comprovante-seguranca p {
    margin: 3px 0 0;
    color: #52708f;
    font-size: 11px;
    line-height: 1.35;
}


/* ==========================================================
   FOOTER
   ========================================================== */

.comprovante-footer {
    min-height: 80px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 13px 20px;
    border-top: 1px solid #e2eaf2;
    background: #f8fafc;
}

.comprovante-btn {
    min-width: 165px;
    min-height: 39px;
    padding: 8px 16px;
    border: 0;
    border-radius: 6px;
    color: #fff !important;
    font-size: 12px;
    font-weight: 700;
}

.comprovante-btn i {
    margin-right: 6px;
}

.comprovante-btn-print {
    background: #0d6efd;
}

.comprovante-btn-print:hover {
    background: #0b5ed7;
}

.comprovante-btn-pdf {
    background: #ef4444;
}

.comprovante-btn-pdf:hover {
    background: #dc2626;
}

.comprovante-btn-voltar {
    background: #64748b;
}

.comprovante-btn-voltar:hover {
    background: #475569;
}


/* ==========================================================
   RESPONSIVO
   ========================================================== */

@media (max-width: 991.98px) {

    .comprovante-hero {
        padding: 28px 30px;
    }

    .comprovante-hero h1 {
        font-size: 29px;
    }

    .comprovante-hero-symbol {
        width: 115px;
        height: 115px;
        margin-right: 10px;
        font-size: 58px;
    }

    .comprovante-body {
        padding: 20px 25px 23px;
    }

    .comprovante-evento {
        align-items: stretch;
        flex-direction: column;
    }

    .comprovante-codigo {
        min-width: 0;
    }

}


/* ==========================================================
   MOBILE
   ========================================================== */

@media (max-width: 767.98px) {

    .content-header {
        padding: 7px 10px 4px !important;
    }

    .content {
        padding: 0 9px 15px !important;
    }

    .comprovante-page {
        padding-bottom: 10px;
    }

    .comprovante-card {
        border-radius: 8px;
    }

    .comprovante-hero {
        min-height: 180px;
        padding: 24px 20px;
    }

    .comprovante-hero-content {
        gap: 12px;
    }

    .comprovante-check {
        width: 55px;
        height: 55px;
        flex-basis: 55px;
        border-width: 4px;
        font-size: 26px;
    }

    .comprovante-hero h1 {
        font-size: 23px;
    }

    .comprovante-hero h2 {
        font-size: 14px;
        margin-top: 4px;
    }

    .comprovante-hero p {
        font-size: 10.5px;
        margin-top: 4px;
    }

    .comprovante-hero-symbol {
        display: none;
    }

    .comprovante-body {
        padding: 13px 10px 14px;
    }

    .comprovante-evento {
        gap: 10px;
        margin-bottom: 12px;
    }

    .comprovante-evento-info {
        align-items: flex-start;
        gap: 9px;
    }

    .comprovante-evento-icon {
        width: 43px;
        height: 43px;
        flex-basis: 43px;
        font-size: 17px;
    }

    .comprovante-evento-info h2 {
        font-size: 19px;
    }

    .comprovante-evento-info p {
        font-size: 10.5px;
    }

    .comprovante-codigo {
        padding: 9px 10px;
    }

    .comprovante-codigo-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        font-size: 15px;
    }

    .comprovante-codigo strong {
        font-size: 15px;
    }

    .comprovante-dados-grid {
        grid-template-columns: 1fr;
    }

    .comprovante-dado {
        min-height: 69px;
        padding: 9px 10px;
    }

    .comprovante-dado:nth-child(odd) {
        border-right: 0;
    }

    .comprovante-dado:nth-child(-n+2) {
        border-bottom: 0;
    }

    .comprovante-dado:not(:last-child) {
        border-bottom: 1px solid #e2eaf3;
    }

    .comprovante-dado-icon {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        font-size: 14px;
    }

    .comprovante-dado strong {
        font-size: 12px;
    }

    .comprovante-dado span {
        font-size: 10px;
    }

    .comprovante-dado small {
        font-size: 9.5px;
    }

    .comprovante-seguranca {
        align-items: flex-start;
        padding: 9px 10px;
    }

    .comprovante-seguranca-icon {
        width: 35px;
        height: 35px;
        flex-basis: 35px;
        font-size: 14px;
    }

    .comprovante-seguranca strong {
        font-size: 10.5px;
    }

    .comprovante-seguranca p {
        font-size: 9.5px;
    }

    .comprovante-footer {
        min-height: auto;
        flex-direction: column;
        gap: 6px;
        padding: 10px;
    }

    .comprovante-btn {
        width: 100%;
        min-height: 36px;
    }

}


/* ==========================================================
   IMPRESSÃO
   ========================================================== */

@media print {

    @page {
        margin: 12mm;
    }

    html,
    body {
        background: #fff !important;
    }

    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header {
        display: none !important;
    }

    .content {
        padding: 0 !important;
        margin: 0 !important;
    }

    .comprovante-page {
        max-width: none;
        padding: 0;
    }

    .comprovante-card {
        border: 1px solid #dbe4ee !important;
        box-shadow: none !important;
    }

    .comprovante-footer {
        display: none !important;
    }

    .comprovante-hero {
        -webkit-print-color-adjust: exact;
        print-color-adjust: exact;
    }

    .comprovante-dados,
    .comprovante-seguranca,
    .comprovante-codigo {
        break-inside: avoid;
    }

}

</style>

@stop
