@extends('adminlte::page')

@section('title', $item->exists ? 'Editar Item' : 'Novo Item')

@section('content_header')
    <h1 class="text-dark"><i class="fas fa-tag text-primary mr-2"></i>{{ $item->exists ? 'Editar Item' : 'Novo Item' }}</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul></div>
        @endif

        <form method="POST" action="{{ $item->exists ? route('malotes-envio.cta.itens.update', $item->id) : route('malotes-envio.cta.itens.store') }}">
            @csrf
            @if($item->exists) @method('PUT') @endif
 
            <div class="form-group">
                <label for="categoria_id">Categoria</label>
                <select name="categoria_id" id="categoria_id" class="form-control" required>
                    <option value="">Selecione</option>
                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}" {{ (string)old('categoria_id', $item->categoria_id) === (string)$categoria->id ? 'selected' : '' }}>{{ $categoria->nome }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="descricao">Descrição</label>
                <input type="text" name="descricao" id="descricao" class="form-control" maxlength="255" required value="{{ old('descricao', $item->descricao) }}">
            </div>

            <div class="form-group">
                <label for="tipo">Inserir como</label>
                <select name="tipo" id="tipo" class="form-control" required>
                    <option value="">Selecione</option>
                    @foreach($tipos as $tipo)
                        <option value="{{ $tipo }}" {{ old('tipo', $item->tipo) === $tipo ? 'selected' : '' }}>{{ $tipo }}</option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="observacao">Observação</label>
                <textarea name="observacao" id="observacao" rows="4" maxlength="5000" class="form-control">{{ old('observacao', $item->observacao) }}</textarea>
            </div>

            <div class="form-group">
                <div class="custom-control custom-checkbox">
                    <input type="checkbox" name="ativo" value="1" id="ativo" class="custom-control-input" {{ old('ativo', $item->exists ? $item->ativo : true) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="ativo">Item ativo</label>
                </div>
            </div>

            <button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Salvar</button>
            <a href="{{ route('malotes-envio.cta.itens.index') }}" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>
@stop
