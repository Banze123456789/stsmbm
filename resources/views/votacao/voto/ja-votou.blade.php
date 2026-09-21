@extends('votacao.voto.layout')

@section('title', 'Votação realizada')


@section('content')


<div class="row justify-content-center">


    <div class="col-md-8">



        <div class="card card-success">



            <div class="card-header">


                <h3 class="card-title">

                    <i class="fas fa-check-circle"></i>

                    Votação realizada

                </h3>


            </div>





            <div class="card-body text-center">



                <i class="fas fa-check-circle fa-5x text-success mb-4"></i>




                <h3>

                    Seu voto já foi registrado.

                </h3>




                <p class="text-muted mt-3">

                    Nosso sistema identificou que você já participou desta votação.

                    Cada usuário pode votar apenas uma vez por evento.

                </p>




                <hr>





                @if(isset($voto))



                <div class="card card-outline card-primary text-left">


                    <div class="card-header">

                        <h5 class="mb-0">

                            <i class="fas fa-file-alt"></i>

                            Dados do comprovante

                        </h5>

                    </div>




                    <div class="card-body">


                        <p>

                            <strong>Evento:</strong>

                            {{ $evento->titulo }}

                        </p>



                        <p>

                            <strong>Candidato escolhido:</strong>

                            {{ $voto->candidato->nome_exibicao ?? '-' }}

                        </p>




                        <p>

                            <strong>Data do voto:</strong>

                            {{ $voto->created_at->format('d/m/Y H:i') }}

                        </p>




                        <p>

                            <strong>Protocolo:</strong>

                            <span class="badge badge-success">

                                {{ $voto->protocolo }}

                            </span>

                        </p>



                    </div>



                </div>



                <br>




                <a href="{{ route(
                    'votacao.comprovante',
                    $voto->id
                ) }}"
                class="btn btn-primary">


                    <i class="fas fa-eye"></i>

                    Visualizar comprovante


                </a>





                <a href="{{ route(
                    'votacao.comprovante.pdf',
                    $voto->id
                ) }}"
                class="btn btn-danger">


                    <i class="fas fa-file-pdf"></i>

                    Baixar PDF


                </a>



                @endif






                <br><br>





                <a href="{{ route('votacao.index') }}"
                   class="btn btn-secondary">


                    <i class="fas fa-home"></i>

                    Voltar ao início


                </a>





            </div>



        </div>



    </div>



</div>



@stop