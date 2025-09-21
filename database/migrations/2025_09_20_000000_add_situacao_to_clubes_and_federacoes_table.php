<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('clubes', function (Blueprint $table) {
            if (!Schema::hasColumn('clubes', 'situacao')) {
                $column = $table->enum('situacao', ['apto', 'irregular'])
                    ->default('apto');

                if (Schema::hasColumn('clubes', 'whatsapp_admin')) {
                    $column->after('whatsapp_admin');
                }
            }
        });

        Schema::table('federacoes', function (Blueprint $table) {
            if (!Schema::hasColumn('federacoes', 'situacao')) {
                $column = $table->enum('situacao', ['apto', 'irregular'])
                    ->default('apto');

                if (Schema::hasColumn('federacoes', 'telefone')) {
                    $column->after('telefone');
                }
            }
        });
    }

    public function down(): void
    {
        Schema::table('clubes', function (Blueprint $table) {
            if (Schema::hasColumn('clubes', 'situacao')) {
                $table->dropColumn('situacao');
            }
        });

        Schema::table('federacoes', function (Blueprint $table) {
            if (Schema::hasColumn('federacoes', 'situacao')) {
                $table->dropColumn('situacao');
            }
        });
    }
};