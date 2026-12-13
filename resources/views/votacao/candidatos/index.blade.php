@extends('adminlte::page')

@section('title', 'Candidatos')

@section('content_header')

<div class="candidatos-header">

    <div class="candidatos-header-main">

        <div class="candidatos-header-icon">
            <i class="fas fa-users"></i>
        </div>

        <div>
            <h1>Candidatos do Evento</h1>

            <div class="candidatos-header-subtitle">
                Gerenciamento dos candidatos
            </div>
        </div>

    </div>

</div>

@stop


@section('content')

<div class="candidatos-page">

    @if(session('success'))

        <div class="alert alert-success candidatos-alert alert-dismissible fade show">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger candidatos-alert alert-dismissible fade show">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

        </div>

    @endif


    <div class="candidatos-card">

        <div class="candidatos-card-header">

            <div class="candidatos-card-title">

                <div class="candidatos-card-icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div>

                    <h3>
                        Evento:
                        <strong>{{ $evento->titulo }}</strong>
                    </h3>

                    <span>
                        Gerencie candidatos, fotos, status e votos registrados.
                    </span>

                </div>

            </div>


            <div class="candidatos-card-actions">

                <a href="{{ route(
                    'votacao-candidatos.create',
                    ['evento' => $evento->id]
                ) }}"
                   class="btn btn-success candidatos-btn candidatos-btn-adicionar">

                    <i class="fas fa-user-plus"></i>
                    Adicionar Candidato

                </a>


                <a href="{{ route('votacao-eventos.index') }}"
                   class="btn btn-secondary candidatos-btn">

                    <i class="fas fa-arrow-left"></i>
                    Voltar

                </a>

            </div>

        </div>


        <div class="candidatos-card-body">

            @if($candidatos->count() == 0)

                <div class="candidatos-empty">

                    <div class="candidatos-empty-icon">
                        <i class="fas fa-user-slash"></i>
                    </div>

                    <strong>Nenhum candidato cadastrado neste evento.</strong>

                    <span>
                        Utilize o botão "Adicionar Candidato" para cadastrar o primeiro.
                    </span>

                </div>

            @else

                <div class="table-responsive candidatos-table-wrap">

                    <table id="table-candidatos"
                           class="table candidatos-table"
                           style="width:100%;">

                        <thead>

                            <tr>

                                <th>Foto</th>

                                <th>Nome</th>

                                <th>Unidade</th>

                                <th>CPF</th>

                                <th>Status Foto</th>

                                <th>Status</th>

                                <th>Votos</th>

                                <th>Ações</th>

                            </tr>

                        </thead>


                        <tbody>

                        @foreach($candidatos as $candidato)

                            <tr>

                                {{-- FOTO --}}
                                <td data-label="Foto"
                                    class="candidato-foto-cell">

                                    @if(!empty($candidato->foto))

                                        <img src="{{ asset(
                                            'storage/' . $candidato->foto
                                        ) }}"
                                             width="42"
                                             height="42"
                                             class="candidato-avatar candidato-avatar-com-foto"
                                             alt="Foto">

                                    @else

                                        <img src="{{ asset('img/avatar.png') }}"
                                             width="42"
                                             height="42"
                                             class="candidato-avatar candidato-avatar-sem-foto"
                                             alt="Foto">

                                    @endif

                                </td>


                                {{-- NOME --}}
                                <td data-label="Nome"
                                    class="candidato-nome-cell">

                                    <div class="candidato-nome-wrap">

                                        <strong>
                                            {{ $candidato->usuario->nome }}
                                        </strong>

                                    </div>

                                </td>


                                {{-- UNIDADE --}}
                                <td data-label="Unidade">

                                    <span class="candidato-info">

                                        <i class="fas fa-building"></i>

                                        {{ $candidato->unidade ?? 'Unidade não definida' }}

                                    </span>

                                </td>


                                {{-- CPF --}}
                                <td data-label="CPF">

                                    <span class="candidato-cpf">
                                        {{ $candidato->usuario->login }}
                                    </span>

                                </td>


                                {{-- STATUS FOTO --}}
                                <td data-label="Status Foto">

                                    @if(!empty($candidato->foto))

                                        <span class="candidato-badge candidato-badge-foto">

                                            <i class="fas fa-image"></i>
                                            Com foto

                                        </span>

                                    @else

                                        <span class="candidato-badge candidato-badge-neutro">

                                            <i class="fas fa-user"></i>
                                            Sem foto

                                        </span>

                                    @endif

                                </td>


                                {{-- STATUS --}}
                                <td data-label="Status">

                                    @if($candidato->ativo)

                                        <span class="candidato-badge candidato-badge-ativo">

                                            <span class="candidato-status-dot"></span>
                                            Ativo

                                        </span>

                                    @else

                                        <span class="candidato-badge candidato-badge-inativo">

                                            <span class="candidato-status-dot"></span>
                                            Inativo

                                        </span>

                                    @endif

                                </td>


                                {{-- VOTOS --}}
                                <td data-label="Votos"
                                    class="text-center">

                                    @if($candidato->votos_count > 0)

                                        <span class="candidato-votos candidato-votos-com">

                                            {{ $candidato->votos_count }}

                                        </span>

                                    @else

                                        <span class="candidato-votos candidato-votos-zero">

                                            0

                                        </span>

                                    @endif

                                </td>


                                {{-- AÇÕES --}}
                                <td data-label="Ações"
                                    class="text-center candidato-acoes-cell">

                                    <div class="candidato-acoes">

                                        {{-- ATIVAR / INATIVAR --}}
                                        <form action="{{ route(
                                            'votacao-candidatos.update',
                                            $candidato->id
                                        ) }}"
                                              method="POST">

                                            @csrf
                                            @method('PUT')

                                            <button type="submit"
                                                    class="candidato-acao candidato-acao-status"
                                                    data-toggle="tooltip"
                                                    title="{{
                                                        $candidato->ativo
                                                            ? 'Inativar candidato'
                                                            : 'Ativar candidato'
                                                    }}">

                                                <i class="fas fa-sync-alt"></i>

                                            </button>

                                        </form>


                                        {{-- FOTO --}}
                                        <a href="{{ route(
                                            'candidatos.foto',
                                            $candidato->id
                                        ) }}"
                                           class="candidato-acao candidato-acao-foto"
                                           data-toggle="tooltip"
                                           title="Alterar foto do candidato">

                                            <i class="fas fa-camera"></i>

                                        </a>


                                        {{-- EXCLUIR --}}
                                        @if($candidato->votos_count > 0)

                                            <button type="button"
                                                    class="candidato-acao candidato-acao-bloqueado"
                                                    disabled
                                                    data-toggle="tooltip"
                                                    title="Este candidato possui votos e não pode ser excluído">

                                                <i class="fas fa-lock"></i>

                                            </button>

                                        @else

                                            <form action="{{ route(
                                                'votacao-candidatos.destroy',
                                                $candidato->id
                                            ) }}"
                                                  method="POST"
                                                  class="form-excluir">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        class="candidato-acao candidato-acao-excluir"
                                                        data-toggle="tooltip"
                                                        title="Excluir candidato">

                                                    <i class="fas fa-trash"></i>

                                                </button>

                                            </form>

                                        @endif

                                    </div>

                                </td>

                            </tr>

                        @endforeach

                        </tbody>

                    </table>

                </div>

            @endif

        </div>


        <div class="candidatos-card-footer">

            <i class="fas fa-info-circle"></i>

            Candidatos com votos registrados não podem ser excluídos.

        </div>

    </div>

</div>

@stop


@section('plugins.Datatables', true)


@section('css')

<style>

/* ==========================================================
   SIS20 — CANDIDATOS DO EVENTO
   Tabela compacta desktop + lista responsiva mobile.
   ========================================================== */

.content-header {
    padding: 12px 20px 8px !important;
}

.content {
    padding: 0 20px 20px !important;
}


/* HEADER */

.candidatos-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
    margin-bottom: 12px;
}

.candidatos-header-main {
    display: flex;
    align-items: center;
    gap: 11px;
}

.candidatos-header-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 10px;
    background: #eaf2ff;
    color: #2563eb;
    font-size: 17px;
}

.candidatos-header h1 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 700;
}

.candidatos-header-subtitle {
    margin-top: 3px;
    color: #64748b;
    font-size: 12px;
}


/* ALERTAS */

.candidatos-alert {
    margin: 0 0 10px;
    padding: 8px 11px;
    border-radius: 7px;
    font-size: 12px;
}


/* CARD */

.candidatos-card {
    border: 1px solid #dbe4ee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(15,23,42,.055);
    overflow: hidden;
}

.candidatos-card-header {
    min-height: 62px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    border-bottom: 1px solid #e7edf3;
}

.candidatos-card-title {
    display: flex;
    align-items: center;
    gap: 9px;
    min-width: 0;
}

.candidatos-card-icon {
    width: 35px;
    height: 35px;
    flex: 0 0 35px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eef5ff;
    color: #2563eb;
    font-size: 14px;
}

.candidatos-card-title h3 {
    margin: 0;
    color: #172554;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 700;
}

.candidatos-card-title span {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 11px;
}

.candidatos-card-title strong {
    font-weight: 700;
}

.candidatos-card-actions {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-shrink: 0;
}

.candidatos-btn {
    min-height: 35px;
    padding: 7px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.candidatos-btn i {
    margin-right: 4px;
    font-size: 11px;
}

.candidatos-card-body {
    padding: 10px 12px 11px;
}


/* DATATABLES */

.dataTables_wrapper {
    font-size: 12px;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 9px;
    color: #475569;
    font-size: 11px;
}

.dataTables_wrapper .dataTables_filter input,
.dataTables_wrapper .dataTables_length select {
    height: 34px;
    border: 1px solid #cbd7e3;
    border-radius: 6px;
    font-size: 11px;
}

.dataTables_wrapper .dataTables_filter input {
    min-width: 250px;
    margin-left: 5px;
    padding: 5px 9px;
}

.dataTables_wrapper .dataTables_info {
    padding-top: 9px;
    color: #64748b;
    font-size: 11px;
}

.dataTables_wrapper .dataTables_paginate {
    padding-top: 6px;
}

.dataTables_wrapper .paginate_button {
    min-width: 30px;
    padding: 4px 8px !important;
    margin-left: 2px !important;
    border-radius: 5px !important;
    font-size: 11px !important;
}

.dataTables_wrapper .paginate_button.current {
    background: #0d6efd !important;
    border-color: #0d6efd !important;
    color: #fff !important;
}


/* TABELA */

.candidatos-table-wrap {
    overflow-x: auto;
}

.candidatos-table {
    width: 100% !important;
    margin: 0 !important;
    border-collapse: separate !important;
    border-spacing: 0 !important;
    font-size: 12.5px;
}

.candidatos-table thead th {
    padding: 8px 9px !important;
    border: 0 !important;
    border-bottom: 1px solid #dbe4ee !important;
    background: #eef4f9 !important;
    color: #334155 !important;
    font-size: 11.5px !important;
    font-weight: 700 !important;
    line-height: 1.2;
    white-space: nowrap;
}

.candidatos-table thead th:first-child {
    border-radius: 6px 0 0 6px;
}

.candidatos-table thead th:last-child {
    border-radius: 0 6px 6px 0;
}

.candidatos-table tbody td {
    padding: 7px 9px !important;
    border-top: 1px solid #edf1f5 !important;
    color: #334155;
    vertical-align: middle !important;
    line-height: 1.25;
}

.candidatos-table tbody tr {
    transition: background .12s ease;
}

.candidatos-table tbody tr:hover td {
    background: #f8fbff;
}

.candidato-foto-cell {
    width: 58px;
}

.candidato-avatar {
    width: 42px;
    height: 42px;
    display: block;
    object-fit: cover;
    border-radius: 50%;
}

.candidato-avatar-com-foto {
    border: 2px solid #22c55e;
}

.candidato-avatar-sem-foto {
    border: 2px solid #e2e8f0;
    opacity: .65;
}

.candidato-nome-cell {
    min-width: 155px;
}

.candidato-nome-wrap strong {
    color: #172554;
    font-size: 12.5px;
    font-weight: 700;
}

.candidato-info {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    color: #475569;
    font-size: 12px;
}

.candidato-info i {
    color: #94a3b8;
    font-size: 10px;
}

.candidato-cpf {
    color: #475569;
    font-size: 12px;
    white-space: nowrap;
}


/* BADGES */

.candidato-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 5px 8px;
    border-radius: 999px;
    font-size: 10.5px;
    font-weight: 700;
    line-height: 1;
    white-space: nowrap;
}

.candidato-badge-foto {
    background: #eafaf1;
    color: #15803d;
}

.candidato-badge-neutro {
    background: #eef2f7;
    color: #64748b;
}

.candidato-badge-ativo {
    background: #eafaf1;
    color: #15803d;
}

.candidato-badge-inativo {
    background: #fff0f1;
    color: #dc2626;
}

.candidato-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}


/* VOTOS */

.candidato-votos {
    min-width: 28px;
    height: 26px;
    padding: 5px 8px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 999px;
    font-size: 11px;
    font-weight: 700;
}

.candidato-votos-com {
    background: #e8f2ff;
    color: #2563eb;
}

.candidato-votos-zero {
    background: #eef2f7;
    color: #64748b;
}


/* AÇÕES */

.candidato-acoes-cell {
    width: 125px;
}

.candidato-acoes {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;
}

.candidato-acoes form {
    display: inline-flex;
    margin: 0;
}

.candidato-acao {
    width: 31px;
    height: 31px;
    padding: 0;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border: 0;
    border-radius: 6px;
    font-size: 11px;
    text-decoration: none !important;
    transition: transform .12s ease, box-shadow .12s ease;
}

.candidato-acao:hover:not(:disabled) {
    transform: translateY(-1px);
    box-shadow: 0 3px 8px rgba(15,23,42,.10);
}

.candidato-acao-status {
    background: #fff3d6;
    color: #d97706;
}

.candidato-acao-foto {
    background: #e8f2ff;
    color: #2563eb;
}

.candidato-acao-excluir {
    background: #ffe9eb;
    color: #dc2626;
}

.candidato-acao-bloqueado {
    background: #e9edf3;
    color: #94a3b8;
    cursor: not-allowed;
}


/* VAZIO */

.candidatos-empty {
    min-height: 170px;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    gap: 4px;
    border: 1px dashed #dbe4ee;
    border-radius: 8px;
    background: #f8fafc;
    color: #64748b;
    font-size: 12px;
}

.candidatos-empty strong {
    color: #334155;
    font-size: 13px;
}

.candidatos-empty-icon {
    width: 42px;
    height: 42px;
    margin-bottom: 3px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #eef2f7;
    color: #64748b;
    font-size: 16px;
}


/* FOOTER */

.candidatos-card-footer {
    padding: 8px 13px;
    border-top: 1px solid #e7edf3;
    background: #f8fafc;
    color: #64748b;
    font-size: 11px;
}

.candidatos-card-footer i {
    margin-right: 4px;
    color: #94a3b8;
}


/* ==========================================================
   TABLET
   ========================================================== */

@media (max-width: 1100px) {

    .content {
        padding: 0 14px 16px !important;
    }

    .candidatos-table {
        min-width: 900px;
    }

}


/* ==========================================================
   MOBILE
   ========================================================== */

@media (max-width: 767.98px) {

    .content-header {
        padding: 9px 10px 8px !important;
    }

    .content {
        padding: 0 9px 12px !important;
    }

    .candidatos-header {
        margin-bottom: 9px;
    }

    .candidatos-header-icon {
        width: 39px;
        height: 39px;
        flex-basis: 39px;
        font-size: 15px;
    }

    .candidatos-header h1 {
        font-size: 19px;
    }

    .candidatos-header-subtitle {
        font-size: 11px;
    }

    .candidatos-card-header {
        align-items: stretch;
        flex-direction: column;
        padding: 9px;
    }

    .candidatos-card-actions {
        width: 100%;
    }

    .candidatos-btn {
        flex: 1;
        text-align: center;
    }

    .candidatos-card-title h3 {
        font-size: 14px;
    }

    .candidatos-card-title span {
        font-size: 10.5px;
    }

    .candidatos-card-body {
        padding: 8px;
    }


    /* CONTROLES */

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        width: 100%;
        float: none !important;
        text-align: left !important;
    }

    .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        min-width: 0;
        margin: 4px 0 8px;
    }


    /* TABELA -> LISTA */

    .candidatos-table-wrap {
        overflow: visible;
    }

    .candidatos-table,
    .candidatos-table tbody,
    .candidatos-table tr,
    .candidatos-table td {
        display: block;
        width: 100% !important;
    }

    .candidatos-table {
        min-width: 0 !important;
    }

    .candidatos-table thead {
        display: none;
    }

    .candidatos-table tbody tr {
        margin-bottom: 8px;
        padding: 10px;
        border: 1px solid #e2e8f0;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15,23,42,.035);
    }

    .candidatos-table tbody td {
        padding: 4px 0 !important;
        border: 0 !important;
    }


    /* FOTO + NOME */

    .candidatos-table tbody td[data-label="Foto"],
    .candidatos-table tbody td[data-label="Nome"] {
        display: inline-flex;
        vertical-align: middle;
    }

    .candidatos-table tbody td[data-label="Foto"] {
        width: 52px !important;
        margin-right: 7px;
    }

    .candidato-avatar {
        width: 48px;
        height: 48px;
    }

    .candidato-nome-cell {
        width: calc(100% - 64px) !important;
        min-height: 48px;
        vertical-align: middle;
    }

    .candidato-nome-wrap {
        min-height: 48px;
        display: flex;
        align-items: center;
    }

    .candidato-nome-wrap strong {
        font-size: 12.5px;
    }


    /* DADOS */

    .candidatos-table tbody td[data-label="Unidade"],
    .candidatos-table tbody td[data-label="CPF"],
    .candidatos-table tbody td[data-label="Status Foto"],
    .candidatos-table tbody td[data-label="Status"],
    .candidatos-table tbody td[data-label="Votos"] {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
        border-top: 1px solid #edf1f5 !important;
        margin-top: 3px;
        padding-top: 6px !important;
    }

    .candidatos-table tbody td[data-label="Unidade"]::before,
    .candidatos-table tbody td[data-label="CPF"]::before,
    .candidatos-table tbody td[data-label="Status Foto"]::before,
    .candidatos-table tbody td[data-label="Status"]::before,
    .candidatos-table tbody td[data-label="Votos"]::before {
        content: attr(data-label);
        flex: 0 0 78px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
    }

    .candidato-info,
    .candidato-cpf {
        text-align: right;
        font-size: 11px;
    }

    .candidato-badge {
        font-size: 10px;
    }


    /* AÇÕES */

    .candidato-acoes-cell {
        width: 100% !important;
        margin-top: 5px;
        padding-top: 8px !important;
        border-top: 1px solid #edf1f5 !important;
    }

    .candidato-acoes {
        width: 100%;
        justify-content: flex-end;
    }

    .candidato-acao {
        width: 34px;
        height: 34px;
        font-size: 12px;
    }


    /* PAGINAÇÃO */

    .dataTables_wrapper .dataTables_info {
        width: 100%;
        text-align: center;
    }

    .dataTables_wrapper .dataTables_paginate {
        width: 100%;
        text-align: center !important;
    }

    .candidatos-card-footer {
        font-size: 10.5px;
    }

}


/* ==========================================================
   MOBILE PEQUENO
   ========================================================== */

@media (max-width: 400px) {

    .candidatos-header h1 {
        font-size: 18px;
    }

    .candidatos-card-actions {
        flex-direction: column;
    }

    .candidatos-btn {
        width: 100%;
    }

    .candidatos-card-body {
        padding: 6px;
    }

    .candidatos-table tbody tr {
        padding: 9px;
    }

}

</style>

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function () {


    // =====================================================
    // TOOLTIPS
    // =====================================================

    $('[data-toggle="tooltip"]').tooltip();


    // =====================================================
    // DATATABLE
    // =====================================================

    $('#table-candidatos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        language: {

            url: 'https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json'

        },

        order: [

            [1, 'asc']

        ]

    });


    // =====================================================
    // EXCLUSÃO DO CANDIDATO
    // =====================================================

    document
        .querySelectorAll('.form-excluir')
        .forEach(function (form) {


            form.addEventListener('submit', function (e) {

                e.preventDefault();


                Swal.fire({

                    title: 'Remover candidato?',

                    text: 'Esta ação não poderá ser desfeita.',

                    icon: 'warning',

                    showCancelButton: true,

                    confirmButtonColor: '#dc3545',

                    cancelButtonColor: '#6c757d',

                    confirmButtonText:
                        '<i class="fas fa-trash mr-1"></i> Sim, remover',

                    cancelButtonText:
                        '<i class="fas fa-times mr-1"></i> Cancelar',

                    reverseButtons: false

                }).then(function (result) {


                    if (result.isConfirmed) {

                        form.submit();

                    }

                });


            });

        });


});

</script>

@stop
