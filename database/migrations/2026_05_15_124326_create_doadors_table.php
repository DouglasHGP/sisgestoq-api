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
        Schema::create('doadors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes');
            $table->string('nome');
            $table->string('documento')->nullable(); // CPF ou CNPJ
            $table->string('telefone')->nullable();
            $table->string('email')->nullable();
            $table->string('tipo')->default('pessoa_fisica'); // pessoa_fisica, pessoa_juridica
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doadors');
    }
};
