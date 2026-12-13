@extends('adminlte::page')

@section('title', 'Plantão dos Analistas de Suporte')

@section('css')
<style>
/* =========================================================
   SIS20 — Plantão dos Analistas de Suporte
   Estilo local da view: não depende de CSS externo.
   Escopo exclusivo das classes .pa-
   ========================================================= */

.content-wrapper {
    background: #f4f6f9;
}

.content-header {
    padding: 15px 1.5rem 8px;
}

.content {
    padding: 0 1.5rem 1.5rem;
}

.pa-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    margin-bottom: 18px;
}

.pa-title {
    display: flex;
    align-items: center;
    gap: 14px;
    min-width: 0;
}

.pa-title-icon {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 48px;
    width: 48px;
    height: 48px;
    border-radius: 12px;
    background: #e7f1ff;
    color: #007bff;
    font-size: 21px;
}

.pa-title h1 {
    margin: 0;
    color: #173b61;
    font-size: 23px;
    font-weight: 700;
    line-height: 1.25;
}

.pa-title p {
    margin: 4px 0 0;
    color: #718096;
    font-size: 13px;
}

.pa-back {
    flex: 0 0 auto;
    border-radius: 6px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 600;
}

.pa-date-card,
.pa-card {
    overflow: hidden;
    border: 1px solid #dce5ef;
    border-radius: 11px;
    box-shadow: 0 3px 12px rgba(31, 58, 85, .055);
}

.pa-date-card {
    margin-bottom: 16px;
}

.pa-date-card .card-body {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    min-height: 76px;
    padding: 13px 16px;
}

.pa-date-nav {
    display: flex;
    align-items: flex-end;
    gap: 9px;
    flex-wrap: wrap;
}

.pa-date-arrow {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 38px;
    height: 38px;
    border: 1px solid #d8e2ed;
    border-radius: 7px;
    background: #fff;
    color: #1769aa;
    text-decoration: none !important;
    transition: background .15s ease, border-color .15s ease;
}

.pa-date-arrow:hover {
    background: #edf5ff;
    border-color: #9fc7f5;
    color: #0056b3;
}

.pa-date-form {
    display: flex;
    flex-direction: column;
    gap: 4px;
}

.pa-date-form label {
    margin: 0;
    color: #64748b;
    font-size: 10px;
    font-weight: 700;
}

.pa-date-form input {
    width: 145px;
    height: 38px;
    padding: 6px 9px;
    border: 1px solid #d8e2ed;
    border-radius: 7px;
    color: #334155;
    background: #fff;
    font-size: 12px;
}

.pa-today {
    height: 38px;
    border-radius: 7px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 700;
}

.pa-date-label {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    padding-right: 10px;
    text-align: right;
}

.pa-date-label small {
    color: #8796a8;
    font-size: 11px;
}

.pa-date-label strong {
    color: #173b61;
    font-size: 17px;
    font-weight: 700;
}

.pa-summary-row {
    margin-right: -8px;
    margin-left: -8px;
    margin-bottom: 4px;
}

.pa-summary-row > [class*="col-"] {
    padding-right: 8px;
    padding-left: 8px;
    margin-bottom: 12px;
}

.pa-summary {
    display: flex;
    align-items: center;
    gap: 13px;
    min-height: 82px;
    padding: 13px 15px;
    border: 1px solid #dce5ef;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(31, 58, 85, .045);
}

.pa-summary .icon,
.pa-card-head > span {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 46px;
    width: 46px;
    height: 46px;
    border-radius: 10px;
    font-size: 19px;
}

.pa-summary .icon.day,
.pa-card-head.day > span {
    color: #d88900;
    background: #fff0c9;
}

.pa-summary .icon.night,
.pa-card-head.night > span {
    color: #315f99;
    background: #e7edf7;
}

.pa-summary .icon.h40,
.pa-card-head.h40 > span {
    color: #198754;
    background: #e1f4e9;
}

.pa-summary > div {
    display: flex;
    flex-direction: column;
    min-width: 0;
}

.pa-summary small {
    color: #52677f;
    font-size: 11px;
    font-weight: 700;
}

.pa-summary strong {
    margin-top: 1px;
    color: #173b61;
    font-size: 23px;
    font-weight: 800;
    line-height: 1.15;
}

.pa-summary em {
    margin-top: 2px;
    color: #8493a5;
    font-size: 10px;
    font-style: normal;
}

.pa-card {
    margin-bottom: 15px;
    background: #fff;
}

.pa-card .pa-list {
    padding-right: 14px;
    padding-left: 14px;
}

.pa-card-head {
    display: flex;
    align-items: center;
    gap: 11px;
    min-height: 62px;
    padding: 10px 14px;
    border-bottom: 1px solid #e5ebf2;
}

.pa-card-head.day {
    background: #fffaf0;
}

.pa-card-head.night {
    background: #f3f6fb;
}

.pa-card-head.h40 {
    background: #f1faf4;
}

.pa-card-head > span {
    flex-basis: 38px;
    width: 38px;
    height: 38px;
    font-size: 16px;
}

.pa-card-head > div {
    min-width: 0;
    flex: 1;
}

.pa-card-head h3 {
    margin: 0;
    color: #173b61;
    font-size: 13px;
    font-weight: 700;
    line-height: 1.3;
}

.pa-card-head p {
    margin: 3px 0 0;
    color: #8493a5;
    font-size: 10px;
}

.pa-card-head b {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 29px;
    height: 29px;
    padding: 0 7px;
    border: 1px solid #dce5ef;
    border-radius: 20px;
    background: #fff;
    color: #315f99;
    font-size: 11px;
}

.pa-list {
    padding: 0 14px;
}

.pa-empty {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 9px;
    min-height: 90px;
    padding: 18px;
    color: #8493a5;
    font-size: 12px;
    text-align: center;
}

.pa-empty i {
    color: #9aabbc;
    font-size: 17px;
}

/* Compatibilidade com os elementos da partial analista.blade.php */
.pa-list > * {
    min-width: 0;
}

.pa-list .pa-analista,
.pa-list .pa-person,
.pa-list .pa-item,
.pa-list .pa-profissional {
    display: flex;
    align-items: center;
    gap: 12px;
    min-height: 82px;
    padding: 12px 0;
    border-bottom: 1px solid #edf1f5;
}

.pa-list > *:last-child {
    border-bottom: 0;
}

/* Estrutura real da partial analista.blade.php */
.pa-person {
    width: 100%;
}

.pa-person .pa-avatar {
    flex: 0 0 40px;
    width: 40px;
    height: 40px;
}

.pa-person-main {
    display: flex;
    flex: 1 1 auto;
    flex-direction: column;
    justify-content: center;
    min-width: 0;
    gap: 5px;
}

.pa-person-main > strong {
    display: block;
    overflow: hidden;
    color: #173b61;
    font-size: 12px;
    font-weight: 700;
    line-height: 1.35;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.pa-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px 10px;
    color: #7b8da2;
    font-size: 10px;
    line-height: 1.4;
}

.pa-meta span {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    white-space: nowrap;
}

.pa-meta i {
    color: #8498ad;
    font-size: 10px;
}

.pa-meta .coverage {
    color: #b7791f;
    font-weight: 700;
}

.pa-substitute {
    display: block;
    color: #9a6b20;
    font-size: 10px;
}

.pa-contact {
    display: flex;
    flex: 0 0 125px;
    flex-direction: column;
    align-items: flex-end;
    justify-content: center;
    gap: 3px;
    margin-left: auto;
    text-align: right;
}

.pa-contact small {
    color: #91a0b1;
    font-size: 9px;
    font-weight: 700;
    letter-spacing: .25px;
    line-height: 1.2;
    text-transform: uppercase;
}

.pa-contact a,
.pa-contact > span {
    display: inline-flex;
    align-items: center;
    justify-content: flex-end;
    gap: 5px;
    color: #0069c7;
    font-size: 11px;
    font-weight: 700;
    line-height: 1.35;
    text-decoration: none;
    white-space: nowrap;
}

.pa-contact a:hover {
    color: #004f99;
    text-decoration: underline;
}

.pa-contact > span {
    color: #8796a8;
    font-weight: 500;
}

.pa-contact i {
    font-size: 11px;
}

.pa-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: #e8f3fb;
    color: #1874a5;
}

.pa-avatar .pa-avatar-foto {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: inherit;
}

.pa-list-40h {
    padding-top: 2px;
    padding-bottom: 2px;
}

@media (min-width: 1200px) {
    .pa-card .pa-list {
        min-height: 88px;
    }
}

@media (max-width: 991.98px) {
    .content-header {
        padding-right: 1rem;
        padding-left: 1rem;
    }

    .content {
        padding-right: 1rem;
        padding-left: 1rem;
    }

    .pa-title h1 {
        font-size: 20px;
    }

    .pa-date-card .card-body {
        align-items: flex-start;
    }
}

@media (max-width: 767.98px) {
    .pa-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .pa-back {
        align-self: flex-start;
    }

    .pa-title-icon {
        flex-basis: 42px;
        width: 42px;
        height: 42px;
    }

    .pa-title h1 {
        font-size: 18px;
    }

    .pa-date-card .card-body {
        flex-direction: column;
        align-items: stretch;
        gap: 12px;
    }

    .pa-date-nav {
        align-items: flex-end;
    }

    .pa-date-label {
        align-items: flex-start;
        padding: 0;
        text-align: left;
    }

    .pa-summary {
        min-height: 72px;
    }
}

@media (max-width: 575.98px) {
    .pa-person {
        flex-wrap: wrap;
        gap: 8px 10px;
    }

    .pa-person-main {
        flex: 1 1 calc(100% - 55px);
    }

    .pa-contact {
        flex: 1 1 100%;
        align-items: flex-start;
        margin-left: 50px;
        text-align: left;
    }

    .pa-contact a,
    .pa-contact > span {
        justify-content: flex-start;
    }
}

@media (max-width: 420px) {
    .pa-date-nav {
        gap: 6px;
    }

    .pa-date-arrow {
        width: 34px;
        height: 36px;
    }

    .pa-date-form input {
        width: 132px;
    }

    .pa-today {
        padding-right: 9px;
        padding-left: 9px;
    }

    .pa-title p {
        font-size: 11px;
    }
}

@media print {
    .pa-back,
    .pa-date-nav {
        display: none !important;
    }

    .pa-card,
    .pa-summary,
    .pa-date-card {
        box-shadow: none !important;
        break-inside: avoid;
    }

    .content-wrapper {
        background: #fff !important;
    }
}
</style>
@stop

@php
    $anterior = $data->subDay();
    $proximo = $data->addDay();
@endphp

@section('content_header')
<div class="pa-header">
    <div class="pa-title">
        <span class="pa-title-icon"><i class="fas fa-headset"></i></span>
        <div>
            <h1>Plantão dos Analistas de Suporte</h1>
            <p>Analistas disponíveis e telefone de contato</p>
        </div>
    </div>

    <a href="{{ route('home') }}" class="btn btn-light border pa-back">
        <i class="fas fa-arrow-left mr-1"></i>
        Voltar ao Dashboard
    </a>
</div>
@stop

@section('content')
<div class="card pa-date-card">
    <div class="card-body">
        <div class="pa-date-nav">
            <a href="{{ route('plantao-analistas.index', ['data'=>$anterior->toDateString()]) }}" class="pa-date-arrow" aria-label="Dia anterior">
                <i class="fas fa-chevron-left"></i>
            </a>

            <form method="GET" action="{{ route('plantao-analistas.index') }}" class="pa-date-form">
                <label for="pa-data-plantao">Data do plantão</label>
                <input id="pa-data-plantao" type="date" name="data" value="{{ $data->toDateString() }}" onchange="this.form.submit()">
            </form>

            <a href="{{ route('plantao-analistas.index', ['data'=>$proximo->toDateString()]) }}" class="pa-date-arrow" aria-label="Próximo dia">
                <i class="fas fa-chevron-right"></i>
            </a>

            <a href="{{ route('plantao-analistas.index') }}" class="btn btn-outline-primary pa-today">Hoje</a>
        </div>

        <div class="pa-date-label">
            <small>{{ ucfirst($data->locale('pt_BR')->dayName) }}</small>
            <strong>{{ $data->format('d/m/Y') }}</strong>
        </div>
    </div>
</div>

<div class="row pa-summary-row">
    <div class="col-lg-4">
        <div class="pa-summary">
            <span class="icon day"><i class="fas fa-sun"></i></span>
            <div><small>12x36 Diurno</small><strong>{{ $diurno->count() }}</strong><em>07:00 às 19:00</em></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="pa-summary">
            <span class="icon night"><i class="fas fa-moon"></i></span>
            <div><small>12x36 Noturno</small><strong>{{ $noturno->count() }}</strong><em>19:00 às 07:00</em></div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="pa-summary">
            <span class="icon h40"><i class="fas fa-business-time"></i></span>
            <div><small>Jornada 40h</small><strong>{{ $quarentaHoras->count() }}</strong><em>Em trabalho no dia</em></div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-xl-6">
        <div class="card pa-card">
            <div class="pa-card-head day">
                <span><i class="fas fa-sun"></i></span>
                <div><h3>12x36 · Diurno</h3><p>07:00 às 19:00</p></div>
                <b>{{ $diurno->count() }}</b>
            </div>
            <div class="pa-list">
                @forelse($diurno as $pessoa)
                    @include('escala.plantao-analistas.partials.analista', ['pessoa'=>$pessoa, 'tipo'=>'12x36'])
                @empty
                    <div class="pa-empty"><i class="fas fa-user-clock"></i><span>Nenhum analista em plantão diurno nesta data.</span></div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-xl-6">
        <div class="card pa-card">
            <div class="pa-card-head night">
                <span><i class="fas fa-moon"></i></span>
                <div><h3>12x36 · Noturno</h3><p>19:00 às 07:00</p></div>
                <b>{{ $noturno->count() }}</b>
            </div>
            <div class="pa-list">
                @forelse($noturno as $pessoa)
                    @include('escala.plantao-analistas.partials.analista', ['pessoa'=>$pessoa, 'tipo'=>'12x36'])
                @empty
                    <div class="pa-empty"><i class="fas fa-user-clock"></i><span>Nenhum analista em plantão noturno nesta data.</span></div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<div class="card pa-card">
    <div class="pa-card-head h40">
        <span><i class="fas fa-business-time"></i></span>
        <div><h3>Analistas · Jornada 40h</h3><p>Somente quem está em trabalho na data selecionada</p></div>
        <b>{{ $quarentaHoras->count() }}</b>
    </div>
    <div class="pa-list pa-list-40h">
        @forelse($quarentaHoras as $pessoa)
            @include('escala.plantao-analistas.partials.analista', ['pessoa'=>$pessoa, 'tipo'=>'40h'])
        @empty
            <div class="pa-empty"><i class="fas fa-calendar-times"></i><span>Nenhum analista 40h em trabalho nesta data.</span></div>
        @endforelse
    </div>
</div>
@stop
