
@extends('adminlte::page')

@section('title', 'Conceder acesso ao Malote')

@section('content_header')
    <h1>Conceder acesso ao Malote / Protocolos de Envio</h1>
@stop

@section('content')
    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Selecionar usuário</h3>
        </div>

        <form method="POST" action="{{ route('malote-acessos.store') }}" id="formConcederAcesso">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <label class="d-block">Permissões do usuário</label>

                    <input type="hidden" name="ativo" value="0">
                    <div class="custom-control custom-switch mb-2">
                        <input type="checkbox" class="custom-control-input" id="ativo" name="ativo" value="1" {{ old('ativo', '1') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="ativo">Acesso ao Malote / Protocolos</label>
                    </div>

                    <input type="hidden" name="acesso_transporte_fisico" value="0">
                    <div class="custom-control custom-switch mb-2">
                        <input type="checkbox" class="custom-control-input" id="acesso_transporte_fisico" name="acesso_transporte_fisico" value="1" {{ old('acesso_transporte_fisico') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="acesso_transporte_fisico">Acesso ao Transporte Físico de Protocolos</label>
                    </div>

                    <input type="hidden" name="acesso_geral" value="0">
                    <div class="custom-control custom-switch">
                        <input type="checkbox" class="custom-control-input" id="acesso_geral" name="acesso_geral" value="1" {{ old('acesso_geral') ? 'checked' : '' }}>
                        <label class="custom-control-label" for="acesso_geral">Acesso geral a todos os setores CTA</label>
                    </div>
                    <small class="form-text text-muted">Ative somente para profissionais que precisam visualizar protocolos de todos os setores. Sem essa opção, o acesso será limitado aos setores vinculados ao profissional.</small>
                </div>

                <p class="text-muted">
                    O acesso é independente da unidade do usuário e da associação a setores de recebimento da CTA.
                </p>

                <div class="form-group">
                    <label for="busca_usuario">
                        Usuário <span class="text-danger">*</span>
                    </label>

                    <input
                        type="text"
                        id="busca_usuario"
                        class="form-control @error('usuario_id') is-invalid @enderror"
                        placeholder="Digite o nome completo ou CPF do usuário"
                        autocomplete="off"
                        aria-describedby="ajuda_busca_usuario"
                        {{ $usuarios->isEmpty() ? 'disabled' : '' }}
                    >

                    <input
                        type="hidden"
                        name="usuario_id"
                        id="usuario_id"
                        value="{{ old('usuario_id') }}"
                    >

                    <div
                        id="lista_usuarios"
                        class="list-group mt-1"
                        style="display: none; max-height: 280px; overflow-y: auto; position: relative; z-index: 1000;"
                    ></div>

                    <small id="ajuda_busca_usuario" class="form-text text-muted">
                        Digite pelo menos parte do nome ou do CPF e selecione um usuário na lista.
                    </small>

                    <div id="usuario_selecionado" class="mt-2" style="display: none;">
                        <span class="badge badge-success">
                            <i class="fas fa-check-circle"></i> Usuário selecionado
                        </span>
                        <span id="texto_usuario_selecionado" class="ml-1"></span>

                        <button
                            type="button"
                            id="limpar_usuario"
                            class="btn btn-sm btn-link text-danger"
                        >
                            Alterar
                        </button>
                    </div>

                    @error('usuario_id')
                        <span class="invalid-feedback d-block">{{ $message }}</span>
                    @enderror

                    @if($usuarios->isEmpty())
                        <small class="form-text text-muted">
                            Todos os usuários já possuem um registro de acesso. Você pode reativar um acesso retirado na tela anterior.
                        </small>
                    @endif
                </div>
            </div>

            <div class="card-footer">
                <button
                    type="submit"
                    class="btn btn-success"
                    id="btnConcederAcesso"
                    {{ $usuarios->isEmpty() ? 'disabled' : '' }}
                >
                    <i class="fas fa-check"></i> Conceder acesso
                </button>

                <a href="{{ route('malote-acessos.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>
        </form>
    </div>
@stop

@section('js')
<script>
$(function () {
    var usuarios = [
        @foreach($usuarios as $usuario)
            {
                id: @json($usuario->id),
                nome: @json($usuario->nome ?? ''),
                cpf: @json($usuario->login ?? ''),
                unidade: @json($usuario->idunidade ?? '')
            },
        @endforeach
    ];

    var campoBusca = $('#busca_usuario');
    var campoId = $('#usuario_id');
    var lista = $('#lista_usuarios');
    var selecionado = $('#usuario_selecionado');
    var textoSelecionado = $('#texto_usuario_selecionado');
    var botaoConceder = $('#btnConcederAcesso');
    var usuarioInicial = String(campoId.val() || '');

    function normalizar(valor) {
        return String(valor || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .replace(/[.\-/\s]/g, '');
    }

    function formatarUsuario(usuario) {
        var texto = usuario.nome;

        if (usuario.cpf) {
            texto += ' — ' + usuario.cpf;
        }

        if (usuario.unidade !== '') {
            texto += ' — Unidade ID ' + usuario.unidade;
        }

        return texto;
    }

    function selecionarUsuario(usuario) {
        campoId.val(usuario.id);
        campoBusca.val(formatarUsuario(usuario));
        campoBusca.removeClass('is-invalid');
        lista.empty().hide();

        textoSelecionado.text(formatarUsuario(usuario));
        selecionado.show();

        botaoConceder.prop('disabled', false);
    }

    function limparSelecao() {
        campoId.val('');
        campoBusca.val('').focus();
        selecionado.hide();
        lista.empty().hide();
        botaoConceder.prop('disabled', true);
    }

    function pesquisarUsuarios() {
        var termoOriginal = campoBusca.val().trim();
        var termo = normalizar(termoOriginal);

        campoId.val('');
        selecionado.hide();
        lista.empty();

        botaoConceder.prop('disabled', true);

        if (termo.length < 2) {
            lista.hide();
            return;
        }

        var resultados = usuarios.filter(function (usuario) {
            var nome = normalizar(usuario.nome);
            var cpf = normalizar(usuario.cpf);

            return nome.includes(termo) || cpf.includes(termo);
        }).slice(0, 50);

        if (resultados.length === 0) {
            lista.append(
                $('<div>', {
                    class: 'list-group-item text-muted',
                    text: 'Nenhum usuário encontrado.'
                })
            );

            lista.show();
            return;
        }

        resultados.forEach(function (usuario) {
            var item = $('<button>', {
                type: 'button',
                class: 'list-group-item list-group-item-action',
                text: formatarUsuario(usuario)
            });

            item.on('click', function () {
                selecionarUsuario(usuario);
            });

            lista.append(item);
        });

        lista.show();
    }

    campoBusca.on('input', pesquisarUsuarios);

    campoBusca.on('keydown', function (evento) {
        if (evento.key === 'Escape') {
            lista.hide();
        }

        if (evento.key === 'Enter' && lista.is(':visible')) {
            evento.preventDefault();

            var primeiro = lista.find('button').first();

            if (primeiro.length) {
                primeiro.trigger('click');
            }
        }
    });

    $('#limpar_usuario').on('click', limparSelecao);

    $(document).on('click', function (evento) {
        if (!$(evento.target).closest('#busca_usuario, #lista_usuarios').length) {
            lista.hide();
        }
    });

    $('#formConcederAcesso').on('submit', function (evento) {
        if (!campoId.val()) {
            evento.preventDefault();

            campoBusca.addClass('is-invalid').focus();

            if (campoBusca.val().trim() === '') {
                campoBusca.attr('placeholder', 'Pesquise e selecione um usuário antes de continuar');
            } else {
                lista.show();
            }
        }
    });

    if (usuarioInicial !== '') {
        var usuarioEncontrado = usuarios.find(function (usuario) {
            return String(usuario.id) === usuarioInicial;
        });

        if (usuarioEncontrado) {
            selecionarUsuario(usuarioEncontrado);
        }
    }
});
</script>
@stop
```