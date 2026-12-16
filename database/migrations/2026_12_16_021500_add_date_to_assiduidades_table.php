<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assiduidades', function (Blueprint $table) {
            $table->enum('trimestre', ['1º trimestre', '2º trimestre', '3º trimestre'])->nullable()->change();
            $table->date('data')->nullable()->after('trimestre');
            $table->unique(['matricula_id', 'data']);
        });
    }

    public function down(): void
    {
        DB::table('assiduidades')->whereNotNull('data')->delete();

        Schema::table('assiduidades', function (Blueprint $table) {
            $table->dropUnique(['matricula_id', 'data']);
            $table->dropColumn('data');
        });

        Schema::table('assiduidades', function (Blueprint $table) {
            $table->enum('trimestre', ['1º trimestre', '2º trimestre', '3º trimestre'])->nullable(false)->change();
        });
    }
};
