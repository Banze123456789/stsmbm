
@if(Auth::check())

<li class="nav-item dropdown" id="sis20-online-container">

    <a
        class="nav-link dropdown-toggle"
        href="#"
        id="sis20-online-toggle"
        data-toggle="dropdown"
        aria-haspopup="true"
        aria-expanded="false"
        title="Usuários online"
    >
        <i class="fas fa-users text-success"></i>

        <span
            id="sis20-online-count"
            class="badge badge-success navbar-badge"
        >0</span>
    </a>

    <div
        class="dropdown-menu dropdown-menu-right sis20-online-dropdown"
        aria-labelledby="sis20-online-toggle"
    >

        <div class="dropdown-header d-flex justify-content-between align-items-center">
            <strong>Usuários conectados</strong>

            <span class="badge badge-success" id="sis20-online-total">
                0 online
            </span>
        </div>

        <div class="px-3 pb-2">
            <div class="input-group input-group-sm">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fas fa-search"></i>
                    </span>
                </div>

                <input
                    type="text"
                    id="sis20-online-search"
                    class="form-control"
                    placeholder="Pesquisar nome ou unidade..."
                    autocomplete="off"
                >
            </div>
        </div>

        <div class="dropdown-divider"></div>

        <div id="sis20-online-list" class="sis20-online-list">

            <div class="text-center text-muted p-3">
                <i class="fas fa-spinner fa-spin"></i>
                Conectando...
            </div>

        </div>

        <div
            id="sis20-online-footer"
            class="sis20-online-footer px-3 py-2"
            style="display: none;"
        >
            <div class="d-flex justify-content-between align-items-center">
                <small
                    id="sis20-online-showing"
                    class="text-muted"
                ></small>

                <button
                    type="button"
                    id="sis20-online-show-all"
                    class="btn btn-link btn-sm p-0"
                >
                    Ver todos
                </button>
            </div>
        </div>

        <div class="dropdown-divider"></div>

        <div class="dropdown-item text-muted small">
            <i class="fas fa-broadcast-tower text-success mr-1"></i>
            Atualização em tempo real
        </div>

    </div>

</li>

<style>
    .sis20-online-dropdown {
        width: 340px;
        max-width: calc(100vw - 20px);
        padding: 0;
    }

    .sis20-online-list {
        max-height: 400px;
        overflow-y: auto;
        overflow-x: hidden;
    }

    .sis20-online-user {
        display: flex;
        align-items: center;
        padding: 9px 14px;
        gap: 10px;
        white-space: normal;
    }

    .sis20-online-user:hover {
        background: rgba(0, 0, 0, .04);
    }

    .sis20-online-avatar {
        width: 34px;
        height: 34px;
        min-width: 34px;
        border-radius: 50%;
        background: #e8f5e9;
        color: #198754;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .sis20-online-status {
        width: 8px;
        height: 8px;
        min-width: 8px;
        border-radius: 50%;
        background: #28a745;
        display: inline-block;
    }

    .sis20-online-footer {
        border-top: 1px solid rgba(0, 0, 0, .08);
    }

    #sis20-online-show-all {
        font-weight: 600;
        text-decoration: none;
    }

    #sis20-online-show-all:hover {
        text-decoration: underline;
    }

    #sis20-online-search:focus {
        box-shadow: none;
        border-color: #80bdff;
    }

    body.dark-mode .sis20-online-user:hover {
        background: rgba(255, 255, 255, .08);
    }

    body.dark-mode .sis20-online-dropdown {
        background: #343a40;
        color: #fff;
        border-color: #4b545c;
    }

    body.dark-mode .sis20-online-dropdown .dropdown-header,
    body.dark-mode .sis20-online-dropdown .dropdown-item {
        color: #fff;
    }

    body.dark-mode .sis20-online-footer {
        border-top-color: rgba(255, 255, 255, .12);
    }

    body.dark-mode #sis20-online-search {
        background: #454d55;
        color: #fff;
        border-color: #59636d;
    }

    body.dark-mode #sis20-online-search::placeholder {
        color: #c2c7cc;
    }

    body.dark-mode .sis20-online-dropdown .input-group-text {
        background: #454d55;
        color: #fff;
        border-color: #59636d;
    }

    @media (max-width: 480px) {
        .sis20-online-dropdown {
            width: 300px;
            max-width: calc(100vw - 15px);
        }
    }
</style>

<script>
(function () {
    'use strict';

    function iniciarMonitoramentoVisual() {

        const lista = document.getElementById('sis20-online-list');
        const pesquisa = document.getElementById('sis20-online-search');
        const rodape = document.getElementById('sis20-online-footer');
        const textoExibicao = document.getElementById('sis20-online-showing');
        const botaoTodos = document.getElementById('sis20-online-show-all');
        const dropdown = document.getElementById('sis20-online-container');

        if (!lista || !pesquisa || !rodape || !textoExibicao || !botaoTodos) {
            return;
        }

        if (lista.dataset.visualMonitoramentoInicializado === '1') {
            return;
        }

        lista.dataset.visualMonitoramentoInicializado = '1';

        const LIMITE_INICIAL = 5;

        let mostrarTodos = false;
        let atualizando = false;

        /*
        |--------------------------------------------------------------------------
        | Organiza a lista de usuários
        |--------------------------------------------------------------------------
        */

        function obterUsuarios() {
            return Array.from(
                lista.querySelectorAll('.sis20-online-user')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Pesquisa e limite de exibição
        |--------------------------------------------------------------------------
        */

        function atualizarLista() {

            if (atualizando) {
                return;
            }

            atualizando = true;

            const usuarios = obterUsuarios();

            const termo = pesquisa.value
                .trim()
                .toLocaleLowerCase('pt-BR');

            const encontrados = usuarios.filter(function (usuario) {
                return usuario.textContent
                    .toLocaleLowerCase('pt-BR')
                    .includes(termo);
            });

            const limite = mostrarTodos
                ? encontrados.length
                : LIMITE_INICIAL;

            encontrados.forEach(function (usuario, indice) {
                usuario.style.display = indice < limite ? '' : 'none';
            });

            usuarios.forEach(function (usuario) {
                if (!encontrados.includes(usuario)) {
                    usuario.style.display = 'none';
                }
            });

            const total = usuarios.length;

            const quantidadeExibida = Math.min(
                encontrados.length,
                limite
            );

            if (total > 0) {

                rodape.style.display = 'block';

                textoExibicao.textContent =
                    'Exibindo ' + quantidadeExibida +
                    ' de ' + encontrados.length + ' usuários';

                botaoTodos.style.display =
                    encontrados.length > LIMITE_INICIAL
                        ? 'inline-block'
                        : 'none';

                botaoTodos.textContent = mostrarTodos
                    ? 'Mostrar menos'
                    : 'Ver todos';

            } else {

                rodape.style.display = 'none';

            }

            /*
            |--------------------------------------------------------------------------
            | Resultado da pesquisa
            |--------------------------------------------------------------------------
            */

            let mensagem = lista.querySelector(
                '.sis20-online-no-results'
            );

            if (encontrados.length === 0 && total > 0) {

                if (!mensagem) {

                    mensagem = document.createElement('div');

                    mensagem.className =
                        'text-center text-muted p-3 sis20-online-no-results';

                    mensagem.textContent = 'Nenhum usuário encontrado.';

                    lista.appendChild(mensagem);

                }

                mensagem.style.display = 'block';

            } else if (mensagem) {

                mensagem.style.display = 'none';

            }

            atualizando = false;
        }

        /*
        |--------------------------------------------------------------------------
        | Recebe usuários do canal de presença
        |--------------------------------------------------------------------------
        */

        function renderizarUsuariosOnline(usuarios) {

            lista.innerHTML = '';

            if (!Array.isArray(usuarios) || usuarios.length === 0) {

                lista.innerHTML = `
                    <div class="text-center text-muted p-3">
                        Nenhum usuário conectado.
                    </div>
                `;

                atualizarLista();

                return;
            }

            usuarios.forEach(function (usuario) {

                const item = document.createElement('div');

                item.className = 'sis20-online-user';

                const avatar = document.createElement('div');

                avatar.className = 'sis20-online-avatar';

                avatar.textContent = (
                    usuario.nome || '?'
                ).trim().charAt(0).toUpperCase();

                const informacoes = document.createElement('div');

                informacoes.style.flex = '1';
                informacoes.style.minWidth = '0';

                const nome = document.createElement('div');

                nome.style.fontWeight = '600';

                nome.textContent = usuario.nome || 'Usuário';

                const unidade = document.createElement('small');

                unidade.className = 'text-muted';

                unidade.textContent =
                    usuario.unidade || 'Unidade não definida';

                informacoes.appendChild(nome);
                informacoes.appendChild(unidade);

                const status = document.createElement('span');

                status.className = 'sis20-online-status';

                item.appendChild(avatar);
                item.appendChild(informacoes);
                item.appendChild(status);

                lista.appendChild(item);

            });

            atualizarLista();
        }

        /*
        |--------------------------------------------------------------------------
        | Atualização do contador e da lista
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'sis20:usuarios-online-atualizados',
            function (event) {

                const usuarios = event.detail || [];

                const contador = document.getElementById(
                    'sis20-online-count'
                );

                const total = document.getElementById(
                    'sis20-online-total'
                );

                if (contador) {
                    contador.textContent = usuarios.length;
                }

                if (total) {
                    total.textContent = usuarios.length + ' online';
                }

                renderizarUsuariosOnline(usuarios);

            }
        );

        /*
        |--------------------------------------------------------------------------
        | Pesquisa
        |--------------------------------------------------------------------------
        */

        pesquisa.addEventListener('input', function () {

            mostrarTodos = false;

            atualizarLista();

        });

        /*
        |--------------------------------------------------------------------------
        | Ver todos / Mostrar menos
        |--------------------------------------------------------------------------
        */

        botaoTodos.addEventListener('click', function (event) {

            event.preventDefault();
            event.stopPropagation();

            mostrarTodos = !mostrarTodos;

            atualizarLista();

        });

        /*
        |--------------------------------------------------------------------------
        | Observa alterações na lista
        |--------------------------------------------------------------------------
        */

        const observador = new MutationObserver(function () {

            atualizarLista();

        });

        observador.observe(lista, {
            childList: true,
            subtree: true
        });

        /*
        |--------------------------------------------------------------------------
        | Atualização ao abrir o dropdown
        |--------------------------------------------------------------------------
        */

        if (dropdown) {

            dropdown.addEventListener('shown.bs.dropdown', function () {

                atualizarLista();

            });

        }

        /*
        |--------------------------------------------------------------------------
        | Recupera os usuários já recebidos
        |--------------------------------------------------------------------------
        */

        if (Array.isArray(window.sis20UsuariosOnline)) {

            renderizarUsuariosOnline(
                window.sis20UsuariosOnline
            );

        }

        /*
        |--------------------------------------------------------------------------
        | Inicia a conexão de presença após o Echo estar disponível
        |--------------------------------------------------------------------------
        */

        if (
            typeof window.iniciarMonitoramentoUsuariosOnline === 'function'
        ) {

            window.iniciarMonitoramentoUsuariosOnline();

        } else {

            console.warn(
                '⚠️ Função de monitoramento online ainda não está disponível.'
            );

        }

    }

    /*
    |--------------------------------------------------------------------------
    | Inicialização respeitando a ordem de carregamento dos scripts
    |--------------------------------------------------------------------------
    */

    if (document.readyState === 'loading') {

        document.addEventListener(
            'DOMContentLoaded',
            iniciarMonitoramentoVisual,
            { once: true }
        );

    } else {

        iniciarMonitoramentoVisual();

    }

})();
</script>

@endif
