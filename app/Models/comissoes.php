<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class comissoes extends Model
{
    use HasFactory;

    protected $fillable = [
        'designacao',
        'estado',
        'cordenador_id'
    ];

    public function cordenador()
    {
        return $this->belongsTo(funcionarios::class, 'cordenador_id');
    }

    public function membros()
    {
        return $this->hasMany(comissao_membros::class, 'comissao_id');
    }
}
