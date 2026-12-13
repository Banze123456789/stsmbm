
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('notificacoes_sistema', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->unsignedBigInteger('usuario_origem_id')->nullable();
            $table->string('modulo')->nullable();
            $table->string('tipo')->nullable();
            $table->string('titulo')->nullable();
            $table->text('mensagem')->nullable();
            $table->text('url')->nullable();
            $table->unsignedBigInteger('registro_id')->nullable();
            $table->boolean('lida')->default(false);
            $table->timestamp('lida_em')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('notificacoes_sistema', function (Blueprint $table) {
            $table->dropColumn([
                'usuario_id',
                'usuario_origem_id',
                'modulo',
                'tipo',
                'titulo',
                'mensagem',
                'url',
                'registro_id',
                'lida',
                'lida_em',
            ]);
        });
    }
};
