@extends('adminlte::page')

@section('title', 'Visualizar Motorista')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-id-card text-info"></i>

            Visualizar Cadastro

        </h1>

        <small class="text-muted">

            Detalhes do motorista ou motoboy cadastrado.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.motoristas.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


<div class="card card-info card-outline">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-user"></i>

            Dados do Cadastro

        </h3>

    </div>


    <div class="card-body">


        {{-- ================================================= --}}
        {{-- TIPO --}}
        {{-- ================================================= --}}

        <div class="row">

            <div class="col-md-6">

                <p>

                    <strong>Tipo:</strong>

                    @if(($motorista->tipo ?? 'MOTORISTA') === 'MOTOBOY')

                        <span class="badge badge-info">

                            <i class="fas fa-motorcycle"></i>

                            Motoboy

                        </span>

                    @else

                        <span class="badge badge-primary">

                            <i class="fas fa-car"></i>

                            Motorista

                        </span>

                    @endif

                </p>

            </div>


            <div class="col-md-6">

                <p>

                    <strong>Nome:</strong>

                    {{ $motorista->nome }}

                </p>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- CONTATO --}}
        {{-- ================================================= --}}

        <div class="row">

            <div class="col-md-6">

                <p>

                    <strong>Telefone:</strong>

                    {{ $motorista->telefone ?? '-' }}

                </p>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- HABILITAÇÃO --}}
        {{-- ================================================= --}}

        <div class="card card-light mt-3">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-id-card"></i>

                    Habilitação

                </h3>

            </div>


            <div class="card-body">

                <div class="row">


                    <div class="col-md-6">

                        <p>

                            <strong>CNH:</strong>

                            {{ $motorista->cnh ?? '-' }}

                        </p>

                    </div>


                    <div class="col-md-6">

                        <p>

                            <strong>Validade CNH:</strong>

                            @if($motorista->validade_cnh)

                                {{ \Carbon\Carbon::parse($motorista->validade_cnh)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </p>

                    </div>


                </div>

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- STATUS --}}
        {{-- ================================================= --}}

        <div class="row mt-3">

            <div class="col-md-6">

                <p>

                    <strong>Status:</strong>


                    @if($motorista->ativo)

                        <span class="badge badge-success">

                            Ativo

                        </span>

                    @else

                        <span class="badge badge-danger">

                            Inativo

                        </span>

                    @endif

                </p>

            </div>


            <div class="col-md-6">

                <p>

                    <strong>Cadastrado em:</strong>

                    {{ $motorista->created_at
                        ? $motorista->created_at->format('d/m/Y H:i')
                        : '-'
                    }}

                </p>

            </div>

        </div>


    </div>


    {{-- ================================================= --}}
    {{-- AÇÕES --}}
    {{-- ================================================= --}}

    <div class="card-footer text-right">


        <a
            href="{{ route('transportes.motoristas.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>


        <a
            href="{{ route('transportes.motoristas.edit', $motorista->id) }}"
            class="btn btn-warning">

            <i class="fas fa-edit"></i>

            Editar

        </a>


    </div>


</div>

@stop


@section('css')

<style>

    .card-light {

        border: 1px solid #dee2e6;

    }


    .card-light > .card-header {

        background-color: #f8f9fa;

    }


    .badge {

        font-size: 90%;

    }


    p {

        margin-bottom: .75rem;

    }

</style>

@stop