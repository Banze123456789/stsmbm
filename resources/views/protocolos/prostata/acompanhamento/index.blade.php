@extends('adminlte::page')

@section('title', 'Protocolo de Próstata')

@section('content_header')

    <div class="page-header-protocolo">

        <div class="page-title-protocolo">

            <div class="title-icon">
                <i class="fas fa-user-md"></i>
            </div>

            <div>
                <h1>Protocolo de Próstata</h1>
                <p>Acompanhamento dos pacientes inseridos no protocolo</p>
            </div>

        </div>

        <div class="protocolo-header-actions">

            <a href="{{ route('protocolos.prostata.create') }}"
               class="btn btn-primary">

                <i class="fas fa-user-plus mr-1"></i>
                Novo Paciente

            </a>

            <a href="{{ route('protocolos.prostata.relatorio.tempo.medio') }}"
               class="btn btn-info">

                <i class="fas fa-chart-line mr-1"></i>
                Tempo Médio

            </a>

            <a href="{{ route('protocolos.prostata.acompanhamento.excel') }}"
               class="btn btn-success">

                <i class="fas fa-file-excel mr-1"></i>
                Exportar Excel

            </a>

        </div>

    </div>

@stop


@section('content')

    @if(session('alta_encerrada'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Alta realizada',
                        text: 'O paciente recebeu alta e o acompanhamento foi encerrado.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#007bff'
                    });
                }
            });
        </script>
    @endif

    {{-- INDICADORES --}}
    <div class="row protocolo-indicadores">

        {{-- TOTAL --}}
        <div class="col-12 col-sm-6 col-lg-3">

            <div class="small-box bg-primary protocolo-metric">

                <div class="inner">

                    <h3>{{ $totalPacientes }}</h3>

                    <p>Pacientes em acompanhamento</p>

                </div>

                <div class="icon">
                    <i class="fas fa-users"></i>
                </div>

            </div>

        </div>


        {{-- AGUARDANDO BIÓPSIA --}}
        <div class="col-12 col-sm-6 col-lg-3">

            <div class="small-box bg-info protocolo-metric">

                <div class="inner">

                    <h3>{{ $aguardandoBiopsia }}</h3>

                    <p>Aguardando biópsia</p>

                </div>

                <div class="icon">
                    <i class="fas fa-calendar-alt"></i>
                </div>

            </div>

        </div>


        {{-- BIÓPSIAS AGENDADAS --}}
        <div class="col-12 col-sm-6 col-lg-3">

            <div class="small-box bg-success protocolo-metric">

                <div class="inner">

                    <h3>{{ $biopsiasAgendadas }}</h3>

                    <p>Biópsias agendadas</p>

                </div>

                <div class="icon">
                    <i class="fas fa-calendar-check"></i>
                </div>

            </div>

        </div>


        {{-- AGUARDANDO RESULTADO --}}
        <div class="col-12 col-sm-6 col-lg-3">

            <div class="small-box bg-warning protocolo-metric">

                <div class="inner">

                    <h3>{{ $aguardandoResultado }}</h3>

                    <p>Aguardando resultado</p>

                </div>

                <div class="icon">
                    <i class="fas fa-file-medical"></i>
                </div>

            </div>

        </div>

    </div>


    {{-- MENSAGENS --}}
    @if(session('success'))

        <div class="alert alert-success">

            <i class="fas fa-check-circle mr-1"></i>

            {{ session('success') }}

        </div>

    @endif


    @if(session('error'))

        <div class="alert alert-danger">

            <i class="fas fa-exclamation-circle mr-1"></i>

            {{ session('error') }}

        </div>

    @endif


    {{-- LISTAGEM --}}
    <div class="card card-primary card-outline protocolo-list-card">

        <div class="card-header">

            <div class="protocolo-list-title">

                <div class="list-icon">
                    <i class="fas fa-list"></i>
                </div>

                <div>
                    <h3 class="card-title">
                        Pacientes do Protocolo
                    </h3>
                    <small>Lista de pacientes inseridos no protocolo</small>
                </div>

            </div>

        </div>


        <div class="card-body">

            @if($acompanhamentos->count())

                <div class="table-responsive">

                    <table id="tabelaProtocoloProstata"
                           class="table table-bordered table-striped table-hover w-100">

                        <thead>

                            <tr>

                                <th>Paciente</th>

                                <th>Cartão SUS / CPF</th>

                                <th>Data de Inserção</th>
                                <th>Dias em tratamento</th>

                                <th>Anticoagulante</th>

                                <th>Biópsia</th>

                                <th>Status</th>

                                <th class="text-center">Ação</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($acompanhamentos as $acompanhamento)

                                @php

                                    $paciente = $acompanhamento->paciente;

                                    $nomePaciente = $paciente->paciente
                                        ?? $paciente->nome
                                        ?? 'Paciente não informado';

                                    /*
                                     * A data da biópsia é cadastrada pela Regulação
                                     * na tabela protocolo_prostata_biopsias, no campo
                                     * data_agendamento.
                                     */
                                    $biopsiaAtual = $acompanhamento->biopsias
                                        ->sortByDesc('id')
                                        ->first();

                                    $dataBiopsia = $biopsiaAtual?->data_agendamento
                                        ?? null;

                                    /*
                                     * Situação da biópsia.
                                     *
                                     * A data continua sendo a data agendada.
                                     * O texto abaixo muda conforme a biópsia
                                     * já tenha sido realizada ou não.
                                     */
                                    if ($biopsiaAtual?->realizou_biopsia === true) {
                                        $situacaoBiopsia = 'Biópsia realizada';
                                        $classeBiopsia = 'text-primary';
                                    } elseif ($biopsiaAtual?->realizou_biopsia === false) {
                                        $situacaoBiopsia = 'Biópsia não realizada';
                                        $classeBiopsia = 'text-danger';
                                    } else {
                                        $situacaoBiopsia = 'Biópsia agendada';
                                        $classeBiopsia = 'text-success';
                                    }

                                    $status = $acompanhamento->status
                                        ?? $acompanhamento->status_nome
                                        ?? 'Em acompanhamento';

                                    /*
                                     * Com a data da biópsia cadastrada, a Enfermagem
                                     * está liberada para realizar o acompanhamento.
                                     */
                                    $podeAcompanhar = !empty($dataBiopsia);

                                

                                    $dataInicio = $acompanhamento->data_inicio
                                        ? \Carbon\Carbon::parse($acompanhamento->data_inicio)
                                        : null;

                                    $diasEmTratamento = $dataInicio
                                        ? $dataInicio->copy()->startOfDay()->diffInDays(now()->startOfDay())
                                        : null;

                                    $evolucoes = $acompanhamento->evolucoes
                                        ->sortByDesc('id');

@endphp


                                <tr>

                                    {{-- PACIENTE --}}
                                    <td>

                                        <strong>
                                            {{ $nomePaciente }}
                                        </strong>

                                        @if(
                                            isset($paciente->datanascimento) ||
                                            isset($paciente->data_nascimento)
                                        )

                                            <br>

                                            <small class="text-muted">

                                                <i class="fas fa-birthday-cake mr-1"></i>

                                                {{
                                                    \Carbon\Carbon::parse(
                                                        $paciente->datanascimento
                                                        ?? $paciente->data_nascimento
                                                    )->format('d/m/Y')
                                                }}

                                            </small>

                                        @endif

                                    </td>


                                    {{-- CARTÃO SUS / CPF --}}
                                    <td>

                                        @php
                                            $cns = $paciente->cartaosus
                                                ?? $paciente->cartao_sus
                                                ?? $paciente->cns
                                                ?? '-';

                                            $cpf = $paciente->cpf
                                                ?? '-';
                                        @endphp

                                        <strong>{{ $cns }}</strong>

                                        @if($cpf !== '-')
                                            <br>
                                            <small class="text-muted">
                                                CPF: {{ $cpf }}
                                            </small>
                                        @endif

                                    </td>


                                    {{-- DATA INSERÇÃO --}}
                                    <td>

                                        @if($acompanhamento->data_inicio)

                                            {{ \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y H:i') }}

                                        @else

                                            -

                                        @endif

                                    </td>


                                                                        {{-- DIAS EM TRATAMENTO --}}
                                    <td class="text-center">
                                        @if(!is_null($diasEmTratamento))
                                            <span class="badge badge-info">
                                                {{ $diasEmTratamento }}
                                                {{ $diasEmTratamento == 1 ? 'dia' : 'dias' }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>


{{-- ANTICOAGULANTE --}}
                                    <td>

                                        @if($acompanhamento->usa_anticoagulante)

                                            <span class="badge badge-danger">

                                                <i class="fas fa-exclamation-triangle mr-1"></i>

                                                Sim

                                            </span>

                                            @if(!empty($acompanhamento->anticoagulante))

                                                <br>

                                                <strong class="text-danger">

                                                    {{ $acompanhamento->anticoagulante }}

                                                </strong>

                                            @endif

                                            @if(!empty($acompanhamento->observacao_anticoagulante))

                                                <br>

                                                <small class="text-muted">

                                                    {{ $acompanhamento->observacao_anticoagulante }}

                                                </small>

                                            @endif

                                        @else

                                            <span class="badge badge-success">

                                                <i class="fas fa-check mr-1"></i>

                                                Não

                                            </span>

                                        @endif

                                    </td>


                                    {{-- BIÓPSIA --}}
                                    <td>

                                        @if($dataBiopsia)

                                            <span class="badge badge-success">

                                                <i class="fas fa-calendar-check mr-1"></i>

                                                {{ \Carbon\Carbon::parse($dataBiopsia)->format('d/m/Y H:i') }}

                                            </span>

                                            <br>

                                            <small class="{{ $classeBiopsia }}">

                                                {{ $situacaoBiopsia }}

                                            </small>

                                        @else

                                            <span class="badge badge-secondary">

                                                <i class="fas fa-calendar-times mr-1"></i>

                                                Não agendada

                                            </span>

                                            <br>

                                            <small class="text-muted">

                                                Aguardando Regulação

                                            </small>

                                        @endif

                                    </td>


                                    {{-- STATUS --}}
                                    <td>

                                        <span class="badge badge-info">

                                            {{ $status }}

                                        </span>

                                    </td>


                                    {{-- AÇÃO --}}
                                    <td class="text-center">

                                        <button type="button"
                                                class="btn btn-sm btn-info mr-1 mb-1"
                                                data-toggle="modal"
                                                data-target="#modalEvolucoes{{ $acompanhamento->id }}">
                                            <i class="fas fa-notes-medical mr-1"></i>
                                            Evoluções
                                        </button>

                                        @if($podeAcompanhar)

                                            <a href="{{ route(
                                                'protocolos.prostata.acompanhar',
                                                $acompanhamento->id
                                            ) }}"
                                               class="btn btn-sm btn-primary">

                                                <i class="fas fa-clipboard-list mr-1"></i>

                                                Acompanhar

                                            </a>

                                        @else

                                            <button type="button"
                                                    class="btn btn-sm btn-secondary"
                                                    disabled
                                                    title="Aguardando cadastro da data da biópsia pela Regulação">

                                                <i class="fas fa-lock mr-1"></i>

                                                Aguardando biópsia

                                            </button>

                                        @endif

                                    </td>

                                </tr>

                                {{-- MODAL DE EVOLUÇÕES --}}
                                <div class="modal fade"
                                     id="modalEvolucoes{{ $acompanhamento->id }}"
                                     tabindex="-1"
                                     role="dialog"
                                     aria-hidden="true">
                                    <div class="modal-dialog modal-lg modal-dialog-scrollable" role="document">
                                        <div class="modal-content">

                                            <div class="modal-header bg-info">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-notes-medical mr-2"></i>
                                                    Evoluções do Paciente
                                                </h5>
                                                <button type="button" class="close text-white"
                                                        data-dismiss="modal" aria-label="Fechar">
                                                    <span aria-hidden="true">&times;</span>
                                                </button>
                                            </div>

                                            <div class="modal-body">
                                                <div class="alert alert-light border">
                                                    <strong>{{ $nomePaciente }}</strong>

                                                    <div class="small text-muted mt-1">
                                                        Início do protocolo:
                                                        {{ $dataInicio ? $dataInicio->format('d/m/Y') : '-' }}

                                                        @if(!is_null($diasEmTratamento))
                                                            &nbsp;|&nbsp;
                                                            {{ $diasEmTratamento }}
                                                            {{ $diasEmTratamento == 1 ? 'dia' : 'dias' }}
                                                            em tratamento
                                                        @endif
                                                    </div>
                                                </div>

                                                @if($evolucoes->count())
                                                    @foreach($evolucoes as $evolucao)
                                                        <div class="border rounded p-3 mb-3 evolucao-item">
                                                            <div class="d-flex flex-column flex-md-row justify-content-between">

                                                                <div>
                                                                    <strong>
                                                                        <i class="fas fa-user-md text-info mr-1"></i>
                                                                        {{ $evolucao->profissional?->nome ?? 'Profissional não informado' }}
                                                                    </strong>

                                                                    @if($evolucao->profissional?->especialidade)
                                                                        <div class="small text-muted">
                                                                            {{ $evolucao->profissional->especialidade }}
                                                                        </div>
                                                                    @endif
                                                                </div>

                                                                <div class="small text-muted mt-2 mt-md-0">
                                                                    <i class="far fa-clock mr-1"></i>
                                                                    {{ $evolucao->created_at
                                                                        ? $evolucao->created_at->format('d/m/Y H:i')
                                                                        : '-' }}
                                                                </div>

                                                            </div>

                                                            <div class="mt-3">
                                                                {!! nl2br(e($evolucao->evolucao)) !!}
                                                            </div>
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <div class="text-center text-muted py-5">
                                                        <i class="fas fa-notes-medical fa-2x mb-2"></i>
                                                        <div>Nenhuma evolução registrada para este paciente.</div>
                                                    </div>
                                                @endif
                                            </div>

                                            {{-- INSERIR NOVA EVOLUÇÃO --}}
                                            <div class="collapse mt-4"
                                                 id="formNovaEvolucao{{ $acompanhamento->id }}">
                                                <div class="card card-outline card-primary mb-0">
                                                    <div class="card-header">
                                                        <h6 class="card-title mb-0">
                                                            <i class="fas fa-pen mr-1"></i>
                                                            Nova Evolução
                                                        </h6>
                                                    </div>

                                                    <form method="POST"
                                                          action="{{ route('protocolos.prostata.evolucao', $acompanhamento) }}">
                                                        @csrf
                                                        <input type="hidden"
                                                               name="id_colab"
                                                               value="{{ auth()->user()?->id_colab }}">

                                                        <div class="card-body">
                                                            <div class="alert alert-light border small mb-3">
                                                                <i class="fas fa-info-circle mr-1 text-info"></i>
                                                                A evolução será registrada automaticamente em nome do
                                                                profissional vinculado ao usuário logado.
                                                            </div>

                                                            <div class="form-group mb-0">
                                                                <label for="evolucao{{ $acompanhamento->id }}">
                                                                    Evolução <span class="text-danger">*</span>
                                                                </label>

                                                                <textarea
                                                                    id="evolucao{{ $acompanhamento->id }}"
                                                                    name="evolucao"
                                                                    class="form-control"
                                                                    rows="5"
                                                                    required
                                                                    maxlength="5000"
                                                                    placeholder="Digite a evolução do paciente...">{{ old('evolucao') }}</textarea>
                                                            </div>
                                                        </div>

                                                        <div class="card-footer d-flex justify-content-end">
                                                            <button type="button"
                                                                    class="btn btn-secondary mr-2"
                                                                    data-toggle="collapse"
                                                                    data-target="#formNovaEvolucao{{ $acompanhamento->id }}">
                                                                <i class="fas fa-times mr-1"></i>
                                                                Cancelar
                                                            </button>

                                                            <button type="submit" class="btn btn-primary">
                                                                <i class="fas fa-save mr-1"></i>
                                                                Salvar Evolução
                                                            </button>
                                                        </div>
                                                    </form>
                                                </div>
                                            </div>

                                            <div class="modal-footer">
                                                <button type="button"
                                                        class="btn btn-primary"
                                                        data-toggle="collapse"
                                                        data-target="#formNovaEvolucao{{ $acompanhamento->id }}"
                                                        aria-expanded="false"
                                                        aria-controls="formNovaEvolucao{{ $acompanhamento->id }}">
                                                    <i class="fas fa-plus mr-1"></i>
                                                    Inserir Evolução
                                                </button>

                                                <button type="button" class="btn btn-secondary" data-dismiss="modal">
                                                    <i class="fas fa-times mr-1"></i>
                                                    Fechar
                                                </button>
                                            </div>

                                        </div>
                                    </div>
                                </div>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center py-5">

                    <div class="mb-3">

                        <span class="d-inline-flex align-items-center justify-content-center bg-light rounded-circle"
                              style="width: 72px; height: 72px;">

                            <i class="fas fa-users fa-2x text-muted"></i>

                        </span>

                    </div>

                    <h4 class="text-muted">

                        Nenhum paciente cadastrado

                    </h4>

                    <p class="text-muted mb-0">

                        Ainda não existem pacientes ativos no Protocolo de Próstata.

                    </p>

                </div>

            @endif

        </div>

    </div>

@stop


@section('css')

<style>

.content-wrapper {
    background: #f4f6f9 !important;
}

.content-header {
    padding-bottom: 8px !important;
}

/* Cabeçalho */
.page-header-protocolo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    margin-bottom: 14px;
}

.page-title-protocolo {
    display: flex;
    align-items: center;
    gap: 13px;
}

.page-title-protocolo .title-icon {
    width: 48px;
    height: 48px;
    border-radius: 10px;
    background: #eaf3ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.page-title-protocolo h1 {
    margin: 0;
    color: #172b4d;
    font-size: 28px;
    font-weight: 700;
    line-height: 1.15;
}

.page-title-protocolo p {
    margin: 5px 0 0;
    color: #6c7a89;
    font-size: 13px;
}

.protocolo-header-actions {
    display: flex;
    align-items: center;
    gap: 7px;
}

.protocolo-header-actions .btn {
    height: 36px;
    padding: 8px 15px;
    border-radius: 5px;
    font-size: 12px;
    font-weight: 600;
}

/* Indicadores */
.protocolo-indicadores {
    margin-left: -6px;
    margin-right: -6px;
}

.protocolo-indicadores > [class*="col-"] {
    padding-left: 6px;
    padding-right: 6px;
}

.protocolo-metric {
    min-height: 104px;
    margin-bottom: 12px;
    border-radius: 7px !important;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,.07);
}

.protocolo-metric .inner {
    padding: 16px 15px;
}

.protocolo-metric h3 {
    margin: 0 0 7px;
    font-size: 29px;
    font-weight: 700;
    line-height: 1;
}

.protocolo-metric p {
    max-width: 72%;
    margin: 0;
    font-size: 12px;
    font-weight: 600;
    line-height: 1.3;
}

.protocolo-metric .icon {
    top: 14px !important;
    right: 14px !important;
    opacity: .18;
}

.protocolo-metric .icon i {
    font-size: 57px !important;
}

/* Card da listagem */
.protocolo-list-card {
    margin-bottom: 12px;
    border-radius: 7px !important;
    border-top: 2px solid #007bff !important;
    box-shadow: 0 2px 8px rgba(0,0,0,.07);
    overflow: hidden;
}

.protocolo-list-card .card-header {
    min-height: 52px;
    display: flex;
    align-items: center;
    padding: 11px 15px;
    background: #fff;
    border-bottom: 1px solid #e4e8ec;
}

.protocolo-list-title {
    display: flex;
    align-items: center;
    gap: 10px;
}

.protocolo-list-title .list-icon {
    width: 34px;
    height: 34px;
    border-radius: 7px;
    background: #eaf3ff;
    color: #007bff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
}

.protocolo-list-title .card-title {
    display: block;
    margin: 0;
    color: #172b4d;
    font-size: 16px;
    font-weight: 700;
}

.protocolo-list-title small {
    display: block;
    margin-top: 2px;
    color: #8a94a6;
    font-size: 11px;
}

.protocolo-list-card .card-body {
    padding: 0 !important;
}

/* Tabela */
#tabelaProtocoloProstata {
    margin: 0 !important;
    border: 0 !important;
    color: #243b53;
    font-size: 12px;
}

#tabelaProtocoloProstata thead th {
    background: #f7f9fb !important;
    color: #243b53;
    border-top: 0 !important;
    border-bottom: 1px solid #dce2e8 !important;
    border-left: 1px solid #e2e7ec !important;
    padding: 11px 10px;
    font-size: 11px;
    font-weight: 700;
    vertical-align: middle;
    white-space: nowrap;
}

#tabelaProtocoloProstata thead th:first-child {
    border-left: 0 !important;
}

#tabelaProtocoloProstata tbody td {
    padding: 11px 10px;
    border-color: #e1e6eb !important;
    vertical-align: middle;
}

#tabelaProtocoloProstata tbody tr:hover {
    background: #f8fbff !important;
}

#tabelaProtocoloProstata tbody tr:nth-of-type(even) {
    background-color: #fbfcfd;
}

#tabelaProtocoloProstata .badge {
    border-radius: 4px;
    padding: 5px 7px;
    font-size: 10px;
    font-weight: 700;
    line-height: 1.2;
}

/* Paciente */
#tabelaProtocoloProstata tbody td:first-child strong {
    display: block;
    color: #172b4d;
    font-size: 12px;
    line-height: 1.35;
}

#tabelaProtocoloProstata tbody td:first-child small {
    display: block;
    margin-top: 5px;
    font-size: 10px;
}

/* Ações */
#tabelaProtocoloProstata tbody td:last-child {
    min-width: 175px;
    text-align: center;
    white-space: nowrap;
}

#tabelaProtocoloProstata tbody td:last-child .btn {
    min-height: 31px;
    margin: 2px;
    padding: 6px 9px;
    border-radius: 4px;
    font-size: 10px;
    font-weight: 600;
}

/* DataTables */
.dataTables_wrapper {
    padding: 0 !important;
}

.dataTables_wrapper .row:first-child {
    margin: 0;
    padding: 13px 14px 10px;
    align-items: center;
}

.dataTables_wrapper .row:last-child {
    margin: 0;
    padding: 10px 14px 13px;
    align-items: center;
}

.dataTables_length label,
.dataTables_filter label {
    margin-bottom: 0;
    color: #52606d;
    font-size: 12px;
}

.dataTables_length select {
    height: 32px;
    min-width: 58px;
    margin: 0 5px;
    border: 1px solid #cbd2d9;
    border-radius: 4px;
    font-size: 11px;
}

.dataTables_filter input {
    height: 34px;
    min-width: 210px;
    margin-left: 7px !important;
    border: 1px solid #cbd2d9;
    border-radius: 5px;
    padding: 6px 10px;
    font-size: 12px;
}

.dataTables_paginate .paginate_button {
    margin: 0 1px;
    border-radius: 4px !important;
    font-size: 11px !important;
}

.dataTables_paginate .paginate_button.current {
    background: #007bff !important;
    border-color: #007bff !important;
    color: #fff !important;
}

/* Modal */
.modal-content {
    border: 0;
    border-radius: 7px;
    overflow: hidden;
}

.evolucao-item {
    border-color: #e1e6eb !important;
    background: #fbfcfd;
}

/* Responsivo */
@media (max-width: 991.98px) {
    .page-title-protocolo h1 {
        font-size: 24px;
    }

    .protocolo-metric {
        min-height: 98px;
    }

    .protocolo-metric h3 {
        font-size: 26px;
    }
}

@media (max-width: 767.98px) {
    .page-header-protocolo {
        align-items: flex-start;
        flex-direction: column;
        gap: 11px;
    }

    .page-title-protocolo {
        width: 100%;
    }

    .page-title-protocolo h1 {
        font-size: 22px;
    }

    .page-title-protocolo p {
        font-size: 11px;
    }

    .protocolo-header-actions {
        width: 100%;
    }

    .protocolo-header-actions .btn {
        flex: 1;
    }

    .protocolo-list-card .card-header {
        padding: 10px 12px;
    }

    .protocolo-list-title small {
        display: none;
    }

    #tabelaProtocoloProstata {
        min-width: 1040px;
    }

    .dataTables_filter input {
        min-width: 160px;
    }
}

@media (max-width: 575.98px) {
    .page-title-protocolo .title-icon {
        width: 40px;
        height: 40px;
        font-size: 18px;
    }

    .page-title-protocolo h1 {
        font-size: 20px;
    }

    .protocolo-header-actions {
        flex-direction: column;
    }

    .protocolo-header-actions .btn {
        width: 100%;
    }

    .protocolo-metric {
        min-height: 92px;
    }

    .protocolo-metric .inner {
        padding: 14px;
    }

    .protocolo-metric h3 {
        font-size: 24px;
    }

    .protocolo-metric .icon i {
        font-size: 48px !important;
    }

    .dataTables_filter {
        margin-top: 8px;
    }

    .dataTables_filter input {
        width: 100%;
        min-width: 0;
        margin-left: 0 !important;
    }
}

</style>

@stop

@section('js')

    <script>

        $(document).ready(function () {

            if ($('#tabelaProtocoloProstata').length) {

                $('#tabelaProtocoloProstata').DataTable({

                    responsive: true,

                    autoWidth: false,

                    pageLength: 10,

                    order: [[2, 'asc']],

                    language: {
                        url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'
                    }

                });

            }

        });

    </script>

@stop