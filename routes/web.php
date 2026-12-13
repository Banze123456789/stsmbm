<?php
use App\Http\Controllers\Acesso\AcessoController;
use App\Http\Controllers\Admin\PermissionController; 
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UnidadeDashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Cadastros\CadastrosController;
use App\Http\Controllers\ColaboradoresController;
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
use App\Http\Controllers\ProteseTipoController;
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
    // PRÓTESES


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
    // COLABORADORES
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

  
