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
        Schema::create('donativos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('organizacao_id')->constrained('organizacoes')->cascadeOnDelete();
            $table->foreignId('doador_id')->constrained('doadores')->restrictOnDelete();
            $table->foreignId('campanha_id')->nullable()->constrained('campanhas')->nullOnDelete();
            $table->string('status')->default('prometido');
            $table->timestamp('data_promessa')->useCurrent();
            $table->timestamp('data_recebimento')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();

            $table->index('organizacao_id');
            $table->index('doador_id');
            $table->index('campanha_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donativos');
    }
};
