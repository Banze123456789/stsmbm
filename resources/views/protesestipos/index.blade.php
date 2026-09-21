@extends('adminlte::page')

@section('title', 'Tipos de Prótese')

@section('content_header')
    <h1>Tipos de Prótese</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Listagem</h3>
        <div class="card-tools">
            <a href="{{ route('protesestipos.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Novo Tipo
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th>Cód.</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($tipos as $tipo)
                <tr>
                    
                    <td>{{ $tipo->descricao }}</td>
                    <td>{{ $tipo->codigo }}</td>
                    
                    <td>
                        <span class="badge {{ $tipo->ativo ? 'badge-success' : 'badge-danger' }}">
                            {{ $tipo->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('protesestipos.edit', $tipo->id_protese_tipo) }}" class="btn btn-info btn-sm">
                            <i class="fas fa-pencil-alt"></i>
                        </a>
                        <form action="{{ route('protesestipos.destroy', $tipo->id_protese_tipo) }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Confirmar exclusão?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@stop