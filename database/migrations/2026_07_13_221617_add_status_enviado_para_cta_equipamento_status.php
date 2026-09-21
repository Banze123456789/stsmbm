<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{

    public function up(): void
    {

        DB::table('equipamento_status')->insert([

            'descricao' => 'Enviado para o CTA',

            'cor' => '#6610f2',

            'ativo' => true,

            'created_at' => now(),

            'updated_at' => now(),

        ]);

    }



    public function down(): void
    {

        DB::table('equipamento_status')
            ->where('descricao','Enviado para o CTA')
            ->delete();

    }

};