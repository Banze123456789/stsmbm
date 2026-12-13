@extends('adminlte::page')

@section('title', 'Configuração das Filas')

@section('content_header')

<div class="fila-config-header">

    <div class="fila-config-title">

        <div class="fila-config-title-icon">
            <i class="fas fa-cog"></i>
        </div>

        <div>
            <h1>Configuração das Filas</h1>

            <span>
                Defina a prioridade e a cor de cada fila do painel de atendimento
            </span>
        </div>

    </div>


    <a href="{{ url()->previous() }}" class="fila-btn-voltar">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>

</div>

@stop


@section('content')

@php
    $filas = $filas ?? collect();
    $filasConfig = collect($filas);

    $totalFilas = $filasConfig->count();
    $filasComCor = $filasConfig->filter(function ($fila) {
        return !empty($fila->cor);
    })->count();
    $filasSemCor = $totalFilas - $filasComCor;
    $somaPrioridades = $filasConfig->sum(function ($fila) {
        return (int) ($fila->prioridade ?? 0);
    });
    $mediaPrioridade = $totalFilas > 0
        ? number_format($somaPrioridades / $totalFilas, 1, ',', '.')
        : '0,0';
@endphp

<div class="container-fluid fila-config-page">


    {{-- INDICADORES --}}
    <div class="fila-kpis">

        <div class="fila-kpi kpi-total">
            <div class="fila-kpi-icon"><i class="fas fa-list"></i></div>
            <div class="fila-kpi-info">
                <span>Total de filas</span>
                <strong>{{ $totalFilas }}</strong>
                <small>filas cadastradas</small>
            </div>
        </div>

        <div class="fila-kpi kpi-prioridade">
            <div class="fila-kpi-icon"><i class="fas fa-sort-amount-up"></i></div>
            <div class="fila-kpi-info">
                <span>Prioridade média</span>
                <strong>{{ $mediaPrioridade }}</strong>
                <small>escala de 0 a 10</small>
            </div>
        </div>

        <div class="fila-kpi kpi-cor">
            <div class="fila-kpi-icon"><i class="fas fa-palette"></i></div>
            <div class="fila-kpi-info">
                <span>Com cor</span>
                <strong>{{ $filasComCor }}</strong>
                <small>identificação visual ativa</small>
            </div>
        </div>

        <div class="fila-kpi kpi-sem-cor">
            <div class="fila-kpi-icon"><i class="fas fa-ban"></i></div>
            <div class="fila-kpi-info">
                <span>Sem cor</span>
                <strong>{{ $filasSemCor }}</strong>
                <small>sem identificação visual</small>
            </div>
        </div>

    </div>

    {{-- MENSAGEM DE SUCESSO --}}

    @if(session('success'))

        <div class="fila-alert-success">
            <i class="fas fa-check-circle"></i>

            <span>
                {{ session('success') }}
            </span>
        </div>

    @endif


    {{-- INFORMAÇÃO --}}

    <div class="fila-info">

        <div class="fila-info-icon">
            <i class="fas fa-info"></i>
        </div>

        <div class="fila-info-content">

            <strong>
                Informação
            </strong>

            <span>
                A prioridade define a ordem de exibição das filas no painel.
                10 = maior prioridade | 0 = menor.
            </span>

        </div>

    </div>


    {{-- CARD PRINCIPAL --}}

    <div class="fila-config-card">


        {{-- CABEÇALHO --}}

        <div class="fila-config-card-header">

            <div class="fila-config-card-title">

                <i class="fas fa-list"></i>

                <span>
                    Filas Cadastradas
                </span>

            </div>

            <div class="fila-total-badge">
                Total de filas: {{ count($filas) }}
            </div>

        </div>


        <div class="fila-config-card-body">

            <form method="POST"
                  action="{{ route('painelfilassalvarconfiguracao') }}">

                @csrf


                <div class="table-responsive fila-table-wrapper">

                    <table class="table fila-table">

                        <thead>

                            <tr>

                                <th class="col-numero">
                                    #
                                </th>

                                <th class="col-fila">
                                    Fila
                                </th>

                                <th class="col-prioridade">

                                    <div>
                                        Prioridade
                                        <i class="far fa-question-circle"></i>
                                    </div>

                                    <small>
                                        10 = maior prioridade | 0 = menor
                                    </small>

                                </th>

                                <th class="col-cor">

                                    <div>
                                        Cor
                                    </div>

                                    <small>
                                        Defina uma cor para identificar a fila
                                    </small>

                                </th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($filas as $index => $fila)

                            <tr>


                                {{-- NÚMERO --}}

                                <td class="col-numero">

                                    <span class="fila-numero">
                                        {{ $index + 1 }}
                                    </span>

                                </td>


                                {{-- FILA --}}

                                <td class="col-fila">

                                    <div class="fila-nome">
                                        {{ $fila->nome }}
                                    </div>

                                    <input type="hidden"
                                           name="filas[{{ $index }}][id]"
                                           value="{{ $fila->id }}">

                                </td>


                                {{-- PRIORIDADE --}}

                                <td class="col-prioridade">

                                    <input type="number"
                                           class="form-control fila-prioridade"
                                           name="filas[{{ $index }}][prioridade]"
                                           value="{{ $fila->prioridade }}"
                                           min="0"
                                           max="10">

                                </td>


                                {{-- COR --}}

                                <td class="col-cor">

                                    <div class="fila-cor-area">

                                        <label class="fila-switch">

                                            <input type="checkbox"
                                                   onchange="toggleColor{{ $index }}(this)"
                                                   {{ $fila->cor ? 'checked' : '' }}>

                                            <span class="fila-switch-slider"></span>

                                        </label>

                                        <span class="fila-usar-cor">
                                            Usar cor
                                        </span>


                                        <div class="fila-color-control"
                                             id="wrapperCor{{ $index }}"
                                             style="{{ !$fila->cor ? 'display:none;' : '' }}">

                                            <input type="color"
                                                   id="cor{{ $index }}"
                                                   name="filas[{{ $index }}][cor]"
                                                   value="{{ $fila->cor ?: '#666666' }}">

                                            <span id="valorCor{{ $index }}">
                                                {{ $fila->cor ?: '#666666' }}
                                            </span>

                                        </div>

                                    </div>

                                </td>


                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>


                {{-- SALVAR --}}

                <div class="fila-actions">

                    <button type="submit" class="fila-btn-salvar">
                        <i class="far fa-save"></i>
                        Salvar Configurações
                    </button>

                </div>


            </form>

        </div>

    </div>


</div>

@stop



@section('css')

<style>

/* =========================================================
   FUNDO / BASE
========================================================= */

.content-wrapper {
    background: #f3f8fd !important;
}

.content-header {
    padding: 12px 20px 6px !important;
}

.fila-config-page {
    padding: 3px 20px 25px;
}

.fila-config-page,
.fila-config-page * {
    box-sizing: border-box;
}


/* =========================================================
   CABEÇALHO
========================================================= */

.fila-config-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    width: 100%;
}

.fila-config-title {
    display: flex;
    align-items: center;
    gap: 12px;
}

.fila-config-title-icon {
    width: 58px;
    height: 58px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 11px;
    background: linear-gradient(135deg, #087ff0, #0877d8);
    color: #ffffff;
    font-size: 27px;
    box-shadow: 0 5px 14px rgba(0, 123, 255, .18);
}

.fila-config-title h1 {
    margin: 0;
    color: #102e59;
    font-size: 22px;
    font-weight: 800;
    line-height: 1.15;
    text-transform: none;
}

.fila-config-title span {
    display: block;
    margin-top: 5px;
    color: #506985;
    font-size: 11px;
}

.fila-btn-voltar {
    min-height: 36px;
    padding: 0 14px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: 1px solid #bfd7ef;
    border-radius: 9px;
    background: #ffffff;
    color: #294c78 !important;
    font-size: 11px;
    font-weight: 600;
    text-decoration: none !important;
    box-shadow: 0 3px 10px rgba(36, 88, 135, .08);
    white-space: nowrap;
}

.fila-btn-voltar:hover {
    background: #f6fbff;
    border-color: #91bee8;
    color: #0877d8 !important;
}


/* =========================================================
   SUCESSO
========================================================= */

.fila-alert-success {
    margin: 14px 0 15px;
    padding: 12px 16px;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #bde5ca;
    border-radius: 9px;
    background: #edf9f1;
    color: #218544;
    font-size: 11px;
    font-weight: 600;
}


/* =========================================================
   INFORMAÇÃO
========================================================= */

.fila-info {
    min-height: 72px;
    margin: 17px 0 21px;
    padding: 11px 16px;
    display: flex;
    align-items: center;
    gap: 11px;
    border: 1px solid #add5ff;
    border-radius: 11px;
    background: linear-gradient(100deg, #e9f5ff 0%, #f5faff 100%);
}

.fila-info-icon {
    width: 40px;
    height: 34px;
    flex: 0 0 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #087ff0;
    color: #ffffff;
    font-size: 18px;
}

.fila-info-content strong {
    display: block;
    margin-bottom: 3px;
    color: #0876dc;
    font-size: 15px;
    font-weight: 800;
}

.fila-info-content span {
    display: block;
    color: #214e7d;
    font-size: 11px;
}


/* =========================================================
   CARD PRINCIPAL
========================================================= */

.fila-config-card {
    overflow: hidden;
    border-radius: 12px;
    background: #ffffff;
    box-shadow: 0 5px 18px rgba(31, 88, 137, .09);
}

.fila-config-card-header {
    min-height: 48px;
    padding: 0 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    background: linear-gradient(90deg, #087ff0 0%, #0879e4 100%);
    color: #ffffff;
}

.fila-config-card-title {
    display: flex;
    align-items: center;
    gap: 13px;
    font-size: 13px;
    font-weight: 800;
}

.fila-config-card-title i {
    font-size: 13px;
}

.fila-total-badge {
    padding: 7px 15px;
    border: 1px solid rgba(255, 255, 255, .25);
    border-radius: 20px;
    background: rgba(255, 255, 255, .14);
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.fila-config-card-body {
    padding: 14px 20px 23px;
}


/* =========================================================
   TABELA
========================================================= */

.fila-table-wrapper {
    border: 1px solid #dce7f1;
    border-radius: 9px;
    overflow: hidden;
}

.fila-table {
    width: 100%;
    margin: 0 !important;
    color: #1a3354;
    font-size: 11px;
}

.fila-table thead th {
    padding: 8px 10px !important;
    border: 0 !important;
    border-right: 1px solid rgba(255, 255, 255, .16) !important;
    background: #293d4f;
    color: #ffffff;
    vertical-align: middle !important;
    white-space: nowrap;
}

.fila-table thead th:last-child {
    border-right: 0 !important;
}

.fila-table thead th > div {
    font-size: 11px;
    font-weight: 800;
}

.fila-table thead th > div i {
    margin-left: 4px;
    font-size: 11px;
}

.fila-table thead th small {
    display: block;
    margin-top: 3px;
    color: #d9e3ed;
    font-size: 11px;
    font-weight: 400;
}

.fila-table tbody td {
    padding: 7px 10px !important;
    border-top: 1px solid #e1eaf2 !important;
    border-right: 1px solid #e1eaf2 !important;
    vertical-align: middle !important;
}

.fila-table tbody td:last-child {
    border-right: 0 !important;
}

.fila-table tbody tr:nth-child(even) {
    background: #f5f9fc;
}

.fila-table tbody tr:hover {
    background: #edf7ff;
}

.col-numero {
    width: 92px;
}

.col-fila {
    width: 28%;
}

.col-prioridade {
    width: 31%;
}

.col-cor {
    width: 43%;
}

.fila-numero {
    width: 30px;
    height: 30px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e9eff5;
    color: #294a6e;
    font-size: 11px;
    font-weight: 700;
}

.fila-nome {
    color: #15355e;
    font-size: 11px;
    font-weight: 700;
}

.fila-prioridade {
    width: 245px;
    max-width: 100%;
    height: 34px;
    border: 1px solid #cbd9e6;
    border-radius: 6px;
    color: #233d5d;
    font-size: 11px;
    box-shadow: none !important;
}

.fila-prioridade:focus {
    border-color: #70b1ec;
    box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10) !important;
}


/* =========================================================
   CONTROLE DE COR
========================================================= */

.fila-cor-area {
    display: flex;
    align-items: center;
    gap: 9px;
    min-height: 34px;
}

.fila-switch {
    position: relative;
    width: 51px;
    height: 28px;
    flex: 0 0 51px;
    margin: 0;
    cursor: pointer;
}

.fila-switch input {
    position: absolute;
    opacity: 0;
    width: 0;
    height: 0;
}

.fila-switch-slider {
    position: absolute;
    inset: 0;
    border-radius: 20px;
    background: #aebdcd;
    transition: .2s;
}

.fila-switch-slider:before {
    position: absolute;
    content: "";
    width: 22px;
    height: 22px;
    left: 3px;
    top: 3px;
    border-radius: 50%;
    background: #ffffff;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .18);
    transition: .2s;
}

.fila-switch input:checked + .fila-switch-slider {
    background: #087ff0;
}

.fila-switch input:checked + .fila-switch-slider:before {
    transform: translateX(23px);
}

.fila-usar-cor {
    color: #274665;
    font-size: 11px;
    font-weight: 500;
    white-space: nowrap;
}

.fila-color-control {
    min-width: 230px;
    height: 30px;
    margin-left: 18px;
    padding: 3px 9px 3px 5px;
    display: flex;
    align-items: center;
    gap: 9px;
    border: 1px solid #cbd9e6;
    border-radius: 6px;
    background: #ffffff;
}

.fila-color-control input[type="color"] {
    width: 29px;
    height: 29px;
    padding: 0;
    border: 0;
    border-radius: 3px;
    background: transparent;
    cursor: pointer;
}

.fila-color-control span {
    color: #29415d;
    font-size: 11px;
    font-weight: 500;
    text-transform: uppercase;
}


/* =========================================================
   BOTÃO SALVAR
========================================================= */

.fila-actions {
    padding-top: 20px;
}

.fila-btn-salvar {
    min-height: 34px;
    padding: 0 20px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    border: 0;
    border-radius: 8px;
    background: linear-gradient(135deg, #10b95f, #08a952);
    color: #ffffff;
    font-size: 13px;
    font-weight: 700;
    box-shadow: 0 4px 11px rgba(16, 185, 95, .20);
    cursor: pointer;
}

.fila-btn-salvar:hover {
    background: linear-gradient(135deg, #0eaa57, #079c4b);
    color: #ffffff;
}

.fila-btn-salvar i {
    font-size: 13px;
}


/* =========================================================
   RESPONSIVO
========================================================= */

@media (max-width: 1100px) {

    .fila-config-page {
        padding-left: 15px;
        padding-right: 15px;
    }

    .content-header {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }

    .fila-cor-area {
        flex-wrap: wrap;
    }

    .fila-color-control {
        margin-left: 0;
    }

}

@media (max-width: 768px) {

    .fila-config-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-config-title {
        gap: 12px;
    }

    .fila-config-title-icon {
        width: 55px;
        height: 55px;
        flex-basis: 55px;
        font-size: 25px;
    }

    .fila-config-title h1 {
        font-size: 18px;
    }

    .fila-config-title span {
        font-size: 11px;
    }

    .fila-btn-voltar {
        width: 100%;
    }

    .fila-info {
        padding: 13px;
        align-items: flex-start;
    }

    .fila-info-icon {
        width: 40px;
        height: 34px;
        flex-basis: 40px;
        font-size: 18px;
    }

    .fila-info-content strong {
        font-size: 13px;
    }

    .fila-info-content span {
        font-size: 11px;
        line-height: 1.4;
    }

    .fila-config-card-header {
        padding: 10px 13px;
    }

    .fila-config-card-title {
        font-size: 13px;
    }

    .fila-total-badge {
        padding: 5px 9px;
        font-size: 10px;
    }

    .fila-config-card-body {
        padding: 9px;
    }

    .fila-table {
        font-size: 11px;
        min-width: 850px;
    }

    .fila-table thead th {
        padding: 9px 10px !important;
    }

    .fila-table tbody td {
        padding: 8px 10px !important;
    }

    .fila-prioridade {
        width: 170px;
    }

    .fila-color-control {
        min-width: 190px;
    }

    .fila-btn-salvar {
        width: 100%;
    }

}


/* =========================================================
   PADRÃO SIS20 — FONTE E ACABAMENTO VISUAL
   Título 24 | subtítulo 12 | card 15 | labels/campos 12
   tabela 12,5 | cabeçalho 11,5 | secundário 11 | botões 12
========================================================= */

.content-header { padding: 10px 18px 5px !important; }

.fila-config-page {
    padding: 2px 18px 22px;
    font-family: "Segoe UI", Arial, sans-serif;
}

/* Cabeçalho */
.fila-config-title { gap: 12px; }

.fila-config-title-icon {
    width: 48px;
    height: 48px;
    border-radius: 12px;
    font-size: 18px;
}

.fila-config-title h1 {
    font-size: 24px;
    font-weight: 700;
    letter-spacing: -.2px;
}

.fila-config-title span {
    margin-top: 3px;
    font-size: 12px;
}

.fila-btn-voltar {
    min-height: 38px;
    padding: 0 13px;
    gap: 7px;
    border-radius: 9px;
    font-size: 12px;
}

/* KPIs */
.fila-kpis {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin: 12px 0 14px;
}

.fila-kpi {
    min-height: 96px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 14px;
    position: relative;
    overflow: hidden;
    border: 1px solid #e6ebf0;
    border-radius: 14px;
    background: #fff;
    box-shadow: 0 4px 16px rgba(33, 37, 41, .05);
    transition: transform .16s ease, box-shadow .16s ease;
}

.fila-kpi::after {
    content: "";
    position: absolute;
    width: 64px;
    height: 64px;
    right: -24px;
    top: -24px;
    border-radius: 50%;
    background: rgba(0, 0, 0, .018);
}

.fila-kpi:hover {
    transform: translateY(-1px);
    box-shadow: 0 7px 19px rgba(33, 37, 41, .075);
}

.fila-kpi-icon {
    width: 42px;
    height: 42px;
    min-width: 42px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
}

.kpi-total .fila-kpi-icon { background: #edf5ff; color: #007bff; }
.kpi-prioridade .fila-kpi-icon { background: #fff5df; color: #d98d00; }
.kpi-cor .fila-kpi-icon { background: #f0ebff; color: #6f42c1; }
.kpi-sem-cor .fila-kpi-icon { background: #f1f3f5; color: #6c757d; }

.fila-kpi-info { min-width: 0; }

.fila-kpi-info span {
    display: block;
    color: #788696;
    font-size: 10.5px;
    font-weight: 700;
}

.fila-kpi-info strong {
    display: block;
    margin-top: 2px;
    color: #273747;
    font-size: 24px;
    line-height: 1.1;
}

.fila-kpi-info small {
    display: block;
    margin-top: 3px;
    color: #98a3ae;
    font-size: 10px;
}

/* Alertas */
.fila-alert-success {
    margin: 10px 0 12px;
    padding: 10px 13px;
    border-radius: 9px;
    font-size: 12px;
}

.fila-info {
    min-height: 62px;
    margin: 10px 0 14px;
    padding: 10px 13px;
    border-radius: 11px;
}

.fila-info-icon {
    width: 36px;
    height: 32px;
    flex-basis: 36px;
    font-size: 15px;
}

.fila-info-content strong {
    margin-bottom: 2px;
    font-size: 13px;
}

.fila-info-content span { font-size: 11px; }

/* Card principal */
.fila-config-card {
    border: 1px solid #e5ebf1;
    border-radius: 14px;
    box-shadow: 0 5px 18px rgba(31, 88, 137, .07);
}

.fila-config-card-header {
    min-height: 50px;
    padding: 0 15px;
}

.fila-config-card-title {
    gap: 9px;
    font-size: 15px;
}

.fila-total-badge {
    padding: 6px 10px;
    font-size: 11px;
}

.fila-config-card-body { padding: 14px 16px 18px; }

/* Tabela */
.fila-table { font-size: 12.5px; }

.fila-table thead th { padding: 9px 10px !important; }

.fila-table thead th > div { font-size: 11.5px; }

.fila-table thead th small {
    margin-top: 3px;
    font-size: 10px;
}

.fila-table tbody td { padding: 8px 10px !important; }

.fila-numero {
    width: 29px;
    height: 29px;
    font-size: 11px;
}

.fila-nome { font-size: 12.5px; }

.fila-prioridade {
    height: 34px;
    font-size: 12px;
}

.fila-usar-cor { font-size: 12px; }

.fila-color-control {
    min-width: 205px;
    height: 32px;
    margin-left: 12px;
}

.fila-color-control span { font-size: 11px; }

/* Ação */
.fila-actions { padding-top: 14px; }

.fila-btn-salvar {
    min-height: 38px;
    padding: 0 16px;
    gap: 7px;
    border-radius: 9px;
    font-size: 12px;
}

.fila-btn-salvar i { font-size: 13px; }

/* Responsivo */
@media (max-width: 1100px) {
    .fila-kpis {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }
}

@media (max-width: 768px) {
    .fila-config-page { padding: 2px 12px 18px; }

    .fila-config-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .fila-config-title-icon {
        width: 44px;
        height: 44px;
        flex-basis: 44px;
        font-size: 17px;
    }

    .fila-config-title h1 { font-size: 21px; }
    .fila-config-title span { font-size: 12px; }
    .fila-btn-voltar { width: 100%; }

    .fila-kpis {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
        margin-bottom: 11px;
    }

    .fila-kpi {
        min-height: 86px;
        padding: 11px;
    }

    .fila-kpi-icon {
        width: 36px;
        height: 36px;
        min-width: 36px;
        border-radius: 10px;
        font-size: 14px;
    }

    .fila-kpi-info strong { font-size: 21px; }
    .fila-kpi-info span { font-size: 10px; }
    .fila-kpi-info small { font-size: 9px; }

    .fila-config-card-body { padding: 9px; }

    .fila-table {
        min-width: 850px;
        font-size: 12px;
    }

    .fila-table thead th,
    .fila-table tbody td {
        padding: 8px 10px !important;
    }

    .fila-btn-salvar { width: 100%; }
}

@media (max-width: 480px) {
    .fila-kpis { grid-template-columns: 1fr; }
}

</style>

@stop



@section('js')

<script>

@foreach($filas as $index => $fila)

function toggleColor{{ $index }}(checkbox)
{
    let input = document.getElementById('cor{{ $index }}');
    let wrapper = document.getElementById('wrapperCor{{ $index }}');
    let valor = document.getElementById('valorCor{{ $index }}');

    if (checkbox.checked) {

        wrapper.style.display = 'flex';

    } else {

        wrapper.style.display = 'none';
        input.value = '';

    }
}

document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('cor{{ $index }}');
    const valor = document.getElementById('valorCor{{ $index }}');

    if (input && valor) {

        input.addEventListener('input', function () {
            valor.textContent = this.value.toUpperCase();
        });

    }

});

@endforeach

</script>

@stop
