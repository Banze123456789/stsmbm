@extends('adminlte::page')

@section('title', 'Confirmar recebimento de protocolo')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="mb-1">Confirmar recebimento de protocolo</h1>
            <small class="text-muted">Envio de aviso por e-mail ao setor e ao profissional responsável do CTA.</small>
        </div>
        <a href="{{ route('malote.central.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left mr-1"></i> Voltar
        </a>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-inbox mr-1"></i> Aguardando recebimento pelo CTA</h3>
            <span class="badge badge-primary">{{ $protocolos->count() }} protocolo(s)</span>
        </div>
        <div class="card-body table-responsive p-0">
            <table class="table table-hover table-striped mb-0">
                <thead>
                    <tr>
                        <th>Número Protocolo</th>
                        <th>Unidade Origem</th>
                        <th>Unidade Destino</th>
                        <th>Data Envio</th>
                        <th>Setor</th>
                        <th>Notificação</th>
                        <th class="text-center">Ação</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($protocolos as $protocolo)
                        @php
                            $tentativas = $historicos->get($protocolo->id, collect());
                            $ultima = $tentativas->first();
                            $emailSetor = trim((string) optional($protocolo->setorCta)->email);
                            $emailProfissional = trim((string) optional($protocolo->profissionalCta)->email);
                            $emailSetorValido = $emailSetor !== '' && filter_var($emailSetor, FILTER_VALIDATE_EMAIL);
                            $emailProfissionalValido = $emailProfissional !== '' && filter_var($emailProfissional, FILTER_VALIDATE_EMAIL);
                            $possuiEmailValido = $emailSetorValido || $emailProfissionalValido;
                            $aguardandoFila = $ultima && $ultima->status === 'na_fila';
                        @endphp
                        <tr>
                            <td>
                                @if($protocolo->lacre)
                                    <strong>Lacre: {{ $protocolo->lacre }}</strong><br>
                                @endif
                                Protocolo: {{ $protocolo->numero_protocolo }}
                            </td>
                            <td>{{ optional($protocolo->unidadeOrigem)->unidade ?: '—' }}</td>
                            <td>{{ optional($protocolo->unidadeDestino)->unidade ?: '—' }}</td>
                            <td>{{ optional($protocolo->data_envio)->format('d/m/Y') ?: '—' }}</td>
                            <td>
                                {{ optional($protocolo->setorCta)->nome ?: '—' }}
                                <br><small class="text-muted">
                                    {{ $emailSetorValido ? $emailSetor : 'Sem e-mail institucional válido' }}
                                </small>
                                @if($protocolo->profissionalCta)
                                    <br><small class="text-muted">Responsável: {{ $protocolo->profissionalCta->nome }}</small>
                                @endif
                            </td>
                            <td>
                                @if(!$ultima)
                                    <span class="badge badge-secondary">Não enviado</span>
                                @elseif($ultima->status === 'enviado')
                                    <span class="badge badge-success">Enviado</span>
                                @elseif($ultima->status === 'falhou')
                                    <span class="badge badge-danger">Falhou</span>
                                @else
                                    <span class="badge badge-info">Na fila</span>
                                @endif
                                <br><small class="text-muted">{{ $tentativas->count() }} tentativa(s)</small>
                                @if($ultima && $ultima->erro)
                                    <br><small class="text-danger">{{ $ultima->erro }}</small>
                                @endif
                            </td>
                            <td class="text-center">
                                @if($aguardandoFila)
                                    <button type="button" class="btn btn-sm btn-secondary" disabled>
                                        <i class="fas fa-clock mr-1"></i> Na fila
                                    </button>
                                @elseif($possuiEmailValido)
                                    <form method="POST" action="{{ route('malote.cta.recebimentos-email.receber', $protocolo->id) }}"
                                          onsubmit="return confirm('Confirma o recebimento e o envio do aviso por e-mail ao setor e ao responsável?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-primary">
                                            <i class="fas fa-envelope mr-1"></i>
                                            {{ $ultima && $ultima->status === 'enviado' ? 'Reenviar' : 'Receber' }}
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-secondary" disabled
                                            title="Cadastre um e-mail válido no setor ou no profissional responsável.">
                                        <i class="fas fa-envelope mr-1"></i> E-mail indisponível
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Não há protocolos aguardando recebimento pelo CTA.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="alert alert-light border mt-3 mb-0">
        <i class="fas fa-info-circle text-info mr-1"></i>
        Ao confirmar, o sistema coloca o aviso na fila de e-mail. O setor recebe como destinatário principal e o profissional indicado recebe em cópia. Esta ação não altera o status do protocolo nem substitui a conferência dos itens.
    </div>
@stop
