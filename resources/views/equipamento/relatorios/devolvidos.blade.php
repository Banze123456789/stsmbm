@extends('adminlte::page')

@section('title', 'Relatório - Equipamentos Devolvidos')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <h1 class="mb-2 mb-md-0">
        <i class="fas fa-file-alt"></i>
        Relatório - Equipamentos Devolvidos
    </h1>

</div>

@stop



@section('content')


<div class="card card-primary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtros

        </h3>


    </div>



    <form method="GET"
          action="{{ route('equipamento.relatorios.devolvidos') }}">



        <div class="card-body">


            <div class="row">



                <div class="col-lg-3 col-md-6 col-12">

                    <div class="form-group">


                        <label>

                            Data Inicial

                            <span class="text-danger">*</span>

                        </label>



                        <input type="date"
                               name="data_inicio"
                               class="form-control"
                               value="{{ request('data_inicio') }}"
                               required>


                    </div>

                </div>





                <div class="col-lg-3 col-md-6 col-12">

                    <div class="form-group">


                        <label>

                            Data Final

                            <span class="text-danger">*</span>

                        </label>



                        <input type="date"
                               name="data_fim"
                               class="form-control"
                               value="{{ request('data_fim') }}"
                               required>


                    </div>

                </div>





                <div class="col-lg-3 col-md-6 col-12">


                    <div class="form-group">


                        <label>

                            Unidade

                        </label>



                        <select name="unidade"
                                class="form-control">


                            <option value="">

                                Todas

                            </option>



                            @foreach($unidades as $unidade)


                                <option value="{{ $unidade->idunidade }}"
                                    {{ request('unidade') == $unidade->idunidade ? 'selected' : '' }}>


                                    {{ $unidade->unidade }}


                                </option>


                            @endforeach



                        </select>



                    </div>


                </div>






                <div class="col-lg-3 col-md-6 col-12">


                    <div class="form-group">


                        <label>

                            Analista

                        </label>



                        <select name="analista"
                                class="form-control">



                            <option value="">

                                Todos

                            </option>




                            @foreach($analistas as $analista)



                                <option value="{{ $analista->id }}"
                                    {{ request('analista') == $analista->id ? 'selected' : '' }}>


                                    {{ $analista->nome }}


                                </option>



                            @endforeach



                        </select>



                    </div>


                </div>



            </div>



        </div>





        <div class="card-footer">


            <div class="row">


                <div class="col-lg-auto col-md-4 col-12 mb-2">


                    <button type="submit"
                            class="btn btn-primary btn-block">


                        <i class="fas fa-search"></i>

                        Pesquisar


                    </button>


                </div>





                <div class="col-lg-auto col-md-4 col-12 mb-2">


                    <a href="{{ route('equipamento.relatorios.devolvidos') }}"
                       class="btn btn-secondary btn-block">


                        <i class="fas fa-eraser"></i>

                        Limpar


                    </a>


                </div>





                @if(isset($atendimentos) && $atendimentos->count())


                <div class="col-lg-auto col-md-4 col-12 mb-2 ml-lg-auto">


                    <a href="{{ route('equipamento.relatorios.devolvidos.excel', request()->all()) }}"
                       class="btn btn-success btn-block">


                        <i class="fas fa-file-excel"></i>

                        Exportar Excel


                    </a>


                </div>


                @endif



            </div>


        </div>



    </form>



</div>

@if(isset($atendimentos))


<div class="row">


    <div class="col-lg-3 col-md-6 col-12">


        <div class="small-box bg-info">


            <div class="inner">


                <h3>
                    {{ $total }}
                </h3>


                <p>
                    Equipamentos Devolvidos
                </p>


            </div>



            <div class="icon">

                <i class="fas fa-laptop"></i>

            </div>


        </div>


    </div>





    <div class="col-lg-3 col-md-6 col-12">


        <div class="small-box bg-success">


            <div class="inner">


                <h3>
                    {{ $tempoMedio }}
                </h3>


                <p>
                    Tempo Médio
                </p>


            </div>



            <div class="icon">

                <i class="fas fa-clock"></i>

            </div>


        </div>


    </div>





    <div class="col-lg-3 col-md-6 col-12">


        <div class="small-box bg-warning">


            <div class="inner">


                <h3>
                    {{ $menorTempo }}
                </h3>


                <p>
                    Menor Tempo
                </p>


            </div>



            <div class="icon">

                <i class="fas fa-stopwatch"></i>

            </div>


        </div>


    </div>





    <div class="col-lg-3 col-md-6 col-12">


        <div class="small-box bg-danger">


            <div class="inner">


                <h3>
                    {{ $maiorTempo }}
                </h3>


                <p>
                    Maior Tempo
                </p>


            </div>



            <div class="icon">

                <i class="fas fa-hourglass-end"></i>

            </div>


        </div>


    </div>



</div>





<div class="card">


    <div class="card-body">


        <div class="table-responsive">



            <table id="tabela"
                   class="table table-bordered table-striped table-hover nowrap"
                   style="width:100%">



                <thead>


                    <tr>


                        <th>
                            Equipamento
                        </th>


                        <th>
                            Categoria
                        </th>


                        <th>
                            Unidade
                        </th>


                        <th>
                            Analista
                        </th>


                        <th>
                            Entrada TI
                        </th>


                        <th>
                            Entrega Unidade
                        </th>


                        <th>
                            Tempo Manutenção
                        </th>


                        <th class="text-center">
                            Ações
                        </th>


                    </tr>


                </thead>




                <tbody>



                @foreach($atendimentos as $atendimento)



                    <tr>



                        <td>

                            {{ $atendimento->equipamento->descricao ?? '-' }}

                        </td>





                        <td>

                            {{ $atendimento->equipamento->categoria->descricao ?? '-' }}

                        </td>





                        <td>

                            {{ $atendimento->unidadeOrigem->unidade ?? '-' }}

                        </td>





                        <td>

                            {{ $atendimento->usuario->nome ?? '-' }}

                        </td>





                        <td>


                            @if($atendimento->data_entrada)


                                {{ \Carbon\Carbon::parse($atendimento->data_entrada)->format('d/m/Y H:i') }}


                            @else


                                -


                            @endif



                        </td>





                        <td>



                            @if($atendimento->entrega)


                                {{ \Carbon\Carbon::parse($atendimento->entrega->data_movimentacao)->format('d/m/Y H:i') }}


                            @else


                                -


                            @endif



                        </td>





                        <td>


                            {{ $atendimento->tempo_atendimento ?? '-' }}


                        </td>





                        <td class="text-center">



                            <a href="{{ route('atendimentos.show',$atendimento->id) }}"
                               class="btn btn-info btn-sm"
                               title="Visualizar">


                                <i class="fas fa-eye"></i>


                            </a>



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


<style>


.table td,
.table th{

    vertical-align: middle;

}



.dataTables_wrapper .dataTables_filter{

    margin-bottom:10px;

}



.dataTables_wrapper .dataTables_length{

    margin-bottom:10px;

}




/* Responsividade Mobile */

@media(max-width:768px){


    h1{

        font-size:22px;

    }



    .card-header{

        text-align:center;

    }



    .btn{

        width:100%;

        margin-top:5px;

    }



    .small-box{

        margin-bottom:15px;

    }



    .small-box h3{

        font-size:28px;

    }



}



</style>


@stop





@section('js')



<script>


$(function(){



    $('#tabela').DataTable({



        responsive:{


            details:{


                display: $.fn.dataTable.Responsive.display.modal({


                    header:function(row){


                        var data = row.data();


                        return 'Detalhes do Equipamento';


                    }


                }),



                renderer: $.fn.dataTable.Responsive.renderer.tableAll()


            }


        },



        autoWidth:false,



        pageLength:25,



        order:[

            [4,'desc']

        ],



        language:{


            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"


        }



    });



});



</script>


@stop
