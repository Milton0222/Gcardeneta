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
        'data',
        'matricula_id',
        'professor_id'
    ];

    protected $casts = [
        'data' => 'date',
    ];
}
