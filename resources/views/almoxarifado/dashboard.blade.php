@extends('adminlte::page')

@section('title', 'Dashboard Almoxarifado')

@section('content_header')

<div>

    <h1>
        <i class="fas fa-boxes text-primary"></i>
        Dashboard Almoxarifado
    </h1>

    <small class="text-muted">
        Visão geral do controle de estoque
    </small>

</div>

@stop

@section('content')

{{-- CARDS --}}

<div class="row">

    <div class="col-lg-4 col-6">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>
                    {{ $dados['totalMateriais'] }}
                </h3>

                <p>
                    Materiais cadastrados
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-box"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-4 col-6">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>

                    {{ number_format(
                        $dados['totalEstoque'],
                        0,
                        ',',
                        '.'
                    ) }}

                </h3>

                <p>
                    Quantidade em estoque
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-warehouse"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-4 col-6">

        <div class="small-box bg-danger">

            <div class="inner">

                <h3>
                    {{ $dados['estoqueBaixo'] }}
                </h3>

                <p>
                    Materiais abaixo do mínimo
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>

        </div>

    </div>

</div>

<div class="row">

    <div class="col-lg-4 col-6">

        <div class="small-box bg-warning">

            <div class="inner">

                <h3>
                    {{ $dados['solicitacoesPendentes'] }}
                </h3>

                <p>
                    Solicitações pendentes
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-clipboard-list"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-4 col-6">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>
                    {{ $dados['expedicoesAndamento'] }}
                </h3>

                <p>
                    Expedições em andamento
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-dolly"></i>
            </div>

        </div>

    </div>

    <div class="col-lg-4 col-6">

        <div class="small-box bg-secondary">

            <div class="inner">

                <h3>
                    {{ $dados['movimentacoesMes'] }}
                </h3>

                <p>
                    Movimentações no mês
                </p>

            </div>

            <div class="icon">
                <i class="fas fa-exchange-alt"></i>
            </div>

        </div>

    </div>

</div>

{{-- GRÁFICOS --}}

<div class="row">

    <div class="col-md-6">

        <div class="card card-outline card-primary">

            <div class="card-header">

                <h5>
                    <i class="fas fa-chart-bar"></i>
                    Consumo últimos meses
                </h5>

            </div>

            <div class="card-body">

                <canvas id="graficoConsumo"></canvas>

            </div>

        </div>

    </div>

    <div class="col-md-6">

        <div class="card card-outline card-info">

            <div class="card-header">

                <h5>
                    <i class="fas fa-building"></i>
                    Consumo por Unidade
                </h5>

            </div>

            <div class="card-body">

                <canvas id="graficoUnidade"></canvas>

            </div>

        </div>

    </div>

</div>

<div class="row">

    {{-- TOP MATERIAIS --}}

    <div class="col-md-6">

        <div class="card card-outline card-success">

            <div class="card-header">

                <h5>
                    <i class="fas fa-trophy"></i>
                    Materiais mais consumidos
                </h5>

            </div>

            <div class="card-body p-0">

                <table class="table table-striped">

                    <thead>

                        <tr>

                            <th>
                                Material
                            </th>

                            <th>
                                Quantidade
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($dados['topMateriais'] as $item)

                            <tr>

                                <td>
                                    {{ $item->material_nome ?? '-' }}
                                </td>

                                <td>
                                    {{ $item->total }}
                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center">

                                    Nenhum consumo registrado.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

    {{-- CRÍTICOS --}}

    <div class="col-md-6">

        <div class="card card-outline card-danger">

            <div class="card-header">

                <h5>

                    <i class="fas fa-exclamation-triangle"></i>

                    Materiais críticos

                </h5>

            </div>

            <div class="card-body p-0">

                <table class="table table-striped">

                    <thead>

                        <tr>

                            <th>
                                Material
                            </th>

                            <th>
                                Saldo
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                        @forelse($dados['materiaisCriticos'] as $material)

                            <tr>

                                <td>

                                    {{ $material->nome }}

                                </td>

                                <td>

                                    <span class="badge badge-danger">

                                        {{ $material->saldoAtual() }}

                                    </span>

                                </td>

                            </tr>

                        @empty

                            <tr>

                                <td colspan="2" class="text-center">

                                    Nenhum material crítico.

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

{{-- ÚLTIMAS MOVIMENTAÇÕES --}}

<div class="card card-outline card-secondary">

    <div class="card-header">

        <h5>

            <i class="fas fa-history"></i>

            Últimas movimentações

        </h5>

    </div>

    <div class="card-body p-0">

        <table class="table table-hover">

            <thead>

                <tr>

                    <th>
                        Data
                    </th>

                    <th>
                        Material
                    </th>

                    <th>
                        Tipo
                    </th>

                    <th>
                        Quantidade
                    </th>

                </tr>

            </thead>

            <tbody>

                @forelse($dados['ultimasMovimentacoes'] as $mov)

                    <tr>

                        <td>
                            {{ $mov->created_at->format('d/m/Y H:i') }}
                        </td>

                        <td>
                            {{ $mov->lote->material->nome ?? '-' }}
                        </td>

                        <td>
                            {{ $mov->tipo }}
                        </td>

                        <td>
                            {{ $mov->quantidade }}
                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="4" class="text-center">

                            Nenhuma movimentação registrada.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>

new Chart(
    document.getElementById('graficoConsumo'),
    {

        type:'bar',

        data:{

            labels:[

                @foreach($dados['consumoMensal'] as $item)

                    "{{ $item->mes }}",

                @endforeach

            ],

            datasets:[{

                label:'Consumo',

                data:[

                    @foreach($dados['consumoMensal'] as $item)

                        {{ $item->total }},

                    @endforeach

                ]

            }]

        }

    }
);

new Chart(
    document.getElementById('graficoUnidade'),
    {

        type:'pie',

        data:{

            labels:[

                @foreach($dados['consumoPorUnidade'] as $item)

                    "{{ $item->unidade }}",

                @endforeach

            ],

            datasets:[{

                data:[

                    @foreach($dados['consumoPorUnidade'] as $item)

                        {{ $item->total }},

                    @endforeach

                ]

            }]

        }

    }
);

</script>

@stop