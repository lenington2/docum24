<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('import_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('provider'); // gmail, drive
            $table->string('name'); // "Email da Unipol"
            $table->json('filters'); // {"from":"unipol","subject":null,"has_attachment":true}
            $table->foreignId('proyecto_id')->constrained()->onDelete('cascade');
            $table->foreignId('categoria_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('tipologia_id')->nullable()->constrained()->onDelete('set null');
            $table->boolean('auto_categorize')->default(true); // usar AI para categorizar
            $table->boolean('active')->default(true);
            $table->string('frequency')->default('daily'); // daily, hourly
            $table->timestamp('last_run_at')->nullable();
            $table->integer('imported_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('import_rules');
    }
};
