<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Remove a FK de id_esb
        DB::statement('ALTER TABLE pse_avaliacoes DROP CONSTRAINT pse_avaliacoes_id_esb_foreign');

        // Altera bigint -> varchar
        DB::statement("ALTER TABLE pse_avaliacoes ALTER COLUMN id_esb TYPE VARCHAR(10) USING id_esb::text");

        Schema::table('pse_avaliacoes', function (Blueprint $table) {

            $table->date('data_avaliacao')->nullable();

            $table->text('observacao')->nullable();

            $table->bigInteger('id_sisusuario')->nullable();

            $table->boolean('ativo')->default(true);

        });
    }

    public function down(): void
    {
        Schema::table('pse_avaliacoes', function (Blueprint $table) {

            $table->dropColumn([
                'data_avaliacao',
                'observacao',
                'id_sisusuario',
                'ativo'
            ]);

        });

        DB::statement("ALTER TABLE pse_avaliacoes ALTER COLUMN id_esb TYPE BIGINT USING NULLIF(id_esb,'')::bigint");
    }
};