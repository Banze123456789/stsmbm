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

        if (!Schema::hasColumn('passaplantao_usuarios', 'ativo')) {

            $table->boolean('ativo')
                ->default(true)
                ->after('usuarios_id');
        }


        if (!Schema::hasColumn('passaplantao_usuarios', 'created_by')) {

            $table->unsignedBigInteger('created_by')
                ->nullable()
                ->after('ativo');
        }


        if (!Schema::hasColumn('passaplantao_usuarios', 'updated_by')) {

            $table->unsignedBigInteger('updated_by')
                ->nullable()
                ->after('created_by');
        }

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('passaplantao_usuarios', function (Blueprint $table) {

            $table->dropForeign(['usuarios_id']);
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);

            $table->dropColumn([
                'usuarios_id',
                'ativo',
                'created_by',
                'updated_by'
            ]);

        });
    }
};