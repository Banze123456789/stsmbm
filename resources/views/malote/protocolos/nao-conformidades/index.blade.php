@extends('adminlte::page')

@section('title', 'Validação de Não Conformidades - CTA')

@section('content_header')
<div class="d-flex justify-content-between align-items-center flex-wrap">
    <div>
        <h1 style="font-size:24px;margin:0;">Não conformidades - CTA</h1>
        <p class="text-muted mb-0">Valide as respostas encaminhadas pelas unidades de origem.</p>
    </div>
    <a href="{{ route('malote.index') }}" class="btn btn-secondary btn-sm mt-2"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
</div>
@stop

@section('content')
<div class="container-fluid">
    @if(session('success'))
        <script>
            window.protocoloCtaFlashSuccess = @json(session('success'));
        </script>
    @endif

    @if($errors->any())
        <script>
            window.protocoloCtaFlashError = @json($errors->first());
        </script>
    @endif

    @forelse($ocorrencias as $nc)
        <div class="card card-outline card-warning">
            <div class="card-header">
                <strong>{{ $nc->protocolo->numero_protocolo ?? 'Protocolo' }}</strong>
                — Ocorrência #{{ $nc->id }}
            </div>
            <div class="card-body">
                <p>
                    <strong>Origem:</strong> {{ $nc->protocolo->unidadeOrigem->unidade ?? '—' }}
                    |
                    <strong>Destino final:</strong> {{ $nc->protocolo->unidadeDestino->unidade ?? '—' }}
                </p>

                <p><strong>Item:</strong> {{ $nc->item->descricao ?? 'Item excluído ou sem vínculo' }}</p>
                <p><strong>Motivo:</strong> {{ $nc->motivo }}</p>
                <p><strong>Resposta da origem:</strong><br>{{ $nc->resposta ?: '—' }}</p>

                <a href="{{ route('malote-protocolos.nao-conformidades.cta.visualizar', $nc->protocolo_id) }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-eye mr-1"></i> Analisar protocolo e ocorrência
                </a>
            </div>
        </div>
    @empty
        <div class="card">
            <div class="card-body text-center text-muted">
                Não há respostas de não conformidade aguardando validação da CTA.
            </div>
        </div>
    @endforelse
</div>
@stop

