@extends('adminlte::page')

@section('title', 'Unificação Manual de Pacientes')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>
        <h1 class="m-0">
            <i class="fas fa-user-check text-primary mr-2"></i>
            Unificação Manual de Pacientes
        </h1>

        <small class="text-muted">
            Selecione o paciente principal e todos os cadastros que pertencem à mesma pessoa.
        </small>
    </div>

    <a
        href="{{ route('pacientes.unificacoes.index') }}"
        class="btn btn-secondary btn-sm"
    >
        <i class="fas fa-history mr-1"></i>
        Histórico
    </a>

</div>

@stop


@section('content')

{{-- ========================================================= --}}
{{-- MENSAGENS                                                  --}}
{{-- ========================================================= --}}

@if(session('success'))

    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-2"></i>
        {{ session('success') }}
    </div>

@endif


@if(session('error'))

    <div class="alert alert-danger">
        <i class="fas fa-exclamation-circle mr-2"></i>
        {{ session('error') }}
    </div>

@endif


@if($errors->any())

    <div class="alert alert-danger">

        <strong>
            <i class="fas fa-exclamation-triangle mr-2"></i>
            Verifique os dados informados.
        </strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>{{ $error }}</li>

            @endforeach

        </ul>

    </div>

@endif


{{-- ========================================================= --}}
{{-- AVISO                                                      --}}
{{-- ========================================================= --}}

<div class="card card-warning">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-exclamation-triangle mr-2"></i>

            Atenção

        </h3>

    </div>

    <div class="card-body">

        <p class="mb-1">

            A unificação manual deve ser utilizada somente quando
            os cadastros forem confirmados como pertencentes à mesma pessoa.

        </p>

        <p class="mb-0">

            <strong>
                O paciente principal será mantido.
                Todos os pacientes selecionados para unificação serão
                desativados e registrados individualmente no histórico.
            </strong>

        </p>

    </div>

</div>


{{-- ========================================================= --}}
{{-- PRINCIPAL                                                  --}}
{{-- ========================================================= --}}

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-star mr-2"></i>

            1. Paciente Principal

        </h3>

    </div>


    <div class="card-body">

        <form
            method="GET"
            action="{{ route('pacientes.unificacoes.manual') }}"
        >

            <input
                type="hidden"
                name="principal_id"
                id="principal_id"
                value="{{ $principal->idpaciente ?? '' }}"
            >

            <div class="form-group">

                <label for="principal">

                    Pesquisar paciente principal

                </label>

                <div class="input-group">

                    <input
                        type="text"
                        name="principal"
                        id="principal"
                        class="form-control"
                        value="{{ $principalBusca ?? '' }}"
                        placeholder="Informe ID, CPF, Cartão SUS ou nome"
                        autocomplete="off"
                    >

                    <div class="input-group-append">

                        <button
                            type="submit"
                            name="pesquisar_principal"
                            value="1"
                            class="btn btn-primary"
                        >

                            <i class="fas fa-search mr-1"></i>

                            Pesquisar

                        </button>

                    </div>

                </div>

                <small class="form-text text-muted">

                    Pesquise pelo ID, CPF, Cartão SUS ou nome.

                </small>

            </div>

        </form>


        {{-- RESULTADOS DO PRINCIPAL --}}

        @if(isset($principais) && $principais->count() > 0)

            <div class="mt-3">

                <label class="font-weight-bold">

                    Selecione o paciente que será mantido:

                </label>


                @foreach($principais as $paciente)

                    <div
                        class="border rounded p-3 mb-2 principal-item
                        {{ isset($principal) && $principal->idpaciente == $paciente->idpaciente ? 'border-primary bg-light' : '' }}"
                    >

                        <div class="custom-control custom-radio">

                            <input
                                type="radio"
                                class="custom-control-input"
                                name="principal_selecao"
                                id="principal_{{ $paciente->idpaciente }}"
                                value="{{ $paciente->idpaciente }}"
                                {{ isset($principal) && $principal->idpaciente == $paciente->idpaciente ? 'checked' : '' }}
                            >

                            <label
                                class="custom-control-label w-100"
                                for="principal_{{ $paciente->idpaciente }}"
                            >

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <strong>
                                            {{ $paciente->paciente ?: 'Paciente sem nome' }}
                                        </strong>

                                        <div class="small text-muted mt-1">

                                            ID:
                                            <strong>
                                                {{ $paciente->idpaciente }}
                                            </strong>

                                        </div>

                                    </div>

                                    <div>

                                        <span class="badge badge-primary">

                                            <i class="fas fa-star mr-1"></i>
                                            Principal

                                        </span>

                                    </div>

                                </div>


                                <div class="row mt-2 small">

                                    <div class="col-md-3">

                                        <strong>Nascimento:</strong>

                                        @if($paciente->datanascimento)

                                            {{ \Carbon\Carbon::parse($paciente->datanascimento)->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </div>


                                    <div class="col-md-3">

                                        <strong>CPF:</strong>

                                        {{ $paciente->cpf ?: '-' }}

                                    </div>


                                    <div class="col-md-3">

                                        <strong>Cartão SUS:</strong>

                                        {{ $paciente->cartaosus ?: '-' }}

                                    </div>


                                    <div class="col-md-3">

                                        <strong>Nome da mãe:</strong>

                                        {{ $paciente->mae ?: '-' }}

                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>

                @endforeach

            </div>

        @elseif(request()->has('pesquisar_principal'))

            <div class="alert alert-warning mt-3 mb-0">

                <i class="fas fa-search mr-2"></i>

                Nenhum paciente encontrado para o paciente principal.

            </div>

        @endif


        {{-- PRINCIPAL SELECIONADO --}}

        @if($principal)

            <div class="alert alert-primary mt-3 mb-0">

                <div class="d-flex align-items-center">

                    <div
                        class="bg-primary rounded-circle d-flex align-items-center justify-content-center mr-3"
                        style="width: 45px; height: 45px;"
                    >

                        <i class="fas fa-star text-white"></i>

                    </div>

                    <div>

                        <strong>
                            Paciente Principal Selecionado
                        </strong>

                        <div>

                            ID {{ $principal->idpaciente }}

                            -
                            {{ $principal->paciente }}

                        </div>

                    </div>

                </div>

            </div>

        @endif

    </div>

</div>


{{-- ========================================================= --}}
{{-- DUPLICADOS                                                 --}}
{{-- ========================================================= --}}

@if($principal)

<div class="card card-danger card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users mr-2"></i>

            2. Cadastros que serão unificados

        </h3>

    </div>


    <div class="card-body">

        <div class="alert alert-info">

            <i class="fas fa-info-circle mr-2"></i>

            Pesquise os cadastros da mesma pessoa e marque
            <strong>todos</strong> que deseja unificar de uma só vez.

        </div>


        {{-- PESQUISA DOS DUPLICADOS --}}

        <form
            method="GET"
            action="{{ route('pacientes.unificacoes.manual') }}"
        >

            <input
                type="hidden"
                name="principal_id"
                value="{{ $principal->idpaciente }}"
            >

            <input
                type="hidden"
                name="principal"
                value="{{ $principalBusca ?? $principal->idpaciente }}"
            >

            <div class="form-group">

                <label for="unificados_busca">

                    Pesquisar cadastros

                </label>

                <div class="input-group">

                    <input
                        type="text"
                        name="unificados_busca"
                        id="unificados_busca"
                        class="form-control"
                        value="{{ $unificadosBusca ?? '' }}"
                        placeholder="Informe ID, CPF, Cartão SUS ou nome"
                        autocomplete="off"
                    >

                    <div class="input-group-append">

                        <button
                            type="submit"
                            name="pesquisar_unificados"
                            value="1"
                            class="btn btn-danger"
                        >

                            <i class="fas fa-search mr-1"></i>

                            Pesquisar

                        </button>

                    </div>

                </div>

                <small class="form-text text-muted">

                    Os resultados aparecerão abaixo.
                    Marque todos os cadastros que pertencem à mesma pessoa.

                </small>

            </div>

        </form>


        {{-- RESULTADOS --}}

        @if(isset($unificados) && $unificados->count() > 0)

            <div class="d-flex justify-content-between align-items-center mb-2">

                <strong>

                    Resultados encontrados:
                    {{ $unificados->count() }}

                </strong>


                <button
                    type="button"
                    class="btn btn-sm btn-outline-secondary"
                    id="marcarTodos"
                >

                    <i class="fas fa-check-double mr-1"></i>

                    Marcar todos

                </button>

            </div>


            <form
                method="POST"
                action="{{ route('pacientes.unificacoes.manual.executar') }}"
                id="formUnificacao"
            >

                @csrf


                <input
                    type="hidden"
                    name="idpaciente_principal"
                    value="{{ $principal->idpaciente }}"
                >


                @foreach($unificados as $paciente)

                    <div
                        class="border rounded p-3 mb-2 paciente-duplicado"
                    >

                        <div class="custom-control custom-checkbox">

                            <input
                                type="checkbox"
                                class="custom-control-input chk-unificado"
                                name="idpacientes_unificados[]"
                                id="unificado_{{ $paciente->idpaciente }}"
                                value="{{ $paciente->idpaciente }}"
                            >

                            <label
                                class="custom-control-label w-100"
                                for="unificado_{{ $paciente->idpaciente }}"
                            >

                                <div class="d-flex justify-content-between">

                                    <div>

                                        <strong>

                                            {{ $paciente->paciente ?: 'Paciente sem nome' }}

                                        </strong>

                                        <div class="small text-muted">

                                            ID:
                                            <strong>
                                                {{ $paciente->idpaciente }}
                                            </strong>

                                        </div>

                                    </div>

                                    <span class="badge badge-danger">

                                        <i class="fas fa-user-minus mr-1"></i>

                                        Será unificado

                                    </span>

                                </div>


                                <div class="row mt-2 small">

                                    <div class="col-md-3">

                                        <strong>Nome da mãe:</strong>

                                        {{ $paciente->mae ?: '-' }}

                                    </div>


                                    <div class="col-md-3">

                                        <strong>Nascimento:</strong>

                                        @if($paciente->datanascimento)

                                            {{ \Carbon\Carbon::parse($paciente->datanascimento)->format('d/m/Y') }}

                                        @else

                                            -

                                        @endif

                                    </div>


                                    <div class="col-md-3">

                                        <strong>CPF:</strong>

                                        {{ $paciente->cpf ?: '-' }}

                                    </div>


                                    <div class="col-md-3">

                                        <strong>Cartão SUS:</strong>

                                        {{ $paciente->cartaosus ?: '-' }}

                                    </div>

                                </div>

                            </label>

                        </div>

                    </div>

                @endforeach


                {{-- RESUMO --}}

                <div
                    class="alert alert-secondary mt-3"
                    id="resumoSelecao"
                >

                    <i class="fas fa-users mr-2"></i>

                    <strong id="quantidadeSelecionada">
                        0
                    </strong>

                    cadastro(s) selecionado(s) para unificação.

                </div>


                {{-- MOTIVO --}}

                <div class="form-group mt-3">

                    <label for="motivo">

                        Motivo da unificação

                    </label>

                    <textarea
                        name="motivo"
                        id="motivo"
                        rows="3"
                        maxlength="1000"
                        class="form-control"
                        placeholder="Informe o motivo da unificação manual..."
                    >{{ old('motivo') }}</textarea>

                </div>


                {{-- CONFIRMAÇÃO --}}

                <div class="alert alert-warning">

                    <div class="custom-control custom-checkbox">

                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="confirmacao"
                            name="confirmacao"
                            value="1"
                        >

                        <label
                            class="custom-control-label"
                            for="confirmacao"
                        >

                            <strong>
                                Confirmo que todos os cadastros selecionados
                                pertencem à mesma pessoa.
                            </strong>

                        </label>

                    </div>

                </div>


                {{-- BOTÕES --}}

                <div class="d-flex justify-content-between">

                    <a
                        href="{{ route('pacientes.unificacoes.manual') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-times mr-1"></i>

                        Limpar

                    </a>


                    <button
                        type="submit"
                        class="btn btn-danger"
                        id="btnUnificar"
                        disabled
                    >

                        <i class="fas fa-user-check mr-1"></i>

                        <span id="textoBtnUnificar">
                            Unificar Pacientes
                        </span>

                    </button>

                </div>

            </form>

        @elseif(request()->has('pesquisar_unificados'))

            <div class="alert alert-warning mb-0">

                <i class="fas fa-search mr-2"></i>

                Nenhum cadastro encontrado.

            </div>

        @endif

    </div>

</div>

@endif


{{-- ========================================================= --}}
{{-- ORIENTAÇÃO                                                  --}}
{{-- ========================================================= --}}

@if(!$principal)

<div class="card card-outline card-info">

    <div class="card-body text-center py-5">

        <i class="fas fa-arrow-up fa-2x text-primary mb-3"></i>

        <h5>

            Primeiro selecione o paciente principal.

        </h5>

        <p class="text-muted mb-0">

            Depois você poderá pesquisar e selecionar vários
            cadastros para unificar de uma única vez.

        </p>

    </div>

</div>

@endif

@stop


@section('js')

<script>

$(document).ready(function () {

    function atualizarSelecao()
    {
        var quantidade = $('.chk-unificado:checked').length;

        $('#quantidadeSelecionada').text(quantidade);

        if (quantidade > 0) {

            $('#textoBtnUnificar').text(
                'Unificar ' + quantidade + ' Paciente' +
                (quantidade > 1 ? 's' : '')
            );

        } else {

            $('#textoBtnUnificar').text(
                'Unificar Pacientes'
            );

        }

        var confirmado = $('#confirmacao').is(':checked');

        $('#btnUnificar').prop(
            'disabled',
            quantidade === 0 || !confirmado
        );
    }


    $(document).on(
        'change',
        '.chk-unificado',
        function () {

            atualizarSelecao();

        }
    );


    $('#confirmacao').on(
        'change',
        function () {

            atualizarSelecao();

        }
    );


    $('#marcarTodos').on(
        'click',
        function () {

            var checkboxes = $('.chk-unificado');

            var todosMarcados =
                checkboxes.length > 0 &&
                checkboxes.length ===
                checkboxes.filter(':checked').length;

            checkboxes.prop(
                'checked',
                !todosMarcados
            );

            atualizarSelecao();

            if (!todosMarcados) {

                $(this).html(
                    '<i class="fas fa-square mr-1"></i> Desmarcar todos'
                );

            } else {

                $(this).html(
                    '<i class="fas fa-check-double mr-1"></i> Marcar todos'
                );

            }

        }
    );


    $('input[name="principal_selecao"]').on(
        'change',
        function () {

            $('#principal_id').val(
                $(this).val()
            );

            var url =
                '{{ route('pacientes.unificacoes.manual') }}' +
                '?principal_id=' +
                encodeURIComponent($(this).val());

            window.location.href = url;

        }
    );


    $('#formUnificacao').on(
        'submit',
        function (e) {

            var quantidade =
                $('.chk-unificado:checked').length;

            if (quantidade === 0) {

                e.preventDefault();

                return false;

            }


            if (!$('#confirmacao').is(':checked')) {

                e.preventDefault();

                return false;

            }

        }
    );


    atualizarSelecao();

});

</script>

@stop