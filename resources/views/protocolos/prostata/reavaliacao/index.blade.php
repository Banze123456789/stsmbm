@extends('adminlte::page')

@section('title', 'Reavaliação - Protocolo de Próstata')

@section('content_header')
    <div class="sis20-page-header">
        <div class="sis20-page-title">
            <div class="sis20-title-icon">
                <i class="fas fa-user-clock"></i>
            </div>
            <div>
                <h1>Fila de Reavaliação</h1>
                <p>Protocolo de Próstata • pacientes aguardando nova avaliação</p>
            </div>
        </div>

        <div class="sis20-page-actions">
            <a href="{{ route('protocolos.prostata.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Acompanhamento
            </a>
        </div>
    </div>
@stop

@section('content')

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Concluído',
                        text: @json(session('success')),
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#007bff'
                    });
                }
            });
        </script>
    @endif

    <div class="card sis20-main-card">
        <div class="card-header sis20-main-card-header">
            <div>
                <h3 class="card-title">
                    <i class="fas fa-user-clock mr-2"></i>
                    Pacientes aguardando reavaliação
                </h3>
                <div class="sis20-card-subtitle">
                    Pacientes retirados temporariamente do acompanhamento
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="sis20-info-alert">
                <div class="sis20-alert-icon">
                    <i class="fas fa-info-circle"></i>
                </div>
                <div>
                    <strong>Atenção:</strong>
                    os pacientes desta fila não aparecem no Acompanhamento nem no Relatório de Pacientes Inativos.
                    Após a reavaliação, pacientes de <strong>Reavaliação</strong> retornam para a Regulação e pacientes de <strong>Imuno-histoquímico</strong> retornam diretamente para o Acompanhamento.
                </div>
            </div>

            <div class="table-responsive">
                <table id="tabelaReavaliacao" class="table table-bordered table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Início do protocolo</th>
                            <th>Data da reavaliação</th>
                            <th>Motivo da Reavaliação</th>
                            <th>Justificativa</th>
                            <th class="text-center">Ação</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($acompanhamentos as $acompanhamento)

                            @php
                                $paciente = $acompanhamento->paciente;

                                $nomePaciente = $paciente?->paciente
                                    ?? $paciente?->nome
                                    ?? 'Paciente não informado';

                                $cns = $paciente?->cartaosus
                                    ?? $paciente?->cartao_sus
                                    ?? $paciente?->cns
                                    ?? '-';

                                $modalId = 'modalEvolucoes_' . $acompanhamento->id;
                            @endphp

                            <tr>
                                <td>
                                    {{ $nomePaciente }}
                                </td>

                                <td>
                                    {{ $cns }}
                                </td>

                                <td
                                    data-order="{{ optional($acompanhamento->data_inicio)->format('Y-m-d H:i:s') }}"
                                >
                                    {{ $acompanhamento->data_inicio
                                        ? $acompanhamento->data_inicio->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td
                                    data-order="{{ optional($acompanhamento->updated_at)->format('Y-m-d H:i:s') }}"
                                >
                                    {{ $acompanhamento->updated_at
                                        ? $acompanhamento->updated_at->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td>
                                    @if($acompanhamento->status_paciente === 'inativo_reavaliacao_imuno')
                                        <span class="badge badge-warning">
                                            <i class="fas fa-microscope mr-1"></i>
                                            Imuno-histoquímico
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-user-clock mr-1"></i>
                                            Reavaliação
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $acompanhamento->justificativa ?: '-' }}
                                </td>

                                <td class="text-center">

                                    {{-- EVOLUÇÕES --}}
                                    <button
                                        type="button"
                                        class="btn btn-primary btn-sm mb-1"
                                        data-toggle="modal"
                                        data-target="#{{ $modalId }}"
                                    >
                                        <i class="fas fa-notes-medical mr-1"></i>
                                        Evoluções
                                    </button>

                                    {{-- RETOMAR FLUXO --}}
                                    <form
                                        method="POST"
                                        action="{{ route('protocolos.prostata.reavaliacao.retomar', $acompanhamento) }}"
                                        class="formRetomarReavaliacao d-inline"
                                    >
                                        @csrf
                                        @method('PUT')

                                        @if($acompanhamento->status_paciente === 'inativo_reavaliacao_imuno')
                                            <button
                                                type="button"
                                                class="btn btn-success btn-sm mb-1"
                                                onclick="confirmarRetomadaReavaliacao(this)"
                                            >
                                                <i class="fas fa-undo mr-1"></i>
                                                Retomar Acompanhamento
                                            </button>
                                        @else
                                            <button
                                                type="button"
                                                class="btn btn-info btn-sm mb-1"
                                                onclick="confirmarRetomadaReavaliacao(this)"
                                            >
                                                <i class="fas fa-share-square mr-1"></i>
                                                Devolver para Regulação
                                            </button>
                                        @endif
                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    <i class="fas fa-check-circle mr-1"></i>
                                    Não há pacientes aguardando reavaliação.
                                </td>
                            </tr>

                        @endforelse
                    </tbody>
                </table>
            </div>

            @foreach($acompanhamentos as $acompanhamento)
                @php
                    $paciente = $acompanhamento->paciente;

                    $nomePaciente = $paciente?->paciente
                        ?? $paciente?->nome
                        ?? 'Paciente não informado';

                    $cns = $paciente?->cartaosus
                        ?? $paciente?->cartao_sus
                        ?? $paciente?->cns
                        ?? '-';

                    $modalId = 'modalEvolucoes_' . $acompanhamento->id;
                @endphp

                            {{-- =========================================================
                                 MODAL DE EVOLUÇÕES
                            ========================================================== --}}
                            <div
                                class="modal fade"
                                id="{{ $modalId }}"
                                tabindex="-1"
                                role="dialog"
                                aria-labelledby="{{ $modalId }}Label"
                                aria-hidden="true"
                            >
                                <div
                                    class="modal-dialog modal-xl modal-dialog-scrollable"
                                    role="document"
                                >
                                    <div class="modal-content">

                                        <div class="modal-header bg-primary">
                                            <h5
                                                class="modal-title text-white"
                                                id="{{ $modalId }}Label"
                                            >
                                                <i class="fas fa-notes-medical mr-2"></i>
                                                Evoluções do paciente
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

                                            {{-- DADOS DO PACIENTE --}}
                                            <div class="card card-outline card-secondary mb-3">
                                                <div class="card-body py-2">
                                                    <div class="row">
                                                        <div class="col-md-8">
                                                            <strong>Paciente:</strong>
                                                            {{ $nomePaciente }}
                                                        </div>

                                                        <div class="col-md-4">
                                                            <strong>CNS:</strong>
                                                            {{ $cns }}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            {{-- HISTÓRICO DE EVOLUÇÕES --}}
                                            <div class="card card-outline card-primary">
                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-history mr-2"></i>
                                                        Histórico de evoluções
                                                    </h3>
                                                </div>

                                                <div class="card-body">

                                                    @if($acompanhamento->evolucoes && $acompanhamento->evolucoes->count())

                                                        @foreach($acompanhamento->evolucoes->sortByDesc('created_at') as $evolucao)

                                                            <div class="evolucao-item border rounded p-3 mb-3">

                                                                <div class="d-flex flex-column flex-md-row justify-content-between mb-2">

                                                                    <div>
                                                                        <strong>
                                                                            <i class="fas fa-user-md mr-1"></i>
                                                                            {{ $evolucao->profissional?->nome
                                                                                ?? $evolucao->profissional?->nome_completo
                                                                                ?? 'Profissional não informado' }}
                                                                        </strong>
                                                                    </div>

                                                                    <div class="text-muted small mt-1 mt-md-0">
                                                                        <i class="far fa-calendar-alt mr-1"></i>

                                                                        {{ $evolucao->created_at
                                                                            ? $evolucao->created_at->format('d/m/Y H:i')
                                                                            : '-' }}
                                                                    </div>

                                                                </div>

                                                                <div class="evolucao-text">
                                                                    {!! nl2br(e($evolucao->evolucao)) !!}
                                                                </div>

                                                            </div>

                                                        @endforeach

                                                    @else

                                                        <div class="alert alert-light border text-center mb-0">
                                                            <i class="fas fa-info-circle mr-1"></i>
                                                            Nenhuma evolução registrada para este paciente.
                                                        </div>

                                                    @endif

                                                </div>
                                            </div>

                                            {{-- INSERIR NOVA EVOLUÇÃO --}}
                                            <div class="card card-outline card-success mt-3">

                                                <div class="card-header">
                                                    <h3 class="card-title">
                                                        <i class="fas fa-plus-circle mr-2"></i>
                                                        Inserir nova evolução
                                                    </h3>
                                                </div>

                                                <div class="card-body">

                                                    <form
                                                        method="POST"
                                                        action="{{ route('protocolos.prostata.evolucao', $acompanhamento) }}"
                                                        class="formNovaEvolucao"
                                                    >
                                                        @csrf

                                                        <div class="form-group mb-3">

                                                            <label for="evolucao_{{ $acompanhamento->id }}">
                                                                Evolução
                                                                <span class="text-danger">*</span>
                                                            </label>

                                                            <textarea
                                                                id="evolucao_{{ $acompanhamento->id }}"
                                                                name="evolucao"
                                                                class="form-control"
                                                                rows="5"
                                                                maxlength="5000"
                                                                required
                                                                placeholder="Digite a evolução do paciente..."
                                                            ></textarea>

                                                            <small class="form-text text-muted">
                                                                Registre aqui as informações referentes à reavaliação do paciente.
                                                                Máximo de 5.000 caracteres.
                                                            </small>

                                                        </div>

                                                        <div class="text-right">

                                                            <button
                                                                type="submit"
                                                                class="btn btn-success"
                                                            >
                                                                <i class="fas fa-save mr-1"></i>
                                                                Salvar evolução
                                                            </button>

                                                        </div>

                                                    </form>

                                                </div>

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

                                        </div>

                                    </div>
                                </div>
                            </div>


            @endforeach

        </div>
    </div>

@stop

@section('css')
<style>
    /* =========================================================
       PADRÃO VISUAL SIS20 — FILA DE REAVALIAÇÃO
       Visual moderno, compacto e responsivo.
       ========================================================= */

    .content-wrapper {
        background: #f8fafc !important;
    }

    .content-header {
        padding: 10px 15px 8px !important;
    }

    .sis20-page-header {
        width: 100%;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .sis20-page-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .sis20-title-icon {
        width: 46px;
        height: 46px;
        min-width: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #fffbeb;
        border: 1px solid #fde68a;
        color: #d97706;
        font-size: 19px;
    }

    .sis20-page-title h1 {
        margin: 0 !important;
        color: #172554 !important;
        font-size: 24px !important;
        font-weight: 700 !important;
        line-height: 1.2 !important;
    }

    .sis20-page-title p {
        margin: 3px 0 0 !important;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4 !important;
    }

    .sis20-page-actions {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }

    .sis20-page-actions .btn {
        min-height: 36px !important;
        padding: 7px 14px !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        font-weight: 700 !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    /* Card principal */
    .sis20-main-card {
        border: 1px solid #dbe4ee !important;
        border-top: 3px solid #f59e0b !important;
        border-radius: 10px !important;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .055) !important;
        margin-bottom: 12px;
    }

    .sis20-main-card-header {
        min-height: 56px;
        padding: 10px 15px !important;
        display: flex;
        align-items: center;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%) !important;
        border-bottom: 1px solid #e0e7ef !important;
    }

    .sis20-main-card-header .card-title {
        margin: 0 !important;
        color: #173b68 !important;
        font-size: 15px !important;
        font-weight: 700 !important;
        line-height: 1.25;
    }

    .sis20-main-card-header .card-title i {
        color: #d97706;
        font-size: 13px;
    }

    .sis20-card-subtitle {
        margin-top: 2px;
        color: #64748b;
        font-size: 11px;
        line-height: 1.35;
    }

    .sis20-main-card .card-body {
        padding: 14px 15px !important;
    }

    /* Aviso */
    .sis20-info-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        margin-bottom: 13px;
        padding: 11px 13px;
        border: 1px solid #fde68a;
        border-left: 3px solid #f59e0b;
        border-radius: 7px;
        background: #fffbeb;
        color: #475569;
        font-size: 12px;
        line-height: 1.5;
    }

    .sis20-alert-icon {
        color: #d97706;
        font-size: 14px;
        padding-top: 1px;
    }

    /* Tabela */
    #tabelaReavaliacao {
        margin-bottom: 0 !important;
        color: #334155 !important;
        font-size: 12.5px !important;
    }

    #tabelaReavaliacao thead th {
        padding: 8px 9px !important;
        background: #eef4f9 !important;
        color: #334155 !important;
        border-color: #dbe4ee !important;
        font-size: 11.5px !important;
        font-weight: 700 !important;
        line-height: 1.3;
        vertical-align: middle !important;
        white-space: nowrap;
    }

    #tabelaReavaliacao tbody td {
        padding: 8px 9px !important;
        border-color: #e0e7ef !important;
        vertical-align: middle !important;
        line-height: 1.4;
    }

    #tabelaReavaliacao tbody tr {
        transition: background-color .15s ease;
    }

    #tabelaReavaliacao tbody tr:hover {
        background: #f8fafc !important;
    }

    #tabelaReavaliacao tbody td:first-child {
        color: #1e293b;
        font-weight: 700;
    }

    /* Botões de ação */
    #tabelaReavaliacao .btn {
        min-height: 34px;
        padding: 6px 10px;
        border-radius: 6px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
    }

    #tabelaReavaliacao .btn i {
        font-size: 12px;
    }

    /* Evoluções */
    .evolucao-item {
        position: relative;
        background: #f8fafc !important;
        border: 1px solid #dbe4ee !important;
        border-radius: 8px !important;
        padding: 11px 13px !important;
        margin-bottom: 9px !important;
        transition: box-shadow .15s ease, border-color .15s ease;
    }

    .evolucao-item:hover {
        border-color: #cbd7e3 !important;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .06);
    }

    .evolucao-text {
        white-space: normal;
        word-break: break-word;
        color: #334155;
        font-size: 12px;
        line-height: 1.55;
    }

    /* Modais */
    .modal-content {
        border: 1px solid #dbe4ee;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 12px 35px rgba(15, 23, 42, .16);
    }

    .modal-header.bg-primary {
        padding: 11px 15px;
        background: linear-gradient(135deg, #0d6efd, #0b5ed7) !important;
        border-bottom: 0;
    }

    .modal-title {
        font-size: 15px;
        font-weight: 700;
    }

    .modal-body {
        padding: 14px;
        background: #f8fafc;
    }

    .modal-footer {
        padding: 10px 14px;
        background: #fff;
        border-top: 1px solid #e0e7ef;
    }

    .modal .card {
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        box-shadow: none;
        overflow: hidden;
    }

    .modal .card-header {
        min-height: 46px;
        padding: 9px 12px;
        background: #fff;
        border-bottom: 1px solid #e0e7ef;
    }

    .modal .card-title {
        font-size: 14px;
        font-weight: 700;
        color: #173b68;
    }

    .modal .card-body {
        padding: 12px;
    }

    .modal label {
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    .modal textarea.form-control {
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        font-size: 12px;
        min-height: 100px;
        box-shadow: none;
    }

    .modal textarea.form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .10);
    }

    /* DataTables */
    .dataTables_wrapper {
        color: #334155 !important;
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 10px !important;
        color: #64748b !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 34px !important;
        border: 1px solid #cbd7e3 !important;
        border-radius: 6px !important;
        font-size: 12px !important;
        box-shadow: none !important;
    }

    .dataTables_wrapper .dataTables_filter input {
        padding: 5px 9px !important;
        margin-left: 6px !important;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px !important;
        color: #64748b !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 8px !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 30px !important;
        height: 30px !important;
        padding: 5px 9px !important;
        margin-left: 3px !important;
        border-radius: 5px !important;
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
        background: #0d6efd !important;
        border-color: #0d6efd !important;
        color: #fff !important;
    }

    @media (max-width: 767.98px) {
        .content-header {
            padding-left: 10px !important;
            padding-right: 10px !important;
        }

        .sis20-page-header {
            flex-direction: column;
            align-items: stretch;
        }

        .sis20-page-title {
            align-items: flex-start;
        }

        .sis20-title-icon {
            width: 40px;
            height: 40px;
            min-width: 40px;
            font-size: 17px;
        }

        .sis20-page-title h1 {
            font-size: 21px !important;
        }

        .sis20-page-actions {
            width: 100%;
        }

        .sis20-page-actions .btn {
            width: 100%;
        }

        .sis20-main-card-header {
            min-height: 50px;
            padding: 10px 12px !important;
        }

        .sis20-main-card .card-body {
            padding: 12px !important;
        }

        #tabelaReavaliacao {
            font-size: 12px !important;
        }

        #tabelaReavaliacao thead th {
            font-size: 11px !important;
        }

        #tabelaReavaliacao .btn {
            width: 100%;
            margin-bottom: 5px !important;
        }

        .modal-dialog {
            margin: .5rem;
        }
    }
</style>
@stop

@section('js')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        $(function () {

            /*
             * DataTables
             */
            if ($.fn.DataTable) {

                $('#tabelaReavaliacao').DataTable({
                    responsive: true,
                    autoWidth: false,
                    pageLength: 10,
                    order: [[3, 'desc']],
                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }
                });

            }


            /*
             * Devolver para Regulação
             *
             * O botão chama diretamente esta função.
             * Não usamos submit delegado pelo jQuery para evitar que
             * DataTables/interações do modal interfiram no clique.
             */
            window.confirmarRetomadaReavaliacao = function (botao) {

                const form = botao.closest('form');

                if (!form) {
                    return;
                }

                const ehImuno = botao.textContent.indexOf('Retomar Acompanhamento') !== -1;

                const mensagem = ehImuno
                    ? 'O paciente será retirado da fila de reavaliação por Imuno-histoquímico e retornará para o Acompanhamento.'
                    : 'O paciente será retirado da fila de reavaliação e retornará para a fila da Regulação.';

                const titulo = ehImuno
                    ? 'Retomar Acompanhamento?'
                    : 'Devolver para Regulação?';

                const confirmacao = ehImuno
                    ? 'Sim, retomar'
                    : 'Sim, devolver';

                /* SweetAlert2, se estiver disponível no SIS20. */
                if (typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function') {

                    window.Swal.fire({
                        icon: 'question',
                        title: titulo,
                        text: mensagem,
                        showCancelButton: true,
                        confirmButtonText: confirmacao,
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: ehImuno ? '#28a745' : '#17a2b8',
                        cancelButtonColor: '#6c757d'
                    }).then(function (result) {

                        if (result.isConfirmed) {
                            form.submit();
                        }

                    });

                    return;
                }

            };

            /*
             * Limpa o campo de evolução quando o modal é fechado.
             * Evita que um texto digitado por engano fique no formulário
             * ao abrir novamente.
             */
            $('.modal').on('hidden.bs.modal', function () {

                $(this)
                    .find('textarea[name="evolucao"]')
                    .val('');

            });

        });
    </script>
@stop