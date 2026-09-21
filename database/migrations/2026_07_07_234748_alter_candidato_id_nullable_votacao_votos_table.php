<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->foreignId('candidato_id')
                ->nullable()
                ->change();

        });
    }


    public function down(): void
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->foreignId('candidato_id')
                ->nullable(false)
                ->change();

        });
    }

};