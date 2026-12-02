<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class turmas extends Model
{
    use HasFactory;
    protected $fillable = [
        'designacao',
        'turno',
        'qtd_aluno',
        'n_sala',
        'cordenador_id',
        'classe_id',
        'lectivo_id'
    ];
}
