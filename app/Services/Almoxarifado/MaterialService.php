<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoMaterial;
use Illuminate\Support\Facades\DB;
use Exception;

class MaterialService
{
    /**
     * Lista materiais.
     */
    public function listar($pesquisa = null)
    {
        return AlmoxarifadoMaterial::with('tipo')
            ->pesquisar($pesquisa)
            ->orderBy('nome')
            ->get();
    }

    /**
     * Localiza um material.
     */
    public function buscar($id)
    {
        return AlmoxarifadoMaterial::findOrFail($id);
    }

    /**
     * Cadastra material.
     */
    public function criar(array $dados)
    {
        DB::beginTransaction();

        try {

            $material = AlmoxarifadoMaterial::create([
                'tipo_id'            => $dados['tipo_id'],
                'codigo'             => $dados['codigo'] ?? null,
                'nome'               => mb_strtoupper($dados['nome']),
                'marca'              => mb_strtoupper($dados['marca'] ?? ''),
                'modelo'             => mb_strtoupper($dados['modelo'] ?? ''),
                'part_number'        => mb_strtoupper($dados['part_number'] ?? ''),
                'unidade_medida'     => strtoupper($dados['unidade_medida']),
                'estoque_minimo'     => $dados['estoque_minimo'],
                'estoque_maximo'     => $dados['estoque_maximo'] ?? null,
                'descricao'          => $dados['descricao'] ?? null,
                'controla_estoque'   => $dados['controla_estoque'] ?? true,
                'ativo'              => $dados['ativo'] ?? true,
            ]);

            DB::commit();

            return $material;

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Atualiza material.
     */
    public function atualizar($id, array $dados)
    {
        DB::beginTransaction();

        try {

            $material = AlmoxarifadoMaterial::findOrFail($id);

            $material->update([
                'tipo_id'            => $dados['tipo_id'],
                'codigo'             => $dados['codigo'] ?? null,
                'nome'               => mb_strtoupper($dados['nome']),
                'marca'              => mb_strtoupper($dados['marca'] ?? ''),
                'modelo'             => mb_strtoupper($dados['modelo'] ?? ''),
                'part_number'        => mb_strtoupper($dados['part_number'] ?? ''),
                'unidade_medida'     => strtoupper($dados['unidade_medida']),
                'estoque_minimo'     => $dados['estoque_minimo'],
                'estoque_maximo'     => $dados['estoque_maximo'] ?? null,
                'descricao'          => $dados['descricao'] ?? null,
                'controla_estoque'   => $dados['controla_estoque'] ?? false,
                'ativo'              => $dados['ativo'] ?? false,
            ]);

            DB::commit();

            return $material;

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Exclui material.
     */
    public function excluir($id)
    {
        DB::beginTransaction();

        try {

            $material = AlmoxarifadoMaterial::findOrFail($id);

            if ($material->lotes()->exists()) {
                throw new Exception('Este material possui movimentações de estoque e não pode ser excluído.');
            }

            if ($material->solicitacaoItens()->exists()) {
                throw new Exception('Este material possui solicitações vinculadas e não pode ser excluído.');
            }

            $material->delete();

            DB::commit();

        } catch (Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Retorna saldo atual.
     */
    public function saldo($id)
    {
        return $this->buscar($id)->saldoAtual();
    }
}