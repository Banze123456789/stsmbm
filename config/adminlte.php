<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Title
    |--------------------------------------------------------------------------
    |
    | Here you can change the default title of your admin panel.
    |
    | For detailed instructions you can look the title section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'title' => 'Sistema Integrado de Saúde 20 Anos',
    'title_prefix' => '',
    'title_postfix' => '',

    /*
    |--------------------------------------------------------------------------
    | Favicon
    |--------------------------------------------------------------------------
    |
    | Here you can activate the favicon.
    |
    | For detailed instructions you can look the favicon section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_ico_only' => false,
    'use_full_favicon' => false,

    /*
    |--------------------------------------------------------------------------
    | Google Fonts
    |--------------------------------------------------------------------------
    |
    | Here you can allow or not the use of external google fonts. Disabling the
    | google fonts may be useful if your admin panel internet access is
    | restricted somehow.
    |
    | For detailed instructions you can look the google fonts section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'google_fonts' => [
        'allowed' => true,
    ],

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Logo
    |--------------------------------------------------------------------------
    |
    | Here you can change the logo of your admin panel.
    |
    | For detailed instructions you can look the logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'logo' => '<b>S I S 2 0</b>',
    'logo_img' => 'vendor/adminlte/dist/img/cejam.png',
    'logo_img_class' => 'brand-image img-rounded elevation-2',
    'logo_img_xl' => null,
    'logo_img_xl_class' => 'brand-image-xs',
    'logo_img_alt' => 'Admin Logo',

    /*
    |--------------------------------------------------------------------------
    | Authentication Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup an alternative logo to use on your login and register
    | screens. When disabled, the admin panel logo will be used instead.
    |
    | For detailed instructions you can look the auth logo section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'auth_logo' => [
        'enabled' => false,
        'img' => [
            'path' => 'vendor/adminlte/dist/img/cejam-sf.png',
            'alt' => 'Auth Logo',
            'class' => '',
            'width' => 50,
            'height' => 50,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Preloader Animation
    |--------------------------------------------------------------------------
    |
    | Here you can change the preloader animation configuration. Currently, two
    | modes are supported: 'fullscreen' for a fullscreen preloader animation
    | and 'cwrapper' to attach the preloader animation into the content-wrapper
    | element and avoid overlapping it with the sidebars and the top navbar.
    |
    | For detailed instructions you can look the preloader section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'preloader' => [
        'enabled' => true,
        'mode' => 'fullscreen',
        'img' => [
            'path' => 'vendor/adminlte/dist/img/cejam.png',
            'alt' => 'AdminLTE Preloader Image',
            'effect' => 'animation__shake',
            'width' => 60, 
            'height' => 60,
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | User Menu
    |--------------------------------------------------------------------------
    |
    | Here you can activate and change the user menu.
    |
    | For detailed instructions you can look the user menu section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'usermenu_enabled' => true,
    'usermenu_header' => false,
    'usermenu_header_class' => 'bg-primary',
    'usermenu_image' => false,
    'usermenu_desc' => false,
    'usermenu_profile_url' => false,

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here we change the layout of your admin panel.
    |
    | For detailed instructions you can look the layout section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'layout_topnav' => null,
    'layout_boxed' => null,
    'layout_fixed_sidebar' => null,
    'layout_fixed_navbar' => null,
    'layout_fixed_footer' => null,
    'layout_dark_mode' => null,

    /*
    |--------------------------------------------------------------------------
    | Authentication Views Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the authentication views.
    |
    | For detailed instructions you can look the auth classes section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_auth_card' => 'card-outline card-primary',
    'classes_auth_header' => '',
    'classes_auth_body' => '',
    'classes_auth_footer' => '',
    'classes_auth_icon' => '',
    'classes_auth_btn' => 'btn-flat btn-primary',

    /*
    |--------------------------------------------------------------------------
    | Admin Panel Classes
    |--------------------------------------------------------------------------
    |
    | Here you can change the look and behavior of the admin panel.
    |
    | For detailed instructions you can look the admin panel classes here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'classes_body' => '',
    'classes_brand' => '',
    'classes_brand_text' => '',
    'classes_content_wrapper' => '',
    'classes_content_header' => '',
    'classes_content' => '',
    'classes_sidebar' => 'sidebar-dark-primary elevation-4',
    'classes_sidebar_nav' => '',
    //'classes_topnav' => 'navbar-white navbar-light',
    'classes_topnav' => '',
    'classes_topnav_nav' => 'navbar-expand',
    'classes_topnav_container' => 'container',

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar of the admin panel.
    |
    | For detailed instructions you can look the sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'sidebar_mini' => 'lg',
    'sidebar_collapse' => false,
    'sidebar_collapse_auto_size' => false,
    'sidebar_collapse_remember' => false,
    'sidebar_collapse_remember_no_transition' => true,
    'sidebar_scrollbar_theme' => 'os-theme-light',
    'sidebar_scrollbar_auto_hide' => 'l',
    'sidebar_nav_accordion' => true,
    'sidebar_nav_animation_speed' => 300,

    /*
    |--------------------------------------------------------------------------
    | Control Sidebar (Right Sidebar)
    |--------------------------------------------------------------------------
    |
    | Here we can modify the right sidebar aka control sidebar of the admin panel.
    |
    | For detailed instructions you can look the right sidebar section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Layout-and-Styling-Configuration
    |
    */

    'right_sidebar' => false,
    'right_sidebar_icon' => 'fas fa-cogs',
    'right_sidebar_theme' => 'dark',
    'right_sidebar_slide' => true,
    'right_sidebar_push' => true,
    'right_sidebar_scrollbar_theme' => 'os-theme-light',
    'right_sidebar_scrollbar_auto_hide' => 'l',

    /*
    |--------------------------------------------------------------------------
    | URLs
    |--------------------------------------------------------------------------
    |
    | Here we can modify the url settings of the admin panel.
    |
    | For detailed instructions you can look the urls section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Basic-Configuration
    |
    */

    'use_route_url' => false,
    'dashboard_url' => 'home',
    'logout_url' => 'logout',
    'login_url' => 'login',
    'register_url' => 'register',
    'password_reset_url' => 'password/reset',
    'password_email_url' => 'password/email',
    'profile_url' => false,
    'disable_darkmode_routes' => false,

    /*
    |--------------------------------------------------------------------------
    | Laravel Asset Bundling
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Laravel Asset Bundling option for the admin panel.
    | Currently, the next modes are supported: 'mix', 'vite' and 'vite_js_only'.
    | When using 'vite_js_only', it's expected that your CSS is imported using
    | JavaScript. Typically, in your application's 'resources/js/app.js' file.
    | If you are not using any of these, leave it as 'false'.
    |
    | For detailed instructions you can look the asset bundling section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'laravel_asset_bundling' => false,
    'laravel_css_path' => 'css/app.css',
    'laravel_js_path' => 'js/app.js',

/*
    |--------------------------------------------------------------------------
    | Menu Items
    |--------------------------------------------------------------------------
    |
    | Here we can modify the sidebar/top navigation of the admin panel.
    |
    | For detailed instructions you can look here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

'menu' => [
    // Widgets de Topo
    // [
    //     'type'         => 'darkmode-widget',
    //     'topnav_right' => true,
    // ],
    [
        'text'  => 'Perfil',
        'icon'  => 'fas fa-fw fa-user',
        'route' => 'perfil',
    ],

    // --- SEÇÃO CONFIGURAÇÕES ---
    [
    'text'    => 'Gestão de Acesso',
    'icon'    => 'fas fa-shield-alt',
    'can'     => 'gerenciar-usuarios',
    'route'   => 'acesso.index',
    ],
    // [
    //     'header' => 'CONFIGURAÇÕES DO SISTEMA',
    //     'can'    => 'gerenciar-usuarios',
    // ],
    // [
    //     'text'    => 'Gestão de Acesso',
    //     'icon'    => 'fas fa-shield-alt',
    //     'can'     => 'gerenciar-usuarios',
    //     'submenu' => [
    //         ['text' => 'Colaboradores', 'route' => 'buscacolaboradores', 'icon' => 'fas fa-users-cog'],
    //         ['text' => 'Usuários', 'route' => 'users.index', 'icon' => 'fas fa-user-friends'],

    //         ['text' => 'Liberação de Dashboard','route' => 'admin.unidade.dashboard.index','icon' => 'fas fa-user-shield'],
    //         ['text' => 'Cargos (Roles)', 'route' => 'roles.index', 'icon' => 'fas fa-address-card'],
    //         ['text' => 'Permissões', 'route' => 'admin.permissions.index', 'icon' => 'fas fa-lock'],
    //         [
    //             'text' => 'TI',
    //             'icon'    => 'fas fa-network-wired',
    //             'submenu' => [
    //                 ['text' => 'Passa Plantão', 'route' => 'passaplantao-usuarios.index', 'icon' => 'fas fa-user-shield'],
    //                 ['text' => 'Equipamentos', 'route' => 'permissoes.index', 'icon' => 'fas fa-user-lock'],

    //             ],
    //         ],
    //           [
    //             'text' => 'Votação',
    //             'icon'    => 'fas fa-lock',
    //             'submenu' => [
    //               [
    //                     'text'  => 'Comissão de Votação',
    //                     'route' => 'votacao-comissao-usuarios.index',
    //                     'icon'  => 'fas fa-users-cog',
    //                 ],
    //               //  ['text' => 'Equipamentos', 'route' => 'permissoes.index', 'icon' => 'fas fa-user-lock'],

    //             ],
    //         ],

    //     ],
    // ],
    [
    'text'  => 'Cadastros Base',
    'icon'  => 'fas fa-database',
    'can'   => 'gerenciar-usuarios',
    'route' => 'cadastros.index',
],
//     [
//         'text'    => 'Cadastros Base',
//         'icon'    => 'fas fa-database',
//         'can'     => 'gerenciar-usuarios',
//         'submenu' => [
//             ['text' => 'Serviços de Saúde', 'route' => 'unidades.index', 'icon' => 'fas fa-hospital'],
//             ['text' => 'Escolas', 'route' => 'escolas.index', 'icon' => 'fas fa-school'],
//          //   ['text' => 'Tipos de Serviço', 'route' => '', 'icon' => 'fas fa-list'],
//            // ['text' => 'Setores', 'route' => '', 'icon' => 'fas fa-layer-group'],
//         //    ['text' => 'Raça / Cor', 'route' => '', 'icon' => 'fas fa-id-card'],
//           //  ['text' => 'Operadoras', 'route' => '', 'icon' => 'fas fa-mobile-alt'],
            
//             // Odontologia dentro de Cadastros Base
//             // [
//             //     'text'    => 'Odontologia',
//             //     'icon'    => 'fas fa-tooth',
//             //     'can'     => 'odonto',
//             //     'submenu' => [
//             //         ['text' => 'Tipos de Prótese', 'route' => 'protesestipos.index', 'icon' => 'fas fa-teeth'],
//             //         ['text' => 'Tipos de Arcadas', 'route' => 'arcadastipos.index', 'icon' => 'fas fa-teeth-open'],
//             //         ['text' => 'Tipos de Serviços de Prótese', 'route' => '', 'icon' => 'fas fa-tools'],
//             //         ['text' => 'Ocorrências de Prótese', 'route' => '', 'icon' => 'fas fa-exclamation-triangle'],
//             //         ['text' => 'Listar Dentistas', 'route' => 'odontologia.index', 'icon' => 'fas fa-user-md'],
//             //     ],
//             // ],
            
//             // Painel Especialidades dentro de Cadastros Base
//             [
//                 'text'    => 'Painel Especialidades',
//                 'icon'    => 'fas fa-tv',
//                 'can'     => 'gerenciar-usuarios',
//                 'submenu' => [
//                     ['text' => 'Setores', 'route' => 'painelsetor.index', 'icon' => 'fas fa-building'],
//                     ['text' => 'Guichês', 'route' => 'painelguiche.index', 'icon' => 'fas fa-headset'],
//                     ['text' => 'Filas', 'route' => 'painelfilas.index', 'icon' => 'fas fa-users'],
//                     ['text' => 'Cadastro Status Atendimento', 'route' => 'painelstatus.index', 'icon' => 'fas fa-info-circle'],
//                 ],
//             ],
           
//             // Módulo Controle de Materiais

//             [
//             'text'    => 'Equipamentos',
//             'icon'    => 'fas fa-laptop',
//             'submenu' => [
//                 ['text' => 'Categorias', 'route' => 'categorias.index', 'icon' => 'fas fa-tags'],
//                 ['text' => 'Empresas', 'route' => 'empresas.index', 'icon' => 'fas fa-building'],
//                 ['text' => 'Cadastro de Equipamentos', 'route' => 'equipamentos.index', 'icon' => 'fas fa-box'],

//                  ], 
//             ],
            
//             [
//             'text'    => 'Almoxarifado',
//             'icon'    => 'fas fa-laptop',
//             'submenu' => [
//                 ['text' => 'Fornecedores', 'route' => 'almoxarifado.fornecedores.index', 'icon' => 'fas fa-tags'],
//                 ['text' => 'Tipos', 'route' => 'almoxarifado.tipos.index', 'icon' => 'fas fa-tags'],
//                 ['text' => 'Materiais','route' => 'almoxarifado.materiais.index', 'icon' => 'fas fa-box'],
//                 ['text' => 'Lote | Entrada de Material','route' => 'almoxarifado.lotes.index','icon' => 'fas fa-layer-group'],
//                 ['text' => 'Aprovação de Solicitações','route' => 'almoxarifado.aprovacoes.index','icon' => 'fas fa-check-circle'],
//                 ['text' => 'Expedições | Liberar Material','route' => 'almoxarifado.expedicoes.index','icon' => 'fas fa-dolly-flatbed'],
//               //  ['text' => 'Necessidades de Compra','icon' => 'fas fa-shopping-cart','route' => 'almoxarifado.necessidades-compra.index'],
//                 ['text' => 'Inventários','icon' => 'fas fa-clipboard-check','route' => 'almoxarifado.inventarios.index'],
//                 ['text' => 'Solicitação de Compra','icon' => 'fas fa-shopping-cart','route' => 'almoxarifado.solicitacao-compra.index'],
//                 ['text' => 'Solicitações de Compra Geradas','icon' => 'fas fa-file-invoice-dollar','route' => 'almoxarifado.solicitacao-compra.lista'],

//                 [
//                 'text'          => 'Relatórios',
//                 'icon'          => 'fas fa-chart-bar',
//                 'submenu_class' => '', // Impede abertura automática caso configurado globalmente
//                     'submenu'       => [
//                         ['text' => 'Relatório de Inventários','icon' => 'fas fa-chart-line','route' => 'almoxarifado.inventarios.relatorio'],
                      
//                     ],
//                  ],


//                 ], 
//             ],
//            [
//     'text'    => 'Votação',
//     'icon'    => 'fas fa-vote-yea',
//     'submenu' => [

//         [
//             'text'  => 'Eventos',
//             'route' => 'votacao-eventos.index',
//             'icon'  => 'fas fa-calendar-check',
//         ],

     

//         // ['text' => 'Empresas', 'route' => 'empresas.index', 'icon' => 'fas fa-building'],
//         // ['text' => 'Cadastro de Equipamentos', 'route' => 'equipamentos.index', 'icon' => 'fas fa-box'],

//     ],
// ],

//     ],
// ],    

//     // --- SEÇÃO TECNOLOGIA DA INFORMAÇÃO ---
    [
        'header' => 'TECNOLOGIA DA INFORMAÇÃO',
        'can' =>'ti',
    ],

    [
        'text'  => 'TI',
        'route' => 'ti.index',
        'can' =>'ti',
        'icon'  => 'fas fa-network-wired',
    ],

    // Módulo independente: acesso concedido individualmente pelo super-admin.
    [
        'text'  => 'Deslocamentos',
        'route' => 'deslocamentos.index',
        'can'   => 'deslocamentos',
        'icon'  => 'fas fa-route',
    ],
//     [
//         'text'    => 'TI',
//         'icon'    => 'fas fa-network-wired',
//         'can'     => 'ti',
//         'submenu' => [

//             [
//                 'text' => 'Passa Plantão',
//                 'route' => 'passaplantao.index',
//                 'icon' => 'fas fa-exchange-alt'
//             ],

//             [
//                 'text' => 'Pesquisa',
//                 'route' => 'passaplantao.pesquisa',
//                 'icon' => 'fas fa-search'
//             ],

        
//             // ==================================
//             // Módulo Controle de Materiais
//             // ==================================
//             [
//             'text'    => 'Equipamentos',
//             'icon'    => 'fas fa-laptop',
//             'submenu' => [

//                 [
//                     'text' => 'Atendimentos',
//                     'route' => 'atendimentos.index',
//                     'icon' => 'fas fa-tools'
//                 ],

//                 [
//                     'text' => 'Relatórios',
//                     'icon' => 'fas fa-chart-bar',

//                     'submenu' => [

//                         [
//                             'text' => 'Equipamentos Devolvidos',
//                             'route' => 'equipamento.relatorios.devolvidos',
//                             'icon' => 'fas fa-undo'
//                         ],

//                     ],
//                 ],

//             ],
//         ],
//             [
//             'text' => 'Almoxarifado de Informática',
//             'icon' => 'fas fa-boxes',
//             'submenu' => [
//                  [
//                     'text' => 'Dashboard',
//                     'icon' => 'fas fa-tachometer-alt',
//                     'route' => 'almoxarifado.dashboard',
//                 ],
              
             

//                 [
//                     'text' => 'Solicitações',
//                     'route' => 'almoxarifado.solicitacoes.index',
//                     'icon' => 'fas fa-clipboard-list',
//                 ],

             
//                 [
//                     'text' => 'Movimentações',
//                     'route' => 'almoxarifado.movimentacoes.index',
//                     'icon' => 'fas fa-exchange-alt',
//                 ],
              
              
//                  [
//                     'text' => 'Consumo Mensal',
//                     'icon' => 'fas fa-chart-bar',
//                     'route' => 'almoxarifado.relatorios.consumo',
//                 ],
              
//                  [
//                 'text' => 'Saldo Atual',
//                 'icon' => 'fas fa-boxes',
//                 'route' => 'almoxarifado.relatorios.saldo',
//                 ],
//                 [
//                     'text' => 'Relatório Saldo por Tipo',
//                     'route' => 'almoxarifado.relatorios.saldo.tipo',
//                     'icon' => 'fas fa-layer-group',
//                 ],
                            
                                                

                        

//                     ],
                    
//                 ],
                  
 


//         ],
//     ],


    // --- SEÇÃO ADMINISTRATIVO ---
    [
        'header' => 'ADMINISTRATIVO',
        'can'    => 'gerenciar-usuarios',
    ],
    // [
    //     'text'    => 'Processos',
    //     'icon'    => 'fas fa-folder-open',
    //     'can'     => 'laboratorio',
    //     'submenu' => [
    //         ['text' => 'Notificações', 'route' => '', 'icon' => 'fas fa-bell'],
    //         ['text' => 'Protocolos', 'route' => '', 'icon' => 'fas fa-file-alt'],
    //     ],
    // ],
       
        // [
        // 'text'    => 'Votação Comissão',
        // 'icon'    => 'fas fa-vote-yea',
        // 'can'     => 'comissao-eleicao',
        // 'submenu' => [
          
        
        // ],
        //  ],
[
    'text'  => 'Malote',
    'icon'  => 'fas fa-box-open',
    'can' => 'malote',
    'route' => 'malote.central.index',
],

[
    'text'  => 'Kanban',
    'icon'  => 'fas fa-columns',
    'route' => 'kanban.index',
],
    
[
    'text'    => 'Votação ',
    'icon'    => 'fas fa-vote-yea',
    'can'     => 'usuario-eleicao',
    'submenu' => [

        [
            'text'  => 'Comissão de Votação',
            'icon'  => 'fas fa-vote-yea',
            'can'   => 'comissao-eleicao',
            'route' => 'votacao-comissao.index',
        ],

        [
            'text'  => 'Participação na Votação',
            'icon'  => 'fas fa-vote-yea',
            'votacao_nucleo' => true,
            'route' => 'votacao.nucleo.relatorio',
        ],

        [
            'text' => 'Gestão Eleitoral',
            'icon' => 'fas fa-vote-yea',
            'can' => 'usuario-eleicao',
            'route' => 'votacao-central.index',
        ],

    ],
],


[
    'text' => 'Reserva de Sala',
    'icon' => 'fas fa-door-open',
     'can' => 'user-reserva-sala',
    'submenu' => [

        [
            'text' => 'Solicitação',
            'icon' => 'fas fa-file-alt',
            'can' => 'user-reserva-sala',
            'route' => 'reserva-salas-central.index',
        ],

        [
            'text' => 'Administrador',
            'icon' => 'fas fa-user-shield', 
            'reserva_salas_admin' => true,
            'route' => 'reserva-salas.admin.central',
        ],

    ],
],

 [
    'text' => 'Transportes',
    'icon' => 'fas fa-shuttle-van',
    'submenu' => [

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO
        |--------------------------------------------------------------------------
        */

        [
            'text' => 'Solicitação',
            'icon' => 'fas fa-file-alt',
            'can' => 'user-transporte',
            'route' => 'transportes-central.index',
        ],



        /*
        |--------------------------------------------------------------------------
        | ADMINISTRADOR
        |--------------------------------------------------------------------------
        */
        [
        'text' => 'Administrador',
        'icon' => 'fas fa-user-shield',
     
        'transportes_admin' => true,
        'route' => 'transportes-admin-central.index',
        ],



    ],
],

    // --- SEÇÃO ÁREAS DE SAÚDE ---
    [
        'header' => 'ÁREAS DE SAÚDE',
    ],
     [
    'text' => 'Odontologia',
    'icon' => 'fas fa-tooth',
    'submenu' => [

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO
        |--------------------------------------------------------------------------
        */

        [
        'text' => 'PSE',
        'icon' => 'fas fa-school',
        //'can' => ['pse-unidades', 'pse-gestao'],
        'can' => ['pse-gestao'],
        'route' => 'pse-central.index',
        ],

      
        [
        'text' => 'Banco de Dentes',
        'icon' => 'fas fa-user-shield',
        'can' => ['pse-unidades', 'pse-gestao'],
        'route' => 'banco-dente-central.index',
        ],

       

    ],
],
[
    'text' => 'Protocolos',
    'icon' => 'fas fa-clipboard-list',
    'can' => 'protocolos-enfermagem',
    'protocolos_acesso' => true,
    'route' => 'protocolos_painel.index',
],



[
    'text' => 'Atividade Externa',
    'icon' => 'fas fa-clipboard-list',
    'can' => 'user-atividade-externa',
    'submenu' => [

        [
            'text' => 'Lançar Atividade',
            'icon' => 'fas fa-plus',
             'can' => 'user-atividade-externa',
            'route' => 'atividades_externas.central',
        ],

  [
    'text' => 'Administrador',
    'icon' => 'fas fa-chart-bar',
    'atividades_externas_admin' => true,
    'route' => 'atividades_externas.master.central',
],

    ],
],

    [
    'text' => 'Painel',
    'icon' => 'fas fa-desktop',
    'can' => 'painel-totem',
    'route' => 'painel-central.index',
],
   
    // --- SEÇÃO PACIENTES ---
    [
        'header' => 'PACIENTES',
        'can'    => 'pacientes',
    ],
    [
        'text'  => 'Pesquisar Pacientes',
        'route' => 'buscapaciente',
        'icon'  => 'fas fa-search',
     //   'can'   => 'pacientes',
    ],
],
    /*
    |--------------------------------------------------------------------------
    | Menu Filters
    |--------------------------------------------------------------------------
    |
    | Here we can modify the menu filters of the admin panel.
    |
    | For detailed instructions you can look the menu filters section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Menu-Configuration
    |
    */

    'filters' => [
        JeroenNoten\LaravelAdminLte\Menu\Filters\GateFilter::class,
        App\Menu\Filters\TransportesAdminFilter::class,
        App\Menu\Filters\ReservaSalasAdminFilter::class,
        App\Menu\Filters\AtividadesExternasAdminFilter::class,
        App\Menu\Filters\VotacaoNucleoFilter::class,
        App\Menu\Filters\ProtocolosFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\HrefFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\SearchFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ActiveFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\ClassesFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\LangFilter::class,
        JeroenNoten\LaravelAdminLte\Menu\Filters\DataFilter::class,
    ],

    /*
    |--------------------------------------------------------------------------
    | Plugins Initialization
    |--------------------------------------------------------------------------
    |
    | Here we can modify the plugins used inside the admin panel.
    |
    | For detailed instructions you can look the plugins section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Plugins-Configuration
    |
    */

    'plugins' => [
        'Datatables' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/js/jquery.dataTables.min.js',
                ],
                [
                    'type' => 'js',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/js/dataTables.bootstrap4.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => true,
                    'location' => '//cdn.datatables.net/1.10.19/css/dataTables.bootstrap4.min.css',
                ],
            ],
        ],
        'Select2' => [
            'active' => true,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/js/select2.min.js',
                ],
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/select2/4.0.3/css/select2.css',
                ],
            ],
        ],
        'Chartjs' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/Chart.js/2.7.0/Chart.bundle.min.js',
                ],
            ],
        ],
        'Sweetalert2' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdn.jsdelivr.net/npm/sweetalert2@8',
                ],
            ],
        ],
        'Pace' => [
            'active' => false,
            'files' => [
                [
                    'type' => 'css',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/themes/blue/pace-theme-center-radar.min.css',
                ],
                [
                    'type' => 'js',
                    'asset' => false,
                    'location' => '//cdnjs.cloudflare.com/ajax/libs/pace/1.0.2/pace.min.js',
                ],
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | IFrame
    |--------------------------------------------------------------------------
    |
    | Here we change the IFrame mode configuration. Note these changes will
    | only apply to the view that extends and enable the IFrame mode.
    |
    | For detailed instructions you can look the iframe mode section here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/IFrame-Mode-Configuration
    |
    */

    'iframe' => [
        'default_tab' => [
            'url' => null,
            'title' => null,
        ],
        'buttons' => [
            'close' => true,
            'close_all' => true,
            'close_all_other' => true,
            'scroll_left' => true,
            'scroll_right' => true,
            'fullscreen' => true,
        ],
        'options' => [
            'loading_screen' => 1000,
            'auto_show_new_tab' => true,
            'use_navbar_items' => true,
        ],
    ], 

    /*
    |--------------------------------------------------------------------------
    | Livewire
    |--------------------------------------------------------------------------
    |
    | Here we can enable the Livewire support.
    |
    | For detailed instructions you can look the livewire here:
    | https://github.com/jeroennoten/Laravel-AdminLTE/wiki/Other-Configuration
    |
    */

    'livewire' => false,
];
 