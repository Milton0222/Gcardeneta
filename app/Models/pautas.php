<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pautas extends Model
{
    use HasFactory;

    protected $fillable = [
        'trimestre',
        'estado',
        'data_homologado',
        'tipo',
        'turma_id',
        'disciplina_id',
        'comissao_id'
    ];

    protected $casts = [
        'data_homologado' => 'date',
    ];
}
