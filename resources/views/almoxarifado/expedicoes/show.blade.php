@extends('adminlte::page')

@section('title', 'Expedição')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>
            <i class="fas fa-dolly-flatbed text-primary"></i>
            Expedição Nº {{ $expedicao->id }}
        </h1>

        <small class="text-muted">
            Solicitação Nº {{ $solicitacao->numero }}
        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ route('almoxarifado.expedicoes.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


<div class="row">


    <div class="col-12">


        <div class="card card-outline card-primary shadow-sm">


            <div class="card-header">

                <h5 class="mb-0">

                    <i class="fas fa-info-circle"></i>

                    Dados da Solicitação

                </h5>

            </div>


            <div class="card-body">


                <div class="row">


                    <div class="col-12 col-md-2 mb-3">

                        <strong>Número</strong>

                        <br>

                        {{ $solicitacao->numero }}

                    </div>


                    <div class="col-12 col-md-4 mb-3">

                        <strong>Unidade</strong>

                        <br>

                        {{ optional($solicitacao->unidade)->unidade }}

                    </div>


                    <div class="col-12 col-md-3 mb-3">

                        <strong>Solicitante</strong>

                        <br>

                        {{ optional($solicitacao->solicitante)->name }}

                    </div>


                    <div class="col-12 col-md-3 mb-3">

                        <strong>Status</strong>

                        <br>


                        @switch($expedicao->status)

                            @case('Pendente')

                                <span class="badge badge-warning">
                                    Pendente
                                </span>

                            @break


                            @case('Separando')

                                <span class="badge badge-primary">
                                    Separando
                                </span>

                            @break


                            @case('Separada')

                                <span class="badge badge-info">
                                    Separada
                                </span>

                            @break


                            @case('Entregue')

                                <span class="badge badge-success">
                                    Entregue
                                </span>

                            @break


                            @default

                                <span class="badge badge-secondary">
                                    {{ $expedicao->status }}
                                </span>

                        @endswitch


                    </div>


                </div>


                @if($solicitacao->observacao)

                <hr>

                <strong>

                    Observação

                </strong>

                <br>

                {{ $solicitacao->observacao }}

                @endif


            </div>


        </div>


    </div>


</div>



<div class="card card-outline card-success shadow-sm">


    <div class="card-header">


        <h5 class="mb-0">

            <i class="fas fa-boxes"></i>

            Materiais para Separação

        </h5>


    </div>


    <div class="card-body p-0">


        <div class="table-responsive">


            <table class="table table-bordered table-hover mb-0">


                <thead class="bg-primary">


                    <tr>


                        <th>

                            Material

                        </th>


                        <th width="120" class="text-center">

                            Aprovado

                        </th>


                        <th width="120" class="text-center">

                            Entregue

                        </th>


                        <th width="120" class="text-center">

                            Saldo

                        </th>


                        <th width="150" class="text-center">

                            Separar

                        </th>


                    </tr>


                </thead>


                <tbody>


                @php

                    $totalAprovado = 0;

                    $totalEntregue = 0;

                @endphp


                @foreach($expedicao->itens as $item)


                    @php

                        $saldo = $item->material->saldoAtual();

                        $totalAprovado += $item->quantidade_separada;

                        $totalEntregue += $item->quantidade_entregue;

                    @endphp


                    <tr>


                        <td>


                            {{ $item->material->codigo }}

                            -

                            {{ $item->material->nome }}


                        </td>


                        <td class="text-center">

                            {{ $item->quantidade_separada }}

                        </td>


                        <td class="text-center">

                            {{ $item->quantidade_entregue }}

                        </td>


                        <td class="text-center">


                            @if($saldo <= 0)

                                <span class="badge badge-danger">

                                    {{ $saldo }}

                                </span>

                            @elseif($saldo < $item->quantidade_separada)

                                <span class="badge badge-warning">

                                    {{ $saldo }}

                                </span>

                            @else

                                <span class="badge badge-success">

                                    {{ $saldo }}

                                </span>

                            @endif


                        </td>


                        <td>


                            <input
                                type="number"
                                class="form-control quantidade-separar text-center"
                                value="{{ $item->quantidade_separada }}"
                                min="0"
                                max="{{ $saldo }}"
                                data-saldo="{{ $saldo }}"
                                data-aprovado="{{ $item->quantidade_separada }}">


                        </td>


                    </tr>


                @endforeach


                </tbody>


            </table>


        </div>


    </div>


</div>



<div class="row mt-3">


    <div class="col-12 col-md-4 mb-3">

        <div class="card card-outline card-primary">

            <div class="card-body">

                <strong>Total Aprovado</strong>

                <h3>

                    {{ $totalAprovado }}

                </h3>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4 mb-3">

        <div class="card card-outline card-info">

            <div class="card-body">

                <strong>Total Entregue</strong>

                <h3>

                    {{ $totalEntregue }}

                </h3>

            </div>

        </div>

    </div>


    <div class="col-12 col-md-4 mb-3">

        <div class="card card-outline card-success">

            <div class="card-body">

                <strong>Status</strong>

                <h3>

                    {{ $expedicao->status }}

                </h3>

            </div>

        </div>

    </div>


</div>



<div class="card shadow-sm">


    <div class="card-footer">


        <div class="row">


            <div class="col-12 col-md-6 mb-2">


                <a
                    href="{{ route('almoxarifado.expedicoes.index') }}"
                    class="btn btn-secondary">

                    <i class="fas fa-arrow-left"></i>

                    Voltar

                </a>


            </div>



            <div class="col-12 col-md-6 text-md-right">


                @if($expedicao->status == 'Pendente')


                    <form
                        method="POST"
                        action="{{ route('almoxarifado.expedicoes.update',$expedicao->id) }}">

                        @csrf

                        @method('PUT')

                        <input
                            type="hidden"
                            name="acao"
                            value="separar">


                        <button class="btn btn-primary">

                            <i class="fas fa-play"></i>

                            Iniciar Separação

                        </button>

                    </form>


                @elseif($expedicao->status == 'Separando')


                    <form
                        method="POST"
                        action="{{ route('almoxarifado.expedicoes.update',$expedicao->id) }}">

                        @csrf

                        @method('PUT')


                        <input
                            type="hidden"
                            name="acao"
                            value="finalizar">


                        <button class="btn btn-info">

                            <i class="fas fa-check"></i>

                            Finalizar Separação

                        </button>


                    </form>


                @elseif($expedicao->status == 'Separada')


                    <form
                        id="formEntrega"
                        method="POST"
                        action="{{ route('almoxarifado.expedicoes.update',$expedicao->id) }}">

                        @csrf

                        @method('PUT')


                        <input
                            type="hidden"
                            name="acao"
                            value="entregar">


                        <button
                            type="button"
                            id="btnEntregar"
                            class="btn btn-success">


                            <i class="fas fa-truck"></i>

                            Entregar Material


                        </button>


                    </form>


                @endif


            </div>


        </div>


    </div>


</div>


@stop



@section('js')


<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>

$(function(){


    $('.quantidade-separar').on('change', function(){


        let valor = parseInt($(this).val());

        let saldo = parseInt($(this).data('saldo'));

        let aprovado = parseInt($(this).data('aprovado'));


        if(valor > saldo){

            Swal.fire({

                icon:'warning',

                title:'Saldo insuficiente',

                text:'Quantidade maior que o estoque disponível.'

            });


            $(this).val(saldo);

        }


        if(valor > aprovado){

            Swal.fire({

                icon:'warning',

                title:'Quantidade inválida',

                text:'Quantidade maior que a aprovada.'

            });


            $(this).val(aprovado);

        }


    });



    $('#btnEntregar').click(function(){


        Swal.fire({

            title:'Confirmar entrega?',

            text:'O estoque será baixado automaticamente.',

            icon:'question',

            showCancelButton:true,

            confirmButtonText:'Sim, entregar',

            cancelButtonText:'Cancelar'

        }).then((result)=>{


            if(result.isConfirmed){

                $('#formEntrega').submit();

            }


        });


    });


});


</script>


@if(session('success'))

<script>

Swal.fire({

    toast:true,

    position:'top-end',

    icon:'success',

    title:"{{ session('success') }}",

    showConfirmButton:false,

    timer:3000

});

</script>

@endif


@if(session('error'))

<script>

Swal.fire({

    icon:'error',

    title:'Erro',

    text:"{{ session('error') }}"

});

</script>

@endif


@stop