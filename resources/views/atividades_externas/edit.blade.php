@extends('adminlte::page')

@section('title', 'Editar Atividade Externa')

@section('content_header')
    <div class="page-header-custom">
        <div class="page-title-wrapper">
            <div class="page-title-icon">
                <i class="fas fa-edit"></i>
            </div>

            <div>
                <h1>Editar Atividade Externa</h1>
                <p>Atualize os dados da atividade externa.</p>
            </div>
        </div>

        <a href="{{ route('atividades_externas.show', $atividade->id) }}"
           class="btn btn-secondary btn-voltar">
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
          action="{{ route('atividades_externas.update', $atividade->id) }}"
          id="formAtividadeExterna"
          class="form-atividade-moderna">

        @csrf
        @method('PUT')


        {{-- ========================================================= --}}
        {{-- DADOS DA ATIVIDADE --}}
        {{-- ========================================================= --}}

        <div class="card card-primary card-outline form-section-card">

            <div class="card-header form-section-header">
                <h3 class="card-title">
                    <i class="fas fa-info-circle mr-1"></i>
                    Dados da Atividade
                </h3>
            </div>

            <div class="card-body form-section-body">

                <div class="row">

                    {{-- TIPO DE ATIVIDADE --}}
                    <div class="col-md-4">

                        <div class="form-group">

                            <label for="tipo_atividade">
                                Tipo de atividade
                                <span class="text-danger">*</span>
                            </label>

                            <select name="tipo_atividade"
                                    id="tipo_atividade"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Selecione...
                                </option>

                                <option value="CEJAM METT"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'CEJAM METT' ? 'selected' : '' }}>
                                    CEJAM METT
                                </option>

                                <option value="CEJAM Meet"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'CEJAM Meet' ? 'selected' : '' }}>
                                    CEJAM Meet
                                </option>

                                <option value="Curso Online"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'Curso Online' ? 'selected' : '' }}>
                                    Curso Online
                                </option>

                                <option value="Capacitação"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'Capacitação' ? 'selected' : '' }}>
                                    Capacitação
                                </option>

                                <option value="ONA"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'ONA' ? 'selected' : '' }}>
                                    ONA
                                </option>

                                <option value="Outros"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'Outros' ? 'selected' : '' }}>
                                    Outros
                                </option>

                                <option value="Reunião"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'Reunião' ? 'selected' : '' }}>
                                    Reunião
                                </option>

                                <option value="Simpósio"
                                    {{ old('tipo_atividade', $atividade->tipo_atividade) === 'Simpósio' ? 'selected' : '' }}>
                                    Simpósio
                                </option>

                            </select>

                        </div>

                    </div>


                    {{-- INSTITUIÇÃO --}}
                    <div class="col-md-4">

                        <div class="form-group">

                            <label for="instituicao_responsavel">
                                Instituição responsável
                                <span class="text-danger">*</span>
                            </label>

                            <select name="instituicao_responsavel"
                                    id="instituicao_responsavel"
                                    class="form-control"
                                    required>

                                <option value="">
                                    Selecione...
                                </option>

                                <option value="CEJAM SEDE"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'CEJAM SEDE' ? 'selected' : '' }}>
                                    CEJAM SEDE
                                </option>

                                <option value="Coordenadoria"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'Coordenadoria' ? 'selected' : '' }}>
                                    Coordenadoria
                                </option>

                                <option value="CTA"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'CTA' ? 'selected' : '' }}>
                                    CTA
                                </option>

                                <option value="Outros"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'Outros' ? 'selected' : '' }}>
                                    Outros
                                </option>

                                <option value="SMS"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'SMS' ? 'selected' : '' }}>
                                    SMS
                                </option>

                                <option value="STS"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'STS' ? 'selected' : '' }}>
                                    STS
                                </option>

                                <option value="UVIS"
                                    {{ old('instituicao_responsavel', $atividade->instituicao_responsavel) === 'UVIS' ? 'selected' : '' }}>
                                    UVIS
                                </option>

                            </select>

                        </div>

                    </div>

                </div>


              
                {{-- OUTRA INSTITUIÇÃO --}}
                <div class="row"
                     id="campoOutraInstituicao" style="display: none;">

                    <div class="col-md-12">

                        <div class="form-group">

                            <label for="outra_instituicao">
                                Informe a instituição
                                <span class="text-danger">*</span>
                            </label>

                            <input type="text"
                                   name="outra_instituicao"
                                   id="outra_instituicao"
                                   class="form-control"
                                   maxlength="255"
                                   value="{{ old('outra_instituicao', $atividade->outra_instituicao) }}"
                                   placeholder="Digite o nome da instituição">

                        </div>

                    </div>

                </div>



                <div class="row"
                     id="campoDescricaoAtividade" style="display: none;">

                    <div class="col-md-12">

                        <div class="form-group">

                            <label for="descricao_atividade">
                                Descrição da atividade
                                <span class="text-danger">*</span>
                            </label>

                            <textarea name="descricao_atividade"
                                      id="descricao_atividade"
                                      class="form-control"
                                      rows="3"
                                      maxlength="255"
                                      required
                                      placeholder="Informe a descrição da atividade">{{ old('descricao_atividade', $atividade->descricao_atividade) }}</textarea>

                        </div>

                    </div>

                </div>




                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="modalidade">
                                Modalidade
                                <span class="text-danger">*</span>
                            </label>
                            <select name="modalidade" id="modalidade" class="form-control" required>
                                <option value="">Selecione...</option>
                                <option value="Online" {{ old('modalidade', $atividade->modalidade) === 'Online' ? 'selected' : '' }}>Online</option>
                                <option value="Presencial" {{ old('modalidade', $atividade->modalidade) === 'Presencial' ? 'selected' : '' }}>Presencial</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-8" id="campoEnderecoEvento">
                        <div class="form-group">
                            <label for="endereco_evento">
                                Endereço do evento
                                <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="endereco_evento" id="endereco_evento"
                                   class="form-control" maxlength="500"
                                   value="{{ old('endereco_evento', $atividade->endereco_evento) }}" placeholder="Informe o endereço do evento">
                        </div>
                    </div>
                </div>


              
            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- DATA E HORÁRIO --}}
        {{-- ========================================================= --}}

        <div class="card card-primary card-outline form-section-card">

            <div class="card-header form-section-header">
                <h3 class="card-title">
                    <i class="fas fa-calendar-alt mr-1"></i>
                    Data e Horário
                </h3>
            </div>

            <div class="card-body form-section-body">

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
                                   value="{{ old('data', optional($atividade->data)->format('Y-m-d')) }}"
                                   min="{{ now()->subDays(3)->format('Y-m-d') }}"
                                   max="{{ now()->format('Y-m-d') }}"
                                   required>

                            <small class="form-text text-muted">
                                O lançamento permite somente a data atual
                                ou até 3 dias retroativos.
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

                                <option value="Manhã"
                                    {{ old('periodo', $atividade->periodo) === 'Manhã' ? 'selected' : '' }}>
                                    Manhã
                                </option>

                                <option value="Tarde"
                                    {{ old('periodo', $atividade->periodo) === 'Tarde' ? 'selected' : '' }}>
                                    Tarde
                                </option>

                                <option value="Integral"
                                    {{ old('periodo', $atividade->periodo) === 'Integral' ? 'selected' : '' }}>
                                    Integral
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
                                   value="{{ old(
                                        'hora_inicio',
                                        $atividade->hora_inicio
                                            ? \Carbon\Carbon::parse($atividade->hora_inicio)->format('H:i')
                                            : ''
                                   ) }}"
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
                                   value="{{ old(
                                        'hora_fim',
                                        $atividade->hora_fim
                                            ? \Carbon\Carbon::parse($atividade->hora_fim)->format('H:i')
                                            : ''
                                   ) }}"
                                   required>

                        </div>

                    </div>

                </div>

            </div>

        </div>


        {{-- ========================================================= --}}
        {{-- PARTICIPANTES --}}
        {{-- ========================================================= --}}

        <div class="card card-primary card-outline form-section-card">

            <div class="card-header form-section-header">
                <h3 class="card-title">
                    <i class="fas fa-users mr-1"></i>
                    Participantes
                </h3>
            </div>

            <div class="card-body form-section-body">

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

                        <div class="col-md-2 participant-add-col">
                            <button type="button"
                                    class="btn btn-primary btn-adicionar-participante"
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

        <div class="card card-primary card-outline form-section-card">
            <div class="card-header form-section-header">
                <h3 class="card-title">
                    <i class="fas fa-car mr-1"></i>
                    Deslocamento
                </h3>
            </div>

            <div class="card-body form-section-body">
                <div class="form-group">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox"
                               class="custom-control-input"
                               name="contabiliza_deslocamento"
                               id="contabiliza_deslocamento"
                               value="1"
                               {{ old('contabiliza_deslocamento', $atividade->contabiliza_deslocamento) ? 'checked' : '' }}>
                        <label class="custom-control-label" for="contabiliza_deslocamento">
                            Contabilizar tempo de deslocamento
                        </label>
                    </div>
                </div>

                <div id="camposDeslocamento">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="origem_deslocamento">
                                    Origem do deslocamento
                                    <span class="text-danger">*</span>
                                </label>
                                @php
                                    $origemSelecionada = old(
                                        'origem_deslocamento',
                                        $atividade->origem_deslocamento ?? ($atividade->hora_saida_unidade ? 'Unidade' : '')
                                    );
                                @endphp
                                <select name="origem_deslocamento" id="origem_deslocamento" class="form-control">
                                    <option value="">Selecione...</option>
                                    <option value="Unidade" {{ $origemSelecionada === 'Unidade' ? 'selected' : '' }}>Unidade</option>
                                    <option value="Residência" {{ $origemSelecionada === 'Residência' ? 'selected' : '' }}>Residência</option>
                                    <option value="Outro local" {{ $origemSelecionada === 'Outro local' ? 'selected' : '' }}>Outro local</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="hora_saida_unidade">
                                    Saída da origem
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="hora_saida_unidade" id="hora_saida_unidade"
                                       class="form-control"
                                       value="{{ old('hora_saida_unidade', $atividade->hora_saida_unidade ? \Carbon\Carbon::parse($atividade->hora_saida_unidade)->format('H:i') : '') }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="hora_chegada_local">
                                    Chegada ao evento
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="hora_chegada_local" id="hora_chegada_local"
                                       class="form-control"
                                       value="{{ old('hora_chegada_local', $atividade->hora_chegada_local ? \Carbon\Carbon::parse($atividade->hora_chegada_local)->format('H:i') : '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row" id="campoOrigemOutroLocal">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="origem_outro_local">
                                    Informe o local de origem
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="origem_outro_local" id="origem_outro_local"
                                       class="form-control" maxlength="500"
                                       value="{{ old('origem_outro_local', $atividade->origem_outro_local) }}"
                                       placeholder="Informe o local de origem">
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="hora_saida_local">
                                    Saída do evento
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="hora_saida_local" id="hora_saida_local"
                                       class="form-control"
                                       value="{{ old('hora_saida_local', $atividade->hora_saida_local ? \Carbon\Carbon::parse($atividade->hora_saida_local)->format('H:i') : '') }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="destino_deslocamento">
                                    Destino após o evento
                                    <span class="text-danger">*</span>
                                </label>
                                @php
                                    $destinoSelecionado = old(
                                        'destino_deslocamento',
                                        $atividade->destino_deslocamento ?? ($atividade->retorno_unidade ? 'Unidade' : 'Não retorna')
                                    );
                                @endphp
                                <select name="destino_deslocamento" id="destino_deslocamento" class="form-control">
                                    <option value="">Selecione...</option>
                                    <option value="Unidade" {{ $destinoSelecionado === 'Unidade' ? 'selected' : '' }}>Unidade</option>
                                    <option value="Residência" {{ $destinoSelecionado === 'Residência' ? 'selected' : '' }}>Residência</option>
                                    <option value="Outro evento" {{ $destinoSelecionado === 'Outro evento' ? 'selected' : '' }}>Outro evento</option>
                                    <option value="Outro local" {{ $destinoSelecionado === 'Outro local' ? 'selected' : '' }}>Outro local</option>
                                    <option value="Não retorna" {{ $destinoSelecionado === 'Não retorna' ? 'selected' : '' }}>Não retorna</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-4" id="campoHoraRetornoUnidade">
                            <div class="form-group">
                                <label for="hora_retorno_unidade">
                                    Chegada ao destino
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="time" name="hora_retorno_unidade" id="hora_retorno_unidade"
                                       class="form-control"
                                       value="{{ old('hora_retorno_unidade', $atividade->hora_retorno_unidade ? \Carbon\Carbon::parse($atividade->hora_retorno_unidade)->format('H:i') : '') }}">
                            </div>
                        </div>
                    </div>

                    <div class="row" id="campoDestinoOutroLocal">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="destino_outro_local">
                                    Informe o destino
                                    <span class="text-danger">*</span>
                                </label>
                                <input type="text" name="destino_outro_local" id="destino_outro_local"
                                       class="form-control" maxlength="500"
                                       value="{{ old('destino_outro_local', $atividade->destino_outro_local) }}"
                                       placeholder="Informe o evento ou local de destino">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        {{-- BOTÕES --}}
        {{-- ========================================================= --}}

        <div class="card">

            <div class="card-body form-section-body">

                <div class="d-flex justify-content-end">

                    <a href="{{ route('atividades_externas.index') }}"
                       class="btn btn-secondary mr-2">

                        <i class="fas fa-times mr-1"></i>
                        Cancelar

                    </a>

                    <button type="submit"
                            class="btn btn-primary"
                            id="btnAtualizarAtividade">

                        <i class="fas fa-save mr-1"></i>
                        Atualizar Atividade

                    </button>

                </div>

            </div>

        </div>

    </form>

@stop


@section('css')

<style>

/* =========================================================
   LAYOUT GERAL
   ========================================================= */

.content-wrapper {
    background: #f4f6f9 !important;
}

.content-header {
    padding-bottom: 8px !important;
}

.form-atividade-moderna {
    font-size: 13px;
}


/* =========================================================
   CABEÇALHO DA PÁGINA
   ========================================================= */

.page-header-custom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 14px;
}

.page-title-wrapper {
    display: flex;
    align-items: center;
    gap: 13px;
}

.page-title-icon {
    width: 44px;
    height: 44px;
    border-radius: 9px;
    background: #eaf3ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 19px;
}

.page-title-wrapper h1 {
    margin: 0;
    color: #172b4d;
    font-size: 24px;
    font-weight: 600;
    line-height: 1.15;
}

.page-title-wrapper p {
    margin: 4px 0 0;
    color: #7b8794;
    font-size: 12px;
}

.btn-voltar {
    border-radius: 5px;
    padding: 8px 13px;
    font-size: 12px;
    font-weight: 500;
}


/* =========================================================
   ALERTAS
   ========================================================= */

.form-atividade-moderna + .alert,
.alert {
    border-radius: 6px;
}

.form-atividade-moderna .alert {
    border-radius: 6px;
}


/* =========================================================
   CARDS DAS SEÇÕES
   ========================================================= */

.form-section-card {
    margin-bottom: 12px;
    border-radius: 6px;
    border-top: 2px solid #007bff !important;
    box-shadow: 0 1px 4px rgba(0, 0, 0, .06);
    overflow: hidden;
}

.form-section-header {
    min-height: 40px;
    display: flex;
    align-items: center;
    background: #fff;
    border-bottom: 1px solid #e5e9ed !important;
    padding: 9px 14px;
}

.form-section-header .card-title {
    margin: 0;
    color: #172b4d;
    font-size: 15px;
    font-weight: 700;
}

.form-section-header .card-title i {
    color: #007bff;
    width: 18px;
    text-align: center;
}

.form-section-body {
    padding: 15px !important;
}


/* =========================================================
   CAMPOS
   ========================================================= */

.form-atividade-moderna .form-group {
    margin-bottom: 13px;
}

.form-atividade-moderna label {
    color: #243b53;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 6px;
}

.form-atividade-moderna .form-control {
    height: 34px;
    border-color: #cbd2d9;
    border-radius: 4px;
    color: #334e68;
    font-size: 12px;
    box-shadow: none;
}

.form-atividade-moderna textarea.form-control {
    height: auto;
    min-height: 75px;
    resize: vertical;
}

.form-atividade-moderna .form-control:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 .12rem rgba(0, 123, 255, .10);
}

.form-atividade-moderna .form-text {
    color: #829ab1 !important;
    font-size: 10px;
    margin-top: 4px;
}

.form-atividade-moderna .text-danger {
    font-size: 11px;
}


/* =========================================================
   PARTICIPANTES
   ========================================================= */

.participant-add-col {
    display: flex;
    align-items: flex-end;
}

.btn-adicionar-participante {
    width: auto !important;
    min-width: 118px;
    height: 34px;
    padding: 0 16px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
    white-space: nowrap;
}

.lista-pesquisa-colaboradores {
    display: none;
    max-height: 280px;
    overflow-y: auto;
    border: 1px solid #ced4da;
    border-top: 0;
    background: #fff;
    position: relative;
    z-index: 1000;
    border-radius: 0 0 4px 4px;
    box-shadow: 0 4px 10px rgba(0,0,0,.08);
}

.item-pesquisa-colaborador {
    padding: 9px 12px;
    border-bottom: 1px solid #edf0f2;
    cursor: pointer;
}

.item-pesquisa-colaborador:hover {
    background: #f4f8fc;
}

#tabelaColaboradoresParticipantes {
    margin-bottom: 0;
    font-size: 12.5px;
}

#tabelaColaboradoresParticipantes th {
    background: #f7f9fb;
    color: #52606d;
    font-size: 10px;
    font-weight: 700;
    padding: 8px 9px;
    border-color: #dce2e8;
}

#tabelaColaboradoresParticipantes td {
    vertical-align: middle;
    padding: 8px 9px;
    border-color: #e1e6eb;
}

#tabelaColaboradoresParticipantes .btn-remover-colaborador {
    width: 34px;
    height: 30px;
    padding: 0;
    border-radius: 4px;
}


/* =========================================================
   DESLOCAMENTO
   ========================================================= */

#camposDeslocamento {
    margin-top: 7px;
    padding: 13px;
    background: #f8fafc;
    border: 1px solid #e4e9ee;
    border-radius: 5px;
}

#camposDeslocamento .form-group {
    margin-bottom: 11px;
}

.custom-control-label {
    cursor: pointer;
    color: #334e68 !important;
    font-size: 11px !important;
}

.custom-control-input:checked ~ .custom-control-label::before {
    border-color: #007bff;
    background-color: #007bff;
}


/* =========================================================
   BOTÕES FINAIS
   ========================================================= */

.form-atividade-moderna > .card:last-child {
    margin-top: 4px;
    border-top: 0 !important;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}

.form-atividade-moderna > .card:last-child .card-body {
    padding: 11px 15px !important;
}

.form-atividade-moderna > .card:last-child .btn {
    min-width: 105px;
    height: 34px;
    padding: 7px 13px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 600;
}


/* =========================================================
   RESPONSIVIDADE
   ========================================================= */

@media (max-width: 991.98px) {

    .page-title-wrapper h1 {
        font-size: 24px;
    }

    .form-section-body {
        padding: 14px !important;
    }

}


@media (max-width: 767.98px) {

    .page-header-custom {
        align-items: flex-start;
        flex-direction: column;
        gap: 10px;
    }

    .page-title-wrapper {
        width: 100%;
    }

    .page-title-wrapper h1 {
        font-size: 22px;
    }

    .btn-voltar {
        width: auto;
    }

    .form-section-card {
        margin-bottom: 10px;
    }

    .form-section-body {
        padding: 13px !important;
    }

    .participant-add-col {
        margin-top: 4px;
    }

    .btn-adicionar-participante {
        width: 100% !important;
    }

    .form-atividade-moderna > .card:last-child .card-body {
        padding: 10px 13px !important;
    }

    .form-atividade-moderna > .card:last-child .d-flex {
        flex-direction: column-reverse;
    }

    .form-atividade-moderna > .card:last-child .btn {
        width: 100%;
        margin: 0 0 7px 0 !important;
    }

}


@media (max-width: 575.98px) {

    .page-title-icon {
        width: 40px;
        height: 40px;
        font-size: 17px;
    }

    .page-title-wrapper h1 {
        font-size: 20px;
    }

    .page-title-wrapper p {
        font-size: 11px;
    }

    .form-section-header {
        padding: 9px 12px;
    }

    .form-section-body {
        padding: 12px !important;
    }

    #camposDeslocamento {
        padding: 10px;
    }

    #tabelaColaboradoresParticipantes {
        min-width: 620px;
    }

}

</style>

@stop

@section('js')

<script>

$(document).ready(function () {

    /*
    |--------------------------------------------------------------------------
    | TIPO DE ATIVIDADE
    |--------------------------------------------------------------------------
    */

    function atualizarTipoAtividade() {

        const tipo = $('#tipo_atividade').val();

        if (tipo !== '') {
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

        const instituicao =
            $('#instituicao_responsavel').val();

        if (instituicao === 'Outros') {

            $('#campoOutraInstituicao').show();

            $('#outra_instituicao')
                .prop('required', true);

        } else {

            $('#campoOutraInstituicao').hide();

            $('#outra_instituicao')
                .prop('required', false);

        }
    }


    /*
    |--------------------------------------------------------------------------
    | DESLOCAMENTO
    |--------------------------------------------------------------------------
    */

    function atualizarDeslocamento() {
        const ativo = $('#contabiliza_deslocamento').is(':checked');

        if (ativo) {
            $('#camposDeslocamento').show();
            $('#origem_deslocamento').prop('required', true);
            $('#hora_saida_unidade').prop('required', true);
            $('#hora_chegada_local').prop('required', true);
            $('#hora_saida_local').prop('required', true);
            $('#destino_deslocamento').prop('required', true);

            atualizarOrigemDeslocamento();
            atualizarDestinoDeslocamento();
        } else {
            $('#camposDeslocamento').hide();
            $('#origem_deslocamento').prop('required', false);
            $('#hora_saida_unidade').prop('required', false);
            $('#hora_chegada_local').prop('required', false);
            $('#hora_saida_local').prop('required', false);
            $('#destino_deslocamento').prop('required', false);
            $('#hora_retorno_unidade').prop('required', false);
            $('#origem_outro_local').prop('required', false);
            $('#destino_outro_local').prop('required', false);
        }
    }

    function atualizarOrigemDeslocamento() {
        const origem = $('#origem_deslocamento').val();

        if ($('#contabiliza_deslocamento').is(':checked') && origem === 'Outro local') {
            $('#campoOrigemOutroLocal').show();
            $('#origem_outro_local').prop('required', true);
        } else {
            $('#campoOrigemOutroLocal').hide();
            $('#origem_outro_local').prop('required', false);
        }
    }

    function atualizarDestinoDeslocamento() {
        const destino = $('#destino_deslocamento').val();

        if (
            $('#contabiliza_deslocamento').is(':checked') &&
            (destino === 'Outro evento' || destino === 'Outro local')
        ) {
            $('#campoDestinoOutroLocal').show();
            $('#destino_outro_local').prop('required', true);
        } else {
            $('#campoDestinoOutroLocal').hide();
            $('#destino_outro_local').prop('required', false);
        }

        if (
            $('#contabiliza_deslocamento').is(':checked') &&
            destino !== '' &&
            destino !== 'Não retorna' &&
            destino !== 'Residência'
        ) {
            $('#campoHoraRetornoUnidade').show();
            $('#hora_retorno_unidade').prop('required', true);
        } else {
            $('#campoHoraRetornoUnidade').hide();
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
    atualizarDestinoDeslocamento();

    filtrarColaboradoresParticipantes();


    /*
    |--------------------------------------------------------------------------
    | EVENTOS
    |--------------------------------------------------------------------------
    */

    $('#tipo_atividade').on(
        'change',
        function () {

            atualizarTipoAtividade();

        }
    );


    $('#modalidade').on(
        'change',
        function () {
            atualizarModalidade();
        }
    );


    $('#instituicao_responsavel').on(
        'change',
        function () {

            atualizarInstituicao();

        }
    );


    $('#contabiliza_deslocamento').on(
        'change',
        function () {

            atualizarDeslocamento();

        }
    );


    $('#destino_deslocamento').on(
        'change',
        function () {
            atualizarDestinoDeslocamento();
        }
    );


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
            const nome = String(item.data('nome') || '').toLowerCase();
            const cbo = String(item.data('cbo') || '').toLowerCase();
            const funcao = String(item.data('funcao') || '').toLowerCase();
            const id = String(item.data('id'));

            const jaAdicionado =
                $('#listaColaboradoresParticipantes tr[data-id="' + id + '"]').length > 0;

            const encontrado =
                termo !== '' &&
                (nome.indexOf(termo) !== -1 ||
                 cbo.indexOf(termo) !== -1 ||
                 funcao.indexOf(termo) !== -1);

            item.toggle(encontrado && !jaAdicionado);

            if (encontrado && !jaAdicionado) {
                quantidadeVisivel++;
            }
        });

        resultados.toggle(quantidadeVisivel > 0);
    }


    $('#pesquisa_colaborador_participante').on(
        'input',
        function () {

            $('#colaborador_participante').val('');
            filtrarColaboradoresParticipantes();
        }
    );


    $(document).on(
        'click',
        '.item-pesquisa-colaborador',
        function () {

            const item = $(this);

            $('#colaborador_participante').val(item.data('id'));
            $('#pesquisa_colaborador_participante').val(
                item.find('.font-weight-bold').text().trim()
            );

            $('#resultadosColaboradoresParticipantes').hide();
        }
    );


    $('#btnAdicionarColaborador').on('click', function () {

        const id = $('#colaborador_participante').val();

        if (!id) {

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'warning',
                    title: 'Colaborador não selecionado',
                    text: 'Digite o nome e selecione um colaborador para adicionar.',
                    confirmButtonText: 'OK'
                });
            } else {
                window.alert(
                    'Digite o nome e selecione um colaborador para adicionar.'
                );
            }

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


    $(document).on(
        'click',
        '.btn-remover-colaborador',
        function () {

            $(this).closest('tr').remove();

            atualizarListaColaboradores();
            filtrarColaboradoresParticipantes();
        }
    );


    /*
     * Restaura os colaboradores já selecionados na edição
     * e também os selecionados após erro de validação.
     */
    @php
        $participantesParaExibir = old(
            'colaboradores',
            $atividade->participantes
                ->pluck('colaborador_id')
                ->toArray()
        );
    @endphp

    @foreach($participantesParaExibir as $colaboradorSelecionado)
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

    $('#formAtividadeExterna').on(
        'submit',
        function (e) {

            const formulario = this;


            /*
             * ==========================================================
             * HORÁRIO DA ATIVIDADE
             * ==========================================================
             */

            const horaInicio =
                $('#hora_inicio').val();

            const horaFim =
                $('#hora_fim').val();


            if (
                horaInicio &&
                horaFim &&
                horaFim <= horaInicio
            ) {

                e.preventDefault();

                if (typeof Swal !== 'undefined') {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Horário inválido',
                        text: 'A hora de término deve ser maior que a hora de início.',
                        confirmButtonText: 'OK'
                    });

                } else {

                    window.alert(
                        'A hora de término deve ser maior que a hora de início.'
                    );

                }

                return false;
            }


            /*
             * ==========================================================
             * DESLOCAMENTO
             * ==========================================================
             */

            if (
                $('#contabiliza_deslocamento').is(':checked')
            ) {

                const saidaUnidade =
                    $('#hora_saida_unidade').val();

                const chegadaLocal =
                    $('#hora_chegada_local').val();

                const saidaLocal =
                    $('#hora_saida_local').val();

                const retornoUnidade =
                    $('#hora_retorno_unidade').val();

                const destino =
                    $('#destino_deslocamento').val();

                /*
                 * Os três primeiros horários são obrigatórios.
                 * A chegada ao destino só é obrigatória para Unidade,
                 * Outro evento e Outro local.
                 * Residência e Não retorna não possuem esse horário.
                 */
                if (
                    !saidaUnidade ||
                    !chegadaLocal ||
                    !saidaLocal
                ) {

                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Dados incompletos',
                            text: 'Informe todos os horários de deslocamento.',
                            confirmButtonText: 'OK'
                        });

                    } else {

                        window.alert(
                            'Informe todos os horários de deslocamento.'
                        );

                    }

                    return false;
                }

                if (
                    destino !== 'Residência' &&
                    destino !== 'Não retorna' &&
                    !retornoUnidade
                ) {

                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Dados incompletos',
                            text: 'Informe a hora de chegada ao destino.',
                            confirmButtonText: 'OK'
                        });

                    } else {

                        window.alert(
                            'Informe a hora de chegada ao destino.'
                        );

                    }

                    return false;
                }


                /*
                 * Chegada depois da saída.
                 */

                if (
                    chegadaLocal <= saidaUnidade
                ) {

                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Horário inválido',
                            text: 'A chegada ao local deve ser posterior à saída da unidade.',
                            confirmButtonText: 'OK'
                        });

                    } else {

                        window.alert(
                            'A chegada ao local deve ser posterior à saída da unidade.'
                        );

                    }

                    return false;
                }


                /*
                 * Saída do local.
                 */

                if (
                    saidaLocal < chegadaLocal
                ) {

                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Horário inválido',
                            text: 'A saída do local não pode ser anterior à chegada.',
                            confirmButtonText: 'OK'
                        });

                    } else {

                        window.alert(
                            'A saída do local não pode ser anterior à chegada.'
                        );

                    }

                    return false;
                }


                if (
                    destino !== 'Residência' &&
                    destino !== 'Não retorna' &&
                    retornoUnidade <= saidaLocal
                ) {

                    e.preventDefault();

                    if (typeof Swal !== 'undefined') {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Horário inválido',
                            text: 'A chegada ao destino deve ser posterior à saída do evento.',
                            confirmButtonText: 'OK'
                        });

                    } else {

                        window.alert(
                            'A chegada ao destino deve ser posterior à saída do evento.'
                        );

                    }

                    return false;
                }

            }


            /*
             * ==========================================================
             * CONFIRMAÇÃO
             * ==========================================================
             *
             * Se o SweetAlert não estiver disponível, não impedimos
             * o envio do formulário.
             */

            if (typeof Swal === 'undefined') {

                return true;

            }


            /*
             * SweetAlert disponível.
             */

            e.preventDefault();


            const botao =
                $('#btnAtualizarAtividade');


            botao.prop('disabled', true);


            Swal.fire({

                icon: 'question',

                title: 'Atualizar atividade?',

                text: 'Os dados da atividade serão atualizados.',

                showCancelButton: true,

                confirmButtonText: 'Sim, atualizar',

                cancelButtonText: 'Cancelar',

                reverseButtons: true

            }).then(function (result) {

                if (result.isConfirmed) {

                    /*
                     * Importante:
                     * envia o formulário diretamente, sem disparar
                     * novamente o evento submit do jQuery.
                     */
                    HTMLFormElement.prototype.submit.call(
                        formulario
                    );

                } else {

                    botao.prop('disabled', false);

                }

            });

        }
    );

});

</script>

@stop