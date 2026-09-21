@extends('adminlte::page')

@section('title', 'Resultado das Eleições')


@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-poll text-primary"></i>

            Resultado das Eleições

        </h1>

        <small class="text-muted">

            {{ $unidadeNome ?? '' }}

        </small>

    </div>


    <div class="mt-2 mt-md-0">

        <a href="{{ url()->previous() }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


@foreach($resultados as $resultado)

@php

    $evento  = $resultado['evento'];

    $resumo  = $resultado['resumo'];

    $ranking = $resultado['ranking'];


    /*
    |--------------------------------------------------------------------------
    | APURAÇÃO DO VENCEDOR
    |--------------------------------------------------------------------------
    |
    | 0 votos:
    |   Nenhum vencedor.
    |
    | Maior quantidade de votos com apenas 1 candidato:
    |   Existe vencedor.
    |
    | Maior quantidade de votos com 2 ou mais candidatos:
    |   Empate. Nenhum vencedor definido.
    |
    */

    $vencedor = null;

    $empate = false;

    $maiorNumeroVotos = 0;

    $quantidadeNoMaiorNumero = 0;


    /*
    |--------------------------------------------------------------------------
    | Ranking é ARRAY
    |--------------------------------------------------------------------------
    */

    if (!empty($ranking)) {

        /*
        |--------------------------------------------------------------------------
        | Descobre a maior quantidade de votos
        |--------------------------------------------------------------------------
        */

        $votosRanking = array_map(
            fn ($candidato) => (int) ($candidato->votos ?? 0),
            $ranking
        );


        $maiorNumeroVotos = max($votosRanking);


        /*
        |--------------------------------------------------------------------------
        | Só existe possibilidade de vencedor se houver votos
        |--------------------------------------------------------------------------
        */

        if ($maiorNumeroVotos > 0) {

            foreach ($ranking as $candidato) {

                if (
                    (int) ($candidato->votos ?? 0)
                    ===
                    $maiorNumeroVotos
                ) {

                    $quantidadeNoMaiorNumero++;

                }

            }


            /*
            |--------------------------------------------------------------------------
            | Vencedor somente se houver UM candidato no primeiro lugar
            |--------------------------------------------------------------------------
            */

            if ($quantidadeNoMaiorNumero === 1) {

                foreach ($ranking as $candidato) {

                    if (
                        (int) ($candidato->votos ?? 0)
                        ===
                        $maiorNumeroVotos
                    ) {

                        $vencedor = $candidato;

                        break;

                    }

                }

            } else {

                /*
                |--------------------------------------------------------------------------
                | Empate
                |--------------------------------------------------------------------------
                */

                $empate = true;

            }

        }

    }

@endphp


<div class="card card-primary card-outline mb-4">


    {{-- =====================================================
         CABEÇALHO
         ===================================================== --}}

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-vote-yea"></i>

            {{ $evento->titulo }}

        </h3>

    </div>


    <div class="card-body">


        {{-- =====================================================
             REGRA DE AGRUPAMENTO
             ===================================================== --}}

        <div class="alert alert-info">

            <i class="fas fa-info-circle"></i>

            <strong>Regra de agrupamento:</strong>

            Os resultados são apresentados juntos quando pertencem
            à mesma unidade e possuem a mesma data e horário de
            divulgação do resultado.

            <br>

            <small>

                Os cargos apresentados abaixo fazem parte da mesma apuração.

            </small>

        </div>


        {{-- =====================================================
             RESUMO DO EVENTO
             ===================================================== --}}

        <div class="row">


            {{-- CANDIDATOS --}}
            <div class="col-lg-3 col-md-6 col-6">

                <div class="small-box bg-primary">

                    <div class="inner">

                        <h3>

                            {{ $resumo['total_candidatos'] ?? 0 }}

                        </h3>

                        <p>

                            Candidatos

                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-users"></i>

                    </div>

                </div>

            </div>


            {{-- VOTOS --}}
            <div class="col-lg-3 col-md-6 col-6">

                <div class="small-box bg-success">

                    <div class="inner">

                        <h3>

                            {{ $resumo['total_votos'] ?? 0 }}

                        </h3>

                        <p>

                            Votos

                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-vote-yea"></i>

                    </div>

                </div>

            </div>


            {{-- ELEITORES --}}
            <div class="col-lg-3 col-md-6 col-6">

                <div class="small-box bg-info">

                    <div class="inner">

                        <h3>

                            {{ $resumo['total_votantes'] ?? 0 }}

                        </h3>

                        <p>

                            Eleitores

                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-user-check"></i>

                    </div>

                </div>

            </div>


            {{-- ENCERRAMENTO --}}
            <div class="col-lg-3 col-md-6 col-6">

                <div class="small-box bg-warning">

                    <div class="inner">

                        <h5>

                            {{ \Carbon\Carbon::parse($evento->fim)->format('d/m/Y H:i') }}

                        </h5>

                        <p>

                            Encerramento

                        </p>

                    </div>


                    <div class="icon">

                        <i class="fas fa-calendar-check"></i>

                    </div>

                </div>

            </div>


        </div>


        {{-- =====================================================
             RESULTADO DA APURAÇÃO
             ===================================================== --}}


        @if($vencedor)

            {{-- =================================================
                 VENCEDOR ÚNICO
                 ================================================= --}}

            <div class="callout callout-success">

                <div class="row align-items-center">


                    {{-- FOTO --}}
                    <div class="col-md-2 text-center">

                        @if($vencedor->foto)

                            <img
                                src="{{ asset('storage/'.$vencedor->foto) }}"
                                class="img-circle elevation-2"
                                width="90"
                                height="90"
                            >

                        @else

                            <img
                                src="{{ asset('img/user.png') }}"
                                class="img-circle elevation-2"
                                width="90"
                                height="90"
                            >

                        @endif

                    </div>


                    {{-- DADOS --}}
                    <div class="col-md-6">

                        <h3>

                            🥇 {{ $vencedor->nome_exibicao }}

                        </h3>


                        <strong>

                            {{ $vencedor->unidade }}

                        </strong>

                    </div>


                    {{-- VOTOS --}}
                    <div class="col-md-2 text-center">

                        <h2 class="text-success">

                            {{ $vencedor->votos }}

                        </h2>

                        <small>

                            Votos

                        </small>

                    </div>


                    {{-- PERCENTUAL --}}
                    <div class="col-md-2 text-center">

                        <h2 class="text-primary">

                            {{ number_format(
                                $vencedor->percentual,
                                2,
                                ',',
                                '.'
                            ) }}%

                        </h2>

                        <small>

                            Percentual

                        </small>

                    </div>


                </div>

            </div>


        @elseif($empate)

            {{-- =================================================
                 EMPATE
                 ================================================= --}}

            <div class="callout callout-warning">

                <div class="text-center">

                    <h3>

                        <i class="fas fa-equals mr-2"></i>

                        Empate na apuração

                    </h3>


                    <p class="mb-0">

                        Não há vencedor definido, pois existem
                        candidatos empatados com a maior quantidade
                        de votos.

                    </p>


                    <strong class="d-block mt-2">

                        Maior número de votos:
                        {{ $maiorNumeroVotos }}

                    </strong>

                </div>

            </div>


        @else

            {{-- =================================================
                 NENHUM VOTO
                 ================================================= --}}

            <div class="callout callout-info">

                <div class="text-center">

                    <h3>

                        <i class="fas fa-info-circle mr-2"></i>

                        Apuração sem votos

                    </h3>


                    <p class="mb-0">

                        Nenhum voto foi registrado para este evento.

                        <br>

                        Portanto, não há vencedor definido.

                    </p>

                </div>

            </div>

        @endif


        {{-- =====================================================
             RANKING DO EVENTO
             ===================================================== --}}

        <div class="table-responsive">


            <table class="table table-bordered table-hover table-striped">


                <thead class="thead-light">

                    <tr>

                        <th width="80">

                            Posição

                        </th>

                        <th width="80">

                            Foto

                        </th>

                        <th>

                            Candidato

                        </th>

                        <th>

                            Unidade

                        </th>

                        <th width="120">

                            Votos

                        </th>

                        <th width="120">

                            Percentual

                        </th>

                    </tr>

                </thead>


                <tbody>


                @foreach($ranking as $index => $candidato)

                    @php

                        /*
                        |--------------------------------------------------------------------------
                        | Candidato empatado no primeiro lugar
                        |--------------------------------------------------------------------------
                        */

                        $ehMaiorVoto = (
                            $maiorNumeroVotos > 0 &&
                            (int) ($candidato->votos ?? 0)
                            ===
                            $maiorNumeroVotos
                        );


                        $ehEmpateTopo = (
                            $ehMaiorVoto &&
                            $quantidadeNoMaiorNumero > 1
                        );

                    @endphp


                    <tr>


                        {{-- =================================================
                             POSIÇÃO
                             ================================================= --}}

                        <td class="text-center">


                            @if($maiorNumeroVotos === 0)

                                <span class="text-muted">

                                    —

                                </span>


                            @elseif($ehEmpateTopo)

                                <span
                                    class="badge badge-warning"
                                    title="Candidato empatado na primeira posição"
                                >

                                    Empate

                                </span>


                            @elseif($index == 0)

                                🥇


                            @elseif($index == 1)

                                🥈


                            @elseif($index == 2)

                                🥉


                            @else

                                {{ $index + 1 }}

                            @endif


                        </td>


                        {{-- =================================================
                             FOTO
                             ================================================= --}}

                        <td class="text-center">


                            @if($candidato->foto)

                                <img
                                    src="{{ asset('storage/'.$candidato->foto) }}"
                                    class="img-circle"
                                    width="55"
                                    height="55"
                                >

                            @else

                                <img
                                    src="{{ asset('img/user.png') }}"
                                    class="img-circle"
                                    width="55"
                                    height="55"
                                >

                            @endif


                        </td>


                        {{-- =================================================
                             CANDIDATO
                             ================================================= --}}

                        <td>

                            <strong>

                                {{ $candidato->nome_exibicao }}

                            </strong>


                            <br>


                            <small class="text-muted">

                                {{ $candidato->cargo }}

                            </small>


                        </td>


                        {{-- =================================================
                             UNIDADE
                             ================================================= --}}

                        <td>

                            {{ $candidato->unidade }}

                        </td>


                        {{-- =================================================
                             VOTOS
                             ================================================= --}}

                        <td class="text-center">

                            @if($candidato->votos > 0)

                                <span class="badge badge-success">

                                    {{ $candidato->votos }}

                                </span>

                            @else

                                <span class="badge badge-secondary">

                                    0

                                </span>

                            @endif

                        </td>


                        {{-- =================================================
                             PERCENTUAL
                             ================================================= --}}

                        <td>

                            {{ number_format(
                                $candidato->percentual,
                                2,
                                ',',
                                '.'
                            ) }} %


                            <div class="progress progress-sm mt-1">

                                <div
                                    class="progress-bar bg-success"
                                    style="width: {{ $candidato->percentual }}%"
                                >

                                </div>

                            </div>

                        </td>


                    </tr>

                @endforeach


                </tbody>

            </table>

        </div>


    </div>

</div>


@endforeach


@stop


@section('css')

<style>

.small-box h3 {

    font-size: 2rem;

    font-weight: bold;

}


.img-circle {

    object-fit: cover;

}


.table td,
.table th {

    vertical-align: middle;

}


.alert-info {

    font-size: 0.95rem;

}


@media(max-width:768px) {

    .small-box h3 {

        font-size: 1.5rem;

    }

}

</style>

@stop