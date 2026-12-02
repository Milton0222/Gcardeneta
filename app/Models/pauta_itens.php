<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class pauta_itens extends Model
{
    use HasFactory;

    protected $fillable = [
        'situacao',
        'mc','mf','mt','npt',
        'pauta_id','matricula_id'
    ];
}
