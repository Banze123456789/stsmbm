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
         * Lista de funções utilizadas pelos colaboradores.
         */
        $funcoes = FuncaoColaborador::query()
            ->whereIn(
                'id_funcao',
                Colaboradores::query()
                    ->where('ativo', true)
                    ->whereNotNull('id_funcao')
                    ->select('id_funcao')
            )
            ->where('ativo', true)
            ->orderBy('descricao')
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
}