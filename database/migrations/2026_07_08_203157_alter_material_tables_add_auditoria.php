<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // material_status
        Schema::table('material_status', function (Blueprint $table) {

            $table->foreignId('created_by')
                ->nullable()
                ->after('ativo')
                ->constrained('usuarios');

            $table->foreignId('updated_by')
                ->nullable()
                ->after('created_by')
                ->constrained('usuarios');

        });

        // material_categorias
        Schema::table('material_categorias', function (Blueprint $table) {

            $table->foreignId('created_by')
                ->nullable()
                ->after('ativo')
                ->constrained('usuarios');

            $table->foreignId('updated_by')
                ->nullable()
                ->after('created_by')
                ->constrained('usuarios');

        });



        // material_movimentacoes
        Schema::table('material_movimentacoes', function (Blueprint $table) {

            $table->foreignId('created_by')
                ->nullable()
                ->after('ativo')
                ->constrained('usuarios');

            $table->foreignId('updated_by')
                ->nullable()
                ->after('created_by')
                ->constrained('usuarios');

        });

        // material_atendimentos
        Schema::table('material_atendimentos', function (Blueprint $table) {

            $table->string('numero_os')
                ->nullable()
                ->after('id');

        });
    }

    public function down(): void
    {
        Schema::table('material_status', function (Blueprint $table) {

            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');

        });

        Schema::table('material_categorias', function (Blueprint $table) {

            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');

        });

     
        Schema::table('material_movimentacoes', function (Blueprint $table) {

            $table->dropConstrainedForeignId('created_by');
            $table->dropConstrainedForeignId('updated_by');

        });

        Schema::table('material_atendimentos', function (Blueprint $table) {

            $table->dropColumn('numero_os');

        });
    }
};