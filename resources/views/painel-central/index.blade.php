@extends('adminlte::page')

@section('title', 'Painel')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-desktop text-primary mr-2"></i>
                Painel
            </h1>

            <small class="text-muted">
                Central de atendimento e gerenciamento de filas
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
                <i class="fas fa-desktop"></i>
            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">
                    Central do Painel
                </h5>

                <p class="text-muted mb-0 small">
                    Acesse os recursos de atendimento, filas, TV e relatórios.
                </p>

            </div>

        </div>

    </div>

</div>


{{-- =====================================================
     MÓDULOS
     ===================================================== --}}

<div class="section-title">

    <h5 class="font-weight-bold mb-1">
        <i class="fas fa-th-large text-primary mr-2"></i>
        Módulos do Painel
    </h5>

    <small class="text-muted">
        Selecione o módulo que deseja acessar.
    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         TOTEM
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">
                    <i class="fas fa-tablet-alt"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Totem
                    </h6>

                    <p>
                        Gerencie o atendimento através do totem.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('painelfilaatendimentos.index') }}"
                    class="btn btn-primary btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         FILAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-success">
                    <i class="fas fa-users"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Filas
                    </h6>

                    <p>
                        Gerencie as filas de atendimento.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('postoescolher') }}"
                    class="btn btn-success btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         FILAS DO DIA
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-info">
                    <i class="fas fa-file-alt"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Filas do Dia
                    </h6>

                    <p>
                        Consulte as filas de atendimento do dia.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('filageral') }}"
                    class="btn btn-info btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         FILAS AGRUPADAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-secondary">
                    <i class="fas fa-layer-group"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Filas Agrupadas
                    </h6>

                    <p>
                        Visualize as filas agrupadas.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('filageralagrupado') }}"
                    class="btn btn-secondary btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         CONFIGURAÇÃO FILAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-warning">
                    <i class="fas fa-palette"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Configuração Filas
                    </h6>

                    <p>
                        Configure os recursos das filas.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('painelfilasconfiguracao') }}"
                    class="btn btn-warning btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         VISUALIZAR FILAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-dark">
                    <i class="fas fa-stream"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Visualizar Filas
                    </h6>

                    <p>
                        Visualize as filas em tempo real.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('filavisualizar') }}"
                    class="btn btn-dark btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         TV
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-danger">
                    <i class="fas fa-tv"></i>
                </div>

                <div class="access-content">

                    <h6>
                        TV
                    </h6>

                    <p>
                        Acesse o painel de chamadas da TV.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('tv.redirect') }}"
                    class="btn btn-danger btn-sm"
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

                <div class="access-icon bg-primary">
                    <i class="fas fa-chart-bar"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Relatórios
                    </h6>

                    <p>
                        Consulte os relatórios operacionais do Painel.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        class="btn btn-primary btn-sm dropdown-toggle"
                        type="button"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar
                    </button>

                    <div class="dropdown-menu">

                        <a
                            class="dropdown-item"
                            href="{{ route('relatstempofila') }}"
                        >
                            <i class="fas fa-clock mr-2"></i>
                            Tempo Atendimento
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('filafinalizados') }}"
                        >
                            <i class="fas fa-user-check mr-2"></i>
                            Finalizados por Usuário
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('relatstempofilaportipo') }}"
                        >
                            <i class="fas fa-business-time mr-2"></i>
                            Tempo Atendimento por Fila
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('relatsevasaofila') }}"
                        >
                            <i class="fas fa-user-slash mr-2"></i>
                            Evasão
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('relatoriorankingatendimento') }}"
                        >
                            <i class="fas fa-trophy mr-2"></i>
                            Ranking Operacional de Atendimentos
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('relatoriomapacalor') }}"
                        >
                            <i class="fas fa-fire mr-2"></i>
                            Mapa de Calor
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

    .section-title {
        border-left: 4px solid #007bff;
        padding-left: 12px;
        margin-bottom: 12px;
    }

    .compact-row {
        margin-left: -7px;
        margin-right: -7px;
    }

    .compact-row > [class*="col-"] {
        padding-left: 7px;
        padding-right: 7px;
        margin-bottom: 14px;
    }

    @media (min-width: 992px) {

        .compact-row > .col-lg-auto {
            flex: 0 0 300px;
            max-width: 300px;
        }

    }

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
        box-shadow: 0 4px 12px rgba(0, 0, 0, .10);
    }

    .access-card .card-body {
        padding: 13px 14px;
        display: flex;
        align-items: center;
        min-height: 82px;
    }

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

    .access-card .card-footer {
        background: #fff;
        border-top: 1px solid #f0f0f0;
        padding: 8px 14px;
    }

    .access-card .btn {
        font-size: 12px;
        padding: 4px 10px;
    }

    .access-card .dropdown-menu {
        max-height: 280px;
        overflow-y: auto;
        min-width: 270px;
    }

    .access-card .dropdown-item {
        font-size: 13px;
        padding: 8px 12px;
    }

    .access-card .dropdown-item i {
        width: 18px;
        text-align: center;
    }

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

    }

</style>

@stop