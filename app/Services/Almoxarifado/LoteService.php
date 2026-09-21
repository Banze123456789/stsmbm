<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoLote;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use App\Services\Almoxarifado\MovimentacaoService;

class LoteService
{
    public function salvar(array $dados): AlmoxarifadoLote
    {
        return DB::transaction(function () use ($dados) {

            $dados['saldo'] = 0;

            $dados['usuario_id'] = Auth::id();

            $lote = AlmoxarifadoLote::create($dados);

            app(MovimentacaoService::class)->entrada(
                $lote,
                $dados['quantidade'],
                'LOTE',
                $lote->id,
                'Entrada inicial do lote'
            );

            return $lote;

        });
    }    

    public function atualizar(AlmoxarifadoLote $lote, array $dados): AlmoxarifadoLote
    {
        return DB::transaction(function () use ($lote, $dados) {

            /*
             * Só permite alterar a quantidade
             * se nenhuma saída foi realizada.
             */
            if ($lote->saldo == $lote->quantidade) {

                $dados['saldo'] = $dados['quantidade'];

            } else {

                unset($dados['quantidade']);

            }

            $lote->update($dados);

            return $lote;

        });
    }

    public function excluir(AlmoxarifadoLote $lote): void
    {
        DB::transaction(function () use ($lote) {

            if ($lote->saldo != $lote->quantidade) {

                throw new \Exception(
                    'Este lote já possui movimentações e não pode ser excluído.'
                );

            }

            $lote->delete();

        });
    }
}