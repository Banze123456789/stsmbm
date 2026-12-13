<?php

namespace App\Http\Controllers\Escala;

use App\Http\Controllers\Controller;
use App\Models\Escala\EscalaColaborador;
use App\Models\Escala\EscalaCobertura;
use App\Models\Escala\EscalaEvento;
use App\Services\Escala\Escala12x36Service;
use App\Services\Escala\Escala12x36AcessoService;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;

class EscalaEquipeController extends Controller
{
    public function index(Request $request, Escala12x36Service $service, Escala12x36AcessoService $acesso)
    {
        $user = auth()->user();
        $acesso->exigirAcessoModulo($user);

        if ($acesso->ehAnalista($user)) {
            return redirect()->route('escala12x36.meu-calendario', array_filter([
                'ano' => $request->integer('ano') ?: null,
                'mes' => $request->integer('mes') ?: null,
            ]));
        }

        $acesso->exigirGestao($user);

        $competenciaAtual = $service->competenciaAtual();
        $ano = (int) $request->integer('ano', $competenciaAtual['ano']);
        $mes = (int) $request->integer('mes', $competenciaAtual['mes']);
        $turno = $request->string('turno', 'noturno')->toString();
        $equipe = strtoupper($request->string('equipe', 'A')->toString());

        if (!in_array($turno, ['diurno', 'noturno'], true)) {
            $turno = 'noturno';
        }

        if (!in_array($equipe, ['A', 'B', 'FOLGUISTA'], true)) {
            $equipe = 'A';
        }

        if ($mes < 1 || $mes > 12 || $ano < 2020 || $ano > 2100) {
            abort(422, 'Período inválido.');
        }

        $configuracao = $service->configuracaoTurno($turno);
        $periodo = $service->periodo($ano, $mes);

        // ESCALA12X36_FOLGUISTA_COBERTURA_V1_5_7
        $vinculosEquipe = EscalaColaborador::query()
            ->with('colaborador')
            ->where('ativo', true)
            ->where('turno', $turno)
            ->where('tipo_escala', 'equipe')
            ->where('equipe', $equipe)
            ->orderBy('id')
            ->get();

        $folguistas = EscalaColaborador::query()
            ->with('colaborador')
            ->where('ativo', true)
            ->where('turno', $turno)
            ->where('tipo_escala', 'folguista')
            ->orderBy('id')
            ->get();

        // Mostramos os folguistas ao final da grade para que a cobertura
        // fique visível sem trocar permanentemente o colaborador de equipe.
        // SIS20_FILTRO_FOLGUISTA
        $vinculos = $equipe === 'FOLGUISTA' ? $folguistas : $vinculosEquipe->concat($folguistas)->values();

        $calendarios = [];
        foreach ($vinculos as $vinculo) {
            $calendarios[$vinculo->id] = $service->calendarioMensal($vinculo, $ano, $mes);
        }

        $ocupacao = $service->indisponibilidadesEquipePorData(
            $turno,
            $equipe,
            $periodo['inicio'],
            $periodo['fim']
        );

        $datasBloqueadas = $ocupacao
            ->filter(fn ($total) => (int) $total >= Escala12x36Service::LIMITE_FOLGAS_MESMA_DATA)
            ->count();

        $folgasConfirmadas = ($equipe === 'FOLGUISTA' ? $folguistas : $vinculosEquipe)
            ->sum(fn ($vinculo) => $calendarios[$vinculo->id]['total_folgas_mes'] ?? 0);

        $dataCobertura = $request->filled('data')
            ? CarbonImmutable::parse($request->string('data')->toString())->startOfDay()
            : CarbonImmutable::today();

        if (
            $dataCobertura->lt($periodo['inicio'])
            || $dataCobertura->gt($periodo['fim'])
        ) {
            $dataCobertura = $periodo['inicio'];
        }

        $cobertura = $vinculos->map(function ($vinculo) use ($service, $dataCobertura) {
            $status = $service->statusBase($vinculo, $dataCobertura);
            $descanso = $vinculo->isFolguista() && $service->descansoPosCobertura($vinculo, $dataCobertura);
            $coberturaExistente = $vinculo->isFolguista()
                ? $service->coberturaDoFolguistaNaData($vinculo, $dataCobertura)
                : null;
            $folga = $vinculo->folgas()
                ->where('status', 'confirmada')
                ->whereDate('data', $dataCobertura->toDateString())
                ->exists();
            $evento = $service->eventoNaData($vinculo, $dataCobertura);

            return [
                'vinculo' => $vinculo,
                'status_base' => $status,
                'folga_confirmada' => $folga,
                'evento' => $evento,
                'em_plantao' => ($status === 'P' || $coberturaExistente !== null)
                    && !$folga && !$evento && !$descanso,
                'descanso_pos_cobertura' => $descanso,
                'conflito_descanso_cobertura' => $descanso && $coberturaExistente !== null,
            ];
        });

        $eventosPeriodo = EscalaEvento::query()
            ->with(['escalaColaborador.colaborador'])
            ->where('ativo', true)
            ->whereDate('data_inicio', '<=', $periodo['fim']->toDateString())
            ->whereDate('data_fim', '>=', $periodo['inicio']->toDateString())
            ->whereHas('escalaColaborador', function ($query) use ($turno, $equipe) {
                $query->where('ativo', true)
                    ->where('turno', $turno)
                    ->when($equipe === 'FOLGUISTA', fn ($q) => $q->where('tipo_escala', 'folguista'), fn ($q) => $q->where('tipo_escala', 'equipe')->where('equipe', $equipe));
            })
            ->orderBy('data_inicio')
            ->get();

        $coberturasPeriodo = EscalaCobertura::query()
            ->with(['folguista.colaborador', 'substituido.colaborador'])
            ->when($equipe === 'FOLGUISTA', fn ($q) => $q->whereIn('folguista_id', $folguistas->pluck('id')), fn ($q) => $q->where('equipe', $equipe))
            ->whereHas('folguista', fn ($q) => $q->where('turno', $turno))
            ->whereBetween('data', [$periodo['inicio']->toDateString(), $periodo['fim']->toDateString()])
            ->orderBy('data')
            ->get();

        return view('escala.12x36.equipe', compact(
            'ano',
            'mes',
            'turno',
            'equipe',
            'configuracao',
            'periodo',
            'vinculos',
            'vinculosEquipe',
            'calendarios',
            'folgasConfirmadas',
            'datasBloqueadas',
            'dataCobertura',
            'cobertura',
            'eventosPeriodo',
            'folguistas',
            'coberturasPeriodo'
        ));
    }
}
