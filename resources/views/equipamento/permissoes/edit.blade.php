@extends('adminlte::page')

@section('title', 'Editar Permissão')


@section('content_header')

<div class="d-flex justify-content-between align-items-center">


<h1>

    <i class="fas fa-user-lock"></i>

    Editar Permissão de Analista

</h1>



<a href="{{ route('equipamento.permissoes.index') }}"
   class="btn btn-secondary">


    <i class="fas fa-arrow-left"></i>

    Voltar


</a>



</div>

@stop







@section('content')



<div class="card">



<div class="card-body">





@if($errors->any())


<div class="alert alert-danger">


<strong>
Verifique os campos abaixo:
</strong>


<ul class="mb-0">


@foreach($errors->all() as $erro)


<li>

{{ $erro }}

</li>


@endforeach


</ul>


</div>


@endif







<form method="POST"
      action="{{ route('equipamento.permissoes.update',$permissao->id) }}">


@csrf

@method('PUT')







<div class="form-group">


<label>

Analista

</label>



<input type="text"
       class="form-control"
       value="{{ $permissao->usuario->nome ?? '-' }}"
       readonly>



</div>









<div class="form-group">


<label>

Status

</label>




<select name="ativo"
        class="form-control">





<option value="1"

{{ $permissao->ativo ? 'selected' : '' }}

>

Ativo

</option>






<option value="0"

{{ !$permissao->ativo ? 'selected' : '' }}

>

Inativo

</option>





</select>



</div>








<button type="submit"
        class="btn btn-success">


<i class="fas fa-save"></i>


Salvar Alterações


</button>







<a href="{{ route('equipamento.permissoes.index') }}"
   class="btn btn-secondary">


<i class="fas fa-times"></i>


Cancelar


</a>





</form>



</div>



</div>



@stop