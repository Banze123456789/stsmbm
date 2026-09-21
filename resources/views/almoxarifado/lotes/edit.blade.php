@extends('adminlte::page')

@section('title', 'Editar Lote')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-edit text-warning"></i>

            Editar Lote

        </h1>

        <small class="text-muted">

            Almoxarifado de Informática

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('almoxarifado.lotes.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')

<form
    action="{{ route('almoxarifado.lotes.update',$lote->id) }}"
    method="POST">

    @csrf

    @method('PUT')

    @include('almoxarifado.lotes.form')

</form>

@stop


@section('css')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet"/>

<link href="https://cdn.jsdelivr.net/npm/@ttskch/select2-bootstrap4-theme/dist/select2-bootstrap4.min.css" rel="stylesheet"/>

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

@if(session('success'))

<script>

Swal.fire({

    toast:true,

    position:'top-end',

    icon:'success',

    title:"{{ session('success') }}",

    showConfirmButton:false,

    timer:3000,

    timerProgressBar:true

});

</script>

@endif

@if(session('error'))

<script>

Swal.fire({

    icon:'error',

    title:'Erro',

    text:"{{ session('error') }}"

});

</script>

@endif

<script>

$(function(){

    $('.select2').select2({

        theme:'bootstrap4',

        width:'100%',

        placeholder:'Selecione'

    });

});

</script>

@stop