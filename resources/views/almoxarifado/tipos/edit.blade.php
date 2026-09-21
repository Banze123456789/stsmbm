@extends('adminlte::page')

@section('title', 'Editar Tipo de Material')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-edit text-warning"></i>

            Editar Tipo de Material

        </h1>

        <small class="text-muted">

            Almoxarifado de Informática

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a href="{{ route('almoxarifado.tipos.index') }}"
           class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop

@section('content')

<div class="row justify-content-center">

    <div class="col-12 col-xl-10">

        <div class="card card-outline card-warning shadow-sm">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-edit"></i>

                    Alteração de Cadastro

                </h3>

            </div>

            <form
                method="POST"
                action="{{ route('almoxarifado.tipos.update', $tipo->id) }}">

                @method('PUT')

                <div class="card-body">

                    @include('almoxarifado.tipos.form')

                </div>

            </form>

        </div>

    </div>

</div>

@stop