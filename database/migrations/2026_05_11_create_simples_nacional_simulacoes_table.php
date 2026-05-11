<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('simples_nacional_simulacoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('cliente_id');
            $table->unsignedBigInteger('anexo_id');
            $table->decimal('receita_simulada', 15, 2);
            $table->decimal('aliquota_utilizada', 5, 2);
            $table->decimal('imposto_total', 15, 2);
            $table->decimal('valor_deducao', 15, 2);
            $table->json('reparticoes'); // Armazena a distribuição dos tributos
            $table->string('tipo', 20)->default('simulacao'); // 'simulacao' ou 'customizada'
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->string('ip', 50)->nullable();
            $table->timestamps();

            $table->foreign('cliente_id')->references('id')->on('clientes')->onDelete('cascade');
            $table->foreign('anexo_id')->references('id')->on('simples_nacional_anexos');
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('set null');

            $table->index(['cliente_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('simples_nacional_simulacoes');
    }
};
