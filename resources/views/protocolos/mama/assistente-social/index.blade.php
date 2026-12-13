@extends('adminlte::page')

@section('title', 'Assistente Social - Protocolo de Mama')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1" style="font-size:24px;font-weight:700;line-height:1.2;">
                <i class="fas fa-hands-helping mr-2"></i>
                Assistente Social — Protocolo de Mama
            </h1>

            <div style="font-size:12px;color:#64748b;line-height:1.4;">
                Fila de pacientes encaminhadas para atendimento da Assistente Social.
            </div>
        </div>

        <div class="mt-2 mt-md-0">
  <a
    href="{{ route('protocolos_painel.index') }}"
    class="btn btn-secondary"
    style="font-size:12px;"
>
    <i class="fas fa-arrow-left mr-1"></i>
    Voltar
</a>
        </div>
    </div>
@stop

@section('content')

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
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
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
    }

    .social-title {
        display: flex;
        align-items: center;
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

    .social-table {
        width: 100%;
        margin: 0;
        font-size: 12px;
    }

    .social-table th {
        background: #f8fafc;
        color: #475569;
        font-weight: 700;
        white-space: nowrap;
    }

    .social-table td,
    .social-table th {
        vertical-align: middle !important;
    }

    .social-empty {
        padding: 22px;
        text-align: center;
        color: #64748b;
        font-size: 12px;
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
                <i class="fas fa-users"></i>
            </span>
            <div>
                <h3>Fila da Assistente Social</h3>
                <span>Pacientes encaminhadas após alta por Oncologia no Protocolo de Mama.</span>
            </div>
        </div>

        <span class="badge badge-primary" style="font-size:11px;padding:6px 9px;">
            {{ $totalPacientes }} paciente(s)
        </span>
    </div>

    <div class="social-card-body">
        @if($assistentesSociais->isEmpty())
            <div class="social-empty">
                <i class="fas fa-inbox mr-1"></i>
                Não há pacientes aguardando atendimento da Assistente Social.
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-sm table-bordered social-table" id="tabelaAssistenteSocial">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>Cartão SUS</th>
                            <th>CPF</th>
                            <th>Data de entrada</th>
                            <th>Resultado biópsia</th>
                            <th>Consulta Oncologia</th>
                            <th style="width:110px;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($assistentesSociais as $item)
                            @php
                                $acompanhamento = $item->acompanhamento;
                                $paciente = $acompanhamento?->paciente;
                            @endphp
                            <tr>
                                <td>
                                    <strong>{{ $paciente->paciente ?? '-' }}</strong>
                                    <div style="font-size:10px;color:#64748b;">
                                        ID: {{ $acompanhamento->idpaciente ?? '-' }}
                                    </div>
                                </td>
                                <td>{{ $paciente->cartaosus ?? '-' }}</td>
                                <td>{{ $paciente->cpf ?? '-' }}</td>
                                <td style="white-space:nowrap;">
                                    {{ $item->data_entrada ? \Carbon\Carbon::parse($item->data_entrada)->format('d/m/Y H:i') : '-' }}
                                </td>
                                <td>
                                    <span class="badge badge-danger">POSITIVO</span>
                                </td>
                                <td style="white-space:nowrap;">
                                    {{ $acompanhamento?->data_consulta_oncologista
                                        ? \Carbon\Carbon::parse($acompanhamento->data_consulta_oncologista)->format('d/m/Y')
                                        : '-' }}
                                </td>
                                <td class="text-center">
                                    <a
                                        href="{{ route('protocolos.mama.assistente-social.atender', $item) }}"
                                        class="btn btn-primary btn-sm"
                                        style="font-size:11px;"
                                    >
                                        <i class="fas fa-user-check mr-1"></i>
                                        Atender
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@stop

@section('js')
<script>
$(function () {
    if ($('#tabelaAssistenteSocial').length) {
        $('#tabelaAssistenteSocial').DataTable({
            order: [[3, 'desc']],
            pageLength: 25,
            language: {
                url: 'https://cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
            },
            columnDefs: [
                {
                    orderable: false,
                    targets: [6]
                }
            ]
        });
    }
});
</script>
@stop
