<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

class VerificaPermissaoPassaPlantao
{
    public function handle(Request $request, Closure $next): Response
    {
        $usuario = auth()->user();


        if (!$usuario) {

            return redirect('/login');

        }


        $permissao = DB::table('passaplantao_usuarios')
            ->where('usuarios_id', $usuario->id)
            ->where('ativo', true)
            ->exists();


        if (!$permissao) {

            return response()->view(
                'passaplantao.acesso-negado',
                [],
                403
            );

        }


        return $next($request);
    }
}