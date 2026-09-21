<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{

    public function up(): void
    {

        /*
        |--------------------------------------------------------------------------
        | Remove status antigos do módulo de materiais
        |--------------------------------------------------------------------------
        */

        DB::table('material_status')
            ->whereIn('descricao', [

                'Recebido pela TI',
                'Enviado para Concerto',
                'Enviado para Troca',
                'Enviado para Configuração',
                'Recebido Concerto',
                'Entregue para Unidade',

            ])
            ->delete();



        /*
        |--------------------------------------------------------------------------
        | Insere status oficiais do fluxo de materiais
        |--------------------------------------------------------------------------
        */

        DB::table('material_status')->insert([


            [
                'descricao' => 'Recebido pela TI',
                'cor' => '#28a745',
                'ordem' => 1,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Em análise',
                'cor' => '#17a2b8',
                'ordem' => 2,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Enviado para Concerto',
                'cor' => '#ffc107',
                'ordem' => 3,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Aguardando peça',
                'cor' => '#fd7e14',
                'ordem' => 4,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Enviado para Troca',
                'cor' => '#dc3545',
                'ordem' => 5,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Enviado para Configuração',
                'cor' => '#6f42c1',
                'ordem' => 6,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Recebido Concerto',
                'cor' => '#20c997',
                'ordem' => 7,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Entregue para Unidade',
                'cor' => '#007bff',
                'ordem' => 8,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


            [
                'descricao' => 'Cancelado',
                'cor' => '#6c757d',
                'ordem' => 9,
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],


        ]);

    }



    public function down(): void
    {

        DB::table('material_status')
            ->whereIn('descricao', [

                'Recebido pela TI',
                'Em análise',
                'Enviado para Concerto',
                'Aguardando peça',
                'Enviado para Troca',
                'Enviado para Configuração',
                'Recebido Concerto',
                'Entregue para Unidade',
                'Cancelado',

            ])
            ->delete();

    }

};