<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->string('protocolo',40)
                ->unique()
                ->after('email');

        });
    }

    public function down()
    {
        Schema::table('votacao_votos', function (Blueprint $table) {

            $table->dropColumn('protocolo');

        });
    }
};
