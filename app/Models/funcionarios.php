<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class funcionarios extends Model
{
    use HasFactory;
    protected $fillable = [
        'tipo',
        'especialidade',
        'telefone',
        'user_id'
    ];


    public function funcionario(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
