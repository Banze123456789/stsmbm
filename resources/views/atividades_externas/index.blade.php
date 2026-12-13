@extends('adminlte::page')

@section('title', 'Atividades Externas')

@section('content_header')

    <div class="page-header-custom">

        <div class="page-title-wrapper">
            <div class="page-title-icon">  
                <i class="fas fa-external-link-alt"></i>
            </div>

            <div>
                <h1>Atividades Externas</h1>
                <p>Registros de atividades externas realizadas pelos colaboradores.</p>
            </div>
        </div>

        <a href="{{ route('atividades_externas.create') }}"
           class="btn btn-primary btn-nova-atividade">
            <i class="fas fa-plus mr-1"></i> 
            Nova Atividade
        </a>

    </div>

@stop


@section('content')

    {{-- MENSAGEM DE SUCESSO --}}
    @if(session('success'))

        <div class="alert alert-success alert-dismissible fade show custom-alert">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>

    @endif


    {{-- MENSAGEM DE ERRO --}}
    @if(session('error'))

        <div class="alert alert-danger alert-dismissible fade show custom-alert">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>

    @endif


    {{-- ERROS DE VALIDAÇÃO --}}
    @if($errors->any())

        <div class="alert alert-danger custom-alert">

            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Verifique os seguintes erros:
            </strong>

            <ul class="mb-0 mt-2">

                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- AVISO --}}
    <div class="alert custom-warning">

        <div class="warning-icon">
            <i class="fas fa-info"></i>
        </div>

        <div class="warning-text">

            <strong>Atenção:</strong>
            as atividades externas poderão ser editadas
            @if((int) $configuracao->dias_edicao === 0)
                <strong>somente na data da atividade</strong>
            @else
                por até <strong>{{ $configuracao->dias_edicao }} {{ (int) $configuracao->dias_edicao === 1 ? 'dia útil' : 'dias úteis' }} após a data da atividade</strong>
            @endif
            e excluídas
            @if((int) $configuracao->dias_exclusao === 0)
                <strong>somente na data da atividade</strong>.
            @else
                por até <strong>{{ $configuracao->dias_exclusao }} {{ (int) $configuracao->dias_exclusao === 1 ? 'dia útil' : 'dias úteis' }} após a data da atividade</strong>.
            @endif
            Datas futuras e a data de hoje também podem ser editadas ou excluídas.
            Sábados, domingos e feriados não são contabilizados.

        </div>

    </div>


    {{-- CARD PRINCIPAL --}}
    <div class="card card-primary card-outline atividades-card">

        {{-- CABEÇALHO --}}
        <div class="card-header atividades-card-header">

            <div class="atividades-card-title">

                <div class="list-icon">
                    <i class="fas fa-list"></i>
                </div>

                <div>
                    <h3 class="card-title">
                        Atividades registradas
                    </h3>

                    <small>
                        Registros de atividades externas
                    </small>
                </div>

            </div>

        </div>


        <div class="card-body atividades-card-body">

            <div class="table-responsive">

                <table id="tabelaAtividadesExternas"
                       class="table table-bordered table-hover table-striped atividades-table">

                    <thead>

                        <tr>

                            <th class="col-data">
                                Data
                            </th>

                            <th>
                                Atividade
                            </th>

                            <th class="col-descricao">
                                Descrição da atividade
                            </th>

                            <th>
                                Instituição
                            </th>

                            <th>
                                Período
                            </th>

                            <th>
                                Horário
                            </th>

                            <th class="col-participantes">
                                Participantes
                            </th>

                            <th class="col-acoes">
                                Ações
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($atividades as $atividade)

                            <tr>

                                {{-- DATA --}}
                                <td class="data-cell">

                                    @if($atividade->data)

                                        <div class="date-box">

                                            <span class="date-day">
                                                {{ $atividade->data->format('d') }}
                                            </span>

                                            <span class="date-month">
                                                {{ [
    1 => 'JAN', 2 => 'FEV', 3 => 'MAR', 4 => 'ABR',
    5 => 'MAI', 6 => 'JUN', 7 => 'JUL', 8 => 'AGO',
    9 => 'SET', 10 => 'OUT', 11 => 'NOV', 12 => 'DEZ'
][$atividade->data->month] }}
                                            </span>

                                            <span class="date-year">
                                                {{ $atividade->data->format('Y') }}
                                            </span>

                                        </div>

                                    @endif

                                </td>


                                {{-- ATIVIDADE --}}
                                <td class="activity-cell">

                                    <strong class="activity-name">
                                        {{ $atividade->tipo_atividade }}
                                    </strong>

                                </td>


                                {{-- DESCRIÇÃO DA ATIVIDADE --}}
                                <td class="description-cell">
                                    @if($atividade->descricao_atividade)
                                        {{ $atividade->descricao_atividade }}
                                    @else
                                        <span class="text-muted">Não informada</span>
                                    @endif
                                </td>


                                {{-- INSTITUIÇÃO --}}
                                <td class="institution-cell">

                                    @if($atividade->instituicao_responsavel === 'Outros')

                                        {{ $atividade->outra_instituicao ?? 'Outros' }}

                                    @else

                                        {{ $atividade->instituicao_responsavel }}

                                    @endif

                                </td>


                                {{-- PERÍODO --}}
                                <td>

                                    @php
                                        $periodo = mb_strtolower(trim($atividade->periodo ?? ''));
                                    @endphp

                                    @if($periodo === 'manhã' || $periodo === 'manha')

                                        <span class="period-badge period-manha">
                                            <i class="fas fa-sun"></i>
                                            Manhã
                                        </span>

                                    @elseif($periodo === 'tarde')

                                        <span class="period-badge period-tarde">
                                            <i class="fas fa-sun"></i>
                                            Tarde
                                        </span>

                                    @elseif($periodo === 'integral')

                                        <span class="period-badge period-integral">
                                            <i class="fas fa-moon"></i>
                                            Integral
                                        </span>

                                    @else

                                        <span class="period-badge period-default">
                                            {{ $atividade->periodo }}
                                        </span>

                                    @endif

                                </td>


                                {{-- HORÁRIO --}}
                                <td class="schedule-cell">

                                    <span class="schedule-badge">

                                        <i class="far fa-clock mr-1"></i>

                                        {{ \Carbon\Carbon::parse($atividade->hora_inicio)->format('H:i') }}

                                        -

                                        {{ \Carbon\Carbon::parse($atividade->hora_fim)->format('H:i') }}

                                    </span>


                                    @if($atividade->contabiliza_deslocamento)

                                        <div class="displacement">

                                            <i class="fas fa-car mr-1"></i>

                                            Com deslocamento

                                        </div>

                                    @endif

                                </td>


                                {{-- PARTICIPANTES --}}
                                <td class="participants-cell">

                                    @if($atividade->participantes->count())

                                        <span class="participants-badge">

                                            {{ $atividade->participantes->count() }}

                                            {{ $atividade->participantes->count() == 1
                                                ? 'participante'
                                                : 'participantes'
                                            }}

                                        </span>


                                        <div class="participants-list">

                                            @foreach($atividade->participantes as $participante)

                                                <div class="participant-item">

                                                    <div class="participant-name">

                                                        <i class="fas fa-user"></i>

                                                        <span>
                                                            {{ $participante->colaborador->nome ?? 'Colaborador não encontrado' }}
                                                        </span>

                                                    </div>


                                                    @if($participante->colaborador)

                                                        <div class="participant-detail">

                                                            <strong>CBO:</strong>
                                                            {{ $participante->colaborador->cbo_descricao ?? 'Não informado' }}

                                                        </div>


                                                        <div class="participant-detail">

                                                            <strong>Função:</strong>
                                                            {{ $participante->colaborador->funcao_descricao ?? 'Não informada' }}

                                                        </div>

                                                    @endif

                                                </div>

                                            @endforeach

                                        </div>

                                    @else

                                        <span class="no-participant">
                                            Nenhum participante
                                        </span>

                                    @endif

                                </td>


                                {{-- AÇÕES --}}
                                <td class="actions-cell">

                                    <div class="action-buttons">

                                        {{-- VISUALIZAR --}}
                                        <a href="{{ route('atividades_externas.show', $atividade->id) }}"
                                           class="action-btn action-view"
                                           title="Visualizar">

                                            <i class="fas fa-eye"></i>

                                        </a>


                                        {{-- EDITAR --}}
                                        <a href="{{ route('atividades_externas.edit', $atividade->id) }}"
                                           class="action-btn action-edit {{ !$atividade->pode_editar ? 'disabled' : '' }}"
                                           title="{{ $atividade->pode_editar ? 'Editar' : 'Prazo para editar encerrado' }}"
                                           @if(!$atividade->pode_editar)
                                               aria-disabled="true"
                                               tabindex="-1"
                                               style="opacity: 0.45; pointer-events: none; cursor: not-allowed;"
                                           @endif>

                                            <i class="fas fa-edit"></i>

                                        </a>


                                        {{-- EXCLUIR --}}
                                        <button type="button"
                                                class="action-btn action-delete btn-excluir"
                                                data-id="{{ $atividade->id }}"
                                                title="{{ $atividade->pode_excluir ? 'Excluir' : 'Prazo para excluir encerrado' }}"
                                                {{ !$atividade->pode_excluir ? 'disabled' : '' }}>

                                            <i class="fas fa-trash"></i>

                                        </button>

                                    </div>


                                    {{-- FORMULÁRIO DE EXCLUSÃO --}}
                                    <form id="form-excluir-{{ $atividade->id }}"
                                          action="{{ route('atividades_externas.destroy', $atividade->id) }}"
                                          method="POST"
                                          class="d-none">

                                        @csrf

                                        @method('DELETE')

                                    </form>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="8"
                                    class="empty-state">

                                    <i class="fas fa-info-circle"></i>

                                    <p>
                                        Nenhuma atividade externa registrada.
                                    </p>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop


@section('css')

<style>

/* =========================================================
   PÁGINA
   ========================================================= */

.content-wrapper {
    background: #f4f6f9 !important;
}

.content-header {
    padding-bottom: 8px !important;
}


/* =========================================================
   CABEÇALHO
   ========================================================= */

.page-header-custom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 12px;
}

.page-title-wrapper {
    display: flex;
    align-items: center;
    gap: 14px;
}

.page-title-icon {
    width: 46px;
    height: 46px;
    border-radius: 10px;
    background: #eaf3ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.page-title-wrapper h1 {
    margin: 0;
    color: #172b4d;
    font-size: 29px;
    font-weight: 600;
    line-height: 1.15;
}

.page-title-wrapper p {
    margin: 4px 0 0;
    color: #6c757d;
    font-size: 13px;
}

.btn-nova-atividade {
    border-radius: 6px;
    padding: 10px 18px;
    font-weight: 500;
    box-shadow: 0 2px 5px rgba(0, 123, 255, .15);
}


/* =========================================================
   ALERTAS
   ========================================================= */

.custom-alert {
    border-radius: 7px;
    border: 0;
    box-shadow: 0 1px 3px rgba(0,0,0,.05);
}


/* =========================================================
   AVISO PRINCIPAL
   ========================================================= */

.custom-warning {
    display: flex;
    align-items: center;
    gap: 12px;
    background: #dff5fb;
    border: 1px solid #b9e8f2;
    color: #087990;
    border-radius: 6px;
    padding: 12px 15px;
    margin-bottom: 15px;
    font-size: 13px;
    line-height: 1.5;
}

.custom-warning .warning-icon {
    flex: 0 0 27px;
    width: 27px;
    height: 27px;
    border-radius: 50%;
    background: #17a2b8;
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
}

.custom-warning .warning-text {
    flex: 1;
}


/* =========================================================
   CARD
   ========================================================= */

.atividades-card {
    border-radius: 7px;
    border-top: 3px solid #007bff !important;
    box-shadow: 0 2px 8px rgba(0,0,0,.07);
    overflow: hidden;
}

.atividades-card-header {
    background: #fff;
    padding: 12px 16px;
    border-bottom: 1px solid #e6e9ed;
}

.atividades-card-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.list-icon {
    width: 31px;
    height: 31px;
    border-radius: 7px;
    background: #eef6ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 14px;
}

.atividades-card-title .card-title {
    display: block;
    margin: 0;
    color: #172b4d;
    font-size: 16px;
    font-weight: 600;
}

.atividades-card-title small {
    display: block;
    color: #8a94a6;
    margin-top: 2px;
    font-size: 11px;
}

.atividades-card-body {
    padding: 0 !important;
}


/* =========================================================
   TABELA
   ========================================================= */

.atividades-table {
    margin: 0 !important;
    border: 0 !important;
    color: #243b53;
    font-size: 13px;
}

.atividades-table thead th {
    background: #f7f9fb !important;
    color: #243b53;
    border-top: 0 !important;
    border-bottom: 1px solid #dce2e8 !important;
    border-left: 1px solid #e2e7ec !important;
    padding: 13px 12px;
    font-size: 12px;
    font-weight: 700;
    vertical-align: middle;
    white-space: nowrap;
}

.atividades-table thead th:first-child {
    border-left: 0 !important;
}

.atividades-table tbody td {
    padding: 12px;
    vertical-align: middle;
    border-color: #e1e6eb !important;
}

.atividades-table tbody tr {
    transition: background-color .15s ease;
}

.atividades-table tbody tr:hover {
    background-color: #f8fbff !important;
}

.atividades-table tbody tr:nth-of-type(even) {
    background-color: #fbfcfd;
}


/* =========================================================
   COLUNAS
   ========================================================= */

.col-data {
    width: 90px !important;
    min-width: 90px;
}

.col-participantes {
    min-width: 330px;
}

.col-acoes {
    width: 120px !important;
    min-width: 120px;
}


/* =========================================================
   DATA
   ========================================================= */

.data-cell {
    text-align: center;
}

.date-box {
    width: 68px;
    min-height: 66px;
    margin: 0 auto;
    border-radius: 6px;
    background: #edf6ff;
    border: 1px solid #d8eaff;
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    line-height: 1;
}

.date-day {
    color: #102a43;
    font-size: 22px;
    font-weight: 700;
}

.date-month {
    color: #007bff;
    font-size: 10px;
    font-weight: 700;
    margin-top: 5px;
}

.date-year {
    color: #4285c5;
    font-size: 10px;
    margin-top: 4px;
}


/* =========================================================
   ATIVIDADE
   ========================================================= */

.activity-name {
    display: block;
    color: #172b4d;
    font-size: 13px;
    font-weight: 700;
}

.activity-description {
    margin-top: 5px;
    color: #7b8794;
    font-size: 11px;
    line-height: 1.4;
}

.col-descricao {
    min-width: 240px;
    width: 260px;
}

.description-cell {
    min-width: 240px;
    max-width: 320px;
    color: #52606d;
    font-size: 12px;
    line-height: 1.45;
    white-space: normal;
    overflow-wrap: anywhere;
}


/* =========================================================
   INSTITUIÇÃO
   ========================================================= */

.institution-cell {
    color: #334e68;
    font-weight: 500;
}


/* =========================================================
   PERÍODO
   ========================================================= */

.period-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    border-radius: 5px;
    padding: 6px 9px;
    font-size: 11px;
    font-weight: 600;
    white-space: nowrap;
}

.period-manha {
    background: #e6f7ec;
    color: #18794e;
}

.period-tarde {
    background: #fff1d6;
    color: #9a6700;
}

.period-integral {
    background: #eee7ff;
    color: #5b35a8;
}

.period-default {
    background: #edf0f2;
    color: #52606d;
}


/* =========================================================
   HORÁRIO
   ========================================================= */

.schedule-cell {
    min-width: 150px;
}

.schedule-badge {
    display: inline-flex;
    align-items: center;
    background: #18a6bd;
    color: #fff;
    padding: 6px 9px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.displacement {
    margin-top: 7px;
    color: #1c9b50;
    font-size: 11px;
    font-weight: 500;
}


/* =========================================================
   PARTICIPANTES
   ========================================================= */

.participants-cell {
    min-width: 330px;
}

.participants-badge {
    display: inline-block;
    background: #687785;
    color: #fff;
    padding: 4px 7px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 700;
    margin-bottom: 7px;
}

.participants-list {
    display: flex;
    flex-direction: column;
    gap: 7px;
}

.participant-item {
    padding-bottom: 5px;
}

.participant-item + .participant-item {
    border-top: 1px solid #edf0f2;
    padding-top: 7px;
}

.participant-name {
    display: flex;
    align-items: flex-start;
    gap: 6px;
    color: #334e68;
    font-size: 12px;
    line-height: 1.35;
}

.participant-name i {
    color: #7b8794;
    font-size: 11px;
    margin-top: 2px;
}

.participant-detail {
    margin-left: 17px;
    margin-top: 2px;
    color: #7b8794;
    font-size: 10px;
    line-height: 1.35;
}

.participant-detail strong {
    color: #52606d;
    font-weight: 700;
}

.no-participant {
    color: #9aa5b1;
    font-size: 11px;
}


/* =========================================================
   AÇÕES
   ========================================================= */

.actions-cell {
    text-align: center;
    white-space: nowrap;
}

.action-buttons {
    display: inline-flex;
    align-items: center;
    gap: 4px;
}

.action-btn {
    width: 35px;
    height: 35px;
    border: 0;
    border-radius: 4px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    color: #fff !important;
    text-decoration: none !important;
    font-size: 13px;
    transition: all .15s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 5px rgba(0,0,0,.15);
}

.action-view {
    background: #17a2b8;
}

.action-edit {
    background: #ffc107;
    color: #212529 !important;
}

.action-delete {
    background: #dc3545;
}

.action-delete:disabled {
    opacity: .45;
    cursor: not-allowed;
    transform: none;
    box-shadow: none;
}


/* =========================================================
   ESTADO VAZIO
   ========================================================= */

.empty-state {
    padding: 45px 20px !important;
    text-align: center;
    color: #8a94a6;
}

.empty-state i {
    display: block;
    font-size: 34px;
    margin-bottom: 10px;
}

.empty-state p {
    margin: 0;
    font-size: 13px;
}


/* =========================================================
   DATATABLES
   ========================================================= */

.dataTables_wrapper {
    padding: 0 !important;
}

.dataTables_wrapper .row:first-child {
    padding: 14px 14px 10px;
    margin: 0;
    align-items: center;
}

.dataTables_wrapper .row:last-child {
    padding: 10px 14px 14px;
    margin: 0;
    align-items: center;
}

.dataTables_length label,
.dataTables_filter label {
    color: #52606d;
    font-size: 12px;
    font-weight: 500;
    margin-bottom: 0;
}

.dataTables_length select {
    min-width: 55px;
    height: 32px;
    margin: 0 5px;
    border: 1px solid #cbd2d9;
    border-radius: 4px;
    color: #334e68;
    font-size: 12px;
}

.dataTables_filter input {
    height: 34px;
    min-width: 175px;
    margin-left: 7px !important;
    border: 1px solid #cbd2d9;
    border-radius: 5px;
    padding: 6px 10px;
    font-size: 12px;
    outline: none;
}

.dataTables_filter input:focus {
    border-color: #80bdff;
    box-shadow: 0 0 0 .1rem rgba(0,123,255,.12);
}

.dataTables_info {
    color: #6c757d !important;
    font-size: 12px;
    padding-top: 7px !important;
}

.dataTables_paginate {
    padding-top: 0 !important;
}

.dataTables_paginate .paginate_button {
    border-radius: 4px !important;
    margin: 0 2px;
    font-size: 12px !important;
}

.dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    border-color: #007bff !important;
    color: #fff !important;
}

.dataTables_paginate .paginate_button:hover {
    background: #eaf3ff !important;
    border-color: #cce1ff !important;
    color: #007bff !important;
}


/* =========================================================
   RESPONSIVIDADE
   ========================================================= */

@media (max-width: 992px) {

    .page-title-wrapper h1 {
        font-size: 24px;
    }

    .participants-cell {
        min-width: 280px;
    }

    .col-participantes {
        min-width: 280px;
    }

}


@media (max-width: 768px) {

    .page-header-custom {
        align-items: flex-start;
        flex-direction: column;
    }

    .btn-nova-atividade {
        width: 100%;
        text-align: center;
    }

    .page-title-wrapper h1 {
        font-size: 22px;
    }

    .page-title-wrapper p {
        font-size: 12px;
    }

    .custom-warning {
        align-items: flex-start;
    }

    .atividades-card-title small {
        display: none;
    }

    .dataTables_wrapper .row:first-child {
        padding: 10px;
    }

    .dataTables_wrapper .row:last-child {
        padding: 10px;
    }

    .dataTables_filter {
        margin-top: 8px;
    }

    .dataTables_filter input {
        width: 100%;
        margin-left: 0 !important;
    }

}


@media (max-width: 576px) {

    .page-title-wrapper {
        gap: 10px;
    }

    .page-title-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }

    .page-title-wrapper h1 {
        font-size: 20px;
    }

    .custom-warning {
        font-size: 12px;
    }

    .atividades-card {
        margin-left: -5px;
        margin-right: -5px;
    }

}

</style>

@stop


@section('js')

    {{-- SweetAlert2 --}}
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>

        $(document).ready(function () {

            /*
             * DataTable
             */
            $('#tabelaAtividadesExternas').DataTable({

                responsive: true,

                autoWidth: false,

                language: {
                    url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                },

                order: [
                    [0, 'desc']
                ],

                pageLength: 10

            });


            /*
             * EXCLUSÃO DA ATIVIDADE
             */
            $(document).on('click', '.btn-excluir', function (e) {

                e.preventDefault();

                const id = $(this).data('id');

                const formulario = document.getElementById(
                    'form-excluir-' + id
                );

                if (!formulario) {
                    return;
                }

                Swal.fire({

                    title: 'Excluir atividade?',

                    text: 'A atividade será excluída logicamente e não aparecerá mais na listagem.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonText: 'Sim, excluir',

                    cancelButtonText: 'Cancelar',

                    reverseButtons: true

                }).then(function (result) {

                    if (result.isConfirmed) {

                        formulario.submit();

                    } 
 
                });

            });

        });

    </script>

@stop