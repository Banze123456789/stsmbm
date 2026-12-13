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

         INDICADORES

         ========================================================= --}}



    <div class="row kpi-row mb-3">



        {{-- TOTAL --}}

        <div class="col-12 col-md-4 mb-2 mb-md-0">

            <div class="kpi-card kpi-total">

                <div class="kpi-icon">

                    <i class="fas fa-users"></i>

                </div>

                <div class="kpi-content">

                    <div class="kpi-label">TOTAL</div>

                    <div class="kpi-value">{{ $totalColaboradores }}</div>

                    <div class="kpi-caption">Colaboradores encontrados</div>

                </div>

            </div>

        </div>



        {{-- ATIVOS --}}

        <div class="col-12 col-md-4 mb-2 mb-md-0">

            <div class="kpi-card kpi-ativo">

                <div class="kpi-icon">

                    <i class="fas fa-user-check"></i>

                </div>

                <div class="kpi-content">

                    <div class="kpi-label">ATIVOS</div>

                    <div class="kpi-value">{{ $totalAtivos }}</div>

                    <div class="kpi-caption">Colaboradores ativos</div>

                </div>

            </div>

        </div>



        {{-- INATIVOS --}}

        <div class="col-12 col-md-4">

            <div class="kpi-card kpi-inativo">

                <div class="kpi-icon">

                    <i class="fas fa-user-times"></i>

                </div>

                <div class="kpi-content">

                    <div class="kpi-label">INATIVOS</div>

                    <div class="kpi-value">{{ $totalInativos }}</div>

                    <div class="kpi-caption">Colaboradores inativos</div>

                </div>

            </div>

        </div>



    </div>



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

                    <div class="col-12 col-md-6 col-lg form-group mb-lg-0">



                        <label for="id_unidade_exercicio">

                            Unidade

                        </label>



                        <select

                            name="id_unidade_exercicio[]"

                            id="id_unidade_exercicio"

                            class="form-control select2-multiplo"

                            multiple

                            data-placeholder="Todas as unidades"

                        >



                            @foreach($unidades as $unidade)



                                <option

                                    value="{{ $unidade->idunidade }}"

                                    {{ in_array((string) $unidade->idunidade, array_map('strval', (array) request('id_unidade_exercicio', [])), true) ? 'selected' : '' }}

                                >

                                    {{ $unidade->unidade }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    {{-- CBO --}}

                    <div class="col-12 col-md-6 col-lg form-group mb-lg-0">



                        <label for="codigo">

                            CBO (Função)

                        </label>



                        <select

                            name="codigo[]"

                            id="codigo"

                            class="form-control select2-multiplo"

                            multiple

                            data-placeholder="Todos os cargos"

                        >



                            @foreach($cbos as $cbo)



                                <option

                                    value="{{ $cbo->codigo }}"

                                    {{ in_array((string) $cbo->codigo, array_map('strval', (array) request('codigo', [])), true) ? 'selected' : '' }}

                                >

                                    {{ $cbo->codigo }} - {{ $cbo->descricao }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    {{-- FUNÇÃO --}}

                    <div class="col-12 col-md-6 col-lg form-group mb-lg-0">



                        <label for="id_funcao">

                            Função

                        </label>



                        <select

                            name="id_funcao[]"

                            id="id_funcao"

                            class="form-control select2-multiplo"

                            multiple

                            data-placeholder="Todas as funções"

                        >



                            @foreach(($funcoes ?? collect()) as $funcao)



                                <option

                                    value="{{ $funcao->id_funcao }}"

                                    {{ in_array((string) $funcao->id_funcao, array_map('strval', (array) request('id_funcao', [])), true) ? 'selected' : '' }}

                                >

                                    {{ $funcao->descricao }}

                                </option>



                            @endforeach



                        </select>



                    </div>





                    {{-- STATUS --}}

                    <div class="col-12 col-md-6 col-lg form-group mb-lg-0">



                        <label for="ativo">

                            Status

                        </label>



                        <select

                            name="ativo"

                            id="ativo"

                            class="form-control"

                        >



                            <option

                                value="1"

                                {{ request()->has('ativo')

                                    ? (request('ativo') === '1' ? 'selected' : '')

                                    : 'selected' }}

                            >

                                Ativo

                            </option>



                            <option

                                value="0"

                                {{ request('ativo') === '0' ? 'selected' : '' }}

                            >

                                Inativo

                            </option>



                            <option

                                value=""

                                {{ request()->has('ativo') && request('ativo') === '' ? 'selected' : '' }}

                            >

                                Todos

                            </option>



                        </select>



                    </div>





                    {{-- CPF --}}

                    <div class="col-12 col-md-6 col-lg form-group mb-0">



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





                    {{-- CPF SEM PONTUAÇÃO NO EXCEL --}}
                    <div class="custom-control custom-checkbox mr-3 mb-2 mb-md-0 d-flex align-items-center">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="cpf_sem_pontuacao"
                            name="cpf_sem_pontuacao"
                            value="1"
                            {{ request()->boolean('cpf_sem_pontuacao') ? 'checked' : '' }}
                        >
                        <label
                            class="custom-control-label"
                            for="cpf_sem_pontuacao"
                            style="font-size: 12px; font-weight: 500; cursor: pointer;"
                        >
                            CPF sem pontuação
                        </label>
                    </div>

                    {{-- EXCEL --}}

                    @if(Route::has('colaboradores.relatorio.excel'))



                        <a

                            id="btnExcelColaboradores"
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

                        {{ $totalColaboradores }} registro(s)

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

                                CBO&#x20;

                            </th>



                            <th>

                                Função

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





                                {{-- CBO / CARGO --}}

                                <td>

                                    @if(!empty($colaborador->codigo))

                                        {{ $colaborador->codigo }} -

                                    @endif

                                    {{ $colaborador->cbo_descricao ?: '-' }}

                                    {{-- @if(!empty($colaborador->funcao_descricao))

                                        ({{ $colaborador->funcao_descricao }})

                                    @endif --}}

                                </td>





                                {{-- FUNÇÃO --}}

                                <td>

                                    {{ $colaborador->funcao_descricao ?: '-' }}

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

@section('plugins.Select2', true)





@section('js')



<script>



$(function () {



    /*

    |--------------------------------------------------------------------------

    | SELECT2 - MULTISELECT DOS FILTROS

    |--------------------------------------------------------------------------

    */



    if ($.fn.select2) {



        $('.select2-multiplo').select2({

            width: '100%',

            closeOnSelect: false,

            allowClear: true,

            placeholder: function () {

                return $(this).data('placeholder');

            },

            language: {

                noResults: function () {

                    return 'Nenhuma opção encontrada';

                },

                searching: function () {

                    return 'Pesquisando...';

                }

            }

        });



    }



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

                    targets: 5,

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




    /*
    |--------------------------------------------------------------------------
    | EXPORTAÇÃO EXCEL - CPF SEM PONTUAÇÃO
    |--------------------------------------------------------------------------
    */

    function atualizarLinkExcel() {
        const linkExcel = $('#btnExcelColaboradores');

        if (!linkExcel.length) {
            return;
        }

        const url = new URL(linkExcel.attr('href'), window.location.origin);

        if ($('#cpf_sem_pontuacao').is(':checked')) {
            url.searchParams.set('cpf_sem_pontuacao', '1');
        } else {
            url.searchParams.delete('cpf_sem_pontuacao');
        }

        linkExcel.attr('href', url.toString());
    }

    $('#cpf_sem_pontuacao').on('change', atualizarLinkExcel);

    atualizarLinkExcel();

});



</script>



@stop









{{-- =========================================================

     VISUAL SIS20 — FUTURISTA / COMPACTO

     Somente apresentação: não altera rotas, filtros ou JS.

     ========================================================= --}}

@section('css')

<style>

    /* =========================================================

       PADRÃO SIS20 — MODERNO, COMPACTO E LEGÍVEL

       ========================================================= */



    .content-header h1,

    .content-header .h1 {

        font-size: 24px;

        font-weight: 600;

        line-height: 1.2;

        margin-bottom: 2px !important;

    }



    .content-header small {

        font-size: 12px;

    }



    .content-header .btn {

        height: 34px;

        min-height: 34px;

        padding: 7px 12px;

        font-size: 12px;

        border-radius: 5px;

    }



    /* =========================================================

       CARDS KPI — TOTAL / ATIVOS / INATIVOS

       ========================================================= */



    .kpi-card {

        min-height: 88px;

        height: 88px;

        border-radius: 8px;

        background: #fff;

        border: 1px solid rgba(0, 0, 0, .06);

        box-shadow: 0 1px 5px rgba(0, 0, 0, .06);

        display: flex;

        align-items: center;

        padding: 12px 14px;

        position: relative;

        overflow: hidden;

    }



    .kpi-card::before {

        content: "";

        position: absolute;

        left: 0;

        top: 0;

        bottom: 0;

        width: 4px;

        background: #007bff;

    }



    .kpi-card.kpi-ativo::before {

        background: #28a745;

    }



    .kpi-card.kpi-inativo::before {

        background: #dc3545;

    }



    .kpi-icon {

        width: 42px;

        height: 42px;

        min-width: 42px;

        border-radius: 7px;

        display: flex;

        align-items: center;

        justify-content: center;

        margin-right: 12px;

        font-size: 17px;

        background: #eaf2ff;

        color: #007bff;

    }



    .kpi-ativo .kpi-icon {

        background: #eaf7ed;

        color: #28a745;

    }



    .kpi-inativo .kpi-icon {

        background: #fbeaec;

        color: #dc3545;

    }



    .kpi-content {

        min-width: 0;

        line-height: 1;

    }



    .kpi-label {

        font-size: 11px;

        font-weight: 700;

        letter-spacing: .35px;

        margin-bottom: 4px;

        color: #6c757d;

    }



    .kpi-value {

        font-size: 24px;

        line-height: 1;

        font-weight: 700;

        color: #343a40;

    }



    .kpi-caption {

        margin-top: 5px;

        font-size: 10.5px;

        line-height: 1.1;

        color: #8a9299;

        white-space: nowrap;

        overflow: hidden;

        text-overflow: ellipsis;

    }



    .kpi-row {

        margin-left: -5px;

        margin-right: -5px;

    }



    .kpi-row > [class*="col-"] {

        padding-left: 5px;

        padding-right: 5px;

    }



    .card.card-outline {

        border-radius: 8px;

        overflow: hidden;

        margin-bottom: 10px !important;

        box-shadow: 0 1px 4px rgba(0,0,0,.05);

    }



    .card.card-outline .card-header {

        min-height: 43px;

        padding: 10px 12px;

        display: flex;

        align-items: center;

        background: linear-gradient(180deg, #ffffff 0%, #f8fbff 100%);

    }



    .card.card-outline .card-title {

        font-size: 15px;

        font-weight: 600;

        margin: 0;

    }



    .card.card-outline .card-title i {

        font-size: 11px;

    }



    /* Filtros */

    .card.card-outline form .card-body {

        padding: 11px 12px 8px;

    }



    .card.card-outline label {

        font-size: 12px;

        font-weight: 600;

        margin-bottom: 4px;

    }



    .card.card-outline .form-control {

        height: 35px;

        min-height: 35px;

        padding: 6px 9px;

        font-size: 12px;

        border-radius: 5px;

    }



    .card.card-outline .form-group {

        margin-bottom: 8px;

    }



    .card.card-outline form .card-footer {

        min-height: 49px;

        padding: 7px 12px;

        background: #fff;

        border-top: 1px solid rgba(0,0,0,.06);

    }



    .card.card-outline .card-footer .btn {

        height: 34px;

        min-height: 34px;

        padding: 7px 12px;

        font-size: 12px;

        border-radius: 5px;

    }



    /* Resultado */

    .card.card-outline > .card-body {

        padding: 10px 12px 12px;

    }



    .card-tools .badge {

        font-size: 11px;

        font-weight: 600;

        padding: 5px 8px !important;

        border-radius: 4px;

    }



    #tabelaColaboradores {

        margin-bottom: 0 !important;

        font-size: 12.5px;

    }



    #tabelaColaboradores th {

        white-space: nowrap;

        vertical-align: middle;

        padding: 7px 8px;

        font-size: 11.5px;

        font-weight: 600;

        background: #f3f7fb;

    }



    #tabelaColaboradores td {

        vertical-align: middle;

        padding: 7px 8px;

        line-height: 1.25;

    }



    #tabelaColaboradores tbody tr:hover {

        background: #f5f9ff;

    }



    .status-badge {

        min-width: 68px;

        display: inline-block;

        padding: 4px 7px;

        font-size: 11px;

        line-height: 1.2;

        border-radius: 4px;

    }



    /* Select2 — filtros múltiplos */

    .select2-container--default .select2-selection--multiple {

        min-height: 35px;

        height: auto;

        border: 1px solid #ced4da;

        border-radius: 5px;

        padding: 2px 5px;

        font-size: 12px;

    }



    .select2-container--default.select2-container--focus

    .select2-selection--multiple {

        border-color: #80bdff;

        box-shadow: 0 0 0 .1rem rgba(0,123,255,.15);

    }



    .select2-container--default .select2-selection--multiple

    .select2-selection__choice {

        background-color: #e8f1ff;

        border: 1px solid #b8d3ff;

        color: #1f4f8a;

        border-radius: 4px;

        padding: 2px 6px 2px 20px;

        margin-top: 3px;

        font-size: 11px;

    }



    .select2-container--default .select2-selection--multiple

    .select2-selection__choice__remove {

        color: #1f4f8a;

        border-right: 0;

        padding: 0 4px;

    }



    .select2-container--default .select2-search--inline

    .select2-search__field {

        font-size: 11px;

        margin-top: 5px;

    }



    .select2-dropdown {

        font-size: 12.5px;

    }



    .select2-results__option {

        padding: 7px 9px;

    }



    .select2-container--default

    .select2-results__option--highlighted[aria-selected] {

        background-color: #007bff;

    }



    /* Filtros */

    .card.card-outline form .card-body .form-group {

        margin-bottom: 6px;

    }



    .card.card-outline form .card-body label {

        font-size: 12px;

        font-weight: 600;

        margin-bottom: 4px;

    }



    /* DataTables */

    .dataTables_wrapper {

        width: 100%;

        font-size: 11px;

    }



    .dataTables_wrapper .dataTables_length,

    .dataTables_wrapper .dataTables_filter {

        margin-bottom: 8px;

        font-size: 12px;

    }



    .dataTables_wrapper .dataTables_length select,

    .dataTables_wrapper .dataTables_filter input {

        height: 32px;

        padding: 5px 8px;

        font-size: 11px;

        border-radius: 4px;

    }



    .dataTables_wrapper .dataTables_filter input {

        margin-left: 5px;

        min-width: 190px;

    }



    .dataTables_wrapper .dataTables_info {

        padding-top: 8px;

        font-size: 11px;

    }



    .dataTables_wrapper .dataTables_paginate {

        padding-top: 3px;

        font-size: 11px;

    }



    .dataTables_wrapper .dataTables_paginate .paginate_button {

        padding: 4px 8px !important;

    }



    @media (max-width: 767.98px) {



        .kpi-card {

            height: 82px;

            min-height: 82px;

        }



        .kpi-value {

            font-size: 21px;

        }



        .kpi-caption {

            font-size: 9.5px;

        }

        .content-header .btn {

            margin-top: 5px;

        }



        .card.card-outline form .card-footer > div {

            justify-content: flex-start !important;

        }



        .dataTables_wrapper .dataTables_length,

        .dataTables_wrapper .dataTables_filter {

            text-align: left;

            width: 100%;

        }



        .dataTables_wrapper .dataTables_filter input {

            width: calc(100% - 78px);

            min-width: 0;

        }



        .card-footer .btn {

            margin-right: 5px;

            margin-bottom: 3px;

        }

    }

</style>



@stop
