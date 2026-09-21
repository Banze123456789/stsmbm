@extends('adminlte::page')

@section('title', 'Resultados das Eleições')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">
            <i class="fas fa-poll text-primary"></i>
            Resultados das Eleições
        </h1>

        <small class="text-muted">
            Consulte os resultados das eleições cadastradas.
        </small>

    </div>

</div>

@stop

@section('content')

<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-list"></i>
            Unidades
        </h3>

    </div>

    <div class="card-body table-responsive">

        <table id="tabelaResultados" class="table table-bordered table-hover table-striped">

            <thead>

                <tr>

                    <th width="70">ID</th>

                    <th>Unidade</th>

                    <th width="170">Início</th>

                    <th width="170">Fim</th>

                    <th width="180">Divulgação</th>

                    <th width="140">Status</th>

                    <th width="120" class="text-center">Ações</th>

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

                    <td>
                        {{ $unidade->id }}
                    </td>

                    <td>

                        <strong>{{ $unidade->nome_unidade }}</strong>

                    </td>

                    <td>
                        {{ !empty($unidade->inicio) ? \Carbon\Carbon::parse($unidade->inicio)->format('d/m/Y H:i') : '-' }}
                    </td>

                    <td>
                        {{ !empty($unidade->fim) ? \Carbon\Carbon::parse($unidade->fim)->format('d/m/Y H:i') : '-' }}
                    </td>

                    <td>

                        @if($unidade->resultado_em)
                            {{ \Carbon\Carbon::parse($unidade->resultado_em)->format('d/m/Y H:i') }}
                        @else
                            <span class="text-muted">Não informado</span>
                        @endif

                    </td>

                    <td>

                        <span class="badge badge-{{ $cor }}">
                            {{ $status }}
                        </span>

                    </td>

                    <td class="text-center">

                        @if($unidade->resultado_em && now()->gte($unidade->resultado_em))

                            <a href="{{ route('votacao.resultados.index', $unidade->id) }}"
                               class="btn btn-primary btn-sm">

                                <i class="fas fa-trophy"></i>
                                Resultado

                            </a>

                        @else

                            <button class="btn btn-secondary btn-sm" disabled>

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

@stop

@section('plugins.Datatables', true)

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