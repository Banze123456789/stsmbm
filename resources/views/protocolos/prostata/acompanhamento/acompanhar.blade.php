@extends('adminlte::page')

@section('title', 'Acompanhamento - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-nurse mr-2"></i>
                Acompanhamento de Enfermagem
            </h1>
            <p class="text-muted mb-0">
                Protocolo de Próstata
            </p>
        </div>

        <div class="mt-3 mt-md-0">
            <a href="{{ route('protocolos.prostata.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

    @php
        $paciente = $acompanhamento->paciente;

        $nomePaciente = $paciente->paciente
            ?? $paciente->nome
            ?? 'Paciente não informado';

        $cns = $paciente->cartaosus
            ?? $paciente->cns
            ?? '-';

        $dataNascimento = $paciente->datanascimento
            ?? $paciente->data_nascimento
            ?? null;

        $biopsiaAtual = $acompanhamento->biopsias
            ->sortByDesc('id')
            ->first();

        $dataBiopsia = $biopsiaAtual?->data_agendamento;
        $dataRetiradaGuia = $biopsiaAtual?->data_retirada_guia;

        // A realização da biópsia pertence ao registro da biópsia.
        // Usamos esse valor como fonte para reconstruir corretamente o
        // ponto atual do fluxo após cada salvamento.
        $realizouBiopsiaAtual = $biopsiaAtual?->realizou_biopsia;

        // O resultado da biópsia deve ser posterior à data agendada.
        $dataMinimaResultadoBiopsia = $dataBiopsia
            ? \Carbon\Carbon::parse($dataBiopsia)->startOfDay()->addDay()->format('Y-m-d')
            : null;

        $usaAnticoagulante = (bool) ($acompanhamento->usa_anticoagulante ?? false);
        $anticoagulante = $acompanhamento->anticoagulante ?? null;
        $observacaoAnticoagulante = $acompanhamento->observacao_anticoagulante ?? null;

        $contatos = $acompanhamento->contatosRegulacao
            ->sortByDesc('id');

        $tiposContato = [
            'ligacao' => 'Ligação',
            'asas' => 'ASAS',
            'sms' => 'SMS',
            'e_saude' => 'E-Saúde',
            'agenda_facil' => 'Agenda Fácil',
            'assistencia_social' => 'Assistência Social',
        ];

        $statusContato = [
            'confirmado' => 'Confirmado',
            'cancelado' => 'Cancelado',
            'nao_respondeu' => 'Não respondeu',
        ];

        $motivosNaoRealizacao = [
            'obito' => 'Óbito',
            'recusa_tratamento' => 'Recusa do tratamento',
            'sem_condicoes_clinicas' => 'Sem condições clínicas',
            'acompanhamento_outro_servico' => 'Acompanhamento em outro serviço',
            'nao_compareceu' => 'Não compareceu',
        ];
    @endphp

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

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Verifique os dados informados.
            </strong>

            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- IDENTIFICAÇÃO DO PACIENTE --}}
    <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user mr-1"></i>
                Identificação do Paciente
            </h3>

            <div class="card-tools">
                <span class="badge badge-info">
                    Em acompanhamento
                </span>
            </div>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-12 col-md-6 col-lg-4">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-primary">
                            <i class="fas fa-user"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Paciente</span>
                            <span class="info-box-number text-wrap">
                                {{ $nomePaciente }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-info">
                            <i class="fas fa-id-card"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Cartão SUS</span>
                            <span class="info-box-number text-wrap">
                                {{ $cns }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-dark">
                            <i class="fas fa-id-card-alt"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">CPF</span>
                            <span class="info-box-number text-wrap">
                                {{ $paciente->cpf ?? '-' }}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-secondary">
                            <i class="fas fa-birthday-cake"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Nascimento</span>
                            <span class="info-box-number">
                                @if($dataNascimento)
                                    {{ \Carbon\Carbon::parse($dataNascimento)->format('d/m/Y') }}
                                @else
                                    -
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <div class="col-12 col-md-6 col-lg-2">
                    <div class="info-box bg-light">
                        <span class="info-box-icon bg-success">
                            <i class="fas fa-calendar-plus"></i>
                        </span>

                        <div class="info-box-content">
                            <span class="info-box-text">Início</span>
                            <span class="info-box-number">
                                {{ $acompanhamento->data_inicio
                                    ? \Carbon\Carbon::parse($acompanhamento->data_inicio)->format('d/m/Y')
                                    : '-' }}
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            {{-- ANTICOAGULANTE --}}
            <div class="mt-2">
                @if($usaAnticoagulante)
                    <div class="alert alert-danger mb-0">
                        <div class="d-flex flex-column flex-md-row align-items-md-center">
                            <div class="mr-md-4 mb-2 mb-md-0">
                                <strong>
                                    <i class="fas fa-exclamation-triangle mr-1"></i>
                                    PACIENTE USA ANTICOAGULANTE
                                </strong>
                            </div>

                            <div class="mr-md-4 mb-2 mb-md-0">
                                <strong>Medicamento:</strong>
                                {{ $anticoagulante ?: 'Não informado' }}
                            </div>

                            @if($observacaoAnticoagulante)
                                <div>
                                    <strong>Observação:</strong>
                                    {{ $observacaoAnticoagulante }}
                                </div>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-success mb-0">
                        <i class="fas fa-check-circle mr-1"></i>
                        <strong>Paciente não faz uso de anticoagulante.</strong>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- SITUAÇÃO DA BIÓPSIA --}}
    <div class="card card-success card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-calendar-check mr-1"></i>
                Situação da Biópsia
            </h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-12 col-md-4">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            Data agendada
                        </div>

                        @if($dataBiopsia)
                            <div class="h5 mb-0 text-success">
                                <i class="fas fa-calendar-check mr-1"></i>
                                {{ \Carbon\Carbon::parse($dataBiopsia)->format('d/m/Y H:i') }}
                            </div>
                        @else
                            <div class="h5 mb-0 text-warning">
                                <i class="fas fa-clock mr-1"></i>
                                Não agendada
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-4 mt-3 mt-md-0">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            Retirada da guia
                        </div>

                        @if($dataRetiradaGuia)
                            <div class="h5 mb-0 text-success">
                                <i class="fas fa-file-medical mr-1"></i>
                                {{ \Carbon\Carbon::parse($dataRetiradaGuia)->format('d/m/Y H:i') }}
                            </div>
                        @else
                            <div class="h5 mb-0 text-warning">
                                <i class="fas fa-hourglass-half mr-1"></i>
                                Não informada
                            </div>
                        @endif
                    </div>
                </div>

                <div class="col-12 col-md-4 mt-3 mt-md-0">
                    <div class="border rounded p-3 h-100">
                        <div class="text-muted small mb-1">
                            Situação
                        </div>

                        @if($dataBiopsia && !$dataRetiradaGuia)
                            <span class="badge badge-success badge-lg p-2">
                                <i class="fas fa-check-circle mr-1"></i>
                                Liberado para acompanhamento
                            </span>
                        @elseif($dataRetiradaGuia)
                            <span class="badge badge-info badge-lg p-2">
                                <i class="fas fa-file-medical mr-1"></i>
                                Guia retirada
                            </span>
                        @else
                            <span class="badge badge-warning badge-lg p-2">
                                <i class="fas fa-clock mr-1"></i>
                                Aguardando biópsia
                            </span>
                        @endif
                    </div>
                </div>

            </div>

        </div>
    </div>

    {{-- HISTÓRICO DA REGULAÇÃO --}}
    <div class="card card-info card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-phone-alt mr-1"></i>
                Histórico da Regulação
            </h3>

            <div class="card-tools">
                <span class="badge badge-info">
                    {{ $contatos->count() }} registro(s)
                </span>
            </div>
        </div>

        <div class="card-body p-0">
            @if($contatos->count())

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover mb-0">
                        <thead>
                            <tr>
                                <th>Data</th>
                                <th>Contato</th>
                                <th>Detalhe</th>
                                <th>Status</th>
                                <th>Confirmado por</th>
                                <th>Observação</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($contatos as $contato)
                                <tr>
                                    <td class="text-nowrap">
                                        {{ $contato->created_at
                                            ? \Carbon\Carbon::parse($contato->created_at)->format('d/m/Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>
                                        {{ $tiposContato[$contato->tipo_contato] ?? $contato->tipo_contato ?? '-' }}
                                    </td>

                                    <td>
                                        {{ $contato->detalhe_contato ?: '-' }}
                                    </td>

                                    <td>
                                        @if($contato->status_contato === 'confirmado')
                                            <span class="badge badge-success">
                                                <i class="fas fa-check mr-1"></i>
                                                {{ $statusContato['confirmado'] }}
                                            </span>
                                        @elseif($contato->status_contato === 'cancelado')
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times mr-1"></i>
                                                {{ $statusContato['cancelado'] }}
                                            </span>
                                        @else
                                            <span class="badge badge-warning">
                                                <i class="fas fa-question mr-1"></i>
                                                {{ $statusContato['nao_respondeu'] ?? 'Não respondeu' }}
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        {{ $contato->confirmado_por ?: '-' }}
                                    </td>

                                    <td>
                                        {{ $contato->observacao ?: '-' }}
                                    </td>
                                </tr>
                            @endforeach

                            @if($biopsiaAtual && !empty($biopsiaAtual->observacao))
                                <tr>
                                    <td class="text-nowrap">
                                        {{ $biopsiaAtual->created_at
                                            ? \Carbon\Carbon::parse($biopsiaAtual->created_at)->format('d/m/Y H:i')
                                            : '-' }}
                                    </td>

                                    <td>
                                        <span class="badge badge-primary">
                                            <i class="fas fa-calendar-check mr-1"></i>
                                            Biópsia
                                        </span>
                                    </td>

                                    <td>
                                        @if($dataBiopsia)
                                            {{ \Carbon\Carbon::parse($dataBiopsia)->format('d/m/Y H:i') }}
                                        @else
                                            -
                                        @endif
                                    </td>

                                    <td>
                                        @if($dataRetiradaGuia)
                                            <span class="badge badge-success">
                                                <i class="fas fa-file-medical mr-1"></i>
                                                Guia retirada
                                            </span>
                                        @else
                                            <span class="badge badge-info">
                                                <i class="fas fa-calendar-check mr-1"></i>
                                                Agendada
                                            </span>
                                        @endif
                                    </td>

                                    <td>
                                        -
                                    </td>

                                    <td>
                                        {{ $biopsiaAtual->observacao }}
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

            @else

                <div class="text-center text-muted py-4">
                    <i class="fas fa-phone-slash fa-2x mb-2"></i>
                    <p class="mb-0">
                        Nenhum contato registrado pela Regulação.
                    </p>
                </div>

            @endif
        </div>
    </div>

    {{-- ACOMPANHAMENTO DA ENFERMAGEM --}}
    <form id="formAcompanhamento"
          method="POST"
          action="{{ route('protocolos.prostata.acompanhar.salvar', $acompanhamento) }}">
        @csrf
        @method('PUT')

        <div class="card card-primary card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-notes-medical mr-1"></i>
                Registro do Acompanhamento
            </h3>
        </div>

        <div class="card-body">

            <div class="alert alert-info">
                <i class="fas fa-info-circle mr-1"></i>
                Registre abaixo o resultado do acompanhamento da Enfermagem referente à biópsia.
                <br>
                <strong>
                    Se selecionar "Sem condições clínicas" ou "Não compareceu",
                    após gravar o acompanhamento o paciente retornará automaticamente
                    para a fila da Regulação para novo agendamento da biópsia.
                </strong>
            </div>

            <div class="row">

                {{-- REALIZOU BIÓPSIA --}}
                <div class="col-12 col-md-4" id="campoRealizouBiopsia">
                    <div class="form-group">
                        <label for="realizou_biopsia">
                            Realizou a biópsia?
                            <span class="text-danger">*</span>
                        </label>

                        <select name="realizou_biopsia"
                                id="realizou_biopsia"
                                class="form-control">
                            <option value="">-- Selecione --</option>
                            <option value="1"
                                {{ (string) old('realizou_biopsia', $realizouBiopsiaAtual) === '1' ? 'selected' : '' }}>
                                Sim
                            </option>
                            <option value="0"
                                {{ $realizouBiopsiaAtual !== null && (string) old('realizou_biopsia', $realizouBiopsiaAtual) === '0' ? 'selected' : '' }}>
                                Não
                            </option>
                        </select>

                        <small class="form-text text-muted">
                            Informe após verificar a realização do procedimento.
                        </small>
                    </div>
                </div>

                {{-- MOTIVO --}}
                <div class="col-12 col-md-8" id="campoMotivoNaoRealizacao">
                    <div class="form-group">
                        <label for="motivo_nao_realizacao">
                            Motivo da não realização
                        </label>

                        <select name="motivo_nao_realizacao"
                                id="motivo_nao_realizacao"
                                class="form-control">
                            <option value="">-- Selecione o motivo --</option>

                            @foreach($motivosNaoRealizacao as $valor => $descricao)
                                <option value="{{ $valor }}"
                                    {{ old('motivo_nao_realizacao', $biopsiaAtual?->motivo_nao_realizacao) === $valor ? 'selected' : '' }}>
                                    {{ $descricao }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

            </div>

            {{-- DADOS QUANDO A BIÓPSIA FOI REALIZADA --}}
            <div id="dadosBiopsiaRealizada" class="border rounded p-3 mb-3 d-none">
                <div class="row">

                    <div class="col-12 col-md-4">
                        <div class="form-group">
                            <label for="data_resultado_biopsia">
                                Data Resultado Biópsia
                            </label>

                            <input type="date"
                                   name="data_resultado_biopsia"
                                   id="data_resultado_biopsia"
                                   class="form-control"
                                   min="{{ $dataMinimaResultadoBiopsia }}"
                                   value="{{ old('data_resultado_biopsia', optional($acompanhamento->data_resultado_biopsia)->format('Y-m-d')) }}">

                            @if($dataBiopsia)
                                <small class="form-text text-muted">
                                    O resultado deve ser posterior à data agendada da biópsia
                                    ({{ \Carbon\Carbon::parse($dataBiopsia)->format('d/m/Y H:i') }}).
                                </small>
                            @endif
                        </div>
                    </div>

                    <div class="col-12 col-md-4" id="campoRetornoEspecialidade">
                        <div class="form-group">
                            <label for="retorno_especialidade">
                                Retorno com a Especialidade
                            </label>

                            <input type="date"
                                   name="retorno_especialidade"
                                   id="retorno_especialidade"
                                   class="form-control"
                                   min="{{ old('data_resultado_biopsia', optional($acompanhamento->data_resultado_biopsia)->format('Y-m-d')) }}"
                                   value="{{ old('retorno_especialidade', optional($acompanhamento->retorno_especialidade)->format('Y-m-d')) }}">
                        </div>
                    </div>

                    <div class="col-12 col-md-4" id="campoPresenca">
                        <div class="form-group">
                            <label for="presenca">
                                Presença
                            </label>

                            <select name="presenca"
                                    id="presenca"
                                    class="form-control">
                                <option value="">--Presença--</option>
                                <option value="sim"
                                    {{ old('presenca', $acompanhamento->presenca) === 'sim' ? 'selected' : '' }}>
                                    SIM
                                </option>
                                <option value="nao"
                                    {{ old('presenca', $acompanhamento->presenca) === 'nao' ? 'selected' : '' }}>
                                    NÃO
                                </option>
                            </select>
                        </div>
                    </div>

                </div>
            </div>

            {{-- RESULTADO DA BIÓPSIA: somente após PRESENÇA = SIM --}}
            <div id="campoResultadoBiopsia" class="mt-2 d-none">
                <div class="form-group">
                    <label for="resultado_biopsia">
                        Resultado Biópsia
                    </label>

                    <select name="resultado_biopsia"
                            id="resultado_biopsia"
                            class="form-control">
                        <option value="">--Motivo--</option>
                        <option value="positivo"
                            {{ old('resultado_biopsia', $acompanhamento->resultado_biopsia) === 'positivo' ? 'selected' : '' }}>
                            POSITIVO
                        </option>
                        <option value="negativo"
                            {{ old('resultado_biopsia', $acompanhamento->resultado_biopsia) === 'negativo' ? 'selected' : '' }}>
                            NEGATIVO
                        </option>
                        <option value="inconclusivo"
                            {{ old('resultado_biopsia', $acompanhamento->resultado_biopsia) === 'inconclusivo' ? 'selected' : '' }}>
                            INCONCLUSIVO
                        </option>
                    </select>
                </div>
            </div>

            {{-- ENCAMINHAMENTO PARA ONCOLOGIA: resultado POSITIVO ou NEGATIVO --}}
            <div id="campoOncologia" class="mt-3 d-none">
                <div class="form-group">
                    <label for="oncologia">
                        Encaminhar para Oncologia
                    </label>

                    <select name="oncologia"
                            id="oncologia"
                            class="form-control">
                        <option value="">-- Oncologia --</option>
                        <option value="sim"
                            {{ old('oncologia', $acompanhamento->oncologia) === 'sim' ? 'selected' : '' }}>
                            SIM
                        </option>
                        <option value="nao"
                            {{ old('oncologia', $acompanhamento->oncologia) === 'nao' ? 'selected' : '' }}>
                            NÃO
                        </option>
                    </select>
                </div>

                <div id="campoSolicitadoEm" class="form-group mt-3 d-none">
                    <label for="solicitado_em">
                        Solicitado em
                    </label>

                    <input type="date"
                           name="solicitado_em"
                           id="solicitado_em"
                           class="form-control"
                           min="{{ old('retorno_especialidade', optional($acompanhamento->retorno_especialidade)->format('Y-m-d')) }}"
                           value="{{ old('solicitado_em', optional($acompanhamento->solicitado_em)->format('Y-m-d')) }}">
                </div>

                <div id="campoAgendadoOncologia" class="form-group mt-3 d-none">
                    <label for="agendado_oncologia">
                        Agendado para Oncologia
                    </label>

                    <input type="date"
                           name="agendado_oncologia"
                           id="agendado_oncologia"
                           class="form-control"
                           min="{{ old('solicitado_em', optional($acompanhamento->solicitado_em)->format('Y-m-d')) }}"
                           value="{{ old('agendado_oncologia', optional($acompanhamento->agendado_oncologia)->format('Y-m-d')) }}">
                </div>
            </div>

            {{-- RESULTADO INCONCLUSIVO --}}
            <div id="camposResultadoInconclusivo" class="mt-3 d-none">
                <div class="form-group mb-2">
                    <div class="custom-control custom-checkbox">
                        <input type="checkbox"
                               class="custom-control-input"
                               name="imuno_histoquimico"
                               id="imuno_histoquimico"
                               value="1"
                               {{ old('imuno_histoquimico', $acompanhamento->imuno_histoquimico) ? 'checked' : '' }}>

                        <label class="custom-control-label" for="imuno_histoquimico">
                            Imuno-histoquímico
                        </label>
                    </div>
                </div>

                <div id="campoDataImunoHistoquimico" class="form-group mt-3 d-none">
                    <label for="data_imuno_histoquimico">
                        Data do Imuno-histoquímico <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="data_imuno_histoquimico"
                           id="data_imuno_histoquimico"
                           class="form-control"
                           value="{{ old('data_imuno_histoquimico', optional($acompanhamento->data_imuno_histoquimico)->format('Y-m-d')) }}"
                           {{ old('imuno_histoquimico', $acompanhamento->imuno_histoquimico) ? 'required' : '' }}>

                    <small class="form-text text-muted">
                        Informe a data do exame imuno-histoquímico.
                    </small>
                </div>

            </div>

            {{-- MOTIVO DA PRESENÇA: somente após PRESENÇA = NÃO --}}
            <div id="campoMotivoPresenca" class="mt-2 d-none">
                <div class="form-group">
                    <label for="motivo_presenca">
                        Motivo Presença
                    </label>

                    <select name="motivo_presenca"
                            id="motivo_presenca"
                            class="form-control">
                        <option value="">--Motivo--</option>
                        <option value="ausencia_paciente"
                            {{ old('motivo_presenca', $acompanhamento->motivo_presenca) === 'ausencia_paciente' ? 'selected' : '' }}>
                            Ausência do Paciente
                        </option>
                        <option value="remanejamento_agenda"
                            {{ old('motivo_presenca', $acompanhamento->motivo_presenca) === 'remanejamento_agenda' ? 'selected' : '' }}>
                            Remanejamento de Agenda
                        </option>
                    </select>
                </div>
            </div>

        </div>

        <div class="border-top pt-3 mt-3">
            <h5 class="mb-3">
                <i class="fas fa-user-check mr-1"></i>
                Status do Paciente
            </h5>

        <div class="card-body">

            <div class="row">
                <div class="col-12 col-md-8">
                    <div class="form-group mb-0">
                        <label for="status_paciente">
                            Status do Paciente
                        </label>

                        <select name="status_paciente"
                                id="status_paciente"
                                class="form-control">
                            <option value="">-- STATUS PACIENTE--</option>
                            <option value="obito" {{ old('status_paciente', $acompanhamento->status_paciente) === 'obito' ? 'selected' : '' }}>Óbito</option>
                            <option value="desistencia" {{ old('status_paciente', $acompanhamento->status_paciente) === 'desistencia' ? 'selected' : '' }}>Desistencia</option>
                            <option value="recusa_tratamento" {{ old('status_paciente', $acompanhamento->status_paciente) === 'recusa_tratamento' ? 'selected' : '' }}>Recusa do tratamento</option>
                            <option value="acompanhamento_outro_servico" {{ old('status_paciente', $acompanhamento->status_paciente) === 'acompanhamento_outro_servico' ? 'selected' : '' }}>Acompanhamento em outro serviço</option>
                            <option value="inativo_reavaliacao" {{ old('status_paciente', $acompanhamento->status_paciente) === 'inativo_reavaliacao' ? 'selected' : '' }}>Inativo por reavaliação</option>
                        </select>
                    </div>
                </div>
            </div>

            <div id="areaJustificativa" class="mt-4 d-none">
                <div class="form-group mb-0">
                    <label for="justificativa">
                        Justificativa
                        <span class="text-danger">*</span>
                    </label>

                    <textarea id="justificativa"
                              name="justificativa"
                              rows="4"
                              maxlength="5000"
                              class="form-control"
                              placeholder="Informe a justificativa...">{{ old('justificativa', $acompanhamento->justificativa) }}</textarea>
                </div>
            </div>

        </div>
        </div>

        <div class="card-footer d-flex flex-column flex-md-row justify-content-between">
            <a href="{{ route('protocolos.prostata.index') }}"
               class="btn btn-secondary mb-2 mb-md-0">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>

            <button type="button"
                    class="btn btn-primary"
                    id="btnSalvarAcompanhamento">
                <i class="fas fa-save mr-1"></i>
                Salvar Acompanhamento
            </button>
        </div>
        </div>
    </form>

    {{-- HISTÓRICO DO ACOMPANHAMENTO --}}
    <div class="card card-secondary card-outline" id="cardHistoricoAcompanhamento">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title mb-0">
                <i class="fas fa-history mr-1"></i>
                Histórico do Acompanhamento
            </h3>

            <div class="card-tools mt-2 mt-md-0">
                <span class="badge badge-secondary">
                    {{ $historicos->count() }} registro(s)
                </span>
            </div>
        </div>

        <div class="card-body">
            @if($historicos->count())
                <div id="accordionHistoricoAcompanhamento">
                    @foreach($historicos as $index => $historico)
                        @php
                            $dadosHistorico = is_array($historico->dados)
                                ? $historico->dados
                                : [];

                            $formatarDataHistorico = static function ($valor, $comHora = false) {
                                if (empty($valor)) {
                                    return '-';
                                }

                                try {
                                    return \Carbon\Carbon::parse($valor)->format(
                                        $comHora ? 'd/m/Y H:i' : 'd/m/Y'
                                    );
                                } catch (\Throwable $e) {
                                    return (string) $valor;
                                }
                            };

                            $motivosNaoRealizacaoHistorico = [
                                'obito' => 'Óbito',
                                'recusa_tratamento' => 'Recusa do tratamento',
                                'sem_condicoes_clinicas' => 'Sem condições clínicas',
                                'acompanhamento_outro_servico' => 'Acompanhamento em outro serviço',
                                'nao_compareceu' => 'Não compareceu',
                            ];

                            $motivosPresencaHistorico = [
                                'ausencia_paciente' => 'Ausência do Paciente',
                                'remanejamento_agenda' => 'Remanejamento de Agenda',
                            ];

                            $resultadosBiopsiaHistorico = [
                                'positivo' => 'POSITIVO',
                                'negativo' => 'NEGATIVO',
                                'inconclusivo' => 'INCONCLUSIVO',
                            ];

                            $statusHistorico = [
                                'obito' => 'Óbito',
                                'desistencia' => 'Desistência',
                                'inativo' => 'Inativo',
                                'recusa_tratamento' => 'Recusa do tratamento',
                                'acompanhamento_outro_servico' => 'Acompanhamento em outro serviço',
                                'inativo_reavaliacao' => 'Inativo por reavaliação',
                            ];
                        @endphp

                        <div class="card card-light border mb-2">
                            <div class="card-header p-2" id="headingHistorico{{ $historico->id }}">
                                <button type="button"
                                        class="btn btn-link btn-block text-left p-2"
                                        data-toggle="collapse"
                                        data-target="#historico{{ $historico->id }}"
                                        aria-expanded="false"
                                        aria-controls="historico{{ $historico->id }}">
                                    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                        <div>
                                            <strong>
                                                <i class="fas fa-clipboard-check mr-1"></i>
                                                @if(!empty($dadosHistorico['presenca']))
                                                    Retorno com o especialista
                                                @else
                                                    {{ $historico->etapa }}
                                                @endif
                                            </strong>
                                            <div class="small text-muted mt-1">
                                                {{ $historico->profissional?->nome ?? 'Profissional não informado' }}
                                                @if($historico->profissional?->especialidade)
                                                    — {{ $historico->profissional->especialidade }}
                                                @endif
                                            </div>
                                        </div>

                                        @php
                                            $dataRegistroHistorico = null;

                                            if (!empty($dadosHistorico['retorno_especialidade'])) {
                                                $dataRegistroHistorico = $dadosHistorico['retorno_especialidade'];
                                            } elseif (!empty($dadosHistorico['data_resultado_biopsia'])) {
                                                $dataRegistroHistorico = $dadosHistorico['data_resultado_biopsia'];
                                            } elseif ($historico->created_at) {
                                                $dataRegistroHistorico = $historico->created_at;
                                            }
                                        @endphp

                                        <div class="small text-muted mt-2 mt-md-0 text-md-right">
                                            <i class="far fa-calendar-alt mr-1"></i>
                                            {{ $formatarDataHistorico($dataRegistroHistorico, true) }}
                                        </div>
                                    </div>
                                </button>
                            </div>

                            <div id="historico{{ $historico->id }}"
                                 class="collapse"
                                 aria-labelledby="headingHistorico{{ $historico->id }}"
                                 data-parent="#accordionHistoricoAcompanhamento">
                                <div class="card-body p-3">
                                    <div class="row">
                                        @if(!empty($dadosHistorico['data_biopsia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Data da biópsia</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_biopsia'], true) }}</strong>
                                            </div>
                                        @endif

                                        @if(array_key_exists('realizou_biopsia', $dadosHistorico) && $dadosHistorico['realizou_biopsia'] !== null && $dadosHistorico['realizou_biopsia'] !== '')
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Realizou a biópsia?</div>
                                                <strong>{{ (string) $dadosHistorico['realizou_biopsia'] === '1' || $dadosHistorico['realizou_biopsia'] === true ? 'SIM' : 'NÃO' }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['motivo_nao_realizacao']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Motivo da não realização</div>
                                                <strong>{{ $motivosNaoRealizacaoHistorico[$dadosHistorico['motivo_nao_realizacao']] ?? $dadosHistorico['motivo_nao_realizacao'] }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['data_resultado_biopsia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Data resultado biópsia</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_resultado_biopsia']) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['retorno_especialidade']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Retorno com a especialidade</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['retorno_especialidade']) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['presenca']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Presença</div>
                                                <strong>{{ $dadosHistorico['presenca'] === 'sim' ? 'SIM' : 'NÃO' }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['motivo_presenca']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Motivo da presença</div>
                                                <strong>{{ $motivosPresencaHistorico[$dadosHistorico['motivo_presenca']] ?? $dadosHistorico['motivo_presenca'] }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['resultado_biopsia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Resultado da biópsia</div>
                                                <strong>{{ $resultadosBiopsiaHistorico[$dadosHistorico['resultado_biopsia']] ?? $dadosHistorico['resultado_biopsia'] }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['oncologia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Encaminhar para Oncologia</div>
                                                <strong>{{ $dadosHistorico['oncologia'] === 'sim' ? 'SIM' : 'NÃO' }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['solicitado_em']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Solicitado em</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['solicitado_em']) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['agendado_oncologia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Agendado para Oncologia</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['agendado_oncologia']) }}</strong>
                                            </div>
                                        @endif

                                        @if(array_key_exists('imuno_histoquimico', $dadosHistorico) && $dadosHistorico['imuno_histoquimico'] !== null && $dadosHistorico['imuno_histoquimico'] !== '')
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Imuno-histoquímico</div>
                                                <strong>{{ filter_var($dadosHistorico['imuno_histoquimico'], FILTER_VALIDATE_BOOLEAN) ? 'SIM' : 'NÃO' }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['data_imuno_histoquimico']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Data do Imuno-histoquímico</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_imuno_histoquimico']) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['data_retirada_guia']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Retirada da guia</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_retirada_guia'], true) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['status_paciente']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Status do paciente</div>
                                                <strong>{{ $statusHistorico[$dadosHistorico['status_paciente']] ?? $dadosHistorico['status_paciente'] }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['justificativa']))
                                            <div class="col-12 mb-3">
                                                <div class="small text-muted">Justificativa</div>
                                                <div class="border rounded p-2 bg-white" style="white-space: pre-line;">{{ $dadosHistorico['justificativa'] }}</div>
                                            </div>
                                        @endif

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-history fa-2x mb-2"></i>
                    <p class="mb-0">Nenhum histórico de acompanhamento registrado.</p>
                </div>
            @endif
        </div>
    </div>

    {{-- EVOLUÇÕES --}}
    <div class="card card-info card-outline" id="cardEvolucoes">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap">
            <h3 class="card-title mb-0">
                <i class="fas fa-comments mr-1"></i>
                Evoluções
            </h3>
            <button type="button" class="btn btn-info btn-sm mt-2 mt-md-0" id="btnNovaEvolucao">
                <i class="fas fa-plus mr-1"></i>
                Nova evolução
            </button>
        </div>

        <div class="card-body">
            <div id="formNovaEvolucao" class="border rounded p-3 mb-4 d-none">
                <form method="POST" action="{{ route('protocolos.prostata.evolucao', $acompanhamento) }}" id="formEvolucao">
                    @csrf
                    <div class="row">
                        <div class="col-12">
                            <div class="alert alert-light border mb-3">
                                <i class="fas fa-user-md mr-1"></i>
                                <strong>Profissional:</strong>
                                {{ auth()->user()?->colaborador?->nome ?? 'Profissional logado' }}
                            </div>
                        </div>

                        <div class="col-12">
                            <div class="form-group">
                                <label for="evolucao">Evolução <span class="text-danger">*</span></label>
                                <textarea name="evolucao" id="evolucao" rows="4" maxlength="10000" class="form-control" placeholder="Descreva a evolução do paciente..." required></textarea>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-secondary mr-2" id="btnCancelarEvolucao">Cancelar</button>
                        <button type="submit" class="btn btn-info"><i class="fas fa-save mr-1"></i>Salvar evolução</button>
                    </div>
                </form>
            </div>

            @php
                $evolucoes = $acompanhamento->evolucoes->sortByDesc('id');
            @endphp

            @if($evolucoes->count())
                <div class="prostata-timeline">
                    @foreach($evolucoes as $index => $evolucao)
                        <div class="prostata-evolucao-item">
                            <div class="prostata-evolucao-marker"><i class="fas fa-notes-medical"></i></div>
                            <div class="prostata-evolucao-card">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-start">
                                    <div>
                                        <button type="button" class="btn btn-link p-0 text-left prostata-evolucao-toggle" data-toggle="collapse" data-target="#evolucao{{ $evolucao->id }}" aria-expanded="{{ $index === 0 ? 'true' : 'false' }}">
                                            <strong>{{ $evolucao->profissional?->nome ?? 'Profissional não informado' }}</strong>
                                        </button>
                                        <div class="small text-muted mt-1">
                                            {{ $evolucao->profissional?->especialidade ?? '' }}
                                        </div>
                                    </div>
                                    <div class="small text-muted mt-2 mt-md-0 text-md-right">
                                        <i class="far fa-clock mr-1"></i>
                                        {{ $evolucao->created_at ? $evolucao->created_at->format('d/m/Y H:i') : '-' }}
                                    </div>
                                </div>
                                <div id="evolucao{{ $evolucao->id }}" class="collapse {{ $index === 0 ? 'show' : '' }} mt-3">
                                    <div class="prostata-evolucao-text">{{ $evolucao->evolucao }}</div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center text-muted py-4">
                    <i class="fas fa-comment-medical fa-2x mb-2"></i>
                    <p class="mb-0">Nenhuma evolução registrada.</p>
                </div>
            @endif
        </div>
    </div>

@stop

@section('css')
<style>
    /* =========================================================
       PROTOCOLO DE PRÓSTATA - ACOMPANHAMENTO
       Somente apresentação visual. Regras, campos e JS preservados.
       ========================================================= */

    .content-wrapper {
        background: #f4f6f9 !important;
    }

    .content-header {
        padding-bottom: 8px !important;
    }

    /* ---------- Cabeçalho ---------- */
    .prostata-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 14px;
    }

    .prostata-page-title {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .prostata-page-title .title-icon {
        width: 46px;
        height: 46px;
        flex: 0 0 46px;
        border-radius: 10px;
        background: #eaf3ff;
        color: #007bff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }

    .prostata-page-title h1 {
        margin: 0;
        color: #172b4d;
        font-size: 25px;
        font-weight: 700;
        line-height: 1.15;
    }

    .prostata-page-title p {
        margin: 4px 0 0;
        color: #6c7a89;
        font-size: 12px;
    }

    .prostata-page-header .btn {
        height: 36px;
        padding: 8px 14px;
        border-radius: 5px;
        font-size: 12px;
        font-weight: 600;
        white-space: nowrap;
    }

    /* ---------- Cards ---------- */
    .content .card {
        margin-bottom: 14px;
        border-radius: 7px !important;
        border-width: 1px;
        box-shadow: 0 2px 7px rgba(0, 0, 0, .055);
        overflow: hidden;
    }

    .content .card.card-outline {
        border-top-width: 2px !important;
    }

    .content .card .card-header {
        min-height: 50px;
        padding: 10px 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        background: #fff;
        border-bottom: 1px solid #e5e9ed;
    }

    .content .card .card-title {
        margin: 0;
        color: #172b4d;
        font-size: 14px;
        font-weight: 700;
    }

    .content .card .card-title i {
        color: #007bff;
    }

    .content .card .card-body {
        padding: 14px;
    }

    .content .card .card-footer {
        padding: 11px 14px;
        background: #fafbfc;
        border-top: 1px solid #e5e9ed;
    }

    /* ---------- Identificação ---------- */
    .prostata-paciente-info .info-box {
        min-height: 70px;
        margin-bottom: 8px;
        border: 1px solid #e0e5ea;
        border-radius: 6px;
        background: #fff !important;
        box-shadow: none;
    }

    .prostata-paciente-info .info-box-icon {
        width: 52px;
        min-width: 52px;
        font-size: 18px;
    }

    .prostata-paciente-info .info-box-content {
        min-width: 0;
        padding: 7px 9px;
    }

    .prostata-paciente-info .info-box-text {
        color: #6c7a89;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .15px;
    }

    .prostata-paciente-info .info-box-number {
        color: #172b4d;
        font-size: 12px;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    .prostata-status-badge {
        border-radius: 4px;
        padding: 5px 8px;
        font-size: 10px;
        font-weight: 700;
    }

    /* ---------- Alertas ---------- */
    .content .alert {
        border-radius: 6px;
        margin-bottom: 12px;
        font-size: 12px;
    }

    .prostata-anticoagulante {
        padding: 10px 12px;
    }

    /* ---------- Situação da biópsia ---------- */
    .prostata-biopsia-box {
        min-height: 88px;
        padding: 12px !important;
        border: 1px solid #e0e5ea !important;
        border-radius: 6px !important;
        background: #fff;
    }

    .prostata-biopsia-box .small {
        margin-bottom: 6px !important;
        color: #7b8794 !important;
        font-size: 10px;
        font-weight: 600;
        text-transform: uppercase;
    }

    .prostata-biopsia-box .h5 {
        margin-bottom: 0 !important;
        font-size: 14px;
        line-height: 1.35;
    }

    .badge-lg {
        display: inline-flex;
        align-items: center;
        border-radius: 5px;
        font-size: 10px !important;
        line-height: 1.3;
    }

    /* ---------- Tabelas ---------- */
    .table-responsive {
        border-radius: 0 0 6px 6px;
    }

    .content .table {
        margin-bottom: 0;
        color: #243b53;
        font-size: 11px;
    }

    .content .table thead th {
        padding: 10px 9px;
        background: #f7f9fb;
        color: #243b53;
        border-top: 0;
        border-bottom: 1px solid #dce2e8;
        font-size: 10px;
        font-weight: 700;
        white-space: nowrap;
    }

    .content .table tbody td {
        padding: 9px;
        border-color: #e1e6eb;
        vertical-align: middle;
    }

    .content .table tbody tr:hover {
        background: #f8fbff;
    }

    .content .table .badge {
        border-radius: 4px;
        padding: 5px 7px;
        font-size: 9px;
        font-weight: 700;
    }

    /* ---------- Registro do acompanhamento ---------- */
    #formAcompanhamento .card-body {
        padding-bottom: 13px;
    }

    #formAcompanhamento label {
        color: #34495e;
        margin-bottom: 5px;
        font-size: 11px;
        font-weight: 700;
    }

    #formAcompanhamento .form-control {
        min-height: 36px;
        border-color: #cbd5df;
        border-radius: 5px;
        font-size: 12px;
        box-shadow: none;
    }

    #formAcompanhamento .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 .12rem rgba(0,123,255,.10);
    }

    #formAcompanhamento .form-text {
        font-size: 9px;
        line-height: 1.35;
    }

    #dadosBiopsiaRealizada {
        margin-top: 4px;
        padding: 12px !important;
        border: 1px solid #dfe5ea !important;
        background: #f9fbfd;
    }

    #dadosBiopsiaRealizada .form-group,
    #campoResultadoBiopsia .form-group,
    #campoOncologia .form-group,
    #camposResultadoInconclusivo .form-group,
    #campoMotivoPresenca .form-group {
        margin-bottom: 10px;
    }

    #formAcompanhamento .border-top {
        border-color: #e4e8ec !important;
    }

    #formAcompanhamento h5 {
        color: #172b4d;
        font-size: 13px;
        font-weight: 700;
    }

    #formAcompanhamento .card-footer .btn {
        min-height: 35px;
        padding: 7px 13px;
        border-radius: 5px;
        font-size: 11px;
        font-weight: 600;
    }

    /* ---------- Histórico ---------- */
    #accordionHistoricoAcompanhamento .card {
        margin-bottom: 7px;
        border: 1px solid #e0e5ea !important;
        box-shadow: none;
    }

    #accordionHistoricoAcompanhamento .card-header {
        min-height: 0;
        padding: 0;
        background: #fbfcfd;
    }

    #accordionHistoricoAcompanhamento .btn-link {
        color: #172b4d;
        font-size: 12px;
        text-decoration: none !important;
    }

    #accordionHistoricoAcompanhamento .card-body {
        padding: 12px !important;
        background: #fff;
    }

    #accordionHistoricoAcompanhamento .small {
        font-size: 10px;
    }

    /* ---------- Evoluções ---------- */
    #cardEvolucoes .card-body {
        padding: 14px;
    }

    #formNovaEvolucao {
        border-color: #dfe5ea !important;
        background: #f9fbfd;
    }

    #formNovaEvolucao .form-control {
        border-radius: 5px;
        border-color: #cbd5df;
        font-size: 12px;
    }

    #formNovaEvolucao .btn {
        border-radius: 5px;
        font-size: 11px;
    }

    .prostata-timeline {
        position: relative;
        padding-left: 28px;
    }

    .prostata-timeline::before {
        content: '';
        position: absolute;
        left: 9px;
        top: 0;
        bottom: 0;
        width: 2px;
        background: #dfe5ea;
    }

    .prostata-evolucao-item {
        position: relative;
        margin-bottom: 12px;
    }

    .prostata-evolucao-marker {
        position: absolute;
        left: -28px;
        top: 12px;
        width: 20px;
        height: 20px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #17a2b8;
        color: #fff;
        font-size: 9px;
        z-index: 1;
        box-shadow: 0 0 0 3px #f4f6f9;
    }

    .prostata-evolucao-card {
        padding: 12px 14px;
        border: 1px solid #dfe5ea;
        border-radius: 6px;
        background: #fff;
        box-shadow: none;
    }

    .prostata-evolucao-toggle {
        color: #172b4d;
        font-size: 12px;
        text-decoration: none !important;
    }

    .prostata-evolucao-text {
        padding-top: 10px;
        border-top: 1px solid #eef1f4;
        color: #34495e;
        font-size: 12px;
        line-height: 1.55;
        white-space: pre-wrap;
    }

    /* ---------- Ajustes gerais ---------- */
    .content .text-muted {
        color: #7b8794 !important;
    }

    .content .card-tools .badge {
        border-radius: 4px;
        padding: 5px 8px;
        font-size: 9px;
    }

    @media (max-width: 991.98px) {
        .prostata-page-title h1 {
            font-size: 22px;
        }

        .prostata-paciente-info .info-box-number {
            font-size: 11px;
        }
    }

    @media (max-width: 767.98px) {
        .prostata-page-header {
            align-items: flex-start;
            flex-direction: column;
            gap: 10px;
        }

        .prostata-page-title {
            width: 100%;
        }

        .prostata-page-header > div:last-child {
            width: 100%;
        }

        .prostata-page-header .btn {
            width: 100%;
        }

        .content .card .card-header {
            min-height: 48px;
            padding: 9px 11px;
        }

        .content .card .card-body {
            padding: 11px;
        }

        .prostata-biopsia-box {
            min-height: 80px;
        }

        .content .table {
            min-width: 760px;
        }

        #formAcompanhamento .card-footer .btn {
            width: 100%;
        }

        #formAcompanhamento .card-footer {
            gap: 7px;
        }

        .prostata-evolucao-card {
            padding: 11px 12px;
        }
    }

    @media (max-width: 575.98px) {
        .prostata-page-title .title-icon {
            width: 40px;
            height: 40px;
            flex-basis: 40px;
            font-size: 18px;
        }

        .prostata-page-title h1 {
            font-size: 20px;
        }

        .prostata-page-title p {
            font-size: 11px;
        }

        .content .card .card-title {
            font-size: 13px;
        }

        .prostata-paciente-info .info-box {
            min-height: 64px;
        }

        .prostata-paciente-info .info-box-icon {
            width: 46px;
            min-width: 46px;
            font-size: 16px;
        }

        .prostata-paciente-info .info-box-content {
            padding: 6px 8px;
        }

        .content .table {
            font-size: 10px;
        }

        .prostata-timeline {
            padding-left: 24px;
        }

        .prostata-evolucao-marker {
            left: -24px;
        }
    }
</style>
@stop

@section('js')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                Swal.fire({
                    icon: 'success',
                    title: 'Registro salvo!',
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#007bff'
                });
            </script>
        @endif

    <script>
        $(document).ready(function () {

            function atualizarCamposBiopsia() {
                const realizou = $('#realizou_biopsia').val();
                const dataResultado = $('#data_resultado_biopsia').val();
                const retornoEspecialidade = $('#retorno_especialidade').val();
                const presenca = $('#presenca').val();

                // Realizou = SIM libera somente a primeira etapa seguinte.
                if (realizou === '1') {
                    $('#dadosBiopsiaRealizada').removeClass('d-none');
                    $('#data_resultado_biopsia').prop('disabled', false);
                } else {
                    $('#dadosBiopsiaRealizada').addClass('d-none');
                    $('#data_resultado_biopsia').prop('disabled', true).val('');
                    $('#retorno_especialidade').prop('disabled', true).val('');
                    $('#presenca').prop('disabled', true).val('');
                    $('#campoResultadoBiopsia').addClass('d-none');
                    $('#resultado_biopsia').prop('disabled', true).val('');
                    $('#campoMotivoPresenca').addClass('d-none');
                    $('#motivo_presenca').prop('disabled', true).val('');
                }

                // Data do resultado preenchida libera o retorno.
                if (realizou === '1' && dataResultado) {
                    $('#retorno_especialidade').prop('disabled', false);
                } else {
                    $('#retorno_especialidade').prop('disabled', true).val('');
                    $('#presenca').prop('disabled', true).val('');
                    $('#campoResultadoBiopsia').addClass('d-none');
                    $('#resultado_biopsia').prop('disabled', true).val('');
                    $('#campoMotivoPresenca').addClass('d-none');
                    $('#motivo_presenca').prop('disabled', true).val('');
                }

                // Retorno preenchido libera Presença.
                if (realizou === '1' && dataResultado && retornoEspecialidade) {
                    $('#presenca').prop('disabled', false);
                } else {
                    $('#presenca').prop('disabled', true).val('');
                    $('#campoResultadoBiopsia').addClass('d-none');
                    $('#resultado_biopsia').prop('disabled', true).val('');
                    $('#campoMotivoPresenca').addClass('d-none');
                    $('#motivo_presenca').prop('disabled', true).val('');
                }

                // Presença SIM -> Resultado da Biópsia.
                if (presenca === 'sim') {
                    $('#campoResultadoBiopsia').removeClass('d-none');
                    $('#resultado_biopsia').prop('disabled', false);
                    $('#campoMotivoPresenca').addClass('d-none');
                    $('#motivo_presenca').prop('disabled', true).val('');
                }

                // Presença NÃO -> Motivo da Presença.
                if (presenca === 'nao') {
                    $('#campoMotivoPresenca').removeClass('d-none');
                    $('#motivo_presenca').prop('disabled', false);
                    $('#campoResultadoBiopsia').addClass('d-none');
                    $('#resultado_biopsia').prop('disabled', true).val('');

                    $('#campoOncologia').addClass('d-none');
                    $('#oncologia').prop('disabled', true).val('');
                    $('#campoSolicitadoEm').addClass('d-none');
                    $('#solicitado_em').prop('disabled', true).val('');
                    $('#campoAgendadoOncologia').addClass('d-none');
                    $('#agendado_oncologia').prop('disabled', true).val('');

                    $('#camposResultadoInconclusivo').addClass('d-none');
                    $('#imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('checked', false);
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                }

                if (!presenca) {
                    $('#campoResultadoBiopsia').addClass('d-none');
                    $('#resultado_biopsia').prop('disabled', true).val('');
                    $('#campoMotivoPresenca').addClass('d-none');
                    $('#motivo_presenca').prop('disabled', true).val('');

                    $('#campoOncologia').addClass('d-none');
                    $('#oncologia').prop('disabled', true).val('');
                    $('#campoSolicitadoEm').addClass('d-none');
                    $('#solicitado_em').prop('disabled', true).val('');
                    $('#campoAgendadoOncologia').addClass('d-none');
                    $('#agendado_oncologia').prop('disabled', true).val('');

                    $('#camposResultadoInconclusivo').addClass('d-none');
                    $('#imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('checked', false);
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                }

                /*
                 * Resultado POSITIVO ou NEGATIVO:
                 * abre o encaminhamento para Oncologia.
                 *
                 * Resultado INCONCLUSIVO:
                 * não abre Oncologia; mostra Imuno-histoquímico
                 * e observação opcional.
                 */
                const resultadoBiopsia = $('#resultado_biopsia').val();

                if (presenca === 'sim' &&
                    (resultadoBiopsia === 'positivo' || resultadoBiopsia === 'negativo')) {

                    $('#campoOncologia').removeClass('d-none');
                    $('#oncologia').prop('disabled', false);

                    if ($('#oncologia').val() === 'sim') {
                        $('#campoSolicitadoEm').removeClass('d-none');
                        $('#solicitado_em').prop('disabled', false);
                    } else {
                        $('#campoSolicitadoEm').addClass('d-none');
                        $('#solicitado_em').prop('disabled', true).val('');
                    }

                    $('#camposResultadoInconclusivo').addClass('d-none');
                    $('#imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('checked', false);
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                } else if (presenca === 'sim' && resultadoBiopsia === 'inconclusivo') {

                    $('#campoOncologia').addClass('d-none');
                    $('#oncologia').prop('disabled', true).val('');

                    $('#camposResultadoInconclusivo').removeClass('d-none');
                    $('#imuno_histoquimico').prop('disabled', false);

                    if ($('#imuno_histoquimico').is(':checked')) {
                        $('#campoDataImunoHistoquimico').removeClass('d-none');
                        $('#data_imuno_histoquimico')
                            .prop('disabled', false)
                            .prop('required', true);
                    } else {
                        $('#campoDataImunoHistoquimico').addClass('d-none');
                        $('#data_imuno_histoquimico')
                            .prop('disabled', true)
                            .prop('required', false)
                            .val('');
                    }

                } else {

                    $('#campoOncologia').addClass('d-none');
                    $('#oncologia').prop('disabled', true).val('');
                    $('#campoSolicitadoEm').addClass('d-none');
                    $('#solicitado_em').prop('disabled', true).val('');

                    $('#camposResultadoInconclusivo').addClass('d-none');
                    $('#imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('checked', false);
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                }

                // Realizou = NÃO mantém o motivo da não realização.
                if (realizou === '0') {
                    $('#campoMotivoNaoRealizacao').removeClass('d-none');
                    $('#motivo_nao_realizacao').prop('disabled', false);
                } else {
                    $('#campoMotivoNaoRealizacao').addClass('d-none');
                    $('#motivo_nao_realizacao').prop('disabled', true).val('');
                }
            }

            $('#realizou_biopsia').on('change', function () {
                atualizarCamposBiopsia();
            });

            $('#data_resultado_biopsia').on('change input', function () {
                const dataSelecionada = $(this).val();
                const dataMinimaResultado = @json($dataMinimaResultadoBiopsia);

                if (dataSelecionada && dataMinimaResultado &&
                    dataSelecionada < dataMinimaResultado) {

                    $(this).val('');

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A Data Resultado Biópsia deve ser posterior à data agendada da biópsia.',
                            confirmButtonText: 'OK'
                        });
                    }
                }

                atualizarCamposBiopsia();
            });

            $('#retorno_especialidade').on('change input', function () {
                atualizarCamposBiopsia();
            });

            $('#presenca').on('change', function () {
                atualizarCamposBiopsia();
            });

            $('#resultado_biopsia').on('change', function () {
                atualizarCamposBiopsia();
            });

            $('#imuno_histoquimico').on('change', function () {
                if ($(this).is(':checked')) {
                    $('#campoDataImunoHistoquimico').removeClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', false)
                        .prop('required', true);
                } else {
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                }
            });

            $('#oncologia').on('change', function () {
                const valor = $(this).val();

                if (valor === 'sim') {
                    $('#campoSolicitadoEm').removeClass('d-none');
                    $('#solicitado_em').prop('disabled', false);

                    atualizarAgendamentoOncologia();
                } else if (valor === 'nao') {
                    $('#campoSolicitadoEm').addClass('d-none');
                    $('#solicitado_em').prop('disabled', true).val('');

                    $('#campoAgendadoOncologia').addClass('d-none');
                    $('#agendado_oncologia').prop('disabled', true).val('');

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Alta do paciente',
                            text: 'O paciente será inativado por Alta assim que o acompanhamento for gravado.',
                            confirmButtonText: 'OK'
                        });
                    }
                } else {
                    $('#campoSolicitadoEm').addClass('d-none');
                    $('#solicitado_em').prop('disabled', true).val('');

                    $('#campoAgendadoOncologia').addClass('d-none');
                    $('#agendado_oncologia').prop('disabled', true).val('');
                }
            });

            function atualizarAgendamentoOncologia() {
                const oncologia = $('#oncologia').val();
                const solicitadoEm = $('#solicitado_em').val();

                if (oncologia === 'sim' && solicitadoEm) {
                    $('#campoAgendadoOncologia').removeClass('d-none');
                    $('#agendado_oncologia').prop('disabled', false);
                } else {
                    $('#campoAgendadoOncologia').addClass('d-none');
                    $('#agendado_oncologia').prop('disabled', true).val('');
                }
            }

            /*
             * Mantém a sequência das datas do fluxo:
             * Resultado >= Biópsia
             * Retorno >= Resultado
             * Solicitado >= Retorno
             * Agendado Oncologia >= Solicitado
             */
            function atualizarMinimosDatas() {
                const dataResultado = $('#data_resultado_biopsia').val();
                const retornoEspecialidade = $('#retorno_especialidade').val();
                const solicitadoEm = $('#solicitado_em').val();

                $('#data_resultado_biopsia').attr(
                    'min',
                    @json($dataMinimaResultadoBiopsia)
                );

                $('#retorno_especialidade').attr(
                    'min',
                    dataResultado || @json($dataMinimaResultadoBiopsia) || ''
                );

                $('#solicitado_em').attr(
                    'min',
                    retornoEspecialidade || dataResultado || ''
                );

                $('#agendado_oncologia').attr(
                    'min',
                    solicitadoEm || retornoEspecialidade || dataResultado || ''
                );
            }

            $('#solicitado_em').on('change input', function () {
                atualizarAgendamentoOncologia();
                atualizarMinimosDatas();
            });

            $('#data_resultado_biopsia, #retorno_especialidade').on('change input', function () {
                atualizarMinimosDatas();
            });

            const limparFormularioAposSalvar = @json(session('limpar_form_acompanhamento', false));
            const continuarDataResultadoBiopsia = @json(session('continuar_data_resultado_biopsia', false));

            let dataResultadoSalva = '';

            if (limparFormularioAposSalvar) {
                // Guarda a Data Resultado Biópsia antes de limpar os campos.
                // Ela deve permanecer preenchida para a próxima etapa.
                dataResultadoSalva = $('#data_resultado_biopsia').val();

                $('#formAcompanhamento').find('select').val('');
                $('#formAcompanhamento').find('textarea').val('');
                $('#formAcompanhamento').find('input[type="date"]').val('');
                $('#formAcompanhamento').find('input[type="checkbox"]').prop('checked', false);
            }

            atualizarCamposBiopsia();
            atualizarMinimosDatas();

            // Ao retornar para a tela após um salvamento normal,
            // preserva a etapa da Oncologia já salva e exibe o campo
            // "Agendado para Oncologia" quando Oncologia = SIM
            // e "Solicitado em" já estiver preenchido.
            if (!limparFormularioAposSalvar) {
                atualizarAgendamentoOncologia();
            }

            if (limparFormularioAposSalvar) {
                $('#areaJustificativa').addClass('d-none');
                $('#campoMotivoNaoRealizacao').addClass('d-none');
            }

            /*
             * Depois de registrar PRESENÇA = NÃO e seu motivo, a etapa
             * anterior fica somente no histórico.
             *
             * A Data Resultado Biópsia permanece preenchida para a
             * continuidade do fluxo. Presença e Motivo da Presença ficam
             * vazios, pois já pertencem à etapa anterior/histórico.
             */
            if (continuarDataResultadoBiopsia) {
                // Restaura a data DEPOIS do atualizarCamposBiopsia(), pois
                // essa função limpa os campos quando o formulário está novo.
                $('#data_resultado_biopsia').val(dataResultadoSalva);
                $('#campoRealizouBiopsia').addClass('d-none');
                $('#campoMotivoNaoRealizacao').addClass('d-none');

                $('#dadosBiopsiaRealizada').removeClass('d-none');
                $('#data_resultado_biopsia').prop('disabled', false);

                // Depois do registro do Imuno-histoquímico, somente a
                // Data Resultado Biópsia permanece preenchida.
                // O fluxo seguinte deve ser iniciado novamente a partir
                // do Retorno com a Especialidade.
                $('#campoRetornoEspecialidade').removeClass('d-none');
                $('#retorno_especialidade').prop('disabled', false).val('');

                $('#campoPresenca').addClass('d-none');
                $('#presenca').prop('disabled', true).val('');

                $('#campoMotivoPresenca').addClass('d-none');
                $('#motivo_presenca').prop('disabled', true).val('');

                // Resultado da Biópsia volta vazio e será escolhido
                // novamente depois que o retorno e a presença forem
                // informados.
                $('#campoResultadoBiopsia').addClass('d-none');
                $('#resultado_biopsia')
                    .prop('disabled', true)
                    .val('');

                $('#campoOncologia').addClass('d-none');
                $('#oncologia').prop('disabled', true).val('');
                $('#campoSolicitadoEm').addClass('d-none');
                $('#solicitado_em').prop('disabled', true).val('');
                $('#campoAgendadoOncologia').addClass('d-none');
                $('#agendado_oncologia').prop('disabled', true).val('');

                $('#camposResultadoInconclusivo').addClass('d-none');
                $('#imuno_histoquimico')
                    .prop('disabled', true)
                    .prop('checked', false);
                $('#campoDataImunoHistoquimico').addClass('d-none');
                $('#data_imuno_histoquimico')
                    .prop('disabled', true)
                    .prop('required', false)
                    .val('');
                $('#observacao_resultado_biopsia')
                    .prop('disabled', true)
                    .val('');

                $('#campoObservacaoAcompanhamento').addClass('d-none');
            }

            $('#status_paciente').on('change', function () {
                if ($(this).val()) {
                    $('#areaJustificativa').removeClass('d-none');
                } else {
                    $('#areaJustificativa').addClass('d-none');
                    $('#justificativa').val('');
                }
            });

            $('#btnSalvarAcompanhamento').on('click', function () {
                $('#formAcompanhamento').trigger('submit');
            });

            let confirmacaoReavaliacaoEmAndamento = false;
            let confirmacaoSalvamentoEmAndamento = false;

            $('#formAcompanhamento').on('submit', function () {
                const form = this;
                const statusPaciente = $('#status_paciente').val();

                // Ao enviar para a fila de Reavaliação, mantém a confirmação
                // específica já existente.
                if (
                    statusPaciente === 'inativo_reavaliacao'
                    && !confirmacaoReavaliacaoEmAndamento
                ) {
                    if (typeof Swal === 'undefined') {
                        return false;
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: 'Enviar para Reavaliação?',
                        text: 'Ao salvar, o paciente será retirado do Acompanhamento e enviado para a fila de Reavaliação.',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, enviar para Reavaliação',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#007bff',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            confirmacaoReavaliacaoEmAndamento = true;
                            form.requestSubmit();
                        }
                    });

                    return false;
                }

                // Para os demais salvamentos do Acompanhamento, usa o mesmo
                // SweetAlert de confirmação utilizado na tela de Regulação.
                if (
                    statusPaciente !== 'inativo_reavaliacao'
                    && !confirmacaoSalvamentoEmAndamento
                ) {
                    if (typeof Swal === 'undefined') {
                        return false;
                    }

                    Swal.fire({
                        icon: 'question',
                        title: 'Confirmar salvamento?',
                        text: 'Deseja realmente salvar este registro?',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, salvar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#007bff',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            confirmacaoSalvamentoEmAndamento = true;
                            form.requestSubmit();
                        }
                    });

                    return false;
                }

                const realizou = $('#realizou_biopsia').val();
                const dataResultado = $('#data_resultado_biopsia').val();
                const dataMinimaResultado = @json($dataMinimaResultadoBiopsia);
                const retornoEspecialidade = $('#retorno_especialidade').val();
                const solicitadoEm = $('#solicitado_em').val();
                const agendadoOncologia = $('#agendado_oncologia').val();

                atualizarMinimosDatas();

                if (dataResultado && dataMinimaResultado && dataResultado < dataMinimaResultado) {
                    $('#data_resultado_biopsia').focus();
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A Data Resultado Biópsia deve ser posterior à data agendada da biópsia.',
                            confirmButtonText: 'OK'
                        });
                    }
                    return false;
                }

                if (retornoEspecialidade && dataResultado && retornoEspecialidade < dataResultado) {
                    $('#retorno_especialidade').focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'O Retorno com a Especialidade não pode ser anterior à Data Resultado Biópsia.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                if (solicitadoEm && retornoEspecialidade && solicitadoEm < retornoEspecialidade) {
                    $('#solicitado_em').focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A data de Solicitação não pode ser anterior ao Retorno com a Especialidade.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                if (agendadoOncologia && solicitadoEm && agendadoOncologia < solicitadoEm) {
                    $('#agendado_oncologia').focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A data de agendamento da Oncologia não pode ser anterior à data da solicitação.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                // Imuno-histoquímico marcado exige obrigatoriamente a data.
                // A validação é feita aqui também para não depender somente
                // da validação HTML5 do navegador.
                if (
                    $('#imuno_histoquimico').is(':checked')
                    && !$('#data_imuno_histoquimico').val()
                ) {
                    $('#data_imuno_histoquimico').prop('disabled', false).prop('required', true).focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data obrigatória',
                            text: 'Informe a data do imuno-histoquímico antes de salvar.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                if (realizou === '0' && !$('#motivo_nao_realizacao').val()) {
                    $('#motivo_nao_realizacao').focus();
                    return false;
                }

                return true;
            });

            $('#formEvolucao').on('submit', function (event) {
                const form = this;

                if ($(form).data('sweetalert-confirmado')) {
                    return;
                }

                event.preventDefault();

                if (typeof Swal === 'undefined') {
                    return;
                }

                Swal.fire({
                    icon: 'question',
                    title: 'Confirmar salvamento?',
                    text: 'Deseja realmente salvar este registro?',
                    showCancelButton: true,
                    confirmButtonText: 'Sim, salvar',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: '#007bff',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        $(form).data('sweetalert-confirmado', true);
                        form.submit();
                    }
                });
            });

            $('#btnNovaEvolucao').on('click', function () {
                $('#formNovaEvolucao').removeClass('d-none');
                $('#evolucao').focus();
                $('html, body').animate({
                    scrollTop: $('#formNovaEvolucao').offset().top - 100
                }, 250);
            });

            $('#btnCancelarEvolucao').on('click', function () {
                $('#formEvolucao')[0].reset();
                $('#formNovaEvolucao').addClass('d-none');
            });

        });
    </script>
@stop
