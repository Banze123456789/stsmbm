@extends('votacao.voto.layout')

@section('title', 'Votações Disponíveis')

@section('content')

    <div class="row justify-content-center">

        <div class="col-lg-10">

            <div class="text-center mb-5">

                <h2 class="font-weight-bold">
                    Votações Disponíveis
                </h2>

                <p class="text-muted">
                    Selecione abaixo a votação da qual deseja participar.
                </p>

            </div>

            {{-- BOTÃO VOLTAR --}}
            <div class="mb-3">
                <a href="{{ route('home') }}" class="btn btn-secondary">
                    <i class="fas fa-home"></i> Voltar para o sistema
                </a>
            </div>

            @if ($eventos->count() == 0)

                <div class="alert alert-warning text-center">
                    Nenhuma votação disponível no momento.
                </div>
            @else
                <div class="row">

                    @foreach ($eventos as $evento)
                        <div class="col-xl-4 col-lg-6 col-md-6 mb-4">

                            <div class="card h-100 shadow-sm">

                                {{-- FOTO DO EVENTO --}}
                                @if (!empty($evento->foto))
                                    <img src="{{ asset('storage/' . $evento->foto) }}" class="card-img-top"
                                        style="height:180px;object-fit:cover;">
                                @else
                                    <img src="{{ asset('assets/img/photo1.png') }}" class="card-img-top"
                                        style="height:180px;object-fit:cover;">
                                @endif

                                <div class="card-header bg-primary text-white">

                                    <h5 class="mb-0">
                                        {{ $evento->titulo }}
                                    </h5>

                                </div>

                                <div class="card-body">

                                    @if ($evento->descricao)
                                        <p class="text-muted">
                                            {{ $evento->descricao }}
                                        </p>
                                    @endif

                                    <hr>

                                    <p>
                                        <strong>Início</strong><br>
                                        {{ $evento->inicio ? \Carbon\Carbon::parse($evento->inicio)->format('d/m/Y H:i') : '-' }}
                                    </p>

                                    <p>
                                        <strong>Encerramento</strong><br>
                                        {{ $evento->fim ? \Carbon\Carbon::parse($evento->fim)->format('d/m/Y H:i') : '-' }}
                                    </p>

                                </div>

                                <div class="card-footer bg-white text-center">

                                    <a href="{{ route('votacao.show', $evento->id) }}" class="btn btn-success btn-block">

                                        <i class="fas fa-vote-yea"></i>
                                        Votar

                                    </a>

                                </div>

                            </div>

                        </div>
                    @endforeach

                </div>

            @endif

        </div>

    </div>

@stop
