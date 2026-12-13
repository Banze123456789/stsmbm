<?php
namespace App\Http\Controllers;

use App\Services\Dashboard\AlmoxarifadoWidgetService;
use App\Services\Dashboard\EquipamentosWidgetService;
use App\Services\Dashboard\PassaPlantaoWidgetService;
use App\Services\Dashboard\UsuariosAtivosWidgetService;
use App\Services\Dashboard\AniversariantesWidgetService;
use App\Services\Dashboard\TransportesWidgetService;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(
        AlmoxarifadoWidgetService $almoxarifadoService,
        EquipamentosWidgetService $equipamentosService,
        PassaPlantaoWidgetService $passaPlantaoService,
        UsuariosAtivosWidgetService $usuariosService,
        AniversariantesWidgetService $aniversariantesService,
        TransportesWidgetService $transportesService 
    ) {
        $widgets = [];

        /*
        |--------------------------------------------------------------------------
        | Visões de Dashboard atribuídas ao usuário
        |--------------------------------------------------------------------------
        */

        $dashboardsUsuario = auth()
            ->user()
            ->dashboards()
            ->where('dashboards.ativo', true)
            ->pluck('chave')
            ->flip();

        /*
        |--------------------------------------------------------------------------
        | Widget Usuários Ativos
        |--------------------------------------------------------------------------
        */

        $dadosUsuarios = $usuariosService->dados();

        if (!empty($dadosUsuarios['tem_unidade'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.usuarios.usuarios_unidade',
                'dados' => $dadosUsuarios['unidade'] ?? []
            ];
        }

        if (!empty($dadosUsuarios['tem_consolidado'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.usuarios.usuarios_consolidado',
                'dados' => $dadosUsuarios['consolidado'] ?? []
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Widget Aniversariantes
        |--------------------------------------------------------------------------
        */

        $dadosAniversariantes = $aniversariantesService->dados();

        if (!empty($dadosAniversariantes['tem_unidade'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.aniversariantes.aniversariantes_unidade',
                'dados' => $dadosAniversariantes['unidade'] ?? []
            ];
        }

        if (!empty($dadosAniversariantes['tem_consolidado'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.aniversariantes.aniversariantes_consolidado',
                'dados' => $dadosAniversariantes['consolidado'] ?? []
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Widget Transportes
        |--------------------------------------------------------------------------
        */

        $dadosTransportes = $transportesService->dados();

        if (
            $dashboardsUsuario->has('transportes_unidade')
            && !empty($dadosTransportes['tem_unidade'])
            && !empty($dadosTransportes['unidade'])
        ) {
            $widgets[] = [
                'view' => 'dashboard.widgets.transportes.unidade',
                'dados' => $dadosTransportes['unidade']
            ];
        }

        if (
            $dashboardsUsuario->has('transportes_consolidado')
            && !empty($dadosTransportes['consolidado'])
        ) {
            $widgets[] = [
                'view' => 'dashboard.widgets.transportes.consolidado',
                'dados' => $dadosTransportes['consolidado']
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Widget Almoxarifado
        |--------------------------------------------------------------------------
        */

        $dadosAlmoxarifado = $almoxarifadoService->dados();

        if (!empty($dadosAlmoxarifado['mostrar'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.almoxarifado.almoxarifado',
                'dados' => $dadosAlmoxarifado
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Widget Equipamentos
        |--------------------------------------------------------------------------
        */

        $dadosEquipamentos = $equipamentosService->dados();

        if (!empty($dadosEquipamentos['mostrar'])) {
            $widgets[] = [
                'view' => 'dashboard.widgets.equipamentos.equipamentos',
                'dados' => $dadosEquipamentos
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | Widget Passa Plantão
        |--------------------------------------------------------------------------
        */

        $dadosPassaPlantao = $passaPlantaoService->dados();

        if (!empty($dadosPassaPlantao['mostrar'])) {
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

        return view('home', compact('widgets'));
    }
}
