@extends('adminlte::page')

@section('title', 'Tecnologia da Informação')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-network-wired text-secondary mr-2"></i>
                Tecnologia da Informação
            </h1>

            <small class="text-muted">
                Central de Tecnologia da Informação
            </small>

        </div>

    </div>

@stop


@section('content')

@php
    // Controle de acesso da Escala isolado nesta view para não alterar o TIController.
    // Sem tabela ou sem registro, o usuário permanece sem acesso.
    $podeAcessarEscalas = false;

    if (\Illuminate\Support\Facades\Schema::hasTable('escala_usuario_acessos')) {
        $perfilEscala = \Illuminate\Support\Facades\DB::table('escala_usuario_acessos')
            ->where('usuario_id', auth()->id())
            ->value('perfil');

        $podeAcessarEscalas = in_array($perfilEscala, ['super-admin', 'analista'], true);
    }
@endphp


{{-- =====================================================
     CABEÇALHO
     ===================================================== --}}

<div class="card card-secondary card-outline mb-3">

    <div class="card-body py-3">

        <div class="d-flex align-items-center">

            <div class="central-icon mr-3">

                <i class="fas fa-network-wired"></i>

            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">
                    Central de TI
                </h5>

                <p class="text-muted mb-0 small">
                    Acesse os módulos de Tecnologia da Informação
                    disponíveis no SIS20.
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

        <i class="fas fa-tools text-secondary mr-2"></i>

        Módulos de TI

    </h5>

    <small class="text-muted">

        Selecione o módulo que deseja acessar.

    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         PASSA PLANTÃO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">

                    <i class="fas fa-exchange-alt"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Passa Plantão
                    </h6>

                    <p>
                        Acesse o módulo Passa Plantão.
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
                            href="{{ route('passaplantao.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-exchange-alt mr-2 text-primary"></i>

                            Passa Plantão

                        </a>

                        <a
                            href="{{ route('passaplantao.pesquisa') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-search mr-2 text-primary"></i>

                            Pesquisa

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

                <div class="access-icon bg-info">

                    <i class="fas fa-laptop"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Equipamentos
                    </h6>

                    <p>
                        Gerencie os recursos e atendimentos de TI.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-info btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('atendimentos.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-tools mr-2 text-info"></i>

                            Atendimentos

                        </a>


                        <div class="dropdown-divider"></div>


                        <h6 class="dropdown-header">

                            <i class="fas fa-chart-bar mr-1"></i>

                            Relatórios

                        </h6>


                        <a
                            href="{{ route('equipamento.relatorios.devolvidos') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-undo mr-2 text-info"></i>

                            Equipamentos Devolvidos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         ALMOXARIFADO DE INFORMÁTICA
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-warning">

                    <i class="fas fa-boxes"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Almoxarifado de Informática
                    </h6>

                    <p>
                        Controle de materiais e estoque de TI.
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

                    <div class="dropdown-menu">


                        {{-- Dashboard --}}

                        <a
                            href="{{ route('almoxarifado.dashboard') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-tachometer-alt mr-2 text-warning"></i>

                            Dashboard

                        </a>


                        {{-- Solicitações --}}

                        <a
                            href="{{ route('almoxarifado.solicitacoes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-clipboard-list mr-2 text-warning"></i>

                            Solicitações

                        </a>


                        {{-- Movimentações --}}

                        <a
                            href="{{ route('almoxarifado.movimentacoes.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-exchange-alt mr-2 text-warning"></i>

                            Movimentações

                        </a>


                        <div class="dropdown-divider"></div>


                        {{-- Relatórios --}}

                        <h6 class="dropdown-header">

                            <i class="fas fa-chart-bar mr-1"></i>

                            Relatórios

                        </h6>


                        <a
                            href="{{ route('almoxarifado.relatorios.consumo') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-chart-bar mr-2 text-warning"></i>

                            Consumo Mensal

                        </a>


                        <a
                            href="{{ route('almoxarifado.relatorios.saldo') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-boxes mr-2 text-warning"></i>

                            Saldo Atual

                        </a>


                        <a
                            href="{{ route('almoxarifado.relatorios.saldo.tipo') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-layer-group mr-2 text-warning"></i>

                            Relatório Saldo por Tipo

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>



    {{-- =================================================
         DESLOCAMENTO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-purple">

                    <i class="fas fa-route"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Deslocamento
                    </h6>

                    <p>
                        Registre e acompanhe deslocamentos entre unidades.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-secondary btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('deslocamentos.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-route mr-2 text-secondary"></i>

                            Gerenciar deslocamentos

                        </a>

                        <div class="dropdown-divider"></div>

                        <h6 class="dropdown-header">

                            <i class="fas fa-chart-bar mr-1"></i>

                            Relatórios

                        </h6>

                        <a
                            href="{{ route('deslocamentos.relatorios') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-chart-line mr-2 text-success"></i>

                            Relatórios de deslocamentos

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>


    {{-- =================================================
         ESCALA DE PLANTÃO
         ================================================= --}}

    @if($podeAcessarEscalas)

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-success">

                    <i class="fas fa-calendar-alt"></i>

                </div>

                <div class="access-content">

                    <h6>
                        Escala de Plantão
                    </h6>

                    <p>
                        Consulte e gerencie escalas, folgas e coberturas.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <div class="dropdown">

                    <button
                        type="button"
                        class="btn btn-success btn-sm dropdown-toggle"
                        data-toggle="dropdown"
                        aria-haspopup="true"
                        aria-expanded="false"
                    >

                        <i class="fas fa-arrow-right mr-1"></i>

                        Acessar

                    </button>

                    <div class="dropdown-menu">

                        <a
                            href="{{ route('escala12x36.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-calendar-check mr-2 text-success"></i>

                            Escala 12x36

                        </a>

                        <a
                            href="{{ route('escala40h.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-calendar-alt mr-2 text-success"></i>

                            Escala 40h

                        </a>

                        <a
                            href="{{ route('plantao-analistas.index') }}"
                            class="dropdown-item"
                        >

                            <i class="fas fa-user-clock mr-2 text-success"></i>

                            Plantonistas

                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

    @endif


</div>


@stop



{{-- =====================================================
     CSS
     ===================================================== --}}

@section('css')

<style>

    /*
    |--------------------------------------------------------------------------
    | Título da seção
    |--------------------------------------------------------------------------
    */

    .section-title {

        border-left: 4px solid #6c757d;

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

        position: relative;

        z-index: 1;

        overflow: visible;

    }

    /*
    |--------------------------------------------------------------------------
    | Dropdown aberto acima dos outros cards
    |--------------------------------------------------------------------------
    |
    | No celular/tablet, o menu não pode ficar atrás do card seguinte.
    | Elevamos somente o card que possui o dropdown aberto.
    |
    */

    .access-card:has(.dropdown.show) {

        z-index: 1070;

    }

    .access-card .dropdown-menu {

        z-index: 1080;

    }


    .access-card:hover {

        transform: translateY(-2px);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, .10);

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

        min-width: 245px;

        font-size: 13px;

    }


    .access-card .dropdown-item {

        padding: 7px 12px;

    }


    .access-card .dropdown-header {

        padding: 6px 12px;

        font-size: 11px;

        text-transform: uppercase;

        font-weight: 600;

    }


    /*
    |--------------------------------------------------------------------------
    | Ícone do cabeçalho
    |--------------------------------------------------------------------------
    */

    .central-icon {

        width: 48px;

        height: 48px;

        border-radius: 8px;

        background: #6c757d;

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

    }

</style>

@stop