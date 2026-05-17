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
        Schema::create('donativo_itens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donativo_id')->constrained('donativos')->cascadeOnDelete();
            $table->foreignId('item_id')->constrained('items')->restrictOnDelete();
            $table->decimal('quantidade', 15, 2);
            $table->date('validade')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index('donativo_id');
            $table->index('item_id');
            $table->index('validade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donativo_itens');
    }
};
