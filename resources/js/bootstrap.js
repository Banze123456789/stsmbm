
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
*/

window.iniciarMonitoramentoUsuariosOnline();
