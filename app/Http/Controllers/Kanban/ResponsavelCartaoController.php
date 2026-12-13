<?php
namespace App\Http\Controllers\Kanban;

use App\Events\Kanban\CartaoAtualizado;
use App\Models\Kanban\Cartao;
use App\Services\Kanban\ResponsavelCartaoService;
use Illuminate\Http\Request;

class ResponsavelCartaoController extends KanbanController
{
    public function sincronizar(
        Request $request,
        Cartao $cartao,
        ResponsavelCartaoService $service
    ) {
        $cartao->load('quadro');

        $this->autorizarEdicaoQuadro(
            $cartao->quadro,
            'editar_cartao'
        );

        $dados = $request->validate([
            'responsaveis' => ['present', 'array'],
            'responsaveis.*' => [
                'required',
                'integer',
                'distinct',
                'exists:usuarios,id',
            ],
        ]);

        $service->sincronizar(
            $cartao,
            $dados['responsaveis'],
            $this->usuario()
        );

        $cartao->load('responsaveis:id,nome,login');

        CartaoAtualizado::dispatch(
            (int) $cartao->quadro_id,
            (int) $cartao->id,
            (int) $this->usuario()->id,
            'responsaveis',
            [
                'responsaveis' => $cartao->responsaveis->map(
                    fn ($usuario) => [
                        'id' => (int) $usuario->id,
                        'nome' => (string) (
                            $usuario->nome
                            ?? $usuario->login
                            ?? ('Usuário ' . $usuario->id)
                        ),
                    ]
                )->values()->all(),
            ]
        );

        return back()->with(
            'success',
            'Responsáveis atualizados com sucesso.'
        );
    }

    public function adicionar(Request $request, Cartao $cartao)
    {
        $cartao->load('quadro');

        $this->autorizarEdicaoQuadro(
            $cartao->quadro,
            'editar_cartao'
        );

        $dados = $request->validate([
            'usuario_id' => ['required', 'integer', 'exists:usuarios,id'],
        ]);

        $cartao->responsaveis()->syncWithoutDetaching([
            $dados['usuario_id'] => [
                'atribuido_por' => $this->usuario()->id,
            ],
        ]);

        $this->dispararAtualizacaoResponsaveis($cartao);

        return back()->with('success', 'Responsável adicionado.');
    }

    public function remover(Cartao $cartao, int $usuario)
    {
        $cartao->load('quadro');

        $this->autorizarEdicaoQuadro(
            $cartao->quadro,
            'editar_cartao'
        );

        $cartao->responsaveis()->detach($usuario);

        $this->dispararAtualizacaoResponsaveis($cartao);

        return back()->with('success', 'Responsável removido.');
    }

    private function dispararAtualizacaoResponsaveis(Cartao $cartao): void
    {
        $cartao->load('responsaveis:id,nome,login');

        CartaoAtualizado::dispatch(
            (int) $cartao->quadro_id,
            (int) $cartao->id,
            (int) $this->usuario()->id,
            'responsaveis',
            [
                'responsaveis' => $cartao->responsaveis->map(
                    fn ($usuario) => [
                        'id' => (int) $usuario->id,
                        'nome' => (string) (
                            $usuario->nome
                            ?? $usuario->login
                            ?? ('Usuário ' . $usuario->id)
                        ),
                    ]
                )->values()->all(),
            ]
        );
    }
}
