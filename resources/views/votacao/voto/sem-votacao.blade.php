{{-- @extends('adminlte::page') --}}
@extends('votacao.voto.layout')

@section('title', 'Votação')

{{-- @section('content_header')
    <h1>Votação</h1>
@stop --}}

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card card-warning shadow">

            <div class="card-header">

                <h3 class="card-title">
                    Votação
                </h3>

            </div>

            <div class="card-body text-center py-5">

                <i class="fas fa-ballot-check fa-5x text-warning mb-4"></i>

                <h2>
                    Nenhuma votação disponível
                </h2>

                <p class="text-muted mt-3">
                    No momento não existe nenhuma votação aberta.
                </p>

                <p class="text-muted">
                    Quando um novo evento de votação estiver disponível,
                    ele aparecerá automaticamente nesta tela.
                </p>

                <hr>

                <a href="{{ url('/home') }}" class="btn btn-primary">
                    <i class="fas fa-home"></i>
                    Voltar ao início
                </a>

            </div>

        </div>

    </div>

</div>

@stop