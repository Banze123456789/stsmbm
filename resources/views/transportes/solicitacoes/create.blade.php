@extends('adminlte::page')

@section('title', 'Nova Solicitação de Transporte')



@section('css')
<style>
    /* =========================================================
       NOVA SOLICITAÇÃO - VISUAL MODERNO/COMPACTO
       Somente apresentação. IDs, names e regras existentes
       permanecem intactos.
       ========================================================= */

    .transport-page {
        --transport-primary: #0d6efd;
        --transport-success: #20a464;
        --transport-warning: #f2a900;
        --transport-info: #18a6b8;
        --transport-border: #dfe5ec;
        --transport-bg: #f5f7fa;
    }

    .transport-page .card {
        border-radius: 10px;
        border-color: var(--transport-border);
        box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
        margin-bottom: 14px;
    }

    .transport-page .card-header {
        padding: 9px 13px;
        background: #fff;
        border-bottom: 1px solid #e8edf2;
    }

    .transport-page .card-header .card-title {
        font-size: .92rem;
        font-weight: 600;
        margin: 0;
    }

    .transport-page .card-body {
        padding: 14px;
    }

    .transport-page .form-group {
        margin-bottom: 11px;
    }

    .transport-page label {
        font-size: .78rem;
        font-weight: 600;
        margin-bottom: 5px;
        color: #263445;
    }

    .transport-page .form-control,
    .transport-page .custom-select {
        min-height: 36px;
        height: 36px;
        border-radius: 6px;
        border-color: #cfd8e3;
        font-size: .82rem;
        padding: 6px 10px;
        box-shadow: none;
    }

    .transport-page textarea.form-control {
        height: auto;
        min-height: 78px;
        resize: vertical;
    }

    .transport-page .form-control:focus,
    .transport-page .custom-select:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
    }

    .transport-page .text-muted,
    .transport-page small.form-text {
        font-size: .70rem;
    }

    .transport-page hr {
        margin: 12px 0;
        border-color: #e7ebf0;
    }

    /* Seletor visual dos 3 tipos */
    .transport-service-selector {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 10px;
        margin-top: 5px;
    }

    .transport-service-card {
        position: relative;
        display: flex;
        align-items: center;
        gap: 10px;
        min-height: 68px;
        padding: 10px 12px;
        border: 1px solid #dbe2ea;
        border-radius: 9px;
        background: #fff;
        cursor: pointer;
        transition: all .16s ease;
    }

    .transport-service-card:hover {
        transform: translateY(-1px);
        border-color: #b8c6d8;
        box-shadow: 0 4px 12px rgba(15, 23, 42, .08);
    }

    .transport-service-card.active {
        border-color: var(--service-color, var(--transport-primary));
        box-shadow: 0 0 0 2px rgba(13, 110, 253, .08);
        background: #fbfdff;
    }

    .transport-service-icon {
        width: 38px;
        height: 38px;
        min-width: 38px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        background: var(--service-color, var(--transport-primary));
        font-size: 16px;
    }

    .transport-service-content {
        min-width: 0;
    }

    .transport-service-title {
        display: block;
        color: #172033;
        font-size: .80rem;
        font-weight: 700;
        line-height: 1.2;
        margin-bottom: 3px;
    }

    .transport-service-description {
        display: block;
        color: #718096;
        font-size: .67rem;
        line-height: 1.25;
    }

    .transport-service-check {
        margin-left: auto;
        color: var(--service-color, var(--transport-primary));
        opacity: 0;
        transition: opacity .15s ease;
    }

    .transport-service-card.active .transport-service-check {
        opacity: 1;
    }

    /* Select original continua no formulário para validação e JS.
       Ele fica visualmente compacto/oculto, sem alterar seu name/id. */
    .transport-native-service-select {
        position: absolute !important;
        width: 2px !important;
        height: 2px !important;
        padding: 0 !important;
        margin: -1px !important;
        overflow: hidden !important;
        clip: rect(0, 0, 0, 0) !important;
        white-space: nowrap !important;
        border: 0 !important;
    }

    .transport-page .alert {
        border-radius: 8px;
        font-size: .78rem;
        padding: 9px 12px;
        margin-bottom: 12px;
    }

    .transport-page .alert h5 {
        font-size: .85rem;
        margin-bottom: 5px;
    }

    .transport-page .btn {
        border-radius: 6px;
        font-size: .78rem;
        font-weight: 600;
        padding: 7px 12px;
    }

    .transport-page .card-footer {
        padding: 10px 14px;
        background: #fafbfd;
        border-top: 1px solid #e8edf2;
    }

    .transport-page .custom-control-label {
        font-size: .76rem;
        font-weight: 500;
    }

    .transport-page .parada-motoboy-item,
    .transport-page .parada-remanejamento-item {
        margin-bottom: 4px;
    }

    @media (max-width: 991.98px) {
        .transport-service-selector {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 767.98px) {
        .transport-page .card-body {
            padding: 11px;
        }

        .transport-page .row > [class*="col-"] {
            margin-bottom: 2px;
        }

        .transport-service-card {
            min-height: 62px;
        }
    }


/* =========================================================
       PADRÃO NOVO SIS20 — TIPOGRAFIA
       Somente apresentação. IDs, names, rotas, JS e regras mantidos.
       ========================================================= */

    .content-header h1 {
        font-size: 24px !important;
    }

    .content-header h1 i {
        font-size: 18px !important;
    }

    .content-header small {
        font-size: 12px !important;
    }

    .transport-page .card-header .card-title {
        font-size: 15px !important;
    }

    .transport-page label {
        font-size: 12px !important;
    }

    .transport-page .form-control,
    .transport-page .custom-select {
        font-size: 12px !important;
    }

    .transport-page .text-muted,
    .transport-page small.form-text {
        font-size: 11px !important;
    }

    .transport-service-title {
        font-size: 12.5px !important;
    }

    .transport-service-description {
        font-size: 11px !important;
    }

    .transport-page .alert {
        font-size: 12px !important;
    }

    .transport-page .alert h5 {
        font-size: 15px !important;
    }

    .transport-page .btn {
        font-size: 12px !important;
    }

    .transport-page .custom-control-label {
        font-size: 12px !important;
    }

    .transport-page .table {
        font-size: 12.5px !important;
    }

    .transport-page .table thead th {
        font-size: 11.5px !important;
    }

    .transport-page .table td {
        font-size: 12.5px !important;
    }

    @media (max-width: 768px) {
        .content-header h1 {
            font-size: 20px !important;
        }

        .content-header .mt-3.mt-md-0 {
            width: 100%;
        }

        .content-header .mt-3.mt-md-0 .btn {
            width: 100%;
        }
    }

</style>

    @stop

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-shuttle-van text-primary"></i>

            Nova Solicitação de Transporte

        </h1>


        <small class="text-muted">

            Transporte de Passageiros, Motoboy e Remanejamento.

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.solicitacoes.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left mr-1"></i>

            Minhas Solicitações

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
        data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

@endif



@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    <i class="fas fa-times-circle"></i>

    {{ session('error') }}


    <button
        type="button"
        class="close"
        data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

@endif



@if($errors->any())

<div class="alert alert-danger">

    <i class="fas fa-exclamation-circle"></i>

    Foram encontrados erros no formulário.


    <ul class="mb-0 mt-2">

        @foreach($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif



<div class="alert alert-warning">

    <h5>

        <i class="fas fa-exclamation-triangle"></i>

        Atenção

    </h5>


    <ul class="mb-0">

        <li id="msg-prazo">

            Solicitações de passageiros devem ser realizadas com antecedência mínima de 
            
            <strong>{{ $prazoHoras ?? 48 }} horas</strong>.

        </li>


        <li>

            Após aprovação será necessário confirmar a solicitação.

        </li>


        <li>

            Solicitações não confirmadas serão canceladas automaticamente.

        </li>

        <li>

            Solicitações de <strong>Remanejamento e Motoboy</strong> devem ser realizadas
            somente das <strong>07:00 às 17:00</strong>.

        </li>



    </ul>

</div>



<form
    action="{{ route('transportes.solicitacoes.store') }}"
    method="POST"
    enctype="multipart/form-data">

@csrf



<div class="transport-page">

<div class="card card-primary card-outline shadow-sm">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-file-alt"></i>

            Dados da Solicitação

        </h3>

    </div>



    <div class="card-body">


        <div class="row">


            <div class="col-md-6">


                <div class="form-group">


                    <label>

                        Tipo de Serviço

                        <span class="text-danger">*</span>

                    </label>



                    
                        <div class="transport-service-selector" id="transport-service-selector">

                            @foreach($tipos as $tipo)

                                @php
                                    $tipoId = (string) $tipo->id;

                                    if ($tipoId === '1') {
                                        $iconeTipo = 'fa-users';
                                        $corTipo = '#0d6efd';
                                        $descricaoTipo = 'Transporte de pacientes e acompanhantes.';
                                    } elseif ($tipoId === '2') {
                                        $iconeTipo = 'fa-motorcycle';
                                        $corTipo = '#f2a900';
                                        $descricaoTipo = 'Retirada, entrega ou retirada e entrega.';
                                    } elseif ($tipoId === '3') {
                                        $iconeTipo = 'fa-syringe';
                                        $corTipo = '#20a464';
                                        $descricaoTipo = 'Transferência entre unidades.';
                                    } else {
                                        $iconeTipo = 'fa-truck';
                                        $corTipo = '#6c757d';
                                        $descricaoTipo = 'Serviço de transporte.';
                                    }
                                @endphp

                                <div
                                    class="transport-service-card"
                                    data-service-value="{{ $tipo->id }}"
                                    style="--service-color: {{ $corTipo }};">

                                    <span class="transport-service-icon">
                                        <i class="fas {{ $iconeTipo }}"></i>
                                    </span>

                                    <span class="transport-service-content">
                                        <span class="transport-service-title">
                                            {{ $tipo->descricao }}
                                        </span>

                                        <span class="transport-service-description">
                                            {{ $descricaoTipo }}
                                        </span>
                                    </span>

                                    <span class="transport-service-check">
                                        <i class="fas fa-check-circle"></i>
                                    </span>
                                </div>

                            @endforeach

                        </div>

                        <div class="mt-1">
                            <small class="text-muted">
                                Selecione o tipo de serviço para continuar.
                            </small>
                        </div>

<select

                        id="tipo_servico_id"

                        name="tipo_servico_id"

                        class="form-control transport-native-service-select"

                        required>


                        <option value="">

                            Selecione...

                        </option>



                        @foreach($tipos as $tipo)


                            <option

                                value="{{ $tipo->id }}"

                                {{ old('tipo_servico_id') == $tipo->id ? 'selected' : '' }}>


                                {{ $tipo->descricao }}


                            </option>


                        @endforeach


                    </select>


                </div>


            </div>


        </div>



        <hr>


        {{-- CONTINUA PARTE 2/4 --}}
{{-- BLOCO PASSAGEIROS --}}

<div id="bloco-passageiros" style="display:none;">


    <div class="card card-outline card-primary">


        <div class="card-header">


            <h3 class="card-title">

                <i class="fas fa-users"></i>

                Transporte de Passageiros

            </h3>


        </div>



        <div class="card-body">



            <div class="row">


                <div class="col-md-8">


                    <div class="form-group">


                        <label>

                            Nome do(s) Passageiro(s)

                            <span class="text-danger">*</span>

                        </label>



                        <textarea

                            name="passageiros"

                            rows="3"

                            class="form-control">{{ old('passageiros') }}</textarea>



                        <small class="text-muted">

                            Informe todos os passageiros, inclusive acompanhantes.

                        </small>


                    </div>


                </div>



                <div class="col-md-2">


                    <div class="form-group">


                        <label>

                            Quantidade

                        </label>



                        <input

                            type="number"

                            name="quantidade_passageiros"

                            min="1"

                            max="50"

                            value="{{ old('quantidade_passageiros',1) }}"

                            class="form-control">


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Motivo

                            <span class="text-danger">*</span>

                        </label>



                        <textarea

                            name="motivo_passageiro"

                            rows="3"

                            class="form-control">{{ old('motivo_passageiro') }}</textarea>


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-6">


                    <div class="form-group">


                        <label>

                            Origem

                            <span class="text-danger">*</span>

                        </label>



                        <input

                            type="text"

                            name="origem_passageiro"

                            value="{{ old('origem_passageiro') }}"

                            class="form-control">


                    </div>


                </div>




                <div class="col-md-6">


                    <div class="form-group">


                        <label>

                            Destino

                            <span class="text-danger">*</span>

                        </label>



                        <input

                            type="text"

                            name="destino_passageiro"

                            value="{{ old('destino_passageiro') }}"

                            class="form-control">


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Data da Saída

                            <span class="text-danger">*</span>

                        </label>



                        <input

                            type="date"

                            name="data_saida_passageiro"

                            value="{{ old('data_saida_passageiro') }}"

                            class="form-control">


                    </div>


                </div>





                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Hora da Saída

                            <span class="text-danger">*</span>

                        </label>



                        <select
                                name="hora_saida_passageiro"
                                class="form-control">
                                <option value="">Selecione...</option>
                                    <option value="07:00" {{ old('hora_saida_passageiro') == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_saida_passageiro') == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_saida_passageiro') == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_saida_passageiro') == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_saida_passageiro') == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_saida_passageiro') == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_saida_passageiro') == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_saida_passageiro') == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_saida_passageiro') == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_saida_passageiro') == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_saida_passageiro') == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_saida_passageiro') == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_saida_passageiro') == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_saida_passageiro') == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_saida_passageiro') == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_saida_passageiro') == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_saida_passageiro') == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_saida_passageiro') == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_saida_passageiro') == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_saida_passageiro') == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_saida_passageiro') == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>


                    </div>


                </div>





                <div class="col-md-3 d-flex align-items-center">


                    <div class="custom-control custom-switch mt-4">


                        <input

                            type="checkbox"

                            id="necessita_retorno"

                            name="necessita_retorno"

                            value="1"

                            class="custom-control-input">



                        <label

                            class="custom-control-label"

                            for="necessita_retorno">


                            Necessita retorno


                        </label>


                    </div>


                </div>


            </div>





            <div id="div-retorno" style="display:none;">


                <div class="row">


                    <div class="col-md-3">


                        <div class="form-group">


                            <label>

                                Data do Retorno

                            </label>



                            <input

                                type="date"

                                name="data_retorno"

                                value="{{ old('data_retorno') }}"

                                class="form-control">


                        </div>


                    </div>





                    <div class="col-md-3">


                        <div class="form-group">


                            <label>

                                Hora do Retorno

                            </label>



                            <select
                                name="hora_retorno"
                                class="form-control">
                                <option value="">Selecione...</option>
                                    <option value="07:00" {{ old('hora_retorno') == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_retorno') == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_retorno') == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_retorno') == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_retorno') == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_retorno') == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_retorno') == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_retorno') == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_retorno') == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_retorno') == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_retorno') == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_retorno') == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_retorno') == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_retorno') == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_retorno') == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_retorno') == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_retorno') == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_retorno') == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_retorno') == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_retorno') == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_retorno') == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>


                        </div>


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Observações

                        </label>



                        <textarea

                            name="observacao_passageiro"

                            rows="3"

                            class="form-control">{{ old('observacao_passageiro') }}</textarea>


                    </div>


                </div>


            </div>



        </div>


    </div>


</div>



{{-- CONTINUA PARTE 3/4 --}}

{{-- BLOCO MOTOBOY --}}

<div id="bloco-motoboy" style="display:none;">


    <div class="card card-outline card-warning">


        <div class="card-header">


            <h3 class="card-title">

                <i class="fas fa-motorcycle"></i>

                Serviço de Motoboy

            </h3>


        </div>




        <div class="card-body">



            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Tipo do Serviço

                            <span class="text-danger">*</span>

                        </label>



                        <div>



                            <div class="custom-control custom-radio custom-control-inline">


                                <input

                                    type="radio"

                                    id="motoboy_retirada"

                                    name="tipo_motoboy"

                                    value="RETIRADA"

                                    class="custom-control-input">



                                <label

                                    class="custom-control-label"

                                    for="motoboy_retirada">


                                    Retirada


                                </label>


                            </div>





                            <div class="custom-control custom-radio custom-control-inline">


                                <input

                                    type="radio"

                                    id="motoboy_entrega"

                                    name="tipo_motoboy"

                                    value="ENTREGA"

                                    class="custom-control-input">



                                <label

                                    class="custom-control-label"

                                    for="motoboy_entrega">


                                    Entrega


                                </label>


                            </div>





                            <div class="custom-control custom-radio custom-control-inline">


                                <input

                                    type="radio"

                                    id="motoboy_retirada_entrega"

                                    name="tipo_motoboy"

                                    value="RETIRADA_ENTREGA"

                                    class="custom-control-input">



                                <label

                                    class="custom-control-label"

                                    for="motoboy_retirada_entrega">


                                    Retirada e Entrega


                                </label>


                            </div>



                        </div>


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Motivo da Solicitação

                            <span class="text-danger">*</span>

                        </label>



                        <textarea

                            name="motivo_motoboy"

                            rows="3"

                            class="form-control">{{ old('motivo_motoboy') }}</textarea>


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Descrição dos Documentos

                            <span class="text-danger">*</span>

                        </label>



                        <textarea

                            name="descricao_documento"

                            rows="3"

                            class="form-control">{{ old('descricao_documento') }}</textarea>



                        <small class="text-muted">

                            Ex.: Processo, Exames, Medicamentos, Malote, Contrato, etc.

                        </small>


                    </div>


                </div>


            </div>





            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>
                            Unidade de Origem
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="unidade_origem_motoboy"
                            id="unidade_origem_motoboy"
                            class="form-control">

                            <option value="">
                                Selecione
                            </option>

                            @foreach($unidades as $unidade)

                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ old('unidade_origem_motoboy') == $unidade->idunidade ? 'selected' : '' }}>

                                    {{ $unidade->unidade }}

                                </option>

                            @endforeach

                            <option
                                value="OUTROS"
                                {{ old('unidade_origem_motoboy') === 'OUTROS' ? 'selected' : '' }}>

                                Outros

                            </option>

                        </select>

                    </div>

                    <div
                        id="div-origem-motoboy-outros"
                        style="{{ old('unidade_origem_motoboy') === 'OUTROS' ? '' : 'display:none;' }}">

                        <div class="form-group">

                            <label>
                                Outra origem
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="origem_motoboy"
                                value="{{ old('origem_motoboy') }}"
                                class="form-control"
                                placeholder="Informe a origem">

                        </div>

                    </div>

                </div>


                <div class="col-md-6">

                    <div class="form-group">

                        <label>
                            Unidade de Destino
                            <span class="text-danger">*</span>
                        </label>

                        <select
                            name="unidade_destino_motoboy"
                            id="unidade_destino_motoboy"
                            class="form-control">

                            <option value="">
                                Selecione
                            </option>

                            @foreach($unidades as $unidade)

                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ old('unidade_destino_motoboy') == $unidade->idunidade ? 'selected' : '' }}>

                                    {{ $unidade->unidade }}

                                </option>

                            @endforeach

                            <option
                                value="OUTROS"
                                {{ old('unidade_destino_motoboy') === 'OUTROS' ? 'selected' : '' }}>

                                Outros

                            </option>

                        </select>

                    </div>

                    <div
                        id="div-destino-motoboy-outros"
                        style="{{ old('unidade_destino_motoboy') === 'OUTROS' ? '' : 'display:none;' }}">

                        <div class="form-group">

                            <label>
                                Outro destino
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="destino_motoboy"
                                value="{{ old('destino_motoboy') }}"
                                class="form-control"
                                placeholder="Informe o destino">

                        </div>

                    </div>

                </div>

            </div>


            {{-- PARADAS DO MOTOBOY --}}

            <div class="row mt-3">
                <div class="col-md-12">
                    <div class="card card-outline card-warning">
                        <div class="card-header py-2">
                            <h3 class="card-title">
                                <i class="fas fa-map-marker-alt"></i>
                                Paradas
                                <small class="text-muted ml-1">(opcional)</small>
                            </h3>
                        </div>
                        <div class="card-body">
                            <div class="row">
    <div class="col-md-12">
        <div class="custom-control custom-checkbox mb-3">
            <input
                type="checkbox"
                class="custom-control-input"
                id="motoboy_sem_horario"
                name="motoboy_sem_horario"
                value="1"
                {{ old('motoboy_sem_horario') ? 'checked' : '' }}>
            <label class="custom-control-label" for="motoboy_sem_horario">
                Sem horário definido
            </label>
            <small class="form-text text-muted">
                Marque esta opção quando a solicitação de Motoboy não possuir horário definido.
            </small>
        </div>
    </div>
</div>


<div id="paradas-motoboy">
                                <div class="parada-motoboy-item row align-items-end">
                                    <div class="col-md-10 parada-unidade-col">
                                        <div class="form-group">
                                            <label>Unidade da Parada</label>
                                            <select name="paradas_motoboy_unidade_id[]" class="form-control parada-unidade">
                                                <option value="">Selecione</option>
                                                @foreach($unidades as $unidade)
                                                    <option value="{{ $unidade->idunidade }}">{{ $unidade->unidade }}</option>
                                                @endforeach
                                                <option value="OUTROS">Outros</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-5 parada-outros" style="display:none;">
                                        <div class="form-group">
                                            <label>Outro local</label>
                                            <input type="text" name="paradas_motoboy_local[]" class="form-control" maxlength="255" placeholder="Informe o local da parada">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <button type="button" class="btn btn-danger btn-remover-parada" style="display:none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <button type="button" id="btn-adicionar-parada-motoboy" class="btn btn-primary mt-2">
                                <i class="fas fa-plus"></i>
                                Adicionar parada
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">


                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Data

                        </label>



                        <input

                            type="date"

                            name="data_saida_motoboy"

                            value="{{ old('data_saida_motoboy') }}"

                            class="form-control">


                    </div>


                </div>





                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Hora

                        </label>



                        <select

                            name="hora_saida_motoboy"

                            id="hora_saida_motoboy"

                            class="form-control">
                            <option value="">Selecione...</option>
                            <option value="09:00" {{ old('hora_saida_motoboy') == '09:00' ? 'selected' : '' }}>09:00</option>
                            <option value="09:30" {{ old('hora_saida_motoboy') == '09:30' ? 'selected' : '' }}>09:30</option>
                            <option value="10:00" {{ old('hora_saida_motoboy') == '10:00' ? 'selected' : '' }}>10:00</option>
                            <option value="10:30" {{ old('hora_saida_motoboy') == '10:30' ? 'selected' : '' }}>10:30</option>
                            <option value="11:00" {{ old('hora_saida_motoboy') == '11:00' ? 'selected' : '' }}>11:00</option>
                            <option value="11:30" {{ old('hora_saida_motoboy') == '11:30' ? 'selected' : '' }}>11:30</option>
                            <option value="12:00" {{ old('hora_saida_motoboy') == '12:00' ? 'selected' : '' }}>12:00</option>
                            <option value="12:30" {{ old('hora_saida_motoboy') == '12:30' ? 'selected' : '' }}>12:30</option>
                            <option value="13:00" {{ old('hora_saida_motoboy') == '13:00' ? 'selected' : '' }}>13:00</option>
                            <option value="13:30" {{ old('hora_saida_motoboy') == '13:30' ? 'selected' : '' }}>13:30</option>
                            <option value="14:00" {{ old('hora_saida_motoboy') == '14:00' ? 'selected' : '' }}>14:00</option>
                            <option value="14:30" {{ old('hora_saida_motoboy') == '14:30' ? 'selected' : '' }}>14:30</option>
                            <option value="15:00" {{ old('hora_saida_motoboy') == '15:00' ? 'selected' : '' }}>15:00</option>
                            <option value="15:30" {{ old('hora_saida_motoboy') == '15:30' ? 'selected' : '' }}>15:30</option>
                            <option value="16:00" {{ old('hora_saida_motoboy') == '16:00' ? 'selected' : '' }}>16:00</option>
                            <option value="16:30" {{ old('hora_saida_motoboy') == '16:30' ? 'selected' : '' }}>16:30</option>
                            <option value="17:00" {{ old('hora_saida_motoboy') == '17:00' ? 'selected' : '' }}>17:00</option>
                        </select>


                    </div>


                </div>


            </div>





            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Observações

                        </label>



                        <textarea

                            name="observacao_motoboy"

                            rows="3"

                            class="form-control">{{ old('observacao_motoboy') }}</textarea>


                    </div>


                </div>


            </div>



        </div>


    </div>


</div>







{{-- CONTINUA PARTE 4/4 --}}


{{-- BLOCO VACINAS --}}

<div id="bloco-vacinas" style="display:none;">


    <div class="card card-outline card-success">


        <div class="card-header">


            <h3 class="card-title">

                <i class="fas fa-syringe"></i>

                Remanejamento

            </h3>


        </div>




        <div class="card-body">



            <div class="row">


                <div class="col-md-6">


                    <div class="form-group">


                        <label>

                            Unidade de Origem

                            <span class="text-danger">*</span>

                        </label>



                        <select

                            name="unidade_origem_id"

                            id="unidade_origem_id"

                            class="form-control">


                            <option value="">

                                Selecione

                            </option>



                            @foreach($unidades as $unidade)


                                <option

                                    value="{{ $unidade->idunidade }}"

                                    {{ old('unidade_origem_id') == $unidade->idunidade ? 'selected' : '' }}>


                                    {{ $unidade->unidade }}


                                </option>


                            @endforeach


                            <option
                                value="OUTROS"
                                {{ old('unidade_origem_id') === 'OUTROS' ? 'selected' : '' }}>
                                Outros
                            </option>


                        </select>

 
                    </div>


                    <div
                        id="div-origem-outros-vacina"
                        style="{{ old('unidade_origem_id') === 'OUTROS' ? '' : 'display:none;' }}">

                        <div class="form-group">
                            <label>
                                Outra origem
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="origem_vacina"
                                value="{{ old('origem_vacina') }}"
                                class="form-control"
                                placeholder="Informe a origem">
                        </div>

                    </div>


                </div>





                <div class="col-md-6">


                    <div class="form-group">


                        <label>

                            Unidade de Destino

                            <span class="text-danger">*</span>

                        </label>



                        <select

                            name="unidade_destino_id"

                            id="unidade_destino_id"

                            class="form-control">


                            <option value="">

                                Selecione

                            </option>



                            @foreach($unidades as $unidade)


                                <option

                                    value="{{ $unidade->idunidade }}"

                                    {{ old('unidade_destino_id') == $unidade->idunidade ? 'selected' : '' }}>


                                    {{ $unidade->unidade }}


                                </option>


                            @endforeach


                            <option
                                value="OUTROS"
                                {{ old('unidade_destino_id') === 'OUTROS' ? 'selected' : '' }}>
                                Outros
                            </option>


                        </select>


                    </div>


                    <div
                        id="div-destino-outros-vacina"
                        style="{{ old('unidade_destino_id') === 'OUTROS' ? '' : 'display:none;' }}">

                        <div class="form-group">
                            <label>
                                Outro destino
                                <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                name="destino_vacina"
                                value="{{ old('destino_vacina') }}"
                                class="form-control"
                                placeholder="Informe o destino">
                        </div>

                    </div>


                </div>


            </div>





            {{-- PARADAS DO REMANEJAMENTO --}}

            <div class="row mt-3">

                <div class="col-md-12">

                    <div class="card card-outline card-warning">

                        <div class="card-header py-2">

                            <h3 class="card-title">

                                <i class="fas fa-map-marker-alt"></i>

                                Paradas
                                <small class="text-muted ml-1">(opcional)</small>

                            </h3>

                        </div>

                        <div class="card-body">

                            <div id="paradas-remanejamento">

                                <div class="parada-remanejamento-item row align-items-end">

                                    <div class="col-md-5">

                                        <div class="form-group">

                                            <label>
                                                Unidade da Parada
                                            </label>

                                            <select
                                                name="paradas_unidade_id[]"
                                                class="form-control parada-unidade">

                                                <option value="">
                                                    Selecione
                                                </option>

                                                @foreach($unidades as $unidade)

                                                    <option value="{{ $unidade->idunidade }}">
                                                        {{ $unidade->unidade }}
                                                    </option>

                                                @endforeach

                                                <option value="OUTROS">
                                                    Outros
                                                </option>

                                            </select>

                                        </div>

                                    </div>

                                    <div class="col-md-5 parada-outros" style="display:none;">

                                        <div class="form-group">

                                            <label>
                                                Outro local
                                            </label>

                                            <input
                                                type="text"
                                                name="paradas_local[]"
                                                class="form-control"
                                                maxlength="255"
                                                placeholder="Informe o local da parada">

                                        </div>

                                    </div>

                                    <div class="col-md-2">

                                        <div class="form-group">

                                            <button
                                                type="button"
                                                class="btn btn-danger btn-remover-parada"
                                                style="display:none;">

                                                <i class="fas fa-trash"></i>

                                            </button>

                                        </div>

                                    </div>

                                </div>

                            </div>

                            <button
                                type="button"
                                id="btn-adicionar-parada-remanejamento"
                                class="btn btn-primary mt-2">

                                <i class="fas fa-plus"></i>
                                Adicionar parada

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Motivo

                            <span class="text-danger">*</span>

                        </label>



                        <textarea

                            name="motivo"

                            rows="3"

                            class="form-control">{{ old('motivo') }}</textarea>


                    </div>


                </div>


            </div>





            {{-- PASSAGEIROS DO REMANEJAMENTO --}}

            <div class="row mt-2">

                <div class="col-md-12">

                    <div class="card card-outline card-info">

                        <div class="card-header py-2">
                            <h3 class="card-title">
                                <i class="fas fa-user-friends"></i>
                                Passageiros
                            </h3>
                        </div>

                        <div class="card-body">

                            <div class="form-group mb-0">

                                <label>
                                    Possui passageiro?
                                    <span class="text-danger">*</span>
                                </label>

                                <div>

                                    <div class="custom-control custom-radio custom-control-inline">

                                        <input
                                            type="radio"
                                            class="custom-control-input"
                                            id="passageiro_remanejamento_nao"
                                            name="passageiro_remanejamento"
                                            value="0"
                                            {{ old('passageiro_remanejamento', '0') == '0' ? 'checked' : '' }}>

                                        <label
                                            class="custom-control-label"
                                            for="passageiro_remanejamento_nao">
                                            Não
                                        </label>

                                    </div>

                                    <div class="custom-control custom-radio custom-control-inline">

                                        <input
                                            type="radio"
                                            class="custom-control-input"
                                            id="passageiro_remanejamento_sim"
                                            name="passageiro_remanejamento"
                                            value="1"
                                            {{ old('passageiro_remanejamento') == '1' ? 'checked' : '' }}>

                                        <label
                                            class="custom-control-label"
                                            for="passageiro_remanejamento_sim">
                                            Sim
                                        </label>

                                    </div>

                                </div>

                            </div>

                            <div
                                id="div-passageiros-remanejamento"
                                class="row mt-3"
                                style="display:none;">

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Passageiro 1
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input
                                            type="text"
                                            name="passageiro_remanejamento_1"
                                            id="passageiro_remanejamento_1"
                                            class="form-control"
                                            maxlength="255"
                                            value="{{ old('passageiro_remanejamento_1') }}">

                                    </div>

                                </div>

                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Passageiro 2
                                            <small class="text-muted">(opcional)</small>
                                        </label>

                                        <input
                                            type="text"
                                            name="passageiro_remanejamento_2"
                                            id="passageiro_remanejamento_2"
                                            class="form-control"
                                            maxlength="255"
                                            value="{{ old('passageiro_remanejamento_2') }}">

                                    </div>

                                </div>

                            </div>

                            <small class="text-muted">
                                No máximo 2 passageiros.
                            </small>

                        </div>

                    </div>

                </div>

            </div>


            <div class="row">


                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Data

                            <span class="text-danger">*</span>

                        </label>



                        <input

                            type="date"

                            name="data_saida_vacina"

                            value="{{ old('data_saida_vacina') }}"

                            class="form-control">


                    </div>


                </div>





                <div class="col-md-3">


                    <div class="form-group">


                        <label>

                            Hora

                            <span class="text-danger">*</span>

                        </label>



                        <select
                                name="hora_saida_vacina"
                                class="form-control">
                                <option value="">Selecione...</option>
                                    <option value="07:00" {{ old('hora_saida_vacina') == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_saida_vacina') == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_saida_vacina') == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_saida_vacina') == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_saida_vacina') == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_saida_vacina') == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_saida_vacina') == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_saida_vacina') == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_saida_vacina') == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_saida_vacina') == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_saida_vacina') == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_saida_vacina') == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_saida_vacina') == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_saida_vacina') == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_saida_vacina') == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_saida_vacina') == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_saida_vacina') == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_saida_vacina') == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_saida_vacina') == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_saida_vacina') == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_saida_vacina') == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>


                    </div>


                </div>





                <div class="col-md-3 d-flex align-items-center">


                    <div class="custom-control custom-switch mt-4">


                        <input

                            type="checkbox"

                            class="custom-control-input"

                            id="retorno_vacina"

                            name="retorno_vacina"

                            value="1">



                        <label

                            class="custom-control-label"

                            for="retorno_vacina">


                            Necessita retorno


                        </label>


                    </div>


                </div>


            </div>





            {{-- RETORNO DO REMANEJAMENTO --}}

            <div id="div-retorno-vacina" style="display:none;">

                <div class="card card-outline card-secondary mt-3">

                    <div class="card-header">
                        <h3 class="card-title">
                            <i class="fas fa-undo"></i>
                            Dados do Retorno
                        </h3>
                    </div>

                    <div class="card-body">

                        <div class="row">

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        Unidade de Origem do Retorno
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="unidade_origem_retorno_id"
                                        id="unidade_origem_retorno_id"
                                        class="form-control">

                                        <option value="">Selecione</option>

                                        @foreach($unidades as $unidade)
                                            <option
                                                value="{{ $unidade->idunidade }}"
                                                {{ old('unidade_origem_retorno_id') == $unidade->idunidade ? 'selected' : '' }}>
                                                {{ $unidade->unidade }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label>
                                        Unidade de Destino do Retorno
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                        name="unidade_destino_retorno_id"
                                        id="unidade_destino_retorno_id"
                                        class="form-control">

                                        <option value="">Selecione</option>

                                        @foreach($unidades as $unidade)
                                            <option
                                                value="{{ $unidade->idunidade }}"
                                                {{ old('unidade_destino_retorno_id') == $unidade->idunidade ? 'selected' : '' }}>
                                                {{ $unidade->unidade }}
                                            </option>
                                        @endforeach

                                    </select>
                                </div>
                            </div>

                        </div>

                        <div class="row">

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>
                                        Data do Retorno
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input
                                        type="date"
                                        name="data_retorno_vacina"
                                        value="{{ old('data_retorno_vacina') }}"
                                        class="form-control">
                                </div>
                            </div>

                            <div class="col-md-3">
                                <div class="form-group">
                                    <label>
                                        Hora do Retorno
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select
                                name="hora_retorno_vacina"
                                class="form-control">
                                <option value="">Selecione...</option>
                                    <option value="07:00" {{ old('hora_retorno_vacina') == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_retorno_vacina') == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_retorno_vacina') == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_retorno_vacina') == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_retorno_vacina') == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_retorno_vacina') == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_retorno_vacina') == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_retorno_vacina') == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_retorno_vacina') == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_retorno_vacina') == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_retorno_vacina') == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_retorno_vacina') == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_retorno_vacina') == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_retorno_vacina') == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_retorno_vacina') == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_retorno_vacina') == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_retorno_vacina') == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_retorno_vacina') == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_retorno_vacina') == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_retorno_vacina') == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_retorno_vacina') == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>


            <div class="row">


                <div class="col-md-12">


                    <div class="form-group">


                        <label>

                            Observações

                        </label>



                        <textarea

                            name="observacao_vacina"

                            rows="3"

                            class="form-control">{{ old('observacao_vacina') }}</textarea>


                    </div>


                </div>


            </div>



        </div>


    </div>


</div>





</div>



<div id="bloco-anexos" style="display:none;">
    <div class="card card-secondary card-outline mt-3">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-paperclip"></i>
                Anexos da Solicitação
            </h3>
        </div>
        <div class="card-body">
            <div class="form-group mb-0">
                <label for="arquivos">Arquivos</label>
                <input
                    type="file"
                    name="arquivos[]"
                    id="arquivos"
                    class="form-control-file"
                    multiple>
                <small class="form-text text-muted">
                    Você pode anexar vários arquivos. Qualquer tipo de arquivo é permitido, com limite de 10 MB por arquivo.
                </small>
            </div>
        </div>
    </div>
</div>


<div id="acoes-formulario" class="card-footer text-right" style="display:none;">
    <a
        href="{{ route('transportes.solicitacoes.index') }}"
        class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>

    <button
        type="submit"
        class="btn btn-success">
        <i class="fas fa-save"></i>
        Salvar Solicitação
    </button>
</div>



</div>



</form>


@stop





@section('js')


<script>


$(function(){


    inicializarFormulario();


    configurarTipoServico();


    configurarRetorno();

    configurarPassageirosRemanejamento();


    configurarDataMinima();


    configurarSelect2();

    configurarOrigemDestinoMotoboy();

    configurarHorarioMotoboy();

    configurarOrigemDestinoVacina();

    configurarParadasRemanejamento();
    configurarParadasRemanejamento('#paradas-motoboy', '#btn-adicionar-parada-motoboy', '.parada-motoboy-item', 'input[name="paradas_motoboy_local[]"]');


});





function inicializarFormulario(){


    esconderTodos();


    $('#div-retorno').hide();


    $('#div-retorno-vacina').hide();


    $('#necessita_retorno').prop('checked', false);


    $('#retorno_vacina').prop('checked', false);


}





function esconderTodos(){


    $('#bloco-passageiros').hide();


    $('#bloco-motoboy').hide();


    $('#bloco-vacinas').hide();


}





function configurarTipoServico(){


    $('#tipo_servico_id').on('change', function(){


        esconderTodos();



        let tipo = $(this).val();




        if(tipo == '1'){
            $('#bloco-passageiros').fadeIn(200);
            $('#bloco-anexos').fadeIn(200);
            $('#acoes-formulario').fadeIn(200);
        }





        if(tipo == '2'){
            $('#bloco-motoboy').fadeIn(200);
            $('#bloco-anexos').fadeIn(200);
            $('#acoes-formulario').fadeIn(200);
        }





        if(tipo == '3'){
            $('#bloco-vacinas').fadeIn(200);
            $('#bloco-anexos').fadeIn(200);
            $('#acoes-formulario').fadeIn(200);
        }


    });



    $('#tipo_servico_id').trigger('change');


}





function configurarRetorno(){


    $('#necessita_retorno').on('change', function(){


        if($(this).is(':checked')){


            $('#div-retorno').slideDown();


        }else{


            $('#div-retorno').slideUp();


        }


    });


    $('#retorno_vacina').on('change', function(){


        if($(this).is(':checked')){


            $('#div-retorno-vacina').slideDown();


        }else{


            $('#div-retorno-vacina').slideUp();


        }


    });


}






function configurarPassageirosRemanejamento(){

    function atualizarPassageirosRemanejamento(){

        const sim =
            $('input[name="passageiro_remanejamento"]:checked').val() === '1';

        if(sim){

            $('#div-passageiros-remanejamento').slideDown(200);

            $('#passageiro_remanejamento_1').prop('required', true);

        }else{

            $('#div-passageiros-remanejamento').slideUp(200);

            $('#passageiro_remanejamento_1').prop('required', false);

            $('#passageiro_remanejamento_1').val('');
            $('#passageiro_remanejamento_2').val('');

        }

    }

    $('input[name="passageiro_remanejamento"]')
        .on('change', atualizarPassageirosRemanejamento);

    atualizarPassageirosRemanejamento();

}


function configurarHorarioMotoboy(){

    function atualizarHorarioMotoboy(){
        const tipo = $('#tipo_servico_id').val();
        const semHorario = $('#motoboy_sem_horario').is(':checked');

        const ehMotoboy = tipo == '2';

        $('#hora_saida_motoboy')
            .prop('disabled', ehMotoboy && semHorario)
            .prop('required', ehMotoboy && !semHorario);

        if(!ehMotoboy || semHorario){
            $('#hora_saida_motoboy').val('');
        }
    }

    $('#motoboy_sem_horario').on('change', atualizarHorarioMotoboy);
    $('#tipo_servico_id').on('change', atualizarHorarioMotoboy);

    atualizarHorarioMotoboy();
}


function configurarDataMinima(){


    $('#tipo_servico_id').on('change', function(){


        let tipo = $(this).val();



        $('input[type=date]').removeAttr('min');



        /*
        |--------------------------------------------------------------------------
        | Somente passageiros possuem prazo
        |--------------------------------------------------------------------------
        */


        if(tipo == '1'){


            let dias = Math.ceil(
                Number({{ $prazoHoras ?? 48 }}) / 24
            );



            let hoje = new Date();



            hoje.setDate(
                hoje.getDate() + dias
            );



            let ano = hoje.getFullYear();


            let mes = String(
                hoje.getMonth() + 1
            ).padStart(2,'0');


            let dia = String(
                hoje.getDate()
            ).padStart(2,'0');



            let data = ano + '-' + mes + '-' + dia;




            $('input[name="data_saida_passageiro"]')
                .attr('min', data);



            $('input[name="data_retorno"]')
                .attr('min', data);



        }


    });



    $('#tipo_servico_id').trigger('change');


}







function configurarOrigemDestinoMotoboy(){

    function atualizarOrigemMotoboy(){

        const outros =
            $('#unidade_origem_motoboy').val() === 'OUTROS';

        $('#div-origem-motoboy-outros').toggle(outros);

        $('#div-origem-motoboy-outros input')
            .prop('required', outros);

        if(!outros){

            $('#div-origem-motoboy-outros input')
                .val('');

        }

    }


    function atualizarDestinoMotoboy(){

        const outros =
            $('#unidade_destino_motoboy').val() === 'OUTROS';

        $('#div-destino-motoboy-outros').toggle(outros);

        $('#div-destino-motoboy-outros input')
            .prop('required', outros);

        if(!outros){

            $('#div-destino-motoboy-outros input')
                .val('');

        }

    }


    $('#unidade_origem_motoboy')
        .on('change', atualizarOrigemMotoboy);

    $('#unidade_destino_motoboy')
        .on('change', atualizarDestinoMotoboy);


    atualizarOrigemMotoboy();
    atualizarDestinoMotoboy();

}


function configurarOrigemDestinoVacina(){

    function atualizarOrigemVacina(){
        const outros = $('#unidade_origem_id').val() === 'OUTROS';
        $('#div-origem-outros-vacina').toggle(outros);
        $('#div-origem-outros-vacina input').prop('required', outros);
        if(!outros){
            $('#div-origem-outros-vacina input').val('');
        }
    }

    function atualizarDestinoVacina(){
        const outros = $('#unidade_destino_id').val() === 'OUTROS';
        $('#div-destino-outros-vacina').toggle(outros);
        $('#div-destino-outros-vacina input').prop('required', outros);
        if(!outros){
            $('#div-destino-outros-vacina input').val('');
        }
    }

    $('#unidade_origem_id').on('change', atualizarOrigemVacina);
    $('#unidade_destino_id').on('change', atualizarDestinoVacina);

    atualizarOrigemVacina();
    atualizarDestinoVacina();
}


function configurarParadasRemanejamento(containerSelector = '#paradas-remanejamento', buttonSelector = '#btn-adicionar-parada-remanejamento', itemSelector = '.parada-remanejamento-item', localSelector = 'input[name="paradas_local[]"]'){

    function configurarParada(item){
        $(item).find('.parada-unidade').on('change', function(){
            const outros = $(this).val() === 'OUTROS';
            $(item).find('.parada-outros').toggle(outros);
            $(item).find('.parada-unidade-col')
                .toggleClass('col-md-10', !outros)
                .toggleClass('col-md-5', outros);
            $(item).find(localSelector).prop('required', outros);
            if(!outros){
                $(item).find(localSelector).val('');
            }
        });
    }

    $(containerSelector + ' ' + itemSelector).each(function(){
        configurarParada(this);
    });

    $(buttonSelector).on('click', function(){
        const original = $(containerSelector + ' ' + itemSelector).first();
        const nova = original.clone();
        nova.find('.parada-unidade').val('');
        nova.find(localSelector).val('');
        nova.find('.parada-outros').hide();
        nova.find('.parada-unidade-col')
            .removeClass('col-md-5')
            .addClass('col-md-10');
        nova.find(localSelector).prop('required', false);
        nova.find('.btn-remover-parada').show();
        $(containerSelector).append(nova);
        configurarParada(nova);
    });

    $(containerSelector).on('click', '.btn-remover-parada', function(){
        const itens = $(containerSelector + ' ' + itemSelector);
        if(itens.length > 1){
            $(this).closest(itemSelector).remove();
        }
    });
}


function configurarSelect2(){


    $('#unidade_origem_id').select2({

        width:'100%',

        placeholder:'Selecione'

    });



    $('#unidade_destino_id').select2({

        width:'100%',

        placeholder:'Selecione'

    });


    $('#unidade_origem_retorno_id').select2({

        width:'100%',

        placeholder:'Selecione'

    });


    $('#unidade_destino_retorno_id').select2({

        width:'100%',

        placeholder:'Selecione'

    });


    $('#unidade_origem_motoboy').select2({

        width:'100%',

        placeholder:'Selecione'

    });


    $('#unidade_destino_motoboy').select2({

        width:'100%',

        placeholder:'Selecione'

    });


}



    /*
     * Seletor visual dos tipos de serviço.
     * Não substitui o select original: apenas sincroniza a
     * interface visual com #tipo_servico_id, preservando
     * toda a lógica existente do formulário.
     */
    $(function () {

        function atualizarCardsTipoServico() {
            const valor = $('#tipo_servico_id').val();

            $('.transport-service-card').removeClass('active');

            $('.transport-service-card[data-service-value="' + valor + '"]')
                .addClass('active');
        }

        $('.transport-service-card').on('click', function () {

            const valor = String($(this).data('service-value'));

            $('#tipo_servico_id')
                .val(valor)
                .trigger('change');

            atualizarCardsTipoServico();
        });

        $('#tipo_servico_id').on('change', function () {
            atualizarCardsTipoServico();
        });

        atualizarCardsTipoServico();
    });


</script>


@stop