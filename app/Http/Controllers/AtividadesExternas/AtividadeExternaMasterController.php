<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExterna;
use App\Models\Cbo;
use App\Models\Colaboradores;
use App\Models\FuncaoColaborador;
use App\Models\Unidade;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AtividadeExternaMasterController extends Controller
{
    /**
     * Relatório Master de Atividades Externas.
     *
     * Permite consultar atividades de todas as unidades.
     */
    public function index(Request $request)
    {
        $usuario = Auth::user();

        if (!$usuario) {
            abort(403);
        }

        $dataInicial = $request->input(
            'data_inicial',
            now()->startOfMonth()->format('Y-m-d')
        );

        $dataFinal = $request->input(
            'data_final',
            now()->format('Y-m-d')
        );

        $unidadeId = $request->input('unidade_id');
        $tipoAtividade = $request->input('tipo_atividade');
        $instituicaoResponsavel = $request->input(
            'instituicao_responsavel'
        );
        $colaboradorId = $request->input('colaborador_id');
        $cboCodigo = $request->input('cbo_codigo');
        $funcaoId = $request->input('funcao_id');
        $modalidade = $request->input('modalidade');

        /*
         * Todas as unidades para o filtro do Master.
         */
        $unidades = Unidade::query()
            ->orderBy('unidade')
            ->get();

        /*
         * Todos os colaboradores ativos, com CBO e unidade.
         *
         * O CBO é relacionado pelo campo colaboradores.codigo,
         * pois a tabela colaboradores não possui idcbo.
         */
        $colaboradores = Colaboradores::query()
            ->where('colaboradores.ativo', true)
            ->leftJoin(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->leftJoin(
                'unidades',
                'colaboradores.id_unidade_exercicio',
                '=',
                'unidades.idunidade'
            )
            ->select(
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'colaboradores.id_unidade_exercicio',
                'cbo.descricao as cbo_descricao',
                'unidades.unidade as unidade_nome'
            )
            ->orderBy('colaboradores.nome')
            ->get();

        /*
         * Lista de CBOs para o filtro.
         */
        $cbos = Cbo::query()
            ->whereNotNull('codigo')
            ->orderBy('descricao')
            ->get();

        /*
         * Lista de funções já utilizadas em atividades externas.
         *
         * No Master, a regra é global: a função entra no filtro
         * somente se algum colaborador com essa função já tiver
         * participado de uma atividade externa lançada.
         *
         * A unidade selecionada NÃO limita esta lista. Se nenhuma
         * unidade tiver lançado uma atividade com determinada função,
         * ela não aparece no filtro.
         */
        $funcoes = FuncaoColaborador::query()
            ->whereIn(
                'funcoes_colaboradores.id_funcao',
                DB::table('atividade_externa_colaboradores as aec')
                    ->join(
                        'atividades_externas as ae',
                        'ae.id',
                        '=',
                        'aec.atividade_externa_id'
                    )
                    ->join(
                        'colaboradores as c',
                        'c.id_colab',
                        '=',
                        'aec.colaborador_id'
                    )
                    ->whereNotNull('c.id_funcao')
                    ->whereNull('ae.deleted_at')
                    ->select('c.id_funcao')
                    ->distinct()
            )
            ->where('funcoes_colaboradores.ativo', true)
            ->orderBy('funcoes_colaboradores.descricao')
            ->get();

        /*
         * Atividades de todas as unidades.
         *
         * A restrição por unidade somente é aplicada
         * quando o usuário seleciona uma unidade no filtro.
         */
        $atividades = AtividadeExterna::query()
            ->with([
                'unidade',
                'usuario',
            ])
            ->when(
                $unidadeId,
                function ($query) use ($unidadeId) {
                    $query->where(
                        'atividades_externas.unidade_id',
                        $unidadeId
                    );
                }
            )
            ->whereBetween(
                'atividades_externas.data',
                [$dataInicial, $dataFinal]
            )
            ->when(
                $tipoAtividade,
                function ($query) use ($tipoAtividade) {
                    $query->where(
                        'atividades_externas.tipo_atividade',
                        $tipoAtividade
                    );
                }
            )
            ->when(
                $instituicaoResponsavel,
                function ($query) use ($instituicaoResponsavel) {
                    $query->where(
                        'atividades_externas.instituicao_responsavel',
                        $instituicaoResponsavel
                    );
                }
            )
            ->when(
                $modalidade,
                function ($query) use ($modalidade) {
                    $query->where(
                        'atividades_externas.modalidade',
                        $modalidade
                    );
                }
            )
            ->when(
                $colaboradorId,
                function ($query) use ($colaboradorId) {
                    $query->whereHas(
                        'participantes',
                        function ($subQuery) use ($colaboradorId) {
                            $subQuery->where(
                                'colaborador_id',
                                $colaboradorId
                            );
                        }
                    );
                }
            )
            ->when(
                $cboCodigo,
                function ($query) use ($cboCodigo) {
                    $query->whereHas(
                        'participantes.colaborador',
                        function ($subQuery) use ($cboCodigo) {
                            $subQuery->where(
                                'codigo',
                                $cboCodigo
                            );
                        }
                    );
                }
            )
            ->when(
                $funcaoId,
                function ($query) use ($funcaoId) {
                    $query->whereHas(
                        'participantes.colaborador',
                        function ($subQuery) use ($funcaoId) {
                            $subQuery->where(
                                'id_funcao',
                                $funcaoId
                            );
                        }
                    );
                }
            )
            ->orderByDesc('atividades_externas.data')
            ->orderBy('atividades_externas.hora_inicio')
            ->get();

        /*
         * Participantes das atividades.
         *
         * O CBO é obtido pelo código do colaborador.
         */
        $participantes = DB::table(
            'atividade_externa_colaboradores'
        )
            ->join(
                'atividades_externas',
                'atividades_externas.id',
                '=',
                'atividade_externa_colaboradores.atividade_externa_id'
            )
            ->join(
                'colaboradores',
                'colaboradores.id_colab',
                '=',
                'atividade_externa_colaboradores.colaborador_id'
            )
            ->leftJoin(
                'cbo',
                'colaboradores.codigo',
                '=',
                'cbo.codigo'
            )
            ->leftJoin(
                'funcoes_colaboradores',
                'colaboradores.id_funcao',
                '=',
                'funcoes_colaboradores.id_funcao'
            )
            ->leftJoin(
                'unidades',
                'colaboradores.id_unidade_exercicio',
                '=',
                'unidades.idunidade'
            )
            ->whereBetween(
                'atividades_externas.data',
                [$dataInicial, $dataFinal]
            )
            ->when(
                $unidadeId,
                function ($query) use ($unidadeId) {
                    $query->where(
                        'atividades_externas.unidade_id',
                        $unidadeId
                    );
                }
            )
            ->when(
                $tipoAtividade,
                function ($query) use ($tipoAtividade) {
                    $query->where(
                        'atividades_externas.tipo_atividade',
                        $tipoAtividade
                    );
                }
            )
            ->when(
                $instituicaoResponsavel,
                function ($query) use ($instituicaoResponsavel) {
                    $query->where(
                        'atividades_externas.instituicao_responsavel',
                        $instituicaoResponsavel
                    );
                }
            )
            ->when(
                $modalidade,
                function ($query) use ($modalidade) {
                    $query->where(
                        'atividades_externas.modalidade',
                        $modalidade
                    );
                }
            )
            ->when(
                $colaboradorId,
                function ($query) use ($colaboradorId) {
                    $query->where(
                        'atividade_externa_colaboradores.colaborador_id',
                        $colaboradorId
                    );
                }
            )
            ->when(
                $cboCodigo,
                function ($query) use ($cboCodigo) {
                    $query->where(
                        'colaboradores.codigo',
                        $cboCodigo
                    );
                }
            )
            ->when(
                $funcaoId,
                function ($query) use ($funcaoId) {
                    $query->where(
                        'colaboradores.id_funcao',
                        $funcaoId
                    );
                }
            )
            ->select(
                'atividade_externa_colaboradores.atividade_externa_id',
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as cbo_descricao',
                'funcoes_colaboradores.descricao as funcao_descricao',
                'unidades.unidade as unidade_nome'
            )
            ->orderBy('colaboradores.nome')
            ->get()
            ->groupBy('atividade_externa_id');

        /*
         * Totais do relatório.
         */
        $totalAtividades = $atividades->count();
        $totalParticipantes = 0;
        $totalMinutosAtividade = 0;
        $totalMinutosDeslocamento = 0;

        foreach ($atividades as $atividade) {
            $totalParticipantes += $participantes
                ->get($atividade->id, collect())
                ->count();

            if (
                $atividade->hora_inicio &&
                $atividade->hora_fim
            ) {
                $inicio = strtotime($atividade->hora_inicio);
                $fim = strtotime($atividade->hora_fim);

                if ($fim >= $inicio) {
                    $totalMinutosAtividade +=
                        (int) (($fim - $inicio) / 60);
                }
            }

            if ($atividade->contabiliza_deslocamento) {
                $horarios = [
                    [
                        $atividade->hora_saida_unidade,
                        $atividade->hora_chegada_local,
                    ],
                    [
                        $atividade->hora_saida_local,
                        $atividade->hora_retorno_unidade,
                    ],
                ];

                foreach ($horarios as $horario) {
                    if (
                        !empty($horario[0]) &&
                        !empty($horario[1])
                    ) {
                        $inicio = strtotime($horario[0]);
                        $fim = strtotime($horario[1]);

                        if ($fim >= $inicio) {
                            $totalMinutosDeslocamento +=
                                (int) (($fim - $inicio) / 60);
                        }
                    }
                }
            }
        }

        $totalMinutos =
            $totalMinutosAtividade +
            $totalMinutosDeslocamento;

        /*
         * Relatório Master.
         *
         * Arquivo:
         * resources/views/atividades_externas/relatorios/master.blade.php
         */
        return view(
            'atividades_externas.relatorios.master',
            compact(
                'atividades',
                'participantes',
                'unidades',
                'colaboradores',
                'cbos',
                'dataInicial',
                'dataFinal',
                'unidadeId',
                'tipoAtividade',
                'instituicaoResponsavel',
                'modalidade',
                'colaboradorId',
                'cboCodigo',
                'funcoes',
                'funcaoId',
                'totalAtividades',
                'totalParticipantes',
                'totalMinutosAtividade',
                'totalMinutosDeslocamento',
                'totalMinutos'
            )
        );
    }

    /**
     * Exporta para Excel o mesmo relatório detalhado exibido na tela Master.
     * Utiliza HTML compatível com Excel, sem instalar bibliotecas adicionais.
     */
    public function exportarExcel(Request $request)
    {
        $dataInicial = $request->input('data_inicial', now()->startOfMonth()->format('Y-m-d'));
        $dataFinal = $request->input('data_final', now()->format('Y-m-d'));
        $unidadeId = $request->input('unidade_id');
        $tipoAtividade = $request->input('tipo_atividade');
        $instituicaoResponsavel = $request->input('instituicao_responsavel');
        $colaboradorId = $request->input('colaborador_id');
        $cboCodigo = $request->input('cbo_codigo');
        $funcaoId = $request->input('funcao_id');
        $modalidade = $request->input('modalidade');

        $atividades = AtividadeExterna::query()
            ->with('unidade')
            ->whereBetween('atividades_externas.data', [$dataInicial, $dataFinal])
            ->whereHas('unidade', function ($query) {
                $query->whereRaw('LOWER(TRIM(COALESCE(os, \'\'))) = ?', ['cejam']);
            })
            ->when($unidadeId, function ($query) use ($unidadeId) {
                $query->where('atividades_externas.unidade_id', $unidadeId);
            })
            ->when($tipoAtividade, function ($query) use ($tipoAtividade) {
                $query->where('atividades_externas.tipo_atividade', $tipoAtividade);
            })
            ->when($instituicaoResponsavel, function ($query) use ($instituicaoResponsavel) {
                $query->where('atividades_externas.instituicao_responsavel', $instituicaoResponsavel);
            })
            ->when($modalidade, function ($query) use ($modalidade) {
                $query->where('atividades_externas.modalidade', $modalidade);
            })
            ->when($colaboradorId, function ($query) use ($colaboradorId) {
                $query->whereHas('participantes', function ($subQuery) use ($colaboradorId) {
                    $subQuery->where('colaborador_id', $colaboradorId);
                });
            })
            ->when($cboCodigo, function ($query) use ($cboCodigo) {
                $query->whereHas('participantes.colaborador', function ($subQuery) use ($cboCodigo) {
                    $subQuery->where('codigo', $cboCodigo);
                });
            })
            ->when($funcaoId, function ($query) use ($funcaoId) {
                $query->whereHas('participantes.colaborador', function ($subQuery) use ($funcaoId) {
                    $subQuery->where('id_funcao', $funcaoId);
                });
            })
            ->orderByDesc('atividades_externas.data')
            ->orderBy('atividades_externas.hora_inicio')
            ->get();

        $participantes = DB::table('atividade_externa_colaboradores')
            ->join('atividades_externas', 'atividades_externas.id', '=', 'atividade_externa_colaboradores.atividade_externa_id')
            ->join('colaboradores', 'colaboradores.id_colab', '=', 'atividade_externa_colaboradores.colaborador_id')
            ->leftJoin('funcoes_colaboradores', 'colaboradores.id_funcao', '=', 'funcoes_colaboradores.id_funcao')
            ->whereBetween('atividades_externas.data', [$dataInicial, $dataFinal])
            ->when($unidadeId, function ($query) use ($unidadeId) {
                $query->where('atividades_externas.unidade_id', $unidadeId);
            })
            ->when($tipoAtividade, function ($query) use ($tipoAtividade) {
                $query->where('atividades_externas.tipo_atividade', $tipoAtividade);
            })
            ->when($instituicaoResponsavel, function ($query) use ($instituicaoResponsavel) {
                $query->where('atividades_externas.instituicao_responsavel', $instituicaoResponsavel);
            })
            ->when($modalidade, function ($query) use ($modalidade) {
                $query->where('atividades_externas.modalidade', $modalidade);
            })
            ->when($colaboradorId, function ($query) use ($colaboradorId) {
                $query->where('atividade_externa_colaboradores.colaborador_id', $colaboradorId);
            })
            ->when($cboCodigo, function ($query) use ($cboCodigo) {
                $query->where('colaboradores.codigo', $cboCodigo);
            })
            ->when($funcaoId, function ($query) use ($funcaoId) {
                $query->where('colaboradores.id_funcao', $funcaoId);
            })
            ->select(
                'atividade_externa_colaboradores.atividade_externa_id',
                'colaboradores.nome',
                'funcoes_colaboradores.descricao as funcao_descricao'
            )
            ->orderBy('colaboradores.nome')
            ->get()
            ->groupBy('atividade_externa_id');

        $minutosEntre = function ($inicio, $fim) {
            if (!$inicio || !$fim) {
                return 0;
            }

            $inicio = strtotime((string) $inicio);
            $fim = strtotime((string) $fim);

            return $fim >= $inicio ? (int) (($fim - $inicio) / 60) : 0;
        };

        $formatarHoras = function ($minutos) {
            return sprintf('%02d:%02d', intdiv((int) $minutos, 60), (int) $minutos % 60);
        };

        $escape = function ($valor) {
            return htmlspecialchars((string) ($valor ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        };

        $totalMinutosAtividadeProfissionais = 0;
        $totalMinutosDeslocamentoProfissionais = 0;
        $linhas = '';

        foreach ($atividades as $atividade) {
            $participantesAtividade = $participantes->get($atividade->id, collect());
            $quantidadeParticipantes = $participantesAtividade->count();

            $minAtividade = $minutosEntre($atividade->hora_inicio, $atividade->hora_fim);
            $minDeslocamento = 0;

            if ($atividade->contabiliza_deslocamento) {
                $minDeslocamento =
                    $minutosEntre($atividade->hora_saida_unidade, $atividade->hora_chegada_local) +
                    $minutosEntre($atividade->hora_saida_local, $atividade->hora_retorno_unidade);
            }

            $totalMinutosAtividadeProfissionais += $minAtividade * $quantidadeParticipantes;
            $totalMinutosDeslocamentoProfissionais += $minDeslocamento * $quantidadeParticipantes;

            $data = $atividade->data ? $atividade->data->format('d/m/Y') : '';
            $unidade = $atividade->unidade->unidade ?? 'Unidade não informada';
            // Atividade e descrição são exportadas em colunas separadas.
            $atividadeTexto = (string) ($atividade->tipo_atividade ?? '');
            $descricaoAtividade = (string) ($atividade->descricao_atividade ?? '');
            $instituicao = (string) ($atividade->instituicao_responsavel ?? '');
            if ($atividade->instituicao_responsavel === 'Outros' && $atividade->outra_instituicao) {
                $instituicao .= ' - ' . $atividade->outra_instituicao;
            }
            $periodo = (string) ($atividade->periodo ?? '');
            $periodo .= ' (' . substr((string) $atividade->hora_inicio, 0, 5) . ' - ' . substr((string) $atividade->hora_fim, 0, 5) . ')';
            // Cada participante recebe a duração integral da atividade.
            // Os totais gerais acima continuam multiplicados pela quantidade de participantes.
            $linhasParticipantes = $participantesAtividade->isNotEmpty()
                ? $participantesAtividade
                : collect([null]);

            foreach ($linhasParticipantes as $participante) {
                $nomeParticipante = $participante
                    ? $participante->nome
                    : 'Nenhum participante';

                if ($participante && !empty($participante->funcao_descricao)) {
                    $nomeParticipante .= ' (Função: ' . $participante->funcao_descricao . ')';
                }

                $totalProfissional = $minAtividade + $minDeslocamento;

                $linhas .= '<tr>';
                $linhas .= '<td>' . $escape($data) . '</td>';
                $linhas .= '<td>' . $escape($unidade) . '</td>';
                $linhas .= '<td>' . $escape($atividadeTexto) . '</td>';
                $linhas .= '<td>' . $escape($descricaoAtividade) . '</td>';
                $linhas .= '<td>' . $escape($atividade->modalidade ?: 'Não informada') . '</td>';
                $linhas .= '<td>' . $escape($instituicao) . '</td>';
                $linhas .= '<td>' . $escape($periodo) . '</td>';
                $linhas .= '<td>' . $escape($nomeParticipante) . '</td>';
                $linhas .= '<td style="mso-number-format:\'\@\';">' . $escape($formatarHoras($minAtividade)) . '</td>';
                $linhas .= '<td style="mso-number-format:\'\@\';">' . $escape($formatarHoras($minDeslocamento)) . '</td>';
                $linhas .= '<td style="mso-number-format:\'\@\'; font-weight:bold;">' . $escape($formatarHoras($totalProfissional)) . '</td>';
                $linhas .= '</tr>';
            }
        }

        $totalMinutosProfissionais = $totalMinutosAtividadeProfissionais + $totalMinutosDeslocamentoProfissionais;
        $linhas .= '<tr style="font-weight:bold;background:#f1f5f9;">';
        $linhas .= '<td colspan="8" style="text-align:right;">Totais:</td>';
        $linhas .= '<td>' . $escape($formatarHoras($totalMinutosAtividadeProfissionais)) . '</td>';
        $linhas .= '<td>' . $escape($formatarHoras($totalMinutosDeslocamentoProfissionais)) . '</td>';
        $linhas .= '<td>' . $escape($formatarHoras($totalMinutosProfissionais)) . '</td>';
        $linhas .= '</tr>';

        $html = '<html><head><meta charset="UTF-8"></head><body>';
        $html .= '<table border="1">';
        $html .= '<thead><tr style="font-weight:bold;background:#dbeafe;">';
        $cabecalhos = ['Data', 'Unidade', 'Atividade', 'Descrição', 'Modalidade', 'Instituição', 'Período', 'Profissional', 'Atividade / profissional', 'Deslocamento / profissional', 'Total profissional'];
        foreach ($cabecalhos as $cabecalho) {
            $html .= '<th>' . $escape($cabecalho) . '</th>';
        }
        $html .= '</tr></thead><tbody>' . $linhas . '</tbody></table></body></html>';

        $nomeArquivo = 'atividades_externas_master_' . now()->format('Ymd_His') . '.xls';

        return response($html, 200, [
            'Content-Type' => 'application/vnd.ms-excel; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $nomeArquivo . '"',
            'Cache-Control' => 'max-age=0, no-cache, no-store, must-revalidate',
        ]);
    }

}