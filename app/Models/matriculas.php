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
        'cogigo_matricula',
        'aluno_id',
        'turma_id'
    ];

    public function turma()
    {
        return $this->belongsTo(turmas::class, 'turma_id');
    }

    public function aluno()
    {
        return $this->belongsTo(alunos::class, 'aluno_id');
    }

    public function assiduidades()
    {
        return $this->hasMany(assiduidades::class, 'matricula_id');
    }

    public function avaliacoes()
    {
        return $this->hasMany(avaliacoes::class, 'matricula_id');
    }
}
