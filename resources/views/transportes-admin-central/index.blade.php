@extends('adminlte::page')

@section('title', 'Administrador de Transportes')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-user-shield text-primary mr-2"></i>
                Administrador de Transportes
            </h1>

            <small class="text-muted">
                Central de gerenciamento dos transportes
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
                <i class="fas fa-shuttle-van"></i>
            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">
                    Central do Administrador
                </h5>

                <p class="text-muted mb-0 small">
                    Acesse os módulos administrativos disponíveis
                    para gerenciamento dos transportes.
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
        Módulos de Transportes
    </h5>

    <small class="text-muted">
        Selecione o módulo que deseja acessar.
    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         SOLICITAR E AGENDAR
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">
                    <i class="fas fa-car"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Solicitar e Agendar
                    </h6>

                    <p>
                        Registre e agende solicitações de transporte.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.admin.solicitacoes.create') }}"
                    class="btn btn-primary btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         APROVAR SOLICITAÇÕES
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-success">
                    <i class="fas fa-check-circle"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Aprovar Solicitações
                    </h6>

                    <p>
                        Gerencie e aprove solicitações de transporte.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.solicitacoes.aprovacoes') }}"
                    class="btn btn-success btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         VIAGENS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">
                    <i class="fas fa-route"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Viagens
                    </h6>

                    <p>
                        Gerencie as viagens de transporte.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.viagens.index') }}"
                    class="btn btn-primary btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         AGENDA
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-info">
                    <i class="fas fa-calendar-alt"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Agenda de Transportes
                    </h6>

                    <p>
                        Consulte e organize a agenda dos transportes.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.agenda.index') }}"
                    class="btn btn-info btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         AGENDAMENTOS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-secondary">
                    <i class="fas fa-calendar-check"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Agendamentos
                    </h6>

                    <p>
                        Consulte e gerencie os agendamentos realizados.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('transportes.agendamentos.index') }}"
                    class="btn btn-secondary btn-sm"
                >

                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar

                </a>

            </div>

        </div>

    </div>



    {{-- =================================================
         CONFIGURAÇÕES
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-warning">
                    <i class="fas fa-cogs"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Configurações
                    </h6>

                    <p>
                        Acesse as configurações do módulo.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        class="btn btn-warning btn-sm dropdown-toggle"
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
                            href="{{ route('transportes.veiculos.index') }}"
                        >

                            <i class="fas fa-car mr-2 text-warning"></i>
                            Veículos

                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('transportes.motoristas.index') }}"
                        >

                            <i class="fas fa-id-card mr-2 text-warning"></i>
                            Motoristas

                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('transportes.motoristas_veiculos.index') }}"
                        >

                            <i class="fas fa-link mr-2 text-warning"></i>
                            Vínculos Motorista / Veículo

                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('transportes.configuracoes.index') }}"
                        >

                            <i class="fas fa-sliders-h mr-2 text-warning"></i>
                            Parâmetros

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         RELATÓRIOS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-dark">
                    <i class="fas fa-chart-bar"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Relatórios
                    </h6>

                    <p>
                        Consulte os relatórios do módulo de transportes.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        class="btn btn-dark btn-sm dropdown-toggle"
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
                            href="{{ route('transportes.relatorios.index') }}"
                        >

                            <i class="fas fa-chart-line mr-2"></i>
                            Utilização dos Transportes

                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('transportes.relatorios.historico') }}"
                        >

                            <i class="fas fa-history mr-2"></i>
                            Histórico das Solicitações

                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('transportes.relatorios.motoboy.remanejamento') }}"
                        >

                            <i class="fas fa-motorcycle mr-2"></i>
                            Motoboy e Remanejamento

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

    /*
    |--------------------------------------------------------------------------
    | Título da seção
    |--------------------------------------------------------------------------
    */

    .section-title {

        border-left: 4px solid #007bff;

        padding-left: 12px;

        margin-bottom: 12px;

    }


    /*
    |--------------------------------------------------------------------------
    | Linha dos cards
    |--------------------------------------------------------------------------
    */

    .compact-row {

        margin-left: -7px;
        margin-right: -7px;

    }


    .compact-row > [class*="col-"] {

        padding-left: 7px;
        padding-right: 7px;

        margin-bottom: 14px;

    }


    /*
    |--------------------------------------------------------------------------
    | Largura dos cards
    |--------------------------------------------------------------------------
    */

    @media (min-width: 992px) {

        .compact-row > .col-lg-auto {

            flex: 0 0 300px;

            max-width: 300px;

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Card
    |--------------------------------------------------------------------------
    */

    .access-card {

        width: 100%;

        border: 1px solid #dee2e6;

        border-radius: 6px;

        margin-bottom: 0;

        transition:
            transform .15s ease,
            box-shadow .15s ease;

        /*
        | Necessário para o dropdown poder elevar
        | somente o card que está aberto.
        */
        position: relative;

    }


    .access-card:hover {

        transform: translateY(-2px);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, .10);

    }


    /*
    |--------------------------------------------------------------------------
    | Card com dropdown aberto
    |--------------------------------------------------------------------------
    |
    | O Bootstrap coloca o dropdown em z-index próprio.
    | Porém cada card pode criar uma camada acima do anterior.
    | Quando o menu abre, elevamos somente aquele card.
    |
    */

    .access-card.dropdown-open {

        z-index: 1060 !important;

    }


    .access-card.dropdown-open .dropdown-menu {

        z-index: 1061 !important;

    }


    /*
    |--------------------------------------------------------------------------
    | Corpo
    |--------------------------------------------------------------------------
    */

    .access-card .card-body {

        padding: 13px 14px;

        display: flex;

        align-items: center;

        min-height: 82px;

    }


    /*
    |--------------------------------------------------------------------------
    | Ícone
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | Conteúdo
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | Rodapé
    |--------------------------------------------------------------------------
    */

    .access-card .card-footer {

        background: #fff;

        border-top: 1px solid #f0f0f0;

        padding: 8px 14px;

    }


    .access-card .btn {

        font-size: 12px;

        padding: 4px 10px;

    }


    /*
    |--------------------------------------------------------------------------
    | Dropdown
    |--------------------------------------------------------------------------
    */

    .access-card .dropdown-menu {

        max-height: 280px;

        overflow-y: auto;

        min-width: 245px;

        z-index: 1061;

    }


    .access-card .dropdown-item {

        font-size: 13px;

        padding: 8px 12px;

    }


    .access-card .dropdown-item i {

        width: 18px;

        text-align: center;

    }


    /*
    |--------------------------------------------------------------------------
    | Ícone da central
    |--------------------------------------------------------------------------
    */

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


    /*
    |--------------------------------------------------------------------------
    | Responsividade
    |--------------------------------------------------------------------------
    */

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


        /*
        | Impede o submenu de ficar maior que a tela.
        */

        .access-card .dropdown-menu {

            max-width: calc(100vw - 30px);

        }

    }


</style>

@stop



@section('js')

<script>

    /*
    |--------------------------------------------------------------------------
    | Controle visual do card com dropdown aberto
    |--------------------------------------------------------------------------
    |
    | Quando o Bootstrap abre um dropdown, adicionamos a classe
    | "dropdown-open" somente no card correspondente.
    |
    | Isso faz o card ficar acima dos demais cards, evitando que
    | o próximo card cubra o submenu em telas pequenas.
    |
    */

    $(document).on('shown.bs.dropdown', '.access-card .dropdown', function () {

        $('.access-card.dropdown-open')
            .removeClass('dropdown-open');

        $(this)
            .closest('.access-card')
            .addClass('dropdown-open');

    });


    /*
    |--------------------------------------------------------------------------
    | Ao fechar
    |--------------------------------------------------------------------------
    */

    $(document).on('hidden.bs.dropdown', '.access-card .dropdown', function () {

        $(this)
            .closest('.access-card')
            .removeClass('dropdown-open');

    });

</script>

@stop