@extends('adminlte::page')

@section('title', 'Validar Comprovante')

@section('content_header')
    <h1>
        <i class="fas fa-check-circle text-success"></i>
        Validar Comprovante de Votação
    </h1>
@stop

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card card-success">

            <div class="card-header">

                <h3 class="card-title">
                    Informe o protocolo do comprovante
                </h3>

            </div>

            <form action="{{ route('votacao.comprovante.consultar') }}"
                  method="POST">

                @csrf

                <div class="card-body">

                    @if(session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    <div class="form-group">

                        <label>
                            Código do Protocolo
                        </label>

                        <input
                            type="text"
                            name="protocolo"
                            class="form-control form-control-lg"
                            placeholder="Ex.: VOT-2026-AB93KD82"
                            required
                            autofocus>

                        <small class="text-muted">
                            Digite exatamente o protocolo informado no comprovante.
                        </small>

                    </div>

                </div>

                <div class="card-footer text-center">

                    <button class="btn btn-success btn-lg">

                        <i class="fas fa-search"></i>

                        Validar Comprovante

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>

@stop