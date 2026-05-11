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
        Schema::create('simples_nacional_faixas', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('anexo_id');
            $table->foreign('anexo_id')->references('id')->on('simples_nacional_anexos')->onDelete('cascade');
            $table->integer('numero_faixa'); // 1a, 2a, 3a...
            $table->decimal('receita_minima', 15, 2);
            $table->decimal('receita_maxima', 15, 2)->nullable();
            $table->decimal('aliquota', 5, 2); // percentual
            $table->decimal('valor_deducao', 15, 2)->default(0);
            $table->timestamps();
            $table->index(['anexo_id', 'numero_faixa']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simples_nacional_faixas');
    }
};
