@extends('adminlte::page')

@section('title', 'Novo Tipo de Material')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-tags text-primary"></i>

            Novo Tipo de Material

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

        <div class="card card-outline card-primary shadow-sm">

            <div class="card-header">

                <h3 class="card-title">

                    <i class="fas fa-plus-circle"></i>

                    Cadastro

                </h3>

            </div>

            <form
                method="POST"
                action="{{ route('almoxarifado.tipos.store') }}">

                <div class="card-body">

                    @include('almoxarifado.tipos.form')

                </div>

            </form>

        </div>

    </div>

</div>

@stop