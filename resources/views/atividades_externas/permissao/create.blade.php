@extends('adminlte::page')

@section('title', 'Conceder acesso - Atividades Externas')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center page-header-sis20">
        <h1 class="mb-0">
            <i class="fas fa-user-plus mr-2"></i>
            Conceder acesso - Atividades Externas
        </h1>
        <a href="{{ route('atividades_externas.permissao.index') }}" class="btn btn-secondary sis20-btn">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar
        </a>
    </div>
@stop

@section('content')

    @if($errors->any())
        <div class="alert alert-danger sis20-alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-info card-outline sis20-card">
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
                   class="btn btn-secondary sis20-btn">
                    <i class="fas fa-times mr-1"></i>
                    Cancelar
                </a>

                <button type="submit" class="btn btn-primary sis20-btn">
                    <i class="fas fa-check mr-1"></i>
                    Conceder acesso
                </button>
            </div>
        </form>
    </div>

@stop


@section('css')
<style>
    .page-header-sis20 h1 {
        font-size: 24px;
        line-height: 1.2;
        margin: 0;
        font-weight: 600;
    }
    .page-header-sis20 h1 i {
        font-size: 21px;
    }
    .page-header-sis20 .btn {
        font-size: 12px;
        padding: .38rem .65rem;
    }
    .sis20-card {
        border-radius: 8px;
        box-shadow: 0 2px 8px rgba(0,0,0,.06);
        border-width: 1px;
    }
    .sis20-card .card-header {
        padding: .65rem .9rem;
        min-height: 44px;
    }
    .sis20-card .card-title {
        font-size: 15px;
        font-weight: 600;
        margin: 0;
    }
    .sis20-card .card-body {
        padding: .9rem;
    }
    .sis20-card .card-footer {
        padding: .65rem .9rem;
    }
    .sis20-card label {
        font-size: 12px;
        font-weight: 600;
        margin-bottom: 5px;
    }
    .sis20-card .form-control,
    .sis20-card .btn {
        font-size: 12px;
    }
    .sis20-card .form-control {
        min-height: 36px;
        padding: .35rem .6rem;
    }
    .sis20-card .form-text,
    .sis20-card .text-muted {
        font-size: 11px;
    }
    .sis20-alert {
        font-size: 12px;
        padding: .55rem .75rem;
    }
    .sis20-table {
        font-size: 12.5px;
        margin-bottom: 0;
    }
    .sis20-table thead th {
        font-size: 11.5px;
        font-weight: 600;
        white-space: nowrap;
        padding: .55rem .65rem;
    }
    .sis20-table tbody td {
        padding: .5rem .65rem;
        vertical-align: middle;
    }
    .sis20-table .badge {
        font-size: 11px;
        padding: .32rem .5rem;
    }
    .sis20-table .btn {
        font-size: 12px;
        padding: .3rem .5rem;
    }
    .sis20-empty {
        padding: 2rem 1rem !important;
    }
    .sis20-empty h5 {
        font-size: 14px;
    }
    .sis20-empty p {
        font-size: 12px;
    }
    .sis20-pagination {
        font-size: 11px;
    }
    #usuarios_resultados {
        font-size: 12px;
    }
    #usuarios_resultados .list-group-item {
        padding: .5rem .65rem;
        line-height: 1.35;
    }
    #usuario_selecionado {
        font-size: 12px;
    }
    @media (max-width: 767.98px) {
        .page-header-sis20 {
            align-items: flex-start !important;
        }
        .page-header-sis20 .mt-2 {
            margin-top: .6rem !important;
            width: 100%;
        }
        .page-header-sis20 .mt-2 .btn {
            width: 100%;
        }
        .sis20-card .card-body {
            padding: .7rem;
        }
        .sis20-card .card-footer {
            display: flex;
            flex-direction: column;
            gap: 8px;
        }
        .sis20-card .card-footer .btn {
            width: 100%;
        }
        .sis20-table {
            font-size: 12px;
        }
    }
</style>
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
