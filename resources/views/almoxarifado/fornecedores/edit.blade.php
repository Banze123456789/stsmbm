@extends('adminlte::page')

@section('title', 'Editar Fornecedor')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-edit text-warning"></i>

            Editar Fornecedor

        </h1>

        <small class="text-muted">

            Almoxarifado de Informática

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('almoxarifado.fornecedores.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')

<form
    action="{{ route('almoxarifado.fornecedores.update', $fornecedor->id) }}"
    method="POST">

    @csrf

    @method('PUT')

    @include('almoxarifado.fornecedores.form')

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

    $('#cnpj').mask('00.000.000/0000-00');

    $('#telefone').mask('(00) 00000-0000');

});

</script>

@stop