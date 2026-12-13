import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

/*
|--------------------------------------------------------------------------
| SIS20 - Presença global
|--------------------------------------------------------------------------
|
| Este arquivo é uma entrada independente para páginas autenticadas que
| não carregam resources/js/app.js. Quando app.js já está presente, o
| middleware não injeta este arquivo: a presença continua sendo iniciada
| pelo bootstrap.js existente.
|
*/

(function () {
    'use strict';

    if (window.sis20PresencaIniciada) {
        return;
    }

    window.sis20UsuariosOnline = window.sis20UsuariosOnline || [];
    window.sis20PresencaIniciada = false;

    let echo = window.Echo;

    // Reutiliza uma instância existente, se algum outro recurso já a criou.
    if (!echo) {
        window.Pusher = Pusher;

        echo = new Echo({
            broadcaster: 'reverb',
            key: import.meta.env.VITE_REVERB_APP_KEY,
            wsHost: import.meta.env.VITE_REVERB_HOST,
            wsPort: Number(import.meta.env.VITE_REVERB_PORT ?? 80),
            wssPort: Number(import.meta.env.VITE_REVERB_PORT ?? 443),
            forceTLS: (import.meta.env.VITE_REVERB_SCHEME ?? 'https') === 'https',
            enabledTransports: ['ws', 'wss'],
        });

        window.Echo = echo;
    }

    if (!echo || typeof echo.join !== 'function') {
        console.error('SIS20: Echo não está disponível para iniciar a presença.');
        return;
    }

    window.sis20PresencaIniciada = true;

    const usuarios = new Map();

    function publicarUsuarios() {
        window.sis20UsuariosOnline = Array.from(usuarios.values());

        window.dispatchEvent(
            new CustomEvent('sis20:usuarios-online-atualizados', {
                detail: window.sis20UsuariosOnline,
            })
        );
    }

    try {
        window.sis20CanalPresencaGlobal = echo.join('sis20.online')
            .here((membros) => {
                usuarios.clear();

                (Array.isArray(membros) ? membros : []).forEach((usuario) => {
                    if (usuario && usuario.id !== undefined && usuario.id !== null) {
                        usuarios.set(String(usuario.id), usuario);
                    }
                });

                publicarUsuarios();

                console.log('SIS20: presença global conectada.', usuarios.size);
            })
            .joining((usuario) => {
                if (!usuario || usuario.id === undefined || usuario.id === null) {
                    return;
                }

                usuarios.set(String(usuario.id), usuario);
                publicarUsuarios();
            })
            .leaving((usuario) => {
                if (!usuario || usuario.id === undefined || usuario.id === null) {
                    return;
                }

                usuarios.delete(String(usuario.id));
                publicarUsuarios();
            })
            .error((erro) => {
                console.error('SIS20: erro no canal de presença global:', erro);
                window.sis20PresencaIniciada = false;
            });
    } catch (erro) {
        window.sis20PresencaIniciada = false;
        console.error('SIS20: não foi possível iniciar a presença global:', erro);
    }
})();
