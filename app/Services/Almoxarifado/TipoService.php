<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoTipo;
use Illuminate\Support\Facades\DB;
use Exception;

class TipoService
{
    /**
     * Lista os tipos.
     */
        public function listar($pesquisa = null)
        {
            return AlmoxarifadoTipo::when($pesquisa, function ($query) use ($pesquisa) {

                    $query->where('nome', 'ILIKE', "%{$pesquisa}%")
                        ->orWhere('descricao', 'ILIKE', "%{$pesquisa}%");

                })

                ->orderBy('nome')

                ->get();
        }
    /**
     * Localiza um tipo.
     */
    public function buscar($id)
    {
        return AlmoxarifadoTipo::findOrFail($id);
    }

    /**
     * Cadastra um tipo.
     */
    public function criar(array $dados)
    {
        DB::beginTransaction();

        try {

            $tipo = AlmoxarifadoTipo::create([
                'nome'       => mb_strtoupper($dados['nome']),
                'descricao'  => $dados['descricao'] ?? null,
                'ativo'      => $dados['ativo'] ?? true,
            ]);

            DB::commit();

            return $tipo;

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Atualiza um tipo.
     */
    public function atualizar($id, array $dados)
    {
        DB::beginTransaction();

        try {

            $tipo = AlmoxarifadoTipo::findOrFail($id);

            $tipo->update([
                'nome'       => mb_strtoupper($dados['nome']),
                'descricao'  => $dados['descricao'] ?? null,
                'ativo'      => $dados['ativo'] ?? false,
            ]);

            DB::commit();

            return $tipo;

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Exclui um tipo.
     */
    public function excluir($id)
    {
        DB::beginTransaction();

        try {

            $tipo = AlmoxarifadoTipo::findOrFail($id);

            /*
             * Não permite excluir se existir material vinculado.
             */
            if ($tipo->materiais()->exists()) {

                throw new Exception('Existem materiais vinculados a este tipo.');

            }

            $tipo->delete();

            DB::commit();

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;

        }
    }
}