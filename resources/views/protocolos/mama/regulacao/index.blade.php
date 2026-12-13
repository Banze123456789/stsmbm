@extends('adminlte::page')

@section('title', 'Regulação - Protocolo de Mama')

@php

    $usuarioLogado = Auth::user();

    $nomeUsuarioInsercao = $usuarioLogado?->nome

        ?? $usuarioLogado?->name

        ?? 'Usuário logado';

    $idUnidadeLogada = $usuarioLogado?->idunidade;

    $nomeUnidadeInsercao = \Illuminate\Support\Facades\DB::table('unidades')

        ->where('idunidade', $idUnidadeLogada)

        ->value('unidade')

        ?? 'Unidade não informada';

@endphp

@section('content_header')

    <div class="mama-regulacao-header">

        <div class="mama-regulacao-title-area">

            <h1>

                <span class="mama-regulacao-page-icon">

                    <i class="fas fa-ribbon"></i>

                </span>

                Regulação - Protocolo de Mama

            </h1>

            <p>

                Inserção e controle das pacientes no Protocolo de Mama.

            </p>

        </div>

        <div class="mama-regulacao-actions">

            <a

                href="{{ url('/protocolos') }}"

                class="btn btn-secondary mama-btn-voltar"

            >

                <i class="fas fa-arrow-left mr-1"></i>

                Voltar

            </a>

        </div>

    </div>

@stop





@section('content')

    {{-- =========================================================

         MENSAGENS

    ========================================================== --}}

    @if(session('success'))

        <div class="alert mama-alert mama-alert-success">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

        </div>

    @endif





    @if(session('error'))

        <div class="alert mama-alert mama-alert-danger">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif





    {{-- =========================================================

         INDICADOR

    ========================================================== --}}

    <div class="row mama-kpi-row">

        <div class="col-12 col-sm-6 col-lg-4">

            <div class="mama-kpi-card">

                <div class="mama-kpi-icon">

                    <i class="fas fa-users"></i>

                </div>

                <div class="mama-kpi-content">

                    <span class="mama-kpi-label">

                        Pacientes no Protocolo

                    </span>

                    <strong class="mama-kpi-number">

                        {{ $totalPacientes }}

                    </strong>

                </div>

                <div class="mama-kpi-decoration">

                    <i class="fas fa-ribbon"></i>

                </div>

            </div>

        </div>

    </div>





    {{-- =========================================================

         INSERIR PACIENTE

    ========================================================== --}}

    <div class="card mama-card">

        <div class="card-header mama-card-header">

            <div class="mama-card-title">

                <span class="mama-card-icon">

                    <i class="fas fa-user-plus"></i>

                </span>

                <div>

                    <h3>

                        Inserir paciente no Protocolo

                    </h3>

                    <span>

                        Pesquise por nome, Cartão SUS ou CPF.

                    </span>

                </div>

            </div>

        </div>





        <div class="card-body">

            <form

                method="POST"

                action="{{ route('protocolos.mama.regulacao.store') }}"

                id="formInserirMama"

            >

                @csrf

                <input

                    type="hidden"

                    name="idpaciente"

                    id="idpaciente"

                    value="{{ old('idpaciente') }}"

                >





                {{-- =================================================

                     PESQUISA

                ================================================== --}}

                <div class="form-group mama-form-group">

                    <label for="buscaPaciente">

                        <i class="fas fa-search mr-1"></i>

                        Pesquisar paciente

                    </label>

                    <div class="input-group mama-search-group">

                        <div class="input-group-prepend">

                            <span class="input-group-text">

                                <i class="fas fa-user"></i>

                            </span>

                        </div>

                        <input

                            type="text"

                            id="buscaPaciente"

                            class="form-control"

                            autocomplete="off"

                            placeholder="Digite nome, Cartão SUS ou CPF..."

                        >

                    </div>

                    <small class="mama-help-text">

                        Digite pelo menos 2 caracteres para iniciar a pesquisa.

                    </small>

                    <div

                        id="resultadoBuscaPaciente"

                        class="mama-resultados"

                    ></div>

                </div>





                {{-- =================================================

                     PACIENTE SELECIONADA

                ================================================== --}}

                <div

                    id="pacienteSelecionada"

                    class="mama-paciente-selecionada d-none"

                >

                    <div class="mama-paciente-selected-header">

                        <div class="mama-paciente-selected-icon">

                            <i class="fas fa-user-check"></i>

                        </div>

                        <div>

                            <strong>

                                Paciente selecionada

                            </strong>

                            <span>

                                Confira os dados antes de inserir.

                            </span>

                        </div>

                    </div>





                    <div class="row mama-paciente-dados">

                        <div class="col-12 col-md-5">

                            <div class="mama-dado">

                                <span class="mama-dado-label">

                                    Nome

                                </span>

                                <strong id="pacienteNome">

                                    -

                                </strong>

                            </div>

                        </div>





                        <div class="col-12 col-md-3">

                            <div class="mama-dado">

                                <span class="mama-dado-label">

                                    Cartão SUS

                                </span>

                                <strong id="pacienteCns">

                                    -

                                </strong>

                            </div>

                        </div>





                        <div class="col-12 col-md-2">

                            <div class="mama-dado">

                                <span class="mama-dado-label">

                                    CPF

                                </span>

                                <strong id="pacienteCpf">

                                    -

                                </strong>

                            </div>

                        </div>





                        <div class="col-12 col-md-2">

                            <div class="mama-dado">

                                <span class="mama-dado-label">

                                    Nascimento

                                </span>

                                <strong id="pacienteNascimento">

                                    -

                                </strong>

                            </div>

                        </div>

                    </div>





                    <div class="mama-selected-actions">

                        <button

                            type="button"

                            class="btn btn-outline-secondary mama-btn-limpar"

                            id="btnLimparPaciente"

                        >

                            <i class="fas fa-times mr-1"></i>

                            Trocar paciente

                        </button>

                    </div>

                </div>

                {{-- =================================================

                     DADOS DA INSERÇÃO

                ================================================== --}}

                <div class="mama-insercao-box">

                    <div class="mama-insercao-header">

                        <div class="mama-insercao-icon">

                            <i class="fas fa-file-medical"></i>

                        </div>

                        <div>

                            <strong>Dados da inserção</strong>

                            <span>

                                Informe o médico solicitante. A data, usuário e unidade são definidos pelo sistema.

                            </span>

                        </div>

                    </div>

                    <div class="row">

                        <div class="col-12 col-lg-6">

                            <div class="form-group mama-form-group">

                                <label for="id_colab_medico_solicitante">

                                    <i class="fas fa-user-md mr-1"></i>

                                    Médico solicitante

                                </label>

                                <select

                                    name="id_colab_medico_solicitante"

                                    id="id_colab_medico_solicitante"

                                    class="form-control mama-select"

                                    required

                                >

                                    <option value="">

                                        Selecione o médico solicitante...

                                    </option>

                                    @foreach($medicos as $medico)

                                        <option

                                            value="{{ $medico->id_colab }}"

                                            data-nome="{{ $medico->nome }}"

                                            data-especialidade="{{ $medico->especialidade }}"

                                            {{ old('id_colab_medico_solicitante') == $medico->id_colab ? 'selected' : '' }}

                                        >

                                            {{ $medico->nome }}

                                            @if(!empty($medico->especialidade))

                                                — {{ $medico->especialidade }}

                                            @endif

                                        </option>

                                    @endforeach

                                </select>

                                <small class="mama-help-text">

                                    Somente médicos ativos da unidade do usuário são disponibilizados.

                                </small>

                            </div>

                        </div>

                        <div class="col-12 col-md-4 col-lg-2">

                            <div class="form-group mama-form-group">

                                <label for="dataInsercao">

                                    <i class="far fa-calendar-alt mr-1"></i>

                                    Data de inserção

                                </label>

                                <input

                                    type="date"

                                    name="data_inicio"

                                    id="dataInsercao"

                                    class="form-control mama-input"

                                    value="{{ old('data_inicio') }}"

                                    max="{{ now()->format('Y-m-d') }}"

                                    required

                                >

                                <small class="mama-help-text">

                                    Escolha a data da inserção. Não é permitida data futura.

                                </small>

                            </div>

                        </div>

                        <div class="col-12 col-md-8 col-lg-4">

                            <div class="form-group mama-form-group">

                                <label for="usuarioInsercao">

                                    <i class="fas fa-user-check mr-1"></i>

                                    Inserido por

                                </label>

                                <input

                                    type="text"

                                    id="usuarioInsercao"

                                    class="form-control mama-input"

                                    value="{{ $nomeUsuarioInsercao }}"

                                    readonly

                                >

                            </div>

                        </div>

                        <div class="col-12">

                            <div class="mama-unidade-info">

                                <i class="fas fa-hospital mr-1"></i>

                                <span>

                                    Unidade da inserção:

                                    <strong>{{ $nomeUnidadeInsercao }}</strong>

                                </span>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- =================================================

                     AÇÕES

                ================================================== --}}

                <div class="mama-form-footer">

                    <button

                        type="submit"

                        class="btn btn-primary mama-btn-salvar"

                        id="btnInserirPaciente"

                        disabled

                    >

                        <i class="fas fa-plus-circle mr-1"></i>

                        Inserir no Protocolo

                    </button>

                </div>

            </form>

        </div>

    </div>





    {{-- =========================================================

         LISTAGEM

    ========================================================== --}}

    <div class="card mama-card">

        <div class="card-header mama-card-header">

            <div class="mama-card-title">

                <span class="mama-card-icon">

                    <i class="fas fa-users"></i>

                </span>

                <div>

                    <h3>

                        Pacientes inseridas

                    </h3>

                    <span>

                        Pacientes atualmente ativas no Protocolo de Mama.

                    </span>

                </div>

            </div>

            <div class="mama-card-header-count">

                <span>

                    {{ $totalPacientes }}

                </span>

            </div>

        </div>





        <div class="card-body p-0">

            @if($acompanhamentos->count())

                <div class="table-responsive">

                    <table class="table mama-table mb-0" id="mamaTabelaRegulacao">

                        <thead>

                            <tr>

                                <th style="width: 70px;">

                                    #

                                </th>

                                <th>

                                    Paciente

                                </th>

                                <th>

                                    Médico solicitante

                                </th>

                                <th>

                                    Cartão SUS

                                </th>

                                <th>

                                    CPF

                                </th>

                                <th>

                                    Data de entrada

                                </th>

                                <th class="text-center">

                                    Status

                                </th>

                            </tr>

                        </thead>

                        <tbody>

                            @foreach($acompanhamentos as $acompanhamento)

                                @php

                                    $paciente = $acompanhamento->paciente;

                                    $nome = $paciente->paciente ?? '-';

                                    $cns = $paciente->cartaosus ?? '-';

                                    $cpf = $paciente->cpf ?? '-';

                                @endphp

                                <tr>

                                    <td>

                                        <span class="mama-row-number">

                                            {{ $loop->iteration }}

                                        </span>

                                    </td>





                                    <td>

                                        <div class="mama-table-paciente">

                                            <span class="mama-table-paciente-icon">

                                                <i class="fas fa-user"></i>

                                            </span>

                                            <div>

                                                <strong>

                                                    {{ $nome }}

                                                </strong>

                                                <small>

                                                    ID: {{ $acompanhamento->idpaciente }}

                                                </small>

                                            </div>

                                        </div>

                                    </td>





                                    <td>

                                        <div class="mama-table-medico">

                                            <i class="fas fa-user-md"></i>

                                            <div>

                                                <strong>

                                                    {{ $acompanhamento->medicoSolicitante->nome ?? '-' }}

                                                </strong>

                                                @if(!empty($acompanhamento->medicoSolicitante->codigo))

                                                    <small>

                                                        CBO: {{ $acompanhamento->medicoSolicitante->codigo }}

                                                    </small>

                                                @endif

                                            </div>

                                        </div>

                                    </td>

                                    <td>

                                        <span class="mama-table-value">

                                            {{ $cns }}

                                        </span>

                                    </td>





                                    <td>

                                        <span class="mama-table-value">

                                            {{ $cpf }}

                                        </span>

                                    </td>





                                    <td>

                                        <span class="mama-table-date">

                                            <i class="far fa-calendar-alt mr-1"></i>

                                            {{ optional($acompanhamento->data_inicio)->format('d/m/Y') }}

                                        </span>

                                    </td>





                                    <td class="text-center">

                                        <span class="mama-status-badge">

                                            <i class="fas fa-check-circle mr-1"></i>

                                            Ativa

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                    <div class="mama-table-pagination" id="mamaTablePagination">
                        <div class="mama-pagination-info" id="mamaPaginationInfo"></div>

                        <div class="mama-pagination-controls">
                            <button
                                type="button"
                                class="mama-pagination-btn"
                                id="mamaPaginationAnterior"
                            >
                                <i class="fas fa-chevron-left mr-1"></i>
                                Anterior
                            </button>

                            <div
                                class="mama-pagination-pages"
                                id="mamaPaginationPages"
                            ></div>

                            <button
                                type="button"
                                class="mama-pagination-btn"
                                id="mamaPaginationProximo"
                            >
                                Próxima
                                <i class="fas fa-chevron-right ml-1"></i>
                            </button>
                        </div>
                    </div>

                </div>

            @else

                <div class="mama-empty-state">

                    <div class="mama-empty-icon">

                        <i class="fas fa-user-plus"></i>

                    </div>

                    <h4>

                        Nenhuma paciente inserida

                    </h4>

                    <p>

                        Utilize a pesquisa acima para inserir uma paciente no Protocolo de Mama.

                    </p>

                </div>

            @endif

        </div>

    </div>





@stop





@section('css')

<style>

    .mama-regulacao-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 20px;

        margin-bottom: 18px;

    }

    .mama-regulacao-title-area h1 {

        display: flex;

        align-items: center;

        gap: 10px;

        margin: 0 0 4px;

        font-size: 24px;

        font-weight: 700;

        line-height: 1.2;

        color: #1e293b;

    }

    .mama-regulacao-title-area p {

        margin: 0;

        color: #64748b;

        font-size: 12px;

        line-height: 1.4;

    }

    .mama-regulacao-page-icon {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: 38px;

        height: 38px;

        border-radius: 10px;

        background: rgba(236, 72, 153, .10);

        color: #db2777;

        font-size: 18px;

    }

    .mama-btn-voltar {

        border: 0;

        border-radius: 8px;

        font-size: 12px;

        font-weight: 700;

        padding: 8px 13px;

    }





    /* =========================================================

       ALERTAS

    ========================================================== */

    .mama-alert {

        border: 0;

        border-radius: 9px;

        font-size: 12px;

        font-weight: 600;

        padding: 10px 13px;

    }

    .mama-alert-success {

        background: #ecfdf5;

        color: #047857;

    }

    .mama-alert-danger {

        background: #fef2f2;

        color: #b91c1c;

    }





    /* =========================================================

       KPI

    ========================================================== */

    .mama-kpi-row {

        margin-bottom: 18px;

    }

    .mama-kpi-card {

        position: relative;

        display: flex;

        align-items: center;

        min-height: 88px;

        overflow: hidden;

        border-radius: 12px;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        box-shadow: 0 3px 12px rgba(15, 23, 42, .05);

        padding: 14px 16px;

        transition: all .2s ease;

    }

    .mama-kpi-card:hover {

        transform: translateY(-2px);

        box-shadow: 0 7px 18px rgba(15, 23, 42, .09);

    }

    .mama-kpi-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 48px;

        height: 48px;

        flex: 0 0 48px;

        border-radius: 11px;

        background: rgba(236, 72, 153, .10);

        color: #db2777;

        font-size: 19px;

        margin-right: 13px;

    }

    .mama-kpi-content {

        display: flex;

        flex-direction: column;

        gap: 2px;

    }

    .mama-kpi-label {

        color: #64748b;

        font-size: 11px;

        font-weight: 700;

        line-height: 1.3;

    }

    .mama-kpi-number {

        color: #1e293b;

        font-size: 23px;

        font-weight: 700;

        line-height: 1;

    }

    .mama-kpi-decoration {

        position: absolute;

        right: -7px;

        bottom: -13px;

        color: rgba(236, 72, 153, .07);

        font-size: 74px;

    }





    /* =========================================================

       CARD

    ========================================================== */

    .mama-card {

        border: 1px solid #e2e8f0;

        border-radius: 12px;

        box-shadow: 0 3px 12px rgba(15, 23, 42, .05);

        overflow: hidden;

        margin-bottom: 18px;

    }

    .mama-card-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        background: #ffffff;

        border-bottom: 1px solid #e2e8f0;

        padding: 13px 16px;

    }

    .mama-card-title {

        display: flex;

        align-items: center;

        gap: 10px;

    }

    .mama-card-icon {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: 34px;

        height: 34px;

        border-radius: 9px;

        background: rgba(236, 72, 153, .10);

        color: #db2777;

        font-size: 14px;

    }

    .mama-card-title h3 {

        margin: 0 0 2px;

        color: #1e293b;

        font-size: 15px;

        font-weight: 700;

        line-height: 1.25;

    }

    .mama-card-title span {

        color: #64748b;

        font-size: 11px;

        line-height: 1.3;

    }

    .mama-card-header-count {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        min-width: 34px;

        height: 28px;

        padding: 0 9px;

        border-radius: 8px;

        background: #f8fafc;

        border: 1px solid #e2e8f0;

        color: #475569;

        font-size: 12px;

        font-weight: 700;

    }





    /* =========================================================

       FORMULÁRIO

    ========================================================== */

    .mama-form-group {

        margin-bottom: 12px;

    }

    .mama-form-group label {

        display: block;

        margin-bottom: 6px;

        color: #334155;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

    }

    .mama-search-group .form-control,

    .mama-search-group .input-group-text {

        height: 39px;

        border-color: #cbd5e1;

        font-size: 12px;

    }

    .mama-search-group .input-group-text {

        background: #f8fafc;

        color: #64748b;

        border-right: 0;

    }

    .mama-search-group .form-control {

        border-left: 0;

        box-shadow: none;

    }

    .mama-search-group .form-control:focus {

        border-color: #db2777;

        box-shadow: 0 0 0 2px rgba(219, 39, 119, .08);

    }

    .mama-help-text {

        display: block;

        margin-top: 5px;

        color: #94a3b8;

        font-size: 11px;

    }





    /* =========================================================

       RESULTADOS DA PESQUISA

    ========================================================== */

    .mama-resultados {

        position: relative;

        z-index: 20;

        margin-top: 6px;

    }

    .mama-resultado-item {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 15px;

        padding: 10px 12px;

        border: 1px solid #e2e8f0;

        border-radius: 8px;

        background: #ffffff;

        margin-bottom: 5px;

        cursor: pointer;

        transition: all .15s ease;

    }

    .mama-resultado-item:hover {

        border-color: #f9a8d4;

        background: #fdf2f8;

        transform: translateX(2px);

    }

    .mama-resultado-paciente {

        display: flex;

        align-items: center;

        min-width: 0;

        gap: 10px;

    }

    .mama-resultado-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 34px;

        height: 34px;

        flex: 0 0 34px;

        border-radius: 8px;

        background: #fce7f3;

        color: #db2777;

    }

    .mama-resultado-info {

        min-width: 0;

    }

    .mama-resultado-nome {

        display: block;

        overflow: hidden;

        color: #1e293b;

        font-size: 12px;

        font-weight: 700;

        text-overflow: ellipsis;

        white-space: nowrap;

    }

    .mama-resultado-detalhes {

        display: block;

        margin-top: 2px;

        color: #64748b;

        font-size: 11px;

    }

    .mama-resultado-selecionar {

        flex: 0 0 auto;

        border-radius: 7px;

        padding: 6px 10px;

        font-size: 11px;

        font-weight: 700;

    }

    .mama-sem-resultado {

        padding: 12px;

        border: 1px dashed #cbd5e1;

        border-radius: 8px;

        background: #f8fafc;

        color: #64748b;

        font-size: 11px;

        text-align: center;

    }





    /* =========================================================

       PACIENTE SELECIONADA

    ========================================================== */

    .mama-paciente-selecionada {

        margin-top: 14px;

        padding: 14px;

        border: 1px solid #fbcfe8;

        border-radius: 10px;

        background: #fdf2f8;

    }

    .mama-paciente-selected-header {

        display: flex;

        align-items: center;

        gap: 9px;

        margin-bottom: 13px;

    }

    .mama-paciente-selected-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 35px;

        height: 35px;

        border-radius: 9px;

        background: #fce7f3;

        color: #db2777;

        font-size: 14px;

    }

    .mama-paciente-selected-header strong {

        display: block;

        color: #1e293b;

        font-size: 12px;

        font-weight: 700;

    }

    .mama-paciente-selected-header span {

        display: block;

        margin-top: 2px;

        color: #64748b;

        font-size: 11px;

    }

    .mama-dado {

        padding: 9px 10px;

        margin-bottom: 8px;

        border-radius: 7px;

        background: #ffffff;

        border: 1px solid #fbcfe8;

    }

    .mama-dado-label {

        display: block;

        margin-bottom: 3px;

        color: #64748b;

        font-size: 10px;

        font-weight: 700;

        text-transform: uppercase;

    }

    .mama-dado strong {

        display: block;

        overflow: hidden;

        color: #1e293b;

        font-size: 12px;

        font-weight: 700;

        text-overflow: ellipsis;

        white-space: nowrap;

    }

    .mama-selected-actions {

        display: flex;

        justify-content: flex-end;

        margin-top: 4px;

    }

    .mama-btn-limpar {

        border-radius: 7px;

        font-size: 11px;

        font-weight: 700;

        padding: 6px 10px;

    }





    /* =========================================================

       FOOTER FORMULÁRIO

    ========================================================== */

    .mama-form-footer {

        display: flex;

        justify-content: flex-end;

        margin-top: 16px;

        padding-top: 13px;

        border-top: 1px solid #e2e8f0;

    }

    .mama-btn-salvar {

        min-width: 190px;

        border: 0;

        border-radius: 8px;

        font-size: 12px;

        font-weight: 700;

        padding: 9px 14px;

    }

    .mama-btn-salvar:disabled {

        cursor: not-allowed;

        opacity: .55;

    }





    /* =========================================================

       TABELA

    ========================================================== */

        .mama-insercao-box {

        margin-top: 14px;

        padding: 14px;

        border: 1px solid #e2e8f0;

        border-radius: 10px;

        background: #f8fafc;

    }

    .mama-insercao-header {

        display: flex;

        align-items: center;

        gap: 9px;

        margin-bottom: 13px;

    }

    .mama-insercao-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 35px;

        height: 35px;

        border-radius: 9px;

        background: #fce7f3;

        color: #db2777;

        font-size: 14px;

        flex: 0 0 35px;

    }

    .mama-insercao-header strong {

        display: block;

        color: #1e293b;

        font-size: 12px;

        font-weight: 700;

    }

    .mama-insercao-header span {

        display: block;

        margin-top: 2px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.35;

    }

    .mama-select,

    .mama-input {

        height: 39px;

        border-color: #cbd5e1;

        font-size: 12px;

        box-shadow: none;

    }

    .mama-select:focus,

    .mama-input:focus {

        border-color: #db2777;

        box-shadow: 0 0 0 2px rgba(219, 39, 119, .08);

    }

    .mama-select {

        cursor: pointer;

    }

    .mama-input[readonly] {

        background: #ffffff;

        color: #475569;

    }

    .mama-unidade-info {

        display: flex;

        align-items: center;

        gap: 4px;

        min-height: 34px;

        padding: 8px 10px;

        margin-top: 2px;

        border-radius: 7px;

        background: #ffffff;

        border: 1px solid #e2e8f0;

        color: #64748b;

        font-size: 11px;

    }

    .mama-unidade-info i {

        color: #db2777;

    }

    .mama-unidade-info strong {

        color: #334155;

        font-weight: 700;

    }

.mama-table {

        font-size: 12px;

    }

    .mama-table thead th {

        padding: 10px 12px;

        background: #f8fafc;

        border-top: 0;

        border-bottom: 1px solid #e2e8f0;

        color: #475569;

        font-size: 11px;

        font-weight: 700;

        white-space: nowrap;

    }

    .mama-table tbody td {

        padding: 10px 12px;

        vertical-align: middle;

        border-top: 1px solid #f1f5f9;

        color: #334155;

    }

    .mama-table tbody tr {

        transition: **background** .15s ease;

    }

    .mama-table tbody tr:hover {

        background: #fdf8fb;

    }

    .mama-row-number {

        display: inline-flex;

        align-items: center;

        justify-content: center;

        width: 27px;

        height: 27px;

        border-radius: 7px;

        background: #f8fafc;

        color: #64748b;

        font-size: 11px;

        font-weight: 700;

    }

    .mama-table-paciente {

        display: flex;

        align-items: center;

        gap: 9px;

        min-width: 220px;

    }

    .mama-table-paciente-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 32px;

        height: 32px;

        flex: 0 0 32px;

        border-radius: 8px;

        background: #fce7f3;

        color: #db2777;

        font-size: 12px;

    }

    .mama-table-paciente strong {

        display: block;

        color: #1e293b;

        font-size: 12px;

        font-weight: 700;

    }

    .mama-table-paciente small {

        display: block;

        margin-top: 2px;

        color: #94a3b8;

        font-size: 10px;

    }

        .mama-table-medico {

        display: flex;

        align-items: center;

        gap: 7px;

        min-width: 190px;

    }

    .mama-table-medico > i {

        color: #db2777;

        font-size: 12px;

    }

    .mama-table-medico strong {

        display: block;

        color: #475569;

        font-size: 11px;

        font-weight: 700;

    }

    .mama-table-medico small {

        display: block;

        margin-top: 1px;

        color: #94a3b8;

        font-size: 9px;

    }

.mama-table-value {

        color: #475569;

        font-size: 11px;

        white-space: nowrap;

    }

    .mama-table-date {

        color: #475569;

        font-size: 11px;

        white-space: nowrap;

    }

    .mama-status-badge {

        display: inline-flex;

        align-items: center;

        padding: 5px 8px;

        border-radius: 20px;

        background: #ecfdf5;

        color: #047857;

        font-size: 10px;

        font-weight: 700;

        white-space: nowrap;

    }





    /* =========================================================

       ESTADO VAZIO

    ========================================================== */

    .mama-empty-state {

        padding: 38px 20px;

        text-align: center;

    }

    .mama-empty-icon {

        display: flex;

        align-items: center;

        justify-content: center;

        width: 52px;

        height: 52px;

        margin: 0 auto 10px;

        border-radius: 12px;

        background: #fdf2f8;

        color: #db2777;

        font-size: 20px;

    }

    .mama-empty-state h4 {

        margin: 0 0 5px;

        color: #334155;

        font-size: 14px;

        font-weight: 700;

    }

    .mama-empty-state p {

        margin: 0;

        color: #94a3b8;

        font-size: 11px;

    }





    /* =========================================================

       RESPONSIVIDADE

    ========================================================== */


    /* =========================================================
       PAGINAÇÃO DA TABELA
    ========================================================== */

    .mama-table-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 10px 12px;
        border-top: 1px solid #e2e8f0;
        background: #ffffff;
    }

    .mama-pagination-info {
        color: #64748b;
        font-size: 11px;
        font-weight: 600;
        white-space: nowrap;
    }

    .mama-pagination-controls {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        gap: 4px;
        flex-wrap: wrap;
    }

    .mama-pagination-pages {
        display: flex;
        align-items: center;
        gap: 3px;
    }

    .mama-pagination-btn,
    .mama-pagination-page {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 30px;
        height: 29px;
        padding: 0 8px;
        border: 1px solid #dbe3ec;
        border-radius: 7px;
        background: #ffffff;
        color: #475569;
        font-size: 11px;
        font-weight: 700;
        line-height: 1;
        cursor: pointer;
        transition: all .15s ease;
    }

    .mama-pagination-btn:hover:not(:disabled),
    .mama-pagination-page:hover {
        border-color: #db2777;
        background: #fdf2f8;
        color: #db2777;
    }

    .mama-pagination-btn:disabled {
        cursor: not-allowed;
        opacity: .45;
    }

    .mama-pagination-page.active {
        border-color: #db2777;
        background: #db2777;
        color: #ffffff;
    }

    .mama-pagination-ellipsis {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 24px;
        height: 29px;
        color: #94a3b8;
        font-size: 11px;
        font-weight: 700;
    }

    @media (max-width: 767.98px) {

        .mama-regulacao-header {

            align-items: flex-start;

            flex-direction: column;

        }

        .mama-regulacao-actions {

            width: 100%;

        }

        .mama-btn-voltar {

            width: 100%;

        }

        .mama-card-header {

            align-items: flex-start;

        }

        .mama-card-header-count {

            flex: 0 0 auto;

        }

        .mama-form-footer {

            display: block;

        }

        .mama-btn-salvar {

            width: 100%;

        }

        .mama-resultado-item {

            align-items: flex-start;

            flex-direction: column;

        }

        .mama-resultado-selecionar {

            width: 100%;

        }

        .mama-paciente-dados {

            margin-top: 2px;

        }

        .mama-table-pagination {

            align-items: flex-start;
            flex-direction: column;
        }

        .mama-pagination-info {

            white-space: normal;
        }

        .mama-pagination-controls {

            width: 100%;
            justify-content: center;
        }

    }

</style>

@stop





@section('js')

{{-- SweetAlert2 - padrão de alertas e confirmações do SIS20 --}}

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).ready(function () {

    let buscaTimeout = null;





    // =========================================================

    // ELEMENTOS

    // =========================================================

    const $busca = $('#buscaPaciente');

    const $resultados = $('#resultadoBuscaPaciente');

    const $idPaciente = $('#idpaciente');

    const $selecionada = $('#pacienteSelecionada');

    const $btnInserir = $('#btnInserirPaciente');





    // =========================================================

    // LIMPA PACIENTE

    // =========================================================

    function limparPaciente() {

        $idPaciente.val('');

        $('#pacienteNome').text('-');

        $('#pacienteCns').text('-');

        $('#pacienteCpf').text('-');

        $('#pacienteNascimento').text('-');

        $selecionada.addClass('d-none');

        $btnInserir.prop('disabled', true);

    }





    // =========================================================

    // FORMATA DATA

    // =========================================================

    function formatarData(data) {

        if (!data) {

            return '-';

        }

        const partes = String(data).split('-');

        if (partes.length !== 3) {

            return data;

        }

        return partes[2] + '/' + partes[1] + '/' + partes[0];

    }





    // =========================================================

    // FORMATA CPF

    // =========================================================

    function formatarCpf(cpf) {

        if (!cpf) {

            return '-';

        }

        const numero = String(cpf).replace(/\D/g, '');

        if (numero.length !== 11) {

            return cpf;

        }

        return numero.substring(0, 3)

            + '.' + numero.substring(3, 6)

            + '.' + numero.substring(6, 9)

            + '-' + numero.substring(9, 11);

    }





    // =========================================================

    // FORMATA CNS

    // =========================================================

    function formatarCns(cns) {

        if (!cns) {

            return '-';

        }

        const numero = String(cns).replace(/\D/g, '');

        if (numero.length !== 15) {

            return cns;

        }

        return numero.substring(0, 3)

            + ' '

            + numero.substring(3, 7)

            + ' '

            + numero.substring(7, 11)

            + ' '

            + numero.substring(11, 15);

    }





    // =========================================================

    // SELECIONAR PACIENTE

    // =========================================================

    function selecionarPaciente(paciente) {

        $idPaciente.val(paciente.idpaciente);

        $('#pacienteNome').text(

            paciente.paciente || '-'

        );

        $('#pacienteCns').text(

            formatarCns(paciente.cartaosus)

        );

        $('#pacienteCpf').text(

            formatarCpf(paciente.cpf)

        );

        $('#pacienteNascimento').text(

            formatarData(paciente.datanascimento)

        );

        $busca.val(

            paciente.paciente || ''

        );

        $resultados.empty();

        $selecionada.removeClass('d-none');

        atualizarEstadoBotaoInserir();

    }





    // =========================================================

    // ESTADO DO BOTÃO DE INSERÇÃO

    // =========================================================

    function atualizarEstadoBotaoInserir() {

        const pacienteSelecionada = $.trim(

            $idPaciente.val()

        ) !== '';

        const medicoSelecionado = $.trim(

            $('#id_colab_medico_solicitante').val()

        ) !== '';

        $btnInserir.prop(

            'disabled',

            !(pacienteSelecionada && medicoSelecionado)

        );

    }

    $('#id_colab_medico_solicitante').on('change', function () {

        atualizarEstadoBotaoInserir();

    });

    // =========================================================

    // PESQUISA DE PACIENTE

    // =========================================================

    $busca.on('input', function () {

        const termo = $.trim($(this).val());

        clearTimeout(buscaTimeout);

        if (termo.length < 2) {

            $resultados.empty();

            return;

        }

        buscaTimeout = setTimeout(function () {

            $resultados.html(

                '<div class="mama-sem-resultado">' +

                    '<i class="fas fa-spinner fa-spin mr-1"></i>' +

                    'Pesquisando paciente...' +

                '</div>'

            );

            $.ajax({

                url: '{{ route('protocolos.mama.buscar-paciente') }}',

                type: 'GET',

                data: {

                    term: termo

                },

                dataType: 'json',

                success: function (pacientes) {

                    $resultados.empty();

                    if (!pacientes || pacientes.length === 0) {

                        $resultados.html(

                            '<div class="mama-sem-resultado">' +

                                '<i class="fas fa-user-slash mr-1"></i>' +

                                'Nenhuma paciente encontrada.' +

                            '</div>'

                        );

                        return;

                    }





                    $.each(pacientes, function (index, paciente) {

                        const nome = paciente.paciente || '-';

                        const cns = formatarCns(

                            paciente.cartaosus

                        );

                        const cpf = formatarCpf(

                            paciente.cpf

                        );

                        const nascimento = formatarData(

                            paciente.datanascimento

                        );





                        const $item = $(

                            '<div class="mama-resultado-item">' +

                                '<div class="mama-resultado-paciente">' +

                                    '<div class="mama-resultado-icon">' +

                                        '<i class="fas fa-user"></i>' +

                                    '</div>' +

                                    '<div class="mama-resultado-info">' +

                                        '<span class="mama-resultado-nome"></span>' +

                                        '<span class="mama-resultado-detalhes"></span>' +

                                    '</div>' +

                                '</div>' +

                                '<button ' +

                                    'type="button" ' +

                                    'class="btn btn-primary mama-resultado-selecionar">' +

                                    '<i class="fas fa-check mr-1"></i>' +

                                    'Selecionar' +

                                '</button>' +

                            '</div>'

                        );





                        $item.find('.mama-resultado-nome')

                            .text(nome);

                        $item.find('.mama-resultado-detalhes')

                            .text(

                                'CNS: ' + cns +

                                '  •  CPF: ' + cpf +

                                '  •  Nascimento: ' + nascimento

                            );





                        $item.on('click', function () {

                            selecionarPaciente(paciente);

                        });





                        $resultados.append($item);

                    });

                },

                error: function () {

                    $resultados.html(

                        '<div class="mama-sem-resultado">' +

                            '<i class="fas fa-exclamation-triangle mr-1"></i>' +

                            'Não foi possível realizar a pesquisa. Tente novamente.' +

                        '</div>'

                    );

                }

            });

        }, 350);

    });





    // =========================================================

    // TROCAR PACIENTE

    // =========================================================

    $('#btnLimparPaciente').on('click', function () {

        limparPaciente();

        $busca

            .val('')

            .focus();

        $resultados.empty();

    });





    // =========================================================

    // VALIDAÇÃO ANTES DE ENVIAR

    // =========================================================

    $('#formInserirMama').on('submit', function (event) {

        event.preventDefault();

        const form = this;

        const idPaciente = $.trim(

            $idPaciente.val()

        );

        const $medico = $('#id_colab_medico_solicitante');

        const idMedico = $.trim(

            $medico.val()

        );

        if (!idPaciente) {

            Swal.fire({

                icon: 'warning',

                title: 'Paciente não selecionada',

                text: 'Selecione uma paciente antes de inserir no protocolo.',

                confirmButtonText: 'Entendi'

            });

            return false;

        }

        if (!idMedico) {

            Swal.fire({

                icon: 'warning',

                title: 'Médico solicitante não selecionado',

                text: 'Selecione o médico solicitante antes de inserir a paciente no protocolo.',

                confirmButtonText: 'Entendi'

            });

            $medico.focus();

            return false;

        }

        const nomePaciente = $.trim(

            $('#pacienteNome').text()

        ) || '-';

        const nomeMedico = $medico.find('option:selected').data('nome')

            || $medico.find('option:selected').text().trim()

            || '-';

        const especialidadeMedico = $medico.find('option:selected').data('especialidade')

            || '';

        const dataInsercao = $.trim(

            $('#dataInsercao').val()

        );

        if (!dataInsercao) {

            Swal.fire({

                icon: 'warning',

                title: 'Data de inserção não informada',

                text: 'Escolha a data de inserção da paciente.',

                confirmButtonText: 'Entendi'

            });

            $('#dataInsercao').focus();

            return false;

        }

        const hoje = new Date();

        const dataSelecionada = new Date(dataInsercao + 'T00:00:00');

        hoje.setHours(0, 0, 0, 0);

        if (dataSelecionada > hoje) {

            Swal.fire({

                icon: 'warning',

                title: 'Data inválida',

                text: 'A data de inserção não pode ser futura.',

                confirmButtonText: 'Entendi'

            });

            $('#dataInsercao').focus();

            return false;

        }

        const partesData = dataInsercao.split('-');

        const dataInsercaoFormatada = partesData.length === 3

            ? partesData[2] + '/' + partesData[1] + '/' + partesData[0]

            : dataInsercao;

        const nomeUnidade = @json($nomeUnidadeInsercao);

        const nomeUsuario = @json($nomeUsuarioInsercao);

        const mensagemMedico = especialidadeMedico

            ? nomeMedico + ' — ' + especialidadeMedico

            : nomeMedico;

        Swal.fire({

            icon: 'question',

            title: 'Confirmar inserção?',

            html:

                '<div style="text-align:left;font-size:12px;line-height:1.55;">'

                + '<div><strong>Paciente:</strong> ' + $('<div>').text(nomePaciente).html() + '</div>'

                + '<div><strong>Médico solicitante:</strong> ' + $('<div>').text(mensagemMedico).html() + '</div>'

                + '<div><strong>Unidade:</strong> ' + $('<div>').text(nomeUnidade).html() + '</div>'

                + '<div><strong>Data de inserção:</strong> ' + $('<div>').text(dataInsercaoFormatada).html() + '</div>'

                + '<div><strong>Inserido por:</strong> ' + $('<div>').text(nomeUsuario).html() + '</div>'

                + '</div>',

            showCancelButton: true,

            confirmButtonText: '<i class="fas fa-check mr-1"></i> Confirmar inserção',

            cancelButtonText: 'Cancelar',

            reverseButtons: true,

            focusCancel: true

        }).then(function (result) {

            if (!result.isConfirmed) {

                return;

            }

            $btnInserir.prop('disabled', true);

            $btnInserir.html(

                '<i class="fas fa-spinner fa-spin mr-1"></i>' +

                ' Inserindo...'

            );

            form.submit();

        });

        return false;

    });




    // =========================================================
    // PAGINAÇÃO DA TABELA DE PACIENTES
    // =========================================================

    const $mamaTabela = $('#mamaTabelaRegulacao');
    const $mamaPagination = $('#mamaTablePagination');

    if ($mamaTabela.length && $mamaPagination.length) {

        const $mamaRows = $mamaTabela.find('tbody tr');
        const mamaRowsPerPage = 10;
        const mamaTotalRows = $mamaRows.length;
        const mamaTotalPages = Math.ceil(mamaTotalRows / mamaRowsPerPage);
        let mamaCurrentPage = 1;

        function renderMamaPagination() {

            // A paginação permanece visível mesmo quando houver até 10 registros,
            // para manter o padrão visual da tabela.
            $mamaPagination.show();

            const inicio = (mamaCurrentPage - 1) * mamaRowsPerPage;
            const fim = inicio + mamaRowsPerPage;

            $mamaRows.hide();
            $mamaRows.slice(inicio, fim).show();

            const primeiroRegistro = inicio + 1;
            const ultimoRegistro = Math.min(fim, mamaTotalRows);

            $('#mamaPaginationInfo').text(
                'Mostrando ' +
                primeiroRegistro +
                '–' +
                ultimoRegistro +
                ' de ' +
                mamaTotalRows +
                ' pacientes'
            );

            $('#mamaPaginationAnterior')
                .prop('disabled', mamaCurrentPage === 1);

            $('#mamaPaginationProximo')
                .prop('disabled', mamaCurrentPage === mamaTotalPages);

            const $pages = $('#mamaPaginationPages');
            $pages.empty();

            function adicionarPagina(numero) {

                const $botao = $('<button>', {
                    type: 'button',
                    class: 'mama-pagination-page',
                    text: numero
                });

                if (numero === mamaCurrentPage) {
                    $botao.addClass('active');
                    $botao.attr('aria-current', 'page');
                }

                $botao.on('click', function () {
                    mamaCurrentPage = numero;
                    renderMamaPagination();
                });

                $pages.append($botao);
            }

            if (mamaTotalPages <= 7) {

                for (let pagina = 1; pagina <= mamaTotalPages; pagina++) {
                    adicionarPagina(pagina);
                }

            } else {

                adicionarPagina(1);

                if (mamaCurrentPage > 4) {
                    $pages.append(
                        $('<span>', {
                            class: 'mama-pagination-ellipsis',
                            text: '...'
                        })
                    );
                }

                const inicioPaginas = Math.max(2, mamaCurrentPage - 2);
                const fimPaginas = Math.min(
                    mamaTotalPages - 1,
                    mamaCurrentPage + 2
                );

                for (
                    let pagina = inicioPaginas;
                    pagina <= fimPaginas;
                    pagina++
                ) {
                    adicionarPagina(pagina);
                }

                if (mamaCurrentPage < mamaTotalPages - 3) {
                    $pages.append(
                        $('<span>', {
                            class: 'mama-pagination-ellipsis',
                            text: '...'
                        })
                    );
                }

                adicionarPagina(mamaTotalPages);
            }
        }

        $('#mamaPaginationAnterior').on('click', function () {
            if (mamaCurrentPage > 1) {
                mamaCurrentPage--;
                renderMamaPagination();
            }
        });

        $('#mamaPaginationProximo').on('click', function () {
            if (mamaCurrentPage < mamaTotalPages) {
                mamaCurrentPage++;
                renderMamaPagination();
            }
        });

        renderMamaPagination();
    }


    // SWEETALERT PARA MENSAGENS DO LARAVEL

    // =========================================================

    @if(session('success'))

        if (typeof Swal !== 'undefined') {

            Swal.fire({

                icon: 'success',

                title: 'Sucesso',

                text: @json(session('success')),

                confirmButtonText: 'OK'

            });

        }

    @endif





    @if(session('error'))

        if (typeof Swal !== 'undefined') {

            Swal.fire({

                icon: 'error',

                title: 'Atenção',

                text: @json(session('error')),

                confirmButtonText: 'OK'

            });

        }

    @endif

});

</script>

@stop