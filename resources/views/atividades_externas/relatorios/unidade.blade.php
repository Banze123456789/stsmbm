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

                            <option value="Simpósio"
                                {{ $tipoAtividade === 'Simpósio' ? 'selected' : '' }}>
                                Simpósio
                            </option>

                            <option value="Capacitação"
                                {{ $tipoAtividade === 'Capacitação' ? 'selected' : '' }}>
                                Capacitação
                            </option>

                            <option value="Reunião"
                                {{ $tipoAtividade === 'Reunião' ? 'selected' : '' }}>
                                Reunião
                            </option>

                            <option value="CEJAM METT"
                                {{ $tipoAtividade === 'CEJAM METT' ? 'selected' : '' }}>
                                CEJAM METT
                            </option>

                            <option value="Outros"
                                {{ $tipoAtividade === 'Outros' ? 'selected' : '' }}>
                                Outros
                            </option>

                        </select>

                    </div>

                </div>


                {{-- INSTITUIÇÃO --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="instituicao_responsavel">
                            Instituição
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

                            <option value="SMS"
                                {{ $instituicaoResponsavel === 'SMS' ? 'selected' : '' }}>
                                SMS
                            </option>

                            <option value="Coordenadoria"
                                {{ $instituicaoResponsavel === 'Coordenadoria' ? 'selected' : '' }}>
                                Coordenadoria
                            </option>

                            <option value="STS"
                                {{ $instituicaoResponsavel === 'STS' ? 'selected' : '' }}>
                                STS
                            </option>

                            <option value="Outros"
                                {{ $instituicaoResponsavel === 'Outros' ? 'selected' : '' }}>
                                Outros
                            </option>

                        </select>

                    </div>

                </div>


                {{-- CBO --}}

                <div class="col-md-2">

                    <div class="form-group">

                        <label for="cbo_codigo">
                            CBO
                        </label>

                        <select
                            name="cbo_codigo"
                            id="cbo_codigo"
                            class="form-control"
                        >

                            <option value="">
                                Todos
                            </option>

                            @foreach($cbos as $cbo)

                                <option
                                    value="{{ $cbo->codigo }}"
                                    {{ $cboCodigo == $cbo->codigo ? 'selected' : '' }}
                                >
                                    {{ $cbo->descricao }}
                                </option>

                            @endforeach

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

                            @foreach($funcoes as $funcao)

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

                            @foreach($colaboradores as $colaborador)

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



{{-- =====================================================
     RESUMO
     ===================================================== --}}

<div class="row">


    {{-- ATIVIDADES --}}

    <div class="col-md-3">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>
                    {{ $totalAtividades }}
                </h3>

                <p>
                    Atividades
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-clipboard-list"></i>

            </div>

        </div>

    </div>


    {{-- PARTICIPANTES --}}

    <div class="col-md-3">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>
                    {{ $totalParticipantes }}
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

    <div class="col-md-3">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>
                    {{ intdiv($totalMinutosAtividade, 60) }}h
                    {{ $totalMinutosAtividade % 60 }}min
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


    {{-- TOTAL --}}

    <div class="col-md-3">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>
                    {{ intdiv($totalMinutos, 60) }}h
                    {{ $totalMinutos % 60 }}min
                </h3>

                <p>
                    Total contabilizado
                </p>

            </div>

            <div class="icon">

                <i class="fas fa-business-time"></i>

            </div>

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

                        <th>Instituição</th>

                        <th>Participantes</th>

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


                        <tr>


                            {{-- DATA --}}

                            <td>

                                {{ $atividade->data?->format('d/m/Y') }}

                            </td>


                            {{-- ATIVIDADE --}}

                            <td>

                                <strong>
                                    {{ $atividade->tipo_atividade }}
                                </strong>

                                @if($atividade->tipo_atividade === 'Outros'
                                    && $atividade->descricao_atividade)

                                    <br>

                                    <small class="text-muted">

                                        {{ $atividade->descricao_atividade }}

                                    </small>

                                @endif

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


                            {{-- PARTICIPANTES --}}

                            <td>

                                @foreach(
                                    $participantes->get(
                                        $atividade->id,
                                        collect()
                                    )
                                    as $participante
                                )

                                    <div class="mb-1">

                                        <strong>
                                            {{ $participante->nome }}
                                        </strong>

                                        @if($participante->cbo_descricao)

                                            <br>

                                            <small class="text-muted">

                                                CBO:
                                                {{ $participante->cbo_descricao }}

                                            </small>

                                        @endif

                                        @if($participante->funcao_descricao)

                                            <br>

                                            <small class="text-muted">

                                                Função:
                                                {{ $participante->funcao_descricao }}

                                            </small>

                                        @endif

                                    </div>

                                @endforeach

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

                </tbody>

            </table>

        </div>

    </div>

</div>


@stop


@section('css')

<style>

    .small-box h3 {

        font-size: 1.8rem;

    }

    .table td,
    .table th {

        vertical-align: middle;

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

});

</script>

@stop