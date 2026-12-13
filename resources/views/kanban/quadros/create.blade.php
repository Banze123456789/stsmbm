@extends('adminlte::page')

@section('title', 'Novo quadro | Kanban')

@section('content_header')
    <h1><i class="fas fa-plus-circle text-primary mr-2"></i>Novo quadro</h1>
    <small class="text-muted">Cadastre um quadro para organizar as atividades.</small>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Confira os campos informados:</strong>
            <ul class="mb-0 mt-2">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <form method="POST" action="{{ route('kanban.quadros.store') }}">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="nome">Nome do quadro <span class="text-danger">*</span></label>
                    <input type="text" name="nome" id="nome" class="form-control" maxlength="150" value="{{ old('nome') }}" required>
                </div>
                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao" rows="3" class="form-control">{{ old('descricao') }}</textarea>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="equipe_id">Equipe</label>
                        <select name="equipe_id" id="equipe_id" class="form-control">
                            <option value="">Quadro institucional</option>
                            @foreach($equipes as $equipe)
                                <option value="{{ $equipe->id }}" {{ (string) old('equipe_id') === (string) $equipe->id ? 'selected' : '' }}>{{ $equipe->nome }}</option>
                            @endforeach
                        </select>
                        <small class="form-text text-muted">A equipe identifica a área responsável, mas não concede acesso automático aos seus integrantes.</small>
                    </div>
                    <div class="form-group col-md-3">
                        <label for="cor">Cor de identificação</label>
                        <input type="color" name="cor" id="cor" class="form-control" value="{{ old('cor', '#3c8dbc') }}" style="height:38px;">
                    </div>
                    <div class="form-group col-md-3">
                        <label for="ordem">Ordem</label>
                        <input type="number" name="ordem" id="ordem" min="0" class="form-control" value="{{ old('ordem', 0) }}">
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('kanban.quadros.index') }}" class="btn btn-default"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
                <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Salvar quadro</button>
            </div>
        </form>
    </div>
@stop
