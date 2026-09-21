@extends('adminlte::page')

@section('title', 'Relatório de Alta - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-file-medical-alt text-success mr-2"></i>
                Relatório de Alta
            </h1>
            <p class="text-muted mb-0">
                Protocolo de Próstata
            </p>
        </div>

        <div class="mt-3 mt-md-0 d-flex flex-wrap">
            <a href="{{ route('protocolos.prostata.relatorio.alta.excel') }}" class="btn btn-success btn-sm mr-2 mb-2 mb-md-0">
                <i class="fas fa-file-excel mr-1"></i>
                Exportar para Excel
            </a>

            <a href="{{ route('protocolos_painel.index') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-check mr-2"></i>
                Pacientes que receberam alta
            </h3>
        </div>

        <div class="card-body">
            <div class="alert alert-light border">
                <i class="fas fa-info-circle text-info mr-1"></i>
                Este relatório considera a alta pelo fluxo do protocolo:
                <strong>Oncologia = NÃO</strong> ou
                <strong>Oncologia = SIM</strong> com
                <strong>agendamento da Oncologia preenchido</strong>.
                O campo <strong>Status do Paciente</strong> não é utilizado para identificar a alta.
            </div>

            <div class="table-responsive">
                <table id="tabelaAltas" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Data de início</th>
                            <th>Resultado da biópsia</th>
                            <th>Oncologia</th>
                            <th>Agendamento Oncologia</th>
                            <th>Tipo de Alta</th>
                            <th>Data da alta</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acompanhamentos as $acompanhamento)
                            @php
                                $paciente = $acompanhamento->paciente;
                                $nomePaciente = $paciente->paciente
                                    ?? $paciente->nome
                                    ?? 'Paciente não informado';

                                $cns = $paciente->cartaosus ?? '-';

                                $tipoAlta = $acompanhamento->tipo_alta
                                    ?? ($acompanhamento->oncologia === 'sim'
                                        ? 'Alta por Oncologia'
                                        : 'Alta');
                            @endphp

                            <tr>
                                <td>
                                    <strong>{{ $nomePaciente }}</strong>
                                    <br>
                                    <small class="text-muted">
                                        ID: {{ $acompanhamento->idpaciente }}
                                    </small>
                                </td>

                                <td>{{ $cns }}</td>

                                <td>
                                    {{ $acompanhamento->data_inicio
                                        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($acompanhamento->resultado_biopsia === 'positivo')
                                        <span class="badge badge-danger">POSITIVO</span>
                                    @elseif($acompanhamento->resultado_biopsia === 'negativo')
                                        <span class="badge badge-success">NEGATIVO</span>
                                    @elseif($acompanhamento->resultado_biopsia === 'inconclusivo')
                                        <span class="badge badge-warning">INCONCLUSIVO</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($acompanhamento->oncologia === 'sim')
                                        <span class="badge badge-primary">SIM</span>
                                    @elseif($acompanhamento->oncologia === 'nao')
                                        <span class="badge badge-secondary">NÃO</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($acompanhamento->agendado_oncologia)
                                        <span class="badge badge-success">
                                            {{ \Carbon\Carbon::parse($acompanhamento->agendado_oncologia)->format('d/m/Y') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>

                                <td>
                                    @if($acompanhamento->oncologia === 'sim')
                                        <span class="badge badge-info">
                                            <i class="fas fa-hospital mr-1"></i>
                                            Alta por Oncologia
                                        </span>
                                    @else
                                        <span class="badge badge-success">
                                            <i class="fas fa-check mr-1"></i>
                                            Alta
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $acompanhamento->updated_at
                                        ? \Carbon\Carbon::parse($acompanhamento->updated_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="text-center">
                                    <a href="{{ route('protocolos.prostata.relatorio.alta.visualizar', $acompanhamento) }}"
                                       class="btn btn-info btn-sm"
                                       title="Visualizar dados completos">
                                        <i class="fas fa-eye mr-1"></i>
                                        Visualizar
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    Nenhum paciente com alta encontrado.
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
        #tabelaAltas th,
        #tabelaAltas td {
            vertical-align: middle;
        }

        @media (max-width: 767.98px) {
            #tabelaAltas {
                min-width: 1000px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaAltas').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [[7, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });
            }
        });
    </script>
@stop
