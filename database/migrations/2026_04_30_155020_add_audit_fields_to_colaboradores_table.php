<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('colaboradores', function (Blueprint $table) {
            // timestamps padrão
            $table->timestamps();

            // usuários responsáveis
            $table->unsignedBigInteger('created_by')->nullable()->after('created_at');
            $table->unsignedBigInteger('updated_by')->nullable()->after('updated_at');

            // foreign keys (ajuste se sua tabela não for 'users')
            $table->foreign('created_by')->references('id')->on('usuarios')->nullOnDelete();
            $table->foreign('updated_by')->references('id')->on('usuarios')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('colaboradores', function (Blueprint $table) {
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            $table->dropColumn([
                'created_at',
                'updated_at',
                'created_by',
                'updated_by'
            ]);
        });
    }
};