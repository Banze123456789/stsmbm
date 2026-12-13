import axios from 'axios';

window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/*
|--------------------------------------------------------------------------
| Laravel Echo / Reverb
|--------------------------------------------------------------------------
*/

import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

window.Pusher = Pusher;

window.Echo = new Echo({
    broadcaster: 'reverb',
    key: import.meta.env.VITE_REVERB_APP_KEY,
    wsHost: import.meta.env.VITE_REVERB_HOST,
    wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 80),
    wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 443),
    forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
    enabledTransports: ['ws', 'wss'],
});

/*
|--------------------------------------------------------------------------
| Dashboard - Teste existente
|--------------------------------------------------------------------------
*/

window.Echo
    .channel('dashboard')
    .listen('.dashboard.teste', (event) => {
        console.log('🟢 REVERB RECEBIDO:', event);
    });

/*
|--------------------------------------------------------------------------
| Malote / Protocolos - Atualização em tempo real
|--------------------------------------------------------------------------
|
| O canal geral recebe somente o aviso de atualização. A consulta HTTP
| posterior continua respeitando as permissões aplicadas pelo Laravel.
| Os canais específicos são mantidos para compatibilidade com o fluxo atual.
|
*/

window.maloteCanaisAtivos = window.maloteCanaisAtivos || [];

window.iniciarEscutaMalote = function (config = {}) {

    if (!window.Echo) {
        console.error('🔴 Laravel Echo não está inicializado.');
        return;
    }

    const canais = ['malotes.atualizacoes'];

    if (config.unidadeId) {
        canais.push(`malotes.unidade.${config.unidadeId}`);
    }

    if (config.ctaGeral === true) {
        canais.push('malotes.cta.geral');
    }

    if (Array.isArray(config.setores)) {
        config.setores.forEach((setorId) => {
            if (setorId) {
                canais.push(`malotes.cta.setor.${setorId}`);
            }
        });
    }

    canais.forEach((nomeCanal) => {

        if (window.maloteCanaisAtivos.includes(nomeCanal)) {
            return;
        }

        window.Echo
            .private(nomeCanal)
            .listen('.malote.atualizado', (event) => {

                console.log('🟢 MALOTE REVERB RECEBIDO:', nomeCanal, event);

                window.dispatchEvent(
                    new CustomEvent('malote:atualizado', {
                        detail: event
                    })
                );

            });

        window.maloteCanaisAtivos.push(nomeCanal);

        console.log('🟢 Escutando canal:', nomeCanal);
    });
};


/*
|--------------------------------------------------------------------------
| SIS20 - Usuários Online / Presence Channel
|--------------------------------------------------------------------------
*/

window.sis20UsuariosOnline = window.sis20UsuariosOnline || [];
window.sis20PresencaIniciada = window.sis20PresencaIniciada || false;

window.iniciarMonitoramentoUsuariosOnline = function () {

    if (!window.Echo) {
        console.error('🔴 Laravel Echo não está inicializado para usuários online.');
        return;
    }

    // Não depender do menu: telas como o Painel Chamador também devem
    // registrar o usuário autenticado no canal de presença.
    if (window.sis20PresencaIniciada) {
        return;
    }

    window.sis20PresencaIniciada = true;

    const usuarios = new Map();

    function publicarUsuarios() {
        window.sis20UsuariosOnline = Array.from(usuarios.values());

        window.dispatchEvent(
            new CustomEvent('sis20:usuarios-online-atualizados', {
                detail: window.sis20UsuariosOnline
            })
        );
    }

    try {
        window.Echo.join('sis20.online')

            .here((membros) => {
                usuarios.clear();

                (Array.isArray(membros) ? membros : []).forEach((usuario) => {
                    if (usuario && usuario.id !== undefined && usuario.id !== null) {
                        usuarios.set(String(usuario.id), usuario);
                    }
                });

                publicarUsuarios();

                console.log('🟢 PRESENÇA SIS20: conexão estabelecida.', usuarios.size);
            })

            .joining((usuario) => {
                if (!usuario || usuario.id === undefined || usuario.id === null) {
                    return;
                }

                usuarios.set(String(usuario.id), usuario);
                publicarUsuarios();

                console.log('🟢 Usuário entrou:', usuario.nome || usuario.id);
            })

            .leaving((usuario) => {
                if (!usuario || usuario.id === undefined || usuario.id === null) {
                    return;
                }

                usuarios.delete(String(usuario.id));
                publicarUsuarios();

                console.log('🟡 Usuário saiu:', usuario.nome || usuario.id);
            })

            .error((erro) => {
                console.error('🔴 Erro no canal de presença SIS20:', erro);
                window.sis20PresencaIniciada = false;
            });

    } catch (erro) {
        window.sis20PresencaIniciada = false;
        console.error('🔴 Não foi possível iniciar a presença SIS20:', erro);
    }
};

/*
|--------------------------------------------------------------------------
| Inicialização automática da presença
|--------------------------------------------------------------------------
|
| A presença é iniciada pelo bundle principal em todas as páginas que
| carregam este arquivo. Não depende da existência do menu de usuários.
|
*/

window.iniciarMonitoramentoUsuariosOnline();
