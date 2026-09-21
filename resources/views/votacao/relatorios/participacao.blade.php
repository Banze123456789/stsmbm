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


                                    <td colspan="5" class="text-center">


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


                                <th>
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





                                    <td>



                                        @if ($usuario->status == 'Votou')
                                            <span class="badge badge-success">


                                                <i class="fas fa-check"></i>


                                                Votou



                                            </span>
                                        @else
                                            <span class="badge badge-danger">


                                                <i class="fas fa-times"></i>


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
