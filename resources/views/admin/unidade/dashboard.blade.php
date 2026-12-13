@extends('adminlte::page')

@section('title', 'Dashboards da Unidade')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="m-0">
                <i class="fas fa-th-large mr-2 text-primary"></i>
                Dashboards da Unidade
            </h1>
            <small class="text-muted">
                Gerencie as visões disponíveis para os usuários de cada unidade.
            </small>
        </div>
    </div>
@stop

@section('content')

    {{-- ================================================================ --}}
    {{-- ADMINISTRAÇÃO GERAL                                              --}}
    {{-- ================================================================ --}}

    <div class="card card-outline card-danger shadow-sm">

        <div class="card-header p-0">

            <button
                type="button"
                class="btn btn-link btn-block text-left px-3 py-3 text-dark"
                data-toggle="collapse"
                data-target="#administracaoGeral"
                aria-expanded="false"
                aria-controls="administracaoGeral"
            >
                <i class="fas fa-sliders-h mr-2 text-danger"></i>
                <strong>Administração geral</strong>
                <i class="fas fa-chevron-down float-right mt-1 text-muted"></i>
            </button>

        </div>

        <div id="administracaoGeral" class="collapse">

            <div class="card-body">

                <div class="alert alert-warning mb-3">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle mr-3 mt-1"></i>
                        <div>
                            <strong>Atenção!</strong>
                            <div class="mt-1">
                                As ações abaixo aplicam-se ao dashboard selecionado para
                                <strong>todos os usuários ativos de todas as unidades</strong>.
                            </div>
                            <div class="mt-1 small">
                                A operação não altera usuários, senhas, cargos, roles ou outras permissões.
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row align-items-end">

                    <div class="col-12 col-md-7">
                        <div class="form-group mb-md-0">
                            <label for="dashboardGlobal">Dashboard</label>

                            <select id="dashboardGlobal" class="form-control">
                                <option value=""></option>
                                @foreach($dashboards as $dashboard)
                                    <option value="{{ $dashboard->id }}">
                                        {{ strtoupper($dashboard->modulo) }} - {{ $dashboard->nome }}
                                    </option>
                                @endforeach
                            </select>

                            <small class="form-text text-muted">
                                Selecione uma visão para liberar ou retirar globalmente.
                            </small>
                        </div>
                    </div>

                    <div class="col-12 col-md-5 mt-3 mt-md-0">
                        <div class="row">
                            <div class="col-6">
                                <button
                                    type="button"
                                    id="btnLiberarTodas"
                                    class="btn btn-success btn-block"
                                >
                                    <i class="fas fa-user-check mr-1"></i>
                                    Liberar para todas
                                </button>
                            </div>

                            <div class="col-6">
                                <button
                                    type="button"
                                    id="btnRetirarTodas"
                                    class="btn btn-danger btn-block"
                                >
                                    <i class="fas fa-user-minus mr-1"></i>
                                    Retirar de todas
                                </button>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </div>
    </div>

    {{-- ================================================================ --}}
    {{-- SELEÇÃO DA UNIDADE                                                --}}
    {{-- ================================================================ --}}

    <div class="card card-primary card-outline shadow-sm">

        <div class="card-header">
            <h3 class="card-title mb-0">
                <i class="fas fa-hospital mr-2"></i>
                Selecionar Unidade
            </h3>
        </div>

        <div class="card-body">
            <div class="row">

                <div class="col-12 col-md-8">
                    <div class="form-group mb-0">
                        <label for="idunidade">Unidade</label>

                        <select id="idunidade" class="form-control">
                            <option value=""></option>

                            @foreach($unidades as $unidade)
                                <option value="{{ $unidade->idunidade }}">
                                    {{ $unidade->unidade }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="unidade-resumo">
                        <div class="resumo-icone">
                            <i class="fas fa-users"></i>
                        </div>

                        <div>
                            <div class="resumo-label">Usuários ativos</div>
                            <div class="resumo-total" id="totalUsuarios">-</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>


    {{-- ================================================================ --}}
    {{-- DASHBOARDS DA UNIDADE                                             --}}
    {{-- ================================================================ --}}

    <div id="painelDashboards" style="display: none;">

        <div class="card card-outline card-primary shadow-sm">

            <div class="card-header">
                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-th-large mr-2 text-primary"></i>
                        Dashboards da unidade
                    </h3>

                    <span class="badge badge-primary" id="nomeUnidadeSelecionada"></span>
                </div>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th style="width: 22%;">Dashboard</th>
                                <th style="width: 34%;">Descrição</th>
                                <th class="text-center" style="width: 14%;">Com acesso</th>
                                <th class="text-center" style="width: 14%;">Sem acesso</th>
                                <th class="text-center" style="width: 16%;">Ações</th>
                            </tr>
                        </thead>

                        <tbody id="tabelaDashboards"></tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>


    {{-- ================================================================ --}}
    {{-- MENSAGEM INICIAL                                                  --}}
    {{-- ================================================================ --}}

    <div id="mensagemInicial" class="card card-outline card-secondary shadow-sm">
        <div class="card-body text-center py-5">
            <i class="fas fa-hospital-user fa-3x text-muted mb-3"></i>

            <h5 class="text-muted">Selecione uma unidade</h5>

            <p class="text-muted mb-0">
                Digite o nome da unidade para localizar e visualizar seus dashboards.
            </p>
        </div>
    </div>

@stop

@section('css')

    <link
        href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css"
        rel="stylesheet"
    />

    <style>
        .card {
            border-radius: 7px;
        }

        .unidade-resumo {
            min-height: 68px;
            background: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            display: flex;
            align-items: center;
            padding: 10px 15px;
            margin-top: 30px;
        }

        .resumo-icone {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #007bff;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
        }

        .resumo-label {
            font-size: 12px;
            color: #6c757d;
        }

        .resumo-total {
            font-size: 21px;
            font-weight: 700;
            line-height: 22px;
        }

        .modulo-linha td {
            padding: 11px 15px !important;
            background: #f1f3f5;
            border-top: 3px solid #007bff !important;
            border-bottom: 1px solid #dee2e6 !important;
        }

        .modulo-titulo {
            display: flex;
            align-items: center;
            font-size: 15px;
            font-weight: 700;
            color: #343a40;
            text-transform: uppercase;
            letter-spacing: .3px;
        }

        .modulo-icone {
            width: 32px;
            height: 32px;
            border-radius: 6px;
            background: #007bff;
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 10px;
            font-size: 14px;
        }

        .modulo-contador {
            margin-left: auto;
            font-size: 11px;
            font-weight: 600;
            color: #6c757d;
            text-transform: none;
        }

        .dashboard-linha td {
            padding-top: 13px !important;
            padding-bottom: 13px !important;
            vertical-align: middle;
        }

        .dashboard-linha:hover {
            background-color: #f8f9fa;
        }

        .dashboard-nome {
            display: flex;
            align-items: center;
            font-size: 14px;
            font-weight: 600;
            color: #343a40;
        }

        .dashboard-nome i {
            width: 28px;
            margin-right: 5px;
            text-align: center;
        }

        .dashboard-descricao {
            font-size: 12px;
            color: #6c757d;
            line-height: 17px;
        }

        .acesso-numero {
            font-size: 19px;
            font-weight: 700;
            line-height: 21px;
        }

        .acesso-label {
            font-size: 10px;
            color: #6c757d;
            margin-top: 2px;
        }

        .btn-acao {
            min-width: 92px;
            margin: 2px;
        }

        .dashboard-vazio td {
            padding: 35px !important;
        }


        /* ================================================================
         * PADRÃO VISUAL SIS20 — MODERNO E COMPACTO
         * ================================================================ */

        .content-header {
            padding-top: 6px;
            padding-bottom: 10px;
        }

        .content-header h1 {
            font-size: 24px;
            font-weight: 500;
            line-height: 1.2;
        }

        .content-header small {
            display: block;
            margin-top: 2px;
            font-size: 12px;
            line-height: 1.4;
        }

        .card {
            margin-bottom: 14px;
            border-radius: 7px;
        }

        .card-header {
            padding: 10px 14px;
        }

        .card-title {
            font-size: 15px;
            line-height: 1.3;
        }

        .card-body {
            padding: 14px;
        }

        .form-group label,
        label {
            font-size: 12px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .form-control,
        .custom-select,
        select.form-control {
            font-size: 12px;
            min-height: 36px;
        }

        .form-text,
        .text-muted.small,
        small.form-text {
            font-size: 11px;
            line-height: 1.4;
        }

        .alert {
            font-size: 12px;
            padding: 10px 12px;
            line-height: 1.4;
        }

        .alert strong {
            font-weight: 600;
        }

        .unidade-resumo {
            min-height: 64px;
            margin-top: 27px;
            padding: 9px 12px;
        }

        .resumo-icone {
            width: 40px;
            height: 40px;
            margin-right: 10px;
        }

        .resumo-label {
            font-size: 11px;
        }

        .resumo-total {
            font-size: 24px;
            line-height: 24px;
        }

        .select2-container--default .select2-selection--single {
            height: 36px;
            border-color: #ced4da;
            border-radius: 4px;
        }

        .select2-container--default
        .select2-selection--single
        .select2-selection__rendered {
            font-size: 12px;
            line-height: 34px;
            color: #495057;
        }

        .select2-container--default
        .select2-selection--single
        .select2-selection__arrow {
            height: 34px;
        }

        .select2-dropdown,
        .select2-results__option,
        .select2-search__field {
            font-size: 12px;
        }

        #administracaoGeral > .card-header .btn {
            font-size: 12px;
            padding: 9px 12px;
        }

        #btnLiberarTodas,
        #btnRetirarTodas,
        .btn-acao {
            font-size: 12px;
            line-height: 1.2;
        }

        .btn-acao {
            min-width: 82px;
            min-height: 32px;
            padding: 6px 9px;
        }

        .table {
            font-size: 12.5px;
        }

        .table thead th {
            font-size: 11.5px;
            font-weight: 600;
            padding: 9px 10px;
            vertical-align: middle;
        }

        .dashboard-linha td {
            padding: 10px 10px !important;
        }

        .dashboard-nome {
            font-size: 12.5px;
            font-weight: 600;
        }

        .dashboard-nome i {
            width: 24px;
            margin-right: 4px;
        }

        .dashboard-descricao {
            font-size: 11.5px;
            line-height: 16px;
        }

        .acesso-numero {
            font-size: 18px;
            line-height: 20px;
        }

        .acesso-label {
            font-size: 10px;
        }

        .modulo-linha td {
            padding: 8px 10px !important;
            border-top-width: 2px !important;
        }

        .modulo-titulo {
            font-size: 14px;
        }

        .modulo-icone {
            width: 29px;
            height: 29px;
            margin-right: 8px;
            font-size: 13px;
        }

        .modulo-contador {
            font-size: 10.5px;
        }

        #mensagemInicial .card-body {
            padding: 34px 20px !important;
        }

        #mensagemInicial h5 {
            font-size: 15px;
            margin-bottom: 5px;
        }

        #mensagemInicial p {
            font-size: 12px;
        }

        @media (max-width: 768px) {
            .content-header h1 {
                font-size: 22px;
            }

            .content-header small {
                font-size: 11.5px;
            }

            .card-header,
            .card-body {
                padding-left: 12px;
                padding-right: 12px;
            }

            .unidade-resumo {
                margin-top: 12px;
            }

            .table {
                min-width: 760px;
            }

            .dashboard-linha td {
                padding: 9px 8px !important;
            }
        }

    </style>
@stop

@section('js')

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    <script>
        /* ================================================================
         * DADOS VINDOS DO CONTROLLER
         * ================================================================ */

        const dashboards = @json($dashboards);
        const acessos = @json($acessos);
        const usuariosPorUnidade = @json($usuariosPorUnidade);
        const urlDashboard = @json(route('admin.unidade.dashboard.store'));
        const csrfToken = @json(csrf_token());


        /* ================================================================
         * FUNÇÕES AUXILIARES
         * ================================================================ */

        function escapeHtml(valor) {
            return String(valor ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#039;');
        }


        function nomeUnidadeAtual() {

            const select = document.getElementById('idunidade');

            if (!select || !select.value) {
                return '';
            }

            return select.options[select.selectedIndex].text.trim();
        }


        /* ================================================================
         * CARREGA OS DASHBOARDS DA UNIDADE
         * ================================================================ */

        function carregarUnidade() {

            const select = document.getElementById('idunidade');
            const painel = document.getElementById('painelDashboards');
            const mensagem = document.getElementById('mensagemInicial');
            const total = document.getElementById('totalUsuarios');
            const nome = document.getElementById('nomeUnidadeSelecionada');
            const tabela = document.getElementById('tabelaDashboards');

            if (!select) {
                return;
            }

            const idUnidade = String(select.value || '');

            if (!idUnidade) {

                if (painel) {
                    painel.style.display = 'none';
                }

                if (mensagem) {
                    mensagem.style.display = 'block';
                }

                if (total) {
                    total.textContent = '-';
                }

                if (nome) {
                    nome.textContent = '';
                }

                if (tabela) {
                    tabela.innerHTML = '';
                }

                return;
            }

            const option = select.options[select.selectedIndex];
            const unidadeNome = option ? option.text.trim() : '';
            const totalUsuarios = Number(usuariosPorUnidade[idUnidade] || 0);

            if (total) {
                total.textContent = totalUsuarios;
            }

            if (nome) {
                nome.textContent = unidadeNome;
            }

            if (mensagem) {
                mensagem.style.display = 'none';
            }

            if (painel) {
                painel.style.display = 'block';
            }

            montarDashboards(idUnidade, totalUsuarios, unidadeNome);
        }


        /* ================================================================
         * MONTA A TABELA
         * ================================================================ */

        function montarDashboards(idUnidade, totalUsuarios, unidadeNome) {

            const tabela = document.getElementById('tabelaDashboards');

            if (!tabela) {
                return;
            }

            let html = '';
            let moduloAtual = null;

            dashboards.forEach(function (dashboard) {

                if (moduloAtual !== dashboard.modulo) {

                    moduloAtual = dashboard.modulo;

                    const quantidadeModulo = dashboards.filter(function (item) {
                        return item.modulo === moduloAtual;
                    }).length;

                    html += `
                        <tr class="modulo-linha">
                            <td colspan="5">
                                <div class="modulo-titulo">
                                    <span class="modulo-icone">
                                        <i class="${escapeHtml(dashboard.icone || 'fas fa-layer-group')}"></i>
                                    </span>

                                    <span>${escapeHtml(moduloAtual)}</span>

                                    <span class="modulo-contador">
                                        ${quantidadeModulo}
                                        ${quantidadeModulo === 1 ? 'visão' : 'visões'}
                                    </span>
                                </div>
                            </td>
                        </tr>
                    `;
                }

                const chave = idUnidade + '_' + dashboard.id;
                const comAcesso = Number(acessos[chave] || 0);
                const semAcesso = Math.max(totalUsuarios - comAcesso, 0);

                html += `
                    <tr class="dashboard-linha">

                        <td>
                            <div class="dashboard-nome">
                                <i class="${escapeHtml(dashboard.icone || 'fas fa-th-large')} text-primary"></i>
                                <span>${escapeHtml(dashboard.nome)}</span>
                            </div>
                        </td>

                        <td>
                            <div class="dashboard-descricao">
                                ${escapeHtml(dashboard.descricao || '')}
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="acesso-numero text-success">${comAcesso}</div>
                            <div class="acesso-label">usuários</div>
                        </td>

                        <td class="text-center">
                            <div class="acesso-numero text-warning">${semAcesso}</div>
                            <div class="acesso-label">usuários</div>
                        </td>

                        <td class="text-center">

                            <button
                                type="button"
                                class="btn btn-success btn-sm btn-acao btn-liberar-dashboard"
                                data-dashboard-id="${dashboard.id}"
                                data-dashboard-nome="${escapeHtml(dashboard.nome)}"
                                data-unidade-id="${idUnidade}"
                                data-unidade-nome="${escapeHtml(unidadeNome)}"
                            >
                                <i class="fas fa-user-check mr-1"></i>
                                Liberar
                            </button>

                            <button
                                type="button"
                                class="btn btn-danger btn-sm btn-acao btn-retirar-dashboard"
                                data-dashboard-id="${dashboard.id}"
                                data-dashboard-nome="${escapeHtml(dashboard.nome)}"
                                data-unidade-id="${idUnidade}"
                                data-unidade-nome="${escapeHtml(unidadeNome)}"
                            >
                                <i class="fas fa-user-minus mr-1"></i>
                                Retirar
                            </button>

                        </td>
                    </tr>
                `;
            });

            if (!html) {
                html = `
                    <tr class="dashboard-vazio">
                        <td colspan="5" class="text-center text-muted">
                            <i class="fas fa-th-large fa-2x mb-2"></i>
                            <br>
                            Nenhum dashboard ativo encontrado.
                        </td>
                    </tr>
                `;
            }

            tabela.innerHTML = html;
        }


        /* ================================================================
         * FORMULÁRIO DE AÇÃO
         * ================================================================ */

        function enviarAcao(idUnidade, dashboardId, acao) {

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = urlDashboard;

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = csrfToken;
            form.appendChild(token);

            const unidade = document.createElement('input');
            unidade.type = 'hidden';
            unidade.name = 'idunidade';
            unidade.value = idUnidade;
            form.appendChild(unidade);

            const dashboard = document.createElement('input');
            dashboard.type = 'hidden';
            dashboard.name = 'dashboard_id';
            dashboard.value = dashboardId;
            form.appendChild(dashboard);

            const acaoInput = document.createElement('input');
            acaoInput.type = 'hidden';
            acaoInput.name = 'acao';
            acaoInput.value = acao;
            form.appendChild(acaoInput);

            document.body.appendChild(form);
            form.submit();
        }


        function enviarAcaoGlobal(dashboardId, acaoValor) {

            const form = document.createElement('form');
            form.method = 'POST';
            form.action = urlDashboard;

            const token = document.createElement('input');
            token.type = 'hidden';
            token.name = '_token';
            token.value = csrfToken;
            form.appendChild(token);

            const dashboard = document.createElement('input');
            dashboard.type = 'hidden';
            dashboard.name = 'dashboard_id';
            dashboard.value = dashboardId;
            form.appendChild(dashboard);

            const acao = document.createElement('input');
            acao.type = 'hidden';
            acao.name = 'acao';
            acao.value = acaoValor;
            form.appendChild(acao);

            document.body.appendChild(form);
            form.submit();
        }


        /* ================================================================
         * EVENTOS DA PÁGINA
         * ================================================================ */

        document.addEventListener('DOMContentLoaded', function () {

            const selectUnidade = document.getElementById('idunidade');
            const selectDashboardGlobal = document.getElementById('dashboardGlobal');


            /* ------------------------------------------------------------
             * SELECT2
             * ------------------------------------------------------------ */

            if (window.jQuery && typeof window.jQuery.fn.select2 === 'function') {

                window.jQuery('#idunidade').select2({
                    placeholder: 'Digite o nome da unidade...',
                    allowClear: true,
                    width: '100%',
                    language: {
                        noResults: function () {
                            return 'Nenhuma unidade encontrada.';
                        },
                        searching: function () {
                            return 'Pesquisando...';
                        }
                    }
                });

                window.jQuery('#dashboardGlobal').select2({
                    placeholder: 'Digite o nome do dashboard...',
                    allowClear: true,
                    width: '100%',
                    language: {
                        noResults: function () {
                            return 'Nenhum dashboard encontrado.';
                        },
                        searching: function () {
                            return 'Pesquisando...';
                        }
                    }
                });
            }


            /* ------------------------------------------------------------
             * UNIDADE
             * ------------------------------------------------------------ */

            if (selectUnidade && window.jQuery) {

                window.jQuery('#idunidade').on('change', function () {
                    carregarUnidade();
                });
            }


            /* ------------------------------------------------------------
             * LIBERAR / RETIRAR
             * ------------------------------------------------------------ */

            document.addEventListener('click', function (event) {

                const botaoLiberar = event.target.closest('.btn-liberar-dashboard');

                if (botaoLiberar) {

                    const dashboardId = botaoLiberar.dataset.dashboardId;
                    const dashboardNome = botaoLiberar.dataset.dashboardNome;
                    const unidadeId = botaoLiberar.dataset.unidadeId;
                    const unidadeNome = botaoLiberar.dataset.unidadeNome;

                    Swal.fire({
                        icon: 'question',
                        title: 'Liberar dashboard?',
                        html:
                            'Deseja liberar <strong>' + escapeHtml(dashboardNome) + '</strong><br><br>' +
                            'Para todos os usuários ativos da unidade:<br>' +
                            '<strong>' + escapeHtml(unidadeNome) + '</strong>',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-user-check mr-1"></i> Liberar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#28a745',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            enviarAcao(unidadeId, dashboardId, 'liberar');
                        }
                    });

                    return;
                }


                const botaoRetirar = event.target.closest('.btn-retirar-dashboard');

                if (botaoRetirar) {

                    const dashboardId = botaoRetirar.dataset.dashboardId;
                    const dashboardNome = botaoRetirar.dataset.dashboardNome;
                    const unidadeId = botaoRetirar.dataset.unidadeId;
                    const unidadeNome = botaoRetirar.dataset.unidadeNome;

                    Swal.fire({
                        icon: 'warning',
                        title: 'Retirar dashboard?',
                        html:
                            'A visão <strong>' + escapeHtml(dashboardNome) + '</strong> será retirada de todos os usuários ativos da unidade:<br><br>' +
                            '<strong>' + escapeHtml(unidadeNome) + '</strong>',
                        showCancelButton: true,
                        confirmButtonText: '<i class="fas fa-user-minus mr-1"></i> Retirar',
                        cancelButtonText: 'Cancelar',
                        confirmButtonColor: '#dc3545',
                        cancelButtonColor: '#6c757d',
                        reverseButtons: true
                    }).then(function (result) {
                        if (result.isConfirmed) {
                            enviarAcao(unidadeId, dashboardId, 'retirar');
                        }
                    });
                }
            });


            /* ------------------------------------------------------------
             * LIBERAR / RETIRAR GLOBALMENTE
             * ------------------------------------------------------------ */

            const btnLiberarTodas = document.getElementById('btnLiberarTodas');
            const btnRetirarTodas = document.getElementById('btnRetirarTodas');

            function confirmarAcaoGlobal(acao) {

                const dashboardId = selectDashboardGlobal ? selectDashboardGlobal.value : '';

                if (!dashboardId) {

                    Swal.fire({
                        icon: 'warning',
                        title: 'Selecione um dashboard',
                        text: 'Escolha o dashboard que deseja processar globalmente.',
                        confirmButtonText: 'OK',
                        confirmButtonColor: '#007bff'
                    });

                    return;
                }

                const option = selectDashboardGlobal.options[selectDashboardGlobal.selectedIndex];
                const dashboardNome = option ? option.text.trim() : '';
                const liberar = acao === 'liberar_todas';

                Swal.fire({
                    icon: liberar ? 'question' : 'warning',
                    title: liberar ? 'Liberar para todas as unidades?' : 'Retirar de todas as unidades?',
                    html:
                        '<div class="text-left">' +
                            '<p>' + (liberar
                                ? 'Você está prestes a liberar a visão:'
                                : 'Você está prestes a retirar a visão:') + '</p>' +
                            '<div class="alert ' + (liberar ? 'alert-success' : 'alert-danger') + ' mb-3">' +
                                '<strong>' + escapeHtml(dashboardNome) + '</strong>' +
                            '</div>' +
                            '<p>A ação será aplicada a <strong>todos os usuários ativos</strong> de todas as unidades.</p>' +
                            '<p class="mb-0 text-muted">Nenhuma outra permissão, senha, usuário ou cargo será alterado.</p>' +
                        '</div>',
                    showCancelButton: true,
                    confirmButtonText: liberar
                        ? '<i class="fas fa-user-check mr-1"></i> Sim, liberar para todas'
                        : '<i class="fas fa-user-minus mr-1"></i> Sim, retirar de todas',
                    cancelButtonText: 'Cancelar',
                    confirmButtonColor: liberar ? '#28a745' : '#dc3545',
                    cancelButtonColor: '#6c757d',
                    reverseButtons: true,
                    focusCancel: true
                }).then(function (result) {
                    if (result.isConfirmed) {
                        enviarAcaoGlobal(dashboardId, acao);
                    }
                });
            }

            if (btnLiberarTodas) {
                btnLiberarTodas.addEventListener('click', function () {
                    confirmarAcaoGlobal('liberar_todas');
                });
            }

            if (btnRetirarTodas) {
                btnRetirarTodas.addEventListener('click', function () {
                    confirmarAcaoGlobal('retirar_todas');
                });
            }

        });


        /* ================================================================
         * MENSAGENS DO LARAVEL
         * ================================================================ */

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Concluído',
                text: @json(session('success')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#007bff'
            });
        @endif

        @if(session('warning'))
            Swal.fire({
                icon: 'warning',
                title: 'Atenção',
                text: @json(session('warning')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#007bff'
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Erro',
                text: @json(session('error')),
                confirmButtonText: 'OK',
                confirmButtonColor: '#007bff'
            });
        @endif

        @if($errors->any())
            Swal.fire({
                icon: 'error',
                title: 'Verifique os dados',
                html: @json(implode('<br>', $errors->all())),
                confirmButtonText: 'OK',
                confirmButtonColor: '#007bff'
            });
        @endif

    </script>
@stop