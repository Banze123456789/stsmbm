@extends('adminlte::page')







@section('title', 'Protocolos')







@section('content_header')







    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center sis20-protocolos-header">







        <div>







            <h1 class="mb-0">







                <i class="fas fa-clipboard-list text-primary mr-2"></i>







                Protocolos







            </h1>







            <p class="mb-0">







                Gestão e acompanhamento dos protocolos assistenciais







            </p>







        </div>







    </div>







@stop







@section('content')







    {{-- =========================================================







         CENTRAL DE PROTOCOLOS







    ========================================================== --}}







    <div class="card sis20-central-card mb-3">







        <div class="card-body">







            <div class="central-content">







                <div class="central-icon">







                    <i class="fas fa-layer-group"></i>







                </div>







                <div class="central-text">







                    <h5>







                        Central de Protocolos







                    </h5>







                    <p>







                        Acesse rapidamente os protocolos assistenciais







                        disponíveis no sistema SIS20.







                    </p>







                </div>







            </div>







        </div>







    </div>







    {{-- =========================================================







         SEÇÃO DE PROTOCOLOS







    ========================================================== --}}







    <div class="section-title">







        <div>







            <h5>







                <i class="fas fa-th-large text-primary mr-2"></i>







                Módulos Disponíveis







            </h5>







            <small>







                Selecione o protocolo desejado para gerenciar







            </small>







        </div>







    </div>







    <div class="row compact-row">







        {{-- =====================================================







             PRÓSTATA







        ====================================================== --}}







        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">







            <div class="card access-card">







                <div class="card-body">







                    <div class="access-icon bg-primary-soft text-primary">







                        <i class="fas fa-stethoscope"></i>







                    </div>







                    <div class="access-content">







                        <h6>







                            Próstata







                        </h6>







                        <p>







                            Protocolo assistencial e regulação.







                        </p>







                    </div>







                </div>







                <div class="card-footer">







                    <div class="dropdown w-100">







                        <button







                            type="button"







                            class="btn btn-primary btn-access dropdown-toggle d-inline-flex align-items-center justify-content-center"







                            data-toggle="dropdown"







                            aria-haspopup="true"







                            aria-expanded="false"







                        >







                            <i class="fas fa-arrow-right mr-1"></i>







                            Acessar







                        </button>







                        <div class="dropdown-menu shadow-sm border-0">







                            {{-- REGULAÇÃO --}}







                            <a







                                href="{{ route('protocolos.prostata.regulacao.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-calendar-check text-info"></i>







                                Regulação







                            </a>







                            {{-- ACOMPANHAMENTO --}}







                            <a







                                href="{{ route('protocolos.prostata.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-user-md text-primary"></i>







                                Acompanhamento







                            </a>







                {{-- PESQUISAR PACIENTE --}}







<a







    href="{{ route('protocolos.prostata.pesquisa.index') }}"







    class="dropdown-item"







>







    <i class="fas fa-search text-success"></i>







    Pesquisar Paciente







</a>







                            {{-- REAVALIAÇÃO --}}







                            <a







                                href="{{ route('protocolos.prostata.reavaliacao.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-user-clock text-warning"></i>







                                Reavaliação







                            </a>







                            {{-- TEMPO MÉDIO --}}







                            <a







                                href="{{ route('protocolos.prostata.relatorio.tempo.medio') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-chart-line text-info"></i>







                                Tempo Médio







                            </a>







                            {{-- RELATÓRIO DE ALTA --}}







                            <a







                                href="{{ route('protocolos.prostata.relatorio.alta') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-file-medical-alt text-success"></i>







                                Relatório de Alta







                            </a>







                            {{-- RELATÓRIO DE INATIVOS --}}







                            <a







                                href="{{ route('protocolos.prostata.relatorio.inativos') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-user-slash text-secondary"></i>







                                Relatório de Inativos







                            </a>







                        </div>







                    </div>







                </div>







            </div>







        </div>







        {{-- =====================================================
             TIREOIDE
        ====================================================== --}}
        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-info-soft text-info">
                        <i class="fas fa-procedures"></i>
                    </div>
                    <div class="access-content">
                        <h6>Tireoide</h6>
                        <p>Protocolo de atendimento especializado.</p>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="dropdown w-100">
                        <button
                            type="button"
                            class="btn btn-primary btn-access dropdown-toggle d-inline-flex align-items-center justify-content-center"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-arrow-right mr-1"></i>
                            Acessar
                        </button>

                        <div class="dropdown-menu shadow-sm border-0">
                            {{-- REGULAÇÃO --}}
                            <a href="{{ route('protocolos.tireoide.regulacao.index') }}" class="dropdown-item">
                                <i class="fas fa-calendar-check text-info"></i>
                                Regulação
                            </a>

                            {{-- ACOMPANHAMENTO --}}
                            <a href="{{ route('protocolos.tireoide.index') }}" class="dropdown-item">
                                <i class="fas fa-user-md text-primary"></i>
                                Acompanhamento
                            </a>

                            {{-- PESQUISAR PACIENTE --}}
                            <a href="{{ route('protocolos.tireoide.pesquisa.index') }}" class="dropdown-item">
                                <i class="fas fa-search text-success"></i>
                                Pesquisar Paciente
                            </a>

                            {{-- REAVALIAÇÃO --}}
                            <a href="{{ route('protocolos.tireoide.reavaliacao.index') }}" class="dropdown-item">
                                <i class="fas fa-user-clock text-warning"></i>
                                Reavaliação
                            </a>

                            {{-- TEMPO MÉDIO --}}
                            <a href="{{ route('protocolos.tireoide.relatorio.tempo.medio') }}" class="dropdown-item">
                                <i class="fas fa-chart-line text-info"></i>
                                Tempo Médio
                            </a>

                            {{-- RELATÓRIO DE ALTA --}}
                            <a href="{{ route('protocolos.tireoide.relatorio.alta') }}" class="dropdown-item">
                                <i class="fas fa-file-medical-alt text-success"></i>
                                Relatório de Alta
                            </a>

                            {{-- RELATÓRIO DE INATIVOS --}}
                            <a href="{{ route('protocolos.tireoide.relatorio.inativos') }}" class="dropdown-item">
                                <i class="fas fa-user-slash text-secondary"></i>
                                Relatório de Inativos
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- =====================================================







             ICC







        ====================================================== --}}







        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">







            <div class="card access-card">







                <div class="card-body">







                    <div class="access-icon bg-danger-soft text-danger">







                        <i class="fas fa-heartbeat"></i>







                    </div>







                    <div class="access-content">







                        <h6>







                            ICC







                        </h6>







                        <p>







                            Insuficiência Cardíaca Congestiva.







                        </p>







                    </div>







                </div>







                <div class="card-footer">







                    <div







                        class="btn btn-light btn-access-disabled d-inline-flex align-items-center justify-content-center"







                    >







                        <i class="fas fa-code-branch mr-1"></i>







                        Em desenvolvimento







                    </div>







                </div>







            </div>







        </div>







        {{-- =====================================================







             MAMA







        ====================================================== --}}







        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">







            <div class="card access-card">







                <div class="card-body">







                    <div class="access-icon bg-mama-soft text-mama">







                        <i class="fas fa-ribbon"></i>







                    </div>







                    <div class="access-content">







                        <h6>







                            Mama







                        </h6>







                        <p>







                            Protocolo de rastreio e oncologia.







                        </p>







                    </div>







                </div>







                <div class="card-footer">







                    <div class="dropdown w-100">







                        <button







                            type="button"







                            class="btn btn-primary btn-access dropdown-toggle d-inline-flex align-items-center justify-content-center"







                            data-toggle="dropdown"







                            aria-haspopup="true"







                            aria-expanded="false"







                        >







                            <i class="fas fa-arrow-right mr-1"></i>







                            Acessar







                        </button>







                        <div class="dropdown-menu shadow-sm border-0">







                            {{-- REGULAÇÃO --}}







                            <a







                                href="{{ route('protocolos.mama.regulacao.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-calendar-check text-info"></i>







                                Regulação







                            </a>







                            {{-- ACOMPANHAMENTO --}}







                            <a







                                href="{{ route('protocolos.mama.acompanhamento.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-user-md text-primary"></i>







                                Acompanhamento







                            </a>







                            {{-- ASSISTENTE SOCIAL --}}







                            <a







                                href="{{ route('protocolos.mama.assistente-social.index') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-hands-helping text-success"></i>







                                Assistente Social







                            </a>







                            {{-- RELATÓRIO DE INATIVOS --}}







                            <a







                                  href="{{ route('protocolos.mama.relatorio.inativos') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-user-slash text-warning"></i>







                                Relatório de Inativos







                            </a>







                            {{-- RELATÓRIO DE ALTA --}}







                            <a







                                href="{{ route('protocolos.mama.relatorio.alta') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-file-medical text-success"></i>







                                Relatório de Alta







                            </a>







                            {{-- RELATÓRIO DE TEMPO MÉDIO --}}







                            <a







                                href="{{ route('protocolos.mama.relatorio.tempo.medio') }}"







                                class="dropdown-item"







                            >







                                <i class="fas fa-chart-line text-info"></i>







                                Relatório de Tempo Médio







                            </a>



                            {{-- RELATÓRIO DO SERVIÇO SOCIAL --}}



                            <a



                                href="{{ route('protocolos.mama.relatorio.assistente-social') }}"



                                class="dropdown-item"



                            >



                                <i class="fas fa-hands-helping text-success"></i>



                                Relatório do Serviço Social



                            </a>







                        </div>







                    </div>







                </div>







            </div>







        </div>







        {{-- =====================================================







             NEFROLOGIA







        ====================================================== --}}







        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">







            <div class="card access-card">







                <div class="card-body">







                    <div class="access-icon bg-info-soft text-info">







                        <i class="fas fa-kidneys"></i>







                    </div>







                    <div class="access-content">







                        <h6>







                            Nefrologia







                        </h6>







                        <p>







                            Protocolo de atendimento em nefrologia.







                        </p>







                    </div>







                </div>







                <div class="card-footer">







                    <div







                        class="btn btn-light btn-access-disabled d-inline-flex align-items-center justify-content-center"







                    >







                        <i class="fas fa-code-branch mr-1"></i>







                        Em desenvolvimento







                    </div>







                </div>







            </div>







        </div>







        {{-- =====================================================







             HEMODIÁLISE







        ====================================================== --}}







        <div class="col-12 col-md-6 col-lg-auto protocolos-card-col">







            <div class="card access-card">







                <div class="card-body">







                    <div class="access-icon bg-primary-soft text-primary">







                        <i class="fas fa-tint"></i>







                    </div>







                    <div class="access-content">







                        <h6>







                            Hemodiálise







                        </h6>







                        <p>







                            Protocolo de atendimento em hemodiálise.







                        </p>







                    </div>







                </div>







                <div class="card-footer">







                    <div







                        class="btn btn-light btn-access-disabled d-inline-flex align-items-center justify-content-center"







                    >







                        <i class="fas fa-code-branch mr-1"></i>







                        Em desenvolvimento







                    </div>







                </div>







            </div>







        </div>







    </div>







@stop







@section('css')







<style>







    /*







    |--------------------------------------------------------------------------







    | PADRÃO VISUAL SIS20







    | CENTRAL DE PROTOCOLOS







    |--------------------------------------------------------------------------







    */







    /*







    |--------------------------------------------------------------------------







    | Cabeçalho da página







    |--------------------------------------------------------------------------







    */







    .sis20-protocolos-header {







        margin-bottom: 14px;







    }







    .sis20-protocolos-header h1 {







        margin: 0;







        color: #172554;







        font-size: 24px;







        font-weight: 700;







        line-height: 1.2;







    }







    .sis20-protocolos-header h1 i {







        color: #0d6efd !important;







    }







    .sis20-protocolos-header p {







        margin-top: 4px;







        color: #64748b;







        font-size: 12px;







        line-height: 1.4;







    }







    /*







    |--------------------------------------------------------------------------







    | Central de Protocolos







    |--------------------------------------------------------------------------







    */







    .sis20-central-card {







        margin-bottom: 14px;







        border:







            1px solid #dbe4ee !important;







        border-left:







            4px solid #0d6efd !important;







        border-radius:







            9px !important;







        overflow:







            hidden;







        background:







            linear-gradient(







                135deg,







                #f8fbff 0%,







                #f1f6fc 100%







            );







        box-shadow:







            0 2px 7px







            rgba(15, 23, 42, 0.05);







        transition:







            transform 0.22s ease,







            box-shadow 0.22s ease,







            border-color 0.22s ease;







    }







    .sis20-central-card:hover {







        transform:







            translateY(-2px);







        border-color:







            #bfd2e6 !important;







        box-shadow:







            0 7px 16px







            rgba(15, 23, 42, 0.09);







    }







    .sis20-central-card







        .card-body {







        padding:







            12px 14px !important;







    }







    .central-content {







        display:







            flex;







        align-items:







            center;







        gap:







            11px;







    }







    .central-icon {







        width:







            38px;







        height:







            38px;







        min-width:







            38px;







        display:







            inline-flex;







        align-items:







            center;







        justify-content:







            center;







        border-radius:







            8px;







        background:







            #e4efff;







        color:







            #0d6efd;







        font-size:







            15px;







        transition:







            transform 0.22s ease,







            background 0.22s ease,







            box-shadow 0.22s ease;







    }







    .sis20-central-card:hover







        .central-icon {







        transform:







            scale(1.08)







            rotate(-3deg);







        background:







            #d8e9ff;







        box-shadow:







            0 4px 10px







            rgba(13, 110, 253, 0.12);







    }







    .central-text {







        min-width:







            0;







    }







    .sis20-central-card h5 {







        margin:







            0;







        color:







            #172554;







        font-size:







            15px;







        font-weight:







            700;







        line-height:







            1.25;







    }







    .sis20-central-card p {







        margin:







            3px 0 0;







        color:







            #64748b;







        font-size:







            11px;







        line-height:







            1.4;







    }







    /*







    |--------------------------------------------------------------------------







    | Título da seção







    |--------------------------------------------------------------------------







    */







    .section-title {







        margin-bottom:







            10px;







        display:







            flex;







        align-items:







            center;







        justify-content:







            space-between;







    }







    .section-title h5 {







        margin:







            0;







        color:







            #172554;







        font-size:







            15px;







        font-weight:







            700;







        line-height:







            1.25;







    }







    .section-title h5 i {







        font-size:







            13px;







    }







    .section-title small {







        display:







            block;







        margin-top:







            3px;







        color:







            #64748b;







        font-size:







            11px;







        line-height:







            1.3;







    }







    /*







    |--------------------------------------------------------------------------







    | Grade







    |--------------------------------------------------------------------------







    */







    .compact-row {







        margin-left:







            -5px;







        margin-right:







            -5px;







    }







    .compact-row > [class*="col-"] {







        padding-left:







            5px;







        padding-right:







            5px;







        margin-bottom:







            10px;







    }







    .protocolos-card-col {







        position: relative;







        z-index: 1;







        flex:







            0 0 300px;







        max-width:







            300px;







    }







    /*







    |--------------------------------------------------------------------------







    | Dropdown em primeiro plano







    |--------------------------------------------------------------------------







    | Quando o card está sobre outro card da linha seguinte, o dropdown







    | precisa ficar acima dos demais cards.







    */







    .protocolos-card-col:hover {







        z-index: 1100;







    }







    /*







    |--------------------------------------------------------------------------







    | Cards dos protocolos







    |--------------------------------------------------------------------------







    */







    .access-card {







        position:







            relative;







        min-height:







            132px;







        display:







            flex;







        flex-direction:







            column;







        justify-content:







            space-between;







        /*







        |--------------------------------------------------------------------------







        | IMPORTANTE







        | Não usar overflow:hidden aqui.







        | O dropdown precisa ultrapassar o card.







        |--------------------------------------------------------------------------







        */







        overflow:







            visible;







        border:







            1px solid #dbe4ee !important;







        border-radius:







            9px !important;







        background:







            #ffffff;







        box-shadow:







            0 2px 7px







            rgba(15, 23, 42, 0.05);







        transition:







            transform 0.24s ease,







            box-shadow 0.24s ease,







            border-color 0.24s ease;







    }







    /*







    |--------------------------------------------------------------------------







    | Barra superior







    |--------------------------------------------------------------------------







    */







    .access-card::before {







        content:







            '';







        position:







            absolute;







        top:







            0;







        left:







            0;







        right:







            0;







        height:







            3px;







        border-top-left-radius:







            9px;







        border-top-right-radius:







            9px;







        background:







            #dbe4ee;







        transition:







            background 0.24s ease;







    }







    .access-card:hover {







        position: relative;







        z-index: 1101;







        transform:







            translateY(-4px);







        border-color:







            #b8cce1 !important;







        box-shadow:







            0 10px 22px







            rgba(15, 23, 42, 0.11),







            0 3px 8px







            rgba(13, 110, 253, 0.05);







    }







    .access-card:hover::before {







        background:







            #0d6efd;







    }







    /*







    |--------------------------------------------------------------------------







    | Corpo do card







    |--------------------------------------------------------------------------







    */







    .access-card







        .card-body {







        min-height:







            88px;







        padding:







            16px 14px 12px;







        display:







            flex;







        align-items:







            center;







    }







    /*







    |--------------------------------------------------------------------------







    | Ícone do protocolo







    |--------------------------------------------------------------------------







    */







    .access-icon {







        width:







            42px;







        height:







            42px;







        min-width:







            42px;







        margin-right:







            11px;







        display:







            inline-flex;







        align-items:







            center;







        justify-content:







            center;







        border-radius:







            9px;







        font-size:







            16px;







        transition:







            transform 0.25s ease,







            box-shadow 0.25s ease,







            filter 0.25s ease;







    }







    .access-card:hover







        .access-icon {







        transform:







            scale(1.10)







            rotate(-4deg);







        box-shadow:







            0 5px 12px







            rgba(15, 23, 42, 0.10);







        filter:







            saturate(1.08);







    }







    /*







    |--------------------------------------------------------------------------







    | Conteúdo







    |--------------------------------------------------------------------------







    */







    .access-content {







        min-width:







            0;







    }







    .access-content h6 {







        margin:







            0 0 4px;







        color:







            #172554;







        font-size:







            15px;







        font-weight:







            700;







        line-height:







            1.25;







    }







    .access-content p {







        margin:







            0;







        color:







            #64748b;







        font-size:







            12px;







        line-height:







            1.4;







    }







    /*







    |--------------------------------------------------------------------------







    | Rodapé







    |--------------------------------------------------------------------------







    */







    .access-card







        .card-footer {







        position:







            relative;







        z-index:







            10;







        padding:







            9px 12px;







        background:







            #f8fafc;







        border-top:







            1px solid #e5edf5;







        border-bottom-left-radius:







            9px;







        border-bottom-right-radius:







            9px;







    }







    /*







    |--------------------------------------------------------------------------







    | Dropdown







    |--------------------------------------------------------------------------







    */







    .access-card







        .dropdown {







        position:







            relative;







        z-index:







            20;







        width:







            100%;







    }







    .access-card







        .dropdown-menu {







        position:







            absolute;







        z-index:







            1050;







        min-width:







            100%;







        margin-top:







            5px;







        padding:







            5px;







        border:







            1px solid #dbe4ee !important;







        border-radius:







            7px;







        background:







            #ffffff;







        box-shadow:







            0 10px 25px







            rgba(15, 23, 42, 0.12);







        font-size:







            12px;







    }







    .access-card







        .dropdown-item {







        min-height:







            34px;







        padding:







            7px 9px;







        border-radius:







            5px;







        color:







            #334155;







        font-size:







            12px;







        font-weight:







            600;







        display:







            flex;







        align-items:







            center;







        transition:







            background 0.16s ease,







            color 0.16s ease,







            padding-left 0.16s ease;







    }







    .access-card







        .dropdown-item:hover {







        padding-left:







            12px;







        background:







            #f1f5f9;







        color:







            #172554;







    }







    .access-card







        .dropdown-item i {







        width:







            18px;







        margin-right:







            7px;







        text-align:







            center;







        font-size:







            12px;







    }







    /*







    |--------------------------------------------------------------------------







    | Botão Acessar







    |--------------------------------------------------------------------------







    */







    .access-card







        .btn-access {







        position:







            relative;







        z-index:







            21;







        width:







            100%;







        min-height:







            36px;







        padding:







            7px 14px;







        border-radius:







            6px;







        font-size:







            12px;







        font-weight:







            700;







        line-height:







            1.4;







        transition:







            transform 0.18s ease,







            box-shadow 0.18s ease,







            background 0.18s ease;







    }







    .access-card







        .btn-access:hover {







        transform:







            translateY(-1px);







        box-shadow:







            0 5px 10px







            rgba(13, 110, 253, 0.18);







    }







    /*







    |--------------------------------------------------------------------------







    | Botões dos módulos ainda não disponíveis







    |--------------------------------------------------------------------------







    */







    .access-card







        .btn-access-disabled {







        width:







            100%;







        min-height:







            36px;







        padding:







            7px 14px;







        border-radius:







            6px;







        border:







            1px solid #dbe4ee !important;







        background:







            #f8fafc;







        color:







            #64748b !important;







        font-size:







            12px;







        font-weight:







            700;







        line-height:







            1.4;







        transition:







            background 0.18s ease,







            border-color 0.18s ease,







            color 0.18s ease;







    }







    .access-card:hover







        .btn-access-disabled {







        background:







            #f1f5f9;







        border-color:







            #cbd5e1 !important;







        color:







            #475569 !important;







    }







    /*







    |--------------------------------------------------------------------------







    | Cores suaves







    |--------------------------------------------------------------------------







    */







    .bg-primary-soft {







        background:







            #dbeafe;







    }







    .bg-info-soft {







        background:







            #cffafe;







    }







    .bg-danger-soft {







        background:







            #fee2e2;







    }







    .bg-mama-soft {







        background:







            #fce7f3;







    }







    .text-mama {







        color:







            #db2777 !important;







    }







    /*







    |--------------------------------------------------------------------------







    | Responsividade







    |--------------------------------------------------------------------------







    */







    @media (max-width: 991.98px) {







        .protocolos-card-col {







            flex:







                0 0 50%;







            max-width:







                50%;







        }







    }







    @media (max-width: 767.98px) {







        .sis20-protocolos-header h1 {







            font-size:







                21px;







        }







        .sis20-protocolos-header p {







            font-size:







                11.5px;







        }







        .sis20-central-card







            .card-body {







            padding:







                11px 12px !important;







        }







        .section-title h5 {







            font-size:







                14px;







        }







        .access-content h6 {







            font-size:







                14px;







        }







        .access-content p {







            font-size:







                11.5px;







        }







    }







    @media (max-width: 575.98px) {







        .protocolos-card-col {







            flex:







                0 0 100%;







            max-width:







                100%;







        }







        .access-card {







            min-height:







                126px;







        }







        .access-card







            .card-body {







            min-height:







                82px;







            padding:







                14px;







        }







        .access-icon {







            width:







                40px;







            height:







                40px;







            min-width:







                40px;







        }







    }







    /*







    |--------------------------------------------------------------------------







    | Acessibilidade







    |--------------------------------------------------------------------------







    */







    @media (prefers-reduced-motion: reduce) {







        .sis20-central-card,







        .access-card,







        .access-card *,







        .central-icon {







            transition:







                none !important;







        }







    }







</style>







@stop