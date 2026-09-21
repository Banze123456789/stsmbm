<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('transportes_tipos_servicos', function (Blueprint $table) {

            $table->id();

            $table->string('descricao', 100);

            $table->boolean('ativo')->default(true);

            $table->timestamps();

        });

        DB::table('transportes_tipos_servicos')->insert([
            [
                'descricao' => 'Transporte de Passageiros',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descricao' => 'Motoboy',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'descricao' => 'Remanejamento de Vacinas',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transportes_tipos_servicos');
    }
};