<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExterna;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AtividadeExternaRelatorioCentralController extends Controller
{
    /**
     * Dashboard + relatório geral das Atividades Externas.
     *
     * Regra:
     * - Somente unidades cujo campo unidades.os seja exatamente "cejam".
     * - Os filtros são aplicados sobre esse conjunto.
     */
    public function index(Request $request)
    {
        $unidadesCejam = Unidade::query()
            ->where('os', 'cejam')
            ->orderBy('unidade')
            ->get(['idunidade', 'unidade']);

        $tiposAtividade = [
            'Simpósio',
            'Capacitação',
            'Reunião',
            'CEJAM METT',
            'Outros',
        ];

        $instituicoes = [
            'CEJAM',
            'SMS',
            'Coordenadoria',
            'STS',
            'Outros',
        ];

        $dataInicial = $request->filled('data_inicial')
            ? $request->input('data_inicial')
            : null;

        $dataFinal = $request->filled('data_final')
            ? $request->input('data_final')
            : null;

        $unidadeId = $request->filled('unidade_id')
            ? (int) $request->input('unidade_id')
            : null;

        $tipoAtividade = $request->input('tipo_atividade');
        $instituicao = $request->input('instituicao_responsavel');
        $cboCodigo = $request->input('cbo_codigo');

        /*
         * Base do relatório.
         *
         * O filtro CEJAM é aplicado diretamente em unidades.os.
         * Não usamos LIKE, pois a regra informada é os = "cejam".
         */
        $base = AtividadeExterna::query()
            ->join(
                'unidades',
                'unidades.idunidade',
                '=',
                'atividades_externas.unidade_id'
            )
            ->where('unidades.os', 'cejam');

        if ($dataInicial) {
            $base->whereDate('atividades_externas.data', '>=', $dataInicial);
        }

        if ($dataFinal) {
            $base->whereDate('atividades_externas.data', '<=', $dataFinal);
        }

        if ($unidadeId) {
            $base->where('atividades_externas.unidade_id', $unidadeId);
        }

        if ($tipoAtividade) {
            $base->where(
                'atividades_externas.tipo_atividade',
                $tipoAtividade
            );
        }

        if ($instituicao) {
            $base->where(
                'atividades_externas.instituicao_responsavel',
                $instituicao
            );
        }

        /*
         * CBO é obtido pela relação existente no banco:
         * colaboradores.codigo = cbo.codigo.
         */
        if ($cboCodigo) {
            $base->whereExists(function ($query) use ($cboCodigo) {
                $query->select(DB::raw(1))
                    ->from('atividade_externa_colaboradores as aec')
                    ->join(
                        'colaboradores as c',
                        'c.id_colab',
                        '=',
                        'aec.colaborador_id'
                    )
                    ->join(
                        'cbo',
                        'cbo.codigo',
                        '=',
                        'c.codigo'
                    )
                    ->whereColumn(
                        'aec.atividade_externa_id',
                        'atividades_externas.id'
                    )
                    ->where('cbo.codigo', $cboCodigo);
            });
        }

        $atividades = $base
            ->select(
                'atividades_externas.*',
                'unidades.unidade as unidade_nome'
            )
            ->with([
                'usuario',
                'participantes.colaborador',
            ])
            ->orderByDesc('atividades_externas.data')
            ->orderByDesc('atividades_externas.hora_inicio')
            ->get();

        $atividadeIds = $atividades->pluck('id')->values();

        /*
         * CBOs disponíveis para o filtro.
         * Também ficam restritos aos colaboradores vinculados
         * às atividades de unidades CEJAM.
         */
        $cbos = DB::table('atividade_externa_colaboradores as aec')
            ->join(
                'atividades_externas as ae',
                'ae.id',
                '=',
                'aec.atividade_externa_id'
            )
            ->join(
                'unidades as u',
                'u.idunidade',
                '=',
                'ae.unidade_id'
            )
            ->join(
                'colaboradores as c',
                'c.id_colab',
                '=',
                'aec.colaborador_id'
            )
            ->join(
                'cbo',
                'cbo.codigo',
                '=',
                'c.codigo'
            )
            ->where('u.os', 'cejam')
            ->whereNull('ae.deleted_at')
            ->select(
                'cbo.codigo',
                'cbo.descricao'
            )
            ->distinct()
            ->orderBy('cbo.descricao')
            ->get();

        /*
         * Função para calcular horas com segurança.
         * Retorna minutos, evitando problemas com horários.
         */
        $minutosEntre = static function ($inicio, $fim) {
            if (!$inicio || !$fim) {
                return 0;
            }

            $inicio = substr((string) $inicio, 0, 8);
            $fim = substr((string) $fim, 0, 8);

            [$hi, $mi, $si] = array_map('intval', explode(':', $inicio));
            [$hf, $mf, $sf] = array_map('intval', explode(':', $fim));

            $segInicio = ($hi * 3600) + ($mi * 60) + $si;
            $segFim = ($hf * 3600) + ($mf * 60) + $sf;

            if ($segFim < $segInicio) {
                return 0;
            }

            return intdiv($segFim - $segInicio, 60);
        };

        $atividadeMinutos = 0;
        $deslocamentoMinutos = 0;
        $participantesTotal = 0;

        foreach ($atividades as $atividade) {
            $atividadeMinutos += $minutosEntre(
                $atividade->hora_inicio,
                $atividade->hora_fim
            );

            if ($atividade->contabiliza_deslocamento) {
                $deslocamentoMinutos +=
                    $minutosEntre(
                        $atividade->hora_saida_unidade,
                        $atividade->hora_chegada_local
                    )
                    +
                    $minutosEntre(
                        $atividade->hora_saida_local,
                        $atividade->hora_retorno_unidade
                    );
            }

            $participantesTotal += $atividade->participantes->count();
        }

        $totalMinutos = $atividadeMinutos + $deslocamentoMinutos;

        $formatarHoras = static function (int $minutos): string {
            $horas = intdiv($minutos, 60);
            $restantes = $minutos % 60;

            return sprintf('%02d:%02d', $horas, $restantes);
        };

        /*
         * Indicadores.
         */
        $totalAtividades = $atividades->count();

        $unidadesComAtividade = $atividades
            ->pluck('unidade_id')
            ->unique()
            ->count();

        /*
         * Dados para gráficos.
         */
        $porUnidade = $atividades
            ->groupBy('unidade_nome')
            ->map(fn ($itens) => $itens->count())
            ->sortDesc();

        $porTipo = $atividades
            ->groupBy('tipo_atividade')
            ->map(fn ($itens) => $itens->count())
            ->sortDesc();

        $porInstituicao = $atividades
            ->groupBy('instituicao_responsavel')
            ->map(fn ($itens) => $itens->count())
            ->sortDesc();

        /*
         * Participantes por CBO.
         */
        $porCbo = DB::table('atividade_externa_colaboradores as aec')
            ->join(
                'atividades_externas as ae',
                'ae.id',
                '=',
                'aec.atividade_externa_id'
            )
            ->join(
                'unidades as u',
                'u.idunidade',
                '=',
                'ae.unidade_id'
            )
            ->join(
                'colaboradores as c',
                'c.id_colab',
                '=',
                'aec.colaborador_id'
            )
            ->join(
                'cbo',
                'cbo.codigo',
                '=',
                'c.codigo'
            )
            ->where('u.os', 'cejam')
            ->whereNull('ae.deleted_at')
            ->when($dataInicial, function ($query) use ($dataInicial) {
                $query->whereDate('ae.data', '>=', $dataInicial);
            })
            ->when($dataFinal, function ($query) use ($dataFinal) {
                $query->whereDate('ae.data', '<=', $dataFinal);
            })
            ->when($unidadeId, function ($query) use ($unidadeId) {
                $query->where('ae.unidade_id', $unidadeId);
            })
            ->when($tipoAtividade, function ($query) use ($tipoAtividade) {
                $query->where('ae.tipo_atividade', $tipoAtividade);
            })
            ->when($instituicao, function ($query) use ($instituicao) {
                $query->where(
                    'ae.instituicao_responsavel',
                    $instituicao
                );
            })
            ->when($cboCodigo, function ($query) use ($cboCodigo) {
                $query->where('cbo.codigo', $cboCodigo);
            })
            ->select(
                'cbo.descricao',
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('cbo.descricao')
            ->orderByDesc('total')
            ->get();

        /*
         * Para cada atividade, monta os nomes dos participantes e
         * seus CBOs sem depender de idcbo, que não existe na tabela
         * colaboradores.
         */
        foreach ($atividades as $atividade) {
            $atividade->participantes_formatados = $atividade
                ->participantes
                ->map(function ($participante) {
                    $colaborador = $participante->colaborador;

                    if (!$colaborador) {
                        return null;
                    }

                    $cboDescricao = DB::table('cbo')
                        ->where('codigo', $colaborador->codigo)
                        ->value('descricao');

                    return [
                        'nome' => $colaborador->nome,
                        'cbo' => $cboDescricao ?: 'CBO não informado',
                    ];
                })
                ->filter()
                ->values();

            $atividade->atividade_minutos = $minutosEntre(
                $atividade->hora_inicio,
                $atividade->hora_fim
            );

            $atividade->deslocamento_minutos = $atividade
                ->contabiliza_deslocamento
                ? (
                    $minutosEntre(
                        $atividade->hora_saida_unidade,
                        $atividade->hora_chegada_local
                    )
                    +
                    $minutosEntre(
                        $atividade->hora_saida_local,
                        $atividade->hora_retorno_unidade
                    )
                )
                : 0;

            $atividade->total_minutos =
                $atividade->atividade_minutos
                + $atividade->deslocamento_minutos;

            $atividade->atividade_horas = $formatarHoras(
                $atividade->atividade_minutos
            );

            $atividade->deslocamento_horas = $formatarHoras(
                $atividade->deslocamento_minutos
            );

            $atividade->total_horas = $formatarHoras(
                $atividade->total_minutos
            );
        }

        return view(
            'atividades_externas.central',
            compact(
                'unidadesCejam',
                'tiposAtividade',
                'instituicoes',
                'cbos',
                'atividades',
                'totalAtividades',
                'participantesTotal',
                'atividadeMinutos',
                'deslocamentoMinutos',
                'totalMinutos',
                'unidadesComAtividade',
                'porUnidade',
                'porTipo',
                'porInstituicao',
                'porCbo',
                'formatarHoras'
            )
        );
    }
}
