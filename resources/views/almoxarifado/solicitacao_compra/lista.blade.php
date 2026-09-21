@extends('adminlte::page')

@section('title', 'Solicitações de Compra')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-shopping-cart text-primary"></i>

            Solicitações de Compra

        </h1>


        <small class="text-muted">

            Solicitações geradas pelo almoxarifado

        </small>

    </div>



    <a href="{{ route('almoxarifado.solicitacao-compra.index') }}"
       class="btn btn-success">

        <i class="fas fa-plus"></i>

        Nova Solicitação

    </a>



</div>

@stop








@section('content')



<div class="card card-outline card-primary shadow-sm">



<div class="card-body">



<div class="table-responsive">



<table id="table-solicitacoes-compra"

       class="table table-striped table-bordered table-hover"

       style="width:100%">



<thead class="bg-primary">



<tr>


<th width="100">

Número

</th>



<th>

Competência

</th>



<th>

Solicitante

</th>



<th>

Data

</th>



<th class="text-center">

Itens

</th>



<th class="text-center">

Status

</th>



<th width="120"

class="text-center">

Ação

</th>



</tr>



</thead>





<tbody>



@forelse($solicitacoes as $solicitacao)


<tr>


<td>

<strong>

#{{ $solicitacao->id }}

</strong>

</td>
<td>


{{ str_pad($solicitacao->mes,2,'0',STR_PAD_LEFT) }}/{{ $solicitacao->ano }}


</td>







<td>


{{ $solicitacao->usuario->name ?? '-' }}


</td>







<td>


{{ optional($solicitacao->created_at)->format('d/m/Y H:i') }}


</td>







<td class="text-center">


<span class="badge badge-info">


{{ $solicitacao->itens->count() }}


</span>


</td>







<td class="text-center">



@switch($solicitacao->status)



@case('ABERTA')


<span class="badge badge-warning">


ABERTA


</span>


@break





@case('APROVADA')


<span class="badge badge-success">


APROVADA


</span>


@break





@case('REPROVADA')


<span class="badge badge-danger">


REPROVADA


</span>


@break





@case('PENDENTE')


<span class="badge badge-warning">


PENDENTE


</span>


@break





@default


<span class="badge badge-secondary">


{{ $solicitacao->status }}


</span>



@endswitch



</td>







<td class="text-center">





<a href="{{ route(
    'almoxarifado.solicitacao-compra.show',
    $solicitacao->id
) }}"

class="btn btn-info btn-sm"

title="Visualizar">



<i class="fas fa-eye"></i>



</a>









@if($solicitacao->status == 'APROVADA')




<a href="{{ route(
    'almoxarifado.solicitacao-compra.excel',
    $solicitacao->id
) }}"

class="btn btn-success btn-sm"

title="Gerar Excel">



<i class="fas fa-file-excel"></i>



</a>




@endif





</td>





</tr>





@empty





<tr>



<td colspan="7"

class="text-center py-5">



<i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>



<h5>


Nenhuma solicitação de compra encontrada.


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



    $('#table-solicitacoes-compra').DataTable({



        autoWidth:false,



        scrollX:true,



        pageLength:25,



        lengthMenu:[


            [10,25,50,100,-1],


            [10,25,50,100,"Todos"]


        ],



        paging:true,


        searching:true,


        info:true,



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
