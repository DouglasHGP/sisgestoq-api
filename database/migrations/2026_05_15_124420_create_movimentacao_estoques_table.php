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
        Schema::create('movimentacao_estoques', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes');
            $table->foreignId('estoque_id')->constrained('estoques');
            $table->foreignId('item_id')->constrained('items');
            $table->foreignId('usuario_id')->constrained('users'); // Quem operou
            $table->string('tipo_movimento'); // entrada, saida
            $table->decimal('quantidade', 15, 2);
            $table->string('origem_tipo')->nullable(); // Ex: Donativo, Entrega, Ajuste Manual
            $table->unsignedBigInteger('origem_id')->nullable(); // ID do registro de origem
            $table->timestamp('data_movimentacao')->useCurrent();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimentacao_estoques');
    }
};
