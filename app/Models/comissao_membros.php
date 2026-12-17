<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class comissao_membros extends Model
{
    use HasFactory;
    protected $fillable = [
        'funcao',
        'funcionario_id',
        'comissao_id'
    ];

    public function funcionario()
    {
        return $this->belongsTo(funcionarios::class, 'funcionario_id');
    }

    public function comissao()
    {
        return $this->belongsTo(comissoes::class, 'comissao_id');
    }
}
