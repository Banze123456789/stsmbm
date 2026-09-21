@extends('adminlte::page')

@section('title', 'Status de Atendimento')

@section('content_header')
    <h1>Status de Atendimento</h1>
@stop

@section('content')
<div class="card">
    <div class="card-header">
        <a href="{{ route('painelstatus.create') }}" class="btn btn-primary">Novo Status</a>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome</th>
                    <th>Cor</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                @foreach($status as $s)
                <tr>
                    <td>{{ $s->id }}</td>
                    <td>{{ $s->nome }}</td>
                    <td>
                        <span class="badge" style="background-color: {{ $s->cor }}; color: #fff;">
                            {{ $s->cor }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('painelstatus.edit', $s->id) }}" class="btn btn-xs btn-default text-primary mx-1 shadow" title="Editar">
                            <i class="fa fa-lg fa-fw fa-pen"></i>
                        </a>
                        <form action="{{ route('painelstatus.destroy', $s->id) }}" method="POST" style="display:inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-xs btn-default text-danger mx-1 shadow" title="Excluir">
                                <i class="fa fa-lg fa-fw fa-trash"></i>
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