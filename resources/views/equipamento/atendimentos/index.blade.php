@extends('adminlte::page')

@section('title', 'Atendimentos de Equipamentos')


@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <h1 class="mb-3 mb-md-0">
        <i class="fas fa-tools"></i>
        Controle de Equipamentos
    </h1>


    <a href="{{ route('atendimentos.create') }}"
       class="btn btn-primary btn-novo">

        <i class="fas fa-plus"></i>

        Novo Atendimento

    </a>


</div>

@stop



@section('content')


<div class="card card-primary">


<div class="card-header">

<h3 class="card-title">

<i class="fas fa-list"></i>

Atendimentos

</h3>


</div>



<div class="card-body">



@if(session('success'))

<script>

Swal.fire({

icon:'success',

title:'Sucesso',

text:"{{ session('success') }}"

});

</script>


@endif




<div class="table-responsive">


<table id="tabelaAtendimentos"
       class="table table-striped table-hover table-bordered nowrap"
       width="100%">



<thead>

<tr>

<th>Foto</th>

<th>Equipamento</th>

<th>Origem</th>

<th>Problema</th>

<th>Status</th>

<th>Entrada</th>

<th>Analista</th>

<th>Ações</th>


</tr>

</thead>



<tbody>


@foreach($atendimentos as $atendimento)



<tr>


<td class="text-center">


@if($atendimento->equipamento?->foto)


<img src="{{ asset('storage/'.$atendimento->equipamento->foto) }}"
     class="img-thumbnail foto-equipamento"
     onclick="visualizarFoto('{{ asset('storage/'.$atendimento->equipamento->foto) }}')">


@else


<i class="fas fa-image fa-2x text-muted"></i>


@endif



</td>




<td>


<strong>

{{ $atendimento->equipamento->descricao ?? 'Equipamento removido' }}

</strong>



@if($atendimento->patrimonio)

<br>

<small>

<strong>
Patrimônio:
</strong>

{{ $atendimento->patrimonio }}

</small>

@endif



@if($atendimento->numero_serie)

<br>

<small>

<strong>
Série:
</strong>

{{ $atendimento->numero_serie }}

</small>

@endif




@if($atendimento->equipamento)


<br>

<small>

<strong>
Marca:
</strong>

{{ $atendimento->equipamento->marca ?? '-' }}

</small>



<br>


<small>

<strong>
Modelo:
</strong>

{{ $atendimento->equipamento->modelo ?? '-' }}

</small>



@endif



</td>





<td>

{{ $atendimento->unidadeOrigem->unidade ?? '-' }}

</td>





<td>

{{ Str::limit($atendimento->problema,60) }}

</td>





<td>


@if($atendimento->ultimaMovimentacao)


<span class="badge"
style="background:{{ $atendimento->ultimaMovimentacao->status->cor ?? '#6c757d' }};
color:white;">


{{ $atendimento->ultimaMovimentacao->status->descricao ?? '-' }}


</span>



@else


<span class="badge badge-secondary">

Sem status

</span>



@endif



</td>






<td>

{{ \Carbon\Carbon::parse($atendimento->data_entrada)->format('d/m/Y H:i') }}

</td>






<td>

{{ $atendimento->usuario->nome ?? '-' }}

</td>






<td class="text-center">


<div class="btn-group">


<a href="{{ route('atendimentos.show',$atendimento->id) }}"
class="btn btn-info btn-sm"
title="Visualizar">


<i class="fas fa-eye"></i>


</a>




<a href="{{ route('atendimentos.movimentar',$atendimento->id) }}"
class="btn btn-success btn-sm"
title="Movimentar">


<i class="fas fa-exchange-alt"></i>


</a>



</div>



</td>





</tr>



@endforeach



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

vertical-align:middle;

}



.foto-equipamento{

width:65px;
height:65px;
object-fit:cover;
cursor:pointer;

}




@media(max-width:768px){



h1{

font-size:22px;

}



.btn-novo{

width:100%;

}



.card-header{

text-align:center;

}



.dataTables_filter,
.dataTables_length{

text-align:left!important;

}



.btn-group{

display:flex;

justify-content:center;

}



}




@media(max-width:576px){



.foto-equipamento{

width:50px;
height:50px;

}



.badge{

font-size:11px;

}



}



</style>


@stop






@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>


$(function(){



$('#tabelaAtendimentos').DataTable({


responsive:true,


autoWidth:false,


pageLength:25,


order:[[5,'desc']],



language:{


url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"


}



});



});





function visualizarFoto(url){


Swal.fire({


imageUrl:url,


imageAlt:'Foto do equipamento',


showCloseButton:true,


showConfirmButton:false,


width:700



});


}



</script>



@stop