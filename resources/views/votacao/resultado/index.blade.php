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



            {{-- {{ $unidadeNome ?? '' }} --}}



        </small>



    </div>





    <div class="mt-2 mt-md-0 d-flex flex-column flex-sm-row justify-content-end">



        <button type="button"

                class="btn btn-primary mr-sm-2 mb-2 mb-sm-0"

                onclick="window.print()">



            <i class="fas fa-print"></i>



            Imprimir



        </button>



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



        <div class="sis20-summary">



            {{-- INFORMAÇÕES DA ELEIÇÃO --}}

            <div class="sis20-summary-heading">

                <div>

                    <i class="fas fa-chart-bar"></i>

                    <span>Informações da eleição</span>

                </div>

                <small>Dados gerais da apuração</small>

            </div>



            <div class="row sis20-summary-row">



                {{-- CANDIDATOS --}}

                <div class="col-lg-3 col-md-6 mb-2">

                    <div class="sis20-stat-card sis20-stat-primary">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-users"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Candidatos</span>

                            <strong class="sis20-stat-value">

                                {{ $resumo['total_candidatos'] ?? 0 }}

                            </strong>

                        </div>

                    </div>

                </div>



                {{-- ELEITORES HABILITADOS --}}
                <div class="col-lg-3 col-md-6 mb-2">
                    <div class="sis20-stat-card sis20-stat-primary">
                        <div class="sis20-stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="sis20-stat-content">
                            <span class="sis20-stat-label">Eleitores habilitados</span>
                            <strong class="sis20-stat-value">
                                {{ $resumo['total_eleitores'] ?? 0 }}
                            </strong>
                        </div>
                    </div>
                </div>

                {{-- ELEITORES --}}

                <div class="col-lg-3 col-md-6 mb-2">

                    <div class="sis20-stat-card sis20-stat-info">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-user-check"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Eleitores que votaram</span>

                            <strong class="sis20-stat-value">

                                {{ $resumo['total_votantes'] ?? 0 }}

                            </strong>

                        </div>

                    </div>

                </div>



                {{-- ENCERRAMENTO --}}

                <div class="col-lg-4 col-md-12 mb-2">

                    <div class="sis20-stat-card sis20-stat-warning">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-calendar-check"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Encerramento</span>

                            <strong class="sis20-stat-value sis20-stat-date">

                                {{ \Carbon\Carbon::parse($evento->fim)->format('d/m/Y H:i') }}

                            </strong>

                        </div>

                    </div>

                </div>



            </div>



            {{-- APURAÇÃO DOS VOTOS --}}

            <div class="sis20-summary-heading sis20-summary-heading-secondary">

                <div>

                    <i class="fas fa-check-double"></i>

                    <span>Apuração dos votos</span>

                </div>

                <small>Resultado contabilizado</small>

            </div>



            <div class="row sis20-summary-row">



                {{-- TOTAL DE VOTOS --}}

                <div class="col-lg-4 col-md-4 col-12 mb-2">

                    <div class="sis20-stat-card sis20-stat-success">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-vote-yea"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Votos em candidatos</span>

                            <strong class="sis20-stat-value">

                                {{ $resumo['total_votos'] ?? 0 }}

                            </strong>

                        </div>

                    </div>

                </div>



                {{-- VOTOS BRANCOS --}}

                <div class="col-lg-4 col-md-4 col-12 mb-2">

                    <div class="sis20-stat-card sis20-stat-secondary">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-file-alt"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Votos brancos</span>

                            <strong class="sis20-stat-value">

                                {{ $resumo['total_brancos'] ?? 0 }}

                            </strong>

                        </div>

                    </div>

                </div>



                {{-- VOTOS NULOS --}}

                <div class="col-lg-4 col-md-4 col-12 mb-2">

                    <div class="sis20-stat-card sis20-stat-danger">

                        <div class="sis20-stat-icon">

                            <i class="fas fa-ban"></i>

                        </div>

                        <div class="sis20-stat-content">

                            <span class="sis20-stat-label">Votos nulos</span>

                            <strong class="sis20-stat-value">

                                {{ $resumo['total_nulos'] ?? 0 }}

                            </strong>

                        </div>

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

    :root {

        --sis20-blue: #0d6efd;

        --sis20-blue-dark: #173b68;

        --sis20-dark: #172554;

        --sis20-text: #334155;

        --sis20-muted: #64748b;

        --sis20-border: #dbe4ee;

        --sis20-soft: #f8fafc;

        --sis20-green: #16a34a;

        --sis20-danger: #dc3545;

        --sis20-warning: #d97706;

        --sis20-info: #0891b2;

    }



    .content-header {

        padding: 10px 0 9px;

    }



    .content-header h1 {

        color: var(--sis20-dark);

        font-size: 24px;

        font-weight: 700;

        line-height: 1.2;

        letter-spacing: -.25px;

        margin: 0;

    }



    .content-header h1 i {

        color: var(--sis20-blue);

        font-size: 21px;

        margin-right: 5px;

    }



    .content-header .text-muted {

        display: block;

        color: var(--sis20-muted) !important;

        font-size: 12px;

        line-height: 1.4;

        margin-top: 3px;

    }



    .content-header .btn {

        min-height: 36px;

        margin-top: 1px;

    }



    .content {

        color: var(--sis20-text);

        font-size: 12.5px;

    }



    /* CARD PRINCIPAL */

    .card {

        border: 1px solid var(--sis20-border);

        border-radius: 10px;

        box-shadow: 0 3px 12px rgba(15, 23, 42, .055);

        overflow: hidden;

        margin-bottom: 12px;

        background: #fff;

    }



    .card.card-primary.card-outline {

        border-top: 3px solid var(--sis20-blue);

    }



    .card-header {

        min-height: 48px;

        padding: 9px 13px;

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

        background: linear-gradient(135deg, #ffffff 0%, #f7faff 100%);

        border-bottom: 1px solid var(--sis20-border);

    }



    .card-header .card-title {

        color: var(--sis20-dark);

        font-size: 15px;

        font-weight: 700;

        line-height: 1.25;

        margin: 0;

    }



    .card-header .card-title i {

        color: var(--sis20-blue);

        font-size: 13px;

        margin-right: 4px;

    }



    .card-body {

        padding: 12px 13px;

    }



    /* ALERTA */

    .alert {

        border-radius: 8px;

        font-size: 12px;

        line-height: 1.45;

        padding: 9px 12px;

        margin-bottom: 12px;

    }



    .alert-info {

        color: #164e63;

        background: #f0f9ff;

        border: 1px solid #bae6fd;

        border-left: 3px solid var(--sis20-info);

    }



    .alert-info strong {

        color: #075985;

    }



    /* RESUMO */

    .sis20-summary {

        margin: 2px 0 11px;

    }



    .sis20-summary-heading {

        display: flex;

        align-items: center;

        justify-content: space-between;

        gap: 10px;

        margin: 2px 0 7px;

        padding: 0 2px;

    }



    .sis20-summary-heading > div {

        display: flex;

        align-items: center;

        color: var(--sis20-dark);

        font-size: 12px;

        font-weight: 700;

        line-height: 1.3;

    }



    .sis20-summary-heading > div i {

        width: 25px;

        height: 25px;

        display: inline-flex;

        align-items: center;

        justify-content: center;

        margin-right: 7px;

        border-radius: 6px;

        color: var(--sis20-blue);

        background: #eaf2ff;

        font-size: 12px;

    }



    .sis20-summary-heading small {

        color: var(--sis20-muted);

        font-size: 11px;

        line-height: 1.3;

    }



    .sis20-summary-heading-secondary {

        margin-top: 9px;

    }



    .sis20-summary-heading-secondary > div i {

        color: var(--sis20-green);

        background: #ecfdf3;

    }



    .sis20-summary-row {

        margin-left: -4px;

        margin-right: -4px;

    }



    .sis20-summary-row > [class*="col-"] {

        padding-left: 4px;

        padding-right: 4px;

        margin-bottom: 7px !important;

    }



    .sis20-stat-card {

        position: relative;

        display: flex;

        align-items: center;

        min-height: 66px;

        padding: 8px 11px;

        border: 1px solid var(--sis20-border);

        border-left: 3px solid var(--sis20-blue);

        border-radius: 8px;

        background: #fff;

        box-shadow: 0 2px 7px rgba(15, 23, 42, .045);

        transition: box-shadow .15s ease, transform .15s ease;

    }



    .sis20-stat-card:hover {

        transform: translateY(-1px);

        box-shadow: 0 4px 12px rgba(15, 23, 42, .08);

    }



    .sis20-stat-icon {

        width: 35px;

        height: 35px;

        min-width: 35px;

        display: flex;

        align-items: center;

        justify-content: center;

        margin-right: 9px;

        border-radius: 7px;

        background: #eaf2ff;

        color: var(--sis20-blue);

        font-size: 14px;

    }



    .sis20-stat-content {

        min-width: 0;

        display: flex;

        flex-direction: column;

        justify-content: center;

    }



    .sis20-stat-label {

        color: var(--sis20-muted);

        font-size: 11px;

        font-weight: 700;

        line-height: 1.25;

        margin-bottom: 2px;

    }



    .sis20-stat-value {

        color: var(--sis20-dark);

        font-size: 23px;

        font-weight: 700;

        line-height: 1.05;

        white-space: nowrap;

    }



    .sis20-stat-date {

        font-size: 14px;

        line-height: 1.25;

    }



    .sis20-stat-primary { border-left-color: var(--sis20-blue); }

    .sis20-stat-primary .sis20-stat-icon { color: var(--sis20-blue); background: #eaf2ff; }



    .sis20-stat-info { border-left-color: var(--sis20-info); }

    .sis20-stat-info .sis20-stat-icon { color: var(--sis20-info); background: #ecfeff; }



    .sis20-stat-success { border-left-color: var(--sis20-green); }

    .sis20-stat-success .sis20-stat-icon { color: var(--sis20-green); background: #ecfdf3; }



    .sis20-stat-warning { border-left-color: var(--sis20-warning); }

    .sis20-stat-warning .sis20-stat-icon { color: var(--sis20-warning); background: #fff7ed; }



    .sis20-stat-secondary { border-left-color: #64748b; }

    .sis20-stat-secondary .sis20-stat-icon { color: #64748b; background: #f1f5f9; }



    .sis20-stat-danger { border-left-color: var(--sis20-danger); }

    .sis20-stat-danger .sis20-stat-icon { color: var(--sis20-danger); background: #fff1f2; }



    /* APURAÇÃO */

    .callout {

        margin: 11px 0;

        padding: 12px 14px;

        border-radius: 8px;

        background: #fff;

        box-shadow: 0 2px 8px rgba(15, 23, 42, .04);

    }



    .callout h3 {

        font-size: 17px;

        font-weight: 700;

        line-height: 1.25;

        margin: 0 0 5px;

    }



    .callout p {

        font-size: 12px;

        line-height: 1.5;

    }



    .callout-success { border-left-color: var(--sis20-green); }

    .callout-warning { border-left-color: var(--sis20-warning); }

    .callout-info { border-left-color: var(--sis20-info); }



    .callout .img-circle {

        object-fit: cover;

        border: 3px solid #fff;

        box-shadow: 0 3px 10px rgba(15, 23, 42, .12);

    }



    /* TABELA */

    .table-responsive {

        border: 1px solid var(--sis20-border);

        border-radius: 8px;

        overflow-x: auto;

    }



    .table {

        width: 100%;

        margin-bottom: 0;

        color: var(--sis20-text);

        font-size: 12px;

    }



    .table thead th {

        background: linear-gradient(180deg, #f3f7fb 0%, #eaf1f7 100%);

        color: #1e293b;

        font-size: 11.5px;

        font-weight: 700;

        line-height: 1.3;

        padding: 7px 9px;

        vertical-align: middle;

        white-space: nowrap;

        border-top: 0;

        border-bottom: 1px solid var(--sis20-border);

    }



    .table tbody td {

        padding: 7px 9px;

        vertical-align: middle;

        border-color: #e5ebf2;

    }



    .table-hover tbody tr:hover {

        background: #f4f8fc;

        box-shadow: inset 3px 0 0 rgba(13, 110, 253, .45);

    }



    .table-striped tbody tr:nth-of-type(odd) {

        background-color: rgba(248, 250, 252, .72);

    }



    .table tbody td strong {

        color: var(--sis20-blue-dark);

        font-weight: 700;

    }



    .table .img-circle {

        width: 48px;

        height: 48px;

        object-fit: cover;

        border: 2px solid #fff;

        box-shadow: 0 2px 7px rgba(15, 23, 42, .1);

    }



    .badge {

        font-size: 11px;

        font-weight: 700;

        line-height: 1.25;

        padding: 4px 7px;

        border-radius: 5px;

    }



    .progress {

        height: 7px;

        margin-top: 4px !important;

        border-radius: 5px;

        background: #e8eef5;

        overflow: hidden;

    }



    .progress-bar {

        border-radius: 5px;

    }



    /* BOTÕES */

    .btn {

        min-height: 36px;

        padding: 7px 14px;

        border-radius: 6px;

        font-size: 12px;

        font-weight: 700;

        line-height: 1.4;

        box-shadow: none;

        transition: transform .15s ease, box-shadow .15s ease;

    }



    .btn i {

        font-size: 13px;

    }



    .btn:hover {

        transform: translateY(-1px);

    }



    @media (max-width: 767.98px) {

        .content-header {

            padding-top: 8px;

        }



        .content-header h1 {

            font-size: 22px;

        }



        .content-header .btn {

            width: 100%;

            margin-top: 7px;

        }



        .content-header .d-flex.flex-column.flex-sm-row {

            width: 100%;

        }



        .card-header {

            min-height: 46px;

            padding: 9px 10px;

        }



        .card-header .card-title {

            font-size: 14px;

        }



        .card-body {

            padding: 10px;

        }



        .sis20-summary-heading {

            align-items: flex-start;

            flex-direction: column;

            gap: 3px;

        }



        .sis20-summary-heading small {

            margin-left: 32px;

        }



        .sis20-stat-card {

            min-height: 62px;

        }



        .sis20-stat-value {

            font-size: 21px;

        }



        .sis20-stat-date {

            font-size: 13px;

        }



        .callout {

            padding: 10px 11px;

        }



        .callout h3 {

            font-size: 16px;

        }



        .callout .row > [class*="col-"] {

            margin-bottom: 8px;

        }



        .table {

            min-width: 700px;

            font-size: 12px;

        }



        .table thead th {

            font-size: 11px;

        }

    }



    @media print {

        @page {

            margin: 12mm;

        }



        body {

            background: #fff !important;

        }



        .content-header .btn,

        .card-tools {

            display: none !important;

        }



        .content-header {

            padding: 0 0 8px;

        }



        .content-header h1 {

            font-size: 20px;

        }



        .card {

            box-shadow: none !important;

            break-inside: avoid;

        }



        .sis20-stat-card,

        .callout {

            box-shadow: none !important;

            break-inside: avoid;

        }



        .sis20-stat-card:hover {

            transform: none;

        }



        .table-responsive {

            overflow: visible !important;

        }



        .table {

            font-size: 11px;

        }

    }



/* ==========================================================

   SIS20 V2 — REDESENHO VISUAL MAIS FORTE

   Mantém toda a lógica Blade existente.

   ========================================================== */



html,

body {

    background: #f3f6fa !important;

}



.content-wrapper {

    background: #f3f6fa !important;

}



/* CABEÇALHO DA PÁGINA */

.content-header {

    padding: 16px 20px 10px !important;

}



.content-header > .d-flex {

    max-width: 1280px;

    margin: 0 auto;

    padding: 14px 18px;

    border: 1px solid #d9e3ee;

    border-radius: 12px;

    background: linear-gradient(135deg, #ffffff 0%, #f6faff 100%);

    box-shadow: 0 5px 18px rgba(15,23,42,.06);

}



.content-header h1 {

    display: flex;

    align-items: center;

    gap: 9px;

    font-size: 24px !important;

    color: #172554 !important;

}



.content-header h1 i {

    width: 38px;

    height: 38px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    margin-right: 0 !important;

    border-radius: 10px;

    background: #eaf2ff;

    color: #0d6efd !important;

    font-size: 17px !important;

}



.content-header .text-muted {

    margin-left: 47px;

}



.content-header .btn {

    min-width: 105px;

    border: 0;

    box-shadow: 0 3px 9px rgba(15,23,42,.08);

}



/* ÁREA PRINCIPAL */

.content {

    padding: 0 20px 28px !important;

}



.content > .card {

    max-width: 1280px;

    margin: 0 auto 16px;

}



/* EVENTO */

.card.card-primary.card-outline {

    border: 1px solid #d7e1ec !important;

    border-top: 0 !important;

    border-radius: 12px !important;

    box-shadow: 0 7px 25px rgba(15,23,42,.07) !important;

    background: #fff;

}



.card.card-primary.card-outline > .card-header {

    min-height: 58px;

    padding: 10px 16px !important;

    background: linear-gradient(90deg,#eff6ff 0%,#ffffff 65%) !important;

    border-bottom: 1px solid #dce7f2 !important;

}



.card.card-primary.card-outline > .card-header .card-title {

    display: flex;

    align-items: center;

    gap: 9px;

    color: #172554 !important;

    font-size: 16px !important;

}



.card.card-primary.card-outline > .card-header .card-title i {

    width: 32px;

    height: 32px;

    display: inline-flex;

    align-items: center;

    justify-content: center;

    margin-right: 0 !important;

    border-radius: 8px;

    background: #dcecff;

    color: #0d6efd;

}



/* CORPO */

.card.card-primary.card-outline > .card-body {

    padding: 15px 16px 17px !important;

}



/* ALERTA */

.card .alert-info {

    position: relative;

    padding: 10px 13px 10px 43px !important;

    border: 1px solid #c7e4f8 !important;

    border-left: 4px solid #0d6efd !important;

    border-radius: 8px !important;

    background: #f3faff !important;

}



.card .alert-info > i {

    position: absolute;

    left: 15px;

    top: 12px;

}



/* TÍTULOS DE SEÇÃO */

.sis20-summary-heading {

    margin: 13px 0 8px !important;

    padding: 0 2px 6px !important;

    border-bottom: 1px solid #e5edf5;

}



.sis20-summary-heading > div {

    font-size: 13px !important;

}



.sis20-summary-heading > div i {

    width: 28px !important;

    height: 28px !important;

    border-radius: 8px !important;

}



/* KPI — MAIS VISÍVEIS */

.sis20-stat-card {

    min-height: 76px !important;

    padding: 10px 13px !important;

    border: 1px solid #dbe5ef !important;

    border-left: 0 !important;

    border-radius: 9px !important;

    background: #fff !important;

    box-shadow: 0 3px 10px rgba(15,23,42,.055) !important;

}



.sis20-stat-card::before {

    content: "";

    position: absolute;

    left: 0;

    top: 0;

    bottom: 0;

    width: 4px;

    border-radius: 9px 0 0 9px;

    background: #0d6efd;

}



.sis20-stat-icon {

    width: 42px !important;

    height: 42px !important;

    min-width: 42px !important;

    border-radius: 10px !important;

    font-size: 17px !important;

}



.sis20-stat-label {

    font-size: 10.5px !important;

    text-transform: uppercase;

    letter-spacing: .25px;

}



.sis20-stat-value {

    font-size: 25px !important;

    font-weight: 800 !important;

}



.sis20-stat-date {

    font-size: 14px !important;

}



/* RESULTADO */

.callout {

    margin: 14px 0 !important;

    border: 1px solid #dbe5ef !important;

    border-left-width: 5px !important;

    border-radius: 10px !important;

    box-shadow: 0 4px 14px rgba(15,23,42,.055) !important;

}



.callout-success {

    background: linear-gradient(100deg,#f0fdf6,#ffffff) !important;

}



.callout-warning {

    background: linear-gradient(100deg,#fffaf0,#ffffff) !important;

}



.callout-info {

    background: linear-gradient(100deg,#f0f9ff,#ffffff) !important;

}



.callout h3 {

    color: #172554;

    font-size: 17px !important;

}



.callout .img-circle {

    width: 78px !important;

    height: 78px !important;

    border: 4px solid #fff !important;

}



/* TABELA */

.table-responsive {

    margin-top: 14px;

    border: 1px solid #d7e1ec !important;

    border-radius: 10px !important;

    box-shadow: 0 3px 11px rgba(15,23,42,.04);

}



.table {

    background: #fff;

}



.table thead th {

    padding: 10px 10px !important;

    background: #edf4fa !important;

    color: #1e293b !important;

    font-size: 11px !important;

    text-transform: uppercase;

    letter-spacing: .15px;

}



.table tbody td {

    padding: 9px 10px !important;

    font-size: 12px !important;

}



.table tbody tr {

    transition: background .15s ease, transform .15s ease;

}



.table tbody tr:hover {

    background: #f6faff !important;

}



.table tbody td strong {

    font-size: 12.5px;

}



/* POSIÇÃO */

.table tbody td:first-child {

    font-weight: 800;

    color: #173b68;

}



/* FOTOS */

.table .img-circle {

    width: 46px !important;

    height: 46px !important;

}



/* BADGES */

.badge {

    border-radius: 6px !important;

    padding: 5px 8px !important;

}



/* BARRA */

.progress {

    height: 8px !important;

    margin-top: 5px !important;

    background: #e7edf4 !important;

}



/* MOBILE */

@media (max-width: 767.98px) {



    .content-header {

        padding: 9px 10px 7px !important;

    }



    .content-header > .d-flex {

        padding: 11px !important;

        border-radius: 9px;

    }



    .content-header h1 {

        font-size: 20px !important;

    }



    .content-header h1 i {

        width: 34px;

        height: 34px;

        font-size: 15px !important;

    }



    .content-header .text-muted {

        margin-left: 43px;

        font-size: 10.5px !important;

    }



    .content {

        padding: 0 10px 18px !important;

    }



    .content > .card {

        border-radius: 9px !important;

    }



    .card.card-primary.card-outline > .card-header {

        min-height: 51px;

        padding: 8px 10px !important;

    }



    .card.card-primary.card-outline > .card-body {

        padding: 10px !important;

    }



    .sis20-stat-card {

        min-height: 68px !important;

    }



    .sis20-stat-value {

        font-size: 22px !important;

    }



    .callout {

        padding: 10px !important;

    }



    .table {

        min-width: 680px !important;

    }

}





</style>



@stop


