@extends('adminlte::page')

@section('title','Editar Usuário')

@section('content_header')

<h1>Editar Permissão</h1>

@stop

@section('content')

<div class="card">

<form action="{{ route('passaplantao-usuarios.update',$registro->id) }}"
method="POST">

@csrf
@method('PUT')

<div class="card-body">

<div class="form-group">

<label>Usuário</label>

<select
name="usuarios_id"
class="form-control select2">

@foreach($usuarios as $usuario)

<option
value="{{ $usuario->id }}"
{{ $registro->usuarios_id==$usuario->id?'selected':'' }}>

{{ $usuario->nome }}

</option>

@endforeach

</select>

</div>

<div class="form-group">

<label>Status</label>

<select
name="ativo"
class="form-control">

<option value="1"
{{ $registro->ativo?'selected':'' }}>

Ativo

</option>

<option value="0"
{{ !$registro->ativo?'selected':'' }}>

Inativo

</option>

</select>

</div>

</div>

<div class="card-footer">

<button class="btn btn-success">

<i class="fas fa-save"></i>

Salvar

</button>

<a href="{{ route('passaplantao-usuarios.index') }}"
class="btn btn-secondary">

Cancelar

</a>

</div>

</form>

</div>

@stop

@section('js')

<script>

$('.select2').select2({
    width:'100%'
});

</script>

@stop