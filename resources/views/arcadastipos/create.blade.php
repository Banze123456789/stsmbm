@extends('adminlte::page')

@section('title', 'Nova Arcada')

@section('content_header')
    <h1>Nova Arcada</h1>
@stop

@section('content')
<div class="row">
    <div class="col-md-6">
        <div class="card card-primary">
            <form action="{{ route('arcadastipos.store') }}" method="POST">
                @csrf
                <div class="card-body">
                    @include('arcadastipos.form')
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn btn-primary">Salvar</button>
                    <a href="{{ route('arcadastipos.index') }}" class="btn btn-default">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
</div>
@stop