@extends('adminlte::page')

@section('title', 'Relatório de Solicitações')
 
@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="m-0">
                <i class="fas fa-file-alt text-primary mr-2"></i>
                Relatório de Solicitações
            </h1>
            <small class="text-muted">
                Consulte as solicitações de reservas de salas.
            </small>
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

<div class="card card-primary card-outline">

    <div class="card-header">
        <h3 class="card-title">
            <i class="fas fa-filter mr-1"></i>
            Filtros
        </h3>
    </div>

    <form method="GET"
          action="{{ route('reserva-salas.admin.relatorio.solicitacoes') }}">

        <div class="card-body">

            <div class="row">

                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <label for="data_inicial">Data inicial</label>
                        <input
                            type="date"
                            id="data_inicial"
                            name="data_inicial"
                            class="form-control"
                            value="{{ $dataInicial }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-group">
                        <label for="data_final">Data final</label>
                        <input
                            type="date"
                            id="data_final"
                            name="data_final"
                            class="form-control"
                            value="{{ $dataFinal }}"
                        >
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="form-group">
                        <label for="local">Local</label>

                        <select
                            id="local"
                            name="local"
                            class="form-control"
                        >
                            <option value="">Todos</option>

                            <option
                                value="sala_cta"
                                {{ request('local') === 'sala_cta' ? 'selected' : '' }}
                            >
                                Sala de Reunião CTA
                            </option>

                            <option
                                value="sala_area_tecnica"
                                {{ request('local') === 'sala_area_tecnica' ? 'selected' : '' }}
                            >
                                Sala Área Técnica
                            </option>

                            <option
                                value="externo"
                                {{ request('local') === 'externo' ? 'selected' : '' }}
                            >
                                Externo
                            </option>

                            @foreach($locais as $local)
                                <option
                                    value="{{ $local }}"
                                    {{ request('local') === $local ? 'selected' : '' }}
                                >
                                    {{ $local }}
                                </option>
                            @endforeach

                            <option
                                value="outros"
                                {{ request('local') === 'outros' ? 'selected' : '' }}
                            >
                                Outros
                            </option>
                        </select>
                    </div>
                </div>

            </div>

        </div>

        <div class="card-footer d-flex flex-wrap">

            <button
                type="submit"
                class="btn btn-primary mr-2 mb-2"
            >
                <i class="fas fa-search mr-1"></i>
                Consultar
            </button>

            <a
                href="{{ route(
                    'reserva-salas.admin.relatorio.solicitacoes.excel',
                    request()->query()
                ) }}"
                class="btn btn-success mb-2"
            >
                <i class="fas fa-file-excel mr-1"></i>
                Excel
            </a>

        </div>

    </form>

</div>

<div class="card">

    <div class="card-header">
        <h3 class="card-title">
            Solicitações encontradas:
            <strong>{{ $solicitacoes->count() }}</strong>
        </h3>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table
                id="tabelaSolicitacoes"
                class="table table-bordered table-striped table-hover w-100"
            >

                <thead>
                    <tr>
                        <th>Data Solicitação</th>
                        <th>Data Reunião</th>
                        <th>Horário</th>
                        <th>Solicitante</th>
                        <th>Responsável</th>
                        <th>Tema</th>
                        <th>Local</th>
                        <th>Participantes</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                    @foreach($solicitacoes as $solicitacao)

                        <tr>

                            <td>
                                @if($solicitacao->data_solicitacao)
                                    {{ \Carbon\Carbon::parse(
                                        $solicitacao->data_solicitacao
                                    )->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($solicitacao->data_reuniao)
                                    {{ \Carbon\Carbon::parse(
                                        $solicitacao->data_reuniao
                                    )->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $solicitacao->hora_inicio
                                    ? substr($solicitacao->hora_inicio, 0, 5)
                                    : '' }}

                                @if($solicitacao->hora_fim)
                                    - {{ substr($solicitacao->hora_fim, 0, 5) }}
                                @endif
                            </td>

                            <td>
                                {{ $usuarios->get(
                                    $solicitacao->idusuario,
                                    '-'
                                ) }}
                            </td>

                            <td>
                                {{ $solicitacao->responsavel_reuniao ?? '-' }}
                            </td>

                            <td>
                                {{ $solicitacao->tema_reuniao ?? '-' }}
                            </td>

                            <td>
                                @switch($solicitacao->local)

                                    @case('sala_cta')
                                        Sala de Reunião CTA
                                        @break

                                    @case('sala_area_tecnica')
                                        Sala Área Técnica
                                        @break

                                    @case('externo')
                                        Externo
                                        @if($solicitacao->local_externo)
                                            - {{ $solicitacao->local_externo }}
                                        @endif
                                        @break

                                    @default
                                        {{ $solicitacao->local ?? '-' }}

                                @endswitch
                            </td>

                            <td class="text-center">
                                {{ $solicitacao->quantidade_pessoas ?? '-' }}
                            </td>

                            <td>
                                <span class="badge badge-warning">
                                    Solicitada
                                </span>
                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop

@section('js')

<script>
$(function () {

    $('#tabelaSolicitacoes').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[0, 'desc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
        }
    });

});
</script>

@stop