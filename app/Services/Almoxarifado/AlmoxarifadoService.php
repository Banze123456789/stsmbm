<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MovimentacaoService
{
    /**
     * Entrada de estoque
     */
    public function entrada(
        AlmoxarifadoLote $lote,
        int $quantidade,
        ?string $origem = null,
        ?int $origemId = null,
        ?string $observacao = null
    ): AlmoxarifadoMovimentacao {

        return DB::transaction(function () use (
            $lote,
            $quantidade,
            $origem,
            $origemId,
            $observacao
        ) {

            $saldoAnterior = $lote->saldo;

            $lote->saldo += $quantidade;

            $lote->save();

            return AlmoxarifadoMovimentacao::create([

                'lote_id' => $lote->id,

                'material_id' => $lote->material_id,

                'tipo_movimentacao' => 'ENTRADA',

                'quantidade' => $quantidade,

                'saldo_anterior' => $saldoAnterior,

                'saldo_atual' => $lote->saldo,

                'origem' => $origem,

                'origem_id' => $origemId,

                'observacao' => $observacao,

                'usuario_id' => Auth::id(),

            ]);

        });

    }

    /**
     * Saída de estoque
     */
    public function saida(
        AlmoxarifadoLote $lote,
        int $quantidade,
        ?string $origem = null,
        ?int $origemId = null,
        ?string $observacao = null
    ): AlmoxarifadoMovimentacao {

        return DB::transaction(function () use (
            $lote,
            $quantidade,
            $origem,
            $origemId,
            $observacao
        ) {

            if ($lote->saldo < $quantidade) {

                throw new \Exception(
                    'Saldo insuficiente para realizar esta saída.'
                );

            }

            $saldoAnterior = $lote->saldo;

            $lote->saldo -= $quantidade;

            $lote->save();

            return AlmoxarifadoMovimentacao::create([

                'lote_id' => $lote->id,

                'material_id' => $lote->material_id,

                'tipo_movimentacao' => 'SAIDA',

                'quantidade' => $quantidade,

                'saldo_anterior' => $saldoAnterior,

                'saldo_atual' => $lote->saldo,

                'origem' => $origem,

                'origem_id' => $origemId,

                'observacao' => $observacao,

                'usuario_id' => Auth::id(),

            ]);

        });

    }

    /**
     * Ajuste de estoque
     */
    public function ajuste(
        AlmoxarifadoLote $lote,
        int $novoSaldo,
        ?string $observacao = null
    ): AlmoxarifadoMovimentacao {

        return DB::transaction(function () use (
            $lote,
            $novoSaldo,
            $observacao
        ) {

            $saldoAnterior = $lote->saldo;

            $lote->saldo = $novoSaldo;

            $lote->save();

            return AlmoxarifadoMovimentacao::create([

                'lote_id' => $lote->id,

                'material_id' => $lote->material_id,

                'tipo_movimentacao' => 'AJUSTE',

                'quantidade' => abs($novoSaldo - $saldoAnterior),

                'saldo_anterior' => $saldoAnterior,

                'saldo_atual' => $novoSaldo,

                'origem' => 'INVENTARIO',

                'origem_id' => null,

                'observacao' => $observacao,

                'usuario_id' => Auth::id(),

            ]);

        });

    }
}