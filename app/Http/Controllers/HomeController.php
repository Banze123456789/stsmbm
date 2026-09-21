<?php

namespace App\Http\Controllers;

use App\Services\Dashboard\PainelWidgetService;
use App\Services\Dashboard\AlmoxarifadoWidgetService;
use App\Services\Dashboard\EquipamentosWidgetService;
use App\Services\Dashboard\PassaPlantaoWidgetService;
use App\Services\Dashboard\UsuariosAtivosWidgetService;
use App\Services\Dashboard\AniversariantesWidgetService;
use App\Services\Dashboard\PseWidgetService;
use App\Services\Dashboard\TransportesWidgetService;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index(
        PainelWidgetService $painelService,
        AlmoxarifadoWidgetService $almoxarifadoService,
        EquipamentosWidgetService $equipamentosService,
        PassaPlantaoWidgetService $passaPlantaoService,
        UsuariosAtivosWidgetService $usuariosService,
        AniversariantesWidgetService $aniversariantesService,
        PseWidgetService $pseService,
        TransportesWidgetService $transportesService
    ) {
        $widgets = [];


        /*
        |--------------------------------------------------------------------------
        | Visões de Dashboard atribuídas ao usuário
        |--------------------------------------------------------------------------
        |
        | A tabela dashboard_usuario é a fonte da autorização para
        | PSE e Transportes.
        |
        */

        $dashboardsUsuario = auth()
            ->user()
            ->dashboards()
            ->pluck('chave')
            ->flip();


        /*
        |--------------------------------------------------------------------------
        | Widget Usuários Ativos
        |--------------------------------------------------------------------------
        |
        | usuarios_unidade:
        |     Mostra somente os usuários ativos da unidade logada.
        |
        | usuarios_consolidado:
        |     Mostra os usuários ativos de todas as unidades.
        |
        | Nenhuma visão:
        |     O widget não aparece.
        |
        */

        $dadosUsuarios = $usuariosService->dados();


        /*
        |--------------------------------------------------------------------------
        | Visão Unidade
        |--------------------------------------------------------------------------
        */

        if ($dadosUsuarios['tem_unidade']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.usuarios.usuarios_unidade',
                'dados' => $dadosUsuarios['unidade']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Visão Consolidado
        |--------------------------------------------------------------------------
        */

        if ($dadosUsuarios['tem_consolidado']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.usuarios.usuarios_consolidado',
                'dados' => $dadosUsuarios['consolidado']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Painel de Atendimento
        |--------------------------------------------------------------------------
        |
        | painel_unidade:
        |     Mostra somente a unidade do usuário logado.
        |
        | painel_consolidado:
        |     Mostra todas as unidades que utilizam o Painel.
        |
        | Nenhuma visão:
        |     O Painel não aparece no Home.
        |
        */

        $dadosPainel = $painelService->dados();


        /*
        |--------------------------------------------------------------------------
        | Visão Unidade
        |--------------------------------------------------------------------------
        */

        if ($dadosPainel['tem_unidade']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.painel.painel_unidade',
                'dados' => $dadosPainel['unidade']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Visão Consolidado
        |--------------------------------------------------------------------------
        */

        if ($dadosPainel['tem_consolidado']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.painel.painel_consolidado',
                'dados' => $dadosPainel['consolidado']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Aniversariantes
        |--------------------------------------------------------------------------
        |
        | aniversariantes_unidade:
        |     Mostra somente os aniversariantes da unidade logada.
        |
        | aniversariantes_consolidado:
        |     Mostra os aniversariantes de todas as unidades.
        |
        | Nenhuma visão:
        |     O widget não aparece.
        |
        */

        $dadosAniversariantes = $aniversariantesService->dados();


        /*
        |--------------------------------------------------------------------------
        | Visão Unidade
        |--------------------------------------------------------------------------
        */

        if ($dadosAniversariantes['tem_unidade']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.aniversariantes.aniversariantes_unidade',
                'dados' => $dadosAniversariantes['unidade']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Visão Consolidado
        |--------------------------------------------------------------------------
        */

        if ($dadosAniversariantes['tem_consolidado']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.aniversariantes.aniversariantes_consolidado',
                'dados' => $dadosAniversariantes['consolidado']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Transportes
        |--------------------------------------------------------------------------
        |
        | transportes_unidade:
        |     Mostra os indicadores de Transportes somente da unidade logada.
        |
        | transportes_consolidado:
        |     Mostra os indicadores consolidados de Transportes.
        |
        */

        $dadosTransportes = $transportesService->dados();


        /*
        |--------------------------------------------------------------------------
        | Visão Unidade
        |--------------------------------------------------------------------------
        */

        if (
            $dadosTransportes['tem_unidade']
            && $dashboardsUsuario->has('transportes_unidade')
        ) {

            $widgets[] = [
                'view' => 'dashboard.widgets.transportes.unidade',
                'dados' => $dadosTransportes['unidade']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Visão Consolidado
        |--------------------------------------------------------------------------
        */

        if (
            !empty($dadosTransportes['consolidado'])
            && $dashboardsUsuario->has('transportes_consolidado')
        ) {

            $widgets[] = [
                'view' => 'dashboard.widgets.transportes.consolidado',
                'dados' => $dadosTransportes['consolidado']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget PSE — Programa Saúde na Escola
        |--------------------------------------------------------------------------
        |
        | pse_unidade:
        |     Mostra os indicadores do PSE somente da unidade logada.
        |
        | pse_consolidado:
        |     Mostra os indicadores consolidados do PSE.
        |
        | O próprio PseWidgetService verifica quais visões
        | o usuário possui.
        |
        */

        $dadosPse = $pseService->dados();


        /*
        |--------------------------------------------------------------------------
        | Visão Unidade
        |--------------------------------------------------------------------------
        */

        if (
            $dadosPse['tem_unidade']
            && $dashboardsUsuario->has('pse_unidade')
        ) {

            $widgets[] = [
                'view' => 'dashboard.widgets.pse.unidade',
                'dados' => $dadosPse['unidade']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Visão Consolidado
        |--------------------------------------------------------------------------
        */

        if (
            $dadosPse['tem_consolidado']
            && $dashboardsUsuario->has('pse_consolidado')
        ) {

            $widgets[] = [
                'view' => 'dashboard.widgets.pse.consolidado',
                'dados' => $dadosPse['consolidado']
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Almoxarifado
        |--------------------------------------------------------------------------
        |
        | almoxarifado_consolidado:
        |     Mostra os indicadores consolidados do Almoxarifado.
        |
        | O próprio Service verifica se o usuário possui essa visão.
        |
        */

        $dadosAlmoxarifado = $almoxarifadoService->dados();


        if ($dadosAlmoxarifado['mostrar']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.almoxarifado.almoxarifado',
                'dados' => $dadosAlmoxarifado
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Equipamentos
        |--------------------------------------------------------------------------
        |
        | equipamentos_consolidado:
        |     Mostra os indicadores consolidados de Equipamentos.
        |
        | O próprio Service verifica se o usuário possui essa visão.
        |
        */

        $dadosEquipamentos = $equipamentosService->dados();


        if ($dadosEquipamentos['mostrar']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.equipamentos.equipamentos',
                'dados' => $dadosEquipamentos
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Widget Passa Plantão
        |--------------------------------------------------------------------------
        |
        | passaplantao_consolidado:
        |     Mostra os últimos registros de todas as unidades.
        |
        | O próprio Service verifica se o usuário possui essa visão.
        |
        */

        $dadosPassaPlantao = $passaPlantaoService->dados();


        if ($dadosPassaPlantao['mostrar']) {

            $widgets[] = [
                'view' => 'dashboard.widgets.passaplantao.passaplantao',
                'dados' => $dadosPassaPlantao
            ];
        }


        /*
        |--------------------------------------------------------------------------
        | Home
        |--------------------------------------------------------------------------
        */

        return view(
            'home',
            compact('widgets')
        );
    }
}