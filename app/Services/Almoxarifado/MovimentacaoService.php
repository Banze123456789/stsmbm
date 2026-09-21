<?php

namespace App\Services\Almoxarifado;

use App\Events\AlmoxarifadoAtualizados;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use App\Models\Almoxarifado\AlmoxarifadoLote;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class MovimentacaoService
{
    public function entrada(
        AlmoxarifadoLote $lote,
        int $quantidade,
        ?string $observacao = null
    ): AlmoxarifadoMovimentacao
    {
        $movimentacao = DB::transaction(function () use (
            $lote,
            $quantidade,
            $observacao
        ) {
            $saldoAnterior = $lote->saldo;
            $saldoAtual = $saldoAnterior + $quantidade;

            $lote->update([
                'saldo' => $saldoAtual
            ]);

            return AlmoxarifadoMovimentacao::create([
                'lote_id' => $lote->id,
                'usuario_id' => Auth::id(),
                'idunidade' => Auth::user()->idunidade ?? null,
                'tipo' => 'ENTRADA',
                'quantidade' => $quantidade,
                'saldo_anterior' => $saldoAnterior,
                'saldo_posterior' => $saldoAtual,
                'origem' => 'LOTE',
                'origem_id' => $lote->id,
                'observacao' => $observacao,
            ]);
        });

        event(new AlmoxarifadoAtualizados());

        return $movimentacao;
    }

    public function listar()
    {
        return AlmoxarifadoMovimentacao::with([
            'lote.material',
            'usuario',
            'unidade'
        ])
        ->orderByDesc('id')
        ->get();
    }
}