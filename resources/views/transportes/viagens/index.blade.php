@extends('adminlte::page')

@section('title', 'Viagens de Transporte')


@section('content_header')

<div class="viagens-page-header">

    <div class="viagens-title-area">

        <div class="viagens-title-icon">
            <i class="fas fa-route"></i>
        </div>

        <div>
            <h1 class="mb-0">Viagens de Transporte</h1>

            <small>
                Gerenciamento de viagens, passageiros e disponibilidade.
            </small>
        </div>

    </div>




        <div class="viagens-header-actions">
            <a
                href="{{ url('/transportes-admin-central') }}"
                class="btn btn-secondary"
                title="Voltar para o menu de Transportes"
            >
                <i class="fas fa-arrow-left"></i>
                Voltar
            </a>
        </div>

</div>

@stop


@section('content')


{{-- ================================================================ --}}
{{-- RESUMO DAS VIAGENS - SOMENTE APRESENTAÇÃO --}}
{{-- ================================================================ --}}

@php
    $totalViagensResumo = $viagens->count();

    $agendadasResumo = $viagens
        ->where('status', 'AGENDADA')
        ->count();

    $finalizadasResumo = $viagens
        ->where('status', 'FINALIZADA')
        ->count();

    $canceladasResumo = $viagens
        ->where('status', 'CANCELADA')
        ->count();

    $comRetornoResumo = $viagens
        ->filter(function ($viagemResumo) {
            return ($viagemResumo->solicitacoes ?? collect())
                ->contains(function ($solicitacaoResumo) {
                    return (bool) $solicitacaoResumo->necessita_retorno;
                });
        })
        ->count();

    $pendentesResumo = max(
        0,
        $totalViagensResumo
        - $agendadasResumo
        - $finalizadasResumo
        - $canceladasResumo
    );
@endphp

<div class="viagens-resumo">

    <div class="viagem-resumo-card resumo-total">
        <div class="resumo-icone">
            <i class="fas fa-bus"></i>
        </div>
        <div class="resumo-conteudo">
            <span>Total de Viagens</span>
            <strong>{{ $totalViagensResumo }}</strong>
            <small>
                {{ request()->filled('data_inicial') || request()->filled('data_final')
                    ? 'No período selecionado'
                    : 'Hoje e viagens futuras' }}
            </small>
        </div>
    </div>

    <div class="viagem-resumo-card resumo-agendadas">
        <div class="resumo-icone">
            <i class="fas fa-calendar-check"></i>
        </div>
        <div class="resumo-conteudo">
            <span>Agendadas</span>
            <strong>{{ $agendadasResumo }}</strong>
            <small>Viagens agendadas</small>
        </div>
    </div>

    <div class="viagem-resumo-card resumo-pendentes">
        <div class="resumo-icone">
            <i class="fas fa-clock"></i>
        </div>
        <div class="resumo-conteudo">
            <span>Pendentes</span>
            <strong>{{ $pendentesResumo }}</strong>
            <small>Outros status</small>
        </div>
    </div>

    <div class="viagem-resumo-card resumo-retorno">
        <div class="resumo-icone">
            <i class="fas fa-undo-alt"></i>
        </div>
        <div class="resumo-conteudo">
            <span>Com Retorno</span>
            <strong>{{ $comRetornoResumo }}</strong>
            <small>
                @if($finalizadasResumo > 0)
                    {{ $finalizadasResumo }} finalizada{{ $finalizadasResumo === 1 ? '' : 's' }}
                @else
                    {{ $canceladasResumo }} cancelada{{ $canceladasResumo === 1 ? '' : 's' }}
                @endif
            </small>
        </div>
    </div>

</div>


{{-- ================================================================ --}}
{{-- FILTRO DE DATA --}}
{{-- ================================================================ --}}

<div class="card card-primary mb-3">

    <div class="card-header">

        <h3 class="card-title">
            <i class="fas fa-filter"></i>
            Filtrar viagens
        </h3>

    </div>

    <div class="card-body">

        <form
            method="GET"
            action="{{ route('transportes.viagens.index') }}"
        >

            <div class="form-row align-items-end">

                <div class="form-group col-12 col-md-4 mb-md-0">
                    <label for="data_inicial">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        Data inicial
                    </label>

                    <input
                        type="date"
                        id="data_inicial"
                        name="data_inicial"
                        class="form-control"
                        value="{{ $dataInicial ?? request('data_inicial') }}"
                    >
                </div>

                <div class="form-group col-12 col-md-4 mb-md-0">
                    <label for="data_final">
                        <i class="fas fa-calendar-alt text-primary"></i>
                        Data final
                    </label>

                    <input
                        type="date"
                        id="data_final"
                        name="data_final"
                        class="form-control"
                        value="{{ $dataFinal ?? request('data_final') }}"
                    >
                </div>

                <div class="form-group col-12 col-md-4 mb-0">

                    <div class="d-flex flex-column flex-sm-row">

                        <button
                            type="submit"
                            class="btn btn-primary mr-sm-2 mb-2 mb-sm-0"
                        >
                            <i class="fas fa-search"></i>
                            Filtrar
                        </button>

                        @if(request()->filled('data_inicial') || request()->filled('data_final'))
                            <a
                                href="{{ route('transportes.viagens.index') }}"
                                class="btn btn-secondary"
                            >
                                <i class="fas fa-times"></i>
                                Limpar filtro
                            </a>
                        @endif

                    </div>

                </div>

            </div>

            <div class="mt-3">
                @if(request()->filled('data_inicial') || request()->filled('data_final'))
                    <small class="text-info">
                        <i class="fas fa-info-circle"></i>
                        Exibindo as viagens dentro do período informado, incluindo viagens já realizadas.
                    </small>
                @else
                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Sem filtro, são exibidas as viagens de hoje e as viagens futuras.
                    </small>
                @endif
            </div>

        </form>

    </div>

</div>


<div class="card card-primary">

    <div class="card-header">

        <h3 class="card-title">

            <i class="fas fa-list"></i>

            Lista de Viagens

        </h3>

    </div>


    <div class="card-body">

        <div class="table-responsive">

            <table
                id="tabelaViagens"
                class="table table-bordered table-striped table-hover"
                style="width:100%"
            >

                <thead>

                    <tr>

                        <th>ID</th>

                        <th>Data</th>

                        <th>Passageiros</th>

                        <th>Solicitantes</th>

                        <th class="text-center">Anexos</th>

                        <th>Tipo de Serviço</th>

                        <th>Transporte</th>

                        <th>Trechos</th>

                        <th>Retorno</th>

                        <th>Status</th>

                        <th width="100">Ações</th>

                    </tr>

                </thead>


                <tbody>

                    @forelse($viagens as $viagem)

                        @php

                            /*
                            |--------------------------------------------------------------------------
                            | TRECHO DE IDA
                            |--------------------------------------------------------------------------
                            */

                            $trechoIda = $viagem->trechos
                                ->where('tipo', 'IDA')
                                ->first();


                            /*
                            |--------------------------------------------------------------------------
                            | IDENTIFICA MOTOBOY
                            |--------------------------------------------------------------------------
                            */

                            $isMotoboy = $trechoIda
                                && $trechoIda->motoboy;


                            /*
                            |--------------------------------------------------------------------------
                            | TOTAL DE PASSAGEIROS
                            |--------------------------------------------------------------------------
                            */

                            $totalPassageiros =
                                $viagem->solicitacoes
                                    ->sum(function ($solicitacao) {

                                        return (int) (
                                            $solicitacao->pivot->quantidade_passageiros
                                            ?? $solicitacao->quantidade_passageiros
                                            ?? 0
                                        );

                                    });


                            /*
                            |--------------------------------------------------------------------------
                            | CAPACIDADE
                            |--------------------------------------------------------------------------
                            */

                            $capacidade =
                                $trechoIda?->veiculo?->capacidade;


                            $vagas =
                                $capacidade !== null
                                    ? $capacidade - $totalPassageiros
                                    : null;


                            /*
                            |--------------------------------------------------------------------------
                            | RETORNO
                            |--------------------------------------------------------------------------
                            |
                            | IMPORTANTE:
                            |
                            | Não utilizamos apenas:
                            |
                            | $solicitacao->pivot->trecho_id
                            |
                            | para decidir se o retorno existe.
                            |
                            | Consultamos diretamente o banco:
                            |
                            | solicitação
                            |      ↓
                            | transportes_viagem_solicitacoes
                            |      ↓
                            | trecho
                            |      ↓
                            | tipo = RETORNO
                            |
                            | Assim cada solicitação é analisada
                            | individualmente.
                            |
                            */

                            $solicitacoesComRetorno =
                                $viagem->solicitacoes
                                    ->filter(function ($solicitacao) {

                                        return (bool)
                                            $solicitacao->necessita_retorno;

                                    });


                            $solicitacoesRetornoPendente =
                                collect();


                            foreach (
                                $solicitacoesComRetorno
                                as $solicitacaoRetorno
                            ) {

                                $temRetorno =
                                    \DB::table(
                                        'transportes_viagem_solicitacoes'
                                    )

                                    ->join(
                                        'transportes_viagem_trechos',
                                        'transportes_viagem_trechos.id',
                                        '=',
                                        'transportes_viagem_solicitacoes.trecho_id'
                                    )

                                    ->where(
                                        'transportes_viagem_solicitacoes.viagem_id',
                                        $viagem->id
                                    )

                                    ->where(
                                        'transportes_viagem_solicitacoes.solicitacao_id',
                                        $solicitacaoRetorno->id
                                    )

                                    ->where(
                                        'transportes_viagem_trechos.tipo',
                                        'RETORNO'
                                    )

                                    ->exists();


                                if (!$temRetorno) {

                                    $solicitacoesRetornoPendente->push(
                                        $solicitacaoRetorno
                                    );

                                }

                            }


                            /*
                            |--------------------------------------------------------------------------
                            | QUANTIDADE DE RETORNOS PENDENTES
                            |--------------------------------------------------------------------------
                            */

                            $quantidadeRetornosPendentes =
                                $solicitacoesRetornoPendente->count();


                            /*
                            |--------------------------------------------------------------------------
                            | QUANTIDADE DE RETORNOS SOLICITADOS
                            |--------------------------------------------------------------------------
                            */

                            $quantidadeRetornosSolicitados =
                                $solicitacoesComRetorno->count();


                            /*
                            |--------------------------------------------------------------------------
                            | RETORNO COMPLETO
                            |--------------------------------------------------------------------------
                            */

                            $retornosCompletos =
                                $quantidadeRetornosSolicitados > 0
                                &&
                                $quantidadeRetornosPendentes === 0;

                        @endphp


                        <tr>


                            {{-- ================================================= --}}
                            {{-- ID --}}
                            {{-- ================================================= --}}

                            <td>

                                <strong>

                                    #{{ $viagem->id }}

                                </strong>

                            </td>


                            {{-- ================================================= --}}
                            {{-- DATA --}}
                            {{-- ================================================= --}}

                            <td>

                                {{ \Carbon\Carbon::parse($viagem->data_viagem)->format('d/m/Y') }}

                            </td>


                            {{-- ================================================= --}}
                            {{-- PASSAGEIROS --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($isMotoboy)

                                    <span class="badge badge-warning">

                                        <i class="fas fa-motorcycle"></i>

                                        Motoboy

                                    </span>

                                @elseif($capacidade !== null)

                                    <strong>

                                        {{ $totalPassageiros }}

                                    </strong>

                                    /

                                    {{ $capacidade }}

                                    <br>


                                    @if($vagas > 0)

                                        <span class="badge badge-success">

                                            {{ $vagas }}

                                            vagas disponíveis

                                        </span>

                                    @elseif($vagas === 0)

                                        <span class="badge badge-danger">

                                            Lotado

                                        </span>

                                    @else

                                        <span class="badge badge-danger">

                                            Capacidade excedida

                                        </span>

                                    @endif

                                @else

                                    <strong>

                                        {{ $totalPassageiros }}

                                    </strong>

                                    passageiro(s)

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- SOLICITANTES --}}
                            {{-- ================================================= --}}

                            <td>

                                @php
                                    /*
                                    | Usa os vínculos completos da viagem, incluindo
                                    | solicitações CANCELADAS, para manter o histórico
                                    | do solicitante na listagem.
                                    */
                                    /*
                                    | Mantém compatibilidade com o Controller atual.
                                    | Quando $solicitacoesPorViagem estiver disponível,
                                    | usa a coleção completa preparada para o Index.
                                    | Caso contrário, utiliza as solicitações já carregadas
                                    | na própria viagem.
                                    */
                                    $solicitacoesExibicao =
                                        isset($solicitacoesPorViagem)
                                            ? $solicitacoesPorViagem
                                                ->get($viagem->id, collect())
                                            : ($viagem->solicitacoes ?? collect());

                                    /*
                                    | Quando o Controller não envia
                                    | $solicitacoesPorViagem, garante que as relações
                                    | necessárias para esta coluna estejam carregadas.
                                    |
                                    | Isso mantém os anexos e as paradas funcionando
                                    | mesmo usando $viagem->solicitacoes como fallback.
                                    */
                                    /*
                                    |--------------------------------------------------------------------------
                                    | Remove duplicidades
                                    |--------------------------------------------------------------------------
                                    |
                                    | Uma solicitação pode aparecer mais de uma vez na
                                    | coleção da viagem quando existem vínculos duplicados
                                    | para o mesmo trecho. Na tela devemos exibir cada
                                    | solicitação somente uma vez.
                                    |
                                    */
                                    $solicitacoesExibicao = $solicitacoesExibicao
                                        ->filter()
                                        ->unique('id')
                                        ->values();

                                    if ($solicitacoesExibicao->isNotEmpty()) {
                                        $solicitacoesExibicao->loadMissing([
                                            'paradas.unidade',
                                            'usuarioSolicitante',
                                        ]);
                                    }
                                @endphp

                                @forelse(
                                    $solicitacoesExibicao
                                    as $solicitacao
                                )

                                    <div class="mb-3">

                                        <div>

                                            <i class="fas fa-user-tie text-primary"></i>

                                            <strong>

                                                Solicitante:

                                            </strong>

                                            {{ $solicitacao->usuarioSolicitante->nome ?? 'Não informado' }}

                                        </div>


                                        <small class="text-muted">

                                            <i class="fas fa-file-alt"></i>

                                            Solicitação:

                                            <strong>

                                                #{{ $solicitacao->id }}

                                            </strong>

                                        </small>


                                        @if(!empty($solicitacao->passageiro))

                                            <br>

                                            <div>

                                                <i class="fas fa-user text-success"></i>

                                                <strong>

                                                    Passageiro:

                                                </strong>

                                                {{ $solicitacao->passageiro }}

                                            </div>

                                        @endif


                                        @if(!$isMotoboy)

                                            <br>

                                            <small class="text-muted">

                                                <i class="fas fa-users"></i>

                                                Quantidade:

                                                {{ $solicitacao->quantidade_passageiros ?? 0 }}

                                            </small>

                                        @endif

                                        @if(
                                            in_array(
                                                (int) $solicitacao->tipo_servico_id,
                                                [2, 3],
                                                true
                                            )
                                            && $solicitacao->paradas
                                            && $solicitacao->paradas->count() > 0
                                        )

                                            <div class="mt-2">

                                                <span
                                                    class="badge badge-warning"
                                                    title="Esta solicitação possui paradas">

                                                    <i class="fas fa-map-marker-alt"></i>

                                                    {{ $solicitacao->paradas->count() }}
                                                    {{ $solicitacao->paradas->count() === 1 ? 'PARADA' : 'PARADAS' }}

                                                </span>

                                            </div>

                                        @endif

                                    </div>

                                @empty

                                    <span class="text-muted">

                                        Nenhuma solicitação

                                    </span>

                                @endforelse

                            </td>


                            {{-- ================================================= --}}
                            {{-- ANEXOS --}}
                            {{-- ================================================= --}}

                            <td class="align-top">

                                @php
                                    $temAnexos = false;
                                @endphp

                                @forelse($solicitacoesExibicao as $solicitacaoAnexo)

                                    @php
                                        $anexos = collect($solicitacaoAnexo->anexos ?? []);
                                    @endphp

                                    @if($anexos->isNotEmpty())

                                        @php
                                            $temAnexos = true;
                                        @endphp

                                        <div class="mb-3">

                                            <div class="mb-1">

                                                <span class="badge badge-secondary">
                                                    Solicitação #{{ $solicitacaoAnexo->id }}
                                                </span>

                                                <small class="text-muted ml-1">
                                                    {{ $solicitacaoAnexo->usuarioSolicitante->nome ?? 'Não informado' }}
                                                </small>

                                            </div>

                                            @foreach($anexos as $anexo)

                                                <div class="mb-2">

                                                    <div>

                                                        <i class="fas fa-paperclip text-primary"></i>

                                                        <strong>{{ $anexo->nome_original }}</strong>

                                                    </div>

                                                    @php
                                                        $tamanho = (int) ($anexo->tamanho ?? 0);

                                                        if ($tamanho >= 1024 * 1024) {
                                                            $tamanhoFormatado = number_format($tamanho / (1024 * 1024), 2, ',', '.') . ' MB';
                                                        } elseif ($tamanho >= 1024) {
                                                            $tamanhoFormatado = number_format($tamanho / 1024, 2, ',', '.') . ' KB';
                                                        } else {
                                                            $tamanhoFormatado = $tamanho . ' B';
                                                        }
                                                    @endphp

                                                    <small class="text-muted">
                                                        {{ $tamanhoFormatado }}
                                                    </small>

                                                    <div class="mt-1">

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.visualizar', $anexo->id) }}"
                                                            target="_blank"
                                                            class="btn btn-info btn-xs mr-1"
                                                            title="Visualizar anexo"
                                                        >
                                                            <i class="fas fa-eye"></i>
                                                        </a>

                                                        <a
                                                            href="{{ route('transportes.solicitacoes.anexos.baixar', $anexo->id) }}"
                                                            class="btn btn-secondary btn-xs"
                                                            title="Baixar anexo"
                                                        >
                                                            <i class="fas fa-download"></i>
                                                        </a>

                                                    </div>

                                                </div>

                                            @endforeach

                                        </div>

                                    @endif

                                @empty
                                @endforelse

                                @if(!$temAnexos)

                                    <span class="text-muted">—</span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- TIPO DE SERVIÇO --}}
                            {{-- ================================================= --}}

                            <td>

                                @php
                                    /*
                                    |--------------------------------------------------------------------------
                                    | TIPO DE SERVIÇO
                                    |--------------------------------------------------------------------------
                                    |
                                    | Usa a coleção preparada pelo Controller, que inclui também
                                    | solicitações CANCELADAS. Assim o tipo continua aparecendo
                                    | mesmo depois do cancelamento.
                                    |
                                    */

                                    $tiposServico =
                                        $solicitacoesExibicao
                                            ->filter(function ($solicitacao) {
                                                return $solicitacao->tipoServico;
                                            })
                                            ->unique('tipo_servico_id')
                                            ->values();
                                @endphp

                                @forelse($tiposServico as $solicitacaoTipo)

                                    @php
                                        $tipoServicoId =
                                            (int) $solicitacaoTipo->tipo_servico_id;

                                        if ($tipoServicoId === 2) {
                                            $icone = 'fas fa-motorcycle';
                                            $classe = 'badge-warning';
                                        } elseif ($tipoServicoId === 3) {
                                            $icone = 'fas fa-exchange-alt';
                                            $classe = 'badge-info';
                                        } else {
                                            $icone = 'fas fa-car';
                                            $classe = 'badge-primary';
                                        }
                                    @endphp

                                    <div class="mb-2">

                                        <span class="badge {{ $classe }}">

                                            <i class="{{ $icone }}"></i>

                                            {{ $solicitacaoTipo->tipoServico->descricao ?? 'Não informado' }}

                                        </span>

                                    </div>

                                @empty

                                    <span class="text-muted">
                                        Não informado
                                    </span>

                                @endforelse

                            </td>


                            {{-- ================================================= --}}
                            {{-- TRANSPORTE --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($trechoIda)

                                    @if($trechoIda->motoboy)

                                        <div>

                                            <span class="badge badge-warning">

                                                <i class="fas fa-motorcycle"></i>

                                                MOTOBOY

                                            </span>

                                        </div>


                                        <strong>

                                            {{ $trechoIda->motoboy->nome ?? '-' }}

                                        </strong>


                                        @if(!empty($trechoIda->motoboy->telefone))

                                            <br>

                                            <small class="text-muted">

                                                <i class="fas fa-phone"></i>

                                                {{ $trechoIda->motoboy->telefone }}

                                            </small>

                                        @endif

                                    @elseif($trechoIda->veiculo)

                                        <strong>

                                            <i class="fas fa-car text-primary"></i>

                                            {{ $trechoIda->veiculo->descricao ?? '-' }}

                                        </strong>


                                        @if(!empty($trechoIda->veiculo->placa))

                                            <br>

                                            <small>

                                                <i class="fas fa-id-card"></i>

                                                {{ $trechoIda->veiculo->placa }}

                                            </small>

                                        @endif


                                        @if($trechoIda->motorista)

                                            <br>

                                            <small>

                                                <i class="fas fa-user-tie"></i>

                                                {{ $trechoIda->motorista->nome }}

                                            </small>

                                        @endif

                                    @else

                                        <span class="text-muted">

                                            Sem transporte

                                        </span>

                                    @endif

                                @else

                                    <span class="text-muted">

                                        Sem transporte

                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- TRECHOS --}}
                            {{-- ================================================= --}}

                            <td>

                                @forelse(
                                    $viagem->trechos
                                    as $trecho
                                )

                                    <div class="mb-3">

                                        @if($trecho->tipo === 'IDA')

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


                                        <br>


                                        <small>

                                            {{ $trecho->origem }}

                                            <i class="fas fa-long-arrow-alt-right mx-1"></i>

                                            {{ $trecho->destino }}

                                        </small>

                                        @if($trecho->tipo === 'IDA')

                                            @php
                                                $solicitacoesDoTrecho = $viagem->solicitacoes
                                                    ->filter(function ($solicitacaoDoTrecho) use ($trecho) {

                                                        return (int) (
                                                            $solicitacaoDoTrecho->pivot->trecho_id
                                                            ?? 0
                                                        ) === (int) $trecho->id;

                                                    });
                                            @endphp

                                            @foreach($solicitacoesDoTrecho as $solicitacaoDoTrecho)

                                                <div class="mt-2">

                                                    <small>
                                                        <strong>
                                                            Solicitação #{{ $solicitacaoDoTrecho->id }}:
                                                        </strong>

                                                        {{ $solicitacaoDoTrecho->origem ?? '-' }}

                                                        <i class="fas fa-long-arrow-alt-right mx-1"></i>

                                                        {{ $solicitacaoDoTrecho->destino ?? '-' }}
                                                    </small>

                                                </div>

                                            @endforeach


                                            @foreach($solicitacoesDoTrecho as $solicitacaoDoTrecho)

                                                @if(
                                                    in_array(
                                                        (int) $solicitacaoDoTrecho->tipo_servico_id,
                                                        [2, 3],
                                                        true
                                                    )
                                                    && $solicitacaoDoTrecho->paradas
                                                    && $solicitacaoDoTrecho->paradas->count() > 0
                                                )

                                                    <div class="mt-2">

                                                        <span class="badge badge-warning">

                                                            <i class="fas fa-map-marker-alt"></i>

                                                            Paradas — Solicitação #{{ $solicitacaoDoTrecho->id }}

                                                        </span>

                                                        <ol class="mb-0 mt-1 pl-3">

                                                            @foreach(
                                                                $solicitacaoDoTrecho->paradas->sortBy('ordem')
                                                                as $parada
                                                            )

                                                                <li>

                                                                    @if($parada->idunidade)

                                                                        {{ $parada->unidade->unidade ?? $parada->unidade ?? '-' }}

                                                                    @else

                                                                        {{ $parada->local ?? '-' }}

                                                                    @endif

                                                                </li>

                                                            @endforeach

                                                        </ol>

                                                    </div>

                                                @endif

                                            @endforeach

                                        @endif


                                        <br>


                                        <small class="text-muted">

                                            <i class="fas fa-clock"></i>

                                            {{ substr($trecho->hora_saida, 0, 5) }}

                                            @if(!empty($trecho->hora_fim))
                                                -
                                                {{ \Carbon\Carbon::parse($trecho->hora_fim)->format('H:i') }}
                                            @endif

                                        </small>


                                        @if($trecho->veiculo)

                                            <br>

                                            <small class="text-muted">

                                                <i class="fas fa-car"></i>

                                                {{ $trecho->veiculo->descricao }}

                                            </small>

                                        @endif


                                        @if($trecho->motorista)

                                            <br>

                                            <small class="text-muted">

                                                <i class="fas fa-user-tie"></i>

                                                {{ $trecho->motorista->nome }}

                                            </small>

                                        @endif


                                        @if($trecho->motoboy)

                                            <br>

                                            <small class="text-warning">

                                                <i class="fas fa-motorcycle"></i>

                                                {{ $trecho->motoboy->nome }}

                                            </small>

                                        @endif

                                    </div>

                                @empty

                                    <span class="text-muted">

                                        Sem trecho cadastrado

                                    </span>

                                @endforelse

                            </td>


                            {{-- ================================================= --}}
                            {{-- RETORNO --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($quantidadeRetornosPendentes > 0)

                                    <div class="retorno-pendente">

                                        <span class="badge badge-warning">

                                            <i class="fas fa-exclamation-triangle"></i>

                                            {{ $quantidadeRetornosPendentes }}

                                            @if(
                                                $quantidadeRetornosPendentes == 1
                                            )

                                                retorno pendente

                                            @else

                                                retornos pendentes

                                            @endif

                                        </span>


                                        <div class="mt-2">

                                            @foreach(
                                                $solicitacoesRetornoPendente
                                                as $solicitacaoPendente
                                            )

                                                <div class="mb-2">

                                                    <small>

                                                        <strong>

                                                            Solicitação
                                                            #{{ $solicitacaoPendente->id }}

                                                        </strong>

                                                    </small>


                                                    <br>


                                                    <small class="text-muted">

                                                        <i class="fas fa-user-tie"></i>

                                                        {{ $solicitacaoPendente->usuarioSolicitante->nome ?? 'Não informado' }}

                                                    </small>


                                                    @if(
                                                        !empty(
                                                            $solicitacaoPendente->passageiro
                                                        )
                                                    )

                                                        <br>

                                                        <small class="text-muted">

                                                            <i class="fas fa-user"></i>

                                                            {{ $solicitacaoPendente->passageiro }}

                                                        </small>

                                                    @endif

                                                </div>

                                            @endforeach

                                        </div>


                                        <a
                                            href="{{ route(
                                                'transportes.viagens.show',
                                                $viagem->id
                                            ) }}{{ request()->filled('data_inicial') || request()->filled('data_final') ? '?' . http_build_query(request()->only(['data_inicial', 'data_final'])) : '' }}"
                                            class="btn btn-warning btn-sm btn-block mt-2"
                                            title="Ver e agendar retorno"
                                        >

                                            <i class="fas fa-undo-alt"></i>

                                            Agendar retorno

                                        </a>

                                    </div>

                                @elseif($retornosCompletos)

                                    <span class="badge badge-success">

                                        <i class="fas fa-check-circle"></i>

                                        Retorno completo

                                    </span>

                                @else

                                    <span class="text-muted">

                                        <i class="fas fa-minus-circle"></i>

                                        Sem retorno

                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- STATUS --}}
                            {{-- ================================================= --}}

                            <td>

                                @if($viagem->status === 'AGENDADA')

                                    <span class="badge badge-success">

                                        <i class="fas fa-calendar-check"></i>

                                        AGENDADA

                                    </span>

                                @elseif($viagem->status === 'CANCELADA')

                                    <span class="badge badge-danger">

                                        <i class="fas fa-times-circle"></i>

                                        CANCELADA

                                    </span>

                                @elseif($viagem->status === 'FINALIZADA')

                                    <span class="badge badge-primary">

                                        <i class="fas fa-check-circle"></i>

                                        FINALIZADA

                                    </span>

                                @else

                                    <span class="badge badge-secondary">

                                        {{ $viagem->status }}

                                    </span>

                                @endif

                            </td>


                            {{-- ================================================= --}}
                            {{-- AÇÕES --}}
                            {{-- ================================================= --}}

                            <td class="text-center">

                                <a
                                    href="{{ route(
                                        'transportes.viagens.show',
                                        $viagem->id
                                    ) }}{{ request()->filled('data_inicial') || request()->filled('data_final') ? '?' . http_build_query(request()->only(['data_inicial', 'data_final'])) : '' }}"
                                    class="btn btn-info btn-sm"
                                    title="Visualizar viagem"
                                >

                                    <i class="fas fa-eye"></i>

                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="10"
                                class="text-center text-muted py-4"
                            >

                                <i class="fas fa-route fa-2x mb-2"></i>

                                <br>

                                Nenhuma viagem cadastrada.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@stop


@section('css')
<style>
/* =========================================================
   VIAGENS DE TRANSPORTE
   Visual baseado exatamente no mockup aprovado.
   A lógica Blade e o JavaScript permanecem preservados.
   ========================================================= */

.content-wrapper {
    background: #f3f6fa;
}

.content-header {
    background: #fff;
    border-bottom: 1px solid #dbe4ee;
    padding: 14px 20px 13px;
    margin-bottom: 14px;
}

.viagens-page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
}

.viagens-title-area {
    display: flex;
    align-items: center;
    gap: 11px;
}

.viagens-title-icon {
    width: 44px;
    height: 44px;
    flex: 0 0 44px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 9px;
    background: #e7f2ff;
    color: #087df0;
    font-size: 1.35rem;
}

.viagens-title-area h1 {
    color: #102a56;
    font-size: 1.45rem;
    font-weight: 700;
    line-height: 1.15;
}

.viagens-title-area small {
    display: block;
    margin-top: 3px;
    color: #64748b;
    font-size: .76rem;
}

/* =========================================================
   CARDS DE RESUMO
   ========================================================= */

.viagens-resumo {
    display: grid;
    grid-template-columns: repeat(4, minmax(0, 1fr));
    gap: 14px;
    margin-bottom: 14px;
}

.viagem-resumo-card {
    display: flex;
    align-items: center;
    min-height: 82px;
    padding: 12px 14px;
    background: #fff;
    border: 1px solid #dce5ef;
    border-radius: 8px;
    box-shadow: 0 3px 11px rgba(20,45,75,.055);
}

.resumo-icone {
    width: 47px;
    height: 47px;
    flex: 0 0 47px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-right: 12px;
    border-radius: 7px;
    color: #fff;
    font-size: 1.15rem;
}

.resumo-conteudo {
    min-width: 0;
}

.resumo-conteudo span {
    display: block;
    color: #1e3553;
    font-size: .72rem;
    font-weight: 700;
    line-height: 1.2;
}

.resumo-conteudo strong {
    display: block;
    color: #111f38;
    font-size: 1.55rem;
    line-height: 1.1;
    margin-top: 3px;
}

.resumo-conteudo small {
    display: block;
    color: #718096;
    font-size: .65rem;
    margin-top: 3px;
}

.resumo-total .resumo-icone {
    background: #087df0;
}

.resumo-agendadas .resumo-icone {
    background: #16a34a;
}

.resumo-pendentes .resumo-icone {
    background: #f5b301;
    color: #332500;
}

.resumo-retorno .resumo-icone {
    background: #64748b;
}

/* =========================================================
   CARDS
   ========================================================= */

.card {
    border: 1px solid #d8e1eb !important;
    border-radius: 8px !important;
    background: #fff;
    box-shadow: 0 3px 12px rgba(20,45,75,.055) !important;
    overflow: hidden;
    margin-bottom: 14px;
}

.card-primary {
    border-top: 2px solid #087df0 !important;
}

.card-header {
    min-height: 43px;
    padding: 9px 14px !important;
    display: flex;
    align-items: center;
    background: #087df0 !important;
    color: #fff !important;
    border-bottom: 0 !important;
}

.card-header .card-title {
    display: flex;
    align-items: center;
    gap: 7px;
    margin: 0 !important;
    font-size: .90rem;
    font-weight: 700;
}

.card-header .card-title i {
    width: 25px;
    height: 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    border-radius: 5px;
    background: rgba(255,255,255,.14);
}

.card-body {
    padding: 14px !important;
}

/* =========================================================
   FILTRO
   ========================================================= */

.card:first-of-type .card-body label {
    color: #173b66;
    font-size: .76rem;
    font-weight: 700;
    margin-bottom: 5px;
}

.form-control {
    min-height: 36px;
    border: 1px solid #c8d5e2;
    border-radius: 5px;
    color: #36506f;
    background: #fff;
    font-size: .78rem;
}

.form-control:focus {
    border-color: #1687ef;
    box-shadow: 0 0 0 2px rgba(8,125,240,.09);
}

.btn {
    border-radius: 5px;
    font-weight: 600;
    min-height: 36px;
    font-size: .78rem;
}

.card:first-of-type .text-info,
.card:first-of-type .text-muted {
    font-size: .70rem;
}

/* =========================================================
   DATATABLE
   ========================================================= */

#tabelaViagens {
    width: 100% !important;
    border: 1px solid #d8e2ec;
    border-collapse: separate;
    border-spacing: 0;
}

#tabelaViagens thead th {
    background: #edf3f8 !important;
    color: #243b5a !important;
    border-color: #d4dfe9 !important;
    font-size: .70rem;
    font-weight: 700;
    white-space: nowrap;
    padding: 9px 7px;
    vertical-align: middle;
}

#tabelaViagens tbody td {
    color: #405a76;
    background: #fff;
    border-color: #e0e7ef !important;
    font-size: .72rem;
    padding: 9px 7px;
    vertical-align: middle;
    line-height: 1.35;
}

#tabelaViagens tbody tr:nth-child(even) td {
    background: #fbfcfd;
}

#tabelaViagens tbody tr:hover td {
    background: #f0f7ff;
}

#tabelaViagens tbody td:first-child strong {
    color: #173b66;
}

#tabelaViagens .badge {
    display: inline-block;
    border-radius: 4px;
    font-size: .64rem;
    font-weight: 700;
    padding: 4px 5px;
    line-height: 1.15;
}

#tabelaViagens .badge-primary {
    background: #087df0;
}

#tabelaViagens .badge-success {
    background: #16a34a;
}

#tabelaViagens .badge-warning {
    background: #f5b301;
    color: #332500;
}

#tabelaViagens .badge-danger {
    background: #dc3545;
}

#tabelaViagens .badge-info {
    background: #0f9fb2;
}

#tabelaViagens .badge-secondary {
    background: #64748b;
}

/* Solicitantes */
#tabelaViagens tbody td:nth-child(4) .text-primary {
    color: #087df0 !important;
}

#tabelaViagens tbody td:nth-child(4) .text-success {
    color: #159447 !important;
}

/* Trechos */
#tabelaViagens tbody td:nth-child(8) {
    min-width: 175px;
}

#tabelaViagens tbody td:nth-child(8) .mb-3 {
    padding: 5px;
    margin-bottom: 5px !important;
    border: 1px solid #dce5ee;
    border-radius: 5px;
    background: #f8fafc;
}

/* Retorno */
.retorno-pendente {
    min-width: 155px;
    padding: 6px;
    border: 1px solid #f0d28a;
    border-radius: 6px;
    background: #fffaf0;
}

.retorno-pendente .badge {
    white-space: normal;
    line-height: 1.3;
}

.retorno-pendente small {
    word-break: break-word;
}

/* Ações */
#tabelaViagens tbody td:last-child {
    text-align: center;
    min-width: 58px;
}

#tabelaViagens tbody td:last-child .btn {
    width: 34px;
    height: 32px;
    min-height: 32px;
    padding: 4px;
}

/* Controles DataTables */
.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    margin-bottom: 9px;
    color: #475569;
    font-size: .72rem;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    border: 1px solid #cbd6e2 !important;
    border-radius: 5px !important;
    min-height: 31px;
    box-shadow: none !important;
}

.dataTables_wrapper .dataTables_info {
    color: #64748b;
    font-size: .70rem;
}

.dataTables_wrapper .dataTables_paginate .paginate_button {
    border-radius: 4px !important;
    border: 1px solid #d6e0ea !important;
    background: #fff !important;
    color: #36506f !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button.current {
    background: #087df0 !important;
    color: #fff !important;
    border-color: #087df0 !important;
}

/* =========================================================
   RESPONSIVO
   ========================================================= */

.table-responsive {
    border-radius: 6px;
}

@media (max-width: 992px) {
    .viagens-resumo {
        grid-template-columns: repeat(2, minmax(0, 1fr));
    }

    #tabelaViagens thead th,
    #tabelaViagens tbody td {
        font-size: .70rem;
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

    .viagens-page-header {
        align-items: flex-start;
    }

    .viagens-title-area h1 {
        font-size: 1.18rem;
    }

    .viagens-title-area small {
        font-size: .68rem;
    }

    .viagens-title-icon {
        width: 38px;
        height: 38px;
        flex-basis: 38px;
    }

        .viagens-resumo {
        grid-template-columns: 1fr 1fr;
        gap: 9px;
    }

    .viagem-resumo-card {
        min-height: 70px;
        padding: 9px;
    }

    .resumo-icone {
        width: 37px;
        height: 37px;
        flex-basis: 37px;
        margin-right: 8px;
    }

    .resumo-conteudo strong {
        font-size: 1.2rem;
    }

    .card-body {
        padding: 11px !important;
    }

    #tabelaViagens {
        min-width: 1080px;
    }

    .dataTables_wrapper .dataTables_length,
    .dataTables_wrapper .dataTables_filter {
        float: none !important;
        text-align: left !important;
    }

    .dataTables_wrapper .dataTables_filter input {
        width: 100%;
        margin-left: 0 !important;
    }
}

@media (max-width: 480px) {
    .viagens-page-header {
        display: block;
    }

        .viagens-resumo {
        grid-template-columns: 1fr;
    }
}

    .viagens-header-actions {
        flex: 0 0 auto;
    }

    .viagens-header-actions .btn {
        min-height: 36px;
        padding: 7px 13px;
        border-radius: 5px;
        font-size: .78rem;
        font-weight: 600;
        white-space: nowrap;
    }

    @media (max-width: 768px) {
        .viagens-header-actions {
            margin-top: 8px;
        }

        .viagens-header-actions .btn {
            width: 100%;
        }
    }



/* =========================================================
   PADRÃO NOVO SIS20 — VIAGENS DE TRANSPORTE
   Somente apresentação visual.
   Rotas, variáveis, campos, IDs e JavaScript preservados.
   ========================================================= */

/* Cabeçalho */
.viagens-title-area h1 {
    font-size: 24px !important;
}

.viagens-title-area h1 i {
    font-size: 18px !important;
}

.viagens-title-area small {
    font-size: 12px !important;
}

.viagens-header-actions .btn {
    font-size: 12px !important;
}

/* Cards de resumo */
.resumo-conteudo span {
    font-size: 12px !important;
}

.resumo-conteudo strong {
    font-size: 24px !important;
}

.resumo-conteudo small {
    font-size: 11px !important;
}

.resumo-icone {
    font-size: 14px !important;
}

/* Cards */
.card-header .card-title {
    font-size: 15px !important;
}

.card-header .card-title i {
    font-size: 13px !important;
}

/* Filtros */
.card:first-of-type .card-body label {
    font-size: 12px !important;
}

.form-control,
.custom-select,
select,
input {
    font-size: 12px !important;
}

.card:first-of-type .text-info,
.card:first-of-type .text-muted {
    font-size: 11px !important;
}

/* Botões */
.btn {
    font-size: 12px !important;
}

/* Tabela */
#tabelaViagens {
    font-size: 12.5px !important;
}

#tabelaViagens thead th {
    font-size: 11.5px !important;
}

#tabelaViagens tbody td {
    font-size: 12.5px !important;
}

#tabelaViagens tbody td small {
    font-size: 11px !important;
}

#tabelaViagens .badge {
    font-size: 11px !important;
}

#tabelaViagens .btn {
    font-size: 12px !important;
}

/* DataTables */
.dataTables_wrapper {
    font-size: 12px !important;
}

.dataTables_wrapper .dataTables_length,
.dataTables_wrapper .dataTables_filter {
    font-size: 11px !important;
}

.dataTables_wrapper .dataTables_length select,
.dataTables_wrapper .dataTables_filter input {
    font-size: 12px !important;
}

.dataTables_wrapper .dataTables_info,
.dataTables_wrapper .dataTables_paginate,
.dataTables_wrapper .dataTables_paginate .paginate_button {
    font-size: 11px !important;
}

/* Texto secundário geral */
.text-muted,
small {
    font-size: 11px !important;
}

/* Responsivo */
@media (max-width: 768px) {
    .viagens-title-area h1 {
        font-size: 20px !important;
    }

    .viagens-title-area small {
        font-size: 12px !important;
    }

    .card-header .card-title {
        font-size: 15px !important;
    }

    #tabelaViagens thead th {
        font-size: 11.5px !important;
    }

    #tabelaViagens tbody td {
        font-size: 12.5px !important;
    }

    .btn {
        font-size: 12px !important;
    }
}
</style>
@stop


@section('js')

<script>

$(function () {

    $('#tabelaViagens').DataTable({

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