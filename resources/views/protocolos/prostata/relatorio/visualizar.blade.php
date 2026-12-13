@extends('adminlte::page')

@section('title', 'Visualização da Alta - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-file-medical-alt text-success mr-2"></i>
                Dados da Alta
            </h1>
            <p class="text-muted mb-0">Protocolo de Próstata - visualização completa</p>
        </div>

        <div class="mt-3 mt-md-0 d-flex flex-wrap">
            <button type="button" class="btn btn-success btn-sm mr-2 mb-2 mb-md-0" onclick="window.print()">
                <i class="fas fa-print mr-1"></i>
                Imprimir
            </button>
            <a href="{{ route('protocolos.prostata.relatorio.alta') }}" class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')
    @php
        $paciente = $acompanhamento->paciente;
        $biopsia = $acompanhamento->biopsias->sortByDesc('id')->first();
        $tipoAlta = $acompanhamento->oncologia === 'sim'
            ? 'Alta por Oncologia'
            : 'Alta';

        $nomePaciente = $paciente?->paciente
            ?? $paciente?->nome
            ?? 'Paciente não informado';

        $cns = $paciente?->cartaosus
            ?? $paciente?->cartao_sus
            ?? $paciente?->cns
            ?? '-';
    @endphp

    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-check mr-2"></i>
                {{ $nomePaciente }}
            </h3>
            <div class="card-tools">
                @if($tipoAlta === 'Alta por Oncologia')
                    <span class="badge badge-info">Alta por Oncologia</span>
                @else
                    <span class="badge badge-success">Alta</span>
                @endif
            </div>
        </div>

        <div class="card-body">
            {{-- DADOS DO PACIENTE --}}
            <div class="section-title">
                <i class="fas fa-user text-primary mr-2"></i>
                Dados do paciente
            </div>

            <div class="row info-row">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Paciente</div>
                    <div class="info-value">{{ $nomePaciente }}</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">CNS</div>
                    <div class="info-value">{{ $cns }}</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">ID do paciente</div>
                    <div class="info-value">{{ $acompanhamento->idpaciente }}</div>
                </div>
            </div>

            {{-- INÍCIO --}}
            <div class="section-title mt-4">
                <i class="fas fa-play-circle text-primary mr-2"></i>
                Início do acompanhamento
            </div>

            <div class="row info-row">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Data de início</div>
                    <div class="info-value">
                        {{ $acompanhamento->data_inicio ? $acompanhamento->data_inicio->format('d/m/Y H:i') : '-' }}
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-8">
                    <div class="info-label">Profissional responsável</div>
                    <div class="info-value">
                        {{ $acompanhamento->profissional?->nome ?? '-' }}
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Usa anticoagulante</div>
                    <div class="info-value">{{ $acompanhamento->usa_anticoagulante ? 'SIM' : 'NÃO' }}</div>
                </div>
                @if($acompanhamento->usa_anticoagulante)
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="info-label">Anticoagulante</div>
                        <div class="info-value">{{ $acompanhamento->anticoagulante ?: '-' }}</div>
                    </div>
                    <div class="col-12">
                        <div class="info-label">Observação do anticoagulante</div>
                        <div class="info-value text-pre-line">{{ $acompanhamento->observacao_anticoagulante ?: '-' }}</div>
                    </div>
                @endif
            </div>

            {{-- REGULAÇÃO --}}
            <div class="section-title mt-4">
                <i class="fas fa-phone-alt text-info mr-2"></i>
                Regulação
            </div>

            @if($acompanhamento->contatosRegulacao->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Tipo de contato</th>
                                <th>Detalhe</th>
                                <th>Status</th>
                                <th>Confirmado por</th>
                                <th>Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($acompanhamento->contatosRegulacao as $contato)
                                <tr>
                                    <td>{{ $contato->tipo_contato ?: '-' }}</td>
                                    <td>{{ $contato->detalhe_contato ?: '-' }}</td>
                                    <td>{{ $contato->status_contato ?: '-' }}</td>
                                    <td>{{ $contato->confirmado_por ?: '-' }}</td>
                                    <td class="text-pre-line">{{ $contato->observacao ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-section">Nenhum contato de regulação registrado.</div>
            @endif

            {{-- BIÓPSIA --}}
            <div class="section-title mt-4">
                <i class="fas fa-vial text-warning mr-2"></i>
                Biópsia
            </div>

            @if($acompanhamento->biopsias->count())
                <div class="table-responsive">
                    <table class="table table-bordered table-sm table-hover">
                        <thead>
                            <tr>
                                <th>Agendamento</th>
                                <th>Retirada da guia</th>
                                <th>Realizou</th>
                                <th>Motivo da não realização</th>
                                <th>Observação</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($acompanhamento->biopsias->sortByDesc('id') as $item)
                                <tr>
                                    <td>{{ $item->data_agendamento ? $item->data_agendamento->format('d/m/Y H:i') : '-' }}</td>
                                    <td>{{ $item->data_retirada_guia ? $item->data_retirada_guia->format('d/m/Y H:i') : '-' }}</td>
                                    <td>
                                        @if(is_null($item->realizou_biopsia))
                                            -
                                        @elseif($item->realizou_biopsia)
                                            SIM
                                        @else
                                            NÃO
                                        @endif
                                    </td>
                                    <td>{{ $item->motivo_nao_realizacao ?: '-' }}</td>
                                    <td class="text-pre-line">{{ $item->observacao ?: '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="empty-section">Nenhum registro de biópsia encontrado.</div>
            @endif

            {{-- ACOMPANHAMENTO --}}
            <div class="section-title mt-4">
                <i class="fas fa-notes-medical text-primary mr-2"></i>
                Acompanhamento da Enfermagem
            </div>

            <div class="row info-row">
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Realizou biópsia</div>
                    <div class="info-value">
                        @if(is_null($biopsia?->realizou_biopsia))
                            -
                        @elseif($biopsia->realizou_biopsia)
                            SIM
                        @else
                            NÃO
                        @endif
                    </div>
                </div>
                @if(!$biopsia?->realizou_biopsia)
                    <div class="col-12 col-md-6 col-lg-8">
                        <div class="info-label">Motivo da não realização</div>
                        <div class="info-value">{{ $biopsia?->motivo_nao_realizacao ?: '-' }}</div>
                    </div>
                @endif
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Data do resultado da biópsia</div>
                    <div class="info-value">{{ $acompanhamento->data_resultado_biopsia?->format('d/m/Y') ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Retorno com especialidade</div>
                    <div class="info-value">{{ $acompanhamento->retorno_especialidade?->format('d/m/Y') ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Presença</div>
                    <div class="info-value">
                        {{ $acompanhamento->presenca === 'sim' ? 'SIM' : ($acompanhamento->presenca === 'nao' ? 'NÃO' : '-') }}
                    </div>
                </div>
                @if($acompanhamento->presenca === 'nao')
                    <div class="col-12">
                        <div class="info-label">Motivo da ausência</div>
                        <div class="info-value text-pre-line">{{ $acompanhamento->motivo_presenca ?: '-' }}</div>
                    </div>
                @endif
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-label">Resultado da biópsia</div>
                    <div class="info-value">{{ strtoupper($acompanhamento->resultado_biopsia ?: '-') }}</div>
                </div>
                @if($acompanhamento->resultado_biopsia === 'inconclusivo')
                    <div class="col-12 col-md-6 col-lg-4">
                        <div class="info-label">Imuno-histoquímico</div>
                        <div class="info-value">{{ $acompanhamento->imuno_histoquimico ? 'SIM' : 'NÃO' }}</div>
                    </div>
                @endif
                <div class="col-12">
                    <div class="info-label">Observação do resultado da biópsia</div>
                    <div class="info-value text-pre-line">{{ $acompanhamento->observacao_resultado_biopsia ?: '-' }}</div>
                </div>
                <div class="col-12">
                    <div class="info-label">Observação do acompanhamento</div>
                    <div class="info-value text-pre-line">{{ $acompanhamento->observacao_acompanhamento ?: '-' }}</div>
                </div>
            </div>

            {{-- ONCOLOGIA --}}
            <div class="section-title mt-4">
                <i class="fas fa-hospital text-info mr-2"></i>
                Oncologia
            </div>

            <div class="row info-row">
                <div class="col-12 col-md-4">
                    <div class="info-label">Encaminhamento para Oncologia</div>
                    <div class="info-value">
                        {{ $acompanhamento->oncologia === 'sim' ? 'SIM' : ($acompanhamento->oncologia === 'nao' ? 'NÃO' : '-') }}
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-label">Solicitado em</div>
                    <div class="info-value">{{ $acompanhamento->solicitado_em?->format('d/m/Y') ?? '-' }}</div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-label">Agendado para Oncologia</div>
                    <div class="info-value">{{ $acompanhamento->agendado_oncologia?->format('d/m/Y') ?? '-' }}</div>
                </div>
            </div>

            {{-- EVOLUÇÕES --}}
            <div class="section-title mt-4">
                <i class="fas fa-comments text-purple mr-2"></i>
                Evoluções
            </div>

            @if($acompanhamento->evolucoes->count())
                <div class="timeline">
                    @foreach($acompanhamento->evolucoes->sortByDesc('created_at') as $evolucao)
                        <div class="timeline-item">
                            <div class="timeline-date">
                                {{ $evolucao->created_at ? $evolucao->created_at->format('d/m/Y H:i') : '-' }}
                            </div>
                            <div class="timeline-profissional">
                                {{ $evolucao->profissional?->nome ?? '-' }}
                            </div>
                            <div class="timeline-text text-pre-line">
                                {{ $evolucao->evolucao }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-section">Nenhuma evolução registrada.</div>
            @endif

            {{-- FINALIZAÇÃO --}}
            <div class="section-title mt-4">
                <i class="fas fa-check-circle text-success mr-2"></i>
                Finalização
            </div>

            <div class="row info-row">
                <div class="col-12 col-md-4">
                    <div class="info-label">Tipo de alta</div>
                    <div class="info-value font-weight-bold">{{ $tipoAlta }}</div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-label">Status do paciente</div>
                    <div class="info-value">{{ strtoupper($acompanhamento->status_paciente ?: '-') }}</div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="info-label">Data da alta</div>
                    <div class="info-value">{{ $acompanhamento->updated_at?->format('d/m/Y H:i') ?? '-' }}</div>
                </div>
                <div class="col-12">
                    <div class="info-label">Justificativa</div>
                    <div class="info-value text-pre-line">{{ $acompanhamento->justificativa ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>
@stop

@section('css')
    <style>
        .content-wrapper { background:#f8fafc !important; }
        .content-header { padding-top:10px !important; padding-bottom:10px !important; }
        .content-header h1 { margin:0 !important; color:#172554; font-size:24px !important; font-weight:700; line-height:1.2; }
        .content-header h1 .text-success { color:#16a34a !important; }
        .content-header p.text-muted { color:#64748b !important; font-size:12px; line-height:1.4; }
        .content-header .btn { min-height:36px; padding:7px 14px; border-radius:6px; font-size:12px; font-weight:700; display:inline-flex; align-items:center; justify-content:center; transition:all .18s ease; }
        .content-header .btn:hover { transform:translateY(-1px); box-shadow:0 4px 10px rgba(15,23,42,.10); }

        .content > .card { border:1px solid #dbe4ee !important; border-radius:9px !important; box-shadow:0 2px 8px rgba(15,23,42,.045) !important; overflow:hidden; margin-bottom:12px; }
        .content > .card.card-success { border-top:3px solid #16a34a !important; }
        .content > .card.card-success > .card-header { background:linear-gradient(180deg,#f5fff8 0%,#f0fdf4 100%); }
        .content .card-header { min-height:48px; padding:10px 14px !important; background:linear-gradient(180deg,#fff 0%,#f8fafc 100%); border-bottom:1px solid #e0e7ef !important; display:flex; align-items:center; }
        .content .card-header .card-title { margin:0; color:#173b68; font-size:15px; font-weight:700; line-height:1.25; }
        .content > .card.card-success .card-title { color:#166534; }
        .content .card-header .card-title i { font-size:13px; }
        .content .card-body { padding:14px !important; }

        .card-tools .badge { padding:5px 9px; border-radius:12px; font-size:11px; font-weight:700; }
        .badge-success { background:#dcfce7 !important; color:#166534 !important; }
        .badge-info { background:#dff6fb !important; color:#0e7490 !important; }

        .section-title {
            display:flex; align-items:center; gap:4px; margin-top:14px !important; margin-bottom:10px;
            padding:8px 10px; border:1px solid #dbe4ee; border-left:4px solid #0d6efd;
            border-radius:6px; background:linear-gradient(90deg,#eff6ff 0%,#f8fafc 100%);
            color:#173b68; font-size:13px; font-weight:700; line-height:1.3;
        }
        .section-title .text-primary { color:#0d6efd !important; }
        .section-title .text-info { color:#0891b2 !important; }
        .section-title .text-warning { color:#d97706 !important; }
        .section-title .text-purple { color:#7c3aed !important; }
        .section-title .text-success { color:#16a34a !important; }

        .info-row { margin-left:-5px; margin-right:-5px; }
        .info-row > div { margin-bottom:8px; padding-left:5px; padding-right:5px; }
        .info-label { color:#64748b; font-size:11px; font-weight:700; line-height:1.3; margin-bottom:4px; }
        .info-value {
            min-height:32px; display:flex; align-items:center; padding:7px 10px;
            border:1px solid #dbe4ee; border-radius:6px; background:#fff; color:#1e293b;
            font-size:12.5px; line-height:1.4; box-shadow:0 1px 3px rgba(15,23,42,.025);
        }
        .info-value.font-weight-bold { color:#173b68; }
        .text-pre-line { white-space:pre-line; }

        .table-responsive { border:1px solid #dbe4ee; border-radius:7px; overflow-x:auto; }
        .content .table { margin-bottom:0; font-size:12px; color:#334155; }
        .content .table thead th { background:#eef4f9; color:#173b68; border-color:#dbe4ee; font-size:11.5px; font-weight:700; padding:8px 9px; vertical-align:middle; white-space:nowrap; }
        .content .table tbody td { border-color:#e0e7ef; padding:8px 9px; vertical-align:middle; line-height:1.4; }
        .content .table tbody tr:hover { background:#f8fbff; }

        .empty-section { border:1px dashed #cbd7e3; border-radius:7px; padding:12px; color:#64748b; background:#f8fafc; text-align:center; font-size:12px; }

        .timeline { padding:4px 0; }
        .timeline-item { position:relative; border-left:3px solid #c4b5fd; padding:0 0 15px 16px; margin-left:7px; }
        .timeline-item:last-child { padding-bottom:4px; }
        .timeline-item::before { content:""; position:absolute; left:-7px; top:2px; width:11px; height:11px; border-radius:50%; background:#7c3aed; border:2px solid #fff; box-shadow:0 0 0 1px #c4b5fd; }
        .timeline-date { color:#64748b; font-size:11px; font-weight:600; line-height:1.3; }
        .timeline-profissional { margin:3px 0 5px; color:#173b68; font-size:12px; font-weight:700; line-height:1.3; }
        .timeline-text { background:linear-gradient(135deg,#faf9ff 0%,#fff 100%); border:1px solid #e3ddf7; border-radius:7px; padding:10px; color:#334155; font-size:12px; line-height:1.45; }

        @media print {
            .main-header, .main-sidebar, .content-header .btn, .card-tools { display:none !important; }
            .content-wrapper { margin-left:0 !important; background:#fff !important; }
            .content .card { border:0 !important; box-shadow:none !important; }
            .content .card-header { background:#fff !important; }
            .info-value { border-color:#ddd !important; box-shadow:none !important; }
        }

        @media (max-width:767.98px) {
            .content-header h1 { font-size:21px !important; }
            .content-header .btn { width:100%; margin-right:0 !important; }
            .content .card-body { padding:11px !important; }
            .section-title { font-size:12.5px; padding:7px 9px; }
            .info-value { font-size:12px; min-height:34px; }
            .content .table { min-width:680px; }
        }
    </style>
@stop
