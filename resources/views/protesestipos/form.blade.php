@extends('adminlte::page')

@section('title', isset($tipo) ? 'Editar Tipo' : 'Novo Tipo')

@section('content_header')
    <h1>{{ isset($tipo) ? 'Editar Tipo de Prótese' : 'Novo Tipo de Prótese' }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <form action="{{ isset($tipo) ? route('protesestipos.update', $tipo->id_protese_tipo) : route('protesestipos.store') }}" method="POST">
                @csrf
                @if(isset($tipo)) @method('PUT') @endif

                <div class="card-body">
                    <div class="form-group">
                        <label for="codigo">Código</label>
                        <input type="text" name="codigo" class="form-control" value="{{ $tipo->codigo ?? old('codigo') }}" required>
                    </div>

                    <div class="form-group">
                        <label for="descricao">Descrição</label>
                        <input type="text" name="descricao" class="form-control" value="{{ $tipo->descricao ?? old('descricao') }}" required>
                    </div>

                    <div class="form-group">
                        <div class="custom-control custom-switch">
                            <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" {{ (isset($tipo) && $tipo->ativo) || !isset($tipo) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="ativo">Registro Ativo</label>
                        </div>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-success">Salvar</button>
                    <a href="{{ route('protesestipos.index') }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop