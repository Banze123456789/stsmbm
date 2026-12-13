@extends('adminlte::page')

@section('title', 'Resultados das Eleições')

@section('content_header')

<div class="resultados-header">

    <div class="resultados-header-left">

        <div class="resultados-header-icon">
            <i class="fas fa-poll"></i>
        </div>

        <div>

            <h1>
                Resultados das Eleições
            </h1>

            <p>
                Consulte os resultados das eleições cadastradas.
            </p>

        </div>

    </div>

    <a href="{{ url('/votacao-central') }}" class="btn resultados-btn-voltar">
        <i class="fas fa-arrow-left"></i>
        Voltar
    </a>

</div>

@stop


@section('content')

<div class="resultados-page">

    <div class="resultados-card">

        {{-- CABEÇALHO DO CARD --}}
        <div class="resultados-card-header">

            <div class="resultados-card-title">

                <div class="resultados-card-title-icon">
                    <i class="fas fa-list"></i>
                </div>

                <div>

                    <h2>
                        Unidades
                    </h2>

                    <span>
                        Acompanhe o período e a disponibilidade dos resultados.
                    </span>

                </div>

            </div>

        </div>


        {{-- TABELA --}}
        <div class="resultados-card-body">

            <div class="table-responsive">

                <table id="tabelaResultados"
                       class="table resultados-table"
                       style="width:100%;">

                    <thead>

                        <tr>

                            <th width="70">
                                ID
                            </th>

                            <th>
                                Unidade
                            </th>

                            <th width="170">
                                Início
                            </th>

                            <th width="170">
                                Fim
                            </th>

                            <th width="180">
                                Divulgação
                            </th>

                            <th width="150">
                                Status
                            </th>

                            <th width="125" class="text-center">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @foreach($unidades as $unidade)

                        @php

                            $agora = now();

                            if (!empty($unidade->inicio) && $agora->lt($unidade->inicio)) {
                                $status = 'Não iniciado';
                                $cor = 'secondary';
                            } elseif (!empty($unidade->inicio) && !empty($unidade->fim) && $agora->between($unidade->inicio, $unidade->fim)) {
                                $status = 'Em andamento';
                                $cor = 'success';
                            } elseif (empty($unidade->resultado_em)) {
                                $status = 'Sem divulgação';
                                $cor = 'secondary';
                            } elseif ($agora->lt($unidade->resultado_em)) {
                                $status = 'Aguardando divulgação';
                                $cor = 'warning';
                            } else {
                                $status = 'Resultado disponível';
                                $cor = 'primary';
                            }

                        @endphp

                        <tr>

                            {{-- ID --}}
                            <td>

                                <span class="resultados-id">
                                    #{{ $unidade->id }}
                                </span>

                            </td>


                            {{-- UNIDADE --}}
                            <td>

                                <div class="resultados-unidade">

                                    <div class="resultados-unidade-icon">
                                        <i class="fas fa-building"></i>
                                    </div>

                                    <strong>
                                        {{ $unidade->nome_unidade }}
                                    </strong>

                                </div>

                            </td>


                            {{-- INÍCIO --}}
                            <td>

                                @if(!empty($unidade->inicio))

                                    <div class="resultados-data">

                                        <i class="far fa-calendar-alt"></i>

                                        <span>
                                            {{ \Carbon\Carbon::parse($unidade->inicio)->format('d/m/Y H:i') }}
                                        </span>

                                    </div>

                                @else

                                    <span class="resultados-sem-data">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- FIM --}}
                            <td>

                                @if(!empty($unidade->fim))

                                    <div class="resultados-data">

                                        <i class="far fa-calendar-check"></i>

                                        <span>
                                            {{ \Carbon\Carbon::parse($unidade->fim)->format('d/m/Y H:i') }}
                                        </span>

                                    </div>

                                @else

                                    <span class="resultados-sem-data">
                                        -
                                    </span>

                                @endif

                            </td>


                            {{-- DIVULGAÇÃO --}}
                            <td>

                                @if($unidade->resultado_em)

                                    <div class="resultados-data resultados-data-divulgacao">

                                        <i class="fas fa-bullhorn"></i>

                                        <span>
                                            {{ \Carbon\Carbon::parse($unidade->resultado_em)->format('d/m/Y H:i') }}
                                        </span>

                                    </div>

                                @else

                                    <span class="resultados-nao-informado">
                                        Não informado
                                    </span>

                                @endif

                            </td>


                            {{-- STATUS --}}
                            <td>

                                <span class="resultados-status resultados-status-{{ $cor }}">

                                    <span class="resultados-status-dot"></span>

                                    {{ $status }}

                                </span>

                            </td>


                            {{-- AÇÕES --}}
                            <td class="text-center">

                                @if($unidade->resultado_em && now()->gte($unidade->resultado_em))

                                    <a href="{{ route('votacao.resultados.index', $unidade->id) }}"
                                       class="btn resultados-btn resultado-disponivel">

                                        <i class="fas fa-trophy"></i>
                                        Resultado

                                    </a>

                                @else

                                    <button class="btn resultados-btn resultado-bloqueado"
                                            disabled>

                                        <i class="fas fa-clock"></i>
                                        Resultado

                                    </button>

                                @endif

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
   SIS20 — RESULTADOS DAS ELEIÇÕES
   Visual moderno, compacto e responsivo.
   ========================================================== */

.content-header {
    padding: 10px 20px 6px !important;
}

.content {
    padding: 0 20px 22px !important;
}

.resultados-page {
    max-width: 1400px;
    margin: 0 auto;
}


/* ==========================================================
   CABEÇALHO
   ========================================================== */

.resultados-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    min-height: 58px;
    margin-bottom: 10px;
}

.resultados-btn-voltar {
    min-height: 36px;
    padding: 8px 14px;
    border: 0;
    border-radius: 6px;
    background: #64748b;
    color: #fff !important;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.resultados-btn-voltar i {
    margin-right: 5px;
}

.resultados-btn-voltar:hover {
    background: #475569;
    color: #fff !important;
}

.resultados-header-left {
    display: flex;
    align-items: center;
    gap: 11px;
}

.resultados-header-icon {
    width: 49px;
    height: 49px;
    flex: 0 0 49px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 20px;
}

.resultados-header h1 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 800;
}

.resultados-header p {
    margin: 3px 0 0;
    color: #64748b;
    font-size: 12px;
    line-height: 1.4;
}


/* ==========================================================
   CARD PRINCIPAL
   ========================================================== */

.resultados-card {
    overflow: hidden;
    border: 1px solid #dbe4ee;
    border-radius: 10px;
    background: #fff;
    box-shadow: 0 5px 20px rgba(15,23,42,.055);
}

.resultados-card-header {
    min-height: 62px;
    display: flex;
    align-items: center;
    padding: 10px 15px;
    border-bottom: 1px solid #dfe8f1;
    background: linear-gradient(90deg,#f4f8fc,#fff);
}

.resultados-card-title {
    display: flex;
    align-items: center;
    gap: 9px;
}

.resultados-card-title-icon {
    width: 38px;
    height: 38px;
    flex: 0 0 38px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #eaf4ff;
    color: #0d6efd;
    font-size: 15px;
}

.resultados-card-title h2 {
    margin: 0;
    color: #172554;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 800;
}

.resultados-card-title span {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 10.5px;
}


/* ==========================================================
   TABELA
   ========================================================== */

.resultados-card-body {
    padding: 12px 14px 14px;
}

.resultados-table {
    margin: 0 !important;
    border: 1px solid #dbe4ee;
    border-collapse: separate !important;
    border-spacing: 0;
    border-radius: 8px;
    overflow: hidden;
}

.resultados-table thead th {
    padding: 8px 9px !important;
    border: 0 !important;
    border-bottom: 1px solid #d6e1ec !important;
    background: #eef4f9 !important;
    color: #334155;
    font-size: 11px !important;
    line-height: 1.25;
    font-weight: 800;
    vertical-align: middle;
    white-space: nowrap;
}

.resultados-table tbody td {
    padding: 8px 9px !important;
    border-top: 1px solid #edf2f7 !important;
    color: #334155;
    font-size: 12px !important;
    line-height: 1.3;
    vertical-align: middle;
}

.resultados-table tbody tr:first-child td {
    border-top: 0 !important;
}

.resultados-table tbody tr {
    transition: background .12s ease;
}

.resultados-table tbody tr:hover {
    background: #f8fbfe !important;
}


/* ==========================================================
   ID
   ========================================================== */

.resultados-id {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-width: 36px;
    padding: 4px 7px;
    border-radius: 5px;
    background: #f1f5f9;
    color: #64748b;
    font-size: 10.5px;
    font-weight: 700;
}


/* ==========================================================
   UNIDADE
   ========================================================== */

.resultados-unidade {
    display: flex;
    align-items: center;
    gap: 8px;
    min-width: 210px;
}

.resultados-unidade-icon {
    width: 34px;
    height: 34px;
    flex: 0 0 34px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #eaf4ff;
    color: #0d6efd;
    font-size: 13px;
}

.resultados-unidade strong {
    color: #172554;
    font-size: 12px;
    font-weight: 800;
}


/* ==========================================================
   DATAS
   ========================================================== */

.resultados-data {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    color: #475569;
    white-space: nowrap;
}

.resultados-data i {
    color: #64748b;
    font-size: 11px;
}

.resultados-data-divulgacao i {
    color: #0d6efd;
}

.resultados-sem-data,
.resultados-nao-informado {
    color: #94a3b8;
    font-size: 11px;
}


/* ==========================================================
   STATUS
   ========================================================== */

.resultados-status {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    min-height: 25px;
    padding: 4px 8px;
    border: 1px solid transparent;
    border-radius: 999px;
    font-size: 10.5px;
    line-height: 1;
    font-weight: 800;
    white-space: nowrap;
}

.resultados-status-dot {
    width: 6px;
    height: 6px;
    border-radius: 50%;
    background: currentColor;
}

.resultados-status-secondary {
    border-color: #d7dee7;
    background: #f1f5f9;
    color: #64748b;
}

.resultados-status-success {
    border-color: #b9e7c7;
    background: #ecfdf3;
    color: #15803d;
}

.resultados-status-warning {
    border-color: #f5d88c;
    background: #fff8df;
    color: #a16207;
}

.resultados-status-primary {
    border-color: #b9d9ff;
    background: #eef6ff;
    color: #0d6efd;
}


/* ==========================================================
   BOTÕES
   ========================================================== */

.resultados-btn {
    min-width: 105px;
    min-height: 33px;
    padding: 6px 9px;
    border: 0;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.resultados-btn i {
    margin-right: 4px;
}

.resultado-disponivel {
    background: #0d6efd;
    color: #fff !important;
}

.resultado-disponivel:hover {
    background: #0b5ed7;
}

.resultado-bloqueado {
    background: #e2e8f0;
    color: #64748b !important;
    cursor: not-allowed !important;
}


/* ==========================================================
   DATATABLES
   ========================================================== */

.dataTables_wrapper {
    font-size: 12px;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 8px;
    color: #64748b;
    font-size: 11px;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    height: 32px;
    border: 1px solid #cbd7e3;
    border-radius: 5px;
    font-size: 11px;
}

.dataTables_wrapper .dataTables_filter input {
    margin-left: 5px;
    padding: 5px 8px;
}

.dataTables_wrapper .dataTables_info {
    padding-top: 10px;
    color: #64748b;
    font-size: 10.5px;
}

.dataTables_wrapper .dataTables_paginate {
    padding-top: 7px;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    min-width: 29px;
    height: 29px;
    margin-left: 2px;
    padding: 5px 8px !important;
    border: 1px solid #dbe4ee !important;
    border-radius: 5px !important;
    background: #fff !important;
    color: #475569 !important;
    font-size: 10.5px !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
    border-color: #b9d5f3 !important;
    background: #eef6ff !important;
    color: #0d6efd !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    border-color: #0d6efd !important;
    background: #0d6efd !important;
    color: #fff !important;
    font-weight: 800;
}


/* ==========================================================
   TABLET
   ========================================================== */

@media (max-width: 991.98px) {

    .resultados-card-body {
        padding: 10px;
    }

    .resultados-table {
        min-width: 900px;
    }

}


/* ==========================================================
   MOBILE
   ========================================================== */

@media (max-width: 767.98px) {

    .content-header {
        padding: 7px 10px 4px !important;
    }

    .content {
        padding: 0 9px 15px !important;
    }

    .resultados-header {
        min-height: 50px;
        margin-bottom: 8px;
        align-items: flex-start;
        gap: 8px;
    }

    .resultados-btn-voltar {
        width: 100%;
        text-align: center;
    }

    .resultados-header-icon {
        width: 42px;
        height: 42px;
        flex-basis: 42px;
        font-size: 17px;
    }

    .resultados-header h1 {
        font-size: 21px;
    }

    .resultados-header p {
        font-size: 10.5px;
    }

    .resultados-card {
        border-radius: 8px;
    }

    .resultados-card-header {
        min-height: 56px;
        padding: 8px 10px;
    }

    .resultados-card-title-icon {
        width: 34px;
        height: 34px;
        flex-basis: 34px;
        font-size: 13px;
    }

    .resultados-card-title h2 {
        font-size: 14px;
    }

    .resultados-card-title span {
        font-size: 9.5px;
    }

    .resultados-card-body {
        padding: 8px;
    }

    .resultados-table {
        min-width: 900px;
    }

}


/* ==========================================================
   IMPRESSÃO
   ========================================================== */

@media print {

    .main-header,
    .main-sidebar,
    .main-footer,
    .content-header {
        display: none !important;
    }

    .content {
        padding: 0 !important;
    }

    .resultados-card {
        box-shadow: none !important;
        border: 1px solid #dbe4ee !important;
    }

}

</style>

@stop


@section('js')

<script>

$(function () {

    $('#tabelaResultados').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        language: {
            url: "//cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"
        },

        order: [[0, 'desc']]

    });

});

</script>

@stop
