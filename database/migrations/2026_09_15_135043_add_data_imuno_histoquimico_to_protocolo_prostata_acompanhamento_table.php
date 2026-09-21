<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->date('data_imuno_histoquimico')
                ->nullable()
                ->after('imuno_histoquimico');
        });
    }

    public function down(): void
    {
        Schema::table('protocolo_prostata_acompanhamento', function (Blueprint $table) {
            $table->dropColumn('data_imuno_histoquimico');
        });
    }
};