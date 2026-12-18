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
        Schema::create('pautas', function (Blueprint $table) {
            $table->id();
            $table->enum('trimestre',['1º trimestre','2º trimestre','3º trimestre']);
            $table->enum('estado',['Homologado','Não Homologado','Em análise'])->name('Em análise');
            $table->date('data_homologado')->nullable();
            $table->enum('tipo',['Mini Pauta','Final']);

            $table->unsignedBigInteger('turma_id');
            $table->unsignedBigInteger('disciplina_id')->nullable();
            $table->unsignedBigInteger('comissao_id')->nullable();

            $table->foreign('turma_id')->references('id')->on('turmas')->onUpdate('cascade');
            $table->foreign('disciplina_id')->references('id')->on('discplinas')->onUpdate('cascade');
            $table->foreign('comissao_id')->references('id')->on('comissoes')->onUpdate('cascade');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pautas');
    }
};
