@extends('adminlte::page')

@section('title', 'Administração - Reserva de Salas')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1>
                <i class="fas fa-door-open"></i>
                Administração - Reserva de Salas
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

    {{-- Modal de disponibilidade --}}
    <div
        class="modal fade"
        id="modalDisponibilidade"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modalDisponibilidadeLabel"
        aria-hidden="true"
    >
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title" id="modalDisponibilidadeLabel">
                        <i class="fas fa-calendar-check text-info mr-1"></i>
                        Disponibilidade
                    </h5>

                    <button
                        type="button"
                        class="close"
                        data-dismiss="modal"
                        aria-label="Fechar"
                    >
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body">

                    <div
                        id="disponibilidadeLoading"
                        class="text-center py-3 d-none"
                    >
                        <i class="fas fa-spinner fa-spin mr-1"></i>
                        Consultando disponibilidade...
                    </div>

                    <div
                        id="disponibilidadeResumo"
                        class="mb-3"
                    ></div>

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover mb-0">

                            <thead>
                                <tr>
                                    <th>Horário</th>
                                    <th>Status</th>
                                    <th>Reserva</th>
                                    <th>Solicitante</th>
                                    <th>Responsável</th>
                                </tr>
                            </thead>

                            <tbody id="disponibilidadeTabela">
                            </tbody>

                        </table>
                    </div>

                </div>

                <div class="modal-footer">

                    <button
                        type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal"
                    >
                        Fechar
                    </button>

                </div>

            </div>
        </div>
    </div>

@stop


@section('js')

<script>
$(function () {

    $('#btnConsultarDisponibilidade').on('click', function () {

        const data = $('#consulta_data').val();
        const local = $('#consulta_local').val();

        if (!data || !local) {
            return;
        }

        $('#modalDisponibilidade').modal('show');

        $('#disponibilidadeLoading').removeClass('d-none');
        $('#disponibilidadeResumo').html('');
        $('#disponibilidadeTabela').html('');

        $.ajax({

            url: '{{ route('reserva-salas.disponibilidade') }}',

            type: 'GET',

            data: {
                data: data
            },

            success: function (response) {

                const reservas = (response.reservas || []).filter(function (reserva) {

                    return reserva.local === local;

                });

                let nomeLocal = local;

                if (local === 'sala_cta') {

                    nomeLocal = 'Sala de Reunião CTA';

                } else if (local === 'sala_area_tecnica') {

                    nomeLocal = 'Sala Área Técnica';

                } else if (local === 'externo') {

                    nomeLocal = 'Externo';

                }

                const dataFormatada =
                    data.split('-').reverse().join('/');

                $('#disponibilidadeResumo').html(

                    '<div class="alert alert-info mb-0">' +

                        '<strong>' +
                            nomeLocal +
                        '</strong>' +

                        ' — ' +
                        dataFormatada +

                    '</div>'

                );

                if (reservas.length === 0) {

                    $('#disponibilidadeTabela').html(

                        '<tr>' +

                            '<td colspan="5" class="text-center text-muted py-4">' +

                                '<i class="fas fa-check-circle text-success mr-1"></i>' +

                                'Nenhuma reserva encontrada para este local neste dia.' +

                            '</td>' +

                        '</tr>'

                    );

                    return;
                }

                reservas.sort(function (a, b) {

                    return String(a.hora_inicio)
                        .localeCompare(
                            String(b.hora_inicio)
                        );

                });

                reservas.forEach(function (reserva) {

                    const inicio =
                        String(reserva.hora_inicio)
                            .substring(0, 5);

                    const fim =
                        String(reserva.hora_fim)
                            .substring(0, 5);

                    const statusAgendado =
                        reserva.status === 'agendado';

                    const badge = statusAgendado

                        ? '<span class="badge badge-success">Agendada</span>'

                        : '<span class="badge badge-warning">Pré-solicitada</span>';

                    const tema = reserva.tema_reuniao

                        ? $('<div>')
                            .text(reserva.tema_reuniao)
                            .html()

                        : '-';

                    const solicitante = reserva.solicitante

                        ? $('<div>')
                            .text(reserva.solicitante)
                            .html()

                        : '-';

                    const responsavel =
                        reserva.responsavel_reuniao

                        ? $('<div>')
                            .text(reserva.responsavel_reuniao)
                            .html()

                        : '-';

                    $('#disponibilidadeTabela').append(

                        '<tr>' +

                            '<td>' +
                                inicio +
                                ' às ' +
                                fim +
                            '</td>' +

                            '<td>' +
                                badge +
                            '</td>' +

                            '<td>' +
                                tema +
                            '</td>' +

                            '<td>' +
                                solicitante +
                            '</td>' +

                            '<td>' +
                                responsavel +
                            '</td>' +

                        '</tr>'

                    );

                });

            },

            error: function (xhr) {

                let mensagem =
                    'Não foi possível consultar a disponibilidade.';

                if (
                    xhr.responseJSON &&
                    xhr.responseJSON.message
                ) {

                    mensagem +=
                        '<br><small>' +
                        $('<div>')
                            .text(xhr.responseJSON.message)
                            .html() +
                        '</small>';

                }

                $('#disponibilidadeResumo').html(

                    '<div class="alert alert-danger mb-0">' +

                        '<i class="fas fa-exclamation-circle mr-1"></i>' +

                        mensagem +

                    '</div>'

                );

                $('#disponibilidadeTabela').html('');

            },

            complete: function () {

                $('#disponibilidadeLoading')
                    .addClass('d-none');

            }

        });

    });

});
</script>

@stop


@section('content')

    @if(session('success'))

        <div class="alert alert-success">

            <i class="fas fa-check-circle"></i>

            {{ session('success') }}

        </div>

    @endif


    <div class="card">

        <div class="card-header">

            <h3 class="card-title">
                Solicitações de Reserva
            </h3>

        </div>


        <div class="card-body">

            {{-- Filtros --}}
            <form
                method="GET"
                action="{{ route('reserva-salas.admin.index') }}"
            >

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

                            <label for="status">
                                Status
                            </label>

                            <select
                                name="status"
                                id="status"
                                class="form-control"
                            >

                                <option value="">
                                    Todos
                                </option>

                                <option
                                    value="pre_solicitada"
                                    {{ request('status') === 'pre_solicitada' ? 'selected' : '' }}
                                >
                                    Pré-solicitada
                                </option>

                            </select>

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
                                    href="{{ route('reserva-salas.admin.index') }}"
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


            {{-- Consulta de disponibilidade --}}
            <div class="card card-outline card-info mt-3 mb-3">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-search mr-1"></i>

                        Consultar disponibilidade

                    </h3>

                </div>


                <div class="card-body">

                    <div class="row align-items-end">

                        <div class="col-md-3">

                            <div class="form-group mb-md-0">

                                <label for="consulta_data">
                                    Dia
                                </label>

                                <input
                                    type="date"
                                    id="consulta_data"
                                    class="form-control"
                                >

                            </div>

                        </div>


                        <div class="col-md-4">

                            <div class="form-group mb-md-0">

                                <label for="consulta_local">
                                    Local
                                </label>

                                <select
                                    id="consulta_local"
                                    class="form-control"
                                >

                                    <option value="">
                                        Selecione o local
                                    </option>

                                    <option value="sala_cta">
                                        Sala de Reunião CTA
                                    </option>

                                    <option value="sala_area_tecnica">
                                        Sala Área Técnica
                                    </option>

                                    <option value="externo">
                                        Externo
                                    </option>

                                </select>

                            </div>

                        </div>


                        <div class="col-md-3">

                            <button
                                type="button"
                                id="btnConsultarDisponibilidade"
                                class="btn btn-info"
                            >

                                <i class="fas fa-calendar-check mr-1"></i>

                                Consultar disponibilidade

                            </button>

                        </div>

                    </div>

                </div>

            </div>


            <hr>


            {{-- Tabela --}}
            <div class="table-responsive">

                <table class="table table-bordered table-hover">

                    <thead>

                        <tr>

                            <th>
                                Data
                            </th>

                            <th>
                                Horário
                            </th>

                            <th>
                                Local
                            </th>

                            <th>
                                Tema
                            </th>

                            <th>
                                Responsável
                            </th>

                            <th>
                                Pessoas
                            </th>

                            <th>
                                Copeira
                            </th>

                            <th>
                                Transporte
                            </th>

                            <th>
                                Status
                            </th>

                            <th style="width: 70px;">
                                Ações
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @forelse($solicitacoes as $solicitacao)

                            <tr>

                                {{-- Data --}}
                                <td>

                                    {{ $solicitacao->data_reuniao->format('d/m/Y') }}

                                </td>


                                {{-- Horário --}}
                                <td>

                                    {{ substr($solicitacao->hora_inicio, 0, 5) }}

                                    às

                                    {{ substr($solicitacao->hora_fim, 0, 5) }}

                                </td>


                                {{-- Local --}}
                                <td>

                                    @if($solicitacao->local === 'sala_cta')

                                        Sala de Reunião CTA

                                    @elseif($solicitacao->local === 'sala_area_tecnica')

                                        Sala Área Técnica

                                    @elseif($solicitacao->local === 'externo')

                                        {{ $solicitacao->local_externo }}

                                    @else

                                        {{ $solicitacao->local }}

                                    @endif

                                </td>


                                {{-- Tema --}}
                                <td>

                                    {{ $solicitacao->tema_reuniao }}

                                </td>


                                {{-- Responsável --}}
                                <td>

                                    {{ $solicitacao->responsavel_reuniao }}

                                </td>


                                {{-- Pessoas --}}
                                <td class="text-center">

                                    {{ $solicitacao->quantidade_pessoas }}

                                </td>


                                {{-- Copeira --}}
                                <td class="text-center">

                                    @if($solicitacao->necessario_copa)

                                        <span class="badge badge-success">
                                            Sim
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            Não
                                        </span>

                                    @endif

                                </td>


                                {{-- Transporte --}}
                                <td class="text-center">

                                    @if($solicitacao->necessario_transporte)

                                        <span class="badge badge-success">
                                            Sim
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            Não
                                        </span>

                                    @endif

                                </td>


                                {{-- Status --}}
                                <td>

                                    @if($solicitacao->status === 'pre_solicitada')

                                        <span class="badge badge-warning">
                                            Pré-solicitada
                                        </span>

                                    @else

                                        <span class="badge badge-secondary">
                                            {{ $solicitacao->status }}
                                        </span>

                                    @endif

                                </td>


                                {{-- Ações --}}
                                <td class="text-center">

                                    <a
                                        href="{{ route('reserva-salas.admin.show', $solicitacao->id) }}"
                                        class="btn btn-sm btn-info"
                                        title="Visualizar"
                                    >

                                        <i class="fas fa-eye"></i>

                                    </a>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td
                                    colspan="10"
                                    class="text-center text-muted"
                                >

                                    <i class="fas fa-info-circle"></i>

                                    Nenhuma solicitação encontrada.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop