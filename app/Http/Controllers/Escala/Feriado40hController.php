<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\Escala40hFeriado;
use Illuminate\Http\Request;

class Feriado40hController extends Controller
{
    private function exigirGestor(): void
    {
        $user = auth()->user();

        $permitido = app(\App\Services\Escala\Escala12x36AcessoService::class)->podeGerir($user);

        abort_unless($permitido, 403);
    }

    public function store(Request $request)
    {
        $this->exigirGestor();

        $dados = $request->validate([
            'data' => ['required', 'date'],
            'nome' => ['required', 'string', 'max:160'],
        ]);

        Escala40hFeriado::query()->updateOrCreate(
            ['data' => $dados['data']],
            [
                'nome' => $dados['nome'],
                'criado_por' => auth()->id(),
            ]
        );

        return back()->with('success', 'Feriado adicionado.');
    }

    public function destroy(Escala40hFeriado $feriado)
    {
        $this->exigirGestor();
        $feriado->delete();

        return back()->with('success', 'Feriado personalizado removido.');
    }
}
