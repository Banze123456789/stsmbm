@extends('votacao.voto.layout')

@section('title', 'Votação')


@section('content')


@if(session('success'))

<div class="alert alert-success">
    {{ session('success') }}
</div>

@endif



@if(session('error'))

<div class="alert alert-danger">
    {{ session('error') }}
</div>

@endif



@if($errors->any())

<div class="alert alert-danger">

    <ul class="mb-0">

        @foreach($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif






{{-- =====================================================
     HERO DA VOTAÇÃO
     ===================================================== --}}

@php
    $agoraVotacao = now();
    $inicioVotacao = $evento->inicio
        ? \Carbon\Carbon::parse($evento->inicio)
        : null;

    $fimVotacao = $evento->fim
        ? \Carbon\Carbon::parse($evento->fim)
        : null;

    if ($fimVotacao && $fimVotacao->greaterThan($agoraVotacao)) {

        // Mantém o contador sempre em dias inteiros.
        // Qualquer período restante inferior a 1 dia é tratado como "hoje".
        $diasRestantesVotacao = (int) floor(
            $agoraVotacao->diffInSeconds($fimVotacao) / 86400
        );

        if ($diasRestantesVotacao <= 0) {
            $textoContadorVotacao = 'Encerra hoje';
        } elseif ($diasRestantesVotacao === 1) {
            $textoContadorVotacao = 'Falta 1 dia';
        } else {
            $textoContadorVotacao = 'Faltam ' . $diasRestantesVotacao . ' dias';
        }

    } else {

        $diasRestantesVotacao = 0;
        $textoContadorVotacao = 'Encerrada';

    }

    if ($inicioVotacao && $fimVotacao && $fimVotacao->greaterThan($inicioVotacao)) {

        $duracaoTotalVotacao = $inicioVotacao->diffInSeconds($fimVotacao);
        $tempoDecorridoVotacao = $inicioVotacao->diffInSeconds(
            $agoraVotacao->lessThan($inicioVotacao)
                ? $inicioVotacao
                : $agoraVotacao
        );

        $percentualVotacao = $duracaoTotalVotacao > 0
            ? min(
                100,
                max(
                    0,
                    ($tempoDecorridoVotacao / $duracaoTotalVotacao) * 100
                )
            )
            : 0;

    } else {

        $percentualVotacao = 0;

    }
@endphp


<div class="votacao-opcao3-page">

    <section class="votacao-opcao3-hero">

        <div class="votacao-opcao3-hero-content">

            <h1>
                Votação
            </h1>

            <p>
                Transparência fortalece nossa instituição.
            </p>

            <div class="votacao-opcao3-hero-features">

                <span>
                    <i class="fas fa-shield-alt"></i>
                    Voto seguro
                </span>

                <span>
                    <i class="fas fa-users"></i>
                    Processo transparente
                </span>

                <span>
                    <i class="fas fa-check"></i>
                    Sua opinião importa
                </span>

            </div>

        </div>

    </section>


    <div class="card votacao-opcao3-evento-card">

        <div class="votacao-opcao3-evento-header">

            <div class="votacao-opcao3-evento-identificacao">

                <div class="votacao-opcao3-evento-icon">
                    <i class="fas fa-vote-yea"></i>
                </div>

                <div>

                    <h2>
                        {{ $evento->titulo }}
                    </h2>

                    <div class="votacao-opcao3-periodo">

                        <i class="far fa-calendar-alt"></i>

                        Período:

                        {{ $evento->inicio->format('d/m/Y H:i') }}

                        até

                        {{ $evento->fim->format('d/m/Y H:i') }}

                    </div>

                    @if($evento->descricao)

                        <div class="votacao-opcao3-descricao">
                            {{ $evento->descricao }}
                        </div>

                    @endif

                </div>

            </div>


            <div class="votacao-opcao3-contador">

                <div class="votacao-opcao3-contador-topo">

                    <div class="votacao-opcao3-relogio">
                        <i class="far fa-clock"></i>
                    </div>

                    <div>

                        <span>
                            {{ $fimVotacao && $fimVotacao->greaterThan($agoraVotacao)
                                ? 'Faltam'
                                : 'Status' }}
                        </span>

                        <strong>
                            {{ $fimVotacao && $fimVotacao->greaterThan($agoraVotacao)
                                ? $diasRestantesVotacao . ' ' . ($diasRestantesVotacao == 1 ? 'dia' : 'dias')
                                : 'Encerrada' }}
                        </strong>

                        @if($fimVotacao && $fimVotacao->greaterThan($agoraVotacao))

                            <small>
                                para o encerramento
                            </small>

                        @endif

                    </div>

                    <div class="votacao-opcao3-encerramento">

                        <span>
                            Encerramento
                        </span>

                        <strong>
                            {{ $evento->fim->format('d/m/Y') }}
                        </strong>

                        <small>
                            às {{ $evento->fim->format('H:i') }}
                        </small>

                    </div>

                </div>


                @if($fimVotacao && $fimVotacao->greaterThan($agoraVotacao))

                    <div class="votacao-opcao3-progress">

                        <div class="votacao-opcao3-progress-bar"
                             style="width: {{ number_format($percentualVotacao, 2, '.', '') }}%;">
                        </div>

                    </div>

                    <div class="votacao-opcao3-progress-info">

                        <span>
                            Período da votação
                        </span>

                        <strong>
                            {{ number_format($percentualVotacao, 0) }}%
                        </strong>

                    </div>

                @endif

            </div>

        </div>


        <div class="card-body votacao-opcao3-body">

            <a href="{{ route('votacao.index') }}"
               class="btn btn-secondary votacao-opcao3-voltar">

                <i class="fas fa-arrow-left"></i>
                Voltar

            </a>


            @if(!$fimVotacao || !$fimVotacao->greaterThan($agoraVotacao))

                <div class="alert alert-warning votacao-opcao3-alert">

                    <i class="fas fa-lock mr-1"></i>

                    Esta votação está encerrada.

                </div>

            @else

                <div class="votacao-opcao3-alert">

                    <i class="fas fa-info-circle"></i>

                    <span>
                        Leia com atenção as informações do evento e escolha seu candidato.
                    </span>

                </div>

            @endif


            <form action="{{ route('votacao.store') }}"
                  method="POST"
                  id="form-voto">

                @csrf

                <input type="hidden"
                       name="evento_id"
                       value="{{ $evento->id }}">

                <input type="hidden"
                       name="candidato_id"
                       id="candidato_id"
                       value="">


                {{-- IDENTIFICAÇÃO --}}

                <div class="card card-primary card-outline mb-4 votacao-opcao3-identidade">

                    <div class="card-header">

                        <h5 class="mb-0">

                            <i class="fas fa-user-check"></i>

                            Confirmação de identidade

                        </h5>

                    </div>


                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>

                                        CPF

                                        <span class="text-danger">
                                            *
                                        </span>

                                    </label>

                                    <input type="text"
                                           name="cpf"
                                           id="cpf"
                                           class="form-control"
                                           maxlength="11"
                                           placeholder="00000000000"
                                           autocomplete="off"
                                           required>

                                    <small class="text-muted">
                                        Informe somente números.
                                    </small>

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>

                                        E-mail

                                        <small>
                                            (Opcional)
                                        </small>

                                    </label>

                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           placeholder="exemplo@dominio.com">

                                    <small class="text-muted">
                                        Será utilizado para envio do comprovante.
                                    </small>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- ESCOLHA DO VOTO --}}

                <div class="votacao-opcao3-section-title">

                    <i class="fas fa-users"></i>

                    <h3>
                        Escolha sua opção de voto
                    </h3>

                </div>


                <div class="row votacao-opcao3-candidatos">

                    @foreach($candidatos as $candidato)

                        <div class="col-md-4 mb-3">

                            <div class="card card-outline card-primary h-100 candidato-card votacao-opcao3-candidato"
                                 style="cursor:pointer;">

                                <div class="card-body">

                                    <label style="width:100%;cursor:pointer;">

                                        <input type="radio"
                                               class="candidato-radio"
                                               name="tipo_voto"
                                               value="CANDIDATO"
                                               data-candidato="{{ $candidato->id }}">

                                        <div class="votacao-opcao3-candidato-content">

                                            @if(!empty($candidato->foto))

                                                <img src="{{ asset(
                                                    'storage/'.$candidato->foto
                                                ) }}"
                                                     class="votacao-opcao3-candidato-foto"
                                                     alt="{{ $candidato->nome_exibicao }}">

                                            @else

                                                <img src="{{ asset('img/avatar.png') }}"
                                                     class="votacao-opcao3-candidato-foto"
                                                     alt="{{ $candidato->nome_exibicao }}">

                                            @endif

                                            <div class="votacao-opcao3-candidato-info">

                                                <h4>
                                                    {{ $candidato->nome_exibicao }}
                                                </h4>

                                                <span>
                                                    Candidato à votação
                                                </span>

                                                <button type="button"
                                                        class="btn votacao-opcao3-btn-votar">

                                                    <i class="fas fa-vote-yea"></i>
                                                    Votar

                                                </button>

                                            </div>

                                        </div>

                                    </label>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>


                {{-- VOTO NULO E BRANCO --}}

                <div class="votacao-opcao3-ou">
                    <span>ou</span>
                </div>


                <div class="row votacao-opcao3-outras-opcoes">

                    <div class="col-md-6 mb-3">

                        <div class="card card-outline card-secondary candidato-card votacao-opcao3-opcao"
                             style="cursor:pointer;">

                            <div class="card-body">

                                <label style="width:100%;cursor:pointer;">

                                    <input type="radio"
                                           class="tipo-voto candidato-radio"
                                           name="tipo_voto"
                                           value="BRANCO">

                                    <span class="votacao-opcao3-opcao-icon votacao-branco">
                                        <i class="fas fa-square"></i>
                                    </span>

                                    <strong>
                                        Voto em Branco
                                    </strong>

                                </label>

                            </div>

                        </div>

                    </div>


                    <div class="col-md-6 mb-3">

                        <div class="card card-outline card-danger candidato-card votacao-opcao3-opcao"
                             style="cursor:pointer;">

                            <div class="card-body">

                                <label style="width:100%;cursor:pointer;">

                                    <input type="radio"
                                           class="tipo-voto candidato-radio"
                                           name="tipo_voto"
                                           value="NULO">

                                    <span class="votacao-opcao3-opcao-icon votacao-nulo">
                                        <i class="fas fa-ban"></i>
                                    </span>

                                    <strong>
                                        Voto Nulo
                                    </strong>

                                </label>

                            </div>

                        </div>

                    </div>

                </div>


                <div class="text-center mt-2">

                    <button type="submit"
                            class="btn btn-success votacao-opcao3-confirmar">

                        <i class="fas fa-check"></i>

                        Confirmar meu voto

                    </button>

                </div>


            </form>

        </div>

    </div>

</div>

@stop


@section('css')

<style>

/* ==========================================================
   SIS20 — VOTAÇÃO
   OPÇÃO 3 — BANNER + ESTATÍSTICAS + CONTADOR
   ========================================================== */

.votacao-opcao3-page {
    padding-bottom: 18px;
}

.votacao-opcao3-hero {
    position: relative;
    min-height: 225px;
    margin-bottom: 12px;
    overflow: hidden;
    border-radius: 11px;
    background:
        url('{{ asset('assets/img/banner_votacao_urna_sis20.png') }}')
        center/cover no-repeat;
    box-shadow: 0 5px 20px rgba(15,23,42,.08);
}

.votacao-opcao3-hero-content {
    position: relative;
    z-index: 2;
    width: 55%;
    min-height: 225px;
    padding: 35px 40px;
    color: #fff;
    background: linear-gradient(
        90deg,
        rgba(3,24,43,.96) 0%,
        rgba(3,24,43,.86) 60%,
        rgba(3,24,43,.12) 100%
    );
}

.votacao-opcao3-hero h1 {
    margin: 0;
    font-size: 36px;
    line-height: 1.1;
    font-weight: 800;
}

.votacao-opcao3-hero p {
    margin: 7px 0 17px;
    color: rgba(255,255,255,.9);
    font-size: 17px;
}

.votacao-opcao3-hero-features {
    display: flex;
    align-items: center;
    gap: 22px;
}

.votacao-opcao3-hero-features span {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #fff;
    font-size: 11px;
    font-weight: 700;
}

.votacao-opcao3-hero-features i {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #16a34a;
    font-size: 12px;
}


/* EVENTO */

.votacao-opcao3-evento-card {
    margin: 0;
    border: 1px solid #dbe4ee;
    border-radius: 11px;
    box-shadow: 0 5px 20px rgba(15,23,42,.055);
    overflow: hidden;
}

.votacao-opcao3-evento-header {
    display: flex;
    align-items: stretch;
    justify-content: space-between;
    gap: 18px;
    padding: 14px 15px;
    border-bottom: 1px solid #e6edf4;
    background: #fff;
}

.votacao-opcao3-evento-identificacao {
    display: flex;
    align-items: flex-start;
    gap: 11px;
    min-width: 0;
    padding-top: 4px;
}

.votacao-opcao3-evento-icon {
    width: 51px;
    height: 51px;
    flex: 0 0 51px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 20px;
}

.votacao-opcao3-evento-identificacao h2 {
    margin: 1px 0 4px;
    color: #172554;
    font-size: 25px;
    line-height: 1.15;
    font-weight: 800;
}

.votacao-opcao3-periodo {
    color: #64748b;
    font-size: 12px;
}

.votacao-opcao3-periodo i {
    margin-right: 4px;
    color: #64748b;
}

.votacao-opcao3-descricao {
    margin-top: 7px;
    color: #475569;
    font-size: 11px;
}

.votacao-opcao3-contador {
    width: 420px;
    flex: 0 0 420px;
    padding: 11px 13px 9px;
    border: 1px solid #dbe7f2;
    border-radius: 9px;
    background: #fbfdff;
    box-shadow: 0 3px 10px rgba(15,23,42,.035);
}

.votacao-opcao3-contador-topo {
    display: flex;
    align-items: center;
    gap: 9px;
}

.votacao-opcao3-relogio {
    width: 47px;
    height: 47px;
    flex: 0 0 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #0d6efd;
    font-size: 27px;
}

.votacao-opcao3-contador-topo > div:nth-child(2) {
    min-width: 120px;
}

.votacao-opcao3-contador span,
.votacao-opcao3-encerramento span {
    display: block;
    color: #64748b;
    font-size: 10px;
    font-weight: 600;
}

.votacao-opcao3-contador strong {
    display: block;
    color: #173b68;
    font-size: 22px;
    line-height: 1.1;
    font-weight: 800;
}

.votacao-opcao3-contador small,
.votacao-opcao3-encerramento small {
    display: block;
    color: #64748b;
    font-size: 9.5px;
}

.votacao-opcao3-encerramento {
    margin-left: auto;
    padding-left: 12px;
    border-left: 1px solid #dbe4ee;
}

.votacao-opcao3-encerramento strong {
    margin-top: 2px;
    color: #334155;
    font-size: 12px;
}

.votacao-opcao3-progress {
    height: 7px;
    margin-top: 9px;
    overflow: hidden;
    border-radius: 999px;
    background: #dfe6ed;
}

.votacao-opcao3-progress-bar {
    height: 100%;
    border-radius: inherit;
    background: #0d6efd;
    transition: width .25s ease;
}

.votacao-opcao3-progress-info {
    display: flex;
    justify-content: space-between;
    margin-top: 3px;
    color: #64748b;
    font-size: 9px;
}

.votacao-opcao3-progress-info strong {
    color: #0d6efd;
    font-size: 9px;
}


/* BODY */

.votacao-opcao3-body {
    padding: 10px 14px 14px;
}

.votacao-opcao3-voltar {
    min-height: 35px;
    padding: 7px 13px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.votacao-opcao3-alert {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 9px 0 10px;
    padding: 8px 10px;
    border: 1px solid #b9def6;
    border-radius: 6px;
    background: #e9f6ff;
    color: #1769aa;
    font-size: 11.5px;
}

.votacao-opcao3-alert i {
    color: #0d6efd;
}

.votacao-opcao3-alert.alert-warning {
    border-color: #ffe69c;
    background: #fff8df;
    color: #856404;
}

.votacao-opcao3-alert.alert-warning i {
    color: #d97706;
}


/* IDENTIDADE */

.votacao-opcao3-identidade {
    margin-bottom: 14px !important;
    border-color: #8fc7ff !important;
}

.votacao-opcao3-identidade .card-header {
    min-height: 43px;
    padding: 9px 12px;
    background: linear-gradient(90deg,#eef7ff,#fff);
    border-bottom: 1px solid #d7e9fb;
}

.votacao-opcao3-identidade .card-header h5 {
    color: #173b68;
    font-size: 14px;
    font-weight: 700;
}

.votacao-opcao3-identidade .card-header i {
    margin-right: 5px;
    color: #0d6efd;
}

.votacao-opcao3-identidade .card-body {
    padding: 10px 12px 4px;
}

.votacao-opcao3-identidade .form-group {
    margin-bottom: 9px;
}

.votacao-opcao3-identidade label {
    margin-bottom: 4px;
    color: #334155;
    font-size: 11.5px;
    font-weight: 700;
}

.votacao-opcao3-identidade .form-control {
    height: 37px;
    border-radius: 6px;
    border-color: #cbd7e3;
    font-size: 12px;
}

.votacao-opcao3-identidade small {
    font-size: 10px;
}


/* SEÇÃO CANDIDATOS */

.votacao-opcao3-section-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 5px 0 8px;
}

.votacao-opcao3-section-title i {
    color: #0d6efd;
    font-size: 17px;
}

.votacao-opcao3-section-title h3 {
    margin: 0;
    color: #172554;
    font-size: 17px;
    font-weight: 800;
}


/* CANDIDATOS */

.votacao-opcao3-candidatos {
    margin-bottom: 1px;
}

.votacao-opcao3-candidato {
    border-color: #dbe4ee !important;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(15,23,42,.035);
    transition: .15s ease;
}

.votacao-opcao3-candidato:hover {
    transform: translateY(-1px);
    border-color: #9fc8ef !important;
    box-shadow: 0 5px 13px rgba(15,23,42,.07);
}

.votacao-opcao3-candidato .card-body {
    padding: 9px;
}

.votacao-opcao3-candidato label {
    margin: 0;
}

.votacao-opcao3-candidato input,
.votacao-opcao3-opcao input {
    position: absolute;
    opacity: 0;
    pointer-events: none;
}

.votacao-opcao3-candidato-content {
    display: flex;
    align-items: center;
    gap: 10px;
}

.votacao-opcao3-candidato-foto {
    width: 90px;
    height: 90px;
    flex: 0 0 90px;
    object-fit: cover;
    border-radius: 8px;
    border: 1px solid #e2e8f0;
}

.votacao-opcao3-candidato-info {
    min-width: 0;
    flex: 1;
}

.votacao-opcao3-candidato-info h4 {
    margin: 0 0 2px;
    color: #172554;
    font-size: 14px;
    line-height: 1.2;
    font-weight: 800;
}

.votacao-opcao3-candidato-info span {
    display: block;
    margin-bottom: 8px;
    color: #64748b;
    font-size: 10.5px;
}

.votacao-opcao3-btn-votar {
    width: 100%;
    min-height: 32px;
    padding: 6px 10px;
    border: 0;
    border-radius: 5px;
    background: #16a34a;
    color: #fff !important;
    font-size: 11px;
    font-weight: 700;
}

.votacao-opcao3-btn-votar:hover {
    background: #15803d;
}

.votacao-opcao3-candidato.border-success {
    border: 2px solid #16a34a !important;
    background: #f3fcf6;
}


/* OUTRAS OPÇÕES */

.votacao-opcao3-ou {
    display: flex;
    align-items: center;
    gap: 10px;
    margin: 2px 0 3px;
    color: #64748b;
    font-size: 11px;
    font-weight: 700;
    text-align: center;
}

.votacao-opcao3-ou::before,
.votacao-opcao3-ou::after {
    content: "";
    height: 1px;
    flex: 1;
    background: #e2e8f0;
}

.votacao-opcao3-outras-opcoes {
    margin-bottom: 2px;
}

.votacao-opcao3-opcao {
    margin-bottom: 0;
    border-radius: 7px;
    transition: .15s ease;
}

.votacao-opcao3-opcao .card-body {
    padding: 9px 12px;
}

.votacao-opcao3-opcao label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    margin: 0;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.votacao-opcao3-opcao.border-success {
    border: 2px solid #16a34a !important;
    background: #f3fcf6;
}

.votacao-opcao3-opcao-icon {
    width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    font-size: 11px;
}

.votacao-branco {
    background: #eef2f7;
    color: #64748b;
}

.votacao-nulo {
    background: #ffe9eb;
    color: #dc2626;
}


/* CONFIRMAR */

.votacao-opcao3-confirmar {
    min-width: 230px;
    min-height: 38px;
    padding: 8px 18px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.votacao-opcao3-confirmar i {
    margin-right: 5px;
}


/* ALERTAS ORIGINAIS */

.votacao-opcao3-page + .alert,
.votacao-opcao3-page ~ .alert {
    font-size: 12px;
}


/* ==========================================================
   TABLET
   ========================================================== */

@media (max-width: 1100px) {

    .votacao-opcao3-evento-header {
        flex-direction: column;
    }

    .votacao-opcao3-contador {
        width: 100%;
        flex-basis: auto;
    }

    .votacao-opcao3-hero-content {
        width: 65%;
    }

}


/* ==========================================================
   MOBILE
   ========================================================== */

@media (max-width: 767.98px) {

    .votacao-opcao3-page {
        padding-bottom: 10px;
    }

    .votacao-opcao3-hero {
        min-height: 190px;
        border-radius: 8px;
    }

    .votacao-opcao3-hero-content {
        width: 100%;
        min-height: 190px;
        padding: 27px 20px;
        background: linear-gradient(
            90deg,
            rgba(3,24,43,.94) 0%,
            rgba(3,24,43,.76) 100%
        );
    }

    .votacao-opcao3-hero h1 {
        font-size: 29px;
    }

    .votacao-opcao3-hero p {
        font-size: 13px;
        margin-bottom: 13px;
    }

    .votacao-opcao3-hero-features {
        flex-wrap: wrap;
        gap: 7px 12px;
    }

    .votacao-opcao3-hero-features span {
        font-size: 9.5px;
    }

    .votacao-opcao3-hero-features i {
        width: 23px;
        height: 23px;
        font-size: 9px;
    }

    .votacao-opcao3-evento-header {
        padding: 10px;
        gap: 9px;
    }

    .votacao-opcao3-evento-identificacao {
        gap: 8px;
    }

    .votacao-opcao3-evento-icon {
        width: 41px;
        height: 41px;
        flex-basis: 41px;
        font-size: 16px;
    }

    .votacao-opcao3-evento-identificacao h2 {
        font-size: 19px;
    }

    .votacao-opcao3-periodo {
        font-size: 10px;
    }

    .votacao-opcao3-descricao {
        font-size: 9.5px;
    }

    .votacao-opcao3-contador {
        padding: 9px;
    }

    .votacao-opcao3-relogio {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
        font-size: 21px;
    }

    .votacao-opcao3-contador strong {
        font-size: 18px;
    }

    .votacao-opcao3-encerramento {
        padding-left: 8px;
    }

    .votacao-opcao3-body {
        padding: 8px;
    }

    .votacao-opcao3-candidato .card-body {
        padding: 8px;
    }

    .votacao-opcao3-candidato-foto {
        width: 72px;
        height: 72px;
        flex-basis: 72px;
    }

    .votacao-opcao3-candidato-info h4 {
        font-size: 12px;
    }

    .votacao-opcao3-candidato-info span {
        font-size: 9.5px;
        margin-bottom: 5px;
    }

    .votacao-opcao3-confirmar {
        width: 100%;
    }

}


/* ==========================================================
   MOBILE PEQUENO
   ========================================================== */

@media (max-width: 400px) {

    .votacao-opcao3-hero h1 {
        font-size: 25px;
    }

    .votacao-opcao3-hero-features span:nth-child(2) {
        display: none;
    }

    .votacao-opcao3-evento-identificacao h2 {
        font-size: 17px;
    }

    .votacao-opcao3-contador-topo {
        gap: 6px;
    }

    .votacao-opcao3-contador-topo > div:nth-child(2) {
        min-width: 90px;
    }

}

</style>

@stop
@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

document.addEventListener('DOMContentLoaded', function(){


    const formulario = document.getElementById('form-voto');

    const cpf = document.getElementById('cpf');

    const campoCandidato = document.getElementById('candidato_id');

    let enviandoVoto = false;



    // =====================================
    // ALERTAS
    // =====================================


    @if(session('success'))

        Swal.fire({

            icon:'success',

            title:'Sucesso',

            text:"{{ session('success') }}"

        });

    @endif



    @if(session('error'))

        Swal.fire({

            icon:'error',

            title:'Atenção',

            text:"{{ session('error') }}"

        });

    @endif





    // =====================================
    // CPF SOMENTE NÚMEROS
    // =====================================


    if(cpf){

        cpf.addEventListener('input', function(){

            this.value = this.value
                .replace(/\D/g,'')
                .substring(0,11);

        });

    }





    // =====================================
    // CONTROLE DO TIPO DE VOTO
    // =====================================


    document
    .querySelectorAll('input[name="tipo_voto"]')
    .forEach(function(radio){


        radio.addEventListener('change', function(){



            // candidato selecionado

            if(this.value === 'CANDIDATO'){


                if(campoCandidato){


                    campoCandidato.value =
                        this.dataset.candidato;


                }


            }



            // nulo ou branco

            else {


                if(campoCandidato){


                    campoCandidato.value = '';

                }


            }



        });


    });







    // =====================================
    // CLIQUE NOS CARDS
    // =====================================


    document
    .querySelectorAll('.candidato-card')
    .forEach(function(card){



        card.addEventListener('click', function(){



            let radio =
                this.querySelector(
                    'input[type="radio"]'
                );



            if(radio){



                radio.checked = true;



                radio.dispatchEvent(
                    new Event('change')
                );


            }





            document
            .querySelectorAll('.candidato-card')
            .forEach(function(item){


                item.classList.remove(
                    'border-success'
                );


            });





            this.classList.add(
                'border-success'
            );



        });


    });









    // =====================================
    // ENVIO DO VOTO
    // =====================================


    if(formulario){



        formulario.addEventListener(
        'submit',
        function(e){



            e.preventDefault();





            if(enviandoVoto){

                return false;

            }







            // ===============================
            // VALIDA TIPO DE VOTO
            // ===============================


            let votoSelecionado =
                document.querySelector(
                    'input[name="tipo_voto"]:checked'
                );





            if(!votoSelecionado){



                Swal.fire({

                    icon:'warning',

                    title:'Selecione seu voto',

                    text:
                    'Escolha um candidato, voto nulo ou voto em branco.'

                });


                return false;


            }








            // ===============================
            // VALIDA CANDIDATO
            // ===============================


            if(
                votoSelecionado.value === 'CANDIDATO'
            ){



                if(
                    !campoCandidato ||
                    campoCandidato.value === ''
                ){


                    Swal.fire({

                        icon:'warning',

                        title:'Selecione o candidato',

                        text:
                        'Escolha um candidato antes de confirmar o voto.'

                    });


                    return false;


                }


            }








            // ===============================
            // CPF
            // ===============================


            if(cpf){



                cpf.value =
                    cpf.value.replace(/\D/g,'');




                if(cpf.value.length !== 11){



                    Swal.fire({

                        icon:'warning',

                        title:'CPF inválido',

                        text:
                        'Informe um CPF válido com 11 números.'

                    });



                    return false;


                }


            }








            // ===============================
            // CONFIRMAÇÃO
            // ===============================


            Swal.fire({


                title:'Confirmar voto?',


                text:
                'Após confirmar não será possível alterar seu voto.',


                icon:'warning',


                showCancelButton:true,


                confirmButtonText:
                'Sim, confirmar',


                cancelButtonText:
                'Cancelar',


                reverseButtons:true



            })


            .then(function(resultado){



                if(resultado.isConfirmed){



                    enviandoVoto = true;





                    const botao =
                    formulario.querySelector(
                        'button[type="submit"]'
                    );





                    if(botao){


                        botao.disabled = true;


                        botao.innerHTML =

                        '<i class="fas fa-spinner fa-spin"></i> Registrando voto...';


                    }






                    formulario.submit();



                }



            });




        });


    }



});


</script>

@stop 