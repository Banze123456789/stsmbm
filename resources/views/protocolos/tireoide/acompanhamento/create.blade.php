@extends('adminlte::page')

@section('title', 'Novo Paciente - Protocolo de Tireoide')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>
            <h1 class="mb-1">
                <i class="fas fa-user-plus mr-2"></i>
                Novo Paciente
            </h1>

            <p class="text-muted mb-0">
                Inserção de paciente no Protocolo de Tireoide
            </p>
        </div>

    </div>

@stop


@section('content')

    {{-- MENSAGENS DE ERRO --}}
    @if(session('error'))
        <div class="alert alert-danger">
            <i class="fas fa-exclamation-circle mr-1"></i>
            {{ session('error') }}
        </div>
    @endif


    {{-- ERROS DE VALIDAÇÃO --}}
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


    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-clipboard-list mr-1"></i>
                Cadastro de Acompanhamento
            </h3>

        </div>


        <form method="POST"
              action="{{ route('protocolos.tireoide.store') }}"
              id="formProtocoloTireoide">

            @csrf


            <div class="card-body">

                <div class="row">

                    {{-- DATA DE INÍCIO --}}
                    <div class="col-12 col-md-4">

                        <div class="form-group">

                            <label for="data_inicio">
                                Data de início
                            </label>

                            <div class="input-group">

                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-calendar-alt"></i>
                                    </span>
                                </div>

                                <input type="date"
                                       class="form-control"
                                       id="data_inicio"
                                       name="data_inicio"
                                       value="{{ old('data_inicio', now()->format('Y-m-d')) }}"
                                       required>

                            </div>

                            <small class="form-text text-muted">
                                Informe a data em que o paciente foi inserido no protocolo.
                            </small>

                        </div>

                    </div>

                </div>


                <hr>


                {{-- PACIENTE --}}
                <div class="row">

                    <div class="col-12">

                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user mr-1"></i>
                            Paciente
                        </h5>

                    </div>


                    <div class="col-12 col-lg-8">

                        <div class="form-group paciente-tireoide-container">

                            <label for="paciente">

                                Paciente

                                <span class="text-danger">*</span>

                            </label>

                            <div class="input-group">

                                <div class="input-group-prepend">
                                    <span class="input-group-text">
                                        <i class="fas fa-search"></i>
                                    </span>
                                </div>

                                <input type="text"
                                       class="form-control"
                                       id="paciente"
                                       name="paciente"
                                       value="{{ old('paciente') }}"
                                       placeholder="Digite o nome, Cartão SUS ou CPF"
                                       autocomplete="off">

                            </div>

                            <input type="hidden"
                                   name="idpaciente"
                                   id="idpaciente"
                                   value="{{ old('idpaciente') }}">

                            <small class="form-text text-muted">
                                Digite pelo menos parte do nome, Cartão SUS ou CPF para localizar o paciente.
                            </small>

                        </div>

                    </div>

                </div>


                {{-- DADOS DO PACIENTE SELECIONADO --}}
                <div class="row"
                     id="dadosPaciente"
                     style="display: none;">

                    <div class="col-12">

                        <div class="callout callout-info">

                            <h5>
                                <i class="fas fa-user-check mr-1"></i>
                                Paciente selecionado
                            </h5>

                            <div class="row">

                                <div class="col-12 col-md-6">

                                    <strong>Nome:</strong>

                                    <span id="pacienteNome">
                                        -
                                    </span>

                                </div>


                                <div class="col-12 col-md-3">

                                    <strong>CNS:</strong>

                                    <span id="pacienteCns">
                                        -
                                    </span>

                                </div>


                                <div class="col-12 col-md-3">

                                    <strong>CPF:</strong>

                                    <span id="pacienteCpf">
                                        -
                                    </span>

                                </div>


                                <div class="col-12 col-md-3">

                                    <strong>Nascimento:</strong>

                                    <span id="pacienteNascimento">
                                        -
                                    </span>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <hr>


                {{-- ANTICOAGULANTE --}}
                <div class="row">

                    <div class="col-12">

                        <h5 class="text-primary mb-3">
                            <i class="fas fa-pills mr-1"></i>
                            Uso de Anticoagulante
                        </h5>

                    </div>


                    <div class="col-12 col-md-4">

                        <div class="form-group">

                            <label for="usa_anticoagulante">
                                Faz uso de anticoagulante?
                                <span class="text-danger">*</span>
                            </label>

                            <select name="usa_anticoagulante"
                                    id="usa_anticoagulante"
                                    class="form-control"
                                    required>

                                <option value="">
                                    -- Selecione --
                                </option>

                                <option value="0"
                                    {{ old('usa_anticoagulante') === '0' ? 'selected' : '' }}>
                                    Não
                                </option>

                                <option value="1"
                                    {{ old('usa_anticoagulante') === '1' ? 'selected' : '' }}>
                                    Sim
                                </option>

                            </select>

                        </div>

                    </div>


                    <div class="col-12 col-md-8"
                         id="dadosAnticoagulante"
                         style="display: none;">

                        <div class="row">

                            {{-- QUAL ANTICOAGULANTE --}}
                            <div class="col-12 col-md-6">

                                <div class="form-group">

                                    <label for="anticoagulante">
                                        Qual anticoagulante?
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="text"
                                           class="form-control"
                                           id="anticoagulante"
                                           name="anticoagulante"
                                           value="{{ old('anticoagulante') }}"
                                           maxlength="255"
                                           placeholder="Informe o nome do anticoagulante">

                                </div>

                            </div>


                            {{-- OBSERVAÇÃO --}}
                            <div class="col-12">

                                <div class="form-group">

                                    <label for="observacao_anticoagulante">
                                        Observação sobre o anticoagulante
                                    </label>

                                    <textarea class="form-control"
                                              id="observacao_anticoagulante"
                                              name="observacao_anticoagulante"
                                              rows="3"
                                              placeholder="Informe alguma observação relevante, se necessário.">{{ old('observacao_anticoagulante') }}</textarea>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>


                <hr>


                {{-- PROFISSIONAL --}}
                <div class="row">

                    <div class="col-12">

                        <h5 class="text-primary mb-3">
                            <i class="fas fa-user-md mr-1"></i>
                            Profissional responsável
                        </h5>

                    </div>


                    <div class="col-12 col-lg-8">

                        <div class="form-group">

                            <label for="id_colab">

                                Profissional

                                <span class="text-danger">*</span>

                            </label>

                            <select name="id_colab"
                                    id="id_colab"
                                    class="form-control">

                                <option value="">
                                    -- Selecione o profissional --
                                </option>

                                @foreach($profissionais ?? [] as $profissional)

                                    <option value="{{ $profissional->id_colab }}"
                                        {{ old('id_colab') == $profissional->id_colab ? 'selected' : '' }}>

                                        {{ $profissional->nome }}

                                        @if(!empty($profissional->especialidade))
                                            — {{ $profissional->especialidade }}
                                        @endif

                                    </option>

                                @endforeach

                            </select>

                            <small class="form-text text-muted">
                                São apresentados somente profissionais de Endocrinologia ou Cirurgia de Cabeça e Pescoço, ativos e vinculados à unidade do usuário.
                            </small>

                        </div>

                    </div>

                </div>


                {{-- EVOLUÇÃO INICIAL --}}
                <div class="row">
                    <div class="col-12">
                        <h5 class="text-primary mb-3">
                            <i class="fas fa-notes-medical mr-1"></i>
                            Evolução
                        </h5>
                    </div>

                    <div class="col-12 col-lg-8">
                        <div class="form-group">
                            <label for="evolucao">
                                Evolução inicial
                                <small class="text-muted">(opcional)</small>
                            </label>

                            <textarea
                                class="form-control"
                                id="evolucao"
                                name="evolucao"
                                rows="4"
                                maxlength="5000"
                                placeholder="Se necessário, registre uma evolução no momento da inserção do paciente no protocolo.">{{ old('evolucao') }}</textarea>

                            <small class="form-text text-muted">
                                Se preenchida, a evolução será registrada automaticamente
                                em nome do profissional vinculado ao usuário logado.
                            </small>
                        </div>
                    </div>
                </div>

                <hr>

                {{-- PROTOCOLO --}}
                <div class="row">

                    <div class="col-12 col-lg-8">

                        <div class="callout callout-primary mb-0">

                            <h5>
                                <i class="fas fa-notes-medical mr-1"></i>
                                Protocolo de Tireoide
                            </h5>

                            <p class="mb-0">
                                O paciente será inserido no acompanhamento do Protocolo de Tireoide.
                            </p>

                        </div>

                    </div>

                </div>

            </div>


            {{-- BOTÕES --}}
            <div class="card-footer">

                <div class="d-flex flex-column flex-sm-row justify-content-between">

                    <a href="{{ route('protocolos.tireoide.index') }}"
                       class="btn btn-secondary mb-2 mb-sm-0">

                        <i class="fas fa-arrow-left mr-1"></i>
                        Voltar

                    </a>


                    <button type="submit"
                            class="btn btn-primary"
                            id="btnAdicionar">

                        <i class="fas fa-user-plus mr-1"></i>
                        Adicionar ao Protocolo

                    </button>

                </div>

            </div>

        </form>

    </div>

@stop


@section('css')

<style>
    /* =========================================================
       PADRÃO VISUAL SIS20
       Ajustes exclusivamente visuais.
       Rotas, campos, IDs, regras, AJAX e JavaScript preservados.
       ========================================================= */

    .content-wrapper {
        background: #f8fafc !important;
    }

    .content-header {
        padding-bottom: 8px !important;
    }

    /* =========================================================
       CABEÇALHO
       ========================================================= */

    .content-header > .container-fluid > .d-flex {
        gap: 16px;
        margin-bottom: 10px;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        margin: 0 0 3px !important;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        color: #0d6efd;
        font-size: 18px;
        margin-right: 8px !important;
    }

    .content-header p {
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.4;
    }

    /* =========================================================
       CARD PRINCIPAL
       ========================================================= */

    .card.card-primary.card-outline {
        margin-bottom: 12px;
        border: 1px solid #dbe4ee !important;
        border-top: 2px solid #0d6efd !important;
        border-radius: 9px !important;
        box-shadow: 0 2px 8px rgba(15, 23, 42, .06);
        overflow: visible;
    }

    .card.card-primary.card-outline > .card-header {
        min-height: 50px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid #dbe4ee;
    }

    .card.card-primary.card-outline > .card-header .card-title {
        margin: 0;
        color: #172554;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.25;
    }

    .card.card-primary.card-outline > .card-header .card-title i {
        color: #0d6efd;
        font-size: 13px;
    }

    .card.card-primary.card-outline > .card-body {
        padding: 16px;
        background: #fff;
    }

    /* =========================================================
       SEÇÕES DO FORMULÁRIO
       ========================================================= */

    .card-body hr {
        margin: 14px 0;
        border-top: 1px solid #e5eaf0;
    }

    .card-body h5.text-primary {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 10px !important;
        padding-bottom: 7px;
        color: #173b68 !important;
        border-bottom: 1px solid #e8eef5;
        font-size: 14px;
        font-weight: 700;
        line-height: 1.3;
    }

    .card-body h5.text-primary i {
        color: #0d6efd;
        font-size: 13px;
    }

    /* =========================================================
       CAMPOS
       ========================================================= */

    .form-group {
        margin-bottom: 12px;
    }

    .form-group label {
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.3;
    }

    .form-control,
    .custom-select,
    select.form-control {
        min-height: 38px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        color: #334155;
        font-size: 12px;
        line-height: 1.4;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .form-control:focus,
    .custom-select:focus,
    select.form-control:focus {
        border-color: #86b7fe;
        box-shadow: 0 0 0 .15rem rgba(13, 110, 253, .12);
    }

    textarea.form-control {
        min-height: 92px;
        resize: vertical;
    }

    .input-group-text {
        min-width: 38px;
        justify-content: center;
        border-color: #cbd7e3;
        background: #f8fafc;
        color: #64748b;
        border-radius: 6px 0 0 6px;
        font-size: 12px;
    }

    .input-group .form-control {
        border-radius: 0 6px 6px 0;
    }

    .form-text,
    .text-muted {
        color: #64748b !important;
        font-size: 11px;
        line-height: 1.4;
    }

    /* Campos que possuem min-height no CSS original */
    #paciente,
    #id_colab,
    #usa_anticoagulante,
    #anticoagulante {
        min-height: 38px;
    }

    #paciente {
        height: 38px;
    }

    /* =========================================================
       AUTOCOMPLETE DE PACIENTE
       ========================================================= */

    .paciente-tireoide-container {
        position: relative;
    }

    .lista-pacientes-tireoide {
        position: absolute;
        z-index: 99999;
        left: 0;
        right: 0;
        top: 100%;
        max-height: 320px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #cbd7e3;
        border-radius: 0 0 7px 7px;
        box-shadow: 0 8px 18px rgba(15, 23, 42, .12);
    }

    .lista-pacientes-tireoide .item-paciente-tireoide {
        display: block;
        width: 100%;
        padding: 9px 12px;
        text-align: left;
        background: #fff;
        border: 0;
        border-bottom: 1px solid #e8edf2;
        cursor: pointer;
        color: #334155;
        font-size: 12px;
        transition: background-color .15s ease;
    }

    .lista-pacientes-tireoide .item-paciente-tireoide:hover {
        background: #f1f7ff;
    }

    .lista-pacientes-tireoide .item-paciente-tireoide:last-child {
        border-bottom: 0;
    }

    .lista-pacientes-tireoide .item-paciente-tireoide .font-weight-bold {
        color: #172554;
        font-size: 12px;
    }

    .lista-pacientes-tireoide .item-paciente-tireoide small {
        display: block;
        margin-top: 2px;
        color: #64748b !important;
        font-size: 11px;
    }

    /* =========================================================
       PACIENTE SELECIONADO
       ========================================================= */

    .callout {
        margin-bottom: 12px;
        padding: 12px 14px;
        border-radius: 7px;
        background: #f8fafc;
        border-top: 0;
        border-right: 1px solid #dbe4ee;
        border-bottom: 1px solid #dbe4ee;
    }

    .callout.callout-info {
        border-left: 4px solid #0891b2;
    }

    .callout.callout-primary {
        border-left: 4px solid #0d6efd;
    }

    .callout h5 {
        margin-bottom: 8px;
        color: #173b68;
        font-size: 13px;
        font-weight: 700;
    }

    .callout h5 i {
        color: #0d6efd;
    }

    .callout p,
    .callout span,
    .callout strong {
        font-size: 12px;
    }

    .callout .row > [class*="col-"] {
        margin-bottom: 5px;
    }

    /* =========================================================
       ANTICOAGULANTE
       ========================================================= */

    #dadosAnticoagulante {
        padding-left: 4px;
    }

    /* =========================================================
       ALERTAS
       ========================================================= */

    .alert {
        border-radius: 7px;
        border-width: 1px;
        font-size: 12px;
        line-height: 1.4;
    }

    .alert-danger,
    .alert-warning {
        border-color: rgba(220, 53, 69, .18);
    }

    /* =========================================================
       RODAPÉ / BOTÕES
       ========================================================= */

    .card.card-primary.card-outline > .card-footer {
        padding: 10px 14px;
        background: #f8fafc;
        border-top: 1px solid #dbe4ee;
        border-radius: 0 0 9px 9px;
    }

    .card-footer .btn {
        min-height: 36px;
        padding: 7px 14px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.4;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .card-footer .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .11);
    }

    .card-footer .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .card-footer .btn-primary {
        background: #0d6efd;
        border-color: #0d6efd;
    }

    /* =========================================================
       RESPONSIVO
       ========================================================= */

    @media (max-width: 991.98px) {
        .card.card-primary.card-outline > .card-body {
            padding: 14px;
        }
    }

    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 22px;
        }

        .content-header p {
            font-size: 11px;
        }

        .card.card-primary.card-outline > .card-header {
            padding: 10px 12px;
        }

        .card.card-primary.card-outline > .card-body {
            padding: 12px;
        }

        .card-body h5.text-primary {
            font-size: 13px;
        }

        .card-footer {
            padding: 10px 12px !important;
        }

        .card-footer .btn {
            width: 100%;
        }

        .card-footer .d-flex {
            gap: 7px;
        }
    }

    @media (max-width: 575.98px) {
        .content-header h1 {
            font-size: 20px;
        }

        .content-header h1 i {
            font-size: 16px;
        }

        .form-control,
        .custom-select,
        select.form-control {
            font-size: 12px;
        }

        .callout {
            padding: 11px 12px;
        }
    }
</style>

@stop

@section('js')

    <script>

        $(document).ready(function () {

            let timerBuscaPaciente = null;
            let buscaAtual = 0;


            /*
             * Cria a lista de resultados da pesquisa.
             * Não depende do jQuery UI.
             */
            function removerListaPacientes() {
                $('#listaPacientesTireoide').remove();
            }


            function formatarData(data) {

                if (!data) {
                    return '-';
                }

                const partes = String(data).substring(0, 10).split('-');

                if (partes.length !== 3) {
                    return data;
                }

                return partes[2] + '/' + partes[1] + '/' + partes[0];
            }


            function selecionarPaciente(item) {

                $('#paciente').val(item.paciente || '');
                $('#idpaciente').val(item.idpaciente || '');

                $('#pacienteNome').text(item.paciente || '-');
                $('#pacienteCns').text(item.cartaosus || '-');
                $('#pacienteCpf').text(item.cpf || '-');

                $('#pacienteNascimento').text(
                    formatarData(item.datanascimento)
                );

                $('#dadosPaciente').show();
                removerListaPacientes();
            }


            function pesquisarPacientes(termo) {

                const numeroBusca = ++buscaAtual;

                $.ajax({
                    url: "{{ route('protocolos.tireoide.buscar-paciente') }}",
                    type: 'GET',
                    dataType: 'json',
                    data: {
                        term: termo
                    },

                    success: function (dados) {

                        if (numeroBusca !== buscaAtual) {
                            return;
                        }

                        removerListaPacientes();

                        if (!Array.isArray(dados) || dados.length === 0) {
                            return;
                        }

                        const lista = $('<div>', {
                            id: 'listaPacientesTireoide',
                            class: 'lista-pacientes-tireoide'
                        });

                        dados.forEach(function (item) {

                            const linha = $('<button>', {
                                type: 'button',
                                class: 'item-paciente-tireoide'
                            });

                            const nome = $('<div>', {
                                class: 'font-weight-bold'
                            }).text(item.paciente || '');

                            const detalhes = $('<small>', {
                                class: 'text-muted'
                            }).text(
                                'Cartão SUS: ' +
                                (item.cartaosus || '-') +
                                ' | CPF: ' +
                                (item.cpf || '-') +
                                ' | Nascimento: ' +
                                formatarData(item.datanascimento)
                            );

                            linha.append(nome, detalhes);

                            linha.on('click', function () {
                                selecionarPaciente(item);
                            });

                            lista.append(linha);
                        });

                        $('#paciente').closest('.form-group').append(lista);
                    },

                    error: function (xhr) {

                        console.error(
                            'Erro ao pesquisar paciente:',
                            xhr
                        );

                    }
                });
            }


            /*
             * Pesquisa por nome, Cartão SUS ou CPF.
             */
            $('#paciente').on('input', function () {

                const termo = $.trim($(this).val());

                $('#idpaciente').val('');
                $('#dadosPaciente').hide();
                removerListaPacientes();

                clearTimeout(timerBuscaPaciente);

                if (termo.length < 2) {
                    return;
                }

                timerBuscaPaciente = setTimeout(function () {
                    pesquisarPacientes(termo);
                }, 300);

            });


            $('#paciente').on('keydown', function (event) {

                if (event.key === 'Escape') {
                    removerListaPacientes();
                }

            });


            $(document).on('click', function (event) {

                if (!$(event.target).closest(
                    '#paciente, #listaPacientesTireoide'
                ).length) {

                    removerListaPacientes();

                }

            });


            /*
             * Exibe/esconde os campos de anticoagulante.
             */
            function atualizarCamposAnticoagulante() {

                const usaAnticoagulante = $('#usa_anticoagulante').val();

                if (usaAnticoagulante === '1') {

                    $('#dadosAnticoagulante').slideDown(200);

                    $('#anticoagulante').prop('required', true);

                } else {

                    $('#dadosAnticoagulante').slideUp(200);

                    $('#anticoagulante').prop('required', false);
                    $('#anticoagulante').val('');
                    $('#observacao_anticoagulante').val('');

                }

            }


            $('#usa_anticoagulante').on(
                'change',
                atualizarCamposAnticoagulante
            );


            /*
             * Mantém os campos visíveis caso a página
             * volte após erro de validação.
             */
            atualizarCamposAnticoagulante();


            /*
             * Validação antes do envio.
             * Não utiliza alert().
             */
            $('#formProtocoloTireoide').on('submit', function (event) {

                let erros = [];

                const idPaciente = $('#idpaciente').val();
                const profissional = $('#id_colab').val();
                const usaAnticoagulante = $('#usa_anticoagulante').val();
                const anticoagulante = $.trim(
                    $('#anticoagulante').val()
                );


                if (!idPaciente) {

                    erros.push('Selecione um paciente válido.');

                }


                if (!profissional) {

                    erros.push('Selecione o profissional responsável.');

                }


                if (!usaAnticoagulante) {

                    erros.push(
                        'Informe se o paciente faz uso de anticoagulante.'
                    );

                }


                if (
                    usaAnticoagulante === '1' &&
                    !anticoagulante
                ) {

                    erros.push(
                        'Informe qual anticoagulante o paciente utiliza.'
                    );

                }


                $('.protocolo-validacao').remove();


                if (erros.length > 0) {

                    event.preventDefault();


                    let html = `
                        <div class="alert alert-warning protocolo-validacao mt-3">

                            <strong>
                                <i class="fas fa-exclamation-triangle mr-1"></i>
                                Atenção
                            </strong>

                            <ul class="mb-0 mt-2">
                    `;


                    erros.forEach(function (erro) {

                        html += `<li>${erro}</li>`;

                    });


                    html += `
                            </ul>

                        </div>
                    `;


                    $('#formProtocoloTireoide .card-body')
                        .prepend(html);


                    $('html, body').animate({
                        scrollTop: $('#formProtocoloTireoide').offset().top
                    }, 300);

                }

            });

        });

    </script>

@stop