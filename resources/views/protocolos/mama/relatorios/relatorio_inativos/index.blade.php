@extends('adminlte::page')

@section('title', 'Inativos - Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;">
                <i class="fas fa-user-slash mr-2"></i>
                Inativos — Protocolo de Mama
            </h1>
            <div style="font-size:12px;color:#64748b;line-height:1.4;">
                Relação de pacientes inativados do protocolo.
            </div>
        </div>

        <div class="mt-2 mt-md-0 d-flex align-items-center" style="gap:8px;">
            <a
                href="{{ route('protocolos.mama.relatorio.inativos.excel') }}"
                class="btn btn-success"
            >
                <i class="fas fa-file-excel mr-1"></i>
                Baixar Excel
            </a>
            <a href="{{ url()->previous() }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
    <div class="mama-page">
        <div class="card mama-card">
            <div class="card-body p-3">
                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-box-mini">
                            <div class="info-box-mini-icon">
                                <i class="fas fa-user-slash"></i>
                            </div>
                            <div>
                                <div class="info-box-mini-label">Total de inativos</div>
                                <div class="info-box-mini-value">{{ $totalInativos }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table id="tabelaInativosMama" class="table table-sm table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>CPF</th>
                                <th>Cartão SUS</th>
                                <th>Nascimento</th>
                                <th>Unidade de referência</th>
                                <th>Data início</th>
                                <th>Motivo da inativação</th>
                                <th>Observação</th>
                                <th>Última atualização</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($inativos as $inativo)
                                @php
                                    $paciente = $inativo->paciente;
                                    $formatarData = function ($data) {
                                        return $data
                                            ? \Carbon\Carbon::parse($data)->format('d/m/Y')
                                            : '-';
                                    };
                                @endphp
                                <tr>
                                    <td>
                                        <div class="font-weight-bold text-dark">
                                            {{ $paciente->paciente ?? '-' }}
                                        </div>
                                        <small class="text-muted">
                                            ID acompanhamento: {{ $inativo->id }}
                                        </small>
                                    </td>
                                    <td>{{ $paciente->cpf ?: '-' }}</td>
                                    <td>{{ $inativo->cns_relatorio ?: '-' }}</td>
                                    <td>{{ $formatarData($paciente?->datanascimento) }}</td>
                                    <td>{{ $inativo->nome_unidade_referencia ?: '-' }}</td>
                                    <td>{{ $formatarData($inativo->data_inicio) }}</td>
                                    <td>
                                        <span class="badge badge-warning">
                                            {{ match ($inativo->motivo_inativacao) {
                                                'obito' => 'Óbito',
                                                'desistencia' => 'Desistência',
                                                'cadastro_equivocado' => 'Cadastro equivocado',
                                                'mudanca_municipio' => 'Mudança de município',
                                                'outros' => 'Outros',
                                                default => $inativo->motivo_inativacao ?: '-',
                                            } }}
                                        </span>
                                    </td>
                                    <td style="min-width:260px;white-space:pre-wrap;">
                                        {{ $inativo->observacao_inativacao ?: '-' }}
                                    </td>
                                    <td>{{ $formatarData($inativo->updated_at) }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center text-muted py-4">
                                        Nenhum paciente inativo encontrado para a unidade.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2 text-muted" style="font-size:11px;">
                    <i class="fas fa-info-circle mr-1"></i>
                    O relatório considera somente registros inativados com motivo de inativação informado.
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .mama-page {
            font-size: 12.5px;
        }

        .mama-card {
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            box-shadow: 0 3px 12px rgba(15, 23, 42, .05);
            overflow: hidden;
        }

        .info-box-mini {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #fff;
        }

        .info-box-mini-icon {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: #fff8e1;
            color: #f57c00;
        }

        .info-box-mini-label {
            font-size: 11px;
            color: #64748b;
        }

        .info-box-mini-value {
            font-size: 19px;
            line-height: 1.1;
            font-weight: 800;
            color: #0f172a;
        }

        #tabelaInativosMama {
            font-size: 11.5px;
        }

        #tabelaInativosMama thead th {
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            vertical-align: middle;
            white-space: nowrap;
        }

        #tabelaInativosMama td {
            vertical-align: middle;
        }

        .badge {
            font-size: 10.5px;
            padding: 5px 7px;
        }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaInativosMama').DataTable({
                    pageLength: 25,
                    order: [[5, 'desc']],
                    scrollX: true,
                    autoWidth: false,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });
            }
        });
    </script>
@stop
