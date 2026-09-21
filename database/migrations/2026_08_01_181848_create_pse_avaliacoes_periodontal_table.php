<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pse_avaliacoes_periodontal', function (Blueprint $table) {

            $table->id();

            $table->foreignId('pse_avaliacao_id')
                  ->constrained('pse_avaliacoes')
                  ->cascadeOnDelete();

            $table->enum('dp16',['0','1','2','B','6','8','X'])->default('0');
            $table->enum('dp11',['0','1','2','B','6','8','X'])->default('0');
            $table->enum('dp24',['0','1','2','B','6','8','X'])->default('0');
            $table->enum('dp44',['0','1','2','B','6','8','X'])->default('0');
            $table->enum('dp31',['0','1','2','B','6','8','X'])->default('0');
            $table->enum('dp36',['0','1','2','B','6','8','X'])->default('0');

            $table->enum('p_perio',['0','1','2','B','6','8'])->default('0');

            $table->timestamps();

        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pse_avaliacoes_periodontal');
    }
};