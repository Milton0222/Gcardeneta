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
        Schema::create('comissao_membros', function (Blueprint $table) {
            $table->id();
            $table->string('funcao',50);
            $table->unsignedBigInteger('funcionario_id');
            $table->unsignedBigInteger('comissao_id');

            $table->foreign('comissao_id')->references('id')->on('comissoes')->onUpdate('cascade');
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comissao_membros');
    }
};
