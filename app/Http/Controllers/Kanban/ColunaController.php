<?php

namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\Coluna;
use App\Models\Kanban\Quadro;
use App\Services\Kanban\ColunaService;
use Illuminate\Http\Request;

class ColunaController extends KanbanController
{
    public function store(Request $request, Quadro $quadro, ColunaService $service)
    {
        $this->autorizarEdicaoQuadro($quadro, 'gerenciar_colunas');

        $dados = $request->validate([
            'nome' => ['required', 'string', 'max:120'],
            'cor' => ['nullable', 'string', 'max:30'],
            'ordem' => ['nullable', 'integer', 'min:0'],
            'concluida' => ['nullable', 'boolean'],
        ]);

        $service->criar($quadro, $dados, $this->usuario());

        return back()->with('success', 'Coluna criada com sucesso.');
    }

    public function update(Request $request, Coluna $coluna, ColunaService $service)
    {
        $coluna->load('quadro');
        $this->autorizarEdicaoQuadro($coluna->quadro, 'gerenciar_colunas');

        $dados = $request->validate([
            'nome' => ['sometimes', 'required', 'string', 'max:120'],
            'cor' => ['nullable', 'string', 'max:30'],
            'ordem' => ['sometimes', 'integer', 'min:0'],
            'concluida' => ['sometimes', 'boolean'],
        ]);

        $service->atualizar($coluna, $dados, $this->usuario());

        return back()->with('success', 'Coluna atualizada com sucesso.');
    }

    public function destroy(Coluna $coluna, ColunaService $service)
    {
        $coluna->load('quadro');
        $this->autorizarEdicaoQuadro($coluna->quadro, 'gerenciar_colunas');

        $service->alterarStatus($coluna, false, $this->usuario());

        return back()->with('success', 'Coluna desativada com sucesso.');
    }

    public function reordenar(Request $request, Quadro $quadro, ColunaService $service)
    {
        $this->autorizarEdicaoQuadro($quadro, 'gerenciar_colunas');

        $dados = $request->validate([
            'colunas' => ['required', 'array', 'min:1'],
            'colunas.*' => ['required', 'integer', 'distinct'],
        ]);

        $service->reordenar($quadro, $dados['colunas'], $this->usuario());

        return response()->json(['ok' => true, 'mensagem' => 'Colunas reordenadas.']);
    }
}
