<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('contacts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('nome');
            $table->string('cognome')->nullable();
            $table->string('telefono')->nullable();
            $table->string('email')->nullable();
            $table->string('azienda')->nullable();
            $table->text('note')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'nome']);
        });
    }
    public function down(): void { Schema::dropIfExists('contacts'); }
};
