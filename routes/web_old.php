<?php



use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\RoleController;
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
use App\Http\Controllers\Almoxarifado\SolicitacaoCompraController;
use App\Http\Controllers\Almoxarifado\SolicitacaoCompraListaController;
use App\Http\Controllers\Almoxarifado\RelatorioSaldoTipoController; 


use App\Http\Controllers\acesso\AcessoController;
use App\Http\Controllers\TI\TIController;
use App\Http\Controllers\Cadastros\CadastrosController;
use App\Http\Controllers\VotacaoComissao\VotacaoComissaoController;
use App\Http\Controllers\VotacaoCentral\VotacaoCentralController;
use App\Http\Controllers\TransportesCentral\TransportesCentralController;
use App\Http\Controllers\TransportesAdminCentral\TransportesAdminCentralController;
use App\Http\Controllers\Pse\PseCentralController;
use App\Http\Controllers\PainelChamador\PainelCentralController;


use App\Http\Controllers\ColaboradoresController;
use App\Http\Controllers\Equipamento\EquipamentoAtendimentoController;
use App\Http\Controllers\Equipamento\EquipamentoCategoriaController;
use App\Http\Controllers\Equipamento\EquipamentoController;
use App\Http\Controllers\Equipamento\EquipamentoEmpresaController;
use App\Http\Controllers\Equipamento\EquipamentoPermissaoController;
use App\Http\Controllers\Equipamento\Relatorios\EquipamentoRelatorioController;
use App\Http\Controllers\EscolaController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PacienteController;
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
use App\Http\Controllers\TipoArcadaController;
use App\Http\Controllers\UnidadeController;
use App\Http\Controllers\Votacao\VotacaoCandidatoController;
use App\Http\Controllers\Votacao\VotacaoComprovanteController;
use App\Http\Controllers\Votacao\VotacaoEventoController;
use App\Http\Controllers\Votacao\VotacaoRelatorioController;
use App\Http\Controllers\Votacao\VotacaoVotoController;
use App\Http\Controllers\Votacao\VotacaoResultadoController;
use App\Http\Controllers\Votacao\VotacaoComissaoUsuarioController;



use App\Http\Controllers\Pse\PseController;
use App\Http\Controllers\Pse\PseRelatorioController;
use App\Http\Controllers\UnificacaoPacientesController;
use App\Http\Controllers\Transportes\VeiculoController;
use App\Http\Controllers\Transportes\MotoristaController;
use App\Http\Controllers\Transportes\SolicitacaoController;
use App\Http\Controllers\Transportes\AgendamentoController;
use App\Http\Controllers\Transportes\RelatorioController;
use App\Http\Controllers\Transportes\AgendaController;
use App\Http\Controllers\Transportes\ViagemController;
use App\Http\Controllers\Transportes\ViagemTrechoController;

use App\Http\Controllers\Transportes\ConfiguracaoController;
 use App\Http\Controllers\Admin\UnidadeDashboardController;
 use App\Http\Controllers\Pse\PseDashboardController;

 use App\Http\Controllers\TransportesAdminCentral\TransportesUsuarioController;



use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;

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

    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // UNIDADES / PACIENTES
    Route::resource('unidades', UnidadeController::class);
    
    Route::get('/pacientes/pesquisar', [PacienteController::class, 'pesquisar'])
    ->name('pacientes.pesquisar');
    Route::get('/pacientes/{id}/json', [PacienteController::class, 'buscarJson'])
    ->name('pacientes.json');
    Route::resource('pacientes', PacienteController::class);
    Route::get(
    '/pacientes/unificacoes',
    [UnificacaoPacientesController::class, 'index']
)->name('pacientes.unificacoes.index');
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

    Route::get('/chamar/{id}', [PainelFilaAtendimentoController::class, 'chamar'])->name('chamar');
    Route::get('/fila/lista', [PainelFilaAtendimentoController::class, 'listaFila'])->name('fila.lista');
    Route::get('/finalizar/{id}', [PainelFilaAtendimentoController::class, 'finalizar'])->name('finalizar');
    Route::get('/evasao/{id}', [PainelFilaAtendimentoController::class, 'evasao'])->name('evasao');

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

            });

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
    // ADMIN - EVENTOS
    // =====================================================

//     Route::resource(
//         'votacao-eventos',
//         VotacaoEventoController::class
//     );

//     // =====================================================
//     // ADMIN - CANDIDATOS
//     // =====================================================

//     Route::resource(
//         'votacao-candidatos',
//         VotacaoCandidatoController::class
//     );

//     // =====================================================
//     // ALTERAR STATUS EVENTO
//     // =====================================================

//     Route::patch(
//         'votacao-eventos/{votacaoEvento}/status',
//         [
//             VotacaoEventoController::class,
//             'alterarStatus',
//         ]
//     )
//         ->name('votacao-eventos.status');

//     // =====================================================
//     // VOTAÇÃO
//     // =====================================================

//     Route::prefix('votacao')
//         ->name('votacao.')
//         ->middleware('auth')
//         ->group(function () {

//             /*
//             |--------------------------------------------------------------------------
//             | COMPROVANTES DO USUÁRIO LOGADO
//             |--------------------------------------------------------------------------
//             */

//             Route::get('/meus-comprovantes', [
//                 VotacaoComprovanteController::class,
//                 'meusComprovantes',
//             ])
//                 ->name('meus-comprovantes');

//             Route::get('/comprovante/{id}', [
//                 VotacaoComprovanteController::class,
//                 'show',
//             ])
//                 ->name('comprovante')
//                 ->where('id', '[0-9]+');

//             Route::get('/comprovante/{id}/pdf', [
//                 VotacaoComprovanteController::class,
//                 'pdf',
//             ])
//                 ->name('comprovante.pdf')
//                 ->where('id', '[0-9]+');

//             Route::get(
//                 '/relatorios/participacao',
//                 [VotacaoRelatorioController::class, 'participacao']
//             )
//                 ->middleware(['auth'])
//                 ->name('relatorio.participacao');

//             /*
//             |--------------------------------------------------------------------------
//             | LISTA DE EVENTOS DISPONÍVEIS
//             |--------------------------------------------------------------------------
//             */

//             Route::get('/', [
//                 VotacaoVotoController::class,
//                 'index',
//             ])
//                 ->name('index');

//             /*
//             |--------------------------------------------------------------------------
//             | ABRIR VOTAÇÃO
//             |--------------------------------------------------------------------------
//             */

//             Route::get('/{id}', [
//                 VotacaoVotoController::class,
//                 'show',
//             ])
//                 ->name('show')
//                 ->where('id', '[0-9]+')
//                 ->middleware('votacao.elegivel');

//             /*
//             |--------------------------------------------------------------------------
//             | REGISTRAR VOTO
//             |--------------------------------------------------------------------------
//             */

//             Route::post('/votar', [
//                 VotacaoVotoController::class,
//                 'store',
//             ])
//                 ->name('store')
//                 ->middleware('votacao.elegivel');

//         });

//     // =====================================================
//     // FOTOS DOS CANDIDATOS
//     // =====================================================

//     Route::get(
//         'votacao-candidatos/{candidato}/foto',
//         [
//             VotacaoCandidatoController::class,
//             'editFoto',
//         ]
//     )
//         ->name('candidatos.foto');

//     Route::post(
//         'votacao-candidatos/{candidato}/foto',
//         [
//             VotacaoCandidatoController::class,
//             'updateFoto',
//         ]
//     )
//         ->name('candidatosfoto.update');

//     // =====================================================
//     // APURAÇÃO
//     // =====================================================

//     Route::get(
//         'voto/apuracao/{evento}',
//         [
//             VotacaoVotoController::class,
//             'apuracao',
//         ]
//     )
//         ->name('apuracao');

//     Route::get(
//         'resultado/{evento}',
//         [
//             VotacaoVotoController::class,
//             'apuracao',
//         ]
//     )
//         ->name('resultado.apuracao');

//     Route::get('/teste-email', function () {

//         Mail::raw('Este é um teste de envio de e-mail.', function ($message) {

//             $message->to('wclarodossantos@gmail.com')
//                 ->subject('Teste de E-mail');

//         });

//         return 'E-mail enviado!';
//     });
//     Route::get('/votacao/resultados/{evento}', [VotacaoResultadoController::class, 'index'])
//     ->name('votacao.resultados.index');

// });
// Route::prefix('votacao')->middleware(['auth'])->group(function () {

//     // Lista de resultados
//     Route::get('/resultados', [VotacaoResultadoController::class, 'listar'])
//         ->name('votacao-resultados.index');

//     // Resultado de um evento específico
//     Route::get('/resultados/{evento}', [VotacaoResultadoController::class, 'index'])
//         ->name('votacao.resultados.index');

// });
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
        )
            ->name(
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

        /*
            |--------------------------------------------------------------------------
            | NECESSIDADES DE COMPRA
            |--------------------------------------------------------------------------
            */

        /*
            |--------------------------------------------------------------------------
            | MONITORAMENTO ESTOQUE
            |--------------------------------------------------------------------------
            */

        /*
            |--------------------------------------------------------------------------
            | ANALISAR NECESSIDADE
            |--------------------------------------------------------------------------
            */

        /*
            |--------------------------------------------------------------------------
            | IGNORAR NECESSIDADE
            |--------------------------------------------------------------------------
            */

        /*
            |--------------------------------------------------------------------------
            | GERAR SOLICITAÇÃO DE COMPRA
            |--------------------------------------------------------------------------
            */

        // Route::get(
        //     'necessidades-compra',
        //     [AlmoxarifadoNecessidadeCompraController::class, 'index']
        // )->name('necessidades-compra.index');

        // Route::get(
        //     'necessidades-compra/create',
        //     [AlmoxarifadoNecessidadeCompraController::class, 'create']
        // )->name('necessidades-compra.create');

        // Route::post(
        //     'necessidades-compra',
        //     [AlmoxarifadoNecessidadeCompraController::class, 'store']
        // )->name('necessidades-compra.store');

        // Route::get(
        //     'necessidades-compra/{id}',
        //     [AlmoxarifadoNecessidadeCompraController::class, 'show']
        // )->name('necessidades-compra.show');

        // Route::put(
        //     'necessidades-compra/{id}',
        //     [AlmoxarifadoNecessidadeCompraController::class, 'update']
        // )->name('necessidades-compra.update');

        // Route::post(
        //     'necessidades-compra/gerar-automaticas',
        //     [
        //         AlmoxarifadoNecessidadeCompraController::class,
        //         'gerarAutomaticas'
        //     ]
        // )->name(
        //     'necessidades-compra.gerar-automaticas'
        // );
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
        |------------------------------------ --------------------------------------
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
        )
            ->name('almoxarifado.solicitacao-compra.salvarCompra');
        Route::get(
            'solicitacao-compra/{id}/excel',
            [
                SolicitacaoCompraListaController::class,
                'excel',
            ]
        )->where('id', '[0-9]+')
            ->name(
                'solicitacao-compra.excel'
            );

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
    | REGISTRO MENSAL PSE + MUTIRÃO
    |--------------------------------------------------------------------------
    */



    Route::get( 
        '/consolidado', 
        [ 
            App\Http\Controllers\Pse\PseConsolidadoController::class, 
            'index' 
        ] 
    )->name('consolidado'); 



    Route::get( 
        '/consolidado/escola/{idescola}', 
        [ 
            App\Http\Controllers\Pse\PseConsolidadoController::class, 
            'escola' 
        ] 
    )->name('consolidado.escola'); 



    Route::post( 
        '/consolidado/salvar', 
        [ 
            App\Http\Controllers\Pse\PseConsolidadoController::class, 
            'salvar' 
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
            'index' 
        ] 
    )->name('mutirao_apoio.index'); 



    Route::post( 
        '/mutirao-apoio', 
        [ 
            App\Http\Controllers\Pse\PseMutiraoApoioController::class, 
            'salvar' 
        ] 
    )->name('mutirao_apoio.salvar'); 




    Route::get(
        '/mutirao-apoio/{id}/editar',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'editar'
        ]
    )->name('mutirao_apoio.editar');



    Route::put(
        '/mutirao-apoio/{id}',
        [
            App\Http\Controllers\Pse\PseMutiraoApoioController::class,
            'atualizar'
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
            'consolidado' 
        ] 
    )->name('relatorios.consolidado'); 



    Route::get( 
        '/relatorios/consolidado/exportar', 
        [ 
            App\Http\Controllers\Pse\PseRelatorioController::class, 
            'exportar' 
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
        'index'
    ]
)->name('relatorios.mutirao_apoio');



Route::get(
    '/relatorios/mutirao-apoio/exportar',
    [
        App\Http\Controllers\Pse\PseRelatorioMutiraoApoioController::class,
        'exportar'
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
                    'create'
                ]
            )
            ->name('admin.solicitacoes.create');


            Route::post(
                'admin/solicitacoes/agendar',
                [
                    \App\Http\Controllers\Transportes\AdminSolicitacaoController::class,
                    'store'
                ]
            )
            ->name('admin.solicitacoes.store');

            Route::patch(
                'veiculos/{id}/status',
                [
                    VeiculoController::class,
                    'toggleStatus'
                ]
            )
            ->name('veiculos.status');
        /*
        |--------------------------------------------------------------------------
        | Controle de Solicitações
        |--------------------------------------------------------------------------
        */

        Route::get(
            'solicitacoes/aprovacoes',
            [
                SolicitacaoController::class,
                'aprovacoes'
            ]
        )
        ->name('solicitacoes.aprovacoes');


        Route::post(
            'solicitacoes/{id}/aprovar',
            [
                SolicitacaoController::class,
                'aprovar'
            ]
        )
        ->name('solicitacoes.aprovar');


        Route::post(
            'solicitacoes/{id}/confirmar',
            [
                SolicitacaoController::class,
                'confirmar'
            ]
        )
        ->name('solicitacoes.confirmar');


        Route::post(
            'solicitacoes/{id}/reprovar',
            [
                SolicitacaoController::class,
                'reprovar'
            ]
        )
        ->name('solicitacoes.reprovar');


        Route::get(
            'solicitacoes/transportes-dia',
            [
                SolicitacaoController::class,
                'transportesDia'
            ]
        )
        ->name('solicitacoes.transportes.dia');


        Route::post(
            'solicitacoes/{id}/cancelar-agendamento',
            [
                AgendamentoController::class,
                'cancelarPeloSolicitante'
            ]
        )
        ->name('solicitacoes.cancelar.agendamento');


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
        | Solicitações
        |--------------------------------------------------------------------------
        */

        Route::resource(
            'solicitacoes',
            SolicitacaoController::class
        );


        Route::put(
            'viagem-trechos/{id}/editar',
            [
                ViagemTrechoController::class,
                'atualizarRecursos'
            ]
        )
        ->name('viagem_trechos.atualizar.recursos');
        Route::post(
            'solicitacoes/{id}/cancelar',
            [
                SolicitacaoController::class,
                'cancelar'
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
                'index'
            ]
        )
        ->name('agendamentos.index');


        Route::get(
            'agendamentos/create/{id}',
            [
                AgendamentoController::class,
                'create'
            ]
        )
        ->name('agendamentos.create');


        Route::get(
            'agendamentos/verificar-disponibilidade',
            [
                AgendamentoController::class,
                'verificarDisponibilidade'
            ]
        )
        ->name('agendamentos.verificar');


        Route::post(
            'agendamentos',
            [
                AgendamentoController::class,
                'store'
            ]
        )
        ->name('agendamentos.store');


        Route::get(
            'agendamentos/{id}',
            [
                AgendamentoController::class,
                'show'
            ]
        )
        ->name('agendamentos.show');


        Route::post(
            'agendamentos/{id}/cancelar',
            [
                AgendamentoController::class,
                'cancelar'
            ]
        )
        ->name('agendamentos.cancelar');


        /*
        |--------------------------------------------------------------------------
        | Agenda Visual
        |--------------------------------------------------------------------------
        */

        Route::get(
            'agenda',
            [
                AgendaController::class,
                'index'
            ]
        )
        ->name('agenda.index');


        Route::get(
            'agenda/eventos',
            [
                AgendaController::class,
                'eventos'
            ]
        )
        ->name('agenda.eventos');


        /*
        |--------------------------------------------------------------------------
        | Ocupação da Frota
        |--------------------------------------------------------------------------
        */

        Route::get(
            'agenda/ocupacao',
            [
                AgendaController::class,
                'ocupacao'
            ]
        )
        ->name('agenda.ocupacao');


        /*
        |--------------------------------------------------------------------------
        | Feriados
        |--------------------------------------------------------------------------
        */


        /*
        |--------------------------------------------------------------------------
        | Viagens
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens',
            [
                ViagemController::class,
                'index'
            ]
        )
        ->name('viagens.index');


        Route::get(
            'viagens/create/{id}',
            [
                ViagemController::class,
                'create'
            ]
        )
        ->name('viagens.create');


        Route::post(
            'viagens',
            [
                ViagemController::class,
                'store'
            ]
        )
        ->name('viagens.store');


        /*
        |--------------------------------------------------------------------------
        | Detalhes da Viagem
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens/{id}',
            [
                ViagemController::class,
                'show'
            ]
        )
        ->name('viagens.show');


        /*
        |--------------------------------------------------------------------------
        | Remover Solicitação da Viagem
        |--------------------------------------------------------------------------
        */

        Route::post(
            'viagens/{viagem}/remover-solicitacao/{solicitacao}',
            [
                ViagemController::class,
                'removerSolicitacao'
            ]
        )
        ->name('viagens.remover.solicitacao');


        /*
        |--------------------------------------------------------------------------
        | Adicionar Solicitação em Viagem Existente
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagens/{id}/adicionar-solicitacao',
            [
                ViagemController::class,
                'adicionarSolicitacao'
            ]
        )
        ->name('viagens.adicionar');


        Route::post(
            'viagens/{id}/adicionar-solicitacao',
            [
                ViagemController::class,
                'adicionarSolicitacaoStore'
            ]
        )
        ->name('viagens.adicionar.store');


        /*
        |--------------------------------------------------------------------------
        | Editar Trecho da Viagem
        |--------------------------------------------------------------------------
        */

        Route::get(
            'viagem-trechos/{id}/editar',
            [
                ViagemTrechoController::class,
                'editar'
            ]
        )
        ->name('viagem_trechos.editar');


        /*
        |--------------------------------------------------------------------------
        | Relatórios
        |--------------------------------------------------------------------------
        */

        Route::get(
            'relatorios',
            [
                RelatorioController::class,
                'index'
            ]
        )
        ->name('relatorios.index');


        Route::get(
            'relatorios/historico',
            [
                RelatorioController::class,
                'historico'
            ]
        )
        ->name('relatorios.historico');

        Route::get(
    'relatorios/motoboy-remanejamento',
    [
        RelatorioController::class,
        'motoboyRemanejamento'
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
                'index'
            ]
        )
        ->name('configuracoes.index');


        Route::put(
            'configuracoes',
            [
                ConfiguracaoController::class,
                'update'
            ]
        )
        ->name('configuracoes.update');

    });



//   Route::get(
//     '/material/permissoes',
//     [MaterialPermissaoController::class,'index']
//     )->name('material.permissoes.index');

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
