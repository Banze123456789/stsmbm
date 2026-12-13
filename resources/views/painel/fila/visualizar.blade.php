@extends('adminlte::page')

@section('title', 'Visualizar Fila de Atendimento')

@section('content_header')

<div class="fila-header">

    <div class="fila-title">

        <div class="fila-title-icon">
            <i class="fas fa-users"></i>
        </div>

        <div>
            <h1>Visualizar Fila de Atendimento</h1>

            <span>
                Acompanhamento dos pacientes aguardando atendimento
            </span>
        </div>

    </div>

 <a href="{{ url('/painel-central') }}" class="btn btn-default btn-sm">
    <i class="fas fa-arrow-left mr-1"></i> Voltar
</a>

</div>

@stop


@section('content')

@php
    $filasDashboard = collect($filas ?? []);

    $totalFilaDashboard = $filasDashboard->count();

    $totalChamadosDashboard = $filasDashboard->filter(function ($fila) {
        return !empty($fila->chamado_em);
    })->count();

    $totalAguardandoDashboard = $totalFilaDashboard - $totalChamadosDashboard;

    $totalFilasDashboard = $filasDashboard->pluck('fila')
        ->filter(function ($fila) {
            return trim((string) $fila) !== '';
        })
        ->unique()
        ->count();
@endphp

<div class="container-fluid fila-page">


    {{-- SELEÇÃO DO SETOR --}}

    <div class="fila-config-card">

        <div class="fila-card-header">

            <div class="fila-card-title">

                <span class="fila-card-icon">
                    <i class="fas fa-building"></i>
                </span>

                <div>
                    <strong>Selecionar Setor</strong>

                    <small>
                        Escolha o setor para visualizar a fila
                    </small>
                </div>

            </div>

        </div>


        <div class="fila-card-body">

            <form method="GET" action="{{ route('filavisualizar') }}">

                <div class="fila-select-wrapper">

                    <label for="setor_id">
                        Setor
                    </label>

                    <select
                        name="setor_id"
                        id="setor_id"
                        class="form-control fila-select"
                        onchange="this.form.submit()">

                        <option value="">
                            -- Selecione o setor --
                        </option>

                        @foreach($setores as $setor)

                            <option
                                value="{{ $setor->id }}"
                                {{ isset($setorId) && $setorId == $setor->id ? 'selected' : '' }}>

                                {{ $setor->setor ?? $setor->nome }}

                            </option>

                        @endforeach

                    </select>

                </div>

            </form>

        </div>

    </div>



    {{-- FILA --}}

    @if(!empty($setorId))

        <div class="fila-dashboard">

            <div class="fila-kpi kpi-total">
                <div class="fila-kpi-icon">
                    <i class="fas fa-users"></i>
                </div>
                <div class="fila-kpi-content">
                    <span>Pacientes na fila</span>
                    <strong id="kpi-total-fila">{{ $totalFilaDashboard }}</strong>
                    <small>aguardando atendimento</small>
                </div>
            </div>

            <div class="fila-kpi kpi-aguardando">
                <div class="fila-kpi-icon">
                    <i class="fas fa-hourglass-half"></i>
                </div>
                <div class="fila-kpi-content">
                    <span>Aguardando</span>
                    <strong id="kpi-aguardando">{{ $totalAguardandoDashboard }}</strong>
                    <small>sem chamada registrada</small>
                </div>
            </div>

            <div class="fila-kpi kpi-chamados">
                <div class="fila-kpi-icon">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="fila-kpi-content">
                    <span>Chamados</span>
                    <strong id="kpi-chamados">{{ $totalChamadosDashboard }}</strong>
                    <small>com chamada registrada</small>
                </div>
            </div>

            <div class="fila-kpi kpi-filas">
                <div class="fila-kpi-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="fila-kpi-content">
                    <span>Filas</span>
                    <strong id="kpi-filas">{{ $totalFilasDashboard }}</strong>
                    <small>filas disponíveis no setor</small>
                </div>
            </div>

        </div>

        <div class="fila-config-card fila-atendimento-card">


            {{-- CABEÇALHO DA FILA --}}

            <div class="fila-card-header fila-atendimento-header">

                <div class="fila-card-title">

                    <span class="fila-card-icon fila-card-icon-primary">
                        <i class="fas fa-list"></i>
                    </span>

                    <div>

                        <strong>
                            Pacientes aguardando atendimento
                        </strong>

                        <small>
                            Fila atual do setor selecionado
                        </small>

                    </div>

                </div>


                <span class="fila-total" id="total-pacientes">
                    {{ count($filas) }} paciente(s)
                </span>

            </div>



            <div class="fila-card-body fila-list-body">

                <div id="lista-fila">

                    @foreach($filas as $fila)

                        <div class="fila-item {{ $fila->chamado_em ? 'chamado' : '' }}">

                            <div class="fila-item-info">


                                <div class="fila-paciente">

                                    <span class="fila-paciente-icon">
                                        <i class="fas fa-user"></i>
                                    </span>

                                    <span class="fila-paciente-nome">
                                        {{ $fila->paciente }}
                                    </span>

                                </div>


                                <div class="fila-item-meta">

                                    <span>
                                        <i class="fas fa-layer-group"></i>

                                        Fila:

                                        <strong
                                            style="{{ $fila->cor ? 'color:' . $fila->cor : '' }}">

                                            {{ $fila->fila }}

                                        </strong>

                                    </span>


                                    <span>
                                        <i class="far fa-clock"></i>

                                        Entrada:

                                        <strong class="data-br">
                                            {{ $fila->entrada_em }}
                                        </strong>

                                    </span>


                                    <span>
                                        <i class="fas fa-phone-alt"></i>

                                        Última chamada:

                                        <strong class="data-br text-danger">
                                            {{ $fila->chamado_em ?? 'Nunca chamado' }}
                                        </strong>

                                    </span>

                                </div>

                            </div>


                            <div class="fila-item-status">

                                <span class="fila-status
                                    {{ $fila->chamado_em
                                        ? 'fila-status-chamado'
                                        : 'fila-status-aguardando' }}">

                                    <span class="fila-status-dot"></span>

                                    {{ $fila->chamado_em
                                        ? 'CHAMADO'
                                        : 'AGUARDANDO' }}

                                </span>

                            </div>

                        </div>

                    @endforeach

                </div>

            </div>

        </div>

    @endif

</div>

@stop



@section('css')

<style>

/* =========================================================
   BASE
========================================================= */

.content-wrapper {
    background: #f4f8fc !important;
}

.content-header {
    padding: 12px 20px 6px !important;
}

.fila-page {
    padding: 3px 20px 25px;
}


/* =========================================================
   CABEÇALHO
========================================================= */

.fila-header {
    width: 100%;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.fila-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.fila-title-icon {
    width: 48px;
    height: 48px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #087ff0;
    color: #fff;
    font-size: 21px;
    box-shadow: 0 3px 8px rgba(0,123,255,.14);
}

.fila-title h1 {
    margin: 0;
    color: #102e59;
    font-size: 22px;
    font-weight: 700;
    line-height: 1.15;
}

.fila-title span {
    display: block;
    margin-top: 3px;
    color: #687d94;
    font-size: 11px;
}

.fila-btn-voltar {
    min-height: 34px;
    padding: 0 13px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 7px;
    border: 1px solid #cbdbea;
    border-radius: 6px;
    background: #fff;
    color: #415b76 !important;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none !important;
}

.fila-btn-voltar:hover {
    background: #f5faff;
    color: #0877d8 !important;
}


/* =========================================================
   CARDS
========================================================= */

.fila-config-card {
    margin-bottom: 13px;
    overflow: hidden;
    border: 0;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 2px 9px rgba(35, 82, 125, .07);
}

.fila-card-header {
    min-height: 48px;
    padding: 7px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #e2eaf1;
    background: #fff;
}

.fila-card-title {
    display: flex;
    align-items: center;
    gap: 9px;
}

.fila-card-icon {
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #edf5fc;
    color: #087ff0;
    font-size: 13px;
}

.fila-card-icon-primary {
    background: #e9f3ff;
    color: #087ff0;
}

.fila-card-title strong {
    display: block;
    color: #243d59;
    font-size: 13px;
    font-weight: 700;
}

.fila-card-title small {
    display: block;
    margin-top: 1px;
    color: #8494a5;
    font-size: 10px;
}

.fila-card-body {
    padding: 12px 14px;
}


/* =========================================================
   SELECT
========================================================= */

.fila-select-wrapper {
    max-width: 480px;
}

.fila-select-wrapper label {
    display: block;
    margin-bottom: 4px;
    color: #50677f;
    font-size: 11px;
    font-weight: 600;
}

.fila-select {
    height: 34px;
    border: 1px solid #ccd9e5;
    border-radius: 6px;
    color: #34495e;
    font-size: 12px;
    box-shadow: none !important;
}

.fila-select:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 .1rem rgba(0,123,255,.10) !important;
}


/* =========================================================
   FILA
========================================================= */

.fila-atendimento-card {
    margin-top: 13px;
}

.fila-atendimento-header {
    background: #fff;
}

.fila-total {
    padding: 5px 10px;
    border-radius: 15px;
    background: #e8f2ff;
    color: #0877d8;
    font-size: 10px;
    font-weight: 700;
    white-space: nowrap;
}

.fila-list-body {
    padding: 8px 10px 10px;
}


/* =========================================================
   ITEM DA FILA
========================================================= */

.fila-item {
    min-height: 62px;
    margin-bottom: 7px;
    padding: 9px 12px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    border: 1px solid #dfe7ee;
    border-radius: 7px;
    background: #fff;
    transition: .15s ease;
}

.fila-item:last-child {
    margin-bottom: 0;
}

.fila-item:hover {
    background: #f8fbfe;
    border-color: #cbdcea;
}

.fila-item.chamado {
    border-left: 4px solid #dc3545;
    background: #fff7f7;
}

.fila-item-info {
    min-width: 0;
    flex: 1;
}

.fila-paciente {
    display: flex;
    align-items: center;
    gap: 8px;
}

.fila-paciente-icon {
    width: 27px;
    height: 27px;
    flex: 0 0 27px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #edf2f7;
    color: #60758a;
    font-size: 10px;
}

.fila-paciente-nome {
    overflow: hidden;
    color: #263d58;
    font-size: 13px;
    font-weight: 700;
    text-overflow: ellipsis;
    white-space: nowrap;
}

.fila-item-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 4px 18px;
    margin-top: 5px;
    color: #7b8b9b;
    font-size: 10px;
}

.fila-item-meta span {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.fila-item-meta i {
    color: #9aa9b7;
    font-size: 9px;
}

.fila-item-meta strong {
    color: #52677c;
    font-weight: 600;
}

.fila-item-status {
    min-width: 95px;
    text-align: right;
}

.fila-status {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border-radius: 12px;
    font-size: 9px;
    font-weight: 700;
    white-space: nowrap;
}

.fila-status-dot {
    width: 5px;
    height: 5px;
    border-radius: 50%;
}

.fila-status-aguardando {
    background: #e8f2ff;
    color: #0877d8;
}

.fila-status-aguardando .fila-status-dot {
    background: #087ff0;
}

.fila-status-chamado {
    background: #ffe6e8;
    color: #c82333;
}

.fila-status-chamado .fila-status-dot {
    background: #dc3545;
}


/* =========================================================
   TRANSIÇÃO
========================================================= */

#lista-fila {
    transition: opacity .18s ease;
}


/* =========================================================
   RESPONSIVO
========================================================= */

@media (max-width: 768px) {

    .content-header {
        padding-left: 12px !important;
        padding-right: 12px !important;
    }

    .fila-page {
        padding: 3px 10px 20px;
    }

    .fila-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-title h1 {
        font-size: 19px;
    }

    .fila-title-icon {
        width: 42px;
        height: 42px;
        font-size: 18px;
    }

    .fila-btn-voltar {
        width: 100%;
    }

    .fila-card-header {
        padding: 7px 10px;
    }

    .fila-card-title small {
        display: none;
    }

    .fila-card-body {
        padding: 10px;
    }

    .fila-item {
        align-items: flex-start;
        padding: 9px;
    }

    .fila-item-meta {
        gap: 4px 12px;
    }

    .fila-item-status {
        min-width: auto;
    }

}


/* =========================================================
   PADRÃO SIS20 — AJUSTE VISUAL
   Título 24px | subtítulo 12px | card 15px | labels/campos 12px
   tabela 12,5px | cabeçalho 11,5px | secundário 11px | botões 12px
========================================================= */

.content-header {
    padding: 10px 18px 5px !important;
}

.fila-page {
    padding: 2px 18px 22px;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* Cabeçalho */
.fila-title {
    gap: 12px;
}

.fila-title-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    font-size: 19px;
}

.fila-title h1 {
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -.2px;
}

.fila-title span {
    margin-top: 3px;
    font-size: 12px;
}

.fila-btn-voltar {
    min-height: 38px;
    padding: 0 13px;
    gap: 7px;
    border-radius: 8px;
    font-size: 12px;
}

/* Cards */
.fila-config-card {
    margin-bottom: 12px;
    border-radius: 12px;
    border: 1px solid #e5ebf1;
    box-shadow: 0 4px 15px rgba(31, 88, 137, .06);
}

.fila-card-header {
    min-height: 52px;
    padding: 9px 15px;
}

.fila-card-title {
    gap: 10px;
}

.fila-card-icon {
    width: 35px;
    height: 35px;
    border-radius: 9px;
    font-size: 14px;
}

.fila-card-title strong {
    font-size: 15px;
}

.fila-card-title small {
    margin-top: 2px;
    font-size: 11px;
}

.fila-card-body {
    padding: 12px 15px;
}

/* Campo */
.fila-select-wrapper {
    max-width: 520px;
}

.fila-select-wrapper label {
    margin-bottom: 5px;
    font-size: 12px;
}

.fila-select {
    height: 38px;
    border-radius: 8px;
    font-size: 12px;
}

/* Dashboard */
.fila-dashboard {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 11px;
    margin: 12px 0;
}

.fila-kpi {
    min-height: 94px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 13px;
    position: relative;
    overflow: hidden;
    border: 1px solid #e5ebf1;
    border-radius: 13px;
    background: #fff;
    box-shadow: 0 4px 15px rgba(33, 37, 41, .05);
    transition: transform .16s ease, box-shadow .16s ease;
}

.fila-kpi::after {
    content: "";
    position: absolute;
    width: 60px;
    height: 60px;
    right: -22px;
    top: -22px;
    border-radius: 50%;
    background: rgba(0,0,0,.018);
}

.fila-kpi:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 19px rgba(33,37,41,.075);
}

.fila-kpi-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 11px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.kpi-total .fila-kpi-icon {
    background: #edf5ff;
    color: #007bff;
}

.kpi-aguardando .fila-kpi-icon {
    background: #fff5df;
    color: #d98d00;
}

.kpi-chamados .fila-kpi-icon {
    background: #ffecef;
    color: #dc3545;
}

.kpi-filas .fila-kpi-icon {
    background: #f0ebff;
    color: #6f42c1;
}

.fila-kpi-content {
    min-width: 0;
}

.fila-kpi-content span {
    display: block;
    font-size: 10.5px;
    font-weight: 700;
    color: #788696;
}

.fila-kpi-content strong {
    display: block;
    margin-top: 2px;
    color: #273747;
    font-size: 24px;
    line-height: 1.1;
}

.fila-kpi-content small {
    display: block;
    margin-top: 3px;
    color: #98a3ae;
    font-size: 10px;
}

/* Lista */
.fila-atendimento-card {
    margin-top: 0;
}

.fila-total {
    padding: 6px 10px;
    font-size: 11px;
}

.fila-list-body {
    padding: 8px 10px 10px;
}

.fila-item {
    min-height: 66px;
    margin-bottom: 6px;
    padding: 9px 11px;
    border-radius: 9px;
    border-color: #e0e8ef;
    box-shadow: 0 2px 9px rgba(25,62,104,.045);
}

.fila-item:hover {
    background: #fbfdff;
    border-color: #c9dbea;
    transform: translateY(-1px);
}

.fila-paciente {
    gap: 8px;
}

.fila-paciente-icon {
    width: 30px;
    height: 30px;
    flex-basis: 30px;
    font-size: 11px;
}

.fila-paciente-nome {
    font-size: 12.5px;
}

.fila-item-meta {
    margin-top: 4px;
    gap: 4px 14px;
    font-size: 10.5px;
}

.fila-item-status {
    min-width: 96px;
}

.fila-status {
    padding: 5px 8px;
    border-radius: 14px;
    font-size: 10px;
}

/* Mobile */
@media (max-width: 1100px) {
    .fila-dashboard {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .fila-page {
        padding: 2px 10px 18px;
    }

    .fila-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-title h1 {
        font-size: 21px;
    }

    .fila-btn-voltar {
        width: 100%;
    }

    .fila-dashboard {
        grid-template-columns: 1fr 1fr;
        gap: 8px;
    }

    .fila-kpi {
        min-height: 82px;
        padding: 10px;
    }

    .fila-kpi-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 9px;
        font-size: 14px;
    }

    .fila-kpi-content strong {
        font-size: 21px;
    }

    .fila-kpi-content span {
        font-size: 10px;
    }

    .fila-kpi-content small {
        font-size: 9px;
    }

    .fila-card-title small {
        display: none;
    }

    .fila-item {
        align-items: flex-start;
        padding: 9px;
    }

    .fila-item-meta {
        gap: 3px 10px;
    }

    .fila-item-status {
        min-width: auto;
    }
}

@media (max-width: 480px) {
    .fila-dashboard {
        grid-template-columns: 1fr;
    }
}

</style>

@stop



@section('js')

<script>

function formatarData(data) {

    if (!data || data === 'Nunca chamado') {
        return 'Nunca chamado';
    }

    let d = new Date(data);

    return d.toLocaleString('pt-BR', {
        day: '2-digit',
        month: '2-digit',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}


// aplica formato inicial

document.querySelectorAll('.data-br').forEach(el => {

    el.innerText = formatarData(el.innerText);

});


let requestEmAndamento = false;


function carregarFila() {

    if (requestEmAndamento) return;

    requestEmAndamento = true;


    fetch('/fila/lista')

        .then(res => res.json())

        .then(data => {

            const container =
                document.getElementById('lista-fila');

            const totalPacientes =
                document.getElementById('total-pacientes');


            if (!container) return;


            if (totalPacientes) {

                totalPacientes.innerText =
                    `${data.length} paciente(s)`;

            }

            const totalFilaKpi = document.getElementById('kpi-total-fila');
            const aguardandoKpi = document.getElementById('kpi-aguardando');
            const chamadosKpi = document.getElementById('kpi-chamados');
            const filasKpi = document.getElementById('kpi-filas');

            const totalAtualizado = Array.isArray(data) ? data.length : 0;
            const chamadosAtualizado = Array.isArray(data)
                ? data.filter(item => item && item.chamado_em).length
                : 0;

            const filasAtualizadas = Array.isArray(data)
                ? [...new Set(
                    data
                        .map(item => item && item.fila ? String(item.fila).trim() : '')
                        .filter(item => item !== '')
                  )].length
                : 0;

            if (totalFilaKpi) totalFilaKpi.innerText = totalAtualizado;
            if (aguardandoKpi) aguardandoKpi.innerText = totalAtualizado - chamadosAtualizado;
            if (chamadosKpi) chamadosKpi.innerText = chamadosAtualizado;
            if (filasKpi) filasKpi.innerText = filasAtualizadas;


            container.style.opacity = '0.4';


            let html = '';


            data.forEach(fila => {

                const chamado =
                    fila.chamado_em ? 'chamado' : '';


                html += `

                    <div class="fila-item ${chamado}">

                        <div class="fila-item-info">

                            <div class="fila-paciente">

                                <span class="fila-paciente-icon">
                                    <i class="fas fa-user"></i>
                                </span>

                                <span class="fila-paciente-nome">
                                    ${fila.paciente}
                                </span>

                            </div>


                            <div class="fila-item-meta">

                                <span>
                                    <i class="fas fa-layer-group"></i>

                                    Fila:

                                    <strong
                                        style="${fila.cor ? 'color:' + fila.cor : ''}">

                                        ${fila.fila}

                                    </strong>

                                </span>


                                <span>

                                    <i class="far fa-clock"></i>

                                    Entrada:

                                    <strong>
                                        ${formatarData(fila.entrada_em)}
                                    </strong>

                                </span>


                                <span>

                                    <i class="fas fa-phone-alt"></i>

                                    Última chamada:

                                    <strong class="text-danger">
                                        ${formatarData(fila.chamado_em)}
                                    </strong>

                                </span>

                            </div>

                        </div>


                        <div class="fila-item-status">

                            <span class="fila-status
                                ${fila.chamado_em
                                    ? 'fila-status-chamado'
                                    : 'fila-status-aguardando'}">

                                <span class="fila-status-dot"></span>

                                ${fila.chamado_em
                                    ? 'CHAMADO'
                                    : 'AGUARDANDO'}

                            </span>

                        </div>

                    </div>

                `;

            });


            container.innerHTML = html;


            requestAnimationFrame(() => {

                container.style.opacity = '1';

            });

        })

        .finally(() => {

            requestEmAndamento = false;

        });

}


// inicia

window.addEventListener('load', () => {

    carregarFila();

    setInterval(carregarFila, 3000);

});

</script>

@stop