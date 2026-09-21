@extends('adminlte::page')


@section('title', 'Relatório Mutirão Apoio')



@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-tooth text-primary"></i>

            Relatório Consolidado - Mutirão Apoio

        </h1>


        <small class="text-muted">

            Consolidado por Dentista

        </small>


    </div>


</div>


@stop







@section('content')





<div class="card card-primary card-outline">


    <div class="card-header">


        <h3 class="card-title">

            <i class="fas fa-filter"></i>

            Filtro do Relatório

        </h3>


    </div>





    <div class="card-body">



        <form method="GET"
              action="{{ route('pse.relatorios.mutirao_apoio') }}">



            <div class="row">





                @if($gestao)


                <div class="col-md-4">


                    <label>
                        Unidade
                    </label>


                    <select name="idunidade"
                            class="form-control">


                        <option value="">
                            Todas as unidades CEJAM
                        </option>



                        @foreach($unidades as $unidade)


                            <option value="{{ $unidade->idunidade }}"

                                {{ request('idunidade') == $unidade->idunidade ? 'selected' : '' }}>


                                {{ $unidade->unidade }}


                            </option>


                        @endforeach


                    </select>


                </div>


                @endif







                <div class="col-md-3">


                    <label>
                        Ano
                    </label>


                    <select name="ano"
                            class="form-control">



                        @php

                            $anos = $periodos
                                ->pluck('ano')
                                ->unique();

                        @endphp





                        @foreach($anos as $itemAno)


                            <option value="{{ $itemAno }}"

                                {{ $ano == $itemAno ? 'selected' : '' }}>


                                {{ $itemAno }}


                            </option>


                        @endforeach



                    </select>


                </div>







                <div class="col-md-3">


                    <label>
                        Mês
                    </label>


                    <select name="mes"
                            class="form-control">





                        @foreach(
                            $periodos->where('ano',$ano)
                            as $periodo
                        )


                            <option value="{{ $periodo->mes }}"

                                {{ $mes == $periodo->mes ? 'selected' : '' }}>


                                {{ str_pad($periodo->mes,2,'0',STR_PAD_LEFT) }}


                            </option>


                        @endforeach




                    </select>


                </div>








                <div class="col-md-3">


                    <label>
                        &nbsp;
                    </label>


                    <button type="submit"
                            class="btn btn-primary btn-block">


                        <i class="fas fa-search"></i>

                        Consultar


                    </button>


                </div>







                <div class="col-md-3">


                    <label>
                        &nbsp;
                    </label>


                    <a href="{{ route(

                            'pse.relatorios.mutirao_apoio.exportar',

                            [

                                'ano' => $ano,

                                'mes' => $mes,

                                'idunidade' => request('idunidade')

                            ]

                        ) }}"

                       class="btn btn-success btn-block">


                        <i class="fas fa-file-excel"></i>

                        Exportar Excel


                    </a>


                </div>





            </div>



        </form>



    </div>



</div>









<div class="card card-success">


    <div class="card-header">


        <h3 class="card-title">


            <i class="fas fa-file-excel"></i>


            Consolidado Mutirão Apoio


        </h3>


    </div>





<div class="card-body">



<div class="table-responsive">


<table class="table table-bordered table-striped table-sm">


<thead>


<tr>


<th>
Unidade
</th>


<th>
Mês
</th>


<th>
Dentista
</th>


<th>
Horas Mutirão
</th>


<th>
Escovação Supervisionada
</th>


<th>
Fluorterapia Gel
</th>


<th>
Triagens Dia B
</th>


<th>
Verniz Fluoretado
</th>


<th>
Alunos ART
</th>


<th>
Dentes ART
</th>


<th>
Selante
</th>


<th>
Cariostático
</th>


</tr>


</thead>






<tbody>



@forelse($dados as $item)



<tr>



<td>

{{ $item['unidade'] }}

</td>




<td>

{{ $item['mes'] }}

</td>




<td>

{{ $item['dentista'] }}

</td>




<td class="text-center">

{{ $item['horas_mutirao'] }}

</td>




<td class="text-center">

{{ $item['escovacao_supervisionada'] }}

</td>




<td class="text-center">

{{ $item['fluorterapia_gel'] }}

</td>




<td class="text-center">

{{ $item['triagens'] }}

</td>




<td class="text-center">

{{ $item['verniz'] }}

</td>




<td class="text-center">

{{ $item['alunos_art'] }}

</td>




<td class="text-center">

{{ $item['dentes_art'] }}

</td>




<td class="text-center">

{{ $item['selante'] }}

</td>




<td class="text-center">

{{ $item['cariostatico'] }}

</td>




</tr>



@empty



<tr>

<td colspan="12"
    class="text-center">


    Nenhum registro encontrado.


</td>

</tr>



@endforelse



</tbody>


</table>


</div>


</div>


</div>





@stop