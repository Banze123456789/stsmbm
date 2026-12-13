@extends('adminlte::page')

@section('title', 'Nova Solicitação de Reserva')

@section('content_header')
    <div class="reserva-topo">
        <div class="reserva-topo-titulo">
            <div class="reserva-topo-icone">
                <i class="fas fa-calendar-plus"></i>
            </div>
            <div>
                <h1>Nova Solicitação de Reserva</h1>
                <small>Preencha os dados abaixo para solicitar a reserva de uma sala.</small>
                <div class="reserva-aviso-prazo"><i class="fas fa-clock mr-1"></i><strong>Atenção:</strong> a solicitação deve ser realizada com <strong>antecedência mínima de 3 horas</strong> em relação ao horário de início da reunião.</div>
            </div>
        </div>

        <div class="reserva-topo-direita">
            <div class="reserva-breadcrumb">
                <i class="fas fa-home"></i>
                <span>Início</span>
                <i class="fas fa-chevron-right"></i>
                <span>Reserva de Salas</span>
                <i class="fas fa-chevron-right"></i>
                <span>Nova Solicitação</span>
            </div>
            <a href="{{ route('reserva-salas.index') }}" class="btn btn-secondary reserva-voltar-topo">
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop

@section('content')

@if(session('error'))
    <div class="alert alert-danger">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div class="alert alert-success">
        <i class="fas fa-check-circle mr-1"></i>
        {{ session('success') }}
    </div>
@endif


<div class="card card-primary">

    <div class="card-header">
        <h3 class="card-title">
            Dados da Reunião / Treinamento
        </h3>
    </div>

    <form method="POST" action="{{ route('reserva-salas.store') }}" id="formReserva">
        @csrf

        <div class="card-body">

            {{-- Data da solicitação --}}
            <div class="row">

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="data_solicitacao">
                            Data da solicitação
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            id="data_solicitacao"
                            value="{{ now()->format('d/m/Y H:i') }}"
                            readonly
                        >
                    </div>
                </div>

                {{-- Data da reunião --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="data_reuniao">
                            Data da reunião <span class="text-danger">*</span>
                        </label>

                        <input
                            type="date"
                            class="form-control"
                            name="data_reuniao"
                            id="data_reuniao"
                            min="{{ now()->format('Y-m-d') }}"
                            required
                        >

                        <small class="form-text text-muted">
                            A disponibilidade será verificada após a escolha da data.
                        </small>
                    </div>
                </div>

                {{-- Quantidade --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="quantidade_pessoas">
                            Quantidade de pessoas <span class="text-danger">*</span>
                        </label>

                        <input
                            type="number"
                            class="form-control"
                            name="quantidade_pessoas"
                            id="quantidade_pessoas"
                            min="1"
                            required
                        >
                    </div>
                </div>

            </div>


            {{-- Horários --}}
            <div class="row">

                <div class="col-md-3">
                    <div class="form-group">
                        <label for="hora_inicio">
                            Horário inicial <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="hora_inicio"
                            id="hora_inicio"
                            required
                        >
                            <option value="">Selecione</option>

                            @for ($hora = 6; $hora <= 20; $hora++)
                                @for ($minuto = 0; $minuto < 60; $minuto += 30)
                                    @php
                                        $horario = sprintf('%02d:%02d', $hora, $minuto);
                                    @endphp

                                    @if ($horario <= '20:00')
                                        <option value="{{ $horario }}">
                                            {{ $horario }}
                                        </option>
                                    @endif
                                @endfor
                            @endfor
                        </select>
                    </div>
                </div>


                <div class="col-md-3">
                    <div class="form-group">
                        <label for="hora_fim">
                            Horário final <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="hora_fim"
                            id="hora_fim"
                            required
                        >
                            <option value="">Selecione</option>

                            @for ($hora = 6; $hora <= 20; $hora++)
                                @for ($minuto = 0; $minuto < 60; $minuto += 30)
                                    @php
                                        $horario = sprintf('%02d:%02d', $hora, $minuto);
                                    @endphp

                                    @if ($horario <= '20:00')
                                        <option value="{{ $horario }}">
                                            {{ $horario }}
                                        </option>
                                    @endif
                                @endfor
                            @endfor
                        </select>
                    </div>
                </div>


                <div class="col-md-6">
                    <div class="form-group">
                        <label for="tema_reuniao">
                            Tema da Reunião / Treinamento <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="tema_reuniao"
                            id="tema_reuniao"
                            maxlength="255"
                            required
                        >
                    </div>
                </div>

            </div>


            {{-- Local + Responsável --}}
            <div class="row reserva-row-destaque">

                <div class="col-md-6">
                    <div class="reserva-campo-moderno">
                        <div class="reserva-campo-icone">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="reserva-campo-conteudo">
                            <label for="local">
                                Local <span class="text-danger">*</span>
                            </label>

                            <select
                                class="form-control"
                                name="local"
                                id="local"
                                required
                            >
                                <option value="">Selecione</option>

                                <option value="sala_cta">
                                    Sala de Reunião CTA
                                </option>

                                <option value="sala_alinhamento_interno_cta">
                                    Sala de Alinhamento Interno - CTA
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
                </div>

                <div class="col-md-6">
                    <div class="reserva-campo-moderno">
                        <div class="reserva-campo-icone">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="reserva-campo-conteudo">
                            <label for="responsavel_reuniao">
                                Responsável pela reunião <span class="text-danger">*</span>
                            </label>

                            <input
                                type="text"
                                class="form-control"
                                name="responsavel_reuniao"
                                id="responsavel_reuniao"
                                maxlength="255"
                                required
                            >
                        </div>
                    </div>
                </div>

            </div>

            {{-- Local externo --}}
            <div class="row" id="campo_local_externo" style="display: none;">
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="local_externo">
                            Informe o local externo <span class="text-danger">*</span>
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            name="local_externo"
                            id="local_externo"
                            maxlength="255"
                        >
                    </div>
                </div>
            </div>


            {{-- =====================================================
                 DISPONIBILIDADE DAS SALAS
                 Fica logo abaixo do Local
                 ===================================================== --}}

            


<div class="reserva-aviso-ocupacao-sala">
                <div class="reserva-aviso-ocupacao-titulo">
                    <span class="reserva-aviso-ocupacao-icone">⚠️</span>
                    <strong>Atenção à ocupação da sala:</strong>
                </div>
                <div class="reserva-aviso-ocupacao-texto">
                    Devido a uma regra do sistema para permitir agendamentos em sequência, os últimos 30 minutos de uma reserva não aparecem bloqueados na grade.<br>
                    <span>(Ex: Uma reunião agendada até as 11h deixará o espaço de 10h30 às 11h visualmente "livre", mas a sala estará ocupada e só poderá ser utilizada a partir das 11h).</span>
                </div>
            </div>

            <div
                id="disponibilidade_salas"
                class="mt-1 mb-3"
                style="display: none;"
            >

                <div class="border rounded p-2 bg-light">

                    <div class="small font-weight-bold mb-2">

                        <i class="fas fa-calendar-alt"></i>

                        Disponibilidade da sala

                    </div>


                    <div
                        id="grade_disponibilidade"
                        class="d-flex flex-wrap"
                        style="gap: 4px;"
                    >
                    </div>


                    <div class="small text-muted mt-2">

                        <span class="mr-2">
                            <span class="badge badge-success">
                                Livre
                            </span>
                        </span>

                        <span class="mr-2">
                            <span class="badge badge-warning">
                                Pré-solicitado
                            </span>
                        </span>

                        <span>
                            <span class="badge badge-danger">
                                Agendado
                            </span>
                        </span>

                    </div>

                </div>

            </div>


            <hr>


            <h5 class="mb-3">

                <i class="fas fa-coffee"></i>

                Estrutura e Coffee Break

            </h5>

            <div class="alert alert-info reserva-info-coffee mb-3">
                <div class="font-weight-bold mb-1">
                    <i class="fas fa-info-circle mr-1"></i>
                    Opções de Coffee Break
                </div>

                <div>
                    <strong>1. Sem café</strong>
                </div>

                <div>
                    <strong>2. Só café</strong> <span class="text-muted">(água e café)</span>
                </div>

                <div>
                    <strong>3. Café e acompanhamentos</strong>
                    <span class="text-muted">(água, suco, chá, bolacha de água e sal, bolacha de maisena/maria, cookies, manteiga, geleias, requeijão)</span>
                </div>

                <div>
                    <strong>4. Café diferenciado/especial</strong>
                    <span class="text-muted">(pedidos externos, como itens de padaria, exigem aprovação prévia da Gestão. Cabe ao responsável pela reunião solicitar essa autorização.)</span>
                </div>
            </div>


            {{-- Café --}}
            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label for="cafe">
                            Solicitação de café <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="cafe"
                            id="cafe"
                            required
                        >

                            <option value="sem_cafe">
                                Sem café
                            </option>

                            <option value="so_cafe">
                                Só café
                            </option>

                            <option value="cafe_acompanhamento">
                                Café e acompanhamento
                            </option>

                            <option value="cafe_diferenciado">
                                Café diferenciado
                            </option>

                        </select>

                    </div>

                </div>


                {{-- TNT --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label for="toalha_tnt">
                            Necessário toalha ou TNT? <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="toalha_tnt"
                            id="toalha_tnt"
                            required
                        >

                            <option value="0">
                                Não
                            </option>

                            <option value="toalha">
                                Toalha
                            </option>

                            <option value="tnt">
                                TNT
                            </option>

                        </select>

                    </div>

                </div>


                {{-- Copeira --}}
                <div class="col-md-4">

                    <div class="form-group">

                        <label for="necessario_copa">
                            Necessário copeira? <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="necessario_copa"
                            id="necessario_copa"
                            required
                        >

                            <option value="0">
                                Não
                            </option>

                            <option value="1">
                                Sim
                            </option>

                        </select>

                    </div>

                </div>

            </div>


            <hr>


            <h5 class="mb-3">

                <i class="fas fa-bus"></i>

                Transporte

            </h5>


            {{-- Transporte --}}
            <div class="row">

                <div class="col-md-4">

                    <div class="form-group">

                        <label for="necessario_transporte">
                            Necessário transporte? <span class="text-danger">*</span>
                        </label>

                        <select
                            class="form-control"
                            name="necessario_transporte"
                            id="necessario_transporte"
                            required
                        >

                            <option value="0">
                                Não
                            </option>

                            <option value="1">
                                Sim
                            </option>

                        </select>

                    </div>

                </div>

            </div>


            {{-- Dados do transporte --}}
            <div id="dados_transporte" style="display: none;">

                <div class="alert alert-info">

                    <i class="fas fa-info-circle"></i>

                    O horário de saída do transporte deverá ocorrer antes
                    do início da reunião. A disponibilidade será verificada
                    para a data selecionada.

                </div>


                <div class="row">

                    <div class="col-md-4">

                        <div class="form-group">

                            <label for="hora_saida_transporte">
                                Horário de saída do transporte
                            </label>

                            <select
                                class="form-control"
                                name="hora_saida_transporte"
                                id="hora_saida_transporte"
                            >

                                <option value="">
                                    Selecione
                                </option>

                                @for ($hora = 6; $hora <= 20; $hora++)

                                    @for ($minuto = 0; $minuto < 60; $minuto += 30)

                                        @php
                                            $horario = sprintf('%02d:%02d', $hora, $minuto);
                                        @endphp

                                        @if ($horario <= '20:00')

                                            <option value="{{ $horario }}">
                                                {{ $horario }}
                                            </option>

                                        @endif

                                    @endfor

                                @endfor

                            </select>

                        </div>

                    </div>


                    <div class="col-md-4">

                        <div class="form-group">

                            <label for="hora_retorno_transporte">
                                Horário de retorno do transporte
                            </label>

                            <select
                                class="form-control"
                                name="hora_retorno_transporte"
                                id="hora_retorno_transporte"
                            >

                                <option value="">
                                    Selecione
                                </option>

                                @for ($hora = 6; $hora <= 20; $hora++)

                                    @for ($minuto = 0; $minuto < 60; $minuto += 30)

                                        @php
                                            $horario = sprintf('%02d:%02d', $hora, $minuto);
                                        @endphp

                                        @if ($horario <= '20:00')

                                            <option value="{{ $horario }}">
                                                {{ $horario }}
                                            </option>

                                        @endif

                                    @endfor

                                @endfor

                            </select>

                        </div>

                    </div>

                </div>

            </div>


        </div>


        <div
            id="mensagem_horario_indisponivel"
            class="alert alert-danger mx-3 mb-3"
            style="display: none;"
        >
            <i class="fas fa-ban mr-1"></i>
            <strong>Horário indisponível.</strong>
            A sala selecionada já possui uma reserva neste período.
            Escolha outro horário.
        </div>

        <div
            id="mensagem_horario_transporte"
            class="alert alert-danger mx-3 mb-3"
            style="display: none;"
        >
            <i class="fas fa-ban mr-1"></i>
            <strong>Horário de transporte inválido.</strong>
            A saída deve ser antes do início da reunião e o retorno deve ser
            igual ou posterior ao término da reunião.
        </div>

        <div class="card-footer">

            <button type="submit" id="btnSolicitar" class="btn btn-primary">

                <i class="fas fa-paper-plane"></i>

                Solicitar Reserva

            </button>


          
        </div>

    </form>

</div>

@stop


@section('css')
<style>
/* ==========================================================
   PADRÃO VISUAL SIS20 — RESERVA DE SALAS
   Layout compacto, moderno e responsivo
   ========================================================== */

.content-wrapper {
    background: #f8fafc;
}

.content-header {
    padding: 8px 18px 10px !important;
    margin-bottom: 8px;
    background: #fff;
    border-bottom: 1px solid #dbe4ee;
}

.content {
    padding: 0 18px 18px;
    font-size: 12.5px;
    color: #334155;
}

/* CABEÇALHO */
.reserva-topo {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 14px;
}

.reserva-topo-titulo {
    display: flex;
    align-items: center;
    gap: 10px;
    min-width: 0;
}

.reserva-topo-icone {
    width: 40px;
    height: 40px;
    flex: 0 0 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 8px;
    background: #e8f2ff;
    color: #0d6efd;
    font-size: 18px;
}

.reserva-topo h1 {
    margin: 0;
    color: #172554;
    font-size: 24px;
    line-height: 1.2;
    font-weight: 700;
}

.reserva-topo small {
    display: block;
    margin-top: 2px;
    color: #64748b;
    font-size: 12px;
    line-height: 1.4;
}

.reserva-aviso-prazo {
    display: inline-block;
    margin-top: 5px;
    padding: 4px 8px;
    border: 1px solid #fde68a;
    border-radius: 5px;
    background: #fffbeb;
    color: #92400e;
    font-size: 11px;
    line-height: 1.35;
}

.reserva-aviso-prazo i {
    color: #d97706;
}

.reserva-topo-direita {
    display: flex;
    align-items: center;
    gap: 12px;
    flex-shrink: 0;
}

.reserva-breadcrumb {
    display: flex;
    align-items: center;
    gap: 7px;
    color: #64748b;
    font-size: 11px;
    white-space: nowrap;
}

.reserva-breadcrumb i {
    color: #0d6efd;
    font-size: 10px;
}

.reserva-breadcrumb .fa-chevron-right {
    color: #94a3b8;
    font-size: 8px;
}

.reserva-voltar-topo {
    min-height: 36px;
    padding: 7px 13px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: 700;
}

/* ALERTAS */
.content > .alert {
    margin-bottom: 8px;
    padding: 8px 10px;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.4;
}

/* CARD PRINCIPAL */
.content > .card.card-primary {
    margin-bottom: 0;
    border: 1px solid #dbe4ee !important;
    border-radius: 8px !important;
    background: #fff;
    box-shadow: 0 2px 10px rgba(15, 23, 42, .05) !important;
    overflow: hidden;
}

.content > .card.card-primary > .card-header {
    min-height: 44px;
    padding: 9px 14px !important;
    display: flex;
    align-items: center;
    background: linear-gradient(90deg, #0d6efd, #1769c2) !important;
    border: 0 !important;
}

.content > .card.card-primary > .card-header .card-title {
    margin: 0 !important;
    color: #fff !important;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 700;
}

.content > .card.card-primary > .card-header .card-title:before {
    content: "274";
    font-family: "Font Awesome 5 Free";
    font-weight: 900;
    margin-right: 7px;
    font-size: 13px;
}

.content > .card.card-primary > form > .card-body {
    padding: 12px 14px !important;
}

/* GRID / CAMPOS */
.row {
    margin-left: -5px;
    margin-right: -5px;
}

.row > [class*="col-"] {
    padding-left: 5px;
    padding-right: 5px;
}

.form-group {
    margin-bottom: 8px;
}

.form-group label {
    display: block;
    margin-bottom: 4px;
    color: #334155;
    font-size: 12px;
    line-height: 1.3;
    font-weight: 700;
}

.form-control {
    height: 36px;
    min-height: 36px;
    padding: 6px 9px;
    border: 1px solid #cbd7e3;
    border-radius: 6px;
    background: #fff;
    color: #1e293b;
    font-size: 12px;
    line-height: 1.4;
    box-shadow: none !important;
}

select.form-control {
    padding-right: 28px;
}

.form-control:focus {
    border-color: #0d6efd;
    box-shadow: 0 0 0 2px rgba(13, 110, 253, .08) !important;
}

.form-control[readonly] {
    background: #f1f5f9;
    color: #64748b;
}

.form-text,
.form-group small {
    margin-top: 3px;
    color: #64748b !important;
    font-size: 11px;
    line-height: 1.35;
}

/* BLOCO LOCAL + RESPONSÁVEL */
.reserva-row-destaque {
    margin-top: 1px;
    margin-bottom: 3px;
    padding: 7px 5px 2px;
    border: 1px solid #e2e8f0;
    border-radius: 8px;
    background: linear-gradient(135deg, #f8fbff 0%, #ffffff 100%);
}

.reserva-campo-moderno {
    display: flex;
    align-items: flex-start;
    gap: 8px;
    padding: 3px 2px;
}

.reserva-campo-icone {
    width: 27px;
    height: 27px;
    flex: 0 0 27px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-top: 20px;
    border-radius: 6px;
    background: #eaf3ff;
    color: #0d6efd;
    font-size: 11px;
}

.reserva-campo-conteudo {
    flex: 1;
    min-width: 0;
}

.reserva-campo-conteudo .form-group {
    margin-bottom: 0;
}

.reserva-campo-conteudo label {
    margin-bottom: 4px;
}

#campo_local_externo {
    margin-top: 2px;
}

#campo_local_externo .form-group {
    margin-bottom: 6px;
}

/* SEÇÕES */
.content > .card.card-primary h5 {
    min-height: 38px;
    display: flex;
    align-items: center;
    margin: 8px 0 9px !important;
    padding: 7px 10px;
    border: 1px solid #dbe4ee;
    border-radius: 6px;
    background: #f0fdf4;
    color: #15803d;
    font-size: 15px;
    line-height: 1.25;
    font-weight: 700;
}

.content > .card.card-primary h5 i {
    width: 24px;
    margin-right: 6px;
    text-align: center;
    font-size: 13px;
}

.content > .card.card-primary h5:has(.fa-bus) {
    background: #f5f3ff;
    color: #5b45c7;
}

.content > .card.card-primary hr {
    margin: 4px 0 8px;
    border: 0;
    border-top: 1px solid #e2e8f0;
}

/* AVISO DE OCUPAÇÃO DA SALA */
.reserva-aviso-ocupacao-sala {
    margin: 6px 0 8px;
    padding: 8px 10px;
    border: 1px solid #fde68a;
    border-radius: 6px;
    background: #fffbeb;
    color: #78350f;
    font-size: 11px;
    line-height: 1.45;
}

.reserva-aviso-ocupacao-titulo {
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 2px;
    font-size: 12px;
}

.reserva-aviso-ocupacao-icone {
    font-size: 13px;
    line-height: 1;
}

.reserva-aviso-ocupacao-texto {
    padding-left: 18px;
}

.reserva-aviso-ocupacao-texto span {
    color: #92400e;
}

/* DISPONIBILIDADE */
#disponibilidade_salas {
    margin: 0 0 8px !important;
}

#disponibilidade_salas > .border {
    padding: 8px 10px !important;
    border-color: #dbe4ee !important;
    border-radius: 6px !important;
    background: #f8fafc !important;
}

#disponibilidade_salas .small {
    font-size: 11px;
}

#grade_disponibilidade {
    gap: 3px !important;
}

#grade_disponibilidade .badge {
    padding: 4px 6px !important;
    border-radius: 4px;
    font-size: 11px !important;
    font-weight: 700;
}

/* INFORMAÇÕES DE COFFEE BREAK */
.reserva-info-coffee {
    margin-top: -2px;
    padding: 8px 10px;
    border: 1px solid #bfdbfe;
    border-radius: 6px;
    background: #eff6ff;
    color: #334155;
    font-size: 11px;
    line-height: 1.45;
}

.reserva-info-coffee .font-weight-bold {
    color: #1d4ed8;
    font-size: 12px;
}

.reserva-info-coffee > div:not(.font-weight-bold) {
    margin-top: 2px;
}

.reserva-info-coffee .text-muted {
    color: #64748b !important;
}

/* TRANSPORTE */
#dados_transporte {
    margin-top: 2px;
    padding: 9px 10px;
    border: 1px solid #dbe4ee;
    border-radius: 6px;
    background: #f8fafc;
}

#dados_transporte .alert {
    margin-bottom: 8px;
    padding: 7px 9px;
    border-radius: 5px;
    font-size: 11px;
    line-height: 1.4;
}

/* MENSAGENS DINÂMICAS */
#mensagem_data,
#mensagem_feriado,
#mensagem_horario_indisponivel,
#mensagem_horario_transporte {
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.4;
}

#mensagem_horario_indisponivel,
#mensagem_horario_transporte {
    margin-top: 8px;
}

/* RODAPÉ */
.content > .card.card-primary > form > .card-footer {
    min-height: 56px;
    display: flex;
    align-items: center;
    justify-content: flex-end;
    gap: 6px;
    padding: 9px 14px !important;
    background: #f8fafc;
    border-top: 1px solid #dbe4ee;
}

.content > .card.card-primary > form > .card-footer .btn {
    min-height: 36px;
    padding: 7px 14px;
    border-radius: 6px;
    font-size: 12px;
    line-height: 1.4;
    font-weight: 700;
}

.content > .card.card-primary > form > .card-footer .btn i {
    font-size: 13px;
}

.content > .card.card-primary > form > .card-footer .btn-primary {
    background: #0d6efd;
    border-color: #0d6efd;
}

/* TABLET */
@media (max-width: 992px) {
    .reserva-topo-direita {
        gap: 8px;
    }

    .reserva-breadcrumb {
        display: none;
    }
}

/* MOBILE */
@media (max-width: 768px) {
    .reserva-row-destaque {
        padding: 6px 5px 1px;
    }

    .reserva-campo-icone {
        margin-top: 20px;
    }

    .content-header {
        padding: 8px 10px 9px !important;
    }

    .content {
        padding: 0 10px 14px;
    }

    .reserva-topo {
        display: block;
    }

    .reserva-topo-titulo {
        align-items: flex-start;
    }

    .reserva-topo h1 {
        font-size: 20px;
    }

    .reserva-topo-direita {
        display: block;
        margin-top: 8px;
    }

    .reserva-voltar-topo {
        width: 100%;
    }

    .content > .card.card-primary > form > .card-body {
        padding: 10px !important;
    }

    .content > .card.card-primary h5 {
        margin-top: 7px !important;
        margin-bottom: 8px !important;
    }

    .content > .card.card-primary > form > .card-footer {
        padding: 9px 10px !important;
    }
}

@media (max-width: 576px) {
    .reserva-row-destaque {
        padding: 5px 4px 0;
    }

    .reserva-campo-moderno {
        gap: 6px;
    }

    .reserva-campo-icone {
        width: 25px;
        height: 25px;
        flex-basis: 25px;
        margin-top: 20px;
    }

    .reserva-topo-icone {
        width: 36px;
        height: 36px;
        flex-basis: 36px;
        font-size: 16px;
    }

    .reserva-topo h1 {
        font-size: 19px;
    }

    .reserva-topo small {
        font-size: 11px;
    }

    .reserva-aviso-prazo {
        display: block;
        font-size: 11px;
    }

    .content > .card.card-primary > form > .card-footer {
        justify-content: stretch;
    }

    .content > .card.card-primary > form > .card-footer .btn {
        flex: 1;
        width: 100%;
    }
}
</style>
@stop

@section('js')

{{-- SweetAlert2: carregado explicitamente nesta View --}}
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
$(document).ready(function () {

    const dataHoje = '{{ now()->format('Y-m-d') }}';
    $('#data_reuniao').attr('min', dataHoje);
    let horarioIndisponivel = false;

    function calcularPascoa(ano) {

        const a = ano % 19;
        const b = Math.floor(ano / 100);
        const c = ano % 100;
        const d = Math.floor(b / 4);
        const e = b % 4;
        const f = Math.floor((b + 8) / 25);
        const g = Math.floor((b - f + 1) / 3);
        const h = (19 * a + b - d - g + 15) % 30;
        const i = Math.floor(c / 4);
        const k = c % 4;
        const l = (32 + 2 * e + 2 * i - h - k) % 7;
        const m = Math.floor((a + 11 * h + 22 * l) / 451);

        const mes = Math.floor((h + l - 7 * m + 114) / 31);
        const dia = ((h + l - 7 * m + 114) % 31) + 1;

        return new Date(ano, mes - 1, dia);
    }

    function formatarData(data) {

        const ano = data.getFullYear();
        const mes = String(data.getMonth() + 1).padStart(2, '0');
        const dia = String(data.getDate()).padStart(2, '0');

        return ano + '-' + mes + '-' + dia;
    }

    function obterFeriados(ano) {

        const feriados = [
            ano + '-01-01',
            ano + '-01-25',
            ano + '-04-21',
            ano + '-05-01',
            ano + '-07-09',
            ano + '-09-07',
            ano + '-10-12',
            ano + '-11-02',
            ano + '-11-15',
            ano + '-11-20',
            ano + '-12-25'
        ];

        const pascoa = calcularPascoa(ano);

        const sextaSanta = new Date(pascoa);
        sextaSanta.setDate(sextaSanta.getDate() - 2);

        const corpusChristi = new Date(pascoa);
        corpusChristi.setDate(corpusChristi.getDate() + 60);

        feriados.push(formatarData(sextaSanta));
        feriados.push(formatarData(corpusChristi));

        return feriados;
    }

    function verificarFeriado() {

        const dataSelecionada = $('#data_reuniao').val();

        if (!dataSelecionada) {

            $('#mensagem_feriado').hide();
            $('#mensagem_data').show();

            return true;
        }

        const ano = parseInt(
            dataSelecionada.substring(0, 4)
        );

        if (obterFeriados(ano).includes(dataSelecionada)) {

            $('#mensagem_feriado').show();
            $('#mensagem_data').hide();

            $('#btnSolicitar').prop('disabled', true);

            $('#hora_inicio').val('');
            $('#hora_fim').val('');

            $('#disponibilidade_salas').hide();

            horarioIndisponivel = false;

            $('#mensagem_horario_indisponivel').hide();

            return false;
        }

        $('#mensagem_feriado').hide();
        $('#mensagem_data').show();

        return true;
    }

    function horaParaMinutos(hora) {

        if (!hora) {
            return null;
        }

        const partes = String(hora)
            .substring(0, 5)
            .split(':');

        return (
            parseInt(partes[0], 10) * 60 +
            parseInt(partes[1], 10)
        );
    }

    function atualizarHorariosFinais(mostrarAlerta = false) {

        const horaInicio = horaParaMinutos($('#hora_inicio').val());
        const $horaFim = $('#hora_fim');
        const horaFimAtual = horaParaMinutos($horaFim.val());

        $horaFim.find('option').each(function () {

            const valor = $(this).val();

            if (!valor) {
                $(this).prop('disabled', false).show();
                return;
            }

            const minutos = horaParaMinutos(valor);
            const invalido = horaInicio !== null && minutos !== null && minutos <= horaInicio;

            $(this).prop('disabled', invalido);

            if (invalido && $(this).is(':selected')) {
                $horaFim.val('');
            }
        });

        if (
            mostrarAlerta &&
            horaInicio !== null &&
            horaFimAtual !== null &&
            horaFimAtual <= horaInicio
        ) {
            $horaFim.val('');

            Swal.fire({
                icon: 'warning',
                title: 'Horário inválido',
                text: 'O horário final deve ser posterior ao horário inicial.',
                confirmButtonText: 'Entendi',
                confirmButtonColor: '#0d6efd'
            });
        }
    }

    function atualizarBotao() {

        const feriado = !verificarFeriado();

        $('#btnSolicitar').prop(
            'disabled',
            feriado || horarioIndisponivel
        );
    }

    function verificarConflitoHorario(reservas) {

        const localSelecionado =
            String($('#local').val() || '').trim();

        const horaInicio =
            horaParaMinutos($('#hora_inicio').val());

        const horaFim =
            horaParaMinutos($('#hora_fim').val());

        horarioIndisponivel = false;

        $('#mensagem_horario_indisponivel').hide();

        if (
            !localSelecionado ||
            horaInicio === null ||
            horaFim === null ||
            horaFim <= horaInicio
        ) {
            atualizarBotao();
            return;
        }

        const conflito = reservas.some(function (item) {

            const localReserva =
                String(item.local || '')
                    .trim()
                    .toLowerCase();

            const localSelecionadoNormalizado =
                String(localSelecionado)
                    .trim()
                    .toLowerCase();

            if (localReserva !== localSelecionadoNormalizado) {
                return false;
            }

            const inicioReserva =
                horaParaMinutos(item.hora_inicio);

            const fimReserva =
                horaParaMinutos(item.hora_fim);

            if (
                inicioReserva === null ||
                fimReserva === null
            ) {
                return false;
            }

            return (
                inicioReserva < horaFim &&
                fimReserva > horaInicio
            );
        });

        if (conflito) {

            horarioIndisponivel = true;

            $('#mensagem_horario_indisponivel').show();
        }

        atualizarBotao();
    }

    $('#local').on('change', function () {

        if ($(this).val() === 'externo') {

            $('#campo_local_externo').show();

            $('#local_externo')
                .prop('required', true);

        } else {

            $('#campo_local_externo').hide();

            $('#local_externo')
                .prop('required', false)
                .val('');
        }

        horarioIndisponivel = false;

        $('#mensagem_horario_indisponivel').hide();

        consultarDisponibilidadeSalas();
    });

    $('#necessario_transporte').on('change', function () {

        if ($(this).val() === '1') {

            $('#dados_transporte').show();

            $('#hora_saida_transporte')
                .prop('required', true);

            $('#hora_retorno_transporte')
                .prop('required', true);

        } else {

            $('#dados_transporte').hide();

            $('#disponibilidade_transporte').hide();

            $('#hora_saida_transporte')
                .prop('required', false)
                .val('');

            $('#hora_retorno_transporte')
                .prop('required', false)
                .val('');
        }
    });

    function consultarDisponibilidadeSalas() {

        if (!verificarFeriado()) {
            return;
        }

        const data = $('#data_reuniao').val();
        const local = $('#local').val();

        horarioIndisponivel = false;

        $('#mensagem_horario_indisponivel').hide();

        if (!data) {

            $('#disponibilidade_salas').hide();

            atualizarBotao();

            return;
        }

        $('#disponibilidade_salas').show();

        if (!local) {

            $('#grade_disponibilidade').html(`
                <span class="small text-muted">
                    Selecione o local para visualizar a disponibilidade.
                </span>
            `);

            atualizarBotao();

            return;
        }

        if (local === 'externo') {

            $('#grade_disponibilidade').html(`
                <span class="small text-muted">
                    Para local externo não há disponibilidade de sala para consultar.
                </span>
            `);

            atualizarBotao();

            return;
        }

        $('#grade_disponibilidade').html(`
            <span class="small text-muted">
                <i class="fas fa-spinner fa-spin"></i>
                Consultando...
            </span>
        `);

        $.ajax({

            url: '{{ route('reserva-salas.disponibilidade') }}',

            type: 'GET',

            data: {
                data: data
            },

            success: function (response) {

                const reservas = response.reservas || [];

                let html = '';

                for (
                    let minutos = 360;
                    minutos < 1200;
                    minutos += 30
                ) {

                    const horaInicio =
                        String(
                            Math.floor(minutos / 60)
                        ).padStart(2, '0')
                        + ':'
                        +
                        String(
                            minutos % 60
                        ).padStart(2, '0');

                    const proximo = minutos + 30;

                    const horaFim =
                        String(
                            Math.floor(proximo / 60)
                        ).padStart(2, '0')
                        + ':'
                        +
                        String(
                            proximo % 60
                        ).padStart(2, '0');

                    const reserva = reservas.find(function (item) {

                        const localReserva =
                            String(item.local || '')
                                .trim()
                                .toLowerCase();

                        const localSelecionado =
                            String(local || '')
                                .trim()
                                .toLowerCase();

                        if (localReserva !== localSelecionado) {
                            return false;
                        }

                        const inicioReserva =
                            String(item.hora_inicio)
                                .substring(0, 5);

                        const fimReserva =
                            String(item.hora_fim)
                                .substring(0, 5);

                        return (
                            horaInicio < fimReserva &&
                            horaFim > inicioReserva
                        );
                    });

                    let classe = 'success';
                    let titulo = 'Livre';

                    if (reserva) {

                        const status =
                            String(reserva.status || '')
                                .trim()
                                .toLowerCase();

                        if (status === 'pre_solicitada') {

                            classe = 'warning';
                            titulo = 'Pré-solicitado';

                        } else if (
                            status === 'agendado' ||
                            status === 'agendada'
                        ) {

                            classe = 'danger';
                            titulo = 'Agendado';
                        }
                    }

                    html += `
                        <span
                            class="badge badge-${classe}"
                            style="
                                font-size: 11px;
                                padding: 5px 7px;
                                cursor: default;
                            "
                            title="${titulo}"
                        >
                            ${horaInicio}
                        </span>
                    `;
                }

                $('#grade_disponibilidade').html(html);

                verificarConflitoHorario(reservas);
            },

            error: function () {

                horarioIndisponivel = false;

                $('#grade_disponibilidade').html(`
                    <span class="small text-danger">
                        Não foi possível consultar a disponibilidade.
                    </span>
                `);

                $('#mensagem_horario_indisponivel').hide();

                atualizarBotao();
            }
        });
    }

    $('#data_reuniao').on('change', function () {

        verificarFeriado();

        horarioIndisponivel = false;

        $('#mensagem_horario_indisponivel').hide();

        consultarDisponibilidadeSalas();
    });

    $('#hora_inicio').on('change', function () {

        atualizarHorariosFinais(true);
        $('#mensagem_horario_transporte').hide();
        consultarDisponibilidadeSalas();
    });

    $('#hora_fim, #hora_saida_transporte, #hora_retorno_transporte').on('change', function () {

        if ($(this).attr('id') === 'hora_fim') {
            atualizarHorariosFinais(true);
        }

        $('#mensagem_horario_transporte').hide();

        consultarDisponibilidadeSalas();
    });

    $('#formReserva').on('submit', function (event) {

        const dataReuniao = $('#data_reuniao').val();

        if (!dataReuniao || dataReuniao < dataHoje) {
            event.preventDefault();
            $('#data_reuniao').focus();
            return false;
        }

        if (!verificarFeriado()) {

            event.preventDefault();

            return false;
        }

        if (horarioIndisponivel) {

            event.preventDefault();

            $('#mensagem_horario_indisponivel').show();

            return false;
        }

        const horaInicio =
            horaParaMinutos($('#hora_inicio').val());

        const horaFim =
            horaParaMinutos($('#hora_fim').val());

        if (
            horaInicio !== null &&
            horaFim !== null &&
            horaFim <= horaInicio
        ) {

            event.preventDefault();

            Swal.fire({
                icon: 'warning',
                title: 'Horário inválido',
                text: 'O horário final deve ser posterior ao horário inicial.',
                confirmButtonText: 'Entendi',
                confirmButtonColor: '#0d6efd'
            });

            $('#hora_fim').focus();

            return false;
        }

        /*
         * Regra do transporte:
         * saída < início da reunião
         * retorno >= término da reunião
         */
        if ($('#necessario_transporte').val() === '1') {

            const horaSaidaTransporte =
                horaParaMinutos(
                    $('#hora_saida_transporte').val()
                );

            const horaRetornoTransporte =
                horaParaMinutos(
                    $('#hora_retorno_transporte').val()
                );

            if (
                horaInicio !== null &&
                horaSaidaTransporte !== null &&
                horaSaidaTransporte >= horaInicio
            ) {

                event.preventDefault();

                $('#mensagem_horario_transporte').show();

                return false;
            }

            if (
                horaFim !== null &&
                horaRetornoTransporte !== null &&
                horaRetornoTransporte < horaFim
            ) {

                event.preventDefault();

                $('#mensagem_horario_transporte').show();

                return false;
            }
        }
    });

    atualizarHorariosFinais(false);
    atualizarBotao();

}); 
</script>

@stop
