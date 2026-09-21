<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('passaplantao_prioridade', function (Blueprint $table) {
            $table->id();
            $table->string('prioridade');
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        DB::table('passaplantao_prioridade')->insert([
            [
                'prioridade' => 'Baixa',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prioridade' => 'Média',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prioridade' => 'Alta',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'prioridade' => 'Crítica',
                'ativo' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('passaplantao_prioridade');
    }
};
