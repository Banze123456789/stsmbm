<?php

namespace App\Services\Almoxarifado;

use App\Events\AlmoxarifadoAtualizados;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacaoItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SolicitacaoService
{
    /**
     * Cria uma solicitação juntamente com seus itens.
     */
    public function criarSolicitacao(array $dados): AlmoxarifadoSolicitacao
    {
        $solicitacao = DB::transaction(function () use ($dados) {

            $solicitacao = AlmoxarifadoSolicitacao::create([

                'numero'      => $this->gerarNumero(),

                'usuario_id'  => Auth::id(),

                'idunidade'   => $dados['idunidade'],

                'status'      => 'PENDENTE',

                'observacao'  => $dados['observacao'] ?? null,

            ]);

            $this->salvarItens(
                $solicitacao,
                $dados['itens']
            );

            return $solicitacao;

        });

        event(new AlmoxarifadoAtualizados());

        return $solicitacao;
    }

    /**
     * Atualiza uma solicitação.
     */
    public function atualizarSolicitacao(
        AlmoxarifadoSolicitacao $solicitacao,
        array $dados
    ): AlmoxarifadoSolicitacao
    {
        $solicitacao = DB::transaction(function () use ($solicitacao, $dados) {

            $solicitacao->update([

                'idunidade'  => $dados['idunidade'],

                'observacao' => $dados['observacao'] ?? null,

            ]);

            /*
            |--------------------------------------------------------------------------
            | Remove os itens atuais e grava novamente.
            |--------------------------------------------------------------------------
            */

            $solicitacao->itens()->delete();

            $this->salvarItens(
                $solicitacao,
                $dados['itens']
            );

            return $solicitacao;
        });

        event(new AlmoxarifadoAtualizados());

        return $solicitacao;
    }

    /**
     * Busca uma solicitação.
     */
    public function buscarSolicitacao(
        int $id
    ): AlmoxarifadoSolicitacao
    {
        return AlmoxarifadoSolicitacao::with([

            'unidade',

            'solicitante',

            'itens.material',

        ])->findOrFail($id);
    }

    /**
     * Cancela uma solicitação.
     */
    public function cancelarSolicitacao(
        AlmoxarifadoSolicitacao $solicitacao
    ): void
    {
        $solicitacao->update([

            'status' => 'CANCELADA'

        ]);

        event(new AlmoxarifadoAtualizados());
    }

    /**
     * Salva os itens da solicitação.
     */
    private function salvarItens(
        AlmoxarifadoSolicitacao $solicitacao,
        array $itens
    ): void
    {
        if (empty($itens)) {
            return;
        }

        foreach ($itens as $item) {

            AlmoxarifadoSolicitacaoItem::create([

                'solicitacao_id'         => $solicitacao->id,

                'material_id'            => $item['material_id'],

                'quantidade_solicitada'  => (int) $item['quantidade'],

                'quantidade_aprovada'    => 0,

                'quantidade_expedida'    => 0,

                'quantidade_estornada'   => 0,

                'observacao'             => $item['observacao'] ?? null,

            ]);
        }
    }

    /**
     * Gera número sequencial da solicitação.
     */
    private function gerarNumero(): string
    {
        $ultimo = (AlmoxarifadoSolicitacao::max('id') ?? 0) + 1;

        return str_pad(
            $ultimo,
            8,
            '0',
            STR_PAD_LEFT
        );
    }
}