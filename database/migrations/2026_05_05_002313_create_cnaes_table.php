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
        Schema::create('cnaes', function (Blueprint $table) {
            $table->increments('Id_Cnae');
            $table->string('desc_cnae', 255);
            $table->string('numero_cnae', 50);
            $table->tinyInteger('ativo')->default(1);
            $table->timestamp('data_create')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cnaes');
    }
};
