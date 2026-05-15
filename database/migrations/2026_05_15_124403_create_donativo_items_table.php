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
        Schema::create('donativo_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('donativo_id')->constrained('donativos')->onDelete('cascade');
            $table->foreignId('item_id')->constrained('items');
            $table->decimal('quantidade', 15, 2);
            $table->date('validade')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donativo_items');
    }
};
