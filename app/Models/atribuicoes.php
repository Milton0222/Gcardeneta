<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class atribuicoes extends Model
{
    use HasFactory;

    protected $fillable = [
        'professor_id',
        'disciplina_id',
        'classe_id',
        'lectivo_id'
    ];

    public function professor(){
        return $this->belongsTo(funcionarios::class, 'professor_id');
    }
     public function classe(){
        return $this->belongsTo(classes::class, 'classe_id');
    }
     public function lectivo(){
        return $this->belongsTo(ano_lectivos::class, 'lectivo_id');
    }
    public function disciplina(){
        return $this->belongsTo(discplinas::class, 'disciplina_id');
    }
}
