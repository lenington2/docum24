<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shared_accesses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // quien comparte
            $table->string('email'); // email del invitado
            $table->string('name'); // nombre del invitado
            $table->string('token', 64)->unique(); // token de acceso
            $table->enum('role', ['view', 'edit'])->default('view'); // rol
            $table->json('proyecto_ids'); // array de IDs de proyectos compartidos
            $table->boolean('active')->default(true);
            $table->timestamp('last_access_at')->nullable();
            $table->timestamp('expires_at')->nullable(); // null = no expira
            $table->timestamps();

            $table->index(['email', 'user_id']);
            $table->index('token');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shared_accesses');
    }
};
