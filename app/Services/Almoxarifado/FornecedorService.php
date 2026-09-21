<?php

namespace App\Services\Almoxarifado;

use App\Models\Almoxarifado\AlmoxarifadoFornecedor;
use Illuminate\Support\Facades\DB;

class FornecedorService
{
    public function salvar(array $dados): AlmoxarifadoFornecedor
    {
        return DB::transaction(function () use ($dados) {

            $dados['razao_social'] = mb_strtoupper($dados['razao_social']);

            if (!empty($dados['nome_fantasia'])) {
                $dados['nome_fantasia'] = mb_strtoupper($dados['nome_fantasia']);
            }

            $dados['ativo'] = $dados['ativo'] ?? false;

            return AlmoxarifadoFornecedor::create($dados);

        });
    }

    public function atualizar(AlmoxarifadoFornecedor $fornecedor, array $dados): AlmoxarifadoFornecedor
    {
        return DB::transaction(function () use ($fornecedor, $dados) {

            $dados['razao_social'] = mb_strtoupper($dados['razao_social']);

            if (!empty($dados['nome_fantasia'])) {
                $dados['nome_fantasia'] = mb_strtoupper($dados['nome_fantasia']);
            }

            $dados['ativo'] = $dados['ativo'] ?? false;

            $fornecedor->update($dados);

            return $fornecedor;

        });
    }

    public function excluir(AlmoxarifadoFornecedor $fornecedor): void
    {
        DB::transaction(function () use ($fornecedor) {

            $fornecedor->delete();

        });
    }
}