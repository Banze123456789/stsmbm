@extends('adminlte::page')

@section('title', 'Detalhes do Atendimento')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <h1>
        <i class="fas fa-history"></i>
        Detalhes do Atendimento
    </h1>


    <div>


        <a href="{{ route('atendimentos.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>


    </div>


</div>

@stop





@section('content')


<div class="container-fluid">


<div class="row">



<div class="col-md-4">


<div class="card">


<div class="card-header">

Equipamento

</div>



<div class="card-body text-center">



@if($atendimento->equipamento?->foto)


<img src="{{ asset('storage/'.$atendimento->equipamento->foto) }}"
     class="img-thumbnail mb-3"
     style="max-height:220px;">


@endif





<h5>

{{ $atendimento->equipamento->descricao ?? '-' }}

</h5>





@if($atendimento->patrimonio)


<p>

<strong>
Patrimônio:
</strong>

{{ $atendimento->patrimonio }}

</p>


@endif






@if($atendimento->numero_serie)


<p>

<strong>
Número Série:
</strong>

{{ $atendimento->numero_serie }}

</p>


@endif





<p>

<strong>
Marca:
</strong>

{{ $atendimento->equipamento->marca ?? '-' }}

</p>





<p>

<strong>
Modelo:
</strong>

{{ $atendimento->equipamento->modelo ?? '-' }}

</p>




</div>



</div>


</div>









<div class="col-md-8">



<div class="card">



<div class="card-header">

Dados do Atendimento

</div>





<div class="card-body">



<div class="row">


<div class="col-md-6">


<strong>

Unidade Origem:

</strong>


<br>


{{ $atendimento->unidadeOrigem->unidade ?? '-' }}


</div>





<div class="col-md-6">


<strong>

Analista responsável:

</strong>


<br>


{{ $atendimento->usuario->nome ?? '-' }}



</div>


</div>






<hr>






<strong>

Problema informado:

</strong>


<p>

{{ $atendimento->problema }}

</p>








<strong>

Observação:

</strong>


<p>

{{ $atendimento->observacao ?? '-' }}

</p>





</div>



</div>







</div>


</div>
{{-- HISTÓRICO DE MOVIMENTAÇÕES --}}

<div class="card mt-3">


<div class="card-header">

<h3 class="card-title">

<i class="fas fa-history"></i>

Histórico de Movimentações

</h3>

</div>





<div class="card-body">


<div class="timeline">





@forelse($atendimento->movimentacoes as $mov)




<div>



<i class="fas fa-circle"
style="
background-color: {{ $mov->status->cor ?? '#6c757d' }};
color: {{ $mov->status->cor ?? '#6c757d' }};
">
</i>







<div class="timeline-item">





<span class="time">


<i class="fas fa-clock"></i>


{{ $mov->data_movimentacao->format('d/m/Y H:i') }}



</span>








<h3 class="timeline-header">


<span class="badge"

style="
background-color: {{ $mov->status->cor ?? '#6c757d' }};
color:white;
">


{{ $mov->status->descricao ?? '-' }}


</span>


</h3>









<div class="timeline-body">





<div class="row">



<div class="col-md-4">


<strong>

Responsável:

</strong>


<br>


{{ $mov->usuario->nome ?? '-' }}


</div>







<div class="col-md-4">


<strong>

Empresa:

</strong>


<br>



@if($mov->empresa)


{{ $mov->empresa->nome_fantasia ?? $mov->empresa->razao_social }}


@else

-

@endif



</div>








<div class="col-md-4">


<strong>

Data:

</strong>


<br>


{{ $mov->data_movimentacao->format('d/m/Y H:i') }}


</div>




</div>









@if($mov->observacao)


<hr>


<strong>

Observação:

</strong>


<p>

{{ $mov->observacao }}

</p>


@endif







@if($mov->foto)


<hr>


<strong>

Foto da movimentação:

</strong>


<br>


<img src="{{ asset('storage/'.$mov->foto) }}"
     class="img-thumbnail mt-2"
     style="
     max-width:220px;
     max-height:220px;
     object-fit:cover;
     ">


@endif







</div>






</div>






</div>






@empty


<p class="text-muted">

Nenhuma movimentação registrada.

</p>



@endforelse






</div>


</div>


</div>










@if($atendimento->fotos && $atendimento->fotos->count())







<div class="card">



<div class="card-header">

Fotos do recebimento

</div>








<div class="card-body">



<div class="row">







@foreach($atendimento->fotos as $foto)







<div class="col-md-3 mb-3">





<img src="{{ asset('storage/'.$foto->arquivo) }}"
     class="img-thumbnail"
     style="height:180px;width:100%;object-fit:cover;">






</div>







@endforeach






</div>






</div>






</div>






@endif








</div>


@stop