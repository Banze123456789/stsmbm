@extends('adminlte::page')

@section('title', $cartao->titulo . ' | Kanban')


    @php
        $permissaoKanban = app(\App\Services\Kanban\PermissaoKanbanService::class);
        $gerenciaQuadroIndividual = $permissaoKanban->podeGerenciarQuadro(
            auth()->user(),
            $cartao->quadro
        );
        $podeEditarCartao = $gerenciaQuadroIndividual
            || $permissaoKanban->podeExecutar(auth()->user(), 'editar_cartao');
        $podeExcluirCartao = $gerenciaQuadroIndividual
            || $permissaoKanban->podeExecutar(auth()->user(), 'excluir_cartao');
    @endphp

@section('content_header')
    <div class="kanban-detail-header d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="fas fa-clipboard-check text-primary mr-2"></i>{{ $cartao->titulo }}</h1>
            <small class="text-muted">
                Quadro: <a href="{{ route('kanban.quadros.show', $cartao->quadro) }}">{{ $cartao->quadro->nome }}</a>
                <span class="mx-1">/</span>
                Coluna: {{ $cartao->coluna->nome ?? 'Não definida' }}
            </small>
        </div>
        <div class="mt-2">
            <a href="{{ route('kanban.quadros.show', $cartao->quadro) }}" class="btn btn-default btn-sm">
                <i class="fas fa-arrow-left mr-1"></i> Voltar ao quadro
            </a>
            <a href="{{ route('kanban.cartoes.historico', $cartao) }}" class="btn btn-outline-secondary btn-sm">
                <i class="fas fa-history mr-1"></i> Histórico
            </a>
            @if($podeExcluirCartao)
                <form method="POST"
                    action="{{ route('kanban.cartoes.destroy', $cartao) }}"
                    class="d-inline"
                    onsubmit="return confirm('Tem certeza de que deseja excluir este cartão? Ele será enviado para a lixeira.');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="fas fa-trash-alt mr-1"></i> Excluir cartão
                    </button>
                </form>
            @endif
        </div>
    </div>
@stop

@section('content')
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span>&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <strong>Verifique os dados informados:</strong>
            <ul class="mb-0 mt-1">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span>&times;</span></button>
        </div>
    @endif

    <div class="row kanban-card-detail">
        <div class="col-lg-8">
            <div class="kanban-detail-tabs mb-3">
                <ul class="nav nav-tabs" id="kanbanCartaoTabs" role="tablist">
                    <li class="nav-item">
                        <a class="nav-link active" id="aba-dados-tab" data-toggle="tab" href="#aba-dados" role="tab" aria-controls="aba-dados" aria-selected="true">
                            <i class="fas fa-clipboard-list mr-1"></i> Dados do cartão
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="aba-editar-tab" data-toggle="tab" href="#aba-editar" role="tab" aria-controls="aba-editar" aria-selected="false">
                            <i class="fas fa-edit mr-1"></i> Editar cartão
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="aba-checklists-tab" data-toggle="tab" href="#aba-checklists" role="tab" aria-controls="aba-checklists" aria-selected="false">
                            <i class="fas fa-tasks mr-1"></i> Checklists
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" id="aba-comentarios-tab" data-toggle="tab" href="#aba-comentarios" role="tab" aria-controls="aba-comentarios" aria-selected="false">
                            <i class="fas fa-comments mr-1"></i> Comentários
                        </a>
                    </li>
                </ul>
                <div class="tab-content kanban-tab-content">
                    <div class="tab-pane fade show active" id="aba-dados" role="tabpanel" aria-labelledby="aba-dados-tab">
            <div class="card card-outline card-primary kanban-detail-card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-align-left mr-1"></i> Dados do cartão</h3>
                    <div class="card-tools">
                        <span class="badge @if($cartao->prioridade === 'urgente') badge-danger @elseif($cartao->prioridade === 'alta') badge-warning @elseif($cartao->prioridade === 'baixa') badge-secondary @else badge-info @endif">
                            Prioridade {{ ucfirst($cartao->prioridade) }}
                        </span>
                    </div>
                </div>
                <div class="card-body">
                    <p class="mb-3">{{ $cartao->descricao ?: 'Nenhuma descrição informada.' }}</p>
                    <div class="row small text-muted">
                        <div class="col-md-4 mb-2">
                            <strong>Criado por</strong><br>
                            {{ $cartao->criador->nome ?? $cartao->criador->login ?? 'Não identificado' }}
                        </div>
                        <div class="col-md-4 mb-2">
                            <strong>Data de início</strong><br>
                            {{ $cartao->data_inicio ? \Illuminate\Support\Carbon::parse($cartao->data_inicio)->format('d/m/Y') : 'Não definida' }}
                        </div>
                        <div class="col-md-4 mb-2">
                            <strong>Vencimento</strong><br>
                            {{ $cartao->data_vencimento ? \Illuminate\Support\Carbon::parse($cartao->data_vencimento)->format('d/m/Y') : 'Não definido' }}
                        </div>
                    </div>
                </div>
            </div>

                    </div>
                    <div class="tab-pane fade" id="aba-editar" role="tabpanel" aria-labelledby="aba-editar-tab">
            @if($podeEditarCartao)
                <div class="card card-outline card-secondary kanban-detail-card">
                    <div class="card-header"><h3 class="card-title"><i class="fas fa-edit mr-1"></i> Editar cartão</h3></div>
                    <form method="POST" action="{{ route('kanban.cartoes.update', $cartao) }}">
                        @csrf
                        @method('PATCH')
                        <div class="card-body">
                            <div class="form-group">
                                <label for="titulo">Título</label>
                                <input type="text" name="titulo" id="titulo" class="form-control" maxlength="200" required value="{{ old('titulo', $cartao->titulo) }}">
                            </div>
                            <div class="form-group">
                                <label for="descricao">Descrição</label>
                                <textarea name="descricao" id="descricao" class="form-control" rows="3">{{ old('descricao', $cartao->descricao) }}</textarea>
                            </div>
                            <div class="form-row">
                                <div class="form-group col-md-4">
                                    <label for="prioridade">Prioridade</label>
                                    <select name="prioridade" id="prioridade" class="form-control" required>
                                        @foreach(['baixa' => 'Baixa', 'media' => 'Média', 'alta' => 'Alta', 'urgente' => 'Urgente'] as $valor => $rotulo)
                                            <option value="{{ $valor }}" @selected(old('prioridade', $cartao->prioridade) === $valor)>{{ $rotulo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="status">Status</label>
                                    <select name="status" id="status" class="form-control" required>
                                        @foreach(['aberto' => 'Aberto', 'em_andamento' => 'Em andamento', 'bloqueado' => 'Bloqueado', 'concluido' => 'Concluído'] as $valor => $rotulo)
                                            <option value="{{ $valor }}" @selected(old('status', $cartao->status) === $valor)>{{ $rotulo }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="data_inicio">Início</label>
                                    <input type="date" name="data_inicio" id="data_inicio" class="form-control" value="{{ old('data_inicio', $cartao->data_inicio ? \Illuminate\Support\Carbon::parse($cartao->data_inicio)->format('Y-m-d') : '') }}">
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="data_vencimento">Vencimento</label>
                                    <input type="date" name="data_vencimento" id="data_vencimento" class="form-control" value="{{ old('data_vencimento', $cartao->data_vencimento ? \Illuminate\Support\Carbon::parse($cartao->data_vencimento)->format('Y-m-d') : '') }}">
                                </div>
                            </div>
                        </div>
                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-primary"><i class="fas fa-save mr-1"></i> Salvar alterações</button>
                        </div>
                    </form>
                </div>
            @endif

                    </div>
                    <div class="tab-pane fade" id="aba-checklists" role="tabpanel" aria-labelledby="aba-checklists-tab">
            <div class="card card-outline card-info kanban-detail-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-tasks mr-1"></i> Checklists</h3></div>
                <div class="card-body">
                    @if($podeEditarCartao)
                        <form method="POST" action="{{ route('kanban.checklists.store', $cartao) }}" class="form-inline mb-3">
                            @csrf
                            <input type="text" name="titulo" class="form-control mr-2 flex-grow-1" maxlength="150" placeholder="Título do novo checklist" required>
                            <button class="btn btn-primary" type="submit"><i class="fas fa-plus mr-1"></i> Criar checklist</button>
                        </form>
                        <hr>
                    @endif

                    @forelse($cartao->checklists as $checklist)
                        <div class="checklist-block mb-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>{{ $checklist->titulo }}</strong>
                                @if($podeEditarCartao)
                                    <form method="POST" action="{{ route('kanban.checklists.destroy', $checklist) }}" onsubmit="return confirm('Remover este checklist e seus itens?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-xs btn-outline-danger" type="submit"><i class="fas fa-trash"></i></button>
                                    </form>
                                @endif
                            </div>
                            @if($podeEditarCartao)
                                <form method="POST" action="{{ route('kanban.checklists.itens.store', $checklist) }}" class="form-inline mb-2">
                                    @csrf
                                    <input type="text" name="descricao" class="form-control form-control-sm flex-grow-1 mr-2" maxlength="500" placeholder="Novo item do checklist" required>
                                    <button class="btn btn-sm btn-outline-primary" type="submit">Adicionar item</button>
                                </form>
                            @endif
                            @foreach($checklist->itens->sortByDesc('id') as $item)
                                <div class="d-flex align-items-center border-bottom py-2">
                                    @if($podeEditarCartao)
                                        <form method="POST" action="{{ route('kanban.checklists.itens.update', $item) }}" class="mr-2">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="concluido" value="0">
                                            <input type="checkbox" name="concluido" value="1" onchange="sessionStorage.setItem('kanban-cartao-aba-ativa', '#aba-checklists'); this.form.submit()" @checked($item->concluido)>
                                        </form>
                                    @else
                                        <span class="mr-2">{!! $item->concluido ? '<i class="fas fa-check-square text-success"></i>' : '<i class="far fa-square text-muted"></i>' !!}</span>
                                    @endif
                                    <span class="flex-grow-1 {{ $item->concluido ? 'text-muted text-decoration-line-through' : '' }}">{{ $item->descricao }}</span>
                                    @if($podeEditarCartao)
                                        <form method="POST" action="{{ route('kanban.checklists.itens.destroy', $item) }}" onsubmit="return confirm('Remover este item?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn-xs btn-link text-danger" type="submit" title="Remover item"><i class="fas fa-times"></i></button>
                                        </form>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    @empty
                        <p class="text-muted mb-3">Nenhum checklist cadastrado.</p>
                    @endforelse

                </div>
            </div>

                    </div>
                    <div class="tab-pane fade" id="aba-comentarios" role="tabpanel" aria-labelledby="aba-comentarios-tab">
            <div class="card card-outline card-primary kanban-detail-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-comments mr-1"></i> Comentários</h3></div>
                <div class="card-body">
                    @forelse($cartao->comentarios as $comentario)
                        <div class="comment-entry border-bottom pb-3 mb-3">
                            <div class="d-flex justify-content-between">
                                <strong>{{ $comentario->usuario->nome ?? $comentario->usuario->login ?? 'Usuário' }}</strong>
                                <small class="text-muted">{{ $comentario->created_at?->format('d/m/Y H:i') }}</small>
                            </div>
                            <p class="mb-2 mt-2">{!! nl2br(e($comentario->comentario)) !!}</p>
                            @if((int)$comentario->usuario_id === (int)auth()->id() || $podeEditarCartao)
                                <form method="POST" action="{{ route('kanban.comentarios.update', $comentario) }}" class="mb-2">
                                    @csrf
                                    @method('PATCH')
                                    <textarea name="comentario" class="form-control form-control-sm mb-2" rows="2" maxlength="10000" required>{{ $comentario->comentario }}</textarea>
                                    <button class="btn btn-xs btn-outline-primary" type="submit">Atualizar comentário</button>
                                </form>
                                <form method="POST" action="{{ route('kanban.comentarios.destroy', $comentario) }}" onsubmit="return confirm('Remover este comentário?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-outline-danger" type="submit">Remover</button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">Nenhum comentário até o momento.</p>
                    @endforelse

                    <form method="POST" action="{{ route('kanban.comentarios.store', $cartao) }}">
                        @csrf
                        <div class="form-group">
                            <label for="novo_comentario">Adicionar comentário</label>
                            <textarea name="comentario" id="novo_comentario" class="form-control" rows="3" maxlength="10000" required placeholder="Escreva um comentário..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary"><i class="fas fa-paper-plane mr-1"></i> Enviar comentário</button>
                    </form>
                </div>
            </div>
        </div>

                    </div>
                </div>
            </div>

        <div class="col-lg-4">
            <div class="card card-outline card-secondary kanban-detail-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-users mr-1"></i> Responsáveis</h3></div>
                <div class="card-body">
                    @forelse($cartao->responsaveis as $responsavel)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <span>{{ $responsavel->nome ?? $responsavel->login ?? ('Usuário '.$responsavel->id) }}</span>
                            @if($podeEditarCartao)
                                <form method="POST" action="{{ route('kanban.cartoes.responsaveis.remover', [$cartao, $responsavel->id]) }}" onsubmit="return confirm('Remover este responsável?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-outline-danger" type="submit"><i class="fas fa-times"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted mb-0">Nenhum responsável atribuído.</p>
                    @endforelse
                    @if($podeEditarCartao)
                        <form method="POST" action="{{ route('kanban.cartoes.responsaveis.sincronizar', $cartao) }}" class="mt-3">
                            @csrf
                            @method('PUT')
                            <div class="form-group mb-2">
                                <label for="busca-responsaveis" class="font-weight-bold text-primary">
                                    <i class="fas fa-search mr-1"></i> Pesquisar profissional para adicionar
                                </label>
                                <div class="input-group input-group-lg mb-2">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-primary text-white">
                                            <i class="fas fa-search"></i>
                                        </span>
                                    </div>
                                    <input
                                        type="search"
                                        id="busca-responsaveis"
                                        class="form-control border-primary"
                                        placeholder="Digite o nome ou CPF do profissional..."
                                        autocomplete="off"
                                        aria-describedby="ajuda-busca-responsaveis"
                                    >
                                </div>
                                <small id="ajuda-busca-responsaveis" class="form-text text-muted mb-3">
                                    Pesquise pelo nome completo ou CPF, com ou sem pontuação.
                                </small>

                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <small class="text-muted">Marque os profissionais que devem ficar responsáveis por este cartão.</small>
                                    <small class="text-muted"><span id="total-responsaveis-selecionados">0</span> selecionado(s)</small>
                                </div>

                                <div id="lista-responsaveis"
                                     class="border rounded"
                                     style="max-height: 230px; overflow-y: auto; background: #fff;">
                                    @foreach($profissionais as $profissional)
                                        @php
                                            $nomeProfissional = $profissional->nome ?? $profissional->login ?? ('Usuário '.$profissional->id);
                                        @endphp
                                        <label class="d-flex align-items-center mb-0 px-2 py-2 border-bottom responsavel-opcao"
                                               data-busca="{{ mb_strtolower($nomeProfissional.' '.($profissional->login ?? ''), 'UTF-8') }}"
                                               data-cpf="{{ preg_replace('/\\D/', '', $profissional->cpf ?? $profissional->login ?? '') }}"
                                               style="cursor: pointer; font-weight: normal;">
                                            <input
                                                type="checkbox"
                                                name="responsaveis[]"
                                                value="{{ $profissional->id }}"
                                                class="mr-2 responsavel-checkbox"
                                                @checked($cartao->responsaveis->contains('id', $profissional->id))
                                            >
                                            <span class="flex-grow-1">
                                                {{ $nomeProfissional }}
                                                @if(!empty($profissional->login))
                                                    <small class="text-muted d-block">{{ $profissional->login }}</small>
                                                @endif
                                            </span>
                                        </label>
                                    @endforeach
                                    <div id="responsaveis-sem-resultado" class="text-muted text-center small p-3" style="display:none;">
                                        Nenhum profissional encontrado.
                                    </div>
                                </div>
                                <small class="form-text text-muted">Os responsáveis atuais já aparecem marcados. Ao salvar, a seleção acima substituirá a lista atual.</small>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary">
                                <i class="fas fa-save mr-1"></i> Salvar responsáveis
                            </button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card card-outline card-secondary kanban-detail-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-paperclip mr-1"></i> Anexos</h3></div>
                <div class="card-body">
                    @forelse($cartao->anexos as $anexo)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <a href="{{ route('kanban.anexos.download', $anexo) }}" target="_blank">
                                <i class="far fa-file mr-1"></i>{{ $anexo->nome_original }}
                            </a>
                            @if($podeEditarCartao)
                                <form method="POST" action="{{ route('kanban.anexos.destroy', $anexo) }}" onsubmit="return confirm('Remover este anexo?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-xs btn-outline-danger" type="submit"><i class="fas fa-trash"></i></button>
                                </form>
                            @endif
                        </div>
                    @empty
                        <p class="text-muted">Nenhum anexo enviado.</p>
                    @endforelse

                    @if($podeEditarCartao)
                        <form method="POST" action="{{ route('kanban.anexos.store', $cartao) }}" enctype="multipart/form-data" class="mt-3">
                            @csrf
                            <div class="form-group">
                                <label for="arquivo">Enviar arquivo (máximo 20 MB)</label>
                                <input type="file" name="arquivo" id="arquivo" class="form-control-file" required>
                            </div>
                            <button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-upload mr-1"></i> Enviar anexo</button>
                        </form>
                    @endif
                </div>
            </div>

            <div class="card card-outline card-light kanban-detail-card">
                <div class="card-header"><h3 class="card-title"><i class="fas fa-info-circle mr-1"></i> Informações</h3></div>
                <div class="card-body small">
                    <p><strong>ID:</strong> #{{ $cartao->id }}</p>
                    <p><strong>Status:</strong> {{ ucfirst(str_replace('_', ' ', $cartao->status)) }}</p>
                    <p><strong>Criado em:</strong> {{ $cartao->created_at?->format('d/m/Y H:i') }}</p>
                    @if($cartao->concluido_em)
                        <p class="mb-0"><strong>Concluído em:</strong> {{ \Illuminate\Support\Carbon::parse($cartao->concluido_em)->format('d/m/Y H:i') }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>



<style>
    .kanban-detail-tabs .nav-tabs {
        border-bottom: 1px solid #dce4ed;
        flex-wrap: wrap;
        gap: 4px;
    }

    .kanban-detail-tabs .nav-tabs .nav-link {
        color: #64748b;
        border: 1px solid transparent;
        border-radius: 7px 7px 0 0;
        padding: 11px 15px;
        font-size: .88rem;
        font-weight: 600;
        transition: all .15s ease;
    }

    .kanban-detail-tabs .nav-tabs .nav-link:hover {
        color: #2878c7;
        background: #f4f8fc;
        border-color: #edf0f4 #edf0f4 #dce4ed;
    }

    .kanban-detail-tabs .nav-tabs .nav-link.active {
        color: #2878c7;
        background: #fff;
        border-color: #dce4ed #dce4ed #fff;
        box-shadow: inset 0 3px 0 #2878c7;
    }

    .kanban-tab-content {
        padding-top: 16px;
    }

    .kanban-tab-content > .tab-pane > .kanban-detail-card:last-child {
        margin-bottom: 0;
    }

    /* Identidade visual SIS20 - escopo exclusivo da tela de detalhes do cartão */
    .kanban-detail-header {
        padding: 4px 2px 16px;
        margin-bottom: 6px;
        border-bottom: 1px solid #e5eaf0;
    }

    .kanban-detail-header h1 {
        color: #243447;
        font-size: 1.45rem;
        font-weight: 700;
        letter-spacing: -.02em;
    }

    .kanban-detail-header small {
        color: #718096 !important;
        font-size: .82rem;
    }

    .kanban-detail-header .btn {
        border-radius: 6px;
        font-weight: 600;
        padding: .42rem .72rem;
        margin-left: 3px;
        box-shadow: none;
    }

    .kanban-card-detail {
        margin-left: -8px;
        margin-right: -8px;
    }

    .kanban-card-detail > [class*="col-"] {
        padding-left: 8px;
        padding-right: 8px;
    }

    .kanban-detail-card {
        border: 1px solid #e3e9f0 !important;
        border-top-width: 3px !important;
        border-radius: 9px;
        box-shadow: 0 2px 8px rgba(31, 45, 61, .055);
        margin-bottom: 16px;
        overflow: hidden;
    }

    .kanban-detail-card .card-header {
        min-height: 46px;
        display: flex;
        align-items: center;
        background: #fff;
        border-bottom: 1px solid #edf0f4;
        padding: 11px 15px;
    }

    .kanban-detail-card .card-title {
        color: #344256;
        font-size: .92rem;
        font-weight: 700;
        margin: 0;
    }

    .kanban-detail-card .card-title i {
        color: #2878c7;
        margin-right: 5px;
    }

    .kanban-detail-card .card-body {
        padding: 15px;
    }

    .kanban-detail-card .card-footer {
        background: #f8fafc;
        border-top: 1px solid #edf0f4;
        padding: 11px 15px;
    }

    .kanban-detail-card .form-control {
        border-color: #d8e0e9;
        border-radius: 6px;
        min-height: 37px;
        box-shadow: none;
    }

    .kanban-detail-card .form-control:focus {
        border-color: #3c8dbc;
        box-shadow: 0 0 0 .15rem rgba(60, 141, 188, .12);
    }

    .kanban-detail-card label {
        color: #435166;
        font-size: .82rem;
        font-weight: 600;
        margin-bottom: 6px;
    }

    .kanban-detail-card .btn {
        border-radius: 6px;
        font-weight: 600;
    }

    .kanban-detail-card .text-muted {
        color: #788596 !important;
    }

    .kanban-detail-card .checklist-block {
        padding: 11px 12px;
        border: 1px solid #edf0f4;
        border-radius: 7px;
        background: #fbfcfe;
    }

    .kanban-detail-card .comment-entry {
        border-color: #edf0f4 !important;
        padding: 10px 0;
    }

    #lista-responsaveis {
        border-color: #dce4ed !important;
        border-radius: 7px !important;
        background: #fbfcfe !important;
    }

    #lista-responsaveis .responsavel-opcao {
        min-height: 43px;
        transition: background-color .15s ease;
    }

    #lista-responsaveis .responsavel-opcao:hover {
        background: #eef6fd;
    }

    #busca-responsaveis {
        min-height: 43px;
        font-size: .92rem;
    }

    .kanban-detail-card .badge {
        padding: 6px 9px;
        border-radius: 20px;
        font-size: .72rem;
    }

    @media (max-width: 767.98px) {
        .kanban-detail-header {
            align-items: flex-start !important;
        }

        .kanban-detail-header h1 {
            font-size: 1.2rem;
        }

        .kanban-detail-header .mt-2 {
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }

        .kanban-detail-header .btn {
            margin-left: 0;
        }

        .kanban-detail-card .card-body {
            padding: 12px;
        }
    }
</style>

<script>
(function () {
    const campoBusca = document.getElementById('busca-responsaveis');
    const lista = document.getElementById('lista-responsaveis');

    if (!campoBusca || !lista) return;

    const opcoes = Array.from(lista.querySelectorAll('.responsavel-opcao'));
    const contador = document.getElementById('total-responsaveis-selecionados');
    const semResultado = document.getElementById('responsaveis-sem-resultado');

    function normalizarTexto(valor) {
        return String(valor || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLocaleLowerCase('pt-BR')
            .trim();
    }

    function atualizarFiltro() {
        const digitado = campoBusca.value || '';
        const termoTexto = normalizarTexto(digitado);
        const termoNumerico = digitado.replace(/[^0-9]/g, '');
        let visiveis = 0;
        let selecionados = 0;

        opcoes.forEach(function (opcao) {
            const nomeLogin = normalizarTexto(opcao.getAttribute('data-busca'));
            const cpf = (opcao.getAttribute('data-cpf') || '').replace(/[^0-9]/g, '');

            const correspondeNome = termoTexto === '' || nomeLogin.includes(termoTexto);
            const correspondeCpf = termoNumerico.length > 0 && cpf.includes(termoNumerico);
            const mostrar = correspondeNome || correspondeCpf;

            // Usa estilo inline para prevalecer sobre classes Bootstrap como d-flex.
            opcao.style.setProperty('display', mostrar ? 'flex' : 'none', 'important');

            if (mostrar) visiveis++;

            const checkbox = opcao.querySelector('.responsavel-checkbox');
            if (checkbox && checkbox.checked) selecionados++;
        });

        if (contador) contador.textContent = selecionados;
        if (semResultado) {
            semResultado.style.setProperty('display', visiveis === 0 ? 'block' : 'none', 'important');
        }
    }

    campoBusca.addEventListener('input', atualizarFiltro);
    campoBusca.addEventListener('search', atualizarFiltro);
    lista.addEventListener('change', function (evento) {
        if (evento.target.matches('.responsavel-checkbox')) atualizarFiltro();
    });

    atualizarFiltro();
})();
</script>


<script>
(function () {
    const chaveAbaKanban = 'kanban-cartao-aba-ativa';   

    function restaurarAbaChecklist() {
        const abaSalva = sessionStorage.getItem(chaveAbaKanban);

        if (abaSalva === '#aba-checklists') {
            const linkAba = document.querySelector('[href="#aba-checklists"]');

            if (linkAba && window.jQuery && typeof jQuery.fn.tab === 'function') {
                jQuery(linkAba).tab('show');
            }
        }

        sessionStorage.removeItem(chaveAbaKanban);
    }

    document.addEventListener('DOMContentLoaded', function () {
        restaurarAbaChecklist();

        const linkChecklist = document.querySelector('[href="#aba-checklists"]');
        if (linkChecklist) {
            linkChecklist.addEventListener('shown.bs.tab', function () {
                sessionStorage.setItem(chaveAbaKanban, '#aba-checklists');
            });
        }

        const painelChecklists = document.getElementById('aba-checklists');
        if (!painelChecklists) return;

        painelChecklists.addEventListener('submit', function (evento) {
            if (evento.target && evento.target.tagName === 'FORM') {
                sessionStorage.setItem(chaveAbaKanban, '#aba-checklists');
            }   
        });       
    });
})();
</script>

@stop 