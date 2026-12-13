@extends('adminlte::page')

@section('title', 'Cadastro de Veículos')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-car-side text-primary"></i>

            Cadastro de Veículos

        </h1>

        <small class="text-muted">

            Gerencie os veículos utilizados pelo Transporte da Secretaria de Saúde.

        </small>

    </div>

    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.veiculos.create') }}"
            class="btn btn-primary"
        >

            <i class="fas fa-plus"></i>

            Novo Veículo

        </a>

    </div>

</div>

@stop


@section('content')

@if(session('success'))

<div class="alert alert-success alert-dismissible fade show">

    <i class="fas fa-check-circle"></i>

    {{ session('success') }}

    <button
        type="button"
        class="close"
        data-dismiss="alert"
    >

        <span>&times;</span>

    </button>

</div>

@endif


@if(session('error'))

<div class="alert alert-danger alert-dismissible fade show">

    <i class="fas fa-times-circle"></i>

    {{ session('error') }}

    <button
        type="button"
        class="close"
        data-dismiss="alert"
    >

        <span>&times;</span>

    </button>

</div>

@endif


<div class="card shadow-sm">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Veículos Cadastrados

        </h3>

    </div>


    <div class="card-body table-responsive">

        <table
            id="tabelaVeiculos"
            class="table table-bordered table-hover table-striped"
        >

            <thead class="thead-light">

                <tr>

                    <th width="8%">ID</th>

                    <th>Descrição</th>

                    <th>Modelo</th>

                    <th>Placa</th>

                    <th width="10%">Capacidade</th>

                    <th width="10%">Status</th>

                    <th width="20%" class="text-center">

                        Ações

                    </th>

                </tr>

            </thead>


            <tbody>

            @forelse($veiculos as $veiculo)

                <tr>

                    <td>

                        {{ $veiculo->id }}

                    </td>


                    <td>

                        {{ $veiculo->descricao }}

                    </td>


                    <td>

                        {{ $veiculo->modelo }}

                    </td>


                    <td>

                        <strong>

                            {{ $veiculo->placa }}

                        </strong>

                    </td>


                    <td class="text-center">

                        {{ $veiculo->capacidade }}

                    </td>


                    <td class="text-center">

                        @if($veiculo->ativo)

                            <span class="badge badge-success">

                                Ativo

                            </span>

                        @else

                            <span class="badge badge-danger">

                                Inativo

                            </span>

                        @endif

                    </td>


                    <td class="text-center">

                        {{-- VISUALIZAR --}}

                        <a
                            href="{{ route(
                                'transportes.veiculos.show',
                                $veiculo->id
                            ) }}"
                            class="btn btn-info btn-sm"
                            title="Visualizar"
                        >

                            <i class="fas fa-eye"></i>

                        </a>


                        {{-- EDITAR --}}

                        <a
                            href="{{ route(
                                'transportes.veiculos.edit',
                                $veiculo->id
                            ) }}"
                            class="btn btn-warning btn-sm"
                            title="Editar"
                        >

                            <i class="fas fa-edit"></i>

                        </a>


                        {{-- ATIVAR / DESATIVAR --}}

                    <form
    action="{{ route('transportes.veiculos.status', $veiculo->id) }}"
    method="POST"
    class="d-inline"
>
    @csrf
    @method('PATCH')

    @if($veiculo->ativo)

        <button
            type="submit"
            class="btn btn-danger btn-sm"
            title="Desativar veículo"
        >
            <i class="fas fa-ban"></i>
        </button>

    @else

        <button
            type="submit"
            class="btn btn-success btn-sm"
            title="Ativar veículo"
        >
            <i class="fas fa-check"></i>
        </button>

    @endif

</form>

                    </td>

                </tr>

            @empty

                <tr>

                    <td
                        colspan="7"
                        class="text-center text-muted"
                    >

                        Nenhum veículo cadastrado.

                    </td>

                </tr>

            @endforelse

            </tbody>

        </table>

    </div>

</div>

@stop



@section('css')
<style>
    /* =========================================================
       SIS20 — PADRÃO VISUAL
       Cadastro de Veículos
       Somente apresentação; filtros, DataTables, rotas e JS
       permanecem preservados.
       ========================================================= */

    .content-header {
        padding: 7px 0 12px;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        margin: 0;
        color: #172554;
        font-size: 24px;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        margin-right: 8px;
        color: #0d6efd !important;
        font-size: 13px;
    }

    .content-header small {
        display: block;
        margin-top: 4px;
        color: #64748b !important;
        font-size: 12px;
        line-height: 1.35;
    }

    .content-header .btn-primary {
        min-height: 36px;
        padding: 7px 13px;
        border: 0;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 700;
        line-height: 1.35;
        box-shadow: 0 2px 6px rgba(13, 110, 253, .16);
    }

    .content-header .btn-primary i {
        font-size: 13px;
        margin-right: 4px;
    }

    .content > .card {
        margin-bottom: 10px;
        border: 1px solid #dbe4ee;
        border-top: 3px solid #0d6efd;
        border-radius: 8px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, .055);
        overflow: hidden;
    }

    .content > .card > .card-header {
        min-height: 47px;
        display: flex;
        align-items: center;
        padding: 10px 13px;
        background: linear-gradient(90deg, #edf5ff 0%, #ffffff 100%);
        border-bottom: 1px solid #e5edf5;
    }

    .content > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 0;
        color: #173b68;
        font-size: 15px;
        font-weight: 700;
    }

    .content > .card > .card-header .card-title i {
        color: #0d6efd;
        font-size: 13px;
    }

    .content > .card > .card-body {
        padding: 10px 12px;
    }

    .content .alert {
        margin-bottom: 9px;
        padding: 8px 11px;
        border-radius: 6px;
        font-size: 12px;
        line-height: 1.35;
    }

    .content .alert .close {
        font-size: 18px;
    }

    #tabelaVeiculos {
        margin-bottom: 0 !important;
        border-color: #dbe3eb;
        font-size: 12.5px;
    }

    #tabelaVeiculos thead th {
        padding: 8px 9px;
        vertical-align: middle;
        background: #eef4f9;
        border-color: #d8e1ea;
        color: #263b53;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        line-height: 1.25;
    }

    #tabelaVeiculos tbody td {
        padding: 7px 9px;
        vertical-align: middle;
        border-color: #dfe6ed;
        color: #334155;
        font-size: 12.5px;
        line-height: 1.35;
    }

    #tabelaVeiculos tbody tr {
        transition: background-color .15s ease, box-shadow .15s ease, transform .15s ease;
    }

    #tabelaVeiculos tbody tr:hover {
        background: #e8f3ff !important;
        box-shadow: inset 4px 0 0 #0d6efd, 0 2px 7px rgba(13, 110, 253, .12);
        transform: translateY(-1px);
    }

    #tabelaVeiculos tbody tr:hover td {
        color: #172554;
        border-top-color: #bfdaf7;
        border-bottom-color: #bfdaf7;
    }

    #tabelaVeiculos tbody td:first-child {
        color: #64748b;
        font-weight: 600;
    }

    #tabelaVeiculos tbody tr:hover td:first-child {
        color: #0056b3;
        font-weight: 700;
    }

    #tabelaVeiculos tbody td strong {
        display: inline-block;
        padding: 4px 7px;
        border-radius: 4px;
        background: #f1f5f9;
        color: #172554;
        font-size: 12.5px;
        letter-spacing: .2px;
    }

    #tabelaVeiculos tbody tr:hover td strong {
        background: #dbeafe;
        color: #0056b3;
    }

    #tabelaVeiculos .badge {
        padding: 4px 7px;
        border-radius: 4px;
        font-size: 11px;
        font-weight: 700;
        line-height: 1.2;
    }

    #tabelaVeiculos .badge-success {
        background: #16a34a;
    }

    #tabelaVeiculos .badge-danger {
        background: #dc3545;
    }

    #tabelaVeiculos td:last-child {
        white-space: nowrap;
    }

    #tabelaVeiculos .btn {
        width: 33px;
        height: 31px;
        padding: 6px 0;
        margin: 0 2px;
        border: 0;
        border-radius: 5px;
        font-size: 12px;
        line-height: 1;
        transition: transform .12s ease, box-shadow .12s ease;
    }

    #tabelaVeiculos .btn i {
        font-size: 12px;
    }

    #tabelaVeiculos .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 6px rgba(15, 23, 42, .14);
    }

    #tabelaVeiculos .btn-info {
        background: #17a2b8;
    }

    #tabelaVeiculos .btn-warning {
        background: #ffc107;
        color: #212529;
    }

    #tabelaVeiculos .btn-danger {
        background: #dc3545;
    }

    #tabelaVeiculos .btn-success {
        background: #16a34a;
    }

    #tabelaVeiculos tbody tr:hover .btn-info {
        background: #0d91a5;
    }

    .dataTables_wrapper {
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 9px;
        color: #475569;
        font-size: 12px;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        font-size: 12px;
        box-shadow: none;
    }

    .dataTables_wrapper .dataTables_filter input {
        margin-left: 5px;
        padding: 5px 8px;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px;
        color: #64748b;
        font-size: 11px;
    }

    .dataTables_wrapper .dataTables_paginate {
        padding-top: 7px;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button {
        min-width: 31px;
        height: 31px;
        padding: 6px 9px;
        margin-left: 3px;
        border: 1px solid #dbe3eb !important;
        border-radius: 5px !important;
        color: #475569 !important;
        background: #fff !important;
        font-size: 11px;
        line-height: 1.45;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button.current {
        border-color: #0d6efd !important;
        background: #0d6efd !important;
        color: #fff !important;
    }

    .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
        border-color: #0d6efd !important;
        background: #e8f3ff !important;
        color: #0056b3 !important;
    }

    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 24px;
        }

        .content-header small {
            font-size: 12px;
        }

        .content-header .btn-primary {
            width: 100%;
            margin-top: 7px;
        }

        .content > .card > .card-body {
            padding: 8px;
        }

        #tabelaVeiculos {
            min-width: 850px;
        }

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            width: 100%;
            text-align: left;
        }

        .dataTables_wrapper .dataTables_filter {
            margin-top: 7px;
        }
    }
</style>
@stop

@section('js')

<script>

$(function () {

    $('#tabelaVeiculos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Ativar / Desativar
    |--------------------------------------------------------------------------
    */

    $('.formulario-status').submit(function(e) {

        e.preventDefault();

        let form = this;

        let status = $(form).data('status');

        let desativar = status === 'desativar';


        Swal.fire({

            title: desativar
                ? 'Desativar veículo?'
                : 'Ativar veículo?',

            text: desativar
                ? 'O veículo não ficará disponível para novos transportes, mas seu histórico será preservado.'
                : 'O veículo voltará a ficar disponível para novos transportes.',

            icon: 'question',

            showCancelButton: true,

            confirmButtonColor: desativar
                ? '#dc3545'
                : '#28a745',

            cancelButtonColor: '#6c757d',

            confirmButtonText: desativar
                ? 'Sim, desativar'
                : 'Sim, ativar',

            cancelButtonText: 'Cancelar'

        }).then(function(result) {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    });

});

</script>

@stop