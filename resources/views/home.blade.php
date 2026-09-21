@extends('adminlte::page')

@section('title', 'Dashboard')


@section('content_header')

    <h1 class="mb-0">

        <i class="fas fa-tachometer-alt"></i>

        Dashboard

    </h1>


    <small class="text-muted">

        Visão geral do sistema

    </small>

@stop


@section('content')

    @php

        /*
        |--------------------------------------------------------------------------
        | ORGANIZAÇÃO DOS WIDGETS
        |--------------------------------------------------------------------------
        */

        $usuarios = [];

        $aniversariantes = [];

        $painel = [];

        $almoxarifado = [];

        $equipamentos = [];

        $passaPlantao = [];

        $transportes = [];

        $pse = [];

        $outros = [];


        foreach ($widgets as $widget) {

            $view = $widget['view'] ?? '';


            /*
            |--------------------------------------------------------------------------
            | USUÁRIOS
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'usuarios.')) {

                $usuarios[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | ANIVERSARIANTES
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'aniversariantes.')) {

                $aniversariantes[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | PAINEL
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'painel.')) {

                $painel[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | ALMOXARIFADO
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'almoxarifado.')) {

                $almoxarifado[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | EQUIPAMENTOS
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'equipamentos.')) {

                $equipamentos[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | PASSA PLANTÃO
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'passaplantao.')) {

                $passaPlantao[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | TRANSPORTES
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'transportes.')) {

                $transportes[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | PSE
            |--------------------------------------------------------------------------
            */

            if (str_contains($view, 'pse.')) {

                $pse[] = $widget;

                continue;

            }


            /*
            |--------------------------------------------------------------------------
            | OUTROS
            |--------------------------------------------------------------------------
            */

            $outros[] = $widget;

        }


        $temAlmoxarifado = !empty($almoxarifado);

        $temEquipamentos = !empty($equipamentos);

    @endphp


    @if(count($widgets))


        <div class="row dashboard-row">


            {{-- ============================================================ --}}
            {{-- USUÁRIOS --}}
            {{-- ============================================================ --}}

            @foreach($usuarios as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- PAINEL --}}
            {{-- ============================================================ --}}

            @foreach($painel as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- ANIVERSARIANTES --}}
            {{-- ============================================================ --}}

            @foreach($aniversariantes as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- TRANSPORTES --}}
            {{-- ============================================================ --}}

            @foreach($transportes as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- PSE --}}
            {{-- ============================================================ --}}

            @foreach($pse as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- ALMOXARIFADO + EQUIPAMENTOS --}}
            {{-- ============================================================ --}}

            @if($temAlmoxarifado && $temEquipamentos)


                {{-- -------------------------------------------------------- --}}
                {{-- ALMOXARIFADO --}}
                {{-- -------------------------------------------------------- --}}

                @foreach($almoxarifado as $widget)

                    <div class="col-12 col-md-6 dashboard-col">

                        @include(
                            $widget['view'],
                            [
                                'dadosPainel' => $widget['dados'] ?? [],
                                'dados' => $widget['dados'] ?? []
                            ]
                        )

                    </div>

                @endforeach


                {{-- -------------------------------------------------------- --}}
                {{-- EQUIPAMENTOS --}}
                {{-- -------------------------------------------------------- --}}

                @foreach($equipamentos as $widget)

                    <div class="col-12 col-md-6 dashboard-col">

                        @include(
                            $widget['view'],
                            [
                                'dadosPainel' => $widget['dados'] ?? [],
                                'dados' => $widget['dados'] ?? []
                            ]
                        )

                    </div>

                @endforeach


            @elseif($temAlmoxarifado)


                {{-- ======================================================== --}}
                {{-- SOMENTE ALMOXARIFADO --}}
                {{-- ======================================================== --}}

                @foreach($almoxarifado as $widget)

                    <div class="col-12 dashboard-col">

                        @include(
                            $widget['view'],
                            [
                                'dadosPainel' => $widget['dados'] ?? [],
                                'dados' => $widget['dados'] ?? []
                            ]
                        )

                    </div>

                @endforeach


            @elseif($temEquipamentos)


                {{-- ======================================================== --}}
                {{-- SOMENTE EQUIPAMENTOS --}}
                {{-- ======================================================== --}}

                @foreach($equipamentos as $widget)

                    <div class="col-12 dashboard-col">

                        @include(
                            $widget['view'],
                            [
                                'dadosPainel' => $widget['dados'] ?? [],
                                'dados' => $widget['dados'] ?? []
                            ]
                        )

                    </div>

                @endforeach


            @endif


            {{-- ============================================================ --}}
            {{-- PASSA PLANTÃO --}}
            {{-- ============================================================ --}}

            @foreach($passaPlantao as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


            {{-- ============================================================ --}}
            {{-- OUTROS --}}
            {{-- ============================================================ --}}

            @foreach($outros as $widget)

                <div class="col-12 dashboard-col">

                    @include(
                        $widget['view'],
                        [
                            'dadosPainel' => $widget['dados'] ?? [],
                            'dados' => $widget['dados'] ?? []
                        ]
                    )

                </div>

            @endforeach


        </div>


    @else


        <div class="row">

            <div class="col-12">

                <div class="alert alert-info">

                    <i class="fas fa-info-circle"></i>

                    Nenhum painel disponível para o seu usuário.

                </div>

            </div>

        </div>


    @endif

@stop


@section('css')


<style>

/*
|--------------------------------------------------------------------------
| LINHA DO DASHBOARD
|--------------------------------------------------------------------------
*/

.dashboard-row {

    width: 100% !important;

    margin-left: 0 !important;

    margin-right: 0 !important;

}


/*
|--------------------------------------------------------------------------
| COLUNAS
|--------------------------------------------------------------------------
*/

.dashboard-col {

    margin-bottom: 15px !important;

    padding-left: 7.5px !important;

    padding-right: 7.5px !important;

}


/*
|--------------------------------------------------------------------------
| CARD DENTRO DA COLUNA
|--------------------------------------------------------------------------
*/

.dashboard-col > .card {

    width: 100% !important;

    max-width: 100% !important;

    margin-left: 0 !important;

    margin-right: 0 !important;

}


/*
|--------------------------------------------------------------------------
| SMALL BOX
|--------------------------------------------------------------------------
*/

.dashboard-col .small-box {

    width: 100% !important;

}
 
</style>


@stop


@section('js')

@stop