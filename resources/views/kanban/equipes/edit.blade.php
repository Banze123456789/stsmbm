@extends('adminlte::page')

@section('title', 'Editar equipe')

@section('content_header')
    <h1><i class="fas fa-edit text-primary"></i> Editar equipe</h1>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os campos:</strong>
            <ul class="mb-0">@foreach($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <form method="POST" action="{{ route('kanban.equipes.update', $equipe) }}">
            @csrf
            @method('PUT')
            <div class="card-header"><h3 class="card-title">Dados da equipe</h3></div>
            <div class="card-body">
                <div class="form-group">
                    <label for="nome">Nome da equipe <span class="text-danger">*</span></label>
                    <input id="nome" name="nome" type="text" maxlength="150" required
                           class="form-control @error('nome') is-invalid @enderror"
                           value="{{ old('nome', $equipe->nome) }}">
                    @error('nome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea id="descricao" name="descricao" rows="3"
                              class="form-control @error('descricao') is-invalid @enderror">{{ old('descricao', $equipe->descricao) }}</textarea>
                    @error('descricao')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-group">
                    <label for="ativo">Situação</label>
                    <select id="ativo" name="ativo" class="form-control" required>
                        <option value="1" {{ (string) old('ativo', (int) $equipe->ativo) === '1' ? 'selected' : '' }}>Ativa</option>
                        <option value="0" {{ (string) old('ativo', (int) $equipe->ativo) === '0' ? 'selected' : '' }}>Inativa</option>
                    </select>
                </div>
            </div>
            <div class="card-footer">
                <button type="submit" class="btn btn-success"><i class="fas fa-save"></i> Salvar alterações</button>
                <a href="{{ route('kanban.equipes.show', $equipe) }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Voltar</a>
            </div>
        </form>
    </div>
@stop
