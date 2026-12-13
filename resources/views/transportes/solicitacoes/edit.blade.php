@extends('adminlte::page')

@section('title', 'Editar Solicitação de Transporte')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">
            <i class="fas fa-edit text-primary"></i>
            Editar Solicitação de Transporte
        </h1>

        <small class="text-muted">
            Alteração de solicitação pendente.
        </small>

    </div>

</div>

@stop


@section('content')


@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="fas fa-check-circle"></i>

    {{ session('success') }}

    <button type="button" class="close" data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

@endif


@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    <i class="fas fa-times-circle"></i>

    {{ session('error') }}

    <button type="button" class="close" data-dismiss="alert">

        <span>&times;</span>

    </button>

</div>

@endif


@if($errors->any())

<div class="alert alert-danger">

    <i class="fas fa-exclamation-circle"></i>

    Foram encontrados erros.

    <ul class="mb-0 mt-2">

        @foreach($errors->all() as $erro)

            <li>{{ $erro }}</li>

        @endforeach

    </ul>

</div>

@endif


<form
    action="{{ route('transportes.solicitacoes.update', $solicitacao->id) }}"
    method="POST"
    enctype="multipart/form-data">

    @csrf

    @method('PUT')


    <div class="card card-primary card-outline shadow-sm">


        {{-- ========================================================= --}}
        {{-- CABEÇALHO --}}
        {{-- ========================================================= --}}

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-file-alt"></i>

                Dados da Solicitação

            </h3>

        </div>


        <div class="card-body">


            {{-- ========================================================= --}}
            {{-- TIPO DE SERVIÇO --}}
            {{-- ========================================================= --}}

            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

                        <label>

                            Tipo de Serviço

                            <span class="text-danger">*</span>

                        </label>

                        <select
                            id="tipo_servico_id"
                            name="tipo_servico_id"
                            class="form-control"
                            required>

                            <option value="">
                                Selecione...
                            </option>

                            @foreach($tipos as $tipo)

                                <option
                                    value="{{ $tipo->id }}"
                                    {{ old('tipo_servico_id', $solicitacao->tipo_servico_id) == $tipo->id ? 'selected' : '' }}>

                                    {{ $tipo->descricao }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>


            <hr>


            {{-- ========================================================= --}}
            {{-- PASSAGEIROS --}}
            {{-- ========================================================= --}}

            <div
                id="bloco-passageiros"
                style="display:none;">

                <div class="card card-outline card-primary">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-users"></i>

                            Transporte de Passageiros

                        </h3>

                    </div>


                    <div class="card-body">


                        {{-- PASSAGEIROS --}}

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
                                        class="form-control">{{ old('passageiros', $solicitacao->passageiro) }}</textarea>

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
                                        value="{{ old('quantidade_passageiros', $solicitacao->quantidade_passageiros) }}"
                                        class="form-control">

                                </div>

                            </div>

                        </div>


                        {{-- MOTIVO --}}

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
                                        class="form-control">{{ old('motivo_passageiro', $solicitacao->motivo) }}</textarea>

                                </div>

                            </div>

                        </div>


                        {{-- ORIGEM / DESTINO --}}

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
                                        value="{{ old('origem_passageiro', $solicitacao->origem) }}"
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
                                        value="{{ old('destino_passageiro', $solicitacao->destino) }}"
                                        class="form-control">

                                </div>

                            </div>

                        </div>


                        {{-- DATA / HORA --}}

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
                                        value="{{ old(
                                            'data_saida_passageiro',
                                            $solicitacao->data_saida
                                                ? \Carbon\Carbon::parse($solicitacao->data_saida)->format('Y-m-d')
                                                : ''
                                        ) }}"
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
                                    <option value="07:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_saida_passageiro', $solicitacao->hora_saida) == '17:00' ? 'selected' : '' }}>17:00</option>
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
                                        class="custom-control-input"
                                        {{ old('necessita_retorno', $solicitacao->necessita_retorno) ? 'checked' : '' }}>

                                    <label
                                        class="custom-control-label"
                                        for="necessita_retorno">

                                        Necessita retorno

                                    </label>

                                </div>

                            </div>

                        </div>


                        {{-- RETORNO PASSAGEIROS --}}

                        <div
                            id="div-retorno"
                            style="{{ old('necessita_retorno', $solicitacao->necessita_retorno) ? '' : 'display:none;' }}">

                            <div class="card card-secondary mt-3">

                                <div class="card-header">

                                    <h3 class="card-title">

                                        <i class="fas fa-undo"></i>

                                        Dados do Retorno

                                    </h3>

                                </div>


                                <div class="card-body">

                                    <div class="row">

                                        <div class="col-md-3">

                                            <div class="form-group">

                                                <label>
                                                    Data do Retorno
                                                </label>

                                                <input
                                                    type="date"
                                                    name="data_retorno"
                                                    value="{{ old(
                                                        'data_retorno',
                                                        $solicitacao->data_retorno
                                                            ? \Carbon\Carbon::parse($solicitacao->data_retorno)->format('Y-m-d')
                                                            : ''
                                                    ) }}"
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
                                    <option value="07:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_retorno', $solicitacao->hora_retorno) == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_retorno', $solicitacao->hora_retorno) == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>


                        {{-- OBSERVAÇÃO --}}

                        <div class="row">

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>
                                        Observações
                                    </label>

                                    <textarea
                                        name="observacao_passageiro"
                                        rows="3"
                                        class="form-control">{{ old('observacao_passageiro', $solicitacao->observacao) }}</textarea>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>

            </div>


            {{-- ========================================================= --}}
            {{-- MOTOBOY --}}
            {{-- ========================================================= --}}

            <div
                id="bloco-motoboy"
                style="display:none;">

                <div class="card card-outline card-warning">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-motorcycle"></i>

                            Serviço de Motoboy

                        </h3>

                    </div>


                    <div class="card-body">


                        {{-- TIPO --}}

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
                                                class="custom-control-input"
                                                {{ $solicitacao->retirada_documento && !$solicitacao->entrega_documento ? 'checked' : '' }}>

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
                                                class="custom-control-input"
                                                {{ !$solicitacao->retirada_documento && $solicitacao->entrega_documento ? 'checked' : '' }}>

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
                                                class="custom-control-input"
                                                {{ $solicitacao->retirada_documento && $solicitacao->entrega_documento ? 'checked' : '' }}>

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


                        {{-- MOTIVO --}}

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
                                        class="form-control">{{ old('motivo_motoboy', $solicitacao->motivo) }}</textarea>

                                </div>

                            </div>

                        </div>


                        {{-- DOCUMENTOS --}}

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
                                        class="form-control">{{ old('descricao_documento', $solicitacao->descricao_documento) }}</textarea>

                                </div>

                            </div>

                        </div>


                        {{-- ORIGEM / DESTINO --}}

                        @php
                            $origemMotoboySelecionada = old(
                                'unidade_origem_motoboy',
                                $solicitacao->id_unidade_origem
                                    ?: ($solicitacao->origem ? 'OUTROS' : '')
                            );

                            $destinoMotoboySelecionado = old(
                                'unidade_destino_motoboy',
                                $solicitacao->id_unidade_destino
                                    ?: ($solicitacao->destino ? 'OUTROS' : '')
                            );

                            $origemMotoboyOutro = old(
                                'origem_motoboy',
                                $solicitacao->origem
                            );

                            $destinoMotoboyOutro = old(
                                'destino_motoboy',
                                $solicitacao->destino
                            );
                        @endphp

                        <div class="row">

                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Unidade de Origem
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
                                                {{ (string) $origemMotoboySelecionada === (string) $unidade->idunidade ? 'selected' : '' }}>

                                                {{ $unidade->unidade }}

                                            </option>

                                        @endforeach

                                        <option
                                            value="OUTROS"
                                            {{ $origemMotoboySelecionada === 'OUTROS' ? 'selected' : '' }}>

                                            Outros

                                        </option>

                                    </select>

                                </div>

                                <div
                                    class="form-group"
                                    id="div-origem-motoboy-outros"
                                    style="{{ $origemMotoboySelecionada === 'OUTROS' ? '' : 'display:none;' }}">

                                    <label>
                                        Outra origem
                                    </label>

                                    <input
                                        type="text"
                                        name="origem_motoboy"
                                        value="{{ $origemMotoboyOutro }}"
                                        class="form-control"
                                        placeholder="Informe a origem">

                                </div>

                            </div>


                            <div class="col-md-6">

                                <div class="form-group">

                                    <label>
                                        Unidade de Destino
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
                                                {{ (string) $destinoMotoboySelecionado === (string) $unidade->idunidade ? 'selected' : '' }}>

                                                {{ $unidade->unidade }}

                                            </option>

                                        @endforeach

                                        <option
                                            value="OUTROS"
                                            {{ $destinoMotoboySelecionado === 'OUTROS' ? 'selected' : '' }}>

                                            Outros

                                        </option>

                                    </select>

                                </div>

                                <div
                                    class="form-group"
                                    id="div-destino-motoboy-outros"
                                    style="{{ $destinoMotoboySelecionado === 'OUTROS' ? '' : 'display:none;' }}">

                                    <label>
                                        Outro destino
                                    </label>

                                    <input
                                        type="text"
                                        name="destino_motoboy"
                                        value="{{ $destinoMotoboyOutro }}"
                                        class="form-control"
                                        placeholder="Informe o destino">

                                </div>

                            </div>

                        </div>


                        {{-- DATA / HORA --}}

                        <div class="row">

                            <div class="col-md-3">

                                <div class="form-group">

                                    <label>
                                        Data
                                    </label>

                                    <input
                                        type="date"
                                        name="data_saida_motoboy"
                                        value="{{ old(
                                            'data_saida_motoboy',
                                            $solicitacao->data_saida
                                                ? \Carbon\Carbon::parse($solicitacao->data_saida)->format('Y-m-d')
                                                : ''
                                        ) }}"
                                        class="form-control">

                                </div>

                            </div>


                            <div class="col-md-3">

                                <div class="form-group">

                                    <label>
                                        Hora
                                    </label>

                                    <input
                                        type="time"
                                        name="hora_saida_motoboy"
                                        value="{{ old('hora_saida_motoboy', $solicitacao->hora_saida) }}"
                                        class="form-control">

                                </div>

                            </div>

                        </div>


                        {{-- OBSERVAÇÕES --}}

                        

                        <div class="row">

                            <div class="col-md-6 d-flex align-items-center">

                                <div class="custom-control custom-switch mt-2 mb-3">

                                    <input
                                        type="checkbox"
                                        name="motoboy_sem_horario"
                                        value="1"
                                        id="motoboy_sem_horario"
                                        class="custom-control-input"
                                        {{ old('motoboy_sem_horario', !$solicitacao->hora_saida) ? 'checked' : '' }}>

                                    <label class="custom-control-label" for="motoboy_sem_horario">
                                        Sem horário definido
                                    </label>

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
                                        class="form-control">{{ old('observacao_motoboy', $solicitacao->observacao) }}</textarea>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>

                        {{-- PARADAS DO MOTOBOY --}}

                        @php
                            $paradasUnidadesOldMotoboy = old('paradas_motoboy_unidade_id');
                            $paradasLocaisOldMotoboy = old('paradas_motoboy_local');

                            if (is_array($paradasUnidadesOldMotoboy)) {
                                $paradasMotoboyExibicao = [];
                                foreach ($paradasUnidadesOldMotoboy as $indice => $valor) {
                                    $paradasMotoboyExibicao[] = [
                                        'idunidade' => $valor,
                                        'local' => $paradasLocaisOldMotoboy[$indice] ?? '',
                                    ];
                                }
                            } elseif (isset($paradas) && $paradas->count() && (int) $solicitacao->tipo_servico_id === 2) {
                                $paradasMotoboyExibicao = $paradas->map(function ($parada) {
                                    return [
                                        'idunidade' => $parada->idunidade,
                                        'local' => $parada->local,
                                    ];
                                })->values()->toArray();
                            } else {
                                $paradasMotoboyExibicao = [[
                                    'idunidade' => '',
                                    'local' => '',
                                ]];
                            }
                        @endphp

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
                                        <div id="paradas-motoboy">
                                            @foreach($paradasMotoboyExibicao as $indice => $parada)
                                                @php
                                                    $paradaUnidade = (string) ($parada['idunidade'] ?? '');
                                                    $paradaLocal = $parada['local'] ?? '';
                                                    $paradaOutros = $paradaUnidade === 'OUTROS'
                                                        || ($paradaUnidade === '' && $paradaLocal !== '');
                                                @endphp
                                                <div class="parada-motoboy-item row align-items-end">
                                                    <div class="{{ $paradaOutros ? 'col-md-5' : 'col-md-10' }} parada-unidade-col">
                                                        <div class="form-group">
                                                            <label>Unidade da Parada</label>
                                                            <select name="paradas_motoboy_unidade_id[]" class="form-control parada-unidade">
                                                                <option value="">Selecione</option>
                                                                @foreach($unidades as $unidade)
                                                                    <option value="{{ $unidade->idunidade }}" {{ $paradaUnidade === (string) $unidade->idunidade ? 'selected' : '' }}>
                                                                        {{ $unidade->unidade }}
                                                                    </option>
                                                                @endforeach
                                                                <option value="OUTROS" {{ $paradaOutros ? 'selected' : '' }}>Outros</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-5 parada-outros" style="{{ $paradaOutros ? '' : 'display:none;' }}">
                                                        <div class="form-group">
                                                            <label>Outro local</label>
                                                            <input type="text" name="paradas_motoboy_local[]" class="form-control" maxlength="255" value="{{ $paradaLocal }}" placeholder="Informe o local da parada">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <button type="button" class="btn btn-danger btn-remover-parada" style="{{ count($paradasMotoboyExibicao) > 1 ? '' : 'display:none;' }}">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <button type="button" id="btn-adicionar-parada-motoboy" class="btn btn-primary mt-2">
                                            <i class="fas fa-plus"></i>
                                            Adicionar parada
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>



            </div>


            {{-- ========================================================= --}}
            

{{-- REMANEJAMENTO DE VACINAS --}}
            {{-- ========================================================= --}}

            <div
                id="bloco-vacinas"
                style="display:none;">

                <div class="card card-outline card-success">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-syringe"></i>

                            Remanejamento de Vacinas

                        </h3>

                    </div>


                    <div class="card-body">


                        {{-- ================================================= --}}
                        {{-- IDA --}}
                        {{-- ================================================= --}}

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
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Selecione
                                        </option>

                                        @foreach($unidades as $unidade)

                                            <option
                                                value="{{ $unidade->idunidade }}"
                                                {{ old(
                                                    'unidade_origem_id',
                                                    $solicitacao->id_unidade_origem
                                                ) == $unidade->idunidade ? 'selected' : '' }}>

                                                {{ $unidade->unidade }}

                                            </option>

                                        @endforeach

                                    </select>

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
                                        class="form-control"
                                        required>

                                        <option value="">
                                            Selecione
                                        </option>

                                        @foreach($unidades as $unidade)

                                            <option
                                                value="{{ $unidade->idunidade }}"
                                                {{ old(
                                                    'unidade_destino_id',
                                                    $solicitacao->id_unidade_destino
                                                ) == $unidade->idunidade ? 'selected' : '' }}>

                                                {{ $unidade->unidade }}

                                            </option>

                                        @endforeach

                                    </select>

                                </div>

                            </div>

                        </div>


                        {{-- ROTA DA IDA --}}

                        <div class="alert alert-light border">

                            <i class="fas fa-arrow-right text-success"></i>

                            <strong>Ida:</strong>

                            Unidade de origem

                            <i class="fas fa-long-arrow-alt-right mx-2"></i>

                            Unidade de destino

                        </div>


                        {{-- PARADAS DO REMANEJAMENTO --}}

                        @php
                            $paradasUnidadesOld = old('paradas_unidade_id');
                            $paradasLocaisOld = old('paradas_local');

                            $temParadasOld = is_array($paradasUnidadesOld);

                            if ($temParadasOld) {
                                $paradasExibicao = [];

                                foreach ($paradasUnidadesOld as $indice => $valor) {
                                    $paradasExibicao[] = [
                                        'idunidade' => $valor,
                                        'local' => $paradasLocaisOld[$indice] ?? '',
                                    ];
                                }
                            } elseif (isset($paradas) && $paradas->count()) {
                                $paradasExibicao = $paradas->map(function ($parada) {
                                    return [
                                        'idunidade' => $parada->idunidade,
                                        'local' => $parada->local,
                                    ];
                                })->values()->toArray();
                            } else {
                                $paradasExibicao = [
                                    [
                                        'idunidade' => '',
                                        'local' => '',
                                    ]
                                ];
                            }
                        @endphp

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

                                            @foreach($paradasExibicao as $indice => $parada)

                                                @php
                                                    $paradaUnidade = (string) ($parada['idunidade'] ?? '');
                                                    $paradaLocal = $parada['local'] ?? '';
                                                    $paradaOutros = $paradaUnidade === 'OUTROS'
                                                        || ($paradaUnidade === '' && $paradaLocal !== '');
                                                @endphp

                                                <div class="parada-remanejamento-item row align-items-end">

                                                    <div class="{{ $paradaOutros ? 'col-md-5' : 'col-md-10' }} parada-unidade-col">

                                                        <div class="form-group">

                                                            <label>Unidade da Parada</label>

                                                            <select
                                                                name="paradas_unidade_id[]"
                                                                class="form-control parada-unidade">

                                                                <option value="">
                                                                    Selecione
                                                                </option>

                                                                @foreach($unidades as $unidade)

                                                                    <option
                                                                        value="{{ $unidade->idunidade }}"
                                                                        {{ $paradaUnidade === (string) $unidade->idunidade ? 'selected' : '' }}>

                                                                        {{ $unidade->unidade }}

                                                                    </option>

                                                                @endforeach

                                                                <option
                                                                    value="OUTROS"
                                                                    {{ $paradaOutros ? 'selected' : '' }}>

                                                                    Outros

                                                                </option>

                                                            </select>

                                                        </div>

                                                    </div>

                                                    <div
                                                        class="col-md-5 parada-outros"
                                                        style="{{ $paradaOutros ? '' : 'display:none;' }}">

                                                        <div class="form-group">

                                                            <label>Outro local</label>

                                                            <input
                                                                type="text"
                                                                name="paradas_local[]"
                                                                class="form-control"
                                                                maxlength="255"
                                                                value="{{ $paradaLocal }}"
                                                                placeholder="Informe o local da parada">

                                                        </div>

                                                    </div>

                                                    <div class="{{ $paradaOutros ? 'col-md-2' : 'col-md-2' }}">

                                                        <div class="form-group">

                                                            <button
                                                                type="button"
                                                                class="btn btn-danger btn-remover-parada"
                                                                style="{{ count($paradasExibicao) > 1 ? '' : 'display:none;' }}">

                                                                <i class="fas fa-trash"></i>

                                                            </button>

                                                        </div>

                                                    </div>

                                                </div>

                                            @endforeach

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


                        {{-- MOTIVO --}}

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
                                        class="form-control"
                                        required>{{ old('motivo', $solicitacao->motivo) }}</textarea>

                                </div>

                            </div>

                        </div>


                        {{-- PASSAGEIROS DO REMANEJAMENTO --}}

                        @php
                            $passageirosRemanejamento = array_values(array_filter(
                                preg_split('/\r\n|\r|\n/', (string) $solicitacao->passageiro)
                            ));

                            $passageiroRemanejamento = old(
                                'passageiro_remanejamento',
                                !empty($passageirosRemanejamento) ? '1' : '0'
                            );
                        @endphp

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
                                                        {{ $passageiroRemanejamento == '0' ? 'checked' : '' }}>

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
                                                        {{ $passageiroRemanejamento == '1' ? 'checked' : '' }}>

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
                                            style="{{ $passageiroRemanejamento == '1' ? '' : 'display:none;' }}">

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
                                                        value="{{ old('passageiro_remanejamento_1', $passageirosRemanejamento[0] ?? '') }}">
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
                                                        value="{{ old('passageiro_remanejamento_2', $passageirosRemanejamento[1] ?? '') }}">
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


                        {{-- DATA / HORA IDA --}}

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
                                        value="{{ old(
                                            'data_saida_vacina',
                                            $solicitacao->data_saida
                                                ? \Carbon\Carbon::parse($solicitacao->data_saida)->format('Y-m-d')
                                                : ''
                                        ) }}"
                                        class="form-control"
                                        required>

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
                                         class="form-control"
                                         required>
                                         <option value="">Selecione...</option>
                                    <option value="07:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_saida_vacina', $solicitacao->hora_saida) == '17:00' ? 'selected' : '' }}>17:00</option>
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
                                        value="1"
                                        {{ old(
                                            'retorno_vacina',
                                            $solicitacao->necessita_retorno
                                        ) ? 'checked' : '' }}>

                                    <label
                                        class="custom-control-label"
                                        for="retorno_vacina">

                                        Necessita retorno

                                    </label>

                                </div>

                            </div>

                        </div>


                        {{-- ================================================= --}}
                        {{-- RETORNO VACINA --}}
                        {{-- ================================================= --}}

                        <div
                            id="div-retorno-vacina"
                            style="{{ old(
                                'retorno_vacina',
                                $solicitacao->necessita_retorno
                            ) ? '' : 'display:none;' }}">

                            <div class="card card-secondary mt-3">

                                <div class="card-header">

                                    <h3 class="card-title">

                                        <i class="fas fa-undo"></i>

                                        Dados do Retorno

                                    </h3>

                                </div>


                                <div class="card-body">


                                    {{-- ROTA INVERSA --}}

                                    <div class="alert alert-info">

                                        <i class="fas fa-info-circle"></i>

                                        <strong>Rota do retorno:</strong>

                                        a unidade de destino da ida será a origem do retorno,
                                        e a unidade de origem da ida será o destino do retorno.

                                    </div>


                                    <div class="row">

                                        <div class="col-md-6">

                                            <div class="form-group">

                                                <label>
                                                    Origem do Retorno
                                                </label>

                                                <input
                                                    type="text"
                                                    id="origem_retorno_vacina"
                                                    class="form-control"
                                                    readonly>

                                            </div>

                                        </div>


                                        <div class="col-md-6">

                                            <div class="form-group">

                                                <label>
                                                    Destino do Retorno
                                                </label>

                                                <input
                                                    type="text"
                                                    id="destino_retorno_vacina"
                                                    class="form-control"
                                                    readonly>

                                            </div>

                                        </div>

                                    </div>


                                    {{-- DATA / HORA RETORNO --}}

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
                                                    value="{{ old(
                                                        'data_retorno_vacina',
                                                        $solicitacao->data_retorno
                                                            ? \Carbon\Carbon::parse($solicitacao->data_retorno)->format('Y-m-d')
                                                            : ''
                                                    ) }}"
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
                                    <option value="07:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '07:00' ? 'selected' : '' }}>07:00</option>
                                    <option value="07:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '07:30' ? 'selected' : '' }}>07:30</option>
                                    <option value="08:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '08:00' ? 'selected' : '' }}>08:00</option>
                                    <option value="08:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '08:30' ? 'selected' : '' }}>08:30</option>
                                    <option value="09:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '09:00' ? 'selected' : '' }}>09:00</option>
                                    <option value="09:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '09:30' ? 'selected' : '' }}>09:30</option>
                                    <option value="10:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '10:00' ? 'selected' : '' }}>10:00</option>
                                    <option value="10:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '10:30' ? 'selected' : '' }}>10:30</option>
                                    <option value="11:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '11:00' ? 'selected' : '' }}>11:00</option>
                                    <option value="11:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '11:30' ? 'selected' : '' }}>11:30</option>
                                    <option value="12:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '12:00' ? 'selected' : '' }}>12:00</option>
                                    <option value="12:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '12:30' ? 'selected' : '' }}>12:30</option>
                                    <option value="13:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '13:00' ? 'selected' : '' }}>13:00</option>
                                    <option value="13:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '13:30' ? 'selected' : '' }}>13:30</option>
                                    <option value="14:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '14:00' ? 'selected' : '' }}>14:00</option>
                                    <option value="14:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '14:30' ? 'selected' : '' }}>14:30</option>
                                    <option value="15:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '15:00' ? 'selected' : '' }}>15:00</option>
                                    <option value="15:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '15:30' ? 'selected' : '' }}>15:30</option>
                                    <option value="16:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '16:00' ? 'selected' : '' }}>16:00</option>
                                    <option value="16:30" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '16:30' ? 'selected' : '' }}>16:30</option>
                                    <option value="17:00" {{ old('hora_retorno_vacina', $solicitacao->hora_retorno) == '17:00' ? 'selected' : '' }}>17:00</option>
                            </select>

                                            </div>

                                        </div>

                                    </div>


                                </div>

                            </div>

                        </div>


                        {{-- OBSERVAÇÕES --}}

                        <div class="row">

                            <div class="col-md-12">

                                <div class="form-group">

                                    <label>
                                        Observações
                                    </label>

                                    <textarea
                                        name="observacao_vacina"
                                        rows="3"
                                        class="form-control">{{ old('observacao_vacina', $solicitacao->observacao) }}</textarea>

                                </div>

                            </div>

                        </div>


                    </div>

                </div>

            </div>


        </div>


        {{-- ========================================================= --}}
        {{-- ANEXOS --}}
        {{-- ========================================================= --}}

        <div class="card card-secondary card-outline mt-3">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-paperclip"></i>
                    Anexos da Solicitação
                </h3>
            </div>

            <div class="card-body">

                @if(isset($solicitacao->anexos) && $solicitacao->anexos->count())
                    <div class="table-responsive mb-4">
                        <table class="table table-sm table-bordered table-hover mb-0">
                            <thead class="thead-light">
                                <tr>
                                    <th>Arquivo</th>
                                    <th class="text-center" style="width: 130px;">Tamanho</th>
                                    <th class="text-center" style="width: 170px;">Data</th>
                                    <th class="text-center" style="width: 110px;">Ação</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($solicitacao->anexos as $anexo)
                                    <tr>
                                        <td class="align-middle">
                                            <i class="fas fa-file-alt text-primary mr-1"></i>
                                            {{ $anexo->nome_original }}
                                        </td>
                                        <td class="text-center align-middle">
                                            @php
                                                $tamanho = (int) ($anexo->tamanho ?? 0);

                                                if ($tamanho >= 1024 * 1024) {
                                                    $tamanhoFormatado = number_format($tamanho / (1024 * 1024), 2, ',', '.') . ' MB';
                                                } elseif ($tamanho >= 1024) {
                                                    $tamanhoFormatado = number_format($tamanho / 1024, 2, ',', '.') . ' KB';
                                                } else {
                                                    $tamanhoFormatado = $tamanho . ' B';
                                                }
                                            @endphp

                                            {{ $tamanhoFormatado }}
                                        </td>
                                        <td class="text-center align-middle">
                                            {{ $anexo->created_at ? $anexo->created_at->format('d/m/Y H:i') : '—' }}
                                        </td>
                                        <td class="text-center align-middle">
                                            <button
                                                type="submit"
                                                name="excluir_anexo_id"
                                                value="{{ $anexo->id }}"
                                                class="btn btn-danger btn-sm"
                                                title="Excluir anexo">
                                                <i class="fas fa-trash"></i>
                                                Excluir
                                            </button>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="alert alert-light border mb-4">
                        <i class="fas fa-info-circle text-muted mr-1"></i>
                        Nenhum anexo foi adicionado a esta solicitação.
                    </div>
                @endif

                <div class="form-group mb-0">
                    <label for="arquivos">
                        Adicionar novos arquivos
                    </label>

                    <input
                        type="file"
                        name="arquivos[]"
                        id="arquivos"
                        class="form-control-file"
                        multiple>

                    <small class="form-text text-muted">
                        Você pode anexar vários arquivos. Cada arquivo pode ter no máximo 10 MB.
                    </small>
                </div>

            </div>
        </div>


        {{-- ========================================================= --}}
        {{-- RODAPÉ --}}
        {{-- ========================================================= --}}

        <div class="card-footer text-right">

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

                Atualizar Solicitação

            </button>

        </div>

    </div>


</form>

@stop


@section('css')
<style>
/* ==========================================================
   EDITAR SOLICITAÇÃO DE TRANSPORTE
   REDESIGN VISUAL — SOMENTE LAYOUT
   ========================================================== */

.content-wrapper { background: #f3f7fb; }
.content { padding-left: 20px; padding-right: 20px; }

/* CABEÇALHO */
.content-header {
    background: #fff;
    border-bottom: 1px solid #dce6ef;
    padding: 14px 20px;
    margin-bottom: 15px;
}
.content-header h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #102a56;
    font-size: 1.48rem;
    font-weight: 700;
    line-height: 1.2;
}
.content-header h1 i {
    width: 44px;
    height: 44px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f2ff;
    color: #087df0 !important;
    font-size: 1.25rem;
}
.content-header small {
    display: block;
    margin-left: 54px;
    margin-top: 2px;
    color: #64748b !important;
    font-size: .76rem;
}
.content-header .btn {
    min-height: 38px;
    border-radius: 6px;
    font-weight: 700;
}

/* ALERTAS */
.alert {
    border-radius: 8px;
    border-width: 1px;
    box-shadow: 0 2px 8px rgba(20,45,75,.045);
    font-size: .81rem;
}
.alert-success { background:#effaf3; border-color:#b8e2c5; color:#23683b; }
.alert-danger  { background:#fff1f2; border-color:#efbcc2; color:#8b2530; }
.alert-info    { background:#edf8fc; border-color:#b8e0eb; color:#24596b; }
.alert-warning { background:#fff8e8; border-color:#efd28a; color:#74550d; }

/* CARD PRINCIPAL */
.content > form > .card {
    border: 1px solid #d7e1eb !important;
    border-radius: 9px !important;
    background: #fff;
    box-shadow: 0 3px 14px rgba(20,45,75,.065) !important;
    overflow: hidden;
}
.content > form > .card > .card-header {
    min-height: 48px;
    padding: 9px 15px !important;
    display: flex;
    align-items: center;
    background: #087df0 !important;
    color: #fff !important;
    border: 0 !important;
}
.content > form > .card > .card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    font-size: .94rem;
    font-weight: 700;
}
.content > form > .card > .card-header .card-title i {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.16);
}
.content > form > .card > .card-body { padding: 17px !important; }

/* CAMPOS */
.form-group { margin-bottom: 13px; }
.form-group label {
    color: #173b66;
    font-size: .75rem;
    font-weight: 700;
    margin-bottom: 5px;
}
.form-control {
    min-height: 39px;
    border: 1px solid #c9d6e3;
    border-radius: 6px;
    color: #405a76;
    background: #fff;
    font-size: .79rem;
}
.form-control:focus {
    border-color: #1687ef;
    box-shadow: 0 0 0 2px rgba(8,125,240,.09);
}
textarea.form-control { line-height: 1.45; resize: vertical; }

/* PASSAGEIROS */
#bloco-passageiros > .card {
    border: 1px solid #cfe2f4 !important;
    border-radius: 8px !important;
    box-shadow: none !important;
    overflow: hidden;
}
#bloco-passageiros > .card > .card-header {
    min-height: 45px;
    padding: 8px 13px !important;
    background: #e8f4ff !important;
    color: #087df0 !important;
    border-bottom: 1px solid #d2e7f8 !important;
}
#bloco-passageiros > .card > .card-header .card-title {
    color: #087df0 !important;
    font-size: .9rem;
    font-weight: 700;
}
#bloco-passageiros > .card > .card-body { padding: 15px !important; }

/* MOTOBOY */
#bloco-motoboy > .card {
    border: 1px solid #efd99d !important;
    border-radius: 8px !important;
    box-shadow: none !important;
}
#bloco-motoboy > .card > .card-header {
    min-height: 45px;
    padding: 8px 13px !important;
    background: #fff7e5 !important;
    color: #72540b !important;
    border-bottom: 1px solid #f0dda7 !important;
}
#bloco-motoboy > .card > .card-header .card-title { color:#72540b !important; }

/* VACINAS */
#bloco-vacinas > .card {
    border: 1px solid #c6e4d0 !important;
    border-radius: 8px !important;
    box-shadow: none !important;
}
#bloco-vacinas > .card > .card-header {
    min-height: 45px;
    padding: 8px 13px !important;
    background: #eaf8ef !important;
    color: #168346 !important;
    border-bottom: 1px solid #cce7d5 !important;
}
#bloco-vacinas > .card > .card-header .card-title { color:#168346 !important; }

/* CARDS INTERNOS */
#bloco-passageiros .card-secondary,
#bloco-vacinas .card-secondary,
#bloco-vacinas .card-info {
    border: 1px solid #d7e1eb !important;
    border-radius: 7px !important;
    box-shadow: none !important;
    overflow: hidden;
}
#bloco-passageiros .card-secondary > .card-header,
#bloco-vacinas .card-secondary > .card-header,
#bloco-vacinas .card-info > .card-header {
    min-height: 41px;
    padding: 7px 11px !important;
    background: #f1f5f9 !important;
    color: #294766 !important;
    border-bottom: 1px solid #dbe4ec !important;
}
#bloco-passageiros .card-secondary > .card-body,
#bloco-vacinas .card-secondary > .card-body,
#bloco-vacinas .card-info > .card-body { padding:13px !important; }

/* ROTA */
#bloco-vacinas .alert-light {
    background:#f4f8fb !important;
    border:1px solid #d9e4ec !important;
    color:#425d77;
    border-radius:7px;
}
#bloco-vacinas .alert-light .text-success { color:#168346 !important; }

/* PARADAS */
.card-outline.card-warning {
    border:1px solid #ead49a !important;
    border-radius:7px !important;
    box-shadow:none !important;
    overflow:hidden;
}
.card-outline.card-warning > .card-header {
    min-height:41px;
    padding:7px 11px !important;
    background:#fff8e8 !important;
    color:#73540a !important;
    border-bottom:1px solid #eedba8 !important;
}
.card-outline.card-warning > .card-header .card-title { color:#73540a !important; }
.card-outline.card-warning > .card-body { padding:12px !important; }

/* RÁDIOS / SWITCHES */
.custom-control-label {
    color:#405a76;
    font-size:.78rem;
    font-weight:600;
}

/* SELECT2 */
.select2-container--default .select2-selection--single {
    min-height:39px;
    height:39px;
    border:1px solid #c9d6e3;
    border-radius:6px;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height:37px;
    color:#405a76;
    font-size:.79rem;
    padding-left:11px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow { height:37px; }

/* ANEXOS */
.content > form > .card.card-secondary { border-top:3px solid #64748b !important; }
.content > form > .card.card-secondary > .card-header { background:#087df0 !important; }
.table { border-color:#dce5ed; }
.table thead th {
    background:#edf3f8;
    color:#29425f;
    border-color:#d7e1e9;
    font-size:.72rem;
    font-weight:700;
}
.table td {
    color:#4b6178;
    border-color:#e1e8ee;
    font-size:.75rem;
    vertical-align:middle;
}
.table-hover tbody tr:hover { background:#f4f9fd; }
.form-control-file {
    display:block;
    width:100%;
    padding:10px;
    border:1px dashed #a9c6df;
    border-radius:7px;
    background:#f7fbff;
    color:#49647e;
    font-size:.77rem;
}

/* AÇÕES */
.content > form > .card > .card-footer {
    padding:13px 17px !important;
    background:#f8fafc !important;
    border-top:1px solid #dce5ed !important;
}
.content > form > .card > .card-footer .btn {
    min-height:39px;
    border-radius:6px;
    font-weight:700;
    padding:8px 14px;
    margin-left:6px;
}

/* ==========================================================
   RESPONSIVO: DESKTOP / TABLET / CELULAR
   ========================================================== */
@media (max-width: 992px) {
    .content { padding-left:12px; padding-right:12px; }
    .content > form > .card > .card-body { padding:14px !important; }
}

@media (max-width: 768px) {
    .content { padding-left:9px; padding-right:9px; }

    .content-header { padding:12px 10px; }
    .content-header > .d-flex { display:block !important; }
    .content-header h1 { font-size:1.25rem; }
    .content-header small { margin-left:0; }
    .content-header .btn {
        width:100%;
        margin-top:10px;
    }

    .content > form > .card > .card-header {
        min-height:45px;
        padding:8px 11px !important;
    }

    .content > form > .card > .card-body { padding:12px !important; }

    .row {
        margin-left:-5px;
        margin-right:-5px;
    }
    .row > [class*="col-"] {
        padding-left:5px;
        padding-right:5px;
    }

    .form-control { min-height:40px; }

    .content > form > .card > .card-footer {
        padding:11px !important;
        text-align:center !important;
    }

    .content > form > .card > .card-footer .btn {
        width:100%;
        margin:4px 0 !important;
    }

    .table-responsive {
        overflow-x:auto;
        -webkit-overflow-scrolling:touch;
    }
}

@media (max-width: 576px) {
    .content-header h1 i {
        width:38px;
        height:38px;
        font-size:1.05rem;
    }

    .content-header h1 { font-size:1.12rem; }

    .content > form > .card > .card-body { padding:10px !important; }

    .form-group label { font-size:.73rem; }

    .custom-control-inline {
        display:block;
        margin-right:0;
        margin-bottom:8px;
    }

    .table { min-width:620px; }
}


/* ==========================================================
   PADRÃO NOVO SIS20 — TIPOGRAFIA
   Somente apresentação. IDs, names, rotas, JS e validações mantidos.
   ========================================================== */

.content-header h1 {
    font-size: 24px !important;
}

.content-header h1 i {
    font-size: 18px !important;
}

.content-header small {
    font-size: 12px !important;
}

.content-header .btn,
.content > form .btn {
    font-size: 12px !important;
}

.alert {
    font-size: 12px !important;
}

.content > form .card-title {
    font-size: 15px !important;
}

.form-group label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
.select2-container--default .select2-selection--single .select2-selection__rendered {
    font-size: 12px !important;
}

.custom-control-label {
    font-size: 12px !important;
}

.table {
    font-size: 12.5px !important;
}

.table thead th {
    font-size: 11.5px !important;
}

.table td {
    font-size: 12.5px !important;
}

.form-control-file {
    font-size: 12px !important;
}

.content > form > .card > .card-footer .btn {
    font-size: 12px !important;
}

@media (max-width: 768px) {
    .content-header h1 {
        font-size: 20px !important;
    }

    .form-group label {
        font-size: 12px !important;
    }
}

</style>

@stop

@section('js')

<script>

$(function () {

    configurarTipoServico();

    configurarRetornoPassageiros();
    configurarPassageirosRemanejamento();

    configurarRetornoVacina();
    configurarParadasRemanejamento();
    configurarParadasRemanejamento('#paradas-motoboy', '#btn-adicionar-parada-motoboy', '.parada-motoboy-item', 'input[name="paradas_motoboy_local[]"]');

    configurarSelect2();

    atualizarRotaRetornoVacina();

});


/*
|--------------------------------------------------------------------------
| Esconder todos os blocos
|--------------------------------------------------------------------------
*/

function esconderTodos()
{
    $('#bloco-passageiros').hide();

    $('#bloco-motoboy').hide();

    $('#bloco-vacinas').hide();
}


/*
|--------------------------------------------------------------------------
| Tipo de serviço
|--------------------------------------------------------------------------
*/

function configurarTipoServico()
{
    $('#tipo_servico_id').on('change', function () {

        esconderTodos();

        let tipo = $(this).val();

        /*
        |--------------------------------------------------------------------------
        | Campos do bloco de passageiros
        |--------------------------------------------------------------------------
        |
        | Para Motoboy e Remanejamento, os campos de Passageiros ficam
        | desabilitados. Isso é necessário porque o campo
        | quantidade_passageiros possui min="1" e o Remanejamento pode ter
        | quantidade 0. Campo desabilitado não participa da validação nativa
        | do navegador.
        |
        */

        $('#bloco-passageiros input, #bloco-passageiros textarea, #bloco-passageiros select')
            .prop('disabled', tipo != '1');

        // Campos dos blocos inativos ficam desabilitados.
        // Isso impede que campos obrigatórios ocultos bloqueiem o envio.
        $('#bloco-motoboy input, #bloco-motoboy textarea, #bloco-motoboy select')
            .prop('disabled', tipo != '2');

        $('#bloco-vacinas input, #bloco-vacinas textarea, #bloco-vacinas select')
            .prop('disabled', tipo != '3');

        /*
        |--------------------------------------------------------------------------
        | Campos obrigatórios do bloco de vacinas
        |--------------------------------------------------------------------------
        |
        | Mantemos required somente quando o serviço for Remanejamento de
        | Vacinas (tipo 3).
        |
        */

        if (tipo == '3') {

            $('#bloco-vacinas').show();

            $('#unidade_origem_id').prop('required', true);
            $('#unidade_destino_id').prop('required', true);
            $('textarea[name="motivo"]').prop('required', true);
            $('input[name="data_saida_vacina"]').prop('required', true);
            $('select[name="hora_saida_vacina"]').prop('required', true);

            atualizarRotaRetornoVacina();

        } else {

            $('#unidade_origem_id').prop('required', false);
            $('#unidade_destino_id').prop('required', false);
            $('textarea[name="motivo"]').prop('required', false);
            $('input[name="data_saida_vacina"]').prop('required', false);
            $('select[name="hora_saida_vacina"]').prop('required', false);

        }


        if (tipo == '1') {

            $('#bloco-passageiros').show();

        }


        if (tipo == '2') {

            $('#bloco-motoboy').show();

        }

    });


    $('#tipo_servico_id').trigger('change');
}


/*
|--------------------------------------------------------------------------
| Retorno passageiros
|--------------------------------------------------------------------------
*/

function configurarPassageirosRemanejamento()
{
    function atualizarPassageirosRemanejamento()
    {
        const sim =
            $('input[name="passageiro_remanejamento"]:checked').val() === '1';

        if (sim) {
            $('#div-passageiros-remanejamento').slideDown(200);
            $('#passageiro_remanejamento_1').prop('required', true);
        } else {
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


function configurarRetornoPassageiros()
{
    $('#necessita_retorno').on('change', function () {

        if ($(this).is(':checked')) {

            $('#div-retorno').slideDown();

        } else {

            $('#div-retorno').slideUp();

        }

    });
}


/*
|--------------------------------------------------------------------------
| Retorno vacinas
|--------------------------------------------------------------------------
*/

function configurarRetornoVacina()
{
    $('#retorno_vacina').on('change', function () {

        if ($(this).is(':checked')) {

            $('#div-retorno-vacina').slideDown();

            atualizarRotaRetornoVacina();

        } else {

            $('#div-retorno-vacina').slideUp();

            $('input[name="data_retorno_vacina"]').val('');

            $('input[name="hora_retorno_vacina"]').val('');

        }

    });


    $('#unidade_origem_id').on(
        'change',
        atualizarRotaRetornoVacina
    );


    $('#unidade_destino_id').on(
        'change',
        atualizarRotaRetornoVacina
    );

    $('#unidade_origem_motoboy').on(
        'change',
        function () {
            if ($(this).val() === 'OUTROS') {
                $('#div-origem-motoboy-outros').slideDown();
            } else {
                $('#div-origem-motoboy-outros').slideUp();
                $('input[name="origem_motoboy"]').val('');
            }
        }
    );

    $('#unidade_destino_motoboy').on(
        'change',
        function () {
            if ($(this).val() === 'OUTROS') {
                $('#div-destino-motoboy-outros').slideDown();
            } else {
                $('#div-destino-motoboy-outros').slideUp();
                $('input[name="destino_motoboy"]').val('');
            }
        }
    );
}


/*
|--------------------------------------------------------------------------
| Atualiza rota do retorno
|--------------------------------------------------------------------------
|
| IDA:
|
| origem -> destino
|
| RETORNO:
|
| destino -> origem
|
| Não grava nenhuma coluna adicional.
|--------------------------------------------------------------------------
*/

function atualizarRotaRetornoVacina()
{
    let origem =
        $('#unidade_origem_id option:selected').text();

    let destino =
        $('#unidade_destino_id option:selected').text();


    if (
        !$('#unidade_origem_id').val()
        ||
        !$('#unidade_destino_id').val()
    ) {

        $('#origem_retorno_vacina').val('');

        $('#destino_retorno_vacina').val('');

        return;
    }


    $('#origem_retorno_vacina').val(
        destino.trim()
    );


    $('#destino_retorno_vacina').val(
        origem.trim()
    );
}


/*
|--------------------------------------------------------------------------
| Select2
|--------------------------------------------------------------------------
*/


function configurarHorarioMotoboy(){

    function atualizarHorarioMotoboy(){
        const semHorario = $('#motoboy_sem_horario').is(':checked');

        $('#hora_saida_motoboy')
            .prop('disabled', semHorario)
            .prop('required', !semHorario);

        if(semHorario){
            $('#hora_saida_motoboy').val('');
        }
    }

    $('#motoboy_sem_horario').on('change', atualizarHorarioMotoboy);
    atualizarHorarioMotoboy();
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


configurarHorarioMotoboy();

function configurarSelect2()
{
    $('#unidade_origem_id').select2({

        width: '100%',
    
        placeholder: 'Selecione'

    });


    $('#unidade_destino_id').select2({

        width: '100%',

        placeholder: 'Selecione'

    });
}

</script>

@stop