<?php

namespace App\Services\Escala;

use App\Models\Escala\Escala40hColaborador;
use App\Models\Escala\Escala40hEvento;
use App\Models\Escala\Escala40hFeriado;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class Escala40hService
{
    public function periodo(int $ano, int $mes): array
    {
        $inicio = CarbonImmutable::create($ano, $mes, 1)->startOfDay();
        $fim = $inicio->endOfMonth()->startOfDay();
        $datas = [];

        for ($data = $inicio; $data->lte($fim); $data = $data->addDay()) {
            $datas[] = $data;
        }

        return [
            'inicio' => $inicio,
            'fim' => $fim,
            'datas' => $datas,
            'dias' => count($datas),
        ];
    }

    public function feriadosNacionaisFixos(int $ano): array
    {
        return [
            sprintf('%04d-01-01', $ano) => 'Confraternização Universal',
            sprintf('%04d-04-21', $ano) => 'Tiradentes',
            sprintf('%04d-05-01', $ano) => 'Dia Mundial do Trabalho',
            sprintf('%04d-09-07', $ano) => 'Independência do Brasil',
            sprintf('%04d-10-12', $ano) => 'Nossa Senhora Aparecida',
            sprintf('%04d-11-02', $ano) => 'Finados',
            sprintf('%04d-11-15', $ano) => 'Proclamação da República',
            sprintf('%04d-11-20', $ano) => 'Dia Nacional de Zumbi e da Consciência Negra',
            sprintf('%04d-12-25', $ano) => 'Natal',
        ];
    }

    public function feriadosDoMes(int $ano, int $mes): Collection
    {
        $periodo = $this->periodo($ano, $mes);
        $feriados = collect();

        foreach ($this->feriadosNacionaisFixos($ano) as $data => $nome) {
            $carbon = CarbonImmutable::parse($data);
            if ($carbon->month === $mes) {
                $feriados->put($data, [
                    'data' => $carbon,
                    'nome' => $nome,
                    'origem' => 'nacional',
                ]);
            }
        }

        Escala40hFeriado::query()
            ->whereBetween('data', [
                $periodo['inicio']->toDateString(),
                $periodo['fim']->toDateString(),
            ])
            ->get()
            ->each(function (Escala40hFeriado $feriado) use ($feriados) {
                $data = CarbonImmutable::parse($feriado->data)->startOfDay();
                $feriados->put($data->toDateString(), [
                    'data' => $data,
                    'nome' => $feriado->nome,
                    'origem' => 'personalizado',
                    'id' => $feriado->id,
                ]);
            });

        return $feriados->sortKeys();
    }

    public function eventosNoPeriodo(
        Escala40hColaborador $vinculo,
        CarbonImmutable $inicio,
        CarbonImmutable $fim
    ): Collection {
        return Escala40hEvento::query()
            ->where('escala40h_colaborador_id', $vinculo->id)
            ->whereDate('data_inicio', '<=', $fim->toDateString())
            ->whereDate('data_fim', '>=', $inicio->toDateString())
            ->orderByRaw("CASE tipo WHEN 'afastamento' THEN 1 WHEN 'ferias' THEN 2 WHEN 'bh' THEN 3 ELSE 9 END")
            ->orderBy('data_inicio')
            ->get();
    }

    public function eventoNaData(Collection $eventos, CarbonImmutable $data): ?Escala40hEvento
    {
        return $eventos->first(function (Escala40hEvento $evento) use ($data) {
            $inicio = CarbonImmutable::parse($evento->data_inicio)->startOfDay();
            $fim = CarbonImmutable::parse($evento->data_fim)->startOfDay();

            return $data->betweenIncluded($inicio, $fim);
        });
    }

    public function calendarioMensal(
        Escala40hColaborador $vinculo,
        int $ano,
        int $mes,
        ?Collection $feriados = null
    ): array {
        $periodo = $this->periodo($ano, $mes);
        $feriados ??= $this->feriadosDoMes($ano, $mes);
        $eventos = $this->eventosNoPeriodo($vinculo, $periodo['inicio'], $periodo['fim']);
        $dias = [];
        $resumo = ['T'=>0, 'BH'=>0, 'FER'=>0, 'AF'=>0, 'DS'=>0, 'FH'=>0];

        foreach ($periodo['datas'] as $data) {
            $chave = $data->toDateString();
            $evento = $this->eventoNaData($eventos, $data);
            $feriado = $feriados->get($chave);

            if ($evento && in_array($evento->tipo, ['ferias', 'afastamento'], true)) {
                $codigo = $evento->tipo === 'ferias' ? 'FER' : 'AF';
                $rotulo = $evento->rotulo;
            } elseif ($feriado) {
                $codigo = 'FH';
                $rotulo = $feriado['nome'];
            } elseif ($data->isWeekend()) {
                $codigo = 'DS';
                $rotulo = 'Descanso';
            } elseif ($evento && $evento->tipo === 'bh') {
                $codigo = 'BH';
                $rotulo = 'Banco de Horas';
            } else {
                $codigo = 'T';
                $rotulo = 'Trabalho';
            }

            $resumo[$codigo]++;

            $dias[$chave] = [
                'data' => $data,
                'codigo' => $codigo,
                'rotulo' => $rotulo,
                'evento' => $evento,
                'feriado' => $feriado,
            ];
        }

        return [
            'dias' => $dias,
            'resumo' => $resumo,
            'periodo' => $periodo,
        ];
    }

    public function indicadoresMes(int $ano, int $mes, Collection $feriados): array
    {
        $periodo = $this->periodo($ano, $mes);
        $finaisSemana = 0;
        $diasUteis = 0;

        foreach ($periodo['datas'] as $data) {
            if ($data->isWeekend()) {
                $finaisSemana++;
                continue;
            }

            if (!$feriados->has($data->toDateString())) {
                $diasUteis++;
            }
        }

        return [
            'dias_uteis' => $diasUteis,
            'finais_semana' => $finaisSemana,
            'feriados' => $feriados->count(),
        ];
    }
}
