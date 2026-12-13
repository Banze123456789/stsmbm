<?php

namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\Cartao;

class HistoricoController extends KanbanController
{
    public function index(Cartao $cartao)
    {
        $cartao->load('quadro');
        $this->autorizarVisualizacaoQuadro($cartao->quadro);

        $historicos = $cartao->historicos()
            ->with('usuario')
            ->latest()
            ->paginate(30);

        return view('kanban.cartoes.historico', compact('cartao', 'historicos'));
    }
}
