<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->unsignedBigInteger('id_colab')->nullable()->after('id');

            // opcional: foreign key
            $table->foreign('id_colab')
                  ->references('id_colab')
                  ->on('colaboradores')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('usuarios', function (Blueprint $table) {
            $table->dropForeign(['id_colab']);
            $table->dropColumn('id_colab');
        });
    }
};