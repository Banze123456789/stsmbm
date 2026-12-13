@extends('adminlte::page')

@section('title', 'Altas - Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;">
                <i class="fas fa-user-check mr-2"></i>
                Altas — Protocolo de Mama
            </h1>
            <div style="font-size:12px;color:#64748b;line-height:1.4;">
                Relação de pacientes que receberam alta do acompanhamento.
            </div>
        </div>

        <div class="mt-2 mt-md-0 d-flex align-items-center" style="gap:8px;">
            <a
                href="{{ route('protocolos.mama.relatorio.alta.excel', array_filter([
                    'data_inicio' => $dataInicioFiltro ?? null,
                    'data_fim' => $dataFimFiltro ?? null,
                ])) }}"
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
                <form method="GET" action="{{ route('protocolos.mama.relatorio.alta') }}" class="mb-3">
                    <div class="row align-items-end">
                        <div class="col-md-3">
                            <label for="data_inicio" class="mb-1">Data inicial</label>
                            <input
                                type="date"
                                name="data_inicio"
                                id="data_inicio"
                                class="form-control form-control-sm"
                                value="{{ $dataInicioFiltro ?? '' }}"
                            >
                        </div>

                        <div class="col-md-3">
                            <label for="data_fim" class="mb-1">Data final</label>
                            <input
                                type="date"
                                name="data_fim"
                                id="data_fim"
                                class="form-control form-control-sm"
                                value="{{ $dataFimFiltro ?? '' }}"
                            >
                        </div>

                        <div class="col-md-auto mt-2 mt-md-0">
                            <button type="submit" class="btn btn-primary btn-sm">
                                <i class="fas fa-search mr-1"></i>
                                Pesquisar
                            </button>

                            @if (!empty($dataInicioFiltro) || !empty($dataFimFiltro))
                                <a
                                    href="{{ route('protocolos.mama.relatorio.alta') }}"
                                    class="btn btn-secondary btn-sm"
                                >
                                    <i class="fas fa-eraser mr-1"></i>
                                    Limpar
                                </a>
                            @endif
                        </div>
                    </div>

                    <div class="mt-2" style="font-size:11px;color:#64748b;">
                        A pesquisa considera a <strong>Data início</strong> do acompanhamento e inclui todo o período informado.
                    </div>
                </form>

                @if ($errors->any())
                    <div class="alert alert-danger py-2 px-3 mb-3" style="font-size:12px;">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div class="row mb-3">
                    <div class="col-md-4">
                        <div class="info-box-mini">
                            <div class="info-box-mini-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div>
                                <div class="info-box-mini-label">Total de altas</div>
                                <div class="info-box-mini-value">{{ $totalAltas }}</div>
                            </div>
                        </div>
                    </div>

                    @if (!empty($dataInicioFiltro) || !empty($dataFimFiltro))
                        <div class="col-md-8 mt-2 mt-md-0">
                            <div class="info-box-mini">
                                <div class="info-box-mini-icon">
                                    <i class="fas fa-calendar-alt"></i>
                                </div>
                                <div>
                                    <div class="info-box-mini-label">Período pesquisado pela Data início</div>
                                    <div style="font-size:13px;font-weight:700;color:#0f172a;">
                                        {{ $dataInicioFiltro ? \Carbon\Carbon::parse($dataInicioFiltro)->format('d/m/Y') : 'Sem início' }}
                                        até
                                        {{ $dataFimFiltro ? \Carbon\Carbon::parse($dataFimFiltro)->format('d/m/Y') : 'Sem fim' }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="table-responsive">
                    <table id="tabelaAltasMama" class="table table-sm table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Paciente</th>
                                <th>CNS</th>
                                <th>Data início</th>
                                <th>Resultado biópsia</th>
                                <th>Mastologia</th>
                                <th>Oncologia</th>
                                <th>Tipo de Alta</th>
                                <th class="text-center">Visualizar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($altas as $alta)
                                @php
                                    $paciente = $alta->paciente;
                                    $tipoAlta = $alta->tipo_alta;
                                    $modalId = 'modalAltaMama_' . $alta->id;

                                    $nomeUnidadeReferencia = '-';

                                    if (!empty($paciente?->idunidade)) {
                                        $nomeUnidadeReferencia = \Illuminate\Support\Facades\DB::table('unidades')
                                            ->where('idunidade', $paciente->idunidade)
                                            ->value('unidade') ?? '-';
                                    }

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
                                            Nascimento: {{ $formatarData($paciente?->datanascimento) }}
                                        </small>
                                        <small class="text-muted d-block">
                                            Unidade de referência: {{ $nomeUnidadeReferencia }}
                                        </small>
                                    </td>

                                    <td>
                                        <div>{{ $alta->cns_relatorio ?: '-' }}</div>
                                        <small class="text-muted">
                                            CPF: {{ $paciente->cpf ?: '-' }}
                                        </small>
                                    </td>

                                    <td>{{ $formatarData($alta->data_inicio) }}</td>

                                    <td>
                                        {{ $formatarData($alta->data_resultado_biopsia) }}
                                    </td>

                                    <td>
                                        {{ $formatarData($alta->data_consulta_masto) }}
                                    </td>

                                    <td>
                                        {{ $formatarData($alta->data_consulta_oncologista) }}
                                    </td>

                                    <td>
                                        @if ($tipoAlta === 'Exame negativo')
                                            <span class="badge badge-success">Exame negativo</span>
                                        @elseif ($tipoAlta === 'Situação resolvida')
                                            <span class="badge badge-primary">Situação resolvida</span>
                                        @elseif ($tipoAlta === 'Acompanhamento com Mastologista')
                                            <span class="badge badge-info">Acompanhamento com Mastologista</span>
                                        @else
                                            <span class="badge badge-warning">Encaminhamento para Oncologia</span>
                                        @endif
                                    </td>

                                    <td class="text-center">
                                        <button
                                            type="button"
                                            class="btn btn-sm btn-outline-primary btn-visualizar-alta"
                                            data-toggle="modal"
                                            data-target="#{{ $modalId }}"
                                            title="Visualizar acompanhamento completo"
                                        >
                                            <i class="fas fa-eye mr-1"></i>
                                            Visualizar
                                        </button>
                                    </td>
                                </tr>

                                {{-- =====================================================
                                     DETALHAMENTO COMPLETO DO PACIENTE
                                ====================================================== --}}
                                <div
                                    class="modal fade"
                                    id="{{ $modalId }}"
                                    tabindex="-1"
                                    role="dialog"
                                    aria-labelledby="{{ $modalId }}Label"
                                    aria-hidden="true"
                                >
                                    <div class="modal-dialog modal-xl modal-dialog-scrollable" role="document">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <div>
                                                    <h5 class="modal-title font-weight-bold" id="{{ $modalId }}Label">
                                                        <i class="fas fa-file-medical-alt text-primary mr-2"></i>
                                                        Histórico completo — {{ $paciente->paciente ?? 'Paciente' }}
                                                    </h5>
                                                    <div class="modal-subtitle">
                                                        Todos os dados registrados no acompanhamento até a alta.
                                                    </div>
                                                </div>

                                                <button type="button" class="close" data-dismiss="modal" aria-label="Fechar">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="alta-section">
                                                    <div class="alta-section-title">
                                                        <i class="fas fa-user"></i>
                                                        Dados do paciente
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-5">
                                                            <div class="detail-label">Paciente</div>
                                                            <div class="detail-value">{{ $paciente->paciente ?? '-' }}</div>
                                                            <div class="text-muted" style="font-size:11px;">
                                                                Unidade de referência: {{ $nomeUnidadeReferencia }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <div class="detail-label">Nascimento</div>
                                                            <div class="detail-value">{{ $formatarData($paciente?->datanascimento) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">CNS</div>
                                                            <div class="detail-value">{{ $alta->cns_relatorio ?: '-' }}</div>
                                                            <div class="text-muted" style="font-size:11px;">
                                                                CPF: {{ $paciente->cpf ?: '-' }}
                                                            </div>
                                                        </div>

                                                        <div class="col-md-2">
                                                            <div class="detail-label">ID acompanhamento</div>
                                                            <div class="detail-value">{{ $alta->id }}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="alta-section">
                                                    <div class="alta-section-title">
                                                        <i class="fas fa-calendar-alt"></i>
                                                        Início e biópsia
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="detail-label">Data de início</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_inicio) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Exames</div>
                                                            <div class="detail-value detail-text">{{ $alta->exames ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Solicitação da biópsia</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_solicitacao_biopsia) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Realização da biópsia</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_realizacao_biopsia) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Tempo de realização</div>
                                                            <div class="detail-value">{{ $alta->tempo_realizacao_biopsia !== null && $alta->tempo_realizacao_biopsia !== '' ? $alta->tempo_realizacao_biopsia . ' dias' : '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">BI-RADS</div>
                                                            <div class="detail-value">{{ $alta->mamografia_birads ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Resultado da biópsia</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_resultado_biopsia) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Tempo para resultado</div>
                                                            <div class="detail-value">{{ $alta->tempo_recebimento_resultado !== null && $alta->tempo_recebimento_resultado !== '' ? $alta->tempo_recebimento_resultado . ' dias' : '-' }}</div>
                                                        </div>

                                                        <div class="col-12">
                                                            <div class="detail-label">Descrição do resultado</div>
                                                            <div class="detail-value detail-text">{{ $alta->descrever_resultado ?: '-' }}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="alta-section">
                                                    <div class="alta-section-title">
                                                        <i class="fas fa-user-md"></i>
                                                        Mastologia
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="detail-label">Data da consulta</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_consulta_masto) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Tempo até Mastologia</div>
                                                            <div class="detail-value">{{ $alta->tempo_resultado_masto !== null && $alta->tempo_resultado_masto !== '' ? $alta->tempo_resultado_masto . ' dias' : '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Status</div>
                                                            <div class="detail-value">{{ $alta->status ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Situação</div>
                                                            <div class="detail-value">{{ $alta->situacao ?: '-' }}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="alta-section">
                                                    <div class="alta-section-title">
                                                        <i class="fas fa-hospital"></i>
                                                        Oncologia
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <div class="detail-label">Encaminhado para Oncologia</div>
                                                            <div class="detail-value">{{ $alta->encaminhado_onco ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Data da consulta</div>
                                                            <div class="detail-value">{{ $formatarData($alta->data_consulta_oncologista) }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Tempo até Oncologia</div>
                                                            <div class="detail-value">{{ $alta->tempo_consulta_oncologista !== null && $alta->tempo_consulta_oncologista !== '' ? $alta->tempo_consulta_oncologista . ' dias' : '-' }}</div>
                                                        </div>

                                                        <div class="col-md-3">
                                                            <div class="detail-label">Local de agendamento</div>
                                                            <div class="detail-value detail-text">{{ $alta->local_agendamento_onco ?: '-' }}</div>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="alta-section">
                                                    <div class="alta-section-title">
                                                        <i class="fas fa-clipboard-check"></i>
                                                        Desfecho e alta
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-4">
                                                            <div class="detail-label">Tipo de Alta</div>
                                                            <div class="detail-value">
                                                                <span class="alta-status-badge">
                                                                    {{ $tipoAlta }}
                                                                </span>
                                                            </div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="detail-label">Tratamento</div>
                                                            <div class="detail-value detail-text">{{ $alta->tratamento ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-4">
                                                            <div class="detail-label">Desfecho</div>
                                                            <div class="detail-value detail-text">{{ $alta->desfecho ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-md-4 mt-3">
                                                            <div class="detail-label">Realizado contato</div>
                                                            <div class="detail-value">{{ $alta->realizado_contato ?: '-' }}</div>
                                                        </div>

                                                        <div class="col-12 mt-3">
                                                            <div class="detail-label">Observações</div>
                                                            <div class="detail-value detail-text detail-large-text">{{ $alta->observacoes ?: '-' }}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                    <i class="fas fa-times mr-1"></i>
                                                    Fechar
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">
                                        Nenhuma alta encontrada para a unidade.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2 text-muted" style="font-size:11px;">
                    <i class="fas fa-info-circle mr-1"></i>
                    A tela apresenta apenas os principais dados. Use <strong>Visualizar</strong> para consultar o acompanhamento completo.
                    O Excel permanece completo, com todos os campos do relatório.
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
            background: #e8f5e9;
            color: #2e7d32;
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

        #tabelaAltasMama {
            font-size: 11.5px;
        }

        #tabelaAltasMama thead th {
            background: #f8fafc;
            color: #334155;
            font-weight: 700;
            vertical-align: middle;
            white-space: nowrap;
        }

        #tabelaAltasMama td {
            vertical-align: middle;
        }

        #tabelaAltasMama tbody tr {
            height: 48px;
        }

        .badge {
            font-size: 10.5px;
            padding: 5px 7px;
        }

        .btn-visualizar-alta {
            white-space: nowrap;
            font-size: 11px;
            padding: 5px 9px;
        }

        .modal-xl {
            max-width: 1140px;
        }

        .modal-title {
            font-size: 16px;
            color: #0f172a;
        }

        .modal-subtitle {
            margin-top: 2px;
            color: #64748b;
            font-size: 11.5px;
        }

        .alta-section {
            margin-bottom: 14px;
            padding: 13px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 9px;
            background: #fff;
        }

        .alta-section:last-child {
            margin-bottom: 0;
        }

        .alta-section-title {
            display: flex;
            align-items: center;
            gap: 7px;
            margin-bottom: 12px;
            padding-bottom: 7px;
            border-bottom: 1px solid #e2e8f0;
            color: #1e3a8a;
            font-size: 13px;
            font-weight: 700;
        }

        .alta-section-title i {
            width: 20px;
            text-align: center;
        }

        .detail-label {
            margin-bottom: 3px;
            color: #64748b;
            font-size: 10.5px;
            font-weight: 600;
        }

        .detail-value {
            min-height: 22px;
            color: #0f172a;
            font-size: 12px;
            font-weight: 500;
            word-break: break-word;
        }

        .detail-text {
            white-space: pre-wrap;
        }

        .detail-large-text {
            min-height: 42px;
            padding: 8px 9px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            background: #f8fafc;
        }

        .alta-status-badge {
            display: inline-block;
            padding: 5px 8px;
            border-radius: 6px;
            background: #eef2ff;
            color: #3730a3;
            font-size: 10.5px;
            font-weight: 700;
        }

        @media (max-width: 767.98px) {
            .modal-dialog {
                margin: .5rem;
            }

            .alta-section {
                padding: 11px;
            }
        }
    </style>
@stop

@section('js')
    <script>
        $(function () {
            if ($.fn.DataTable) {
                $('#tabelaAltasMama').DataTable({
                    pageLength: 25,
                    order: [[2, 'desc']],
                    scrollX: true,
                    autoWidth: false,
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    },
                    columnDefs: [
                        {
                            targets: [7],
                            orderable: false,
                            searchable: false
                        }
                    ]
                });
            }
        });
    </script>
@stop
