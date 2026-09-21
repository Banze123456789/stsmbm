<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('votacao_evento_unidades', function (Blueprint $table) {

            $table->id();

            $table->foreignId('evento_id')
                ->constrained('votacao_eventos')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('idunidade');

            $table->timestamps();

            $table->unique([
                'evento_id',
                'idunidade'
            ]);

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('votacao_evento_unidades');
    }
};