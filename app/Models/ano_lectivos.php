<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ano_lectivos extends Model
{
    use HasFactory;

    protected $fillable = [
        'designacao',
        'data_fim',
        'data_inicio'
    ];
}
