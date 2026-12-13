@extends('adminlte::page')

@section('title', 'Atendimento - Assistente Social - Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;">
                <i class="fas fa-hands-helping mr-2"></i>
                Atendimento — Assistente Social
            </h1>

            <div style="font-size:12px;color:#64748b;line-height:1.4;">
                Histórico do Protocolo de Mama e registro do atendimento social.
            </div>
        </div>

        <div class="mt-2 mt-md-0">
            <a
                href="{{ route('protocolos.mama.assistente-social.index') }}"
                class="btn btn-secondary"
                style="font-size:12px;"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar para a fila
            </a>
        </div>
    </div>
@stop

@section('content')

@php
    $acompanhamento = $assistenteSocial->acompanhamento;
    $paciente = $acompanhamento?->paciente;
    $resultadosBiopsia = $acompanhamento?->resultadosBiopsia ?? collect();

    $nomePaciente = $paciente->paciente ?? '-';
    $cnsPaciente = $paciente->cartaosus ?? '-';
    $cpfPaciente = $paciente->cpf ?? '-';
    $nascimentoPaciente = $paciente->datanascimento ?? null;

    $nomeUnidadeReferencia = '-';
    if (!empty($paciente?->idunidade)) {
        $nomeUnidadeReferencia = \Illuminate\Support\Facades\DB::table('unidades')
            ->where('idunidade', $paciente->idunidade)
            ->value('unidade') ?? '-';
    }

    $medicoSolicitante = $acompanhamento?->medicoSolicitante;
    $nomeMedicoSolicitante = $medicoSolicitante->nome ?? '-';

    $nomeUsuarioInsercao = '-';
    if (!empty($acompanhamento?->usuarios_id)) {
        $nomeUsuarioInsercao = \Illuminate\Support\Facades\DB::table('usuarios')
            ->where('id', $acompanhamento->usuarios_id)
            ->value('nome') ?? '-';
    }

    $nomeUnidadeInsercao = '-';
    if (!empty($acompanhamento?->unidades_id)) {
        $nomeUnidadeInsercao = \Illuminate\Support\Facades\DB::table('unidades')
            ->where('idunidade', $acompanhamento->unidades_id)
            ->value('unidade') ?? '-';
    }

    $dataInsercao = $acompanhamento?->data_inicio
        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y')
        : '-';

    $dataSolicitacao = $acompanhamento?->data_solicitacao_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_solicitacao_biopsia)->format('d/m/Y')
        : '-';

    $dataRealizacao = $acompanhamento?->data_realizacao_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_realizacao_biopsia)->format('d/m/Y')
        : '-';

    $dataResultado = $acompanhamento?->data_resultado_biopsia
        ? \Carbon\Carbon::parse($acompanhamento->data_resultado_biopsia)->format('d/m/Y')
        : '-';

    $dataMastologia = $acompanhamento?->data_consulta_masto
        ? \Carbon\Carbon::parse($acompanhamento->data_consulta_masto)->format('d/m/Y')
        : '-';

    $dataOncologia = $acompanhamento?->data_consulta_oncologista
        ? \Carbon\Carbon::parse($acompanhamento->data_consulta_oncologista)->format('d/m/Y')
        : '-';

    $situacao = $acompanhamento?->situacao ?: '-';
@endphp

<style>
    .social-card {
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        background: #fff;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);
        margin-bottom: 16px;
    }

    .social-card-header {
        padding: 13px 16px;
        border-bottom: 1px solid #e2e8f0;
    }

    .social-card-header h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 700;
        color: #1e293b;
    }

    .social-card-header span {
        display: block;
        margin-top: 2px;
        font-size: 11px;
        color: #64748b;
    }

    .social-card-body {
        padding: 16px;
    }

    .social-title {
        display: flex;
        align-items: center;
    }

    .social-icon {
        width: 34px;
        height: 34px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: #eff6ff;
        color: #2563eb;
        margin-right: 10px;
        flex: 0 0 auto;
    }

    .social-patient {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 14px;
    }

    .social-patient-name {
        font-size: 17px;
        font-weight: 700;
        color: #0f172a;
    }

    .social-patient-id {
        font-size: 11px;
        color: #64748b;
        margin-top: 2px;
    }

    .social-info-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 10px;
        margin-top: 12px;
    }

    .social-info-item {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        padding: 9px 10px;
    }

    .social-info-label {
        display: block;
        font-size: 10px;
        color: #64748b;
        margin-bottom: 3px;
    }

    .social-info-value {
        display: block;
        font-size: 12px;
        color: #1e293b;
        font-weight: 600;
    }

    .social-readonly-table {
        width: 100%;
        margin: 0;
        font-size: 12px;
    }

    .social-readonly-table th {
        width: 28%;
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
    }

    .social-readonly-table td,
    .social-readonly-table th {
        vertical-align: middle !important;
    }

    .social-flow {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .social-flow-item {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        border: 1px solid #e2e8f0;
        border-radius: 7px;
        background: #f8fafc;
        padding: 7px 10px;
        font-size: 11px;
        color: #475569;
        font-weight: 600;
    }

    .social-flow-arrow {
        color: #94a3b8;
        font-size: 10px;
    }

    .social-form-label {
        font-size: 12px;
        font-weight: 700;
        color: #334155;
    }

    .social-help {
        display: block;
        margin-top: 4px;
        font-size: 10px;
        color: #64748b;
    }

    @media (max-width: 991.98px) {
        .social-info-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 575.98px) {
        .social-info-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" style="font-size:12px;">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        <strong>Verifique os dados informados.</strong>
        <ul class="mb-0 mt-1">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" style="font-size:12px;">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>
@endif

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-user"></i>
            </span>
            <div>
                <h3>Identificação da paciente</h3>
                <span>Dados cadastrais do Protocolo de Mama — somente para consulta.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="social-patient">
            <div class="social-patient-name">{{ $nomePaciente }}</div>
            <div class="social-patient-id">
                ID da paciente: <strong>{{ $acompanhamento?->idpaciente ?? '-' }}</strong>
            </div>

            <div class="social-info-grid">
                <div class="social-info-item">
                    <span class="social-info-label">Cartão SUS</span>
                    <span class="social-info-value">{{ $cnsPaciente ?: '-' }}</span>
                </div>
                <div class="social-info-item">
                    <span class="social-info-label">CPF</span>
                    <span class="social-info-value">{{ $cpfPaciente ?: '-' }}</span>
                </div>
                <div class="social-info-item">
                    <span class="social-info-label">Nascimento</span>
                    <span class="social-info-value">
                        {{ $nascimentoPaciente ? \Carbon\Carbon::parse($nascimentoPaciente)->format('d/m/Y') : '-' }}
                    </span>
                </div>
                <div class="social-info-item">
                    <span class="social-info-label">Situação no protocolo</span>
                    <span class="social-info-value">
                        {{ ucfirst(str_replace('_', ' ', $situacao)) }}
                    </span>
                </div>
                <div class="social-info-item">
                    <span class="social-info-label">Unidade de referência</span>
                    <span class="social-info-value">{{ $nomeUnidadeReferencia }}</span>
                </div>
                <div class="social-info-item">
                    <span class="social-info-label">Entrada na fila social</span>
                    <span class="social-info-value">
                        {{ $assistenteSocial->data_entrada ? \Carbon\Carbon::parse($assistenteSocial->data_entrada)->format('d/m/Y H:i') : '-' }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-history"></i>
            </span>
            <div>
                <h3>Dados da inserção no protocolo</h3>
                <span>Informações de origem e rastreabilidade do registro.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered social-readonly-table">
                <tbody>
                    <tr>
                        <th>Médico solicitante</th>
                        <td>{{ $nomeMedicoSolicitante }}</td>
                    </tr>
                    <tr>
                        <th>Inserido por</th>
                        <td>{{ $nomeUsuarioInsercao }}</td>
                    </tr>
                    <tr>
                        <th>Unidade</th>
                        <td>{{ $nomeUnidadeInsercao }}</td>
                    </tr>
                    <tr>
                        <th>Data de inserção</th>
                        <td>{{ $dataInsercao }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-route"></i>
            </span>
            <div>
                <h3>Fluxo do acompanhamento</h3>
                <span>Etapas registradas no Protocolo de Mama.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="social-flow">
            <div class="social-flow-item"><i class="fas fa-file-medical"></i> Inserção: {{ $dataInsercao }}</div>
            <div class="social-flow-arrow"><i class="fas fa-chevron-right"></i></div>
            <div class="social-flow-item"><i class="fas fa-file-signature"></i> Solicitação: {{ $dataSolicitacao }}</div>
            <div class="social-flow-arrow"><i class="fas fa-chevron-right"></i></div>
            <div class="social-flow-item"><i class="fas fa-vial"></i> Realização: {{ $dataRealizacao }}</div>
            <div class="social-flow-arrow"><i class="fas fa-chevron-right"></i></div>
            <div class="social-flow-item"><i class="fas fa-file-medical-alt"></i> Resultado: {{ $dataResultado }}</div>
            <div class="social-flow-arrow"><i class="fas fa-chevron-right"></i></div>
            <div class="social-flow-item"><i class="fas fa-user-md"></i> Mastologia: {{ $dataMastologia }}</div>
            <div class="social-flow-arrow"><i class="fas fa-chevron-right"></i></div>
            <div class="social-flow-item"><i class="fas fa-hospital-user"></i> Oncologia: {{ $dataOncologia }}</div>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-microscope"></i>
            </span>
            <div>
                <h3>Investigação / Biópsia</h3>
                <span>Informações registradas no acompanhamento original.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered social-readonly-table">
                <tbody>
                    <tr>
                        <th>Exame</th>
                        <td>{{ $acompanhamento?->exames ?: '-' }}</td>
                    </tr>
                    <tr>
                        <th>Mamografia BI-RADS</th>
                        <td>{{ $acompanhamento?->mamografia_birads !== null && $acompanhamento?->mamografia_birads !== '' ? $acompanhamento->mamografia_birads : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Data solicitação da biópsia</th>
                        <td>{{ $dataSolicitacao }}</td>
                    </tr>
                    <tr>
                        <th>Data realização da biópsia</th>
                        <td>{{ $dataRealizacao }}</td>
                    </tr>
                    <tr>
                        <th>Tempo para realização</th>
                        <td>{{ $acompanhamento?->tempo_realizacao_biopsia !== null ? $acompanhamento->tempo_realizacao_biopsia . ' dia(s)' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Data do resultado da biópsia</th>
                        <td>{{ $dataResultado }}</td>
                    </tr>
                    <tr>
                        <th>Tempo recebimento do resultado</th>
                        <td>{{ $acompanhamento?->tempo_recebimento_resultado !== null ? $acompanhamento->tempo_recebimento_resultado . ' dia(s)' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            @if($acompanhamento?->status === 'POSITIVO')
                                <span class="badge badge-danger">POSITIVO</span>
                            @elseif($acompanhamento?->status === 'NEGATIVO')
                                <span class="badge badge-success">NEGATIVO</span>
                            @elseif($acompanhamento?->status === 'INCONCLUSIVO')
                                <span class="badge badge-warning">INCONCLUSIVO</span>
                            @else
                                {{ $acompanhamento?->status ?: '-' }}
                            @endif
                        </td>
                    </tr>
                    <tr>
                        <th>Descrição do resultado atual</th>
                        <td>{{ $acompanhamento?->descrever_resultado ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-history"></i>
            </span>
            <div>
                <h3>Histórico dos resultados da biópsia</h3>
                <span>Resultados registrados anteriormente para esta paciente — somente leitura.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        @php
            $historico = $resultadosBiopsia->sortByDesc(function ($resultado) {
                return [
                    optional($resultado->data_resultado)->format('Y-m-d') ?? '',
                    $resultado->id,
                ];
            });

            $usuariosIds = $historico
                ->pluck('usuarios_id')
                ->filter()
                ->unique()
                ->values();

            $nomesUsuarios = $usuariosIds->isEmpty()
                ? collect()
                : \Illuminate\Support\Facades\DB::table('usuarios')
                    ->whereIn('id', $usuariosIds)
                    ->pluck('nome', 'id');
        @endphp

        @if($historico->isEmpty())
            <div class="alert alert-light mb-0" style="font-size:11px;">
                <i class="fas fa-info-circle mr-1"></i>
                Nenhum resultado histórico registrado até o momento.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered social-readonly-table">
                    <thead>
                        <tr>
                            <th>Data</th>
                            <th>Status</th>
                            <th>Descrição</th>
                            <th>Tempo</th>
                            <th>Registrado por</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($historico as $resultado)
                            <tr>
                                <td style="white-space:nowrap;">
                                    {{ $resultado->data_resultado ? \Carbon\Carbon::parse($resultado->data_resultado)->format('d/m/Y') : '-' }}
                                </td>
                                <td>
                                    @if($resultado->status === 'POSITIVO')
                                        <span class="badge badge-danger">POSITIVO</span>
                                    @elseif($resultado->status === 'NEGATIVO')
                                        <span class="badge badge-success">NEGATIVO</span>
                                    @elseif($resultado->status === 'INCONCLUSIVO')
                                        <span class="badge badge-warning">INCONCLUSIVO</span>
                                    @else
                                        <span class="badge badge-secondary">{{ $resultado->status ?: '-' }}</span>
                                    @endif
                                </td>
                                <td>{{ $resultado->descrever_resultado ?: '-' }}</td>
                                <td style="white-space:nowrap;">
                                    {{ $resultado->tempo_recebimento_resultado !== null ? $resultado->tempo_recebimento_resultado . ' dia(s)' : '-' }}
                                </td>
                                <td>
                                    {{ $resultado->usuarios_id ? ($nomesUsuarios[$resultado->usuarios_id] ?? 'Usuário #' . $resultado->usuarios_id) : '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-user-md"></i>
            </span>
            <div>
                <h3>Consulta com Mastologia</h3>
                <span>Informações do acompanhamento original — somente leitura.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered social-readonly-table">
                <tbody>
                    <tr>
                        <th>Data da consulta Mastologia</th>
                        <td>{{ $dataMastologia }}</td>
                    </tr>
                    <tr>
                        <th>Tempo resultado / Mastologia</th>
                        <td>{{ $acompanhamento?->tempo_resultado_masto !== null ? $acompanhamento->tempo_resultado_masto . ' dia(s)' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Situação</th>
                        <td>{{ ucfirst(str_replace('_', ' ', $situacao)) }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-hospital-user"></i>
            </span>
            <div>
                <h3>Oncologia / Serviço Terciário</h3>
                <span>Informações do encaminhamento original — somente leitura.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <div class="table-responsive">
            <table class="table table-sm table-bordered social-readonly-table">
                <tbody>
                    <tr>
                        <th>Encaminhado para Oncologia</th>
                        <td>{{ $acompanhamento?->encaminhado_onco === 'sim' ? 'Sim' : 'Não' }}</td>
                    </tr>
                    <tr>
                        <th>Data da consulta com Oncologista</th>
                        <td>{{ $dataOncologia }}</td>
                    </tr>
                    <tr>
                        <th>Tempo até Oncologia</th>
                        <td>{{ $acompanhamento?->tempo_consulta_oncologista !== null ? $acompanhamento->tempo_consulta_oncologista . ' dia(s)' : '-' }}</td>
                    </tr>
                    <tr>
                        <th>Local de agendamento / serviço terciário</th>
                        <td>{{ $acompanhamento?->local_agendamento_onco ?: '-' }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="social-card">
    <div class="social-card-header">
        <div class="social-title">
            <span class="social-icon">
                <i class="fas fa-hands-helping"></i>
            </span>
            <div>
                <h3>Atendimento da Assistente Social</h3>
                <span>Somente os campos abaixo pertencem ao atendimento social.</span>
            </div>
        </div>
    </div>

    <div class="social-card-body">
        <form
            method="POST"
            action="{{ route('protocolos.mama.assistente-social.salvar', $assistenteSocial) }}"
            id="formAssistenteSocial"
        >
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-12 col-md-4">
                    <div class="form-group">
                        <label for="tratamento" class="social-form-label">
                            <i class="fas fa-procedures mr-1"></i>
                            Tratamento
                        </label>
                        <select
                            name="tratamento"
                            id="tratamento"
                            class="form-control"
                            style="font-size:12px;"
                            required
                        >
                            <option value="">Selecione...</option>
                            <option value="indicado_cirurgia" {{ old('tratamento', $assistenteSocial->tratamento) === 'indicado_cirurgia' ? 'selected' : '' }}>
                                Indicado cirurgia
                            </option>
                            <option value="tratamento_quimioterapia_radioterapia" {{ old('tratamento', $assistenteSocial->tratamento) === 'tratamento_quimioterapia_radioterapia' ? 'selected' : '' }}>
                                Tratamento quimioterapia/radioterapia
                            </option>
                            <option value="paliativo" {{ old('tratamento', $assistenteSocial->tratamento) === 'paliativo' ? 'selected' : '' }}>
                                Paliativo
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group">
                        <label for="desfecho" class="social-form-label">
                            <i class="fas fa-flag-checkered mr-1"></i>
                            Desfecho
                        </label>
                        <select
                            name="desfecho"
                            id="desfecho"
                            class="form-control"
                            style="font-size:12px;"
                            required
                        >
                            <option value="">Selecione...</option>
                            <option value="em_acompanhamento_oncologia" {{ old('desfecho', $assistenteSocial->desfecho) === 'em_acompanhamento_oncologia' ? 'selected' : '' }}>
                                Em acompanhamento na Oncologia
                            </option>
                            <option value="dificuldades_servico_oncologia" {{ old('desfecho', $assistenteSocial->desfecho) === 'dificuldades_servico_oncologia' ? 'selected' : '' }}>
                                Teve dificuldades no serviço de Oncologia
                            </option>
                            <option value="desistencia" {{ old('desfecho', $assistenteSocial->desfecho) === 'desistencia' ? 'selected' : '' }}>
                                Desistência
                            </option>
                            <option value="obito" {{ old('desfecho', $assistenteSocial->desfecho) === 'obito' ? 'selected' : '' }}>
                                Óbito
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-group">
                        <label for="realizado_contato" class="social-form-label">
                            <i class="fas fa-phone mr-1"></i>
                            Realizada contato
                        </label>
                        <select
                            name="realizado_contato"
                            id="realizado_contato"
                            class="form-control"
                            style="font-size:12px;"
                            required
                        >
                            <option value="">Selecione...</option>
                            <option value="sim" {{ old('realizado_contato', $assistenteSocial->realizado_contato) === 'sim' ? 'selected' : '' }}>
                                Sim
                            </option>
                            <option value="nao" {{ old('realizado_contato', $assistenteSocial->realizado_contato) === 'nao' ? 'selected' : '' }}>
                                Não
                            </option>
                        </select>
                    </div>
                </div>

                <div class="col-12">
                    <div class="form-group">
                        <label for="observacoes" class="social-form-label">
                            <i class="fas fa-align-left mr-1"></i>
                            Observação
                        </label>
                        <textarea
                            name="observacoes"
                            id="observacoes"
                            rows="4"
                            class="form-control"
                            style="font-size:12px;"
                            maxlength="5000"
                            placeholder="Registre as informações do atendimento social..."
                        >{{ old('observacoes', $assistenteSocial->observacoes) }}</textarea>
                        <small class="social-help">
                            Campo opcional. Máximo de 5000 caracteres.
                        </small>
                    </div>
                </div>
            </div>

            <div class="d-flex justify-content-end align-items-center mt-2">
                <a
                    href="{{ route('protocolos.mama.assistente-social.index') }}"
                    class="btn btn-secondary mr-2"
                    style="font-size:12px;"
                >
                    <i class="fas fa-arrow-left mr-1"></i>
                    Voltar
                </a>

                <button
                    type="submit"
                    class="btn btn-primary"
                    style="font-size:12px;"
                    id="btnSalvarAssistenteSocial"
                >
                    <i class="fas fa-save mr-1"></i>
                    Salvar atendimento
                </button>
            </div>
        </form>
    </div>
</div>

@stop

@section('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {
    $('#formAssistenteSocial').on('submit', function () {
        $('#btnSalvarAssistenteSocial')
            .prop('disabled', true)
            .html('<i class="fas fa-spinner fa-spin mr-1"></i> Salvando...');
    });
});
</script>
@stop
