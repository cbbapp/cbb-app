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
        Schema::table('atletas', function (Blueprint $table) {
            if (!Schema::hasColumn('atletas', 'categoria')) {
                $table->enum('categoria', ['masculino', 'feminino'])
                    ->default('masculino')
                    ->after('situacao');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('atletas', function (Blueprint $table) {
            if (Schema::hasColumn('atletas', 'categoria')) {
                $table->dropColumn('categoria');
            }
        });
    }
};
