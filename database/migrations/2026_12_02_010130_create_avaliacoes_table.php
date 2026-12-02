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
        Schema::create('avaliacoes', function (Blueprint $table) {
            $table->id();
            $table->enum('trimestre',['1º trimestre','2º trimestre','3º trimestre',]);
            $table->enum('tipo',['Continuas','Prova trimestrais']);
            $table->float('nota',8,2)->default(0);

            $table->unsignedBigInteger('matricula_id');
            $table->unsignedMediumInteger('disciplina_id');

            $table->foreign('matricula_id')->references('id')->on('matriculas')->onUpdate('cascade');
            $table->foreign('disciplina_id')->references('id')->on('disciplinas')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('avaliacoes');
    }
};
