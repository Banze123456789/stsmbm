@extends('adminlte::page')

@section('title', 'Relatório de Participação')


@section('content_header')

    <h1>
        Relatório de Participação da Votação
    </h1>

@stop



@section('content')


    <form method="GET" action="{{ route('votacao.relatorio.participacao') }}">


        <div class="card">


            <div class="card-body">


                <div class="row">


                    <div class="col-md-8">


                        <label>
                            Evento
                        </label>


                        <select name="evento_id" class="form-control">


                            <option value="">
                                Selecione
                            </option>



                            @foreach ($eventos as $evento)
                                <option value="{{ $evento->id }}"
                                    {{ request('evento_id') == $evento->id ? 'selected' : '' }}>

                                    {{ $evento->titulo }}

                                </option>
                            @endforeach


                        </select>


                    </div>




                    <div class="col-md-4">


                        <button type="submit" class="btn btn-primary mt-4">


                            <i class="fas fa-search"></i>

                            Pesquisar


                        </button>


                    </div>



                </div>


            </div>


        </div>


    </form>






    @if ($eventoSelecionado)



        <div class="row">


            <div class="col-md-3">


                <div class="small-box bg-info">


                    <div class="inner">


                        <h3>

                            {{ $totalEleitores }}

                        </h3>


                        <p>

                            Eleitores

                        </p>


                    </div>


                    <div class="icon">

                        <i class="fas fa-users"></i>

                    </div>


                </div>


            </div>






            <div class="col-md-3">


                <div class="small-box bg-success">


                    <div class="inner">


                        <h3>

                            {{ $totalVotos }}

                        </h3>


                        <p>

                            Votaram

                        </p>


                    </div>


                    <div class="icon">

                        <i class="fas fa-check-circle"></i>

                    </div>


                </div>


            </div>






            <div class="col-md-3">


                <div class="small-box bg-danger">


                    <div class="inner">


                        <h3>

                            {{ $totalNaoVotaram }}

                        </h3>


                        <p>

                            Não votaram

                        </p>


                    </div>


                    <div class="icon">

                        <i class="fas fa-user-times"></i>

                    </div>


                </div>


            </div>






            <div class="col-md-3">


                <div class="small-box bg-warning">


                    <div class="inner">


                        <h3>

                            {{ $percentual }}%

                        </h3>


                        <p>

                            Participação

                        </p>


                    </div>


                    <div class="icon">

                        <i class="fas fa-chart-line"></i>

                    </div>


                </div>


            </div>



        </div>





        <div class="alert alert-primary">


            <i class="fas fa-vote-yea"></i>


            Evento selecionado:


            <strong>

                {{ $eventoSelecionado->titulo }}

            </strong>


        </div>
        <div class="card">


            <div class="card-header">


                <h3 class="card-title">

                    <i class="fas fa-hospital"></i>

                    Resumo por Unidade

                </h3>


            </div>




            <div class="card-body">



                <div class="table-responsive">


                    <table class="table table-bordered table-striped">


                        <thead>


                            <tr>


                                <th>
                                    Unidade
                                </th>


                                <th class="text-center">
                                    Total
                                </th>


                                <th class="text-center">
                                    Votaram
                                </th>


                                <th class="text-center">
                                    Não votaram
                                </th>


                                <th class="text-center">
                                    Participação
                                </th>


                            </tr>


                        </thead>



                        <tbody>



                            @forelse($resumoUnidades as $unidade)
                                <tr>



                                    <td>

                                        {{ $unidade['unidade'] }}

                                    </td>




                                    <td class="text-center">


                                        {{ $unidade['total'] }}


                                    </td>




                                    <td class="text-center text-success">


                                        <strong>

                                            {{ $unidade['votaram'] }}

                                        </strong>


                                    </td>




                                    <td class="text-center text-danger">


                                        <strong>

                                            {{ $unidade['nao_votaram'] }}

                                        </strong>


                                    </td>




                                    <td class="text-center">


                                        <span class="badge badge-primary">


                                            {{ $unidade['percentual'] }}%


                                        </span>


                                    </td>



                                </tr>



                            @empty



                                <tr>


                                    <td colspan="9" class="text-center">


                                        Nenhuma informação encontrada.


                                    </td>


                                </tr>
                            @endforelse



                        </tbody>



                    </table>


                </div>


            </div>


        </div>








        <div class="card">



            <div class="card-header">



                <h3 class="card-title">


                    <i class="fas fa-user-md"></i>


                    Resumo por CBO



                </h3>



            </div>





            <div class="card-body">



                <div class="table-responsive">



                    <table class="table table-bordered table-striped">



                        <thead>



                            <tr>



                                <th>

                                    CBO

                                </th>



                                <th class="text-center">

                                    Total

                                </th>



                                <th class="text-center">

                                    Votaram

                                </th>



                                <th class="text-center">

                                    Não votaram

                                </th>



                                <th class="text-center">

                                    Participação

                                </th>



                            </tr>



                        </thead>





                        <tbody>



                            @forelse($resumoCbos as $cbo)
                                <tr>




                                    <td>


                                        {{ $cbo['cbo'] }}


                                    </td>





                                    <td class="text-center">


                                        {{ $cbo['total'] }}


                                    </td>





                                    <td class="text-center text-success">


                                        <strong>


                                            {{ $cbo['votaram'] }}


                                        </strong>


                                    </td>





                                    <td class="text-center text-danger">


                                        <strong>


                                            {{ $cbo['nao_votaram'] }}


                                        </strong>


                                    </td>





                                    <td class="text-center">



                                        <span class="badge badge-primary">



                                            {{ $cbo['percentual'] }}%



                                        </span>



                                    </td>




                                </tr>



                            @empty



                                <tr>



                                    <td colspan="5" class="text-center">



                                        Nenhum CBO encontrado.



                                    </td>



                                </tr>
                            @endforelse



                        </tbody>



                    </table>



                </div>



            </div>



        </div>
        <div class="card">


            <div class="card-header">


                <h3 class="card-title">


                    <i class="fas fa-users"></i>


                    Detalhamento dos Eleitores



                </h3>


            </div>





            <div class="card-body">



                <div class="table-responsive">



                    <table id="tabelaEleitores" class="table table-bordered table-hover table-striped">



                        <thead>


                            <tr>


                                <th>
                                    Nome
                                </th>


                                <th>
                                    CPF
                                </th>


                                <th>
                                    Unidade
                                </th>


                                <th>
                                    CBO
                                </th>


                                <th class="text-center">
                                    Dispositivo
                                </th>


                                <th class="text-center">
                                    Sistema
                                </th>


                                <th class="text-center">
                                    Navegador
                                </th>


                                <th class="text-center">
                                    IP
                                </th>


                                <th class="text-center">
                                    Status
                                </th>


                            </tr>


                        </thead>




                        <tbody>



                            @foreach ($participantes as $usuario)
                                <tr>



                                    <td>

                                        {{ $usuario->nome }}

                                    </td>



                                    <td>

                                        {{ $usuario->cpf }}

                                    </td>




                                    <td>

                                        {{ $usuario->unidade }}

                                    </td>




                                    <td>

                                        {{ $usuario->cbo ?? 'Sem CBO' }}

                                    </td>





                                    <td class="text-center coluna-tecnica">
                                        @if ($usuario->status == 'Votou')
                                            <span class="info-tecnica" title="{{ $usuario->dispositivo ?? 'Dispositivo não identificado' }}">
                                                @if (($usuario->dispositivo ?? null) === 'Celular')
                                                    <i class="fas fa-mobile-alt text-primary mr-1"></i>
                                                @elseif (($usuario->dispositivo ?? null) === 'Tablet')
                                                    <i class="fas fa-tablet-alt text-primary mr-1"></i>
                                                @else
                                                    <i class="fas fa-desktop text-primary mr-1"></i>
                                                @endif
                                                {{ $usuario->dispositivo ?? '-' }}
                                            </span>
                                        @else
                                            <span class="valor-ausente">-</span>
                                        @endif
                                    </td>


                                    <td class="text-center coluna-tecnica">
                                        @if ($usuario->status == 'Votou')
                                            <span class="info-tecnica" title="{{ $usuario->sistema_operacional ?? 'Sistema não identificado' }}">
                                                @if (($usuario->sistema_operacional ?? null) === 'Android')
                                                    <i class="fab fa-android text-success mr-1"></i>
                                                @elseif (($usuario->sistema_operacional ?? null) === 'iOS')
                                                    <i class="fab fa-apple text-dark mr-1"></i>
                                                @elseif (($usuario->sistema_operacional ?? null) === 'Windows')
                                                    <i class="fab fa-windows text-primary mr-1"></i>
                                                @elseif (($usuario->sistema_operacional ?? null) === 'Linux')
                                                    <i class="fab fa-linux text-dark mr-1"></i>
                                                @elseif (($usuario->sistema_operacional ?? null) === 'macOS')
                                                    <i class="fab fa-apple text-dark mr-1"></i>
                                                @else
                                                    <i class="fas fa-laptop-code text-secondary mr-1"></i>
                                                @endif
                                                {{ $usuario->sistema_operacional ?? '-' }}
                                            </span>
                                        @else
                                            <span class="valor-ausente">-</span>
                                        @endif
                                    </td>


                                    <td class="text-center coluna-tecnica">
                                        @if ($usuario->status == 'Votou')
                                            <span class="info-tecnica" title="Navegador utilizado: {{ $usuario->navegador ?? 'Não identificado' }}">
                                                @if (($usuario->navegador ?? null) === 'Chrome')
                                                    <i class="fab fa-chrome text-secondary mr-1"></i>
                                                @elseif (($usuario->navegador ?? null) === 'Firefox')
                                                    <i class="fab fa-firefox-browser text-secondary mr-1"></i>
                                                @elseif (($usuario->navegador ?? null) === 'Edge')
                                                    <i class="fab fa-edge text-primary mr-1"></i>
                                                @elseif (($usuario->navegador ?? null) === 'Safari')
                                                    <i class="fas fa-compass text-secondary mr-1"></i>
                                                @else
                                                    <i class="fas fa-globe text-info mr-1"></i>
                                                @endif
                                                {{ $usuario->navegador ?? '-' }}
                                            </span>
                                        @else
                                            <span class="valor-ausente">-</span>
                                        @endif
                                    </td>


                                    <td class="text-center coluna-ip">
                                        @if ($usuario->status == 'Votou' && !empty($usuario->ip))
                                            <span class="ip-value" title="Endereço IP registrado">{{ $usuario->ip }}</span>
                                        @else
                                            <span class="valor-ausente">-</span>
                                        @endif
                                    </td>


                                    <td class="text-center">
                                        @if ($usuario->status == 'Votou')
                                            <span class="badge badge-success">
                                                <i class="fas fa-check mr-1"></i>
                                                Votou
                                            </span>
                                        @else
                                            <span class="badge badge-danger">
                                                <i class="fas fa-times mr-1"></i>
                                                Não votou
                                            </span>
                                        @endif
                                    </td>




                                </tr>
                            @endforeach



                        </tbody>



                    </table>



                </div>



            </div>



        </div>



    @endif



@stop






@section('css')

    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap4.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.bootstrap4.min.css">

    <style>
        #tabelaEleitores {
            font-size: 12px;
        }

        #tabelaEleitores thead th {
            white-space: nowrap;
            font-weight: 700;
            vertical-align: middle;
            text-transform: uppercase;
            color: #365b83;
            font-size: 10px;
            letter-spacing: .2px;
            background-color: #f5f7fa;
            border-bottom: 2px solid #d9e0e7;
            padding: 6px 8px;
            height: 32px;
            line-height: 1.2;
        }

        #tabelaEleitores tbody td {
            vertical-align: middle;
            padding: 4px 8px;
            height: 35px;
            color: #234a73;
            font-size: 11px;
            line-height: 1.2;
        }

        #tabelaEleitores.table-bordered th,
        #tabelaEleitores.table-bordered td {
            border: 1px solid #d9e0e7;
        }

        #tabelaEleitores.table-striped tbody tr:nth-of-type(odd) {
            background-color: #f0f1f2;
        }

        #tabelaEleitores.table-striped tbody tr:nth-of-type(even) {
            background-color: #ffffff;
        }

        #tabelaEleitores .badge {
            font-size: 11px;
            font-weight: 700;
            padding: 5px 7px;
            border-radius: 6px;
        }

        #tabelaEleitores .border {
            border: 1px solid #dee2e6 !important;
        }

        #tabelaEleitores .coluna-tecnica {
            white-space: nowrap;
            min-width: 0;
            text-align: center;
        }

        #tabelaEleitores thead th:nth-child(5),
        #tabelaEleitores tbody td:nth-child(5) {
            width: 136px;
        }

        #tabelaEleitores thead th:nth-child(6),
        #tabelaEleitores tbody td:nth-child(6) {
            width: 108px;
        }

        #tabelaEleitores thead th:nth-child(7),
        #tabelaEleitores tbody td:nth-child(7) {
            width: 132px;
        }

        #tabelaEleitores thead th:nth-child(8),
        #tabelaEleitores tbody td:nth-child(8) {
            width: 130px;
        }

        #tabelaEleitores .info-tecnica {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 3px;
            padding: 0;
            margin: 0;
            color: #234a73;
            background: transparent;
            border: 0;
            border-radius: 0;
            font-size: 11px;
            line-height: 1.3;
            white-space: nowrap;
            color: #234a73;
        }

        #tabelaEleitores .info-tecnica i {
            font-size: 12px;
        }

        #tabelaEleitores .coluna-ip {
            min-width: 130px;
            white-space: nowrap;
            text-align: center;
        }

        #tabelaEleitores .ip-value {
            display: inline-block;
            padding: 0;
            color: #52769b;
            background: transparent;
            border: 0;
            border-radius: 0;
            font-family: inherit;
            font-size: 11px;
            white-space: nowrap;
        }

        #tabelaEleitores .valor-ausente {
            color: #94a3b8;
            font-size: 12px;
        }

        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            font-size: 12px;
            height: 32px;
        }

        .dataTables_wrapper .dt-buttons .btn {
            font-size: 12px;
            font-weight: 700;
            margin-right: 4px;
        }

        @media (max-width: 768px) {
            #tabelaEleitores {
                min-width: 1100px;
            }
        }
    </style>

@stop








@section('js')



    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>


    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap4.min.js"></script>


    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>


    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.bootstrap4.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>


    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>


    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>


    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>





    <script>
        $(document).ready(function() {



            $('#tabelaEleitores').DataTable({



                language: {


                    url: "//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json"


                },



                pageLength: 25,



                lengthMenu: [

                    [25, 50, 100, -1],

                    [25, 50, 100, "Todos"]

                ],




                order: [

                    [0, 'asc']

                ],




                dom:

                    "<'row'<'col-sm-12 col-md-6'B><'col-sm-12 col-md-6'f>>" +

                    "<'row'<'col-sm-12'tr>>" +

                    "<'row'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",





                buttons: [



                    {


                        extend: 'excelHtml5',

                        text: '<i class="fas fa-file-excel"></i> Excel',

                        className: 'btn btn-success btn-sm'


                    },



                    {


                        extend: 'pdfHtml5',

                        text: '<i class="fas fa-file-pdf"></i> PDF',

                        className: 'btn btn-danger btn-sm',

                        orientation: 'landscape',

                        pageSize: 'A4'


                    },



                    {


                        extend: 'print',

                        text: '<i class="fas fa-print"></i> Imprimir',

                        className: 'btn btn-secondary btn-sm'


                    }



                ]



            });



        });
    </script>


@stop
