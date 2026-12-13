<?php

namespace App\Http\Controllers\AtividadesExternas;

use App\Http\Controllers\Controller;
use App\Models\AtividadesExternas\AtividadeExterna;
use App\Models\Cbo;
use App\Models\Colaboradores;
use App\Models\FuncaoColaborador;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AtividadeExternaRelatorioCentralController extends Controller
{
    /**
     * Relatório das atividades externas da unidade do usuário logado.
     */
    public function index(Request $request)
    {
        $usuario = Auth::user();

        if (!$usuario || !$usuario->idunidade) {
            abort(403);
        }

        /*
         * Período padrão:
         * mês atual.
         */
        $dataInicial = $request->input(
            'data_inicial',
            now()->startOfMonth()->format('Y-m-d')
        );

        $dataFinal = $request->input(
            'data_final',
            now()->format('Y-m-d')
        );

        $tipoAtividade = $request->input('tipo_atividade');
        $instituicaoResponsavel = $request->input('instituicao_responsavel');
        $colaboradorId = $request->input('colaborador_id');
        $cboCodigo = $request->input('cbo_codigo');
$funcaoId = $request->input('funcao_id');

        /*
         * Colaboradores da unidade.
         */
        $colaboradores = Colaboradores::query()
            ->where('colaboradores.id_unidade_exercicio', $usuario->idunidade)
            ->where('colaboradores.ativo', true)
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
            ->select(
                'colaboradores.id_colab',
                'colaboradores.nome',
                'colaboradores.codigo',
                'cbo.descricao as cbo_descricao',
                'funcoes_colaboradores.descricao as funcao_descricao'
            )
            ->orderBy('colaboradores.nome')
            ->get();

        /*
         * CBOs existentes nos colaboradores da unidade.
         */
        $cbos = Cbo::query()
            ->whereIn(
                'codigo',
                Colaboradores::query()
                    ->where(
                        'id_unidade_exercicio',
                        $usuario->idunidade
                    )
                    ->where('ativo', true)
                    ->whereNotNull('codigo')
                    ->select('codigo')
            )
            ->orderBy('descricao')
            ->get();

        /*
         * Funções que realmente já foram utilizadas em
         * atividades externas lançadas pela unidade.
         *
         * A função NÃO é buscada somente no cadastro de
         * colaboradores da unidade.
         *
         * A regra é:
         *
         * Unidade
         *     ↓
         * Atividades externas já lançadas
         *     ↓
         * Participantes dessas atividades
         *     ↓
         * Função dos participantes
         *
         * Portanto:
         *
         * - se a unidade ainda não lançou nenhuma atividade,
         *   o filtro ficará somente com "Todas";
         * - se já lançou uma atividade com Enfermeiro,
         *   Enfermeiro aparecerá;
         * - uma função cadastrada na unidade, mas que nunca
         *   participou de uma atividade lançada, não aparecerá.
         *
         * As atividades excluídas logicamente também não entram.
         */
        $funcoes = FuncaoColaborador::query()
            ->join(
                'colaboradores',
                'colaboradores.id_funcao',
                '=',
                'funcoes_colaboradores.id_funcao'
            )
            ->join(
                'atividade_externa_colaboradores',
                'atividade_externa_colaboradores.colaborador_id',
                '=',
                'colaboradores.id_colab'
            )
            ->join(
                'atividades_externas',
                'atividades_externas.id',
                '=',
                'atividade_externa_colaboradores.atividade_externa_id'
            )
            ->where(
                'atividades_externas.unidade_id',
                $usuario->idunidade
            )
            ->whereNull('atividades_externas.deleted_at')
            ->whereNotNull('colaboradores.id_funcao')
            ->where('funcoes_colaboradores.ativo', true)
            ->select(
                'funcoes_colaboradores.id_funcao',
                'funcoes_colaboradores.descricao'
            )
            ->distinct()
            ->orderBy('funcoes_colaboradores.descricao')
            ->get();

        /*
         * Consulta principal.
         *
         * SoftDeletes faz com que registros excluídos
         * logicamente não sejam retornados.
         */
        $atividades = AtividadeExterna::query()
            ->with([
                'unidade',
                'usuario',
            ])
            ->where(
                'atividades_externas.unidade_id',
                $usuario->idunidade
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
         * Participantes.
         *
         * O CBO é obtido através de:
         *
         * colaboradores.codigo = cbo.codigo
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
            ->where(
                'atividades_externas.unidade_id',
                $usuario->idunidade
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
                'funcoes_colaboradores.descricao as funcao_descricao'
            )
            ->orderBy('colaboradores.nome')
            ->get()
            ->groupBy('atividade_externa_id');

        /*
         * Totais.
         */
        $totalAtividades = $atividades->count();

        $totalParticipantes = $atividades
            ->sum(function ($atividade) use ($participantes) {
                return $participantes
                    ->get($atividade->id, collect())
                    ->count();
            });

        /*
         * Cálculo das horas.
         */
        $totalMinutosAtividade = 0;
        $totalMinutosDeslocamento = 0;

        foreach ($atividades as $atividade) {

            if (
                $atividade->hora_inicio &&
                $atividade->hora_fim
            ) {
                $inicio = strtotime(
                    $atividade->hora_inicio
                );

                $fim = strtotime(
                    $atividade->hora_fim
                );

                if ($fim >= $inicio) {
                    $totalMinutosAtividade +=
                        (int) (($fim - $inicio) / 60);
                }
            }

            if ($atividade->contabiliza_deslocamento) {

                $horariosDeslocamento = [
                    [
                        $atividade->hora_saida_unidade,
                        $atividade->hora_chegada_local,
                    ],
                    [
                        $atividade->hora_saida_local,
                        $atividade->hora_retorno_unidade,
                    ],
                ];

                foreach ($horariosDeslocamento as $horario) {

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

        return view(
            'atividades_externas.relatorios.unidade',
            compact(
                'atividades',
                'participantes',
                'colaboradores',
                'cbos',
                'dataInicial',
                'dataFinal',
                'tipoAtividade',
                'instituicaoResponsavel',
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