@extends('adminlte::page')

@section('title', 'Malote')

@section('content_header')
    <div class="sis20-malote-header">
        <h1><i class="fas fa-box-open text-primary mr-2"></i>Malote</h1>
        <p>Gestão e acompanhamento de protocolos de envio entre unidades e CTA.</p>
    </div>
@stop

@section('content')
    <div class="card sis20-malote-central mb-3">
        <div class="card-body">
            <div class="central-content">
                <div class="central-icon"><i class="fas fa-layer-group"></i></div>
                <div class="central-text">
                    <h5>Central do Malote</h5>
                    <p>Acesse rapidamente as funcionalidades de envio, recebimento e acompanhamento de documentos.</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section-title">
        <div>
            <h5><i class="fas fa-th-large text-primary mr-2"></i>Módulos Disponíveis</h5>
            <small>Selecione a funcionalidade desejada para continuar.</small>
        </div>
    </div>

    @php
        $temAcessoOperacional = (bool) ($temAcessoOperacional ?? false);

        // Os controles CTA e Transporte Físico são independentes
        // do campo ativo, conforme os toggles da tela /malote-acessos.
        $temAcessoAdministrativo = (bool) ($temAcessoAdministrativo ?? false);
        $temAcessoTransporteFisico = (bool) ($temAcessoTransporteFisico ?? false);

        // Regra de exibição:
        // - sem transporte: exibe os módulos básicos;
        // - somente transporte: exibe exclusivamente Transporte Físico;
        // - administrativo + transporte: exibe todos os módulos.
        $exibirModulosOperacionais = !$temAcessoTransporteFisico
            || $temAcessoAdministrativo;
    @endphp

    <div class="row compact-row">
        @if ($exibirModulosOperacionais)
        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-primary-soft text-primary"><i class="fas fa-file-alt"></i></div>
                    <div class="access-content">
                        <h6>Gerenciamento e Recebimento de Protocolos e Malotes</h6>
                        <p>Envio, recebimento, conferência e acompanhamento dos protocolos.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('malote-protocolos.index') }}" class="btn btn-primary btn-access d-flex align-items-center justify-content-center">
                        <i class="fas fa-arrow-right mr-1"></i> Acessar
                    </a>
                </div>
            </div>
        </div>

        {{-- CADASTRO DE PROTOCOLOS --}}
        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-info-soft text-info">
                        <i class="fas fa-file-medical-alt"></i>
                    </div>
                    <div class="access-content">
                        <h6>Cadastro de Protocolos</h6>
                        <p>Acesse as opções de cadastro de protocolos e protocolos destinados a malote.</p>
                    </div>
                </div>

                <div class="card-footer">
                    <div class="dropdown cadastro-dropdown">
                        <button
                            type="button"
                            class="btn btn-primary btn-access dropdown-toggle d-flex align-items-center justify-content-center"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-plus mr-1"></i>
                            Cadastrar protocolo
                        </button>

                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('malote-protocolos.create') }}">
                                <i class="fas fa-file-alt text-primary mr-2"></i>
                                Novo Protocolo
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malotes.cadastro.create') }}">
                                <i class="fas fa-box text-info mr-2"></i>
                                Protocolo para Malote
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote-protocolos.localizar') }}">
                                <i class="fas fa-search text-warning mr-2"></i>
                                Localizar Protocolo
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-success-soft text-success"><i class="fas fa-box"></i></div>
                    <div class="access-content">
                        <h6>Enviar Malote</h6>
                        <p>Montagem, lacre e envio de malotes para o CTA.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('malotes-envio.create') }}" class="btn btn-success btn-access d-flex align-items-center justify-content-center">
                        <i class="fas fa-paper-plane mr-1"></i> Enviar malote
                    </a>
                </div>
            </div>
        </div>

        @if ($temAcessoAdministrativo)
        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-primary-soft text-primary"><i class="fas fa-list-alt"></i></div>
                    <div class="access-content">
                        <h6>Fila de destinos</h6>
                        <p>Protocolos liberados pela CTA, agrupados por unidade de destino para montagem de malotes.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <a
                        href="{{ route('malote.fila-destinos.index') }}"
                        class="btn btn-primary btn-access d-flex align-items-center justify-content-center"
                    >
                        <i class="fas fa-arrow-right mr-1"></i>
                        Acessar fila
                    </a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-info-soft text-info"><i class="fas fa-building"></i></div>
                    <div class="access-content">
                        <h6>Setores de Recebimento CTA</h6>
                        <p>Cadastro dos setores, e-mails institucionais e usuários responsáveis.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="dropdown cadastro-dropdown">
                        <button
                            type="button"
                            class="btn btn-info btn-access dropdown-toggle d-flex align-items-center justify-content-center"
                            data-toggle="dropdown"
                            aria-haspopup="true"
                            aria-expanded="false"
                        >
                            <i class="fas fa-users-cog mr-1"></i>
                            Gerenciar setor e usuários
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('malote-setores.index') }}">
                                <i class="fas fa-users-cog text-info mr-2"></i>
                                Cadastrar Setores e Usuários do CTA
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote.cta.recebimentos-email.index') }}">
                                <i class="fas fa-envelope text-primary mr-2"></i>
                                Confirmar Recebimento e Enviar E-mail
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote.cta.retirada-protocolo.index') }}">
                                <i class="fas fa-hand-holding"></i>
                                Registrar Retirada Física de Protocolo
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote.fila-destinos.sede.index') }}">
                                <i class="fas fa-boxes text-success mr-2"></i>
                                Consultar Malotes Enviados à SEDE
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote-itens-cadastro.index') }}">
                                <i class="fas fa-layer-group text-info mr-2"></i>
                                Cadastrar Categorias e Tipos de Itens
                            </a>

                            <div class="dropdown-divider"></div>

                            <a class="dropdown-item" href="{{ route('malote-setores.bloqueio-nao-conformidades.index') }}">
                                <i class="fas fa-user-lock text-danger mr-2"></i>
                                Configurar Bloqueio por Não Conformidade
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        @endif

        {{-- RELATÓRIOS: card criado; funcionalidades ainda não disponíveis --}}
        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-info-soft text-info">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="access-content">
                        <h6>Relatórios</h6>
                        <p>Consulte os relatórios de acompanhamento do Malote.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <button type="button" class="btn btn-secondary btn-access" disabled>
                        <i class="fas fa-clock mr-1"></i> Em breve
                    </button>
                </div>
            </div>
        </div>

        @endif

        @if ($temAcessoTransporteFisico)
        <div class="col-12 col-md-6 col-lg-auto malote-card-col">
            <div class="card access-card">
                <div class="card-body">
                    <div class="access-icon bg-warning-soft text-warning"><i class="fas fa-truck"></i></div>
                    <div class="access-content">
                        <h6>Transporte Físico de Protocolos</h6>
                        <p>Retirada pelo motorista, confirmação de entrega na unidade e consulta das movimentações físicas.</p>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="dropdown cadastro-dropdown">
                        <button type="button" class="btn btn-warning btn-access dropdown-toggle d-flex align-items-center justify-content-center" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            <i class="fas fa-truck mr-1"></i> Acessar transporte físico
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="{{ route('malote.transporte-fisico.motorista') }}"><i class="fas fa-box-open text-primary mr-2"></i> Área do Motorista</a>
                            <a class="dropdown-item" href="{{ route('malote.transporte-fisico.recebimento') }}"><i class="fas fa-clipboard-check text-success mr-2"></i> Confirmar Recebimento Físico</a>
                            <a class="dropdown-item" href="{{ route('malote.transporte-fisico.consulta') }}"><i class="fas fa-history text-info mr-2"></i> Consulta de Movimentações</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>
@stop

@section('css')
<style>
.sis20-malote-header{margin-bottom:14px}.sis20-malote-header h1{margin:0;color:#172554;font-size:24px;font-weight:700;line-height:1.2}.sis20-malote-header p{margin-top:4px;color:#64748b;font-size:12px;line-height:1.4}
.sis20-malote-central{border:1px solid #dbe4ee!important;border-left:4px solid #0d6efd!important;border-radius:9px!important;background:linear-gradient(135deg,#f8fbff 0%,#f1f6fc 100%);box-shadow:0 2px 7px rgba(15,23,42,.05)}.sis20-malote-central .card-body{padding:12px 14px!important}.central-content{display:flex;align-items:center;gap:11px}.central-icon{width:38px;height:38px;min-width:38px;display:inline-flex;align-items:center;justify-content:center;border-radius:8px;background:#e4efff;color:#0d6efd;font-size:15px}.sis20-malote-central h5{margin:0;color:#172554;font-size:15px;font-weight:700;line-height:1.25}.sis20-malote-central p{margin:3px 0 0;color:#64748b;font-size:11px;line-height:1.4}
.section-title{margin-bottom:10px;display:flex;align-items:center;justify-content:space-between}.section-title h5{margin:0;color:#172554;font-size:15px;font-weight:700;line-height:1.25}.section-title small{display:block;margin-top:3px;color:#64748b;font-size:11px;line-height:1.3}
.compact-row{margin-left:-5px;margin-right:-5px}.compact-row>[class*="col-"]{padding-left:5px;padding-right:5px;margin-bottom:10px}.malote-card-col{position:relative;z-index:1;flex:0 0 300px;max-width:300px}.malote-card-col:hover{z-index:5}.access-card{position:relative;min-height:132px;display:flex;flex-direction:column;justify-content:space-between;overflow:visible;border:1px solid #dbe4ee!important;border-radius:9px!important;background:#fff;box-shadow:0 2px 7px rgba(15,23,42,.05);transition:transform .24s ease,box-shadow .24s ease,border-color .24s ease}.access-card:before{content:'';position:absolute;top:0;left:0;right:0;height:3px;border-top-left-radius:9px;border-top-right-radius:9px;background:#dbe4ee}.access-card:hover{transform:translateY(-3px);border-color:#b8cce1!important;box-shadow:0 8px 18px rgba(15,23,42,.1)}.access-card:hover:before{background:#0d6efd}.access-card .card-body{min-height:88px;padding:16px 14px 12px;display:flex;align-items:center;gap:12px}.access-icon{width:46px;height:46px;min-width:46px;display:flex;align-items:center;justify-content:center;border-radius:10px;font-size:18px}.bg-primary-soft{background:#dbeafe}.bg-success-soft{background:#d1fae5}.bg-warning-soft{background:#fef3c7}.bg-info-soft{background:#cffafe}.access-content{min-width:0}.access-content h6{margin:0 0 4px;color:#172554;font-size:14px;font-weight:700;line-height:1.25}.access-content p{margin:0;color:#64748b;font-size:11px;line-height:1.4}.access-card .card-footer{padding:8px 12px;background:#fff;border-top:1px solid #e5edf5;border-radius:0 0 9px 9px}.btn-access{width:100%;min-height:36px;font-size:12px;font-weight:600;border-radius:6px}.btn-access-disabled{width:100%;min-height:36px;font-size:11px;font-weight:600;color:#64748b;background:#f8fafc;border:1px solid #dbe4ee;border-radius:6px;white-space:normal;cursor:not-allowed;opacity:1}

/* Menu suspenso do cadastro de protocolos */
.cadastro-dropdown{width:100%}.cadastro-dropdown .dropdown-menu{width:100%;min-width:100%;padding:5px 0;border:1px solid #dbe4ee;border-radius:7px;box-shadow:0 6px 16px rgba(15,23,42,.12)}.cadastro-dropdown .dropdown-item{padding:9px 12px;color:#334155;font-size:12px;font-weight:600}.cadastro-dropdown .dropdown-item:hover{background:#f1f6fc;color:#0d6efd}.cadastro-dropdown .dropdown-divider{margin:4px 0}

@media(max-width:767.98px){.malote-card-col{flex:0 0 100%;max-width:100%}.access-card .card-body{padding:14px 12px}}
</style>
@stop
