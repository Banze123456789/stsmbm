<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Cartao;
use App\Models\Kanban\Historico;
use App\Models\User;

class HistoricoService
{
    /**
     * Registra uma ocorrência no histórico do cartão.
     */
    public function registrar(
        Cartao $cartao,
        User $usuario,
        string $acao,
        ?string $descricao = null,
        ?array $dadosAnteriores = null,
        ?array $dadosNovos = null
    ): Historico {
        return Historico::create([
            'cartao_id' => $cartao->id,
            'usuario_id' => $usuario->id,
            'acao' => $acao,
            'descricao' => $descricao,
            'dados_anteriores' => $dadosAnteriores,
            'dados_novos' => $dadosNovos,
        ]);
    }
}
