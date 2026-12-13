<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('usuario_unidades', function (Blueprint $table) {
            $table->unsignedBigInteger('usuario_id');
            $table->unsignedBigInteger('idunidade');
            $table->primary(['usuario_id', 'idunidade']);
            $table->index('idunidade');
        });

        // Preserva o acesso atual de todos os usuários cadastrados.
        DB::table('usuarios')
            ->whereNotNull('idunidade')
            ->select(['id', 'idunidade'])
            ->orderBy('id')
            ->chunk(500, function ($usuarios) {
                $registros = [];
                foreach ($usuarios as $usuario) {
                    $registros[] = [
                        'usuario_id' => $usuario->id,
                        'idunidade' => $usuario->idunidade,
                    ];
                }
                if ($registros) {
                    DB::table('usuario_unidades')->insertOrIgnore($registros);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('usuario_unidades');
    }
};
