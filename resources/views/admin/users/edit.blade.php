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
       VISUAL MODERNO E COMPACTO
       Somente apresentação. Nenhuma regra de negócio/JS alterada.
       ========================================================= */

    .usuario-page-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: -4px 0 14px;
        padding: 2px 2px 0;
    }

    .usuario-header-left {
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 0;
    }

    .usuario-header-icon {
        width: 42px;
        height: 42px;
        border-radius: 11px;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #fff3cd;
        color: #f0ad00;
        font-size: 19px;
        flex: 0 0 42px;
    }

    .usuario-page-header h1 {
        margin: 0;
        font-size: 24px;
        line-height: 1.15;
        font-weight: 600;
        color: #172033;
    }

    .usuario-header-subtitle {
        margin-top: 3px;
        font-size: 12px;
        color: #6c757d;
    }

    .usuario-header-status .badge {
        padding: 7px 10px;
        border-radius: 7px;
        font-size: 11px;
        font-weight: 600;
    }

    /* Card principal */
    .usuario-page-header + .card {
        border: 1px solid #e2e8f0;
        border-top: 3px solid #ffc107;
        border-radius: 9px;
        box-shadow: 0 3px 12px rgba(15, 23, 42, .06);
        overflow: visible;
    }

    .usuario-page-header + .card > .card-body {
        padding: 18px 20px;
    }

    /* Campos */
    .form-group {
        margin-bottom: 13px;
    }

    .form-group label {
        margin-bottom: 5px;
        font-size: 12px;
        font-weight: 600;
        color: #263449;
    }

    .form-control,
    select.form-control {
        height: 36px;
        border: 1px solid #d7dee8;
        border-radius: 6px;
        font-size: 13px;
        color: #263449;
        box-shadow: none;
        transition: border-color .15s ease, box-shadow .15s ease;
    }

    textarea.form-control {
        height: auto;
    }

    .form-control:focus {
        border-color: #80bdff;
        box-shadow: 0 0 0 2px rgba(0,123,255,.08);
    }

    .form-control[readonly],
    .form-control:disabled,
    select.form-control:disabled {
        background: #f7f9fc;
        color: #4b5563;
        opacity: 1;
    }

    /* Busca */
    #busca_colaborador {
        border-color: #b9c7d8;
        padding-left: 12px;
    }

    #resultado_colaboradores {
        margin-top: 4px;
        border-radius: 7px;
        overflow: hidden;
        box-shadow: 0 5px 16px rgba(15, 23, 42, .12);
        position: relative;
        z-index: 1050;
    }

    .select-colaborador {
        cursor: pointer;
        padding: 9px 12px;
        border-color: #e5eaf0;
        font-size: 12px;
        transition: background .12s ease, color .12s ease;
    }

    .select-colaborador:hover {
        background: #007bff;
        color: #fff;
    }

    .select-colaborador small {
        font-size: 11px;
    }

    .lista-vazia {
        padding: 10px 12px;
        color: #999;
        font-size: 12px;
    }

    /* Separadores e títulos de seção */
    .usuario-page-header + .card hr {
        margin: 17px 0;
        border-top: 1px solid #edf0f4;
    }

    .usuario-page-header + .card h5 {
        display: flex;
        align-items: center;
        gap: 5px;
        margin-bottom: 11px !important;
        padding: 8px 10px;
        border-radius: 6px;
        background: #f5f8fc;
        color: #263449;
        font-size: 13px;
        font-weight: 600;
    }

    /* Cards de dashboards */
    .usuario-page-header + .card .card-outline {
        margin-bottom: 10px !important;
        border: 1px solid #dfe6ef;
        border-radius: 7px;
        box-shadow: none;
        overflow: hidden;
    }

    .usuario-page-header + .card .card-outline .card-header {
        padding: 8px 11px;
        background: #f7f9fc;
        border-bottom: 1px solid #e5eaf0;
    }

    .usuario-page-header + .card .card-outline .card-header h6 {
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        margin: 0;
    }

    .usuario-page-header + .card .card-outline .card-body {
        padding: 11px 12px;
    }

    .usuario-page-header + .card .custom-control {
        min-height: 28px;
        padding-top: 2px;
    }

    .usuario-page-header + .card .custom-control-label {
        font-size: 12px;
        line-height: 1.35;
        cursor: pointer;
    }

    .usuario-page-header + .card .custom-control-label small {
        font-size: 10px;
        line-height: 1.2;
    }

    /* Switch */
    .usuario-page-header + .card .custom-switch {
        padding-left: 2.25rem;
    }

    .usuario-page-header + .card .custom-switch .custom-control-label {
        font-size: 12px;
        font-weight: 600;
    }

    /* Alert da senha */
    .usuario-page-header + .card .alert-info {
        margin-top: 8px !important;
        padding: 9px 12px;
        border-radius: 6px;
        font-size: 11px;
        line-height: 1.45;
    }

    /* Rodapé de ações */
    .usuario-page-header + .card form > .d-flex:last-child {
        align-items: center;
        gap: 8px;
    }

    .usuario-page-header + .card form > .d-flex:last-child .btn {
        min-height: 36px;
        padding: 7px 13px;
        border-radius: 6px;
        font-size: 12px;
        font-weight: 600;
    }

    /* Erros */
    .card-outline.card-danger {
        border-radius: 7px;
        margin-bottom: 12px;
    }

    .card-outline.card-danger .card-body {
        padding: 11px 14px;
        font-size: 12px;
    }

    /* Responsivo */
    @media (max-width: 767.98px) {
        .usuario-page-header {
            align-items: flex-start;
        }

        .usuario-page-header h1 {
            font-size: 20px;
        }

        .usuario-header-status {
            display: none;
        }

        .usuario-page-header + .card > .card-body {
            padding: 14px;
        }

        .usuario-page-header + .card .card-outline .card-body {
            padding: 10px;
        }
    }

    @media (max-width: 575.98px) {
        .usuario-page-header {
            gap: 8px;
        }

        .usuario-header-icon {
            width: 38px;
            height: 38px;
            flex-basis: 38px;
            font-size: 17px;
        }

        .usuario-header-subtitle {
            font-size: 11px;
        }

        .form-group {
            margin-bottom: 10px;
        }
    }
</style>

@stop


{{-- ========================================================= --}}
{{-- JS                                                          --}}
{{-- ========================================================= --}}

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

@stop