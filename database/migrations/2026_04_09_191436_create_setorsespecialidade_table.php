<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {

       Schema::create('painel_setoresespecialidades', function (Blueprint $table) {
            $table->id();
            $table->integer('idunidade') ->references('idunidade')->on('unidades')->onDelete('cascade');
            $table->string('nome');
            $table->timestamps();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {

       Schema::dropIfExists('painel_setoresespecialidades');

        Schema::dropIfExists('setors');

    }
};
