@extends('adminlte::page')

@section('title', 'Relatório de Saldo Atual')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-boxes text-primary"></i>

            Relatório de Saldo Atual

        </h1>

        <small class="text-muted">

            Posição atual do estoque de materiais

        </small>

    </div>

</div>

@stop

@section('content')

<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <form method="GET"
              action="{{ route('almoxarifado.relatorios.saldo') }}">

            <div class="row">

                <div class="col-md-3 mb-2">

                    <label>

                        Tipo

                    </label>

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

                <div class="col-md-4 mb-2">

                    <label>

                        Pesquisar

                    </label>

                    <input type="text"
                           name="pesquisa"
                           class="form-control"
                           value="{{ request('pesquisa') }}"
                           placeholder="Nome, marca, modelo ou código">

                </div>

                <div class="col-md-3 mb-2">

                    <label>

                        Situação

                    </label>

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

            <table class="table table-striped table-hover mb-0">

                <thead class="bg-primary">

                    <tr>

                        <th>Código</th>

                        <th>Material</th>

                        <th>Marca</th>

                        <th>Modelo</th>

                        <th>Tipo</th>

                        <th class="text-center">Saldo</th>

                        <th class="text-center">Mínimo</th>

                        <th class="text-center">Situação</th>

                    </tr>

                </thead>

                <tbody>

                @forelse($materiais as $material)

                    <tr>

                        <td>

                            {{ $material->codigo ?? '-' }}

                        </td>

                        <td>

                            {{ $material->nome }}

                        </td>

                        <td>

                            {{ $material->marca ?? '-' }}

                        </td>

                        <td>

                            {{ $material->modelo ?? '-' }}

                        </td>

                        <td>

                            {{ optional($material->tipo)->nome ?? '-' }}

                        </td>

                        <td class="text-center">

                            {{ $material->saldoAtual() }}

                        </td>

                        <td class="text-center">

                            {{ $material->estoque_minimo }}

                        </td>

                        <td class="text-center">

                            @if($material->estoqueAbaixoMinimo())

                                <span class="badge badge-danger">

                                    Crítico

                                </span>

                            @else

                                <span class="badge badge-success">

                                    Normal

                                </span>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="8"
                            class="text-center py-5">

                            <i class="fas fa-box-open fa-3x text-secondary mb-3"></i>

                            <h5>

                                Nenhum material encontrado.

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

            Total de materiais:

        </strong>

        {{ $materiais->count() }}

    </div>

</div>

@stop

@section('css')

<style>

.table td,
.table th{

    vertical-align: middle;

}

</style>

@stop

@section('js')

<script>

$(document).ready(function(){

    $('table').DataTable({

        responsive:true,

        autoWidth:false,

        pageLength:25,

        order:[[1,'asc']],

        language:{

            url:"https://cdn.datatables.net/plug-ins/1.13.7/i18n/pt-BR.json"

        }

    });

});

</script>

@stop