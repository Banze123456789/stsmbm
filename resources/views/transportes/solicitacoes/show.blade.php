@extends('adminlte::page')

@section('title', 'Detalhes da Solicitação')

@section('content_header')

<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-file-alt text-primary"></i>

            Solicitação #{{ $solicitacao->id }}

        </h1>

        <small class="text-muted">

            Detalhes completos da solicitação de transporte.

        </small>

    </div>


    <div class="mt-3 mt-md-0">

        <a
            href="{{ Auth::id() == $solicitacao->id_usuario_solicitante
                ? route('transportes.solicitacoes.index')
                : route('transportes.solicitacoes.aprovacoes') }}"
            class="btn btn-secondary">

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop



@section('css')
<style>
/* =========================================================
   DETALHES DA SOLICITAÇÃO
   Layout visual baseado na imagem aprovada.
   Não altera Blade/PHP existente, rotas, formulários ou ações.
   ========================================================= */

.content-wrapper {
    background: #f3f6fa;
}

.content {
    padding-left: 20px;
    padding-right: 20px;
}

.content-header {
    background: #fff;
    border-bottom: 1px solid #dbe4ee;
    padding: 14px 20px 13px;
    margin-bottom: 14px;
}

.content-header h1 {
    display: flex;
    align-items: center;
    gap: 10px;
    color: #102a56;
    font-size: 1.45rem;
    font-weight: 700;
}

.content-header h1 i {
    width: 43px;
    height: 43px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f2ff;
    color: #087df0 !important;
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
    padding: 8px 15px;
    font-weight: 700;
}

/* RESUMO SUPERIOR */
.solicitacao-resumo {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 13px;
    margin-bottom: 15px;
}

.resumo-card {
    min-height: 82px;
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 14px;
    background: #fff;
    border: 1px solid #dce5ef;
    border-radius: 8px;
    box-shadow: 0 3px 11px rgba(20,45,75,.055);
}

.resumo-icon {
    width: 47px;
    height: 47px;
    flex: 0 0 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 7px;
    background: #087df0;
    color: #fff;
    font-size: 1.15rem;
}

.resumo-card span {
    display: block;
    color: #344b68;
    font-size: .71rem;
    font-weight: 700;
    margin-bottom: 3px;
}

.resumo-card strong:not(.badge) {
    display: block;
    color: #142c4e;
    font-size: .92rem;
    line-height: 1.25;
}

.resumo-card small {
    display: block;
    color: #718096;
    font-size: .68rem;
    margin-top: 3px;
}

.resumo-card .badge {
    display: inline-block;
    margin: 0;
    padding: 5px 7px;
    border-radius: 5px;
    font-size: .68rem;
}

.resumo-status .resumo-icon {
    background: #f5b301;
    color: #332500;
}

/* CARDS PRINCIPAIS */
.content .card {
    border: 1px solid #d7e1eb !important;
    border-radius: 9px !important;
    box-shadow: 0 3px 13px rgba(20,45,75,.06) !important;
    overflow: hidden;
    margin-bottom: 15px;
}

.content .card > .card-header {
    min-height: 47px;
    padding: 9px 14px !important;
    display: flex;
    align-items: center;
    border: 0 !important;
}

.content .card > .card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    color: inherit;
    font-size: .92rem;
    font-weight: 700;
}

.content .card > .card-header .card-title i {
    width: 27px;
    height: 27px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.15);
}

.content .card-primary > .card-header {
    background: #087df0 !important;
    color: #fff !important;
}

.content .card-success > .card-header {
    background: #16a085 !important;
    color: #fff !important;
}

.content .card-default > .card-header {
    background: #087df0 !important;
    color: #fff !important;
}

.content .card-secondary > .card-header {
    background: #087df0 !important;
    color: #fff !important;
}

.content .card-warning > .card-header {
    background: #f5b301 !important;
    color: #332500 !important;
}

.content .card-info > .card-header {
    background: #087df0 !important;
    color: #fff !important;
}

.content .card > .card-body {
    padding: 15px !important;
}

/* DADOS */
.content .card-primary {
    border-top: 3px solid #087df0 !important;
}

.content .card-success {
    border-top: 3px solid #16a085 !important;
}

.content .card-default,
.content .card-secondary,
.content .card-info {
    border-top: 3px solid #087df0 !important;
}

.content .card-warning {
    border-top: 3px solid #f5b301 !important;
}

.content .card-body p {
    color: #435b75;
    font-size: .79rem;
    margin-bottom: 10px;
    padding: 8px 10px;
    border-radius: 5px;
    background: #f7f9fb;
}

.content .card-body p:last-child {
    margin-bottom: 0;
}

.content .card-body p strong {
    color: #172f51;
}

/* BADGES */
.badge {
    border-radius: 5px;
    font-size: .68rem;
    padding: 5px 7px;
}

/* ROTA */
.card-success .card-body p {
    position: relative;
}

.card-success .card-body p strong {
    display: inline-block;
    min-width: 115px;
}

/* TRANSPORTE */
.card-default .card-body {
    background: #fff;
}

/* ANEXOS */
.table {
    border-color: #dce5ed;
}

.table thead th {
    background: #edf3f8;
    color: #29425f;
    border-color: #d7e1e9;
    font-size: .72rem;
    font-weight: 700;
}

.table td {
    color: #4b6178;
    border-color: #e1e8ee;
    font-size: .76rem;
    vertical-align: middle;
}

.table-hover tbody tr:hover {
    background: #f3f8fd;
}

.table .btn {
    min-height: 31px;
    padding: 5px 8px;
    border-radius: 5px;
}

/* PARADAS */
.card-warning .card-body ol {
    padding-left: 24px;
}

.card-warning .card-body li {
    color: #4b5f73;
    padding: 7px 8px;
    margin-bottom: 5px !important;
    border-radius: 5px;
    background: #fffaf0;
}

/* VIAGEM */
.card-info .card-body strong {
    color: #1d3859;
    font-size: .76rem;
}

.card-info .card-body .mt-1 {
    color: #4b6178;
    font-size: .8rem;
}

.card-info hr {
    border-top-color: #dbe4ec;
}

.card-info .table .badge-primary {
    background: #087df0;
}

.card-info .table .badge-info {
    background: #0f9fb2;
}

/* ALERTAS */
.alert {
    border-radius: 8px;
    border-width: 1px;
    box-shadow: 0 2px 7px rgba(15,23,42,.04);
    font-size: .8rem;
}

.alert-warning {
    background: #fff8e8;
    border-color: #f0d28a;
}

.alert-danger {
    background: #fff1f2;
    border-color: #f0b9bf;
}

.alert-info {
    background: #edf8fc;
    border-color: #b9e2ec;
}

/* MODAIS */
.modal-content {
    border: 0;
    border-radius: 9px;
    overflow: hidden;
    box-shadow: 0 12px 35px rgba(15,23,42,.22);
}

.modal-header {
    padding: 13px 16px;
}

.modal-body {
    padding: 16px;
}

.modal-footer {
    padding: 11px 16px;
    background: #f7f9fb;
    border-top: 1px solid #dce4ec;
}

.modal .form-control {
    border-radius: 6px;
    border-color: #c9d6e3;
}

.btn {
    border-radius: 6px;
    font-weight: 600;
    min-height: 37px;
}

/* RESPONSIVO */
@media (max-width: 992px) {
    .solicitacao-resumo {
        grid-template-columns: repeat(2, minmax(0, 1fr));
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

    .solicitacao-resumo {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .resumo-card {
        min-height: 70px;
        padding: 9px;
    }

    .resumo-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
        font-size: .95rem;
    }

    .content .card > .card-body {
        padding: 12px !important;
    }

    .table-responsive {
        overflow-x: auto;
    }
}

@media (max-width: 480px) {
    .solicitacao-resumo {
        grid-template-columns: 1fr;
    }

    .content .card-body p {
        font-size: .76rem;
    }
}


    /* =========================================================
       PADRÃO NOVO SIS20 — TIPOGRAFIA V2
       Somente apresentação. PHP, rotas, formulários, ações e JS
       existentes permanecem intactos.
       ========================================================= */

    .content-header h1 {
        font-size: 24px !important;
    }

    .content-header h1 i {
        font-size: 18px !important;
    }

    .content-header small {
        font-size: 12px !important;
    }

    .content-header .btn,
    .content .btn {
        font-size: 12px !important;
    }

    .solicitacao-resumo .resumo-card span {
        font-size: 12px !important;
    }

    .solicitacao-resumo .resumo-card strong:not(.badge) {
        font-size: 15px !important;
    }

    .solicitacao-resumo .resumo-card small {
        font-size: 11px !important;
    }

    .solicitacao-resumo .resumo-card .badge {
        font-size: 11px !important;
    }

    .content .card > .card-header .card-title {
        font-size: 15px !important;
    }

    .content .card-body p {
        font-size: 12.5px !important;
    }

    .content .card-body p strong {
        font-size: 12px !important;
    }

    .content .badge {
        font-size: 11px !important;
    }

    .content .table {
        font-size: 12.5px !important;
    }

    .content .table thead th {
        font-size: 11.5px !important;
    }

    .content .table td {
        font-size: 12.5px !important;
    }

    .content .card-info .card-body strong {
        font-size: 12px !important;
    }

    .content .card-info .card-body .mt-1 {
        font-size: 12.5px !important;
    }

    .content .alert {
        font-size: 12.5px !important;
    }

    .content .alert h5 {
        font-size: 15px !important;
    }

    .modal .modal-title {
        font-size: 15px !important;
    }

    .modal .modal-body,
    .modal .modal-footer,
    .modal label,
    .modal .form-control,
    .modal small {
        font-size: 12px !important;
    }

    @media (max-width: 768px) {
        .content-header h1 {
            font-size: 20px !important;
        }

        .content-header small {
            font-size: 12px !important;
        }

        .content .card-body p {
            font-size: 12.5px !important;
        }

        .content .table {
            font-size: 12.5px !important;
        }
    }
</style>
@stop

@section('content')

<div class="container-fluid">

    {{-- =========================================================
         RESUMO VISUAL - somente apresentação
         Usa exclusivamente dados já existentes nesta View.
    ========================================================== --}}
    <div class="solicitacao-resumo">

        <div class="resumo-card resumo-status">
            <div class="resumo-icon">
                <i class="fas fa-file-alt"></i>
            </div>
            <div>
                <span>Status</span>
                @if($solicitacao->status == 'PENDENTE')
                    <strong class="badge badge-warning">PENDENTE</strong>
                @elseif($solicitacao->status == 'APROVADO')
                    <strong class="badge badge-success">APROVADO</strong>
                @elseif($solicitacao->status == 'AGENDADO')
                    <strong class="badge badge-primary">AGENDADO</strong>
                @elseif($solicitacao->status == 'CANCELADO')
                    <strong class="badge badge-secondary">CANCELADO</strong>
                @elseif($solicitacao->status == 'REPROVADO')
                    <strong class="badge badge-danger">REPROVADO</strong>
                @else
                    <strong class="badge badge-secondary">{{ $solicitacao->status }}</strong>
                @endif
            </div>
        </div>

        <div class="resumo-card">
            <div class="resumo-icon">
                <i class="fas fa-user"></i>
            </div>
            <div>
                <span>Solicitante</span>
                <strong>
                    {{ $solicitacao->nome_solicitante
                        ?? $solicitacao->solicitante
                        ?? '-' }}
                </strong>
            </div>
        </div>

        <div class="resumo-card">
            <div class="resumo-icon">
                <i class="fas fa-hospital"></i>
            </div>
            <div>
                <span>Unidade</span>
                <strong>
                    {{ $solicitacao->unidade_solicitante
                        ?? $solicitacao->unidade
                        ?? '-' }}
                </strong>
            </div>
        </div>

        <div class="resumo-card">
            <div class="resumo-icon">
                <i class="fas fa-bus"></i>
            </div>
            <div>
                <span>Tipo de Serviço</span>
                <strong>{{ $solicitacao->tipo_servico ?? '-' }}</strong>
                <small>
                    {{ $solicitacao->quantidade_passageiros ?? 0 }}
                    {{ ((int) ($solicitacao->quantidade_passageiros ?? 0) === 1) ? 'passageiro' : 'passageiros' }}
                </small>
            </div>
        </div>

    </div>


    @if(session('error'))
<div class="alert alert-danger mb-3">
    <h5>
        <i class="fas fa-exclamation-triangle"></i>
        Não foi possível realizar o cancelamento
    </h5>

    <p class="mb-0">
        {{ session('error') }}
    </p>
</div>
    @endif

    @if(session('success'))
        <div class="callout callout-success mb-3">
            <h5>
                <i class="fas fa-check-circle"></i>
                Operação realizada
            </h5>
            <p class="mb-0">{{ session('success') }}</p>
        </div>
    @endif

    <div class="row">


        {{-- =========================================================
             DADOS DA SOLICITAÇÃO
        ========================================================== --}}

        <div class="col-12 col-md-6">

            <div class="card card-primary card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-info-circle"></i>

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

                        {{ $solicitacao->tipo_servico }}

                    </p>


                    <p>

                        <strong>Unidade:</strong>

                        {{ $solicitacao->unidade_solicitante
                            ?? $solicitacao->unidade
                            ?? '-'
                        }}

                    </p>


                    <p>

                        <strong>Solicitante:</strong>

                        {{ $solicitacao->nome_solicitante
                            ?? $solicitacao->solicitante
                            ?? '-'
                        }}

                    </p>


                    <p class="mb-0">

                        <strong>Status:</strong>


                        @if($solicitacao->status == 'PENDENTE')

                            <span class="badge badge-warning">

                                PENDENTE

                            </span>


                        @elseif($solicitacao->status == 'APROVADO')

                            <span class="badge badge-success">

                                APROVADO

                            </span>


                        @elseif($solicitacao->status == 'AGENDADO')

                            <span class="badge badge-primary">

                                AGENDADO

                            </span>


                        @elseif($solicitacao->status == 'CANCELADO')

                            <span class="badge badge-secondary">

                                CANCELADO

                            </span>


                        @elseif($solicitacao->status == 'REPROVADO')

                            <span class="badge badge-danger">

                                REPROVADO

                            </span>


                        @else

                            <span class="badge badge-secondary">

                                {{ $solicitacao->status }}

                            </span>

                        @endif

                    </p>

                </div>

            </div>

        </div>



        {{-- =========================================================
             ROTA E HORÁRIO
        ========================================================== --}}

        <div class="col-12 col-md-6">

            <div class="card card-success card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-route"></i>

                        Rota e Horário

                    </h3>

                </div>


                <div class="card-body">

                    <p>

                        <strong>Origem:</strong>

                        {{ $solicitacao->origem
                            ?? $solicitacao->unidade_origem
                            ?? '-'
                        }}

                    </p>


                    <p>

                        <strong>Destino:</strong>

                        {{ $solicitacao->destino
                            ?? $solicitacao->unidade_destino
                            ?? '-'
                        }}

                    </p>


                    <p>

                        <strong>Data saída:</strong>

                        {{ $solicitacao->data_saida
                            ? \Carbon\Carbon::parse(
                                $solicitacao->data_saida
                            )->format('d/m/Y')
                            : '-'
                        }}

                    </p>


                    <p>

                        <strong>Hora saída:</strong>

                        {{ $solicitacao->hora_saida
                            ? substr(
                                $solicitacao->hora_saida,
                                0,
                                5
                            )
                            : '-'
                        }}

                    </p>


                    <p>

                        <strong>Necessita retorno:</strong>

                        @if($solicitacao->necessita_retorno)

                            <span class="badge badge-success">

                                SIM

                            </span>

                        @else

                            <span class="badge badge-secondary">

                                NÃO

                            </span>

                        @endif

                    </p>


                    <p>

                        <strong>Data retorno:</strong>

                        {{ $solicitacao->data_retorno
                            ? \Carbon\Carbon::parse(
                                $solicitacao->data_retorno
                            )->format('d/m/Y')
                            : '-'
                        }}

                    </p>


                    <p class="mb-0">

                        <strong>Hora retorno:</strong>

                        {{ $solicitacao->hora_retorno
                            ? substr(
                                $solicitacao->hora_retorno,
                                0,
                                5
                            )
                            : '-'
                        }}

                    </p>

                </div>

            </div>

        </div>



        {{-- =========================================================
             INFORMAÇÕES DO TRANSPORTE
        ========================================================== --}}

        <div class="col-12">

            <div class="card card-default card-outline">

                <div class="card-header">

                    <h3 class="card-title">

                        <i class="fas fa-users"></i>

                        Informações do Transporte

                    </h3>

                </div>


                <div class="card-body">

                    <div class="row">

                        <div class="col-12 col-md-6">

                            <p>

                                <strong>Passageiro:</strong>

                                {{ $solicitacao->passageiro ?? '-' }}

                            </p>


                            <p>

                                <strong>Quantidade passageiros:</strong>

                                {{ $solicitacao->quantidade_passageiros ?? '-' }}

                            </p>


                            <p>

                                <strong>Descrição Documento:</strong>

                                {{ $solicitacao->descricao_documento ?? '-' }}

                            </p>

                        </div>


                        <div class="col-12 col-md-6">

                            <p>

                                <strong>Motivo:</strong>

                                {{ $solicitacao->motivo ?? '-' }}

                            </p>


                            <p class="mb-0">

                                <strong>Observação:</strong>

                                {{ $solicitacao->observacao ?? '-' }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>



        {{-- =========================================================
             ANEXOS DA SOLICITAÇÃO
        ========================================================== --}}
        <div class="col-12">
            <div class="card card-secondary card-outline">
                <div class="card-header">
                    <h3 class="card-title">
                        <i class="fas fa-paperclip"></i>
                        Anexos da Solicitação
                    </h3>
                </div>

                <div class="card-body">
                    @if(isset($anexos) && $anexos->isNotEmpty())
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover mb-0">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Arquivo</th>
                                        <th style="width: 180px;">Tamanho</th>
                                        <th style="width: 190px;">Data</th>
                                        <th class="text-center" style="width: 140px;">Ações</th>
                                    </tr>
                                </thead>

                                <tbody>
                                    @foreach($anexos as $anexo)
                                        <tr>
                                            <td class="align-middle">
                                                <i class="fas fa-file-alt text-primary mr-2"></i>
                                                {{ $anexo->nome_original }}
                                            </td>

                                            <td class="align-middle">
                                                {{ $anexo->tamanho_formatado }}
                                            </td>

                                            <td class="align-middle">
                                                {{ optional($anexo->created_at)->format('d/m/Y H:i') }}
                                            </td>

                                            <td class="text-center align-middle">
                                                <a
                                                    href="{{ route('transportes.solicitacoes.anexos.visualizar', $anexo->id) }}"
                                                    target="_blank"
                                                    class="btn btn-sm btn-info"
                                                    title="Visualizar arquivo">
                                                    <i class="fas fa-eye"></i>
                                                </a>

                                                <a
                                                    href="{{ route('transportes.solicitacoes.anexos.baixar', $anexo->id) }}"
                                                    class="btn btn-sm btn-primary"
                                                    title="Baixar arquivo">
                                                    <i class="fas fa-download"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-muted">
                            <i class="fas fa-paperclip mr-1"></i>
                            Nenhum arquivo anexado.
                        </div>
                    @endif
                </div>
            </div>
        </div>


        {{-- =========================================================
             PARADAS DO REMANEJAMENTO
        ========================================================== --}}

        @if(in_array((int) $solicitacao->tipo_servico_id, [2, 3], true) && isset($paradas) && $paradas->count())

            <div class="col-12">

                <div class="card card-warning card-outline">

                    <div class="card-header">

                        <h3 class="card-title">

                            <i class="fas fa-map-marker-alt"></i>

                            Paradas do Transporte

                        </h3>

                    </div>

                    <div class="card-body">

                        <ol class="mb-0">

                            @foreach($paradas as $parada)

                                <li class="mb-2">

                                    @if(!empty($parada->unidade))

                                        {{ $parada->unidade }}

                                    @elseif(!empty($parada->local))

                                        {{ $parada->local }}

                                    @elseif(!empty($parada->nome))

                                        {{ $parada->nome }}

                                    @else

                                        -

                                    @endif

                                </li>

                            @endforeach

                        </ol>

                    </div>

                </div>

            </div>

        @endif


        {{-- =========================================================
             INFORMAÇÕES DA VIAGEM
        ========================================================== --}}

        @if(isset($viagens) && $viagens->count())

            <div class="col-12">

                @foreach($viagens as $viagem)

                    <div class="card card-info card-outline">

                        <div class="card-header">

                            <h3 class="card-title">

                                <i class="fas fa-route"></i>

                                Informações da Viagem #{{ $viagem->id }}

                            </h3>

                        </div>


                        <div class="card-body">

                            <div class="row">


                                {{-- DATA --}}

                                <div class="col-12 col-md-4">

                                    <strong>

                                        <i class="far fa-calendar-alt"></i>

                                        Data da viagem:

                                    </strong>

                                    <p class="mt-1">

                                        {{ $viagem->data_viagem
                                            ? \Carbon\Carbon::parse(
                                                $viagem->data_viagem
                                            )->format('d/m/Y')
                                            : '-'
                                        }}

                                    </p>

                                </div>


                                {{-- STATUS --}}

                                <div class="col-12 col-md-4">

                                    <strong>

                                        <i class="fas fa-info-circle"></i>

                                        Status:

                                    </strong>

                                    <p class="mt-1">

                                        @if($viagem->status === 'AGENDADA')

                                            <span class="badge badge-success">

                                                AGENDADA

                                            </span>

                                        @elseif($viagem->status === 'CANCELADA')

                                            <span class="badge badge-danger">

                                                CANCELADA

                                            </span>

                                        @else

                                            <span class="badge badge-secondary">

                                                {{ $viagem->status ?? '-' }}

                                            </span>

                                        @endif

                                    </p>

                                </div>


                                {{-- QUANTIDADE DE SOLICITAÇÕES --}}

                                <div class="col-12 col-md-4">

                                    <strong>

                                        <i class="fas fa-users"></i>

                                        Solicitações na viagem:

                                    </strong>

                                    <p class="mt-1">

                                        {{ $viagem->solicitacoes->count() }}

                                    </p>

                                </div>

                            </div>


                            {{-- =================================================
                                 OBSERVAÇÃO DA VIAGEM
                            ================================================== --}}

                            @if($viagem->observacao)

                                <div class="alert alert-info mt-2 mb-0">

                                    <h5>

                                        <i class="fas fa-comment-alt"></i>

                                        Observação da viagem

                                    </h5>


                                    <div class="mt-2">

                                        {!! nl2br(
                                            e($viagem->observacao)
                                        ) !!}

                                    </div>

                                </div>

                            @else

                                <div class="text-muted mt-2">

                                    <i class="fas fa-info-circle"></i>

                                    Não há observação registrada para esta
                                    viagem.

                                </div>

                            @endif


                            {{-- =================================================
                                 TRECHOS DA VIAGEM
                            ================================================== --}}

                            @if($viagem->trechos->count())

                                <hr>

                                <h5>

                                    <i class="fas fa-road"></i>

                                    Trechos

                                </h5>


                                <div class="table-responsive">

                                    <table class="table table-bordered table-sm">

                                        <thead>

                                            <tr>

                                                <th>Tipo</th>

                                                <th>Origem</th>

                                                <th>Destino</th>

                                                <th>Saída</th>

                                                <th>Veículo</th>

                                                <th>Motorista</th>

                                            </tr>

                                        </thead>


                                        <tbody>

                                            @foreach($viagem->trechos as $trecho)

                                                <tr>

                                                    <td>

                                                        @if($trecho->tipo === 'IDA')

                                                            <span class="badge badge-primary">

                                                                IDA

                                                            </span>

                                                        @else

                                                            <span class="badge badge-info">

                                                                RETORNO

                                                            </span>

                                                        @endif

                                                    </td>


                                                    <td>

                                                        {{ $trecho->origem ?? '-' }}

                                                    </td>


                                                    <td>

                                                        {{ $trecho->destino ?? '-' }}

                                                    </td>


                                                    <td>

                                                        {{ $trecho->hora_saida
                                                            ? substr(
                                                                $trecho->hora_saida,
                                                                0,
                                                                5
                                                            )
                                                            : '-'
                                                        }}

                                                    </td>


                                                    <td>

                                                        @if($trecho->veiculo)

                                                            {{ $trecho->veiculo->descricao
                                                                ?? $trecho->veiculo->modelo
                                                                ?? '-'
                                                            }}

                                                        @elseif($trecho->motoboy)

                                                            Motoboy

                                                        @else

                                                            -

                                                        @endif

                                                    </td>


                                                    <td>

                                                        @if($trecho->motorista)

                                                            {{ $trecho->motorista->nome }}

                                                        @elseif($trecho->motoboy)

                                                            {{ $trecho->motoboy->nome }}

                                                        @else

                                                            -

                                                        @endif

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @endif

                        </div>

                    </div>

                @endforeach

            </div>

        @endif



        {{-- =========================================================
             MOTIVO DA REPROVAÇÃO
        ========================================================== --}}

        @if($solicitacao->status == 'REPROVADO')

            <div class="col-12">

                <div class="alert alert-danger">

                    <strong>

                        <i class="fas fa-times-circle"></i>

                        Motivo da reprovação:

                    </strong>

                    <div class="mt-2">

                        {{ $solicitacao->justificativa_reprovacao ?? '-' }}

                    </div>

                </div>

            </div>

        @endif



        {{-- =========================================================
             AÇÕES
        ========================================================== --}}

        @if($solicitacao->status == 'PENDENTE')

            <div class="col-12 mb-3">


                {{-- <form
                    action="{{ route(
                        'transportes.solicitacoes.aprovar',
                        $solicitacao->id
                    ) }}"
                    method="POST"
                    class="d-inline">

                    @csrf

                    <button
                        type="submit"
                        class="btn btn-success"
                        onclick="return confirm(
                            'Deseja aprovar esta solicitação?'
                        )">

                        <i class="fas fa-check"></i>

                        Aprovar

                    </button>

                </form>


                <button
                    type="button"
                    class="btn btn-danger"
                    data-toggle="modal"
                    data-target="#modalReprovar">

                    <i class="fas fa-times"></i>

                    Reprovar

                </button> --}}

            </div>

        @endif


        {{-- =========================================================
             CANCELAMENTO PELO SOLICITANTE
        ========================================================== --}}

        @if(
            Auth::id() == $solicitacao->id_usuario_solicitante
            && $solicitacao->status === 'AGENDADO'
            && (
                (int) $solicitacao->tipo_servico_id === 2
                ||
                (
                    isset($agendamentoAtivo)
                    && $agendamentoAtivo
                )
            )
        )

            <div class="col-12 mb-3">

                <div class="alert alert-warning">

                    <div class="d-flex flex-column flex-md-row
                                justify-content-between
                                align-items-md-center">

                        <div class="mb-3 mb-md-0">

                            <strong>
                                <i class="fas fa-calendar-check"></i>
                                Agendamento realizado
                            </strong>

                            <div class="mt-1">
                                O transporte já foi agendado.
                                Caso não precise mais do serviço,
                                você pode solicitar o cancelamento.
                            </div>

                        </div>


                        <button
                            type="button"
                            class="btn btn-danger"
                            data-toggle="modal"
                            data-target="#modalCancelarAgendamento">

                            <i class="fas fa-ban"></i>

                            Cancelar agendamento

                        </button>

                    </div>

                </div>

            </div>

        @endif


        {{-- =========================================================
             CANCELAMENTO REGISTRADO
        ========================================================== --}}

        @if(
            $solicitacao->status === 'CANCELADO'
            && !empty($solicitacao->justificativa_cancelamento)
        )

            <div class="col-12 mb-3">

                <div class="alert alert-danger">

                    <h5 class="mb-2">

                        <i class="fas fa-ban"></i>

                        Agendamento cancelado

                    </h5>

                    <strong>Observação do cancelamento:</strong>

                    <div class="mt-2">

                        {!! nl2br(
                            e($solicitacao->justificativa_cancelamento)
                        ) !!}

                    </div>

                </div>

            </div>

        @endif


    </div>

</div>


{{-- ================================================================
     MODAL REPROVAR
================================================================ --}}

@if($solicitacao->status == 'PENDENTE')

    <div
        class="modal fade"
        id="modalReprovar"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modalReprovarLabel"
        aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">


                <form
                    action="{{ route(
                        'transportes.solicitacoes.reprovar',
                        $solicitacao->id
                    ) }}"
                    method="POST">

                    @csrf


                    <div class="modal-header bg-danger">

                        <h5
                            class="modal-title text-white"
                            id="modalReprovarLabel">

                            Reprovar Solicitação

                        </h5>


                        <button
                            type="button"
                            class="close text-white"
                            data-dismiss="modal"
                            aria-label="Fechar">

                            <span aria-hidden="true">&times;</span>

                        </button>

                    </div>


                    <div class="modal-body">

                        <div class="form-group">

                            <label>

                                Justificativa

                            </label>


                            <textarea
                                name="justificativa_reprovacao"
                                class="form-control"
                                rows="4"
                                required></textarea>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                            Cancelar

                        </button>


                        <button
                            type="submit"
                            class="btn btn-danger">

                            Confirmar Reprovação

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endif


{{-- ================================================================
     MODAL CANCELAR AGENDAMENTO PELO SOLICITANTE
================================================================ --}}

@if(
    Auth::id() == $solicitacao->id_usuario_solicitante
    && $solicitacao->status === 'AGENDADO'
    && (
        (int) $solicitacao->tipo_servico_id === 2
        ||
        (
            isset($agendamentoAtivo)
            && $agendamentoAtivo
        )
    )
)

    <div
        class="modal fade"
        id="modalCancelarAgendamento"
        tabindex="-1"
        role="dialog"
        aria-labelledby="modalCancelarAgendamentoLabel"
        aria-hidden="true">

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form
                    action="{{ route(
                        'transportes.solicitacoes.cancelar.agendamento',
                        $solicitacao->id
                    ) }}"
                    method="POST">

                    @csrf


                    <div class="modal-header bg-danger">

                        <h5
                            class="modal-title text-white"
                            id="modalCancelarAgendamentoLabel">

                            <i class="fas fa-ban"></i>

                            Cancelar agendamento

                        </h5>


                        <button
                            type="button"
                            class="close text-white"
                            data-dismiss="modal"
                            aria-label="Fechar">

                            <span aria-hidden="true">&times;</span>

                        </button>

                    </div>


                    <div class="modal-body">

                        <div class="alert alert-warning">

                            <i class="fas fa-exclamation-triangle"></i>

                            O agendamento será cancelado e esta ação
                            ficará registrada no histórico da solicitação.

                        </div>


                        <div class="form-group">

                            <label for="motivo_cancelamento">

                                Observação / motivo do cancelamento
                                <span class="text-danger">*</span>

                            </label>

                            <textarea
                                id="motivo_cancelamento"
                                name="motivo_cancelamento"
                                class="form-control"
                                rows="4"
                                maxlength="1000"
                                required
                                placeholder="Informe o motivo do cancelamento..."></textarea>

                            <small class="form-text text-muted">

                                Esta informação ficará registrada no histórico
                                da solicitação.

                            </small>

                        </div>

                    </div>


                    <div class="modal-footer">

                        <button
                            type="button"
                            class="btn btn-secondary"
                            data-dismiss="modal">

                            <i class="fas fa-arrow-left"></i>

                            Voltar

                        </button>


                        <button
                            type="submit"
                            class="btn btn-danger">

                            <i class="fas fa-ban"></i>

                            Confirmar cancelamento

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endif

@stop