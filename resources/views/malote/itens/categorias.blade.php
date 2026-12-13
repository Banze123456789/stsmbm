@extends('adminlte::page')

@section('title', 'Categorias de Itens')

@section('content_header')
    <h1 class="text-dark"><i class="fas fa-folder-open text-primary mr-2"></i>Categorias de Itens</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header"><strong>Nova categoria</strong></div>
    <div class="card-body">
        @if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
        @if($errors->any()) <div class="alert alert-danger">{{ $errors->first() }}</div> @endif
        <form method="POST" action="{{ route('malotes-envio.cta.itens.categorias.store') }}" class="form-inline">
            @csrf
            <label for="nome" class="mr-2">Nome da categoria</label>
            <input type="text" name="nome" id="nome" class="form-control mr-2" maxlength="150" required value="{{ old('nome') }}" placeholder="Ex.: Informática">
            <button class="btn btn-primary"><i class="fas fa-save mr-1"></i>Salvar categoria</button>
            <a href="{{ route('malotes-envio.cta.itens.index') }}" class="btn btn-secondary ml-2">Voltar aos itens</a>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Categorias cadastradas</strong></div>
    <div class="card-body table-responsive">
        <table class="table table-bordered table-hover table-sm">
            <thead class="thead-light"><tr><th>Categoria</th><th class="text-center">Quantidade de itens</th><th class="text-center">Situação</th><th class="text-center">Ação</th></tr></thead>
            <tbody>
            @forelse($categorias as $categoria)
                <tr>
                    <td>{{ $categoria->nome }}</td>
                    <td class="text-center">{{ $categoria->itens_count }}</td>
                    <td class="text-center"><span class="badge badge-{{ $categoria->ativo ? 'success' : 'secondary' }}">{{ $categoria->ativo ? 'Ativa' : 'Inativa' }}</span></td>
                    <td class="text-center">
                        <form method="POST" action="{{ route('malotes-envio.cta.itens.categorias.toggle', $categoria->id) }}">
                            @csrf @method('PATCH')
                            <button class="btn btn-sm btn-{{ $categoria->ativo ? 'secondary' : 'success' }}">{{ $categoria->ativo ? 'Inativar' : 'Ativar' }}</button>
                        </form>
                    </td>
                </tr> 
            @empty
                <tr><td colspan="4" class="text-center text-muted">Nenhuma categoria cadastrada.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@stop
