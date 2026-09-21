<?php

namespace App\Services\Almoxarifado;

use App\Events\AlmoxarifadoAtualizados;
use App\Models\Almoxarifado\AlmoxarifadoAprovacao;
use App\Models\Almoxarifado\AlmoxarifadoSolicitacao;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AprovacaoService
{
    public function aprovar(
        AlmoxarifadoSolicitacao $solicitacao,
        array $dados
    ): AlmoxarifadoAprovacao
    {
        $aprovacao = DB::transaction(function () use ($solicitacao, $dados) {
            $totalItens = $solicitacao->itens->count();
            $totalAprovados = 0;

            foreach ($dados['itens'] as $item) {
                $registro = $solicitacao
                    ->itens()
                    ->findOrFail($item['id']);

                $registro->update([
                    'quantidade_aprovada' => $item['quantidade_aprovada']
                ]);

                if ($item['quantidade_aprovada'] > 0) {
                    $totalAprovados++;
                }
            }

            if ($totalAprovados == 0) {
                $status = 'REPROVADA';
                $statusAprovacao = 'Reprovada';
            } elseif ($totalAprovados == $totalItens) {
                $status = 'APROVADA';
                $statusAprovacao = 'Aprovada';
            } else {
                $status = 'PARCIAL';
                $statusAprovacao = 'Aprovada';
            }

            $solicitacao->update([
                'status' => $status
            ]);

            return AlmoxarifadoAprovacao::create([
                'solicitacao_id' => $solicitacao->id,
                'usuario_id' => Auth::id(),
                'status' => $statusAprovacao,
                'observacao' => $dados['observacao'] ?? null,
                'data_aprovacao' => now(),
            ]);
        });

        event(new AlmoxarifadoAtualizados());

        return $aprovacao;
    }
}