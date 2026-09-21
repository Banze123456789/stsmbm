<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('escolas', function (Blueprint $table) {
            $table->id(); // id (chave primária)

            $table->string('descricao'); // nome/descrição da escola

            $table->unsignedBigInteger('idunidade'); // relacionamento (se houver)

            $table->boolean('ativo')->default(true); // ativo/inativo

            $table->string('inep', 20)->nullable(); // código INEP

            $table->string('tipo', 50)->nullable(); // tipo da escola

            $table->timestamps();

            // Se quiser chave estrangeira (opcional)
             $table->foreign('idunidade')->references('idunidade')->on('unidades');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('escolas');
    }
};