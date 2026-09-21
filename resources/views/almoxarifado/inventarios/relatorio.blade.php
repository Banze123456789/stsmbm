@extends('adminlte::page')

@section('title', 'Relatório de Inventários')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-chart-line text-primary"></i>

            Relatório de Inventários

        </h1>


        <small class="text-muted">

            Histórico de inventários realizados

        </small>

    </div>

</div>

@stop






@section('content')



<div class="card card-outline card-primary shadow-sm">



<div class="card-header">



<form method="GET"
      action="{{ route('almoxarifado.inventarios.relatorio') }}">



<div class="row">



<div class="col-md-3">


<label>

Status

</label>



<select name="status"
        class="form-control">



<option value="">

Todos

</option>




<option value="Aberto"
{{ request('status') == 'Aberto' ? 'selected' : '' }}>

Aberto

</option>




<option value="Em contagem"
{{ request('status') == 'Em contagem' ? 'selected' : '' }}>

Em contagem

</option>




<option value="Finalizado"
{{ request('status') == 'Finalizado' ? 'selected' : '' }}>

Finalizado

</option>




<option value="Cancelado"
{{ request('status') == 'Cancelado' ? 'selected' : '' }}>

Cancelado

</option>




</select>


</div>






<div class="col-md-3">


<label>

Data Inicial

</label>



<input type="date"

       name="data_inicio"

       class="form-control"

       value="{{ request('data_inicio') }}">



</div>







<div class="col-md-3">


<label>

Data Final

</label>



<input type="date"

       name="data_fim"

       class="form-control"

       value="{{ request('data_fim') }}">



</div>







<div class="col-md-3 d-flex align-items-end">


<button class="btn btn-primary btn-block">


<i class="fas fa-search"></i>

Filtrar


</button>



</div>





</div>




</form>



</div>
<div class="card-body">


<div class="table-responsive">



<table id="table-relatorio-inventarios"

       class="table table-striped table-bordered table-hover"

       style="width:100%">



<thead class="bg-primary">



<tr>



<th width="80">

Nº

</th>




<th>

Data

</th>




<th>

Responsável

</th>




<th class="text-center">

Itens

</th>




<th class="text-center">

Divergências

</th>




<th class="text-center">

Status

</th>




<th width="100">

Ação

</th>



</tr>



</thead>





<tbody>




@forelse($inventarios as $inventario)



<tr>



<td>

{{ $inventario->id }}

</td>






<td>

{{ optional($inventario->data_abertura)
    ->format('d/m/Y H:i') }}

</td>






<td>

{{ $inventario->usuario->name ?? '-' }}

</td>






<td class="text-center">

{{ $inventario->itens->count() }}

</td>






<td class="text-center">



@php

$divergencias = $inventario->itens

    ->where('diferenca','!=',0)

    ->count();

@endphp




@if($divergencias > 0)



<span class="badge badge-danger">

{{ $divergencias }}

</span>



@else



<span class="badge badge-success">

0

</span>



@endif



</td>







<td class="text-center">





@switch($inventario->status)





@case('Aberto')

<span class="badge badge-warning">

Aberto

</span>

@break






@case('Em contagem')

<span class="badge badge-info">

Em contagem

</span>

@break






@case('Finalizado')

<span class="badge badge-success">

Finalizado

</span>

@break






@case('Cancelado')

<span class="badge badge-danger">

Cancelado

</span>

@break






@default

<span class="badge badge-secondary">

{{ $inventario->status }}

</span>



@endswitch





</td>







<td class="text-center">



<a href="{{ route(
    'almoxarifado.inventarios.show',
    $inventario->id
) }}"

class="btn btn-info btn-sm"

title="Visualizar">



<i class="fas fa-eye"></i>



</a>



</td>





</tr>





@empty





<tr>



<td colspan="7"

class="text-center py-5">



<i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>




<h5>


Nenhum inventário encontrado.


</h5>



</td>



</tr>





@endforelse





</tbody>




</table>



</div>



</div>



</div>
@stop







@section('css')


<style>


.table td,
.table th{

    vertical-align: middle;

}



.dataTables_wrapper{

    width:100%;

}



.dataTables_filter{

    margin-bottom:10px;

}



.dataTables_length{

    margin-bottom:10px;

}



.dataTables_paginate{

    margin-top:10px;

}



table.dataTable tbody tr:hover{

    background-color:#f5f5f5;

}



.btn-sm{

    margin:2px;

}



</style>


@stop







@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(document).ready(function(){



    $('#table-relatorio-inventarios').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[


            [10,25,50,100,-1],


            [10,25,50,100,"Todos"]


        ],





        order:[


            [0,'desc']


        ],





        language:{



            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"



        }



    });



});








@if(session('success'))



Swal.fire({



    toast:true,



    position:'top-end',



    icon:'success',



    title:"{{ session('success') }}",



    showConfirmButton:false,



    timer:3000,



    timerProgressBar:true



});



@endif







@if(session('error'))



Swal.fire({



    icon:'error',



    title:'Erro',



    text:"{{ session('error') }}"



});



@endif





</script>



@stop


