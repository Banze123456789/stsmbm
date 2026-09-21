@extends('adminlte::page')

@section('title', 'Aprovação da Solicitação')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1>

            <i class="fas fa-check-circle text-success"></i>

            Aprovação da Solicitação

            <small class="text-muted">

                Nº {{ $solicitacao->numero }}

            </small>

        </h1>

    </div>

    <div>

        <a
            href="{{ route('almoxarifado.aprovacoes.index') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop

@section('content')

<form
    action="{{ route('almoxarifado.aprovacoes.update',$solicitacao->id) }}"
    method="POST"
    id="formAprovacao">

    @csrf

    @method('PUT')

<div class="card card-outline card-primary shadow-sm">

    <div class="card-header">

        <h5>

            <i class="fas fa-info-circle"></i>

            Dados da Solicitação

        </h5>

    </div>

    <div class="card-body">

        <div class="row">

            <div class="col-md-2">

                <strong>Número</strong>

                <br>

                {{ $solicitacao->numero }}

            </div>

            <div class="col-md-2">

                <strong>Data</strong>

                <br>

                {{ $solicitacao->created_at->format('d/m/Y') }}

            </div>

            <div class="col-md-4">

                <strong>Unidade</strong>

                <br>

                {{ optional($solicitacao->unidade)->unidade }}

            </div>

            <div class="col-md-4">

                <strong>Solicitante</strong>

                <br>

                {{ optional($solicitacao->solicitante)->name }}

            </div>

        </div>

        @if($solicitacao->observacao)

        <hr>

        <div class="row">

            <div class="col-md-12">

                <strong>Observação da Solicitação</strong>

                <br>

                {{ $solicitacao->observacao }}

            </div>

        </div>

        @endif

    </div>

</div>
<div class="card card-outline card-success shadow-sm">

    <div class="card-header">

        <h5>

            <i class="fas fa-boxes"></i>

            Materiais da Solicitação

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

                        <th
                            width="90"
                            class="text-center">

                            Solicitado

                        </th>

                        <th
                            width="90"
                            class="text-center">

                            Saldo

                        </th>

                        <th
                            width="120"
                            class="text-center">

                            Aprovar

                        </th>

                    </tr>

                </thead>

                <tbody>

                @php

                    $totalSolicitado = 0;

                    $totalSaldo = 0;

                @endphp

              @foreach($solicitacao->itens as $index => $item)

                    @php

                        $saldo = $item->material->saldoAtual();

                        $aprovado = min(
                            $saldo,
                            $item->quantidade_solicitada
                        );

                        $totalSolicitado += $item->quantidade_solicitada;

                        $totalSaldo += $saldo;

                    @endphp

                    <tr>

                        <td>

                            <strong>

                                {{ $item->material->codigo }}

                            </strong>

                            -

                            {{ $item->material->nome }}

                            @if($item->material->marca)

                                <br>

                                <small class="text-muted">

                                    Marca:

                                    {{ $item->material->marca }}

                                </small>

                            @endif

                            @if($item->material->modelo)

                                <br>

                                <small class="text-muted">

                                    Modelo:

                                    {{ $item->material->modelo }}

                                </small>

                            @endif

                        </td>

                        <td class="text-center align-middle">

                            <span class="badge badge-info">

                                {{ $item->quantidade_solicitada }}

                            </span>

                        </td>

                        <td class="text-center align-middle">

                            @if($saldo == 0)

                                <span class="badge badge-danger">

                                    {{ $saldo }}

                                </span>

                            @elseif($saldo < $item->quantidade_solicitada)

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
                                type="hidden"
                                name="itens[{{ $index }}][id]"
                                value="{{ $item->id }}">

                           <input
                                type="number"
                                class="form-control text-center quantidade-aprovada"
                                name="itens[{{ $index }}][quantidade_aprovada]"
                                value="{{ $aprovado }}"
                                min="0"
                                max="{{ $saldo }}"
                                data-solicitado="{{ $item->quantidade_solicitada }}"
                                data-saldo="{{ $saldo }}">

                        </td>

                    </tr>

                @endforeach

                </tbody>

            </table>

        </div>

    </div>

</div>

<div class="card card-outline card-secondary mt-3">

    <div class="card-body">

        <div class="row">

            <div class="col-md-4">

                <h5>

                    Total Solicitado

                </h5>

                <h3 id="totalSolicitado">

                    {{ $totalSolicitado }}

                </h3>

            </div>

            <div class="col-md-4">

                <h5>

                    Saldo Disponível

                </h5>

                <h3>

                    {{ $totalSaldo }}

                </h3>

            </div>

            <div class="col-md-4">

                <h5>

                    Total Aprovado

                </h5>

                <h3 id="totalAprovado">

                    0

                </h3>

            </div>

        </div>

    </div>

</div>

<div class="card card-outline card-warning">

    <div class="card-header">

        <h5>

            Observação da Aprovação

        </h5>

    </div>

    <div class="card-body">

        <textarea
            name="observacao"
            rows="4"
            class="form-control"
            placeholder="Informe uma justificativa caso haja aprovação parcial ou reprovação."></textarea>

    </div>

</div>
<div class="card-footer">

    <div class="row">

        <div class="col-md-6">

            <a
                href="{{ route('almoxarifado.aprovacoes.index') }}"
                class="btn btn-secondary">

                <i class="fas fa-arrow-left"></i>

                Voltar

            </a>

        </div>

        <div class="col-md-6 text-right">

            @if($solicitacao->status == 'PENDENTE')

                <button
                    type="submit"
                    class="btn btn-success">

                    <i class="fas fa-check-circle"></i>

                    Aprovar Solicitação

                </button>

            @endif


            @if($solicitacao->status == 'APROVADA')

                <form
                    action="{{ route('almoxarifado.expedicoes.store') }}"
                    method="POST"
                    class="d-inline">

                    @csrf

                    <input
                        type="hidden"
                        name="solicitacao_id"
                        value="{{ $solicitacao->id }}">


                    <button
                        type="submit"
                        class="btn btn-primary">

                        <i class="fas fa-dolly"></i>

                        Gerar Expedição

                    </button>

                </form>

            @endif

        </div>

    </div>

</div>

</form>

@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(function(){

    calcularTotal();

    $('.quantidade-aprovada').on('keyup change', function(){

        let saldo = parseInt($(this).data('saldo'));

        let valor = parseInt($(this).val());

        if(isNaN(valor)){

            valor = 0;

        }

        if(valor < 0){

            valor = 0;

        }

        if(valor > saldo){

            Swal.fire({

                icon:'warning',

                title:'Quantidade inválida',

                text:'Não é possível aprovar quantidade maior que o saldo disponível.'

            });

            $(this).val(saldo);

        }

        calcularTotal();

    });

    function calcularTotal(){

        let total = 0;

        let solicitados = 0;

        let obrigarObservacao = false;

        $('.quantidade-aprovada').each(function(){

            let aprovado = parseInt($(this).val()) || 0;

            let solicitado = parseInt($(this).data('solicitado'));

            total += aprovado;

            solicitados += solicitado;

            if(aprovado < solicitado){

                obrigarObservacao = true;

            }

        });

        $('#totalAprovado').text(total);

        if(obrigarObservacao){

            $('textarea[name="observacao"]')
                .attr('required', true);

        }else{

            $('textarea[name="observacao"]')
                .removeAttr('required');

        }

    }

    $('#formAprovacao').submit(function(e){

        e.preventDefault();

        let observacao = $('textarea[name="observacao"]').val().trim();

        let obrigar = false;

        $('.quantidade-aprovada').each(function(){

            let aprovado = parseInt($(this).val()) || 0;

            let solicitado = parseInt($(this).data('solicitado'));

            if(aprovado < solicitado){

                obrigar = true;

            }

        });

        if(obrigar && observacao == ''){

            Swal.fire({

                icon:'warning',

                title:'Observação obrigatória',

                text:'Informe a justificativa para aprovação parcial ou reprovação.'

            });

            return false;

        }

        Swal.fire({

            title:'Confirmar aprovação?',

            text:'Deseja concluir esta aprovação?',

            icon:'question',

            showCancelButton:true,

            confirmButtonColor:'#28a745',

            cancelButtonColor:'#6c757d',

            confirmButtonText:'Sim, Aprovar',

            cancelButtonText:'Cancelar'

        }).then((result)=>{

            if(result.isConfirmed){

                $('#formAprovacao')[0].submit();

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

    timer:3000,

    timerProgressBar:true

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