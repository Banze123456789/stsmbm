<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        /*
         * ============================================================
         * PROTOCOLO DE PRÓSTATA - ACOMPANHAMENTO
         * ============================================================
         */

        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->unsignedBigInteger('usuarios_id')
                ->nullable()
                ->after('id');

            $table->unsignedBigInteger('unidades_id')
                ->nullable()
                ->after('usuarios_id');

            $table->index('usuarios_id', 'ppa_usuarios_id_index');
            $table->index('unidades_id', 'ppa_unidades_id_index');

            $table->foreign('usuarios_id', 'ppa_usuarios_id_foreign')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->foreign('unidades_id', 'ppa_unidades_id_foreign')
                ->references('idunidade')
                ->on('unidades')
                ->nullOnDelete();
        });

        /*
         * Preenche a unidade dos registros antigos
         * utilizando a unidade do usuário responsável.
         */
        DB::statement("
            UPDATE protocolo_prostata_acompanhamento p
               SET unidades_id = u.idunidade
              FROM usuarios u
             WHERE p.usuarios_id = u.id
               AND p.unidades_id IS NULL
        ");


        /*
         * ============================================================
         * PROTOCOLO DE PRÓSTATA - CONTATOS DA REGULAÇÃO
         * ============================================================
         */

        Schema::table('protocolo_prostata_regulacao_contatos', function (Blueprint $table) {
            $table->unsignedBigInteger('usuarios_id')
                ->nullable()
                ->after('id');

            $table->unsignedBigInteger('unidades_id')
                ->nullable()
                ->after('usuarios_id');

            $table->index('usuarios_id', 'pprc_usuarios_id_index');
            $table->index('unidades_id', 'pprc_unidades_id_index');

            $table->foreign('usuarios_id', 'pprc_usuarios_id_foreign')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->foreign('unidades_id', 'pprc_unidades_id_foreign')
                ->references('idunidade')
                ->on('unidades')
                ->nullOnDelete();
        });

        /*
         * Preenche a unidade dos contatos antigos
         * através do acompanhamento relacionado.
         */
        DB::statement("
            UPDATE protocolo_prostata_regulacao_contatos c
               SET unidades_id = p.unidades_id
              FROM protocolo_prostata_acompanhamento p
             WHERE c.id_protocolo_prostata_acompanhamento = p.id
               AND c.unidades_id IS NULL
        ");


        /*
         * ============================================================
         * PROTOCOLO DE PRÓSTATA - BIÓPSIAS
         * ============================================================
         */

        Schema::table('protocolo_prostata_biopsias', function (Blueprint $table) {
            $table->unsignedBigInteger('usuarios_id')
                ->nullable()
                ->after('id');

            $table->unsignedBigInteger('unidades_id')
                ->nullable()
                ->after('usuarios_id');

            $table->index('usuarios_id', 'ppb_usuarios_id_index');
            $table->index('unidades_id', 'ppb_unidades_id_index');

            $table->foreign('usuarios_id', 'ppb_usuarios_id_foreign')
                ->references('id')
                ->on('usuarios')
                ->nullOnDelete();

            $table->foreign('unidades_id', 'ppb_unidades_id_foreign')
                ->references('idunidade')
                ->on('unidades')
                ->nullOnDelete();
        });

        /*
         * Preenche a unidade das biópsias antigas
         * através do acompanhamento relacionado.
         */
        DB::statement("
            UPDATE protocolo_prostata_biopsias b
               SET unidades_id = p.unidades_id
              FROM protocolo_prostata_acompanhamento p
             WHERE b.id_protocolo_prostata_acompanhamento = p.id
               AND b.unidades_id IS NULL
        ");
    }

    public function down(): void
    {
        /*
         * ============================================================
         * BIÓPSIAS
         * ============================================================
         */

        Schema::table('protocolo_prostata_biopsias', function (Blueprint $table) {
            $table->dropForeign('ppb_usuarios_id_foreign');
            $table->dropForeign('ppb_unidades_id_foreign');

            $table->dropIndex('ppb_usuarios_id_index');
            $table->dropIndex('ppb_unidades_id_index');

            $table->dropColumn([
                'usuarios_id',
                'unidades_id',
            ]);
        });


        /*
         * ============================================================
         * CONTATOS DA REGULAÇÃO
         * ============================================================
         */

        Schema::table('protocolo_prostata_regulacao_contatos', function (Blueprint $table) {
            $table->dropForeign('pprc_usuarios_id_foreign');
            $table->dropForeign('pprc_unidades_id_foreign');

            $table->dropIndex('pprc_usuarios_id_index');
            $table->dropIndex('pprc_unidades_id_index');

            $table->dropColumn([
                'usuarios_id',
                'unidades_id',
            ]);
        });


        /*
         * ============================================================
         * ACOMPANHAMENTO
         * ============================================================
         */

        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->dropForeign('ppa_usuarios_id_foreign');
            $table->dropForeign('ppa_unidades_id_foreign');

            $table->dropIndex('ppa_usuarios_id_index');
            $table->dropIndex('ppa_unidades_id_index');

            $table->dropColumn([
                'usuarios_id',
                'unidades_id',
            ]);
        });
    }
};