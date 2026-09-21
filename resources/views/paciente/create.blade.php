@extends('adminlte::page')

@section('title', 'Novo Paciente')


@section('content_header')

<h1>NOVO PACIENTE</h1>

@stop



@section('content')


<div class="card">

    <div class="card-body">


        <form action="{{ route('pacientes.store') }}"
              method="POST"
              id="form_create">


            @csrf


            <input type="hidden"
                   name="return"
                   value="{{ $return ?? '' }}">



            @include('paciente._form')



            <hr>



            <button type="button"
                    id="salvar"
                    class="btn btn-success">

                <i class="fas fa-save"></i>

                Salvar

            </button>





            @if(!empty($return))


                <a href="{{ $return }}"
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