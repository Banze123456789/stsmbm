@extends('adminlte::page')

@section('title', 'Comprovante Validado')

@section('content_header')

<h1>

    <i class="fas fa-check-circle text-success"></i>

    Validação de Comprovante

</h1>

@stop

@section('content')

<div class="row justify-content-center">

    <div class="col-md-8">

        <div class="card card-success">

            <div class="card-header">

                <h3 class="card-title">

                    Comprovante localizado

                </h3>

            </div>

            <div class="card-body">

                <div class="alert alert-success">

                    <h4>

                        <i class="fas fa-check-circle"></i>

                        Comprovante válido

                    </h4>

                    Este comprovante pertence ao Sistema Eletrônico de Votação.

                </div>

                <table class="table table-bordered">

                    <tr>

                        <th width="30%">Evento</th>

                        <td>

                            {{ $voto->evento->titulo }}

                        </td>

                    </tr>

                    <tr>

                        <th>Protocolo</th>

                        <td>

                            {{ $voto->protocolo }}

                        </td>

                    </tr>

                    <tr>

                        <th>Eleitor</th>

                        <td>

                            {{ $voto->usuario->nome }}

                        </td>

                    </tr>

                    <tr>

                        <th>CPF</th>

                        <td>

                            {{ substr($voto->usuario->login,0,3) }}.***.***-{{ substr($voto->usuario->login,-2) }}

                        </td>

                    </tr>

                    <tr>

                        <th>Data do voto</th>

                        <td>

                            {{ $voto->created_at->format('d/m/Y H:i:s') }}

                        </td>

                    </tr>

                    <tr>

                        <th>Status</th>

                        <td>

                            <span class="badge badge-success">

                                Voto registrado com sucesso

                            </span>

                        </td>

                    </tr>

                </table>

                <div class="alert alert-info mt-4">

                    <strong>Importante:</strong>

                    Por questões de segurança e sigilo da votação,
                    o candidato escolhido não é exibido nesta consulta.

                </div>

            </div>

            <div class="card-footer text-center">

                <a href="{{ route('votacao.comprovante.validar') }}"
                   class="btn btn-primary">

                    <i class="fas fa-search"></i>

                    Nova Consulta

                </a>

                <a href="{{ route('votacao.comprovante.pdf', $voto->id) }}"
                   class="btn btn-danger">

                    <i class="fas fa-file-pdf"></i>

                    Baixar PDF

                </a>

            </div>

        </div>

    </div>

</div>

@stop