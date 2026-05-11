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
        Schema::create('simples_nacional_reparticoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('faixa_id');
            $table->foreign('faixa_id')->references('id')->on('simples_nacional_faixas')->onDelete('cascade');
            $table->string('tributo', 50); // IRPJ, CSLL, Cofins, PIS, CPP, ISS
            $table->decimal('percentual', 5, 2);
            $table->timestamps();
            $table->unique(['faixa_id', 'tributo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simples_nacional_reparticoes');
    }
};
