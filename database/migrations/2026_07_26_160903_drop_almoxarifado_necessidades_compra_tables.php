<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {

        Schema::dropIfExists(
            'almoxarifado_necessidade_compra_historicos'
        );


        Schema::dropIfExists(
            'almoxarifado_necessidades_compra'
        );

    }


    public function down(): void
    {

        // Não recriar automaticamente.
        // A estrutura original permanece nas migrations antigas.

    }

};