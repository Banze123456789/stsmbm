
@extends('adminlte::page')

@section('title', 'Configurar acesso | Kanban')

@section('content_header')
    <h1><i class="fas fa-user-cog text-primary mr-2"></i>Configurar acesso ao Kanban</h1>
    <small class="text-muted">Defina o acesso do profissional e suas permissões administrativas.</small>
@stop

@section('content')
    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Não foi possível salvar. Confira:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $erro)
                    <li>{{ $erro }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-outline card-primary">
        <div class="card-header">
            <h3 class="card-title">Profissional selecionado</h3>
        </div>
        <div class="card-body">
            <div class="d-flex align-items-center">
                <div class="mr-3 text-primary">
                    <i class="fas fa-user-circle fa-3x"></i>
                </div>
                <div>
                    <h5 class="mb-0">{{ $usuario->nome }}</h5>
                    <span class="text-muted">
                        ID: {{ $usuario->id }} · Login: {{ $usuario->login }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <form method="POST" action="{{ route('kanban.permissoes.update', $usuario->id) }}">
        @csrf
        @method('PUT')

        {{-- ACESSO AO MÓDULO --}}
        <div class="card card-outline card-success">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-door-open mr-1"></i>
                    1. Acesso ao Kanban
                </h3>
            </div>

            <div class="card-body">
                <input type="hidden" name="ativo" value="0">

                <div class="custom-control custom-switch">
                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="ativo"
                        name="ativo"
                        value="1"
                        {{ old('ativo', $acesso->exists ? (int) $acesso->ativo : 0) ? 'checked' : '' }}
                    >
                    <label class="custom-control-label font-weight-bold" for="ativo">
                        Permitir acesso ao módulo Kanban
                    </label>
                </div>

                <small class="form-text text-muted mt-2">
                    Quando desativado, o profissional não consegue acessar o Kanban,
                    mesmo que tenha recebido autorização individual em algum quadro.
                </small>
            </div>
        </div>

        {{-- ACESSO GLOBAL --}}
        <div class="card card-outline card-warning">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-shield-alt mr-1"></i>
                    2. Administrador global
                </h3>
            </div>

            <div class="card-body">
                <div class="custom-control custom-checkbox">
                    <input
                        type="checkbox"
                        class="custom-control-input"
                        id="acesso_global"
                        name="acesso_global"
                        value="1"
                        {{ old('acesso_global', (int) $acesso->acesso_global) ? 'checked' : '' }}
                    >

                    <label class="custom-control-label font-weight-bold" for="acesso_global">
                        Conceder acesso administrativo global
                    </label>
                </div>

                <small class="form-text text-muted mt-2">
                    Permite visualizar todos os quadros e equipes e habilita
                    as permissões administrativas globais selecionadas abaixo.
                </small>

                <div class="alert alert-warning mt-3 mb-0">
                    <i class="fas fa-info-circle mr-1"></i>
                    Esta opção não é necessária para o chefe de setor que recebe
                    autorização individual nos quadros que administra.
                </div>
            </div>
        </div>

        {{-- PERMISSÕES OPERACIONAIS GLOBAIS --}}
        <div class="card card-outline card-primary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-tasks mr-1"></i>
                    3. Permissões operacionais globais
                </h3>
            </div>

            <div class="card-body">
                <p class="text-muted">
                    Estas permissões são aplicadas globalmente quando o profissional
                    possui acesso administrativo global.
                </p>

                @foreach([
                    'criar_cartao' => 'Criar cartões',
                    'editar_cartao' => 'Editar cartões',
                    'movimentar_cartao' => 'Movimentar cartões entre colunas',
                    'excluir_cartao' => 'Excluir cartões',
                ] as $campo => $rotulo)
                    <div class="custom-control custom-checkbox mb-2">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="{{ $campo }}"
                            name="{{ $campo }}"
                            value="1"
                            {{ old($campo, (int) $acesso->{$campo}) ? 'checked' : '' }}
                        >
                        <label class="custom-control-label" for="{{ $campo }}">
                            {{ $rotulo }}
                        </label>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- ADMINISTRAÇÃO GLOBAL --}}
        <div class="card card-outline card-secondary">
            <div class="card-header">
                <h3 class="card-title">
                    <i class="fas fa-users-cog mr-1"></i>
                    4. Administração institucional
                </h3>
            </div>

            <div class="card-body">
                @foreach([
                    'gerenciar_equipes' => 'Gerenciar equipes',
                    'gerenciar_usuarios' => 'Gerenciar acessos e usuários',
                    'gerenciar_quadros' => 'Gerenciar quadros de todas as equipes',
                    'gerenciar_colunas' => 'Gerenciar colunas globalmente',
                    'visualizar_relatorios' => 'Visualizar relatórios',
                ] as $campo => $rotulo)
                    <div class="custom-control custom-checkbox mb-2">
                        <input
                            type="checkbox"
                            class="custom-control-input"
                            id="{{ $campo }}"
                            name="{{ $campo }}"
                            value="1"
                            {{ old($campo, (int) $acesso->{$campo}) ? 'checked' : '' }}
                        >
                        <label class="custom-control-label" for="{{ $campo }}">
                            {{ $rotulo }}
                        </label>
                    </div>
                @endforeach
            </div>

            <div class="card-footer text-muted small">
                As permissões desta seção não concedem gerenciamento individual
                de quadros. O chefe de setor recebe esse acesso diretamente
                nas configurações de cada quadro.
            </div>
        </div>

        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('kanban.permissoes.index') }}" class="btn btn-default">
                <i class="fas fa-arrow-left mr-1"></i> Voltar
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save mr-1"></i> Salvar permissões
            </button>
        </div>
    </form>
@stop
