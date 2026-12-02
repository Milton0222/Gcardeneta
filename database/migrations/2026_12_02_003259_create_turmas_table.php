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
        Schema::create('turmas', function (Blueprint $table) {
            $table->id();
            $table->string('designacao',10);
            $table->enum('turno',['Manhã','Tarde','Noite'])->default('Manhã');
            $table->integer('qtd_aluno');
            $table->integer('n_sala')->default(0);

            $table->unsignedBigInteger('cordenador_id');
            $table->unsignedBigInteger('classe_id');
            $table->unsignedBigInteger('lectivo_id');

            $table->foreign('cordenador_id')->references('id')->on('funcionarios')->onUpdate('cascade');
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
        Schema::dropIfExists('turmas');
    }
};
