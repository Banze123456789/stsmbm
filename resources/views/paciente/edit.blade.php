@extends('adminlte::page')

@section('title', 'Atualizar Paciente')

@section('content_header')
<h1>ATUALIZAR PACIENTE</h1>
@stop

@section('content')

<div class="card">

    <div class="card-body">

        <form action="{{ route('pacientes.update', $paciente->idpaciente) }}"
              method="POST"
              id="form_update">

            @csrf
            @method('PUT')
            <input type="hidden"
                name="return"
                value="{{ $return ?? '' }}">

            @include('paciente._form')

            <hr>

            <button type="button"
                    id="atualizar"
                    class="btn btn-primary">

                <i class="fas fa-save"></i>

                Atualizar

            </button>

            @if(!empty($return))

    <a href="{{ route($return) }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>

@else

    <a href="{{ route('buscapaciente') }}"
       class="btn btn-secondary">

        <i class="fas fa-arrow-left"></i>

        Voltar

    </a>

@endif

        </form>

    </div>

</div>

@stop


@section('css')

<link rel="stylesheet"
      href="https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css">

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>

<script src="{{ asset('js/paciente/form.js') }}"></script>

@stop