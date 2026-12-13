<?php
namespace App\Http\Controllers\Kanban;

use App\Events\Kanban\CartaoAtualizado;
use App\Models\Kanban\Cartao;
use App\Models\Kanban\Comentario;
use App\Services\Kanban\PermissaoKanbanService;
use App\Services\Kanban\HistoricoService;
use Illuminate\Http\Request;

class ComentarioController extends KanbanController
{
    public function store(
        Request $request,
        Cartao $cartao,
        HistoricoService $historico
    ) {
        $cartao->load('quadro');

        $this->autorizarVisualizacaoQuadro($cartao->quadro);

        $dados = $request->validate([
            'comentario' => ['required', 'string', 'max:10000'],
        ]);

        $usuario = $this->usuario();

        $comentario = $cartao->comentarios()->create([
            'usuario_id' => $usuario->id,
            'comentario' => $dados['comentario'],
        ]);

        $historico->registrar(
            $cartao,
            $usuario,
            'comentario',
            'Comentário adicionado.'
        );

        CartaoAtualizado::dispatch(
            (int) $cartao->quadro_id,
            (int) $cartao->id,
            (int) $usuario->id,
            'comentario_criado',
            [
                'comentario_id' => (int) $comentario->id,
                'comentario' => (string) $comentario->comentario,
                'usuario_nome' => (string) (
                    $usuario->nome ?? $usuario->login ?? 'Usuário'
                ),
                'criado_em' => $comentario->created_at?->toISOString(),
            ]
        );

        return back()->with('success', 'Comentário adicionado.');
    }

    public function update(Request $request, Comentario $comentario)
    {
        $comentario->load('cartao.quadro');

        $this->autorizarVisualizacaoQuadro(
            $comentario->cartao->quadro
        );

        // Somente o autor pode editar o próprio comentário.
        abort_unless(
            (int) $comentario->usuario_id === (int) $this->usuario()->id,
            403,
            'Você só pode editar seus próprios comentários.'
        );

        $dados = $request->validate([
            'comentario' => ['required', 'string', 'max:10000'],
        ]);

        $comentario->update([
            'comentario' => $dados['comentario'],
            'editado_em' => now(),
        ]);

        CartaoAtualizado::dispatch(
            (int) $comentario->cartao->quadro_id,
            (int) $comentario->cartao_id,
            (int) $this->usuario()->id,
            'comentario_editado',
            [
                'comentario_id' => (int) $comentario->id,
                'comentario' => (string) $comentario->comentario,
                'editado_em' => $comentario->editado_em?->toISOString(),
            ]
        );

        return back()->with('success', 'Comentário atualizado.');
    }

    public function destroy(Comentario $comentario)
    {
        $comentario->load('cartao.quadro');

        $this->autorizarVisualizacaoQuadro(
            $comentario->cartao->quadro
        );

        $ehAutor = (int) $comentario->usuario_id
            === (int) $this->usuario()->id;

        // O autor pode remover seu próprio comentário.
        // Para remover comentários de terceiros, é necessário
        // ter permissão de edição ou gerenciamento neste quadro.
        if (!$ehAutor) {
            $this->autorizarEdicaoQuadro(
                $comentario->cartao->quadro,
                'editar_cartao'
            );
        }

        $cartaoId = (int) $comentario->cartao_id;
        $quadroId = (int) $comentario->cartao->quadro_id;
        $comentarioId = (int) $comentario->id;

        $comentario->delete();

        CartaoAtualizado::dispatch(
            $quadroId,
            $cartaoId,
            (int) $this->usuario()->id,
            'comentario_excluido',
            [
                'comentario_id' => $comentarioId,
            ]
        );

        return back()->with('success', 'Comentário removido.');
    }
}
