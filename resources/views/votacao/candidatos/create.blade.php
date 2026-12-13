@extends('adminlte::page')

@section('title', 'Adicionar Candidatos')

@section('content_header')

<div class="candidatos-header">
    <div class="candidatos-header-main">

        <div class="candidatos-header-icon">
            <i class="fas fa-user-plus"></i>
        </div>

        <div>
            <h1>Adicionar Candidatos ao Evento</h1>

            <div class="candidatos-header-subtitle">
                Evento: {{ $evento->titulo }}
            </div>
        </div>

    </div>

    <a href="{{ route(
        'votacao-candidatos.index',
        ['evento' => $evento->id]
    ) }}"
       class="btn btn-secondary candidatos-btn-voltar">

        <i class="fas fa-arrow-left"></i>
        Voltar

    </a>
</div>

@stop


@section('content')

<div class="candidatos-page">

    @if(session('success'))

        <div class="alert alert-success candidatos-alert alert-dismissible fade show">

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger candidatos-alert alert-dismissible fade show">

            <button type="button"
                    class="close"
                    data-dismiss="alert">

                <span>&times;</span>

            </button>

            <i class="fas fa-exclamation-triangle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif


    <div class="candidatos-card">

        <div class="candidatos-card-header">

            <div class="candidatos-card-title">

                <div class="candidatos-card-icon">
                    <i class="fas fa-users"></i>
                </div>

                <div>
                    <h3>Usuários disponíveis para candidatura</h3>

                    <span>
                        Selecione um usuário e adicione uma foto para incluí-lo como candidato.
                    </span>
                </div>

            </div>

        </div>


        <div class="candidatos-card-body">

            <div class="table-responsive candidatos-table-wrap">

                <table id="table-candidatos"
                       class="table candidatos-table"
                       style="width:100%;">

                    <thead>

                        <tr>

                            <th>Nome</th>

                            <th>CPF</th>

                            <th>Unidade</th>

                            <th>Cargo</th>

                            <th class="text-center">Foto</th>

                            <th class="text-center">Ação</th>

                        </tr>

                    </thead>


                    <tbody>

                    @foreach($usuarios as $usuario)

                        <tr>

                            {{-- NOME --}}
                            <td data-label="Nome"
                                class="candidato-nome">

                                <div class="candidato-nome-wrap">

                                    @if(!empty($usuario->foto))

                                        <img src="{{ asset(
                                            'storage/perfil/' . $usuario->foto
                                        ) }}"
                                             class="candidato-avatar-mobile"
                                             alt="Foto">

                                    @else

                                        <img src="{{ asset('img/user.png') }}"
                                             class="candidato-avatar-mobile"
                                             alt="Foto">

                                    @endif

                                    <strong>
                                        {{ $usuario->nome }}
                                    </strong>

                                </div>

                            </td>


                            {{-- CPF --}}
                            <td data-label="CPF">

                                <span class="candidato-cpf">
                                    {{ $usuario->login }}
                                </span>

                            </td>


                            {{-- UNIDADE --}}
                            <td data-label="Unidade">

                                @if(!empty($usuario->nome_unidade))

                                    <span class="candidato-info">
                                        <i class="fas fa-hospital"></i>
                                        {{ $usuario->nome_unidade }}
                                    </span>

                                @else

                                    <span class="text-muted">
                                        Não informado
                                    </span>

                                @endif

                            </td>


                            {{-- CARGO --}}
                            <td data-label="Cargo">

                                @if(!empty($usuario->cargo))

                                    <span class="candidato-info">
                                        <i class="fas fa-briefcase"></i>
                                        {{ $usuario->cargo }}
                                    </span>

                                @else

                                    <span class="text-muted">
                                        Não informado
                                    </span>

                                @endif

                            </td>


                            {{-- FOTO --}}
                            <td data-label="Foto"
                                class="text-center candidato-foto">

                                @if(!empty($usuario->foto))

                                    <img src="{{ asset(
                                        'storage/perfil/' . $usuario->foto
                                    ) }}"
                                         width="42"
                                         height="42"
                                         class="candidato-avatar"
                                         alt="Foto">

                                @else

                                    <img src="{{ asset('img/user.png') }}"
                                         width="42"
                                         height="42"
                                         class="candidato-avatar"
                                         alt="Foto">

                                @endif

                            </td>


                            {{-- AÇÃO --}}
                            <td data-label="Ação"
                                class="candidato-acao">

                                <form method="POST"
                                      action="{{ route(
                                          'votacao-candidatos.store'
                                      ) }}"
                                      enctype="multipart/form-data">

                                    @csrf

                                    <input type="hidden"
                                           name="evento_id"
                                           value="{{ $evento->id }}">

                                    <input type="hidden"
                                           name="usuario_id"
                                           value="{{ $usuario->id }}">


                                    <div class="candidato-action-wrap">

                                        <div class="candidato-upload">

                                            <input type="file"
                                                   name="foto"
                                                   accept="image/*"
                                                   class="form-control candidato-file">

                                        </div>


                                        <button type="submit"
                                                class="btn btn-success candidato-btn-adicionar"
                                                title="Adicionar candidato">

                                            <i class="fas fa-plus"></i>
                                            Adicionar

                                        </button>

                                    </div>

                                </form>

                            </td>

                        </tr>

                    @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@stop


@section('plugins.Datatables', true)


@section('css')

<style>

/* ==========================================================
   SIS20 — ADICIONAR CANDIDATOS
   Tabela compacta desktop + cards somente no mobile.
   ========================================================== */

.content-header {
    padding: 12px 20px 8px !important;
}

.content {
    padding: 0 20px 20px !important;
}


/* ==========================================================
   CABEÇALHO
   ========================================================== */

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
    min-width: 0;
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
    line-height: 1.35;
}

.candidatos-btn-voltar {
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}


/* ==========================================================
   ALERTAS
   ========================================================== */

.candidatos-alert {
    margin: 0 0 10px;
    padding: 8px 11px;
    border-radius: 7px;
    font-size: 12px;
}


/* ==========================================================
   CARD
   ========================================================== */

.candidatos-card {
    border: 1px solid #dbe4ee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 4px 18px rgba(15,23,42,.055);
    overflow: hidden;
}

.candidatos-card-header {
    min-height: 58px;
    padding: 10px 14px;
    display: flex;
    align-items: center;
    border-bottom: 1px solid #e7edf3;
    background: #fff;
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
    line-height: 1.3;
}

.candidatos-card-body {
    padding: 10px 12px 11px;
}


/* ==========================================================
   DATATABLES
   ========================================================== */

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
    outline: none;
}

.dataTables_wrapper .dataTables_filter input {
    min-width: 280px;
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


/* ==========================================================
   TABELA DESKTOP
   ========================================================== */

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

.candidatos-table tbody tr:hover td {
    background: #f8fbff;
}

.candidatos-nome {
    color: #172554;
}

.candidato-nome-wrap {
    display: flex;
    align-items: center;
    gap: 7px;
}

.candidato-nome-wrap strong {
    color: #172554;
    font-size: 12.5px;
    font-weight: 700;
    white-space: nowrap;
}

.candidato-avatar {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 50%;
    border: 2px solid #e8eef5;
    background: #f1f5f9;
}

.candidato-avatar-mobile {
    display: none;
}

.candidato-cpf {
    color: #475569;
    font-size: 12px;
    white-space: nowrap;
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

.candidato-foto {
    width: 65px;
}

.candidato-acao {
    width: 305px;
}

.candidato-action-wrap {
    display: flex;
    align-items: center;
    gap: 7px;
}

.candidato-upload {
    flex: 1;
    min-width: 0;
}

.candidato-file {
    width: 100%;
    height: 34px;
    padding: 6px 8px;
    border: 1px solid #cbd7e3;
    border-radius: 6px;
    color: #475569;
    background: #fff;
    font-size: 10.5px;
}

.candidato-file:focus {
    border-color: #93c5fd;
    box-shadow: 0 0 0 2px rgba(37,99,235,.08);
}

.candidato-btn-adicionar {
    min-width: 91px;
    min-height: 34px;
    padding: 7px 11px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.candidato-btn-adicionar i {
    margin-right: 4px;
    font-size: 11px;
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
   A tabela vira lista vertical compacta.
   ========================================================== */

@media (max-width: 767.98px) {

    .content-header {
        padding: 9px 10px 8px !important;
    }

    .content {
        padding: 0 9px 12px !important;
    }

    .candidatos-header {
        align-items: stretch;
        flex-direction: column;
        gap: 8px;
    }

    .candidatos-header-main {
        gap: 9px;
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

    .candidatos-btn-voltar {
        width: 100%;
        text-align: center;
    }

    .candidatos-card-header {
        min-height: auto;
        padding: 9px;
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


    /* controles */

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


    /* transforma as linhas em cards */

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


    /* nome */

    .candidatos-table tbody td[data-label="Nome"] {
        padding-bottom: 7px !important;
        margin-bottom: 3px;
        border-bottom: 1px solid #edf1f5 !important;
    }

    .candidato-nome-wrap {
        gap: 8px;
    }

    .candidato-avatar-mobile {
        display: block;
        width: 48px;
        height: 48px;
        object-fit: cover;
        border-radius: 50%;
        border: 2px solid #e8eef5;
    }

    .candidato-nome-wrap strong {
        font-size: 12.5px;
    }


    /* demais dados */

    .candidatos-table tbody td[data-label="CPF"],
    .candidatos-table tbody td[data-label="Unidade"],
    .candidatos-table tbody td[data-label="Cargo"] {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .candidatos-table tbody td[data-label="CPF"]::before,
    .candidatos-table tbody td[data-label="Unidade"]::before,
    .candidatos-table tbody td[data-label="Cargo"]::before {
        content: attr(data-label);
        flex: 0 0 58px;
        color: #64748b;
        font-size: 10px;
        font-weight: 700;
    }

    .candidato-info {
        justify-content: flex-end;
        text-align: right;
        font-size: 11px;
    }

    .candidato-cpf {
        font-size: 11px;
    }


    /* foto fica no cabeçalho, então esconde a coluna duplicada */

    .candidatos-table tbody td[data-label="Foto"] {
        display: none;
    }


    /* ação */

    .candidatos-table tbody td[data-label="Ação"] {
        margin-top: 5px;
        padding-top: 8px !important;
        border-top: 1px solid #edf1f5 !important;
    }

    .candidato-action-wrap {
        gap: 6px;
    }

    .candidato-file {
        height: 36px;
        font-size: 10.5px;
    }

    .candidato-btn-adicionar {
        min-width: 100px;
        min-height: 36px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_info {
        width: 100%;
        text-align: center;
    }

    .dataTables_wrapper .dataTables_paginate {
        width: 100%;
        text-align: center !important;
    }

}


/* ==========================================================
   MOBILE PEQUENO
   ========================================================== */

@media (max-width: 400px) {

    .candidatos-header h1 {
        font-size: 18px;
    }

    .candidatos-card-body {
        padding: 6px;
    }

    .candidatos-table tbody tr {
        padding: 9px;
    }

    .candidato-action-wrap {
        flex-direction: column;
    }

    .candidato-btn-adicionar {
        width: 100%;
    }

}

</style>

@stop


@section('js')

<script>

$(document).ready(function () {

    $('#table-candidatos').DataTable({

        responsive: false,

        autoWidth: false,

        pageLength: 10,

        language: {

            url: "https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        },

        order: [
            [0, 'asc']
        ]

    });

});

</script>

@stop
