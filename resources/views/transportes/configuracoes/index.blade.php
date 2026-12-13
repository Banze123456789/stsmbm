@extends('adminlte::page')

@section('title', 'Configurações de Transporte')

@section('content_header')

<div class="sis20-config-header">
    <div>
        <h1>
            <i class="fas fa-cogs text-primary"></i>
            Configurações de Transporte
        </h1>

        <small class="text-muted">
            Parâmetros gerais do módulo de transportes
        </small>
    </div>

    <div class="sis20-config-header-action">
        <a
            href="{{ route('transportes-admin-central.index') }}"
            class="btn btn-secondary sis20-btn-voltar-painel"
        >
            <i class="fas fa-th-large"></i>
            Voltar 
        </a>
    </div>
</div>

@stop

@section('content')

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show">

        <i class="fas fa-check-circle"></i>

        {{ session('success') }}

        <button
            type="button"
            class="close"
            data-dismiss="alert"
            aria-label="Fechar">

            <span aria-hidden="true">&times;</span>

        </button>

    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show">

        <h5>
            <i class="fas fa-exclamation-triangle"></i>
            Existem erros:
        </h5>

        <ul class="mb-0">

            @foreach($errors->all() as $erro)

                <li>{{ $erro }}</li>

            @endforeach

        </ul>

        <button
            type="button"
            class="close"
            data-dismiss="alert"
            aria-label="Fechar">

            <span aria-hidden="true">&times;</span>

        </button>

    </div>

@endif

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-sliders-h"></i>

            Parâmetros Gerais

        </h3>

    </div>

    <form
        method="POST"
        action="{{ route('transportes.configuracoes.update') }}">

        @csrf

        @method('PUT')

        <div class="card-body">

            @foreach($configuracoes as $index => $configuracao)

                <div class="form-group">

                    <label>

                        {{ $configuracao->descricao }}

                    </label>

                    <input
                        type="hidden"
                        name="configuracoes[{{ $index }}][id]"
                        value="{{ $configuracao->id }}"
                    >

                    {{-- =====================================================
                         PRAZO MÍNIMO PARA SOLICITAR TRANSPORTE
                    ====================================================== --}}

                    @if($configuracao->chave === 'prazo_solicitacao_horas')

                        <select
                            name="configuracoes[{{ $index }}][valor]"
                            class="form-control">

                            <option
                                value="0"
                                {{ (string) $configuracao->valor === '0' ? 'selected' : '' }}>

                                Tempo real — sem antecedência mínima

                            </option>

                            <option
                                value="12"
                                {{ (string) $configuracao->valor === '12' ? 'selected' : '' }}>

                                12 horas

                            </option>

                            <option
                                value="24"
                                {{ (string) $configuracao->valor === '24' ? 'selected' : '' }}>

                                24 horas

                            </option>

                            <option
                                value="48"
                                {{ (string) $configuracao->valor === '48' ? 'selected' : '' }}>

                                48 horas

                            </option>

                            <option
                                value="72"
                                {{ (string) $configuracao->valor === '72' ? 'selected' : '' }}>

                                72 horas

                            </option>

                            <option
                                value="96"
                                {{ (string) $configuracao->valor === '96' ? 'selected' : '' }}>

                                96 horas

                            </option>

                            <option
                                value="120"
                                {{ (string) $configuracao->valor === '120' ? 'selected' : '' }}>

                                120 horas

                            </option>

                            <option
                                value="168"
                                {{ (string) $configuracao->valor === '168' ? 'selected' : '' }}>

                                7 dias

                            </option>

                        </select>

                        <small class="form-text text-muted">

                            Define com quanto tempo de antecedência uma solicitação
                            de transporte deve ser realizada.

                        </small>

                    {{-- =====================================================
                         PRAZO PARA CANCELAMENTO
                    ====================================================== --}}

                    @elseif($configuracao->chave === 'prazo_cancelamento_horas')

                        <select
                            name="configuracoes[{{ $index }}][valor]"
                            class="form-control">

                            <option
                                value="2"
                                {{ (string) $configuracao->valor === '2' ? 'selected' : '' }}>

                                2 horas

                            </option>

                            <option
                                value="4"
                                {{ (string) $configuracao->valor === '4' ? 'selected' : '' }}>

                                4 horas

                            </option>

                            <option
                                value="6"
                                {{ (string) $configuracao->valor === '6' ? 'selected' : '' }}>

                                6 horas

                            </option>

                            <option
                                value="8"
                                {{ (string) $configuracao->valor === '8' ? 'selected' : '' }}>

                                8 horas

                            </option>

                            <option
                                value="12"
                                {{ (string) $configuracao->valor === '12' ? 'selected' : '' }}>

                                12 horas

                            </option>

                            <option
                                value="24"
                                {{ (string) $configuracao->valor === '24' ? 'selected' : '' }}>

                                24 horas

                            </option>

                            <option
                                value="36"
                                {{ (string) $configuracao->valor === '36' ? 'selected' : '' }}>

                                36 horas

                            </option>

                            <option
                                value="48"
                                {{ (string) $configuracao->valor === '48' ? 'selected' : '' }}>

                                48 horas

                            </option>

                            <option
                                value="72"
                                {{ (string) $configuracao->valor === '72' ? 'selected' : '' }}>

                                72 horas

                            </option>

                            <option
                                value="96"
                                {{ (string) $configuracao->valor === '96' ? 'selected' : '' }}>

                                96 horas

                            </option>

                            <option
                                value="120"
                                {{ (string) $configuracao->valor === '120' ? 'selected' : '' }}>

                                120 horas

                            </option>

                            <option
                                value="168"
                                {{ (string) $configuracao->valor === '168' ? 'selected' : '' }}>

                                7 dias

                            </option>

                        </select>

                        <small class="form-text text-muted">

                            Define com quantas horas de antecedência o solicitante
                            poderá cancelar o transporte.

                            O prazo é contado retroativamente a partir do horário
                            do transporte.

                        </small>

                    {{-- =====================================================
                         OUTRAS CONFIGURAÇÕES
                    ====================================================== --}}

                    @else

                        <input
                            type="text"
                            class="form-control"
                            name="configuracoes[{{ $index }}][valor]"
                            value="{{ $configuracao->valor }}"
                        >

                    @endif

                </div>

            @endforeach

        </div>

        <div class="card-footer">

            <button
                type="submit"
                class="btn btn-primary">

                <i class="fas fa-save"></i>

                Salvar

            </button>

        </div>

    </form>

</div>

@stop

@section('css')
<style>
    /* =========================================================
       SIS20 — CONFIGURAÇÕES DE TRANSPORTE
       Padrão visual moderno, compacto e responsivo.
       Somente apresentação.
       ========================================================= */

    .content-header {
        padding: 5px 0 11px;
    }

    .sis20-config-header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 15px;
    }

    .sis20-config-header-action {
        flex: 0 0 auto;
    }

    .sis20-btn-voltar-painel {
        min-height: 36px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        background: #64748b;
        border-color: #64748b;
        color: #fff;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .sis20-btn-voltar-painel i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .sis20-btn-voltar-painel:hover {
        background: #556274;
        border-color: #556274;
        color: #fff;
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .content-header > div {
        width: 100%;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 24px !important;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 9px;
        background: #e8f2ff;
        color: #0d6efd !important;
        font-size: 18px !important;
    }

    .content-header small,
    .content-header .text-muted {
        display: block;
        margin-top: 4px;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content .alert {
        margin-bottom: 10px;
        padding: 9px 11px;
        border-radius: 7px;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
    }

    .content .alert h5 {
        margin-bottom: 5px;
        font-size: 13px !important;
        font-weight: 700;
    }

    .content .alert ul {
        padding-left: 18px;
    }

    .content .alert .close {
        font-size: 18px;
    }

    .content > .card {
        margin: 0;
        border: 1px solid #dbe4ee;
        border-top: 3px solid #0d6efd;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 4px 13px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .content > .card > .card-header {
        min-height: 51px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: linear-gradient(90deg, #edf5ff 0%, #fff 100%);
        border-bottom: 1px solid #e1e9f1;
    }

    .content > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #173b68;
        font-size: 15px !important;
        font-weight: 700;
        line-height: 1.25;
    }

    .content > .card > .card-header .card-title i {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 7px;
        background: #0d6efd;
        color: #fff;
        font-size: 13px !important;
    }

    .content > .card > form > .card-body {
        padding: 14px 16px 4px;
        background: #f8fafc;
        font-size: 12.5px;
    }

    /* Cada parâmetro aparece como um bloco organizado */
    .content > .card > form > .card-body > .form-group {
        position: relative;
        margin: 0 0 10px;
        padding: 11px 12px 10px 13px;
        border: 1px solid #e0e7ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
    }

    .content > .card > form > .card-body > .form-group::before {
        content: "";
        position: absolute;
        left: 0;
        top: 9px;
        bottom: 9px;
        width: 3px;
        border-radius: 3px;
        background: #0d6efd;
    }

    .content > .card > form > .card-body > .form-group:last-child {
        margin-bottom: 0;
    }

    .content form label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px !important;
        line-height: 1.3;
        font-weight: 700;
    }

    .content form .form-control {
        min-height: 38px;
        height: 38px;
        padding: 7px 10px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, .025);
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .content form .form-control:hover {
        border-color: #aebdcb;
    }

    .content form .form-control:focus {
        border-color: #4d9bea;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .09);
        outline: none;
    }

    .content form .form-text,
    .content form small {
        display: block;
        margin-top: 5px;
        color: #64748b !important;
        font-size: 11px !important;
        line-height: 1.45;
    }

    /* Destaque para o aviso informativo */
    .content > .card > form > .card-body > .alert-info {
        margin: 10px 0 0;
        border-left: 3px solid #17a2b8;
        background: #eef9fc;
        color: #3f5962;
        font-size: 12px !important;
    }

    .content > .card > form > .card-footer {
        padding: 11px 16px;
        border-top: 1px solid #dfe7ee;
        background: #fff;
        text-align: right;
    }

    .content > .card > form > .card-footer .btn {
        min-height: 36px;
        min-width: 110px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content > .card > form > .card-footer .btn i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .content > .card > form > .card-footer .btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    .content > .card > form > .card-footer .btn-primary:hover {
        background: #0b5ed7;
    }

    @media (max-width: 767.98px) {

        .content-header {
            padding-bottom: 10px;
        }
        .sis20-config-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 8px;
        }

        .sis20-config-header-action {
            width: 100%;
        }

        .sis20-btn-voltar-painel {
            width: 100%;
        }


        .content-header h1 {
            font-size: 24px !important;
        }

        .content-header h1 i {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
            font-size: 17px !important;
        }

        .content-header small,
        .content-header .text-muted {
            font-size: 12px !important;
        }

        .content > .card > .card-header {
            min-height: 49px;
            padding: 9px 11px;
        }

        .content > .card > form > .card-body {
            padding: 10px 9px 3px;
        }

        .content > .card > form > .card-body > .form-group {
            margin-bottom: 8px;
            padding: 10px 9px 9px 10px;
        }

        .content > .card > form > .card-footer {
            padding: 10px 9px;
        }

        .content > .card > form > .card-footer .btn {
            width: 100%;
            margin-bottom: 6px;
        }

        .content > .card > form > .card-footer .btn:last-child {
            margin-bottom: 0;
        }
    }
</style>
@stop
