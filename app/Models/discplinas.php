<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class discplinas extends Model
{
    use HasFactory;
    protected $fillable = [
        'nome',
        'carga_horaria'
    ];
}
