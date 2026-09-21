@extends('adminlte::page')

@section('title', 'Resultado da Eleição')

@section('content_header')
<div class="d-flex justify-content-between align-items-center">
    <div>
        <h1>
            <i class="fas fa-lock text-warning"></i>
            Resultado da Eleição
        </h1>
        <small class="text-muted">
            O resultado ainda não está disponível.
        </small>
    </div>
</div>
@stop

@section('content')

<div class="row justify-content-center">

    <div class="col-lg-8">

        <div class="card card-warning card-outline">

            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-hourglass-half"></i>
                    Divulgação do Resultado
                </h3>
            </div>

            <div class="card-body text-center">

                <i class="fas fa-lock fa-5x text-warning mb-4"></i>

                <h3>{{ $evento->titulo }}</h3>

                <p class="lead mt-3">
                    O resultado desta eleição ainda não foi divulgado.
                </p>

                @if($evento->resultado_em)
                    <p>
                        <strong>Data da divulgação:</strong><br>
                        {{ \Carbon\Carbon::parse($evento->resultado_em)->format('d/m/Y H:i') }}
                    </p>
                @endif

            </div>

            <div class="card-footer text-right">

                <a href="{{ url()->previous() }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Voltar
                </a>

            </div>

        </div>

    </div>

</div>

@stop