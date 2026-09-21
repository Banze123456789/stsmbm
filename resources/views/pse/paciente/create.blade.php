@extends('adminlte::page')

@section('title', 'Novo Paciente - PSE')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1 class="m-0">

            <i class="fas fa-user-plus text-success mr-2"></i>

            Novo Paciente

        </h1>

        <small class="text-muted">

            Cadastro do paciente pelo PSE

        </small>

    </div>

</div>

@stop


@section('content')


<form
    action="{{ route('pse.paciente.store') }}"
    method="POST"
    id="formPsePaciente">

    @csrf


    {{-- =========================================================
         ID DA AVALIAÇÃO PSE
         ========================================================= --}}

    <input
        type="hidden"
        name="avaliacao_id"
        value="{{ $avaliacaoId }}">


    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-user mr-2"></i>

                Identificação do Paciente

            </h3>

        </div>


        <div class="card-body">


            <div class="row">


                {{-- =================================================
                     NOME
                     ================================================= --}}

                <div class="col-md-6">

                    <div class="form-group">

                        <label for="paciente">

                            Nome do Paciente

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="paciente"
                            id="paciente"
                            class="form-control"
                            value="{{ old('paciente') }}"
                            required>

                    </div>

                </div>


                {{-- =================================================
                     NOME SOCIAL
                     ================================================= --}}

                <div class="col-md-6">

                    <div class="form-group">

                        <label for="nomesocial">

                            Nome Social

                        </label>

                        <input
                            type="text"
                            name="nomesocial"
                            id="nomesocial"
                            class="form-control"
                            value="{{ old('nomesocial') }}">

                    </div>

                </div>


                {{-- =================================================
                     CARTÃO SUS
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="cartaosus">

                            Cartão SUS

                        </label>

                        <input
                            type="text"
                            name="cartaosus"
                            id="cartaosus"
                            class="form-control"
                            value="{{ old('cartaosus') }}">

                    </div>

                </div>


                {{-- =================================================
                     CPF
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="cpf">

                            CPF

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="text"
                            name="cpf"
                            id="cpf"
                            class="form-control"
                            inputmode="numeric"
                            maxlength="11"
                            value="{{ old('cpf') }}"
                            required>

                    </div>

                </div>


            </div>


            <div class="row">


                {{-- =================================================
                     DATA NASCIMENTO
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="datanascimento">

                            Data de Nascimento

                            <span class="text-danger">*</span>

                        </label>

                        <input
                            type="date"
                            name="datanascimento"
                            id="datanascimento"
                            class="form-control"
                            value="{{ old('datanascimento') }}"
                            required>

                    </div>

                </div>


                {{-- =================================================
                     SEXO
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="sexo">

                            Sexo

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            name="sexo"
                            id="sexo"
                            class="form-control"
                            required>

                            <option value="">

                                Selecione

                            </option>

                            <option
                                value="M"
                                {{ old('sexo') == 'M' ? 'selected' : '' }}>

                                Masculino

                            </option>

                            <option
                                value="F"
                                {{ old('sexo') == 'F' ? 'selected' : '' }}>

                                Feminino

                            </option>

                        </select>

                    </div>

                </div>


                {{-- =================================================
                     RAÇA / COR
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="siaracacorid">

                            Raça/Cor

                        </label>

                        <select
                            name="siaracacorid"
                            id="siaracacorid"
                            class="form-control">

                            <option value="">

                                Selecione

                            </option>


                            @foreach($siaracacors as $cor)

                                <option
                                    value="{{ $cor->siaracacorid }}"
                                    {{ old('siaracacorid') == $cor->siaracacorid
                                        ? 'selected'
                                        : ''
                                    }}>

                                    {{ $cor->siaracacordc }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- =================================================
                     OPERADORA
                     ================================================= --}}

                <div class="col-md-3">

                    <div class="form-group">

                        <label for="operadoraid">

                            Operadora

                        </label>

                        <select
                            name="operadoraid"
                            id="operadoraid"
                            class="form-control">

                            <option value="">

                                Selecione

                            </option>


                            @foreach($operadoras as $operadora)

                                <option
                                    value="{{ $operadora->operadoraid }}"
                                    {{ old('operadoraid') == $operadora->operadoraid
                                        ? 'selected'
                                        : ''
                                    }}>

                                    {{ $operadora->operadora }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


            </div>


        </div>

    </div>


    {{-- =========================================================
         ENDEREÇO
         ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-map-marker-alt mr-2"></i>

                Endereço

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-8">

                    <div class="form-group">

                        <label for="endereco">

                            Endereço

                        </label>

                        <input
                            type="text"
                            name="endereco"
                            id="endereco"
                            class="form-control"
                            value="{{ old('endereco') }}">

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label for="numero">

                            Número

                        </label>

                        <input
                            type="text"
                            name="numero"
                            id="numero"
                            class="form-control"
                            value="{{ old('numero') }}">

                    </div>

                </div>


                <div class="col-md-2">

                    <div class="form-group">

                        <label for="cep">

                            CEP

                        </label>

                        <input
                            type="text"
                            name="cep"
                            id="cep"
                            class="form-control"
                            value="{{ old('cep') }}">

                    </div>

                </div>


                <div class="col-md-5">

                    <div class="form-group">

                        <label for="complemento">

                            Complemento

                        </label>

                        <input
                            type="text"
                            name="complemento"
                            id="complemento"
                            class="form-control"
                            value="{{ old('complemento') }}">

                    </div>

                </div>


                <div class="col-md-7">

                    <div class="form-group">

                        <label for="bairro">

                            Bairro

                        </label>

                        <input
                            type="text"
                            name="bairro"
                            id="bairro"
                            class="form-control"
                            value="{{ old('bairro') }}">

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         CONTATO
         ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-phone mr-2"></i>

                Contato

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label for="telefone">

                            Telefone

                        </label>

                        <input
                            type="text"
                            name="telefone"
                            id="telefone"
                            class="form-control"
                            value="{{ old('telefone') }}">

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="form-group">

                        <label for="celular">

                            Celular

                        </label>

                        <input
                            type="text"
                            name="celular"
                            id="celular"
                            class="form-control"
                            value="{{ old('celular') }}">

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="form-group">

                        <label for="documento">

                            Documento

                        </label>

                        <input
                            type="text"
                            name="documento"
                            id="documento"
                            class="form-control"
                            value="{{ old('documento') }}">

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         DADOS COMPLEMENTARES
         ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-info-circle mr-2"></i>

                Dados Complementares

            </h3>

        </div>


        <div class="card-body">

            <div class="row">

                <div class="col-md-8">

                    <div class="form-group">

                        <label for="mae">

                            Nome da Mãe

                        </label>

                        <input
                            type="text"
                            name="mae"
                            id="mae"
                            class="form-control"
                            value="{{ old('mae') }}">

                    </div>

                </div>


                <div class="col-md-4">

                    <div class="form-group">

                        <label for="gestante">

                            Gestante

                        </label>

                        <select
                            name="gestante"
                            id="gestante"
                            class="form-control">

                            <option
                                value="0"
                                {{ old('gestante', 0) == 0 ? 'selected' : '' }}>

                                Não

                            </option>

                            <option
                                value="1"
                                {{ old('gestante', 0) == 1 ? 'selected' : '' }}>

                                Sim

                            </option>

                        </select>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =========================================================
         BOTÕES
         ========================================================= --}}

    <div class="card">

        <div class="card-body">

            <div class="d-flex justify-content-end">


                @if($avaliacaoId)

                    <a
                        href="{{ route('pse.edit', $avaliacaoId) }}"
                        class="btn btn-secondary mr-2">

                        <i class="fas fa-arrow-left"></i>

                        Voltar

                    </a>

                @else

                    <a
                        href="{{ route('pse.create') }}"
                        class="btn btn-secondary mr-2">

                        <i class="fas fa-arrow-left"></i>

                        Voltar

                    </a>

                @endif


                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="fas fa-save"></i>

                    Salvar Paciente

                </button>


            </div>

        </div>

    </div>


</form>

@stop


@section('js')

<script>

$(document).ready(function () {


    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÃO MATEMÁTICA DO CPF
    |--------------------------------------------------------------------------
    */

    function validarCPF(cpf) {

        cpf = String(cpf || '')
            .replace(/\D/g, '');

        if (cpf.length !== 11) {

            return false;

        }

        if (/^(\d)\1{10}$/.test(cpf)) {

            return false;

        }

        let soma = 0;


        for (let i = 0; i < 9; i++) {

            soma +=
                parseInt(
                    cpf.charAt(i),
                    10
                ) *
                (10 - i);

        }


        let resto = soma % 11;

        let digito1 =
            resto < 2
                ? 0
                : 11 - resto;


        if (
            parseInt(
                cpf.charAt(9),
                10
            ) !== digito1
        ) {

            return false;

        }


        soma = 0;


        for (let i = 0; i < 10; i++) {

            soma +=
                parseInt(
                    cpf.charAt(i),
                    10
                ) *
                (11 - i);

        }


        resto = soma % 11;


        let digito2 =
            resto < 2
                ? 0
                : 11 - resto;


        return (
            parseInt(
                cpf.charAt(10),
                10
            ) === digito2
        );

    }


    /*
    |--------------------------------------------------------------------------
    | VALIDAÇÃO DO CPF NO FORMULÁRIO
    |--------------------------------------------------------------------------
    */

    function validarCPFFormulario() {

        let campo =
            $("#cpf");

        let cpf =
            $.trim(
                campo.val()
            );


        $("#erro-cpf")
            .remove();


        campo.removeClass(
            'is-invalid'
        );


        if (cpf === '') {

            campo.addClass(
                'is-invalid'
            );

            campo.after(
                '<div id="erro-cpf" class="text-danger mt-1">' +
                'Informe o CPF.' +
                '</div>'
            );

            return false;

        }


        if (!validarCPF(cpf)) {

            campo.addClass(
                'is-invalid'
            );

            campo.after(
                '<div id="erro-cpf" class="text-danger mt-1">' +
                'Informe um CPF válido.' +
                '</div>'
            );

            return false;

        }


        return true;

    }


    $("#formPsePaciente").on(
        "submit",
        function (event) {

            if (!validarCPFFormulario()) {

                event.preventDefault();

                return false;

            }

            return true;

        }
    );

});

</script>

@stop