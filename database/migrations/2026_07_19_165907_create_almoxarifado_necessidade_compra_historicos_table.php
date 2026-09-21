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
        Schema::create('almoxarifado_necessidade_compra_historicos', function (Blueprint $table) {

            $table->id();


            $table->foreignId('necessidade_id')
                ->constrained('almoxarifado_necessidades_compra')
                ->cascadeOnDelete();


            $table->foreignId('usuario_id')
                ->constrained('usuarios');


            $table->enum('status_anterior', [

                'Pendente',
                'Em análise',
                'Aprovada',
                'Comprada',
                'Cancelada'

            ])
            ->nullable();



            $table->enum('status_novo', [

                'Pendente',
                'Em análise',
                'Aprovada',
                'Comprada',
                'Cancelada'

            ]);



            $table->text('observacao')
                ->nullable();



            $table->timestamps();



            $table->index('necessidade_id');

            $table->index('usuario_id');

            $table->index('status_novo');


        });
    }



    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists(
            'almoxarifado_necessidade_compra_historicos'
        );
    }

};