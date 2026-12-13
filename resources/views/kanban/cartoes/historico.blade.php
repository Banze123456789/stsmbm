@extends('adminlte::page')

@section('title', 'Histórico do cartão | Kanban')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="fas fa-history text-primary mr-2"></i>Histórico do cartão</h1>
            <small class="text-muted">Cartão: <strong>{{ $cartao->titulo }}</strong><span class="mx-1">/</span>Quadro: {{ $cartao->quadro->nome }}</small>
        </div>
        <a href="{{ route('kanban.cartoes.show', $cartao) }}" class="btn btn-default btn-sm mt-2 mt-md-0"><i class="fas fa-arrow-left mr-1"></i> Voltar ao cartão</a>
    </div>
@stop

@section('content')
    @php
        $configuracoes = [
            'criado' => ['titulo' => 'Cartão criado', 'icone' => 'fa-plus-circle', 'cor' => 'success'],
            'atualizado' => ['titulo' => 'Cartão atualizado', 'icone' => 'fa-pen', 'cor' => 'info'],
            'movido' => ['titulo' => 'Cartão movimentado', 'icone' => 'fa-arrows-alt', 'cor' => 'primary'],
            'excluido' => ['titulo' => 'Cartão excluído', 'icone' => 'fa-trash-alt', 'cor' => 'danger'],
            'checklist_criado' => ['titulo' => 'Checklist criado', 'icone' => 'fa-clipboard-check', 'cor' => 'success'],
            'checklist_atualizado' => ['titulo' => 'Checklist atualizado', 'icone' => 'fa-edit', 'cor' => 'info'],
            'checklist_removido' => ['titulo' => 'Checklist removido', 'icone' => 'fa-trash-alt', 'cor' => 'danger'],
            'checklist_item_adicionado' => ['titulo' => 'Item adicionado', 'icone' => 'fa-plus', 'cor' => 'success'],
            'checklist_item_atualizado' => ['titulo' => 'Item atualizado', 'icone' => 'fa-pen', 'cor' => 'info'],
            'checklist_item_concluido' => ['titulo' => 'Status do item alterado', 'icone' => 'fa-check-circle', 'cor' => 'success'],
            'checklist_item_removido' => ['titulo' => 'Item removido', 'icone' => 'fa-times-circle', 'cor' => 'danger'],
            'comentario' => ['titulo' => 'Comentário', 'icone' => 'fa-comment', 'cor' => 'secondary'],
            'responsaveis' => ['titulo' => 'Responsáveis atualizados', 'icone' => 'fa-users', 'cor' => 'info'],
        ];
        $nomesCampos = [
            'titulo' => 'Título', 'descricao' => 'Descrição', 'prioridade' => 'Prioridade',
            'status' => 'Status', 'data_inicio' => 'Data de início', 'data_vencimento' => 'Vencimento',
            'ordem' => 'Ordem', 'coluna' => 'Coluna', 'coluna_id' => 'Coluna',
            'responsaveis' => 'Responsáveis', 'checklist' => 'Checklist',
            'checklist_titulo' => 'Checklist', 'item' => 'Item', 'descricao_item' => 'Item',
            'concluido' => 'Conclusão', 'ativo' => 'Situação',
        ];
        $formatarValor = function ($valor, $campo = null) {
            if (is_null($valor) || $valor === '') return 'Não informado';
            if (is_bool($valor)) return $valor ? 'Sim' : 'Não';
            if (is_array($valor)) {
                if (in_array($campo, ['responsaveis'], true)) return count($valor) ? count($valor) . ' responsável(is)' : 'Nenhum responsável';
                return collect($valor)->map(function ($item) {
                    return is_array($item) ? implode(' · ', array_filter($item, 'is_scalar')) : (string) $item;
                })->implode(', ');
            }
            if ($campo === 'prioridade') return ucfirst(str_replace('_', ' ', (string) $valor));
            if ($campo === 'status') return ucfirst(str_replace('_', ' ', (string) $valor));
            return (string) $valor;
        };
    @endphp

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-stream mr-1"></i> Linha do tempo</h3>
            <div class="card-tools"><span class="badge badge-primary">{{ $historicos->total() }} atividade(s)</span></div>
        </div>

        <div class="card-body history-timeline">
            @forelse($historicos as $historico)
                @php
                    $config = $configuracoes[$historico->acao] ?? ['titulo' => \Illuminate\Support\Str::headline(str_replace('_', ' ', $historico->acao ?? 'Atividade')), 'icone' => 'fa-history', 'cor' => 'secondary'];
                    $anteriores = $historico->dados_anteriores;
                    $novos = $historico->dados_novos;
                    if (is_string($anteriores)) $anteriores = json_decode($anteriores, true) ?: [];
                    if (is_string($novos)) $novos = json_decode($novos, true) ?: [];
                    $anteriores = is_array($anteriores) ? $anteriores : [];
                    $novos = is_array($novos) ? $novos : [];
                    $campos = array_unique(array_merge(array_keys($anteriores), array_keys($novos)));
                    $usuarioNome = $historico->usuario->nome ?? $historico->usuario->login ?? 'Usuário não identificado';
                @endphp

                <article class="history-item">
                    <div class="history-marker bg-{{ $config['cor'] }}"><i class="fas {{ $config['icone'] }}"></i></div>
                    <div class="history-content">
                        <div class="d-flex flex-wrap justify-content-between align-items-start">
                            <div>
                                <h5 class="mb-1">{{ $config['titulo'] }}</h5>
                                <div class="small text-muted"><i class="fas fa-user mr-1"></i>{{ $usuarioNome }}</div>
                            </div>
                            <div class="history-date text-muted small"><i class="far fa-clock mr-1"></i>{{ optional($historico->created_at)->format('d/m/Y H:i') ?? 'Data não informada' }}</div>
                        </div>

                        @if($historico->descricao)
                            <p class="history-description mb-2">{{ $historico->descricao }}</p>
                        @endif

                        @if($historico->acao === 'movido' && (!empty($anteriores['coluna']) || !empty($novos['coluna'])))
                            <div class="history-change"><span class="text-muted">Movimentou de</span> <strong>{{ $anteriores['coluna'] ?? 'Coluna anterior' }}</strong> <i class="fas fa-long-arrow-alt-right mx-1 text-muted"></i> <strong>{{ $novos['coluna'] ?? 'Nova coluna' }}</strong></div>
                        @elseif(count($campos))
                            <div class="history-changes">
                                @foreach($campos as $campo)
                                    @php
                                        $antes = $anteriores[$campo] ?? null;
                                        $depois = $novos[$campo] ?? null;
                                        $nomeCampo = $nomesCampos[$campo] ?? \Illuminate\Support\Str::headline(str_replace('_', ' ', $campo));
                                    @endphp
                                    <div class="history-change-row">
                                        <span class="history-field">{{ $nomeCampo }}</span>
                                        @if(array_key_exists($campo, $anteriores) && array_key_exists($campo, $novos))
                                            <span class="history-old">{{ \Illuminate\Support\Str::limit($formatarValor($antes, $campo), 180) }}</span>
                                            <i class="fas fa-arrow-right text-muted mx-2"></i>
                                            <span class="history-new">{{ \Illuminate\Support\Str::limit($formatarValor($depois, $campo), 180) }}</span>
                                        @elseif(array_key_exists($campo, $novos))
                                            <span class="history-new">{{ \Illuminate\Support\Str::limit($formatarValor($depois, $campo), 180) }}</span>
                                        @else
                                            <span class="history-old">{{ \Illuminate\Support\Str::limit($formatarValor($antes, $campo), 180) }}</span>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </article>
            @empty
                <div class="text-center text-muted py-5">
                    <i class="fas fa-history fa-2x mb-2"></i>
                    <p class="mb-0">Nenhuma atividade registrada para este cartão.</p>
                </div>
            @endforelse
        </div>

        @if($historicos->hasPages())
            <div class="card-footer d-flex justify-content-center">{{ $historicos->links() }}</div>
        @endif
    </div>
@stop

@section('css')
<style>
    .history-timeline { padding: 22px 24px 8px; }
    .history-item { position: relative; display: flex; gap: 15px; padding: 0 0 25px; }
    .history-item:not(:last-child):before { content: ''; position: absolute; left: 17px; top: 36px; bottom: 0; width: 2px; background: #e9ecef; }
    .history-marker { position: relative; z-index: 1; flex: 0 0 36px; width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 14px; }
    .history-content { min-width: 0; flex: 1; padding: 2px 0 0; }
    .history-content h5 { font-size: 15px; font-weight: 600; color: #343a40; }
    .history-date { white-space: nowrap; }
    .history-description { margin-top: 9px; color: #495057; }
    .history-changes { margin-top: 10px; border: 1px solid #edf0f2; border-radius: 5px; overflow: hidden; }
    .history-change-row { display: flex; flex-wrap: wrap; align-items: center; gap: 5px; padding: 8px 10px; background: #fafbfc; }
    .history-change-row + .history-change-row { border-top: 1px solid #edf0f2; }
    .history-field { min-width: 115px; color: #6c757d; font-size: 12px; font-weight: 600; }
    .history-old { color: #856404; background: #fff3cd; border-radius: 3px; padding: 2px 6px; overflow-wrap: anywhere; }
    .history-new { color: #155724; background: #d4edda; border-radius: 3px; padding: 2px 6px; overflow-wrap: anywhere; }
    .history-change { margin-top: 10px; padding: 9px 11px; background: #f8f9fa; border-radius: 4px; }
    @media (max-width: 575.98px) { .history-timeline { padding: 16px 12px 4px; } .history-item { gap: 10px; } .history-date { width: 100%; margin-top: 5px; } .history-field { width: 100%; } }
</style>
@stop
