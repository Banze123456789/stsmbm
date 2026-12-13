<?php
namespace App\Http\Controllers\Kanban;

use App\Models\Kanban\Anexo;
use App\Models\Kanban\Cartao;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AnexoController extends KanbanController
{
    public function store(Request $request, Cartao $cartao)
    {
        $cartao->load('quadro');

        $this->autorizarEdicaoQuadro(
            $cartao->quadro,
            'editar_cartao'
        );

        $dados = $request->validate([
            'arquivo' => ['required', 'file', 'max:20480'],
        ]);

        $arquivo = $dados['arquivo'];

        $nomeOriginal = $arquivo->getClientOriginalName();

        $nomeArmazenado = Str::uuid()->toString()
            . '.' . $arquivo->getClientOriginalExtension();

        // Armazenamento privado utilizando o disco local do SIS20.
        $caminho = $arquivo->storeAs(
            'kanban/anexos/' . $cartao->id,
            $nomeArmazenado,
            'local'
        );

        if (!$caminho) {
            return back()->withErrors([
                'arquivo' => 'Não foi possível armazenar o anexo. Tente novamente.',
            ]);
        }

        $cartao->anexos()->create([
            'usuario_id' => $this->usuario()->id,
            'nome_original' => $nomeOriginal,
            'nome_arquivo' => $nomeArmazenado,
            'caminho' => $caminho,
            'mime_type' => $arquivo->getMimeType(),
            'tamanho' => $arquivo->getSize(),
        ]);

        return back()->with(
            'success',
            'Anexo enviado com sucesso.'
        );
    }

    public function download(Anexo $anexo)
    {
        $anexo->load('cartao.quadro');

        // Somente usuários autorizados a visualizar o quadro
        // podem baixar seus anexos.
        $this->autorizarVisualizacaoQuadro(
            $anexo->cartao->quadro
        );

        abort_unless(
            Storage::disk('local')->exists($anexo->caminho),
            404
        );

        return Storage::disk('local')->download(
            $anexo->caminho,
            $anexo->nome_original
        );
    }

    public function destroy(Anexo $anexo)
    {
        $anexo->load('cartao.quadro');

        $usuario = $this->usuario();

        // O usuário precisa continuar tendo acesso ao quadro.
        $this->autorizarVisualizacaoQuadro(
            $anexo->cartao->quadro
        );

        // O autor pode excluir seu próprio anexo.
        $ehAutor = (int) $anexo->usuario_id === (int) $usuario->id;

        // Para excluir anexos de terceiros, precisa ser
        // gerente individual ou possuir permissão global.
        if (!$ehAutor) {
            $this->autorizarEdicaoQuadro(
                $anexo->cartao->quadro,
                'editar_cartao'
            );
        }

        // Remove o arquivo do armazenamento local.
        Storage::disk('local')->delete($anexo->caminho);

        // Remove o registro do banco.
        $anexo->delete();

        return back()->with(
            'success',
            'Anexo removido com sucesso.'
        );
    }
}
