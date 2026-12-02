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
        Schema::create('matriculas', function (Blueprint $table) {
            $table->id();
            $table->enum('estado',['Transferido','Retido','Desistido','Pendente']);
            $table->string('foto')->nullable();
            $table->string('cogigo_matricula');

            $table->unsignedBigInteger('aluno_id');
            $table->unsignedBigInteger('turma_id');

            $table->foreign('turma_id')->references('id')->on('turmas')->onUpdate('cascade');
            $table->foreign('aluno_id')->references('id')->on('alunos')->onUpdate('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('matriculas');
    }
};
