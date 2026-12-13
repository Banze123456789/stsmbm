<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\Escala40hColaborador;
use App\Services\Escala\Escala40hService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class Escala40hController extends Controller
{
    public function index(Request $request, Escala40hService $service)
    {
        $acesso = app(\App\Services\Escala\Escala12x36AcessoService::class);
        $acesso->exigirAcessoModulo($request->user());
        $ano = (int) $request->integer('ano', now()->year);
        $mes = (int) $request->integer('mes', now()->month);

        if ($mes < 1 || $mes > 12 || $ano < 2020 || $ano > 2100) {
            abort(422, 'Período inválido.');
        }

        $periodo = $service->periodo($ano, $mes);
        $feriados = $service->feriadosDoMes($ano, $mes);
        $indicadores = $service->indicadoresMes($ano, $mes, $feriados);

        $vinculos = Escala40hColaborador::query()
            ->with(['usuario', 'colaborador'])
            ->where('ativo', true)
            ->when(!$acesso->podeGerir($request->user()), function ($query) use ($request) {
                $query->where(function ($own) use ($request) {
                    $own->where('usuario_id', $request->user()->id);
                    if ($request->user()->id_colab) {
                        $own->orWhere(function ($legacy) use ($request) {
                            $legacy->whereNull('usuario_id')->where('id_colab', $request->user()->id_colab);
                        });
                    }
                });
            })
            ->orderBy('id')
            ->get();

        $calendarios = [];
        foreach ($vinculos as $vinculo) {
            $calendarios[$vinculo->id] = $service->calendarioMensal(
                $vinculo,
                $ano,
                $mes,
                $feriados
            );
        }

        $dataSelecionada = $request->filled('data')
            ? CarbonImmutable::parse($request->string('data')->toString())->startOfDay()
            : CarbonImmutable::today();

        if (
            $dataSelecionada->lt($periodo['inicio'])
            || $dataSelecionada->gt($periodo['fim'])
        ) {
            $dataSelecionada = $periodo['inicio'];
        }

        $vinculoSelecionado = null;

        if ($request->filled('colaborador')) {
            $id = (int) $request->integer('colaborador');
            $vinculoSelecionado = $vinculos->firstWhere('id', $id);
        }

        $vinculoSelecionado ??= $vinculos->first();

        $diaSelecionado = null;
        $resumoSelecionado = null;

        if ($vinculoSelecionado) {
            $cal = $calendarios[$vinculoSelecionado->id];
            $diaSelecionado = $cal['dias'][$dataSelecionada->toDateString()] ?? null;
            $resumoSelecionado = $cal['resumo'];
        }

        return view('escala.40h.index', compact(
            'ano',
            'mes',
            'periodo',
            'feriados',
            'indicadores',
            'vinculos',
            'calendarios',
            'dataSelecionada',
            'vinculoSelecionado',
            'diaSelecionado',
            'resumoSelecionado'
        ));
    }
}
