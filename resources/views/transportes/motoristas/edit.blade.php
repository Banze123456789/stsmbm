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

    .card-light {

        border: 1px solid #dee2e6;

    }


    .card-light > .card-header {

        background-color: #f8f9fa;

    }


    .form-group label {

        font-weight: 600;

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