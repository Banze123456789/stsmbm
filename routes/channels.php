<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
    return (int) $user->id === (int) $id;
});

/*
|--------------------------------------------------------------------------
| Usuários Ativos - Unidade
|--------------------------------------------------------------------------
|
| Permite que o usuário receba atualizações somente da própria unidade.
|
*/

Broadcast::channel('usuarios.ativos.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade;
});

/*
|--------------------------------------------------------------------------
| Usuários Ativos - Consolidado
|--------------------------------------------------------------------------
|
| Permite receber a atualização consolidada somente para quem possui
| a visão usuarios_consolidado no Dashboard.
|
*/

Broadcast::channel('usuarios.ativos.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'usuarios_consolidado')
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Painel de Atendimento - Unidade
|--------------------------------------------------------------------------
|
| Permite que o usuário receba atualizações somente da própria unidade.
|
*/

Broadcast::channel('painel.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade;
});

/*
|--------------------------------------------------------------------------
| Painel de Atendimento - Consolidado
|--------------------------------------------------------------------------
|
| Permite receber atualizações consolidadas somente para quem possui
| a visão painel_consolidado no Dashboard.
|
*/

Broadcast::channel('painel.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'painel_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Aniversariantes - Unidade
|--------------------------------------------------------------------------
|
| Permite atualizações somente para a própria unidade e somente para
| usuários que possuem a visão aniversariantes_unidade.
|
*/

Broadcast::channel('aniversariantes.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade
        && $user->dashboards()
            ->where('chave', 'aniversariantes_unidade')
            ->where('dashboards.ativo', true)
            ->exists();
});

/*
|--------------------------------------------------------------------------
| Aniversariantes - Consolidado
|--------------------------------------------------------------------------
|
| Permite atualizações somente para usuários que possuem a visão
| aniversariantes_consolidado.
|
*/

Broadcast::channel('aniversariantes.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'aniversariantes_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Transportes - Unidade
|--------------------------------------------------------------------------
|
| Permite atualizações somente para a própria unidade e somente para
| usuários que possuem a visão transportes_unidade.
|
*/

Broadcast::channel('transportes.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade
        && $user->dashboards()
            ->where('chave', 'transportes_unidade')
            ->where('dashboards.ativo', true)
            ->exists();
});

/*
|--------------------------------------------------------------------------
| Transportes - Consolidado
|--------------------------------------------------------------------------
|
| Permite atualizações somente para usuários que possuem a visão
| transportes_consolidado.
|
*/

Broadcast::channel('transportes.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'transportes_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| PSE - Unidade
|--------------------------------------------------------------------------
|
| Permite atualizações somente para a própria unidade e somente para
| usuários que possuem a visão pse_unidade no Dashboard.
|
*/

Broadcast::channel('pse.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade
        && $user->dashboards()
            ->where('chave', 'pse_unidade')
            ->where('dashboards.ativo', true)
            ->exists();
});

/*
|--------------------------------------------------------------------------
| PSE - Consolidado
|--------------------------------------------------------------------------
|
| Permite atualizações somente para usuários que possuem a visão
| pse_consolidado no Dashboard.
|
*/

Broadcast::channel('pse.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'pse_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Passa Plantão - Consolidado
|--------------------------------------------------------------------------
|
| Permite receber atualizações somente para usuários que possuem
| a visão passaplantao_consolidado no Dashboard.
|
*/

Broadcast::channel('passaplantao.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'passaplantao_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Almoxarifado - Consolidado
|--------------------------------------------------------------------------
|
| Permite receber atualizações somente para usuários que possuem
| a visão almoxarifado no Dashboard.
|
*/

Broadcast::channel('almoxarifado.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'almoxarifado_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Equipamentos - Consolidado
|--------------------------------------------------------------------------
|
| Permite receber atualizações somente para usuários que possuem
| a visão equipamentos_consolidado no Dashboard.
|
*/

Broadcast::channel('equipamentos.consolidado', function ($user) {
    return $user->dashboards()
        ->where('chave', 'equipamentos_consolidado')
        ->where('dashboards.ativo', true)
        ->exists();
});

/*
|--------------------------------------------------------------------------
| Painel Chamador - Unidade
|--------------------------------------------------------------------------
|
| Permite que o usuário receba atualizações do Painel Chamador
| somente da própria unidade.
|
*/

Broadcast::channel('painel.chamador.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade;
});

Broadcast::channel('painel.fila.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade;
});
/*
|--------------------------------------------------------------------------
| Notificações do Sistema - Usuário
|--------------------------------------------------------------------------
|
| Permite que cada usuário receba somente as próprias notificações.
|
*/

Broadcast::channel('notificacoes.usuario.{usuarioId}', function ($user, $usuarioId) {
    return (int) $user->id === (int) $usuarioId;
});
