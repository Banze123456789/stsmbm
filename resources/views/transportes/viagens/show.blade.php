@extends('adminlte::page')

@section('title', 'Detalhes da Viagem')

@section('content_header')

<div class="d-flex justify-content-between align-items-center flex-wrap">

    <div>

        <h1 class="mb-0">

            <i class="fas fa-route"></i>

            Viagem #{{ $viagem->id }}

        </h1>

        <small class="text-muted">

            Detalhes da viagem e solicitações vinculadas

        </small>

    </div>


    <div class="mt-2 mt-md-0">

        <a
            href="{{ route('transportes.viagens.index') }}{{ request()->filled('data_inicial') || request()->filled('data_final') ? '?' . http_build_query(request()->only(['data_inicial', 'data_final'])) : '' }}"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>

@stop


@section('content')


{{-- ===================================================== --}}
{{-- MENSAGENS --}}
{{-- ===================================================== --}}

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

        <i class="fas fa-exclamation-triangle"></i>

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


{{-- ===================================================== --}}
{{-- DADOS DA VIAGEM --}}
{{-- ===================================================== --}}

<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-info-circle"></i>

            Dados da Viagem

        </h3>

    </div>


    <div class="card-body">

        <div class="row">

            <div class="col-md-3 col-sm-6">

                <label>Número</label>

                <input
                    type="text"
                    class="form-control"
                    value="#{{ $viagem->id }}"
                    readonly
                >

            </div>


            <div class="col-md-3 col-sm-6 mt-3 mt-md-0">

                <label>Data</label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}"
                    readonly
                >

            </div>


            <div class="col-md-3 col-sm-6 mt-3 mt-md-0">

                <label>Status</label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $viagem->status }}"
                    readonly
                >

            </div>


            <div class="col-md-3 col-sm-6 mt-3 mt-md-0">

                <label>Criada em</label>

                <input
                    type="text"
                    class="form-control"
                    value="{{ $viagem->created_at ? $viagem->created_at->format('d/m/Y H:i') : '-' }}"
                    readonly
                >

            </div>

        </div>


        {{-- ================================================= --}}
        {{-- OBSERVAÇÃO DO ADMINISTRADOR --}}
        {{-- ================================================= --}}

        @if(!empty($viagem->observacao))

            <div class="row mt-3">

                <div class="col-md-12">

                    <label>

                        <i class="fas fa-user-shield"></i>

                        Observação do administrador

                    </label>

                    <textarea
                        class="form-control"
                        rows="3"
                        readonly
                    >{{ $viagem->observacao }}</textarea>

                </div>

            </div>

        @endif


        {{-- ================================================= --}}
        {{-- OBSERVAÇÃO DA SOLICITAÇÃO PRINCIPAL --}}
        {{-- ================================================= --}}

        @if(isset($solicitacao) && !empty($solicitacao->observacao))

            <div class="row mt-3">

                <div class="col-md-12">

                    <label>

                        <i class="fas fa-comment-alt"></i>

                        Observação da solicitação

                    </label>

                    <textarea
                        class="form-control"
                        rows="2"
                        readonly
                    >{{ $solicitacao->observacao }}</textarea>

                </div>

            </div>

        @endif

    </div>

</div>


{{-- ===================================================== --}}
{{-- SOLICITAÇÕES VINCULADAS --}}
{{-- ===================================================== --}}

<div class="card card-success">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-users"></i>

            Solicitações vinculadas

        </h3>

    </div>


    <div class="card-body">

        @php

            /*
            |--------------------------------------------------------------------------
            | Solicitações que já possuem RETORNO nesta viagem
            |--------------------------------------------------------------------------
            |
            | A identificação é feita pelo trecho_id da tabela:
            |
            | transportes_viagem_solicitacoes
            |
            | Isso é importante porque uma mesma solicitação pode possuir:
            |
            | IDA     -> trecho 14
            | RETORNO -> trecho 16
            |
            | Portanto não podemos simplesmente verificar se existe algum
            | retorno na viagem.
            |
            */

            $idsSolicitacoesRetorno =
                \DB::table('transportes_viagem_solicitacoes')
                    ->where('viagem_id', $viagem->id)
                    ->whereIn(
                        'trecho_id',
                        $viagem->trechos
                            ->where('tipo', 'RETORNO')
                            ->pluck('id')
                    )
                    ->pluck('solicitacao_id')
                    ->unique();

        @endphp


        @php

            /*
            |--------------------------------------------------------------------------
            | Solicitações para exibição
            |--------------------------------------------------------------------------
            | Uma solicitação pode possuir dois vínculos na tabela pivot:
            | IDA e RETORNO. O belongsToMany pode devolver o mesmo ID duas vezes.
            | Exibimos cada solicitação uma única vez e ignoramos CANCELADO.
            */

            $solicitacoesExibicao =
                $viagem->solicitacoes
                    ->filter(function ($item) {

                        return $item->status !== 'CANCELADO';

                    })
                    ->unique('id')
                    ->values();

        @endphp


        @forelse($solicitacoesExibicao as $solicitacao)

            @php

                $retornoAgendado =
                    $idsSolicitacoesRetorno->contains(
                        $solicitacao->id
                    );

            @endphp


            <div class="card card-outline card-primary mb-4">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div>

                            <strong>

                                <i class="fas fa-file-alt text-primary"></i>

                                Solicitação #{{ $solicitacao->id }}

                            </strong>

                        </div>


                        <div class="mt-2 mt-md-0">

                            <form
                                method="POST"
                                class="form-remover-solicitacao d-inline"
                                action="{{ route(
                                    'transportes.viagens.remover.solicitacao',
                                    [$viagem->id, $solicitacao->id]
                                ) }}"
                            >

                                @csrf


                                @php
                                    /*
                                    |--------------------------------------------------------------------------
                                    | Regra do botão de remoção/cancelamento
                                    |--------------------------------------------------------------------------
                                    |
                                    | Passageiro e Motoboy:
                                    | - somente 1 solicitação ativa -> cancelar a viagem inteira
                                    | - mais de 1 solicitação ativa -> remover somente esta solicitação
                                    |
                                    | Remanejamento:
                                    | - mantém a regra atual.
                                    |
                                    */

                                    $tipoServicoId =
                                        (int) ($solicitacao->tipo_servico_id ?? 0);

                                    $cancelarViagem =
                                        $solicitacoesExibicao->count() === 1;

                                @endphp

                                <button
                                    type="submit"
                                    class="btn btn-danger btn-sm"
                                    data-cancelar-viagem="{{ $cancelarViagem ? '1' : '0' }}"
                                >

                                    <i class="fas fa-trash"></i>

                                    @if($cancelarViagem)

                                        Cancelar Viagem

                                    @else

                                        Remover Solicitação

                                    @endif

                                </button>

                            </form>

                        </div>

                    </div>

                </div>


                <div class="card-body">


                    {{-- ================================================= --}}
                    {{-- DADOS PRINCIPAIS --}}
                    {{-- ================================================= --}}

                    <div class="row">

                        <div class="col-md-4">

                            <label>

                                <i class="fas fa-user-tie text-primary"></i>

                                Solicitante

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->usuarioSolicitante->nome ?? 'Não informado' }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-4 mt-3 mt-md-0">

                            <label>

                                <i class="fas fa-building text-info"></i>

                                Unidade solicitante

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->unidade->unidade
                                    ?? (\App\Models\Unidade::find($solicitacao->idunidade)->unidade ?? 'Não informada')
                                }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-4 mt-3 mt-md-0">

                            <label>

                                <i class="fas fa-cogs text-secondary"></i>

                                Tipo de serviço

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->tipoServico->descricao ?? 'Não informado' }}"
                                readonly
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- PASSAGEIRO --}}
                    {{-- ================================================= --}}

                    <div class="row mt-3">

                        <div class="col-md-6">

                            <label>

                                <i class="fas fa-user text-success"></i>

                                Passageiro

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->passageiro ?? 'Não informado' }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-3 mt-3 mt-md-0">

                            <label>

                                <i class="fas fa-users"></i>

                                Quantidade

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->pivot->quantidade_passageiros ?? $solicitacao->quantidade_passageiros ?? 0 }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-3 mt-3 mt-md-0">

                            <label>

                                <i class="fas fa-info-circle"></i>

                                Status

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->status }}"
                                readonly
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- ORIGEM / DESTINO --}}
                    {{-- ================================================= --}}

                    <div class="row mt-3">

                        <div class="col-md-6">

                            <label>

                                <i class="fas fa-map-marker-alt text-danger"></i>

                                Origem

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->origem ?? '-' }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-6 mt-3 mt-md-0">

                            <label>

                                <i class="fas fa-map-marker-alt text-success"></i>

                                Destino

                            </label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $solicitacao->destino ?? '-' }}"
                                readonly
                            >

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- ANEXOS DA SOLICITAÇÃO --}}
                    {{-- ================================================= --}}

                    @php
                        /*
                        |--------------------------------------------------------------------------
                        | Anexos da solicitação
                        |--------------------------------------------------------------------------
                        | Busca diretamente pelo solicitacao_id, seguindo a mesma
                        | lógica já utilizada nas demais telas de Transportes.
                        */
                        $anexosSolicitacao = \App\Models\Transportes\SolicitacaoAnexo::where(
                            'solicitacao_id',
                            $solicitacao->id
                        )
                            ->orderBy('created_at')
                            ->get();
                    @endphp

                    <div class="card card-outline card-secondary mt-4">

                        <div class="card-header">

                            <h5 class="card-title mb-0">

                                <i class="fas fa-paperclip"></i>

                                Anexos

                                @if($anexosSolicitacao->count())

                                    <span class="badge badge-secondary ml-2">
                                        {{ $anexosSolicitacao->count() }}
                                    </span>

                                @endif

                            </h5>

                        </div>

                        <div class="card-body">

                            @if($anexosSolicitacao->count())

                                <div class="table-responsive">

                                    <table class="table table-sm table-bordered table-hover mb-0">

                                        <thead class="thead-light">

                                            <tr>

                                                <th>Arquivo</th>

                                                <th class="text-center" style="width: 120px;">
                                                    Tamanho
                                                </th>

                                                <th class="text-center" style="width: 190px;">
                                                    Ações
                                                </th>

                                            </tr>

                                        </thead>

                                        <tbody>

                                            @foreach($anexosSolicitacao as $anexo)

                                                @php
                                                    $tamanho = (int) ($anexo->tamanho ?? 0);

                                                    if ($tamanho >= 1024 * 1024) {
                                                        $tamanhoFormatado = number_format(
                                                            $tamanho / (1024 * 1024),
                                                            2,
                                                            ',',
                                                            '.'
                                                        ) . ' MB';
                                                    } elseif ($tamanho >= 1024) {
                                                        $tamanhoFormatado = number_format(
                                                            $tamanho / 1024,
                                                            2,
                                                            ',',
                                                            '.'
                                                        ) . ' KB';
                                                    } else {
                                                        $tamanhoFormatado = $tamanho . ' B';
                                                    }
                                                @endphp

                                                <tr>

                                                    <td class="align-middle">

                                                        <i class="fas fa-file mr-1 text-secondary"></i>

                                                        {{ $anexo->nome_original }}

                                                    </td>

                                                    <td class="text-center align-middle">

                                                        {{ $tamanhoFormatado }}

                                                    </td>

                                                    <td class="text-center align-middle">

                                                        <a
                                                            href="{{ route(
                                                                'transportes.solicitacoes.anexos.visualizar',
                                                                $anexo->id
                                                            ) }}"
                                                            target="_blank"
                                                            class="btn btn-info btn-sm"
                                                            title="Visualizar arquivo"
                                                        >

                                                            <i class="fas fa-eye"></i>
                                                            Visualizar

                                                        </a>

                                                        <a
                                                            href="{{ route(
                                                                'transportes.solicitacoes.anexos.baixar',
                                                                $anexo->id
                                                            ) }}"
                                                            class="btn btn-secondary btn-sm"
                                                            title="Baixar arquivo"
                                                        >

                                                            <i class="fas fa-download"></i>
                                                            Baixar

                                                        </a>

                                                    </td>

                                                </tr>

                                            @endforeach

                                        </tbody>

                                    </table>

                                </div>

                            @else

                                <div class="text-muted">

                                    <i class="fas fa-info-circle"></i>

                                    Nenhum arquivo anexado a esta solicitação.

                                </div>

                            @endif

                        </div>

                    </div>


                    {{-- ================================================= --}}
                    {{-- PARADAS DO REMANEJAMENTO --}}
                    {{-- ================================================= --}}

                    @if(in_array(
                        (int) ($solicitacao->tipo_servico_id ?? 0),
                        [2, 3],
                        true
                    )
                    && isset($solicitacao->paradas)
                    && $solicitacao->paradas->count())

                        <div class="card card-outline card-warning mt-4">

                            <div class="card-header">

                                <h5 class="card-title mb-0">

                                    <i class="fas fa-map-marker-alt"></i>

                                    Paradas

                                    <span class="badge badge-warning ml-2">
                                        {{ $solicitacao->paradas->count() }}
                                        {{ $solicitacao->paradas->count() == 1 ? 'parada' : 'paradas' }}
                                    </span>

                                </h5>

                            </div>

                            <div class="card-body">

                                @foreach($solicitacao->paradas->sortBy('ordem') as $parada)

                                    <div class="d-flex align-items-center mb-2">

                                        <span class="badge badge-secondary mr-2">
                                            {{ $loop->iteration }}
                                        </span>

                                        <span>

                                            @if($parada->unidade && is_object($parada->unidade))
                                                {{ $parada->unidade->unidade ?? 'Unidade não informada' }}
                                            @elseif(!empty($parada->unidade))
                                                {{ $parada->unidade }}
                                            @elseif(!empty($parada->local))
                                                {{ $parada->local }}
                                            @else
                                                Não informado
                                            @endif

                                        </span>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    @endif


                    {{-- ================================================= --}}
                    {{-- RETORNO --}}
                    {{-- ================================================= --}}

                    @if($solicitacao->necessita_retorno)

                        <div class="card card-outline card-warning mt-4">

                            <div class="card-header">

                                <div class="d-flex justify-content-between align-items-center flex-wrap">

                                    <h5 class="card-title mb-0">

                                        <i class="fas fa-undo"></i>

                                        Retorno

                                    </h5>


                                    @if(!$retornoAgendado)

                                        <div class="mt-2 mt-md-0">

                                            <a
                                                href="{{ route(
                                                    'transportes.viagens.create',
                                                    $solicitacao->id
                                                ) }}"
                                                class="btn btn-warning btn-sm"
                                            >

                                                <i class="fas fa-undo-alt"></i>

                                                Agendar Retorno

                                            </a>

                                        </div>

                                    @endif

                                </div>

                            </div>


                            <div class="card-body">

                                @if($retornoAgendado)

                                    <div class="alert alert-success">

                                        <i class="fas fa-check-circle"></i>

                                        O retorno desta solicitação já está agendado nesta viagem.

                                    </div>

                                @else

                                    <div class="alert alert-warning">

                                        <i class="fas fa-clock"></i>

                                        O retorno desta solicitação ainda não foi agendado.

                                    </div>

                                @endif


                                <div class="row">

                                    <div class="col-md-4">

                                        <label>Data retorno</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="{{ $solicitacao->data_retorno ? \Carbon\Carbon::parse($solicitacao->data_retorno)->format('d/m/Y') : '-' }}"
                                            readonly
                                        >

                                    </div>


                                    <div class="col-md-4 mt-3 mt-md-0">

                                        <label>Horário retorno</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="{{ $solicitacao->hora_retorno ? substr($solicitacao->hora_retorno, 0, 5) : '-' }}"
                                            readonly
                                        >

                                    </div>


                                    <div class="col-md-4 mt-3 mt-md-0">

                                        <label>Retorno</label>

                                        <input
                                            type="text"
                                            class="form-control"
                                            value="Sim"
                                            readonly
                                        >

                                    </div>

                                </div>

                            </div>

                        </div>

                    @endif


                    {{-- ================================================= --}}
                    {{-- OBSERVAÇÃO DA SOLICITAÇÃO --}}
                    {{-- ================================================= --}}

                    @if(!empty($solicitacao->observacao))

                        <div class="row mt-3">

                            <div class="col-md-12">

                                <label>

                                    <i class="fas fa-comment-alt"></i>

                                    Observação da solicitação

                                </label>

                                <textarea
                                    class="form-control"
                                    rows="2"
                                    readonly
                                >{{ $solicitacao->observacao }}</textarea>

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        @empty

            <div class="alert alert-warning">

                <i class="fas fa-exclamation-triangle"></i>

                Nenhuma solicitação vinculada nesta viagem.

            </div>

        @endforelse

    </div>

</div>


{{-- ===================================================== --}}
{{-- TRECHOS DA VIAGEM --}}
{{-- ===================================================== --}}

<div class="card card-info">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-road"></i>

            Trechos da viagem

        </h3>

    </div>


    <div class="card-body">

        @forelse(
            $viagem->trechos->filter(function ($trecho) {

                return isset($trecho->solicitacoes)
                    && $trecho->solicitacoes->isNotEmpty();

            }) as $trecho
        )

            <div class="card card-outline card-secondary mb-4">

                <div class="card-header">

                    <div class="d-flex justify-content-between align-items-center flex-wrap">

                        <div>

                            @if($trecho->tipo == 'IDA')

                                <span class="badge badge-primary">

                                    <i class="fas fa-arrow-right"></i>

                                    IDA

                                </span>

                            @else

                                <span class="badge badge-warning">

                                    <i class="fas fa-arrow-left"></i>

                                    RETORNO

                                </span>

                            @endif

                        </div>


                        <div class="mt-2 mt-md-0">

                            <a
                                href="{{ route('transportes.viagem_trechos.editar', $trecho->id) }}"
                                class="btn btn-warning btn-sm"
                            >

                                <i class="fas fa-edit"></i>

                                Editar Trecho

                            </a>

                        </div>

                    </div>

                </div>


                <div class="card-body">


                    {{-- ROTA --}}

                    <div class="row">

                        <div class="col-md-4">

                            <label>Origem</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $trecho->origem ?? '-' }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-4 mt-3 mt-md-0">

                            <label>Destino</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $trecho->destino ?? '-' }}"
                                readonly
                            >

                        </div>


                        <div class="col-md-4 mt-3 mt-md-0">

                            <label>Horário saída</label>

                            <input
                                type="text"
                                class="form-control"
                                value="{{ $trecho->hora_saida ? substr($trecho->hora_saida, 0, 5) : '-' }}"
                                readonly
                            >

                        </div>

                    </div>


                    {{-- TRANSPORTE --}}

                    <div class="row mt-3">

                        @if($trecho->veiculo)

                            <div class="col-md-6">

                                <label>

                                    <i class="fas fa-car"></i>

                                    Motorista / Veículo

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $trecho->veiculo->descricao ?? '-' }}"
                                    readonly
                                >

                            </div>


                            <div class="col-md-4 mt-3 mt-md-0">

                                <label>Placa</label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $trecho->veiculo->placa ?? '-' }}"
                                    readonly
                                >

                            </div>


                            <div class="col-md-4 mt-3 mt-md-0">

                                <label>

                                    <i class="fas fa-user-tie"></i>

                                    Motorista

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $trecho->motorista->nome ?? '-' }}"
                                    readonly
                                >

                            </div>

                        @else

                            <div class="col-md-6">

                                <label>

                                    <i class="fas fa-motorcycle"></i>

                                    Motoboy

                                </label>

                                <input
                                    type="text"
                                    class="form-control"
                                    value="{{ $trecho->motoboy->nome ?? '-' }}"
                                    readonly
                                >

                            </div>


                            <div class="col-md-6 mt-3 mt-md-0">

                                <div class="alert alert-warning mb-0">

                                    <i class="fas fa-motorcycle"></i>

                                    Este trecho utiliza transporte por motoboy.

                                </div>

                            </div>

                        @endif

                    </div>


                    {{-- CAPACIDADE --}}

                    @if($trecho->veiculo)

                        @php

                            $capacidade =
                                $trecho->veiculo->capacidade ?? 0;

                            $ocupacao =
                                $trecho->total_passageiros ?? 0;

                            $disponivel =
                                $trecho->lugares_disponiveis ?? 0;

                            $percentual =
                                $capacidade > 0
                                    ? min(
                                        100,
                                        round(
                                            ($ocupacao / $capacidade) * 100
                                        )
                                    )
                                    : 0;

                        @endphp


                        <div class="row mt-4">

                            <div class="col-md-3 col-6">

                                <div class="alert alert-info text-center">

                                    <strong>Capacidade</strong>

                                    <br>

                                    <i class="fas fa-users"></i>

                                    {{ $capacidade }}

                                    lugares

                                </div>

                            </div>


                            <div class="col-md-3 col-6">

                                <div class="alert alert-warning text-center">

                                    <strong>Ocupação</strong>

                                    <br>

                                    <i class="fas fa-user-check"></i>

                                    {{ $ocupacao }}

                                    passageiros

                                </div>

                            </div>


                            <div class="col-md-3 col-6">

                                <div class="alert alert-success text-center">

                                    <strong>Disponível</strong>

                                    <br>

                                    <i class="fas fa-chair"></i>

                                    {{ $disponivel }}

                                    vagas

                                </div>

                            </div>


                            <div class="col-md-3 col-6">

                                <div class="alert alert-secondary text-center">

                                    <strong>Ocupação</strong>

                                    <br>

                                    {{ $percentual }}%

                                </div>

                            </div>

                        </div>


                        <div class="progress">

                            <div
                                class="progress-bar"
                                role="progressbar"
                                style="width: {{ $percentual }}%"
                                aria-valuenow="{{ $percentual }}"
                                aria-valuemin="0"
                                aria-valuemax="100"
                            >

                                {{ $percentual }}%

                            </div>

                        </div>

                    @endif

                </div>

            </div>

        @empty

            <div class="alert alert-secondary">

                <i class="fas fa-info-circle"></i>

                Nenhum trecho cadastrado nesta viagem.

            </div>

        @endforelse

    </div>

</div>


{{-- ===================================================== --}}
{{-- AÇÕES --}}
{{-- ===================================================== --}}

<div class="card card-dark">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-cogs"></i>

            Ações

        </h3>

    </div>


    <div class="card-body">

        <a
            href="{{ route('transportes.viagens.adicionar', $viagem->id) }}"
            class="btn btn-primary"
        >

            <i class="fas fa-user-plus"></i>

            Adicionar Solicitação

        </a>


        <a
            href="{{ route('transportes.viagens.index') }}{{ request()->filled('data_inicial') || request()->filled('data_final') ? '?' . http_build_query(request()->only(['data_inicial', 'data_final'])) : '' }}"
            class="btn btn-secondary"
        >

            <i class="fas fa-arrow-left"></i>

            Voltar

        </a>

    </div>

</div>


@stop


@section('css')
<style>
/* =========================================================
   DETALHES DA VIAGEM
   Redesign visual inspirado na imagem aprovada.
   IMPORTANTE: somente CSS foi alterado.
   Blade, PHP, rotas, formulários e JavaScript permanecem iguais.
   ========================================================= */

.content-wrapper {
    background: #f3f6fa;
}

.content {
    padding-left: 20px;
    padding-right: 20px;
}

/* =========================================================
   CABEÇALHO
   ========================================================= */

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

/* =========================================================
   ALERTAS
   ========================================================= */

.alert {
    border-radius: 8px;
    border-width: 1px;
    box-shadow: 0 2px 7px rgba(15,23,42,.04);
    font-size: .82rem;
}

.alert-success {
    background: #effaf3;
    border-color: #b9e3c6;
    color: #22663a;
}

.alert-danger {
    background: #fff1f2;
    border-color: #f0b9bf;
    color: #8b2530;
}

.alert-warning {
    background: #fff8e8;
    border-color: #f0d28a;
    color: #725414;
}

.alert-info {
    background: #edf8fc;
    border-color: #b9e2ec;
    color: #24576a;
}

.alert-secondary {
    background: #f3f6f9;
    border-color: #d7e0e8;
    color: #506174;
}

/* =========================================================
   CARDS PRINCIPAIS
   ========================================================= */

.content > .card {
    border: 1px solid #d7e1eb !important;
    border-radius: 9px !important;
    background: #fff;
    box-shadow: 0 3px 13px rgba(20,45,75,.065) !important;
    overflow: hidden;
    margin-bottom: 16px;
}

.content > .card > .card-header {
    min-height: 48px;
    padding: 9px 15px !important;
    display: flex;
    align-items: center;
    background: #087df0 !important;
    color: #fff !important;
    border: 0 !important;
}

.content > .card > .card-header .card-title {
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 0 !important;
    font-size: .94rem;
    font-weight: 700;
}

.content > .card > .card-header .card-title i {
    width: 28px;
    height: 28px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 6px;
    background: rgba(255,255,255,.16);
}

.content > .card > .card-body {
    padding: 16px !important;
}

/* =========================================================
   DADOS DA VIAGEM
   ========================================================= */

.content > .card.card-primary {
    border-top: 3px solid #087df0 !important;
}

.content > .card.card-primary > .card-body > .row:first-child {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 12px;
    margin-left: 0;
    margin-right: 0;
}

.content > .card.card-primary > .card-body > .row:first-child > [class*="col-"] {
    width: 100%;
    max-width: none;
    padding-left: 0;
    padding-right: 0;
}

.content > .card.card-primary > .card-body > .row:first-child label {
    color: #173b66;
    font-size: .74rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.form-control {
    min-height: 39px;
    border: 1px solid #c9d6e3;
    border-radius: 6px;
    color: #405a76;
    background: #fff;
    font-size: .79rem;
}

input[readonly],
textarea[readonly] {
    background-color: #f4f7fa !important;
    border-color: #d5e0ea !important;
    color: #45617f !important;
}

.form-control:focus {
    border-color: #1687ef;
    box-shadow: 0 0 0 2px rgba(8,125,240,.09);
}

textarea.form-control {
    line-height: 1.45;
}

.content > .card.card-primary .row.mt-3 {
    margin-top: 13px !important;
}

.content > .card.card-primary label {
    color: #203c5e;
    font-size: .76rem;
    font-weight: 700;
}

/* =========================================================
   SOLICITAÇÕES VINCULADAS
   ========================================================= */

.content > .card.card-success {
    border-top: 3px solid #16a085 !important;
}

.content > .card.card-success > .card-header {
    background: #087df0 !important;
}

.content > .card.card-success .card.card-outline {
    border: 1px solid #d7e1eb !important;
    border-radius: 8px !important;
    box-shadow: none !important;
    margin-bottom: 13px !important;
}

.content > .card.card-success .card.card-outline > .card-header {
    min-height: 43px;
    padding: 8px 12px !important;
    background: #f0f6fb !important;
    color: #173b66 !important;
    border-bottom: 1px solid #dbe5ee !important;
}

.content > .card.card-success .card.card-outline > .card-header .text-primary {
    color: #087df0 !important;
}

.content > .card.card-success .card.card-outline > .card-header .btn {
    min-height: 32px;
    padding: 5px 9px;
    font-size: .72rem;
}

.content > .card.card-success .card.card-outline > .card-body {
    padding: 13px !important;
}

.content > .card.card-success .card.card-outline label {
    color: #203c5e;
    font-size: .73rem;
    font-weight: 700;
}

.content > .card.card-success .card.card-outline .form-control {
    min-height: 37px;
}

/* =========================================================
   ANEXOS
   ========================================================= */

.card.card-outline.card-secondary {
    border: 1px solid #d6e0e9 !important;
    border-radius: 7px !important;
    box-shadow: none !important;
}

.card.card-outline.card-secondary > .card-header {
    min-height: 40px;
    padding: 7px 11px !important;
    background: #f2f6f9 !important;
    color: #294766 !important;
    border-bottom: 1px solid #dbe4ec !important;
}

.card.card-outline.card-secondary > .card-body {
    padding: 11px !important;
}

.table {
    border-color: #dce5ed;
}

.table thead th {
    background: #edf3f8;
    color: #29425f;
    border-color: #d7e1e9;
    font-size: .73rem;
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
    font-size: .72rem;
    border-radius: 5px;
}

/* =========================================================
   PARADAS
   ========================================================= */

.card.card-outline.card-warning {
    border: 1px solid #e7d39c !important;
    border-radius: 7px !important;
    box-shadow: none !important;
}

.card.card-outline.card-warning > .card-header {
    min-height: 40px;
    padding: 7px 11px !important;
    background: #fff8e8 !important;
    color: #745611 !important;
    border-bottom: 1px solid #eedba8 !important;
}

.card.card-outline.card-warning > .card-body {
    padding: 12px !important;
}

.card.card-outline.card-warning .badge-secondary {
    min-width: 23px;
    padding: 4px 6px;
}

/* =========================================================
   RETORNO
   ========================================================= */

.card.card-outline.card-warning .btn-warning {
    color: #4f3b00;
    font-weight: 700;
}

.card.card-outline.card-warning .alert {
    margin-bottom: 12px;
}

/* =========================================================
   TRECHOS DA VIAGEM
   ========================================================= */

.content > .card.card-info {
    border-top: 3px solid #0f9fb2 !important;
}

.content > .card.card-info > .card-header {
    background: #087df0 !important;
}

.content > .card.card-info .card.card-outline.card-secondary {
    margin-bottom: 13px !important;
}

.content > .card.card-info .card.card-outline.card-secondary > .card-header {
    background: #f1f6fb !important;
}

.content > .card.card-info .card.card-outline.card-secondary > .card-body {
    padding: 13px !important;
}

.content > .card.card-info label {
    color: #203c5e;
    font-size: .73rem;
    font-weight: 700;
}

.content > .card.card-info .badge {
    border-radius: 5px;
    font-size: .70rem;
    padding: 5px 7px;
}

.content > .card.card-info .btn-warning {
    min-height: 32px;
    padding: 5px 9px;
    font-size: .72rem;
}

/* =========================================================
   INDICADORES DE CAPACIDADE
   ========================================================= */

.content > .card.card-info .progress {
    height: 21px;
    border-radius: 6px;
    background: #e6edf3;
    overflow: hidden;
}

.content > .card.card-info .progress-bar {
    font-size: .72rem;
    font-weight: 700;
    line-height: 21px;
}

.content > .card.card-info .row.mt-4 > [class*="col-"] .alert {
    min-height: 75px;
    padding: 10px 7px;
    border-radius: 7px;
    margin-bottom: 8px;
}

.content > .card.card-info .row.mt-4 .alert strong {
    color: inherit;
    font-size: .74rem;
}

.content > .card.card-info .row.mt-4 .alert br + i,
.content > .card.card-info .row.mt-4 .alert br + strong {
    font-size: .9rem;
}

/* =========================================================
   AÇÕES
   ========================================================= */

.content > .card.card-dark {
    border-top: 3px solid #475569 !important;
}

.content > .card.card-dark > .card-header {
    background: #475569 !important;
}

.content > .card.card-dark .card-body {
    display: flex;
    flex-wrap: wrap;
    gap: 8px;
}

.content > .card.card-dark .btn {
    min-height: 38px;
    margin: 0 !important;
    border-radius: 6px;
}

/* =========================================================
   RESPONSIVIDADE
   ========================================================= */

@media (max-width: 992px) {
    .content > .card.card-primary > .card-body > .row:first-child {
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

    .content > .card > .card-header {
        min-height: 46px;
        padding: 8px 11px !important;
    }

    .content > .card > .card-body {
        padding: 12px !important;
    }

    .content > .card.card-primary > .card-body > .row:first-child {
        display: block;
    }

    .content > .card.card-primary > .card-body > .row:first-child > [class*="col-"] {
        margin-bottom: 10px;
    }

    .content > .card.card-success .card.card-outline > .card-header,
    .content > .card.card-info .card.card-outline > .card-header {
        display: block;
    }

    .content > .card.card-success .card.card-outline > .card-header .btn,
    .content > .card.card-info .card.card-outline > .card-header .btn {
        width: 100%;
        margin-top: 8px;
    }

    .content > .card.card-dark .card-body {
        display: block;
    }

    .content > .card.card-dark .btn {
        width: 100%;
        margin-bottom: 7px !important;
    }

    .table-responsive {
        overflow-x: auto;
    }
}

@media (max-width: 576px) {
    .content-header h1 i {
        width: 37px;
        height: 37px;
    }

    .content > .card.card-info .row.mt-4 > [class*="col-"] {
        width: 50%;
    }

    .content > .card.card-info .row.mt-4 > [class*="col-"] .alert {
        min-height: 68px;
    }
}


/* =========================================================
   PADRÃO NOVO SIS20 — DETALHES DA VIAGEM
   Somente apresentação visual.
   Rotas, variáveis, PHP e JavaScript preservados.
   ========================================================= */

.content-header h1 { font-size: 24px !important; }
.content-header h1 i { font-size: 18px !important; }
.content-header small { font-size: 12px !important; }
.content-header .btn { font-size: 12px !important; }

.alert { font-size: 12px !important; }
.alert small { font-size: 11px !important; }

.content > .card > .card-header .card-title,
.card .card-title { font-size: 15px !important; }

.content > .card > .card-header .card-title i,
.card .card-title i { font-size: 13px !important; }

label { font-size: 12px !important; }

.form-control,
select,
input,
textarea { font-size: 12px !important; }

small,
.text-muted { font-size: 11px !important; }

.table { font-size: 12.5px !important; }
.table thead th { font-size: 11.5px !important; }
.table tbody td { font-size: 12.5px !important; }
.table tbody td small { font-size: 11px !important; }

.badge { font-size: 11px !important; }

.btn,
.btn-sm { font-size: 12px !important; }

.content > .card.card-info .row.mt-4 .alert strong {
    font-size: 12px !important;
}

.content > .card.card-info .row.mt-4 .alert br + i,
.content > .card.card-info .row.mt-4 .alert br + strong {
    font-size: 14px !important;
}

.content > .card.card-info .progress-bar {
    font-size: 11px !important;
}

@media (max-width: 768px) {
    .content-header h1 { font-size: 20px !important; }
    .content-header small { font-size: 12px !important; }

    .content > .card > .card-header .card-title {
        font-size: 15px !important;
    }

    .table thead th { font-size: 11.5px !important; }
    .table tbody td { font-size: 12.5px !important; }

    .btn,
    .btn-sm { font-size: 12px !important; }
}
</style>
@stop


@section('js')

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>

$(document).on(
    'submit',
    '.form-remover-solicitacao',
    function(e) {

        e.preventDefault();

        let form = this;

        let cancelarViagem =
            $(form)
                .find('button[type="submit"]')
                .data('cancelar-viagem') == 1;


        /*
        |--------------------------------------------------------------------------
        | Cancelar a viagem inteira
        |--------------------------------------------------------------------------
        */

        if (cancelarViagem) {

            Swal.fire({

                title: 'Cancelar viagem?',

                text: 'Informe obrigatoriamente o motivo do cancelamento.',

                icon: 'warning',

                input: 'textarea',

                inputPlaceholder: 'Digite o motivo do cancelamento...',

                inputAttributes: {
                    'aria-label': 'Motivo do cancelamento'
                },

                showCancelButton: true,

                confirmButtonText: 'Sim, cancelar viagem',

                cancelButtonText: 'Voltar',

                confirmButtonColor: '#d33',

                cancelButtonColor: '#6c757d',

                reverseButtons: true,

                inputValidator: function(value) {

                    if (!value || !value.trim()) {

                        return 'Informe o motivo do cancelamento.';
                    }

                    if (value.trim().length > 1000) {

                        return 'O motivo pode ter no máximo 1000 caracteres.';
                    }

                }

            }).then((result) => {

                if (!result.isConfirmed) {

                    return;
                }

                $(form)
                    .find('input[name="motivo_cancelamento"]')
                    .remove();

                $(form)
                    .find('input[name="cancelar_viagem"]')
                    .remove();

                $('<input>', {

                    type: 'hidden',

                    name: 'motivo_cancelamento',

                    value: result.value.trim()

                }).appendTo(form);

                $('<input>', {

                    type: 'hidden',

                    name: 'cancelar_viagem',

                    value: '1'

                }).appendTo(form);

                form.submit();

            });

            return;
        }


        /*
        |--------------------------------------------------------------------------
        | Remover somente uma solicitação
        |--------------------------------------------------------------------------
        */

        Swal.fire({

            title: 'Confirmar ação',

            text: 'A solicitação será removida desta viagem.',

            icon: 'warning',

            showCancelButton: true,

            confirmButtonText: 'Sim, remover',

            cancelButtonText: 'Cancelar',

            confirmButtonColor: '#d33',

            cancelButtonColor: '#6c757d'

        }).then((result) => {

            if (result.isConfirmed) {

                form.submit();

            }

        });

    }
);

</script>

@stop