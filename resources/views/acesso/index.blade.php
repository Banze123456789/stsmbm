@extends('adminlte::page')



@section('title', 'Gestão de Acesso')



@section('content_header')



<div class="access-page-header">


   
    <div>

        <div class="access-page-title">

            <i class="fas fa-shield-alt"></i>

            <div>

                <h1>Gestão de Acesso</h1>

                <span>Central de administração e controle de acesso do SIS20</span>

            </div>

        </div>

    </div>



</div>



@stop





@section('content')



<div class="access-page">



    {{-- CENTRAL DE GESTÃO --}}

    <div class="central-card">



        <div class="central-icon">

            <i class="fas fa-cogs"></i>

        </div>



        <div class="central-content">

            <h5>Central de Gestão</h5>

            <p>

                Acesse os módulos responsáveis pelo gerenciamento de usuários,

                colaboradores e permissões do SIS20.

            </p>

        </div>



        <i class="fas fa-chevron-right central-arrow"></i>



    </div>





    {{-- GESTÃO DE USUÁRIOS --}}

    <section class="access-section">



        <div class="section-heading">

            <div class="section-heading-icon bg-primary">

                <i class="fas fa-users-cog"></i>

            </div>



            <div>

                <h5>Gestão de Usuários</h5>

                <small>Gerenciamento de colaboradores, usuários e dashboards.</small>

            </div>



            <span class="module-count">3 módulos</span>

        </div>





        <div class="access-grid">



            {{-- COLABORADORES --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-primary">

                        <i class="fas fa-users"></i>

                    </div>



                    <div class="access-content">

                        <h6>Colaboradores</h6>

                        <p>Gerencie os colaboradores cadastrados.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <div class="dropdown">



                        <button

                            type="button"

                            class="access-button btn-primary dropdown-toggle"

                            data-toggle="dropdown"

                            aria-haspopup="true"

                            aria-expanded="false"

                        >

                            <i class="fas fa-arrow-right"></i>

                            Acessar

                        </button>



                        <div class="dropdown-menu">



                            <a

                                href="{{ route('buscacolaboradores') }}"

                                class="dropdown-item"

                            >

                                <i class="fas fa-users mr-2 text-primary"></i>

                                Colaboradores

                            </a>



                            <a

                                href="{{ route('colaboradores.relatorio') }}"

                                class="dropdown-item"

                            >

                                <i class="fas fa-file-alt mr-2 text-primary"></i>

                                Relatório de Colaboradores

                            </a>



                        </div>



                    </div>



                </div>



            </div>





            {{-- USUÁRIOS --}}

            @role('super-admin')

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-success">

                        <i class="fas fa-user-friends"></i>

                    </div>



                    <div class="access-content">

                        <h6>Usuários</h6>

                        <p>Cadastre e gerencie os usuários.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('users.index') }}"

                        class="access-button btn-success"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>

            @endrole





            {{-- DASHBOARD --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-info">

                        <i class="fas fa-chart-line"></i>

                    </div>



                    <div class="access-content">

                        <h6>Liberação de Dashboard</h6>

                        <p>Controle os dashboards disponíveis.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('admin.unidade.dashboard.index') }}"

                        class="access-button btn-info"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>



        </div>



    </section>





    {{-- CONTROLE DE PERMISSÕES --}}

    <section class="access-section">



        <div class="section-heading">

            <div class="section-heading-icon bg-warning">

                <i class="fas fa-lock"></i>

            </div>



            <div>

                <h5>Controle de Permissões</h5>

                <small>Controle de cargos, funções e permissões do sistema.</small>

            </div>



            <span class="module-count">2 módulos</span>

        </div>





        <div class="access-grid">



            {{-- ROLES --}}

            @role('super-admin')

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-warning">

                        <i class="fas fa-address-card"></i>

                    </div>



                    <div class="access-content">

                        <h6>Cargos (Roles)</h6>

                        <p>Gerencie cargos e funções dos usuários.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('roles.index') }}"

                        class="access-button btn-warning"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>





            {{-- PERMISSÕES --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-danger">

                        <i class="fas fa-lock"></i>

                    </div>



                    <div class="access-content">

                        <h6>Permissões</h6>

                        <p>Gerencie as permissões do SIS20.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('admin.permissions.index') }}"

                        class="access-button btn-danger"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>

            @endrole



        </div>



    </section>





    {{-- CONTROLE DE ACESSO ADMINISTRATIVO --}}

    <section class="access-section">



        <div class="section-heading">

            <div class="section-heading-icon bg-primary">

                <i class="fas fa-user-shield"></i>

            </div>



            <div>

                <h5>Controle de Acesso Administrativo</h5>

                <small>

                    Gerenciamento dos usuários autorizados a administrar módulos específicos do SIS20.

                </small>

            </div>



            <span class="module-count">7 módulos</span>

        </div>





        <div class="access-grid admin-access-grid">



            {{-- RESERVA DE SALAS --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-primary">

                        <i class="fas fa-door-open"></i>

                    </div>



                    <div class="access-content">

                        <h6>Administrador de Reserva de Salas</h6>

                        <p>

                            Gerencie os usuários que podem administrar as reservas de salas.

                        </p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('reserva-salas.admin.permissoes.index') }}"

                        class="access-button btn-primary"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>





            {{-- TRANSPORTES --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-success">

                        <i class="fas fa-car"></i>

                    </div>



                    <div class="access-content">

                        <h6>Administrador de Transportes</h6>

                        <p>

                            Gerencie os usuários com acesso ao Administrador de Transportes.

                        </p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('transportes.permissao.index') }}"

                        class="access-button btn-success"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>





            {{-- ATIVIDADES EXTERNAS --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-info">

                        <i class="fas fa-clipboard-list"></i>

                    </div>



                    <div class="access-content">

                        <h6>Administrador de Atividades Externas</h6>

                        <p>

                            Gerencie os usuários com acesso ao Administrador de Atividades Externas.

                        </p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                                <div class="access-card-footer">

                    <div class="dropdown">
                        <button
                            type="button"
                            class="access-button btn-info dropdown-toggle"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-arrow-right"></i>
                            Acessar
                        </button>

                        <div class="dropdown-menu">
                            <a
                                href="{{ route('atividades_externas.permissao.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-user-shield mr-2 text-info"></i>
                                Controle de Acesso
                            </a>

                            <a
                                href="{{ route('atividades_externas.configuracoes.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-calendar-alt mr-2 text-info"></i>
                                Configurações de Prazos
                            </a>
                        </div>
                    </div>

                </div>

            </div>



        
            {{-- BANCO DE DENTES --}}

            <div class="access-card">

                <div class="access-card-main">

                    <div class="access-icon bg-success">

                        <i class="fas fa-tooth"></i>

                    </div>

                    <div class="access-content">

                        <h6>Administrativo Relatórios do Banco de Dentes</h6>

                        <p>
                            Gerencie os usuários com acesso ao Relatório Geral do Banco de Dentes.
                        </p>

                    </div>

                    <i class="fas fa-chevron-right access-arrow"></i>

                </div>

                <div class="access-card-footer">

                    <a
                        href="{{ route('banco-dentes.permissao.index') }}"
                        class="access-button btn-success"
                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>

                </div>

            </div>


            {{-- CONTROLE DE ACESSO DO KANBAN --}}
            {{-- @if(auth()->check() && app(\App\Services\Kanban\PermissaoKanbanService::class)->podeExecutar(auth()->user(), 'gerenciar_usuarios')) --}}
            <div class="access-card">
                <div class="access-card-main">
                    <div class="access-icon bg-info">
                        <i class="fas fa-columns"></i>
                    </div>
                    <div class="access-content">
                        <h6>Controle de Acesso do Kanban</h6>
                        <p>Gerencie os usuários e as permissões gerais do módulo Kanban.</p>
                    </div>
                    <i class="fas fa-chevron-right access-arrow"></i>
                </div>
                <div class="access-card-footer">
                    <div class="dropdown">
                        <button
                            type="button"
                            class="access-button btn-info dropdown-toggle"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-arrow-right"></i>
                            Acessar
                        </button>

                        <div class="dropdown-menu">
                            <a
                                href="{{ route('kanban.permissoes.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-shield-alt mr-2 text-info"></i>
                                Controle de Acesso
                            </a>

                            <a
                                href="{{ route('kanban.equipes.index') }}"
                                class="dropdown-item"
                            >
                                <i class="fas fa-users mr-2 text-info"></i>
                                Cadastro de Equipes
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            {{-- @endif --}}

            {{-- PERMISSÕES DO MALOTE --}}

            <div class="access-card">

                <div class="access-card-main">

                    <div class="access-icon bg-primary">

                        <i class="fas fa-box"></i>

                    </div>

                    <div class="access-content">

                        <h6>Controle de Acesso do Malote</h6>

                        <p>
                            Gerencie os usuários autorizados aos protocolos e configure o acesso geral aos setores CTA.
                        </p>

                    </div>

                    <i class="fas fa-chevron-right access-arrow"></i>

                </div>

                <div class="access-card-footer">

                    <a
                        href="{{ route('malote-acessos.index') }}"
                        class="access-button btn-primary"
                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>

                </div>

            </div>

            {{-- CONTROLE DE ACESSO DO DESLOCAMENTOS --}}
            <div class="access-card">
                <div class="access-card-main">
                    <div class="access-icon bg-info">
                        <i class="fas fa-route"></i>
                    </div>

                    <div class="access-content">
                        <h6>Controle de Acesso do Deslocamentos</h6>
                        <p>Gerencie os usuários autorizados a acessar o módulo de Deslocamentos.</p>
                    </div>

                    <i class="fas fa-chevron-right access-arrow"></i>
                </div>

                <div class="access-card-footer">
                    <a
                        href="{{ url('/deslocamentos/acessos') }}"
                        class="access-button btn-info"
                    >
                        <i class="fas fa-arrow-right"></i>
                        Acessar
                    </a>
                </div>
            </div>

</div>



    </section>





    {{-- PERMISSÕES DE TI --}}

    <section class="access-section">



        <div class="section-heading">

            <div class="section-heading-icon bg-secondary">

                <i class="fas fa-network-wired"></i>

            </div>



            <div>

                <h5>Permissões de TI</h5>

                <small>

                    Gerenciamento das permissões específicas dos módulos de TI.

                </small>

            </div>



<span class="module-count">3 módulos</span>

        </div>





        <div class="access-grid">



            {{-- PASSA PLANTÃO --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-primary">

                        <i class="fas fa-exchange-alt"></i>

                    </div>



                    <div class="access-content">

                        <h6>Permissões Passa Plantão</h6>

                        <p>Gerencie as permissões do Passa Plantão.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ url('/passaplantao/permissao') }}"

                        class="access-button btn-primary"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>





            {{-- EQUIPAMENTOS --}}

            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-info">

                        <i class="fas fa-laptop"></i>

                    </div>



                    <div class="access-content">

                        <h6>Permissões de Equipamentos</h6>

                        <p>Gerencie as permissões de equipamentos.</p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ url('/equipamento/permissoes') }}"

                        class="access-button btn-info"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>



            {{-- ESCALAS DE PLANTÃO --}}

            <div class="access-card">

                <div class="access-card-main">

                    <div class="access-icon bg-success">

                        <i class="fas fa-calendar-check"></i>

                    </div>

                    <div class="access-content">

                        <h6>Acesso às Escalas de Plantão</h6>

                        <p>Gerencie as permissões de acesso às escalas de plantão.</p>

                    </div>

                    <i class="fas fa-chevron-right access-arrow"></i>

                </div>

                <div class="access-card-footer">

                    <a
                        href="{{ url('/ti/escala-permissoes') }}"
                        class="access-button btn-success"
                    >
                        <i class="fas fa-arrow-right"></i>
                        Acessar
                    </a>

                </div>

            </div>



        </div>



    </section>





    {{-- VOTAÇÃO --}}

    <section class="access-section">

        <div class="section-heading">

            <div class="section-heading-icon bg-purple">
                <i class="fas fa-vote-yea"></i>
            </div>

            <div>
                <h5>Votação</h5>
                <small>Gerenciamento das comissões responsáveis pelos processos de votação e controle dos usuários participantes.</small>
            </div>

            <span class="module-count">2 módulos</span>

        </div>

        <div class="access-grid">

<div class="access-card">



                    <div class="access-card-main">



                        <div class="access-icon bg-dark">

                            <i class="fas fa-vote-yea"></i>

                        </div>



                        <div class="access-content">

                            <h6>Comissão de Votação</h6>

                            <p>Gerencie os usuários da comissão.</p>

                        </div>



                        <i class="fas fa-chevron-right access-arrow"></i>



                    </div>



                    <div class="access-card-footer">



                        <a

                            href="{{ route('votacao-comissao-usuarios.index') }}"

                            class="access-button btn-dark"

                        >

                            <i class="fas fa-arrow-right"></i>

                            Acessar

                        </a>



                    </div>



                </div>

<div class="access-card">



                    <div class="access-card-main">



                        <div class="access-icon bg-primary">

                            <i class="fas fa-user-check"></i>

                        </div>



                        <div class="access-content">

                            <h6>Participação na Votação</h6>

                            <p>

                                Gerencie os usuários que terão acesso ao relatório.

                            </p>

                        </div>



                        <i class="fas fa-chevron-right access-arrow"></i>



                    </div>



                    <div class="access-card-footer">



                        <a

                            href="{{ route('votacao-nucleo-usuarios.index') }}"

                            class="access-button btn-primary"

                        >

                            <i class="fas fa-arrow-right"></i>

                            Acessar

                        </a>



                    </div>



                </div>

        </div>

    </section>



    {{-- SAÚDE --}}

    <section class="access-section">



        <div class="section-heading">



            <div class="section-heading-icon bg-primary">

                <i class="fas fa-heartbeat"></i>

            </div>



            <div>

                <h5>Saúde</h5>

                <small>

                    Gerenciamento dos acessos aos módulos e serviços da área da Saúde.

                </small>

            </div>



            <span class="module-count">1 módulo</span>



        </div>





        <div class="access-grid">



            <div class="access-card">



                <div class="access-card-main">



                    <div class="access-icon bg-primary">

                        <i class="fas fa-clipboard-list"></i>

                    </div>



                    <div class="access-content">

                        <h6>Permissão de Acesso aos Protocolos</h6>

                        <p>

                            Gerencie os usuários que terão acesso à Central de Protocolos.

                        </p>

                    </div>



                    <i class="fas fa-chevron-right access-arrow"></i>



                </div>



                <div class="access-card-footer">



                    <a

                        href="{{ route('protocolos-usuarios.index') }}"

                        class="access-button btn-primary"

                    >

                        <i class="fas fa-arrow-right"></i>

                        Acessar

                    </a>



                </div>



            </div>



        </div>



    </section>





    <div class="access-help">

        <i class="fas fa-info-circle"></i>

        <span>

            Selecione o módulo desejado para gerenciar os acessos e permissões do sistema.

        </span>

    </div>



</div>



@stop





@section('css')



<style>



    .access-page-header {

        margin: 0 0 18px 0;

    }



    .access-page-title {

        display: flex;

        align-items: center;

        gap: 13px;

    }



    .access-page-title > i {

        font-size: 32px;

        color: #007bff;

    }



    .access-page-title h1 {

        margin: 0;

        color: #172033;

        font-size: 27px;

        font-weight: 700;

        line-height: 1.1;

    }



    .access-page-title span {

        display: block;

        margin-top: 4px;

        color: #718096;

        font-size: 12px;

    }





    .access-page {

        padding-bottom: 8px;

    }





    /* CENTRAL */



    .central-card {

        position: relative;

        display: flex;

        align-items: center;

        min-height: 84px;

        padding: 14px 18px;

        margin-bottom: 21px;

        background: #fff;

        border: 1px solid #dfe7f1;

        border-left: 4px solid #007bff;

        border-radius: 9px;

        box-shadow: 0 3px 12px rgba(0, 0, 0, .06);

        transition: .15s ease;

    }



    .central-card:hover {

        transform: translateY(-1px);

        box-shadow: 0 6px 18px rgba(0, 0, 0, .08);

    }



    .central-icon {

        width: 48px;

        height: 48px;

        min-width: 48px;

        margin-right: 14px;

        border-radius: 9px;

        display: flex;

        align-items: center;

        justify-content: center;

        background: #007bff;

        color: #fff;

        font-size: 21px;

    }



    .central-content {

        min-width: 0;

    }



    .central-content h5 {

        margin: 0 0 4px;

        color: #172033;

        font-size: 16px;

        font-weight: 700;

    }



    .central-content p {

        margin: 0;

        color: #718096;

        font-size: 12px;

        line-height: 1.4;

    }



    .central-arrow {

        margin-left: auto;

        color: #007bff;

        font-size: 16px;

        padding-left: 12px;

    }





    /* SEÇÕES */



    .access-section {

        margin-bottom: 20px;

    }



    .section-heading {

        display: flex;

        align-items: center;

        gap: 10px;

        margin-bottom: 9px;

        min-height: 42px;

    }



    .section-heading-icon {

        width: 32px;

        height: 32px;

        min-width: 32px;

        border-radius: 7px;

        display: flex;

        align-items: center;

        justify-content: center;

        color: #fff;

        font-size: 14px;

    }



    .section-heading h5 {

        margin: 0;

        color: #172033;

        font-size: 15px;

        font-weight: 700;

    }



    .section-heading small {

        display: block;

        margin-top: 2px;

        color: #7b8794;

        font-size: 11px;

        line-height: 1.25;

    }



    .module-count {

        margin-left: auto;

        padding: 4px 9px;

        border-radius: 15px;

        background: #edf5ff;

        color: #1670d2;

        font-size: 10px;

        font-weight: 600;

        white-space: nowrap;

    }





    /* GRID */



    .access-grid {

        display: grid;

        grid-template-columns: repeat(3, 300px);

        gap: 12px;

    }


    .admin-access-grid {

        grid-template-columns: repeat(4, 300px);

    }

/* CARDS */



    .access-card {

        position: relative;

        min-width: 0;

        overflow: visible;

        background: #fff;

        border: 1px solid #dfe5ec;

        border-radius: 7px;

        box-shadow: 0 2px 8px rgba(0, 0, 0, .045);

        transition: transform .15s ease, box-shadow .15s ease;

    }



    .access-card:hover {

        transform: translateY(-2px);

        box-shadow: 0 6px 16px rgba(0, 0, 0, .08);

    }



    .access-card:focus-within {

        z-index: 1050;

    }



    .access-card-main {

        min-height: 78px;

        padding: 12px 12px 10px;

        display: flex;

        align-items: center;

    }



    .access-icon {

        width: 40px;

        height: 40px;

        min-width: 40px;

        border-radius: 7px;

        display: flex;

        align-items: center;

        justify-content: center;

        margin-right: 11px;

        color: #fff;

        font-size: 16px;

    }



    .access-content {

        min-width: 0;

        padding-right: 5px;

    }



    .access-content h6 {

        margin: 0 0 3px;

        color: #172033;

        font-size: 13px;

        font-weight: 700;

        line-height: 1.2;

    }



    .access-content p {

        margin: 0;

        color: #718096;

        font-size: 10px;

        line-height: 1.35;

    }



    .access-arrow {

        margin-left: auto;

        padding-left: 7px;

        color: #007bff;

        font-size: 12px;

    }





    /* BOTÃO */



    .access-card-footer {

        padding: 7px 12px;

        background: #fafbfd;

        border-top: 1px solid #edf0f4;

        border-radius: 0 0 7px 7px;

    }



    .access-button {

        display: inline-flex;

        align-items: center;

        gap: 5px;

        border: 0;

        border-radius: 5px;

        padding: 4px 9px;

        font-size: 10px;

        line-height: 1.4;

        text-decoration: none !important;

        color: #fff !important;

    }



    .access-button:hover {

        filter: brightness(.95);

    }



    .access-card .dropdown-menu {

        min-width: 205px;

        margin-top: 4px;

        padding: 5px 0;

        border: 1px solid #e1e7ef;

        border-radius: 6px;

        box-shadow: 0 8px 22px rgba(0, 0, 0, .12);

    }



    .access-card .dropdown-item {

        padding: 7px 11px;

        font-size: 11px;

    }



    .access-card .dropdown-item:hover {

        background: #f1f6fc;

    }





    /* RODAPÉ DE AJUDA */



    .access-help {

        display: flex;

        align-items: center;

        gap: 8px;

        margin-top: 2px;

        padding: 9px 12px;

        border: 1px solid #d9e9fb;

        border-radius: 7px;

        background: #f0f7ff;

        color: #1769aa;

        font-size: 11px;

    }



    .access-help i {

        font-size: 14px;

    }





    /* RESPONSIVO */



    @media (max-width: 1100px) {



        .access-grid {

            grid-template-columns: repeat(2, 300px);

        }
}





    @media (max-width: 767.98px) {



        .access-page-title h1 {

            font-size: 23px;

        }



        .access-page-title > i {

            font-size: 27px;

        }



        .access-page-title span {

            font-size: 11px;

        }



        .central-card {

            align-items: flex-start;

        }



        .central-arrow {

            padding-top: 7px;

        }



        .access-grid {

            grid-template-columns: 1fr;

        }
.section-heading {

            align-items: flex-start;

        }



        .module-count {

            margin-top: 1px;

        }



        .access-card-main {

            min-height: 72px;

        }



    }





    @media (max-width: 480px) {



        .section-heading {

            flex-wrap: wrap;

        }



        .section-heading > div:nth-child(2) {

            flex: 1;

        }



        .module-count {

            margin-left: 42px;

        }



        .central-content p {
 
            font-size: 11px;

        }



    }



</style>   

 

@stop