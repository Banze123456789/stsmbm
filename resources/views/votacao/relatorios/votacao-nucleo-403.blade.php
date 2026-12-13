@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')
    <h1>
        Acesso não autorizado
    </h1>
@stop

@section('content')

    <div class="card card-danger">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-lock"></i>
                Acesso restrito
            </h3>
        </div>

        <div class="card-body text-center">

            <div class="mb-4">
                <i
                    class="fas fa-user-lock text-danger"
                    style="font-size: 70px;"
                ></i>
            </div>

            <h4>
                Você não possui permissão para acessar este relatório.
            </h4>

            <p class="text-muted">
                Solicite ao administrador do sistema a liberação do acesso
                à Participação na Votação.
            </p>

            <a
                href="{{ url()->previous() }}"
                class="btn btn-secondary"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>

        </div>

    </div>

@stop