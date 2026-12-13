<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Anexo;
use App\Models\Kanban\Cartao;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AnexoService
{
    public function __construct(
        private HistoricoService $historicoService,
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Adiciona um arquivo ao cartão.
     */
    public function adicionar(
        Cartao $cartao,
        UploadedFile $arquivo,
        User $usuario
    ): Anexo {
        $this->validarAcesso($cartao, $usuario);

        if (!$arquivo->isValid()) {
            throw ValidationException::withMessages([
                'arquivo' => 'O arquivo enviado é inválido.',
            ]);
        }

        Validator::make(
            ['arquivo' => $arquivo],
            [
                'arquivo' => [
                    'required',
                    'file',
                    'max:20480',
                    'mimes:pdf,jpg,jpeg,png,gif,webp,doc,docx,xls,xlsx,csv,txt,zip',
                ],
            ],
            [
                'arquivo.max' => 'O arquivo não pode ultrapassar 20 MB.',
                'arquivo.mimes' => 'O formato do arquivo não é permitido.',
            ]
        )->validate();

        return DB::transaction(function () use ($cartao, $arquivo, $usuario) {
            $cartao = Cartao::whereKey($cartao->id)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarAcesso($cartao, $usuario);

            $diretorio = 'kanban/anexos/' . $cartao->id;

            $extensao = $arquivo->extension();

            $nomeArquivo = (string) Str::uuid() . '.' . $extensao;

            $caminho = $arquivo->storeAs(
                $diretorio,
                $nomeArquivo,
                'local'
            );

            if (!$caminho) {
                throw new \RuntimeException(
                    'Não foi possível armazenar o arquivo.'
                );
            }

            try {
                $anexo = Anexo::create([
                    'cartao_id' => $cartao->id,
                    'usuario_id' => $usuario->id,
                    'nome_original' => $arquivo->getClientOriginalName(),
                    'nome_arquivo' => $nomeArquivo,
                    'caminho' => $caminho,
                    'mime_type' => $arquivo->getMimeType(),
                    'tamanho' => $arquivo->getSize(),
                ]);

                $this->historicoService->registrar(
                    $cartao,
                    $usuario,
                    'anexo_adicionado',
                    'Arquivo anexado: ' . $anexo->nome_original
                );

                return $anexo->load('usuario');
            } catch (\Throwable $erro) {
                Storage::disk('local')->delete($caminho);

                throw $erro;
            }
        });
    }

    /**
     * Realiza a exclusão lógica de um anexo.
     *
     * O arquivo físico é preservado para manter a possibilidade
     * de recuperação do registro.
     */
    public function excluir(
        Anexo $anexo,
        User $usuario
    ): void {
        DB::transaction(function () use ($anexo, $usuario) {
            $anexo = Anexo::whereKey($anexo->id)
                ->lockForUpdate()
                ->firstOrFail();

            $cartao = $anexo->cartao;

            $this->validarAcesso($cartao, $usuario);

            $nomeOriginal = $anexo->nome_original;

            $anexo->delete();

            $this->historicoService->registrar(
                $cartao,
                $usuario,
                'anexo_excluido',
                'Anexo removido: ' . $nomeOriginal
            );
        });
    }

    /**
     * Valida o acesso ao quadro e a permissão operacional.
     */
    private function validarAcesso(
        Cartao $cartao,
        User $usuario
    ): void {
        if (!$this->permissaoService->podeVisualizarQuadro(
            $usuario,
            $cartao->quadro
        )) {
            abort(403, 'Você não possui acesso a este quadro.');
        }

        if (!$this->permissaoService->podeExecutar(
            $usuario,
            'editar_cartao'
        )) {
            abort(403, 'Você não possui permissão para gerenciar anexos.');
        }
    }
}
