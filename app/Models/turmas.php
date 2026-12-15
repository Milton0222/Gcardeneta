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

    public function cordenador(){
        return $this->belongsTo(funcionarios::class, 'cordenador_id');
    }

    public function classe(){
        return $this->belongsTo(classes::class, 'classe_id');
    }

    public function lectivo(){
        return $this->belongsTo(ano_lectivos::class,'lectivo_id');
    }

    public function matriculas(){
        return $this->hasMany(matriculas::class, 'turma_id');
    }
}
