@extends('adminlte::page')

@section('title', 'Regulação - Protocolo de Próstata')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-clipboard-check mr-2"></i>
                Regulação - Protocolo de Próstata
            </h1>

            <p class="text-muted mb-0">
                Acompanhamento da regulação do paciente
            </p>
        </div>

        <div class="mt-2 mt-md-0">
            <a href="{{ route('protocolos.prostata.regulacao.index') }}"
               class="btn btn-secondary">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

    {{-- MENSAGENS --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>
            {{ session('error') }}

            <button type="button"
                    class="close"
                    data-dismiss="alert"
                    aria-label="Fechar">
                <span aria-hidden="true">&times;</span>
            </button>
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


    {{-- ========================================================= --}}
    {{-- DADOS DO PACIENTE                                         --}}
    {{-- ========================================================= --}}

    <div class="card card-primary">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-injured mr-2"></i>
                Dados do Paciente
            </h3>
        </div>

        <div class="card-body">

            <div class="row">

                {{-- PACIENTE --}}
                <div class="col-12 col-md-6 mb-3">

                    <label>Paciente</label>

                    <div class="form-control bg-light">
                        {{ $acompanhamento->paciente->paciente ?? 'Não informado' }}
                    </div>

                </div>


                {{-- CPF --}}
                <div class="col-12 col-md-3 mb-3">

                    <label>CPF</label>

                    <div class="form-control bg-light">
                        {{ $acompanhamento->paciente->cpf ?? '-' }}
                    </div>

                </div>


                {{-- CNS --}}
                <div class="col-12 col-md-3 mb-3">

                    <label>CNS</label>

                    <div class="form-control bg-light">
                        {{ $acompanhamento->paciente->cartaosus ?? '-' }}
                    </div>

                </div>


                {{-- DATA DE INÍCIO --}}
                <div class="col-12 col-md-4 mb-3">

                    <label>Data de início</label>

                    <div class="form-control bg-light">
                        {{ optional($acompanhamento->data_inicio)->format('d/m/Y H:i') }}
                    </div>

                </div>


                {{-- ANTICOAGULANTE --}}
                <div class="col-12 col-md-8 mb-3">

                    <label>Anticoagulante</label>

                    <div class="form-control bg-light">

                        @if($acompanhamento->usa_anticoagulante)

                            <span class="badge badge-danger mr-2">
                                SIM
                            </span>

                            <strong>
                                {{ $acompanhamento->anticoagulante ?: 'Não informado' }}
                            </strong>

                            @if($acompanhamento->observacao_anticoagulante)

                                <span class="text-muted ml-2">
                                    — {{ $acompanhamento->observacao_anticoagulante }}
                                </span>

                            @endif

                        @else

                            <span class="badge badge-success">
                                NÃO
                            </span>

                        @endif

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- REGISTRAR CONTATO                                        --}}
    {{-- ========================================================= --}}

    <div class="card card-info">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-phone-alt mr-2"></i>
                Registrar Contato
            </h3>

        </div>


        <form method="POST"
              action="{{ route(
                  'protocolos.prostata.regulacao.contato',
                  $acompanhamento
              ) }}">

            @csrf

            <div class="card-body">

                <div class="row">

                    {{-- TIPO DE CONTATO --}}
                    <div class="col-12 col-md-4 mb-3">

                        <label for="tipo_contato">
                            Tipo de contato
                            <span class="text-danger">*</span>
                        </label>

                        <select name="tipo_contato"
                                id="tipo_contato"
                                class="form-control"
                                required>

                            <option value="">
                                Selecione...
                            </option>

                            <option value="ligacao"
                                {{ old('tipo_contato') === 'ligacao' ? 'selected' : '' }}>
                                Ligação
                            </option>

                            <option value="asas"
                                {{ old('tipo_contato') === 'asas' ? 'selected' : '' }}>
                                ASAS
                            </option>

                            <option value="sms"
                                {{ old('tipo_contato') === 'sms' ? 'selected' : '' }}>
                                SMS
                            </option>

                            <option value="e_saude"
                                {{ old('tipo_contato') === 'e_saude' ? 'selected' : '' }}>
                                E-Saúde
                            </option>

                            <option value="agenda_facil"
                                {{ old('tipo_contato') === 'agenda_facil' ? 'selected' : '' }}>
                                Agenda Fácil
                            </option>

                            <option value="assistencia_social"
                                {{ old('tipo_contato') === 'assistencia_social' ? 'selected' : '' }}>
                                Assistência Social
                            </option>

                        </select>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-12 col-md-4 mb-3">

                        <label for="status_contato">
                            Status do contato
                            <span class="text-danger">*</span>
                        </label>

                        <select name="status_contato"
                                id="status_contato"
                                class="form-control"
                                required>

                            <option value="">
                                Selecione...
                            </option>

                            <option value="confirmado"
                                {{ old('status_contato') === 'confirmado' ? 'selected' : '' }}>
                                Confirmado
                            </option>

                            <option value="cancelado"
                                {{ old('status_contato') === 'cancelado' ? 'selected' : '' }}>
                                Cancelou
                            </option>

                            <option value="nao_respondeu"
                                {{ old('status_contato') === 'nao_respondeu' ? 'selected' : '' }}>
                                Não respondeu
                            </option>

                        </select>

                    </div>


                    {{-- CONFIRMADO POR --}}
                    <div class="col-12 col-md-4 mb-3"
                         id="campoConfirmadoPor"
                         style="display: none;">

                        <label for="confirmado_por">
                            Confirmado por
                            <span class="text-danger">*</span>
                        </label>

                        <input type="text"
                               name="confirmado_por"
                               id="confirmado_por"
                               class="form-control"
                               maxlength="255"
                               value="{{ old('confirmado_por') }}"
                               placeholder="Nome de quem confirmou">

                    </div>


                    {{-- DETALHE --}}
                    <div class="col-12 mb-3">

                        <label for="detalhe_contato">
                            Detalhe do contato
                        </label>

                        <textarea name="detalhe_contato"
                                  id="detalhe_contato"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Detalhes do contato">{{ old('detalhe_contato') }}</textarea>

                    </div>


                    {{-- OBSERVAÇÃO --}}
                    <div class="col-12 mb-3">

                        <label for="observacao">
                            Observação
                        </label>

                        <textarea name="observacao"
                                  id="observacao"
                                  class="form-control"
                                  rows="2"
                                  placeholder="Observações">{{ old('observacao') }}</textarea>

                    </div>

                </div>

            </div>


            <div class="card-footer text-right">

                <button type="submit"
                        class="btn btn-primary">

                    <i class="fas fa-save mr-1"></i>
                    Registrar contato

                </button>

            </div>

        </form>

    </div>


    {{-- ========================================================= --}}
    {{-- HISTÓRICO DE CONTATOS                                    --}}
    {{-- ========================================================= --}}

    <div class="card card-secondary">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-history mr-2"></i>
                Histórico de Contatos
            </h3>

        </div>


        <div class="card-body">

            @if($contatos->count())

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead>

                            <tr>

                                <th>Data</th>
                                <th>Tipo</th>
                                <th>Status</th>
                                <th>Confirmado por</th>
                                <th>Detalhe</th>
                                <th>Observação</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($contatos as $contato)

                                @php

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
                                        'cancelado' => 'Cancelou',
                                        'nao_respondeu' => 'Não respondeu',
                                    ];

                                @endphp


                                <tr>

                                    <td>
                                        {{ optional($contato->created_at)->format('d/m/Y H:i') }}
                                    </td>


                                    <td>
                                        {{ $tiposContato[$contato->tipo_contato] ?? $contato->tipo_contato }}
                                    </td>


                                    <td>

                                        @if($contato->status_contato === 'confirmado')

                                            <span class="badge badge-success">
                                                Confirmado
                                            </span>

                                        @elseif($contato->status_contato === 'cancelado')

                                            <span class="badge badge-danger">
                                                Cancelou
                                            </span>

                                        @else

                                            <span class="badge badge-warning">
                                                Não respondeu
                                            </span>

                                        @endif

                                    </td>


                                    <td>
                                        {{ $contato->confirmado_por ?: '-' }}
                                    </td>


                                    <td>
                                        {{ $contato->detalhe_contato ?: '-' }}
                                    </td>


                                    <td>
                                        {{ $contato->observacao ?: '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            @else

                <div class="text-center text-muted py-4">

                    <i class="fas fa-phone-slash fa-2x mb-2"></i>

                    <p class="mb-0">
                        Nenhum contato registrado.
                    </p>

                </div>

            @endif

        </div>

    </div>


    {{-- ========================================================= --}}
    {{-- BIÓPSIA                                                   --}}
    {{-- ========================================================= --}}

    <div class="card card-warning">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-calendar-check mr-2"></i>
                Biópsia
            </h3>

        </div>


        <form method="POST"
              action="{{ route(
                  'protocolos.prostata.regulacao.biopsia',
                  $acompanhamento
              ) }}">

            @csrf

            <div class="card-body">

                <div class="row">

                    {{-- DATA AGENDAMENTO --}}
                    <div class="col-12 col-md-6 mb-3">

                        <label for="data_agendamento">
                            Data e horário da biópsia
                            <span class="text-danger">*</span>
                        </label>

                        <input type="datetime-local"
                               name="data_agendamento"
                               id="data_agendamento"
                               class="form-control"
                               value="{{ old(
                                   'data_agendamento',
                                   $biopsiaAtual && $biopsiaAtual->data_agendamento
                                       ? $biopsiaAtual->data_agendamento->format('Y-m-d\TH:i')
                                       : ''
                               ) }}"
                               required>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-12 col-md-6 mb-3">

                        <label>
                            Status
                        </label>

                        <div class="form-control bg-light">

                            @if($biopsiaAtual && $biopsiaAtual->data_agendamento)

                                @if(
                                    $biopsiaAtual->data_agendamento->isPast()
                                    && is_null($biopsiaAtual->realizou_biopsia)
                                )

                                    <span class="badge badge-danger">
                                        Biópsia pendente / data ultrapassada
                                    </span>

                                @else

                                    <span class="badge badge-success">
                                        Biópsia agendada
                                    </span>

                                @endif

                            @else

                                <span class="badge badge-secondary">
                                    Aguardando agendamento
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- OBSERVAÇÃO --}}
                    <div class="col-12 mb-3">

                        <label for="observacao_biopsia">
                            Observação
                        </label>

                        <textarea name="observacao"
                                  id="observacao_biopsia"
                                  class="form-control"
                                  rows="3"
                                  placeholder="Observações sobre o agendamento">{{ old(
                                      'observacao',
                                      $biopsiaAtual->observacao ?? ''
                                  ) }}</textarea>

                    </div>

                </div>

            </div>


            <div class="card-footer text-right">

                <button type="submit"
                        class="btn btn-warning">

                    <i class="fas fa-calendar-plus mr-1"></i>
                    Salvar agendamento

                </button>

            </div>

        </form>

    </div>


    {{-- ========================================================= --}}
    {{-- RETIRADA DA GUIA                                          --}}
    {{-- ========================================================= --}}

    @if($biopsiaAtual && $biopsiaAtual->data_agendamento)

        <div class="card card-success">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-file-medical mr-2"></i>
                    Retirada da Guia
                </h3>

            </div>


            <form method="POST"
                  action="{{ route(
                      'protocolos.prostata.regulacao.retirada-guia',
                      [
                          'acompanhamento' => $acompanhamento,
                          'biopsia' => $biopsiaAtual->id,
                      ]
                  ) }}">

                @csrf
                @method('PUT')

                <div class="card-body">

                    <div class="row">

                        {{-- DATA RETIRADA --}}
                        <div class="col-12 col-md-6">

                            <label for="data_retirada_guia">
                                Data da retirada da guia
                                <span class="text-danger">*</span>
                            </label>

                            <input type="datetime-local"
                                   name="data_retirada_guia"
                                   id="data_retirada_guia"
                                   class="form-control"
                                   value="{{ $biopsiaAtual->data_retirada_guia
                                       ? $biopsiaAtual->data_retirada_guia->format('Y-m-d\TH:i')
                                       : '' }}"
                                   required>

                        </div>


                        {{-- SITUAÇÃO --}}
                        <div class="col-12 col-md-6">

                            <label>
                                Situação
                            </label>

                            <div class="form-control bg-light">

                                @if($biopsiaAtual->data_retirada_guia)

                                    <span class="badge badge-success">
                                        Guia retirada
                                    </span>

                                    <span class="ml-2">
                                        {{ $biopsiaAtual->data_retirada_guia->format('d/m/Y H:i') }}
                                    </span>

                                @else

                                    <span class="badge badge-warning">
                                        Aguardando retirada da guia
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>


                <div class="card-footer text-right">

                    <button type="submit"
                            class="btn btn-success">

                        <i class="fas fa-save mr-1"></i>
                        Salvar retirada da guia

                    </button>

                </div>

            </form>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- RESULTADO DA BIÓPSIA                                     --}}
    {{-- ========================================================= --}}

    @if($biopsiaAtual && $biopsiaAtual->data_agendamento)

        <div class="card card-dark">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-microscope mr-2"></i>
                    Resultado da Biópsia
                </h3>

            </div>


            <div class="card-body">

                <div class="row">

                    {{-- DATA AGENDADA --}}
                    <div class="col-12 col-md-4">

                        <label>
                            Data agendada
                        </label>

                        <div class="form-control bg-light">

                            {{ optional($biopsiaAtual->data_agendamento)
                                ->format('d/m/Y H:i') }}

                        </div>

                    </div>


                    {{-- DATA RETIRADA --}}
                    <div class="col-12 col-md-4">

                        <label>
                            Data retirada da guia
                        </label>

                        <div class="form-control bg-light">

                            @if($biopsiaAtual->data_retirada_guia)

                                {{ $biopsiaAtual->data_retirada_guia
                                    ->format('d/m/Y H:i') }}

                            @else

                                <span class="text-muted">
                                    Ainda não informada
                                </span>

                            @endif

                        </div>

                    </div>


                    {{-- REALIZOU --}}
                    <div class="col-12 col-md-4">

                        <label>
                            Realizou biópsia?
                        </label>

                        <div class="form-control bg-light">

                            @if(is_null($biopsiaAtual->realizou_biopsia))

                                <span class="badge badge-warning">
                                    Ainda não informado
                                </span>

                            @elseif($biopsiaAtual->realizou_biopsia)

                                <span class="badge badge-success">
                                    Sim
                                </span>

                            @else

                                <span class="badge badge-danger">
                                    Não
                                </span>

                            @endif

                        </div>

                    </div>

                </div>


                {{-- MOTIVO --}}
                @if(
                    !$biopsiaAtual->realizou_biopsia
                    && $biopsiaAtual->motivo_nao_realizacao
                )

                    <div class="mt-3">

                        <label>
                            Motivo da não realização
                        </label>

                        <div class="form-control bg-light">

                            @php

                                $motivos = [
                                    'obito' => 'Óbito',
                                    'recusa_tratamento' => 'Recusa do tratamento',
                                    'sem_condicoes_clinicas' => 'Sem condições clínicas',
                                    'acompanhamento_outro_servico' => 'Acompanhamento em outro serviço',
                                    'nao_compareceu' => 'Não compareceu',
                                ];

                            @endphp

                            {{
                                $motivos[$biopsiaAtual->motivo_nao_realizacao]
                                ?? $biopsiaAtual->motivo_nao_realizacao
                            }}

                        </div>

                    </div>

                @endif


                {{-- OBSERVAÇÃO --}}
                @if($biopsiaAtual->observacao)

                    <div class="mt-3">

                        <label>
                            Observação
                        </label>

                        <div class="form-control bg-light"
                             style="height:auto; min-height:70px;">

                            {{ $biopsiaAtual->observacao }}

                        </div>

                    </div>

                @endif

            </div>

        </div>

    @endif


    {{-- ========================================================= --}}
    {{-- HISTÓRICO DE BIÓPSIAS                                    --}}
    {{-- ========================================================= --}}

    @if($biopsias->count() > 1)

        <div class="card card-secondary">

            <div class="card-header">

                <h3 class="card-title">
                    <i class="fas fa-history mr-2"></i>
                    Histórico de Biópsias
                </h3>

            </div>


            <div class="card-body">

                <div class="table-responsive">

                    <table class="table table-bordered table-striped table-hover">

                        <thead>

                            <tr>

                                <th>Agendamento</th>
                                <th>Retirada da guia</th>
                                <th>Realizou</th>
                                <th>Motivo</th>
                                <th>Observação</th>

                            </tr>

                        </thead>


                        <tbody>

                            @foreach($biopsias as $biopsia)

                                <tr>

                                    <td>
                                        {{
                                            $biopsia->data_agendamento
                                                ? $biopsia->data_agendamento->format('d/m/Y H:i')
                                                : '-'
                                        }}
                                    </td>

                                    <td>
                                        {{
                                            $biopsia->data_retirada_guia
                                                ? $biopsia->data_retirada_guia->format('d/m/Y H:i')
                                                : '-'
                                        }}
                                    </td>


                                    <td>

                                        @if(is_null($biopsia->realizou_biopsia))

                                            <span class="badge badge-warning">
                                                Não informado
                                            </span>

                                        @elseif($biopsia->realizou_biopsia)

                                            <span class="badge badge-success">
                                                Sim
                                            </span>

                                        @else

                                            <span class="badge badge-danger">
                                                Não
                                            </span>

                                        @endif

                                    </td>


                                    <td>

                                        @php

                                            $motivosHistorico = [
                                                'obito' => 'Óbito',
                                                'recusa_tratamento' => 'Recusa do tratamento',
                                                'sem_condicoes_clinicas' => 'Sem condições clínicas',
                                                'acompanhamento_outro_servico' => 'Acompanhamento em outro serviço',
                                                'nao_compareceu' => 'Não compareceu',
                                            ];

                                        @endphp

                                        {{
                                            $motivosHistorico[$biopsia->motivo_nao_realizacao]
                                            ?? $biopsia->motivo_nao_realizacao
                                            ?? '-'
                                        }}

                                    </td>


                                    <td>
                                        {{ $biopsia->observacao ?: '-' }}
                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>

        </div>

    @endif

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(function () {

    function atualizarConfirmadoPor() {

        const status = $('#status_contato').val();
        const campo = $('#campoConfirmadoPor');
        const input = $('#confirmado_por');

        /*
         * O campo somente aparece quando o contato foi:
         *
         * - Confirmado
         * - Cancelou
         *
         * Para "Não respondeu", o campo fica oculto.
         */
        if (status === 'confirmado' || status === 'cancelado') {

            campo.show();
            input.prop('required', true);

        } else {

            campo.hide();
            input.prop('required', false);
            input.val('');
        }
    }

    $('#status_contato').on('change', function () {
        atualizarConfirmadoPor();
    });

    /*
     * Executa ao carregar a página para respeitar
     * o valor selecionado após uma validação com erro.
     */
    atualizarConfirmadoPor();

    /*
     * Confirmação com SweetAlert para todos os formulários
     * que possuem ação de salvamento nesta tela:
     * - Registrar contato
     * - Salvar agendamento
     * - Salvar retirada da guia
     */
    $('form').on('submit', function (event) {
        const form = this;

        // Evita abrir a confirmação novamente após a confirmação.
        if ($(form).data('sweetalert-confirmado')) {
            return;
        }

        event.preventDefault();

        const botao = $(form).find('button[type="submit"]').first();
        const textoBotao = botao.text().trim();

        if (typeof Swal !== 'undefined') {
            Swal.fire({
                icon: 'question',
                title: 'Confirmar salvamento?',
                text: 'Deseja realmente salvar este registro?',
                showCancelButton: true,
                confirmButtonText: 'Sim, salvar',
                cancelButtonText: 'Cancelar',
                confirmButtonColor: '#007bff',
                cancelButtonColor: '#6c757d'
            }).then(function (result) {
                if (result.isConfirmed) {
                    $(form).data('sweetalert-confirmado', true);
                    botao.prop('disabled', true);
                    form.submit();
                }
            });
        } else {
            // SweetAlert2 é obrigatório nesta tela.
            // Se não estiver carregado, não envia o formulário silenciosamente.
            return;
        }
    });

});
</script>

@if(session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Registro salvo!',
                    text: @json(session('success')),
                    confirmButtonText: 'OK',
                    confirmButtonColor: '#007bff'
                });
            }
        });
    </script>
@endif

@stop