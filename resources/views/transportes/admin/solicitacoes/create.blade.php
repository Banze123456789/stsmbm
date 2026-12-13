@extends('adminlte::page')

@section('title', 'Solicitar e Agendar Transporte')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-car text-primary"></i>

            Solicitar e Agendar Transporte

        </h1>

        <small class="text-muted">

            Solicitação direta de transporte de passageiros

        </small>

    </div>


        <div class="mt-3 mt-md-0">
            <a
                href="{{ url('/transportes-admin-central') }}"
                class="btn btn-secondary transportes-voltar"
                title="Voltar"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>
        </div>

</div>

@stop


@section('content')

@if(session('success'))

    <div class="alert alert-success">

        <i class="fas fa-check-circle mr-1"></i>

        {{ session('success') }}

    </div>

@endif


@if(session('error'))

    <div class="alert alert-danger">

        <i class="fas fa-exclamation-circle mr-1"></i>

        {{ session('error') }}

    </div>

@endif


@if($errors->any())

    <div class="alert alert-danger">

        <strong>
            Verifique os campos abaixo:
        </strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $error)

                <li>
                    {{ $error }}
                </li>

            @endforeach

        </ul>

    </div>

@endif


<form
    method="POST"
    action="{{ route('transportes.admin.solicitacoes.store') }}"
    enctype="multipart/form-data"
>

@csrf


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user-friends mr-1"></i>

            Dados dos Passageiros

        </h3>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-8">

                <div class="form-group">

                    <label for="passageiros">

                        Passageiro(s)
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        name="passageiros"
                        id="passageiros"
                        class="form-control"
                        value="{{ old('passageiros') }}"
                        maxlength="255"
                        required
                    >

                </div>

            </div>


            <div class="col-12 col-md-4">

                <div class="form-group">

                    <label for="quantidade_passageiros">

                        Quantidade de passageiros
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="number"
                        name="quantidade_passageiros"
                        id="quantidade_passageiros"
                        class="form-control"
                        min="1"
                        max="50"
                        value="{{ old('quantidade_passageiros', 1) }}"
                        required
                    >

                </div>

            </div>


            <div class="col-12">

                <div class="form-group">

                    <label for="motivo">

                        Motivo
                        <span class="text-danger">*</span>

                    </label>

                    <textarea
                        name="motivo"
                        id="motivo"
                        class="form-control"
                        rows="3"
                        required
                    >{{ old('motivo') }}</textarea>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-route mr-1"></i>

            Rota

        </h3>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="origem">

                        Origem
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        name="origem"
                        id="origem"
                        class="form-control"
                        value="{{ old('origem') }}"
                        maxlength="255"
                        required
                    >

                </div>

            </div>


            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="destino">

                        Destino
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="text"
                        name="destino"
                        id="destino"
                        class="form-control"
                        value="{{ old('destino') }}"
                        maxlength="255"
                        required
                    >

                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-calendar-alt mr-1"></i>

            Data e Horário da Solicitação

        </h3>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="data_saida">

                        Data da saída
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="date"
                        name="data_saida"
                        id="data_saida"
                        class="form-control"
                        value="{{ old('data_saida', now()->format('Y-m-d')) }}"
                        required
                    >

                </div>

            </div>


            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="hora_saida">

                        Hora da saída
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="time"
                        name="hora_saida"
                        id="hora_saida"
                        class="form-control"
                        value="{{ old('hora_saida') }}"
                        required
                    >

                </div>

            </div>

        </div>


        <div class="custom-control custom-switch mb-3">

            <input
                type="checkbox"
                name="necessita_retorno"
                value="1"
                class="custom-control-input"
                id="necessita_retorno"
                {{ old('necessita_retorno') ? 'checked' : '' }}
            >

            <label
                class="custom-control-label"
                for="necessita_retorno"
            >

                Necessita retorno

            </label>

        </div>


        <div
            id="dadosRetorno"
            class="{{ old('necessita_retorno') ? '' : 'd-none' }}"
        >

            <div class="row">

                <div class="col-12 col-md-6">

                    <div class="form-group">

                        <label for="data_retorno">

                            Data do retorno

                        </label>

                        <input
                            type="date"
                            name="data_retorno"
                            id="data_retorno"
                            class="form-control"
                            value="{{ old('data_retorno') }}"
                        >

                    </div>

                </div>


                <div class="col-12 col-md-6">

                    <div class="form-group">

                        <label for="hora_retorno">

                            Hora do retorno

                        </label>

                        <input
                            type="time"
                            name="hora_retorno"
                            id="hora_retorno"
                            class="form-control"
                            value="{{ old('hora_retorno') }}"
                        >

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-clock mr-1"></i>

            Horário do Agendamento

        </h3>

    </div>


    <div class="card-body">

        <div class="alert alert-info">

            <i class="fas fa-info-circle mr-1"></i>

            Informe o período em que o veículo e o motorista ficarão
            comprometidos com esta viagem.

        </div>


        <div class="row">

            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="inicio">

                        Início do agendamento
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="datetime-local"
                        name="inicio"
                        id="inicio"
                        class="form-control"
                        value="{{ old('inicio') }}"
                        required
                    >

                </div>

            </div>


            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="fim">

                        Fim do agendamento
                        <span class="text-danger">*</span>

                    </label>

                    <input
                        type="datetime-local"
                        name="fim"
                        id="fim"
                        class="form-control"
                        value="{{ old('fim') }}"
                        required
                    >

                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-car mr-1"></i>

            Veículo e Motorista

        </h3>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="veiculo_id">

                        Veículo
                        <span class="text-danger">*</span>

                    </label>

                    <select
                        name="veiculo_id"
                        id="veiculo_id"
                        class="form-control"
                        required
                    >

                        <option value="">
                            Selecione o veículo
                        </option>

                        @foreach($veiculos as $veiculo)

                            <option
                                value="{{ $veiculo->id }}"
                                data-capacidade="{{ $veiculo->capacidade }}"
                                {{ old('veiculo_id') == $veiculo->id ? 'selected' : '' }}
                            >

                                {{ $veiculo->descricao }}

                                @if($veiculo->modelo)
                                    - {{ $veiculo->modelo }}
                                @endif

                                @if($veiculo->placa)
                                    - {{ $veiculo->placa }}
                                @endif

                                @if($veiculo->capacidade)
                                    - Capacidade:
                                    {{ $veiculo->capacidade }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>


            <div class="col-12 col-md-6">

                <div class="form-group">

                    <label for="motorista_id">

                        Motorista
                        <span class="text-danger">*</span>

                    </label>

                    <select
                        name="motorista_id"
                        id="motorista_id"
                        class="form-control"
                        required
                    >

                        <option value="">
                            Selecione o motorista
                        </option>

                        @foreach($motoristas as $motorista)

                            <option
                                value="{{ $motorista->id }}"
                                {{ old('motorista_id') == $motorista->id ? 'selected' : '' }}
                            >

                                {{ $motorista->nome }}

                                @if($motorista->telefone)
                                    - {{ $motorista->telefone }}
                                @endif

                            </option>

                        @endforeach

                    </select>

                </div>

            </div>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-comment-alt mr-1"></i>

            Observação

        </h3>

    </div>


    <div class="card-body">

        <div class="form-group mb-0">

            <textarea
                name="observacao"
                id="observacao"
                class="form-control"
                rows="3"
                maxlength="1000"
            >{{ old('observacao') }}</textarea>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-paperclip mr-1"></i>

            Anexos

        </h3>

    </div>

    <div class="card-body">

        <div class="form-group mb-0">

            <label for="arquivos">

                Arquivos da solicitação

            </label>

            <input
                type="file"
                name="arquivos[]"
                id="arquivos"
                class="form-control-file"
                multiple
            >

            <small class="form-text text-muted">

                Você pode anexar vários arquivos.
                Cada arquivo pode ter no máximo 10 MB.

            </small>

        </div>

    </div>

</div>


<div class="card shadow-sm">

    <div class="card-body">

        <div class="d-flex flex-column flex-md-row justify-content-end">

            <button
                type="submit"
                class="btn btn-success btn-lg"
            >

                <i class="fas fa-check-circle mr-1"></i>

                Solicitar e Agendar

            </button>

        </div>

    </div>

</div>


</form>

@stop


@section('css')

<style>
    /* =========================================================
       SOLICITAR E AGENDAR TRANSPORTE
       Layout moderno e compacto
       Somente apresentação — lógica original preservada
       ========================================================= */

    .content-header {
        padding: 7px 0 10px;
    }

    .content-header h1 {
        margin: 0;
        color: #172554;
        font-size: 1.28rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        margin-right: 6px;
        color: #0d6efd !important;
    }

    .content-header small {
        display: block;
        margin-top: 3px;
        color: #64748b !important;
        font-size: .72rem;
    }

    .transportes-voltar {
        min-height: 34px;
        padding: 6px 12px;
        border: 0;
        border-radius: 6px;
        font-size: .74rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
    }

    /* Espaçamento geral */
    .content form > .card {
        margin-bottom: 10px;
    }

    .content .card {
        border: 1px solid #dbe4ee;
        border-radius: 7px;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .045);
        overflow: hidden;
    }

    /* Cabeçalhos das seções */
    .content .card > .card-header {
        min-height: 38px;
        padding: 8px 11px;
        border-bottom: 1px solid rgba(148, 163, 184, .18);
    }

    .content .card > .card-header .card-title {
        margin: 0;
        color: #17324d;
        font-size: .78rem;
        font-weight: 700;
    }

    .content .card > .card-header .card-title i {
        width: 18px;
        margin-right: 4px;
        text-align: center;
    }

    /* Cores das seções */
    .content form > .card:nth-of-type(1) > .card-header {
        background: linear-gradient(90deg, #e5f2ff 0%, #f5faff 100%);
        border-top: 2px solid #2196f3;
    }

    .content form > .card:nth-of-type(1) .card-title {
        color: #075985;
    }

    .content form > .card:nth-of-type(2) > .card-header {
        background: linear-gradient(90deg, #e6f8ee 0%, #f8fffb 100%);
        border-top: 2px solid #22a06b;
    }

    .content form > .card:nth-of-type(2) .card-title {
        color: #166534;
    }

    .content form > .card:nth-of-type(3) > .card-header {
        background: linear-gradient(90deg, #f0ecff 0%, #fbfaff 100%);
        border-top: 2px solid #7657d9;
    }

    .content form > .card:nth-of-type(3) .card-title {
        color: #4338a8;
    }

    .content form > .card:nth-of-type(4) > .card-header {
        background: linear-gradient(90deg, #dff8fc 0%, #f7feff 100%);
        border-top: 2px solid #17a2b8;
    }

    .content form > .card:nth-of-type(4) .card-title {
        color: #075985;
    }

    .content form > .card:nth-of-type(5) > .card-header {
        background: linear-gradient(90deg, #e7f8ec 0%, #f9fffb 100%);
        border-top: 2px solid #28a745;
    }

    .content form > .card:nth-of-type(5) .card-title {
        color: #166534;
    }

    .content form > .card:nth-of-type(6) > .card-header {
        background: linear-gradient(90deg, #fff4cf 0%, #fffdf3 100%);
        border-top: 2px solid #f0ad00;
    }

    .content form > .card:nth-of-type(6) .card-title {
        color: #92400e;
    }

    .content form > .card:nth-of-type(7) > .card-header {
        background: linear-gradient(90deg, #edf5fb 0%, #fbfdff 100%);
        border-top: 2px solid #7a9bb8;
    }

    .content form > .card:nth-of-type(7) .card-title {
        color: #334e68;
    }

    /* Corpo */
    .content .card > .card-body {
        padding: 10px 11px;
        background: #fff;
    }

    .content .form-group {
        margin-bottom: 8px;
    }

    .content label {
        display: block;
        margin-bottom: 4px;
        color: #263b53;
        font-size: .69rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .content label .text-danger,
    .content label span.text-danger {
        font-size: .72rem;
    }

    /* Campos */
    .content .form-control {
        height: 33px;
        padding: 5px 9px;
        border: 1px solid #cbd7e3;
        border-radius: 5px;
        color: #334155;
        background: #fff;
        font-size: .72rem;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .content textarea.form-control {
        height: auto;
        min-height: 62px;
        line-height: 1.35;
        resize: vertical;
    }

    .content .form-control:focus {
        border-color: #5ca9f5;
        box-shadow: 0 0 0 2px rgba(13, 110, 253, .09);
    }

    .content select.form-control {
        cursor: pointer;
    }

    /* Labels com ícones visuais nas seções */
    #passageiros,
    #quantidade_passageiros,
    #motivo,
    #origem,
    #destino,
    #data_saida,
    #hora_saida,
    #inicio,
    #fim,
    #veiculo_id,
    #motorista_id,
    #observacao,
    #arquivos {
        font-size: .72rem;
    }

    /* Switch de retorno */
    .custom-switch {
        min-height: 27px;
        margin-bottom: 4px !important;
        padding-left: 2.25rem;
    }

    .custom-switch .custom-control-label {
        padding-top: 2px;
        color: #334155;
        font-size: .7rem;
        font-weight: 600;
        cursor: pointer;
    }

    .custom-switch .custom-control-label::before {
        top: .05rem;
        width: 1.75rem;
        height: .95rem;
        border-radius: 1rem;
    }

    .custom-switch .custom-control-label::after {
        top: calc(.05rem + 2px);
        left: calc(-2.25rem + 2px);
        width: .65rem;
        height: .65rem;
    }

    /* Retorno */
    #dadosRetorno {
        padding: 7px 9px 1px;
        margin-top: 4px;
        border: 1px solid #dbeafe;
        border-radius: 5px;
        background: #f8fbff;
    }

    /* Alerta do horário */
    .content .alert-info {
        margin-bottom: 9px;
        padding: 8px 10px;
        border: 0;
        border-radius: 5px;
        background: #13a6bb;
        color: #fff;
        font-size: .69rem;
        line-height: 1.35;
    }

    .content .alert-info i {
        margin-right: 4px;
    }

    /* Alertas de validação */
    .content .alert-success,
    .content .alert-danger {
        margin-bottom: 10px;
        padding: 8px 10px;
        border-radius: 5px;
        font-size: .72rem;
    }

    .content .alert ul {
        font-size: .7rem;
    }

    /* Arquivos */
    .content .form-control-file {
        height: auto;
        padding: 4px 0;
        font-size: .7rem;
        border: 0;
    }

    .content .form-text {
        margin-top: 3px;
        color: #64748b !important;
        font-size: .63rem;
    }

    /* Rodapé / botão */
    .content form > .card:last-of-type {
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    .content form > .card:last-of-type .card-body {
        padding: 1px 0 4px;
        background: transparent;
    }

    .content .btn-lg {
        min-height: 38px;
        padding: 8px 15px;
        border: 0;
        border-radius: 6px;
        font-size: .76rem;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(22, 101, 52, .16);
    }

    .content .btn-success {
        background-color: #16a34a;
        border-color: #16a34a;
    }

    .content .btn-success:hover {
        background-color: #15803d;
        border-color: #15803d;
    }

    /* Validação de capacidade */
    .content .is-invalid {
        border-color: #dc3545 !important;
        box-shadow: 0 0 0 2px rgba(220, 53, 69, .08) !important;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {
        .content-header {
            padding-top: 5px;
        }

        .content-header h1 {
            font-size: 1.05rem;
        }

        .content-header small {
            font-size: .67rem;
        }

        .transportes-voltar {
            width: 100%;
        }

        .content .card > .card-header {
            padding: 8px 9px;
        }

        .content .card > .card-body {
            padding: 9px;
        }

        .content form > .card {
            margin-bottom: 8px;
        }

        .content .form-control {
            height: 34px;
        }

        .content .btn-lg {
            width: 100%;
        }
    }


/* =========================================================
   PADRÃO NOVO SIS20 — SOLICITAR E AGENDAR TRANSPORTE
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

/* Cabeçalho */
.content-header h1 {
    font-size: 24px !important;
}

.content-header h1 i {
    font-size: 18px !important;
}

.content-header small {
    font-size: 12px !important;
}

.transportes-voltar {
    font-size: 12px !important;
}

/* Alertas */
.alert {
    font-size: 12px !important;
}

.alert ul,
.alert li {
    font-size: 11px !important;
}

/* Cards */
.content .card > .card-header .card-title {
    font-size: 15px !important;
}

.content .card > .card-header .card-title i {
    font-size: 13px !important;
}

/* Labels */
.content label {
    font-size: 12px !important;
}

.content label .text-danger,
.content label span.text-danger {
    font-size: 11px !important;
}

/* Campos */
.content .form-control,
.content select.form-control {
    font-size: 12px !important;
}

/* Switch */
.custom-switch .custom-control-label {
    font-size: 12px !important;
}

/* Textos auxiliares */
.content .form-text,
.content small,
.text-muted {
    font-size: 11px !important;
}

/* Alertas informativos */
.content .alert-info {
    font-size: 12px !important;
}

/* Botões */
.content .btn,
.content .btn-lg {
    font-size: 12px !important;
}

/* Arquivos */
.content .form-control-file {
    font-size: 11px !important;
}

/* Responsivo */
@media (max-width: 767.98px) {
    .content-header h1 {
        font-size: 20px !important;
    }

    .content-header small {
        font-size: 12px !important;
    }

    .content .card > .card-header .card-title {
        font-size: 15px !important;
    }

    .content label,
    .content .form-control,
    .content select.form-control {
        font-size: 12px !important;
    }

    .content .btn,
    .content .btn-lg {
        font-size: 12px !important;
    }
}
</style>

@stop

@section('js')

<script>

$(function () {

    function controlarRetorno() {

        const marcado =
            $('#necessita_retorno').is(':checked');

        if (marcado) {

            $('#dadosRetorno')
                .removeClass('d-none');

            $('#data_retorno')
                .prop('required', true);

            $('#hora_retorno')
                .prop('required', true);

        } else {

            $('#dadosRetorno')
                .addClass('d-none');

            $('#data_retorno')
                .prop('required', false);

            $('#hora_retorno')
                .prop('required', false);

        }
    }


    $('#necessita_retorno')
        .on(
            'change',
            controlarRetorno
        );


    controlarRetorno();


    /*
    |--------------------------------------------------------------------------
    | Verificação simples de capacidade
    |--------------------------------------------------------------------------
    */

    function verificarCapacidade() {

        const quantidade =
            parseInt(
                $('#quantidade_passageiros').val()
            ) || 0;

        const opcao =
            $('#veiculo_id option:selected');

        const capacidade =
            parseInt(
                opcao.data('capacidade')
            ) || 0;

        if (
            quantidade > 0 &&
            capacidade > 0 &&
            capacidade < quantidade
        ) {

            $('#veiculo_id')
                .addClass('is-invalid');

        } else {

            $('#veiculo_id')
                .removeClass('is-invalid');
        }
    }


    $('#quantidade_passageiros')
        .on(
            'input change',
            verificarCapacidade
        );


    $('#veiculo_id')
        .on(
            'change',
            verificarCapacidade
        );


    verificarCapacidade();


    /*
    |--------------------------------------------------------------------------
    | Copia data/hora da saída para início do agendamento
    |--------------------------------------------------------------------------
    */

    function atualizarInicio() {

        const data =
            $('#data_saida').val();

        const hora =
            $('#hora_saida').val();

        if (
            data &&
            hora &&
            !$('#inicio').val()
        ) {

            $('#inicio')
                .val(
                    data + 'T' + hora
                );
        }
    }


    $('#data_saida, #hora_saida')
        .on(
            'change',
            atualizarInicio
        );


    /*
    |--------------------------------------------------------------------------
    | Retorno não interfere automaticamente no fim.
    |--------------------------------------------------------------------------
    |
    | O fim representa o período de disponibilidade do veículo/motorista.
    | O usuário informa explicitamente esse horário.
    |
    */
});

</script>

@stop