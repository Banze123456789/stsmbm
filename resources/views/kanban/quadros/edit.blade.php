@extends('adminlte::page')

@section('title', 'Editar quadro | Kanban')

@section('content_header')
    <h1><i class="fas fa-edit text-primary mr-2"></i>Editar quadro</h1>
    <small class="text-muted">{{ $quadro->nome }}</small>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-1"></i> {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Confira os campos informados:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-cog mr-1"></i> Configurações do quadro</h3>
        </div>
        <form method="POST" action="{{ route('kanban.quadros.update', $quadro) }}">
            @csrf
            @method('PUT')
            <div class="card-body">
                <div class="form-group">
                    <label for="nome">Nome do quadro <span class="text-danger">*</span></label>
                    <input type="text" name="nome" id="nome" class="form-control" maxlength="150" value="{{ old('nome', $quadro->nome) }}" required>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição</label>
                    <textarea name="descricao" id="descricao" rows="3" class="form-control">{{ old('descricao', $quadro->descricao) }}</textarea>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="cor">Cor de identificação</label>
                        <input type="color" name="cor" id="cor" class="form-control" value="{{ old('cor', $quadro->cor ?: '#3c8dbc') }}" style="height:38px;">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="ordem">Ordem</label>
                        <input type="number" name="ordem" id="ordem" min="0" class="form-control" value="{{ old('ordem', $quadro->ordem) }}">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="ativo">Situação</label>
                        <select name="ativo" id="ativo" class="form-control" required>
                            <option value="1" {{ (string) old('ativo', (int) $quadro->ativo) === '1' ? 'selected' : '' }}>Ativo</option>
                            <option value="0" {{ (string) old('ativo', (int) $quadro->ativo) === '0' ? 'selected' : '' }}>Inativo</option>
                        </select>
                    </div>
                </div>

                <div class="alert alert-light border mb-0">
                    <i class="fas fa-info-circle text-info mr-1"></i>
                    Equipe vinculada: <strong>{{ $quadro->equipe->nome ?? 'Institucional' }}</strong>.
                    A equipe não é alterada nesta tela.
                </div>
            </div>
            <div class="card-footer d-flex justify-content-between">
                <a href="{{ route('kanban.quadros.show', $quadro) }}" class="btn btn-default">
                    <i class="fas fa-arrow-left mr-1"></i> Voltar
                </a>
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save mr-1"></i> Salvar alterações
                </button>
            </div>
        </form>
    </div>
@stop
