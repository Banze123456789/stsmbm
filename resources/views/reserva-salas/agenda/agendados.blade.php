@extends('adminlte::page')

@section('title', 'Agendamentos - Reserva de Salas')

@section('content_header')

    <div class="sis20-page-header">

        <div class="sis20-page-heading">

            <span class="sis20-page-icon">

                <i class="fas fa-door-open"></i>

            </span>

            <div>

                <h1>Agendamentos - Reserva de Salas</h1>

                <small>Consulte, filtre e administre as reservas de salas agendadas.</small>

            </div>

        </div>

        <a href="{{ url('/reserva-salas/admin/central') }}"

           class="btn sis20-btn-voltar">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

@stop

@section('content')

    @if(session('success'))

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif

    @if(session('error'))

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle"></i>

            {{ session('error') }}

        </div>

    @endif

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                Reservas Agendadas

            </h3>

        </div>

        <div class="card-body">

            {{-- =====================================================

                 FILTROS

                 ===================================================== --}}

            <form method="GET"

                  action="{{ route('reserva-salas.admin.agendados') }}">

                <div class="row">

                    <div class="col-md-3">

                        <div class="form-group">

                            <label for="data">

                                Data da reunião

                            </label>

                            <input

                                type="date"

                                name="data"

                                id="data"

                                class="form-control"

                                value="{{ request('data') }}"

                            >

                        </div>

                    </div>

                    <div class="col-md-3">

                        <div class="form-group">

                            <label>&nbsp;</label>

                            <div>

                                <button

                                    type="submit"

                                    class="btn btn-primary"

                                >

                                    <i class="fas fa-search"></i>

                                    Filtrar

                                </button>

                                <a

                                    href="{{ route('reserva-salas.admin.agendados') }}"

                                    class="btn btn-secondary"

                                >

                                    <i class="fas fa-eraser"></i>

                                    Limpar

                                </a>

                            </div>

                        </div>

                    </div>

                </div>

            </form>

            <hr>

            {{-- =====================================================

                 TABELA

                 ===================================================== --}}

            <div class="table-responsive">

                <table class="table table-bordered table-hover table-agendamentos">

                    <thead>

                        <tr>

                            <th>Solicitação</th>

<th>

                                <i class="far fa-calendar-alt mr-1"></i>

                                Data / Hora

                            </th>

                            <th>

                                <i class="fas fa-users mr-1"></i>

                                Reunião

                            </th>

                            <th>

                                <i class="fas fa-map-marker-alt mr-1"></i>

                                Local

                            </th>

                            <th>

                                <i class="fas fa-user mr-1"></i>

                                Responsável / Solicitante

                            </th>

                            <th>

                                <i class="fas fa-calendar-check mr-1"></i>

                                Agendamento

                            </th>

                            <th>

                                <i class="fas fa-coffee mr-1"></i>

                                Café / TNT

                            </th>

                            <th>

                                <i class="fas fa-car mr-1"></i>

                                Copeira / Carro

                            </th>

                            <th style="width: 115px;">

                                <i class="fas fa-cogs mr-1"></i>

                                Ações

                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($agendamentos as $agendamento)

                            <tr>

                                {{-- =================================================

                                     DATA / HORA

                                     ================================================= --}}

                                <td>{{ $agendamento->id }}</td>

<td>

                                    <div class="info-principal">

                                        {{ $agendamento->data_reuniao->format('d/m/Y') }}

                                    </div>

                                    <div class="info-secundaria">

                                        <i class="far fa-clock mr-1"></i>

                                        {{ substr($agendamento->hora_inicio, 0, 5) }}

                                        às

                                        {{ substr($agendamento->hora_fim, 0, 5) }}

                                    </div>

                                </td>

                                {{-- =================================================

                                     REUNIÃO

                                     ================================================= --}}

                                <td>

                                    <div class="info-principal">

                                        {{ $agendamento->tema_reuniao }}

                                    </div>

                                    <div class="info-secundaria">

                                        <i class="fas fa-users mr-1"></i>

                                        {{ $agendamento->quantidade_pessoas }}

                                        {{ $agendamento->quantidade_pessoas == 1 ? 'pessoa' : 'pessoas' }}

                                    </div>

                                </td>

                                {{-- =================================================

                                     LOCAL

                                     ================================================= --}}

                                <td>

                                    @if($agendamento->local === 'sala_cta')

                                        <div class="info-principal">

                                            Sala de Reunião CTA

                                        </div>

                                    @elseif($agendamento->local === 'sala_area_tecnica')

                                        <div class="info-principal">

                                            Sala Área Técnica

                                        </div>

                                    @elseif($agendamento->local === 'externo')

                                        <div class="info-principal">

                                            Externo

                                        </div>

                                        @if($agendamento->local_externo)

                                            <div class="info-secundaria">

                                                {{ $agendamento->local_externo }}

                                            </div>

                                        @endif

                                    @else

                                        <div class="info-principal">

                                            {{ $agendamento->local }}

                                        </div>

                                    @endif

                                </td>

                                {{-- =================================================

                                     RESPONSÁVEL / SOLICITANTE

                                     ================================================= --}}

                                <td>

                                    <div class="info-principal">

                                        {{ $agendamento->responsavel_reuniao }}

                                    </div>

                                    <div class="info-secundaria">

                                        <i class="fas fa-user mr-1"></i>

                                        Solicitante: {{ $usuarios->get($agendamento->idusuario, 'Não informado') }}

                                    </div>

                                </td>

                                {{-- =================================================

                                     AGENDAMENTO

                                     ================================================= --}}

                                <td>

                                    <span class="badge badge-success">

                                        <i class="fas fa-check mr-1"></i>

                                        Agendado

                                    </span>

                                    @if($agendamento->data_agendamento)

                                        <div class="info-secundaria mt-1">

                                            {{ date('d/m/Y H:i', strtotime($agendamento->data_agendamento)) }}

                                        </div>

                                    @endif

                                </td>

                                {{-- =================================================

                                     CAFÉ / TNT

                                     ================================================= --}}

                                <td>

                                    <div class="linha-info">

                                        <strong>Café:</strong>

                                        @if($agendamento->cafe === 'sem_cafe')

                                        <span class="badge badge-secondary">

                                            Sem café

                                        </span>

                                    @elseif($agendamento->cafe === 'so_cafe')

                                        <span class="badge badge-success">

                                            Só café

                                        </span>

                                    @elseif($agendamento->cafe === 'cafe_acompanhamento')

                                        <span class="badge badge-success">

                                            Café e acompanhamento

                                        </span>

                                    @elseif($agendamento->cafe === 'cafe_diferenciado')

                                        <span class="badge badge-success">

                                            Café diferenciado

                                        </span>

                                    @else

                                        <span class="badge badge-secondary">

                                            {{ $agendamento->cafe }}

                                        </span>

                                    @endif

                                    </div>

                                    <div class="linha-info">

                                        <strong>TNT:</strong>

                                        @if($agendamento->toalha_tnt == '0' || $agendamento->toalha_tnt === 0)

                                            <span class="badge badge-secondary">

                                                Não

                                            </span>

                                        @elseif($agendamento->toalha_tnt === 'toalha')

                                            <span class="badge badge-info">

                                                Toalha

                                            </span>

                                        @elseif($agendamento->toalha_tnt === 'tnt')

                                            <span class="badge badge-success">

                                                TNT

                                            </span>

                                        @endif

                                    </div>

                                </td>

                                {{-- =================================================

                                     COPEIRA / CARRO

                                     ================================================= --}}

                                <td>

                                    <div class="linha-info">

                                        <strong>Copeira:</strong>

                                        @if($agendamento->necessario_copa)

                                            <span class="badge badge-success">

                                                Sim

                                            </span>

                                        @else

                                            <span class="badge badge-secondary">

                                                Não

                                            </span>

                                        @endif

                                    </div>

                                    <div class="linha-info">

                                        <strong>Carro:</strong>

                                        @if($agendamento->necessario_transporte)

                                            <span class="badge badge-success">

                                                Sim

                                            </span>

                                        @else

                                            <span class="badge badge-secondary">

                                                Não

                                            </span>

                                        @endif

                                    </div>

                                    @if($agendamento->necessario_transporte)

                                        <div class="info-secundaria">

                                            <i class="fas fa-sign-out-alt mr-1"></i>

                                            Saída:

                                            {{ $agendamento->hora_saida_transporte

                                                ? substr($agendamento->hora_saida_transporte, 0, 5)

                                                : '--' }}

                                        </div>

                                        <div class="info-secundaria">

                                            <i class="fas fa-sign-in-alt mr-1"></i>

                                            Retorno:

                                            {{ $agendamento->hora_retorno_transporte

                                                ? substr($agendamento->hora_retorno_transporte, 0, 5)

                                                : '--' }}

                                        </div>

                                    @endif

                                </td>

                                {{-- =================================================

                                     AÇÕES

                                     ================================================= --}}

                                <td class="text-center">

                                    <div class="acoes">

                                        {{-- Visualizar --}}

                                        <a

                                            href="{{ route('reserva-salas.admin.show', $agendamento->id) }}?origem=agendamentos"

                                            class="btn btn-sm btn-info"

                                            title="Visualizar"

                                        >

                                            <i class="fas fa-eye"></i>

                                        </a>

                                        {{-- Cancelar --}}

                                        <button

                                            type="button"

                                            class="btn btn-sm btn-danger btn-cancelar"

                                            data-toggle="modal"

                                            data-target="#modalCancelar"

                                            data-id="{{ $agendamento->id }}"

                                            data-action="{{ url('/reserva-salas/admin') }}/{{ $agendamento->id }}/cancelar"

                                            onclick="document.getElementById('formCancelar').setAttribute('action', this.getAttribute('data-action')); document.getElementById('motivo_cancelamento').value = '';"

                                            title="Cancelar reserva"

                                        >

                                            <i class="fas fa-times"></i>

                                        </button>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td

                                    colspan="9"

                                    class="text-center text-muted py-4"

                                >

                                    <i class="fas fa-info-circle mr-1"></i>

                                    Nenhuma reserva agendada encontrada.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- =====================================================

         MODAL DE CANCELAMENTO

         ===================================================== --}}

    <div

        class="modal fade"

        id="modalCancelar"

        tabindex="-1"

        role="dialog"

        aria-labelledby="modalCancelarLabel"

        aria-hidden="true"

    >

        <div class="modal-dialog modal-dialog-centered" role="document">

            <div class="modal-content">

                <form

                    method="POST"

                    action=""

                    id="formCancelar"

                >

                    @csrf

                    <div class="modal-header bg-danger">

                        <h5

                            class="modal-title text-white"

                            id="modalCancelarLabel"

                        >

                            <i class="fas fa-times-circle mr-1"></i>

                            Cancelar Reserva

                        </h5>

                        <button

                            type="button"

                            class="close text-white"

                            data-dismiss="modal"

                            aria-label="Fechar"

                        >

                            <span aria-hidden="true">&times;</span>

                        </button>

                    </div>

                    <div class="modal-body">

                        <div class="alert alert-warning">

                            <i class="fas fa-exclamation-triangle mr-1"></i>

                            Esta ação irá cancelar o agendamento.

                        </div>

                        <div class="form-group">

                            <label for="motivo_cancelamento">

                                Justificativa do cancelamento

                                <span class="text-danger">*</span>

                            </label>

                            <textarea

                                name="motivo_cancelamento"

                                id="motivo_cancelamento"

                                class="form-control"

                                rows="4"

                                maxlength="1000"

                                required

                                placeholder="Informe a justificativa para o cancelamento..."

                            ></textarea>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button

                            type="button"

                            class="btn btn-secondary"

                            data-dismiss="modal"

                        >

                            <i class="fas fa-times mr-1"></i>

                            Fechar

                        </button>

                        <button

                            type="submit"

                            class="btn btn-danger"

                            id="btnConfirmarCancelamento"

                        >

                            <i class="fas fa-ban mr-1"></i>

                            Confirmar Cancelamento

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@stop

@section('css')

<style>

    .sis20-page-header {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 12px;

        margin-bottom: 12px;

    }

    .sis20-page-heading {

        display: flex;

        align-items: center;

        gap: 10px;

        min-width: 0;

    }

    .sis20-page-icon {

        width: 40px;

        height: 40px;

        flex: 0 0 40px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        border-radius: 8px;

        background: #eaf2ff;

        color: #0d6efd;

        font-size: 17px;

    }

    .sis20-page-header h1 {

        margin: 0;

        color: #172554;

        font-size: 24px;

        font-weight: 700;

        line-height: 1.2;

    }

    .sis20-page-header small {

        display: block;

        margin-top: 2px;

        color: #64748b;

        font-size: 12px;

        line-height: 1.4;

    }

    .sis20-btn-voltar {

        min-height: 36px;

        padding: 7px 14px;

        border: 0;

        border-radius: 6px;

        background: #64748b;

        color: #fff !important;

        font-size: 12px;

        font-weight: 700;

        white-space: nowrap;

    }

    .sis20-btn-voltar:hover {

        background: #475569;

        color: #fff !important;

    }

    .sis20-btn-voltar i {

        margin-right: 5px;

        font-size: 13px;

    }

    .content-wrapper .content {

        font-size: 12.5px;

    }

    .card {

        border: 1px solid #dbe4ee;

        border-radius: 9px;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .05);

        overflow: hidden;

        margin-bottom: 12px;

    }

    .card-header {

        min-height: 50px;

        padding: 10px 14px;

        display: flex;

        align-items: center;

        background: linear-gradient(135deg, #f8fafc, #eef4f9);

        border-bottom: 1px solid #e0e7ef;

    }

    .card-title {

        margin: 0;

        color: #172554;

        font-size: 15px;

        font-weight: 700;

        line-height: 1.25;

    }

    .card-body {

        padding: 14px;

    }

    .form-group {

        margin-bottom: 10px;

    }

    .form-group label {

        display: block;

        margin-bottom: 4px;

        color: #334155;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

    }

    .form-control {

        min-height: 38px;

        height: 38px;

        padding: 7px 10px;

        border: 1px solid #cbd7e3;

        border-radius: 6px;

        color: #1e293b;

        font-size: 12px;

        line-height: 1.4;

        box-shadow: none;

    }

    .form-control:focus {

        border-color: #86b7fe;

        box-shadow: 0 0 0 .12rem rgba(13, 110, 253, .10);

    }

    .btn {

        min-height: 36px;

        padding: 7px 14px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.4;

    }

    .btn i {

        font-size: 13px;

    }

    .table-responsive {

        border-radius: 7px;

    }

    .table-agendamentos {

        width: 100%;

        margin-bottom: 0;

        border: 1px solid #dbe4ee;

        font-size: 12px;

    }

    .table-agendamentos thead th {

        vertical-align: middle;

        white-space: nowrap;

        padding: 8px 9px;

        border-color: #dbe4ee;

        background: #eef4f9;

        color: #334155;

        font-size: 11.5px;

        font-weight: 700;

        line-height: 1.3;

    }

    .table-agendamentos tbody td {

        vertical-align: middle;

        padding: 8px 9px;

        border-color: #e0e7ef;

        color: #334155;

        font-size: 12px;

        line-height: 1.4;

    }

    .table-agendamentos tbody tr {

        transition: background-color .15s ease;

    }

    .table-agendamentos tbody tr:hover {

        background: #f8fafc;

    }

    .info-principal {

        color: #1e293b;

        font-size: 12.5px;

        font-weight: 700;

        line-height: 1.35;

    }

    .info-secundaria {

        margin-top: 2px;

        color: #64748b;

        font-size: 11px;

        line-height: 1.4;

    }

    .linha-info {

        margin-bottom: 3px;

        color: #334155;

        font-size: 11.5px;

        line-height: 1.45;

        white-space: nowrap;

    }

    .linha-info:last-child {

        margin-bottom: 0;

    }

    .linha-info strong {

        color: #475569;

        font-weight: 700;

    }

    .table-agendamentos .badge {

        display: inline-flex;

        align-items: center;

        min-height: 24px;

        padding: 4px 8px;

        border-radius: 5px;

        font-size: 11px;

        font-weight: 700;

        line-height: 1.2;

    }

    .acoes {

        display: flex;

        align-items: center;

        justify-content: center;

        gap: 6px;

    }

    .acoes .btn {

        width: 36px;

        height: 36px;

        min-height: 36px;

        padding: 0;

        display: inline-flex;

        align-items: center;

        justify-content: center;

    }

    .acoes .btn i {

        margin: 0;

    }

    .alert {

        margin-bottom: 10px;

        padding: 9px 12px;

        border-radius: 7px;

        font-size: 12px;

        line-height: 1.4;

    }

    .modal-content {

        border: 0;

        border-radius: 9px;

        overflow: hidden;

        box-shadow: 0 12px 35px rgba(15, 23, 42, .18);

    }

    .modal-header {

        min-height: 50px;

        padding: 10px 14px;

    }

    .modal-title {

        font-size: 15px;

        font-weight: 700;

    }

    .modal-body {

        padding: 14px;

        font-size: 12px;

    }

    .modal-footer {

        padding: 10px 14px;

        gap: 8px;

    }

    @media (max-width: 1200px) {

        .table-agendamentos {

            min-width: 980px;

        }

    }

    @media (max-width: 767.98px) {

        .sis20-page-header {

            align-items: flex-start;

            flex-direction: column;

        }

        .sis20-page-heading {

            align-items: flex-start;

        }

        .sis20-page-header h1 {

            font-size: 21px;

        }

        .sis20-page-icon {

            width: 36px;

            height: 36px;

            flex-basis: 36px;

            font-size: 15px;

        }

        .sis20-btn-voltar {

            width: 100%;

            text-align: center;

        }

        .card-body {

            padding: 11px;

        }

        .table-agendamentos {

            min-width: 980px;

        }

        .modal-dialog {

            margin: 10px;

        }

        .modal-footer {

            flex-direction: column-reverse;

            align-items: stretch;

        }

        .modal-footer .btn {

            width: 100%;

        }

    }

</style>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

    $(document).ready(function () {

        /*

        |--------------------------------------------------------------------------

        | Cancelamento

        |--------------------------------------------------------------------------

        */

        $('.btn-cancelar').on('click', function () {

            const id = $(this).data('id');

            const action = '{{ url('/reserva-salas/admin') }}/' + id + '/cancelar';

            $('#formCancelar').attr('action', action);

            $('#motivo_cancelamento').val('');

        });

        /*

        |--------------------------------------------------------------------------

        | Cancelamento com SweetAlert

        |--------------------------------------------------------------------------

        */

        $('#formCancelar').on('submit', function (event) {

            event.preventDefault();

            const motivo = $('#motivo_cancelamento').val().trim();

            if (!motivo) {

                Swal.fire({

                    title: 'Campo obrigatório',

                    text: 'Informe a justificativa do cancelamento.',

                    icon: 'warning',

                    confirmButtonColor: '#0d6efd',

                    confirmButtonText: 'OK'

                });

                return false;

            }&#x20;

            Swal.fire({

                title: 'Confirmar Cancelamento',

                text: 'Deseja realmente cancelar este agendamento?',

                icon: 'question',

                showCancelButton: true,

                confirmButtonColor: '#dc3545',

                cancelButtonColor: '#6c757d',

                confirmButtonText: 'Sim, cancelar!',

                cancelButtonText: 'Não, voltar',

                allowOutsideClick: false,

                allowEscapeKey: false

            }).then((result) => {

                if (result.isConfirmed) {

                    Swal.fire({

                        title: 'Cancelando...',

                        text: 'Por favor, aguarde enquanto o agendamento é cancelado.',

                        icon: 'info',

                        allowOutsideClick: false,

                        allowEscapeKey: false,

                        didOpen: () => {

                            Swal.showLoading();

                        }

                    });

                    $('#btnConfirmarCancelamento').prop('disabled', true);

                    const form = document.getElementById('formCancelar');

                    if (!form.getAttribute('action')) {

                        Swal.close();

                        $('#btnConfirmarCancelamento').prop('disabled', false);

                        Swal.fire({

                            title: 'Erro',

                            text: 'Não foi possível identificar a reserva para cancelamento.',

                            icon: 'error',

                            confirmButtonColor: '#0d6efd',

                            confirmButtonText: 'OK'

                        });

                        return;

                    }

                    form.submit();

                }

            });

            return false;   

        });

    });

</script>

@stop
