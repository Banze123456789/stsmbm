@extends('adminlte::page')



@section('title', 'Nova Atividade Externa')



@section('content_header')



    <div class="page-header-atividade">



        <div class="page-title-atividade">



            <div class="page-title-icon">



                <i class="fas fa-external-link-alt"></i>



            </div>



            <div>



                <h1>Nova Atividade Externa</h1>



                <p>Preencha os dados abaixo para registrar uma nova atividade externa.</p>



            </div>



        </div>



        <a href="{{ route('atividades_externas.index') }}" class="btn btn-secondary btn-voltar">



            <i class="fas fa-arrow-left mr-1"></i>



            Voltar



        </a>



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



                <i class="fas fa-exclamation-triangle mr-1"></i>



                Verifique os seguintes erros:



            </strong>



            <ul class="mb-0 mt-2">



                @foreach($errors->all() as $erro)



                    <li>{{ $erro }}</li>



                @endforeach



            </ul>



        </div>



    @endif



































































    <form method="POST"



          action="{{ route('atividades_externas.store') }}"



          id="formAtividadeExterna" novalidate>



        @csrf



































































        {{-- ========================================================= --}}



        {{-- DADOS DA ATIVIDADE --}}



        {{-- ========================================================= --}}



        <div class="card card-primary card-outline form-card">



            <div class="card-header form-card-header">



                <div class="section-icon"><i class="fas fa-info-circle"></i></div>



                <div>



                    <h3 class="card-title">Dados da Atividade</h3>



                    <small>Informe o tipo de atividade, instituição e modalidade.</small>



                </div>



            </div>



            <div class="card-body">



                <div class="row">



                    {{-- TIPO --}}



                    <div class="col-lg-4">



                        <div class="form-group">



                            <label for="tipo_atividade">Tipo de atividade <span class="text-danger">*</span></label>



                            <div class="field-with-icon">



                                <span class="field-icon"><i class="fas fa-file-alt"></i></span>



                                <select name="tipo_atividade" id="tipo_atividade" class="form-control" required>











                                    <option value="">Selecione...</option>







                                    <option value="Capacitação" {{ old('tipo_atividade') === 'Capacitação' ? 'selected' : '' }}>Capacitação</option>







                                    <option value="CEJAM Meet" {{ old('tipo_atividade') === 'CEJAM Meet' ? 'selected' : '' }}>CEJAM Meet</option>







<option value="Curso Online" {{ old('tipo_atividade') === 'Curso Online' ? 'selected' : '' }}>Curso Online</option>







                                    <option value="ONA" {{ old('tipo_atividade') === 'ONA' ? 'selected' : '' }}>ONA</option>







                                    <option value="Outros" {{ old('tipo_atividade') === 'Outros' ? 'selected' : '' }}>Outros</option>







                                    <option value="Reunião" {{ old('tipo_atividade') === 'Reunião' ? 'selected' : '' }}>Reunião</option>







                                    <option value="Simpósio" {{ old('tipo_atividade') === 'Simpósio' ? 'selected' : '' }}>Simpósio</option>



</select>



                            </div>



                        </div>



                    </div>



                    {{-- INSTITUIÇÃO --}}



                    <div class="col-lg-4">



                        <div class="form-group">



                            <label for="instituicao_responsavel">Instituição solicitante <span class="text-danger">*</span></label>



                            <div class="field-with-icon">



                                <span class="field-icon"><i class="fas fa-university"></i></span>



                                <select name="instituicao_responsavel" id="instituicao_responsavel" class="form-control" required>











                                    <option value="">Selecione...</option>







                                    <option value="CEJAM SEDE" {{ old('instituicao_responsavel') === 'CEJAM SEDE' ? 'selected' : '' }}>CEJAM SEDE</option>







                                    <option value="Coordenadoria" {{ old('instituicao_responsavel') === 'Coordenadoria' ? 'selected' : '' }}>Coordenadoria</option>







                                    <option value="CTA" {{ old('instituicao_responsavel') === 'CTA' ? 'selected' : '' }}>CTA</option>







                                    <option value="Outros" {{ old('instituicao_responsavel') === 'Outros' ? 'selected' : '' }}>Outros</option>







                                    <option value="SMS" {{ old('instituicao_responsavel') === 'SMS' ? 'selected' : '' }}>SMS</option>







                                    <option value="STS" {{ old('instituicao_responsavel') === 'STS' ? 'selected' : '' }}>STS</option>







                                    <option value="UVIS" {{ old('instituicao_responsavel') === 'UVIS' ? 'selected' : '' }}>UVIS</option>



</select>



                            </div>



                        </div>



                    </div>



                    {{-- MODALIDADE --}}



                    <div class="col-lg-4">



                        <div class="form-group">



                            <label for="modalidade">Modalidade <span class="text-danger">*</span></label>



                            <div class="field-with-icon">



                                <span class="field-icon"><i class="fas fa-tags"></i></span>



                                <select name="modalidade" id="modalidade" class="form-control" required>











                                    <option value="">Selecione...</option>







                                    <option value="Online" {{ old('modalidade') === 'Online' ? 'selected' : '' }}>Online</option>







                                    <option value="Presencial" {{ old('modalidade') === 'Presencial' ? 'selected' : '' }}>Presencial</option>



</select>



                            </div>



                        </div>



                    </div>



                </div>



                {{-- OUTRA INSTITUIÇÃO --}}



                <div class="row" id="campoOutraInstituicao" style="display: none;">



                    <div class="col-md-12">



                        <div class="form-group">



                            <label for="outra_instituicao">Informe a instituição <span class="text-danger">*</span></label>



                            <input type="text" name="outra_instituicao" id="outra_instituicao" class="form-control" maxlength="255" value="{{ old('outra_instituicao') }}" placeholder="Digite o nome da instituição">



                        </div>



                    </div>



                </div>



                {{-- DESCRIÇÃO DA ATIVIDADE --}}



                <div class="row" id="campoDescricaoAtividade" style="display: none;">



                    <div class="col-md-12">



                        <div class="form-group">



                            <label for="descricao_atividade">Descrição da atividade <span class="text-danger">*</span></label>



                            <textarea name="descricao_atividade" id="descricao_atividade" class="form-control" rows="3" maxlength="255" required placeholder="Informe a descrição da atividade">{{ old('descricao_atividade') }}</textarea>



                        </div>



                    </div>



                </div>



                {{-- ENDEREÇO DO EVENTO --}}



                <div class="row" id="campoEnderecoEvento">



                    <div class="col-md-12">



                        <div class="form-group">



                            <label for="endereco_evento">Endereço do evento <span class="text-danger">*</span></label>



                            <div class="field-with-icon">



                                <span class="field-icon"><i class="fas fa-map-marker-alt"></i></span>



                                <input type="text" name="endereco_evento" id="endereco_evento" class="form-control" maxlength="500" value="{{ old('endereco_evento') }}" placeholder="Informe o endereço do evento">



                            </div>



                        </div>



                    </div>



                </div>



            </div>



        </div>



































































        {{-- ========================================================= --}}



        {{-- DATA E HORÁRIO --}}



        {{-- ========================================================= --}}



        <div class="card card-primary card-outline form-card">



            <div class="card-header form-card-header">



                <h3 class="card-title">



                    <i class="fas fa-calendar-alt mr-1"></i>



                    Data e Horário



                </h3>



            </div>



            <div class="card-body">



                <div class="row">



                    {{-- DATA --}}



                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="data">



                                Data



                                <span class="text-danger">*</span>



                            </label>



                            <input type="date"



                                   name="data"



                                   id="data"



                                   class="form-control"



                                   value="{{ old('data', now()->format('Y-m-d')) }}"



                                   min="{{ today()->subDays($configuracao->dias_cadastro_retroativo)->format('Y-m-d') }}"



                                   required>



                            <small class="form-text text-muted">



                                Permitido lançar a partir de <strong>{{ today()->subDays($configuracao->dias_cadastro_retroativo)->format('d/m/Y') }}</strong>.



                                Datas futuras também são permitidas.



                            </small>



                        </div>



                    </div>



































































                    {{-- PERÍODO --}}



                    <div class="col-md-4">



                        <div class="form-group">



                            <label for="periodo">



                                Período



                                <span class="text-danger">*</span>



                            </label>



                            <select name="periodo"



                                    id="periodo"



                                    class="form-control"



                                    required>











                                <option value="">



                                    Selecione...



                                </option>







                                <option value="Integral"



                                    {{ old('periodo') === 'Integral' ? 'selected' : '' }}>



                                    Integral



                                </option>







                                <option value="Manhã"



                                    {{ old('periodo') === 'Manhã' ? 'selected' : '' }}>



                                    Manhã



                                </option>







                                <option value="Tarde"



                                    {{ old('periodo') === 'Tarde' ? 'selected' : '' }}>



                                    Tarde



                                </option>



</select>



                        </div>



                    </div>



































































                    {{-- INÍCIO --}}



                    <div class="col-md-2">



                        <div class="form-group">



                            <label for="hora_inicio">



                                Início



                                <span class="text-danger">*</span>



                            </label>



                            <input type="time"



                                   name="hora_inicio"



                                   id="hora_inicio"



                                   class="form-control"



                                   value="{{ old('hora_inicio') }}"



                                   required>



                        </div>



                    </div>



































































                    {{-- FIM --}}



                    <div class="col-md-2">



                        <div class="form-group">



                            <label for="hora_fim">



                                Término



                                <span class="text-danger">*</span>



                            </label>



                            <input type="time"



                                   name="hora_fim"



                                   id="hora_fim"



                                   class="form-control"



                                   value="{{ old('hora_fim') }}"



                                   min="{{ old('hora_inicio') }}"



                                   required>



                        </div>



                    </div>



                </div>



            </div>



        </div>



































































        {{-- ========================================================= --}}



        {{-- PARTICIPANTES --}}



        {{-- ========================================================= --}}



        <div class="card card-primary card-outline form-card">



            <div class="card-header form-card-header">



                <h3 class="card-title">



                    <i class="fas fa-users mr-1"></i>



                    Participantes



                </h3>



            </div>



            <div class="card-body">



                <div class="form-group">



                    <label for="pesquisa_colaborador_participante">



                        Colaborador participante



                        <span class="text-danger">*</span>



                    </label>



                    <div class="row">



                        <div class="col-md-10">



                            <input type="text"



                                   id="pesquisa_colaborador_participante"



                                   class="form-control"



                                   autocomplete="off"



                                   placeholder="Digite o nome do colaborador...">



                            <div id="resultadosColaboradoresParticipantes"



                                 class="lista-pesquisa-colaboradores">



                                @foreach($colaboradores as $colaborador)



                                    <div class="item-pesquisa-colaborador"



                                         data-id="{{ $colaborador->id_colab }}"



                                         data-nome="{{ mb_strtolower($colaborador->nome) }}"



                                         data-cbo="{{ mb_strtolower($colaborador->cbo_descricao ?? '') }}"



                                         data-funcao="{{ mb_strtolower($colaborador->funcao_descricao ?? '') }}">



                                        <div class="font-weight-bold">



                                            {{ $colaborador->nome }}



                                        </div>



                                        <div class="small text-muted">



                                            CBO: {{ $colaborador->cbo_descricao ?? 'Não informado' }}



                                            &nbsp;|&nbsp;



                                            Função: {{ $colaborador->funcao_descricao ?? 'Não informada' }}



                                        </div>



                                    </div>



                                @endforeach



                            </div>



                            <input type="hidden"



                                   id="colaborador_participante"



                                   value="">



                        </div>



                        <div class="col-md-2">



                            <button type="button"



                                    class="btn btn-primary btn-block"



                                    id="btnAdicionarColaborador">



                                <i class="fas fa-plus mr-1"></i>



                                Adicionar



                            </button>



                        </div>



                    </div>



                    <small class="form-text text-muted">



                        Digite o nome e selecione o colaborador para adicionar.



                    </small>



                </div>



                <div class="table-responsive mt-3">



                    <table class="table table-bordered table-sm"



                           id="tabelaColaboradoresParticipantes">



                        <thead>



                            <tr>



                                <th>Nome</th>



                                <th>CBO</th>



                                <th>Função</th>



                                <th style="width: 80px;">Ação</th>



                            </tr>



                        </thead>



                        <tbody id="listaColaboradoresParticipantes">



                            <tr id="nenhumColaboradorSelecionado">



                                <td colspan="4"



                                    class="text-center text-muted">



                                    Nenhum colaborador adicionado.



                                </td>



                            </tr>



                        </tbody>



                    </table>



                </div>



            </div>



        </div>



































































        {{-- ========================================================= --}}



        {{-- DESLOCAMENTO --}}



        {{-- ========================================================= --}}



        <div class="card card-primary card-outline form-card">



            <div class="card-header form-card-header">



                <h3 class="card-title">



                    <i class="fas fa-car mr-1"></i>



                    Deslocamento



                </h3>



            </div>



            <div class="card-body">



                <div class="form-group">



                    <div class="custom-control custom-checkbox">



                        <input type="checkbox"



                               class="custom-control-input"



                               name="contabiliza_deslocamento"



                               id="contabiliza_deslocamento"



                               value="1"



                               {{ old('contabiliza_deslocamento') ? 'checked' : '' }}>



                        <label class="custom-control-label"



                               for="contabiliza_deslocamento">



                            Contabilizar tempo de deslocamento



                        </label>



                    </div>



                </div>



































































                <div id="camposDeslocamento">



                    {{-- ORIGEM --}}



                    <div class="row">



                        <div class="col-md-6">



                            <div class="form-group">



                                <label for="origem_deslocamento">



                                    Origem



                                </label>



                                <select name="origem_deslocamento"



                                        id="origem_deslocamento"



                                        class="form-control">











                                    <option value="">Selecione...</option>







                                    <option value="Outro local" {{ old('origem_deslocamento') === 'Outro local' ? 'selected' : '' }}>



                                        Outro local



                                    </option>







                                    <option value="Residência" {{ old('origem_deslocamento') === 'Residência' ? 'selected' : '' }}>



                                        Residência



                                    </option>







                                    <option value="Unidade" {{ old('origem_deslocamento') === 'Unidade' ? 'selected' : '' }}>



                                        Unidade



                                    </option>



</select>



                            </div>



                        </div>



                        <div class="col-md-6" id="campoOrigemOutroLocal">



                            <div class="form-group">



                                <label for="origem_outro_local">



                                    Descreva a origem



                                </label>



                                <input type="text"



                                       name="origem_outro_local"



                                       id="origem_outro_local"



                                       class="form-control"



                                       maxlength="500"



                                       value="{{ old('origem_outro_local') }}"



                                       placeholder="Informe o local de origem">



                            </div>



                        </div>



                    </div>



                    {{-- HORÁRIOS DO TRAJETO ATÉ O EVENTO --}}



                    <div class="row">



                        <div class="col-md-4">



                            <div class="form-group">



                                <label for="hora_saida_unidade">



                                    Hora de saída da origem



                                </label>



                                <input type="time"



                                       name="hora_saida_unidade"



                                       id="hora_saida_unidade"



                                       class="form-control"



                                       value="{{ old('hora_saida_unidade') }}">



                            </div>



                        </div>



                        <div class="col-md-4">



                            <div class="form-group">



                                <label for="hora_chegada_local">



                                    Hora de chegada ao evento



                                </label>



                                <input type="time"



                                       name="hora_chegada_local"



                                       id="hora_chegada_local"



                                       class="form-control"



                                       value="{{ old('hora_chegada_local') }}">



                            </div>



                        </div>



                        <div class="col-md-4">



                            <div class="form-group">



                                <label for="hora_saida_local">



                                    Hora de saída do evento



                                </label>



                                <input type="time"



                                       name="hora_saida_local"



                                       id="hora_saida_local"



                                       class="form-control"



                                       value="{{ old('hora_saida_local') }}">



                            </div>



                        </div>



                    </div>



                    {{-- DESTINO --}}



                    <div class="row">



                        <div class="col-md-6">



                            <div class="form-group">



                                <label for="destino_deslocamento">



                                    Destino após o evento



                                </label>



                                <select name="destino_deslocamento"



                                        id="destino_deslocamento"



                                        class="form-control">











                                    <option value="">Selecione...</option>







                                    <option value="Não retorna" {{ old('destino_deslocamento') === 'Não retorna' ? 'selected' : '' }}>



                                        Não retorna



                                    </option>







                                    <option value="Outro evento" {{ old('destino_deslocamento') === 'Outro evento' ? 'selected' : '' }}>



                                        Outro evento



                                    </option>







                                    <option value="Outro local" {{ old('destino_deslocamento') === 'Outro local' ? 'selected' : '' }}>



                                        Outro local



                                    </option>







                                    <option value="Residência" {{ old('destino_deslocamento') === 'Residência' ? 'selected' : '' }}>



                                        Residência



                                    </option>







                                    <option value="Unidade" {{ old('destino_deslocamento') === 'Unidade' ? 'selected' : '' }}>



                                        Unidade



                                    </option>



</select>



                            </div>



                        </div>



                        <div class="col-md-6" id="campoDestinoOutroLocal">



                            <div class="form-group">



                                <label for="destino_outro_local">



                                    Descreva o destino



                                </label>



                                <input type="text"



                                       name="destino_outro_local"



                                       id="destino_outro_local"



                                       class="form-control"



                                       maxlength="500"



                                       value="{{ old('destino_outro_local') }}"



                                       placeholder="Informe o evento ou local de destino">



                            </div>



                        </div>



                    </div>



                    {{-- CHEGADA AO DESTINO --}}



                    <div class="row">



                        <div class="col-md-4" id="campoHoraRetornoUnidade">



                            <div class="form-group">



                                <label for="hora_retorno_unidade">



                                    Hora de chegada ao destino



                                </label>



                                <input type="time"



                                       name="hora_retorno_unidade"



                                       id="hora_retorno_unidade"



                                       class="form-control"



                                       value="{{ old('hora_retorno_unidade') }}">



                            </div>



                        </div>



                    </div>



                </div>



            </div>



        </div>



































































        {{-- ========================================================= --}}



        {{-- BOTÕES --}}



        {{-- ========================================================= --}}



        <div class="card action-card">



            <div class="card-body">



                <div class="d-flex justify-content-end align-items-center">



                    <a href="{{ route('atividades_externas.index') }}"



                       class="btn btn-secondary mr-2">



                        <i class="fas fa-times mr-1"></i>



                        Cancelar



                    </a>



































































                    <button type="submit"



                            class="btn btn-primary"



                            id="btnSalvarAtividade">



                        <i class="fas fa-save mr-1"></i>



                        Salvar Atividade



                    </button>



                </div>



            </div>



        </div>



    </form>



@stop



































































@section('css')



<style>



    /* =========================================================



       BASE / PÁGINA



       ========================================================= */



    .content-wrapper {



        background: #f4f7fb !important;



    }



    .content-header {



        padding: 14px 20px 10px !important;



    }



    .content {



        padding: 0 20px 20px !important;



    }



    .page-header-atividade {



        display: flex;



        align-items: center;



        justify-content: space-between;



        gap: 20px;



        margin-bottom: 10px;



    }



    .page-title-atividade {



        display: flex;



        align-items: center;



        gap: 14px;



    }



    .page-title-icon {



        width: 48px;



        height: 48px;



        flex: 0 0 48px;



        display: flex;



        align-items: center;



        justify-content: center;



        border-radius: 10px;



        background: #e7f2ff;



        color: #007bff;



        font-size: 22px;



        box-shadow: inset 0 0 0 1px #d4e8ff;



    }



    .page-title-atividade h1 {



        margin: 0;



        color: #17365d;



        font-size: 24px;



        line-height: 1.15;



        font-weight: 600;



    }



    .page-title-atividade p {



        margin: 4px 0 0;



        color: #6c7a89;



        font-size: 12px;



    }



    .btn-voltar {



        border-radius: 6px;



        padding: 9px 16px;



        font-size: 12px;



        font-weight: 600;



        box-shadow: 0 2px 5px rgba(31, 45, 61, .08);



        white-space: nowrap;



    }



    /* =========================================================



       CARDS / SEÇÕES



       ========================================================= */



    .form-card {



        margin-bottom: 14px !important;



        border-radius: 7px !important;



        border-top: 2px solid #007bff !important;



        box-shadow: 0 2px 8px rgba(31, 45, 61, .07) !important;



        overflow: hidden;



    }



    .form-card-header {



        min-height: 60px;



        display: flex;



        align-items: center;



        gap: 10px;



        padding: 10px 15px !important;



        background: linear-gradient(90deg, #f1f7ff 0%, #ffffff 72%) !important;



        border-bottom: 1px solid #e1e8f0 !important;



    }



    .section-icon {



        width: 34px;



        height: 34px;



        flex: 0 0 34px;



        border-radius: 7px;



        display: flex;



        align-items: center;



        justify-content: center;



        background: #e7f2ff;



        color: #007bff;



        font-size: 15px;



    }



    .form-card-header .card-title {



        display: block;



        margin: 0;



        color: #17365d;



        font-size: 15px;



        font-weight: 700;



    }



    .form-card-header small {



        display: block;



        margin-top: 2px;



        color: #718096;



        font-size: 11px;



    }



    .form-card .card-body {



        padding: 17px 16px 7px !important;



    }



    .form-group {



        margin-bottom: 14px;



    }



    label {



        color: #243b53;



        font-size: 12px;



        font-weight: 700;



        margin-bottom: 6px;



    }



    .form-control {



        height: 38px;



        border-color: #cbd5e1;



        border-radius: 5px;



        color: #334e68;



        font-size: 12px;



        box-shadow: none !important;



        transition: border-color .15s ease, box-shadow .15s ease;



    }



    textarea.form-control {



        height: auto;



        min-height: 85px;



        resize: vertical;



    }



    .form-control:focus {



        border-color: #80bdff;



        box-shadow: 0 0 0 .12rem rgba(0,123,255,.10) !important;



    }



    .field-with-icon {



        position: relative;



        display: flex;



        align-items: stretch;



    }



    .field-icon {



        width: 39px;



        min-width: 39px;



        height: 38px;



        display: flex;



        align-items: center;



        justify-content: center;



        background: #f1f5f9;



        color: #52657a;



        border: 1px solid #cbd5e1;



        border-right: 0;



        border-radius: 5px 0 0 5px;



        font-size: 12px;



    }



    .field-with-icon .form-control {



        border-radius: 0 5px 5px 0;



    }



    .form-text,



    small.form-text {



        color: #718096 !important;



        font-size: 10px;



    }



    /* =========================================================



       DATA E HORÁRIO



       ========================================================= */



    .form-card .row {



        margin-left: -7px;



        margin-right: -7px;



    }



    .form-card .row > [class*="col-"] {



        padding-left: 7px;



        padding-right: 7px;



    }



    /* =========================================================



       PARTICIPANTES



       ========================================================= */



    #pesquisa_colaborador_participante {



        height: 38px;



    }



    .btn-add-participante {



        height: 38px;



        width: 125px;



        max-width: 100%;



        border-radius: 5px;



        font-size: 12px;



        font-weight: 700;



        box-shadow: 0 2px 5px rgba(0,123,255,.14);



    }



    .lista-pesquisa-colaboradores {



        display: none;



        max-height: 280px;



        overflow-y: auto;



        border: 1px solid #cbd5e1;



        border-top: 0;



        border-radius: 0 0 5px 5px;



        background: #fff;



        position: relative;



        z-index: 1000;



        box-shadow: 0 4px 10px rgba(31,45,61,.10);



    }



    .item-pesquisa-colaborador {



        padding: 9px 12px;



        border-bottom: 1px solid #edf0f3;



        cursor: pointer;



        transition: ***background*** .12s ease;



    }



    .item-pesquisa-colaborador:hover {



        background: #f3f8ff;



    }



    #tabelaColaboradoresParticipantes {



        margin-bottom: 0;



        border-color: #dce3ea;



        font-size: 12.5px;



    }



    #tabelaColaboradoresParticipantes thead th {



        background: #f6f8fa;



        color: #334e68;



        border-color: #dce3ea;



        font-size: 11.5px;



        font-weight: 700;



        padding: 8px 9px;



    }



    #tabelaColaboradoresParticipantes td {



        vertical-align: middle;



        padding: 8px 9px;



        color: #52657a;



    }



    #tabelaColaboradoresParticipantes .btn-remover-colaborador {



        width: 34px;



        height: 32px;



        padding: 0;



        border-radius: 4px;



    }



    /* =========================================================



       DESLOCAMENTO



       ========================================================= */



    #camposDeslocamento {



        margin-top: 14px;



        padding-top: 14px;



        border-top: 1px dashed #d9e2ec;



    }



    .custom-control-label {



        cursor: pointer;



        color: #243b53;



        font-size: 12px;



        font-weight: 700;



    }



    /* =========================================================



       RODAPÉ / AÇÕES



       ========================================================= */



    .action-card {



        margin-bottom: 0 !important;



        border-radius: 7px !important;



        border: 1px solid #dce3ea !important;



        box-shadow: 0 2px 8px rgba(31,45,61,.06) !important;



    }



    .action-card .card-body {



        padding: 12px 15px !important;



    }



    .action-card .btn {



        height: 38px;



        border-radius: 5px;



        font-size: 12px;



        font-weight: 600;



        padding-left: 16px;



        padding-right: 16px;



    }



    /* =========================================================



       RESPONSIVIDADE



       ========================================================= */



    @media (max-width: 991.98px) {



        .page-title-atividade h1 {



            font-size: 24px;



        }



        .form-card .form-group {



            margin-bottom: 12px;



        }



        .btn-add-participante {



            width: 125px;



        }



    }



    @media (max-width: 767.98px) {



        .content-header {



            padding: 10px 12px 8px !important;



        }



        .content {



            padding: 0 12px 15px !important;



        }



        .page-header-atividade {



            align-items: stretch;



            flex-direction: column;



            gap: 10px;



        }



        .page-title-atividade {



            align-items: flex-start;



        }



        .page-title-icon {



            width: 42px;



            height: 42px;



            flex-basis: 42px;



            font-size: 18px;



        }



        .page-title-atividade h1 {



            font-size: 21px;



        }



        .page-title-atividade p {



            font-size: 11px;



            line-height: 1.4;



        }



        .btn-voltar {



            width: 100%;



            text-align: center;



        }



        .form-card-header {



            min-height: 54px;



            padding: 9px 12px !important;



        }



        .form-card .card-body {



            padding: 14px 12px 4px !important;



        }



        .form-card .row {



            margin-left: -5px;



            margin-right: -5px;



        }



        .form-card .row > [class*="col-"] {



            padding-left: 5px;



            padding-right: 5px;



        }



        #btnAdicionarColaborador {



            width: 100%;



            max-width: none;



            margin-top: 3px;



        }



        #tabelaColaboradoresParticipantes {



            min-width: 650px;



        }



        .action-card .d-flex {



            flex-direction: column-reverse;



            align-items: stretch !important;



        }



        .action-card .btn {



            width: 100%;



            margin: 0 0 8px 0 !important;



        }



        .action-card .btn:last-child {



            margin-bottom: 0 !important;



        }



    }



</style>



@stop



@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>



$(document).ready(function () {



    /*



    |--------------------------------------------------------------------------



    | TIPO DE ATIVIDADE



    |--------------------------------------------------------------------------



    */



    function atualizarTipoAtividade() {

        const tipo = $('#tipo_atividade').val();

        if (tipo) {
            $('#campoDescricaoAtividade').show();
            $('#descricao_atividade').prop('required', true);
        } else {
            $('#campoDescricaoAtividade').hide();
            $('#descricao_atividade').prop('required', false);
        }
    }


    /*



    |--------------------------------------------------------------------------



    | MODALIDADE



    |--------------------------------------------------------------------------



    */



    function atualizarModalidade() {



        const modalidade = $('#modalidade').val();



        if (modalidade === 'Presencial') {



            $('#campoEnderecoEvento').show();



            $('#endereco_evento').prop('required', true);



        } else {



            $('#campoEnderecoEvento').hide();



            $('#endereco_evento').prop('required', false);



        }



    }











    /*



    |--------------------------------------------------------------------------



    | INSTITUIÇÃO



    |--------------------------------------------------------------------------



    */



    function atualizarInstituicao() {



        const instituicao = $('#instituicao_responsavel').val();



        if (instituicao === 'Outros') {



            $('#campoOutraInstituicao').show();



            $('#outra_instituicao').prop('required', true);



        } else {



            $('#campoOutraInstituicao').hide();



            $('#outra_instituicao').prop('required', false);



        }



    }











    /*



    |--------------------------------------------------------------------------



    | DESLOCAMENTO



    |--------------------------------------------------------------------------



    */



    function atualizarOrigemDeslocamento() {



        const origem = $('#origem_deslocamento').val();



        if (



            $('#contabiliza_deslocamento').is(':checked') &&



            origem === 'Outro local'



        ) {



            $('#campoOrigemOutroLocal').show();



        } else {



            $('#campoOrigemOutroLocal').hide();



            $('#origem_outro_local').val('');



        }



    }











    function atualizarDestinoDeslocamento() {



        const destino = $('#destino_deslocamento').val();



        if (



            $('#contabiliza_deslocamento').is(':checked') &&



            (destino === 'Outro evento' || destino === 'Outro local')



        ) {



            $('#campoDestinoOutroLocal').show();



        } else {



            $('#campoDestinoOutroLocal').hide();



            $('#destino_outro_local').val('');



        }



        if (



            $('#contabiliza_deslocamento').is(':checked') &&



            destino !== '' &&



            destino !== 'Não retorna' &&



            destino !== 'Residência'



        ) {



            $('#campoHoraRetornoUnidade').show();



        } else {



            $('#campoHoraRetornoUnidade').hide();



            $('#hora_retorno_unidade').val('');



        }



    }











    function atualizarDeslocamento() {



        if ($('#contabiliza_deslocamento').is(':checked')) {



            $('#camposDeslocamento').show();



            $('#origem_deslocamento').prop('required', false);



            $('#origem_outro_local').prop('required', false);



            $('#hora_saida_unidade').prop('required', false);



            $('#hora_chegada_local').prop('required', false);



            $('#hora_saida_local').prop('required', false);



            $('#destino_deslocamento').prop('required', false);



            $('#destino_outro_local').prop('required', false);



            $('#hora_retorno_unidade').prop('required', false);



            atualizarOrigemDeslocamento();



            atualizarDestinoDeslocamento();



        } else {



            $('#camposDeslocamento').hide();



            $('#origem_deslocamento').prop('required', false);



            $('#origem_outro_local').prop('required', false);



            $('#hora_saida_unidade').prop('required', false);



            $('#hora_chegada_local').prop('required', false);



            $('#hora_saida_local').prop('required', false);



            $('#destino_deslocamento').prop('required', false);



            $('#destino_outro_local').prop('required', false);



            $('#hora_retorno_unidade').prop('required', false);



        }



    }











    /*



    |--------------------------------------------------------------------------



    | INICIALIZAÇÃO



    |--------------------------------------------------------------------------



    */



    atualizarTipoAtividade();



    atualizarModalidade();



    atualizarInstituicao();



    atualizarDeslocamento();



    atualizarOrigemDeslocamento();



    atualizarDestinoDeslocamento();











    /*



    |--------------------------------------------------------------------------



    | EVENTOS



    |--------------------------------------------------------------------------



    */



    $('#tipo_atividade').on('change', function () {



        atualizarTipoAtividade();



    });











    $('#modalidade').on('change', function () {



        atualizarModalidade();



    });











    $('#instituicao_responsavel').on('change', function () {



        atualizarInstituicao();



    });











    $('#contabiliza_deslocamento').on('change', function () {



        atualizarDeslocamento();



    });











    $('#origem_deslocamento').on('change', function () {



        atualizarOrigemDeslocamento();



    });











    $('#destino_deslocamento').on('change', function () {



        atualizarDestinoDeslocamento();



    });











    /*



    |--------------------------------------------------------------------------



    | PARTICIPANTES



    |--------------------------------------------------------------------------



    */



    function atualizarListaColaboradores() {



        $('#nenhumColaboradorSelecionado').remove();



        if ($('#listaColaboradoresParticipantes tr[data-id]').length === 0) {



            $('#listaColaboradoresParticipantes').html(`



                <tr id="nenhumColaboradorSelecionado">



                    <td colspan="4" class="text-center text-muted">



                        Nenhum colaborador adicionado.



                    </td>



                </tr>



            `);



        }



    }











    function adicionarColaborador(id, nome, cbo, funcao) {



        if ($('#listaColaboradoresParticipantes tr[data-id="' + id + '"]').length > 0) {



            return;



        }



        const cboTexto = cbo || 'CBO não informado';



        const funcaoTexto = funcao || 'Função não informada';



        $('#nenhumColaboradorSelecionado').remove();



        $('#listaColaboradoresParticipantes').append(`



            <tr data-id="${id}">



                <td>



                    ${nome}



                    <input type="hidden"



                           name="colaboradores[]"



                           value="${id}">



                </td>



                <td>${cboTexto}</td>



                <td>${funcaoTexto}</td>



                <td>



                    <button type="button"



                            class="btn btn-sm btn-danger btn-remover-colaborador"



                            title="Remover">



                        <i class="fas fa-trash"></i>



                    </button>



                </td>



            </tr>



        `);



    }











    function filtrarColaboradoresParticipantes() {



        const termo = $.trim(



            $('#pesquisa_colaborador_participante').val()



        ).toLowerCase();



        const resultados = $('#resultadosColaboradoresParticipantes');



        let quantidadeVisivel = 0;



        resultados.find('.item-pesquisa-colaborador').each(function () {



            const item = $(this);



            const nome = String(



                item.data('nome') || ''



            ).toLowerCase();



            const cbo = String(



                item.data('cbo') || ''



            ).toLowerCase();



            const funcao = String(



                item.data('funcao') || ''



            ).toLowerCase();



            const id = String(item.data('id'));



            const jaAdicionado =



                $('#listaColaboradoresParticipantes tr[data-id="' + id + '"]').length > 0;



            const encontrado =



                termo !== '' &&



                (



                    nome.indexOf(termo) !== -1 ||



                    cbo.indexOf(termo) !== -1 ||



                    funcao.indexOf(termo) !== -1



                );



            item.toggle(encontrado && !jaAdicionado);



            if (encontrado && !jaAdicionado) {



                quantidadeVisivel++;



            }



        });



        resultados.toggle(quantidadeVisivel > 0);



    }











    $('#pesquisa_colaborador_participante').on('input', function () {



        $('#colaborador_participante').val('');



        filtrarColaboradoresParticipantes();



    });











    $(document).on('click', '.item-pesquisa-colaborador', function () {



        const item = $(this);



        $('#colaborador_participante').val(



            item.data('id')



        );



        $('#pesquisa_colaborador_participante').val(



            item.find('.font-weight-bold').text().trim()



        );



        $('#resultadosColaboradoresParticipantes').hide();



    });











    $('#btnAdicionarColaborador').on('click', function () {



        const id = $('#colaborador_participante').val();



        if (!id) {



            Swal.fire({



                icon: 'warning',



                title: 'Colaborador não selecionado',



                text: 'Digite o nome e selecione um colaborador para adicionar.',



                confirmButtonText: 'OK'



            });



            return;



        }



        const item =



            $('#resultadosColaboradoresParticipantes .item-pesquisa-colaborador[data-id="' + id + '"]');



        adicionarColaborador(



            id,



            item.find('.font-weight-bold').text().trim(),



            item.data('cbo'),



            item.data('funcao')



        );



        $('#pesquisa_colaborador_participante').val('');



        $('#colaborador_participante').val('');



        $('#resultadosColaboradoresParticipantes').hide();



        filtrarColaboradoresParticipantes();



    });











    $(document).on('click', '.btn-remover-colaborador', function () {



        $(this).closest('tr').remove();



        atualizarListaColaboradores();



        filtrarColaboradoresParticipantes();



    });











    /*



     * Restaura os colaboradores selecionados após erro



     * de validação do formulário.



     */



    @foreach(old('colaboradores', []) as $colaboradorSelecionado)



        @php



            $colaboradorSelecionadoObj = $colaboradores->firstWhere(



                'id_colab',



                $colaboradorSelecionado



            );



        @endphp



        @if($colaboradorSelecionadoObj)



            adicionarColaborador(



                '{{ $colaboradorSelecionadoObj->id_colab }}',



                @json($colaboradorSelecionadoObj->nome),



                @json($colaboradorSelecionadoObj->cbo_descricao ?? ''),



                @json($colaboradorSelecionadoObj->funcao_descricao ?? '')



            );



        @endif



    @endforeach











    /*



    |--------------------------------------------------------------------------



    | ENVIO DO FORMULÁRIO



    |--------------------------------------------------------------------------



    */



    /*



     * Validações dos horários da atividade e do deslocamento.



     *



     * Regras:



     * - Término da atividade deve ser maior que o início.



     * - Saída da origem deve ocorrer antes do início da atividade.



     * - Chegada ao evento não pode ser antes da saída da origem.



     * - Saída do evento não pode ser antes da chegada ao evento.



     */



    $('#hora_inicio').on('change input', function () {



        const horaInicio = $(this).val();



        const horaFim = $('#hora_fim').val();



        const saidaOrigem = $('#hora_saida_unidade').val();



        $('#hora_fim').attr('min', horaInicio || '');



        if (horaInicio && horaFim && horaFim <= horaInicio) {



            $('#hora_fim').val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de término deve ser maior que a hora de início.',



                confirmButtonText: 'OK'



            });



            return;



        }



        if (horaInicio && saidaOrigem && saidaOrigem >= horaInicio) {



            $('#hora_saida_unidade').val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de saída da origem deve ser anterior à hora de início da atividade.',



                confirmButtonText: 'OK'



            });



        }



    });











    $('#hora_fim').on('change input', function () {



        const horaInicio = $('#hora_inicio').val();



        const horaFim = $(this).val();



        if (horaInicio && horaFim && horaFim <= horaInicio) {



            $(this).val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de término deve ser maior que a hora de início.',



                confirmButtonText: 'OK'



            });



        }



    });











    $('#hora_saida_unidade').on('change input', function () {



        const horaInicio = $('#hora_inicio').val();



        const horaFim = $('#hora_fim').val();



        const saidaOrigem = $(this).val();



        if (saidaOrigem && horaInicio && saidaOrigem >= horaInicio) {



            $(this).val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de saída da origem deve ser anterior à hora de início da atividade.',



                confirmButtonText: 'OK'



            });



            return;



        }



        if (saidaOrigem && horaFim && saidaOrigem >= horaFim) {



            $(this).val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de saída da origem deve ser anterior ao início da atividade e não pode ficar entre o início e o término.',



                confirmButtonText: 'OK'



            });



        }



    });











    $('#hora_chegada_local').on('change input', function () {



        const saidaOrigem = $('#hora_saida_unidade').val();



        const chegadaEvento = $(this).val();



        if (saidaOrigem && chegadaEvento && chegadaEvento < saidaOrigem) {



            $(this).val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de chegada ao evento não pode ser anterior à hora de saída da origem.',



                confirmButtonText: 'OK'



            });



        }



    });











    $('#hora_saida_local').on('change input', function () {



        const chegadaEvento = $('#hora_chegada_local').val();



        const saidaEvento = $(this).val();



        if (chegadaEvento && saidaEvento && saidaEvento < chegadaEvento) {



            $(this).val('');



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de saída do evento não pode ser anterior à hora de chegada ao evento.',



                confirmButtonText: 'OK'



            });



        }



    });



















    $('#formAtividadeExterna').on('submit', function (e) {



        e.preventDefault();



        const formulario = this;



        const botao = $('#btnSalvarAtividade');



        /*



         * Primeiro verifica os campos obrigatórios do formulário.



         * A validação é feita aqui, no submit, para não bloquear



         * o botão antes da hora.



         */



        if (!formulario.checkValidity()) {



            const camposInvalidos = $(formulario)



                .find(':invalid')



                .map(function () {



                    const id = this.id;



                    const label = id



                        ? $('label[for="' + id + '"]').first().text().replace(/\*/g, '').trim()



                        : '';



                    return label || this.name || 'Campo obrigatório';



                })



                .get();



            const camposUnicos = [...new Set(camposInvalidos)];



            let mensagem = 'Existem campos obrigatórios que precisam ser preenchidos.';



            if (camposUnicos.length) {



                mensagem += '<br><br><strong>Verifique:</strong><br>' +



                    camposUnicos.map(function (campo) {



                        return '• ' + campo;



                    }).join('<br>');



            }



            Swal.fire({



                icon: 'warning',



                title: 'Não foi possível gravar',



                html: mensagem,



                confirmButtonText: 'OK'



            });



            return false;



        }



        const horaInicio = $('#hora_inicio').val();



        const horaFim = $('#hora_fim').val();



        if (horaInicio && horaFim && horaFim <= horaInicio) {



            Swal.fire({



                icon: 'warning',



                title: 'Horário inválido',



                text: 'A hora de término deve ser maior que a hora de início.',



                confirmButtonText: 'OK'



            });



            return false;



        }



        if ($('#contabiliza_deslocamento').is(':checked')) {



            const saidaOrigem = $('#hora_saida_unidade').val();



            const chegadaEvento = $('#hora_chegada_local').val();



            const saidaEvento = $('#hora_saida_local').val();



            const destino = $('#destino_deslocamento').val();



            const chegadaDestino = $('#hora_retorno_unidade').val();



            if (saidaOrigem && horaInicio && saidaOrigem >= horaInicio) {



                Swal.fire({



                    icon: 'warning',



                    title: 'Horário inválido',



                    text: 'A hora de saída da origem deve ser anterior à hora de início da atividade.',



                    confirmButtonText: 'OK'



                });



                return false;



            }



            if (saidaOrigem && horaFim && saidaOrigem >= horaFim) {



                Swal.fire({



                    icon: 'warning',



                    title: 'Horário inválido',



                    text: 'A hora de saída da origem não pode ficar entre o início e o término da atividade.',



                    confirmButtonText: 'OK'



                });



                return false;



            }



            if (chegadaEvento && saidaOrigem && chegadaEvento < saidaOrigem) {



                Swal.fire({



                    icon: 'warning',



                    title: 'Horário inválido',



                    text: 'A hora de chegada ao evento não pode ser anterior à hora de saída da origem.',



                    confirmButtonText: 'OK'



                });



                return false;



            }



            if (saidaEvento && chegadaEvento && saidaEvento < chegadaEvento) {



                Swal.fire({



                    icon: 'warning',



                    title: 'Horário inválido',



                    text: 'A hora de saída do evento não pode ser anterior à hora de chegada ao evento.',



                    confirmButtonText: 'OK'



                });



                return false;



            }



            if (



                destino &&



                destino !== 'Não retorna' &&



                destino !== 'Residência' &&



                chegadaDestino &&



                saidaEvento &&



                chegadaDestino <= saidaEvento



            ) {



                Swal.fire({



                    icon: 'warning',



                    title: 'Horário inválido',



                    text: 'A chegada ao destino deve ser posterior à saída do evento.',



                    confirmButtonText: 'OK'



                });



                return false;



            }



        }



        Swal.fire({



            icon: 'question',



            title: 'Registrar atividade?',



            text: 'Confirma o registro desta atividade externa?',



            showCancelButton: true,



            confirmButtonText: 'Sim, salvar',



            cancelButtonText: 'Cancelar',



            reverseButtons: true



        }).then(function (result) {



            if (!result.isConfirmed) {



                return;



            }



            botao.prop('disabled', true);



            botao.html('<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...');



            HTMLFormElement.prototype.submit.call(formulario);



        });



    });



    /*



     * Se o servidor devolver o formulário por erro de validação,



     * informa ao usuário exatamente o motivo.



     */



    @if($errors->any())



        Swal.fire({



            icon: 'error',



            title: 'Não foi possível gravar',



            html: @json(



                '<strong>Verifique os seguintes itens:</strong><br><br>' .



                implode('<br>', array_map(



                    fn ($erro) => '• ' . e($erro),



                    $errors->all()



                ))



            ),



            confirmButtonText: 'OK'



        });



    @elseif(session('error'))



        Swal.fire({



            icon: 'error',



            title: 'Não foi possível gravar',



            text: @json(session('error')),



            confirmButtonText: 'OK'



        });


 
    @endif



});
 


</script>



@stop
  