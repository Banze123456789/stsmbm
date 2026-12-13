@extends('adminlte::page')

@section('title', 'Banco de Dentes')

@section('content_header')

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

        <div>

            <h1 class="m-0">
                <i class="fas fa-tooth text-primary mr-2"></i>
                Banco de Dentes
            </h1>

            <small class="text-muted">
                Central de cadastro e gerenciamento do Banco de Dentes
            </small>

        </div>

    </div>

@stop


@section('content')


{{-- =====================================================
     VERIFICAÇÃO DE ACESSO AO RELATÓRIO
     ===================================================== --}}

@php

    $temAcessoRelatorio = \App\Models\BancoDente\BancoDentePermissao::query()
        ->where('idusuario', auth()->id())
        ->where('ativo', true)
        ->exists();

@endphp


{{-- =====================================================
     CABEÇALHO
     ===================================================== --}}

<div class="card card-primary card-outline mb-3">

    <div class="card-body py-3">

        <div class="d-flex align-items-center">

            <div class="central-icon mr-3">
                <i class="fas fa-tooth"></i>
            </div>

            <div>

                <h5 class="mb-1 font-weight-bold">
                    Central do Banco de Dentes
                </h5>

                <p class="text-muted mb-0 small">
                    Acesse os recursos de cadastro e gerenciamento do Banco de Dentes.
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
        Módulos do Banco de Dentes
    </h5>

    <small class="text-muted">
        Selecione o módulo que deseja acessar.
    </small>

</div>


<div class="row compact-row">


    {{-- =================================================
         BANCO DE DENTES
         ================================================= --}}

    <div class="col-12 col-sm-6 col-lg-auto">

        <div class="card access-card">

            <div class="card-body">

                <div class="access-icon bg-primary">
                    <i class="fas fa-tooth"></i>
                </div>

                <div class="access-content">

                    <h6>
                        Banco de Dentes
                    </h6>

                    <p>
                        Cadastre e consulte os registros de dentes extraídos.
                    </p>

                </div>

            </div>

            <div class="card-footer">

                <a
                    href="{{ route('banco-dentes.index') }}"
                    class="btn btn-primary btn-sm"
                >
                    <i class="fas fa-arrow-right mr-1"></i>
                    Acessar
                </a>

            </div>

        </div>

    </div>


    {{-- =================================================
         RELATÓRIO GERAL
         EXIBIDO SOMENTE PARA USUÁRIO AUTORIZADO
         ================================================= --}}

    @if ($temAcessoRelatorio)

        <div class="col-12 col-sm-6 col-lg-auto">

            <div class="card access-card">

                <div class="card-body">

                    <div class="access-icon bg-success">
                        <i class="fas fa-chart-bar"></i>
                    </div>

                    <div class="access-content">

                        <h6>
                            Relatório Geral
                        </h6>

                        <p>
                            Consulte os registros do Banco de Dentes de todas as unidades.
                        </p>

                    </div>

                </div>

                <div class="card-footer">

                    <a
                        href="{{ route('banco-dentes.relatorios.index') }}"
                        class="btn btn-success btn-sm"
                    >
                        <i class="fas fa-chart-bar mr-1"></i>
                        Acessar relatório
                    </a>

                </div>

            </div>

        </div>

    @endif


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