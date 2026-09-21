@extends('adminlte::page')

@section('title', 'Novo Status')

@section('content')
<div class="card card-primary">
    <div class="card-header border-0">
        <h3 class="card-title">Cadastrar Status</h3>
    </div>
    <form action="{{ route('painelstatus.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="form-group">
                <label for="nome">Nome do Status</label>
                <input type="text" name="nome" class="form-control" placeholder="Ex: Em Aberto" required>
            </div>
            <div class="form-group">
                <label for="cor">Cor (Identificação Visual)</label>
                <input type="color" name="cor"
                       class="form-control"
                       style="height: 45px; width: 100px;" required>
                        <small class="text-muted">Clique no quadro para escolher a cor que aparecerá no painel.</small>
            </div>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-success">Salvar</button>
            <a href="{{ route('painelstatus.index') }}" class="btn btn-default">Cancelar</a>
        </div>
    </form>
</div>
@stop