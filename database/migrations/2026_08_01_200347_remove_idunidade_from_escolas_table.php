<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Remove a chave estrangeira, caso exista
        DB::statement('ALTER TABLE escolas DROP CONSTRAINT IF EXISTS escolas_idunidade_foreign');

        // Remove a coluna
        Schema::table('escolas', function (Blueprint $table) {
            $table->dropColumn('idunidade');
        });
    }

    public function down(): void
    {
        Schema::table('escolas', function (Blueprint $table) {

            $table->unsignedBigInteger('idunidade')->nullable();

            $table->foreign('idunidade')
                ->references('idunidade')
                ->on('unidades');

        });
    }
};