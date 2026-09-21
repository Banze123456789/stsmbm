@extends('adminlte::page')

@section('title', 'Acesso não autorizado')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="m-0">
                <i class="fas fa-lock text-danger mr-2"></i>
                Acesso não autorizado
            </h1>
            <small class="text-muted">
                Comissão de Votação
            </small>
        </div>
    </div>
@stop

@section('content')
<div class="row justify-content-center">
    <div class="col-12 col-md-10 col-lg-7">
        <div class="card card-danger card-outline">
            <div class="card-body text-center py-5">

                <div class="mb-4">
                    <i class="fas fa-user-lock text-danger" style="font-size: 64px;"></i>
                </div>

                <h3 class="font-weight-bold mb-3">
                    Acesso não autorizado
                </h3>

                <p class="text-muted mb-4">
                    {{ $mensagem ?? 'Você não possui permissão para acessar o módulo de Votação.' }}
                </p>

                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left mr-1"></i>
                    Voltar
                </a>

                <a href="{{ route('home') }}" class="btn btn-primary ml-1">
                    <i class="fas fa-home mr-1"></i>
                    Página inicial
                </a>

            </div>
        </div>
    </div>
</div>
@stop
