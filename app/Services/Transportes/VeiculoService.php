<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Veiculo;
use Illuminate\Support\Facades\DB;

class VeiculoService
{
    /**
     * Lista todos os veículos.
     */
    public function listar()
    {
        return Veiculo::orderBy('descricao')
            ->orderBy('modelo')
            ->get();
    }

    /**
     * Busca um veículo pelo ID.
     */
    public function buscar(int $id): Veiculo
    {
        return Veiculo::findOrFail($id);
    }

    /**
     * Cadastra um veículo.
     */
    public function store(array $dados): Veiculo
    {
        DB::beginTransaction();

        try {

            $dados['placa'] = strtoupper(
                trim($dados['placa'])
            );

            /*
            |--------------------------------------------------------------------------
            | Ativo
            |--------------------------------------------------------------------------
            |
            | No cadastro, se não vier informado, o veículo será criado ativo.
            |
            */

            $dados['ativo'] = isset($dados['ativo'])
                ? ((int) $dados['ativo'] === 1)
                : true;

            $veiculo = Veiculo::create($dados);

            DB::commit();

            return $veiculo;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Atualiza um veículo.
     */
    public function update(
        int $id,
        array $dados
    ): Veiculo {
        DB::beginTransaction();

        try {

            $veiculo = Veiculo::findOrFail($id);

            $dados['placa'] = strtoupper(
                trim($dados['placa'])
            );

            /*
            |--------------------------------------------------------------------------
            | Ativo
            |--------------------------------------------------------------------------
            |
            | Checkbox marcado:
            |     ativo = 1
            |
            | Checkbox desmarcado:
            |     ativo = 0
            |
            | Não usamos (bool) diretamente porque:
            |
            | (bool) "0" === true
            |
            | Por isso fazemos a conversão através de inteiro.
            |
            */

            $dados['ativo'] = isset($dados['ativo'])
                ? ((int) $dados['ativo'] === 1)
                : false;

            $veiculo->update($dados);

            DB::commit();

            return $veiculo;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Ativa ou desativa o veículo.
     *
     * O registro permanece no banco.
     */
    public function alternarStatus(int $id): Veiculo
    {
        DB::beginTransaction();

        try {

            $veiculo = Veiculo::findOrFail($id);

            $veiculo->ativo = !$veiculo->ativo;

            $veiculo->save();

            DB::commit();

            return $veiculo;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }

    /**
     * Exclui um veículo.
     *
     * Veículos que possuem histórico de agendamento
     * não podem ser excluídos.
     */
    public function destroy(int $id): void
    {
        DB::beginTransaction();

        try {

            $veiculo = Veiculo::findOrFail($id);

            if ($veiculo->agendamentos()->exists()) {

                throw new \Exception(
                    'Este veículo possui histórico de agendamentos e não pode ser excluído. Desative o veículo para retirá-lo da frota.'
                );
            }

            $veiculo->delete();

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }
}