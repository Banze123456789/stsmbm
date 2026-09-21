<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Http\Request;
use App\Http\Middleware\ForcePasswordChange;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Confia no proxy HTTPS do Render
        $middleware->trustProxies(at: '*');

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'votacao.elegivel' => \App\Http\Middleware\VotacaoElegivel::class,
            'votacao.comissao.permissao' => \App\Http\Middleware\VerificaPermissaoVotacaoComissao::class,
            'passaplantao.permissao' => \App\Http\Middleware\VerificaPermissaoPassaPlantao::class,
            'equipamento.permissao' => \App\Http\Middleware\VerificaPermissaoEquipamento::class,
            'transportes.permissao' => \App\Http\Middleware\VerificaPermissaoTransportes::class,
        ]);

        // ✔ forma compatível e estável
        $middleware->web(append: ForcePasswordChange::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return redirect()->route('login');
        });

        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            return redirect()->route('login')
                ->with('message', 'Sessão expirada. Faça login novamente.');
        });

    })
    ->create();