@extends('adminlte::page')

@section('title', 'Agendamentos de Transporte')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-calendar-check text-primary"></i>

            Agendamentos de Transporte

        </h1>

        <small class="text-muted">

            Controle dos transportes agendados.

        </small>

    </div>


        <div class="agendamentos-header-actions">
            <a
                href="{{ url('/transportes-admin-central') }}"
                class="btn btn-secondary"
                title="Voltar"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>
        </div>

</div>

@stop




@section('css')
<style>

        /* =========================================================
           AGENDAMENTOS DE TRANSPORTE
           Visual moderno e compacto - somente apresentação
           ========================================================= */

        .content-header {
            padding: 8px 0 12px;
        }

        .content-header > div:first-child {
            min-height: 42px;
        }

        .content-header h1 {
            margin: 0;
            color: #1f2937;
            font-size: 1.28rem;
            font-weight: 700;
            line-height: 1.25;
        }

        .content-header h1 i {
            margin-right: 7px;
        }

        .content-header small {
            display: block;
            margin-top: 3px;
            color: #64748b !important;
            font-size: .74rem;
        }

        .agendamentos-header-actions {
            flex: 0 0 auto;
            margin-left: 12px;
        }

        .agendamentos-header-actions .btn {
            min-height: 35px;
            padding: 7px 13px;
            border: 0;
            border-radius: 6px;
            font-size: .76rem;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        }

        /* Cards */
        .content .card {
            margin-bottom: 11px;
            border: 1px solid #e2e8f0;
            border-radius: 7px;
            box-shadow: 0 2px 7px rgba(15, 23, 42, .045);
            overflow: hidden;
        }

        .content .card.card-primary {
            border-top: 2px solid #007bff;
        }

        .content .card-header {
            min-height: 39px;
            padding: 8px 11px;
            background: #fff;
            border-bottom: 1px solid #e9edf2;
        }

        .content .card-header .card-title {
            color: #334155;
            font-size: .79rem;
            font-weight: 700;
        }

        .content .card-header .card-title i {
            margin-right: 5px;
        }

        .content .card-body {
            padding: 11px;
        }

        /* Formulário de período */
        .content .form-group {
            margin-bottom: 8px;
        }

        .content label {
            margin-bottom: 4px;
            color: #475569;
            font-size: .71rem;
            font-weight: 600;
        }

        .content label i {
            margin-right: 3px;
        }

        .content .form-control {
            height: 34px;
            padding: 5px 9px;
            border-color: #d7dee7;
            border-radius: 5px;
            font-size: .74rem;
            box-shadow: none;
        }

        .content .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, .08);
        }

        .content .btn {
            border-radius: 5px;
            font-size: .72rem;
            font-weight: 600;
        }

        .content .btn-sm {
            min-height: 30px;
            padding: 5px 9px;
        }

        .content .card-body > .mt-2 {
            margin-top: 3px !important;
            padding: 7px 9px;
            border-radius: 5px;
            background: #f8fafc;
        }

        .content .card-body > .mt-2 .text-muted {
            color: #64748b !important;
            font-size: .7rem;
        }

        /* Cabeçalho da tabela */
        #tabelaAgendamentos {
            margin-bottom: 0 !important;
            font-size: .69rem;
        }

        #tabelaAgendamentos thead th {
            padding: 7px 6px;
            vertical-align: middle;
            background: #f8fafc;
            border-color: #dfe5eb;
            color: #334155;
            font-size: .66rem;
            font-weight: 700;
            white-space: nowrap;
        }

        #tabelaAgendamentos tbody td {
            padding: 6px;
            vertical-align: middle;
            border-color: #e1e6ec;
            color: #334155;
            line-height: 1.3;
        }

        #tabelaAgendamentos tbody tr {
            transition: background-color .15s ease;
        }

        #tabelaAgendamentos tbody tr:hover {
            background-color: #f5f9ff;
        }


        /* Destaque da linha ao passar o mouse */
        #tabelaAgendamentos tbody tr {
            position: relative;
            transition:
                background-color .15s ease,
                box-shadow .15s ease,
                transform .15s ease;
        }

        #tabelaAgendamentos tbody tr:hover {
            background-color: #e8f3ff !important;
            box-shadow:
                inset 4px 0 0 #007bff,
                0 2px 7px rgba(0, 123, 255, .13);
            transform: translateY(-1px);
        }

        #tabelaAgendamentos tbody tr:hover td {
            color: #172554;
            border-top-color: #b9d8f7;
            border-bottom-color: #b9d8f7;
        }

        #tabelaAgendamentos tbody tr:hover td:first-child {
            font-weight: 700;
            color: #0056b3;
        }

        #tabelaAgendamentos tbody tr:hover .btn-info {
            background-color: #007bff;
            border-color: #007bff;
            box-shadow: 0 2px 6px rgba(0, 123, 255, .25);
        }

        #tabelaAgendamentos tbody td.text-nowrap {
            white-space: nowrap;
            font-size: .66rem;
        }

        #tabelaAgendamentos .badge {
            padding: 4px 6px;
            border-radius: 4px;
            font-size: .62rem;
            font-weight: 700;
            white-space: nowrap;
        }

        #tabelaAgendamentos .badge i {
            margin-right: 2px;
        }

        #tabelaAgendamentos .btn-info {
            min-width: 30px;
            min-height: 29px;
            padding: 5px 8px;
            border: 0;
            font-size: .68rem;
        }

        /* Paradas */
        #tabelaAgendamentos .bg-light {
            margin-top: 5px !important;
            padding: 5px 7px !important;
            border-color: #e5e7eb !important;
            border-radius: 4px !important;
            font-size: .64rem;
        }

        #tabelaAgendamentos .bg-light strong {
            font-size: .64rem;
        }

        #tabelaAgendamentos .bg-light ol {
            margin-top: 2px !important;
            padding-left: 18px !important;
        }

        /* Contador e Excel */
        .card-tools .badge {
            padding: 5px 7px;
            border-radius: 5px;
            font-size: .64rem;
        }

        .card-tools .btn-success {
            min-height: 30px;
            padding: 5px 9px;
            font-size: .68rem;
        }

        /* Mensagem sem registros */
        #tabelaAgendamentos .py-4 {
            padding-top: 20px !important;
            padding-bottom: 20px !important;
        }

        #tabelaAgendamentos .fa-calendar-times {
            font-size: 1.7rem;
        }

        /* Responsivo */
        @media (max-width: 991.98px) {
            #tabelaAgendamentos {
                min-width: 1250px;
            }

            .table-responsive {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
        }

        @media (max-width: 767.98px) {
            .content-header > div:first-child {
                align-items: flex-start !important;
                gap: 8px;
            }

            .agendamentos-header-actions {
                width: 100%;
                margin: 7px 0 0;
            }

            .agendamentos-header-actions .btn {
                width: 100%;
            }

            .content-header h1 {
                font-size: 1.08rem;
            }

            .content-header small {
                font-size: .69rem;
            }

            .content .card-body {
                padding: 9px;
            }

            .card-tools {
                gap: 5px;
            }
        }



/* =========================================================
   PADRÃO NOVO SIS20 — AGENDAMENTOS DE TRANSPORTE
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

.content-header h1,
.agenda-title-area h1,
.show-page-title {
    font-size: 24px !important;
}

.content-header h1 i,
.agenda-title-area h1 i,
.show-page-title i {
    font-size: 18px !important;
}

.content-header small,
.agenda-title-area small,
.show-page-header small {
    font-size: 12px !important;
}

.content-header .btn,
.agenda-header-actions .btn,
.show-back-btn {
    font-size: 12px !important;
}

.card-header .card-title,
.content .card-header .card-title,
.show-card .card-title {
    font-size: 15px !important;
}

.card-header .card-title i,
.content .card-header .card-title i,
.show-card .card-title i {
    font-size: 13px !important;
}

label,
.content label,
.content .form-group label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12px !important;
}

small,
.text-muted,
.form-text {
    font-size: 11px !important;
}

.alert {
    font-size: 12px !important;
}

.alert small,
.alert .small {
    font-size: 11px !important;
}

.btn,
.btn-sm,
.btn-lg,
.btn-xs {
    font-size: 12px !important;
}

.badge {
    font-size: 11px !important;
}

.small-box h3,
.resumo-conteudo strong {
    font-size: 24px !important;
}

.show-info-label,
.show-period-label {
    font-size: 12px !important;
}

.show-info-value,
.show-period-value {
    font-size: 12.5px !important;
}

.show-time-box small {
    font-size: 11px !important;
}

.show-time-box strong {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content-header h1,
    .agenda-title-area h1,
    .show-page-title {
        font-size: 20px !important;
    }

    .content-header small,
    .agenda-title-area small,
    .show-page-header small {
        font-size: 12px !important;
    }

    .card-header .card-title,
    .content .card-header .card-title,
    .show-card .card-title {
        font-size: 15px !important;
    }

    label,
    .content label,
    .content .form-group label,
    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12px !important;
    }

    .btn,
    .btn-sm,
    .btn-lg,
    .btn-xs {
        font-size: 12px !important;
    }
}


/* =========================================================
   AJUSTE FINAL DE LEITURA — PADRÃO SIS20
   Reforça a tipografia nas áreas que possuíam regras locais menores.
   Somente apresentação visual.
   ========================================================= */
.content,
.content-wrapper {
    font-size: 12.5px;
}

.content .card-body,
.content .card-body p,
.content .card-body li {
    font-size: 12.5px !important;
    line-height: 1.4;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12.5px !important;
}

.show-info-value,
.show-period-value,
.show-cancelled-grid span {
    font-size: 12.5px !important;
}

.show-info-label,
.show-period-label,
.show-cancelled-grid strong {
    font-size: 12px !important;
}

.show-status-badge,
.badge {
    font-size: 11px !important;
}

.table,
.table td,
.table tbody td {
    font-size: 12.5px !important;
}

.table thead th,
.table thead td {
    font-size: 11.5px !important;
    font-weight: 700;
}

.dataTables_wrapper,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper select,
.dataTables_wrapper input {
    font-size: 12px !important;
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-size: 11px !important;
}

#tabelaAgendamentos thead th {
    font-size: 11.5px !important;
}

#tabelaAgendamentos tbody td,
#tabelaAgendamentos tbody td.text-nowrap {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content,
    .content-wrapper,
    .content .card-body,
    .content .card-body p,
    .content .card-body li {
        font-size: 12.5px !important;
    }

    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12.5px !important;
    }

    .table,
    .table td,
    .table tbody td {
        font-size: 12.5px !important;
    }

    .table thead th,
    .table thead td {
        font-size: 11.5px !important;
    }
}

</style>
@stop
@section('content')


<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-calendar-alt"></i>

            Período dos Agendamentos

        </h3>

    </div>


    <form
        method="GET"
        action="{{ route('transportes.agendamentos.index') }}"
    >

        <div class="card-body">

            <div class="row">

                <div class="col-12 col-md-4">

                    <div class="form-group mb-3">

                        <label for="data_inicial">

                            <i class="fas fa-calendar-day text-primary"></i>

                            Data inicial

                        </label>

                        <input
                            type="date"
                            id="data_inicial"
                            name="data_inicial"
                            class="form-control"
                            value="{{ $dataInicial }}"
                            required
                        >

                    </div>

                </div>


                <div class="col-12 col-md-4">

                    <div class="form-group mb-3">

                        <label for="data_final">

                            <i class="fas fa-calendar-day text-primary"></i>

                            Data final

                        </label>

                        <input
                            type="date"
                            id="data_final"
                            name="data_final"
                            class="form-control"
                            value="{{ $dataFinal }}"
                            required
                        >

                    </div>

                </div>


                <div class="col-12 col-md-4">

                    <label class="d-none d-md-block">

                        &nbsp;

                    </label>

                    <div class="d-flex flex-column flex-sm-row">

                        <button
                            type="submit"
                            class="btn btn-primary mr-sm-2 mb-2 mb-sm-0"
                        >

                            <i class="fas fa-search"></i>

                            Consultar

                        </button>


                        <a
                            href="{{ route('transportes.agendamentos.index') }}"
                            class="btn btn-secondary mb-2 mb-sm-0"
                        >

                            <i class="fas fa-calendar-day"></i>

                            Hoje + 30 dias

                        </a>

                    </div>

                </div>

            </div>


            <div class="mt-2">

                <span class="text-muted">

                    <i class="fas fa-info-circle"></i>

                    Exibindo agendamentos de

                    <strong>
                        {{ \Carbon\Carbon::parse($dataInicial)->format('d/m/Y') }}
                    </strong>

                    até

                    <strong>
                        {{ \Carbon\Carbon::parse($dataFinal)->format('d/m/Y') }}
                    </strong>

                    .

                </span>

            </div>

        </div>

    </form>

</div>



<div class="card">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Transportes Agendados

        </h3>


        <div class="card-tools d-flex align-items-center">

            <span class="badge badge-primary mr-2">

                {{ $agendamentos->count() }}

                {{ $agendamentos->count() == 1 ? 'registro' : 'registros' }}

            </span>


            <a
                href="{{ route(
                    'transportes.agendamentos.index',
                    [
                        'data_inicial' => $dataInicial,
                        'data_final' => $dataFinal,
                        'exportar' => 1
                    ]
                ) }}"
                class="btn btn-sm btn-success"
                title="Exportar Excel"
            >

                <i class="fas fa-file-excel"></i>

                Excel

            </a>

        </div>

    </div>



    <div class="card-body p-0">

        <div class="table-responsive">


            <table
                id="tabelaAgendamentos"
                class="table table-bordered table-striped table-hover mb-0"
            >


                <thead>

                    <tr>

                        <th width="60">Nº</th>

                        <th>Tipo</th>

                        <th>Solicitante</th>

                        <th>Unidade</th>

                        <th>Motivo</th>

                        <th>Observação do solicitante</th>

                        <th>Observação do administrador</th>

                        <th>Origem</th>

                        <th>Destino</th>

                        <th>Veículo</th>

                        <th>Placa</th>

                        <th>Motorista</th>

                        <th>Início</th>

                        <th>Fim</th>

                        <th width="100">Status</th>

                        <th width="90">Ações</th>

                    </tr>

                </thead>



                <tbody>


                @forelse($agendamentos as $agendamento)


                    <tr>

                        <td>
                            {{ $agendamento->id }}
                        </td>


                        <td>
                            {{ $agendamento->tipo_servico ?? '-' }}
                        </td>


                        <td>
                            {{ $agendamento->solicitante ?? '-' }}
                        </td>


                        <td>
                            {{ $agendamento->unidade_solicitante ?? '-' }}
                        </td>


                        <td>
                            {{ $agendamento->motivo ?? '-' }}
                        </td>

                        <td>
                            {{ $agendamento->observacao_solicitante ?? '-' }}
                        </td>

                        <td>
                            {{ $agendamento->observacao ?? '-' }}
                        </td>


                        <td>
                            {{
                                $agendamento->eh_retorno
                                    ? ($agendamento->destino ?? '-')
                                    : ($agendamento->origem ?? '-')
                            }}
                        </td>


                        <td>
                            {{
                                $agendamento->eh_retorno
                                    ? ($agendamento->origem ?? '-')
                                    : ($agendamento->destino ?? '-')
                            }}

                            @if(
                                in_array(
                                    (int) $agendamento->tipo_servico_id,
                                    [2, 3],
                                    true
                                ) &&
                                isset($agendamento->paradas) &&
                                $agendamento->paradas->count()
                            )
                                <div class="mt-2 p-2 border rounded bg-light">
                                    <strong class="text-warning">
                                        <i class="fas fa-map-marker-alt"></i>
                                        Paradas
                                    </strong>

                                    <ol class="mb-0 mt-1 pl-3">
                                        @foreach($agendamento->paradas->sortBy('ordem') as $parada)
                                            <li>
                                                @if(!empty($parada->unidade))
                                                    {{ $parada->unidade }}
                                                @elseif(!empty($parada->local))
                                                    {{ $parada->local }}
                                                @else
                                                    -
                                                @endif
                                            </li>
                                        @endforeach
                                    </ol>
                                </div>
                            @endif
                        </td>


                        <td>
                            {{ $agendamento->veiculo ?? '-' }}
                        </td>


                        <td>
                            {{ $agendamento->placa ?? '-' }}
                        </td>


                        <td>
                            {{ $agendamento->motorista ?? '-' }}
                        </td>


                        <td class="text-nowrap">

                            @if($agendamento->inicio)

                                {{ \Carbon\Carbon::parse($agendamento->inicio)->format('d/m/Y H:i') }}

                            @else

                                -

                            @endif

                        </td>


                        <td class="text-nowrap">

                            @if($agendamento->fim)

                                {{ \Carbon\Carbon::parse($agendamento->fim)->format('d/m/Y H:i') }}

                            @else

                                -

                            @endif

                        </td>


                        <td class="text-center">

                            @if($agendamento->ativo)

                                <span class="badge badge-success">

                                    <i class="fas fa-check-circle"></i>

                                    AGENDADO

                                </span>

                            @else

                                <span class="badge badge-secondary">

                                    <i class="fas fa-ban"></i>

                                    CANCELADO

                                </span>

                            @endif

                        </td>


                        <td class="text-center">

                            <a
                                href="{{ route(
                                    'transportes.agendamentos.show',
                                    [
                                        'id' => $agendamento->id,
                                        'data_inicial' => $dataInicial,
                                        'data_final' => $dataFinal
                                    ]
                                ) }}"
                                class="btn btn-sm btn-info"
                                title="Visualizar"
                            >

                                <i class="fas fa-eye"></i>

                            </a>

                        </td>


                    </tr>


                @empty


                    <tr>

                        <td
                            colspan="15"
                            class="text-center text-muted py-4"
                        >

                            <i class="fas fa-calendar-times fa-2x mb-2"></i>

                            <br>

                            Nenhum agendamento encontrado para o período informado.

                        </td>

                    </tr>


                @endforelse


                </tbody>


            </table>

        </div>

    </div>


</div>


@stop


@section('js')

<script>

$(document).ready(function () {

    $('#data_inicial, #data_final').on('change', function () {

        const dataInicial = $('#data_inicial').val();

        const dataFinal = $('#data_final').val();


        if (
            dataInicial &&
            dataFinal &&
            dataFinal < dataInicial
        ) {

            $('#data_final')[0].setCustomValidity(
                'A data final não pode ser anterior à data inicial.'
            );

        } else {

            $('#data_final')[0].setCustomValidity('');

        }

    });


    $('form').on('submit', function (e) {

        const dataInicial = $('#data_inicial').val();

        const dataFinal = $('#data_final').val();


        if (
            dataInicial &&
            dataFinal &&
            dataFinal < dataInicial
        ) {

            e.preventDefault();

            $('#data_final')[0].reportValidity();

        }

    });
 
});

</script>

@stop