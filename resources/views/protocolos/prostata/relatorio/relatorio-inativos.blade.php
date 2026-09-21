@extends('adminlte::page')

@section('title', 'Pacientes Inativos - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-slash text-secondary mr-2"></i>
                Pacientes Inativos
            </h1>
            <p class="text-muted mb-0">
                Protocolo de Próstata
            </p>
        </div>

        <div class="mt-3 mt-md-0 d-flex flex-wrap">
            <a href="{{ route('protocolos.prostata.relatorio.inativos.excel') }}" class="btn btn-success btn-sm mr-2 mb-2 mb-md-0">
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
    <div class="row">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3>{{ $totais['total'] }}</h3>
                    <p>Total de inativos</p>
                </div>
                <div class="icon"><i class="fas fa-users-slash"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3>{{ $totais['obito'] }}</h3>
                    <p>Óbito</p>
                </div>
                <div class="icon"><i class="fas fa-cross"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3>{{ $totais['desistencia'] }}</h3>
                    <p>Desistência</p>
                </div>
                <div class="icon"><i class="fas fa-sign-out-alt"></i></div>
            </div>
        </div>

        <div class="col-12 col-sm-6 col-lg-3">
            <div class="small-box bg-dark">
                <div class="inner">
                    <h3>{{ $totais['inativo'] }}</h3>
                    <p>INATIVO</p>
                </div>
                <div class="icon"><i class="fas fa-user-slash"></i></div>
            </div>
        </div>
    </div>

    <div class="card card-secondary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-list mr-2"></i>
                Relação de pacientes inativos
            </h3>
        </div>

        <div class="card-body">
            <div class="alert alert-light border">
                <i class="fas fa-info-circle text-info mr-1"></i>
                Este relatório considera somente os status do paciente
                <strong>Óbito</strong>, <strong>Desistência</strong> e <strong>INATIVO</strong>.
                Pacientes encerrados pelo fluxo de alta do protocolo não são duplicados aqui.
            </div>

            <div class="table-responsive">
                <table id="tabelaInativos" class="table table-bordered table-striped table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Data de início</th>
                            <th>Status</th>
                            <th>Data da inativação</th>
                            <th>Justificativa</th>
                            <th>Resultado da biópsia</th>
                            <th>Oncologia</th>
                            <th class="text-center">Ações</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acompanhamentos as $acompanhamento)
                            @php
                                $paciente = $acompanhamento->paciente;
                                $nomePaciente = $paciente?->paciente
                                    ?? $paciente?->nome
                                    ?? 'Paciente não informado';

                                $cns = $paciente?->cartaosus
                                    ?? $paciente?->cartao_sus
                                    ?? $paciente?->cns
                                    ?? '-';

                                $statusLabel = match ($acompanhamento->status_paciente) {
                                    'obito' => 'Óbito',
                                    'desistencia' => 'Desistência',
                                    'inativo' => 'INATIVO',
                                    default => '-',
                                };

                                $statusClass = match ($acompanhamento->status_paciente) {
                                    'obito' => 'danger',
                                    'desistencia' => 'warning',
                                    'inativo' => 'secondary',
                                    default => 'light',
                                };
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

                                <td data-search="{{ $statusLabel }}">
                                    <span class="badge badge-{{ $statusClass }}">
                                        {{ $statusLabel }}
                                    </span>
                                </td>

                                <td>
                                    {{ $acompanhamento->updated_at
                                        ? \Carbon\Carbon::parse($acompanhamento->updated_at)->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="justificativa-cell">
                                    {{ $acompanhamento->justificativa ?: '-' }}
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

                                <td class="text-center">
                                    <a href="{{ route('protocolos.prostata.relatorio.inativos.visualizar', $acompanhamento) }}"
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
                                    Nenhum paciente inativo encontrado.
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
        #tabelaInativos th,
        #tabelaInativos td {
            vertical-align: middle;
        }

        .justificativa-cell {
            max-width: 360px;
            white-space: normal;
        }

        @media (max-width: 767.98px) {
            #tabelaInativos {
                min-width: 1100px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaInativos').DataTable({
                    responsive: false,
                    autoWidth: false,
                    order: [[4, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });
            }
        });
    </script>
@stop
