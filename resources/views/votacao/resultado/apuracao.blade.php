@extends('adminlte::page')

@section('title', 'Apuração da Votação')

@section('content_header')
    <h1>Apuração - {{ $evento->titulo }}</h1>
@stop

@section('content')

<div class="card">

    <div class="card-header">

        <h3 class="card-title">
            Resultado da Votação
        </h3>

        <div class="card-tools">
            <a href="{{ route('votacao-eventos.index') }}"
               class="btn btn-secondary btn-sm">
                <i class="fas fa-arrow-left"></i> Voltar
            </a>
        </div>

    </div>

    <div class="card-body">

        <table class="table table-bordered table-hover">

            <thead>
                <tr>
                    <th width="80">Posição</th>
                    <th>Candidato</th>
                    <th>Unidade</th>
                    <th width="150">Total de Votos</th>
                </tr>
            </thead>

            <tbody>

                @forelse($resultados as $index => $item)

                    <tr>

                        <td>
                            <strong>{{ $index + 1 }}º</strong>
                        </td>

                        <td>
                            {{ $item['candidato']->usuario->nome }}
                        </td>

                        <td>
                            {{ $item['candidato']->unidade ?? '-' }}
                        </td>

                        <td>
                            <span class="badge badge-success">
                                {{ $item['total'] }}
                            </span>
                        </td>

                    </tr>

                @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            Nenhum voto registrado para este evento.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop