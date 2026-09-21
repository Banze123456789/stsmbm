@extends('adminlte::page')

@section('title', 'Cadastro de Veículo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-car-side text-primary"></i>

            Cadastro de Veículo

        </h1>

        <small class="text-muted">

            Gerencie os veículos utilizados pelo Transporte da Secretaria de Saúde.

        </small>

    </div>

</div>

@stop


@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-plus-circle text-success"></i>

            Novo Veículo

        </h3>

    </div>

    <form
        action="{{ route('transportes.veiculos.store') }}"
        method="POST">

        @csrf

        <div class="card-body">

            @include('transportes.veiculos._form')

        </div>

    </form>

</div>

@stop


@section('css')
<style>
    /* =========================================================
       CADASTRO DE VEÍCULO — V2
       Layout mais moderno, compacto e visualmente diferente.
       Apenas CSS: _form, rota, campos e JS continuam intactos.
       ========================================================= */

    .content-header {
        padding: 5px 0 12px;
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
        font-size: 1.38rem;
        font-weight: 700;
        line-height: 1.15;
    }

    .content-header h1 i {
        width: 39px;
        height: 39px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 9px;
        background: #e8f2ff;
        color: #0d6efd !important;
        font-size: 18px;
    }

    .content-header small {
        display: block;
        margin: 5px 0 0 48px;
        color: #64748b !important;
        font-size: .73rem;
    }

    /* Painel principal */
    .content > .card {
        margin: 0;
        border: 1px solid #dbe5ee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .07);
        overflow: hidden;
    }

    /* Cabeçalho do painel */
    .content > .card > .card-header {
        position: relative;
        min-height: 53px;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: linear-gradient(135deg, #eaf8ef 0%, #f7fcf9 55%, #fff 100%);
        border-bottom: 1px solid #dfece4;
        border-top: 3px solid #16a34a;
    }

    .content > .card > .card-header::after {
        content: "";
        position: absolute;
        left: 15px;
        bottom: -1px;
        width: 72px;
        height: 3px;
        border-radius: 3px 3px 0 0;
        background: #16a34a;
    }

    .content > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #166534;
        font-size: .9rem;
        font-weight: 700;
    }

    .content > .card > .card-header .card-title i {
        width: 29px;
        height: 29px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 7px;
        background: #16a34a;
        color: #fff !important;
        font-size: .72rem;
    }

    /* Área do formulário */
    .content > .card > form > .card-body {
        padding: 17px 17px 0;
        background: #f8fafc;
    }

    /* Primeira linha: quatro campos */
    .content > .card > form > .card-body > .row:first-child {
        margin: 0;
        padding: 13px 13px 3px;
        border: 1px solid #e1e8ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .035);
    }

    .content > .card > form > .card-body > .row:first-child > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
    }

    /* Segunda linha: observação + ativo */
    .content > .card > form > .card-body > .row:nth-child(2) {
        margin: 12px 0 0;
        padding: 13px;
        border: 1px solid #e1e8ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 6px rgba(15, 23, 42, .035);
    }

    .content > .card > form > .card-body > .row:nth-child(2) > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
    }

    /* Labels */
    .content form label {
        display: block;
        margin-bottom: 6px;
        color: #334155;
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .05px;
    }

    .content form .form-group {
        margin-bottom: 10px;
    }

    .content form .text-danger {
        color: #dc3545 !important;
    }

    /* Inputs */
    .content form .form-control {
        height: 38px;
        padding: 7px 10px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: .74rem;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, .025);
        transition:
            border-color .15s ease,
            box-shadow .15s ease,
            transform .15s ease;
    }

    .content form .form-control:hover {
        border-color: #aebdcb;
    }

    .content form .form-control:focus {
        border-color: #4d9bea;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .09);
        outline: none;
    }

    .content form input[name="placa"] {
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .7px;
    }

    .content form input[name="capacidade"] {
        text-align: center;
        font-weight: 600;
    }

    /* Observação */
    .content form textarea.form-control {
        height: 82px;
        min-height: 82px;
        resize: vertical;
        line-height: 1.4;
    }

    /* Campo Ativo em formato de mini painel */
    .content form .custom-control {
        min-height: 38px;
        display: flex;
        align-items: center;
        padding: 8px 11px 8px 2.35rem;
        border: 1px solid #dbe5ee;
        border-radius: 7px;
        background: #f8fafc;
    }

    .content form .custom-control-label {
        padding-top: 1px;
        color: #334155;
        font-size: .73rem;
        font-weight: 700;
        cursor: pointer;
    }

    .content form .custom-control-label::before {
        top: .52rem;
    }

    .content form .custom-control-label::after {
        top: calc(.52rem + 2px);
    }

    .content form .custom-control-input:checked ~ .custom-control-label::before {
        border-color: #16a34a;
        background-color: #16a34a;
    }

    /* Rodapé original do _form */
    .content > .card > form > .card-body > .card-footer {
        margin: 14px -17px 0;
        padding: 11px 17px;
        border-top: 1px solid #e0e7ef;
        background: #fff !important;
        text-align: right;
    }

    .content form .card-footer .btn {
        min-height: 36px;
        padding: 7px 14px;
        margin-left: 5px;
        border: 0;
        border-radius: 6px;
        font-size: .74rem;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content form .card-footer .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 8px rgba(15, 23, 42, .12);
    }

    .content form .card-footer .btn-success {
        background: #16a34a;
        border-color: #16a34a;
    }

    .content form .card-footer .btn-success:hover {
        background: #15803d;
    }

    .content form .card-footer .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    /* Erros */
    .content form .invalid-feedback {
        margin-top: 4px;
        font-size: .65rem;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 1.08rem;
        }

        .content-header h1 i {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
            font-size: 16px;
        }

        .content-header small {
            margin-left: 43px;
            font-size: .67rem;
        }

        .content > .card > form > .card-body {
            padding: 11px 10px 0;
        }

        .content > .card > form > .card-body > .row:first-child,
        .content > .card > form > .card-body > .row:nth-child(2) {
            margin-left: 0;
            margin-right: 0;
            padding: 10px 8px 2px;
        }

        .content > .card > form > .card-body > .row:nth-child(2) {
            margin-top: 9px;
        }

        .content > .card > form > .card-body > .row:first-child > [class*="col-"],
        .content > .card > form > .card-body > .row:nth-child(2) > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }

        .content > .card > form > .card-body > .card-footer {
            margin: 10px -10px 0;
            padding: 10px;
        }

        .content form .card-footer .btn {
            width: 100%;
            margin: 0 0 6px;
        }
    }
</style>
@stop

