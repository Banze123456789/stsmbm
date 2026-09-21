@extends('adminlte::page')

@section('title', 'Detalhes Solicitação de Compra')



@section('content_header')


<div class="d-flex justify-content-between align-items-center">


    <div>


        <h1>


            <i class="fas fa-file-invoice-dollar text-primary"></i>


            Solicitação de Compra Nº {{ $solicitacao->id }}


        </h1>



        <small class="text-muted">


            Competência:

            {{ str_pad($solicitacao->mes,2,'0',STR_PAD_LEFT) }}/{{ $solicitacao->ano }}


        </small>


    </div>





    <a href="{{ route('almoxarifado.solicitacao-compra.lista') }}"
       class="btn btn-secondary">


        <i class="fas fa-arrow-left"></i>


        Voltar


    </a>



</div>


@stop







@section('content')





<div class="card card-outline card-primary shadow-sm">





<div class="card-header">





<div class="row">






<div class="col-md-3">


<strong>

Solicitante:

</strong>


<br>


{{ optional($solicitacao->usuario)->nome 
   ?? optional($solicitacao->usuario)->name 
   ?? '-' }}



</div>








<div class="col-md-3">


<strong>

Data criação:

</strong>


<br>


{{ optional($solicitacao->created_at)->format('d/m/Y H:i') }}



</div>








<div class="col-md-3">


<strong>

Status:

</strong>


<br>





@if($solicitacao->status == 'ABERTA')


<span class="badge badge-warning">

ABERTA

</span>





@elseif($solicitacao->status == 'APROVADA')


<span class="badge badge-success">

APROVADA

</span>





@elseif($solicitacao->status == 'REPROVADA')


<span class="badge badge-danger">

REPROVADA

</span>





@else


<span class="badge badge-secondary">

{{ $solicitacao->status }}

</span>



@endif



</div>








<div class="col-md-3">





@if($solicitacao->status == 'APROVADA')



<strong>

Aprovada por:

</strong>


<br>


{{ optional($solicitacao->aprovador)->nome
   ?? optional($solicitacao->aprovador)->name
   ?? '-' }}



<br>



<strong>

Data aprovação:

</strong>


<br>


{{ optional($solicitacao->aprovado_em)->format('d/m/Y H:i') }}




@endif







@if($solicitacao->status == 'REPROVADA')



<strong>

Reprovada por:

</strong>


<br>


{{ optional($solicitacao->reprovador)->nome
   ?? optional($solicitacao->reprovador)->name
   ?? '-' }}




<br>



<strong>

Data reprovação:

</strong>


<br>


{{ optional($solicitacao->reprovado_em)->format('d/m/Y H:i') }}




@endif





</div>





</div>










@if($solicitacao->status == 'ABERTA')



<hr>



<div class="text-right">





<form method="POST"

      action="{{ route(
          'almoxarifado.solicitacao-compra.aprovar',
          $solicitacao->id
      ) }}"

      style="display:inline">


@csrf

@method('PUT')



<button class="btn btn-success">


<i class="fas fa-check"></i>


Aprovar Solicitação


</button>



</form>








<button type="button"

        class="btn btn-danger"

        data-toggle="modal"

        data-target="#modalReprovar">



<i class="fas fa-times"></i>


Reprovar Solicitação



</button>






</div>



@endif











@if($solicitacao->status == 'REPROVADA')



<hr>




<div class="alert alert-danger">



<strong>

Motivo da reprovação:

</strong>



<br>




{{ $solicitacao->motivo_reprovacao ?? 'Não informado' }}



</div>




@endif





</div>
{{-- ANALISE DE CONSUMO --}}



<div class="card-body p-0">



<div class="table-responsive">



<table class="table table-striped table-hover mb-0">



<thead class="bg-primary text-white">



<tr>


<th>

Material

</th>


<th>

Marca

</th>


<th>

Modelo

</th>


<th class="text-center">

Unidade

</th>


<th class="text-center">

Centro Custo

</th>


<th class="text-center">

Qtd Histórico

</th>


<th class="text-center">

Qtd Solicitada

</th>


<th class="text-center">

%

</th>


<th class="text-center">

Situação

</th>


</tr>

</thead>


<tbody>



@forelse($solicitacao->itens as $item)



<tr

@if($item->origem == 'EXCLUIDO')

class="table-danger"

@endif

>



<td>


{{ $item->nome_snapshot 
    ?? optional($item->material)->nome
    ?? '-' }}



</td>





<td>


{{ $item->marca_snapshot 
    ?? optional($item->material)->marca
    ?? '-' }}



</td>





<td>


{{ $item->modelo_snapshot 
    ?? optional($item->material)->modelo
    ?? '-' }}



</td>





<td class="text-center">


{{ $item->unidade_snapshot ?? '-' }}



</td>





<td class="text-center">


{{ $item->centro_custo_snapshot ?? '-' }}



</td>





<td class="text-center">


{{ $item->quantidade_sugerida ?? 0 }}



</td>





<td class="text-center">


<strong>


{{ $item->quantidade_solicitada ?? 0 }}



</strong>


</td>





<td class="text-center">



<span class="badge badge-info">


{{ number_format(

    $item->percentual ?? 0,

    2,

    ',',

    '.'

) }} %



</span>



<br>



<small class="text-muted">


Consumo:

{{ $item->total_consumo_material ?? 0 }}



</small>



</td>








<td class="text-center">



@if($item->origem == 'MANUAL')


<span class="badge badge-success">


<i class="fas fa-plus"></i>


Manual


</span>






@elseif($item->origem == 'ALTERADO')



<span class="badge badge-warning">


<i class="fas fa-edit"></i>


Alterado


</span>







@elseif($item->origem == 'EXCLUIDO')



<span class="badge badge-danger">


<i class="fas fa-trash"></i>


Excluído


</span>







@else



<span class="badge badge-primary">


<i class="fas fa-robot"></i>


Automático


</span>



@endif



</td>





</tr>





@empty




<tr>


<td colspan="9"

    class="text-center py-5">



<i class="fas fa-box-open fa-3x text-secondary mb-3"></i>



<h5>

Nenhum item encontrado.

</h5>



</td>


</tr>




@endforelse





</tbody>



</table>



</div>



</div>



</div>
{{-- MAPA DE COMPRA --}}



<div class="card card-outline card-success shadow-sm mt-3">



<div class="card-header">


<h5>


<i class="fas fa-shopping-cart"></i>


Mapa de Compra


</h5>


</div>








<div class="card-body p-0">





<div class="table-responsive">






<table class="table table-striped table-hover mb-0">






<thead class="bg-success text-white">


<tr>



<th class="text-center">

Item

</th>



<th>

Material

</th>



<th>

Unidade

</th>



<th>

Centro Custo

</th>



<th class="text-center">

Qtd

</th>



<th class="text-center">

%

</th>



<th class="text-center">

Situação

</th>



<th class="text-center">

Valor Unit.

</th>



<th class="text-center">

Total

</th>



<th class="text-center">

Estoque

</th>



<th>

Observação

</th>



</tr>


</thead>








<tbody>





@php


$mapaCompra = $solicitacao->itens

    ->where(
        'origem',
        '!=',
        'EXCLUIDO'
    )

    ->groupBy(function($item){


        return

            $item->material_id

            .'_'

            .$item->unidade_snapshot

            .'_'

            .$item->centro_custo_snapshot;


    })

    ->map(function($grupo){



        $item = $grupo->first();




        $item->quantidade_total =

            $grupo->sum(

                'quantidade_solicitada'

            );





        $item->valor_total_calculado =

            ($item->valor_unitario ?? 0)

            *

            $item->quantidade_total;





        return $item;



    });



@endphp







@forelse($mapaCompra as $item)






<tr>






<td class="text-center">


{{ $loop->iteration }}


</td>









<td>


<strong>


{{ $item->nome_snapshot ?? '-' }}



</strong>


<br>


<small class="text-muted">


{{ $item->marca_snapshot ?? '' }}


{{ $item->modelo_snapshot ?? '' }}



</small>


</td>









<td>


{{ $item->unidade_snapshot ?? '-' }}



</td>









<td>


{{ $item->centro_custo_snapshot ?? '-' }}



</td>









<td class="text-center">


<strong>


{{ $item->quantidade_total }}



</strong>


</td>









<td class="text-center">



<span class="badge badge-info">


{{ number_format(

    $item->percentual ?? 0,

    2,

    ',',

    '.'

) }} %



</span>



</td>









<td class="text-center">



@if($item->origem == 'MANUAL')



<span class="badge badge-success">


<i class="fas fa-plus"></i>


Manual


</span>







@elseif($item->origem == 'ALTERADO')



<span class="badge badge-warning">


<i class="fas fa-edit"></i>


Alterado


</span>







@else



<span class="badge badge-primary">


<i class="fas fa-robot"></i>


Automático


</span>



@endif



</td>









<td class="text-center">



@if($item->valor_unitario)



R$

{{ number_format(

$item->valor_unitario,

2,

',',

'.'

) }}



@else


-


@endif



</td>









<td class="text-center">



@if($item->valor_total_calculado > 0)



R$

{{ number_format(

$item->valor_total_calculado,

2,

',',

'.'

) }}



@else


-


@endif



</td>









<td class="text-center">


{{ $item->em_estoque ?? 0 }}



</td>









<td>


{{ $item->observacao ?? '-' }}



</td>







</tr>






@empty



<tr>



<td colspan="11"

class="text-center py-4">



Nenhum item disponível para compra.



</td>



</tr>



@endforelse







</tbody>






</table>






</div>






</div>



</div>
{{-- MODAL REPROVAÇÃO --}}



<div class="modal fade"

     id="modalReprovar">



<div class="modal-dialog">



<div class="modal-content">






<form method="POST"

      action="{{ route(

          'almoxarifado.solicitacao-compra.reprovar',

          $solicitacao->id

      ) }}">



@csrf

@method('PUT')







<div class="modal-header bg-danger">



<h5 class="modal-title text-white">


Motivo da reprovação


</h5>





<button type="button"

        class="close"

        data-dismiss="modal">



<span class="text-white">

&times;

</span>



</button>



</div>








<div class="modal-body">



<label>


Informe o motivo:


</label>





<textarea

name="motivo_reprovacao"

class="form-control"

rows="4"

required></textarea>




</div>









<div class="modal-footer">





<button type="button"

        class="btn btn-secondary"

        data-dismiss="modal">


Cancelar


</button>








<button type="submit"

        class="btn btn-danger">



<i class="fas fa-times"></i>



Confirmar Reprovação



</button>






</div>







</form>







</div>






</div>





</div>









@stop







@section('css')


<style>


.table td,
.table th {

    vertical-align: middle;

}



.badge {

    font-size:90%;

}



.table-danger td {

    text-decoration: line-through;

}



</style>


@stop







@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>






@if(session('success'))



<script>


Swal.fire({


    toast:true,


    position:'top-end',


    icon:'success',


    title:"{{ session('success') }}",


    showConfirmButton:false,


    timer:3000,


    timerProgressBar:true


});



</script>



@endif








@if(session('error'))



<script>


Swal.fire({


    icon:'error',


    title:'Erro',


    text:"{{ session('error') }}"


});



</script>



@endif






@stop


