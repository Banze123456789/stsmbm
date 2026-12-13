<?php
namespace App\Services\Kanban;

use App\Models\Kanban\Equipe;
use App\Models\Kanban\EquipeUsuario;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class EquipeService
{
    public function __construct(
        private PermissaoKanbanService $permissaoService
    ) {
    }

    /**
     * Cria uma equipe.
     */
    public function criar(array $dados, User $usuario): Equipe
    {
        $this->validarPermissao($usuario);

        return DB::transaction(function () use ($dados, $usuario) {
            $nome = trim((string) ($dados['nome'] ?? ''));

            if ($nome === '') {
                throw ValidationException::withMessages([
                    'nome' => 'Informe o nome da equipe.',
                ]);
            }

            return Equipe::create([
                'nome' => $nome,
                'descricao' => $dados['descricao'] ?? null,
                'ativo' => $dados['ativo'] ?? true,
                'criado_por' => $usuario->id,
                'alterado_por' => $usuario->id,
            ]);
        });
    }

    /**
     * Atualiza os dados de uma equipe.
     */
    public function atualizar(
        Equipe $equipe,
        array $dados,
        User $usuario
    ): Equipe {
        $this->validarPermissao($usuario);

        return DB::transaction(function () use ($equipe, $dados, $usuario) {
            $equipe = Equipe::whereKey($equipe->id)
                ->lockForUpdate()
                ->firstOrFail();

            $camposPermitidos = [
                'nome',
                'descricao',
                'ativo',
            ];

            $atualizacao = array_intersect_key(
                $dados,
                array_flip($camposPermitidos)
            );

            if (array_key_exists('nome', $atualizacao)) {
                $atualizacao['nome'] = trim((string) $atualizacao['nome']);

                if ($atualizacao['nome'] === '') {
                    throw ValidationException::withMessages([
                        'nome' => 'O nome da equipe não pode ficar vazio.',
                    ]);
                }
            }

            if (empty($atualizacao)) {
                return $equipe;
            }

            $atualizacao['alterado_por'] = $usuario->id;

            $equipe->update($atualizacao);

            return $equipe->fresh();
        });
    }

    /**
     * Adiciona ou atualiza um usuário na equipe.
     */
    public function adicionarUsuario(
        Equipe $equipe,
        int $usuarioId,
        string $perfil,
        User $responsavel
    ): EquipeUsuario {
        $this->validarPermissao($responsavel);

        return DB::transaction(function () use (
            $equipe,
            $usuarioId,
            $perfil,
            $responsavel
        ) {
            $equipe = Equipe::whereKey($equipe->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$equipe->ativo) {
                throw ValidationException::withMessages([
                    'equipe' => 'Não é possível adicionar usuários a uma equipe inativa.',
                ]);
            }

            $usuarioExiste = User::whereKey($usuarioId)->exists();

            if (!$usuarioExiste) {
                throw ValidationException::withMessages([
                    'usuario_id' => 'O usuário informado não existe.',
                ]);
            }

            $perfil = trim($perfil);

            if ($perfil === '') {
                throw ValidationException::withMessages([
                    'perfil' => 'Informe o perfil do usuário na equipe.',
                ]);
            }

            $vinculo = EquipeUsuario::updateOrCreate(
                [
                    'equipe_id' => $equipe->id,
                    'usuario_id' => $usuarioId,
                ],
                [
                    'perfil' => $perfil,
                    'ativo' => true,
                    'adicionado_por' => $responsavel->id,
                ]
            );

            return $vinculo->fresh(['equipe', 'usuario']);
        });
    }

    /**
     * Ativa ou desativa o vínculo de um usuário na equipe.
     */
    public function alterarStatusUsuario(
        Equipe $equipe,
        int $usuarioId,
        bool $ativo,
        User $responsavel
    ): EquipeUsuario {
        $this->validarPermissao($responsavel);

        return DB::transaction(function () use (
            $equipe,
            $usuarioId,
            $ativo
        ) {
            $vinculo = EquipeUsuario::where('equipe_id', $equipe->id)
                ->where('usuario_id', $usuarioId)
                ->lockForUpdate()
                ->first();

            if (!$vinculo) {
                throw ValidationException::withMessages([
                    'usuario_id' => 'Este usuário não está vinculado à equipe.',
                ]);
            }

            $vinculo->update([
                'ativo' => $ativo,
            ]);

            return $vinculo->fresh(['equipe', 'usuario']);
        });
    }

    /**
     * Remove definitivamente o vínculo do usuário com a equipe.
     */
    public function removerUsuario(
        Equipe $equipe,
        int $usuarioId,
        User $responsavel
    ): void {
        $this->validarPermissao($responsavel);

        DB::transaction(function () use ($equipe, $usuarioId) {
            $vinculo = EquipeUsuario::where('equipe_id', $equipe->id)
                ->where('usuario_id', $usuarioId)
                ->lockForUpdate()
                ->first();

            if (!$vinculo) {
                throw ValidationException::withMessages([
                    'usuario_id' => 'Este usuário não está vinculado à equipe.',
                ]);
            }

            $vinculo->delete();
        });
    }

    /**
     * Verifica a permissão administrativa de equipes.
     */
    private function validarPermissao(User $usuario): void
    {
        if (!$this->permissaoService->podeExecutar(
            $usuario,
            'gerenciar_equipes'
        )) {
            abort(403, 'Você não possui permissão para gerenciar equipes.');
        }
    }
}
