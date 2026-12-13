@extends('adminlte::page')

@section('title', 'Setores de Recebimento - Malote')

@section('css')
<style>
    .malote-setores-page { font-size: 12.5px; color: #343a40; }
    .malote-setores-page .page-title { font-size: 24px; font-weight: 600; margin: 0; line-height: 1.25; }
    .malote-setores-page .page-subtitle { color: #64748b; font-size: 12px; margin-top: 4px; }
    .malote-setores-page .card { margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
    .malote-setores-page .card-header { padding: 9px 12px; }
    .malote-setores-page .card-body { padding: 12px; }
    .malote-setores-page label { font-size: 12px; font-weight: 600; margin-bottom: 4px; }
    .malote-setores-page .form-control { font-size: 12.5px; height: calc(1.8rem + 2px); padding: .25rem .5rem; }
    .malote-setores-page .btn { font-size: 12px; padding: .3rem .6rem; }
    .malote-setores-page .table { font-size: 12.5px; margin-bottom: 0; }
    .malote-setores-page .table th { font-size: 12px; font-weight: 600; vertical-align: middle; white-space: nowrap; }
    .malote-setores-page .table td { vertical-align: middle; }
    .malote-setores-page .table thead th { background: #f4f6f9; border-bottom-width: 1px; }
    .malote-setores-page .text-muted { color: #64748b !important; }
    .malote-setores-page .pagination-area { display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; padding: 12px; border-top: 1px solid #dee2e6; }
    .malote-setores-page .pagination { margin: 0; flex-wrap: wrap; }
    .malote-setores-page .pagination .page-link { font-size: 12px; padding: 6px 11px; color: #007bff; border-color: #dee2e6; }
    .malote-setores-page .pagination .page-item.active .page-link { background-color: #007bff; border-color: #007bff; color: #fff; }
    .malote-setores-page .pagination .page-item.disabled .page-link { color: #6c757d; background-color: #fff; }
    .malote-setores-page .pagination-info { font-size: 11px; color: #64748b; }
    .malote-setores-page .autocomplete-wrap { position: relative; }
    .malote-setores-page .autocomplete-results {
        position: absolute; top: 100%; left: 0; right: 0; z-index: 1050;
        max-height: 260px; overflow-y: auto; background: #fff;
        border: 1px solid #ced4da; border-top: 0; border-radius: 0 0 4px 4px;
        box-shadow: 0 4px 8px rgba(0,0,0,.12); display: none;
    }
    .malote-setores-page .autocomplete-item {
        display: block; width: 100%; padding: 8px 10px; border: 0;
        background: #fff; text-align: left; cursor: pointer; color: #343a40;
    }
    .malote-setores-page .autocomplete-item:hover,
    .malote-setores-page .autocomplete-item:focus { background: #f1f5f9; outline: 0; }
    .malote-setores-page .autocomplete-empty { padding: 9px 10px; color: #64748b; }
    @media (max-width: 767.98px) {
        .malote-setores-page .page-title { font-size: 21px; }
        .malote-setores-page .table th { white-space: normal; }
        .malote-setores-page .pagination-area { flex-direction: column; align-items: center; }
    }
</style>
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="page-title">Setores de Recebimento</h1>
            <p class="page-subtitle mb-0">Gerencie o e-mail institucional, os usuários responsáveis e os profissionais com acesso geral à CTA.</p>
        </div>
        <a href="{{ route('malote-setores.create') }}" class="btn btn-primary mt-2">
            <i class="fas fa-plus mr-1"></i> Novo Setor
        </a>
    </div>
@stop

@section('content')
<div class="malote-setores-page">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <div class="card card-outline card-info">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-globe mr-1"></i> Acesso geral CTA</h3>
        </div>
        <div class="card-body">
            <p class="text-muted mb-3">
                Conceda acesso aos profissionais que precisam visualizar todos os setores CTA e a aba Encaminhamentos e Pendente de envio.
                Não é necessário vincular esses profissionais a um setor.
            </p>

            <form method="POST" action="{{ route('malote-setores.acesso-geral.store') }}" class="row align-items-end mb-3" id="form-acesso-geral">
                @csrf
                <input type="hidden" name="usuario_id" id="usuario_id_acesso_geral" value="">

                <div class="col-md-8 form-group mb-md-0">
                    <label for="busca_profissional_acesso_geral">Profissional</label>
                    <div class="autocomplete-wrap">
                        <input
                            type="text"
                            id="busca_profissional_acesso_geral"
                            class="form-control"
                            placeholder="Digite o nome ou CPF do profissional"
                            autocomplete="off"
                            aria-autocomplete="list"
                            aria-controls="resultado_profissionais_acesso_geral"
                            required
                        >
                        <div id="resultado_profissionais_acesso_geral" class="autocomplete-results" role="listbox"></div>
                    </div>
                    <small class="form-text text-muted" id="ajuda_profissional_acesso_geral">
                        Digite pelo menos 2 caracteres para pesquisar.
                    </small>
                </div>
                <div class="col-md-4 mt-2 mt-md-0">
                    <button type="submit" class="btn btn-info" id="btn-conceder-acesso-geral" disabled>
                        <i class="fas fa-unlock-alt mr-1"></i> Conceder acesso geral
                    </button>
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-sm">
                    <thead>
                        <tr>
                            <th>Profissional com acesso geral</th>
                            <th>Login</th>
                            <th class="text-center" style="width: 150px;">Ação</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($acessosGerais as $acesso)
                            <tr>
                                <td>{{ $acesso->usuario->nome ?? 'Usuário indisponível' }}</td>
                                <td>{{ $acesso->usuario->login ?? '—' }}</td>
                                <td class="text-center">
                                    <form method="POST" action="{{ route('malote-setores.acesso-geral.destroy', $acesso->id) }}" onsubmit="return confirm('Confirma retirar o acesso geral CTA deste profissional? Os vínculos com setores serão preservados.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="fas fa-lock mr-1"></i> Retirar acesso
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">Nenhum profissional possui acesso geral CTA.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="card card-outline card-primary">
        <div class="card-body">
            <form method="GET" action="{{ route('malote-setores.index') }}" class="row align-items-end">
                <div class="col-md-6 form-group mb-md-0">
                    <label for="busca">Pesquisar setor ou e-mail</label>
                    <input type="text" name="busca" id="busca" class="form-control" value="{{ $busca }}" placeholder="Nome do setor ou e-mail institucional">
                </div>
                <div class="col-md-3 form-group mb-md-0">
                    <label for="status">Situação</label>
                    <select name="status" id="status" class="form-control">
                        <option value="todos" @selected($status === 'todos')>Todos</option>
                        <option value="ativos" @selected($status === 'ativos')>Ativos</option>
                        <option value="inativos" @selected($status === 'inativos')>Inativos</option>
                    </select>
                </div>
                <div class="col-md-3 mt-3 mt-md-0">
                    <button class="btn btn-primary" type="submit"><i class="fas fa-search mr-1"></i> Pesquisar</button>
                    <a href="{{ route('malote-setores.index') }}" class="btn btn-secondary">Limpar</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body table-responsive p-0">
            <table class="table table-bordered table-hover table-sm">
                <thead class="thead-light">
                    <tr>
                        <th style="width: 22%">Setor</th>
                        <th style="width: 22%">E-mail institucional</th>
                        <th>Usuários vinculados / e-mails cadastrados</th>
                        <th class="text-center" style="width: 9%">Situação</th>
                        <th class="text-center" style="width: 15%">Ações</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($setores as $setor)
                        <tr>
                            <td>
                                <strong>{{ $setor->nome }}</strong>
                                @if($setor->descricao)
                                    <div class="small text-muted">{{ $setor->descricao }}</div>
                                @endif
                            </td>
                            <td>{{ $setor->email ?: 'Não informado' }}</td>
                            <td>
                                @forelse($setor->usuarios as $usuario)
                                    <div class="mb-1">
                                        <strong>{{ $usuario->nome }}</strong>
                                        <div class="small text-muted">
                                            {{ collect([$usuario->email, $usuario->email_copia])->filter()->unique()->implode('; ') ?: 'Sem e-mail cadastrado' }}
                                        </div>
                                    </div>
                                @empty
                                    <span class="text-muted">Nenhum usuário vinculado</span>
                                @endforelse
                            </td>
                            <td class="text-center align-middle">
                                @if($setor->ativo)
                                    <span class="badge badge-success">Ativo</span>
                                @else
                                    <span class="badge badge-secondary">Inativo</span>
                                @endif
                            </td>
                            <td class="text-center align-middle">
                                <a href="{{ route('malote-setores.edit', $setor->id) }}" class="btn btn-sm btn-info mb-1" title="Editar">
                                    <i class="fas fa-edit"></i> Editar
                                </a>
                                <form method="POST" action="{{ route('malote-setores.toggle', $setor->id) }}" class="d-inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn btn-sm {{ $setor->ativo ? 'btn-warning' : 'btn-success' }} mb-1"
                                        onclick="return confirm('Deseja {{ $setor->ativo ? 'inativar' : 'reativar' }} este setor?')">
                                        <i class="fas {{ $setor->ativo ? 'fa-ban' : 'fa-check' }}"></i>
                                        {{ $setor->ativo ? 'Inativar' : 'Reativar' }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">Nenhum setor encontrado.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($setores->hasPages())
            <div class="pagination-area">
                <div class="pagination-info">
                    Exibindo {{ $setores->firstItem() ?? 0 }}
                    até {{ $setores->lastItem() ?? 0 }}
                    de {{ $setores->total() }} registros
                </div>
                <div>
                    {{ $setores->withQueryString()->onEachSide(1)->links('pagination::bootstrap-4') }}
                </div>
            </div>
        @endif
    </div>
</div>
@stop

@section('js')
<script>
$(function () {
    const campo = $('#busca_profissional_acesso_geral');
    const campoId = $('#usuario_id_acesso_geral');
    const resultados = $('#resultado_profissionais_acesso_geral');
    const botao = $('#btn-conceder-acesso-geral');
    const ajuda = $('#ajuda_profissional_acesso_geral');
    const urlBusca = @json(route('malote-setores.usuarios.buscar'));
    let temporizador = null;
    let requisicao = null;

    function fecharResultados() {
        resultados.hide().empty();
    }

    function limparSelecao() {
        campoId.val('');
        botao.prop('disabled', true);
    }

    function exibirMensagem(mensagem) {
        resultados.html(
            $('<div>', { class: 'autocomplete-empty', text: mensagem })
        ).show();
    }

    function selecionarUsuario(usuario) {
        campo.val(usuario.nome + (usuario.cpf ? ' — CPF: ' + usuario.cpf : ''));
        campoId.val(usuario.id);
        botao.prop('disabled', false);
        ajuda.text('Profissional selecionado.');
        fecharResultados();
    }

    campo.on('input', function () {
        const termo = campo.val().trim();

        limparSelecao();
        ajuda.text('Digite pelo menos 2 caracteres para pesquisar.');
        clearTimeout(temporizador);

        if (requisicao && requisicao.readyState !== 4) {
            requisicao.abort();
        }

        if (termo.length < 2) {
            fecharResultados();
            return;
        }

        temporizador = setTimeout(function () {
            exibirMensagem('Pesquisando...');

            requisicao = $.ajax({
                url: urlBusca,
                method: 'GET',
                data: { q: termo },
                dataType: 'json'
            }).done(function (usuarios) {
                resultados.empty();

                if (!usuarios.length) {
                    exibirMensagem('Nenhum profissional encontrado ou todos já possuem acesso geral.');
                    return;
                }

                usuarios.forEach(function (usuario) {
                    const textoCpf = usuario.cpf ? 'CPF: ' + usuario.cpf : 'CPF não cadastrado';
                    const item = $('<button>', {
                        type: 'button',
                        class: 'autocomplete-item',
                        role: 'option'
                    });

                    item.append($('<strong>', { text: usuario.nome }));
                    item.append($('<div>', {
                        class: 'small text-muted',
                        text: textoCpf
                    }));

                    item.on('click', function () {
                        selecionarUsuario(usuario);
                    });

                    resultados.append(item);
                });

                resultados.show();
            }).fail(function (xhr, status) {
                if (status !== 'abort') {
                    exibirMensagem('Não foi possível realizar a pesquisa. Tente novamente.');
                }
            });
        }, 300);
    });

    $('#form-acesso-geral').on('submit', function (event) {
        if (!campoId.val()) {
            event.preventDefault();
            campo.trigger('focus');
            ajuda.text('Selecione um profissional na lista de resultados.');
        }
    });

    $(document).on('click', function (event) {
        if (!$(event.target).closest('.autocomplete-wrap').length) {
            fecharResultados();
        }
    });

    campo.on('keydown', function (event) {
        if (event.key === 'Escape') {
            fecharResultados();
        }
    });
});
</script>
@stop
