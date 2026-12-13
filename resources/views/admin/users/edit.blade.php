@extends('adminlte::page')

@section('title', 'Editar Usuário')

@section('content_header')

<div class="usuario-page-header">
    <div class="usuario-header-left">
        <div class="usuario-header-icon">
            <i class="fas fa-user-edit"></i>
        </div>
        <div>
            <h1>Editar Usuário</h1>
            <div class="usuario-header-subtitle">
                Atualize as informações de <strong>{{ $user->nome }}</strong>.
            </div>
        </div>
    </div>

    <div class="usuario-header-status">
        @if($user->ativo)
            <span class="badge badge-success">
                <i class="fas fa-check-circle mr-1"></i> Ativo
            </span>
        @else
            <span class="badge badge-danger">
                <i class="fas fa-ban mr-1"></i> Inativo
            </span>
        @endif
    </div>
</div>

@stop


@section('content')

    @if ($errors->any())

        <div class="card card-outline card-danger">

            <div class="card-body">

                <strong>
                    Não foi possível atualizar o usuário.
                </strong>

                <ul class="mb-0 mt-2">

                    @foreach ($errors->all() as $error)

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        </div>

    @endif


    <div class="card">

        <div class="card-body">

            <form
                action="{{ route('users.update', $user) }}"
                method="POST"
            >

                @csrf

                @method('PUT')


                {{-- ========================================================= --}}
                {{-- ID COLABORADOR                                               --}}
                {{-- ========================================================= --}}

                <input
                    type="hidden"
                    name="id_colab"
                    id="id_colab"
                    value="{{ old('id_colab', $user->id_colab) }}"
                >


                <div class="mt-2">

                    @if(!empty($user->id_colab))

                        <span class="badge badge-success">

                            Vinculado a colaborador (SIM)

                        </span>

                    @else

                        <span class="badge badge-danger">

                            Não vinculado a colaborador (NÃO)

                        </span>

                    @endif

                </div>


                {{-- ========================================================= --}}
                {{-- BUSCA COLABORADOR                                            --}}
                {{-- ========================================================= --}}

                <div class="form-group mt-3">

                    <label>

                        Buscar Colaborador

                    </label>


                    <input
                        type="text"
                        id="busca_colaborador"
                        class="form-control"
                        placeholder="Digite o nome ou CPF..."
                        autocomplete="off"
                    >


                    <div
                        id="resultado_colaboradores"
                        class="list-group"
                    >

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- NOME / LOGIN                                                 --}}
                {{-- ========================================================= --}}

                <div class="row">

                    <div class="form-group col-md-6">

                        <label>

                            Nome

                        </label>


                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            class="form-control"
                            value="{{ old('nome', $user->nome) }}"
                            readonly
                            required
                        >

                    </div>


                    <div class="form-group col-md-6">

                        <label>

                            Login

                        </label>


                        <input
                            type="text"
                            name="login"
                            id="login"
                            class="form-control"
                            value="{{ old('login', $user->login) }}"
                            readonly
                            required
                        >

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- EMAIL                                                        --}}
                {{-- ========================================================= --}}

                <div class="row">

                    <div class="form-group col-md-6">

                        <label>

                            E-mail

                        </label>


                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            placeholder="usuario@email.com"
                        >

                    </div>

                {{-- ========================================================= --}}
                {{-- CARGO (CBO)                                                  --}}
                {{-- ========================================================= --}}


                     <div class="form-group col-md-6">

                        <label>
                            Cargo (CBO)
                        </label>

                        <input
                            type="text"
                            class="form-control"
                            value="{{ $cargoCbo ? $cargoCbo->codigo . ' - ' . $cargoCbo->descricao : '' }}"
                            readonly
                        >

                    </div>

                </div>


           


                {{-- ========================================================= --}}
                {{-- UNIDADE                                                      --}}
                {{-- ========================================================= --}}

                <input
                    type="hidden"
                    name="idunidade"
                    id="idunidade"
                    value="{{ old('idunidade', $unidade_lotacao) }}"
                >


                <div class="form-group">

                    <label>

                        Unidade

                    </label>


                    <select
                        id="idunidade_view"
                        class="form-control"
                        disabled
                    >

                        @foreach($unidades as $unidade)

                            <option
                                value="{{ $unidade->idunidade }}"
                                {{
                                    (old('idunidade') ?? $user->idunidade)
                                    == $unidade->idunidade
                                    ? 'selected'
                                    : ''
                                }}
                            >

                                {{ $unidade->unidade }}

                            </option>

                        @endforeach

                    </select>

                </div>


                
                <div class="form-group mt-3 sis20-unidades-picker">
                    <label for="sis20-busca-unidades">Unidades adicionais autorizadas</label>
                    <div class="sis20-unidades-box">
                        <div class="sis20-unidades-search">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="text" id="sis20-busca-unidades" class="form-control" placeholder="Pesquisar unidade..." autocomplete="off">
                            <button type="button" class="btn btn-light btn-sm" id="sis20-limpar-busca" title="Limpar pesquisa" aria-label="Limpar pesquisa"><i class="fas fa-times"></i></button>
                        </div>
                        <div class="sis20-unidades-actions">
                            <button type="button" class="btn btn-outline-primary btn-sm" id="sis20-selecionar-resultados"><i class="fas fa-check-double mr-1"></i>Selecionar resultados</button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="sis20-limpar-selecao"><i class="far fa-square mr-1"></i>Limpar seleção</button>
                            <span class="sis20-unidades-contador" id="sis20-unidades-contador" aria-live="polite">0 selecionadas</span>
                        </div>
                        <div class="sis20-unidades-lista" id="sis20-unidades-lista">
                            @foreach ($unidades as $unidade)
                                <label class="sis20-unidade-item" data-nome="{{ mb_strtolower($unidade->unidade) }}">
                                    <input type="checkbox" name="unidades[]" value="{{ $unidade->idunidade }}" {{ in_array((int) $unidade->idunidade, array_map('intval', old('unidades', $unidadesSelecionadas ?? [])), true) ? 'checked' : '' }}>
                                    <span class="sis20-unidade-icone"><i class="fas fa-building" aria-hidden="true"></i></span>
                                    <span class="sis20-unidade-nome">{{ $unidade->unidade }}</span>
                                    <span class="sis20-unidade-check"><i class="fas fa-check-circle" aria-hidden="true"></i></span>
                                </label>
                            @endforeach
                            <div class="sis20-unidades-vazio" id="sis20-unidades-vazio" style="display:none;">Nenhuma unidade encontrada.</div>
                        </div>
                    </div>
                    <small class="form-text text-muted">Marque todas as unidades em que este usuário poderá atuar. A unidade de lotação acima continua sendo a padrão e será autorizada automaticamente.</small>
                    @error('unidades')<span class="text-danger">{{ $message }}</span>@enderror
                    @error('unidades.*')<span class="text-danger">{{ $message }}</span>@enderror
                </div>

                <hr>


                {{-- ========================================================= --}}

                {{-- SENHA                                                        --}}
                {{-- ========================================================= --}}

                <h5 class="mb-3">

                    <i class="fas fa-lock mr-1"></i>

                    Redefinir Senha

                </h5>


                <div class="row">

                    <div class="form-group col-md-6">

                        <label>

                            Nova Senha

                        </label>


                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            autocomplete="new-password"
                        >

                    </div>


                    <div class="form-group col-md-6">

                        <label>

                            Confirmar Senha

                        </label>


                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            autocomplete="new-password"
                        >

                    </div>

                </div>


                <div class="alert alert-info mt-3 mb-0">

                    <i class="fas fa-info-circle mr-1"></i>

                    <strong>Atenção:</strong>
                    se você informar uma nova senha, o usuário será obrigado
                    a realizar a troca da senha no próximo acesso.

                    <br>

                    A nova senha deve possuir no mínimo
                    <strong>8 caracteres</strong>.

                    <br>

                    Se não quiser alterar a senha, deixe os dois campos vazios.

                </div>


                <hr>


                {{-- ========================================================= --}}
                {{-- CARGOS                                                       --}}
                {{-- ========================================================= --}}

                <h5 class="mb-3">

                    <i class="fas fa-user-tag mr-1"></i>

                    Atribuir Cargos

                </h5>


                <div class="row">

                    @forelse($roles as $role)

                        <div class="col-12 col-md-6 col-lg-4 mb-2">

                            <div class="custom-control custom-checkbox">

                                <input
                                    type="checkbox"
                                    name="roles[]"
                                    value="{{ $role->id }}"
                                    class="custom-control-input"
                                    id="role_{{ $role->id }}"
                                    {{
                                        $user->hasRole($role->name)
                                        ? 'checked'
                                        : ''
                                    }}
                                >


                                <label
                                    class="custom-control-label"
                                    for="role_{{ $role->id }}"
                                >

                                    {{ $role->name }}

                                </label>

                            </div>

                        </div>

                    @empty

                        <div class="col-12">

                            <span class="text-muted">

                                Nenhum cargo disponível.

                            </span>

                        </div>

                    @endforelse

                </div>


                <hr>


                {{-- ========================================================= --}}
                {{-- VISÕES DO DASHBOARD                                         --}}
                {{-- ========================================================= --}}

                <div class="mb-3">

                    <h5 class="mb-1">

                        <i class="fas fa-tachometer-alt mr-1"></i>

                        Visões do Dashboard

                    </h5>


                    <small class="text-muted">

                        Se nenhuma visão for selecionada, nenhum dashboard
                        será exibido para este usuário.

                    </small>

                </div>


                @forelse($dashboards as $modulo => $listaDashboards)

                    <div class="card card-outline card-primary mb-3">

                        <div class="card-header py-2">

                            <h6 class="mb-0 text-uppercase">

                                <i class="fas fa-layer-group mr-1"></i>

                                {{ ucfirst(str_replace('_', ' ', $modulo)) }}

                            </h6>

                        </div>


                        <div class="card-body">

                            <div class="row">

                                @foreach($listaDashboards as $dashboard)

                                    <div class="col-12 col-md-6 col-lg-4 mb-3">

                                        <div class="custom-control custom-checkbox">

                                            <input
                                                type="checkbox"
                                                name="dashboards[]"
                                                value="{{ $dashboard->id }}"
                                                class="custom-control-input"
                                                id="dashboard_{{ $dashboard->id }}"
                                                {{
                                                    in_array(
                                                        $dashboard->id,
                                                        old(
                                                            'dashboards',
                                                            $dashboardsSelecionados
                                                        )
                                                    )
                                                    ? 'checked'
                                                    : ''
                                                }}
                                            >


                                            <label
                                                class="custom-control-label"
                                                for="dashboard_{{ $dashboard->id }}"
                                            >

                                                <strong>

                                                    @if($dashboard->icone)

                                                        <i
                                                            class="{{ $dashboard->icone }} mr-1"
                                                        ></i>

                                                    @endif

                                                    {{ $dashboard->nome }}

                                                </strong>


                                                @if($dashboard->descricao)

                                                    <small class="d-block text-muted mt-1">

                                                        {{ $dashboard->descricao }}

                                                    </small>

                                                @endif

                                            </label>

                                        </div>

                                    </div>

                                @endforeach

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="text-muted mb-3">

                        Nenhuma visão de Dashboard cadastrada.

                    </div>

                @endforelse


                <hr>


                {{-- ========================================================= --}}
                {{-- STATUS DO USUÁRIO                                          --}}
                {{-- ========================================================= --}}

                {{-- <h5 class="mb-3">

                    <i class="fas fa-toggle-on mr-1"></i>

                    Status do Usuário

                </h5> --}}


                <div class="form-group">

                    <div class="custom-control custom-switch">

                        <input
                            type="checkbox"
                            name="ativo"
                            class="custom-control-input"
                            id="ativo"
                            value="1"
                            {{
                                old('ativo', $user->ativo)
                                ? 'checked'
                                : ''
                            }}
                        >


                        <label
                            class="custom-control-label"
                            for="ativo"
                        >

                            Usuário Ativo

                        </label>

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- BOTÕES                                                       --}}
                {{-- ========================================================= --}}

                <div class="d-flex flex-column flex-sm-row justify-content-between">

                    <a
                        href="{{ route('users.index') }}"
                        class="btn btn-secondary mb-2 mb-sm-0"
                    >

                        <i class="fas fa-arrow-left"></i>

                        Cancelar

                    </a>


                    <button
                        type="submit"
                        class="btn btn-warning"
                    >

                        <i class="fas fa-save"></i>

                        Salvar Alterações

                    </button>

                </div>


            </form>

        </div>

    </div>

@stop


{{-- ========================================================= --}}
{{-- CSS                                                         --}}
{{-- ========================================================= --}}

@section('css')

<style>
    /* =========================================================
       SIS20 — EDITAR USUÁRIO
       Padrão visual moderno, compacto e responsivo.
       Somente apresentação — lógica/rotas/JS preservados.
       ========================================================= */

    .usuario-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        margin: 0 0 11px;
        padding: 0;
    }

    .usuario-header-left {
        min-width: 0;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .usuario-header-icon {
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border-radius: 9px;
        background: #fff4d6;
        color: #d97706;
        font-size: 18px;
    }

    .usuario-page-header h1 {
        margin: 0;
        color: #172554;
        font-size: 24px !important;
        font-weight: 700;
        line-height: 1.2;
    }

    .usuario-header-subtitle {
        margin-top: 3px;
        color: #64748b;
        font-size: 12px !important;
        line-height: 1.4;
    }

    .usuario-header-subtitle strong {
        font-weight: 700;
        color: #475569;
    }

    .usuario-header-status {
        flex: 0 0 auto;
    }

    .usuario-header-status .badge {
        display: inline-flex;
        align-items: center;
        gap: 4px;
        padding: 5px 8px;
        border-radius: 5px;
        font-size: 11px !important;
        line-height: 1.2;
        font-weight: 700;
    }

    /* Card principal */
    .usuario-page-header + .card {
        margin: 0;
        border: 1px solid #dbe5ee;
        border-top: 3px solid #f0ad00;
        border-radius: 9px;
        background: #fff;
        box-shadow: 0 4px 14px rgba(15, 23, 42, .06);
        overflow: hidden;
    }

    .usuario-page-header + .card > .card-body {
        padding: 15px 17px 16px;
        background: #f8fafc;
    }

    /* Área de erro */
    .card-outline.card-danger {
        margin-bottom: 10px;
        border: 1px solid #f0c7cc;
        border-top: 3px solid #dc3545;
        border-radius: 8px;
        box-shadow: 0 2px 7px rgba(220, 53, 69, .06);
    }

    .card-outline.card-danger .card-body {
        padding: 10px 12px;
        color: #842029;
        font-size: 12px !important;
        line-height: 1.45;
        background: #fff;
    }

    .card-outline.card-danger .card-body strong {
        font-size: 13px !important;
    }

    .card-outline.card-danger ul {
        margin-top: 6px !important;
        padding-left: 18px;
        margin-bottom: 0;
    }

    /* Labels e campos */
    .usuario-page-header + .card .form-group {
        margin-bottom: 10px;
    }

    .usuario-page-header + .card label {
        display: block;
        margin-bottom: 5px;
        color: #334155;
        font-size: 12px !important;
        font-weight: 700;
        line-height: 1.3;
    }

    .usuario-page-header + .card .form-control {
        min-height: 38px;
        height: 38px;
        padding: 7px 10px;
        border: 1px solid #cbd7e3;
        border-radius: 6px;
        background: #fff;
        color: #1e293b;
        font-size: 12px !important;
        line-height: 1.4;
        box-shadow: inset 0 1px 2px rgba(15, 23, 42, .025);
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    .usuario-page-header + .card .form-control:hover {
        border-color: #aebdcb;
    }

    .usuario-page-header + .card .form-control:focus {
        border-color: #4d9bea;
        box-shadow: 0 0 0 3px rgba(13, 110, 253, .09);
        outline: none;
    }

    .usuario-page-header + .card .form-control[readonly],
    .usuario-page-header + .card .form-control:disabled,
    .usuario-page-header + .card select.form-control:disabled {
        background: #f1f5f9;
        color: #475569;
        opacity: 1;
    }

    /* Busca de colaborador */
    #busca_colaborador {
        border-color: #b8c8d8;
    }

    #resultado_colaboradores {
        position: relative;
        z-index: 1050;
        margin-top: 4px;
        border-radius: 7px;
        overflow: hidden;
        box-shadow: 0 6px 18px rgba(15, 23, 42, .12);
    }

    .select-colaborador {
        padding: 9px 11px;
        border-color: #e1e7ee;
        color: #334155;
        font-size: 12px !important;
        line-height: 1.35;
        cursor: pointer;
        transition: background .12s ease, color .12s ease;
    }

    .select-colaborador strong {
        font-size: 12.5px !important;
    }

    .select-colaborador small {
        font-size: 11px !important;
    }

    .select-colaborador:hover {
        background: #e8f3ff;
        color: #173b68;
    }

    .lista-vazia {
        padding: 9px 11px;
        color: #64748b;
        font-size: 11px !important;
    }

    /* Badges de vínculo */
    .usuario-page-header + .card .mt-2 .badge {
        padding: 4px 7px;
        border-radius: 5px;
        font-size: 11px !important;
        line-height: 1.2;
        font-weight: 700;
    }

    /* Separadores */
    .usuario-page-header + .card hr {
        margin: 14px 0;
        border-top: 1px solid #dfe7ee;
    }

    /* Títulos de seção */
    .usuario-page-header + .card h5 {
        display: flex;
        align-items: center;
        gap: 7px;
        margin: 0 0 10px !important;
        padding: 8px 10px;
        border-left: 3px solid #0d6efd;
        border-radius: 6px;
        background: #eef4fb;
        color: #173b68;
        font-size: 15px !important;
        line-height: 1.25;
        font-weight: 700;
    }

    .usuario-page-header + .card h5 i {
        color: #0d6efd;
        font-size: 13px !important;
    }

    /* Cards de dashboard */
    .usuario-page-header + .card .card-outline.card-primary {
        margin-bottom: 10px !important;
        border: 1px solid #dbe5ee;
        border-top: 3px solid #0d6efd;
        border-radius: 8px;
        background: #fff;
        box-shadow: 0 2px 7px rgba(15, 23, 42, .04);
        overflow: hidden;
    }

    .usuario-page-header + .card .card-outline.card-primary > .card-header {
        min-height: 43px;
        padding: 9px 11px;
        background: linear-gradient(90deg, #edf5ff 0%, #fff 100%);
        border-bottom: 1px solid #e1e9f1;
    }

    .usuario-page-header + .card .card-outline.card-primary > .card-header h6 {
        margin: 0;
        color: #173b68;
        font-size: 11.5px !important;
        line-height: 1.25;
        font-weight: 700;
    }

    .usuario-page-header + .card .card-outline.card-primary > .card-body {
        padding: 11px 12px;
        background: #fff;
    }

    /* Checkboxes */
    .usuario-page-header + .card .custom-control {
        min-height: 30px;
    }

    .usuario-page-header + .card .custom-control-label {
        color: #334155;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 600;
        cursor: pointer;
    }

    .usuario-page-header + .card .custom-control-label strong {
        font-size: 12.5px !important;
    }

    .usuario-page-header + .card .custom-control-label small {
        display: block;
        margin-top: 2px;
        color: #64748b;
        font-size: 11px !important;
        line-height: 1.35;
        font-weight: 400;
    }

    /* Aviso senha */
    .usuario-page-header + .card .alert-info {
        margin-top: 8px !important;
        padding: 9px 11px;
        border: 1px solid #bfe3ef;
        border-left: 3px solid #17a2b8;
        border-radius: 6px;
        background: #eef9fc;
        color: #3f5962;
        font-size: 11px !important;
        line-height: 1.45;
    }

    .usuario-page-header + .card .alert-info strong {
        font-size: 11.5px !important;
    }

    /* Switch */
    .usuario-page-header + .card .custom-switch {
        min-height: 34px;
        padding-left: 2.25rem;
    }

    .usuario-page-header + .card .custom-switch .custom-control-label {
        font-size: 12px !important;
        font-weight: 700;
        padding-top: 2px;
    }

    /* Área de ações — padrão: ações à direita */
    .usuario-page-header + .card form > .d-flex:last-child {
        justify-content: flex-end !important;
        align-items: center;
        gap: 7px;
        margin-top: 2px;
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn {
        min-height: 36px;
        min-width: 110px;
        padding: 7px 14px;
        margin: 0 !important;
        border: 0;
        border-radius: 6px;
        font-size: 12px !important;
        line-height: 1.35;
        font-weight: 700;
        box-shadow: 0 2px 5px rgba(15, 23, 42, .08);
        transition: transform .12s ease, box-shadow .12s ease;
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn i {
        margin-right: 4px;
        font-size: 13px !important;
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn:hover {
        transform: translateY(-1px);
        box-shadow: 0 4px 9px rgba(15, 23, 42, .12);
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn-secondary {
        background: #64748b;
        border-color: #64748b;
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn-warning {
        background: #ffc107;
        border-color: #ffc107;
        color: #212529;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {

        .usuario-page-header {
            align-items: flex-start;
        }

        .usuario-header-left {
            align-items: flex-start;
        }

        .usuario-header-icon {
            width: 36px;
            height: 36px;
            flex-basis: 36px;
            font-size: 17px;
        }

        .usuario-page-header h1 {
            font-size: 24px !important;
        }

        .usuario-header-subtitle {
            font-size: 12px !important;
        }

        .usuario-header-status {
            display: none;
        }

        .usuario-page-header + .card > .card-body {
            padding: 11px 10px;
        }

        .usuario-page-header + .card .card-outline.card-primary > .card-body {
            padding: 9px;
        }

        .usuario-page-header + .card form > .d-flex:last-child {
            flex-direction: column;
            align-items: stretch;
        }

        .usuario-page-header + .card form > .d-flex:last-child .btn {
            width: 100%;
        }
    }

/* Seletor de múltiplas unidades SIS20 */
.sis20-unidades-picker .sis20-unidades-box{border:1px solid #d7e2ee;border-radius:9px;background:#fff;padding:10px;}
.sis20-unidades-picker .sis20-unidades-search{display:flex;align-items:center;gap:8px;border:1px solid #cbd7e5;border-radius:7px;padding:0 9px;background:#fff;}
.sis20-unidades-picker .sis20-unidades-search>i{color:#64748b;font-size:12px;}
.sis20-unidades-picker .sis20-unidades-search .form-control{height:35px!important;border:0!important;box-shadow:none!important;padding-left:0;background:transparent;min-width:0;}
.sis20-unidades-picker .sis20-unidades-search .btn{border:0;background:transparent;color:#64748b;padding:4px 6px;}
.sis20-unidades-picker .sis20-unidades-actions{display:flex;align-items:center;gap:7px;flex-wrap:wrap;padding:9px 0;}
.sis20-unidades-picker .sis20-unidades-actions .btn{font-size:11px;border-radius:6px;}
.sis20-unidades-picker .sis20-unidades-contador{margin-left:auto;color:#64748b;font-size:11px;font-weight:700;}
.sis20-unidades-picker .sis20-unidades-lista{max-height:245px;overflow-y:auto;border:1px solid #e1e8f0;border-radius:7px;padding:4px;}
.sis20-unidades-picker .sis20-unidade-item{display:flex!important;align-items:center;gap:10px;margin:0!important;padding:9px 10px;border-radius:6px;border:1px solid transparent;cursor:pointer;transition:background .12s,border-color .12s;}
.sis20-unidades-picker .sis20-unidade-item:hover{background:#f4f8fd;}
.sis20-unidades-picker .sis20-unidade-item.is-selected{background:#e8f3ff;border-color:#c6e0ff;color:#174a83;}
.sis20-unidades-picker .sis20-unidade-item input[type=checkbox]{width:15px;height:15px;flex:0 0 15px;margin:0;accent-color:#007bff;}
.sis20-unidades-picker .sis20-unidade-icone{width:25px;height:25px;display:flex;align-items:center;justify-content:center;border-radius:6px;background:#eef2f7;color:#64748b;flex:0 0 25px;}
.sis20-unidades-picker .sis20-unidade-item.is-selected .sis20-unidade-icone{background:#d3e8ff;color:#0875df;}
.sis20-unidades-picker .sis20-unidade-nome{font-size:12px;font-weight:500;line-height:1.35;flex:1;min-width:0;}
.sis20-unidades-picker .sis20-unidade-check{color:#0875df;display:none;}
.sis20-unidades-picker .sis20-unidade-item.is-selected .sis20-unidade-check{display:inline-block;}
.sis20-unidades-picker .sis20-unidades-vazio{padding:16px 10px;text-align:center;color:#64748b;font-size:12px;}
@media(max-width:575.98px){.sis20-unidades-picker .sis20-unidades-actions .btn{flex:1 1 auto}.sis20-unidades-picker .sis20-unidades-contador{width:100%;margin-left:0}}

</style>

@stop


@section('js')

<script>

document
    .getElementById('busca_colaborador')
    .addEventListener('input', function () {

        let q = this.value;


        if (q.length < 3) {

            document
                .getElementById('resultado_colaboradores')
                .innerHTML = '';

            return;

        }


        fetch(
            "{{ url('/colaboradores/search') }}?q=" +
            encodeURIComponent(q)
        )

        .then(response => response.json())

        .then(data => {

            let lista = '';


            if (data.length === 0) {

                lista = `

                    <div class="list-group-item lista-vazia">

                        Nenhum colaborador encontrado

                    </div>

                `;

            } else {

                data.forEach(item => {

                    lista += `

                        <div
                            class="list-group-item select-colaborador"
                            data-id="${item.id_colab}"
                            data-nome="${item.nome}"
                            data-cpf="${item.cpf ?? ''}"
                            data-email="${item.email ?? ''}"
                            data-unidade="${item.id_unidade_exercicio ?? ''}"
                        >

                            <strong>

                                ${item.nome}

                            </strong>

                            <br>

                            <small>

                                CPF: ${item.cpf ?? '---'}

                            </small>

                        </div>

                    `;

                });

            }


            document
                .getElementById('resultado_colaboradores')
                .innerHTML = lista;

        })

        .catch(() => {

            document
                .getElementById('resultado_colaboradores')
                .innerHTML = '';

        });

    });


document.addEventListener('click', function (event) {

    let elemento = event.target.closest(
        '.select-colaborador'
    );


    if (!elemento) {

        return;

    }


    document
        .getElementById('id_colab')
        .value = elemento.dataset.id;


    document
        .getElementById('nome')
        .value = elemento.dataset.nome;


    document
        .getElementById('login')
        .value = elemento.dataset.cpf;


    document
        .getElementById('email')
        .value = elemento.dataset.email;


    document
        .getElementById('idunidade')
        .value = elemento.dataset.unidade;


    document
        .getElementById('idunidade_view')
        .value = elemento.dataset.unidade;


    document
        .getElementById('resultado_colaboradores')
        .innerHTML = '';


    document
        .getElementById('busca_colaborador')
        .value = '';

});

</script>


<script>
document.addEventListener('DOMContentLoaded', function () {
    const root = document.querySelector('.sis20-unidades-picker');
    if (!root) return;

    const search = root.querySelector('#sis20-busca-unidades');
    const clearSearch = root.querySelector('#sis20-limpar-busca');
    const selectResults = root.querySelector('#sis20-selecionar-resultados');
    const clearSelection = root.querySelector('#sis20-limpar-selecao');
    const counter = root.querySelector('#sis20-unidades-contador');
    const empty = root.querySelector('#sis20-unidades-vazio');
    const items = Array.from(root.querySelectorAll('.sis20-unidade-item'));

    function refresh() {
        const query = (search.value || '').trim().toLocaleLowerCase();
        let visible = 0;
        let selected = 0;
        items.forEach(function (item) {
            const checkbox = item.querySelector('input[type="checkbox"]');
            const matches = item.dataset.nome.includes(query);
            item.style.display = matches ? 'flex' : 'none';
            if (matches) visible++;
            item.classList.toggle('is-selected', checkbox.checked);
            if (checkbox.checked) selected++;
        });
        counter.textContent = selected + (selected === 1 ? ' selecionada' : ' selecionadas');
        empty.style.display = visible ? 'none' : 'block';
    }

    search.addEventListener('input', refresh);
    clearSearch.addEventListener('click', function () { search.value = ''; refresh(); search.focus(); });
    selectResults.addEventListener('click', function () {
        const query = (search.value || '').trim().toLocaleLowerCase();
        items.forEach(function (item) {
            if (item.dataset.nome.includes(query)) item.querySelector('input[type="checkbox"]').checked = true;
        });
        refresh();
    });
    clearSelection.addEventListener('click', function () {
        items.forEach(function (item) { item.querySelector('input[type="checkbox"]').checked = false; });
        refresh();
    });
    items.forEach(function (item) {
        item.querySelector('input[type="checkbox"]').addEventListener('change', refresh);
    });
    refresh();
});
</script>

@stop