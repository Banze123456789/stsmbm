@extends('adminlte::page')

@section('title', 'Novo Usuário')

@section('content_header')
    <h1>Novo Usuário do Passa Plantão</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Cadastro de Permissão</h3>
    </div>

    <form action="{{ route('passaplantao-usuarios.store') }}" method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Usuário</label>

                <select name="usuarios_id"
                        class="form-control select2"
                        required>

                    <option value="">Selecione...</option>

                    @foreach($usuarios as $usuario)

                        <option value="{{ $usuario->id }}"
                            {{ old('usuarios_id') == $usuario->id ? 'selected' : '' }}>

                            {{ $usuario->nome }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="ativo" class="form-control">

                    <option value="1"
                        {{ old('ativo',1)==1 ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo')==='0' ? 'selected' : '' }}>
                        Inativo
                    </option>

                </select>

            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Salvar
            </button>

            <a href="{{ route('passaplantao-usuarios.index') }}"
               class="btn btn-secondary">
                Cancelar
            </a>

        </div>

    </form>

</div>

@stop

@section('css')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function () {

    $('.select2').select2({
        width: '100%',
        placeholder: 'Selecione um usuário'
    });

});
</script>

@stop