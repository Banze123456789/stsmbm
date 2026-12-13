
@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')
    <h1>
        <i class="fas fa-lock text-danger mr-2"></i>
        Acesso não autorizado
    </h1>
    <small class="text-muted">Escala de Plantão</small>
@stop

@section('content')

    <div class="row justify-content-center mt-3">

        <div class="col-12 col-lg-8">

            <div class="card card-outline card-danger shadow-sm">

                <div class="card-body text-center py-5">

                    <div class="mb-4">
                        <i
                            class="fas fa-user-lock text-danger"
                            style="font-size: 70px;"
                        ></i>
                    </div>

                    <h4 class="font-weight-bold mb-3">
                        Acesso não autorizado
                    </h4>

                    <p class="text-muted mb-4">
                        {{ $mensagem ?? 'Você não possui permissão para acessar o módulo de Escala de Plantão.' }}
                    </p>

                    <div class="d-flex justify-content-center flex-wrap">

                        <a
                            href="{{ url()->previous() }}"
                            class="btn btn-secondary mr-2 mb-2"
                        >
                            <i class="fas fa-arrow-left mr-1"></i>
                            Voltar
                        </a>

                        <a
                            href="{{ url('/') }}"
                            class="btn btn-primary mb-2"
                        >
                            <i class="fas fa-home mr-1"></i>
                            Página inicial
                        </a>

                    </div>

                </div>

            </div>

        </div>

    </div>

@stop
