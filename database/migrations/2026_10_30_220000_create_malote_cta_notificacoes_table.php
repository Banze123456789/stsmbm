<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('malote_cta_notificacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('protocolo_id')->constrained('malote_protocolos')->cascadeOnDelete();
            $table->unsignedInteger('numero_tentativa');
            $table->string('email_destino', 254);
            $table->string('email_copia', 254)->nullable();
            $table->string('status', 20)->default('na_fila');
            $table->text('erro')->nullable();
            $table->foreignId('usuario_id')->nullable()->constrained('usuarios')->nullOnDelete();
            $table->timestamp('enviado_em')->nullable();
            $table->timestamps();
            $table->index(['protocolo_id', 'numero_tentativa']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('malote_cta_notificacoes');
    }
};
