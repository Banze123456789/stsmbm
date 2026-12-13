
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('malote_protocolos', 'unidade_recebimento_atual_id')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->integer('unidade_recebimento_atual_id')
                    ->nullable()
                    ->after('unidade_destino_id');

                $table->foreign('unidade_recebimento_atual_id')
                    ->references('idunidade')
                    ->on('unidades')
                    ->restrictOnDelete();

                $table->index(
                    'unidade_recebimento_atual_id',
                    'malote_protocolos_unidade_recebimento_atual_idx'
                );
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('malote_protocolos', 'unidade_recebimento_atual_id')) {
            Schema::table('malote_protocolos', function (Blueprint $table) {
                $table->dropForeign(['unidade_recebimento_atual_id']);

                $table->dropIndex(
                    'malote_protocolos_unidade_recebimento_atual_idx'
                );

                $table->dropColumn('unidade_recebimento_atual_id');
            });
        }
    }
};
