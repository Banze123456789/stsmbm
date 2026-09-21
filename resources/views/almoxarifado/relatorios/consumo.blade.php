@extends('adminlte::page')

@section('title', 'Relatório de Consumo')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-chart-bar text-primary"></i>

            Relatório de Consumo Mensal

        </h1>


        <small class="text-muted">

            Consumo de materiais por unidade destino

        </small>

    </div>



    <div>


        <a href="{{ route(
                'almoxarifado.relatorios.consumo.imprimir',
                request()->all()
            ) }}"
            target="_blank"
            class="btn btn-secondary">


            <i class="fas fa-print"></i>

            Imprimir


        </a>


    </div>


</div>


@stop








@section('content')



<div class="text-center mb-4">


    <h3>

        Pedido de Material de Informática

    </h3>



    <h5 class="text-muted">


        Período:

        @if(request('data_inicio') && request('data_fim'))


            {{ \Carbon\Carbon::parse(request('data_inicio'))->format('d/m/Y') }}

            até

            {{ \Carbon\Carbon::parse(request('data_fim'))->format('d/m/Y') }}


        @else


            {{ str_pad($mes,2,'0',STR_PAD_LEFT) }}/{{ $ano }}


        @endif


    </h5>


</div>







<div class="card card-outline card-primary shadow-sm">



<div class="card-header">



<form method="GET"
      action="{{ route('almoxarifado.relatorios.consumo') }}">





<div class="row">







{{-- DATA INICIAL --}}


<div class="col-md-3 mb-2">


<label>

Data Inicial

</label>


<input type="date"

       name="data_inicio"

       class="form-control"

       value="{{ request('data_inicio') }}">



</div>







{{-- DATA FINAL --}}


<div class="col-md-3 mb-2">


<label>

Data Final

</label>


<input type="date"

       name="data_fim"

       class="form-control"

       value="{{ request('data_fim') }}">



</div>








{{-- MÊS --}}


<div class="col-md-2 mb-2">


<label>

Mês

</label>



<select name="mes"

        class="form-control">





@for($i = 1; $i <= 12; $i++)



<option value="{{ $i }}"

{{ $mes == $i ? 'selected' : '' }}>



{{ str_pad($i,2,'0',STR_PAD_LEFT) }}



</option>



@endfor





</select>


</div>









{{-- ANO --}}


<div class="col-md-2 mb-2">


<label>

Ano

</label>



<select name="ano"

        class="form-control">





@foreach($anos as $anoLista)


<option value="{{ $anoLista }}"
{{ $ano == $anoLista ? 'selected' : '' }}>


{{ $anoLista }}


</option>


@endforeach





</select>


</div>








{{-- UNIDADE --}}


<div class="col-md-4 mb-2">


<label>

Unidade Destino

</label>




<select name="idunidade"

        class="form-control">





<option value="">

Todas as unidades

</option>






@foreach($unidades as $unidade)



<option

value="{{ $unidade->idunidade }}"


{{ $idunidade == $unidade->idunidade ? 'selected' : '' }}>



{{ $unidade->unidade }}



</option>



@endforeach





</select>



</div>








{{-- BOTÃO --}}


<div class="col-md-2 mb-2 d-flex align-items-end">



<button class="btn btn-primary btn-block">



<i class="fas fa-search"></i>


Filtrar



</button>



</div>






</div>





</form>



</div>



<div class="card-body p-0">


<div class="table-responsive">



<table class="table table-hover table-striped mb-0">



<thead class="bg-primary">



<tr>



<th width="60">

Item

</th>



<th width="100">

Data

</th>



<th>

Descrição

</th>



<th>

Grupo

</th>



<th class="text-center">

Quantidade

</th>



<th>

Unidade Destino

</th>



<th>

Centro Custo

</th>



</tr>



</thead>






<tbody>




@forelse($movimentacoes as $index => $mov)




<tr>




<td>

{{ $index + 1 }}

</td>





<td>


{{ $mov->created_at->format('d/m/Y') }}


</td>






<td>



{{ optional($mov->lote->material)->nome ?? '-' }}



</td>






<td>



{{ optional($mov->lote->material->tipo)->descricao ?? '-' }}



</td>







<td class="text-center">



{{ number_format(

    $mov->quantidade,

    0,

    ',',

    '.'

) }}



</td>







<td>



{{ optional($mov->unidade)->unidade ?? '-' }}



</td>







<td>



{{ optional($mov->unidade)->centro_custo ?? '-' }}



</td>






</tr>





@empty





<tr>



<td colspan="7"

    class="text-center py-5">





<i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>





<h5>



Nenhuma movimentação encontrada.



</h5>





</td>



</tr>





@endforelse






</tbody>





</table>




</div>



</div>





</div>
<div class="row mt-3">


    <div class="col-md-6">


        <div class="alert alert-info">


            <strong>

                Total de lançamentos:

            </strong>


            {{ $totalItens }}



        </div>


    </div>





    <div class="col-md-6">


        <div class="alert alert-success">


            <strong>

                Total de quantidade:

            </strong>



            {{ number_format(

                $totalQuantidade,

                0,

                ',',

                '.'

            ) }}



        </div>


    </div>



</div>






@stop






@section('js')


<script>


$(document).ready(function(){



    function controlarFiltros(){



        let dataInicio = $('input[name="data_inicio"]').val();

        let dataFim = $('input[name="data_fim"]').val();




        if(dataInicio && dataFim){



            $('select[name="mes"]')

                .prop('disabled', true);



            $('select[name="ano"]')

                .prop('disabled', true);



        }else{



            $('select[name="mes"]')

                .prop('disabled', false);



            $('select[name="ano"]')

                .prop('disabled', false);



        }



    }







    function limparDatas(){



        $('input[name="data_inicio"]').val('');

        $('input[name="data_fim"]').val('');



    }








    $('input[name="data_inicio"], input[name="data_fim"]')

        .on('change', function(){



            controlarFiltros();



        });










    $('select[name="mes"], select[name="ano"]')

        .on('change', function(){



            limparDatas();



            controlarFiltros();



        });







    controlarFiltros();



});



</script>


@stop

