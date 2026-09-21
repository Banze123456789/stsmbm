@extends('adminlte::page')

@section('title', 'Novo Registro - Banco de Dentes')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-tooth mr-2"></i>
                Banco de Dentes
            </h1>

            <p class="text-muted mb-0">
                Novo registro de dente extraído
            </p>
        </div>

        <div class="mt-2 mt-md-0">
            <a href="{{ route('banco-dentes.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

    @if($errors->any())
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-triangle mr-1"></i>

            <strong>Verifique os dados informados.</strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST"
          action="{{ route('banco-dentes.store') }}"
          id="formBancoDente">

        @csrf

        <div class="card card-outline card-primary">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-edit mr-1"></i>
                    Dados da extração
                </h3>
            </div>

            <div class="card-body">

                {{-- PACIENTE --}}
                <div class="card card-light">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-user-injured mr-1"></i>
                            Paciente
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-12 col-md-8">

                                <div class="form-group" style="position: relative;">

                                    <label for="buscar_paciente">
                                        Buscar paciente
                                        <span class="text-danger">*</span>
                                    </label>

                                    <div class="input-group">

                                        <input type="text"
                                               id="buscar_paciente"
                                               class="form-control"
                                               placeholder="Digite nome, CPF ou CNS"
                                               autocomplete="off">

                                        <div class="input-group-append">
                                            <span class="input-group-text">
                                                <i class="fas fa-search"></i>
                                            </span>
                                        </div>

                                    </div>

                                    <small class="form-text text-muted">
                                        Digite pelo menos parte do nome, CPF ou CNS.
                                    </small>

                                </div>

                                <input type="hidden"
                                       name="idpaciente"
                                       id="idpaciente"
                                       value="{{ old('idpaciente') }}">

                            </div>

                        </div>

                        {{-- DADOS DO PACIENTE SELECIONADO --}}
                        <div id="dadosPaciente"
                             class="patient-info-card"
                             style="display: none;">

                            <div class="row">

                                <div class="col-12 col-md-6">
                                    <div class="info-item">
                                        <span class="info-label">
                                            Nome completo
                                        </span>

                                        <strong id="paciente_nome">
                                            -
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <div class="info-item">
                                        <span class="info-label">
                                            Data de nascimento
                                        </span>

                                        <strong id="paciente_nascimento">
                                            -
                                        </strong>
                                    </div>
                                </div>

                                <div class="col-12 col-md-3">
                                    <div class="info-item">
                                        <span class="info-label">
                                            CPF
                                        </span>

                                        <strong id="paciente_cpf">
                                            -
                                        </strong>
                                    </div>
                                </div>

                            </div>

                        </div>

                        {{-- PACIENTE NÃO ENCONTRADO --}}
                        <div id="pacienteNaoEncontrado"
                             class="alert alert-warning mt-3"
                             style="display: none;">

                            <div class="d-flex align-items-start">

                                <i class="fas fa-user-times mr-2 mt-1"></i>

                                <div>

                                    <strong>
                                        Paciente não localizado.
                                    </strong>

                                    <p class="mb-2">
                                        Não encontramos um paciente com os
                                        dados informados.
                                    </p>

                                    <a href="{{ route('pacientes.create') }}"
                                       target="_blank"
                                       class="btn btn-sm btn-warning">
                                        <i class="fas fa-user-plus mr-1"></i>
                                        Cadastrar novo paciente
                                    </a>

                                </div>

                            </div>

                        </div>

                        <div id="erroPaciente"
                             class="alert alert-danger mt-3"
                             style="display: none;">
                        </div>

                    </div>

                </div>


                {{-- DADOS DA EXTRAÇÃO --}}
                <div class="row">

                    {{-- DATA --}}
                    <div class="col-12 col-md-4">

                        <div class="form-group">

                            <label for="data_extracao">
                                Data da extração
                                <span class="text-danger">*</span>
                            </label>

                            <input type="date"
                                   name="data_extracao"
                                   id="data_extracao"
                                   class="form-control @error('data_extracao') is-invalid @enderror"
                                   value="{{ old('data_extracao', date('Y-m-d')) }}"
                                   required>

                            @error('data_extracao')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>


                    {{-- TCLE --}}
                    <div class="col-12 col-md-4">

                        <div class="form-group">

                            <label for="tcle_pep">
                                TCLE registrado em PEP?
                                <span class="text-danger">*</span>
                            </label>

                            <select name="tcle_pep"
                                    id="tcle_pep"
                                    class="form-control @error('tcle_pep') is-invalid @enderror"
                                    required>

                                <option value="">
                                    Selecione
                                </option>

                                <option value="1"
                                    {{ old('tcle_pep') === '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                                <option value="0"
                                    {{ old('tcle_pep') === '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                            </select>

                            @error('tcle_pep')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror

                        </div>

                    </div>

                </div>


                {{-- DENTES --}}
                <div class="form-group">

                    <label for="dentes_extraidos">
                        Dentes extraídos
                        <span class="text-danger">*</span>
                    </label>

                    <input type="text"
                           name="dentes_extraidos"
                           id="dentes_extraidos"
                           class="form-control @error('dentes_extraidos') is-invalid @enderror"
                           value="{{ old('dentes_extraidos') }}"
                           placeholder="Ex.: 11, 12, 21"
                           required>

                    <small class="form-text text-muted">
                        Informe os números dos dentes extraídos.
                    </small>

                    @error('dentes_extraidos')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>


                {{-- OBSERVAÇÕES --}}
                <div class="form-group">

                    <label for="observacoes">
                        Observação
                    </label>

                    <textarea name="observacoes"
                              id="observacoes"
                              rows="4"
                              class="form-control @error('observacoes') is-invalid @enderror"
                              placeholder="Informe alguma observação, se necessário.">{{ old('observacoes') }}</textarea>

                    @error('observacoes')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror

                </div>

            </div>


            <div class="card-footer d-flex justify-content-end flex-wrap">

                <a href="{{ route('banco-dentes.index') }}"
                   class="btn btn-secondary mr-2 mb-2">
                    <i class="fas fa-times mr-1"></i>
                    Cancelar
                </a>

                <button type="submit"
                        class="btn btn-primary mb-2"
                        id="btnSalvar">

                    <i class="fas fa-save mr-1"></i>
                    Salvar Registro

                </button>

            </div>

        </div>

    </form>

@stop


@section('css')

<style>

    .patient-info-card {
        background: #f8f9fa;
        border: 1px solid #dee2e6;
        border-radius: 6px;
        padding: 15px;
    }

    .info-item {
        padding: 8px 5px;
    }

    .info-label {
        display: block;
        color: #6c757d;
        font-size: 0.82rem;
        margin-bottom: 3px;
    }

    .lista-pacientes-banco-dentes {
        position: absolute;
        z-index: 99999;
        left: 0;
        right: 0;
        background: #fff;
        border: 1px solid #ced4da;
        border-radius: 0 0 4px 4px;
        max-height: 300px;
        overflow-y: auto;
        box-shadow: 0 4px 8px rgba(0,0,0,.15);
    }

    .item-paciente-banco-dentes {
        padding: 9px 12px;
        cursor: pointer;
        border-bottom: 1px solid #eee;
        background: #fff;
    }

    .item-paciente-banco-dentes:hover {
        background: #f2f2f2;
    }

    .item-paciente-banco-dentes:last-child {
        border-bottom: none;
    }

    .ui-autocomplete {
        z-index: 99999 !important;
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    @media (max-width: 767.98px) {

        .content-header h1 {
            font-size: 1.35rem;
        }

        .card-body {
            padding: 0.85rem;
        }

        .patient-info-card {
            padding: 10px;
        }

        .info-item {
            border-bottom: 1px solid #dee2e6;
            padding: 8px 3px;
        }

        .info-item:last-child {
            border-bottom: none;
        }

    }

</style>

@stop


@section('js')

<script>

$(document).ready(function () {

    /*
     * Busca de pacientes.
     *
     * Consulta a rota existente por AJAX.
     * Pesquisa por nome, CPF ou Cartão SUS/CNS.
     */
    var timerBuscaPaciente = null;

    $('#buscar_paciente').on('keyup', function () {

        var campo = $(this);
        var termo = $.trim(campo.val());

        $('#idpaciente').val('');
        $('#dadosPaciente').hide();
        $('#pacienteNaoEncontrado').hide();
        $('#erroPaciente').hide();
        $('.lista-pacientes-banco-dentes').remove();

        clearTimeout(timerBuscaPaciente);

        if (termo.length < 2) {
            return;
        }

        timerBuscaPaciente = setTimeout(function () {

            $.ajax({
                url: "{{ route('banco-dentes.buscar-paciente') }}",
                method: "GET",
                dataType: "json",
                data: {
                    term: termo
                },

                success: function (data) {

                    $('.lista-pacientes-banco-dentes').remove();

                    if (!Array.isArray(data) || data.length === 0) {

                        $('#pacienteNaoEncontrado').show();

                        return;
                    }

                    var lista = $(
                        '<div class="lista-pacientes-banco-dentes"></div>'
                    );

                    $.each(data, function (index, item) {

                        var nome = item.paciente || '';
                        var cpf = item.cpf || '';
                        var sus = item.cartaosus || '';

                        var itemLista = $(
                            '<div class="item-paciente-banco-dentes">' +
                                '<div class="font-weight-bold nome-paciente"></div>' +
                                '<small class="text-muted dados-paciente"></small>' +
                            '</div>'
                        );

                        itemLista
                            .find('.nome-paciente')
                            .text(nome);

                        itemLista
                            .find('.dados-paciente')
                            .text(
                                'CPF: ' + (cpf || '-') +
                                ' | Cartão SUS: ' + (sus || '-')
                            );

                        itemLista.on('click', function () {

                            $('#buscar_paciente').val(nome);

                            $('#idpaciente')
                                .val(item.idpaciente);

                            $('#paciente_nome')
                                .text(nome || '-');

                            $('#paciente_nascimento')
                                .text(
                                    formatarData(
                                        item.datanascimento
                                    )
                                );

                            $('#paciente_cpf')
                                .text(cpf || '-');

                            $('#dadosPaciente').show();
                            $('#pacienteNaoEncontrado').hide();
                            $('#erroPaciente').hide();

                            lista.remove();
                        });

                        lista.append(itemLista);
                    });

                    $('#buscar_paciente')
                        .closest('.form-group')
                        .append(lista);
                },

                error: function (xhr) {

                    console.error(
                        'Erro na consulta de pacientes:',
                        xhr.status,
                        xhr.responseText
                    );

                    $('.lista-pacientes-banco-dentes').remove();

                    $('#idpaciente').val('');
                    $('#dadosPaciente').hide();
                    $('#pacienteNaoEncontrado').hide();

                    $('#erroPaciente')
                        .html(
                            '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                            'Não foi possível realizar a consulta do paciente.'
                        )
                        .show();
                }
            });

        }, 300);
    });


    /*
     * Fecha a lista ao clicar fora.
     */
    $(document).on('mousedown', function (event) {

        if (
            !$(event.target).closest(
                '#buscar_paciente, .lista-pacientes-banco-dentes'
            ).length
        ) {
            $('.lista-pacientes-banco-dentes').remove();
        }
    });


    /*
     * Se o usuário alterar manualmente o texto,
     * limpa o paciente anteriormente selecionado.
     */
    $('#buscar_paciente').on('input', function () {

        $('#idpaciente').val('');

        $('#dadosPaciente').hide();

        $('#pacienteNaoEncontrado').hide();

        $('#erroPaciente').hide();

    });


    /*
     * Formata data para dd/mm/yyyy.
     */
    function formatarData(data) {

        if (!data) {
            return '-';
        }

        var partes = String(data).substring(0, 10).split('-');

        if (partes.length !== 3) {
            return data;
        }

        return partes[2] + '/' +
               partes[1] + '/' +
               partes[0];
    }


    /*
     * Impede salvar sem selecionar um paciente.
     */
    $('#formBancoDente').on('submit', function (event) {

        if (!$('#idpaciente').val()) {

            event.preventDefault();

            $('#erroPaciente')
                .html(
                    '<i class="fas fa-exclamation-triangle mr-1"></i>' +
                    'Selecione um paciente antes de salvar o registro.'
                )
                .show();

            $('#buscar_paciente').focus();

            return false;
        }

        $('#btnSalvar')
            .prop('disabled', true);

    });

});

</script>

@stop