@extends('adminlte::page')

@section('title', 'Conceder acesso - Atividades Externas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <h1>
            <i class="fas fa-user-plus mr-2"></i>
            Conceder acesso - Atividades Externas
        </h1>

        <a href="{{ route('atividades_externas.permissao.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-info card-outline">
        <div class="card-header">
            <h3 class="card-title">
                <i class="fas fa-user-lock mr-1"></i>
                Selecionar usuário
            </h3>
        </div>

        <form method="POST" action="{{ route('atividades_externas.permissao.store') }}" id="formPermissao">
            @csrf

            <div class="card-body">
                <div class="form-group">
                    <label for="usuario_busca">Usuário</label>

                    <input type="hidden"
                           name="idusuario"
                           id="idusuario"
                           value="{{ old('idusuario') }}">

                    <div class="position-relative">
                        <input type="text"
                               id="usuario_busca"
                               class="form-control"
                               placeholder="Digite o nome do usuário..."
                               autocomplete="off"
                               value="{{ old('idusuario') ? optional($usuarios->firstWhere('id', old('idusuario')))->nome : '' }}">

                        <div id="usuarios_resultados"
                             class="list-group position-absolute w-100 shadow-sm"
                             style="display:none; z-index:1050; max-height:300px; overflow-y:auto;">
                        </div>
                    </div>

                    <small class="form-text text-muted">
                        Digite o nome para localizar o usuário e selecione um resultado.
                    </small>

                    <div id="usuario_selecionado"
                         class="mt-2 text-success"
                         style="{{ old('idusuario') ? '' : 'display:none;' }}">
                        <i class="fas fa-check-circle mr-1"></i>
                        <span id="usuario_selecionado_nome">
                            {{ old('idusuario') ? optional($usuarios->firstWhere('id', old('idusuario')))->nome : '' }}
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-footer">
                <a href="{{ route('atividades_externas.permissao.index') }}"
                   class="btn btn-secondary">
                    <i class="fas fa-times mr-1"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-check mr-1"></i>
                    Conceder acesso
                </button>
            </div>
        </form>
    </div>

@stop

@section('js')
<script>
$(function () {

    const usuarios = {!! $usuarios->toJson() !!};

    const $busca = $('#usuario_busca');
    const $idUsuario = $('#idusuario');
    const $resultados = $('#usuarios_resultados');
    const $selecionado = $('#usuario_selecionado');
    const $selecionadoNome = $('#usuario_selecionado_nome');

    function escaparHtml(texto) {
        return $('<div>').text(texto || '').html();
    }

    function esconderResultados() {
        $resultados.hide().empty();
    }

    function formatarCpf(cpf) {
        cpf = (cpf || '').toString().replace(/\\D/g, '');

        if (cpf.length !== 11) {
            return cpf;
        }

        return cpf.replace(/(\\d{3})(\\d{3})(\\d{3})(\\d{2})/, '$1.$2.$3-$4');
    }

    function selecionarUsuario(usuario) {
        $idUsuario.val(usuario.id);
        $busca.val(usuario.nome + (usuario.cpf ? ' - CPF: ' + formatarCpf(usuario.cpf) : ''));
        $selecionadoNome.text(usuario.nome + (usuario.cpf ? ' - CPF: ' + formatarCpf(usuario.cpf) : ''));
        $selecionado.show();
        esconderResultados();
    }

    function pesquisarUsuarios() {
        const termo = $.trim($busca.val()).toLowerCase();

        if (termo.length === 0) {
            $idUsuario.val('');
            $selecionado.hide();
            esconderResultados();
            return;
        }

        const encontrados = usuarios.filter(function (usuario) {
            const nome = (usuario.nome || '').toLowerCase();
            const login = (usuario.login || '').toLowerCase();
            const cpf = (usuario.cpf || '').toString().replace(/\\D/g, '');

            const termoCpf = termo.replace(/\\D/g, '');

            return nome.indexOf(termo) !== -1
                || login.indexOf(termo) !== -1
                || (termoCpf.length > 0 && cpf.indexOf(termoCpf) !== -1);
        }).slice(0, 20);

        $resultados.empty();

        if (!encontrados.length) {
            $resultados
                .append(
                    $('<div>')
                        .addClass('list-group-item text-muted')
                        .text('Nenhum usuário encontrado.')
                )
                .show();

            return;
        }

        encontrados.forEach(function (usuario) {
            const texto = usuario.nome
                + (usuario.cpf ? ' - CPF: ' + formatarCpf(usuario.cpf) : '')
                + (usuario.login ? ' - ' + usuario.login : '');

            $('<button>')
                .attr('type', 'button')
                .addClass('list-group-item list-group-item-action')
                .html(escaparHtml(texto))
                .on('click', function () {
                    selecionarUsuario(usuario);
                })
                .appendTo($resultados);
        });

        $resultados.show();
    }

    $busca.on('input', function () {
        $idUsuario.val('');
        $selecionado.hide();
        pesquisarUsuarios();
    });

    $busca.on('focus', function () {
        if ($.trim($busca.val()) !== '') {
            pesquisarUsuarios();
        }
    });

    $(document).on('click', function (e) {
        if (!$(e.target).closest('#usuario_busca, #usuarios_resultados').length) {
            esconderResultados();
        }
    });

    $('#formPermissao').on('submit', function (e) {
        if (!$idUsuario.val()) {
            e.preventDefault();

            $busca.focus();
            $resultados
                .empty()
                .append(
                    $('<div>')
                        .addClass('list-group-item list-group-item-danger')
                        .text('Selecione um usuário da lista.')
                )
                .show();
        }
    });

});
</script>
@stop
