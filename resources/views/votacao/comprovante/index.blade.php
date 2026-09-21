@extends('votacao.voto.layout')

@section('title','Meus Comprovantes')


@section('content')


<div class="card">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-file-alt"></i>

            Meus Comprovantes de Votação

        </h3>


    </div>





    <div class="card-body">



        {{-- BOTÃO VOLTAR --}}
        <div class="mb-3">

            <a href="{{ route('votacao.index') }}"
               class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>

        </div>





        @if($votos->isEmpty())


            <div class="alert alert-info">

                Você ainda não possui comprovantes de votação.

            </div>



        @else





        <div class="table-responsive">


            <table class="table table-bordered table-striped">


                <thead>

                    <tr>

                        <th>
                            Evento
                        </th>


                        {{-- <th>
                            Candidato
                        </th> --}}


                        <th>
                            Data
                        </th>


                        <th>
                            Protocolo
                        </th>


                        <th>
                            Ações
                        </th>

                    </tr>


                </thead>




                <tbody>



                @foreach($votos as $voto)



                    <tr>



                        <td>

                            {{ $voto->evento->titulo ?? '-' }}

                        </td>




                        {{-- <td>

                            {{ $voto->candidato->nome_exibicao ?? '-' }}

                        </td> --}}




                        <td>

                            {{ $voto->created_at
                                ? $voto->created_at->format('d/m/Y H:i')
                                : '-'
                            }}

                        </td>




                        <td>

                            <span class="badge badge-primary">

                                {{ $voto->protocolo }}

                            </span>

                        </td>





                        <td>



                            <a href="{{ route(
                                'votacao.comprovante',
                                $voto->id
                            ) }}"
                            class="btn btn-primary btn-sm">


                                <i class="fas fa-eye"></i>

                                Visualizar


                            </a>






                            <a href="{{ route(
                                'votacao.comprovante.pdf',
                                $voto->id
                            ) }}"
                            class="btn btn-danger btn-sm">


                                <i class="fas fa-file-pdf"></i>

                                PDF


                            </a>





                        </td>



                    </tr>



                @endforeach



                </tbody>



            </table>



        </div>





        @endif





    </div>


</div>


@stop