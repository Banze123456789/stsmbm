<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Equipamento\EquipamentoPermissao;
use Illuminate\Support\Facades\Auth;


class VerificaPermissaoEquipamento
{

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {


        if (!Auth::check()) {

            abort(
                403,
                'Usuário não autenticado.'
            );

        }




        $usuario = Auth::user();





        $possuiPermissao = EquipamentoPermissao::where(

                'usuarios_id',

                $usuario->id

            )

            ->where(
                'ativo',
                true
            )

            ->exists();







        if (!$possuiPermissao) {


            abort(
                403,
                'Você não possui permissão para acessar o módulo Equipamento.'
            );


        }






        return $next($request);


    }

}