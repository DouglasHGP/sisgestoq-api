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
        Schema::create('table_campanha_metas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes')->cascadeOnDelete();
            $table->foreignId('campanha_id')->constrained('campanhas')->cascadeOnDelete();

            // Relacionamentos polivalentes e opcionais
            $table->foreignId('categoria_id')->nullable()->constrained('categorias')->nullOnDelete();
            $table->foreignId('item_id')->nullable()->constrained('itens')->nullOnDelete();

            $table->decimal('quantidade_objetivo', 10, 2);
            $table->decimal('quantidade_atingida', 10, 2)->default(0.00);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_campanha_metas');
    }
};
