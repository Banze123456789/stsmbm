<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Unidade;
use Symfony\Component\HttpFoundation\Response;

class UnidadeAtiva
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user) {
            $idunidadeAtiva = (int) $request->session()->get('idunidade', $user->getRawOriginal('idunidade'));

            $permitida = $user->unidadesPermitidas()
                ->where('unidades.idunidade', $idunidadeAtiva)
                ->where('unidades.apagado', 0)
                ->exists();

            if (!$permitida) {
                $idunidadeAtiva = (int) $user->getRawOriginal('idunidade');
                $request->session()->put('idunidade', $idunidadeAtiva);
            }

            $unidade = Unidade::where('idunidade', $idunidadeAtiva)->first();
            if ($unidade) {
                $request->session()->put('unidade', $unidade->unidade);
                // Substitui apenas o atributo em memória nesta requisição.
                // Sincronizar o original impede que saves de outros campos
                // gravem a unidade ativa temporária em usuarios.idunidade.
                $user->setAttribute('idunidade', $idunidadeAtiva);
                $user->syncOriginalAttribute('idunidade');
                // O nome da unidade é obtido pelo acessor do model User.
                // Não definir unidade_nome como atributo gravável, pois a coluna
                // não existe na tabela usuarios.
                $user->setRelation('unidade', $unidade);
            }
        }

        return $next($request);
    }
}
