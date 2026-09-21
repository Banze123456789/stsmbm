@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')

    <div class="d-flex align-items-center">

        <h1 class="m-0">
            <i class="fas fa-user-shield text-primary mr-2"></i>
            Administrador de Transportes
        </h1>

    </div>

    <small class="text-muted">
        Central de gerenciamento dos transportes
    </small>

@stop


@section('content')

    <div class="card card-outline card-primary shadow-sm">

        <div class="card-body">

            <div
                class="d-flex flex-column align-items-center justify-content-center text-center"
                style="min-height: 420px;"
            >

                {{-- Ícone --}}
                <div
                    class="mb-4 d-flex align-items-center justify-content-center"
                    style="
                        width: 120px;
                        height: 120px;
                        border-radius: 50%;
                        background-color: #eaf2ff;
                    "
                >

                    <i
                        class="fas fa-lock"
                        style="
                            font-size: 58px;
                            color: #6c757d;
                        "
                    ></i>

                </div>


                {{-- Título --}}
                <h2 class="font-weight-bold mb-3">

                    Acesso não autorizado

                </h2>


                {{-- Mensagem --}}
                <p
                    class="text-muted mb-1"
                    style="font-size: 16px;"
                >

                    Você não possui permissão para acessar o
                    Administrador de Transportes.

                </p>


                <p
                    class="text-muted mb-4"
                    style="font-size: 15px;"
                >

                    Entre em contato com o administrador do sistema
                    caso necessite de acesso.

                </p>


                {{-- Botão --}}
                <a
                    href="{{ route('home') }}"
                    class="btn btn-primary"
                >

                    <i class="fas fa-arrow-left mr-1"></i>

                    Voltar para o início

                </a>

            </div>

        </div>

    </div>

@stop