<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('almoxarifado_inventarios', function (Blueprint $table) {

            $table->id();

            $table->foreignId('usuario_id')
                ->constrained('usuarios');

            $table->string('descricao')
                ->nullable();

            $table->enum('status', [

                'Aberto',
                'Em contagem',
                'Finalizado',
                'Cancelado'

            ])
            ->default('Aberto');


            $table->timestamp('data_abertura')
                ->nullable();


            $table->timestamp('data_finalizacao')
                ->nullable();


            $table->timestamps();


            $table->index('status');

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('almoxarifado_inventarios');
    }

};