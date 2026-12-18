<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pauta_revisoes extends Model
{
    use HasFactory;

    protected $fillable = [
        'decisao',
        'pauta_id',
        'funcionario_id',
    ];

    public function pauta()
    {
        return $this->belongsTo(pautas::class, 'pauta_id');
    }

    public function funcionario()
    {
        return $this->belongsTo(funcionarios::class, 'funcionario_id');
    }
}
