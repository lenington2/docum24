<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('documentos') && !Schema::hasColumn('documentos', 'hash')) {
            Schema::table('documentos', function (Blueprint $t) {
                $t->string('hash', 64)->nullable()->index();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('documentos', 'hash')) {
            Schema::table('documentos', function (Blueprint $t) {
                $t->dropColumn('hash');
            });
        }
    }
};
