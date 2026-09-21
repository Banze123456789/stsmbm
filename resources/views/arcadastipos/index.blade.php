@extends('adminlte::page')

@section('title', 'Tipos de Arcadas')

@section('content_header')
    <h1>Tipos de Arcadas</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Listagem de Registros</h3>
        <div class="card-tools">
            <a href="{{ route('arcadastipos.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus"></i> Nova Arcada
            </a>
        </div>
    </div>
    <div class="card-body p-0">
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>Descrição</th>
                    <th>Quantidade</th>
                    <th>Status</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($arcadas as $arcada)
                <tr>
                    <td>{{ $arcada->descricao }}</td>
                    <td>{{ $arcada->quantidade }}</td>
                    <td>
                        <span class="badge badge-{{ $arcada->ativo ? 'success' : 'danger' }}">
                            {{ $arcada->ativo ? 'Ativo' : 'Inativo' }}
                        </span>
                    </td>
                    <td>
                        <form action="{{ route('arcadastipos.destroy', $arcada->id_protese_arcada) }}" method="POST">
                            <a href="{{ route('arcadastipos.edit', $arcada->id_protese_arcada) }}" class="btn btn-info btn-xs">
                                <i class="fas fa-edit"></i> Editar
                            </a>
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-xs" onclick="return confirm('Excluir este registro?')">
                                <i class="fas fa-trash"></i> Excluir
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