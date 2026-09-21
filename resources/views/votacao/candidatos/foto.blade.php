@extends('adminlte::page')

@section('title', 'Foto do Candidato')

@section('content')

<div class="card">

    <div class="card-header">
        <h3>Foto do candidato: {{ $candidato->usuario->nome }}</h3>
    </div>

    <div class="card-body">

        @if(!empty($candidato->foto))
            <div class="mb-3 text-center">
                <img src="{{ asset('storage/'.$candidato->foto) }}"
                     width="150"
                     class="img-circle">
            </div>
        @endif

        <form method="POST"
              action="{{ route('candidatosfoto.update', $candidato->id) }}"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Selecionar nova foto</label>
                <input type="file" name="foto" class="form-control" required>
            </div>

            <button class="btn btn-success">
                Salvar Foto
            </button>

        </form>

    </div>

</div>

@stop