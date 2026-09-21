@extends('adminlte::page')

@section('title', 'Relatório de Utilização dos Transportes')


@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="mb-0">

                <i class="fas fa-chart-bar text-primary"></i>

                Relatório de Utilização dos Transportes

            </h1>

            <small class="text-muted">

                Consulte a utilização de veículos e motoristas por período.

            </small>

        </div>


        <div class="mt-3 mt-md-0">

            <button
                type="button"
                class="btn btn-outline-secondary"
                onclick="window.print()"
            >

                <i class="fas fa-print"></i>

                Imprimir

            </button>

        </div>

    </div>

@stop



@section('content')


    {{-- ========================================================= --}}
    {{-- FILTROS                                                   --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-filter"></i>

                Filtros do Relatório

            </h3>

        </div>


        <form
            method="GET"
            action="{{ route('transportes.relatorios.index') }}"
        >

            <div class="card-body">

                <div class="row">


                    {{-- DATA INICIAL --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="data_inicial">

                                <i class="far fa-calendar-alt"></i>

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
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="data_final">

                                <i class="far fa-calendar-alt"></i>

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


                    {{-- MOTORISTA --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="motorista_id">

                                <i class="fas fa-id-card"></i>

                                Motorista

                            </label>

                            <select
                                name="motorista_id"
                                id="motorista_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos os motoristas

                                </option>


                                @foreach($motoristas as $motorista)

                                    <option
                                        value="{{ $motorista->id }}"
                                        {{ (string) $motoristaId === (string) $motorista->id ? 'selected' : '' }}
                                    >

                                        {{ $motorista->nome }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>


                    {{-- VEÍCULO --}}
                    <div class="col-12 col-md-3">

                        <div class="form-group">

                            <label for="veiculo_id">

                                <i class="fas fa-car"></i>

                                Veículo

                            </label>

                            <select
                                name="veiculo_id"
                                id="veiculo_id"
                                class="form-control"
                            >

                                <option value="">

                                    Todos os veículos

                                </option>


                                @foreach($veiculos as $veiculo)

                                    <option
                                        value="{{ $veiculo->id }}"
                                        {{ (string) $veiculoId === (string) $veiculo->id ? 'selected' : '' }}
                                    >

                                        {{ $veiculo->descricao }}

                                        @if(!empty($veiculo->placa))

                                            - {{ $veiculo->placa }}

                                        @endif

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                </div>

            </div>


            <div class="card-footer">

                <div class="d-flex flex-column flex-md-row">

                    <button
                        type="submit"
                        class="btn btn-primary mb-2 mb-md-0 mr-md-2"
                    >

                        <i class="fas fa-search"></i>

                        Consultar

                    </button>


                    <a
                        href="{{ route('transportes.relatorios.index') }}"
                        class="btn btn-secondary"
                    >

                        <i class="fas fa-eraser"></i>

                        Limpar filtros

                    </a>

                </div>

            </div>

        </form>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO                                                    --}}
    {{-- ========================================================= --}}

    <div class="row">


        {{-- TOTAL DE VIAGENS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-info">

                <div class="inner">

                    <h3>
                        {{ $totalViagens }}
                    </h3>

                    <p>
                        Viagens realizadas
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-route"></i>

                </div>

            </div>

        </div>


        {{-- MOTORISTAS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-success">

                <div class="inner">

                    <h3>
                        {{ $motoristasUtilizados }}
                    </h3>

                    <p>
                        Motoristas utilizados
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-user-tie"></i>

                </div>

            </div>

        </div>


        {{-- VEÍCULOS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-primary">

                <div class="inner">

                    <h3>
                        {{ $veiculosUtilizados }}
                    </h3>

                    <p>
                        Veículos utilizados
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-car"></i>

                </div>

            </div>

        </div>


        {{-- HORAS --}}
        <div class="col-6 col-md-3">

            <div class="small-box bg-warning">

                <div class="inner">

                    <h3>
                        {{ $horasUtilizadas }}
                    </h3>

                    <p>
                        Horas utilizadas
                    </p>

                </div>

                <div class="icon">

                    <i class="fas fa-clock"></i>

                </div>

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- PERÍODO CONSULTADO                                        --}}
    {{-- ========================================================= --}}

    <div class="alert alert-light border">

        <div class="d-flex align-items-center">

            <i class="fas fa-calendar-check text-primary mr-2"></i>

            <div>

                <strong>Período consultado:</strong>

                {{ \Carbon\Carbon::parse($dataInicial)->format('d/m/Y') }}

                até

                {{ \Carbon\Carbon::parse($dataFinal)->format('d/m/Y') }}

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO POR MOTORISTA                                      --}}
    {{-- ========================================================= --}}

    <div class="card card-success card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-user-tie"></i>

                Utilização por Motorista

            </h3>

        </div>


        <div class="card-body p-0">

            @if($resumoMotoristas->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>

                            <tr>

                                <th style="width: 60px;">
                                    #
                                </th>

                                <th>
                                    Motorista
                                </th>

                                <th class="text-center">
                                    Viagens
                                </th>

                                <th class="text-center">
                                    Horas utilizadas
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($resumoMotoristas as $index => $item)

                                <tr>

                                    <td>

                                        {{ $index + 1 }}

                                    </td>


                                    <td>

                                        <i class="fas fa-user-tie text-success mr-1"></i>

                                        <strong>

                                            {{ $item->motorista }}

                                        </strong>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-info">

                                            {{ $item->viagens }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-success">

                                            {{ $item->horas }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-4">

                    <i class="fas fa-info-circle"></i>

                    Nenhum motorista encontrado no período informado.

                </div>

            @endif

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- RESUMO POR VEÍCULO                                        --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-car"></i>

                Utilização por Veículo

            </h3>

        </div>


        <div class="card-body p-0">

            @if($resumoVeiculos->count() > 0)

                <div class="table-responsive">

                    <table class="table table-hover table-striped mb-0">

                        <thead>

                            <tr>

                                <th style="width: 60px;">
                                    #
                                </th>

                                <th>
                                    Veículo
                                </th>

                                <th>
                                    Placa
                                </th>

                                <th class="text-center">
                                    Viagens
                                </th>

                                <th class="text-center">
                                    Horas utilizadas
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($resumoVeiculos as $index => $item)

                                <tr>

                                    <td>

                                        {{ $index + 1 }}

                                    </td>


                                    <td>

                                        <i class="fas fa-car text-primary mr-1"></i>

                                        <strong>

                                            {{ $item->veiculo }}

                                        </strong>


                                        @if($item->modelo && $item->modelo !== '-')

                                            <br>

                                            <small class="text-muted">

                                                {{ $item->modelo }}

                                            </small>

                                        @endif

                                    </td>


                                    <td>

                                        <span class="badge badge-secondary">

                                            {{ $item->placa }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-info">

                                            {{ $item->viagens }}

                                        </span>

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-primary">

                                            {{ $item->horas }}

                                        </span>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-4">

                    <i class="fas fa-info-circle"></i>

                    Nenhum veículo encontrado no período informado.

                </div>

            @endif

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- DETALHAMENTO DOS TRANSPORTES                             --}}
    {{-- ========================================================= --}}

    <div class="card card-info card-outline">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-list-alt"></i>

                Detalhamento dos Transportes

            </h3>


            <div class="card-tools">

                <span class="badge badge-info">

                    {{ $agendamentos->count() }}

                    registros

                </span>

            </div>

        </div>


        <div class="card-body p-0">

            @if($agendamentos->count() > 0)

                <div class="table-responsive">

                    <table
                        class="table table-hover table-striped mb-0"
                        id="tabelaTransportes"
                    >

                        <thead>

                            <tr>

                                <th>
                                    Data
                                </th>

                                <th>
                                    Horário
                                </th>

                                <th>
                                    Motorista
                                </th>

                                <th>
                                    Veículo
                                </th>

                                <th>
                                    Placa
                                </th>

                                <th class="text-center">
                                    Duração
                                </th>

                                <th>
                                    Status
                                </th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($agendamentos as $agendamento)

                                <tr>

                                    <td>

                                        {{ \Carbon\Carbon::parse($agendamento->inicio)->format('d/m/Y') }}

                                    </td>


                                    <td>

                                        <i class="far fa-clock text-muted"></i>

                                        {{ \Carbon\Carbon::parse($agendamento->inicio)->format('H:i') }}

                                        -

                                        {{ \Carbon\Carbon::parse($agendamento->fim)->format('H:i') }}

                                    </td>


                                    <td>

                                        @if($agendamento->motorista)

                                            <i class="fas fa-user-tie text-success mr-1"></i>

                                            {{ $agendamento->motorista }}

                                        @else

                                            <span class="text-muted">
                                                Não informado
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        @if($agendamento->veiculo)

                                            <i class="fas fa-car text-primary mr-1"></i>

                                            {{ $agendamento->veiculo }}

                                        @else

                                            <span class="text-muted">
                                                Não informado
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        {{ $agendamento->placa ?? '-' }}

                                    </td>


                                    <td class="text-center">

                                        <span class="badge badge-light">

                                            {{ $agendamento->duracao_formatada }}

                                        </span>

                                    </td>


                                    <td>

                                        @if($agendamento->status === 'CANCELADO')

                                            <span class="badge badge-danger">

                                                <i class="fas fa-ban"></i>

                                                Cancelado

                                            </span>

                                        @elseif($agendamento->status === 'CONCLUIDO')

                                            <span class="badge badge-success">

                                                <i class="fas fa-check-circle"></i>

                                                Concluído

                                            </span>

                                        @else

                                            <span class="badge badge-info">

                                                {{ $agendamento->status ?? 'AGENDADO' }}

                                            </span>

                                        @endif

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted p-5">

                    <i class="fas fa-search fa-2x mb-3"></i>

                    <h5>
                        Nenhum transporte encontrado
                    </h5>

                    <p class="mb-0">

                        Não existem transportes para os filtros informados.

                    </p>

                </div>

            @endif

        </div>

    </div>


@stop



@section('css')

    <style>

        /*
        |--------------------------------------------------------------------------
        | CARDS
        |--------------------------------------------------------------------------
        */

        .small-box {

            border-radius: 6px;

        }


        /*
        |--------------------------------------------------------------------------
        | TABELAS
        |--------------------------------------------------------------------------
        */

        .table th {

            white-space: nowrap;

            vertical-align: middle;

        }


        .table td {

            vertical-align: middle;

        }


        /*
        |--------------------------------------------------------------------------
        | IMPRESSÃO
        |--------------------------------------------------------------------------
        */

        @media print {

            .main-sidebar,
            .main-header,
            .content-header,
            .card-footer,
            .btn,
            .card-tools {

                display: none !important;

            }


            .content-wrapper {

                margin-left: 0 !important;

            }


            .content {

                padding: 0 !important;

            }


            .card {

                box-shadow: none !important;

                border: 1px solid #ddd !important;

                page-break-inside: avoid;

            }


            .small-box {

                border: 1px solid #ddd;

            }

        }


        /*
        |--------------------------------------------------------------------------
        | MOBILE
        |--------------------------------------------------------------------------
        */

        @media (max-width: 767.98px) {

            .card-header {

                padding: .75rem;

            }


            .card-title {

                font-size: 1rem;

            }


            .small-box h3 {

                font-size: 22px;

            }


            .small-box p {

                font-size: 13px;

            }


            .table {

                font-size: 13px;

            }

        }

    </style>

@stop



@section('js')

    <script>

        $(document).ready(function () {

            /*
            |--------------------------------------------------------------------------
            | VALIDAÇÃO DO PERÍODO
            |--------------------------------------------------------------------------
            */

            $('form').on('submit', function (e) {

                let dataInicial =
                    $('#data_inicial').val();

                let dataFinal =
                    $('#data_final').val();


                if (
                    dataInicial &&
                    dataFinal &&
                    dataInicial > dataFinal
                ) {

                    e.preventDefault();


                    Swal.fire({

                        icon: 'warning',

                        title: 'Período inválido',

                        text:
                            'A data inicial não pode ser maior que a data final.',

                        confirmButtonText:
                            'Fechar'

                    });

                }

            });

        });

    </script>

@stop