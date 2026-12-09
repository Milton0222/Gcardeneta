<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class encarregados extends Model
{
    use HasFactory;
    protected $fillable = [
        'telefone',
        'parentesco',
        'user_id'
    ];

    public function perfilEncarregado(){
        return $this->belongsTo(User::class, 'user_id');
    }
}
