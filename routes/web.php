<?php
use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataController;
use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataPacienteController;
use App\Http\Controllers\Protocolos\Prostata\ProtocoloProstataRegulacaoController;
use App\Http\Controllers\Protocolos\Tireoide\ProtocoloTireoideController;
use App\Http\Controllers\Protocolos\Tireoide\ProtocoloTireoidePacienteController;
use App\Http\Controllers\Protocolos\Tireoide\ProtocoloTireoideRegulacaoController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaTempoMedioController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaPacienteController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaRegulacaoController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaRelatorioController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaAssistenteSocialController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaInativosController;
use App\Http\Controllers\Protocolos\Mama\ProtocoloMamaRelatorioAssistenteSocialController;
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
use App\Http\Controllers\Protocolos\ProtocolosUsuarioController;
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
use App\Http\Controllers\AtividadesExternas\AtividadeExternaConfiguracaoController;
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
use App\Http\Controllers\Votacao\VotacaoNucleoUsuarioController;
use App\Http\Controllers\Votacao\VotacaoNucleoRelatorioController;
use App\Http\Controllers\BancoDente\BancoDenteController;
use App\Http\Controllers\Malote\Malotes\CadastroMaloteController;
use App\Http\Controllers\Malote\Malotes\CriarMaloteController;
use App\Http\Controllers\Malote\Malotes\MaloteEnvioController;
use App\Http\Controllers\Malote\Protocolos\LocalizarProtocoloController;
use App\Http\Controllers\Malote\Protocolos\ProtocoloEnvioController;
use App\Http\Controllers\Malote\Protocolos\FilaDestinosController;
use App\Http\Controllers\Malote\Protocolos\FinalizacaoSedeController;
use App\Http\Controllers\Malote\Protocolos\ProtocoloNaoConformidadeController;
use App\Http\Controllers\Malote\CtaSetorRecebimentoController;
use App\Http\Controllers\Malote\ConfiguracaoBloqueioNaoConformidadeController;
use App\Http\Controllers\Malote\CtaRecebimentoEmailController;
use App\Http\Controllers\Malote\CtaRetiradaProtocoloController;
use App\Http\Controllers\BancoDente\BancoDentePermissaoController;
use App\Http\Controllers\BancoDenteCentral\BancoDenteCentralController;

use App\Http\Controllers\Kanban\AnexoController;
use App\Http\Controllers\Kanban\CartaoController;
use App\Http\Controllers\Kanban\ChecklistController;
use App\Http\Controllers\Kanban\ColunaController;
use App\Http\Controllers\Kanban\ComentarioController;
use App\Http\Controllers\Kanban\EquipeController;
use App\Http\Controllers\Kanban\HistoricoController;
use App\Http\Controllers\Kanban\PermissaoKanbanController;
use App\Http\Controllers\Kanban\QuadroController;
use App\Http\Controllers\Kanban\QuadroUsuarioAcessoController;
use App\Http\Controllers\Kanban\ResponsavelCartaoController;

use App\Http\Controllers\Deslocamento\DeslocamentoController;
use App\Http\Controllers\Deslocamento\DeslocamentoAcessoController;

use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Events\TesteDashboardEvent;
use App\Http\Controllers\Escala\Configuracao40hController;
use App\Http\Controllers\Escala\ConfiguracaoEscalaController;
use App\Http\Controllers\Escala\Escala40hController;
use App\Http\Controllers\Escala\EscalaEquipeController;
use App\Http\Controllers\Escala\Evento40hController;
use App\Http\Controllers\Escala\EventoController;
use App\Http\Controllers\Escala\Feriado40hController;
use App\Http\Controllers\Escala\FolgaController;
use App\Http\Controllers\Escala\MeuCalendarioController;
use App\Http\Controllers\Escala\PlantaoAnalistasController;


/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();


// =====================================================
// DIAGNÓSTICO TEMPORÁRIO DE SESSÃO - REMOVER APÓS O TESTE
// Acesso somente com token definido no Render:
// SESSION_DIAGNOSTIC_TOKEN
// =====================================================
Route::get('/diagnostico-sessao/{token}', function (
    \Illuminate\Http\Request $request,
    string $token
) {
    $tokenConfigurado = (string) getenv('SESSION_DIAGNOSTIC_TOKEN');

    if ($tokenConfigurado === '' || ! hash_equals($tokenConfigurado, $token)) {
        abort(404);
    }

    $banco = [
        'conexao' => config('database.default'),
        'tabela_sessions_configurada' => config('session.table'),
        'tabela_sessions_existe' => false,
    ];

    try {
        $banco['tabela_sessions_existe'] = \Illuminate\Support\Facades\Schema::hasTable(
            config('session.table', 'sessions')
        );
    } catch (\Throwable $e) {
        $banco['erro'] = get_class($e) . ': ' . $e->getMessage();
    }

    return response()->json([
        'diagnostico' => 'sessao',
        'ambiente' => app()->environment(),
        'https_reconhecido' => $request->isSecure(),
        'forwarded_proto' => $request->header('x-forwarded-proto'),
        'session' => [
            'driver' => config('session.driver'),
            'cookie' => config('session.cookie'),
            'domain' => config('session.domain'),
            'secure' => config('session.secure'),
            'same_site' => config('session.same_site'),
            'lifetime' => config('session.lifetime'),
            'handler' => get_class($request->session()->getHandler()),
            'id_gerado' => $request->session()->getId() !== '',
            'id_hash' => substr(hash('sha256', $request->session()->getId()), 0, 12),
        ],
        'banco' => $banco,
    ])->header('Cache-Control', 'no-store, private');
});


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

Route::post('/unidade/trocar', [UserController::class, 'trocarUnidade'])
    ->middleware('auth')
    ->name('unidade.trocar');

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

    // Verificação de CPF no cadastro de paciente
    Route::get('/pacientes/verificar-cpf', [PacienteController::class, 'verificarCpf'])
        ->name('pacientes.verificarCpf');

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
        ->middleware('protocolos.acesso')
        ->group(function () {

            // ENFERMAGEM

            // Tela de pesquisa de pacientes já cadastrados no protocolo.
            // Mantém a tela protegida pelas mesmas permissões do acompanhamento.
            Route::get('/pesquisa', [
                ProtocoloProstataController::class,
                'pesquisa',
            ])->middleware('protocolos.permissao:prostata,pesquisa')
            ->name('pesquisa.index');

            // Busca de pacientes do Protocolo de Próstata.
            // Esta rota precisa ficar antes da rota com parâmetro
            // {acompanhamento} para evitar conflito de URL.
            Route::get('/buscar-paciente', [
                ProtocoloProstataPacienteController::class,
                'buscar',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('buscar-paciente');

            Route::get('/', [
                ProtocoloProstataController::class,
                'index',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('index');

            Route::get('/create', [
                ProtocoloProstataController::class,
                'create',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('create');

            Route::post('/', [
                ProtocoloProstataController::class,
                'store',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('store');

            // =====================================================
            // REAVALIAÇÃO
            // =====================================================
            Route::get('/reavaliacao', [
                ProtocoloProstataController::class,
                'reavaliacao',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('reavaliacao.index');

            Route::put('/reavaliacao/{acompanhamento}/retomar', [
                ProtocoloProstataController::class,
                'retomarReavaliacao',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('reavaliacao.retomar');

            // =====================================================
            // RELATÓRIO DE TEMPO MÉDIO
            // =====================================================
            Route::get('/relatorio-tempo-medio', [
                ProtocoloProstataController::class,
                'relatorioTempoMedio',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.tempo.medio');

            // =====================================================
            // RELATÓRIO DE ALTA
            // =====================================================
            Route::get('/relatorio-alta', [
                ProtocoloProstataController::class,
                'relatorioAlta',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.alta');

            Route::get('/relatorio-alta/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarRelatorioAltaExcel',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.alta.excel');

            Route::get('/relatorio-alta/{acompanhamento}', [
                ProtocoloProstataController::class,
                'visualizarRelatorioAlta',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.alta.visualizar');

            // =====================================================
            // RELATÓRIO DE PACIENTES INATIVOS
            // =====================================================
            Route::get('/relatorio-inativos', [
                ProtocoloProstataController::class,
                'relatorioInativos',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.inativos');

            Route::get('/relatorio-inativos/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarRelatorioInativosExcel',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.inativos.excel');

            Route::get('/relatorio-inativos/{acompanhamento}', [
                ProtocoloProstataController::class,
                'visualizarRelatorioInativo',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('relatorio.inativos.visualizar');

            Route::get('/acompanhamento/exportar-excel', [
                ProtocoloProstataController::class,
                'exportarAcompanhamentoExcel',
            ])->middleware('protocolos.permissao:prostata,relatorios')
            ->name('acompanhamento.excel');

            Route::get('/{acompanhamento}/acompanhar', [
                ProtocoloProstataController::class,
                'acompanhar',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('acompanhar');
            Route::post(
    '/{acompanhamento}/evolucao',
    [ProtocoloProstataController::class, 'registrarEvolucao']
)->middleware('protocolos.permissao:prostata,acompanhamento')
->name('evolucao');
Route::put('/{acompanhamento}/salvar', [ProtocoloProstataController::class, 'salvarAcompanhamento'])
    ->middleware('protocolos.permissao:prostata,acompanhamento')
    ->name('acompanhar.salvar');

            Route::put('/{acompanhamento}/status', [
                ProtocoloProstataController::class,
                'atualizarStatus',
            ])->middleware('protocolos.permissao:prostata,acompanhamento')
            ->name('status');

            // REGULAÇÃO
            Route::get('/regulacao', [
                ProtocoloProstataRegulacaoController::class,
                'index',
            ])->middleware('protocolos.permissao:prostata,regulacao')
            ->name('regulacao.index');

            Route::get('/regulacao/{acompanhamento}', [
                ProtocoloProstataRegulacaoController::class,
                'editar',
            ])->middleware('protocolos.permissao:prostata,regulacao')
            ->name('regulacao.editar');

            Route::post('/regulacao/{acompanhamento}/contato', [
                ProtocoloProstataRegulacaoController::class,
                'registrarContato',
            ])->middleware('protocolos.permissao:prostata,regulacao')
            ->name('regulacao.contato');

            Route::post('/regulacao/{acompanhamento}/biopsia', [
                ProtocoloProstataRegulacaoController::class,
                'agendarBiopsia',
            ])->middleware('protocolos.permissao:prostata,regulacao')
            ->name('regulacao.biopsia');

            Route::put('/regulacao/{acompanhamento}/biopsia/{biopsia}/retirada-guia', [
                ProtocoloProstataRegulacaoController::class,
                'atualizarRetiradaGuia',
            ])->middleware('protocolos.permissao:prostata,regulacao')
            ->name('regulacao.retirada-guia');

            
        });


    Route::prefix('protocolos/tireoide')
        ->name('protocolos.tireoide.')
        ->middleware('protocolos.acesso')
        ->group(function () {

            // ENFERMAGEM

            // Tela de pesquisa de pacientes já cadastrados no protocolo.
            // Mantém a tela protegida pelas mesmas permissões do acompanhamento.
            Route::get('/pesquisa', [
                ProtocoloTireoideController::class,
                'pesquisa',
            ])->middleware('protocolos.permissao:tireoide,pesquisa')
            ->name('pesquisa.index');

            // Busca de pacientes do Protocolo de Tireoide.
            // Esta rota precisa ficar antes da rota com parâmetro
            // {acompanhamento} para evitar conflito de URL.
            Route::get('/buscar-paciente', [
                ProtocoloTireoidePacienteController::class,
                'buscar',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('buscar-paciente');

            Route::get('/', [
                ProtocoloTireoideController::class,
                'index',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('index');

            Route::get('/create', [
                ProtocoloTireoideController::class,
                'create',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('create');

            Route::post('/', [
                ProtocoloTireoideController::class,
                'store',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('store');

            // =====================================================
            // REAVALIAÇÃO
            // =====================================================
            Route::get('/reavaliacao', [
                ProtocoloTireoideController::class,
                'reavaliacao',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('reavaliacao.index');

            Route::put('/reavaliacao/{acompanhamento}/retomar', [
                ProtocoloTireoideController::class,
                'retomarReavaliacao',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('reavaliacao.retomar');

            // =====================================================
            // RELATÓRIO DE TEMPO MÉDIO
            // =====================================================
            Route::get('/relatorio-tempo-medio', [
                ProtocoloTireoideController::class,
                'relatorioTempoMedio',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.tempo.medio');

            // =====================================================
            // RELATÓRIO DE ALTA
            // =====================================================
            Route::get('/relatorio-alta', [
                ProtocoloTireoideController::class,
                'relatorioAlta',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.alta');

            Route::get('/relatorio-alta/exportar-excel', [
                ProtocoloTireoideController::class,
                'exportarRelatorioAltaExcel',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.alta.excel');

            Route::get('/relatorio-alta/{acompanhamento}', [
                ProtocoloTireoideController::class,
                'visualizarRelatorioAlta',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.alta.visualizar');

            // =====================================================
            // RELATÓRIO DE PACIENTES INATIVOS
            // =====================================================
            Route::get('/relatorio-inativos', [
                ProtocoloTireoideController::class,
                'relatorioInativos',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.inativos');

            Route::get('/relatorio-inativos/exportar-excel', [
                ProtocoloTireoideController::class,
                'exportarRelatorioInativosExcel',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.inativos.excel');

            Route::get('/relatorio-inativos/{acompanhamento}', [
                ProtocoloTireoideController::class,
                'visualizarRelatorioInativo',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('relatorio.inativos.visualizar');

            Route::get('/acompanhamento/exportar-excel', [
                ProtocoloTireoideController::class,
                'exportarAcompanhamentoExcel',
            ])->middleware('protocolos.permissao:tireoide,relatorios')
            ->name('acompanhamento.excel');

            Route::get('/{acompanhamento}/acompanhar', [
                ProtocoloTireoideController::class,
                'acompanhar',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('acompanhar');
            Route::post(
    '/{acompanhamento}/evolucao',
    [ProtocoloTireoideController::class, 'registrarEvolucao']
)->middleware('protocolos.permissao:tireoide,acompanhamento')
->name('evolucao');
Route::put('/{acompanhamento}/salvar', [ProtocoloTireoideController::class, 'salvarAcompanhamento'])
    ->middleware('protocolos.permissao:tireoide,acompanhamento')
    ->name('acompanhar.salvar');

            Route::put('/{acompanhamento}/status', [
                ProtocoloTireoideController::class,
                'atualizarStatus',
            ])->middleware('protocolos.permissao:tireoide,acompanhamento')
            ->name('status');

            // REGULAÇÃO
            Route::get('/regulacao', [
                ProtocoloTireoideRegulacaoController::class,
                'index',
            ])->middleware('protocolos.permissao:tireoide,regulacao')
            ->name('regulacao.index');

            Route::get('/regulacao/{acompanhamento}', [
                ProtocoloTireoideRegulacaoController::class,
                'editar',
            ])->middleware('protocolos.permissao:tireoide,regulacao')
            ->name('regulacao.editar');

            Route::post('/regulacao/{acompanhamento}/contato', [
                ProtocoloTireoideRegulacaoController::class,
                'registrarContato',
            ])->middleware('protocolos.permissao:tireoide,regulacao')
            ->name('regulacao.contato');

            Route::post('/regulacao/{acompanhamento}/biopsia', [
                ProtocoloTireoideRegulacaoController::class,
                'agendarBiopsia',
            ])->middleware('protocolos.permissao:tireoide,regulacao')
            ->name('regulacao.biopsia');

            Route::put('/regulacao/{acompanhamento}/biopsia/{biopsia}/retirada-guia', [
                ProtocoloTireoideRegulacaoController::class,
                'atualizarRetiradaGuia',
            ])->middleware('protocolos.permissao:tireoide,regulacao')
            ->name('regulacao.retirada-guia');

            
        });


        // =====================================================
        // PROTOCOLO DE MAMA
        // =====================================================

        Route::prefix('protocolos/mama')
            ->name('protocolos.mama.')
            ->middleware('protocolos.acesso')
            ->group(function () {

                // =====================================================
                // REGULAÇÃO
                // =====================================================

                Route::get('/buscar-paciente', [
                    ProtocoloMamaPacienteController::class,
                    'buscar',
                ])
                    ->middleware('protocolos.permissao:mama,regulacao')
                    ->name('buscar-paciente');

                Route::get('/regulacao', [
                    ProtocoloMamaRegulacaoController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,regulacao')
                    ->name('regulacao.index');

                Route::post('/regulacao', [
                    ProtocoloMamaRegulacaoController::class,
                    'store',
                ])
                    ->middleware('protocolos.permissao:mama,regulacao')
                    ->name('regulacao.store');

                // =====================================================
                // ACOMPANHAMENTO
                // =====================================================

                Route::get('/acompanhamento', [
                    ProtocoloMamaController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.index');

                Route::get('/acompanhamento/exportar-excel', [
                    ProtocoloMamaController::class,
                    'exportarExcel',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.exportar.excel');

                // =====================================================
                // RELATÓRIO DE TEMPO MÉDIO
                // =====================================================

                Route::get('/relatorio-tempo-medio', [
                    ProtocoloMamaTempoMedioController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.tempo.medio');

                // =====================================================
                // RELATÓRIO DE ALTA
                // =====================================================

                Route::get('/relatorio-alta', [
                    ProtocoloMamaRelatorioController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.alta');

                Route::get('/relatorio-alta/exportar-excel', [
                    ProtocoloMamaRelatorioController::class,
                    'exportarAltasExcel',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.alta.excel');

                // =====================================================
                // RELATÓRIO DO SERVIÇO SOCIAL
                // =====================================================

                Route::get('/relatorio-assistente-social', [
                    ProtocoloMamaRelatorioAssistenteSocialController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.assistente-social');

                // =====================================================
                // RELATÓRIO DE INATIVOS
                // =====================================================

                Route::get('/relatorio-inativos', [
                    ProtocoloMamaInativosController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.inativos');

                Route::get('/relatorio-inativos/exportar-excel', [
                    ProtocoloMamaInativosController::class,
                    'exportarExcel',
                ])
                    ->middleware('protocolos.permissao:mama,relatorios')
                    ->name('relatorio.inativos.excel');

                Route::get('/acompanhamento/{acompanhamento}/acompanhar', [
                    ProtocoloMamaController::class,
                    'acompanhar',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.acompanhar');

                Route::put('/acompanhamento/{acompanhamento}/salvar', [
                    ProtocoloMamaController::class,
                    'salvarAcompanhamento',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.salvar');

                Route::put('/acompanhamento/{acompanhamento}/alta', [
                    ProtocoloMamaController::class,
                    'darAlta',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.alta');

                Route::put('/acompanhamento/{acompanhamento}/inativar', [
                    ProtocoloMamaController::class,
                    'inativar',
                ])
                    ->middleware('protocolos.permissao:mama,acompanhamento')
                    ->name('acompanhamento.inativar');

                // =====================================================
                // ASSISTENTE SOCIAL
                // =====================================================

                Route::get('/assistente-social', [
                    ProtocoloMamaAssistenteSocialController::class,
                    'index',
                ])
                    ->middleware('protocolos.permissao:mama,assistente-social')
                    ->name('assistente-social.index');

                Route::get('/assistente-social/{assistenteSocial}/atender', [
                    ProtocoloMamaAssistenteSocialController::class,
                    'atender',
                ])
                    ->middleware('protocolos.permissao:mama,assistente-social')
                    ->name('assistente-social.atender');

                Route::put('/assistente-social/{assistenteSocial}/salvar', [
                    ProtocoloMamaAssistenteSocialController::class,
                    'salvar',
                ])
                    ->middleware('protocolos.permissao:mama,assistente-social')
                    ->name('assistente-social.salvar');
            });

        /*
|--------------------------------------------------------------------------
| PERMISSÕES DOS PROTOCOLOS
|--------------------------------------------------------------------------
*/

Route::get(
    '/protocolos-usuarios',
    [ProtocolosUsuarioController::class, 'index']
)->name('protocolos-usuarios.index');

Route::get(
    '/protocolos-usuarios/create',
    [ProtocolosUsuarioController::class, 'create']
)->name('protocolos-usuarios.create');

Route::post(
    '/protocolos-usuarios',
    [ProtocolosUsuarioController::class, 'store']
)->name('protocolos-usuarios.store');

Route::post(
    '/protocolos-usuarios/status/{id}',
    [ProtocolosUsuarioController::class, 'status']
)->name('protocolos-usuarios.status');

Route::get(
    '/protocolos-usuarios/{id}/edit',
    [ProtocolosUsuarioController::class, 'edit']
)->name('protocolos-usuarios.edit');

Route::put(
    '/protocolos-usuarios/{id}',
    [ProtocolosUsuarioController::class, 'update']
)->name('protocolos-usuarios.update');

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


// =====================================================
// BANCO DE DENTES - PERMISSÕES DO RELATÓRIO
// =====================================================

Route::prefix('banco-dentes/permissao')
    ->name('banco-dentes.permissao.')
    ->middleware('can:gerenciar-usuarios')
    ->group(function () {

        Route::get('/', [
            BancoDentePermissaoController::class,
            'index',
        ])->name('index');

        Route::get('/create', [
            BancoDentePermissaoController::class,
            'create',
        ])->name('create');

        Route::post('/', [
            BancoDentePermissaoController::class,
            'store',
        ])->name('store');

        Route::post('/{permissao}/ativar', [
            BancoDentePermissaoController::class,
            'ativar',
        ])->name('ativar');

        Route::post('/{permissao}/desativar', [
            BancoDentePermissaoController::class,
            'desativar',
        ])->name('desativar');

        Route::delete('/{permissao}', [
            BancoDentePermissaoController::class,
            'destroy',
        ])->name('destroy');
    });


Route::get(
    'banco-dentes/relatorio/exportar-excel',
    [BancoDenteController::class, 'exportarRelatorioExcel']
)->name('banco-dentes.relatorios.excel');

Route::get(
    'banco-dentes/relatorio/exportar-excel-por-dente',
    [BancoDenteController::class, 'exportarRelatorioExcelPorDente']
)->name('banco-dentes.relatorios.excel.dentes');

Route::get(
    'banco-dentes/relatorio',
    [BancoDenteController::class, 'relatorio']
)->name('banco-dentes.relatorios.index');

Route::get(
    'banco-dentes/exportar-excel',
    [BancoDenteController::class, 'exportarExcelLista']
)->name('banco-dentes.exportar.excel');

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
)->middleware('protocolos.acesso')
  ->name('protocolos_painel.index');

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

        Route::get('/relatorios/master/excel', [
            AtividadeExternaMasterController::class,
            'exportarExcel',
        ])->name('master.excel');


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

            /*
             * Configurações dos prazos de Atividades Externas
             */
            Route::get('/configuracoes', [
                AtividadeExternaConfiguracaoController::class,
                'index',
            ])->name('configuracoes.index');

            Route::put('/configuracoes', [
                AtividadeExternaConfiguracaoController::class,
                'update',
            ])->name('configuracoes.update');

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


// =====================================================
// NÚCLEO DE VOTAÇÃO
// =====================================================

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PERMISSÕES DO NÚCLEO
    |--------------------------------------------------------------------------
    */

    Route::get(
        '/votacao-nucleo-usuarios',
        [
            VotacaoNucleoUsuarioController::class,
            'index',
        ]
    )
        ->name('votacao-nucleo-usuarios.index');


    Route::get(
        '/votacao-nucleo-usuarios/create',
        [
            VotacaoNucleoUsuarioController::class,
            'create',
        ]
    )
        ->name('votacao-nucleo-usuarios.create');


    Route::post(
        '/votacao-nucleo-usuarios',
        [
            VotacaoNucleoUsuarioController::class,
            'store',
        ]
    )
        ->name('votacao-nucleo-usuarios.store');


    Route::post(
        '/votacao-nucleo-usuarios/status/{id}',
        [
            VotacaoNucleoUsuarioController::class,
            'status',
        ]
    )
        ->name('votacao-nucleo-usuarios.status');

    /*
    |--------------------------------------------------------------------------
    | RELATÓRIO - NÚCLEO DE VOTAÇÃO
    |--------------------------------------------------------------------------
    |
    | As rotas do relatório utilizam o middleware próprio do Núcleo.
    | As rotas de administração das permissões acima permanecem
    | somente com autenticação.
    |
    */

    Route::prefix('votacao-nucleo')
        ->name('votacao.nucleo.')
        ->middleware('votacao.nucleo')
        ->group(function () {

            Route::get(
                '/relatorio',
                [
                    VotacaoNucleoRelatorioController::class,
                    'participacao',
                ]
            )
                ->name('relatorio');

            Route::get(
                '/eventos/{idunidade}',
                [
                    VotacaoNucleoRelatorioController::class,
                    'eventosPorUnidade',
                ]
            )
                ->name('eventos');

        });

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


/*
|--------------------------------------------------------------------------
| CADASTRO, CRIAÇÃO E ENVIO DE MALOTE
|--------------------------------------------------------------------------
| Mantém somente cadastro, criação e envio. As rotas do módulo Protocolos
| permanecem separadas e preservadas.
*/
Route::middleware(['auth'])->group(function () {

    // CENTRAL DO MALOTE
    // A Central pode ser visualizada por qualquer usuário autenticado.
    Route::get('/malote-central', function () {
        $acesso = \App\Models\Malote\MaloteUsuarioAcesso::query()
            ->where('usuario_id', auth()->id())
            ->first();

        return view('malote.central', [
            'temAcessoOperacional' => (bool) ($acesso?->ativo ?? false),
            // Os dois controles são gravados pelo MaloteAcessoController
            // na tabela malote_usuarios_acessos.
            'temAcessoAdministrativo' => (bool) ($acesso?->acesso_geral ?? false),
            'temAcessoTransporteFisico' => (bool) ($acesso?->acesso_transporte_fisico ?? false),
        ]);
    })->name('malote.central.index');

    Route::middleware(\App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':protocolos')->group(function () {
    // Cadastro independente de protocolos destinados a Malote.
    // O protocolo fica aguardando inclusão em malote, sem envio automático à CTA.
    Route::prefix('malotes/cadastro')
        ->name('malotes.cadastro.')
        ->controller(CadastroMaloteController::class)
        ->group(function () {
            Route::get('/', 'create')->name('create');
            Route::post('/', 'store')->name('store');
        });

    // CADASTRO DE SETORES E USUÁRIOS RESPONSÁVEIS DA CTA
    Route::prefix('malote/setores')
        ->name('malote-setores.')
        ->middleware(\App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':administrativo')
        ->controller(CtaSetorRecebimentoController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::get('/{id}/editar', 'edit')->whereNumber('id')->name('edit');
            Route::put('/{id}', 'update')->whereNumber('id')->name('update');
            Route::patch('/{id}', 'toggle')->whereNumber('id')->name('toggle');

            // PESQUISA DE PROFISSIONAIS PARA CONCESSÃO DE ACESSO GERAL CTA
            Route::get('/usuarios/buscar', 'buscarUsuariosAcessoGeral')
                ->name('usuarios.buscar');

            // CONCESSÃO E REVOGAÇÃO DE ACESSO GERAL CTA
            Route::post('/acesso-geral', 'concederAcessoGeral')
                ->name('acesso-geral.store');

            Route::delete('/acesso-geral/{id}', 'revogarAcessoGeral')
                ->whereNumber('id')
                ->name('acesso-geral.destroy');
        });

    // CADASTRO UNIFICADO DE CATEGORIAS E TIPOS DE ITENS DO MALOTE/PROTOCOLO
    // Mantém as duas tabelas existentes e exige o mesmo acesso administrativo CTA.
    Route::prefix('malote/categorias-tipos-itens')
        ->name('malote-itens-cadastro.')
        ->middleware(\App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':administrativo')
        ->controller(\App\Http\Controllers\Malote\CategoriasTiposItensController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');

            Route::post('/categorias', 'storeCategoria')->name('categorias.store');
            Route::put('/categorias/{id}', 'updateCategoria')->whereNumber('id')->name('categorias.update');
            Route::patch('/categorias/{id}/status', 'toggleCategoria')->whereNumber('id')->name('categorias.toggle');

            Route::post('/tipos', 'storeTipo')->name('tipos.store');
            Route::put('/tipos/{id}', 'updateTipo')->whereNumber('id')->name('tipos.update');
            Route::patch('/tipos/{id}/status', 'toggleTipo')->whereNumber('id')->name('tipos.toggle');
        });

    // CONFIGURAÇÃO GLOBAL DO BLOQUEIO POR NÃO CONFORMIDADE - EXCLUSIVO CTA/NÚCLEO
    Route::prefix('malote/setores/bloqueio-nao-conformidades')
        ->name('malote-setores.bloqueio-nao-conformidades.')
        ->middleware(\App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':administrativo')
        ->controller(ConfiguracaoBloqueioNaoConformidadeController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::put('/', 'update')->name('update');
        });

    // Tela principal: utiliza o controller que prepara os dados esperados
    // pela view protocolos.index (resumo, filtros, abas e protocolos).
    // Rota principal usada pelo controller e pelas telas do fluxo de Protocolos.
    Route::get('/malote-protocolos', [ProtocoloEnvioController::class, 'index'])
        ->name('malote-protocolos.index');

    // Gestão de Malotes utiliza controller próprio e a mesma view visual compartilhada.
    // O fluxo de Protocolos permanece isolado em /malote-protocolos.
    Route::get('/malote', [ProtocoloEnvioController::class, 'index'])
        ->name('malote.index');

    Route::prefix('malotes-envio')->name('malotes-envio.')->group(function () {
        Route::get('/', [MaloteEnvioController::class, 'index'])->name('index');
        Route::get('/criar', [CriarMaloteController::class, 'create'])->name('create');
        Route::post('/', [CriarMaloteController::class, 'store'])->name('store');
        Route::delete('/{id}/excluir', [CriarMaloteController::class, 'excluir'])->whereNumber('id')->name('excluir');
    });

    // RECEBIMENTO E NOTIFICAÇÃO POR E-MAIL - EXCLUSIVO CTA
    Route::prefix('malote/cta/recebimentos-email')->name('malote.cta.recebimentos-email.')->controller(CtaRecebimentoEmailController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/{id}/receber', 'receber')->whereNumber('id')->name('receber');
    });

    // FILA DE DESTINOS - CTA (ACESSO ADMINISTRATIVO)
    Route::middleware(
        \App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':administrativo'
    )->group(function () {
        Route::get('/malote/fila-destinos', [FilaDestinosController::class, 'index'])
            ->name('malote.fila-destinos.index');

        Route::post('/malote/fila-destinos/enviar', [FilaDestinosController::class, 'enviar'])
            ->name('malote.fila-destinos.enviar');

        Route::get('/malote/fila-destinos/sede', [FinalizacaoSedeController::class, 'index'])
            ->name('malote.fila-destinos.sede.index');

        Route::get('/malote/fila-destinos/sede/{id}/imprimir', [FinalizacaoSedeController::class, 'imprimir'])
            ->whereNumber('id')
            ->name('malote.fila-destinos.sede.imprimir');

        Route::post('/malote/fila-destinos/sede/finalizar', [FinalizacaoSedeController::class, 'finalizar'])
            ->name('malote.fila-destinos.sede.finalizar');
    });

    Route::get('/malote-protocolos/novo', [ProtocoloEnvioController::class, 'create'])
        ->name('malote-protocolos.create');

    Route::post('/malote-protocolos', [ProtocoloEnvioController::class, 'store'])
        ->name('malote-protocolos.store');

    // Não conformidades pertencentes exclusivamente ao fluxo de Protocolos.
    Route::get('/malote-protocolos/nao-conformidades/cta', [ProtocoloNaoConformidadeController::class, 'naoConformidades'])
        ->name('malote-protocolos.nao-conformidades.cta.index');

    Route::get('/malote-protocolos/{id}/nao-conformidade-cta', [ProtocoloNaoConformidadeController::class, 'visualizarNaoConformidadeCta'])
        ->whereNumber('id')
        ->name('malote-protocolos.nao-conformidades.cta.visualizar');

    Route::post('/malote-protocolos/nao-conformidades/{naoConformidadeId}/validar-cta', [ProtocoloNaoConformidadeController::class, 'validarRespostaCta'])
        ->whereNumber('naoConformidadeId')
        ->name('malote-protocolos.nao-conformidades.cta.validar');

    Route::post('/malote-protocolos/{id}/nao-conformidades/{naoConformidadeId}/responder', [ProtocoloNaoConformidadeController::class, 'responderNaoConformidade'])
        ->whereNumber(['id', 'naoConformidadeId'])
        ->name('malote-protocolos.nao-conformidades.responder');

    Route::post('/malote-protocolos/{id}/nao-conformidades/{naoConformidadeId}/validar-exclusao-cta', [ProtocoloNaoConformidadeController::class, 'validarExclusaoCta'])
        ->whereNumber(['id', 'naoConformidadeId'])
        ->name('malote-protocolos.nao-conformidades.validar-exclusao-cta');

    Route::post('/malote-protocolos/{id}/nao-conformidades/{naoConformidadeId}/validar-destino', [ProtocoloNaoConformidadeController::class, 'validarRespostaDestino'])
        ->whereNumber(['id', 'naoConformidadeId'])
        ->name('malote-protocolos.nao-conformidades.validar-destino');

    // Visualização exclusiva dos protocolos de Malote em encaminhamento pela CTA.
    Route::get('/malote-protocolos/{id}/encaminhamento', [ProtocoloEnvioController::class, 'visualizarEncaminhamento'])
        ->whereNumber('id')
        ->name('malote-protocolos.encaminhamentos.visualizar');

    Route::post('/malote-protocolos/{id}/encaminhamento/conferir', [ProtocoloEnvioController::class, 'conferirEncaminhamentoCta'])
        ->whereNumber('id')
        ->name('malote-protocolos.encaminhamentos.conferir');

    Route::post('/malote-protocolos/{id}/encaminhamento/aceitar', [ProtocoloEnvioController::class, 'aceitarEncaminhamentoCta'])
        ->whereNumber('id')
        ->name('malote-protocolos.encaminhamentos.aceitar'); 

    // Visualização e conferência dos protocolos comuns.
    // Consulta independente da trajetória completa do protocolo.
    Route::get('/malote-protocolos/localizar', [LocalizarProtocoloController::class, 'index'])
        ->name('malote-protocolos.localizar');

    Route::get('/malote-protocolos/{id}', [ProtocoloEnvioController::class, 'visualizar'])
        ->whereNumber('id')
        ->name('malote-protocolos.visualizar');

    // Confirmação do recebimento após a conferência.
    Route::post('/malote-protocolos/{id}/receber', [ProtocoloEnvioController::class, 'receber'])
        ->whereNumber('id')
        ->name('malote-protocolos.receber');


    // RETIRADA FÍSICA DE PROTOCOLOS - EXCLUSIVO CTA
    // Registro independente do recebimento e da conferência eletrônica.
    Route::prefix('malote/cta/retirada-protocolo')
        ->name('malote.cta.retirada-protocolo.')
        ->controller(CtaRetiradaProtocoloController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/buscar', 'buscar')->name('buscar');
            Route::post('/registrar', 'registrar')->name('registrar');
        });

    });


    // Administração independente dos acessos administrativos do Malote.
    Route::prefix('malote/controle-acesso')
        ->name('malote-controle-acesso.')
        ->middleware(\App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':administrativo')
        ->controller(\App\Http\Controllers\Malote\MaloteControleAcessoController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::patch('/{id}/administrativo', 'toggleAdministrativo')
                ->whereNumber('id')
                ->name('toggle-administrativo');
            Route::patch('/{id}/transporte-fisico', 'toggleTransporteFisico')
                ->whereNumber('id')
                ->name('toggle-transporte-fisico');
        });

    // Administração dos acessos ao Malote e ao Transporte Físico.
    Route::prefix('malote-acessos')
        ->name('malote-acessos.')
        ->middleware('role:super-admin')
        ->controller(\App\Http\Controllers\Malote\MaloteAcessoController::class)
        ->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/novo', 'create')->name('create');
            Route::post('/', 'store')->name('store');
            Route::patch('/{id}', 'toggle')->whereNumber('id')->name('toggle');
            Route::patch('/{id}/acesso-geral', 'toggleAcessoGeral')->whereNumber('id')->name('acesso-geral');
            Route::patch('/{id}/transporte-fisico', 'toggleAcessoTransporteFisico')->whereNumber('id')->name('transporte-fisico');
        });


});

/*
|--------------------------------------------------------------------------
| TRANSPORTE FÍSICO DE PROTOCOLOS - MÓDULO INDEPENDENTE
|--------------------------------------------------------------------------
| Rotas independentes do fluxo eletrônico de Protocolos e Malotes.
| Inseridas fora dos grupos existentes.
*/
Route::middleware(['auth', \App\Http\Middleware\MaloteModuloAcessoMiddleware::class . ':transporte'])
    ->prefix('malote/transporte-fisico')
    ->name('malote.transporte-fisico.')
    ->controller(\App\Http\Controllers\Malote\TransporteFisicoController::class)
    ->group(function () {
        // Área do motorista
        Route::get('/motorista', 'motoristaIndex')->name('motorista');
        Route::post('/motorista/buscar', 'buscarMotorista')->name('motorista.buscar');
        Route::post('/motorista/retirar', 'retirar')->name('motorista.retirar');
        Route::post('/motorista/{id}/devolver', 'devolver')
            ->whereNumber('id')
            ->name('motorista.devolver');

        // Confirmação física pela unidade de destino
        Route::get('/recebimento', 'recebimentoIndex')->name('recebimento');
        Route::post('/recebimento/buscar', 'buscarRecebimento')->name('recebimento.buscar');
        Route::post('/recebimento/confirmar', 'confirmarRecebimento')
            ->name('recebimento.confirmar');

        // Consulta de movimentações
        Route::get('/consulta', 'consulta')->name('consulta');
    });

/*
|--------------------------------------------------------------------------
| SIS20 - MÓDULO ESCALA (12x36, 40 HORAS E PLANTÃO DOS ANALISTAS)
|--------------------------------------------------------------------------
| Rotas adicionadas sem substituir ou reorganizar os grupos existentes.
| Mantidas protegidas por auth, como os demais módulos internos do SIS20.
*/
Route::middleware(['auth'])->group(function () {

    // ESCALA 12x36
    Route::prefix('ti/escala-12x36')
        ->name('escala12x36.')
        ->group(function () {
            Route::get('/', [EscalaEquipeController::class, 'index'])->name('index');
            Route::get('/meu-calendario/{vinculo?}', [MeuCalendarioController::class, 'index'])->name('meu-calendario');

            Route::post('/folgas', [FolgaController::class, 'store'])->name('folgas.store');
            Route::delete('/folgas', [FolgaController::class, 'destroy'])->name('folgas.destroy');

            Route::post('/eventos', [EventoController::class, 'store'])->name('eventos.store');
            Route::put('/eventos/{evento}', [EventoController::class, 'update'])->whereNumber('evento')->name('eventos.update');
            Route::delete('/eventos/{evento}', [EventoController::class, 'destroy'])->whereNumber('evento')->name('eventos.destroy');

            Route::get('/configuracoes', [ConfiguracaoEscalaController::class, 'index'])->name('configuracoes.index');
            Route::post('/configuracoes/turnos/{turno}', [ConfiguracaoEscalaController::class, 'salvarTurno'])->name('configuracoes.turno.salvar');
            Route::post('/configuracoes/colaboradores', [ConfiguracaoEscalaController::class, 'salvarColaborador'])->name('configuracoes.colaborador.salvar');
            Route::post('/configuracoes/colaboradores/{vinculo}/desativar', [ConfiguracaoEscalaController::class, 'desativarColaborador'])->name('configuracoes.colaborador.desativar');
        });

    // ESCALA 40 HORAS
    Route::prefix('ti/escala-40h')
        ->name('escala40h.')
        ->group(function () {
            Route::get('/', [Escala40hController::class, 'index'])->name('index');
            Route::get('/configuracoes', [Configuracao40hController::class, 'index'])->name('configuracoes');

            Route::post('/colaboradores', [Configuracao40hController::class, 'store'])->name('colaboradores.store');
            Route::put('/colaboradores/{vinculo}', [Configuracao40hController::class, 'update'])->name('colaboradores.update');
            Route::delete('/colaboradores/{vinculo}', [Configuracao40hController::class, 'destroy'])->name('colaboradores.destroy');

            Route::post('/eventos', [Evento40hController::class, 'store'])->name('eventos.store');
            Route::put('/eventos/{evento}', [Evento40hController::class, 'update'])->whereNumber('evento')->name('eventos.update');
            Route::delete('/eventos/{evento}', [Evento40hController::class, 'destroy'])->name('eventos.destroy');

            Route::post('/feriados', [Feriado40hController::class, 'store'])->name('feriados.store');
            Route::delete('/feriados/{feriado}', [Feriado40hController::class, 'destroy'])->name('feriados.destroy');
        });

    // PLANTÃO DOS ANALISTAS
    Route::get('/ti/plantao-analistas', [PlantaoAnalistasController::class, 'index'])
        ->name('plantao-analistas.index');
});

/*
|--------------------------------------------------------------------------
| SIS20 - Administração de Acesso às Escalas
|--------------------------------------------------------------------------
| Restrito ao super-admin do SIS20. Não altera as rotas de outros módulos.
*/
Route::middleware(['auth', 'role:super-admin'])
    ->prefix('acesso/escalas')
    ->name('acesso.escalas.')
    ->controller(\App\Http\Controllers\Escala\EscalaAcessoController::class)
    ->group(function () {
        Route::get('/', 'escalasIndex')->name('index');
        Route::put('/{usuario}', 'escalasUpdate')->whereNumber('usuario')->name('update');
        Route::post('/lote', 'escalasLote')->name('lote');
    });

/* Compatibilidade com o endereço antigo que já foi utilizado no card. */
Route::get('/ti/escala-permissoes', function () {
    return redirect()->route('acesso.escalas.index');
})->middleware(['auth', 'role:super-admin'])->name('ti.escala-permissoes');

/*
|--------------------------------------------------------------------------
| SIS20 - MÓDULO DESLOCAMENTO
|--------------------------------------------------------------------------
| Cada profissional gerencia somente os próprios registros.
*/
Route::middleware(['auth', 'can:deslocamentos'])
    ->prefix('deslocamentos')
    ->name('deslocamentos.')
    ->controller(DeslocamentoController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('/relatorios', 'relatorio')->name('relatorios');
        Route::get('/relatorios/exportar', 'exportarRelatorio')->name('relatorios.exportar');

        // Busca de unidades para o autocomplete (deve ficar antes das rotas com ID).
        Route::get('/buscar-unidades', 'buscarUnidades')->name('buscar-unidades');

        Route::post('/', 'store')->name('store');
        Route::get('/{id}/editar', 'edit')->whereNumber('id')->name('edit');
        Route::put('/{id}', 'update')->whereNumber('id')->name('update');
        Route::delete('/{id}', 'destroy')->whereNumber('id')->name('destroy');
    });

// Administração do acesso ao módulo: somente super-admin.
Route::middleware(['auth', 'role:super-admin'])
    ->prefix('deslocamentos/acessos')
    ->name('deslocamentos.acessos.')
    ->controller(DeslocamentoAcessoController::class)
    ->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/{usuario}', 'atualizar')->whereNumber('usuario')->name('atualizar');
    });

/*
|--------------------------------------------------------------------------
| SIS20 - MÓDULO KANBAN INSTITUCIONAL
|--------------------------------------------------------------------------
| Rotas isoladas sob /kanban. Todas exigem autenticação.
| As permissões específicas são verificadas pelos controllers e serviços.
*/
Route::middleware(['auth'])
    ->prefix('kanban')
    ->name('kanban.')
    ->group(function () {

        // Entrada principal do Kanban: página inicial com os cards do módulo.
        Route::get('/', function () {
            return view('kanban.index');
        })->name('index');

        // EQUIPES
        Route::resource('equipes', EquipeController::class);

        Route::post('/equipes/{equipe}/usuarios', [EquipeController::class, 'adicionarUsuario'])
            ->whereNumber('equipe')
            ->name('equipes.usuarios.adicionar');
        Route::patch('/equipes/{equipe}/usuarios/{usuario}/status', [EquipeController::class, 'alterarStatusUsuario'])
            ->whereNumber(['equipe', 'usuario'])
            ->name('equipes.usuarios.status');
        Route::delete('/equipes/{equipe}/usuarios/{usuario}', [EquipeController::class, 'removerUsuario'])
            ->whereNumber(['equipe', 'usuario'])
            ->name('equipes.usuarios.remover');

        // QUADROS DESATIVADOS: rotas específicas antes do resource.
        Route::get('quadros/desativados', [QuadroController::class, 'desativados'])
            ->name('quadros.desativados');
        Route::patch('quadros/{quadro}/reativar', [QuadroController::class, 'reativar'])
            ->whereNumber('quadro')
            ->name('quadros.reativar');

        // QUADROS DESATIVADOS: rotas específicas antes do resource.
        Route::get('quadros/desativados', [QuadroController::class, 'desativados'])
            ->name('quadros.desativados');
        Route::patch('quadros/{quadro}/reativar', [QuadroController::class, 'reativar'])
            ->whereNumber('quadro')
            ->name('quadros.reativar');

        // QUADROS
        Route::resource('quadros', QuadroController::class);

        // ACESSOS INDIVIDUAIS DOS QUADROS
        Route::get('quadros/{quadro}/acessos', [QuadroUsuarioAcessoController::class, 'index'])
            ->whereNumber('quadro')
            ->name('quadros.acessos.index');
        Route::post('quadros/{quadro}/acessos', [QuadroUsuarioAcessoController::class, 'store'])
            ->whereNumber('quadro')
            ->name('quadros.acessos.store');
        Route::put('quadros/{quadro}/acessos/{acesso}', [QuadroUsuarioAcessoController::class, 'update'])
            ->whereNumber(['quadro', 'acesso'])
            ->name('quadros.acessos.update');
        Route::delete('quadros/{quadro}/acessos/{acesso}', [QuadroUsuarioAcessoController::class, 'destroy'])
            ->whereNumber(['quadro', 'acesso'])
            ->name('quadros.acessos.destroy');

        // COLUNAS
        Route::post('/quadros/{quadro}/colunas', [ColunaController::class, 'store'])
            ->whereNumber('quadro')
            ->name('colunas.store');
        Route::patch('/colunas/{coluna}', [ColunaController::class, 'update'])
            ->whereNumber('coluna')
            ->name('colunas.update');
        Route::delete('/colunas/{coluna}', [ColunaController::class, 'destroy'])
            ->whereNumber('coluna')
            ->name('colunas.destroy');
        Route::post('/quadros/{quadro}/colunas/reordenar', [ColunaController::class, 'reordenar'])
            ->whereNumber('quadro')
            ->name('colunas.reordenar');

        // CARTÕES
        Route::post('/quadros/{quadro}/cartoes', [CartaoController::class, 'store'])
            ->whereNumber('quadro')
            ->name('cartoes.store');
        Route::get('/cartoes/{cartao}', [CartaoController::class, 'show'])
            ->whereNumber('cartao')
            ->name('cartoes.show');
        Route::post('/cartoes/{cartao}/clonar', [CartaoController::class, 'clonar'])
            ->whereNumber('cartao')
            ->name('cartoes.clonar');
        Route::patch('/cartoes/{cartao}', [CartaoController::class, 'update'])
            ->whereNumber('cartao')
            ->name('cartoes.update');
        Route::post('/cartoes/{cartao}/mover', [CartaoController::class, 'mover'])
            ->whereNumber('cartao')
            ->name('cartoes.mover');
        Route::post('/colunas/{coluna}/cartoes/reordenar', [CartaoController::class, 'reordenar'])
            ->whereNumber('coluna')
            ->name('cartoes.reordenar');
        Route::delete('/cartoes/{cartao}', [CartaoController::class, 'destroy'])
            ->whereNumber('cartao')
            ->name('cartoes.destroy');

        // RESPONSÁVEIS DOS CARTÕES
        Route::put('/cartoes/{cartao}/responsaveis', [ResponsavelCartaoController::class, 'sincronizar'])
            ->whereNumber('cartao')
            ->name('cartoes.responsaveis.sincronizar');
        Route::post('/cartoes/{cartao}/responsaveis', [ResponsavelCartaoController::class, 'adicionar'])
            ->whereNumber('cartao')
            ->name('cartoes.responsaveis.adicionar');
        Route::delete('/cartoes/{cartao}/responsaveis/{usuario}', [ResponsavelCartaoController::class, 'remover'])
            ->whereNumber(['cartao', 'usuario'])
            ->name('cartoes.responsaveis.remover');

        // COMENTÁRIOS
        Route::post('/cartoes/{cartao}/comentarios', [ComentarioController::class, 'store'])
            ->whereNumber('cartao')
            ->name('comentarios.store');
        Route::patch('/comentarios/{comentario}', [ComentarioController::class, 'update'])
            ->whereNumber('comentario')
            ->name('comentarios.update');
        Route::delete('/comentarios/{comentario}', [ComentarioController::class, 'destroy'])
            ->whereNumber('comentario')
            ->name('comentarios.destroy');

        // CHECKLISTS E ITENS
        Route::post('/cartoes/{cartao}/checklists', [ChecklistController::class, 'store'])
            ->whereNumber('cartao')
            ->name('checklists.store');
        Route::delete('/checklists/{checklist}', [ChecklistController::class, 'destroy'])
            ->whereNumber('checklist')
            ->name('checklists.destroy');
        Route::post('/checklists/{checklist}/itens', [ChecklistController::class, 'adicionarItem'])
            ->whereNumber('checklist')
            ->name('checklists.itens.store');
        Route::patch('/checklist-itens/{item}', [ChecklistController::class, 'atualizarItem'])
            ->whereNumber('item')
            ->name('checklists.itens.update');
        Route::delete('/checklist-itens/{item}', [ChecklistController::class, 'removerItem'])
            ->whereNumber('item')
            ->name('checklists.itens.destroy');
        Route::post('/checklists/{checklist}/itens/reordenar', [ChecklistController::class, 'reordenarItens'])
            ->whereNumber('checklist')
            ->name('checklists.itens.reordenar');

        // ANEXOS
        Route::post('/cartoes/{cartao}/anexos', [AnexoController::class, 'store'])
            ->whereNumber('cartao')
            ->name('anexos.store');
        Route::get('/anexos/{anexo}/download', [AnexoController::class, 'download'])
            ->whereNumber('anexo')
            ->name('anexos.download');
        Route::delete('/anexos/{anexo}', [AnexoController::class, 'destroy'])
            ->whereNumber('anexo')
            ->name('anexos.destroy');

        // HISTÓRICO
        Route::get('/cartoes/{cartao}/historico', [HistoricoController::class, 'index'])
            ->whereNumber('cartao')
            ->name('cartoes.historico');

        // ADMINISTRAÇÃO DE PERMISSÕES DO KANBAN
        // Usa a mesma permissão administrativa da tela /acesso do SIS20.
        // Não exige acesso operacional prévio ao módulo Kanban.
        Route::prefix('permissoes')
            ->name('permissoes.')
            ->middleware('can:gerenciar-usuarios') 
            ->group(function () {
                Route::get('/', [PermissaoKanbanController::class, 'index'])->name('index');
                Route::get('/{usuario}/editar', [PermissaoKanbanController::class, 'edit'])
                    ->whereNumber('usuario')
                    ->name('edit');
                Route::put('/{usuario}', [PermissaoKanbanController::class, 'update'])
                    ->whereNumber('usuario')
                    ->name('update');
            });
    });

  