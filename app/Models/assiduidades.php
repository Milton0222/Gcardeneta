<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class assiduidades extends Model
{
    use HasFactory;
    protected $fillable = [
        'tipo',
        'estado',
        'trimestre',
        'matricula_id',
        'professor_id'
    ];
}
