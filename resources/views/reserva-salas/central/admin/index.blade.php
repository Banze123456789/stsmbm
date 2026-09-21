@extends('adminlte::page')

@section('title', 'Administrador - Reserva de Salas')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="m-0">
                <i class="fas fa-door-open text-primary mr-2"></i>
                Reserva de Salas
            </h1>

            <small class="text-muted">
                Central administrativa de reservas de salas
            </small>
        </div>
    </div>
@stop

@section('content')

    {{-- =====================================================
         CABEÇALHO
         ===================================================== --}}

    <div class="card card-primary card-outline mb-3">

        <div class="card-body py-3">

            <div class="d-flex align-items-center">

                <div class="central-icon mr-3">
                    <i class="fas fa-user-shield"></i>
                </div>

                <div>

                    <h5 class="mb-1 font-weight-bold">
                        Central do Administrador
                    </h5>

                    <p class="text-muted mb-0 small">
                        Acesse as funcionalidades administrativas para
                        gerenciamento das solicitações de reserva de salas.
                    </p>

                </div>

            </div>

        </div>

    </div>


    {{-- =====================================================
         TÍTULO DOS MÓDULOS
         ===================================================== --}}

    <div class="section-title">

        <h5 class="font-weight-bold mb-1">
            <i class="fas fa-th-large text-primary mr-2"></i>
            Módulos
        </h5>

        <small class="text-muted">
            Selecione a funcionalidade que deseja acessar.
        </small>

    </div>


    {{-- =====================================================
         CARDS
         ===================================================== --}}

    <div class="row compact-row">


        {{-- =================================================
             SOLICITAÇÕES
             ================================================= --}}

        <div class="col-12 col-sm-6 col-lg-auto">

            <div class="card access-card">

                <div class="card-body">

                    <div class="access-icon bg-primary">
                        <i class="fas fa-calendar-check"></i>
                    </div>

                    <div class="access-content">

                        <h6>
                            Solicitações
                        </h6>

                        <p>
                            Consulte, analise e gerencie as solicitações
                            de reserva de salas.
                        </p>

                    </div>

                </div>

                <div class="card-footer">

                    <a
                        href="{{ route('reserva-salas.admin.index') }}"
                        class="btn btn-primary btn-sm"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>

                </div>

            </div>

        </div>


        {{-- =================================================
             AGENDADOS
             ================================================= --}}

        <div class="col-12 col-sm-6 col-lg-auto">

            <div class="card access-card">

                <div class="card-body">

                    <div class="access-icon bg-success">
                        <i class="fas fa-calendar-alt"></i>
                    </div>

                    <div class="access-content">

                        <h6>
                            Agendados
                        </h6>

                        <p>
                            Consulte as reservas de salas que já foram
                            agendadas.
                        </p>

                    </div>

                </div>

                <div class="card-footer">

                    <a
                        href="{{ route('reserva-salas.admin.agendados') }}"
                        class="btn btn-success btn-sm"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>

                </div>

            </div>

        </div>


        {{-- =================================================
             RELATÓRIOS
             ================================================= --}}

        <div class="col-12 col-sm-6 col-lg-auto">

            <div class="card access-card">

                <div class="card-body">

                    <div class="access-icon bg-warning">
                        <i class="fas fa-cogs"></i>
                    </div>

                    <div class="access-content">

                        <h6>
                            Relatórios
                        </h6>

                        <p>
                            Consulte os relatórios administrativos
                            das reservas de salas.
                        </p>

                    </div>

                </div>


                <div class="card-footer">

                    <div class="dropdown">

                        <button
                            type="button"
                            class="btn btn-warning btn-sm dropdown-toggle"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >

                            <i class="fas fa-arrow-right mr-1"></i>
                            Acessar

                        </button>


                        <div class="dropdown-menu relatorios-menu">

                            {{-- Relatório da Copa --}}
                            <a
                                href="{{ route('reserva-salas.admin.relatorio.copa') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-coffee mr-2 text-warning"></i>
                                Copa
                            </a>


                            {{-- Relatório de Agendamentos --}}
                            <a
                                href="{{ route('reserva-salas.admin.relatorio.agendamentos') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-calendar-check mr-2 text-success"></i>
                                Agendamentos
                            </a>


                            {{-- Relatório de Solicitações --}}
                            <a
                                href="{{ route('reserva-salas.admin.relatorio.solicitacoes') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-file-alt mr-2 text-primary"></i>
                                Solicitações
                            </a>


                            {{-- Relatório de Cancelamentos --}}
                            <a
                                href="{{ route('reserva-salas.admin.relatorio.cancelamentos') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-times-circle mr-2 text-danger"></i>
                                Cancelamentos
                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>


    </div>

@stop


@section('css')

<style>

    /* =====================================================
       TÍTULO DA SEÇÃO
       ===================================================== */

    .section-title {

        border-left: 4px solid #007bff;

        padding-left: 12px;

        margin-bottom: 12px;

    }


    /* =====================================================
       LINHA DOS CARDS
       ===================================================== */

    .compact-row {

        margin-left: -7px;
        margin-right: -7px;

    }


    .compact-row > [class*="col-"] {

        padding-left: 7px;
        padding-right: 7px;

        margin-bottom: 14px;

    }


    /* =====================================================
       LARGURA DOS CARDS
       ===================================================== */

    @media (min-width: 992px) {

        .compact-row > .col-lg-auto {

            flex: 0 0 300px;

            max-width: 300px;

        }

    }


    /* =====================================================
       CARD
       ===================================================== */

    .access-card {

        width: 100%;

        border: 1px solid #dee2e6;

        border-radius: 6px;

        margin-bottom: 0;

        transition:
            transform .15s ease,
            box-shadow .15s ease;

    }


    .access-card:hover {

        transform: translateY(-2px);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, .10);

    }


    /* =====================================================
       CORPO DO CARD
       ===================================================== */

    .access-card .card-body {

        padding: 13px 14px;

        display: flex;

        align-items: center;

        min-height: 82px;

    }


    /* =====================================================
       ÍCONE
       ===================================================== */

    .access-icon {

        width: 42px;

        height: 42px;

        min-width: 42px;

        border-radius: 7px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #fff;

        font-size: 17px;

        margin-right: 12px;

    }


    /* =====================================================
       CONTEÚDO
       ===================================================== */

    .access-content {

        min-width: 0;

    }


    .access-content h6 {

        margin: 0 0 4px 0;

        font-size: 15px;

        font-weight: 600;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

    }


    .access-content p {

        margin: 0;

        color: #6c757d;

        font-size: 12px;

        line-height: 1.3;

    }


    /* =====================================================
       RODAPÉ
       ===================================================== */

    .access-card .card-footer {

        background: #fff;

        border-top: 1px solid #f0f0f0;

        padding: 8px 14px;

    }


    .access-card .btn {

        font-size: 12px;

        padding: 4px 10px;

    }


    /* =====================================================
       MENU DE RELATÓRIOS
       ===================================================== */

    .relatorios-menu {

        min-width: 230px;

        padding: 6px 0;

        border: 1px solid #dee2e6;

        border-radius: 5px;

        box-shadow:
            0 4px 12px rgba(0, 0, 0, .12);

    }


    .relatorios-menu .dropdown-item {

        padding: 9px 14px;

        font-size: 13px;

        color: #495057;

    }


    .relatorios-menu .dropdown-item:hover {

        background-color: #f4f6f9;

    }


    .relatorios-menu .dropdown-item i {

        width: 18px;

        text-align: center;

    }


    /* =====================================================
       ÍCONE DA CENTRAL
       ===================================================== */

    .central-icon {

        width: 48px;

        height: 48px;

        border-radius: 8px;

        background: #007bff;

        color: #fff;

        display: flex;

        align-items: center;

        justify-content: center;

        font-size: 21px;

    }


    /* =====================================================
       RESPONSIVIDADE
       ===================================================== */

    @media (max-width: 991.98px) {

        .compact-row > [class*="col-"] {

            margin-bottom: 14px;

        }

    }


    @media (max-width: 767.98px) {

        .access-card .card-body {

            min-height: 76px;

        }


        .section-title {

            margin-top: 15px;

        }


        .relatorios-menu {

            min-width: 220px;

        }

    }

</style>

@stop