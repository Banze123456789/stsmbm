@extends('adminlte::page')

@section('title', 'Cadastro de Motoristas')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-id-card text-primary"></i>

            Cadastro de Motoristas

        </h1>

        <small class="text-muted">

            Gerencie os motoristas e motoboys utilizados pelo
            Transporte da Secretaria de Saúde.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('transportes.motoristas.create') }}"
            class="btn btn-primary">

            <i class="fas fa-plus"></i>

            Novo Cadastro

        </a>

    </div>

</div>

@stop



@section('content')


<div class="card card-primary card-outline">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Motoristas e Motoboys Cadastrados

        </h3>

    </div>


    <div class="card-body table-responsive">


        <table
            id="tabelaMotoristas"
            class="table table-bordered table-hover table-striped w-100">


            <thead class="thead-light">

                <tr>

                    <th width="7%">
                        ID
                    </th>

                    <th>
                        Nome
                    </th>

                    <th width="13%">
                        Tipo
                    </th>

                    <th>
                        Telefone
                    </th>

                    <th>
                        CNH
                    </th>

                    <th>
                        Validade CNH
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

                @forelse($motoristas as $motorista)

                    <tr>


                        {{-- ID --}}

                        <td>

                            {{ $motorista->id }}

                        </td>


                        {{-- NOME --}}

                        <td>

                            {{ $motorista->nome }}

                        </td>


                        {{-- TIPO --}}

                        <td>

                            @if($motorista->tipo === 'MOTOBOY')

                                <span class="badge badge-info">

                                    <i class="fas fa-motorcycle"></i>

                                    Motoboy

                                </span>

                            @else

                                <span class="badge badge-primary">

                                    <i class="fas fa-car"></i>

                                    Motorista

                                </span>

                            @endif

                        </td>


                        {{-- TELEFONE --}}

                        <td>

                            {{ $motorista->telefone ?? '-' }}

                        </td>


                        {{-- CNH --}}

                        <td>

                            {{ $motorista->cnh ?? '-' }}

                        </td>


                        {{-- VALIDADE CNH --}}

                        <td>

                            @if($motorista->validade_cnh)

                                {{ \Carbon\Carbon::parse($motorista->validade_cnh)->format('d/m/Y') }}

                            @else

                                -

                            @endif

                        </td>


                        {{-- STATUS --}}

                        <td class="text-center">

                            @if($motorista->ativo)

                                <span class="badge badge-success">

                                    Ativo

                                </span>

                            @else

                                <span class="badge badge-danger">

                                    Inativo

                                </span>

                            @endif

                        </td>


                        {{-- AÇÕES --}}

                        <td class="text-center">


                            <a
                                href="{{ route('transportes.motoristas.show', $motorista->id) }}"
                                class="btn btn-info btn-sm"
                                title="Visualizar">

                                <i class="fas fa-eye"></i>

                            </a>


                            <a
                                href="{{ route('transportes.motoristas.edit', $motorista->id) }}"
                                class="btn btn-warning btn-sm"
                                title="Editar">

                                <i class="fas fa-edit"></i>

                            </a>


                            <form
                                action="{{ route('transportes.motoristas.destroy', $motorista->id) }}"
                                method="POST"
                                class="d-inline formulario-excluir">

                                @csrf

                                @method('DELETE')


                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    title="Excluir">

                                    <i class="fas fa-trash"></i>

                                </button>

                            </form>


                        </td>


                    </tr>

                @empty

                    <tr>

                        <td
                            colspan="8"
                            class="text-center text-muted">

                            Nenhum motorista ou motoboy cadastrado.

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

    #tabelaMotoristas th,
    #tabelaMotoristas td {

        vertical-align: middle;

    }


    .badge {

        font-size: 90%;

    }


    @media (max-width: 768px) {

        #tabelaMotoristas {

            font-size: 0.85rem;

        }

    }


    /* =========================================================
       PADRÃO SIS20 — TIPOGRAFIA E DATATABLES
       Aplicado somente à apresentação.
       ========================================================= */

    .content-header h1 {
        font-size: 24px !important;
        line-height: 1.2;
        font-weight: 700;
    }

    .content-header h1 i {
        font-size: 18px !important;
    }

    .content-header small,
    .content-header .text-muted {
        font-size: 12px !important;
        line-height: 1.4;
    }

    .content > .card .card-title {
        font-size: 15px !important;
        line-height: 1.25;
        font-weight: 700;
    }

    .content > .card .card-title i {
        font-size: 13px !important;
    }

    #tabelaMotoristas {
        font-size: 12.5px !important;
    }

    #tabelaMotoristas thead th {
        font-size: 11.5px !important;
        line-height: 1.25;
        font-weight: 700;
    }

    #tabelaMotoristas tbody td {
        font-size: 12.5px !important;
        line-height: 1.35;
        vertical-align: middle;
    }

    #tabelaMotoristas .badge {
        font-size: 11px !important;
        line-height: 1.25;
        font-weight: 700;
    }

    #tabelaMotoristas .btn,
    .content-header .btn {
        font-size: 12px !important;
        line-height: 1.3;
    }

    #tabelaMotoristas .btn i,
    .content-header .btn i {
        font-size: 13px !important;
    }

    .dataTables_wrapper {
        font-size: 12px !important;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info,
    .dataTables_wrapper .dataTables_paginate {
        font-size: 11px !important;
    }

    .dataTables_wrapper .dataTables_length select,
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .paginate_button {
        font-size: 12px !important;
    }

    .content .text-muted {
        font-size: 11px;
    }

    @media (max-width: 767.98px) {
        .content-header h1 {
            font-size: 24px !important;
        }

        .content-header small,
        .content-header .text-muted {
            font-size: 12px !important;
        }

        #tabelaMotoristas {
            font-size: 12.5px !important;
        }

        #tabelaMotoristas thead th {
            font-size: 11.5px !important;
        }

        #tabelaMotoristas tbody td {
            font-size: 12.5px !important;
        }
    }

</style>

@stop



@section('js')

<script>

$(function() {


    $('#tabelaMotoristas').DataTable({

        responsive: true,

        autoWidth: false,

        order: [
            [0, 'desc']
        ],

        language: {

            url: "//cdn.datatables.net/plug-ins/1.13.6/i18n/pt-BR.json"

        }

    });


});

</script>

@stop