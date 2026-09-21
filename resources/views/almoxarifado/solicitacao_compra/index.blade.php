@extends('adminlte::page')

@section('title', 'Solicitação de Compra')

@section('content_header')

<div class="d-flex justify-content-between align-items-center">

    <div>

        <h1>

            <i class="fas fa-shopping-cart text-primary"></i>

            Solicitação de Compra

        </h1>
   
        <small class="text-muted">

            Competência:
            {{ str_pad($mes, 2, '0', STR_PAD_LEFT) }}/{{ $ano }}

            | Análise baseada nas saídas do almoxarifado

        </small>

    </div>

</div>

@stop

@section('content')

{{-- FILTRO --}}

<div class="card card-outline card-primary shadow-sm mb-3">

    <div class="card-header">

        <form method="GET"
              action="{{ route('almoxarifado.solicitacao-compra.index') }}">

            <div class="row">

                <div class="col-md-3">

                    <label>Mês</label>

                    <select name="mes"
                            class="form-control">

                        @for($i = 1; $i <= 12; $i++)

                            <option value="{{ $i }}"
                                {{ $mes == $i ? 'selected' : '' }}>

                                {{ str_pad($i, 2, '0', STR_PAD_LEFT) }}

                            </option>

                        @endfor

                    </select>

                </div>

                <div class="col-md-3">

                    <label>Ano</label>

                    <select name="ano"
                            class="form-control">

                        @for(
                            $i = date('Y') - 2;
                            $i <= date('Y');
                            $i++
                        )

                            <option value="{{ $i }}"
                                {{ $ano == $i ? 'selected' : '' }}>

                                {{ $i }}

                            </option>

                        @endfor

                    </select>

                </div>

                <div class="col-md-4">

                    <label>Unidade</label>

                    <select name="idunidade"
                            class="form-control select2">

                        <option value="">
                            Todas as unidades
                        </option>

                        @foreach($unidades as $unidade)

                            <option value="{{ $unidade->idunidade }}"
                                {{ request('idunidade') == $unidade->idunidade ? 'selected' : '' }}>

                                {{ $unidade->unidade }}

                            </option>

                        @endforeach

                    </select>

                </div>

                <div class="col-md-2 d-flex align-items-end mt-3 mt-md-0">

                    <button type="submit"
                            class="btn btn-primary btn-block">

                        <i class="fas fa-search mr-1"></i>

                        Filtrar

                    </button>

                </div>

            </div>

        </form>

    </div>

</div>

{{-- FORM GERAÇÃO --}}

<form method="POST"
      action="{{ route('almoxarifado.solicitacao-compra.gerar') }}">

    @csrf

    <input type="hidden"
           name="mes"
           value="{{ $mes }}">

    <input type="hidden"
           name="ano"
           value="{{ $ano }}">

    <div class="card card-outline card-primary shadow-sm">

        <div class="card-header d-flex justify-content-between align-items-center">

            <h5 class="mb-0">

                <i class="fas fa-list mr-1"></i>

                Distribuição por Unidade

            </h5>

            <button type="button"
                    class="btn btn-success btn-sm"
                    data-toggle="modal"
                    data-target="#modalAdicionarMaterial">

                <i class="fas fa-plus mr-1"></i>

                Adicionar Material

            </button>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-striped table-hover mb-0">

                    <thead class="bg-primary text-white">

                        <tr>

                            <th>
                                Material
                            </th>

                            <th>
                                Marca
                            </th>

                            <th>
                                Modelo
                            </th>

                            <th>
                                Unidade
                            </th>

                            <th>
                                Centro Custo
                            </th>

                            <th class="text-center">
                                Histórico
                            </th>

                            <th class="text-center">
                                Solicitar
                            </th>
                              <th class="text-center">
                                Estoque
                            </th>

                            <th class="text-center">
                                %
                            </th>

                            <th class="text-center">
                                Situação
                            </th>

                            <th class="text-center"
                                width="120">
                                Ações
                            </th>

                        </tr>

                    </thead>

                    <tbody id="tabela-distribuicao">

                        @forelse($dados as $key => $item)

                            <tr data-material="{{ $item->id }}"
                                data-origem="AUTOMATICO">

                                <td>

                                    {{ $item->nome }}

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][material_id]"
                                           value="{{ $item->id }}">

                                    <input type="hidden"
                                           class="origem"
                                           name="distribuicao[{{ $key }}][origem]"
                                           value="AUTOMATICO">

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][quantidade]"
                                           value="{{ $item->quantidade }}">

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][nome]"
                                           value="{{ $item->nome }}">

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][marca]"
                                           value="{{ $item->marca }}">

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][modelo]"
                                           value="{{ $item->modelo }}">

                                </td>

                                <td>

                                    {{ $item->marca ?? '-' }}

                                </td>

                                <td>

                                    {{ $item->modelo ?? '-' }}

                                </td>

                                <td>

                                    {{ $item->unidade }}

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][unidade]"
                                           value="{{ $item->unidade }}">

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][idunidade]"
                                           value="{{ $item->idunidade ?? '' }}">

                                </td>

                                <td>

                                    {{ $item->centro_custo ?? '-' }}

                                    <input type="hidden"
                                           name="distribuicao[{{ $key }}][centro_custo]"
                                           value="{{ $item->centro_custo }}">

                                </td>

                                <td class="text-center">

                                    {{ $item->quantidade }}

                                </td>

                                <td class="text-center">

                                    <input type="number"
                                           class="form-control form-control-sm quantidade-solicitada mx-auto"
                                           name="distribuicao[{{ $key }}][quantidade_solicitada]"
                                           value="{{ $item->quantidade }}"
                                           min="0"
                                           style="width: 90px;">

                                </td>

                                <td class="text-center">

                                    {{ number_format(
                                        $item->estoque ?? 0,
                                        0,
                                        ',',
                                        '.'
                                    ) }}

                                </td>

                                <td class="text-center">

                                    <span class="badge badge-info percentual">

                                        {{ number_format(
                                            $item->percentual ?? 0,
                                            2,
                                            ',',
                                            '.'
                                        ) }} %

                                    </span>

                                    <input type="hidden"
                                           class="percentual-input"
                                           name="distribuicao[{{ $key }}][percentual]"
                                           value="{{ $item->percentual ?? 0 }}">

                                </td>

                                <td class="text-center">

                                    <span class="badge badge-primary badge-origem">

                                        <i class="fas fa-robot"></i>

                                        Automático

                                    </span>

                                </td>

                                <td class="text-center">

                                    <button type="button"
                                            class="btn btn-warning btn-sm btn-alterar"
                                            title="Alterar quantidade">

                                        <i class="fas fa-edit"></i>

                                    </button>

                                    <button type="button"
                                            class="btn btn-danger btn-sm btn-remover"
                                            title="Excluir item">

                                        <i class="fas fa-trash"></i>

                                    </button>

                                </td>

                            </tr>

                        @empty

                            <tr id="linha-vazia">

                                <td colspan="11"
                                    class="text-center py-5">

                                    <i class="fas fa-folder-open fa-3x text-secondary mb-3"></i>

                                    <h5>

                                        Nenhuma saída encontrada no período.

                                    </h5>

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

        </div>

        <div class="card-footer">

            <div class="d-flex justify-content-end">

                <button type="submit"
                        class="btn btn-success">

                    <i class="fas fa-shopping-cart mr-1"></i>

                    Gerar Solicitação de Compra

                </button>

            </div>

        </div>

    </div>

</form>

{{-- MODAL ADICIONAR MATERIAL --}}

<div class="modal fade"
     id="modalAdicionarMaterial"
     tabindex="-1"
     role="dialog"
     aria-hidden="true">

    <div class="modal-dialog modal-lg"
         role="document">

        <div class="modal-content">

            <div class="modal-header bg-primary">

                <h5 class="modal-title text-white">

                    <i class="fas fa-plus mr-1"></i>

                    Adicionar Material

                </h5>

                <button type="button"
                        class="close text-white"
                        data-dismiss="modal"
                        aria-label="Close">

                    <span aria-hidden="true">
                        &times;
                    </span>

                </button>

            </div>

            <div class="modal-body">

                <div class="row">

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Material
                            </label>

                            <select id="materialNovo"
                                    class="form-control select2-modal"
                                    style="width:100%">

                                <option value="">
                                    Digite ou selecione
                                </option>

                                {{-- TODOS OS MATERIAIS ATIVOS --}}

                                @foreach($materiais as $material)

                                    @php

                                        $descricaoMaterial = collect([
                                            $material->nome,
                                            $material->marca,
                                            $material->modelo,
                                        ])
                                        ->filter(function ($valor) {
                                            return filled($valor);
                                        })
                                        ->implode(' - ');

                                    @endphp

                                    <option value="{{ $material->id }}"
                                            data-nome="{{ $material->nome }}"
                                            data-marca="{{ $material->marca }}"
                                            data-modelo="{{ $material->modelo }}"
                                            data-estoque="{{ $material->estoque_atual ?? 0 }}">

                                        {{ $descricaoMaterial }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Unidade
                            </label>

                            <select id="unidadeNova"
                                    class="form-control select2-modal"
                                    style="width:100%">

                                <option value="">
                                    Digite ou selecione a unidade
                                </option>

                                @foreach($unidades as $unidade)

                                    <option value="{{ $unidade->idunidade }}"
                                            data-nome="{{ $unidade->unidade }}"
                                            data-centro="{{ $unidade->centro_custo }}">

                                        {{ $unidade->unidade }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Centro de Custo
                            </label>

                            <input type="text"
                                   id="centroCustoNovo"
                                   class="form-control"
                                   readonly>

                        </div>

                    </div>

                    <div class="col-md-6">

                        <div class="form-group">

                            <label>
                                Quantidade
                            </label>

                            <input type="number"
                                   id="quantidadeNova"
                                   class="form-control"
                                   min="1">

                        </div>

                    </div>

                </div>

            </div>

            <div class="modal-footer">

                <button type="button"
                        class="btn btn-secondary"
                        data-dismiss="modal">

                    Cancelar

                </button>

                <button type="button"
                        class="btn btn-success"
                        id="confirmarAdicionarMaterial">

                    <i class="fas fa-plus mr-1"></i>

                    Adicionar

                </button>

            </div>

        </div>

    </div>

</div>

@stop

@section('css')

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
      rel="stylesheet">

<style>

    .table td,
    .table th {
        vertical-align: middle;
    }

    .btn-sm {
        margin: 2px;
    }

    .select2-container {
        width: 100% !important;
    }

    .linha-excluida {
        background-color: #f8d7da !important;
        opacity: 0.6;
    }

</style>

@stop

@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>

$(document).ready(function(){

    let contadorManual = 1;

    /*
    |--------------------------------------------------------------------------
    | Inicialização do Select2
    |--------------------------------------------------------------------------
    */

    if($.fn.select2){

        $('.select2').select2({

            placeholder: 'Digite para pesquisar',

            allowClear: true,

            language: {
                noResults: () => 'Nenhum registro encontrado'
            }

        });

        $('.select2-modal').select2({

            dropdownParent: $('#modalAdicionarMaterial'),

            placeholder: 'Digite para pesquisar',

            allowClear: true,

            language: {
                noResults: () => 'Nenhum registro encontrado'
            }

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Preencher Centro de Custo
    |--------------------------------------------------------------------------
    */

    $('#unidadeNova').on('change', function(){

        let optionSelected = $(this).find('option:selected');

        let centro =
            optionSelected.data('centro') || '';

        $('#centroCustoNovo').val(centro);

    });

    /*
    |--------------------------------------------------------------------------
    | Adicionar Material Manualmente
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'click',
        '#confirmarAdicionarMaterial',
        function(){

            let materialElem =
                $('#materialNovo option:selected');

            let unidadeElem =
                $('#unidadeNova option:selected');

            let quantidade =
                $('#quantidadeNova').val();

            if(
                !materialElem.val() ||
                !unidadeElem.val() ||
                !quantidade ||
                quantidade <= 0
            ){

                Swal.fire({

                    icon: 'warning',

                    title: 'Atenção',

                    text:
                        'Selecione o material, a unidade e informe uma quantidade válida.'

                });

                return;

            }

            /*
            |--------------------------------------------------------------------------
            | Remove mensagem de lista vazia
            |--------------------------------------------------------------------------
            */

            $('#linha-vazia').remove();

            let indice =
                'manual_' + contadorManual++;

            let idMaterial =
                materialElem.val();

            let nomeMaterial =
                materialElem.data('nome') ||
                materialElem.text().trim();

            let marca =
                materialElem.data('marca') || '-';

            let modelo =
                materialElem.data('modelo') || '-';

            let estoque =
                materialElem.data('estoque') || 0;

            let idUnidade =
                unidadeElem.val();

            let nomeUnidade =
                unidadeElem.data('nome') ||
                unidadeElem.text().trim();

            let centro =
                unidadeElem.data('centro') || '';

            let linha = `

                <tr data-material="${idMaterial}"
                    data-origem="MANUAL">

                    <td>

                        ${nomeMaterial}

                        <input type="hidden"
                               name="distribuicao[${indice}][material_id]"
                               value="${idMaterial}">

                        <input type="hidden"
                               class="origem"
                               name="distribuicao[${indice}][origem]"
                               value="MANUAL">

                        <input type="hidden"
                               name="distribuicao[${indice}][quantidade]"
                               value="${quantidade}">

                        <input type="hidden"
                               name="distribuicao[${indice}][nome]"
                               value="${nomeMaterial}">

                        <input type="hidden"
                               name="distribuicao[${indice}][marca]"
                               value="${marca}">

                        <input type="hidden"
                               name="distribuicao[${indice}][modelo]"
                               value="${modelo}">

                    </td>

                    <td>
                        ${marca}
                    </td>

                    <td>
                        ${modelo}
                    </td>

                    <td>

                        ${nomeUnidade}

                        <input type="hidden"
                               name="distribuicao[${indice}][unidade]"
                               value="${nomeUnidade}">

                        <input type="hidden"
                               name="distribuicao[${indice}][idunidade]"
                               value="${idUnidade}">

                    </td>

                    <td>

                        ${centro || '-'}

                        <input type="hidden"
                               name="distribuicao[${indice}][centro_custo]"
                               value="${centro}">

                    </td>

                    <td class="text-center">
                        0
                    </td>

                    <td class="text-center">

                        <input type="number"
                               class="form-control form-control-sm quantidade-solicitada mx-auto"
                               name="distribuicao[${indice}][quantidade_solicitada]"
                               value="${quantidade}"
                               min="0"
                               style="width:90px;">

                    </td>

                    <td class="text-center">

                        ${Number(estoque).toLocaleString(
                            'pt-BR',
                            {
                                maximumFractionDigits: 0
                            }
                        )}

                    </td>

                    <td class="text-center">

                        <span class="badge badge-info percentual">
                            0,00 %
                        </span>

                        <input type="hidden"
                               class="percentual-input"
                               name="distribuicao[${indice}][percentual]"
                               value="0">

                    </td>

                    <td class="text-center">

                        <span class="badge badge-success badge-origem">

                            <i class="fas fa-plus"></i>

                            Manual

                        </span>

                    </td>

                    <td class="text-center">

                        <button type="button"
                                class="btn btn-warning btn-sm btn-alterar"
                                title="Alterar quantidade">

                            <i class="fas fa-edit"></i>

                        </button>

                        <button type="button"
                                class="btn btn-danger btn-sm btn-remover"
                                title="Excluir item">

                            <i class="fas fa-trash"></i>

                        </button>

                    </td>

                </tr>

            `;

            $('#tabela-distribuicao').append(linha);

            recalcularPercentuais();

            /*
            |--------------------------------------------------------------------------
            | Resetar modal
            |--------------------------------------------------------------------------
            */

            $('#materialNovo, #unidadeNova')
                .val(null)
                .trigger('change');

            $('#quantidadeNova, #centroCustoNovo')
                .val('');

            $('#modalAdicionarMaterial')
                .modal('hide');

        }
    );

    /*
    |--------------------------------------------------------------------------
    | Eventos na Tabela
    |--------------------------------------------------------------------------
    */

    $(document).on(
        'change keyup',
        '.quantidade-solicitada',
        function(){

            recalcularPercentuais();

        }
    );

    $(document).on(
        'click',
        '.btn-alterar',
        function(){

            let linha =
                $(this).closest('tr');

            linha
                .find('.quantidade-solicitada')
                .focus()
                .select();

        }
    );

    $(document).on(
        'click',
        '.btn-remover',
        function(){

            let linha =
                $(this).closest('tr');

            Swal.fire({

                title: 'Excluir item?',

                text:
                    'O item será marcado como excluído na solicitação.',

                icon: 'warning',

                showCancelButton: true,

                confirmButtonText: 'Excluir',

                cancelButtonText: 'Cancelar'

            }).then((result) => {

                if(result.isConfirmed){

                    linha
                        .find('.quantidade-solicitada')
                        .val(0);

                    linha
                        .find('.origem')
                        .val('EXCLUIDO');

                    linha.attr(
                        'data-origem',
                        'EXCLUIDO'
                    );

                    linha.addClass(
                        'linha-excluida'
                    );

                    linha
                        .find('.badge-origem')
                        .removeClass()
                        .addClass(
                            'badge badge-danger badge-origem'
                        )
                        .html(
                            '<i class="fas fa-trash"></i> Excluído'
                        );

                    recalcularPercentuais();

                }

            });

        }
    );

    /*
    |--------------------------------------------------------------------------
    | Função de Recálculo de Percentuais
    |--------------------------------------------------------------------------
    */

    function recalcularPercentuais(){

        let totais = {};

        /*
        |--------------------------------------------------------------------------
        | 1ª Passagem
        |--------------------------------------------------------------------------
        | Soma os totais por NOME do material descartando excluídos.
        | Assim, marcas/modelos diferentes com o mesmo nome participam
        | do mesmo cálculo percentual.
        |--------------------------------------------------------------------------
        */

        $('#tabela-distribuicao tr').each(function(){

            let linha =
                $(this);

            if(
                linha.attr('data-origem') ===
                'EXCLUIDO'
            ) {
                return;
            }

            let nome =
                linha.find(
                    'input[name$="[nome]"]'
                ).val() || '';

            nome =
                nome.trim().toUpperCase();

            let quantidade =
                parseInt(
                    linha
                        .find('.quantidade-solicitada')
                        .val()
                ) || 0;

            if(nome){

                totais[nome] =
                    (
                        totais[nome] || 0
                    ) + quantidade;

            }

        });

        /*
        |--------------------------------------------------------------------------
        | 2ª Passagem
        |--------------------------------------------------------------------------
        | Aplica as porcentagens por linha.
        |--------------------------------------------------------------------------
        */

        $('#tabela-distribuicao tr').each(function(){

            let linha =
                $(this);

            if(
                linha.attr('data-origem') ===
                'EXCLUIDO'
            ){

                linha
                    .find('.percentual')
                    .html('0,00 %');

                linha
                    .find('.percentual-input')
                    .val('0.00');

                return;

            }

            let nome =
                linha.find(
                    'input[name$="[nome]"]'
                ).val() || '';

            nome =
                nome.trim().toUpperCase();

            let quantidade =
                parseInt(
                    linha
                        .find('.quantidade-solicitada')
                        .val()
                ) || 0;

            let total =
                totais[nome] || 0;

            let percentual =
                total > 0
                    ? (quantidade / total) * 100
                    : 0;

            linha
                .find('.percentual')
                .html(
                    percentual
                        .toFixed(2)
                        .replace('.', ',')
                    + ' %'
                );

            linha
                .find('.percentual-input')
                .val(
                    percentual.toFixed(2)
                );

        });

    }

    /*
    |--------------------------------------------------------------------------
    | Inicialização
    |--------------------------------------------------------------------------
    */

    recalcularPercentuais();

});

</script>

@if(session('success'))

<script>

Swal.fire({

    toast: true,

    position: 'top-end',

    icon: 'success',

    title: "{{ session('success') }}",

    showConfirmButton: false,

    timer: 3000

});

</script>

@endif

@if(session('error'))

<script>

Swal.fire({

    icon: 'error',

    title: 'Erro',

    text: "{{ session('error') }}"

});

</script>

@endif

@stop