@extends('adminlte::page')

@section('title', 'Relatório de Atividades Externas')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-chart-bar text-primary mr-2"></i>
                Relatório de Atividades Externas
            </h1>

            <small class="text-muted">
                Atividades externas realizadas pela unidade
            </small>

        </div>

    </div>

@stop


@section('content')


{{-- =====================================================
     FILTROS
     ===================================================== --}}

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter mr-1"></i>

            Filtros

        </h3>

    </div>


    <form method="GET"
          action="{{ route('atividades_externas.relatorios.unidade') }}">

        <div class="card-body">

            <div class="row">


                {{-- DATA INICIAL --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="data_inicial">
                            Data inicial
                        </label>

                        <input
                            type="date"
                            name="data_inicial"
                            id="data_inicial"
                            class="form-control"
                            value="{{ $dataInicial }}"
                        >

                    </div>

                </div>


                {{-- DATA FINAL --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="data_final">
                            Data final
                        </label>

                        <input
                            type="date"
                            name="data_final"
                            id="data_final"
                            class="form-control"
                            value="{{ $dataFinal }}"
                        >

                    </div>

                </div>


                {{-- TIPO --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="tipo_atividade">
                            Tipo de atividade
                        </label>

                        <select
                            name="tipo_atividade"
                            id="tipo_atividade"
                            class="form-control"
                        >

                            <option value="">
                                Todos
                            </option>

                            <option value="CEJAM Meet"
                                {{ $tipoAtividade === 'CEJAM Meet' ? 'selected' : '' }}>
                                CEJAM Meet
                            </option>

                            <option value="Capacitação"
                                {{ $tipoAtividade === 'Capacitação' ? 'selected' : '' }}>
                                Capacitação
                            </option>

                            <option value="Outros"
                                {{ $tipoAtividade === 'Outros' ? 'selected' : '' }}>
                                Outros
                            </option>

                            <option value="Reunião"
                                {{ $tipoAtividade === 'Reunião' ? 'selected' : '' }}>
                                Reunião
                            </option>

                            <option value="Simpósio"
                                {{ $tipoAtividade === 'Simpósio' ? 'selected' : '' }}>
                                Simpósio
                            </option>

                        </select>

                    </div>

                </div>


                {{-- INSTITUIÇÃO --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="instituicao_responsavel">
                            Instituição Solicitante
                        </label>

                        <select
                            name="instituicao_responsavel"
                            id="instituicao_responsavel"
                            class="form-control"
                        >

                            <option value="">
                                Todas
                            </option>

                            <option value="CEJAM"
                                {{ $instituicaoResponsavel === 'CEJAM' ? 'selected' : '' }}>
                                CEJAM
                            </option>

                            <option value="Coordenadoria"
                                {{ $instituicaoResponsavel === 'Coordenadoria' ? 'selected' : '' }}>
                                Coordenadoria
                            </option>

                            <option value="Outros"
                                {{ $instituicaoResponsavel === 'Outros' ? 'selected' : '' }}>
                                Outros
                            </option>

                            <option value="SMS"
                                {{ $instituicaoResponsavel === 'SMS' ? 'selected' : '' }}>
                                SMS
                            </option>

                            <option value="STS"
                                {{ $instituicaoResponsavel === 'STS' ? 'selected' : '' }}>
                                STS
                            </option>

                        </select>

                    </div>

                </div>


                {{-- FUNÇÃO --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="funcao_id">
                            Função
                        </label>

                        <select
                            name="funcao_id"
                            id="funcao_id"
                            class="form-control"
                        >

                            <option value="">
                                Todas
                            </option>

                            @foreach($funcoes->sortBy('descricao') as $funcao)

                                <option
                                    value="{{ $funcao->id_funcao }}"
                                    {{ $funcaoId == $funcao->id_funcao ? 'selected' : '' }}
                                >
                                    {{ $funcao->descricao }}
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


                {{-- COLABORADOR --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="colaborador_id">
                            Colaborador
                        </label>

                        <select
                            name="colaborador_id"
                            id="colaborador_id"
                            class="form-control"
                        >

                            <option value="">
                                Todos
                            </option>

                            @foreach($colaboradores->sortBy('nome') as $colaborador)

                                <option
                                    value="{{ $colaborador->id_colab }}"
                                    {{ $colaboradorId == $colaborador->id_colab ? 'selected' : '' }}
                                >
                                    {{ $colaborador->nome }}
                                    @if($colaborador->cbo_descricao)
                                        - {{ $colaborador->cbo_descricao }}
                                    @endif
                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>


            </div>

        </div>


        <div class="card-footer">

            <button type="submit"
                    class="btn btn-primary">

                <i class="fas fa-search mr-1"></i>

                Consultar

            </button>


            <a href="{{ route('atividades_externas.relatorios.unidade') }}"
               class="btn btn-secondary">

                <i class="fas fa-eraser mr-1"></i>

                Limpar

            </a>

        </div>

    </form>

</div>



@php
    /*
     * Soma o tempo total da atividade + deslocamento
     * para cada profissional que participou.
     *
     * Exemplo:
     * atividade de 2h com 3 profissionais = 6h profissionais.
     */
    $horasPorProfissional = collect();

    foreach ($atividades as $atividade) {

        $minutosAtividadeProfissional = 0;

        if (
            $atividade->hora_inicio &&
            $atividade->hora_fim
        ) {

            $inicio = strtotime($atividade->hora_inicio);
            $fim = strtotime($atividade->hora_fim);

            if ($fim >= $inicio) {
                $minutosAtividadeProfissional =
                    (int)(($fim - $inicio) / 60);
            }
        }

        $minutosDeslocamentoProfissional = 0;

        if ($atividade->contabiliza_deslocamento) {

            $paresDeslocamento = [
                [
                    $atividade->hora_saida_unidade,
                    $atividade->hora_chegada_local
                ],
                [
                    $atividade->hora_saida_local,
                    $atividade->hora_retorno_unidade
                ]
            ];

            foreach ($paresDeslocamento as $par) {

                if (
                    !empty($par[0]) &&
                    !empty($par[1])
                ) {

                    $inicio = strtotime($par[0]);
                    $fim = strtotime($par[1]);

                    if ($fim >= $inicio) {

                        $minutosDeslocamentoProfissional +=
                            (int)(($fim - $inicio) / 60);
                    }
                }
            }
        }

        $minutosProfissional =
            $minutosAtividadeProfissional +
            $minutosDeslocamentoProfissional;

        foreach (
            $participantes->get(
                $atividade->id,
                collect()
            ) as $participante
        ) {

            $idColaborador = $participante->id_colab;

            if (!$horasPorProfissional->has($idColaborador)) {

                $horasPorProfissional->put(
                    $idColaborador,
                    [
                        'nome' => $participante->nome,
                        'funcao' => $participante->funcao_descricao,
                        'participacoes' => 0,
                        'minutos' => 0,
                    ]
                );
            }

            $profissional =
                $horasPorProfissional->get($idColaborador);

            $profissional['participacoes']++;
            $profissional['minutos'] += $minutosProfissional;

            $horasPorProfissional->put(
                $idColaborador,
                $profissional
            );
        }
    }

    $totalMinutosProfissionais =
        $horasPorProfissional->sum('minutos');

    $horasPorProfissional =
        $horasPorProfissional->sortBy('nome');
@endphp


{{-- =====================================================
     RESUMO
     ===================================================== --}}

<div class="row resumo-row">

    {{-- ATIVIDADES --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="resumo-card resumo-primary">
            <div class="resumo-conteudo">
                <span class="resumo-numero">{{ $totalAtividades }}</span>
                <span class="resumo-titulo">Atividades</span>
            </div>
            <div class="resumo-icone">
                <i class="fas fa-clipboard-list"></i>
            </div>
        </div>
    </div>

    {{-- PARTICIPANTES --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="resumo-card resumo-success">
            <div class="resumo-conteudo">
                <span class="resumo-numero">{{ $totalParticipantes }}</span>
                <span class="resumo-titulo">Participações</span>
            </div>
            <div class="resumo-icone">
                <i class="fas fa-users"></i>
            </div>
        </div>
    </div>

    {{-- HORAS DE ATIVIDADE --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="resumo-card resumo-info">
            <div class="resumo-conteudo">
                <span class="resumo-numero">
                    {{ intdiv($totalMinutosAtividade, 60) }}h
                    {{ $totalMinutosAtividade % 60 }}min
                </span>
                <span class="resumo-titulo">Horas de atividade</span>
            </div>
            <div class="resumo-icone">
                <i class="fas fa-clock"></i>
            </div>
        </div>
    </div>

    {{-- TOTAL POR PROFISSIONAL --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="resumo-card resumo-warning">
            <div class="resumo-conteudo">
                <span class="resumo-numero">
                    {{ intdiv($totalMinutosProfissionais, 60) }}h
                    {{ $totalMinutosProfissionais % 60 }}min
                </span>
                <span class="resumo-titulo">Total por profissional</span>
            </div>
            <div class="resumo-icone">
                <i class="fas fa-business-time"></i>
            </div>
        </div>
    </div>

</div>


{{-- =====================================================
     HORAS POR PROFISSIONAL
     ===================================================== --}}




<div class="card card-primary card-outline mb-3">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user-clock mr-1"></i>

            Horas por profissional

        </h3>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table
                id="tabelaHorasProfissionais"
                class="table table-bordered table-striped table-hover"
                style="width:100%;"
            >

                <thead>

                    <tr>

                        <th>Profissional</th>

                        <th>Função</th>

                        <th class="text-center">
                            Participações
                        </th>

                        <th class="text-center">
                            Total de horas
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach($horasPorProfissional as $profissional)

                        <tr>

                            <td>
                                <strong>
                                    {{ $profissional['nome'] }}
                                </strong>
                            </td>

                            <td>
                                {{ $profissional['funcao'] ?? '-' }}
                            </td>

                            <td class="text-center">
                                {{ $profissional['participacoes'] }}
                            </td>

                            <td class="text-center font-weight-bold">

                                {{ intdiv($profissional['minutos'], 60) }}h
                                {{ $profissional['minutos'] % 60 }}min

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>


{{-- =====================================================
     TABELA
     ===================================================== --}}

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list mr-1"></i>

            Atividades realizadas

        </h3>

    </div>


    <div class="card-body">

        <div class="table-responsive">

            <table
                id="tabelaAtividades"
                class="table table-bordered table-striped table-hover"
                style="width:100%;"
            >

                <thead>

                    <tr>

                        <th>Data</th>

                        <th>Atividade</th>

                        <th>Descrição</th>

                        <th>Instituição Solicitante</th>

                        <th>Profissional</th>

                        <th>Período</th>

                        <th>Horário</th>

                        <th>Atividade</th>

                        <th>Deslocamento</th>

                        <th>Total</th>

                    </tr>

                </thead>


                <tbody>

                    @foreach($atividades as $atividade)

                        @php
                            $participantesAtividade = $participantes->get(
                                $atividade->id,
                                collect()
                            );

                            // Mantém a atividade visível mesmo se não houver participante vinculado.
                            $linhasParticipantes = $participantesAtividade->isNotEmpty()
                                ? $participantesAtividade
                                : collect([null]);

                            $minutosAtividade = 0;

                            if (
                                $atividade->hora_inicio &&
                                $atividade->hora_fim
                            ) {

                                $inicio = strtotime(
                                    $atividade->hora_inicio
                                );

                                $fim = strtotime(
                                    $atividade->hora_fim
                                );

                                if ($fim >= $inicio) {

                                    $minutosAtividade =
                                        (int)(($fim - $inicio) / 60);

                                }

                            }


                            $minutosDeslocamento = 0;

                            if ($atividade->contabiliza_deslocamento) {

                                $pares = [

                                    [
                                        $atividade->hora_saida_unidade,
                                        $atividade->hora_chegada_local
                                    ],

                                    [
                                        $atividade->hora_saida_local,
                                        $atividade->hora_retorno_unidade
                                    ]

                                ];

                                foreach ($pares as $par) {

                                    if (
                                        !empty($par[0]) &&
                                        !empty($par[1])
                                    ) {

                                        $inicio = strtotime($par[0]);

                                        $fim = strtotime($par[1]);

                                        if ($fim >= $inicio) {

                                            $minutosDeslocamento +=
                                                (int)(($fim - $inicio) / 60);

                                        }

                                    }

                                }

                            }


                            $minutosTotal =
                                $minutosAtividade +
                                $minutosDeslocamento;

                        @endphp


                        @foreach($linhasParticipantes as $participanteLinha)

                        <tr>


                            {{-- DATA --}}

                            <td>

                                {{ $atividade->data?->format('d/m/Y') }}

                            </td>


                            {{-- TIPO DE ATIVIDADE --}}

                            <td>

                                <strong>
                                    {{ $atividade->tipo_atividade }}
                                </strong>

                            </td>


                            {{-- DESCRIÇÃO DA ATIVIDADE --}}

                            <td>

                                {{ $atividade->descricao_atividade ?: '—' }}

                            </td>


                            {{-- INSTITUIÇÃO --}}

                            <td>

                                {{ $atividade->instituicao_responsavel }}

                                @if(
                                    $atividade->instituicao_responsavel === 'Outros'
                                    && $atividade->outra_instituicao
                                )

                                    <br>

                                    <small class="text-muted">

                                        {{ $atividade->outra_instituicao }}

                                    </small>

                                @endif

                            </td>


                            {{-- PROFISSIONAL --}}

                            <td>

                                @if($participanteLinha)

                                    <strong>{{ $participanteLinha->nome }}</strong>

                                    @if($participanteLinha->funcao_descricao)
                                        <br>
                                        <small class="text-muted">
                                            Função: {{ $participanteLinha->funcao_descricao }}
                                        </small>
                                    @endif

                                @else

                                    <span class="text-muted">Nenhum participante</span>

                                @endif

                            </td>


                            {{-- PERÍODO --}}

                            <td>

                                {{ $atividade->periodo }}

                            </td>


                            {{-- HORÁRIO --}}

                            <td>

                                {{ substr($atividade->hora_inicio, 0, 5) }}

                                às

                                {{ substr($atividade->hora_fim, 0, 5) }}

                            </td>


                            {{-- HORAS ATIVIDADE --}}

                            <td class="text-center">

                                {{ intdiv($minutosAtividade, 60) }}h
                                {{ $minutosAtividade % 60 }}min

                            </td>


                            {{-- DESLOCAMENTO --}}

                            <td class="text-center">

                                @if($atividade->contabiliza_deslocamento)

                                    {{ intdiv($minutosDeslocamento, 60) }}h
                                    {{ $minutosDeslocamento % 60 }}min

                                @else

                                    <span class="text-muted">
                                        Não
                                    </span>

                                @endif

                            </td>


                            {{-- TOTAL --}}

                            <td class="text-center font-weight-bold">

                                {{ intdiv($minutosTotal, 60) }}h
                                {{ $minutosTotal % 60 }}min

                            </td>


                        </tr>

                        @endforeach

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>


@stop


@section('css')

<style>
    /* =========================================================
       PADRÃO SIS20 — MODERNO, COMPACTO E LEGÍVEL
       Somente apresentação — mantém filtros, cálculos e JS.
       ========================================================= */

    .content-header h1,
    .content-header .h1 {
        font-size: 22px;
        font-weight: 600;
        line-height: 1.2;
        margin-bottom: 2px !important;
    }

    .content-header small {
        font-size: 12px;
    }

    .card.card-outline {
        border-radius: 8px;
        overflow: hidden;
        margin-bottom: 10px !important;
        box-shadow: 0 1px 5px rgba(0,0,0,.06);
    }

    .card.card-outline .card-header {
        min-height: 44px;
        padding: 10px 13px;
        display: flex;
        align-items: center;
        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);
    }

    .card.card-outline .card-title {
        font-size: 14px;
        font-weight: 600;
        margin: 0;
    }

    .card.card-outline .card-title i {
        font-size: 12px;
    }

    .card.card-outline form .card-body {
        padding: 12px 13px 7px;
    }

    .card.card-outline label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 4px;
    }

    .card.card-outline .form-control {
        height: 36px;
        min-height: 36px;
        padding: 6px 9px;
        font-size: 12px;
        border-radius: 5px;
    }

    .card.card-outline .form-group {
        margin-bottom: 7px;
    }

    .card.card-outline form .card-footer {
        min-height: 48px;
        padding: 7px 13px;
        background: #fff;
        border-top: 1px solid rgba(0,0,0,.06);
    }

    .card.card-outline .card-footer .btn {
        height: 34px;
        min-height: 34px;
        padding: 7px 13px;
        font-size: 12px;
        border-radius: 5px;
    }

    /* =========================================================
       CARDS DE RESUMO
       ========================================================= */

    .resumo-row {
        margin-left: -5px;
        margin-right: -5px;
    }

    .resumo-row > [class*="col-"] {
        padding-left: 5px;
        padding-right: 5px;
    }

    .resumo-card {
        position: relative;
        min-height: 88px;
        margin-bottom: 10px;
        border-radius: 8px;
        overflow: hidden;
        background: #fff;
        border: 1px solid rgba(0,0,0,.06);
        box-shadow: 0 1px 5px rgba(0,0,0,.06);
        transition: transform .15s ease, box-shadow .15s ease;
    }

    .resumo-card:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 9px rgba(0,0,0,.09);
    }

    .resumo-card .resumo-conteudo {
        min-height: 88px;
        padding: 12px 52px 10px 13px;
    }

    .resumo-card .resumo-numero {
        display: block;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.1;
        margin-bottom: 5px;
        white-space: nowrap;
    }

    .resumo-card .resumo-titulo {
        display: block;
        font-size: 11px;
        font-weight: 600;
        color: #667085;
        line-height: 1.2;
    }

    .resumo-card .resumo-icone {
        position: absolute;
        right: 13px;
        top: 50%;
        transform: translateY(-50%);
        width: 35px;
        height: 35px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 15px;
        opacity: .95;
    }

    .resumo-primary {
        border-left: 3px solid #007bff;
    }

    .resumo-primary .resumo-numero,
    .resumo-primary .resumo-icone {
        color: #007bff;
    }

    .resumo-primary .resumo-icone {
        background: #eaf3ff;
    }

    .resumo-success {
        border-left: 3px solid #28a745;
    }

    .resumo-success .resumo-numero,
    .resumo-success .resumo-icone {
        color: #28a745;
    }

    .resumo-success .resumo-icone {
        background: #eaf8ee;
    }

    .resumo-info {
        border-left: 3px solid #17a2b8;
    }

    .resumo-info .resumo-numero,
    .resumo-info .resumo-icone {
        color: #17a2b8;
    }

    .resumo-info .resumo-icone {
        background: #e9f8fb;
    }

    .resumo-warning {
        border-left: 3px solid #f0ad00;
    }

    .resumo-warning .resumo-numero,
    .resumo-warning .resumo-icone {
        color: #d89500;
    }

    .resumo-warning .resumo-icone {
        background: #fff7df;
    }

    /* =========================================================
       TABELAS
       ========================================================= */

    .card.card-outline > .card-body {
        padding: 10px 13px 12px;
    }

    .table {
        margin-bottom: 0 !important;
        font-size: 12.5px;
    }

    .table th {
        vertical-align: middle;
        white-space: nowrap;
        padding: 8px 9px;
        font-size: 11.5px;
        font-weight: 600;
        background: #f3f7fb;
    }

    .table td {
        vertical-align: middle;
        padding: 8px 9px;
        line-height: 1.3;
    }

    .table tbody tr:hover {
        background: #f5f9ff;
    }

    .table td small {
        font-size: 11px;
    }

    /* DataTables */
    .dataTables_wrapper {
        width: 100%;
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 8px;
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        padding: 5px 8px;
        font-size: 12px;
        border-radius: 4px;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 5px;
        min-width: 190px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 8px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 3px;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        padding: 4px 8px !important;
    }

    @media (max-width: 991.98px) {
        .resumo-card .resumo-numero {
            font-size: 21px;
        }
    }

    @media (max-width: 767.98px) {
        .content-header h1,
        .content-header .h1 {
            font-size: 19px;
        }

        .card.card-outline form .card-footer > div {
            justify-content: flex-start !important;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            text-align: left;
            width: 100%;
        }

        .dataTables_wrapper .dataTables_filter input {
            width: calc(100% - 78px);
            min-width: 0;
        }

        .resumo-card {
            min-height: 82px;
        }

        .resumo-card .resumo-conteudo {
            min-height: 82px;
        }
    }
</style>

@stop


@section('js')

<script>

$(function () {

    $('#tabelaAtividades').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [
            [0, 'desc']
        ],

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        }

    });

    $('#tabelaHorasProfissionais').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [
            [0, 'asc']
        ],

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        }

    });

});

</script>

@stop