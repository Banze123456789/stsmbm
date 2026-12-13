@extends('adminlte::page')

@section('title', 'Vínculos Motorista / Veículo')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">
            <i class="fas fa-link text-primary"></i>
            Vínculos Motorista / Veículo
        </h1>

        <small class="text-muted">
            Gerencie os vínculos entre motoristas e veículos utilizados pelo Transporte.
        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.motoristas_veiculos.create') }}"
            class="btn btn-primary"
        >
            <i class="fas fa-plus"></i>
            Novo Vínculo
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


<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Motoristas e Veículos Vinculados

        </h3>

    </div>


    <div class="card-body table-responsive">

        <table
            id="tabelaVinculos"
            class="table table-bordered table-hover table-striped w-100"
        >

            <thead class="thead-light">

                <tr>

                    <th width="7%">
                        ID
                    </th>

                    <th>
                        Motorista
                    </th>

                    <th>
                        Veículo
                    </th>

                    <th>
                        Placa
                    </th>

                    <th width="13%">
                        Início
                    </th>

                    <th width="13%">
                        Fim
                    </th>

                    <th width="10%">
                        Status
                    </th>

                    <th width="16%" class="text-center">
                        Ações
                    </th>

                </tr>

            </thead>


            <tbody>

                @forelse($vinculos as $vinculo)

                    <tr>

                        {{-- ID --}}

                        <td>
                            {{ $vinculo->id }}
                        </td>


                        {{-- MOTORISTA --}}

                        <td>

                            @if($vinculo->motorista)

                                <strong>
                                    {{ $vinculo->motorista->nome }}
                                </strong>

                            @else

                                <span class="text-muted">
                                    Motorista não encontrado
                                </span>

                            @endif

                        </td>


                        {{-- VEÍCULO --}}

                        <td>

                            @if($vinculo->veiculo)

                                {{ $vinculo->veiculo->descricao }}

                                @if($vinculo->veiculo->modelo)

                                    <small class="text-muted">
                                        ({{ $vinculo->veiculo->modelo }})
                                    </small>

                                @endif

                            @else

                                <span class="text-muted">
                                    Veículo não encontrado
                                </span>

                            @endif

                        </td>


                        {{-- PLACA --}}

                        <td>

                            @if($vinculo->veiculo)

                                <strong>
                                    {{ $vinculo->veiculo->placa }}
                                </strong>

                            @else

                                -

                            @endif

                        </td>


                        {{-- DATA INÍCIO --}}

                        <td>

                            @if($vinculo->data_inicio)

                                {{ \Carbon\Carbon::parse($vinculo->data_inicio)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- DATA FIM --}}

                        <td>

                            @if($vinculo->data_fim)

                                {{ \Carbon\Carbon::parse($vinculo->data_fim)->format('d/m/Y') }}

                            @else

                                <span class="text-muted">
                                    Sem término
                                </span>

                            @endif

                        </td>


                        {{-- STATUS --}}

                        <td class="text-center">

                            @if($vinculo->ativo)

                                <span class="badge badge-success">

                                    <i class="fas fa-check-circle"></i>

                                    Ativo

                                </span>

                            @else

                                <span class="badge badge-danger">

                                    <i class="fas fa-times-circle"></i>

                                    Inativo

                                </span>

                            @endif

                        </td>


                        {{-- AÇÕES --}}

                        <td class="text-center">

                            {{-- VISUALIZAR --}}

                            <a
                                href="{{ route(
                                    'transportes.motoristas_veiculos.show',
                                    $vinculo->id
                                ) }}"
                                class="btn btn-info btn-sm"
                                title="Visualizar"
                            >

                                <i class="fas fa-eye"></i>

                            </a>


                            {{-- EDITAR --}}

                            <a
                                href="{{ route(
                                    'transportes.motoristas_veiculos.edit',
                                    $vinculo->id
                                ) }}"
                                class="btn btn-warning btn-sm"
                                title="Editar"
                            >

                                <i class="fas fa-edit"></i>

                            </a>


                            {{-- DESATIVAR --}}

                            @if($vinculo->ativo)

                                <form
                                    action="{{ route(
                                        'transportes.motoristas_veiculos.destroy',
                                        $vinculo->id
                                    ) }}"
                                    method="POST"
                                    class="d-inline formulario-desativar"
                                >

                                    @csrf

                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="btn btn-danger btn-sm"
                                        title="Desativar vínculo"
                                    >

                                        <i class="fas fa-ban"></i>

                                    </button>

                                </form>

                            @endif

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center text-muted"
                        >

                            <i class="fas fa-info-circle"></i>

                            Nenhum vínculo Motorista / Veículo cadastrado.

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
       SIS20 — VÍNCULOS MOTORISTA / VEÍCULO
       Lista
       Visual moderno, compacto e responsivo.
       Somente apresentação/CSS.
       ========================================================= */

    .content-header {
        padding: 5px 0 11px;
    }

    .content-header h1 {
        display: flex;
        align-items: center;
        gap: 8px;
        margin: 0;
        color: #172554;
        font-size: 24px !important;
        font-weight: 700;
        line-height: 1.2;
    }

    .content-header h1 i {
        color: #0d6efd !important;
        font-size: 18px !important;
    }

    .content-header small,
    .content-header .text-muted {
        display: block;
        margin-top: 4px;
        color: #64748b !important;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content-header .btn {
        min-height: 36px;
        padding: 7px 14px;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 6px rgba(13, 110, 253, .15);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .content-header .btn i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .content-header .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .content > .card {
        margin: 0;
        border: 1px solid #dbe4ee;
        border-top: 3px solid #0d6efd;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 4px 13px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .content > .card > .card-header {
        min-height: 50px;
        display: flex;
        align-items: center;
        padding: 10px 14px;
        background: linear-gradient(90deg, #edf5ff 0%, #fff 100%);
        border-bottom: 1px solid #e1e9f1;
    }

    .content > .card > .card-header .card-title {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0;
        color: #173b68;
        font-size: 15px !important;
        font-weight: 700;
        line-height: 1.25;
    }

    .content > .card > .card-header .card-title i {
        color: #0d6efd;
        font-size: 13px !important;
    }

    .content > .card > .card-body {
        padding: 10px 12px;
    }

    .content .alert {
        margin-bottom: 9px;
        padding: 8px 11px;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.4;
    }

    #tabelaVinculos {
        width: 100% !important;
        margin-bottom: 0 !important;
        border-color: #dbe3eb;
        font-size: 12.5px !important;
    }

    #tabelaVinculos thead th {
        padding: 8px 9px;
        vertical-align: middle;
        background: #eef4f9;
        border-color: #d8e1ea;
        color: #263b53;
        font-size: 11.5px !important;
        font-weight: 700;
        line-height: 1.25;
        white-space: nowrap;
    }

    #tabelaVinculos tbody td {
        padding: 7px 9px;
        vertical-align: middle;
        border-color: #dfe6ed;
        color: #334155;
        font-size: 12.5px !important;
        line-height: 1.3;
    }

    #tabelaVinculos tbody tr {
        transition: background-color .15s ease, box-shadow .15s ease;
    }

    #tabelaVinculos tbody tr:hover {
        background: #e8f3ff !important;
        box-shadow: inset 4px 0 0 #0d6efd;
    }

    #tabelaVinculos tbody tr:hover td {
        color: #172554;
    }

    #tabelaVinculos tbody td strong {
        font-weight: 700;
        color: #1e293b;
    }

    #tabelaVinculos tbody td:first-child {
        color: #64748b;
        font-weight: 600;
    }

    #tabelaVinculos tbody td small {
        font-size: 11px !important;
        color: #64748b;
    }

    #tabelaVinculos .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 4px 7px;
        border-radius: 5px;
        font-size: 11px !important;
        line-height: 1.2;
        font-weight: 700;
    }

    #tabelaVinculos td:last-child {
        white-space: nowrap;
    }

    #tabelaVinculos .btn {
        width: 31px;
        height: 30px;
        padding: 5px 0;
        margin: 0 2px;
        border: 0;
        border-radius: 5px;
        font-size: 12px !important;
        transition: transform .12s ease, box-shadow .12s ease;
    }

    #tabelaVinculos .btn i {
        font-size: 12px !important;
    }

    #tabelaVinculos .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 3px 7px rgba(15, 23, 42, .14);
    }

    /* DataTables */
    .dataTables_wrapper {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        margin-bottom: 9px;
        color: #475569;
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input {
        height: 32px;
        padding: 5px 8px;
        border: 1px solid #cbd5e1;
        border-radius: 5px;
        font-size: 12px !important;
        box-shadow: none;
    }

    .dataTables_wrapper .dataTables_info {
        padding-top: 10px;
        color: #64748b;
        font-size: 11px !important;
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
        font-size: 11px !important;
        line-height: 1.2;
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

        .content-header {
            padding-bottom: 10px;
        }

        .content-header > .d-flex {
            flex-direction: column;
            align-items: flex-start !important;
        }

        .content-header h1 {
            font-size: 24px !important;
        }

        .content-header h1 i {
            font-size: 17px !important;
        }

        .content-header small,
        .content-header .text-muted {
            font-size: 12px !important;
        }

        .content-header .btn {
            width: 100%;
            margin-top: 7px;
        }

        .content > .card > .card-body {
            padding: 8px;
        }

        #tabelaVinculos {
            min-width: 900px;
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

$(function() {

    $('#tabelaVinculos').DataTable({

        responsive: true,

        autoWidth: false,

        pageLength: 25,

        order: [
            [0, 'desc']
        ],

        language: {

            url: '//cdn.datatables.net/plug-ins/1.13.8/i18n/pt-BR.json'

        }

    });


    /*
    |--------------------------------------------------------------------------
    | Desativar vínculo
    |--------------------------------------------------------------------------
    */

    $('.formulario-desativar').submit(function(e) {

        e.preventDefault();

        let form = this;

        Swal.fire({

            title: 'Desativar vínculo?',

            text: 'O vínculo será encerrado e seu histórico será preservado.',

            icon: 'question',

            showCancelButton: true,

            confirmButtonColor: '#dc3545',

            cancelButtonColor: '#6c757d',

            confirmButtonText: 'Sim, desativar',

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