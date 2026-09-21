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
        Schema::table('passaplantao_usuarios', function (Blueprint $table) {

            $table->foreign('usuarios_id')
                ->references('id')
                ->on('usuarios');

            $table->foreign('created_by')
                ->references('id')
                ->on('usuarios');

            $table->foreign('updated_by')
                ->references('id')
                ->on('usuarios');

        });
    }


    public function down(): void
    {
        Schema::table('passaplantao_usuarios', function (Blueprint $table) {

            $table->dropForeign(['usuarios_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

        });
    }
};
