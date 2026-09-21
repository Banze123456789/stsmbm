@extends('adminlte::page')

@section('title', 'Relatório de Motoboy e Remanejamento')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-motorcycle text-primary"></i>

            Relatório de Motoboy e Remanejamento

        </h1>

        <small class="text-muted">

            Consolidado por unidade de destino

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <button
            type="button"
            class="btn btn-outline-success mr-2"
            onclick="exportarExcel()"
        >

            <i class="fas fa-file-excel"></i>

            Excel

        </button>

        <button
            type="button"
            class="btn btn-outline-secondary"
            onclick="window.print()"
        >

            <i class="fas fa-print"></i>

            Imprimir

        </button>

    </div>

</div>

@stop


@section('content')

<div class="alert alert-info">

    <i class="fas fa-info-circle mr-1"></i>

    <strong>Informação:</strong>

    este relatório contempla exclusivamente as solicitações de
    <strong>Motoboy</strong> e
    <strong>Remanejamento</strong>.

    As solicitações de
    <strong>Transporte de Passageiros</strong>
    não fazem parte deste relatório.

</div>


<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtros do Relatório

        </h3>

    </div>


    <form
        method="GET"
        action="{{ route('transportes.relatorios.motoboy.remanejamento') }}"
    >

        <div class="card-body">

            <div class="row">

                {{-- TIPO DE SERVIÇO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="tipo_servico">

                            <i class="fas fa-list"></i>

                            Tipo de serviço

                        </label>

                        <select
                            name="tipo_servico"
                            id="tipo_servico"
                            class="form-control"
                        >

                            <option value="">

                                Todos

                            </option>

                            <option
                                value="2"
                                {{ (string) $tipo === '2' ? 'selected' : '' }}
                            >

                                Motoboy

                            </option>

                            <option
                                value="3"
                                {{ (string) $tipo === '3' ? 'selected' : '' }}
                            >

                                Remanejamento

                            </option>

                        </select>

                    </div>

                </div>


                {{-- MÊS --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="mes">

                            <i class="far fa-calendar-alt"></i>

                            Mês

                        </label>

                        <select
                            name="mes"
                            id="mes"
                            class="form-control"
                        >

                            @forelse($mesesDisponiveis as $mesOpcao)

                                <option
                                    value="{{ $mesOpcao }}"
                                    {{ (int) $mes === (int) $mesOpcao ? 'selected' : '' }}
                                >

                                    @switch((int) $mesOpcao)
                                        @case(1) Janeiro @break
                                        @case(2) Fevereiro @break
                                        @case(3) Março @break
                                        @case(4) Abril @break
                                        @case(5) Maio @break
                                        @case(6) Junho @break
                                        @case(7) Julho @break
                                        @case(8) Agosto @break
                                        @case(9) Setembro @break
                                        @case(10) Outubro @break
                                        @case(11) Novembro @break
                                        @case(12) Dezembro @break
                                    @endswitch

                                </option>

                            @empty

                                <option value="">
                                    Nenhum mês com agendamento
                                </option>

                            @endforelse

                        </select>

                    </div>

                </div>


                {{-- ANO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="ano">

                            <i class="far fa-calendar"></i>

                            Ano

                        </label>

                        <select
                            name="ano"
                            id="ano"
                            class="form-control"
                        >

                            @forelse($anos as $anoOpcao)

                                <option
                                    value="{{ $anoOpcao }}"
                                    {{ (int) $ano === (int) $anoOpcao ? 'selected' : '' }}
                                >

                                    {{ $anoOpcao }}

                                </option>

                            @empty

                                <option value="">
                                    Nenhum ano com agendamento
                                </option>

                            @endforelse

                        </select>

                    </div>

                </div>


                {{-- UNIDADE DE DESTINO --}}

                <div class="col-12 col-md-3">

                    <div class="form-group">

                        <label for="unidade_destino_id">

                            <i class="fas fa-hospital"></i>

                            Unidade de destino

                        </label>

                        <select
                            name="unidade_destino_id"
                            id="unidade_destino_id"
                            class="form-control"
                        >

                            <option value="">

                                Todas as unidades

                            </option>

                            @foreach($unidades as $unidade)

                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ (string) $unidadeDestinoId === (string) $unidade->idunidade ? 'selected' : '' }}
                                >

                                    {{ $unidade->unidade }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                </div>

            </div>

        </div>


        <div class="card-footer">

            <div class="d-flex flex-column flex-md-row">

                <button
                    type="submit"
                    class="btn btn-primary mb-2 mb-md-0 mr-md-2"
                >

                    <i class="fas fa-search"></i>

                    Pesquisar

                </button>


                <a
                    href="{{ route('transportes.relatorios.motoboy.remanejamento') }}"
                    class="btn btn-secondary"
                >

                    <i class="fas fa-eraser"></i>

                    Limpar filtros

                </a>

            </div>

        </div>

    </form>

</div>


<div class="alert alert-light border">

    <div class="d-flex align-items-center">

        <i class="fas fa-calendar-check text-primary mr-2"></i>

        <div>

            <strong>Período:</strong>

            {{ $mes }}/{{ $ano }}

            &nbsp; | &nbsp;

            <strong>Tipo:</strong>

            {{ $tipoDescricao }}

            &nbsp; | &nbsp;

            <strong>Destino:</strong>

            {{ $unidadeDescricao }}

        </div>

    </div>

</div>


<div class="row">

    <div class="col-12 col-md-4">

        <div class="small-box bg-info">

            <div class="inner">

                <h3>

                    {{ $totalGeral }}

                </h3>

                <p>

                    Total de solicitações

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-route"></i>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4">

        <div class="small-box bg-success">

            <div class="inner">

                <h3>

                    {{ $resultados->count() }}

                </h3>

                <p>

                    Unidades de destino

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-hospital"></i>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4">

        <div class="small-box bg-primary">

            <div class="inner">

                <h3>

                    {{ sprintf('%02d/%04d', $mes, $ano) }}

                </h3>

                <p>

                    Competência

                </p>

            </div>

            <div class="icon">

                <i class="fas fa-calendar-alt"></i>

            </div>

        </div>

    </div>

</div>


<div class="card card-success card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-hospital"></i>

            Consolidado por Unidade de Destino

        </h3>


        <div class="card-tools">

            <span class="badge badge-success">

                {{ $resultados->count() }} unidades

            </span>

        </div>

    </div>


    <div class="card-body p-0">

        @if($resultados->count() > 0)

            <div class="table-responsive">

                <table
                    class="table table-hover table-striped mb-0"
                    id="tabelaRelatorio"
                >

                    <thead>

                        <tr>

                            <th style="width: 70px;">

                                #

                            </th>

                            <th>

                                Nome da unidade destino

                            </th>

                            <th class="text-center">

                                Total naquele mês

                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($resultados as $index => $item)

                            <tr>

                                <td>

                                    {{ $index + 1 }}

                                </td>

                                <td>

                                    <i class="fas fa-hospital text-primary mr-1"></i>

                                    <strong>

                                        {{ $item->unidade }}

                                    </strong>

                                </td>

                                <td class="text-center">

                                    <span class="badge badge-info badge-lg">

                                        {{ $item->total }}

                                    </span>

                                </td>

                            </tr>

                        @endforeach

                    </tbody>


                    <tfoot>

                        <tr>

                            <th colspan="2" class="text-right">

                                TOTAL GERAL

                            </th>

                            <th class="text-center">

                                <span class="badge badge-success badge-lg">

                                    {{ $totalGeral }}

                                </span>

                            </th>

                        </tr>

                    </tfoot>

                </table>

            </div>

        @else

            <div class="text-center text-muted p-5">

                <i class="fas fa-search fa-2x mb-3"></i>

                <h5>

                    Nenhum registro encontrado

                </h5>

                <p class="mb-0">

                    Não existem solicitações de Motoboy ou Remanejamento
                    com unidade de destino para os filtros informados.

                </p>

            </div>

        @endif

    </div>

</div>

@stop


@section('css')

<style>

    .small-box {

        border-radius: 6px;

    }


    .table th {

        white-space: nowrap;

        vertical-align: middle;

    }


    .table td {

        vertical-align: middle;

    }


    .badge-lg {

        font-size: 14px;

        padding: 7px 10px;

    }


    @media print {

        .main-sidebar,
        .main-header,
        .content-header,
        .card-footer,
        .btn,
        .card-tools {

            display: none !important;

        }


        .content-wrapper {

            margin-left: 0 !important;

        }


        .content {

            padding: 0 !important;

        }


        .card {

            box-shadow: none !important;

            border: 1px solid #ddd !important;

            page-break-inside: avoid;

        }


        .small-box {

            border: 1px solid #ddd;

        }

    }


    @media (max-width: 767.98px) {

        .card-header {

            padding: .75rem;

        }


        .card-title {

            font-size: 1rem;

        }


        .small-box h3 {

            font-size: 22px;

        }


        .small-box p {

            font-size: 13px;

        }


        .table {

            font-size: 13px;

        }

    }

</style>

@stop

@section('js')
<script>
    function exportarExcel() {

        const tabela = document.getElementById('tabelaRelatorio');

        if (!tabela) {
            return;
        }

        const clone = tabela.cloneNode(true);

        const linhas = clone.querySelectorAll('tr');

        linhas.forEach(function (linha) {

            const celulas = linha.querySelectorAll('th, td');

            celulas.forEach(function (celula) {

                celula.innerHTML = celula.innerText;

            });

        });

        const html = `
            <html xmlns:o="urn:schemas-microsoft-com:office:office"
                  xmlns:x="urn:schemas-microsoft-com:office:excel"
                  xmlns="http://www.w3.org/TR/REC-html40">

            <head>
                <meta charset="UTF-8">
            </head>

            <body>

                <h3>Relatório de Motoboy e Remanejamento</h3>

                <p>
                    Período: {{ $mes }}/{{ $ano }}
                    |
                    Tipo: {{ $tipoDescricao }}
                    |
                    Destino: {{ $unidadeDescricao }}
                </p>

                ${clone.outerHTML}

            </body>

            </html>
        `;

        const blob = new Blob(
            ['\ufeff' + html],
            {
                type: 'application/vnd.ms-excel;charset=utf-8;'
            }
        );

        const url = URL.createObjectURL(blob);

        const link = document.createElement('a');

        link.href = url;

        link.download =
            'relatorio_motoboy_remanejamento_' +
            '{{ sprintf("%02d", $mes) }}_' +
            '{{ $ano }}.xls';

        document.body.appendChild(link);

        link.click();

        document.body.removeChild(link);

        URL.revokeObjectURL(url);
    }
</script>
@stop