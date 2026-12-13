@extends('adminlte::page')

@section('title', 'Adicionar Solicitação na Viagem')


@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-user-plus"></i>

            Adicionar Solicitação

        </h1>


        <small class="text-muted">

            Vincular nova solicitação em viagem existente

        </small>

    </div>



    <div class="mt-2 mt-md-0">


        <a href="{{ route('transportes.viagens.show',$viagem->id) }}"

           class="btn btn-secondary">


            <i class="fas fa-arrow-left"></i>

            Voltar


        </a>


    </div>


</div>

@stop







@section('content')


@if(session('error'))

<div class="alert alert-danger">

    <i class="fas fa-exclamation-triangle"></i>

    {{ session('error') }}

</div>

@endif



@if(session('success'))

<div class="alert alert-success">

    <i class="fas fa-check"></i>

    {{ session('success') }}

</div>

@endif






<form method="POST"

      action="{{ route('transportes.viagens.adicionar.store',$viagem->id) }}">


@csrf






<div class="card card-primary">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-route"></i>

            Dados da Viagem

        </h3>

    </div>



    <div class="card-body">


        <div class="row">


            <div class="col-md-3">

                <label>

                    Viagem

                </label>


                <input type="text"

                       class="form-control"

                       value="#{{ $viagem->id }}"

                       readonly>

            </div>




            <div class="col-md-3">

                <label>

                    Data

                </label>


                <input type="text"

                       class="form-control"

                       value="{{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}"

                       readonly>

            </div>




            <div class="col-md-3">

                <label>

                    Trecho

                </label>


                <input type="text"

                       class="form-control"

                       value="{{ $trechoIda->tipo }}"

                       readonly>

            </div>




            <div class="col-md-3">

                <label>

                    Horário

                </label>


                <input type="text"

                       class="form-control"

                       value="{{ \Carbon\Carbon::parse($trechoIda->hora_saida)->format('H:i') }}"

                       readonly>

            </div>


        </div>





        <div class="row mt-3">


            <div class="col-md-6">

                <label>

                    Veículo

                </label>


                <input type="text"

                       class="form-control"

                       value="{{ $trechoIda->veiculo->descricao ?? '-' }}"

                       readonly>

            </div>




            <div class="col-md-6">

                <label>

                    Capacidade

                </label>


                <input type="text"

                       class="form-control"

                       value="{{ $trechoIda->veiculo->capacidade ?? 0 }} lugares"

                       readonly>

            </div>


        </div>


    </div>


</div>

<div class="card card-success">


    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users"></i>

            Solicitações disponíveis

        </h3>

    </div>





    <div class="card-body">


        <div class="alert alert-info">

            Selecione as solicitações que deseja adicionar nesta viagem.

        </div>




        @if($solicitacoes->count())



            @foreach($solicitacoes as $solicitacao)



                <div class="form-check mb-3 p-3 border rounded">


                    <input class="form-check-input solicitacao-check"

                           type="checkbox"

                           name="solicitacoes_ids[]"

                           value="{{ $solicitacao->id }}"

                           data-passageiros="{{ $solicitacao->quantidade_passageiros }}">




                    <label class="form-check-label">


                        <strong>

                            Solicitação #{{ $solicitacao->id }}

                        </strong>



                        <br>



                        <small class="text-muted">


                            Passageiros:

                            <strong>

                                {{ $solicitacao->quantidade_passageiros }}

                            </strong>




                            |

                            

                            Horário:

                            {{ \Carbon\Carbon::parse($solicitacao->hora_saida)->format('H:i') }}




                            <br>




                            {{ $solicitacao->origem }}



                            <i class="fas fa-arrow-right"></i>



                            {{ $solicitacao->destino }}

                            @if(
                                in_array((int) $solicitacao->tipo_servico_id, [2, 3], true)
                                && isset($solicitacao->paradas)
                                && $solicitacao->paradas->count()
                            )

                                <div class="mt-2">

                                    <span class="badge badge-warning">
                                        <i class="fas fa-map-marker-alt"></i>
                                        {{ $solicitacao->paradas->count() }}
                                        {{ $solicitacao->paradas->count() === 1 ? 'PARADA' : 'PARADAS' }}
                                    </span>

                                    @foreach($solicitacao->paradas as $parada)

                                        <div class="small text-muted mt-1">
                                            <i class="fas fa-level-down-alt"></i>
                                            {{ $parada->unidade_parada ?: ($parada->local ?: 'Local não informado') }}
                                        </div>

                                    @endforeach

                                </div>

                            @endif

                            {{-- ANEXOS DA SOLICITAÇÃO --}}
                            @if(isset($solicitacao->anexos) && $solicitacao->anexos->count())
                                <div class="mt-2">
                                    <div class="small font-weight-bold text-primary">
                                        <i class="fas fa-paperclip mr-1"></i>
                                        Anexos
                                    </div>

                                    <div class="mt-1">
                                        @foreach($solicitacao->anexos as $anexo)
                                            <div class="d-flex flex-column flex-md-row align-items-md-center mb-1">
                                                <span
                                                    class="small text-muted mr-md-2 text-truncate"
                                                    style="max-width: 420px;"
                                                    title="{{ $anexo->nome_original }}"
                                                >
                                                    <i class="fas fa-file mr-1"></i>
                                                    {{ $anexo->nome_original }}
                                                </span>

                                                <span class="mt-1 mt-md-0">
                                                    <a
                                                        href="{{ route('transportes.solicitacoes.anexos.visualizar', $anexo->id) }}"
                                                        target="_blank"
                                                        class="btn btn-info btn-xs mr-1"
                                                        title="Visualizar arquivo"
                                                    >
                                                        <i class="fas fa-eye"></i>
                                                    </a>

                                                    <a
                                                        href="{{ route('transportes.solicitacoes.anexos.baixar', $anexo->id) }}"
                                                        class="btn btn-secondary btn-xs"
                                                        title="Baixar arquivo"
                                                    >
                                                        <i class="fas fa-download"></i>
                                                    </a>
                                                </span>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif



                        </small>



                        <br>



                        <small>


                            <div class="mt-2">

                                <div>
                                    <strong>
                                        <i class="fas fa-route mr-1"></i>
                                        Tipo de Serviço:
                                    </strong>

                                    @if((int) $solicitacao->tipo_servico_id === 1)
                                        <span class="badge badge-primary">
                                            <i class="fas fa-users mr-1"></i>
                                            Transporte de Passageiros
                                        </span>
                                    @elseif((int) $solicitacao->tipo_servico_id === 3)
                                        <span class="badge badge-warning">
                                            <i class="fas fa-syringe mr-1"></i>
                                            Remanejamento de Vacinas
                                        </span>
                                    @elseif((int) $solicitacao->tipo_servico_id === 2)
                                        <span class="badge badge-info">
                                            <i class="fas fa-motorcycle mr-1"></i>
                                            Motoboy
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">
                                            {{ $solicitacao->tipoServico->descricao ?? 'Não informado' }}
                                        </span>
                                    @endif
                                </div>

                                <div class="mt-2">
                                    <strong>
                                        <i class="fas fa-user mr-1"></i>
                                        Passageiro(s):
                                    </strong>

                                    {!! nl2br(e($solicitacao->passageiro ?? 'Não informado')) !!}
                                </div>

                                <div class="mt-2">
                                    <strong>
                                        <i class="fas fa-comment-alt mr-1"></i>
                                        Motivo:
                                    </strong>

                                    {!! nl2br(e($solicitacao->motivo ?? 'Não informado')) !!}
                                </div>

                                <div class="mt-2">
                                    <strong>
                                        <i class="fas fa-file-alt mr-1"></i>
                                        Descrição dos Documentos:
                                    </strong>

                                    {!! nl2br(e($solicitacao->descricao_documento ?? 'Não informado')) !!}
                                </div>

                                <div class="mt-2">
                                    <strong>
                                        <i class="fas fa-sticky-note mr-1"></i>
                                        Observação:
                                    </strong>

                                    {!! nl2br(e($solicitacao->observacao ?? 'Não informado')) !!}
                                </div>

                            </div>


                        </small>



                    </label>


                </div>




            @endforeach





        @else



            <div class="alert alert-warning">


                <i class="fas fa-info-circle"></i>


                Não existem solicitações disponíveis para adicionar nesta viagem.



            </div>



        @endif



    </div>


</div>









<div class="card card-info">


    <div class="card-header">


        <h3 class="card-title">


            <i class="fas fa-calculator"></i>


            Resumo da ocupação


        </h3>


    </div>






    <div class="card-body">



        <div class="row">



            <div class="col-md-3">


                <div class="alert alert-secondary text-center">


                    <strong>

                        Capacidade

                    </strong>


                    <h4>


                        {{ $trechoIda->veiculo->capacidade ?? 0 }}


                    </h4>


                    lugares


                </div>


            </div>







            <div class="col-md-3">


                <div class="alert alert-warning text-center">


                    <strong>

                        Ocupado

                    </strong>


                    <h4 id="ocupado">


                        {{ $ocupacaoAtual ?? 0 }}


                    </h4>


                    passageiros


                </div>


            </div>







            <div class="col-md-3">


                <div class="alert alert-success text-center">


                    <strong>

                        Disponível

                    </strong>


                    <h4 id="disponivel">


                        {{ $vagasDisponiveis ?? 0 }}


                    </h4>


                    vagas


                </div>


            </div>







            <div class="col-md-3">


                <div class="alert alert-info text-center">


                    <strong>

                        Selecionado

                    </strong>


                    <h4 id="selecionado">

                        0

                    </h4>


                    passageiros


                </div>


            </div>



        </div>




        <div id="alertaCapacidade"></div>



    </div>



</div>
<div class="d-flex justify-content-between mb-3">


    <a href="{{ route('transportes.viagens.show',$viagem->id) }}"

       class="btn btn-secondary">


        <i class="fas fa-arrow-left"></i>


        Voltar


    </a>







    <button type="submit"

            id="btnSalvar"

            class="btn btn-success">


        <i class="fas fa-save"></i>


        Adicionar Solicitações


    </button>



</div>






</form>


@stop







@section('css')
<style>
/* =========================================================
   ADICIONAR SOLICITAÇÃO NA VIAGEM
   ALTERAÇÃO SOMENTE VISUAL.
   Blade/PHP, campos, rotas, formulário e JavaScript preservados.
   ========================================================= */

.content-wrapper {
    background: #f3f6fa;
}

.content {
    padding-left: 20px;
    padding-right: 20px;
}

/* CABEÇALHO */
.content-header {
    background: #fff;
    border-bottom: 1px solid #dbe4ee;
    padding: 15px 20px 14px;
    margin-bottom: 15px;
}

.content-header > .d-flex {
    gap: 15px;
}

.content-header h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #102a56;
    font-size: 1.48rem;
    font-weight: 700;
    line-height: 1.2;
}

.content-header h1 i {
    width: 43px;
    height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f2ff;
    color: #087df0;
    font-size: 1.25rem;
}

.content-header small {
    display: block;
    margin-left: 53px;
    margin-top: 2px;
    color: #64748b !important;
    font-size: .76rem;
}

.content-header .btn {
    min-height: 38px;
    border-radius: 6px;
    font-weight: 700;
    padding: 8px 15px;
}

/* ALERTAS */
.alert {
    border-radius: 8px;
    border-width: 1px;
    box-shadow: 0 2px 7px rgba(15,23,42,.04);
    font-size: .82rem;
}

.alert-danger {
    background: #fff1f2;
    border-color: #f0b9bf;
    color: #8b2530;
}

.alert-success {
    background: #effaf3;
    border-color: #b9e3c6;
    color: #22663a;
}

.alert-info {
    background: #edf8fc;
    border-color: #b9e2ec;
    color: #24576a;
}

.alert-warning {
    background: #fff8e8;
    border-color: #f0d28a;
    color: #725414;
}

/* CARDS */
.card {
    border: 1px solid #d7e1eb !important;
    border-radius: 9px !important;
    background: #fff;
    box-shadow: 0 3px 13px rgba(20,45,75,.065) !important;
    overflow: hidden;
    margin-bottom: 16px;
}

.card-primary {
    border-top: 3px solid #087df0 !important;
}

.card-success {
    border-top: 3px solid #16a085 !important;
}

.card-info {
    border-top: 3px solid #0f9fb2 !important;
}

.card-header {
    min-height: 48px;
    padding: 9px 15px !important;
    display: flex;
    align-items: center;
    background: #087df0 !important;
    color: #fff !important;
    border: 0 !important;
}

.card-success > .card-header {
    background: #16a085 !important;
}

.card-info > .card-header {
    background: #087df0 !important;
}

.card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    font-size: .94rem;
    font-weight: 700;
}

.card-header .card-title i {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.16);
}

.card-body {
    padding: 16px !important;
}

/* DADOS DA VIAGEM */
.card-primary .form-control {
    min-height: 39px;
    border: 1px solid #c9d6e3;
    border-radius: 6px;
    color: #405a76;
    background: #f4f7fa;
    font-size: .79rem;
}

.card-primary label {
    color: #173b66;
    font-size: .75rem;
    font-weight: 700;
    margin-bottom: 5px;
}

/* SOLICITAÇÕES DISPONÍVEIS */
.card-success > .card-body > .alert-info {
    margin-bottom: 14px;
    padding: 11px 14px;
}

.solicitacao-check {
    padding-left: 42px;
}

.form-check {
    position: relative;
    margin-bottom: 11px !important;
    padding: 14px 14px 14px 42px !important;
    border: 1px solid #d8e2ec !important;
    border-radius: 8px !important;
    background: #fff;
    transition: .15s ease;
}

.form-check:hover {
    background: #f5faff;
    border-color: #8bc2f2 !important;
    box-shadow: 0 3px 10px rgba(8,125,240,.06);
}

.form-check:has(.solicitacao-check:checked) {
    background: #eaf5ff;
    border-color: #2389df !important;
    box-shadow: inset 4px 0 0 #087df0;
}

.form-check-input {
    margin-left: -27px;
    margin-top: 4px;
    transform: scale(1.1);
}

.form-check-label {
    display: block;
    width: 100%;
    cursor: pointer;
    color: #405a76;
    line-height: 1.4;
}

.form-check-label > strong {
    color: #102f55;
    font-size: .94rem;
}

.form-check-label small {
    color: #526b84 !important;
    font-size: .76rem;
}

.form-check-label .badge {
    border-radius: 5px;
    padding: 5px 7px;
    font-size: .68rem;
}

.form-check-label .badge-primary {
    background: #087df0;
}

.form-check-label .badge-info {
    background: #0f9fb2;
}

.form-check-label .badge-warning {
    background: #f5b301;
    color: #332500;
}

.form-check-label .badge-secondary {
    background: #64748b;
}

/* Separação interna das informações da solicitação */
.form-check-label .mt-2 {
    color: #405a76;
}

.form-check-label .mt-2 > div {
    margin-top: 7px !important;
}

.form-check-label .text-primary {
    color: #087df0 !important;
}

/* ANEXOS */
.form-check-label .btn-xs {
    min-height: 27px;
    padding: 4px 7px;
    border-radius: 5px;
    font-size: .68rem;
}

/* RESUMO DA OCUPAÇÃO */
.card-info .card-body > .row {
    margin-left: -6px;
    margin-right: -6px;
}

.card-info .card-body > .row > [class*="col-"] {
    padding-left: 6px;
    padding-right: 6px;
}

.card-info .alert {
    min-height: 105px;
    margin-bottom: 8px;
    border-radius: 8px;
    padding: 13px 8px;
}

.card-info .alert strong {
    display: block;
    color: inherit;
    font-size: .76rem;
}

.card-info .alert h4 {
    margin: 8px 0 1px !important;
    font-size: 1.55rem;
    font-weight: 700;
}

.card-info .alert-secondary {
    background: #f0f4f8;
    border-color: #d4dee8;
    color: #405a76;
}

.card-info .alert-warning {
    background: #fff7e5;
    border-color: #efd28c;
    color: #76570b;
}

.card-info .alert-success {
    background: #edf9f1;
    border-color: #b9e3c6;
    color: #20713a;
}

.card-info .alert-info {
    background: #edf8fc;
    border-color: #b9e2ec;
    color: #24576a;
}

#alertaCapacidade {
    margin-top: 8px;
}

#alertaCapacidade .alert {
    min-height: auto;
    margin-bottom: 0;
    padding: 10px 13px;
}

/* BOTÕES */
.btn {
    border-radius: 6px;
    font-weight: 600;
    min-height: 38px;
    font-size: .78rem;
}

.btn:hover {
    box-shadow: 0 3px 9px rgba(15,23,42,.13);
}

#btnSalvar {
    box-shadow: 0 3px 8px rgba(40,167,69,.15);
}

.d-flex.justify-content-between.mb-3 {
    padding: 12px 14px;
    border: 1px solid #d8e2ec;
    border-radius: 8px;
    background: #fff;
    box-shadow: 0 3px 12px rgba(20,45,75,.05);
}

/* MOBILE */
@media (max-width: 992px) {
    .card-info .alert {
        min-height: 95px;
    }
}

@media (max-width: 768px) {
    .content {
        padding-left: 10px;
        padding-right: 10px;
    }

    .content-header {
        padding: 12px 10px;
    }

    .content-header > .d-flex {
        display: block !important;
    }

    .content-header h1 {
        font-size: 1.25rem;
    }

    .content-header small {
        margin-left: 0;
    }

    .content-header .btn {
        width: 100%;
        margin-top: 10px;
    }

    .card-body {
        padding: 12px !important;
    }

    .form-check {
        padding-left: 38px !important;
    }

    .form-check-input {
        margin-left: -24px;
    }

    .card-info .card-body > .row > [class*="col-"] {
        width: 50%;
    }

    .d-flex.justify-content-between.mb-3 {
        display: block !important;
    }

    .d-flex.justify-content-between.mb-3 .btn {
        width: 100%;
        margin-bottom: 8px;
    }
}

@media (max-width: 480px) {
    .card-info .card-body > .row > [class*="col-"] {
        width: 100%;
    }

    .card-info .alert {
        min-height: 85px;
    }
}


/* =========================================================
   PADRÃO NOVO SIS20 — ADICIONAR SOLICITAÇÃO NA VIAGEM
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

/* Cabeçalho */
.content-header h1 { font-size: 24px !important; }
.content-header h1 i { font-size: 18px !important; }
.content-header small { font-size: 12px !important; }
.content-header .btn { font-size: 12px !important; }

/* Alertas */
.alert { font-size: 12px !important; }
.alert small { font-size: 11px !important; }

/* Cards */
.card-header .card-title { font-size: 15px !important; }
.card-header .card-title i { font-size: 13px !important; }

/* Labels e campos */
label { font-size: 12px !important; }
.form-control,
select,
input,
textarea { font-size: 12px !important; }

/* Solicitações */
.form-check-label { font-size: 12.5px !important; }
.form-check-label > strong { font-size: 12.5px !important; }
.form-check-label small { font-size: 11px !important; }

/* Badges */
.badge { font-size: 11px !important; }

/* Textos secundários */
small,
.text-muted { font-size: 11px !important; }

/* Botões */
.btn,
.btn-sm { font-size: 12px !important; }

.btn-xs { font-size: 11px !important; }

/* Indicadores de ocupação */
.card-info .alert { font-size: 12px !important; }
.card-info .alert strong { font-size: 12px !important; }
.card-info .alert h4 { font-size: 24px !important; }

/* Barra de ações */
.d-flex.justify-content-between.mb-3 .btn { font-size: 12px !important; }

/* Responsivo */
@media (max-width: 768px) {
    .content-header h1 { font-size: 20px !important; }
    .content-header small { font-size: 12px !important; }
    .card-header .card-title { font-size: 15px !important; }
    .form-check-label { font-size: 12.5px !important; }
    .btn,
    .btn-sm { font-size: 12px !important; }
}
</style>
@stop







@section('js')


<script>


$(document).ready(function(){



    let capacidade =

        parseInt(

            $('#disponivel').closest('.card-body')

        );





    let limite = {{ $trechoIda->veiculo->capacidade ?? 0 }};


    let ocupado = {{ $ocupacaoAtual ?? 0 }};




    function calcularSelecionados(){



        let selecionado = 0;




        $('.solicitacao-check:checked').each(function(){



            selecionado += parseInt(

                $(this).data('passageiros')

            );



        });






        let total = ocupado + selecionado;





        $('#selecionado').text(selecionado);





        if(total > limite){



            $('#alertaCapacidade')

                .html(

                    '<div class="alert alert-danger">' +

                    '<i class="fas fa-exclamation-triangle"></i> ' +

                    'Limite de passageiros excedido. ' +

                    'Total: ' + total +

                    ' / Capacidade: ' + limite +

                    '</div>'

                );





            $('#btnSalvar').prop(

                'disabled',

                true

            );




        } else {



            $('#alertaCapacidade')

                .html('');




            $('#btnSalvar').prop(

                'disabled',

                false

            );



        }




    }







    $('.solicitacao-check').on(

        'change',

        function(){


            calcularSelecionados();


        }

    );



});



</script>


@stop