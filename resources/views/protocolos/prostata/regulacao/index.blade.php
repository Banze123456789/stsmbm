@extends('adminlte::page')

@section('title', 'Regulação - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-hospital-user mr-2"></i>
                Regulação - Protocolo de Próstata
            </h1>

            <p class="text-muted mb-0">
                Controle dos pacientes encaminhados para a Regulação.
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="{{ url('/protocolos') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

    @if(session('success'))
        <div class="alert alert-success">
            <i class="fas fa-check-circle mr-1"></i>
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- INDICADORES --}}
    <div class="row">

        <div class="col-12 col-sm-6 col-lg-4">
            <div class="info-box">
                <span class="info-box-icon bg-primary">
                    <i class="fas fa-users"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Pacientes em Regulação</span>
                    <span class="info-box-number">{{ $totalPacientes }}</span>
                </div>
            </div>
        </div>


        <div class="col-12 col-sm-6 col-lg-4">
            <div class="info-box">
                <span class="info-box-icon bg-warning">
                    <i class="fas fa-calendar-times"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Aguardando Biópsia</span>
                    <span class="info-box-number">{{ $aguardandoBiopsia }}</span>
                </div>
            </div>
        </div>


        <div class="col-12 col-sm-6 col-lg-4">
            <div class="info-box">
                <span class="info-box-icon bg-success">
                    <i class="fas fa-calendar-check"></i>
                </span>

                <div class="info-box-content">
                    <span class="info-box-text">Biópsias Agendadas</span>
                    <span class="info-box-number">{{ $biopsiasAgendadas }}</span>
                </div>
            </div>
        </div>

    </div>


    {{-- LISTAGEM --}}
    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-list mr-1"></i>
                Pacientes para Regulação
            </h3>

        </div>


        <div class="card-body p-0">

            <div class="table-responsive">

                <table id="tabelaRegulacao"
                       class="table table-striped table-hover mb-0">

                    <thead class="bg-primary text-white">

                        <tr>

                            <th>Paciente</th>

                            <th>CNS / CPF</th>

                            <th>Data de início</th>
                            <th>Dias desde a inserção</th>

                            <th>Anticoagulante</th>

                            <th>Biópsia</th>

                            <th>Status</th>

                            <th class="text-center">Ação</th>
                            <th>Prioridade</th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($acompanhamentos as $acompanhamento)

                            @php

                                $biopsiaAtual = $acompanhamento->biopsias
                                    ->sortByDesc('id')
                                    ->first();

                                $dataBiopsia = $biopsiaAtual?->data_agendamento
                                    ? \Carbon\Carbon::parse($biopsiaAtual->data_agendamento)
                                    : null;

                                $dataRetiradaGuia = $biopsiaAtual?->data_retirada_guia
                                    ? \Carbon\Carbon::parse($biopsiaAtual->data_retirada_guia)
                                    : null;

                                $biopsiaVencida = $dataBiopsia
                                    && $dataBiopsia->isPast()
                                    && !$dataBiopsia->isToday();

                                // Após completar 30 dias da data de início,
                                // o paciente fica em prioridade e a linha vermelha.
                                $dataInicio = $acompanhamento->data_inicio
                                    ? \Carbon\Carbon::parse($acompanhamento->data_inicio)
                                    : null;

                                $atrasado30Dias = $dataInicio
                                    ? $dataInicio->copy()->addDays(30)->isPast()
                                    : false;

                                $diasDesdeInsercao = $dataInicio
                                    ? $dataInicio->copy()->startOfDay()->diffInDays(now()->startOfDay())
                                    : null;

                                // Somente visual:
                                // faltando de 15 até 0 dias para a biópsia,
                                // sem retirada da guia, a linha fica amarela.
                                $diasParaBiopsia = $dataBiopsia
                                    ? now()->startOfDay()->diffInDays(
                                        $dataBiopsia->copy()->startOfDay(),
                                        false
                                    )
                                    : null;

                                $biopsiaProximaSemGuia = $dataBiopsia
                                    && !$dataRetiradaGuia
                                    && $diasParaBiopsia !== null
                                    && $diasParaBiopsia >= 0
                                    && $diasParaBiopsia <= 15;

                            @endphp


                            <tr class="{{ $atrasado30Dias ? 'table-danger' : ($biopsiaProximaSemGuia ? 'table-warning' : '') }}">

                                {{-- PACIENTE --}}
                                <td>

                                    <strong>
                                        {{ $acompanhamento->paciente->paciente ?? '-' }}
                                    </strong>

                                </td>


                                {{-- CNS / CPF --}}
                                <td>

                                    <strong>CNS:</strong>
                                    {{ $acompanhamento->paciente->cartaosus ?? '-' }}

                                    <br>

                                    <strong>CPF:</strong>
                                    {{ $acompanhamento->paciente->cpf ?? '-' }}

                                </td>


                                {{-- DATA DE INÍCIO --}}
                                <td>

                                    {{ $acompanhamento->data_inicio
                                        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y')
                                        : '-' }}

                                </td>


                                {{-- DIAS DESDE A INSERÇÃO --}}
                                <td class="text-center">
                                    @if(!is_null($diasDesdeInsercao))
                                        <span class="badge {{ $atrasado30Dias ? 'badge-danger' : 'badge-info' }}">
                                            {{ $diasDesdeInsercao }}
                                            {{ $diasDesdeInsercao == 1 ? 'dia' : 'dias' }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>


                                {{-- ANTICOAGULANTE --}}
                                <td>

                                    @if($acompanhamento->usa_anticoagulante)

                                        <span class="badge badge-danger">

                                            <i class="fas fa-exclamation-triangle mr-1"></i>

                                            Sim

                                        </span>


                                        @if(!empty($acompanhamento->anticoagulante))

                                            <br>

                                            <strong class="text-danger">

                                                {{ $acompanhamento->anticoagulante }}

                                            </strong>

                                        @endif


                                        @if(!empty($acompanhamento->observacao_anticoagulante))

                                            <br>

                                            <small class="text-muted">

                                                {{ $acompanhamento->observacao_anticoagulante }}

                                            </small>

                                        @endif

                                    @else

                                        <span class="badge badge-success">

                                            <i class="fas fa-check mr-1"></i>

                                            Não

                                        </span>

                                    @endif

                                </td>


                                {{-- BIÓPSIA --}}
                                <td>

                                    @if($dataBiopsia)

                                        @if($biopsiaVencida)

                                            <span class="badge badge-danger">

                                                <i class="fas fa-exclamation-triangle mr-1"></i>

                                                {{ $dataBiopsia->format('d/m/Y') }}

                                            </span>

                                        @else

                                            <span class="badge badge-success">

                                                <i class="fas fa-calendar-check mr-1"></i>

                                                {{ $dataBiopsia->format('d/m/Y') }}

                                            </span>

                                        @endif

                                        <br>

                                        @if($dataRetiradaGuia)

                                            <small class="text-success">

                                                <i class="fas fa-check-circle mr-1"></i>

                                                Guia retirada em
                                                {{ $dataRetiradaGuia->format('d/m/Y') }}

                                            </small>

                                        @else

                                            <span class="badge badge-dark font-weight-bold">
                                                <i class="fas fa-file-medical mr-1"></i>
                                                Aguardando retirada da guia
                                            </span>

                                        @endif

                                    @else

                                        <span class="badge badge-warning">

                                            <i class="fas fa-clock mr-1"></i>

                                            Aguardando agendamento

                                        </span>

                                    @endif

                                </td>


                                {{-- STATUS --}}
                                <td>

                                    @if($acompanhamento->origem_regulacao === 'acompanhamento')

                                        <span class="badge badge-warning">
                                            <i class="fas fa-undo mr-1"></i>
                                            Devolvido pelo Acompanhamento
                                        </span>

                                    @elseif($acompanhamento->origem_regulacao === 'reavaliacao')

                                        <span class="badge badge-warning">
                                            <i class="fas fa-undo mr-1"></i>
                                            Devolvido pela Reavaliação
                                        </span>

                                    @else

                                        <span class="badge badge-info">
                                            Em Regulação
                                        </span>

                                    @endif

                                </td>


                                {{-- AÇÃO --}}
                                <td class="text-center">

                                    <a href="{{ route(
                                        'protocolos.prostata.regulacao.editar',
                                        $acompanhamento
                                    ) }}"
                                       class="btn btn-primary btn-sm"
                                       title="Abrir atendimento da Regulação">

                                        <i class="fas fa-edit mr-1"></i>

                                        Regular

                                    </a>

                                </td>

                                {{-- PRIORIDADE --}}
                                <td>
                                    {{ $atrasado30Dias ? 1 : 0 }}
                                </td>

                            </tr>


                        @empty

                            <tr>

                                <td colspan="9"
                                    class="text-center text-muted py-4">

                                    <i class="fas fa-info-circle mr-1"></i>

                                    Nenhum paciente aguardando atendimento da Regulação.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop


@section('css')

    <style>

        .table td,
        .table th {
            vertical-align: middle;
        }

        .info-box {
            min-height: 90px;
        }

        @media (max-width: 767.98px) {

            .content-header h1 {
                font-size: 1.45rem;
            }

            .table td,
            .table th {
                font-size: 13px;
            }

            .table .btn {
                white-space: nowrap;
            }

        }

    </style>

@stop


@section('js')

    <script>

        $(function () {

            $('#tabelaRegulacao').DataTable({

                responsive: true,

                autoWidth: false,

                pageLength: 25,

                // Pacientes com mais de 30 dias ficam sempre no topo.
                order: [[8, 'desc'], [2, 'asc']],

                columnDefs: [
                    {
                        targets: 8,
                        visible: false,
                        searchable: false
                    }
                ],

                language: {
                    url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                }

            });

        });

    </script>

@stop
