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
      Schema::table('painel_guiches', function (Blueprint $table) {

            $table->integer('usuario_id')->nullable()->after('id');

            $table->tinyInteger('ocupado')
                  ->default(0)
                  ->after('usuario_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('painel_guiches', function (Blueprint $table) {

            $table->dropColumn(['usuario_id', 'ocupado']);
        });
    }
};
  