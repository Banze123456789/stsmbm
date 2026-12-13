(function () {
    'use strict';

    function iniciarUsuariosOnline() {
        const countElement = document.getElementById('sis20-online-count');
        const totalElement = document.getElementById('sis20-online-total');
        const listElement = document.getElementById('sis20-online-list');

        if (!countElement || !totalElement || !listElement) {
            return;
        }

        if (!window.Echo) {
            listElement.textContent = 'Serviço de tempo real indisponível.';
            return;
        }

        const usuarios = new Map();

        function atualizarTela() {
            const lista = Array.from(usuarios.values())
                .sort((a, b) => (a.nome || '').localeCompare(b.nome || '', 'pt-BR'));

            countElement.textContent = lista.length;
            totalElement.textContent = `${lista.length} online`;

            listElement.replaceChildren();

            if (lista.length === 0) {
                const vazio = document.createElement('div');
                vazio.className = 'text-center text-muted p-3';
                vazio.textContent = 'Nenhum usuário conectado.';
                listElement.appendChild(vazio);
                return;
            }

            lista.forEach((usuario) => {
                const item = document.createElement('div');
                item.className = 'sis20-online-user';

                const avatar = document.createElement('div');
                avatar.className = 'sis20-online-avatar';

                const nome = String(usuario.nome || 'Usuário');
                avatar.textContent = nome.trim().charAt(0).toUpperCase();

                const informacoes = document.createElement('div');
                informacoes.className = 'flex-grow-1';
                informacoes.style.minWidth = '0';

                const nomeElement = document.createElement('div');
                nomeElement.className = 'font-weight-bold text-truncate';
                nomeElement.textContent = nome;

                const unidadeElement = document.createElement('small');
                unidadeElement.className = 'text-muted d-block text-truncate';
                unidadeElement.textContent = usuario.unidade || 'Unidade não definida';

                informacoes.appendChild(nomeElement);
                informacoes.appendChild(unidadeElement);

                const status = document.createElement('span');
                status.className = 'sis20-online-status';
                status.title = 'Online';

                item.appendChild(avatar);
                item.appendChild(informacoes);
                item.appendChild(status);

                listElement.appendChild(item);
            });
        }

        /*
         * A inscrição no canal sis20.online é feita exclusivamente pelo
         * bootstrap.js. Aqui apenas recebemos a lista publicada por ele.
         * Isso evita duas inscrições de presença na mesma página.
         */
        function receberUsuariosOnline(lista) {
            usuarios.clear();

            (Array.isArray(lista) ? lista : []).forEach((usuario) => {
                if (usuario && usuario.id !== undefined && usuario.id !== null) {
                    usuarios.set(String(usuario.id), usuario);
                }
            });

            atualizarTela();
        }

        window.addEventListener('sis20:usuarios-online-atualizados', (event) => {
            receberUsuariosOnline(event.detail);
        });

        // Aproveita a lista caso o bootstrap.js já tenha recebido o evento.
        receberUsuariosOnline(window.sis20UsuariosOnline || []);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', iniciarUsuariosOnline);
    } else {
        iniciarUsuariosOnline();
    }
})();
