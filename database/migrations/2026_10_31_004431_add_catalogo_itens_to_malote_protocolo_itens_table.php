
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_protocolo_itens', function (Blueprint $table) {
            $table->unsignedBigInteger('categoria_id')
                ->nullable()
                ->after('descricao');

            $table->unsignedBigInteger('tipo_item_id')
                ->nullable()
                ->after('categoria_id');

            $table->text('observacao_catalogo')
                ->nullable()
                ->after('tipo_item_id');

            $table->foreign('categoria_id')
                ->references('id')
                ->on('malote_categorias_itens')
                ->nullOnDelete();

            $table->foreign('tipo_item_id')
                ->references('id')
                ->on('malote_tipos_itens')
                ->nullOnDelete();

            $table->index('categoria_id');
            $table->index('tipo_item_id');
        });
    }

    public function down(): void
    {
        Schema::table('malote_protocolo_itens', function (Blueprint $table) {
            $table->dropForeign(['categoria_id']);
            $table->dropForeign(['tipo_item_id']);

            $table->dropIndex(['categoria_id']);
            $table->dropIndex(['tipo_item_id']);

            $table->dropColumn([
                'categoria_id',
                'tipo_item_id',
                'observacao_catalogo',
            ]);
        });
    }
};
