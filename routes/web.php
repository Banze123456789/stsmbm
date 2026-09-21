<?php

use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataController;
use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataPacienteController;
use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataRegulacaoController;
use App\Http\Controllers\Acesso\AcessoController;
use App\Http\Controllers\Admin\PermissionController; 
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UnidadeDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoAprovacaoController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoExpedicaoController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoFornecedorController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoInventarioController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoLoteController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoMaterialController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoMovimentacaoController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoSolicitacaoController;
use App\Http\Controllers\Almoxarifado\AlmoxarifadoTipoController;
use App\Http\Controllers\Almoxarifado\DashboardController;
use App\Http\Controllers\Almoxarifado\RelatorioConsumoController;
use App\Http\Controllers\Almoxarifado\RelatorioSaldoController;
use App\Http\Controllers\Almoxarifado\RelatorioSaldoTipoController;
use App\Http\Controllers\Almoxarifado\SolicitacaoCompraController;
use App\Http\Controllers\Almoxarifado\SolicitacaoCompraListaController;
use App\Http\Controllers\Cadastros\CadastrosController;
use App\Http\Controllers\ColaboradoresController;
use App\Http\Controllers\Equipamento\EquipamentoAtendimentoController;
use App\Http\Controllers\Equipamento\EquipamentoCategoriaController;
use App\Http\Controllers\Equipamento\EquipamentoController;
use App\Http\Controllers\Equipamento\EquipamentoDashboardController;
use App\Http\Controllers\Equipamento\EquipamentoEmpresaController;
use App\Http\Controllers\Equipamento\EquipamentoPermissaoController;
use App\Http\Controllers\Equipamento\Relatorios\EquipamentoRelatorioController;
use App\Http\Controllers\EscolaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NotificacaoController;
use App\Http\Controllers\PacienteController;
use App\Http\Controllers\UnificacaoPacientesController;
use App\Http\Controllers\PainelChamador\PainelCentralController;
use App\Http\Controllers\PainelChamador\PainelFilaAtendimentoController;
use App\Http\Controllers\PainelChamador\PainelFilaController;
use App\Http\Controllers\PainelChamador\PainelFilaStatusAtendimentoController;
use App\Http\Controllers\PainelChamador\PainelGuicheController;
use App\Http\Controllers\PainelChamador\PainelSetorEspecialidadeController;
use App\Http\Controllers\PainelChamador\PainelStatusAtendimentoController;
use App\Http\Controllers\PassaPlantao\PassaPlantaoController;
use App\Http\Controllers\PassaPlantao\PassaplantaoUsuarioController;
use App\Http\Controllers\ProtesesAcompanhamentoController;
use App\Http\Controllers\ProtesesPlanoController;
use App\Http\Controllers\ProteseTipoController;
use App\Http\Controllers\Pse\PseCentralController;
use App\Http\Controllers\Pse\PseController;
use App\Http\Controllers\Pse\PseDashboardController;
use App\Http\Controllers\Pse\PseRelatorioController;
use App\Http\Controllers\Pse\PsePacienteController;
use App\Http\Controllers\TI\TIController;
use App\Http\Controllers\TipoArcadaController;
use App\Http\Controllers\Transportes\AgendaController;
use App\Http\Controllers\Transportes\AgendamentoController;
use App\Http\Controllers\Transportes\ConfiguracaoController;
use App\Http\Controllers\Transportes\MotoristaController;
use App\Http\Controllers\Transportes\RelatorioController;
use App\Http\Controllers\Transportes\SolicitacaoController;
use App\Http\Controllers\Transportes\VeiculoController;
use App\Http\Controllers\Transportes\ViagemController;
use App\Http\Controllers\Transportes\ViagemTrechoController;
use App\Http\Controllers\TransportesAdminCentral\TransportesAdminCentralController;
use App\Http\Controllers\TransportesAdminCentral\TransportesUsuarioController;
use App\Http\Controllers\TransportesCentral\TransportesCentralController;
use App\Http\Controllers\Transportes\TransportesMotoristaVeiculoController;
use App\Http\Controllers\ReservaSalas\ReservaSalaController;
use App\Http\Controllers\ReservaSalas\ReservaSalaAdminController;
use App\Http\Controllers\ReservaSalas\ReservaSalaPermissaoController;
use App\Http\Controllers\Protocolos\ProtocolosPainelController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaCentralController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaRelatorioCentralController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaRelatorioController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaMasterController;
use App\Http\Controllers\AtividadesExternas\AtividadeExternaPermissaoController;
use App\Http\Controllers\UnidadeController;
use App\Http\Controllers\Votacao\VotacaoCandidatoController;
use App\Http\Controllers\Votacao\VotacaoComprovanteController;
use App\Http\Controllers\Votacao\VotacaoEventoController;
use App\Http\Controllers\Votacao\VotacaoRelatorioController;
use App\Http\Controllers\Votacao\VotacaoResultadoController;
use App\Http\Controllers\Votacao\VotacaoVotoController;
use App\Http\Controllers\VotacaoCentral\VotacaoCentralController;
use App\Http\Controllers\VotacaoComissao\VotacaoComissaoController;
use App\Http\Controllers\Votacao\VotacaoComissaoUsuarioController;
use App\Http\Controllers\BancoDente\BancoDenteController;
use App\Http\Controllers\BancoDenteCentral\BancoDenteCentralController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Events\TesteDashboardEvent;

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

/*
|--------------------------------------------------------------------------
| ROTAS PÚBLICAS (SEM LOGIN)
|--------------------------------------------------------------------------
*/

// TV continua pública
Route::get('/tv/{idunidade}/{setor?}', function ($idunidade, $setor = null) {
    return view('painel.tv.tv', compact('idunidade', 'setor'));
});

Route::get('/tv/painel/{idunidade}/{setor?}', [PainelFilaAtendimentoController::class, 'painelTv']);

Route::get('/tv', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect('/login');
    }

    return redirect("/tv/{$user->idunidade}");
})->name('tv.redirect');

/*
|--------------------------------------------------------------------------
| ROTAS PROTEGIDAS (AUTH)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | NOTIFICAÇÕES DO SISTEMA
    |--------------------------------------------------------------------------
    */

    Route::get('/notificacoes', [
        NotificacaoController::class,
        'index',
    ])->name('notificacoes.index');

    Route::get('/notificacoes/contador', [
        NotificacaoController::class,
        'contador',
    ])->name('notificacoes.contador');

    Route::post('/notificacoes/{id}/ler', [
        NotificacaoController::class,
        'marcarComoLida',
    ])->name('notificacoes.ler');

    Route::post('/notificacoes/ler-todas', [
        NotificacaoController::class,
        'marcarTodasComoLidas',
    ])->name('notificacoes.ler-todas');

    Route::get('/notificacoes/{id}/abrir', [
        NotificacaoController::class,
        'abrir',
    ])->name('notificacoes.abrir');

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // UNIDADES / PACIENTES
    Route::resource('unidades', UnidadeController::class);

    Route::get('/pacientes/pesquisar', [PacienteController::class, 'pesquisar'])
        ->name('pacientes.pesquisar');

    // =====================================================
    // UNIFICAÇÃO DE PACIENTES
    // =====================================================

    Route::get(
        '/pacientes/unificacoes',
        [UnificacaoPacientesController::class, 'index']
    )->name('pacientes.unificacoes.index');

    Route::get(
        '/pacientes/unificacoes/manual',
        [UnificacaoPacientesController::class, 'manual']
    )->name('pacientes.unificacoes.manual');

    Route::post(
        '/pacientes/unificacoes/manual',
        [UnificacaoPacientesController::class, 'executarManual']
    )->name('pacientes.unificacoes.manual.executar');

    Route::post(
        '/pacientes/unificacoes/{id}/desfazer',
        [UnificacaoPacientesController::class, 'desfazer']
    )->name('pacientes.unificacoes.desfazer');

    Route::get('/pacientes/{id}/json', [PacienteController::class, 'buscarJson'])
        ->name('pacientes.json');

    Route::resource('pacientes', PacienteController::class);

    // =====================================================
    // PROTOCOLO DE PRÓSTATA
    // =====================================================

    Route::prefix('protocolos/prostata')
        ->name('protocolos.prostata.')
        ->group(function () {

            // ENFERMAGEM

            // Busca de pacientes do Protocolo de Próstata.
            // Esta rota precisa ficar antes da rota com parâmetro
            // {acompanhamento} para evitar conflito de URL.
            Route::get('/buscar-paciente', [
                ProtocoloProstataPacienteController::class,
                'buscar',
            ])->name('buscar-paciente');

            Route::get('/', [
                ProtocoloProstataController::class,
                'index',
            ])->name('index');

            Route::get('/create', [
                ProtocoloProstataController::class,
                'create',
            ])->name('create');

            Route::post('/', [
                ProtocoloProstataController::class,
                'store',
            ])->name('store');

            // =====================================================
            // REAVALIAÇÃO
            // =====================================================
            Route::get('/reavaliacao', [
                ProtocoloProstataController::class,
                'reavaliacao',
            ])->name('reavaliacao.index');

            Route::put('/reavaliacao/{acompanhamento}/retomar', [
                ProtocoloProstataController::class,
                'retomarReavaliacao',
            ])->name('reavaliacao.retomar');

            // =====================================================
            // RELATÓRIO DE TEMPO MÉDIO
            // =====================================================
            Route::get('/relatorio-tempo-medio', [
                ProtocoloProstataController::class,
                'relatorioTempoMedio',
            ])->name('relatorio.tempo.medio');

            // =====================================================
            // RELATÓRIO DE ALTA
            // =====================================================
            Route::get('/relatorio-alta', [
                ProtocoloProstataController::class,
                'relatorioAlta',
            ])->name('relatorio.alta');

            Route::get('/relatorio-alta/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarRelatorioAltaExcel',
            ])->name('relatorio.alta.excel');

            Route::get('/relatorio-alta/{acompanhamento}', [
                ProtocoloProstataController::class,
                'visualizarRelatorioAlta',
            ])->name('relatorio.alta.visualizar');

            // =====================================================
            // RELATÓRIO DE PACIENTES INATIVOS
            // =====================================================
            Route::get('/relatorio-inativos', [
                ProtocoloProstataController::class,
                'relatorioInativos',
            ])->name('relatorio.inativos');

            Route::get('/relatorio-inativos/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarRelatorioInativosExcel',
            ])->name('relatorio.inativos.excel');

            Route::get('/relatorio-inativos/{acompanhamento}', [
                ProtocoloProstataController::class,
                'visualizarRelatorioInativo',
            ])->name('relatorio.inativos.visualizar');

            Route::get('/acompanhamento/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarAcompanhamentoExcel',
            ])->name('acompanhamento.excel');

            Route::get('/{acompanhamento}/acompanhar', [
                ProtocoloProstataController::class,
                'acompanhar',
            ])->name('acompanhar');
            Route::post(
    '/{acompanhamento}/evolucao',
    [ProtocoloProstataController::class, 'registrarEvolucao']
)->name('evolucao');
Route::put('/{acompanhamento}/salvar', [ProtocoloProstataController::class, 'salvarAcompanhamento'])
    ->name('acompanhar.salvar');

            Route::put('/{acompanhamento}/status', [
                ProtocoloProstataController::class,
                'atualizarStatus',
            ])->name('status');

            // REGULAÇÃO
            Route::get('/regulacao', [
                ProtocoloProstataRegulacaoController::class,
                'index',
            ])->name('regulacao.index');

            Route::get('/regulacao/{acompanhamento}', [
                ProtocoloProstataRegulacaoController::class,
                'editar',
            ])->name('regulacao.editar');

            Route::post('/regulacao/{acompanhamento}/contato', [
                ProtocoloProstataRegulacaoController::class,
                'registrarContato',
            ])->name('regulacao.contato');

            Route::post('/regulacao/{acompanhamento}/biopsia', [
                ProtocoloProstataRegulacaoController::class,
                'agendarBiopsia',
            ])->name('regulacao.biopsia');

            Route::put('/regulacao/{acompanhamento}/biopsia/{biopsia}/retirada-guia', [
                ProtocoloProstataRegulacaoController::class,
                'atualizarRetiradaGuia',
            ])->name('regulacao.retirada-guia');

            
        });

    // PRÓTESES
    Route::resource('proteseacompanhamento', ProtesesAcompanhamentoController::class);
    Route::resource('protesesplano', ProtesesPlanoController::class);

    Route::get('protesemodal/{id}/{acao}', [ProtesesAcompanhamentoController::class, 'protesemodal'])->name('protesemodal');
    Route::post('/salvaracompanhamento', [ProtesesAcompanhamentoController::class, 'salvaracompanhamento'])->name('salvaracompanhamento');
    Route::get('apagarplanoprotese/{id}', [ProtesesAcompanhamentoController::class, 'apagarplanoprotese'])->name('apagarplanoprotese');
    Route::get('validarcpf/{id}', [ProtesesAcompanhamentoController::class, 'validarcpf'])->name('validarcpf');
    Route::post('/salvarcpf', [ProtesesAcompanhamentoController::class, 'salvarcpf'])->name('salvarcpf');

    Route::get('/buscarunidade', [PacienteController::class, 'buscarunidade'])->name('buscarunidade');

    // PAINEL
    Route::resource('painelsetor', PainelSetorEspecialidadeController::class);
    Route::resource('painelguiche', PainelGuicheController::class);
    Route::resource('painelfilas', PainelFilaController::class);
    Route::resource('painelfilaatendimentos', PainelFilaAtendimentoController::class);
    Route::resource('painelfilastatusatendimento', PainelFilaStatusAtendimentoController::class);

    Route::get('filas/{id}', [PainelFilaAtendimentoController::class, 'filasPorSetor'])->name('filasPorSetor');
    Route::post('/gravaratendimento', [PainelFilaAtendimentoController::class, 'gravaratendimento'])->name('gravaratendimento');

    Route::get('/atendente/posto', [PainelFilaAtendimentoController::class, 'escolherPosto'])->name('postoescolher');
    Route::post('/atendente/posto', [PainelFilaAtendimentoController::class, 'salvarPosto'])->name('postosalvar');

    Route::get('/guiches/{setor}', [PainelFilaAtendimentoController::class, 'guichesPorSetor'])->name('guichesporsetor');
    Route::get('/painel/atendimento', [PainelFilaAtendimentoController::class, 'painelAtendimento'])->name('painel.atendimento');

    Route::get('/sairguiche', [PainelFilaAtendimentoController::class, 'sairGuiche'])->name('sairguiche');

    Route::post('/guiche/fechar', [PainelFilaAtendimentoController::class, 'fecharguiche'])->name('fecharguiche');
    Route::get('/getguiches/{setorId}', [PainelFilaAtendimentoController::class, 'getGuiches'])->name('getguiches');

    Route::post('/guiche/ping', [PainelFilaAtendimentoController::class, 'ping'])->name('ping');

    Route::post('/guiche/limpar', function () {
        return response()->json([
            'ok' => true,
            'saida' => Artisan::call('guiches:limpar'),
        ]);
    })->name('guiche.limpar');


        // BANCO DE DENTES

        Route::get(
    '/banco-dente-central',
    [BancoDenteCentralController::class, 'index']
)->name('banco-dente-central.index');
Route::get(
    'banco-dentes/buscar-paciente',
    [BancoDenteController::class, 'buscarPaciente']
)->name('banco-dentes.buscar-paciente');

Route::get(
    'banco-dentes/paciente/{idpaciente}',
    [BancoDenteController::class, 'paciente']
)->name('banco-dentes.paciente');

Route::resource(
    'banco-dentes',
    BancoDenteController::class
);

    Route::get('/chamar/{id}', [PainelFilaAtendimentoController::class, 'chamar'])->name('chamar');
    Route::get('/fila/lista', [PainelFilaAtendimentoController::class, 'listaFila'])->name('fila.lista');
    Route::get('/finalizar/{id}', [PainelFilaAtendimentoController::class, 'finalizar'])->name('finalizar');
    Route::get('/evasao/{id}', [PainelFilaAtendimentoController::class, 'evasao'])->name('evasao');

    Route::get(
    '/protocolos',
    [ProtocolosPainelController::class, 'index']
)->name('protocolos_painel.index');

    // =====================================================
    // RESERVA DE SALAS
    // =====================================================

 // =====================================================
// RESERVA DE SALAS
// =====================================================
// =====================================================
// RESERVA DE SALAS
// =====================================================
// CENTRAIS - RESERVA DE SALAS
Route::get('/reserva-salas/central', function () {
    return view('reserva-salas.central.solicitacoes.index');
})->name('reserva-salas-central.index');

Route::get('/reserva-salas/admin/central', function () {
    return view('reserva-salas.central.admin.index');
})->name('reserva-salas-admin-central.index');

Route::get('/reserva-salas/admin/central', function () {
    return view('reserva-salas.central.admin.index');
})->name('reserva-salas.admin.central');

Route::prefix('reserva-salas')
    ->name('reserva-salas.')
    ->group(function () {

        Route::get('/', [
            ReservaSalaController::class,
            'index',
        ])->name('index');

        Route::get('/solicitar', [
            ReservaSalaController::class,
            'create',
        ])->name('create');

        Route::post('/solicitar', [
            ReservaSalaController::class,
            'store',
        ])->name('store');

        Route::get('/disponibilidade', [
            ReservaSalaController::class,
            'disponibilidade',
        ])->name('disponibilidade');

        // Editar solicitação
        Route::get('/solicitar/{id}/editar', [
            ReservaSalaController::class,
            'edit',
        ])->name('edit');

        // Visualizar solicitação
        Route::get('/solicitar/{id}', [
            ReservaSalaController::class,
            'show',
        ])->name('show');

        // Atualizar solicitação
        Route::put('/solicitar/{id}', [
            ReservaSalaController::class,
            'update',
        ])->name('update');

        Route::post('/solicitar/{id}/cancelar', [
            ReservaSalaController::class,
            'cancelar',
        ])->name('cancelar');
    });
    // =====================================================
   // =====================================================

    // =====================================================
    // ADMIN - PERMISSÕES RESERVA DE SALAS
    // =====================================================

    Route::prefix('reserva-salas/admin/permissoes')
        ->name('reserva-salas.admin.permissoes.')
        ->group(function () {

            Route::get('/', [
                ReservaSalaPermissaoController::class,
                'index',
            ])->name('index');

            Route::get('/create', [
                ReservaSalaPermissaoController::class,
                'create',
            ])->name('create');

            Route::post('/', [
                ReservaSalaPermissaoController::class,
                'store',
            ])->name('store');

            Route::post('/{permissao}/ativar', [
                ReservaSalaPermissaoController::class,
                'ativar',
            ])->name('ativar');

            Route::post('/{permissao}/desativar', [
                ReservaSalaPermissaoController::class,
                'desativar',
            ])->name('desativar');

            Route::delete('/{permissao}', [
                ReservaSalaPermissaoController::class,
                'destroy',
            ])->name('destroy');

        });

// ADMIN - RESERVA DE SALAS
// =====================================================

Route::prefix('reserva-salas/admin')
    ->name('reserva-salas.admin.')
    ->group(function () {

        Route::get('/', [
            ReservaSalaAdminController::class,
            'index',
        ])->name('index');

        // Relatório de Agendamentos
        Route::get('/relatorios/agendamentos', [
            ReservaSalaAdminController::class,
            'relatorioAgendamentos',
        ])->name('relatorio.agendamentos');

        Route::get('/relatorios/agendamentos/excel', [
            ReservaSalaAdminController::class,
            'relatorioAgendamentosExcel',
        ])->name('relatorio.agendamentos.excel');

        // Relatório de Solicitações
        Route::get('/relatorios/solicitacoes', [
            ReservaSalaAdminController::class,
            'relatorioSolicitacoes',
        ])->name('relatorio.solicitacoes');

        Route::get('/relatorios/solicitacoes/excel', [
            ReservaSalaAdminController::class,
            'relatorioSolicitacoesExcel',
        ])->name('relatorio.solicitacoes.excel');

        // Relatório de Cancelamentos
        Route::get('/relatorios/cancelamentos', [
            ReservaSalaAdminController::class,
            'relatorioCancelamentos',
        ])->name('relatorio.cancelamentos');

        Route::get('/relatorios/cancelamentos/excel', [
            ReservaSalaAdminController::class,
            'relatorioCancelamentosExcel',
        ])->name('relatorio.cancelamentos.excel');

        Route::get('/agendados', [
            ReservaSalaAdminController::class,
            'agendados',
        ])->name('agendados');

        Route::put('/{id}', [
    ReservaSalaAdminController::class,
    'update',
])->name('update');

        Route::get('/agendados/excel', [
            ReservaSalaAdminController::class,
            'exportarExcel',
        ])->name('agendados.excel');

        // Relatório da Copa
        Route::get('/relatorios/copa', [
            ReservaSalaAdminController::class,
            'relatorioCopa',
        ])->name('relatorio.copa');

        Route::get('/relatorios/copa/excel', [
            ReservaSalaAdminController::class,
            'relatorioCopaExcel',
        ])->name('relatorio.copa.excel');

        Route::get('/{id}', [
            ReservaSalaAdminController::class,
            'show',
        ])->whereNumber('id')->name('show');

        Route::post('/{id}/agendar', [
            ReservaSalaAdminController::class,
            'agendar',
        ])->name('agendar');

        Route::post('/{id}/cancelar', [
            ReservaSalaAdminController::class,
            'cancelar',
        ])->name('cancelar');

    });


    // =====================================================
    // ATIVIDADES EXTERNAS
    // =====================================================

    Route::prefix('atividades-externas')
        ->name('atividades_externas.')
        ->group(function () {

        Route::get('/central', [
            AtividadeExternaCentralController::class,
            'index',
        ])->name('central');

        /*
         * Central de Relatórios
         */
        Route::get('/relatorios', [
            AtividadeExternaRelatorioCentralController::class,
            'index',
        ])->name('relatorios');

        /*
         * Relatório da Unidade
         */
        Route::get('/relatorios/unidade', [
            AtividadeExternaRelatorioController::class,
            'index',
        ])->name('relatorios.unidade');

        /*
         * Central do Administrador
         */
        Route::get('/relatorios/master/central', function () {
            return view('atividades_externas.master.central');
        })->name('master.central');

        /*
         * Relatório Master
         */
        Route::get('/relatorios/master', [
            AtividadeExternaMasterController::class,
            'index',
        ])->name('master');


        /*
         * =====================================================
         * CONTROLE DE ACESSO - ATIVIDADES EXTERNAS
         * =====================================================
         */
        Route::get('/permissao', [
            AtividadeExternaPermissaoController::class,
            'index',
        ])->name('permissao.index');

        Route::get('/permissao/create', [
            AtividadeExternaPermissaoController::class,
            'create',
        ])->name('permissao.create');

        Route::post('/permissao', [
            AtividadeExternaPermissaoController::class,
            'store',
        ])->name('permissao.store');

        Route::post('/permissao/{permissao}/ativar', [
            AtividadeExternaPermissaoController::class,
            'ativar',
        ])->name('permissao.ativar');

        Route::post('/permissao/{permissao}/desativar', [
            AtividadeExternaPermissaoController::class,
            'desativar',
        ])->name('permissao.desativar');

        Route::delete('/permissao/{permissao}', [
            AtividadeExternaPermissaoController::class,
            'destroy',
        ])->name('permissao.destroy');


            Route::get('/', [
                AtividadeExternaController::class,
                'index',
            ])->name('index');

            Route::get('/create', [
                AtividadeExternaController::class,
                'create',
            ])->name('create');

            Route::post('/', [
                AtividadeExternaController::class,
                'store',
            ])->name('store');

            Route::get('/{id}/edit', [
                AtividadeExternaController::class,
                'edit',
            ])->name('edit');

            Route::get('/{id}', [
                AtividadeExternaController::class,
                'show',
            ])->whereNumber('id')->name('show');

            Route::put('/{id}', [
                AtividadeExternaController::class,
                'update',
            ])->name('update');

            Route::delete('/{id}', [
                AtividadeExternaController::class,
                'destroy',
            ])->name('destroy');
        });

    // COLABORADORES
    Route::resource('odontologia', ColaboradoresController::class);
    Route::get('/colaboradores/search', [ColaboradoresController::class, 'search']);
    Route::resource('colaboradores', ColaboradoresController::class);

    Route::get('apagardentista/{id_colab}/{id_unidade}', [ColaboradoresController::class, 'apagardentista'])->name('apagardentista');
    Route::get('reativardentista/{id_colab}/{id_unidade}', [ColaboradoresController::class, 'reativardentista'])->name('reativardentista');

    Route::get('formulariotransferencia/{id_colab}/{id_unidade}', [ColaboradoresController::class, 'formulariotransferencia'])->name('formulariotransferencia');
    Route::post('gravartransferencia/{id}', [ColaboradoresController::class, 'gravartransferencia'])->name('gravartransferencia');

    Route::get('buscapaciente', [PacienteController::class, 'buscapaciente'])->name('buscapaciente');
    Route::post('retornobuscapaciente', [PacienteController::class, 'retornobuscapaciente'])->name('retornobuscapaciente');

    Route::get('perfil', [UserController::class, 'perfil'])->name('perfil');
    Route::put('perfil/{user}', [UserController::class, 'perfil_update'])->name('perfil_update');

    Route::get('buscacolaboradores', [ColaboradoresController::class, 'buscacolaboradores'])->name('buscacolaboradores');
    Route::post('retornobuscacolaboradores', [ColaboradoresController::class, 'retornobuscacolaboradores'])->name('retornobuscacolaboradores');

    Route::get(
        '/relatorio-colaboradores',
        [ColaboradoresController::class, 'relatorio']
    )->name('colaboradores.relatorio');
    Route::get(
    '/relatorio-colaboradores/excel',
        [ColaboradoresController::class, 'relatorioExcel']
    )->name('colaboradores.relatorio.excel');

    // OUTROS
    Route::resource('protesestipos', ProteseTipoController::class);
    Route::resource('arcadastipos', TipoArcadaController::class);

    Route::resource('painel-status-atendimento', PainelStatusAtendimentoController::class)->names('painelstatus');
    Route::get('/fila-geral', [PainelStatusAtendimentoController::class, 'filageral'])->name('filageral');
    Route::get('/filageralagrupado', [PainelStatusAtendimentoController::class, 'filageralagrupado'])->name('filageralagrupado');
    Route::get('relatstempofila', [PainelFilaStatusAtendimentoController::class, 'tempomediofila'])->name('relatstempofila');
    Route::get('relatsevasaofila', [PainelFilaStatusAtendimentoController::class, 'evasaofila'])->name('relatsevasaofila');
    Route::get('relatstempofilaportipo', [PainelFilaStatusAtendimentoController::class, 'tempomediofilaportipo'])->name('relatstempofilaportipo');
    Route::get('/painel-filas-configuracao', [PainelFilaController::class, 'painelfilasconfiguracao'])->name('painelfilasconfiguracao');

    Route::post('/painel-filas/configuracao', [PainelFilaController::class, 'salvarConfiguracao'])->name('painelfilassalvarconfiguracao');

    Route::get('/relatoriorankingatendimento', [PainelStatusAtendimentoController::class, 'rankingAtendimentos'])->name('relatoriorankingatendimento');
    Route::get('/fila/visualizar', [PainelFilaController::class, 'visualizar'])->name('filavisualizar');
    Route::get('/relatorio/mapacalor', [PainelFilaAtendimentoController::class, 'mapacalor'])->name('relatoriomapacalor');
    Route::get('/fila/finalizados', [PainelStatusAtendimentoController::class, 'filafinalizados'])->name('filafinalizados');
    
    // Escolas
    Route::resource('escolas', EscolaController::class);

    Route::get(
        '/unidade/dashboard',
        [UnidadeDashboardController::class, 'index']
    )->name('admin.unidade.dashboard.index');

    Route::post(
        '/unidade/dashboard',
        [UnidadeDashboardController::class, 'store']
    )->name('admin.unidade.dashboard.store');

    Route::middleware(['auth'])->group(function () {

        /*
        |--------------------------------------------------------------------------
        | ADMINISTRAÇÃO PERMISSÃO PASSA PLANTÃO
        |--------------------------------------------------------------------------
        */

        Route::get(
            '/passaplantao/permissao',
            [PassaplantaoUsuarioController::class, 'index']
        )
            ->name('passaplantao-usuarios.index');

        Route::get(
            '/passaplantao/permissao/create',
            [PassaplantaoUsuarioController::class, 'create']
        )
            ->name('passaplantao-usuarios.create');

        Route::post(
            '/passaplantao/permissao',
            [PassaplantaoUsuarioController::class, 'store']
        )
            ->name('passaplantao-usuarios.store');

        Route::post(
            '/passaplantao-usuarios/status/{id}',
            [PassaplantaoUsuarioController::class, 'status']
        )
            ->name('passaplantao-usuarios.status');

        Route::get(
            '/users/exportar/excel',
            [UserController::class, 'exportarExcel']
        )->name('users.exportar.excel');

        Route::get('/teste-reverb', function () {
    event(new TesteDashboardEvent('Reverb funcionando no SIS20!'));

    return response()->json([
        'ok' => true,
        'mensagem' => 'Evento enviado para o Reverb.'
    ]);
        })->name('teste.reverb');

    });

    Route::get('/teste-auth-user', function () {
    return response()->json([
        'id' => auth()->id(),
        'nome' => auth()->user()->nome ?? null,
        'idunidade' => auth()->user()->idunidade ?? null,
    ]);
})->middleware('auth');

    /*
    |--------------------------------------------------------------------------
    | PASSA PLANTÃO - USUÁRIOS AUTORIZADOS
    |--------------------------------------------------------------------------
    */

    Route::middleware([
        'auth',
        'passaplantao.permissao',
    ])
        ->group(function () {

            Route::get(
                '/passaplantao/pesquisa',
                [PassaPlantaoController::class, 'pesquisa']
            )
                ->name('passaplantao.pesquisa');

            Route::post(
                '/passaplantao/{id}/lido',
                [PassaPlantaoController::class, 'marcarComoLido']
            )
                ->name('passaplantao.lido');

            Route::resource(
                'passaplantao',
                PassaPlantaoController::class
            );

        });

    // =====================================================
    // ADMIN - EVENTOS
    // =====================================================

    Route::resource(
        'votacao-eventos',
        VotacaoEventoController::class
    );

    // =====================================================
    // ADMIN - CANDIDATOS
    // =====================================================

    Route::resource(
        'votacao-candidatos',
        VotacaoCandidatoController::class
    );

    // =====================================================
    // ALTERAR STATUS EVENTO
    // =====================================================

    Route::patch(
        'votacao-eventos/{votacaoEvento}/status',
        [
            VotacaoEventoController::class,
            'alterarStatus',
        ]
    )
        ->name('votacao-eventos.status');

    // =====================================================
    // VOTAÇÃO
    // =====================================================

    Route::prefix('votacao')
        ->name('votacao.')
        ->middleware('auth')
        ->group(function () {

            /*
            |--------------------------------------------------------------------------
            | COMPROVANTES DO USUÁRIO LOGADO
            |--------------------------------------------------------------------------
            */

            Route::get('/meus-comprovantes', [
                VotacaoComprovanteController::class,
                'meusComprovantes',
            ])
                ->name('meus-comprovantes');

            Route::get('/comprovante/{id}', [
                VotacaoComprovanteController::class,
                'show',
            ])
                ->name('comprovante')
                ->where('id', '[0-9]+');

            Route::get('/comprovante/{id}/pdf', [
                VotacaoComprovanteController::class,
                'pdf',
            ])
                ->name('comprovante.pdf')
                ->where('id', '[0-9]+');

            /*
            |--------------------------------------------------------------------------
            | RELATÓRIO DE PARTICIPAÇÃO - COMISSÃO DE VOTAÇÃO
            |--------------------------------------------------------------------------
            */

            Route::get(
                '/relatorios/participacao',
                [VotacaoRelatorioController::class, 'participacao']
            )
                ->middleware('votacao.comissao.permissao')
                ->name('relatorio.participacao');

            /*
            |--------------------------------------------------------------------------
            | LISTA DE EVENTOS DISPONÍVEIS
            |--------------------------------------------------------------------------
            */

            Route::get('/', [
                VotacaoVotoController::class,
                'index',
            ])
                ->name('index');

            /*
            |--------------------------------------------------------------------------
            | ABRIR VOTAÇÃO
            |--------------------------------------------------------------------------
            */

            Route::get('/{id}', [
                VotacaoVotoController::class,
                'show',
            ])
                ->name('show')
                ->where('id', '[0-9]+')
                ->middleware('votacao.elegivel');

            /*
            |--------------------------------------------------------------------------
            | REGISTRAR VOTO
            |--------------------------------------------------------------------------
            */

            Route::post('/votar', [
                VotacaoVotoController::class,
                'store',
            ])
                ->name('store')
                ->middleware('votacao.elegivel');

        });

    // =====================================================
    // FOTOS DOS CANDIDATOS
    // =====================================================

    Route::get(
        'votacao-candidatos/{candidato}/foto',
        [
            VotacaoCandidatoController::class,
            'editFoto',
        ]
    )
        ->name('candidatos.foto');

    Route::post(
        'votacao-candidatos/{candidato}/foto',
        [
            VotacaoCandidatoController::class,
            'updateFoto',
        ]
    )
        ->name('candidatosfoto.update');

    // =====================================================
    // APURAÇÃO
    // =====================================================

    Route::get(
        'voto/apuracao/{evento}',
        [
            VotacaoVotoController::class,
            'apuracao',
        ]
    )
        ->name('apuracao');

    Route::get(
        'resultado/{evento}',
        [
            VotacaoVotoController::class,
            'apuracao',
        ]
    )
        ->name('resultado.apuracao');

    Route::get('/teste-email', function () {

        Mail::raw('Este é um teste de envio de e-mail.', function ($message) {

            $message->to('wclarodossantos@gmail.com')
                ->subject('Teste de E-mail');

        });

        return 'E-mail enviado!';
    });

    Route::get(
        '/votacao/resultados/{evento}',
        [VotacaoResultadoController::class, 'index']
    )
        ->name('votacao.resultados.index');

});

Route::prefix('votacao')
    ->middleware(['auth'])
    ->group(function () {

        // Lista de resultados
        Route::get(
            '/resultados',
            [VotacaoResultadoController::class, 'listar']
        )
            ->name('votacao-resultados.index');

        // Resultado de um evento específico
        Route::get(
            '/resultados/{evento}',
            [VotacaoResultadoController::class, 'index']
        )
            ->name('votacao.resultados.index');

    });

// =====================================================
// ADMINISTRAÇÃO - COMISSÃO DE VOTAÇÃO
// =====================================================

Route::middleware(['auth'])->group(function () {

    Route::get(
        '/votacao-comissao-usuarios',
        [
            VotacaoComissaoUsuarioController::class,
            'index',
        ]
    )->name('votacao-comissao-usuarios.index');

    Route::get(
        '/votacao-comissao-usuarios/create',
        [
            VotacaoComissaoUsuarioController::class,
            'create',
        ]
    )->name('votacao-comissao-usuarios.create');

    Route::post(
        '/votacao-comissao-usuarios',
        [
            VotacaoComissaoUsuarioController::class,
            'store',
        ]
    )->name('votacao-comissao-usuarios.store');

    Route::post(
        '/votacao-comissao-usuarios/status/{id}',
        [
            VotacaoComissaoUsuarioController::class,
            'status',
        ]
    )->name('votacao-comissao-usuarios.status');

    Route::get('/acesso', [AcessoController::class, 'index'])
        ->middleware('can:gerenciar-usuarios')
        ->name('acesso.index');

    Route::get('/ti', [TIController::class, 'index'])
        ->name('ti.index');
    Route::get('/cadastros', [CadastrosController::class, 'index'])
        ->name('cadastros.index');
    Route::get('/votacao-comissao', [VotacaoComissaoController::class, 'index'])
        ->name('votacao-comissao.index');
    Route::get('/votacao-central', [VotacaoCentralController::class, 'index'])
        ->name('votacao-central.index');
    Route::get('/transportes-central', [TransportesCentralController::class, 'index'])
        ->name('transportes-central.index');
    Route::get('/transportes-admin-central', [TransportesAdminCentralController::class, 'index'])
        ->name('transportes-admin-central.index');
    Route::get('/pse-central', [PseCentralController::class, 'index'])
        ->name('pse-central.index');
    Route::get('/painel-central', [PainelCentralController::class, 'index'])
        ->name('painel-central.index');

        // =====================================================
    // ADMINISTRADOR DE TRANSPORTES - CONTROLE DE ACESSO
    // =====================================================

    Route::get(
        '/transportes/permissao',
        [TransportesUsuarioController::class, 'index']
    )->name('transportes.permissao.index');

    Route::get(
        '/transportes/permissao/create',
        [TransportesUsuarioController::class, 'create']
    )->name('transportes.permissao.create');

    Route::post(
        '/transportes/permissao',
        [TransportesUsuarioController::class, 'store']
    )->name('transportes.permissao.store');

    Route::post(
        '/transportes/permissao/status/{id}',
        [TransportesUsuarioController::class, 'status']
    )->name('transportes.permissao.status');

});

/*
|--------------------------------------------------------------------------
| Permissões do módulo Material
|--------------------------------------------------------------------------
*/

Route::prefix('equipamento')
    ->middleware(['auth'])
    ->group(function () {

        Route::resource(
            'permissoes',
            EquipamentoPermissaoController::class
        )->except(['show']);

    });

/*
|--------------------------------------------------------------------------
| Módulo Equipamento
|--------------------------------------------------------------------------
*/

Route::prefix('equipamento')
    ->middleware(['auth', 'equipamento.permissao'])
    ->group(function () {

        Route::get(
            'dashboard',
            [EquipamentoDashboardController::class, 'index']
        )->name('equipamentos.dashboard');

        Route::resource(
            'categorias',
            EquipamentoCategoriaController::class
        )->except(['show']);

        Route::resource(
            'empresas',
            EquipamentoEmpresaController::class
        )->except(['show']);

        Route::resource(
            'equipamentos',
            EquipamentoController::class
        )->except(['show']);

        Route::resource(
            'atendimentos',
            EquipamentoAtendimentoController::class
        );

        Route::get(
            'atendimentos/{atendimento}/movimentar',
            [EquipamentoAtendimentoController::class, 'movimentar']
        )->name('atendimentos.movimentar');

        Route::post(
            'atendimentos/{atendimento}/movimentar',
            [EquipamentoAtendimentoController::class, 'salvarMovimentacao']
        )->name('atendimentos.salvarMovimentacao');
        Route::get(
            'relatorios/devolvidos',
            [EquipamentoRelatorioController::class, 'devolvidos']
        )->name('equipamento.relatorios.devolvidos');
        Route::get(
            'relatorios/devolvidos/excel',
            [
                EquipamentoRelatorioController::class,
                'devolvidosExcel',
            ]
        )->name('equipamento.relatorios.devolvidos.excel');

    });

Route::prefix('almoxarifado')
    ->name('almoxarifado.')
    ->middleware('auth')
    ->group(function () {

        Route::resource('tipos', AlmoxarifadoTipoController::class);
        Route::resource('fornecedores', AlmoxarifadoFornecedorController::class);
        Route::resource('materiais', AlmoxarifadoMaterialController::class);
        Route::resource('lotes', AlmoxarifadoLoteController::class);

        Route::get('movimentacoes', [AlmoxarifadoMovimentacaoController::class, 'index'])
            ->name('movimentacoes.index');

        Route::get('solicitacoes', [AlmoxarifadoSolicitacaoController::class, 'index'])
            ->name('solicitacoes.index');

        Route::get('solicitacoes/create', [AlmoxarifadoSolicitacaoController::class, 'create'])
            ->name('solicitacoes.create');

        Route::post('solicitacoes', [AlmoxarifadoSolicitacaoController::class, 'store'])
            ->name('solicitacoes.store');

        Route::get('solicitacoes/{id}', [AlmoxarifadoSolicitacaoController::class, 'show'])
            ->name('solicitacoes.show');

        Route::get('solicitacoes/{id}/edit', [AlmoxarifadoSolicitacaoController::class, 'edit'])
            ->name('solicitacoes.edit');

        Route::put('solicitacoes/{id}', [AlmoxarifadoSolicitacaoController::class, 'update'])
            ->name('solicitacoes.update');

        Route::get(
            'expedicoes',
            [AlmoxarifadoExpedicaoController::class, 'index']
        )->name('expedicoes.index');

        Route::get(
            'expedicoes/{id}',
            [AlmoxarifadoExpedicaoController::class, 'show']
        )->name('expedicoes.show');

        Route::put(
            'expedicoes/{id}',
            [AlmoxarifadoExpedicaoController::class, 'update']
        )->name('expedicoes.update');

        Route::post('expedicoes', [AlmoxarifadoExpedicaoController::class, 'store'])
            ->name('expedicoes.store');

        Route::get(
            'solicitacao-compra/{id}',
            [
                SolicitacaoCompraListaController::class,
                'show',
            ]
        )->name(
            'solicitacao-compra.show'
        );

        Route::get(
            '/almoxarifado/solicitacao-compra/{id}',
            [
                SolicitacaoCompraController::class,
                'show',
            ]
        )->name(
            'almoxarifado.solicitacao-compra.show'
        );

        /*
        |--------------------------------------------------------------------------
        | APROVAÇÕES
        |--------------------------------------------------------------------------
        */

        Route::prefix('aprovacoes')
            ->name('aprovacoes.')
            ->group(function () {

                Route::get('/', [AlmoxarifadoAprovacaoController::class, 'index'])
                    ->name('index');

                Route::get('/{id}', [AlmoxarifadoAprovacaoController::class, 'show'])
                    ->name('show');

                Route::put('/{id}', [AlmoxarifadoAprovacaoController::class, 'update'])
                    ->name('update');

            });

        Route::get(
            'relatorios/consumo',
            [
                RelatorioConsumoController::class,
                'index',
            ]
        )->name(
            'relatorios.consumo'
        );

        Route::get(
            'relatorios/consumo/imprimir',
            [
                RelatorioConsumoController::class,
                'imprimir',
            ]
        )->name(
            'relatorios.consumo.imprimir'
        );

        /*
        |--------------------------------------------------------------------------
        | INVENTÁRIOS
        |--------------------------------------------------------------------------
        */

        Route::get(
            'inventarios',
            [
                AlmoxarifadoInventarioController::class,
                'index',
            ]
        )->name(
            'inventarios.index'
        );

        Route::get(
            'inventarios/create',
            [
                AlmoxarifadoInventarioController::class,
                'create',
            ]
        )->name(
            'inventarios.create'
        );

        Route::post(
            'inventarios',
            [
                AlmoxarifadoInventarioController::class,
                'store',
            ]
        )->name(
            'inventarios.store'
        );

        /*
        |--------------------------------------------------------------------------
        | RELATÓRIO
        |--------------------------------------------------------------------------
        */

        Route::get(
            'inventarios/relatorio',
            [
                AlmoxarifadoInventarioController::class,
                'relatorio',
            ]
        )->name(
            'inventarios.relatorio'
        );

        /*
        |--------------------------------------------------------------------------
        | CONTAGEM
        |--------------------------------------------------------------------------
        */

        Route::put(
            'inventarios/{id}/contagem',
            [
                AlmoxarifadoInventarioController::class,
                'salvarContagem',
            ]
        )->name(
            'inventarios.contagem'
        );

        /*
        |--------------------------------------------------------------------------
        | FINALIZAR
        |--------------------------------------------------------------------------
        */

        Route::put(
            'inventarios/{id}/finalizar',
            [
                AlmoxarifadoInventarioController::class,
                'finalizar',
            ]
        )->name(
            'inventarios.finalizar'
        );

        /*
        |--------------------------------------------------------------------------
        | VISUALIZAR
        |--------------------------------------------------------------------------
        */

        Route::get(
            'inventarios/{id}',
            [
                AlmoxarifadoInventarioController::class,
                'show',
            ]
        )->name(
            'inventarios.show'
        );

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD
        |--------------------------------------------------------------------------
        */

        Route::get(
            'dashboard',
            [
                DashboardController::class,
                'index',
            ]
        )->name(
            'dashboard'
        );

        /*
        |--------------------------------------------------------------------------
        | RELATÓRIO SALDO ATUAL
        |--------------------------------------------------------------------------
        */

        Route::get(
            'relatorios/saldo',
            [
                RelatorioSaldoController::class,
                'index',
            ]
        )->name(
            'relatorios.saldo'
        );

        Route::get(
            '/relatorios/saldo-tipo',
            [RelatorioSaldoTipoController::class, 'index']
        )->name('relatorios.saldo.tipo');

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO DE COMPRA - TELA PRINCIPAL
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacao-compra',
            [
                SolicitacaoCompraController::class,
                'index',
            ]
        )->name(
            'solicitacao-compra.index'
        );

        /*
        |--------------------------------------------------------------------------
        | GERAR SOLICITAÇÃO
        |--------------------------------------------------------------------------
        */

        Route::post(
            'solicitacao-compra/gerar',
            [
                SolicitacaoCompraController::class,
                'gerar',
            ]
        )->name(
            'solicitacao-compra.gerar'
        );

        /*
        |--------------------------------------------------------------------------
        | LISTA SOLICITAÇÕES GERADAS
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacao-compra/lista',
            [
                SolicitacaoCompraListaController::class,
                'index',
            ]
        )->name(
            'solicitacao-compra.lista'
        );

        /*
        |--------------------------------------------------------------------------
        | DETALHE SOLICITAÇÃO
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacao-compra/{id}',
            [
                SolicitacaoCompraListaController::class,
                'show',
            ]
        )
            ->where('id', '[0-9]+')
            ->name(
                'solicitacao-compra.show'
            );

        /*
        |--------------------------------------------------------------------------
        | APROVAÇÃO SOLICITAÇÃO COMPRA
        |--------------------------------------------------------------------------
        */

        Route::put(
            'solicitacao-compra/{id}/aprovar',
            [
                SolicitacaoCompraListaController::class,
                'aprovar',
            ]
        )
            ->where('id', '[0-9]+')
            ->name(
                'solicitacao-compra.aprovar'
            );

        Route::put(
            'solicitacao-compra/{id}/reprovar',
            [
                SolicitacaoCompraListaController::class,
                'reprovar',
            ]
        )
            ->where('id', '[0-9]+')
            ->name(
                'solicitacao-compra.reprovar'
            );

        Route::put(
            'almoxarifado/solicitacao-compra/{id}/compra',
            [
                SolicitacaoCompraListaController::class,
                'salvarCompra',
            ]
        )->name('almoxarifado.solicitacao-compra.salvarCompra');

        Route::get(
            'solicitacao-compra/{id}/excel',
            [
                SolicitacaoCompraListaController::class,
                'excel',
            ]
        )
            ->where('id', '[0-9]+')
            ->name('solicitacao-compra.excel');

    });

Route::prefix('pse')->name('pse.')->group(function () {

    Route::get(
        '/pesquisar-escolas',
        [PseController::class, 'pesquisarEscolas']
    )->name('pesquisar-escolas');

    Route::get('/', [PseController::class, 'index'])
        ->name('index');

    Route::get('/create', [PseController::class, 'create'])
        ->name('create');

    Route::post('/', [PseController::class, 'store'])
        ->name('store');

    /*
    |--------------------------------------------------------------------------
    | PACIENTE - EDIÇÃO EXCLUSIVA DO PSE
    |--------------------------------------------------------------------------
    */
    Route::get(
    '/paciente/pesquisar',
    [PsePacienteController::class, 'pesquisar']
    )->name('paciente.pesquisar');

    Route::get(
        '/paciente/{id}/edit',
        [PsePacienteController::class, 'edit']
    )->name('paciente.edit');

    Route::put(
        '/paciente/{id}',
        [PsePacienteController::class, 'update']
    )->name('paciente.update');
    Route::get(
        '/paciente/create',
        [PsePacienteController::class, 'create']
    )->name('paciente.create');

    Route::post(
        '/paciente',
        [PsePacienteController::class, 'store']
    )->name('paciente.store');


    /*
    |--------------------------------------------------------------------------
    | REGISTRO MENSAL PSE + MUTIRÃO
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/consolidado',
        [
            App\Http\Controllers\Pse\PseConsolidadoController::class,
            'index',
        ]
    )->name('consolidado');

    Route::get(
        '/consolidado/escola/{idescola}',
        [
            App\Http\Controllers\Pse\PseConsolidadoController::class,
            'escola',
        ]
    )->name('consolidado.escola');

    Route::post(
        '/consolidado/salvar',
        [
            App\Http\Controllers\Pse\PseConsolidadoController::class,
            'salvar',
        ]
    )->name('consolidado.salvar');

    /*
    |--------------------------------------------------------------------------
    | REGISTRO MENSAL MUTIRÃO APOIO
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/mutirao-apoio',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'index',
        ]
    )->name('mutirao_apoio.index');

    Route::post(
        '/mutirao-apoio',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'salvar',
        ]
    )->name('mutirao_apoio.salvar');

    Route::get(
        '/mutirao-apoio/{id}/editar',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'editar',
        ]
    )->name('mutirao_apoio.editar');

    Route::put(
        '/mutirao-apoio/{id}',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'atualizar',
        ]
    )->name('mutirao_apoio.atualizar');

    /*
    |--------------------------------------------------------------------------
    | AVALIAÇÕES PSE
    |--------------------------------------------------------------------------
    */

    Route::get('/{id}', [PseController::class, 'show'])
        ->name('show');

    Route::get('/{id}/edit', [PseController::class, 'edit'])
        ->name('edit');

    Route::put('/{id}', [PseController::class, 'update'])
        ->name('update');

    Route::delete('/{id}', [PseController::class, 'destroy'])
        ->name('destroy');

    /*
    |--------------------------------------------------------------------------
    | RELATÓRIOS PSE
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/relatorios/consolidado',
        [
            App\Http\Controllers\Pse\PseRelatorioController::class,
            'consolidado',
        ]
    )->name('relatorios.consolidado');

    Route::get(
        '/relatorios/consolidado/exportar',
        [
            App\Http\Controllers\Pse\PseRelatorioController::class,
            'exportar',
        ]
    )->name('relatorios.consolidado.exportar');

    /*
    |--------------------------------------------------------------------------
    | RELATÓRIO CONSOLIDADO MUTIRÃO APOIO
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/relatorios/mutirao-apoio',
        [
            App\Http\Controllers\Pse\PseRelatorioMutiraoApoioController::class,
            'index',
        ]
    )->name('relatorios.mutirao_apoio');

    Route::get(
        '/relatorios/mutirao-apoio/exportar',
        [
            App\Http\Controllers\Pse\PseRelatorioMutiraoApoioController::class,
            'exportar',
        ]
    )->name('relatorios.mutirao_apoio.exportar');

});

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PSE — Dashboard
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/pse/dashboard/unidade',
        [PseDashboardController::class, 'unidade']
    )->name('pse.dashboard.unidade');

    Route::get(
        '/pse/dashboard/consolidado',
        [PseDashboardController::class, 'consolidado']
    )->name('pse.dashboard.consolidado');

});

// transporte

Route::prefix('transportes')
    ->name('transportes.')
    ->middleware('auth')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | SOLICITAÇÃO E AGENDAMENTO DIRETO - ADMINISTRADOR
        |--------------------------------------------------------------------------
        */

        Route::get(
            'admin/solicitacoes/agendar',
            [
                \App\Http\Controllers\Transportes\AdminSolicitacaoController::class,
                'create',
            ]
        )->name('admin.solicitacoes.create');

        Route::post(
            'admin/solicitacoes/agendar',
            [
                \App\Http\Controllers\Transportes\AdminSolicitacaoController::class,
                'store',
            ]
        )->name('admin.solicitacoes.store');

        Route::patch(
            'veiculos/{id}/status',
            [
                VeiculoController::class,
                'toggleStatus',
            ]
        )->name('veiculos.status');

        /*
        |--------------------------------------------------------------------------
        | Controle de Solicitações
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacoes/aprovacoes',
            [
                SolicitacaoController::class,
                'aprovacoes',
            ]
        )->name('solicitacoes.aprovacoes');

        Route::post(
            'solicitacoes/{id}/aprovar',
            [
                SolicitacaoController::class,
                'aprovar',
            ]
        )->name('solicitacoes.aprovar');

        Route::post(
            'solicitacoes/{id}/confirmar',
            [
                SolicitacaoController::class,
                'confirmar',
            ]
        )->name('solicitacoes.confirmar');

        Route::post(
            'solicitacoes/{id}/reprovar',
            [
                SolicitacaoController::class,
                'reprovar',
            ]
        )->name('solicitacoes.reprovar');

        Route::get(
            'solicitacoes/transportes-dia',
            [
                SolicitacaoController::class,
                'transportesDia',
            ]
        )->name('solicitacoes.transportes.dia');

        Route::post(
            'solicitacoes/{id}/cancelar-agendamento',
            [
                AgendamentoController::class,
                'cancelarPeloSolicitante',
            ]
        )->name('solicitacoes.cancelar.agendamento');

        /*
        |--------------------------------------------------------------------------
        | Veículos
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'veiculos',
            VeiculoController::class
        );

        /*
        |--------------------------------------------------------------------------
        | Motoristas
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'motoristas',
            MotoristaController::class
        );

        /*
         |--------------------------------------------------------------------------
         | Vínculos Motorista / Veículo
         |--------------------------------------------------------------------------
        */

        Route::resource(
            'motoristas-veiculos',
            TransportesMotoristaVeiculoController::class
        )->names('motoristas_veiculos');

        /*
        |--------------------------------------------------------------------------
        | Solicitações
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacoes/anexos/{id}/visualizar',
            [SolicitacaoController::class, 'visualizarAnexo']
        )->name('solicitacoes.anexos.visualizar');

        Route::get(
            'solicitacoes/anexos/{id}/baixar',
            [SolicitacaoController::class, 'baixarAnexo']
        )->name('solicitacoes.anexos.baixar');

        Route::resource(
            'solicitacoes',
            SolicitacaoController::class
        );

        Route::put(
            'viagem-trechos/{id}/editar',
            [
                ViagemTrechoController::class,
                'atualizarRecursos',
            ]
        )->name('viagem_trechos.atualizar.recursos');

        Route::post(
            'solicitacoes/{id}/cancelar',
            [
                SolicitacaoController::class,
                'cancelar',
            ]
        )->name('solicitacoes.cancelar');

        /*
        |--------------------------------------------------------------------------
        | Agendamentos
        |--------------------------------------------------------------------------
        */

        Route::get(
            'agendamentos',
            [
                AgendamentoController::class,
                'index',
            ]
        )->name('agendamentos.index');

        Route::get(
            'agendamentos/create/{id}',
            [
                AgendamentoController::class,
                'create',
            ]
        )->name('agendamentos.create');

        Route::get(
            'agendamentos/verificar-disponibilidade',
            [
                AgendamentoController::class,
                'verificarDisponibilidade',
            ]
        )->name('agendamentos.verificar');

        Route::post(
            'agendamentos',
            [
                AgendamentoController::class,
                'store',
            ]
        )->name('agendamentos.store');

        Route::get(
            'agendamentos/{id}',
            [
                AgendamentoController::class,
                'show',
            ]
        )->name('agendamentos.show');

        Route::post(
            'agendamentos/{id}/cancelar',
            [
                AgendamentoController::class,
                'cancelar',
            ]
        )->name('agendamentos.cancelar');

        /*
        |--------------------------------------------------------------------------
        | Agenda Visual
        |--------------------------------------------------------------------------
        */

        Route::get(
            'agenda',
            [
                AgendaController::class,
                'index',
            ]
        )->name('agenda.index');

        Route::get(
            'agenda/eventos',
            [
                AgendaController::class,
                'eventos',
            ]
        )->name('agenda.eventos');

        /*
        |--------------------------------------------------------------------------
        | Ocupação da Frota
        |--------------------------------------------------------------------------
        */

        Route::get(
            'agenda/ocupacao',
            [
                AgendaController::class,
                'ocupacao',
            ]
        )->name('agenda.ocupacao');

        /*
        |--------------------------------------------------------------------------
        | Viagens
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens',
            [
                ViagemController::class,
                'index',
            ]
        )->name('viagens.index');

        Route::get(
            'viagens/create/{id}',
            [
                ViagemController::class,
                'create',
            ]
        )->name('viagens.create');

        Route::post(
            'viagens',
            [
                ViagemController::class,
                'store',
            ]
        )->name('viagens.store');

        /*
        |--------------------------------------------------------------------------
        | Detalhes da Viagem
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens/{id}',
            [
                ViagemController::class,
                'show',
            ]
        )->name('viagens.show');

        /*
        |--------------------------------------------------------------------------
        | Remover Solicitação da Viagem
        |--------------------------------------------------------------------------
        */

        Route::post(
            'viagens/{viagem}/remover-solicitacao/{solicitacao}',
            [
                ViagemController::class,
                'removerSolicitacao',
            ]
        )->name('viagens.remover.solicitacao');

        /*
        |--------------------------------------------------------------------------
        | Adicionar Solicitação em Viagem Existente
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens/{id}/adicionar-solicitacao',
            [
                ViagemController::class,
                'adicionarSolicitacao',
            ]
        )->name('viagens.adicionar');

        Route::post(
            'viagens/{id}/adicionar-solicitacao',
            [
                ViagemController::class,
                'adicionarSolicitacaoStore',
            ]
        )->name('viagens.adicionar.store');

        /*
        |--------------------------------------------------------------------------
        | Editar Trecho da Viagem
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagem-trechos/{id}/editar',
            [
                ViagemTrechoController::class,
                'editar',
            ]
        )->name('viagem_trechos.editar');

        /*
        |--------------------------------------------------------------------------
        | Relatórios
        |--------------------------------------------------------------------------
        */

        Route::get(
            'relatorios',
            [
                RelatorioController::class,
                'index',
            ]
        )->name('relatorios.index');

        Route::get(
            'relatorios/historico',
            [
                RelatorioController::class,
                'historico',
            ]
        )->name('relatorios.historico');

        Route::get(
            'relatorios/motoboy-remanejamento',
            [
                RelatorioController::class,
                'motoboyRemanejamento',
            ]
        )->name('relatorios.motoboy.remanejamento');

        /*
        |--------------------------------------------------------------------------
        | Configurações
        |--------------------------------------------------------------------------
        */

        Route::get(
            'configuracoes',
            [
                ConfiguracaoController::class,
                'index',
            ]
        )->name('configuracoes.index');

        Route::put(
            'configuracoes',
            [
                ConfiguracaoController::class,
                'update',
            ]
        )->name('configuracoes.update');

    });


    // =====================================================
/*
|--------------------------------------------------------------------------
| SUPER ADMIN
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:super-admin'])->prefix('super-admin')->group(function () {

    Route::resource('roles', RoleController::class);

    Route::prefix('admin')->name('admin.')->group(function () {
        Route::resource('permissions', PermissionController::class);
    });

    Route::resource('users', UserController::class);
});

Route::middleware('auth')->group(function () {

    Route::get('/senha-obrigatoria', [UserController::class, 'formSenhaObrigatoria'])
        ->name('senha.obrigatoria.form');

    Route::post('/senha-obrigatoria', [UserController::class, 'updateSenhaObrigatoria'])
        ->name('senha.obrigatoria.update');
});