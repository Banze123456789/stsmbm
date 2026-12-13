<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaColaborador;
use App\Services\Escala\Escala12x36Service;
use App\Services\Escala\Escala12x36AcessoService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class MeuCalendarioController extends Controller
{
    public function index(Request $request, Escala12x36Service $service, Escala12x36AcessoService $acesso, ?int $vinculo = null)
    {
        $user = auth()->user();
        $acesso->exigirAcessoModulo($user);

        $competenciaAtual = $service->competenciaAtual();
        $ano = (int) $request->integer('ano', $competenciaAtual['ano']);
        $mes = (int) $request->integer('mes', $competenciaAtual['mes']);

        if ($mes < 1 || $mes > 12 || $ano < 2020 || $ano > 2100) {
            abort(422, 'Período inválido.');
        }

        $escalaColaborador = null;

        if ($acesso->ehAnalista($user)) {
            // Analista: sempre força o próprio vínculo.
            $escalaColaborador = $acesso->exigirAnalista($user);
        } elseif ($vinculo) {
            // Gestor/Admin: pode abrir a visão individual a partir da gestão.
            $acesso->exigirGestao($user);
            $escalaColaborador = EscalaColaborador::with(['usuario', 'colaborador'])->findOrFail($vinculo);
        } elseif ($user?->id_colab) {
            // Gestor/Admin também pode visualizar seu próprio calendário, se houver vínculo.
            $escalaColaborador = EscalaColaborador::with(['usuario', 'colaborador'])
                ->where('id_colab', $user->id_colab)
                ->where('ativo', true)
                ->first();
        }

        if (!$escalaColaborador) {
            return view('escala.12x36.meu-calendario', [
                'escalaColaborador' => null,
                'calendario' => null,
                'ano' => $ano,
                'mes' => $mes,
                'semanas' => [],
                'periodo' => $service->periodo($ano, $mes),
            ]);
        }

        $calendario = $service->calendarioMensal($escalaColaborador, $ano, $mes);
        $periodo = $calendario['periodo'];
        $inicio = $periodo['inicio'];
        $primeiroDiaSemana = (int) $inicio->dayOfWeek;
        $celulas = array_fill(0, $primeiroDiaSemana, null);

        foreach ($calendario['dias'] as $dia) {
            $celulas[] = $dia;
        }

        while (count($celulas) % 7 !== 0) {
            $celulas[] = null;
        }

        $semanas = array_chunk($celulas, 7);

        return view('escala.12x36.meu-calendario', compact(
            'escalaColaborador',
            'calendario',
            'ano',
            'mes',
            'semanas',
            'periodo'
        ));
    }
}
