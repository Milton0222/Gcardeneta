<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pauta_revisoes', function (Blueprint $table) {
            $table->id();
            $table->enum('decisao', ['Aprovado', 'Invalidado']);
            $table->unsignedBigInteger('pauta_id');
            $table->unsignedBigInteger('funcionario_id');
            $table->timestamps();

            $table->unique(['pauta_id', 'funcionario_id']);
            $table->foreign('pauta_id')->references('id')->on('pautas')->onUpdate('cascade');
            $table->foreign('funcionario_id')->references('id')->on('funcionarios')->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pauta_revisoes');
    }
};
