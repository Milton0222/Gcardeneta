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
        Schema::create('pauta_itens', function (Blueprint $table) {
            $table->id();
            $table->enum('situcao',['Apto','N/Apto','Recurso']);
            $table->float('mc')->default(0);
            $table->float('mt')->default(0);
            $table->float('mf')->default(0);
            $table->float('npt')->default(0);

            $table->unsignedBigInteger('pauta_id');
            $table->unsignedBigInteger('matricula_id');

            $table->foreign('pauta_id')->references('id')->on('pautas')->onUpdate('cascade');
            $table->foreign('matricula_id')->references('id')->on('matriculas')->onUpdate('cascade');


            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pauta_itens');
    }
};
