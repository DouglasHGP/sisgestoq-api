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
            $table->foreignId('organizacao_id')->constrained('organizacoes')->cascadeOnDelete();
            $table->foreignId('estoque_id')->constrained('estoques')->restrictOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->restrictOnDelete();
            $table->string('tipo_movimento');
            $table->decimal('quantidade', 15, 2);
            $table->string('origem_tipo')->nullable();
            $table->unsignedBigInteger('origem_id')->nullable();
            $table->timestamp('data_movimentacao')->useCurrent();
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index('organizacao_id');
            $table->index('estoque_id');
            $table->index('usuario_id');
            $table->index('tipo_movimento');
            $table->index(['origem_tipo', 'origem_id']);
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
