@extends('adminlte::page')

@section('title', 'Categorias e Tipos de Itens')

@section('content_header')
    <div class="d-flex flex-wrap justify-content-between align-items-center">
        <div>
            <h1 class="mb-1"><i class="fas fa-layer-group text-primary mr-2"></i>Categorias e Tipos de Itens</h1>
            <p class="text-muted mb-0">Gerencie em uma única tela as categorias e os tipos utilizados nos Malotes e Protocolos.</p>
        </div>
        <ol class="breadcrumb float-sm-right mb-0 bg-transparent">
            <li class="breadcrumb-item"><a href="{{ route('malote.central.index') }}">Malote</a></li>
            <li class="breadcrumb-item active">Categorias e Tipos de Itens</li>
        </ol>
    </div>
@stop

@section('content')
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show"><i class="fas fa-check-circle mr-1"></i>{{ session('success') }}<button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button></div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <strong>Não foi possível salvar:</strong>
            <ul class="mb-0 mt-1">@foreach ($errors->all() as $erro)<li>{{ $erro }}</li>@endforeach</ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Fechar"><span aria-hidden="true">&times;</span></button>
        </div>
    @endif

    <div class="row">
        <div class="col-12 col-xl-4">
            <div class="card card-primary card-outline h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-folder-open mr-1"></i> Categorias de Itens</h3>
                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalCategoria" onclick="limparCategoria()"><i class="fas fa-plus mr-1"></i> Nova Categoria</button>
                </div>
                <div class="card-body p-2">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered mb-0">
                            <thead class="thead-light"><tr><th style="width:45px">#</th><th>Categoria</th><th style="width:85px">Status</th><th style="width:90px" class="text-center">Ações</th></tr></thead>
                            <tbody>
                                @forelse ($categorias as $categoria)
                                    <tr>
                                        <td>{{ $categoria->id }}</td>
                                        <td>{{ $categoria->nome }}</td>
                                        <td><span class="badge badge-{{ $categoria->ativo ? 'success' : 'secondary' }}">{{ $categoria->ativo ? 'Ativa' : 'Inativa' }}</span></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-primary btn-xs" title="Editar" onclick="editarCategoria({{ $categoria->id }}, @js($categoria->nome))"><i class="fas fa-edit"></i></button>
                                            <form method="POST" action="{{ route('malote-itens-cadastro.categorias.toggle', $categoria->id) }}" class="d-inline" onsubmit="return confirm('Deseja alterar o status desta categoria?')">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-{{ $categoria->ativo ? 'warning' : 'success' }} btn-xs" title="{{ $categoria->ativo ? 'Desativar' : 'Ativar' }}"><i class="fas fa-{{ $categoria->ativo ? 'ban' : 'check' }}"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-muted py-4">Nenhuma categoria cadastrada.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="card-footer text-muted text-sm">{{ $categorias->count() }} categoria(s) cadastrada(s).</div>
            </div>
        </div>

        <div class="col-12 col-xl-8">
            <div class="card card-primary card-outline">
                <div class="card-header d-flex flex-wrap justify-content-between align-items-center">
                    <h3 class="card-title font-weight-bold"><i class="fas fa-list mr-1"></i> Tipos de Itens</h3>
                    <button type="button" class="btn btn-success btn-sm" data-toggle="modal" data-target="#modalTipo" onclick="limparTipo()"><i class="fas fa-plus mr-1"></i> Novo Tipo de Item</button>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('malote-itens-cadastro.index') }}" class="row align-items-end mb-3">
                        <div class="form-group col-md-4 mb-2">
                            <label for="filtro_categoria">Categoria</label>
                            <select name="categoria_id" id="filtro_categoria" class="form-control form-control-sm">
                                <option value="">Todas</option>
                                @foreach ($categorias as $categoria)
                                    <option value="{{ $categoria->id }}" @selected(request('categoria_id') == $categoria->id)>{{ $categoria->nome }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group col-md-3 mb-2">
                            <label for="filtro_tipo">Tipo</label>
                            <select name="tipo" id="filtro_tipo" class="form-control form-control-sm">
                                <option value="">Todos</option>
                                <option value="Malote" @selected(request('tipo') === 'Malote')>Malote</option>
                                <option value="Protocolo" @selected(request('tipo') === 'Protocolo')>Protocolo</option>
                            </select>
                        </div>
                        <div class="form-group col-md-3 mb-2">
                            <label for="busca">Pesquisar descrição</label>
                            <input type="text" name="busca" id="busca" class="form-control form-control-sm" value="{{ request('busca') }}" placeholder="Digite para pesquisar...">
                        </div>
                        <div class="form-group col-md-2 mb-2 d-flex">
                            <button class="btn btn-primary btn-sm flex-fill"><i class="fas fa-search mr-1"></i> Filtrar</button>
                        </div>
                    </form>

                    <div class="table-responsive">
                        <table class="table table-sm table-hover table-bordered">
                            <thead class="thead-light"><tr><th style="width:45px">#</th><th>Descrição</th><th style="width:105px">Tipo</th><th>Observação</th><th style="width:85px">Status</th><th style="width:90px" class="text-center">Ações</th></tr></thead>
                            <tbody>
                                @forelse ($tipos as $item)
                                    <tr>
                                        <td>{{ $item->id }}</td>
                                        <td><div class="font-weight-bold">{{ $item->descricao }}</div><small class="text-muted">{{ $item->categoria_nome ?? 'Categoria não encontrada' }}</small></td>
                                        <td><span class="badge badge-{{ $item->tipo === 'Malote' ? 'primary' : 'info' }}">{{ $item->tipo }}</span></td>
                                        <td class="text-muted">{{ $item->observacao ?: '—' }}</td>
                                        <td><span class="badge badge-{{ $item->ativo ? 'success' : 'secondary' }}">{{ $item->ativo ? 'Ativo' : 'Inativo' }}</span></td>
                                        <td class="text-center text-nowrap">
                                            <button type="button" class="btn btn-primary btn-xs" title="Editar" onclick="editarTipo({{ $item->id }}, {{ $item->categoria_id }}, @js($item->descricao), @js($item->tipo), @js($item->observacao))"><i class="fas fa-edit"></i></button>
                                            <form method="POST" action="{{ route('malote-itens-cadastro.tipos.toggle', $item->id) }}" class="d-inline" onsubmit="return confirm('Deseja alterar o status deste tipo de item?')">
                                                @csrf @method('PATCH')
                                                <button class="btn btn-{{ $item->ativo ? 'warning' : 'success' }} btn-xs" title="{{ $item->ativo ? 'Desativar' : 'Ativar' }}"><i class="fas fa-{{ $item->ativo ? 'ban' : 'check' }}"></i></button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-muted py-4">Nenhum tipo de item encontrado para os filtros informados.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-between align-items-center flex-wrap">
                        <small class="text-muted">Mostrando {{ $tipos->firstItem() ?? 0 }} a {{ $tipos->lastItem() ?? 0 }} de {{ $tipos->total() }} registro(s).</small>
                        {{ $tipos->onEachSide(1)->links('pagination::bootstrap-4') }}
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Modal de categoria --}}
    <div class="modal fade" id="modalCategoria" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog" role="document"><form id="formCategoria" method="POST" action="{{ route('malote-itens-cadastro.categorias.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="tituloCategoria">Nova Categoria</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
                <div class="modal-body"><label for="categoria_nome">Nome da categoria</label><input type="text" class="form-control" id="categoria_nome" name="nome" maxlength="150" required></div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Salvar categoria</button></div>
            </div>
        </form></div>
    </div>

    {{-- Modal de tipo de item --}}
    <div class="modal fade" id="modalTipo" tabindex="-1" role="dialog" aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document"><form id="formTipo" method="POST" action="{{ route('malote-itens-cadastro.tipos.store') }}">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h5 class="modal-title" id="tituloTipo">Novo Tipo de Item</h5><button type="button" class="close" data-dismiss="modal"><span>&times;</span></button></div>
                <div class="modal-body">
                    <div class="form-row">
                        <div class="form-group col-md-6"><label for="tipo_categoria_id">Categoria</label><select class="form-control" name="categoria_id" id="tipo_categoria_id" required><option value="">Selecione</option>@foreach ($categorias as $categoria)<option value="{{ $categoria->id }}">{{ $categoria->nome }}</option>@endforeach</select></div>
                        <div class="form-group col-md-6"><label for="tipo_valor">Tipo</label><select class="form-control" name="tipo" id="tipo_valor" required><option value="">Selecione</option><option value="Malote">Malote</option><option value="Protocolo">Protocolo</option></select></div>
                    </div>
                    <div class="form-group"><label for="tipo_descricao">Descrição</label><input type="text" class="form-control" name="descricao" id="tipo_descricao" maxlength="255" required></div>
                    <div class="form-group mb-0"><label for="tipo_observacao">Observação</label><textarea class="form-control" name="observacao" id="tipo_observacao" rows="3" maxlength="2000"></textarea></div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button><button type="submit" class="btn btn-primary">Salvar tipo de item</button></div>
            </div>
        </form></div>
    </div>
@stop

@section('css')
<style>
    :root {
        --itens-ink: #17233f;
        --itens-muted: #71809b;
        --itens-line: #e5ebf5;
        --itens-blue: #2563eb;
        --itens-cyan: #06b6d4;
        --itens-violet: #6366f1;
    }

    .content-wrapper {
        background:
            radial-gradient(circle at 88% 2%, rgba(99, 102, 241, .075), transparent 27rem),
            radial-gradient(circle at 4% 0%, rgba(6, 182, 212, .06), transparent 24rem),
            #f4f7fc;
    }

    .content-header { padding: 22px 24px 14px; }
    .content-header h1 {
        color: var(--itens-ink);
        font-size: 25px;
        font-weight: 800;
        letter-spacing: -.65px;
    }
    .content-header h1 i {
        background: linear-gradient(135deg, var(--itens-blue), var(--itens-violet));
        -webkit-background-clip: text;
        background-clip: text;
        color: transparent !important;
    }
    .content-header p { color: var(--itens-muted) !important; font-size: 13px; }
    .breadcrumb { font-size: 11px; }

    .content { padding: 8px 24px 26px; }
    .content .card {
        overflow: hidden;
        border: 1px solid rgba(221, 230, 244, .95);
        border-top: 3px solid transparent !important;
        border-image: linear-gradient(90deg, var(--itens-blue), var(--itens-cyan), var(--itens-violet)) 1;
        border-radius: 15px;
        background: rgba(255, 255, 255, .96);
        box-shadow: 0 8px 26px rgba(31, 51, 88, .065), 0 2px 5px rgba(31, 51, 88, .025);
        transition: box-shadow .2s ease, transform .2s ease;
    }
    .content .card:hover {
        box-shadow: 0 13px 32px rgba(31, 51, 88, .09), 0 3px 8px rgba(31, 51, 88, .035);
    }
    .content .card-header {
        min-height: 62px;
        padding: 15px 18px;
        border-bottom: 1px solid var(--itens-line);
        background: linear-gradient(110deg, #fff 0%, #f8faff 100%);
    }
    .content .card-title {
        color: var(--itens-ink);
        font-size: 14px;
        font-weight: 800 !important;
        letter-spacing: -.15px;
    }
    .content .card-title i { color: var(--itens-blue); }
    .content .card-body { padding: 18px; }
    .content .card-footer {
        padding: 11px 17px;
        border-top: 1px solid var(--itens-line);
        background: #fafcff;
        color: var(--itens-muted) !important;
        font-size: 11px;
    }

    .content .btn {
        border-radius: 8px;
        font-weight: 700;
        letter-spacing: .05px;
        box-shadow: 0 2px 5px rgba(31, 51, 88, .08);
        transition: transform .15s ease, box-shadow .15s ease, filter .15s ease;
    }
    .content .btn:hover { transform: translateY(-1px); box-shadow: 0 5px 12px rgba(31, 51, 88, .13); }
    .content .btn-success {
        border-color: #059669;
        background: linear-gradient(135deg, #059669, #10b981);
    }
    .content .btn-primary {
        border-color: #2563eb;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
    }
    .content .btn-warning { color: #684500; }
    .content .btn-xs { padding: .28rem .48rem; font-size: .72rem; line-height: 1.25; border-radius: 6px; }

    .content .form-group label {
        margin-bottom: 6px;
        color: #53627d;
        font-size: 11px;
        font-weight: 800;
        letter-spacing: .35px;
        text-transform: uppercase;
    }
    .content .form-control {
        min-height: 37px;
        border: 1px solid #dce5f2;
        border-radius: 8px;
        background-color: #fbfcff;
        color: var(--itens-ink);
        font-size: 12px;
        box-shadow: inset 0 1px 2px rgba(31, 51, 88, .025);
        transition: border-color .15s ease, box-shadow .15s ease, background .15s ease;
    }
    .content .form-control:focus {
        border-color: #7aa5ff;
        background: #fff;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, .11);
    }
    .content .form-control-sm { min-height: 34px; }

    .content .table-responsive { border-radius: 10px; }
    .content .table {
        margin-bottom: 0;
        color: #34425e;
        font-size: 12px;
        border-color: var(--itens-line);
    }
    .content .table thead th {
        padding: 11px 10px;
        border-top: 0;
        border-bottom: 1px solid #dce5f2;
        background: #f1f5fb;
        color: #53627d;
        font-size: 10px;
        font-weight: 800;
        letter-spacing: .45px;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .content .table td {
        padding: 10px;
        border-color: #e9eef6;
        vertical-align: middle;
        line-height: 1.45;
    }
    .content .table tbody tr { transition: background .15s ease; }
    .content .table tbody tr:hover { background: #f5f8ff; }
    .content .table td .font-weight-bold { color: #1d2b49; font-size: 12px; }
    .content .table td small { display: inline-block; margin-top: 3px; color: #8491a8 !important; font-size: 10px; }
    .content .badge {
        padding: .38em .62em;
        border-radius: 5px;
        font-size: 9px;
        font-weight: 800;
        letter-spacing: .2px;
    }
    .content .badge-primary { background: #2563eb; }
    .content .badge-info { background: #0891b2; }
    .content .badge-success { background: #059669; }
    .content .badge-secondary { background: #94a3b8; }

    .content .pagination { margin: 0; flex-wrap: wrap; gap: 3px; }
    .content .pagination .page-item .page-link {
        min-width: 31px;
        padding: 7px 10px;
        border: 1px solid #e1e8f3;
        border-radius: 7px !important;
        background: #fff;
        color: #53627d;
        font-size: 11px;
        text-align: center;
        box-shadow: none;
    }
    .content .pagination .page-item.active .page-link {
        border-color: #2563eb;
        background: linear-gradient(135deg, #2563eb, #4f46e5);
        color: #fff;
        box-shadow: 0 3px 8px rgba(37, 99, 235, .2);
    }
    .content .pagination .page-item.disabled .page-link { color: #b4bfd0; background: #f8faff; }
    .content .pagination svg { width: 13px !important; height: 13px !important; max-width: 13px !important; max-height: 13px !important; }
    .content .pagination .page-link { line-height: 1.25; }

    .content .alert { border: 0; border-radius: 10px; box-shadow: 0 4px 14px rgba(31, 51, 88, .05); font-size: 12px; }
    .modal-content { overflow: hidden; border: 1px solid #e2e9f4; border-radius: 14px; box-shadow: 0 18px 55px rgba(20, 35, 65, .2); }
    .modal-header { border-bottom: 1px solid var(--itens-line); background: linear-gradient(110deg, #f8faff, #fff); }
    .modal-title { color: var(--itens-ink); font-size: 15px; font-weight: 800; }
    .modal-footer { border-top: 1px solid var(--itens-line); background: #fafcff; }

    @media (max-width: 1199.98px) {
        .col-xl-4, .col-xl-8 { margin-bottom: 14px; }
    }
    @media (max-width: 767.98px) {
        .content-header { padding: 16px 14px 10px; }
        .content { padding: 8px 12px 20px; }
        .content-header h1 { font-size: 21px; }
        .content .card-body { padding: 12px; }
        .content .card-header { padding: 12px; }
        .content .card-header .btn { margin-top: 8px; }
        .content .pagination { margin-top: 10px; }
    }
</style>
@stop

@section('js')
<script>
    function limparCategoria() {
        document.getElementById('formCategoria').action = @json(route('malote-itens-cadastro.categorias.store'));
        document.getElementById('formCategoria').querySelector('input[name="_method"]')?.remove();
        document.getElementById('categoria_nome').value = '';
        document.getElementById('tituloCategoria').textContent = 'Nova Categoria';
    }

    function editarCategoria(id, nome) {
        const form = document.getElementById('formCategoria');
        form.action = @json(url('/malote/categorias-tipos-itens/categorias')) + '/' + id;
        let method = form.querySelector('input[name="_method"]');
        if (!method) { method = document.createElement('input'); method.type = 'hidden'; method.name = '_method'; form.appendChild(method); }
        method.value = 'PUT';
        document.getElementById('categoria_nome').value = nome;
        document.getElementById('tituloCategoria').textContent = 'Editar Categoria';
        $('#modalCategoria').modal('show');
    }

    function limparTipo() {
        const form = document.getElementById('formTipo');
        form.action = @json(route('malote-itens-cadastro.tipos.store'));
        form.querySelector('input[name="_method"]')?.remove();
        form.reset();
        document.getElementById('tituloTipo').textContent = 'Novo Tipo de Item';
    }

    function editarTipo(id, categoriaId, descricao, tipo, observacao) {
        const form = document.getElementById('formTipo');
        form.action = @json(url('/malote/categorias-tipos-itens/tipos')) + '/' + id;
        let method = form.querySelector('input[name="_method"]');
        if (!method) { method = document.createElement('input'); method.type = 'hidden'; method.name = '_method'; form.appendChild(method); }
        method.value = 'PUT';
        document.getElementById('tipo_categoria_id').value = categoriaId;
        document.getElementById('tipo_descricao').value = descricao;
        document.getElementById('tipo_valor').value = tipo;
        document.getElementById('tipo_observacao').value = observacao || '';
        document.getElementById('tituloTipo').textContent = 'Editar Tipo de Item';
        $('#modalTipo').modal('show');
    }
</script>
@stop
