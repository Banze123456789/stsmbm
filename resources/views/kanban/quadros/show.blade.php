
@extends('adminlte::page')

@section('title', $quadro->nome . ' | Kanban')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="fas fa-columns text-primary mr-2"></i>{{ $quadro->nome }}</h1>
            <small class="text-muted">
                {{ $quadro->equipe->nome ?? 'Quadro institucional' }}
                @if($quadro->descricao) — {{ $quadro->descricao }}@endif
            </small>
        </div>
        <div class="mt-2 mt-md-0">
            <a href="{{ route('kanban.quadros.index') }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Quadros
            </a>
            @if($podeGerenciarAcessos)
                <a href="{{ route('kanban.quadros.acessos.index', $quadro) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-user-shield mr-1"></i> Acessos
                </a>
            @endif
            @if(app(\App\Services\Kanban\PermissaoKanbanService::class)->podeExecutar(auth()->user(), 'gerenciar_quadros'))
                <a href="{{ route('kanban.quadros.edit', $quadro) }}" class="btn btn-outline-primary btn-sm">
                    <i class="fas fa-cog mr-1"></i> Configurações
                </a>
            @endif
        </div>
    </div>
@stop

@section('content')
    @php
        $permissaoKanban = app(\App\Services\Kanban\PermissaoKanbanService::class);
        $gerenciaQuadroIndividual = $permissaoKanban->podeGerenciarQuadro(auth()->user(), $quadro);
        $podeMovimentarCartoes = $gerenciaQuadroIndividual
            || $permissaoKanban->podeExecutar(auth()->user(), 'movimentar_cartao');
        $podeCriarCartoes = $gerenciaQuadroIndividual
            || $permissaoKanban->podeExecutar(auth()->user(), 'criar_cartao');
    @endphp
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span>&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Não foi possível concluir a operação.</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span>&times;</span></button>
        </div>
    @endif

    <div class="kanban-board-toolbar mb-3">
        @if($podeMovimentarCartoes)
            <small class="text-muted"><i class="fas fa-arrows-alt mr-1"></i> Arraste os cartões para mudar de etapa ou reorganizar a coluna.</small>
        @endif
        <div>
            <span class="badge badge-primary">{{ $quadro->colunas->count() }} coluna(s)</span>
            <span class="text-muted small ml-2">Os cartões serão organizados por etapa do trabalho.</span>
        </div>
    </div>

    <div class="kanban-board">
        @forelse($quadro->colunas as $coluna)
            <section class="kanban-column">
                <header class="kanban-column-header" style="--column-color: {{ $coluna->cor ?: '#3c8dbc' }};">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="kanban-column-heading">
                            <span class="kanban-column-icon">
                                @if($coluna->concluida)
                                    <i class="fas fa-check-circle"></i>
                                @elseif(\Illuminate\Support\Str::contains(\Illuminate\Support\Str::lower($coluna->nome), ['fazendo', 'andamento', 'execução']))
                                    <i class="fas fa-play"></i>
                                @else
                                    <i class="fas fa-clipboard-list"></i>
                                @endif
                            </span>
                            <strong>{{ $coluna->nome }}</strong>
                        </div>
                        <div class="d-flex align-items-center">
                            <span class="badge badge-light mr-2">{{ $coluna->cartoes->count() }}</span>
                            @if(app(\App\Services\Kanban\PermissaoKanbanService::class)->podeExecutar(auth()->user(), 'gerenciar_colunas'))
                                <form method="POST" action="{{ route('kanban.colunas.destroy', $coluna) }}" class="d-inline"
                                    onsubmit="return confirm('Deseja desativar a coluna {{ addslashes($coluna->nome) }}? A operação só será permitida se ela não possuir cartões vinculados.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-xs btn-outline-danger" title="Desativar coluna" aria-label="Desativar coluna">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </header>

                @if($podeCriarCartoes)
                    <div class="kanban-column-add">
                        <button type="button" class="btn btn-sm btn-outline-primary btn-block"
                            data-toggle="modal" data-target="#modalNovoCartao{{ $coluna->id }}">
                            <i class="fas fa-plus mr-1"></i> Novo cartão
                        </button>
                    </div>
                @endif

                <div class="kanban-column-body" data-column-id="{{ $coluna->id }}">
                    @forelse($coluna->cartoes as $cartao)
                        @php
                            $itensChecklistCartao = $cartao->checklists->flatMap(fn ($checklist) => $checklist->itens);
                            $checklistTotal = $itensChecklistCartao->count();
                            $checklistConcluidos = $itensChecklistCartao->where('concluido', true)->count();
                            $percentualChecklist = $checklistTotal > 0 ? (int) round(($checklistConcluidos / $checklistTotal) * 100) : 0;
                            $vencimentoCartao = $cartao->data_vencimento ? \Illuminate\Support\Carbon::parse($cartao->data_vencimento) : null;
                            $cartaoAtrasado = $vencimentoCartao && $vencimentoCartao->lt(now()->startOfDay()) && $cartao->status !== 'concluido';
                        @endphp
                        <article class="kanban-task"
                            data-card-id="{{ $cartao->id }}"
                            data-card-order="{{ $cartao->ordem }}"
                            @if($podeMovimentarCartoes)
                                draggable="true"
                            @endif>
                            <div class="kanban-task-topline">
                                <span class="kanban-task-priority priority-{{ $cartao->prioridade ?: 'media' }}">
                                    <i class="fas fa-flag mr-1"></i>{{ ucfirst($cartao->prioridade ?: 'normal') }}
                                </span>
                                <div class="d-flex align-items-center">
                                    <span class="kanban-task-id mr-2">#{{ $cartao->id }}</span>
                                    @if($podeCriarCartoes)
                                        <button type="button" class="btn btn-xs btn-outline-secondary kanban-clone-trigger"
                                            title="Clonar tarefa" aria-label="Clonar tarefa {{ $cartao->titulo }}"
                                            data-toggle="modal" data-target="#modalClonarCartao"
                                            data-card-id="{{ $cartao->id }}"
                                            data-card-title="{{ $cartao->titulo }}"
                                            data-column-id="{{ $coluna->id }}"
                                            data-start-date="{{ $cartao->data_inicio ? \Illuminate\Support\Carbon::parse($cartao->data_inicio)->format('Y-m-d') : '' }}"
                                            data-due-date="{{ $cartao->data_vencimento ? \Illuminate\Support\Carbon::parse($cartao->data_vencimento)->format('Y-m-d') : '' }}">
                                            <i class="far fa-copy"></i>
                                        </button>
                                    @endif
                                </div>
                            </div>

                            <a href="{{ route('kanban.cartoes.show', $cartao) }}" class="kanban-task-title">{{ $cartao->titulo }}</a>

                            @if($cartao->descricao)
                                <p class="kanban-task-description">{{ \Illuminate\Support\Str::limit($cartao->descricao, 115) }}</p>
                            @endif

                            @if($vencimentoCartao || $cartao->data_inicio)
                                <div class="kanban-task-dates">
                                    @if($cartao->data_inicio)
                                        <span title="Data de início"><i class="far fa-calendar-alt"></i> {{ \Illuminate\Support\Carbon::parse($cartao->data_inicio)->format('d/m/Y') }}</span>
                                    @endif
                                    @if($vencimentoCartao)
                                        <span class="{{ $cartaoAtrasado ? 'is-overdue' : '' }}" title="Data de vencimento">
                                            <i class="far fa-calendar-check"></i> {{ $vencimentoCartao->format('d/m/Y') }}
                                            @if($cartaoAtrasado)<strong> Atrasado</strong>@endif
                                        </span>
                                    @endif
                                </div>
                            @endif

                            <div class="kanban-task-meta">
                                @if($checklistTotal > 0)
                                    <div class="kanban-task-checklist" data-checklist-progress="{{ $cartao->id }}">
                                        <div class="kanban-checklist-label">
                                            <span><i class="fas fa-check-circle text-success mr-1"></i><span class="checklist-progress-count">{{ $checklistConcluidos }}/{{ $checklistTotal }}</span> tarefas</span>
                                            <strong>{{ $percentualChecklist }}%</strong>
                                        </div>
                                        <div class="kanban-checklist-track"><span style="width: {{ $percentualChecklist }}%"></span></div>
                                    </div>
                                @else
                                    <div class="kanban-task-checklist" data-checklist-progress="{{ $cartao->id }}" hidden>
                                        <div class="kanban-checklist-label"><span><i class="fas fa-check-circle text-success mr-1"></i><span class="checklist-progress-count">0/0</span> tarefas</span><strong>0%</strong></div>
                                        <div class="kanban-checklist-track"><span style="width:0%"></span></div>
                                    </div>
                                @endif

                                @if($cartao->responsaveis && $cartao->responsaveis->isNotEmpty())
                                    @php
                                        $nomesResponsaveisTooltip = $cartao->responsaveis
                                            ->map(fn ($responsavel) => $responsavel->nome ?? $responsavel->login ?? ('Usuário '.$responsavel->id))
                                            ->implode("\n");
                                    @endphp
                                    <div class="kanban-task-responsibles" tabindex="0" role="group"
                                        aria-label="{{ $cartao->responsaveis->count() }} responsável(is). Passe o mouse ou use o foco para visualizar a lista completa.">
                                        <div class="kanban-avatar-stack" aria-hidden="true">
                                            @foreach($cartao->responsaveis->take(4) as $responsavel)
                                                @php $nomeResponsavel = $responsavel->nome ?? $responsavel->login ?? ('Usuário '.$responsavel->id); @endphp
                                                <span class="kanban-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nomeResponsavel, 0, 1)) }}</span>
                                            @endforeach
                                        </div>
                                        <span class="kanban-responsibles-label">
                                            {{ $cartao->responsaveis->first()->nome ?? $cartao->responsaveis->first()->login ?? 'Responsável' }}
                                            @if($cartao->responsaveis->count() > 1)<small>+{{ $cartao->responsaveis->count() - 1 }}</small>@endif
                                        </span>
                                        <div class="kanban-responsibles-popover" role="tooltip">
                                            <div class="kanban-responsibles-popover-header">
                                                <span class="kanban-responsibles-popover-icon"><i class="fas fa-users"></i></span>
                                                <span><strong>Responsáveis</strong><small>{{ $cartao->responsaveis->count() }} profissional(is) nesta tarefa</small></span>
                                            </div>
                                            <div class="kanban-responsibles-popover-list">
                                                @foreach($cartao->responsaveis as $responsavel)
                                                    @php $nomeResponsavelCompleto = $responsavel->nome ?? $responsavel->login ?? ('Usuário '.$responsavel->id); @endphp
                                                    <div class="kanban-responsible-person">
                                                        <span class="kanban-responsible-person-avatar">{{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($nomeResponsavelCompleto, 0, 1)) }}</span>
                                                        <span class="kanban-responsible-person-name">{{ $nomeResponsavelCompleto }}</span>
                                                        <i class="fas fa-check-circle" aria-hidden="true"></i>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @else
                                    <div class="kanban-task-unassigned"><i class="fas fa-user-plus mr-1"></i> Sem responsável</div>
                                @endif
                            </div>
                        </article>
                    @empty
                        <div class="kanban-empty">Nenhum cartão nesta coluna.</div>
                    @endforelse
                </div>

                <footer class="kanban-column-footer">
                    <span class="text-muted small">
                        <i class="fas fa-hourglass-half mr-1"></i>
                        Em andamento:
                        <strong>{{ $coluna->cartoes->where('status', 'em_andamento')->count() }}</strong>
                    </span>
                </footer>
            </section>

            @if($podeCriarCartoes)
                <div class="modal fade" id="modalNovoCartao{{ $coluna->id }}" tabindex="-1" role="dialog" aria-labelledby="tituloModalCartao{{ $coluna->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-lg" role="document">
                        <div class="modal-content">
                            <form method="POST" action="{{ route('kanban.cartoes.store', $quadro) }}">
                                @csrf
                                <input type="hidden" name="coluna_id" value="{{ $coluna->id }}">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="tituloModalCartao{{ $coluna->id }}">
                                        <i class="fas fa-plus-circle text-primary mr-1"></i> Novo cartão — {{ $coluna->nome }}
                                    </h5>
                                    <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span>&times;</span></button>
                                </div>
                                <div class="modal-body">
                                    <div class="form-group">
                                        <label for="titulo{{ $coluna->id }}">Título <span class="text-danger">*</span></label>
                                        <input type="text" name="titulo" id="titulo{{ $coluna->id }}" class="form-control" maxlength="200" required placeholder="Descreva a demanda">
                                    </div>
                                    <div class="form-group">
                                        <label for="descricao{{ $coluna->id }}">Descrição</label>
                                        <textarea name="descricao" id="descricao{{ $coluna->id }}" class="form-control" rows="3" placeholder="Detalhes da demanda (opcional)"></textarea>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-4">
                                            <label for="prioridade{{ $coluna->id }}">Prioridade</label>
                                            <select name="prioridade" id="prioridade{{ $coluna->id }}" class="form-control" required>
                                                <option value="baixa">Baixa</option>
                                                <option value="media" selected>Média</option>
                                                <option value="alta">Alta</option>
                                                <option value="urgente">Urgente</option>
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="data_inicio{{ $coluna->id }}">Data de início</label>
                                            <input type="date" name="data_inicio" id="data_inicio{{ $coluna->id }}" class="form-control">
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="data_vencimento{{ $coluna->id }}">Data de vencimento</label>
                                            <input type="date" name="data_vencimento" id="data_vencimento{{ $coluna->id }}" class="form-control">
                                        </div>
                                    </div>
                                    <small class="text-muted">O cartão será criado na coluna "{{ $coluna->nome }}".</small>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-default" data-dismiss="modal">Cancelar</button>
                                    <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Salvar cartão</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            @endif
        @empty
            <div class="card w-100">
                <div class="card-body text-center py-5">
                    <i class="fas fa-columns fa-3x text-muted mb-3"></i>
                    <h5>Este quadro ainda não possui colunas</h5>
                    <p class="text-muted mb-0">Cadastre as colunas para começar a organizar os cartões.</p>
                </div>
            </div>
        @endforelse
    </div>

    @if(app(\App\Services\Kanban\PermissaoKanbanService::class)->podeExecutar(auth()->user(), 'gerenciar_colunas'))
        <div class="card card-outline card-secondary mt-4">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-plus mr-1"></i> Adicionar coluna</h3></div>
            <form method="POST" action="{{ route('kanban.colunas.store', $quadro) }}">
                @csrf
                <div class="card-body">
                    <div class="form-row align-items-end">
                        <div class="form-group col-md-6 mb-md-0">
                            <label for="coluna_nome">Nome da coluna</label>
                            <input type="text" name="nome" id="coluna_nome" class="form-control" maxlength="100" required>
                        </div>
                        <div class="form-group col-md-4 mb-md-0">
                            <label for="coluna_cor">Cor</label>
                            <div class="kanban-color-picker" role="group" aria-label="Escolha a cor da coluna">
                                <input type="color" name="cor" id="coluna_cor" value="#2878e5" class="kanban-color-input" aria-label="Cor personalizada">
                                @foreach(['#2878e5', '#8b3fd1', '#e83e8c', '#dc3545', '#fd8b25', '#f4b400', '#20a464', '#0ea5a4', '#718096'] as $corOpcao)
                                    <button type="button" class="kanban-color-swatch {{ $loop->first ? 'active' : '' }}" data-color="{{ $corOpcao }}" style="--swatch-color: {{ $corOpcao }}" aria-label="Selecionar cor {{ $corOpcao }}" title="{{ $corOpcao }}"></button>
                                @endforeach
                            </div>
                        </div>
                        <div class="form-group col-md-2 mb-md-0">
                            <button type="submit" class="btn btn-primary btn-block"><i class="fas fa-plus mr-1"></i> Adicionar coluna</button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    @endif

    @if($podeCriarCartoes)
        <div class="modal fade" id="modalClonarCartao" tabindex="-1" role="dialog" aria-labelledby="modalClonarCartaoTitulo" aria-hidden="true">
            <div class="modal-dialog modal-lg modal-dialog-centered" role="document">
                <div class="modal-content kanban-clone-modal">
                    <form method="POST" id="formClonarCartao" action="">
                        @csrf
                        <div class="modal-header">
                            <div>
                                <span class="kanban-clone-eyebrow"><i class="far fa-copy mr-1"></i> Duplicar tarefa</span>
                                <h5 class="modal-title mt-1" id="modalClonarCartaoTitulo">Clonar cartão</h5>
                                <small class="text-muted">A cópia terá seus próprios registros e poderá ser editada separadamente.</small>
                            </div>
                            <button type="button" class="close" data-dismiss="modal" aria-label="Fechar"><span>&times;</span></button>
                        </div>
                        <div class="modal-body">
                            <div class="form-group">
                                <label for="clonar_titulo">Título da nova tarefa <span class="text-danger">*</span></label>
                                <input type="text" name="titulo" id="clonar_titulo" class="form-control" maxlength="200" required>
                            </div>
                            <div class="form-group">
                                <label for="clonar_coluna">Coluna de destino <span class="text-danger">*</span></label>
                                <select name="coluna_id" id="clonar_coluna" class="form-control" required>
                                    @foreach($quadro->colunas as $colunaDestino)
                                        <option value="{{ $colunaDestino->id }}">{{ $colunaDestino->nome }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="clonar_data_inicio">Data de início</label>
                                    <input type="date" name="data_inicio" id="clonar_data_inicio" class="form-control">
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="clonar_data_vencimento">Data de vencimento</label>
                                    <input type="date" name="data_vencimento" id="clonar_data_vencimento" class="form-control">
                                </div>
                            </div>
                            <div class="kanban-clone-note">
                                <i class="fas fa-info-circle"></i>
                                <span>Responsáveis, checklists, comentários, anexos e histórico serão copiados integralmente.</span>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-light" data-dismiss="modal">Cancelar</button>
                            <button type="submit" class="btn btn-primary"><i class="far fa-copy mr-1"></i> Clonar tarefa</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@stop

@section('css')
<style>
    /* Identidade visual SIS20 - Kanban */
    .content-wrapper { background: #f4f7fc; }
    .content-header { padding: 18px 22px 12px; }
    .content-header h1 { color: #172b4d; font-size: 1.65rem; font-weight: 750; letter-spacing: -.025em; }
    .content-header small { color: #64748b !important; font-size: .88rem; }
    .content-header .btn { border-radius: 9px; font-weight: 650; padding: .48rem .85rem; }
    .content { padding: 0 22px 24px; }

    .kanban-board-toolbar {
        display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap;
        gap: 10px 18px; padding: 13px 17px; margin: 0 0 20px !important;
        color: #475569; background: linear-gradient(105deg, #eaf2ff 0%, #f4f8ff 100%);
        border: 1px solid #d9e6fa; border-radius: 11px;
    }
    .kanban-board-toolbar > small { font-size: .88rem; color: #52647d !important; }
    .kanban-board-toolbar .badge { padding: 6px 10px; border-radius: 7px; font-size: .78rem; }

    .kanban-board {
        display: flex;
        align-items: stretch;
        gap: 16px;
        width: 100%;
        overflow-x: auto;
        padding: 3px 3px 18px;
        min-height: 320px;
        scroll-snap-type: x proximity;
    }
    .kanban-column {
        flex: 1 1 0;
        width: auto;
        max-width: none;
        min-width: 280px;
        display: flex;
        flex-direction: column;
        background: #f7f9fc;
        border: 1px solid #dce4ef;
        border-radius: 14px;
        overflow: hidden;
        box-shadow: 0 4px 14px rgba(23, 43, 77, .075);
        scroll-snap-align: start;
    }
    .kanban-column-header {
        position: relative;
        min-height: 60px;
        padding: 13px 15px;
        background: color-mix(in srgb, var(--column-color, #2878e5) 21%, #fff);
        border-bottom: 1px solid color-mix(in srgb, var(--column-color, #2878e5) 29%, #e8edf4);
        border-top: 4px solid var(--column-color, #2878e5);
    }
    .kanban-column-heading { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .kanban-column-heading strong { color: #172b4d; font-size: 1.02rem; font-weight: 800; }
    .kanban-column-icon { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; color: var(--column-color, #2878e5); font-size: 1.2rem; }
    .kanban-column-header .badge { min-width: 30px; padding: 5px 9px; color: #172b4d; background: color-mix(in srgb, var(--column-color, #2878e5) 32%, #fff); border: 1px solid color-mix(in srgb, var(--column-color, #2878e5) 24%, #fff); border-radius: 7px; font-size: .82rem; font-weight: 800; }
    .kanban-column-header .btn { border-radius: 7px; }
    .kanban-column-add { padding: 10px 12px 0; }
    .kanban-column-add .btn { min-height: 37px; border-radius: 8px; border-width: 1.5px; font-weight: 700; padding: 7px 10px; }
    .kanban-column-body {
        flex: 1 1 auto;
        padding: 13px;
        min-height: 175px;
        transition: background-color .15s ease;
    }

    .kanban-task[draggable="true"] { cursor: grab; }
    .kanban-task[draggable="true"]:active { cursor: grabbing; }
    .kanban-task-dragging { opacity: .42; transform: rotate(1deg); }
    .kanban-task-saving { opacity: .62; pointer-events: none; }
    .kanban-column-body.kanban-drop-target { background: #e8f2ff; outline: 2px dashed #3b82f6; outline-offset: -4px; border-radius: 8px; }
    .kanban-task {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2780e8;
        border-radius: 11px;
        padding: 15px 15px;
        margin-bottom: 12px;
        box-shadow: 0 3px 9px rgba(15, 35, 65, .06);
        transition: box-shadow .16s ease, transform .16s ease, border-color .16s ease;
        overflow: visible;
    }
    .kanban-task:hover { box-shadow: 0 8px 20px rgba(15, 35, 65, .12); transform: translateY(-2px); }
    .kanban-task-topline { display: flex; align-items: center; justify-content: space-between; gap: 8px; margin-bottom: 9px; }
    .kanban-task-priority { display: inline-flex; align-items: center; border-radius: 5px; padding: 4px 8px; font-size: .70rem; line-height: 1; font-weight: 750; letter-spacing: .01em; text-transform: uppercase; }
    .kanban-task-priority.priority-urgente { color: #a61b1b; background: #fee2e2; }
    .kanban-task-priority.priority-alta { color: #925400; background: #fff1c2; }
    .kanban-task-priority.priority-media { color: #075985; background: #e0f2fe; }
    .kanban-task-priority.priority-baixa { color: #475569; background: #e2e8f0; }
    .kanban-task-id { color: #94a3b8; font-size: .75rem; font-weight: 700; }
    .kanban-task-title {
        display: block;
        color: #1e293b;
        font-weight: 750;
        font-size: 1rem;
        margin-bottom: 8px;
        line-height: 1.4;
        overflow-wrap: anywhere;
    }
    .kanban-task-title:hover { color: #0969da; text-decoration: none; }
    .kanban-task-description {
        color: #64748b;
        font-size: .83rem;
        line-height: 1.5;
        margin: 0 0 11px;
        overflow-wrap: anywhere;
    }
    .kanban-task-dates { display: flex; flex-wrap: wrap; gap: 7px 13px; margin: 9px 0 11px; color: #52647d; font-size: .76rem; }
    .kanban-task-dates span { display: inline-flex; align-items: center; gap: 5px; }
    .kanban-task-dates i { color: #718096; }
    .kanban-task-dates .is-overdue { color: #b42318; font-weight: 700; }
    .kanban-task-meta { border-top: 1px solid #eef2f7; padding-top: 9px; margin-top: 9px; }
    .kanban-task-responsibles { position: relative; display: flex; align-items: center; gap: 9px; min-width: 0; margin-top: 10px; padding-top: 2px; outline: none; cursor: help; }
    .kanban-task-responsibles:focus-visible { border-radius: 8px; box-shadow: 0 0 0 3px rgba(40,120,229,.18); }
    .kanban-responsibles-popover {
        position: absolute; z-index: 1050; left: 0; bottom: calc(100% + 12px); width: min(310px, calc(100vw - 56px));
        padding: 0; color: #eaf1fb; background: #172b4d; border: 1px solid rgba(255,255,255,.12); border-radius: 13px;
        box-shadow: 0 16px 38px rgba(15,23,42,.28), 0 3px 9px rgba(15,23,42,.16);
        opacity: 0; visibility: hidden; transform: translateY(7px) scale(.98); transform-origin: bottom left;
        transition: opacity .16s ease, transform .16s ease, visibility .16s ease; pointer-events: none;
    }
    .kanban-responsibles-popover::after { content: ""; position: absolute; left: 22px; top: 100%; border: 8px solid transparent; border-top-color: #172b4d; }
    .kanban-task-responsibles:hover .kanban-responsibles-popover,
    .kanban-task-responsibles:focus .kanban-responsibles-popover,
    .kanban-task-responsibles:focus-within .kanban-responsibles-popover {
        opacity: 1; visibility: visible; transform: translateY(0) scale(1); pointer-events: auto;
    }
    .kanban-responsibles-popover-header { display: flex; align-items: center; gap: 10px; padding: 13px 15px; border-bottom: 1px solid rgba(255,255,255,.12); }
    .kanban-responsibles-popover-icon { display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; flex: 0 0 34px; border-radius: 10px; color: #bfdbfe; background: rgba(59,130,246,.2); }
    .kanban-responsibles-popover-header strong { display: block; color: #fff; font-size: .84rem; font-weight: 800; }
    .kanban-responsibles-popover-header small { display: block; margin-top: 2px; color: #b8c7dc; font-size: .7rem; }
    .kanban-responsibles-popover-list { max-height: 230px; overflow-y: auto; padding: 6px 8px; }
    .kanban-responsible-person { display: flex; align-items: center; gap: 9px; min-width: 0; padding: 7px; border-radius: 8px; }
    .kanban-responsible-person + .kanban-responsible-person { border-top: 1px solid rgba(255,255,255,.07); }
    .kanban-responsible-person:hover { background: rgba(255,255,255,.07); }
    .kanban-responsible-person-avatar { display: inline-flex; align-items: center; justify-content: center; width: 29px; height: 29px; flex: 0 0 29px; border: 1px solid rgba(255,255,255,.22); border-radius: 50%; color: #fff; background: linear-gradient(135deg,#3985ed,#6554c0); font-size: .72rem; font-weight: 800; }
    .kanban-responsible-person-name { min-width: 0; flex: 1; color: #f1f5f9; font-size: .77rem; font-weight: 600; line-height: 1.3; overflow-wrap: anywhere; }
    .kanban-responsible-person > i { color: #6ee7b7; font-size: .78rem; }
    .kanban-avatar-stack { display: flex; align-items: center; flex: 0 0 auto; padding-left: 2px; }
    .kanban-avatar { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; margin-left: -3px; border: 2px solid #fff; border-radius: 50%; color: #fff; background: #2878e5; font-size: .68rem; font-weight: 800; box-shadow: 0 1px 3px rgba(15,23,42,.15); }
    .kanban-avatar:nth-child(2) { background: #7c3aed; }
    .kanban-avatar:nth-child(3) { background: #0f9f91; }
    .kanban-avatar:nth-child(4) { background: #d97706; }
    .kanban-responsibles-label { min-width: 0; color: #52647d; font-size: .75rem; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .kanban-responsibles-label small { display: inline-block; margin-left: 3px; padding: 1px 5px; border-radius: 8px; color: #475569; background: #eef2f7; font-weight: 700; }
    .kanban-task-unassigned { margin-top: 9px; color: #94a3b8; font-size: .72rem; }
    .kanban-task-checklist { padding-top: 2px; }
    .kanban-checklist-label { display: flex; justify-content: space-between; align-items: center; color: #64748b; font-size: .72rem; margin-bottom: 5px; }
    .kanban-checklist-label strong { color: #475569; font-size: .7rem; }
    .kanban-checklist-track { height: 5px; overflow: hidden; border-radius: 10px; background: #e9eef5; }
    .kanban-checklist-track span { display: block; height: 100%; border-radius: inherit; background: #22a06b; transition: width .2s ease; }
    .kanban-empty { color: #8793a3; text-align: center; font-size: .86rem; padding: 28px 10px; border: 1px dashed #cbd5e1; border-radius: 9px; background: rgba(255,255,255,.55); }
    .kanban-column-footer {
        min-height: 47px;
        padding: 12px 15px;
        border-top: 1px solid #e4eaf2;
        background: #fff;
    }
    .kanban-column-footer .text-muted { color: #718096 !important; }

    .content .card.card-outline.card-secondary { border: 1px solid #d9e3ef; border-top: 3px solid #718096; border-radius: 12px; box-shadow: 0 3px 12px rgba(15, 35, 65, .055); overflow: hidden; }
    .content .card.card-outline.card-secondary > .card-header { padding: 14px 18px; background: #f8fbff; border-bottom: 1px solid #e4ebf4; }
    .content .card.card-outline.card-secondary .card-title { color: #173b70; font-size: 1rem; font-weight: 750; }
    .content .card.card-outline.card-secondary .card-body { padding: 20px; }
    .content .card.card-outline.card-secondary .form-row { column-gap: 0; }
    .content .card.card-outline.card-secondary .form-group { margin-bottom: 0; }
    .content .card.card-outline.card-secondary .form-control:focus { border-color: #80bdff; box-shadow: 0 0 0 .16rem rgba(0,123,255,.12); }
    .content .card.card-outline.card-secondary label { color: #334155; font-weight: 700; font-size: .88rem; }
    .content .card.card-outline.card-secondary .form-control { border-color: #cbd5e1; border-radius: 8px; min-height: 40px; }
    .content .card.card-outline.card-secondary .btn-primary { border-radius: 8px; font-weight: 700; padding: 9px 14px; }
    .kanban-color-picker { display: flex; align-items: center; gap: 8px; min-height: 42px; padding: 4px 7px; background: #fff; border: 1px solid #dce4ee; border-radius: 9px; }
    .kanban-color-input { width: 1px; height: 1px; opacity: 0; position: absolute; pointer-events: none; }
    .kanban-color-swatch { width: 29px; height: 29px; flex: 0 0 29px; border: 2px solid rgba(255,255,255,.95); border-radius: 7px; background: var(--swatch-color); box-shadow: 0 0 0 1px rgba(15,23,42,.08); cursor: pointer; position: relative; }
    .kanban-color-swatch.active { box-shadow: 0 0 0 2px #2878e5; }
    .kanban-color-swatch.active:after { content: '\f00c'; font-family: 'Font Awesome 5 Free'; font-weight: 900; color: #fff; font-size: 12px; position: absolute; inset: 0; display: flex; align-items: center; justify-content: center; text-shadow: 0 1px 2px rgba(0,0,0,.3); }

    .modal-content { border: 0; border-radius: 12px; overflow: hidden; box-shadow: 0 18px 50px rgba(15, 35, 65, .2); }
    .modal-header, .modal-footer { background: #f8fafc; border-color: #e5eaf1; }
    .modal .form-control { border-radius: 7px; }
    .kanban-clone-trigger { width: 25px; height: 25px; padding: 0; border: 0; border-radius: 7px; color: #64748b; background: #f1f5f9; opacity: .72; transition: all .18s ease; }
    .kanban-clone-trigger:hover, .kanban-clone-trigger:focus { color: #fff; background: #2878e5; opacity: 1; transform: translateY(-1px); }
    .kanban-clone-modal .modal-header { align-items: flex-start; padding: 20px 22px; }
    .kanban-clone-eyebrow { color: #2878e5; font-size: .72rem; font-weight: 800; letter-spacing: .08em; text-transform: uppercase; }
    .kanban-clone-modal .modal-title { color: #172b4d; font-weight: 750; }
    .kanban-clone-modal .modal-body { padding: 22px; }
    .kanban-clone-modal .form-control { min-height: 42px; border-color: #dbe3ef; border-radius: 8px; }
    .kanban-clone-note { display: flex; align-items: flex-start; gap: 10px; padding: 12px 14px; color: #52647d; background: #f1f6ff; border: 1px solid #dce9fb; border-radius: 9px; font-size: .83rem; }
    .kanban-clone-note i { margin-top: 2px; color: #2878e5; }

    /* Em telas largas, as colunas dividem igualmente o espaço disponível.
       Se houver muitas colunas, a largura mínima mantém a leitura e ativa o scroll. */
    @media (min-width: 1200px) {
        .kanban-column { min-width: 0; }
    }
    @media (max-width: 1199.98px) and (min-width: 768px) {
        .kanban-column { min-width: 300px; }
    }
    @media (max-width: 767.98px) {
        .content-header { padding: 14px 12px 10px; }
        .content { padding: 0 12px 20px; }
        .kanban-board { gap: 12px; }
        .kanban-column { flex: 0 0 86vw; width: 86vw; min-width: 86vw; }
        .kanban-board-toolbar { align-items: flex-start; }
        .content-header h1 { font-size: 1.35rem; }
        .kanban-color-picker { flex-wrap: wrap; }
        .kanban-task { padding: 13px; }
    }
</style>
@stop

@section('js')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const colorInput = document.getElementById('coluna_cor');
    const swatches = document.querySelectorAll('.kanban-color-swatch');
    if (colorInput && swatches.length) {
        swatches.forEach(function (swatch) {
            swatch.addEventListener('click', function () {
                colorInput.value = swatch.dataset.color;
                swatches.forEach(item => item.classList.remove('active'));
                swatch.classList.add('active');
            });
        });
    }

    const cloneModal = document.getElementById('modalClonarCartao');
    const cloneForm = document.getElementById('formClonarCartao');
    if (cloneModal && cloneForm) {
        const cloneUrlTemplate = @json(route('kanban.cartoes.clonar', ['cartao' => '__CARTAO__']));
        // AdminLTE 3 / Bootstrap 4 dispara os eventos do modal pelo jQuery.
        // Por isso, o listener também precisa ser registrado pelo jQuery.
        $(cloneModal).on('show.bs.modal', function (event) {
            const trigger = event.relatedTarget || (event.originalEvent && event.originalEvent.relatedTarget);
            if (!trigger) {
                cloneForm.action = '';
                return;
            }

            const cardId = trigger.getAttribute('data-card-id');
            if (!cardId) {
                cloneForm.action = '';
                return;
            }

            const cardTitle = trigger.getAttribute('data-card-title') || '';
            cloneForm.action = cloneUrlTemplate.replace('__CARTAO__', encodeURIComponent(cardId));

            document.getElementById('clonar_titulo').value = cardTitle + ' (cópia)';
            document.getElementById('clonar_coluna').value = trigger.getAttribute('data-column-id') || '';
            document.getElementById('clonar_data_inicio').value = trigger.getAttribute('data-start-date') || '';
            document.getElementById('clonar_data_vencimento').value = trigger.getAttribute('data-due-date') || '';
        });

        // Proteção adicional: impede o envio caso a URL não tenha sido definida.
        cloneForm.addEventListener('submit', function (event) {
            if (!cloneForm.action || cloneForm.action === window.location.href) {
                event.preventDefault();
                alert('Não foi possível identificar a tarefa que será clonada. Feche a janela e tente novamente.');
            }
        });
    }
});
</script>
@if($podeMovimentarCartoes)
<script>
document.addEventListener('DOMContentLoaded', function () {
    const board = document.querySelector('.kanban-board');
    if (!board) return;

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
        || @json(csrf_token());
    const moveUrlTemplate = @json(route('kanban.cartoes.mover', ['cartao' => '__CARTAO__']));

    let draggedCard = null;
    let originalColumn = null;
    let originalNextSibling = null;

    function removeEmptyMessage(columnBody) {
        const empty = columnBody.querySelector('.kanban-empty');
        if (empty) empty.remove();
    }

    function showEmptyMessage(columnBody) {
        if (columnBody.querySelector('.kanban-task')) return;
        if (columnBody.querySelector('.kanban-empty')) return;

        const empty = document.createElement('div');
        empty.className = 'kanban-empty';
        empty.textContent = 'Nenhum cartão nesta coluna.';
        columnBody.appendChild(empty);
    }

    function updateColumnCounts() {
        document.querySelectorAll('.kanban-column').forEach(function (column) {
            const body = column.querySelector('.kanban-column-body');
            const badge = column.querySelector('.kanban-column-header .badge');
            if (body && badge) {
                badge.textContent = body.querySelectorAll('.kanban-task').length;
            }
        });
    }

    function getDropTarget(container, pointerY) {
        const cards = Array.from(container.querySelectorAll('.kanban-task:not(.kanban-task-dragging)'));

        return cards.reduce(function (closest, card) {
            const rect = card.getBoundingClientRect();
            const offset = pointerY - rect.top - rect.height / 2;

            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: card };
            }

            return closest;
        }, { offset: Number.NEGATIVE_INFINITY, element: null }).element;
    }

    // Delegação permite arrastar também cartões inseridos em tempo real.
    board.addEventListener('dragstart', function (event) {
        const card = event.target.closest('.kanban-task[draggable="true"]');
        if (!card || !board.contains(card)) return;

        draggedCard = card;
        originalColumn = card.closest('.kanban-column-body');
        originalNextSibling = card.nextElementSibling;

        card.classList.add('kanban-task-dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', card.dataset.cardId);
    });

    board.addEventListener('dragend', function (event) {
        const card = event.target.closest('.kanban-task');
        if (card) card.classList.remove('kanban-task-dragging');

        board.querySelectorAll('.kanban-column-body').forEach(function (body) {
            body.classList.remove('kanban-drop-target');
        });
    });

    board.querySelectorAll('.kanban-column-body').forEach(function (columnBody) {
        columnBody.addEventListener('dragover', function (event) {
            if (!draggedCard) return;

            event.preventDefault();
            event.dataTransfer.dropEffect = 'move';

            const afterElement = getDropTarget(columnBody, event.clientY);
            if (afterElement) {
                columnBody.insertBefore(draggedCard, afterElement);
            } else {
                columnBody.appendChild(draggedCard);
            }

            columnBody.classList.add('kanban-drop-target');
        });

        columnBody.addEventListener('dragleave', function (event) {
            if (!columnBody.contains(event.relatedTarget)) {
                columnBody.classList.remove('kanban-drop-target');
            }
        });

        columnBody.addEventListener('drop', async function (event) {
            if (!draggedCard) return;

            event.preventDefault();
            columnBody.classList.remove('kanban-drop-target');

            const card = draggedCard;
            const cardId = card.dataset.cardId;
            const destinationColumnId = columnBody.dataset.columnId;
            const order = Array.from(columnBody.querySelectorAll('.kanban-task')).indexOf(card);

            const oldColumn = originalColumn;
            const oldNextSibling = originalNextSibling;

            removeEmptyMessage(columnBody);
            if (oldColumn && oldColumn !== columnBody) {
                showEmptyMessage(oldColumn);
            }

            updateColumnCounts();

            card.classList.add('kanban-task-saving');
            draggedCard = null;

            try {
                const response = await fetch(moveUrlTemplate.replace('__CARTAO__', encodeURIComponent(cardId)), {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({
                        coluna_id: Number(destinationColumnId),
                        ordem: order
                    })
                });

                if (!response.ok) {
                    let message = 'Não foi possível salvar a movimentação.';
                    try {
                        const data = await response.json();
                        if (data.message) message = data.message;
                        if (data.errors) {
                            message = Object.values(data.errors).flat().join(' ');
                        }
                    } catch (e) {}
                    throw new Error(message);
                }

                card.classList.remove('kanban-task-saving');
                removeEmptyMessage(columnBody);
                if (oldColumn && oldColumn !== columnBody) {
                    showEmptyMessage(oldColumn);
                }
                updateColumnCounts();

                // Confirmação discreta, sem recarregar a página.
                const toolbar = document.querySelector('.kanban-board-toolbar');
                if (toolbar) {
                    let feedback = toolbar.querySelector('.kanban-move-feedback');
                    if (!feedback) {
                        feedback = document.createElement('small');
                        feedback.className = 'kanban-move-feedback text-success ml-2';
                        toolbar.appendChild(feedback);
                    }
                    feedback.textContent = 'Movimentação salva.';
                    window.setTimeout(function () {
                        feedback.textContent = '';
                    }, 2200);
                }
            } catch (error) {
                // Revert the visual movement if the server rejects the operation.
                if (oldColumn) {
                    if (oldNextSibling && oldNextSibling.parentElement === oldColumn) {
                        oldColumn.insertBefore(card, oldNextSibling);
                    } else {
                        oldColumn.appendChild(card);
                    }
                    showEmptyMessage(columnBody);
                    removeEmptyMessage(oldColumn);
                    updateColumnCounts();
                }

                card.classList.remove('kanban-task-saving');
                window.alert(error.message || 'Erro ao movimentar o cartão.');
            }
        });
    });
});
</script>
@endif

@if(app(\App\Services\Kanban\PermissaoKanbanService::class)->podeVisualizarQuadro(auth()->user(), $quadro))
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Echo) {
        console.warn('Kanban: Laravel Echo não está disponÃvel nesta página.');
        return;
    }

    const quadroId = @json((int) $quadro->id);
    const usuarioAtualId = @json((int) auth()->id());
    const board = document.querySelector('.kanban-board');

    if (!board || !quadroId) return;

    window.Echo.private(`kanban.quadro.${quadroId}`)
        .listen('.kanban.cartao.movimentado', function (event) {
            if (!event || Number(event.quadro_id) !== quadroId) return;

            // O usuário que iniciou o movimento já atualizou sua própria tela.
            if (Number(event.usuario_id) === usuarioAtualId) return;

            const card = board.querySelector(
                `.kanban-task[data-card-id="${Number(event.cartao_id)}"]`
            );
            const destination = board.querySelector(
                `.kanban-column-body[data-column-id="${Number(event.coluna_id)}"]`
            );

            // Se o cartão ainda não existe nesta renderização (ex.: foi criado
            // depois que a página abriu), não inventa HTML parcial; atualiza
            // apenas os cartões que já estÃ£o presentes na tela.
            if (!card || !destination) {
                return;
            }

            const origin = card.closest('.kanban-column-body');
            const targetOrder = Math.max(0, Number(event.ordem) - 1);
            const cards = Array.from(destination.querySelectorAll('.kanban-task'))
                .filter(function (item) { return item !== card; });

            if (targetOrder >= cards.length) {
                destination.appendChild(card);
            } else {
                destination.insertBefore(card, cards[targetOrder]);
            }

            card.dataset.cardOrder = String(event.ordem);

            if (origin && origin !== destination) {
                const hasOriginCards = origin.querySelector('.kanban-task');
                if (!hasOriginCards && !origin.querySelector('.kanban-empty')) {
                    const empty = document.createElement('div');
                    empty.className = 'kanban-empty';
                    empty.textContent = 'Nenhum cartão nesta coluna.';
                    origin.appendChild(empty);
                }
            }

            const emptyDestination = destination.querySelector('.kanban-empty');
            if (emptyDestination) emptyDestination.remove();

            board.querySelectorAll('.kanban-column').forEach(function (column) {
                const body = column.querySelector('.kanban-column-body');
                const badge = column.querySelector('.kanban-column-header .badge');
                if (body && badge) {
                    badge.textContent = body.querySelectorAll('.kanban-task').length;
                }
            });

            window.dispatchEvent(new CustomEvent('kanban:cartao-movimentado', {
                detail: event
            }));
        });
});
</script>
@endif


@if(app(\App\Services\Kanban\PermissaoKanbanService::class)->podeVisualizarQuadro(auth()->user(), $quadro))
<script>
document.addEventListener('DOMContentLoaded', function () {
    if (!window.Echo) {
        console.warn('Kanban: Laravel Echo não está disponível nesta página.');
        return;
    }

    const quadroId = @json((int) $quadro->id);
    const usuarioAtualId = @json((int) auth()->id());
    const podeMovimentar = @json($podeMovimentarCartoes);
    const board = document.querySelector('.kanban-board');

    if (!board || !quadroId) return;

    const showUrlTemplate = @json(route('kanban.cartoes.show', ['cartao' => '__CARTAO__']));

    function atualizarContadores() {
        board.querySelectorAll('.kanban-column').forEach(function (column) {
            const body = column.querySelector('.kanban-column-body');
            const badge = column.querySelector('.kanban-column-header .badge');
            if (body && badge) {
                badge.textContent = body.querySelectorAll('.kanban-task').length;
            }
        });
    }

    function atualizarProgressoChecklist(evento) {
        const cardId = Number(evento.cartao_id);
        const card = board.querySelector(`.kanban-task[data-card-id="${cardId}"]`);
        if (!card) return;

        const dados = evento.dados || {};
        const total = Math.max(0, Number(dados.checklists_total || 0));
        const concluidos = Math.max(0, Number(dados.checklists_concluidos || 0));
        let indicador = card.querySelector('.kanban-task-checklist');

        if (total === 0) {
            if (indicador) indicador.remove();
            return;
        }

        if (!indicador) {
            indicador = document.createElement('div');
            indicador.className = 'kanban-task-checklist';
            indicador.dataset.checklistProgress = String(cardId);
            const label = document.createElement('div');
            label.className = 'kanban-checklist-label';
            const resumo = document.createElement('span');
            const icone = document.createElement('i');
            icone.className = 'fas fa-check-circle text-success mr-1';
            const contador = document.createElement('span');
            contador.className = 'checklist-progress-count';
            resumo.append(icone, contador, document.createTextNode(' tarefas'));
            const percentual = document.createElement('strong');
            percentual.className = 'checklist-progress-percent';
            label.append(resumo, percentual);
            const trilha = document.createElement('div');
            trilha.className = 'kanban-checklist-track';
            const barra = document.createElement('span');
            barra.className = 'checklist-progress-bar';
            trilha.appendChild(barra);
            indicador.append(label, trilha);
            card.appendChild(indicador);
        }

        const percentual = Math.round((concluidos / total) * 100);
        const contador = indicador.querySelector('.checklist-progress-count');
        const textoPercentual = indicador.querySelector('.checklist-progress-percent');
        const barra = indicador.querySelector('.kanban-checklist-track span');
        if (contador) contador.textContent = `${concluidos}/${total}`;
        if (textoPercentual) textoPercentual.textContent = `${percentual}%`;
        if (barra) barra.style.width = `${percentual}%`;
    }

    function atualizarVazio(body) {
        if (!body) return;

        const possuiCartoes = body.querySelector('.kanban-task');
        const mensagem = body.querySelector('.kanban-empty');

        if (!possuiCartoes && !mensagem) {
            const vazio = document.createElement('div');
            vazio.className = 'kanban-empty';
            vazio.textContent = 'Nenhum cartão nesta coluna.';
            body.appendChild(vazio);
        } else if (possuiCartoes && mensagem) {
            mensagem.remove();
        }
    }

    function criarCard(evento) {
        const dados = evento.dados || {};
        const cardId = Number(evento.cartao_id);
        const colunaId = Number(dados.coluna_id);
        const destino = board.querySelector(
            `.kanban-column-body[data-column-id="${colunaId}"]`
        );

        if (!cardId || !destino || board.querySelector(`[data-card-id="${cardId}"]`)) {
            return;
        }

        const card = document.createElement('article');
        card.className = 'kanban-task';
        card.dataset.cardId = String(cardId);
        card.dataset.cardOrder = String(dados.ordem || 1);
        if (podeMovimentar) {
            card.draggable = true;
        }

        const link = document.createElement('a');
        link.className = 'kanban-task-title';
        link.href = showUrlTemplate.replace('__CARTAO__', encodeURIComponent(cardId));
        link.textContent = dados.titulo || `Cartão #${cardId}`;

        const rodape = document.createElement('div');
        rodape.className = 'd-flex justify-content-end align-items-center';

        const identificador = document.createElement('span');
        identificador.className = 'text-muted small';
        identificador.textContent = `#${cardId}`;

        rodape.appendChild(identificador);
        card.append(link, rodape);

        // A ordem enviada pelo backend é baseada em 1.
        const ordem = Math.max(1, Number(dados.ordem || 1));
        const cards = Array.from(destino.querySelectorAll('.kanban-task'));
        if (ordem > cards.length) {
            destino.appendChild(card);
        } else {
            destino.insertBefore(card, cards[ordem - 1]);
        }

        atualizarVazio(destino);
        atualizarContadores();
    }

    function excluirCard(evento) {
        const cardId = Number(evento.cartao_id);
        const card = board.querySelector(`[data-card-id="${cardId}"]`);
        if (!card) return;

        const colunaOrigem = card.closest('.kanban-column-body');
        card.remove();

        atualizarVazio(colunaOrigem);
        atualizarContadores();
    }

    window.Echo.private(`kanban.quadro.${quadroId}`)
        .listen('.kanban.cartao.atualizado', function (evento) {
            if (!evento || Number(evento.quadro_id) !== quadroId) return;

            // A sessão que criou/excluiu o cartão recebe o redirect normal do formulário.
            if (Number(evento.usuario_id) === usuarioAtualId) return;

            if (evento.tipo === 'criado') {
                criarCard(evento);
            }

            if (evento.tipo === 'excluido') {
                excluirCard(evento);
            }

            if (evento.tipo === 'checklist_atualizado') {
                atualizarProgressoChecklist(evento);
            }
        });
});
</script>
@endif

@stop

