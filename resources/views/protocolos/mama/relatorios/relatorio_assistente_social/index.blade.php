@extends('adminlte::page')

@section('title', 'Relatório do Serviço Social — Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;color:#172554;">
                <i class="fas fa-hands-helping text-primary mr-2"></i>
                Relatório do Serviço Social — Protocolo de Mama
            </h1>
            <div style="font-size:12px;color:#64748b;">Pacientes acompanhados, tipos de tratamento e desfechos por data de inserção no sistema.</div>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('protocolos_painel.index') }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Voltar ao painel
            </a>
        </div>
    </div>
@stop

@section('content')
<style>
    .social-report-card{border:1px solid #dbe4ee;border-radius:9px;background:#fff;box-shadow:0 2px 7px rgba(15,23,42,.05);margin-bottom:16px;}
    .social-report-card .card-body{padding:16px;}
    .social-report-label{font-size:11px;font-weight:700;color:#64748b;margin-bottom:7px;}
    .social-report-number{font-size:30px;line-height:1.1;font-weight:700;color:#172554;}
    .social-report-caption{font-size:11px;color:#64748b;margin-top:7px;}
    .social-report-table{font-size:12px;margin-bottom:0;}
    .social-report-table thead th{background:#f8fafc;color:#475569;border-top:0;white-space:nowrap;}
    .social-report-section-title{font-size:15px;font-weight:700;color:#172554;margin:0 0 12px;}
    .social-report-form label{font-size:12px;font-weight:700;color:#334155;}
    .social-report-form .form-control{font-size:12px;}
</style>

@if($errors->any())
    <div class="alert alert-danger" style="font-size:12px;">
        @foreach($errors->all() as $erro)
            <div>{{ $erro }}</div>
        @endforeach
    </div>
@endif

<div class="social-report-card social-report-form">
    <div class="card-body">
        <form method="GET" action="{{ route('protocolos.mama.relatorio.assistente-social') }}">
            <div class="row align-items-end">
                <div class="col-12 col-md-4">
                    <div class="form-group mb-2">
                        <label for="data_inicio">Data inicial de inserção no sistema</label>
                        <input type="date" id="data_inicio" name="data_inicio" class="form-control" value="{{ $dataInicio }}">
                    </div>
                </div>
                <div class="col-12 col-md-4">
                    <div class="form-group mb-2">
                        <label for="data_fim">Data final de inserção no sistema</label>
                        <input type="date" id="data_fim" name="data_fim" class="form-control" value="{{ $dataFim }}" min="{{ $dataInicio }}">
                    </div>
                </div>
                <div class="col-12 col-md-4 mb-2">
                    <button type="submit" class="btn btn-primary btn-sm mr-1"><i class="fas fa-filter mr-1"></i> Filtrar relatório</button>
                    <a href="{{ route('protocolos.mama.relatorio.assistente-social') }}" class="btn btn-outline-secondary btn-sm"><i class="fas fa-eraser mr-1"></i> Limpar</a>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="row">
    <div class="col-12 col-md-6">
        <div class="social-report-card" style="border-top:3px solid #2563eb;background:#eff6ff;">
            <div class="card-body">
                <div class="social-report-label">Pacientes acompanhados</div>
                <div class="social-report-number">{{ number_format($totalPacientes, 0, ',', '.') }}</div>
                <div class="social-report-caption">Pacientes únicos no período selecionado</div>
            </div>
        </div>
    </div>
    <div class="col-12 col-md-6">
        <div class="social-report-card" style="border-top:3px solid #059669;background:#ecfdf5;">
            <div class="card-body">
                <div class="social-report-label">Registros de atendimento social</div>
                <div class="social-report-number">{{ number_format($totalAtendimentos, 0, ',', '.') }}</div>
                <div class="social-report-caption">Registros incluídos no período selecionado</div>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12 col-lg-6">
        <div class="social-report-card">
            <div class="card-body">
                <h3 class="social-report-section-title"><i class="fas fa-procedures text-primary mr-1"></i> Tipos de tratamento</h3>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered social-report-table">
                        <thead><tr><th>Tratamento</th><th class="text-center">Atendimentos</th><th class="text-center">Pacientes</th></tr></thead>
                        <tbody>
                        @forelse($tratamentos as $item)
                            <tr><td>{{ $item->nome }}</td><td class="text-center">{{ $item->quantidade }}</td><td class="text-center">{{ $item->pacientes }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Nenhum registro no período.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <div class="col-12 col-lg-6">
        <div class="social-report-card">
            <div class="card-body">
                <h3 class="social-report-section-title"><i class="fas fa-flag-checkered text-success mr-1"></i> Desfechos</h3>
                <div class="table-responsive">
                    <table class="table table-sm table-bordered social-report-table">
                        <thead><tr><th>Desfecho</th><th class="text-center">Atendimentos</th><th class="text-center">Pacientes</th></tr></thead>
                        <tbody>
                        @forelse($desfechos as $item)
                            <tr><td>{{ $item->nome }}</td><td class="text-center">{{ $item->quantidade }}</td><td class="text-center">{{ $item->pacientes }}</td></tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted">Nenhum registro no período.</td></tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="social-report-card">
    <div class="card-body">
        <h3 class="social-report-section-title"><i class="fas fa-list-alt text-primary mr-1"></i> Detalhamento dos atendimentos</h3>
        <div class="table-responsive">
            <table class="table table-sm table-bordered table-hover social-report-table">
                <thead><tr><th>Data de inserção no sistema</th><th>Paciente</th><th>Tratamento</th><th>Desfecho</th><th>Contato realizado</th></tr></thead>
                <tbody>
                @forelse($atendimentos as $item)
                    <tr>
                        <td style="white-space:nowrap;">{{ $item->data_insercao_sistema ? \Carbon\Carbon::parse($item->data_insercao_sistema)->format('d/m/Y H:i') : '-' }}</td>
                        <td>{{ $item->nome_paciente ?: 'Paciente não identificado' }}</td>
                        <td>{{ match($item->tratamento) { 'indicado_cirurgia' => 'Indicado cirurgia', 'tratamento_quimioterapia_radioterapia' => 'Tratamento quimioterapia/radioterapia', 'paliativo' => 'Paliativo', default => 'Não informado' } }}</td>
                        <td>{{ match($item->desfecho) { 'em_acompanhamento_oncologia' => 'Em acompanhamento na Oncologia', 'dificuldades_servico_oncologia' => 'Teve dificuldades no serviço de Oncologia', 'desistencia' => 'Desistência', 'obito' => 'Óbito', default => 'Não informado' } }}</td>
                        <td class="text-center">{{ $item->realizado_contato === 'sim' ? 'Sim' : ($item->realizado_contato === 'nao' ? 'Não' : '-') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted">Nenhum atendimento encontrado para o período selecionado.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@stop
