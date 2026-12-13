<?php

namespace App\Http\Controllers\Kanban;

use App\Events\Kanban\CartaoAtualizado;
use App\Events\Kanban\CartaoMovimentado;
use App\Models\Kanban\Anexo;
use App\Models\Kanban\Cartao;
use App\Models\Kanban\Comentario;
use App\Models\Kanban\Historico;
use App\Models\Kanban\Coluna;
use App\Models\Kanban\Checklist;
use App\Models\Kanban\ChecklistItem;
use App\Models\Kanban\Quadro;
use App\Models\User;
use App\Services\Kanban\HistoricoService;
use App\Services\Kanban\CartaoService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartaoController extends KanbanController
{
    public function show(Cartao $cartao)
    {
        $cartao->load([
            'quadro',
            'coluna',
            'responsaveis',
            'criador',
            'comentarios.usuario',
            'checklists.itens',
            'anexos',
            'historicos.usuario',
        ]);

        $this->autorizarVisualizacaoQuadro($cartao->quadro);

        $profissionais = User::query()
            ->orderBy('nome')
            ->orderBy('login')
            ->get(['id', 'nome', 'login']);

        return view('kanban.cartoes.show', compact('cartao', 'profissionais'));
    }

    public function store(Request $request, Quadro $quadro, HistoricoService $historico)
    {
        $this->autorizarEdicaoQuadro($quadro, 'criar_cartao');

        $dados = $request->validate([
            'coluna_id' => ['required', 'integer', 'exists:kanban_colunas,id'],
            'titulo' => ['required', 'string', 'max:200'],
            'descricao' => ['nullable', 'string'],
            'prioridade' => ['required', Rule::in(['baixa', 'media', 'alta', 'urgente'])],
            'data_inicio' => ['nullable', 'date'],
            'data_vencimento' => ['nullable', 'date', 'after_or_equal:data_inicio'],
            'responsaveis' => ['nullable', 'array'],
            'responsaveis.*' => ['integer', 'distinct', 'exists:usuarios,id'],
        ]);

        $coluna = Coluna::whereKey($dados['coluna_id'])
            ->where('quadro_id', $quadro->id)
            ->where('ativo', true)
            ->firstOrFail();

        $usuario = $this->usuario();

        $cartao = DB::transaction(function () use ($dados, $quadro, $coluna, $historico, $usuario) {
            $ordem = (int) (Cartao::where('coluna_id', $coluna->id)->max('ordem') ?? 0) + 1;

            $cartao = Cartao::create([
                'quadro_id' => $quadro->id,
                'coluna_id' => $coluna->id,
                'titulo' => $dados['titulo'],
                'descricao' => $dados['descricao'] ?? null,
                'prioridade' => $dados['prioridade'],
                'status' => 'aberto',
                'ordem' => $ordem,
                'data_inicio' => $dados['data_inicio'] ?? null,
                'data_vencimento' => $dados['data_vencimento'] ?? null,
                'criado_por' => $usuario->id,
            ]);

            if (!empty($dados['responsaveis'])) {
                $cartao->responsaveis()->syncWithPivotValues(
                    $dados['responsaveis'],
                    ['atribuido_por' => $usuario->id]
                );
            }

            $historico->registrar($cartao, $usuario, 'criado', 'Cartão criado.');

            return $cartao;
        });

        $cartao->load(['responsaveis:id,nome,login']);

        CartaoAtualizado::dispatch(
            (int) $quadro->id,
            (int) $cartao->id,
            (int) $usuario->id,
            'criado',
            [
                'titulo' => (string) $cartao->titulo,
                'descricao' => (string) ($cartao->descricao ?? ''),
                'prioridade' => (string) ($cartao->prioridade ?? 'media'),
                'status' => (string) ($cartao->status ?? 'aberto'),
                'data_inicio' => $cartao->data_inicio ? Carbon::parse($cartao->data_inicio)->toDateString() : null,
                'data_vencimento' => $cartao->data_vencimento ? Carbon::parse($cartao->data_vencimento)->toDateString() : null,
                'coluna_id' => (int) $cartao->coluna_id,
                'ordem' => (int) $cartao->ordem,
                'responsaveis' => $cartao->responsaveis->map(fn ($responsavel) => [
                    'id' => (int) $responsavel->id,
                    'nome' => (string) ($responsavel->nome ?: $responsavel->login ?: ('Usuário ' . $responsavel->id)),
                ])->values()->all(),
            ]
        );

        return redirect()->route('kanban.cartoes.show', $cartao)
            ->with('success', 'Cartão criado com sucesso.');
    }

    /**
     * Clona o cartão preservando seus dados, responsáveis, checklists,
     * comentários, anexos e histórico. Os registros relacionados recebem
     * novos IDs e passam a pertencer exclusivamente à cópia.
     */
    public function clonar(Request $request, Cartao $cartao, HistoricoService $historico)
    {
        $cartao->load(['quadro', 'responsaveis', 'checklists.itens']);
        $this->autorizarEdicaoQuadro($cartao->quadro, 'criar_cartao');

        $dados = $request->validate([
            'titulo' => ['required', 'string', 'max:200'],
            'coluna_id' => ['required', 'integer', 'exists:kanban_colunas,id'],
            'data_inicio' => ['nullable', 'date'],
            'data_vencimento' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $coluna = Coluna::query()
            ->whereKey($dados['coluna_id'])
            ->where('quadro_id', $cartao->quadro_id)
            ->where('ativo', true)
            ->firstOrFail();

        $usuario = $this->usuario();
        $arquivosCopiados = [];

        try {
            $novoCartao = DB::transaction(function () use ($cartao, $dados, $coluna, $usuario, $historico, &$arquivosCopiados) {
                $ordem = (int) (Cartao::where('coluna_id', $coluna->id)->max('ordem') ?? 0) + 1;

                $novo = $cartao->replicate();
                $novo->quadro_id = $cartao->quadro_id;
                $novo->coluna_id = $coluna->id;
                $novo->titulo = $dados['titulo'];
                $novo->ordem = $ordem;
                $novo->data_inicio = $dados['data_inicio'] ?? $cartao->data_inicio;
                $novo->data_vencimento = $dados['data_vencimento'] ?? $cartao->data_vencimento;
                $novo->criado_por = $usuario->id;
                $novo->alterado_por = null;
                $novo->save();

                if ($cartao->responsaveis->isNotEmpty()) {
                    $novo->responsaveis()->syncWithPivotValues(
                        $cartao->responsaveis->modelKeys(),
                        ['atribuido_por' => $usuario->id]
                    );
                }

                foreach ($cartao->checklists as $checklistOriginal) {
                    $novaChecklist = $checklistOriginal->replicate();
                    $novaChecklist->cartao_id = $novo->id;
                    $novaChecklist->save();

                    foreach ($checklistOriginal->itens as $itemOriginal) {
                        $novoItem = $itemOriginal->replicate();
                        $novoItem->checklist_id = $novaChecklist->id;
                        $novoItem->save();
                    }
                }

                // Preserva comentários, autoria, edição e datas originais.
                $comentarios = Comentario::withTrashed()
                    ->where('cartao_id', $cartao->id)
                    ->orderBy('id')
                    ->get();

                foreach ($comentarios as $comentarioOriginal) {
                    $novoComentario = $comentarioOriginal->replicate();
                    $novoComentario->cartao_id = $novo->id;
                    $novoComentario->save();
                    if ($comentarioOriginal->trashed()) {
                        $novoComentario->deleted_at = $comentarioOriginal->deleted_at;
                        $novoComentario->save();
                    }
                }

                // Cada anexo recebe um arquivo físico próprio para que excluir
                // um cartão não remova o arquivo utilizado pelo outro.
                $anexos = Anexo::withTrashed()
                    ->where('cartao_id', $cartao->id)
                    ->orderBy('id')
                    ->get();

                foreach ($anexos as $anexoOriginal) {
                    $novoAnexo = $anexoOriginal->replicate();
                    $novoAnexo->cartao_id = $novo->id;

                    $caminhoOriginal = (string) $anexoOriginal->caminho;
                    if ($caminhoOriginal !== '') {
                        $disk = Storage::disk('public');
                        if (!$disk->exists($caminhoOriginal)) {
                            throw new \RuntimeException('Não foi possível localizar o arquivo do anexo "' . $anexoOriginal->nome_original . '" no armazenamento público. A clonagem foi cancelada para não gerar uma cópia incompleta.');
                        }

                        $diretorio = trim(dirname($caminhoOriginal), '.');
                        $nomeNovo = Str::uuid()->toString() . ($anexoOriginal->nome_arquivo ? '.' . pathinfo($anexoOriginal->nome_arquivo, PATHINFO_EXTENSION) : '');
                        $novoCaminho = ($diretorio !== '' ? $diretorio . '/' : '') . $nomeNovo;

                        if (!$disk->copy($caminhoOriginal, $novoCaminho)) {
                            throw new \RuntimeException('Não foi possível duplicar o arquivo do anexo "' . $anexoOriginal->nome_original . '". A clonagem foi cancelada.');
                        }

                        $arquivosCopiados[] = $novoCaminho;
                        $novoAnexo->caminho = $novoCaminho;
                        $novoAnexo->nome_arquivo = $nomeNovo;
                    }

                    $novoAnexo->save();
                    if ($anexoOriginal->trashed()) {
                        $novoAnexo->deleted_at = $anexoOriginal->deleted_at;
                        $novoAnexo->save();
                    }
                }

                // Replica todo o histórico anterior, mantendo autoria, conteúdo
                // e timestamps, além de registrar a operação de clonagem.
                Historico::where('cartao_id', $cartao->id)
                    ->orderBy('id')
                    ->get()
                    ->each(function ($historicoOriginal) use ($novo) {
                        $novoHistorico = $historicoOriginal->replicate();
                        $novoHistorico->cartao_id = $novo->id;
                        $novoHistorico->save();
                    });

                $historico->registrar(
                    $novo,
                    $usuario,
                    'clonado',
                    'Cartão clonado a partir do cartão #' . $cartao->id . '.'
                );

                return $novo;
            });
        } catch (\Throwable $exception) {
            foreach ($arquivosCopiados as $caminho) {
                Storage::disk('public')->delete($caminho);
            }
            throw $exception;
        }

        $novoCartao->load(['responsaveis:id,nome,login']);

        CartaoAtualizado::dispatch(
            (int) $novoCartao->quadro_id,
            (int) $novoCartao->id,
            (int) $usuario->id,
            'criado',
            [
                'titulo' => (string) $novoCartao->titulo,
                'descricao' => (string) ($novoCartao->descricao ?? ''),
                'prioridade' => (string) ($novoCartao->prioridade ?? 'media'),
                'status' => (string) ($novoCartao->status ?? 'aberto'),
                'data_inicio' => $novoCartao->data_inicio ? Carbon::parse($novoCartao->data_inicio)->toDateString() : null,
                'data_vencimento' => $novoCartao->data_vencimento ? Carbon::parse($novoCartao->data_vencimento)->toDateString() : null,
                'coluna_id' => (int) $novoCartao->coluna_id,
                'ordem' => (int) $novoCartao->ordem,
                'responsaveis' => $novoCartao->responsaveis->map(fn ($responsavel) => [
                    'id' => (int) $responsavel->id,
                    'nome' => (string) ($responsavel->nome ?: $responsavel->login ?: ('Usuário ' . $responsavel->id)),
                ])->values()->all(),
            ]
        );

        return redirect()->route('kanban.cartoes.show', $novoCartao)
            ->with('success', 'Tarefa clonada com sucesso. Todos os dados e anexos foram copiados para uma tarefa independente.');
    }

    public function update(Request $request, Cartao $cartao, HistoricoService $historico)
    {
        $cartao->load('quadro');
        $this->autorizarEdicaoQuadro($cartao->quadro, 'editar_cartao');

        $dados = $request->validate([
            'titulo' => ['sometimes', 'required', 'string', 'max:200'],
            'descricao' => ['nullable', 'string'],
            'prioridade' => ['sometimes', 'required', Rule::in(['baixa', 'media', 'alta', 'urgente'])],
            'status' => ['sometimes', 'required', Rule::in(['aberto', 'em_andamento', 'bloqueado', 'concluido'])],
            'data_inicio' => ['nullable', 'date'],
            'data_vencimento' => ['nullable', 'date', 'after_or_equal:data_inicio'],
        ]);

        $anteriores = $cartao->only(array_keys($dados));

        DB::transaction(function () use ($cartao, $dados, $historico, $anteriores) {
            $cartao->update($dados + ['alterado_por' => $this->usuario()->id]);

            if (($dados['status'] ?? null) === 'concluido') {
                $cartao->concluido_em = now();
                $cartao->save();
            } elseif (array_key_exists('status', $dados)) {
                $cartao->concluido_em = null;
                $cartao->save();
            }

            $historico->registrar(
                $cartao,
                $this->usuario(),
                'atualizado',
                'Dados do cartão atualizados.',
                $anteriores,
                $cartao->only(array_keys($dados))
            );
        });

        return back()->with('success', 'Cartão atualizado com sucesso.');
    }

    public function mover(Request $request, Cartao $cartao, CartaoService $service)
    {
        $cartao->load('quadro');
        $this->autorizarEdicaoQuadro($cartao->quadro, 'movimentar_cartao');

        $dados = $request->validate([
            'coluna_id' => ['required', 'integer', 'exists:kanban_colunas,id'],
            'ordem' => ['required', 'integer', 'min:0'],
        ]);

        $cartaoAtualizado = $service->movimentar(
            $cartao,
            (int) $dados['coluna_id'],
            (int) $dados['ordem'],
            $this->usuario()
        );

        CartaoMovimentado::dispatch(
            (int) $cartaoAtualizado->quadro_id,
            (int) $cartaoAtualizado->id,
            (int) $cartaoAtualizado->coluna_id,
            (int) $cartaoAtualizado->ordem,
            (int) $this->usuario()->id,
            (string) $cartaoAtualizado->titulo,
            (string) ($cartaoAtualizado->coluna->nome ?? '')
        );

        return response()->json([
            'ok' => true,
            'mensagem' => 'Cartão movimentado com sucesso.',
        ]);
    }

    public function reordenar(Request $request, Coluna $coluna)
    {
        $coluna->load('quadro');
        $this->autorizarEdicaoQuadro($coluna->quadro, 'movimentar_cartao');

        $dados = $request->validate([
            'cartoes' => ['required', 'array'],
            'cartoes.*' => ['required', 'integer', 'distinct'],
        ]);

        DB::transaction(function () use ($coluna, $dados) {
            $idsValidos = Cartao::where('quadro_id', $coluna->quadro_id)
                ->where('coluna_id', $coluna->id)
                ->whereIn('id', $dados['cartoes'])
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $recebidos = array_map('intval', $dados['cartoes']);
            sort($idsValidos);
            $comparacao = $recebidos;
            sort($comparacao);

            abort_unless($idsValidos === $comparacao, 422, 'A lista contém cartões que não pertencem a esta coluna.');

            foreach ($recebidos as $indice => $id) {
                Cartao::whereKey($id)->update([
                    'ordem' => $indice + 1,
                    'alterado_por' => $this->usuario()->id,
                ]);
            }
        });

        return response()->json(['ok' => true, 'mensagem' => 'Cartões reordenados.']);
    }

    public function destroy(Cartao $cartao, HistoricoService $historico)
    {
        $cartao->load('quadro');
        $this->autorizarEdicaoQuadro($cartao->quadro, 'excluir_cartao');

        $quadroId = (int) $cartao->quadro_id;
        $cartaoId = (int) $cartao->id;
        $usuarioId = (int) $this->usuario()->id;
        $titulo = (string) $cartao->titulo;

        $historico->registrar($cartao, $this->usuario(), 'excluido', 'Cartão enviado para a lixeira.');
        $cartao->delete();

        CartaoAtualizado::dispatch(
            $quadroId,
            $cartaoId,
            $usuarioId,
            'excluido',
            ['titulo' => $titulo]
        );

        return redirect()->route('kanban.quadros.show', $quadroId)
            ->with('success', 'Cartão excluído com sucesso.');
    }
}
