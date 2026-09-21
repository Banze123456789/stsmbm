@extends('adminlte::page')

@section('title', 'Adicionar Permissão')


@section('content_header')

<h1>
    Adicionar Analista
</h1>

@stop



@section('content')


<div class="card">


<div class="card-body">


<form method="POST"
      action="{{ route('permissoes.store') }}">

@csrf



<div class="form-group">

<label>
Analista
</label>


<select name="usuarios_id"
        class="form-control"
        required>


<option value="">
Selecione
</option>


@foreach($usuarios as $usuario)

<option value="{{ $usuario->id }}">

{{ $usuario->nome }}

</option>

@endforeach


</select>


</div>



<button class="btn btn-success">

<i class="fas fa-save"></i>

Salvar

</button>



<a href="{{ route('permissoes.index') }}"
   class="btn btn-secondary">

Voltar

</a>


</form>


</div>


</div>


@stop