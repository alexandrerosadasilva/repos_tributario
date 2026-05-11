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
        Schema::create('cliente_simples_nacional', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
            $table->unsignedBigInteger('anexo_id');
            $table->foreign('anexo_id')->references('id')->on('simples_nacional_anexos')->onDelete('restrict');
            $table->decimal('receita_anual', 15, 2)->nullable();
            $table->timestamp('data_vencimento')->nullable();
            $table->boolean('ativo')->default(true);
            $table->timestamps();
            $table->unique(['cliente_id', 'ativo']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cliente_simples_nacional');
    }
};
