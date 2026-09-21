@extends('adminlte::page')

@section('title', 'Relatório de Saldo por Tipo')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-layer-group text-primary"></i>

            Relatório de Saldo por Tipo

        </h1>

        <small class="text-muted">

            Quantidade consolidada por tipo de material

        </small>

    </div>

</div>

@stop

@section('content')

<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <form method="GET"
              action="{{ route('almoxarifado.relatorios.saldo.tipo') }}">

            <div class="row">

                <div class="col-md-5 mb-2">

                    <label>Tipo</label>

                    <select name="tipo_id"
                            class="form-control">

                        <option value="">
                            Todos
                        </option>

                        @foreach($listaTipos as $tipo)

                            <option value="{{ $tipo->id }}"
                                {{ request('tipo_id') == $tipo->id ? 'selected' : '' }}>

                                {{ $tipo->nome }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-3 mb-2">

                    <label>Situação</label>

                    <select name="critico"
                            class="form-control">

                        <option value="">
                            Todos
                        </option>

                        <option value="1"
                            {{ request('critico') ? 'selected' : '' }}>

                            Somente abaixo do mínimo

                        </option>

                    </select>

                </div>

                <div class="col-md-2 mb-2 d-flex align-items-end">

                    <button class="btn btn-primary btn-block">

                        <i class="fas fa-search"></i>

                        Filtrar

                    </button>

                </div>

            </div>

        </form>

    </div>

    <div class="card-body p-0">

        <div class="table-responsive">

            <table id="table-tipos"
                   class="table table-striped table-hover mb-0">

                <thead class="bg-primary">

                    <tr>

                        <th>Tipo</th>

                        <th class="text-center">
                            Qtd. Tipo Materiais
                        </th>

                        <th class="text-center">
                            Quantidade em Estoque
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($tipos as $tipo)

                    <tr>

                        <td>

                            {{ $tipo->nome }}

                        </td>

                        <td class="text-center">

                            <span class="badge badge-info">

                                {{ $tipo->itens }}

                            </span>

                        </td>

                        <td class="text-center">

                            <span class="badge badge-primary">

                                {{ $tipo->quantidade }}

                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3"
                            class="text-center py-5">

                            <i class="fas fa-box-open fa-3x text-secondary mb-3"></i>

                            <h5>

                                Nenhum registro encontrado.

                            </h5>

                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <div class="card-footer">

        <strong>

            Total de Tipos:

        </strong>

        {{ $tipos->count() }}

    </div>

</div>

@stop

@section('css')

<style>

.table td,
.table th{

    vertical-align: middle;

}

.badge{

    font-size:14px;

    min-width:70px;

}

</style>

@stop

@section('js')

<script>

$(document).ready(function(){

    $('#table-tipos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [[0,'asc']],

        language:{

            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        }

    });

});

</script>

@stop