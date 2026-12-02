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
        Schema::create('alunos', function (Blueprint $table) {
            $table->id();
            $table->enum('genero',['F','M']);
            $table->date('data_nascimento');
            $table->enum('estado',['Transferido','Desistido','Retido'])->default('Retido');
            $table->string('nome_pai');
            $table->string('nome_mae');
            $table->string('itentidade',14)->nullable();
            $table->date('data_emissao')->nullable();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('encarregado_id');

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('encarregado_id')->references('id')->on('encarregados')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('alunos');
    }
};
