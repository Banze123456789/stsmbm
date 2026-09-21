@extends('adminlte::page')

@section('title', 'Novo Material')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-boxes text-success"></i>

            Cadastro de Material

        </h1>

        <small class="text-muted">

            Almoxarifado de Informática

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('almoxarifado.materiais.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')

<form
    action="{{ route('almoxarifado.materiais.store') }}"
    method="POST">

    @include('almoxarifado.materiais.form')

</form>

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))

<script>

Swal.fire({

    toast: true,

    position: 'top-end',

    icon: 'success',

    title: "{{ session('success') }}",

    showConfirmButton: false,

    timer: 3000,

    timerProgressBar: true

});

</script>

@endif

@if(session('error'))

<script>

Swal.fire({

    icon: 'error',

    title: 'Erro',

    text: "{{ session('error') }}"

});

</script>

@endif

<script>

$(function(){

    $('#tipo_id').select2({

        width:'100%',

        placeholder:'Selecione um tipo'

    });

});

</script>

@stop