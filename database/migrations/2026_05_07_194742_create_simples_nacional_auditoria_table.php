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
        Schema::create('simples_nacional_auditoria', function (Blueprint $table) {
            $table->id();
            $table->string('tabela', 50); // anexos, faixas, reparticoes
            $table->unsignedBigInteger('registro_id');
            $table->string('acao', 20); // create, update, delete
            $table->unsignedBigInteger('usuario_id')->nullable();
            $table->foreign('usuario_id')->references('id')->on('users')->onDelete('set null');
            $table->json('dados_antigos')->nullable();
            $table->json('dados_novos')->nullable();
            $table->string('ip', 50)->nullable();
            $table->text('descricao')->nullable();
            $table->timestamp('data_alteracao')->useCurrent();
            $table->index(['tabela', 'registro_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('simples_nacional_auditoria');
    }
};
