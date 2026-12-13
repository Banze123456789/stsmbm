
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Session\TokenMismatchException;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\HttpExceptionInterface;

use App\Http\Middleware\ForcePasswordChange;
use App\Http\Middleware\UnidadeAtiva;
use App\Http\Middleware\MonitoramentoPresencaGlobal;
use App\Http\Middleware\DiagnosticoCookieSessao;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        $middleware->trustProxies(
            at: '*',
            headers: Request::HEADER_X_FORWARDED_FOR |
                Request::HEADER_X_FORWARDED_HOST |
                Request::HEADER_X_FORWARDED_PORT |
                Request::HEADER_X_FORWARDED_PROTO |
                Request::HEADER_X_FORWARDED_AWS_ELB
        );

        $middleware->alias([
            'role' => \Spatie\Permission\Middleware\RoleMiddleware::class,
            'permission' => \Spatie\Permission\Middleware\PermissionMiddleware::class,
            'votacao.elegivel' => \App\Http\Middleware\VotacaoElegivel::class,
            'votacao.comissao.permissao' => \App\Http\Middleware\VerificaPermissaoVotacaoComissao::class,
            'votacao.nucleo' => \App\Http\Middleware\VerificaPermissaoVotacaoNucleo::class,
            'passaplantao.permissao' => \App\Http\Middleware\VerificaPermissaoPassaPlantao::class,
            'transportes.permissao' => \App\Http\Middleware\VerificaPermissaoTransportes::class,
        ]);

        // Diagnóstico antes dos middlewares padrão do grupo web.
        $middleware->web(prepend: [
            DiagnosticoCookieSessao::class,
        ]);

        // Mantém os middlewares existentes.
        $middleware->web(append: [
            ForcePasswordChange::class,
            UnidadeAtiva::class,
            MonitoramentoPresencaGlobal::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {

        $exceptions->render(function (AuthenticationException $e, Request $request) {
            return redirect()->route('login');
        });

        $exceptions->render(function (TokenMismatchException $e, Request $request) {
            return redirect()->route('login')
                ->with('message', 'Sessão expirada. Faça login novamente.');
        });

        $exceptions->render(function (Throwable $e, Request $request) {

            if ($request->expectsJson()) {
                return null;
            }

            if (!$request->is('kanban', 'kanban/*')) {
                return null;
            }

            $statusCode = null;

            if ($e instanceof AuthorizationException) {
                $statusCode = 403;
            } elseif ($e instanceof HttpExceptionInterface) {
                $statusCode = $e->getStatusCode();
            }

            if ($statusCode !== 403) {
                return null;
            }

            return response()->view(
                'kanban.errors.403',
                [],
                403
            );
        });

    })
    ->create();
