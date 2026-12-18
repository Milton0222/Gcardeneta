<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pauta_itens extends Model
{
    use HasFactory;

    protected $fillable = [
        'situcao',
        'mc','mf','mt','npt',
        'pauta_id','matricula_id'
    ];

    public function matricula()
    {
        return $this->belongsTo(matriculas::class, 'matricula_id');
    }
}
