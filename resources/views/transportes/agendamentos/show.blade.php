@extends('adminlte::page')

@section('title', 'Visualizar Agendamento')

@section('content_header')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center show-page-header">
    <div>
        <h1 class="mb-0 show-page-title">
            <i class="fas fa-calendar-check text-info"></i>
            Visualizar Agendamento
        </h1>
        <small class="text-muted">
            Detalhes do transporte agendado.
        </small>
    </div>

    <div class="mt-3 mt-md-0">
        <a
            href="{{ route(
                'transportes.agendamentos.index',
                array_filter([
                    'data_inicial' => request('data_inicial'),
                    'data_final' => request('data_final')
                ])
            ) }}"
            class="btn btn-secondary show-back-btn"
        >
            <i class="fas fa-arrow-left"></i>
            Voltar
        </a>

        {{-- @if($agendamento->ativo)
            <button type="button" class="btn btn-danger ml-2" id="btnCancelar">
                <i class="fas fa-times-circle"></i>
                Cancelar Transporte
            </button>
        @endif --}}
    </div>
</div>
@stop

@section('content')
<div class="show-agendamento">

    <div class="row show-top-row">

        {{-- DADOS DA SOLICITAÇÃO --}}
        <div class="col-12 col-md-6">
            <div class="card show-card show-card-request">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-file-alt"></i>
                        Dados da Solicitação
                    </h3>
                </div>
                <div class="card-body">

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-hashtag"></i>
                        </div>
                        <div class="show-info-label">Número</div>
                        <div class="show-info-value">
                            <span class="show-number">{{ $agendamento->solicitacao_id }}</span>
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="show-info-label">Solicitante</div>
                        <div class="show-info-value">
                            {{ $agendamento->solicitante ?? '-' }}
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="show-info-label">Origem</div>
                        <div class="show-info-value">
                            {{ $agendamento->origem ?? '-' }}
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-flag"></i>
                        </div>
                        <div class="show-info-label">Destino</div>
                        <div class="show-info-value">
                            {{ $agendamento->destino ?? '-' }}
                        </div>
                    </div>

                </div>
            </div>
        </div>

        {{-- DADOS DO TRANSPORTE --}}
        <div class="col-12 col-md-6">
            <div class="card show-card show-card-transport">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-truck"></i>
                        Dados do Transporte
                    </h3>
                </div>
                <div class="card-body">

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-car"></i>
                        </div>
                        <div class="show-info-label">Veículo</div>
                        <div class="show-info-value">
                            {{ $agendamento->veiculo ?? '-' }}
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-cog"></i>
                        </div>
                        <div class="show-info-label">Modelo</div>
                        <div class="show-info-value">
                            {{ $agendamento->modelo ?? '-' }}
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <div class="show-info-label">Placa</div>
                        <div class="show-info-value">
                            {{ $agendamento->placa ?? '-' }}
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="show-info-label">Capacidade</div>
                        <div class="show-info-value">
                            {{ $agendamento->capacidade ?? '-' }} lugares
                        </div>
                    </div>

                    <div class="show-info-row">
                        <div class="show-info-icon">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="show-info-label">Motorista</div>
                        <div class="show-info-value">
                            {{ $agendamento->motorista ?? '-' }}
                        </div>
                    </div>

                    @if(!empty($agendamento->telefone_motorista))
                        <div class="show-info-row">
                            <div class="show-info-icon">
                                <i class="fas fa-phone"></i>
                            </div>
                            <div class="show-info-label">Telefone</div>
                            <div class="show-info-value">
                                {{ $agendamento->telefone_motorista }}
                            </div>
                        </div>
                    @endif

                </div>
            </div>
        </div>

    </div>

    {{-- PERÍODO DO TRANSPORTE --}}
    <div class="card show-card show-card-period">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clock"></i>
                Período do Transporte
            </h3>
        </div>

        <div class="card-body">

            <div class="show-time-grid">
                <div class="show-time-box show-time-start">
                    <div class="show-time-icon">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div>
                        <small>Início</small>
                        <strong>
                            {{ $agendamento->inicio ? \Carbon\Carbon::parse($agendamento->inicio)->format('d/m/Y H:i') : '-' }}
                        </strong>
                    </div>
                </div>

                <div class="show-time-box show-time-end">
                    <div class="show-time-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <small>Fim</small>
                        <strong>
                            {{ $agendamento->fim ? \Carbon\Carbon::parse($agendamento->fim)->format('d/m/Y H:i') : '-' }}
                        </strong>
                    </div>
                </div>
            </div>

            <div class="show-period-row">
                <div class="show-period-icon">
                    <i class="fas fa-comment-alt"></i>
                </div>
                <div class="show-period-label">Observação</div>
                <div class="show-period-value">
                    {{ $agendamento->observacao ?? '-' }}
                </div>
            </div>

            <div class="show-period-row">
                <div class="show-period-icon">
                    <i class="fas fa-bookmark"></i>
                </div>
                <div class="show-period-label">Status</div>
                <div class="show-period-value">
                    @if($agendamento->status == 'CANCELADO' || !$agendamento->ativo)
                        <span class="badge badge-danger show-status-badge">
                            <i class="fas fa-ban"></i> CANCELADO
                        </span>
                    @else
                        <span class="badge badge-success show-status-badge">
                            <i class="fas fa-check-circle"></i> AGENDADO
                        </span>
                    @endif
                </div>
            </div>

            {{-- DADOS DO CANCELAMENTO --}}
            @if($agendamento->status == 'CANCELADO' || !$agendamento->ativo)
                <div class="show-cancelled-box">
                    <div class="show-cancelled-title">
                        <i class="fas fa-ban"></i>
                        Transporte cancelado
                    </div>

                    <div class="show-cancelled-grid">
                        <div>
                            <strong>Motivo do cancelamento:</strong>
                            <span>{{ $agendamento->motivo_cancelamento ?? '-' }}</span>
                        </div>

                        <div>
                            <strong>Cancelado em:</strong>
                            <span>
                                {{ $agendamento->cancelado_em ? \Carbon\Carbon::parse($agendamento->cancelado_em)->format('d/m/Y H:i') : '-' }}
                            </span>
                        </div>

                        @if(!empty($agendamento->cancelado_por))
                            <div>
                                <strong>Cancelado por:</strong>
                                <span>{{ $agendamento->cancelado_por }}</span>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>
    </div>

</div>
@stop

@section('css')
<style>
    .show-page-header {
        margin-bottom: 10px;
    }

    .show-page-title {
        color: #1f2937;
        font-size: 1.35rem;
        font-weight: 700;
        line-height: 1.2;
    }

    .show-page-title i {
        margin-right: 6px;
    }

    .show-page-header small {
        display: block;
        margin-top: 3px;
        font-size: .74rem;
    }

    .show-back-btn {
        min-height: 35px;
        padding: 7px 13px;
        border: 0;
        border-radius: 6px;
        font-size: .76rem;
        font-weight: 600;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
    }

    .show-top-row {
        margin-left: -6px;
        margin-right: -6px;
    }

    .show-top-row > [class*="col-"] {
        padding-left: 6px;
        padding-right: 6px;
    }

    .show-card {
        margin-bottom: 12px;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .055);
        overflow: hidden;
    }

    .show-card-request {
        border-top: 3px solid #007bff;
    }

    .show-card-transport {
        border-top: 3px solid #28a745;
    }

    .show-card-period {
        border-top: 3px solid #f0ad00;
    }

    .show-card .card-header {
        min-height: 49px;
        padding: 11px 14px;
        background: #f8fafc;
        border-bottom: 1px solid #e6ebf0;
    }

    .show-card-request .card-header {
        background: linear-gradient(90deg, #eef6ff, #fff);
    }

    .show-card-transport .card-header {
        background: linear-gradient(90deg, #effbf3, #fff);
    }

    .show-card-period .card-header {
        background: linear-gradient(90deg, #fff9e8, #fff);
    }

    .show-card .card-title {
        margin: 0;
        color: #172554;
        font-size: .9rem;
        font-weight: 700;
    }

    .show-card-transport .card-title {
        color: #166534;
    }

    .show-card-period .card-title {
        color: #a16207;
    }

    .show-card .card-title i {
        width: 20px;
        margin-right: 5px;
        text-align: center;
    }

    .show-card .card-body {
        padding: 10px 14px;
    }

    .show-info-row {
        display: grid;
        grid-template-columns: 26px 105px minmax(0, 1fr);
        align-items: center;
        min-height: 46px;
        border-bottom: 1px solid #edf0f3;
    }

    .show-info-row:last-child {
        border-bottom: 0;
    }

    .show-info-icon {
        color: #64748b;
        font-size: .82rem;
        text-align: center;
    }

    .show-card-request .show-info-icon {
        color: #007bff;
    }

    .show-card-transport .show-info-icon {
        color: #16a34a;
    }

    .show-info-label {
        color: #334155;
        font-size: .74rem;
        font-weight: 700;
    }

    .show-info-value {
        min-width: 0;
        color: #1e293b;
        font-size: .76rem;
        word-break: break-word;
    }

    .show-number {
        display: inline-flex;
        min-width: 38px;
        justify-content: center;
        padding: 4px 8px;
        border-radius: 5px;
        background: #e8f2ff;
        color: #0056b3;
        font-weight: 700;
    }

    .show-time-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 12px;
        margin-bottom: 10px;
    }

    .show-time-box {
        display: flex;
        align-items: center;
        gap: 12px;
        min-height: 68px;
        padding: 10px 13px;
        border-radius: 7px;
    }

    .show-time-start {
        background: linear-gradient(90deg, #eaf5ff, #f7fbff);
    }

    .show-time-end {
        background: linear-gradient(90deg, #f1edff, #faf9ff);
    }

    .show-time-icon {
        width: 38px;
        height: 38px;
        flex: 0 0 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 7px;
        background: rgba(255,255,255,.85);
        font-size: 17px;
    }

    .show-time-start .show-time-icon {
        color: #007bff;
    }

    .show-time-end .show-time-icon {
        color: #6610f2;
    }

    .show-time-box small {
        display: block;
        margin-bottom: 2px;
        color: #475569;
        font-size: .7rem;
        font-weight: 600;
    }

    .show-time-box strong {
        display: block;
        color: #172554;
        font-size: .84rem;
    }

    .show-period-row {
        display: grid;
        grid-template-columns: 28px 105px minmax(0, 1fr);
        align-items: center;
        min-height: 43px;
        border-bottom: 1px solid #edf0f3;
    }

    .show-period-icon {
        color: #007bff;
        text-align: center;
        font-size: .8rem;
    }

    .show-period-label {
        color: #334155;
        font-size: .74rem;
        font-weight: 700;
    }

    .show-period-value {
        color: #1e293b;
        font-size: .76rem;
    }

    .show-status-badge {
        padding: 5px 8px;
        border-radius: 5px;
        font-size: .67rem;
        font-weight: 700;
    }

    .show-cancelled-box {
        margin-top: 12px;
        padding: 12px;
        border: 1px solid #fecaca;
        border-radius: 7px;
        background: linear-gradient(90deg, #fff1f2, #fff8f8);
    }

    .show-cancelled-title {
        margin-bottom: 10px;
        padding-bottom: 8px;
        border-bottom: 1px solid #fecaca;
        color: #dc2626;
        font-size: .88rem;
        font-weight: 700;
    }

    .show-cancelled-title i {
        margin-right: 5px;
    }

    .show-cancelled-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 12px;
    }

    .show-cancelled-grid > div {
        min-width: 0;
    }

    .show-cancelled-grid strong {
        display: block;
        margin-bottom: 3px;
        color: #374151;
        font-size: .7rem;
    }

    .show-cancelled-grid span {
        display: block;
        color: #4b5563;
        font-size: .74rem;
        word-break: break-word;
    }

    @media (max-width: 767.98px) {
        .show-page-header {
            align-items: flex-start !important;
        }

        .show-back-btn {
            width: 100%;
        }

        .show-page-title {
            font-size: 1.1rem;
        }

        .show-time-grid {
            grid-template-columns: 1fr;
        }

        .show-info-row {
            grid-template-columns: 24px 92px minmax(0, 1fr);
        }

        .show-period-row {
            grid-template-columns: 24px 92px minmax(0, 1fr);
        }

        .show-cancelled-grid {
            grid-template-columns: 1fr;
            gap: 9px;
        }
    }


/* =========================================================
   PADRÃO NOVO SIS20 — VISUALIZAR AGENDAMENTO
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

.content-header h1,
.agenda-title-area h1,
.show-page-title {
    font-size: 24px !important;
}

.content-header h1 i,
.agenda-title-area h1 i,
.show-page-title i {
    font-size: 18px !important;
}

.content-header small,
.agenda-title-area small,
.show-page-header small {
    font-size: 12px !important;
}

.content-header .btn,
.agenda-header-actions .btn,
.show-back-btn {
    font-size: 12px !important;
}

.card-header .card-title,
.content .card-header .card-title,
.show-card .card-title {
    font-size: 15px !important;
}

.card-header .card-title i,
.content .card-header .card-title i,
.show-card .card-title i {
    font-size: 13px !important;
}

label,
.content label,
.content .form-group label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12px !important;
}

small,
.text-muted,
.form-text {
    font-size: 11px !important;
}

.alert {
    font-size: 12px !important;
}

.alert small,
.alert .small {
    font-size: 11px !important;
}

.btn,
.btn-sm,
.btn-lg,
.btn-xs {
    font-size: 12px !important;
}

.badge {
    font-size: 11px !important;
}

.small-box h3,
.resumo-conteudo strong {
    font-size: 24px !important;
}

.show-info-label,
.show-period-label {
    font-size: 12px !important;
}

.show-info-value,
.show-period-value {
    font-size: 12.5px !important;
}

.show-time-box small {
    font-size: 11px !important;
}

.show-time-box strong {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content-header h1,
    .agenda-title-area h1,
    .show-page-title {
        font-size: 20px !important;
    }

    .content-header small,
    .agenda-title-area small,
    .show-page-header small {
        font-size: 12px !important;
    }

    .card-header .card-title,
    .content .card-header .card-title,
    .show-card .card-title {
        font-size: 15px !important;
    }

    label,
    .content label,
    .content .form-group label,
    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12px !important;
    }

    .btn,
    .btn-sm,
    .btn-lg,
    .btn-xs {
        font-size: 12px !important;
    }
}


/* =========================================================
   AJUSTE FINAL DE LEITURA — PADRÃO SIS20
   Reforça a tipografia nas áreas que possuíam regras locais menores.
   Somente apresentação visual.
   ========================================================= */
.content,
.content-wrapper {
    font-size: 12.5px;
}

.content .card-body,
.content .card-body p,
.content .card-body li {
    font-size: 12.5px !important;
    line-height: 1.4;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12.5px !important;
}

.show-info-value,
.show-period-value,
.show-cancelled-grid span {
    font-size: 12.5px !important;
}

.show-info-label,
.show-period-label,
.show-cancelled-grid strong {
    font-size: 12px !important;
}

.show-status-badge,
.badge {
    font-size: 11px !important;
}

.table,
.table td,
.table tbody td {
    font-size: 12.5px !important;
}

.table thead th,
.table thead td {
    font-size: 11.5px !important;
    font-weight: 700;
}

.dataTables_wrapper,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper select,
.dataTables_wrapper input {
    font-size: 12px !important;
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-size: 11px !important;
}

#tabelaAgendamentos thead th {
    font-size: 11.5px !important;
}

#tabelaAgendamentos tbody td,
#tabelaAgendamentos tbody td.text-nowrap {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content,
    .content-wrapper,
    .content .card-body,
    .content .card-body p,
    .content .card-body li {
        font-size: 12.5px !important;
    }

    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12.5px !important;
    }

    .table,
    .table td,
    .table tbody td {
        font-size: 12.5px !important;
    }

    .table thead th,
    .table thead td {
        font-size: 11.5px !important;
    }
}

</style>
@stop

@section('js')
<script>
$(document).ready(function () {

    $('#btnCancelar').on('click', function () {
        Swal.fire({
            title: 'Cancelar transporte?',
            text: 'Informe o motivo do cancelamento.',
            icon: 'warning',
            input: 'textarea',
            inputPlaceholder: 'Digite o motivo do cancelamento...',
            inputAttributes: {
                'aria-label': 'Motivo do cancelamento'
            },
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Sim, cancelar',
            cancelButtonText: 'Voltar',
            reverseButtons: true,
            inputValidator: function (value) {
                if (!value || !value.trim()) {
                    return 'Informe o motivo do cancelamento.';
                }
            }
        }).then(function (result) {
            if (result.isConfirmed) {
                let form = $('<form>', {
                    method: 'POST',
                    action: "{{ route('transportes.agendamentos.cancelar', $agendamento->id) }}"
                });

                form.append($('<input>', {
                    type: 'hidden',
                    name: '_token',
                    value: "{{ csrf_token() }}"
                }));

                form.append($('<input>', {
                    type: 'hidden',
                    name: 'motivo_cancelamento',
                    value: result.value.trim()
                }));

                $('body').append(form);
                form.submit();
            }
        });
    });

});
</script>
@stop
