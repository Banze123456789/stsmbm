@extends('adminlte::page')

@section('title', 'Acompanhamento - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-nurse mr-2"></i>
                Acompanhamento Equipe multiprofissional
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

        // Quando o paciente retorna da Fila de Reavaliação por Imuno-histoquímico,
        // o fluxo deve ser reaberto exatamente na etapa que ficou pendente:
        // Data de envio ao laboratório preenchida e Data do resultado disponível.
        $retomarImunoPendente =
            (bool) $acompanhamento->imuno_histoquimico
            && !empty($acompanhamento->data_imuno_histoquimico)
            && empty($acompanhamento->data_resultado_imuno_histoquimico);

        if ($retomarImunoPendente) {
            $realizouBiopsiaAtual = true;
        }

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
                                   value="{{ old('data_resultado_biopsia', optional($acompanhamento->data_resultado_biopsia)->format('Y-m-d')) }}"
                                   onkeydown="return false;"
                                   onpaste="return false;"
                                   onclick="if (this.showPicker) this.showPicker();">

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
                                   value="{{ old('retorno_especialidade', optional($acompanhamento->retorno_especialidade)->format('Y-m-d')) }}"
                                   onkeydown="return false;"
                                   onpaste="return false;"
                                   onclick="if (this.showPicker) this.showPicker();">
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
                           value="{{ old('solicitado_em', optional($acompanhamento->solicitado_em)->format('Y-m-d')) }}"
                           onkeydown="return false;"
                           onpaste="return false;"
                           onclick="if (this.showPicker) this.showPicker();">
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
                           value="{{ old('agendado_oncologia', optional($acompanhamento->agendado_oncologia)->format('Y-m-d')) }}"
                           onkeydown="return false;"
                           onpaste="return false;"
                           onclick="if (this.showPicker) this.showPicker();">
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
                            Imuno-histoquímico <small>( Caso as duas datas sejam preenchidas durante o mesmo atendimento, o paciente não será encaminhado para a fila de reavaliação.)</small>
                        </label>
                    </div>
                </div>

                <div id="campoDataImunoHistoquimico" class="form-group mt-3 d-none">
                    <label for="data_imuno_histoquimico">
                        Data de envio ao Laboratorio <span class="text-danger">*</span>
                    </label>

                    <input type="date"
                           name="data_imuno_histoquimico"
                           id="data_imuno_histoquimico"
                           class="form-control"
                           min="{{ old('retorno_especialidade', optional($acompanhamento->retorno_especialidade)->format('Y-m-d')) }}"
                           value="{{ old('data_imuno_histoquimico', optional($acompanhamento->data_imuno_histoquimico)->format('Y-m-d')) }}"
                           {{ old('imuno_histoquimico', $acompanhamento->imuno_histoquimico) ? 'required' : '' }}
                           onkeydown="return false;"
                           onpaste="return false;"
                           onclick="if (this.showPicker) this.showPicker();">

                    <small class="form-text text-muted">
                        Informe a data de envio do exame imuno-histoquímico ao laboratório.
                    </small>
                </div>

                <div id="campoDataResultadoImunoHistoquimico" class="form-group mt-3">
                    <label for="data_resultado_imuno_histoquimico">
                        Data do resultado Imuno-histoquímico
                    </label>

                    <input type="date"
                           name="data_resultado_imuno_histoquimico"
                           id="data_resultado_imuno_histoquimico"
                           class="form-control"
                           min="{{ old('data_imuno_histoquimico', optional($acompanhamento->data_imuno_histoquimico)->format('Y-m-d')) }}"
                           value="{{ old('data_resultado_imuno_histoquimico', optional($acompanhamento->data_resultado_imuno_histoquimico)->format('Y-m-d')) }}"
                           onkeydown="return false;"
                           onpaste="return false;"
                           onclick="if (this.showPicker) this.showPicker();">

                    <small class="form-text text-muted">
                        Informe quando o resultado do exame foi recebido pelo laboratório.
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
                            <option value="inativo_reavaliacao_imuno" {{ old('status_paciente', $acompanhamento->status_paciente) === 'inativo_reavaliacao_imuno' ? 'selected' : '' }}>Inativo por reavaliação - Imuno-histoquímico</option>
                        </select>

                        <div id="alertaReavaliacao" class="alerta-reavaliacao mt-2 d-none" role="alert">
                            <div class="d-flex align-items-start">
                                <div class="alerta-reavaliacao-icon mr-2">
                                    <i class="fas fa-info-circle"></i>
                                </div>
                                <div>
                                    <strong>Atenção:</strong> ao selecionar <strong>Inativo por reavaliação</strong>,
                                    o paciente será <strong>retirado da fila de Acompanhamento</strong> e passará para a
                                    <strong>Fila de Reavaliação</strong>.
                                </div>
                            </div>
                        </div>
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
                                'inativo_reavaliacao_imuno' => 'Inativo por reavaliação - Imuno-histoquímico',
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
                                                {{ data_get($dadosHistorico, '_controle_fluxo.etapa_registrada', $historico->etapa) }}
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
                                    @php
                                        $controleFluxoHistorico = $dadosHistorico['_controle_fluxo'] ?? [];
                                    @endphp

                                    @if(!empty($controleFluxoHistorico))
                                        <div class="row mb-3">
                                            <div class="col-12 col-lg-4 mb-2">
                                                <div class="border rounded p-2 h-100">
                                                    <div class="small text-muted">Etapa registrada</div>
                                                    <strong>{{ $controleFluxoHistorico['etapa_registrada'] ?? $historico->etapa }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4 mb-2">
                                                <div class="border rounded p-2 h-100">
                                                    <div class="small text-muted">Onde parou / situação</div>
                                                    <strong>{{ $controleFluxoHistorico['situacao_fluxo'] ?? 'Não informado' }}</strong>
                                                </div>
                                            </div>
                                            <div class="col-12 col-lg-4 mb-2">
                                                <div class="border rounded p-2 h-100">
                                                    <div class="small text-muted">Próxima etapa</div>
                                                    <strong>{{ $controleFluxoHistorico['proxima_etapa'] ?? 'Não informada' }}</strong>
                                                </div>
                                            </div>
                                        </div>
                                    @endif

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
                                                <div class="small text-muted">Data de Envio ao Laboratório</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_imuno_histoquimico']) }}</strong>
                                            </div>
                                        @endif

                                        @if(!empty($dadosHistorico['data_resultado_imuno_histoquimico']))
                                            <div class="col-12 col-md-6 col-lg-4 mb-3">
                                                <div class="small text-muted">Data do Resultado Imuno-histoquímico</div>
                                                <strong>{{ $formatarDataHistorico($dadosHistorico['data_resultado_imuno_histoquimico']) }}</strong>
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
       PADRÃO VISUAL SIS20
       Ajustes exclusivamente visuais.
       Rotas, campos, IDs, regras, Blade e JavaScript preservados.
       ========================================================= */

    .content-wrapper {
        background: #f8fafc !important;
    }

    .content-header {
        padding-bottom: 7px !important;
    }

    /* =========================================================
       CABEÇALHO
       ========================================================= */

    .prostata-page-header,
    .content-header > .d-flex {
        gap: 16px;
        margin-bottom: 10px;
    }

    .prostata-page-header h1,
    .content-header h1 {
        display: flex;
        align-items: center;
        margin: 0 0 3px !important;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .prostata-page-header h1 i,
    .content-header h1 i {
        color: #0d6efd;
        font-size: 18px;
        margin-right: 8px !important;
    }

    .prostata-page-header p,
    .content-header p {
        margin: 0 !important;
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.4;
    }

    .prostata-page-header .btn,
    .content-header .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .prostata-page-header .btn:hover,
    .content-header .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    /* =========================================================
       CARDS
       ========================================================= */

    .content .card {
        margin-bottom: 10px;
        border: 1px solid #dbe4ee !important;
        border-radius: 9px !important;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .05);
        overflow: hidden;
    }

    .content .card.card-outline {
        border-top-width: 2px !important;
    }

    .content .card .card-header {
        min-height: 50px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
        padding: 9px 14px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid #dbe4ee;
    }

    .content .card .card-title {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .content .card .card-title i {
        color: #0d6efd;
        font-size: 13px;
    }

    .content .card .card-body {
        padding: 14px;
        font-size: 12.5px;
    }

    .content .card .card-footer {
        padding: 10px 14px;
        background: #f8fafc;
        border-top: 1px solid #dbe4ee;
    }

    /* =========================================================
       IDENTIFICAÇÃO DO PACIENTE
       ========================================================= */

    .content .info-box {
        min-height: 72px;
        margin-bottom: 8px;
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        background: #fff !important;
        box-shadow: none;
        overflow: hidden;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .content .info-box:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 10px rgba(15, 23, 42, .06);
    }

    .content .info-box-icon {
        width: 48px;
        min-width: 48px;
        font-size: 16px;
        transition: transform .16s ease;
    }

    .content .info-box:hover .info-box-icon {
        transform: scale(1.05);
    }

    .content .info-box .info-box-content {
        min-width: 0;
        padding: 8px 10px;
    }

    .content .info-box .info-box-text {
        margin-bottom: 2px;
        color: #64748b;
        font-size: 10.5px;
        font-weight: 700;
        line-height: 1.3;
        text-transform: uppercase;
    }

    .content .info-box .info-box-number {
        color: #172554;
        font-size: 12.5px;
        font-weight: 700;
        line-height: 1.35;
        overflow-wrap: anywhere;
    }

    /* =========================================================
       ALERTAS
       ========================================================= */

    .content .alert {
        margin-bottom: 10px;
        padding: 9px 12px;
        border-radius: 7px;
        font-size: 12px;
        line-height: 1.4;
    }

    .content .alert strong {
        font-weight: 700;
    }

    /* =========================================================
       SITUAÇÃO DA BIÓPSIA / BLOCOS DE INFORMAÇÃO
       ========================================================= */

    .content .card .border.rounded {
        border-color: #dbe4ee !important;
        border-radius: 7px !important;
        background: #fff;
    }

    .content .card .border.rounded .small {
        color: #64748b !important;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.3;
    }

    .content .card .border.rounded .h5 {
        color: #334155;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.35;
    }

    .badge,
    .badge-lg {
        border-radius: 5px;
        padding: 5px 7px;
        font-size: 11px !important;
        font-weight: 700;
        line-height: 1.25;
    }

    /* =========================================================
       TABELAS
       ========================================================= */

    .content .table {
        margin-bottom: 0;
        color: #334155;
        font-size: 12.5px;
    }

    .content .table thead th {
        padding: 8px 9px;
        background: #eef4f9;
        color: #334155;
        border-top: 0;
        border-bottom: 1px solid #dbe4ee;
        font-size: 11.5px;
        font-weight: 700;
        line-height: 1.3;
        vertical-align: middle;
        white-space: nowrap;
    }

    .content .table tbody td {
        padding: 8px 9px;
        border-color: #e0e7ef;
        vertical-align: middle;
        line-height: 1.4;
    }

    .content .table tbody tr {
        transition: background-color .15s ease;
    }

    .content .table tbody tr:hover {
        background: #f8fbff;
    }

    .table-responsive {
        border-radius: 0 0 8px 8px;
    }

    /* =========================================================
       FORMULÁRIO DE ACOMPANHAMENTO
       ========================================================= */

    #formAcompanhamento label {
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
    }

    #formAcompanhamento .form-control,
    #formAcompanhamento select {
        min-height: 38px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        color: #334155;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    #formAcompanhamento .form-control:focus,
    #formAcompanhamento select:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .12);
    }

    .alerta-reavaliacao {
        display: block;
        padding: 9px 12px;
        border: 1px solid #f6d58a;
        border-left: 4px solid #f59e0b;
        border-radius: 6px;
        background: #fffbeb;
        color: #7c4a03;
        font-size: 11.5px;
        line-height: 1.45;
    }

    .alerta-reavaliacao-icon {
        color: #d97706;
        font-size: 15px;
        line-height: 1.3;
    }

    #formAcompanhamento textarea.form-control {
        min-height: 92px;
        resize: vertical;
    }

    #formAcompanhamento .form-text {
        color: #64748b !important;
        font-size: 11px;
        line-height: 1.4;
    }

    #formAcompanhamento .border-top {
        border-color: #dbe4ee !important;
    }

    #formAcompanhamento h5 {
        color: #173b68;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
    }

    #formAcompanhamento h5 i {
        color: #0d6efd;
    }

    #dadosBiopsiaRealizada {
        padding: 12px !important;
        border-color: #dbe4ee !important;
        border-radius: 7px !important;
        background: #f8fafc;
    }

    #formAcompanhamento .card-footer .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    #formAcompanhamento .card-footer .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    /* =========================================================
       HISTÓRICO DO ACOMPANHAMENTO
       ========================================================= */

    #accordionHistoricoAcompanhamento > .card {
        margin-bottom: 7px;
        border: 1px solid #dbe4ee !important;
        border-radius: 7px !important;
        box-shadow: none;
    }

    #accordionHistoricoAcompanhamento .card-header {
        min-height: 0;
        padding: 0;
        background: #f8fafc;
    }

    #accordionHistoricoAcompanhamento .btn-link {
        color: #173b68;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
    }

    #accordionHistoricoAcompanhamento .btn-link:hover {
        color: #0d6efd;
        background: #f1f7ff;
    }

    #accordionHistoricoAcompanhamento .card-body {
        padding: 12px !important;
        background: #fff;
    }

    #accordionHistoricoAcompanhamento .small {
        color: #64748b !important;
        font-size: 11px;
        line-height: 1.35;
    }

    #accordionHistoricoAcompanhamento .card-body strong {
        color: #334155;
        font-size: 12px;
        line-height: 1.4;
    }

    /* =========================================================
       EVOLUÇÕES
       ========================================================= */

    #cardEvolucoes .card-header {
        flex-wrap: wrap;
    }

    #btnNovaEvolucao {
        min-height: 36px;
        padding: 7px 12px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
    }

    #formNovaEvolucao {
        padding: 12px !important;
        border-color: #dbe4ee !important;
        border-radius: 7px !important;
        background: #f8fafc;
    }

    #formNovaEvolucao label {
        color: #334155;
        font-size: 12px;
        font-weight: 700;
    }

    #formNovaEvolucao textarea {
        min-height: 92px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.4;
    }

    #formNovaEvolucao .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
    }

    .prostata-timeline {
        position: relative;
    }

    .prostata-evolucao-item {
        position: relative;
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
    }

    .prostata-evolucao-marker {
        width: 32px;
        height: 32px;
        flex: 0 0 32px;
        margin-top: 2px;
        border-radius: 50%;
        background: #eaf3ff;
        color: #0d6efd;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 13px;
        transition: transform .16s ease;
    }

    .prostata-evolucao-item:hover .prostata-evolucao-marker {
        transform: scale(1.06);
    }

    .prostata-evolucao-card {
        flex: 1;
        min-width: 0;
        padding: 11px 12px;
        border: 1px solid #dbe4ee;
        border-radius: 8px;
        background: #fff;
        transition: box-shadow .16s ease, border-color .16s ease;
    }

    .prostata-evolucao-item:hover .prostata-evolucao-card {
        border-color: #cbd7e3;
        box-shadow: 0 4px 10px rgba(15, 23, 42, .06);
    }

    .prostata-evolucao-toggle {
        color: #173b68 !important;
        font-size: 12px;
        font-weight: 700;
        text-decoration: none !important;
    }

    .prostata-evolucao-toggle:hover {
        color: #0d6efd !important;
    }

    .prostata-evolucao-text {
        padding: 10px 11px;
        border-left: 3px solid #0d6efd;
        border-radius: 0 6px 6px 0;
        background: #f8fafc;
        color: #334155;
        font-size: 12px;
        line-height: 1.55;
        white-space: pre-line;
    }

    /* =========================================================
       RESPONSIVO
       ========================================================= */

    @media (max-width: 767.98px) {
        .prostata-page-header,
        .content-header > .d-flex {
            align-items: flex-start !important;
        }

        .prostata-page-header h1,
        .content-header h1 {
            font-size: 22px;
        }

        .prostata-page-header p,
        .content-header p {
            font-size: 11px;
        }

        .prostata-page-header .btn,
        .content-header .btn {
            width: 100%;
        }

        .content .card .card-header {
            padding: 9px 12px;
        }

        .content .card .card-body {
            padding: 12px;
        }

        .content .card .card-footer {
            padding: 10px 12px;
        }

        .content .info-box {
            min-height: 68px;
        }

        #formAcompanhamento .card-footer,
        #formNovaEvolucao .d-flex {
            gap: 7px;
        }

        #formAcompanhamento .card-footer .btn,
        #formNovaEvolucao .d-flex .btn {
            width: 100%;
            margin-right: 0 !important;
        }

        .prostata-evolucao-item {
            gap: 7px;
        }
    }

    @media (max-width: 575.98px) {
        .prostata-page-header h1,
        .content-header h1 {
            font-size: 20px;
        }

        .prostata-page-header h1 i,
        .content-header h1 i {
            font-size: 16px;
        }

        .content .card .card-title {
            font-size: 14px;
        }

        .content .table {
            font-size: 12px;
        }

        .content .table thead th {
            font-size: 11px;
        }

        .prostata-evolucao-marker {
            width: 28px;
            height: 28px;
            flex-basis: 28px;
            font-size: 11px;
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
                    $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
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
                    $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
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
                    $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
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
                        $('#campoDataResultadoImunoHistoquimico').removeClass('d-none');
                        $('#data_resultado_imuno_histoquimico')
                            .prop('disabled', false)
                            .prop('required', false);
                    } else {
                        $('#campoDataImunoHistoquimico').addClass('d-none');
                        $('#data_imuno_histoquimico')
                            .prop('disabled', true)
                            .prop('required', false)
                            .val('');
                        $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                        $('#data_resultado_imuno_histoquimico')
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
                    $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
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

            // A Data Resultado Biópsia deve ser selecionada pelo calendário.
            // Impede a digitação manual para evitar que ano/mês/dia sejam resetados.
            $('#data_resultado_biopsia').on('click', function () {
                if (this.disabled) {
                    return;
                }

                if (typeof this.showPicker === 'function') {
                    this.showPicker();
                }
            });

            $('#data_resultado_biopsia').on('keydown paste', function (event) {
                event.preventDefault();
            });

            $('#data_resultado_biopsia').on('blur', function () {
                const dataSelecionada = $(this).val();
                const dataMinimaResultado = @json($dataMinimaResultadoBiopsia);

                // Não valida enquanto a data estiver incompleta.
                if (!/^\d{4}-\d{2}-\d{2}$/.test(dataSelecionada)) {
                    return;
                }

                if (dataMinimaResultado && dataSelecionada < dataMinimaResultado) {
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
                    $('#campoDataResultadoImunoHistoquimico').removeClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
                        .prop('disabled', false)
                        .prop('required', false);
                } else {
                    $('#campoDataImunoHistoquimico').addClass('d-none');
                    $('#data_imuno_histoquimico')
                        .prop('disabled', true)
                        .prop('required', false)
                        .val('');
                    $('#campoDataResultadoImunoHistoquimico').addClass('d-none');
                    $('#data_resultado_imuno_histoquimico')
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

                    // A confirmação da alta será exibida ao salvar o formulário.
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
                const dataEnvioImuno = $('#data_imuno_histoquimico').val();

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

                $('#data_imuno_histoquimico').attr(
                    'min',
                    retornoEspecialidade || ''
                );

                $('#data_resultado_imuno_histoquimico').attr(
                    'min',
                    dataEnvioImuno || ''
                );
            }

            $('#solicitado_em').on('change input', function () {
                atualizarAgendamentoOncologia();
                atualizarMinimosDatas();
            });

            // A Data Resultado Biópsia não deve ter o atributo min
            // recalculado durante a digitação, pois o controle nativo
            // de data pode zerar mês e dia enquanto o ano é informado.
            $('#data_resultado_biopsia').on('change', function () {
                atualizarMinimosDatas();
            });

            $('#retorno_especialidade').on('change input', function () {
                atualizarMinimosDatas();
            });

            $('#data_imuno_histoquimico').on('change', function () {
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

            /*
             * Retorno específico do Imuno-histoquímico:
             * o paciente volta exatamente para a etapa em que parou.
             * A Data de envio ao Laboratório permanece preenchida e
             * somente a Data do resultado fica pendente para preenchimento.
             */
            if (@json($retomarImunoPendente)) {
                $('#realizou_biopsia').val('1');
                $('#dadosBiopsiaRealizada').removeClass('d-none');
                $('#data_resultado_biopsia').prop('disabled', false);

                $('#retorno_especialidade').prop('disabled', false);
                $('#presenca').prop('disabled', false);
                $('#resultado_biopsia').prop('disabled', false).val('inconclusivo');

                $('#campoOncologia').addClass('d-none');
                $('#oncologia').prop('disabled', true);
                $('#campoSolicitadoEm').addClass('d-none');
                $('#solicitado_em').prop('disabled', true);
                $('#campoAgendadoOncologia').addClass('d-none');
                $('#agendado_oncologia').prop('disabled', true);

                $('#camposResultadoInconclusivo').removeClass('d-none');
                $('#imuno_histoquimico')
                    .prop('disabled', false)
                    .prop('checked', true);

                $('#campoDataImunoHistoquimico').removeClass('d-none');
                $('#data_imuno_histoquimico')
                    .prop('disabled', false)
                    .prop('required', true);

                $('#campoDataResultadoImunoHistoquimico').removeClass('d-none');
                $('#data_resultado_imuno_histoquimico')
                    .prop('disabled', false)
                    .prop('required', false);
            }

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

                if ($(this).val() === 'inativo_reavaliacao') {
                    $('#alertaReavaliacao').removeClass('d-none');
                    $('#alertaReavaliacao').find('strong').first().next().text(' ao selecionar Inativo por reavaliação, o paciente será retirado da fila de Acompanhamento e passará para a Fila de Reavaliação.');
                } else if ($(this).val() === 'inativo_reavaliacao_imuno') {
                    $('#alertaReavaliacao').removeClass('d-none');
                    $('#alertaReavaliacao').find('div').last().html('<strong>Atenção:</strong> ao selecionar <strong>Inativo por reavaliação - Imuno-histoquímico</strong>, o paciente será retirado da fila de Acompanhamento e passará para a <strong>Fila de Reavaliação</strong> com motivo <strong>Imuno-histoquímico</strong>.');
                } else {
                    $('#alertaReavaliacao').addClass('d-none');
                }
            });

            // Mantém o aviso visível caso o formulário seja carregado
            // com qualquer status de reavaliação já selecionado.
            if ($('#status_paciente').val() === 'inativo_reavaliacao'
                || $('#status_paciente').val() === 'inativo_reavaliacao_imuno') {
                $('#alertaReavaliacao').removeClass('d-none');
            }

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
                    $('#data_imuno_histoquimico').val()
                    && !$('#data_resultado_imuno_histoquimico').val()
                    && statusPaciente !== 'inativo_reavaliacao_imuno'
                ) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Status obrigatório',
                            text: 'Ao preencher a Data de envio ao Laboratório, selecione o status "Inativo por reavaliação - Imuno-histoquímico".',
                            confirmButtonText: 'OK'
                        });
                    }

                    $('#status_paciente').focus();
                    return false;
                }

                if (
                    (statusPaciente === 'inativo_reavaliacao'
                    || statusPaciente === 'inativo_reavaliacao_imuno')
                    && !confirmacaoReavaliacaoEmAndamento
                ) {
                    if (typeof Swal === 'undefined') {
                        return false;
                    }

                    const ehReavaliacaoImuno = statusPaciente === 'inativo_reavaliacao_imuno';

                    Swal.fire({
                        icon: 'warning',
                        title: ehReavaliacaoImuno
                            ? 'Enviar para Reavaliação por Imuno-histoquímico?'
                            : 'Enviar para Reavaliação?',
                        text: ehReavaliacaoImuno
                            ? 'Ao salvar, o paciente será retirado do Acompanhamento e enviado para a Fila de Reavaliação com motivo Imuno-histoquímico.'
                            : 'Ao salvar, o paciente será retirado do Acompanhamento e enviado para a fila de Reavaliação.',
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
                            text: 'Informe a data de envio do imuno-histoquímico ao laboratório antes de salvar.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                const dataEnvioImuno = $('#data_imuno_histoquimico').val();
                const dataResultadoImuno = $('#data_resultado_imuno_histoquimico').val();

                if (
                    dataEnvioImuno
                    && retornoEspecialidade
                    && dataEnvioImuno < retornoEspecialidade
                ) {
                    $('#data_imuno_histoquimico').focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A data de envio ao laboratório não pode ser anterior à data do retorno com a especialidade.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                if (
                    dataEnvioImuno
                    && dataResultadoImuno
                    && dataResultadoImuno < dataEnvioImuno
                ) {
                    $('#data_resultado_imuno_histoquimico').focus();

                    if (typeof Swal !== 'undefined') {
                        Swal.fire({
                            icon: 'warning',
                            title: 'Data inválida',
                            text: 'A data do resultado do imuno-histoquímico não pode ser anterior à data de envio ao laboratório.',
                            confirmButtonText: 'OK'
                        });
                    }

                    return false;
                }

                if (realizou === '0' && !$('#motivo_nao_realizacao').val()) {
                    $('#motivo_nao_realizacao').focus();
                    return false;
                }

                /*
                 * Confirma a alta somente depois das validações existentes.
                 * A confirmação é exibida no salvamento, não apenas quando
                 * o campo Oncologia é alterado. Reavaliação mantém seu fluxo próprio.
                 */
                const ehAltaPorNaoEncaminhamento = $('#oncologia').val() === 'nao';
                const ehAltaPorOncologia = $('#oncologia').val() === 'sim' && !!agendadoOncologia;
                const ehAlta = ehAltaPorNaoEncaminhamento || ehAltaPorOncologia;

                if (ehAlta && !confirmacaoSalvamentoEmAndamento) {
                    if (typeof Swal === 'undefined') {
                        return true;
                    }

                    Swal.fire({
                        icon: 'warning',
                        title: ehAltaPorOncologia ? 'Confirmar alta por Oncologia?' : 'Confirmar alta do paciente?',
                        text: ehAltaPorOncologia
                            ? 'O agendamento da Oncologia será gravado e o paciente será retirado do Acompanhamento e encaminhado para o Relatório de Alta.'
                            : 'Ao confirmar, o paciente será inativado por Alta, retirado do Acompanhamento e encaminhado para o Relatório de Alta.',
                        showCancelButton: true,
                        confirmButtonText: 'Sim, confirmar alta',
                        cancelButtonText: 'Voltar e revisar',
                        confirmButtonColor: '#dc3545',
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
