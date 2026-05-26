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
        Schema::create('itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes')->cascadeOnDelete();
            $table->string('nome');
            $table->string('categoria_item_id');
            $table->string('unidade_medida');
            $table->boolean('perecivel')->default(false);
            $table->decimal('estoque_minimo', 15, 2)->default(0);
            $table->boolean('ativo')->default(true);
            $table->timestamps();

            $table->index('organizacao_id');
            $table->index('categoria_item_id');
            $table->index('ativo');

            $table->unique(['organizacao_id', 'nome']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('itens');
    }
};
