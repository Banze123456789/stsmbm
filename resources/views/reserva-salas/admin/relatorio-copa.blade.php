@extends('adminlte::page')

@section('title', 'Agenda: Espaço e Coffee Break')

@section('content_header')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
    <div>
        <h1 class="m-0" style="color:#1C4587;font-weight:700;">
            Agenda: Espaço e Coffee Break
        </h1>
        <small class="text-muted">
            Agenda mensal da Copa
        </small>
    </div>

    <div class="mt-2 mt-md-0">
        <a href="{{ url('/reserva-salas/admin/central') }}"
           class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>
    </div>
</div>
@stop

@section('content')

<div class="card card-outline card-primary">

    <div class="card-body">

        <form method="GET"
              action="{{ route('reserva-salas.admin.relatorio.copa') }}"
              class="mb-3">

            <div class="row align-items-end">

                <div class="col-12 col-md-3">
                    <div class="form-group mb-md-0">
                        <label for="data_inicial">Data inicial</label>
                        <input
                            type="date"
                            id="data_inicial"
                            name="data_inicial"
                            class="form-control"
                            value="{{ $dataInicial }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-group mb-md-0">
                        <label for="data_final">Data final</label>
                        <input
                            type="date"
                            id="data_final"
                            name="data_final"
                            class="form-control"
                            value="{{ $dataFinal }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-auto mt-2 mt-md-0">
                    <button
                        type="submit"
                        class="btn btn-primary mr-2"
                    >
                        <i class="fas fa-search mr-1"></i>
                        Consultar
                    </button>

                    <a
                        href="{{ route(
                            'reserva-salas.admin.relatorio.copa.excel',
                            [
                                'data_inicial' => $dataInicial,
                                'data_final' => $dataFinal
                            ]
                        ) }}"
                        class="btn btn-success"
                    >
                        <i class="fas fa-file-excel mr-1"></i>
                        Excel
                    </a>
                </div>

            </div>

        </form>

        <div class="copa-agenda-wrap">

            <table class="table table-bordered copa-agenda">

                <thead>
                    <tr>
                        <th colspan="17" class="copa-titulo">
                            Agenda: Espaço e Coffee Break
                        </th>
                    </tr>

                    <tr>
                        <th colspan="17" class="copa-mes">
                            {{ $inicioMes->format('d/m/Y') }}
                            a
                            {{ $fimMes->format('d/m/Y') }}
                        </th>
                    </tr>

                    <tr>
                        <th>Data</th>
                        <th>Horário<br>Início</th>
                        <th>Horário<br>Fim</th>
                        <th>Qtd<br>Part</th>
                        <th>Tema</th>
                        <th>Local</th>
                        <th>Especificar</th>
                        <th>Solicitante</th>
                        <th>Agendado<br>Por:</th>
                        <th>Status</th>
                        <th>Solicitação<br>de Café</th>
                        <th>Toalha<br>ou TNT</th>
                        <th>Necessário<br>Copeira</th>
                        <th>Necessário<br>Transporte</th>
                        <th>Saída<br>Carro</th>
                        <th>Retorno<br>Carro</th>
                        <th>Agenda<br>Eventos</th>
                    </tr>
                </thead>

                <tbody>

                @php
                    $diasSemana = [
                        0 => 'domingo',
                        1 => 'segunda-feira',
                        2 => 'terça-feira',
                        3 => 'quarta-feira',
                        4 => 'quinta-feira',
                        5 => 'sexta-feira',
                        6 => 'sábado',
                    ];

                    $grupos = $agendamentos->groupBy(
                        fn ($item) => $item->data_reuniao->format('Y-m-d')
                    );

                    $feriados = [
                        '2026-01-01' => 'Ano Novo - Confraternização Universal',
                        '2026-04-21' => 'Feriado de Tiradentes',
                        '2026-05-01' => 'Feriado Nacional - Dia do Trabalho',
                        '2026-09-07' => 'Feriado - Dia da Independência do Brasil',
                        '2026-10-12' => 'Feriado - Nossa Senhora Aparecida',
                        '2026-11-02' => 'Feriado - Finados',
                        '2026-11-15' => 'Feriado - Proclamação da República',
                        '2026-11-20' => 'Feriado - Consciência Negra',
                        '2026-12-25' => 'Feriado - Natal',
                    ];

                    $diaAtual = $inicioMes->copy()->startOfDay();
                @endphp

                @while($diaAtual->lte($fimMes))

                    @php
                        $chave = $diaAtual->format('Y-m-d');
                        $reservasDoDia = $grupos->get($chave, collect());
                    @endphp

                    @if(isset($feriados[$chave]))

                        <tr class="feriado">
                            <td colspan="17">
                                Feriado - {{ $feriados[$chave] }}
                            </td>
                        </tr>

                    @elseif($reservasDoDia->isEmpty())

                        <tr class="{{ $diaAtual->isWeekend() ? 'fim-semana' : 'dia-vazio' }}">
                            <td colspan="17">
                                {{ $diasSemana[$diaAtual->dayOfWeek] }}
                                {{ $diaAtual->format('d/m/Y') }}
                            </td>
                        </tr>

                    @else

                        @foreach($reservasDoDia as $indice => $agendamento)

                            @php
                                $status = match ($agendamento->status) {
                                    'pre_solicitada' => 'Solicitada',
                                    'agendado' => 'Agendada',
                                    'cancelada' => 'Cancelada',
                                    'realizada' => 'Realizada',
                                    default => ucfirst(str_replace('_', ' ', $agendamento->status ?? 'NA')),
                                };

                                $local = match ($agendamento->local) {
                                    'sala_cta' => 'Sala de Reunião CTA',
                                    'sala_area_tecnica' => 'Sala Área Técnica',
                                    'externo' => 'Externo',
                                    default => $agendamento->local ?: 'NA',
                                };

                                $especificar = $agendamento->local === 'externo'
                                    ? ($agendamento->local_externo ?: 'NA')
                                    : ($agendamento->local_externo ?: 'NA');

                                $cafe = match ($agendamento->cafe) {
                                    'sem_cafe' => 'Sem Café',
                                    'so_cafe' => 'Só Café',
                                    'cafe_acompanhamento' => 'Café Simples',
                                    'cafe_diferenciado' => 'Café Diferenciado',
                                    default => $agendamento->cafe ?: 'NA',
                                };
                            @endphp

                            <tr class="{{ $agendamento->status === 'cancelada' ? 'cancelada' : 'normal' }}">

                                <td>
                                    @if($indice === 0)
                                        {{ $diasSemana[$diaAtual->dayOfWeek] }}
                                        {{ $diaAtual->format('d/m/Y') }}
                                    @endif
                                </td>

                                <td>{{ $agendamento->hora_inicio ? substr($agendamento->hora_inicio, 0, 5) : '' }}</td>
                                <td>{{ $agendamento->hora_fim ? substr($agendamento->hora_fim, 0, 5) : '' }}</td>
                                <td>{{ $agendamento->quantidade_pessoas ?? '' }}</td>
                                <td>{{ $agendamento->tema_reuniao ?? '' }}</td>
                                <td>{{ $local }}</td>
                                <td>{{ $especificar }}</td>
                                <td>{{ $usuarios->get($agendamento->idusuario, 'NA') }}</td>
                                <td>{{ $usuarios->get($agendamento->idadministrador, 'NA') }}</td>
                                <td>{{ $status }}</td>
                                <td>{{ $cafe }}</td>
                                <td>{{ $agendamento->toalha_tnt ? 'Sim' : 'Não' }}</td>
                                <td>{{ $agendamento->necessario_copa ? 'Sim' : 'Não' }}</td>
                                <td>{{ $agendamento->necessario_transporte ? 'Sim' : 'Não' }}</td>
                                <td>
                                    {{ $agendamento->necessario_transporte && $agendamento->hora_saida_transporte
                                        ? substr($agendamento->hora_saida_transporte, 0, 5)
                                        : '' }}
                                </td>
                                <td>
                                    {{ $agendamento->necessario_transporte && $agendamento->hora_retorno_transporte
                                        ? substr($agendamento->hora_retorno_transporte, 0, 5)
                                        : '' }}
                                </td>
                                <td>OK</td>

                            </tr>

                        @endforeach

                    @endif

                    @php
                        $diaAtual->addDay();
                    @endphp

                @endwhile

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop

@section('css')
<style>
    .copa-agenda-wrap {
        overflow-x: auto;
        border: 1px solid #777;
    }

    .copa-agenda {
        width: 100%;
        min-width: 1500px;
        margin: 0;
        table-layout: fixed;
        font-family: Arial, sans-serif;
        font-size: 12px;
    }

    .copa-agenda th,
    .copa-agenda td {
        border: 1px dotted #555 !important;
        text-align: center;
        vertical-align: middle;
        padding: 4px;
        word-break: normal;
    }

    .copa-agenda .copa-titulo {
        height: 57px;
        background: #fff;
        color: #1C4587;
        border: 0 !important;
        font-family: Verdana, sans-serif;
        font-size: 24px;
        font-weight: 700;
    }

    .copa-agenda .copa-mes {
        height: 26px;
        background: #073763;
        color: #fff;
        border-color: #073763 !important;
        font-family: Verdana, sans-serif;
        font-size: 18px;
        font-weight: 700;
    }

    .copa-agenda thead tr:last-child th {
        height: 56px;
        background: #1155CC;
        color: #fff;
        font-family: Verdana, sans-serif;
        font-size: 13px;
        font-weight: 700;
        line-height: 1.05;
    }

    .copa-agenda tbody td {
        height: 38px;
        background: #C9DAF8;
    }

    .copa-agenda tbody tr.normal td {
        background: #C9DAF8;
        color: #000;
    }

    .copa-agenda tbody tr.cancelada td {
        background: #F4CCCC;
        color: #FF0000;
        font-weight: 400;
    }

    .copa-agenda tbody tr.dia-vazio td {
        background: #fff;
        height: 24px;
        text-align: left;
    }

    .copa-agenda tbody tr.fim-semana td {
        background: #1155CC;
        color: #fff;
        font-weight: 700;
        height: 22px;
        text-align: left;
    }

    .copa-agenda tbody tr.feriado td {
        background: #6AA84F;
        color: #fff;
        font-weight: 700;
        height: 24px;
    }

    .copa-agenda th:nth-child(1),
    .copa-agenda td:nth-child(1) { width: 145px; }

    .copa-agenda th:nth-child(2),
    .copa-agenda td:nth-child(2) { width: 75px; }

    .copa-agenda th:nth-child(3),
    .copa-agenda td:nth-child(3) { width: 70px; }

    .copa-agenda th:nth-child(4),
    .copa-agenda td:nth-child(4) { width: 50px; }

    .copa-agenda th:nth-child(5),
    .copa-agenda td:nth-child(5) { width: 190px; }

    .copa-agenda th:nth-child(6),
    .copa-agenda td:nth-child(6) { width: 100px; }

    .copa-agenda th:nth-child(7),
    .copa-agenda td:nth-child(7) { width: 130px; }

    .copa-agenda th:nth-child(8),
    .copa-agenda td:nth-child(8) { width: 105px; }

    .copa-agenda th:nth-child(9),
    .copa-agenda td:nth-child(9) { width: 110px; }

    .copa-agenda th:nth-child(10),
    .copa-agenda td:nth-child(10) { width: 100px; }

    .copa-agenda th:nth-child(11),
    .copa-agenda td:nth-child(11) { width: 100px; }

    .copa-agenda th:nth-child(12),
    .copa-agenda td:nth-child(12) { width: 80px; }

    .copa-agenda th:nth-child(13),
    .copa-agenda td:nth-child(13) { width: 95px; }

    .copa-agenda th:nth-child(14),
    .copa-agenda td:nth-child(14) { width: 100px; }

    .copa-agenda th:nth-child(15),
    .copa-agenda td:nth-child(15) { width: 80px; }

    .copa-agenda th:nth-child(16),
    .copa-agenda td:nth-child(16) { width: 85px; }

    .copa-agenda th:nth-child(17),
    .copa-agenda td:nth-child(17) { width: 80px; }
</style>
@stop
