@extends('adminlte::page')

@section('title', 'Contagem do Inventário')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-clipboard-check text-primary"></i>

            Contagem de Inventário

        </h1>

        <small class="text-muted">

            Inventário Nº {{ $inventario->id }}

        </small>

    </div>


    <a href="{{ route('almoxarifado.inventarios.index') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>


</div>

@stop





@section('content')



<form method="POST"
      action="{{ route(
          'almoxarifado.inventarios.contagem',
          $inventario->id
      ) }}">


@csrf

@method('PUT')



<div class="row">


<div class="col-md-12">


<div class="card card-outline card-primary shadow-sm">



<div class="card-header">


<div class="row">


<div class="col-md-4">

<strong>
Descrição:
</strong>

{{ $inventario->descricao ?? '-' }}

</div>



<div class="col-md-4">

<strong>
Responsável:
</strong>

{{ $inventario->usuario->name ?? '-' }}

</div>



<div class="col-md-4">

<strong>
Status:
</strong>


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


@endswitch


</div>


</div>


</div>





<div class="card-body p-0">


<div class="table-responsive">


<table class="table table-striped table-hover mb-0">


<thead class="bg-primary">


<tr>

<th width="60">
Item
</th>


<th>
Material
</th>


<th class="text-center">
Saldo Sistema
</th>


<th width="180"
class="text-center">
Quantidade Contada
</th>


<th class="text-center">
Diferença
</th>


<th width="250">
Observação
</th>


</tr>


</thead>



<tbody>



@forelse($inventario->itens as $index => $item)



<tr>


<td>

{{ $index + 1 }}

</td>



<td>

{{ $item->material->nome ?? '-' }}

</td>



<td class="text-center">

{{ $item->saldo_sistema }}

</td>



<td>


<input

type="number"

min="0"

name="itens[{{ $item->id }}][quantidade_contada]"

class="form-control text-center"

value="{{ $item->quantidade_contada }}"

{{ $inventario->status == 'Finalizado' ? 'disabled' : '' }}>


</td>




<td class="text-center">


@if($item->diferenca > 0)

<span class="badge badge-success">

+{{ $item->diferenca }}

</span>


@elseif($item->diferenca < 0)

<span class="badge badge-danger">

{{ $item->diferenca }}

</span>


@else

<span class="badge badge-secondary">

0

</span>


@endif


</td>




<td>


<input

type="text"

name="itens[{{ $item->id }}][observacao]"

class="form-control"

value="{{ $item->observacao }}"

{{ $inventario->status == 'Finalizado' ? 'disabled' : '' }}>


</td>



</tr>



@empty


<tr>

<td colspan="6"
class="text-center py-5">

<i class="fas fa-box-open fa-3x text-secondary mb-3"></i>

<h5>
Nenhum item gerado para inventário.
</h5>

</td>

</tr>


@endforelse



</tbody>


</table>


</div>


</div>





<div class="card-footer">


@if($inventario->status != 'Finalizado')


<button
class="btn btn-success">


<i class="fas fa-save"></i>

Salvar Contagem


</button>




<button
type="button"
class="btn btn-danger"
data-toggle="modal"
data-target="#modalFinalizar">


<i class="fas fa-check-circle"></i>

Finalizar Inventário


</button>


@endif




<a href="{{ route(
    'almoxarifado.inventarios.index'
) }}"
class="btn btn-secondary">


<i class="fas fa-arrow-left"></i>

Voltar


</a>


</div>




</div>


</div>


</div>



</form>






@if($inventario->status != 'Finalizado')


<div class="modal fade"
id="modalFinalizar">


<div class="modal-dialog">


<div class="modal-content">



<div class="modal-header bg-danger">


<h5 class="modal-title">

<i class="fas fa-exclamation-triangle"></i>

Finalizar Inventário

</h5>


<button type="button"
class="close"
data-dismiss="modal">

&times;

</button>


</div>



<div class="modal-body">


<p>

Ao finalizar o inventário, as diferenças encontradas serão aplicadas no estoque.

</p>


<p class="text-danger">

Esta operação não poderá ser desfeita.

</p>


</div>




<div class="modal-footer">


<button
type="button"
class="btn btn-secondary"
data-dismiss="modal">

Cancelar

</button>




<form method="POST"
action="{{ route(
    'almoxarifado.inventarios.finalizar',
    $inventario->id
) }}">


@csrf

@method('PUT')


<button class="btn btn-danger">


<i class="fas fa-check"></i>

Confirmar Finalização


</button>


</form>


</div>


</div>


</div>


</div>


@endif







{{-- HISTÓRICO DO INVENTÁRIO --}}


<div class="card card-outline card-secondary shadow-sm mt-3">


<div class="card-header">


<h5 class="mb-0">

<i class="fas fa-history"></i>

Histórico do Inventário

</h5>


</div>




<div class="card-body p-0">


<div class="table-responsive">


<table class="table table-striped table-hover mb-0">


<thead class="bg-secondary">


<tr>

<th width="170">
Data/Hora
</th>

<th width="200">
Usuário
</th>

<th width="150">
Ação
</th>

<th>
Descrição
</th>


</tr>


</thead>



<tbody>



@forelse($inventario->historicos as $historico)



<tr>


<td>

{{ $historico->created_at->format('d/m/Y H:i') }}

</td>



<td>

{{ $historico->usuario->name ?? '-' }}

</td>



<td>


@switch($historico->acao)


@case('ABERTO')

<span class="badge badge-primary">
ABERTO
</span>

@break



@case('CONTAGEM')

<span class="badge badge-info">
CONTAGEM
</span>

@break



@case('FINALIZADO')

<span class="badge badge-success">
FINALIZADO
</span>

@break



@case('AJUSTE')

<span class="badge badge-warning">
AJUSTE
</span>

@break



@default

<span class="badge badge-secondary">

{{ $historico->acao }}

</span>


@endswitch


</td>



<td>

{{ $historico->descricao ?? '-' }}

</td>



</tr>



@empty


<tr>

<td colspan="4"
class="text-center py-4">


<i class="fas fa-history fa-2x text-secondary mb-2"></i>

<br>

Nenhum histórico registrado.


</td>


</tr>


@endforelse



</tbody>


</table>


</div>


</div>


</div>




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

timer:3000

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