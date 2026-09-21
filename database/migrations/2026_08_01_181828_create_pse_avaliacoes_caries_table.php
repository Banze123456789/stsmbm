<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pse_avaliacoes_caries', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pse_avaliacao_id')
                  ->constrained('pse_avaliacoes')
                  ->cascadeOnDelete();

            $table->unsignedSmallInteger('a')->default(0);
            $table->unsignedSmallInteger('bd')->default(0);
            $table->unsignedSmallInteger('bp')->default(0);
            $table->unsignedSmallInteger('cd')->default(0);
            $table->unsignedSmallInteger('cp')->default(0);
            $table->unsignedSmallInteger('dd')->default(0);
            $table->unsignedSmallInteger('dp')->default(0);
            $table->unsignedSmallInteger('ed')->default(0);
            $table->unsignedSmallInteger('ep')->default(0);
            $table->unsignedSmallInteger('fd')->default(0);
            $table->unsignedSmallInteger('fp')->default(0);
            $table->unsignedSmallInteger('gd')->default(0);
            $table->unsignedSmallInteger('gp')->default(0);

            $table->string('risco',2)->nullable();

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pse_avaliacoes_caries');
    }
};