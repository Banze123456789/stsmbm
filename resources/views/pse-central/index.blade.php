@extends('adminlte::page')

@section('title', 'PSE')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-school text-primary mr-2"></i>
                PSE
            </h1>

            <small class="text-muted">
                Programa Saúde na Escola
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
                <i class="fas fa-school"></i>
            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">
                    Central PSE
                </h5>

                <p class="text-muted mb-0 small">
                    Acesse os módulos do Programa Saúde na Escola.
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
        Módulos do PSE
    </h5>

    <small class="text-muted">
        Selecione o módulo que deseja acessar.
    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         AVALIAÇÕES ODONTOLÓGICAS
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">
                    <i class="fas fa-tooth"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Avaliações Odontológicas
                    </h6>

                    <p>
                        Acesse as avaliações odontológicas do PSE.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('pse.index') }}"
                    class="btn btn-primary btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         ACOMPANHAMENTO PSE / MUTIRÃO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-success">
                    <i class="fas fa-chart-line"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Acompanhamento PSE / Mutirão
                    </h6>

                    <p>
                        Consulte o acompanhamento das ações do PSE.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('pse.consolidado') }}"
                    class="btn btn-success btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         ACOMPANHAMENTO MUTIRÃO APOIO
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-info">
                    <i class="fas fa-tooth"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Acompanhamento Mutirão Apoio
                    </h6>

                    <p>
                        Acompanhe os registros do Mutirão Apoio.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('pse.mutirao_apoio.index') }}"
                    class="btn btn-info btn-sm"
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
                    <i class="fas fa-file-excel"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Relatórios
                    </h6>

                    <p>
                        Consulte os relatórios disponíveis do PSE.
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
                            href="{{ route('pse.relatorios.consolidado') }}"
                        >
                            <i class="fas fa-school mr-2 text-warning"></i>
                            Consolidado por Escola
                        </a>

                        <a
                            class="dropdown-item"
                            href="{{ route('pse.relatorios.mutirao_apoio') }}"
                        >
                            <i class="fas fa-tooth mr-2 text-warning"></i>
                            Mutirão Apoio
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

    }


    .access-card:hover {

        transform: translateY(-2px);

        box-shadow:
            0 4px 12px rgba(0, 0, 0, .10);

    }


    /*
    |--------------------------------------------------------------------------
    | Corpo do card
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

    }

</style>

@stop