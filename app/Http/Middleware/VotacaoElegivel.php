<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Votacao\VotacaoEvento;
use App\Services\VotacaoElegibilidadeService;

class VotacaoElegivel
{

    public function handle(
        Request $request,
        Closure $next
    )
    {


        // =====================================
        // USUÁRIO AUTENTICADO
        // =====================================

        if(!Auth::check()){

            return redirect()
                ->route('login');

        }



        $eventoId = null;




        // =====================================
        // ROTA GET /votacao/{id}
        // =====================================

        if($request->route('id')){


            $eventoId = $request->route('id');


        }




        // =====================================
        // POST /votacao/votar
        // =====================================

        if(!$eventoId && $request->filled('evento_id')){


            $eventoId = $request->evento_id;


        }




        /*
        |--------------------------------------------------------------------------
        | Sem evento
        |--------------------------------------------------------------------------
        |
        | Exemplo:
        | /votacao
        | /meus-comprovantes
        |
        */

        if(!$eventoId){


            return $next($request);


        }




        // =====================================
        // VALIDA ID NUMÉRICO
        // =====================================

        if(!is_numeric($eventoId)){


            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    'Evento de votação inválido.'
                );


        }




        // =====================================
        // BUSCA EVENTO
        // =====================================

        $evento = VotacaoEvento::find($eventoId);




        if(!$evento){


            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    'Evento de votação não encontrado.'
                );


        }





        // =====================================
        // VALIDA ELEGIBILIDADE
        // =====================================

        $validacao = app(
            VotacaoElegibilidadeService::class
        )
        ->validar(
            $evento,
            Auth::user()
        );





        if(!$validacao['permitido']){


            return redirect()
                ->route('votacao.index')
                ->with(
                    'error',
                    $validacao['mensagem']
                );


        }





        // Disponibiliza evento para controller
        $request->attributes->set(
            'evento',
            $evento
        );



        return $next($request);


    }

}