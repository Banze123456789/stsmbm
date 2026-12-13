@extends('adminlte::page')

@section('title', 'Agenda de Transportes')

@section('content_header')

    <div class="agenda-page-header">

        <div class="agenda-title-area">
            <div class="agenda-title-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>

            <div>
                <h1>Agenda de Transportes</h1>
                <small>
                    Visualização dos transportes agendados e solicitações aguardando viagem.
                </small>
            </div>
        </div>

        <div class="agenda-header-actions">
            <a
                href="{{ url('/transportes-admin-central') }}"
                class="btn btn-secondary"
                title="Voltar"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>
        </div>

    </div>

@stop


@section('content')


    {{-- ========================================================= --}}
    {{-- OCUPAÇÃO DA FROTA                                         --}}
    {{-- ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <h3 class="card-title">
                <i class="fas fa-car-side"></i>
                Ocupação da Frota
            </h3>

            <div class="card-tools">

                <span
                    id="dataOcupacao"
                    class="badge badge-primary"
                >
                    Carregando...
                </span>

            </div>

        </div>


        <div class="card-body">

            {{-- ================================================= --}}
            {{-- AVISO DO DIA                                     --}}
            {{-- ================================================= --}}

            <div
                id="avisoDataOcupacao"
                class="alert alert-info d-flex align-items-center"
                role="alert"
            >
                <i class="fas fa-calendar-day fa-lg mr-3"></i>

                <div>
                    <strong>
                        Ocupação da Frota do dia
                        <span id="dataOcupacaoAviso">Carregando...</span>
                    </strong>

                    <div class="small mt-1">
                        A Linha do Tempo e os indicadores abaixo correspondem
                        exclusivamente aos agendamentos deste dia.
                    </div>
                </div>
            </div>

            {{-- ================================================= --}}
            {{-- INDICADORES                                      --}}
            {{-- ================================================= --}}

            <div class="row">

                <div class="col-6 col-md-3">

                    <div class="small-box bg-info">

                        <div class="inner">

                            <h3 id="totalTransportes">
                                0
                            </h3>

                            <p>Transportes</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-route"></i>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-md-3">

                    <div class="small-box bg-success">

                        <div class="inner">

                            <h3 id="motoristasDisponiveis">
                                0
                            </h3>

                            <p>Motoristas disponíveis</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-user-check"></i>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-md-3">

                    <div class="small-box bg-primary">

                        <div class="inner">

                            <h3 id="veiculosDisponiveis">
                                0
                            </h3>

                            <p>Veículos disponíveis</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-car"></i>
                        </div>

                    </div>

                </div>


                <div class="col-6 col-md-3">

                    <div class="small-box bg-warning">

                        <div class="inner">

                            <h3 id="totalOcupados">
                                0
                            </h3>

                            <p>Recursos ocupados</p>

                        </div>

                        <div class="icon">
                            <i class="fas fa-clock"></i>
                        </div>

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- MOTORISTAS E VEÍCULOS                            --}}
            {{-- ================================================= --}}

            <div class="row">


                {{-- MOTORISTAS --}}
                <div class="col-12 col-lg-6">

                    <div class="card card-outline card-success">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-user-tie"></i>
                                Motoristas

                            </h3>

                            <div class="card-tools">

                                <span
                                    id="contadorMotoristas"
                                    class="badge badge-success"
                                >
                                    0
                                </span>

                            </div>

                        </div>


                        <div
                            class="card-body p-0"
                            id="listaMotoristas"
                        >

                            <div class="text-center text-muted p-4">

                                <i class="fas fa-spinner fa-spin"></i>
                                Carregando...

                            </div>

                        </div>

                    </div>

                </div>


                {{-- VEÍCULOS --}}
                <div class="col-12 col-lg-6">

                    <div class="card card-outline card-primary">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-car"></i>
                                Veículos

                            </h3>

                            <div class="card-tools">

                                <span
                                    id="contadorVeiculos"
                                    class="badge badge-primary"
                                >
                                    0
                                </span>

                            </div>

                        </div>


                        <div
                            class="card-body p-0"
                            id="listaVeiculos"
                        >

                            <div class="text-center text-muted p-4">

                                <i class="fas fa-spinner fa-spin"></i>
                                Carregando...

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- ================================================= --}}
            {{-- NOVA LINHA DO TEMPO DA FROTA                    --}}
            {{-- ================================================= --}}

            <div class="card card-outline card-info mb-0">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-stream"></i>

                        Linha do Tempo da Frota

                    </h3>

                    <div class="card-tools">

                        <span class="text-muted small">
                            Visualização dos horários ocupados
                        </span>

                    </div>

                </div>


                <div class="card-body p-0">

                    <div
                        id="linhaTempoContainer"
                        class="linha-tempo-wrapper"
                    >

                        <div class="text-center text-muted p-4">

                            <i class="fas fa-spinner fa-spin"></i>

                            Carregando linha do tempo...

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- ========================================================= --}}
    {{-- CALENDÁRIO                                                --}}
    {{-- ========================================================= --}}

    <div class="card">

        <div class="card-header">

            <h3 class="card-title">

                <i class="fas fa-calendar"></i>

                Agenda

            </h3>

        </div>


        <div class="card-body">


            {{-- ================================================= --}}
            {{-- FILTROS                                           --}}
            {{-- ================================================= --}}

            <div class="card card-outline card-secondary mb-4">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-filter"></i>

                        Filtros da Agenda

                    </h3>

                </div>


                <div class="card-body">

                    <div class="row">


                        {{-- VEÍCULO --}}
                        <div class="col-12 col-md-6">

                            <div class="form-group mb-md-0">

                                <label for="filtroVeiculo">

                                    <i class="fas fa-car"></i>

                                    Veículo

                                </label>


                                <select
                                    id="filtroVeiculo"
                                    class="form-control"
                                >

                                    <option value="">
                                        Todos os veículos
                                    </option>

                                    @foreach($veiculos as $veiculo)

                                        <option value="{{ $veiculo->id }}">

                                            {{ $veiculo->descricao }}
                                            -
                                            {{ $veiculo->placa }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>


                        {{-- MOTORISTA --}}
                        <div class="col-12 col-md-6">

                            <div class="form-group mb-0">

                                <label for="filtroMotorista">

                                    <i class="fas fa-id-card"></i>

                                    Motorista

                                </label>


                                <select
                                    id="filtroMotorista"
                                    class="form-control"
                                >

                                    <option value="">
                                        Todos os motoristas
                                    </option>

                                    @foreach($motoristas as $motorista)

                                        <option value="{{ $motorista->id }}">

                                            {{ $motorista->nome }}

                                        </option>

                                    @endforeach

                                </select>

                            </div>

                        </div>

                    </div>

                </div>

            </div>


            {{-- CALENDÁRIO --}}
            <div id="calendar"></div>

        </div>

    </div>

@stop



@section('css')

    <link
        href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css"
        rel="stylesheet"
    >


    <style>

        #calendar {
            min-height: 600px;
        }


        .fc-event {
            cursor: pointer;
        }


        /* =========================================================
           OCUPAÇÃO
           ========================================================= */

        .ocupacao-item {

            border-bottom: 1px solid #dee2e6;

            padding: 12px 15px;

        }


        .ocupacao-item:last-child {
            border-bottom: none;
        }


        .ocupacao-nome {

            font-weight: 600;

            font-size: 15px;

        }


        .ocupacao-status {
            font-size: 12px;
        }


        .ocupacao-transporte {

            background: #f8f9fa;

            border-radius: 5px;

            padding: 8px 10px;

            margin-top: 8px;

            border-left: 3px solid #007bff;

        }


        .ocupacao-horario {

            font-weight: 600;

            color: #343a40;

        }


        .ocupacao-rota {

            font-size: 12px;

            color: #6c757d;

        }


        .disponivel-item {
            background: #f8fff9;
        }


        .ocupado-item {
            background: #fff8f8;
        }


        .small-box {
            border-radius: 6px;
        }


        /* =========================================================
           LINHA DO TEMPO
           ========================================================= */

        .linha-tempo-wrapper {

            width: 100%;

            overflow-x: auto;

        }


        .linha-tempo {

            min-width: 1000px;

            width: 100%;

        }


        .linha-tempo-header {

            display: grid;

            grid-template-columns:
                190px
                220px
                1fr;

            background: #f8f9fa;

            border-bottom: 1px solid #dee2e6;

            font-weight: 600;

            min-height: 55px;

        }


        .linha-tempo-header-col {

            padding: 15px 10px;

            border-right: 1px solid #dee2e6;

        }


        .linha-tempo-horarios {

            display: grid;

            grid-template-columns:
                repeat(17, minmax(55px, 1fr));

            height: 100%;

        }


        .linha-tempo-hora {

            padding: 15px 4px;

            text-align: center;

            border-right: 1px solid #dee2e6;

            font-size: 12px;

        }


        .linha-tempo-row {

            display: grid;

            grid-template-columns:
                190px
                220px
                1fr;

            min-height: 82px;

            border-bottom: 1px solid #dee2e6;

        }


        .linha-tempo-cor {

            display: inline-block;
            width: 10px;
            height: 10px;
            border-radius: 50%;
            margin-right: 5px;
            vertical-align: middle;

        }


        .linha-tempo-motorista {

            padding: 12px 10px;

            border-right: 1px solid #dee2e6;

            font-weight: 600;

        }


        .linha-tempo-veiculo {

            padding: 10px;

            border-right: 1px solid #dee2e6;

        }


        .linha-tempo-veiculo-nome {

            font-weight: 600;

        }


        .linha-tempo-placa {

            font-size: 12px;

            color: #6c757d;

        }


        .linha-tempo-grid {

            position: relative;

            min-height: 82px;

            background-image:
                linear-gradient(
                    to right,
                    #dee2e6 1px,
                    transparent 1px
                );

            background-size:
                calc(100% / 17)
                100%;

        }


        .linha-tempo-barra {

            position: absolute;

            top: 12px;

            height: 58px;

            min-width: 45px;

            background: #007bff;

            border-radius: 5px;

            color: #ffffff;

            padding: 6px 8px;

            overflow: hidden;

            cursor: pointer;

            box-shadow: 0 1px 3px rgba(0, 0, 0, .15);

            transition: transform .15s ease;

        }


        .linha-tempo-barra:hover {

            transform: translateY(-2px);

        }


        .linha-tempo-horario {

            font-weight: 600;

            font-size: 11px;

            white-space: nowrap;

        }


        .linha-tempo-rota {

            font-size: 11px;

            white-space: nowrap;

            overflow: hidden;

            text-overflow: ellipsis;

            margin-top: 3px;

        }


        .linha-tempo-vazia {

            color: #6c757d;

            font-size: 12px;

            padding: 20px 10px;

        }


        /* =========================================================
           MOBILE
           ========================================================= */

        @media (max-width: 767.98px) {

            #calendar {
                min-height: 500px;
            }


            .small-box h3 {
                font-size: 22px;
            }


            .small-box p {
                font-size: 13px;
            }


            .fc-toolbar {
                flex-wrap: wrap;
            }


            .fc-toolbar-chunk {
                margin-bottom: 5px;
            }


            .linha-tempo {
                min-width: 900px;
            }

        }

    
        /* =========================================================
           VISUAL MODERNO E COMPACTO - SOMENTE APRESENTAÇÃO
           ========================================================= */

        .content-header {
            padding: 8px 0 12px;
        }

        .agenda-page-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-bottom: 10px;
        }

        .agenda-title-area {
            display: flex;
            align-items: center;
            gap: 11px;
            min-width: 0;
        }

        .agenda-title-icon {
            width: 42px;
            height: 42px;
            flex: 0 0 42px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 9px;
            background: #e8f2ff;
            color: #007bff;
            font-size: 19px;
        }

        .agenda-title-area h1 {
            margin: 0;
            color: #1f2937;
            font-size: 1.35rem;
            font-weight: 700;
            line-height: 1.2;
        }

        .agenda-title-area small {
            display: block;
            margin-top: 3px;
            color: #6b7280;
            font-size: .76rem;
            line-height: 1.3;
        }

        .agenda-header-actions {
            flex: 0 0 auto;
        }

        .agenda-header-actions .btn {
            min-height: 36px;
            padding: 7px 13px;
            border: 0;
            border-radius: 6px;
            font-size: .78rem;
            font-weight: 600;
            white-space: nowrap;
            box-shadow: 0 2px 5px rgba(0, 0, 0, .08);
        }

        /* Cards mais compactos */
        .content .card {
            margin-bottom: 12px;
            border: 1px solid #e5e7eb;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(15, 23, 42, .045);
        }

        .content .card-header {
            min-height: 40px;
            padding: 9px 12px;
            background: #fff;
            border-bottom: 1px solid #edf0f3;
        }

        .content .card-header .card-title {
            font-size: .82rem;
            font-weight: 700;
            color: #334155;
        }

        .content .card-header .card-title i {
            margin-right: 5px;
        }

        .content .card-body {
            padding: 12px;
        }

        /* Aviso */
        #avisoDataOcupacao {
            margin-bottom: 10px;
            padding: 9px 11px;
            border-radius: 6px;
            font-size: .78rem;
        }

        #avisoDataOcupacao .fa-calendar-day {
            font-size: 15px;
        }

        /* Indicadores */
        .small-box {
            min-height: 82px;
            margin-bottom: 10px;
            border-radius: 7px;
            box-shadow: none;
            overflow: hidden;
        }

        .small-box .inner {
            padding: 11px 12px;
        }

        .small-box h3 {
            margin: 0 0 2px;
            font-size: 1.35rem;
            font-weight: 700;
        }

        .small-box p {
            margin: 0;
            font-size: .73rem;
        }

        .small-box .icon {
            top: 8px;
            right: 10px;
            font-size: 34px;
        }

        /* Motoristas / veículos */
        .content .card-outline {
            border-top-width: 2px;
        }

        .ocupacao-item {
            padding: 9px 11px;
        }

        .ocupacao-nome {
            font-size: .78rem;
        }

        .ocupacao-status {
            font-size: .68rem;
        }

        .ocupacao-transporte {
            padding: 6px 8px;
            margin-top: 6px;
            border-radius: 5px;
            font-size: .72rem;
        }

        .ocupacao-horario {
            font-size: .72rem;
        }

        .ocupacao-rota {
            font-size: .68rem;
        }

        /* Linha do tempo */
        .linha-tempo-header {
            min-height: 39px;
        }

        .linha-tempo-header-col {
            padding: 10px 8px;
            font-size: .68rem;
        }

        .linha-tempo-hora {
            padding: 10px 3px;
            font-size: .67rem;
        }

        .linha-tempo-row {
            min-height: 66px;
        }

        .linha-tempo-motorista {
            padding: 9px 8px;
            font-size: .72rem;
        }

        .linha-tempo-veiculo {
            padding: 8px;
        }

        .linha-tempo-veiculo-nome {
            font-size: .72rem;
        }

        .linha-tempo-placa {
            font-size: .65rem;
        }

        .linha-tempo-grid {
            min-height: 66px;
        }

        .linha-tempo-barra {
            top: 9px;
            height: 48px;
            padding: 5px 6px;
            border-radius: 4px;
        }

        .linha-tempo-horario,
        .linha-tempo-rota {
            font-size: .64rem;
        }

        .linha-tempo-vazia {
            padding: 16px 8px;
            font-size: .72rem;
        }

        /* Filtros */
        .content .form-group {
            margin-bottom: 0;
        }

        .content .form-group label {
            margin-bottom: 4px;
            color: #475569;
            font-size: .72rem;
            font-weight: 600;
        }

        .content .form-control {
            height: 34px;
            padding: 5px 9px;
            border-color: #d8dee6;
            border-radius: 5px;
            font-size: .75rem;
            box-shadow: none;
        }

        .content .form-control:focus {
            border-color: #80bdff;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, .08);
        }

        /* FullCalendar */
        #calendar {
            min-height: 560px;
            font-size: .74rem;
        }

        #calendar .fc-toolbar {
            margin-bottom: 10px;
        }

        #calendar .fc-toolbar-title {
            color: #1e293b;
            font-size: 1.05rem;
            font-weight: 700;
        }

        #calendar .fc-button {
            min-height: 32px;
            padding: 5px 9px;
            border: 0;
            border-radius: 5px;
            font-size: .7rem;
            font-weight: 600;
            box-shadow: none;
        }

        #calendar .fc-button-primary {
            background: #34495e;
        }

        #calendar .fc-button-primary:hover,
        #calendar .fc-button-primary:focus {
            background: #263849;
            box-shadow: none;
        }

        #calendar .fc-button-primary.fc-button-active {
            background: #007bff;
        }

        #calendar .fc-col-header-cell {
            padding: 6px 3px;
            background: #f8fafc;
        }

        #calendar .fc-col-header-cell-cushion {
            color: #475569;
            font-size: .68rem;
            font-weight: 700;
            text-transform: lowercase;
        }

        #calendar .fc-daygrid-day {
            min-height: 82px;
        }

        #calendar .fc-daygrid-day-number {
            padding: 4px 6px;
            color: #64748b;
            font-size: .68rem;
            font-weight: 600;
        }

        #calendar .fc-day-today {
            background: #fffbea !important;
        }

        #calendar .fc-event {
            min-height: 18px;
            margin: 2px 3px;
            padding: 2px 4px;
            border: 0;
            border-radius: 3px;
            cursor: pointer;
            box-shadow: 0 1px 2px rgba(15, 23, 42, .12);
        }

        #calendar .fc-event-main {
            padding: 0;
            font-size: .62rem;
            font-weight: 600;
            line-height: 1.35;
        }

        #calendar .fc-more-link {
            padding: 1px 4px;
            color: #007bff;
            font-size: .65rem;
            font-weight: 700;
        }

        /* Responsivo */
        @media (max-width: 767.98px) {
            .agenda-page-header {
                align-items: flex-start;
                flex-direction: column;
                gap: 8px;
            }

            .agenda-header-actions {
                width: 100%;
            }

            .agenda-header-actions .btn {
                width: 100%;
            }

            .agenda-title-area h1 {
                font-size: 1.1rem;
            }

            .agenda-title-icon {
                width: 38px;
                height: 38px;
                flex-basis: 38px;
                font-size: 17px;
            }

            #calendar {
                min-height: 500px;
            }

            #calendar .fc-toolbar {
                gap: 5px;
            }

            #calendar .fc-toolbar-title {
                font-size: .9rem;
            }

            #calendar .fc-button {
                padding: 4px 6px;
                font-size: .64rem;
            }

            #calendar .fc-daygrid-day {
                min-height: 65px;
            }
        }



/* =========================================================
   PADRÃO NOVO SIS20 — AGENDA DE TRANSPORTES
   Somente apresentação visual.
   Rotas, variáveis, IDs, FullCalendar e JavaScript preservados.
   ========================================================= */

/* Cabeçalho */
.agenda-title-area h1 {
    font-size: 24px !important;
}

.agenda-title-area h1 i {
    font-size: 18px !important;
}

.agenda-title-area small {
    font-size: 12px !important;
}

.agenda-header-actions .btn {
    font-size: 12px !important;
}

/* Cards */
.content .card-header .card-title {
    font-size: 15px !important;
}

.content .card-header .card-title i {
    font-size: 13px !important;
}

/* Indicadores */
.small-box h3 {
    font-size: 24px !important;
}

.small-box p {
    font-size: 12px !important;
}

.small-box .icon {
    font-size: 28px !important;
}

/* Alertas */
.alert {
    font-size: 12px !important;
}

.alert .small,
.alert small {
    font-size: 11px !important;
}

/* Ocupação */
.ocupacao-nome {
    font-size: 12.5px !important;
}

.ocupacao-status {
    font-size: 11px !important;
}

.ocupacao-transporte {
    font-size: 12px !important;
}

.ocupacao-horario {
    font-size: 12px !important;
}

.ocupacao-rota {
    font-size: 11px !important;
}

/* Filtros */
.content .form-group label {
    font-size: 12px !important;
}

.content .form-control,
.content select.form-control {
    font-size: 12px !important;
}

/* Linha do tempo */
.linha-tempo-header-col {
    font-size: 11.5px !important;
}

.linha-tempo-hora {
    font-size: 11.5px !important;
}

.linha-tempo-motorista {
    font-size: 12px !important;
}

.linha-tempo-veiculo-nome {
    font-size: 12px !important;
}

.linha-tempo-placa {
    font-size: 11px !important;
}

.linha-tempo-horario {
    font-size: 11px !important;
}

.linha-tempo-rota {
    font-size: 11px !important;
}

.linha-tempo-vazia {
    font-size: 12px !important;
}

/* FullCalendar */
#calendar {
    font-size: 12px !important;
}

#calendar .fc-toolbar-title {
    font-size: 15px !important;
}

#calendar .fc-button {
    font-size: 11px !important;
}

#calendar .fc-col-header-cell-cushion {
    font-size: 11px !important;
}

#calendar .fc-daygrid-day-number {
    font-size: 11px !important;
}

#calendar .fc-event-main {
    font-size: 11px !important;
}

#calendar .fc-more-link {
    font-size: 11px !important;
}

/* Badges */
.badge {
    font-size: 11px !important;
}

/* Textos secundários */
small,
.text-muted {
    font-size: 11px !important;
}

/* Responsivo */
@media (max-width: 767.98px) {
    .agenda-title-area h1 {
        font-size: 20px !important;
    }

    .agenda-title-area small {
        font-size: 12px !important;
    }

    .content .card-header .card-title {
        font-size: 15px !important;
    }

    .small-box h3 {
        font-size: 24px !important;
    }

    .small-box p {
        font-size: 12px !important;
    }

    .content .form-control,
    .content select.form-control {
        font-size: 12px !important;
    }

    #calendar .fc-toolbar-title {
        font-size: 15px !important;
    }

    #calendar .fc-button {
        font-size: 11px !important;
    }
}
</style>

@stop



@section('js')

    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


    <script>

        document.addEventListener('DOMContentLoaded', function () {


            let calendarEl =
                document.getElementById('calendar');


            let dataOcupacao =
                new Date();



            /*
            |--------------------------------------------------------------------------
            | FORMATAR DATA
            |--------------------------------------------------------------------------
            */

            function formatarData(data) {

                let ano =
                    data.getFullYear();

                let mes =
                    String(
                        data.getMonth() + 1
                    ).padStart(2, '0');

                let dia =
                    String(
                        data.getDate()
                    ).padStart(2, '0');

                return (
                    ano +
                    '-' +
                    mes +
                    '-' +
                    dia
                );

            }



            /*
            |--------------------------------------------------------------------------
            | DATA BR
            |--------------------------------------------------------------------------
            */

            function formatarDataBR(data) {

                if (!data) {
                    return '-';
                }

                let partes =
                    data.split('-');

                if (partes.length !== 3) {
                    return data;
                }

                return (
                    partes[2] +
                    '/' +
                    partes[1] +
                    '/' +
                    partes[0]
                );

            }



            /*
            |--------------------------------------------------------------------------
            | HORA
            |--------------------------------------------------------------------------
            */

            function formatarHora(dataHora) {

                if (!dataHora) {
                    return '-';
                }

                let data =
                    new Date(
                        dataHora.replace(
                            ' ',
                            'T'
                        )
                    );

                if (
                    isNaN(
                        data.getTime()
                    )
                ) {

                    if (
                        dataHora.length >= 16
                    ) {

                        return dataHora.substring(
                            11,
                            16
                        );

                    }

                    return dataHora;

                }

                return data.toLocaleTimeString(
                    'pt-BR',
                    {
                        hour: '2-digit',
                        minute: '2-digit'
                    }
                );

            }



            /*
            |--------------------------------------------------------------------------
            | CONVERTER HORÁRIO PARA MINUTOS
            |--------------------------------------------------------------------------
            */

            function horaParaMinutos(dataHora) {

                if (!dataHora) {
                    return 0;
                }

                let texto =
                    dataHora.toString();

                let pos =
                    texto.indexOf(' ');

                if (pos >= 0) {
                    texto =
                        texto.substring(pos + 1);
                }

                texto =
                    texto.substring(0, 5);

                let partes =
                    texto.split(':');

                if (partes.length < 2) {
                    return 0;
                }

                return (
                    parseInt(partes[0], 10) * 60 +
                    parseInt(partes[1], 10)
                );

            }



            /*
            |--------------------------------------------------------------------------
            | ESCAPAR HTML
            |--------------------------------------------------------------------------
            */

            function escapeHtml(valor) {

                if (
                    valor === null ||
                    valor === undefined
                ) {
                    return '-';
                }

                return String(valor)
                    .replace(/&/g, '&amp;')
                    .replace(/</g, '&lt;')
                    .replace(/>/g, '&gt;')
                    .replace(/"/g, '&quot;')
                    .replace(/'/g, '&#039;');

            }



            /*
            |--------------------------------------------------------------------------
            | LINHA DO TEMPO
            |--------------------------------------------------------------------------
            */

            function montarLinhaTempoEventos(eventos, dataSelecionada) {

                let container = $('#linhaTempoContainer');

                let dataAlvo =
                    formatarData(dataSelecionada || new Date());

                const HORA_INICIAL = 6;
                const HORA_FINAL = 22;
                const TOTAL_HORAS = HORA_FINAL - HORA_INICIAL;

                let eventosDoDia = (eventos || []).filter(function (evento) {

                    if (!evento.start) {
                        return false;
                    }

                    return formatarData(evento.start) === dataAlvo &&
                        evento.extendedProps.status !== 'AGUARDANDO VIAGEM' &&
                        evento.extendedProps.motorista;
                });

                let grupos = {};

                eventosDoDia.forEach(function (evento) {

                    let motoristaId =
                        evento.extendedProps.motorista_id ||
                        evento.extendedProps.motorista;

                    if (!grupos[motoristaId]) {

                        grupos[motoristaId] = {
                            id: motoristaId,
                            nome:
                                evento.extendedProps.motorista || '-',
                            eventos: []
                        };
                    }

                    grupos[motoristaId].eventos.push(evento);
                });

                let motoristas = Object.values(grupos);

                let html = `

                    <div class="linha-tempo">

                        <div class="linha-tempo-header">

                            <div class="linha-tempo-header-col">
                                MOTORISTA
                            </div>

                            <div class="linha-tempo-header-col">
                                VEÍCULO
                            </div>

                            <div class="linha-tempo-horarios">
                `;

                for (
                    let hora = HORA_INICIAL;
                    hora <= HORA_FINAL;
                    hora++
                ) {

                    html += `
                        <div class="linha-tempo-hora">
                            ${String(hora).padStart(2, '0')}h
                        </div>
                    `;
                }

                html += `
                            </div>
                        </div>
                `;

                if (motoristas.length === 0) {

                    html += `
                        <div class="linha-tempo-vazia text-center">
                            <i class="fas fa-calendar-check"></i>
                            Nenhum transporte agendado para este dia.
                        </div>
                    `;

                } else {

                    motoristas.forEach(function (motorista) {

                        let primeiroEvento = motorista.eventos[0];

                        let veiculoNome =
                            primeiroEvento.extendedProps.veiculo || '-';

                        let placa =
                            primeiroEvento.extendedProps.placa || '';

                        let corMotorista =
                            primeiroEvento.backgroundColor || '#007bff';

                        html += `
                            <div class="linha-tempo-row">

                                <div class="linha-tempo-motorista">

                                    <span
                                        class="linha-tempo-cor"
                                        style="background:${escapeHtml(corMotorista)}"
                                    ></span>

                                    <i class="fas fa-user-tie text-secondary"></i>
                                    ${escapeHtml(motorista.nome)}

                                </div>

                                <div class="linha-tempo-veiculo">
                                    <div class="linha-tempo-veiculo-nome">
                                        <i class="fas fa-car text-secondary"></i>
                                        ${escapeHtml(veiculoNome)}
                                    </div>

                                    <div class="linha-tempo-placa">
                                        ${escapeHtml(placa)}
                                    </div>
                                </div>

                                <div class="linha-tempo-grid">
                        `;

                        motorista.eventos.forEach(function (evento) {

                            let inicio =
                                evento.start.getHours() * 60 +
                                evento.start.getMinutes();

                            let fim = evento.end
                                ? evento.end.getHours() * 60 +
                                    evento.end.getMinutes()
                                : inicio + 60;

                            if (fim <= inicio) {
                                fim = inicio + 60;
                            }

                            let inicioGrade = HORA_INICIAL * 60;
                            let fimGrade = HORA_FINAL * 60;

                            let inicioVisual = Math.max(
                                inicio,
                                inicioGrade
                            );

                            let fimVisual = Math.min(
                                fim,
                                fimGrade
                            );

                            if (fimVisual <= inicioVisual) {
                                return;
                            }

                            let left = (
                                (inicioVisual - inicioGrade) /
                                (TOTAL_HORAS * 60)
                            ) * 100;

                            let width = (
                                (fimVisual - inicioVisual) /
                                (TOTAL_HORAS * 60)
                            ) * 100;

                            let horario =
                                formatarHora(
                                    evento.extendedProps.inicio ||
                                    evento.start.toISOString()
                                ) +
                                ' - ' +
                                formatarHora(
                                    evento.extendedProps.fim ||
                                    (evento.end
                                        ? evento.end.toISOString()
                                        : null)
                                );

                            let rota =
                                (evento.extendedProps.origem ?? '-') +
                                ' → ' +
                                (evento.extendedProps.destino ?? '-');

                            let cor =
                                evento.backgroundColor || '#007bff';

                            html += `
                                <div
                                    class="linha-tempo-barra"
                                    style="
                                        left:${left}%;
                                        width:${width}%;
                                        background:${escapeHtml(cor)};
                                    "
                                    data-agendamento-id="${escapeHtml(evento.id)}"
                                    title="${escapeHtml(horario + ' | ' + rota)}"
                                >
                                    <div class="linha-tempo-horario">
                                        ${escapeHtml(horario)}
                                    </div>

                                    <div class="linha-tempo-rota">
                                        ${escapeHtml(rota)}
                                    </div>
                                </div>
                            `;
                        });

                        html += `
                                </div>
                            </div>
                        `;
                    });
                }

                html += `
                    </div>
                `;

                container.html(html);
            }


            /*
            |--------------------------------------------------------------------------
            | CLIQUE NA BARRA DA LINHA DO TEMPO
            |--------------------------------------------------------------------------
            */

            $(document).on(
                'click',
                '.linha-tempo-barra',
                function () {

                    let id =
                        $(this).data(
                            'agendamento-id'
                        );


                    /*
                    | Procura o evento correspondente no calendário.
                    */

                    let eventoEncontrado =
                        null;


                    calendar.getEvents().forEach(
                        function (evento) {

                            if (
                                String(evento.id) ===
                                String(id)
                            ) {

                                eventoEncontrado =
                                    evento;

                            }

                        }
                    );


                    if (!eventoEncontrado) {

                        Swal.fire({

                            icon: 'info',

                            title: 'Transporte',

                            text:
                                'Detalhes do transporte não encontrados no calendário.',

                            confirmButtonText:
                                'Fechar'

                        });

                        return;

                    }


                    let evento =
                        eventoEncontrado;


                    let inicio =
                        evento.start
                            ? evento.start.toLocaleString(
                                'pt-BR'
                            )
                            : '-';


                    let fim =
                        evento.end
                            ? evento.end.toLocaleString(
                                'pt-BR'
                            )
                            : '-';


                    Swal.fire({

                        title:
                            'Detalhes da viagem',

                        width: 600,

                        html: `

                            <div class="text-left">

                                <div class="row">

                                    <div class="col-md-6">

                                        <strong>
                                            Veículo:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.veiculo ?? '-'}

                                    </div>


                                    <div class="col-md-6">

                                        <strong>
                                            Motorista:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.motorista ?? '-'}

                                    </div>

                                </div>


                                <hr>


                                <div class="row">

                                    <div class="col-md-6">

                                        <strong>
                                            Solicitante:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.solicitante ?? '-'}

                                    </div>


                                    <div class="col-md-6">

                                        <strong>
                                            Passageiro:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.passageiro ?? '-'}

                                    </div>

                                </div>


                                <hr>


                                <div class="row">

                                    <div class="col-md-6">

                                        <strong>
                                            Origem:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.origem ?? '-'}

                                    </div>


                                    <div class="col-md-6">

                                        <strong>
                                            Destino:
                                        </strong>

                                        <br>

                                        ${evento.extendedProps.destino ?? '-'}

                                    </div>

                                </div>


                                <hr>


                                <div class="row">

                                    <div class="col-md-6">

                                        <strong>
                                            Início:
                                        </strong>

                                        <br>

                                        ${inicio}

                                    </div>


                                    <div class="col-md-6">

                                        <strong>
                                            Fim:
                                        </strong>

                                        <br>

                                        ${fim}

                                    </div>

                                </div>

                            </div>

                        `,

                        icon: 'info',

                        confirmButtonText:
                            'Fechar'

                    });

                }
            );



            /*
            |--------------------------------------------------------------------------
            | CARREGAR OCUPAÇÃO
            |--------------------------------------------------------------------------
            */

            function carregarOcupacao(data) {

                $('#dataOcupacao').html(
                    '<i class="fas fa-spinner fa-spin"></i>'
                );


                $('#listaMotoristas').html(`

                    <div class="text-center text-muted p-4">

                        <i class="fas fa-spinner fa-spin"></i>

                        Carregando...

                    </div>

                `);


                $('#listaVeiculos').html(`

                    <div class="text-center text-muted p-4">

                        <i class="fas fa-spinner fa-spin"></i>

                        Carregando...

                    </div>

                `);


                $('#linhaTempoContainer').html(`

                    <div class="text-center text-muted p-4">

                        <i class="fas fa-spinner fa-spin"></i>

                        Carregando linha do tempo...

                    </div>

                `);


                $.ajax({

                    url:
                        "{{ route('transportes.agenda.ocupacao') }}",

                    type: 'GET',

                    data: {
                        data: data
                    },


                    success: function (response) {


                        /*
                        |--------------------------------------------------------------------------
                        | DATA
                        |--------------------------------------------------------------------------
                        */

                        $('#dataOcupacao').text(
                            formatarDataBR(
                                response.data
                            )
                        );

                        $('#dataOcupacaoAviso').text(
                            formatarDataBR(
                                response.data
                            )
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | RESUMO
                        |--------------------------------------------------------------------------
                        */

                        let resumo =
                            response.resumo;


                        $('#totalTransportes').text(
                            resumo.total_transportes
                        );


                        $('#motoristasDisponiveis').text(
                            resumo.motoristas_disponiveis
                        );


                        $('#veiculosDisponiveis').text(
                            resumo.veiculos_disponiveis
                        );


                        $('#totalOcupados').text(

                            resumo.motoristas_ocupados +
                            resumo.veiculos_ocupados

                        );


                        $('#contadorMotoristas').text(

                            resumo.motoristas_ocupados +
                            ' ocupados / ' +
                            resumo.motoristas_disponiveis +
                            ' disponíveis'

                        );


                        $('#contadorVeiculos').text(

                            resumo.veiculos_ocupados +
                            ' ocupados / ' +
                            resumo.veiculos_disponiveis +
                            ' disponíveis'

                        );


                        /*
                        |--------------------------------------------------------------------------
                        | MOTORISTAS
                        |--------------------------------------------------------------------------
                        */

                        let htmlMotoristas = '';


                        if (
                            !response.motoristas ||
                            response.motoristas.length === 0
                        ) {

                            htmlMotoristas = `

                                <div class="text-center text-muted p-4">

                                    Nenhum motorista encontrado.

                                </div>

                            `;

                        } else {

                            response.motoristas.forEach(
                                function (motorista) {

                                    let classe =
                                        motorista.ocupado
                                            ? 'ocupado-item'
                                            : 'disponivel-item';


                                    let status =
                                        motorista.ocupado

                                            ? `

                                                <span class="badge badge-warning">

                                                    <i class="fas fa-clock"></i>

                                                    Ocupado

                                                </span>

                                            `

                                            : `

                                                <span class="badge badge-success">

                                                    <i class="fas fa-check"></i>

                                                    Disponível

                                                </span>

                                            `;


                                    htmlMotoristas += `

                                        <div class="ocupacao-item ${classe}">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div class="ocupacao-nome">

                                                    <i class="fas fa-user-tie text-secondary"></i>

                                                    ${escapeHtml(
                                                        motorista.nome
                                                    )}

                                                </div>

                                                <div class="ocupacao-status">

                                                    ${status}

                                                </div>

                                            </div>

                                    `;


                                    if (
                                        motorista.transportes &&
                                        motorista.transportes.length > 0
                                    ) {

                                        motorista.transportes.forEach(
                                            function (transporte) {

                                                htmlMotoristas += `

                                                    <div class="ocupacao-transporte">

                                                        <div class="ocupacao-horario">

                                                            <i class="far fa-clock"></i>

                                                            ${formatarHora(
                                                                transporte.inicio
                                                            )}

                                                            -

                                                            ${formatarHora(
                                                                transporte.fim
                                                            )}

                                                        </div>


                                                        <div>

                                                            <i class="fas fa-car"></i>

                                                            ${escapeHtml(
                                                                transporte.veiculo
                                                            )}

                                                            -

                                                            ${escapeHtml(
                                                                transporte.placa
                                                            )}

                                                        </div>


                                                        <div class="ocupacao-rota">

                                                            <i class="fas fa-map-marker-alt"></i>

                                                            ${escapeHtml(
                                                                transporte.origem
                                                            )}

                                                            →

                                                            ${escapeHtml(
                                                                transporte.destino
                                                            )}

                                                        </div>

                                                    </div>

                                                `;

                                            }
                                        );

                                    }


                                    htmlMotoristas += `

                                        </div>

                                    `;

                                }
                            );

                        }


                        $('#listaMotoristas').html(
                            htmlMotoristas
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | VEÍCULOS
                        |--------------------------------------------------------------------------
                        */

                        let htmlVeiculos = '';


                        if (
                            !response.veiculos ||
                            response.veiculos.length === 0
                        ) {

                            htmlVeiculos = `

                                <div class="text-center text-muted p-4">

                                    Nenhum veículo encontrado.

                                </div>

                            `;

                        } else {

                            response.veiculos.forEach(
                                function (veiculo) {

                                    let classe =
                                        veiculo.ocupado
                                            ? 'ocupado-item'
                                            : 'disponivel-item';


                                    let status =
                                        veiculo.ocupado

                                            ? `

                                                <span class="badge badge-warning">

                                                    <i class="fas fa-clock"></i>

                                                    Ocupado

                                                </span>

                                            `

                                            : `

                                                <span class="badge badge-success">

                                                    <i class="fas fa-check"></i>

                                                    Disponível

                                                </span>

                                            `;


                                    htmlVeiculos += `

                                        <div class="ocupacao-item ${classe}">

                                            <div class="d-flex justify-content-between align-items-center">

                                                <div class="ocupacao-nome">

                                                    <i class="fas fa-car text-secondary"></i>

                                                    ${escapeHtml(
                                                        veiculo.descricao
                                                    )}

                                                </div>

                                                <div class="ocupacao-status">

                                                    ${status}

                                                </div>

                                            </div>

                                    `;


                                    if (
                                        veiculo.transportes &&
                                        veiculo.transportes.length > 0
                                    ) {

                                        veiculo.transportes.forEach(
                                            function (transporte) {

                                                htmlVeiculos += `

                                                    <div class="ocupacao-transporte">

                                                        <div class="ocupacao-horario">

                                                            <i class="far fa-clock"></i>

                                                            ${formatarHora(
                                                                transporte.inicio
                                                            )}

                                                            -

                                                            ${formatarHora(
                                                                transporte.fim
                                                            )}

                                                        </div>


                                                        <div>

                                                            <i class="fas fa-id-card"></i>

                                                            ${escapeHtml(
                                                                transporte.motorista
                                                            )}

                                                        </div>


                                                        <div class="ocupacao-rota">

                                                            <i class="fas fa-map-marker-alt"></i>

                                                            ${escapeHtml(
                                                                transporte.origem
                                                            )}

                                                            →

                                                            ${escapeHtml(
                                                                transporte.destino
                                                            )}

                                                        </div>

                                                    </div>

                                                `;

                                            }
                                        );

                                    }


                                    htmlVeiculos += `

                                        </div>

                                    `;

                                }
                            );

                        }


                        $('#listaVeiculos').html(
                            htmlVeiculos
                        );


                        /*
                        |--------------------------------------------------------------------------
                        | LINHA DO TEMPO
                        |--------------------------------------------------------------------------
                        */

                        montarLinhaTempo(response);

                    },


                    error: function () {

                        $('#dataOcupacao').text(
                            'Erro'
                        );


                        $('#listaMotoristas').html(`

                            <div class="alert alert-danger m-3">

                                <i class="fas fa-exclamation-triangle"></i>

                                Não foi possível carregar a ocupação dos motoristas.

                            </div>

                        `);


                        $('#listaVeiculos').html(`

                            <div class="alert alert-danger m-3">

                                <i class="fas fa-exclamation-triangle"></i>

                                Não foi possível carregar a ocupação dos veículos.

                            </div>

                        `);


                        $('#linhaTempoContainer').html(`

                            <div class="alert alert-danger m-3">

                                <i class="fas fa-exclamation-triangle"></i>

                                Não foi possível carregar a linha do tempo da frota.

                            </div>

                        `);

                    }

                });

            }



            /*
            |--------------------------------------------------------------------------
            | FULLCALENDAR
            |--------------------------------------------------------------------------
            */

            let calendar =
                new FullCalendar.Calendar(
                    calendarEl,
                    {

                        locale: 'pt-br',

                        initialView: 'dayGridMonth',

                        height: 'auto',

                        displayEventTime: false,


                        headerToolbar: {

                            left:
                                'prev,next today',

                            center:
                                'title',

                            right:
                                'dayGridMonth,timeGridWeek,timeGridDay'

                        },


                        buttonText: {

                            today: 'Hoje',

                            month: 'Mês',

                            week: 'Semana',

                            day: 'Dia'

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | EVENTOS
                        |--------------------------------------------------------------------------
                        */

                        events: {

                            url:
                                "{{ route('transportes.agenda.eventos') }}",

                            method: 'GET',


                            extraParams: function () {

                                return {

                                    veiculo_id:
                                        $('#filtroVeiculo').val(),

                                    motorista_id:
                                        $('#filtroMotorista').val()

                                };

                            },


                            failure: function () {

                                Swal.fire({

                                    icon: 'error',

                                    title: 'Erro',

                                    text:
                                        'Não foi possível carregar a agenda.'

                                });

                            }

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | EVENTOS CARREGADOS
                        |--------------------------------------------------------------------------
                        */

                        eventsSet: function (eventos) {

                            montarLinhaTempoEventos(
                                eventos,
                                dataOcupacao
                            );

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | MUDANÇA DE DATA
                        |--------------------------------------------------------------------------
                        */

                        datesSet: function () {

                            let dataAtual =
                                calendar.getDate();


                            dataOcupacao =
                                dataAtual;


                            carregarOcupacao(
                                formatarData(
                                    dataAtual
                                )
                            );

                            montarLinhaTempoEventos(
                                calendar.getEvents(),
                                dataAtual
                            );

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | CLIQUE NO DIA
                        |--------------------------------------------------------------------------
                        */

                        dateClick: function (info) {

                            dataOcupacao =
                                info.date;


                            carregarOcupacao(
                                info.dateStr
                            );

                            montarLinhaTempoEventos(
                                calendar.getEvents(),
                                info.date
                            );

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | EVENTO MONTADO
                        |--------------------------------------------------------------------------
                        */

                        eventDidMount: function (info) {

                            let evento = info.event;

                            /*
                            |--------------------------------------------------------------------------
                            | COR DO MOTORISTA
                            |--------------------------------------------------------------------------
                            | Cada motorista recebe uma cor fixa.
                            | O evento inteiro utiliza a mesma cor:
                            | horário + veículo + motorista.
                            */

                            if (
                                evento.extendedProps.status !==
                                'AGUARDANDO VIAGEM'
                            ) {

                                let motorista =
                                    evento.extendedProps.motorista ?? '';

                                if (motorista) {

                                    let coresMotoristas = [
                                        '#007bff',
                                        '#28a745',
                                        '#dc3545',
                                        '#6f42c1',
                                        '#fd7e14',
                                        '#17a2b8',
                                        '#e83e8c',
                                        '#20c997',
                                        '#6610f2',
                                        '#795548',
                                        '#343a40',
                                        '#00897b'
                                    ];

                                    let hash = 0;

                                    for (let i = 0; i < motorista.length; i++) {

                                        hash =
                                            motorista.charCodeAt(i) +
                                            ((hash << 5) - hash);

                                    }

                                    let indiceCor =
                                        Math.abs(hash) %
                                        coresMotoristas.length;

                                    let corMotorista =
                                        coresMotoristas[indiceCor];

                                    /*
                                    |------------------------------------------------------------------
                                    | Pinta o evento inteiro com a cor do motorista
                                    |------------------------------------------------------------------
                                    */

                                    info.el.style.backgroundColor =
                                        corMotorista;

                                    info.el.style.borderColor =
                                        corMotorista;

                                    info.el.style.color =
                                        '#ffffff';

                                    info.el.style.fontWeight =
                                        '600';

                                    /*
                                    |------------------------------------------------------------------
                                    | Garante que horário, veículo e motorista
                                    | fiquem todos na mesma cor.
                                    |------------------------------------------------------------------
                                    */

                                    info.el
                                        .querySelectorAll('*')
                                        .forEach(function (elemento) {

                                            elemento.style.color =
                                                '#ffffff';

                                        });

                                }

                            }

                            if (
                                evento.extendedProps.status ===
                                'AGUARDANDO VIAGEM'
                            ) {

                                texto =
                                    'Solicitante: ' +
                                    (
                                        evento.extendedProps.solicitante ??
                                        '-'
                                    );

                                let titleElement =
                                    info.el.querySelector(
                                        '.fc-event-title'
                                    );

                                if (titleElement) {

                                    titleElement.setAttribute(
                                        'title',
                                        texto
                                    );

                                }

                            }

                        },


                        /*
                        |--------------------------------------------------------------------------
                        | EVENTO REMOVIDO
                        |--------------------------------------------------------------------------
                        */

                        eventClick: function (info) {

                            let evento =
                                info.event;


                            let inicio =
                                evento.start

                                    ? evento.start.toLocaleString(
                                        'pt-BR'
                                    )

                                    : '-';


                            let fim =
                                evento.end

                                    ? evento.end.toLocaleString(
                                        'pt-BR'
                                    )

                                    : '-';


                            /*
                            |--------------------------------------------------------------------------
                            | AGUARDANDO VIAGEM
                            |--------------------------------------------------------------------------
                            */

                            if (
                                evento.extendedProps.status ===
                                'AGUARDANDO VIAGEM'
                            ) {

                                Swal.fire({

                                    title:
                                        'Solicitação aguardando viagem',

                                    width: 600,

                                    html: `

                                        <div class="text-left">

                                            <div class="row">

                                                <div class="col-md-6">

                                                    <strong>
                                                        Solicitante:
                                                    </strong>

                                                    <br>

                                                    ${evento.extendedProps.solicitante ?? '-'}

                                                </div>


                                                <div class="col-md-6">

                                                    <strong>
                                                        Passageiro:
                                                    </strong>

                                                    <br>

                                                    ${evento.extendedProps.passageiro ?? '-'}

                                                </div>

                                            </div>


                                            <hr>


                                            <div class="row">

                                                <div class="col-md-6">

                                                    <strong>
                                                        Origem:
                                                    </strong>

                                                    <br>

                                                    ${evento.extendedProps.origem ?? '-'}

                                                </div>


                                                <div class="col-md-6">

                                                    <strong>
                                                        Destino:
                                                    </strong>

                                                    <br>

                                                    ${evento.extendedProps.destino ?? '-'}

                                                </div>

                                            </div>


                                            <hr>


                                            <div class="row">

                                                <div class="col-md-6">

                                                    <strong>
                                                        Data/Hora:
                                                    </strong>

                                                    <br>

                                                    ${inicio}

                                                </div>


                                                <div class="col-md-6">

                                                    <strong>
                                                        Quantidade:
                                                    </strong>

                                                    <br>

                                                    ${evento.extendedProps.quantidade_passageiros ?? '-'}

                                                </div>

                                            </div>

                                        </div>


                                        <br>


                                        <a
                                            href="/transportes/viagens/create/${evento.id.replace('SOL-', '')}"
                                            class="btn btn-primary btn-sm"
                                        >

                                            <i class="fas fa-route"></i>

                                            Montar viagem

                                        </a>

                                    `,

                                    icon: 'warning',

                                    showConfirmButton: false,

                                    showCloseButton: true

                                });


                                return;

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | DETALHES DO TRANSPORTE
                            |--------------------------------------------------------------------------
                            */

                            Swal.fire({

                                title:
                                    'Detalhes da viagem',

                                width: 600,

                                html: `

                                    <div class="text-left">

                                        <div class="row">

                                            <div class="col-md-6">

                                                <strong>
                                                    Veículo:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.veiculo ?? '-'}

                                            </div>


                                            <div class="col-md-6">

                                                <strong>
                                                    Motorista:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.motorista ?? '-'}

                                            </div>

                                        </div>


                                        <hr>


                                        <div class="row">

                                            <div class="col-md-6">

                                                <strong>
                                                    Solicitante:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.solicitante ?? '-'}

                                            </div>


                                            <div class="col-md-6">

                                                <strong>
                                                    Passageiro:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.passageiro ?? '-'}

                                            </div>

                                        </div>


                                        <hr>


                                        <div class="row">

                                            <div class="col-md-6">

                                                <strong>
                                                    Origem:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.origem ?? '-'}

                                            </div>


                                            <div class="col-md-6">

                                                <strong>
                                                    Destino:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.destino ?? '-'}

                                            </div>

                                        </div>


                                        <hr>


                                        <div class="row">

                                            <div class="col-md-6">

                                                <strong>
                                                    Quantidade:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.quantidade_passageiros ?? '-'}

                                            </div>


                                            <div class="col-md-6">

                                                <strong>
                                                    Status:
                                                </strong>

                                                <br>

                                                ${evento.extendedProps.status ?? '-'}

                                            </div>

                                        </div>

                                    </div>

                                `,

                                icon: 'info',

                                confirmButtonText:
                                    'Fechar'

                            });

                        }

                    }

                );


            /*
            |--------------------------------------------------------------------------
            | RENDERIZA CALENDÁRIO
            |--------------------------------------------------------------------------
            */

            calendar.render();


            /*
            |--------------------------------------------------------------------------
            | FILTROS
            |--------------------------------------------------------------------------
            */

            $('#filtroVeiculo, #filtroMotorista').change(
                function () {

                    calendar.refetchEvents();

                }
            );

        });

    </script>

@stop