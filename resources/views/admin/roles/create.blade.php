@extends('adminlte::page')

@section('content_header')
    <h1>Cadastrar Novo Cargo</h1>
@stop

@section('content')
    <div class="card">
        <form action="{{ route('roles.store') }}" method="POST">
            @csrf
            <div class="card-body">
                <div class="form-group">
                    <label for="name">Nome do Cargo:</label>
                    <input type="text" name="name" class="form-control" placeholder="Ex: Editor">
                </div>

                <label>Permissões Associadas:</label>
                <div class="row">
                    @foreach($permissions as $permission)
                        <div class="col-sm-3">
                            <div class="custom-control custom-checkbox">
                                <input class="custom-control-input" type="checkbox" name="permissions[]" id="p{{$permission->id}}" value="{{$permission->id}}">
                                <label for="p{{$permission->id}}" class="custom-control-label">{{ $permission->name }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
           

             <div class="card-footer d-flex justify-content-between">
                <!-- Cancelar (esquerda) -->
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">
                    <i class="fas fa-times"></i> Cancelar
                </a>
            
                <!-- Atualizar (direita) -->
                 
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Novo Registro
                </button>
             </div>
        </form>
    </div>
@stop