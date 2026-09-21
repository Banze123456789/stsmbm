<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoInventario;
use App\Models\Almoxarifado\AlmoxarifadoInventarioItem;
use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use App\Models\Almoxarifado\AlmoxarifadoMovimentacao;
use App\Models\Almoxarifado\AlmoxarifadoLote;
use App\Models\Almoxarifado\AlmoxarifadoInventarioHistorico;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class InventarioService
{

    private EstoqueService $estoqueService;


    public function __construct(
        EstoqueService $estoqueService
    )
    {
        $this->estoqueService = $estoqueService;
    }



    /**
     * Abrir novo inventário.
     */
    public function abrir(
        ?string $descricao = null
    ): AlmoxarifadoInventario
    {

        return DB::transaction(function () use ($descricao) {


            $inventario = AlmoxarifadoInventario::create([

                'usuario_id' => Auth::id(),

                'descricao' => $descricao,

                'status' => 'Aberto',

                'data_abertura' => now(),

            ]);



            $this->gerarItens(
                $inventario
            );



            $this->registrarHistorico(
                $inventario,
                'ABERTO',
                'Inventário criado.'
            );



            return $inventario;


        });

    }





    /**
     * Gera itens baseado no estoque atual.
     */
    private function gerarItens(
        AlmoxarifadoInventario $inventario
    )
    {

        $materiais = AlmoxarifadoMaterial::with('lotes')
            ->controlaEstoque()
            ->ativos()
            ->get();



        foreach ($materiais as $material) {


            $saldo = $material->saldoAtual();



            if ($saldo <= 0) {

                continue;

            }



            AlmoxarifadoInventarioItem::create([

                'inventario_id' => $inventario->id,

                'material_id' => $material->id,

                'saldo_sistema' => $saldo,

                'quantidade_contada' => null,

                'diferenca' => null,

            ]);

        }

    }





    /**
     * Atualiza contagem do item.
     */
    public function atualizarContagem(
        AlmoxarifadoInventarioItem $item,
        int $quantidade,
        ?string $observacao = null
    )
    {

        $diferenca = 
            $quantidade - $item->saldo_sistema;



        $item->update([

            'quantidade_contada' => $quantidade,

            'diferenca' => $diferenca,

            'observacao' => $observacao,

        ]);



        $this->registrarHistorico(

            $item->inventario,

            'CONTAGEM',

            'Contagem atualizada: '.$item->material->nome

        );



        return $item;

    }





    /**
     * Finaliza inventário e aplica ajustes.
     */
    public function finalizar(
        AlmoxarifadoInventario $inventario
    ): void
    {


        $inventario->load('itens');



        if (
            $inventario->itens
                ->whereNull('quantidade_contada')
                ->count() > 0
        ) {

            throw new \Exception(
                'Existem itens sem contagem informada.'
            );

        }



        DB::transaction(function () use ($inventario) {


            foreach ($inventario->itens as $item) {


                if ($item->diferenca == 0) {

                    continue;

                }



                /*
                 * SOBRA DE ESTOQUE
                 */
                if ($item->diferenca > 0) {


                    $lote = AlmoxarifadoLote::firstOrCreate(

                        [
                            'material_id' => $item->material_id
                        ],

                        [
                            'saldo' => 0
                        ]

                    );



                    $saldoAnterior = $lote->saldo;



                    $lote->increment(
                        'saldo',
                        $item->diferenca
                    );



                    AlmoxarifadoMovimentacao::create([

                        'lote_id' => $lote->id,

                        'usuario_id' => Auth::id(),

                        'tipo' => 'AJUSTE',

                        'quantidade' => $item->diferenca,

                        'saldo_anterior' => $saldoAnterior,

                        'saldo_posterior' => $lote->saldo,

                        'origem' => 'INVENTARIO',

                        'origem_id' => $inventario->id,

                        'observacao' =>
                            'Ajuste positivo inventário',

                    ]);

                }





                /*
                 * FALTA DE ESTOQUE
                 */
                if ($item->diferenca < 0) {


                    $this->estoqueService->baixarMaterial(

                        $item->material_id,

                        abs($item->diferenca),

                        Auth::id(),

                        'Ajuste negativo inventário',

                        $inventario->id

                    );

                }


            }



            $inventario->update([

                'status' => 'Finalizado',

                'data_finalizacao' => now(),

            ]);



            $this->registrarHistorico(

                $inventario,

                'FINALIZADO',

                'Inventário finalizado e ajustes aplicados.'

            );



        });


    }





    /**
     * Registra histórico.
     */
    private function registrarHistorico(
        AlmoxarifadoInventario $inventario,
        string $acao,
        ?string $descricao = null
    ): void
    {

        AlmoxarifadoInventarioHistorico::create([

            'inventario_id' => $inventario->id,

            'usuario_id' => Auth::id(),

            'acao' => $acao,

            'descricao' => $descricao,

        ]);

    }


}