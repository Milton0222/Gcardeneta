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

    public function turma()
    {
        return $this->belongsTo(turmas::class, 'turma_id');
    }

    public function disciplina()
    {
        return $this->belongsTo(discplinas::class, 'disciplina_id');
    }

    public function comissao()
    {
        return $this->belongsTo(comissoes::class, 'comissao_id');
    }

    public function itens()
    {
        return $this->hasMany(pauta_itens::class, 'pauta_id');
    }

    public function revisoes()
    {
        return $this->hasMany(pauta_revisoes::class, 'pauta_id');
    }
}
