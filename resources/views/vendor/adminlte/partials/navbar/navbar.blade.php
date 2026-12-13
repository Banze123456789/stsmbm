@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

@php
    $user = Auth::user();

    $logout_url = route('logout');

    // Perfil do usuário: usa diretamente a rota existente no SIS20.
    // Mantém o link independente das configurações de URL do AdminLTE.
    $profile_url = route('perfil');

    // Logout permanece com o comportamento original do AdminLTE.
    if (config('adminlte.use_route_url', false)) {
        $logout_url = route('logout');
    } else {
        $logout_url = url('logout');
    }

    $unidade = $user->unidade ?? null;

    $unidadeNome = $user->unidade_nome
        ?? ($unidade->nome ?? null);
@endphp



<nav class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand') }}
    {{ config('adminlte.classes_topnav', '') }}"
    id="sis20-navbar"
    style="height:64px;">

    {{-- Navbar left links --}}
    <ul class="navbar-nav">

        {{-- Left sidebar toggler link --}}
        @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

        {{-- UNIDADE ATIVA: seletor visual com pesquisa, mantendo a rota de troca existente --}}
        @php
            $usuarioNavbar = Auth::user();
            $unidadesNavbar = $usuarioNavbar
                ? $usuarioNavbar->unidadesPermitidas()->where('unidades.apagado', 0)->orderBy('unidades.unidade')->get()
                : collect();
            $unidadeAtivaNavbar = (int) session('idunidade', $usuarioNavbar->idunidade ?? 0);
            $unidadeAtivaRegistroNavbar = $unidadesNavbar->firstWhere('idunidade', $unidadeAtivaNavbar);
        @endphp

        @if($usuarioNavbar && $unidadesNavbar->isNotEmpty())
            <li class="nav-item dropdown sis20-unidade-menu d-flex align-items-center pl-2">
                @if($unidadesNavbar->count() > 1)
                    <a href="#"
                       class="nav-link dropdown-toggle sis20-unidade-trigger"
                       id="sis20-unidade-dropdown"
                       data-toggle="dropdown"
                       aria-haspopup="true"
                       aria-expanded="false"
                       title="Selecionar unidade"
                       style="display:flex;align-items:center;gap:8px;">
                        <i class="fas fa-hospital-alt" aria-hidden="true"></i>
                        <span class="sis20-unidade-nome-atual">{{ $unidadeAtivaRegistroNavbar->unidade ?? $unidadesNavbar->first()->unidade }}</span>
                        <i class="fas fa-chevron-down sis20-unidade-seta" aria-hidden="true"></i>
                    </a>

                    <div class="dropdown-menu dropdown-menu-left sis20-unidade-dropdown" aria-labelledby="sis20-unidade-dropdown">
                        <div class="sis20-unidade-dropdown-titulo">Selecionar Unidade</div>
                        <div class="sis20-unidade-pesquisa-wrap">
                            <i class="fas fa-search" aria-hidden="true"></i>
                            <input type="search" class="form-control sis20-unidade-pesquisa" id="sis20-unidade-pesquisa" placeholder="Pesquisar unidade..." autocomplete="off" aria-label="Pesquisar unidades">
                        </div>

                        <form method="POST" action="{{ route('unidade.trocar') }}" id="sis20-form-trocar-unidade">
                            @csrf
                            <input type="hidden" name="idunidade" id="sis20-unidade-selecionada" value="{{ $unidadeAtivaNavbar }}">
                            <div class="sis20-unidade-lista" id="sis20-unidade-lista">
                                @foreach($unidadesNavbar as $unidadeNavbar)
                                    <button type="submit"
                                            class="sis20-unidade-opcao {{ (int) $unidadeAtivaNavbar === (int) $unidadeNavbar->idunidade ? 'is-ativa' : '' }}"
                                            data-unidade-id="{{ $unidadeNavbar->idunidade }}"
                                            data-unidade-nome="{{ mb_strtolower($unidadeNavbar->unidade) }}"
                                            {{ (int) $unidadeAtivaNavbar === (int) $unidadeNavbar->idunidade ? 'aria-current="true"' : '' }}>
                                        <span class="sis20-unidade-icone"><i class="fas fa-hospital-alt" aria-hidden="true"></i></span>
                                        <span class="sis20-unidade-opcao-texto">
                                            <span class="sis20-unidade-opcao-nome">{{ $unidadeNavbar->unidade }}</span>
                                            @if((int) $unidadeAtivaNavbar === (int) $unidadeNavbar->idunidade)
                                                <small>Unidade atual</small>
                                            @endif
                                        </span>
                                        @if((int) $unidadeAtivaNavbar === (int) $unidadeNavbar->idunidade)
                                            <i class="fas fa-check sis20-unidade-check" aria-hidden="true"></i>
                                        @endif
                                    </button>
                                @endforeach
                                <div class="sis20-unidade-sem-resultados" id="sis20-unidade-sem-resultados" style="display:none;">Nenhuma unidade encontrada.</div>
                            </div>
                        </form>
                        <div class="sis20-unidade-rodape">Você tem acesso a {{ $unidadesNavbar->count() }} {{ $unidadesNavbar->count() === 1 ? 'unidade' : 'unidades' }}.</div>
                    </div>
                @else
                    <span class="nav-link sis20-unidade-trigger sis20-unidade-somente-leitura">
                        <i class="fas fa-hospital-alt" aria-hidden="true"></i>
                        <span class="sis20-unidade-nome-atual">{{ $unidadesNavbar->first()->unidade }}</span>
                    </span>
                @endif
            </li>
        @endif

        {{-- SIS20: acesso rápido ao plantão, ao lado da unidade ativa --}}
        {{-- SIS20: acesso rápido ao plantão dos analistas --}}
        <li class="nav-item sis20-plantao-navbar-item d-flex align-items-center">
            <a href="{{ url('/ti/plantao-analistas') }}"
               class="btn btn-primary btn-sm sis20-plantao-navbar-link"
               title="Visualizar analistas de suporte de plantão"
               aria-label="Analistas de Suporte de Plantão">
                <i class="fas fa-headset mr-1" aria-hidden="true"></i>
                <span>Analistas de Suporte de Plantão</span>
            </a>
        </li>

        {{-- Configured left links --}}
        @each(
            'adminlte::partials.navbar.menu-item',
            $adminlte->menu('navbar-left'),
            'item'
        )

        {{-- Custom left links --}}
        @yield('content_top_nav_left')

    </ul>


    {{-- Navbar right links --}}
    <ul class="navbar-nav ml-auto">

        {{-- Custom right links --}}
        @yield('content_top_nav_right')


        {{-- ====================================================== --}}
        {{-- SIS20 - USUÁRIOS ONLINE --}}
        {{-- ====================================================== --}}

        @include('adminlte::partials.navbar.menu-item-online-users')



        {{-- ====================================================== --}}
        {{-- NOTIFICAÇÕES DO SISTEMA --}}
        {{-- ====================================================== --}}

        <li class="nav-item dropdown sis20-notificacoes-menu">
            <a
                href="#"
                class="nav-link dropdown-toggle"
                id="sis20-notificacoes-toggle"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
                title="Notificações"
                style="display:flex !important; align-items:center !important; justify-content:center !important; height:64px !important; min-width:48px !important; padding:0 12px !important;"
            >
                <i class="fas fa-bell sis20-notificacoes-icone" aria-hidden="true"></i>
                <span
                    id="sis20-notificacoes-contador"
                    class="badge badge-danger navbar-badge d-none"
                >0</span>
            </a>

            <div
                class="dropdown-menu dropdown-menu-right sis20-notificacoes-dropdown"
                aria-labelledby="sis20-notificacoes-toggle"
            >
                <div class="dropdown-header d-flex justify-content-between align-items-center">
                    <span>Notificações</span>
                    <button
                        type="button"
                        class="btn btn-link btn-sm p-0"
                        id="sis20-notificacoes-ler-todas"
                    >
                        Marcar todas como lidas
                    </button>
                </div>
                <div id="sis20-notificacoes-lista">
                    <div class="dropdown-item text-muted text-center">
                        Carregando...
                    </div>
                </div>
            </div>
        </li>

        {{-- ====================================================== --}}
        {{-- TELA CHEIA --}}
        {{-- ====================================================== --}}

        <li class="nav-item sis20-fullscreen-menu">
            <a
                href="#"
                class="nav-link"
                id="sis20-fullscreen-toggle"
                title="Tela cheia"
                aria-label="Tela cheia"
                style="display:flex !important; align-items:center !important; justify-content:center !important; height:64px !important; min-width:48px !important; padding:0 12px !important;"
            >
                <i class="fas fa-expand-arrows-alt" id="sis20-fullscreen-icon" aria-hidden="true"></i>
            </a>
        </li>


        {{-- ====================================================== --}}
        {{-- SELETOR DE TEMA --}}
        {{-- ====================================================== --}}

        <li class="nav-item dropdown sis20-theme-menu">

            <a
                href="#"
                class="nav-link dropdown-toggle"
                data-toggle="dropdown"
                aria-haspopup="true"
                aria-expanded="false"
                title="Tema"
            >
                <i
                    class="fas fa-adjust"
                    id="sis20-theme-icon">
                </i>
            </a>


            <div
                class="dropdown-menu dropdown-menu-right sis20-theme-dropdown"
            >

                <a
                    href="#"
                    class="dropdown-item sis20-theme-option"
                    data-theme="light"
                >
                    <i class="fas fa-sun mr-2"></i>
                    Light

                    <i
                        class="fas fa-check ml-auto sis20-theme-check"
                        data-check="light">
                    </i>
                </a>


                <a
                    href="#"
                    class="dropdown-item sis20-theme-option"
                    data-theme="dark"
                >
                    <i class="fas fa-moon mr-2"></i>
                    Dark

                    <i
                        class="fas fa-check ml-auto sis20-theme-check"
                        data-check="dark">
                    </i>
                </a>


                <a
                    href="#"
                    class="dropdown-item sis20-theme-option"
                    data-theme="auto"
                >
                    <i class="fas fa-desktop mr-2"></i>
                    Auto

                    <i
                        class="fas fa-check ml-auto sis20-theme-check"
                        data-check="auto">
                    </i>
                </a>

            </div>

        </li>


        {{-- Configured right links --}}
        @each(
            'adminlte::partials.navbar.menu-item',
            $adminlte->menu('navbar-right'),
            'item'
        )


        {{-- ======================================================
             RELÓGIO
             ====================================================== --}}

        <li
            class="nav-item d-none d-md-flex align-items-center"
        >

            <span
                id="relogio"
                class="nav-link"
            >

                <i class="far fa-clock"></i>

                <span id="relogio-text"></span>

            </span>

        </li>


        {{-- ======================================================
             USUÁRIO
             ====================================================== --}}

        @if($user)

            <li
                class="nav-item dropdown user-menu"
                id="sis20-user-menu"
            >

                <a
                    href="#"
                    class="nav-link dropdown-toggle"
                    data-toggle="dropdown"
                    aria-expanded="false"
                >

                    {{-- FOTO --}}

                    <img
                        src="{{ !empty($user->foto)
                            ? asset('storage/'.$user->foto)
                            : asset('assets/img/avatar.png') }}"

                        alt="avatar"

                        class="sis20-user-avatar"
                    >


                    {{-- NOME + UNIDADE --}}

                    <span
                        class="sis20-user-info d-none d-md-flex"
                    >

                        <span
                            class="sis20-user-name"
                        >
                            {{ $user->nome ?? $user->name }}
                        </span>


                        @if($unidadeNome)

                            <span
                                class="sis20-user-unit"
                            >
                                {{ $unidadeNome }}
                            </span>

                        @endif

                    </span>

                </a>


                {{-- ==================================================
                     DROPDOWN
                     ================================================== --}}

                <ul
                    class="dropdown-menu dropdown-menu-lg dropdown-menu-right sis20-user-dropdown"
                >

                    {{-- CABEÇALHO --}}

                    <li>

                        <div
                            class="sis20-user-dropdown-header"
                        >

                            <img
                                src="{{ !empty($user->foto)
                                    ? asset('storage/'.$user->foto)
                                    : asset('assets/img/avatar.png') }}"

                                alt="avatar"
                            >


                            <div
                                class="sis20-user-dropdown-name"
                            >
                                {{ $user->nome ?? $user->name }}
                            </div>


                            @if($unidadeNome)

                                <div
                                    class="sis20-user-dropdown-unit"
                                >
                                    {{ $unidadeNome }}
                                </div>

                            @endif

                        </div>

                    </li>


                    {{-- PERFIL --}}

                    <li>

                        <a
                            href="{{ route('perfil') }}"
                            class="sis20-user-dropdown-link"
                        >

                            <i class="fas fa-user mr-2"></i>

                            Perfil

                        </a>

                    </li>


                    {{-- SAIR --}}

                    <li>

                        <a
                            href="#"

                            class="sis20-user-dropdown-link sis20-logout-link"

                            onclick="
                                event.preventDefault();
                                document.getElementById('logout-form').submit();
                            "
                        >

                            <i class="fas fa-sign-out-alt mr-2"></i>

                            Sair

                        </a>

                    </li>


                    {{-- LOGOUT FORM --}}

                    <form
                        id="logout-form"
                        action="{{ $logout_url }}"
                        method="POST"
                        style="display:none;"
                    >

                        @csrf

                    </form>

                </ul>

            </li>

        @endif





        {{-- Right sidebar toggler link --}}
        @if($layoutHelper->isRightSidebarEnabled())

            @include(
                'adminlte::partials.navbar.menu-item-right-sidebar-toggler'
            )

        @endif

    </ul>

</nav>


<style>
    .sis20-unidade-menu { position: relative; }
    .sis20-unidade-trigger {
        display: flex !important;
        align-items: center;
        gap: 8px;
        max-width: 280px;
        min-height: 38px;
        padding: 8px 12px !important;
        border: 1px solid rgba(255,255,255,.42);
        border-radius: 5px;
        color: #fff !important;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.2;
        white-space: nowrap;
    }
    .sis20-unidade-trigger:hover,
    .sis20-unidade-trigger:focus { color: #fff !important; background: rgba(255,255,255,.10); }
    .sis20-unidade-trigger .sis20-unidade-nome-atual { overflow: hidden; text-overflow: ellipsis; }
    .sis20-unidade-seta { font-size: 10px; margin-left: 1px; }
    .sis20-unidade-somente-leitura { border-color: transparent; }
    .sis20-unidade-dropdown {
        width: 300px;
        max-width: calc(100vw - 24px);
        padding: 12px;
        margin-top: 7px;
        border: 1px solid #dbe3ec;
        border-radius: 7px;
        box-shadow: 0 8px 24px rgba(15, 23, 42, .18);
        color: #172033;
        white-space: normal;
    }
    .sis20-unidade-dropdown-titulo { padding: 0 2px 10px; font-size: 13px; font-weight: 700; color: #172033; }
    .sis20-unidade-pesquisa-wrap { position: relative; margin-bottom: 8px; }
    .sis20-unidade-pesquisa-wrap > .fa-search { position: absolute; top: 11px; left: 11px; z-index: 1; color: #64748b; font-size: 12px; }
    .sis20-unidade-pesquisa { height: 34px; padding: 6px 10px 6px 30px; border-color: #dbe3ec; border-radius: 5px; font-size: 12px; box-shadow: none; }
    .sis20-unidade-pesquisa:focus { border-color: #80bdff; box-shadow: 0 0 0 2px rgba(0,123,255,.10); }
    .sis20-unidade-lista { max-height: 255px; overflow-y: auto; border: 1px solid #e2e8f0; border-radius: 5px; }
    .sis20-unidade-opcao { display: flex; align-items: center; gap: 10px; width: 100%; min-height: 48px; padding: 8px 10px; border: 0; border-bottom: 1px solid #edf1f5; background: #fff; color: #263449; text-align: left; cursor: pointer; }
    .sis20-unidade-opcao:last-of-type { border-bottom: 0; }
    .sis20-unidade-opcao:hover { background: #f3f7fc; }
    .sis20-unidade-opcao.is-ativa { background: #e8f2ff; color: #1559a6; }
    .sis20-unidade-icone { display: flex; flex: 0 0 22px; align-items: center; justify-content: center; color: #71839a; font-size: 17px; }
    .sis20-unidade-opcao.is-ativa .sis20-unidade-icone { color: #1874d1; }
    .sis20-unidade-opcao-texto { display: flex; flex: 1; min-width: 0; flex-direction: column; gap: 2px; }
    .sis20-unidade-opcao-nome { overflow-wrap: anywhere; font-size: 12px; font-weight: 600; line-height: 1.3; }
    .sis20-unidade-opcao-texto small { color: #1874d1; font-size: 10px; line-height: 1.2; }
    .sis20-unidade-check { margin-left: auto; color: #1874d1; font-size: 16px; }
    .sis20-unidade-rodape { padding: 10px 2px 0; color: #64748b; font-size: 11px; }
    .sis20-unidade-sem-resultados { padding: 14px 8px; color: #64748b; font-size: 12px; text-align: center; }
    @media (max-width: 575.98px) {
        .sis20-unidade-trigger { max-width: 185px; padding: 7px 8px !important; gap: 6px; }
        .sis20-unidade-dropdown { position: absolute; left: 0; }
    }
</style>
<script>
(function () {
    'use strict';
    var pesquisa = document.getElementById('sis20-unidade-pesquisa');
    var lista = document.getElementById('sis20-unidade-lista');
    var campoSelecionado = document.getElementById('sis20-unidade-selecionada');
    var formulario = document.getElementById('sis20-form-trocar-unidade');

    if (!pesquisa || !lista || !campoSelecionado || !formulario) return;

    pesquisa.addEventListener('input', function () {
        var termo = pesquisa.value.trim().toLocaleLowerCase();
        var opcoes = lista.querySelectorAll('.sis20-unidade-opcao');
        var visiveis = 0;

        opcoes.forEach(function (opcao) {
            var nome = opcao.getAttribute('data-unidade-nome') || '';
            var mostrar = nome.indexOf(termo) !== -1;
            opcao.style.display = mostrar ? 'flex' : 'none';
            if (mostrar) visiveis++;
        });

        var vazio = document.getElementById('sis20-unidade-sem-resultados');
        if (vazio) vazio.style.display = visiveis ? 'none' : 'block';
    });

    lista.addEventListener('click', function (evento) {
        var opcao = evento.target.closest('.sis20-unidade-opcao');
        if (!opcao) return;
        evento.preventDefault();
        campoSelecionado.value = opcao.getAttribute('data-unidade-id');
        formulario.submit();
    });
})();
</script>

<style>

    /*
    |--------------------------------------------------------------------------
    | Seletor de tema
    |--------------------------------------------------------------------------
    */

    /*
    |--------------------------------------------------------------------------
    | Tela cheia
    |--------------------------------------------------------------------------
    */

    .sis20-fullscreen-menu {
        height:64px !important;
        display:flex !important;
        align-items:center !important;
        flex-shrink:0 !important;
    }

    .sis20-fullscreen-menu > .nav-link {
        height:64px !important;
        min-width:48px !important;
        display:flex !important;
        align-items:center !important;
        justify-content:center !important;
        padding:0 12px !important;
        color:inherit !important;
    }

    #sis20-fullscreen-icon {
        font-size:20px !important;
        line-height:1 !important;
    }


    .sis20-theme-dropdown {
        min-width: 150px;
        padding: 5px 0;
    }

    .sis20-theme-option {
        display: flex;
        align-items: center;
    }

    .sis20-theme-check {
        display: none;
    }

    .sis20-theme-option.active .sis20-theme-check {
        display: inline-block;
    }


    /*
    |--------------------------------------------------------------------------
    | Navbar
    |--------------------------------------------------------------------------
    */

    #sis20-navbar {
        transition:
            background-color .2s ease,
            color .2s ease,
            border-color .2s ease;
    }


    /*
    |--------------------------------------------------------------------------
    | LIGHT
    |--------------------------------------------------------------------------
    */

    body:not(.dark-mode) #sis20-navbar {
        background-color: #fff !important;
        color: #343a40 !important;
        border-bottom: 1px solid #dee2e6;
    }


    body:not(.dark-mode) #sis20-navbar .nav-link {
        color: #343a40 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | DARK
    |--------------------------------------------------------------------------
    */

    body.dark-mode #sis20-navbar {
        background-color: #343a40 !important;
        color: #fff !important;
        border-bottom: 1px solid #4b545c;
    }


    body.dark-mode #sis20-navbar .nav-link {
        color: #fff !important;
    }


    body.dark-mode .content-wrapper {
        background-color: #343a40 !important;
        color: #fff !important;
    }


    body.dark-mode .content-header,
    body.dark-mode .content-header h1 {
        color: #fff !important;
    }


    body.dark-mode .card {
        background-color: #454d55 !important;
        color: #fff !important;
        border-color: #4f5962 !important;
    }


    body.dark-mode .card-header,
    body.dark-mode .card-footer {
        background-color: #3f474f !important;
        color: #fff !important;
        border-color: #4f5962 !important;
    }


    body.dark-mode .dropdown-menu {
        background-color: #343a40 !important;
        border-color: #4f5962 !important;
    }


    body.dark-mode .dropdown-item {
        color: #fff !important;
    }


    body.dark-mode .dropdown-item:hover {
        background-color: #454d55 !important;
        color: #fff !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Marca SIS20
    |--------------------------------------------------------------------------
    */

    body.dark-mode .brand-link {
        background-color: #343a40 !important;
        color: #fff !important;
    }



    /* ====================================================== */
    /* NOTIFICAÇÕES DO SISTEMA */
    /* ====================================================== */

    .sis20-notificacoes-menu {
        height:64px !important;
        display:flex !important;
        align-items:center !important;
        flex-shrink:0 !important;
        visibility:visible !important;
        opacity:1 !important;
    }

    .sis20-notificacoes-menu > .nav-link {
        height:64px !important;
        min-width:48px !important;
        display:flex !important;
        align-items:center !important;
        justify-content:center !important;
        padding:0 12px !important;
        visibility:visible !important;
        opacity:1 !important;
    }

    .sis20-notificacoes-menu > .nav-link {
        color:inherit !important;
    }

    .sis20-notificacoes-icone {
        display:inline-block !important;
        visibility:visible !important;
        opacity:1 !important;
        font-size:20px !important;
        line-height:1 !important;
        color:inherit !important;
        transition:transform .2s ease;
    }

    /* Contador amarelo com maior destaque visual. */
    #sis20-notificacoes-contador {
        background-color:#ffc107 !important;
        color:#212529 !important;
        border-radius:11px !important;
        min-width:19px !important;
        height:19px !important;
        line-height:19px !important;
        padding:0 6px !important;
        font-size:10px !important;
        font-weight:800 !important;
        text-align:center !important;
        box-shadow:0 1px 4px rgba(0,0,0,.25) !important;
        transform-origin:center center;
    }

    /*
     * A campainha NÃO fica animando continuamente.
     * Este efeito só é ativado pela classe
     * sis20-notificacoes-nova quando chega uma nova notificação.
     *
     * O efeito foi deixado mais chamativo:
     * - balanço mais forte da campainha;
     * - aumento de tamanho;
     * - brilho amarelo;
     * - pequeno efeito de "impacto" no botão;
     * - contador cresce e volta;
     * - contador recebe brilho durante o aviso.
     */
    .sis20-notificacoes-menu.sis20-notificacoes-nova {
        animation:sis20-notificacoes-menu-nova 1.6s ease-out;
    }

    .sis20-notificacoes-menu.sis20-notificacoes-nova .sis20-notificacoes-icone {
        animation:sis20-notificacoes-sino-novo 1.6s ease-in-out;
        transform-origin:50% 0%;
    }

    .sis20-notificacoes-menu.sis20-notificacoes-nova #sis20-notificacoes-contador {
        animation:sis20-notificacoes-contador-novo 1.6s ease-out;
    }

    /*
     * Enquanto existir pelo menos uma notificação não lida,
     * o sino continua balançando periodicamente.
     */
    .sis20-notificacoes-menu.sis20-notificacoes-pulsando .sis20-notificacoes-icone {
        animation:sis20-notificacoes-sino-pendente 2.4s ease-in-out infinite;
        transform-origin:50% 0%;
    }

    .sis20-notificacoes-menu.sis20-notificacoes-pulsando #sis20-notificacoes-contador {
        animation:sis20-notificacoes-contador-pendente 2.4s ease-in-out infinite;
    }

    @keyframes sis20-notificacoes-sino-pendente {
        0%, 58%, 100% {
            transform:rotate(0deg) scale(1);
            filter:drop-shadow(0 0 0 rgba(255,193,7,0));
        }
        5% {
            transform:rotate(24deg) scale(1.45);
            filter:drop-shadow(0 0 6px rgba(255,193,7,.95));
        }
        10% {
            transform:rotate(-24deg) scale(1.45);
            filter:drop-shadow(0 0 8px rgba(255,193,7,1));
        }
        15% {
            transform:rotate(18deg) scale(1.32);
            filter:drop-shadow(0 0 6px rgba(255,193,7,.9));
        }
        20% {
            transform:rotate(-18deg) scale(1.32);
            filter:drop-shadow(0 0 6px rgba(255,193,7,.9));
        }
        27% {
            transform:rotate(10deg) scale(1.20);
        }
        34% {
            transform:rotate(-9deg) scale(1.14);
        }
        42% {
            transform:rotate(3deg) scale(1.02);
        }
    }

    @keyframes sis20-notificacoes-contador-pendente {
        0%, 58%, 100% {
            transform:scale(1);
            box-shadow:0 1px 4px rgba(0,0,0,.25);
        }
        8% {
            transform:scale(1.28);
            box-shadow:0 0 0 3px rgba(255,193,7,.25), 0 0 10px rgba(255,193,7,.9);
        }
        18% {
            transform:scale(.96);
        }
        28% {
            transform:scale(1.12);
            box-shadow:0 0 8px rgba(255,193,7,.7);
        }
        42% {
            transform:scale(1);
        }
    }

    @keyframes sis20-notificacoes-menu-nova {
        0% {
            transform:scale(1);
        }
        12% {
            transform:scale(1.10);
        }
        24% {
            transform:scale(.96);
        }
        38% {
            transform:scale(1.06);
        }
        52% {
            transform:scale(.98);
        }
        70% {
            transform:scale(1.03);
        }
        100% {
            transform:scale(1);
        }
    }

    @keyframes sis20-notificacoes-sino-novo {
        0% {
            transform:rotate(0deg) scale(1);
            filter:drop-shadow(0 0 0 rgba(255,193,7,0));
        }
        10% {
            transform:rotate(18deg) scale(1.16);
            filter:drop-shadow(0 0 5px rgba(255,193,7,.95));
        }
        20% {
            transform:rotate(-18deg) scale(1.16);
            filter:drop-shadow(0 0 7px rgba(255,193,7,1));
        }
        30% {
            transform:rotate(14deg) scale(1.12);
            filter:drop-shadow(0 0 6px rgba(255,193,7,.95));
        }
        40% {
            transform:rotate(-14deg) scale(1.12);
            filter:drop-shadow(0 0 6px rgba(255,193,7,.95));
        }
        50% {
            transform:rotate(9deg) scale(1.08);
            filter:drop-shadow(0 0 5px rgba(255,193,7,.85));
        }
        60% {
            transform:rotate(-8deg) scale(1.06);
            filter:drop-shadow(0 0 4px rgba(255,193,7,.75));
        }
        72% {
            transform:rotate(4deg) scale(1.03);
            filter:drop-shadow(0 0 3px rgba(255,193,7,.55));
        }
        84% {
            transform:rotate(-2deg) scale(1.01);
            filter:drop-shadow(0 0 2px rgba(255,193,7,.35));
        }
        100% {
            transform:rotate(0deg) scale(1);
            filter:drop-shadow(0 0 0 rgba(255,193,7,0));
        }
    }

    @keyframes sis20-notificacoes-contador-novo {
        0% {
            transform:scale(1);
            box-shadow:0 1px 4px rgba(0,0,0,.25);
        }
        15% {
            transform:scale(1.45);
            box-shadow:
                0 0 0 4px rgba(255,193,7,.28),
                0 0 12px rgba(255,193,7,.95);
        }
        30% {
            transform:scale(.92);
            box-shadow:
                0 0 0 2px rgba(255,193,7,.20),
                0 0 8px rgba(255,193,7,.75);
        }
        45% {
            transform:scale(1.28);
            box-shadow:
                0 0 0 4px rgba(255,193,7,.25),
                0 0 12px rgba(255,193,7,.90);
        }
        65% {
            transform:scale(1.05);
            box-shadow:0 0 7px rgba(255,193,7,.60);
        }
        100% {
            transform:scale(1);
            box-shadow:0 1px 4px rgba(0,0,0,.25);
        }
    }

    .sis20-notificacoes-dropdown {
        width:360px;
        max-width:calc(100vw - 30px);
        max-height:520px;
        overflow-y:auto;
        padding:0;
    }

    .sis20-notificacao-item {
        display:block;
        white-space:normal;
        padding:10px 12px;
        border-top:1px solid rgba(0,0,0,.08);
    }

    .sis20-notificacao-item:not(.sis20-notificacao-lida) {
        font-weight:600;
    }

    .sis20-notificacao-titulo { display:block; margin-bottom:2px; }
    .sis20-notificacao-mensagem { display:block; font-size:12px; opacity:.8; }
    .sis20-notificacao-data { display:block; margin-top:4px; font-size:11px; opacity:.65; }
    .sis20-notificacao-vazia { padding:18px 12px; text-align:center; }

    body.dark-mode .sis20-notificacao-item {
        border-top-color:rgba(255,255,255,.12);
    }

    body.dark-mode .sis20-notificacao-item:hover {
        background-color:#454d55;
    }
</style>


<script>

(function () {

    /*
    |--------------------------------------------------------------------------
    | Tela cheia
    |--------------------------------------------------------------------------
    */

    const fullscreenToggle =
        document.getElementById('sis20-fullscreen-toggle');

    const fullscreenIcon =
        document.getElementById('sis20-fullscreen-icon');

    function atualizarIconeTelaCheia() {
        if (!fullscreenIcon) return;

        const emTelaCheia = !!document.fullscreenElement;

        fullscreenIcon.classList.remove(
            'fa-expand-arrows-alt',
            'fa-compress-arrows-alt'
        );

        fullscreenIcon.classList.add(
            emTelaCheia
                ? 'fa-compress-arrows-alt'
                : 'fa-expand-arrows-alt'
        );

        if (fullscreenToggle) {
            fullscreenToggle.title =
                emTelaCheia
                    ? 'Sair da tela cheia'
                    : 'Tela cheia';

            fullscreenToggle.setAttribute(
                'aria-label',
                emTelaCheia
                    ? 'Sair da tela cheia'
                    : 'Tela cheia'
            );
        }
    }

    if (fullscreenToggle) {
        fullscreenToggle.addEventListener('click', function (event) {
            event.preventDefault();

            if (!document.fullscreenElement) {
                if (document.documentElement.requestFullscreen) {
                    document.documentElement.requestFullscreen();
                }
            } else {
                if (document.exitFullscreen) {
                    document.exitFullscreen();
                }
            }
        });
    }

    document.addEventListener(
        'fullscreenchange',
        atualizarIconeTelaCheia
    );

    atualizarIconeTelaCheia();


    const STORAGE_KEY = 'sis20-theme';


    function getSystemTheme() {

        return window.matchMedia(
            '(prefers-color-scheme: dark)'
        ).matches
            ? 'dark'
            : 'light';

    }


    function getSavedTheme() {

        const saved =
            localStorage.getItem(STORAGE_KEY);

        if (
            saved === 'light' ||
            saved === 'dark' ||
            saved === 'auto'
        ) {
            return saved;
        }

        return 'auto';

    }


    function applyTheme(theme) {

        const finalTheme =
            theme === 'auto'
                ? getSystemTheme()
                : theme;


        document.body.classList.toggle(
            'dark-mode',
            finalTheme === 'dark'
        );


        /*
        |--------------------------------------------------------------------------
        | Ícone
        |--------------------------------------------------------------------------
        */

        const icon =
            document.getElementById(
                'sis20-theme-icon'
            );


        if (icon) {

            icon.classList.remove(
                'fa-adjust',
                'fa-sun',
                'fa-moon'
            );


            if (theme === 'light') {

                icon.classList.add(
                    'fa-sun'
                );

            } else if (theme === 'dark') {

                icon.classList.add(
                    'fa-moon'
                );

            } else {

                icon.classList.add(
                    'fa-adjust'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Opção selecionada
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll(
                '.sis20-theme-option'
            )
            .forEach(function (option) {

                option.classList.toggle(
                    'active',
                    option.dataset.theme === theme
                );

            });

    }


    /*
    |--------------------------------------------------------------------------
    | Clique nas opções
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll(
            '.sis20-theme-option'
        )
        .forEach(function (option) {

            option.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();


                    const theme =
                        this.dataset.theme;


                    localStorage.setItem(
                        STORAGE_KEY,
                        theme
                    );


                    applyTheme(theme);

                }
            );

        });


    /*
    |--------------------------------------------------------------------------
    | Auto
    |--------------------------------------------------------------------------
    */

    if (window.matchMedia) {

        const media =
            window.matchMedia(
                '(prefers-color-scheme: dark)'
            );


        const updateAuto =
            function () {

                if (
                    localStorage.getItem(STORAGE_KEY)
                    === 'auto'
                ) {

                    applyTheme('auto');

                }

            };


        if (media.addEventListener) {

            media.addEventListener(
                'change',
                updateAuto
            );

        } else if (media.addListener) {

            media.addListener(
                updateAuto
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Inicialização
    |--------------------------------------------------------------------------
    */

    applyTheme(
        getSavedTheme()
    );

})();

</script>

<style>
/* Novas melhorias: relógio e usuário — sem alterar a altura do navbar */
#relogio {

    height:64px !important;

    display:flex !important;

    align-items:center !important;

    white-space:nowrap;

    padding:0 12px !important;

    margin:0 !important;

    font-size:14px !important;

    font-weight:600 !important;

    line-height:1 !important;

    color:#6c757d !important;
}

#relogio i {

    font-size:15px !important;

    margin-right:5px;
}

#sis20-user-menu {

    height:64px !important;

    min-height:64px !important;

    display:flex !important;

    align-items:center !important;

    margin:0 !important;

    padding:0 !important;
}

#sis20-user-menu > .nav-link {

    height:64px !important;

    min-height:64px !important;

    display:flex !important;

    align-items:center !important;

    padding:0 12px 0 8px !important;

    margin:0 !important;

    background:#fff;

    line-height:1 !important;
}

.sis20-user-avatar {

    width:56px !important;

    height:56px !important;

    min-width:56px !important;

    min-height:56px !important;

    max-width:56px !important;

    max-height:56px !important;

    object-fit:cover !important;

    border-radius:50% !important;

    display:block !important;

    flex-shrink:0 !important;

    margin:0 10px 0 0 !important;

    padding:0 !important;
}

.sis20-user-info {

    height:56px !important;

    display:flex !important;

    flex-direction:column !important;

    justify-content:center !important;

    white-space:nowrap;

    margin:0 !important;

    padding:0 !important;

    line-height:1.15 !important;
}

.sis20-user-name {

    font-size:12px;

    font-weight:700;

    color:#343a40;

    line-height:1.15;
}

.sis20-user-unit {

    font-size:10px;

    color:#007bff;

    font-weight:600;

    margin-top:3px;

    line-height:1;
}

.sis20-user-dropdown {

    width:320px;

    padding:0 !important;

    margin-top:0 !important;

    border:0 !important;

    box-shadow:
        0 4px 15px rgba(0,0,0,.20);

    border-radius:
        0 0 6px 6px;

    overflow:hidden;
}

.sis20-user-dropdown-header {

    background:#007bff;

    color:#fff;

    padding:20px;

    text-align:center;
}

.sis20-user-dropdown-header img {

    width:90px;

    height:90px;

    object-fit:cover;

    border-radius:50%;

    border:4px solid #fff;

    box-shadow:
        0 2px 6px rgba(0,0,0,.20);
}

.sis20-user-dropdown-name {

    font-size:17px;

    font-weight:600;

    margin-top:10px;
}

.sis20-user-dropdown-unit {

    font-size:13px;

    font-weight:600;

    margin-top:4px;
}

.sis20-user-dropdown-link {

    display:block;

    padding:15px 20px;

    color:#343a40;

    border-bottom:1px solid #e9ecef;

    font-size:15px;
}

.sis20-logout-link {

    color:#dc3545 !important;

    border-bottom:0;
}
</style>


<style>
/* ==========================================================
   AJUSTES FINAIS — NÃO ALTERA A ESTRUTURA DO NAVBAR
   ========================================================== */

#sis20-navbar {
    height:64px !important;
    min-height:64px !important;
    max-height:64px !important;
    box-sizing:border-box !important;
    padding-top:0 !important;
    padding-bottom:0 !important;
}

#sis20-navbar > .navbar-nav {
    height:64px !important;
    min-height:64px !important;
    display:flex !important;
    align-items:center !important;
    margin-top:0 !important;
    margin-bottom:0 !important;
}

#sis20-navbar .nav-item {
    height:64px !important;
    display:flex !important;
    align-items:center !important;
}

/* Ícone de tema maior */
.sis20-theme-menu {
    height:64px !important;
    display:flex !important;
    align-items:center !important;
}

.sis20-theme-menu > .nav-link {
    height:64px !important;
    display:flex !important;
    align-items:center !important;
    justify-content:center !important;
    padding:0 12px !important;
}

#sis20-theme-icon {
    font-size:21px !important;
    line-height:1 !important;
}

/* Relógio visível e maior */
#relogio {
    height:64px !important;
    display:flex !important;
    align-items:center !important;
    white-space:nowrap !important;
    padding:0 12px !important;
    margin:0 !important;
    font-size:14px !important;
    font-weight:600 !important;
    line-height:1 !important;
}

#relogio i {
    font-size:16px !important;
    margin-right:6px !important;
}

#relogio-text {
    display:inline !important;
    visibility:visible !important;
    opacity:1 !important;
    white-space:nowrap !important;
}

/* Usuário permanece dentro dos 64px */
#sis20-user-menu,
#sis20-user-menu > .nav-link {
    height:64px !important;
    min-height:64px !important;
}

.sis20-user-avatar {
    width:56px !important;
    height:56px !important;
    min-width:56px !important;
    min-height:56px !important;
    max-width:56px !important;
    max-height:56px !important;
    object-fit:cover !important;
}
</style>



<style>
/*
|--------------------------------------------------------------------------
| AJUSTE MOBILE — NAVBAR
|--------------------------------------------------------------------------
| Corrige somente a apresentação do navbar no celular.
| A estrutura e a lógica existentes permanecem intactas.
|--------------------------------------------------------------------------
*/

@media (max-width: 767.98px) {

    html,
    body {
        overflow-x: hidden !important;
    }

    #sis20-navbar {
        width: 100% !important;
        max-width: 100% !important;
        min-width: 0 !important;
        box-sizing: border-box !important;
    }

    #sis20-navbar > .navbar-nav {
        min-width: 0 !important;
        flex-wrap: nowrap !important;
    }

    #sis20-navbar > .navbar-nav:first-child {
        flex: 1 1 auto !important;
        min-width: 0 !important;
    }

    #sis20-navbar > .navbar-nav.ml-auto {
        flex: 0 0 auto !important;
        min-width: 0 !important;
        margin-left: auto !important;
        flex-wrap: nowrap !important;
    }

    #sis20-navbar .nav-item {
        flex-shrink: 0 !important;
    }

    /* Evita sobreposição do nome ao lado da foto no celular. */
    #sis20-navbar .sis20-user-info {
        display: none !important;
    }

    /* Respeita o d-none d-md-flex do relógio no celular. */
    #sis20-navbar #relogio {
        display: none !important;
    }

    #sis20-navbar .sis20-user-avatar {
        flex-shrink: 0 !important;
    }

    #sis20-navbar #sis20-user-menu {
        position: relative !important;
        flex-shrink: 0 !important;
    }

    /* Mantém o dropdown dentro da largura da tela. */
    #sis20-navbar #sis20-user-menu .sis20-user-dropdown {
        position: fixed !important;
        top: 64px !important;
        right: 0 !important;
        left: auto !important;
        width: 320px !important;
        max-width: calc(100vw - 12px) !important;
        margin: 0 !important;
        box-sizing: border-box !important;
    }
}
</style>

<script>
(function () {

    let horaServidor = new Date(
        "{{ now()->format('Y/m/d H:i:s') }}"
    );

    function atualizarRelogio()
    {
        horaServidor.setSeconds(
            horaServidor.getSeconds() + 1
        );

        const data = horaServidor
            .toLocaleDateString('pt-BR');

        const hora = horaServidor
            .getHours()
            .toString()
            .padStart(2, '0');

        const minuto = horaServidor
            .getMinutes()
            .toString()
            .padStart(2, '0');

        const segundo = horaServidor
            .getSeconds()
            .toString()
            .padStart(2, '0');

        const relogio =
            document.getElementById('relogio-text');

        if (relogio) {

            relogio.textContent =
                data + ' ' +
                hora + ':' +
                minuto + ':' +
                segundo;
        }
    }

    atualizarRelogio();

    setInterval(
        atualizarRelogio,
        1000
    );

})();
</script>


<style>
/* Ajuste único: remove o fundo branco atrás da foto no Dark */
body.dark-mode #sis20-user-menu > .nav-link {
    background:#343a40 !important;
}
</style>


<style>
/* Ajustes solicitados — somente nome do usuário e Perfil no Dark */
body.dark-mode .sis20-user-name {
    color:#007bff !important;
}

body.dark-mode .sis20-user-dropdown-link:not(.sis20-logout-link) {
    color:#007bff !important;
}

body.dark-mode .sis20-user-dropdown-link:not(.sis20-logout-link) i {
    color:#007bff !important;
}
</style>

<script>
(function () {
    const menuNotificacoes = document.querySelector('.sis20-notificacoes-menu');
    const contador = document.getElementById('sis20-notificacoes-contador');
    const lista = document.getElementById('sis20-notificacoes-lista');
    const lerTodas = document.getElementById('sis20-notificacoes-ler-todas');

    function atualizarContador(total) {
        if (!contador) return;
        const quantidade = Number(total) || 0;
        contador.textContent = quantidade;
        contador.classList.toggle('d-none', quantidade <= 0);

        /*
         * Enquanto houver pelo menos uma notificação não lida,
         * o sino continua chamando a atenção periodicamente.
         * Ao zerar o contador, a animação para.
         */
        if (menuNotificacoes) {
            menuNotificacoes.classList.toggle(
                'sis20-notificacoes-pulsando',
                quantidade > 0
            );
        }
    }

    function esc(valor) {
        const div = document.createElement('div');
        div.textContent = valor ?? '';
        return div.innerHTML;
    }

    function data(valor) {
        if (!valor) return '';
        const d = new Date(valor);
        return Number.isNaN(d.getTime()) ? '' : d.toLocaleString('pt-BR');
    }

    function carregar() {
        if (!lista) return;
        fetch('{{ route('notificacoes.index') }}', {
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(r => { if (!r.ok) throw new Error(); return r.json(); })
        .then(dados => {
            atualizarContador(dados.nao_lidas);
            if (!dados.notificacoes || !dados.notificacoes.length) {
                lista.innerHTML = '<div class="sis20-notificacao-vazia text-muted">Nenhuma notificação nova.</div>';
                return;
            }
            lista.innerHTML = dados.notificacoes.map(n =>
                '<a href="' + (n.url ? esc(n.url) : '#') + '" class="dropdown-item sis20-notificacao-item' + (n.lida ? ' sis20-notificacao-lida' : '') + '" data-notificacao-id="' + n.id + '">' +
                '<span class="sis20-notificacao-titulo">' + esc(n.titulo) + '</span>' +
                (n.mensagem ? '<span class="sis20-notificacao-mensagem">' + esc(n.mensagem) + '</span>' : '') +
                '<span class="sis20-notificacao-data">' + esc(data(n.created_at)) + '</span></a>'
            ).join('');
        })
        .catch(() => { lista.innerHTML = '<div class="sis20-notificacao-vazia text-muted">Não foi possível carregar as notificações.</div>'; });
    }

    function adicionarNotificacao(notificacao) {
        if (!lista || !notificacao || !notificacao.id) return;

        const existente = lista.querySelector(
            '[data-notificacao-id="' + String(notificacao.id).replace(/"/g, '') + '"]'
        );

        if (existente) return;

        const item = document.createElement('a');
        item.href = notificacao.url || '#';
        item.className = 'dropdown-item sis20-notificacao-item';
        item.dataset.notificacaoId = notificacao.id;

        const titulo = document.createElement('span');
        titulo.className = 'sis20-notificacao-titulo';
        titulo.textContent = notificacao.titulo || '';
        item.appendChild(titulo);

        if (notificacao.mensagem) {
            const mensagem = document.createElement('span');
            mensagem.className = 'sis20-notificacao-mensagem';
            mensagem.textContent = notificacao.mensagem;
            item.appendChild(mensagem);
        }

        const criadoEm = document.createElement('span');
        criadoEm.className = 'sis20-notificacao-data';
        criadoEm.textContent = data(notificacao.created_at);
        item.appendChild(criadoEm);

        const vazia = lista.querySelector('.sis20-notificacao-vazia');
        if (vazia) vazia.remove();

        lista.prepend(item);
    }

    function animarNovaNotificacao() {
        const icone = document.querySelector('.sis20-notificacoes-icone');

        if (!icone || !menuNotificacoes) return;

        // Cancela uma animação anterior para garantir que uma nova
        // notificação sempre produza um novo efeito visual.
        if (icone.__sis20Animacao) {
            icone.__sis20Animacao.cancel();
        }

        if (menuNotificacoes.__sis20Animacao) {
            menuNotificacoes.__sis20Animacao.cancel();
        }

        const contadorAnimacao = contador
            ? contador.animate(
                [
                    { transform: 'scale(1)', boxShadow: '0 1px 4px rgba(0,0,0,.25)' },
                    { transform: 'scale(1.55)', boxShadow: '0 0 0 5px rgba(255,193,7,.35), 0 0 18px rgba(255,193,7,1)' },
                    { transform: 'scale(.88)', boxShadow: '0 0 0 2px rgba(255,193,7,.20), 0 0 8px rgba(255,193,7,.75)' },
                    { transform: 'scale(1.30)', boxShadow: '0 0 0 4px rgba(255,193,7,.28), 0 0 15px rgba(255,193,7,.95)' },
                    { transform: 'scale(1)', boxShadow: '0 1px 4px rgba(0,0,0,.25)' }
                ],
                { duration: 1400, easing: 'ease-out' }
            )
            : null;

        const animacaoSino = icone.animate(
            [
                { transform: 'rotate(0deg) scale(1)', filter: 'drop-shadow(0 0 0 rgba(255,193,7,0))' },
                { transform: 'rotate(24deg) scale(1.45)', filter: 'drop-shadow(0 0 7px rgba(255,193,7,1))' },
                { transform: 'rotate(-24deg) scale(1.45)', filter: 'drop-shadow(0 0 10px rgba(255,193,7,1))' },
                { transform: 'rotate(19deg) scale(1.38)', filter: 'drop-shadow(0 0 8px rgba(255,193,7,1))' },
                { transform: 'rotate(-19deg) scale(1.38)', filter: 'drop-shadow(0 0 8px rgba(255,193,7,1))' },
                { transform: 'rotate(12deg) scale(1.25)', filter: 'drop-shadow(0 0 6px rgba(255,193,7,.9))' },
                { transform: 'rotate(-10deg) scale(1.18)', filter: 'drop-shadow(0 0 5px rgba(255,193,7,.8))' },
                { transform: 'rotate(5deg) scale(1.04)', filter: 'drop-shadow(0 0 4px rgba(255,193,7,.65))' },
                { transform: 'rotate(0deg) scale(1)', filter: 'drop-shadow(0 0 0 rgba(255,193,7,0))' }
            ],
            { duration: 1500, easing: 'ease-in-out' }
        );

        icone.__sis20Animacao = animacaoSino;
        menuNotificacoes.__sis20Animacao = contadorAnimacao;

        // Mantém a classe como indicação visual durante o efeito.
        menuNotificacoes.classList.add('sis20-notificacoes-nova');

        setTimeout(function () {
            menuNotificacoes.classList.remove('sis20-notificacoes-nova');

            if (contador && Number(contador.textContent || 0) > 0) {
                menuNotificacoes.classList.add('sis20-notificacoes-pulsando');
            }
        }, 1550);
    }

    let tentativasReverb = 0;
    let reverbConectado = false;

    function conectarReverb() {
        const usuarioId = {{ (int) $user->id }};

        if (!usuarioId) {
            console.warn('Reverb: usuário autenticado não disponível.');
            return;
        }

        if (!window.Echo) {
            if (tentativasReverb < 20) {
                tentativasReverb++;
                setTimeout(conectarReverb, 250);
            } else {
                console.warn('Reverb: Echo não ficou disponível.');
            }

            return;
        }

        if (reverbConectado) {
            return;
        }

        reverbConectado = true;

        window.Echo
            .private('notificacoes.usuario.' + usuarioId)
            .listen('.notificacao.criada', function (notificacao) {
                console.log('🟢 NOTIFICAÇÃO RECEBIDA PELO REVERB:', notificacao);

                adicionarNotificacao(notificacao);

                const quantidadeAtual = Number(contador?.textContent || 0) || 0;
                atualizarContador(quantidadeAtual + 1);

                // Dispara o efeito visual diretamente no elemento da
                // campainha. Assim o efeito não depende apenas de CSS.
                animarNovaNotificacao();
            });
    }

    if (lista) {
        carregar();
        conectarReverb();
        lista.addEventListener('click', function (event) {
            const item = event.target.closest('.sis20-notificacao-item');
            if (!item) return;
            const id = item.dataset.notificacaoId;
            if (!id) return;
            event.preventDefault();
            fetch('/notificacoes/' + id + '/ler', {
                method:'POST',
                headers:{
                    'Accept':'application/json',
                    'X-Requested-With':'XMLHttpRequest',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}',
                    'Content-Type':'application/json'
                },
                body:JSON.stringify({})
            })
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(d => {
                atualizarContador(d.nao_lidas);
                item.remove();
                if (!lista.querySelector('.sis20-notificacao-item')) {
                    lista.innerHTML = '<div class="sis20-notificacao-vazia text-muted">Nenhuma notificação nova.</div>';
                }
                if (item.getAttribute('href') && item.getAttribute('href') !== '#') window.location.href = item.getAttribute('href');
            })
            .catch(() => { if (item.getAttribute('href') && item.getAttribute('href') !== '#') window.location.href = item.getAttribute('href'); });
        });
    }

    if (lerTodas) {
        lerTodas.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            fetch('{{ route('notificacoes.ler-todas') }}', {
                method:'POST',
                headers:{
                    'Accept':'application/json',
                    'X-Requested-With':'XMLHttpRequest',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}',
                    'Content-Type':'application/json'
                },
                body:JSON.stringify({})
            })
            .then(r => r.ok ? r.json() : Promise.reject())
            .then(d => { atualizarContador(d.nao_lidas); carregar(); });
        });
    }
})();
</script>



<style>
/* Link de plantão: estilos restritos ao próprio item do navbar. */
#sis20-navbar .sis20-plantao-navbar-item {
    flex: 0 0 auto;
    padding: 0 6px;
}
#sis20-navbar .sis20-plantao-navbar-link {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 32px;
    padding: 6px 10px;
    border-radius: 5px;
    font-size: 11px;
    font-weight: 600;
    line-height: 1.2;
    white-space: nowrap;
}
#sis20-navbar .sis20-plantao-navbar-link i {
    font-size: 12px;
}
@media (max-width: 1199.98px) {
    #sis20-navbar .sis20-plantao-navbar-link span {
        display: none;
    }
    #sis20-navbar .sis20-plantao-navbar-link {
        width: 34px;
        height: 32px;
        padding: 6px;
    }
    #sis20-navbar .sis20-plantao-navbar-link i {
        margin: 0 !important;
    }
}
</style>
