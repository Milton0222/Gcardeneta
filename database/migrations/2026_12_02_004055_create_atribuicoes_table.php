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
        Schema::create('atribuicoes', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('professor_id')->nullable();
            $table->unsignedBigInteger('disciplina_id');
            $table->unsignedBigInteger('classe_id')->nullable();
            $table->unsignedBigInteger('lectivo_id');

           // $table->primary(['professor_id','disciplina_id']);

            $table->foreign('professor_id')->references('id')->on('professores')->onUpdate('cascade');
            $table->foreign('disciplina_id')->references('id')->on('disciplinas')->onUpdate('cascade');
            $table->foreign('classe_id')->references('id')->on('classes')->onUpdate('cascade');
            $table->foreign('lectivo_id')->references('id')->on('ano_lectivos')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atribuicoes');
    }
};
