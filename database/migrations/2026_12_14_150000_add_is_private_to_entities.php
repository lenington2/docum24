<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['proyectos', 'categorias', 'documentos'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'is_private')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->boolean('is_private')->default(false)->index();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['proyectos', 'categorias', 'documentos'] as $table) {
            if (Schema::hasColumn($table, 'is_private')) {
                Schema::table($table, function (Blueprint $t) {
                    $t->dropColumn('is_private');
                });
            }
        }
    }
};
