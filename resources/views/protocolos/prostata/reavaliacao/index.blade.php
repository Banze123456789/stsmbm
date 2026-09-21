@extends('adminlte::page')

@section('title', 'Reavaliação - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-clock mr-2 text-warning"></i>
                Fila de Reavaliação
            </h1>
            <p class="text-muted mb-0">Protocolo de Próstata</p>
        </div>

        <div class="mt-3 mt-md-0">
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

    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-clock mr-2"></i>
                Pacientes aguardando reavaliação
            </h3>
        </div>

        <div class="card-body">
            <div class="alert alert-warning">
                <i class="fas fa-info-circle mr-1"></i>
                Os pacientes desta fila não aparecem no Acompanhamento nem no Relatório de Pacientes Inativos.
                Após a reavaliação, use <strong>Devolver para Regulação</strong> para que o paciente retorne à fila da Regulação.
            </div>

            <div class="table-responsive">
                <table id="tabelaReavaliacao" class="table table-bordered table-hover w-100">
                    <thead>
                        <tr>
                            <th>Paciente</th>
                            <th>CNS</th>
                            <th>Início do protocolo</th>
                            <th>Data da reavaliação</th>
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

                                    {{-- DEVOLVER PARA REGULAÇÃO --}}
                                    <form
                                        method="POST"
                                        action="{{ route('protocolos.prostata.reavaliacao.retomar', $acompanhamento) }}"
                                        class="formRetomarReavaliacao d-inline"
                                    >
                                        @csrf
                                        @method('PUT')

                                        <button
                                            type="button"
                                            class="btn btn-info btn-sm mb-1"
                                            onclick="confirmarDevolucaoRegulacao(this)"
                                        >
                                            <i class="fas fa-share-square mr-1"></i>
                                            Devolver para Regulação
                                        </button>
                                    </form>

                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">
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
        #tabelaReavaliacao td,
        #tabelaReavaliacao th {
            vertical-align: middle;
        }

        .evolucao-item {
            background-color: #f8f9fa;
        }

        .evolucao-item:last-child {
            margin-bottom: 0 !important;
        }

        .evolucao-text {
            white-space: normal;
            word-break: break-word;
            line-height: 1.6;
        }

        @media (max-width: 767.98px) {

            #tabelaReavaliacao {
                font-size: 0.9rem;
            }

            #tabelaReavaliacao .btn {
                white-space: nowrap;
            }

            .modal-dialog {
                margin: 0.5rem;
            }
        }
    </style>
@stop
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@section('js')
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
            window.confirmarDevolucaoRegulacao = function (botao) {

                const form = botao.closest('form');

                if (!form) {
                    return;
                }

                const mensagem =
                    'O paciente será retirado da fila de reavaliação e retornará para a fila da Regulação.';

                /* SweetAlert2, se estiver disponível no SIS20. */
                if (typeof window.Swal !== 'undefined' && typeof window.Swal.fire === 'function') {

                    window.Swal.fire({
                        icon: 'question',
                        title: 'Devolver para Regulação?',
                        text: mensagem,
                        showCancelButton: true,
                        confirmButtonText: 'Sim, devolver',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#17a2b8',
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