<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE federacoes MODIFY cnpj VARCHAR(14) NULL");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE federacoes MODIFY cnpj VARCHAR(11) NULL");
    }
};
