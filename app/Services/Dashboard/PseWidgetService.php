<?php

namespace App\Services\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PseWidgetService
{
    /**
     * Retorna os dados necessários para o Dashboard PSE.
     *
     * A estrutura é separada entre:
     *
     * - Unidade: dados somente da unidade do usuário logado.
     * - Consolidado: dados de todas as unidades.
     *
     * Nenhum dado de outros dashboards é alterado.
     */
    public function dados()
    {
        $idunidade = Auth::user()->idunidade ?? null;

        return [
            'tem_unidade' => !empty($idunidade),
            'tem_consolidado' => true,

            'unidade' => $idunidade
                ? $this->dadosUnidade($idunidade)
                : null,

            'consolidado' => $this->dadosConsolidado(),
        ];
    }


    /**
     * Dados do PSE da unidade logada.
     */
    private function dadosUnidade($idunidade)
    {
        /*
        |--------------------------------------------------------------------------
        | Escolas
        |--------------------------------------------------------------------------
        |
        | Consideramos as escolas que possuem registro no consolidado
        | para a unidade.
        |
        */

        $escolas = DB::table('pse_consolidado_escolas')
            ->where('idunidade', $idunidade)
            ->distinct('idescola')
            ->count('idescola');


        /*
        |--------------------------------------------------------------------------
        | Alunos
        |--------------------------------------------------------------------------
        |
        | Cada registro de pse_avaliacoes representa uma avaliação
        | de um aluno/paciente.
        |
        | DISTINCT evita contar o mesmo paciente mais de uma vez.
        |
        */

        $alunos = DB::table('pse_avaliacoes')
            ->where('idunidade', $idunidade)
            ->where('ativo', true)
            ->distinct()
            ->count('idpaciente');


        /*
        |--------------------------------------------------------------------------
        | Total de avaliações
        |--------------------------------------------------------------------------
        */

        $avaliacoes = DB::table('pse_avaliacoes')
            ->where('idunidade', $idunidade)
            ->where('ativo', true)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Avaliações do mês atual
        |--------------------------------------------------------------------------
        */

        $avaliacoesMes = DB::table('pse_avaliacoes')
            ->where('idunidade', $idunidade)
            ->where('ativo', true)
            ->whereYear(
                'data_avaliacao',
                now()->year
            )
            ->whereMonth(
                'data_avaliacao',
                now()->month
            )
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Gráfico 1
        |--------------------------------------------------------------------------
        |
        | Quantidade de avaliações por mês.
        |
        */

        $avaliacoesPorMes = DB::table('pse_avaliacoes')
            ->select(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->where('idunidade', $idunidade)
            ->where('ativo', true)
            ->whereNotNull('data_avaliacao')
            ->whereYear(
                'data_avaliacao',
                now()->year
            )
            ->groupBy(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao)')
            )
            ->orderBy(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao)')
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Gráfico 2
        |--------------------------------------------------------------------------
        |
        | Indicadores odontológicos registrados nas avaliações.
        |
        */

        $odontologico = [

            'verniz_fluor' => DB::table('pse_avaliacoes')
                ->where('idunidade', $idunidade)
                ->where('ativo', true)
                ->where('verniz_fluor', true)
                ->count(),

            'recebeu_art' => DB::table('pse_avaliacoes')
                ->where('idunidade', $idunidade)
                ->where('ativo', true)
                ->where('recebeu_art', true)
                ->count(),

            'selante' => DB::table('pse_avaliacoes')
                ->where('idunidade', $idunidade)
                ->where('ativo', true)
                ->sum('qtd_selante'),

            'cariostatico' => DB::table('pse_avaliacoes')
                ->where('idunidade', $idunidade)
                ->where('ativo', true)
                ->sum('qtd_cariostatico'),

            'encaminhado_ubs' => DB::table('pse_avaliacoes')
                ->where('idunidade', $idunidade)
                ->where('ativo', true)
                ->where('encaminhado_ubs', true)
                ->count(),
        ];


        return [

            'idunidade' => $idunidade,

            'escolas' => $escolas,

            'alunos' => $alunos,

            'avaliacoes' => $avaliacoes,

            'avaliacoes_mes' => $avaliacoesMes,

            'avaliacoes_por_mes' => $avaliacoesPorMes,

            'odontologico' => $odontologico,

        ];
    }


    /**
     * Dados consolidados do PSE.
     */
    private function dadosConsolidado()
    {
        /*
        |--------------------------------------------------------------------------
        | Escolas
        |--------------------------------------------------------------------------
        */

        $escolas = DB::table('pse_consolidado_escolas')
            ->distinct('idescola')
            ->count('idescola');


        /*
        |--------------------------------------------------------------------------
        | Alunos
        |--------------------------------------------------------------------------
        |
        | Cada avaliação pertence a um paciente.
        |
        */

        $alunos = DB::table('pse_avaliacoes')
            ->where('ativo', true)
            ->distinct()
            ->count('idpaciente');


        /*
        |--------------------------------------------------------------------------
        | Avaliações
        |--------------------------------------------------------------------------
        */

        $avaliacoes = DB::table('pse_avaliacoes')
            ->where('ativo', true)
            ->count();


        /*
        |--------------------------------------------------------------------------
        | Unidades
        |--------------------------------------------------------------------------
        */

        $unidades = DB::table('pse_avaliacoes')
            ->where('ativo', true)
            ->distinct()
            ->count('idunidade');


        /*
        |--------------------------------------------------------------------------
        | Gráfico 1
        |--------------------------------------------------------------------------
        |
        | Avaliações por unidade.
        |
        */

        $avaliacoesPorUnidade = DB::table('pse_avaliacoes as pa')
            ->select(
                'pa.idunidade',
                DB::raw('COUNT(*) as total')
            )
            ->where(
                'pa.ativo',
                true
            )
            ->groupBy(
                'pa.idunidade'
            )
            ->orderByDesc(
                DB::raw('COUNT(*)')
            )
            ->get();


        /*
        |--------------------------------------------------------------------------
        | Gráfico 2
        |--------------------------------------------------------------------------
        |
        | Evolução mensal das avaliações no sistema.
        |
        */

        $avaliacoesPorMes = DB::table('pse_avaliacoes')
            ->select(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao) as mes'),
                DB::raw('COUNT(*) as total')
            )
            ->where(
                'ativo',
                true
            )
            ->whereNotNull(
                'data_avaliacao'
            )
            ->whereYear(
                'data_avaliacao',
                now()->year
            )
            ->groupBy(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao)')
            )
            ->orderBy(
                DB::raw('EXTRACT(MONTH FROM data_avaliacao)')
            )
            ->get();


        return [

            'escolas' => $escolas,

            'alunos' => $alunos,

            'avaliacoes' => $avaliacoes,

            'unidades' => $unidades,

            'avaliacoes_por_unidade' => $avaliacoesPorUnidade,

            'avaliacoes_por_mes' => $avaliacoesPorMes,

        ];
    }
}