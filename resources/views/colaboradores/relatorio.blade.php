@extends('adminlte::page')

@section('title', 'Relatório de Colaboradores')

@section('content_header')
    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
        <div>
            <h1 class="m-0">
                <i class="fas fa-file-alt text-primary mr-2"></i>
                Relatório de Colaboradores
            </h1>

            <small class="text-muted">
                Consulte colaboradores ativos e inativos utilizando os filtros disponíveis.
            </small>
        </div>

        <div class="mt-2 mt-md-0">
            <a
                href="{{ route('acesso.index') }}"
                class="btn btn-secondary btn-sm"
            >
                <i class="fas fa-arrow-left mr-1"></i>
                Voltar
            </a>
        </div>
    </div>
@stop


@section('content')

    {{-- =========================================================
         FILTROS
         ========================================================= --}}

    <div class="card card-primary card-outline mb-3">

        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-filter mr-1"></i>
                Filtros
            </h3>
        </div>

        <form
            method="GET"
            action="{{ route('colaboradores.relatorio') }}"
        >

            <div class="card-body">

                <div class="row">

                    {{-- UNIDADE --}}
                    <div class="col-12 col-md-6 col-lg-3 form-group mb-lg-0">

                        <label for="id_unidade_exercicio">
                            Unidade
                        </label>

                        <select
                            name="id_unidade_exercicio"
                            id="id_unidade_exercicio"
                            class="form-control"
                        >

                            <option value="">
                                Todas as unidades
                            </option>

                            @foreach($unidades as $unidade)

                                <option
                                    value="{{ $unidade->idunidade }}"
                                    {{ request('id_unidade_exercicio') == $unidade->idunidade ? 'selected' : '' }}
                                >
                                    {{ $unidade->unidade }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- CBO --}}
                    <div class="col-12 col-md-6 col-lg-3 form-group mb-lg-0">

                        <label for="codigo">
                            CBO (Cargo)
                        </label>

                        <select
                            name="codigo"
                            id="codigo"
                            class="form-control"
                        >

                            <option value="">
                                Todos os cargos
                            </option>

                            @foreach($cbos as $cbo)

                                <option
                                    value="{{ $cbo->codigo }}"
                                    {{ request('codigo') == $cbo->codigo ? 'selected' : '' }}
                                >
                                    {{ $cbo->descricao }}
                                </option>

                            @endforeach

                        </select>

                    </div>


                    {{-- STATUS --}}
                    <div class="col-12 col-md-6 col-lg-3 form-group mb-lg-0">

                        <label for="ativo">
                            Status
                        </label>

                        <select
                            name="ativo"
                            id="ativo"
                            class="form-control"
                        >

                            <option value="">
                                Todos
                            </option>

                            <option
                                value="1"
                                {{ request('ativo') === '1' ? 'selected' : '' }}
                            >
                                Ativo
                            </option>

                            <option
                                value="0"
                                {{ request('ativo') === '0' ? 'selected' : '' }}
                            >
                                Inativo
                            </option>

                        </select>

                    </div>


                    {{-- CPF --}}
                    <div class="col-12 col-md-6 col-lg-3 form-group mb-0">

                        <label for="cpf">
                            CPF
                        </label>

                        <input
                            type="text"
                            name="cpf"
                            id="cpf"
                            class="form-control"
                            value="{{ request('cpf') }}"
                            maxlength="14"
                            inputmode="numeric"
                            autocomplete="off"
                            placeholder="Digite o CPF"
                        >

                    </div>

                </div>

            </div>


            <div class="card-footer">

                <div class="d-flex flex-wrap justify-content-end">

                    {{-- LIMPAR --}}
                    <a
                        href="{{ route('colaboradores.relatorio') }}"
                        class="btn btn-secondary btn-sm mr-2 mb-2 mb-md-0"
                    >
                        <i class="fas fa-eraser mr-1"></i>
                        Limpar
                    </a>


                    {{-- FILTRAR --}}
                    <button
                        type="submit"
                        class="btn btn-primary btn-sm mr-2 mb-2 mb-md-0"
                    >
                        <i class="fas fa-search mr-1"></i>
                        Filtrar
                    </button>


                    {{-- EXCEL --}}
                    @if(Route::has('colaboradores.relatorio.excel'))

                        <a
                            href="{{ route('colaboradores.relatorio.excel', request()->query()) }}"
                            class="btn btn-success btn-sm mb-2 mb-md-0"
                        >
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </a>

                    @else

                        <button
                            type="button"
                            class="btn btn-success btn-sm mb-2 mb-md-0"
                            disabled
                            title="Exportação Excel ainda não configurada"
                        >
                            <i class="fas fa-file-excel mr-1"></i>
                            Excel
                        </button>

                    @endif

                </div>

            </div>

        </form>

    </div>


    {{-- =========================================================
         RESULTADO
         ========================================================= --}}

    <div class="card card-primary card-outline">

        <div class="card-header">

            <div class="d-flex align-items-center justify-content-between flex-wrap">

                <h3 class="card-title mb-0">
                    <i class="fas fa-users mr-1"></i>
                    Colaboradores
                </h3>

                <div class="card-tools mt-2 mt-md-0">

                    <span class="badge badge-primary px-2 py-1">
                        {{ $colaboradores->count() }} registro(s)
                    </span>

                </div>

            </div>

        </div>


        <div class="card-body">

            <div class="table-responsive">

                <table
                    id="tabelaColaboradores"
                    class="table table-bordered table-striped table-hover w-100"
                >

                    <thead>

                        <tr>

                            <th>
                                Nome
                            </th>

                            <th>
                                CPF
                            </th>

                            <th>
                                CBO (Cargo)
                            </th>

                            <th>
                                Unidade
                            </th>

                            <th class="text-center">
                                Status
                            </th>

                        </tr>

                    </thead>


                    <tbody>

                        @foreach($colaboradores as $colaborador)

                            <tr>

                                {{-- NOME --}}
                                <td>
                                    {{ $colaborador->nome }}
                                </td>


                                {{-- CPF --}}
                                <td
                                    class="cpf-colaborador"
                                    data-cpf="{{ $colaborador->cpf }}"
                                >
                                    {{ $colaborador->cpf ?: '-' }}
                                </td>


                                {{-- CBO --}}
                                <td>
                                    {{ $colaborador->cbo_descricao ?: '-' }}
                                </td>


                                {{-- UNIDADE --}}
                                <td>
                                    {{ $colaborador->unidade ?: '-' }}
                                </td>


                                {{-- STATUS --}}
                                <td
                                    class="text-center status-colaborador"
                                    data-order="{{ (int) $colaborador->ativo }}"
                                >

                                    @if((int) $colaborador->ativo === 1)

                                        <span class="badge badge-success status-badge">
                                            <i class="fas fa-check-circle mr-1"></i>
                                            Ativo
                                        </span>

                                    @else

                                        <span class="badge badge-danger status-badge">
                                            <i class="fas fa-times-circle mr-1"></i>
                                            Inativo
                                        </span>

                                    @endif

                                </td>

                            </tr>

                        @endforeach

                    </tbody>

                </table>

            </div>

        </div>

    </div>

@stop


{{-- =============================================================
     DATATABLES
     ============================================================= --}}

@section('plugins.Datatables', true)
@section('plugins.DatatablesPlugins', true)


@section('js')

<script>

$(function () {

    /*
    |--------------------------------------------------------------------------
    | FORMATA CPF
    |--------------------------------------------------------------------------
    */

    function formatarCPF(value)
    {
        value = String(value || '')
            .replace(/\D/g, '')
            .substring(0, 11);

        if (value.length === 11) {

            return value.replace(
                /(\d{3})(\d{3})(\d{3})(\d{2})/,
                '$1.$2.$3-$4'
            );

        }

        return value;
    }


    /*
    |--------------------------------------------------------------------------
    | MÁSCARA CPF - FILTRO
    |--------------------------------------------------------------------------
    */

    $('#cpf').on('input', function () {

        $(this).val(
            formatarCPF($(this).val())
        );

    });


    /*
    |--------------------------------------------------------------------------
    | FORMATA CPF DA TABELA
    |--------------------------------------------------------------------------
    */

    $('.cpf-colaborador').each(function () {

        const cpf = formatarCPF(
            $(this).data('cpf')
        );

        if (cpf) {

            $(this).text(cpf);

        } else {

            $(this).text('-');

        }

    });


    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    if ($.fn.DataTable) {

        $('#tabelaColaboradores').DataTable({

            responsive: true,

            autoWidth: false,

            pageLength: 10,

            lengthMenu: [
                [10, 25, 50, 100],
                [10, 25, 50, 100]
            ],

            order: [
                [0, 'asc']
            ],

            columnDefs: [
                {
                    targets: 4,
                    orderable: true,
                    searchable: true,
                    className: 'text-center'
                }
            ],

            language: {

                decimal: ',',

                thousands: '.',

                emptyTable:
                    'Nenhum colaborador encontrado.',

                info:
                    'Exibindo _START_ a _END_ de _TOTAL_ registros',

                infoEmpty:
                    'Exibindo 0 a 0 de 0 registros',

                infoFiltered:
                    '(filtrado de _MAX_ registros)',

                lengthMenu:
                    'Exibir _MENU_ registros',

                loadingRecords:
                    'Carregando...',

                processing:
                    'Processando...',

                search:
                    'Pesquisar:',

                zeroRecords:
                    'Nenhum colaborador encontrado.',

                paginate: {

                    first:
                        'Primeiro',

                    last:
                        'Último',

                    next:
                        'Próximo',

                    previous:
                        'Anterior'

                }

            }

        });

    }

});

</script>

@stop


@section('css')

<style>

    /*
    |--------------------------------------------------------------------------
    | TABELA
    |--------------------------------------------------------------------------
    */

    #tabelaColaboradores th {

        white-space: nowrap;

        vertical-align: middle;

    }


    #tabelaColaboradores td {

        vertical-align: middle;

    }


    /*
    |--------------------------------------------------------------------------
    | STATUS
    |--------------------------------------------------------------------------
    */

    .status-badge {

        min-width: 78px;

        display: inline-block;

        padding: 5px 8px;

    }


    /*
    |--------------------------------------------------------------------------
    | CONTADOR
    |--------------------------------------------------------------------------
    */

    .card-tools .badge {

        font-size: 12px;

    }


    /*
    |--------------------------------------------------------------------------
    | DATATABLE
    |--------------------------------------------------------------------------
    */

    .dataTables_wrapper {

        width: 100%;

    }


    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {

        margin-bottom: 12px;

    }


    .dataTables_wrapper .dataTables_filter input {

        margin-left: 6px;

        min-width: 220px;

    }


    .dataTables_wrapper .dataTables_info {

        padding-top: 10px;

    }


    .dataTables_wrapper .dataTables_paginate {

        padding-top: 4px;

    }


    /*
    |--------------------------------------------------------------------------
    | MOBILE
    |--------------------------------------------------------------------------
    */

    @media (max-width: 767.98px) {

        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {

            text-align: left;

            width: 100%;

        }


        .dataTables_wrapper .dataTables_filter input {

            width: calc(100% - 82px);

            min-width: 0;

        }


        .card-footer .btn {

            margin-right: 5px;

        }

    }

</style>

@stop