@extends('adminlte::page')

@section('title', 'Agendar Transporte')



@section('content_header')


<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">


    <div>


        <h1 class="mb-0">


            <i class="fas fa-calendar-check text-primary"></i>


            Agendar Transporte


        </h1>



        <small class="text-muted">


            Definição do veículo, motorista e período do transporte.


        </small>



    </div>





    <div class="mt-3 mt-md-0">



        <a

            href="{{ route('transportes.solicitacoes.aprovacoes') }}"

            class="btn btn-secondary">



            <i class="fas fa-arrow-left"></i>



            Voltar



        </a>



    </div>



</div>


@stop







@section('content')

@if(session('success'))

    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle mr-1"></i>
        <strong>Sucesso:</strong> {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>

@endif

@if(session('error'))

    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <i class="fas fa-exclamation-triangle mr-1"></i>
        <strong>Atenção:</strong> {{ session('error') }}
        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>
    </div>

@endif

@if($errors->any())

    <div class="alert alert-danger alert-dismissible fade show" role="alert">

        <i class="fas fa-exclamation-triangle mr-1"></i>

        <strong>Não foi possível realizar o agendamento:</strong>

        <ul class="mb-0 mt-2">

            @foreach($errors->all() as $erro)
                <li>{{ $erro }}</li>
            @endforeach

        </ul>

        <button type="button" class="close" data-dismiss="alert">
            <span>&times;</span>
        </button>

    </div>

@endif



<div class="row">



    <div class="col-md-6">



        <div class="card card-primary card-outline">



            <div class="card-header">


                <h3 class="card-title">


                    <i class="fas fa-file-alt"></i>


                    Dados da Solicitação


                </h3>


            </div>





            <div class="card-body">



                <p>

                    <strong>Número:</strong>

                    {{ $solicitacao->id }}

                </p>




                <p>

                    <strong>Tipo:</strong>

                    {{ $solicitacao->tipo_servico ?? $solicitacao->tipo_servico_id }}

                </p>




                <p>

                    <strong>Solicitante:</strong>

                    {{ $solicitacao->solicitante ?? '-' }}

                </p>




                <p>

                    <strong>Quantidade passageiros:</strong>

                    {{ $solicitacao->quantidade_passageiros ?? '-' }}

                </p>




                <p>

                    <strong>Origem:</strong>

                    {{ $solicitacao->origem ?? '-' }}

                </p>




                <p>

                    <strong>Destino:</strong>

                    {{ $solicitacao->destino ?? '-' }}

                </p>




                <p>

                    <strong>Status:</strong>


                    <span class="badge badge-success">

                        CONFIRMADO

                    </span>


                </p>



            </div>



        </div>



    </div>








    <div class="col-md-6">



        <div class="card card-success card-outline">



            <div class="card-header">


                <h3 class="card-title">


                    <i class="fas fa-route"></i>


                    Dados do Transporte


                </h3>


            </div>





            <div class="card-body">



                <p>


                    <strong>Data saída:</strong>


                    @if($solicitacao->data_saida)


                        {{ \Carbon\Carbon::parse($solicitacao->data_saida)->format('d/m/Y') }}


                    @else


                        -


                    @endif



                </p>





                <p>


                    <strong>Horário saída:</strong>


                    {{ $solicitacao->hora_saida
                        ? substr($solicitacao->hora_saida,0,5)
                        : '-'
                    }}


                </p>
                  <p>


                    <strong>Retorno:</strong>



                    @if($solicitacao->necessita_retorno)



                        Sim



                        <br>



                        <strong>Horário retorno:</strong>



                        {{ $solicitacao->hora_retorno
                            ? substr($solicitacao->hora_retorno,0,5)
                            : '-'
                        }}



                    @else



                        Não



                    @endif



                </p>





                <p>


                    <strong>Observação:</strong>


                    {{ $solicitacao->observacao ?? '-' }}


                </p>



            </div>



        </div>



    </div>



</div>







<div class="row">


    <div class="col-md-12">



        <div class="card card-warning card-outline">



            <div class="card-header">



                <h3 class="card-title">


                    <i class="fas fa-calendar-alt"></i>


                    Dados do Agendamento



                </h3>



            </div>





            <div class="card-body">





                <form

                    action="{{ route('transportes.agendamentos.store') }}"

                    method="POST"
                    id="formAgendamento">



                    @csrf






                    <input

                        type="hidden"

                        name="solicitacao_id"

                        value="{{ $solicitacao->id }}">




                    <div class="row">





                        <div class="col-md-6">



                            <div class="form-group">



                                <label>


                                    Veículo

                                    <span class="text-danger">*</span>


                                </label>





                                <select

                                    name="veiculo_id"

                                    id="veiculo_id"

                                    class="form-control"

                                    required>




                                    <option value="">


                                        Selecione o veículo


                                    </option>





                                    @foreach($veiculos as $veiculo)



                                        <option

                                            value="{{ $veiculo->id }}">



                                            {{ $veiculo->descricao }}

                                            -

                                            {{ $veiculo->placa }}

                                            -

                                            {{ $veiculo->capacidade }} lugares



                                        </option>



                                    @endforeach





                                </select>



                            </div>



                        </div>







                        <div class="col-md-6">



                            <div class="form-group">



                                <label>


                                    Motorista

                                    <span class="text-danger">*</span>


                                </label>





                                <select

                                    name="motorista_id"

                                    id="motorista_id"

                                    class="form-control"

                                    required>




                                    <option value="">


                                        Selecione o motorista


                                    </option>





                                    @foreach($motoristas as $motorista)



                                        <option

                                            value="{{ $motorista->id }}">



                                            {{ $motorista->nome }}



                                        </option>



                                    @endforeach





                                </select>



                            </div>



                        </div>



                    </div>









                    <div class="row">





                        <div class="col-md-6">



                            <div class="form-group">



                                <label>


                                    Início do transporte

                                    <span class="text-danger">*</span>


                                </label>





                                <input

                                    type="datetime-local"

                                    id="inicio"

                                    name="inicio"

                                    class="form-control"

                                    value="{{ old(
                                        'inicio',
                                        $solicitacao->data_saida && $solicitacao->hora_saida
                                        ?
                                        \Carbon\Carbon::parse($solicitacao->data_saida)
                                            ->setTimeFromTimeString($solicitacao->hora_saida)
                                            ->format('Y-m-d\TH:i')
                                        :
                                        ''
                                    ) }}"

                                    required>



                            </div>



                        </div>







                        <div class="col-md-6">



                            <div class="form-group">



                                <label>


                                    Fim do transporte

                                    <span class="text-danger">*</span>


                                </label>





                                <input

                                    type="datetime-local"

                                    id="fim"

                                    name="fim"

                                    class="form-control"

                                    value="{{ old(
                                        'fim',
                                        $solicitacao->data_saida && $solicitacao->hora_retorno
                                        ?
                                        \Carbon\Carbon::parse($solicitacao->data_saida)
                                            ->setTimeFromTimeString($solicitacao->hora_retorno)
                                            ->format('Y-m-d\TH:i')
                                        :
                                        ''
                                    ) }}"

                                    required>



                            </div>



                        </div>



                    </div>
                                                      <div id="resultadoDisponibilidade">
                        <div class="alert alert-info mt-3">
                            <i class="fas fa-info-circle"></i>
                            Selecione o veículo, motorista e período para verificar a disponibilidade.
                        </div>
                    </div>







                    <div class="form-group">


                        <label>


                            Observação


                        </label>





                        <textarea

                            name="observacao"

                            class="form-control"

                            rows="4"

                            placeholder="Informações adicionais do agendamento">{{ old('observacao') }}</textarea>



                    </div>







                    <div class="text-right">





                        <a

                            href="{{ route('transportes.solicitacoes.aprovacoes') }}"

                            class="btn btn-secondary">



                            <i class="fas fa-times"></i>



                            Cancelar



                        </a>







                        <button

                            type="submit"

                            id="btnConfirmarAgendamento"

                            class="btn btn-success"

                            disabled>



                            <i class="fas fa-check"></i>


                            Confirmar Agendamento



                        </button>



                    </div>





                </form>



            </div>



        </div>



    </div>



</div>


@stop








@section('css')
<style>
/* =========================================================
   PADRÃO NOVO SIS20 — AGENDAR TRANSPORTE
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

.content-header h1,
.agenda-title-area h1,
.show-page-title {
    font-size: 24px !important;
}

.content-header h1 i,
.agenda-title-area h1 i,
.show-page-title i {
    font-size: 18px !important;
}

.content-header small,
.agenda-title-area small,
.show-page-header small {
    font-size: 12px !important;
}

.content-header .btn,
.agenda-header-actions .btn,
.show-back-btn {
    font-size: 12px !important;
}

.card-header .card-title,
.content .card-header .card-title,
.show-card .card-title {
    font-size: 15px !important;
}

.card-header .card-title i,
.content .card-header .card-title i,
.show-card .card-title i {
    font-size: 13px !important;
}

label,
.content label,
.content .form-group label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12px !important;
}

small,
.text-muted,
.form-text {
    font-size: 11px !important;
}

.alert {
    font-size: 12px !important;
}

.alert small,
.alert .small {
    font-size: 11px !important;
}

.btn,
.btn-sm,
.btn-lg,
.btn-xs {
    font-size: 12px !important;
}

.badge {
    font-size: 11px !important;
}

.small-box h3,
.resumo-conteudo strong {
    font-size: 24px !important;
}

.show-info-label,
.show-period-label {
    font-size: 12px !important;
}

.show-info-value,
.show-period-value {
    font-size: 12.5px !important;
}

.show-time-box small {
    font-size: 11px !important;
}

.show-time-box strong {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content-header h1,
    .agenda-title-area h1,
    .show-page-title {
        font-size: 20px !important;
    }

    .content-header small,
    .agenda-title-area small,
    .show-page-header small {
        font-size: 12px !important;
    }

    .card-header .card-title,
    .content .card-header .card-title,
    .show-card .card-title {
        font-size: 15px !important;
    }

    label,
    .content label,
    .content .form-group label,
    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12px !important;
    }

    .btn,
    .btn-sm,
    .btn-lg,
    .btn-xs {
        font-size: 12px !important;
    }
}


/* =========================================================
   AJUSTE FINAL DE LEITURA — PADRÃO SIS20
   Reforça a tipografia nas áreas que possuíam regras locais menores.
   Somente apresentação visual.
   ========================================================= */
.content,
.content-wrapper {
    font-size: 12.5px;
}

.content .card-body,
.content .card-body p,
.content .card-body li {
    font-size: 12.5px !important;
    line-height: 1.4;
}

.form-control,
.custom-select,
select,
input,
textarea {
    font-size: 12.5px !important;
}

.show-info-value,
.show-period-value,
.show-cancelled-grid span {
    font-size: 12.5px !important;
}

.show-info-label,
.show-period-label,
.show-cancelled-grid strong {
    font-size: 12px !important;
}

.show-status-badge,
.badge {
    font-size: 11px !important;
}

.table,
.table td,
.table tbody td {
    font-size: 12.5px !important;
}

.table thead th,
.table thead td {
    font-size: 11.5px !important;
    font-weight: 700;
}

.dataTables_wrapper,
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter,
.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper select,
.dataTables_wrapper input {
    font-size: 12px !important;
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate {
    font-size: 11px !important;
}

#tabelaAgendamentos thead th {
    font-size: 11.5px !important;
}

#tabelaAgendamentos tbody td,
#tabelaAgendamentos tbody td.text-nowrap {
    font-size: 12.5px !important;
}

@media (max-width: 768px) {
    .content,
    .content-wrapper,
    .content .card-body,
    .content .card-body p,
    .content .card-body li {
        font-size: 12.5px !important;
    }

    .form-control,
    .custom-select,
    select,
    input,
    textarea {
        font-size: 12.5px !important;
    }

    .table,
    .table td,
    .table tbody td {
        font-size: 12.5px !important;
    }

    .table thead th,
    .table thead td {
        font-size: 11.5px !important;
    }
}

</style>
@stop

@section('js')



<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



<script>


$(function(){






    /*
    |--------------------------------------------------------------------------
    | Verificar disponibilidade
    |--------------------------------------------------------------------------
    */


    function mostrarDisponibilidade(
        mensagem,
        classe,
        icone
    ){

        $('#resultadoDisponibilidade')
            .html(`
                <div class="alert ${classe} mt-3">
                    <i class="${icone}"></i>
                    ${mensagem}
                </div>
            `);

    }


    function verificarDisponibilidade(){

        let veiculo = $('#veiculo_id').val();
        let motorista = $('#motorista_id').val();
        let inicio = $('#inicio').val();
        let fim = $('#fim').val();


        if(
            !veiculo ||
            !motorista ||
            !inicio ||
            !fim
        ){

            $('#btnConfirmarAgendamento')
                .prop('disabled', true);

            mostrarDisponibilidade(
                'Selecione o veículo, o motorista e informe o início e o fim do transporte.',
                'alert-info',
                'fas fa-info-circle'
            );

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | A validação definitiva também existe no controller.
        |--------------------------------------------------------------------------
        */

        $('#btnConfirmarAgendamento')
            .prop('disabled', false);


        mostrarDisponibilidade(
            'Verificando disponibilidade do veículo e do motorista...',
            'alert-info',
            'fas fa-spinner fa-spin'
        );


        $.ajax({

            url:
                "{{ route('transportes.agendamentos.verificar') }}",

            type:
                "GET",

            dataType:
                "json",

            cache:
                false,

            data:{

                veiculo_id: veiculo,
                motorista_id: motorista,
                inicio: inicio,
                fim: fim

            },


            success:function(response){

                if(
                    response &&
                    response.disponivel === true
                ){

                    $('#btnConfirmarAgendamento')
                        .prop('disabled', false);


                    mostrarDisponibilidade(
                        response.mensagem ||
                            'Veículo e motorista disponíveis.',
                        'alert-success',
                        'fas fa-check-circle'
                    );

                    return;
                }


                /*
                |--------------------------------------------------------------------------
                | A mensagem é informativa.
                |
                | O POST continua habilitado porque a validação definitiva é feita
                | pelo controller. Assim, mesmo que o AJAX falhe ou fique
                | indisponível, o usuário recebe a mensagem do servidor.
                |--------------------------------------------------------------------------
                */

                $('#btnConfirmarAgendamento')
                    .prop('disabled', false);


                mostrarDisponibilidade(
                    (
                        response &&
                        response.mensagem
                    )
                        ? response.mensagem
                        : 'Veículo ou motorista não está disponível neste período.',
                    'alert-danger',
                    'fas fa-times-circle'
                );

            },


            error:function(xhr){

                /*
                |--------------------------------------------------------------------------
                | Se a consulta AJAX falhar, mostramos o erro.
                | O POST continua protegido pelas validações do controller.
                |--------------------------------------------------------------------------
                */

                $('#btnConfirmarAgendamento')
                    .prop('disabled', false);


                let mensagem =
                    'Não foi possível consultar a disponibilidade. A validação será feita novamente ao confirmar.';


                if(
                    xhr.responseJSON
                ){

                    if(
                        xhr.responseJSON.mensagem
                    ){

                        mensagem =
                            xhr.responseJSON.mensagem;

                    }
                    else if(
                        xhr.responseJSON.message
                    ){

                        mensagem =
                            xhr.responseJSON.message;

                    }


                    if(
                        xhr.responseJSON.errors
                    ){

                        let erros = [];


                        Object.values(
                            xhr.responseJSON.errors
                        ).forEach(
                            function(lista){

                                lista.forEach(
                                    function(erro){

                                        erros.push(erro);

                                    }
                                );

                            }
                        );


                        if(
                            erros.length
                        ){

                            mensagem =
                                erros.join('<br>');

                        }

                    }

                }


                if(
                    xhr.status
                    &&
                    !xhr.responseJSON
                ){

                    mensagem +=
                        '<br><small>HTTP ' +
                        xhr.status +
                        '</small>';

                }


                mostrarDisponibilidade(
                    mensagem,
                    'alert-warning',
                    'fas fa-exclamation-triangle'
                );

            }

        });

    }


    /*
    |--------------------------------------------------------------------------
    | Alteração dos campos
    |--------------------------------------------------------------------------
    */


    $('#veiculo_id, #motorista_id, #inicio, #fim')
        .on(
            'change input',
            function(){

                verificarDisponibilidade();

            }
        );


    /*
    |--------------------------------------------------------------------------
    | Executa ao abrir
    |--------------------------------------------------------------------------
    */


    $('#formAgendamento').on(
        'submit',
        function(){

            /*
            |--------------------------------------------------------------------------
            | Não fazemos uma segunda trava no JavaScript.
            |
            | A regra definitiva está no AgendamentoController::store().
            | Se veículo/motorista estiver ocupado, o controller retorna para
            | esta tela com session('error'), que aparece no topo.
            |--------------------------------------------------------------------------
            */

            $('#btnConfirmarAgendamento')
                .html(`
                    <i class="fas fa-spinner fa-spin"></i>
                    Salvando...
                `);

        }
    );


    verificarDisponibilidade();





});



</script>


@stop