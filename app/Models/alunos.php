<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class alunos extends Model
{
    use HasFactory;
    protected $fillable = [
        'genero',
        'data_nascimento',
        'estado',
        'nome_pai',
        'nome_mae',
        'itentidade',
        'data_emissao',
        'user_id',
        'encarregado_id'
    ];

    public function perfilAluno(){
        return $this->belongsTo(User::class, 'user_id');
    }

    public function encarregado(){
        return $this->belongsTo(encarregados::class, 'encarregado_id');
    }

    public function matriculas(){
        return $this->hasMany(matriculas::class, 'aluno_id');
    }
}
