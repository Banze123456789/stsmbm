<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('malote_protocolos', function (Blueprint $table) {
            $table->string('aos_cuidados_de', 255)->nullable()->after('profissional_cta_id');
        });
    }

    public function down(): void
    {
        Schema::table('malote_protocolos', function (Blueprint $table) {
            $table->dropColumn('aos_cuidados_de');
        });
    }
};
