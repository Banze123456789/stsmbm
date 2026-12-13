@extends('adminlte::page')

@section('title', 'Editar Motorista')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-id-card text-warning"></i>

            Editar Cadastro

        </h1>

        <small class="text-muted">

            Atualização dos dados do motorista ou motoboy.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.motoristas.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


<form
    action="{{ route('transportes.motoristas.update', $motorista->id) }}"
    method="POST">

    @csrf

    @method('PUT')


    <div class="card card-warning card-outline">


        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-user-edit"></i>

                Dados do Cadastro

            </h3>

        </div>


        <div class="card-body">


            @if($errors->any())

                <div class="alert alert-danger">

                    <h5>

                        <i class="fas fa-exclamation-triangle"></i>

                        Atenção

                    </h5>

                    <ul class="mb-0">

                        @foreach($errors->all() as $erro)

                            <li>{{ $erro }}</li>

                        @endforeach

                    </ul>

                </div>

            @endif


            {{-- ================================================= --}}
            {{-- TIPO --}}
            {{-- ================================================= --}}

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label for="tipo">

                            Tipo de Cadastro

                            <span class="text-danger">*</span>

                        </label>


                        <select
                            name="tipo"
                            id="tipo"
                            class="form-control"
                            required>

                            <option value="">

                                Selecione...

                            </option>


                            <option
                                value="MOTORISTA"
                                {{ old('tipo', $motorista->tipo ?? 'MOTORISTA') == 'MOTORISTA' ? 'selected' : '' }}>

                                Motorista

                            </option>


                            <option
                                value="MOTOBOY"
                                {{ old('tipo', $motorista->tipo) == 'MOTOBOY' ? 'selected' : '' }}>

                                Motoboy

                            </option>

                        </select>

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- DADOS PESSOAIS --}}
            {{-- ================================================= --}}

            <div class="row">


                <div class="col-md-8">

                    <div class="form-group">

                        <label>

                            Nome

                            <span class="text-danger">*</span>

                        </label>


                        <input
                            type="text"
                            name="nome"
                            class="form-control"
                            value="{{ old('nome', $motorista->nome) }}"
                            maxlength="150"
                            required>

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="form-group">

                        <label>

                            Telefone

                        </label>


                        <input
                            type="text"
                            name="telefone"
                            class="form-control"
                            value="{{ old('telefone', $motorista->telefone) }}"
                            maxlength="30">

                    </div>

                </div>


            </div>


            {{-- ================================================= --}}
            {{-- HABILITAÇÃO --}}
            {{-- ================================================= --}}

            <div class="card card-light mt-3">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-id-card"></i>

                        Habilitação

                    </h3>

                </div>


                <div class="card-body">


                    <div class="row">


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>

                                    CNH

                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="text"
                                    name="cnh"
                                    class="form-control"
                                    value="{{ old('cnh', $motorista->cnh) }}"
                                    maxlength="30"
                                    required>

                            </div>

                        </div>


                        <div class="col-md-6">

                            <div class="form-group">

                                <label>

                                    Validade da CNH

                                    <span class="text-danger">*</span>

                                </label>


                                <input
                                    type="date"
                                    name="validade_cnh"
                                    class="form-control"
                                    value="{{ old(
                                        'validade_cnh',
                                        $motorista->validade_cnh
                                            ? \Carbon\Carbon::parse($motorista->validade_cnh)->format('Y-m-d')
                                            : ''
                                    ) }}"
                                    required>

                            </div>

                        </div>


                    </div>


                    <div
                        id="alerta-motoboy"
                        class="alert alert-info"
                        style="display:none;">

                        <i class="fas fa-motorcycle"></i>

                        <strong>Cadastro de Motoboy</strong>

                        <br>

                        Este cadastro poderá ser utilizado para
                        selecionar o motoboy durante o agendamento
                        de serviços.

                    </div>


                </div>

            </div>


            {{-- ================================================= --}}
            {{-- STATUS --}}
            {{-- ================================================= --}}

            <div class="form-group mt-3">

                <div class="custom-control custom-switch">

                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="ativo"
                        name="ativo"
                        value="1"
                        {{ old('ativo', $motorista->ativo) ? 'checked' : '' }}>


                    <label
                        class="custom-control-label"
                        for="ativo">

                        Cadastro ativo

                    </label>

                </div>

            </div>


        </div>


        {{-- ================================================= --}}
        {{-- RODAPÉ --}}
        {{-- ================================================= --}}

        <div class="card-footer text-right">


            <a
                href="{{ route('transportes.motoristas.index') }}"
                class="btn btn-secondary">

                <i class="fas fa-times"></i>

                Cancelar

            </a>


            <button
                type="submit"
                class="btn btn-success">

                <i class="fas fa-save"></i>

                Atualizar Cadastro

            </button>


        </div>


    </div>


</form>

@stop


@section('css')
<style>
    /* =========================================================
       SIS20 — MOTORISTAS / MOTOBOYS
       Cadastro e edição
       Padrão visual moderno, compacto e responsivo.
       Somente apresentação/CSS.
       ========================================================= */

    .content-header {
        padding: 5px 0 11px;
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
        font-size: 18px !important;
    }

    .content-header small,
    .content-header .text-muted {
        display: block;
        margin: 4px 0 0 49px;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content-header .btn {
        min-height: 36px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content-header .btn i,
    .content form .btn i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .content-header .btn:hover,
    .content form .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    /* Card principal */
    .content > form > .card {
        margin: 0;
        border: 1px solid #dbe5ee;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 5px 18px rgba(15, 23, 42, .07);
        overflow: hidden;
    }

    .content > form > .card > .card-header {
        min-height: 53px;
        display: flex;
        align-items: center;
        padding: 10px 15px;
        background: linear-gradient(135deg, #eaf4ff 0%, #f7fbff 55%, #fff 100%);
        border-top: 3px solid #0d6efd;
        border-bottom: 1px solid #dfe8f0;
    }

    .content > form > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #173b68;
        font-size: 15px !important;
        font-weight: 700;
        line-height: 1.25;
    }

    .content > form > .card > .card-header .card-title i {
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

    .content > form > .card > .card-body {
        padding: 16px 17px 5px;
        background: #f8fafc;
        font-size: 12.5px;
    }

    /* Bloco de dados */
    .content > form > .card > .card-body > .row:first-of-type {
        margin: 0;
        padding: 13px 13px 2px;
        border: 1px solid #e0e7ef;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .035);
    }

    .content > form > .card > .card-body > .row:first-of-type > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
    }

    /* Habilitação */
    .content form .card-light {
        margin-top: 12px !important;
        border: 1px solid #dfe7ee;
        border-top: 3px solid #7657d9;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .content form .card-light > .card-header {
        min-height: 48px;
        display: flex;
        align-items: center;
        padding: 9px 13px;
        background: linear-gradient(90deg, #f4f1ff 0%, #fff 100%);
        border-bottom: 1px solid #e7e2f7;
    }

    .content form .card-light > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #3f326f;
        font-size: 15px !important;
        font-weight: 700;
    }

    .content form .card-light > .card-header .card-title i {
        color: #7657d9;
        font-size: 13px !important;
    }

    .content form .card-light > .card-body {
        padding: 12px 13px 2px;
        background: #fff;
    }

    /* Campos */
    .content form .form-group {
        margin-bottom: 10px;
    }

    .content form label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px !important;
        font-weight: 700;
        line-height: 1.3;
    }

    .content form .form-control,
    .content form input.form-control,
    .content form select.form-control,
    .content form textarea.form-control {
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

    .content form .custom-control {
        min-height: 38px;
        display: flex;
        align-items: center;
    }

    .content form .custom-control-label {
        color: #334155;
        font-size: 12px !important;
        font-weight: 700;
        cursor: pointer;
    }

    .content form .custom-control-label::before {
        top: .42rem;
    }

    .content form .custom-control-label::after {
        top: calc(.42rem + 2px);
    }

    .content form .form-text,
    .content form small {
        color: #64748b;
        font-size: 11px !important;
        line-height: 1.4;
    }

    /* Alerta dinâmica */
    .content form #alerta-motoboy {
        margin: 3px 0 8px;
        padding: 8px 11px;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content form #alerta-motoboy strong {
        font-size: 12px;
    }

    /* Erros */
    .content form .invalid-feedback,
    .content .alert {
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content .alert {
        margin-bottom: 11px;
        padding: 9px 11px;
        border-radius: 6px;
    }

    .content .alert h5 {
        margin-bottom: 5px;
        font-size: 13px !important;
    }

    .content .alert ul {
        padding-left: 18px;
    }

    /* Rodapé */
    .content > form > .card > .card-footer {
        padding: 11px 17px;
        border-top: 1px solid #dfe7ee;
        background: #fff;
        text-align: right;
    }

    .content form .card-footer .btn {
        min-height: 36px;
        padding: 7px 14px;
        margin-left: 5px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content form .card-footer .btn-success {
        background: #16a34a;
        border-color: #16a34a;
    }

    .content form .card-footer .btn-success:hover {
        background: #15803d;
    }

    .content form .card-footer .btn-secondary,
    .content-header .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {

        .content-header {
            padding-bottom: 10px;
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
            margin-left: 45px;
            font-size: 12px !important;
        }

        .content-header .btn {
            width: 100%;
            margin-top: 7px;
        }

        .content > form > .card > .card-body {
            padding: 11px 10px 4px;
        }

        .content > form > .card > .card-body > .row:first-of-type {
            padding: 10px 8px 2px;
        }

        .content > form > .card > .card-body > .row:first-of-type > [class*="col-"] {
            padding-left: 4px;
            padding-right: 4px;
        }

        .content form .card-light {
            margin-top: 9px !important;
        }

        .content form .card-light > .card-body {
            padding: 10px 8px 2px;
        }

        .content > form > .card > .card-footer {
            padding: 10px;
        }

        .content form .card-footer .btn {
            width: 100%;
            margin: 0 0 6px;
        }
    }
</style>

@stop


@section('js')

<script>

$(function() {


    function atualizarTipo() {

        let tipo = $('#tipo').val();


        if (tipo === 'MOTOBOY') {

            $('#alerta-motoboy').slideDown(200);

        } else {

            $('#alerta-motoboy').slideUp(200);

        }

    }


    $('#tipo').on('change', function() {

        atualizarTipo();

    });


    atualizarTipo();

});

</script>

@stop