@extends('adminlte::page')

@section('title', 'Editar Status de Atendimento')

@section('content_header')
    <h1>Editar Status: {{ $status->nome }}</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card card-primary">
            <div class="card-header">
                <h3 class="card-title">Alterar Informações</h3>
            </div>

            <form action="{{ route('painelstatus.update', $status->id) }}" method="POST">
                @csrf
                @method('PUT') <div class="card-body">
                    <div class="form-group">
                        <label for="nome">Nome do Status</label>
                        <input type="text" name="nome" 
                               class="form-control @error('nome') is-invalid @enderror" 
                               id="nome" 
                               value="{{ old('nome', $status->nome) }}" 
                               placeholder="Ex: Em Atendimento" required>
                        
                        @error('nome')
                            <span class="invalid-feedback">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="cor">Cor (Identificação Visual)</label>
                        <input type="color" name="cor" 
                               class="form-control" 
                               id="cor" 
                               value="{{ old('cor', $status->cor) }}" 
                               style="height: 45px; width: 100px;" required>
                        <small class="text-muted">Clique no quadro para escolher a cor que aparecerá no painel.</small>
                    </div>
                </div>

                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Atualizar Status
                    </button>
                    <a href="{{ route('painelstatus.index') }}" class="btn btn-default">
                        Cancelar
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop