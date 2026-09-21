<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('dashboard_usuario', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | Usuário
            |--------------------------------------------------------------------------
            |
            | Relaciona com usuarios.id.
            |
            | Não altera a tabela usuarios.
            |
            */
            $table->foreignId('usuario_id')
                ->constrained('usuarios')
                ->cascadeOnDelete();

            /*
            |--------------------------------------------------------------------------
            | Dashboard / Visão
            |--------------------------------------------------------------------------
            */
            $table->foreignId('dashboard_id')
                ->constrained('dashboards')
                ->cascadeOnDelete();

            $table->timestamps();

            /*
            |--------------------------------------------------------------------------
            | Evita duplicidade
            |--------------------------------------------------------------------------
            |
            | Um usuário não pode receber duas vezes
            | a mesma visão.
            |
            */
            $table->unique(
                ['usuario_id', 'dashboard_id'],
                'dashboard_usuario_unique'
            );

            /*
            |--------------------------------------------------------------------------
            | Índices
            |--------------------------------------------------------------------------
            */
            $table->index('usuario_id');
            $table->index('dashboard_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dashboard_usuario');
    }
};