@extends('adminlte::page')

@section('title', 'Editar Arcada')

@section('content_header')
    <h1>Editar Arcada</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-warning"> {{-- Cor amarela para edição --}}
            <div class="card-header">
                <h3 class="card-title">Alterar dados do registro</h3>
            </div>
            
            <form action="{{ route('arcadastipos.update', $arcada->id) }}" method="POST">
                @csrf
                @method('PUT') {{-- OBRIGATÓRIO para edição no Laravel --}}
                
                <div class="card-body">
                    @include('arcadastipos.form')
                </div>
                
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Atualizar</button>
                    <a href="{{ route('arcadastipos.index') }}" class="btn btn-default float-right">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop