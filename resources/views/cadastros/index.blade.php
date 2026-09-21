@extends('adminlte::page')

@section('title', 'Cadastros Base')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">

                <i class="fas fa-database text-primary mr-2"></i>

                Cadastros Base

            </h1>

            <small class="text-muted">

                Central de cadastros e configurações do SIS20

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

                <i class="fas fa-database"></i>

            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">

                    Central de Cadastros

                </h5>

                <p class="text-muted mb-0 small">

                    Acesse os principais cadastros e configurações
                    utilizados pelo SIS20.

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

        Módulos de Cadastro

    </h5>

    <small class="text-muted">

        Selecione o módulo que deseja acessar.

    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         SERVIÇOS DE SAÚDE
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">

                    <i class="fas fa-hospital"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Serviços de Saúde
                    </h6>

                    <p>
                        Gerencie as unidades e serviços de saúde.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('unidades.index') }}"
                    class="btn btn-primary btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>

                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         ESCOLAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-success">

                    <i class="fas fa-school"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Escolas
                    </h6>

                    <p>
                        Gerencie o cadastro de escolas.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('escolas.index') }}"
                    class="btn btn-success btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>

                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         PAINEL ESPECIALIDADES
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-info">

                    <i class="fas fa-tv"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Painel Especialidades
                    </h6>

                    <p>
                        Configure setores, guichês, filas e status.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-info btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        data-display="static"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('painelsetor.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-building mr-2 text-info"></i>

                            Setores

                        </a>


                        <a
                            href="{{ route('painelguiche.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-headset mr-2 text-info"></i>

                            Guichês

                        </a>


                        <a
                            href="{{ route('painelfilas.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-users mr-2 text-info"></i>

                            Filas

                        </a>


                        <a
                            href="{{ route('painelstatus.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-info-circle mr-2 text-info"></i>

                            Cadastro Status Atendimento

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         EQUIPAMENTOS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-secondary">

                    <i class="fas fa-laptop"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Equipamentos
                    </h6>

                    <p>
                        Gerencie categorias, empresas e equipamentos.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        data-display="static"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('categorias.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-tags mr-2 text-secondary"></i>

                            Categorias

                        </a>


                        <a
                            href="{{ route('empresas.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-building mr-2 text-secondary"></i>

                            Empresas

                        </a>


                        <a
                            href="{{ route('equipamentos.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-box mr-2 text-secondary"></i>

                            Cadastro de Equipamentos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         ALMOXARIFADO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-warning">

                    <i class="fas fa-boxes"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Almoxarifado
                    </h6>

                    <p>
                        Controle materiais, estoque e movimentações.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-warning btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        data-display="static"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu almoxarifado-menu">


                        <a
                            href="{{ route('almoxarifado.fornecedores.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-tags mr-2 text-warning"></i>

                            Fornecedores

                        </a>


                        <a
                            href="{{ route('almoxarifado.tipos.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-tags mr-2 text-warning"></i>

                            Tipos

                        </a>


                        <a
                            href="{{ route('almoxarifado.materiais.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-box mr-2 text-warning"></i>

                            Materiais

                        </a>


                        <a
                            href="{{ route('almoxarifado.lotes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-layer-group mr-2 text-warning"></i>

                            Lote | Entrada de Material

                        </a>


                        <a
                            href="{{ route('almoxarifado.aprovacoes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-check-circle mr-2 text-warning"></i>

                            Aprovação de Solicitações

                        </a>


                        <a
                            href="{{ route('almoxarifado.expedicoes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-dolly-flatbed mr-2 text-warning"></i>

                            Expedições | Liberar Material

                        </a>


                        <a
                            href="{{ route('almoxarifado.inventarios.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-clipboard-check mr-2 text-warning"></i>

                            Inventários

                        </a>


                        <a
                            href="{{ route('almoxarifado.solicitacao-compra.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-shopping-cart mr-2 text-warning"></i>

                            Solicitação de Compra

                        </a>


                        <a
                            href="{{ route('almoxarifado.solicitacao-compra.lista') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-file-invoice-dollar mr-2 text-warning"></i>

                            Solicitações de Compra Geradas

                        </a>


                        <div class="dropdown-divider"></div>


                        <h6 class="dropdown-header">

                            <i class="fas fa-chart-bar mr-1"></i>

                            Relatórios

                        </h6>


                        <a
                            href="{{ route('almoxarifado.inventarios.relatorio') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-chart-line mr-2 text-warning"></i>

                            Relatório de Inventários

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         UNIFICAÇÃO DE PACIENTES
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">

                    <i class="fas fa-user-check"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Unificação de Pacientes
                    </h6>

                    <p>
                        Consulte e gerencie unificações de pacientes.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-primary btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        data-display="static"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('pacientes.unificacoes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-history mr-2 text-primary"></i>

                            Histórico de Unificações

                        </a>

                        <a
                            href="{{ route('pacientes.unificacoes.manual') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-user-plus mr-2 text-primary"></i>

                            Unificação Manual

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =================================================
         VOTAÇÃO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-dark">

                    <i class="fas fa-vote-yea"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Votação
                    </h6>

                    <p>
                        Gerencie os eventos do sistema de votação.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-dark btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        data-display="static"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('votacao-eventos.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-calendar-check mr-2 text-dark"></i>

                            Eventos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


</div>


@stop



{{-- =====================================================
     CSS
     ===================================================== --}}

@section('css')

<style>

    /* =========================================================
       CADASTROS BASE — VISUAL MODERNO E COMPACTO
       Somente apresentação visual.
       Rotas, links, permissões e dropdowns permanecem intactos.
       ========================================================= */

    .section-title {
        border-left: 4px solid #007bff;
        padding-left: 11px;
        margin-bottom: 10px;
    }

    .section-title h5 {
        color: #172033;
        font-size: 15px;
        margin-bottom: 2px !important;
    }

    .section-title small {
        color: #7b8794 !important;
        font-size: 11px;
    }

    .compact-row {
        margin-left: -5px;
        margin-right: -5px;
    }

    .compact-row > [class*="col-"] {
        padding-left: 5px;
        padding-right: 5px;
        margin-bottom: 10px;
    }

    /* Cards com largura controlada */
    @media (min-width: 992px) {

        .compact-row > .col-lg-auto {
            flex: 0 0 300px;
            max-width: 300px;
        }

    }

    .access-card {
        width: 100%;
        border: 1px solid #e0e6ed;
        border-radius: 8px;
        margin-bottom: 0;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .055);
        position: relative;
        overflow: visible;
        transition:
            transform .15s ease,
            box-shadow .15s ease,
            border-color .15s ease;
    }

    .access-card:hover {
        transform: translateY(-2px);
        border-color: #cbd8e6;
        box-shadow: 0 7px 18px rgba(15, 23, 42, .10);
    }

    .access-card .card-body {
        padding: 11px 12px;
        min-height: 76px;
        display: flex;
        align-items: center;
    }

    .access-icon {
        width: 40px;
        height: 40px;
        min-width: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 16px;
        margin-right: 11px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, .08);
    }

    .access-content {
        min-width: 0;
        flex: 1;
    }

    .access-content h6 {
        margin: 0 0 3px 0;
        color: #172033;
        font-size: 13px;
        line-height: 1.2;
        font-weight: 700;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .access-content p {
        margin: 0;
        color: #718096;
        font-size: 10.5px;
        line-height: 1.35;
    }

    .access-card .card-footer {
        background: #fafbfd;
        border-top: 1px solid #edf0f4;
        padding: 7px 12px;
        border-radius: 0 0 8px 8px;
    }

    .access-card .btn {
        border-radius: 5px;
        font-size: 10.5px;
        line-height: 1.35;
        padding: 4px 9px;
        box-shadow: none;
    }

    .access-card .btn:hover {
        box-shadow: 0 2px 6px rgba(0, 0, 0, .10);
    }

    /* Dropdowns */
    .access-card .dropdown {
        position: relative;
    }

    .access-card .dropdown-menu {
        min-width: 245px;
        font-size: 12px;
        border: 1px solid #e1e7ef;
        border-radius: 7px;
        padding: 4px 0;
        box-shadow: 0 9px 24px rgba(15, 23, 42, .14);
        z-index: 1050;
    }

    .access-card .dropdown-item {
        padding: 7px 12px;
        white-space: normal;
        line-height: 1.3;
    }

    .access-card .dropdown-item:hover {
        background: #f3f7fb;
    }

    .access-card .dropdown-header {
        padding: 6px 12px;
        font-size: 10px;
        text-transform: uppercase;
        font-weight: 700;
        color: #6c757d;
    }

    .access-card .dropdown-divider {
        margin: 4px 0;
    }

    /* Almoxarifado */
    .access-card .almoxarifado-menu {
        max-height: 300px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .access-card .almoxarifado-menu::-webkit-scrollbar {
        width: 6px;
    }

    .access-card .almoxarifado-menu::-webkit-scrollbar-track {
        background: #f1f3f5;
    }

    .access-card .almoxarifado-menu::-webkit-scrollbar-thumb {
        background: #c5cbd3;
        border-radius: 4px;
    }

    .access-card .almoxarifado-menu::-webkit-scrollbar-thumb:hover {
        background: #999;
    }

    /* Card com dropdown fica acima dos demais */
    .access-card:focus-within {
        z-index: 1050;
    }

    .access-card .dropdown.show {
        z-index: 1060;
    }

    .access-card .dropdown-menu.show {
        z-index: 1060;
    }

    /* Central de Cadastros */
    .card.card-primary.card-outline {
        border: 1px solid #dfe6ee;
        border-top: 3px solid #007bff;
        border-radius: 8px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .065);
    }

    .card.card-primary.card-outline .card-body {
        padding: 13px 18px;
    }

    .central-icon {
        width: 48px;
        height: 48px;
        min-width: 48px;
        border-radius: 9px;
        background: #007bff;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 21px;
        box-shadow: 0 3px 8px rgba(0, 123, 255, .20);
    }

    /* Cabeçalho da página */
    .content-header h1 {
        color: #172033;
        font-size: 25px;
        font-weight: 600;
    }

    .content-header small {
        font-size: 11px;
    }

    /* Responsividade */
    @media (max-width: 991.98px) {

        .compact-row > [class*="col-"] {
            margin-bottom: 10px;
        }

    }

    @media (max-width: 767.98px) {

        .content-header h1 {
            font-size: 22px;
        }

        .access-card .card-body {
            min-height: 72px;
        }

        .access-card .dropdown-menu {
            min-width: 230px;
            max-width: calc(100vw - 30px);
        }

        .card.card-primary.card-outline .card-body {
            padding: 12px 14px;
        }

    }


    /* =========================================================
       AJUSTE FINAL — CARDS MAIS ESTREITOS E COMPACTOS
       ========================================================= */

    @media (min-width: 992px) {

        .compact-row {
            display: flex !important;
            flex-wrap: wrap !important;
            align-items: flex-start !important;
            gap: 10px !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
        }

        .compact-row > .col-lg-auto {
            flex: 0 0 270px !important;
            width: 270px !important;
            max-width: 270px !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
            margin-bottom: 0 !important;
        }

        .access-card {
            width: 270px !important;
            min-height: 0 !important;
            border-radius: 8px !important;
        }

        .access-card .card-body {
            min-height: 68px !important;
            height: 68px !important;
            padding: 9px 10px !important;
        }

        .access-icon {
            width: 36px !important;
            height: 36px !important;
            min-width: 36px !important;
            margin-right: 9px !important;
            font-size: 14px !important;
        }

        .access-content h6 {
            font-size: 12px !important;
            margin-bottom: 2px !important;
        }

        .access-content p {
            font-size: 9.5px !important;
            line-height: 1.25 !important;
        }

        .access-card .card-footer {
            padding: 6px 10px !important;
        }

        .access-card .btn {
            font-size: 10px !important;
            padding: 3px 8px !important;
        }

    }

    @media (min-width: 1400px) {

        .compact-row > .col-lg-auto {
            flex-basis: 270px !important;
            width: 270px !important;
            max-width: 270px !important;
        }

    }

    @media (max-width: 991.98px) {

        .compact-row {
            margin-left: -5px !important;
            margin-right: -5px !important;
        }

        .compact-row > [class*="col-"] {
            padding-left: 5px !important;
            padding-right: 5px !important;
        }

    }

</style>

@stop
