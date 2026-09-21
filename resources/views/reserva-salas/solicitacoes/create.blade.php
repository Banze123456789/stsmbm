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


            {{-- Local --}}
            <div class="row">

                <div class="col-md-6">
                    <div class="form-group">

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

                            <option value="sala_area_tecnica">
                                Sala Área Técnica
                            </option>

                            <option value="externo">
                                Externo
                            </option>

                        </select>

                    </div>
                </div>


                <div class="col-md-6" id="campo_local_externo" style="display: none;">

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


            {{-- Responsável --}}
            <div class="row">

                <div class="col-md-6">

                    <div class="form-group">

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


            <hr>


            <h5 class="mb-3">

                <i class="fas fa-coffee"></i>

                Estrutura e Coffee Break

            </h5>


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

                            <option value="1">
                                Sim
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
.content-wrapper{background:#f3f8fc}
.content{padding:0 20px 24px}
.content-header{padding:12px 20px 15px!important;background:#fff;border-bottom:1px solid #dce6ef;margin-bottom:12px}
.reserva-topo{display:flex;align-items:center;justify-content:space-between;gap:20px}
.reserva-topo-titulo{display:flex;align-items:center;gap:12px}
.reserva-topo-icone{width:44px;height:44px;flex:0 0 44px;display:flex;align-items:center;justify-content:center;border-radius:9px;background:#dceeff;color:#087df0;font-size:1.25rem}
.reserva-topo h1{margin:0;color:#10245a;font-size:1.48rem;line-height:1.15;font-weight:700}
.reserva-topo small{display:block;margin-top:4px;color:#5d7090;font-size:.76rem}
.reserva-topo-direita{display:flex;align-items:center;gap:18px}
.reserva-breadcrumb{display:flex;align-items:center;gap:9px;color:#526b89;font-size:.70rem;white-space:nowrap}
.reserva-breadcrumb i{color:#087df0;font-size:.65rem}
.reserva-breadcrumb .fa-chevron-right{color:#9aabbd;font-size:.55rem}
.reserva-voltar-topo{min-height:39px;padding:8px 15px;border-radius:6px;font-size:.76rem;font-weight:700;white-space:nowrap}

.content>.alert{border-radius:7px;font-size:.77rem;border-width:1px}
.content>.card.card-primary{border:1px solid #d7e2ec!important;border-radius:8px!important;overflow:hidden;background:#fff;box-shadow:0 3px 14px rgba(26,55,85,.07)!important;margin-bottom:0}
.content>.card.card-primary>.card-header{min-height:49px;padding:9px 15px!important;display:flex;align-items:center;background:#087df0!important;border:0!important}
.content>.card.card-primary>.card-header .card-title{margin:0!important;color:#fff!important;font-size:.90rem;font-weight:700}
.content>.card.card-primary>.card-header .card-title:before{content:"\f274";font-family:"Font Awesome 5 Free";font-weight:900;margin-right:8px}
.content>.card.card-primary>form>.card-body{padding:17px!important}

.row{margin-left:-6px;margin-right:-6px}
.row>[class*=col-]{padding-left:6px;padding-right:6px}
.form-group{margin-bottom:13px}
.form-group label{display:block;margin-bottom:5px;color:#122b58;font-size:.72rem;line-height:1.2;font-weight:700}
.form-control{min-height:38px;height:38px;padding:7px 10px;border:1px solid #c7d5e4;border-radius:5px;background:#fff;color:#3f5875;font-size:.76rem;box-shadow:none!important}
.form-control:focus{border-color:#1687ef;box-shadow:0 0 0 2px rgba(8,125,240,.08)!important}
.form-control[readonly]{background:#e9eef3;color:#49627e}
.form-text,.form-group small{margin-top:4px;color:#718198!important;font-size:.64rem;line-height:1.35}

.content>.card.card-primary h5{display:flex;align-items:center;min-height:45px;margin:14px 0 14px!important;padding:8px 14px;border-radius:0;color:#fff;background:#16a34a;font-size:.88rem;font-weight:700}
.content>.card.card-primary h5 i{margin-right:8px}
.content>.card.card-primary h5:has(.fa-bus){background:#5f48d8}
.content>.card.card-primary hr{margin:5px 0 14px;border:0;border-top:1px solid #e0e7ee}

#disponibilidade_salas{margin-top:-1px!important}
#disponibilidade_salas>.border{padding:10px!important;border-color:#d5e0e9!important;border-radius:6px!important;background:#f7fafc!important}
#grade_disponibilidade{gap:4px!important}
#grade_disponibilidade .badge{padding:4px 6px!important;border-radius:4px;font-size:.62rem!important}
#mensagem_data,#mensagem_feriado,#mensagem_horario_indisponivel,#mensagem_horario_transporte{border-radius:6px;font-size:.73rem}
#dados_transporte{margin-top:3px;padding:12px;border:1px solid #d9e3eb;border-radius:7px;background:#f7fafc}
#dados_transporte .alert{border-radius:6px;font-size:.73rem}

.content>.card.card-primary>form>.card-footer{display:flex;align-items:center;gap:6px;padding:12px 17px!important;background:#f8fafc;border-top:1px solid #dce5ed}
.content>.card.card-primary>form>.card-footer .btn{min-height:37px;padding:7px 13px;border-radius:5px;font-size:.74rem;font-weight:700}
.content>.card.card-primary>form>.card-footer .btn-primary{background:#087df0;border-color:#087df0}
.content>.card.card-primary>form>.card-footer .btn-secondary{background:#64748b;border-color:#64748b}

@media(max-width:992px){.reserva-topo-direita{gap:10px}.reserva-breadcrumb{display:none}}
@media(max-width:768px){
.content{padding:0 10px 18px}.content-header{padding:10px!important}.reserva-topo{display:block}
.reserva-topo h1{font-size:1.24rem}.reserva-topo small{font-size:.68rem}
.reserva-topo-direita{display:block;margin-top:10px}.reserva-voltar-topo{width:100%}
.content>.card.card-primary>form>.card-body{padding:13px!important}
.content>.card.card-primary h5{min-height:42px;margin-top:12px!important;margin-bottom:12px!important;font-size:.82rem}
.form-group{margin-bottom:10px}
}
@media(max-width:576px){
.reserva-topo-titulo{align-items:flex-start}.reserva-topo-icone{width:39px;height:39px;flex-basis:39px}
.reserva-topo h1{font-size:1.10rem}.reserva-topo small{line-height:1.35}
.content>.card.card-primary>form>.card-footer{display:grid;grid-template-columns:1fr 1fr}
.content>.card.card-primary>form>.card-footer .btn{width:100%}
}
</style>
@stop

@section('js')

<script>
$(document).ready(function () {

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

    $('#hora_inicio, #hora_fim, #hora_saida_transporte, #hora_retorno_transporte').on('change', function () {

        $('#mensagem_horario_transporte').hide();

        consultarDisponibilidadeSalas();
    });

    $('#formReserva').on('submit', function (event) {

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

    atualizarBotao();

});
</script>

@stop
