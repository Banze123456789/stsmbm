@extends('adminlte::page')

@section('title', 'Novo Usuário')

@section('content_header')

    <div class="novo-usuario-header">
        <div class="novo-usuario-title">
            <div class="novo-usuario-icon">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <h1 class="mb-0">Novo Usuário</h1>
                <small>Cadastre um novo usuário no sistema</small>
            </div>
        </div>
        <a href="{{ route('users.index') }}" class="btn btn-light btn-voltar-top">
            <i class="fas fa-arrow-left mr-1"></i>
            Voltar para a lista
        </a>
    </div>

@stop


@section('content')

    @if ($errors->any())

        <div class="card card-outline card-danger">

            <div class="card-body">

                <strong>Não foi possível cadastrar o usuário.</strong>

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


    <div class="card novo-usuario-form-card">

        <div class="card-body">

            <form
                action="{{ route('users.store') }}"
                method="POST"
            >

                @csrf


                {{-- ========================================================= --}}
                {{-- BUSCA COLABORADOR                                           --}}
                {{-- ========================================================= --}}

                <input
                    type="hidden"
                    name="id_colab"
                    id="id_colab"
                    value="{{ old('id_colab') }}"
                >


                <div class="form-group">

                    <label>

                        Buscar Colaborador

                    </label>


                    <input
                        type="text"
                        id="busca_colaborador"
                        class="form-control"
                        placeholder="Digite nome ou CPF..."
                        autocomplete="off"
                    >


                    <div
                        id="resultado_colaboradores"
                        class="list-group"
                    >

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- NOME / LOGIN                                                --}}
                {{-- ========================================================= --}}

                <div class="row">

                    <div class="form-group col-md-6">

                        <label>

                            Nome Completo

                        </label>


                        <input
                            type="text"
                            name="nome"
                            id="nome"
                            class="form-control"
                            value="{{ old('nome') }}"
                            readonly
                            required
                        >

                    </div>


                    <div class="form-group col-md-6">

                        <label>

                            Login (CPF)

                        </label>


                        <input
                            type="text"
                            name="login"
                            id="login"
                            class="form-control"
                            value="{{ old('login') }}"
                            readonly
                            required
                        >

                    </div>

                </div>


                {{-- ========================================================= --}}
                {{-- EMAIL                                                       --}}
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
                            value="{{ old('email') }}"
                            placeholder="usuario@email.com"
                        >

                    </div>


                {{-- ========================================================= --}}
                {{-- CARGO (CBO)                                               --}}
                {{-- ========================================================= --}}

                    
                    <div class="form-group col-md-6">

                        <label>
                            Cargo (CBO)
                        </label>

                        <input
                            type="text"
                            id="cargo_cbo"
                            class="form-control"
                            value="{{ old('cargo_cbo') }}"
                            readonly
                        >

                    </div>

                </div>


             


                {{-- ========================================================= --}}
                {{-- UNIDADE                                                     --}}
                {{-- ========================================================= --}}

                <input
                    type="hidden"
                    name="idunidade"
                    id="idunidade"
                    value="{{ old('idunidade') }}"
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

                        <option value="">

                            Selecione uma unidade

                        </option>


                        @foreach ($unidades as $unidade)

                            <option
                                value="{{ $unidade->idunidade }}"
                                {{
                                    old('idunidade') == $unidade->idunidade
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

                {{-- SENHA                                                       --}}
                {{-- ========================================================= --}}

                <h5 class="mb-3">

                    <i class="fas fa-lock mr-1"></i>

                    Senha

                </h5>


                <div class="row">

                    <div class="form-group col-md-6">

                        <label>

                            Senha

                        </label>


                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            autocomplete="new-password"
                            required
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
                            required
                        >

                    </div>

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
                                        in_array(
                                            $role->id,
                                            old('roles', [])
                                        )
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
                                                        old('dashboards', [])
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
                        class="btn btn-primary"
                    >

                        <i class="fas fa-save"></i>

                        Novo Usuário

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
/* ============================================================
   NOVO USUÁRIO — VISUAL MODERNO E COMPACTO
   Somente apresentação. Formulário, rotas e JS permanecem intactos.
   ============================================================ */
.novo-usuario-header {
    display:flex;
    align-items:center;
    justify-content:space-between;
    gap:20px;
    padding:10px 14px;
    margin:-8px -6px 14px;
    border:1px solid #dbe7f5;
    border-top:3px solid #007bff;
    border-radius:10px;
    background:linear-gradient(135deg,#f8fbff 0%,#eef6ff 100%);
    box-shadow:0 2px 10px rgba(0,74,173,.07);
}
.novo-usuario-title{display:flex;align-items:center;gap:12px;min-width:0}
.novo-usuario-icon{width:44px;height:44px;display:flex;align-items:center;justify-content:center;border-radius:11px;background:#007bff;color:#fff;font-size:20px;box-shadow:0 4px 10px rgba(0,123,255,.22)}
.novo-usuario-title h1{font-size:24px;font-weight:700;color:#173b73;line-height:1.1}
.novo-usuario-title small{display:block;margin-top:3px;color:#71809a;font-size:12px}
.btn-voltar-top{border:1px solid #d4dfec!important;color:#31435d!important;font-weight:600;border-radius:8px;padding:8px 13px;white-space:nowrap;background:#fff!important}
.btn-voltar-top:hover{background:#f2f7fc!important;border-color:#b9cbe0!important}

.novo-usuario-form-card{ }
.novo-usuario-form-card .card-body{padding:16px!important}
.novo-usuario-form-card .form-group{margin-bottom:12px}
.novo-usuario-form-card label{font-size:12px;font-weight:700;color:#243b61;margin-bottom:5px}
.novo-usuario-form-card .form-control,
.novo-usuario-form-card select.form-control{height:38px;border:1px solid #d4dfec;border-radius:7px;background:#fff;font-size:12px;color:#31435d;box-shadow:none;transition:.15s ease}
.novo-usuario-form-card .form-control:focus{border-color:#69aaf7;box-shadow:0 0 0 3px rgba(0,123,255,.08)}
.novo-usuario-form-card .form-control[readonly],
.novo-usuario-form-card select.form-control:disabled{background:#f4f7fb;color:#667893;opacity:1}
#busca_colaborador{height:40px;padding-left:14px;font-size:12px;border:1px solid #8fc2ff;box-shadow:0 0 0 3px rgba(0,123,255,.06)}
#resultado_colaboradores{margin-top:5px;border:1px solid #dbe5f0;border-radius:7px;box-shadow:0 5px 16px rgba(20,52,90,.10)}
.select-colaborador{padding:9px 12px!important;font-size:12px;border:0!important;border-bottom:1px solid #edf1f6!important}
.select-colaborador:last-child{border-bottom:0!important}
.select-colaborador:hover{background:#007bff!important;color:#fff!important}
.select-colaborador small{font-size:11px}

/* O card principal passa a parecer uma área de formulário moderna */
.novo-usuario-form-card{border:1px solid #dbe5f0!important;border-radius:10px!important;box-shadow:0 2px 12px rgba(28,55,90,.06)!important;background:#fff}
.novo-usuario-form-card > .card-body > hr{border:0;border-top:1px solid #e7edf5;margin:16px 0}
.novo-usuario-form-card h5{font-size:15px!important;font-weight:700;color:#173b73;margin-bottom:10px!important}
.novo-usuario-form-card h5 i{color:#007bff}

/* Blocos de cargos e dashboards */
.novo-usuario-form-card .custom-control{min-height:38px;padding:9px 10px 9px 34px;border:1px solid #e1e8f1;border-radius:7px;background:#fbfdff;transition:.15s ease}
.novo-usuario-form-card .custom-control:hover{border-color:#8ec3ff;background:#f3f8ff}
.novo-usuario-form-card .custom-control-label{font-size:12px;font-weight:600;color:#304766;cursor:pointer}
.novo-usuario-form-card .custom-control-label::before,
.novo-usuario-form-card .custom-control-label::after{top:10px}
.novo-usuario-form-card .card.card-outline.card-primary{border:1px solid #dce7f4!important;border-top:2px solid #007bff!important;border-radius:8px!important;box-shadow:none!important;margin-bottom:10px!important}
.novo-usuario-form-card .card.card-outline.card-primary .card-header{padding:9px 12px!important;background:#f5f9ff;border-bottom:1px solid #e5edf6}
.novo-usuario-form-card .card.card-outline.card-primary .card-header h6{font-size:12px!important;color:#17427d}
.novo-usuario-form-card .card.card-outline.card-primary .card-body{padding:10px 12px!important}
.novo-usuario-form-card .card.card-outline.card-primary .col-12.col-md-6.col-lg-4{margin-bottom:7px!important}
.novo-usuario-form-card .card.card-outline.card-primary .custom-control{height:100%}

/* Botões finais */
.novo-usuario-form-card .btn{border-radius:7px;font-weight:600;font-size:12px;padding:8px 15px}
.novo-usuario-form-card .btn-primary{box-shadow:0 3px 8px rgba(0,123,255,.18)}
.novo-usuario-form-card .btn-secondary{background:#6c757d;border-color:#6c757d}

@media(max-width:767.98px){
    .novo-usuario-header{align-items:flex-start;flex-direction:column;margin:0 0 12px;padding:10px}
    .novo-usuario-title h1{font-size:20px}
    .btn-voltar-top{width:100%;text-align:center}
    .novo-usuario-form-card .card-body{padding:12px!important}
}

    #resultado_colaboradores {

        margin-top: 5px;

        border-radius: 6px;

        overflow: hidden;

        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.15);

        position: relative;

        z-index: 1050;

    }


    .select-colaborador {

        cursor: pointer;

        padding: 10px;

    }


    .select-colaborador:hover {

        background-color: #007bff;

        color: #fff;

    }


    .lista-vazia {

        padding: 10px;

        color: #999;

    }


    @media (max-width: 575.98px) {

        .card-body {

            padding: 15px;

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
                            data-codigo-cbo="${item.codigo ?? ''}"
                            data-descricao-cbo="${item.cbo_descricao ?? ''}"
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


    const codigoCbo = elemento.dataset.codigoCbo || '';
    const descricaoCbo = elemento.dataset.descricaoCbo || '';

    document
        .getElementById('cargo_cbo')
        .value = codigoCbo
            ? `${codigoCbo} - ${descricaoCbo}`
            : '';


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