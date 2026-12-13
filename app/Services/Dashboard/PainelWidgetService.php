<?php

namespace App\Services\Dashboard;

use App\Models\PainelChamador\PainelFilaAtendimento;
use App\Models\PainelChamador\PainelFilaStatusAtendimento;
use App\Models\Unidade;
use App\Models\Sts;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;

class PainelWidgetService
{
    /**
     * Retorna todas as informações necessárias
     * para as visões do Painel.
     *
     * A permissão da visão é definida através de:
     *
     * painel_unidade
     * painel_consolidado
     */
    public function dados(): array
    {
        return [
            'tem_unidade' => $this->temVisao('painel_unidade'),

            'tem_consolidado' => $this->temVisao(
                'painel_consolidado'
            ),

            'unidade' => $this->dadosUnidade(),

            'consolidado' => $this->dadosConsolidado(),
        ];
    }

    /**
     * Verifica se o usuário possui determinada visão.
     */
    public function temVisao(string $chave): bool
    {
        $usuario = Auth::user();

        if (!$usuario) {
            return false;
        }

        return $usuario
            ->dashboards()
            ->where('dashboards.chave', $chave)
            ->where('dashboards.ativo', true)
            ->exists();
    }

    /**
     * Dados da visão Unidade.
     *
     * Mostra somente os dados da unidade
     * do usuário logado.
     */
    public function dadosUnidade(): array
    {
        $usuario = Auth::user();

        if (!$usuario || !$usuario->idunidade) {
            return $this->dadosVazios();
        }

        $base = $this->baseConsulta(
            collect([
                $usuario->idunidade
            ])
        );

        return [
            'idunidade' => $usuario->idunidade,

            'unidade' => $usuario->unidade->unidade ?? '-',

            'aguardando' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    1
                )
                ->count(),

            'chamando' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    2
                )
                ->count(),

            'finalizados' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    3
                )
                ->count(),

            'evasao' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    4
                )
                ->count(),
        ];
    }

    /**
     * Dados da visão Consolidado.
     *
     * Mostra todas as unidades que possuem
     * movimentação/configuração no Painel.
     */
    public function dadosConsolidado(): array
    {
        $unidades = $this->unidadesConfiguradas();

        $idsUnidades = $unidades
            ->pluck('idunidade');

        $base = $this->baseConsulta(
            $idsUnidades
        );

        return [
            'unidades' => $unidades,

            'aguardando' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    1
                )
                ->count(),

            'chamando' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    2
                )
                ->count(),

            'finalizados' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    3
                )
                ->count(),

            'evasao' => (clone $base)
                ->where(
                    'painel_fila_status_atendimento.painel_status_atendimento_id',
                    4
                )
                ->count(),

            'porUnidade' => $this->dadosPorUnidade(
                $idsUnidades
            ),
        ];
    }

    /**
     * Consulta base do Painel.
     */
    private function baseConsulta($idsUnidades)
    {
        return PainelFilaStatusAtendimento::query()

            ->join(
                'painel_fila_atendimentos as pfa',
                'pfa.id',
                '=',
                'painel_fila_status_atendimento.painel_fila_atendimentos_id'
            )

            ->whereIn(
                'pfa.idunidade',
                $idsUnidades
            )

            ->where(
                'painel_fila_status_atendimento.ativo',
                true
            )

            ->whereDate(
                'painel_fila_status_atendimento.created_at',
                today()
            );
    }

    /**
     * Retorna todas as unidades que possuem Painel.
     *
     * Mantém a mesma regra que já existia no sistema:
     * a unidade é considerada configurada quando existe
     * registro em painel_fila_atendimentos.
     *
     * Agora também retorna a STS da unidade.
     */
    private function unidadesConfiguradas(): Collection
    {
        return PainelFilaAtendimento::query()

            ->join(
                'unidades as u',
                'u.idunidade',
                '=',
                'painel_fila_atendimentos.idunidade'
            )

            ->leftJoin(
                'sts',
                'sts.id_sts',
                '=',
                'u.id_sts'
            )

            ->select(
                'u.idunidade',
                'u.unidade',
                'u.id_sts',
                'sts.descricao as sts_descricao'
            )

            ->distinct()

            ->orderBy(
                'sts.descricao'
            )

            ->orderBy(
                'u.unidade'
            )

            ->get();
    }

    /**
     * Dados detalhados agrupados por unidade.
     */
    private function dadosPorUnidade(
        $idsUnidades
    ): Collection {

        $dados = collect();

        foreach ($idsUnidades as $idunidade) {

            $base = $this->baseConsulta(
                collect([
                    $idunidade
                ])
            );

            $unidade = Unidade::query()

                ->leftJoin(
                    'sts',
                    'sts.id_sts',
                    '=',
                    'unidades.id_sts'
                )

                ->where(
                    'unidades.idunidade',
                    $idunidade
                )

                ->select(
                    'unidades.idunidade',
                    'unidades.unidade',
                    'unidades.id_sts',
                    'sts.descricao as sts_descricao'
                )

                ->first();

            $dados->push([

                'idunidade' => $idunidade,

                'unidade' => $unidade->unidade ?? '-',

                'id_sts' => $unidade->id_sts ?? null,

                'sts_descricao' => $unidade->sts_descricao ?? null,

                'aguardando' => (clone $base)
                    ->where(
                        'painel_fila_status_atendimento.painel_status_atendimento_id',
                        1
                    )
                    ->count(),

                'chamando' => (clone $base)
                    ->where(
                        'painel_fila_status_atendimento.painel_status_atendimento_id',
                        2
                    )
                    ->count(),

                'finalizados' => (clone $base)
                    ->where(
                        'painel_fila_status_atendimento.painel_status_atendimento_id',
                        3
                    )
                    ->count(),

                'evasao' => (clone $base)
                    ->where(
                        'painel_fila_status_atendimento.painel_status_atendimento_id',
                        4
                    )
                    ->count(),
            ]);
        }

        return $dados;
    }

    /**
     * Estrutura vazia para quando o usuário
     * não possuir uma unidade válida.
     */
    private function dadosVazios(): array
    {
        return [

            'idunidade' => null,

            'unidade' => '-',

            'aguardando' => 0,
 
            'chamando' => 0,

            'finalizados' => 0,

            'evasao' => 0,
        ];
    }
}