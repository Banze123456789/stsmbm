@inject('layoutHelper', 'JeroenNoten\LaravelAdminLte\Helpers\LayoutHelper')

<nav class="main-header navbar
    {{ config('adminlte.classes_topnav_nav', 'navbar-expand-md') }}
    {{ config('adminlte.classes_topnav', '') }}"
    id="sis20-navbar">

    <div class="{{ config('adminlte.classes_topnav_container', 'container') }}">

        {{-- Navbar brand logo --}}
        @if(config('adminlte.logo_img_xl'))
            @include('adminlte::partials.common.brand-logo-xl')
        @else
            @include('adminlte::partials.common.brand-logo-xs')
        @endif


        {{-- Navbar toggler button --}}
        <button
            class="navbar-toggler order-1"
            type="button"
            data-toggle="collapse"
            data-target="#navbarCollapse"
            aria-controls="navbarCollapse"
            aria-expanded="false"
            aria-label="Toggle navigation">

            <span class="navbar-toggler-icon"></span>

        </button>


        {{-- Navbar collapsible menu --}}
        <div
            class="collapse navbar-collapse order-3"
            id="navbarCollapse">

            {{-- Lado esquerdo: menu + unidade logada --}}
            <ul class="nav navbar-nav align-items-center">

                {{-- Left sidebar toggler link --}}
                @include('adminlte::partials.navbar.menu-item-left-sidebar-toggler')

                {{-- UNIDADE LOGADA --}}
                @php($user = Auth::user())

                @if($user)

                    @php($unidade = $user->unidade ?? null)

                    @php(
                        $unidadeNome = !empty($user->unidade_nome)
                            ? $user->unidade_nome
                            : (($unidade && isset($unidade->nome))
                                ? $unidade->nome
                                : null)
                    )

                    @if($unidadeNome)

                        <li class="nav-item d-none d-md-flex align-items-center">

                            <span
                                class="nav-link"
                                style="
                                    font-size:14px;
                                    font-weight:700;
                                    color:#007bff !important;
                                    white-space:nowrap;
                                    padding:0 12px !important;
                                "
                            >
                                {{ $unidadeNome }}
                            </span>

                        </li>

                    @endif

                @endif

                {{-- Configured left links --}}
                @each(
                    'adminlte::partials.navbar.menu-item',
                    $adminlte->menu('navbar-left'),
                    'item'
                )

                {{-- Custom left links --}}
                @yield('content_top_nav_left')

            </ul>

        </div>


        {{-- Navbar right links --}}
        <ul class="navbar-nav ml-auto order-1 order-md-3 navbar-no-expand">

            {{-- Custom right links --}}
            @yield('content_top_nav_right')


            {{-- ===================================================== --}}
            {{-- SELETOR DE TEMA --}}
            {{-- ===================================================== --}}

            <li class="nav-item dropdown sis20-theme-menu">

                <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    id="sis20-theme-toggle"
                    data-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                    title="Tema">

                    <i
                        class="fas fa-adjust"
                        id="sis20-theme-icon">
                    </i>

                </a>


                <div
                    class="dropdown-menu dropdown-menu-right sis20-theme-dropdown"
                    aria-labelledby="sis20-theme-toggle">

                    <a
                        href="#"
                        class="dropdown-item sis20-theme-option"
                        data-theme="light">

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
                        data-theme="dark">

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
                        data-theme="auto">

                        <i class="fas fa-desktop mr-2"></i>

                        Auto

                        <i
                            class="fas fa-check ml-auto sis20-theme-check"
                            data-check="auto">
                        </i>

                    </a>

                </div>

            </li>

            {{-- SIS20 - Usuários Online --}}
            @include('adminlte::partials.navbar.menu-item-online-users')
            {{-- Configured right links --}}
            @each(
                'adminlte::partials.navbar.menu-item',
                $adminlte->menu('navbar-right'),
                'item'
            )


            {{-- User menu link --}}
            @if(Auth::user())

                @if(config('adminlte.usermenu_enabled'))

                    @include(
                        'adminlte::partials.navbar.menu-item-dropdown-user-menu'
                    )

                @else

                    @include(
                        'adminlte::partials.navbar.menu-item-logout-link'
                    )

                @endif

            @endif


            {{-- Right sidebar toggler link --}}
            @if($layoutHelper->isRightSidebarEnabled())

                @include(
                    'adminlte::partials.navbar.menu-item-right-sidebar-toggler'
                )

            @endif

        </ul>

    </div>

</nav>


{{-- =============================================================== --}}
{{-- TEMA SIS20 --}}
{{-- =============================================================== --}}

<style>

    /*
    |--------------------------------------------------------------------------
    | Base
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
    | Dropdown do tema
    |--------------------------------------------------------------------------
    */

    .sis20-theme-dropdown {
        min-width: 150px;
        padding: 6px 0;
    }

    .sis20-theme-option {
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .sis20-theme-check {
        margin-left: auto !important;
        display: none;
    }

    .sis20-theme-option.active .sis20-theme-check {
        display: inline-block;
    }


    /*
    |--------------------------------------------------------------------------
    | LIGHT
    |--------------------------------------------------------------------------
    */

    body:not(.dark-mode) #sis20-navbar {
        background-color: #ffffff !important;
        color: #343a40 !important;
        border-bottom: 1px solid #dee2e6;
    }

    body:not(.dark-mode) #sis20-navbar .nav-link,
    body:not(.dark-mode) #sis20-navbar .navbar-brand,
    body:not(.dark-mode) #sis20-navbar .brand-text {
        color: #343a40 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | DARK
    |--------------------------------------------------------------------------
    */

    body.dark-mode {
        background-color: #343a40 !important;
        color: #f4f6f9 !important;
    }


    body.dark-mode #sis20-navbar {
        background-color: #343a40 !important;
        color: #ffffff !important;
        border-bottom: 1px solid #4b545c;
    }


    body.dark-mode #sis20-navbar .nav-link,
    body.dark-mode #sis20-navbar .navbar-brand,
    body.dark-mode #sis20-navbar .brand-text {
        color: #ffffff !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Área principal
    |--------------------------------------------------------------------------
    */

    body.dark-mode .content-wrapper {
        background-color: #343a40 !important;
        color: #f4f6f9 !important;
    }


    body.dark-mode .content-header,
    body.dark-mode .content-header h1,
    body.dark-mode .content-header .breadcrumb {
        color: #f4f6f9 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Cards
    |--------------------------------------------------------------------------
    */

    body.dark-mode .card {
        background-color: #454d55 !important;
        color: #ffffff !important;
        border-color: #4f5962 !important;
    }


    body.dark-mode .card-header,
    body.dark-mode .card-footer {
        background-color: #3f474f !important;
        color: #ffffff !important;
        border-color: #4f5962 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Tabelas
    |--------------------------------------------------------------------------
    */

    body.dark-mode .table {
        color: #ffffff !important;
    }

    body.dark-mode .table thead th {
        border-color: #4f5962 !important;
    }

    body.dark-mode .table td,
    body.dark-mode .table th {
        border-color: #4f5962 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Formulários
    |--------------------------------------------------------------------------
    */

    body.dark-mode .form-control,
    body.dark-mode .custom-select,
    body.dark-mode .custom-file-label {
        background-color: #343a40 !important;
        color: #ffffff !important;
        border-color: #6c757d !important;
    }

    body.dark-mode .form-control::placeholder {
        color: #adb5bd !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Dropdowns
    |--------------------------------------------------------------------------
    */

    body.dark-mode .dropdown-menu {
        background-color: #343a40 !important;
        border-color: #4f5962 !important;
    }

    body.dark-mode .dropdown-item {
        color: #ffffff !important;
    }

    body.dark-mode .dropdown-item:hover,
    body.dark-mode .dropdown-item:focus {
        background-color: #454d55 !important;
        color: #ffffff !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Texto
    |--------------------------------------------------------------------------
    */

    body.dark-mode .text-dark {
        color: #ffffff !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Breadcrumb
    |--------------------------------------------------------------------------
    */

    body.dark-mode .breadcrumb {
        background-color: transparent !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Sidebar / menu lateral
    |--------------------------------------------------------------------------
    */

    body.dark-mode .main-sidebar {
        background-color: #343a40 !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Brand SIS20
    |--------------------------------------------------------------------------
    */

    body.dark-mode .brand-link,
    body.dark-mode .navbar-brand {
        background-color: #343a40 !important;
        color: #ffffff !important;
    }


    /*
    |--------------------------------------------------------------------------
    | Seleção do tema
    |--------------------------------------------------------------------------
    */

    body.dark-mode .sis20-theme-dropdown {
        background-color: #343a40 !important;
        border-color: #4f5962 !important;
    }

    body.dark-mode .sis20-theme-dropdown .dropdown-item {
        color: #ffffff !important;
    }

</style>


<script>

(function () {

    const STORAGE_KEY = 'sis20-theme';


    function temaSistema() {

        return window.matchMedia &&
            window.matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark'
            : 'light';

    }


    function temaAtual() {

        const salvo = localStorage.getItem(STORAGE_KEY);

        if (
            salvo === 'light' ||
            salvo === 'dark' ||
            salvo === 'auto'
        ) {
            return salvo;
        }

        return 'auto';

    }


    function aplicarTema(tema) {

        const temaFinal =
            tema === 'auto'
                ? temaSistema()
                : tema;


        const body = document.body;


        /*
        |--------------------------------------------------------------------------
        | Classe principal
        |--------------------------------------------------------------------------
        */

        body.classList.toggle(
            'dark-mode',
            temaFinal === 'dark'
        );


        /*
        |--------------------------------------------------------------------------
        | Navbar
        |--------------------------------------------------------------------------
        */

        const navbar =
            document.getElementById('sis20-navbar');


        if (navbar) {

            navbar.classList.remove(
                'navbar-light',
                'navbar-dark',
                'navbar-white',
                'bg-white',
                'bg-dark'
            );


            if (temaFinal === 'dark') {

                navbar.classList.add(
                    'navbar-dark',
                    'bg-dark'
                );

            } else {

                navbar.classList.add(
                    'navbar-light',
                    'bg-white'
                );

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Ícone
        |--------------------------------------------------------------------------
        */

        const icon =
            document.getElementById('sis20-theme-icon');


        if (icon) {

            icon.classList.remove(
                'fa-sun',
                'fa-moon',
                'fa-adjust'
            );


            if (tema === 'light') {

                icon.classList.add('fa-sun');

            } else if (tema === 'dark') {

                icon.classList.add('fa-moon');

            } else {

                icon.classList.add('fa-adjust');

            }

        }


        /*
        |--------------------------------------------------------------------------
        | Marca a opção selecionada
        |--------------------------------------------------------------------------
        */

        document
            .querySelectorAll('.sis20-theme-option')
            .forEach(function (item) {

                item.classList.toggle(
                    'active',
                    item.dataset.theme === tema
                );

            });

    }


    /*
    |--------------------------------------------------------------------------
    | Seleção
    |--------------------------------------------------------------------------
    */

    document
        .querySelectorAll('.sis20-theme-option')
        .forEach(function (item) {

            item.addEventListener(
                'click',
                function (event) {

                    event.preventDefault();

                    const tema =
                        this.dataset.theme;


                    localStorage.setItem(
                        STORAGE_KEY,
                        tema
                    );


                    aplicarTema(tema);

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


        const atualizarAuto =
            function () {

                if (
                    localStorage.getItem(STORAGE_KEY)
                    === 'auto'
                ) {

                    aplicarTema('auto');

                }

            };


        if (media.addEventListener) {

            media.addEventListener(
                'change',
                atualizarAuto
            );

        } else if (media.addListener) {

            media.addListener(
                atualizarAuto
            );

        }

    }


    /*
    |--------------------------------------------------------------------------
    | Inicialização
    |--------------------------------------------------------------------------
    */

    aplicarTema(
        temaAtual()
    );

})();

</script>