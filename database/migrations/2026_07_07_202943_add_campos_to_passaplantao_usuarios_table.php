<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('passaplantao_usuarios', function (Blueprint $table) {

            $table->unsignedBigInteger('usuarios_id')->unique()->after('id');

            $table->boolean('ativo')
                  ->default(true)
                  ->after('usuarios_id');

            $table->unsignedBigInteger('created_by')
                  ->nullable()
                  ->after('ativo');

            $table->unsignedBigInteger('updated_by')
                  ->nullable()
                  ->after('created_by');

        });
    }

    public function down()
    {
        Schema::table('passaplantao_usuarios', function (Blueprint $table) {

            $table->dropColumn([
                'usuarios_id',
                'ativo',
                'created_by',
                'updated_by'
            ]);

        });
    }
};