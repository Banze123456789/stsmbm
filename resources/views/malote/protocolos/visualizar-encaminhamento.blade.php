@extends('adminlte::page')

@section('title', 'Conferência de Encaminhamento - CTA')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1 style="font-size:24px;margin:0;">Conferência de Encaminhamento</h1>
        <p class="text-muted mb-0">Conferência do protocolo pela CTA antes do encaminhamento ao destino.</p>
    </div>

    <a href="{{ route('malote-protocolos.index') }}" class="btn btn-secondary btn-sm mt-2">
        <i class="fas fa-arrow-left mr-1"></i> Voltar
    </a>
</div>
@stop

@section('content')
<div class="container-fluid">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            {{ $errors->first() }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    {{-- IDENTIFICAÇÃO DO PROTOCOLO --}}
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-file-alt mr-1"></i>
                {{ $protocolo->numero_protocolo }}
            </h3>

            <span class="badge badge-warning float-right">
                Encaminhamento para conferência da CTA
            </span>
        </div>

        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <strong>Número do protocolo</strong><br>
                    {{ $protocolo->numero_protocolo }}
                </div>

                <div class="col-md-3 mb-3">
                    <strong>Lacre</strong><br>
                    <span class="badge badge-primary">
                        {{ $protocolo->lacre ?: 'Não informado' }}
                    </span>
                </div>

                <div class="col-md-3 mb-3">
                    <strong>Origem</strong><br>
                    {{ $protocolo->unidadeOrigem->unidade ?? '—' }}
                </div>

                <div class="col-md-3 mb-3">
                    <strong>Destino final</strong><br>
                    {{ $protocolo->unidadeDestino->unidade ?? '—' }}
                </div>

                @if($protocolo->setorCta)
                    <div class="col-md-4 mb-3">
                        <strong>Setor CTA</strong><br>
                        {{ $protocolo->setorCta->nome }}
                    </div>
                @endif

                @if($protocolo->profissionalCta)
                    <div class="col-md-4 mb-3">
                        <strong>Profissional CTA</strong><br>
                        {{ $protocolo->profissionalCta->nome }}
                    </div>
                @endif

                <div class="col-12">
                    <strong>Observação do envio</strong><br>
                    {{ $protocolo->observacao ?: 'Nenhuma observação informada.' }}
                </div>
            </div>
        </div>
    </div>

    {{-- CONFERÊNCIA DOS ITENS PELA CTA --}}
    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-clipboard-check mr-1"></i>
                Itens para conferência da CTA
            </h3>
        </div>

        <div class="card-body">
            <div class="border-left border-info pl-3 py-2 mb-3">
                Marque a situação de cada item conforme a conferência realizada pela CTA.
                Se houver divergência, selecione <strong>Não conforme</strong> e descreva o motivo.
                A ocorrência será registrada individualmente, sem alterar o histórico dos demais itens.
            </div>

            @php
                $itensPendentesCta = $protocolo->itens->filter(function ($item) use ($protocolo) {
                    $excluidoLogicamente = $protocolo->naoConformidades
                        ->contains(function ($nc) use ($item) {
                            return (int) $nc->item_id === (int) $item->id
                                && !empty($nc->item_snapshot);
                        });

                    if ($excluidoLogicamente || $item->conforme_cta === true) {
                        return false;
                    }

                    if ($item->conforme_cta === false) {
                        return $protocolo->naoConformidades->contains(function ($nc) use ($item) {
                            return (int) $nc->item_id === (int) $item->id
                                && !empty($nc->resposta)
                                && $nc->status !== 'resolvido';
                        });
                    }

                    return is_null($item->conforme_cta);
                });

            @endphp

            <form method="POST" action="{{ route('malote-protocolos.encaminhamentos.conferir', $protocolo->id) }}" id="formConferenciaCta">
                @csrf
                @forelse($itensPendentesCta as $item)
                @php
                    $excluidoLogicamente = $protocolo->naoConformidades
                        ->contains(function ($nc) use ($item) {
                            return (int) $nc->item_id === (int) $item->id
                                && !empty($nc->item_snapshot);
                        });

                    // A conferência deve sempre iniciar sem seleção.
                    // O resultado anterior permanece preservado no histórico.
                    $situacaoAtualCta = '';
                @endphp

                <div class="border rounded p-3 mb-3">
                    <div class="font-weight-bold mb-2">
                        Item {{ $loop->iteration }} — {{ data_get($item, 'tipoItem.descricao') ?: 'Item não informado' }}

                        @if($excluidoLogicamente)
                            <span class="badge badge-secondary float-right">Excluído pela origem</span>
                        @elseif($item->conforme_cta === true)
                            <span class="badge badge-success float-right">Conferido pela CTA</span>
                        @elseif($item->conforme_cta === false)
                            <span class="badge badge-danger float-right">Não conforme pela CTA</span>
                        @else
                            <span class="badge badge-warning float-right">Aguardando conferência</span>
                        @endif
                    </div>

                    <div class="row mb-2">
                        <div class="col-md-4">
                            <strong>Categoria:</strong>
                            {{ data_get($item, 'categoria.nome') ?: 'Não informada' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Tipo / Item:</strong>
                            {{ data_get($item, 'tipoItem.descricao') ?: 'Não informado' }}
                        </div>
                        <div class="col-md-4">
                            <strong>Descrição / Identificação:</strong>
                            {{ $item->descricao ?: 'Não informada' }}
                        </div>

                        @if($item->observacao_catalogo)
                            <div class="col-12 mt-2">
                                <strong>Orientação do catálogo:</strong>
                                {{ $item->observacao_catalogo }}
                            </div>
                        @endif
                    </div>

                    @if(!$excluidoLogicamente)
                        <div class="row mt-3">
                            <div class="col-md-4 form-group">
                                <label for="situacao_cta_{{ $item->id }}">Conferência</label>
                                <select id="situacao_cta_{{ $item->id }}"
                                        name="itens[{{ $item->id }}][situacao]"
                                        class="form-control form-control-sm situacao-item-cta"
                                        required>
                                    <option value="">Selecione...</option>
                                    <option value="conforme" @selected($situacaoAtualCta === 'conforme')>Conforme</option>
                                    <option value="nao_conforme" @selected($situacaoAtualCta === 'nao_conforme')>Não conforme</option>
                                </select>
                            </div>

                            <div class="col-md-8 form-group">
                                <label for="observacao_cta_{{ $item->id }}">Observação / divergência</label>
                                <input type="text"
                                       id="observacao_cta_{{ $item->id }}"
                                       name="itens[{{ $item->id }}][observacao]"
                                       class="form-control form-control-sm"
                                       maxlength="2000"
                                       value=""
                                       placeholder="Informe o motivo quando houver não conformidade">
                            </div>
                        </div>

                        <small class="text-muted orientacao-conferencia-cta">
                            Selecione a situação do item. A justificativa é obrigatória quando marcar Não conforme.
                        </small>
                    @endif

                    @if($item->data_conferencia_cta)
                        <div class="small text-muted mt-2">
                            Conferido pela CTA em {{ $item->data_conferencia_cta->format('d/m/Y H:i:s') }}
                            por {{ $item->usuarioConferenciaCta->nome ?? 'Usuário não identificado' }}.
                        </div>
                    @endif
                </div>
            @empty
                <div class="alert alert-success mb-0">
                    Conferência dos itens concluída pela CTA. O encaminhamento segue automaticamente para a fila de destinos, sem uma segunda validação.
                </div>
            @endforelse
        </div>

        @if($itensPendentesCta->isNotEmpty())
            <div class="card-footer d-flex justify-content-end">
                <button type="submit" form="formConferenciaCta" class="btn btn-success">
                    <i class="fas fa-check mr-1"></i>
                    Confirmar conferência dos itens
                </button>
            </div>
        @endif
        </form>

    </div>

    {{-- NÃO CONFORMIDADES --}}
    <div class="card card-outline card-warning">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-exclamation-triangle mr-1"></i>
                Não conformidades
            </h3>
        </div>

        <div class="card-body">
            @forelse($protocolo->naoConformidades->sortByDesc('id') as $nc)
                @php
                    $snapshot = $nc->item_snapshot ?? [];

                    if (is_string($snapshot)) {
                        $snapshot = json_decode($snapshot, true) ?: [];
                    }

                    if (is_object($snapshot)) {
                        $snapshot = (array) $snapshot;
                    }

                    $nomeItem = data_get($snapshot, 'item_catalogo')
                        ?: data_get($snapshot, 'tipo_item')
                        ?: data_get($nc, 'item.tipoItem.descricao')
                        ?: data_get($snapshot, 'descricao')
                        ?: data_get($nc, 'item.descricao')
                        ?: 'Item sem identificação';
                @endphp

                <div class="border rounded p-3 mb-3">
                    <div class="d-flex justify-content-between flex-wrap">
                        <strong>
                            Ocorrência #{{ $nc->id }} — {{ $nomeItem }}
                        </strong>

                        @if(!empty($snapshot) && in_array($nc->status, ['aberto', 'aguardando_recebimento_destino'], true))
                            <span class="badge badge-warning">Aguardando validação da CTA</span>
                        @else
                            <span class="badge badge-{{ $nc->status === 'resolvido' ? 'success' : 'warning' }}">
                                {{ ucfirst(str_replace('_', ' ', $nc->status)) }}
                            </span>
                        @endif
                    </div>

                    <div class="mt-2">
                        <strong>Motivo:</strong><br>
                        {{ $nc->motivo ?: 'Não informado' }}
                    </div>

                    @if(!empty($snapshot))
                        <div class="alert alert-secondary mt-2 mb-0">
                            <strong>Identificação histórica do item</strong><br>
                            Categoria: {{ data_get($snapshot, 'categoria') ?: 'Não informada' }}<br>
                            Item: {{ $nomeItem }}<br>
                            Descrição: {{ data_get($snapshot, 'descricao') ?: '—' }}<br>
                            Justificativa da exclusão:
                            {{ data_get($snapshot, 'justificativa_exclusao') ?: '—' }}
                        </div>
                    @endif

                    @if($nc->resposta)
                        <div class="mt-2">
                            <strong>Resposta da origem:</strong><br>
                            {{ $nc->resposta }}
                        </div>
                    @endif

                    @if(!empty($snapshot) && in_array($nc->status, ['aberto', 'aguardando_recebimento_destino'], true))
                        <div class="alert alert-warning mt-3 mb-2">
                            <strong><i class="fas fa-exclamation-circle mr-1"></i> Validação da exclusão pela CTA</strong>
                            <p class="mb-2">
                                A origem marcou este item como excluído logicamente. Confira o histórico e a justificativa e confirme o aceite da exclusão.
                            </p>
                            <div class="bg-white border rounded p-3">
                                <div class="font-weight-bold mb-2">Confirmar exclusão lógica</div>
                                <p class="small text-muted mb-3">
                                    Ao aceitar, a exclusão fica validada pela CTA. O item permanece preservado no histórico e não retorna à conferência física.
                                </p>
                                <form method="POST"
                                      action="{{ route('malote-protocolos.nao-conformidades.validar-exclusao-cta', [$protocolo->id, $nc->id]) }}"
                                      onsubmit="return confirm('Confirma aceitar a exclusão lógica deste item?');">
                                    @csrf
                                    <input type="hidden" name="decisao_cta" value="aceitar">
                                    <button type="submit" class="btn btn-success btn-sm">
                                        <i class="fas fa-check mr-1"></i> Aceitar exclusão
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="small text-muted mt-2">
                        Registrada por:
                        {{ $nc->usuarioRegistro->nome ?? 'Usuário não identificado' }}
                        <br>
                        Unidade responsável:
                        {{ $nc->unidadeResponsavel->unidade ?? '—' }}
                        <br>
                        Unidade de validação:
                        {{ $nc->unidadeValidacao->unidade ?? '—' }}
                    </div>
                </div>
            @empty
                <p class="text-muted mb-0">
                    Não há não conformidades registradas para este protocolo.
                </p>
            @endforelse
        </div>
    </div>

    {{-- HISTÓRICO --}}
    <div class="card card-outline card-secondary">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-history mr-1"></i>
                Histórico de movimentações
            </h3>
        </div>

        <div class="card-body">
            @if($protocolo->movimentacoes->isNotEmpty())
                <div class="table-responsive">
                    <table class="table table-sm table-bordered table-striped">
                        <thead>
                            <tr>
                                <th>Data / horário</th>
                                <th>Ação</th>
                                <th>Profissional</th>
                                <th>Origem</th>
                                <th>Destino</th>
                                <th>Detalhes / justificativa</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($protocolo->movimentacoes as $movimentacao)
                                <tr>
                                    <td>
                                        {{ optional($movimentacao->data_movimentacao)->format('d/m/Y H:i:s') ?? '—' }}
                                    </td>

                                    <td>
                                        {{ ucfirst(str_replace('_', ' ', $movimentacao->acao)) }}
                                    </td>

                                    <td>
                                        {{ $movimentacao->usuario->nome ?? 'Usuário não identificado' }}
                                    </td>

                                    <td>
                                        {{ $movimentacao->unidadeOrigem->unidade ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $movimentacao->unidadeDestino->unidade ?? '—' }}
                                    </td>

                                    <td>
                                        {{ $movimentacao->justificativa ?: '—' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted mb-0">
                    Ainda não há movimentações registradas.
                </p>
            @endif
        </div>
    </div>




</div>
@stop

@section('js')
<script>
    $(function () {
        function atualizarCampoObservacao(select) {
            var itemId = select.attr('id').replace('situacao_cta_', '');
            var campo = $('#observacao_cta_' + itemId);
            var naoConforme = select.val() === 'nao_conforme';

            campo.prop('required', naoConforme);
            campo.attr('placeholder', naoConforme
                ? 'Informe obrigatoriamente o motivo da não conformidade'
                : 'Observação opcional');
        }

        $('.situacao-item-cta').each(function () {
            atualizarCampoObservacao($(this));
        });

        $(document).on('change', '.situacao-item-cta', function () {
            atualizarCampoObservacao($(this));
        });

        $('#formConferenciaCta').on('submit', function (event) {
            var incompleto = false;
            var semMotivo = false;

            $('.situacao-item-cta').each(function () {
                var select = $(this);
                var itemId = select.attr('id').replace('situacao_cta_', '');
                var observacao = $('#observacao_cta_' + itemId).val().trim();

                if (!select.val()) {
                    incompleto = true;
                    select.addClass('is-invalid');
                } else {
                    select.removeClass('is-invalid');
                }

                if (select.val() === 'nao_conforme' && observacao.length < 3) {
                    semMotivo = true;
                    $('#observacao_cta_' + itemId).addClass('is-invalid');
                } else {
                    $('#observacao_cta_' + itemId).removeClass('is-invalid');
                }
            });
 
            if (incompleto || semMotivo) {
                event.preventDefault();
                alert(incompleto
                    ? 'Selecione a conferência de todos os itens.'
                    : 'Informe o motivo de cada item marcado como Não conforme.');
            }
        });
    });
</script>
@stop
