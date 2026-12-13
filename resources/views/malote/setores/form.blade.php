@extends('adminlte::page')

@section('title', $setor->exists ? 'Editar Setor - Malote' : 'Novo Setor - Malote')

@section('css')
<style>
    .malote-setores-page { font-size: 12.5px; color: #343a40; }
    .malote-setores-page .page-title { font-size: 24px; font-weight: 600; margin: 0; line-height: 1.25; }
    .malote-setores-page .page-subtitle { color: #64748b; font-size: 12px; margin-top: 4px; }
    .malote-setores-page .card { margin-bottom: 12px; box-shadow: 0 1px 3px rgba(0,0,0,.06); }
    .malote-setores-page .card-header { padding: 9px 12px; }
    .malote-setores-page .card-title { font-size: 14px; font-weight: 600; margin: 0; }
    .malote-setores-page .card-body { padding: 12px; }
    .malote-setores-page label { font-size: 12px; font-weight: 600; margin-bottom: 4px; }
    .malote-setores-page .form-control { font-size: 12.5px; padding: .3rem .5rem; }
    .malote-setores-page input.form-control, .malote-setores-page select.form-control { height: calc(1.8rem + 2px); }
    .malote-setores-page .btn { font-size: 12px; padding: .3rem .65rem; }
    .malote-setores-page .text-muted { color: #64748b !important; }
    .malote-setores-page .usuario-opcao { font-size: 12.5px; }
    .malote-setores-page .usuario-opcao:last-child { border-bottom: 0 !important; }
    .malote-setores-page .page-subtitle { color: #64748b; font-size: 12px; }
    @media (max-width: 767.98px) {
        .malote-setores-page .page-title { font-size: 21px; }
        .malote-setores-page .form-row > [class*="col-"] { margin-bottom: 8px; }
        .malote-setores-page .actions-footer { gap: 8px; }
    }
</style>
@stop

@section('content_header')
    <div class="d-flex justify-content-between align-items-center flex-wrap">
        <div>
            <h1 class="page-title">{{ $setor->exists ? 'Editar Setor de Recebimento' : 'Novo Setor de Recebimento' }}</h1>
            <p class="page-subtitle mb-0">Configure o e-mail institucional e os usuários responsáveis pelas notificações.</p>
        </div>
    </div>
@stop

@section('content')
<div class="malote-setores-page">
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Verifique os campos informados:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $selecionados = old('usuarios', $usuariosSelecionados ?? []);
        $selecionados = array_map('intval', (array) $selecionados);
    @endphp

    <form method="POST" action="{{ $setor->exists ? route('malote-setores.update', $setor->id) : route('malote-setores.store') }}">
        @csrf
        @if($setor->exists)
            @method('PUT')
        @endif

        <div class="card card-outline card-primary">
            <div class="card-header"><h3 class="card-title">Dados do setor</h3></div>
            <div class="card-body">
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nome">Nome do setor <span class="text-danger">*</span></label>
                        <input type="text" id="nome" name="nome" maxlength="120" class="form-control" value="{{ old('nome', $setor->nome) }}" required>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="email">E-mail institucional do setor</label>
                        <input type="email" id="email" name="email" maxlength="254" class="form-control" value="{{ old('email', $setor->email) }}" placeholder="setor@instituicao.sp.gov.br">
                        <small class="form-text text-muted">Será incluído nas notificações junto aos e-mails dos usuários vinculados.</small>
                    </div>
                </div>

                <div class="form-group">
                    <label for="descricao">Descrição / observação</label>
                    <textarea id="descricao" name="descricao" rows="2" class="form-control">{{ old('descricao', $setor->descricao) }}</textarea>
                </div>

                <div class="form-group">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" value="1" @checked(old('ativo', $setor->exists ? $setor->ativo : true))>
                        <label class="custom-control-label" for="ativo">Setor ativo</label>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-outline card-info">
            <div class="card-header">
                <h3 class="card-title">Usuários responsáveis pelas notificações</h3>
            </div>
            <div class="card-body">
                <p class="text-muted">Selecione os usuários existentes no SIS20 que devem receber as notificações deste setor. Um usuário pode pertencer a mais de um setor.</p>
                <div class="form-group">
                    <label for="filtro-usuarios">Filtrar usuários</label>
                    <input type="text" id="filtro-usuarios" class="form-control" placeholder="Digite o nome, login ou e-mail para filtrar">
                </div>
                <div class="border rounded p-3" style="max-height: 420px; overflow-y: auto;">
                    @forelse($usuarios as $usuario)
                        <div class="usuario-opcao border-bottom py-2" data-filtro="{{ mb_strtolower($usuario->nome.' '.$usuario->login.' '.$usuario->email.' '.$usuario->email_copia) }}">
                            <div class="custom-control custom-checkbox">
                                <input type="checkbox" class="custom-control-input" id="usuario_{{ $usuario->id }}" name="usuarios[]" value="{{ $usuario->id }}"
                                    @checked(in_array((int) $usuario->id, $selecionados, true))>
                                <label class="custom-control-label d-block" for="usuario_{{ $usuario->id }}">
                                    <strong>{{ $usuario->nome }}</strong>
                                    <span class="text-muted small">({{ $usuario->login }})</span>
                                    <div class="small text-muted">
                                        {{ collect([$usuario->email, $usuario->email_copia])->filter()->unique()->implode(' | ') ?: 'Sem e-mail cadastrado' }}
                                    </div>
                                </label>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted mb-0">Não foram encontrados usuários.</p>
                    @endforelse
                </div>
                <small class="form-text text-muted mt-2">Os e-mails serão deduplicados no momento do envio da notificação.</small>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center flex-wrap actions-footer mb-4">
            <a href="{{ route('malote-setores.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left mr-1"></i> Voltar</a>
            <button type="submit" class="btn btn-success"><i class="fas fa-save mr-1"></i> Salvar setor</button>
        </div>
    </form>
@stop

</div>

@section('js')
<script>
    $(function () {
        $('#filtro-usuarios').on('input', function () {
            var termo = String($(this).val() || '').toLowerCase().trim();
            $('.usuario-opcao').each(function () {
                var texto = String($(this).data('filtro') || '');
                $(this).toggle(texto.indexOf(termo) !== -1);
            });
        });
    });
</script>
@stop
