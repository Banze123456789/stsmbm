@extends('adminlte::page')

@section('title', 'Editar Veículo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-edit text-warning"></i>

            Editar Veículo

        </h1>

        <small class="text-muted">

            Atualize as informações do veículo.

        </small>

    </div>

</div>

@stop


@section('content')

<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-car-side"></i>

            {{ $veiculo->descricao }}

        </h3>

    </div>

    <form
        action="{{ route('transportes.veiculos.update', $veiculo->id) }}"
        method="POST"
    >

        @csrf

        @method('PUT')

        <div class="card-body">

            @include('transportes.veiculos._form')

        </div>

    </form>

</div>

@stop


@section('css')
<style>
    /* =========================================================
       EDITAR VEÍCULO
       Visual moderno, compacto e alinhado ao Cadastro
       Somente apresentação — formulário original preservado
       ========================================================= */

    .content-header {
        padding: 5px 0 10px;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        gap: 9px;
        margin: 0;
        color: #172554;
        font-size: 1.34rem;
        font-weight: 700;
        line-height: 1.15;
    }

    .content-header h1 i {
        width: 38px;
        height: 38px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin: 0;
        border-radius: 9px;
        background: #fff4cc;
        color: #f0ad00 !important;
        font-size: 17px;
    }

    .content-header small {
        display: block;
        margin: 4px 0 0 47px;
        color: #64748b !important;
        font-size: .71rem;
    }

    /* Card principal */
    .content > .card {
        margin: 0;
        border: 1px solid #dbe5ee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .07);
        overflow: hidden;
    }

    /* Cabeçalho do veículo */
    .content > .card > .card-header {
        min-height: 52px;
        display: flex;
        align-items: center;
        padding: 9px 15px;
        background: linear-gradient(135deg, #eef6ff 0%, #f8fbff 55%, #fff 100%);
        border-top: 3px solid #0d6efd;
        border-bottom: 1px solid #dfe8f0;
    }

    .content > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #173b68;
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
        background: #0d6efd;
        color: #fff;
        font-size: .72rem;
    }

    /* Área onde o _form é incluído */
    .content > .card > form > .card-body {
        padding: 16px 17px 0;
        background: #f8fafc;
    }

    /* Primeiro bloco de campos */
    .content > .card > form > .card-body > .row:first-child {
        margin: 0;
        padding: 13px 13px 2px;
        border: 1px solid #e0e7ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
    }

    .content > .card > form > .card-body > .row:first-child > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
    }

    /* Segundo bloco */
    .content > .card > form > .card-body > .row:nth-child(2) {
        margin: 11px 0 0;
        padding: 12px 13px 2px;
        border: 1px solid #e0e7ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
    }

    .content > .card > form > .card-body > .row:nth-child(2) > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
    }

    /* Labels */
    .content form label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: .69rem;
        font-weight: 700;
    }

    .content form .form-group {
        margin-bottom: 9px;
    }

    /* Inputs */
    .content form .form-control {
        height: 37px;
        padding: 6px 9px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: .73rem;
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

    .content form textarea.form-control {
        height: 76px;
        min-height: 76px;
        resize: vertical;
        line-height: 1.4;
    }

    /* Placa e capacidade */
    .content form input[name="placa"] {
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: .6px;
    }

    .content form input[name="capacidade"] {
        text-align: center;
        font-weight: 600;
    }

    /* Ativo */
    .content form .custom-control {
        min-height: 37px;
        display: flex;
        align-items: center;
        padding: 7px 10px 7px 2.35rem;
        border: 1px solid #dbe5ee;
        border-radius: 7px;
        background: #f8fafc;
    }

    .content form .custom-control-label {
        padding-top: 1px;
        color: #334155;
        font-size: .72rem;
        font-weight: 700;
        cursor: pointer;
    }

    .content form .custom-control-label::before {
        top: .48rem;
    }

    .content form .custom-control-label::after {
        top: calc(.48rem + 2px);
    }

    .content form .custom-control-input:checked ~ .custom-control-label::before {
        border-color: #16a34a;
        background-color: #16a34a;
    }

    /* Rodapé/botões */
    .content form .card-footer {
        margin: 13px -17px 0;
        padding: 10px 17px;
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

    .content form .card-footer .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .content form .invalid-feedback,
    .content form .text-danger {
        margin-top: 3px;
        font-size: .64rem;
    }

    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 1.08rem;
        }

        .content-header h1 i {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
        }

        .content-header small {
            margin-left: 43px;
            font-size: .66rem;
        }

        .content > .card > form > .card-body {
            padding: 10px 9px 0;
        }

        .content > .card > form > .card-body > .row:first-child,
        .content > .card > form > .card-body > .row:nth-child(2) {
            margin-left: 0;
            margin-right: 0;
            padding: 10px 7px 2px;
        }

        .content > .card > form > .card-body > .row:nth-child(2) {
            margin-top: 8px;
        }

        .content > .card > form > .card-body > .row:first-child > [class*="col-"],
        .content > .card > form > .card-body > .row:nth-child(2) > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }

        .content form .card-footer {
            margin: 10px -9px 0;
            padding: 9px;
        }

        .content form .card-footer .btn {
            width: 100%;
            margin: 0 0 6px;
        }
    }
</style>
@stop

