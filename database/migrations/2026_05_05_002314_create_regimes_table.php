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
        Schema::create('regimes', function (Blueprint $table) {
            $table->increments('Id_Regime');
            $table->string('descricao', 255);
            $table->tinyInteger('Ativo')->default(1);
            $table->timestamp('data_create')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('regimes');
    }
};
