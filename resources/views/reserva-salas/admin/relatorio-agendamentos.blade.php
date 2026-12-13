@extends('adminlte::page')

@section('title', 'Relatório de Agendamentos')

@section('content_header')
    <div class="sis20-page-header">
        <div class="sis20-page-heading">
            <span class="sis20-page-icon">
                <i class="fas fa-calendar-check"></i>
            </span>

            <div>
                <h1>Relatório de Agendamentos</h1>
                <small>Consulte os agendamentos de reservas de salas.</small>
            </div>
        </div>

        <div class="sis20-page-actions">
            <a href="{{ url('/reserva-salas/admin/central') }}"
               class="btn sis20-btn sis20-btn-secondary">
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

<div class="card sis20-card">
    <div class="card-header sis20-card-header">
        <h3 class="card-title">
            <i class="fas fa-filter"></i>
            Filtros
        </h3>
    </div>

    <form method="GET" id="formRelatorioAgendamentos" action="{{ route('reserva-salas.admin.relatorio.agendamentos') }}">
        <div class="card-body sis20-card-body">
            <div class="row">
                <div class="col-12 col-md-3">
                    <div class="form-group sis20-form-group">
                        <label for="data_inicial">Data inicial</label>
                        <input type="date"
                               id="data_inicial"
                               name="data_inicial"
                               class="form-control sis20-form-control"
                               value="{{ $dataInicial ?? request('data_inicial') }}">
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-group sis20-form-group">
                        <label for="data_final">Data final</label>
                        <input type="date"
                               id="data_final"
                               name="data_final"
                               class="form-control sis20-form-control"
                               value="{{ $dataFinal ?? request('data_final') }}">
                    </div>
                </div>

                <div class="col-12 col-md-6">
                    <div class="form-group sis20-form-group">
                        <label for="local">Local</label>
                        <select id="local"
                                name="local"
                                class="form-control sis20-form-control">
                            <option value="">Todos</option>

                            @foreach($locais as $local)
                                <option value="{{ $local }}"
                                    {{ request('local') === $local ? 'selected' : '' }}>
                                    @switch($local)
                                        @case('sala_cta') Sala de Reunião CTA @break
                                        @case('sala_area_tecnica') Sala Área Técnica @break
                                        @case('externo') Externo @break
                                        @default {{ $local }}
                                    @endswitch
                                </option>
                            @endforeach

                            <option value="outros"
                                {{ request('local') === 'outros' ? 'selected' : '' }}>
                                Outros
                            </option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="sis20-aviso-periodo" role="note">
                <i class="fas fa-exclamation-triangle"></i>
                <span><strong>Atenção:</strong> período máximo permitido para consulta: <strong>3 meses.</strong></span>
            </div>

            <div id="erroPeriodoAgendamentos" class="sis20-aviso-periodo sis20-aviso-erro mt-2" role="alert" aria-live="polite" style="display:none;"></div>

            @if ($errors->has('periodo') || $errors->has('data_inicial') || $errors->has('data_final'))
                <div class="sis20-aviso-periodo sis20-aviso-erro mt-2" role="alert">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ $errors->first('periodo') ?: ($errors->first('data_inicial') ?: $errors->first('data_final')) }}</span>
                </div>
            @endif
        </div>

        <div class="card-footer sis20-card-footer">
            <button type="submit"
                    class="btn sis20-btn sis20-btn-primary">
                <i class="fas fa-search"></i>
                Consultar
            </button>

            <a id="btnExcelAgendamentos"
               href="{{ route('reserva-salas.admin.relatorio.agendamentos.excel', request()->query()) }}"
               class="btn sis20-btn sis20-btn-success">
                <i class="fas fa-file-excel"></i>
                Excel
            </a>
        </div>
    </form>
</div>

<div class="card sis20-card">
    <div class="card-header sis20-card-header">
        <h3 class="card-title">
            <i class="fas fa-calendar-alt"></i>
            Agendamentos encontrados:
            <strong>{{ $agendamentos->count() }}</strong>
        </h3>
    </div>

    <div class="card-body sis20-card-body sis20-table-body">
        <div class="table-responsive">
            <table id="tabelaAgendamentos"
                   class="table table-bordered table-striped table-hover w-100 sis20-table">
                <thead>
                    <tr>
                        <th>Data Solicitação</th>
                        <th>Data Reunião</th>
                        <th>Horário</th>
                        <th>Solicitante</th>
                        <th>Tema</th>
                        <th>Local</th>
                        <th>Participantes</th>
                        <th>Agendado por</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @foreach($agendamentos as $agendamento)
                        <tr>
                            <td>
                                @if($agendamento->data_solicitacao)
                                    {{ \Carbon\Carbon::parse($agendamento->data_solicitacao)->format('d/m/Y H:i') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                @if($agendamento->data_reuniao)
                                    {{ \Carbon\Carbon::parse($agendamento->data_reuniao)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </td>

                            <td>
                                {{ $agendamento->hora_inicio ? substr($agendamento->hora_inicio, 0, 5) : '' }}
                                @if($agendamento->hora_fim)
                                    - {{ substr($agendamento->hora_fim, 0, 5) }}
                                @endif
                            </td>

                            <td>{{ $usuarios->get($agendamento->idusuario, '-') }}</td>

                            <td>{{ $agendamento->tema_reuniao ?? '-' }}</td>

                            <td>
                                @switch($agendamento->local)
                                    @case('sala_cta') Sala de Reunião CTA @break
                                    @case('sala_area_tecnica') Sala Área Técnica @break
                                    @case('externo') Externo @break
                                    @default {{ $agendamento->local ?? '-' }}
                                @endswitch
                            </td>

                            <td class="text-center">
                                {{ $agendamento->quantidade_pessoas ?? '-' }}
                            </td>

                            <td>{{ $usuarios->get($agendamento->idadministrador, '-') }}</td>

                            <td>
                                <span class="badge sis20-badge sis20-badge-success">
                                    Agendada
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

@section('css')
<style>
    /* =========================================================
       SIS20 — PADRÃO VISUAL
       Relatório de Agendamentos
       ========================================================= */

    .sis20-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 14px;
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
        min-width: 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 8px;
        background: #ecfdf5;
        color: #15803d;
        font-size: 17px;
        border: 1px solid #bbf7d0;
    }

    .sis20-page-heading h1 {
        margin: 0;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .sis20-page-heading small {
        display: block;
        margin-top: 3px;
        color: #64748b;
        font-size: 12px;
        line-height: 1.4;
    }

    .sis20-page-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-shrink: 0;
    }

    .sis20-card {
        margin-bottom: 12px;
        border: 1px solid #dbe4ee !important;
        border-radius: 9px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .sis20-card-header {
        min-height: 48px;
        display: flex;
        align-items: center;
        padding: 10px 14px !important;
        background: linear-gradient(180deg, #f8fafc 0%, #eef4f9 100%);
        border-bottom: 1px solid #dbe4ee !important;
    }

    .sis20-card-header .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #173b68;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .sis20-card-header .card-title i {
        color: #0d6efd;
        font-size: 13px;
    }

    .sis20-card-header .card-title strong {
        color: #172554;
        margin-left: 2px;
    }

    .sis20-card-body {
        padding: 14px !important;
        font-size: 12.5px;
    }

    .sis20-form-group {
        margin-bottom: 4px;
    }

    .sis20-form-group label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
    }

    .sis20-form-control {
        height: 38px !important;
        min-height: 38px;
        padding: 7px 10px !important;
        border: 1px solid #cbd7e3 !important;
        border-radius: 6px !important;
        color: #1e293b;
        background: #fff;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: none !important;
    }

    .sis20-form-control:focus {
        border-color: #86b7fe !important;
        box-shadow: 0 0 0 0.12rem rgba(13, 110, 253, 0.10) !important;
    }

    .sis20-card-footer {
        display: flex;
        align-items: center;
        justify-content: flex-end;
        flex-wrap: wrap;
        gap: 8px;
        padding: 10px 14px !important;
        background: #f8fafc;
        border-top: 1px solid #e0e7ef !important;
    }

    .sis20-btn {
        min-height: 36px;
        padding: 7px 14px !important;
        border: 0;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        line-height: 1.4;
        white-space: nowrap;
        box-shadow: none !important;
        transition: all 0.15s ease;
    }

    .sis20-btn i {
        margin-right: 5px;
        font-size: 13px;
    }

    .sis20-btn-primary {
        background: #0d6efd;
        color: #fff !important;
    }

    .sis20-btn-primary:hover {
        background: #0b5ed7;
        color: #fff !important;
    }

    .sis20-btn-success {
        background: #16a34a;
        color: #fff !important;
    }

    .sis20-btn-success:hover {
        background: #15803d;
        color: #fff !important;
    }

    .sis20-btn-secondary {
        background: #64748b;
        color: #fff !important;
    }

    .sis20-btn-secondary:hover {
        background: #475569;
        color: #fff !important;
    }

    .sis20-table-body {
        padding: 10px !important;
    }

    .sis20-table {
        margin-bottom: 0 !important;
        font-size: 12px !important;
        color: #334155;
        border-color: #dbe4ee !important;
    }

    .sis20-table thead th {
        padding: 7px 9px !important;
        vertical-align: middle;
        background: #eef4f9 !important;
        color: #334155;
        border-color: #dbe4ee !important;
        font-size: 11.5px !important;
        font-weight: 700;
        line-height: 1.3;
        white-space: nowrap;
    }

    .sis20-table tbody td {
        padding: 7px 9px !important;
        vertical-align: middle !important;
        border-color: #e0e7ef !important;
        font-size: 12px !important;
        line-height: 1.35;
    }

    .sis20-table tbody tr:hover {
        background-color: #f8fafc !important;
    }

    .sis20-badge {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 24px;
        padding: 4px 9px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
        white-space: nowrap;
    }

    .sis20-badge-success {
        background: #dcfce7;
        color: #166534;
    }

    /* DataTables */
    #tabelaAgendamentos_wrapper {
        font-size: 12px;
    }

    #tabelaAgendamentos_wrapper .dataTables_length,
    #tabelaAgendamentos_wrapper .dataTables_filter,
    #tabelaAgendamentos_wrapper .dataTables_info,
    #tabelaAgendamentos_wrapper .dataTables_paginate {
        font-size: 11px;
    }

    #tabelaAgendamentos_wrapper .dataTables_length select,
    #tabelaAgendamentos_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #cbd7e3;
        border-radius: 5px;
        font-size: 11px;
    }

    #tabelaAgendamentos_wrapper .dataTables_filter input {
        padding: 5px 8px;
    }

    #tabelaAgendamentos_wrapper .dataTables_paginate .paginate_button {
        padding: 4px 8px !important;
        font-size: 11px;
        border-radius: 5px !important;
    }

    /* Responsividade */
    @media (max-width: 767.98px) {
        .sis20-page-header {
            align-items: stretch;
            flex-direction: column;
            gap: 9px;
        }

        .sis20-page-heading {
            align-items: flex-start;
        }

        .sis20-page-actions {
            width: 100%;
        }

        .sis20-page-actions .sis20-btn {
            width: 100%;
            text-align: center;
        }

        .sis20-page-heading h1 {
            font-size: 21px;
        }

        .sis20-card-body {
            padding: 12px !important;
        }

        .sis20-card-footer {
            align-items: stretch;
            flex-direction: column;
        }

        .sis20-card-footer .sis20-btn {
            width: 100%;
        }

        .sis20-table-body {
            padding: 8px !important;
        }
    }

    /* Aviso do limite de consulta - mesmo padrão visual do Ranking */
    .sis20-aviso-periodo {
        display: flex;
        align-items: center;
        gap: 7px;
        width: 100%;
        min-height: 32px;
        margin-top: 2px;
        padding: 7px 9px;
        border: 1px solid #ffe08a;
        border-radius: 6px;
        background: #fff8e1;
        color: #8a5a00;
        font-size: 11px;
        line-height: 1.4;
    }

    .sis20-aviso-periodo > i {
        flex: 0 0 auto;
        color: #a87900;
        font-size: 12px;
    }

    .sis20-aviso-erro {
        border-color: #f5c2c7;
        background: #fff1f2;
        color: #842029;
    }

    .sis20-aviso-erro > i {
        color: #b02a37;
    }

</style>
@stop

@section('js')
<script>
$(function () {
    $('#tabelaAgendamentos').DataTable({
        responsive: true,
        autoWidth: false,
        order: [[1, 'asc'], [2, 'asc']],
        language: {
            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
        }
    });

    const form = document.getElementById('formRelatorioAgendamentos');
    const campoInicial = document.getElementById('data_inicial');
    const campoFinal = document.getElementById('data_final');
    const avisoErro = document.getElementById('erroPeriodoAgendamentos');
    const botaoExcel = document.getElementById('btnExcelAgendamentos');

    function dataValida(valor) {
        if (!valor) return null;
        const partes = valor.split('-').map(Number);
        if (partes.length !== 3 || partes.some(Number.isNaN)) return null;

        const data = new Date(partes[0], partes[1] - 1, partes[2]);
        if (data.getFullYear() !== partes[0] ||
            data.getMonth() !== partes[1] - 1 ||
            data.getDate() !== partes[2]) {
            return null;
        }

        data.setHours(0, 0, 0, 0);
        return data;
    }

    function adicionarTresMeses(data) {
        const primeiroDiaDestino = new Date(data.getFullYear(), data.getMonth() + 3, 1);
        const ultimoDiaDestino = new Date(
            primeiroDiaDestino.getFullYear(),
            primeiroDiaDestino.getMonth() + 1,
            0
        ).getDate();

        return new Date(
            primeiroDiaDestino.getFullYear(),
            primeiroDiaDestino.getMonth(),
            Math.min(data.getDate(), ultimoDiaDestino)
        );
    }

    function validarPeriodo(exibirMensagem = true) {
        const inicial = dataValida(campoInicial.value);
        const final = dataValida(campoFinal.value);
        let mensagem = '';

        if (inicial && final) {
            if (final < inicial) {
                mensagem = 'A data final deve ser igual ou posterior à data inicial.';
            } else if (final > adicionarTresMeses(inicial)) {
                mensagem = 'O período informado ultrapassa o limite permitido de 3 meses. Ajuste as datas para continuar.';
            }
        }

        if (avisoErro) {
            avisoErro.innerHTML = mensagem
                ? '<i class="fas fa-exclamation-triangle"></i><span>' + mensagem + '</span>'
                : '';
            avisoErro.style.display = mensagem && exibirMensagem ? 'flex' : 'none';
        }

        return !mensagem;
    }

    if (form) {
        form.addEventListener('submit', function (event) {
            if (!validarPeriodo(true)) event.preventDefault();
        });
    }

    if (botaoExcel) {
        botaoExcel.addEventListener('click', function (event) {
            if (!validarPeriodo(true)) event.preventDefault();
        });
    }

    [campoInicial, campoFinal].forEach(function (campo) {
        if (campo) campo.addEventListener('change', function () {
            validarPeriodo(true);
        });
    });
});
</script>
@stop
