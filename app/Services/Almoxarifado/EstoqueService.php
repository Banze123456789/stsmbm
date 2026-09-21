<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class EstoqueService
{

    /**
     * Retorna o saldo atual de um material.
     */
    public function saldoMaterial(
        int $materialId
    ): int
    {
        return (int) AlmoxarifadoLote::where(
            'material_id',
            $materialId
        )
        ->sum('saldo');
    }


    /**
     * Retorna os lotes disponíveis utilizando FIFO.
     */
    public function lotesDisponiveis(
        int $materialId
    )
    {
        return AlmoxarifadoLote::where(
                'material_id',
                $materialId
            )
            ->where(
                'saldo',
                '>',
                0
            )
            ->orderBy('created_at')
            ->orderBy('id')
            ->get();
    }


    /**
     * Verifica se existe saldo suficiente.
     */
    public function possuiSaldo(
        int $materialId,
        int $quantidade
    ): bool
    {
        return $this->saldoMaterial(
            $materialId
        ) >= $quantidade;
    }


    /**
     * Verifica estoque mínimo.
     */
    public function abaixoEstoqueMinimo(
        int $materialId
    ): bool
    {
        $material = AlmoxarifadoMaterial::findOrFail(
            $materialId
        );


        return $this->saldoMaterial(
            $materialId
        ) < $material->estoque_minimo;
    }



    /**
     * Baixa material utilizando FIFO.
     */
/**
 * Baixa material utilizando FIFO.
 */
public function baixarMaterial(
    int $materialId,
    int $quantidade,
    int $usuarioId,
    ?string $observacao = null,
    ?int $origemId = null,
    ?int $idunidade = null
): array
{

    return DB::transaction(function () use (
        $materialId,
        $quantidade,
        $usuarioId,
        $observacao,
        $origemId,
        $idunidade
    ) {


        if (!$this->possuiSaldo(
            $materialId,
            $quantidade
        )) {

            throw new \Exception(
                'Estoque insuficiente para o material.'
            );

        }



        $lotes = $this->lotesDisponiveis(
            $materialId
        );


        $restante = $quantidade;


        $movimentacoes = [];



        foreach ($lotes as $lote) {


            if ($restante <= 0) {

                break;

            }



            $saldoAnterior = $lote->saldo;



            $consumir = min(
                $saldoAnterior,
                $restante
            );



            $saldoAtual = $saldoAnterior - $consumir;



            $lote->update([

                'saldo' => $saldoAtual

            ]);




            AlmoxarifadoMovimentacao::create([


                'lote_id' => $lote->id,


                'usuario_id' => $usuarioId,


                // unidade que recebeu o material
                'idunidade' => $idunidade,


                'tipo' => 'SAIDA',


                'quantidade' => $consumir,


                'saldo_anterior' => $saldoAnterior,


                'saldo_posterior' => $saldoAtual,


                'origem' => 'EXPEDICAO',


                'origem_id' => $origemId,


                'observacao' => $observacao,


            ]);




            $movimentacoes[] = [


                'lote_id' => $lote->id,


                'quantidade' => $consumir,


            ];



            $restante -= $consumir;


        }



        return $movimentacoes;


    });

}


}