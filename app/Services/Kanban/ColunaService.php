<?php
namespace App\Services\Kanban;
use App\Models\Kanban\Cartao;
use App\Models\Kanban\Coluna;
use App\Models\Kanban\Quadro;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ColunaService
{
    public function __construct(
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria uma coluna em um quadro.
     */
    public function criar(
        Quadro $quadro,
        array $dados,
        User $usuario
    ): Coluna {
        return DB::transaction(function () use ($quadro, $dados, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->where('ativo', true)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarPermissao($usuario, $quadro);

            $nome = trim((string) ($dados['nome'] ?? ''));

            if ($nome === '') {
                throw ValidationException::withMessages([
                    'nome' => 'Informe o nome da coluna.',
                ]);
            }

            $duplicada = Coluna::where('quadro_id', $quadro->id)
                ->whereRaw('LOWER(nome) = ?', [mb_strtolower($nome)])
                ->exists();

            if ($duplicada) {
                throw ValidationException::withMessages([
                    'nome' => 'Já existe uma coluna com esse nome neste quadro.',
                ]);
            }

            $ordem = Coluna::where('quadro_id', $quadro->id)
                ->max('ordem') ?? 0;

            return Coluna::create([
                'quadro_id' => $quadro->id,
                'nome' => $nome,
                'cor' => $dados['cor'] ?? null,
                'ordem' => $dados['ordem'] ?? ($ordem + 1),
                'concluida' => $dados['concluida'] ?? false,
            ]);
        });
    }

    /**
     * Atualiza os dados de uma coluna.
     */
    public function atualizar(
        Coluna $coluna,
        array $dados,
        User $usuario
    ): Coluna {
        return DB::transaction(function () use ($coluna, $dados, $usuario) {
            $coluna = Coluna::whereKey($coluna->id)
                ->lockForUpdate()
                ->firstOrFail();

            $coluna->load('quadro');

            $this->validarPermissao($usuario, $coluna->quadro);

            $camposPermitidos = [
                'nome',
                'cor',
                'ordem',
                'concluida',
            ];

            $atualizacao = array_intersect_key(
                $dados,
                array_flip($camposPermitidos)
            );

            if (empty($atualizacao)) {
                return $coluna->load('quadro');
            }

            if (array_key_exists('nome', $atualizacao)) {
                $atualizacao['nome'] = trim(
                    (string) $atualizacao['nome']
                );

                if ($atualizacao['nome'] === '') {
                    throw ValidationException::withMessages([
                        'nome' => 'O nome da coluna não pode ficar vazio.',
                    ]);
                }

                $duplicada = Coluna::where('quadro_id', $coluna->quadro_id)
                    ->whereKeyNot($coluna->id)
                    ->whereRaw(
                        'LOWER(nome) = ?',
                        [mb_strtolower($atualizacao['nome'])]
                    )
                    ->exists();

                if ($duplicada) {
                    throw ValidationException::withMessages([
                        'nome' => 'Já existe uma coluna com esse nome neste quadro.',
                    ]);
                }
            }

            $coluna->update($atualizacao);

            return $coluna->fresh('quadro');
        });
    }

    /**
     * Ativa ou desativa uma coluna.
     *
     * Não permite desativar uma coluna que possua cartões vinculados,
     * inclusive cartões com exclusão lógica.
     */
    public function alterarStatus(
        Coluna $coluna,
        bool $ativo,
        User $usuario
    ): Coluna {
        return DB::transaction(function () use ($coluna, $ativo, $usuario) {
            $coluna = Coluna::whereKey($coluna->id)
                ->lockForUpdate()
                ->firstOrFail();

            $coluna->load('quadro');

            $this->validarPermissao($usuario, $coluna->quadro);

            if (!$ativo) {
                $possuiCartoes = Cartao::withTrashed()
                    ->where('coluna_id', $coluna->id)
                    ->exists();

                if ($possuiCartoes) {
                    throw ValidationException::withMessages([
                        'coluna' => 'Não é possível desativar uma coluna que possui cartões vinculados.',
                    ]);
                }
            }

            $coluna->update([
                'ativo' => $ativo,
            ]);

            return $coluna->fresh('quadro');
        });
    }

    /**
     * Reordena todas as colunas ativas de um quadro.
     *
     * Recebe uma lista de IDs na ordem desejada.
     */
    public function reordenar(
        Quadro $quadro,
        array $colunasIds,
        User $usuario
    ): void {
        DB::transaction(function () use ($quadro, $colunasIds, $usuario) {
            $quadro = Quadro::whereKey($quadro->id)
                ->where('ativo', true)
                ->lockForUpdate()
                ->firstOrFail();

            $this->validarPermissao($usuario, $quadro);

            $colunasIds = array_map('intval', $colunasIds);

            if (
                count($colunasIds) !== count(array_unique($colunasIds))
                || in_array(0, $colunasIds, true)
            ) {
                throw ValidationException::withMessages([
                    'colunas' => 'A lista de colunas contém identificadores inválidos ou repetidos.',
                ]);
            }

            $idsAtuais = Coluna::where('quadro_id', $quadro->id)
                ->where('ativo', true)
                ->orderBy('ordem')
                ->orderBy('id')
                ->lockForUpdate()
                ->pluck('id')
                ->map(fn ($id) => (int) $id)
                ->all();

            $idsRecebidos = $colunasIds;

            sort($idsAtuais);
            sort($idsRecebidos);

            if ($idsAtuais !== $idsRecebidos) {
                throw ValidationException::withMessages([
                    'colunas' => 'A lista enviada não corresponde às colunas ativas deste quadro.',
                ]);
            }

            foreach ($colunasIds as $indice => $colunaId) {
                Coluna::where('id', $colunaId)
                    ->where('quadro_id', $quadro->id)
                    ->where('ativo', true)
                    ->update([
                        'ordem' => $indice + 1,
                    ]);
            }
        });
    }

    /**
     * Verifica a permissão administrativa de colunas.
     *
     * Aceita gerenciamento individual do quadro ou permissão global.
     */
    private function validarPermissao(
        User $usuario,
        Quadro $quadro
    ): void {
        // Gerenciamento individual: somente neste quadro.
        if (
            $this->permissaoService->podeGerenciarQuadro(
                $usuario,
                $quadro
            )
        ) {
            return;
        }

        // Gerenciamento global: exige acesso global e permissão específica.
        if (
            $this->permissaoService->podeExecutar(
                $usuario,
                'gerenciar_colunas'
            )
        ) {
            return;
        }

        abort(403, 'Você não possui permissão para gerenciar colunas.');
    }
}
