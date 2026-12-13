@extends('adminlte::page')

@section('title', 'Novo Usuário')

@section('content_header')
    <h1>Novo Usuário do Passa Plantão</h1>
@stop

@section('content')

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card">

    <div class="card-header">
        <h3 class="card-title">Cadastro de Permissão</h3>
    </div>

    <form action="{{ route('passaplantao-usuarios.store') }}" method="POST">

        @csrf

        <div class="card-body">

            <div class="form-group">
                <label>Usuário</label>

                <select name="usuarios_id"
                        class="form-control select2"
                        required>

                    <option value="">Selecione...</option>

                    @foreach($usuarios as $usuario)

                        <option value="{{ $usuario->id }}"
                            {{ old('usuarios_id') == $usuario->id ? 'selected' : '' }}>

                            {{ $usuario->nome }}

                        </option>

                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label>Status</label>

                <select name="ativo" class="form-control">

                    <option value="1"
                        {{ old('ativo',1)==1 ? 'selected' : '' }}>
                        Ativo
                    </option>

                    <option value="0"
                        {{ old('ativo')==='0' ? 'selected' : '' }}>
                        Inativo
                    </option>

                </select>

            </div>

        </div>

        <div class="card-footer">

            <button type="submit" class="btn btn-success">
                <i class="fas fa-save"></i> Salvar
            </button>

            <a href="{{ route('passaplantao-usuarios.index') }}"
               class="btn btn-secondary">
                Cancelar
            </a>

        </div>

    </form>

</div>

@stop

@section('css')

<style>
/* SIS20 — padrão visual moderno, compacto */
.content-header h1,
section.content-header h1 {
    font-size: 24px !important;
    font-weight: 600;
    line-height: 1.25;
    margin-bottom: 0;
}
.content-header { padding-bottom: 10px; }
.content-header + .content { padding-top: 4px; }

.card {
    border-radius: 8px;
    border: 1px solid rgba(0,0,0,.08);
    box-shadow: 0 2px 8px rgba(0,0,0,.05);
}
.card-header {
    padding: 10px 14px;
    min-height: 42px;
    display: flex;
    align-items: center;
}
.card-title {
    font-size: 15px !important;
    font-weight: 600;
    margin: 0;
}
.card-body { padding: 14px; }
.card-footer { padding: 10px 14px; }

label {
    font-size: 12px;
    font-weight: 600;
    margin-bottom: 5px;
}
.form-control,
.custom-select {
    font-size: 12px;
    min-height: 34px;
    padding: 6px 9px;
}
.form-group { margin-bottom: 12px; }

.btn {
    font-size: 12px;
    font-weight: 500;
    border-radius: 5px;
    padding: 6px 11px;
}
.btn i { font-size: 12px; }

.alert {
    font-size: 12px;
    padding: 9px 12px;
    margin-bottom: 12px;
}
.alert ul { font-size: 12px; }

.select2-container { width: 100% !important; font-size: 12px; }
.select2-container--default .select2-selection--single {
    height: 34px;
    border-radius: 5px;
    border-color: #ced4da;
}
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 32px;
    font-size: 12px;
    padding-left: 9px;
}
.select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 32px;
}
.select2-results__option,
.select2-search__field { font-size: 12px; }

.table {
    font-size: 12.5px;
    margin-bottom: 0;
}
.table th {
    font-size: 11.5px;
    font-weight: 600;
    white-space: nowrap;
    vertical-align: middle;
}
.table td { vertical-align: middle; }
.badge {
    font-size: 11px;
    font-weight: 600;
    padding: 4px 7px;
}
.dataTables_wrapper { font-size: 12px; }
.dataTables_info,
.dataTables_paginate,
.dataTables_length,
.dataTables_filter { font-size: 11px; }

@media (max-width: 767.98px) {
    .content-header h1,
    section.content-header h1 { font-size: 22px !important; }
    .card-body { padding: 11px; }
    .card-header { padding: 9px 11px; }
    .card-footer { padding: 9px 11px; }
    .card-footer .btn { margin-bottom: 5px; }
    .table { font-size: 12px; }
}
</style>

<style>
@media (min-width: 992px) {
    .content > .card,
    .content > form > .card {
        max-width: 760px;
        margin-left: auto;
        margin-right: auto;
    }
}
</style>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
$(function () {

    $('.select2').select2({
        width: '100%',
        placeholder: 'Selecione um usuário'
    });

});
</script>

@stop