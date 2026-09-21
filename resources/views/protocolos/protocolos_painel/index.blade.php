@extends('adminlte::page')

@section('title', 'Protocolos')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="mb-1">
                <i class="fas fa-clipboard-list text-primary mr-2"></i>
                Protocolos
            </h1>

            <p class="text-muted mb-0">
                Gestão e acompanhamento dos protocolos assistenciais
            </p>
        </div>
    </div>
@stop

@section('content')

    {{-- =========================================================
         CENTRAL DE PROTOCOLOS
         ========================================================= --}}
    <div class="card card-primary card-outline mb-3">
        <div class="card-body py-3">
            <div class="d-flex align-items-center">
                <div class="central-icon mr-3">
                    <i class="fas fa-clipboard-list"></i>
                </div>

                <div>
                    <h5 class="mb-1 font-weight-bold">
                        Central de Protocolos
                    </h5>

                    <p class="text-muted mb-0 small">
                        Acesse os protocolos assistenciais disponíveis no SIS20.
                    </p>
                </div>
            </div>
        </div>
    </div>


    {{-- =========================================================
         PROTOCOLOS
         ========================================================= --}}
    <div class="section-title">
        <h5 class="font-weight-bold mb-1">
            <i class="fas fa-th-large text-primary mr-2"></i>
            Protocolos
        </h5>

        <small class="text-muted">
            Selecione o protocolo que deseja acessar.
        </small>
    </div>


    <div class="row compact-row">

        {{-- =====================================================
             PRÓSTATA
             ===================================================== --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card access-card">

                <div class="card-body">
                    <div class="access-icon bg-primary">
                        <i class="fas fa-stethoscope"></i>
                    </div>

                    <div class="access-content">
                        <h6>Próstata</h6>

                        <p>
                            Protocolo de Próstata.
                        </p>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="dropdown">
                        <button
                            type="button"
                            class="btn btn-primary btn-sm dropdown-toggle"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-arrow-right mr-1"></i>
                            Acessar
                        </button>

                        <div class="dropdown-menu">

                            <a
                                href="{{ route('protocolos.prostata.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-user-md text-primary mr-2"></i>
                                Acompanhamento
                            </a>

                            <a
                                href="{{ route('protocolos.prostata.regulacao.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-calendar-check text-info mr-2"></i>
                                Regulação
                            </a>

                            <a
                                href="{{ route('protocolos.prostata.relatorio.alta') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-file-medical-alt text-success mr-2"></i>
                                Relatório de Alta
                            </a>

                            <a
                                href="{{ route('protocolos.prostata.relatorio.inativos') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-user-slash text-secondary mr-2"></i>
                                Pacientes Inativos
                            </a>

                            <a
                                href="{{ route('protocolos.prostata.reavaliacao.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-user-clock text-warning mr-2"></i>
                                Reavaliação
                            </a>

                            <a
                                href="{{ route('protocolos.prostata.relatorio.tempo.medio') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-chart-line text-info mr-2"></i>
                                Tempo Médio
                            </a>

                        </div>
                    </div>
                </div>

            </div>
        </div>


        {{-- =====================================================
             TIREOIDE
             ===================================================== --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card access-card">

                <div class="card-body">
                    <div class="access-icon bg-primary">
                        <i class="fas fa-procedures"></i>
                    </div>

                    <div class="access-content">
                        <h6>Tireoide</h6>

                        <p>
                            Protocolo de Tireoide.
                        </p>
                    </div>
                </div>

                <div class="card-footer">
                    <a
                        href="#"
                        class="btn btn-primary btn-sm"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>
                </div>

            </div>
        </div>


        {{-- =====================================================
             ICC
             ===================================================== --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card access-card">

                <div class="card-body">
                    <div class="access-icon bg-primary">
                        <i class="fas fa-heartbeat"></i>
                    </div>

                    <div class="access-content">
                        <h6>ICC</h6>

                        <p>
                            Protocolo de Insuficiência Cardíaca Congestiva.
                        </p>
                    </div>
                </div>

                <div class="card-footer">
                    <a
                        href="#"
                        class="btn btn-primary btn-sm"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>
                </div>

            </div>
        </div>


        {{-- =====================================================
             MAMA
             ===================================================== --}}
        <div class="col-12 col-md-6 col-lg-3">
            <div class="card access-card">

                <div class="card-body">
                    <div class="access-icon bg-mama">
                        <i class="fas fa-ribbon"></i>
                    </div>

                    <div class="access-content">
                        <h6>Mama</h6>

                        <p>
                            Protocolo de Mama.
                        </p>
                    </div>
                </div>

                <div class="card-footer">
                    <a
                        href="#"
                        class="btn btn-mama btn-sm"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </a>
                </div>

            </div>
        </div>

    </div>

@stop


@section('css')
    <style>

        .central-icon {
            width: 48px;
            height: 48px;
            min-width: 48px;
            border-radius: 8px;
            background: #007bff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
        }

        .section-title {
            margin-bottom: 12px;
        }

        .compact-row {
            margin-left: -6px;
            margin-right: -6px;
        }

        .compact-row > [class*="col-"] {
            padding-left: 6px;
            padding-right: 6px;
            margin-bottom: 12px;
        }

        .access-card {
            border-radius: 7px;
            margin-bottom: 0;
            width: 100%;
            max-width: 270px;
        }

        .access-card .card-body {
            display: flex;
            align-items: center;
            min-height: 74px;
            padding: 14px;
        }

        .access-icon {
            width: 44px;
            height: 44px;
            min-width: 44px;
            border-radius: 7px;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.1rem;
            margin-right: 12px;
        }

        /*
         * Cores próprias dos protocolos, mantendo o mesmo padrão visual.
         */
        .bg-mama {
            background: #e83e8c;
        }

        .btn-mama {
            background: #e83e8c;
            border-color: #e83e8c;
            color: #fff;
        }

        .btn-mama:hover,
        .btn-mama:focus {
            background: #d63384;
            border-color: #d63384;
            color: #fff;
        }

        /*
         * Todos os cards possuem exatamente a mesma altura.
         */
        .access-card {
            height: 162px;
            max-width: none;
        }

        .access-card .card-body {
            height: 112px;
            min-height: 112px;
        }

        .access-card .card-footer {
            height: 50px;
            min-height: 50px;
            display: flex;
            align-items: center;
        }

        .access-content {
            min-width: 0;
        }

        .access-content h6 {
            margin-bottom: 4px;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .access-content p {
            margin-bottom: 0;
            color: #6c757d;
            font-size: 0.8rem;
        }

        .access-card .card-footer {
            background: #fff;
            border-top: 1px solid #e9ecef;
            padding: 8px 12px;
            min-height: 42px;
        }

        /*
         * Mesmo padrão visual do menu da imagem de referência:
         * um único botão "Acessar" com menu suspenso.
         */
        .access-card .dropdown-menu {
            min-width: 215px;
        }

        /*
         * Mantém o tamanho visual padrão dos cards do sistema.
         * Em telas grandes os cards não ficam esticados.
         */
        .compact-row > [class*="col-"] {
            flex: 0 0 270px;
            max-width: 270px;
        }

        .access-card .dropdown-item {
            padding: 8px 12px;
            font-size: 0.9rem;
        }

        .access-card .dropdown-item i {
            width: 18px;
            text-align: center;
        }

        @media (max-width: 767.98px) {

            .content-header h1 {
                font-size: 1.5rem;
            }

            .central-icon {
                width: 42px;
                height: 42px;
                min-width: 42px;
            }

            .access-card {
                max-width: none;
                height: auto;
            }

            .access-card .card-body {
                height: auto;
                min-height: 74px;
            }

            .access-card .card-footer {
                height: auto;
                min-height: 50px;
            }

            .compact-row > [class*="col-"] {
                flex: 0 0 100%;
                max-width: 100%;
            }

            .access-card .card-body {
                min-height: 74px;
            }

            .access-card .dropdown-menu {
                min-width: 100%;
            }

        }

    </style>
@stop
