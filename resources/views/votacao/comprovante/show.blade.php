@extends('adminlte::page')

@section('title', 'Comprovante de Votação')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card shadow">

            {{-- HEADER --}}
            <div class="card-header bg-success text-white text-center">

                <h3 class="mb-0">

                    <i class="fas fa-check-circle"></i>

                    Comprovante de Votação

                </h3>

            </div>


            <div class="card-body">

                {{-- INFO PRINCIPAL --}}
                <div class="text-center mb-4">

                    <h4>
                        {{ $voto->evento->titulo }}
                    </h4>

                    <p class="text-muted">

                        Código:

                        <strong>
                            {{ $voto->comprovante->codigo ?? 'N/A' }}
                        </strong>

                    </p>

                </div>


                <hr>


                {{-- DADOS --}}
                <div class="row">

                    <div class="col-md-6">

                        <p>
                            <strong>CPF:</strong>
                            {{ $voto->comprovante->cpf ?? '' }}
                        </p>


                        <p>

                            <strong>Data:</strong>

                            {{ optional($voto->comprovante->data_emissao)->format('d/m/Y H:i') }}

                        </p>

                    </div>


                    <div class="col-md-6">

                        <h5 class="text-primary">
                            {{-- Voto permanece sigiloso --}}
                        </h5>


                        @php

                            $unidade = $voto->candidato->unidade
                                ?? $voto->usuario->unidade->unidade
                                ?? null;

                        @endphp


                        <small class="text-muted">

                            <strong>Unidade:</strong>

                            {{ $unidade ?? '-' }}

                        </small>

                    </div>

                </div>


                <hr>


                {{-- SEGURANÇA --}}
                <div class="alert alert-info text-center">

                    Este comprovante confirma que seu voto foi registrado
                    com sucesso e não pode ser alterado.

                </div>

            </div>


            {{-- FOOTER --}}
            <div class="card-footer text-center">

                <button
                    type="button"
                    onclick="window.print()"
                    class="btn btn-primary"
                >

                    <i class="fas fa-print"></i>

                    Imprimir

                </button>


                <a
                    href="{{ route('votacao.comprovante.pdf', $voto->id) }}"
                    class="btn btn-danger"
                >

                    <i class="fas fa-file-pdf"></i>

                    Baixar PDF

                </a>


                <a
                    href="{{ route('votacao.index') }}"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-arrow-left"></i>

                    Voltar

                </a>

            </div>

        </div>

    </div>

</div>

@stop


{{-- PRINT CSS --}}
@section('css')

<style>

@media print {

    body {
        background: white !important;
    }

    .btn,
    .card-footer {
        display: none !important;
    }

    .card {
        box-shadow: none !important;
        border: none !important;
    }

}

</style>

@stop