<?php

use Illuminate\Support\Facades\Broadcast;
use Illuminate\Support\Facades\DB;
use App\Models\ReservaSalas\ReservaSalaPermissao;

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
| Transportes - Aprovações
|--------------------------------------------------------------------------
| Permite atualizações em tempo real somente para usuários
| autorizados no Administrador de Transportes.
|--------------------------------------------------------------------------
*/

Broadcast::channel('transportes.aprovacoes', function ($user) {
    return DB::table('transportes_usuarios')
        ->where('usuarios_id', $user->id)
        ->where('ativo', true)
        ->exists();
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
/*
|--------------------------------------------------------------------------
| Reserva de Salas - Administração
|--------------------------------------------------------------------------
| Permite atualizações em tempo real somente para usuários
| com permissão ativa na administração da Reserva de Salas.
|--------------------------------------------------------------------------
*/

Broadcast::channel('reserva-salas.admin', function ($user) {
    return ReservaSalaPermissao::query()
        ->where('idusuario', $user->id)
        ->where('ativo', true)
        ->exists();
});



// Canal geral do módulo Malote: qualquer usuário autenticado pode receber
// o aviso de atualização. A consulta dos dados continua protegida pelas
// permissões e filtros dos controllers.
Broadcast::channel('malotes.atualizacoes', function ($user) {
    return $user !== null;
});

// Unidade: somente o usuário vinculado à própria unidade.
Broadcast::channel('malotes.unidade.{idunidade}', function ($user, $idunidade) {
    return (int) $user->idunidade === (int) $idunidade;
});

// CTA geral: somente usuário da CTA com acesso geral ativo.
Broadcast::channel('malotes.cta.geral', function ($user) {
    $unidadeEhCta = DB::table('unidades')
        ->where('idunidade', $user->idunidade)
        ->where('is_cta', true)
        ->exists();

    if (!$unidadeEhCta) {
        return false;
    }

    return DB::table('malote_usuarios_acessos')
        ->where('usuario_id', $user->id)
        ->where('ativo', true)
        ->where('acesso_geral', true)
        ->exists();
});

// CTA por setor: usuário da CTA, com acesso ativo e vínculo ao setor.
Broadcast::channel('malotes.cta.setor.{setorId}', function ($user, $setorId) {
    $unidadeEhCta = DB::table('unidades')
        ->where('idunidade', $user->idunidade)
        ->where('is_cta', true)
        ->exists();

    if (!$unidadeEhCta) {
        return false;
    }

    $temAcessoMalote = DB::table('malote_usuarios_acessos')
        ->where('usuario_id', $user->id)
        ->where('ativo', true)
        ->exists();

    if (!$temAcessoMalote) {
        return false;
    }

    return DB::table('malote_cta_setores_usuarios')
        ->where('usuario_id', $user->id)
        ->where('setor_id', $setorId)
        ->exists();
});


/*
|--------------------------------------------------------------------------
| SIS20 - Usuários Online
|--------------------------------------------------------------------------
| Canal de presença para identificar os profissionais conectados.
| Somente usuários autenticados podem visualizar os membros.
*/

Broadcast::channel('sis20.online', function ($user) {
    return [
        'id' => (int) $user->id,
        'nome' => $user->nome,
        'unidade' => $user->unidade_nome,
    ];
});


/*
|--------------------------------------------------------------------------
| Kanban - Atualizações privadas por quadro
|--------------------------------------------------------------------------
| Somente usuários autorizados a visualizar o quadro podem receber eventos.
*/
Broadcast::channel('kanban.quadro.{quadroId}', function ($user, $quadroId) {
    $quadro = \App\Models\Kanban\Quadro::find($quadroId);

    if (!$quadro) {
        return false;
    }

    return app(\App\Services\Kanban\PermissaoKanbanService::class)
        ->podeVisualizarQuadro($user, $quadro);
});
