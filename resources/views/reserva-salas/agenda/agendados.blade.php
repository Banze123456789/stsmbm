@extends('adminlte::page')

@section('title', 'Agendamentos - Reserva de Salas')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1>
                <i class="fas fa-door-open"></i>
                Agendamentos - Reserva de Salas
            </h1>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="{{ url('/reserva-salas/admin/central') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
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
                                Solicitante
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
                                     SOLICITANTE
                                     ================================================= --}}

                                <td>

                                    <div class="info-principal">

                                        {{ $agendamento->responsavel_reuniao }}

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

                                            {{ \Carbon\Carbon::parse($agendamento->data_agendamento)->format('d/m/Y H:i') }}

                                        </div>

                                    @endif

                                </td>


                                {{-- =================================================
                                     CAFÉ / TNT
                                     ================================================= --}}

                                <td>

                                    <div class="linha-info">

                                        <strong>Café:</strong>

                                        @if($agendamento->cafe === 'sim')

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

                                        <strong>TNT:</strong>

                                        @if($agendamento->toalha_tnt)

                                            <span class="badge badge-success">
                                                Sim
                                            </span>

                                        @else

                                            <span class="badge badge-secondary">
                                                Não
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
                                            href="{{ route('reserva-salas.admin.show', $agendamento->id) }}"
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
                                    colspan="8"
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

    /*
    |--------------------------------------------------------------------------
    | Tabela
    |--------------------------------------------------------------------------
    */

    .table-agendamentos {

        font-size: 13px;

        margin-bottom: 0;

    }


    .table-agendamentos thead th {

        vertical-align: middle;

        white-space: nowrap;

        font-size: 12px;

        background: #f8f9fa;

    }


    .table-agendamentos tbody td {

        vertical-align: middle;

    }


    /*
    |--------------------------------------------------------------------------
    | Informações
    |--------------------------------------------------------------------------
    */

    .info-principal {

        font-weight: 600;

        line-height: 1.35;

    }


    .info-secundaria {

        color: #6c757d;

        font-size: 11px;

        line-height: 1.45;

    }


    .linha-info {

        line-height: 1.8;

        white-space: nowrap;

    }


    .linha-info strong {

        font-weight: 600;

    }


    /*
    |--------------------------------------------------------------------------
    | Badges
    |--------------------------------------------------------------------------
    */

    .table-agendamentos .badge {

        font-size: 10px;

        font-weight: 500;

        padding: 4px 6px;

    }


    /*
    |--------------------------------------------------------------------------
    | Ações
    |--------------------------------------------------------------------------
    */

    .acoes {

        display: flex;

        justify-content: center;

        align-items: center;

        gap: 5px;

    }


    .acoes .btn {

        width: 34px;

        height: 32px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

    }


    /*
    |--------------------------------------------------------------------------
    | Responsividade
    |--------------------------------------------------------------------------
    */

    @media (max-width: 1200px) {

        .table-agendamentos {

            font-size: 12px;

        }

        .table-agendamentos thead th {

            font-size: 11px;

        }

        .info-secundaria {

            font-size: 10px;

        }

    }


    @media (max-width: 767.98px) {

        .table-agendamentos {

            min-width: 900px;

        }

    }

</style>

@stop


@section('js')

<script>

    $(document).ready(function () {

        /*
        |--------------------------------------------------------------------------
        | Cancelamento
        |--------------------------------------------------------------------------
        */

        $('.btn-cancelar').on('click', function () {

            const id = $(this).data('id');

            $('#formCancelar').attr(
                'action',
                '{{ url('/reserva-salas/admin') }}/' + id + '/cancelar'
            );

            $('#motivo_cancelamento').val('');

        });

    });

</script>

@stop