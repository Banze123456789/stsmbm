<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("
            ALTER TABLE reservas_salas
            ALTER COLUMN toalha_tnt TYPE VARCHAR(20)
            USING (
                CASE
                    WHEN toalha_tnt = TRUE THEN 'toalha'
                    WHEN toalha_tnt = FALSE THEN '0'
                    ELSE '0'
                END
            )
        ");
    }

    public function down(): void
    {
        DB::statement("
            ALTER TABLE reservas_salas
            ALTER COLUMN toalha_tnt TYPE BOOLEAN
            USING (
                CASE
                    WHEN toalha_tnt = 'toalha' THEN TRUE
                    WHEN toalha_tnt = 'tnt' THEN TRUE
                    ELSE FALSE
                END
            )
        ");
    }
};