<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class matriculas extends Model
{
    use HasFactory;
    protected $fillable = [
        'estado',
        'foto',
        'codigo_matricula',
        'aluno_id',
        'turma_id'
    ];
}
