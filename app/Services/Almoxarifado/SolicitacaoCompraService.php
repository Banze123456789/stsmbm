<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class SolicitacaoCompraService
{
    public function listar(
        int $mes,
        int $ano,
        ?int $idunidade = null
    ) {
        $dataInicio = Carbon::create(
            $ano,
            $mes,
            1
        )->startOfMonth();

        $dataFim = Carbon::create(
            $ano,
            $mes,
            1
        )->endOfMonth();

        $query = AlmoxarifadoMovimentacao::select(

                'almoxarifado_materiais.id',

                'almoxarifado_materiais.codigo',

                'almoxarifado_materiais.nome',

                'almoxarifado_materiais.marca',

                'almoxarifado_materiais.modelo',

                DB::raw(
                    '(SELECT COALESCE(SUM(saldo), 0)
                      FROM almoxarifado_lotes
                      WHERE material_id = almoxarifado_materiais.id) as estoque'
                ),

                'unidades.idunidade',

                'unidades.unidade',

                'unidades.centro_custo',

                DB::raw(
                    'SUM(almoxarifado_movimentacoes.quantidade) as quantidade'
                )

            )

            ->join(
                'almoxarifado_lotes',
                'almoxarifado_lotes.id',
                '=',
                'almoxarifado_movimentacoes.lote_id'
            )

            ->join(
                'almoxarifado_materiais',
                'almoxarifado_materiais.id',
                '=',
                'almoxarifado_lotes.material_id'
            )

            ->join(
                'unidades',
                'unidades.idunidade',
                '=',
                'almoxarifado_movimentacoes.idunidade'
            )

            ->where(
                'almoxarifado_movimentacoes.tipo',
                'SAIDA'
            )

            ->whereBetween(
                'almoxarifado_movimentacoes.created_at',
                [
                    $dataInicio,
                    $dataFim
                ]
            );

        if ($idunidade) {

            $query->where(
                'almoxarifado_movimentacoes.idunidade',
                $idunidade
            );

        }

        $dados = $query

            ->groupBy(

                'almoxarifado_materiais.id',

                'almoxarifado_materiais.codigo',

                'almoxarifado_materiais.nome',

                'almoxarifado_materiais.marca',

                'almoxarifado_materiais.modelo',

                'unidades.idunidade',

                'unidades.unidade',

                'unidades.centro_custo'

            )

            ->orderBy(
                'almoxarifado_materiais.nome'
            )

            ->get();

        /*
        |--------------------------------------------------------------------------
        | TOTAL DE SAÍDA POR MATERIAL
        |--------------------------------------------------------------------------
        */

        $totaisMaterial = $dados

            ->groupBy(function ($item) {
                return mb_strtoupper(
                    trim($item->nome)
                );
            })

            ->map(function ($item) {

                return $item->sum(
                    'quantidade'
                );

            });

        /*
        |--------------------------------------------------------------------------
        | PERCENTUAL
        |--------------------------------------------------------------------------
        */

        foreach ($dados as $item) {

            $nomeMaterial = mb_strtoupper(
                trim($item->nome)
            );

            $total =
                $totaisMaterial[$nomeMaterial]
                ?? 0;

            $item->percentual =
                $this->calcularPercentual(
                    $item->quantidade,
                    $total
                );

        }

        return $dados;
    }

    /**
     * Prepara os itens para gerar solicitação de compra.
     *
     * Mantém snapshot do histórico.
     */
    public function prepararItensSolicitacao($dados)
    {
        return $dados->map(function ($item) {

            return [

                'material_id' =>
                    $item->id,

                'quantidade_sugerida' =>
                    $item->quantidade,

                'quantidade_solicitada' =>
                    $item->quantidade,

                'percentual' =>
                    $item->percentual,

                'origem' =>
                    'HISTORICO',

                'alteracao_manual' =>
                    false,

                'nome_snapshot' =>
                    $item->nome,

                'marca_snapshot' =>
                    $item->marca,

                'modelo_snapshot' =>
                    $item->modelo,

                'unidade_snapshot' =>
                    $item->unidade,

                'centro_custo_snapshot' =>
                    $item->centro_custo,

                'total_consumo_material' =>
                    $item->quantidade,

            ];
        });
    }

    /**
     * Consolida total por material.
     */
    public function consolidado($dados)
    {
        return $dados

            ->groupBy('id')

            ->map(function ($item) {

                return [

                    'id' =>
                        $item->first()->id,

                    'codigo' =>
                        $item->first()->codigo,

                    'material' =>
                        $item->first()->nome,

                    'marca' =>
                        $item->first()->marca,

                    'modelo' =>
                        $item->first()->modelo,

                    'total' =>
                        $item->sum('quantidade'),

                    'comprar' =>
                        $item->sum('quantidade'),

                ];
            });
    }

    /**
     * Calcula percentual.
     */
    public function calcularPercentual(
        $quantidade,
        $total
    ) {
        if ($total <= 0) {

            return 0;

        }

        return round(

            ($quantidade / $total) * 100,

            2

        );
    }
}