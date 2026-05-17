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
        Schema::create('doadores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes')->cascadeOnDelete();
            $table->string('nome');
            $table->string('documento')->nullable();
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->string('tipo')->default('pessoa_fisica');
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index('organizacao_id');
            $table->index('tipo');

            $table->unique(['organizacao_id', 'documento']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doadores');
    }
};
