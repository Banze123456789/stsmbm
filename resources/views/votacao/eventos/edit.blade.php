@extends('adminlte::page')

@section('title', 'Editar Evento')

@section('content_header')
<div class="votacao-edit-header">
    <div class="votacao-edit-header-main">
        <div class="votacao-edit-header-icon">
            <i class="fas fa-edit"></i>
        </div>

        <div>
            <h1>Editar Evento</h1>
            <div class="votacao-edit-subtitle">
                Atualize os dados e as regras do evento de votação
            </div>
        </div>
    </div>

    <a href="{{ route('votacao-eventos.index') }}"
       class="btn btn-light votacao-edit-back">
        <i class="fas fa-arrow-left"></i>
        Voltar para a lista
    </a>
</div>
@stop


@section('css')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet">

<style>

/* ==========================================================
   SIS20 • EDITAR EVENTO DE VOTAÇÃO
   Visual moderno, compacto e responsivo.
   Regras e campos existentes preservados.
   ========================================================== */

.content-wrapper {
    background: #f5f8fc;
}

.content-header {
    padding: 10px 20px 12px !important;
    margin-bottom: 2px;
    background: transparent;
}

.content {
    padding: 0 20px 20px !important;
}


/* CABEÇALHO */

.votacao-edit-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
}

.votacao-edit-header-main {
    display: flex;
    align-items: center;
    gap: 11px;
    min-width: 0;
}

.votacao-edit-header-icon {
    width: 42px;
    height: 42px;
    flex: 0 0 42px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #e8f2ff;
    color: #2563eb;
    font-size: 16px;
}

.votacao-edit-header h1 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 700;
}

.votacao-edit-subtitle {
    margin-top: 3px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.3;
}

.votacao-edit-back {
    min-height: 36px;
    padding: 8px 13px;
    border: 1px solid #d5dfeb;
    border-radius: 7px;
    background: #f8fafc;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.votacao-edit-back:hover {
    background: #fff;
    color: #2563eb;
}


/* ALERTAS */

.votacao-edit-alert {
    margin: 0 0 10px;
    padding: 8px 11px;
    border-radius: 7px;
    font-size: 12px;
    line-height: 1.4;
}


/* CARD / FORM */

.votacao-edit-card {
    border: 1px solid #dbe4ee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(15,23,42,.055);
    overflow: hidden;
}

.votacao-edit-body {
    padding: 12px;
}


/* PAINÉIS */

.votacao-panel {
    height: 100%;
    border: 1px solid #dbe4ee;
    border-radius: 9px;
    background: #fff;
    overflow: hidden;
}

.votacao-panel-header {
    min-height: 48px;
    padding: 8px 11px;
    display: flex;
    align-items: center;
    gap: 8px;
    background: linear-gradient(90deg, #f1f7fd, #f8fbfe);
    border-bottom: 1px solid #e2eaf2;
}

.votacao-panel-icon {
    width: 29px;
    height: 29px;
    flex: 0 0 29px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #e8f2ff;
    color: #2563eb;
    font-size: 12px;
}

.votacao-panel-header h3 {
    margin: 0;
    color: #173b68;
    font-size: 15px;
    line-height: 1.2;
    font-weight: 700;
}

.votacao-panel-header span {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 10.5px;
    line-height: 1.2;
}

.votacao-panel-body {
    padding: 11px;
}


/* FOTO */

.votacao-foto-area {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.votacao-foto-preview {
    width: 100%;
    max-width: 320px;
    height: 190px;
    object-fit: cover;
    display: block;
    margin: 2px auto 9px;
    border: 1px solid #dbe4ee !important;
    border-radius: 9px !important;
    background: #f8fafc;
}

.votacao-file .custom-file-label {
    height: 36px;
    padding: 8px 10px;
    border: 1px solid #cbd7e3;
    border-radius: 6px;
    color: #475569;
    font-size: 12px;
    line-height: 1.5;
}

.votacao-file .custom-file-label::after {
    height: 34px;
    padding: 8px 10px;
    background: #f1f5f9;
    color: #334155;
    font-size: 11px;
}

.votacao-help {
    display: block;
    margin-top: 5px;
    color: #64748b;
    font-size: 10.5px;
    line-height: 1.35;
}


/* CAMPOS */

.form-group {
    margin-bottom: 8px;
}

.form-group label {
    display: block;
    margin-bottom: 4px;
    color: #334155;
    font-size: 12px;
    line-height: 1.3;
    font-weight: 700;
}

.form-control {
    height: 36px;
    min-height: 36px;
    padding: 7px 9px;
    border: 1px solid #cbd7e3;
    border-radius: 6px;
    color: #1e293b;
    font-size: 12px;
    line-height: 1.35;
    box-shadow: none !important;
}

.form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 2px rgba(37,99,235,.08) !important;
}

textarea.form-control {
    height: auto;
    min-height: 76px;
    resize: vertical;
}

.votacao-help.text-danger,
.votacao-warning-text {
    display: block;
    margin-top: 4px;
    font-size: 10.5px;
    line-height: 1.35;
}

.votacao-lock-badge {
    margin-left: 5px;
    padding: 3px 6px;
    border-radius: 5px;
    font-size: 10px;
    font-weight: 700;
}


/* SEÇÕES */

.votacao-section {
    margin-top: 10px;
    border: 1px solid #dbe4ee;
    border-radius: 9px;
    background: #fff;
    overflow: hidden;
}

.votacao-section-header {
    min-height: 44px;
    padding: 8px 11px;
    display: flex;
    align-items: center;
    gap: 7px;
    background: linear-gradient(90deg, #f1f7fd, #f8fbfe);
    border-bottom: 1px solid #e2eaf2;
}

.votacao-section-header i {
    color: #2563eb;
    font-size: 13px;
}

.votacao-section-header h3 {
    margin: 0;
    color: #173b68;
    font-size: 15px;
    line-height: 1.2;
    font-weight: 700;
}

.votacao-section-header span {
    margin-left: auto;
    color: #64748b;
    font-size: 10.5px;
}

.votacao-section-body {
    padding: 10px 11px;
}


/* INFORMATIVO */

.votacao-info-box {
    height: 100%;
    padding: 10px 11px;
    display: flex;
    align-items: flex-start;
    gap: 8px;
    border: 1px solid #cfe1f7;
    border-radius: 8px;
    background: #eef6ff;
    color: #334155;
    font-size: 11px;
    line-height: 1.45;
}

.votacao-info-box i {
    margin-top: 2px;
    color: #2563eb;
    font-size: 13px;
}

.votacao-info-box strong {
    display: block;
    margin-bottom: 2px;
    color: #173b68;
    font-size: 11.5px;
}


/* STATUS + REGRAS */

.votacao-status-panel {
    height: 100%;
}

.votacao-status-panel .form-group {
    margin: 0;
}

.votacao-rule-card {
    height: 100%;
    padding: 9px 10px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: #fbfdff;
}

.votacao-switch {
    margin-bottom: 8px;
}

.votacao-switch:last-child {
    margin-bottom: 0;
}

.votacao-switch .custom-control-label {
    padding-top: 1px;
    color: #334155;
    font-size: 12px;
    font-weight: 700;
}

.custom-switch .custom-control-label::before {
    width: 34px;
    height: 18px;
    top: 2px;
    border-radius: 20px;
}

.custom-switch .custom-control-label::after {
    top: 5px;
    left: -19px;
    width: 12px;
    height: 12px;
    border-radius: 50%;
}

.custom-switch .custom-control-input:checked ~ .custom-control-label::after {
    transform: translateX(16px);
}

.votacao-rule-help {
    display: block;
    margin: 2px 0 0 0;
    color: #64748b;
    font-size: 10px;
    line-height: 1.3;
}


/* SELECT2 */

.select2-container {
    width: 100% !important;
}

.select2-container--default .select2-selection--multiple {
    min-height: 36px;
    padding: 2px 5px;
    border: 1px solid #cbd7e3 !important;
    border-radius: 6px !important;
    background: #fff !important;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice {
    margin-top: 3px;
    padding: 3px 6px;
    border: 0 !important;
    border-radius: 5px;
    background: #2563eb !important;
    color: #fff !important;
    font-size: 10.5px;
}

.select2-container--default .select2-search--inline .select2-search__field {
    height: 27px;
    margin-top: 2px;
    font-size: 11px;
}

.select2-container--default .select2-results__option {
    color: #212529;
    background: #fff;
    font-size: 12px;
}

.select2-container--default .select2-results__option--highlighted {
    background-color: #2563eb;
    color: #fff;
}


/* ALERTA VOTAÇÃO INICIADA */

.votacao-started-alert {
    margin: 10px 0 0;
    padding: 8px 10px;
    border-radius: 7px;
    font-size: 11px;
    line-height: 1.4;
}


/* BOTÕES */

.votacao-form-footer {
    margin-top: 11px;
    padding: 10px 0 0;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    border-top: 1px solid #e5ebf1;
}

.votacao-form-footer .btn {
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

.votacao-form-footer .btn i {
    font-size: 13px;
}


/* MOBILE */

@media (max-width: 991.98px) {

    .content {
        padding: 0 14px 16px !important;
    }

    .votacao-edit-header h1 {
        font-size: 22px;
    }

    .votacao-panel {
        margin-bottom: 10px;
    }

}


@media (max-width: 767.98px) {

    .content-header {
        padding: 9px 10px 9px !important;
    }

    .content {
        padding: 0 9px 12px !important;
    }

    .votacao-edit-header {
        align-items: stretch;
        flex-direction: column;
        gap: 8px;
    }

    .votacao-edit-header h1 {
        font-size: 19px;
    }

    .votacao-edit-subtitle {
        font-size: 11px;
    }

    .votacao-edit-header-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
    }

    .votacao-edit-back {
        width: 100%;
        text-align: center;
    }

    .votacao-edit-body {
        padding: 8px;
    }

    .votacao-panel-body,
    .votacao-section-body {
        padding: 9px;
    }

    .votacao-foto-preview {
        max-width: 100%;
        height: 180px;
    }

    .votacao-section-header {
        align-items: flex-start;
    }

    .votacao-section-header span {
        display: none;
    }

    .votacao-info-box {
        margin-top: 8px;
    }

    .votacao-form-footer {
        flex-direction: column-reverse;
        align-items: stretch;
    }

    .votacao-form-footer .btn {
        width: 100%;
    }

}


@media (max-width: 400px) {

    .votacao-edit-header h1 {
        font-size: 18px;
    }

    .votacao-edit-subtitle {
        font-size: 10.5px;
    }

    .votacao-foto-preview {
        height: 155px;
    }

    .form-control {
        font-size: 12px;
    }

}

</style>

@stop


@section('content')

<div class="votacao-edit-card">

    <div class="votacao-edit-body">

        @if (session('success'))
            <div class="alert alert-success votacao-edit-alert">
                <i class="fas fa-check-circle mr-1"></i>
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger votacao-edit-alert">
                <i class="fas fa-exclamation-circle mr-1"></i>
                {{ session('error') }}
            </div>
        @endif


        <form method="POST"
              action="{{ route('votacao-eventos.update', $evento->id) }}"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')


            {{-- =====================================================
                 IMAGEM + DADOS DO EVENTO
                 ===================================================== --}}

            <div class="row mx-0">

                {{-- FOTO --}}
                <div class="col-lg-4 col-md-5 px-1 mb-2">

                    <div class="votacao-panel">

                        <div class="votacao-panel-header">
                            <div class="votacao-panel-icon">
                                <i class="fas fa-image"></i>
                            </div>

                            <div>
                                <h3>Imagem do Evento</h3>
                                <span>Atualize a imagem que representa o evento.</span>
                            </div>
                        </div>

                        <div class="votacao-panel-body">

                            <div class="votacao-foto-area">

                                <img id="previewFoto"
                                     src="{{ $evento->foto ? asset('storage/' . $evento->foto) : asset('assets/img/photo1.png') }}"
                                     class="votacao-foto-preview">

                                <div class="custom-file votacao-file">

                                    <input type="file"
                                           name="foto"
                                           id="foto"
                                           class="custom-file-input"
                                           accept="image/*">

                                    <label class="custom-file-label">
                                        Escolher nova imagem...
                                    </label>

                                </div>

                                <small class="votacao-help">
                                    Caso não selecione uma nova imagem, a foto atual será mantida.
                                </small>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- DADOS --}}
                <div class="col-lg-8 col-md-7 px-1 mb-2">

                    <div class="votacao-panel">

                        <div class="votacao-panel-header">
                            <div class="votacao-panel-icon">
                                <i class="fas fa-info-circle"></i>
                            </div>

                            <div>
                                <h3>Dados do Evento</h3>
                                <span>Informações principais sobre o evento de votação.</span>
                            </div>
                        </div>

                        <div class="votacao-panel-body">

                            {{-- TÍTULO --}}
                            <div class="form-group">

                                <label>
                                    Título
                                </label>

                                <input type="text"
                                       name="titulo"
                                       class="form-control"
                                       value="{{ old('titulo', $evento->titulo) }}"
                                       required
                                       @if (now()->gte($evento->inicio)) readonly @endif>

                                @if (now()->gte($evento->inicio))
                                    <small class="text-danger votacao-help">
                                        O título do evento não pode ser alterado após o início da votação.
                                    </small>
                                @endif

                            </div>


                            {{-- DESCRIÇÃO --}}
                            <div class="form-group">

                                <label>
                                    Descrição
                                </label>

                                <textarea name="descricao"
                                          class="form-control"
                                          rows="3">{{ old('descricao', $evento->descricao) }}</textarea>

                            </div>


                            <div class="row">

                                {{-- INÍCIO --}}
                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Início

                                            @if ($evento->votos()->exists())
                                                <span class="badge badge-warning votacao-lock-badge">
                                                    Bloqueado
                                                </span>
                                            @endif
                                        </label>

                                        <input type="datetime-local"
                                               name="inicio"
                                               class="form-control"
                                               value="{{ old('inicio', \Carbon\Carbon::parse($evento->inicio)->format('Y-m-d\TH:i')) }}"
                                               @if ($evento->votos()->exists()) readonly @endif>

                                        @if ($evento->votos()->exists())
                                            <small class="text-danger votacao-help">
                                                A data inicial não pode ser alterada porque já existem votos registrados.
                                            </small>
                                        @endif

                                    </div>

                                </div>


                                {{-- FIM --}}
                                <div class="col-md-6">

                                    <div class="form-group">

                                        <label>
                                            Fim
                                        </label>

                                        <input type="datetime-local"
                                               name="fim"
                                               class="form-control"
                                               value="{{ old('fim', \Carbon\Carbon::parse($evento->fim)->format('Y-m-d\TH:i')) }}">

                                        <small class="text-muted votacao-help">
                                            A data final pode ser alterada mesmo após existirem votos registrados.
                                        </small>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- =====================================================
                 DIVULGAÇÃO DO RESULTADO
                 ===================================================== --}}

            <div class="votacao-section">

                <div class="votacao-section-header">
                    <i class="fas fa-poll"></i>
                    <h3>Divulgação do Resultado</h3>
                    <span>Defina quando o resultado ficará disponível.</span>
                </div>

                <div class="votacao-section-body">

                    <div class="row align-items-stretch">

                        <div class="col-lg-7">

                            <div class="form-group mb-0">

                                <label>
                                    Data/Hora da Divulgação
                                    <span class="text-danger">*</span>
                                </label>

                                <input type="datetime-local"
                                       name="resultado_em"
                                       class="form-control"
                                       value="{{ old('resultado_em', optional($evento->resultado_em)->format('Y-m-d\TH:i')) }}"
                                       min="{{ \Carbon\Carbon::parse($evento->fim)->format('Y-m-d\TH:i') }}"
                                       required>

                                <small class="votacao-help">
                                    O resultado ficará disponível nesta data e hora para os participantes aptos que registraram voto neste evento. A divulgação não pode ser anterior ao fim da votação.
                                </small>

                            </div>

                        </div>

                        <div class="col-lg-5">

                            <div class="votacao-info-box">

                                <i class="fas fa-info-circle"></i>

                                <div>
                                    <strong>Informações da divulgação</strong>
                                    O resultado ficará disponível nesta data e hora para os participantes
                                    aptos que registraram voto neste evento.
                                    A divulgação não pode ser anterior ao fim da votação.
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ALERTA VOTAÇÃO INICIADA --}}
            @if (now()->gte($evento->inicio))

                <div class="alert alert-warning votacao-started-alert">
                    <i class="fas fa-lock mr-1"></i>

                    <strong>A votação já iniciou.</strong>

                    Unidades e CBOs já cadastrados não podem ser removidos.
                    Somente novos registros poderão ser adicionados.
                </div>

            @endif


            {{-- =====================================================
                 STATUS + REGRAS
                 ===================================================== --}}

            <div class="row mx-0 mt-2">

                {{-- STATUS --}}
                <div class="col-lg-4 col-md-5 px-1 mb-2">

                    <div class="votacao-section votacao-status-panel">

                        <div class="votacao-section-header">
                            <i class="fas fa-toggle-on"></i>
                            <h3>Status</h3>
                            <span>Estado do evento</span>
                        </div>

                        <div class="votacao-section-body">

                            <div class="form-group mb-0">

                                <label>Status</label>

                                <select name="ativo" class="form-control">

                                    <option value="1" {{ $evento->ativo ? 'selected' : '' }}>
                                        Ativo
                                    </option>

                                    <option value="0" {{ !$evento->ativo ? 'selected' : '' }}>
                                        Inativo
                                    </option>

                                </select>

                            </div>

                        </div>

                    </div>

                </div>


                {{-- REGRAS --}}
                <div class="col-lg-8 col-md-7 px-1 mb-2">

                    <div class="votacao-section">

                        <div class="votacao-section-header">
                            <i class="fas fa-user-check"></i>
                            <h3>Regras da Eleição</h3>
                            <span>Configure as regras de participação.</span>
                        </div>

                        <div class="votacao-section-body">

                            <div class="votacao-rule-card">

                                {{-- VALIDAR UNIDADE --}}
                                <div class="custom-control custom-switch votacao-switch">

                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="validar_unidade"
                                           name="validar_unidade"
                                           value="1"
                                           {{ $evento->validar_unidade ? 'checked' : '' }}>

                                    <label class="custom-control-label"
                                           for="validar_unidade">
                                        Validar Unidade
                                    </label>

                                </div>


                                {{-- UNIDADES PERMITIDAS --}}
                                <div id="divUnidades"
                                     style="{{ $evento->validar_unidade ? '' : 'display:none;' }}">

                                    <div class="form-group">

                                        <label>
                                            <i class="fas fa-hospital mr-1"></i>
                                            Unidades Permitidas
                                        </label>

                                        @php
                                            $unidadesSelecionadas = $evento->unidadesPermitidas
                                                ->pluck('idunidade')
                                                ->toArray();
                                        @endphp

                                        <select name="unidades[]"
                                                class="form-control select2"
                                                multiple
                                                style="width:100%"
                                                data-placeholder="Selecione as unidades">

                                            @foreach ($unidades as $unidade)

                                                <option value="{{ $unidade->idunidade }}"
                                                    {{ in_array($unidade->idunidade, $unidadesSelecionadas) ? 'selected' : '' }}
                                                    @if (now()->gte($evento->inicio) && in_array($unidade->idunidade, $unidadesSelecionadas)) disabled @endif>

                                                    {{ $unidade->unidade }}

                                                    @if (now()->gte($evento->inicio) && in_array($unidade->idunidade, $unidadesSelecionadas))
                                                        - Bloqueada
                                                    @endif

                                                </option>

                                            @endforeach

                                        </select>

                                        @if (now()->gte($evento->inicio))

                                            @foreach ($unidadesSelecionadas as $idUnidadeSelecionada)

                                                <input type="hidden"
                                                       name="unidades[]"
                                                       value="{{ $idUnidadeSelecionada }}">

                                            @endforeach

                                            <small class="text-danger votacao-help">
                                                As unidades já vinculadas não podem ser removidas após o início da votação.
                                            </small>

                                        @endif

                                    </div>

                                </div>


                                {{-- VALIDAR CBO --}}
                                <div class="custom-control custom-switch votacao-switch">

                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="validar_cbo"
                                           name="validar_cbo"
                                           value="1"
                                           {{ $evento->validar_cbo ? 'checked' : '' }}>

                                    <label class="custom-control-label"
                                           for="validar_cbo">
                                        Validar CBO
                                    </label>

                                </div>


                                {{-- CBO PERMITIDOS --}}
                                <div id="divCbos"
                                     style="{{ $evento->validar_cbo ? '' : 'display:none;' }}">

                                    <div class="form-group mb-0">

                                        <label>
                                            <i class="fas fa-user-md mr-1"></i>
                                            CBOs Permitidos
                                        </label>

                                        @php
                                            $cbosSelecionados = $evento->cbosPermitidos
                                                ->pluck('cbo')
                                                ->toArray();
                                        @endphp

                                        <select name="cbos[]"
                                                class="form-control select2"
                                                multiple
                                                style="width:100%">

                                            @foreach ($cbos as $cbo)

                                                <option value="{{ $cbo->codigo }}"
                                                    {{ in_array($cbo->codigo, $cbosSelecionados) ? 'selected' : '' }}
                                                    @if (now()->gte($evento->inicio) && in_array($cbo->codigo, $cbosSelecionados)) disabled @endif>

                                                    {{ $cbo->descricao }}

                                                    @if (now()->gte($evento->inicio) && in_array($cbo->codigo, $cbosSelecionados))
                                                        - Bloqueado
                                                    @endif

                                                </option>

                                            @endforeach

                                        </select>

                                        @if (now()->gte($evento->inicio))

                                            <small class="text-danger votacao-help">
                                                Os CBOs já vinculados não podem ser removidos após o início da votação.
                                            </small>

                                        @endif

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- BOTÕES --}}

            <div class="votacao-form-footer">

                <a href="{{ route('votacao-eventos.index') }}"
                   class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>
                    Voltar

                </a>

                <button type="submit"
                        class="btn btn-success">

                    <i class="fas fa-save"></i>
                    Salvar Alterações

                </button>

            </div>


        </form>

    </div>

</div>

@stop


@section('js')



    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>



    <script>
        $(function() {



            /*
            |--------------------------------------------------------------------------
            | SELECT2
            |--------------------------------------------------------------------------
            */


            $('.select2').select2({


                width: '100%',


                placeholder: 'Selecione...'


            });







            /*
            |--------------------------------------------------------------------------
            | PREVIEW FOTO
            |--------------------------------------------------------------------------
            */


            // A divulgação nunca pode ocorrer antes do fim da votação.
            function atualizarMinimoResultado() {

                const fim = $('input[name="fim"]').val();

                $('input[name="resultado_em"]').attr('min', fim || '');
            }

            atualizarMinimoResultado();

            $('input[name="fim"]').on('change input', function() {

                atualizarMinimoResultado();

            });


            $('#foto').change(function() {



                let arquivo = this.files[0];



                if (!arquivo) {

                    return;

                }





                $('.custom-file-label')

                    .text(arquivo.name);







                let reader = new FileReader();




                reader.onload = function(e) {



                    $('#previewFoto')

                        .attr(

                            'src',

                            e.target.result

                        );



                }





                reader.readAsDataURL(arquivo);



            });










            /*
            |--------------------------------------------------------------------------
            | MOSTRAR / ESCONDER UNIDADES
            |--------------------------------------------------------------------------
            */


            $('#validar_unidade').change(function() {



                if ($(this).is(':checked')) {



                    $('#divUnidades')

                        .slideDown();



                } else {



                    $('#divUnidades')

                        .slideUp();



                    $('select[name="unidades[]"]')

                        .val(null)

                        .trigger('change');



                }



            });










            /*
            |--------------------------------------------------------------------------
            | MOSTRAR / ESCONDER CBO
            |--------------------------------------------------------------------------
            */


            $('#validar_cbo').change(function() {



                if ($(this).is(':checked')) {



                    $('#divCbos')

                        .slideDown();



                } else {



                    $('#divCbos')

                        .slideUp();




                    $('select[name="cbos[]"]')

                        .val(null)

                        .trigger('change');



                }



            });



        });
    </script>



@stop

