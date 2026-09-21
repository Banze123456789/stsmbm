<?php

namespace App\Services\Transportes;

use App\Models\Transportes\Agendamento;
use App\Models\Transportes\Motorista;
use Illuminate\Support\Facades\DB;

class MotoristaService
{
    /**
     * Lista todos os motoristas e motoboys.
     */
    public function listar()
    {
        return Motorista::orderBy('nome')
            ->get();
    }


    /**
     * Busca um motorista ou motoboy.
     */
    public function buscar(int $id): Motorista
    {
        return Motorista::findOrFail($id);
    }


    /**
     * Cadastra um motorista ou motoboy.
     */
    public function store(array $dados): Motorista
    {
        DB::beginTransaction();

        try {

            $dados['nome'] = mb_strtoupper(
                trim($dados['nome']),
                'UTF-8'
            );

            $dados['tipo'] = $dados['tipo'] ?? 'MOTORISTA';

            $dados['ativo'] = $dados['ativo'] ?? true;

            $motorista = Motorista::create($dados);

            DB::commit();

            return $motorista;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }


    /**
     * Atualiza um motorista ou motoboy.
     */
    public function update(int $id, array $dados): Motorista
    {
        DB::beginTransaction();

        try {

            $motorista = Motorista::findOrFail($id);

            $dados['nome'] = mb_strtoupper(
                trim($dados['nome']),
                'UTF-8'
            );

            $dados['tipo'] = $dados['tipo']
                ?? $motorista->tipo
                ?? 'MOTORISTA';




            $motorista->update($dados);

            DB::commit();

            return $motorista;

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }


    /**
     * Exclui um motorista ou motoboy.
     */
    public function destroy(int $id): void
    {
        DB::beginTransaction();

        try {

            $motorista = Motorista::findOrFail($id);

            $possuiAgendamento = Agendamento::where(
                    'motorista_id',
                    $id
                )
                ->exists();

            if ($possuiAgendamento) {

                throw new \Exception(
                    'Não é possível excluir este motorista ou motoboy pois existem agendamentos vinculados.'
                );
            }

            $motorista->delete();

            DB::commit();

        } catch (\Exception $e) {

            DB::rollBack();

            throw $e;
        }
    }
}