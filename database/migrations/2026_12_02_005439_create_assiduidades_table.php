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
        Schema::create('assiduidades', function (Blueprint $table) {
            $table->id();
            $table->enum('tipo',['P','F']);
            $table->boolean('estado')->default(0);
            $table->enum('trimestre',['1º trimestre','2º trimestre','3º trimestre',]);
            $table->unsignedBigInteger('matricula_id');
            $table->unsignedBigInteger('professor_id');

            $table->foreign('matricula_id')->references('id')->on('matriculas')->onUpdate('cascade');
            $table->foreign('professor_id')->references('id')->on('funcionarios')->onUpdate('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assiduidades');
    }
};
