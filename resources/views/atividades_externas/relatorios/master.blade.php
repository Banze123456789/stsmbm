@extends('adminlte::page')

@section('title', 'Dashboard - Atividades Externas')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-chart-bar text-primary mr-2"></i>
                Dashboard - Atividades Externas
            </h1>

            <small class="text-muted">
                Dashboard e relatório das atividades externas das unidades CEJAM
            </small>

        </div>

    </div>

@stop


@section('content')

@php

    /*
     * =========================================================
     * UNIDADES CEJAM
     * =========================================================
     */

    $unidadesCejam = $unidades->filter(function ($unidade) {

        return strtolower(
            trim((string) ($unidade->os ?? ''))
        ) === 'cejam';

    });


    /*
     * =========================================================
     * ATIVIDADES CEJAM
     * =========================================================
     */

    $atividadesCejam = $atividades->filter(function ($atividade) {

        return strtolower(
            trim((string) ($atividade->unidade->os ?? ''))
        ) === 'cejam';

    });


    /*
     * =========================================================
     * FILTRO DE UNIDADE
     * =========================================================
     */

    if (request('unidade_id')) {

        $atividadesCejam = $atividadesCejam->filter(function ($atividade) {

            return (string) $atividade->unidade_id
                === (string) request('unidade_id');

        });

    }


    /*
     * =========================================================
     * FUNÇÃO PARA CALCULAR MINUTOS
     * =========================================================
     */

    $minutosEntre = function ($inicio, $fim) {

        if (!$inicio || !$fim) {
            return 0;
        }

        $inicio = strtotime((string) $inicio);
        $fim = strtotime((string) $fim);

        return $fim >= $inicio
            ? (int) (($fim - $inicio) / 60)
            : 0;

    };


    /*
     * =========================================================
     * FORMATAR HORAS
     * =========================================================
     */

    $formatarHoras = function ($minutos) {

        return sprintf(
            '%02d:%02d',
            intdiv((int) $minutos, 60),
            (int) $minutos % 60
        );

    };


    /*
     * =========================================================
     * TOTAIS
     * =========================================================
     */

    $totalAtividadesCejam =
        $atividadesCejam->count();

    $totalParticipantesCejam = 0;

    $totalMinutosAtividadeCejam = 0;

    $totalMinutosDeslocamentoCejam = 0;

    // Totais considerando cada profissional participante.
    $totalMinutosAtividadeProfissionais = 0;

    $totalMinutosDeslocamentoProfissionais = 0;

    $horasPorProfissional = collect();


    /*
     * =========================================================
     * AGRUPAMENTOS
     * =========================================================
     */

    $porUnidade = [];

    $porTipo = [];

    $porInstituicao = [];

    $porFuncao = [];


    /*
     * =========================================================
     * PROCESSAMENTO
     * =========================================================
     */

    foreach ($atividadesCejam as $atividade) {

        $minAtividade = $minutosEntre(
            $atividade->hora_inicio,
            $atividade->hora_fim
        );


        $minDeslocamento = 0;


        if ($atividade->contabiliza_deslocamento) {

            $minDeslocamento =
                $minutosEntre(
                    $atividade->hora_saida_unidade,
                    $atividade->hora_chegada_local
                )
                +
                $minutosEntre(
                    $atividade->hora_saida_local,
                    $atividade->hora_retorno_unidade
                );

        }


        /*
         * Horas calculadas
         */

        $atividade->master_minutos_atividade =
            $minAtividade;

        $atividade->master_minutos_deslocamento =
            $minDeslocamento;

        $atividade->master_minutos_total =
            $minAtividade + $minDeslocamento;


        $atividade->master_horas_atividade =
            $formatarHoras($minAtividade);

        $atividade->master_horas_deslocamento =
            $formatarHoras($minDeslocamento);

        $atividade->master_horas_total =
            $formatarHoras(
                $minAtividade + $minDeslocamento
            );


        $totalMinutosAtividadeCejam +=
            $minAtividade;

        $totalMinutosDeslocamentoCejam +=
            $minDeslocamento;


        /*
         * Participantes
         */

        $participantesAtividade =
            $participantes->get(
                $atividade->id,
                collect()
            );


        $quantidadeParticipantes =
            $participantesAtividade->count();

        $totalParticipantesCejam +=
            $quantidadeParticipantes;

        // Cada profissional recebe a carga integral da atividade
        // e do deslocamento correspondente.
        $totalMinutosAtividadeProfissionais +=
            $minAtividade * $quantidadeParticipantes;

        $totalMinutosDeslocamentoProfissionais +=
            $minDeslocamento * $quantidadeParticipantes;

        foreach ($participantesAtividade as $participante) {

            $idColaborador = $participante->id_colab;

            if (!$horasPorProfissional->has($idColaborador)) {

                $horasPorProfissional->put(
                    $idColaborador,
                    [
                        'nome' => $participante->nome,
                        'funcao' => $participante->funcao_descricao,
                        'participacoes' => 0,
                        'minutos_atividade' => 0,
                        'minutos_deslocamento' => 0,
                        'minutos' => 0,
                    ]
                );
            }

            $profissional =
                $horasPorProfissional->get($idColaborador);

            $profissional['participacoes']++;
            $profissional['minutos_atividade'] += $minAtividade;
            $profissional['minutos_deslocamento'] += $minDeslocamento;
            $profissional['minutos'] +=
                $minAtividade + $minDeslocamento;

            $horasPorProfissional->put(
                $idColaborador,
                $profissional
            );
        }


        /*
         * Por unidade
         */

        $nomeUnidade =
            $atividade->unidade->unidade
            ?? 'Unidade não informada';


        $porUnidade[$nomeUnidade] =
            ($porUnidade[$nomeUnidade] ?? 0) + 1;


        /*
         * Por tipo
         */

        $tipo =
            $atividade->tipo_atividade
            ?: 'Não informado';


        $porTipo[$tipo] =
            ($porTipo[$tipo] ?? 0) + 1;


        /*
         * Por instituição
         */

        $instituicao =
            $atividade->instituicao_responsavel
            ?: 'Não informado';


        $porInstituicao[$instituicao] =
            ($porInstituicao[$instituicao] ?? 0) + 1;


        /*
         * Por Função
         */

        foreach ($participantesAtividade as $participante) {

            $funcao =
                $participante->funcao_descricao
                ?: 'Função não informada';


            $porFuncao[$funcao] =
                ($porFuncao[$funcao] ?? 0) + 1;

        }

    }


    /*
     * =========================================================
     * ORDENAÇÃO
     * =========================================================
     */

    arsort($porUnidade);

    arsort($porTipo);

    arsort($porInstituicao);

    arsort($porFuncao);


    /*
     * =========================================================
     * TOTAL GERAL
     * =========================================================
     */

    $totalMinutosProfissionais =
        $totalMinutosAtividadeProfissionais
        +
        $totalMinutosDeslocamentoProfissionais;

    $horasPorProfissional =
        $horasPorProfissional->sortBy('nome');

    // Mantém o total geral do relatório alinhado ao total por profissional.
    $totalMinutosCejam =
        $totalMinutosProfissionais;


    /*
     * =========================================================
     * UNIDADES COM ATIVIDADE
     * =========================================================
     */

    $unidadesComAtividade =
        $atividadesCejam
            ->pluck('unidade_id')
            ->unique()
            ->count();

@endphp


{{-- =========================================================
     FILTROS
     ========================================================= --}}

<div class="card card-primary card-outline mb-3">

    <div class="card-header py-2">

        <h3 class="card-title">

            <i class="fas fa-filter mr-1"></i>

            Filtros

        </h3>

    </div>


    <form
        method="GET"
        action="{{ route('atividades_externas.master') }}"
        autocomplete="off"
    >

        <div class="card-body pb-2">

            <div class="row">


                {{-- =================================================
                     DATA INICIAL
                     ================================================= --}}

                <div class="col-12 col-md-2">

                    <div class="form-group">

                        <label>
                            Data inicial
                        </label>

                        <input
                            type="date"
                            name="data_inicial"
                            class="form-control form-control-sm"
                            value="{{ request('data_inicial', $dataInicial) }}"
                        >

                    </div>

                </div>


                {{-- =================================================
                     DATA FINAL
                     ================================================= --}}

                <div class="col-12 col-md-2">

                    <div class="form-group">

                        <label>
                            Data final
                        </label>

                        <input
                            type="date"
                            name="data_final"
                            class="form-control form-control-sm"
                            value="{{ request('data_final', $dataFinal) }}"
                        >

                    </div>

                </div>


                {{-- =================================================
                     UNIDADE CEJAM
                     ================================================= --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label>
                            Unidade CEJAM
                        </label>


                        <div class="autocomplete-wrapper">


                            <input
                                type="text"
                                id="unidade_filtro"
                                class="form-control form-control-sm filtro-digitavel"
                                placeholder="Digite o nome da unidade..."
                                autocomplete="off"
                                value="{{ optional($unidadesCejam->firstWhere('idunidade', request('unidade_id')))->unidade }}"
                            >


                            <input
                                type="hidden"
                                name="unidade_id"
                                id="unidade_id"
                                value="{{ request('unidade_id') }}"
                            >


                            <div
                                id="lista_unidades_cejam"
                                class="autocomplete-list"
                            >

                                @foreach($unidadesCejam->sortBy('unidade', SORT_NATURAL | SORT_FLAG_CASE) as $unidade)

                                    <div
                                        class="autocomplete-option"
                                        data-label="{{ $unidade->unidade }}"
                                        data-value="{{ $unidade->idunidade }}"
                                    >
                                        {{ $unidade->unidade }}
                                    </div>

                                @endforeach

                            </div>


                        </div>

                    </div>

                </div>


                {{-- =================================================
                     TIPO
                     ================================================= --}}

                <div class="col-12 col-md-2">

                    <div class="form-group">

                        <label>
                            Tipo
                        </label>


                        <div class="autocomplete-wrapper">


                            <input
                                type="text"
                                id="tipo_atividade_filtro"
                                class="form-control form-control-sm filtro-digitavel"
                                placeholder="Digite o tipo..."
                                autocomplete="off"
                                value="{{ request('tipo_atividade') }}"
                            >


                            <input
                                type="hidden"
                                name="tipo_atividade"
                                id="tipo_atividade"
                                value="{{ request('tipo_atividade') }}"
                            >


                            <div
                                id="lista_tipos_atividade"
                                class="autocomplete-list"
                            >

                                @foreach([
                                    'Capacitação',
                                    'CEJAM Meet',
                                    'ONA',
                                    'Outros',
                                    'Reunião',
                                    'Simpósio'
                                ] as $tipo)

                                    <div
                                        class="autocomplete-option"
                                        data-label="{{ $tipo }}"
                                        data-value="{{ $tipo === 'CEJAM Meet' ? 'CEJAM METT' : $tipo }}"
                                    >
                                        {{ $tipo }}
                                    </div>

                                @endforeach

                            </div>


                        </div>

                    </div>

                </div>


                {{-- =================================================
                     INSTITUIÇÃO
                     ================================================= --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label>
                            Instituição responsável
                        </label>


                        <div class="autocomplete-wrapper">


                            <input
                                type="text"
                                id="instituicao_filtro"
                                class="form-control form-control-sm filtro-digitavel"
                                placeholder="Digite a instituição..."
                                autocomplete="off"
                                value="{{ request('instituicao_responsavel') }}"
                            >


                            <input
                                type="hidden"
                                name="instituicao_responsavel"
                                id="instituicao_responsavel"
                                value="{{ request('instituicao_responsavel') }}"
                            >


                            <div
                                id="lista_instituicoes"
                                class="autocomplete-list"
                            >

                                @foreach([
                                    'CEJAM SEDE',
                                    'Coordenadoria',
                                    'CTA',
                                    'Outros',
                                    'SMS',
                                    'STS',
                                    'UVIS'
                                ] as $instituicao)

                                    <div
                                        class="autocomplete-option"
                                        data-label="{{ $instituicao }}"
                                        data-value="{{ $instituicao }}"
                                    >
                                        {{ $instituicao }}
                                    </div>

                                @endforeach

                            </div>


                        </div>

                    </div>

                </div>


                {{-- =================================================
                     MODALIDADE
                     ================================================= --}}

                <div class="col-12 col-md-2">

                    <div class="form-group">

                        <label>
                            Modalidade
                        </label>

                        <select
                            name="modalidade"
                            id="modalidade"
                            class="form-control form-control-sm"
                        >

                            <option value="">
                                Todas
                            </option>

                            <option value="Online"
                                {{ request('modalidade') === 'Online' ? 'selected' : '' }}>
                                Online
                            </option>

                            <option value="Presencial"
                                {{ request('modalidade') === 'Presencial' ? 'selected' : '' }}>
                                Presencial
                            </option>

                        </select>

                    </div>

                </div>


                {{-- =================================================
                     FUNÇÃO
                     ================================================= --}}

                <div class="col-12 col-md-4">

                    <div class="form-group">

                        <label>
                            Função
                        </label>

                        <div class="autocomplete-wrapper">

                            <input
                                type="text"
                                id="funcao_filtro"
                                class="form-control form-control-sm filtro-digitavel"
                                placeholder="Digite a função..."
                                autocomplete="off"
                                value="{{ optional($funcoes->firstWhere('id_funcao', request('funcao_id')))->descricao }}"
                            >

                            <input
                                type="hidden"
                                name="funcao_id"
                                id="funcao_id"
                                value="{{ request('funcao_id') }}"
                            >

                            <div
                                id="lista_funcoes"
                                class="autocomplete-list"
                            >

                                @foreach($funcoes->sortBy('descricao', SORT_NATURAL | SORT_FLAG_CASE) as $funcao)

                                    <div
                                        class="autocomplete-option"
                                        data-label="{{ $funcao->descricao }}"
                                        data-value="{{ $funcao->id_funcao }}"
                                    >
                                        {{ $funcao->descricao }}
                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                </div>


            </div>

        </div>


        <div class="card-footer py-2">

            <button
                type="submit"
                class="btn btn-primary btn-sm"
            >

                <i class="fas fa-search mr-1"></i>

                Filtrar

            </button>


            <a
                href="{{ route('atividades_externas.master') }}"
                class="btn btn-secondary btn-sm"
            >

                <i class="fas fa-eraser mr-1"></i>

                Limpar

            </a>



        </div>

    </form>

</div>



{{-- =========================================================
     DASHBOARD
     ========================================================= --}}

<div class="section-title">

    <h5 class="font-weight-bold mb-1">

        <i class="fas fa-tachometer-alt text-primary mr-2"></i>

        Dashboard

    </h5>

    <small class="text-muted">

        Visão consolidada das atividades externas
        das unidades CEJAM.

    </small>

</div>



{{-- =========================================================
     CARDS PRINCIPAIS
     ========================================================= --}}

<div class="row">


    {{-- ATIVIDADES --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>
                    {{ number_format($totalAtividadesCejam, 0, ',', '.') }}
                </h3>

                <p>
                    Atividades
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-calendar-check"></i>

            </div>

        </div>

    </div>


    {{-- PARTICIPAÇÕES --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>
                    {{ number_format($totalParticipantesCejam, 0, ',', '.') }}
                </h3>

                <p>
                    Participações
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-users"></i>

            </div>

        </div>

    </div>


    {{-- HORAS DE ATIVIDADE --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>
                    {{ $formatarHoras($totalMinutosAtividadeProfissionais) }}
                </h3>

                <p>
                    Horas de atividade
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-clock"></i>

            </div>

        </div>

    </div>


    {{-- TOTAL CONTABILIZADO --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>
                    {{ $formatarHoras($totalMinutosProfissionais) }}
                </h3>

                <p>
                    Total contabilizado
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-stopwatch"></i>

            </div>

        </div>

    </div>


</div>



{{-- =========================================================
     CARDS COMPLEMENTARES
     ========================================================= --}}

<div class="row">


    {{-- DESLOCAMENTO --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="info-box">

            <span class="info-box-icon bg-secondary">

                <i class="fas fa-route"></i>

            </span>

            <div class="info-box-content">

                <span class="info-box-text">
                    Deslocamento
                </span>

                <span class="info-box-number">

                    {{ $formatarHoras(
                        $totalMinutosDeslocamentoProfissionais
                    ) }}

                </span>

            </div>

        </div>

    </div>


    {{-- UNIDADES COM ATIVIDADE --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="info-box">

            <span class="info-box-icon bg-primary">

                <i class="fas fa-building"></i>

            </span>

            <div class="info-box-content">

                <span class="info-box-text">
                    Unidades com atividade
                </span>

                <span class="info-box-number">

                    {{ number_format(
                        $unidadesComAtividade,
                        0,
                        ',',
                        '.'
                    ) }}

                </span>

            </div>

        </div>

    </div>


    {{-- UNIDADES CEJAM --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="info-box">

            <span class="info-box-icon bg-success">

                <i class="fas fa-city"></i>

            </span>

            <div class="info-box-content">

                <span class="info-box-text">
                    Unidades CEJAM
                </span>

                <span class="info-box-number">

                    {{ number_format(
                        $unidadesCejam->count(),
                        0,
                        ',',
                        '.'
                    ) }}

                </span>

            </div>

        </div>

    </div>


    {{-- HORAS TOTAIS --}}

    <div class="col-12 col-sm-6 col-lg-3">

        <div class="info-box">

            <span class="info-box-icon bg-info">

                <i class="fas fa-business-time"></i>

            </span>

            <div class="info-box-content">

                <span class="info-box-text">
                    Horas totais
                </span>

                <span class="info-box-number">

                    {{ $formatarHoras($totalMinutosProfissionais) }}

                </span>

            </div>

        </div>

    </div>


</div>



{{-- =========================================================
     HORAS POR PROFISSIONAL
     ========================================================= --}}

<div class="card card-primary card-outline mb-3">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user-clock mr-1"></i>

            Horas por profissional

        </h3>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table
                id="tabelaHorasProfissionaisMaster"
                class="table table-sm table-bordered table-hover mb-0"
            >

                <thead class="thead-light">

                    <tr>

                        <th>Profissional</th>
                        <th>Função</th>
                        <th class="text-center">Participações</th>
                        <th class="text-center">Horas de atividade</th>
                        <th class="text-center">Deslocamento</th>
                        <th class="text-center">Total de horas</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($horasPorProfissional as $profissional)

                        <tr>

                            <td>
                                <strong>{{ $profissional['nome'] }}</strong>
                            </td>


                            <td>{{ $profissional['funcao'] ?? '-' }}</td>

                            <td class="text-center">
                                {{ $profissional['participacoes'] }}
                            </td>

                            <td class="text-center text-nowrap">
                                {{ $formatarHoras($profissional['minutos_atividade']) }}
                            </td>

                            <td class="text-center text-nowrap">
                                {{ $formatarHoras($profissional['minutos_deslocamento']) }}
                            </td>

                            <td class="text-center text-nowrap font-weight-bold">
                                {{ $formatarHoras($profissional['minutos']) }}
                            </td>

                        </tr>


                    @empty

                        <tr>
                            <td colspan="6" class="text-center text-muted py-3">
                                Nenhum profissional encontrado.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

                @if($horasPorProfissional->isNotEmpty())

                    <tfoot class="font-weight-bold">

                        <tr>
                            <td colspan="3" class="text-right">Totais:</td>
                            <td class="text-center">
                                {{ $formatarHoras($totalMinutosAtividadeProfissionais) }}
                            </td>
                            <td class="text-center">
                                {{ $formatarHoras($totalMinutosDeslocamentoProfissionais) }}
                            </td>
                            <td class="text-center">
                                {{ $formatarHoras($totalMinutosProfissionais) }}
                            </td>
                        </tr>

                    </tfoot>

                @endif

            </table>

        </div>

    </div>

</div>


{{-- =========================================================
     GRÁFICOS
     ========================================================= --}}

<div class="row">


    {{-- POR UNIDADE --}}

    <div class="col-12 col-lg-6">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-building mr-1"></i>

                    Atividades por unidade

                </h3>

            </div>

            <div class="card-body">

                <div class="chart-container">

                    <canvas id="chartUnidades"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- POR TIPO --}}

    <div class="col-12 col-lg-6">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-tags mr-1"></i>

                    Atividades por tipo

                </h3>

            </div>

            <div class="card-body">

                <div class="chart-container">

                    <canvas id="chartTipos"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- POR INSTITUIÇÃO --}}

    <div class="col-12 col-lg-6">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-landmark mr-1"></i>

                    Atividades por instituição

                </h3>

            </div>

            <div class="card-body">

                <div class="chart-container">

                    <canvas id="chartInstituicoes"></canvas>

                </div>

            </div>

        </div>

    </div>


    {{-- POR FUNÇÃO --}}

    <div class="col-12 col-lg-6">

        <div class="card">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-user-md mr-1"></i>

                    Participações por Função

                </h3>

            </div>

            <div class="card-body">

                <div class="chart-container">

                    <canvas id="chartFuncao"></canvas>

                </div>

            </div>

        </div>

    </div>


</div>



{{-- =========================================================
     RELATÓRIO DETALHADO
     ========================================================= --}}

<div class="section-title mb-3">

    <h5 class="font-weight-bold mb-1">

        <i class="fas fa-list text-primary mr-2"></i>

        Relatório detalhado

    </h5>

    <small class="text-muted">

        Atividades externas das unidades CEJAM.

    </small>

</div>



<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-table mr-1"></i>

            Atividades Externas

        </h3>


        <div class="card-tools">

            <a
                href="{{ route('atividades_externas.master.excel', request()->query()) }}"
                class="btn btn-success btn-sm mr-2"
                title="Exportar relatório para Excel"
            >
                <i class="fas fa-file-excel mr-1"></i>
                Exportar Excel
            </a>

            <span class="badge badge-primary">

                {{ number_format(
                    $totalAtividadesCejam,
                    0,
                    ',',
                    '.'
                ) }}

                registros

            </span>

        </div>

    </div>


    <div class="card-body p-0">

        <div class="table-responsive">

            <table
                id="tabelaMasterAtividades"
                class="table table-sm table-bordered table-hover mb-0"
            >

                <thead class="thead-light">

                    <tr>

                        <th>
                            Data
                        </th>

                        <th>
                            Unidade
                        </th>

                        <th>
                            Atividade
                        </th>

                        <th>
                            Descrição
                        </th>

                        <th>
                            Modalidade
                        </th>

                        <th>
                            Instituição
                        </th>

                        <th>
                            Período
                        </th>

                        <th>
                            Profissional
                        </th>

                        <th>
                            Atividade / profissional
                        </th>

                        <th>
                            Deslocamento / profissional
                        </th>

                        <th>
                            Total profissional
                        </th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($atividadesCejam as $atividade)

                        @php
                            $participantesAtividade = $participantes->get(
                                $atividade->id,
                                collect()
                            );

                            // Uma linha por profissional; mantém atividade sem participante visível.
                            $linhasParticipantes = $participantesAtividade->isNotEmpty()
                                ? $participantesAtividade
                                : collect([null]);
                        @endphp

                        @foreach($linhasParticipantes as $participanteLinha)

                        <tr>


                            {{-- DATA --}}

                            <td class="text-nowrap">

                                {{ optional(
                                    $atividade->data
                                )->format('d/m/Y') }}

                            </td>


                            {{-- UNIDADE --}}

                            <td>

                                {{
                                    $atividade->unidade->unidade
                                    ?? 'Unidade não informada'
                                }}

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


                            {{-- MODALIDADE --}}

                            <td class="text-center text-nowrap">

                                {{ $atividade->modalidade ?: 'Não informada' }}

                            </td>


                            {{-- INSTITUIÇÃO --}}

                            <td>

                                {{
                                    $atividade->instituicao_responsavel
                                }}


                                @if(
                                    $atividade->instituicao_responsavel === 'Outros'
                                    &&
                                    $atividade->outra_instituicao
                                )

                                    <div class="small text-muted">

                                        {{
                                            $atividade->outra_instituicao
                                        }}

                                    </div>

                                @endif

                            </td>


                            {{-- PERÍODO --}}

                            <td class="text-nowrap">

                                {{ $atividade->periodo }}

                                <div class="small text-muted">

                                    {{
                                        substr(
                                            (string) $atividade->hora_inicio,
                                            0,
                                            5
                                        )
                                    }}

                                    -

                                    {{
                                        substr(
                                            (string) $atividade->hora_fim,
                                            0,
                                            5
                                        )
                                    }}

                                </div>

                            </td>


                            {{-- PROFISSIONAL --}}

                            <td style="min-width:250px;">

                                @if($participanteLinha)

                                    <i class="fas fa-user text-muted mr-1"></i>
                                    {{ $participanteLinha->nome }}

                                    @if($participanteLinha->funcao_descricao)
                                        <span class="badge badge-light ml-1">
                                            Função: {{ $participanteLinha->funcao_descricao }}
                                        </span>
                                    @endif

                                @else

                                    <span class="text-muted">Nenhum participante</span>

                                @endif

                            </td>


                            @php
                                // Nesta linha há somente um profissional:
                                // ele recebe a carga integral da atividade e do deslocamento.
                                $minutosTotalProfissionaisAtividade =
                                    $atividade->master_minutos_atividade
                                    +
                                    $atividade->master_minutos_deslocamento;
                            @endphp


                            {{-- HORAS ATIVIDADE POR PROFISSIONAL --}}

                            <td class="text-center text-nowrap">

                                {{ $atividade->master_horas_atividade }}

                            </td>


                            {{-- DESLOCAMENTO --}}

                            <td class="text-center text-nowrap">

                                {{ $atividade->master_horas_deslocamento }}

                            </td>


                            {{-- TOTAL PROFISSIONAL --}}

                            <td class="text-center text-nowrap font-weight-bold">

                                {{ $formatarHoras($minutosTotalProfissionaisAtividade) }}

                            </td>


                        </tr>

                        @endforeach

                    @empty

                        <tr>

                            <td
                                colspan="11"
                                class="text-center text-muted py-4"
                            >

                                <i class="fas fa-info-circle mr-1"></i>

                                Nenhuma atividade encontrada
                                para os filtros informados.

                            </td>

                        </tr>

                    @endforelse

                </tbody>


                @if($atividadesCejam->isNotEmpty())

                    <tfoot class="font-weight-bold">

                        <tr>

                            <td
                                colspan="8"
                                class="text-right"
                            >

                                Totais:

                            </td>


                            <td class="text-center">

                                {{
                                    $formatarHoras(
                                        $totalMinutosAtividadeProfissionais
                                    )
                                }}

                            </td>


                            <td class="text-center">

                                {{
                                    $formatarHoras(
                                        $totalMinutosDeslocamentoProfissionais
                                    )
                                }}

                            </td>


                            <td class="text-center">

                                {{
                                    $formatarHoras(
                                        $totalMinutosProfissionais
                                    )
                                }}

                            </td>

                        </tr>

                    </tfoot>

                @endif

            </table>

        </div>

    </div>

</div>


@stop



@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

$(function () {


    /*
     * =====================================================
     * AUTOCOMPLETE
     * =====================================================
     */

    function configurarAutocomplete(
        inputId,
        hiddenId
    ) {

        const input =
            document.getElementById(inputId);

        const hidden =
            document.getElementById(hiddenId);


        if (!input || !hidden) {

            return;

        }


        const listaId =
            input.getAttribute('data-lista');


        const lista =
            listaId
                ? document.getElementById(listaId)
                : null;


        if (!lista) {

            return;

        }


        const opcoes =
            Array.from(
                lista.querySelectorAll(
                    '.autocomplete-option'
                )
            );


        /*
         * -------------------------------------------------
         * ABRIR AO CLICAR
         * -------------------------------------------------
         */

        input.addEventListener(
            'focus',
            function () {

                atualizarLista();

            }
        );


        /*
         * -------------------------------------------------
         * FILTRAR AO DIGITAR
         * -------------------------------------------------
         */

        input.addEventListener(
            'input',
            function () {

                /*
                 * O texto foi alterado manualmente.
                 * Portanto, o valor anterior não pode
                 * continuar sendo utilizado como ID.
                 */

                hidden.value = '';

                atualizarLista();

            }
        );


        /*
         * -------------------------------------------------
         * ATUALIZAR LISTA
         * -------------------------------------------------
         */

        function atualizarLista() {

            const termo =
                input.value
                    .trim()
                    .toLowerCase();


            let encontrados = 0;


            opcoes.forEach(
                function (opcao) {

                    const texto =
                        (
                            opcao.getAttribute(
                                'data-label'
                            )
                            ||
                            opcao.textContent
                        )
                        .trim()
                        .toLowerCase();


                    const corresponde =
                        !termo
                        ||
                        texto.includes(termo);


                    if (
                        corresponde
                        &&
                        encontrados < 30
                    ) {

                        opcao.style.display =
                            'block';

                        encontrados++;

                    } else {

                        opcao.style.display =
                            'none';

                    }

                }
            );


            if (encontrados > 0) {

                lista.style.display =
                    'block';

            } else {

                lista.style.display =
                    'none';

            }

        }


        /*
         * -------------------------------------------------
         * SELECIONAR OPÇÃO
         * -------------------------------------------------
         */

        opcoes.forEach(
            function (opcao) {

                opcao.addEventListener(
                    'mousedown',
                    function (event) {

                        event.preventDefault();


                        const label =
                            opcao.getAttribute(
                                'data-label'
                            );


                        const value =
                            opcao.getAttribute(
                                'data-value'
                            );


                        input.value =
                            label;


                        hidden.value =
                            value;


                        lista.style.display =
                            'none';

                    }
                );

            }
        );


        /*
         * -------------------------------------------------
         * FECHAR AO CLICAR FORA
         * -------------------------------------------------
         */

        document.addEventListener(
            'click',
            function (event) {

                const wrapper =
                    input.closest(
                        '.autocomplete-wrapper'
                    );


                if (
                    wrapper
                    &&
                    !wrapper.contains(
                        event.target
                    )
                ) {

                    lista.style.display =
                        'none';

                }

            }
        );

    }


    /*
     * =====================================================
     * UNIDADE
     * =====================================================
     */

    const unidadeInput =
        document.getElementById(
            'unidade_filtro'
        );


    if (unidadeInput) {

        unidadeInput.setAttribute(
            'data-lista',
            'lista_unidades_cejam'
        );

    }


    configurarAutocomplete(
        'unidade_filtro',
        'unidade_id'
    );


    /*
     * =====================================================
     * TIPO
     * =====================================================
     */

    const tipoInput =
        document.getElementById(
            'tipo_atividade_filtro'
        );


    if (tipoInput) {

        tipoInput.setAttribute(
            'data-lista',
            'lista_tipos_atividade'
        );

    }


    configurarAutocomplete(
        'tipo_atividade_filtro',
        'tipo_atividade'
    );


    /*
     * =====================================================
     * INSTITUIÇÃO
     * =====================================================
     */

    const instituicaoInput =
        document.getElementById(
            'instituicao_filtro'
        );


    if (instituicaoInput) {

        instituicaoInput.setAttribute(
            'data-lista',
            'lista_instituicoes'
        );

    }


    configurarAutocomplete(
        'instituicao_filtro',
        'instituicao_responsavel'
    );


    /*
     * =====================================================
     * FUNÇÃO
     * =====================================================
     */

    const funcaoInput =
        document.getElementById(
            'funcao_filtro'
        );

    if (funcaoInput) {

        funcaoInput.setAttribute(
            'data-lista',
            'lista_funcoes'
        );

    }

    configurarAutocomplete(
        'funcao_filtro',
        'funcao_id'
    );



    /*
     * =====================================================
     * GRÁFICOS
     * =====================================================
     */

    function criarGrafico(
        id,
        tipo,
        labels,
        data
    ) {

        const elemento =
            document.getElementById(id);


        if (
            !elemento
            ||
            !labels.length
        ) {

            return;

        }


        new Chart(
            elemento.getContext('2d'),
            {

                type: tipo,

                data: {

                    labels: labels,

                    datasets: [

                        {

                            data: data,

                            borderWidth: 1

                        }

                    ]

                },


                options: {

                    responsive: true,

                    maintainAspectRatio: false,

                    plugins: {

                        legend: {

                            display:
                                tipo !== 'bar'

                        }

                    },


                    scales:

                        tipo === 'bar'

                            ? {

                                y: {

                                    beginAtZero: true,

                                    ticks: {

                                        precision: 0

                                    }

                                }

                            }

                            : {}

                }

            }

        );

    }


    criarGrafico(
        'chartUnidades',
        'bar',
        @json(array_keys($porUnidade)),
        @json(array_values($porUnidade))
    );


    criarGrafico(
        'chartTipos',
        'doughnut',
        @json(array_keys($porTipo)),
        @json(array_values($porTipo))
    );


    criarGrafico(
        'chartInstituicoes',
        'doughnut',
        @json(array_keys($porInstituicao)),
        @json(array_values($porInstituicao))
    );


    criarGrafico(
        'chartFuncao',
        'bar',
        @json(array_keys($porFuncao)),
        @json(array_values($porFuncao))
    );


});

</script>

@stop



@section('css')

<style>
    /* =====================================================
       DASHBOARD MODERNO - SOMENTE VISUAL
       ===================================================== */

    :root {
        --dash-primary: #2563eb;
        --dash-primary-dark: #1d4ed8;
        --dash-bg: #f4f7fb;
        --dash-border: #e5eaf2;
        --dash-text: #17345f;
        --dash-muted: #718096;
        --dash-radius: 14px;
        --dash-shadow: 0 3px 16px rgba(15, 23, 42, .06);
    }

    /* FUNDO E ESPAÇAMENTO */
    .content-wrapper {
        background: var(--dash-bg);
    }

    .content-header {
        padding-top: 18px;
        padding-bottom: 12px;
    }

    .content-header h1 {
        color: var(--dash-text);
        font-size: 1.65rem;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .content-header h1 .text-primary {
        color: var(--dash-primary) !important;
    }

    .content-header small {
        color: var(--dash-muted) !important;
        font-size: .86rem;
    }

    /* TÍTULOS DE SEÇÃO */
    .section-title {
        border: 0;
        padding: 4px 2px 8px 2px;
        margin-bottom: 10px;
    }

    .section-title h5 {
        color: var(--dash-text);
        font-size: 1rem;
        letter-spacing: -.01em;
    }

    .section-title h5 i {
        color: var(--dash-primary) !important;
    }

    .section-title small {
        color: var(--dash-muted) !important;
    }

    /* CARDS GERAIS */
    .card {
        border: 1px solid var(--dash-border);
        border-radius: var(--dash-radius);
        box-shadow: var(--dash-shadow);
        overflow: visible;
        background: #fff;
    }

    .card.card-outline {
        border-top-width: 1px;
    }

    .card.card-primary.card-outline {
        border-top: 3px solid var(--dash-primary);
    }

    .card-header {
        background: #fff;
        border-bottom: 1px solid var(--dash-border);
        padding: 13px 16px;
        border-radius: var(--dash-radius) var(--dash-radius) 0 0;
    }

    .card-header .card-title {
        color: var(--dash-text);
        font-weight: 700;
        font-size: .94rem;
    }

    .card-header .card-title i {
        color: var(--dash-primary);
    }

    .card-body {
        color: #334155;
    }

    /* =====================================================
       FILTROS
       ===================================================== */

    .card.card-primary.card-outline.mb-3 {
        border-top: 3px solid var(--dash-primary);
    }

    .card.card-primary.card-outline.mb-3 .card-header {
        padding: 12px 16px;
        background: linear-gradient(180deg, #fff, #fbfdff);
    }

    .card.card-primary.card-outline.mb-3 .card-title {
        font-size: .96rem;
    }

    .card.card-primary.card-outline.mb-3 .card-body {
        padding: 16px 18px 6px;
    }

    .card.card-primary.card-outline.mb-3 .card-footer {
        background: #fbfcfe;
        border-top: 1px solid var(--dash-border);
        padding: 11px 18px !important;
        border-radius: 0 0 var(--dash-radius) var(--dash-radius);
    }

    .form-group {
        margin-bottom: 12px;
    }

    .form-group label {
        display: block;
        margin-bottom: 5px;
        color: #344b6e;
        font-size: .73rem;
        font-weight: 700;
        text-transform: none;
    }

    .form-control,
    .custom-select,
    select.form-control {
        border: 1px solid #d8e0eb;
        border-radius: 8px;
        color: #334155;
        background-color: #fff;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-control.form-control-sm,
    select.form-control.form-control-sm {
        min-height: 36px;
        height: 36px;
        padding: .35rem .7rem;
        font-size: .78rem;
    }

    .form-control:focus,
    select.form-control:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .10);
    }

    .form-control::placeholder {
        color: #9aa8ba;
    }

    .btn {
        border-radius: 8px;
        font-weight: 600;
        transition: transform .12s ease, box-shadow .15s ease, background-color .15s ease;
    }

    .btn-sm {
        padding: .42rem .78rem;
        font-size: .76rem;
    }

    .btn-primary {
        background-color: var(--dash-primary);
        border-color: var(--dash-primary);
    }

    .btn-primary:hover {
        background-color: var(--dash-primary-dark);
        border-color: var(--dash-primary-dark);
        box-shadow: 0 4px 10px rgba(37, 99, 235, .20);
    }

    .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .autocomplete-wrapper {
        position: relative;
        width: 100%;
    }

    .autocomplete-list {
        display: none;
        position: absolute;
        z-index: 9999;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        width: 100%;
        background: #ffffff;
        opacity: 1;
        border: 1px solid #dbe3ee;
        border-radius: 9px;
        box-shadow: 0 12px 28px rgba(15, 23, 42, .13);
        overflow: hidden;
    }

    .autocomplete-option {
        display: block;
        width: 100%;
        padding: 9px 11px;
        background: #ffffff;
        color: #334155;
        font-size: .78rem;
        border-bottom: 1px solid #eef2f7;
        transition: background .12s ease, color .12s ease;
    }

    .autocomplete-option:hover {
        background: #eff6ff;
        color: var(--dash-primary);
    }

    /* =====================================================
       KPIs PRINCIPAIS
       ===================================================== */

    .small-box {
        position: relative;
        min-height: 112px;
        margin-bottom: 16px;
        border-radius: var(--dash-radius);
        border: 1px solid rgba(255,255,255,.35);
        box-shadow: 0 5px 18px rgba(15, 23, 42, .09);
        overflow: hidden;
    }

    .small-box .inner {
        padding: 18px 20px;
        position: relative;
        z-index: 2;
    }

    .small-box h3 {
        margin: 0 0 3px;
        font-size: 1.85rem;
        line-height: 1.15;
        font-weight: 750;
        letter-spacing: -.025em;
    }

    .small-box p {
        margin: 0;
        font-size: .78rem;
        font-weight: 600;
        opacity: .95;
    }

    .small-box .icon {
        top: 13px;
        right: 16px;
        opacity: .16;
        transition: transform .2s ease, opacity .2s ease;
    }

    .small-box .icon i {
        font-size: 12px;
    }

    .small-box:hover .icon {
        opacity: .22;
        transform: scale(1.05);
    }

    .small-box.bg-primary {
        background: linear-gradient(135deg, #2563eb, #3b82f6) !important;
    }

    .small-box.bg-info {
        background: linear-gradient(135deg, #0891b2, #22b8cf) !important;
    }

    .small-box.bg-success {
        background: linear-gradient(135deg, #16a34a, #22c55e) !important;
    }

    .small-box.bg-warning {
        background: linear-gradient(135deg, #f59e0b, #fbbf24) !important;
        color: #172033 !important;
    }

    /* =====================================================
       CARDS COMPLEMENTARES
       ===================================================== */

    .info-box {
        min-height: 82px;
        margin-bottom: 16px;
        border-radius: var(--dash-radius);
        border: 1px solid var(--dash-border);
        box-shadow: var(--dash-shadow);
        background: #fff;
        overflow: hidden;
    }

    .info-box .info-box-icon {
        width: 66px;
        min-width: 66px;
        border-radius: 0;
        font-size: 1.45rem;
        opacity: .96;
    }

    .info-box .info-box-content {
        padding: 10px 14px;
    }

    .info-box .info-box-text {
        color: #64748b;
        font-size: .72rem;
        font-weight: 600;
        text-transform: none;
    }

    .info-box .info-box-number {
        margin-top: 3px;
        color: #16345f;
        font-size: 1.25rem;
        font-weight: 750;
    }

    /* =====================================================
       GRÁFICOS
       ===================================================== */

    .row > [class*="col-"] > .card {
        height: calc(100% - 16px);
        margin-bottom: 16px;
    }

    .chart-container {
        position: relative;
        height: 285px;
    }

    .card:has(.chart-container) {
        border-radius: var(--dash-radius);
    }

    .card:has(.chart-container) .card-header {
        min-height: 48px;
        display: flex;
        align-items: center;
    }

    .card:has(.chart-container) .card-body {
        padding: 12px 16px 16px;
    }

    /* =====================================================
       RELATÓRIO
       ===================================================== */

    .card.card-primary.card-outline .card-tools .badge {
        border-radius: 20px;
        padding: 6px 10px;
        font-size: .68rem;
        font-weight: 700;
    }

    #tabelaMasterAtividades {
        border: 0;
        margin-bottom: 0;
    }

    #tabelaMasterAtividades thead th {
        background: #f1f5f9;
        color: #425a7d;
        border-color: #e2e8f0;
        padding: 10px 9px;
        font-size: .70rem;
        font-weight: 750;
        white-space: nowrap;
    }

    #tabelaMasterAtividades tbody td {
        border-color: #e8edf3;
        padding: 10px 9px;
        color: #334155;
        font-size: .73rem;
        vertical-align: middle;
    }

    #tabelaMasterAtividades tbody tr {
        transition: background-color .12s ease;
    }

    #tabelaMasterAtividades tbody tr:hover {
        background: #f8fbff;
    }

    #tabelaMasterAtividades tbody td strong {
        color: #193b68;
    }

    #tabelaMasterAtividades tfoot td {
        background: #f8fafc;
        border-color: #e2e8f0;
        padding: 11px 9px;
        color: #17345f;
        font-size: .76rem;
    }

    #tabelaMasterAtividades .badge {
        border-radius: 6px;
        padding: 4px 7px;
        font-size: .64rem;
        font-weight: 650;
    }

    #tabelaMasterAtividades .badge-light {
        background: #f1f5f9;
        color: #52657f;
        border: 1px solid #e2e8f0;
    }

    /* DATATABLES */
    .dataTables_wrapper {
        padding: 14px 16px 0;
        font-size: .76rem;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px;
    }

    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
        border: 1px solid #d8e0eb;
        border-radius: 7px;
        padding: 4px 8px;
        outline: none;
    }

    .dataTables_wrapper .dataTables_info {
        color: #718096;
        padding-top: 14px;
        padding-bottom: 14px;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px;
        padding-bottom: 12px;
    }

    .dataTables_wrapper .paginate_button {
        border-radius: 7px !important;
        margin: 0 2px;
        border: 1px solid transparent !important;
    }

    /* =====================================================
       RESPONSIVIDADE
       ===================================================== */

    @media (max-width: 1199.98px) {
        .content-header h1 {
            font-size: 1.5rem;
        }

        .small-box h3 {
            font-size: 1.65rem;
        }

        .chart-container {
            height: 270px;
        }
    }

    @media (max-width: 991.98px) {
        .card.card-primary.card-outline.mb-3 .card-body {
            padding: 14px 14px 4px;
        }

        .chart-container {
            height: 260px;
        }
    }

    @media (max-width: 767.98px) {
        .content-header {
            padding: 12px 10px 10px;
        }

        .content-header h1 {
            font-size: 1.3rem;
        }

        .content-header small {
            font-size: .76rem;
        }

        .small-box {
            min-height: 100px;
            margin-bottom: 12px;
        }

        .small-box .inner {
            padding: 16px;
        }

        .small-box h3 {
            font-size: 1.5rem;
        }

        .small-box .icon i {
            font-size: 52px;
        }

        .info-box {
            min-height: 74px;
            margin-bottom: 12px;
        }

        .info-box .info-box-icon {
            width: 58px;
            min-width: 58px;
            font-size: 1.2rem;
        }

        .info-box .info-box-number {
            font-size: 1.08rem;
        }

        .chart-container {
            height: 250px;
        }

        .card-header {
            padding: 11px 12px;
        }

        .card-body {
            padding: 12px;
        }

        .form-group {
            margin-bottom: 10px;
        }

        .card.card-primary.card-outline.mb-3 .card-body {
            padding: 12px 12px 3px;
        }

        .card.card-primary.card-outline.mb-3 .card-footer {
            padding: 10px 12px !important;
        }

        .btn-sm {
            padding: .45rem .72rem;
        }

        .table {
            font-size: 12px;
        }

        #tabelaMasterAtividades thead th,
        #tabelaMasterAtividades tbody td {
            font-size: .69rem;
            padding: 8px;
        }

        .dataTables_wrapper {
            padding: 10px 10px 0;
        }
    }

        /* =====================================================
           LAYOUT COMPACTO
           ===================================================== */

        .content-header {
            padding-top: 8px !important;
            padding-bottom: 8px !important;
        }

        .content-header h1 {
            font-size: 1.35rem;
        }

        .content-header small {
            font-size: .72rem;
        }

        .card {
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .card-header {
            padding: 7px 10px;
        }

        .card-header .card-title {
            font-size: .82rem;
        }

        .card-body {
            padding: 10px;
        }

        .card-footer {
            padding: 7px 10px !important;
        }

        .form-group {
            margin-bottom: 7px;
        }

        .form-group label {
            margin-bottom: 3px;
            font-size: .72rem;
        }

        .form-control,
        .custom-select,
        .form-control-sm {
            min-height: 32px;
            height: 32px;
            padding: 4px 9px;
            font-size: .76rem;
            border-radius: 6px;
        }

        .btn-sm {
            padding: 5px 10px;
            font-size: .75rem;
            border-radius: 6px;
        }

        .section-title {
            margin-top: 4px;
            margin-bottom: 7px;
            padding-left: 8px;
        }

        .section-title h5 {
            font-size: .88rem;
        }

        .section-title small {
            font-size: .68rem;
        }

        /* KPIs principais */
        .small-box {
            min-height: 92px;
            margin-bottom: 10px;
            border-radius: 9px;
        }

        .small-box .inner {
            padding: 13px 15px;
        }

        .small-box h3 {
            font-size: 1.55rem;
            margin-bottom: 2px;
        }

        .small-box p {
            font-size: .75rem;
            margin-bottom: 0;
        }

        .small-box .icon {
            top: 8px;
            right: 12px;
        }

        .small-box .icon i {
            font-size: 45px;
        }

        /* Indicadores complementares */
        .info-box {
            min-height: 68px;
            margin-bottom: 10px;
            border-radius: 8px;
        }

        .info-box .info-box-icon {
            width: 62px;
            font-size: 1.35rem;
        }

        .info-box .info-box-content {
            padding: 5px 8px;
        }

        .info-box .info-box-text {
            font-size: .68rem;
        }

        .info-box .info-box-number {
            font-size: 1rem;
        }

        /* Gráficos */
        .chart-container {
            height: 220px;
        }

        .card-body:has(.chart-container) {
            padding: 7px 9px 9px;
        }

        /* Tabela */
        #tabelaMasterAtividades {
            font-size: .72rem;
        }

        #tabelaMasterAtividades th,
        #tabelaMasterAtividades td {
            padding: 6px 7px;
        }

        #tabelaMasterAtividades .badge {
            font-size: .65rem;
        }

        /* Autocomplete */
        .autocomplete-list {
            max-height: 220px;
        }

        .autocomplete-option {
            padding: 7px 9px;
            font-size: .72rem;
        }

        @media (max-width: 991.98px) {
            .chart-container {
                height: 210px;
            }
        }

        @media (max-width: 767.98px) {
            .content-header h1 {
                font-size: 1.15rem;
            }

            .small-box {
                min-height: 82px;
            }

            .small-box .inner {
                padding: 11px 13px;
            }

            .small-box h3 {
                font-size: 1.35rem;
            }

            .info-box {
                min-height: 62px;
            }

            .chart-container {
                height: 200px;
            }

            #tabelaMasterAtividades {
                font-size: .68rem;
            }
        }

</style>

@stop

