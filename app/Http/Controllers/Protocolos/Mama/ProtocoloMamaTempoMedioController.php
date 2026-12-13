<?php

namespace App\Http\Controllers\Protocolos\Mama;

use App\Http\Controllers\Controller;
use App\Models\Protocolos\Mama\ProtocoloMamaAcompanhamento;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProtocoloMamaTempoMedioController extends Controller
{
    /**
     * Relatório gerencial do Protocolo de Mama.
     *
     * A população é definida pela data de inclusão no protocolo
     * (data_inicio), respeitando a unidade do usuário autenticado.
     * Registros ativos, inativos e com alta são considerados porque
     * o período selecionado se refere à inclusão da paciente.
     */
    public function index(Request $request)
    {
        $filtros = $request->validate([
            'data_inicio' => ['nullable', 'date'],
            'data_fim' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $dataInicio = $filtros['data_inicio'] ?? null;
        $dataFim = $filtros['data_fim'] ?? null;
        $idUnidade = Auth::user()?->idunidade;

        $acompanhamentos = ProtocoloMamaAcompanhamento::query()
            ->where('unidades_id', $idUnidade)
            ->when($dataInicio, function ($query) use ($dataInicio) {
                $query->whereDate('data_inicio', '>=', $dataInicio);
            })
            ->when($dataFim, function ($query) use ($dataFim) {
                $query->whereDate('data_inicio', '<=', $dataFim);
            })
            ->orderBy('data_inicio')
            ->orderBy('id')
            ->get();

        $totalPacientes = $acompanhamentos->count();

        $temposMedios = [
            [
                'numero' => 1,
                'titulo' => 'Da solicitação até a realização',
                'inicio' => 'data_solicitacao_biopsia',
                'fim' => 'data_realizacao_biopsia',
                'cor' => 'azul',
                'icone' => 'fas fa-calendar-check',
            ],
            [
                'numero' => 2,
                'titulo' => 'Da realização até o resultado da biópsia',
                'inicio' => 'data_realizacao_biopsia',
                'fim' => 'data_resultado_biopsia',
                'cor' => 'verde',
                'icone' => 'fas fa-flask',
            ],
            [
                'numero' => 3,
                'titulo' => 'Da biópsia até o retorno com o mastologista',
                'inicio' => 'data_resultado_biopsia',
                'fim' => 'data_consulta_masto',
                'cor' => 'laranja',
                'icone' => 'fas fa-user-md',
            ],
            [
                'numero' => 4,
                'titulo' => 'Do retorno com mastologista até a consulta do oncologista',
                'inicio' => 'data_consulta_masto',
                'fim' => 'data_consulta_oncologista',
                'cor' => 'roxo',
                'icone' => 'fas fa-ribbon',
            ],
        ];

        foreach ($temposMedios as $indice => $etapa) {
            $temposMedios[$indice]['resultado'] = $this->calcularMediaDias(
                $acompanhamentos,
                $etapa['inicio'],
                $etapa['fim']
            );
        }

        $categoriasBirads = [];
        $registrosComBirads = $acompanhamentos->filter(function ($item) {
            return $item->mamografia_birads !== null
                && trim((string) $item->mamografia_birads) !== '';
        });
        $totalComBirads = $registrosComBirads->count();

        foreach (range(0, 6) as $categoria) {
            $quantidade = $registrosComBirads
                ->filter(function ($item) use ($categoria) {
                    return (string) $item->mamografia_birads === (string) $categoria;
                })
                ->count();

            $categoriasBirads[] = [
                'categoria' => $categoria,
                'quantidade' => $quantidade,
                'percentual' => $totalComBirads > 0
                    ? ($quantidade / $totalComBirads) * 100
                    : 0,
            ];
        }

        $statusValidos = ['POSITIVO', 'NEGATIVO', 'INCONCLUSIVO'];
        $casosComResultado = $acompanhamentos->filter(function ($item) use ($statusValidos) {
            return in_array(strtoupper(trim((string) $item->status)), $statusValidos, true);
        });

        $totalComResultado = $casosComResultado->count();
        $casosPositivos = $casosComResultado
            ->filter(fn ($item) => strtoupper(trim((string) $item->status)) === 'POSITIVO')
            ->count();
        $casosNegativos = $casosComResultado
            ->filter(fn ($item) => strtoupper(trim((string) $item->status)) === 'NEGATIVO')
            ->count();
        $casosInconclusivos = $casosComResultado
            ->filter(fn ($item) => strtoupper(trim((string) $item->status)) === 'INCONCLUSIVO')
            ->count();

        $percentualPositivos = $totalComResultado > 0
            ? ($casosPositivos / $totalComResultado) * 100
            : 0;

        $acompanhamentosMasto = $acompanhamentos
            ->filter(function ($item) {
                return $item->situacao === 'acompanhamento_mastologista';
            })
            ->count();

        // O indicador de encaminhados para Oncologia considera os mesmos
        // pacientes classificados como casos positivos de biópsia.
        // Mantém a contagem alinhada ao card "Casos positivos".
        $encaminhadosOnco = $casosPositivos;

        $resumoCasos = [
            [
                'indicador' => 'Pacientes no protocolo',
                'quantidade' => $totalPacientes,
                'percentual' => $totalPacientes > 0 ? 100 : 0,
            ],
            [
                'indicador' => 'Casos positivos (biópsia positiva)',
                'quantidade' => $casosPositivos,
                'percentual' => $totalComResultado > 0
                    ? ($casosPositivos / $totalComResultado) * 100
                    : 0,
            ],
            [
                'indicador' => 'Casos negativos (biópsia negativa)',
                'quantidade' => $casosNegativos,
                'percentual' => $totalComResultado > 0
                    ? ($casosNegativos / $totalComResultado) * 100
                    : 0,
            ],
            [
                'indicador' => 'Casos inconclusivos',
                'quantidade' => $casosInconclusivos,
                'percentual' => $totalComResultado > 0
                    ? ($casosInconclusivos / $totalComResultado) * 100
                    : 0,
            ],
            [
                'indicador' => 'Em acompanhamento com mastologista',
                'quantidade' => $acompanhamentosMasto,
                'percentual' => $totalPacientes > 0
                    ? ($acompanhamentosMasto / $totalPacientes) * 100
                    : 0,
            ],
            [
                'indicador' => 'Encaminhados para oncologista',
                'quantidade' => $encaminhadosOnco,
                'percentual' => $totalPacientes > 0
                    ? ($encaminhadosOnco / $totalPacientes) * 100
                    : 0,
            ],
        ];

        return view('protocolos.mama.relatorios.tempo_medio.index', [
            'dataInicioFiltro' => $dataInicio,
            'dataFimFiltro' => $dataFim,
            'totalPacientes' => $totalPacientes,
            'casosPositivos' => $casosPositivos,
            'percentualPositivos' => $percentualPositivos,
            'acompanhamentosMasto' => $acompanhamentosMasto,
            'totalComResultado' => $totalComResultado,
            'totalComBirads' => $totalComBirads,
            'temposMedios' => $temposMedios,
            'categoriasBirads' => $categoriasBirads,
            'resumoCasos' => $resumoCasos,
        ]);
    }

    /**
     * Calcula a média em dias apenas para registros com as duas datas
     * preenchidas e em ordem cronológica válida.
     */
    private function calcularMediaDias(
        Collection $acompanhamentos,
        string $campoInicio,
        string $campoFim
    ): array {
        $dias = [];

        foreach ($acompanhamentos as $acompanhamento) {
            $inicio = $acompanhamento->{$campoInicio};
            $fim = $acompanhamento->{$campoFim};

            if (empty($inicio) || empty($fim)) {
                continue;
            }

            try {
                $dataInicio = Carbon::parse($inicio)->startOfDay();
                $dataFim = Carbon::parse($fim)->startOfDay();
            } catch (\Throwable $e) {
                continue;
            }

            if ($dataFim->lt($dataInicio)) {
                continue;
            }

            $dias[] = $dataInicio->diffInDays($dataFim);
        }

        return [
            'media' => count($dias) > 0 ? array_sum($dias) / count($dias) : null,
            'quantidade' => count($dias),
        ];
    }
}
